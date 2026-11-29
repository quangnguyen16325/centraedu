<?php

namespace App\Handler\SV;

use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Service\DanhGiaService;
use App\Service\DTAPIService;
use App\Service\SinhvienService;
use App\Service\TieuChiService;
use Illuminate\Support\Facades\DB;

class DanhGiaHandler
{
    public function __construct(
        private readonly SinhvienService $sinhvienService,
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository,
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DanhGiaChiTiet_Repository $danhGiaChiTietRepository,
        private readonly DanhGiaService $danhGiaService,
        private readonly DTAPIService $daotaoAPI,
        private readonly TieuChiService $tieuChiService
    ) {
    }

    /**
     * Get student by email.
     *
     * @param string $email
     *
     * @return mixed
     */
    public function getStudentByEmail(string $email): mixed
    {
        return $this->sinhvienService->findByEmail($email);
    }

    /**
     * Check if student is a class leader.
     *
     * @param int $studentId
     *
     * @return mixed
     */
    public function checkIsLopTruong(int $studentId): mixed
    {
        return DB::table('table_lopsh_roles')
            ->where('sinhvien_id', $studentId)
            ->whereIn('role_id', [1, 2])
            ->first();
    }

    /**
     * Submit student self-evaluation for active period.
     *
     * @param string $email
     * @param array $input
     *
     * @return array
     */
    public function submitStudentEvaluation(string $email, array $input): array
    {
        $sv = $this->getStudentByEmail($email);
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        if ($dotDanhGia->Khoa) {
            abort(403, 'Đợt đánh giá đã đóng');
        }

        $diemSV = $this->danhGiaChiTietRepository->getDanhGiaSV($dotDanhGia->id, $sv->masv);

        if (!empty($diemSV) && $diemSV->GiangVienDuyet) {
            return [
                'status' => 403,
                'body' => ['message' => 'Giảng viên đã duyệt'],
            ];
        }

        $tieuChiCT = $this->mauTieuChiRepository->getTieuChiChiTietOfMau($dotDanhGia->MauTieuChi_Id, false);
        $diemHocTap = $this->daotaoAPI->getDiemSV($dotDanhGia->hocKy->id, $dotDanhGia->hocKy->hocky, $sv->masv);
        $validate = $this->danhGiaService->validateDanhGia(
            $input,
            $tieuChiCT,
            $this->tieuChiService->diemHocTap($diemHocTap)
        );

        if (!$validate[0]) {
            return [
                'status' => 422,
                'body' => $validate[1],
            ];
        }

        $this->danhGiaChiTietRepository->updateDanhGiaChiTiet($dotDanhGia->id, $sv->masv, [
            'SinhVienDanhGia' => json_encode($validate[3]),
            'TongSoDiemSinhVien' => $validate[2],
        ]);

        return [
            'status' => 200,
            'result' => $validate,
        ];
    }

    /**
     * Get active evaluation criteria and scores for current student.
     *
     * @param string $email
     *
     * @return array
     */
    public function getDotDanhGiaHienTaiForStudentEmail(string $email): array
    {
        $sv = $this->getStudentByEmail($email);
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        $tieuChiCT = $this->mauTieuChiRepository->getTieuChiChiTietOfMau($dotDanhGia->MauTieuChi_Id);
        $diem = $this->danhGiaChiTietRepository->getDiemSV($dotDanhGia->id, $sv->masv);
        $diemHocTap = $this->daotaoAPI->getDiemSV($dotDanhGia->hocKy->id, $dotDanhGia->hocKy->hocky, $sv->masv);
        $newTieuChi = $this->danhGiaService->mergeTieuChiAndDanhGia(
            $tieuChiCT,
            $diem,
            $this->tieuChiService->diemHocTap($diemHocTap)
        );

        return [
            'dotDanhGia' => $dotDanhGia,
            'tieuChi' => $newTieuChi,
            'danhGia' => $diem,
        ];
    }
}
