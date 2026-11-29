<?php

namespace App\Handler\Center\BaiTapVeNha;

use App\Constants\CenterHomeworkConstants;
use App\Helpers\CenterHomeworkFileTypeHelper;
use App\Repository\Center\BaiTapVeNhaRepository;
use App\Services\Center\ProgramContentSnapshotService;
use App\Validators\Request\CenterProgramContentSnapshotValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use stdClass;
use Throwable;

class BaiTapVeNhaHandler
{
    private const OBJECTIVE_TYPES = [
        'CHON_MOT',
        '1_LUA_CHON',
        'AUDIO_CHON_TRANH',
        'CHON_NHIEU',
        'NHIEU_LUA_CHON',
    ];
    private const NESTED_CHILD_TYPES = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];

    private array $tableColumnsCache = [];

    public function __construct(
        private readonly BaiTapVeNhaRepository $repository,
        private readonly ProgramContentSnapshotService $programContentSnapshotService,
        private readonly CenterProgramContentSnapshotValidator $programContentSnapshotValidator
    ) {
    }

    /**
     * Create an independent homework copy for program editing.
     *
     * @param int $sourceId
     * @param int $programId
     * @param Request $request
     *
     * @return array|null
     */
    public function copyForProgram(int $sourceId, int $programId, Request $request): ?array
    {
        $position = $this->programContentSnapshotValidator->validate($request);

        return $this->programContentSnapshotService->createHomework($sourceId, $programId, $position, (string)session('emailtrungtam'));
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    public function getIndexData(Request $request): array
    {
        $dateField = $request->input('date_field', 'created_at');
        $dateField = in_array($dateField, ['created_at', 'han_nop'], true) ? $dateField : 'created_at';
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $programId = $request->filled('program_id') ? (int)$request->input('program_id') : null;
        $search = trim((string)$request->input('search'));
        $type = $request->input('type');

        $homeworks = DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS lp', 'l.program_id', '=', 'lp.id')
            ->leftJoin('table_center_program AS lkp', 'kh.program_id', '=', 'lkp.id')
            ->leftJoin('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->select(
                'bt.id',
                'bt.ten',
                'bt.loai_bai_tap',
                'bt.trang_thai',
                'bt.file_path',
                'bt.file_name',
                'bt.total_score',
                'bt.ti_le_dat',
                'bt.max_attempts',
                'bt.auto_question_count',
                'bt.essay_question_count',
                DB::raw('COALESCE(p.ten, lp.ten, lkp.ten) AS ten_chuong_trinh'),
                DB::raw('COALESCE(bt.program_id, l.program_id, kh.program_id) AS resolved_program_id'),
                DB::raw('(SELECT COUNT(DISTINCT btn.masv) FROM table_center_bai_tap_nop AS btn WHERE btn.bai_tap_id = bt.id) AS so_bai_nop'),
                DB::raw('(SELECT COUNT(*) FROM table_center_bai_tap_nop AS btn WHERE btn.bai_tap_id = bt.id AND btn.ngay_nop IS NOT NULL) AS so_luot_lam')
            )->where('bt.is_program_snapshot', false);

        if ($programId) {
            $homeworks->whereRaw('COALESCE(bt.program_id, l.program_id, kh.program_id) = ?', [$programId]);
        }

        if ('' !== $search) {
            $homeworks->where('bt.ten', 'like', '%' . $search . '%');
        }

        if (!empty($fromDate)) {
            $homeworks->whereDate("bt.{$dateField}", '>=', $fromDate);
        }

        if (!empty($toDate)) {
            $homeworks->whereDate("bt.{$dateField}", '<=', $toDate);
        }

        if ('objective' === $type) {
            $homeworks->where('bt.loai_bai_tap', 'quiz')
                ->where('bt.auto_question_count', '>', 0)
                ->where('bt.essay_question_count', 0);
        } elseif ('essay' === $type) {
            $homeworks->where(function ($q) {
                $q->where('bt.loai_bai_tap', 'file')
                  ->orWhere(function ($q2) {
                      $q2->where('bt.loai_bai_tap', 'quiz')
                         ->where('bt.auto_question_count', 0)
                         ->where('bt.essay_question_count', '>', 0);
                  });
            });
        } elseif ('mixed' === $type) {
            $homeworks->where('bt.loai_bai_tap', 'quiz')
                ->where('bt.auto_question_count', '>', 0)
                ->where('bt.essay_question_count', '>', 0);
        }

        $statsQuery = clone $homeworks;
        $allFilteredHomeworks = $statsQuery->select('bt.loai_bai_tap', 'bt.auto_question_count', 'bt.essay_question_count')->get();

        $stats = [
            'total' => $allFilteredHomeworks->count(),
            'objective' => 0,
            'essay' => 0,
            'mixed' => 0,
        ];

        foreach ($allFilteredHomeworks as $h) {
            if ('quiz' === $h->loai_bai_tap) {
                $auto = (int)($h->auto_question_count ?? 0);
                $essay = (int)($h->essay_question_count ?? 0);

                if ($auto > 0 && $essay > 0) {
                    $stats['mixed']++;
                } elseif ($auto > 0) {
                    $stats['objective']++;
                } else {
                    $stats['essay']++;
                }
            } else {
                $stats['essay']++;
            }
        }

        $homeworks = $homeworks
            ->orderBy('bt.created_at', 'desc')
            ->paginate(12)
            ->appends($request->query());

        $this->attachIndexPageRelations($homeworks);

        $programs = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get();

        $subjects = DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get();

        $audioLectures = DB::table('table_center_baigiang')
            ->where('loai', 'audio')
            ->orderBy('ten')
            ->select('id', 'ten', DB::raw('COALESCE(url, file_path) AS url'))
            ->get();

        $filters = [
            'date_field' => $dateField,
            'from_date' => $fromDate,
            'to_date' => $toDate,
            'program_id' => $programId,
            'search' => $search,
            'type' => $type,
            'has_filter' => $programId || '' !== $search || !empty($fromDate) || !empty($toDate) || !empty($type),
        ];

        return compact('homeworks', 'programs', 'subjects', 'audioLectures', 'filters', 'stats');
    }

    /**
     * @param Request $r
     *
     * @throws Throwable
     *
     * @return int
     */
    public function store(Request $r): int
    {
        DB::beginTransaction();

        try {
            $loai = $this->normalizeHomeworkType($r->loai_bai_tap);
            $classId = $r->filled('center_lhp_id') ? (int)$r->input('center_lhp_id') : null;
            $programId = $classId ? null : ($r->filled('program_id') ? (int)$r->input('program_id') : null);
            $gradeMethod = 'gv';
            $selectedQuestions = $r->input('selected_questions', []);
            $configuredTotalScore = $this->resolveConfiguredHomeworkTotalScore($r);
            $passPercent = $this->normalizePassPercent($r->input('ti_le_dat', 50));
            $maxAttempts = $this->resolveHomeworkMaxAttempts($loai, $r->input('max_attempts', 1));

            $baiTapId = DB::table('table_center_bai_tap')->insertGetId($this->filterTablePayload('table_center_bai_tap', [
                'ten' => $r->ten,
                'mo_ta' => $r->mo_ta,
                'loai_bai_tap' => $loai,
                'program_id' => $programId,
                'center_lhp_id' => $classId,
                'hocphan_id' => null,
                'baigiang_id' => null,
                'grade_method' => $gradeMethod,
                'enable_ai_grade' => 0,
                'monhoc_id' => $r->monhoc_id ?: null,
                'ngay_giao' => $this->normalizeScheduleDateTime($r->ngay_giao),
                'han_nop' => $this->normalizeScheduleDateTime($r->han_nop),
                'trang_thai' => $r->trang_thai ?? 'published',
                'max_file_size' => $r->max_file_size ?: null,
                'allowed_file_types' => CenterHomeworkFileTypeHelper::toCsv($r->allowed_file_types),
                'result_publish_mode' => 'manual_publish',
                'show_partial_auto_score' => 0,
                'total_score' => $configuredTotalScore,
                'auto_score_max' => 0,
                'essay_score_max' => 0,
                'ti_le_dat' => $passPercent,
                'max_attempts' => $maxAttempts,
                'created_by' => session('emailtrungtam'),
                'created_at' => now(),
                'updated_at' => now(),
            ]));

            $this->assertHomeworkMode($loai, $selectedQuestions);

            if ($r->has('items') && is_array($r->items)) {
                $thu_tu = 1;
                $itemsData = [];

                foreach ($r->items as $item) {
                    if (!empty($item['noi_dung'])) {
                        $itemsData[] = [
                            'bai_tap_id' => $baiTapId,
                            'noi_dung' => $item['noi_dung'],
                            'ghi_chu' => $item['ghi_chu'] ?? '',
                            'thu_tu' => $thu_tu++,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($itemsData)) {
                    DB::table('table_center_bai_tap_items')->insert($itemsData);
                }
            }

            $filesData = $this->buildHomeworkFilesData($r, $baiTapId);

            if (!empty($filesData)) {
                DB::table('table_center_bai_tap_files')->insert($filesData);
            }

            $groupIds = $this->extractHomeworkGroupIds($selectedQuestions);
            $questionsData = $this->buildHomeworkQuestionRows($selectedQuestions, $baiTapId);

            if (!empty($questionsData)) {
                DB::table('table_center_bai_tap_questions')->insert($questionsData);
            }

            $selectedRefs = $this->extractHomeworkSelectedRefs($selectedQuestions);

            if (!empty($groupIds) || !empty($selectedRefs)) {
                DB::table('table_center_bai_tap')
                    ->where('id', $baiTapId)
                    ->update($this->filterTablePayload('table_center_bai_tap', [
                        'rubric' => json_encode([
                            'question_group_ids' => $groupIds,
                            'selected_question_refs' => $selectedRefs,
                        ], JSON_UNESCAPED_UNICODE),
                        'updated_at' => now(),
                    ]));
            }

            $this->syncHomeworkQuestionConfig($baiTapId, $loai, (string)$r->input('result_publish_mode', 'manual_publish'), $r);

            DB::commit();

            return $baiTapId;
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Save program-specific question editing data.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return array
     */
    public function saveProgramQuestionOverride(Request $request): array
    {
        $homeworkId = (int)$request->input('homework_id');

        if ($request->boolean('enable_editing')) {
            if ($homeworkId <= 0 || !$this->repository->enableProgramQuestionEditing($homeworkId)) {
                throw new Exception('Không thể bật chỉnh sửa riêng cho bài tập này.');
            }

            return ['homework_id' => $homeworkId, 'editing_enabled' => true];
        }

        $question = $request->input('question');

        if ($homeworkId <= 0 || !is_array($question)) {
            throw new Exception('Nội dung câu hỏi cần lưu không hợp lệ.');
        }

        $source = strtolower((string)($question['source'] ?? ''));
        $identity = 'group_item' === $source ? trim((string)($question['ref_id'] ?? '')) : trim((string)($question['id'] ?? ''));

        if (!in_array($source, ['bank', 'group', 'group_item'], true) || '' === $identity) {
            throw new Exception('Nội dung câu hỏi cần lưu không hợp lệ.');
        }

        if (!$this->repository->saveProgramQuestionOverride($homeworkId, $question)) {
            throw new Exception('Không thể lưu nội dung câu hỏi riêng cho chương trình.');
        }

        return ['homework_id' => $homeworkId, 'saved' => true];
    }

    /**
     * Create a reusable homework and a private program snapshot.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return array
     */
    public function storeForProgram(Request $request): array
    {
        $programId = (int)$request->input('program_id');

        if ($programId <= 0) {
            throw new Exception('Vui lòng lưu chương trình trước khi tạo BTVN riêng.');
        }

        return DB::transaction(function () use ($request, $programId): array {
            $originalRequest = clone $request;
            $originalRequest->merge(['program_id' => null]);
            $originalId = $this->store($originalRequest);
            $snapshot = $this->repository->copyForProgram(
                $originalId,
                $programId,
                (string)session('emailtrungtam'),
                true
            );

            if (!$snapshot) {
                throw new Exception('Không thể tạo bản BTVN riêng cho chương trình.');
            }

            return [
                'id' => $snapshot['id'],
                'original_id' => $originalId,
                'ten' => $snapshot['ten'],
            ];
        });
    }

    /**
     * @return array
     */
    public function getCreateData(): array
    {
        $homework = new stdClass();
        $homework->id = null;
        $homework->ten = '';
        $homework->mo_ta = '';
        $homework->loai_bai_tap = 'file';
        $homework->program_id = null;
        $homework->trang_thai = 'published';
        $homework->total_questions = 0;
        $homework->total_score = null;
        $homework->auto_question_count = 0;
        $homework->auto_score_max = null;
        $homework->essay_question_count = 0;
        $homework->essay_score_max = null;
        $homework->result_publish_mode = 'manual_publish';
        $homework->ti_le_dat = 50;
        $homework->max_attempts = 1;
        $homework->max_file_size = null;
        $homework->allowed_file_types = '';

        $items = collect();
        $files = collect();
        $programs = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get();
        $subjects = DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get();
        $selectedQuestions = [];
        $audioLectures = DB::table('table_center_baigiang')
            ->where('loai', 'audio')
            ->orderBy('ten')
            ->select('id', 'ten', DB::raw('COALESCE(url, file_path) AS url'))
            ->get();
        $pageMode = 'create';

        return compact(
            'homework',
            'items',
            'files',
            'programs',
            'subjects',
            'selectedQuestions',
            'audioLectures',
            'pageMode'
        );
    }

    /**
     * @param int $id
     *
     * @return array|null
     */
    public function getDetailData(int $id): ?array
    {
        $homework = DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->leftJoin('table_center_program AS lp', 'l.program_id', '=', 'lp.id')
            ->leftJoin('table_center_program AS lkp', 'kh.program_id', '=', 'lkp.id')
            ->leftJoin('table_center_program AS p', 'bt.program_id', '=', 'p.id')
            ->select(
                'bt.id',
                'bt.ten',
                'bt.mo_ta',
                'bt.loai_bai_tap',
                'bt.trang_thai',
                'bt.file_path',
                'bt.file_name',
                'bt.total_score',
                'bt.ti_le_dat',
                DB::raw('COALESCE(p.ten, lp.ten, lkp.ten) AS ten_chuong_trinh')
            )
            ->where('bt.id', $id)
            ->first();

        if (!$homework) {
            return null;
        }

        $status = (string)($homework->trang_thai ?? CenterHomeworkConstants::STATUS_DRAFT);
        $homework->card_status_label = CenterHomeworkConstants::STATUS_LABELS[$status] ?? $status;
        $homework->card_status_icon = CenterHomeworkConstants::STATUS_ICONS[$status] ?? 'fa-file-text-o';

        $items = DB::table('table_center_bai_tap_items')
            ->where('bai_tap_id', $id)
            ->orderBy('thu_tu')
            ->get();

        $files = DB::table('table_center_bai_tap_files')
            ->where('bai_tap_id', $id)
            ->orderBy('thu_tu')
            ->get();

        $questions = $this->loadHomeworkQuestions($id);

        $submissionStats = DB::table('table_center_bai_tap_nop')
            ->where('bai_tap_id', $id)
            ->selectRaw('COUNT(*) AS total, COUNT(diem) AS graded, AVG(diem) AS avg_score')
            ->first();

        $recentSubmissions = DB::table('table_center_bai_tap_nop AS n')
            ->leftJoin('table_sinhvien AS sv', 'n.masv', '=', 'sv.masv')
            ->where('n.bai_tap_id', $id)
            ->orderByDesc('n.ngay_nop')
            ->limit(5)
            ->select(
                'n.masv',
                'n.diem',
                'n.ngay_nop',
                'n.ngay_cham',
                DB::raw("TRIM(CONCAT(COALESCE(sv.hodem, ''), ' ', COALESCE(sv.ten, ''))) AS ten_sinh_vien")
            )
            ->get();

        return [
            'homework' => $homework,
            'items' => $items,
            'files' => $files,
            'questions' => $questions,
            'submission_stats' => [
                'total' => (int)($submissionStats->total ?? 0),
                'graded' => (int)($submissionStats->graded ?? 0),
                'avg_score' => null !== $submissionStats->avg_score ? round((float)$submissionStats->avg_score, 2) : null,
            ],
            'recent_submissions' => $recentSubmissions,
        ];
    }

    /**
     * @param int $id
     *
     * @return array|null
     */
    public function getEditData(int $id): ?array
    {
        $homework = DB::table('table_center_bai_tap AS bt')
            ->leftJoin('table_center_lophocphan AS l', 'bt.center_lhp_id', '=', 'l.id')
            ->leftJoin('table_center_khoa_hoc AS kh', 'l.khoa_hoc_id', '=', 'kh.id')
            ->select(
                'bt.id',
                'bt.ten',
                'bt.mo_ta',
                'bt.ngay_giao',
                'bt.han_nop',
                'bt.program_id',
                'bt.loai_bai_tap',
                'bt.trang_thai',
                'bt.allowed_file_types',
                'bt.max_file_size',
                'bt.max_attempts',
                'bt.auto_question_count',
                'bt.essay_question_count',
                'bt.total_questions',
                'bt.auto_score_max',
                'bt.essay_score_max',
                'bt.total_score',
                'bt.ti_le_dat',
                'bt.result_publish_mode',
                'bt.rubric',
                DB::raw('COALESCE(bt.program_id, l.program_id, kh.program_id) AS resolved_program_id')
            )
            ->where('bt.id', $id)
            ->first();

        if (!$homework) {
            return null;
        }

        $homework->allowed_file_types = CenterHomeworkFileTypeHelper::toCsv($homework->allowed_file_types);
        $homework->ti_le_dat = isset($homework->ti_le_dat) && null !== $homework->ti_le_dat
            ? $this->normalizePassPercent($homework->ti_le_dat)
            : 50;
        $homework->max_attempts = max(1, (int)($homework->max_attempts ?? 1));
        $items = DB::table('table_center_bai_tap_items')
            ->where('bai_tap_id', $id)
            ->orderBy('thu_tu')
            ->get();

        $files = DB::table('table_center_bai_tap_files')
            ->where('bai_tap_id', $id)
            ->orderBy('thu_tu')
            ->get();

        if (!$homework->program_id && !empty($homework->resolved_program_id)) {
            $homework->program_id = $homework->resolved_program_id;
        }

        $programs = DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get();

        $subjects = DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->get();

        $selectedQuestions = $this->loadHomeworkQuestions($id);

        $audioLectures = DB::table('table_center_baigiang')
            ->where('loai', 'audio')
            ->orderBy('ten')
            ->select('id', 'ten', DB::raw('COALESCE(url, file_path) AS url'))
            ->get();

        return compact('homework', 'items', 'files', 'programs', 'subjects', 'selectedQuestions', 'audioLectures');
    }

    /**
     * @param Request $r
     * @param int $id
     *
     * @throws Throwable
     *
     * @return void
     */
    public function update(Request $r, int $id): void
    {
        DB::beginTransaction();

        try {
            $loai = $this->normalizeHomeworkType($r->loai_bai_tap);
            $ownership = $this->repository->findOwnership($id);
            $classId = $ownership?->center_lhp_id ? (int)$ownership->center_lhp_id : ($r->filled('center_lhp_id') ? (int)$r->input('center_lhp_id') : null);
            $programId = $classId ? null : ($r->filled('program_id') ? (int)$r->input('program_id') : ($ownership?->program_id ? (int)$ownership->program_id : null));
            $gradeMethod = 'gv';
            $selectedQuestions = $r->input('selected_questions', []);
            $configuredTotalScore = $this->resolveConfiguredHomeworkTotalScore($r);
            $passPercent = $this->normalizePassPercent($r->input('ti_le_dat', 50));
            $maxAttempts = $this->resolveHomeworkMaxAttempts($loai, $r->input('max_attempts', 1));

            $this->assertHomeworkMode($loai, $selectedQuestions);

            $updateData = $this->filterTablePayload('table_center_bai_tap', [
                'ten' => $r->ten,
                'mo_ta' => $r->mo_ta,
                'loai_bai_tap' => $loai,
                'program_id' => $programId,
                'center_lhp_id' => $classId,
                'hocphan_id' => null,
                'baigiang_id' => null,
                'grade_method' => $gradeMethod,
                'enable_ai_grade' => 0,
                'monhoc_id' => null,
                'ngay_giao' => $this->normalizeScheduleDateTime($r->ngay_giao),
                'han_nop' => $this->normalizeScheduleDateTime($r->han_nop),
                'trang_thai' => $r->trang_thai ?? 'published',
                'max_file_size' => $r->max_file_size ?: null,
                'allowed_file_types' => CenterHomeworkFileTypeHelper::toCsv($r->allowed_file_types),
                'total_score' => $configuredTotalScore,
                'show_partial_auto_score' => 0,
                'ti_le_dat' => $passPercent,
                'max_attempts' => $maxAttempts,
                'updated_at' => now(),
            ]);

            DB::table('table_center_bai_tap')
                ->where('id', $id)
                ->update($updateData);

            DB::table('table_center_bai_tap_items')
                ->where('bai_tap_id', $id)
                ->delete();

            if ($r->has('items') && is_array($r->items)) {
                $thu_tu = 1;
                $itemsData = [];

                foreach ($r->items as $item) {
                    if (!empty($item['noi_dung'])) {
                        $itemsData[] = [
                            'bai_tap_id' => $id,
                            'noi_dung' => $item['noi_dung'],
                            'ghi_chu' => $item['ghi_chu'] ?? '',
                            'thu_tu' => $thu_tu++,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }

                if (!empty($itemsData)) {
                    DB::table('table_center_bai_tap_items')->insert($itemsData);
                }
            }

            $keptFileIds = $r->input('keep_file_ids', []);

            DB::table('table_center_bai_tap_files')
                ->where('bai_tap_id', $id)
                ->whereNotIn('id', $keptFileIds)
                ->delete();

            if ($r->has('old_files') && is_array($r->old_files)) {
                foreach ($r->old_files as $fId => $fData) {
                    if (in_array($fId, $keptFileIds)) {
                        DB::table('table_center_bai_tap_files')
                            ->where('id', $fId)
                            ->update($this->filterTablePayload('table_center_bai_tap_files', [
                                'ghi_chu' => $fData['ghi_chu'] ?? '',
                            ]));
                    }
                }
            }

            $startingOrder = (int)(DB::table('table_center_bai_tap_files')
                ->where('bai_tap_id', $id)
                ->max('thu_tu') ?? 0);
            $filesData = $this->buildHomeworkFilesData($r, $id, $startingOrder);

            if (!empty($filesData)) {
                DB::table('table_center_bai_tap_files')->insert($filesData);
            }

            DB::table('table_center_bai_tap_questions')
                ->where('bai_tap_id', $id)
                ->delete();

            $groupIds = $this->extractHomeworkGroupIds($selectedQuestions);
            $questionsData = $this->buildHomeworkQuestionRows($selectedQuestions, $id);

            if (!empty($questionsData)) {
                DB::table('table_center_bai_tap_questions')->insert($questionsData);
            }

            $currentRubric = json_decode((string)(DB::table('table_center_bai_tap')->where('id', $id)->value('rubric') ?? ''), true);

            if (!is_array($currentRubric)) {
                $currentRubric = [];
            }

            $currentRubric['question_group_ids'] = $groupIds;
            $currentRubric['selected_question_refs'] = $this->extractHomeworkSelectedRefs($selectedQuestions);
            DB::table('table_center_bai_tap')
                ->where('id', $id)
                ->update($this->filterTablePayload('table_center_bai_tap', [
                    'rubric' => json_encode($currentRubric, JSON_UNESCAPED_UNICODE),
                    'updated_at' => now(),
                ]));

            $this->syncHomeworkQuestionConfig($id, $loai, (string)$r->input('result_publish_mode', 'manual_publish'), $r);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     * @param int $id
     *
     * @return void
     */
    public function destroy(int $id): void
    {
        DB::table('table_center_bai_tap_items')
            ->where('bai_tap_id', $id)
            ->delete();

        DB::table('table_center_bai_tap_files')
            ->where('bai_tap_id', $id)
            ->delete();

        DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $id)
            ->delete();

        DB::table('table_center_bai_tap')
            ->where('id', $id)
            ->delete();
    }

    /**
     * Find one homework record by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        return DB::table('table_center_bai_tap')->where('id', $id)->first();
    }

    /**
     * @param Collection $questions
     *
     * @return void
     */
    private function attachQuestionChildren(Collection $questions): void
    {
        $parentIds = $questions->pluck('id')->filter()->values();

        if ($parentIds->isEmpty()) {
            return;
        }

        $childrenByParent = DB::table('table_center_question_bank')
            ->whereIn('parent_id', $parentIds)
            ->orderBy('id')
            ->get()
            ->groupBy('parent_id');

        foreach ($questions as $question) {
            $children = ($childrenByParent[$question->id] ?? collect())->values();

            if ($children->isEmpty() && $this->usesNestedChildQuestions((string)($question->loai ?? ''))) {
                $children = collect($this->extractEmbeddedNestedChildren($question))
                    ->map(fn (array $child) => $this->normalizeEmbeddedNestedChild($child))
                    ->values();
            }

            $question->children = $children;
        }
    }

    /**
     * @param string $questionType
     *
     * @return bool
     */
    private function usesNestedChildQuestions(string $questionType): bool
    {
        return in_array(strtoupper(trim($questionType)), self::NESTED_CHILD_TYPES, true);
    }

    /**
     * @param object $question
     *
     * @return array
     */
    private function extractEmbeddedNestedChildren(object $question): array
    {
        if (is_array($question->children ?? null)) {
            return $question->children;
        }

        $options = json_decode((string)($question->options_json ?? ''), true);

        return is_array($options['children'] ?? null) ? $options['children'] : [];
    }

    /**
     * @param array $child
     *
     * @return object
     */
    private function normalizeEmbeddedNestedChild(array $child): object
    {
        $question = new stdClass();
        $question->noi_dung = $child['noi_dung'] ?? $child['content'] ?? '';
        $question->loai = strtoupper((string)($child['loai'] ?? $child['type'] ?? 'CHON_MOT'));
        $question->giai_thich = $child['giai_thich'] ?? $child['explanation'] ?? null;
        $question->dap_an_dung = null;
        $question->options_json = null;
        $question->pairs_json = null;

        $options = collect($child['options'] ?? $child['answers'] ?? [])
            ->map(function ($option, int $index) use (&$question) {
                $label = strtoupper((string)($option['label'] ?? chr(65 + $index)));

                if (!empty($option['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }

                return [
                    'label' => $label,
                    'text' => $option['text'] ?? $option['content'] ?? '',
                    'is_correct' => !empty($option['is_correct']),
                ];
            })
            ->filter(fn (array $option) => '' !== trim((string)($option['text'] ?? '')))
            ->values()
            ->all();

        $question->options_json = !empty($options) ? json_encode($options, JSON_UNESCAPED_UNICODE) : null;

        return $question;
    }

    /**
     * @param iterable $homeworks
     *
     * @return void
     */
    private function attachIndexPageRelations(iterable $homeworks): void
    {
        $homeworkIds = collect($homeworks)
            ->pluck('id')
            ->map(fn ($id) => (int)$id)
            ->filter()
            ->values()
            ->all();

        if ([] === $homeworkIds) {
            foreach ($homeworks as $homework) {
                $status = (string)($homework->trang_thai ?? CenterHomeworkConstants::STATUS_DRAFT);
                $homework->items = collect();
                $homework->files = collect();
                $homework->card_status_label = CenterHomeworkConstants::STATUS_LABELS[$status] ?? $status;
                $homework->card_status_icon = CenterHomeworkConstants::STATUS_ICONS[$status] ?? 'fa-file-text-o';
                $homework->questions = [];
            }

            return;
        }

        $itemsByHomework = $this->repository->getItemsGroupedByHomeworkIds($homeworkIds);
        $filesByHomework = $this->repository->getFilesGroupedByHomeworkIds($homeworkIds);
        $refsByHomework = $this->repository->getQuestionRefsGroupedByHomeworkIds($homeworkIds);

        $allBankIds = collect();
        $allGroupIds = collect();
        $homeworkContexts = [];

        foreach ($homeworks as $homework) {
            $homeworkId = (int)$homework->id;
            $refs = $refsByHomework->get($homeworkId, collect());
            $context = $this->resolveHomeworkQuestionContext($refs, (string)($homework->rubric ?? ''));
            $homeworkContexts[$homeworkId] = $context;
            $allBankIds = $allBankIds->merge($context['bankIds']);
            $allGroupIds = $allGroupIds->merge($context['groupIds']);
        }

        $bankQuestions = $allBankIds->isNotEmpty()
            ? DB::table('table_center_question_bank')
                ->whereIn('id', $allBankIds->unique()->values()->all())
                ->get()
                ->keyBy('id')
            : collect();

        if ($bankQuestions->isNotEmpty()) {
            $this->attachQuestionChildren($bankQuestions);
        }

        $groupQuestions = $this->loadQuestionGroups($allGroupIds->unique()->values())->keyBy('id');

        foreach ($homeworks as $homework) {
            $homeworkId = (int)$homework->id;
            $context = $homeworkContexts[$homeworkId];
            $status = (string)($homework->trang_thai ?? CenterHomeworkConstants::STATUS_DRAFT);
            $homework->items = $itemsByHomework->get($homeworkId, collect());
            $homework->files = $filesByHomework->get($homeworkId, collect());
            $homework->card_status_label = CenterHomeworkConstants::STATUS_LABELS[$status] ?? $status;
            $homework->card_status_icon = CenterHomeworkConstants::STATUS_ICONS[$status] ?? 'fa-file-text-o';
            $homework->questions = $this->buildHomeworkQuestions(
                $context['refs'],
                (string)($homework->rubric ?? ''),
                $bankQuestions,
                $groupQuestions
            );
        }
    }

    /**
     * @param Collection $refs
     * @param string $rubricJson
     *
     * @return array{refs: Collection, selectedRefs: Collection, normalizedRefs: Collection, groupIds: Collection, bankIds: Collection}
     */
    private function resolveHomeworkQuestionContext(Collection $refs, string $rubricJson): array
    {
        $rubric = json_decode($rubricJson, true);
        $selectedRefs = collect(is_array($rubric['selected_question_refs'] ?? null) ? $rubric['selected_question_refs'] : []);
        $normalizedRefs = $this->normalizeStoredHomeworkRefs($selectedRefs);
        $groupIds = collect(is_array($rubric['question_group_ids'] ?? null) ? $rubric['question_group_ids'] : [])
            ->filter()
            ->map(fn ($id) => (int)$id)
            ->values();

        if ($normalizedRefs->isNotEmpty()) {
            $bankIds = $normalizedRefs->filter(fn ($ref) => ($ref['source'] ?? 'bank') === 'bank')
                ->pluck('id')
                ->map(fn ($id) => (int)$id)
                ->filter()
                ->values();
            $groupIds = $groupIds
                ->merge($this->extractGroupIdsFromNormalizedRefs($normalizedRefs))
                ->filter()
                ->unique()
                ->values();
        } else {
            $bankIds = $refs->pluck('question_id')->filter()->values();
        }

        return [
            'refs' => $refs,
            'selectedRefs' => $selectedRefs,
            'normalizedRefs' => $normalizedRefs,
            'groupIds' => $groupIds,
            'bankIds' => $bankIds,
        ];
    }

    /**
     * @param int $homeworkId
     *
     * @return Collection
     */
    private function loadHomeworkQuestions(int $homeworkId): Collection
    {
        $refs = DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->orderBy('thu_tu')
            ->get();
        $rubricJson = (string)(DB::table('table_center_bai_tap')->where('id', $homeworkId)->value('rubric') ?? '');

        return $this->buildHomeworkQuestions($refs, $rubricJson);
    }

    /**
     * @param Collection $refs
     * @param string $rubricJson
     * @param Collection|null $prefetchedBankQuestions
     * @param Collection|null $prefetchedGroupQuestions
     *
     * @return Collection
     */
    private function buildHomeworkQuestions(
        Collection $refs,
        string $rubricJson,
        ?Collection $prefetchedBankQuestions = null,
        ?Collection $prefetchedGroupQuestions = null
    ): Collection {
        $context = $this->resolveHomeworkQuestionContext($refs, $rubricJson);
        $rubricData = json_decode($rubricJson, true) ?: [];
        $questionOverrides = is_array($rubricData['program_question_overrides'] ?? null)
            ? $rubricData['program_question_overrides']
            : [];
        $normalizedRefs = $context['normalizedRefs'];
        $groupIds = $context['groupIds'];
        $bankIds = $context['bankIds'];
        $selectedRefs = $context['selectedRefs'];

        if ($refs->isEmpty() && $groupIds->isEmpty() && $selectedRefs->isEmpty()) {
            return collect();
        }

        if (null !== $prefetchedBankQuestions) {
            $bankQuestions = $bankIds->isNotEmpty()
                ? $prefetchedBankQuestions->only($bankIds->all())
                : collect();
        } else {
            $bankQuestions = $bankIds->isNotEmpty()
                ? DB::table('table_center_question_bank')
                    ->whereIn('id', $bankIds)
                    ->get()
                    ->keyBy('id')
                : collect();

            if ($bankQuestions->isNotEmpty()) {
                $this->attachQuestionChildren($bankQuestions);
            }
        }

        if (null !== $prefetchedGroupQuestions) {
            $groupQuestions = $groupIds->isNotEmpty()
                ? $prefetchedGroupQuestions->only($groupIds->all())
                : collect();
        } else {
            $groupQuestions = $this->loadQuestionGroups($groupIds)->keyBy('id');
        }
        $groupItemQuestions = $groupQuestions->flatMap(function ($group) {
            return collect($group->children ?? [])->mapWithKeys(function ($child) {
                $key = (string)($child->ref_id ?? (($child->group_id ?? '') . ':' . ($child->item_id ?? '')));

                return ':' !== $key ? [$key => $child] : [];
            });
        });

        /** @var Collection<int, object> $ordered */
        $ordered = collect();

        if ($normalizedRefs->isNotEmpty()) {
            $order = 1;

            foreach ($normalizedRefs as $ref) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? 0;

                if ('group' === $source && isset($groupQuestions[$id])) {
                    $question = clone $groupQuestions[$id];
                    $allowedChildRefIds = collect(is_array($ref['child_ref_ids'] ?? null) ? $ref['child_ref_ids'] : [])
                        ->map(fn ($childRef) => trim((string)$childRef))
                        ->filter(fn ($childRef) => '' !== $childRef)
                        ->values();

                    if ($allowedChildRefIds->isNotEmpty()) {
                        $question->children = collect($question->children ?? [])
                            ->filter(fn ($child) => $allowedChildRefIds->contains((string)($child->ref_id ?? '')))
                            ->values();
                        $question->child_count = collect($question->children ?? [])->count();
                    }

                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('group_item' === $source && isset($groupItemQuestions[(string)$id])) {
                    $question = clone $groupItemQuestions[(string)$id];
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                } elseif ('bank' === $source && isset($bankQuestions[$id])) {
                    $question = clone $bankQuestions[$id];
                    $question->source = 'bank';
                    $question->thu_tu = $order++;
                    $ordered->push($question);
                }
            }
        } else {
            foreach ($refs as $ref) {
                if ($ref->question_id && isset($bankQuestions[$ref->question_id])) {
                    $question = clone $bankQuestions[$ref->question_id];
                    $question->source = 'bank';
                    $question->thu_tu = $ref->thu_tu;
                    $ordered->push($question);
                }
            }

            $nextOrder = $ordered->count();

            foreach ($groupIds as $groupId) {
                if (isset($groupQuestions[$groupId])) {
                    $question = clone $groupQuestions[$groupId];
                    $question->thu_tu = ++$nextOrder;
                    $ordered->push($question);
                }
            }
        }

        $rowMap = $refs->keyBy(function ($row) {
            return (string)(
                data_get($row, 'question_key')
                ?: data_get($row, 'question_id')
                ?: data_get($row, 'ref_value')
                ?: data_get($row, 'id')
            );
        });

        return $ordered->sortBy('thu_tu')->values()->map(function ($question) use ($rowMap, $questionOverrides) {
            $questionKey = (string)($question->id ?? '');
            $row = $rowMap->get($questionKey);

            if (!$row && !empty($question->ref_id)) {
                $row = $rowMap->first(function ($candidate) use ($question) {
                    return (string)data_get($candidate, 'ref_value', '') === (string)$question->ref_id;
                });
            }

            if ($row) {
                $question->submission_key = (string)(data_get($row, 'question_key') ?: $questionKey);
                $question->score = (float)data_get($row, 'score', 1);
                $question->auto_gradeable = (int)data_get($row, 'auto_gradeable', 0);
                $question->question_type = data_get($row, 'question_type');
            } else {
                $question->submission_key = $questionKey;
                $question->score = 1.0;
                $question->auto_gradeable = $this->isObjectiveQuestionType((string)($question->loai ?? '')) ? 1 : 0;
                $question->question_type = $this->resolveQuestionType((string)($question->loai ?? ''));
            }

            $this->applyProgramQuestionOverrides($question, $questionOverrides);

            return $question;
        });
    }

    /**
     * @param Collection $selectedRefs
     *
     * @return Collection
     */
    private function normalizeStoredHomeworkRefs(Collection $selectedRefs): Collection
    {
        return $selectedRefs->map(function ($ref) {
            if (is_array($ref)) {
                $source = strtolower((string)($ref['source'] ?? 'bank'));
                $id = $ref['id'] ?? null;

                if ('group_item' === $source) {
                    $id = (string)($id ?? $ref['ref_id'] ?? '');

                    return '' !== $id ? ['source' => 'group_item', 'id' => $id] : null;
                }

                if ('group' === $source) {
                    $id = (int)($id ?? $ref['group_id'] ?? 0);
                    $childRefIds = collect(is_array($ref['child_ref_ids'] ?? null) ? $ref['child_ref_ids'] : [])
                        ->map(fn ($childRef) => trim((string)$childRef))
                        ->filter(fn ($childRef) => '' !== $childRef)
                        ->values()
                        ->all();

                    return $id > 0 ? ['source' => 'group', 'id' => $id, 'child_ref_ids' => $childRefIds] : null;
                }

                $id = (int)($id ?? $ref['question_id'] ?? 0);

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_numeric($ref)) {
                $id = (int)$ref;

                return $id > 0 ? ['source' => 'bank', 'id' => $id] : null;
            }

            if (is_string($ref)) {
                $value = trim($ref);

                if ('' === $value) {
                    return null;
                }

                if (preg_match('/^\d+:\d+$/', $value)) {
                    return ['source' => 'group_item', 'id' => $value];
                }

                if (ctype_digit($value)) {
                    return ['source' => 'bank', 'id' => (int)$value];
                }
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $normalizedRefs
     *
     * @return Collection
     */
    private function extractGroupIdsFromNormalizedRefs(Collection $normalizedRefs): Collection
    {
        return $normalizedRefs->map(function ($ref) {
            $source = strtolower((string)($ref['source'] ?? 'bank'));
            $id = $ref['id'] ?? null;

            if ('group' === $source) {
                return (int)$id;
            }

            if ('group_item' === $source && is_string($id) && preg_match('/^(\d+):\d+$/', $id, $matches)) {
                return (int)$matches[1];
            }

            return null;
        })->filter()->values();
    }

    /**
     * @param Collection $groupIds
     *
     * @return Collection
     */
    private function loadQuestionGroups(Collection $groupIds): Collection
    {
        if ($groupIds->isEmpty()) {
            return collect();
        }

        $groups = DB::table('table_center_question_group AS g')
            ->leftJoin('table_center_monhoc AS m', 'g.monhoc_id', '=', 'm.id')
            ->select('g.*', 'm.ten_monhoc AS mon_hoc_ten')
            ->whereIn('g.id', $groupIds)
            ->get();

        $itemsByGroup = DB::table('table_center_question_group_item')
            ->whereIn('group_id', $groupIds)
            ->orderBy('thu_tu')
            ->get()
            ->groupBy('group_id');

        return $groups->map(function ($group) use ($itemsByGroup) {
            $children = collect($itemsByGroup[$group->id] ?? [])
                ->map(fn ($item) => $this->mapGroupItemToQuestion($item, $group->id))
                ->values();

            $question = new stdClass();
            $question->id = $group->id;
            $question->source = 'group';
            $question->loai = 'CUM_CAU_HOI';
            $question->noi_dung = $group->tieu_de ?: $group->ten_nhom;
            $question->giai_thich = $group->mo_ta;
            $question->mon_hoc_ten = $group->mon_hoc_ten ?? null;
            $question->child_count = $children->count();
            $question->children = $children;
            $question->ten_nhom = $group->ten_nhom;
            $question->tieu_de = $group->tieu_de;

            return $question;
        });
    }

    /**
     * @param object $item
     * @param int $groupId
     *
     * @return stdClass
     */
    private function mapGroupItemToQuestion(object $item, int $groupId): stdClass
    {
        $question = new stdClass();
        $question->id = 'g_' . $groupId . '_' . $item->id;
        $question->source = 'group_item';
        $question->group_id = $groupId;
        $question->item_id = (int)$item->id;
        $question->ref_id = $groupId . ':' . $item->id;
        $question->loai = strtoupper((string)($item->loai_cau_hoi ?? 'TL_DAI'));
        $question->noi_dung = $item->noi_dung;
        $question->giai_thich = null;
        $question->options_json = null;
        $question->pairs_json = null;
        $question->dap_an_dung = null;

        $decoded = json_decode($item->dap_an ?? '[]', true);
        $isRich = is_array($decoded) && isset($decoded['schema']) && 'group_question_rich_v1' === $decoded['schema'];
        $answers = $isRich ? ($decoded['answers'] ?? []) : (is_array($decoded) ? $decoded : []);
        $question->giai_thich = $isRich ? ($decoded['giai_thich'] ?? null) : null;
        $question->options_json = $isRich ? ($decoded['options_json'] ?? null) : null;
        $question->pairs_json = $isRich ? ($decoded['pairs_json'] ?? null) : null;
        $question->dap_an_dung = $isRich ? ($decoded['dap_an_dung'] ?? null) : null;

        if (in_array($question->loai, ['CHON_MOT', 'CHON_NHIEU'], true) && !$question->options_json) {
            $options = [];

            foreach (array_values($answers) as $idx => $answer) {
                $label = chr(65 + $idx);
                $options[] = [
                    'label' => $label,
                    'text' => $answer['text'] ?? '',
                    'is_correct' => !empty($answer['is_correct']),
                ];

                if (!empty($answer['is_correct'])) {
                    $question->dap_an_dung = trim(($question->dap_an_dung ? $question->dap_an_dung . ',' : '') . $label, ',');
                }
            }
            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        } elseif ('NOI' === $question->loai && !$question->pairs_json) {
            $pairs = [];

            foreach ($answers as $answer) {
                $pairs[] = [
                    'left' => $answer['text'] ?? '',
                    'right' => $answer['match_key'] ?? '',
                ];
            }
            $question->pairs_json = json_encode($pairs, JSON_UNESCAPED_UNICODE);
        } elseif (!$question->dap_an_dung && !empty($answers)) {
            $correctTexts = collect($answers)
                ->filter(fn ($answer) => !empty($answer['is_correct']))
                ->pluck('text')
                ->filter()
                ->values()
                ->all();
            $question->dap_an_dung = implode("\n", $correctTexts);
        }

        if ('VUNG_NONG' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['image'])) {
                $options['image'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
        }

        if ('AUDIO_TRAC_NGHIEM' === $question->loai) {
            $options = is_string($question->options_json) ? (json_decode($question->options_json, true) ?: []) : (is_array($question->options_json) ? $question->options_json : []);

            if ($item->file_dinh_kem && empty($options['audio'])) {
                $options['audio'] = $item->file_dinh_kem;
            }

            $question->options_json = json_encode($options, JSON_UNESCAPED_UNICODE);
            $question->children = $options['children'] ?? [];
        }

        return $question;
    }

    /**
     * @param $selectedQuestions
     * @param int $homeworkId
     *
     * @return array
     */
    private function buildHomeworkQuestionRows($selectedQuestions, int $homeworkId): array
    {
        if ((!is_array($selectedQuestions) || empty($selectedQuestions)) && request()->has('question_ids')) {
            $selectedQuestions = collect((array)request()->input('question_ids', []))
                ->filter()
                ->map(fn ($id) => ['source' => 'bank', 'question_id' => $id])
                ->values()
                ->all();
        }

        if (!is_array($selectedQuestions)) {
            return [];
        }

        $rows = [];
        $order = 1;

        foreach ($selectedQuestions as $entry) {
            if (!is_array($entry)) {
                continue;
            }

            $source = strtolower((string)($entry['source'] ?? 'bank'));
            $questionId = !empty($entry['question_id']) ? (int)$entry['question_id'] : null;
            $groupId = !empty($entry['group_id']) ? (int)$entry['group_id'] : null;
            $itemId = !empty($entry['item_id']) ? (int)$entry['item_id'] : null;
            $refId = !empty($entry['ref_id']) ? (string)$entry['ref_id'] : null;

            if ('group' === $source) {
                $childRefIds = $this->extractGroupChildRefsFromEntry($entry);

                foreach ($childRefIds as $childRefId) {
                    [$parsedGroupId, $parsedItemId] = $this->parseGroupItemRefId($childRefId);

                    if (!$parsedGroupId || !$parsedItemId) {
                        continue;
                    }

                    $rows[] = [
                        'bai_tap_id' => $homeworkId,
                        'ref_source' => 'group_item',
                        'ref_value' => $childRefId,
                        'question_key' => 'g_' . $parsedGroupId . '_' . $parsedItemId,
                        'question_id' => null,
                        'thu_tu' => $order++,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }

                continue;
            }

            $questionKey = null;
            $refValue = null;

            if ('group_item' === $source && $groupId && $itemId) {
                $questionKey = 'g_' . $groupId . '_' . $itemId;
                $refValue = $refId ?: ($groupId . ':' . $itemId);
                $questionId = null;
            } elseif ($questionId) {
                $questionKey = (string)$questionId;
                $refValue = (string)$questionId;
            }

            if (!$questionKey) {
                continue;
            }

            $rows[] = [
                'bai_tap_id' => $homeworkId,
                'ref_source' => 'group_item' === $source ? 'group_item' : 'bank',
                'ref_value' => $refValue,
                'question_key' => $questionKey,
                'question_id' => $questionId,
                'thu_tu' => $order++,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $this->filterTableRows('table_center_bai_tap_questions', $rows);
    }

    /**
     * @param $selectedQuestions
     *
     * @return array
     */
    private function extractHomeworkGroupIds($selectedQuestions): array
    {
        if (!is_array($selectedQuestions)) {
            return [];
        }

        return collect($selectedQuestions)
            ->filter(fn ($entry) => is_array($entry) && 'group' === strtolower((string)($entry['source'] ?? 'bank')) && !empty($entry['group_id']))
            ->pluck('group_id')
            ->map(fn ($id) => (int)$id)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param $selectedQuestions
     *
     * @return array
     */
    private function extractHomeworkSelectedRefs($selectedQuestions): array
    {
        if (!is_array($selectedQuestions)) {
            return [];
        }

        return collect($selectedQuestions)
            ->filter(fn ($entry) => is_array($entry))
            ->map(function ($entry) {
                $source = strtolower((string)($entry['source'] ?? 'bank'));
                $id = 'group' === $source
                    ? (int)($entry['group_id'] ?? 0)
                    : ('group_item' === $source
                        ? (string)($entry['ref_id'] ?? '')
                        : (int)($entry['question_id'] ?? 0));

                if (('group_item' === $source && '' === $id) || ('group_item' !== $source && (int)$id <= 0)) {
                    return null;
                }

                $payload = ['source' => in_array($source, ['group', 'group_item'], true) ? $source : 'bank', 'id' => $id];

                if ('group' === $source) {
                    $childRefIds = $this->extractGroupChildRefsFromEntry($entry);

                    if (!empty($childRefIds)) {
                        $payload['child_ref_ids'] = $childRefIds;
                    }
                }

                return $payload;
            })
            ->filter()
            ->values()
            ->all();
    }

    /**
     * @param array $entry
     *
     * @return array
     */
    private function extractGroupChildRefsFromEntry(array $entry): array
    {
        $raw = $entry['child_ref_ids_json'] ?? $entry['child_ref_ids'] ?? [];

        if (is_string($raw)) {
            $decoded = json_decode($raw, true);
            $raw = is_array($decoded) ? $decoded : [];
        }

        if (!is_array($raw)) {
            return [];
        }

        return collect($raw)
            ->map(fn ($childRef) => trim((string)$childRef))
            ->filter(fn ($childRef) => 1 === preg_match('/^\d+:\d+$/', $childRef))
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param string $refId
     *
     * @return array
     */
    private function parseGroupItemRefId(string $refId): array
    {
        if (!preg_match('/^(\d+):(\d+)$/', $refId, $matches)) {
            return [0, 0];
        }

        return [(int)$matches[1], (int)$matches[2]];
    }

    /**
     * @param string|null $type
     *
     * @return string
     */
    private function normalizeHomeworkType(?string $type): string
    {
        return 'quiz' === strtolower(trim((string)$type)) ? 'quiz' : 'file';
    }

    /**
     * @param string $mode
     * @param mixed $selectedQuestions
     *
     * @throws Exception
     *
     * @return void
     */
    private function assertHomeworkMode(string $mode, mixed $selectedQuestions): void
    {
        $hasSelectedQuestions = (is_array($selectedQuestions) && !empty($selectedQuestions))
            || !empty(array_filter((array)request()->input('question_ids', [])));

        if ('file' === $mode && $hasSelectedQuestions) {
            throw new Exception('Bài tập dạng file không được phép chứa câu hỏi trắc nghiệm trên hệ thống.');
        }
    }

    /**
     * @param int $homeworkId
     * @param string $mode
     * @param string $requestedPublishMode
     * @param Request $request
     *
     * @throws Exception
     *
     * @return void
     */
    private function syncHomeworkQuestionConfig(int $homeworkId, string $mode, string $requestedPublishMode, Request $request): void
    {
        $questions = $this->loadHomeworkQuestions($homeworkId);

        if ('file' === $mode) {
            $totalScore = $this->resolveConfiguredHomeworkTotalScore($request);
            $passPercent = $this->normalizePassPercent($request->input('ti_le_dat', 50));

            DB::table('table_center_bai_tap')
                ->where('id', $homeworkId)
                ->update($this->filterTablePayload('table_center_bai_tap', [
                    'quiz_structure_type' => null,
                    'total_questions' => 0,
                    'auto_question_count' => 0,
                    'essay_question_count' => 0,
                    'total_score' => $totalScore,
                    'auto_score_max' => 0,
                    'essay_score_max' => $totalScore,
                    'result_publish_mode' => 'after_manual_grade',
                    'show_partial_auto_score' => 0,
                    'ti_le_dat' => $passPercent,
                    'max_attempts' => 1,
                    'updated_at' => now(),
                ]));

            return;
        }

        if ($questions->isEmpty()) {
            throw new Exception('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi.');
        }

        $gradableQuestions = $this->flattenGradableHomeworkQuestions($questions)->values();

        if ($gradableQuestions->isEmpty()) {
            throw new Exception('Bài tập dạng trắc nghiệm phải có ít nhất một câu hỏi có thể chấm điểm.');
        }

        $autoCount = 0;
        $essayCount = 0;
        $normalizedQuestions = [];

        foreach ($gradableQuestions as $question) {
            $loai = strtoupper((string)($question->loai ?? ''));

            if (!$this->isSupportedHomeworkQuestionType($loai)) {
                throw new Exception('Có câu hỏi chưa xác định được loại để cấu hình chấm điểm.');
            }

            $isObjective = $this->isObjectiveQuestionType($loai);

            if ($isObjective) {
                $autoCount++;
            } else {
                $essayCount++;
            }

            $normalizedQuestions[] = [
                'question' => $question,
                'identity' => $this->resolveHomeworkQuestionIdentity($question),
                'is_objective' => $isObjective,
                'question_type' => $this->resolveQuestionType($loai),
                'auto_gradeable' => $isObjective ? 1 : 0,
                'content_snapshot' => (string)($question->noi_dung ?? ''),
                'options_snapshot' => $this->snapshotQuestionOptions($question),
                'answer_key_json' => $this->snapshotQuestionAnswerKey($question, $loai),
            ];
        }

        [$totalScore, $autoScoreMax, $essayScoreMax] = $this->resolveHomeworkScoreConfig(
            $request,
            $autoCount,
            $essayCount
        );

        $autoScores = $this->distributeSectionScores($autoCount, $autoScoreMax);
        $essayScores = $this->distributeSectionScores($essayCount, $essayScoreMax);
        $questionRows = [];
        $autoIndex = 0;
        $essayIndex = 0;

        foreach ($normalizedQuestions as $questionData) {
            $score = $questionData['is_objective']
                ? ($autoScores[$autoIndex++] ?? 0.0)
                : ($essayScores[$essayIndex++] ?? 0.0);

            $questionRows[] = [
                'bai_tap_id' => $homeworkId,
                'ref_source' => $questionData['identity']['ref_source'],
                'ref_value' => $questionData['identity']['ref_value'],
                'question_key' => $questionData['identity']['question_key'],
                'question_id' => $questionData['identity']['question_id'],
                'thu_tu' => count($questionRows) + 1,
                'question_type' => $questionData['question_type'],
                'score' => $score,
                'auto_gradeable' => $questionData['auto_gradeable'],
                'content_snapshot' => $questionData['content_snapshot'],
                'options_snapshot' => $questionData['options_snapshot'],
                'answer_key_json' => $questionData['answer_key_json'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        DB::table('table_center_bai_tap_questions')
            ->where('bai_tap_id', $homeworkId)
            ->delete();

        if (!empty($questionRows)) {
            DB::table('table_center_bai_tap_questions')
                ->insert($this->filterTableRows('table_center_bai_tap_questions', $questionRows));
        }

        $totalQuestions = $autoCount + $essayCount;
        $publishMode = $this->resolvePublishMode($requestedPublishMode, $autoCount, $essayCount);
        $structureType = 0 === $essayCount ? 'auto_only' : ($autoCount > 0 ? 'mixed' : 'essay_only');

        DB::table('table_center_bai_tap')
            ->where('id', $homeworkId)
            ->update($this->filterTablePayload('table_center_bai_tap', [
                'quiz_structure_type' => $structureType,
                'total_questions' => $totalQuestions,
                'auto_question_count' => $autoCount,
                'essay_question_count' => $essayCount,
                'total_score' => $totalScore,
                'auto_score_max' => $autoScoreMax,
                'essay_score_max' => $essayScoreMax,
                'result_publish_mode' => $publishMode,
                'show_partial_auto_score' => 0,
                'ti_le_dat' => $this->normalizePassPercent($request->input('ti_le_dat', 50)),
                'max_attempts' => $this->resolveHomeworkMaxAttempts($mode, $request->input('max_attempts', 1)),
                'updated_at' => now(),
            ]));
    }

    /**
     * @param Collection $questions
     *
     * @return Collection
     */
    private function flattenGradableHomeworkQuestions(Collection $questions): Collection
    {
        $items = collect();

        foreach ($questions as $question) {
            $children = collect($question->children ?? []);

            if ($children->isNotEmpty()) {
                $items = $items->merge($this->flattenGradableHomeworkQuestions($children));
                continue;
            }

            $items->push($question);
        }

        return $items;
    }

    /**
     * @param object $question
     *
     * @return array
     */
    private function resolveHomeworkQuestionIdentity(object $question): array
    {
        if (!empty($question->ref_id)) {
            return [
                'ref_source' => 'group_item',
                'ref_value' => (string)$question->ref_id,
                'question_key' => (string)($question->id ?? $question->ref_id),
                'question_id' => null,
            ];
        }

        if (is_numeric($question->id ?? null)) {
            return [
                'ref_source' => 'bank',
                'ref_value' => (string)$question->id,
                'question_key' => (string)$question->id,
                'question_id' => (int)$question->id,
            ];
        }

        return [
            'ref_source' => 'nested_child',
            'ref_value' => (string)($question->id ?? ''),
            'question_key' => (string)($question->id ?? ''),
            'question_id' => null,
        ];
    }

    /**
     * @param string $table
     *
     * @return array
     */
    private function getTableColumns(string $table): array
    {
        if (!isset($this->tableColumnsCache[$table])) {
            $this->tableColumnsCache[$table] = array_flip(Schema::getColumnListing($table));
        }

        return $this->tableColumnsCache[$table];
    }

    /**
     * @param string $table
     * @param array $payload
     *
     * @return array
     */
    private function filterTablePayload(string $table, array $payload): array
    {
        return array_intersect_key($payload, $this->getTableColumns($table));
    }

    /**
     * @param string $table
     * @param array $rows
     *
     * @return array
     */
    private function filterTableRows(string $table, array $rows): array
    {
        return array_values(array_filter(array_map(function ($row) use ($table) {
            return is_array($row) ? $this->filterTablePayload($table, $row) : $row;
        }, $rows)));
    }

    /**
     * @param string $loai
     *
     * @return bool
     */
    private function isSupportedHomeworkQuestionType(string $loai): bool
    {
        return '' !== trim($loai);
    }

    /**
     * @param string $loai
     *
     * @return bool
     */
    private function isObjectiveQuestionType(string $loai): bool
    {
        return in_array(strtoupper($loai), self::OBJECTIVE_TYPES, true);
    }

    /**
     * @param string $loai
     *
     * @return bool
     */
    private function isEssayQuestionType(string $loai): bool
    {
        return !$this->isObjectiveQuestionType($loai);
    }

    /**
     * @param string $loai
     *
     * @return string
     */
    private function resolveQuestionType(string $loai): string
    {
        $normalized = strtoupper($loai);

        if (in_array($normalized, ['CHON_NHIEU', 'NHIEU_LUA_CHON'], true)) {
            return 'multiple_choice_multi';
        }

        if ($this->isObjectiveQuestionType($normalized)) {
            return 'multiple_choice_single';
        }

        return 'essay';
    }

    /**
     * @param object $question
     *
     * @return string|null
     */
    private function snapshotQuestionOptions(object $question): ?string
    {
        $options = $question->options_json ?? null;

        if (is_string($options) && '' !== trim($options)) {
            return $options;
        }

        $items = [];

        foreach (['a', 'b', 'c', 'd'] as $index => $suffix) {
            $text = $question->{'dap_an_' . $suffix} ?? null;

            if (!filled($text)) {
                continue;
            }

            $label = chr(65 + $index);
            $items[] = [
                'label' => $label,
                'text' => $text,
                'is_correct' => str_contains(strtoupper((string)($question->dap_an_dung ?? '')), $label),
            ];
        }

        return !empty($items) ? json_encode($items, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * @param object $question
     * @param string $loai
     *
     * @return string|null
     */
    private function snapshotQuestionAnswerKey(object $question, string $loai): ?string
    {
        $normalized = strtoupper($loai);

        if (in_array($normalized, ['CHON_NHIEU', 'NHIEU_LUA_CHON'], true)) {
            $correctLabels = collect(json_decode((string)($question->options_json ?? '[]'), true) ?: [])
                ->filter(fn ($item) => !empty($item['is_correct']))
                ->pluck('label')
                ->filter()
                ->values()
                ->all();

            if (empty($correctLabels) && filled($question->dap_an_dung ?? null)) {
                preg_match_all('/[A-Z]/', strtoupper((string)$question->dap_an_dung), $matches);
                $correctLabels = array_values(array_unique($matches[0] ?? []));
            }

            return json_encode([
                'correct_labels' => $correctLabels,
            ], JSON_UNESCAPED_UNICODE);
        }

        if ($this->isObjectiveQuestionType($normalized)) {
            $correctLabel = strtoupper(trim((string)($question->dap_an_dung ?? '')));

            if ('' === $correctLabel && filled($question->options_json ?? null)) {
                $decodedOptions = json_decode((string)$question->options_json, true) ?: [];
                $decodedOptions = is_array($decodedOptions['options'] ?? null) ? $decodedOptions['options'] : $decodedOptions;
                $correctOption = collect($decodedOptions)
                    ->first(fn ($item) => !empty($item['is_correct']));
                $correctLabel = strtoupper(trim((string)($correctOption['label'] ?? '')));
            }

            return json_encode([
                'correct_label' => $correctLabel,
            ], JSON_UNESCAPED_UNICODE);
        }

        return json_encode([
            'reference_text' => trim((string)($question->dap_an_dung ?? '')),
        ], JSON_UNESCAPED_UNICODE);
    }

    /**
     * @param string $requestedPublishMode
     * @param int $autoCount
     * @param int $essayCount
     *
     * @return string
     */
    private function resolvePublishMode(string $requestedPublishMode, int $autoCount, int $essayCount): string
    {
        if ($essayCount > 0) {
            return 'manual_publish' === $requestedPublishMode
                ? 'manual_publish'
                : 'after_manual_grade';
        }

        if ($autoCount > 0) {
            return 'manual_publish' === $requestedPublishMode
                ? 'manual_publish'
                : 'immediate_auto';
        }

        return 'manual_publish';
    }

    /**
     * @param Request $request
     * @param float $default
     *
     * @throws Exception
     *
     * @return float
     */
    private function resolveConfiguredHomeworkTotalScore(Request $request, float $default = 10.0): float
    {
        if (!$request->filled('total_score')) {
            return round(max($default, 0.01), 2);
        }

        $totalScore = round((float)$request->input('total_score'), 2);

        if ($totalScore <= 0) {
            throw new Exception('Tổng số điểm của bài tập phải lớn hơn 0.');
        }

        return $totalScore;
    }

    /**
     * @param mixed $value
     *
     * @return int
     */
    private function normalizePassPercent(mixed $value): int
    {
        if (null === $value || '' === $value) {
            return 50;
        }

        return max(0, min(100, (int)round((float)$value)));
    }

    /**
     * @param string $mode
     * @param mixed $value
     *
     * @return int
     */
    private function resolveHomeworkMaxAttempts(string $mode, mixed $value): int
    {
        if ('quiz' !== $mode) {
            return 1;
        }

        if (null === $value || '' === $value) {
            return 1;
        }

        return max(1, (int)round((float)$value));
    }

    /**
     * @param Request $request
     * @param int $autoCount
     * @param int $essayCount
     *
     * @throws Exception
     *
     * @return array
     */
    private function resolveHomeworkScoreConfig(Request $request, int $autoCount, int $essayCount): array
    {
        $totalQuestions = $autoCount + $essayCount;
        $defaultTotalScore = (float)$totalQuestions;
        $totalScore = $this->resolveConfiguredHomeworkTotalScore($request, $defaultTotalScore);

        if (0 === $autoCount) {
            return [$totalScore, 0.0, $totalScore];
        }

        if (0 === $essayCount) {
            return [$totalScore, $totalScore, 0.0];
        }

        $requestedAuto = $request->filled('auto_score_max') ? round((float)$request->input('auto_score_max'), 2) : null;
        $requestedEssay = $request->filled('essay_score_max') ? round((float)$request->input('essay_score_max'), 2) : null;

        if (null === $requestedAuto && null === $requestedEssay) {
            $ratioTotal = max(1, $totalQuestions);
            $autoScore = round($totalScore * ($autoCount / $ratioTotal), 2);
            $essayScore = round($totalScore - $autoScore, 2);

            return [$totalScore, $autoScore, $essayScore];
        }

        if (null === $requestedAuto) {
            $requestedAuto = round($totalScore - (float)$requestedEssay, 2);
        }

        if (null === $requestedEssay) {
            $requestedEssay = round($totalScore - (float)$requestedAuto, 2);
        }

        if ($requestedAuto <= 0 || $requestedEssay <= 0) {
            throw new Exception('Bài trắc nghiệm hỗn hợp phải cấu hình điểm cho cả phần tự động và phần chấm tay.');
        }

        $sum = round($requestedAuto + $requestedEssay, 2);

        if (abs($sum - $totalScore) > 0.01) {
            throw new Exception('Tổng điểm phần trắc nghiệm tự động và tự luận phải bằng tổng điểm toàn bài.');
        }

        return [$totalScore, $requestedAuto, $requestedEssay];
    }

    /**
     * @param int $count
     * @param float $total
     *
     * @return array
     */
    private function distributeSectionScores(int $count, float $total): array
    {
        if ($count <= 0) {
            return [];
        }

        $scores = [];
        $remaining = round($total, 2);

        for ($index = 0; $index < $count; $index++) {
            $remainingSlots = $count - $index;

            if (1 === $remainingSlots) {
                $scores[] = round($remaining, 2);
                break;
            }

            $piece = round($remaining / $remainingSlots, 2);
            $scores[] = $piece;
            $remaining = round($remaining - $piece, 2);
        }

        return $scores;
    }

    /**
     * @param UploadedFile $uploaded
     *
     * @return string
     */
    private function storeHomeworkFile(UploadedFile $uploaded): string
    {
        if (!$uploaded->isValid()) {
            throw new Exception('The uploaded homework file is invalid.');
        }

        $directory = 'center_baitap_files';
        $originalName = $this->sanitizeOriginalFilename($uploaded->getClientOriginalName());
        $storedName = $this->makeUniqueFilename($directory, $originalName);

        $path = Storage::disk('r2')->putFileAs($directory, $uploaded, $storedName);

        if (!is_string($path) || '' === trim($path)) {
            throw new Exception('Failed to store the homework file on R2.');
        }

        return $path;
    }

    /**
     * Normalize the assignment schedule for storage.
     *
     * @param string|null $value
     *
     * @return string|null
     */
    private function normalizeScheduleDateTime(?string $value): ?string
    {
        $value = trim((string)$value);

        return '' === $value ? null : Carbon::parse($value)->format('Y-m-d H:i:s');
    }

    /**
     * Build homework file records.
     *
     * @param Request $request
     * @param int $homeworkId
     * @param int $startingOrder
     *
     * @return array
     */
    private function buildHomeworkFilesData(Request $request, int $homeworkId, int $startingOrder = 0): array
    {
        $fileInputs = $request->file('files', []);
        $fileNotes = (array)$request->input('files', []);
        $filesData = [];
        $thuTu = $startingOrder;

        foreach ($fileInputs as $key => $filePayload) {
            $uploaded = data_get($filePayload, 'file');

            if (!$uploaded instanceof UploadedFile) {
                continue;
            }

            $thuTu++;
            $path = $this->storeHomeworkFile($uploaded);
            $fileUrl = Storage::disk('r2')->url($path);

            if (!is_string($fileUrl) || '' === trim($fileUrl) || $this->isHomeworkFileRootUrl($fileUrl)) {
                throw new Exception('Failed to resolve the homework file URL on R2.');
            }

            $filesData[] = [
                'bai_tap_id' => $homeworkId,
                'file_name' => $uploaded->getClientOriginalName(),
                'file_path' => $fileUrl,
                'ghi_chu' => (string)data_get($fileNotes, $key . '.ghi_chu', ''),
                'thu_tu' => $thuTu,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        return $filesData;
    }

    /**
     * @param string $fileUrl
     *
     * @return bool
     */
    private function isHomeworkFileRootUrl(string $fileUrl): bool
    {
        $normalizedFileUrl = rtrim(trim($fileUrl), '/');
        $normalizedDiskUrl = rtrim((string)config('filesystems.disks.r2.url', ''), '/');

        return '' === $normalizedFileUrl || ('' !== $normalizedDiskUrl && $normalizedFileUrl === $normalizedDiskUrl);
    }

    /**
     * @param string $filename
     *
     * @return string
     */
    private function sanitizeOriginalFilename(string $filename): string
    {
        $filename = basename(trim($filename));
        $filename = preg_replace('/[\x00-\x1F\x7F]/u', '', $filename) ?? '';
        $filename = str_replace(['\\', '/'], '-', $filename);

        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);

        $name = preg_replace('/\s+/u', ' ', trim($name)) ?? '';
        $name = trim($name, '. ');

        if ('' === $name) {
            $name = 'file_' . now()->format('Ymd_His');
        }

        return '' !== $extension ? $name . '.' . $extension : $name;
    }

    /**
     * @param string $directory
     * @param string $filename
     *
     * @return string
     */
    private function makeUniqueFilename(string $directory, string $filename): string
    {
        $disk = Storage::disk('r2');

        if (!$disk->exists($directory . '/' . $filename)) {
            return $filename;
        }

        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $name = pathinfo($filename, PATHINFO_FILENAME);
        $counter = 1;

        do {
            $candidate = $name . '_' . $counter;
            $candidate .= '' !== $extension ? '.' . $extension : '';
            $counter++;
        } while ($disk->exists($directory . '/' . $candidate));

        return $candidate;
    }

    /**
     * Apply program-specific question edits to a loaded question tree.
     *
     * @param object $question
     * @param array $overrides
     *
     * @return void
     */
    private function applyProgramQuestionOverrides(object $question, array $overrides): void
    {
        $source = strtolower((string)($question->source ?? 'bank'));
        $id = 'group_item' === $source
            ? (string)($question->ref_id ?? '')
            : (string)($question->id ?? '');
        $override = $overrides[$source . ':' . $id] ?? null;
        $fields = [
            'noi_dung', 'giai_thich', 'dap_an_dung', 'options', 'options_json', 'pairs', 'pairs_json',
            'attachment', 'existing_file', 'local_file_preview', 'audio_url', 'audio_file', 'media_json', 'correct_answer',
        ];

        if (is_array($override)) {
            foreach ($fields as $field) {
                if (array_key_exists($field, $override)) {
                    $question->{$field} = $override[$field];
                }
            }
        }

        foreach ($question->children ?? [] as $child) {
            if (is_object($child)) {
                $this->applyProgramQuestionOverrides($child, $overrides);
            }
        }
    }
}
