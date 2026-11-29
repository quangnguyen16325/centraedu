<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\TKBHandler;
use App\Handler\SV\MainHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class TKBControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function testGetLopHocPhanReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = ['masv' => '12345'];
        $mockNamHoc = (object)['id' => 1, 'hocky' => 1];
        $mockLopHP = ['lop1', 'lop2'];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);
        $mockMainHandler->shouldReceive('getNamHocHienHanh')->once()->andReturn($mockNamHoc);

        $mockTKBHandler = Mockery::mock(TKBHandler::class);
        $mockTKBHandler->shouldReceive('getLopHocPhanQuanLy')
            ->with('12345', 1, 1)
            ->once()
            ->andReturn($mockLopHP);

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(TKBHandler::class, $mockTKBHandler);

        $controller = $this->app->make(\App\Controller\SV\TKBController::class);
        $request = Request::create('/test', 'GET');

        $view = $controller->getLopHocPhan();

        $this->assertEquals('sv.lophocphan.quanly', $view->name());
        $this->assertEquals($mockLopHP, $view->getData()['lophocphan']);
    }

    public function testGetLichTrinhReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = ['masv' => '12345'];
        $mockNamHoc = (object)['id' => 1, 'hocky' => 1];
        $mockLopHpInfo = [(object)['id' => 10, 'id_hocphan' => 20]];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);
        $mockMainHandler->shouldReceive('getNamHocHienHanh')->once()->andReturn($mockNamHoc);

        $mockTKBHandler = Mockery::mock(TKBHandler::class);
        $mockTKBHandler->shouldReceive('getLichTrinhDetail')->once()->andReturn([]);
        $mockTKBHandler->shouldReceive('getLopHpInfo')->once()->andReturn($mockLopHpInfo);
        $mockTKBHandler->shouldReceive('getLopHpNoidung')->once()->andReturn([]);
        $mockTKBHandler->shouldReceive('getHocPhanInfo')->once()->andReturn('HP Info');

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(TKBHandler::class, $mockTKBHandler);

        $controller = $this->app->make(\App\Controller\SV\TKBController::class);

        $view = $controller->getLichTrinh(10);

        $this->assertEquals('sv.lophocphan.lichtrinh', $view->name());
        $this->assertEquals($mockStudentInfo, $view->getData()['ttSv']);
        $this->assertEquals('HP Info', $view->getData()['hp']);
    }

    public function testGetFullTKBReturnsComplexView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        Storage::disk('public')->put('config/namhh2.json', json_encode(['batdaunamhoc' => date('Y-m-d')]));
        Storage::disk('public')->put('config/hocphi_khoahethong.json', json_encode([['thoigiankhoa' => date('Y-m-d')]]));

        $mockStudentInfo = ['masv' => '12345'];
        $mockNamHoc = (object)['id' => 1, 'hocky' => 1];

        $mockMainHandler = Mockery::mock(MainHandler::class);
        $mockMainHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudentInfo);
        $mockMainHandler->shouldReceive('getNamHocConfigs')->once()->andReturn($mockNamHoc);

        $mockTKBHandler = Mockery::mock(TKBHandler::class);
        $mockTKBHandler->shouldReceive('getHocKyHienHanhSetting')->once()->andReturn([]);
        $mockTKBHandler->shouldReceive('getStringDoan')->once()->andReturn((object)['values' => '1,2']);

        $mockTKBHandler->shouldReceive('getTKBFull')->times(2)->andReturn(collect([])); // returns empty collection for both calls

        $mockTKBHandler->shouldReceive('getBaoNghi')->once()->andReturn([]);
        $mockTKBHandler->shouldReceive('getBaoBuFull')->once()->andReturn([]);

        $this->app->instance(MainHandler::class, $mockMainHandler);
        $this->app->instance(TKBHandler::class, $mockTKBHandler);

        $controller = $this->app->make(\App\Controller\SV\TKBController::class);

        $view = $controller->getFullTKB();

        $this->assertEquals('sv.thoikhoabieu.fulltkb', $view->name());
    }
}
