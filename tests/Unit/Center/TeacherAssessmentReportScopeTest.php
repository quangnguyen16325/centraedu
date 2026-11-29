<?php

namespace Tests\Unit\Center;

use App\Handler\Center\GiangVien\TeacherAssessmentReportHandler;
use App\Repository\Center\TeacherAssessmentReportRepository;
use App\Services\Center\StudentCurriculumService;
use Mockery;
use ReflectionMethod;
use Tests\TestCase;

class TeacherAssessmentReportScopeTest extends TestCase
{
    /**
     * List every assigned class while keeping JLPT curriculum selection.
     *
     * @return void
     */
    public function testReportListsAllClassesAndKeepsJlptProgramScope(): void
    {
        $classes = collect([
            (object)['id' => 10, 'ten_lop' => 'JLPT N4', 'ma_lop' => 'N4'],
            (object)['id' => 20, 'ten_lop' => 'Kaiwa', 'ma_lop' => 'KW'],
        ]);
        $chapters = collect([
            (object)['program_id' => 1, 'lessons' => collect([
                (object)['content_type' => 'center_exam', 'source_id' => 11],
                (object)['content_type' => 'quiz', 'source_id' => 12],
                (object)['content_type' => 'homework', 'source_id' => 13],
            ])],
            (object)['program_id' => 2, 'lessons' => collect([
                (object)['content_type' => 'homework', 'source_id' => 99],
            ])],
        ]);
        $assessments = collect([
            (object)['key' => 'exam:11', 'type' => 'exam', 'name' => 'Thi JLPT'],
            (object)['key' => 'quiz:12', 'type' => 'quiz', 'name' => 'Kiểm tra JLPT'],
            (object)['key' => 'homework:13', 'type' => 'homework', 'name' => 'Bài tập JLPT'],
            (object)['key' => 'homework:14', 'type' => 'homework', 'name' => 'Bài tập thêm ở lớp'],
        ]);

        $repository = Mockery::mock(TeacherAssessmentReportRepository::class);
        $repository->shouldReceive('getClasses')->once()->with(false, [10, 20])->andReturn($classes);
        $repository->shouldReceive('getProgramsByIds')->once()->with([1, 2])->andReturn(collect([
            1 => (object)['id' => 1, 'ten' => 'N4', 'tags' => '', 'program_line' => 'jlpt'],
            2 => (object)['id' => 2, 'ten' => 'Kaiwa', 'tags' => '', 'program_line' => 'kaiwa'],
        ]));
        $repository->shouldReceive('getAssessments')->once()->with(10, [
            'exam' => [11],
            'quiz' => [12],
            'homework' => [13],
        ])->andReturn($assessments);

        $curriculumService = Mockery::mock(StudentCurriculumService::class);
        $curriculumService->shouldReceive('getClassProgramIdsForClasses')->once()->with($classes)->andReturn([
            10 => [1, 2],
            20 => [2],
        ]);
        $curriculumService->shouldReceive('getCurriculaByLhpIds')->once()->with([10])->andReturn([10 => $chapters]);
        $curriculumService->shouldReceive('flattenLessons')->once()->andReturnUsing(
            fn ($selectedChapters) => $selectedChapters->flatMap(fn ($chapter) => $chapter->lessons)
        );

        $data = (new TeacherAssessmentReportHandler($repository, $curriculumService))
            ->getPageData(false, [10, 20], ['class_id' => 10]);

        $this->assertSame([10, 20], $data['classes']->pluck('id')->all());
        $this->assertSame(['exam:11', 'quiz:12', 'homework:13', 'homework:14'], $data['assessments']->pluck('key')->all());
    }

