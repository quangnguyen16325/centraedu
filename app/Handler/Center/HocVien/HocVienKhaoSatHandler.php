<?php

namespace App\Handler\Center\HocVien;

use App\Handler\Center\KhaoSat\KhaoSatHandler;
use App\Repository\Center\HocVienKhaoSatRepository;
use App\Services\Center\StudentCurriculumService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Throwable;

class HocVienKhaoSatHandler
{
    public function __construct(
        private readonly HocVienKhaoSatRepository $repository,
        private readonly StudentCurriculumService $studentCurriculumService,
        private readonly KhaoSatHandler $khaoSatHandler
    ) {
    }

    /**
     * @param string $masv
     *
     * @return array
     */
    public function getEnrolledProgramIds(string $masv): array
    {
        $lhps = $this->repository->getActiveEnrolledClasses($masv);

        $programIds = [];

        foreach ($lhps as $lhp) {
            $programIds = array_merge($programIds, $this->studentCurriculumService->getClassProgramIds($lhp));
        }

        return array_values(array_unique(array_filter(array_map('intval', $programIds))));
    }

    /**
     * @param string $masv
     *
     * @return Collection
     */
    public function getOpenSurveysForStudent(string $masv): Collection
    {
        $programIds = $this->getEnrolledProgramIds($masv);
        $surveys = $this->repository->getOpenSurveysForPrograms($programIds, $masv, Carbon::now());

        foreach ($surveys as $survey) {
            $survey->da_lam = (int)$survey->da_tra_loi > 0;
            $survey->ngay_ket_thuc_formatted = $survey->ngay_ket_thuc
                ? Carbon::parse($survey->ngay_ket_thuc)->format('d/m/Y')
                : null;
        }

        return $surveys;
    }

    /**
     * @param int $id
     * @param string $masv
     *
     * @return object|null
     */
    public function getSurveyForTaking(int $id, string $masv): ?object
    {
        return $this->getOpenSurveysForStudent($masv)->firstWhere('id', $id);
    }

    /**
     * @param int $surveyId
     *
     * @return Collection
     */
    public function getSurveyQuestions(int $surveyId): Collection
    {
        return $this->khaoSatHandler->getSurveyQuestions($surveyId);
    }

    /**
     * @param int $surveyId
     * @param string $masv
     *
     * @return bool
     */
    public function hasResponded(int $surveyId, string $masv): bool
    {
        return $this->repository->hasResponded($surveyId, $masv);
    }

    /**
     * @param int $surveyId
     * @param string $masv
     * @param array $answers
     *
     * @throws Throwable
     *
     * @return bool
     */
    public function submitSurveyResponse(int $surveyId, string $masv, array $answers): bool
    {
        return DB::transaction(function () use ($surveyId, $masv, $answers) {
            if ($this->hasResponded($surveyId, $masv)) {
                return false;
            }

            $questions = $this->getSurveyQuestions($surveyId);
            $rows = [];

            foreach ($questions as $question) {
                $raw = $answers[$question->id] ?? null;
                $rating = null;
                $answerText = null;

                if ($question->frontend_type === 'rating') {
                    $rating = $raw !== null && $raw !== '' ? (int)$raw : null;
                } elseif (is_array($raw)) {
                    $answerText = implode(', ', array_map('strval', $raw));
                } else {
                    $answerText = $raw !== null ? (string)$raw : null;
                }

                $rows[] = [
                    'survey_id' => $surveyId,
                    'question_id' => $question->id,
                    'masv' => $masv,
                    'answer' => $answerText,
                    'rating' => $rating,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            $this->repository->insertResponses($rows);

            return true;
        });
    }

    /**
     * @param string $masv
     *
     * @return int
     */
    public function getPendingSurveyCount(string $masv): int
    {
        return $this->getOpenSurveysForStudent($masv)->where('da_lam', false)->count();
    }
}
