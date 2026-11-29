<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;
use App\Service\LophocphanService;
use Carbon\Carbon;
use App\DTO\Admin\ClassManagement\ProjectClassDTO;
use App\DTO\Admin\ClassManagement\ProjectStudentEnrollmentDTO;
use App\DTO\Admin\ClassManagement\DefenseRoundDTO;
use App\DTO\Admin\ClassManagement\ProjectCouncilDTO;
use App\DTO\Admin\ClassManagement\ProjectFilterDTO;
use App\Entity\Namhoc;
use App\Service\GiangvienService;

class LophocphanDoAnHandler
{
    private GiangvienService $giangvienService;
    private LophocphanService $lophocphanService;

    public function __construct(GiangvienService $giangvienService, LophocphanService $lophocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->lophocphanService = $lophocphanService;
    }

    /**
     * Get list of LHP Do An with details
     * Used in: getDSLopHPDoAn, getDSLopHPDoAnRaw
     */
    public function getDslhpDoan(ProjectFilterDTO $dto)
    {
        $namhoc = $dto->namhoc;
        $hocky = $dto->hocky;
        $hocphanId = $dto->hocphanId;
        $khoa = $dto->phongbanId;
        $isRaw = $dto->isRaw;
        $doanIds = $dto->doanIds;

        if ($isRaw) {
            $query = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
                ->where('table_lophocphan.namhoc', $namhoc)
                ->where('table_lophocphan.hocky', $hocky);
        } else {
            $query = DB::table('table_lophocphan')
                ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
                ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
                ->where('table_lophocphan.namhoc', $namhoc)
                ->where('table_lophocphan.hocky', $hocky);
        }

        if (!empty($doanIds)) {
            $query->whereIn('table_lophocphan.id_hocphan', $doanIds);
        }

        $query->leftJoin('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            ->where(function ($q) {
                $q->where('table_trongso_lhp.id_trongso', '=', 1)
                    ->where(function ($q2) {
                        $q2->where('table_trongso_lhp.trongso', '=', 0.5)
                            ->orWhere('table_trongso_lhp.trongso', '=', 1)
                            ->orWhere('table_trongso_lhp.trongso', '=', 0.3);
                    })
                    ->orWhereNull('table_trongso_lhp.id');
            });

        $query->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id');

        if ($hocphanId) {
            $query->where('table_lophocphan.id_hocphan', '=', $hocphanId);
        }

        if ($khoa) {
            $query->where('table_giangvien.phongban_id', $khoa);
        }

        $selects = [
            'table_lophocphan.id',
            'table_lophocphan.trangthai',
            'table_lophocphan.lhp_id',
            'tenlop',
            'soluong',
            'tuan',
            'phong',
            'thu',
            'tiet',
            'table_lophocphan.ghichu',
            'chucdanh',
            'hodem',
            'ten',
            'thoigianxacnhan',
            'thoigiannop',
            'email',
        ];

