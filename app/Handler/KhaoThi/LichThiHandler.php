<?php

namespace App\Handler\KhaoThi;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Entity\Dotnhapdiem;
use App\Entity\TrongsoLHP;
use App\DTO\Admin\Exam\ExamScheduleDTO;
use App\DTO\Admin\Exam\ExamRoomDTO;
use App\DTO\Admin\Exam\ExamCouncilDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;

class LichThiHandler
{
    public function getExamScheduleHome(?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::select('SELECT DISTINCT(d.id), a.*, b.soTC, b.tenhocphan, c.tenhinhthuc, d.nambatdau, d.namketthuc FROM table_lichthi AS a, table_hocphan AS b, table_lichthi_hinhthuc AS c, table_namhoc_hocky AS d WHERE a.id_hocphan = b.id AND a.id_hinhthuc = c.id AND a.namhoc = d.id AND a.namhoc = ? AND a.hocky = ? ORDER BY a.ngaythi DESC', [$term['id'], $term['hocky']]);
    }

    public function getReExamSchedule(?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::select('SELECT DISTINCT(b.id), a.*, b.*, b.id as idlop FROM table_hoanthi AS a, table_lophocphan AS b WHERE a.idlop = b.id AND b.namhoc = ? AND b.hocky = ?', [$term['id'], $term['hocky']]);
    }

    public function getExamScheduleById($id)
    {
        $result = DB::select('SELECT * FROM table_lichthi WHERE id = ?', [$id]);

        return count($result) > 0 ? $result[0] : null;
    }

    public function createExamSchedule(ExamScheduleDTO $dto)
    {
        DB::update('insert into table_lichthi(id_hocphan, namhoc, hocky, ngaythi, tuanthi,id_hinhthuc, yeucau, max_phong) VALUES(?, ?, ?, ?, ?, ?, ?, ?)', [
            $dto->idHocphan,
            $dto->namhoc,
            $dto->hocky,
            $dto->ngaythi,
            $dto->tuanthi,
            $dto->idHinhthuc,
            $dto->yeucau,
            $dto->maxPhong,
        ]);
        $last = DB::select('SELECT MAX(id) AS id FROM table_lichthi');

        /** @var \stdClass $lastRow */
        $lastRow = $last[0];

        return $lastRow->id;
    }

    public function updateExamSchedule($id, ExamScheduleDTO $dto)
    {
        return DB::update('UPDATE table_lichthi SET id_hocphan = ?, namhoc = ?, hocky = ?, ngaythi = ?, tuanthi = ?,id_hinhthuc = ?, yeucau =?, max_phong = ? WHERE id = ?', [
            $dto->idHocphan,
            $dto->namhoc,
            $dto->hocky,
            $dto->ngaythi,
            $dto->tuanthi,
            $dto->idHinhthuc,
            $dto->yeucau,
            $dto->maxPhong,
            $id,
        ]);
    }

    public function getExamRooms($lichthiId)
    {
        return DB::select('SELECT a.suat AS suatthi, a.id AS aid, a.*, b.*, c.* FROM table_lichthi_chitiet AS a, table_lichthi AS b, table_phong AS c  WHERE a.lichthi_id = b.id AND a.phong_id = c.id  AND b.id = ?', [$lichthiId]);
    }

    public function getStudentsInExamRoom($hocphanId, $namhoc, $hocky)
    {
        return DB::select('SELECT b.email FROM table_svlophocphan AS a, table_sinhvien  AS b WHERE a.masv = b.masv AND a.`hocphan_id` = ? AND a.hocky = ? AND a.namhoc = ?', [$hocphanId, $hocky, $namhoc]);
    }

    public function getExamScheduleInfo($id)
    {
        return DB::select('SELECT a.id as aid, a.*, b.*, c.* FROM table_hocphan AS a, table_lichthi AS b, table_lichthi_hinhthuc AS c WHERE a.id = b.id_hocphan AND b.id_hinhthuc = c.id AND b.id = ?', [$id]);
    }

