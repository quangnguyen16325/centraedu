<?php

namespace App\Handler\Center\KhaoSat;

use App\Constants\CenterSurveyConstants;
use App\Handler\BaseHandler;
use App\Repository\Center\CenterSurveyRepository;
use App\Validators\Request\CenterSurveyValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class KhaoSatHandler extends BaseHandler
{
    public function __construct(
        private readonly CenterSurveyRepository $repository,
        private readonly CenterSurveyValidator $validator
    ) {
    }

    /**
     * Get survey status options.
     *
     * @return array
     */
    public function getStatusOptions(): array
    {
        return [
            'draft' => CenterSurveyConstants::STATUS_DRAFT,
            'active' => CenterSurveyConstants::STATUS_ACTIVE,
            'closed' => CenterSurveyConstants::STATUS_CLOSED,
        ];
    }

    /**
     * Get survey status options for select components.
     *
     * @return array
     */
    public function getStatusSelectOptions(): array
    {
        return [
            ['value' => CenterSurveyConstants::STATUS_DRAFT, 'label' => 'Nháp'],
            ['value' => CenterSurveyConstants::STATUS_ACTIVE, 'label' => 'Đang mở'],
            ['value' => CenterSurveyConstants::STATUS_CLOSED, 'label' => 'Đã đóng'],
        ];
    }

    /**
     * Get program options for select components.
     *
     * @param Collection $programs
     *
     * @return array
     */
    public function getProgramSelectOptions(Collection $programs): array
    {
        return $programs
            ->map(static fn (object $program): array => [
                'value' => (string)$program->id,
                'label' => $program->ten,
                'title' => $program->ten,
            ])
            ->all();
    }

    /**
     * Get form style options for select dropdown.
     *
     * @return array
     */
    public function getFormStyleSelectOptions(): array
    {
        return [
            [
                'value' => CenterSurveyConstants::STYLE_GOOGLE_FORM,
                'label' => CenterSurveyConstants::STYLE_LABELS[CenterSurveyConstants::STYLE_GOOGLE_FORM],
            ],
            [
                'value' => CenterSurveyConstants::STYLE_PHIEU_DIEN,
                'label' => CenterSurveyConstants::STYLE_LABELS[CenterSurveyConstants::STYLE_PHIEU_DIEN],
            ],
        ];
    }

    /**
     * Get survey details by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getSurveyWithDetails(int $id): ?object
    {
        $survey = $this->repository->findSurveyById($id);

        if ($survey) {
            $this->formatSurveyPresentationData($survey);
        }

        return $survey;
    }

    /**
     * Get full list of surveys without pagination.
     *
     * @return Collection
     */
    public function getSurveyList(): Collection
    {
        return $this->repository->getSurveyList();
    }

    /**
     * Validate and get paginated survey list with filters.
     *
     * @param Request $request
     *
     * @return array{surveys: LengthAwarePaginator, filters: array, perPage: int}
     */
    public function getPaginatedSurveyListFromRequest(Request $request): array
    {
        $validated = $this->validator->validateListRequest($request);

        $filters = [
            'keyword' => $validated['keyword'] ?? null,
            'status' => $validated['status'] ?? null,
            'program_id' => $validated['program_id'] ?? null,
        ];

        $perPage = isset($validated['per_page']) ? (int)$validated['per_page'] : CenterSurveyConstants::DEFAULT_PER_PAGE;
        if (!in_array($perPage, CenterSurveyConstants::ALLOWED_PER_PAGES, true)) {
            $perPage = CenterSurveyConstants::DEFAULT_PER_PAGE;
        }

        $surveys = $this->repository->getPaginatedSurveyList($filters, $perPage);

        foreach ($surveys->getCollection() as $survey) {
            $this->formatSurveyPresentationData($survey);
        }

        return [
            'surveys' => $surveys,
            'filters' => $filters,
            'perPage' => $perPage,
        ];
    }

    /**
     * Get overall survey summary statistics.
     *
     * @return array
     */
    public function getSurveySummaryStats(): array
    {
        return $this->repository->getSummaryStats();
    }

    /**
     * Get list of training programs.
     *
     * @return Collection
     */
    public function getProgramList(): Collection
    {
        return $this->repository->getProgramList();
    }

    /**
     * Get questions for a specific survey.
     *
     * @param int $surveyId
     *
     * @return Collection
     */
    public function getSurveyQuestions(int $surveyId): Collection
    {
        $questions = $this->repository->getSurveyQuestions($surveyId);

        foreach ($questions as $q) {
            $q->options_parsed = $q->options ? json_decode($q->options, true) : [];
            $q->frontend_type = $this->mapLoaiToFrontendType($q->loai);
            $q->type_label = $this->mapLoaiToTypeLabel($q->loai);
        }

        return $questions;
    }

    /**
     * Build question data for the survey editor.
     *
     * @param Collection $questions
     *
     * @return array
     */
    public function getSurveyQuestionEditorData(Collection $questions): array
    {
        return $questions
            ->map(static fn (object $question): array => [
                'id' => $question->id,
                'title' => $question->noi_dung,
                'type' => $question->frontend_type,
                'required' => (bool)$question->required,
                'options' => $question->options_parsed ?? [],
            ])
            ->values()
            ->all();
    }

    /**
     * Get survey response statistics for display.
     *
     * @param int $surveyId
     * @param Collection|null $questions
     *
     * @return array
     */
    public function getSurveyResponseStats(int $surveyId, ?Collection $questions = null): array
    {
        try {
            $raw = $this->repository->getRawResponses($surveyId);
            $total = $raw['total'];
            $allResponses = $raw['responses'];

            $stats = ['total_responses' => $total, 'by_question' => []];

            foreach (($questions ?? collect()) as $question) {
                $stats['by_question'][$question->id] = $this->buildAnswerSkeleton($question);
            }

            foreach ($allResponses as $row) {
                if (!isset($stats['by_question'][$row->question_id])) {
                    $stats['by_question'][$row->question_id] = [];
                }

                $val = $row->answer;

                if ($row->rating !== null) {
                    $val = (string)$row->rating . ' sao';
                }

                if ($val === null || $val === '') {
                    continue;
                }

                $found = false;

                foreach ($stats['by_question'][$row->question_id] as &$item) {
                    if ($item['answer'] === $val) {
                        $item['count']++;
                        $found = true;
                        break;
                    }
                }

                if (!$found) {
                    $stats['by_question'][$row->question_id][] = [
                        'answer' => $val,
                        'count' => 1,
                    ];
                }
            }

            foreach ($stats['by_question'] as &$answers) {
                foreach ($answers as &$answer) {
                    $answer['percentage'] = $total > 0
                        ? (int)round($answer['count'] / $total * 100)
                        : 0;
                }

                unset($answer);
            }

            unset($answers);

            return $stats;
        } catch (Exception $e) {
            return ['total_responses' => 0, 'by_question' => []];
        }
    }

    /**
     * Create a new survey from request data.
     *
     * @param Request $request
     *
     * @return int
     */
    public function createSurveyFromRequest(Request $request): int
    {
        $validated = $this->validator->validateSaveRequest($request);

        $surveyId = $this->repository->createSurvey([
            'ten' => $validated['ten'],
            'mo_ta' => $validated['mo_ta'],
            'program_id' => $validated['program_id'],
            'form_style' => $validated['form_style'] ?? CenterSurveyConstants::DEFAULT_STYLE,
            'ngay_bat_dau' => $validated['ngay_bat_dau'],
            'ngay_ket_thuc' => $validated['ngay_ket_thuc'],
            'trang_thai' => $validated['trang_thai'] ?? CenterSurveyConstants::STATUS_DRAFT,
            'created_by' => session('emailtrungtam'),
        ]);

        $questions = json_decode($validated['questions_json'] ?? '[]', true);
        $this->saveSurveyQuestions($surveyId, is_array($questions) ? $questions : []);

        return $surveyId;
    }

    /**
     * Save questions array for a survey.
     *
     * @param int $surveyId
     * @param array $questions
     *
     * @return void
     */
    public function saveSurveyQuestions(int $surveyId, array $questions): void
    {
        if (empty($questions)) {
            return;
        }

        $insertData = [];

        foreach ($questions as $idx => $q) {
            $dbType = $this->mapQuestionType($q['type'] ?? 'short_text');
            $insertData[] = [
                'survey_id' => $surveyId,
                'noi_dung' => $q['title'] ?? '',
                'loai' => $dbType,
                'options' => !empty($q['options']) ? json_encode($q['options'], JSON_UNESCAPED_UNICODE) : null,
                'thu_tu' => $q['thu_tu'] ?? $idx,
                'required' => !empty($q['required']) ? 1 : 0,
            ];
        }

        $this->repository->saveSurveyQuestions($insertData);
    }

    /**
     * Update an existing survey from request data.
     *
     * @param int $id
     * @param Request $request
     *
     * @return void
     */
    public function updateSurveyFromRequest(int $id, Request $request): void
    {
        $validated = $this->validator->validateSaveRequest($request);

        $this->repository->updateSurvey($id, [
            'ten' => $validated['ten'],
            'mo_ta' => $validated['mo_ta'],
            'program_id' => $validated['program_id'],
            'form_style' => $validated['form_style'] ?? CenterSurveyConstants::DEFAULT_STYLE,
            'ngay_bat_dau' => $validated['ngay_bat_dau'],
            'ngay_ket_thuc' => $validated['ngay_ket_thuc'],
            'trang_thai' => $validated['trang_thai'] ?? CenterSurveyConstants::STATUS_DRAFT,
        ]);

        $questions = json_decode($validated['questions_json'] ?? '[]', true);
        $this->replaceSurveyQuestions($id, is_array($questions) ? $questions : []);
    }

    /**
     * Replace all questions of a survey.
     *
     * @param int $surveyId
     * @param array $questions
     *
     * @return void
     */
    public function replaceSurveyQuestions(int $surveyId, array $questions): void
    {
        $insertData = [];
        if (!empty($questions)) {
            foreach ($questions as $idx => $q) {
                $dbType = $this->mapQuestionType($q['type'] ?? 'short_text');
                $insertData[] = [
                    'survey_id' => $surveyId,
                    'noi_dung' => $q['title'] ?? '',
                    'loai' => $dbType,
                    'options' => !empty($q['options']) ? json_encode($q['options'], JSON_UNESCAPED_UNICODE) : null,
                    'thu_tu' => $q['thu_tu'] ?? $idx,
                    'required' => !empty($q['required']) ? 1 : 0,
                ];
            }
        }

        $this->repository->replaceSurveyQuestions($surveyId, $insertData);
    }

    /**
     * Delete a survey and its questions.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteSurvey(int $id): void
    {
        $this->repository->deleteSurvey($id);
    }

    /**
     * @param object $question
     *
     * @return array
     */
    private function buildAnswerSkeleton(object $question): array
    {
        if (in_array($question->frontend_type, ['rating', 'linear_scale'], true)) {
            return array_map(
                static fn (int $val): array => ['answer' => (string)$val, 'count' => 0],
                range(1, 5)
            );
        }

        if (in_array($question->frontend_type, ['single_choice', 'multiple_choice'], true)) {
            return array_map(
                static fn (string $option): array => ['answer' => $option, 'count' => 0],
                $question->options_parsed ?? []
            );
        }

        return [];
    }

    /**
     * Map database question type to frontend question type.
     *
     * @param string $loai
     *
     * @return string
     */
    private function mapLoaiToFrontendType(string $loai): string
    {
        return match ($loai) {
            'single_choice' => 'single_choice',
            'multi_choice' => 'multiple_choice',
            'rating' => 'linear_scale',
            default => 'short_text',
        };
    }

    /**
     * Map database question type to human readable label.
     *
     * @param string $loai
     *
     * @return string
     */
    private function mapLoaiToTypeLabel(string $loai): string
    {
        return match ($loai) {
            'text' => 'Trả lời ngắn',
            'single_choice' => 'Trắc nghiệm 1 lựa chọn',
            'multi_choice' => 'Hộp kiểm nhiều lựa chọn',
            'rating' => 'Thang đo tuyến tính (1-5)',
            default => $loai,
        };
    }

    /**
     * Map frontend question type to database question type.
     *
     * @param string $type
     *
     * @return string
     */
    private function mapQuestionType(string $type): string
    {
        return match ($type) {
            'long_text', 'short_text' => 'text',
            'single_choice', 'dropdown' => 'single_choice',
            'multiple_choice' => 'multi_choice',
            'rating', 'linear_scale' => 'rating',
            default => 'text',
        };
    }

    /**
     * Format survey presentation attributes.
     *
     * @param object $survey
     *
     * @return void
     */
    private function formatSurveyPresentationData(object $survey): void
    {
        $survey->form_style = $survey->form_style ?? CenterSurveyConstants::DEFAULT_STYLE;
        $survey->form_style_label = CenterSurveyConstants::STYLE_LABELS[$survey->form_style]
            ?? CenterSurveyConstants::STYLE_LABELS[CenterSurveyConstants::DEFAULT_STYLE];

        $survey->trang_thai_label = match ($survey->trang_thai) {
            CenterSurveyConstants::STATUS_ACTIVE => 'Đang mở',
            CenterSurveyConstants::STATUS_CLOSED => 'Đã đóng',
            default => 'Nháp',
        };

        $survey->trang_thai_color = match ($survey->trang_thai) {
            CenterSurveyConstants::STATUS_ACTIVE => '#10b981',
            CenterSurveyConstants::STATUS_CLOSED => '#ef4444',
            default => '#94a3b8',
        };

        $survey->trang_thai_badge_class = match ($survey->trang_thai) {
            CenterSurveyConstants::STATUS_ACTIVE => 'survey-badge survey-badge--active',
            CenterSurveyConstants::STATUS_CLOSED => 'survey-badge survey-badge--closed',
            default => 'survey-badge survey-badge--draft',
        };

        $survey->ngay_bat_dau_formatted = $survey->ngay_bat_dau
            ? Carbon::parse($survey->ngay_bat_dau)->format('d/m/Y')
            : '—';

        $survey->ngay_bat_dau_input = $survey->ngay_bat_dau
            ? Carbon::parse($survey->ngay_bat_dau)->format('Y-m-d')
            : '';

        $survey->ngay_ket_thuc_formatted = $survey->ngay_ket_thuc
            ? Carbon::parse($survey->ngay_ket_thuc)->format('d/m/Y')
            : '—';

        $survey->ngay_ket_thuc_input = $survey->ngay_ket_thuc
            ? Carbon::parse($survey->ngay_ket_thuc)->format('Y-m-d')
            : '';

        $survey->created_at_formatted = $survey->created_at
            ? Carbon::parse($survey->created_at)->format('d/m/Y H:i')
            : '—';

        $survey->updated_at_formatted = $survey->updated_at
            ? Carbon::parse($survey->updated_at)->format('d/m/Y H:i')
            : '—';

        $survey->survey_period_short = $survey->ngay_bat_dau && $survey->ngay_ket_thuc
            ? Carbon::parse($survey->ngay_bat_dau)->format('d/m') . ' - ' . Carbon::parse($survey->ngay_ket_thuc)->format('d/m')
            : null;

        $survey->description_preview = Str::limit((string)$survey->mo_ta, 120);
    }
}
