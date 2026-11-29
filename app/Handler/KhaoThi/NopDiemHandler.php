<?php

namespace App\Handler\KhaoThi;

use App\Entity\Giangvien;
use App\Entity\Donvi;
use App\Service\NamhocService;
use Illuminate\Support\Facades\DB;

class NopDiemHandler
{
    private NamhocService $namhocService;

    public function __construct(NamhocService $namhocService)
    {
        $this->namhocService = $namhocService;
    }

    public function getNhanBangDiem($id)
    {
        $namhh = $this->namhocService->getCurrentTerm();

        return DB::table('table_khaothi_nhanbangdiem')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_khaothi_nhanbangdiem.idlop')
            ->where('table_lophocphan.namhoc', $namhh->id)
            ->where('table_lophocphan.hocky', $namhh->hocky)
            ->where('table_khaothi_nhanbangdiem.idlop', $id)
            ->select('table_khaothi_nhanbangdiem.*', 'table_lophocphan.*')
            ->first();
    }

    public function getGiangVienEdit($id)
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'donvi_id')
            ->first();
    }

    public function getDsGiangVienNhapDiem($namhocId, $hocky)
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();

        return DB::select('SELECT DISTINCT(a.id_gv) AS id, a.malop, b.chucdanh, b.hodem, b.ten, b.phone FROM table_lophocphan AS a, table_giangvien AS b WHERE a.id_gv = b.id AND a.lhp_id is null AND a.namhoc = ? AND a.hocky = ? AND a.id_hocphan NOT IN(' . $doan->values . ')', [$namhocId, $hocky]);
    }

    public function getDsLopHocPhanGV($gvId, $namhocId, $hocky)
    {
        return DB::select('SELECT * FROM table_lophocphan WHERE id_gv = ? AND namhoc = ? AND hocky = ? AND lhp_id is null', [$gvId, $namhocId, $hocky]);
    }

    public function getKhoaNhapDiemTatCaTrangThai($idlop)
    {
        return DB::select('SELECT id, xacnhangiuaky, xacnhanthanhphan, xacnhancuoiky FROM table_khaothi_khoanhapdiem WHERE idlop = ?', [$idlop]);
    }

    public function getKhaoThiSokhop($idlop)
    {
        $temp = DB::select('SELECT id, khaothi_sokhop FROM table_lophocphan WHERE trangthai != 0 AND id = ?', [$idlop]);

        return count($temp) > 0 ? $temp[0] : null;
    }

    public function getViewAllLopHocPhan($namhocId, $hocky, $doanValue2, $gdtcValue2)
    {
        $lophocphan = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->whereNotIn('table_lophocphan.id_hocphan', $doanValue2)
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtcValue2)
            ->whereNull('table_lophocphan.lhp_id')
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('*', 'table_lophocphan.id AS idlop')
            ->orderBy('table_lophocphan.id_hocphan')
            ->get();

        $ds_lophp2 = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->whereNotIn('table_lophocphan.id_hocphan', $doanValue2)
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtcValue2)
            ->whereNull('table_lophocphan.lhp_id')
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', 3)
            ->select('*', 'table_lophocphan.id AS idlop')
            ->orderBy('table_lophocphan.id_hocphan')
            ->get();

        return $lophocphan->merge($ds_lophp2);
    }

    public function getTrongSoLhpAllKhoa($idlop)
    {
        $trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.trongso', '<>', 0)
            ->where('table_trongso_lhp.id_lhp', $idlop)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();

        if (0 == count($trongso)) {
            $trongso = [];
            $trongso[] = (object)['id' => '1', 'matrongso' => 'chuyen_can', 'trongso' => '0.2', 'trongsothat' => '0.2',  'tentrongso' => 'Chuyên cần'];
            $trongso[] = (object)['id' => '3', 'matrongso' => 'giua_ky', 'trongso' => '0.2', 'trongsothat' => '0.2',  'tentrongso' => 'Giữa kỳ'];
            $trongso[] = (object)['id' => '4', 'matrongso' => 'cuoi_ky', 'trongso' => '0.6', 'trongsothat' => '0.6',  'tentrongso' => 'Cuối kỳ'];
        }

        return $trongso;
    }

    public function getKhoaNhapDiemTatCa($idlop)
    {
        return DB::select('SELECT * FROM table_khaothi_khoanhapdiem WHERE idlop = ?', [$idlop]);
    }

    public function getDsDonVi()
    {
        return Donvi::query()->select('*')->get()->toArray();
    }

    public function updateGiangVien($id, $data)
    {
        $gv = Giangvien::query()->where('id', $id)->first();

        if ($gv) {
            $gv->hodem = $data['hodem'] ?? $gv->hodem;
            $gv->ten = $data['ten'] ?? $gv->ten;
            $gv->username = $data['username'] ?? $gv->username;
            $gv->phone = $data['phone'] ?? $gv->phone;
            $gv->chucdanh = $data['chucdanh'] ?? $gv->chucdanh;
            $gv->email = $data['email'] ?? $gv->email;
            $gv->donvi_id = $data['donvi'] ?? $gv->donvi_id;
            $gv->save();
        }

        return $gv;
    }

    public function checkKhoaNhapDiem($id)
    {
        return DB::select('SELECT * FROM table_khaothi_khoanhapdiem WHERE idlop = ?', [$id]);
    }

    public function updateKhoaNhapDiemWithNgay($loai, $ngay, $id)
    {
        DB::update('UPDATE table_khaothi_khoanhapdiem SET ' . $loai . ' = ? WHERE idlop = ?', [$ngay, $id]);
    }

    public function updateKhoaNhapDiemNow($loai, $id)
    {
        DB::update('UPDATE table_khaothi_khoanhapdiem SET ' . $loai . ' = now() WHERE idlop = ?', [$id]);
    }

    public function insertKhoaNhapDiem($loai, $ngay, $id)
    {
        DB::update('INSERT INTO table_khaothi_khoanhapdiem(idlop, ' . $loai . ') VALUES(?, ?)', [$id, $ngay]);
    }
}
