<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use App\Entity\Namhoc;
use App\Service\NamhocService;
use App\Service\SinhvienService;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Session;

class DoAnHandler
{
    private NamhocService $namhocService;
    private SinhvienService $sinhvienService;

    public function __construct(NamhocService $namhocService, SinhvienService $sinhvienService)
    {
        $this->namhocService = $namhocService;
        $this->sinhvienService = $sinhvienService;
    }

    public function getList($studentId)
    {
        $currentTerm = $this->namhocService->getCurrentTerm();

        if (session()->get('hocky')) {
            $currentTerm->hocky = session()->get('hocky');
        }

        if (session()->get('namhoc')) {
            $currentTerm->id = session()->get('namhoc');
        }

        $dsLophp = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_svlophocphan.maSV', $studentId)
            ->where('table_lophocphan.namhoc', $currentTerm->id)
            ->where('table_lophocphan.hocky', $currentTerm->hocky)
            ->select('table_doan.*', 'table_doan.ghichu AS dghichu', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.*')->get();

        return compact('dsLophp', 'currentTerm');
    }

    public function getDetail($id, $studentId)
    {
        $currentTerm = $this->namhocService->getCurrentTerm();
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get();

        // Check if user is admin/teacher to allow viewing other students
        $masv = $studentId;
        $emailAdmin = session()->get('emailgv') ?? session()->get('emailadmin');

        if ($emailAdmin) {
            // Admin can view any student's project detail
            // If studentId passed is different or if needed logic for admin viewing specific student
            // The original code handled admin viewing by ignoring studentId check or getting it from DB
            // For now, let's stick to the controller's logic: if admin, we might not check masv against session
        }

        $query = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id);

        if (!$emailAdmin) {
            $query->where('table_svlophocphan.masv', $studentId);
        }

        $item = $query->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.thoigianxacnhan', 'table_doan_caidat.thoigiannop', 'table_doan_caidat.yeucau')->first();

        return compact('item', 'currentTerm', 'academicYears');
    }

    public function update($id, $groupName, $projectName, $projectOrientation, $expectedResult, $file)
    {
        $strAttachment = '';

        if ($file) {
            $fileType = $file->getClientOriginalExtension();

            if (in_array(strtolower($fileType), ['doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt', 'pdf', 'zip'])) {
                $year = date('Y');
                $month = date('m');
                $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;

                $path = $file->storeAs('uploads/' . $year . '/' . $month, $filename, 'r2');
                /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
                $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
                $url = $r2Disk->url($path);

                $strAttachment .= $url . '||';
            } else {
                return ['status' => 'error', 'message' => 'Phải là file tài liệu (doc, docx, xls, xlsx, ppt, pptx, pdf, zip)!'];
            }
        }

        DB::update('update table_doan SET nhom = ?, tendetai = ?, dinhhuong = ?, ketquadukien = ?, filedecuong = ? WHERE doan_chitiet_id = ?', [$groupName, $projectName, $projectOrientation, $expectedResult, $strAttachment, $id]);

        return ['status' => 'success', 'message' => 'Đồ án đã được cập nhật!'];
    }

    public function getResult($id, $studentId)
    {
        $currentTerm = $this->namhocService->getCurrentTerm();
        $academicYears = Namhoc::query()->select('id', 'nambatdau', 'namketthuc', 'hocky', 'trangthai')->where('trangthai', 0)->get();

        $emailAdmin = session()->get('emailgv') ?? session()->get('emailadmin');

        $item = DB::table('table_doan')
            ->join('table_svlophocphan', 'table_svlophocphan.id', '=', 'table_doan.sv_lophocphan_id')
            ->join('table_lophocphan', 'table_svlophocphan.idlop', '=', 'table_lophocphan.id')
            ->join('table_doan_caidat', 'table_doan_caidat.doan_id', '=', 'table_lophocphan.id')
            ->join('table_giangvien', 'table_giangvien.id', '=', 'table_lophocphan.id_gv')
            ->where('table_doan.doan_chitiet_id', $id);

        if (!$emailAdmin) {
            $item->where('table_svlophocphan.masv', $studentId);
        }

        $item = $item->select('table_doan.*', 'table_svlophocphan.*', 'table_lophocphan.*', 'table_giangvien.*', 'table_doan_caidat.thoigianxacnhan', 'table_doan_caidat.thoigiannop', 'table_doan_caidat.yeucau')->first();

        // Check timeout logic from controller
        if ($item instanceof \stdClass && isset($item->thoigiannop)) {
            $itemObj = $item;
            $time = strtotime($itemObj->thoigiannop);
            $filebaocao = property_exists($itemObj, 'filebaocao') ? $itemObj->filebaocao : '';

            if (time() - 12 * 3600 > $time && '' == $filebaocao) {
                return ['error' => 'Đã hết thời gian !!'];
            }
        }

        return compact('item', 'currentTerm', 'academicYears');
    }

    public function updateResult($id, $sourceCodeUrl, $file)
    {
        $strAttachment = '';

        if ($file) {
            $fileType = $file->getClientOriginalExtension();

            if (in_array(strtolower($fileType), ['doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt', 'pdf', 'zip'])) {
                $year = date('Y');
                $month = date('m');
                $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;

                $path = $file->storeAs('uploads/' . $year . '/' . $month, $filename, 'r2');
                /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
                $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
                $url = $r2Disk->url($path);

                $strAttachment .= $url . '||';
            } else {
                return ['status' => 'error', 'message' => 'Phải là file báo cáo tài liệu (doc, docx, xls, xlsx, ppt, pptx, pdf, zip)!'];
            }
        }

        DB::update('update table_doan SET urlmanguon = ?, filebaocao = ? WHERE doan_chitiet_id = ?', [$sourceCodeUrl, $strAttachment, $id]);

        return ['status' => 'success', 'message' => 'Báo cáo Đồ án đã được cập nhật!'];
    }

    public function updateGroup($id, $groupName)
    {
        DB::update('update table_doan SET nhom = ? WHERE doan_chitiet_id = ?', [$groupName, $id]);

        return ['status' => 'success', 'message' => 'Đồ án đã được cập nhật!'];
    }

    /**
     * Get student by email.
     */
    public function getStudentByEmail(string $email)
    {
        return $this->sinhvienService->findByEmail($email);
    }
}
