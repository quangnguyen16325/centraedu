<?php

namespace Tests\Unit\Center;

use App\Exports\TeacherHistoryExport;
use App\Validators\Request\BaoCaoValidator;
use Illuminate\Http\Request;
use Illuminate\Support\LazyCollection;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Excel as ExcelWriter;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class TeacherHistoryExportTest extends TestCase
{
    /**
     * Export teacher history with separate actual and standard durations.
     *
     * @return void
     */
    public function testExportMapsTeacherHistoryRow(): void
    {
        $row = (object)[
            'teacher_code' => '=GV001',
            'teacher_name' => 'Nguyễn Văn A',
            'email_label' => 'teacher@example.com',
            'ten_lop' => 'Lớp A',
            'course_name' => 'Khóa học A',
            'class_date_label' => '15/11/2026',
            'session_slot_label' => '08:00 - 09:30',
            'session_name' => 'Buổi 1',
            'session_code_label' => '#100',
            'platform_label' => 'Zoom',
            'joined_time_label' => '08:02:00',
            'left_time_label' => '09:27:00',
            'actual_duration_minutes' => 85,
            'standard_duration_minutes' => 90,
            'teaching_result' => 'Đã dạy',
            'note_label' => '—',
        ];
        $export = new TeacherHistoryExport(LazyCollection::make([$row]));
        $mapped = $export->map($row);

        $this->assertSame(1, $mapped[0]);
        $this->assertSame("'=GV001", $mapped[1]);
        $this->assertSame(85, $mapped[13]);
        $this->assertSame(90, $mapped[14]);
        $this->assertSame('Thời lượng dạy thực tế (phút)', $export->headings()[13]);
        $this->assertSame('Thời lượng chuẩn (phút)', $export->headings()[14]);
    }

    /**
     * Accept Excel export and reject the superseded CSV option.
     *
     * @return void
     */
    public function testTeacherHistoryValidatorAcceptsExcelExport(): void
    {
        $validator = new BaoCaoValidator();
        $request = Request::create('/', 'GET', ['export' => 'xlsx']);

        $this->assertSame('xlsx', $validator->validateTeacherHistoryFilters($request)['export']);

        $this->expectException(ValidationException::class);
        $validator->validateTeacherHistoryFilters(
            Request::create('/', 'GET', ['export' => 'csv'])
        );
    }

    /**
     * Build a valid XLSX archive from the teacher-history export.
     *
     * @return void
     */
    public function testExportBuildsXlsxWorkbook(): void
    {
        $content = Excel::raw(
            new TeacherHistoryExport(LazyCollection::empty()),
            ExcelWriter::XLSX
        );

        $this->assertStringStartsWith('PK', $content);
        $this->assertGreaterThan(1000, strlen($content));
    }
}
