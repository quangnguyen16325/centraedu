<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\GVCNHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class GVCNControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(GVCNHandler::class);
        $this->app->instance(GVCNHandler::class, $this->handler);
    }

    public function testGetAdDiemReturnsView()
    {
        session(['emailadmin' => 'admin@test.com']);

        $mockStudent = (object)['masv' => 'SV001'];
        $this->handler->shouldReceive('findStudent')->once()->andReturn($mockStudent);
        $this->handler->shouldReceive('getGradeData')->with('SV001')->once()->andReturn(['grades' => []]);

        $controller = $this->app->make(\App\Controller\Admin\GVCNController::class);
        $response = $controller->getAdDiem(new Request(), 123);

        $this->assertEquals('sv.diem.sv_diem', $response->name());
        $this->assertArrayHasKey('ttSv', $response->getData());
    }

    public function testGetAdGVCNReturnsView()
    {
        session(['emailadmin' => 'admin@test.com', 'emailphutrach' => '']);
        $this->handler->shouldReceive('getGVCNClassList')->with(null)->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\GVCNController::class);
        $response = $controller->getAdGVCN();

        $this->assertEquals('admincp.chunhiem.lopchunhiem', $response->name());
        $this->assertArrayHasKey('lopsh', $response->getData());
    }

    public function testGetAdDSSVLSHReturnsView()
    {
        session(['emailadmin' => 'admin', 'email' => 'admin@test.com']);
        $this->handler->shouldReceive('getDSSVLSHData')->with(123, 'admin@test.com')->once()->andReturn(['students' => []]);

        $controller = $this->app->make(\App\Controller\Admin\GVCNController::class);
        $response = $controller->getAdDSSVLSH(123);

        $this->assertEquals('gvcn.chunhiem.sv_lopsinhhoat', $response->name());
    }

    public function testGetDSSVReturnsView()
    {
        session(['emailadmin' => 'admin', 'email' => 'admin@test.com']);
        $this->handler->shouldReceive('getDSSVData')->once()->andReturn(['data' => []]);

        $controller = $this->app->make(\App\Controller\Admin\GVCNController::class);
        $response = $controller->getDSSV(123);

        $this->assertEquals('admincp.diem.thongtinsv.ad_dssv', $response->name());
    }

    public function testGetChitietReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getChitietData')->with(123)->once()->andReturn((object)[]);

        $controller = $this->app->make(\App\Controller\Admin\GVCNController::class);
        $response = $controller->getChitiet(123);

        $this->assertEquals('admincp.diem.ad_chucnang', $response->name());
    }
}
