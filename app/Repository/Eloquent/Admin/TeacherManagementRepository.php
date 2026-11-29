<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\TeacherManagementRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Entity\Giangvien;

class TeacherManagementRepository implements TeacherManagementRepositoryInterface
{
    /**
     * Get all teachers with department info
     */
    public function getAllTeachersWithDepartment(): Collection
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->orderBy('ten')
            ->select(
                'table_giangvien.id', 
                'hodem', 
                'ten', 
                'phone', 
                'chucdanh', 
                'table_giangvien.email', 
                'username', 
                'tendonvi'
            )
            ->get();
    }

    /**
     * Get all staff (teachers and administrative staff)
     */
    public function getAllStaff()
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 0)
            ->select(
                'table_giangvien.id', 
                'hodem', 
                'ten', 
                'phone', 
                'chucdanh', 
                'table_giangvien.email', 
                'username', 
                'tendonvi'
            )
            ->paginate(25);
    }

    /**
     * Get teachers by department slug
     */
    public function getTeachersByDepartmentSlug(string $slug): Collection
    {
        // Get department info
        $department = DB::table('table_donvi_phongban')
            ->where('slug', 'LIKE', $slug)
            ->first();

        if (!$department) {
            return collect([]);
        }

        $bonusDoanthe = '';
        $bonusPhongban = '';

        if ($department->duplicate) {
            $bonusDoanthe = " AND doanthe_id LIKE '," . $department->id . ",%'";
        } else {
            $bonusPhongban = ' AND phongban_id = ' . $department->id;
        }

        return DB::select("SELECT * FROM table_giangvien 
            WHERE 1=1 $bonusDoanthe $bonusPhongban AND donvi_id = 3 
            ORDER BY chucdanh = 'PGS.TS' DESC, chucdanh = 'TS' DESC, chucdanh = 'ThS' DESC");
    }

    /**
     * Create a new teacher
     */
    public function createTeacher(array $data): object
    {
        $teacher = new Giangvien();
        $teacher->hodem = $data['hodem'];
        $teacher->ten = $data['ten'];
        $teacher->username = $data['username'];
        $teacher->phone = $data['phone'];
        $teacher->chucdanh = $data['chucdanh'];
        $teacher->email = $data['email'];
        $teacher->donvi_id = $data['donvi_id'];
        $teacher->phongban_id = $data['phongban_id'] ?? null;
        $teacher->ngaysinh = $data['ngaysinh'] ?? null;
        $teacher->is_gv = $data['is_gv'] ?? 1;
        $teacher->is_thinh_giang = $data['is_thinh_giang'] ?? 0;
        $teacher->phone_cq = $data['phone_cq'] ?? null;
        $teacher->ngach = $data['ngach'] ?? null;
        $teacher->chuc_doanthe = $data['chuc_doanthe'] ?? null;
        $teacher->chuc_chinhquyen = $data['chuc_chinhquyen'] ?? null;
        $teacher->website = $data['website'] ?? null;
        $teacher->scv = $data['scv'] ?? null;
        $teacher->scholar = $data['scholar'] ?? null;
        $teacher->fields = $data['fields'] ?? null;
        $teacher->avatar_url = $data['avatar_url'] ?? null;
        
        if (!empty($data['password'])) {
            $teacher->password = $data['password'];
        }
        
        $teacher->save();

        return $teacher;
    }

    /**
     * Update teacher information
     */
    public function updateTeacher(int $id, array $data): bool
    {
        $teacher = Giangvien::query()->find($id);

        if (!$teacher) {
            return false;
        }

        $teacher->hodem = $data['hodem'];
        $teacher->ten = $data['ten'];
        $teacher->username = $data['username'];
        $teacher->phone = $data['phone'];
        $teacher->chucdanh = $data['chucdanh'];
        $teacher->email = $data['email'];
        $teacher->donvi_id = $data['donvi_id'];
        $teacher->phongban_id = $data['phongban_id'] ?? null;
        $teacher->ngaysinh = $data['ngaysinh'] ?? null;
        $teacher->is_gv = $data['is_gv'] ?? 1;
        $teacher->is_thinh_giang = $data['is_thinh_giang'] ?? 0;
        $teacher->phone_cq = $data['phone_cq'] ?? null;
        $teacher->ngach = $data['ngach'] ?? null;
        $teacher->chuc_doanthe = $data['chuc_doanthe'] ?? null;
        $teacher->chuc_chinhquyen = $data['chuc_chinhquyen'] ?? null;
        $teacher->website = $data['website'] ?? null;
        $teacher->scv = $data['scv'] ?? null;
        $teacher->scholar = $data['scholar'] ?? null;
        $teacher->fields = $data['fields'] ?? null;
        
        if (!empty($data['avatar_url'])) {
            $teacher->avatar_url = $data['avatar_url'];
        }
        
        if (!empty($data['password'])) {
            $teacher->password = $data['password'];
        }

        return $teacher->save();
    }

    /**
     * Get teacher by ID with department
     */
    public function getTeacherWithDepartment(int $id): ?object
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'table_giangvien.donvi_id')
            ->first();
    }

    /**
     * Get department by slug
     */
    public function findBySlug(string $slug): ?object
    {
        return DB::table('table_donvi_phongban')
            ->where('slug', 'LIKE', $slug)
            ->first();
    }

    public function findByEmail(string $email): ?object
    {
        return Giangvien::query()->where('email', $email)->first();
    }

    public function findByUsername(string $username): ?object
    {
        return Giangvien::query()->where('username', $username)->first();
    }

    public function findById(int $id): ?object
    {
        return Giangvien::query()->find($id);
    }

    public function hasActiveClasses(int $id): bool
    {
        return DB::table('table_lophocphan')->where('id_gv', $id)->count() > 0;
    }

    /**
     * Get filtered teachers
     */
    public function getFilteredTeachers(\App\DTO\Admin\Teacher\TeacherFilterDTO $filter)
    {
        $query = DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->select(
                'table_giangvien.id', 
                'hodem', 
                'ten', 
                'phone', 
                'chucdanh', 
                'table_giangvien.email', 
                'username', 
                'tendonvi'
            );

        if ($filter->search) {
            $query->where(function($q) use ($filter) {
                $q->where('ten', 'LIKE', "%{$filter->search}%")
                  ->orWhere('hodem', 'LIKE', "%{$filter->search}%")
                  ->orWhere('username', 'LIKE', "%{$filter->search}%")
                  ->orWhere('table_giangvien.email', 'LIKE', "%{$filter->search}%");
            });
        }

        if ($filter->donvi_id) {
            $query->where('donvi_id', $filter->donvi_id);
        }

        if ($filter->chucdanh) {
            $query->where('chucdanh', 'LIKE', "%{$filter->chucdanh}%");
        }

        return $query->paginate(25);
    }

    /**
     * Get teacher statistics
     */
    public function getStatistics(): array
    {
        $byTitle = DB::table('table_giangvien')
            ->where('is_gv', 1)
            ->whereNotNull('chucdanh')
            ->where('chucdanh', '!=', '')
            ->select('chucdanh', DB::raw('count(*) as total'))
            ->groupBy('chucdanh')
            ->orderBy('total', 'desc')
            ->get();

        $byDepartment = DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->select('table_donvi.tendonvi as name', DB::raw('count(*) as total'))
            ->groupBy('table_donvi.tendonvi')
            ->orderBy('total', 'desc')
            ->get();

        return [
            'byTitle' => $byTitle,
            'byDepartment' => $byDepartment,
            'total' => DB::table('table_giangvien')->where('is_gv', 1)->count()
        ];
    }

    public function deleteTeacher(int $id): bool
    {
        return (bool)Giangvien::query()->where('id', $id)->delete();
    }

    public function search(string $query): Collection
    {
        return Giangvien::query()
            ->where('ten', 'LIKE', "%$query%")
            ->orWhere('email', 'LIKE', "%$query%")
            ->get();
    }
}
