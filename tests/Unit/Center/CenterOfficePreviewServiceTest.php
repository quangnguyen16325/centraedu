<?php

namespace Tests\Unit\Center;

use App\Repository\Center\TaiLieuRepository;
use App\Services\Center\CenterOfficePreviewService;
use Illuminate\Support\Facades\Storage;
use Mockery;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;
use ZipArchive;

class CenterOfficePreviewServiceTest extends TestCase
{
    /**
     * Render a private Excel file without a public URL.
     *
     * @return void
     */
    public function testExcelPreviewWorksWithoutLibreOffice(): void
    {
        Storage::fake('r2');
        config()->set('filesystems.disks.r2.url', 'http://localhost/storage/r2_local');
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getActiveSheet()->setCellValue('A1', 'Buổi học');
        $spreadsheet->getActiveSheet()->setCellValue('A2', 'K1L1');
        $basePath = tempnam(sys_get_temp_dir(), 'office-test-');
        $path = $basePath . '.xlsx';
        unlink($basePath);
        (new Xlsx($spreadsheet))->save($path);
        Storage::disk('r2')->put('center_tailieu/lesson.xlsx', file_get_contents($path));
        unlink($path);
        $spreadsheet->disconnectWorksheets();

        $response = $this->service('lesson.xlsx')->preview(42);

        $this->assertStringContainsString('text/html', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('Buổi học', $response->getContent());
        $this->assertStringContainsString('K1L1', $response->getContent());
    }

    /**
     * Render a private DOCX file without a public URL.
     *
     * @return void
     */
    public function testDocxPreviewWorksWithoutLibreOffice(): void
    {
        Storage::fake('r2');
        config()->set('filesystems.disks.r2.url', 'http://localhost/storage/r2_local');
        $basePath = tempnam(sys_get_temp_dir(), 'office-test-');
        $path = $basePath . '.docx';
        unlink($basePath);
        $zip = new ZipArchive();
        $zip->open($path, ZipArchive::CREATE);
        $zip->addFromString('word/document.xml', '<?xml version="1.0"?><w:document xmlns:w="http://schemas.openxmlformats.org/wordprocessingml/2006/main"><w:body><w:p><w:r><w:t>K1L2 &amp; ôn tập</w:t></w:r></w:p></w:body></w:document>');
        $zip->close();
        Storage::disk('r2')->put('center_tailieu/lesson.docx', file_get_contents($path));
        unlink($path);

        $response = $this->service('lesson.docx')->preview(42);

        $this->assertStringContainsString('text/html', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('K1L2 &amp; ôn tập', $response->getContent());
    }

    /**
     * Build a preview service for a private material.
     *
     * @param string $fileName
     *
     * @return CenterOfficePreviewService
     */
    private function service(string $fileName): CenterOfficePreviewService
    {
        $repository = Mockery::mock(TaiLieuRepository::class);
        $repository->shouldReceive('find')->once()->with(42)->andReturn((object)[
            'file_name' => $fileName,
            'file_path' => 'http://localhost/storage/r2_local/center_tailieu/' . $fileName,
        ]);

        return new CenterOfficePreviewService($repository, '/missing/soffice');
    }
}
