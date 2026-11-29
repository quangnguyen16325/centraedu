<?php

namespace Tests\Unit\Center;

use App\Constants\CenterExamResultConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\CenterFrontendHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Mail\JlptMockTestResultMail;
use App\Repository\Center\CenterFrontendRepository;
use App\Repository\Center\ExamResultEmailRepository;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\ExamResultPresentationService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Mockery;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class JftMockExamTest extends TestCase
{
    /**
     * Keep the template at 4 parts, 9 groups, 48 questions and 250 points.
     *
     * @return void
     */
    public function testTemplateMatchesTheJftFormat(): void
    {
        $sections = KiemTraCuoiHocPhanConstants::JFT_SECTION_TEMPLATE;

        $this->assertCount(4, $sections);
        $this->assertCount(9, array_merge(...array_column($sections, 'mondais')));
        $this->assertSame(48, array_sum(array_column($sections, 'question_count')));
        $this->assertEqualsWithDelta(250.0, array_sum(array_column($sections, 'section_score')), 0.001);

        foreach ($sections as $section) {
            $this->assertSame(15, $section['duration_minutes']);
            $this->assertEqualsWithDelta($section['section_score'], array_sum(array_column($section['mondais'], 'total_score')), 0.001);
            $this->assertSame($section['question_count'], array_sum(array_column($section['mondais'], 'question_count')));

            foreach ($section['mondais'] as $mondai) {
                $this->assertLessThanOrEqual(0.05, abs($mondai['question_count'] * $mondai['points_per_question'] - $mondai['total_score']));
            }
        }
    }

    /**
     * Allow only the JFT level on the JFT framework.
     *
     * @return void
     */
    public function testFrameworkAcceptsOnlyTheJftLevel(): void
    {
        $handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();

        $this->assertSame(['jft'], $handler->getLanguageFrameworkLevelRules()['ja']['jft_like']);
        $this->assertNotContains('jft', $handler->getLanguageFrameworkLevelRules()['ja']['jlpt_like']);
        $this->assertContains('jft', $handler->getLanguageLevelCodes()['ja']);
    }

    /**
     * Apply the customer score bands at every boundary.
     *
     * @return void
     */
    public function testScoreBandBoundaries(): void
    {
        $cases = [
            [144, false, 'below_a1'],
            [145, true, 'a1'],
            [174, true, 'a1'],
            [175, true, 'a2_1'],
            [199, true, 'a2_1'],
            [200, true, 'a2_2'],
            [250, true, 'a2_2'],
        ];

        foreach ($cases as [$points, $passed, $band]) {
            $result = $this->evaluate([$this->question(1, (float)$points)], [1 => 1]);

            $this->assertSame($passed, $result['is_passed'], "Pass state at {$points}");
            $this->assertSame($band, $result['jft_band']['code'], "Band at {$points}");
            $this->assertEquals($points, $result['earned_points']);
        }
    }

    /**
     * Round to whole points before deciding the band.
     *
     * @return void
     */
    public function testFinalScoreIsRoundedBeforeTheBand(): void
    {
        $this->assertEquals(144, $this->evaluate([$this->question(1, 144.4)], [1 => 1])['earned_points']);
        $this->assertFalse($this->evaluate([$this->question(1, 144.4)], [1 => 1])['is_passed']);
        $this->assertEquals(145, $this->evaluate([$this->question(1, 144.5)], [1 => 1])['earned_points']);
        $this->assertTrue($this->evaluate([$this->question(1, 144.5)], [1 => 1])['is_passed']);
    }

    /**
     * Cap a perfect paper at 250 although 48 x 5.21 is 250.08.
     *
     * @return void
     */
    public function testPerfectPaperIsCappedAtTotalAndSectionScores(): void
    {
        $questions = [];
        $answers = [];

        foreach (range(1, 48) as $id) {
            $questions[] = $this->question($id, 5.21, 'part_' . (int)ceil($id / 12));
            $answers[$id] = $id;
        }

        $result = $this->evaluate($questions, $answers);

        $this->assertEquals(250, $result['earned_points']);
        $this->assertEquals(250, $result['total_points']);
        $this->assertEquals(100, $result['score_percent']);

        foreach ($result['exam_section_results'] as $section) {
            $this->assertEquals(62.5, $section['earned_points']);
        }
    }

    /**
     * Leave JLPT results without a JFT band.
     *
     * @return void
     */
    public function testNonJftExamHasNoBand(): void
    {
        $exam = (object)['language_code' => 'ja', 'framework_code' => 'internal_standard', 'total_score' => 100, 'pass_points' => 50];
        $result = (new CenterExamOutcomeService())->evaluate($exam, collect([$this->question(1, 10)]), collect(), [1 => 1]);

        $this->assertNull($result['jft_band']);
        $this->assertEquals(10, $result['earned_points']);
    }

    /**
     * List JFT on both exam sites and not on other hosts.
     *
     * @return void
     */
    public function testExamSitesShowJft(): void
    {
        $this->assertTrue($this->canShowJft('https://thithu.kotora.edu.vn/'));
        $this->assertTrue($this->canShowJft('https://kotora.edu.vn/'));
        $this->assertTrue($this->canShowJft('https://thithu.edura.edu.vn/'));
        $this->assertFalse($this->canShowJft('https://ptit.ig-sol.com/'));
    }

    /**
     * Add a JFT card only to rounds that contain a JFT exam.
     *
     * @return void
     */
    public function testArenaRoundAddsJftCardOnlyWhenPresent(): void
    {
        Carbon::setTestNow('2026-11-09 10:00:00');

        try {
            $reflection = new ReflectionClass(CenterFrontendHandler::class);
            $handler = $reflection->newInstanceWithoutConstructor();
            $build = $reflection->getMethod('buildJlptArenaRounds');
            $category = collect([(object)['id' => 1, 'ten' => 'Đợt 1']]);

            $jlptOnly = $build->invoke($handler, collect([$this->arenaExam(1, 'jlpt_like', 'n5')]), $category)->first();
            $withJft = $build->invoke($handler, collect([$this->arenaExam(1, 'jlpt_like', 'n5'), $this->arenaExam(2, 'jft_like', 'jft')]), $category)->first();

            $this->assertCount(5, $jlptOnly->levels);
            $this->assertCount(6, $withJft->levels);
            $this->assertSame(2, $withJft->levels->firstWhere('code', 'jft')->exam_id);
            $this->assertSame('JFT', $withJft->levels->firstWhere('code', 'jft')->label);
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Hide JFT exams from the listing on hosts that are not exam sites.
     *
     * @return void
     */
    public function testOnlineListingFiltersJftBySite(): void
    {
        Carbon::setTestNow('2026-11-09 10:00:00');

        try {
            $repository = Mockery::mock(CenterFrontendRepository::class);
            $repository->shouldReceive('getPublicOnlineTests')->andReturnUsing(fn () => collect([
                $this->arenaExam(1, 'jlpt_like', 'n5'),
                $this->arenaExam(2, 'jft_like', 'jft'),
            ]));
            $repository->shouldReceive('getActiveExamRoundCategories')->andReturn(collect([(object)['id' => 1, 'ten' => 'Đợt 1']]));
            $this->app->instance(CenterFrontendRepository::class, $repository);

            $kotora = $this->listingFor('https://thithu.kotora.edu.vn/');
            $edura = $this->listingFor('https://thithu.edura.edu.vn/');
            $other = $this->listingFor('https://ptit.ig-sol.com/');

            $this->assertSame('JLPT/JFT', $kotora['arenaExamLabel']);
            $this->assertSame(2, $kotora['arenaRounds']->first()->levels->firstWhere('code', 'jft')->exam_id);
            $this->assertSame(2, $edura['arenaRounds']->first()->levels->firstWhere('code', 'jft')->exam_id);
            $this->assertSame('JLPT', $other['arenaExamLabel']);
            $this->assertNull($other['arenaRounds']->first()->levels->firstWhere('code', 'jft'));
            $this->assertCount(1, $other['arenaRounds']->first()->levels->whereNotNull('exam_id'));
            $this->assertTrue($other['testGroups']->isEmpty());
        } finally {
            Carbon::setTestNow();
        }
    }

    /**
     * Do not read a JFT exam title as a JLPT level.
     *
     * @return void
     */
    public function testResultLevelIsNotParsedFromJftTitle(): void
    {
        $method = new ReflectionMethod(ExamResultPresentationService::class, 'resolveLevel');
        $service = app(ExamResultPresentationService::class);
        $attempt = (object)['language_code' => 'ja', 'framework_code' => 'jft_like', 'level_code' => 'jft', 'title' => 'JFT Basic Nhóm 1'];

        $this->assertSame('JFT', $method->invoke($service, $attempt));
    }

    /**
     * Name JFT and the band in the result mail.
     *
     * @return void
     */
    public function testResultMailShowsJftLabelAndBand(): void
    {
        $html = view('emails.jlpt_mock_test_result', $this->mailData())->render();

        $this->assertStringContainsString('Kết quả thi thử JFT-Basic', $html);
        $this->assertStringContainsString('Mức đạt', $html);
        $this->assertStringContainsString('A2.1', $html);
        $this->assertStringNotContainsString('thi thử JLPT', $html);
        $this->assertStringNotContainsString('kỳ thi JLPT', $html);
    }

    /**
     * Name JFT and the band in the result PDF.
     *
     * @return void
     */
    public function testResultPdfShowsJftLabelAndBand(): void
    {
        $html = view('emails.jlpt_mock_test_result_pdf', $this->mailData() + ['questionReviewItems' => [], 'logoDataUri' => null])->render();

        $this->assertStringContainsString('Kết quả thi thử JFT-Basic', $html);
        $this->assertStringContainsString('A2.1', $html);
    }

    /**
     * Use the JFT label in the mail subject.
     *
     * @return void
     */
    public function testMailKeepsExamLabel(): void
    {
        $mail = new JlptMockTestResultMail('A', 'JFT', '180 / 250', [], '09/11/2026', [], [
            'name' => 'Kotora',
            'website' => 'https://kotora.edu.vn/',
            'logo_path' => public_path('images/logo_kotora.png'),
        ], ['family' => 'JFT', 'label' => 'JFT-Basic', 'band' => 'A2.1']);

        $this->assertSame('JFT-Basic', $mail->examLabel);
        $this->assertSame('A2.1', $mail->resultBand);
    }

    /**
     * Show the four parts and the band on the result dashboard.
     *
     * @return void
     */
    public function testResultDashboardShowsPartsAndBand(): void
    {
        $this->app->instance('request', Request::create('https://thithu.kotora.edu.vn/'));
        $sectionSummary = array_map(static fn (array $section): array => [
            'section_code' => $section['section_code'],
            'section_name' => $section['section_name'],
            'earned_points' => 45,
            'total_points' => $section['section_score'],
        ], KiemTraCuoiHocPhanConstants::JFT_SECTION_TEMPLATE);

        $html = view('trungtam.hocvien.partials.jlpt_result_dashboard', [
            'exam' => (object)['id' => 1, 'title' => 'JFT', 'level_code' => 'jft', 'total_score' => 250, 'pass_points' => 145, 'publish_grade' => 1],
            'result' => (object)['earned_points' => 180, 'total_points' => 250, 'pass_points' => 145, 'is_passed' => true, 'is_pending_manual_grading' => false, 'correct' => 35],
            'attemptId' => 1,
            'homeUrl' => '/',
            'otherExamUrl' => '/test-online',
            'resultPresentation' => [
                'participant_name' => 'A',
                'is_jft_like' => true,
                'jlpt' => [
                    'level_label' => 'JFT-Basic',
                    'band' => ['code' => 'a2_1', 'label' => 'A2.1'],
                    'status' => ['tone' => 'safe'],
                    'section_summary' => $sectionSummary,
                ],
            ],
        ])->render();

        $this->assertStringContainsString('JFT-Basic', $html);
        $this->assertStringContainsString('Bạn đã đạt mức A2.1', $html);
        $this->assertStringContainsString('KOTORA1', $html);

        foreach ($sectionSummary as $section) {
            $this->assertStringContainsString($section['section_name'], $html);
        }

        $this->assertStringNotContainsString('>Liệt<', $html);
    }

    /**
     * Load the one-question-per-screen script only for JFT exams.
     *
     * @return void
     */
    public function testExamPageGatesSingleQuestionModeToJft(): void
    {
        $take = file_get_contents(resource_path('views/trungtam/hocvien/thi_take.blade.php'));

        $this->assertStringContainsString("\$isJftSingleQuestion = 'jft_like' === (string) (\$exam->framework_code ?? '');", $take);
        $this->assertStringContainsString("@if(\$isJftSingleQuestion)\n    @include('trungtam.hocvien.partials.jft_single_question')", $take);

        $html = view('trungtam.hocvien.partials.jft_single_question')->render();

        $this->assertStringContainsString('data-jft-step-answer', $html);
        $this->assertStringContainsString('Bỏ qua', $html);
    }

    /**
     * Treat attempts without a stored site as Edura in the site filter.
     *
     * @return void
     */
    public function testSiteFilterTreatsNullAsEdura(): void
    {
        $this->assertMatchesRegularExpression('/site_code.{0,2} is null/', $this->siteFilterSql('edura'));
        $this->assertStringNotContainsString('is null', $this->siteFilterSql('kotora'));
    }

    /**
     * Build one single-answer question.
     *
     * @param int $id
     * @param float $points
     * @param string $sectionCode
     *
     * @return object
     */
    private function question(int $id, float $points, string $sectionCode = 'part_1'): object
    {
        return (object)[
            'id' => $id,
            'type' => 'CHON_MOT',
            'points' => $points,
            'section_code' => $sectionCode,
            'answers' => [(object)['id' => $id, 'is_correct' => 1]],
        ];
    }

    /**
     * Evaluate questions against a JFT exam.
     *
     * @param array $questions
     * @param array $answers
     *
     * @return array
     */
    private function evaluate(array $questions, array $answers): array
    {
        $exam = (object)['language_code' => 'ja', 'framework_code' => 'jft_like', 'level_code' => 'jft', 'total_score' => 250, 'pass_points' => 145];
        $sections = collect(range(1, 4))->map(static fn (int $part): object => (object)[
            'section_code' => 'part_' . $part,
            'section_name' => 'Phần ' . $part,
            'question_bucket' => 'objective',
            'question_count' => 12,
            'pass_question_count' => 0,
            'section_score' => 62.5,
        ]);

        return (new CenterExamOutcomeService())->evaluate($exam, collect($questions), $sections, $answers);
    }

    /**
     * Check JFT visibility for one URL.
     *
     * @param string $url
     *
     * @return bool
     */
    private function canShowJft(string $url): bool
    {
        $this->app->instance('request', Request::create($url));

        return (new CenterExamSiteService())->canShowJftExams();
    }

    /**
     * Load listing data for one URL.
     *
     * @param string $url
     *
     * @return array
     */
    private function listingFor(string $url): array
    {
        $request = Request::create($url);
        $this->app->instance('request', $request);

        return app(CenterFrontendHandler::class)->getOnlineTestData($request);
    }

    /**
     * Build one published arena exam.
     *
     * @param int $id
     * @param string $frameworkCode
     * @param string $levelCode
     *
     * @return object
     */
    private function arenaExam(int $id, string $frameworkCode, string $levelCode): object
    {
        return (object)[
            'id' => $id,
            'title' => 'Đề ' . $id,
            'description' => null,
            'language_code' => 'ja',
            'framework_code' => $frameworkCode,
            'level_code' => $levelCode,
            'exam_kind' => 'mock_test',
            'category_id' => 1,
            'category_name' => 'Đợt 1',
            'category_sort_order' => 1,
            'category_parent_slug' => KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG,
            'question_count' => 48,
            'duration_minutes' => 60,
            'completed_count' => 0,
            'start_time' => '2026-11-08 08:00:00',
            'end_time' => '2026-11-10 18:00:00',
            'updated_at' => '2026-11-08 08:00:00',
            'public_url' => '/center/test-online/' . $id,
            'status' => 'published',
            'is_published' => 1,
        ];
    }

    /**
     * Build JFT mail view data.
     *
     * @return array
     */
    private function mailData(): array
    {
        return [
            'studentName' => 'Thí sinh',
            'level' => 'JFT',
            'totalScore' => '180 / 250',
            'sectionScores' => [],
            'date' => '09/11/2026',
            'logoPath' => null,
            'brandName' => 'Kotora',
            'brandWebsite' => 'https://kotora.edu.vn/',
            'examFamily' => 'JFT',
            'examLabel' => 'JFT-Basic',
            'resultBand' => 'A2.1',
        ];
    }

    /**
     * Build the result query SQL for one site.
     *
     * @param string $siteCode
     *
     * @return string
     */
    private function siteFilterSql(string $siteCode): string
    {
        $query = DB::table('table_center_exam_attempt AS ea');
        $method = new ReflectionMethod(ExamResultEmailRepository::class, 'applyAdminResultFilters');
        $method->invoke(app(ExamResultEmailRepository::class), $query, [CenterExamResultConstants::FILTER_PARAM_SITE_CODE => $siteCode]);

        return $query->toSql();
    }
}
