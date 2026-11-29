<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Service\LophocphanService;

class AjaxHandler extends BaseHandler
{
    private LophocphanService $lophocphanService;

    public function __construct(LophocphanService $lophocphanService)
    {
        $this->lophocphanService = $lophocphanService;
    }

    /**
     * Search students by name (fixed SQL injection)
     */
    public function searchStudents(string $name): array
    {
        $hodems = explode(' ', $name);
        $ketqua2 = null;

        if (count($hodems) > 0) {
            $ten = $hodems[count($hodems) - 1];
            $hodem = trim(implode(' ', array_slice($hodems, 0, -1)));

            $ketqua2 = DB::table('table_sinhvien AS a')
                ->join('table_lopsh AS b', 'a.lopsh_id', '=', 'b.id')
                ->where(function ($q) use ($hodem, $ten) {
                    $q->where('a.hodem', 'LIKE', $hodem . '%')
                        ->orWhere('a.ten', 'LIKE', $ten . '%');
                })
                ->select('a.hodem', 'a.ten', 'a.masv', 'b.tenlop')
                ->get()->toArray();
        }

        $ketqua = DB::table('table_sinhvien AS a')
            ->join('table_lopsh AS b', 'a.lopsh_id', '=', 'b.id')
            ->where(function ($q) use ($name) {
                $q->where('a.hodem', 'LIKE', $name . '%')
                    ->orWhere('a.ten', 'LIKE', $name);
            })
            ->select('a.hodem', 'a.ten', 'a.masv', 'b.tenlop')
            ->get()->toArray();

        if (null != $ketqua2) {
            $ketqua = array_merge($ketqua2, $ketqua);
        }

        return $ketqua;
    }

    /**
     * Search teachers by name (fixed SQL injection)
     */
    public function searchTeachers(string $name): array
    {
        $hodems = explode(' ', $name);
        $ketqua2 = null;

        if (count($hodems) > 0) {
            $ten = $hodems[count($hodems) - 1];
            $hodem = trim(implode(' ', array_slice($hodems, 0, -1)));

            $ketqua2 = DB::table('table_giangvien AS a')
                ->where(function ($q) use ($hodem, $ten) {
                    $q->where('a.hodem', 'LIKE', $hodem . '%')
                        ->orWhere('a.ten', 'LIKE', $ten . '%');
                })
                ->select('a.chucdanh', 'a.hodem', 'a.ten', 'a.username')
                ->get()->toArray();
        }

        $ketqua = DB::table('table_giangvien AS a')
            ->where(function ($q) use ($name) {
                $q->where('a.hodem', 'LIKE', $name . '%')
                    ->orWhere('a.ten', 'LIKE', $name);
            })
            ->select('a.hodem', 'a.ten', 'a.chucdanh', 'a.username')
            ->get()->toArray();

        if (null != $ketqua2) {
            $ketqua = array_merge($ketqua2, $ketqua);
        }

        return $ketqua;
    }

    public function getEligibleStudents($namhocId, $hocky, $idlop)
    {
        return DB::select('SELECT masv from table_svlophocphan WHERE (trangthai = 0 OR (trangthai = 1 AND (masv in (SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?)) OR masv in (SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?))) AND idlop = ?', [$namhocId, $hocky, $namhocId, $hocky, $idlop]);
    }

    public function getAllRooms()
    {
        return DB::select('SELECT * FROM table_phong');
    }

    public function getLophocphanData($idlop)
    {
        return $this->lophocphanService->findById($idlop, ['id', 'tenlop', 'id_hocphan', 'namhoc', 'hocky']);
    }

    public function getNamhocData($namhoc, $hocky)
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('id', $namhoc)->where('hocky', $hocky)->first();
    }
}