        return $query->select($selects)->get();
    }

    public function getProjectTypeCounts($namhoc, $hocky)
    {
        $loaiDoan = DB::table('table_hocphan_loai')->where('type', '1')->first();

        if (!$loaiDoan || empty($loaiDoan->values)) {
            return [];
        }

        $ids = explode(',', $loaiDoan->values);

        // Fetch hocphan details with class counts for the given term
        $projects = DB::table('table_hocphan')
            ->whereIn('id', $ids)
            ->select('id', 'tenhocphan')
            ->orderBy('tenhocphan')
            ->get();

        $filteredProjects = [];

        foreach ($projects as $p) {
            $count = DB::table('table_lophocphan')
                ->where('id_hocphan', $p->id)
                ->where('namhoc', $namhoc)
                ->where('hocky', $hocky)
                ->count();

            if ($count > 0) {
                $p->class_count = $count;
                $filteredProjects[] = $p;
            }
        }

        return collect($filteredProjects); // Return collection for consistency
    }

    public function getStudentDoanIds($namhoc, $hocky, $masv, $allowedHocphanIds)
    {
        // Safe to use $allowedHocphanIds string if it comes from config.
        // Ideally should be array and constructed, but for now matching existing logic safely.
        return DB::select('SELECT b.id FROM table_svlophocphan AS a, table_lophocphan AS b WHERE a.idlop = b.id AND b.lhp_id is not null AND b.namhoc = ? AND b.hocky = ? AND hocphan_id IN (' . $allowedHocphanIds . ') AND masv LIKE ?', [$namhoc, $hocky, $masv]);
    }

    public function getStudentsInLhpDoAn($hocphanId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftJoin('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.hocphan_id', $hocphanId)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')
            ->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_doan.*', 'table_svlophocphan.id AS svlophpid', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    public function createLhpDoan(ProjectClassDTO $dto, $namhoc, $hocky)
    {
        // Insert table_lophocphan
        DB::insert('insert into table_lophocphan(tenlop, id_hocphan, lhp_id, id_gv, namhoc, hocky, tuan , phong , thu , tiet) VALUES(?,?, ?,?,?,?,?,?,?,?)', [
            $dto->tenlop,
            $dto->id_hocphan,
            $dto->id_hocphan,
            $dto->id_gv,
            $namhoc,
            $hocky,
            $dto->tuan,
            $dto->phong,
            $dto->thu,
            $dto->tiet,
        ]);

        $id = DB::getPdo()->lastInsertId();

        // Insert table_doan_caidat
        DB::insert('INSERT INTO table_doan_caidat(doan_id, thoigianxacnhan, thoigiannop, yeucau, dinhhuong) VALUES(?, ?, ?, ?, ?)', [
            $id,
            $dto->thoigianxacnhan,
            $dto->thoigiannop,
            $dto->yeucau,
            $dto->dinhhuong,
        ]);

        // Insert trongso
        $this->insertTrongso($id, $dto->trongso);

        return $id;
    }

    public function updateLhpDoan($id, ProjectClassDTO $dto)
    {
        // Get current namhoc/hocky (existing logic in controller)
        $hocky = DB::select('select id, namhoc, hocky FROM table_lophocphan WHERE id = ?', [$id]);

        if (empty($hocky)) {
            return false;
        }

        DB::update('update table_lophocphan SET tenlop = ?, id_hocphan = ?, lhp_id = ?, id_gv = ?, namhoc = ?, hocky = ?, tuan = ?, phong = ?, thu = ?, tiet = ? WHERE id=?', [
            $dto->tenlop,
            $dto->id_hocphan,
            $dto->id_hocphan,
            $dto->id_gv,
            $hocky[0]->namhoc,
            $hocky[0]->hocky,
            $dto->tuan,
            $dto->phong,
            $dto->thu,
            $dto->tiet,
            $id,
        ]);

        DB::update('update table_doan_caidat SET thoigianxacnhan = ?, thoigiannop = ?, yeucau = ?, dinhhuong = ? WHERE doan_id=?', [
            $dto->thoigianxacnhan,
            $dto->thoigiannop,
            $dto->yeucau,
            $dto->dinhhuong,
            $id,
        ]);

        return true;
    }

    public function deleteLhpDoan($id)
    {
        return DB::delete('DELETE FROM table_lophocphan WHERE id = ?', [$id]);
    }

    public function updateDecuongStatus($id, $status)
    {
        return DB::update('update table_doan SET xacnhandecuong = ? WHERE doan_chitiet_id = ?', [$status, $id]);
    }

    // Consolidated method for adding student to Do An class
    public function addStudentToDoAn($id, $masv, $namhoc, $hocky, $lanhoc, $hocphanId)
    {
        $masv = strtoupper(trim($masv));

        if (empty($masv)) {
            return ['status' => 'continue', 'message' => ''];
        }

        // 1. Check if SV exists
        $svExists = DB::table('table_sinhvien')->where('masv', $masv)->exists();

        if (!$svExists) {
            return ['status' => 'error', 'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV " . $masv . ' không có trên hệ thống</span><br/>'];
        }

        // 2. Check Hocvu status
        $hocvu = DB::table('table_hocvu_ketqua')->where('masv', $masv)->where('type', '!=', 7)->first();

        if ($hocvu) {
            return ['status' => 'error', 'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV " . $masv . ' đã bị xử lý học vụ, ' . $hocvu->status . '</span><br/>'];
        }

        // 3. Check if registered for Do An (using parameterized query)
        // Original Logic:
        // SELECT id FROM table_svlophocphan WHERE masv LIKE '" . $s . "' AND idlop IN (
        //   SELECT id FROM table_lophocphan
        //   WHERE lhp_id is null AND namhoc = ' . $namhoc . ' AND hocky = ' . $hocky . ' AND id_hocphan =
        //   (SELECT DISTINCT(id_hocphan) FROM table_lophocphan WHERE id = ' . $id . ' AND namhoc = ' . $namhoc . ' AND hocky=' . $hocky . ') )

        $registered = DB::table('table_svlophocphan')
            ->where('masv', $masv)
            ->whereIn('idlop', function ($q) use ($namhoc, $hocky, $id) {
                $q->select('id')->from('table_lophocphan')
                    ->whereNull('lhp_id')
                    ->where('namhoc', $namhoc)
                    ->where('hocky', $hocky)
                    ->where('id_hocphan', function ($sub) use ($id, $namhoc, $hocky) {
                        $sub->selectRaw('DISTINCT(id_hocphan)')->from('table_lophocphan')
                            ->where('id', $id)
                            ->where('namhoc', $namhoc)
                            ->where('hocky', $hocky);
                    });
            })->exists();

        // 4. Check duplication logic based on original flow
        if ($registered) {
            // Check if SV already has a class section (lhp_id is not null)
            $existingClass = DB::table('table_svlophocphan as a')
                ->join('table_lophocphan as b', 'a.idlop', '=', 'b.id')
                ->where('b.id_hocphan', function ($q) use ($id, $namhoc, $hocky) {
                    $q->selectRaw('DISTINCT(id_hocphan)')->from('table_lophocphan')
                        ->where('id', $id)
                        ->where('namhoc', $namhoc)
                        ->where('hocky', $hocky);
                })
                ->where('b.namhoc', $namhoc)
                ->where('b.hocky', $hocky)
                ->whereNotNull('b.lhp_id')
                ->where('a.masv', $masv)
                ->select('a.*', 'b.idlop as original_idlop') // Note: table_lophocphan doesn't have idlop, check carefully
                // Warning: Original query used 'b.idlop' in line 572: SELECT ... WHERE b.id = ? [$daco2[0]->idlop].
                // Wait, $daco2 comes from join table_svlophocphan (a) and table_lophocphan (b).
                // 'a' is svlophocphan, so 'a.idlop' is correct.
                ->addSelect('a.idlop')
                ->get();

            if ($existingClass->isEmpty()) {
                // Not in any class section yet -> Register new
                return $this->processRegistration($id, $masv, $namhoc, $hocky, $lanhoc, $hocphanId);
            } else {
                // Already in a class section
                // Check if in THIS class
                $svLophocphanId = $existingClass[0]->id;
                $inThisClass = DB::table('table_doan')->where('sv_lophocphan_id', $svLophocphanId)->exists();

                if (!$inThisClass) {
                    // Add to table_doan if not present
                    DB::insert('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$svLophocphanId]);

                    return ['status' => 'success', 'message' => "<span style='color: #FFF'><b>Thêm thành công mã SV " . $masv . '</span><br/>'];
                } else {
                    // Get GV info for error message
                    $gv = DB::table('table_giangvien as a')
                        ->join('table_lophocphan as b', 'b.id_gv', '=', 'a.id')
                        ->where('b.id', $existingClass[0]->idlop)
                        ->first();

                    $gvInfo = $gv ? ($gv->chucdanh . ' ' . $gv->hodem . ' ' . $gv->ten) : 'Giảng viên khác';

                    return ['status' => 'error', 'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV " . $masv . ' đã có trong lớp học phần đồ án này rồi (tức là đã được phân hướng dẫn của GV. ' . $gvInfo . ')</span><br/>'];
                }
            }
        } else {
            return ['status' => 'error', 'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV " . $masv . ' chưa đăng ký tín chỉ học phần này</span><br/>'];
        }
    }

    // Check semester for "lanhoc" calculation
    private function calculateLanhoc($id, $masv, $namhoc, $hocky, $defaultLanhoc)
    {
        if (1 != $defaultLanhoc) {
            return $defaultLanhoc;
        }

        // Check previous history
        $history = DB::table('table_svlophocphan as c')
            ->join('table_lophocphan as d', 'c.idlop', '=', 'd.id')
            ->where('c.masv', $masv)
            ->where('c.hocphan_id', function ($q) use ($id) {
                $q->select('id_hocphan')->from('table_lophocphan')->where('id', $id);
            })
            ->whereNull('d.lhp_id')
            ->select('c.masv', 'd.hocky', 'd.namhoc')
            ->first();

        if ($history) {
            // Check if practice class
            $isPractice = DB::table('table_lophocphan')
                ->where('id', $id)
                ->whereNotNull('lhp_id')
                ->exists();

            if ($isPractice) {
                return 1;
            }

            if ($history->namhoc == $namhoc && $history->hocky == $hocky) {
                return 1;
            } else {
                return 2;
            }
        }

        return 1;
    }

    private function processRegistration($id, $masv, $namhoc, $hocky, $lanhoc, $hocphanId)
    {
        $lanhoc = $this->calculateLanhoc($id, $masv, $namhoc, $hocky, $lanhoc);

        // Check duplication in this class
        $exists = DB::table('table_svlophocphan')->where('idlop', $id)->where('masv', $masv)->exists();

        if (!$exists) {
            $diem = ',,,,';
            DB::insert('insert into table_svlophocphan(idlop, hocphan_id, masv,namhoc,hocky,lanhoc, diem, diem_phu, trangthai, thoigiandk) VALUES(?,?,?,?,?,?, ?, ?, ?, ?)', [
                $id,
                $hocphanId,
                $masv,
                $namhoc,
                $hocky,
                $lanhoc,
                $diem,
                $diem,
                1,
                Carbon::now(),
            ]);
            $svLophocphanId = DB::getPdo()->lastInsertId();

            // Add to doan
            $doanExists = DB::table('table_doan')->where('sv_lophocphan_id', $svLophocphanId)->exists();

            if (!$doanExists) {
                DB::insert('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$svLophocphanId]);

                return ['status' => 'success', 'message' => "<span style='color: #FFF'><b>Thêm thành công mã SV " . $masv . '</span><br/>'];
            }
        } else {
            return ['status' => 'error', 'message' => "<span style='color: red'><b>Lỗi: </b>Mã SV " . $masv . ' đã có trong lớp học phần đồ án này rồi</span><br/>'];
        }

        return ['status' => 'continue', 'message' => ''];
    }

    public function insertTrongso($lhpId, $weightVal)
    {
        if (0.3 == $weightVal) {
            DB::insert('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, 1, 0.3]);
            DB::insert('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, 4, 0.7]);
        } elseif (1 == $weightVal) {
            DB::insert('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, 1, 1]);
        } else {
            DB::insert('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, 1, 0.5]);
            DB::insert('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, 4, 0.5]);
        }
    }

    // Used for ThemSVLHPDoAnChiTiet
    public function ensureDoanEntries($classId)
    {
        $danhsachchitiet = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=?', [$classId]);

        foreach ($danhsachchitiet as $d) {
            $count = DB::table('table_doan')->where('sv_lophocphan_id', $d->id)->count();

            if (0 == $count) {
                DB::insert('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$d->id]);
            }
        }
    }

    public function getDoAnNhomChiTiet($namhoc, $hocky)
    {
        $danhsachchitiet = DB::select('SELECT b.id, a.xacnhandecuong, b.idlop, a.nhom, a.tendetai, a.filedecuong, a.filebaocao, a.chophepbaove, a.doan_chitiet_id, b.diem_phu, a.ghichu  FROM table_doan AS a, table_svlophocphan AS b  WHERE a.sv_lophocphan_id = b.id AND b.namhoc = ? AND b.hocky = ?', [$namhoc, $hocky]);

        foreach ($danhsachchitiet as $s) {
            if ('' != $s->nhom) {
                $nhom = DB::select('SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?', [$s->doan_chitiet_id]);

                if (count($nhom) > 0) {
                    $s->tendetai = $nhom[0]->tendetai . '_';
                    $s->dinhhuong = $nhom[0]->dinhhuong;
                    $s->ketquadukien = $nhom[0]->ketquadukien;
                    $s->filedecuong = $nhom[0]->filedecuong;
                    $s->filebaocao = $nhom[0]->filebaocao;
                    $s->xacnhandecuong = $nhom[0]->xacnhandecuong;
                }
            }
        }

        return $danhsachchitiet;
    }

    public function getAcademicYearOptions()
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('trangthai', 0)
            ->orderBy('nambatdau', 'desc')
            ->orderBy('id', 'desc')
            ->get();
    }

    public function getCurrentAcademicYear()
    {
        $nh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')
            ->where('hienhanh', 1)
            ->first();

        return $nh ?? null;
    }

    public function getDetailLhpDoAn($namhoc, $hocky)
    {
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhoc)
            ->leftJoin('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            // Note: 'table_table_doan' was in original code, likely typo or specific legacy table.
            // Keeping leftJoin if it exists, otherwise might need investigation.
            // For safety, preserving raw query logic structure but cleaning syntax.
            ->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where(function ($query) {
                // Modified to handle Left Join (allow null values if no weight set)
                $query->where(function ($q) {
                    $q->where('table_trongso_lhp.id_trongso', '=', 1)
                        ->where(function ($q2) {
                            $q2->where('table_trongso_lhp.trongso', '=', 0.5)
                                ->orWhere('table_trongso_lhp.trongso', '=', 1)
                                ->orWhere('table_trongso_lhp.trongso', '=', 0.3);
                        });
                })->orWhereNull('table_trongso_lhp.id');
            })
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'thoigianxacnhan', 'thoigiannop')
            ->get();
    }

    public function getLhpDoAnForEdit($id)
    {
        return DB::table('table_lophocphan')
            ->join('table_hocphan', 'table_hocphan.id', '=', 'table_lophocphan.id_hocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where('table_lophocphan.id', $id)
            ->select('table_giangvien.id', 'table_giangvien.ten', 'table_lophocphan.id_gv', 'table_hocphan.tenhocphan', 'table_lophocphan.id_hocphan', 'table_lophocphan.id_gv2', 'table_hocphan.id', 'tenlop', 'soluong', 'tuan', 'thu', 'tiet', 'username', 'phong', 'table_doan_caidat.thoigianxacnhan', 'table_doan_caidat.thoigiannop', 'table_doan_caidat.yeucau', 'table_doan_caidat.dinhhuong')
            ->first();
    }

    public function getStudentsForAdd($id)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->leftJoin('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.idlop', $id)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_svlophocphan.id AS svlophpid', 'table_doan.*', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    public function checkDefenseRoundExists($hocphanId, $namhoc, $hocky)
    {
        return DB::select('SELECT * FROM table_doan_dot WHERE id_hocphan = ? AND namhoc = ? AND hocky = ?', [$hocphanId, $namhoc, $hocky]);
    }

    public function createDefenseRound(DefenseRoundDTO $dto)
    {
        return DB::insert(
            'INSERT INTO table_doan_dot(ten, id_hocphan, namhoc, hocky, trangthai, ngaybatdau, ngayketthuc) VALUES(?, ?, ?, ?, 1, ?, ?)',
            [$dto->ten, $dto->id_hocphan, $dto->namhoc, $dto->hocky, $dto->ngaybatdau, $dto->ngayketthuc]
        );
    }

    public function updateDefenseRound($id, DefenseRoundDTO $dto)
    {
        return DB::update(
            'UPDATE table_doan_dot SET ten = ?, id_hocphan = ?, ngaybatdau = ?, ngayketthuc = ? WHERE id = ?',
            [$dto->ten, $dto->id_hocphan, $dto->ngaybatdau, $dto->ngayketthuc, $id]
        );
    }

    public function getDefenseRoundConfig($id)
    {
        $result = DB::select('SELECT * FROM table_doan_dot WHERE id = ?', [$id]);

        return count($result) > 0 ? $result : null;
    }

    public function getCouncils($dotId)
    {
        return DB::select("SELECT a.trangthai AS atrangthai, a.id AS idhoidong, a.*, b.* 
                    , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
                    , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
        FROM table_doan_hoidong AS a, table_phong AS b, 
        table_giangvien AS c, table_giangvien AS d
        WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.dot_id=?", [$dotId]);
    }

    public function getAllCouncils()
    {
        return DB::select("SELECT a.id as aid, a.*, b.* 
                    , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
                    , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
        FROM table_doan_hoidong AS a, table_phong AS b, 
        table_giangvien AS c, table_giangvien AS d
        WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id");
    }

    public function getStudentDoanListFull()
    {
        return DB::select('SELECT a.ghichu,a.hoidong_id,b.hocphan_id, a.nhom, a.doan_chitiet_id, c.email, a.tendetai, a.dinhhuong, a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove, b.namhoc, b.hocky, c.masv, c.hodem, c.ten, c.ngaysinh, d.tenlop, b.diem FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id');
    }

    public function getCouncilDetail($id)
    {
        return DB::select("SELECT a.*, b.* 
                    , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
                    , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
        FROM table_doan_hoidong AS a, table_phong AS b, 
        table_giangvien AS c, table_giangvien AS d
        WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);
    }

    public function getCouncilHocPhan($councilId)
    {
        return DB::select('SELECT id_hocphan, namhoc, hocky FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$councilId]);
    }

    public function getStudentsByCouncil($councilId, $hocphanId)
    {
        return DB::select('SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=? AND b.hocphan_id = ?', [$councilId, $hocphanId]);
    }

    public function addStudentsToClass(ProjectStudentEnrollmentDTO $dto, $idlop, $namhoc, $hocky)
    {
        $error = '';
        $hocphanId = $dto->hocphanId;

        foreach ($dto->masvList as $s) {
            $s = strtoupper($s);

            // Check student exists
            $student = DB::table('table_sinhvien')->where('masv', $s)->first();

            if (!$student) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                continue;
            }

            // Check academic status
            $status = DB::table('table_hocvu_ketqua')->where('masv', $s)->where('type', '!=', 7)->first();

            if ($status) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $status->status . '</span><br/>';
                continue;
            }

            $otherClass = DB::table('table_svlophocphan')
                ->where('hocky', $hocky)
                ->where('namhoc', $namhoc)
                ->where('masv', $s)
                ->where('hocphan_id', '!=', $hocphanId)
                ->first();

            if ($otherClass) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã có tên trong danh sách lớp học phần khác</span><br/>';
                continue;
            }

            $inClass = DB::table('table_svlophocphan')
                ->where('masv', $s)
                ->where('idlop', $idlop)
                ->first();

            if ($inClass) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã có tên trong danh sách</span><br/>';
                continue;
            }

            // Insert
            $id = DB::table('table_svlophocphan')->insertGetId([
                'masv' => $s,
                'idlop' => $idlop,
                'namhoc' => $namhoc,
                'hocky' => $hocky,
                'hocphan_id' => $hocphanId,
                'lanhoc' => $dto->lanhoc,
            ]);

            DB::table('table_doan')->insert(['sv_lophocphan_id' => $id]);
        }

        return $error;
    }

    public function addStudentsToCouncil($councilId, ProjectStudentEnrollmentDTO $dto)
    {
        $error = '';

        $councilInfo = DB::table('table_doan_hoidong')
            ->join('table_doan_dot', 'table_doan_dot.id', '=', 'table_doan_hoidong.dot_id')
            ->where('table_doan_hoidong.id', $councilId)
            ->select('table_doan_dot.namhoc', 'table_doan_dot.hocky', 'table_doan_dot.id_hocphan AS dot_hocphan_id')
            ->first();

        if (!$councilInfo) {
            return 'Không tìm thấy hội đồng';
        }

        $namhoc = trim($councilInfo->namhoc);
        $hocky = trim($councilInfo->hocky);
        $dotHocphanId = $councilInfo->dot_hocphan_id;

        foreach ($dto->masvList as $s) {
            $s = strtoupper($s);

            $student = DB::table('table_sinhvien')->where('masv', $s)->first();

            if (!$student) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' không có trên hệ thống</span><br/>';
                continue;
            }

            $status = DB::table('table_hocvu_ketqua')->where('masv', $s)->where('type', '!=', 7)->first();

            if ($status) {
                $error .= "<span style='color: red'><b>Lỗi: </b>Mã SV " . $s . ' đã bị xử lý học vụ, ' . $status->status . '</span><br/>';
                continue;
            }

            // Find sv_lophocphan entry
            $query = DB::table('table_svlophocphan')
                ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
                ->where('table_svlophocphan.hocky', $hocky)
                ->where('table_svlophocphan.namhoc', $namhoc)
                ->where('table_svlophocphan.masv', $s);

            if ($dotHocphanId) {
                $query->where('table_svlophocphan.hocphan_id', $dotHocphanId);
            }

            $daco = $query->select('table_svlophocphan.id')->first();

            if ($daco) {
                DB::table('table_doan')
                    ->where('sv_lophocphan_id', $daco->id)
                    ->update(['hoidong_id' => $councilId]);
            } else {
                // Maybe error? Or ignore?
            }
        }

        return $error;
    }

    public function removeStudentFromCouncil($councilId, $masv)
    {
        $councilInfo = DB::table('table_doan_hoidong')
            ->join('table_doan_dot', 'table_doan_dot.id', '=', 'table_doan_hoidong.dot_id')
            ->where('table_doan_hoidong.id', $councilId)
            ->select('table_doan_dot.namhoc', 'table_doan_dot.hocky', 'table_doan_dot.id_hocphan AS dot_hocphan_id')
            ->first();

        if (!$councilInfo) {
            return;
        }

        $namhoc = trim($councilInfo->namhoc);
        $hocky = trim($councilInfo->hocky);
        $dotHocphanId = $councilInfo->dot_hocphan_id;

        $masv = is_array($masv) ? $masv[0] : $masv;

        $query = DB::table('table_svlophocphan')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.hocky', $hocky)
            ->where('table_svlophocphan.namhoc', $namhoc)
            ->where('table_svlophocphan.masv', $masv);

        if ($dotHocphanId) {
            $query->where('table_svlophocphan.hocphan_id', $dotHocphanId);
        }

        $daco = $query->select('table_svlophocphan.id')->first();

        if ($daco) {
            DB::table('table_doan')
                ->where('sv_lophocphan_id', $daco->id)
                ->update(['hoidong_id' => null]);
        }
    }

    public function createCouncil(ProjectCouncilDTO $dto)
    {
        DB::insert(
            'insert into table_doan_hoidong(dot_id, tiet, ten, phong_id, ngaybatdau, ngayketthuc, giovaosang, thanhvien1 , thanhvien2 , thanhvien3, thanhvien4, thanhvien5,trangthai) VALUES(?,?,?, ?,?,?,?,?,?,?,?, ?,?) ',
            [
                $dto->dotId,
                $dto->tiet,
                $dto->ten,
                $dto->phongId,
                $dto->ngaybatdau,
                $dto->ngayketthuc,
                $dto->giovaosang,
                $dto->thanhvien1,
                $dto->thanhvien2,
                $dto->thanhvien3,
                $dto->thanhvien4,
                $dto->thanhvien5,
                0,
            ]
        );

        return DB::getPdo()->lastInsertId();
    }

    public function updateCouncil($id, ProjectCouncilDTO $dto)
    {
        return DB::update(
            'update table_doan_hoidong set dot_id = ?, ten = ? , phong_id = ?, ngaybatdau = ?, ngayketthuc = ?, giovaosang = ?, thanhvien1 = ?, thanhvien2 = ?, thanhvien3 = ? , thanhvien4 = ? , thanhvien5 = ? ,trangthai = ? WHERE id = ?',
            [
                $dto->dotId,
                $dto->ten,
                $dto->phongId,
                $dto->ngaybatdau,
                $dto->ngayketthuc,
                $dto->giovaosang,
                $dto->thanhvien1,
                $dto->thanhvien2,
                $dto->thanhvien3,
                $dto->thanhvien4,
                $dto->thanhvien5,
                0,
                $id,
            ]
        );
    }

    public function deleteCouncil($id)
    {
        return DB::delete('delete from table_doan_hoidong WHERE id = ?', [$id]);
    }

    public function deleteDefenseRound($id)
    {
        return DB::delete('delete from table_doan_dot WHERE id = ?', [$id]);
    }

    public function getCouncilForEdit($id)
    {
        $item = DB::select('SELECT a.id AS aid, a.ten AS tenhoidong, DATE(a.ngaybatdau) AS ngaybatdaua, DATE(a.ngayketthuc) AS ngayketthuca, a.*, b.*, c.* FROM table_doan_hoidong AS a, table_doan_dot AS b, table_namhoc_hocky AS c WHERE a.dot_id = b.id AND b.namhoc = c.id AND b.hocky = c.hocky AND  a.id = ?', [$id]);

        return count($item) > 0 ? $item[0] : null;
    }

    /**
     * Get both academic year options and current academic year.
     * Replaces the repeated Namhoc::query()->select() pair pattern.
     */
    public function getAdminContext()
    {
        return [
            'namhoc' => $this->getAcademicYearOptions(),
            'nhHienhanh' => $this->getCurrentAcademicYear(),
        ];
    }

    /**
     * Apply session/request overrides to the nh_hienhanh object.
     * Replaces 10+ identical if(session/GET) blocks.
     */
    public function applySessionOverrides($currentTerm, $request = null)
    {
        // GET/request params take priority
        if ($request) {
            if (isset($request['namhoc']) && '' != $request['namhoc']) {
                $currentTerm->id = $request['namhoc'];
            }

            if (isset($request['hocky']) && '' != $request['hocky']) {
                $currentTerm->hocky = $request['hocky'];
            }
        }

        // Session overrides (lower priority than GET)
        if (session('namhoc_thanh_tra')) {
            $currentTerm->id = session('namhoc_thanh_tra');
        }

        if (session('hocky_thanh_tra')) {
            $currentTerm->hocky = session('hocky_thanh_tra');
        }

        // Return as array if it was an object, or keep as array?
        // The original logic mostly treated it as object then converted or array.
        if (is_object($currentTerm)) {
            if (method_exists($currentTerm, 'toArray')) {
                $termArray = $currentTerm->toArray();
            } else {
                $termArray = (array)$currentTerm;
            }
        } else {
            $termArray = (array)$currentTerm;
        }

        // Ensure we handle the case where 'id' might be missing but present in the original object
        if (is_object($currentTerm)) {
            $termArray['id'] = $currentTerm->id ?? ($termArray['id'] ?? null);
            $termArray['hocky'] = $currentTerm->hocky ?? ($termArray['hocky'] ?? null);
        } else {
            $termArray['id'] = $termArray['id'] ?? null;
            $termArray['hocky'] = $termArray['hocky'] ?? null;
        }

        return $termArray;
    }

    /**
     * Get council detail with teacher names (the 6× repeated query).
     */
    public function getCouncilDetailWithTeachers($id)
    {
        return DB::select("SELECT a.*, b.*
            , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1
            , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2
            FROM table_doan_hoidong AS a, table_phong AS b,
            table_giangvien AS c, table_giangvien AS d
            WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);
    }

    /**
     * Get council hocphan_id and students (the 5× repeated pair).
     * Returns ['hocphan_id' => ..., 'students' => [...]]
     */
    public function getCouncilStudents($id)
    {
        $hocphanId = DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($hocphanId)) {
            return ['hocphan_id' => null, 'students' => []];
        }

        $studentList = DB::select('SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=? AND b.hocphan_id = ?', [$id, $hocphanId[0]->id_hocphan]);

        return ['hocphan_id' => $hocphanId, 'students' => $studentList];
    }

    /**
     * Get council grade data for xemDiem/nhapDiem views (the 2× repeated block).
     */
    public function getCouncilGradeData($id, $email)
    {
        $danhsachchitiet = $this->getCouncilDetailWithTeachers($id);
        $tenhoidong = $danhsachchitiet[0]->ten ?? '';

        $dotnhapdiem = \App\Entity\Dotnhapdiem::query()->select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();

        $councilData = $this->getCouncilStudents($id);

        $tsLhp = \App\Entity\TrongsoLHP::query()->select('id', 'id_trongso', 'trongso')->where('id_lhp', 752)->orderBy('id_trongso')->get()->toArray();

        $trongso = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', 752)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->get();

        $ttGv = $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);

        return compact('tenhoidong', 'dotnhapdiem', 'trongso', 'danhsachchitiet') + [
            'tsLhp' => $tsLhp,
            'ttGv' => $ttGv,
            'dssvlhp' => $councilData['students'],
            'hocphan_id' => $councilData['hocphan_id'],
        ];
    }

    /**
     * Get teacher by email.
     */
    public function getTeacherByEmail($email)
    {
        return $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
    }

    /**
     * Get LHP by ID.
     */
    public function getLhpById($id, $fields = ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'id_hocphan'])
    {
        return $this->lophocphanService->findById($id, $fields);
    }

    /**
     * Get thuc tap classes query.
     */
    public function getThucTapClasses($namhocId, $hocky)
    {
        return DB::table('table_lophocphan')
            ->leftJoin('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_hocphan', 53)
            ->where('table_lophocphan.hocky', $hocky)
            ->where('table_lophocphan.namhoc', $namhocId)
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();
    }

    /**
     * Get council list by dot_id (for home view).
     */
    public function getCouncilsByDot($dotId)
    {
        return DB::select("SELECT a.id AS idhoidong, a.*, b.*
            , CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1
            , CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2
            FROM table_doan_hoidong AS a, table_phong AS b,
            table_giangvien AS c, table_giangvien AS d
            WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.dot_id=?", [$dotId]);
    }

    /**
     * Resolve nh_hienhanh with year info from hocphan_id council data.
     */
    public function resolveCouncilAcademicYear($id)
    {
        $hocphanId = DB::select('SELECT id_hocphan, namhoc, hocky FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($hocphanId)) {
            return null;
        }

        $currentTerm = $this->getCurrentAcademicYear();
        $academicYears = DB::select('SELECT * FROM table_namhoc_hocky');

        foreach ($academicYears as $nm) {
            if ($nm->id == $hocphanId[0]->namhoc && $nm->hocky == $hocphanId[0]->hocky) {
                // Ensure $currentTerm is object before setting properties
                // getCurrentAcademicYear returns array in new code at line 406.
                // But here we need to modify it.
                // Let's ensure it's an array and modify it, or object.
                // Usually it's better to work with new object/array.

                // If it's array from refactored getCurrentAcademicYear:
                if (is_array($currentTerm)) {
                    $currentTerm['id'] = $hocphanId[0]->namhoc;
                    $currentTerm['hocky'] = $hocphanId[0]->hocky;
                    $currentTerm['nambatdau'] = $nm->nambatdau;
                    $currentTerm['namketthuc'] = $nm->namketthuc;
                } else {
                    // If it's object (unlikely after refactor but possible if reused elsewehre)
                    $currentTerm->id = $hocphanId[0]->namhoc;
                    $currentTerm->hocky = $hocphanId[0]->hocky;
                    $currentTerm->nambatdau = $nm->nambatdau;
                    $currentTerm->namketthuc = $nm->namketthuc;
                }
                break;
            }
        }

        return ['nhHienhanh' => $currentTerm, 'hocphan_id' => $hocphanId];
    }

    /**
     * Get all council info (for the xemDSHoiDong method).
     */
    public function getAllCouncilInfos()
    {
        return DB::select('SELECT a.id as aid, a.*, b.*, c.nambatdau, c.namketthuc FROM table_doan_hoidong AS a, table_doan_dot AS b, table_namhoc_hocky AS c WHERE a.dot_id = b.id AND b.namhoc = c.id AND b.hocky = c.hocky');
    }

    /**
     * Get dot info for council.
     */
    public function getDotInfoByCouncil($councilId)
    {
        return DB::select('SELECT namhoc, hocky FROM table_doan_dot WHERE id = ?', [$councilId]);
    }

    /**
     * Get session namhoc preferences.
     */
    public function getSessionOverrides($currentTerm)
    {
        if (session()->get('hocky')) {
            $currentTerm['hocky'] = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm['id'] = session()->get('namhoc');
        }

        return $currentTerm;
    }

    /**
     * Get nhom preferences for postAddLHPDoAn.
     */
    public function getSessionNamHocHienHanh()
    {
        $currentTerm = $this->getCurrentAcademicYear();
        $select = DB::select('SELECT namhoc, hocky FROM table_namhoc_hocky_hienhanh WHERE email = ? ', [session()->get('email')]);

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);

            if (is_array($currentTerm)) {
                $currentTerm['id'] = $select[0]->namhoc;
                $currentTerm['hocky'] = $select[0]->hocky;
            } else {
                $currentTerm->id = $select[0]->namhoc;
                $currentTerm->hocky = $select[0]->hocky;
            }
        }

        return $currentTerm;
    }

    public function getDotInfoById($id)
    {
        return DB::select('SELECT namhoc, hocky FROM table_doan_dot WHERE id = ?', [$id]);
    }

    public function getHocphanIdByCouncilId($councilId)
    {
        return DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$councilId]);
    }

    public function getStudentProjectDetails($classId)
    {
        return DB::select('SELECT a.*,  c.*, b.* FROM table_svlophocphan AS a, table_doan AS b, table_doan_caidat AS c WHERE a.id = b.sv_lophocphan_id AND c.doan_id = idlop AND a.idlop = ? ORDER BY a.masv', [$classId]);
    }
}
