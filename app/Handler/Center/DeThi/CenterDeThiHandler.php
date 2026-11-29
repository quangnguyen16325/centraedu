<?php

namespace App\Handler\Center\DeThi;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CenterDeThiHandler
{
    /**
     * @return Collection
     */
    public function getList():Collection
    {
        return DB::table('table_center_de_thi AS d')
            ->leftJoin('table_center_monhoc AS m', 'd.monhoc_id', '=', 'm.id')
            ->leftJoin('table_center_category AS c', 'd.category_id', '=', 'c.id')
            ->select('d.*', 'm.ten_monhoc', 'c.ten AS ten_danhmuc')
            ->orderBy('d.created_at', 'desc')
            ->get();
    }

    /**
     * @return Collection
     */
    public function getSubjects(): Collection
    {

        return DB::table('table_center_monhoc')->orderBy('ten_monhoc')->get();
    }

    /**
     * @return Collection
     */
    public function getCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['de_thi', 'general'])
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get();
    }

    /**
     * @return Collection
     */
    public function getQuestions(): Collection
    {
        return DB::table('table_center_question_bank')->orderBy('id', 'desc')->get();
    }

    /**
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        $noiDungJson = json_encode([
            'question_ids' => $data['question_ids'] ?? [],
            'group_ids' => $data['group_ids'] ?? []
        ]);

        return DB::table('table_center_de_thi')->insertGetId([
            'ten' => $data['ten'],
            'mo_ta' => $data['mo_ta'] ?? null,
            'monhoc_id' => !empty($data['monhoc_id']) ? $data['monhoc_id'] : null,
            'loai' => $data['loai'] ?? 'trac_nghiem',
            'thoi_gian_phut' => $data['thoi_gian_phut'] ?? 60,
            'so_cau' => $data['so_cau'] ?? 0,
            'diem_toi_da' => $data['diem_toi_da'] ?? 10,
            'ti_le_dat' => $data['ti_le_dat'] ?? 55,
            'category_id' => !empty($data['category_id']) ? $data['category_id'] : null,
            'loai_bai_thi' => $data['loai_bai_thi'] ?? 'kiem_tra',
            'trang_thai_lam' => $data['trang_thai_lam'] ?? 'lam_truoc',
            'visibility' => $data['visibility'] ?? 'private',
            'shuffle' => !empty($data['shuffle']) ? 1 : 0,
            'so_lan_thi_toi_da' => $data['so_lan_thi_toi_da'] ?? 1,
            'diem_sai' => $data['diem_sai'] ?? 0,
            'diem_dung' => $data['diem_dung'] ?? 1,
            'phan_bo_de' => $data['phan_bo_de'] ?? 0,
            'phan_bo_tb' => $data['phan_bo_tb'] ?? 0,
            'phan_bo_kho' => $data['phan_bo_kho'] ?? 0,
            'nguon_cau_hoi' => $data['nguon_cau_hoi'] ?? 'manual',
            'noi_dung_json' => $noiDungJson,
            'created_by' => session('emailtrungtam'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        return DB::table('table_center_de_thi')->where('id', $id)->delete() > 0;
    }

    /**
     * Find one exam record by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        return DB::table('table_center_de_thi')->where('id', $id)->first();
    }

    /**
     * Get question groups with item counts for exam creation modal.
     *
     * @return Collection
     */
    public function getQuestionGroups(): Collection
    {
        return DB::table('table_center_question_group AS g')
            ->select('g.*', DB::raw('(SELECT COUNT(*) FROM table_center_question_group_item WHERE group_id = g.id) AS so_cau'))
            ->orderBy('g.created_at', 'desc')
            ->get();
    }
}
