<?php

namespace App\Handler\TaiVu;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Sinhvien;
use App\Entity\Hocphi;
use App\Entity\HoaDon;
use Carbon\Carbon;
use App\Entity\Hocphan;
use App\Entity\SVlophocphan;
use App\Entity\Nganh;
use App\Service\GiangvienService;
use App\DTO\TaiVu\StudentTuitionQueryDTO;
use App\DTO\TaiVu\TuitionPaymentDTO;
use App\DTO\TaiVu\InvoiceQueryDTO;
use App\DTO\TaiVu\SpecialFeeInvoiceDTO;
use App\DTO\TaiVu\TuitionStatsQueryDTO;
use App\DTO\TaiVu\TuitionIssueCorrectionDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;
use App\Helpers\CacheHelper;

class HocphiHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    public function getNamHocHienHanh()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();
    }

    public function getNamHocList()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->get()
            ->toArray();
    }

    public function getUserIdByEmail($email)
    {
        return \App\Entity\User::query()->select('users.id')->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('email', $email)->first();
    }

    public function getHoaDonById($id)
    {
        return HoaDon::query()->find($id);
    }

    public function getGiangVienByEmail($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    public function getSvLopHocPhanList($masv, $namhoc, $hocky)
    {
        return SVlophocphan::query()->select('table_svlophocphan.trangthai', 'table_svlophocphan.lanhoc', 'table_hocphan.soTC')
            ->join('table_hocphan', 'table_svlophocphan.hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', 'table_lophocphan.id')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_hocphan.soTC', '!=', 0)
            ->whereNull('table_lophocphan.lhp_id')
            ->orderBy('table_lophocphan.tenlop')
            ->get();
    }

    /**
     * Get preferred academic year and semester, applying overrides from DTO if provided.
     */
    public function applySessionOverrides(?AcademicContextDTO $dto = null): array
    {
        $current = NamHocHelper::getPreferredNamHoc() ? NamHocHelper::getPreferredNamHoc()->toArray() : [];

        if ($dto) {
            if ($dto->academicYearId) {
                $current['id'] = $dto->academicYearId;
            }

            if ($dto->semester) {
                $current['hocky'] = $dto->semester;
            }
        }

        return $current;
    }

    public function getCurrentAcademicYear()
    {
        return NamHocHelper::getPreferredNamHoc();
    }

    /**
     * Get tuition form data
     */
    public function getTuitionFormData()
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->get()
            ->toArray();

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        return compact('namhoc', 'nhHienhanh');
    }

    /**
     * Get student tuition details
     * This is a complex method with 200+ lines of logic
     */
    public function getStudentTuitionData(StudentTuitionQueryDTO $dto)
    {
        // Check for suspended students
        $masvHc = CacheHelper::get('config/xulyhocvu.json');
        $error = null;

        foreach ($masvHc as $m) {
            if (strtoupper($dto->maSV) == $m[1]) {
                $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $dto->maSV . ' đã bị xử lý học vụ. Phòng KHTC vui lòng chỉ tra cứu, không thao tác trên sinh viên đã bị xử lý.</span><br/>';

                if (null != session()->get('emailadmin')) {
                    echo $error;
                }
            }
        }

        $term = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $dto->namhoc = $term['id'];
        $dto->hocky = $term['hocky'];

        $nhHienhanh = (object)$term;

        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('id', 'desc')
            ->get()
            ->toArray();

        $sinhvien = Sinhvien::query()->select('masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')
            ->where('masv', $dto->maSV)
            ->first();

        $hoadonlist = Hocphi::query()->select('sobienlai', 'hodem', 'ten', 'ngaythu', 'khoanthu_id')
            ->where('masv', $dto->maSV)
            ->join('users', 'table_hocphi.nguoithu', 'users.id')
            ->join('table_giangvien', 'table_giangvien.username', 'users.username')
            ->where('table_hocphi.namhoc', $dto->namhoc)
            ->where('table_hocphi.hocky', $dto->hocky)
            ->distinct('sobienlai')
            ->get();

        $chuahocphi = '';
        $cackhoanthu = DB::select('SELECT noidung, tenkhoanthu,mauso,kihieu,id, sotien FROM table_hocphi_loaikhoanthu WHERE namhoc = ? AND hocky = ? AND sotien is not null', [$dto->namhoc, $dto->hocky]);

        $cackhoanthu2 = DB::select("SELECT diengiai AS noidung, 'BHYT' as tenkhoanthu, 'C45-BB' as mauso,'BHYT' as kihieu,'2' as id, sotien FROM table_hocphi_bhyt WHERE namhoc = ? AND hocky = ? AND sotien is not null AND masv = ?", [$dto->namhoc, $dto->hocky, $dto->maSV]);

        $cackhoanthu = array_merge($cackhoanthu2, $cackhoanthu);

        // Logic for paid vs unpaid tuition
        if (0 == count($hoadonlist)) {
            if ($dto->namhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $dto->hocky) {
                $hocphi = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
                    ->where('table_svlophocphan.masv', $dto->maSV)
                    ->where('table_svlophocphan.namhoc', $dto->namhoc)
                    ->where('table_svlophocphan.hocky', $dto->hocky)
                    ->where('table_svlophocphan.trangthai', 1)
                    ->whereNull('table_lophocphan.lhp_id')
                    ->where('table_sinhvien.is_tn', 0)
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();
            } else {
                $hocphi = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
                    ->where('table_svlophocphan.masv', $dto->maSV)
                    ->where('table_svlophocphan.namhoc', $dto->namhoc)
                    ->where('table_svlophocphan.hocky', $dto->hocky)
                    ->whereNull('table_lophocphan.lhp_id')
                    ->where('table_sinhvien.is_tn', 0)
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();
            }
        } else {
            if ($dto->namhoc == ($nhHienhanh->id ?? null) && ($nhHienhanh->hocky ?? null) == $dto->hocky) {
                // Current semester - show unpaid courses
                $chuahocphi = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
                    ->where('table_svlophocphan.masv', $dto->maSV)
                    ->where('table_svlophocphan.namhoc', $dto->namhoc)
                    ->where('table_svlophocphan.hocky', $dto->hocky)
                    ->where('table_svlophocphan.trangthai', 1)
                    ->whereNull('table_lophocphan.lhp_id')
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();

                $hocphi = Hocphi::query()->select('*', 'table_hocphi.ngaythu', 'table_hocphi.id as hpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_hocphi.masv')
                    ->where('table_hocphi.masv', $dto->maSV)
                    ->where('table_lophocphan.namhoc', $dto->namhoc)
                    ->where('table_lophocphan.hocky', $dto->hocky)
                    ->whereNull('lhp_id')
                    ->where('table_sinhvien.is_tn', 0)
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();
            } else {
                // Past semester - show all courses
                $chuahocphi = SVlophocphan::query()->select('*', 'table_svlophocphan.id AS svlhpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'idlop', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_svlophocphan.masv')
                    ->where('table_svlophocphan.masv', $dto->maSV)
                    ->where('table_svlophocphan.namhoc', $dto->namhoc)
                    ->where('table_svlophocphan.hocky', $dto->hocky)
                    ->whereNull('table_lophocphan.lhp_id')
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();

                $hocphi = Hocphi::query()->select('*', 'table_hocphi.ngaythu', 'table_hocphi.id as hpid')
                    ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
                    ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_hocphi.masv')
                    ->where('table_hocphi.masv', $dto->maSV)
                    ->where('table_lophocphan.namhoc', $dto->namhoc)
                    ->where('table_lophocphan.hocky', $dto->hocky)
                    ->whereNull('table_lophocphan.lhp_id')
                    ->where('table_sinhvien.is_tn', 0)
                    ->orderBy('table_lophocphan.tenlop')
                    ->get();

                // Other invoices
                $bienlaikhac = Hocphi::query()->select('*', 'table_hocphi.ngaythu', 'table_hocphi.id as hpid')
                    ->join('table_hocphi_hoadon', 'table_hocphi_hoadon.id', 'table_hocphi.khoanthu_id')
                    ->join('table_sinhvien', 'table_sinhvien.masv', 'table_hocphi.masv')
                    ->where('table_hocphi.masv', $dto->maSV)
                    ->where('table_hocphi.namhoc', $dto->namhoc)
                    ->where('table_hocphi.hocky', $dto->hocky)
                    ->where('table_sinhvien.is_tn', 0)
                    ->get();

                foreach ($bienlaikhac as $key => $value) {
                    $hocphi->push($value);
                }

                foreach ($chuahocphi as $key => $value) {
                    foreach ($hocphi as $key2 => $value2) {
                        if ($value2->hocphan_id == $value->hocphan_id) {
                            $chuahocphi->forget($key);
                            break;
                        }
                    }
                }
            }
        }

        // Standardized term information
        if (isset($nhHienhanh)) {
            $nhHienhanh->hocky = $dto->hocky;
        }

        if (isset($nhHienhanh)) {
            $nhHienhanh->id = $dto->namhoc;
        }

        $hoadon = null;

        if (null != $sinhvien) {
            $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id]);

            if (null == $hoadon) {
                return ['error' => 'Chưa có đơn giá cho học kỳ bạn đã chọn (' . $sinhvien->nganh_id . '). Vui lòng liên lạc Quản trị viên để tạo hoặc <a href="' . route('ad.getDonGia') . '">Thiết lập đơn giá</a>'];
            }
            $hoadon = $hoadon[0];

            if (3 == ($nhHienhanh->hocky ?? null)) {
                $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id]);

                if (null == $hoadon) {
                    return ['error' => 'Chưa có đơn giá'];
                }
                $hoadon = $hoadon[0];
            }

            if (null == $hoadon) {
                return ['error' => 'Chưa có đơn giá cho học kỳ bạn đã chọn (' . $sinhvien->nganh_id . '). Vui lòng liên lạc Quản trị viên để tạo hoặc <a href="' . route('ad.getDonGia') . '">Thiết lập đơn giá</a>'];
            }
        }

        // Additional queries moved from ds-hocphi.blade.php (fixing SQL injection)
        $hoanlai = [];
        $thoihannop = null;
        $excepts = null;
        $invoiceSpecialFees = [];
        $invoiceBhytData = [];
        $giamData = [];

        if (null != $sinhvien) {
            // Tuition discount (was SQL injection: $_GET concatenation)
            $hoanlai = DB::select(
                'SELECT ghichu, tiengiam FROM table_hocphi_giam WHERE hocky = ? AND namhoc = ? AND masv LIKE ?',
                [$dto->hocky, $dto->namhoc, $sinhvien->masv]
            );

            // Payment deadline check
            $thoihannop = DB::select(
                'SELECT date(ngaybatdau), date(ngayketthuc) FROM table_options_hocphi WHERE namhoc = ? AND hocky = ? AND ngayketthuc >= CURDATE() AND ngaybatdau <= CURDATE()',
                [($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null)]
            );

            // Exceptions for payment deadline
            $excepts = DB::select(
                'SELECT `except` AS loaitru FROM table_options_hocphi WHERE ketthuc >= CURDATE() AND trangthai = 1'
            );

            // Special fee data for invoice display (was SQL injection: Request::get concatenation)
            $invoiceBhyt = DB::select(
                "SELECT '2' as khoanthu_id, masv, diengiai as tenkhoanthu, 'C45-BB' as mauso, 'BHYT' as kihieu, sotien FROM table_hocphi_bhyt WHERE namhoc = ? AND hocky = ? AND sotien is not null AND masv = ?",
                [$dto->namhoc, $dto->hocky, $dto->maSV]
            );

            // Pre-load special fees per khoanthu_id (was SQL injection: Request::get concatenation)
            $khoankhacAll = DB::select(
                'SELECT a.khoanthu_id, a.masv, b.tenkhoanthu, b.mauso, b.kihieu, a.sotien FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND b.hocky = ? AND b.namhoc = ? AND a.masv LIKE ?',
                [$dto->hocky, $dto->namhoc, $dto->maSV]
            );

            /** @var \stdClass $row */
            foreach ($khoankhacAll as $row) {
                $invoiceSpecialFees[$row->khoanthu_id][] = $row;
            }
            // Add BHYT to all khoanthu groups
            $invoiceBhytData = $invoiceBhyt;

            // Discount data for invoice display (was SQL injection: Request::get concatenation)
            $giamData = DB::select(
                'SELECT * FROM table_hocphi_giam WHERE hocky = ? AND namhoc = ? AND masv LIKE ?',
                [$dto->hocky, $dto->namhoc, $dto->maSV]
            );
        }

        return compact('namhoc', 'nhHienhanh', 'sinhvien', 'hocphi', 'hoadon', 'hoadonlist', 'chuahocphi', 'cackhoanthu', 'hoanlai', 'thoihannop', 'excepts', 'invoiceSpecialFees', 'invoiceBhytData', 'giamData');
    }

    /**
     * Get receipt lookup data
     */
    public function getReceiptData()
    {
        $namhoc = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->get()
            ->toArray();

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        return compact('namhoc', 'nhHienhanh');
    }

    /**
     * Process tuition payment
     */
    public function processTuitionPayment(TuitionPaymentDTO $dto, $userId)
    {
        $sohoadon = '';

        if ('' == $dto->online) {
            $sohd = DB::select('SELECT * FROM table_hocphi_loaikhoanthu WHERE hocky=' . $dto->hocky . ' AND namhoc=' . $dto->namhoc . " AND kihieu LIKE 'HP'");

            if (count($sohd) > 0) {
                $sohoadon = $sohd[0]->sohoadon + 1;
                $id = $sohd[0]->id;
                DB::update('UPDATE table_hocphi_loaikhoanthu SET sohoadon = ' . $sohoadon . ' WHERE id = ' . $id);
            }
        }

        $sv = explode('_', $dto->hocphiIDList[0]);
        $sinhvien = Sinhvien::query()->select('masv', 'hodem', 'ten', 'nganh_id', 'khoahoc_id')->where('masv', $sv[0])->first();
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $hoadon = DB::select('SELECT a.*, b.*, c.* FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ? AND c.id = ? AND a.id_khoahoc = ?', [($nhHienhanh->id ?? null), $sinhvien->nganh_id, $sinhvien->khoahoc_id]);

        if (null == $hoadon) {
            exit();
        }
        $hoadon = $hoadon[0];

        if (null == $hoadon) {
            exit('Chưa thiết lập đơn giá cho HK, năm học đang tương tác, vui lòng liên lạc Tuấn');
        }

        $hocky = $dto->hocky ? $dto->hocky : ($nhHienhanh->hocky ?? null);
        $namhoc = $dto->namhoc ? $dto->namhoc : ($nhHienhanh->id ?? null);

        foreach ($dto->hocphiIDList as $id) {
            try {
                $hp = new Hocphi();
                $sv = explode('_', $id);

                $soTC = Hocphan::query()->find($sv[1]);
                $hp->dathu = 1;

                if ('' != $dto->online) {
                    $hp->sobienlai = date('m') . '/' . date('Y') . '-HP-Online';
                } else {
                    $hp->sobienlai = date('m') . '/' . date('Y') . '-HP-' . sprintf('%0' . 5 . 's', $sohoadon);
                }

                $hp->namhoc_thuhocphi = $sv[4];
                $hp->hocky_thuhocphi = $sv[5];
                $hp->ngaythu = Carbon::now();

                $hp->sotien = (1 == $sv[2]) ? $hoadon->dongia_hocmoi * $soTC->soTC : $hoadon->dongia_hoclai * $soTC->soTC;
                $hp->nguoithu = $userId;
                $hp->hocphan_id = $sv[1];
                $hp->lophocphan_id = $sv[3];
                $hp->masv = strtoupper($sv[0]);
                $hp->namhoc = $sv[4];
                $hp->hocky = $sv[5];
                $hp->lanhoc = $sv[2];

                $hp->save();

                DB::update(
                    'update table_svlophocphan set trangthai = 0 where masv = ? AND hocky = ? AND namhoc = ? AND hocphan_id = ' . $sv[1],
                    [$sv[0], $hocky, $namhoc]
                );
            } catch (\Exception $e) {
                echo 'Caught exception: ',  $e->getMessage(), "\n";
            }
        }

        return $soTC;
    }

    /**
     * Get invoice display data
     */
    public function getInvoiceData(InvoiceQueryDTO $dto)
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $hocphi = Hocphi::query()->select('*', 'table_hocphi.id as hpid')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
            ->where('table_hocphi.namhoc', $dto->namhoc)
            ->where('table_hocphi.hocky', $dto->hocky)
            ->where('table_hocphi.sobienlai', $dto->sobienlai)
            ->get();

        if (count($hocphi) > 0) {
            $dto->maSV = $hocphi[0]->masv;
        }
        $masv = $dto->maSV;

        $sinhvien = DB::select('SELECT a.*, b.*, c.*, d.* FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c, table_nganh AS d WHERE a.masv = b.masv AND b.lopsh_id = c.id AND b.nganh_id = d.id AND a.sobienlai = ? AND a.namhoc = ? AND a.hocky = ?', [$dto->sobienlai, $dto->namhoc, $dto->hocky]);

        if (null == $sinhvien) {
            return ['error' => 'Không có biên lai này'];
        }
        $sinhvien = $sinhvien[0];

        $tongkinhphi = 0;
        $ghichu = 0;
        $dshp = '';
        $so = count($hocphi) > 0 ? $hocphi[0]->sobienlai : '';

        $sohd = DB::select('SELECT * FROM table_hocphi_loaikhoanthu WHERE hocky=' . $dto->hocky . ' AND namhoc=' . $dto->namhoc . " AND kihieu LIKE 'HP'");
        $hoadon = count($sohd) > 0 ? $sohd[0] : null;

        foreach ($hocphi as $hp) {
            $tongkinhphi += $hp->sotien;

            // Skip certain courses
            if (in_array($hp->id_hocphan, [63, 166, 167])) {
                continue;
            }

            $dshp .= $hp->tenlop . ', ';
        }

        foreach ($hocphi as $hp) {
            $ghichu += $hp->ghichu;
        }

        $sobienlai = $hocphi[0]->sobienlai;
        $hockyThuhocphi = $hocphi[0]->hocky_thuhocphi;
        $namhocThuhocphi = $hocphi[0]->namhoc_thuhocphi;
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hocky', $hockyThuhocphi)
            ->where('id', $namhocThuhocphi)
            ->first();

        $bangchu = ucfirst($this->convertNumberToWords($tongkinhphi));
        $dshp = substr($dshp, 0, -2);

        $hoanlai = DB::select('SELECT tiengiam FROM table_hocphi_giam WHERE hocky =' . ($nhHienhanh->hocky ?? null) . ' AND namhoc = ' . ($nhHienhanh->id ?? null) . " AND masv LIKE'" . $sinhvien->masv . "'");

        if (count($hoanlai) > 0) {
            $tiengiam = $hoanlai[0]->tiengiam;
            $tong = $tongkinhphi - $tiengiam;
            $bangchu = ucfirst($this->convertNumberToWords($tong));
        }

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return compact('sinhvien', 'hoadon', 'dshp', 'tongkinhphi', 'nhHienhanh', 'bangchu', 'now', 'so', 'ghichu', 'hoanlai', 'sobienlai');
    }

    /**
     * Convert number to Vietnamese words
     */
    public function convertNumberToWords($number)
    {
        $hyphen = ' ';
        $conjunction = '  ';
        $separator = ' ';
        $negative = 'âm ';
        $decimal = ' phẩy ';
        $dictionary = [
            0 => 'không',
            1 => 'một',
            2 => 'hai',
            3 => 'ba',
            4 => 'bốn',
            5 => 'năm',
            6 => 'sáu',
            7 => 'bảy',
            8 => 'tám',
            9 => 'chín',
            10 => 'mười',
            11 => 'mười một',
            12 => 'mười hai',
            13 => 'mười ba',
            14 => 'mười bốn',
            15 => 'mười năm',
            16 => 'mười sáu',
            17 => 'mười bảy',
            18 => 'mười tám',
            19 => 'mười chín',
            20 => 'hai mươi',
            30 => 'ba mươi',
            40 => 'bốn mươi',
            50 => 'năm mươi',
            60 => 'sáu mươi',
            70 => 'bảy mươi',
            80 => 'tám mươi',
            90 => 'chín mươi',
            100 => 'trăm',
            1000 => 'nghìn',
            1000000 => 'triệu',
            1000000000 => 'tỷ',
            1000000000000 => 'nghìn tỷ',
            1000000000000000 => 'ngàn triệu triệu',
            1000000000000000000 => 'tỷ tỷ',
        ];

        if (!is_numeric($number)) {
            return false;
        }

        if (($number >= 0 && (int)$number < 0) || (int)$number < 0 - PHP_INT_MAX) {
            trigger_error(
                'convert_number_to_words only accepts numbers between -' . PHP_INT_MAX . ' and ' . PHP_INT_MAX,
                E_USER_WARNING
            );

            return false;
        }

        if ($number < 0) {
            return $negative . $this->convertNumberToWords(abs($number));
        }

        $string = $fraction = null;

        if (false !== strpos($number, '.')) {
            list($number, $fraction) = explode('.', $number);
        }

        switch (true) {
            case $number < 21:
                $string = $dictionary[$number];
                break;
            case $number < 100:
                $tens = ((int)($number / 10)) * 10;
                $units = $number % 10;
                $string = $dictionary[$tens];

                if ($units) {
                    $string .= $hyphen . $dictionary[$units];
                }
                break;
            case $number < 1000:
                $hundreds = $number / 100;
                $remainder = $number % 100;
                $string = $dictionary[$hundreds] . ' ' . $dictionary[100];

                if ($remainder) {
                    $string .= $conjunction . $this->convertNumberToWords($remainder);
                }
                break;
            default:
                $baseUnit = pow(1000, floor(log($number, 1000)));
                $numBaseUnits = (int)($number / $baseUnit);
                $remainder = $number % $baseUnit;
                $string = $this->convertNumberToWords($numBaseUnits) . ' ' . $dictionary[(int)$baseUnit];

                if ($remainder) {
                    $string .= $remainder < 100 ? $conjunction : $separator;
                    $string .= $this->convertNumberToWords($remainder);
                }
                break;
        }

        if (null !== $fraction && is_numeric($fraction)) {
            $string .= $decimal;
            $words = [];

            foreach (str_split((string)$fraction) as $number) {
                $words[] = $dictionary[$number];
            }
            $string .= implode(' ', $words);
        }

        return $string;
    }

    /**
     * Create invoice from selected tuition fees
     */
    public function createInvoiceFromFees(InvoiceQueryDTO $dto)
    {
        $term = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $dto->namhoc = $term['id'];
        $dto->hocky = $term['hocky'];
        $nhHienhanh = (object)$term;

        $sinhvien = Sinhvien::query()->select('masv', 'hodem', 'ten', 'tenlop', 'tennganh', 'table_sinhvien.nganh_id', 'table_sinhvien.khoahoc_id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_nganh', 'table_nganh.id', '=', 'table_sinhvien.nganh_id')
            ->where('masv', $dto->maSV)->first();

        $hpl = is_array($dto->list_hp) ? $dto->list_hp : explode(',', $dto->list_hp);
        $hocphi = Hocphi::query()->select('*', 'table_hocphi.id as hpid')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'lophocphan_id', 'table_lophocphan.id')
            ->whereIn('table_hocphi.id', $hpl)
            ->where('masv', $dto->maSV)
            ->get();

        $sobienlai = count($hocphi) > 0 ? $hocphi[0]->sobienlai : '';
        $so = $sobienlai;

        $sohd = DB::select('SELECT * FROM table_hocphi_loaikhoanthu WHERE hocky=' . $dto->hocky . ' AND namhoc=' . $dto->namhoc . " AND kihieu LIKE 'HP'");
        $hoadon = count($sohd) > 0 ? $sohd[0] : null;

        $tongkinhphi = 0;
        $ghichu = 0;
        $dshp = '';

        foreach ($hocphi as $hp) {
            $tongkinhphi += $hp->sotien;

            if (in_array($hp->id_hocphan, [63, 166, 167])) {
                continue;
            }

            $dshp .= $hp->tenlop . ', ';
        }

        foreach ($hocphi as $hp) {
            $ghichu = (int)$hp->ghichu;
        }

        if (count($hocphi) > 1) {
            $hockyThuhocphi = $hocphi[0]->hocky_thuhocphi;
            $namhocThuhocphi = $hocphi[0]->namhoc_thuhocphi;
        } else {
            $hockyThuhocphi = ($nhHienhanh->hocky ?? null);
            $namhocThuhocphi = ($nhHienhanh->id ?? null);
        }

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hocky', $hockyThuhocphi)
            ->where('id', $namhocThuhocphi)
            ->first();

        $bangchu = ucfirst($this->convertNumberToWords($tongkinhphi));
        $dshp = substr($dshp, 0, -2);

        $hoanlai = DB::select('SELECT tiengiam FROM table_hocphi_giam WHERE hocky =' . ($nhHienhanh->hocky ?? null) . ' AND namhoc = ' . ($nhHienhanh->id ?? null) . " AND masv LIKE'" . $sinhvien->masv . "'");

        if (count($hoanlai) > 0) {
            $tiengiam = $hoanlai[0]->tiengiam;
            $tong = $tongkinhphi - $tiengiam;
            $bangchu = ucfirst($this->convertNumberToWords($tong));
        }

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];

        return compact('sinhvien', 'hoadon', 'dshp', 'tongkinhphi', 'nhHienhanh', 'bangchu', 'now', 'so', 'ghichu', 'hoanlai', 'sobienlai');
    }

    /**
     * Create special fee invoice (BHYT, GDQP, etc.)
     */
    public function createSpecialFeeInvoice(SpecialFeeInvoiceDTO $dto, $userId)
    {
        $sinhvien = Sinhvien::query()->select('masv', 'hodem', 'ten', 'tenlop', 'tennganh')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('masv', $dto->maSV)->first();

        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $khoankhac = DB::select('SELECT * FROM table_hocphi WHERE hocky=' . $dto->hocky . ' AND namhoc=' . $dto->namhoc . " AND masv LIKE '" . $dto->maSV . "' AND khoanthu_id = " . (int)$dto->id);

        if (count($khoankhac) > 0) {
            $hoadon = HoaDon::query()->find($dto->id);
            $so = $hoadon->sohoadon;
            $dshp = $dto->noidung;
            $mauso = $hoadon->mauso;
            $kyhieu = date('m') . '/' . date('Y') . '-' . $hoadon->kihieu;

            $khoankhac2 = DB::select('SELECT a.khoanthu_id, a.masv, b.tenkhoanthu, b.mauso, b.kihieu, a.sotien FROM table_hocphi AS a, table_hocphi_loaikhoanthu AS b WHERE a.khoanthu_id = b.id AND b.hocky=' . $dto->hocky . ' AND b.namhoc=' . $dto->namhoc . " AND a.masv LIKE '" . $dto->maSV . "' AND a.khoanthu_id = " . $dto->id);

            $cackhoanthu2 = DB::select("SELECT '2' as khoanthu_id, masv, 'BHYT' as tenkhoanthu, 'C45-BB' as mauso,'BHYT' as kihieu, sotien FROM table_hocphi_bhyt WHERE namhoc = ? AND hocky = ? AND sotien is not null AND masv = ?", [$dto->namhoc, $dto->hocky, $dto->maSV]);

            $khoankhac2 = array_merge($cackhoanthu2, $khoankhac2);
            $tongkinhphi = $khoankhac2[0]->sotien;
        } else {
            $hoadon = HoaDon::query()->find($dto->id);
            $hoadon->sohoadon = $hoadon->sohoadon + 1;
            $hoadon->save();

            if ('' != $dto->online) {
                $hoadon->kihieu = $hoadon->kihieu . '-Online';
            }

            $so = $hoadon->sohoadon;
            $dshp = $dto->noidung;
            $kyhieu = date('m') . '/' . date('Y') . '-' . $hoadon->kihieu;
            $mauso = $hoadon->mauso;
            $tongkinhphi = $dto->sotien;

            $hp = new Hocphi();
            $hp->dathu = 1;
            $hp->sobienlai = $kyhieu . '-' . sprintf('%0' . 5 . 's', $so);
            $hp->namhoc_thuhocphi = $dto->namhoc;
            $hp->hocky_thuhocphi = $dto->hocky;
            $hp->ngaythu = Carbon::now();
            $hp->sotien = $tongkinhphi;
            $hp->nguoithu = $userId;
            $hp->masv = strtoupper($dto->maSV);
            $hp->namhoc = $dto->namhoc;
            $hp->hocky = $dto->hocky;
            $hp->khoanthu_id = $dto->id;
            $hp->save();
        }

        $bangchu = ucfirst($this->convertNumberToWords($tongkinhphi));

        $now = [
            'year' => Carbon::now()->year,
            'month' => Carbon::now()->month,
            'day' => Carbon::now()->day,
        ];
        $email = session()->get('email');
        $ttGv = null;

        if (null != $email) {
            $ttGv = \App\Entity\Giangvien::query()->select('id', 'hodem', 'ten')->where('email', $email)->first();
        }

        $sobienlais = DB::select('SELECT sobienlai, nguoithu FROM table_hocphi WHERE masv = ? AND khoanthu_id= ? AND hocky=' . $dto->hocky . ' AND namhoc=' . $dto->namhoc, [$dto->maSV, $dto->id]);

        return compact('dto', 'sinhvien', 'dshp', 'tongkinhphi', 'nhHienhanh', 'bangchu', 'now', 'so', 'mauso', 'kyhieu', 'ttGv', 'sobienlais');
    }

    /**
     * Delete invoice and restore payment status
     */
    public function deleteInvoice(TuitionIssueCorrectionDTO $dto)
    {
        $danhsachchitiet = DB::select('SELECT * FROM table_hocphi WHERE namhoc = ? AND hocky = ? AND masv = ?', [$dto->namhoc, $dto->hocky, $dto->maSV]);

        $countcapnhattrangthai = 0;

        foreach ($danhsachchitiet as $d) {
            if ($dto->namhoc == $d->namhoc && $d->hocky == $dto->hocky) {
                DB::update('UPDATE table_svlophocphan SET trangthai = 1 WHERE hocphan_id = ? AND hocky = ? AND namhoc = ? AND masv = ?', [$d->hocphan_id, $d->hocky, $d->namhoc, $d->masv]);
                $countcapnhattrangthai++;
            }
        }

        DB::update('DELETE FROM table_hocphi WHERE masv LIKE ? AND hocky = ? AND namhoc = ?', [$dto->maSV, $dto->hocky, $dto->namhoc]);

        return $countcapnhattrangthai;
    }

    /**
     * Get Nganh data for editing invoice
     */
    public function getNganhForSuaHoaDon($namhoc, $hocky)
    {
        return DB::select('SELECT a.*, b.* FROM table_hocphi_dongia AS a, table_nganh AS b WHERE a.nganh_id = b.id AND a.namhoc = 5 AND a.hocky=2', [$namhoc, $hocky]);
    }

    /**
     * Get tuition statistics
     */
    public function getTuitionStats(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];
        $tenlop = $dto->tenlop;
        $ngaythu = $dto->ngaythu;
        $dsdanop = Hocphi::query()->selectRaw('table_sinhvien.email, table_lopsh.tenlop AS tl, table_hocphi.nguoithu, table_hocphi.ngaythu, table_hocphi.khoanthu_id, table_hocphi.sobienlai, table_hocphi.lanhoc, sum(table_hocphi.sotien) AS sotien, table_hocphi.masv, hodem,ten, sum(IF(lanhoc=1, soTC, 0)) AS slmonmoi,
            sum(IF(lanhoc!=1, soTC, 0)) AS slmonlai, table_hocphan.*')
            ->join('table_sinhvien', 'table_hocphi.masv', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', 'table_sinhvien.lopsh_id')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_hocphi.lophocphan_id', 'table_lophocphan.id')
            ->orderBy('ngaythu')
            ->where('dathu', 1)
            ->whereNull('lhp_id')
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.namhoc', $namhoc)
            ->groupBy('masv')
            ->orderBy('ngaythu', 'DESC')
            ->orderBy('sobienlai', 'ASC');

        $dsdanopmoi = Hocphi::query()->selectRaw('table_lopsh.tenlop AS tl, table_hocphi.sobienlai, table_hocphi.lanhoc, sum(table_hocphi.sotien) AS sotien, table_hocphi.khoanthu_id,table_hocphi.masv, hodem,ten, sum(IF(lanhoc=1, soTC, 0)) AS slmonmoi,
        sum(IF(lanhoc!=1, soTC, 0)) AS slmonlai, table_hocphan.*')
            ->join('table_sinhvien', 'table_hocphi.masv', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', 'table_sinhvien.lopsh_id')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_hocphi.lophocphan_id', 'table_lophocphan.id')
            ->where('dathu', 1)
            ->where('lanhoc', 1)
            ->whereNull('lhp_id')
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.namhoc', $namhoc)
            ->groupBy('masv');

        $dsdanophoclai = Hocphi::query()->selectRaw('table_lopsh.tenlop AS tl, table_hocphi.sobienlai, table_hocphi.lanhoc, sum(table_hocphi.sotien) AS sotien, table_hocphi.masv, hodem,ten, sum(IF(lanhoc=1, soTC, 0)) AS slmonmoi,
        sum(IF(lanhoc!=1, soTC, 0)) AS slmonlai, table_hocphan.*')
            ->join('table_sinhvien', 'table_hocphi.masv', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', 'table_sinhvien.lopsh_id')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_hocphi.lophocphan_id', 'table_lophocphan.id')
            ->where('dathu', 1)
            ->where('lanhoc', 2)
            ->whereNull('lhp_id')
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.namhoc', $namhoc)
            ->groupBy('masv');

        if ($tenlop) {
            $dsdanop = $dsdanop->where('table_lopsh.id', $tenlop);
            $dsdanopmoi = $dsdanopmoi->where('table_lopsh.id', $tenlop);
            $dsdanophoclai = $dsdanophoclai->where('table_lopsh.id', $tenlop);
        }

        if ($ngaythu) {
            $dsdanop = $dsdanop->whereDate('table_hocphi.ngaythu', $ngaythu);
            $dsdanopmoi = $dsdanopmoi->whereDate('table_hocphi.ngaythu', $ngaythu);
            $dsdanophoclai = $dsdanophoclai->whereDate('table_hocphi.ngaythu', $ngaythu);
        }

        return [
            'dsdanop' => $dsdanop->get(),
            'dsdanopmoi' => $dsdanopmoi->get(),
            'dsdanophoclai' => $dsdanophoclai->get(),
        ];
    }

    public function getOtherFees($namhoc, $hocky)
    {
        return DB::select('SELECT noidung, tenkhoanthu,mauso,kihieu,id, sotien FROM table_hocphi_loaikhoanthu WHERE namhoc = ? AND hocky = ? AND sotien is not null', [$namhoc, $hocky]);
    }

    public function getBHYTFees($namhoc, $hocky, $masv)
    {
        return DB::select("SELECT diengiai AS noidung, 'BHYT' as tenkhoanthu, 'C45-BB' as mauso,'BHYT' as kihieu,'2' as id, sotien FROM table_hocphi_bhyt WHERE namhoc = ? AND hocky = ? AND sotien is not null AND masv = ?", [$namhoc, $hocky, $masv]);
    }

    public function getSpecialFees(TuitionStatsQueryDTO $dto, $type) // type 2 for BHYT, 3 for GDQP
    {
        return DB::select('SELECT a.masv, a.sotien FROM table_hocphi AS a WHERE a.khoanthu_id = ? AND a.dathu = 1 AND a.hocky = ? AND a.namhoc = ?', [$type, $dto->hocky, $dto->namhoc]);
    }

    public function getSpecialFeesByClass(TuitionStatsQueryDTO $dto, $type)
    {
        return DB::select('SELECT a.*,b.*, c.* FROM table_hocphi AS a, table_lopsh AS b, table_sinhvien AS c WHERE a.masv = c.masv AND c.lopsh_id = b.id AND a.khoanthu_id = ? AND a.dathu = 1 AND a.hocky = ? AND a.namhoc = ? AND b.id = ?', [$type, $dto->hocky, $dto->namhoc, $dto->tenlop]);
    }

    public function checkTuitionIssues($masv, $hocky, $namhoc)
    {
        return DB::select("SELECT DISTINCT(hocphan_id) FROM table_hocphi where trangthai = 0 AND masv = '" . $masv . "' AND hocky =" . $hocky . ' AND namhoc = ' . $namhoc);
    }

    public function updateTuitionStatus($masv, $hocky, $namhoc, $hocphanIdsString)
    {
        return DB::update('update table_svlophocphan set trangthai = 0 where masv = ? AND hocky = ? AND namhoc = ? AND hocphan_id IN(' . $hocphanIdsString . ')', [$masv, $hocky, $namhoc]);
    }

    public function getGDTCStats(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];
        $gdtc = DB::table('table_hocphan_loai')->select('values')->where('type', '2')->first();

        if (!$gdtc) {
            return collect([]);
        }
        $gdtcValues = explode(',', $gdtc->values);

        return Hocphi::query()->selectRaw('table_lopsh.tenlop AS tl, table_hocphi.nguoithu, table_lophocphan.tenlop, table_hocphi.ngaythu, table_hocphi.khoanthu_id, table_hocphi.sobienlai, table_hocphi.lanhoc, sum(table_hocphi.sotien) AS sotien, table_hocphi.masv, hodem,ten, sum(IF(lanhoc=1, soTC, 0)) AS slmonmoi,
            sum(IF(lanhoc!=1, soTC, 0)) AS slmonlai, table_hocphan.*')
            ->join('table_sinhvien', 'table_hocphi.masv', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', 'table_sinhvien.lopsh_id')
            ->join('table_hocphan', 'hocphan_id', 'table_hocphan.id')
            ->join('table_lophocphan', 'table_hocphi.lophocphan_id', 'table_lophocphan.id')
            ->whereIn('table_hocphan.id', $gdtcValues)
            ->where('dathu', 1)
            ->whereNull('lhp_id')
            ->where('table_hocphi.hocky', $hocky)
            ->where('table_hocphi.namhoc', $namhoc)
            ->groupBy('masv')
            ->orderBy('ngaythu', 'DESC')
            ->orderBy('sobienlai', 'ASC')
            ->get();
    }

    public function getBasicSpecialFeeList(TuitionStatsQueryDTO $dto, $type)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];

        return DB::select('SELECT a.*, b.hodem, b.ten, c.tenlop FROM table_hocphi AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id = c.id AND a.khoanthu_id = ? AND a.hocky = ? AND a.namhoc = ?', [$type, $hocky, $namhoc]);
    }

    public function getDistinctBHYTFees($namhoc, $hocky)
    {
        return DB::select('SELECT DISTINCT(c.masv), a.id AS iddacbiet, a.*,b.*, c.*, d.sotien, d.noidung FROM table_hocphi AS a, table_lopsh AS b, table_sinhvien AS c, table_hocphi_loaikhoanthu AS d WHERE a.khoanthu_id = d.id AND a.masv = c.masv AND c.lopsh_id = b.id AND a.khoanthu_id = 2 AND a.dathu = 1 AND a.hocky = ? AND a.namhoc = ? AND d.hocky = ? AND d.namhoc = ? ORDER BY a.ngaythu', [$hocky, $namhoc, $hocky, $namhoc]);
    }

    public function getDetailedSpecialFeeList(TuitionStatsQueryDTO $dto, $type)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];

        return DB::select('SELECT  a.id AS iddacbiet, a.*,b.*, c.*, d.sotien FROM table_hocphi AS a, table_lopsh AS b, table_sinhvien AS c, table_hocphi_loaikhoanthu AS d WHERE a.khoanthu_id = d.id AND a.masv = c.masv AND c.lopsh_id = b.id AND a.khoanthu_id = ? AND a.dathu = 1 AND a.hocky = ? AND a.namhoc = ?', [$type, $hocky, $namhoc]);
    }

    public function getTuitionIssues($namhoc, $hocky, $cache = false)
    {
        if ($cache) {
            $tructracSvlhp = DB::select('SELECT a.masv, a.hocphan_id FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND a.trangthai = 0 AND b.lhp_id is null AND a.namhoc = ' . $namhoc . ' AND a.hocky = ' . $hocky);
            CacheHelper::put('config/tructrac_svlhp.json', response()->json($tructracSvlhp)->getContent());

            return true;
        }

        $tructracSvlhp = CacheHelper::getList('config/tructrac_svlhp.json');

        // Optimized: single query instead of N+1 foreach loop
        // Get all svlhp entries where no matching hocphi record exists for the SAME hocphan_id
        $tructrac2 = [];

        if (!empty($tructracSvlhp)) {
            $tructrac2Raw = DB::select('
                SELECT svlhp.masv, svlhp.hocphan_id
                FROM table_svlophocphan AS svlhp
                JOIN table_lophocphan AS lhp ON svlhp.idlop = lhp.id
                WHERE svlhp.trangthai = 0
                  AND lhp.lhp_id IS NULL
                  AND svlhp.namhoc = ?
                  AND svlhp.hocky = ?
                  AND NOT EXISTS (
                      SELECT 1 FROM table_hocphi AS hp
                      WHERE hp.masv = svlhp.masv
                        AND hp.hocphan_id != svlhp.hocphan_id
                        AND hp.namhoc = ?
                        AND hp.hocky = ?
                  )
            ', [$namhoc, $hocky, $namhoc, $hocky]);
            $tructrac2 = $tructrac2Raw;
        }

        // Optimized: single query for matlop instead of N+1 foreach loop
        $lhp = DB::select('SELECT DISTINCT(id_hocphan) FROM table_lophocphan WHERE namhoc = ? AND hocky = ?', [$namhoc, $hocky]);
        $ar = implode(',', array_map(fn ($l) => $l->id_hocphan, $lhp));
        $matlop = [];

        if (!empty($ar)) {
            $matlop = DB::select("
                SELECT masv, hocphan_id
                FROM table_hocphi
                WHERE namhoc = ? AND hocky = ?
                  AND hocphan_id NOT IN (
                      SELECT hocphan_id FROM table_svlophocphan
                      WHERE masv = table_hocphi.masv
                        AND namhoc = ? AND hocky = ?
                        AND hocphan_id IN ({$ar})
                  )
                GROUP BY masv
            ", [$namhoc, $hocky, $namhoc, $hocky]);
        }

        $tructrac1 = DB::select('SELECT DISTINCT(c.tenlop), a.idlop, c.lhp_id, a.trangthai AS trangthai_lop,  b.trangthai AS trangthai_hocphi,
 a.masv, b.sobienlai, b.ngaythu, d.hodem, d.ten, b.namhoc, b.hocky from table_lophocphan AS c, table_svlophocphan AS a, table_hocphi AS b, table_sinhvien AS d where   a.idlop = c.id AND a.masv = b.masv AND d.masv = a.masv AND (a.trangthai = 1 OR a.trangthai = 2) AND b.trangthai = 0 
 AND a.hocky =? AND a.namhoc = ? AND b.hocky =? AND b.namhoc = ? ORDER BY a.masv', [$hocky, $namhoc, $hocky, $namhoc]);

        return compact('tructrac1', 'tructrac2', 'matlop');
    }

    public function fixTuitionIssue(TuitionIssueCorrectionDTO $dto)
    {
        return DB::update('UPDATE table_svlophocphan SET trangthai = 1 WHERE hocphan_id = ? AND masv = ? AND namhoc = ? AND hocky = ?', [$dto->hocphan_id, $dto->maSV, $dto->namhoc, $dto->hocky]);
    }

    public function getTuitionIssuesType2($namhoc, $hocky)
    {
        // Fix N+1: dùng 1 query với NOT EXISTS thay vì foreach + N queries riêng lẻ
        // Lấy tất cả SV có trangthai=0 (chưa nộp HP) trong svlophocphan
        // nhưng KHÔNG có bản ghi tương ứng trong table_hocphi cho cùng masv+hocphan_id
        $tructrac2 = DB::select("
            SELECT a.masv, a.hocphan_id,
                   '' AS tenlop, '' AS hodem, '' AS ten,
                   a.namhoc, a.hocky
            FROM table_svlophocphan AS a
            JOIN table_lophocphan AS b ON a.idlop = b.id
            WHERE a.trangthai = 0
              AND b.lhp_id IS NULL
              AND a.namhoc = ?
              AND a.hocky = ?
              AND NOT EXISTS (
                  SELECT 1 FROM table_hocphi AS hp
                  WHERE hp.masv = CONVERT(a.masv USING utf8) COLLATE utf8_unicode_ci
                    AND hp.hocphan_id = a.hocphan_id
                    AND hp.namhoc = ?
                    AND hp.hocky = ?
              )
        ", [$namhoc, $hocky, $namhoc, $hocky]);

        return $tructrac2;
    }

    public function getTuyenSinhRiengData(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];
        $tsr = DB::select('SELECT masv FROM table_sinhvien_tuyensinhrieng WHERE namhoc = ? AND hocky=?', [$namhoc, $hocky]);
        $tsr_details = [];

        foreach ($tsr as $t) {
            $dstsr = DB::select('SELECT SUM(d.soTC) AS sum, b.masv,b.hodem, b.ten,b.ngaysinh,b.gioitinh, c.tenlop, a.masv, f.* FROM table_svlophocphan AS a, table_lophocphan AS e, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_sinhvien_tuyensinhrieng AS f 
            WHERE f.masv = a.masv AND a.namhoc=? AND a.hocky=? AND f.namhoc=? AND f.hocky=? AND a.masv = b.masv AND e.id = a.idlop AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND a.masv = ? AND e.lhp_id is null ', [$dto->namhoc, $dto->hocky, $dto->namhoc, $dto->hocky, $t->masv]);

            $dstsr_loaitru_tienganhdubi = DB::select('SELECT SUM(d.soTC) AS sum,  b.masv,b.hodem, b.ten,b.ngaysinh,b.gioitinh, e.tenlop AS tenlophp, c.tenlop, a.masv, f.* FROM table_svlophocphan AS a, table_lophocphan AS e, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_sinhvien_tuyensinhrieng AS f 
            WHERE f.masv = a.masv AND a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND e.id = a.idlop AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND a.masv = ? AND e.lhp_id is null AND d.id = 11', [$dto->namhoc, $dto->hocky, $t->masv]);

            $dstsr_loaitru_gdtc = DB::select('SELECT SUM(d.soTC) AS sum,  b.masv,b.hodem, b.ten,b.ngaysinh,b.gioitinh, e.tenlop AS tenlophp, c.tenlop, a.masv, f.* FROM table_svlophocphan AS a, table_lophocphan AS e, table_sinhvien AS b, table_lopsh AS c, table_hocphan AS d, table_sinhvien_tuyensinhrieng AS f 
            WHERE f.masv = a.masv AND a.namhoc=? AND a.hocky=? AND a.masv = b.masv AND e.id = a.idlop AND b.lopsh_id = c.id AND d.id = a.hocphan_id AND a.masv = ? AND e.lhp_id is null AND (d.id = 8 OR d.id = 18)', [$dto->namhoc, $dto->hocky, $t->masv]);

            $tsr_details[$t->masv] = [
                'dstsr' => $dstsr,
                'dstsr_loaitru_tienganhdubi' => $dstsr_loaitru_tienganhdubi,
                'dstsr_loaitru_gdtc' => $dstsr_loaitru_gdtc,
            ];
        }

        return ['tsr' => $tsr, 'tsr_details' => $tsr_details];
    }

    public function getDiscounts(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];

        return DB::select('SELECT a.ghichu AS aghichu, a.*, b.* FROM table_hocphi_giam AS a, table_sinhvien as b WHERE a.masv = b.masv AND a.hocky = ? AND a.namhoc = ?', [$hocky, $namhoc]);
    }

    public function getExemptions(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];

        return DB::select('SELECT a.*, b.*,c.tenlop FROM table_hocphi_miengiam AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id = c.id AND a.hocky = ? AND a.namhoc = ? ORDER BY c.tenlop', [$hocky, $namhoc]);
    }

    public function getFullExemptions()
    {
        return DB::select('SELECT masv, namhoc, hocky FROM table_hocphi_miengiam');
    }

    public function getExemptionsByNamHocHocKy($namhoc, $hocky)
    {
        return DB::select('SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?', [$namhoc, $hocky]);
    }

    public function getExtensions(TuitionStatsQueryDTO $dto)
    {
        $termInfo = $this->applySessionOverrides(new AcademicContextDTO($dto->namhoc, $dto->hocky));
        $namhoc = $termInfo['id'];
        $hocky = $termInfo['hocky'];

        return DB::select('SELECT a.*, b.*,c.tenlop FROM table_hocphi_giahan AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id = c.id AND a.hocky = ? AND a.namhoc = ? ORDER BY a.masv DESC', [$hocky, $namhoc]);
    }

    public function getExtensionsSimple($namhoc, $hocky)
    {
        return DB::select('SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?', [$namhoc, $hocky]);
    }

    public function getPaidStudentsSimple($namhoc, $hocky)
    {
        return DB::select('SELECT masv FROM table_hocphi WHERE hocky =' . $hocky . ' AND namhoc = ' . $namhoc . ' GROUP BY masv');
    }

    public function removeExtension($masv, $namhoc, $hocky)
    {
        return DB::update('DELETE FROM table_hocphi_giahan WHERE masv = ? AND namhoc = ? AND hocky = ?', [$masv, $namhoc, $hocky]);
    }

    public function addExtension($masv, $mota, $namhoc, $hocky)
    {
        return DB::update('INSERT INTO table_hocphi_giahan(masv, description, namhoc, hocky) VALUES(?,?,?,?)', [$masv, $mota, $namhoc, $hocky]);
    }

    public function getKhoiLuongSV($masv, $namhoc, $hocky)
    {
        return DB::table('table_svlophocphan')
            ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->where('table_svlophocphan.masv', $masv)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_svlophocphan.hocky', $hocky)
            ->whereNull('table_lophocphan.lhp_id')
            ->select(DB::raw('SUM(table_hocphan.sotc) as sotc, COUNT(table_hocphan.id) as sohocphan'))->first();
    }

    public function getDSSVLSH($lopshId, $namhoc, $hocky)
    {
        return DB::select('SELECT DISTINCT(a.masv), b.hodem, b.ten, b.email, c.tenlop, b.nganh_id, b.khoahoc_id FROM table_svlophocphan AS a, table_sinhvien AS b, table_lopsh AS c WHERE a.masv = b.masv AND b.lopsh_id =  c.id AND  a.hocky =' . $hocky . ' AND a.namhoc = ' . $namhoc . ' AND c.id = ' . $lopshId);
    }

    public function getLopSHById($lopshId)
    {
        return DB::select('SELECT b.id AS bid, a.*, b.tenlop FROM table_giangvien AS a, table_lopsh AS b WHERE a.id = b.gv_id AND b.id = ' . $lopshId);
    }

    public function getLopSHByGV($gvId)
    {
        return DB::select('SELECT id FROM table_lopsh WHERE gv_id = ? ', [$gvId]);
    }

    /**
     * Get all administrative classes.
     *
     * @return Collection
     */
    public function getAllLopSinhHoat(): Collection
    {
        return DB::table('table_lopsh')->get();
    }

    /**
     * Get tuition fee reduction records for an academic term.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return Collection
     */
    public function getFeeReductionsByTerm($namhoc, $hocky): Collection
    {
        return DB::table('table_hocphi_giam')
            ->where('hocky', $hocky)
            ->where('namhoc', $namhoc)
            ->get();
    }

    /**
     * Get health insurance fee descriptions keyed by student code.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getBhytDescriptionsByTerm($namhoc, $hocky): array
    {
        $bhytList = DB::table('table_hocphi_bhyt')
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->get();
        $bhytDiengiai = [];

        foreach ($bhytList as $item) {
            $bhytDiengiai[$item->masv] = $item->diengiai;
        }

        return $bhytDiengiai;
    }

    /**
     * Compute first-attempt credits and unit price for exempted students.
     *
     * @param iterable $miengiam
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return array
     */
    public function getExemptionDetailsForStudents(iterable $miengiam, $namhoc, $hocky): array
    {
        $details = [];

        foreach ($miengiam as $item) {
            $sotc = DB::table('table_svlophocphan')
                ->join('table_hocphan', 'table_svlophocphan.hocphan_id', '=', 'table_hocphan.id')
                ->join('table_lophocphan', 'table_lophocphan.id', '=', 'table_svlophocphan.idlop')
                ->where('table_svlophocphan.masv', $item->masv)
                ->where('table_svlophocphan.namhoc', $namhoc)
                ->where('table_svlophocphan.hocky', $hocky)
                ->where('table_svlophocphan.lanhoc', 1)
                ->whereNull('table_lophocphan.lhp_id')
                ->sum('table_hocphan.soTC');

            $dongia = Nganh::join('table_hocphi_dongia', 'table_hocphi_dongia.nganh_id', '=', 'table_nganh.id')
                ->join('table_sinhvien', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
                ->where('table_hocphi_dongia.namhoc', $namhoc)
                ->where('table_hocphi_dongia.hocky', $hocky)
                ->where('table_sinhvien.masv', $item->masv)
                ->select('table_hocphi_dongia.dongia_hocmoi')
                ->first();

            $details[$item->masv] = [
                'sotc' => $sotc,
                'dongia_hocmoi' => $dongia ? $dongia->dongia_hocmoi : 0,
            ];
        }

        return $details;
    }

    /**
     * Find basic student profile by student code.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findStudentBasicByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->select('masv', 'hodem', 'ten')
            ->first();
    }

    /**
     * Check whether a student already has a tuition extension in a term.
     *
     * @param string $masv
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return bool
     */
    public function hasExtensionForTerm(string $masv, $namhoc, $hocky): bool
    {
        return DB::table('table_hocphi_giahan')
            ->where('masv', $masv)
            ->where('namhoc', $namhoc)
            ->where('hocky', $hocky)
            ->exists();
    }

    /**
     * Get distinct enrolled students in a term for tuition debt caching.
     *
     * @param mixed $namhoc
     * @param mixed $hocky
     *
     * @return Collection
     */
    public function getEnrolledStudentsForTuitionCache($namhoc, $hocky): Collection
    {
        return DB::table('table_svlophocphan AS a')
            ->join('table_sinhvien AS b', 'a.masv', '=', 'b.masv')
            ->join('table_lopsh AS c', 'b.lopsh_id', '=', 'c.id')
            ->where('a.hocky', $hocky)
            ->where('a.namhoc', $namhoc)
            ->distinct()
            ->select('a.masv', 'b.hodem', 'b.ten', 'b.email', 'c.tenlop', 'b.nganh_id')
            ->get();
    }

    /**
     * Build tuition unit price lookup map keyed by major and cohort IDs.
     *
     * @param mixed $namhoc
     *
     * @return array
     */
    public function getUnitPriceMapByNamHoc($namhoc): array
    {
        $rows = DB::select(
            'SELECT a.*, b.*, c.id as nganh_id FROM table_hocphi_dongia AS a, table_hocphi_dongia_linhvuc AS b, table_nganh AS c WHERE a.linhvuc = b.id AND a.linhvuc = c.linhvuc AND a.namhoc = ?',
            [$namhoc]
        );
        $map = [];

        foreach ($rows as $row) {
            $map[$row->nganh_id . '_' . $row->id_khoahoc] = $row;
        }

        return $map;
    }
}
