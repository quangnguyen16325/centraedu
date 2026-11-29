<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;

class DatabaseBackupService
{
    private const BACKUP_DIR = 'app/backups/db';

    private const KEEP_DAYS = 7;

    private const GZIP_LEVEL = 9;

    private const R2_DISK = 'r2';

    private const R2_DIR = 'database/edu_backups';

    private const XZ_WINDOWS_CANDIDATES = [
        'C:\\Program Files\\Git\\usr\\bin\\xz.exe',
        'C:\\Program Files\\Git\\mingw64\\bin\\xz.exe',
        'C:\\Program Files (x86)\\Git\\usr\\bin\\xz.exe',
        'C:\\ProgramData\\chocolatey\\bin\\xz.exe',
        'C:\\xz\\bin_x86-64\\xz.exe',
    ];

    /**
     * Dump the default database and compress it with xz -9 (gzip -9 when xz is missing).
     *
     * @throws RuntimeException
     *
     * @return string
     */
    public function backup(): string
    {
        $config = config('database.connections.' . config('database.default'));
        $directory = storage_path(self::BACKUP_DIR);

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            throw new RuntimeException('Cannot create backup directory: ' . $directory);
        }

        $xz = $this->resolveXz();

        if (null === $xz) {
            Log::warning('Database backup: xz binary not found, falling back to gzip. Set DB_BACKUP_XZ_PATH to fix.');
        }

        $baseName =$config['database'] . '_' . now()->format('Y-m-d_His') . '.sql';
        $sqlPath = $directory . DIRECTORY_SEPARATOR . $baseName;
        $finalPath = $sqlPath . (null !== $xz ? '.xz' : '.gz');

        try {
            $this->dump($config, $sqlPath);
            $this->assertDumpCompleted($sqlPath);

            if (null !== $xz) {
                $this->compressXz($xz, $sqlPath, $finalPath);
            } else {
                $this->compressGzip($sqlPath, $finalPath);
            }
        } catch (RuntimeException $exception) {
            if (is_file($finalPath)) {
                unlink($finalPath);
            }

            throw $exception;
        } finally {
            if (is_file($sqlPath)) {
                unlink($sqlPath);
            }
        }

