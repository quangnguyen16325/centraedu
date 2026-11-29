<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use App\Entity\Hocvu;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class CTSVRestHandler extends BaseHandler
{
    public function getStudentGrades($masv, $namhoc, $hocky, $type = '4')
    {
        $column = '10' == $type ? 'diemTB10' : 'diemTB4';

        $hocvu = Hocvu::query()->select('masv', $column)
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get();

        if (0 == count($hocvu)) {
            return '0';
        }

        return $hocvu[0]->$column;
    }

    public function getClassList()
    {
        return Lopsinhhoat::query()->select('id', 'tenlop')->get()->toArray();
    }

    public function getStudentsByClass($id)
    {
        $query = DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $id)
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select('table_sinhvien.id', 'table_nganh.tennganh', 'table_sinhvien.ghichu', 'table_sinhvien_chitiet.dienthoai', 'table_sinhvien_chitiet.dienthoaigiadinh', 'table_sinhvien.masv', 'table_sinhvien.email', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh');

        if (0 == $id) {
            // Slight variation in query for id 0 (all students?) - logic copied from controller
            $query = DB::table('table_sinhvien')
                ->where('table_sinhvien.lopsh_id', $id)
                ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
                ->where('table_sinhvien.lopsh_id', $id)
                ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
                ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
                ->select('table_sinhvien.id', 'table_nganh.tennganh', 'table_sinhvien.ghichu', 'table_sinhvien.dienthoai', 'table_sinhvien.dienthoaigiadinh', 'table_sinhvien.masv', 'table_sinhvien.email', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh');
        }

        $dssvlsh = $query->get();

        $svConfig = CacheHelper::get('config/xulyhocvu.json');

        foreach ($dssvlsh as $item) {
            $item->trangthai = '0';

            if ($svConfig) {
                foreach ($svConfig as $s) {
                    if (isset($s[1]) && $s[1] == $item->masv) {
                        $item->trangthai = 'Đã bị Xử lý học vụ';
                        break;
                    }
                }
            }
        }

        return $dssvlsh;
    }

    public function getStudentFullInfo()
    {
        $ds = CacheHelper::get('config/sinhvien_full.json');
        $dsChitiet = CacheHelper::get('config/sinhvien_chitiet.json');
        $svConfig = CacheHelper::get('config/xulyhocvu.json');

        if (!$ds) {
            return [];
        }

        foreach ($ds as $item) {
            $item->trangthai = '0';

            if ($svConfig) {
                foreach ($svConfig as $s) {
                    if (isset($s[1]) && $s[1] == $item->masv) {
                        $item->trangthai = $s[1];
                        break;
                    }
                }
            }

            if ($dsChitiet) {
                foreach ($dsChitiet as $s) {
                    if ($s->masv == $item->masv) {
                        $item->dienthoai = $s->dienthoai ?? '';
                        $item->dienthoaigiadinh = $s->dienthoaigiadinh ?? '';
                        $item->noisinh = $s->noisinh ?? '';
                        break;
                    }
                }
            }
        }

        return $ds;
    }

    public function getTeacherInfo($classId)
    {
        $info = DB::select('SELECT b.chucdanh, b.hodem, b.ten, b.email FROM table_lopsh AS a, table_giangvien AS b WHERE a.gv_id = b.id AND a.id = ?', [$classId]);

        return count($info) > 0 ? $info[0] : null;
    }

    public function getStudentDetailByEmail($email)
    {
        $item = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh', 'table_khoahoc.khoahoc', 'table_nganh.tenNganh', 'table_lopsh.tenlop', 'table_khoa.tenKhoa')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoa', 'table_khoa.id', '=', 'table_nganh.khoa_it')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_sinhvien.email', $email)->first();

        if ($item) {
            $svConfig = CacheHelper::get('config/xulyhocvu.json');
            $item->trangthai = '0';

            if ($svConfig) {
                foreach ($svConfig as $s) {
                    if (isset($s[1]) && $s[1] == $item->masv) {
                        $item->trangthai = $s[1];
                        break;
                    }
                }
            }
        }

        return $item;
    }

    public function getStudentDetailByMasv($masv)
    {
        $item = Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh', 'table_sinhvien.gioitinh', 'table_khoahoc.khoahoc', 'table_nganh.tenNganh', 'table_lopsh.tenlop', 'table_khoa.tenKhoa', 'table_sinhvien_chitiet.dienthoai', 'table_sinhvien_chitiet.dienthoaigiadinh', 'table_sinhvien_chitiet.noisinh', 'table_sinhvien_chitiet.cmnd', 'table_sinhvien_chitiet.noicap', 'table_sinhvien_chitiet.ngaycap', 'table_sinhvien_chitiet.dia_chi_lien_lac', 'table_sinhvien.email')
            ->selectRaw("CONCAT(?, '/uploads/sinhvien/', table_sinhvien.masv, '.jpg') AS anhthe", [config('app.url')])
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->join('table_khoa', 'table_khoa.id', '=', 'table_nganh.khoa_it')
            ->join('table_khoahoc', 'table_khoahoc.id', '=', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_sinhvien.masv', $masv)->first();

        if ($item) {
            $svConfig = CacheHelper::get('config/xulyhocvu.json');
            $dsChitiet = CacheHelper::get('config/sinhvien_chitiet.json');

            $item->trangthai = '0';
            $item->uutien = '';

            if ($svConfig) {
                foreach ($svConfig as $s) {
                    if (isset($s[1]) && $s[1] == $item->masv) {
                        $item->trangthai = $s[1];
                        break;
                    }
                }
            }

            $uutien = DB::select('SELECT DISTINCT(masv), description FROM table_hocphi_miengiam');

            foreach ($uutien as $u) {
                if ($u->masv == $item->masv) {
                    $item->uutien = $u->description;
                    break;
                }
            }

            if ($dsChitiet) {
                foreach ($dsChitiet as $s) {
                    if ($s->masv == $item->masv) {
                        $item->dienthoai = $s->dienthoai ?? '';
                        $item->dienthoaigiadinh = $s->dienthoaigiadinh ?? '';
                        $item->noisinh = $s->noisinh ?? '';
                        break;
                    }
                }
            }
        }

        return $item;
    }

    public function getAvailableAcademicYears()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'hienhanh')->where('trangthai', 0)->get()->toArray();
    }

    public function getActiveAcademicYear()
    {
        return Namhoc::query()->select('id', 'hocky', 'nambatdau', 'namketthuc')->where('hienhanh', 1)->first();
    }

    public function getScheduleData($masv, $namhoc, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.id', 'table_lophocphan.id_hocphan', 'table_lophocphan.tenlop', 'table_lophocphan.lhp_id', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong', 'table_lophocphan.hocky', 'table_svlophocphan.trangthai', 'table_svlophocphan.masv', 'table_lophocphan.id_gv')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    public function getWeeklyScheduleData($masv, $namhoc, $hocky, $doanValues, $type = 'normal')
    {
        $query = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id');

        if ('doan' == $type) {
            $query->whereIn('table_lophocphan.id_hocphan', $doanValues);
        } else {
            $query->whereNotIn('table_lophocphan.id_hocphan', $doanValues);
        }

        return $query->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->where('table_lophocphan.hocky', $hocky)
            ->select('table_lophocphan.id', 'table_lophocphan.tenlop', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_lophocphan.tuan', 'table_lophocphan.thu', 'table_lophocphan.tiet', 'table_lophocphan.phong')
            ->orderByRaw("FIELD(table_lophocphan.thu, 'Hai', 'Ba', 'Tư', 'Năm', 'Sáu', 'Bảy', '_') ASC")
            ->get();
    }

    public function getBaoNghi($namhocId, $hocky, $startDate, $endDate)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet,  b.ngaybaonghi, a.hocky FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND b.huy = 0 AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ? ORDER BY b.ngaybaonghi DESC', [$namhocId, $hocky, $startDate, $endDate]);
    }

    public function getBaoBu($namhocId, $hocky, $startDate, $endDate)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), a.id_hocphan,  b.id AS bid, a.id, c.chucdanh, c.hodem, c.ten, a.phong AS tenphong, a.tiet,  b.ngaybaobu, a.hocky, b.tiet,  DATE(b.ngaybaobu) AS ngay, c.id AS id_gv FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ? ORDER BY ngaybaobu DESC', [$namhocId, $hocky, $startDate, $endDate]);
    }

    public function getBaoNghiWeekly($namhocId, $hocky, $startDate, $endDate)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), a.id, c.chucdanh, c.hodem, c.ten,a.phong AS tenphong, a.tiet,  b.ngaybaonghi FROM table_lophocphan AS a, table_baonghi AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND b.huy = 0 AND a.namhoc = ? AND a.hocky = ? AND DATE(b.ngaybaonghi) >= ? AND DATE(b.ngaybaonghi) < ?  ORDER BY b.ngaybaonghi DESC', [$namhocId, $hocky, $startDate, $endDate]);
    }

    public function getBaoBuWeekly($namhocId, $hocky, $startDate, $endDate)
    {
        return DB::select('SELECT DISTINCT(a.tenlop), b.id AS bid, a.id, c.chucdanh, c.hodem,a.phong AS tenphong, a.tiet AS atiet, c.ten, b.ngaybaobu, DATE(b.ngaybaobu) AS ngay, b.tiet, a.tuan, a.thu FROM table_lophocphan AS a, table_daybu AS b, table_giangvien AS c WHERE a.id = b.id_lhp AND a.id_gv = c.id AND a.namhoc = ? AND a.hocky = ? AND b.huy = 0 AND DATE(b.ngaybaobu) >= ? AND DATE(b.ngaybaobu) < ?  ORDER BY ngaybaobu DESC', [$namhocId, $hocky, $startDate, $endDate]);
    }
}
