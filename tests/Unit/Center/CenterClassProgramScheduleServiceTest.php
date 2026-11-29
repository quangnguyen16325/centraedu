<?php

namespace Tests\Unit\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterLearningModeConstants;
use App\Repository\Center\CenterClassRepository;
use App\Repository\Center\CenterClassSessionRepository;
use App\Services\Center\CenterClassProgramScheduleService;
use PHPUnit\Framework\TestCase;

class CenterClassProgramScheduleServiceTest extends TestCase
{
    /**
     * Calculate consecutive curriculum dates from recurring weekdays when no online sessions exist.
     *
     * @return void
     */
    public function testRecurringWeekdaysAssignCurriculumDatesWithoutOnlineMeetings(): void
    {
        $display = $this->service()->project(
            $this->curriculumGroups(2),
            collect([
                $this->session(1, '2026-10-04', CenterLearningModeConstants::OFFLINE_MODE),
                $this->session(2, '2026-10-11', CenterLearningModeConstants::OFFLINE_MODE),
            ]),
            '2026-10-04',
            '2026-10-18',
            null,
            ['CN']
        );

        self::assertSame('2026-10-04', $display['groups'][0]['schedule_date']);
        self::assertSame('11/10/2026', $display['groups'][1]['schedule_date_label']);
        self::assertSame('2026-10-03', $display['groups'][0]['prep_date']);
        self::assertSame([], $display['groups'][0]['online_sessions']);
    }

    /**
     * Overflow online sessions beyond curriculum group count are placed into extra_sessions.
     *
     * @return void
     */
    public function testOverflowOnlineSessionsAppearInExtraSessions(): void
    {
        $extra = $this->session(3, '2026-10-18', CenterLearningModeConstants::ONLINE_MODE);
        $extra->is_bu = true;

        $display = $this->service()->project(
            $this->curriculumGroups(2),
            collect([
                $this->session(1, '2026-10-04', CenterLearningModeConstants::ONLINE_MODE),
                $this->session(2, '2026-10-11', CenterLearningModeConstants::ONLINE_MODE),
                $extra,
            ])
        );

        self::assertSame('2026-10-04', $display['groups'][0]['schedule_date']);
        self::assertSame('2026-10-11', $display['groups'][1]['schedule_date']);
        self::assertSame(2, $display['groups'][1]['online_session']['id']);
        self::assertSame(3, $display['extra_sessions'][0]['id']);
        self::assertTrue($display['extra_sessions'][0]['is_extra']);
    }

    /**
     * Keep manually added online dates visible when no regular schedule exists.
     *
     * @return void
     */
    public function testManualOnlyScheduleStillHasDates(): void
    {
        $manual = $this->session(1, '2026-10-04', CenterLearningModeConstants::ONLINE_MODE);
        $manual->is_bu = true;

        $display = $this->service()->project($this->curriculumGroups(1), collect([$manual]));

        self::assertSame('2026-10-04', $display['groups'][0]['schedule_date']);
        self::assertSame(1, $display['groups'][0]['online_session']['id']);
    }

    /**
     * Ignore cancelled online sessions while preserving fallback schedule dates.
     *
     * @return void
     */
    public function testCancelledOnlineSessionsAreExcludedFromOnlineProjection(): void
    {
        $cancelled = $this->session(1, '2026-10-04', CenterLearningModeConstants::ONLINE_MODE);
        $cancelled->trang_thai = CenterClassSessionConstants::SESSION_STATUS_CANCELLED;
        $cancelled->ghi_chu = '[cancelled_schedule_slot]';

        $display = $this->service()->project(
            $this->curriculumGroups(2),
            collect([
                $cancelled,
                $this->session(2, '2026-10-11', CenterLearningModeConstants::ONLINE_MODE),
            ]),
            '2026-10-04',
            '2026-10-18',
            null,
            ['CN']
        );

        self::assertSame(1, $display['online_count']);
        self::assertSame(2, $display['groups'][0]['online_session']['id']);
        self::assertSame('2026-10-11', $display['groups'][0]['schedule_date']);
        self::assertSame('2026-10-11', $display['groups'][1]['schedule_date']);
    }

