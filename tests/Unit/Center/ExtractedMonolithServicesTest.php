<?php

namespace Tests\Unit\Center;

use App\Constants\BaoCaoConstants;
use App\Handler\Center\BaoCaoHandler;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Center\BaoCaoRepository;
use App\Repository\Center\GvCenterRepository;
use App\Services\Center\CenterClassHistoryFormatterService;
use App\Services\Center\CenterExamLanguageFrameworkService;
use App\Services\Center\CenterExamSectionRulesService;
use App\Services\Center\CenterQuestionPayloadNormalizerService;
use App\Services\Center\CenterTeacherOnlineSessionFormatterService;
use App\Services\Center\OnlineSessionEvaluationService;
use App\Services\Center\SessionTeachingHourService;
use Illuminate\Validation\ValidationException;
use Mockery;
use Tests\TestCase;

class ExtractedMonolithServicesTest extends TestCase
{
    /**
     * Verify language framework rules resolve level overrides and enforce required sections.
     *
     * @return void
     */
    public function testLanguageFrameworkServiceValidatesAndResolvesLevelRules(): void
    {
        $service = new CenterExamLanguageFrameworkService();

        $n5Rule = $service->getLanguageFrameworkSectionRule('ja', 'jlpt_like', 'n5');
        $this->assertNotNull($n5Rule);
        $this->assertSame('JLPT-like (N5)', $n5Rule['label']);
        $this->assertSame(['jlpt_moji_goi', 'jlpt_bunpou_dokkai', 'jlpt_choukai'], array_keys($n5Rule['sections']));

        $service->validateLanguageFrameworkSections([
            ['section_code' => 'jlpt_moji_goi', 'question_bucket' => 'objective'],
            ['section_code' => 'jlpt_bunpou_dokkai', 'question_bucket' => 'objective'],
            ['section_code' => 'jlpt_choukai', 'question_bucket' => 'objective', 'question_types' => ['AUDIO_TRAC_NGHIEM']],
        ], 'ja', 'jlpt_like', 'n5');

        $this->expectException(ValidationException::class);
        $service->validateLanguageFrameworkSections([
            ['section_code' => 'jlpt_moji_goi', 'question_bucket' => 'objective'],
        ], 'ja', 'jlpt_like', 'n5');
    }

    /**
     * Verify question payload normalizer maps legacy aliases, options, pairs, and true/false defaults.
     *
     * @return void
     */
    public function testQuestionPayloadNormalizerMapsTypesOptionsAndPairs(): void
    {
        $service = new CenterQuestionPayloadNormalizerService();

        $mc = $service->normalize([
            'loai' => 'trac_nghiem',
            'options' => [
                ['text' => 'Tokyo', 'is_correct' => true],
                ['text' => 'Osaka', 'is_correct' => false],
            ],
        ]);
        $this->assertSame('CHON_MOT', $mc['loai']);
        $this->assertSame('Tokyo', $mc['dap_an_a']);
        $this->assertSame('Osaka', $mc['dap_an_b']);
        $this->assertSame('A', $mc['dap_an_dung']);
        $this->assertNotNull($mc['options_json']);

        $tf = $service->normalize(['loai' => 'dung_sai', 'dap_an_dung_tf' => 'b']);
        $this->assertSame('DUNG_SAI', $tf['loai']);
        $this->assertSame('Đúng', $tf['dap_an_a']);
        $this->assertSame('Sai', $tf['dap_an_b']);
        $this->assertSame('B', $tf['dap_an_dung']);

        $matching = $service->normalize([
            'loai' => 'matching',
            'match_left' => ['犬'],
            'match_right' => ['Dog'],
        ]);
        $this->assertSame('NOI', $matching['loai']);
        $this->assertStringContainsString('Dog', (string) $matching['pairs_json']);
    }

