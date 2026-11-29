<?php

namespace App\Validators\Request;

use App\Entity\Center\CenterExam;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CenterEntranceTestValidator
{
    /**
     * Validate a new entrance test.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateCreate(Request $request): array
    {
        $this->mergeDateTimeFields($request);

        return $request->validate($this->formRules(), $this->formMessages());
    }

    /**
     * Validate an existing entrance test.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function validateUpdate(Request $request, int $id): array
    {
        $this->mergeDateTimeFields($request);

        return $request->validate($this->formRules($id), $this->formMessages());
    }

    /**
     * Validate entrance test list date filters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateListFilters(Request $request): array
    {
        $dateRules = [
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ];

        if ($request->filled('from')) {
            $dateRules['to'][] = 'after_or_equal:from';
        }

        return $request->validate($dateRules, [
            'from.date_format' => 'Từ ngày không hợp lệ.',
            'to.date_format' => 'Đến ngày không hợp lệ.',
            'to.after_or_equal' => 'Đến ngày phải bằng hoặc sau Từ ngày.',
        ]);
    }

    /**
     * Validate an entrance test question request.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateQuestion(Request $request): array
    {
        return $request->validate(['content' => 'required|string']);
    }

    /**
     * Combine shared date and time controls into the existing datetime fields.
     *
     * @param Request $request
     *
     * @return void
     */
    private function mergeDateTimeFields(Request $request): void
    {
        foreach (['start', 'end'] as $prefix) {
            if (!$request->exists($prefix . '_date') && !$request->exists($prefix . '_time')) {
                continue;
            }

            $date = trim((string)$request->input($prefix . '_date'));
            $time = trim((string)$request->input($prefix . '_time'));
            $request->merge([
                $prefix . '_at' => '' !== $date && '' !== $time ? $date . 'T' . $time : '',
            ]);
        }
    }

    /**
     * Build form validation rules.
     *
     * @param int|null $id
     *
     * @return array
     */
    private function formRules(?int $id = null): array
    {
        $uniqueExam = Rule::unique('table_center_kiemtra_dauvao', 'exam_id');

        if ($id) {
            $uniqueExam->ignore($id);
        }

        return [
            'title' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', Rule::in(['public', 'private'])],
            'is_public' => ['nullable'],
            'exam_id' => ['required', 'integer', Rule::exists('table_center_exam', 'id')->where('exam_kind', CenterExam::MOCK_TEST_EXAM_KIND), $uniqueExam],
            'start_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'end_at' => ['required', 'date_format:Y-m-d\TH:i', 'after:start_at'],
            'description' => ['nullable', 'string', 'max:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif,webp', 'max:5120'],
        ];
    }

    /**
     * Get form validation messages.
     *
     * @return array
     */
    private function formMessages(): array
    {
        return [
            'title.required' => 'Vui lòng nhập tên bài kiểm tra.',
            'title.max' => 'Tên bài kiểm tra không được vượt quá 255 ký tự.',
            'exam_id.required' => 'Vui lòng chọn đề thi nguồn.',
            'exam_id.exists' => 'Đề thi đã chọn không tồn tại hoặc không hợp lệ.',
            'exam_id.unique' => 'Đề thi này đã được sử dụng cho bài kiểm tra đầu vào khác.',
            'start_at.required' => 'Vui lòng chọn thời gian bắt đầu.',
            'start_at.date_format' => 'Thời gian bắt đầu không đúng định dạng.',
            'end_at.required' => 'Vui lòng chọn thời gian kết thúc.',
            'end_at.date_format' => 'Thời gian kết thúc không đúng định dạng.',
            'end_at.after' => 'Thời điểm kết thúc phải lớn hơn thời điểm bắt đầu.',
            'image.image' => 'Ảnh đại diện phải là tệp hình ảnh.',
            'image.mimes' => 'Ảnh đại diện phải có định dạng: jpg, jpeg, png, gif, webp.',
            'image.max' => 'Kích thước ảnh đại diện không được vượt quá 5MB.',
        ];
    }
}
