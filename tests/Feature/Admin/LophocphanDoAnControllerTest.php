<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\LophocphanDoAnHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class LophocphanDoAnControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        $this->handler = Mockery::mock(LophocphanDoAnHandler::class);
        $this->app->instance(LophocphanDoAnHandler::class, $this->handler);
    }

    public function testGetDoiDoAnRedirectsToAddStudent()
    {
        $mockDoan = (object)['values' => '1,2,3'];
        Storage::disk('public')->put('config/string_doan.json', json_encode($mockDoan));

        $this->handler->shouldReceive('getStudentDoanIds')
            ->once()
            ->andReturn([(object)['id' => 123]]);

        $request = new Request(['masv' => 'SV001']);
        $controller = $this->app->make(\App\Controller\Admin\LophocphanDoAnController::class);
        $response = $controller->getDoiDoAn($request);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp/them-sinh-vien-lhp-doan/123?masv=SV001', $response->getTargetUrl());
    }

    public function testGetDSLopHPDoAnTongHopReturnsView()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('getAdminContext')->once()->andReturn([
            'namhoc' => [],
            'nhHienhanh' => ['id' => 5, 'hocky' => 2],
        ]);
        $this->handler->shouldReceive('applySessionOverrides')->once()->andReturn(['id' => 5, 'hocky' => 2]);
        $this->handler->shouldReceive('getProjectTypeCounts')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanDoAnController::class);
        $response = $controller->getDSLopHPDoAnTongHop();

        $this->assertEquals('admincp.doan.ad_tonghop_doan', $response->name());
    }

    public function testGetDSLopHPDoAnReturnsViewWithData()
    {
        session(['emailadmin' => 'admin@test.com']);
        Storage::disk('public')->put('config/string_doan.json', json_encode((object)['values' => '1,2,3']));

        $this->handler->shouldReceive('getAcademicYearOptions')->once()->andReturn([]);
        $this->handler->shouldReceive('getStudentsInLhpDoAn')->with(123)->once()->andReturn([]);
        $this->handler->shouldReceive('getDslhpDoan')->once()->andReturn(collect([]));
        $this->handler->shouldReceive('getProjectTypeCounts')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanDoAnController::class);
        $response = $controller->getDSLopHPDoAn(123);

        $this->assertEquals('admincp.doan.ad_dslophocphan_doan', $response->name());
        $this->assertArrayHasKey('dsLophp', $response->getData());
    }

    public function testPostAddLHPDoAnCreatesAndRedirects()
    {
        session(['emailadmin' => 'admin', 'email' => 'admin@test.com']);

        $this->handler->shouldReceive('getSessionNamHocHienHanh')->once()->andReturn(['id' => 5, 'hocky' => 2]);
        $this->handler->shouldReceive('createLhpDoan')->once()->andReturn(456);

        $request = new Request([
            'tenlop' => 'Test Class',
            'id_hocphan' => 1,
            'id_gv' => 1,
        ]);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanDoAnController::class);
        $response = $controller->postAddLHPDoAn($request);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/admincp/them-sinh-vien-lhp-doan/456', $response->getTargetUrl());
    }

    public function testGetThemSVLHPDoAnReturnsView()
    {
        session(['emailadmin' => 'admin']);

        $this->handler->shouldReceive('getStudentsForAdd')->with(123)->once()->andReturn([]);
        $this->handler->shouldReceive('getLhpById')->with(123)->once()->andReturn((object)['id_hocphan' => 1]);

        $controller = $this->app->make(\App\Controller\Admin\LophocphanDoAnController::class);
        $response = $controller->getThemSVLHPDoAn(123);

        $this->assertEquals('admincp.doan.them_svlophpdoan', $response->name());
    }
}
