<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterClassTypeConstants;
use App\Repository\Center\ChuongTrinhRepository;
use App\Services\Center\ProgramContactService;
use App\Services\Center\ProgramFaqService;
use App\Services\Center\ProgramLearningRulesService;
use App\Services\Center\ProgramOverviewService;
use App\Services\Center\ProgramReviewService;
use App\Services\Center\ProgramVersionService;
use App\Validators\Request\CenterProgramDetailValidator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class CenterProgramDetailHandler
{
    public function __construct(
        private readonly ProgramLearningRulesService $learningRulesService,
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly ProgramReviewService $programReviewService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramVersionService $programVersionService,
        private readonly ProgramContactService $programContactService,
        private readonly CenterProgramDetailValidator $validator,
        private readonly ProgramOverviewService $programOverviewService
    ) {
    }

    /**
     * Get full program detail page data.
     *
     * @param int $id
     * @param Request $request
     *
     * @return array|null
     */
    public function getShowPageData(
        int $id,
        Request $request
    ): ?array {
        $filters = $this->validator->validateShow($request);
        $tab = $filters['tab'] ?? null;
        $page = (int)($filters['page'] ?? 1);
        $revisionId = isset($filters['revision']) ? (int)$filters['revision'] : null;

        $program = $this->getFullDetail($id);

        if (!$program) {
            return null;
        }

        $reviewData = $this->programReviewService->getStudentReviewsDetailData($id, $tab, $page);

        return array_merge(
            [
                'program' => $program,
                'hocphans' => $this->getHocPhans($id),
                'cdrs' => $this->getCdrs($id),
                'classes' => $this->getClasses($id),
                'lessons' => $this->getLessons($id),
                'roadmap' => $this->getRoadmapData($id),
            ],
            $this->programOverviewService->getDetailViewData($program),
            $this->learningRulesService->getLearningRulesData($program),
            $this->programFaqService->getFaqDetailData($id),
            $this->programVersionService->getRevisionHistoryData($program, $revisionId),
            $this->programContactService->getContactDetailData($id),
            $reviewData
        );
    }

    /**
     * @param int $id
     *
     * @return object|Model|Builder|null
     */
    public function getFullDetail(int $id): ?object
    {
        $program = $this->chuongTrinhRepository->getProgramDetailById($id);

        if (!$program) {
            return null;
        }

        $program->created_at_display = !empty($program->created_at)
            ? Carbon::parse($program->created_at)->format('d/m/Y')
            : 'N/A';

        $counts = $this->chuongTrinhRepository->getProgramDetailCounts($id);
        $program->hocphan_count = $counts['subject_count'];
        $program->cdr_count = $counts['cdr_count'];
        $program->lop_count = $counts['class_count'];
        $subsData = $this->chuongTrinhRepository->getProgramSubjectSessions($id)
            ->pluck('sessions_json');

        $totalLessons = 0;
        $totalContents = 0;
        $totalHomeworks = 0;
        $totalExams = 0;

        foreach ($subsData as $json) {
            $sessions = json_decode($json ?? '[]', true);

            if (is_array($sessions)) {
                $totalLessons += count($sessions);

                foreach ($sessions as $session) {
                    $items = $session['comps'] ?? $session['items'] ?? null;

                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $type = $item['type'] ?? '';

                            if (in_array($type, ['video', 'audio', 'scorm', 'xapi', 'doc'])) {
                                $totalContents++;
                            }

                            if ('hw' === $type) {
                                $totalHomeworks++;
                            }

                            if ('exam' === $type) {
                                $totalExams++;
                            }
                        }
                    }
                }
            }
        }
        $program->baigiang_count = $totalContents;
        $program->baitap_count = $totalHomeworks;

        $standaloneExamCount = $this->chuongTrinhRepository->countProgramStandaloneExams($id);
        $program->exam_count = $totalExams + $standaloneExamCount;
        $program->sv_count = $counts['student_count'];
        $program->linked_courses = $this->chuongTrinhRepository->getProgramLinkedCourses($id);

        if ($program->linked_courses->isEmpty()) {
            $program->linked_courses = $this->chuongTrinhRepository->getLegacyProgramLinkedCourses($id);
        }

        $totalDurationSeconds = $this->chuongTrinhRepository->getProgramTotalDurationSeconds($id);
        $program->schedule_duration = $this->formatDuration($totalDurationSeconds);
        $program->schedule_mon_count = $program->hocphan_count;
        $program->schedule_cert_count = (!empty($program->cert_name) || !empty($program->cert_template_id)) ? 1 : 0;
        $program->schedule_exam_count = $program->exam_count;
        $program->schedule_online_class_count = $this->chuongTrinhRepository->getProgramOnlineClassCount($id);

        $categoryName = $this->chuongTrinhRepository->getCategoryNameById($program->category_id ?? null);
        $program->category_name = $categoryName ?: 'Chưa cập nhật';

        $classAggregations = $this->chuongTrinhRepository->getClassAggregationsByProgramId($program->id);

        $program->meta_start_date = $classAggregations->start_date ?? null;
        $program->meta_end_date = $classAggregations->end_date ?? null;
        $program->meta_max_students = $classAggregations->max_students ?? null;

        $program->meta_chung_chi = $program->cert_name ?: 'Chưa cập nhật';
        
        if ($program->meta_start_date && $program->meta_end_date) {
            $program->meta_thoi_gian = \Carbon\Carbon::parse($program->meta_start_date)->format('d/m/Y') . ' - ' . \Carbon\Carbon::parse($program->meta_end_date)->format('d/m/Y');
        } else {
            $program->meta_thoi_gian = 'Chưa cập nhật';
        }
        
        $programLine = $program->program_line ?? null;
        $program->meta_loai_khoa_hoc = $programLine
            ? ($this->chuongTrinhRepository->findProgramLineLabel($programLine) ?? 'Đang cập nhật')
            : 'Chưa cập nhật';
        $program->meta_danh_muc = $program->category_name;
        $program->meta_thoi_luong = $program->so_buoi_hoc ? $program->so_buoi_hoc . ' buổi' : 'Chưa cập nhật';
        $program->meta_so_luong_hv = $program->meta_max_students ? 'Tối đa ' . $program->meta_max_students . ' học viên/lớp' : 'Chưa cập nhật';
        $program->meta_hoc_phi = is_null($program->gia_tu) ? 'Chưa cập nhật' : ($program->gia_tu > 0 ? number_format($program->gia_tu, 0, ',', '.') . ' VNĐ' : 'Miễn phí');
        $program->meta_quy_dinh = $program->quy_dinh_dang_ky ?? 'Chưa cập nhật';
        $program->meta_doi_ngu = $program->tac_gia ?? 'Chưa cập nhật';
        $program->meta_phu_trach = $program->created_by ?? 'Chưa cập nhật';

        return $program;
    }

    /**
     * Get roadmap data grouped by subject with sessions and document files.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getRoadmapData(int $programId): array
    {
        $subjects = $this->chuongTrinhRepository->getProgramRoadmap($programId);
        $roadmapLessons = $this->chuongTrinhRepository->getProgramRoadmapLessons($programId)
            ->groupBy('monhoc_id');
        $roadmapMaterials = $this->chuongTrinhRepository->getProgramRoadmapMaterials($programId)
            ->groupBy('monhoc_id');
        $roadmap = [];

        foreach ($subjects as $subject) {
            $sessions = json_decode($subject->sessions_json ?? '[]', true);
            $lessons = [];
            $index = 1;

            if (is_array($sessions)) {
                foreach ($sessions as $session) {
                    $contents = $session['comps'] ?? $session['items'] ?? [];
                    $lessons[] = [
                        'index' => $index++,
                        'title' => $session['title']
                            ?? $session['ten']
                            ?? $session['name']
                            ?? ('Bài học ' . ($index - 1)),
                        'content_count' => is_array($contents) ? count($contents) : 0,
                    ];
                }
            }

            $files = $this->normalizeRoadmapFiles($subject->giao_trinh_files);

            foreach ($roadmapLessons->get($subject->id, collect()) as $lesson) {
                $lessonFile = trim((string) ($lesson->file_path ?? $lesson->url ?? ''));

                if ($lessonFile !== '') {
                    $files[] = [
                        'url' => $lessonFile,
                        'name' => $lesson->file_name ?: basename((string) parse_url($lessonFile, PHP_URL_PATH)),
                    ];
                }
            }

            foreach ($roadmapMaterials->get($subject->id, collect()) as $material) {
                $files[] = [
                    'url' => $material->file_path,
                    'name' => $material->file_name ?: basename((string) $material->file_path),
                ];
            }
            $files = array_values(array_reduce($files, function (array $unique, $file): array {
                $key = is_array($file) ? (string) ($file['url'] ?? '') : (string) $file;

                if ($key !== '') {
                    $unique[$key] = $file;
                }

                return $unique;
            }, []));

            $roadmap[] = [
                'id' => $subject->id,
                'ten_monhoc' => $subject->ten_monhoc,
                'files' => $files,
                'lessons' => $lessons,
            ];
        }

        return $roadmap;
    }

    /**
     * Resolve a local subject material that is safe to download.
     *
     * @param int $programId
     * @param int $subjectId
     * @param int $fileIndex
     *
     * @return array|null
     */
    public function getSubjectMaterialDownload(int $programId, int $subjectId, int $fileIndex): ?array
    {
        $subject = collect($this->getRoadmapData($programId))->firstWhere('id', $subjectId);
        $file = $subject['files'][$fileIndex] ?? null;

        if (!$file) {
            return null;
        }

        $url = is_array($file) ? ($file['url'] ?? '') : $file;
        $name = is_array($file) ? ($file['name'] ?? basename($url)) : basename($url);
        $relativePath = ltrim((string) parse_url((string) $url, PHP_URL_PATH), '/');
        $publicDirectory = realpath(public_path());
        $storageDirectory = realpath(storage_path('app/public'));
        $path = realpath(public_path($relativePath));

        if (!$path && str_starts_with($relativePath, 'storage/')) {
            $path = realpath(storage_path('app/public/' . substr($relativePath, 8)));
        }

        $isPublicFile = $path && $publicDirectory
            && str_starts_with($path, $publicDirectory . DIRECTORY_SEPARATOR);
        $isStorageFile = $path && $storageDirectory
            && str_starts_with($path, $storageDirectory . DIRECTORY_SEPARATOR);

        if (!$isPublicFile && !$isStorageFile) {
            return null;
        }

        return [
            'path' => $path,
            'name' => $name,
        ];
    }

    /**
     * Normalize roadmap attachment data stored as JSON or comma-separated text.
     *
     * @param string|null $rawFiles
     *
     * @return array
     */
    private function normalizeRoadmapFiles(?string $rawFiles): array
    {
        $rawFiles = trim((string) $rawFiles);

        if ($rawFiles === '') {
            return [];
        }

        $decoded = json_decode($rawFiles, true);

        if (json_last_error() === JSON_ERROR_NONE) {
            if (is_array($decoded)) {
                return array_values(array_filter($decoded));
            }

            if (is_string($decoded) && trim($decoded) !== '') {
                return [trim($decoded)];
            }
        }

        return array_values(array_filter(array_map('trim', explode(',', $rawFiles))));
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getHocPhans(int $programId): Collection
    {
        $hocphans = $this->chuongTrinhRepository->getProgramHocPhans($programId);
        $lectureCounts = $this->chuongTrinhRepository->getProgramLectureCountsBySubject($programId);

        foreach ($hocphans as $hp) {
            $sessions = json_decode($hp->sessions_json ?? '[]', true);
            $hp->so_buoi = is_array($sessions) ? count($sessions) : 0;
            $hp->baigiang_count = (int) ($lectureCounts[$hp->id_hocphan] ?? 0);
        }

        return $hocphans;
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getCdrs(int $programId): Collection
    {
        return $this->chuongTrinhRepository->getProgramCdrsByProgramId($programId);
    }

    /**
     * @param int $programId
     *
     * @return Collection
     */
    public function getClasses(int $programId): Collection
    {
        $classes = $this->chuongTrinhRepository->getProgramClasses($programId);

        $now = Carbon::now();

        foreach ($classes as $c) {
            if ($c->ngay_ket_thuc && Carbon::parse($c->ngay_ket_thuc)->lt($now)) {
                $c->trang_thai_text = 'Đã kết thúc';
                $c->trang_thai_class = 'ended';
            } elseif ($c->ngay_bat_dau && Carbon::parse($c->ngay_bat_dau)->lte($now)) {
                $c->trang_thai_text = 'Đang học';
                $c->trang_thai_class = 'active';
            } elseif ($c->ngay_bat_dau) {
                $c->trang_thai_text = 'Sắp mở';
                $c->trang_thai_class = 'upcoming';
            } else {
                $c->trang_thai_text = 'Chưa xác định';
                $c->trang_thai_class = 'unknown';
            }

            $c->detail_url = '/admincp/center/lop-hoc/' . $c->id;
        }

        return $classes;
    }

    /**
     * @param int $programId
     *
     * @return array
     */
    public function getLessons(int $programId): array
    {
        $subsData = $this->chuongTrinhRepository->getProgramSubjectSessions($programId);

        $lessons = [];

        foreach ($subsData as $sub) {
            $sessions = json_decode($sub->sessions_json ?? '[]', true);

            if (is_array($sessions)) {
                foreach ($sessions as $session) {
                    $items = $session['comps'] ?? $session['items'] ?? null;

                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $type = $item['type'] ?? '';

                            if (in_array($type, ['video', 'audio', 'scorm', 'xapi', 'doc'])) {
                                $lessons[] = (object)[
                                    'ten' => $item['name'] ?? ($item['ten'] ?? 'Chưa có tên'),
                                    'loai' => $type,
                                    'duration_minutes' => $item['duration_minutes'] ?? 0,
                                    'monhoc' => $sub->ten_monhoc,
                                ];
                            }
                        }
                    }
                }
            }
        }

        return $lessons;
    }

    /**
     * Get students enrolled in classes belonging to the given program.
     *
     * @param int $programId
     *
     * @return Collection
     */
    public function getStudents(int $programId): Collection
    {
        return $this->chuongTrinhRepository->getProgramStudents($programId);
    }

    /**
     * @param int $programId
     *
     * @return array
     */
    public function getExercises(int $programId): array
    {
        $result = ['bai_tap' => [], 'quiz' => [], 'exam' => []];

        $subsData = $this->chuongTrinhRepository->getProgramSubjectSessions($programId);

        foreach ($subsData as $sub) {
            $sessions = json_decode($sub->sessions_json ?? '[]', true);

            if (is_array($sessions)) {
                foreach ($sessions as $session) {
                    $items = $session['comps'] ?? $session['items'] ?? null;

                    if (is_array($items)) {
                        foreach ($items as $item) {
                            $type = $item['type'] ?? '';

                            if (in_array($type, ['hw', 'quiz', 'exam'])) {
                                $name = $item['name'] ?? ($item['ten'] ?? 'Chưa có tên');

                                if ('hw' === $type) {
                                    $result['bai_tap'][] = (object)[
                                        'id' => $item['source_id'] ?? 0,
                                        'ten' => $name,
                                        'ten_lop' => $sub->ten_monhoc,
                                        'han_nop' => null,
                                    ];
                                } elseif ('quiz' === $type) {
                                    $result['quiz'][] = (object)[
                                        'id' => $item['source_id'] ?? 0,
                                        'title' => $name,
                                        'ten_lop' => $sub->ten_monhoc,
                                        'duration_minutes' => 0,
                                        'status' => 'active',
                                    ];
                                } elseif ('exam' === $type) {
                                    $result['exam'][] = (object)[
                                        'id' => $item['source_id'] ?? 0,
                                        'ten' => $name,
                                        'thoi_gian' => 0,
                                    ];
                                }
                            }
                        }
                    }
                }
            }
        }

        $standalone = $this->chuongTrinhRepository->getProgramStandaloneExams($programId);

        foreach ($standalone as $standaloneExam) {
            $result['exam'][] = (object)[
                'id' => $standaloneExam->id,
                'ten' => $standaloneExam->ten,
                'thoi_gian' => $standaloneExam->thoi_gian_phut ?? 0,
            ];
        }

        return $result;
    }

    /**
     * Format total seconds into H:i:s string.
     *
     * @param int $seconds
     *
     * @return string
     */
    private function formatDuration(int $seconds): string
    {
        $hours = intdiv($seconds, 3600);
        $minutes = intdiv($seconds % 3600, 60);
        $secs = $seconds % 60;

        return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
    }
}