    /**
     * Derive curriculum dates from class start and configured online weekdays without saved sessions.
     *
     * @return void
     */
    public function testClassStartSuppliesDatesWithoutSavedSessions(): void
    {
        $classRepository = $this->createMock(CenterClassRepository::class);
        $sessionRepository = $this->createMock(CenterClassSessionRepository::class);
        $classRepository->method('getClassCurriculumSnapshot')->willReturn([
            'program_ids' => [1],
            'subjects' => [
                [
                    'program_id' => 1,
                    'subject_id' => 1,
                    'sort_order' => 1,
                    'sessions' => [
                        ['title' => 'Buổi 1', 'comps' => [null, ['name' => 'Tài liệu', 'type' => 'doc']]],
                        ['title' => 'Buổi 2'],
                    ],
                ],
                [
                    'program_id' => 1,
                    'subject_id' => 2,
                    'sort_order' => 2,
                    'sessions' => [],
                ],
            ],
        ]);
        $classRepository->method('getCurriculumPrograms')->willReturn(collect([1 => (object)['ten' => 'Chương trình']]));
        $classRepository->method('getCurriculumSubjects')->willReturn(collect([
            1 => (object)['ten_monhoc' => 'Môn học 1'],
            2 => (object)['ten_monhoc' => 'Môn học 2'],
        ]));
        $classRepository->method('getProgramSessionDefinitions')->willReturn(collect());
        $classRepository->method('findClassProgramContext')->willReturn((object)[
            'id' => 1,
            'ngay_bat_dau' => '2026-10-04',
            'ngay_ket_thuc' => '2026-10-25',
            'loai_hinh_hoc' => json_encode([CenterLearningModeConstants::ONLINE_MODE]),
            'cau_hinh_truc_tiep' => null,
            'cau_hinh_truc_tuyen' => json_encode([
                'lich_thu' => ['CN'],
            ]),
            'lich_hoc' => null,
        ]);
        $display = (new CenterClassProgramScheduleService($classRepository, $sessionRepository))
            ->getDisplay(1, collect());

        self::assertSame('2026-10-04', $display['groups'][0]['schedule_date']);
        self::assertSame(1, $display['groups'][0]['contents'][0]['source_index']);
        self::assertSame('2026-10-11', $display['groups'][1]['schedule_date']);
        self::assertSame('2026-10-18', $display['groups'][2]['schedule_date']);
        self::assertSame('1:2:0', $display['groups'][2]['key']);
    }

    /**
     * Map sorted online meetings sequentially onto curriculum groups.
     *
     * @return void
     */
    public function testOnlineMeetingsMapSequentiallyToCurriculumGroups(): void
    {
        $display = $this->service()->project(
            $this->curriculumGroups(3),
            collect([
                $this->session(8, '2026-10-16', CenterLearningModeConstants::ONLINE_MODE),
                $this->session(9, '2026-10-17', CenterLearningModeConstants::ONLINE_MODE),
            ]),
            '2026-10-15',
            '2026-10-30',
            null,
            ['T5', 'T6', 'T7']
        );

        self::assertSame('2026-10-16', $display['groups'][0]['schedule_date']);
        self::assertSame(8, $display['groups'][0]['online_session']['id']);
        self::assertSame('2026-10-17', $display['groups'][1]['schedule_date']);
        self::assertSame(9, $display['groups'][1]['online_session']['id']);
        self::assertSame('2026-10-17', $display['groups'][2]['schedule_date']);
    }