    public function getInvigilators($lichthiId, ?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::select('SELECT DISTINCT(c.id), a.*, b.*, c.*, d.* FROM table_lophocphan AS a, table_giangvien AS b, table_donvi AS c, table_lichthi AS d WHERE d.id_hocphan = a.id_hocphan AND a.id_gv = b.id AND b.donvi_id = c.id AND d.id = ? AND a.namhoc = ? AND a.hocky = ?', [$lichthiId, $term['id'], $term['hocky']]);
    }

    public function getExamRoomDetail($id)
    {
        $result = DB::select('SELECT *, DATE(ngay_thi) AS ngay_thi FROM table_lichthi_chitiet WHERE id = ?', [$id]);

        return count($result) > 0 ? $result[0] : null;
    }

    public function updateExamRoom($id, $phongId)
    {
        DB::update('update table_lichthi_chitiet SET phong_id = ? WHERE id = ?', [$phongId, $id]);
    }

    public function createExamRoom(ExamRoomDTO $dto)
    {
        DB::update('insert into table_lichthi_chitiet(suat, lichthi_id, phong_id, xuat_thi, ten_danh_sach, ngay_thi) VALUES(?, ?, ?, ?, ?, ?)', [
            $dto->suat,
            $dto->lichthiId,
            $dto->phongId,
            $dto->xuatThi,
            $dto->tenDanhSach,
            $dto->ngayThi,
        ]);
    }

    public function getDoAnKhongBaoVe($hocphanId)
    {
        return DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->where('table_svlophocphan.hocphan_id', $hocphanId)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_sinhvien.ten', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_doan.*', 'table_sinhvien.masv', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_sinhvien.email')
            ->get();
    }

    public function getLopHpDoAn($hocphanId, ?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        $dsLophp = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->where('table_lophocphan.hocky', $term['hocky'])
            ->where('table_lophocphan.namhoc', $term['id'])
            ->join('table_trongso_lhp', 'table_trongso_lhp.id_lhp', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where('table_trongso_lhp.id_trongso', '=', 1)
            ->where(function ($query) {
                $query->where('table_trongso_lhp.trongso', '=', 0.5)
                    ->orWhere('table_trongso_lhp.trongso', '=', 1)
                    ->orWhere('table_trongso_lhp.trongso', '=', 0.3);
            })
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'thoigianxacnhan', 'thoigiannop');

        if (null != $hocphanId) {
            $dsLophp = $dsLophp->where('table_lophocphan.id_hocphan', '=', $hocphanId);
        }

        return $dsLophp->get();
    }

    public function getCouncilList($dotId)
    {
        return DB::select("SELECT a.id AS idhoidong, a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.dot_id=?", [$dotId]);
    }

