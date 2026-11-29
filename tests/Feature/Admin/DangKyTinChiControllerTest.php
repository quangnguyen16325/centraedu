<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\DangKyTinChiHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DangKyTinChiControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(DangKyTinChiHandler::class);
        $this->app->instance(DangKyTinChiHandler::class, $this->handler);
    }

    public function testGetKhoiLuongTongReturnsView()
    {
        session(['emailadmin' => 'admin']);
        $this->handler->shouldReceive('getKhoiLuongTongData')->once()->andReturn([
            'dssv' => [],
            'ds1' => [],
            'ds2' => [],
            'dstc' => [],
            'tadb' => [],
            'nhHienhanh' => [],
        ]);
        $this->handler->shouldReceive('getAllNamHoc')->once()->andReturn([]);

        $request = new Request();
        $controller = $this->app->make(\App\Controller\Admin\DangKyTinChiController::class);
        $response = $controller->getKhoiLuongTong($request);

        $this->assertEquals('admincp.dangkytinchi.thongke_khoiluongtong', $response->name());
    }

    public function testGetKhoiLuongTongExcelReturnsResponse()
    {
        session(['emailadmin' => 'admin']);
        $nhHienhanh = ['hocky' => 1, 'nambatdau' => 2023, 'namketthuc' => 2024];
        $this->handler->shouldReceive('getKhoiLuongTongData')->once()->andReturn([
            'dssv' => [],
            'ds1' => [],
            'ds2' => [],
            'dstc' => [],
            'tadb' => [],
            'nhHienhanh' => $nhHienhanh,
        ]);
        $this->handler->shouldReceive('generateKhoiLuongTongExcelHtml')->once()->andReturn('excel data');

        $request = new Request();
        $controller = $this->app->make(\App\Controller\Admin\DangKyTinChiController::class);
        $response = $controller->getKhoiLuongTongExcel($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('chitiet_khoiluong_dangky', $response->headers->get('Content-Disposition'));
    }

    public function testXacnhanhocAbortsWithoutPermission()
    {
        session(['email' => 'other']);
        $this->handler->shouldReceive('getStudentRegistrationWithSchedule')->with('SV001')->once()->andReturn([
            'student' => (object)['masv' => 'SV001'],
            'academicYear' => [],
            'invoices' => [],
            'registrationVolume' => [],
            'schedule' => [],
            'isConfirmed' => false,
        ]);

        $request = new Request(['masv' => 'SV001']);
        $controller = $this->app->make(\App\Controller\Admin\DangKyTinChiController::class);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        $controller->xacnhanhoc($request);
    }
}
