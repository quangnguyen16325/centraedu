<?php

namespace App\Repository\Center;

use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminKqDauVaoRepository
{
    /**
     * Get entrance exam attempts query builder for the admin listing page.
     *
     * @param array $filters
     *
     * @return Builder
     */
    public function getEntranceExamAttempts(array $filters = []): Builder
    {
        $q = DB::table('table_center_exam_attempt AS ea')
            ->leftJoin('table_center_de_thi AS dt', 'ea.exam_id', '=', 'dt.id')
            ->leftJoin(
                'table_sinhvien AS sv',
                DB::raw('ea.masv COLLATE utf8mb4_unicode_ci'),
                '=',
                DB::raw('sv.masv COLLATE utf8mb4_unicode_ci')
            )
            ->where(function (Builder $query) {
                $this->applyEntranceExamFilter($query);
            });

        if (!empty($filters['q'])) {
            $kw = '%' . $filters['q'] . '%';
            $q->where(function ($sub) use ($kw) {
                $sub->where('ea.masv', 'LIKE', $kw)
                    ->orWhere(DB::raw("CONCAT(sv.hodem, ' ', sv.ten)"), 'LIKE', $kw);
            });
        }

        if (!empty($filters['exam_id'])) {
            $q->where('ea.exam_id', $filters['exam_id']);
        }

        if (isset($filters['result']) && $filters['result'] !== '') {
            if ($filters['result'] === 'pass') {
                $q->where('ea.score', '>=', 5);
            } elseif ($filters['result'] === 'fail') {
                $q->where('ea.score', '<', 5);
            }
        }

        return $q->select(
            'ea.masv',
            'ea.score',
            'ea.created_at',
            'dt.ten AS ten_de',
            'dt.diem_toi_da',
            'sv.hodem',
            'sv.ten AS ten_sv'
        )
        ->orderByDesc('ea.created_at');
    }

    /**
     * Get entrance exam list for dropdown.
     *
     * @return Collection
     */
    public function getEntranceExams(): Collection
    {
        return DB::table('table_center_de_thi AS dt')
            ->where(function (Builder $query) {
                $this->applyEntranceExamFilter($query);
            })
            ->orderBy('ten')
            ->get();
    }

    /**
     * Count entrance exam templates for the admin listing page.
     *
     * @return int
     */
    public function countEntranceExams(): int
    {
        return DB::table('table_center_de_thi AS dt')
            ->where(function (Builder $query) {
                $this->applyEntranceExamFilter($query);
            })
            ->count();
    }

    /**
     * Apply entrance exam filters on queries using the dt alias.
     *
     * @param Builder $query
     *
     * @return void
     */
    private function applyEntranceExamFilter(Builder $query): void
    {
        $query->where('dt.loai_bai_thi', 'dau_vao')
            ->orWhere('dt.ten', 'LIKE', '%đầu vào%')
            ->orWhere('dt.ten', 'LIKE', '%dau vao%');
    }
}
