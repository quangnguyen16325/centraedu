<?php

namespace App\Validators\Request;

use App\Entity\Center\CenterExam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ThiCuoiHocPhanValidator
{
    /**
     * Validate exam creation request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $allowedAudienceModes = $this->resolveAllowedAudienceModes((string) $request->input('exam_kind', 'test'));

        $validator = Validator::make($request->all(), [
            'center_lhp_id' => 'nullable|integer|exists:table_center_lophocphan,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'title' => 'required|string',
            'description' => 'nullable|string',
            'exam_type' => ['required', Rule::in(CenterExam::EXAM_TYPES)],
            'exam_kind' => ['nullable', Rule::in(CenterExam::EXAM_KINDS)],
            'doing_status' => ['required', Rule::in(CenterExam::DOING_STATUSES)],
            'audience_mode' => ['required', Rule::in($allowedAudienceModes)],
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
            'jft_timing_mode' => 'nullable|in:sections,whole_exam',
            'shuffle_questions' => 'nullable|boolean',
            'correct_points' => 'nullable|numeric|min:0',
            'wrong_points' => 'nullable|numeric|min:0',
            'question_generation_mode' => ['nullable', Rule::in(CenterExam::GENERATION_MODES)],
            'sections_json' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $this->validateSectionsJson($validator, $request);
        });

        return $validator->validate();
    }

    /**
     * Validate exam update request payload.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateUpdate(Request $request): array
    {
        $allowedAudienceModes = $this->resolveAllowedAudienceModes((string) $request->input('exam_kind', 'test'));

        $validator = Validator::make($request->all(), [
            'center_lhp_id' => 'nullable|integer|exists:table_center_lophocphan,id',
            'category_id' => 'nullable|integer|exists:table_center_category,id',
            'title' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
            'duration_minutes' => 'nullable|integer|min:1',
            'max_attempts' => 'nullable|integer|min:0',
            'mc_count' => 'nullable|integer|min:0',
            'essay_count' => 'nullable|integer|min:0',
            'multiple_choice_score' => 'nullable|numeric|min:0',
            'essay_score' => 'nullable|numeric|min:0',
            'total_score' => 'nullable|numeric|min:0',
            'pass_score' => 'nullable|numeric|min:0|max:100',
            'publish_grade' => 'nullable|integer|in:0,1',
            'exam_type' => ['sometimes', 'required', Rule::in(CenterExam::EXAM_TYPES)],
            'exam_kind' => ['nullable', Rule::in(CenterExam::EXAM_KINDS)],
            'doing_status' => ['nullable', Rule::in(CenterExam::DOING_STATUSES)],
            'audience_mode' => ['nullable', Rule::in($allowedAudienceModes)],
            'pct_easy' => 'nullable|integer|min:0|max:100',
            'pct_medium' => 'nullable|integer|min:0|max:100',
            'pct_hard' => 'nullable|integer|min:0|max:100',
            'pass_points' => 'nullable|numeric|min:0',
            'exam_mode' => ['nullable', Rule::in(CenterExam::EXAM_MODES)],
            'language_code' => ['nullable', Rule::in(CenterExam::LANGUAGE_CODES)],
            'framework_code' => 'nullable|string|max:50',
            'level_code' => ['nullable', 'string', 'max:50', 'regex:/^[A-Za-z0-9_.-]+$/'],
            'structure_mode' => ['nullable', Rule::in(CenterExam::STRUCTURE_MODES)],
            'public_practice_mode' => ['nullable', Rule::in(CenterExam::PUBLIC_PRACTICE_MODES)],
            'explanation_visibility_mode' => ['nullable', Rule::in(CenterExam::EXPLANATION_VISIBILITY_MODES)],
            'audio_seek_lock_enabled' => 'nullable|boolean',
            'audio_max_plays' => 'nullable|integer|min:0|max:20',
            'jft_timing_mode' => 'nullable|in:sections,whole_exam',
            'shuffle_questions' => 'nullable|boolean',
            'correct_points' => 'nullable|numeric|min:0',
            'wrong_points' => 'nullable|numeric|min:0',
            'sections_json' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $this->validateSectionsJson($validator, $request);
        });

        return $validator->validate();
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

    /**
     * Validate sections_json payload inside request.
     *
     * @param object $validator
     * @param Request $request
     *
     * @return void
     */
    private function validateSectionsJson(object $validator, Request $request): void
    {
        $sectionsJson = $request->input('sections_json');

        if (empty($sectionsJson)) {
            return;
        }

        $sections = json_decode((string) $sectionsJson, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($sections)) {
            $validator->errors()->add('sections_json', 'Cấu trúc các phần thi không hợp lệ.');
            return;
        }

        foreach ($sections as $index => $section) {
            if (!is_array($section)) {
                $validator->errors()->add('sections_json', 'Dữ liệu phần thi #' . ($index + 1) . ' không hợp lệ.');
                continue;
            }

            $sectionName = trim((string)($section['section_name'] ?? ''));

            if ('' === $sectionName) {
                $validator->errors()->add('sections_json', 'Phần thi #' . ($index + 1) . ' đang thiếu tên phần.');
            }

            $questionBucket = trim((string)($section['question_bucket'] ?? 'objective'));

            if (!in_array($questionBucket, ['objective', 'manual'], true)) {
                $validator->errors()->add('sections_json', 'Phần thi "' . $sectionName . '" có nhóm câu hỏi không hợp lệ.');
            }

            $questionCount = max(0, (int)($section['question_count'] ?? 0));
            $sectionScore = (float)($section['section_score'] ?? 0);

            if ($questionCount <= 0 || $sectionScore <= 0) {
                $validator->errors()->add('sections_json', 'Phần thi "' . $sectionName . '" phải có số câu và điểm lớn hơn 0.');
            }

            $passQuestionCount = max(0, (int)($section['pass_question_count'] ?? 0));

            if ('objective' === $questionBucket && $passQuestionCount > $questionCount) {
                $validator->errors()->add('sections_json', 'Phần thi "' . $sectionName . '" không thể yêu cầu số câu đạt lớn hơn tổng số câu.');
            }
        }
    }
}
