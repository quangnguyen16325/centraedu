<?php

namespace Tests\Feature\TaiVu;

use Tests\TestCase;
use App\Handler\TaiVu\HocphiHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class HocphiControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(HocphiHandler::class);
        $this->app->instance(HocphiHandler::class, $this->handler);
    }

    public function testGetFormReturnsView()
    {
        session(['emailtv' => 'taivu@test.com']);
        $this->handler->shouldReceive('getTuitionFormData')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\TaiVu\HocphiController::class);
        $response = $controller->getForm();

        $this->assertEquals('tv.hocphi.hocphiForm', $response->name());
    }

    public function testGetHPSVReturnsView()
    {
        session(['emailtv' => 'taivu@test.com']);
        $this->handler->shouldReceive('getStudentTuitionData')->once()->andReturn(['fee' => []]);

        $request = new Request(['masv' => 'SV001']);
        $controller = $this->app->make(\App\Controller\TaiVu\HocphiController::class);
        $response = $controller->getHPSV($request);

        $this->assertEquals('tv.hocphi.ds-hocphi', $response->name());
    }

    public function testPostThuHocPhiCallsHandler()
    {
        session(['emailtv' => 'taivu@test.com', 'email' => 'taivu@test.com']);
        $this->handler->shouldReceive('getUserIdByEmail')->andReturn((object)['id' => 1]);
        $this->handler->shouldReceive('processTuitionPayment')->once()->andReturn('OK');

        $request = new Request(['masv' => 'SV001', 'amount' => 1000000]);
        $controller = $this->app->make(\App\Controller\TaiVu\HocphiController::class);
        $response = $controller->postThuHocPhi($request);

        $this->assertEquals('OK', $response);
    }

    public function testGetHPThongKeReturnsView()
    {
        session(['emailtv' => 'taivu@test.com']);
        $this->handler->shouldReceive('getNamHocList')->andReturn([]);
        $this->handler->shouldReceive('getNamHocHienHanh')->andReturn((object)['id' => 5, 'hocky' => 1]);
        $this->handler->shouldReceive('getTuitionStats')->once()->andReturn([
            'dsdanop' => [],
            'dsdanopmoi' => [],
            'dsdanophoclai' => [],
        ]);
        $this->handler->shouldReceive('getSpecialFees')->andReturn([]);
        $this->handler->shouldReceive('getAllLopSinhHoat')->once()->andReturn(collect([]));
        $this->handler->shouldReceive('getFeeReductionsByTerm')->with(5, 1)->once()->andReturn(collect([]));

        $request = new Request(['namhoc' => 5, 'hocky' => 1]);
        $controller = $this->app->make(\App\Controller\TaiVu\HocphiController::class);
        $response = $controller->getHPThongKe($request);

        $this->assertEquals('tv.hocphi.ds-da-nop', $response->name());
    }
}