    public function getCouncilDetail($councilId)
    {
        return DB::select("SELECT a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$councilId]);
    }

    public function getCouncilStudents($councilId)
    {
        return DB::select('SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=?', [$councilId]);
    }

    public function getCouncilInfo($id)
    {
        return DB::select('SELECT * FROM table_doan_hoidong AS a, table_doan_dot AS b, table_namhoc_hocky AS c WHERE a.dot_id = b.id AND b.namhoc = c.id AND b.hocky = c.hocky AND  a.id = ?', [$id]);
    }

    public function getContextForAddStudent($councilId)
    {
        return DB::select('SELECT b.namhoc, b.hocky FROM table_doan_hoidong AS a, table_doan_dot AS b WHERE  a.dot_id = b.id AND a.id = ?', [$councilId]);
    }

    public function checkStudentExists($studentCode)
    {
        return DB::select('SELECT * FROM table_sinhvien WHERE masv=?', [$studentCode]);
    }

    public function checkStudentStatus($studentCode)
    {
        return DB::select('SELECT * FROM table_hocvu_ketqua WHERE masv=?  AND type != 7', [$studentCode]);
    }

    public function getHocPhanDoAnForCouncil($councilId)
    {
        return DB::select('SELECT DISTINCT d.id_hocphan FROM table_doan  AS b, table_doan_hoidong AS c, table_doan_dot AS d WHERE b.hoidong_id = c.id AND d.id = c.dot_id AND c.id = ?', [$councilId]);
    }

    public function findStudentLHP($studentCode, $namhoc, $hocky, $hocphanId = null)
    {
        if ($hocphanId) {
            return DB::select('SELECT a.* FROM table_svlophocphan AS a, table_doan AS b WHERE a.id = b.sv_lophocphan_id AND a.hocky=? AND a.namhoc=? AND a.masv=? AND a.hocphan_id = ?', [$hocky, $namhoc, $studentCode, $hocphanId]);
        } else {
            return DB::select('SELECT a.* FROM table_svlophocphan AS a, table_doan AS b WHERE a.id = b.sv_lophocphan_id AND a.hocky=? AND a.namhoc=? AND a.masv=? ', [$hocky, $namhoc, $studentCode]);
        }
    }

    public function updateStudentCouncil($svLopHocPhanId, $councilId)
    {
        DB::update('update table_doan SET hoidong_id = ? WHERE sv_lophocphan_id = ?', [$councilId, $svLopHocPhanId]);
    }

    public function getInternshipClasses(?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_lophocphan.id_hocphan', 53)
            ->where('table_lophocphan.hocky', $term['hocky'])
            ->where('table_lophocphan.namhoc', $term['id'])
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_giangvien.email', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten')->get();
    }

