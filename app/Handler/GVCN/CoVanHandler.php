<?php

namespace App\Handler\GVCN;


use App\Helpers\CacheHelper;
use App\Entity\Lopsinhhoat;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use App\Service\GiangvienService;
use App\DTO\GV\HomeroomFilterDTO;
use Illuminate\Support\Facades\DB;

class CoVanHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService, GiangvienService $giangvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get teacher info by email.
     */
    public function getGvByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get homeroom class info.
     */
    public function getLopsh(int $id, array $fields = ['id', 'tenlop', 'ghichu', 'gv_id'])
    {
        return Lopsinhhoat::query()->select($fields)->where('id', $id)->first();
    }

    /**
     * Get active academic year.
     */
    public function getNamHocHienHanh()
    {
        return $this->namhocService->getCurrentTerm();
    }

    /**
     * Get students in a homeroom class with contact info.
     */
    public function getDsSvByLopsh(int $id)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $id)
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_diemdanh.ngaynghi, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.ghichu',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien.masv',
                'table_sinhvien.email',
                'table_sinhvien.hodem',
                'table_sinhvien.ten'
            )
            ->get();
    }

    /**
     * Get students without contact info (for id=0 case).
     */
    public function getDsSvByLopshSimple(int $id)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $id)
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_diemdanh.ngaynghi, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.ghichu',
                'table_sinhvien.dienthoai',
                'table_sinhvien.dienthoaigiadinh',
                'table_sinhvien.masv',
                'table_sinhvien.email',
                'table_sinhvien.hodem',
                'table_sinhvien.ten'
            )
            ->get();
    }

    /**
     * Get registered credit load for the class.
     */
    public function getDsKhoiLuong(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC) AS sotc, a.masv, a.trangthai FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id
            GROUP BY masv
            HAVING a.trangthai <> 2',
            [$dto->namhoc, $dto->hocky, $dto->classId]
        );
    }

    /**
     * Get tuition payment data.
     */
    public function getDsHocPhi(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC), a.masv, a.trangthai FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=?
            GROUP BY masv
            HAVING a.trangthai = 0',
            [$dto->namhoc, $dto->hocky, $dto->classId]
        );
    }

    /**
     * Get teacher info for a class (for print export).
     */
    public function getGvForLopsh(int $id)
    {
        return DB::select('SELECT b.chucdanh, b.hodem, b.ten FROM table_lopsh AS a, table_giangvien AS b WHERE a.gv_id = b.id AND a.id = ' . $id);
    }

    /**
     * Get credit load details for printing.
     */
    public function getDsKhoiLuongPrint(HomeroomFilterDTO $dto)
    {
        return DB::select(
            'SELECT SUM(d.soTC) AS sotc, a.masv, b.hodem, b.ten, b.gioitinh, b.email, b.ghichu, b.ngaysinh FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_lophocphan AS e
            WHERE a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND c.id=? AND e.lhp_id is null AND a.idlop = e.id
            GROUP BY a.masv',
            [$dto->namhoc, $dto->hocky, $dto->classId]
        );
    }

    /**
     * Get list of students who have approved their registration.
     */
    public function getDaDuyet(HomeroomFilterDTO $dto): array
    {
        $aa = DB::select('SELECT masv FROM table_gvcn_duyetdangky WHERE namhoc = ? AND hocky = ?', [$dto->namhoc, $dto->hocky]);
        $daduyet = [];

        foreach ($aa as $a) {
            $daduyet[] = $a->masv;
        }

        return $daduyet;
    }

    /**
     * Get total students for a class.
     */
    public function getTotalStudents(int $lopshId): array
    {
        return DB::select('SELECT id FROM table_sinhvien WHERE lopsh_id = ? AND masv NOT IN(SELECT masv FROM table_hocvu_ketqua WHERE type != 7)', [$lopshId]);
    }

    /**
     * Get students in a class.
     */
    public function getAllStudentsInLopsh(int $lopshId)
    {
        return DB::select('SELECT * FROM table_sinhvien WHERE lopsh_id = ?', [$lopshId]);
    }

    /**
     * Get student detail info.
     */
    public function getSinhVienChitiet(string $masv)
    {
        return DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();
    }

    /**
     * Get student tamtru info.
     */
    public function getSinhVienTamTru(string $masv)
    {
        return DB::table('table_sinhvien_tamtru')
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->where('table_sinhvien_tamtru.hienhanh', '=', 1)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->first([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.masv',
                'table_sinhvien_tamtru.hocky',
                'table_sinhvien_tamtru.namhoc',
                'table_sinhvien_tamtru.sonha',
                'table_sinhvien_tamtru.thonto',
                'table_static_provinces.name as tinhthanh',
                'table_static_districts.name as quanhuyen',
                'table_static_wards.name as xaphuong',
                'table_sinhvien_tamtru.thoigianbatdau',
                'table_sinhvien_tamtru.tenchuho',
                'table_sinhvien_tamtru.sdtchuho',
                'table_sinhvien_tamtru.hienhanh',
                'table_sinhvien_tamtru.created_at',
            ]);
    }

    /**
     * Update ban can su.
     */
    public function updateBanCanSu(int $lopshId, $loptruong, $bithu): void
    {
        DB::transaction(function () use ($lopshId, $loptruong, $bithu) {
            // Delete existing roles for this class
            DB::table('table_lopsh_roles')->where('lopsh_id', $lopshId)->delete();

            // Helper to insert roles
            $insertRole = function ($idsString, $roleIds) use ($lopshId) {
                $ids = array_filter(explode('_', $idsString));
                foreach ($ids as $index => $id) {
                    if (isset($roleIds[$index])) {
                        DB::table('table_lopsh_roles')->insert([
                            'lopsh_id' => $lopshId,
                            'sinhvien_id' => $id,
                            'role_id' => $roleIds[$index],
                        ]);
                    }
                }
            };

            // Roles for loptruong_id: 1: Lớp trưởng, 2: Lớp phó 1, 2: Lớp phó 2 (Wait, I used 2 for all vice leaders in previous edits)
            // Let's stick to: 1: Lớp trưởng, 2: Lớp phó
            $insertRole($loptruong, [1, 2, 2]);
            // Roles for bithu_id: 3: Bí thư, 4: Phó bí thư, 5: UV BCH
            $insertRole($bithu, [3, 4, 5]);
            
            // Also update legacy columns for backward compatibility during transition if needed, 
            // but the plan says to deprecate them. I'll keep them for safety for now.
            DB::update('UPDATE table_lopsh SET loptruong_id = ?, bithu_id = ? WHERE id = ?', [$loptruong, $bithu, $lopshId]);
        });
    }

    /**
     * Get student by masv (simple).
     */
    public function getSinhVienByMasv(string $masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    /**
     * Get students in a homeroom class with contact info and other details for Excel.
     */
    public function getDsSvByLopshExcel(int $id)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $id)
            ->leftjoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->where('table_sinhvien.lopsh_id', $id)
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_diemdanh.ngaynghi, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
            ->select(
                'table_sinhvien.id',
                'table_sinhvien.ghichu',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien.masv',
                'table_sinhvien.ngaysinh',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.email',
                'table_sinhvien.gioitinh'
            )
            ->get();
    }

    /**
     * Get student info from JSON config.
     */
    public function getSinhVienFromJson(string $masv)
    {
        $sinhvienAll = json_decode(CacheHelper::getRaw(('config/sinhvien_full.json')));

        foreach ($sinhvienAll as $item) {
            if ($item->masv == $masv) {
                return $item;
            }
        }

        return null;
    }

    /**
     * Insert approval for student registration.
     */
    public function insertDuyetDangKy(HomeroomFilterDTO $dto, string $masv): void
    {
        DB::insert(
            'INSERT INTO table_gvcn_duyetdangky(namhoc, hocky, masv, ngayxacnhan) VALUES(?, ?, ?, ?)',
            [$dto->namhoc, $dto->hocky, $masv, date('Y-m-d H:i:s')]
        );
    }

    /**
     * Delete approval for student registration.
     */
    public function deleteDuyetDangKy(HomeroomFilterDTO $dto, string $masv): void
    {
        DB::delete(
            'DELETE FROM table_gvcn_duyetdangky WHERE namhoc = ? AND hocky = ? AND masv = ?',
            [$dto->namhoc, $dto->hocky, $masv]
        );
    }
}