    /**
     * Split group contents into prep_items and hw_items while attaching online session dates.
     *
     * @return void
     */
    public function testGroupContentsSplitIntoPrepAndHomeworkItems(): void
    {
        $groups = [
            [
                'key' => '1:1:0',
                'contents' => [
                    ['name' => 'Đọc trước', 'type' => 'doc'],
                    ['name' => 'Bài tập về nhà', 'type' => 'hw'],
                ],
            ],
            [
                'key' => '1:1:1',
                'contents' => [
                    ['name' => 'Kiểm tra', 'type' => 'center_exam'],
                ],
            ],
        ];
        $display = $this->service()->project(
            $groups,
            collect([$this->session(8, '2026-10-16', CenterLearningModeConstants::ONLINE_MODE)]),
            '2026-10-15',
            '2026-10-30'
        );

        self::assertSame('2026-10-16', $display['groups'][0]['online_date']);
        self::assertSame('2026-10-15', $display['groups'][0]['prep_date']);
        self::assertSame('2026-10-16', $display['groups'][0]['hw_date']);
        self::assertCount(1, $display['groups'][0]['prep_items']);
        self::assertCount(1, $display['groups'][0]['hw_items']);
        self::assertSame(8, $display['groups'][0]['online_session']['id']);
        self::assertSame([], $display['extra_sessions']);
    }

    /**
     * Keep old online sessions before onlineEffectiveDate outside the current schedule projection.
     *
     * @return void
     */
    public function testOnlineEffectiveDateFiltersEarlierMeetings(): void
    {
        $display = $this->service()->project(
            $this->curriculumGroups(3),
            collect([
                $this->session(1, '2026-10-15', CenterLearningModeConstants::ONLINE_MODE),
                $this->session(2, '2026-10-17', CenterLearningModeConstants::ONLINE_MODE),
            ]),
            '2026-10-15',
            '2026-10-30',
            '2026-10-16'
        );

        self::assertSame(1, $display['online_count']);
        self::assertSame(2, $display['groups'][0]['online_session']['id']);
        self::assertSame('2026-10-17', $display['groups'][0]['schedule_date']);
        self::assertSame([], $display['groups'][1]['online_sessions']);
        self::assertSame([], $display['extra_sessions']);
    }

    /**
     * Leave calculated fallback dates after the class end unassigned.
     *
     * @return void
     */
    public function testCurriculumDatesStopAtClassEnd(): void
    {
        $display = $this->service()->project(
            $this->curriculumGroups(3),
            collect(),
            '2026-10-15',
            '2026-10-16',
            null,
            ['T5', 'T6', 'T7']
        );

        self::assertSame('2026-10-15', $display['groups'][0]['schedule_date']);
        self::assertSame('2026-10-16', $display['groups'][1]['schedule_date']);
        self::assertNull($display['groups'][2]['schedule_date']);
    }

    /**
     * Create a service for schedule projection.
     *
     * @return CenterClassProgramScheduleService
     */
    private function service(): CenterClassProgramScheduleService
    {
        return new CenterClassProgramScheduleService(
            $this->createMock(CenterClassRepository::class),
            $this->createMock(CenterClassSessionRepository::class)
        );
    }

    /**
     * Create numbered curriculum session groups.
     *
     * @param int $count
     *
     * @return array
     */
    private function curriculumGroups(int $count): array
    {
        $groups = [];

        for ($index = 0; $index < $count; $index++) {
            $groups[] = [
                'key' => '1:1:' . $index,
                'title' => 'Buổi ' . ($index + 1),
                'contents' => [],
            ];
        }

        return $groups;
    }

    /**
     * Build a minimal session row.
     *
     * @param int $id
     * @param string $date
     * @param string $mode
     *
     * @return object
     */
    private function session(int $id, string $date, string $mode): object
    {
        return (object)[
            'id' => $id,
            'ngay_hoc' => $date,
            'gio_bat_dau' => '08:00:00',
            'gio_ket_thuc' => '10:00:00',
            'learning_mode' => $mode,
            'trang_thai' => 'scheduled',
            'schedule_source' => null,
            'is_bu' => false,
            'ghi_chu' => null,
            'actual_start_at' => null,
            'meeting_url' => null,
            'meeting_platform' => null,
            'email_gv' => null,
            'noi_dung_giang' => null,
        ];
    }
}
