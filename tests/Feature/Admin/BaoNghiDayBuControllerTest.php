<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\BaoNghiDayBuHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class BaoNghiDayBuControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(BaoNghiDayBuHandler::class);
        $this->app->instance(BaoNghiDayBuHandler::class, $this->handler);
    }

    public function testGetDSBNReturnsView()
    {
        session(['emailthanhtra' => 'thanhtra@test.com']);
        $this->handler->shouldReceive('getAbsenceListPageData')->once()->andReturn(['classes' => []]);

        $controller = $this->app->make(\App\Controller\Admin\BaoNghiDayBuController::class);
        $response = $controller->getDSBN();

        $this->assertEquals('admincp.baonghidaybu.ds_lophocphan', $response->name());
    }

    public function testGetTimLichTrongReturnsView()
    {
        session(['email' => 'gv@test.com']);
        $this->handler->shouldReceive('getTimLichTrongPageData')->with('GV001', 10)->once()->andReturn(['schedule' => []]);

        $request = new Request(['masv' => 'GV001', 'tuan' => 10]);
        $controller = $this->app->make(\App\Controller\Admin\BaoNghiDayBuController::class);
        $response = $controller->getTimLichTrong($request);

        $this->assertEquals('admincp.thoikhoabieu.timtkb', $response->name());
    }

    public function testGetBaoNghiReturnsView()
    {
        session(['emailthanhtra' => 'thanhtra@test.com']);
        $this->handler->shouldReceive('getBaoNghiPageData')->once()->andReturn(['reports' => []]);

        $controller = $this->app->make(\App\Controller\Admin\BaoNghiDayBuController::class);
        $response = $controller->getBaoNghi(new Request());

        $this->assertEquals('admincp.baonghidaybu.ds_lophocphan_theongay', $response->name());
    }

    public function testSetBaoNghiCreatesAndRedirects()
    {
        session(['emailthanhtra' => 'thanhtra@test.com']);

        $this->handler->shouldReceive('hasExistingAbsenceReport')->andReturn(false);
        $this->handler->shouldReceive('createAbsenceReport')->once();
        $this->handler->shouldReceive('getClassInfoForNotification')->andReturn(['email' => 'sv@test.com']);
        $this->handler->shouldReceive('sendAbsenceNotificationEmail')->andReturn(true);

        $request = new Request([
            'ngaynghi' => '2024-05-20',
            'lydo' => 'Bận họp',
            'email' => 'gv@test.com',
            'tenhocphan' => 'Cơ sở dữ liệu',
            'today' => '2024-05-15',
        ]);

        $controller = $this->app->make(\App\Controller\Admin\BaoNghiDayBuController::class);
        $response = $controller->setBaoNghi($request, 123);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('today=2024-05-15', $response->getTargetUrl());
    }

    public function testGetThongKeReturnsView()
    {
        session(['emailthanhtra' => 'thanhtra@test.com', 'emailphutrach' => 'IT']);
        $this->handler->shouldReceive('getThongKePageData')->with('IT')->once()->andReturn(['stats' => []]);

        $controller = $this->app->make(\App\Controller\Admin\BaoNghiDayBuController::class);
        $response = $controller->getThongKe();

        $this->assertEquals('admincp.baonghidaybu.thongke', $response->name());
    }
}
