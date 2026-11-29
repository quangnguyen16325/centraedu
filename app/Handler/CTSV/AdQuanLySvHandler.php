<?php

namespace App\Handler\CTSV;

use App\Helpers\CacheHelper;
use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Mail\InviteActivationMail;
use App\Entity\Sinhvien;
use App\Service\SinhvienService;
use App\Service\GiangvienService;
use PHPMailer\PHPMailer\PHPMailer;
use App\DTO\CTSV\StudentFilterDTO;
use App\DTO\CTSV\StudentProfileDTO;
use App\DTO\CTSV\TemporaryResidenceDTO;
use App\DTO\CTSV\StudentRewardDTO;
use App\DTO\CTSV\StudentDisciplineDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;
use App\Helpers\NamHocHelper;
use Exception;

class AdQuanLySvHandler extends BaseHandler
{
    private SinhvienService $sinhvienService;
    private GiangvienService $giangvienService;

    public function __construct(SinhvienService $sinhvienService, GiangvienService $giangvienService)
    {
        $this->sinhvienService = $sinhvienService;
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get Student List with filtering
     */
    public function getStudentList(StudentFilterDTO $dto)
    {
        $sinhvienStmt = DB::table('table_sinhvien')
            ->leftJoin('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->leftJoin('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->select('table_sinhvien.*', 'table_lopsh.tenlop', 'table_nganh.tennganh', 'table_sinhvien_chitiet.email_khac as email_canhan', 'table_sinhvien_chitiet.dienthoai as dienthoai2');

        if (isset($dto->masv)) {
            $search = $dto->masv;
            $sinhvienStmt->where(function ($query) use ($search) {
                $query->where('table_sinhvien.masv', 'LIKE', '%' . $search . '%')
                    ->orWhere('table_sinhvien.hodem', 'LIKE', '%' . $search . '%')
                    ->orWhere('table_sinhvien.ten', 'LIKE', '%' . $search . '%');
            });
        }

        if (isset($dto->lop)) {
            $sinhvienStmt->where('table_sinhvien.lopsh_id', '=', $dto->lop);
        }

        if (isset($dto->nganh)) {
            $sinhvienStmt->where('table_sinhvien.nganh_id', '=', $dto->nganh);
        }

        return $sinhvienStmt->paginate(50);
    }

    /**
     * Get Teacher Info by Email
     */
    public function getTeacherInfo($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    public function getStudentByMasv(string $masv)
    {
        return $this->sinhvienService->findByMasv($masv);
    }

    public function getStudentByEmail(string $email)
    {
        return $this->sinhvienService->findByEmail($email);
    }

    /**
     * Get All Classes
     */
    public function getAllClasses()
    {
        return DB::table('table_lopsh')->get();
    }

    /**
     * Get All Majors
     */
    public function getAllMajors()
    {
        return DB::table('table_nganh')->get();
    }

    /**
     * Get Student Full Details
     */
    public function getStudentFullDetails($masv)
    {
        $sinhvien = null;
        $sinhvienChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();

        // This JSON logic seems to be a fallback or specific source for static data
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvien = $item;
                    break;
                }
            }
        }

        if (null == $sinhvienChitiet) {
            return null; // Controller handles the exit message
        }

        $sinhvienChitiet->thanhphangiadinh = $sinhvienChitiet->thanhphangiadinh ? explode('|', $sinhvienChitiet->thanhphangiadinh) : null;
        $sinhvienTamtru = DB::table('table_sinhvien_tamtru')->where('masv', '=', $masv)->get();

        switch ($sinhvienChitiet->doanthe) {
            case 0:
                $sinhvienChitiet->doanthe = 'Không';
                break;
            case 1:
                $sinhvienChitiet->doanthe = 'Đoàn viên';
                break;
            case 2:
                $sinhvienChitiet->doanthe = 'Đảng viên';
                break;
        }

        $khenthuong = DB::table('table_sinhvien_khenthuong')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_khenthuong.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_khenthuong.hocky', '=', 'table_namhoc_hocky.hocky');
            })->where('masv', $masv)
            ->get();

        $kyluat = DB::table('table_sinhvien_kyluat')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_kyluat.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_kyluat.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('masv', $masv)->get();

        $logSinhvien = DB::table('table_log_sinhvien')
            ->join('table_log_loai', 'table_log_sinhvien.id_log_loai', '=', 'table_log_loai.id')
            ->where('masv', $masv)
            ->orderBy('created_at', 'DESC')
            ->get();

        $renluyen = DB::table('table_danhgiarenluyen')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_danhgiarenluyen.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_danhgiarenluyen.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->where('table_danhgiarenluyen.masv', $masv)
            ->get();

        $renluyenChart = [
            'value' => [],
            'label' => [],
        ];

        foreach ($renluyen as $key => $item) {
            array_push($renluyenChart['value'], $item->diem);
            array_push($renluyenChart['label'], 'HK ' . $item->hocky . ' ' . $item->nambatdau . '-' . $item->namketthuc);
        }

        $tamtru = DB::table('table_sinhvien_tamtru')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_tamtru.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_tamtru.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->get([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.masv',
                'table_sinhvien_tamtru.hocky',
                'table_sinhvien_tamtru.namhoc',
                'table_sinhvien_tamtru.sonha',
                'table_sinhvien_tamtru.thonto',
                'table_static_provinces.name as tinhthanh',
                'table_static_districts.name as quanhuyen',
                'table_static_wards.name as xaphuong',
                'table_sinhvien_tamtru.thoigianbatdau',
                'table_sinhvien_tamtru.tenchuho',
                'table_sinhvien_tamtru.sdtchuho',
                'table_sinhvien_tamtru.trangthai',
                'table_sinhvien_tamtru.created_at',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ]);

        return [
            'sinhvien' => $sinhvien,
            'sinhvien_chitiet' => $sinhvienChitiet,
            'sinhvienTamtru' => $sinhvienTamtru,
            'khenthuong' => $khenthuong,
            'kyluat' => $kyluat,
            'log_sinhvien' => $logSinhvien,
            'renluyen' => $renluyen,
            'renluyen_chart' => $renluyenChart,
            'tamtru' => $tamtru,
        ];
    }

    /**
     * Get Student Data for Edit View
     */
    public function getStudentForEdit($masv)
    {
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }

        $sinhvienChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();

        if (null == $sinhvienChitiet) {
            DB::insert('INSERT INTO table_sinhvien_chitiet(masv) VALUES(?)', [$masv]);
            $sinhvienChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();
        }

        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->select('table_sinhvien.*', 'table_sinhvien_chitiet.*', 'table_lopsh.tenlop', 'table_nganh.tennganh') // Ensure columns are selected to avoid collisions if needed, though * is used in controller
            ->first();

        if ($sinhvien) {
            $sinhvien->thanhphangiadinh = $sinhvien->thanhphangiadinh ? explode('|', $sinhvien->thanhphangiadinh) : null;
        }

        return ['sinhvien' => $sinhvien, 'sinhvien_static' => $sinhvienStatic];
    }

    /**
     * Update Student Profile
     */
    public function updateStudentProfile($masv, StudentProfileDTO $dto, $file = null)
    {
        $data = $this->prepareStudentUpdateData($dto);
        $sinhvienData = $data['sinhvien'];
        $chitietData = $data['chitiet'];

        // Handle Avatar Upload to R2
        if ($file) {
            $filename = $masv . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = 'avatars/' . $filename;

            try {
                $saved = Storage::disk('r2')->put($path, file_get_contents($file), 'public');

                if (!$saved) {
                    throw new Exception('Lỗi upload ảnh tới R2: không thể ghi file.');
                }

                $sinhvienData['anhthe'] = Storage::disk('r2')->url($path);
            } catch (Exception $e) {
                // Let controller handle the exception or return error
                throw new Exception('Lỗi upload ảnh: ' . $e->getMessage());
            }
        }

        $sinhvienData['updated_at'] = \Carbon\Carbon::now();
        $chitietData['updated_at'] = \Carbon\Carbon::now();

        DB::beginTransaction();

        try {
            $updateSinhvien = DB::table('table_sinhvien')->where('masv', $masv)->update($sinhvienData);
            $updateChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->update($chitietData);

            // Log
            DB::commit();
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 3,
                'created_at' => \Carbon\Carbon::now(),
            ]);

            // Clear Cache
            app('App\Controller\Admin\CacheController')->cacheSinhVienChiTiet();

            // Send Email
            $ttSv = DB::table('table_sinhvien')->select('id', 'hodem', 'ten', 'masv')->where('masv', $masv)->first();
            $this->sendProfileUpdateEmail($ttSv);

            return true;
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Send Profile Update Email
     */
    private function sendProfileUpdateEmail($ttSv)
    {
        $text = 'Hệ thống quản lý VKU thông báo:<br/><br/>Hệ thống ghi nhận có sự thay đổi lý lịch của SV  <b>' . $ttSv->hodem . ' ' . $ttSv->ten . ' (Mã: ' . $ttSv->masv . ')</b> <br/>- Thời gian thay đổi: ' . date('d-m-Y H:i A') . '<br/>- Xem lý lịch đã thay đổi: <a href="' . setting('app.base_url', 'https://daotao.vku.udn.vn') . '/sv/ly-lich/' . $ttSv->masv . '">tại đây</a><br/> Phòng CTSV vui lòng xem lại nhật ký, minh chứng để xác nhận thông tin sinh viên thay đổi là chính xác.<br/> Đây là email tự động, vui lòng không phản hồi lại email này.';

        try {
            $mail = new PHPMailer(true);
            $mail->isSMTP();
            $mail->SMTPDebug = 0;
            $mail->SMTPAuth = true;
            $mail->SMTPSecure = env('MAIL_ENCRYPTION', 'ssl');
            $mail->Host = env('MAIL_HOST', 'smtp.gmail.com');
            $mail->Port = env('MAIL_PORT', 465);
            $mail->IsHTML(true);
            $mail->Username = env('MAIL_USERNAME', 'no-reply@sict.udn.vn');
            $mail->Password = env('MAIL_PASSWORD', 'noreply1234');
            $mail->CharSet = 'UTF-8';
            $mail->SetFrom(env('MAIL_FROM_ADDRESS', 'no-reply@sict.udn.vn'), 'Hệ thống quản lý VKU');
            $mail->Subject = '[Hệ thống quản lý VKU] Đã cập nhật lý lịch sinh viên ' . $ttSv->hodem . ' ' . $ttSv->ten . ' (Mã: ' . $ttSv->masv . ')';
            $mail->Body = $text;
            $mail->AddBCC(setting('email.ctsv', 'phbinh@vku.udn.vn'));
            $mail->AddBCC(setting('email.bcc_admin', 'natuan@vku.udn.vn'));
            $mail->Send();
        } catch (Exception $e) {
            // Mail failed, but strictly we don't rollback transaction for mail failure
        }
    }

    /**
     * Get Student Data for Avatar View
     */
    public function getStudentForAvatar($masv)
    {
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->first();

        if ($sinhvien) {
            if (isset($sinhvien->avatar) && $sinhvien->avatar) {
                $sinhvien->avatar = asset($sinhvien->avatar);
            } else {
                $sinhvien->avatar = 'https://iptc.org/wp-content/uploads/2018/05/avatar-anonymous-300x300.png';
            }
        }

        $anhdatailen = DB::table('table_sinhvien_anhcu')->where('masv', '=', $masv)->get();

        return compact('sinhvien', 'anhdatailen');
    }

    /**
     * Approve Student Avatar
     */
    public function approveAvatar($masv)
    {
        $sinhvien = DB::table('table_sinhvien_chitiet')->where('masv', '=', $masv)->first();

        if (!$sinhvien) {
            return ['status' => false, 'notify' => 0];
        }

        $oldPath = 'AnhHoSoCu/' . $masv . '_' . time() . '.png';

        if (isset($sinhvien->avatar) && $sinhvien->avatar && file_exists(public_path($sinhvien->avatar))) {
            \Illuminate\Support\Facades\File::copy(public_path($sinhvien->avatar), public_path($oldPath));
            DB::table('table_sinhvien_anhcu')->insert([
                'masv' => $masv,
                'duongdan' => $oldPath,
                'created_at' => \Carbon\Carbon::now(),
            ]);
        }

        if (isset($sinhvien->avatar_temp) && $sinhvien->avatar_temp && file_exists(public_path($sinhvien->avatar_temp))) {
            $copy = \Illuminate\Support\Facades\File::copy(public_path($sinhvien->avatar_temp), public_path('AnhHoSo/' . $masv . '.png'));

            if ($copy) {
                DB::table('table_sinhvien_chitiet')->where('masv', '=', $masv)->update(['avatar' => 'AnhHoSo/' . $masv . '.png', 'avatar_temp' => null]);

                return ['status' => true, 'notify' => 1];
            }
        }

        return ['status' => false, 'notify' => 0];
    }

    /*
    |--------------------------------------------------------------------------
    | Rewards (Khen Thuong)
    |--------------------------------------------------------------------------
    */

    public function getStudentRewardsAndDiscipline($masv)
    {
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }

        if (!$sinhvienStatic) {
            return null;
        }

        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->first();

        $khenthuong = DB::table('table_sinhvien_khenthuong')->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_khenthuong.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_khenthuong.hocky', '=', 'table_namhoc_hocky.hocky');
        })->where('table_sinhvien_khenthuong.masv', $masv)
            ->where('table_sinhvien_khenthuong.trangthai', 1)
            ->get([
                'table_sinhvien_khenthuong.id',
                'table_sinhvien_khenthuong.masv',
                'table_sinhvien_khenthuong.noidung',
                'table_sinhvien_khenthuong.capkhenthuong',
                'table_sinhvien_khenthuong.soquyetdinh',
                'table_sinhvien_khenthuong.thoigian',
                'table_sinhvien_khenthuong.created_at',
                'table_sinhvien_khenthuong.updated_at',
                'table_sinhvien_khenthuong.namhoc',
                'table_sinhvien_khenthuong.hocky',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ]);

        $kyluat = DB::table('table_sinhvien_kyluat')->join('table_namhoc_hocky', function ($join) {
            $join->on('table_sinhvien_kyluat.namhoc', '=', 'table_namhoc_hocky.id');
            $join->on('table_sinhvien_kyluat.hocky', '=', 'table_namhoc_hocky.hocky');
        })
            ->where('table_sinhvien_kyluat.masv', $masv)
            ->where('table_sinhvien_kyluat.trangthai', 1)
            ->get([
                'table_sinhvien_kyluat.id',
                'table_sinhvien_kyluat.masv',
                'table_sinhvien_kyluat.noidung',
                'table_sinhvien_kyluat.capquyetdinh',
                'table_sinhvien_kyluat.hinhthuckyluat',
                'table_sinhvien_kyluat.soquyetdinh',
                'table_sinhvien_kyluat.thoigian',
                'table_sinhvien_kyluat.created_at',
                'table_sinhvien_kyluat.updated_at',
                'table_sinhvien_kyluat.namhoc',
                'table_sinhvien_kyluat.hocky',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ]);

        return ['sinhvien' => $sinhvien, 'sinhvien_static' => $sinhvienStatic, 'khenthuong' => $khenthuong, 'kyluat' => $kyluat];
    }

    public function getAddRewardData($masv)
    {
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->first();

        // Using distinct IDs as in controller
        $namhocHocky = DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');

        return ['sinhvien' => $sinhvien, 'namhoc_hocky' => $namhocHocky];
    }

    public function createReward($masv, StudentRewardDTO $dto)
    {
        $data = $dto->toArray();
        $data['masv'] = $masv;
        $data['created_at'] = \Carbon\Carbon::now();
        // Assuming 'trangthai' defaults to 1 in DB or is not set logic in controller didn't set it explicitly but 'khenThuong' view filters by it.
        // It likely defaults to 1.

        $response = DB::table('table_sinhvien_khenthuong')->insert($data);

        if ($response) {
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 4,
                'created_at' => \Carbon\Carbon::now(),
            ]);
        }

        return $response;
    }

    public function getRewardForEdit($masv, $id)
    {
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->first();
        $khenthuong = DB::table('table_sinhvien_khenthuong')->where('masv', $masv)->where('id', $id)->first();
        $namhocHocky = DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');

        return ['sinhvien' => $sinhvien, 'khenthuong' => $khenthuong, 'namhoc_hocky' => $namhocHocky];
    }

    public function updateReward($masv, $id, StudentRewardDTO $dto)
    {
        $data = $dto->toArray();
        $data['updated_at'] = \Carbon\Carbon::now();
        $response = DB::table('table_sinhvien_khenthuong')->where('id', $id)->update($data);

        if ($response) {
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 6,
                'created_at' => \Carbon\Carbon::now(),
            ]);
        }

        return $response;
    }

    public function deleteReward($id)
    {
        return DB::table('table_sinhvien_khenthuong')->where('id', $id)->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Discipline (Ky Luat)
    |--------------------------------------------------------------------------
    */

    public function getAddDisciplineData($masv)
    {
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->first();
        $namhocHocky = DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');

        return ['sinhvien' => $sinhvien, 'namhoc_hocky' => $namhocHocky];
    }

    public function createDiscipline($masv, StudentDisciplineDTO $dto)
    {
        $data = $dto->toArray();
        $data['masv'] = $masv;
        $data['created_at'] = \Carbon\Carbon::now();

        $response = DB::table('table_sinhvien_kyluat')->insert($data);

        if ($response) {
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 5,
                'created_at' => \Carbon\Carbon::now(),
            ]);
        }

        return $response;
    }

    public function getDisciplineForEdit($masv, $id)
    {
        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->first();
        $kyluat = DB::table('table_sinhvien_kyluat')->where('masv', $masv)->where('id', $id)->first();
        $namhocHocky = DB::table('table_namhoc_hocky')->addSelect(['id', 'nambatdau', 'namketthuc'])->distinct()->get('id');

        return ['sinhvien' => $sinhvien, 'kyluat' => $kyluat, 'namhoc_hocky' => $namhocHocky];
    }

    public function updateDiscipline($masv, $id, StudentDisciplineDTO $dto)
    {
        $data = $dto->toArray();
        $data['updated_at'] = \Carbon\Carbon::now();
        $response = DB::table('table_sinhvien_kyluat')->where('id', $id)->update($data);

        if ($response) {
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 7,
                'created_at' => \Carbon\Carbon::now(),
            ]);
        }

        return $response;
    }

    public function deleteDiscipline($id)
    {
        return DB::table('table_sinhvien_kyluat')->where('id', $id)->delete();
    }

    /*
    |--------------------------------------------------------------------------
    | Temporary Residence (Tam Tru)
    |--------------------------------------------------------------------------
    */

    public function getTemporaryResidenceData($masv, ?AcademicContextDTO $dto = null)
    {
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }

        $sinhvien = DB::table('table_sinhvien')->where('table_sinhvien.masv', $masv)
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->first();

        if (!$sinhvien) {
            return null;
        }

        $term = $this->applySessionOverrides($dto);
        $hockyInfo = (object)$term;

        $khaibaohientai = DB::table('table_sinhvien_tamtru')->where(['masv' => $masv, 'namhoc' => $term['id'], 'hocky' => $term['hocky'], 'hienhanh' => 1])->first();

        $tamtru = DB::table('table_sinhvien_tamtru')
            ->join('table_namhoc_hocky', function ($join) {
                $join->on('table_sinhvien_tamtru.namhoc', '=', 'table_namhoc_hocky.id');
                $join->on('table_sinhvien_tamtru.hocky', '=', 'table_namhoc_hocky.hocky');
            })
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->where('table_sinhvien_tamtru.trangthai', '=', 1)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->get([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.masv',
                'table_sinhvien_tamtru.hocky',
                'table_sinhvien_tamtru.namhoc',
                'table_sinhvien_tamtru.sonha',
                'table_sinhvien_tamtru.thonto',
                'table_static_provinces.name as tinhthanh',
                'table_static_districts.name as quanhuyen',
                'table_static_wards.name as xaphuong',
                'table_sinhvien_tamtru.thoigianbatdau',
                'table_sinhvien_tamtru.tenchuho',
                'table_sinhvien_tamtru.sdtchuho',
                'table_sinhvien_tamtru.hienhanh',
                'table_sinhvien_tamtru.created_at',
                'table_namhoc_hocky.nambatdau',
                'table_namhoc_hocky.namketthuc',
            ]);

        return ['sinhvien' => $sinhvien, 'sinhvien_static' => $sinhvienStatic, 'tamtru' => $tamtru, 'hocky_info' => $hockyInfo, 'khaibaohientai' => $khaibaohientai];
    }

    public function getCreateTamTruData($masv, $tamtruId = null)
    {
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }

        if (!$sinhvienStatic) {
            return null;
        }

        $tamtru = null;

        if ($tamtruId) {
            $tamtru = DB::table('table_sinhvien_tamtru')
                ->where('masv', '=', $masv)
                ->where('id', '=', $tamtruId)
                ->first();
        }

        $tamtrukey = DB::table('table_sinhvien_tamtru')
            ->where('masv', '=', $masv)
            ->orderBy('created_at', 'desc')
            ->first();

        $tamtrukey = (null != $tamtrukey) ? $tamtrukey->id : null;
        $tinhthanh = DB::table('table_static_provinces')->orderBy('name')->get();
        $hockyInfo = DB::table('table_namhoc_hocky')->get();

        return ['sinhvien_static' => $sinhvienStatic, 'tamtru' => $tamtru, 'tamtrukey' => $tamtrukey, 'tinhthanh' => $tinhthanh, 'hocky_info' => $hockyInfo];
    }

    public function createTamTru($masv, TemporaryResidenceDTO $dto)
    {
        $result = $this->processTamTruData($dto);

        if ($result['error']) {
            return false;
        }

        $data = $result['data'];
        $data['trangthai'] = 1;
        $data['created_at'] = \Carbon\Carbon::now();
        $data['masv'] = $masv;

        // Check old record to disable if needed (handled in controller logic? No, controller logic disables 'tamtrucu')
        // Controller Logic:
        // $tamtrucu = DB::table('table_sinhvien_tamtru')->where('masv', $masv)->where('trangthai', 1)->first();
        // if ($tamtrucu) update trangthai=0

        // Wait, creates usually don't disable all previous unless it's strictly one active.
        // The controller logic:
        // $tamtrucu = DB::table('table_sinhvien_tamtru')->where('masv', $masv)->where('trangthai', 1)->first();
        // if (isset($tamtrucu)) update(['trangthai' => 0]);
        // This implies only ONE active record allowed?
        // But the loop later says `if (isset($tamtrucu))` disable it.
        // I will replicate this logic.

        $tamtrucu = DB::table('table_sinhvien_tamtru')->where('masv', $masv)->where('trangthai', 1)->first();

        DB::beginTransaction();

        try {
            if ($tamtrucu && is_object($tamtrucu)) {
                DB::table('table_sinhvien_tamtru')->where('id', $tamtrucu->id)->update(['trangthai' => 0]);
            }

            $insert = DB::table('table_sinhvien_tamtru')->insert($data);

            if ($insert) {
                DB::table('table_log_sinhvien')->insert([
                    'masv' => $masv,
                    'id_log_loai' => 2,
                    'chitiet' => 'Phòng công tác sinh viên đã thêm bản ghi tạm trú',
                    'created_at' => \Carbon\Carbon::now(),
                ]);
            }
            DB::commit();

            return $insert;
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    public function getTamTruForEdit($masv, $id)
    {
        // Similar to getCreateTamTruData (sv_static)
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }

        if (!$sinhvienStatic) {
            return null;
        }

        $tamtru = DB::table('table_sinhvien_tamtru')
            ->where('masv', '=', $masv)
            ->where('id', '=', $id)
            ->first();

        if (!$tamtru) {
            return 'not_found'; // Special flag or throw exc
        }

        if ($tamtru && is_object($tamtru)) {
            $tamtru->namhoc_hocky = implode('|', [$tamtru->namhoc ?? '', $tamtru->hocky ?? '']);
        }

        $tinhthanh = DB::table('table_static_provinces')->orderBy('name')->get();
        $hockyInfo = DB::table('table_namhoc_hocky')->get();

        return ['sinhvien_static' => $sinhvienStatic, 'tamtru' => $tamtru, 'tinhthanh' => $tinhthanh, 'hocky_info' => $hockyInfo];
    }

    public function updateTamTru($masv, $id, TemporaryResidenceDTO $dto)
    {
        $result = $this->processTamTruData($dto);

        if ($result['error']) {
            return false;
        }

        $data = $result['data'];
        $data['updated_at'] = \Carbon\Carbon::now();

        DB::beginTransaction();

        try {
            if (isset($data['hienhanh']) && $data['hienhanh']) {
                DB::table('table_sinhvien_tamtru')
                    ->where('masv', $masv)
                    ->where('hienhanh', 1)
                    ->update(['trangthai' => 0]); // Controller updates 'trangthai' to 0 if new one is hienhanh?
                // Controller line 1189: update(['trangthai' => 0]) where hienhanh=1 ??
                // It seems if setting new one as current, disable old current ones.
            }

            $update = DB::table('table_sinhvien_tamtru')->where('id', $id)->update($data);

            if ($update) {
                DB::table('table_log_sinhvien')->insert([
                    'masv' => $masv,
                    'id_log_loai' => 2,
                    'chitiet' => 'Phòng công tác sinh viên đã cập nhật bản ghi tạm trú',
                    'created_at' => \Carbon\Carbon::now(),
                ]);
            }
            DB::commit();

            return $update;
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    public function deleteTamTru($masv, $id)
    {
        $xoa = DB::table('table_sinhvien_tamtru')->where('id', $id)
            ->update([
                'updated_at' => \Carbon\Carbon::now(),
                'trangthai' => 0,
            ]);

        if ($xoa) {
            DB::table('table_log_sinhvien')->insert([
                'masv' => $masv,
                'id_log_loai' => 12,
                'chitiet' => "Xoá thông tin tạm trú #$id", // Controller says "Xoá thông tin khen thưởng #$id" (Line 1231). Copy paste error in controller. I will fix to "tạm trú".
                'created_at' => \Carbon\Carbon::now(),
            ]);

            return true;
        }

        return false;
    }

    public function getProfileForExport($masv)
    {
        $sinhvienStatic = null;
        $sinhvienAllContent = CacheHelper::getRaw(('config/sinhvien_full.json'));

        if ($sinhvienAllContent) {
            $sinhvienAll = json_decode($sinhvienAllContent);

            foreach ($sinhvienAll as $key => $item) {
                if ($item->masv == $masv) {
                    $sinhvienStatic = $item;
                    break;
                }
            }
        }
        $sinhvien = $sinhvienStatic; // Controller uses this helper, which returns sv_static found in json

        if (!$sinhvien) {
            return null;
        }

        $sinhvienChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $masv)->first();

        if ($sinhvienChitiet) {
            if ($sinhvienChitiet->thanhphangiadinh) {
                $sinhvienChitiet->thanhphangiadinh = explode('|', $sinhvienChitiet->thanhphangiadinh);
            }

            switch ($sinhvienChitiet->doanthe) {
                case 0:
                    $sinhvienChitiet->doanthe = 'Không';
                    break;
                case 1:
                    $sinhvienChitiet->doanthe = 'Đoàn viên';
                    break;
                case 2:
                    $sinhvienChitiet->doanthe = 'Đảng viên';
                    break;
            }
        }

        $sinhvienTamtru = DB::table('table_sinhvien_tamtru')
            ->join('table_static_provinces', 'table_sinhvien_tamtru.tinhthanh_id', 'table_static_provinces.id')
            ->join('table_static_districts', 'table_sinhvien_tamtru.quanhuyen_id', 'table_static_districts.id')
            ->join('table_static_wards', 'table_sinhvien_tamtru.xaphuong_id', 'table_static_wards.id')
            ->where('table_sinhvien_tamtru.masv', '=', $masv)
            ->where('table_sinhvien_tamtru.hienhanh', '=', 1)
            ->orderBy('table_sinhvien_tamtru.created_at', 'desc')
            ->first([
                'table_sinhvien_tamtru.id',
                'table_sinhvien_tamtru.masv',
                'table_sinhvien_tamtru.hocky',
                'table_sinhvien_tamtru.namhoc',
                'table_sinhvien_tamtru.sonha',
                'table_sinhvien_tamtru.thonto',
                'table_static_provinces.name as tinhthanh',
                'table_static_districts.name as quanhuyen',
                'table_static_wards.name as xaphuong',
                'table_sinhvien_tamtru.thoigianbatdau',
                'table_sinhvien_tamtru.tenchuho',
                'table_sinhvien_tamtru.sdtchuho',
                'table_sinhvien_tamtru.hienhanh',
                'table_sinhvien_tamtru.created_at',
            ]);

        return ['sinhvien' => $sinhvien, 'sinhvien_chitiet' => $sinhvienChitiet, 'sinhvien_tamtru' => $sinhvienTamtru];
    }

    /**
     * Get Debug Email List (Class 17)
     */
    public function getDebugEmailList()
    {
        $email = '';
        $user = DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->where('table_sinhvien.lopsh_id', 17)
            ->get('table_sinhvien.email');

        foreach ($user as $value) {
            $email = $email . $value->email . ',';
        }

        return $email;
    }

    /**
     * Process Tam Tru Data from Request
     */
    public function processTamTruData(TemporaryResidenceDTO $dto)
    {
        $namhocHocky = null;

        if (isset($dto->namhoc_hocky)) {
            $namhocHocky = explode('|', $dto->namhoc_hocky);
        }

        $msg = [];
        $error = 0;
        $phoneRegex = '/(84|0[3|5|7|8|9])+([0-9]{8})\b/';
        $data = [];

        if (isset($dto->sdtchuho)) {
            $validateSdt = preg_match($phoneRegex, $dto->sdtchuho);

            // Validate số điện thoại
            if ($validateSdt) {
                $data['sdtchuho'] = $dto->sdtchuho;
            } else {
                array_push($msg, 'SĐT chủ hộ không hợp lệ');
                $error = 1;
            }
        }

        if ($dto->xaphuong_id && $dto->quanhuyen_id && $dto->tinhthanh_id && $dto->sonha && $dto->thonto) {
            $data['xaphuong_id'] = $dto->xaphuong_id;
            $data['quanhuyen_id'] = $dto->quanhuyen_id;
            $data['tinhthanh_id'] = $dto->tinhthanh_id;
            $data['sonha'] = $dto->sonha;
            $data['thonto'] = $dto->thonto;
        } else {
            array_push($msg, 'Địa chỉ không hợp lệ');
            $error = 1;
        }

        if ($dto->tenchuho) {
            $data['tenchuho'] = $dto->tenchuho;
        } else {
            array_push($msg, 'Tên chủ hộ không hợp lệ');
            $error = 1;
        }

        if ($dto->thoigianbatdau) {
            $data['thoigianbatdau'] = $dto->thoigianbatdau;
        } else {
            array_push($msg, 'Thời gian bắt đầu không được bỏ trống');
            $error = 1;
        }

        // Tiep tuc cap nhat
        if ($dto->hienhanh) {
            $data['hienhanh'] = $dto->hienhanh;
        }

        if (is_array($namhocHocky)) {
            if (count($namhocHocky) > 1) {
                $data['namhoc'] = $namhocHocky[0];
                $data['hocky'] = $namhocHocky[1];
            } else {
                array_push($msg, 'Năm học học kỳ không được bỏ trống!');
                $error = 1;
            }
        }

        // Trim values
        foreach ($data as $key => $value) {
            if (is_string($value)) {
                $data[$key] = trim($value);
            }
        }

        return [
            'error' => $error,
            'msg' => $msg,
            'data' => $data,
        ];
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
     * Prepare Student Update Data
     */
    public function prepareStudentUpdateData(StudentProfileDTO $dto)
    {
        $chitiet = $dto->chitiet;
        $sinhvienData = $dto->sinhvien;

        $canhan = $chitiet['canhan'] ?? [];
        $giadinh = $chitiet['giadinh'] ?? [];
        $lienlac = $chitiet['lienlac'] ?? [];
        $diachi = $chitiet['diachi'] ?? [];

        if (isset($giadinh['thanhphangiadinh'])) {
            if (count($giadinh['thanhphangiadinh']) > 0) {
                // Filter out empty values from siblings array
                $giadinh['thanhphangiadinh'] = array_filter($giadinh['thanhphangiadinh'], function ($value) {
                    return !is_null($value) && '' !== $value;
                });
                $giadinh['thanhphangiadinh'] = implode('|', $giadinh['thanhphangiadinh']);
            }
        } else {
            $giadinh['thanhphangiadinh'] = null;
        }

        $chitietData = array_merge($canhan, $giadinh, $lienlac, $diachi);

        return [
            'sinhvien' => $sinhvienData,
            'chitiet' => $chitietData,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Student Import
    |--------------------------------------------------------------------------
    */

    /**
     * Get all lop sinh hoat for dropdown selection.
     */
    public function getAllLopSinhHoat()
    {
        return DB::table('table_lopsh')
            ->orderBy('khoaK', 'desc')
            ->orderBy('tenlop')
            ->get(['id', 'tenlop', 'khoaK']);
    }

    /**
     * Store a single new student (insert table_sinhvien + table_sinhvien_chitiet).
     *
     * @param \App\DTO\CTSV\StudentImportRowDTO $dto
     * @param int|null $lopshId
     */
    public function storeStudent(\App\DTO\CTSV\StudentImportRowDTO $dto, ?int $lopshId = null): void
    {
        DB::beginTransaction();

        try {
            DB::table('table_sinhvien')->insert([
                'masv' => $dto->masv,
                'hodem' => $dto->hodem,
                'ten' => $dto->ten,
                'email' => $dto->email ?: null,
                'ngaysinh' => $dto->ngaysinhForDb(),
                'gioitinh' => !empty($dto->gioitinh) ? $dto->gioitinhNormalized() : null,
                'lopsh_id' => $lopshId,
                'updated_at' => \Carbon\Carbon::now(),
            ]);

            DB::table('table_sinhvien_chitiet')->insert([
                'masv' => $dto->masv,
                'dienthoai' => $dto->dienthoai ?: null,
                'diachi' => $dto->diachi ?: null,
                'queque' => $dto->queque ?: null,
                'cmnd' => $dto->cmnd ?: null,
                'dantoc' => $dto->dan_toc ?: null,
            ]);

            DB::table('table_log_sinhvien')->insert([
                'masv' => $dto->masv,
                'id_log_loai' => 1,
                'chitiet' => 'Import sinh viên mới',
                'created_at' => \Carbon\Carbon::now(),
            ]);

            DB::commit();

            // Auto-send activation invite if email is present
            if (!empty($dto->email)) {
                $this->sendActivationInvite($dto->email, trim(($dto->hodem ?? '') . ' ' . ($dto->ten ?? '')));
            }
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Send activation invite email to a newly created student.
     * Creates a token, inserts into table_invitations, and sends email.
     * Failures are logged but do not throw.
     *
     * @param string $email
     * @param string $studentName
     * @return bool
     */
    public function sendActivationInvite(string $email, string $studentName): bool
    {
        try {
            $token = Str::random(64);
            $adminEmail = session()->get('emailadmin', 'system');

            // Check if already activated
            $sv = DB::table('table_sinhvien')->where('email', $email)->first();

            if (!$sv || ($sv->is_activated ?? false)) {
                return false;
            }

            // Upsert invitation
            $existing = DB::table('table_invitations')
                ->where('email', $email)
                ->where('status', 'pending')
                ->first();

            if ($existing) {
                DB::table('table_invitations')
                    ->where('id', $existing->id)
                    ->update([
                        'token' => $token,
                        'invited_by' => $adminEmail,
                        'expires_at' => now()->addDays(7),
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('table_invitations')->insert([
                    'email' => $email,
                    'token' => $token,
                    'role' => 'sinhvien',
                    'invited_by' => $adminEmail,
                    'status' => 'pending',
                    'expires_at' => now()->addDays(7),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            // Update sinhvien token
            DB::table('table_sinhvien')
                ->where('email', $email)
                ->update(['activation_token' => $token]);

            // Send email
            $activateUrl = url('/sv/auth/activate/' . $token);
            $schoolName = setting('app.school_name', 'Hệ thống Đào tạo');
            Mail::to($email)->send(new InviteActivationMail($activateUrl, $studentName, $schoolName));

            return true;
        } catch (Exception $e) {
            Log::error('Auto invite failed for ' . $email . ': ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Update an existing student record (overwrite mode).
     *
     * @param \App\DTO\CTSV\StudentImportRowDTO $dto
     * @param int|null $lopshId
     */
    public function updateStudent(\App\DTO\CTSV\StudentImportRowDTO $dto, ?int $lopshId = null): void
    {
        DB::beginTransaction();

        try {
            $updateSv = [
                'hodem' => $dto->hodem,
                'ten' => $dto->ten,
                'updated_at' => \Carbon\Carbon::now(),
            ];

            if ($dto->email) {
                $updateSv['email'] = $dto->email;
            }

            if ($dto->ngaysinh) {
                $updateSv['ngaysinh'] = $dto->ngaysinhForDb();
            }

            if ($dto->gioitinh) {
                $updateSv['gioitinh'] = $dto->gioitinhNormalized();
            }

            if ($lopshId) {
                $updateSv['lopsh_id'] = $lopshId;
            }

            DB::table('table_sinhvien')->where('masv', $dto->masv)->update($updateSv);

            $existsChitiet = DB::table('table_sinhvien_chitiet')->where('masv', $dto->masv)->exists();

            if ($existsChitiet) {
                $updateChitiet = [];

                if ($dto->dienthoai) {
                    $updateChitiet['dienthoai'] = $dto->dienthoai;
                }

                if ($dto->diachi) {
                    $updateChitiet['diachi'] = $dto->diachi;
                }

                if ($dto->queque) {
                    $updateChitiet['queque'] = $dto->queque;
                }

                if ($dto->cmnd) {
                    $updateChitiet['cmnd'] = $dto->cmnd;
                }

                if ($dto->dan_toc) {
                    $updateChitiet['dantoc'] = $dto->dan_toc;
                }

                if (!empty($updateChitiet)) {
                    DB::table('table_sinhvien_chitiet')->where('masv', $dto->masv)->update($updateChitiet);
                }
            } else {
                DB::table('table_sinhvien_chitiet')->insert([
                    'masv' => $dto->masv,
                    'dienthoai' => $dto->dienthoai ?: null,
                    'diachi' => $dto->diachi ?: null,
                    'queque' => $dto->queque ?: null,
                    'cmnd' => $dto->cmnd ?: null,
                    'dantoc' => $dto->dan_toc ?: null,
                ]);
            }

            DB::table('table_log_sinhvien')->insert([
                'masv' => $dto->masv,
                'id_log_loai' => 3,
                'chitiet' => 'Import CSV — ghi đè dữ liệu',
                'created_at' => \Carbon\Carbon::now(),
            ]);

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Assign a student to a lop sinh hoat.
     */
    public function assignStudentToLop(string $masv, int $lopshId): void
    {
        DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->update(['lopsh_id' => $lopshId, 'updated_at' => \Carbon\Carbon::now()]);
    }

    /**
     * Bulk import: process parsed rows, apply overwrite/skip, assign to lop.
     *
     * @param \App\DTO\CTSV\StudentImportRowDTO[] $rows
     * @param bool $overwrite
     * @param int|null $lopshId
     * @return array{success:int, skipped:int, overwritten:int, errors:array<int,array>}
     */
    public function bulkImport(array $rows, bool $overwrite = false, ?int $lopshId = null): array
    {
        $result = ['success' => 0, 'skipped' => 0, 'overwritten' => 0, 'errors' => []];

        foreach ($rows as $index => $dto) {
            if (!$dto->isValid()) {
                $result['errors'][] = [
                    'row' => $index + 2, // +2 because row 1 is header
                    'masv' => $dto->masv,
                    'errors' => $dto->errors,
                ];
                continue;
            }

            try {
                if ($dto->isDuplicate) {
                    if ($overwrite) {
                        $this->updateStudent($dto, $lopshId);
                        $result['overwritten']++;
                    } else {
                        $result['skipped']++;
                    }
                } else {
                    $this->storeStudent($dto, $lopshId);
                    $result['success']++;
                }
                // Note: storeStudent already calls sendActivationInvite
            } catch (Exception $e) {
                $result['errors'][] = [
                    'row' => $index + 2,
                    'masv' => $dto->masv,
                    'errors' => ['Lỗi DB: ' . $e->getMessage()],
                ];
            }
        }

        return $result;
    }

    /**
     * Get students with no lop sinh hoat assigned (lopsh_id IS NULL).
     */
    public function getSvChuaCoLop()
    {
        return DB::table('table_sinhvien')
            ->whereNull('lopsh_id')
            ->orWhere('lopsh_id', 0)
            ->orderBy('hodem')
            ->orderBy('ten')
            ->get(['masv', 'hodem', 'ten', 'email', 'ngaysinh', 'gioitinh', 'lopsh_id']);
    }

    /**
     * Check whether a student exists by student code.
     *
     * @param string $masv
     *
     * @return bool
     */
    public function studentExistsByMasv(string $masv): bool
    {
        return DB::table('table_sinhvien')->where('masv', $masv)->exists();
    }
}
