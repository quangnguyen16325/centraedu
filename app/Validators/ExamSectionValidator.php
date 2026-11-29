<?php

namespace App\Validators;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Validation\ValidationException;

class ExamSectionValidator
{
    /**
     * Validate one section payload. Throws ValidationException on failure.
     *
     * @param mixed $section
     * @param int $index
     * @return void
     */
    public function validateSection(mixed $section, int $index): void
    {
        if (!is_array($section)) {
            throw ValidationException::withMessages([
                'sections_json' => 'Dữ liệu phần thi #' . ($index + 1) . ' không hợp lệ.',
            ]);
        }

        $sectionName = trim((string)($section['section_name'] ?? ''));
        $questionBucket = trim((string)($section['question_bucket'] ?? 'objective'));
        $questionCount = max(0, (int)($section['question_count'] ?? 0));
        $passQuestionCount = max(0, (int)($section['pass_question_count'] ?? 0));
        $sectionScore = round((float)($section['section_score'] ?? 0), 2);

        $hasAnyData = '' !== $sectionName
            || '' !== trim((string)($section['skill_code'] ?? ''))
            || '' !== trim((string)($section['instructions'] ?? ''))
            || $questionCount > 0
            || $sectionScore > 0;

        if (!$hasAnyData) {
            return;
        }

        if ('' === $sectionName) {
            throw ValidationException::withMessages([
                'sections_json' => 'Phần thi #' . ($index + 1) . ' đang thiếu tên phần.',
            ]);
        }

        if (!in_array($questionBucket, KiemTraCuoiHocPhanHandler::QUESTION_BUCKETS, true)) {
            throw ValidationException::withMessages([
                'sections_json' => 'Phần thi "' . $sectionName . '" có nhóm câu hỏi không hợp lệ.',
            ]);
        }

        if ($questionCount <= 0 || $sectionScore <= 0) {
            throw ValidationException::withMessages([
                'sections_json' => 'Phần thi "' . $sectionName . '" phải có số câu và điểm lớn hơn 0.',
            ]);
        }

        if ('objective' === $questionBucket && $passQuestionCount > $questionCount) {
            throw ValidationException::withMessages([
                'sections_json' => 'Phần thi "' . $sectionName . '" không thể yêu cầu số câu đạt lớn hơn tổng số câu.',
            ]);
        }
    }
}
