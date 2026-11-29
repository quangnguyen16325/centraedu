<?php

namespace App\Repository\Center;

use App\Constants\CenterClassLifecycleConstants;
use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class HocVienKhaoSatRepository
{
    /**
     * @param string $masv
     *
     * @return Collection
     */
    public function getActiveEnrolledClasses(string $masv): Collection
    {
        return DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_center_lophocphan AS l', 'sl.center_lhp_id', '=', 'l.id')
            ->where('sl.masv', $masv)
            ->where('sl.trang_thai', 0)
            ->whereNull('l.deleted_at')
            ->where(function (Builder $query): void {
                $query->whereNull('l.participant_visibility')
                    ->orWhere(
                        'l.participant_visibility',
                        CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC
                    );
            })
            ->select('l.id', 'l.program_id', 'l.khoa_hoc_id', 'l.programs_json')
            ->get();
    }

    /**
     * @param array $programIds
     * @param string $masv
     * @param Carbon $now
     *
     * @return Collection
     */
    public function getOpenSurveysForPrograms(array $programIds, string $masv, Carbon $now): Collection
    {
        return DB::table('table_center_survey AS s')
            ->leftJoin('table_center_program AS p', 's.program_id', '=', 'p.id')
            ->where('s.trang_thai', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('s.ngay_bat_dau')->orWhere('s.ngay_bat_dau', '<=', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('s.ngay_ket_thuc')->orWhere('s.ngay_ket_thuc', '>=', $now);
            })
            ->where(function ($q) use ($programIds) {
                $q->whereNull('s.program_id');

                if (!empty($programIds)) {
                    $q->orWhereIn('s.program_id', $programIds);
                }
            })
            ->select(
                's.id',
                's.ten',
                's.mo_ta',
                's.program_id',
                's.ngay_bat_dau',
                's.ngay_ket_thuc',
                'p.ten AS ten_ct',
                DB::raw('(SELECT COUNT(*) FROM table_center_survey_question WHERE survey_id = s.id) AS so_cau')
            )
            ->selectSub(function ($q) use ($masv) {
                $q->selectRaw('COUNT(*)')
                    ->from('table_center_survey_response')
                    ->whereColumn('survey_id', 's.id')
                    ->where('masv', $masv);
            }, 'da_tra_loi')
            ->orderBy('s.ngay_ket_thuc')
            ->get();
    }

    /**
     * @param int $surveyId
     * @param string $masv
     *
     * @return bool
     */
    public function hasResponded(int $surveyId, string $masv): bool
    {
        return DB::table('table_center_survey_response')
            ->where('survey_id', $surveyId)
            ->where('masv', $masv)
            ->exists();
    }

    /**
     * @param array $rows
     *
     * @return void
     */
    public function insertResponses(array $rows): void
    {
        if (empty($rows)) {
            return;
        }

        DB::table('table_center_survey_response')->insert($rows);
    }
}
