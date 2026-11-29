<?php

namespace App\Handler\TaiVu;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Hocphi;
use App\Entity\HoaDon;
use Carbon\Carbon;
use App\Entity\Hocphan;
use App\Entity\SVlophocphan;

class BankHandler
{
    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
    }

    public function getSinhvienByMasv($masv)
    {
        return \App\Entity\Sinhvien::query()->select('masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $masv)->first();
    }

    public function getHocphiList($masv, $namhoc, $hocky)
    {
        return \App\Entity\Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $namhoc)
            ->where('table_hocphi.hocky', $hocky)
            ->distinct('sobienlai')->get();
    }

    public function getNamhocByTrangThai($trangthai)
    {
        return \App\Entity\Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', $trangthai)->orderBy('nambatdau', 'desc')->get()->toArray();
    }

    public function getPaymentDeadline($namhocId, $hocky)
    {
        $result = DB::select('SELECT date(ngaybatdau) as ngaybatdau, date(ngayketthuc) as ngayketthuc FROM table_options_hocphi WHERE namhoc = ? AND hocky = ? AND ngayketthuc >= CURDATE() AND ngaybatdau <= CURDATE()', [$namhocId, $hocky]);

        return count($result) > 0 ? $result[0] : null;
    }

    public function getPaymentExceptions()
    {
        return DB::select('SELECT `except` AS loaitru FROM table_options_hocphi WHERE ketthuc >= CURDATE() AND trangthai = 1');
    }

    public function getStudentInfo($masv)
    {
        return DB::select('Select a.masv,a.hodem,a.ten,b.tenlop,a.ngaysinh
                               from table_sinhvien AS a, table_lopsh  AS b
                               WHERE b.id = a.lopsh_id AND a.masv = ?', [$masv]);
    }

    public function getAcademicWarnings($masv)
    {
        return DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?  AND type != 7', [$masv]);
    }

    public function getUnpaidCourseIds($masv, $namhocId, $hocky)
    {
        return DB::select('SELECT a.* FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.namhoc = ? AND a.hocky = ? AND a.masv = ? AND b.lhp_id is null', [$namhocId, $hocky, $masv]);
    }

    public function getTuitionRate($namhocId, $nganhId, $khoahocId)
    {
        $result = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [$namhocId, $nganhId, $khoahocId]);

        return $result ? $result[0] : null;
    }

    public function getTuitionReduction($masv, $namhocId, $hocky)
    {
        return DB::select('SELECT * FROM table_hocphi_giam WHERE hocky=? AND namhoc=? AND masv LIKE ?', [$hocky, $namhocId, $masv]);
    }

    public function getUnpaidTuitionList($masv, $namhocId, $hocky, $onlyActive = true)
    {
        $query = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
            ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhocId)
            ->where('table_svlophocphan.hocky', $hocky);

        if ($onlyActive) {
            $query->where('table_svlophocphan.trangthai', 1);
        }

        return $query->whereNull('table_lophocphan.lhp_id')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getPaidTuitionList($masv, $namhocId, $hocky)
    {
        return Hocphi::query()->select('*', 'table_hocphi.ngaythu', 'table_hocphi.id as hpid')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
            ->join('table_sinhvien', 'table_sinhvien.masv', 'table_hocphi.masv')
            ->where('table_hocphi.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('lhp_id')
            ->where('table_sinhvien.is_tn', 0)
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getOtherPaidInvoices($masv, $namhocId, $hocky)
    {
        return Hocphi::query()->select('*', 'table_hocphi.ngaythu', 'table_hocphi.id as hpid')
            ->join('table_hocphi_hoadon', 'table_hocphi_hoadon.id', 'table_hocphi.khoanthu_id')
            ->join('table_sinhvien', 'table_sinhvien.masv', 'table_hocphi.masv')
            ->where('table_hocphi.masv', $masv)
            ->where('table_hocphi.namhoc', $namhocId)
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_sinhvien.is_tn', 0)
            ->get();
    }

    public function getBHYTInfo($masv, $namhocId, $hocky)
    {
        return DB::select("SELECT '2' as khoanthu_id, masv, 'BHYT' as tenkhoanthu, 'C45-BB' as mauso,'BHYT' as kihieu, sotien, diengiai FROM table_hocphi_bhyt WHERE namhoc = ? AND hocky = ? AND sotien is not null AND masv = ?", [$namhocId, $hocky, $masv]);
    }

    public function getPaidBHYT($masv, $namhocId, $hocky)
    {
        return Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id')->where('masv', $masv)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $namhocId)
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.khoanthu_id', 2)
            ->distinct('sobienlai')->get();
    }

    public function processTuitionPayment($masv, $namhocId, $hocky, $hocphiIDList, $hoadon, $ghichu)
    {
        DB::beginTransaction();

        try {
            foreach ($hocphiIDList as $id) {
                $hp = new Hocphi();
                // $id format: MASV_HOCPHANID_LANHOC_IDLOP
                $sv = explode('_', $id);

                $soTC = Hocphan::query()->find($sv[1]);
                $hp->dathu = 1;
                $hp->sobienlai = date('m') . '/' . date('Y') . '-HP-Agribank';
                $hp->namhoc_thuhocphi = $namhocId;
                $hp->hocky_thuhocphi = $hocky;
                $hp->ngaythu = Carbon::now();
                $hp->sotien = (1 == $sv[2]) ? $hoadon->dongia_hocmoi * $soTC->soTC : $hoadon->dongia_hoclai * $soTC->soTC;
                $hp->nguoithu = 0;
                $hp->hocphan_id = $sv[1];
                $hp->lophocphan_id = $sv[3];
                $hp->masv = $masv;
                $hp->namhoc = $namhocId;
                $hp->hocky = $hocky;
                $hp->ghichu = $ghichu;
                $hp->lanhoc = $sv[2];
                $hp->save();

                DB::update(
                    'update table_svlophocphan set trangthai = 0 where masv = ? AND hocky = ? AND namhoc = ? AND hocphan_id = ?',
                    [$masv, $hocky, $namhocId, $sv[1]]
                );
            }
            DB::commit();

            return 0; // Success
        } catch (\Exception $e) {
            DB::rollBack();

            return 1; // Failure
        }
    }

    public function processBHYTPayment($masv, $namhocId, $hocky, $tongkinhphi)
    {
        // Logic mainly from bhyt2 method
        $hoadon = HoaDon::query()->find(2); // Assuming ID 2 is for BHYT/Other

        if (!$hoadon) {
            return 1;
        }

        $hoadon->sohoadon = $hoadon->sohoadon + 1;
        $hoadon->save();
        $so = $hoadon->sohoadon;
        $kyhieu = date('m') . '/' . date('Y') . '-' . $hoadon->kihieu;

        $hp = new Hocphi();
        $hp->dathu = 1;
        $hp->sobienlai = $kyhieu . '-' . sprintf('%0' . 5 . 's', $so);
        $hp->namhoc_thuhocphi = $namhocId;
        $hp->hocky_thuhocphi = $hocky;
        $hp->ngaythu = Carbon::now();
        $hp->sotien = $tongkinhphi;
        $hp->nguoithu = 0;
        $hp->masv = strtoupper($masv);
        $hp->namhoc = $namhocId;
        $hp->hocky = $hocky;
        $hp->khoanthu_id = 2; // BHYT
        $hp->save();

        return 0;
    }

    public function getLoaiKhoanThu($namhocId, $hocky)
    {
        return DB::select('SELECT * FROM table_hocphi_loaikhoanthu WHERE namhoc = ? AND hocky = ? ', [$namhocId, $hocky]);
    }
}
