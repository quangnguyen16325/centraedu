<?php

namespace App\Handler\GVCN;

use App\Entity\DM_DotDanhGia;
use App\Entity\Lopsinhhoat;
use App\Repository\DanhGiaChiTiet\DanhGiaChiTiet_Repository;
use App\Repository\DM_DotDanhGia\DM_DotDanhGia_Repository;
use App\Repository\DM_LopHoc\DM_LopHoc_Repository;
use App\Repository\DM_MauTieuChi\DM_MauTieuChi_Repository;
use App\Service\DanhGiaService;
use App\Service\DTAPIService;
use App\Service\GiangvienService;
use App\Service\SinhvienService;
use App\Service\TieuChiService;
use Illuminate\Support\Facades\DB;

class GVHandler
{
    public function __construct(
        private readonly SinhvienService $sinhvienService,
        private readonly GiangvienService $giangvienService,
        private readonly DM_MauTieuChi_Repository $mauTieuChiRepository,
        private readonly DM_DotDanhGia_Repository $dotDanhGiaRepository,
        private readonly DanhGiaService $danhGiaService,
        private readonly DTAPIService $daotaoAPI,
        private readonly TieuChiService $tieuChiService,
        private readonly DM_LopHoc_Repository $lopHocRepository,
        private readonly DanhGiaChiTiet_Repository $danhGiaChiTietRepository
    ) {
    }

    /**
     * Find teacher record by email.
     *
     * @param mixed $email
     *
     * @return mixed
     */
    public function getGiangVienByEmail(mixed $email): mixed
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get homeroom classes assigned to a teacher.
     *
     * @param mixed $email
     *
     * @return mixed
     */
    public function getLopHocByTeacherEmail(mixed $email): mixed
    {
        $ttGv = $this->getGiangVienByEmail($email);

        return $this->lopHocRepository->getLopHocOfGV($ttGv->id);
    }

