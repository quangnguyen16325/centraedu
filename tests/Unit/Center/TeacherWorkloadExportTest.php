<?php

namespace Tests\Unit\Center;

use App\Exports\TeacherWorkloadExport;
use App\Validators\Request\BaoCaoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\LazyCollection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class TeacherWorkloadExportTest extends TestCase
{
    /**
     * Export teacher workload with numeric class, session, and hour totals.
     *
     * @return void
     */
    public function testExportMapsTeacherWorkloadRow(): void
    {
        $row = (object)[
            'ho_ten_gv' => 'Nguyễn Văn A',
            'ma_gv' => '=GV001',
            'username' => 'teacher.a',
            'email_gv' => 'teacher@example.com',
            'tong_lop' => 3,
            'so_buoi' => 24,
            'tong_gio' => 36.5,
        ];
        $export = new TeacherWorkloadExport(LazyCollection::make([$row]));
        $mapped = $export->map($row);

        $this->assertSame("'=GV001", $mapped[1]);
        $this->assertSame(3, $mapped[3]);
        $this->assertSame(24, $mapped[4]);
        $this->assertSame(36.5, $mapped[5]);
        $this->assertSame('Số buổi hoàn thành', $export->headings()[4]);
        $this->assertSame('Tổng thời gian theo lịch (giờ)', $export->headings()[5]);
    }

    /**
     * Accept Excel export and reject the superseded CSV option.
     *
     * @return void
     */
    public function testTeacherWorkloadValidatorAcceptsExcelExport(): void
    {
        $validator = new BaoCaoValidator();
        $request = Request::create('/', 'GET', ['export' => 'xlsx']);

        $this->assertSame('xlsx', $validator->validateTeacherWorkloadFilters($request)['export']);

        $this->expectException(ValidationException::class);
        $validator->validateTeacherWorkloadFilters(
            Request::create('/', 'GET', ['export' => 'csv'])
        );
    }

    /**
     * Build a valid XLSX archive from the teacher-workload export.
     *
     * @return void
     */
    public function testExportBuildsXlsxWorkbook(): void
    {
        $content = Excel::raw(
            new TeacherWorkloadExport(LazyCollection::empty()),
            ExcelWriter::XLSX
        );

        $this->assertStringStartsWith('PK', $content);
        $this->assertGreaterThan(1000, strlen($content));
    }
}
