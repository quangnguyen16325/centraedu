<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Handler\CTSV\AdQuanLySvHandler;
use App\DTO\CTSV\StudentFilterDTO;
use App\DTO\CTSV\StudentProfileDTO;
use App\DTO\CTSV\TemporaryResidenceDTO;
use App\DTO\CTSV\StudentRewardDTO;
use App\DTO\CTSV\StudentDisciplineDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class AdQuanLySvController extends AbstractCTSVController
{
    private $handler;

    public function __construct(AdQuanLySvHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /*
    |--------------------------------------------------------------------------
    | Quản lý sinh viên theo lớp
    |--------------------------------------------------------------------------
    | Chuyên viên có thể tìm và nhóm sinh viên theo lớp. Chuyên viên có thể xem thống kê sinh viên được khen thưởng, \
    | khiển trách.
    |
    |
    */

    public function danhSachSvView(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $email = session()->get('email');
        $ttGv = $this->handler->getTeacherInfo($email);

        $lop = $this->handler->getAllClasses();
        $nganh = $this->handler->getAllMajors();

        $dto = StudentFilterDTO::fromRequest($request);
        $sinhvien = $this->handler->getStudentList($dto);

        if ($request->ajax()) {
            return view('ctsv.sinhvien.includes.table_rows', compact('sinhvien'));
        }

        return view('ctsv.sinhvien.DanhSach')->with([
            'ttGv' => $ttGv,
            'nganh' => $nganh,
            'lop' => $lop,
            'sinhvien' => $sinhvien,
        ]);
    }

    public function chiTietSinhVienView(Request $request, $masv)
    {
        $data = $this->handler->getStudentFullDetails($masv);

        if (null == $data || null == $data['sinhvien_chitiet']) {
            exit('Bạn chưa có thông tin nhập học chi tiết, vui lòng liên lạc với Phòng CTSV (02363667129) để được hướng dẫn các thủ tục cập nhật');
        }

        return view('ctsv.sinhvien.Chitiet')
            ->with('sinhvien', $data['sinhvien'])
            ->with('sinhvien_chitiet', $data['sinhvien_chitiet'])
            ->with('sinhvienTamtru', $data['sinhvienTamtru'])
            ->with('kyluat', $data['kyluat'])
            ->with('khenthuong', $data['khenthuong'])
            ->with('log_sinhvien', $data['log_sinhvien'])
            ->with('renluyen', $data['renluyen'])
            ->with('renluyen_chart', $data['renluyen_chart'])
            ->with('tamtru', $data['tamtru']);
    }

    /*
     Sua ho so
    */

    //Ca nhan get
    public function caNhanView(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getStudentForEdit($masv);

        return view('ctsv.sinhvien.sua.canhan')->with([
            'sinhvien' => $data['sinhvien'],
            'sinhvien_static' => $data['sinhvien_static'],
        ]);
    }

    /**
     * Cập nhật thông tin sinh viên
     * @param $masv string Mã sinh viên
     * @return \Illuminate\Http\RedirectResponse
     * */
    public function caNhanStore(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $ttSv = $this->handler->getStudentByMasv($masv);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        // Validate Input
        $validator = Validator::make($request->all(), [
            'data.sinhvien.hodem' => 'required|string|max:255',
            'data.sinhvien.ten' => 'required|string|max:255',
            'data.sinhvien.ngaysinh' => 'nullable|date',
            'data.chitiet.lienlac.email_khac' => 'nullable|email',
            'data.chitiet.lienlac.dienthoai' => 'nullable|numeric|digits_between:9,11',
            'data.chitiet.lienlac.dienthoaigiadinh' => 'nullable|numeric|digits_between:9,11',
            // Add more validation as needed
        ], [
            'data.sinhvien.hodem.required' => 'Họ đệm không được để trống',
            'data.sinhvien.ten.required' => 'Tên không được để trống',
            'data.chitiet.lienlac.email_khac.email' => 'Email không đúng định dạng',
            'data.chitiet.lienlac.dienthoai.numeric' => 'Số điện thoại phải là số',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('error', 'Dữ liệu không hợp lệ, vui lòng kiểm tra lại');
        }

        $dtoProfile = StudentProfileDTO::fromRequest($request);

        try {
            $this->handler->updateStudentProfile($masv, $dtoProfile, $request->file('anhthe'));
            \Illuminate\Support\Facades\Session::flash('success', 'Cập nhật thành công!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Session::flash('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }

        return back();
    }

    // Anh
    public function anhView(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getStudentForAvatar($masv);

        return view('ctsv.sinhvien.Sua.Anh')->with([
            'ttSv' => $ttSv,
            'sinhvien' => $data['sinhvien'],
            'anhdatailen' => $data['anhdatailen'],
        ]);
    }

    public function duyetAnh(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $result = $this->handler->approveAvatar($masv);

        /* @phpstan-ignore-next-line */
        pushNotify($result['notify']);

        return redirect()->back();
    }

    //Khenthuong
    public function khenThuong(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getStudentRewardsAndDiscipline($masv);

        if (!$data) {
            exit('Không tìm thấy sinh viên này!');
        }

        return view('ctsv.sinhvien.Sua.KhenThuong')->with([
            'ttSv' => $ttSv,
            'khenthuong' => $data['khenthuong'],
            'kyluat' => $data['kyluat'],
            'sinhvien' => $data['sinhvien'],
        ]);
    }

    public function themKhenThuongView(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getAddRewardData($masv);

        return view('ctsv.sinhvien.Sua.ThemKhenThuong')->with([
            'ttSv' => $ttSv,
            'sinhvien' => $data['sinhvien'],
            'namhoc_hocky' => $data['namhoc_hocky'],
        ]);
    }

    public function khenThuongStore(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $dto = StudentRewardDTO::fromRequest($request);
        $response = $this->handler->createReward($masv, $dto);

        /* @phpstan-ignore-next-line */
        pushNotify($response);

        return redirect()->back();
    }

    public function suaKhenThuong(Request $request, $masv, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getRewardForEdit($masv, $id);

        return view('ctsv.sinhvien.Sua.SuaKhenThuong')->with([
            'ttSv' => $ttSv,
            'khenthuong' => $data['khenthuong'],
            'sinhvien' => $data['sinhvien'],
            'namhoc_hocky' => $data['namhoc_hocky'],
        ]);
    }

    public function suaKhenThuongStore(Request $request, $masv, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $dto = StudentRewardDTO::fromRequest($request);
        $response = $this->handler->updateReward($masv, $id, $dto);

        /* @phpstan-ignore-next-line */
        pushNotify($response);

        return redirect()->back();
    }

    public function xoaKhenThuong(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $xoa = $this->handler->deleteReward($id);
        /* @phpstan-ignore-next-line */
        pushNotify($xoa);

        return redirect()->back();
    }

    public function themKyLuatView(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getAddDisciplineData($masv);

        return view('ctsv.sinhvien.Sua.ThemKyLuat')->with([
            'ttSv' => $ttSv,
            'sinhvien' => $data['sinhvien'],
            'namhoc_hocky' => $data['namhoc_hocky'],
        ]);
    }

    public function kyLuatStore(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $dto = StudentDisciplineDTO::fromRequest($request);
        $response = $this->handler->createDiscipline($masv, $dto);

        /* @phpstan-ignore-next-line */
        pushNotify($response);

        return redirect()->back();
    }

    public function suaKyLuat(Request $request, $masv, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $data = $this->handler->getDisciplineForEdit($masv, $id);

        return view('ctsv.sinhvien.Sua.SuaKyLuat')->with([
            'ttSv' => $ttSv,
            'kyluat' => $data['kyluat'],
            'sinhvien' => $data['sinhvien'],
            'namhoc_hocky' => $data['namhoc_hocky'],
        ]);
    }

    public function suaKyLuatStore(Request $request, $masv, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $dto = StudentDisciplineDTO::fromRequest($request);
        $response = $this->handler->updateDiscipline($masv, $id, $dto);

        /* @phpstan-ignore-next-line */
        pushNotify($response);

        return redirect()->back();
    }

    public function xoaKyLuat(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        $xoa = $this->handler->deleteDiscipline($id);
        /* @phpstan-ignore-next-line */
        pushNotify($xoa);

        return redirect()->back();
    }

    // Index tạm trú
    public function tamTruView(Request $request, $masv)
    {
        $dto = AcademicContextDTO::fromRequest($request, (array)$this->handler->getCurrentAcademicYear());
        $data = $this->handler->getTemporaryResidenceData($masv, $dto);

        if (!$data) {
            exit('Không tìm thấy thông tin sinh viên');
        }

        return view('ctsv.sinhvien.Sua.tamtru')->with([
            'sinhvien_static' => $data['sinhvien_static'],
            'sinhvien' => $data['sinhvien'],
            'tamtru' => $data['tamtru'],
            'hocky' => $data['hocky_info'],
            'khaibaohientai' => $data['khaibaohientai'],
        ]);
    }

    // Tao tam tru
    public function taoTamTru(Request $request, $masv)
    {
        $data = $this->handler->getCreateTamTruData($masv, $request->tamtru_id);

        if (!$data) {
            exit('Không tìm thấy sinh viên');
        }

        return view('ctsv.sinhvien.Sua.themtamtru')->with([
            'tamtru' => $data['tamtru'],
            'tamtrukey' => $data['tamtrukey'],
            'tinhthanh' => $data['tinhthanh'],
            'sinhvien_static' => $data['sinhvien_static'],
            'hocky_info' => $data['hocky_info'],
        ]);
    }

    public function suaTamTru(Request $request, $masv, $id)
    {
        $data = $this->handler->getTamTruForEdit($masv, $id);

        if (!$data) {
            exit('Không tìm thấy sinh viên');
        }

        if ('not_found' === $data || !$data['tamtru']) {
            exit('Không tìm thấy bản ghi tạm trú này');
        }

        return view('ctsv.sinhvien.Sua.suatamtru')->with([
            'tamtru' => $data['tamtru'],
            'tinhthanh' => $data['tinhthanh'],
            'sinhvien_static' => $data['sinhvien_static'],
            'hocky_info' => $data['hocky_info'],
        ]);
    }

    public function taoTamTruPost(Request $request, $masv)
    {
        $dto = TemporaryResidenceDTO::fromRequest($request);
        $result = $this->handler->processTamTruData($dto);

        if ($result['error']) {
            \Illuminate\Support\Facades\Session::flash('error', $result['msg']);

            return redirect(route('ad.suasinhvien.tamtru', ['masv' => $masv]));
        }

        try {
            $this->handler->createTamTru($masv, $dto);
            \Illuminate\Support\Facades\Session::flash('success', 'Cập nhật thành công!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Session::flash('error', 'Cập nhật thất bại!');
        }

        return redirect(route('ad.suasinhvien.tamtru', ['masv' => $masv]));
    }

    public function suaTamTruPost(Request $request, $masv, $id)
    {
        $dto = TemporaryResidenceDTO::fromRequest($request);
        $result = $this->handler->processTamTruData($dto);

        if ($result['error']) {
            \Illuminate\Support\Facades\Session::flash('error', $result['msg']);

            return redirect(route('ad.suasinhvien.tamtru', ['masv' => $masv]));
        }

        try {
            $this->handler->updateTamTru($masv, $id, $dto);
            \Illuminate\Support\Facades\Session::flash('success', 'Cập nhật thành công!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Session::flash('error', 'Cập nhật thất bại!');
        }

        return redirect(route('ad.suasinhvien.tamtru', ['masv' => $masv]));
    }

    public function xoaTamTru(Request $request, $masv, $id)
    {
        $xoa = $this->handler->deleteTamTru($masv, $id);

        if ($xoa) {
            \Illuminate\Support\Facades\Session::flash('success', 'Thành công!');
        } else {
            \Illuminate\Support\Facades\Session::flash('error', 'Thất bại!');
        }

        return redirect()->back();
    }

    public function xuatLyLich(Request $request, $masv)
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getProfileForExport($masv);

        if (!$data) {
            exit('Không tìm thấy sinh viên!');
        }

        return view('sv.hoso.lylich')->with([
            'sinhvien' => $data['sinhvien'],
            'sinhvien_chitiet' => $data['sinhvien_chitiet'],
            'sinhvien_tamtru' => $data['sinhvien_tamtru'],
        ]);
    }

    //Temp route
    public function getEmail()
    {
        if (null == session()->get('emailadmin')) {
            if ('' == session()->get('emailphutrach') && '' == session()->get('emailctsv')) {
                return redirect()->to('/admincp');
            }
        }
        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/admincp/');
        }

        return $this->handler->getDebugEmailList();
    }

    /*
    |--------------------------------------------------------------------------
    | Import Sinh Viên
    |--------------------------------------------------------------------------
    */

    /**
     * Show the 2-tab import page.
     */
    public function importView()
    {
        $lopsh = $this->handler->getAllLopSinhHoat();

        return view('ctsv.sinhvien.import', compact('lopsh'));
    }

    /**
     * Store a single student (Tab 1).
     */
    public function storeOne(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'masv' => 'required|string|max:20|regex:/^[A-Za-z0-9]+$/',
            'hodem' => 'required|string|max:100',
            'ten' => 'required|string|max:50',
            'email' => 'nullable|email',
            'ngaysinh' => 'nullable|date_format:d/m/Y',
            'gioitinh' => 'nullable|in:Nam,Nu',
            'dienthoai' => 'nullable|digits_between:9,11',
        ], [
            'masv.required' => 'Mã SV là bắt buộc',
            'masv.regex' => 'Mã SV chỉ được chứa chữ và số',
            'hodem.required' => 'Họ đệm là bắt buộc',
            'ten.required' => 'Tên là bắt buộc',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput()->with('error', 'Dữ liệu không hợp lệ');
        }

        // Check duplicate
        $exists = $this->handler->studentExistsByMasv((string)$request->masv);

        if ($exists) {
            return back()->withInput()->with('error', 'Mã SV ' . $request->masv . ' đã tồn tại trong hệ thống');
        }

        $dto = new \App\DTO\CTSV\StudentImportRowDTO();
        $dto->masv = $request->masv;
        $dto->hodem = $request->hodem;
        $dto->ten = $request->ten;
        $dto->email = $request->email ?? '';
        $dto->ngaysinh = $request->ngaysinh ?? '';
        $dto->gioitinh = $request->gioitinh ?? '';
        $dto->dienthoai = $request->dienthoai ?? '';
        $dto->diachi = $request->diachi ?? '';
        $dto->queque = $request->queque ?? '';

        $lopshId = $request->lopsh_id ? (int)$request->lopsh_id : null;

        try {
            $this->handler->storeStudent($dto, $lopshId);
            \Illuminate\Support\Facades\Session::flash('success', 'Thêm sinh viên ' . $request->hodem . ' ' . $request->ten . ' thành công!');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Session::flash('error', 'Lỗi: ' . $e->getMessage());
        }

        return back();
    }

    /**
     * Stream a CSV template file for download.
     */
    public function downloadCsvTemplate()
    {
        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="mau_import_sinh_vien.csv"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            // UTF-8 BOM for Excel compatibility
            fwrite($handle, "\xEF\xBB\xBF");
            // Header row
            fputcsv($handle, ['masv', 'hodem', 'ten', 'email', 'ngaysinh', 'gioitinh', 'dienthoai', 'diachi', 'queque', 'cmnd', 'dan_toc']);
            // Example rows
            fputcsv($handle, ['SV001', 'Nguyễn Văn', 'A', 'nva@example.com', '01/01/2000', 'Nam', '0901234567', '123 Đường ABC, Đà Nẵng', 'Quảng Nam', '012345678', 'Kinh']);
            fputcsv($handle, ['SV002', 'Trần Thị', 'B', '', '15/06/2001', 'Nu', '', '', '', '', '']);
            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Parse uploaded CSV, upload to R2, store parsed data in session, redirect to preview.
     */
    public function uploadCsv(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'csv_file.required' => 'Vui lòng chọn file CSV',
            'csv_file.mimes' => 'File phải có định dạng .csv',
            'csv_file.max' => 'File không được vượt quá 5MB',
        ]);

        $file = $request->file('csv_file');

        // Upload raw file to R2 for audit trail
        try {
            $r2Path = 'csv-imports/sinhvien/' . now()->format('Y-m-d_H-i-s') . '_' . \Illuminate\Support\Str::uuid() . '.csv';
            \Illuminate\Support\Facades\Storage::disk('r2')->put($r2Path, file_get_contents($file->getRealPath()));
        } catch (\Exception $e) {
            // R2 upload failure is non-fatal — continue with import
            $r2Path = null;
        }

        // Parse CSV
        $handle = fopen($file->getRealPath(), 'r');
        // Strip UTF-8 BOM
        $firstBytes = fread($handle, 3);

        if ("\xEF\xBB\xBF" !== $firstBytes) {
            rewind($handle);
        }

        $headers = array_map('trim', fgetcsv($handle) ?: []);
        $requiredHeaders = ['masv', 'hodem', 'ten'];
        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (!empty($missingHeaders)) {
            fclose($handle);

            return back()->with('error', 'File CSV thiếu các cột bắt buộc: ' . implode(', ', $missingHeaders));
        }

        $rows = [];
        $existingMasv = [];

        while (($rowRaw = fgetcsv($handle)) !== false) {
            if (empty(array_filter($rowRaw))) {
                continue;
            } // skip blank rows

            $rowAssoc = array_combine($headers, array_pad($rowRaw, count($headers), ''));
            $dto = \App\DTO\CTSV\StudentImportRowDTO::fromCsvRow($rowAssoc);
            $dto->validate();

            // Check duplicate
            if (!empty($dto->masv)) {
                if (!isset($existingMasv[$dto->masv])) {
                    $existingMasv[$dto->masv] = $this->handler->studentExistsByMasv((string)$dto->masv);
                }
                $dto->isDuplicate = $existingMasv[$dto->masv];
            }

            $rows[] = $dto;
        }
        fclose($handle);

        if (empty($rows)) {
            return back()->with('error', 'File CSV không có dữ liệu hợp lệ');
        }

        // Store in session (max ~500 rows is safe)
        session(['import_sv_rows' => $rows, 'import_sv_r2_path' => $r2Path]);

        return redirect()->route('ctsv.sinhvien.csv-preview');
    }

    /**
     * Show the preview page with parsed rows from session.
     */
    public function previewImport(Request $request)
    {
        $rows = session('import_sv_rows', []);

        if (empty($rows)) {
            return redirect()->route('ctsv.sinhvien.import')->with('error', 'Không có dữ liệu để xem trước. Vui lòng upload lại file CSV.');
        }

        $lopsh = $this->handler->getAllLopSinhHoat();

        return view('ctsv.sinhvien.preview_import', compact('rows', 'lopsh'));
    }

    /**
     * Confirm import: run bulkImport and show results.
     */
    public function confirmImport(Request $request)
    {
        $rows = session('import_sv_rows', []);

        if (empty($rows)) {
            return redirect()->route('ctsv.sinhvien.import')->with('error', 'Session đã hết hạn. Vui lòng upload lại.');
        }

        $overwrite = (bool)$request->input('overwrite', false);
        $lopshId = $request->input('lopsh_id') ? (int)$request->input('lopsh_id') : null;

        $result = $this->handler->bulkImport($rows, $overwrite, $lopshId);

        // Clear session after import
        session()->forget(['import_sv_rows', 'import_sv_r2_path']);

        $msg = sprintf(
            'Import hoàn tất: %d thêm mới, %d ghi đè, %d bỏ qua, %d lỗi.',
            $result['success'],
            $result['overwritten'],
            $result['skipped'],
            count($result['errors'])
        );

        if ($result['success'] > 0 || $result['overwritten'] > 0) {
            \Illuminate\Support\Facades\Session::flash('success', $msg);
        } else {
            \Illuminate\Support\Facades\Session::flash('error', $msg);
        }

        if (!empty($result['errors'])) {
            \Illuminate\Support\Facades\Session::flash('import_errors', $result['errors']);
        }

        return redirect()->route('ctsv.sinhvien.import');
    }
}
