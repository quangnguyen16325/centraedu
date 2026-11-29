<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use App\Handler\CTSV\AdDanhGiaRenLuyenHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Http\UploadedFile;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class AdDanhGiaRenLuyenControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(AdDanhGiaRenLuyenHandler::class);
        $this->app->instance(AdDanhGiaRenLuyenHandler::class, $this->handler);
    }

    public function testDanhGiaRenLuyenViewReturnsView()
    {
        $controller = $this->app->make(\App\Controller\CTSV\AdDanhGiaRenLuyenController::class);
        $response = $controller->danhGiaRenLuyenView();

        $this->assertEquals('ctsv.diemrenluyen.Index', $response->name());
    }

    public function testGetExcelProcessesImport()
    {
        Excel::fake();

        $this->handler->shouldReceive('getAllHocKy')->once()->andReturn([]);
        $this->handler->shouldReceive('processExcelImport')->once()->andReturn([
            'excel_data' => [],
            'hocky_data' => [],
            'array_lop' => [],
        ]);

        $file = UploadedFile::fake()->create('test.xlsx');
        $request = new Request([], [], [], [], ['excel_file' => $file]);

        $controller = $this->app->make(\App\Controller\CTSV\AdDanhGiaRenLuyenController::class);
        $response = $controller->getExcel($request);

        $this->assertEquals('ctsv.diemrenluyen.tuychinhnhap', $response->name());
        $this->assertArrayHasKey('array_hocky', $response->getData());
    }

    public function testCommitDataReturnsView()
    {
        session(['excel_data' => [], 'hocky_data' => (object)[]]);

        $this->handler->shouldReceive('processExcelData')->once()->andReturn(['status' => 'success']);

        $request = new Request(['capnhat' => 1]);
        $controller = $this->app->make(\App\Controller\CTSV\AdDanhGiaRenLuyenController::class);
        $response = $controller->commitData($request);

        $this->assertEquals('ctsv.diemrenluyen.index', $response->name());
    }

    public function testXemDiemRenluyenReturnsView()
    {
        $this->handler->shouldReceive('getDanhSachHocKyByLop')->with(1)->once()->andReturn([]);
        $this->handler->shouldReceive('getKetQuaDanhGia')->once()->andReturn(collect([]));

        $request = new Request(['namhoc' => 2024, 'hocky' => 1]);
        $controller = $this->app->make(\App\Controller\CTSV\AdDanhGiaRenLuyenController::class);
        $response = $controller->xemDiemRenluyen($request, 1);

        $this->assertEquals('ctsv.diemrenluyen.index', $response->name());
    }
}
