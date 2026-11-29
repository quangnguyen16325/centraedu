<?php

namespace App\Handler\Center\LopHoc;

use App\Repository\Center\CenterClassRepository;
use App\Services\Center\ClassContentSnapshotService;
use App\Services\Center\CenterClassProgramScheduleService;
use App\Services\Center\VideoDurationService;
use App\Validators\Request\CenterClassContentSnapshotValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class LessonChapterHandler
{
    /**
     * Create a lesson chapter handler.
     *
     * @param CenterClassRepository $classRepository
     * @param ClassContentSnapshotService $classContentSnapshotService
     * @param CenterClassContentSnapshotValidator $classContentSnapshotValidator
     * @param CenterClassProgramScheduleService $programScheduleService
     * @param VideoDurationService $videoDurationService
     *
     * @return void
     */
    public function __construct(
        private readonly CenterClassRepository $classRepository,
        private readonly ClassContentSnapshotService $classContentSnapshotService,
        private readonly CenterClassContentSnapshotValidator $classContentSnapshotValidator,
        private readonly CenterClassProgramScheduleService $programScheduleService,
        private readonly VideoDurationService $videoDurationService
    ) {
    }

    /**
     * Create an independent homework copy for class editing.
     *
     * @param int $sourceId
     * @param int $classId
     * @param Request $request
     *
     * @return array|null
     */
    public function copyHomeworkForClass(int $sourceId, int $classId, Request $request): ?array
    {
        $position = $this->classContentSnapshotValidator->validate($request);

        return $this->classContentSnapshotService->createHomework(
            $sourceId,
            $classId,
            $position,
            (string)(session('emailtrungtam') ?: session('email'))
        );
    }

    /**
     * Create an independent exam copy for class editing.
     *
     * @param int $sourceId
     * @param int $classId
     * @param Request $request
     *
     * @return array|null
     */
    public function copyExamForClass(int $sourceId, int $classId, Request $request): ?array
    {
        $position = $this->classContentSnapshotValidator->validate($request);

        return $this->classContentSnapshotService->createExam(
            $sourceId,
            $classId,
            $position,
            (string)(session('emailtrungtam') ?: session('email'))
        );
    }

    /**
     * Get all chapters for a class, each containing their lessons.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getChapteredCurriculum(int $lhpId): Collection
    {
        $programCurriculum = $this->getProgramSubjectCurriculum($lhpId);

        if ($programCurriculum->isNotEmpty()) {
            $schedule = $this->programScheduleService->getDisplay($lhpId);
            $scheduleGroups = collect($schedule['groups'] ?? [])->keyBy('key');

            foreach ($programCurriculum as $chapter) {
                $key = ($chapter->program_id ?? 0) . ':' . ($chapter->subject_id ?? 0)
                    . ':' . ((int)$chapter->sort_order - 1);
                $scheduleGroup = $scheduleGroups->get($key, []);
                $chapter->online_session = $schedule['by_key'][$key] ?? null;
                $chapter->online_sessions = $schedule['by_key_sessions'][$key] ?? [];
                $chapter->schedule_date = $scheduleGroup['schedule_date'] ?? null;
                $chapter->schedule_date_label = $scheduleGroup['schedule_date_label'] ?? null;
                foreach ($chapter->lessons as $contentIndex => $lesson) {
                    $lesson->session_date = $scheduleGroup['contents'][$contentIndex]['schedule_date'] ?? null;
                    $lesson->session_date_label = $scheduleGroup['contents'][$contentIndex]['schedule_date_label'] ?? null;
                }
            }

            return $programCurriculum;
        }

        $classContext = $this->classRepository->findClassProgramContext($lhpId);

        if ($classContext && null !== $classContext->curriculum_override_json) {
            return collect();
        }

        $chapters = DB::table('table_center_lesson_chapters')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $lessons = DB::table('table_center_lesson_contents as lc')
            ->leftJoin('table_center_baigiang as bg', 'lc.baigiang_id', '=', 'bg.id')
            ->where('lc.center_lhp_id', $lhpId)
            ->where('lc.is_active', 1)
            ->orderBy('lc.sort_order')
            ->orderBy('lc.id')
            ->select('lc.*', 'bg.ten as baigiang_ten', 'bg.loai as baigiang_loai', 'bg.storage_type as baigiang_storage_type')
            ->get()
            ->groupBy('chapter_id');

        foreach ($chapters as $ch) {
            $ch->lessons = $lessons->get($ch->id, collect());
        }

        // Lessons with no chapter — append as ungrouped fallback
        $ungrouped = $lessons->get(null, collect());
        if ($ungrouped->isNotEmpty()) {
            $virtual = (object) [
                'id' => null,
                'title' => 'Nội dung học',
                'sort_order' => 9999,
                'lessons' => $ungrouped,
            ];
            $chapters->push($virtual);
        }

        if ($chapters->isEmpty() && $ungrouped->isEmpty()) {
            $lhp = DB::table('table_center_lophocphan')->find($lhpId);
            if ($lhp) {
                $programConfigs = [];
                if (!empty($lhp->programs_json)) {
                    $arr = json_decode($lhp->programs_json, true) ?? [];
                    usort($arr, function($a, $b) {
                        return ($a['thu_tu'] ?? 0) <=> ($b['thu_tu'] ?? 0);
                    });
                    foreach ($arr as $p) {
                        if (isset($p['id'])) {
                            $programConfigs[] = $p['id'];
                        }
                    }
                } elseif ($lhp->program_id) {
                    $programConfigs[] = $lhp->program_id;
                }

                if (!empty($programConfigs)) {
                    $sessionCounter = 1;
                    $subjectsByProgram = $this->classRepository->getProgramFallbackSubjects($programConfigs);

                    foreach ($programConfigs as $pId) {
                        $program = DB::table('table_center_program')->where('id', $pId)->first();
                        $programName = $program ? $program->ten : '';
                        $programHocphans = $subjectsByProgram->get($pId, collect());

                        foreach ($programHocphans as $ph) {
                            $sessions = json_decode($ph->sessions_json ?: '[]', true);

                            if (!is_array($sessions)) {
                                $sessions = [['title' => 'Buổi 1', 'comps' => []]];
                            }
                            if (is_array($sessions)) {
                                foreach ($sessions as $session) {
                                    $virtualLessons = [];
                                    if (isset($session['comps']) && is_array($session['comps'])) {
                                        foreach ($session['comps'] as $item) {
                                            $virtualLessons[] = (object) [
                                                'id' => null,
                                                'title' => $item['name'] ?? 'Bài học',
                                                'content_type' => $item['type'] ?? 'text',
                                                'duration_seconds' => 0,
                                                'baigiang_id' => $item['sourceId'] ?? null,
                                                'source_id' => $item['sourceId'] ?? null,
                                                'cloud_url' => $item['cloudUrl'] ?? null,
                                                'cho_phep_xem_truoc' => !empty($item['cho_phep_xem_truoc']),
                                            ];
                                        }
                                    }
                                    
                                    $origTitle = trim($session['title'] ?? '');
                                
                                    if (preg_match('/^Buổi\s*\d+(.*)$/iu', $origTitle, $matches)) {
                                        $newTitle = 'Buổi ' . $sessionCounter . $matches[1];
                                    } else {
                                        $newTitle = 'Buổi ' . $sessionCounter . ($origTitle ? ': ' . $origTitle : '');
                                    }

                                    $chapters->push((object) [
                                        'id' => null,
                                        'title' => $newTitle,
                                        'sort_order' => 9999,
                                        'lessons' => collect($virtualLessons),
                                        'is_virtual' => true,
                                        'program_id' => (int) $pId,
                                        'subject_id' => (int) $ph->id_hocphan,
                                        'program_name' => $programName,
                                        'subject_name' => $ph->ten_monhoc,
                                        'giao_trinh_files' => $ph->giao_trinh_files ?? '',
                                    ]);
                                    
                                    $sessionCounter++;
                                }
                            }
                        }

                        if ($programName) {
                            $standaloneExams = DB::table('table_center_program_exam AS pe')
                                ->join('table_center_de_thi AS dt', 'pe.exam_id', '=', 'dt.id')
                                ->where('pe.program_id', $pId)
                                ->select('dt.*')
                                ->get();

                            $virtualExamLessons = [];
                            foreach ($standaloneExams as $st) {
                                $virtualExamLessons[] = (object) [
                                    'id' => null,
                                    'title' => $st->ten ?? $st->title ?? 'Bài thi',
                                    'content_type' => 'center_exam',
                                    'duration_seconds' => (int)($st->duration_minutes ?? $st->thoi_gian_phut ?? $st->duration ?? 0) * 60,
                                    'baigiang_id' => $st->id ?? null,
                                ];
                            }

                            $examChapterTitle = 'Bài thi chương trình ' . $programName;
                            if (stripos($programName, 'chương trình') !== false || stripos($programName, 'chuong trinh') !== false) {
                                $examChapterTitle = 'Bài thi ' . mb_strtolower($programName, 'UTF-8');
                            }

                            $chapters->push((object) [
                                'id' => null,
                                'title' => $examChapterTitle,
                                'sort_order' => 9999,
                                'lessons' => collect($virtualExamLessons),
                                'is_virtual' => true,
                                'program_id' => (int) $pId,
                                'subject_id' => 0,
                                'program_name' => $programName,
                                'subject_name' => 'Bài thi',
                            ]);
                        }
                    }
                }
            }
        }

        return $chapters;
    }

    /**
     * Edit one content item while retaining its lesson and schedule.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function editProgramContent(Request $request, int $lhpId): void
    {
        $data = $this->classContentSnapshotValidator->validateEdit($request);
        [$programId, $subjectId, $lessonIndex] = array_map('intval', explode(':', $data['group_key']));
        $result = $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($data, $programId, $subjectId, $lessonIndex): array {
                foreach ($snapshot['subjects'] ?? [] as $index => $subject) {
                    if ((int)$subject['program_id'] !== $programId || (int)$subject['subject_id'] !== $subjectId) {
                        continue;
                    }

                    $lesson = $subject['sessions'][$lessonIndex] ?? [];
                    $field = array_key_exists('comps', $lesson) ? 'comps' : 'items';
                    $items = $lesson[$field] ?? [];
                    $item = $items[$data['item_index']] ?? null;

                    if (!is_array($item) || !hash_equals(hash('sha256', json_encode($item)), $data['fingerprint'])) {
                        break;
                    }

                    if ('remove' === $data['operation']) {
                        unset($items[$data['item_index']]);
                    } else {
                        $name = trim($data['name']);

                        if ('' === $name || $name === ($item['name'] ?? $item['title'] ?? $item['ten'] ?? 'Nội dung học')) {
                            throw ValidationException::withMessages(['name' => 'Vui lòng nhập tên mới, không để trống.']);
                        }

                        $items[$data['item_index']]['name'] = $name;
                    }

                    $snapshot['subjects'][$index]['sessions'][$lessonIndex][$field] = array_values($items);

                    return $snapshot;
                }

                throw ValidationException::withMessages(['content' => 'Nội dung đã thay đổi. Vui lòng tải lại danh sách trước khi sửa.']);
            }
        );

        if (null === $result) {
            throw ValidationException::withMessages(['content' => 'Lớp học không còn tồn tại.']);
        }
    }

    /**
     * Update the class-scoped curriculum from the class editor.
     *
     * @param int $lhpId
     * @param array $subjects
     *
     * @return void
     */
    public function updateProgramSubjectSessions(int $lhpId, array $subjects): void
    {
        $components = collect($subjects)->filter(fn (mixed $value): bool => is_array($value))->flatMap(fn (array $subject): array => $subject['sessions'] ?? [])
            ->filter(fn (mixed $value): bool => is_array($value))->flatMap(fn (array $session): array => $session['comps'] ?? [])->filter(fn (mixed $value): bool => is_array($value))->all();
        $this->videoDurationService->validateClassComponents($lhpId, $components);
        $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($subjects, $lhpId): array {
                $allowedProgramIds = array_map('intval', $snapshot['program_ids'] ?? []);
                $existingSubjects = collect($snapshot['subjects'] ?? [])->keyBy(
                    fn (array $subject): string => (int)$subject['program_id'] . '-' . (int)$subject['subject_id']
                );
                $normalizedSubjects = [];
                $replacementExams = [];
                $examPrograms = [];

                foreach ($subjects as $order => $subject) {
                    if (!is_array($subject)) {
                        continue;
                    }

                    $programId = (int)($subject['program_id'] ?? 0);
                    $subjectId = (int)($subject['subject_id'] ?? 0);

                    if (!$programId || !in_array($programId, $allowedProgramIds, true)) {
                        continue;
                    }

                    if (0 === $subjectId) {
                        $examPrograms[] = $programId;

                        foreach ($this->extractExamIds($subject['sessions'] ?? []) as $examOrder => $examId) {
                            $replacementExams[] = [
                                'program_id' => $programId,
                                'exam_id' => $examId,
                                'sort_order' => $examOrder + 1,
                            ];
                        }

                        continue;
                    }

                    $existing = $existingSubjects->get($programId . '-' . $subjectId, []);
                    $materialFiles = array_key_exists('giao_trinh_files', $subject)
                        || array_key_exists('giao_trinh', $subject)
                        || array_key_exists('giao_trinh_add_lib', $subject)
                        ? $this->normalizeMaterialFiles($subject)
                        : ($existing['giao_trinh_files'] ?? []);

                    $normalizedSubjects[] = [
                        'program_id' => $programId,
                        'subject_id' => $subjectId,
                        'sort_order' => $order + 1,
                        'sessions' => $this->normalizeSessionsForStorage(
                            $subject['sessions'] ?? [],
                            $lhpId,
                            $existing['sessions'] ?? []
                        ),
                        'giao_trinh_files' => array_values($materialFiles),
                    ];
                }

                $snapshot['subjects'] = $normalizedSubjects;

                if (!empty($examPrograms)) {
                    $snapshot['exams'] = collect($snapshot['exams'] ?? [])
                        ->reject(fn (array $exam): bool => in_array((int)$exam['program_id'], $examPrograms, true))
                        ->concat($replacementExams)
                        ->values()
                        ->all();
                }

                return $snapshot;
            }
        );
    }

    /**
     * Get survey templates attached to the class curriculum.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getProgramSurveysForClass(int $lhpId): Collection
    {
        $snapshot = $this->classRepository->getClassCurriculumSnapshot($lhpId);

        if (!$snapshot) {
            return collect();
        }

        $assignments = collect($snapshot['surveys'] ?? [])->sortBy('sort_order')->values();
        $surveys = $this->classRepository->getCurriculumSurveys(
            $assignments->pluck('survey_id')->map(fn ($id): int => (int)$id)->all()
        );

        return $assignments
            ->map(function (array $assignment) use ($surveys): ?object {
                $survey = $surveys->get((int)$assignment['survey_id']);

                if (!$survey) {
                    return null;
                }

                return (object)[
                    'id' => (int)$survey->id,
                    'survey_id' => (int)$survey->id,
                    'tenmau' => $survey->tenmau,
                ];
            })
            ->filter()
            ->values();
    }

    /**
     * Attach an existing subject to the class curriculum.
     *
     * @param int $lhpId
     * @param int $subjectId
     *
     * @return array{success: bool, message?: string, program_id?: int}
     */
    public function attachSubjectToProgram(int $lhpId, int $subjectId): array
    {
        $subject = $this->classRepository->getCurriculumSubjects([$subjectId])->get($subjectId);

        if (!$subject) {
            return ['success' => false, 'message' => 'Không tìm thấy môn học.'];
        }

        $programId = 0;
        $snapshot = $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($subject, $subjectId, &$programId): array {
                $programId = (int)($snapshot['program_ids'][0] ?? 0);

                if (!$programId) {
                    return $snapshot;
                }

                $exists = collect($snapshot['subjects'] ?? [])->contains(
                    fn (array $item): bool => (int)$item['program_id'] === $programId
                        && (int)$item['subject_id'] === $subjectId
                );

                if ($exists) {
                    return $snapshot;
                }

                $sessions = json_decode((string)$subject->sessions_json, true);
                $snapshot['subjects'][] = [
                    'program_id' => $programId,
                    'subject_id' => $subjectId,
                    'sort_order' => collect($snapshot['subjects'] ?? [])->count() + 1,
                    'sessions' => is_array($sessions) ? $sessions : [],
                    'giao_trinh_files' => $this->normalizeMaterialFiles([
                        'giao_trinh_files' => $subject->giao_trinh_files,
                    ]),
                ];

                return $snapshot;
            }
        );

        if (!$snapshot) {
            return ['success' => false, 'message' => 'Không tìm thấy lớp học.'];
        }

        if (!$programId) {
            return ['success' => false, 'message' => 'Lớp học chưa gắn với chương trình đào tạo nào.'];
        }

        return ['success' => true, 'program_id' => $programId];
    }

    /**
     * Detach a subject from the class curriculum.
     *
     * @param int $lhpId
     * @param int $programId
     * @param int $subjectId
     *
     * @return array
     */
    public function detachSubjectFromProgram(int $lhpId, int $programId, int $subjectId): array
    {
        $snapshot = $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($programId, $subjectId): array {
                if (!in_array($programId, array_map('intval', $snapshot['program_ids'] ?? []), true)) {
                    return $snapshot;
                }

                $snapshot['subjects'] = collect($snapshot['subjects'] ?? [])
                    ->reject(fn (array $subject): bool => (int)$subject['program_id'] === $programId
                        && (int)$subject['subject_id'] === $subjectId)
                    ->values()
                    ->all();

                return $snapshot;
            }
        );

        if (!$snapshot) {
            return ['success' => false, 'message' => 'Không tìm thấy lớp học.'];
        }

        if (!$programId || !in_array($programId, array_map('intval', $snapshot['program_ids'] ?? []), true)) {
            return ['success' => false, 'message' => 'Chương trình đào tạo không hợp lệ.'];
        }

        return ['success' => true];
    }

    /**
     * Attach an existing survey template to the class curriculum.
     *
     * @param int $lhpId
     * @param int $surveyId
     *
     * @return array{success: bool, message?: string, program_id?: int}
     */
    public function attachSurveyToProgram(int $lhpId, int $surveyId): array
    {
        if (!$this->classRepository->getCurriculumSurveys([$surveyId])->has($surveyId)) {
            return ['success' => false, 'message' => 'Không tìm thấy mẫu khảo sát.'];
        }

        $programId = 0;
        $snapshot = $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($surveyId, &$programId): array {
                $programId = (int)($snapshot['program_ids'][0] ?? 0);

                if (!$programId) {
                    return $snapshot;
                }

                $exists = collect($snapshot['surveys'] ?? [])->contains(
                    fn (array $survey): bool => (int)$survey['program_id'] === $programId
                        && (int)$survey['survey_id'] === $surveyId
                );

                if (!$exists) {
                    $snapshot['surveys'][] = [
                        'program_id' => $programId,
                        'survey_id' => $surveyId,
                        'sort_order' => collect($snapshot['surveys'] ?? [])->count() + 1,
                    ];
                }

                return $snapshot;
            }
        );

        if (!$snapshot) {
            return ['success' => false, 'message' => 'Không tìm thấy lớp học.'];
        }

        if (!$programId) {
            return ['success' => false, 'message' => 'Lớp học chưa gắn với chương trình đào tạo nào.'];
        }

        return ['success' => true, 'program_id' => $programId];
    }

    /**
     * Detach a survey template from the class curriculum.
     *
     * @param int $lhpId
     * @param int $surveyId
     *
     * @return array{success: bool, message?: string}
     */
    public function detachSurveyFromProgram(int $lhpId, int $surveyId): array
    {
        $snapshot = $this->classRepository->mutateClassCurriculumSnapshot(
            $lhpId,
            function (array $snapshot) use ($surveyId): array {
                $snapshot['surveys'] = collect($snapshot['surveys'] ?? [])
                    ->reject(fn (array $survey): bool => (int)$survey['survey_id'] === $surveyId)
                    ->values()
                    ->all();

                return $snapshot;
            }
        );

        if (!$snapshot) {
            return ['success' => false, 'message' => 'Không tìm thấy lớp học.'];
        }

        return ['success' => true];
    }

    /**
     * Get flat list of chapters for a class (no lessons).
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getChapters(int $lhpId): Collection
    {
        return DB::table('table_center_lesson_chapters')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Get flat list of lessons for a class.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getLessons(int $lhpId): Collection
    {
        return DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Create a new chapter for a class.
     *
     * @param int $lhpId
     * @param array $data
     *
     * @return int
     */
    public function createChapter(int $lhpId, array $data): int
    {
        $maxOrder = DB::table('table_center_lesson_chapters')
            ->where('center_lhp_id', $lhpId)
            ->max('sort_order') ?? 0;

        return DB::table('table_center_lesson_chapters')->insertGetId([
            'center_lhp_id' => $lhpId,
            'title' => $data['title'],
            'sort_order' => $maxOrder + 1,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update a chapter's title.
     *
     * @param int $chapterId
     * @param array $data
     *
     * @return void
     */
    public function updateChapter(int $chapterId, array $data): void
    {
        DB::table('table_center_lesson_chapters')
            ->where('id', $chapterId)
            ->update([
                'title' => $data['title'],
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete a chapter and unlink its lessons.
     *
     * @param int $chapterId
     *
     * @return void
     */
    public function deleteChapter(int $chapterId): void
    {
        DB::table('table_center_lesson_contents')
            ->where('chapter_id', $chapterId)
            ->update(['chapter_id' => null]);

        DB::table('table_center_lesson_chapters')
            ->where('id', $chapterId)
            ->delete();
    }

    /**
     * Reorder chapters for a class.
     *
     * @param array $orderedIds
     *
     * @return void
     */
    public function reorderChapters(array $orderedIds): void
    {
        foreach ($orderedIds as $idx => $id) {
            DB::table('table_center_lesson_chapters')
                ->where('id', (int) $id)
                ->update(['sort_order' => $idx + 1, 'updated_at' => now()]);
        }
    }

    /**
     * Create or update a lesson and assign it to a chapter.
     *
     * @param int $lhpId
     * @param array $data
     *
     * @return int
     */
    public function saveLesson(int $lhpId, array $data): int
    {
        $this->videoDurationService->validateClassComponents($lhpId, [[
            'type' => $data['content_type'] ?? 'text',
            'sourceId' => $data['baigiang_id'] ?? null,
            'name' => $data['title'],
            'duration_seconds' => $data['duration_seconds'] ?? 0,
        ]]);
        $lessonId = (int)($data['id'] ?? 0);

        $payload = [
            'center_lhp_id' => $lhpId,
            'chapter_id' => !empty($data['chapter_id']) ? (int)$data['chapter_id'] : null,
            'title' => $data['title'],
            'content_type' => $data['content_type'] ?? 'text',
            'content_url' => $data['content_url'] ?? null,
            'content_body' => $data['content_body'] ?? null,
            'baigiang_id' => !empty($data['baigiang_id']) ? (int)$data['baigiang_id'] : null,
            'duration_seconds' => (int)($data['duration_seconds'] ?? 0),
            'is_active' => 1,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('table_center_lesson_contents', 'cho_phep_xem_truoc')) {
            $payload['cho_phep_xem_truoc'] = !empty($data['cho_phep_xem_truoc']);
        }

        if ($lessonId > 0) {
            DB::table('table_center_lesson_contents')
                ->where('id', $lessonId)
                ->update($payload);

            return $lessonId;
        }

        $payload['sort_order'] = DB::table('table_center_lesson_contents')
            ->where('center_lhp_id', $lhpId)
            ->max('sort_order') + 1;
        $payload['created_at'] = now();

        return DB::table('table_center_lesson_contents')->insertGetId($payload);
    }

    /**
     * Delete a lesson.
     *
     * @param int $lessonId
     *
     * @return void
     */
    public function deleteLesson(int $lessonId): void
    {
        DB::table('table_center_lesson_contents')
            ->where('id', $lessonId)
            ->delete();
    }

    /**
     * Assign a lesson to a chapter.
     *
     * @param int $lessonId
     * @param int|null $chapterId
     *
     * @return void
     */
    public function assignLesson(int $lessonId, ?int $chapterId): void
    {
        DB::table('table_center_lesson_contents')
            ->where('id', $lessonId)
            ->update(['chapter_id' => $chapterId, 'updated_at' => now()]);
    }

    /**
     * Reorder lessons within a chapter.
     *
     * @param array $orderedIds
     *
     * @return void
     */
    public function reorderLessons(array $orderedIds): void
    {
        foreach ($orderedIds as $idx => $id) {
            DB::table('table_center_lesson_contents')
                ->where('id', (int) $id)
                ->update(['sort_order' => $idx + 1, 'updated_at' => now()]);
        }
    }

    /**
     * Search the global lecture library for the picker.
     *
     * @param string $search
     * @param int|null $monhocId
     *
     * @return Collection
     */
    public function searchLibrary(string $search, ?int $monhocId = null): Collection
    {
        $query = DB::table('table_center_baigiang as bg')
            ->leftJoin('table_center_monhoc as mh', 'bg.monhoc_id', '=', 'mh.id')
            ->where('bg.is_active', 1)
            ->select(
                'bg.id',
                'bg.ten',
                'bg.loai',
                'bg.duration_seconds',
                'bg.storage_type',
                'bg.url',
                'mh.ten_monhoc as monhoc_name'
            )
            ->orderBy('bg.id', 'desc')
            ->limit(30);

        if ($search !== '') {
            $query->where('bg.ten', 'like', '%' . $search . '%');
        }

        if ($monhocId) {
            $query->where('bg.monhoc_id', $monhocId);
        }

        return $query->get();
    }

    /**
     * Get curriculum sessions from programs assigned to a class.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    private function getProgramSubjectCurriculum(int $lhpId): Collection
    {
        $snapshot = $this->classRepository->getClassCurriculumSnapshot($lhpId);

        if (!$snapshot || empty($snapshot['program_ids'])) {
            return collect();
        }

        $programIds = array_map('intval', $snapshot['program_ids']);
        $programs = $this->classRepository->getCurriculumPrograms($programIds);
        $subjectAssignments = collect($snapshot['subjects'] ?? [])->sortBy('sort_order')->values();
        $subjects = $this->classRepository->getCurriculumSubjects(
            $subjectAssignments->pluck('subject_id')->map(fn ($id): int => (int)$id)->all()
        );
        $examAssignments = collect($snapshot['exams'] ?? [])->sortBy('sort_order')->values();
        $exams = $this->classRepository->getCurriculumExams(
            $examAssignments->pluck('exam_id')->map(fn ($id): int => (int)$id)->all()
        );
        $chapters = collect();

        foreach ($programIds as $programId) {
            $programName = (string)($programs->get($programId)->ten ?? '');
            $programSubjects = $subjectAssignments->where('program_id', $programId)->values();

            foreach ($programSubjects as $assignment) {
                $subjectId = (int)$assignment['subject_id'];
                $subject = $subjects->get($subjectId);

                if (!$subject) {
                    continue;
                }

                $sessions = $assignment['sessions'] ?? [];

                if (!is_array($sessions) || empty($sessions)) {
                    $sessions = [['title' => 'Bài học 1', 'comps' => []]];
                }

                foreach ($sessions as $sessionIndex => $session) {
                    $chapters->push((object)[
                        'id' => null,
                        'title' => trim((string)($session['title'] ?? '')) ?: 'Bài học ' . ($sessionIndex + 1),
                        'sort_order' => $sessionIndex + 1,
                        'lessons' => collect($this->buildVirtualLessons($session['comps'] ?? [])),
                        'is_virtual' => true,
                        'program_id' => (int)$programId,
                        'subject_id' => $subjectId,
                        'program_name' => $programName,
                        'subject_name' => $subject->ten_monhoc,
                        'ma_monhoc' => $subject->ma_monhoc,
                        'giao_trinh_files' => implode(',', $assignment['giao_trinh_files'] ?? []),
                    ]);
                }
            }

            $programExamAssignments = $examAssignments->where('program_id', $programId)->values();

            if ($programName && $programExamAssignments->isNotEmpty()) {
                $virtualExamLessons = [];

                foreach ($programExamAssignments as $assignment) {
                    $exam = $exams->get((int)$assignment['exam_id']);

                    if (!$exam) {
                        continue;
                    }

                    $virtualExamLessons[] = (object)[
                        'id' => null,
                        'title' => $exam->title ?? 'Bài thi',
                        'content_type' => 'center_exam',
                        'duration_seconds' => (int)($exam->duration_minutes ?? 0) * 60,
                        'baigiang_id' => (int)$exam->id,
                        'source_id' => (int)$exam->id,
                    ];
                }

                $examChapterTitle = 'Bài thi chương trình ' . $programName;

                if (false !== stripos($programName, 'chương trình') || false !== stripos($programName, 'chuong trinh')) {
                    $examChapterTitle = 'Bài thi ' . mb_strtolower($programName, 'UTF-8');
                }

                if (!empty($virtualExamLessons)) {
                    $chapters->push((object)[
                        'id' => null,
                        'title' => $examChapterTitle,
                        'sort_order' => 9999,
                        'lessons' => collect($virtualExamLessons),
                        'is_virtual' => true,
                        'program_id' => (int)$programId,
                        'subject_id' => 0,
                        'program_name' => $programName,
                        'subject_name' => 'Bài thi',
                    ]);
                }
            }
        }

        return $chapters;
    }

    /**
     * Extract unique center exam identifiers from session payloads.
     *
     * @param array $sessions
     *
     * @return array
     */
    private function extractExamIds(array $sessions): array
    {
        $examIds = [];

        foreach ($sessions as $session) {
            if (!is_array($session)) {
                continue;
            }

            foreach (($session['comps'] ?? []) as $component) {
                if (!is_array($component)
                    || 'center_exam' !== ($component['type'] ?? null)
                    || empty($component['sourceId'])) {
                    continue;
                }

                $examIds[] = (int)$component['sourceId'];
            }
        }

        return array_values(array_unique(array_filter($examIds)));
    }

    /**
     * Build virtual lesson rows from session components.
     *
     * @param array $components
     *
     * @return array
     */
    private function buildVirtualLessons(array $components): array
    {
        $lessons = [];

        foreach ($components as $item) {
            if (!is_array($item)) {
                continue;
            }

            $lessons[] = (object)[
                'id' => null,
                'title' => $item['name'] ?? $item['title'] ?? 'Bài học',
                'content_type' => $item['type'] ?? 'text',
                'duration_seconds' => 0,
                'baigiang_id' => $item['sourceId'] ?? null,
                'source_id' => $item['sourceId'] ?? null,
                'cloud_url' => $item['cloudUrl'] ?? null,
                'mo_ta' => $item['mo_ta'] ?? null,
                'cho_phep_xem_truoc' => !empty($item['cho_phep_xem_truoc']),
                'class_copy' => !empty($item['class_copy']),
                'program_copy' => !empty($item['program_copy']),
                'program_flashcard_copy' => !empty($item['program_flashcard_copy']),
                'snapshot_source_id' => $item['snapshot_source_id'] ?? null,
                'flashcards_payload' => $item['flashcards_payload'] ?? null,
                'class_dialogue_copy' => !empty($item['class_dialogue_copy']),
                'program_dialogue_copy' => !empty($item['program_dialogue_copy']),
                'dialogue_payload' => $item['dialogue_payload'] ?? null,
                'program_dialogue_payload' => $item['program_dialogue_payload'] ?? null,
                'class_vocabulary_copy' => !empty($item['class_vocabulary_copy']),
                'program_vocabulary_copy' => !empty($item['program_vocabulary_copy']),
                'vocabulary_payload' => $item['vocabulary_payload'] ?? null,
                'program_vocabulary_payload' => $item['program_vocabulary_payload'] ?? null,
            ];
        }

        return $lessons;
    }

    /**
     * Get program ids assigned to a class.
     *
     * @param object $lhp
     *
     * @return array
     */
    private function getClassProgramIds(object $lhp): array
    {
        $programIds = [];

        if (!empty($lhp->programs_json)) {
            $programs = json_decode($lhp->programs_json, true) ?: [];
            usort($programs, function ($a, $b) {
                $orderA = is_array($a) ? (int)($a['thu_tu'] ?? 0) : 0;
                $orderB = is_array($b) ? (int)($b['thu_tu'] ?? 0) : 0;

                return $orderA <=> $orderB;
            });

            foreach ($programs as $program) {
                if (is_array($program) && isset($program['id'])) {
                    $programIds[] = (int)$program['id'];
                } elseif (is_numeric($program)) {
                    $programIds[] = (int)$program;
                }
            }
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $pivotIds = DB::table('table_center_khoa_hoc_program')
                ->where('khoa_hoc_id', $lhp->khoa_hoc_id)
                ->orderBy('thu_tu')
                ->pluck('program_id')
                ->map(fn ($id) => (int)$id)
                ->toArray();

            $programIds = array_merge($programIds, $pivotIds);
        }

        if (empty($programIds) && !empty($lhp->khoa_hoc_id)) {
            $courseProgram = DB::table('table_center_khoa_hoc')
                ->where('id', $lhp->khoa_hoc_id)
                ->value('program_id');

            $coursePrograms = json_decode((string)$courseProgram, true);

            if (is_array($coursePrograms)) {
                foreach ($coursePrograms as $program) {
                    if (is_array($program) && isset($program['id'])) {
                        $programIds[] = (int)$program['id'];
                    } elseif (is_numeric($program)) {
                        $programIds[] = (int)$program;
                    }
                }
            } elseif (is_numeric($courseProgram)) {
                $programIds[] = (int)$courseProgram;
            }
        }

        if (empty($programIds) && !empty($lhp->program_id)) {
            $programIds[] = (int)$lhp->program_id;
        }

        return array_values(array_unique(array_filter($programIds)));
    }

    /**
     * Normalize sessions payload before saving.
     *
     * @param array $sessions
     * @param int $lhpId
     * @param array $existingSessions
     *
     * @return array
     */
    private function normalizeSessionsForStorage(array $sessions, int $lhpId, array $existingSessions): array
    {
        $normalized = [];

        foreach ($sessions as $index => $session) {
            if (!is_array($session)) {
                continue;
            }

            $title = trim((string)($session['title'] ?? ''));
            $comps = [];

            foreach (($session['comps'] ?? []) as $componentIndex => $comp) {
                if (!is_array($comp)) {
                    continue;
                }

                $name = trim((string)($comp['name'] ?? $comp['title'] ?? ''));

                if ('' === $name) {
                    continue;
                }

                $type = trim((string)($comp['type'] ?? 'text')) ?: 'text';
                $sourceId = (string)($comp['sourceId'] ?? '');
                $url = trim((string)($comp['cloudUrl'] ?? ''));
                $description = trim((string)($comp['mo_ta'] ?? ''));
                $flashcardsPayload = 'flashcard' === $type && (!empty($comp['class_copy']) || !empty($comp['program_flashcard_copy']))
                    ? $this->normalizeFlashcardsPayload($comp['flashcards_payload'] ?? null)
                    : null;
                $programDialogueCopy = 'dialogue' === $type && !empty($comp['program_dialogue_copy']);
                $classDialogueCopy = 'dialogue' === $type && !empty($comp['class_dialogue_copy']);
                $programDialoguePayload = $programDialogueCopy
                    ? $this->normalizeDialoguePayload($comp['program_dialogue_payload'] ?? ($classDialogueCopy ? null : ($comp['dialogue_payload'] ?? null)))
                    : null;
                $dialoguePayload = $classDialogueCopy
                    ? $this->normalizeDialoguePayload($comp['dialogue_payload'] ?? null)
                    : $programDialoguePayload;
                $programVocabularyCopy = 'vocabulary' === $type && !empty($comp['program_vocabulary_copy']);
                $classVocabularyCopy = 'vocabulary' === $type && !empty($comp['class_vocabulary_copy']);
                $programVocabularyPayload = $programVocabularyCopy
                    ? $this->normalizeVocabularyPayload($comp['program_vocabulary_payload'] ?? ($classVocabularyCopy ? null : ($comp['vocabulary_payload'] ?? null)))
                    : null;
                $vocabularyPayload = $classVocabularyCopy
                    ? $this->normalizeVocabularyPayload($comp['vocabulary_payload'] ?? null)
                    : $programVocabularyPayload;

                if (!empty($comp['class_edit']) && in_array($type, ['video', 'audio', 'scorm', 'xapi'], true)) {
                    if (mb_strlen($name) > 255 || '' === $url || mb_strlen($url) > 500 || mb_strlen($description) > 65535) {
                        throw ValidationException::withMessages(['subjects' => 'Thông tin bài giảng lớp học không hợp lệ.']);
                    }

                    $classLectureId = $this->classRepository->resolveEditedLectureForClass(
                        (int)$sourceId,
                        $lhpId,
                        $type,
                        $name,
                        $url,
                        $description,
                        (string)($existingSessions[$index]['comps'][$componentIndex]['sourceId'] ?? '') === $sourceId
                            && (string)($existingSessions[$index]['comps'][$componentIndex]['cloudUrl'] ?? '') === $url,
                        session('emailtrungtam') ?? session('email')
                    );

                    if (null === $classLectureId) {
                        throw ValidationException::withMessages(['subjects' => 'Bài giảng cần sửa không còn hợp lệ cho lớp học này.']);
                    }

                    $sourceId = (string)$classLectureId;
                }

                $comps[] = array_filter([
                    'type' => $type,
                    'name' => $name,
                    'sourceId' => '' !== $sourceId ? $sourceId : null,
                    'cloudUrl' => '' !== $url ? $url : null,
                    'mo_ta' => '' !== $description ? $description : null,
                    'cho_phep_xem_truoc' => !empty($comp['cho_phep_xem_truoc']),
                    'class_copy' => !empty($comp['class_copy']),
                    'program_copy' => !empty($comp['program_copy']),
                    'program_flashcard_copy' => !empty($comp['program_flashcard_copy']),
                    'snapshot_source_id' => $comp['snapshot_source_id'] ?? null,
                    'flashcards_payload' => $flashcardsPayload,
                    'class_dialogue_copy' => $classDialogueCopy,
                    'program_dialogue_copy' => $programDialogueCopy,
                    'dialogue_payload' => $dialoguePayload,
                    'program_dialogue_payload' => $programDialoguePayload,
                    'class_vocabulary_copy' => $classVocabularyCopy,
                    'program_vocabulary_copy' => $programVocabularyCopy,
                    'vocabulary_payload' => $vocabularyPayload,
                    'program_vocabulary_payload' => $programVocabularyPayload,
                ], fn ($value) => null !== $value && '' !== $value);
            }

            $normalized[] = [
                'title' => '' !== $title ? $title : 'Bài học ' . ($index + 1),
                'comps' => $comps,
            ];
        }

        return $normalized;
    }

    /**
     * Validate and encode a Flashcard set.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeFlashcardsPayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $cards = is_array($data) ? ($data['cards'] ?? null) : null;

        if (!is_array($cards) || count($cards) < 1 || count($cards) > 200) {
            throw ValidationException::withMessages(['subjects' => 'Bộ Flashcard riêng cần có từ 1 đến 200 thẻ.']);
        }

        $normalized = [];

        foreach ($cards as $card) {
            $front = is_array($card) ? trim((string)($card['front'] ?? '')) : '';
            $back = is_array($card) ? trim((string)($card['back'] ?? '')) : '';

            if ('' === $front || '' === $back || mb_strlen($front) > 2000 || mb_strlen($back) > 2000) {
                throw ValidationException::withMessages(['subjects' => 'Mỗi thẻ cần đủ hai mặt, tối đa 2000 ký tự mỗi mặt.']);
            }

            $normalized[] = ['front' => $front, 'back' => $back];
        }

        return json_encode(['cards' => $normalized], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Validate and encode a dialogue used by a class.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeDialoguePayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $content = is_array($data) ? trim((string)($data['content'] ?? '')) : '';

        if ('' === $content || mb_strlen($content) > 65535) {
            throw ValidationException::withMessages(['subjects' => 'Bản hội thoại riêng cần có nội dung và không quá 65.535 ký tự.']);
        }

        return json_encode(['content' => $content], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Validate and encode a vocabulary list used by a class.
     *
     * @param mixed $payload
     *
     * @throws ValidationException
     *
     * @return string
     */
    private function normalizeVocabularyPayload(mixed $payload): string
    {
        $data = is_string($payload) ? json_decode($payload, true) : $payload;
        $content = is_array($data) ? ($data['content'] ?? null) : null;
        if (is_string($content)) {
            if ('' === trim($content) || mb_strlen($content) > 65535) {
                throw ValidationException::withMessages(['subjects' => 'Nội dung từ vựng cần có từ 1 đến 65.535 ký tự.']);
            }

            return json_encode(['content' => $content], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        }
        $words = is_array($data) ? ($data['words'] ?? null) : null;

        if (!is_array($words) || count($words) < 1 || count($words) > 500) {
            throw ValidationException::withMessages(['subjects' => 'Bản từ vựng riêng cần có từ 1 đến 500 dòng.']);
        }

        $normalized = [];
        foreach ($words as $word) {
            if (!is_array($word)) {
                throw ValidationException::withMessages(['subjects' => 'Dòng từ vựng không hợp lệ.']);
            }

            $row = [];
            foreach (['term', 'reading', 'meaning', 'example', 'translation'] as $field) {
                $value = trim((string)($word[$field] ?? ''));
                if (mb_strlen($value) > 2000) {
                    throw ValidationException::withMessages(['subjects' => 'Mỗi ô từ vựng tối đa 2000 ký tự.']);
                }
                $row[$field] = $value;
            }
            $normalized[] = $row;
        }

        return json_encode(['words' => $normalized], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }

    /**
     * Normalize curriculum material paths before saving.
     *
     * @param array $subject
     *
     * @return array
     */
    private function normalizeMaterialFiles(array $subject): array
    {
        $storedFiles = $subject['giao_trinh_files'] ?? $subject['giao_trinh'] ?? [];
        $files = is_array($storedFiles) ? $storedFiles : explode(',', (string)$storedFiles);

        foreach (($subject['giao_trinh_add_lib'] ?? []) as $material) {
            $files[] = is_array($material)
                ? ($material['val'] ?? $material['url'] ?? $material['file_path'] ?? '')
                : $material;
        }

        $files = array_map(fn ($file): string => trim((string)$file), $files);

        return array_values(array_unique(array_filter($files)));
    }
}
