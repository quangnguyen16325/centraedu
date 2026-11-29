<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use App\Handler\CTSV\AdQuanLySvHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class AdQuanLySvControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(AdQuanLySvHandler::class);
        $this->app->instance(AdQuanLySvHandler::class, $this->handler);
    }

    public function testDanhSachSvViewReturnsView()
    {
        session(['emailadmin' => 'admin@test.com', 'email' => 'admin@test.com']);

        $this->handler->shouldReceive('getTeacherInfo')->once()->andReturn([]);
        $this->handler->shouldReceive('getAllClasses')->once()->andReturn([]);
        $this->handler->shouldReceive('getAllMajors')->once()->andReturn([]);
        $this->handler->shouldReceive('getStudentList')->once()->andReturn(collect([]));

        $controller = $this->app->make(\App\Controller\CTSV\AdQuanLySvController::class);
        $response = $controller->danhSachSvView(new Request());

        $this->assertEquals('ctsv.sinhvien.DanhSach', $response->name());
        $this->assertArrayHasKey('sinhvien', $response->getData());
    }

    public function testChiTietSinhVienViewReturnsView()
    {
        $this->handler->shouldReceive('getStudentFullDetails')->with('SV001')->once()->andReturn([
            'sinhvien' => (object)[],
            'sinhvien_chitiet' => (object)[],
            'sinhvienTamtru' => [],
            'kyluat' => [],
            'khenthuong' => [],
            'log_sinhvien' => [],
            'renluyen' => [],
            'renluyen_chart' => [],
            'tamtru' => [],
        ]);

        $controller = $this->app->make(\App\Controller\CTSV\AdQuanLySvController::class);
        $response = $controller->chiTietSinhVienView(new Request(), 'SV001');

        $this->assertEquals('ctsv.sinhvien.Chitiet', $response->name());
    }

    public function testCaNhanStoreValidatesAndUpdates()
    {
        session(['emailadmin' => 'admin']);

        $this->handler->shouldReceive('getStudentByMasv')->with('SV001')->andReturn((object)['masv' => 'SV001']);
        $this->handler->shouldReceive('prepareStudentUpdateData')->once()->andReturn([
            'sinhvien' => [],
            'chitiet' => [],
        ]);
        $this->handler->shouldReceive('updateStudentProfile')->once();

        $request = new Request([
            'data' => [
                'sinhvien' => ['hodem' => 'Nguyen', 'ten' => 'An'],
                'chitiet' => ['lienlac' => []],
            ],
        ]);

        $controller = $this->app->make(\App\Controller\CTSV\AdQuanLySvController::class);
        $response = $controller->caNhanStore($request, 'SV001');

        $this->assertEquals(302, $response->getStatusCode());
    }
}
