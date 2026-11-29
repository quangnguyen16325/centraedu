<?php

namespace App\Handler\Center\HocVien;

use App\Repository\Center\HocVienKhoaHocRepository;
use App\Services\Center\StudentCurriculumService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class HocVienHocTapHandler
{
    /**
     * Create a student learning handler instance.
     *
     * @param StudentCurriculumService $studentCurriculumService
     * @param HocVienKhoaHocRepository $khoaHocRepository
     *
     * @return void
     */
    public function __construct(
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly HocVienKhoaHocRepository $khoaHocRepository
    ) {
    }

    /**
     * Build data for the student learning index.
     *
     * @param string $masv
     *
     * @return array
     */
    public function getIndexData(string $masv): array
    {
        $student = DB::table('table_sinhvien')->where('masv', $masv)->first();
        $scope = $this->getStudentLearningScope($masv);
        $lessons = $this->getStudentLessons($scope);
        $docs = $this->getStudentDocuments($scope);
        $completedIds = DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->pluck('content_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();

        $lessonIds = $lessons->pluck('id')->map(fn ($id) => (int)$id)->toArray();
        $totalLessons = $lessons->count();
        $completedLessons = count(array_intersect($completedIds, $lessonIds));

        return [
            'student' => $student,
            'lessons' => $lessons,
            'docs' => $docs,
            'completedIds' => $completedIds,
            'stats' => [
                'total_lessons' => $totalLessons,
                'total_docs' => $docs->count(),
                'completed' => $completedLessons,
                'progress_pct' => $totalLessons > 0 ? round($completedLessons / $totalLessons * 100) : 0,
            ],
            'bySubject' => $this->getStudentSubjects($lessons),
        ];
    }

    /**
     * Build data for the student learning player.
     *
     * @param string $masv
     * @param int $lessonId
     *
     * @return array|null
     */
    public function getPlayerData(string $masv, int $lessonId): ?array
    {
        $scope = $this->getStudentLearningScope($masv);
        $playlist = $this->getStudentLessons($scope)->sortBy('id')->values();
        $lesson = $playlist->firstWhere('id', $lessonId);

        if (!$lesson) {
            return null;
        }

        $completedIds = DB::table('table_center_progress')
            ->where('masv', $masv)
            ->where('content_type', 'lesson')
            ->where('completed', 1)
            ->pluck('content_id')
            ->map(fn ($id) => (int)$id)
            ->toArray();
        $playlistIds = $playlist->pluck('id')->map(fn ($id) => (int)$id)->toArray();

        return [
            'lesson' => $lesson,
            'playlist' => $playlist,
            'completedIds' => $completedIds,
            'isCompleted' => in_array((int)$lesson->id, $completedIds, true),
            'completedCount' => count(array_intersect($completedIds, $playlistIds)),
            'nextLesson' => $playlist->first(fn ($item) => (int)$item->id > (int)$lesson->id),
        ];
    }

    /**
     * Check whether the student can access the lesson.
     *
     * @param string $masv
     * @param int $lessonId
     *
     * @return bool
     */
    public function canAccessLesson(string $masv, int $lessonId): bool
    {
        $scope = $this->getStudentLearningScope($masv);

        return $this->getStudentLessons($scope)->contains('id', $lessonId);
    }

    /**
     * Mark a lesson as completed for a student.
     *
     * @param string $masv
     * @param int $lessonId
     *
     * @return bool
     */
    public function markLessonProgress(string $masv, int $lessonId): bool
    {
        if (!$this->canAccessLesson($masv, $lessonId)) {
            return false;
        }

        DB::table('table_center_progress')->updateOrInsert(
            ['masv' => $masv, 'content_type' => 'lesson', 'content_id' => $lessonId],
            ['completed' => 1, 'updated_at' => now()]
        );

        return true;
    }

    /**
     * Resolve classes, programs, subjects and explicit content for the student.
     *
     * @param string $masv
     *
     * @return array
     */
    private function getStudentLearningScope(string $masv): array
    {
        $classes = $this->khoaHocRepository->getStudentLearningClasses($masv);

        $classIds = $classes->pluck('id')->map(fn ($id) => (int)$id)->all();
        $programIds = [];

        foreach ($classes as $class) {
            $programIds = array_merge($programIds, $this->studentCurriculumService->getClassProgramIds($class));
        }

        $programIds = array_values(array_unique(array_filter($programIds)));
        $subjectIds = [];
        $lessonIds = [];
        $documentIds = [];

        if (!empty($classIds)) {
            $classSubjectIds = $classes->pluck('id_hocphan')->filter()->map(fn ($id): int => (int)$id)->all();
            $subjectIds = array_merge($subjectIds, $classSubjectIds);

            if (Schema::hasTable('table_center_lesson_contents')) {
                $classLessonIds = DB::table('table_center_lesson_contents')
                    ->whereIn('center_lhp_id', $classIds)
                    ->where('is_active', 1)
                    ->pluck('baigiang_id')
                    ->filter()
                    ->map(fn ($id): int => (int)$id)
                    ->all();
                $lessonIds = array_merge($lessonIds, $classLessonIds);
            }
        }

        if (!empty($programIds)) {
            $subjects = DB::table('table_center_program_hocphan AS ph')
                ->leftJoin('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
                ->whereIn('ph.program_id', $programIds)
                ->select('ph.id_hocphan', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) AS sessions_json'))
                ->get();

            foreach ($subjects as $subject) {
                if (!empty($subject->id_hocphan)) {
                    $subjectIds[] = (int)$subject->id_hocphan;
                }

                foreach (json_decode($subject->sessions_json ?: '[]', true) ?: [] as $session) {
                    foreach (($session['comps'] ?? $session['items'] ?? []) as $item) {
                        $type = strtolower((string)($item['type'] ?? ''));
                        $sourceId = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                        if (!$sourceId) {
                            continue;
                        }

                        if (in_array($type, ['video', 'audio', 'scorm', 'xapi', 'bg'], true)) {
                            $lessonIds[] = $sourceId;
                        } elseif (in_array($type, ['doc', 'document', 'pdf', 'ppt', 'word', 'excel', 'file', 'flashcard'], true)) {
                            $documentIds[] = $sourceId;
                        }
                    }
                }
            }
        }

        return [
            'classIds' => array_values(array_unique($classIds)),
            'programIds' => array_values(array_unique($programIds)),
            'subjectIds' => array_values(array_unique(array_filter($subjectIds))),
            'lessonIds' => array_values(array_unique(array_filter($lessonIds))),
            'documentIds' => array_values(array_unique(array_filter($documentIds))),
        ];
    }

    /**
     * Get lessons available to the student.
     *
     * @param array $scope
     *
     * @return Collection
     */
    private function getStudentLessons(array $scope): Collection
    {
        if (empty($scope['classIds']) && empty($scope['programIds']) && empty($scope['subjectIds']) && empty($scope['lessonIds'])) {
            return collect();
        }

        $hasClassId = Schema::hasColumn('table_center_baigiang', 'center_lhp_id');
        $hasProgramId = Schema::hasColumn('table_center_baigiang', 'program_id');
        $hasSubjectId = Schema::hasColumn('table_center_baigiang', 'monhoc_id');
        $canFilter = ($hasClassId && !empty($scope['classIds']))
            || ($hasProgramId && !empty($scope['programIds']))
            || ($hasSubjectId && !empty($scope['subjectIds']))
            || !empty($scope['lessonIds']);

        if (!$canFilter) {
            return collect();
        }

        return DB::table('table_center_baigiang AS bg')
            ->leftJoin('table_center_monhoc AS m', 'bg.monhoc_id', '=', 'm.id')
            ->select('bg.*', 'm.ten_monhoc')
            ->where('bg.is_active', 1)
            ->where(function ($query) use ($scope, $hasClassId, $hasProgramId, $hasSubjectId) {
                if ($hasClassId && !empty($scope['classIds'])) {
                    $query->orWhereIn('bg.center_lhp_id', $scope['classIds']);
                }

                if ($hasProgramId && !empty($scope['programIds'])) {
                    $query->orWhereIn('bg.program_id', $scope['programIds']);
                }

                if ($hasSubjectId && !empty($scope['subjectIds'])) {
                    $query->orWhereIn('bg.monhoc_id', $scope['subjectIds']);
                }

                if (!empty($scope['lessonIds'])) {
                    $query->orWhereIn('bg.id', $scope['lessonIds']);
                }
            })
            ->orderBy('bg.id', 'desc')
            ->get();
    }

    /**
     * Get documents available to the student.
     *
     * @param array $scope
     *
     * @return Collection
     */
    private function getStudentDocuments(array $scope): Collection
    {
        if (empty($scope['programIds']) && empty($scope['subjectIds']) && empty($scope['documentIds'])) {
            return collect();
        }

        $hasProgramId = Schema::hasColumn('table_center_tailieu', 'program_id');
        $hasSubjectId = Schema::hasColumn('table_center_tailieu', 'monhoc_id');
        $canFilter = ($hasProgramId && !empty($scope['programIds']))
            || ($hasSubjectId && !empty($scope['subjectIds']))
            || !empty($scope['documentIds']);

        if (!$canFilter) {
            return collect();
        }

        return DB::table('table_center_tailieu AS tl')
            ->select('tl.*', 'tl.file_path AS file_url')
            ->where(function ($query) use ($scope, $hasProgramId, $hasSubjectId) {
                if (($hasProgramId && !empty($scope['programIds'])) || ($hasSubjectId && !empty($scope['subjectIds']))) {
                    $query->where(function ($publicQuery) use ($scope, $hasProgramId, $hasSubjectId) {
                        $publicQuery->where('tl.is_public', 1)
                            ->where(function ($scopeQuery) use ($scope, $hasProgramId, $hasSubjectId) {
                                if ($hasProgramId && !empty($scope['programIds'])) {
                                    $scopeQuery->orWhereIn('tl.program_id', $scope['programIds']);
                                }

                                if ($hasSubjectId && !empty($scope['subjectIds'])) {
                                    $scopeQuery->orWhereIn('tl.monhoc_id', $scope['subjectIds']);
                                }
                            });
                    });
                }

                if (!empty($scope['documentIds'])) {
                    $query->orWhereIn('tl.id', $scope['documentIds']);
                }
            })
            ->orderBy('tl.created_at', 'desc')
            ->get();
    }

    /**
     * Group available lessons by subject.
     *
     * @param Collection $lessons
     *
     * @return Collection
     */
    private function getStudentSubjects(Collection $lessons): Collection
    {
        $subjectIds = $lessons->pluck('monhoc_id')->filter()->unique()->values()->all();

        if (empty($subjectIds)) {
            return collect();
        }

        $lessonsBySubject = $lessons->filter(fn ($l) => !empty($l->monhoc_id))->groupBy('monhoc_id');

        return DB::table('table_center_monhoc')
            ->whereIn('id', $subjectIds)
            ->where('is_active', 1)
            ->orderBy('ten_monhoc')
            ->get()
            ->map(function ($subject) use ($lessonsBySubject) {
                $subjectLessons = $lessonsBySubject->get($subject->id, collect())->sortBy('id')->values();
                $subject->lesson_count = $subjectLessons->count();
                $subject->lessons = $subjectLessons->all();

                return $subject;
            })
            ->filter(fn ($subject) => $subject->lesson_count > 0)
            ->values();
    }
}
