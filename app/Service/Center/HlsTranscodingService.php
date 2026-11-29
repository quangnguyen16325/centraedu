<?php

namespace App\Service\Center;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;

class HlsTranscodingService
{
    private const HLS_LADDER = [
        '144p' => ['width' => 256, 'height' => 144, 'bitrate' => 200, 'audio' => 64],
        '360p' => ['width' => 640, 'height' => 360, 'bitrate' => 800, 'audio' => 96],
        '480p' => ['width' => 854, 'height' => 480, 'bitrate' => 1400, 'audio' => 128],
        '720p' => ['width' => 1280, 'height' => 720, 'bitrate' => 2800, 'audio' => 128],
        '1080p' => ['width' => 1920, 'height' => 1080, 'bitrate' => 5000, 'audio' => 192],
    ];

    /**
     * Transcode a video file into HLS multi-bitrate with AES-128 encryption.
     *
     * @param int $baigiangId
     * @param string $sourcePath
     *
     * @throws RuntimeException
     *
     * @return array
     */
    public function transcode(int $baigiangId, string $sourcePath): array
    {
        if (!file_exists($sourcePath)) {
            throw new RuntimeException("Source file not found: {$sourcePath}");
        }

        $this->ensureFfmpegAvailable();

        $sourceHeight = $this->detectSourceHeight($sourcePath);
        $applicableLadder = $this->filterLadder($sourceHeight);

        if (empty($applicableLadder)) {
            throw new RuntimeException("Cannot determine applicable resolutions for source height: {$sourceHeight}");
        }

        $outputDir = $this->createOutputDir($baigiangId);
        $keyId = Str::uuid()->toString();
        $keyPath = $this->generateEncryptionKey($baigiangId, $keyId, $outputDir);

        try {
            $variants = $this->runFfmpeg($baigiangId, $sourcePath, $outputDir, $applicableLadder, $keyPath);
            $this->generateMasterPlaylist($outputDir, $variants);

            $tempKeyFile = "{$outputDir}/temp_{$baigiangId}.key";

            if (File::exists($tempKeyFile)) {
                File::delete($tempKeyFile);
            }

            if (File::exists($keyPath)) {
                File::delete($keyPath);
            }

            $r2Prefix = $this->uploadToR2($baigiangId, $outputDir);
            $this->saveVariantsToDb($baigiangId, $variants, $r2Prefix);

            return [
                'master_path' => $r2Prefix . '/master.m3u8',
                'key_id' => $keyId,
                'variants' => $variants,
            ];
        } finally {
            File::deleteDirectory($outputDir);
        }
    }

    /**
     * Detect the height of the source video in pixels.
     *
     * @param string $sourcePath
     *
     * @return int
     */
    public function detectSourceHeight(string $sourcePath): int
    {
        $ffprobe = config('hls.ffprobe_path', 'ffprobe');
        $cmd = sprintf(
            '%s -v quiet -select_streams v:0 -show_entries stream=height -of csv=p=0 %s 2>&1',
            escapeshellcmd($ffprobe),
            escapeshellarg($sourcePath)
        );

        $output = trim(shell_exec($cmd) ?? '');

        return (int)$output > 0 ? (int)$output : 720;
    }

    /**
     * Filter the ladder to only include resolutions at or below the source height.
     *
     * @param int $sourceHeight
     *
     * @return array
     */
    public function filterLadder(int $sourceHeight): array
    {
        $filtered = [];

        foreach (self::HLS_LADDER as $label => $config) {
            if ($config['height'] <= $sourceHeight) {
                $filtered[$label] = $config;
            }
        }

        if (empty($filtered)) {
            $filtered['144p'] = self::HLS_LADDER['144p'];
        }

        return $filtered;
    }

    /**
     * Check if the source video has an audio stream.
     *
     * @param string $sourcePath
     *
     * @return bool
     */
    public function hasAudioStream(string $sourcePath): bool
    {
        $ffprobe = config('hls.ffprobe_path', 'ffprobe');
        $cmd = sprintf(
            '%s -v quiet -select_streams a:0 -show_entries stream=codec_type -of csv=p=0 %s 2>&1',
            escapeshellcmd($ffprobe),
            escapeshellarg($sourcePath)
        );

        $output = trim(shell_exec($cmd) ?? '');

        return 'audio' === $output;
    }

    /**
     * @param int $baigiangId
     *
     * @return string
     */
    private function createOutputDir(int $baigiangId): string
    {
        $dir = storage_path("app/temp/hls_{$baigiangId}_" . time());
        File::makeDirectory($dir, 0755, true, true);

        return $dir;
    }

