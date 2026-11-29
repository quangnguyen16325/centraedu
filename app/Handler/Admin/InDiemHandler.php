<?php

namespace App\Handler\Admin;

use App\Entity\Namhoc;
use App\Entity\SVlophocphan;
use App\Entity\Sinhvien;
use App\Service\NamhocService;

class InDiemHandler
{
    private NamhocService $namhocService;

    public function __construct(NamhocService $namhocService)
    {
        $this->namhocService = $namhocService;
    }

    /**
     * Get all school years, ordered descending by start year then id.
     */
    public function getAllNamhoc()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get the current school year.
     */
    public function getCurrentNamhoc()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Get student scores based on criteria.
     */
    public function getStudentScores(string $maSv, ?string $namhocId = null, ?string $hocky = null, bool $all = false)
    {
        $query = SVlophocphan::query()->select('*')
            ->join('table_hocphan', 'table_hocphan.id', 'hocphan_id')
            ->where('masv', $maSv)
            ->whereNotNull('diemt4')
            ->where('diemt4', '!=', 'F')
            ->where('ishocvu', 0);

        if (!$all) {
            if ($namhocId) {
                $query->where('namhoc', $namhocId);
            }

            if ($hocky) {
                $query->where('hocky', $hocky);
            }
        }

        return $query->get();
    }

    /**
     * Find a Namhoc by ID.
     */
    public function findNamhocById(string $id)
    {
        return $this->namhocService->findById((int)$id);
    }

    /**
     * Get student details with related khoa hoc, lop sh, and nganh.
     */
    public function getStudentDetails(string $maSv)
    {
        return Sinhvien::query()->select('*')
            ->where('masv', $maSv)
            ->join('table_khoahoc', 'khoahoc_id', 'table_khoahoc.id')
            ->join('table_lopsh', 'table_lopsh.id', 'lopsh_id')
            ->join('table_nganh', 'table_nganh.id', 'nganh_id')
            ->first();
    }
}
