<?php

namespace App\Repository\Center;

use App\Constants\CenterSurveyConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterSurveyRepository
{
    /**
     * Get paginated survey list with filters.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedSurveyList(array $filters = [], int $perPage = CenterSurveyConstants::DEFAULT_PER_PAGE): LengthAwarePaginator
    {
        $query = DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 's.program_id', '=', 'p.id')
            ->select([
                's.id',
                's.ten',
                's.mo_ta',
                's.program_id',
                's.trang_thai',
                's.form_style',
                's.ngay_bat_dau',
                's.ngay_ket_thuc',
                's.created_at',
                's.updated_at',
                'p.ten AS ten_ct',
                DB::raw('(SELECT COUNT(*) FROM table_center_survey_question WHERE survey_id = s.id) AS so_cau'),
                DB::raw('(SELECT COUNT(DISTINCT masv) FROM table_center_survey_response WHERE survey_id = s.id) AS so_phanhoi'),
            ]);

        if (!empty($filters['keyword'])) {
            $keyword = trim((string)$filters['keyword']);
            $query->where(function ($q) use ($keyword) {
                $q->where('s.ten', 'like', '%' . $keyword . '%')
                    ->orWhere('s.mo_ta', 'like', '%' . $keyword . '%');
            });
        }

        if (!empty($filters['status'])) {
            $query->where('s.trang_thai', $filters['status']);
        }

        if (!empty($filters['program_id'])) {
            $query->where('s.program_id', $filters['program_id']);
        }

        return $query->orderBy('s.created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Get all surveys without pagination.
     *
     * @return Collection
     */
    public function getSurveyList(): Collection
    {
        return DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 's.program_id', '=', 'p.id')
            ->select([
                's.id',
                's.ten',
                's.mo_ta',
                's.program_id',
                's.trang_thai',
                's.form_style',
                's.ngay_bat_dau',
                's.ngay_ket_thuc',
                's.created_at',
                's.updated_at',
                'p.ten AS ten_ct',
                DB::raw('(SELECT COUNT(*) FROM table_center_survey_question WHERE survey_id = s.id) AS so_cau'),
                DB::raw('(SELECT COUNT(DISTINCT masv) FROM table_center_survey_response WHERE survey_id = s.id) AS so_phanhoi'),
            ])
            ->orderBy('s.created_at', 'desc')
            ->get();
    }

    /**
     * Get survey by ID with detailed counters.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findSurveyById(int $id): ?object
    {
        return DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 's.program_id', '=', 'p.id')
            ->select([
                's.id',
                's.ten',
                's.mo_ta',
                's.program_id',
                's.trang_thai',
                's.form_style',
                's.ngay_bat_dau',
                's.ngay_ket_thuc',
                's.created_by',
                's.created_at',
                's.updated_at',
                'p.ten AS ten_ct',
                DB::raw('(SELECT COUNT(*) FROM table_center_survey_question WHERE survey_id = s.id) AS so_cau'),
                DB::raw('(SELECT COUNT(DISTINCT masv) FROM table_center_survey_response WHERE survey_id = s.id) AS so_phanhoi'),
            ])
            ->where('s.id', $id)
            ->first();
    }

    /**
     * Get overall survey summary statistics.
     *
     * @return array{total: int, active: int, responses: int}
     */
    public function getSummaryStats(): array
    {
        $totalSurveys = DB::table('table_center_survey')->count();
        $activeSurveys = DB::table('table_center_survey')->where('trang_thai', CenterSurveyConstants::STATUS_ACTIVE)->count();
        $totalResponses = DB::table('table_center_survey_response')->distinct()->count('masv');

        return [
            'total' => $totalSurveys,
            'active' => $activeSurveys,
            'responses' => $totalResponses,
        ];
    }

    /**
     * Get list of training programs.
     *
     * @return Collection
     */
    public function getProgramList(): Collection
    {
        return DB::table('table_center_program')
            ->select(['id', 'ten'])
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get questions for a survey.
     *
     * @param int $surveyId
     *
     * @return Collection
     */
    public function getSurveyQuestions(int $surveyId): Collection
    {
        return DB::table('table_center_survey_question')
            ->select(['id', 'survey_id', 'noi_dung', 'loai', 'options', 'thu_tu', 'required'])
            ->where('survey_id', $surveyId)
            ->orderBy('thu_tu')
            ->get();
    }

    /**
     * Get raw responses for a survey.
     *
     * @param int $surveyId
     *
     * @return array{total: int, responses: Collection}
     */
    public function getRawResponses(int $surveyId): array
    {
        $total = DB::table('table_center_survey_response')
            ->where('survey_id', $surveyId)
            ->distinct()
            ->count('masv');

        $responses = DB::table('table_center_survey_response')
            ->select(['question_id', 'answer', 'rating'])
            ->where('survey_id', $surveyId)
            ->get();

        return [
            'total' => $total,
            'responses' => $responses,
        ];
    }

    /**
     * Create a new survey record.
     *
     * @param array $data
     *
     * @return int
     */
    public function createSurvey(array $data): int
    {
        return DB::table('table_center_survey')->insertGetId(array_merge($data, [
            'created_at' => now(),
            'updated_at' => now(),
        ]));
    }

    /**
     * Update an existing survey.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function updateSurvey(int $id, array $data): bool
    {
        $data['updated_at'] = now();

        return DB::table('table_center_survey')
            ->where('id', $id)
            ->update($data) > 0;
    }

    /**
     * Save questions for a survey.
     *
     * @param array $rows
     *
     * @return void
     */
    public function saveSurveyQuestions(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        DB::table('table_center_survey_question')->insert($rows);
    }

    /**
     * Replace all questions of a survey in a transaction.
     *
     * @param int $surveyId
     * @param array $rows
     *
     * @return void
     */
    public function replaceSurveyQuestions(int $surveyId, array $rows): void
    {
        DB::transaction(static function () use ($surveyId, $rows) {
            DB::table('table_center_survey_question')->where('survey_id', $surveyId)->delete();

            if (!empty($rows)) {
                DB::table('table_center_survey_question')->insert($rows);
            }
        });
    }

    /**
     * Delete a survey and its questions in a transaction.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteSurvey(int $id): bool
    {
        return DB::transaction(static function () use ($id) {
            DB::table('table_center_survey_question')->where('survey_id', $id)->delete();

            return DB::table('table_center_survey')->where('id', $id)->delete() > 0;
        });
    }
}
