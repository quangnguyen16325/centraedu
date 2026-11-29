<?php

namespace Tests\Unit\Center;

use App\Constants\CenterClassTypeConstants;
use App\Exports\KaiwaHomeworkResultsExport;
use App\Validators\Request\BaoCaoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class KaiwaHomeworkResultsExportTest extends TestCase
{
    /**
     * Recognize Kaiwa from canonical and legacy program metadata.
     *
     * @return void
     */
    public function testRecognizesKaiwaProgramMetadata(): void
    {
        $canonical = (object)['program_line' => 'kaiwa', 'ten' => 'Giao tiếp', 'tags' => ''];
        $legacy = (object)['program_line' => null, 'ten' => 'Tiếng Nhật Kaiwa 1', 'tags' => ''];

        $this->assertSame(CenterClassTypeConstants::PROGRAM_LINE_KAIWA, CenterClassTypeConstants::resolveFromProgram($canonical));
        $this->assertSame(CenterClassTypeConstants::PROGRAM_LINE_KAIWA, CenterClassTypeConstants::resolveFromProgram($legacy));
    }

    /**
     * Export a complete Kaiwa homework result row.
     *
     * @return void
     */
    public function testExportMapsKaiwaHomeworkResult(): void
    {
        $row = (object)[
            'masv' => '=SV001',
            'ho_ten' => 'Nguyễn Văn A',
            'email' => 'student@example.com',
            'ten_lop' => 'Kaiwa 1',
            'ma_lop' => 'KW-01',
            'so_bai_phai_lam' => 30,
            'so_bai_da_lam' => 18,
            'so_bai_da_cham' => 16,
            'ti_le_hoan_thanh' => 60.0,
            'diem_trung_binh_percent' => 82.5,
        ];
        $export = new KaiwaHomeworkResultsExport(new Collection([$row]));
        $mapped = $export->map($row);

        $this->assertSame("'=SV001", $mapped[0]);
        $this->assertSame(30, $mapped[5]);
        $this->assertSame(18, $mapped[6]);
        $this->assertSame(60.0, $mapped[8]);
        $this->assertSame(82.5, $mapped[9]);
        $this->assertCount(10, $export->headings());
    }

    /**
     * Accept Excel export and reject unsupported export formats.
     *
     * @return void
     */
    public function testHomeworkResultsValidatorAcceptsExcelExport(): void
    {
        $validator = new BaoCaoValidator();
        $request = Request::create('/', 'GET', ['export' => 'xlsx']);

        $this->assertSame('xlsx', $validator->validateHomeworkResultsFilters($request)['export']);

        $this->expectException(ValidationException::class);
        $validator->validateHomeworkResultsFilters(
            Request::create('/', 'GET', ['export' => 'csv'])
        );
    }

    /**
     * Build a valid XLSX archive from the Kaiwa homework export.
     *
     * @return void
     */
    public function testExportBuildsXlsxWorkbook(): void
    {
        $content = Excel::raw(
            new KaiwaHomeworkResultsExport(collect()),
            ExcelWriter::XLSX
        );

        $this->assertStringStartsWith('PK', $content);
        $this->assertGreaterThan(1000, strlen($content));
    }
}
