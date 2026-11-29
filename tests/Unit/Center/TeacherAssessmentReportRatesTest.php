<?php

namespace Tests\Unit\Center;

use App\Exports\TeacherAssessmentReportExport;
use App\Handler\Center\GiangVien\TeacherAssessmentReportHandler;
use App\Repository\Center\TeacherAssessmentReportRepository;
use App\Services\Center\StudentCurriculumService;
use Mockery;
use ReflectionMethod;
use Tests\TestCase;

class TeacherAssessmentReportRatesTest extends TestCase
{
    /**
     * Use the full class for rates while keeping answer counts separate.
     *
     * @return void
     */
    public function testRatesIncludeStudentsWithoutAnAttempt(): void
    {
        $repository = Mockery::mock(TeacherAssessmentReportRepository::class);
        $repository->shouldReceive('getFirstAttempts')->once()->with('exam', 10, 50, null, null)->andReturn(collect([
            (object)['id' => 1, 'masv' => 'SV1', 'hodem' => 'Student', 'ten' => 'One', 'answers' => '{"100":1}', 'submitted_at' => '2026-11-01 10:00:00', 'score' => 1],
            (object)['id' => 2, 'masv' => 'SV2', 'hodem' => 'Student', 'ten' => 'Two', 'answers' => '{"100":2}', 'submitted_at' => '2026-11-01 10:01:00', 'score' => 0],
            (object)['id' => 3, 'masv' => 'SV3', 'hodem' => 'Student', 'ten' => 'Three', 'answers' => '{"100":2}', 'submitted_at' => '2026-11-01 10:02:00', 'score' => 0],
        ]));
        $repository->shouldReceive('isRandomExam')->once()->with(10)->andReturn(false);
        $repository->shouldReceive('getQuestions')->once()->with('exam', 10)->andReturn(collect([
            (object)[
                'id' => 100,
                'type' => 'single_choice',
                'content' => 'Question',
                'answers' => collect([
                    (object)['id' => 1, 'content' => 'Right', 'is_correct' => 1],
                    (object)['id' => 2, 'content' => 'Wrong', 'is_correct' => 0],
                ]),
            ],
        ]));
        $repository->shouldReceive('getStudentsForClass')->once()->with(50)->andReturn(collect(
            array_map(fn (int $id): object => (object)['masv' => 'SV' . $id, 'hodem' => 'Student', 'ten' => (string)$id], range(1, 6))
        ));

        $handler = new TeacherAssessmentReportHandler($repository, Mockery::mock(StudentCurriculumService::class));
        $report = (new ReflectionMethod($handler, 'buildReport'))->invoke($handler, (object)['type' => 'exam', 'id' => 10], 50, null, null);
        $question = $report['questions'][0];

        $this->assertSame(6, $report['class_student_count']);
        $this->assertSame('2026-11-01', $report['first_submission_date']);
        $this->assertSame(1, $question['correct']);
        $this->assertSame(2, $question['wrong']);
        $this->assertSame(16.7, $question['correct_rate']);
        $this->assertSame(83.3, $question['wrong_rate']);

        $export = new TeacherAssessmentReportExport((object)['ten_lop' => 'Class', 'ma_lop' => 'C1'], (object)['name' => 'Exam'], $report, null, null);
        $rows = $export->array();

        $this->assertSame('1/6', $rows[13][3]);
        $this->assertSame('2/6', $rows[14][3]);
        $this->assertSame(0.167, $rows[15][3]);
        $this->assertSame(0.833, $rows[16][3]);
    }
}
