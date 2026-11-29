<?php

namespace App\Controller\Center\BaiTapVeNha;

use App\Controller\Controller;
use App\Helpers\CenterHomeworkFileTypeHelper;
use App\Handler\Center\BaiTapVeNha\SinhVienHomeWorkHandler;
use App\Handler\Center\BaiTapVeNha\HomeworkAssignmentPreviewHandler;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SinhVienHomeWorkController extends Controller
{
    public function __construct(
        private readonly SinhVienHomeWorkHandler $handler,
        private readonly HomeworkAssignmentPreviewHandler $assignmentPreviewHandler
    ) {
    }

    /**
     * Show an authorized read-only assignment document.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return Response|StreamedResponse
     */
    public function assignmentPreview(Request $request, int $id, int $fileId): Response|StreamedResponse
    {
        return $this->assignmentPreviewHandler->previewWeb($request, $id, $fileId);
    }

    /**
     * Serve an authorized PDF byte range for the embedded reader.
     *
     * @param Request $request
     * @param int $id
     * @param int $fileId
     *
     * @return StreamedResponse
     */
    public function assignmentPdf(Request $request, int $id, int $fileId): StreamedResponse
    {
        return $this->assignmentPreviewHandler->pdfWeb($request, $id, $fileId);
    }

    /**
     * @return View|RedirectResponse
     */
    public function index(): RedirectResponse|View
    {
        if (!session('is_center_sv')) {
            return redirect('/admincp');
        }

        $masv = session('masv');
        $data = $this->handler->getIndexData($masv);

        return view('trungtam.hocvien.bai_tap', $data);
    }

    /**
     * Show homework detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse|View
     */
    public function detail(Request $request, int $id): RedirectResponse|View
    {
        if (!session('is_center_sv')) {
            return redirect('/admincp');
        }

        $masv = (string)session('masv', '');
        $classId = $this->requestClassId($request, $masv);
        $base = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        if (!$this->handler->studentCanAccessHomework($id, $masv, $classId)) {
            return redirect($base . '/bai-tap')
                ->with('flash_error', 'Bạn không có quyền truy cập bài tập này.');
        }

        $isRetake = $request->boolean('retake');
        $data = $this->handler->getDetail($id, $masv, $classId, $isRetake);

        if (!$data) {
            return redirect($base . '/bai-tap');
        }

        if (null === $classId && !empty($data['hw']->center_lhp_id)) {
            $classId = (int)$data['hw']->center_lhp_id;
        }

        $data['isInlinePreviewHomework'] = $request->boolean('iframe');
        $data['isSubmittedFromIframe'] = $request->boolean('submitted');
        $data['isRetake'] = $isRetake;
        $data['hvBase'] = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $data['homeworkClassId'] = $classId;

        return view('trungtam.hocvien.bai_tap_detail', $data);
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse|View
     */
    public function adminPreview(Request $request, int $id): RedirectResponse|View
    {
        $teacherPreview = $request->routeIs('center.gv.program.preview.homework');

        if (!session('emailtrungtam') && !$teacherPreview) {
            return redirect('/admincp');
        }

        $data = $this->handler->getDetail($id, '__admin_preview__');

        if (!$data) {
            return redirect('/admincp/center/bai-tap')
                ->with('flash_message', 'Không tìm thấy bài tập');
        }

        $data['isPreviewHomework'] = true;
        $data['isInlinePreviewHomework'] = $request->boolean('preview');
        $data['hvBase'] = '/admincp/center';
        $data['previewBackUrl'] = $teacherPreview
            ? route('center.gv.program.detail', ['id' => (int)$request->query('program_id')])
            : url()->previous();

        return view('trungtam.hocvien.bai_tap_detail', $data);
    }

    /**
     * Submit homework.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $id): RedirectResponse
    {
        if (!session('is_center_sv')) {
            return redirect('/admincp');
        }

        $masv = (string)session('masv', '');
        $classId = $this->requestClassId($request, $masv);
        $base = config('app.is_center') ? '/hoc-vien' : '/sv/center';

        if (!$this->handler->studentCanAccessHomework($id, $masv, $classId)) {
            return redirect($base . '/bai-tap')
                ->with('flash_error', 'Bạn không có quyền nộp bài tập này.');
        }

        $homework = $this->handler->findHomeworkById($id);

        if (!$homework) {
            return redirect($base . '/bai-tap')->with('flash_error', 'Bài tập không tồn tại');
        }

        if (null === $classId && !empty($homework->center_lhp_id)) {
            $classId = (int)$homework->center_lhp_id;
        }

        $attemptState = $this->handler->getSubmissionAttemptState($id, $masv, $homework, $classId);

        if (!$attemptState['can_submit']) {
            $errorMessage = 'Bài tập đã được giáo viên chấm nên bạn không thể chỉnh sửa hoặc nộp lại.';

            if (($homework->loai_bai_tap ?? 'file') === 'quiz') {
                if ($attemptState['deadline_passed']) {
                    $errorMessage = 'Bài tập đã quá hạn nên bạn không thể làm thêm lượt mới.';
                } elseif ($attemptState['waiting_for_result']) {
                    $errorMessage = 'Bạn cần chờ hệ thống hoặc giáo viên công bố kết quả lượt hiện tại trước khi làm lại.';
                } elseif ($attemptState['is_passed']) {
                    $errorMessage = 'Bạn đã đạt mức điểm yêu cầu nên không cần làm lại thêm lượt.';
                } elseif (($attemptState['remaining_attempts'] ?? 0) <= 0) {
                    $errorMessage = 'Bạn đã dùng hết số lần làm bài được cấu hình.';
                }
            }

            return redirect($this->homeworkRedirectUrl($request, $id))
                ->with('flash_error', $errorMessage);
        }

        $maxSize = $homework->max_file_size ? ($homework->max_file_size * 1024) : config('center.upload_max_size', 10240);
        $allowedMimes = CenterHomeworkFileTypeHelper::toArray(
            $homework->allowed_file_types,
            config('center.allowed_upload_mimes', 'pdf,doc,docx,txt,jpg,jpeg,png,zip,rar')
        );

        $rules = [
            'file_dinh_kem' => 'nullable|file|max:' . $maxSize . '|mimes:' . implode(',', $allowedMimes),
            'noi_dung_bai_lam' => 'nullable|string',
        ];

        if ($request->hasFile('quiz_answers') && is_array($request->file('quiz_answers'))) {
            foreach ($request->file('quiz_answers') as $qid => $file) {
                $rules['quiz_answers.' . $qid] = 'nullable|file|max:' . $maxSize . '|mimes:' . implode(',', $allowedMimes);
            }
        }

        $request->validate($rules, [
            'file_dinh_kem.max' => 'File đính kèm không được vượt quá ' . ($maxSize / 1024) . 'MB.',
            'file_dinh_kem.mimes' => 'File đính kèm phải có định dạng: ' . implode(', ', $allowedMimes) . '.',
            'file_dinh_kem.uploaded' => 'Dung lượng file tải lên vượt quá giới hạn hệ thống. File đính kèm không được vượt quá ' . ($maxSize / 1024) . 'MB.',
            'quiz_answers.*.uploaded' => 'Dung lượng file tải lên vượt quá giới hạn hệ thống. File câu hỏi không được vượt quá ' . ($maxSize / 1024) . 'MB.',
            'quiz_answers.*.max' => 'File câu hỏi không được vượt quá ' . ($maxSize / 1024) . 'MB.',
            'quiz_answers.*.mimes' => 'File câu hỏi phải có định dạng: ' . implode(', ', $allowedMimes) . '.',
        ]);

        $quizAnswersList = $request->input('quiz_answers') ?? [];

        if (is_array($quizAnswersList)) {
            foreach ($quizAnswersList as $qid => $val) {
                if (is_string($val) && str_starts_with($val, 'data:audio/')) {
                    $sizeKb = (strlen($val) * 0.75) / 1024;

                    if ($sizeKb > $maxSize) {
                        return redirect($this->homeworkRedirectUrl($request, $id))
                            ->withInput()
                            ->with('flash_error', 'File ghi âm không được vượt quá ' . ($maxSize / 1024) . 'MB.');
                    }
                }
            }
        }

        $hasTextContent = filled(trim((string)$request->input('noi_dung_bai_lam', '')));
        $hasMainAttachment = $request->hasFile('file_dinh_kem');
        $hasQuizPayload = $this->hasQuizAnswerPayload($request);
        $allowEmptySubmission = (bool)$request->boolean('allow_empty_submission');

        if (!$hasTextContent && !$hasMainAttachment && !$hasQuizPayload && !$allowEmptySubmission) {
            return redirect($this->homeworkRedirectUrl($request, $id))
                ->withInput()
                ->with('flash_error', 'Vui lòng nhập nội dung hoặc đính kèm file trước khi nộp bài. Nếu muốn nộp bài rỗng, hãy xác nhận lại trên màn hình nộp bài.');
        }

        $this->handler->submit($request, $id, $masv, $classId);

        return redirect($this->homeworkRedirectUrl($request, $id, true))
            ->with('flash_message', 'Đã nộp bài thành công!');
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @throws ConnectionException
     *
     * @return StreamedResponse|RedirectResponse|Response
     */
    public function downloadSubmittedFile(Request $request, int $id): StreamedResponse|RedirectResponse|Response
    {
        if (!session('is_center_sv')) {
            return redirect('/admincp');
        }

        $masv = (string)session('masv', '');
        $classId = $this->requestClassId($request, $masv);
        $submission = $this->handler->findLatestStudentSubmission($id, $masv, $classId);

        if (!$submission) {
            abort(404, 'Không tìm thấy bài nộp.');
        }

        $type = $request->query('type', 'main');
        $fileUrl = null;

        if ('main' === $type) {
            $fileUrl = $submission->file_dinh_kem;
        }

        if ('question' === $type) {
            $questionId = (string)$request->query('question_id', '');
            $quizAnswers = json_decode($submission->quiz_answers ?? '{}', true) ?: [];
            $candidateUrl = $quizAnswers[$questionId] ?? null;

            if (is_string($candidateUrl) && filter_var($candidateUrl, FILTER_VALIDATE_URL)) {
                $fileUrl = $candidateUrl;
            }
        }

        if (!$fileUrl) {
            abort(404, 'Không tìm thấy file cần tải.');
        }

        $target = $this->handler->resolveSubmittedFileDownload($fileUrl, $id);

        if (null === $target) {
            abort(403, 'Đường dẫn tệp không hợp lệ.');
        }

        $disk = Storage::disk($target['disk']);

        if (!$disk->exists($target['path'])) {
            abort(404, 'Không tìm thấy file cần tải.');
        }

        return $disk->download($target['path'], $target['download_name']);
    }

    /**
     * Check whether the submission contains quiz answers.
     *
     * @param Request $request
     *
     * @return bool
     */
    protected function hasQuizAnswerPayload(Request $request): bool
    {
        $quizAnswers = $request->input('quiz_answers', []);

        foreach ($quizAnswers as $answer) {
            if (is_array($answer)) {
                $hasFilledItem = collect($answer)->contains(function ($item) {
                    return filled(is_string($item) ? trim($item) : $item);
                });

                if ($hasFilledItem) {
                    return true;
                }

                continue;
            }

            if (filled(is_string($answer) ? trim($answer) : $answer)) {
                return true;
            }
        }

        if ($request->hasFile('quiz_answers') && is_array($request->file('quiz_answers'))) {
            foreach ($request->file('quiz_answers') as $file) {
                if ($file instanceof UploadedFile) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Read class context from the request.
     *
     * @param Request $request
     *
     * @param string|null $masv
     *
     * @return int|null
     */
    private function requestClassId(Request $request, ?string $masv = null): ?int
    {
        $classId = $request->integer('class_id');

        if ($classId <= 0) {
            $referer = (string)$request->headers->get('referer', '');

            if (preg_match('~[?&]class_id=(\d+)~', $referer, $matches)) {
                $classId = (int)$matches[1];
            } elseif (preg_match('~/lop-hoc/(\d+)~', $referer, $matches)) {
                $classId = (int)$matches[1];
            }
        }

        if ($classId <= 0) {
            return null;
        }

        if (!$masv) {
            return $classId;
        }

        $isEnrolled = $this->handler->isStudentEnrolledInClass($masv, $classId);

        return $isEnrolled ? $classId : null;
    }

    /**
     * Build homework redirect URL after submit.
     *
     * @param Request $request
     * @param int $id
     * @param bool $submitted
     *
     * @return string
     */
    private function homeworkRedirectUrl(Request $request, int $id, bool $submitted = false): string
    {
        $base = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        $url = "{$base}/bai-tap/{$id}";

        if (!$request->boolean('iframe_mode')) {
            return $request->integer('class_id') > 0 ? $url . '?class_id=' . $request->integer('class_id') : $url;
        }

        $query = ['iframe=1'];

        if ($request->integer('class_id') > 0) {
            $query[] = 'class_id=' . $request->integer('class_id');
        }

        if ($submitted) {
            $query[] = 'submitted=1';
        }

        return $url . '?' . implode('&', $query);
    }
}
