<?php

namespace App\Repository\DM_DotDanhGia;

use App\Entity\DM_DotDanhGia;
use App\Entity\table_namhoc_hocky;
use App\Repository\BaseRepository;
use App\Repository\SV\SV_Repository;
use Illuminate\Support\Facades\DB;

class DM_DotDanhGia_Repository extends BaseRepository implements DM_DotDanhGia_RepositoryInterface
{
    public function __construct(
        private readonly SV_Repository $SV_Repository
    ) {
        $this->setModel();
    }

    public function getModel()
    {
        return DM_DotDanhGia::class;
    }

    public function getHienHanh()
    {
        return DM_DotDanhGia::query()->where('HienHanh', 1)->with('hocKy')->first();
    }

    public function getDSDanhGiaByLopAndHocKy($idLop, $dotdanhgia)
    {
        //HOC KY NAM DANG XET
        $dangxet = DB::select('SELECT id, hocky FROM table_namhoc_hocky WHERE namhoc_key = (SELECT HocKy_Id FROM table_drl_dm_dotdanhgia WHERE HienHanh = 1)');

        if (null == $dangxet) {
            exit();
        }

        //NEU HOC KY DANG XET = 2
        if (1 == $dangxet[0]->hocky) {
            $dsSinhVienDanhGia = DB::select('SELECT b.*, a.* FROM table_sinhvien AS a, table_lopsh as b WHERE  a.lopsh_id = b.id AND  a.lopsh_id = ? And masv not in (select masv from table_hocvu_ketqua WHERE type != 7 AND namhoc < ?) ORDER BY a.masv ASC', [$idLop, $dangxet[0]->id, $dangxet[0]->hocky]);
        } else {
            $dsSinhVienDanhGia = DB::select('SELECT b.*, a.* FROM table_sinhvien AS a, table_lopsh as b WHERE  a.lopsh_id = b.id AND  a.lopsh_id = ? And masv not in (select masv from table_hocvu_ketqua WHERE type != 7 AND (namhoc < ? OR (namhoc = ? AND hocky = 1))) ORDER BY a.masv ASC', [$idLop, $dangxet[0]->id, $dangxet[0]->id, $dangxet[0]->hocky]);
        }

        $ketqua = DB::select('SELECT * FROM table_drl_danhgiachitiet WHERE HocKy_Id = (SELECT id FROM table_drl_dm_dotdanhgia WHERE HienHanh = 1)');
        $iii = 0;

        foreach ($dsSinhVienDanhGia as $d) {
            $danhGia = ['SinhVienDanhGia' => null, 'CanBoLopDanhGia' => null, 'TongSoDiem' => 0, 'TongSoDiemSinhVien' => 0, 'GhiChu' => ''];
            $d->danhGia = $danhGia;
            $d->MaSV = $d->masv;

            foreach ($ketqua as $kq) {
                if ($kq->MaSV == $d->masv) {
                    $danhGia = ['id' => $kq->id, 'GiangVienDuyet' => $kq->GiangVienDuyet, 'SinhVienDanhGia' => $kq->SinhVienDanhGia, 'CanBoLopDanhGia' => $kq->CanBoLopDanhGia, 'TongSoDiem' => $kq->TongSoDiem, 'TongSoDiemSinhVien' => $kq->TongSoDiemSinhVien, 'GhiChu' => $kq->GhiChu];
                    $d->danhGia = $danhGia;
                }
            }
        }

        //$dsSinhVienDanhGia = $this->SV_Repository->getModelEq()->where('lopsh_id', $idLop)
        //->with(['danhGia' => function ($query) use ($idHocKy) {
        //  $query->where('HocKy_Id', $idHocKy);
        //}])->orderBy('masv')->get();
        /*
        $dsSinhVienDanhGia = collect($dsSinhVienDanhGia)->map(funtion($sv){
            $sv['MaSV'] = $sv->masv;
        });
        */
        return $dsSinhVienDanhGia;
    }

    public function updateHienHanh($id)
    {
        $this->model->where('HienHanh', true)->update([
            'HienHanh' => false,
        ]);

        return $this->model->where('id', $id)->update([
            'HienHanh' => true,
        ]);
    }

    /**
     * Get all academic semesters ordered by namhoc_key descending
     */
    public function getHocKyList()
    {
        return table_namhoc_hocky::query()->orderBy('namhoc_key', 'desc')->get();
    }
}