        return $finalPath;
    }

    /**
     * Stream the backup file to Cloudflare R2 and remove the local copy on success.
     *
     * @param string $path
     *
     * @throws RuntimeException
     *
     * @return string
     */
    public function uploadToR2(string $path): string
    {
        $remotePath = self::R2_DIR . '/' . basename($path);
        $stream = fopen($path, 'rb');

        if (false === $stream) {
            throw new RuntimeException('Cannot open backup file for upload: ' . $path);
        }

        try {
            $uploaded = Storage::disk(self::R2_DISK)->writeStream($remotePath, $stream, ['visibility' => 'private']);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        if (!$uploaded) {
            throw new RuntimeException('Upload to R2 failed: ' . $remotePath);
        }

        unlink($path);

        return $remotePath;
    }

    /**
     * Delete local backup files older than the retention period.
     *
     * @return int
     */
    public function cleanup(): int
    {
        $threshold = now()->subDays(self::KEEP_DAYS)->getTimestamp();
        $deleted = 0;

        foreach (glob(storage_path(self::BACKUP_DIR) . DIRECTORY_SEPARATOR . '*.sql.{xz,gz}', GLOB_BRACE) ?: [] as $file) {
            if (filemtime($file) < $threshold && unlink($file)) {
                ++$deleted;
            }
        }

        return $deleted;
    }

    /**
     * Run mysqldump and write the plain SQL to a file.
     *
     * @param array $config
     * @param string $sqlPath
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function dump(array $config, string $sqlPath): void
    {
        $command = [
            $this->resolveMysqldump(),
            '--host=' . $config['host'],
            '--port=' . $config['port'],
            '--user=' . $config['username'],
            '--single-transaction',
            '--quick',
            '--routines',
            '--triggers',
            '--events',
            '--hex-blob',
            '--no-tablespaces',
            '--default-character-set=utf8mb4',
            '--result-file=' . $sqlPath,
            $config['database'],
        ];

        if (!empty($config['unix_socket'])) {
            $command[] = '--socket=' . $config['unix_socket'];
        }

        $process = new Process($command, null, ['MYSQL_PWD' => (string) ($config['password'] ?? '')]);
        $process->setTimeout(null);
        $process->run();

        if (!$process->isSuccessful()) {
            throw new RuntimeException('mysqldump failed: ' . trim($process->getErrorOutput()));
        }
    }

    /**
     * Ensure the plain SQL dump finished completely.
     *
     * @param string $sqlPath
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function assertDumpCompleted(string $sqlPath): void
    {
        $handle = fopen($sqlPath, 'rb');

        if (false === $handle) {
            throw new RuntimeException('Cannot read dump file: ' . $sqlPath);
        }

        fseek($handle, -512, SEEK_END);
        $tail = (string) stream_get_contents($handle);
        fclose($handle);

        if (!str_contains($tail, '-- Dump completed')) {
            throw new RuntimeException('Backup dump is incomplete: ' . $sqlPath);
        }
    }

    /**
     * Compress the dump with xz -9 and test the result.
     *
     * @param string $xz
     * @param string $sqlPath
     * @param string $finalPath
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function compressXz(string $xz, string $sqlPath, string $finalPath): void
    {
        $compress = new Process([$xz, '-9', '--keep', '--force', $sqlPath]);
        $compress->setTimeout(null);
        $compress->run();

        if (!$compress->isSuccessful() || !is_file($finalPath)) {
            throw new RuntimeException('xz compression failed: ' . trim($compress->getErrorOutput()));
        }

        $test = new Process([$xz, '-t', $finalPath]);
        $test->setTimeout(null);
        $test->run();

        if (!$test->isSuccessful()) {
            throw new RuntimeException('xz integrity test failed: ' . trim($test->getErrorOutput()));
        }
    }

    /**
     * Compress the dump with gzip level 9 and test the result.
     *
     * @param string $sqlPath
     * @param string $finalPath
     *
     * @throws RuntimeException
     *
     * @return void
     */
    private function compressGzip(string $sqlPath, string $finalPath): void
    {
        $source = fopen($sqlPath, 'rb');
        $target = gzopen($finalPath, 'wb' . self::GZIP_LEVEL);

        if (false === $source || false === $target) {
            throw new RuntimeException('Cannot open files for gzip compression.');
        }

        while (!feof($source)) {
            gzwrite($target, (string) fread($source, 1048576));
        }

        fclose($source);
        gzclose($target);

        $handle = gzopen($finalPath, 'rb');

        if (false === $handle) {
            throw new RuntimeException('Cannot read backup file: ' . $finalPath);
        }

        while (!gzeof($handle)) {
            if (false === gzread($handle, 1048576)) {
                gzclose($handle);

                throw new RuntimeException('Backup file is corrupted: ' . $finalPath);
            }
        }

        gzclose($handle);
    }

    /**
     * Locate the mysqldump binary on PATH or in common XAMPP locations.
     *
     * @throws RuntimeException
     *
     * @return string
     */
    private function resolveMysqldump(): string
    {
        foreach (['C:\\xampp\\mysql\\bin\\mysqldump.exe', 'D:\\xampp\\mysql\\bin\\mysqldump.exe'] as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        $path = $this->resolveBinary('mysqldump');

        if (null === $path) {
            throw new RuntimeException('mysqldump binary not found.');
        }

        return $path;
    }

    /**
     * Locate xz from config, PATH or common Windows locations.
     *
     * @return string|null
     */
    private function resolveXz(): ?string
    {
        $configured = (string)config('database.backup.xz_path');

        if ('' !== $configured) {
            if (is_file($configured)) {
                return $configured;
            }

            Log::warning('Database backup: DB_BACKUP_XZ_PATH does not exist: ' . $configured);
        }

        $path = $this->resolveBinary('xz');

        if (null !== $path) {
            return $path;
        }

        foreach (self::XZ_WINDOWS_CANDIDATES as $candidate) {
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Find an executable on PATH.
     *
     * @param string $name
     *
     * @return string|null
     */
    private function resolveBinary(string $name): ?string
    {
        $finder = new Process(DIRECTORY_SEPARATOR === '\\' ? ['where', $name] : ['which', $name]);
        $finder->run();

        if (!$finder->isSuccessful()) {
            return null;
        }

        $path = strtok(trim($finder->getOutput()), "\r\n");

        return false === $path ? null : $path;
    }
}
