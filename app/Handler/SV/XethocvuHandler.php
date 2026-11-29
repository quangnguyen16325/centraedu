<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\Sinhvien;
use App\Entity\Lopsinhhoat;
use App\Entity\Namhoc;
use App\Entity\Hocvu;

class XethocvuHandler
{
    /**
     * Calculate semester GPA for students in a class
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function calculateSemesterGPA($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select(
                'table_sinhvien.masv',
                DB::raw('Sum(IF(lanhoc=1,sotc,0)) as dkmoi'),
                DB::raw('ROUND(sum(diemt4*sotc)/sum(sotc),2) as diem4'),
                DB::raw('ROUND(sum(diemt10*sotc)/sum(sotc),2) as diem10'),
                DB::raw('Sum(sotc)-((Sum(sotc))-(Sum(IF(diemt10<4 OR diemt10 IS NULL,0,sotc)))) as tctlhk'),
                DB::raw('sum(sotc) as sotc')
            )->get();
    }

    /**
     * Update semester GPA record
     *
     * @param array $data
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return int
     */
    public function updateSemesterGPA($data, $masv, $namhoc, $hocky)
    {
        return DB::update(
            'update table_hocvu set soTCDK = ?, soTCMoi = ?, diemTB4 = ?, diemTB10 = ?, diemHB = ?, soTCTLhocki = ?, xeploai = ? where masv = ? and namhoc = ? and hocky = ?',
            $data + [$masv, $namhoc, $hocky]
        );
    }

    /**
     * Get semester academic records for a class
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function getSemesterRecords($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'diemTB4', 'diemTB10', 'soTCDK', 'soTCMoi', 'soTCTLhocki', 'xeploai', 'namhoc', 'hocky')->get();
    }

    /**
     * Get semester statistics for a class
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return object|null
     */
    public function getSemesterStatistics($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select(
                DB::raw('SUM(IF(diemTB4<1,1,0)) as D'),
                DB::raw('SUM(IF(diemTB4<0.8,1,0)) as S'),
                DB::raw('SUM(IF(xeploai="Yếu",1,0)) as Y'),
                DB::raw('SUM(IF(xeploai="Trung bình",1,0)) as TB'),
                DB::raw('SUM(IF(xeploai="Khá",1,0)) as K'),
                DB::raw('SUM(IF(xeploai="Giỏi",1,0)) as G'),
                DB::raw('SUM(IF(xeploai="Xuất sắc",1,0)) as XS'),
                DB::raw('ROUND(SUM(IF(xeploai="Yếu",1,0))/COUNT(table_sinhvien.masv)*100,2) as YP'),
                DB::raw('ROUND(SUM(IF(xeploai="Trung bình",1,0))/COUNT(table_sinhvien.masv)*100,2) as TBP'),
                DB::raw('ROUND(SUM(IF(xeploai="Khá",1,0))/COUNT(table_sinhvien.masv)*100,2) as KP'),
                DB::raw('ROUND(SUM(IF(xeploai="Giỏi",1,0))/COUNT(table_sinhvien.masv)*100,2) as GP'),
                DB::raw('ROUND(SUM(IF(xeploai="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP')
            )->first();
    }

