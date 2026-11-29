<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\ThoiKhoaBieuHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class ThoiKhoaBieuControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(ThoiKhoaBieuHandler::class);
        $this->app->instance(ThoiKhoaBieuHandler::class, $this->handler);
    }

    public function testGetTKBToanKhoaReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');
        session()->put('email', 'gv@example.com');

        $this->handler->shouldReceive('getTeacherByEmail')->once()->andReturn((object)['id' => 1]);
        $this->handler->shouldReceive('getAcademicYears')->once()->andReturn([]);

        $mockLhp = (object)['id' => 10, 'tenlop' => 'L01'];
        $this->handler->shouldReceive('buildScheduleQuery')->once()->andReturn([$mockLhp]);
        $this->handler->shouldReceive('getCachedDoanIds')->once()->andReturn(['1', '2', '3']);
        $this->handler->shouldReceive('loadTimetableClassMetrics')->once()->andReturn([[10 => collect([])], [10 => 50]]);
        $this->handler->shouldReceive('getCachedSubjectIds')->once()->andReturn(['subject_ids' => []]);
        $this->handler->shouldReceive('getCurrentTermStartDates')->once()->andReturn([(object)['batdau' => '2024-01-01']]);

        $controller = $this->app->make(\App\Controller\Admin\ThoiKhoaBieuController::class);
        $response = $controller->getTKBToanKhoa(new Request());

        $this->assertEquals('admincp.thoikhoabieu.tkb_toankhoa', $response->name());
        $this->assertArrayHasKey('dsLophp', $response->getData());
    }

    public function testGetTKBGVReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');

        $this->handler->shouldReceive('getTeacherByEmail')->andReturn((object)['id' => 1]);
        $this->handler->shouldReceive('getAcademicYears')->andReturn([]);
        $this->handler->shouldReceive('buildScheduleQueryWithGvId')->once()->andReturn([]);
        $this->handler->shouldReceive('translateDay')->andReturn('Hai');
        $this->handler->shouldReceive('getMakeupClassData')->andReturn([]);
        $this->handler->shouldReceive('extractUniqueGVs')->andReturn(['GV1']);

        $request = new Request([
            'namhoc' => 1,
            'hocky' => 1,
        ]);

        $controller = $this->app->make(\App\Controller\Admin\ThoiKhoaBieuController::class);
        $response = $controller->getTKBGV($request);

        $this->assertEquals('admincp.thoikhoabieu.tkb_gv', $response->name());
        $this->assertContains('GV1', $response->getData()['gvs']);
    }

    public function testCheckAttendanceStatusReturnsJson()
    {
        $this->handler->shouldReceive('checkAttendanceStatus')->once()->andReturn(['status' => 'ok']);

        $request = new Request([
            'lhp_ids' => [1, 2],
            'start_date' => '2024-01-01',
            'end_date' => '2024-01-31',
        ]);

        $controller = $this->app->make(\App\Controller\Admin\ThoiKhoaBieuController::class);
        $response = $controller->checkAttendanceStatus($request);

        $this->assertInstanceOf(\Illuminate\Http\JsonResponse::class, $response);
        $this->assertEquals('ok', $response->getData()->status);
    }
}
