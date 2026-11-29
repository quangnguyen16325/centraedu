<?php

namespace App\Controller\Center\NganHangCauHoi;

use App\Constants\CenterQuestionBankConstants;
use App\Constants\CommonConstants;
use App\Constants\DefaultMessageConstants;
use App\Controller\Controller;
use App\Handler\Center\NganHangCauHoi\NganHangCauHoiHandler;
use App\Validators\Request\CenterQuestionBankValidator;
use Illuminate\Console\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;
use Illuminate\View\Factory;
use Illuminate\View\View;
use InvalidArgumentException;

class NganHangCauHoiController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @param NganHangCauHoiHandler $handler
     * @param CenterQuestionBankValidator $validator
     *
     * @return void
     */
    public function __construct(
        private readonly NganHangCauHoiHandler $handler,
        private readonly CenterQuestionBankValidator $validator
    ) {
    }

    /**
     * Index.
     *
     * @param Request $request
     *
     * @return Factory|View|RedirectResponse
     */
    public function index(Request $request): Factory|View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        $filters = $this->validator->validateIndexFilters($request);

        return view(
            CenterQuestionBankConstants::VIEW_INDEX,
            $this->handler->getIndexViewData($filters)
        );
    }

    /**
     * Edit question.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function edit(int $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        $question = $this->handler->getQuestionById($id);

        if (!$question) {
            return redirect(CenterQuestionBankConstants::INDEX_PATH)
                ->with('flash_message', CenterQuestionBankConstants::MESSAGE_QUESTION_NOT_FOUND);
        }

        return redirect(route('ad.center.qbank.index') . '?edit_question=' . $id);
    }

    /**
     * Details.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function details(Request $request, int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => DefaultMessageConstants::UNAUTHORIZED], 401);
        }

        $data = $this->handler->getQuestionDetails($id, $request->query('source'));

        if (!$data) {
            return response()->json(['error' => CenterQuestionBankConstants::MESSAGE_QUESTION_NOT_FOUND], 404);
        }

        return response()->json($data);
    }

    /**
     * Toggle status.
     *
     * @param Request $request
     * @param int $id
     *
     * @return JsonResponse
     */
    public function toggleStatus(Request $request, int $id): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['error' => DefaultMessageConstants::UNAUTHORIZED], 401);
        }

        $result = $this->handler->toggleQuestionStatus($id, $request->input('trang_thai'));

        if (!$result['success']) {
            return response()->json(['error' => $result['message'] ?? CenterQuestionBankConstants::MESSAGE_QUESTION_NOT_FOUND], 404);
        }

        return response()->json($result);
    }

    /**
     * Ajax search.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function ajaxSearch(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json([], 401);
        }

        return response()->json($this->handler->searchQuestions(trim((string)$request->query('q', ''))));
    }

    /**
     * Ajax search homework.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function ajaxSearchHomework(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json([], 401);
        }

        $filters = $this->validator->validateHomeworkPickerFilters($request);

        return response()->json($this->handler->searchHomeworkQuestions(
            $filters,
            $request->hasAny(['type', 'page'])
        ));
    }

    /**
     * Get homework question filter options.
     *
     * @return JsonResponse
     */
    public function homeworkFilterOptions(): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json([], 401);
        }

        return response()->json($this->handler->getHomeworkPickerFilterOptions());
    }

    /**
     * Store.
     *
     * @param Request $r
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function store(Request $r): Application|JsonResponse|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            if ($r->ajax() || $this->wantsJsonResponse($r)) {
                return response()->json([
                    'status' => 'error',
                    'message' => DefaultMessageConstants::UNAUTHORIZED,
                ], 401);
            }

            return redirect(CommonConstants::ADMIN_PATH);
        }

        try {
            $meta = $this->validator->validateMeta($r);
            $id = $this->handler->create($r, $meta);
        } catch (ValidationException $exception) {
            return $this->validationFailureResponse($r, $exception);
        } catch (InvalidArgumentException $exception) {
            return $this->invalidPayloadResponse($r, $exception);
        }

        $saveAndContinue = ($meta['save_action'] ?? CenterQuestionBankConstants::SAVE_ACTION_SAVE)
            === CenterQuestionBankConstants::SAVE_ACTION_SAVE_AND_CONTINUE;

        if ($r->ajax() || $saveAndContinue || $this->wantsJsonResponse($r)) {
            return response()->json([
                'status' => 'success',
                'message' => CenterQuestionBankConstants::MESSAGE_CREATED,
                'save_and_continue' => $saveAndContinue,
                'question' => $this->handler->getQuestionById($id),
            ]);
        }

        return redirect(CenterQuestionBankConstants::INDEX_PATH)
            ->with('flash_message', CenterQuestionBankConstants::MESSAGE_CREATED);
    }

    /**
     * Preview uploaded question files.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function previewImport(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['message' => DefaultMessageConstants::UNAUTHORIZED], 401);
        }

        try {
            return response()->json($this->handler->previewImport($request));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Recheck edited import questions without saving them.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function reviewImportQuestions(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['message' => DefaultMessageConstants::UNAUTHORIZED], 401);
        }

        try {
            return response()->json($this->handler->reviewImportQuestions($request));
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }
    }

    /**
     * Import reviewed questions.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function import(Request $request): JsonResponse
    {
        if (!session('emailtrungtam')) {
            return response()->json(['message' => DefaultMessageConstants::UNAUTHORIZED], 401);
        }

        try {
            $result = $this->handler->import($request);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if ($result['imported'] > 0) {
            session()->flash(
                'flash_message',
                CenterQuestionBankConstants::MESSAGE_IMPORT_SUCCESS_PREFIX
                . $result['imported']
                . CenterQuestionBankConstants::MESSAGE_IMPORT_SUCCESS_SUFFIX
            );
        }

        return response()->json($result, $result['imported'] > 0 ? 200 : 422);
    }

    /**
     * Update.
     *
     * @param Request $r
     * @param mixed $id
     *
     * @return Application|JsonResponse|RedirectResponse|Redirector
     */
    public function update(Request $r, $id): Application|JsonResponse|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        try {
            $meta = $this->validator->validateMeta($r);
            $this->handler->update($r, $id, $meta);
        } catch (ValidationException $exception) {
            if (!$r->ajax() && !$this->wantsJsonResponse($r)) {
                return redirect()->back()->withInput()->withErrors($exception->errors());
            }

            return $this->validationFailureResponse($r, $exception);
        } catch (InvalidArgumentException $exception) {
            if (!$r->ajax() && !$this->wantsJsonResponse($r)) {
                return redirect()->back()->withInput()->withErrors(
                    preg_split('/\r\n|\r|\n/', $exception->getMessage()) ?: [CenterQuestionBankConstants::MESSAGE_INVALID_PAYLOAD]
                );
            }

            return $this->invalidPayloadResponse($r, $exception);
        }

        if ($r->ajax() || $this->wantsJsonResponse($r)) {
            return response()->json([
                'status' => 'success',
                'message' => CenterQuestionBankConstants::MESSAGE_UPDATED,
                'question' => $this->handler->getQuestionById((int)$id),
            ]);
        }

        return redirect(CenterQuestionBankConstants::INDEX_PATH)
            ->with('flash_message', CenterQuestionBankConstants::MESSAGE_UPDATED);
    }

    /**
     * Destroy.
     *
     * @param mixed $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy($id): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect(CommonConstants::ADMIN_PATH);
        }

        $this->handler->delete($id);

        return redirect(CenterQuestionBankConstants::INDEX_PATH)
            ->with('flash_message', CenterQuestionBankConstants::MESSAGE_DELETED);
    }

    /**
     * Build invalid payload response for store/update.
     *
     * @param Request $request
     * @param InvalidArgumentException $exception
     *
     * @return JsonResponse|RedirectResponse
     */
    private function invalidPayloadResponse(
        Request $request,
        InvalidArgumentException $exception
    ): JsonResponse|RedirectResponse {
        $message = trim((string)$exception->getMessage());
        $fallback = CenterQuestionBankConstants::MESSAGE_INVALID_PAYLOAD;

        if ($request->ajax() || $this->wantsJsonResponse($request)) {
            return response()->json([
                'status' => 'error',
                'message' => '' !== $message ? $message : $fallback,
            ], 422);
        }

        return redirect(CenterQuestionBankConstants::INDEX_PATH)
            ->withInput()
            ->withErrors(preg_split('/\r\n|\r|\n/', $message) ?: [$fallback]);
    }

    /**
     * Build validation failure response for store/update.
     *
     * @param Request $request
     * @param ValidationException $exception
     *
     * @return JsonResponse|RedirectResponse
     */
    private function validationFailureResponse(
        Request $request,
        ValidationException $exception
    ): JsonResponse|RedirectResponse {
        $messages = $exception->validator->errors()->all();

        if ($request->ajax() || $this->wantsJsonResponse($request)) {
            return response()->json([
                'status' => 'error',
                'message' => implode("\n", $messages),
                'errors' => $exception->errors(),
            ], 422);
        }

        return redirect(CenterQuestionBankConstants::INDEX_PATH)
            ->withInput()
            ->withErrors($messages);
    }

    /**
     * Detect JSON-oriented create/update submissions.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function wantsJsonResponse(Request $request): bool
    {
        return $request->expectsJson()
            || 'XMLHttpRequest' === $request->header('X-Requested-With')
            || CenterQuestionBankConstants::SAVE_ACTION_SAVE_AND_CONTINUE === $request->input('save_action');
    }
}
