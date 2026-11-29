<?php

namespace Tests\Unit\Center;

use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Center\CenterReferralRepository;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterExamPublicationService;
use App\Services\Center\CenterReferralTrackingService;
use App\Services\Center\ExamResultEmailService;
use App\Services\Center\ExamResultPresentationService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class PublicExamStartConfigTest extends TestCase
{
    private MockInterface $examHandler;

    private PublicExamHandler $handler;

    /**
     * Build the handler with a mocked exam handler.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();

        $this->examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);
        $this->examHandler->shouldReceive('getSections')->with(10)->andReturn(collect([
            (object)['section_code' => 'vocabulary', 'section_name' => 'Vocabulary', 'skill_code' => 'knowledge', 'duration_minutes' => 25],
            (object)['section_code' => 'grammar', 'section_name' => '', 'skill_code' => null, 'duration_minutes' => null],
            (object)['section_code' => 'listening', 'section_name' => 'Listening', 'skill_code' => 'listening', 'duration_minutes' => 30],
            (object)['section_code' => '', 'section_name' => 'Broken', 'skill_code' => null, 'duration_minutes' => 0],
        ]));
        $this->examHandler->shouldReceive('resolvePublicPracticeMode')->andReturn('flexible');
        $this->examHandler->shouldReceive('allowsFlexiblePublicPractice')->andReturn(true);

        $this->handler = new PublicExamHandler(
            $this->examHandler,
            Mockery::mock(ExamResultEmailService::class),
            Mockery::mock(CenterReferralTrackingService::class),
            Mockery::mock(CenterReferralRepository::class),
            Mockery::mock(ExamResultPresentationService::class),
            new CenterDeviceDetectionService(),
            Mockery::mock(CenterExamPublicationService::class)
        );
    }

    /**
     * Count answerable questions per section the same way as the start screen did before.
     *
     * @return void
     */
    public function testStartConfigCountsAnswerableQuestionsPerSection(): void
    {
        $this->examHandler->shouldReceive('getPreviewQuestions')->once()->with(10)->andReturn($this->previewQuestions());

        $config = $this->handler->buildStartConfig($this->exam('fixed'));

        $this->assertSame(['vocabulary', 'grammar', 'listening'], array_column($config['sections'], 'section_code'));
        $this->assertSame([2, 2, 0], array_column($config['sections'], 'question_count'));
        $this->assertSame('GRAMMAR', $config['sections'][1]['section_name']);
        $this->assertSame([25, 0, 30], array_column($config['sections'], 'duration_minutes'));
        $this->assertSame([30, 45, 60, 90, 120], array_column($config['duration_options'], 'value'));
        $this->assertSame(60, $config['default_duration_minutes']);
        $this->assertTrue($config['allows_flexible_section_pick']);
    }

    /**
     * Start submission only needs section codes, so it must not build preview questions.
     *
     * @return void
     */
    public function testStartSubmissionConfigSkipsQuestionLoading(): void
    {
        $this->examHandler->shouldNotReceive('getPreviewQuestions');

        $config = $this->handler->buildStartConfig($this->exam('random_per_student'), false);

        $this->assertSame(['vocabulary', 'grammar', 'listening'], array_column($config['sections'], 'section_code'));
        $this->assertTrue($config['allows_flexible_section_pick']);
    }

    /**
     * Random exams reuse cached section counts across visitors.
     *
     * @return void
     */
    public function testRandomExamReusesCachedSectionCounts(): void
    {
        $this->examHandler->shouldReceive('getPreviewQuestions')->once()->with(10)->andReturn($this->previewQuestions());

        $first = $this->handler->buildStartConfig($this->exam('random_per_student'));
        $second = $this->handler->buildStartConfig($this->exam('random_per_student'));

        $this->assertSame([2, 2, 0], array_column($first['sections'], 'question_count'));
        $this->assertSame($first, $second);
    }

    /**
     * Fixed exams keep reading live question counts.
     *
     * @return void
     */
    public function testFixedExamCountsAreNotCached(): void
    {
        $this->examHandler->shouldReceive('getPreviewQuestions')->twice()->with(10)->andReturn($this->previewQuestions());

        $this->handler->buildStartConfig($this->exam('fixed'));
        $this->handler->buildStartConfig($this->exam('fixed'));
    }

    /**
     * Build one exam row.
     *
     * @param string $generationMode
     *
     * @return object
     */
    private function exam(string $generationMode): object
    {
        return (object)[
            'id' => 10,
            'duration_minutes' => 60,
            'question_generation_mode' => $generationMode,
        ];
    }

    /**
     * Build preview questions with a display-only header and nested reading questions.
     *
     * @return Collection
     */
    private function previewQuestions(): Collection
    {
        return collect([
            (object)['id' => 1, 'parent_id' => null, 'section_code' => 'vocabulary', 'type' => 'single'],
            (object)['id' => 2, 'parent_id' => null, 'section_code' => 'vocabulary', 'type' => 'group_header'],
            (object)['id' => 3, 'parent_id' => null, 'section_code' => 'vocabulary', 'type' => 'single'],
            (object)['id' => 4, 'parent_id' => null, 'section_code' => 'grammar', 'type' => 'DOC_DOAN_TRAC_NGHIEM'],
            (object)['id' => 5, 'parent_id' => 4, 'section_code' => 'grammar', 'type' => 'single'],
            (object)['id' => 6, 'parent_id' => 4, 'section_code' => 'grammar', 'type' => 'single'],
            (object)['id' => 7, 'parent_id' => null, 'section_code' => ' ', 'type' => 'single'],
        ]);
    }
}
