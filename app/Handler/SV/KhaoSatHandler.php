<?php

namespace App\Handler\SV;

use App\Entity\CauhoiKhaosat;
use App\Entity\Giangvien;
use App\Entity\Hocphan;
use App\Entity\Lophocphan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Service\GiangvienService;
use App\Service\LophocphanService;
use App\Service\HocphanService;

class KhaoSatHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;
    private HocphanService $hocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService, HocphanService $hocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
        $this->hocphanService = $hocphanService;
    }

    /**
     * Get nam hoc list (trangthai = 0), ordered by nambatdau desc, id desc.
     */
    public function getNamHocList(): array
    {
        return DB::table('table_namhoc_hocky')
            ->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();
    }

    /**
     * Get hoc phan list filtered (excluding special IDs 33, 18, 8, 63, 50).
     */
    public function getHocPhanListFiltered()
    {
        return DB::table('table_hocphan')
            ->where('table_hocphan.id', '<>', 33)
            ->where('table_hocphan.id', '<>', 18)
            ->where('table_hocphan.id', '<>', 8)
            ->where('table_hocphan.id', '<>', 63)
            ->where('table_hocphan.id', '<>', 50)
            ->select(
                'table_hocphan.id',
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_hocphan.trangthai',
                'table_hocphan.trangthai AS dangky',
                'table_hocphan.trangthai AS hocky',
                'table_hocphan.trangthai AS namhoc'
            )
            ->get();
    }

    /**
     * Get all hoc phan (no exclusions).
     */
    public function getAllHocPhan()
    {
        return DB::table('table_hocphan')
            ->select(
                'table_hocphan.id',
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_hocphan.trangthai',
                'table_hocphan.trangthai AS dangky',
                'table_hocphan.trangthai AS hocky',
                'table_hocphan.trangthai AS namhoc'
            )
            ->get();
    }

    /**
     * Get hoc phan registered by masv (via svlophocphan, no lhp_id).
     */
    public function getHocPhanByMasv(string $masv)
    {
        return DB::table('table_hocphan')
            ->join('table_svlophocphan', 'table_svlophocphan.hocphan_id', '=', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(
                'table_hocphan.id',
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.hocky',
                'table_svlophocphan.namhoc'
            )
            ->get();
    }

    /**
     * Get khao sat chi tiet for masv (no dot filter).
     */
    public function getKhaoSatChitiet(string $masv)
    {
        return DB::table('table_khaosat_chitiet')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_khaosat_chitiet.hp_id')
            ->where('table_khaosat_chitiet.masv', $masv)
            ->select(
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_khaosat_chitiet.hp_id',
                'table_khaosat_chitiet.trangthai'
            )
            ->get();
    }

    /**
     * Get khao sat chi tiet with dot filter (for mo lop).
     */
    public function getKhaoSatChitietWithDot(string $masv, int $dot)
    {
        return DB::table('table_khaosat_chitiet')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_khaosat_chitiet.hp_id')
            ->join('table_khaosat', 'table_khaosat.id', '=', 'table_khaosat_chitiet.dot_id')
            ->where('table_khaosat_chitiet.masv', $masv)
            ->where('table_khaosat_chitiet.dot_id', $dot)
            ->select(
                'table_hocphan.mahocphan',
                'table_hocphan.tenhocphan',
                'table_hocphan.soTC',
                'table_khaosat_chitiet.hp_id',
                'table_khaosat_chitiet.trangthai',
                'table_khaosat.loaikhaosat'
            )
            ->get();
    }

    /**
     * Get nganh for a student via masv.
     */
    public function getNganh(string $masv)
    {
        return DB::table('table_nganh')
            ->join('table_sinhvien', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->where('table_sinhvien.masv', $masv)
            ->select('table_nganh.tennganh')
            ->get();
    }

    /**
     * Get the active khao sat (status=1) — first record, returns id.
     * @return object|null
     */
    public function getActiveKhaoSatId()
    {
        return DB::table('table_khaosat')
            ->where('table_khaosat.status', '1')
            ->select('table_khaosat.id')
            ->first();
    }

    /**
     * Get the full list of active khao sat (status=1).
     */
    public function getActiveKhaoSatList()
    {
        return DB::table('table_khaosat')
            ->select('table_khaosat.*')
            ->where('status', 1)
            ->get();
    }

    /**
     * Get all khao sat records (no filter).
     */
    public function getAllKhaoSat()
    {
        return DB::table('table_khaosat')
            ->select('table_khaosat.*')
            ->get();
    }

    /**
     * Get doan item by chi tiet ID.
     */
    public function getDoanItem(int $id)
    {
        return DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id)
            ->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.*')
            ->first();
    }

    /**
     * Get dang ky dot for a semester (loaidangky=2, status=1).
     */
    public function getDangKyDot(int $namhocId, int $hocky)
    {
        return DB::table('table_dangkytinchi_dot')
            ->where('namhoc', $namhocId)
            ->where('hocky', $hocky)
            ->where('loaidangky', 2)
            ->where('status', 1)
            ->select('*')
            ->first();
    }

    /**
     * Get chuyen nganh by id.
     */
    public function getChuyenNganh(int $id): array
    {
        return DB::select('SELECT * FROM table_nganh_chuyennganh WHERE id_nganh=?', [$id]);
    }

    /**
     * Get existing chuyen nganh registration for masv.
     */
    public function getDaCoChuyenNganh(string $masv): array
    {
        return DB::select('SELECT * FROM table_khaosat_chuyennganh WHERE masv=?', [$masv]);
    }

    /**
     * Insert chuyen nganh for masv.
     */
    public function insertChuyenNganh(int $id, string $masv): void
    {
        DB::update(
            'insert into table_khaosat_chuyennganh( id_chuyennganh,masv, thoigiandangky) VALUES(?,?,?)',
            [$id, $masv, Carbon::now()]
        );
    }

    /**
     * Update chuyen nganh for masv.
     */
    public function updateChuyenNganh(int $id, string $masv): void
    {
        DB::update(
            'update table_khaosat_chuyennganh SET id_chuyennganh = ?, thoigiandangky = ?  WHERE masv = ?',
            [$id, Carbon::now(), $masv]
        );
    }

    /**
     * Get diem (grade result) for masv via svlophocphan join.
     */
    public function getDiemByMasv(string $masv)
    {
        return DB::table('table_svlophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_svlophocphan.hocphan_id')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->where('table_svlophocphan.masv', $masv)
            ->orderBy('table_svlophocphan.namhoc')
            ->orderBy('table_svlophocphan.hocky')
            ->select(
                'table_lophocphan.lhp_id',
                'table_lophocphan.id_hocphan AS hocphan_id',
                'table_hocphan.tenhocphan',
                'table_hocphan.sotc',
                'table_svlophocphan.idlop',
                'table_svlophocphan.lanhoc',
                'table_svlophocphan.diem',
                'table_svlophocphan.diemt10',
                'table_svlophocphan.diemt4',
                'table_svlophocphan.diemchu',
                'table_svlophocphan.namhoc',
                'table_svlophocphan.hocky'
            )
            ->get();
    }

    /**
     * Count khaosat_hocphan records for masv + hocphan_id.
     */
    public function getKhaoSatHocPhanCount(string $masv, int $hocphanId): int
    {
        $result = DB::select(
            'SELECT COUNT(id) AS count FROM table_khaosat_hocphan WHERE masv = ? AND hocphan_id = ?',
            [$masv, $hocphanId]
        );

        return (int)($result[0]->count ?? 0);
    }

    /**
     * Update khaosat_hocphan level.
     */
    public function updateKhaoSatHocPhan(string $masv, int $hocphanId, string $value): void
    {
        DB::update(
            'update table_khaosat_hocphan SET level = ? , thoigiankhaosat = ?  WHERE masv = ? AND hocphan_id = ?',
            [$value, Carbon::now(), $masv, $hocphanId]
        );
    }

    /**
     * Insert khaosat_hocphan level.
     */
    public function insertKhaoSatHocPhan(string $masv, int $hocphanId, string $value): void
    {
        DB::update(
            'insert into table_khaosat_hocphan( hocphan_id, level, masv, thoigiankhaosat) VALUES(?,?,?, ?)',
            [$hocphanId, $value, $masv, Carbon::now()]
        );
    }

    /**
     * Update khaosat_hocphan ghichu.
     */
    public function updateKhaoSatHocPhanGhiChu(string $masv, int $hocphanId, string $ghichu): void
    {
        DB::update(
            'update table_khaosat_hocphan SET ghichu = ? , thoigiankhaosat = ?  WHERE masv = ? AND hocphan_id = ?',
            [$ghichu, Carbon::now(), $masv, $hocphanId]
        );
    }

    /**
     * Insert khaosat_hocphan ghichu.
     */
    public function insertKhaoSatHocPhanGhiChu(string $masv, int $hocphanId, string $ghichu): void
    {
        DB::update(
            'insert into table_khaosat_hocphan( hocphan_id, ghichu, masv, thoigiankhaosat) VALUES(?,?,?, ?)',
            [$hocphanId, $ghichu, $masv, Carbon::now()]
        );
    }

    /**
     * Get cauhoi khaosat (mau_id=6).
     */
    public function getCauhoiKhaosat(): array
    {
        return CauhoiKhaosat::query()->select('id', 'loai', 'cauhoi', 'namhoc', 'hocky', 'trangthai', 'mau_id')
            ->where('mau_id', 6)
            ->get()
            ->toArray();
    }

    /**
     * Get lophocphan by id (tenlop, id_hocphan, id_gv, namhoc, hocky).
     *
     * @return Lophocphan|null
     */
    public function getLophocphanById(int $id)
    {
        return $this->lophocphanService->findById($id, ['tenlop', 'id_hocphan', 'id_gv', 'namhoc', 'hocky']);
    }

    /**
     * Get lophocphan basic info by id (tenlop, id_hocphan, id_gv).
     *
     * @return Lophocphan|null
     */
    public function getLophocphanBasicById(int $id)
    {
        return $this->lophocphanService->findById($id, ['tenlop', 'id_hocphan', 'id_gv']);
    }

    /**
     * Get hocphan by id (mahocphan, soTC).
     *
     * @return Hocphan|null
     */
    public function getHocPhanById(int $id)
    {
        return $this->hocphanService->findByIdFields($id, ['mahocphan', 'soTC']);
    }

    /**
     * Get giang vien by id (hodem, ten, email, chucdanh).
     *
     * @return Giangvien|null
     */
    public function getGiangVienById(int $id)
    {
        return $this->giangvienService->findById($id, ['hodem', 'ten', 'email', 'chucdanh']);
    }

    /**
     * Get giang vien by id (id only, for postCauhoikhaosat).
     *
     * @return Giangvien|null
     */
    public function getGiangVienIdById(int $id)
    {
        return $this->giangvienService->findById($id, ['id']);
    }

    /**
     * Check khaosat register exists (masv=id, hp_id, dot_id).
     */
    public function checkKhaoSatExists(string $masv, int $hpId, int $dotId): bool
    {
        $result = DB::select(
            'SELECT * FROM table_khaosat_chitiet WHERE masv=? AND hp_id = ? AND dot_id = ?',
            [$masv, $hpId, $dotId]
        );

        return count($result) > 0;
    }

    /**
     * Add khaosat register.
     */
    public function addKhaoSatRegister(int $dotId, int $hpId, string $masv, ?string $nv): void
    {
        DB::update(
            'insert into table_khaosat_chitiet( dot_id, hp_id, masv, ngaydangky, nv) VALUES(?,?,?, ?,?)',
            [$dotId, $hpId, $masv, Carbon::now(), $nv]
        );
    }

    /**
     * Remove khaosat register.
     */
    public function removeKhaoSatRegister(int $hpId, string $masv, int $dotId): void
    {
        DB::update(
            'delete FROM table_khaosat_chitiet WHERE hp_id = ? AND masv = ? AND dot_id = ?',
            [$hpId, $masv, $dotId]
        );
    }

    /**
     * Update svlophocphan isdanhgia for postCauhoikhaosat.
     */
    public function getDaSVlhp(string $masv, int $idlop): void
    {
        DB::update(
            'update table_svlophocphan set isdanhgia = 1 where masv = ? and idlop = ?',
            [$masv, $idlop]
        );
    }

    /**
     * Check if masv has vieclam entry.
     */
    public function getDaCoVieclam(string $masv): array
    {
        return DB::select(
            'SELECT id FROM table_khaosat_vieclam WHERE namhoc=4 AND hocky= 2 AND masv=?',
            [$masv]
        );
    }

    /**
     * Insert vieclam record.
     */
    public function insertVieclam(
        string $masv,
        int $coviec,
        ?string $cau1,
        ?string $cau2,
        ?string $cau3,
        ?string $cau4,
        ?string $cau5,
        ?string $cau6,
        ?string $cau7,
        ?string $cau8,
        ?string $cau9
    ): void {
        DB::update(
            'insert into table_khaosat_vieclam( coviec, masv, namhoc, hocky, thoigiankhaosat, cau1, cau2, cau3, cau4, cau5, cau6, cau7, cau8, cau9) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?, ?)',
            [$coviec, $masv, 4, 2, Carbon::now(), $cau1, $cau2, $cau3, $cau4, $cau5, $cau6, $cau7, $cau8, $cau9]
        );
    }

    /**
     * Update vieclam record.
     */
    public function updateVieclam(
        string $masv,
        int $coviec,
        ?string $cau1,
        ?string $cau2,
        ?string $cau3,
        ?string $cau4,
        ?string $cau5,
        ?string $cau6,
        ?string $cau7,
        ?string $cau8,
        ?string $cau9
    ): void {
        DB::update(
            'update table_khaosat_vieclam SET  coviec = ?, thoigiankhaosat = ?, cau1 = ?, cau2 = ?, cau3 = ?, cau4 = ?, cau5 = ?, cau6 = ?, cau7 = ?, cau8 = ?, cau9 = ? WHERE masv = ? AND namhoc = ? AND hocky = ?',
            [$coviec, Carbon::now(), $cau1, $cau2, $cau3, $cau4, $cau5, $cau6, $cau7, $cau8, $cau9, $masv, 4, 2]
        );
    }

    /**
     * Process list of hoc phan to add status and registration info.
     */
    public function processHocPhanList($dsLophp, $dsLophpLeft, $khaoSatChitiet)
    {
        $i = 0;

        foreach ($dsLophp as $d) {
            foreach ($dsLophpLeft as $diem) {
                if ($diem->mahocphan == $d->mahocphan) {
                    $dsLophp[$i]->trangthai = '' != $diem->diemchu ? $diem->diemchu : '';
                    $dsLophp[$i]->hocky = $diem->hocky;
                    $dsLophp[$i]->namhoc = $diem->namhoc;
                }
            }

            foreach ($khaoSatChitiet as $k) {
                if ($d->id == $k->hp_id) {
                    $dsLophp[$i]->dangky = '1';
                }
            }
            $i++;
        }

        return $dsLophp;
    }

    /**
     * Save survey questions answers.
     */
    public function saveCauHoiKhaoSat(array $data, string $masv): void
    {
        $traloi = $data['traloi'] ?? [];
        $result = [];
        array_walk_recursive($traloi, function ($v) use (&$result) {
            $result[] = $v;
        });
        $traloiStr = implode(',', $result);

        $idlop = $data['idlop'];
        $tuluan = $data['tuluan'] ?? [];
        $tuluanStr = implode('][', $tuluan);

        $lhp = $this->getLophocphanById($idlop);

        if (null == $lhp) {
            return;
        }

        $gv = $this->getGiangVienIdById($lhp->id_gv);

        $mauphieu = new \App\Entity\TraloiKhaosat();
        $mauphieu->traloi = $traloiStr;
        $mauphieu->tuluan = $tuluanStr;
        $mauphieu->masv = $masv;
        $mauphieu->idlop = $idlop;
        $mauphieu->id_gv = $gv->id;
        $mauphieu->namhoc = $lhp->namhoc;
        $mauphieu->hocky = $lhp->hocky;
        $mauphieu->save();

        $this->getDaSVlhp($masv, $idlop);
    }

    /**
     * Save employment survey.
     */
    public function saveKhaoSatViecLam(string $masv, array $data): void
    {
        $coviec = $data['coviec'] ? $data['coviec'] : 0;
        $cau1 = $data['cau1'] ? implode('|', $data['cau1']) : null;
        $cau2 = $data['cau2'] ? implode('|', $data['cau2']) : null;
        $cau3 = $data['cau3'] ? implode('|', $data['cau3']) : null;
        $cau4 = $data['cau4'] ? implode('|', $data['cau4']) : null;
        $cau5 = $data['cau5'] ? implode('|', $data['cau5']) : null;
        $cau6 = $data['cau6'] ? implode('|', $data['cau6']) : null;
        $cau7 = $data['cau7'] ? implode('|', $data['cau7']) : null;
        $cau8 = $data['cau8'] ? implode('|', $data['cau8']) : null;
        $cau9 = $data['cau9'] ? implode('|', $data['cau9']) : null;

        $daco = $this->getDaCoVieclam($masv);

        if (0 == count($daco)) {
            $this->insertVieclam($masv, $coviec, $cau1, $cau2, $cau3, $cau4, $cau5, $cau6, $cau7, $cau8, $cau9);
        } else {
            $this->updateVieclam($masv, $coviec, $cau1, $cau2, $cau3, $cau4, $cau5, $cau6, $cau7, $cau8, $cau9);
        }
    }
}
