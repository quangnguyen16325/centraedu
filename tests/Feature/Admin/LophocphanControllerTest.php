<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\LophocphanHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class LophocphanControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(LophocphanHandler::class);
        $this->app->instance(LophocphanHandler::class, $this->handler);
    }

    public function testGetDSLopHPDiemdanhReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');

        $mockTerm = (object)[
            'id' => 1,
            'hocky' => 1,
            'batdaunamhoc' => '2024-08-15',
        ];

        $this->handler->shouldReceive('getAdminContext')->once()->andReturn([
            'namhoc' => [],
            'nhHienhanh' => $mockTerm,
        ]);
        $this->handler->shouldReceive('applySessionOverrides')->once()->andReturn($mockTerm);
        $this->handler->shouldReceive('getBaoBu')->andReturn([]);
        $this->handler->shouldReceive('getDoanDiemdanh')->andReturn([]);
        $this->handler->shouldReceive('getDiemdanhStatus')->andReturn(true);
        $this->handler->shouldReceive('getDiemdanhDayDu')->andReturn(false);
        $this->handler->shouldReceive('getRegularClassesForAttendance')->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanController::class);
        $response = $controller->getDSLopHPDiemdanh(new Request());

        $this->assertEquals('admincp.diemdanh.ad_dslopdiemdanh', $response->name());
        $this->assertEquals($mockTerm, $response->getData()['nhHienhanh']);
    }

    public function testGetDSLopReturnsView()
    {
        session()->put('emailadmin', 'admin@example.com');
        $this->handler->shouldReceive('getClassListForAttendance')->once()->andReturn(['class1']);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanController::class);
        $response = $controller->getDSLop();

        $this->assertEquals('admincp.diem.ad_danhsachlop', $response->name());
        $this->assertCount(1, $response->getData()['dslopsh']);
    }

    public function testGetDSLopHPRedirectsWithoutSession()
    {
        session()->forget('emailadmin');
        session()->forget('emailphutrach');

        $controller = $this->app->make(\App\Controller\Admin\LophocphanController::class);
        $response = $controller->getDSLopHP(new Request());

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
    }

    public function testGetDSLopHPReturnsViewWithSession()
    {
        session()->put('emailadmin', 'admin@example.com');

        // Mock CacheController dependency call
        $mockCacheController = Mockery::mock(\App\Controller\Admin\CacheController::class);
        $mockCacheController->shouldReceive('cacheSLSVLopHocPhan2')->once();
        $this->app->instance(\App\Controller\Admin\CacheController::class, $mockCacheController);

        $this->handler->shouldReceive('getDSLopHP')->once()->andReturn([
            'dsLophp' => [],
            'nhHienhanh' => (object)[],
            'namhoc' => [],
        ]);
        $this->handler->shouldReceive('getSpecialSubjectTypes')->with(1)->once()->andReturn((object)['values' => '1,2']);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanController::class);
        $response = $controller->getDSLopHP(new Request());

        $this->assertEquals('admincp.lophocphan.ad_dslophocphan', $response->name());
    }
}
