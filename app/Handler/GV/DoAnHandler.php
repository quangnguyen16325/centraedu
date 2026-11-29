<?php

namespace App\Handler\GV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Entity\Namhoc;
use App\Entity\Dotnhapdiem;
use App\Entity\TrongsoLHP;
use App\Service\GiangvienService;
use App\Service\SinhvienService;
use App\Service\LophocphanService;
use Carbon\Carbon;
use App\DTO\GV\ProjectManagementDTO;

use App\Helpers\CacheHelper;
class DoAnHandler
{
    private GiangvienService $giangvienService;
    private SinhvienService $sinhvienService;
    private LophocphanService $lophocphanService;

    public function __construct(GiangvienService $giangvienService, SinhvienService $sinhvienService, LophocphanService $lophocphanService)
    {
        $this->giangvienService = $giangvienService;
        $this->sinhvienService = $sinhvienService;
        $this->lophocphanService = $lophocphanService;
    }

    /**
     * Standardize academic year and semester retrieval.
     */
    public function applySessionOverrides(?object $dto = null): array
    {
        $nhHienhanh = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();
        $namhocId = $nhHienhanh?->id ?? 1;
        $hocky = $nhHienhanh?->hocky ?? 1;

        if (session()->has('namhoc')) {
            $namhocId = session()->get('namhoc');
        }
        if (session()->has('hocky')) {
            $hocky = session()->get('hocky');
        }

        if ($dto) {
            if (isset($dto->namhoc) && $dto->namhoc) {
                $namhocId = (int)$dto->namhoc;
            }
            if (isset($dto->hocky) && $dto->hocky) {
                $hocky = (int)$dto->hocky;
            }
        }

        return ['id' => $namhocId, 'hocky' => $hocky, 'nambatdau' => $nhHienhanh->nambatdau ?? null, 'namketthuc' => $nhHienhanh->namketthuc ?? null];
    }

    /**
     * Get teacher info from cached JSON file
     */
    public function getTeacherFromCache($email)
    {
        $cacheGiangvien = CacheHelper::get('config/giangvien2.json');
        $ttGv = null;

        foreach ($cacheGiangvien as $gv) {
            if ($gv->email == $email) {
                $ttGv = $gv;
                break;
            }
        }

        return $ttGv;
    }

