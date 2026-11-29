<?php

namespace App\Repository\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\CenterDonNghiConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterProgramConstants;
use App\Constants\SessionEvaluationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminCenterRepository
{
    /**
     * Get dashboard count statistics.
     *
     * @return array
     */
    public function getDashboardCounts(): array
    {
        return [
            'programs' => DB::table(CenterProgramConstants::TABLE)->whereNull('deleted_at')->count(),
            'courses' => DB::table('table_center_khoa_hoc')->count(),
            'classes' => DB::table('table_center_lophocphan')->whereNull('deleted_at')->count(),
            'subjects' => DB::table('table_center_monhoc')->count(),
            'students' => DB::table('table_center_sv_lophocphan')->distinct('masv')->count('masv'),
            'teachers' => DB::table('table_giangvien')->count(),
            'lectures' => DB::table('table_center_baigiang')->count(),
            'questions' => DB::table('table_center_question_bank')->count(),
            'exams' => DB::table('table_center_de_thi')->count(),
            'certificates' => DB::table('table_center_chungchi')->count(),
            'late' => DB::table('table_center_vao_muon')->count(),
            'pending_leave' => DB::table('table_center_don_nghi')->where('trang_thai', CenterDonNghiConstants::STATUS_PENDING)->count(),
        ];
    }

    /**
     * Get dashboard program counts grouped by current status.
     *
     * @return array
     */
    public function getDashboardProgramStatusCounts(): array
    {
        return DB::table(CenterProgramConstants::TABLE)
            ->whereNull('deleted_at')
            ->whereIn('trang_thai', CenterProgramConstants::DASHBOARD_STATUSES)
            ->select(
                'trang_thai',
                DB::raw('COUNT(id) AS total')
            )
            ->groupBy('trang_thai')
            ->pluck('total', 'trang_thai')
            ->map(fn ($count) => (int)$count)
            ->all();
    }

    /**
     * Get recent courses.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentCourses(int $limit = 3): Collection
    {
        return DB::table('table_center_khoa_hoc')
            ->select('id', 'ten', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent late entries.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentLateEntries(int $limit = 3): Collection
    {
        return DB::table('table_center_vao_muon')
            ->select('id', 'doi_tuong', 'email_or_masv', 'muon_phut', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent leave requests.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentLeaveRequests(int $limit = 3): Collection
    {
        return DB::table('table_center_don_nghi')
            ->select('id', 'masv', 'trang_thai', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get recent lectures.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getRecentLectures(int $limit = 3): Collection
    {
        return DB::table('table_center_baigiang')
            ->select('id', 'ten', 'created_at')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * Get report summary counts.
     *
     * @return array
     */
    public function getReportSummaryCounts(): array
    {
        return [
            'bg_video' => DB::table('table_center_baigiang')->where('loai', 'video')->count(),
            'bg_audio' => DB::table('table_center_baigiang')->where('loai', 'audio')->count(),
            'bg_scorm' => DB::table('table_center_baigiang')->where('loai', 'scorm')->count(),
            'bg_xapi' => DB::table('table_center_baigiang')->where('loai', 'xapi')->count(),
            'tailieu' => DB::table('table_center_tailieu')->count(),
            'q_total' => DB::table('table_center_question_bank')->whereNull('parent_id')->count(),
            'q_groups' => DB::table('table_center_question_group')->count(),
            'q_easy' => DB::table('table_center_question_bank')->where('do_kho', 'de')->count(),
            'q_medium' => DB::table('table_center_question_bank')->where('do_kho', 'trung_binh')->count(),
            'q_hard' => DB::table('table_center_question_bank')->where('do_kho', 'kho')->count(),
            'schedules' => DB::table('table_center_lich_day')->count(),
            'certs' => DB::table('table_center_chungchi')->count(),
        ];
    }

    /**
     * Get all reviews.
     *
     * @return Collection
     */
    public function getReviews(): Collection
    {
        return DB::table('table_center_danh_gia')
            ->where('moderation_status', SessionEvaluationConstants::PUBLISHED)
            ->where('nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->select('id', 'diem_so')
            ->get();
    }

    /**
     * Get paginated FAQs with optional filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getFaqsPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = DB::table('table_center_faq as f')
            ->leftJoin('table_center_program as p', 'f.program_id', '=', 'p.id')
            ->select('f.id', 'f.cau_hoi', 'f.tra_loi', 'f.program_id', 'f.thu_tu', 'p.ten as ten_ct');

        if (!empty($filters['keyword'])) {
            $keyword = trim($filters['keyword']);
            $query->where(function ($q) use ($keyword) {
                $q->where('f.cau_hoi', 'like', '%' . $keyword . '%')
                    ->orWhere('f.tra_loi', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($filters['program_id'])) {
            $query->where('f.program_id', $filters['program_id']);
        }

        return $query->orderBy('f.thu_tu')
            ->orderBy('f.id', 'desc')
            ->paginate($perPage);
    }

    /**
     * Get FAQ summary statistics.
     *
     * @return array
     */
    public function getFaqSummaryStats(): array
    {
        $total = DB::table('table_center_faq')->count();
        $byProgram = DB::table('table_center_faq')->whereNotNull('program_id')->count();
        $general = DB::table('table_center_faq')->whereNull('program_id')->count();

        return [
            'total' => $total,
            'by_program' => $byProgram,
            'general' => $general,
        ];
    }

    /**
     * Get active programs.
     *
     * @return Collection
     */
    public function getActivePrograms(): Collection
    {
        return DB::table(CenterProgramConstants::TABLE)
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->select('id', 'ten')
            ->get();
    }

    /**
     * Insert a new FAQ.
     *
     * @param array $data
     *
     * @return void
     */
    public function insertFaq(array $data): void
    {
        DB::table('table_center_faq')->insert($data);
    }

    /**
     * Delete an FAQ by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteFaq(int $id): void
    {
        DB::table('table_center_faq')->where('id', $id)->delete();
    }

    /**
     * Update an FAQ by ID.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updateFaq(int $id, array $data): void
    {
        DB::table('table_center_faq')
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Search students by query.
     *
     * @param string $q
     * @param int $limit
     *
     * @return Collection
     */
    public function searchStudents(string $q, int $limit = 20, ?array $assignedMasvs = null): Collection
    {
        $limit = min(max($limit, 5), 50);

        $query = DB::table('table_sinhvien')
            ->select('masv', 'hodem', 'ten', 'email');

        if (null !== $assignedMasvs) {
            empty($assignedMasvs)
                ? $query->whereRaw('1 = 0')
                : $query->whereIn('masv', $assignedMasvs);
        }

        if ('' !== $q) {
            $like = '%' . $q . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('masv', 'LIKE', $like)
                    ->orWhereRaw("CONCAT(COALESCE(hodem, ''), ' ', COALESCE(ten, '')) LIKE ?", [$like])
                    ->orWhere('email', 'LIKE', $like);
            });
        }

        return $query->orderBy('ten')->limit($limit)->get();
    }

    /**
     * Get online sessions between dates.
     *
     * @param string $startStr
     * @param string $endStr
     *
     * @return Collection
     */
    public function getOnlineSessionsBetween(string $startStr, string $endStr): Collection
    {
        return DB::table('table_center_online_session AS s')
            ->join('table_center_lophocphan AS c', 's.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_monhoc AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->leftJoin('table_center_classroom_config AS cfg', 'c.id', '=', 'cfg.center_lhp_id')
            ->whereBetween('s.ngay_hoc', [$startStr, $endStr])
            ->whereNull('c.deleted_at')
            ->select(
                's.id',
                's.center_lhp_id',
                's.ngay_hoc AS ngay',
                's.gio_bat_dau',
                's.gio_ket_thuc',
                's.meeting_url',
                's.meeting_platform',
                's.trang_thai',
                'c.ten_lop',
                'c.phong',
                'c.id_gv',
                'c.gv_chinh_json',
                'hp.ten_monhoc AS tenhocphan',
                'cfg.room_type AS cfg_room_type'
            )
            ->get();
    }

    /**
     * Get offline sessions between dates.
     *
     * @param string $startStr
     * @param string $endStr
     *
     * @return Collection
     */
    public function getOfflineSessionsBetween(string $startStr, string $endStr): Collection
    {
        return DB::table('table_center_lich_day AS ld')
            ->join('table_center_lophocphan AS c', 'ld.center_lhp_id', '=', 'c.id')
            ->leftJoin('table_center_monhoc AS hp', 'c.id_hocphan', '=', 'hp.id')
            ->whereBetween('ld.ngay', [$startStr, $endStr])
            ->whereNull('c.deleted_at')
            ->where(function ($query) {
                $query->whereNull('ld.link_meeting')
                    ->orWhere('ld.link_meeting', '');
            })
            ->select(
                'ld.id',
                'ld.center_lhp_id',
                'ld.center_lhp_id',
                'ld.ngay',
                'ld.gio_bat_dau',
                'ld.gio_ket_thuc',
                'ld.phong_hoc',
                'ld.trang_thai',
                'c.ten_lop',
                'c.phong',
                'c.id_gv',
                'c.gv_chinh_json',
                'hp.ten_monhoc AS tenhocphan'
            )
            ->get();
    }

    /**
     * Get teachers map by IDs.
     *
     * @param array $gvIds
     *
     * @return array
     */
    public function getTeachersByIds(array $gvIds): array
    {
        if (empty($gvIds)) {
            return [];
        }

        return DB::table('table_giangvien')
            ->whereIn('id', $gvIds)
            ->select('id', 'ma_gv', 'hodem', 'ten')
            ->get()
            ->keyBy('id')
            ->toArray();
    }

    /**
     * Update session content and attendance.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateSessionContent(int $id, array $data): bool
    {
        $mode = (string)($data['mode'] ?? CenterClassSessionConstants::MODE_ONLINE);
        $isOffline = in_array($mode, [CenterClassSessionConstants::MODE_OFFLINE, CenterLearningModeConstants::OFFLINE_MODE], true);

        if ($isOffline || (!DB::table('table_center_online_session')->where('id', $id)->exists() && DB::table('table_center_lich_day')->where('id', $id)->exists())) {
            DB::table('table_center_lich_day')->where('id', $id)->update([
                'noi_dung' => $data['noi_dung_giang'] ?? null,
                'trang_thai' => $data['trang_thai'] ?? 'da_hoc',
                'updated_at' => now(),
            ]);

            return true;
        }

        $currentGhiChu = (string)DB::table('table_center_online_session')->where('id', $id)->value('ghi_chu');
        $tags = [];

        if (str_contains($currentGhiChu, '[is_bu]')) {
            $tags[] = '[is_bu]';
        }

        if (preg_match('/\[gv:[^\]]+\]/', $currentGhiChu, $m)) {
            $tags[] = $m[0];
        }

        $userNote = trim(preg_replace('/\[(is_bu|gv:[^\]]+)\]/', '', (string)($data['ghi_chu'] ?? '')));
        $finalGhiChu = trim($userNote . ' ' . implode(' ', $tags));

        DB::table('table_center_online_session')->where('id', $id)->update([
            'noi_dung_giang' => $data['noi_dung_giang'] ?? null,
            'trang_thai' => $data['trang_thai'] ?? 'da_hoc',
            'diem_danh_status' => null !== ($data['so_sv_co_mat'] ?? null) ? 'da_diem_danh' : 'chua',
            'so_sv_co_mat' => $data['so_sv_co_mat'] ?? null,
            'so_sv_vang' => $data['so_sv_vang'] ?? null,
            'ghi_chu' => !empty($finalGhiChu) ? $finalGhiChu : null,
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Get active subjects formatted for center selectors.
     *
     * @return Collection
     */
    public function getActiveSubjects(): Collection
    {
        return DB::table('table_center_monhoc')
            ->where('is_active', true)
            ->orderBy('ten_monhoc')
            ->select('id', 'ma_monhoc AS mahocphan', 'ten_monhoc AS tenhocphan', 'so_tin_chi AS soTC')
            ->get();
    }

    /**
     * Find a legacy center exam by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findDeThiById(int $id): ?object
    {
        return DB::table('table_center_de_thi')->where('id', $id)->first();
    }

    /**
     * Get preview questions for a legacy center exam.
     *
     * @param array $questionIds
     * @param int $limit
     *
     * @return array
     */
    public function getCauHoiPreviewByIds(array $questionIds, int $limit = 10): array
    {
        if (empty($questionIds)) {
            return [];
        }

        return DB::table('table_center_cau_hoi')
            ->whereIn('id', array_slice($questionIds, 0, $limit))
            ->select('id', 'noi_dung', 'loai', 'do_kho', 'dap_an_json')
            ->get()
            ->toArray();
    }

    /**
     * Get preview question groups by IDs.
     *
     * @param array $groupIds
     *
     * @return array
     */
    public function getNhomCauHoiByIds(array $groupIds): array
    {
        if (empty($groupIds)) {
            return [];
        }

        return DB::table('table_nhom_cau_hoi_center')
            ->whereIn('id', $groupIds)
            ->select('id', 'ten_nhom', 'so_cau')
            ->get()
            ->toArray();
    }

    /**
     * Find a center exam by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findCenterExamById(int $id): ?object
    {
        return DB::table('table_center_exam')->where('id', $id)->first();
    }

    /**
     * Get preview questions for a center exam.
     *
     * @param int $examId
     * @param int $limit
     *
     * @return Collection
     */
    public function getCenterExamQuestionsPreview(int $examId, int $limit = 10): Collection
    {
        return DB::table('table_center_exam_question')
            ->where('exam_id', $examId)
            ->orderBy('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Find a lecture item by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findBaigiangById(int $id): ?object
    {
        return DB::table('table_center_baigiang')->where('id', $id)->first();
    }

    /**
     * Find a document item by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findTaiLieuById(int $id): ?object
    {
        return DB::table('table_center_tailieu')->where('id', $id)->first();
    }

    /**
     * Find a homework item by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findBaiTapById(int $id): ?object
    {
        return DB::table('table_center_bai_tap')->where('id', $id)->first();
    }

    /**
     * Check whether a student code already exists.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function studentMasvExists(string $masv): bool
    {
        return DB::table('table_sinhvien')->where('masv', $masv)->exists();
    }

    /**
     * Check whether a student email already exists.
     *
     * @param string $email
     *
     * @return bool
     */
    public function studentEmailExists(string $email): bool
    {
        return DB::table('table_sinhvien')->where('email', $email)->exists();
    }

    /**
     * Insert a quick-created student record and return it.
     *
     * @param array $data
     *
     * @return object|null
     */
    public function insertQuickStudent(array $data): ?object
    {
        DB::table('table_sinhvien')->insert($data);

        return DB::table('table_sinhvien')->where('masv', $data['masv'])->first();
    }

    /**
     * Get all recorded sessions ordered by newest first.
     *
     * @return Collection
     */
    public function getAllRecordings(): Collection
    {
        return DB::table('table_center_recording')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Find one recorded session by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findRecordingById(int $id): ?object
    {
        return DB::table('table_center_recording')->where('id', $id)->first();
    }
}
