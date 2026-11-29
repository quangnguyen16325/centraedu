<?php

namespace App\Handler\PhuHuynh;

use App\Entity\Hocvu;
use App\Entity\Sinhvien;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Service\Admin\AcademicYearService;
use App\DTO\PhuHuynh\ParentAuthDTO;

use App\Helpers\CacheHelper;
class LoginHandler
{
    private AcademicYearService $academicYearService;

    public function __construct(AcademicYearService $academicYearService)
    {
        $this->academicYearService = $academicYearService;
    }

    /**
     * Xác thực phụ huynh qua mã SV + CMND
     */
    public function xacThucPhuHuynh(ParentAuthDTO $dto): array
    {
        return DB::select(
            'SELECT a.*, b.* FROM table_sinhvien AS a, table_sinhvien_chitiet as b WHERE a.masv = b.masv AND a.masv = ? AND b.cmnd = ?',
            [$dto->masv, $dto->cmnd]
        );
    }

    /**
     * Lấy thông tin cơ bản của sinh viên
     */
    public function getSinhVien(string $masv)
    {
        return Sinhvien::query()
            ->select('id', 'hodem', 'email', 'ten', 'masv', 'nganh_id')
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Lấy danh sách loại học phần (doan = 1, gdtc = 2)
     */
    public function getHocPhanLoai(int $type): array
    {
        $res = DB::table('table_hocphan_loai')->select('values')->where('type', $type)->first();

        return $res ? explode(',', $res->values) : [];
    }

    /**
     * Lấy điểm sinh viên (không tính GDTC)
     */
    public function getDiem(string $masv, array $gdtcIds)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNull('table_lophocphan.lhp_id')
            ->whereNotIn('table_lophocphan.id_hocphan', $gdtcIds)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();
    }

    /**
     * Lấy điểm đồ án
     */
    public function getDiemDoan(string $masv, array $doanIds)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.hocky', '<>', 0)
            ->where('table_lophocphan.namhoc', '<>', 0)
            ->whereNotNull('table_lophocphan.lhp_id')
            ->whereIn('table_lophocphan.id_hocphan', $doanIds)
            ->orderBy('table_lophocphan.namhoc')
            ->orderBy('table_lophocphan.hocky')
            ->select(
                'table_lophocphan.namhoc',
                'table_lophocphan.hocky',
                'table_svlophocphan.isdanhgia',
                'table_lophocphan.trangthai AS ltrangthai',
                'table_svlophocphan.masv',
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diem_phu',
                'table_svlophocphan.trangthai',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_lophocphan.khaothi_sokhop'
            )
            ->get();
    }

    /**
     * Lấy điểm khác (hk=0, nh=0)
     */
    public function getDiemKhac(string $masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.ID')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.hocky', 0)
            ->where('table_svlophocphan.namhoc', 0)
            ->orderBy('table_svlophocphan.namhoc')
            ->orderBy('table_svlophocphan.hocky')
            ->select(
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_svlophocphan.diem_phu',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky',
                'table_svlophocphan.masv'
            )
            ->get();
    }

    /**
     * Lấy học vụ sinh viên
     */
    public function getHocVu(string $masv)
    {
        return Hocvu::query()
            ->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)
            ->orderBy('namhoc')
            ->orderBy('hocky')
            ->get()
            ->toArray();
    }

    /**
     * Đếm số lớp HP trạng thái X theo SV trong học kỳ
     */
    public function countSvLhpByTrangthai(string $masv, $namhocId, $hocky, int $trangthai): int
    {
        return DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('trangthai', $trangthai)
            ->count();
    }

    /**
     * Đếm số lớp HP trạng thái 0 (chưa xác nhận), trừ đồ án và lopsh
     */
    public function countSvLhpChuaXacNhan(string $masv, $namhocId, $hocky, array $doanIds, array $lopshIds): int
    {
        return DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('trangthai', 0)
            ->whereNotIn('hocphan_id', $doanIds)
            ->whereNotIn('hocphan_id', $lopshIds)
            ->count();
    }

    /**
     * Lấy tổng TC/số HP đã đăng ký trong học kỳ hiện tại
     */
    public function getKhoiLuongHocKy(string $masv, $namhocId, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhocId)
            ->where('table_svlophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    /**
     * Lấy tổng TC/số HP tất cả (không lọc kỳ) - cho danop
     */
    public function getKhoiLuongTatCa(string $masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))
            ->first();
    }

    /**
     * Lấy thời khóa biểu đăng ký của sinh viên trong kỳ
     */
    public function getTkbDangKy(string $masv, $namhocId, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_lophocphan.id_gv', '=', 'table_giangvien.id')
            ->join('table_svlophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->where('table_lophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.id AS svid',
                'table_lophocphan.tenlop',
                'table_hocphan.sotc',
                'table_giangvien.hodem',
                'table_giangvien.ten',
                'table_giangvien.chucdanh',
                'tuan',
                'phong',
                'thu',
                'tiet'
            )
            ->orderBy('table_svlophocphan.lanhoc')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    /**
     * Lấy năm học hiện hành (object từ config JSON)
     */
    public function getNhHienHanh()
    {
        if (!CacheHelper::exists('config/nh_hienhanh.json')) {
            return null;
        }

        return CacheHelper::get('config/nh_hienhanh.json');
    }

    /**
     * Lấy danh sách năm học từ config
     */
    public function getNamhocList()
    {
        return $this->academicYearService->getAllAcademicYears();
    }
}