    /**
     * @param int $baigiangId
     * @param string $keyId
     * @param string $outputDir
     *
     * @return string
     */
    private function generateEncryptionKey(int $baigiangId, string $keyId, string $outputDir): string
    {
        $rawKey = random_bytes(16);
        $iv = bin2hex(random_bytes(16));

        $encryptedKey = Crypt::encryptString(base64_encode($rawKey));

        DB::table('table_hls_keys')->updateOrInsert(
            ['baigiang_id' => $baigiangId],
            [
                'encryption_key' => $encryptedKey,
                'iv' => $iv,
                'updated_at' => now(),
                'created_at' => now(), // created_at might be overwritten but that's fine
            ]
        );

        // Write raw key to temp dir for FFmpeg to use during this job
        // It will be deleted in the finally block when outputDir is deleted
        $tempKeyPath = "{$outputDir}/temp_{$baigiangId}.key";
        file_put_contents($tempKeyPath, $rawKey);

        $keyUrl = url("/api/center/hls-key/{$baigiangId}");
        $keyInfoPath = "{$outputDir}/key_info.txt";
        // FFmpeg on Windows requires forward slashes for paths inside the key_info_file
        $safeTempKeyPath = str_replace('\\', '/', $tempKeyPath);
        file_put_contents($keyInfoPath, "{$keyUrl}\n{$safeTempKeyPath}\n{$iv}");

        return $keyInfoPath;
    }

    /**
     * @param int $baigiangId
     * @param string $sourcePath
     * @param string $outputDir
     * @param array $ladder
     * @param string $keyInfoPath
     *
     * @throws RuntimeException
     *
     * @return array
     */
    private function runFfmpeg(
        int $baigiangId,
        string $sourcePath,
        string $outputDir,
        array $ladder,
        string $keyInfoPath
    ): array {
        $ffmpeg = config('hls.ffmpeg_path', 'ffmpeg');
        $segmentDuration = config('hls.segment_duration', 6);
        $fps = 30;
        $gopSize = $fps * $segmentDuration;
        $variants = [];

        $hasAudio = $this->hasAudioStream($sourcePath);

        foreach ($ladder as $label => $config) {
            $resDir = "{$outputDir}/{$label}";
            File::makeDirectory($resDir, 0755, true, true);

            $playlistFile = "{$resDir}/playlist.m3u8";
            $segmentPattern = "{$resDir}/seg_%03d.ts";

            if ($hasAudio) {
                $cmd = sprintf(
                    '%s -i %s -vf scale=%d:%d -r %d -c:v libx264 -preset fast -profile:v main -sc_threshold 0 -g %d -keyint_min %d -flags +cgop -b:v %dk -maxrate %dk -bufsize %dk '
                    . '-c:a aac -b:a %dk -ar 44100 '
                    . '-hls_time %d -hls_list_size 0 -hls_segment_filename %s '
                    . '-hls_flags independent_segments '
                    . '-hls_key_info_file %s '
                    . '-hls_playlist_type vod '
                    . '-f hls %s 2>&1',
                    escapeshellcmd($ffmpeg),
                    escapeshellarg($sourcePath),
                    $config['width'],
                    $config['height'],
                    $fps,
                    $gopSize,
                    $gopSize,
                    $config['bitrate'],
                    (int)($config['bitrate'] * 1.2),
                    (int)($config['bitrate'] * 2),
                    $config['audio'],
                    $segmentDuration,
                    '"' . $segmentPattern . '"',
                    '"' . $keyInfoPath . '"',
                    '"' . $playlistFile . '"'
                );
            } else {
                $cmd = sprintf(
                    '%s -i %s -f lavfi -i anullsrc=channel_layout=stereo:sample_rate=44100 -map 0:v:0 -map 1:a:0 -shortest -vf scale=%d:%d -r %d -c:v libx264 -preset fast -profile:v main -sc_threshold 0 -g %d -keyint_min %d -flags +cgop -b:v %dk -maxrate %dk -bufsize %dk '
                    . '-c:a aac -b:a %dk -ar 44100 '
                    . '-hls_time %d -hls_list_size 0 -hls_segment_filename %s '
                    . '-hls_flags independent_segments '
                    . '-hls_key_info_file %s '
                    . '-hls_playlist_type vod '
                    . '-f hls %s 2>&1',
                    escapeshellcmd($ffmpeg),
                    escapeshellarg($sourcePath),
                    $config['width'],
                    $config['height'],
                    $fps,
                    $gopSize,
                    $gopSize,
                    $config['bitrate'],
                    (int)($config['bitrate'] * 1.2),
                    (int)($config['bitrate'] * 2),
                    $config['audio'],
                    $segmentDuration,
                    '"' . $segmentPattern . '"',
                    '"' . $keyInfoPath . '"',
                    '"' . $playlistFile . '"'
                );
            }

            Log::info("HLS transcode [{$label}] for baigiang #{$baigiangId}", ['cmd' => $cmd]);

            $output = [];
            $exitCode = 0;
            exec($cmd, $output, $exitCode);

            if (0 !== $exitCode || !file_exists($playlistFile)) {
                $errorOutput = implode("\n", $output);
                Log::error("HLS transcode [{$label}] failed for baigiang #{$baigiangId}", [
                    'exit_code' => $exitCode,
                    'output' => $errorOutput,
                ]);

                throw new RuntimeException("FFmpeg failed for {$label}: exit code {$exitCode}");
            }

            $variants[$label] = [
                'resolution' => $label,
                'width' => $config['width'],
                'height' => $config['height'],
                'bitrate_kbps' => $config['bitrate'],
                'playlist_path' => $playlistFile,
                'segment_dir' => $resDir,
            ];
        }

        return $variants;
    }

