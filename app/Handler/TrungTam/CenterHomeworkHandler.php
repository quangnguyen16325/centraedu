<?php

namespace App\Handler\TrungTam;

use Illuminate\Support\Facades\DB;

/**
 * Bài tập về nhà — assignment + grading.
 */
class CenterHomeworkHandler
{
    public function getList(?int $lhpId = null): array
    {
        $query = DB::table('table_center_baitap AS bt')
            ->join('table_center_lophocphan AS clhp', 'bt.center_lhp_id', '=', 'clhp.id')
            ->select('bt.*', 'clhp.ten_lop', 'clhp.ma_lop');

        if ($lhpId) $query->where('bt.center_lhp_id', $lhpId);

        return $query->orderBy('bt.han_nop', 'desc')->get()->toArray();
    }

    public function getById(int $id): ?object
    {
        return DB::table('table_center_baitap AS bt')
            ->leftJoin('table_center_lophocphan AS clhp', 'bt.center_lhp_id', '=', 'clhp.id')
            ->where('bt.id', $id)
            ->select('bt.*', 'clhp.ten_lop', 'clhp.ma_lop')
            ->first();
    }

    public function create(array $data): int
    {
        return DB::table('table_center_baitap')->insertGetId([
            'center_lhp_id' => $data['center_lhp_id'],
            'hocphan_noidung_id' => $data['hocphan_noidung_id'] ?? null,
            'tieu_de' => $data['tieu_de'],
            'noi_dung' => $data['noi_dung'] ?? null,
            'han_nop' => $data['han_nop'] ?? null,
            'created_by' => $data['created_by'] ?? null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $allowed = ['tieu_de', 'noi_dung', 'han_nop'];
        $u = array_intersect_key($data, array_flip($allowed));
        $u['updated_at'] = now();
        return DB::table('table_center_baitap')->where('id', $id)->update($u) >= 0;
    }

    public function delete(int $id): bool
    {
        DB::table('table_center_baitap_nop')->where('baitap_id', $id)->delete();
        return DB::table('table_center_baitap')->where('id', $id)->delete() > 0;
    }

    // ─── Submissions ───
    public function getSubmissions(int $baitapId): array
    {
        return DB::table('table_center_baitap_nop AS n')
            ->join('table_sinhvien AS sv', 'n.masv', '=', 'sv.masv')
            ->where('n.baitap_id', $baitapId)
            ->select('n.*', 'sv.hodem', 'sv.ten')
            ->orderBy('n.ngay_nop', 'desc')
            ->get()->toArray();
    }

    public function getStudentSubmission(int $baitapId, string $masv): ?object
    {
        return DB::table('table_center_baitap_nop')
            ->where('baitap_id', $baitapId)
            ->where('masv', $masv)
            ->first();
    }

    public function submit(int $baitapId, string $masv, ?string $noiDung, ?string $filePath): int
    {
        // Upsert: update if already submitted, else insert
        $existing = $this->getStudentSubmission($baitapId, $masv);
        $data = [
            'noi_dung_bai_lam' => $noiDung,
            'file_dinh_kem' => $filePath,
            'ngay_nop' => now(),
            'updated_at' => now(),
        ];
        if ($existing) {
            DB::table('table_center_baitap_nop')->where('id', $existing->id)->update($data);
            return $existing->id;
        }
        $data['baitap_id'] = $baitapId;
        $data['masv'] = $masv;
        $data['created_at'] = now();
        return DB::table('table_center_baitap_nop')->insertGetId($data);
    }

    public function grade(int $submissionId, float $diem, ?string $nhanXet = null): bool
    {
        return DB::table('table_center_baitap_nop')->where('id', $submissionId)->update([
            'diem' => $diem,
            'nhan_xet' => $nhanXet,
            'ngay_cham' => now(),
        ]) >= 0;
    }

    /**
     * Get summary stats for a homework assignment.
     */
    public function getSummary(int $baitapId): array
    {
        $hw = $this->getById($baitapId);
        $subs = $this->getSubmissions($baitapId);

        $enrolled = $hw ? DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $hw->center_lhp_id)
            ->where('trang_thai', 0)->count() : 0;

        $graded = 0; $totalScore = 0;
        foreach ($subs as $s) {
            if ($s->diem !== null) { $graded++; $totalScore += $s->diem; }
        }

        return [
            'homework' => $hw,
            'enrolled' => $enrolled,
            'submitted' => count($subs),
            'not_submitted' => $enrolled - count($subs),
            'graded' => $graded,
            'avg_score' => $graded > 0 ? round($totalScore / $graded, 1) : null,
            'submissions' => $subs,
        ];
    }
}
