<?php

namespace Tests\Unit\Center;

use App\Exports\StudentStatusExport;
use App\Validators\Request\BaoCaoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\LazyCollection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class StudentStatusExportTest extends TestCase
{
    /**
     * Export a complete student-status row with numeric metrics.
     *
     * @return void
     */
    public function testExportMapsStudentStatusRow(): void
    {
        $row = (object)[
            'ho_ten' => '=Nguyễn Văn A',
            'masv' => 'SV001',
            'course_name_display' => 'N5',
            'ten_lop' => 'Lớp N5-01',
            'start_date_display' => '01/01/2026',
            'end_date_display' => '31/03/2026',
            'access_status_label' => 'Đang truy cập',
            'avg_exam_score_display' => '8.5',
            'result_status_label' => 'Đạt',
            'late_count' => 2,
            'leave_over_limit_count' => 1,
        ];
        $export = new StudentStatusExport(LazyCollection::make([$row]));
        $mapped = $export->map($row);

        $this->assertSame(1, $mapped[0]);
        $this->assertSame("'=Nguyễn Văn A (SV001)", $mapped[1]);
        $this->assertSame(8.5, $mapped[7]);
        $this->assertSame(2, $mapped[9]);
        $this->assertSame(1, $mapped[10]);
        $this->assertCount(11, $export->headings());
    }

    /**
     * Accept Excel export and reject unsupported export formats.
     *
     * @return void
     */
    public function testStudentStatusValidatorAcceptsExcelExport(): void
    {
        $validator = new BaoCaoValidator();
        $request = Request::create('/', 'GET', ['export' => 'xlsx']);

        $this->assertSame('xlsx', $validator->validateStudentStatusFilters($request)['export']);

        $this->expectException(ValidationException::class);
        $validator->validateStudentStatusFilters(
            Request::create('/', 'GET', ['export' => 'csv'])
        );
    }

    /**
     * Build a valid XLSX archive from the student-status export.
     *
     * @return void
     */
    public function testExportBuildsXlsxWorkbook(): void
    {
        $content = Excel::raw(
            new StudentStatusExport(LazyCollection::empty()),
            ExcelWriter::XLSX
        );

        $this->assertStringStartsWith('PK', $content);
        $this->assertGreaterThan(1000, strlen($content));
    }
}