    /**
     * Verify class history and teacher online session formatters handle empty and flat rows cleanly.
     *
     * @return void
     */
    public function testSessionAndHistoryFormatterServicesFormatCleanly(): void
    {
        $classHistoryFormatter = new CenterClassHistoryFormatterService(
            Mockery::mock(BaoCaoRepository::class),
            new SessionTeachingHourService(),
            new OnlineSessionEvaluationService()
        );

        $this->assertTrue($classHistoryFormatter->formatClassHistorySessions(collect(), [])->isEmpty());
        $this->assertSame('1h 35m', $classHistoryFormatter->formatMinutes(95));

        $rows = $classHistoryFormatter->formatClassHistoryRows(collect([
            (object) [
                'session_id' => 11,
                'center_lhp_id' => 5,
                'ma_lop' => 'N5-01',
                'ten_lop' => 'JLPT N5',
                'ngay_hoc' => '2026-11-20',
                'gio_bat_dau' => '19:00:00',
                'gio_ket_thuc' => '20:30:00',
                'trang_thai' => 'da_hoc',
                'role' => BaoCaoConstants::CLASS_HISTORY_ROLE_STUDENT,
                'participant_id' => 'SV001',
                'participant_code' => 'SV001',
                'participant_hodem' => 'Nguyen',
                'participant_ten' => 'An',
                'participant_email' => 'an@example.com',
            ],
        ]), [
            '11|SV001' => [
                'joined_at' => '2026-11-20 19:02:00',
                'left_at' => '2026-11-20 20:28:00',
                'duration_seconds' => 5160,
            ],
        ], ['from' => '2026-11-01', 'to' => '2026-11-30']);

        $this->assertCount(1, $rows);
        $this->assertSame('SV001 - Nguyen An', $rows->first()->account_name);
        $this->assertSame('1h 26m', $rows->first()->participation_duration);

        $teacherFormatter = new CenterTeacherOnlineSessionFormatterService(
            Mockery::mock(GvCenterRepository::class),
            new SessionTeachingHourService(),
            new OnlineSessionEvaluationService()
        );
        $this->assertTrue($teacherFormatter->format(collect(), [], (object) ['id' => 1])->isEmpty());
    }

    /**
     * Verify refactored monolith handlers resolve cleanly from the service container.
     *
     * @return void
     */
    public function testRefactoredMonolithHandlersResolveFromContainer(): void
    {
        $this->assertInstanceOf(KiemTraCuoiHocPhanHandler::class, app(KiemTraCuoiHocPhanHandler::class));
        $this->assertInstanceOf(GvCenterHandler::class, app(GvCenterHandler::class));
        $this->assertInstanceOf(BaoCaoHandler::class, app(BaoCaoHandler::class));
    }

    /**
     * Verify exam section rules service normalizes random sources, summarizes buckets, and validates mode compatibility.
     *
     * @return void
     */
    public function testExamSectionRulesServiceNormalizesSummarizesAndValidates(): void
    {
        $service = new CenterExamSectionRulesService(new CenterExamLanguageFrameworkService());

        $this->assertTrue($service->isSameRandomSelectionSource(
            ['type' => 'category', 'category_id' => 12],
            ['category_id' => '12']
        ));
        $this->assertFalse($service->isSameRandomSelectionSource(
            ['type' => 'group', 'group_id' => 5],
            ['type' => 'category', 'category_id' => 5]
        ));

        $normalized = $service->normalizeSectionSelectionRules([
            'source_category_ids' => [3, 0, -1],
            'requested_total' => 10,
            'shuffle_questions' => 1,
        ]);
        $this->assertSame([3], $normalized['source_category_ids']);
        $this->assertSame(10, $normalized['requested_total']);
        $this->assertTrue($normalized['shuffle_questions']);

        $this->assertSame(['CHON_MOT', 'DUNG_SAI'], $service->normalizeQuestionTypeRules('chon_mot, dung_sai|CHON_MOT'));

        $summary = $service->summarizeSections([
            ['question_count' => 10, 'section_score' => 6.5, 'duration_minutes' => 30, 'question_bucket' => 'objective'],
            ['question_count' => 2, 'section_score' => 3.5, 'duration_minutes' => 15, 'question_bucket' => 'manual'],
        ]);
        $this->assertSame(10, $summary['objective_count']);
        $this->assertSame(2, $summary['manual_count']);
        $this->assertSame(10.0, $summary['total_score']);
        $this->assertSame(45, $summary['duration_minutes']);

        $service->validateExamModeCompatibility('language_exam', 'ja', 'jlpt_like', 'n5');

        $this->expectException(ValidationException::class);
        $service->validateSectionSetForExamMode(
            [['question_bucket' => 'manual']],
            'basic_quiz'
        );
    }
}
