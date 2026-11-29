<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Controller\Admin\KhaoSatController;
use App\Handler\Admin\KhaosatHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class KhaoSatControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(KhaosatHandler::class);
        $this->app->instance(KhaosatHandler::class, $this->handler);
    }

    public function testGetThongKeHocGhepReturnsView()
    {
        session(['emailadmin' => 'admin']);

        $this->handler->shouldReceive('getAdminContext')->once()->andReturn([
            'namhoc' => [],
            'nhHienhanh' => ['id' => 5, 'hocky' => 2],
        ]);
        $this->handler->shouldReceive('buildThongKeHocGhepData')->once()->andReturn([]);

        $controller = $this->app->make(KhaoSatController::class);
        $response = $controller->getThongKeHocGhep();

        $this->assertEquals('admincp.khaosat.get_thongke_hocghep', $response->name());
    }

    public function testGetThongKeMoLopReturnsView()
    {
        session(['emailadmin' => 'admin']);

        $this->handler->shouldReceive('getAdminContext')->once()->andReturn([
            'namhoc' => [],
            'nhHienhanh' => ['id' => 5, 'hocky' => 2],
        ]);
        $this->handler->shouldReceive('getActiveSurvey')->once()->andReturn([(object)['id' => 1]]);
        $this->handler->shouldReceive('getThongKeMoLop')->with(1)->once()->andReturn([]);

        $controller = $this->app->make(KhaoSatController::class);
        $response = $controller->getThongKeMoLop();

        $this->assertEquals('admincp.khaosat.get_thongke_molop', $response->name());
    }

    public function testThongKeLopHocPhanReturnsView()
    {
        $this->handler->shouldReceive('getAdminContext')->once()->andReturn([
            'namhoc' => [],
            'nhHienhanh' => ['id' => 5, 'hocky' => 2],
        ]);
        $this->handler->shouldReceive('applySessionOverrides')->once();
        $this->handler->shouldReceive('getExclusionLists')->once()->andReturn([
            'gdtcValues' => [],
            'doanValues' => [],
        ]);

        $mockQuery = Mockery::mock(\Illuminate\Database\Query\Builder::class);
        $mockQuery->shouldReceive('orderBy->select->get')->andReturn(collect([]));

        $this->handler->shouldReceive('buildClassListQuery')->with(Mockery::any(), [], [], Mockery::any(), Mockery::any(), true)->once()->andReturn($mockQuery);
        $this->handler->shouldReceive('getKhaoSatResultsMap')->once()->andReturn([]);
        $this->handler->shouldReceive('getCurrentWeek')->once()->andReturn(10);

        $controller = $this->app->make(KhaoSatController::class);
        $response = $controller->thongKeLopHocPhan(new Request());

        $this->assertEquals('khaothi.khaosat.get_thongke_lophocphan', $response->name());
    }

    public function testAddKhaoSatRedirectsSv()
    {
        session(['email' => 'sv@test.com']);
        \Illuminate\Support\Facades\Auth::shouldReceive('check')->andReturn(true);

        $this->handler->shouldReceive('getStudentByEmail')->with('sv@test.com')->andReturn((object)['masv' => 'SV001']);
        $this->handler->shouldReceive('getActiveSurvey')->andReturn([(object)['id' => 1]]);
        $this->handler->shouldReceive('hasExistingSurveyRegistration')->andReturn(false);
        $this->handler->shouldReceive('registerSurvey')->once();

        $controller = $this->app->make(KhaoSatController::class);
        $response = $controller->addKhaoSat(new Request(['id' => 100]), 100);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/sv/khao-sat', $response->getTargetUrl());
    }
}
