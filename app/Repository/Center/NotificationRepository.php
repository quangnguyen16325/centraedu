<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassAssignmentConstants;
use App\Constants\CenterNotificationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class NotificationRepository
{
    /**
     * Check whether a recent notification with the same title exists.
     *
     * @param string $title
     * @param string $sender
     *
     * @return bool
     */
    public function hasRecentDuplicate(string $title, string $sender): bool
    {
        return DB::table('table_center_notification')
            ->where('title', $title)
            ->where('sent_by', $sender)
            ->where('created_at', '>=', now()->subSeconds(10))
            ->exists();
    }

    /**
     * Create a center notification.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table('table_center_notification')->insertGetId($data);
    }

    /**
     * Get class options for notification targeting.
     *
     * @return Collection
     */
    public function getClassOptions(): Collection
    {
        return DB::table('table_center_lophocphan')
            ->select('id', 'ma_lop', 'ten_lop')
            ->orderBy('ten_lop')
            ->get();
    }

    /**
     * Get student options for notification targeting.
     *
     * @return Collection
     */
    public function getStudentOptions(): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
            ->select('sv.masv', DB::raw("CONCAT(sv.hodem, ' ', sv.ten) AS hoten"))
            ->distinct()
            ->orderBy('sv.masv')
            ->get();
    }

    /**
     * Get teacher options for notification targeting.
     *
     * @return Collection
     */
    public function getTeacherOptions(): Collection
    {
        return DB::table('table_giangvien')
            ->where('is_center', 1)
            ->select('id', DB::raw("CONCAT(IFNULL(chucdanh, ''), ' ', hodem, ' ', ten) AS hoten"), 'email')
            ->orderBy('hodem')
            ->get();
    }

    /**
     * Search classes for notification targeting.
     *
     * @param string $search
     * @param int $limit
     *
     * @return Collection
     */
    public function searchClasses(string $search, int $limit): Collection
    {
        $pattern = '%' . $search . '%';

        return DB::table('table_center_lophocphan')
            ->select('id', 'ma_lop', 'ten_lop')
            ->where(function (Builder $query) use ($pattern): void {
                $query->where('ma_lop', 'LIKE', $pattern)
                    ->orWhere('ten_lop', 'LIKE', $pattern);
            })
            ->orderBy('ten_lop')
            ->limit($limit)
            ->get();
    }

    /**
     * Search students for notification targeting.
     *
     * @param string $search
     * @param int $limit
     *
     * @return Collection
     */
    public function searchStudents(string $search, int $limit): Collection
    {
        $pattern = '%' . $search . '%';

        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->select('student.masv', 'student.hodem', 'student.ten', 'student.email')
            ->where(function (Builder $query) use ($pattern): void {
                $query->where('student.masv', 'LIKE', $pattern)
                    ->orWhere('student.hodem', 'LIKE', $pattern)
                    ->orWhere('student.ten', 'LIKE', $pattern)
                    ->orWhere('student.email', 'LIKE', $pattern);
            })
            ->distinct()
            ->orderBy('student.masv')
            ->limit($limit)
            ->get();
    }

    /**
     * Search teachers for notification targeting.
     *
     * @param string $search
     * @param int $limit
     *
     * @return Collection
     */
    public function searchTeachers(string $search, int $limit): Collection
    {
        $pattern = '%' . $search . '%';

        return DB::table('table_giangvien')
            ->select('id', 'chucdanh', 'hodem', 'ten', 'email')
            ->where('is_center', 1)
            ->where(function (Builder $query) use ($pattern): void {
                $query->where('hodem', 'LIKE', $pattern)
                    ->orWhere('ten', 'LIKE', $pattern)
                    ->orWhere('email', 'LIKE', $pattern);
            })
            ->orderBy('hodem')
            ->limit($limit)
            ->get();
    }

    /**
     * Resolve email addresses for a notification target.
     *
     * @param string $target
     * @param int|null $classId
     * @param int|null $teacherId
     * @param string|null $studentId
     * @param string|null $staffEmail
     *
     * @return array
     */
    public function resolveNotificationEmails(
        string $target,
        ?int $classId = null,
        ?int $teacherId = null,
        ?string $studentId = null,
        ?string $staffEmail = null
    ): array {
        $emails = [];

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_ALL_STUDENTS,
        ], true)) {
            $emails = array_merge($emails, DB::table('table_center_sv_lophocphan AS sl')
                ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
                ->whereNotNull('sv.email')->where('sv.email', '!=', '')
                ->distinct()->pluck('sv.email')->toArray());
        } elseif (CenterNotificationConstants::TARGET_CLASS === $target && $classId) {
            $emails = array_merge($emails, DB::table('table_center_sv_lophocphan AS sl')
                ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
                ->where('sl.center_lhp_id', $classId)->where('sl.trang_thai', 0)
                ->whereNotNull('sv.email')->where('sv.email', '!=', '')
                ->pluck('sv.email')->toArray());
        } elseif (CenterNotificationConstants::TARGET_STUDENT === $target && $studentId) {
            $email = DB::table('table_sinhvien')->where('masv', $studentId)->value('email');

            if ($email) {
                $emails[] = $email;
            }
        }

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_ALL_TEACHERS,
        ], true)) {
            $emails = array_merge($emails, DB::table('table_giangvien')
                ->where('is_center', 1)
                ->whereNotNull('email')->where('email', '!=', '')
                ->pluck('email')->toArray());
        } elseif (CenterNotificationConstants::TARGET_TEACHER_SINGLE === $target && $teacherId) {
            $email = DB::table('table_giangvien')->where('id', $teacherId)->value('email');

            if ($email) {
                $emails[] = $email;
            }
        }

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_STAFF,
        ], true) && $staffEmail) {
            $emails[] = $staffEmail;
        }

        if (in_array($target, [
            CenterNotificationConstants::TARGET_ALL,
            CenterNotificationConstants::TARGET_ALL_PARENTS,
        ], true)) {
            $emails = array_merge($emails, DB::table('table_center_phuhuynh')
                ->where('is_active', 1)
                ->whereNotNull('email')->where('email', '!=', '')
                ->pluck('email')->toArray());
        } elseif (CenterNotificationConstants::TARGET_PARENT_OF_CLASS === $target && $classId) {
            $studentIds = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)->where('trang_thai', 0)->pluck('masv');
            $emails = array_merge($emails, DB::table('table_center_phuhuynh')
                ->whereIn('masv', $studentIds)->where('is_active', 1)
                ->whereNotNull('email')->where('email', '!=', '')
                ->pluck('email')->toArray());
        } elseif (CenterNotificationConstants::TARGET_PARENT_OF_STUDENT === $target && $studentId) {
            $emails = array_merge($emails, DB::table('table_center_phuhuynh')
                ->where('masv', $studentId)->where('is_active', 1)
                ->whereNotNull('email')->where('email', '!=', '')
                ->pluck('email')->toArray());
        }

        return array_unique($emails);
    }

    /**
     * Get student device tokens for a notification target.
     *
     * @param int|null $classId
     * @param string|null $studentId
     *
     * @return array
     */
    public function getStudentDeviceTokens(?int $classId = null, ?string $studentId = null): array
    {
        $studentQuery = DB::table('table_sinhvien');

        if ($studentId) {
            $studentQuery->where('masv', $studentId);
        } elseif ($classId) {
            $studentIds = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)
                ->where('trang_thai', 0)
                ->pluck('masv');
            $studentQuery->whereIn('masv', $studentIds);
        } else {
            $studentIds = DB::table('table_center_sv_lophocphan')->distinct()->pluck('masv');
            $studentQuery->whereIn('masv', $studentIds);
        }

        $studentIds = $studentQuery->pluck('id')->toArray();

        if (empty($studentIds)) {
            return [];
        }

        return DB::table('table_center_device_tokens')
            ->where('user_type', 'student')
            ->whereIn('user_id', $studentIds)
            ->pluck('device_token')
            ->toArray();
    }

    /**
     * Get teacher device tokens for a notification target.
     *
     * @param array|null $teacherIds
     *
     * @return array
     */
    public function getTeacherDeviceTokens(?array $teacherIds = null): array
    {
        $query = DB::table('table_giangvien')->where('is_center', 1);

        if ($teacherIds) {
            $query->whereIn('id', $teacherIds);
        }

        $ids = $query->pluck('id')->toArray();

        if (empty($ids)) {
            return [];
        }

        return DB::table('table_center_device_tokens')
            ->where('user_type', 'teacher')
            ->whereIn('user_id', $ids)
            ->pluck('device_token')
            ->toArray();
    }

    /**
     * Update the number of app notifications sent.
     *
     * @param int $notificationId
     * @param int $count
     *
     * @return void
     */
    public function updateAppPushCount(int $notificationId, int $count): void
    {
        DB::table('table_center_notification')
            ->where('id', $notificationId)
            ->update(['app_push_sent_count' => $count]);
    }

    /**
     * Get notifications visible to a teacher.
     *
     * @param int $teacherId
     * @param int|null $limit
     *
     * @return Collection
     */
    public function getForTeacher(int $teacherId, ?int $limit = null): Collection
    {
        $classIds = DB::table('table_center_lophocphan')
            ->where(function ($q) use ($teacherId): void {
                $q->where('id_gv', $teacherId)
                  ->orWhere('id_gv2', $teacherId);
            })
            ->whereNull('deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('participant_visibility')
                    ->orWhere(
                        'participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->pluck('id')
            ->toArray();

        $query = DB::table('table_center_notification AS n')
            ->leftJoin('table_center_notification_read AS r', function ($join) use ($teacherId): void {
                $join->on('r.notification_id', '=', 'n.id')
                    ->where('r.reader_id', '=', (string)$teacherId)
                    ->where('r.reader_type', '=', CenterNotificationConstants::READER_TYPE_TEACHER);
            })
            ->where(function ($query) use ($teacherId, $classIds): void {
                $query->whereIn('n.target', [
                    CenterNotificationConstants::TARGET_ALL,
                    CenterNotificationConstants::TARGET_ALL_TEACHERS,
                    'teacher',
                ])
                ->orWhere('n.gv_id', $teacherId)
                ->orWhere(function ($teacherQuery) use ($teacherId): void {
                    $teacherQuery->whereIn('n.target', [CenterNotificationConstants::TARGET_TEACHER_SINGLE, 'teacher', 'teacher_single'])
                        ->where('n.gv_id', $teacherId);
                });

                if (!empty($classIds)) {
                    $query->orWhere(function ($classQuery) use ($classIds): void {
                        $classQuery->where('n.target', CenterNotificationConstants::TARGET_CLASS)
                            ->whereIn('n.center_lhp_id', $classIds);
                    });
                }
            })
            ->select(
                'n.id',
                'n.title',
                'n.content',
                'n.loai',
                'n.created_at',
                'n.hinh_thuc',
                'n.sent_by',
                'n.center_lhp_id',
                'r.read_at'
            )
            ->orderByDesc('n.created_at');

        if (null !== $limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Count unread notifications visible to a teacher.
     *
     * @param int $teacherId
     *
     * @return int
     */
    public function countUnreadForTeacher(int $teacherId): int
    {
        return $this->getForTeacher($teacherId)
            ->whereNull('read_at')
            ->count();
    }

    /**
     * Mark a notification as read for a reader.
     *
     * @param int $notificationId
     * @param string $readerType
     * @param string $readerId
     *
     * @return void
     */
    public function markRead(int $notificationId, string $readerType, string $readerId): void
    {
        $key = [
            'notification_id' => $notificationId,
            'reader_type' => $readerType,
        ];

        if (CenterNotificationConstants::READER_TYPE_STUDENT === $readerType) {
            $key['masv'] = $readerId;
        } else {
            $key['reader_id'] = $readerId;
        }

        DB::table('table_center_notification_read')
            ->updateOrInsert($key, ['read_at' => now()]);
    }

    /**
     * Mark multiple notifications as read for a reader in a single batch.
     *
     * @param array $notificationIds
     * @param string $readerType
     * @param string $readerId
     *
     * @return void
     */
    public function markManyRead(array $notificationIds, string $readerType, string $readerId): void
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $notificationIds))));

        if (empty($ids)) {
            return;
        }

        $isStudent = CenterNotificationConstants::READER_TYPE_STUDENT === $readerType;
        $readerColumn = $isStudent ? 'masv' : 'reader_id';

        $existingIds = array_flip(
            DB::table('table_center_notification_read')
                ->whereIn('notification_id', $ids)
                ->where('reader_type', $readerType)
                ->where($readerColumn, $readerId)
                ->pluck('notification_id')
                ->map(static fn ($id): int => (int)$id)
                ->all()
        );

        $now = now();
        $rows = [];

        foreach ($ids as $notificationId) {
            if (isset($existingIds[$notificationId])) {
                continue;
            }

            $rows[] = [
                'notification_id' => $notificationId,
                'reader_type' => $readerType,
                $readerColumn => $readerId,
                'read_at' => $now,
            ];
        }

        if (!empty($rows)) {
            DB::table('table_center_notification_read')->insert($rows);
        }
    }

    /**
     * Get paginated notifications for the management page.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = DB::table('table_center_notification AS notification')
            ->leftJoin(
                'table_center_email_templates AS email_template',
                'notification.email_template_id',
                '=',
                'email_template.id'
            )
            ->select(
                'notification.id',
                'notification.title',
                'notification.content',
                'notification.loai',
                'notification.hinh_thuc',
                'notification.email_template_id',
                'notification.show_as_popup',
                'notification.popup_starts_at',
                'notification.popup_ends_at',
                'notification.target',
                'notification.sent_by',
                'notification.email_sent_count',
                'notification.app_push_sent_count',
                'notification.created_at',
                'email_template.name AS email_template_name'
            )
            ->orderByDesc('notification.created_at');

        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function (Builder $query) use ($search): void {
                $query->where('notification.title', 'LIKE', "%{$search}%")
                    ->orWhere('notification.content', 'LIKE', "%{$search}%")
                    ->orWhere('notification.sent_by', 'LIKE', "%{$search}%");
            });
        }

        if (!empty($filters['target'])) {
            $query->where('notification.target', $filters['target']);
        }

        if (!empty($filters['loai'])) {
            $query->where('notification.loai', $filters['loai']);
        }

        return $query->paginate($perPage);
    }

    /**
     * Get notification statistics for the management page.
     *
     * @return array
     */
    public function getStats(): array
    {
        $notifications = DB::table('table_center_notification');

        return [
            'total' => (clone $notifications)->count(),
            'info' => (clone $notifications)->where('loai', CenterNotificationConstants::TYPE_INFO)->count(),
            'warning' => (clone $notifications)->where('loai', CenterNotificationConstants::TYPE_WARNING)->count(),
            'success' => (clone $notifications)->where('loai', CenterNotificationConstants::TYPE_SUCCESS)->count(),
            'urgent' => (clone $notifications)->where('loai', CenterNotificationConstants::TYPE_URGENT)->count(),
            'email_sent' => (clone $notifications)->sum('email_sent_count'),
            'app_push_sent' => (clone $notifications)->sum('app_push_sent_count'),
        ];
    }

    /**
     * Get notifications visible to a student.
     *
     * @param string $studentId
     * @param array $enrolledClassIds
     * @param int|null $limit
     *
     * @return Collection
     */
    public function getForStudent(string $studentId, array $enrolledClassIds, ?int $limit = null): Collection
    {
        $query = DB::table('table_center_notification AS notification')
            ->leftJoin('table_center_notification_read AS notification_read', function (Builder $join) use ($studentId): void {
                $join->on('notification_read.notification_id', '=', 'notification.id')
                    ->where('notification_read.masv', '=', $studentId)
                    ->where('notification_read.reader_type', '=', CenterNotificationConstants::READER_TYPE_STUDENT);
            })
            ->where(function (Builder $query) use ($studentId, $enrolledClassIds): void {
                $query->whereIn('notification.target', [
                    CenterNotificationConstants::TARGET_ALL,
                    CenterNotificationConstants::TARGET_ALL_STUDENTS,
                ])->orWhere(function (Builder $classQuery) use ($enrolledClassIds): void {
                    $classQuery->where('notification.target', CenterNotificationConstants::TARGET_CLASS)
                        ->whereIn('notification.center_lhp_id', $enrolledClassIds);
                })->orWhere(function (Builder $studentQuery) use ($studentId): void {
                    $studentQuery->where('notification.target', CenterNotificationConstants::TARGET_STUDENT)
                        ->where('notification.masv', $studentId);
                });
            })
            ->select(
                'notification.id',
                'notification.title',
                'notification.content',
                'notification.loai',
                'notification.hinh_thuc',
                'notification.target',
                'notification.sent_by',
                'notification.created_at',
                'notification_read.read_at'
            )
            ->orderByDesc('notification.created_at');

        if (Schema::hasColumn('table_center_notification', 'link_url')) {
            $query->addSelect('notification.link_url');
        }

        if (null !== $limit) {
            $query->limit($limit);
        }

        return $query->get();
    }

    /**
     * Get active class ids of a student.
     *
     * @param string $studentId
     *
     * @return array
     */
    public function getStudentActiveClassIds(string $studentId): array
    {
        return DB::table('table_center_sv_lophocphan')
            ->where('masv', $studentId)
            ->where('trang_thai', CenterClassAssignmentConstants::ENROLLMENT_STATUS_ACTIVE)
            ->pluck('center_lhp_id')
            ->map(fn ($classId) => (int)$classId)
            ->all();
    }

    /**
     * Get notifications visible to center staff.
     *
     * @return Collection
     */
    public function getForStaff(): Collection
    {
        return DB::table('table_center_notification')
            ->whereIn('target', [
                CenterNotificationConstants::TARGET_ALL,
                CenterNotificationConstants::TARGET_STAFF,
            ])
            ->select('id', 'title', 'content', 'loai', 'hinh_thuc', 'target', 'created_at')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * Get the active popup notification for a center portal viewer.
     *
     * @param string $viewerType
     * @param string|null $viewerId
     *
     * @return object|null
     */
    public function getActivePopupForViewer(string $viewerType, ?string $viewerId): ?object
    {
        if (!Schema::hasTable('table_center_notification') || !Schema::hasColumn('table_center_notification', 'popup_ends_at')) {
            return null;
        }

        $query = DB::table('table_center_notification AS notification')
            ->where('notification.show_as_popup', 1)
            ->where('notification.hinh_thuc', 'LIKE', '%' . CenterNotificationConstants::CHANNEL_WEB . '%')
            ->where(function (Builder $schedule): void {
                $schedule->whereNull('notification.popup_starts_at')
                    ->orWhere('notification.popup_starts_at', '<=', now());
            })
            ->where(function (Builder $schedule): void {
                $schedule->whereNull('notification.popup_ends_at')
                    ->orWhere('notification.popup_ends_at', '>=', now());
            });

        if (CenterNotificationConstants::READER_TYPE_STUDENT === $viewerType) {
            $classIds = DB::table('table_center_sv_lophocphan')
                ->where('masv', $viewerId)
                ->where('trang_thai', 0)
                ->pluck('center_lhp_id');

            $query->where(function (Builder $target) use ($viewerId, $classIds): void {
                $target->whereIn('notification.target', [
                    CenterNotificationConstants::TARGET_ALL,
                    CenterNotificationConstants::TARGET_ALL_STUDENTS,
                ])->orWhere(function (Builder $student) use ($viewerId): void {
                    $student->where('notification.target', CenterNotificationConstants::TARGET_STUDENT)
                        ->where('notification.masv', $viewerId);
                })->orWhere(function (Builder $class) use ($classIds): void {
                    $class->where('notification.target', CenterNotificationConstants::TARGET_CLASS)
                        ->whereIn('notification.center_lhp_id', $classIds);
                });
            });
        } elseif (CenterNotificationConstants::READER_TYPE_TEACHER === $viewerType) {
            $query->where(function (Builder $target) use ($viewerId): void {
                $target->whereIn('notification.target', [
                    CenterNotificationConstants::TARGET_ALL,
                    CenterNotificationConstants::TARGET_ALL_TEACHERS,
                ])->orWhere(function (Builder $teacher) use ($viewerId): void {
                    $teacher->where('notification.target', CenterNotificationConstants::TARGET_TEACHER_SINGLE)
                        ->where('notification.gv_id', (int)$viewerId);
                });
            });
        } else {
            $query->whereIn('notification.target', [
                CenterNotificationConstants::TARGET_ALL,
                CenterNotificationConstants::TARGET_STAFF,
            ]);
        }

        return $query->select(
            'notification.id',
            'notification.title',
            'notification.content',
            'notification.loai',
            'notification.sent_by',
            'notification.popup_ends_at',
            'notification.updated_at'
        )->orderByDesc('notification.popup_starts_at')
            ->orderByDesc('notification.id')
            ->first();
    }

    /**
     * Delete a notification and its read records.
     *
     * @param int $notificationId
     *
     * @return void
     */
    public function delete(int $notificationId): void
    {
        DB::transaction(function () use ($notificationId): void {
            DB::table('table_center_notification_read')
                ->where('notification_id', $notificationId)
                ->delete();

            DB::table('table_center_notification')
                ->where('id', $notificationId)
                ->delete();
        });
    }

    /**
     * Get aggregate recipient metrics for all recipients.
     *
     * @return array
     */
    public function getAllRecipientMetrics(): array
    {
        return [
            'student_count' => $this->getEnrolledStudentCount(),
            'student_email_count' => $this->getEnrolledStudentEmailCount(),
            'teacher_count' => $this->getCenterTeacherCount(),
            'teacher_email_count' => $this->getCenterTeacherEmailCount(),
            'parent_count' => $this->getActiveParentCount(),
            'parent_email_count' => $this->getActiveParentEmailCount(),
        ];
    }

    /**
     * Get aggregate recipient metrics for students.
     *
     * @return array
     */
    public function getAllStudentRecipientMetrics(): array
    {
        return [
            'count' => $this->getEnrolledStudentCount(),
            'email_count' => $this->getEnrolledStudentEmailCount(),
        ];
    }

    /**
     * Get recipient metrics for a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getClassRecipientMetrics(int $classId): array
    {
        return [
            'count' => DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $classId)
                ->where('trang_thai', 0)
                ->count(),
            'email_count' => DB::table('table_center_sv_lophocphan AS enrollment')
                ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
                ->where('enrollment.center_lhp_id', $classId)
                ->where('enrollment.trang_thai', 0)
                ->whereNotNull('student.email')
                ->where('student.email', '!=', '')
                ->count(),
            'class_name' => DB::table('table_center_lophocphan')
                ->where('id', $classId)
                ->value('ten_lop'),
        ];
    }

    /**
     * Get recipient metrics for a student.
     *
     * @param string $studentId
     *
     * @return array
     */
    public function getStudentRecipientMetrics(string $studentId): array
    {
        return [
            'email_count' => DB::table('table_sinhvien')
                ->where('masv', $studentId)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->count(),
        ];
    }

    /**
     * Get aggregate recipient metrics for teachers.
     *
     * @return array
     */
    public function getTeacherRecipientMetrics(): array
    {
        return [
            'count' => $this->getCenterTeacherCount(),
            'email_count' => $this->getCenterTeacherEmailCount(),
        ];
    }

    /**
     * Get recipient metrics for a teacher.
     *
     * @param int $teacherId
     *
     * @return object|null
     */
    public function getTeacherRecipient(int $teacherId): ?object
    {
        return DB::table('table_giangvien')
            ->where('id', $teacherId)
            ->select('hodem', 'ten', 'email')
            ->first();
    }

    /**
     * Get aggregate recipient metrics for parents.
     *
     * @return array
     */
    public function getParentRecipientMetrics(): array
    {
        return [
            'count' => $this->getActiveParentCount(),
            'email_count' => $this->getActiveParentEmailCount(),
        ];
    }

    /**
     * Get recipient metrics for parents of a class.
     *
     * @param int $classId
     *
     * @return array
     */
    public function getClassParentRecipientMetrics(int $classId): array
    {
        $studentIds = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $classId)
            ->where('trang_thai', 0)
            ->pluck('masv');

        return [
            'count' => DB::table('table_center_phuhuynh')
                ->whereIn('masv', $studentIds)
                ->where('is_active', 1)
                ->count(),
            'email_count' => DB::table('table_center_phuhuynh')
                ->whereIn('masv', $studentIds)
                ->where('is_active', 1)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->count(),
        ];
    }

    /**
     * Get recipient metrics for parents of a student.
     *
     * @param string $studentId
     *
     * @return array
     */
    public function getStudentParentRecipientMetrics(string $studentId): array
    {
        return [
            'count' => DB::table('table_center_phuhuynh')
                ->where('masv', $studentId)
                ->where('is_active', 1)
                ->count(),
            'email_count' => DB::table('table_center_phuhuynh')
                ->where('masv', $studentId)
                ->where('is_active', 1)
                ->whereNotNull('email')
                ->where('email', '!=', '')
                ->count(),
        ];
    }

    /**
     * Get parent records for management.
     *
     * @param string|null $search
     *
     * @return Collection
     */
    public function getParents(?string $search = null): Collection
    {
        $query = DB::table('table_center_phuhuynh AS parent')
            ->leftJoin('table_sinhvien AS student', 'parent.masv', '=', 'student.masv')
            ->select(
                'parent.id',
                'parent.masv',
                'parent.ho_ten',
                'parent.moi_quan_he',
                'parent.email',
                'parent.dien_thoai',
                'parent.zalo_uid',
                'parent.is_active',
                'parent.created_at',
                DB::raw("CONCAT(IFNULL(student.hodem, ''), ' ', IFNULL(student.ten, '')) AS ten_hoc_vien")
            );

        if ($search) {
            $query->where(function (Builder $query) use ($search): void {
                $query->where('parent.ho_ten', 'LIKE', "%{$search}%")
                    ->orWhere('parent.masv', 'LIKE', "%{$search}%")
                    ->orWhere('parent.email', 'LIKE', "%{$search}%")
                    ->orWhere('parent.dien_thoai', 'LIKE', "%{$search}%");
            });
        }

        return $query->orderByDesc('parent.id')->get();
    }

    /**
     * Store a parent record.
     *
     * @param array $data
     *
     * @return int
     */
    public function storeParent(array $data): int
    {
        return DB::table('table_center_phuhuynh')->insertGetId($data);
    }

    /**
     * Update a parent record.
     *
     * @param int $parentId
     * @param array $data
     *
     * @return void
     */
    public function updateParent(int $parentId, array $data): void
    {
        DB::table('table_center_phuhuynh')
            ->where('id', $parentId)
            ->update($data);
    }

    /**
     * Delete a parent record.
     *
     * @param int $parentId
     *
     * @return void
     */
    public function deleteParent(int $parentId): void
    {
        DB::table('table_center_phuhuynh')
            ->where('id', $parentId)
            ->delete();
    }

    /**
     * Insert parent records.
     *
     * @param array $parents
     *
     * @return int
     */
    public function insertParents(array $parents): int
    {
        if (empty($parents)) {
            return 0;
        }

        DB::table('table_center_phuhuynh')->insert($parents);

        return count($parents);
    }

    /**
     * Get the enrolled student count.
     *
     * @return int
     */
    private function getEnrolledStudentCount(): int
    {
        return DB::table('table_center_sv_lophocphan')
            ->distinct('masv')
            ->count('masv');
    }

    /**
     * Get the enrolled student email count.
     *
     * @return int
     */
    private function getEnrolledStudentEmailCount(): int
    {
        return DB::table('table_center_sv_lophocphan AS enrollment')
            ->join('table_sinhvien AS student', 'enrollment.masv', '=', 'student.masv')
            ->whereNotNull('student.email')
            ->where('student.email', '!=', '')
            ->distinct('student.masv')
            ->count('student.masv');
    }

    /**
     * Get the center teacher count.
     *
     * @return int
     */
    private function getCenterTeacherCount(): int
    {
        return DB::table('table_giangvien')
            ->where('is_center', 1)
            ->count();
    }

    /**
     * Get the center teacher email count.
     *
     * @return int
     */
    private function getCenterTeacherEmailCount(): int
    {
        return DB::table('table_giangvien')
            ->where('is_center', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->count();
    }

    /**
     * Get the active parent count.
     *
     * @return int
     */
    private function getActiveParentCount(): int
    {
        return DB::table('table_center_phuhuynh')
            ->where('is_active', 1)
            ->count();
    }

    /**
     * Get the active parent email count.
     *
     * @return int
     */
    private function getActiveParentEmailCount(): int
    {
        return DB::table('table_center_phuhuynh')
            ->where('is_active', 1)
            ->whereNotNull('email')
            ->where('email', '!=', '')
            ->count();
    }
}
