<?php

namespace App\Handler\SV;

use App\Entity\Giangvien;
use App\Entity\Lopsinhhoat;
use App\Entity\Sinhvien;
use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Service\DanhGiaService;
use App\Service\DTAPIService;
use App\Service\ExcelService;
use App\Service\TieuChiService;
use Illuminate\Support\Facades\DB;

class CBLQuanLyHandler
{
    public function __construct(
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository,
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DanhGiaChiTiet_Repository $danhGiaChiTietRepository,
        private readonly DanhGiaService $danhGiaService,
        private readonly DTAPIService $daotaoAPI,
        private readonly TieuChiService $tieuChiService,
        private readonly ExcelService $excelService
    ) {
    }

    /**
     * Build class Excel conduct report payload for class monitors.
     *
     * @param mixed $lopHocId
     * @param mixed $dotDanhGiaParam
     *
     * @return array
     */
    public function getBaoCaoExcelTheoLopData(mixed $lopHocId, mixed $dotDanhGiaParam): array
    {
        $dotDanhGiaId = $dotDanhGiaParam ? $dotDanhGiaParam : $this->dotDanhGiaRepository->getHienHanh()->id;
        $lop = $this->getLopSinhHoat($lopHocId);

        if (empty($lop)) {
            abort(404, 'Không tìm thấy lớp học');
        }

        $dotDanhGia = $this->dotDanhGiaRepository->find($dotDanhGiaId);

        if (empty($dotDanhGia)) {
            abort(404, 'Không tìm thấy đợt đánh giá');
        }

        $hocky = $this->getHocKyByNamHocKey($dotDanhGia->HocKy_Id);
        $danhGias = $this->excelService->baoCaoExcelTheoLop($lop, $dotDanhGia, true);
        $gv = $this->getGiangVienShort($lop->gv_id);
        $lt = [
            'hodem' => '',
            'ten' => '',
        ];

        $loptruong = DB::table('table_lopsh_roles')
            ->where('lopsh_id', $lop->id)
            ->where('role_id', 1)
            ->first();

        if ($loptruong) {
            $lt = $this->getSinhVienShort($loptruong->sinhvien_id);
        }

        return [
            'danhGias' => $danhGias,
            'lop' => $lop,
            'gv' => $gv,
            'lt' => $lt,
            'dotDanhGia' => $dotDanhGia,
            'hocKy' => $hocky[0],
        ];
    }

    /**
     * Get class conduct statistics for class monitors.
     *
     * @param mixed $lop
     * @param mixed $dotDanhGiaParam
     * @param bool $gvDuyet
     *
     * @return mixed
     */
    public function getThongKeTheoLop(mixed $lop, mixed $dotDanhGiaParam, bool $gvDuyet): mixed
    {
        $hocKyId = $dotDanhGiaParam ? $dotDanhGiaParam : $this->dotDanhGiaRepository->getHienHanh()->id;

        return $this->danhGiaChiTietRepository->thongKeTheoDot($lop, $hocKyId, $gvDuyet)->first();
    }

    /**
     * Get evaluation list for monitor's homeroom class.
     *
     * @param mixed $email
     *
     * @return array
     */
    public function getDSDanhGiaByStudentEmail(mixed $email): array
    {
        $sv = $this->getSinhVienByEmailWithMasv($email);
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        $result = $this->dotDanhGiaRepository->getDSDanhGiaByLopAndHocKy($sv->lopsh_id, $dotDanhGia->id);

        return [
            'DotDanhGia_Id' => $dotDanhGia->id,
            'LopHoc_Id' => $sv->lopsh_id,
            'sinhViens' => $result,
        ];
    }

