<?php

namespace Tests\Unit\Center;

use App\Repository\Center\TaiLieuRepository;
use App\Services\Center\CurriculumMaterialArchiveService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;
use ZipArchive;

class CurriculumMaterialArchiveServiceTest extends TestCase
{
    /**
     * Store ZIP documents as individually selectable materials.
     *
     * @return void
     */
    public function test_import_creates_one_material_per_document(): void
    {
        Storage::fake('r2');
        $file = $this->archive([
            'Lessons/K1L10.pdf' => '%PDF-1.4 tenth',
            'Lessons/K1L2.pdf' => '%PDF-1.4 second',
            '__MACOSX/._K1L2.pdf' => 'metadata',
        ]);
        $repository = $this->createMock(TaiLieuRepository::class);
        $records = [];
        $repository->expects($this->exactly(2))
            ->method('store')
            ->willReturnCallback(function (array $data) use (&$records): int {
                $records[] = $data;

                return count($records);
            });

        try {
            $items = (new CurriculumMaterialArchiveService($repository))->import($file, 'teacher@example.com');

            $this->assertSame(['K1L2.pdf', 'K1L10.pdf'], array_column($items, 'ten'));
            $this->assertSame(['K1L2.pdf', 'K1L10.pdf'], array_column($records, 'file_name'));
            $this->assertSame(['pdf', 'pdf'], array_column($records, 'loai'));
            $this->assertCount(2, Storage::disk('r2')->allFiles('center_tailieu/curriculum'));
        } finally {
            unlink($file->getRealPath());
        }
    }

    /**
     * Reject archives without supported curriculum documents.
     *
     * @return void
     */
    public function test_import_rejects_archive_without_documents(): void
    {
        Storage::fake('r2');
        $file = $this->archive(['notes.txt' => 'Not a supported document']);
        $repository = $this->createMock(TaiLieuRepository::class);
        $repository->expects($this->never())->method('store');

        try {
            $this->expectException(RuntimeException::class);
            (new CurriculumMaterialArchiveService($repository))->import($file, 'teacher@example.com');
        } finally {
            unlink($file->getRealPath());
        }
    }

    /**
     * Reject archive paths that escape their directory.
     *
     * @return void
     */
    public function test_import_rejects_parent_directory_paths(): void
    {
        Storage::fake('r2');
        $file = $this->archive(['../K1L1.pdf' => '%PDF-1.4']);
        $repository = $this->createMock(TaiLieuRepository::class);
        $repository->expects($this->never())->method('store');

        try {
            $this->expectException(RuntimeException::class);
            (new CurriculumMaterialArchiveService($repository))->import($file, 'teacher@example.com');
        } finally {
            unlink($file->getRealPath());
        }
    }

    /**
     * Reject archives beyond the configured compressed size limit.
     *
     * @return void
     */
    public function test_import_rejects_oversized_archive(): void
    {
        config()->set('center_curriculum.archive_max_mb', 1);
        $file = UploadedFile::fake()->create('curriculum.zip', 2 * 1024, 'application/zip');
        $repository = $this->createMock(TaiLieuRepository::class);
        $repository->expects($this->never())->method('store');

        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('File ZIP vượt quá dung lượng tối đa 1 MB.');

        (new CurriculumMaterialArchiveService($repository))->import($file, 'teacher@example.com');
    }

    /**
     * Create a temporary ZIP upload.
     *
     * @param array $entries
     *
     * @return UploadedFile
     */
    private function archive(array $entries): UploadedFile
    {
        $path = tempnam(sys_get_temp_dir(), 'curriculum-zip-');
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::OVERWRITE);

        foreach ($entries as $name => $content) {
            $zip->addFromString($name, $content);
        }

        $zip->close();

        return new UploadedFile($path, 'curriculum.zip', 'application/zip', null, true);
    }
}
