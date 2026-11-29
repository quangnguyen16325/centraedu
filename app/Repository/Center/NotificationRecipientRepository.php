<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class NotificationRecipientRepository
{
    /**
     * Get one student's name and email.
     *
     * @param string $masv
     *
     * @return stdClass|null
     */
    public function getStudentContact(string $masv): ?stdClass
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->select('masv', 'hodem', 'ten', 'email')
            ->first();
    }

    /**
     * Get active students of a class with their names and emails.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getClassStudentContacts(int $classId): Collection
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS sv', 'enrollment.masv', '=', 'sv.masv')
            ->where('enrollment.center_lhp_id', $classId)
            ->where('enrollment.trang_thai', 0)
            ->select('sv.masv', 'sv.hodem', 'sv.ten', 'sv.email')
            ->distinct()
            ->get();
    }

    /**
     * Get one teacher's name and email.
     *
     * @param int $teacherId
     *
     * @return stdClass|null
     */
    public function getTeacherContact(int $teacherId): ?stdClass
    {
        return DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->select('id', 'hodem', 'ten', 'email')
            ->first();
    }

    /**
     * Find a teacher by email address.
     *
     * @param string $email
     *
     * @return stdClass|null
     */
    public function findTeacherByEmail(string $email): ?stdClass
    {
        return DB::table('table_giangvien')
            ->where('email', $email)
            ->select('id', 'hodem', 'ten', 'email')
            ->first();
    }

    /**
     * Get a class name, code and teacher ids.
     *
     * @param int $classId
     *
     * @return stdClass|null
     */
    public function getClassInfo(int $classId): ?stdClass
    {
        return DB::table('table_center_lophocphan')
            ->where('id', $classId)
            ->select('id', 'ten_lop', 'ma_lop', 'id_gv', 'id_gv2')
            ->first();
    }

    /**
     * Get an end-of-course exam with its class id.
     *
     * @param int $examId
     *
     * @return stdClass|null
     */
    public function getExamInfo(int $examId): ?stdClass
    {
        return DB::table('table_center_exam')
            ->where('id', $examId)
            ->select('id', 'center_lhp_id', 'title', 'status')
            ->first();
    }
}
