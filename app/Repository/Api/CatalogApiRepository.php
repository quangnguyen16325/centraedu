<?php

namespace App\Repository\Api;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CatalogApiRepository
{
    /**
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    public function getPublicCourses(Request $request): LengthAwarePaginator
    {
        $query = DB::table('table_center_khoa_hoc AS kh')
            ->whereNull('kh.deleted_at')
            ->where('kh.trang_thai', 'active');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('kh.ten', 'LIKE', "%{$search}%")
                    ->orWhere('kh.mo_ta_ngan', 'LIKE', "%{$search}%");
            });
        }

        if ($level = $request->input('level')) {
            $query->where('kh.level', $level);
        }

        if ($request->input('free')) {
            $query->where(function ($q) {
                $q->where('kh.hoc_phi', 0)->orWhereNull('kh.hoc_phi');
            });
        }

        return $query
            ->select(
                'kh.id', 'kh.ten', 'kh.mo_ta_ngan', 'kh.thumbnail',
                'kh.level', 'kh.hoc_phi', 'kh.so_bai_hoc', 'kh.thoi_luong_gio',
                'kh.instructor_name', 'kh.instructor_avatar',
                'kh.enrolled_count', 'kh.rating',
                DB::raw("COALESCE(NULLIF(kh.thumbnail, ''), (SELECT p1.thumbnail FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.thumbnail IS NOT NULL AND p1.thumbnail != '' LIMIT 1), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = kh.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS resolved_thumbnail"),
                DB::raw('(SELECT COUNT(*) FROM table_center_reviews WHERE khoa_hoc_id=kh.id AND is_approved=1) AS review_count')
            )
            ->orderBy('kh.id', 'desc')
            ->paginate(
                (int)$request->input('per_page', 12),
                ['*'],
                'page',
                (int)$request->input('page', 1)
            );
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getPublicCourseDetail(int $id): ?object
    {
        return DB::table('table_center_khoa_hoc AS kh')
            ->where('kh.id', $id)
            ->whereNull('kh.deleted_at')
            ->select(
                'kh.*',
                DB::raw("COALESCE(NULLIF(kh.thumbnail, ''), (SELECT p1.thumbnail FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.thumbnail IS NOT NULL AND p1.thumbnail != '' LIMIT 1), (SELECT p2.thumbnail FROM table_center_program p2 JOIN table_center_khoa_hoc_program kp2 ON p2.id = kp2.program_id WHERE kp2.khoa_hoc_id = kh.id AND p2.thumbnail IS NOT NULL AND p2.thumbnail != '' LIMIT 1)) AS resolved_thumbnail"),
                DB::raw("COALESCE(NULLIF(kh.video_intro_url, ''), NULLIF(kh.video_intro, ''), (SELECT p1.video_intro_url FROM table_center_program p1 WHERE p1.id = CAST(kh.program_id AS UNSIGNED) AND p1.video_intro_url IS NOT NULL AND p1.video_intro_url != '' LIMIT 1), (SELECT p3.video_intro_url FROM table_center_program p3 JOIN table_center_khoa_hoc_program kp3 ON p3.id = kp3.program_id WHERE kp3.khoa_hoc_id = kh.id AND p3.video_intro_url IS NOT NULL AND p3.video_intro_url != '' LIMIT 1)) AS resolved_video_intro")
            )
            ->first();
    }

    /**
     * @param int $courseId
     *
     * @return Collection
     */
    public function getProgramsByCourseId(int $courseId): Collection
    {
        return DB::table('table_center_khoa_hoc_program AS kp')
            ->join('table_center_program AS p', 'kp.program_id', '=', 'p.id')
            ->where('kp.khoa_hoc_id', $courseId)
            ->select('p.id', 'p.ten', 'p.thumbnail', 'p.video_intro_url')
            ->orderBy('kp.thu_tu')
            ->get();
    }

    /**
     * @param int $courseId
     *
     * @return Collection
     */
    public function getApprovedReviewsByCourseId(int $courseId): Collection
    {
        return DB::table('table_center_reviews AS r')
            ->leftJoin('table_sinhvien AS sv', 'r.masv', '=', 'sv.masv')
            ->leftJoin('table_center_leads AS l', 'r.lead_id', '=', 'l.id')
            ->where('r.khoa_hoc_id', $courseId)
            ->where('r.is_approved', 1)
            ->select('r.*', DB::raw("COALESCE(TRIM(CONCAT(IFNULL(sv.hodem,''),' ',IFNULL(sv.ten,''))), l.ho_ten) AS reviewer_name"))
            ->orderBy('r.created_at', 'desc')
            ->limit(20)
            ->get();
    }
}
