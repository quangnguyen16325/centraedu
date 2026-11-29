<?php

namespace App\Services\Center;

use App\Repository\Center\CenterFrontendRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Throwable;

class CenterFrontendProgramSessionService
{
    public function __construct(
        private readonly ProgramContactService $programContactService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramVersionService $programVersionService,
        private readonly CenterFrontendRepository $repository,
        private readonly ProgramReviewService $reviewService
    ) {
    }

    /**
     * Get data for program detail page.
     *
     * @param int $id
     * @param int|null $fromCourseId
     *
     * @return array|null
     */
    public function getProgramDetailData(int $id, ?int $fromCourseId): ?array
    {
        $program = $this->repository->getPublicProgramById($id);

        if (!$program) {
            return null;
        }

        $returnCourse = null;
        $lessonGroups = collect();
        $demoGroup = null;
        $demoLesson = null;
        $primaryClass = null;
        $programSessionGroups = collect();
        $canPreviewProgram = !$fromCourseId;

        $hocphans = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS hp', 'ph.id_hocphan', '=', 'hp.id')
            ->where('ph.program_id', $id)
            ->orderBy('ph.thu_tu')
            ->select(
                'hp.id',
                'hp.ma_monhoc AS mahocphan',
                'hp.ten_monhoc AS tenhocphan',
                'ph.bat_buoc',
                DB::raw('COALESCE(ph.sessions_json, hp.sessions_json) as sessions_json')
            )
            ->get();

        $programSessionGroups = $hocphans->flatMap(function ($hocphan) {
            $sessions = json_decode($hocphan->sessions_json ?: '[]', true) ?: [];

            return collect($sessions)->values()->map(function ($session, $index) use ($hocphan) {
                $items = collect($session['comps'] ?? $session['items'] ?? [])->values()->map(function ($item, $itemIndex) {
                    return (object)[
                        'title' => $item['ten'] ?? $item['name'] ?? 'Nội dung #' . ($itemIndex + 1),
                        'content_type' => $item['type'] ?? 'doc',
                        'content_url' => $item['url'] ?? null,
                        'duration_minutes' => $item['duration_minutes'] ?? $item['duration'] ?? null,
                        'cho_phep_xem_truoc' => !empty($item['cho_phep_xem_truoc']),
                    ];
                });

                return (object)[
                    'subject_code' => $hocphan->mahocphan,
                    'subject_name' => $hocphan->tenhocphan,
                    'title' => $session['ten'] ?? $session['name'] ?? 'Buổi ' . ($index + 1),
                    'lessons' => $items,
                    'is_demo' => false,
                ];
            });
        })->values()->map(function ($group, $index) {
            $group->display_title = 'Buổi ' . ($index + 1);

            return $group;
        });

        if ($fromCourseId) {
            $returnCourse = DB::table('table_center_khoa_hoc')
                ->where('id', $fromCourseId)
                ->whereNull('deleted_at')
                ->first();

            if ($returnCourse) {
                $courseUsesProgram = ((int)($returnCourse->program_id ?? 0) === $id)
                    || DB::table('table_center_khoa_hoc_program')
                        ->where('khoa_hoc_id', $returnCourse->id)
                        ->where('program_id', $id)
                        ->exists()
                    || DB::table('table_center_lophocphan')
                        ->where('khoa_hoc_id', $returnCourse->id)
                        ->where('program_id', $id)
                        ->whereNull('deleted_at')
                        ->exists();

                if (!$courseUsesProgram) {
                    $returnCourse = null;
                }
            }

            if ($returnCourse) {
                $courseProgramIds = $this->getOrderedCourseProgramIds($returnCourse);
                $canPreviewProgram = $courseProgramIds->isNotEmpty() && $courseProgramIds->first() === $id;
                $primaryClass = DB::table('table_center_lophocphan')
                    ->where('khoa_hoc_id', $returnCourse->id)
                    ->where('program_id', $id)
                    ->whereNull('deleted_at')
                    ->orderBy('id')
                    ->first(['id', 'id_hocphan']);

                if (!$primaryClass) {
                    $primaryClass = DB::table('table_center_lophocphan')
                        ->where('khoa_hoc_id', $returnCourse->id)
                        ->whereNull('deleted_at')
                        ->orderBy('id')
                        ->first(['id', 'id_hocphan']);
                }

                if ($primaryClass) {
                    $courseLessons = DB::table('table_center_lesson_contents as lc')
                        ->leftJoin('table_center_lesson_chapters as ch', 'ch.id', '=', 'lc.chapter_id')
                        ->where('lc.center_lhp_id', $primaryClass->id)
                        ->where('lc.is_active', 1)
                        ->select('lc.*', 'ch.title as chapter_title', 'ch.sort_order as chapter_sort_order')
                        ->orderBy('ch.sort_order')
                        ->orderBy('lc.sort_order')
                        ->orderBy('lc.id')
                        ->get();

                    $lessonGroups = $courseLessons
                        ->groupBy(fn ($lesson) => $lesson->chapter_id ?: 'lesson-' . $lesson->id)
                        ->values()
                        ->map(function ($items, $index) use ($canPreviewProgram) {
                            $first = $items->first();

                            return (object)[
                                'title' => $first->chapter_title ?: 'Buổi ' . ($index + 1),
                                'lessons' => $items->values(),
                                'is_demo' => $canPreviewProgram && $items->contains(fn ($lesson) => !empty($lesson->cho_phep_xem_truoc)),
                            ];
                        });

                    $demoGroup = $lessonGroups->firstWhere('is_demo', true);
                    $demoLesson = $demoGroup
                        ? $demoGroup->lessons->first(fn ($lesson) => !empty($lesson->cho_phep_xem_truoc))
                        : null;
                }
            }
        }

        if ($programSessionGroups->isNotEmpty()) {
            $programSessionGroups = $programSessionGroups->map(function ($group) use ($canPreviewProgram) {
                $group->is_demo = $canPreviewProgram && collect($group->lessons ?? [])->contains(fn ($lesson) => !empty($lesson->cho_phep_xem_truoc));

                return $group;
            });
        }

        if (!$demoGroup && $programSessionGroups->isNotEmpty()) {
            $demoGroup = $programSessionGroups->firstWhere('is_demo', true);
            $demoLesson = $demoGroup
                ? $demoGroup->lessons->first(fn ($lesson) => !empty($lesson->cho_phep_xem_truoc))
                : null;
        }

        $courses = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_khoa_hoc_program as kp', function ($join) use ($id) {
                $join->on('kp.khoa_hoc_id', '=', 'kh.id')
                    ->where('kp.program_id', '=', $id);
            })
            ->whereNull('kh.deleted_at')
            ->where(function ($query) use ($id) {
                $query->where('kh.program_id', $id)
                    ->orWhereNotNull('kp.program_id');
            })
            ->select('kh.*')
            ->distinct()
            ->orderByDesc('kh.ngay_bat_dau')
            ->get();

        $courses = $this->attachProgramCourseCounts($courses);

        $curriculumQuery = DB::table('table_hocphan_noidung')->where('trangthai', 1);

        if ($primaryClass) {
            $curriculumQuery->where(function ($query) use ($primaryClass) {
                $query->where('id_lhp', (string)$primaryClass->id);

                if (!empty($primaryClass->id_hocphan)) {
                    $query->orWhere('id_hocphan', $primaryClass->id_hocphan);
                }
            });
        } else {
            $programHocPhanIds = DB::table('table_center_program_hocphan')
                ->where('program_id', $id)
                ->pluck('id_hocphan');

            if ($programHocPhanIds->isNotEmpty()) {
                $curriculumQuery->whereIn('id_hocphan', $programHocPhanIds);
            }
        }

        $curriculumQuery->orderBy('buoi');

        if (Schema::hasColumn('table_hocphan_noidung', 'thu_tu')) {
            $curriculumQuery->orderBy('thu_tu');
        }
        $curriculum = $curriculumQuery
            ->orderBy('id')
            ->limit(20)
            ->get();

        $program->total_students = DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->where('lhp.program_id', $id)
            ->distinct('sv.masv')->count('sv.masv');
        $program->total_classes = DB::table('table_center_lophocphan')
            ->where('program_id', $id)->whereNull('deleted_at')->count();

        $reviews = $this->reviewService->getReviewsByProgramId($id);
        $program->rating = count($reviews) > 0 ? round(collect($reviews)->avg('rating'), 1) : 0;
        $program->review_count = count($reviews);

        $ratingDist = $this->reviewService->getRatingDistribution($reviews);
        $contactData = $this->programContactService->getContactDetailData($id);
        $versionData = ['programCurrentRevisionNumber' => $this->programVersionService->getCurrentRevisionNumber($program)];
        $faqData = $this->programFaqService->getFaqDetailData($id);

        $course = DB::table('table_center_khoa_hoc')->where('program_id', $id)->first();
        $khoaHocId = $course ? $course->id : null;
        $myProgramReview = null;

        if ($khoaHocId) {
            $currentLeadId = session('center_lead_id');
            $currentMasv = session('masv') ?? session('user');

            if ($currentLeadId || $currentMasv) {
                $q = DB::table('table_center_reviews')->where('khoa_hoc_id', $khoaHocId);

                if ($currentLeadId) {
                    $q->where('lead_id', $currentLeadId);
                } else {
                    $q->where('masv', $currentMasv);
                }
                $myProgramReview = $q->first();
            }
        }

        return array_merge(
            compact(
                'program', 'courses', 'curriculum', 'reviews', 'ratingDist',
                'returnCourse', 'lessonGroups', 'programSessionGroups', 'demoGroup', 'demoLesson',
                'myProgramReview'
            ),
            $contactData,
            $versionData,
            $faqData
        );
    }

    /**
     * Get program reviews API payload.
     *
     * @param int $id
     *
     * @return array
     */
    public function getProgramReviewsApiData(int $id): array
    {
        $reviews = $this->reviewService->getReviewsByProgramId($id);
        $avg = count($reviews) > 0 ? round(collect($reviews)->avg('rating'), 1) : 0;

        return [
            'success' => true,
            'data' => $reviews,
            'summary' => [
                'rating' => $avg,
                'count' => count($reviews),
                'distribution' => $this->reviewService->getRatingDistribution($reviews),
            ],
        ];
    }

    /**
     * Get ordered course program IDs.
     *
     * @param object $course
     * @param object|null $classes
     *
     * @return Collection
     */
    public function getOrderedCourseProgramIds(object $course, $classes = null)
    {
        $storedProgramIds = $this->extractProgramIdsFromCourse($course)
            ->map(fn ($programId) => (int)$programId)
            ->filter()
            ->values();
        $classProgramIds = $classes
            ? $classes->pluck('program_id')
            : DB::table('table_center_lophocphan')
                ->where('khoa_hoc_id', $course->id)
                ->whereNull('deleted_at')
                ->orderBy('id')
                ->pluck('program_id');
        $classProgramIds = $classProgramIds
            ->map(fn ($programId) => (int)$programId)
            ->filter()
            ->unique()
            ->values();
        $pivotProgramIds = DB::table('table_center_khoa_hoc_program')
            ->where('khoa_hoc_id', $course->id)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->pluck('program_id')
            ->map(fn ($programId) => (int)$programId)
            ->filter()
            ->values();

        if ($storedProgramIds->isNotEmpty()) {
            return $storedProgramIds;
        }

        if ($pivotProgramIds->isNotEmpty()) {
            return $pivotProgramIds
                ->unique()
                ->values();
        }

        return $classProgramIds
            ->unique()
            ->values();
    }

    /**
     * Extract program IDs from course.
     *
     * @param object $course
     *
     * @return Collection
     */
    public function extractProgramIdsFromCourse(object $course)
    {
        if (empty($course->program_id)) {
            return collect();
        }

        $decoded = json_decode($course->program_id, true);
        $items = JSON_ERROR_NONE === json_last_error() && is_array($decoded)
            ? $decoded
            : [$course->program_id];

        return collect($items)
            ->map(fn ($item) => is_array($item) ? ($item['id'] ?? null) : $item)
            ->filter()
            ->values();
    }

    /**
     * Build program session groups.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function buildProgramSessionGroups(int $programId)
    {
        $allBaigiang = DB::table('table_center_baigiang')->get()->keyBy('id');
        $allBaitap = $this->repository->getHomeworksForProgramSessions()->keyBy('id');
        $allDethi = DB::table('table_center_de_thi')->get()->keyBy('id');
        $allCenterExams = DB::table('table_center_exam')->get()->keyBy('id');
        $allTailieu = DB::table('table_center_tailieu')->get()->keyBy('id');
        $hocphans = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS hp', 'ph.id_hocphan', '=', 'hp.id')
            ->where('ph.program_id', $programId)
            ->orderBy('ph.thu_tu')
            ->select(
                'hp.id',
                'hp.ma_monhoc AS mahocphan',
                'hp.ten_monhoc AS tenhocphan',
                'ph.bat_buoc',
                DB::raw('COALESCE(ph.sessions_json, hp.sessions_json) as sessions_json')
            )
            ->get();

        return $hocphans->flatMap(function ($hocphan) use ($allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu) {
            $sessions = json_decode($hocphan->sessions_json ?: '[]', true) ?: [];

            return collect($sessions)->values()->map(function ($session, $index) use ($hocphan, $allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu) {
                $items = collect($session['comps'] ?? $session['items'] ?? [])->values()->map(function ($item, $itemIndex) use ($allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu) {
                    $content = [
                        'title' => $item['ten'] ?? $item['name'] ?? 'Nội dung #' . ($itemIndex + 1),
                        'content_type' => $item['type'] ?? 'doc',
                        'content_url' => $item['url'] ?? null,
                        'content_body' => $item['content'] ?? $item['body'] ?? $item['description'] ?? '',
                        'source_id' => $item['source_id'] ?? $item['sourceId'] ?? null,
                        'duration_minutes' => $item['duration_minutes'] ?? $item['duration'] ?? null,
                        'cho_phep_xem_truoc' => !empty($item['cho_phep_xem_truoc']),
                    ];

                    return (object)$this->enrichProgramSessionItem($content, $allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu);
                });

                return (object)[
                    'subject_code' => $hocphan->mahocphan,
                    'subject_name' => $hocphan->tenhocphan,
                    'title' => $session['ten'] ?? $session['name'] ?? 'Buổi ' . ($index + 1),
                    'lessons' => $items,
                    'is_demo' => false,
                ];
            });
        })->values()->map(function ($group, $index) {
            $group->display_title = 'Buổi ' . ($index + 1);
            $group->title = trim($group->display_title . ' ' . ($group->subject_code ?? '') . ' ' . ($group->subject_name ?? ''));

            return $group;
        });
    }

    /**
     * Enrich program session item with related data.
     *
     * @param array $item
     * @param Collection $allBaigiang
     * @param Collection $allBaitap
     * @param Collection $allDethi
     * @param Collection $allCenterExams
     * @param Collection $allTailieu
     *
     * @return array
     */
    public function enrichProgramSessionItem(array $item, $allBaigiang, $allBaitap, $allDethi, $allCenterExams, $allTailieu): array
    {
        $sourceId = $item['source_id'];

        if ('undefined' === $sourceId) {
            $sourceId = null;
        }

        if (in_array($item['content_type'], ['bg', 'video', 'audio', 'scorm', 'xapi'], true)) {
            $lesson = $allBaigiang->get($sourceId);

            if ($lesson) {
                $item['title'] = $item['title'] ?: ($lesson->ten ?? '');
                $item['content_type'] = $lesson->loai ?: $item['content_type'];
                $item['source_id'] = $lesson->id;
                $item['content_url'] = in_array($item['content_type'], ['scorm', 'xapi'], true)
                    ? url('/admincp/center/scorm/player/' . $lesson->id . '?preview=1')
                    : $this->resolveLecturePlaybackUrl($lesson);
                $item['content_body'] = $item['content_body'] ?: ($lesson->mo_ta ?? '');
            }
        } elseif (in_array($item['content_type'], ['hw', 'homework'], true)) {
            $homework = $allBaitap->get($sourceId);
            $item['content_type'] = 'homework';

            if ($homework) {
                $item['title'] = $item['title'] ?: ($homework->ten ?? '');
                $item['content_body'] = $item['content_body'] ?: ($homework->mo_ta ?? $homework->noi_dung ?? '');
            }
        } elseif (in_array($item['content_type'], ['test', 'quiz', 'exam', 'center_exam'])) {
            if ('center_exam' === $item['content_type']) {
                $exam = $allCenterExams->get($sourceId);

                if ($exam) {
                    $item['title'] = $item['title'] ?: ($exam->title ?? '');
                    $item['content_body'] = $item['content_body'] ?: ($exam->description ?? '');
                }
            } else {
                $quiz = $allDethi->get($sourceId);

                if ($quiz) {
                    $item['title'] = $item['title'] ?: ($quiz->ten ?? '');
                    $item['content_body'] = $item['content_body'] ?: ($quiz->mo_ta ?? '');
                }
            }

            if ('center_exam' !== $item['content_type']) {
                $item['content_type'] = 'quiz';
            }
        } elseif ('doc' === $item['content_type']) {
            $document = $allTailieu->get((int)$sourceId);

            if ($document) {
                $item['title'] = $item['title'] ?: ($document->ten ?? '');
                $item['content_url'] = $item['content_url'] ?: $this->resolveDocumentPlaybackUrl($document);
                $item['content_body'] = $item['content_body'] ?: ($document->mo_ta ?? '');
            }
        }

        return $item;
    }

    /**
     * Attach class and student counts to program courses using batched queries.
     *
     * @param Collection $courses
     *
     * @return Collection
     */
    private function attachProgramCourseCounts(Collection $courses): Collection
    {
        $courseIds = $courses->pluck('id')->map(fn ($cid) => (int)$cid)->all();

        if (empty($courseIds)) {
            return $courses;
        }

        $classCounts = DB::table('table_center_lophocphan')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->whereNull('deleted_at')
            ->select('khoa_hoc_id', DB::raw('COUNT(*) as total'))
            ->groupBy('khoa_hoc_id')
            ->pluck('total', 'khoa_hoc_id');

        $studentCounts = DB::table('table_center_sv_lophocphan as sv')
            ->join('table_center_lophocphan as lhp', 'lhp.id', '=', 'sv.center_lhp_id')
            ->whereIn('lhp.khoa_hoc_id', $courseIds)
            ->select('lhp.khoa_hoc_id', DB::raw('COUNT(*) as total'))
            ->groupBy('lhp.khoa_hoc_id')
            ->pluck('total', 'lhp.khoa_hoc_id');

        foreach ($courses as $c) {
            $c->class_count = (int)($classCounts[$c->id] ?? 0);
            $c->student_count = (int)($studentCounts[$c->id] ?? 0);
        }

        return $courses;
    }

    /**
     * Resolve playback URL for a document.
     *
     * @param object $document
     *
     * @return string
     */
    private function resolveDocumentPlaybackUrl(object $document): string
    {
        if (!empty($document->file_path)) {
            return $this->resolveStorageUrl($document->file_path);
        }

        if (!empty($document->file_name)) {
            return $this->resolveStorageUrl('center_tailieu/' . ltrim($document->file_name, '/'));
        }

        return '';
    }

    /**
     * Resolve playback URL for a lecture.
     *
     * @param object $lecture
     *
     * @return string
     */
    private function resolveLecturePlaybackUrl(object $lecture): string
    {
        if (in_array(($lecture->storage_type ?? 'public'), ['r2_protected', 'r2'])) {
            $r2Key = $lecture->r2_key ?? $lecture->file_path ?? '';

            if (empty($r2Key)) {
                return '';
            }

            try {
                /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
                $disk = Storage::disk('r2');

                return $disk->temporaryUrl($r2Key, now()->addMinutes(30));
            } catch (Throwable $e) {
                return '';
            }
        }

        return $this->resolveStorageUrl($lecture->url ?? $lecture->file_path ?? '');
    }

    /**
     * Resolve general storage URL.
     *
     * @param string|null $filePath
     *
     * @return string
     */
    private function resolveStorageUrl(?string $filePath): string
    {
        if (empty($filePath)) {
            return '';
        }

        if (str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://')) {
            return $filePath;
        }

        $filePath = ltrim($filePath, '/');

        if (str_starts_with($filePath, 'storage/')) {
            return asset($filePath);
        }

        return asset('storage/' . $filePath);
    }
}
