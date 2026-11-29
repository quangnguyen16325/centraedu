<?php

namespace Tests\Unit\Center;

use App\Jobs\ImportCurriculumArchive;
use App\Repository\Center\CurriculumArchiveImportRepository;
use App\Repository\Center\TaiLieuRepository;
use App\Services\Center\CurriculumArchiveUploadService;
use App\Services\Center\CurriculumMaterialArchiveService;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Storage;
use Mockery;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

class CurriculumArchiveUploadServiceTest extends TestCase
{
    /**
     * Create a signed R2 upload without receiving the archive in PHP.
     *
     * @return void
     */
    public function test_initiate_creates_direct_upload(): void
    {
        $disk = Mockery::mock();
        $disk->shouldReceive('temporaryUploadUrl')->once()->andReturn([
            'url' => 'https://r2.example.test/upload',
            'headers' => [],
        ]);
        Storage::shouldReceive('disk')->with('r2')->once()->andReturn($disk);
        $repository = $this->createMock(CurriculumArchiveImportRepository::class);
        $repository->expects($this->once())->method('create')->with($this->callback(function (array $data): bool {
            return 'teacher@example.com' === $data['owner']
                && 'lessons.zip' === $data['original_name']
                && 300 * 1024 * 1024 === $data['size']
                && 'awaiting_upload' === $data['status'];
        }));
        $archiveService = $this->createMock(CurriculumMaterialArchiveService::class);

        $result = (new CurriculumArchiveUploadService($repository, $archiveService))
            ->initiate('teacher@example.com', 'lessons.zip', 300 * 1024 * 1024);

        $this->assertSame('https://r2.example.test/upload', $result['url']);
        $this->assertNotEmpty($result['id']);
    }

    /**
     * Reject ZIP uploads beyond the direct upload limit.
     *
     * @return void
     */
    public function test_initiate_rejects_oversized_zip(): void
    {
        $repository = $this->createMock(CurriculumArchiveImportRepository::class);
        $repository->expects($this->never())->method('create');
        $archiveService = $this->createMock(CurriculumMaterialArchiveService::class);
        $this->expectException(RuntimeException::class);

        (new CurriculumArchiveUploadService($repository, $archiveService))
            ->initiate('teacher@example.com', 'lessons.zip', 501 * 1024 * 1024);
    }

    /**
     * Queue extraction only after the signed upload reaches R2.
     *
     * @return void
     */
    public function test_enqueue_verifies_uploaded_size(): void
    {
        Bus::fake();
        Storage::fake('r2');
        $key = 'center_tailieu/curriculum/imports/example.zip';
        Storage::disk('r2')->put($key, 'archive');
        $repository = $this->createMock(CurriculumArchiveImportRepository::class);
        $repository->method('findForOwner')->willReturn((object)[
            'status' => 'awaiting_upload',
            'created_at' => now(),
            'r2_key' => $key,
            'size' => 7,
        ]);
        $repository->expects($this->once())->method('transition')->with('example', 'awaiting_upload', 'queued')->willReturn(true);
        $archiveService = $this->createMock(CurriculumMaterialArchiveService::class);

        (new CurriculumArchiveUploadService($repository, $archiveService))->enqueue('example', 'teacher@example.com');

        Bus::assertDispatched(ImportCurriculumArchive::class);
    }

    /**
     * Extract an R2 archive in the worker and remove the source ZIP.
     *
     * @return void
     */
    public function test_process_extracts_archive_and_cleans_up_source(): void
    {
        Storage::fake('r2');
        $path = tempnam(sys_get_temp_dir(), 'curriculum-test-');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);
        $zip->addFromString('K1L1.pdf', '%PDF-1.4 sample');
        $zip->close();
        $key = 'center_tailieu/curriculum/imports/example.zip';
        Storage::disk('r2')->put($key, file_get_contents($path));
        $repository = $this->createMock(CurriculumArchiveImportRepository::class);
        $repository->method('find')->willReturn((object)[
            'r2_key' => $key,
            'original_name' => 'lessons.zip',
            'owner' => 'teacher@example.com',
            'size' => filesize($path),
        ]);
        $repository->expects($this->once())->method('transition')->with('example', 'queued', 'processing')->willReturn(true);
        $repository->expects($this->once())->method('complete')->with('example', $this->callback(function (array $items): bool {
            return 1 === count($items) && 'K1L1.pdf' === $items[0]['ten'];
        }));
        $materialRepository = $this->createMock(TaiLieuRepository::class);
        $materialRepository->expects($this->once())->method('store')->willReturn(42);

        try {
            $service = new CurriculumArchiveUploadService($repository, new CurriculumMaterialArchiveService($materialRepository));
            $service->process('example');

            $this->assertFalse(Storage::disk('r2')->exists($key));
            $this->assertCount(1, Storage::disk('r2')->allFiles('center_tailieu/curriculum'));
        } finally {
            unlink($path);
        }
    }
}
