<?php

namespace App\Controller\SV;

use Illuminate\Support\Facades\Storage;
use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Handler\SV\HopLopHandler;

use App\Helpers\CacheHelper;
class HopLopController extends AbstractSVController
{
    protected $handler;

    public function __construct(HopLopHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function listHopLopIndex(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');

        //MASV
        $ttSv = $this->handler->getStudentByEmail($email);

        //Get thong tin ky hoc
        $kyhocHienhanh = $this->handler->getCurrentSemester();

        //CHECK HOC KY NAM HOC HIEN HANH
        $select = $this->handler->getUserSemesterPreference($email);

        if (count($select) > 0) {
            session()->put('namhoc', $select[0]->namhoc);
            session()->put('hocky', $select[0]->hocky);
            $kyhocHienhanh->id = $select[0]->namhoc;
            $kyhocHienhanh->hocky = $select[0]->hocky;
            $kyhocHienhanh->batdau = $select[0]->batdau;
            $kyhocHienhanh->ketthuc = $select[0]->ketthuc;
            $kyhocHienhanh->nambatdau = $select[0]->nambatdau;
            $kyhocHienhanh->namketthuc = $select[0]->namketthuc;
        }

        //Get thong tin thang
        $result = CarbonPeriod::create($kyhocHienhanh->batdau, '1 month', $kyhocHienhanh->ketthuc);

        //Get thong tin lop

        $masv = $ttSv->masv;

        $lopshId = $this->handler->getStudentClassId($masv);
        //Tính các tháng trong thời gian kì học
        $arrayMonth = [];

        $i = -1;

        foreach ($result as $dt) {
            $i++;

            if (2 == $kyhocHienhanh->hocky && 0 == $i) {
                continue;
            }

            array_push($arrayMonth, (object)[
                'thang' => $dt->format('m'),
                'thang_text' => $dt->format('m/Y'),
                'bienban' => $this->handler->getClassMeetingByMonth($lopshId, $dt->format('m')),
            ]);
        }

        return view('sv.hoplop.ListBienBan')->with([
            'ttSv' => $ttSv,
            'arrayMonth' => $arrayMonth,
            'kyhoc_hienhanh' => $kyhocHienhanh,
        ]);
    }

    public function taoBienBanIndex(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');
        //MASV
        $ttSv = $this->handler->getStudentByEmail($email);

        if ('' != $request->namhoc && '' != $request->hocky) {
            //INSERT can 4 tham so
            $lopsh = $this->handler->getStudentClassWithDetails($ttSv->masv);

            if (null == $lopsh) {
                exit();
            }
            $lopshId =
                $thang =

                // Add thong tin
                $data['lopsh'] = $lopsh->id;
            $data['namhoc'] = $request->namhoc;
            $data['hocky'] = $request->hocky;
            $data['thang'] = $request->thang;
            $data['nguoilapbienban'] = $email;
            $data['created_at'] = Carbon::now();

            $checkExist = $this->handler->checkMeetingExists($request->namhoc, $request->hocky, $request->thang, $lopshId);

            if (0 == count($checkExist)) {
                $store = $this->handler->insertMeeting($data);
                $id = $this->handler->getLastInsertId();

                return redirect()->to('/sv/hoplop/' . $id . '/sua-bien-ban');
                exit();
            } else {
                exit('Đã có rồi !!');
            }
            exit();
        }

        //Ky hoc hien tai
        $kyhocHienhanh = $this->handler->getCurrentSemester();
        //Lop cua nguoi lap bien ban
        $lopsh = $this->handler->getStudentClassWithDetails($ttSv->masv);

        //Thong tin ban can su
        $bancansu = null;

        $dexuat = $this->handler->getProposedContent($kyhocHienhanh->id, $kyhocHienhanh->hocky, $request->thang);

        return view('sv.hoplop.TaoBienBanV2')->with([
            'ttSv' => $ttSv,
            'lopsh' => $lopsh,
            'thang' => $request->thang,
            'kyhoc_hienhanh' => $kyhocHienhanh,
            'bancansu' => $bancansu,
            'dexuat' => $dexuat,
        ]);
    }

    public function taoBienBanStore(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');

        $flag = 1; //Flag trang thai
        $kyhocHienhanh = $this->handler->getCurrentSemester();
        $ttSv = $this->handler->getStudentByEmail($email);

        $lopsh = $this->handler->getStudentClassWithDetails($ttSv->masv);
        //Validate

        // Add thong tin
        $data['chuongtrinh'] = $request->chuongtrinh;
        $data['noidung'] = $request->noidung;
        $data['gopy'] = $request->gopy;
        $data['gvcn_nhanxet'] = $request->gvcn_nhanxet;
        $data['thang'] = $request->thang;
        $data['lopsh'] = $lopsh->id;
        $data['xacnhan_loptruong'] = 1;
        $data['namhoc'] = $kyhocHienhanh->id;
        $data['hocky'] = $kyhocHienhanh->hocky;
        $data['nguoilapbienban'] = $ttSv->masv;
        $data['created_at'] = Carbon::now();
        $data['thoigianhop'] = $request->thoigianhop;

        if ('' == $request->thoigianhop) {
            exit('Chưa cập nhật thời gian họp');
        }

        $store = $this->handler->insertMeeting($data);

        if (!$store) {
            $flag = 0;
        }

        return redirect(route('sv.hoplop.listhoplop'));
    }

    public function xemBienBanIndex(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);

        $data = $this->handler->getMeetingById($id);

        if (null == $data) {
            exit();
        }

        $lop = $this->handler->getClassOfficers($data->lid);

        $cansu = [];

        if ($lop && $lop->roles) {
            foreach ($lop->roles as $role) {
                if ($role->sinhvien) {
                    $label = match ($role->role_id) {
                        1 => 'Lớp trưởng',
                        2 => 'Lớp phó',
                        3 => 'Bí thư',
                        4 => 'Phó bí thư',
                        5 => 'UV BCH',
                        default => 'Thành viên',
                    };
                    $cansu[] = (object)[
                        'chucvu' => $label,
                        'masv' => $role->sinhvien->masv,
                        'hodem' => $role->sinhvien->hodem,
                        'ten' => $role->sinhvien->ten,
                    ];
                }
            }
        }

        return view('sv.hoplop.XemBienBan')->with([
            'ttSv' => $ttSv,
            'data' => $data,
            'cansu' => $cansu,
            'id' => $id,
        ]);
    }

