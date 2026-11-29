<?php

namespace App\Services\Center;

use App\Jobs\ImportCurriculumArchive;
use App\Repository\Center\CurriculumArchiveImportRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class CurriculumArchiveUploadService
{
    public function __construct(
        private readonly CurriculumArchiveImportRepository $repository,
        private readonly CurriculumMaterialArchiveService $archiveService
    ) {
    }

    /**
     * Create a temporary direct upload for a curriculum ZIP.
     *
     * @param string $owner
     * @param string $name
     * @param int $size
     *
     * @return array
     */
    public function initiate(string $owner, string $name, int $size): array
    {
        $maxBytes = (int)config('center_curriculum.archive_max_mb') * 1024 * 1024;

        if ('zip' !== strtolower(pathinfo($name, PATHINFO_EXTENSION)) || mb_strlen($name) > 255 || $size < 1 || $size > $maxBytes) {
            throw new RuntimeException('File ZIP không hợp lệ hoặc vượt quá dung lượng tối đa.');
        }

        $id = (string)Str::uuid();
        $key = 'center_tailieu/curriculum/imports/' . $id . '.zip';
        $upload = Storage::disk('r2')->temporaryUploadUrl($key, now()->addHours(2), [
            'ContentType' => 'application/zip',
        ]);

        $this->repository->create([
            'id' => $id,
            'owner' => $owner,
            'original_name' => $name,
            'r2_key' => $key,
            'size' => $size,
            'status' => 'awaiting_upload',
        ]);

        return ['id' => $id, 'url' => $upload['url']];
    }

    /**
     * Verify the direct upload and queue extraction.
     *
     * @param string $id
     * @param string $owner
     *
     * @return void
     */
    public function enqueue(string $id, string $owner): void
    {
        $import = $this->repository->findForOwner($id, $owner);

        if (!$import || 'awaiting_upload' !== $import->status) {
            throw new RuntimeException('Lượt tải giáo trình không hợp lệ.');
        }

        if (now()->diffInMinutes($import->created_at) > 150) {
            throw new RuntimeException('Lượt tải giáo trình đã hết hạn. Vui lòng thử lại.');
        }

        $size = Storage::disk('r2')->size($import->r2_key);

        if ((int)$size !== (int)$import->size || $size > (int)config('center_curriculum.archive_max_mb') * 1024 * 1024) {
            throw new RuntimeException('Dung lượng ZIP tải lên không khớp. Vui lòng thử lại.');
        }

        if (!$this->repository->transition($id, 'awaiting_upload', 'queued')) {
            throw new RuntimeException('Giáo trình đã được đưa vào xử lý.');
        }

        try {
            ImportCurriculumArchive::dispatch($id)->onConnection('curriculum_import')->onQueue('curriculum-import');
        } catch (Throwable $exception) {
            $this->repository->fail($id, 'Không thể bắt đầu giải nén giáo trình.');

            throw $exception;
        }
    }

    /**
     * Return the import state to its owner.
     *
     * @param string $id
     * @param string $owner
     *
     * @return array
     */
    public function status(string $id, string $owner): array
    {
        $import = $this->repository->findForOwner($id, $owner);

        if (!$import) {
            throw new RuntimeException('Không tìm thấy lượt tải giáo trình.');
        }

        return [
            'status' => $import->status,
            'items' => 'completed' === $import->status ? json_decode((string)$import->items, true) ?: [] : [],
            'error' => 'failed' === $import->status ? $import->error : null,
        ];
    }

    /**
     * Download and extract an uploaded ZIP in a queue worker.
     *
     * @param string $id
     *
     * @return void
     */
    public function process(string $id): void
    {
        $import = $this->repository->find($id);

        if (!$import || !$this->repository->transition($id, 'queued', 'processing')) {
            return;
        }

        $path = tempnam(sys_get_temp_dir(), 'curriculum-zip-');

        if (false === $path) {
            $this->repository->fail($id, 'Không thể chuẩn bị file ZIP để giải nén.');
            Storage::disk('r2')->delete($import->r2_key);

            return;
        }

        try {
            $source = Storage::disk('r2')->readStream($import->r2_key);

            if (false === $source) {
                throw new RuntimeException('Không thể đọc ZIP đã tải lên.');
            }

            $destination = fopen($path, 'w+b');

            if (false === $destination) {
                fclose($source);
                throw new RuntimeException('Không thể tạo file tạm để giải nén.');
            }

            try {
                $copied = stream_copy_to_stream($source, $destination, (int)$import->size + 1);
            } finally {
                fclose($source);
                fclose($destination);
            }

            if (false === $copied || (int)$copied !== (int)$import->size) {
                throw new RuntimeException('ZIP đã tải lên bị thiếu hoặc không đúng dung lượng.');
            }

            $file = new UploadedFile($path, $import->original_name, 'application/zip', null, true);
            $items = $this->archiveService->import($file, $import->owner);
            $this->repository->complete($id, $items);
        } catch (Throwable $exception) {
            $this->repository->fail($id, mb_substr($exception->getMessage(), 0, 1000));
            report($exception);
        } finally {
            @unlink($path);
            Storage::disk('r2')->delete($import->r2_key);
        }
    }

    /**
     * Mark an interrupted queue job as failed.
     *
     * @param string $id
     *
     * @return void
     */
    public function markInterrupted(string $id): void
    {
        $this->repository->fail($id, 'Giải nén bị gián đoạn. Vui lòng tải giáo trình lại.');
    }

    /**
     * Remove abandoned ZIPs and old import records.
     *
     * @return void
     */
    public function pruneExpired(): void
    {
        foreach ($this->repository->stale() as $import) {
            $this->repository->fail($import->id, 'Lượt tải giáo trình đã hết hạn. Vui lòng tải lại.');
            Storage::disk('r2')->delete($import->r2_key);
        }

        $this->repository->pruneFinished();
    }
}
