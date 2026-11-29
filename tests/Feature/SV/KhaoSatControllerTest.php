<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\KhaoSatHandler;
use App\Handler\SV\MainHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class KhaoSatControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testDangkyKhaoSatReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = ['masv' => '12345'];
        $mockNamHocHienHanh = (object)['id' => 1, 'hocky' => 1];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);
        $mockMainHandler->shouldReceive('getNamHocHienHanh')->once()->andReturn($mockNamHocHienHanh);

        $mockKhaoSatHandler = Mockery::mock(KhaoSatHandler::class);
        $mockKhaoSatHandler->shouldReceive('getNamHocList')->once()->andReturn([]);
        $mockKhaoSatHandler->shouldReceive('getHocPhanListFiltered')->once()->andReturn([]);
        $mockKhaoSatHandler->shouldReceive('getHocPhanByMasv')->once()->andReturn([]);
        $mockKhaoSatHandler->shouldReceive('getKhaoSatChitiet')->once()->andReturn([]);
        $mockKhaoSatHandler->shouldReceive('getNganh')->once()->andReturn('Nganh IT');
        $mockKhaoSatHandler->shouldReceive('processHocPhanList')->once()->andReturn([]);
        $mockKhaoSatHandler->shouldReceive('getAllKhaoSat')->once()->andReturn([]);

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(KhaoSatHandler::class, $mockKhaoSatHandler);

        $controller = $this->app->make(\App\Controller\SV\KhaoSatController::class);

        $view = $controller->dangkyKhaoSat();

        $this->assertEquals('sv.khaosat.khaosat', $view->name());
        $this->assertEquals('Nganh IT', $view->getData()['nganh']);
        $this->assertEquals($mockNamHocHienHanh, $view->getData()['nhHienhanh']);
    }

    public function testDangkyKhaoSatChuyenNganhReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = ['masv' => '12345'];
        $mockNamHocHienHanh = (object)['id' => 1, 'hocky' => 1];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);
        $mockMainHandler->shouldReceive('getNamHocHienHanh')->once()->andReturn($mockNamHocHienHanh);

        $mockKhaoSatHandler = Mockery::mock(KhaoSatHandler::class);
        $mockKhaoSatHandler->shouldReceive('getNamHocList')->once()->andReturn([]);

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(KhaoSatHandler::class, $mockKhaoSatHandler);

        $controller = $this->app->make(\App\Controller\SV\KhaoSatController::class);

        $view = $controller->dangkyKhaoSatChuyenNganh();

        $this->assertEquals('sv.khaosat.khaosatchuyennganh', $view->name());
        $this->assertEquals('sv@vku.udn.vn', $view->getData()['email']);
    }

    public function testPostKhaosatvieclamUpdatesSurvey()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = ['masv' => '12345'];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);

        $mockKhaoSatHandler = Mockery::mock(KhaoSatHandler::class);
        $mockKhaoSatHandler->shouldReceive('saveKhaoSatViecLam')->once();
        $mockKhaoSatHandler->shouldReceive('getDaCoVieclam')->once()->andReturn([]); // Simulate completely new job survey

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(KhaoSatHandler::class, $mockKhaoSatHandler);

        $controller = $this->app->make(\App\Controller\SV\KhaoSatController::class);
        $request = Request::create('/test', 'POST', ['job' => 'Dev']);

        $view = $controller->postKhaosatvieclam($request);

        $this->assertEquals('sv.khaosat.khaosat_vieclam', $view->name());
        $this->assertStringContainsString('Bạn đã hoàn thành việc khảo sát việc làm', session()->get('saved'));
    }
}
