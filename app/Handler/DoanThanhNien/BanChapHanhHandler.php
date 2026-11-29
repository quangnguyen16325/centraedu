<?php

namespace App\Handler\DoanThanhNien;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Lopsinhhoat;
use App\Service\GiangvienService;
use App\DTO\DoanThanhNien\YouthUnionCommitteeDTO;

class BanChapHanhHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get teacher info by email
     */
    public function getGiangVienByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get lop sinh hoat by id
     */
    public function getLopSinhHoatById(int $id)
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu', 'loptruong_id', 'bithu_id', 'gv_id')
            ->where('id', $id)
            ->first();
    }

    /**
     * Get current academic year
     */
    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')
            ->where('hienhanh', 1)
            ->first();
    }

    /**
     * Get student list with attendance for a class
     */
    public function getDsSvBanChapHanh(int $lopshId)
    {
        return DB::table('table_sinhvien')
            ->where('table_sinhvien.lopsh_id', $lopshId)
            ->leftJoin('table_diemdanh', 'table_diemdanh.masv', '=', 'table_sinhvien.masv')
            ->leftJoin('table_sinhvien_chitiet', 'table_sinhvien_chitiet.masv', '=', 'table_sinhvien.masv')
            ->groupBy('table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten')
            ->orderByRaw('table_sinhvien.ten ASC, table_sinhvien.hodem ASC, table_sinhvien.masv ASC')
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
     * Update bi thu (deputy class leader) for a class
     */
    public function updateBithu(YouthUnionCommitteeDTO $dto): void
    {
        DB::transaction(function () use ($dto) {
            // Delete existing Youth Union roles for this class (3: Bí thư, 4: Phó bí thư, 5: UV BCH)
            DB::table('table_lopsh_roles')
                ->where('lopsh_id', $dto->id)
                ->whereIn('role_id', [3, 4, 5])
                ->delete();

            // Parse legacy string e.g. _123_456_789_
            $ids = array_filter(explode('_', $dto->idbithu));
            $roleIds = [3, 4, 5];

            foreach ($ids as $index => $id) {
                if (isset($roleIds[$index])) {
                    DB::table('table_lopsh_roles')->insert([
                        'lopsh_id' => $dto->id,
                        'sinhvien_id' => $id,
                        'role_id' => $roleIds[$index],
                    ]);
                }
            }

            // Keep legacy update for transition
            DB::update('UPDATE table_lopsh SET bithu_id = ? WHERE id = ?', [$dto->idbithu, $dto->id]);
        });
    }
}
