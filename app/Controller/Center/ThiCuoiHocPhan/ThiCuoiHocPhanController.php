<?php

namespace App\Controller\Center\ThiCuoiHocPhan;

use App\Controller\Base\AbstractAdminController;
use App\Entity\Center\CenterExam;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\Online\CenterOnlineSessionHandler;
use App\Validators\Request\ThiCuoiHocPhanValidator;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\Factory;
use InvalidArgumentException;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ThiCuoiHocPhanController extends AbstractAdminController
{
    /**
     * Create a new controller instance.
     *
     * @param KiemTraCuoiHocPhanHandler $handler
     * @param CenterOnlineSessionHandler $centerOnlineSessionHandler
     * @param ThiCuoiHocPhanValidator $validator
     *
     * @return void
     */
    public function __construct(
        private readonly KiemTraCuoiHocPhanHandler $handler,
        private readonly CenterOnlineSessionHandler $centerOnlineSessionHandler,
        private readonly ThiCuoiHocPhanValidator $validator
    ) {
        parent::__construct();
    }

    /**
     * Show the exam list.
     *
     * @param Request $request
     *
     * @return Factory|View
     */
    public function index(Request $request): Factory|View
    {
        $lhpId = $request->input('lhp_id');
        $status = $request->input('status');
        $kind = $request->input('kind');
        $doingStatus = $request->input('doing_status');

        $exams = $this->handler->getList($request);
        $classes = $this->centerOnlineSessionHandler->getActiveClasses();
        $categories = $this->handler->getCategories();
        $examFilterSelectOptions = $this->handler->getFilterSelectOptions($categories);
        $examStatistics = $this->handler->getExamStatistics();

        return view('trungtam.exam.index', array_merge(compact(
            'exams',
            'classes',
            'lhpId',
            'status',
            'categories',
            'examFilterSelectOptions',
            'kind',
            'doingStatus'
        ), $examStatistics));
    }

    /**
     * Show the exam creation form.
     *
     * @return Factory|View
     */
    public function create(): Factory|View
    {
        $classes = $this->centerOnlineSessionHandler->getActiveClasses();
        $categories = $this->handler->getCategories();
        $bankCategories = $this->handler->getBankCategoriesWithStats();

        return view('trungtam.exam.create', compact('classes', 'categories', 'bankCategories') + [
            'examFormErrors' => $this->handler->getExamFormErrors(),
            'publicationSiteOptions' => $this->handler->getPublicationSiteOptions(),
        ]);
    }

    /**
     * Store a new exam.
     *
     * @param Request $request
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return JsonResponse|RedirectResponse
     */
    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'center_lhp_id' => 'nullable|integer|exists:table_center_lophocphan,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'exam_type' => ['required', Rule::in(CenterExam::EXAM_TYPES)],
            'exam_kind' => ['nullable', Rule::in(CenterExam::EXAM_KINDS)],
            'doing_status' => ['required', Rule::in(CenterExam::DOING_STATUSES)],
            'audience_mode' => [
                'required',
                Rule::in($this->resolveAllowedAudienceModes((string) $request->input('exam_kind', 'test'))),
            ],
            'pct_easy' => 'nullable|integer|min:0|max:100',
            'pct_medium' => 'nullable|integer|min:0|max:100',
            'pct_hard' => 'nullable|integer|min:0|max:100',
            'pass_points' => 'nullable|numeric|min:0',
            'exam_mode' => ['required', Rule::in(CenterExam::EXAM_MODES)],
            'language_code' => ['nullable', Rule::in(CenterExam::LANGUAGE_CODES)],
            'framework_code' => 'nullable|string|max:50',
            'level_code' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'structure_mode' => ['nullable', Rule::in(CenterExam::STRUCTURE_MODES)],
            'public_practice_mode' => ['nullable', Rule::in(CenterExam::PUBLIC_PRACTICE_MODES)],
            'explanation_visibility_mode' => ['nullable', Rule::in(CenterExam::EXPLANATION_VISIBILITY_MODES)],
            'audio_seek_lock_enabled' => 'nullable|boolean',
            'audio_max_plays' => 'nullable|integer|min:0|max:20',
            'question_generation_mode' => ['nullable', Rule::in(CenterExam::GENERATION_MODES)],
            'sections_json' => 'nullable|string',
        ]);

        $sections = $this->handler->parseSectionsInput($request->input('sections_json'));
        $data = $request->all();
        $data['created_by'] = session()->get('email');
        $data['sections'] = $sections;
        $data = $this->handler->prepareExamPayload($data, $sections);

        try {
            $id = $this->handler->create($data);

            if ($request->expectsJson()) {
                $exam = $this->handler->getById($id);

                return response()->json([
                    'success' => true,
                    'id' => $id,
                    'title' => $exam->title ?? $data['title'],
                    'redirect' => "/admincp/center/thi/{$id}",
                ]);
            }
        } catch (InvalidArgumentException $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 422);
            }
            return back()->withInput()->with('flash_error', $e->getMessage());
        }

        $embedQuery = $request->query('embed') === 'program'
            ? '?embed=program&' . ($request->query('program_exam_new') === '1' ? 'program_exam_new=1' : 'created_from_modal=1')
            : '';
        return redirect("/admincp/center/thi/{$id}{$embedQuery}")->with('flash_message', 'Đã tạo đề thi thành công.');
    }

    /**
     * Show the edit exam page (step 1).
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function edit(int $id): Factory|View
    {
        $exam = $this->handler->getById($id);

        if (!$exam) {
            abort(404);
        }

        $categories = $this->handler->getCategories();
        $bankCategories = $this->handler->getBankCategoriesWithStats();
        $sections = $this->handler->getSections($id);
        $initialEditSections = $this->handler->buildInitialEditSections($sections);

        return view('trungtam.exam.create', [
            'exam' => $exam,
            'categories' => $categories,
            'bankCategories' => $bankCategories,
            'initialEditSections' => $initialEditSections,
            'jftTimingMode' => $this->handler->getJftTimingMode($exam),
            'examFormErrors' => $this->handler->getExamFormErrors($id),
            'publicationSiteOptions' => $this->handler->getPublicationSiteOptions(),
        ]);
    }

    /**
     * Show the exam detail page.
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function show(int $id): Factory|View
    {
        $viewData = $this->handler->getShowViewData($id);

        if (!$viewData) {
            abort(404);
        }

        return view('trungtam.exam.show', $viewData);
    }

    /**
     * Copy a shared exam before editing it in a program.
     *
     * @param int $programId
     * @param int $id
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function copyForProgram(int $programId, int $id, Request $request): JsonResponse
    {
        $copy = $this->handler->copyForProgram($id, $programId, $request);

        if (!$copy) {
            return response()->json(['error' => 'Nội dung buổi học đã thay đổi. Hãy lưu chương trình và tải lại trang trước khi tạo bản riêng.'], 409);
        }

        return response()->json(['success' => true] + $copy);
    }

    /**
     * Show the finish / preview page (Step 3).
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function finish(int $id): Factory|View
    {
        $viewData = $this->handler->getShowViewData($id);

        if (!$viewData) {
            abort(404);
        }

        return view('trungtam.exam.finish', $viewData);
    }

    /**
     * Complete pending publication time and show the final exam review.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function completePendingTime(int $id): RedirectResponse
    {
        try {
            $this->handler->completePendingExamTime($id);
        } catch (InvalidArgumentException $e) {
            return back()->with('flash_error', $e->getMessage());
        }

        return redirect("/admincp/center/thi/{$id}/finish");
    }

    /**
     * Preview the student exam screen.
     *
     * @param int $id
     *
     * @return Factory|View
     */
    public function previewStudentView(int $id): Factory|View
    {
        $exam = $this->handler->getById($id);

        if (!$exam) {
            abort(404);
        }

        $questions = $this->handler->getPreviewQuestions($id);
        $sortSections = $this->handler->getSections($id);
        $mondais = $this->handler->getExamMondais($id);
        $attempt = (object) [
            'id' => 0,
            'started_at' => now()->toDateTimeString(),
        ];
        $attemptId = 0;
        $hvBase = '/admincp/center';
        $previewMode = true;
        $previewBackUrl = "/admincp/center/thi/{$id}";

        return view('trungtam.hocvien.thi_take', compact(
            'exam',
            'questions',
            'sortSections',
            'mondais',
            'attempt',
            'attemptId',
            'hvBase',
            'previewMode',
            'previewBackUrl'
        ));
    }

    /**
     * Update exam metadata.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $data = $this->validator->validateUpdate($request);

        try {
            $result = $this->handler->handleExamUpdate(
                $id,
                $data,
                (string) $request->input('status', ''),
                (bool) $request->embed,
                $request->input('program_exam_new') === '1'
            );
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('flash_error', $e->getMessage());
        }

        return redirect($result['redirect_url'])->with('flash_message', $result['flash_message']);
    }

    /**
     * Import questions by category.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function importByCategory(Request $request, int $examId): RedirectResponse
    {
        $exam = $this->handler->getById($examId);

        if (!$exam) {
            abort(404);
        }

        $categoryId = (int) $request->input('category_id', 0);

        if (!$categoryId) {
            return back()->with('flash_error', 'Vui lòng chọn danh mục.');
        }

        $params = $request->all();
        $targetSectionCode = $request->filled('target_section_code') ? trim((string) $request->input('target_section_code')) : null;
        $targetMondaiId = $request->filled('target_mondai_id') ? (int) $request->input('target_mondai_id') : null;
        $sectionMessage = $this->handler->getTargetSectionSelectionError($examId, $targetSectionCode);

        if ($sectionMessage !== null) {
            return back()
                ->withInput()
                ->with('flash_error', $sectionMessage);
        }

        try {
            $added = $this->handler->processImportByCategory($examId, $categoryId, $params, $targetSectionCode, $targetMondaiId);
        } catch (ValidationException $e) {
            return back()->withInput()->with('flash_error', $e->getMessage());
        }

        if ($added <= 0) {
            return back()
                ->withInput()
                ->with('flash_error', 'Nguồn câu hỏi hiện tại không có câu phù hợp với section đã chọn, hoặc section này đã đủ số lượng cấu hình.');
        }

        if (($exam->question_generation_mode ?? 'fixed') === 'random_per_student') {
            return back()->with('flash_message', "Đã cấu hình nguồn rút ngẫu nhiên cho section với {$added} câu theo thiết lập.");
        }

        return back()->with('flash_message', "Đã thêm {$added} câu hỏi từ danh mục.");
    }

    /**
     * Recalculate exam scoring.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function recalculate(int $id): RedirectResponse
    {
        $this->handler->recalculatePoints($id);

        return back()->with('flash_message', 'Đã đồng bộ lại điểm TN/TL cho đề thi.');
    }

    /**
     * Delete an exam.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $this->handler->delete($id);

        return redirect('/admincp/center/thi')->with('flash_message', 'Đã xoá đề thi.');
    }

    /**
     * Add a question to the exam.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function addQuestion(Request $request, int $examId): RedirectResponse
    {
        $request->validate([
            'content' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $this->validateQuestionContentRequirement($request, $attribute, $value, $fail);
                },
            ],
            'noi_dung' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $this->validateQuestionContentRequirement($request, $attribute, $value, $fail);
                },
            ],
            'section_code' => 'nullable|string|max:80',
        ]);

        $result = $this->handler->addQuestionFromRequest($examId, $request);

        if (!($result['ok'] ?? false)) {
            return back()
                ->withInput()
                ->with('flash_error', (string) ($result['message'] ?? 'Không thể thêm câu hỏi.'));
        }

        return back()->with('flash_message', 'Đã thêm câu hỏi mới.');
    }

    /**
     * Update an exam question.
     *
     * @param Request $request
     * @param int $questionId
     *
     * @return RedirectResponse
     */
    public function updateQuestion(Request $request, int $questionId): RedirectResponse
    {
        $request->validate([
            'content' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $this->validateQuestionContentRequirement($request, $attribute, $value, $fail);
                },
            ],
            'noi_dung' => [
                'nullable',
                'string',
                function (string $attribute, mixed $value, Closure $fail) use ($request): void {
                    $this->validateQuestionContentRequirement($request, $attribute, $value, $fail);
                },
            ],
            'section_code' => 'nullable|string|max:80',
        ]);

        $result = $this->handler->updateQuestionFromRequest($questionId, $request);

        if (!($result['found'] ?? false)) {
            abort(404);
        }

        if (!($result['ok'] ?? false)) {
            return back()
                ->withInput()
                ->with('flash_error', (string) ($result['message'] ?? 'Không thể cập nhật câu hỏi.'));
        }

        return back()->with('flash_message', 'Đã cập nhật câu hỏi.');
    }

    /**
     * Delete an exam question.
     *
     * @param int $questionId
     *
     * @return JsonResponse
     */
    public function deleteQuestion(int $questionId): JsonResponse
    {
        $this->handler->deleteQuestion($questionId);

        return response()->json(['success' => true]);
    }

    /**
     * Shuffle exam questions.
     *
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function shuffle(int $examId): RedirectResponse
    {
        $this->handler->shuffleQuestions($examId);

        return back()->with('flash_message', 'Đã xáo trộn thứ tự câu hỏi.');
    }

    /**
     * Import selected questions manually.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function importManual(Request $request, int $examId): RedirectResponse
    {
        $mixedIds = $request->input('qb_ids', []);
        $targetSectionCode = $request->filled('target_section_code') ? trim((string) $request->input('target_section_code')) : null;
        $targetMondaiId = $request->filled('target_mondai_id') ? (int) $request->input('target_mondai_id') : null;
        $sectionMessage = $this->handler->getTargetSectionSelectionError($examId, $targetSectionCode);

        if ($sectionMessage !== null) {
            return back()
                ->withInput()
                ->with('flash_error', $sectionMessage);
        }

        if (empty($mixedIds)) return back()->with('error', 'Chưa chọn câu hỏi.');

        $qbIds = collect($mixedIds)->filter(fn ($id) => is_numeric($id))->map(fn ($id) => (int) $id)->values()->all();
        $groupItemRefs = collect($mixedIds)
            ->filter(fn ($id) => is_string($id) && str_starts_with($id, 'group_item:'))
            ->values()
            ->all();

        $count = 0;

        if (!empty($qbIds)) {
            $count += $this->handler->importQuestions($examId, $qbIds, $targetSectionCode, $targetMondaiId);
        }

        if (!empty($groupItemRefs)) {
            $count += $this->handler->importGroupItems($examId, $groupItemRefs, $targetSectionCode, $targetMondaiId);
        }

        if ($count <= 0) {
            return back()
                ->withInput()
                ->with('flash_error', 'Các câu hỏi đã chọn không phù hợp với section đang chọn, hoặc section này đã đủ số lượng.');
        }

        return back()->with('flash_message', "Đã thêm {$count} câu hỏi vào đề thi.");
    }

    /**
     * Import a question group.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function importGroup(Request $request, int $examId): RedirectResponse
    {
        $targetSectionCode = $request->filled('target_section_code') ? trim((string) $request->input('target_section_code')) : null;
        $targetMondaiId = $request->filled('target_mondai_id') ? (int) $request->input('target_mondai_id') : null;
        $result = $this->handler->handleGroupImport(
            $examId,
            (int) $request->input('group_id', 0),
            (int) $request->input('requested_count', 0),
            $targetSectionCode,
            $targetMondaiId
        );
        $response = back()
            ->with($result['flash_key'], $result['message'])
            ->with('group_import_section_code', $targetSectionCode)
            ->with('group_import_mondai_id', $targetMondaiId);

        return $result['with_input'] ? $response->withInput() : $response;
    }

    /**
     * Import questions from another exam.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function importFromExam(Request $request, int $examId): RedirectResponse
    {
        $examQIds = $request->input('exam_q_ids', []);
        $targetSectionCode = $request->filled('target_section_code') ? trim((string) $request->input('target_section_code')) : null;
        $targetMondaiId = $request->filled('target_mondai_id') ? (int) $request->input('target_mondai_id') : null;
        $sectionMessage = $this->handler->getTargetSectionSelectionError($examId, $targetSectionCode);

        if ($sectionMessage !== null) {
            return back()
                ->withInput()
                ->with('flash_error', $sectionMessage);
        }

        if (empty($examQIds)) return back()->with('error', 'Chưa chọn câu hỏi nào.');

        $added = $this->handler->importQuestionsFromExam($examId, $examQIds, $targetSectionCode, $targetMondaiId);

        if ($added <= 0) {
            return back()
                ->withInput()
                ->with('flash_error', 'Các câu hỏi đã chọn không phù hợp với section đang chọn, hoặc section này đã đủ số lượng.');
        }

        return back()->with('flash_message', "Đã sao chép {$added} câu hỏi thành công.");
    }

    /**
     * Add a new exam session.
     *
     * @param Request $request
     * @param int $examId
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return RedirectResponse
     */
    public function addSession(Request $request, int $examId): RedirectResponse
    {
        $structureMessage = $this->handler->getQuestionStructureBlockingMessage($examId);

        if ($structureMessage !== null) {
            return back()
                ->withInput()
                ->with('flash_error', $structureMessage);
        }

        $request->validate(['ngay_thi' => 'required|date', 'gio_bat_dau' => 'required']);
        $data = $request->all();
        $data['created_by'] = session()->get('email');
        $this->handler->createSession($examId, $data);

        return back()->with('flash_message', 'Đã tạo suất thi mới.');
    }

    /**
     * Delete an exam session.
     *
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function deleteSession(int $sessionId): JsonResponse
    {
        $this->handler->deleteSession($sessionId);

        return response()->json(['success' => true]);
    }

    /**
     * Register a student to a session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function registerStudent(Request $request, int $sessionId): JsonResponse
    {
        $ok = $this->handler->registerStudentSession($sessionId, (string)$request->input('masv'));

        return response()->json(['success' => $ok, 'message' => $ok ? 'Đã đăng ký' : 'Đã đầy hoặc đã đăng ký trước đó']);
    }

    /**
     * Get students registered for a session.
     *
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function ajaxSessionStudents(int $sessionId): JsonResponse
    {
        return response()->json($this->handler->getSessionStudents($sessionId));
    }

    /**
     * Get students from the exam class.
     *
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function ajaxClassStudents(int $examId): JsonResponse
    {
        return response()->json($this->handler->getClassStudents($examId));
    }

    /**
     * Sync students assigned to a session.
     *
     * @param Request $request
     * @param int $sessionId
     *
     * @return JsonResponse
     */
    public function ajaxSyncSessionStudents(Request $request, int $sessionId): JsonResponse
    {
        $this->handler->syncSessionStudents($sessionId, $request->input('masvs', []));

        return response()->json(['success' => true]);
    }

    /**
     * Generate random questions for an exam.
     *
     * @param Request $request
     * @param int $examId
     *
     * @return RedirectResponse
     */
    public function generateRandom(Request $request, int $examId): RedirectResponse
    {
        $request->validate(['count' => 'required|integer|min:1|max:100']);
        $targetSectionCode = $request->filled('target_section_code') ? trim((string) $request->input('target_section_code')) : null;
        $targetMondaiId = $request->filled('target_mondai_id') ? (int) $request->input('target_mondai_id') : null;
        $sectionMessage = $this->handler->getTargetSectionSelectionError($examId, $targetSectionCode);

        if ($sectionMessage !== null) {
            return back()
                ->withInput()
                ->with('flash_error', $sectionMessage);
        }

        $added = $this->handler->generateRandomExam(
            $examId,
            (int)$request->input('count'),
            $request->input('monhoc_id') ? (int)$request->input('monhoc_id') : null,
            $request->input('do_kho') ?: null,
            $request->input('category_id') ? (int)$request->input('category_id') : null,
            $request->input('chuong') ?: null,
            $targetSectionCode,
            $targetMondaiId
        );

        if ($added <= 0) {
            return back()
                ->withInput()
                ->with('flash_error', 'Ngân hàng hiện không có câu phù hợp với section đang chọn, hoặc section này đã đủ số lượng.');
        }

        return back()->with('flash_message', "Đã thêm {$added} câu hỏi từ ngân hàng.");
    }

    /**
     * Check question pool sufficiency for a random exam.
     *
     * @param int $examId
     *
     * @return JsonResponse
     */
    public function checkPool(int $examId): JsonResponse
    {
        $exam = $this->handler->getById($examId);

        if (!$exam) {
            abort(404);
        }

        $result = $this->handler->checkPoolSufficiency($examId);

        return response()->json($result);
    }

    /**
     * Return question bank category stats for the given category.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function ajaxBankCategoryStats(Request $request): JsonResponse
    {
        $categoryId = $request->input('category_id') ? (int) $request->input('category_id') : null;
        $stats = $this->handler->getBankCategoriesWithStats($categoryId);

        return response()->json($stats);
    }

    /**
     * Return importable question bank items for one category.
     *
     * @param int $categoryId
     *
     * @return JsonResponse
     */
    public function ajaxBankCategoryQuestions(int $categoryId): JsonResponse
    {
        return response()->json(
            $this->handler->getBankQuestionsByCategoryForImport($categoryId)
        );
    }

    /**
     * Export exam results as CSV.
     *
     * @param int $examId
     *
     * @return StreamedResponse
     */
    public function exportCsv(int $examId): StreamedResponse
    {
        $rows = $this->handler->exportResultsCsv($examId);
        $exam = $this->handler->getById($examId);
        $filename = 'ket_qua_thi_' . ($exam->title ?? $examId) . '_' . date('Ymd_His') . '.csv';

        return response()->stream(function () use ($rows) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF)); // BOM

            foreach ($rows as $row) fputcsv($file, $row);

            fclose($file);
        }, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Review an exam attempt.
     *
     * @param int $attemptId
     *
     * @return Factory|View
     */
    public function reviewAttempt(Request $request, int $attemptId): Factory|View
    {
        $review = $this->handler->getAttemptReview($attemptId);

        if (!$review) abort(404);

        $exam = $this->handler->getById($review['attempt']->exam_id);
        $backUrl = $request->query('back');

        if (!is_string($backUrl) || !str_starts_with($backUrl, '/')) {
            $backUrl = null;
        }

        return view('trungtam.exam.review', compact('review', 'exam', 'backUrl'));
    }

    /**
     * Validate whether the parent question content is required for the given type.
     *
     * @param Request $request
     * @param string $attribute
     * @param mixed $value
     * @param Closure $fail
     *
     * @return void
     */
    protected function validateQuestionContentRequirement(Request $request, string $attribute, mixed $value, Closure $fail): void
    {
        if ((string) $request->input('loai') === 'AUDIO_TRAC_NGHIEM') {
            return;
        }

        $content = trim((string) $request->input('content', ''));
        $questionContent = trim((string) $request->input('noi_dung', ''));

        if ($content !== '' || $questionContent !== '') {
            return;
        }

        if ($attribute !== 'noi_dung') {
            return;
        }

        $fail('Vui lòng nhập nội dung câu hỏi.');
    }

    /**
     * Resolve allowed audience modes for one exam kind.
     *
     * @param string $examKind
     *
     * @return array
     */
    private function resolveAllowedAudienceModes(string $examKind): array
    {
        if ($examKind === CenterExam::MOCK_TEST_EXAM_KIND) {
            return [CenterExam::DEFAULT_AUDIENCE_MODE, CenterExam::GUEST_AUDIENCE_MODE];
        }

        return [CenterExam::DEFAULT_AUDIENCE_MODE];
    }
}