    /**
     * @param string $outputDir
     * @param array $variants
     *
     * @return void
     */
    private function generateMasterPlaylist(string $outputDir, array $variants): void
    {
        $lines = [
            '#EXTM3U',
            '#EXT-X-VERSION:3',
            '#EXT-X-INDEPENDENT-SEGMENTS',
        ];

        foreach ($variants as $label => $variant) {
            $bandwidth = $variant['bitrate_kbps'] * 1000;
            $width = $variant['width'];
            $height = $variant['height'];

            $lines[] = "#EXT-X-STREAM-INF:BANDWIDTH={$bandwidth},RESOLUTION={$width}x{$height},CODECS=\"avc1.4d4028,mp4a.40.2\",NAME=\"{$label}\"";
            $lines[] = "{$label}/playlist.m3u8";
        }

        file_put_contents("{$outputDir}/master.m3u8", implode("\n", $lines) . "\n");
    }

    /**
     * @param int $baigiangId
     * @param string $localDir
     *
     * @return string
     */
    private function uploadToR2(int $baigiangId, string $localDir): string
    {
        $prefix = config('hls.output_prefix', 'hls_output');
        $r2Prefix = "{$prefix}/{$baigiangId}";
        $disk = Storage::disk(config('hls.output_disk', 'r2'));

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($localDir, RecursiveDirectoryIterator::SKIP_DOTS)
        );

        foreach ($iterator as $file) {
            if ($file->isFile()) {
                $relativePath = str_replace(
                    [$localDir . '/', $localDir . '\\'],
                    '',
                    $file->getPathname()
                );

                $normalizedPath = str_replace('\\', '/', $relativePath);
                $filename = basename($normalizedPath);
                $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

                if ('key_info.txt' === $filename || 'key' === $extension) {
                    continue;
                }

                if (!in_array($extension, ['m3u8', 'ts'], true)) {
                    continue;
                }

                $r2Path = $r2Prefix . '/' . $normalizedPath;

                $disk->put($r2Path, file_get_contents($file->getPathname()), [
                    'visibility' => 'public',
                ]);
            }
        }

        Log::info("HLS output uploaded to R2: {$r2Prefix}");

        return $r2Prefix;
    }

    /**
     * @param int $baigiangId
     * @param array $variants
     * @param string $r2Prefix
     *
     * @return void
     */
    private function saveVariantsToDb(int $baigiangId, array $variants, string $r2Prefix): void
    {
        DB::table('table_center_hls_variants')
            ->where('baigiang_id', $baigiangId)
            ->delete();

        foreach ($variants as $label => $variant) {
            DB::table('table_center_hls_variants')->insert([
                'baigiang_id' => $baigiangId,
                'resolution' => $label,
                'width' => $variant['width'],
                'height' => $variant['height'],
                'bitrate_kbps' => $variant['bitrate_kbps'],
                'playlist_path' => "{$r2Prefix}/{$label}/playlist.m3u8",
                'segment_prefix' => "{$r2Prefix}/{$label}/",
                'created_at' => now(),
            ]);
        }
    }

    /**
     * @throws RuntimeException
     *
     * @return void
     */
    private function ensureFfmpegAvailable(): void
    {
        $ffmpeg = config('hls.ffmpeg_path', 'ffmpeg');
        $output = [];
        $exitCode = 0;
        exec(escapeshellcmd($ffmpeg) . ' -version 2>&1', $output, $exitCode);

        if (0 !== $exitCode) {
            throw new RuntimeException('FFmpeg is not available on this server. Install FFmpeg to enable HLS transcoding.');
        }
    }
}