    public function getDoAnClassListForResultData($email, $req)
    {
        if (null == $email) {
            $user = Auth::user()->username;
            $teacherInfo = $this->giangvienService->findByUsername($user, ['id', 'hodem', 'ten', 'email']);
            $email = $teacherInfo->email;
        }

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $context = $this->applySessionOverrides($req);
        $currentTerm = (object)$context;

        $teacherInfo = $this->giangvienService->findByEmail($email);

        $projectConfig = CacheHelper::get('config/string_doan.json');
        $projectValues = explode(',', $projectConfig->values);

        $projectList = DB::table('table_lophocphan')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->whereNotIn('table_lophocphan.id_hocphan', [33, 18, 8, 63, 50])
            ->whereIn('table_lophocphan.id_hocphan', $projectValues)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->leftJoin('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->where('table_giangvien.id', $teacherInfo['id'])
            ->orderBy('tenlop')
            ->select('table_lophocphan.id', 'table_lophocphan.lhp_id', 'tenlop', 'soluong', 'tuan', 'phong', 'thu', 'tiet', 'table_lophocphan.ghichu', 'chucdanh', 'hodem', 'ten', 'thoigianxacnhan', 'thoigiannop')->get();

        return [
            'ttGv' => $teacherInfo,
            'dsLophp' => $projectList,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
        ];
    }

    public function quanlySVLHPDoAnData($id, $email)
    {
        $teacherInfo = $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
        $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky']);

        if (null == $teacherInfo || null == $classInfo) {
            return null; // Controller handles redirect
        }

        if ($teacherInfo->id != $classInfo->id_gv) {
            if (null == session()->get('emailkhaothi')) {
                if ('' == session()->get('emailphutrach')) {
                    return 'exit';
                }
            }
        }

        $studentList = DB::select('SELECT a.*,  c.*, b.* FROM table_svlophocphan AS a, table_doan AS b, table_doan_caidat AS c WHERE a.id = b.sv_lophocphan_id AND c.doan_id = idlop AND a.idlop = ? ORDER BY a.masv', [$id]);

        $existingClass = DB::select('SELECT namhoc, hocky, id_hocphan FROM table_lophocphan WHERE id = ? ', [$id]);
        $subjectId = $existingClass[0]->id_hocphan;

        $defenseSession = DB::select('SELECT * FROM table_doan_dot WHERE id_hocphan = ? AND namhoc = ? AND hocky= ?', [$existingClass[0]->id_hocphan, $existingClass[0]->namhoc, $existingClass[0]->hocky]);

        return [
            'ttGv' => $teacherInfo,
            'dssvlhp' => $studentList,
            'hocphan_id' => $subjectId,
            'lophp' => $classInfo,
            'id' => $id,
            'dotbaove' => $defenseSession,
        ];
    }

    public function postQuanlySVLHPDoAn($id, $request)
    {
        $context = $this->applySessionOverrides($request);
        $yearId = $context['id'];
        $semester = $context['hocky'];

        $studentListStr = $request->listsv;
        $studyTimes = $request->lanhoc;
        $subjectId = $request->hocphan_id;

        $studentIds = explode(PHP_EOL, $studentListStr);

        foreach ($studentIds as $s) {
            if ('' == $s) {
                continue;
            }

            $existing = DB::select('SELECT * FROM table_svlophocphan WHERE idlop=? AND masv=?', [$id, $s]);

            if (0 == count($existing)) {
                $scores = ',,,,';
                DB::update('insert into table_svlophocphan(idlop, hocphan_id, masv,namhoc,hocky,lanhoc, diem, diem_phu, thoigiandk) VALUES(?,?,?,?,?,?, ?, ?, ?)', [$id, $subjectId, $s, $yearId, $semester, $studyTimes, $scores, $scores, Carbon::now()]);
                $studentClassId = DB::getPdo()->lastInsertId();

                $projectCount = DB::select('SELECT COUNT(*) AS count FROM table_doan WHERE sv_lophocphan_id = ?', [$studentClassId]);

                if (0 == $projectCount[0]->count) {
                    DB::update('insert into table_doan(sv_lophocphan_id) VALUES(?)', [$studentClassId]);
                }
            }
        }
    }

    public function duyetdecuong($id, $approve)
    {
        $status = $approve ? 1 : 0;
        DB::update('update table_doan SET xacnhandecuong = ? WHERE doan_chitiet_id =?', [$status, $id]);
    }

    public function duyetbaocao($id, $approve)
    {
        $status = $approve ? 1 : 0;
        DB::update('update table_doan SET chophepbaove = ? WHERE doan_chitiet_id =?', [$status, $id]);
    }

    public function getNhapdiemData($id, $email)
    {
        $emailAdmin = session()->get('emailkhaothi');

        // Logic determines teacherInfo and classInfo based on email and session
        if ('' != $emailAdmin) {
            $teacherInfo = $this->giangvienService->findByEmail($email);
            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'khaothi_sokhop', 'trangthai']);
        } else {
            if (null != $email) {
                $teacherInfo = $this->giangvienService->findByEmail($email);
            } else {
                $user = Auth::user()->username;
                $teacherInfo = $this->giangvienService->findByUsername($user);
            }

            $classInfo = $this->lophocphanService->findById($id, ['id', 'tenlop', 'id_gv', 'namhoc', 'hocky', 'trangthai', 'khaothi_sokhop']);

            if (null == $classInfo) {
                return null; // Controller handles exit
            }

            $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky')->where('hienhanh', 1)->first();

            if ($classInfo->namhoc != $currentTerm->id || $classInfo->hocky != $currentTerm->hocky) {
                if (1 == $classInfo->trangthai) {
                    return 'past_locked'; // Controller handles exit message
                }
            }

            if ($classInfo->id_gv != $teacherInfo->id) {
                return 'unauthorized'; // Controller handles return
            }
        }

        $now = getdate();
        $currentDate = $now['year'] . '-' . $now['mon'] . '-' . $now['mday'];

        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')->first();

