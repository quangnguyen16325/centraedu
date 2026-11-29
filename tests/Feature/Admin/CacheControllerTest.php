<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\CacheHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Support\Facades\Storage;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class CacheControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');

        // Seed files that CacheController expects to read
        Storage::disk('public')->put('config/string_gdtc.json', json_encode('1,2,3'));
        Storage::disk('public')->put('config/string_tadb.json', json_encode('4,5,6'));
        Storage::disk('public')->put('config/namhh2.json', json_encode(['batdaunamhoc' => '2024-08-15']));

        $this->handler = Mockery::mock(CacheHandler::class);
        $this->app->instance(CacheHandler::class, $this->handler);

        // Mock SettingService to avoid network calls in cacheOption()
        $settingService = Mockery::mock(\App\Service\SettingService::class);
        $settingService->shouldReceive('get')->with('cache.dk_servers', Mockery::any())->andReturn('');
        $this->app->instance(\App\Service\SettingService::class, $settingService);
    }

    public function testCacheReturnsView()
    {
        $controller = $this->app->make(\App\Controller\Admin\CacheController::class);
        $response = $controller->cache(new Request());
        $this->assertEquals('admincp.cache.cache', $response->name());
    }

    public function testCacheDSThiStoresJson()
    {
        $mockNh = (object)['id' => 5, 'hocky' => 2];
        $this->handler->shouldReceive('getNamhocHienHanhFull')->andReturn($mockNh);
        $this->handler->shouldReceive('getDsThi')->with(5, 2)->once()->andReturn(['test' => 'data']);
        $this->handler->shouldReceive('getDoanThi')->with(5, 2)->once()->andReturn(['doan' => 'data']);

        $controller = $this->app->make(\App\Controller\Admin\CacheController::class);
        $controller->cacheDSThi(new Request());

        Storage::disk('public')->assertExists('config/dsthi_5_2.json');
        Storage::disk('public')->assertExists('config/doan_5_2.json');

        $this->assertStringContainsString('"test":"data"', Storage::disk('public')->get('config/dsthi_5_2.json'));
    }

    public function testCacheOptionRunsMultipleCaches()
    {
        // Mocking various calls inside cache_Option (which calls many private/internal methods)
        $this->handler->shouldReceive('getAllNamHoc')->once()->andReturn([]);
        $this->handler->shouldReceive('getNamhocHienHanhFull')->andReturn((object)['id' => 5, 'hocky' => 2]);
        $this->handler->shouldReceive('getAllOptions')->once()->andReturn([]);
        $this->handler->shouldReceive('getAllPhong')->once()->andReturn([]);
        $this->handler->shouldReceive('getNamHocHienHanhTableObjects')->once()->andReturn([]);
        $this->handler->shouldReceive('getHocPhanLoaiByType')->andReturn((object)['values' => '1,2,3']);

        // cacheSiSo calls
        $this->handler->shouldReceive('getLopHocPhan')->andReturn([]);
        $this->handler->shouldReceive('getLopHocPhanByNamHoc')->andReturn(collect([]));
        $this->handler->shouldReceive('getDoanLopHP')->andReturn([]);
        $this->handler->shouldReceive('getDoanChiTietSV')->andReturn([]);
        $this->handler->shouldReceive('getThoiGianXacNhan')->andReturn([]);
        $this->handler->shouldReceive('getHocPhiKhoaHeThong')->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\CacheController::class);

        // Suppress output redirect (echoes in controller)
        ob_start();
        $controller->cache_Option(new Request());
        ob_end_clean();

        Storage::disk('public')->assertExists('config/namhoc.json');
        Storage::disk('public')->assertExists('config/namhh.json');
    }

    public function testCacheAllHandlesDangkytinchiFlag()
    {
        $request = new Request([
            'dangkytinchi' => 'true',
            'id' => 5,
            'hocky' => 2,
        ]);

        $this->handler->shouldReceive('getAllNamHoc')->andReturn([]);
        $this->handler->shouldReceive('getEnrollmentByLanhoc')->with(5, 2, '1,2,3', '4,5,6', Mockery::any())->andReturn([]);
        $this->handler->shouldReceive('getEnrollmentByHocPhanType')->andReturn([]);

        $this->handler->shouldReceive('getDotDangKyHienHanh')->andReturn((object)['id' => 5]);
        $this->handler->shouldReceive('getActiveKhaoSat')->andReturn([]);
        $this->handler->shouldReceive('getDotDangKyTinChi')->andReturn([]);
        $this->handler->shouldReceive('getHocPhanBasic')->andReturn([]);
        $this->handler->shouldReceive('getHocPhanFull')->andReturn([]);
        $this->handler->shouldReceive('getKhungChuongTrinhFull')->andReturn([]);

        $this->handler->shouldReceive('getNamhocHienHanhFull')->andReturn((object)['id' => 5, 'hocky' => 2]);
        $this->handler->shouldReceive('getLopHocPhan')->andReturn([]);
        $this->handler->shouldReceive('getLopHocPhanByNamHoc')->andReturn(collect([]));

        $this->handler->shouldReceive('getGiangVienBasic')->andReturn([]);
        $this->handler->shouldReceive('getGiangVienEmail')->andReturn([]);

        $this->handler->shouldReceive('getDoanLopHP')->andReturn([]);
        $this->handler->shouldReceive('getDoanChiTietSV')->andReturn([]);
        $this->handler->shouldReceive('getThoiGianXacNhan')->andReturn([]);

        $this->handler->shouldReceive('getHocPhiKhoaHeThong')->andReturn([]);
        $this->handler->shouldReceive('getPhanLuong')->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\CacheController::class);

        ob_start();
        $controller->cacheAll($request);
        ob_end_clean();

        Storage::disk('public')->assertExists('home/dangkytinchi.json');
    }
}
