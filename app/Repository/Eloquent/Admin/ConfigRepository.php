<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\ConfigRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ConfigRepository implements ConfigRepositoryInterface
{
    /**
     * Get all system options
     */
    public function getAllOptions(): Collection
    {
        return DB::table('table_options')->get();
    }

    /**
     * Get current semester information
     */
    public function getCurrentSemester(): ?object
    {
        return DB::table('table_namhoc_hocky')
            ->where('hienhanh', 1)
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'batdaunamhoc')
            ->first();
    }

    /**
     * Get all academic years
     */
    public function getAllAcademicYears(): Collection
    {
        return DB::table('table_namhoc_hocky')
            ->where('trangthai', 0)
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->get();
    }

    /**
     * Get all rooms
     */
    public function getAllRooms(): Collection
    {
        return DB::table('table_phong')->get();
    }

    /**
     * Get current semester for registration
     */
    public function getCurrentRegistrationSemester(): ?object
    {
        return DB::table('table_dangkytinchi_dot')
            ->where('status', 1)
            ->select('id', 'namhoc as id', 'hocky')
            ->first();
    }

    /**
     * Get semester-specific user settings
     */
    public function getUserSemesterSettings(string $email): ?object
    {
        return DB::table('table_namhoc_hocky_hienhanh')
            ->where('email', $email)
            ->select('namhoc', 'hocky')
            ->first();
    }
}