    /**
     * Get conduct score list for one class in active evaluation period.
     *
     * @param mixed $idLop
     *
     * @return array
     */
    public function getDanhSachDiemRenLuyenLop(mixed $idLop): array
    {
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia) || empty($dotDanhGia->hocKy)) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        return $this->dotDanhGiaRepository->getDSDanhGiaByLopAndHocKy($idLop, $dotDanhGia->id);
    }

    /**
     * Get all homeroom classes ordered by sort index.
     *
     * @return array
     */
    public function getAllLopSinhHoat(): array
    {
        return Lopsinhhoat::query()->select('id', 'tenlop', 'ghichu')->orderBy('stt')->get()->toArray();
    }

    /**
     * Find student record by ID.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function getSinhVienById(mixed $id): mixed
    {
        return $this->sinhvienService->findById($id);
    }

    /**
     * Get current evaluation details for one student under homeroom teacher scope.
     *
     * @param mixed $studentId
     * @param mixed $teacherLopHocId
     *
     * @return array
     */
    public function getDotDanhGiaHienTaiForStudent(mixed $studentId, mixed $teacherLopHocId): array
    {
        $dotDanhGia = $this->dotDanhGiaRepository->getHienHanh();
        $sv = $this->getSinhVienById($studentId);

        if (empty($sv) || $sv->LopHoc_Id != $teacherLopHocId) {
            abort(404, 'Không tìm thấy sinh viên');
        }

        $hocKy = $this->dotDanhGiaRepository->find($dotDanhGia->id);

        if (empty($hocKy) || !$hocKy->PhatHanh) {
            abort(404, 'Đợt đánh giá chưa sẵn sàng, mời bạn chuyển sang học kỳ khác');
        }

        $tieuChiCT = $this->mauTieuChiRepository->getTieuChiChiTietOfMau($hocKy->mauTieuChi->id);
        $diem = $this->danhGiaChiTietRepository->getDiemSV($hocKy->id, $sv->MaSV);
        $diemHocTap = $this->daotaoAPI->getDiemSV($hocKy->idDaoTao, $hocKy->TenHocKy, $sv->MaSV);
        $newTieuChi = $this->danhGiaService->mergeTieuChiAndDanhGia(
            $tieuChiCT,
            $diem,
            $this->tieuChiService->diemHocTap($diemHocTap)
        );

        return [
            'hocKy' => $hocKy,
            'tieuChi' => $newTieuChi,
            'sinhVien' => $sv,
            'danhGia' => $diem,
        ];
    }

    /**
     * Save teacher remark on a student evaluation.
     *
     * @param mixed $id
     * @param string $nhanXet
     *
     * @return mixed
     */
    public function saveTeacherNhanXet(mixed $id, string $nhanXet): mixed
    {
        $danhGia = $this->danhGiaChiTietRepository->find($id, ['dotDanhGia', 'sinhVien']);

        if (empty($danhGia)) {
            abort(404, 'Đánh giá không tồn tại');
        }

        return $this->danhGiaService->saveNhanXet($id, $nhanXet, 'GiangVienNhanXet');
    }

    /**
     * Toggle teacher approval on a student evaluation.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function toggleTeacherDuyet(mixed $id): mixed
    {
        $danhGia = $this->danhGiaChiTietRepository->find($id);

        if (empty($danhGia)) {
            abort(404, 'Đánh giá không tồn tại');
        }

        if (empty($danhGia->CanBoLopDanhGia)) {
            abort(403, 'Cán bộ lớp chưa đánh giá');
        }

        return $danhGia->GiangVienDuyet
            ? $this->danhGiaService->saveBoDuyet($id, 'GiangVienDuyet')
            : $this->danhGiaService->saveDuyet($id, 'GiangVienDuyet');
    }

    /**
     * Get aggregated conduct scores across faculties for a period.
     *
     * @param string $email
     * @param mixed $khoaParam
     * @param mixed $dotDanhGiaParam
     *
     * @return array
     */
    public function getDiemAllKhoaData(string $email, mixed $khoaParam, mixed $dotDanhGiaParam): array
    {
        $ttGv = $this->getGiangVienByEmail($email);
        $khoaId = $khoaParam ? $khoaParam : -1;
        $khoaCond = $khoaParam ? '=' : '>';

        $dotDanhGia = $dotDanhGiaParam
            ? $this->getDotDanhGiaById($dotDanhGiaParam)
            : $this->dotDanhGiaRepository->getHienHanh();

        if (empty($dotDanhGia)) {
            abort(404, 'Không tồn tại');
        }

        $kq = $this->getDanhGiaChiTietByKhoaAndHocKy($khoaCond, $khoaId, $dotDanhGia->id);
        $khoa = $this->getKhoaWithTruongKhoa($khoaCond, $khoaId);

        return [
            'dataAll' => $kq,
            'dataKhoa' => $khoa,
            'dataHocKy' => $dotDanhGia->hocKy,
            'dataGV' => $ttGv,
        ];
    }

    /**
     * Get detailed approved conduct scores by faculty and evaluation period.
     *
     * @param string $khoaCond
     * @param mixed $khoaId
     * @param mixed $hocKyId
     *
     * @return mixed
     */
    public function getDanhGiaChiTietByKhoaAndHocKy(string $khoaCond, mixed $khoaId, mixed $hocKyId): mixed
    {
        return DB::table('table_drl_danhgiachitiet')
            ->select('table_drl_danhgiachitiet.TongSoDiem as diem', 'table_sinhvien.masv as masv', 'table_sinhvien.hodem as hodem', 'table_sinhvien.ten as ten', 'table_lopsh.tenlop as tenlop', 'table_lopsh.khoa_id as khoa_id')
            ->join('table_sinhvien', 'table_drl_danhgiachitiet.MaSV', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->where('table_lopsh.khoa_id', $khoaCond, $khoaId)
            ->where('HocKy_Id', $hocKyId)
            ->where('GiangVienDuyet', 1)
            ->orderBy('table_lopsh.tenlop')
            ->orderBy('table_sinhvien.masv')
            ->get();
    }

    /**
     * Get faculties joined with dean info.
     *
     * @param string $khoaCond
     * @param mixed $khoaId
     *
     * @return mixed
     */
    public function getKhoaWithTruongKhoa(string $khoaCond, mixed $khoaId): mixed
    {
        return DB::table('table_khoa')
            ->select('table_khoa.id as id', 'table_khoa.tenKhoa as tenKhoa', 'table_giangvien.hodem as hodem', 'table_giangvien.ten as ten', 'table_giangvien.chucdanh as chucdanh')
            ->join('table_giangvien', 'table_khoa.id_truongkhoa', '=', 'table_giangvien.id')
            ->where('table_khoa.id', $khoaCond, $khoaId)
            ->get();
    }

    /**
     * Get all evaluation periods joined with semester details.
     *
     * @return mixed
     */
    public function getAllDotDanhGia(): mixed
    {
        return DM_DotDanhGia::query()
            ->select('table_drl_dm_dotdanhgia.id as id', 'table_namhoc_hocky.hocky as hocky', 'table_namhoc_hocky.nambatdau as nambatdau', 'table_namhoc_hocky.namketthuc as namketthuc', 'table_drl_dm_dotdanhgia.HienHanh as hienhanh')
            ->join('table_namhoc_hocky', 'table_namhoc_hocky.namhoc_key', '=', 'table_drl_dm_dotdanhgia.HocKy_Id')
            ->get();
    }

    /**
     * Get basic faculty list.
     *
     * @return mixed
     */
    public function getAllKhoaBasic(): mixed
    {
        return DB::table('table_khoa')
            ->select('id', 'tenKhoa')
            ->get();
    }

    /**
     * Find one evaluation period with semester relation.
     *
     * @param mixed $id
     *
     * @return mixed
     */
    public function getDotDanhGiaById(mixed $id): mixed
    {
        return DM_DotDanhGia::query()->where('id', $id)->with('hocKy')->first();
    }
}
