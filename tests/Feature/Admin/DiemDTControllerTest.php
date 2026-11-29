<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\DiemDTHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DiemDTControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(DiemDTHandler::class);
        $this->app->instance(DiemDTHandler::class, $this->handler);
    }

    public function testXuatDanhsachthiRedirectsWithoutSession()
    {
        session()->forget('emailkhaothi');
        $response = $this->get('/admin/diemdt/xuat-danh-sach-thi/1');

        // AbstractAdminController might have middleware or local check.
        // In this controller, it's a local check: if (null == session()->get('emailkhaothi'))

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->xuatDanhsachthi(1);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/admincp'), $response->getTargetUrl());
    }

    public function testXuatDanhsachthiReturnsViewWithSession()
    {
        session()->put('emailkhaothi', 'test@example.com');
        $this->handler->shouldReceive('getExamListData')->with(1)->once()->andReturn(['foo' => 'bar']);

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->xuatDanhsachthi(1);

        $this->assertEquals('admincp.bangdiem.chonbangdiem', $response->name());
        $this->assertEquals('bar', $response->getData()['foo']);
    }

    public function testBangDiemgiuakyReturnsView()
    {
        session()->put('emailkhaothi', 'test@example.com');
        $this->handler->shouldReceive('getBangDiemGiuaKy')->with(1)->once()->andReturn(['data' => []]);

        $request = new Request([
            'loaibangdiem' => 'test',
            'lopthi' => 'L01',
        ]);

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->bangDiemgiuaky(1, $request);

        $this->assertEquals('admincp.bangdiem.dsthi', $response->name());
        $this->assertEquals('test', $response->getData()['loai']);
        $this->assertEquals('L01', $response->getData()['lopthi']);
    }

    public function testBangDiemcuoikyRedirectsWithoutAdminSession()
    {
        session()->forget('emailadmin');

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->bangDiemcuoiky(1);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
    }

    public function testBangDiemcuoiky2SyncsStudents()
    {
        session()->put('emailkhaothi', 'test@example.com');

        $initialData = ['dssvlhp' => ['sv1', 'sv2']];
        $syncedData = ['dssvlhp' => ['sv1']];

        $this->handler->shouldReceive('getBangDiemCuoiKy2')->with(1)->twice()->andReturn($initialData, $syncedData);
        $this->handler->shouldReceive('syncExamStudents')->with([10], ['sv1', 'sv2'], 2, [50])->once();

        $request = new Request([
            'lichthi_id' => [10],
            'solop' => 2,
            'soluongsv' => [50],
        ]);

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->bangDiemcuoiky2(1, $request);

        $this->assertEquals('admincp.bangdiem.dsthi', $response->name());
        $this->assertEquals(['sv1'], $response->getData()['dssvlhp']);
    }

    public function testXoadanhsachRedirectsBack()
    {
        $this->handler->shouldReceive('deleteExamDetail')->with(1)->once();

        $controller = $this->app->make(\App\Controller\Admin\DiemDTController::class);
        $response = $controller->xoadanhsach(1, new Request());

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals('Đã xóa thành công suất/ca thi', session()->get('flash_message'));
    }
}
