<?php

namespace Tests\Unit\Center;

use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\CenterFrontendHandler;
use Carbon\Carbon;
use ReflectionClass;
use Tests\TestCase;

class JlptArenaRoundSelectionTest extends TestCase
{
    /**
     * Select an open published mock exam for each level and derive the round window from selected exams.
     *
     * @return void
     */
    public function testRoundUsesEligibleOpenExamAndItsTimeWindow(): void
    {
        Carbon::setTestNow('2026-10-28 10:00:00');

        try {
            $olderOpenExam = $this->exam(10, '2026-10-27 08:00:00', '2026-10-29 18:00:00');
            $newerClosedExam = $this->exam(20, '2026-06-19 08:30:00', '2026-06-20 01:00:00');
            $wrongTypeExam = $this->exam(30, '2026-10-28 08:00:00', '2026-11-02 01:00:00');
            $wrongTypeExam->exam_kind = 'test';

            $reflection = new ReflectionClass(CenterFrontendHandler::class);
            $handler = $reflection->newInstanceWithoutConstructor();
            $rounds = $reflection->getMethod('buildJlptArenaRounds')->invoke(
                $handler,
                collect([$newerClosedExam, $wrongTypeExam, $olderOpenExam]),
                collect([(object)['id' => 1, 'ten' => 'JLPT 12/2026 đợt 1']])
            );

            $round = $rounds->first();
            $level = $round->levels->firstWhere('code', 'n5');

            $this->assertSame(10, $level->exam_id);
            $this->assertSame('ready', $level->state);
            $this->assertSame('active', $round->status);
            $this->assertSame('27/10/2026 - 29/10/2026', $round->window_text);
            $this->assertSame(1, $round->available_levels);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Keep a published JLPT exam visible when legacy language metadata is missing.
     *
     * @return void
     */
    public function testJlptNamedExamWithMissingLanguageMetadataStillAppears(): void
    {
        Carbon::setTestNow('2026-10-28 12:00:00');

        try {
            $exam = $this->exam(196, '2026-10-28 11:23:00', '2026-11-04 11:23:00');
            $exam->title = 'Đề mẫu JLPT N5';
            $exam->language_code = null;
            $exam->framework_code = 'standard_exam';
            $exam->level_code = null;

            $reflection = new ReflectionClass(CenterFrontendHandler::class);
            $handler = $reflection->newInstanceWithoutConstructor();
            $round = $reflection->getMethod('buildJlptArenaRounds')->invoke(
                $handler,
                collect([$exam]),
                collect([(object)['id' => 1, 'ten' => 'JLPT N5']])
            )->first();

            $this->assertSame(196, $round->levels->firstWhere('code', 'n5')->exam_id);
            $this->assertSame('ready', $round->levels->firstWhere('code', 'n5')->state);

            $exam->language_code = 'en';
            $excludedRound = $reflection->getMethod('buildJlptArenaRounds')->invoke(
                $handler,
                collect([$exam]),
                collect([(object)['id' => 1, 'ten' => 'JLPT N5']])
            )->first();

            $this->assertNull($excludedRound->levels->firstWhere('code', 'n5')->exam_id);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Show only JFT in a dedicated round and preserve exams in a mixed round.
     *
     * @return void
     */
    public function testJftOnlyRoundOmitsJlptPlaceholders(): void
    {
        $jft = $this->exam(21, '2026-10-28 08:00:00', '2026-10-28 09:00:00');
        $jft->framework_code = KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE;
        $jft->level_code = null;
        $jft->description = 'Đề JFT dùng một số câu hỏi mẫu từ N5.';
        $jlpt = $this->exam(22, '2026-10-28 08:00:00', '2026-10-28 13:00:00');
        $categories = collect([(object)['id' => 1, 'ten' => 'Đợt thi']]);
        $reflection = new ReflectionClass(CenterFrontendHandler::class);
        $handler = $reflection->newInstanceWithoutConstructor();
        $buildRounds = $reflection->getMethod('buildJlptArenaRounds');

        Carbon::setTestNow('2026-10-28 10:00:00');

        try {
            $round = $buildRounds->invoke($handler, collect([$jft]), $categories)->first();
            $this->assertTrue($round->is_jft_only);
            $this->assertSame(['jft'], $round->levels->pluck('code')->all());
            $this->assertSame('closed', $round->levels->first()->state);
            $this->assertSame(0, $round->missing_levels);

            $mixedRound = $buildRounds->invoke($handler, collect([$jft, $jlpt]), $categories)->first();
            $this->assertFalse($mixedRound->is_jft_only);
            $this->assertSame(22, $mixedRound->levels->firstWhere('code', 'n5')->exam_id);
            $this->assertSame(21, $mixedRound->levels->firstWhere('code', 'jft')->exam_id);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Create an exam candidate for one JLPT round.
     *
     * @param int $id
     * @param string $startTime
     * @param string $endTime
     *
     * @return object
     */
    private function exam(int $id, string $startTime, string $endTime): object
    {
        return (object)[
            'id' => $id,
            'title' => 'Đề N5',
            'description' => null,
            'category_id' => 1,
            'category_name' => 'JLPT 12/2026 đợt 1',
            'category_parent_slug' => 'dot-thi',
            'category_sort_order' => 1,
            'level_code' => 'n5',
            'language_code' => 'ja',
            'exam_kind' => 'mock_test',
            'question_count' => 10,
            'duration_minutes' => 60,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'updated_at' => $startTime,
            'public_url' => '/exam/' . $id,
            'completed_count' => 0,
        ];
    }
}
