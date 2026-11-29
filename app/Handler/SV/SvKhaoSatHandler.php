<?php

namespace App\Handler\SV;

use App\Entity\Maukhaosat;
use App\Entity\CauhoiKhaosat;
use App\Entity\TraloiKhaosat;
use App\Entity\KhaoSatMauTraloi;
use App\Entity\NamhocHocky;
use App\Service\SinhvienService;
use Illuminate\Support\Facades\DB;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;

class SvKhaoSatHandler
{
    private SinhvienService $sinhvienService;

    public function __construct(SinhvienService $sinhvienService)
    {
        $this->sinhvienService = $sinhvienService;
    }

    /**
     * Get student by email
     *
     * @param string $email
     * @return \App\Entity\Sinhvien|null
     */
    public function getStudentByEmail($email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    /**
     * Get survey template by slug
     *
     * @param string $slug
     * @return Maukhaosat|null
     */
    public function getSurveyBySlug($slug)
    {
        return Maukhaosat::query()->where('slug', $slug)->first();
    }

    /**
     * Get survey questions by template ID
     *
     * @param int $mauId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getSurveyQuestions($mauId)
    {
        return CauhoiKhaosat::query()->where('mau_id', $mauId)
            ->where('trangthai', 1)
            ->get();
    }

    /**
     * Get student's survey response
     *
     * @param int $mauId
     * @param string $masv
     * @return TraloiKhaosat|null
     */
    public function getStudentResponse($mauId, $masv)
    {
        return TraloiKhaosat::query()->where('mau_id', $mauId)
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Get answer options for question
     *
     * @param int $mauId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getAnswerOptions($mauId)
    {
        return KhaoSatMauTraloi::query()->where('mau_id', $mauId)
            ->select('dapan', 'id')
            ->get();
    }

    /**
     * Standardize academic year and semester retrieval.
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
     * Get current semester
     *
     * @return NamhocHocky|null
     * @deprecated Use applySessionOverrides instead
     */
    public function getCurrentSemester()
    {
        return NamhocHocky::query()->where('hienhanh', 1)->first();
    }

    /**
     * Check if answer option exists
     *
     * @param int $id
     * @return KhaoSatMauTraloi|null
     */
    public function checkAnswerOption($id)
    {
        return KhaoSatMauTraloi::query()->find($id);
    }

    /**
     * Update survey response
     *
     * @param int $id
     * @param array $data
     * @return int
     */
    public function updateResponse($id, $data)
    {
        return TraloiKhaosat::query()->where('id', $id)->update($data);
    }

    /**
     * Insert survey response
     *
     * @param array $data
     * @return bool
     */
    public function insertResponse($data)
    {
        return TraloiKhaosat::query()->insert($data);
    }

    /**
     * Get survey template by ID
     *
     * @param int $id
     * @return Maukhaosat|null
     */
    public function getSurveyById($id)
    {
        return Maukhaosat::query()->find($id);
    }

    /**
     * Submit survey response with DB transaction
     *
     * @param TraloiKhaosat|null $existingResponse existing response or null
     * @param array $data response data
     * @param int $mauId survey template ID
     * @return array ['success' => bool, 'mau' => Maukhaosat|null]
     */
    public function submitSurveyResponse($existingResponse, $data, $mauId)
    {
        DB::beginTransaction();

        $action = 1;

        if (null != $existingResponse) {
            $updateData = [
                'masv' => $data['masv'],
                'traloi' => $data['traloi'],
                'tuluan' => $data['tuluan'],
                'updated_at' => $data['updated_at'],
            ];
            $action = $this->updateResponse($existingResponse->id, $updateData);
        } else {
            $action = $this->insertResponse($data);
        }

        if ($action) {
            DB::commit();
            $mau = $this->getSurveyById($mauId);

            return ['success' => true, 'mau' => $mau];
        } else {
            DB::rollBack();

            return ['success' => false, 'mau' => null];
        }
    }
}