    /**
     * Get students with low GPA (warning list)
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function getLowGPAStudents($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->where('table_hocvu.diemTB4', '<=', 1)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')->get();
    }

    /**
     * Get cumulative GPA records
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function getCumulativeRecords($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'diemTL4', 'diemTL10', 'soTCTL', 'namhoc', 'hocky', 'xeploaiTL')->orderBy('table_sinhvien.ten')->get();
    }

    /**
     * Get cumulative statistics
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return object|null
     */
    public function getCumulativeStatistics($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->select(
                DB::raw('SUM(IF(diemTL4<1,1,0)) as D'),
                DB::raw('SUM(IF(diemTL4<0.8,1,0)) as S'),
                DB::raw('SUM(IF(xeploaiTL="Yếu",1,0)) as Y'),
                DB::raw('SUM(IF(xeploaiTL="Trung bình",1,0)) as TB'),
                DB::raw('SUM(IF(xeploaiTL="Khá",1,0)) as K'),
                DB::raw('SUM(IF(xeploaiTL="Giỏi",1,0)) as G'),
                DB::raw('SUM(IF(xeploaiTL="Xuất sắc",1,0)) as XS'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Yếu",1,0))/COUNT(table_sinhvien.masv)*100,2) as YP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Trung bình",1,0))/COUNT(table_sinhvien.masv)*100,2) as TBP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Khá",1,0))/COUNT(table_sinhvien.masv)*100,2) as KP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Giỏi",1,0))/COUNT(table_sinhvien.masv)*100,2) as GP'),
                DB::raw('ROUND(SUM(IF(xeploaiTL="Xuất sắc",1,0))/COUNT(table_sinhvien.masv)*100,2) as XSP')
            )->first();
    }

    /**
     * Calculate cumulative GPA
     *
     * @param int $lopshId
     * @param int $namhocXet
     * @param int $hockyXet
     * @return \Illuminate\Support\Collection
     */
    public function calculateCumulativeGPA($lopshId, $namhocXet, $hockyXet)
    {
        return DB::table('table_sinhvien')
            ->join('table_svlophocphan', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_svlophocphan.namhoc', '<=', $namhocXet)
            ->whereRaw('(table_svlophocphan.namhoc != ? OR table_svlophocphan.hocky != ?)', [$namhocXet, $hockyXet])
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->whereIn('table_svlophocphan.diemt4', ['1', '2', '3', '4'])
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select(
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                DB::raw('ROUND(sum(diemt4*sotc)/sum(sotc),2) as diemTL4'),
                DB::raw('ROUND(sum(diemt10*sotc)/sum(sotc),2) as diemTL10'),
                DB::raw('Sum(sotc)-((Sum(sotc))-(Sum(IF(diemt10<4 OR diemt10 IS NULL,0,sotc)))) as soTCTL')
            )->get();
    }

    /**
     * Update cumulative GPA record
     *
     * @param array $data
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return int
     */
    public function updateCumulativeGPA($data, $masv, $namhoc, $hocky)
    {
        return DB::update(
            'update table_hocvu set diemTL4 = ?, diemTL10 = ?, soTCTL = ?, xeploaiTL = ? where masv = ? and namhoc = ? and hocky = ?',
            $data + [$masv, $namhoc, $hocky]
        );
    }

    /**
     * Get students with poor cumulative GPA
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function getPoorCumulativeGPAStudents($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_hocvu.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_hocvu.hocky', $hocky)
            ->where('table_hocvu.namhoc', $namhoc)
            ->where('table_hocvu.xeploaiTL', 'Yếu')
            ->select('table_sinhvien.masv', 'hodem', 'ten', 'ngaysinh', 'email')->get();
    }

    /**
     * Get students enrolled in semester
     *
     * @param int $lopshId
     * @param int $namhoc
     * @param int $hocky
     * @return \Illuminate\Support\Collection
     */
    public function getEnrolledStudents($lopshId, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_sinhvien.masv', '=', 'table_svlophocphan.masv')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_sinhvien.trangthai', 0)
            ->where('table_svlophocphan.ishocvu', '!=', 1)
            ->groupBy('table_sinhvien.masv')
            ->orderBy('table_sinhvien.masv')
            ->select('table_svlophocphan.masv')->get();
    }

    /**
     * Check if student has academic record
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return object|null
     */
    public function checkStudentRecord($masv, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('masv', $masv)
            ->select('masv')->first();
    }

    /**
     * Create academic record for student
     *
     * @param string $masv
     * @param int $namhoc
     * @param int $hocky
     * @return bool
     */
    public function createStudentRecord($masv, $namhoc, $hocky)
    {
        return DB::table('table_hocvu')->insert([
            'masv' => $masv,
            'namhoc' => $namhoc,
            'hocky' => $hocky,
        ]);
    }

    /**
     * Get next semester info
     *
     * @param int $namhoc
     * @return object|null
     */
    public function getNextSemester($namhoc)
    {
        return DB::table('table_namhoc_hocky')
            ->whereRaw('id = (select min(id) from table_namhoc_hocky where id > ?)', [$namhoc])
            ->select('id')->first();
    }

    public function getStudentByEmail($email)
    {
        return Sinhvien::query()->select('id', 'lopsh_id', 'hodem', 'ten', 'masv')->where('email', $email)->first();
    }

    public function getStudentAcademicRecord($masv)
    {
        return Hocvu::query()->select('masv', 'namhoc', 'hocky', 'sotcDK', 'soTCMoi', 'diemTB4', 'diemTB10', 'diemHB', 'soTCTLhocki', 'diemTL4', 'diemTL10', 'soTCTL', 'xeploai')
            ->where('masv', $masv)
            ->orderBy('namhoc')
            ->orderBy('hocky')
            ->get()->toArray();
    }

    public function getClassInfo($lopshId)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'khoaK', 'namhoc')->where('id', $lopshId)->first();
    }

    public function getStudentsInClass($lopshId)
    {
        return Sinhvien::query()->select('table_sinhvien.id', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_sinhvien.ngaysinh')
            ->where('lopsh_id', $lopshId)
            ->orderBy('masv')
            ->get()->toArray();
    }

    public function getCurrentSemester()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 0)->first();
    }

    public function getAllSemesters()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('hienhanh') // Preserving original ordering logic
            ->get()->toArray();
    }
}
