<?php

namespace Tests\Unit\Security;

use App\Exports\CenterAttendanceExport;
use App\Exports\DanhGiaTheoLopExports;
use Illuminate\Support\Collection;
use Tests\TestCase;

class XssAndSpreadsheetSanitizationTest extends TestCase
{
    public function testExamTakeTemplatesAvoidInnerHtmlForUploadFilenames(): void
    {
        $views = [
            resource_path('views/trungtam/hocvien/partials/class_exam_take_scripts.blade.php'),
            resource_path('views/trungtam/hocvien/partials/thi_take_scripts.blade.php'),
        ];

        foreach ($views as $viewPath) {
            $content = file_get_contents($viewPath);
            $this->assertIsString($content);
            $this->assertStringNotContainsString("status.innerHTML = '<i class=\"fa fa-paperclip\"></i> Tep hien tai: <strong>' + label", $content);
            $this->assertStringContainsString('strong.textContent = String(label);', $content);
        }
    }

    public function testExamAndPlacementReviewTemplatesSanitizeFillBlankContentWithRenderSafeHtml(): void
    {
        $views = [
            resource_path('views/trungtam/hocvien/class_exam_review.blade.php'),
            resource_path('views/trungtam/hocvien/thi_review.blade.php'),
            resource_path('views/trungtam/entrance/partials/placement_result_review.blade.php'),
        ];

        foreach ($views as $viewPath) {
            $content = file_get_contents($viewPath);
            $this->assertIsString($content);
            $this->assertStringContainsString("\$cContent = render_safe_html((string) (\$opts['content'] ?? \$q->content ?? ''));", $content);
        }

        $quizReview = file_get_contents(resource_path('views/trungtam/hocvien/quiz_review.blade.php'));
        $this->assertIsString($quizReview);
        $this->assertStringContainsString("\$content = render_safe_html((string) (\$opts['content'] ?? \$q->content ?? ''));", $quizReview);
        $this->assertStringContainsString('e($ans ?: \'___\')', $quizReview);
        $this->assertStringContainsString('e($correct)', $quizReview);

        $sanitized = render_safe_html('<script>alert(1)</script><img src=x onerror=alert(2)>Điền vào [đáp án]');
        $this->assertStringNotContainsString('<script', $sanitized);
        $this->assertStringNotContainsString('onerror', $sanitized);
        $this->assertStringContainsString('[đáp án]', $sanitized);
    }

    public function testCenterAttendanceExportNeutralizesSpreadsheetFormulaInjection(): void
    {
        $export = new CenterAttendanceExport(
            (object)['ten_lop' => '=HYPERLINK("http://evil","Click")', 'tenhocphan' => '+SUM(A1:A2)'],
            '2026-11-25',
            '@CMD("calc")',
            new Collection([
                (object)[
                    'masv' => '-1+1',
                    'hodem' => '=cmd|\' /C calc\'!A0',
                    'ten' => 'Student',
                    'trang_thai' => 'present',
                    'ghichu' => "\t=2+2",
                ],
                (object)[
                    'masv' => 'SV001',
                    'hodem' => 'Nguyen',
                    'ten' => 'An',
                    'trang_thai' => 'absent',
                    'ghichu' => 'Normal note',
                ],
            ])
        );

        $rows = $export->array();

        $this->assertSame("'=HYPERLINK(\"http://evil\",\"Click\")", $rows[1][1]);
        $this->assertSame("'+SUM(A1:A2)", $rows[2][1]);
        $this->assertSame("'@CMD(\"calc\")", $rows[4][1]);
        $this->assertSame("'-1+1", $rows[7][1]);
        $this->assertSame("'=cmd|' /C calc'!A0 Student", $rows[7][2]);
        $this->assertSame("'\t=2+2", $rows[7][4]);
        $this->assertSame('SV001', $rows[8][1]);
        $this->assertSame('Normal note', $rows[8][4]);
    }

    public function testDanhGiaTheoLopExportSanitizesFormulasWhilePreservingNumericScores(): void
    {
        $export = new DanhGiaTheoLopExports(
            [
                [1, '=1+1', 'An', 'SV01', 92, '', '+cmd'],
                [2, 'Tran', 'Binh', 'SV02', 85.5, '', '  =SUM(A1:A9)'],
            ],
            [],
            (object)['tenlop' => '=20IT1'],
            (object)['hocky' => 1, 'nambatdau' => 2026, 'namketthuc' => 2027]
        );

        $rows = $export->array();

        $this->assertSame(1, $rows[0][0]);
        $this->assertSame("'=1+1", $rows[0][1]);
        $this->assertSame(92, $rows[0][4]);
        $this->assertSame("'+cmd", $rows[0][6]);
        $this->assertSame(85.5, $rows[1][4]);
        $this->assertSame("'  =SUM(A1:A9)", $rows[1][6]);
    }
}