        $studentList = DB::table('table_svlophocphan')
            ->join('table_sinhvien', 'table_svlophocphan.masv', '=', 'table_sinhvien.masv')
            ->join('table_doan', 'table_doan.sv_lophocphan_id', '=', 'table_svlophocphan.id')
            ->join('table_lopsh', 'table_lopsh.id', '=', 'table_sinhvien.lopsh_id')
            ->where('table_svlophocphan.idlop', $id)
            ->orderBy('table_svlophocphan.masv')
            ->orderBy('table_doan.nhom', 'asc')->orderBy('table_sinhvien.hodem', 'ASC')
            ->select('table_svlophocphan.masv', 'table_doan.ghichu', 'table_doan.xacnhandecuong', 'table_sinhvien.hodem', 'table_sinhvien.ten', 'table_lopsh.tenlop', 'table_svlophocphan.diem', 'table_svlophocphan.diem_phu', 'table_svlophocphan.diemchu', 'table_svlophocphan.diemt10', 'table_doan.tendetai', 'table_doan.nhom', 'table_doan.filedecuong', 'table_doan.doan_chitiet_id', 'table_doan.filebaocao', 'table_doan.urlmanguon', 'table_doan.chophepbaove')
            ->get();

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', $id)
            ->orderBy('table_trongso_lhp.id_trongso')
            ->select('table_trongso.matrongso', 'table_trongso_lhp.trongso', 'table_trongso_lhp.trongso AS trongsothat', 'tentrongso', 'table_trongso.id')
            ->get();

        if (0 == count($weights)) {
            return 'no_weights';
        }

        $classWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', $id)->orderBy('id_trongso')->get()->toArray();

        $maxAbsence = DB::select("SELECT COUNT(DISTINCT(DATE(ngaynghi))) AS maxnghi FROM  table_diemdanh WHERE idlop = $id");
        $absenceArray = DB::select("SELECT b.masv, COUNT(DISTINCT(DATE(ngaynghi))) AS 'solannghihoc', a.* FROM table_lophocphan a, table_diemdanh AS b WHERE a.id = b.idlop AND a.id= $id GROUP BY b.masv");

        if ('' != $classInfo->khaothi_sokhop && '0' != $classInfo->trangthai) {
            return 'locked';
        }

