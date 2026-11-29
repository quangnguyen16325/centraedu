<?php

namespace App\Validators\Request\Api;

use App\Constants\HocVienAssessmentConstants;
use Illuminate\Http\Request;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class HocVienAssessmentValidator
{
    /**
     * Require an explicit class when issuing a mobile homework session.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateHomeworkWebview(Request $request): array
    {
        return Validator::make($request->all(), ['class_id' => 'required|integer|min:1'])->validate();
    }

    /**
     * Validate the opaque single-use WebView login ticket.
     *
     * @param Request $request
     *
     * @throws HttpResponseException
     *
     * @return array
     */
    public function validateHomeworkWebviewTicket(Request $request): array
    {
        $validator = Validator::make($request->request->all(), ['ticket' => 'required|string|size:64|regex:/^[A-Za-z0-9]+$/']);

        if ($validator->fails()) {
            throw new HttpResponseException(response('Yêu cầu mở bài tập không hợp lệ. Hãy mở lại từ ứng dụng.', 422, ['Cache-Control' => 'private, no-store']));
        }

        return $validator->validated();
    }

    /**
     * Validate optional class context for a protected assignment preview.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateHomeworkPreview(Request $request): array
    {
        return Validator::make($request->query(), ['class_id' => 'nullable|integer|min:1'])->validate();
    }

    /**
     * Validate an attempt start request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStart(Request $request): array
    {
        return Validator::make($request->all(), [
            'class_id' => 'nullable|integer|min:1',
            'password' => 'nullable|string|max:255',
        ], [
            'class_id.integer' => 'Mã lớp học phải là số nguyên.',
            'class_id.min' => 'Mã lớp học không hợp lệ.',
            'password.string' => 'Mật khẩu bài thi không hợp lệ.',
            'password.max' => 'Mật khẩu bài thi không được vượt quá 255 ký tự.',
        ])->validate();
    }

    /**
     * Validate attempt answers.
     *
     * @param Request $request
     * @param bool $required
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateAnswers(Request $request, bool $required = true): array
    {
        return Validator::make($request->all(), [
            'answers' => ($required ? 'required' : 'nullable') . '|array',
        ], [
            'answers.required' => 'Vui lòng gửi danh sách câu trả lời.',
            'answers.array' => 'Danh sách câu trả lời không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate a quiz answer attachment.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateQuizAttachment(Request $request): array
    {
        return Validator::make($request->all(), [
            'question_id' => 'required|integer|min:1',
            'file' => 'required|file|max:' . HocVienAssessmentConstants::MAX_UPLOAD_SIZE_KB,
        ], [
            'question_id.required' => 'Thiếu mã câu hỏi.',
            'question_id.integer' => 'Mã câu hỏi không hợp lệ.',
            'question_id.min' => 'Mã câu hỏi không hợp lệ.',
            'file.required' => 'Vui lòng chọn tệp câu trả lời.',
            'file.file' => 'Tệp câu trả lời không hợp lệ.',
            'file.max' => 'Tệp câu trả lời không được vượt quá 50 MB.',
        ])->validate();
    }

    /**
     * Validate a mobile homework submission.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateHomeworkSubmission(Request $request): array
    {
        return Validator::make($request->all(), [
            'class_id' => 'nullable|integer|min:1',
            'idempotency_key' => 'required|string|min:8|max:100',
            'noi_dung_bai_lam' => 'nullable|string|max:50000',
            'files' => 'nullable|array|max:' . HocVienAssessmentConstants::MAX_HOMEWORK_FILES,
            'files.*' => 'file|max:' . HocVienAssessmentConstants::MAX_UPLOAD_SIZE_KB,
            'file_dinh_kem' => 'nullable|file|max:' . HocVienAssessmentConstants::MAX_UPLOAD_SIZE_KB,
            'quiz_answers' => 'nullable|array',
        ], [
            'class_id.integer' => 'Mã lớp học phải là số nguyên.',
            'class_id.min' => 'Mã lớp học không hợp lệ.',
            'idempotency_key.required' => 'Thiếu khóa chống nộp bài trùng.',
            'idempotency_key.string' => 'Khóa chống nộp bài trùng không hợp lệ.',
            'idempotency_key.min' => 'Khóa chống nộp bài trùng phải có ít nhất 8 ký tự.',
            'idempotency_key.max' => 'Khóa chống nộp bài trùng không được vượt quá 100 ký tự.',
            'noi_dung_bai_lam.string' => 'Nội dung bài làm không hợp lệ.',
            'noi_dung_bai_lam.max' => 'Nội dung bài làm quá dài.',
            'files.array' => 'Danh sách tệp đính kèm không hợp lệ.',
            'files.max' => 'Mỗi lần nộp chỉ được đính kèm tối đa 10 tệp.',
            'files.*.file' => 'Tệp đính kèm không hợp lệ.',
            'files.*.max' => 'Mỗi tệp đính kèm không được vượt quá 50 MB.',
            'file_dinh_kem.file' => 'Tệp đính kèm không hợp lệ.',
            'file_dinh_kem.max' => 'Tệp đính kèm không được vượt quá 50 MB.',
            'quiz_answers.array' => 'Danh sách đáp án bài tập không hợp lệ.',
        ])->validate();
    }

    /**
     * Validate a mobile homework draft request.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateHomeworkDraft(Request $request): array
    {
        return Validator::make($request->all(), [
            'class_id' => 'nullable|integer|min:1',
            'noi_dung_bai_lam' => 'nullable|string|max:50000',
            'quiz_answers' => 'nullable|array',
        ], [
            'class_id.integer' => 'Mã lớp học phải là số nguyên.',
            'class_id.min' => 'Mã lớp học không hợp lệ.',
            'noi_dung_bai_lam.string' => 'Nội dung bài làm không hợp lệ.',
            'noi_dung_bai_lam.max' => 'Nội dung bài làm quá dài.',
            'quiz_answers.array' => 'Danh sách đáp án bài tập không hợp lệ.',
        ])->validate();
    }
}
