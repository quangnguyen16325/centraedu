<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\CourseRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CourseRepository implements CourseRepositoryInterface
{
    /**
     * Get all courses
     */
    public function getAllCourses(): Collection
    {
        return DB::table('table_hocphan')
            ->select('id', 'mahocphan', 'tenhocphan', 'soTC')
            ->get();
    }

    /**
     * Get all courses with department info
     */
    public function getAllCoursesWithDepartment(): Collection
    {
        return DB::table('table_hocphan')
            ->select('id', 'mahocphan', 'tenhocphan', 'soTC', 'khoa')
            ->get();
    }

    /**
     * Get course types (do an, gdtc, etc.)
     */
    public function getCourseTypes(): Collection
    {
        return DB::table('table_hocphan_loai')->get();
    }

    /**
     * Get courses by type
     */
    public function getCoursesByType(int $type): Collection
    {
        $typeData = DB::table('table_hocphan_loai')
            ->where('type', $type)
            ->first();

        if (!$typeData || !$typeData->values) {
            return collect([]);
        }

        $courseIds = explode(',', $typeData->values);

        return DB::table('table_hocphan')
            ->whereIn('id', $courseIds)
            ->select('id', 'tenhocphan')
            ->orderBy('tenhocphan')
            ->get();
    }

    /**
     * Get curriculum framework
     */
    public function getCurriculumFramework(): Collection
    {
        return DB::table('table_khungchuongtrinh_hocphan as a')
            ->join('table_khungchuongtrinh as b', 'a.id_khung', '=', 'b.id')
            ->select('a.*', 'b.*', DB::raw('b.id AS bid'))
            ->get();
    }
}
