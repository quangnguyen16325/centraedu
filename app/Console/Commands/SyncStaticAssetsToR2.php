<?php

namespace App\Console\Commands;

use Aws\CommandPool;
use Aws\Exception\AwsException;
use Aws\S3\S3Client;
use FilesystemIterator;
use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Throwable;

class SyncStaticAssetsToR2 extends Command
{
    protected $signature = 'static:sync-r2
        {--bucket= : Override target R2 bucket (defaults to r2_static disk bucket)}
        {--force : Upload all files even if ETag/MD5 matches}
        {--dry-run : List what would be uploaded without writing to R2}
        {--concurrency=16 : Concurrent upload pool size}';

    protected $description = 'Sync public static assets (CSS, JS, images, fonts, frontend vendor libs) to Cloudflare R2 static bucket';

    private const SYNC_DIRS = [
        'css',
        'js',
        'images',
        'fonts',
        'assets',
        'audio',
        'vendor/bootstrap',
        'vendor/jquery',
        'vendor/hls.js',
        'vendor/Chart.js',
    ];

    private const SKIP_EXTENSIONS = ['map', 'psd', 'php', 'bak', 'txt', 'md', 'json', 'yml', 'yaml', 'lock'];

    private const SKIP_FILENAMES = ['NotoSansJP-VF.ttf', 'NotoSansKR-VF.ttf'];

    private const MIME_TYPES = [
        'css' => 'text/css; charset=utf-8',
        'js' => 'application/javascript; charset=utf-8',
        'mjs' => 'application/javascript; charset=utf-8',
        'png' => 'image/png',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon',
        'woff' => 'font/woff',
        'woff2' => 'font/woff2',
        'ttf' => 'font/ttf',
        'otf' => 'font/otf',
        'eot' => 'application/vnd.ms-fontobject',
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'mp4' => 'video/mp4',
        'webm' => 'video/webm',
        'pdf' => 'application/pdf',
    ];

    public function handle(): int
    {
        $disk = config('filesystems.disks.r2_static');

        if (!is_array($disk) || empty($disk['key']) || empty($disk['secret']) || empty($disk['endpoint'])) {
            $this->error('r2_static disk credentials are missing in config/filesystems.php / .env.');

            return self::FAILURE;
        }

        $bucket = (string)($this->option('bucket') ?: ($disk['bucket'] ?? 'edu-static'));
        $force = (bool)$this->option('force');
        $dryRun = (bool)$this->option('dry-run');
        $concurrency = max(1, min(32, (int)$this->option('concurrency')));

        $client = new S3Client([
            'version' => 'latest',
            'region' => $disk['region'] ?: 'us-east-1',
            'endpoint' => $disk['endpoint'],
            'use_path_style_endpoint' => (bool)($disk['use_path_style_endpoint'] ?? true),
            'credentials' => [
                'key' => $disk['key'],
                'secret' => $disk['secret'],
            ],
        ]);

        $this->info("Target R2 bucket: {$bucket}");

        $localFiles = $this->collectLocalFiles();
        $totalBytes = array_sum(array_column($localFiles, 'size'));
        $this->info(sprintf('Scanned %d local static files (%.2f MB).', count($localFiles), $totalBytes / 1048576));

        $remoteEtags = $force ? [] : $this->fetchRemoteEtags($client, $bucket);
        $this->info(sprintf('Existing objects in %s: %d.', $bucket, count($remoteEtags)));

        $toUpload = [];
        $skipped = 0;

        foreach ($localFiles as $key => $meta) {
            $localMd5 = md5_file($meta['path']);

            if (!$force && isset($remoteEtags[$key]) && $remoteEtags[$key] === $localMd5) {
                $skipped++;
                continue;
            }

            $toUpload[$key] = $meta;
        }

        $uploadBytes = array_sum(array_column($toUpload, 'size'));
        $this->info(sprintf(
            'To upload: %d files (%.2f MB) | Unchanged skipped: %d files.',
            count($toUpload),
            $uploadBytes / 1048576,
            $skipped
        ));

        if ($dryRun || empty($toUpload)) {
            return self::SUCCESS;
        }

        $uploaded = 0;
        $failed = 0;
        $startedAt = microtime(true);

        $commandGenerator = (function () use ($client, $bucket, $toUpload) {
            foreach ($toUpload as $key => $meta) {
                $ext = strtolower(pathinfo($meta['path'], PATHINFO_EXTENSION));
                $contentType = self::MIME_TYPES[$ext] ?? 'application/octet-stream';

                yield $key => $client->getCommand('PutObject', [
                    'Bucket' => $bucket,
                    'Key' => $key,
                    'SourceFile' => $meta['path'],
                    'ContentType' => $contentType,
                    'CacheControl' => 'public, max-age=31536000, immutable',
                ]);
            }
        })();

        $pool = new CommandPool($client, $commandGenerator, [
            'concurrency' => $concurrency,
            'fulfilled' => function () use (&$uploaded): void {
                $uploaded++;
            },
            'rejected' => function (Throwable $reason, $key) use (&$failed): void {
                $failed++;
                $msg = $reason instanceof AwsException ? $reason->getAwsErrorMessage() : $reason->getMessage();
                $this->warn("Failed [{$key}]: {$msg}");
            },
        ]);

        $pool->promise()->wait();

        $elapsed = round(microtime(true) - $startedAt, 1);
        $this->info("Done in {$elapsed}s: uploaded={$uploaded}, skipped={$skipped}, failed={$failed}.");

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    /**
     * Collect allowlisted local public static files.
     *
     * @return array<string, array{path: string, size: int}>
     */
    private function collectLocalFiles(): array
    {
        $publicRoot = rtrim(str_replace('\\', '/', public_path()), '/');
        $files = [];

        foreach (self::SYNC_DIRS as $relDir) {
            $dirPath = $publicRoot . '/' . $relDir;

            if (!is_dir($dirPath)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($dirPath, FilesystemIterator::SKIP_DOTS)
            );

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                if (!$file->isFile()) {
                    continue;
                }

                $name = $file->getFilename();
                $ext = strtolower($file->getExtension());

                if (str_starts_with($name, '.')) {
                    continue;
                }

                if (in_array($name, self::SKIP_FILENAMES, true) || in_array($ext, self::SKIP_EXTENSIONS, true)) {
                    continue;
                }

                $fullPath = str_replace('\\', '/', $file->getPathname());
                $key = ltrim(substr($fullPath, strlen($publicRoot)), '/');
                $files[$key] = [
                    'path' => $fullPath,
                    'size' => $file->getSize(),
                ];
            }
        }

        ksort($files);

        return $files;
    }

    /**
     * Read existing object ETags from R2 for incremental skip.
     *
     * @param S3Client $client
     * @param string $bucket
     *
     * @return array<string, string>
     */
    private function fetchRemoteEtags(S3Client $client, string $bucket): array
    {
        $etags = [];
        $token = null;

        do {
            $params = ['Bucket' => $bucket, 'MaxKeys' => 1000];

            if (null !== $token) {
                $params['ContinuationToken'] = $token;
            }

            $result = $client->listObjectsV2($params);

            foreach ($result['Contents'] ?? [] as $obj) {
                $etags[(string)$obj['Key']] = trim((string)($obj['ETag'] ?? ''), '"');
            }

            $token = !empty($result['IsTruncated']) ? ($result['NextContinuationToken'] ?? null) : null;
        } while (null !== $token);

        return $etags;
    }
}