    /**
     * Get current evaluation criteria and score details for one student.
     *
     * @param mixed $studentId
     *
     * @return array
     */
    public function getSinhVienDotDanhGiaHienTai(mixed $studentId): array
    {
        $sv = $this->getSinhVienByIdShort($studentId);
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
            'hocKy' => $dotDanhGia,
            'tieuChi' => $newTieuChi,
            'sinhVien' => $sv,
            'danhGia' => $diem,
        ];
    }

    /**
     * Validate and store class monitor evaluation for one student.
     *
     * @param array $input
     * @param mixed $email
     * @param mixed $studentId
     *
     * @return array
     */
    public function submitCanBoLopDanhGia(array $input, mixed $email, mixed $studentId): array
    {
        $lt = $this->getSinhVienByEmailExtended($email);
        $sv = $this->getSinhVienByIdExtended($studentId);

        if (empty($lt)) {
            abort(403);
        }

        $isLopTruong = $this->checkIsLopTruong($lt->id);

        if (empty($isLopTruong)) {
            abort(403);
        }

        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        if ($dotDanhGia->Khoa) {
            abort(403, 'Đợt đánh giá đã đóng');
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
                'valid' => false,
                'errors' => $validate[1],
            ];
        }

        $this->danhGiaChiTietRepository->updateDanhGiaChiTiet($dotDanhGia->id, $sv->masv, [
            'CanBoLopDanhGia' => json_encode($validate[3]),
            'TongSoDiem' => $validate[2],
        ]);

        return [
            'valid' => true,
            'result' => $validate,
        ];
    }

    /**
     * Get homeroom class by ID.
     *
     * @param mixed $lopHocId
     *
     * @return mixed
     */
    public function getLopSinhHoat(mixed $lopHocId): mixed
    {
        return Lopsinhhoat::query()->where('id', $lopHocId)->first();
    }

    /**
     * Get academic semester by key.
     *
     * @param mixed $namHocKey
     *
     * @return array
     */
    public function getHocKyByNamHocKey(mixed $namHocKey): array
    {
        return DB::select('select nambatdau, namketthuc, hocky from table_namhoc_hocky where namhoc_key = ?', [$namHocKey]);
    }

    /**
     * Get short teacher info.
     *
     * @param mixed $gvId
     *
     * @return mixed
     */
    public function getGiangVienShort(mixed $gvId): mixed
    {
        return Giangvien::query()->where('id', $gvId)->select('hodem', 'ten', 'chucdanh')->first();
    }

    /**
     * Get short student info.
     *
     * @param mixed $ltsId
     *
     * @return mixed
     */
    public function getSinhVienShort(mixed $ltsId): mixed
    {
        return Sinhvien::query()->where('id', $ltsId)->select('hodem', 'ten')->first();
    }

    /**
     * Get student class and code by email.
     *
     * @param mixed $email
     *
     * @return mixed
     */
    public function getSinhVienByEmailWithMasv(mixed $email): mixed
    {
        return Sinhvien::query()->select('lopsh_id', 'masv')->where('email', $email)->first();
    }

    /**
     * Get short student info by ID.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function getSinhVienByIdShort(mixed $id): mixed
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'masv')->where('id', $id)->first();
    }

    /**
     * Get extended student info by email.
     *
     * @param mixed $email
     *
     * @return mixed
     */
    public function getSinhVienByEmailExtended(mixed $email): mixed
    {
        return Sinhvien::query()->select('lopsh_id', 'masv', 'id')->where('email', $email)->first();
    }

    /**
     * Get extended student info by ID.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function getSinhVienByIdExtended(mixed $id): mixed
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'masv', 'lopsh_id')->where('id', $id)->first();
    }

    /**
     * Check whether student holds class president or vice-president role.
     *
     * @param mixed $ltId
     *
     * @return mixed
     */
    public function checkIsLopTruong(mixed $ltId): mixed
    {
        return DB::table('table_lopsh_roles')
            ->where('sinhvien_id', $ltId)
            ->whereIn('role_id', [1, 2])
            ->first();
    }

    /**
     * Check whether student holds youth union committee role.
     *
     * @param mixed $ttSvId
     *
     * @return mixed
     */
    public function checkIsBiThu(mixed $ttSvId): mixed
    {
        return DB::table('table_lopsh_roles')
            ->where('sinhvien_id', $ttSvId)
            ->whereIn('role_id', [3, 4, 5])
            ->first();
    }

    /**
     * Get student summary for index page.
     *
     * @param mixed $email
     *
     * @return mixed
     */
    public function getSinhVienByEmailForIndex(mixed $email): mixed
    {
        return Sinhvien::query()->select('id', 'hodem', 'ten', 'masv')->where('email', $email)->first();
    }
}
