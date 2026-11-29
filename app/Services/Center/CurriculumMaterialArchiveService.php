<?php

namespace App\Services\Center;

use App\Repository\Center\TaiLieuRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;
use ZipArchive;

class CurriculumMaterialArchiveService
{
    private const MAX_FILES = 200;
    private const MAX_FILE_SIZE = 52428800;
    private const MAX_TOTAL_SIZE = 524288000;
    private const TYPES = [
        'pdf' => 'pdf',
        'doc' => 'word',
        'docx' => 'word',
        'xls' => 'excel',
        'xlsx' => 'excel',
    ];

    public function __construct(
        private readonly TaiLieuRepository $repository
    ) {
    }

    /**
     * Extract curriculum documents and create one material per file.
     *
     * @param UploadedFile $file
     * @param string $uploadedBy
     *
     * @return array
     */
    public function import(UploadedFile $file, string $uploadedBy): array
    {
        $maxArchiveMb = (int)config('center_curriculum.archive_max_mb');

        if ($file->getSize() > $maxArchiveMb * 1024 * 1024) {
            throw new RuntimeException('File ZIP vượt quá dung lượng tối đa ' . $maxArchiveMb . ' MB.');
        }

        $zip = new ZipArchive();

        if (true !== $zip->open($file->getRealPath())) {
            throw new RuntimeException('File ZIP không hợp lệ hoặc không thể mở.');
        }

        $storedPaths = [];
        $storedIds = [];

        try {
            $entries = $this->documentEntries($zip);
            $items = [];

            foreach ($entries as $entry) {
                $source = $zip->getStream($entry['path']);

                if (false === $source) {
                    throw new RuntimeException('Không thể đọc tài liệu trong ZIP: ' . $entry['name']);
                }

                $buffer = fopen('php://temp/maxmemory:2097152', 'w+b');

                if (false === $buffer) {
                    fclose($source);
                    throw new RuntimeException('Không thể chuẩn bị tài liệu trong ZIP.');
                }

                try {
                    $size = stream_copy_to_stream($source, $buffer, self::MAX_FILE_SIZE + 1);

                    if (false === $size || $size > self::MAX_FILE_SIZE || $size !== $entry['size']) {
                        throw new RuntimeException('Tài liệu trong ZIP vượt quá 50 MB hoặc bị lỗi: ' . $entry['name']);
                    }

                    rewind($buffer);
                    $path = 'center_tailieu/curriculum/' . Str::uuid() . '.' . $entry['extension'];

                    if (!Storage::disk('r2')->put($path, $buffer)) {
                        throw new RuntimeException('Không thể lưu tài liệu: ' . $entry['name']);
                    }

                    $storedPaths[] = $path;
                    $url = Storage::disk('r2')->url($path);
                    $id = $this->repository->store([
                        'ten' => $entry['name'],
                        'loai' => $entry['type'],
                        'file_path' => $url,
                        'file_name' => $entry['name'],
                        'file_size' => $size,
                        'uploaded_by' => $uploadedBy,
                        'is_public' => 0,
                    ]);
                    $storedIds[] = $id;
                    $items[] = ['id' => $id, 'ten' => $entry['name'], 'url' => $url];
                } finally {
                    fclose($source);
                    fclose($buffer);
                }
            }

            return $items;
        } catch (Throwable $exception) {
            foreach ($storedIds as $id) {
                $this->repository->delete($id);
            }

            Storage::disk('r2')->delete($storedPaths);

            throw $exception;
        } finally {
            $zip->close();
        }
    }

    /**
     * Find supported documents while enforcing archive limits.
     *
     * @param ZipArchive $zip
     *
     * @return array
     */
    private function documentEntries(ZipArchive $zip): array
    {
        $entries = [];
        $totalSize = 0;

        for ($index = 0; $index < $zip->numFiles; $index++) {
            $stat = $zip->statIndex($index);

            if (false === $stat) {
                throw new RuntimeException('Không thể đọc danh sách tài liệu trong ZIP.');
            }

            $path = str_replace('\\', '/', (string)($stat['name'] ?? ''));
            $name = basename($path);
            $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

            if (str_ends_with($path, '/') || str_starts_with($path, '__MACOSX/') || str_starts_with($name, '.')) {
                continue;
            }

            if (str_starts_with($path, '/') || in_array('..', explode('/', $path), true) || str_contains($path, "\0") || mb_strlen($name) > 255) {
                throw new RuntimeException('ZIP chứa đường dẫn tài liệu không hợp lệ.');
            }

            if (!isset(self::TYPES[$extension])) {
                continue;
            }

            $size = (int)($stat['size'] ?? 0);
            $totalSize += $size;

            if ($size > self::MAX_FILE_SIZE || $totalSize > self::MAX_TOTAL_SIZE || count($entries) >= self::MAX_FILES) {
                throw new RuntimeException('ZIP vượt giới hạn 200 tài liệu, 50 MB mỗi tài liệu hoặc 500 MB tổng cộng.');
            }

            $entries[] = ['path' => $stat['name'], 'name' => $name, 'size' => $size, 'type' => self::TYPES[$extension], 'extension' => $extension];
        }

        if (!$entries) {
            throw new RuntimeException('ZIP không có tài liệu PDF, DOC, DOCX, XLS hoặc XLSX.');
        }

        usort($entries, static fn (array $first, array $second): int => strnatcasecmp($first['path'], $second['path']));

        return $entries;
    }
}