        return [
            'lophp' => $classInfo,
            'dssvlhp' => $studentList,
            'ttGv' => $teacherInfo,
            'trongso' => $weights,
            'dotnhapdiem' => $gradingPeriod,
            'currentDate' => $currentDate,
            'tsLhp' => $classWeights,
            'max_vangnghi' => $maxAbsence,
            'arr_vangnghi' => $absenceArray,
        ];
    }

    public function capnhatDoAn($id, ProjectManagementDTO $dto)
    {
        if ($dto->file) {
            $file = $dto->file;
            $strAttachment = '';

            $fileType = $file->getClientOriginalExtension();

            if (!in_array($fileType, ['doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt', 'pdf', 'zip'])) {
                return 'invalid_file';
            }

            $path = base_path('/uploads/');
            $yearFolder = $path . date('Y');
            $monthFolder = $yearFolder . '/' . date('m');

            if (!file_exists($yearFolder)) {
                mkdir($yearFolder, 0777);
            }

            if (!file_exists($monthFolder)) {
                mkdir($monthFolder, 0777);
            }

            $path = $monthFolder;

            $filename = time() . '-' . $file->getClientOriginalName();
            $fs = explode('.', $filename);

            if (count($fs) < 1) {
                return 'invalid_file';
            }

            $fs[0] = Str::slug($fs[0], '-');
            $filename = $fs[0] . '.' . $fs[count($fs) - 1];

            $file->move($path, $filename);

            $year = date('Y');
            $month = date('m');
            $strAttachment .= $year . '/' . $month . '/' . $filename . '||';

            $groupName = $dto->groupName;
            $topicName = $dto->topicName;
            $orientation = $dto->description;
            $expectedResult = $dto->expectedResults;

            DB::update('update table_doan SET nhom = ?, tendetai = ?, dinhhuong = ?, ketquadukien = ?, filedecuong = ? WHERE doan_chitiet_id = ?', [$groupName, $topicName, $orientation, $expectedResult, $strAttachment, $id]);

            $ids = DB::select('SELECT b.idlop FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND a.doan_chitiet_id = ?', [$id]);

            return $ids[0]->idlop;
        }

        return 'no_file';
    }

    public function capnhatDoAnNhom($id, $nhom)
    {
        DB::update('update table_doan SET nhom = ? WHERE doan_chitiet_id = ?', [$nhom, $id]);

        $ids = DB::select('SELECT b.idlop FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND a.doan_chitiet_id = ?', [$id]);

        return $ids[0]->idlop;
    }

    public function saveNote($id, $note, $isGv)
    {
        $column = $isGv ? 'ghichu_gv' : 'ghichu';
        DB::table('table_doan')->where('doan_chitiet_id', $id)->update([$column => $note]);
    }

    public function getDSDotBaoVeData($email, ?object $dto = null)
    {
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $teacherInfo = $this->giangvienService->findByEmail($email);

        return [
            'ttGv' => $teacherInfo,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
        ];
    }

    public function getDSHoiDongData($email, $id, ?object $dto = null)
    {
        $context = $this->applySessionOverrides($dto);
        $currentTerm = (object)$context;

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $teacherInfo = $this->giangvienService->findByEmail($email);

        $danhsachchitiet = DB::select('SELECT DISTINCT(a.id) AS idhoidong, a.*, b.* 
  			FROM table_doan_hoidong AS a, table_phong AS b, table_giangvien AS c 
  			WHERE (c.id = a.thanhvien1  OR  c.id = a.thanhvien2 OR c.id = a.thanhvien3 OR c.id = a.thanhvien4 OR c.id = a.thanhvien5) AND 
  			a.phong_id = b.id AND a.dot_id=? AND (a.thanhvien1 = ? OR a.thanhvien2 = ? OR a.thanhvien3 = ? OR a.thanhvien4 = ? OR a.thanhvien5 = ?)', [$id, $teacherInfo->id, $teacherInfo->id, $teacherInfo->id, $teacherInfo->id, $teacherInfo->id]);

        return [
            'id' => $id,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'danhsachchitiet' => $danhsachchitiet,
        ];
    }

    public function nhapdiemhoidongData($id, $email, $sessionHocky, $sessionNamhoc)
    {
        $matching = DB::select("SELECT * FROM table_doan_hoidong WHERE id = ? AND  trangthai = 1 AND khaothi_sokhop != ''", [$id]);

        if (null != $matching) {
            return 'locked';
        }

        $teacherInfo = $this->giangvienService->findByEmail($email, ['id', 'hodem', 'ten', 'email']);
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if ($sessionHocky) {
            $currentTerm->hocky = $sessionHocky;
        }

        if ($sessionNamhoc) {
            $currentTerm->id = $sessionNamhoc;
        }
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $detailList = DB::select("SELECT a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);

        if (null == $detailList) {
            return null; // Controller handles redirect/exit
        }
        $councilName = $detailList[0]->ten;
        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')
            ->first();

        $subjectId = DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($subjectId)) {
            return null;
        }

        $studentList = DB::select('SELECT a.*, b.ghichu AS bghichu, a.ghichu AS aghichu, b.id as bid, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=? AND b.hocphan_id = ?', [$id, $subjectId[0]->id_hocphan]);

        $classWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', 752)->orderBy('id_trongso')->get()->toArray();

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', 752)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->get();

        return [
            'id' => $id,
            'tenhoidong' => $councilName,
            'dssvlhp' => $studentList,
            'ttGv' => $teacherInfo,
            'trongso' => $weights,
            'dotnhapdiem' => $gradingPeriod,
            'tsLhp' => $classWeights,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
        ];
    }

    public function getInDSHoiDongData($id, $email, $sessionHocky, $sessionNamhoc)
    {
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if ($sessionHocky) {
            $currentTerm->hocky = $sessionHocky;
        }

        if ($sessionNamhoc) {
            $currentTerm->id = $sessionNamhoc;
        }

        $detailList = DB::select("SELECT a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);

        $subjectId = DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($subjectId)) {
            return null;
        }

        $studentList = DB::select('SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=?  AND b.hocphan_id = ?', [$id, $subjectId[0]->id_hocphan]);

        $termInfo = DB::select('SELECT b.namhoc, b.hocky FROM table_doan_hoidong AS a, table_doan_dot AS b WHERE a.dot_id = b.id AND a.id = ?', [$id]);

        if (count($termInfo) > 0) {
            $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('id', $termInfo[0]->namhoc)->where('hocky', $termInfo[0]->hocky)->first();
        }

        return [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'danhsachchitiet' => $detailList,
            'dssinhvien' => $studentList,
            'id' => $id,
        ];
    }

    public function getInDSHoiDongDataFull($id, $email, $sessionHocky, $sessionNamhoc)
    {
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if ($sessionHocky) {
            $currentTerm->hocky = $sessionHocky;
        }

        if ($sessionNamhoc) {
            $currentTerm->id = $sessionNamhoc;
        }
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $detailList = DB::select("SELECT a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2, e.ten AS bten 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d, table_doan_dot AS e
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND e.id = a.dot_id AND a.id=?", [$id]);

        $subjectId = DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($subjectId)) {
            return null;
        }

        $studentList = DB::select('SELECT a.*, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=? AND b.hocphan_id =?', [$id, $subjectId[0]->id_hocphan]);

        $studentListNew = [];

        foreach ($studentList as $item) {
            if ('' != $item->nhom) {
                $group = DB::select('SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?', [$item->doan_chitiet_id]);

                if (count($group) > 0) {
                    $item->tendetai = $group[0]->tendetai . '_';
                    $item->dinhhuong = $group[0]->dinhhuong;
                    $item->ketquadukien = $group[0]->ketquadukien;
                    $item->filedecuong = $group[0]->filedecuong;
                    $item->xacnhandecuong = $group[0]->xacnhandecuong;
                    $item->filebaocao = $group[0]->filebaocao;
                    $item->chophepbaove = $group[0]->chophepbaove;
                }
            }
            $studentListNew[] = $item;
        }

        $names = [];

        foreach ($studentListNew as $myObject) {
            $names[] = $myObject->tendetai;
        }
        array_multisort($names, SORT_ASC, $studentListNew);

        return [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'danhsachchitiet' => $detailList,
            'dssinhvien_new' => $studentListNew,
            'id' => $id,
        ];
    }

    public function getDoAnKetQuaChamDiemData($id)
    {
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        if (session()->get('hocky')) {
            $currentTerm['hocky'] = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm['id'] = session()->get('namhoc');
        }
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->orderBy('nambatdau', 'desc')->orderBy('id', 'desc')->get()->toArray();

        $councilDetails = DB::select("SELECT a.*, b.* 
					, CONCAT(c.chucdanh, ' ' ,c.hodem, ' ', c.ten) AS tenthanhvien1 
					, CONCAT(d.chucdanh, ' ' ,d.hodem, ' ', d.ten) AS tenthanhvien2 
		FROM table_doan_hoidong AS a, table_phong AS b, 
		table_giangvien AS c, table_giangvien AS d
		WHERE c.id = a.thanhvien1  AND  d.id = a.thanhvien2 AND a.phong_id = b.id AND a.id=?", [$id]);

        if (empty($councilDetails)) {
            return null;
        }

        $gradingPeriod = Dotnhapdiem::select('id', 'tendot', 'idlop', 'trongso', 'ngaybatdau', 'ngayketthuc')
            ->first();

        $subjectId = DB::select('SELECT id_hocphan FROM table_doan_dot AS a, table_doan_hoidong AS b WHERE a.id = b.dot_id AND b.id=?', [$id]);

        if (0 == count($subjectId)) {
            return null;
        }

        $projectName = DB::select('SELECT tenhocphan FROM table_hocphan WHERE id = ?', [$subjectId[0]->id_hocphan]);

        if (0 == count($projectName)) {
            return null;
        }

        $studentList = DB::select('SELECT a.*, b.ghichu AS bghichu, a.ghichu AS aghichu, b.id as bid, b.*, c.*, d.* FROM table_doan AS a, table_svlophocphan AS b, table_sinhvien AS c, table_lopsh AS d WHERE a.sv_lophocphan_id = b.id AND b.masv = c.masv AND c.lopsh_id = d.id AND a.hoidong_id=? AND b.hocphan_id = ?', [$id, $subjectId[0]->id_hocphan]);

        // Enrich dssvlhp with project details (nhom)
        foreach ($studentList as $item) {
            if ('' != $item->nhom) {
                $group = DB::select('SELECT a.tendetai, a.dinhhuong,a.ketquadukien, a.filedecuong, a.xacnhandecuong, a.filebaocao, a.chophepbaove FROM table_doan AS a, table_doan AS b where a.doan_chitiet_id = b.nhom AND b.doan_chitiet_id = ?', [$item->doan_chitiet_id]);

                if (count($group) > 0) {
                    $item->tendetai = $group[0]->tendetai . '_';
                    $item->dinhhuong = $group[0]->dinhhuong;
                    $item->ketquadukien = $group[0]->ketquadukien;
                    $item->filedecuong = $group[0]->filedecuong;
                    $item->xacnhandecuong = $group[0]->xacnhandecuong;
                    $item->filebaocao = $group[0]->filebaocao;
                }
            }
        }

        $classWeights = TrongsoLHP::select('id', 'id_trongso', 'trongso')->where('id_lhp', 752)->orderBy('id_trongso')->get()->toArray();

        $weights = DB::table('table_trongso_lhp')
            ->join('table_trongso', 'table_trongso.id', '=', 'table_trongso_lhp.id_trongso')
            ->where('table_trongso_lhp.id_lhp', 752)
            ->orderBy('table_trongso.trongso')
            ->select('table_trongso.matrongso', 'table_trongso.trongso', 'tentrongso', 'table_trongso.id')
            ->get();

        return [
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
            'danhsachchitiet' => $councilDetails,
            'dotnhapdiem' => $gradingPeriod,
            'tendoan' => $projectName,
            'dssvlhp' => $studentList,
            'tsLhp' => $classWeights,
            'trongso' => $weights,
            'id' => $id,
        ];
    }

    public function getDoAnKetQuaChamDiemThanhVienData($id)
    {
        // Logic is almost identical to above, just returning slightly different set or used in different view.
        // Wait, the controller code for `getDoAnKetQuaChamDiemThanhVien` is almost a copy-paste of `getDoAnKetQuaChamDiem`.
        // It generates HTML output directly.
        // I will reuse `getDoAnKetQuaChamDiemData` if possible.
        // Let's check differences.
        // Both fetch: nh_hienhanh, namhoc, danhsachchitiet, dotnhapdiem, hocphan_id, tendoan, dssvlhp, ts_lhp, trongso.
        // Both iterate dssvlhp to enrich with nhom.
        // Both generate HTML.
        // So I can reuse the same data method!
        return $this->getDoAnKetQuaChamDiemData($id);
    }

    public function getDoAnKetQuaData($id, $email, $sessionEmailAdmin)
    {
        //MASV
        $studentInfo = $this->sinhvienService->findByEmail($email);

        $studentCode2 = '';
        $studentCode = '';

        if (null == $studentInfo) {
            if (null != session()->get('emailgv') || null != $sessionEmailAdmin) {
                $studentCodeCheck = DB::select('SELECT masv FROM table_doan AS a, table_svlophocphan AS b WHERE a.sv_lophocphan_id = b.id AND a.doan_chitiet_id=?', [$id]);

                if (null == $studentCodeCheck || empty($studentCodeCheck)) {
                    return 'not_found';
                }
                $studentCode2 = $studentCodeCheck[0]->masv;
            } else {
                return 'redirect_sv';
            }
        }

        if ('' != $studentCode2) {
            $studentCode = $studentCode2;
        } else {
            $studentCode = $studentInfo->masv;
        }

        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get()->toArray();
        $currentTerm = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('hienhanh', 1)->first();

        $projectItem = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id)
            ->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.thoigianxacnhan', 'table_doan_caidat.thoigiannop', 'table_doan_caidat.yeucau')->first();

        return [
            'ttSv' => $studentInfo,
            'item' => $projectItem,
            'nhHienhanh' => $currentTerm,
            'namhoc' => $academicYears,
        ];
    }

    /**
     * Get student's class name and major name by masv
     *
     * @param string $masv
     * @return object|null
     */
    public function getStudentClassAndMajor($masv)
    {
        $result = DB::select(
            'SELECT b.tenlop, c.tennganh FROM table_sinhvien AS a, table_lopsh AS b, table_nganh as c WHERE a.lopsh_id = b.id AND a.nganh_id = c.id AND a.masv = ?',
            [$masv]
        );

        return count($result) > 0 ? $result[0] : null;
    }
}
