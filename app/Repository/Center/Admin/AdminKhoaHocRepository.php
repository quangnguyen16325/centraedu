<?php

namespace App\Repository\Center\Admin;

use Carbon\Carbon;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdminKhoaHocRepository
{
    /**
     * Update course statuses based on start and end dates.
     *
     * @return void
     */
    public function updateStatuses(): void
    {
        $now = Carbon::today()->toDateString();

        DB::table('table_center_khoa_hoc')
            ->whereNotNull('ngay_bat_dau')
            ->whereNotNull('ngay_ket_thuc')
            ->where('ngay_bat_dau', '>', $now)
            ->where('trang_thai', '!=', 'sap_mo')
            ->update(['trang_thai' => 'sap_mo']);

        DB::table('table_center_khoa_hoc')
            ->whereNotNull('ngay_bat_dau')
            ->whereNotNull('ngay_ket_thuc')
            ->where('ngay_bat_dau', '<=', $now)
            ->where('ngay_ket_thuc', '>=', $now)
            ->where('trang_thai', '!=', 'dang_dien_ra')
            ->update(['trang_thai' => 'dang_dien_ra']);

        DB::table('table_center_khoa_hoc')
            ->whereNotNull('ngay_bat_dau')
            ->whereNotNull('ngay_ket_thuc')
            ->where('ngay_ket_thuc', '<', $now)
            ->where('trang_thai', '!=', 'da_ket_thuc')
            ->update(['trang_thai' => 'da_ket_thuc']);
    }

    /**
     * Get paginated courses with filters.
     *
     * @param array $filters
     *
     * @return LengthAwarePaginator
     */
    public function getCourses(array $filters): LengthAwarePaginator
    {
        $search = $filters['search'] ?? null;
        $programId = $filters['program_id'] ?? null;
        $categoryId = $filters['category_id'] ?? null;
        $status = $filters['trang_thai'] ?? null;

        $q = DB::table('table_center_khoa_hoc AS kh')
            ->leftJoin('table_center_category AS cat', 'kh.category_id', '=', 'cat.id')
            ->select(
                'kh.*',
                'cat.ten AS ten_cat',
                DB::raw('(SELECT COUNT(DISTINCT sl.masv) FROM table_center_sv_lophocphan sl JOIN table_center_lophocphan lhp ON lhp.id=sl.center_lhp_id WHERE lhp.khoa_hoc_id=kh.id AND sl.trang_thai=0) AS so_hv'),
                DB::raw('(SELECT COUNT(id) FROM table_center_lophocphan WHERE khoa_hoc_id=kh.id) AS so_lop')
            );

        if ($search) {
            $q->where(fn ($x) => $x->where('kh.ten', 'LIKE', "%{$search}%")->orWhere('kh.ma_khoa_hoc', 'LIKE', "%{$search}%"));
        }

        if ($programId) {
            $q->where(function ($query) use ($programId) {
                $query->where('kh.program_id', $programId)
                    ->orWhere('kh.program_id', 'LIKE', '%"' . $programId . '"%')
                    ->orWhere('kh.program_id', 'LIKE', '%"id":"' . $programId . '"%')
                    ->orWhere('kh.program_id', 'LIKE', '%"id": ' . $programId . '%');
            });
        }

        if ($categoryId) {
            $q->where('kh.category_id', $categoryId);
        }

        if ($status) {
            $q->where('kh.trang_thai', $status);
        }

        return $q->orderByDesc('kh.created_at')
            ->orderByDesc('kh.id')
            ->paginate(10);
    }

    /**
     * Get course totals and counts for active course statuses.
     *
     * @return array
     */
    public function getOverviewStats(): array
    {
        $statusCounts = DB::table('table_center_khoa_hoc')
            ->select('trang_thai')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('trang_thai')
            ->pluck('total', 'trang_thai');

        return [
            'courses' => $statusCounts->sum(),
            'upcoming' => (int)$statusCounts->get('sap_mo', 0),
            'ongoing' => (int)$statusCounts->get('dang_dien_ra', 0),
        ];
    }

    /**
     * Get all training programs.
     *
     * @return Collection
     */
    public function getPrograms(): Collection
    {
        return DB::table('table_center_program')->orderBy('ten')->get();
    }

    /**
     * Get course-specific and general categories.
     *
     * @return Collection
     */
    public function getCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['khoa_hoc', 'general'])
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get();
    }

    /**
     * Get programs ordered by creation date for course forms.
     *
     * @return Collection
     */
    public function getProgramsForForm(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Get the thumbnail of the first selected program.
     *
     * @param array $programIds
     *
     * @return string|null
     */
    public function getFirstProgramThumbnail(array $programIds): ?string
    {
        $firstProgramId = collect($programIds)
            ->map(fn ($programId) => (int)$programId)
            ->first(fn (int $programId): bool => $programId > 0);

        if (!$firstProgramId) {
            return null;
        }

        $thumbnail = DB::table('table_center_program')
            ->where('id', $firstProgramId)
            ->whereNull('deleted_at')
            ->value('thumbnail');

        $thumbnail = is_string($thumbnail) ? trim($thumbnail) : null;

        return '' !== $thumbnail ? $thumbnail : null;
    }

    /**
     * Get categories ordered by creation date for course forms.
     *
     * @return Collection
     */
    public function getCategoriesForForm(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['khoa_hoc', 'general'])
            ->where('is_active', 1)
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Get center teachers.
     *
     * @return Collection
     */
    public function getTeachers(): Collection
    {
        return DB::table('table_giangvien')->where('is_center', 1)->orderBy('hodem')->get();
    }

    /**
     * Check if a course code exists in database.
     *
     * @param string $ma
     *
     * @return bool
     */
    public function existsMaKhoaHoc(string $ma): bool
    {
        return DB::table('table_center_khoa_hoc')->where('ma_khoa_hoc', $ma)->exists();
    }

    /**
     * Generate a unique course code.
     *
     * @return string
     */
    public function generateUniqueMaKhoaHoc(): string
    {
        do {
            $code = 'KH-' . date('Y') . '-' . strtoupper(Str::random(5));
        } while ($this->existsMaKhoaHoc($code));

        return $code;
    }

    /**
     * Insert a new course record.
     *
     * @param array $data
     *
     * @return bool
     */
    public function insertCourse(array $data): bool
    {
        return DB::table('table_center_khoa_hoc')->insert($data);
    }

    /**
     * Get form data for course creation and editing.
     *
     * @return array
     */
    public function getFormData(): array
    {
        $programs = $this->getProgramsForForm();
        $categories = $this->getCategoriesForForm();
        $teachers = $this->getTeachers();

        $programSessionCounts = [];
        $phData = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_monhoc AS m', 'ph.id_hocphan', '=', 'm.id')
            ->select('ph.program_id', 'ph.id_hocphan', DB::raw('COALESCE(ph.sessions_json, m.sessions_json) as sessions_json'))
            ->get();

        foreach ($phData as $row) {
            if (!isset($programSessionCounts[$row->program_id])) {
                $programSessionCounts[$row->program_id] = 0;
            }
            $arr = json_decode($row->sessions_json ?? '[]', true);

            if (is_array($arr)) {
                $programSessionCounts[$row->program_id] += count($arr);
            }
        }

        return [
            'programs' => $programs,
            'categories' => $categories,
            'teachers' => $teachers,
            'programSessionCounts' => $programSessionCounts,
            'autoMa' => $this->generateUniqueMaKhoaHoc(),
        ];
    }

    /**
     * Find a course by ID.
     *
     * @param int|string $id
     *
     * @return object|null
     */
    public function findCourseById(int|string $id): ?object
    {
        return DB::table('table_center_khoa_hoc')->where('id', $id)->first();
    }

    /**
     * Get full details for course show view.
     *
     * @param int|string $id
     *
     * @return array|null
     */
    public function getShowData(int|string $id): ?array
    {
        $course = DB::table('table_center_khoa_hoc AS kh')->select('kh.*')->where('kh.id', $id)->first();

        if (!$course) {
            return null;
        }

        $ids = [];

        if (!empty($course->program_id)) {
            $parsed = json_decode($course->program_id, true);
            $items = is_array($parsed) ? $parsed : [$course->program_id];

            foreach ($items as $item) {
                $ids[] = is_array($item) ? ($item['id'] ?? null) : $item;
            }
            $ids = array_filter($ids);
        }
        $course->ten_ct = $ids ? DB::table('table_center_program')->whereIn('id', $ids)->pluck('ten')->implode(', ') : '';

        if ($course->ngay_bat_dau && $course->ngay_ket_thuc) {
            $start = Carbon::parse($course->ngay_bat_dau);
            $end = Carbon::parse($course->ngay_ket_thuc);
            $now = Carbon::today();

            if ($now->gte($start) && $now->lte($end)) {
                $newStatus = 'dang_dien_ra';
            } elseif ($now->gt($end)) {
                $newStatus = 'da_ket_thuc';
            } else {
                $newStatus = 'sap_mo';
            }

            if ($newStatus !== $course->trang_thai) {
                DB::table('table_center_khoa_hoc')->where('id', $id)->update(['trang_thai' => $newStatus, 'updated_at' => now()]);
                $course->trang_thai = $newStatus;
            }
        }

        $sections = DB::table('table_center_khoa_hoc_section')->where('khoa_hoc_id', $id)->orderBy('thu_tu')->get();
        $lectures = DB::table('table_center_khoa_hoc_lecture')->whereIn('section_id', $sections->pluck('id'))->orderBy('thu_tu')->get()->groupBy('section_id');
        $students = DB::table('table_center_sv_lophocphan AS sl')
            ->join('table_sinhvien AS sv', 'sl.masv', '=', 'sv.masv')
            ->join('table_center_lophocphan AS lhp', 'lhp.id', '=', 'sl.center_lhp_id')
            ->where('lhp.khoa_hoc_id', $id)
            ->where('sl.trang_thai', 0)
            ->select('sv.*', 'sl.trang_thai AS enroll_status', 'sl.ngay_dang_ky')
            ->distinct()
            ->get();

        $classes = DB::table('table_center_lophocphan AS lhp')
            ->leftJoin('table_hocphan AS hp', 'lhp.id_hocphan', '=', 'hp.id')
            ->where('lhp.khoa_hoc_id', $id)
            ->whereNull('lhp.deleted_at')
            ->select('lhp.*', 'hp.tenhocphan',
                DB::raw('(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id=lhp.id AND trang_thai=0) AS sv_count')
            )
            ->orderBy('lhp.id', 'desc')
            ->get();

        $programs = $this->getPrograms();
        $categories = $this->getCategories();
        $teachers = $this->getTeachers();

        return [
            'course' => $course,
            'sections' => $sections,
            'lectures' => $lectures,
            'students' => $students,
            'classes' => $classes,
            'programs' => $programs,
            'categories' => $categories,
            'teachers' => $teachers,
        ];
    }

    /**
     * Update course record.
     *
     * @param int|string $id
     * @param array $updateData
     *
     * @return int
     */
    public function updateCourse(int|string $id, array $updateData): int
    {
        return DB::table('table_center_khoa_hoc')->where('id', $id)->update($updateData);
    }

    /**
     * Delete course record by ID.
     *
     * @param int|string $id
     *
     * @return int
     */
    public function deleteCourse(int|string $id): int
    {
        return DB::table('table_center_khoa_hoc')->where('id', $id)->delete();
    }
}
