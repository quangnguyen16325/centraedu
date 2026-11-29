<?php

namespace App\Handler\KhaoThi;

use App\Handler\BaseHandler;
use App\Entity\Namhoc;
use Illuminate\Support\Facades\DB;
use App\Entity\Donvi;
use App\Entity\Giangvien;
use App\Service\LophocphanService;
use App\Service\HocphanService;
use Illuminate\Support\Facades\Storage;

use App\Helpers\CacheHelper;
class NhanBangDiemHandler extends BaseHandler
{
    private LophocphanService $lophocphanService;
    private HocphanService $hocphanService;

    public function __construct(LophocphanService $lophocphanService, HocphanService $hocphanService)
    {
        $this->lophocphanService = $lophocphanService;
        $this->hocphanService = $hocphanService;
    }

    public function getActiveAcademicYears(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->get()
            ->toArray();
    }

    public function getCurrentAcademicYear(?string $namhoc = null, ?string $hocky = null): object
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        if (null !== $namhoc && '' !== $namhoc) {
            if (isset($nhHienhanh)) { $nhHienhanh['id'] = $namhoc; }
        }

        if (null !== $hocky && '' !== $hocky) {
            if (isset($nhHienhanh)) { $nhHienhanh['hocky'] = $hocky; }
        }

        return $nhHienhanh;
    }

    public function getLopHpList(object $nhHienhanh, ?string $thu, ?string $sapxep): \Illuminate\Support\Collection
    {
        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.hocky', $nhHienhanh['hocky'] ?? null)
            ->where('table_lophocphan.namhoc', $nhHienhanh['id'] ?? null);

        if (null !== $thu && '' !== $thu) {
            $dsLophp = $dsLophp->where('table_lophocphan.thu', $thu);
        }

        if (null !== $sapxep && '' !== $sapxep) {
            if ('sapxep_hocphan' === $sapxep) {
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_giangvien' === $sapxep) {
                $dsLophp = $dsLophp->orderBy('id_gv', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_phong' === $sapxep) {
                $dsLophp = $dsLophp->orderBy('phong', 'ASC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            } elseif ('sapxep_ngaytao' === $sapxep) {
                $dsLophp = $dsLophp->orderBy('id', 'DESC');
                $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
            }
        } else {
            $dsLophp = $dsLophp->orderBy('tenlop', 'ASC');
        }

        return $dsLophp->select(
            'table_lophocphan.id',
            'table_giangvien.phone AS dienthoai',
            'khaothi_ghichu',
            'table_giangvien.email',
            'table_giangvien.id AS gv_id',
            'second.email AS email2',
            'second.id AS gv_id2',
            'table_lophocphan.id_hocphan AS hocphan_id',
            'table_lophocphan.lhp_id',
            'table_lophocphan.trangthai',
            'tenlop',
            'soluong',
            'tuan',
            'phong',
            'thu',
            'tiet',
            'table_lophocphan.ghichu',
            'table_giangvien.chucdanh',
            'table_giangvien.hodem',
            'table_giangvien.ten',
            'second.chucdanh AS chucdanh2',
            'second.hodem AS hodem2',
            'second.ten AS ten2'
        )->get();
    }

    public function getNhanBangDiemDetail(int $id, object $namhh): ?object
    {
        return DB::table('table_khaothi_nhanbangdiem')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_khaothi_nhanbangdiem.idlop')
            ->where('table_lophocphan.namhoc', $namhh->id)
            ->where('table_lophocphan.hocky', $namhh->hocky)
            ->where('table_khaothi_nhanbangdiem.idlop', $id)
            ->select('table_khaothi_nhanbangdiem.*', 'table_lophocphan.*')
            ->first();
    }

    public function getGiangVienEdit(int $id): ?object
    {
        return DB::table('table_giangvien')
            ->join('table_donvi', 'table_donvi.id', '=', 'table_giangvien.donvi_id')
            ->where('is_gv', 1)
            ->where('table_giangvien.id', $id)
            ->select('table_giangvien.id', 'hodem', 'ten', 'phone', 'chucdanh', 'table_giangvien.email', 'username', 'tendonvi', 'donvi_id')
            ->first();
    }

    public function getDanhSachDonVi(): array
    {
        return Donvi::query()->select('*')->get()->toArray();
    }

    public function updateGiangVien(int $id, array $data): void
    {
        $gv = Giangvien::query()->find($id);

        if ($gv) {
            $gv->hodem = $data['hodem'];
            $gv->ten = $data['ten'];
            $gv->username = $data['username'];
            $gv->phone = $data['phone'];
            $gv->chucdanh = $data['chucdanh'];
            $gv->email = $data['email'];
            $gv->donvi_id = $data['donvi'];
            $gv->save();
        }
    }

    public function getLopHpSummary(int $id): ?object
    {
        return $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_hocphan', 'namhoc', 'hocky']);
    }

    public function getSoTc(int $idHocPhan): ?object
    {
        return $this->hocphanService->findByIdFields($idHocPhan, ['soTC']);
    }

    public function getNhHienHanhForDiem(int $id): array
    {
        $nhHienhanh = DB::select('SELECT a.id, a.nambatdau, a.namketthuc, a.hocky, a.trangthai FROM table_namhoc_hocky AS a, table_lophocphan AS b WHERE a.id = b.namhoc AND a.hocky = b.hocky AND b.id=?', [$id]);
        $nhHienhanh = $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : [];

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) { $nhHienhanh['hocky'] = session()->get('hocky'); }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) { $nhHienhanh['id'] = session()->get('namhoc'); }
        }

        return $nhHienhanh;
    }

    public function getDsSvLopHocPhan(int $id, array $nhHienhanh): array
    {
        $trangthai = CacheHelper::get('config/hocphi_khoahethong.json');
        $thoigiankhoa = null;

        if (null != $trangthai) {
            $thoigiankhoa = strtotime($trangthai[0]->thoigiankhoa);
        }

        $dssvlhpQuery = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->groupBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten')
            ->orderBy('table_sinhvien.hodem')
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_svlophocphan.trangthai', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10');

        $dssvlhp = $dssvlhpQuery->get()->toArray();

        // DANH SACH CAC SINH VIEN DUOC GIAM HOC PHI
        $dsmiengiam = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_miengiam', 'table_hocphi_miengiam.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', '1')
            ->where('table_hocphi_miengiam.namhoc', ($nhHienhanh['id'] ?? null))
            ->where('table_hocphi_miengiam.hocky', ($nhHienhanh['hocky'] ?? null))
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai')
            ->distinct('masv')
            ->get()->toArray();

        // DANH SACH CAC SINH VIEN GIA HAN
        $dsmiengiahan = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_hocphi_giahan', 'table_hocphi_giahan.masv', '=', 'table_sinhvien.masv')
            ->leftjoin('table_hocphi', 'table_hocphi.masv', '=', 'table_svlophocphan.masv')
            ->where('table_svlophocphan.idlop', $id)
            ->where('table_svlophocphan.trangthai', '1')
            ->where('table_hocphi_giahan.namhoc', ($nhHienhanh['id'] ?? null))
            ->where('table_hocphi_giahan.hocky', ($nhHienhanh['hocky'] ?? null))
            ->orderBy('table_svlophocphan.masv')
            ->select('table_svlophocphan.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_sinhvien.ngaysinh', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_hocphi.trangthai')
            ->distinct('masv')
            ->get()->toArray();

        $arrayMasv = [];

        foreach ($dssvlhp as $ds) {
            $arrayMasv[] = $ds->masv;
        }

        $idslop = -1;

        foreach ($dsmiengiam as $item) {
            $idslop++;

            if (in_array($item->masv, $arrayMasv)) {
                unset($dsmiengiam[$idslop]);
                continue;
            }
        }

        $idslop = -1;

        foreach ($dsmiengiahan as $item) {
            $idslop++;

            if (in_array($item->masv, $arrayMasv)) {
                unset($dsmiengiahan[$idslop]);
                continue;
            }
        }

        $dssvlhp = array_merge($dssvlhp, $dsmiengiam);
        $dssvlhp = array_merge($dssvlhp, $dsmiengiahan);

        return $dssvlhp;
    }

    public function getTrongSo(int $id): \Illuminate\Support\Collection
    {
        return DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $id)
            ->where('table_trongso_lhp.trongso', '<>', '0')
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'tentrongso', 'table_trongso_lhp.id')
            ->get();
    }

    /**
     * Get current week number based on academic year start
     */
    public function getCurrentWeek(): int
    {
        return \App\Helpers\NamHocHelper::getCurrentWeek();
    }

    /**
     * Get course exclusion lists
     */
    public function getExclusionLists(): array
    {
        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();
        $gdtcValues = explode(',', $gdtc->values);
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();
        $doanValues = explode(',', $doan->values);

        return compact('gdtcValues', 'doanValues');
    }

    /**
     * Get weights map for a list of class IDs
     */
    public function getWeightsMap(array $classIds): array
    {
        $weights = DB::table('table_trongso_lhp')
            ->whereIn('id_lhp', $classIds)
            ->where('trongso', '<>', '0')
            ->get()
            ->groupBy('id_lhp');

        $map = [];

        foreach ($weights as $classId => $items) {
            $map[$classId] = $items->pluck('trongso')->toArray();
        }

        return $map;
    }
}
