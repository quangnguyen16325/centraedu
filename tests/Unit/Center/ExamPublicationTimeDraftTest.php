<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use App\Repository\Center\ExamRepository;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\CenterLeadSyncService;
use App\Validators\Request\ThiCuoiHocPhanValidator;
use Illuminate\Http\Request;
use Mockery;
use Tests\TestCase;

class ExamPublicationTimeDraftTest extends TestCase
{
    /**
     * Stage publication time until the completed exam step applies it.
     *
     * @return void
     */
    public function testPublishedExamTimeIsAppliedOnlyOnCompletion(): void
    {
        $repository = Mockery::mock(ExamRepository::class);
        $repository->shouldReceive('find')->twice()->with(17, ['status'])->andReturn((object)['status' => 'published']);
        $repository->shouldReceive('find')->once()->with(17, ['start_time', 'end_time'])->andReturn((object)[
            'start_time' => '2026-10-28 08:00:00',
            'end_time' => '2026-11-04 18:00:00',
        ]);

        $handler = Mockery::mock(KiemTraCuoiHocPhanHandler::class, [
            Mockery::mock(RandomExamHandler::class),
            Mockery::mock(CenterLeadSyncService::class),
            $repository,
            Mockery::mock(CenterExamOutcomeService::class),
            Mockery::mock(CenterExamSiteService::class),
        ])->makePartial();
        $handler->shouldReceive('getQuestionStructureBlockingMessage')->once()->with(17, [])->andReturn(null);
        $handler->shouldReceive('getQuestionStructureBlockingMessage')->once()->with(17)->andReturn(null);
        $handler->shouldReceive('update')->once()->with(17, [])->andReturn(true);
        $handler->shouldReceive('update')->once()->with(17, [
            'start_time' => '2026-10-29 08:00:00',
            'end_time' => '2026-11-05 18:00:00',
        ])->andReturn(true);

        $result = $handler->handleExamUpdate(17, [
            'start_time' => '2026-10-29T08:00',
            'end_time' => '2026-11-05T18:00',
        ], 'published');

        $this->assertSame('2026-10-29 08:00:00', session('exam_pending_time.17.start_time'));
        $this->assertSame('2026-11-05 18:00:00', session('exam_pending_time.17.end_time'));
        $this->assertSame('/admincp/center/thi/17', $result['redirect_url']);

        $handler->completePendingExamTime(17);

        $this->assertNull(session('exam_pending_time.17'));
    }

    /**
     * Keep both publication time fields in validated update data.
     *
     * @return void
     */
    public function testUpdateValidationKeepsPublicationTime(): void
    {
        $request = Request::create('/admincp/center/thi/17/sua', 'PUT', [
            'start_time' => '2026-10-29T08:00',
            'end_time' => '2026-11-05T18:00',
        ]);

        $data = app(ThiCuoiHocPhanValidator::class)->validateUpdate($request);

        $this->assertSame('2026-10-29T08:00', $data['start_time']);
        $this->assertSame('2026-11-05T18:00', $data['end_time']);
    }
}
