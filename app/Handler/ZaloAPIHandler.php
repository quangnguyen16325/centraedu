<?php

namespace App\Handler;

use Illuminate\Support\Facades\DB;
use App\DTO\Zalo\ZaloConnectDTO;

class ZaloAPIHandler
{
    /**
     * Find student by phone number (join sinhvien + chitiet).
     *
     * @param int|string $phone
     * @return object|null
     */
    public function findStudentByPhone($phone)
    {
        return DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->where('table_sinhvien_chitiet.dienthoai', $phone)
            ->first();
    }

    /**
     * Find Zalo connect record by masv.
     *
     * @param string $masv
     * @return object|null
     */
    public function findZaloConnect($masv)
    {
        return DB::table('table_zalo_connect')->where('masv', $masv)->first();
    }

    /**
     * Update Zalo connect with new zalo ID.
     *
     * @param string $masv
     * @param string $zaloId
     * @return int
     */
    public function updateZaloConnect($masv, $zaloId)
    {
        return DB::table('table_zalo_connect')
            ->where('masv', $masv)
            ->update([
                'zalo_id_sinhvien' => $zaloId,
                'updated_at' => now(),
            ]);
    }

    /**
     * Create a new Zalo connect record.
     *
     * @param string $masv
     * @param string $zaloId
     * @return bool
     */
    public function createZaloConnect($masv, $zaloId)
    {
        return DB::table('table_zalo_connect')->insert([
            'masv' => $masv,
            'zalo_id_sinhvien' => $zaloId,
            'created_at' => now(),
        ]);
    }

    /**
     * Upsert Zalo connect — update if exists, insert if not.
     *
     * @param ZaloConnectDTO $dto
     * @return void
     */
    public function upsertZaloConnect(ZaloConnectDTO $dto)
    {
        $existing = $this->findZaloConnect($dto->masv);

        if ($existing) {
            $this->updateZaloConnect($dto->masv, $dto->zaloId);
        } else {
            $this->createZaloConnect($dto->masv, $dto->zaloId);
        }
    }

    /**
     * Find Zalo connect by zalo_id_sinhvien.
     *
     * @param string $zaloId
     * @return object|null
     */
    public function findZaloConnectByZaloId($zaloId)
    {
        return DB::table('table_zalo_connect')->where('zalo_id_sinhvien', $zaloId)->first();
    }
}