    /**
     * Include every linked program assessment for a non-JLPT class.
     *
     * @return void
     */
    public function testReportIncludesAllProgramAndClassAssessmentsOutsideJlpt(): void
    {
        $classes = collect([(object)['id' => 20, 'ten_lop' => 'Kaiwa', 'ma_lop' => 'KW']]);
        $chapters = collect([
            (object)['program_id' => 2, 'lessons' => collect([(object)['content_type' => 'homework', 'source_id' => 99]])],
            (object)['program_id' => 3, 'lessons' => collect([(object)['content_type' => 'quiz', 'source_id' => 77]])],
            (object)['lessons' => collect([(object)['content_type' => 'homework', 'source_id' => 55]])],
        ]);
        $assessments = collect([
            (object)['key' => 'homework:99', 'type' => 'homework', 'name' => 'Bài tập chương trình'],
            (object)['key' => 'quiz:77', 'type' => 'quiz', 'name' => 'Quiz chương trình'],
            (object)['key' => 'homework:55', 'type' => 'homework', 'name' => 'Bài tập trong chương của lớp'],
            (object)['key' => 'exam:88', 'type' => 'exam', 'name' => 'Bài thi thêm ở lớp'],
        ]);

        $repository = Mockery::mock(TeacherAssessmentReportRepository::class);
        $repository->shouldReceive('getClasses')->once()->with(false, [20])->andReturn($classes);
        $repository->shouldReceive('getProgramsByIds')->once()->with([2, 3])->andReturn(collect([
            2 => (object)['id' => 2, 'ten' => 'Kaiwa', 'tags' => '', 'program_line' => 'kaiwa'],
            3 => (object)['id' => 3, 'ten' => 'Java', 'tags' => '', 'program_line' => 'other'],
        ]));
        $repository->shouldReceive('getAssessments')->once()->with(20, [
            'exam' => [],
            'quiz' => [77],
            'homework' => [99, 55],
        ])->andReturn($assessments);

        $curriculumService = Mockery::mock(StudentCurriculumService::class);
        $curriculumService->shouldReceive('getClassProgramIdsForClasses')->once()->with($classes)->andReturn([20 => [2, 3]]);
        $curriculumService->shouldReceive('getCurriculaByLhpIds')->once()->with([20])->andReturn([20 => $chapters]);
        $curriculumService->shouldReceive('flattenLessons')->once()->andReturnUsing(
            fn ($selectedChapters) => $selectedChapters->flatMap(fn ($chapter) => $chapter->lessons)
        );

        $data = (new TeacherAssessmentReportHandler($repository, $curriculumService))
            ->getPageData(false, [20], ['class_id' => 20]);

        $this->assertSame([20], $data['classes']->pluck('id')->all());
        $this->assertSame(['homework:99', 'quiz:77', 'homework:55', 'exam:88'], $data['assessments']->pluck('key')->all());
    }

    /**
     * Show submitted homework scores and automatically graded answers.
     *
     * @return void
     */
    public function testHomeworkReportUsesSubmittedResults(): void
    {
        $repository = Mockery::mock(TeacherAssessmentReportRepository::class);
        $repository->shouldReceive('getFirstAttempts')->once()->with('homework', 13, 10, null, null)->andReturn(collect([
            (object)['id' => 7, 'masv' => 'SV1', 'hodem' => 'Nguyen', 'ten' => 'An', 'ngay_nop' => '2026-11-10 10:00:00', 'final_score' => 8, 'diem' => 7],
        ]));
        $repository->shouldReceive('getQuestions')->once()->with('homework', 13)->andReturn(collect([
            (object)['id' => 31, 'type' => 'single_choice', 'auto_gradeable' => 1, 'content' => 'Câu 1'],
        ]));
        $repository->shouldReceive('getHomeworkAnswers')->once()->with([7])->andReturn(collect([
            7 => collect([(object)['bai_tap_question_id' => 31, 'is_correct' => 1]]),
        ]));
        $repository->shouldReceive('getStudentsForClass')->once()->with(10)->andReturn(collect([
            (object)['masv' => 'SV1', 'hodem' => 'Nguyen', 'ten' => 'An'],
            (object)['masv' => 'SV2', 'hodem' => 'Tran', 'ten' => 'Binh'],
        ]));

        $handler = new TeacherAssessmentReportHandler($repository, Mockery::mock(StudentCurriculumService::class));
        $report = (new ReflectionMethod($handler, 'buildReport'))
            ->invoke($handler, (object)['type' => 'homework', 'id' => 13], 10, null, null);

        $this->assertSame(8, $report['students'][0]['score']);
        $this->assertSame(1, $report['students'][0]['correct']);
        $this->assertSame(1, $report['students'][0]['total']);
        $this->assertTrue($report['students'][0]['results']['31']);
        $this->assertNull($report['students'][1]['score']);
    }
}
