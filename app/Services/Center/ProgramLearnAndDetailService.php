<?php

namespace App\Services\Center;

use App\Constants\CenterProgramConstants;
use App\Repository\Center\ChuongTrinhRepository;
use App\Validators\Request\CenterProgramDetailValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProgramLearnAndDetailService
{
    public function __construct(
        private readonly ChuongTrinhRepository $chuongTrinhRepository,
        private readonly CenterProgramDetailValidator $detailValidator,
        private readonly ProgramLearningRulesService $learningRulesService,
        private readonly ProgramContactService $programContactService,
        private readonly ProgramFaqService $programFaqService,
        private readonly ProgramOverviewService $programOverviewService,
        private readonly ProgramReviewService $programReviewService,
        private readonly ProgramVersionService $programVersionService
    ) {
    }

    /**
     * @param int $programId
     *
     * @return array
     */
    public function getLearnResources(int $programId): array
    {
        return [
            'allBaigiang' => DB::table('table_center_baigiang')->get()->keyBy('id'),
            'allBaitap' => DB::table('table_center_bai_tap')->get()->keyBy('id'),
            'allDethi' => DB::table('table_center_de_thi')->get()->keyBy('id'),
            'allCenterExams' => DB::table('table_center_exam')
                ->where('status', 'published')
                ->get()
                ->keyBy('id'),
            'allTailieu' => DB::table('table_center_tailieu')->get()->keyBy('id'),
            'subjectsDb' => DB::table('table_center_program_hocphan AS ph')
                ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
                ->where('ph.program_id', $programId)
                ->orderBy('ph.thu_tu')
                ->select('m.id', 'm.ten_monhoc', 'm.mo_ta', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) as sessions_json'))
                ->get(),
        ];
    }

    /**
     * Get resources used for program creation and editing.
     *
     * @param int|null $selectedCertTemplateId
     *
     * @return array
     */
    public function getCreateResources(?int $selectedCertTemplateId = null): array
    {
        $resources = $this->chuongTrinhRepository->getProgramCreateResources($selectedCertTemplateId);
        $categories = $resources['categories'];
        $hocPhan = $resources['allHocPhan'];
        $certTemplates = $resources['certTemplates'];
        $allTaiLieu = $resources['allTaiLieu'];

        return [
            'completionConfigs' => $this->learningRulesService->completionConfigOptions(),
            'allBaiGiang' => $resources['allBaiGiang'],
            'allTaiLieu' => $allTaiLieu,
            'allDeThi' => $resources['allDeThi'],
            'allCenterExams' => $resources['allCenterExams'],
            'allCenterExamLibrary' => $resources['allCenterExamLibrary'],
            'allBaiTap' => $resources['allBaiTap'],
            'subjects' => $resources['subjects'],
            'certTemplates' => $certTemplates,
            'certTemplateSelectOptions' => $certTemplates->map(fn ($template) => [
                'value' => $template->id,
                'title' => (string)$template->ten,
                'label' => $template->ten . ' (' . ('portrait' === $template->orientation ? 'Khổ dọc' : 'Khổ ngang') . ' · ' . strtoupper($template->paper_size ?? 'A4') . ')'
                    . ('archived' === ($template->visibility ?? 'public') ? ' [Đã lưu trữ]' : '')
                    . ('private' === ($template->visibility ?? 'public') ? ' [Bản nháp]' : ''),
                'attributes' => [
                    'data-html' => $template->html_content ?? '',
                    'data-orientation' => $template->orientation ?? 'landscape',
                    'data-paper' => $template->paper_size ?? 'A4',
                    'data-file' => !empty($template->template_file_path) ? (str_starts_with($template->template_file_path, '/') || str_starts_with($template->template_file_path, 'http') ? $template->template_file_path : '/storage/' . $template->template_file_path) : '',
                ],
            ])->all(),
            'tailieuSelectOptions' => $allTaiLieu
                ->sortByDesc('id')
                ->unique(function (object $document): string {
                    $name = $document->ten ?: $document->file_name ?: $document->file_path;

                    return mb_strtolower(trim((string)$name), 'UTF-8');
                })
                ->sortBy('ten')
                ->values()
                ->map(fn (object $document): array => [
                    'value' => $document->file_path ?: $document->file_name,
                    'label' => (string)$document->ten,
                    'title' => (string)$document->ten,
                    'attributes' => ['data-name' => (string)$document->ten],
                ])->all(),
            'categories' => $categories,
            'categorySelectOptions' => $this->buildProgramCategorySelectOptions($categories),
            'allHocPhan' => $hocPhan,
            'programSubjectSelectOptions' => $this->buildProgramSubjectSelectOptions($hocPhan),
            'programExamSelectOptions' => $this->buildProgramExamSelectOptions($resources['allCenterExams']),
            'programSurveySelectOptions' => $this->buildProgramSurveySelectOptions(
                $resources['allKhaoSatMau'] ?? $this->chuongTrinhRepository->getActiveKhaoSatMau()
            ),
            'examVisibilitySelectOptions' => [
                ['value' => 'public', 'label' => 'Công khai (Public)', 'title' => 'Công khai (Public)', 'attributes' => []],
                ['value' => 'private', 'label' => 'Riêng tư (Private)', 'title' => 'Riêng tư (Private)', 'attributes' => []],
            ],
            'examDifficultySelectOptions' => [
                ['value' => 'de', 'label' => 'Dễ', 'title' => 'Dễ', 'attributes' => []],
                ['value' => 'trung_binh', 'label' => 'Trung bình', 'title' => 'Trung bình', 'attributes' => []],
                ['value' => 'kho', 'label' => 'Khó', 'title' => 'Khó', 'attributes' => []],
            ],
            'examSourceSelectOptions' => [
                ['value' => 'manual', 'label' => 'Chọn thủ công từ Ngân hàng câu hỏi', 'title' => 'Chọn thủ công từ Ngân hàng câu hỏi', 'attributes' => []],
                ['value' => 'auto', 'label' => 'Tự động ngẫu nhiên theo độ khó', 'title' => 'Tự động ngẫu nhiên theo độ khó', 'attributes' => []],
            ],
            'subjectSelectOptions' => collect($hocPhan)->map(fn ($subject) => [
                'value' => $subject->id,
                'label' => ($subject->mahocphan ? $subject->mahocphan . ' — ' : '') . $subject->tenhocphan,
                'attributes' => [
                    'data-name' => $subject->tenhocphan,
                    'data-ma' => $subject->mahocphan,
                    'data-sessions' => $subject->sessions_json ?? '[]',
                    'data-giao_trinh' => $subject->giao_trinh_files ?? '',
                ],
            ])->all(),
            'programLineSelectOptions' => $this->chuongTrinhRepository->getActiveProgramLines()
                ->map(fn (object $line): array => [
                    'value' => (string)($line->slug ?: $line->id),
                    'label' => (string)$line->ten,
                    'title' => (string)$line->ten,
                ])->values()->all(),
            'programStatusSelectOptions' => [
                ['value' => CenterProgramConstants::STATUS_ACTIVE, 'label' => 'Công khai'],
                ['value' => CenterProgramConstants::STATUS_ARCHIVED, 'label' => 'Cá nhân'],
            ],
            'allKhaoSatMau' => $resources['allKhaoSatMau'] ?? $this->chuongTrinhRepository->getActiveKhaoSatMau(),
        ];
    }

    /**
     * Get learning data for a program.
     *
     * @param int $id
     *
     * @return array
     */
    public function getLearnData(int $id): array
    {
        $program = DB::table('table_center_program')->where('id', $id)->whereNull('deleted_at')->first();

        if (!$program) {
            abort(404);
        }

        $allBaigiang = DB::table('table_center_baigiang')->get()->keyBy('id');
        $allBaitap = DB::table('table_center_bai_tap')->get()->keyBy('id');
        $allDethi = DB::table('table_center_de_thi')->get()->keyBy('id');
        $allCenterExams = DB::table('table_center_exam')
            ->where('status', 'published')
            ->get()
            ->keyBy('id');
        $allTailieu = DB::table('table_center_tailieu')->get()->keyBy('id');
        $tailieuByFilePath = [];
        $tailieuByFileName = [];
        $tailieuByTen = [];

        foreach ($allTailieu as $tl) {
            if (!empty($tl->file_path) && !isset($tailieuByFilePath[$tl->file_path])) {
                $tailieuByFilePath[$tl->file_path] = $tl;
            }

            if (!empty($tl->file_name) && !isset($tailieuByFileName[$tl->file_name])) {
                $tailieuByFileName[$tl->file_name] = $tl;
            }

            if (!empty($tl->ten) && !isset($tailieuByTen[$tl->ten])) {
                $tailieuByTen[$tl->ten] = $tl;
            }
        }
        $subjectsDb = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->where('ph.program_id', $id)
            ->orderBy('ph.thu_tu')
            ->select('m.id', 'm.ten_monhoc', 'm.mo_ta', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) as sessions_json'))
            ->get();

        $subjects = [];
        $allItems = [];
        $total_sessions = 0;
        $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        foreach ($subjectsDb as $subject) {
            $sessions = json_decode($subject->sessions_json ?: '[]', true) ?: [];
            $formattedSessions = [];

            foreach ($sessions as $sessionIdx => $session) {
                $formattedItems = [];
                $items = $session['comps'] ?? $session['items'] ?? [];

                foreach ($items as $rawItem) {
                    $type = $rawItem['type'] ?? '';
                    $sourceId = $rawItem['source_id'] ?? $rawItem['sourceId'] ?? null;

                    if ('undefined' === $sourceId) {
                        $sourceId = null;
                    }

                    $itemUrl = $rawItem['url'] ?? '';

                    $item = [
                        'id' => $subject->id . '_' . $sessionIdx . '_' . $type . '_' . ($sourceId ?: md5($rawItem['name'] ?? 'inline')),
                        'source_id' => $sourceId,
                        'ten' => $rawItem['name'] ?? '',
                        'type' => $type,
                        'url' => $itemUrl,
                        'duration' => 0,
                        'completed' => false,
                        'question_count' => 0,
                        'description' => '',
                    ];

                    if (in_array($type, ['bg', 'video', 'audio'], true)) {
                        if ($bg = $allBaigiang->get($sourceId)) {
                            $item['ten'] = $item['ten'] ?: $bg->ten;
                            $item['type'] = $bg->loai ?: 'video';
                            $item['url'] = $this->resolveLecturePlaybackUrl($bg);
                            $item['duration'] = $bg->duration_seconds ?: 0;
                            $item['description'] = $bg->mo_ta ?: '';
                            $item['storage_type'] = $bg->storage_type ?? 'public';
                            $item['baigiang_id'] = $bg->id ?? $sourceId;
                        }
                    } elseif ('hw' === $type) {
                        $item['type'] = 'homework';

                        if ($hw = $allBaitap->get($sourceId)) {
                            $item['ten'] = $item['ten'] ?: ($hw->ten ?? '');
                            $item['description'] = $hw->mo_ta ?? '';
                            $item['url'] = url('/admincp/center/bai-tap/' . $hw->id . '/lam-thu');
                        }
                    } elseif (in_array($type, ['test', 'quiz', 'exam', 'center_exam'])) {
                        $item['type'] = 'center_exam' === $type ? 'center_exam' : 'quiz';

                        if ('center_exam' === $type) {
                            if ($exam = $allCenterExams->get($sourceId)) {
                                $item['ten'] = $item['ten'] ?: ($exam->title ?? '');
                                $item['question_count'] = ($exam->mc_count ?? 0) + ($exam->essay_count ?? 0);
                                $item['description'] = $exam->description ?? '';
                                $item['thoi_gian_phut'] = $exam->duration_minutes ?? 0;
                                $item['so_lan_thi_toi_da'] = $exam->max_attempts ?? 0;
                                $item['diem_toi_da'] = $exam->total_score ?? 0;
                                $item['diem_dung'] = 0;
                                $item['diem_sai'] = 0;
                                $item['pass_score'] = $exam->pass_score ?? 50;
                            }
                        } else {
                            if ($quiz = $allDethi->get($sourceId)) {
                                $item['ten'] = $item['ten'] ?: ($quiz->ten ?? '');
                                $item['question_count'] = $quiz->so_cau ?? 0;
                                $item['description'] = $quiz->mo_ta ?? '';
                                $item['thoi_gian_phut'] = $quiz->thoi_gian_phut ?? 0;
                                $item['so_lan_thi_toi_da'] = $quiz->so_lan_thi_toi_da ?? 0;
                                $item['diem_toi_da'] = $quiz->diem_toi_da ?? 0;
                                $item['diem_dung'] = $quiz->diem_dung ?? 0;
                                $item['diem_sai'] = $quiz->diem_sai ?? 0;
                            }
                        }
                    } elseif (in_array($type, ['doc', 'flashcard', 'dialogue', 'vocabulary'], true)) {
                        $doc = $allTailieu->get((int)$sourceId);

                        if (!$doc && !empty($sourceId)) {
                            $rawName = (string)($rawItem['name'] ?? '');
                            $doc = $tailieuByFileName[(string)$sourceId]
                                ?? ('' !== $rawName ? ($tailieuByTen[$rawName] ?? null) : null);
                        }

                        if ($doc) {
                            $item['ten'] = $item['ten'] ?: ($doc->ten ?? '');

                            if ('Undefined array key' === $item['ten']) {
                                $item['ten'] = $doc->ten ?? 'Tài liệu';
                            }

                            $item['description'] = $doc->mo_ta ?? '';

                            if (in_array($type, ['flashcard', 'dialogue', 'vocabulary'], true) || in_array($doc->loai ?? null, ['flashcard', 'dialogue', 'vocabulary'], true)) {
                                $item['type'] = in_array($doc->loai ?? null, ['flashcard', 'dialogue', 'vocabulary'], true) ? $doc->loai : $type;
                                $item['url'] = $doc->file_path ?? '';
                                $namePath = parse_url($doc->file_name ?? '', PHP_URL_PATH) ?: ($doc->file_name ?? '');
                                $filePath = parse_url($doc->file_path ?? '', PHP_URL_PATH) ?: ($doc->file_path ?? '');
                                $item['file_ext'] = strtolower(pathinfo($namePath, PATHINFO_EXTENSION)
                                    ?: pathinfo($filePath, PATHINFO_EXTENSION));
                                $item['flashcards_payload'] = 'flashcard' === $item['type'] ? ($doc->payload ?? null) : null;
                                $item['dialogue_payload'] = 'dialogue' === $item['type'] ? ($doc->payload ?? null) : null;
                                $item['vocabulary_payload'] = 'vocabulary' === $item['type'] ? ($doc->payload ?? null) : null;
                            } else {
                                $item['url'] = $this->resolveDocumentPlaybackUrl($doc);
                                $namePath = parse_url($doc->file_name ?? '', PHP_URL_PATH) ?: ($doc->file_name ?? '');
                                $filePath = parse_url($doc->file_path ?? '', PHP_URL_PATH) ?: ($doc->file_path ?? '');
                                $item['file_ext'] = strtolower(pathinfo($namePath, PATHINFO_EXTENSION)
                                    ?: pathinfo($filePath, PATHINFO_EXTENSION));
                                $item['storage_type'] = $doc->storage_type ?? 'public';

                                if ('pdf' === $item['file_ext']) {
                                    $item['url'] = url('/admincp/center/tai-lieu/' . $doc->id . '/preview-pdf');
                                }
                            }
                        }

                        if ('flashcard' === $type && !empty($rawItem['program_flashcard_copy']) && !empty($rawItem['flashcards_payload'])) {
                            $item['program_flashcard_copy'] = true;
                            $item['flashcards_payload'] = $rawItem['flashcards_payload'];
                        }

                        if ('dialogue' === $item['type'] && !empty($rawItem['program_dialogue_copy']) && !empty($rawItem['dialogue_payload'])) {
                            $item['program_dialogue_copy'] = true;
                            $item['dialogue_payload'] = $rawItem['dialogue_payload'];
                        }

                        if ('vocabulary' === $item['type'] && !empty($rawItem['program_vocabulary_copy']) && !empty($rawItem['vocabulary_payload'])) {
                            $item['program_vocabulary_copy'] = true;
                            $item['vocabulary_payload'] = $rawItem['vocabulary_payload'];
                        }
                    }

                    if (($item['ten'] ?? '') === 'Undefined array key') {
                        $item['ten'] = 'Nội dung chưa đặt tên';
                    }

                    $formattedItems[] = $item;
                    $allItems[] = $item;
                }

                $formattedSessions[] = [
                    'ten' => $session['title'] ?? 'Buổi ' . ($sessionIdx + 1),
                    'items' => $formattedItems,
                ];
            }

            $total_sessions += count($formattedSessions);

            $subjects[] = [
                'id' => $subject->id,
                'ten' => $subject->ten_monhoc,
                'mo_ta' => $subject->mo_ta,
                'sessions' => $formattedSessions,
            ];
        }

        $standaloneExamsDb = DB::table('table_center_program_exam AS pe')
            ->join('table_center_exam AS dt', 'pe.exam_id', '=', 'dt.id')
            ->where('pe.program_id', $id)
            ->orderBy('pe.thu_tu')
            ->select('dt.*')
            ->get();

        $standaloneExams = [];

        foreach ($standaloneExamsDb as $exam) {
            $item = [
                'id' => 'standalone_exam_' . $exam->id,
                'source_id' => $exam->id,
                'ten' => $exam->title ?? '',
                'type' => 'center_exam',
                'url' => '',
                'duration' => 0,
                'completed' => false,
                'question_count' => ($exam->mc_count ?? 0) + ($exam->essay_count ?? 0),
                'description' => $exam->description ?? '',
                'thoi_gian_phut' => $exam->duration_minutes ?? 0,
                'so_lan_thi_toi_da' => $exam->max_attempts ?? 0,
                'diem_toi_da' => $exam->total_score ?? 0,
                'diem_dung' => 0,
                'diem_sai' => 0,
                'pass_score' => $exam->pass_score ?? 50,
            ];

            $standaloneExams[] = $item;
            $allItems[] = $item;
        }

        $current_item_id = $allItems[0]['id'] ?? '';
        $current_title = $allItems[0]['ten'] ?? '';
        $current_url = $allItems[0]['url'] ?? '';
        $current_desc = $allItems[0]['description'] ?? '';
        $attachments = [];
        $subjectDbRows = $this->chuongTrinhRepository->getProgramSubjectsWithMaterials($id);

        $seenNames = [];

        foreach ($subjectDbRows as $subRow) {
            if (empty($subRow->giao_trinh_files)) {
                continue;
            }

            $files = array_filter(explode(',', $subRow->giao_trinh_files));

            foreach ($files as $fileName) {
                $fileName = trim($fileName);

                if (!$fileName) {
                    continue;
                }

                $ext = strtolower(pathinfo(parse_url($fileName, PHP_URL_PATH) ?: $fileName, PATHINFO_EXTENSION));
                $isUrl = str_starts_with($fileName, 'http://') || str_starts_with($fileName, 'https://');
                $filePath = $isUrl
                    ? $fileName
                    : (str_starts_with($fileName, 'center_monhoc/') ? $fileName : 'center_monhoc/' . $fileName);
                $taiLieuRow = $tailieuByFilePath[$filePath]
                    ?? $tailieuByFileName[$fileName]
                    ?? $tailieuByFileName[basename($fileName)]
                    ?? null;

                $displayName = $taiLieuRow ? $taiLieuRow->ten : $fileName;
                $realUrl = $taiLieuRow && $taiLieuRow->file_path
                    ? $this->resolveStorageUrl($taiLieuRow->file_path)
                    : asset('storage/' . $filePath);

                $dupKey = $subRow->id . '_' . $displayName;

                if (isset($seenNames[$dupKey])) {
                    continue;
                }

                $seenNames[$dupKey] = true;

                $attachments[] = [
                    'name' => $displayName,
                    'url' => $realUrl,
                    'ext' => $ext,
                    'subject_id' => $subRow->id,
                    'subject' => $subRow->ten_monhoc,
                    'tailieu_id' => $taiLieuRow->id ?? null,
                ];
            }
        }

        $total_items_count = count($allItems);
        $attachments_count = count($attachments);

        return compact(
            'program',
            'subjects',
            'standaloneExams',
            'current_item_id',
            'current_title',
            'current_url',
            'current_desc',
            'total_sessions',
            'attachments',
            'total_items_count',
            'attachments_count',
            'hvBase'
        );
    }

    /**
     * Get program detail data for display.
     *
     * @param int $id
     * @param Request $request
     *
     * @return array
     */
    public function getProgramDetailData(int $id, Request $request): array
    {
        $filters = $this->detailValidator->validateShow($request);
        $tab = $filters['tab'] ?? null;
        $page = (int)($filters['page'] ?? 1);
        $revisionId = isset($filters['revision']) ? (int)$filters['revision'] : null;

        $program = $this->chuongTrinhRepository->getProgramDetailById($id);

        if (!$program) {
            abort(404);
        }

        $hocphans = $this->chuongTrinhRepository->getProgramHocPhans($id);
        $cdrs = $this->chuongTrinhRepository->getProgramCdrsByProgramId($id);

        $hocphan_count = $hocphans->count();
        $cdr_count = $cdrs->count();
        $lop_count = $this->chuongTrinhRepository->getProgramLopCount($id);
        $baigiang_count = $this->chuongTrinhRepository->getProgramBaiGiangCount($id);
        $linked_courses = $this->chuongTrinhRepository->getProgramLinkedCourses($id);

        $program->hocphan_count = $hocphan_count;
        $program->cdr_count = $cdr_count;
        $program->created_at_display = !empty($program->created_at)
            ? Carbon::parse($program->created_at)->format('d/m/Y')
            : null;
        $reviewData = $this->getStudentReviewsListData($id, $tab, $page);

        return array_merge(
            compact(
                'program',
                'hocphans',
                'cdrs',
                'hocphan_count',
                'cdr_count',
                'lop_count',
                'baigiang_count',
                'linked_courses'
            ),
            $this->programOverviewService->getDetailViewData($program),
            $this->getLearningRulesData($program),
            $this->getFaqDetailData($id),
            $this->programVersionService->getRevisionHistoryData($program, $revisionId),
            $this->programContactService->getContactDetailData($id),
            $reviewData
        );
    }

    /**
     * Extract learning rules accordion data for program detail.
     *
     * @param object $program
     *
     * @return array
     */
    public function getLearningRulesData(object $program): array
    {
        return $this->learningRulesService->getLearningRulesData($program);
    }

    /**
     * Extract FAQ accordion data for program detail.
     *
     * @param int $programId
     *
     * @return array
     */
    public function getFaqDetailData(int $programId): array
    {
        return $this->programFaqService->getFaqDetailData($programId);
    }

    /**
     * Extract student review list data for program detail.
     *
     * @param int $programId
     * @param string|null $tab
     * @param int $page
     *
     * @return array
     */
    public function getStudentReviewsListData(int $programId, ?string $tab = null, int $page = 1): array
    {
        return $this->programReviewService->getStudentReviewsDetailData($programId, $tab, $page);
    }

    /**
     * Get detail json data.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function getDetailJsonData(int $id): ?array
    {
        $program = DB::table('table_center_program')->where('id', $id)->whereNull('deleted_at')->first();

        if (!$program) {
            return null;
        }

        $hocphans = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS hp', 'ph.id_hocphan', '=', 'hp.id')
            ->where('ph.program_id', $id)
            ->orderBy('ph.thu_tu')
            ->select('hp.id', 'hp.ma_monhoc AS mahocphan', 'hp.ten_monhoc AS tenhocphan', 'hp.so_tin_chi AS soTC', 'ph.bat_buoc', 'ph.id_hocphan')
            ->get();

        $cdrs = DB::table('table_center_program_cdr')
            ->where('program_id', $id)->orderBy('thu_tu')->get();

        $faqs = $this->chuongTrinhRepository->getActiveFaqsByProgramId($id);

        $lessons = DB::table('table_center_baigiang AS b')
            ->join('table_center_program_hocphan AS ph', 'b.monhoc_id', '=', 'ph.id_hocphan')
            ->where('ph.program_id', $id)->where('b.is_active', 1)->select('b.*')->distinct()->orderBy('b.id')
            ->get();

        $hocphan_count = $hocphans->count();
        $cdr_count = $cdrs->count();
        $lop_count = DB::table('table_center_lophocphan')->where('program_id', $id)->whereNull('deleted_at')->count();
        $baigiang_count = $lessons->count();
        $sv_count = DB::table('table_center_sv_lophocphan AS slhp')
            ->join('table_center_lophocphan AS lhp', 'slhp.center_lhp_id', '=', 'lhp.id')
            ->where('lhp.program_id', $id)->whereNull('lhp.deleted_at')
            ->distinct()->count('slhp.masv');

        $contactGroups = $this->programContactService->getContactGroups($id);

        return compact(
            'program',
            'hocphans',
            'cdrs',
            'faqs',
            'lessons',
            'hocphan_count',
            'cdr_count',
            'lop_count',
            'baigiang_count',
            'sv_count',
            'contactGroups'
        );
    }

    /**
     * @param object $lecture
     *
     * @return string
     */
    private function resolveLecturePlaybackUrl(object $lecture): string
    {
        $storageType = $lecture->storage_type ?? 'public';

        if ('r2_protected' === $storageType) {
            return '';
        }

        if (!empty($lecture->url)) {
            return $this->resolveStorageUrl($lecture->url);
        }

        $filePath = $lecture->file_path ?? '';

        if (empty($filePath)) {
            return '';
        }

        return $this->resolveStorageUrl($filePath);
    }

    /**
     * @param object $document
     *
     * @return string
     */
    private function resolveDocumentPlaybackUrl(object $document): string
    {
        $filePath = $document->file_path ?? '';

        if (!empty($filePath)) {
            return $this->resolveStorageUrl($filePath);
        }

        if (!empty($document->file_name)) {
            return $this->resolveStorageUrl('center_tailieu/' . ltrim($document->file_name, '/'));
        }

        return '';
    }

    /**
     * Resolve a file_path into a full URL for storage files.
     *
     * @param string $filePath
     *
     * @return string
     */
    private function resolveStorageUrl(string $filePath): string
    {
        if (str_starts_with($filePath, 'http://') || str_starts_with($filePath, 'https://')) {
            return $filePath;
        }

        $filePath = ltrim($filePath, '/');

        if (str_starts_with($filePath, 'storage/')) {
            return asset($filePath);
        }

        return asset('storage/' . $filePath);
    }

    /**
     * Build program subject select options.
     *
     * @param iterable $subjects
     *
     * @return array
     */
    private function buildProgramSubjectSelectOptions(iterable $subjects): array
    {
        return collect($subjects)->map(function (object $subject): array {
            $code = $subject->mahocphan ?? ($subject->ma_monhoc ?? '');
            $name = $subject->tenhocphan ?? ($subject->ten_monhoc ?? '');
            $label = ($code ? $code . ' — ' : '') . $name;

            return [
                'value' => (string)$subject->id,
                'label' => $label,
                'title' => $label,
                'attributes' => [
                    'data-name' => $name,
                    'data-ma' => $code,
                    'data-sessions' => $subject->sessions_json ?? '[]',
                    'data-giao_trinh' => $subject->giao_trinh_files ?? '',
                ],
            ];
        })->all();
    }

    /**
     * Build program exam select options.
     *
     * @param iterable $exams
     *
     * @return array
     */
    private function buildProgramExamSelectOptions(iterable $exams): array
    {
        return collect($exams)->map(function (object $exam): array {
            return [
                'value' => (string)$exam->id,
                'label' => $exam->ten,
                'title' => $exam->ten,
                'attributes' => ['data-name' => $exam->ten],
            ];
        })->all();
    }

    /**
     * Build program survey select options.
     *
     * @param iterable $surveys
     *
     * @return array
     */
    private function buildProgramSurveySelectOptions(iterable $surveys): array
    {
        return collect($surveys)->map(function (object $survey): array {
            return [
                'value' => (string)$survey->id,
                'label' => $survey->tenmau,
                'title' => $survey->tenmau,
                'attributes' => ['data-name' => $survey->tenmau],
            ];
        })->all();
    }

    /**
     * Build hierarchical category select options for program forms.
     *
     * @param Collection $categories
     *
     * @return array<int, array{value: string, label: string, title: string}>
     */
    private function buildProgramCategorySelectOptions(Collection $categories): array
    {
        $byParent = $categories->groupBy(fn (object $c) => (string)($c->parent_id ?? 0));
        $result = [];

        $walk = function (string $parentId, int $depth) use (&$walk, &$result, $byParent): void {
            foreach ($byParent->get($parentId, collect()) as $category) {
                $prefix = $depth > 0 ? str_repeat('— ', $depth) : '';
                $result[] = [
                    'value' => (string)$category->id,
                    'label' => $prefix . (string)$category->ten,
                    'title' => (string)$category->ten,
                ];
                $walk((string)$category->id, $depth + 1);
            }
        };

        $walk('0', 0);

        $visitedIds = array_column($result, 'value');

        foreach ($categories as $category) {
            if (!in_array((string)$category->id, $visitedIds, true)) {
                $result[] = [
                    'value' => (string)$category->id,
                    'label' => (string)$category->ten,
                    'title' => (string)$category->ten,
                ];
            }
        }

        return $result;
    }
}
