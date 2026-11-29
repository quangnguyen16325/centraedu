<?php

namespace App\Repository\Center;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterCertificateRepository
{
    /**
     * Get certificates for one student.
     *
     * @param string $masv
     *
     * @return Collection
     */
    public function getStudentCertificates(string $masv): Collection
    {
        return DB::table('table_center_certificate AS c')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->where('c.masv', $masv)
            ->select(
                'c.id',
                'c.masv',
                'c.program_id',
                'c.center_lhp_id',
                'c.certificate_no',
                'c.title',
                'c.issue_date',
                'c.issued_by',
                'c.loai',
                'c.ghi_chu',
                'c.cert_template_id',
                'c.created_at',
                'c.updated_at',
                'p.ten AS ten_chuong_trinh',
                'p.cert_template_id AS program_cert_template_id'
            )
            ->orderBy('c.issue_date', 'desc')
            ->orderBy('c.id', 'desc')
            ->get();
    }

    /**
     * Count certificates for one student.
     *
     * @param string $masv
     *
     * @return int
     */
    public function countStudentCertificates(string $masv): int
    {
        return DB::table('table_center_certificate')
            ->where('masv', $masv)
            ->count();
    }

    /**
     * Get one student certificate for print/download.
     *
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentCertificateForPrint(int $id, string $masv): ?object
    {
        return DB::table('table_center_certificate AS c')
            ->join('table_sinhvien AS sv', 'c.masv', '=', 'sv.masv')
            ->leftJoin('table_center_program AS p', 'c.program_id', '=', 'p.id')
            ->where('c.id', $id)
            ->where('c.masv', $masv)
            ->select(
                'c.id',
                'c.masv',
                'c.program_id',
                'c.center_lhp_id',
                'c.certificate_no',
                'c.title',
                'c.issue_date',
                'c.issued_by',
                'c.loai',
                'c.ghi_chu',
                'c.cert_template_id',
                'c.created_at',
                'c.updated_at',
                DB::raw("CONCAT(sv.hodem,' ',sv.ten) AS hoten"),
                'p.ten AS ten_chuong_trinh'
            )
            ->first();
    }

    /**
     * Insert a certificate and return its ID.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertCertificate(array $data): int
    {
        return DB::table('table_center_certificate')->insertGetId($data);
    }

    /**
     * Find one certificate by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findCertificateById(int $id): ?object
    {
        return DB::table('table_center_certificate')
            ->where('id', $id)
            ->first();
    }

    /**
     * Find class metadata used for eligibility checks.
     *
     * @param int $classId
     *
     * @return object|null
     */
    public function findClassForEligibility(int $classId): ?object
    {
        return DB::table('table_center_lophocphan AS lhp')
            ->leftJoin('table_center_khoa_hoc AS kh', 'lhp.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS p', 'lhp.program_id', '=', 'p.id')
            ->where('lhp.id', $classId)
            ->whereNull('lhp.deleted_at')
            ->select(
                'lhp.id',
                'lhp.ten_lop',
                'lhp.program_id',
                'lhp.khoa_hoc_id',
                'lhp.cau_hinh_truc_tuyen',
                'kh.ten AS ten_khoa_hoc',
                'p.ten AS ten_chuong_trinh'
            )
            ->first();
    }

    /**
     * Check whether a student is enrolled in a class.
     *
     * @param string $masv
     * @param int $classId
     *
     * @return bool
     */
    public function hasActiveEnrollment(string $masv, int $classId): bool
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('masv', $masv)
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->exists();
    }

    /**
     * Find the latest certificate for a class or its standalone program certificate.
     *
     * @param string $masv
     * @param int $classId
     * @param object $class
     *
     * @return object|null
     */
    public function findExistingCertificate(string $masv, int $classId, object $class): ?object
    {
        return DB::table('table_center_certificate')
            ->where('masv', $masv)
            ->where(function ($query) use ($classId, $class) {
                $query->where('center_lhp_id', $classId);

                if (!empty($class->program_id)) {
                    $query->orWhere(function ($subQuery) use ($class) {
                        $subQuery->where('program_id', $class->program_id)
                            ->whereNull('center_lhp_id');
                    });
                }
            })
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Get Zoom-like session dates for one class.
     *
     * @param int $classId
     *
     * @return Collection
     */
    public function getZoomSessionDates(int $classId): Collection
    {
        return DB::table('table_center_online_session AS s')
            ->leftJoin('table_center_classroom_config AS cfg', 's.center_lhp_id', '=', 'cfg.center_lhp_id')
            ->where('s.center_lhp_id', $classId)
            ->where(function ($query) {
                $query->where('s.meeting_platform', 'zoom')
                    ->orWhere('cfg.room_type', 'zoom')
                    ->orWhereNotNull('s.zoom_meeting_id');
            })
            ->where(function ($query) {
                $query->whereNull('s.trang_thai')
                    ->orWhereNotIn('s.trang_thai', ['huy', 'cancelled', 'da_huy']);
            })
            ->select('s.id', 's.ngay_hoc')
            ->get();
    }

    /**
     * Count distinct attendance dates for one student in one class.
     *
     * @param int $classId
     * @param string $masv
     * @param array $dates
     *
     * @return int
     */
    public function countAttendanceDates(int $classId, string $masv, array $dates): int
    {
        if (empty($dates)) {
            return 0;
        }

        return DB::table('table_center_diemdanh')
            ->where('center_lhp_id', $classId)
            ->where('masv', $masv)
            ->whereIn('ngay', $dates)
            ->whereIn('trang_thai', ['present', 'late'])
            ->distinct()
            ->count('ngay');
    }

    /**
     * Check whether a certificate number already exists.
     *
     * @param string $certificateNo
     *
     * @return bool
     */
    public function certificateNumberExists(string $certificateNo): bool
    {
        return DB::table('table_center_certificate')
            ->where('certificate_no', $certificateNo)
            ->exists();
    }
}
