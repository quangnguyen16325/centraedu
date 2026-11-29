<?php

namespace App\Handler\TrungTam;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterCourseHandler
{

    /**
     * @param int|null $programId
     * @param string|null $status
     * @param string|null $search
     *
     * @return Collection
     */
    public function getList(?int $programId = null, ?string $status = null, ?string $search = null): Collection
    {
        $query = DB::table('table_center_khoa_hoc AS k')
            ->select('k.*',
                DB::raw("(SELECT COUNT(*) FROM table_center_lophocphan WHERE khoa_hoc_id = k.id AND deleted_at IS NULL) AS so_lop"));

        if ($programId) $query->where('k.program_id', 'LIKE', "%\"{$programId}\"%");
        if ($status) $query->where('k.trang_thai', $status);
        if ($search) $query->where('k.ten', 'LIKE', "%{$search}%");

        $courses = $query->orderByDesc('k.id')->get();
        $allPrograms = DB::table('table_center_program')->whereNull('deleted_at')->pluck('ten', 'id');

        foreach ($courses as $c) {
            $raw = $c->program_id;
            $decoded = [];

            if (!empty($raw)) {
                $parsed = json_decode($raw, true);
                $decoded = is_array($parsed) ? $parsed : [$raw];
            }

            $ids = [];

            foreach ($decoded as $item) {
                if (is_array($item) && isset($item['id'])) {
                    $ids[] = $item['id'];
                } elseif (!is_array($item)) {
                    $ids[] = $item;
                }
            }

            $c->program_ids = $ids;
            $c->ten_ct = collect($ids)->map(fn($id) => $allPrograms->get($id))->filter()->implode(', ');
            $c->so_ct = count($ids);
        }

        return $courses;
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        $course = DB::table('table_center_khoa_hoc AS k')
            ->select('k.*')
            ->where('k.id', $id)
            ->first();

        if ($course) {
            $raw = $course->program_id;
            $decoded = [];
            if (!empty($raw)) {
                $parsed = json_decode($raw, true);
                $decoded = is_array($parsed) ? $parsed : [$raw];
            }

            $programIds = [];
            foreach ($decoded as $item) {
                if (is_array($item) && isset($item['id'])) {
                    $programIds[] = $item['id'];
                } elseif (!is_array($item)) {
                    $programIds[] = $item;
                }
            }
            $course->program_ids = $programIds;
            $programs = DB::table('table_center_program')
                ->whereIn('id', $programIds)
                ->pluck('ten', 'id');
            $course->program_name = $programs->implode(', ');
            $course->programs = $programs;
            $course->lesson_count = DB::table('table_center_baigiang')
                ->where(function ($q) use ($id, $programIds) {
                    $q->where('center_lhp_id', $id);
                    if (!empty($programIds)) {
                        $q->orWhereIn('program_id', $programIds);
                    }
                })
                ->count();

            $course->sv_count = DB::table('table_center_sv_lophocphan')
                ->where('center_lhp_id', $id)
                ->count();
        }

        return $course;
    }

    /**
     * Get lessons associated with a course or its program.
     *
     * @param int $courseId
     * @param mixed $programId
     *
     * @return Collection
     */
    public function getCourseLessons(int $courseId, mixed $programId = null): Collection
    {
        return DB::table('table_center_baigiang')
            ->where('center_lhp_id', $courseId)
            ->orWhere(function ($q) use ($programId): void {
                if ($programId) {
                    $q->where('program_id', $programId);
                }
            })
            ->orderBy('id')
            ->get();
    }

    /**
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        $programIds = $data['program_id'] ?? [];

        if (!is_array($programIds)) $programIds = [$programIds];

        $programIds = array_filter($programIds);
        $programsStruct = [];

        foreach ($programIds as $pid) {
             $programsStruct[] = [
                 'id' => (string)$pid,
                 'start_date' => $data['program_start'][$pid] ?? null,
                 'end_date' => $data['program_end'][$pid] ?? null
             ];
        }

        $programJson = !empty($programsStruct) ? json_encode($programsStruct) : null;

        return DB::table('table_center_khoa_hoc')->insertGetId([
            'ma_khoa_hoc' => $data['ma_khoa_hoc'] ?? null,
            'ten' => $data['ten'],
            'mo_ta' => $data['mo_ta'] ?? null,
            'program_id' => $programJson,
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?? null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?? null,
            'trang_thai' => $data['trang_thai'] ?? 'draft',
            'so_luong_toi_da' => $data['so_luong_toi_da'] ?? null,
            'hoc_phi' => $data['hoc_phi'] ?? null,
            'preview_limit' => $data['preview_limit'] ?? 0,
            'created_by' => $data['created_by'] ?? null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $programIds = $data['program_id'] ?? [];

        if (!is_array($programIds)) $programIds = [$programIds];

        $programIds = array_filter($programIds);
        $programsStruct = [];

        foreach ($programIds as $pid) {
             $programsStruct[] = [
                 'id' => (string)$pid,
                 'start_date' => $data['program_start'][$pid] ?? null,
                 'end_date' => $data['program_end'][$pid] ?? null
             ];
        }

        $programJson = !empty($programsStruct) ? json_encode($programsStruct) : null;

        $update = array_filter([
            'ma_khoa_hoc' => $data['ma_khoa_hoc'] ?? null,
            'ten' => $data['ten'] ?? null,
            'mo_ta' => $data['mo_ta'] ?? null,
            'program_id' => $programJson,
            'ngay_bat_dau' => $data['ngay_bat_dau'] ?? null,
            'ngay_ket_thuc' => $data['ngay_ket_thuc'] ?? null,
            'trang_thai' => $data['trang_thai'] ?? null,
            'hoc_phi' => $data['hoc_phi'] ?? null,
            'preview_limit' => $data['preview_limit'] ?? null,
        ], fn($v) => $v !== null);

        $update['updated_at'] = now();

        return DB::table('table_center_khoa_hoc')->where('id', $id)->update($update) > 0;
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        return DB::table('table_center_khoa_hoc')->where('id', $id)->delete() > 0;
    }

    /**
     * @return Collection
     */
    public function getPrograms(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->select('id', 'ten')
            ->get();
    }
}
