<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Carbon\Carbon;
use Illuminate\Http\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Helpers\Helper;
use Illuminate\Support\Str;
use App\Handler\SV\SvDonTuHandler;
use App\DTO\SV\PetitionSubmissionDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class SvDonTuController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvDonTuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     *Lấy file từ GoogleDrive
     * @param file $originalfile File cần lưu
     * @param string $dir thư mục lưu file
     * @return string đường dẫn GoogleDrive
     */
    public function uploadGoogleDrive($originalfile, $dir = '/')
    {
        $fileName = Storage::disk('google')->put('/', $originalfile);
        $recursive = false; // Get subdirectories also?
        $contents = collect(Storage::cloud()->listContents($dir, $recursive));

        $file = $contents
            ->where('type', '=', 'file')
            ->where('filename', '=', pathinfo($fileName, PATHINFO_FILENAME))
            ->where('extension', '=', pathinfo($fileName, PATHINFO_EXTENSION))
            ->first(); // there can be duplicate file names!

        return Storage::disk('google')->url($file['path']);
    }

    /**
     *   Tạo đơn
     */

    // View tạo đơn

    // Danh sách mẫu đơn
    public function taoDonIndex(Request $request)
    {
        $donCtsv = $this->handler->getPetitionTemplatesByDepartment(7);
        $donDaotao = $this->handler->getPetitionTemplatesByDepartment(8);

        return view('Sv/DonTu/TaoDon')->with([
            'ctsv' => $donCtsv,
            'daotao' => $donDaotao,
        ]);
    }

    // Lưu đơn
    public function nopdonStore(Request $request, $maudonId)
    {
        $dto = PetitionSubmissionDTO::fromRequest($request);
        $errors = $dto->validate();

        if (!empty($errors)) {
            $request->session()->flash('error', $errors);

            return back();
        }

        $mau = $this->handler->getPetitionTemplate($maudonId);
        if (!$mau) {
            abort(404, 'Mẫu đơn không tồn tại');
        }

        $term = $this->handler->applySessionOverrides();
        $masv = session('masv');

        if (!$masv) {
            return redirect()->to('/sv/');
        }

        // Prepare mẫu đơn data
        $thongtindon = [
            'id' => Str::uuid(),
            'masv' => $masv,
            'maudon_id' => $maudonId,
            'thoigiantao' => Carbon::now(),
            'trangthai' => 0,
            'thoigianhethan' => Carbon::now()->addDays($mau->thoigianxuly),
            'phongban_xuly' => $mau->donvi_id,
            'namhoc' => $term['id'],
            'hocky' => $term['hocky'],
            'created_at' => Carbon::now(),
        ];

        $chitietdon = [
            'trangthai' => 1,
            'created_at' => Carbon::now(),
        ];

        $traloiCauhoi = $dto->traloi;
        $traloiTaptin = $dto->taptin;

        $cauhoiMau = json_decode($mau->cauhoi, true) ?? [];
        if (count($traloiCauhoi) > count($cauhoiMau)) {
            $request->session()->flash('error', 'Câu trả lời không hợp lệ!');

            return back();
        }

        foreach ($cauhoiMau as $key => $item) {
            if (!isset($traloiCauhoi[$key])) {
                $traloiCauhoi[$key] = [];
            }
        }
        ksort($traloiCauhoi);
        $chitietdon['traloi_cauhoi'] = json_encode((object)$traloiCauhoi);

        // Upload Google Drive (Simulation/Placeholder logic preserved)
        $arrayFileUrl = [];
        $taptinMau = json_decode($mau->taptin, true) ?? [];

        if (!empty($traloiTaptin)) {
            foreach ($taptinMau as $keyTt => $itemTt) {
                if (isset($traloiTaptin[$keyTt])) {
                    // Logic for actual upload would go here
                    // $tempUrl = $this->uploadGoogleDrive($traloiTaptin[$keyTt]);
                    $tempUrl = 'https://google.com'; // Preserving existing placeholder
                    $arrayFileUrl[$keyTt] = $tempUrl;
                } else {
                    $arrayFileUrl[$keyTt] = null;
                }
            }
        }

        $chitietdon['traloi_taptin'] = json_encode((object)$arrayFileUrl);

        $result = $this->handler->nopDonWithTransaction($thongtindon, $chitietdon);

        if ($result['success']) {
            $request->session()->flash('success', 'Đơn được tạo thành công! Mã hồ sơ ' . $result['insertId']);
        } else {
            $request->session()->flash('error', 'Nộp đơn thất bại! Vui lòng thử lại sau!');
        }

        return back();
    }

    // Chi tiet mau
    public function chiTietThuTuc(Request $request, $maudonId)
    {
        $masv = session('masv');
        if (!$masv) {
            return redirect()->to('/sv/');
        }

        $mau = $this->handler->getPetitionTemplate($maudonId);
        if (!$mau) {
            abort(404, 'Mẫu đơn này không tồn tại! Vui lòng kiểm tra lại');
        }

        $sinhvien = Helper::getSinhVienData($masv);

        if (empty($sinhvien)) {
            abort(404, 'Không tìm thấy dữ liệu sinh viên!');
        }

        $cauhoi = json_decode($mau->cauhoi, true) ?? [];
        $taptin = json_decode($mau->taptin, true) ?? [];

        // 1 - Text 2 - Trac nghiem 3 Trac nghiem Multiple

        //        $cauhoi = [
        //            [
        //                'cauhoi' => 'Họ và tên',
        //                'loai' => 1,
        //                'static' => 1,
        //                'templete' => 'ten',
        //                'placeholder' => 'Họ và tên sinh viên',
        //                'require' => 1,
        //                'dapan' => null
        //            ],
        //            [
        //                'cauhoi' => 'Đối tượng',
        //                'loai' => 2,
        //                'static' => 0,
        //                'templete' => null,
        //                'placeholder' => null,
        //                'require' => 1,
        //                'dapan' => [
        //                    'Gia đình có công cách mạng',
        //                    'Con thương bình',
        //                    'Gia đình có hoàng cảnh đặc biệt khó khăn'
        //                ]
        //            ],
        //            [
        //                'cauhoi' => 'Tên ngành',
        //                'loai' => 1,
        //                'static' => 1,
        //                'templete' => 'tenNganh',
        //                'placeholder' => null,
        //                'require' => 1,
        //                'dapan' => null
        //            ],
        //            [
        //                'cauhoi' => 'Chọn môn',
        //                'loai' => 3,
        //                'static' => 0,
        //                'templete' => null,
        //                'placeholder' => null,
        //                'require' => 1,
        //                'dapan' => [
        //                    'Gia đình có công cách mạng',
        //                    'Con thương bình',
        //                    'Gia đình có hoàng cảnh đặc biệt khó khăn'
        //                ]
        //            ],
        //            [
        //                'cauhoi' => 'Chọn mônn',
        //                'loai' => 4,
        //                'static' => 0,
        //                'templete' => null,
        //                'placeholder' => "Chọn đối tượng",
        //                'require' => 0,
        //                'dapan' => [
        //                    'Gia đình có công cách mạng',
        //                    'Con thương bình',
        //                    'Gia đình có hoàng cảnh đặc biệt khó khăn'
        //                ]
        //            ],
        //            [
        //                'cauhoi' => 'Chọn mônn',
        //                'loai' => 5,
        //                'static' => 0,
        //                'templete' => null,
        //                'placeholder' => "Chọn đối tượng",
        //                'require' => 1,
        //                'dapan' => [
        //                    'Gia đình có công cách mạng',
        //                    'Con thương bình',
        //                    'Gia đình có hoàng cảnh đặc biệt khó khăn'
        //                ]
        //            ]
        //        ];
        //
        //        $taptin = [
        //            [
        //                'cauhoi' => 'Giấy chứng nhận của địa phương',
        //                'placeholder' => "Chọn đối tượng",
        //                'mota' => 'Mô tả chi tiết cho tập tin này',
        //                'require' => 1,
        //            ],
        //            [
        //                'cauhoi' => 'Bản sao bằng tốt nghiệp',
        //                'placeholder' => "Chọn đối tượng",
        //                'mota' => 'Mô tả chi tiết cho tập tin này',
        //                'require' => 0,
        //            ],
        //            [
        //                'cauhoi' => 'Công chứng thẻ BHYT mặt sau',
        //                'placeholder' => "Chọn đối tượng",
        //                'mota' => 'Mô tả chi tiết cho tập tin này hihi',
        //                'require' => 0,
        //            ]
        //        ];

        return view('Sv.DonTu.ChiTietMau')->with([
            'mau' => $mau,
            'cauhoi' => $cauhoi,
            'sinhvien' => $sinhvien,
            'taptin' => $taptin,
        ]);
    }

    // Get file field with format
    public function dinhDangTruong($input)
    {
        $output = [];

        foreach ($input as $key => $value) {
            $numkey = ltrim($key, 'field');
            $rs = $this->handler->getFieldWithType($numkey);
            $output[$key]['truong_id'] = $numkey;
            $output[$key]['noidung'] = $value;
            $output[$key]['input_type'] = $rs->input_type;
            $output[$key]['nullable'] = $rs->nullable;
        }

        return $output;
    }

    //Validate logic
    public function setValidateLogic($type, $required = null)
    {
        switch ($type) {
            case 'number':
                return 'required|numeric';
            case 'datetime':
                return 'required|date';
            case 'text_area':
            case 'text':
                return 'required';
            case 'file':
                return 'required|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:10240';
        }
    }

    // Danh sách đơn
    public function donDaNop(Request $request)
    {
        $masv = session('masv');
        if (!$masv) {
            return redirect()->to('/sv/');
        }

        $dondanop = $this->handler->getSubmittedPetitions($masv);

        return view('Sv/DonTu/DonDaNop')->with(['dondanop' => $dondanop]);
    }

    // Xem đơn
    public function donChiTiet(Request $request, $donId)
    {
        $masv = session('masv');
        if (!$masv) {
            return redirect()->to('/sv/');
        }

        $don = $this->handler->getPetitionDetails($donId);
        if (!$don || $don->masv !== $masv) {
            abort(404, 'Đơn không tồn tại hoặc không thuộc quyền sở hữu của bạn.');
        }

        $sinhvien = Helper::getSinhVienData($don->masv);
        $timeline = $this->handler->getPetitionTimeline($donId);
        $filedList = explode(',', $don->truong);

        $filedList = array_filter($filedList);
        $mangTruong = [];

        foreach ($filedList as $item) {
            $rs = $this->handler->getFieldWithPetitionData($item, $donId);

            if (null != $rs) {
                $mangTruong[$rs->id] = $rs;
            } else {
                $rsEmp = $this->handler->getFieldDetails($item);
                if ($rsEmp) {
                    $mangTruong[$rsEmp->id] = (object)[
                        'tentruong' => $rsEmp->tentruong,
                        'lienket' => $rsEmp->lienket,
                        'loai_id' => $rsEmp->loai_id,
                    ];
                }
            }
        }

        return view('sv.dontu.ChiTietDon')->with([
            'mangTruong' => $mangTruong,
            'don' => $don,
            'sinhvien' => $sinhvien,
            'timeline' => $timeline,
        ]);
    }

    public function capNhatDon(Request $request, $donId)
    {
        $masv = session('masv');
        if (!$masv) {
            return redirect()->to('/sv/');
        }

        $don = $this->handler->getPetitionForUpdate($donId);
        if (!$don || $don->masv !== $masv) {
            abort(404, 'Đơn không tồn tại!');
        }

        $maudon = $this->handler->getPetitionTemplate($don->maudon_id);
        if (!$maudon) {
            abort(404, 'Mẫu đơn không tồn tại!');
        }

        $listtruong = explode(',', $maudon->truong);
        $mangTruong = [];

        foreach ($listtruong as $item) {
            $rs = $this->handler->getFieldWithPetitionDataForUpdate($item, $donId);
            if (null != $rs) {
                array_push($mangTruong, $rs);
            }
        }

        return view('Sv/DonTu/SuaDon')->with([
            'truong' => $mangTruong,
            'maudon_id' => $don->maudon_id,
            'tendon' => $maudon->tenmaudon,
            'don' => $don,
        ]);
    }

    // Lưu sửa đổi
    public function capnhatdonStore(Request $request, $donId)
    {
        $masv = session('masv');
        if (!$masv) {
            return redirect()->to('/sv/');
        }

        $don = $this->handler->getPetitionForUpdate($donId);
        if (!$don || $don->masv !== $masv) {
            abort(404, 'Không tìm thấy mẫu đơn!');
        }

        $donChitiet = $this->handler->getActivePetitionDetails($don->id);
        if (!$donChitiet) {
            abort(404, 'Dữ liệu đơn không toàn vẹn! Vui lòng kiểm tra lại');
        }

        $dto = PetitionSubmissionDTO::fromRequest($request);
        $errors = $dto->validate();
        // Custom validation check: if updating, we might allow empty if files aren't changing,
        // but the DTO validation is generally okay.

        $mau = $this->handler->getPetitionTemplate($don->maudon_id);
        $term = $this->handler->applySessionOverrides();

        $thongtindon = [
            'updated_at' => Carbon::now(),
        ];

        $chitietdon = [
            'don_id' => $don->id,
            'trangthai' => 1,
            'created_at' => Carbon::now(),
        ];

        $traloiCauhoi = $dto->traloi;
        $traloiTaptin = $dto->taptin;

        $cauhoiMau = json_decode($mau->cauhoi, true) ?? [];
        if (count($traloiCauhoi) > count($cauhoiMau)) {
            $request->session()->flash('error', 'Câu trả lời không hợp lệ!');

            return back();
        }

        foreach ($cauhoiMau as $key => $item) {
            if (!isset($traloiCauhoi[$key])) {
                $traloiCauhoi[$key] = [];
            }
        }
        ksort($traloiCauhoi);
        $chitietdon['traloi_cauhoi'] = json_encode((object)$traloiCauhoi);

        // Handle attachments
        $arrayFileUrl = [];
        $taptinMau = json_decode($mau->taptin, true) ?? [];

        if (!empty($traloiTaptin)) {
            foreach ($taptinMau as $keyTt => $itemTt) {
                if (isset($traloiTaptin[$keyTt])) {
                    $tempUrl = 'https://google.com'; // Preserve existing placeholder logic
                    $arrayFileUrl[$keyTt] = $tempUrl;
                } else {
                    $arrayFileUrl[$keyTt] = null;
                }
            }
            $chitietdon['traloi_taptin'] = json_encode((object)$arrayFileUrl);
        } else {
            // Preserve old attachments if no new ones provided
            $chitietdon['traloi_taptin'] = $donChitiet->traloi_taptin;
        }

        $success = $this->handler->capNhatDonWithTransaction((string)$donId, $thongtindon, $chitietdon);

        if ($success) {
            $request->session()->flash('success', 'Đơn được cập nhật thành công!');
        } else {
            $request->session()->flash('error', 'Cập nhật đơn thất bại! Vui lòng thử lại sau!');
        }

        return back();
    }

    /*
        API Controller
    */
}
