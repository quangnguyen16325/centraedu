<?php

namespace App\Handler\SV;

use App\Entity\Maudon;
use App\Entity\DonTu;
use App\Entity\DonTuChiTiet;
use App\Entity\DonTuLog;
use App\Entity\NamhocHocky;
use App\Entity\MaudonChiTiet;
use Illuminate\Support\Facades\DB;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;

class SvDonTuHandler
{
    /**
     * Get petition templates by department
     *
     * @param int $donviId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPetitionTemplatesByDepartment($donviId)
    {
        return Maudon::query()->where('donvi_id', $donviId)->get();
    }

    /**
     * Standardize academic year and semester retrieval.
     *
     * @param AcademicContextDTO|null $dto
     * @return array ['id' => int, 'hocky' => int]
     */
    public function applySessionOverrides(?AcademicContextDTO $dto = null): array
    {
        $nhHienhanh = NamHocHelper::getPreferredNamHoc();
        $namhocId = $nhHienhanh->id ?? 1;
        $hocky = $nhHienhanh->hocky ?? 1;

        if ($dto) {
            if ($dto->academicYearId) {
                $namhocId = (int)$dto->academicYearId;
            }
            if ($dto->semester) {
                $hocky = (int)$dto->semester;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky];
    }

    /**
     * Get petition template by ID
     *
     * @param int $maudonId
     * @return Maudon|null
     */
    public function getPetitionTemplate($maudonId)
    {
        return Maudon::query()->find($maudonId);
    }

    /**
     * Get current semester info
     *
     * @return NamhocHocky|null
     */
    public function getCurrentSemester()
    {
        return NamhocHocky::query()->where('hienhanh', 1)->first();
    }

    /**
     * Insert petition and return ID
     *
     * @param array $data
     * @return string
     */
    public function insertPetition($data)
    {
        return DonTu::query()->create($data)->id;
    }

    /**
     * Insert petition details and return ID
     *
     * @param array $data
     * @return int
     */
    public function insertPetitionDetails($data)
    {
        return DonTuChiTiet::query()->insertGetId($data);
    }

    /**
     * Get submitted petitions by student
     *
     * @param string $masv
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSubmittedPetitions($masv)
    {
        return DonTu::query()->join('table_maudon', 'table_don.maudon_id', '=', 'table_maudon.id')
            ->join('table_don_trangthai', 'table_don.trangthai', '=', 'table_don_trangthai.id')
            ->where('masv', $masv)
            ->select('table_don.*', 'table_maudon.tenmaudon', 'table_maudon.loai_id', 'table_don_trangthai.tentrangthai')
            ->get();
    }

    /**
     * Get petition details
     *
     * @param string $donId
     * @return object|null
     */
    public function getPetitionDetails($donId)
    {
        return DonTu::query()->join('table_maudon', 'table_don.maudon_id', '=', 'table_maudon.id')
            ->join('table_donvi_phongban', 'table_maudon.donvi_id', '=', 'table_donvi_phongban.id')
            ->where('table_don.id', $donId)
            ->first();
    }

    /**
     * Get current processing department
     *
     * @param string $donId
     * @return string|null
     */
    public function getCurrentDepartment($donId)
    {
        $result = DonTu::query()->join('table_donvi_phongban', 'table_don.phongban_xuly', '=', 'table_donvi_phongban.id')
            ->where('table_don.id', $donId)
            ->first();

        return $result ? $result->tenphongkhoa : null;
    }

    /**
     * Get petition timeline
     *
     * @param string $donId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getPetitionTimeline($donId)
    {
        return DonTuLog::query()->where('don_id', $donId)
            ->where('an', '<>', '1')
            ->orderBy('thoigian', 'DESC')
            ->get();
    }

    /**
     * Get field details with petition data
     *
     * @param int $fieldId
     * @param string $donId
     * @return object|null
     */
    public function getFieldWithPetitionData($fieldId, $donId)
    {
        return MaudonChiTiet::query()->join('table_don_chitiet', 'table_maudon_chitiet.id', '=', 'table_don_chitiet.truong_id')
            ->where('table_maudon_chitiet.id', $fieldId)
            ->where('table_don_chitiet.don_id', $donId)
            ->first();
    }

    /**
     * Get field details only
     *
     * @param int $fieldId
     * @return MaudonChiTiet|null
     */
    public function getFieldDetails($fieldId)
    {
        return MaudonChiTiet::query()->find($fieldId);
    }

    /**
     * Get petition for update
     *
     * @param string $donId
     * @return object|null
     */
    public function getPetitionForUpdate($donId)
    {
        return DonTu::query()->from('table_don as don')
            ->join('table_maudon as mau', 'don.maudon_id', '=', 'mau.id')
            ->join('table_donvi_phongban as pb', 'mau.donvi_id', '=', 'pb.id')
            ->where('don.id', $donId)
            ->select('don.*', 'pb.tenphongkhoa')
            ->first();
    }

    /**
     * Get active petition details
     *
     * @param string $donId
     * @return DonTuChiTiet|null
     */
    public function getActivePetitionDetails($donId)
    {
        return DonTuChiTiet::query()->where('don_id', $donId)
            ->where('trangthai', 1)
            ->first();
    }

    /**
     * Get field with type info
     *
     * @param int $fieldId
     * @return object|null
     */
    public function getFieldWithType($fieldId)
    {
        return MaudonChiTiet::query()->join('table_maudon_loai', 'table_maudon_chitiet.loai_id', '=', 'table_maudon_loai.loai_id')
            ->where('table_maudon_chitiet.id', $fieldId)
            ->first();
    }

    /**
     * Get field with petition data for update
     *
     * @param int $fieldId
     * @param string $donId
     * @return object|null
     */
    public function getFieldWithPetitionDataForUpdate($fieldId, $donId)
    {
        return MaudonChiTiet::query()->join('table_maudon_loai', 'table_maudon_chitiet.loai_id', '=', 'table_maudon_loai.loai_id')
            ->join('table_don_chitiet', 'table_maudon_chitiet.id', '=', 'table_don_chitiet.truong_id')
            ->where('table_maudon_chitiet.id', $fieldId)
            ->where('table_don_chitiet.don_id', $donId)
            ->first();
    }

    /**
     * Update petition
     *
     * @param string $donId
     * @param array $data
     * @return int
     */
    public function updatePetition($donId, $data)
    {
        return DonTu::query()->where('id', $donId)->update($data);
    }

    /**
     * Disable all old petition detail records
     *
     * @param string $donId
     * @return int
     */
    public function disableOldPetitionDetails($donId)
    {
        return DonTuChiTiet::query()->where('don_id', $donId)->update(['enable' => 0]);
    }

    /**
     * Insert new petition details
     *
     * @param array $data
     * @return bool
     */
    public function insertNewPetitionDetails($data)
    {
        return DonTuChiTiet::query()->insert($data);
    }

    /**
     * Nộp đơn với transaction: tạo đơn + chi tiết đơn
     * Trả về ['success' => bool, 'insertId' => int|string|null]
     */
    public function nopDonWithTransaction(array $thongtindon, array $chitietdon): array
    {
        DB::beginTransaction();
        $insertId = $this->insertPetition($thongtindon);

        if ($insertId) {
            $chitietdon['don_id'] = $insertId;
            $insertChitiet = $this->insertPetitionDetails($chitietdon);

            if ($insertChitiet) {
                DB::commit();

                return ['success' => true, 'insertId' => $insertId];
            }
        }

        DB::rollBack();

        return ['success' => false, 'insertId' => null];
    }

    /**
     * Cập nhật đơn với transaction: update đơn + vô hiệu hóa cũ + tạo chi tiết mới
     * Trả về bool
     */
    public function capNhatDonWithTransaction(string $donId, array $thongtindon, array $chitietdon): bool
    {
        DB::beginTransaction();
        $update = $this->updatePetition($donId, $thongtindon);

        if ($update) {
            $don = $this->getPetitionForUpdate($donId);
            $disabledAllOldrecord = $this->disableOldPetitionDetails($don->id);
            $updateChitiet = $this->insertNewPetitionDetails($chitietdon);

            if ($disabledAllOldrecord && $updateChitiet) {
                DB::commit();

                return true;
            }
        }

        DB::rollBack();

        return false;
    }
}
