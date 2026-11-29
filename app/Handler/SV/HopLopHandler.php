<?php

namespace App\Handler\SV;

use App\Entity\NamhocHocky;
use App\Entity\Sinhvien;
use App\Entity\LopSH;
use App\Entity\HopLop;
use App\Entity\NoiDungDuKien;
use App\Service\SinhvienService;
use Illuminate\Support\Facades\DB;

class HopLopHandler
{
    private SinhvienService $sinhvienService;

    public function __construct(SinhvienService $sinhvienService)
    {
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Get current semester
     *
     * @return NamhocHocky|null
     */
    public function getCurrentSemester()
    {
        return NamhocHocky::query()->where('hienhanh', 1)->first();
    }

    /**
     * Get user's current semester preference
     *
     * @param string $email
     * @return array
     */
    public function getUserSemesterPreference($email)
    {
        return DB::select('SELECT a.namhoc, a.hocky, b.batdau, b.ketthuc, b.nambatdau, b.namketthuc FROM table_namhoc_hocky_hienhanh AS a, table_namhoc_hocky AS b WHERE a.namhoc = b.id AND a.hocky = b.hocky AND a.email = ? ', [$email]);
    }

    /**
     * Get student's class ID
     *
     * @param string $masv
     * @return int|null
     */
    public function getStudentClassId($masv)
    {
        $result = Sinhvien::query()->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_lopsh.id')
            ->first();

        return $result ? $result->id : null;
    }

    /**
     * Get class meeting by month
     *
     * @param int $lopshId
     * @param string $month
     * @return object|null
     */
    public function getClassMeetingByMonth($lopshId, $month)
    {
        return HopLop::query()->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('lopsh', $lopshId)
            ->where('thang', $month)
            ->select([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.nguoilapbienban',
                'table_lopsh_hoplop.created_at',
            ])
            ->first();
    }

    /**
     * Get student's class with details
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentClassWithDetails($masv)
    {
        return Sinhvien::query()->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_lopsh.*')
            ->first();
    }

    /**
     * Check if meeting exists
     *
     * @param int $namhoc
     * @param int $hocky
     * @param string $thang
     * @param int $lopshId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function checkMeetingExists($namhoc, $hocky, $thang, $lopshId)
    {
        return HopLop::query()->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->where('thang', $thang)
            ->where('lopsh', $lopshId)
            ->get(['id']);
    }

    /**
     * Insert new meeting
     *
     * @param array $data
     * @return bool
     */
    public function insertMeeting($data)
    {
        return HopLop::query()->insert($data);
    }

    /**
     * Get last insert ID
     *
     * @return string
     */
    public function getLastInsertId()
    {
        return DB::getPdo()->lastInsertId();
    }

    /**
     * Get proposed content for month
     *
     * @param int $namhoc
     * @param int $hocky
     * @param string $thang
     * @return NoiDungDuKien|null
     */
    public function getProposedContent($namhoc, $hocky, $thang)
    {
        return NoiDungDuKien::query()->where(['namhoc' => $namhoc, 'hocky' => $hocky, 'thang' => $thang])
            ->first();
    }

    /**
     * Get meeting by ID
     *
     * @param int $id
     * @return object|null
     */
    public function getMeetingById($id)
    {
        return HopLop::query()->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh_hoplop.id', '=', $id)
            ->select([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_gvcn',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.created_at',
                'table_lopsh.id AS lid',
            ])
            ->first();
    }

    /**
     * Get meeting by ID with semester info
     *
     * @param int $id
     * @return object|null
     */
    public function getMeetingByIdWithSemester($id)
    {
        return HopLop::query()->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh_hoplop.id', '=', $id)
            ->select([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_gvcn',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh_hoplop.namhoc',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.created_at',
                'table_lopsh.id AS lid',
            ])
            ->first();
    }

    /**
     * Get class officers.
     *
     * @param int $classId
     *
     * @return LopSH|null
     */
    public function getClassOfficers($classId)
    {
        return LopSH::query()->with('roles.sinhvien')->find($classId);
    }

    /**
     * Get class officers with faculty info
     *
     * @param int $classId
     * @return LopSH|null
     */
    public function getClassOfficersWithFaculty($classId)
    {
        return LopSH::query()->with('roles.sinhvien')->where('id', $classId)->select('id', 'tenlop', 'khoa_id', 'gv_id')->first();
    }

    /**
     * Get student by ID
     *
     * @param int $studentId
     * @param string $position
     * @return array
     */
    public function getStudentById($studentId, $position)
    {
        return Sinhvien::query()->where('id', $studentId)
            ->selectRaw('? AS chucvu, masv, hodem, ten', [$position])
            ->get()
            ->toArray();
    }

    /**
     * Update meeting
     *
     * @param int $id
     * @param array $data
     * @return int
     */
    public function updateMeeting($id, $data)
    {
        return HopLop::query()->where('id', $id)->update($data);
    }

    /**
     * Get meeting for confirmation
     *
     * @param int $id
     * @return HopLop|null
     */
    public function getMeetingForConfirmation($id)
    {
        return HopLop::query()->where('id', $id)->first();
    }

    /**
     * Update meeting confirmation
     *
     * @param int $id
     * @param string $role
     * @param int $value
     * @return int
     */
    public function updateMeetingConfirmation($id, $role, $value)
    {
        return HopLop::query()->where('id', $id)->update(['xacnhan_' . $role => $value]);
    }

    /**
     * Get class students for attendance
     *
     * @param int $meetingId
     * @return array
     */
    public function getClassStudentsForAttendance($meetingId)
    {
        return DB::select('SELECT b.*, a.lopsh FROM table_lopsh_hoplop AS a JOIN table_sinhvien AS b ON a.lopsh = b.lopsh_id WHERE a.id = ? AND b.masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)', [$meetingId]);
    }

    /**
     * Get student by email
     *
     * @param string $email
     * @return \App\Entity\Sinhvien|null
     */
    public function getStudentByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }
}
