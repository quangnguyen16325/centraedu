<?php

namespace App\Handler\GVCN;

use App\Service\SinhvienService;
use App\Service\GiangvienService;
use App\DTO\GV\HomeroomFilterDTO;
use App\DTO\GV\MeetingMinutesDTO;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class QuanLyHopLopHandler
{
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;

    public function __construct(SinhvienService $sinhvienService, GiangvienService $giangvienService)
    {
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get active semester data, with per-teacher override.
     */
    public function getKyHocHienHanh(string $email)
    {
        $kyhocHienhanh = DB::table('table_namhoc_hocky')->where('hienhanh', 1)->first();

        $select = DB::select(
            'SELECT a.namhoc, a.hocky, b.batdau, b.ketthuc, b.nambatdau, b.namketthuc
             FROM table_namhoc_hocky_hienhanh AS a, table_namhoc_hocky AS b
             WHERE a.namhoc = b.id AND a.hocky = b.hocky AND a.email = ?',
            [$email]
        );

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);
            $kyhocHienhanh->id = $select[0]->namhoc;
            $kyhocHienhanh->hocky = $select[0]->hocky;
            $kyhocHienhanh->batdau = $select[0]->batdau;
            $kyhocHienhanh->ketthuc = $select[0]->ketthuc;
            $kyhocHienhanh->nambatdau = $select[0]->nambatdau;
            $kyhocHienhanh->namketthuc = $select[0]->namketthuc;
        }

        return $kyhocHienhanh;
    }

    /**
     * Get homeroom class id for a teacher.
     */
    public function getLopshIdForEmail(string $email)
    {
        return DB::select('SELECT a.id FROM table_lopsh AS a, table_giangvien AS b WHERE a.gv_id = b.id AND b.email = ?', [$email]);
    }

    /**
     * Get meeting minutes for a class+month.
     */
    public function getBienBanForMonth(int $lopshId, string $month)
    {
        return DB::table('table_lopsh_hoplop')
            ->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('lopsh', $lopshId)
            ->where('thang', $month)
            ->first([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.nguoilapbienban',
                'table_lopsh_hoplop.created_at',
            ]);
    }

    /**
     * Get one meeting record (for xemBienBan/suaBienBan).
     */
    public function getBienBanRecord(int $id)
    {
        return DB::table('table_lopsh_hoplop')
            ->join('table_lopsh', 'table_lopsh_hoplop.lopsh', '=', 'table_lopsh.id')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_lopsh_hoplop.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_lopsh_hoplop.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_lopsh_hoplop.id', '=', $id)
            ->first([
                'table_lopsh_hoplop.id',
                'table_lopsh_hoplop.lopsh',
                'table_lopsh_hoplop.thoigianhop',
                'table_lopsh_hoplop.chuongtrinh',
                'table_lopsh_hoplop.noidung',
                'table_lopsh_hoplop.gopy',
                'table_lopsh_hoplop.gvcn_nhanxet',
                'table_lopsh_hoplop.xacnhan_loptruong',
                'table_lopsh_hoplop.xacnhan_bithu',
                'table_lopsh_hoplop.xacnhan_gvcn',
                'table_lopsh_hoplop.xacnhan_khoa',
                'table_lopsh_hoplop.xacnhan_bgh',
                'table_lopsh_hoplop.xacnhan_ctsv',
                'table_lopsh_hoplop.phanhoi',
                'table_lopsh_hoplop.thoigianphanhoi',
                'table_lopsh_hoplop.thoigianduyet',
                'table_lopsh.tenlop',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
                'table_namhoc_hocky.hocky',
                'table_lopsh_hoplop.thang',
                'table_lopsh_hoplop.created_at',
            ]);
    }

    /**
     * Get ban can su members for a class.
     */
    public function getBanCanSu(int $lopshId): array
    {
        $roles = DB::table('table_lopsh_roles')
            ->join('table_sinhvien', 'table_lopsh_roles.sinhvien_id', '=', 'table_sinhvien.id')
            ->where('table_lopsh_roles.lopsh_id', $lopshId)
            ->select('table_lopsh_roles.role_id', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->get();

        $cansu = [];
        foreach ($roles as $role) {
            $label = match ($role->role_id) {
                1 => 'Lớp trưởng',
                2 => 'Lớp phó',
                3 => 'Bí thu',
                4 => 'Phó bí thư',
                5 => 'UV BCH',
                default => 'Thành viên',
            };
            $cansu[] = (object)[
                'chucvu' => $label,
                'masv' => $role->masv,
                'hodem' => $role->hodem,
                'ten' => $role->ten,
            ];
        }

        return $cansu;
    }

    /**
     * Get teacher by email.
     */
    public function getGvByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get all homeroom classes.
     */
    public function getAllLopsh()
    {
        return DB::table('table_lopsh')->get();
    }

    /**
     * Get feedback record for a class+month+semester.
     */
    public function getBienBanByFilter(HomeroomFilterDTO $dto)
    {
        return DB::table('table_lopsh_hoplop')
            ->where('lopsh', $dto->classId)
            ->where('thang', $dto->thang)
            ->where('namhoc', $dto->namhoc)
            ->where('hocky', $dto->hocky)
            ->first();
    }

    /**
     * Get semester list for dropdown.
     */
    public function getListKyhoc()
    {
        return DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');
    }

    /**
     * Get semester by namhoc+hocky.
     */
    public function getKyhocByFilter(HomeroomFilterDTO $dto)
    {
        return DB::table('table_namhoc_hocky')->where('id', $dto->namhoc)->where('hocky', $dto->hocky)->first();
    }

    /**
     * Get de xuat noi dung.
     */
    public function getNoidungDukien(HomeroomFilterDTO $dto)
    {
        return DB::table('table_gvcn_noidungdukien')
            ->where('thang', $dto->thang)
            ->where('namhoc', $dto->namhoc)
            ->where('hocky', $dto->hocky)
            ->first();
    }

    /**
     * Get lopsh info for a teacher (by email).
     */
    public function getLopshForGv(string $email)
    {
        return DB::table('table_giangvien')
            ->join('table_lopsh', 'table_giangvien.id', '=', 'table_lopsh.gv_id')
            ->where('table_giangvien.email', $email)
            ->first();
    }

    /**
     * Check if a bienban already exists.
     */
    public function checkBienBanExists(HomeroomFilterDTO $dto): bool
    {
        $checkExist = DB::select(
            'SELECT id FROM table_lopsh_hoplop WHERE namhoc = ? AND hocky = ? AND thang = ? AND lopsh = ?',
            [$dto->namhoc, $dto->hocky, $dto->thang, $dto->classId]
        );

        return count($checkExist) > 0;
    }

    /**
     * Insert a new bienban record.
     */
    public function insertBienBan(MeetingMinutesDTO $dto): int
    {
        DB::table('table_lopsh_hoplop')->insert($dto->toArray());

        return (int)DB::getPdo()->lastInsertId();
    }

    /**
     * Update meeting feedback (phan hoi).
     */
    public function updatePhanHoi(int $bienBanId, string $phanHoi): void
    {
        DB::table('table_lopsh_hoplop')->where('id', $bienBanId)->update(['phanhoi' => $phanHoi]);
    }

    /**
     * Toggle GVCN approval (xacnhan_gvcn).
     */
    public function toggleGvcnApproval(int $bienBanId): void
    {
        $check = DB::table('table_lopsh_hoplop')->where('id', $bienBanId)->first()->xacnhan_gvcn;

        $val = $check ? 0 : 1;
        DB::table('table_lopsh_hoplop')->where('id', $bienBanId)->update(['xacnhan_gvcn' => $val, 'updated_at' => Carbon::now()]);
    }

    /**
     * Toggle a role approval field.
     */
    public function toggleRoleApproval(int $bienBanId, string $role): void
    {
        $record = (array)DB::table('table_lopsh_hoplop')->where('id', $bienBanId)->first();

        $val = $record['xacnhan_' . $role] ? 0 : 1;
        DB::table('table_lopsh_hoplop')->where('id', $bienBanId)->update(['xacnhan_' . $role => $val]);
    }

    /**
     * Update meeting record.
     */
    public function updateBienBan(int $id, MeetingMinutesDTO $dto): void
    {
        DB::table('table_lopsh_hoplop')->where('id', '=', $id)->update($dto->toArray());
    }

    /**
     * Get lopsh id from a bienban id.
     */
    public function getLopshIdFromBienBan(int $bienBanId): int
    {
        $row = DB::table('table_lopsh_hoplop')->where('id', '=', $bienBanId)->first();

        return $row->lopsh;
    }

    /**
     * Insert de xuat noi dung.
     */
    public function insertNoidungDukien(MeetingMinutesDTO $dto): void
    {
        DB::table('table_gvcn_noidungdukien')->insert($dto->toArray());
    }

    /**
     * Update de xuat noi dung.
     */
    public function updateNoidungDukien(int $id, MeetingMinutesDTO $dto): void
    {
        DB::table('table_gvcn_noidungdukien')->where('id', $id)->update($dto->toArray());
    }

    /**
     * Get student by email.
     */
    public function getStudentByEmail(string $email)
    {
        return $this->sinhvienService->findByEmail($email);
    }
}