    public function getGradingWeightsForLHP($lhpId)
    {
        return DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $lhpId)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->get();
    }

    public function createCouncil(ExamCouncilDTO $dto)
    {
        DB::update('insert into table_doan_hoidong(dot_id, ten, phong_id, ngaybatdau, ngayketthuc, giovaosang, thanhvien1 , thanhvien2 , thanhvien3 ,trangthai) VALUES(?,?, ?,?,?,?,?,?,?,?) ', [
            $dto->dotId,
            $dto->ten,
            $dto->phongId,
            $dto->ngayBatDau,
            $dto->ngayKetThuc,
            $dto->gioVaoSang,
            $dto->thanhVien1,
            $dto->thanhVien2,
            $dto->thanhVien3,
            $dto->trangThai,
        ]);

        return DB::getPdo()->lastInsertId();
    }

    public function addGradingWeight($lhpId, $weightId, $weightValue)
    {
        DB::update('insert into table_trongso_lhp(id_lhp, id_trongso, trongso) VALUES(?,?,?)', [$lhpId, $weightId, $weightValue]);
    }

    public function getNhHienHanh()
    {
        return NamHocHelper::getPreferredNamHoc();
    }

    public function getCurrentAcademicYear()
    {
        return $this->getNhHienHanh();
    }

    public function applySessionOverrides(?AcademicContextDTO $dto = null): array
    {
        $nh = $this->getNhHienHanh();
        $current = $nh ? $nh->toArray() : ['id' => 0, 'hocky' => 0];
        if ($dto) {
            if ($dto->academicYearId) $current['id'] = $dto->academicYearId;
            if ($dto->semester) $current['hocky'] = $dto->semester;
        }
        return $current;
    }

    public function getNamhocList(): array
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
    }

    /**
     * Get a specific Namhoc by ID.
     */
    public function getNamhocById($id)
    {
        return Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('id', $id)->first();
    }

    /**
     * Get first Dotnhapdiem record.
     */
    public function getFirstDotnhapdiem()
    {
        return Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();
    }

    /**
     * Get TrongsoLHP array for a given LHP.
     */
    public function getTrongsoLHPArray($lhpId)
    {
        return TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', $lhpId)->orderBy('id_trongso')->get()->toArray();
    }

    public function getExamRoomStudentCountMap($examRoomIds)
    {
        $counts = DB::table('table_lichthi_sv_chitiet')
            ->whereIn('lichthi_chitiet_id', $examRoomIds)
            ->select('lichthi_chitiet_id', DB::raw('count(id) as total'))
            ->groupBy('lichthi_chitiet_id')
            ->get();

        return $counts->pluck('total', 'lichthi_chitiet_id')->toArray();
    }

    public function getLopHpByHocphan($hocphanId, ?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->leftJoin('table_giangvien AS second', 'second.id', '=', 'table_lophocphan.id_gv2')
            ->where('table_lophocphan.id_hocphan', $hocphanId)
            ->whereNull('table_lophocphan.lhp_id')
            ->where('table_lophocphan.hocky', $term['hocky'])
            ->where('table_lophocphan.namhoc', $term['id'])
            ->select('table_lophocphan.id', 'table_lophocphan.namhoc', 'table_lophocphan.hocky', 'table_giangvien.phone AS dienthoai', 'khaothi_ghichu', 'table_giangvien.email', 'table_giangvien.id AS gv_id', 'second.email AS email2', 'second.id AS gv_id2', 'table_lophocphan.id_hocphan AS hocphan_id', 'table_lophocphan.lhp_id', 'table_lophocphan.trangthai', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'table_giangvien.chucdanh', 'table_giangvien.hodem', 'table_giangvien.ten', 'second.chucdanh AS chucdanh2', 'second.hodem AS hodem2', 'second.ten AS ten2')
            ->orderBy('tenlop', 'ASC')
            ->get();
    }

    public function getProjectHocphanIds()
    {
        $doan = DB::table('table_hocphan_loai')->select('values')->where('type', '1')->first();

        return $doan ? explode(',', $doan->values) : [];
    }

    public function getClassStudentCountMap($lhpList, $namhoc, $hocky)
    {
        $map = [];

        foreach ($lhpList as $lhp) {
            /** @var \stdClass $lhp */
            $count = DB::select('SELECT count(masv) as total from table_svlophocphan WHERE (trangthai = 0 OR (trangthai = 1 AND (masv in (SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?)) OR masv in (SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?))) AND idlop = ?', [$namhoc, $hocky, $namhoc, $hocky, $lhp->id]);
            $map[$lhp->id] = $count[0]->total;
        }

        return $map;
    }

    public function getClassStudentMasvMap($lhpList, $namhoc, $hocky)
    {
        $map = [];

        foreach ($lhpList as $lhp) {
            $students = DB::select('SELECT masv from table_svlophocphan WHERE (trangthai = 0 OR (trangthai = 1 AND (masv in (SELECT masv FROM table_hocphi_miengiam WHERE namhoc = ? AND hocky = ?)) OR masv in (SELECT masv FROM table_hocphi_giahan WHERE namhoc = ? AND hocky = ?))) AND idlop = ?', [$namhoc, $hocky, $namhoc, $hocky, $lhp->id]);
            $map[$lhp->id] = array_column($students, 'masv');
        }

        return $map;
    }

    public function getScheduledStudentCountMap($hocphanId, $classStudentMasvMap)
    {
        $map = [];

        foreach ($classStudentMasvMap as $lhpId => $masvs) {
            if (empty($masvs)) {
                $map[$lhpId] = 0;
                continue;
            }

            $count = DB::table('table_lichthi_sv_chitiet as a')
                ->join('table_lichthi_chitiet as b', 'a.lichthi_chitiet_id', '=', 'b.id')
                ->join('table_lichthi as c', 'b.lichthi_id', '=', 'c.id')
                ->where('c.id_hocphan', $hocphanId)
                ->whereIn('a.masv', $masvs)
                ->count();

            $map[$lhpId] = $count;
        }

        return $map;
    }

    public function getHocphanListForExam(?AcademicContextDTO $dto = null)
    {
        $term = $this->applySessionOverrides($dto);
        return DB::table('table_hocphan')
            ->whereIn('id', function ($query) use ($term) {
                $query->select('id_hocphan')
                    ->from('table_lophocphan')
                    ->where('namhoc', $term['id'])
                    ->where('hocky', $term['hocky'])
                    ->whereNull('lhp_id');
            })
            ->orderBy('tenhocphan')
            ->get();
    }

    public function getExamHinhthucList()
    {
        return DB::table('table_lichthi_hinhthuc')->get();
    }
}
