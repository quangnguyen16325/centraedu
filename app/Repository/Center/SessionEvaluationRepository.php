<?php

namespace App\Repository\Center;

use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterAttendanceConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterClassLifecycleConstants;
use App\Constants\SessionEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use Closure;
use Illuminate\Database\Query\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SessionEvaluationRepository
{
    /**
     * Find a class accessible to an enrolled student.
     *
     * @param int $classId
     * @param string $student
     *
     * @return object|null
     */
    public function enrolledClass(int $classId, string $student): ?object
    {
        return DB::table('table_center_lophocphan AS class')
            ->join('table_center_sv_lophocphan AS enrollment', 'enrollment.center_lhp_id', '=', 'class.id')
            ->join('table_sinhvien AS student', 'student.masv', '=', 'enrollment.masv')
            ->where('class.id', $classId)
            ->whereNull('class.deleted_at')
            ->whereIn('class.trang_thai', CenterClassAssignmentConstants::STUDENT_CLASS_STATUSES)
            ->where(function (Builder $query): void {
                $query->whereNull('class.participant_visibility')
                    ->orWhere(
                        'class.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->where('enrollment.masv', $student)
            ->where('enrollment.trang_thai', 0)
            ->first(['class.id', 'class.ten_lop', 'class.ma_lop']);
    }

    /**
     * Get paginated scheduled lessons for a class.
     *
     * @param int $classId
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function sessions(int $classId, array $filters = []): LengthAwarePaginator
    {
        $offline = DB::table('table_center_lich_day')
            ->where('center_lhp_id', $classId)
            ->select(['id', 'ngay', 'gio_bat_dau', 'gio_ket_thuc', 'noi_dung', 'trang_thai'])
            ->selectRaw('NULL AS actual_end_at')
            ->selectRaw('? AS learning_mode', [CenterLearningModeConstants::OFFLINE_MODE]);
        $online = DB::table('table_center_online_session')
            ->where('center_lhp_id', $classId)->whereNull('deleted_at')
            ->select(['id', 'ngay_hoc AS ngay', 'gio_bat_dau', 'gio_ket_thuc', 'noi_dung_giang AS noi_dung', 'trang_thai', 'actual_end_at'])
            ->selectRaw('? AS learning_mode', [CenterLearningModeConstants::ONLINE_MODE]);
        $query = DB::query()->fromSub($offline->unionAll($online), 'session')
            ->select(['session.id', 'session.ngay', 'session.gio_bat_dau', 'session.gio_ket_thuc', 'session.noi_dung', 'session.trang_thai', 'session.actual_end_at', 'session.learning_mode'])
            ->whereDate('session.ngay', '<=', today()->toDateString());

        if (!empty($filters['date_from'])) {
            $query->whereDate('session.ngay', '>=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $query->whereDate('session.ngay', '<=', $filters['date_to']);
        }

        if (!empty($filters['learning_mode'])) {
            $query->where('session.learning_mode', $filters['learning_mode']);
        }

        return $query->orderByDesc('session.ngay')->orderByDesc('session.gio_bat_dau')
            ->orderBy('session.learning_mode')->orderByDesc('session.id')
            ->paginate(CenterClassEvaluationConstants::SESSION_PAGE_SIZE)
            ->withQueryString();
    }

    /**
     * Get the student's canonical and legacy evaluation identifiers.
     *
     * @param string $student
     *
     * @return array
     */
    public function identifiers(string $student): array
    {
        $email = DB::table('table_sinhvien')->where('masv', $student)->value('email');

        return array_values(array_unique(array_filter([$student, $email])));
    }

    /**
     * Resolve recorded participation for the displayed lessons in batches.
     *
     * @param int $classId
     * @param Collection $sessions
     * @param string $student
     * @param array $identifiers
     *
     * @return Collection
     */
    public function participation(int $classId, Collection $sessions, string $student, array $identifiers): Collection
    {
        $onlineIds = $sessions->where('learning_mode', CenterLearningModeConstants::ONLINE_MODE)->pluck('id');
        $offlineDates = $sessions->where('learning_mode', CenterLearningModeConstants::OFFLINE_MODE)->pluck('ngay');
        $online = DB::table('table_center_online_attendance_log')
            ->where('center_lhp_id', $classId)->whereIn('online_session_id', $onlineIds)
            ->whereNotNull('joined_at')->where('joined_at', '>=', '1900-01-01 00:00:00')
            ->where('joined_at', '<=', now())
            ->where(function (Builder $query) use ($student, $identifiers): void {
                $query->where('masv', $student)->orWhere(function (Builder $legacy) use ($identifiers): void {
                    $legacy->where(function (Builder $identity): void {
                        $identity->whereNull('masv')->orWhere('masv', '');
                    })->whereIn('participant_email', $identifiers);
                });
            });

        if (Schema::hasColumn('table_center_online_attendance_log', 'deleted_at')) {
            $online->whereNull('deleted_at');
        }

        $joined = $online->distinct()->pluck('online_session_id');
        $attended = DB::table('table_center_diemdanh')->where('center_lhp_id', $classId)
            ->where('masv', $student)->whereIn('ngay', $offlineDates)
            ->whereIn('trang_thai', [CenterAttendanceConstants::STATUS_PRESENT, CenterAttendanceConstants::STATUS_LATE])
            ->distinct()->pluck('ngay');

        return $sessions->mapWithKeys(fn (object $session): array => [
            $session->learning_mode . ':' . $session->id => CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode
                ? $joined->contains($session->id) : $attended->contains($session->ngay),
        ]);
    }

    /**
     * Get the student's feedback for displayed sessions.
     *
     * @param int $classId
     * @param array $sessions
     * @param array $identifiers
     *
     * @return Collection
     */
    public function feedback(int $classId, array $sessions, array $identifiers): Collection
    {
        return DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query) use ($sessions): void {
                $query->whereIn('lich_day_id', $sessions)->orWhereIn('online_session_id', $sessions);
            })
            ->where('nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereIn('email_or_masv', $identifiers)
            ->orderByDesc('id')
            ->get(['id', 'lich_day_id', 'online_session_id', 'diem_so', 'nhan_xet', 'gop_y', 'moderation_status'])
            ->unique(fn (object $row): string => $this->feedbackKey($row))
            ->keyBy(fn (object $row): string => $this->feedbackKey($row));
    }

    /**
     * Get the teacher's feedback for displayed sessions.
     *
     * @param int $classId
     * @param array $sessions
     * @param array $identifiers
     *
     * @return Collection
     */
    public function teacherFeedback(int $classId, array $sessions, array $identifiers): Collection
    {
        return DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where(function (Builder $query) use ($sessions): void {
                $query->whereIn('lich_day_id', $sessions)->orWhereIn('online_session_id', $sessions);
            })
            ->where('nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->whereIn('email_or_masv', $identifiers)
            ->orderByDesc('id')
            ->get(['id', 'lich_day_id', 'online_session_id', 'diem_so', 'nhan_xet', 'gop_y', 'moderation_status'])
            ->unique(fn (object $row): string => $this->feedbackKey($row))
            ->keyBy(fn (object $row): string => $this->feedbackKey($row));
    }

    /**
     * Serialize feedback submissions against their owning lesson.
     *
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     * @param Closure $action
     *
     * @return void
     */
    public function withLockedSession(int $classId, int $sessionId, string $mode, Closure $action): void
    {
        DB::transaction(function () use ($classId, $sessionId, $mode, $action): void {
            $online = CenterLearningModeConstants::ONLINE_MODE === $mode;
            $query = DB::table($online ? 'table_center_online_session' : 'table_center_lich_day')
                ->where('id', $sessionId)
                ->where('center_lhp_id', $classId);

            if ($online) {
                $query->whereNull('deleted_at');
            }

            $session = $query->lockForUpdate()->first([
                'id', $online ? 'ngay_hoc AS ngay' : 'ngay', 'gio_bat_dau', 'gio_ket_thuc', 'trang_thai',
                $online ? 'actual_end_at' : DB::raw('NULL AS actual_end_at'),
            ]);

            if ($session) {
                $session->learning_mode = $mode;
            }

            $action($session);
        });
    }

    /**
     * Save feedback while preserving any moderation decision.
     *
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     * @param string $student
     * @param array $identifiers
     * @param array $data
     *
     * @return void
     */
    public function save(int $classId, int $sessionId, string $mode, string $student, array $identifiers, array $data): void
    {
        $sessionColumn = CenterLearningModeConstants::ONLINE_MODE === $mode ? 'online_session_id' : 'lich_day_id';
        $existing = DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where($sessionColumn, $sessionId)
            ->where('nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_STUDENT)
            ->whereIn('email_or_masv', $identifiers)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first(['id']);
        $values = [
            'submission_key' => hash('sha256', $classId . ':' . $mode . ':' . $sessionId . ':' . $student),
            'diem_so' => $data['diem_so'],
            'nhan_xet' => $data['nhan_xet'] ?? null,
            'gop_y' => $data['gop_y'] ?? null,
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('table_center_danh_gia')->where('id', $existing->id)->update($values);

            return;
        }

        DB::table('table_center_danh_gia')->insert($values + [
            'center_lhp_id' => $classId,
            $sessionColumn => $sessionId,
            'nguoi_danh_gia' => CenterClassEvaluationConstants::REVIEWER_STUDENT,
            'email_or_masv' => $student,
            'moderation_status' => SessionEvaluationConstants::PUBLISHED,
            'created_at' => now(),
        ]);
    }

    /**
     * Save teacher feedback while preserving any moderation decision.
     *
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     * @param string $teacher
     * @param array $identifiers
     * @param array $data
     *
     * @return void
     */
    public function saveTeacher(int $classId, int $sessionId, string $mode, string $teacher, array $identifiers, array $data): void
    {
        $sessionColumn = CenterLearningModeConstants::ONLINE_MODE === $mode ? 'online_session_id' : 'lich_day_id';
        $existing = DB::table('table_center_danh_gia')
            ->where('center_lhp_id', $classId)
            ->where($sessionColumn, $sessionId)
            ->where('nguoi_danh_gia', CenterClassEvaluationConstants::REVIEWER_TEACHER)
            ->whereIn('email_or_masv', $identifiers)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first(['id']);
        $values = [
            'submission_key' => hash('sha256', $classId . ':' . $mode . ':' . $sessionId . ':gv:' . $teacher),
            'diem_so' => $data['diem_so'],
            'nhan_xet' => $data['nhan_xet'] ?? null,
            'gop_y' => $data['gop_y'] ?? null,
            'updated_at' => now(),
        ];

        if ($existing) {
            DB::table('table_center_danh_gia')->where('id', $existing->id)->update($values);

            return;
        }

        DB::table('table_center_danh_gia')->insert($values + [
            'center_lhp_id' => $classId,
            $sessionColumn => $sessionId,
            'nguoi_danh_gia' => CenterClassEvaluationConstants::REVIEWER_TEACHER,
            'email_or_masv' => $teacher,
            'moderation_status' => SessionEvaluationConstants::PUBLISHED,
            'created_at' => now(),
        ]);
    }

    /**
     * Apply moderation atomically and retain every state transition.
     *
     * @param array $ids
     * @param string $status
     * @param string $reason
     * @param string $actor
     *
     * @return int
     */
    public function moderate(array $ids, string $status, string $reason, string $actor): int
    {
        return DB::transaction(function () use ($ids, $status, $reason, $actor): int {
            $rows = DB::table('table_center_danh_gia')->whereIn('id', $ids)
                ->orderBy('id')->lockForUpdate()->get(['id', 'moderation_status']);
            abort_unless($rows->count() === count($ids), 404, 'Có đánh giá không còn tồn tại. Vui lòng tải lại trang.');
            $changed = $rows->filter(fn (object $row): bool => $status !== $row->moderation_status);

            if ($changed->isEmpty()) {
                return 0;
            }

            $logs = $changed->map(fn (object $row): array => [
                    'evaluation_id' => $row->id,
                    'actor' => $actor,
                    'previous_status' => $row->moderation_status,
                    'status' => $status,
                    'reason' => $reason,
                    'created_at' => now(),
                ])->values()->all();
            DB::table('table_center_evaluation_moderation_logs')->insert($logs);
            DB::table('table_center_danh_gia')->whereIn('id', $changed->pluck('id'))->update([
                'moderation_status' => $status,
            ]);

            return $changed->count();
        });
    }

    /**
     * Get moderation history for a single feedback entry.
     *
     * @param int $id
     *
     * @return LengthAwarePaginator
     */
    public function history(int $id): LengthAwarePaginator
    {
        abort_unless(DB::table('table_center_danh_gia')->where('id', $id)->exists(), 404);

        return DB::table('table_center_evaluation_moderation_logs AS history')
            ->leftJoin('table_center_phong_dt AS staff', 'staff.email', '=', 'history.actor')
            ->leftJoin('table_giangvien AS teacher', 'teacher.email', '=', 'history.actor')
            ->where('history.evaluation_id', $id)
            ->orderByDesc('history.created_at')
            ->orderByDesc('history.id')
            ->paginate(20, [
                'history.actor',
                'history.previous_status',
                'history.status',
                'history.reason',
                'history.created_at',
                DB::raw("COALESCE(NULLIF(TRIM(staff.ho_ten), ''), NULLIF(TRIM(CONCAT(COALESCE(teacher.hodem, ''), ' ', COALESCE(teacher.ten, ''))), '')) AS actor_name"),
                DB::raw("COALESCE(NULLIF(staff.email, ''), NULLIF(teacher.email, '')) AS actor_email"),
            ]);
    }

    /**
     * Build a key that keeps online and offline session IDs distinct.
     *
     * @param object $row
     *
     * @return string
     */
    private function feedbackKey(object $row): string
    {
        return $row->online_session_id
            ? CenterLearningModeConstants::ONLINE_MODE . ':' . $row->online_session_id
            : CenterLearningModeConstants::OFFLINE_MODE . ':' . $row->lich_day_id;
    }
}
