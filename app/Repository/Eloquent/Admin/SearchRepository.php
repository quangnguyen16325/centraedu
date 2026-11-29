<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\BaseRepository;
use App\Repository\Contracts\Admin\SearchRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SearchRepository extends BaseRepository implements SearchRepositoryInterface
{
    /**
     * Search students by name
     */
    public function searchStudents(string $searchTerm, int $limit = 50): Collection
    {
        // Parse name into parts
        $parts = explode(' ', $searchTerm);
        $results = collect();

        if (count($parts) > 1) {
            $lastName = $parts[count($parts) - 1];
            $firstName = implode(' ', array_slice($parts, 0, -1));

            // Search by first name and last name separately
            $results = DB::table('table_sinhvien')
                ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
                ->where(function ($query) use ($firstName, $lastName) {
                    $query->where('table_sinhvien.hodem', 'LIKE', $firstName . '%')
                        ->orWhere('table_sinhvien.ten', 'LIKE', $lastName . '%');
                })
                ->select('table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_lopsh.tenlop')
                ->limit($limit)
                ->get();
        }

        // Also search by full name
        $fullNameResults = DB::table('table_sinhvien')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->where(function ($query) use ($searchTerm) {
                $query->where('table_sinhvien.hodem', 'LIKE', $searchTerm . '%')
                    ->orWhere('table_sinhvien.ten', 'LIKE', $searchTerm);
            })
            ->select('table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.masv', 'table_lopsh.tenlop')
            ->limit($limit)
            ->get();

        // Merge results and remove duplicates
        return $results->merge($fullNameResults)->unique('masv')->take($limit);
    }

    /**
     * Search teachers by name
     */
    public function searchTeachers(string $searchTerm, int $limit = 50): Collection
    {
        // Parse name into parts for name-based search
        $parts = explode(' ', $searchTerm);
        $results = collect();

        if (count($parts) > 1) {
            $lastName = $parts[count($parts) - 1];
            $firstName = implode(' ', array_slice($parts, 0, -1));

            $results = DB::table('table_giangvien')
                ->where(function ($query) use ($firstName, $lastName) {
                    $query->where('hodem', 'LIKE', $firstName . '%')
                        ->orWhere('ten', 'LIKE', $lastName . '%');
                })
                ->select('chucdanh', 'hodem', 'ten', 'email', 'username')
                ->limit($limit)
                ->get();
        }

        // Search by full name OR email
        $fullNameResults = DB::table('table_giangvien')
            ->where(function ($query) use ($searchTerm) {
                $query->where('hodem', 'LIKE', $searchTerm . '%')
                    ->orWhere('ten', 'LIKE', $searchTerm . '%')
                    ->orWhere('email', 'LIKE', $searchTerm . '%');
            })
            ->select('chucdanh', 'hodem', 'ten', 'email', 'username')
            ->limit($limit)
            ->get();

        // Merge results and remove duplicates
        return $results->merge($fullNameResults)->unique('email')->take($limit);
    }
}
