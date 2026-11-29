<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use App\Controller\CTSV\DM_DiemRenLuyen_Controller;
use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_LopHoc\DM_LopHoc_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Repository\SV\SV_Repository;
use App\Service\DanhGiaService;
use App\Service\DTAPIService;
use App\Service\TieuChiService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class DiemRenLuyenControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected function getControllerWithMocks(&$mocks)
    {
        $mocks['mauTieuChi'] = Mockery::mock(DM_MauTieuChi_Repository::class);
        $mocks['dotDanhGia'] = Mockery::mock(DM_DotDanhGia_Repository::class);
        $mocks['danhGiaService'] = Mockery::mock(DanhGiaService::class);
        $mocks['svRepo'] = Mockery::mock(SV_Repository::class);
        $mocks['daotaoAPI'] = Mockery::mock(DTAPIService::class);
        $mocks['tieuChiService'] = Mockery::mock(TieuChiService::class);
        $mocks['lopHoc'] = Mockery::mock(DM_LopHoc_Repository::class);
        $mocks['danhGiaCT'] = Mockery::mock(DanhGiaChiTiet_Repository::class);

        $this->app->instance(DM_MauTieuChi_Repository::class, $mocks['mauTieuChi']);
        $this->app->instance(DM_DotDanhGia_Repository::class, $mocks['dotDanhGia']);
        $this->app->instance(DanhGiaService::class, $mocks['danhGiaService']);
        $this->app->instance(SV_Repository::class, $mocks['svRepo']);
        $this->app->instance(DTAPIService::class, $mocks['daotaoAPI']);
        $this->app->instance(TieuChiService::class, $mocks['tieuChiService']);
        $this->app->instance(DM_LopHoc_Repository::class, $mocks['lopHoc']);
        $this->app->instance(DanhGiaChiTiet_Repository::class, $mocks['danhGiaCT']);

        return $this->app->make(DM_DiemRenLuyen_Controller::class);
    }

    public function testDanhSachDiemRenLuyenLopReturnsEmptyWhenNoLopProvided()
    {
        $controller = $this->getControllerWithMocks($mocks);
        $request = Request::create('/test', 'GET', ['lop' => '']);

        $response = $controller->danhSachDiemRenLuyenLop($request);

        $this->assertEquals([], $response);
    }

    public function testDanhSachDiemRenLuyenLopAbortsWhenNoDotdanhgia()
    {
        $controller = $this->getControllerWithMocks($mocks);
        $request = Request::create('/test', 'GET', ['lop' => '21T1']);

        $mocks['dotDanhGia']->shouldReceive('getHienHanh')->once()->andReturn(null);

        $this->expectException(\Symfony\Component\HttpKernel\Exception\HttpException::class);
        $this->expectExceptionMessage('Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');

        $controller->danhSachDiemRenLuyenLop($request);
    }

    public function testDanhSachDiemRenLuyenLopReturnsJson()
    {
        $controller = $this->getControllerWithMocks($mocks);
        $request = Request::create('/test', 'GET', ['lop' => '21T1']);

        $dotDanhGia = (object)['id' => 1, 'hocKy' => 2];
        $expectedResult = ['student1', 'student2'];

        $mocks['dotDanhGia']->shouldReceive('getHienHanh')->once()->andReturn($dotDanhGia);
        $mocks['dotDanhGia']->shouldReceive('getDSDanhGiaByLopAndHocKy')->with('21T1', 1)->once()->andReturn($expectedResult);

        $response = $controller->danhSachDiemRenLuyenLop($request);

        $this->assertInstanceOf(\Illuminate\Http\JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEquals(json_encode($expectedResult), $response->getContent());
    }

    public function testGetDanhGiaSVReturnsJsonWithMergedTieuChi()
    {
        $controller = $this->getControllerWithMocks($mocks);

        $mockDiem = (object)[
            'dotDanhGia' => (object)['MauTieuChi_Id' => 2, 'idDaoTao' => 10, 'TenHocKy' => 'HK1'],
            'sinhVien' => (object)['MaSV' => '12345'],
        ];
        $mockTieuChiCT = ['tieu_chi_1', 'tieu_chi_2'];
        $mockDiemHocTap = 8.5;
        $mockMergedTieuChi = ['merged' => true];

        $mocks['danhGiaCT']->shouldReceive('find')->with(1, ['dotDanhGia', 'sinhVien'])->once()->andReturn($mockDiem);
        $mocks['mauTieuChi']->shouldReceive('getTieuChiChiTietOfMau')->with(2)->once()->andReturn($mockTieuChiCT);
        $mocks['daotaoAPI']->shouldReceive('getDiemSV')->with(10, 'HK1', '12345')->once()->andReturn([$mockDiemHocTap]);
        $mocks['tieuChiService']->shouldReceive('diemHocTap')->with([$mockDiemHocTap])->once()->andReturn($mockDiemHocTap);
        $mocks['danhGiaService']->shouldReceive('mergeTieuChiAndDanhGia')->with($mockTieuChiCT, $mockDiem, $mockDiemHocTap)->once()->andReturn($mockMergedTieuChi);

        $response = $controller->getDanhGiaSV(1);

        $this->assertInstanceOf(\Illuminate\Http\JsonResponse::class, $response);
        $this->assertEquals(200, $response->getStatusCode());

        $content = json_decode($response->getContent(), true);
        $this->assertEquals($mockMergedTieuChi, $content['tieuChi']);
    }
}
