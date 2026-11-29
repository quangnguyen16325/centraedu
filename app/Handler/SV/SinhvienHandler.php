<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Lophocphan;
use App\Service\GiangvienService;
use App\Service\LophocphanService;

class SinhvienHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
    }

    /**
     * Get students in class with their homeroom class info
     *
     * @param int $idlop
     * @return \Illuminate\Support\Collection
     */
    public function getStudentsInClass($idlop)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $idlop)
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop')
            ->get();
    }

    /**
     * Get teacher info by username
     */
    public function getTeacherByUsername($username)
    {
        return $this->giangvienService->findByUsername($username);
    }

    /**
     * Get all academic years with trangthai = 0
     */
    public function getAcademicYears()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)->get()->toArray();
    }

    /**
     * Get all class sections ordered by name
     */
    public function getAllClassSections()
    {
        return Lophocphan::query()->select('id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'ghichu')
            ->orderBy('tenlop')->get()->toArray();
    }

    /**
     * Get class section by ID
     */
    public function getClassSectionById($id)
    {
        return $this->lophocphanService->findById($id, ['id', 'tenlop']);
    }
}