    public function inrenluyen(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);

        $data = $this->handler->getMeetingByIdWithSemester($id);

        if (null == $data) {
            exit();
        }

        $lop = $this->handler->getClassOfficersWithFaculty($data->lid);

        $cansu = [];
        $bch = [];

        if ($lop && $lop->roles) {
            foreach ($lop->roles as $role) {
                if ($role->sinhvien) {
                    $label = match ($role->role_id) {
                        1 => 'Lớp trưởng',
                        2 => 'Lớp phó',
                        3 => 'Bí thư',
                        4 => 'Phó bí thư',
                        5 => 'UV BCH',
                        default => 'Thành viên',
                    };
                    $item = (object)[
                        'chucvu' => $label,
                        'masv' => $role->sinhvien->masv,
                        'hodem' => $role->sinhvien->hodem,
                        'ten' => $role->sinhvien->ten,
                    ];
                    if (in_array($role->role_id, [1, 2])) {
                        $cansu[] = $item;
                    } else {
                        $bch[] = $item;
                    }
                }
            }
        }

        return view('sv.hoplop.inrenluyen')->with([
            'bancansu' => $lop,
            'ttSv' => $ttSv,
            'data' => $data,
            'cansu' => $cansu,
            'bch' => $bch,
            'id' => $id,
        ]);
    }

    public function suaBienBanIndex(Request $request, $id)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);

        $data = $this->handler->getMeetingById($id);

        if (null == $data) {
            exit();
        }

        $lop = $this->handler->getClassOfficers($data->lid);

        $cansu = [];

        if ($lop && $lop->roles) {
            foreach ($lop->roles as $role) {
                if ($role->sinhvien) {
                    $label = match ($role->role_id) {
                        1 => 'Lớp trưởng',
                        2 => 'Lớp phó',
                        3 => 'Bí thư',
                        4 => 'Phó bí thư',
                        5 => 'UV BCH',
                        default => 'Thành viên',
                    };
                    $cansu[] = (object)[
                        'chucvu' => $label,
                        'masv' => $role->sinhvien->masv,
                        'hodem' => $role->sinhvien->hodem,
                        'ten' => $role->sinhvien->ten,
                    ];
                }
            }
        }

        return view('sv.hoplop.SuaBienBan')->with([
            'ttSv' => $ttSv,
            'data' => $data,
            'id' => $id,
            'cansu' => $cansu,
        ]);
    }

    public function suaBienBanUpdate(Request $request, $id)
    {
        $flag = 1;

        if (null == session()->get('loptruong')) {
            exit('!');
        }
        // Add thong tin
        $data['chuongtrinh'] = $request->chuongtrinh;
        $data['noidung'] = $request->noidung;
        $data['gopy'] = $request->gopy;
        $data['gvcn_nhanxet'] = $request->gvcn_nhanxet;
        $data['updated_at'] = Carbon::now();
        $update = $this->handler->updateMeeting($id, $data);

        if (!$update) {
            $flag = 0;
        }

        return redirect(route('sv.hoplop.listhoplop'));
    }

    public function xacNhan(Request $request, $id, $role)
    {
        if (null == session()->get('loptruong')) {
            exit('!');
        }
        $record = (array)$this->handler->getMeetingForConfirmation($id);
        $update = null;

        if ($record['xacnhan_' . $role]) {
            $update = (array)$this->handler->updateMeetingConfirmation($id, $role, 0);
        } else {
            $update = (array)$this->handler->updateMeetingConfirmation($id, $role, 1);
        }

        if (!$update) {
            $flag = 0;
        }

        return back();
    }

    public function getDSLop($id)
    {
        if (null == session()->get('loptruong')) {
            if (null == session()->get('emailgv')) {
                exit();
            }
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);

        $now = getdate();
        $currentDate = !isset($_GET['currentDate']) ? $now['year'] . '-' . $now['mon'] . '-' . $now['mday'] : $_GET['currentDate'];

        $svs = CacheHelper::get('config/sinhvien2.json');

        $dssvlhp = $this->handler->getClassStudentsForAttendance($id);

        return view('sv.hoplop.sv_diemdanh', compact('ttSv', 'id', 'dssvlhp', 'currentDate'));
    }
}
