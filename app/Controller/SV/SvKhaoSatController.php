<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;
use App\Handler\SV\SvKhaoSatHandler;
use App\DTO\SV\SurveySubmissionDTO;
use App\DTO\Admin\ClassManagement\AcademicContextDTO;

class SvKhaoSatController extends AbstractSVController
{
    protected $handler;

    public function __construct(SvKhaoSatHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function lamKhaoSat(Request $request, $slug)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $email = session()->get('email');
        $ttSv = $this->handler->getStudentByEmail($email);

        if (null == $ttSv) {
            return redirect()->to('/sv/');
        }

        if ('' == $slug) {
            abort(404, 'Thiếu thông tin mẫu khảo sát!');
        }
        $mau = $this->handler->getSurveyBySlug($slug);

        if (null == $mau) {
            abort(404, 'Mẫu khảo sát không tồn tại!');
        }

        $cauhoi = $this->handler->getSurveyQuestions($mau->id);
        $phieutraloi = $this->handler->getStudentResponse($mau->id, $ttSv->masv);

        foreach ($cauhoi as $key => $value) {
            // Bổ sung ở đoạn elseif loại = 8
            if (4 == $value->loai) {
                $value->dapan = []; // Bổ sung
            } elseif (2 == $value->loai) {
                $value->dapan = []; // Bổ sung
            } elseif (8 == $value->loai) {
                $dapan = $this->handler->getAnswerOptions($value->id);

                if (null != $dapan) {
                    $value->dapan = $dapan;
                } else {
                    $dapan = [];
                }
            }
        }

        if (null != $phieutraloi) {
            $tracnghiem = explode(',', $phieutraloi->traloi);
            $tuluan = explode('][', $phieutraloi->tuluan);

            foreach ($cauhoi as $key => $value) {
                if (4 == $value->loai) {
                    $value->traloi = array_shift($tracnghiem);
                } elseif (2 == $value->loai) {
                    $value->traloi = array_shift($tuluan);
                } elseif (8 == $value->loai) {
                    $value->traloi = array_shift($tracnghiem);
                }
            }
        }

        return view('sv.khaosat.MauKhaoSat')->with(['mau' => $mau, 'cauhoi' => $cauhoi, 'ttSv' => $ttSv]);
    }

    public function lamKhaoSatPost(Request $request)
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        $ttSv = $this->handler->getStudentByEmail($email);
        if (!$ttSv) {
            return redirect()->to('/sv/');
        }

        $dto = SurveySubmissionDTO::fromRequest($request);
        $errors = $dto->validate();

        if (!empty($errors)) {
            $request->session()->flash('error', $errors);

            return back();
        }

        $countTruongTracnghiem = 0;
        $countTruongTuluan = 0;
        //Check thong tin mau
        $cauhoi = $this->handler->getSurveyQuestions($dto->mau_id);

        foreach ($cauhoi as $value) {
            if (4 == $value->loai) {
                $countTruongTracnghiem++;
            } elseif (2 == $value->loai) {
                $countTruongTuluan++;
            }
        }

        $tontai = $this->handler->getStudentResponse($dto->mau_id, $ttSv->masv);

        $tempTracnghiem = $dto->traloi;
        $tempTuluan = $dto->tuluan;
        $term = $this->handler->applySessionOverrides();

        // Validate giá trị ảo
        foreach ($tempTracnghiem as $key => $item) {
            if (is_array($item)) {
                $tempTracnghiem[$key] = implode('|', $item);
                continue;
            }

            if (!is_numeric($item)) {
                $tempTracnghiem[$key] = 0;
            }

            if (null === $this->handler->checkAnswerOption($tempTracnghiem[$key])) {
                $tempTracnghiem[$key] = 0;
            }
        }

        // Validate giá trị rỗng
        foreach ($tempTuluan as $key => $item) {
            if (null == $item || '' == $item) {
                $tempTuluan[$key] = 'Không có ý kiến!';
            }
        }
        // Check so luong truong hop le
        if ($countTruongTracnghiem > count($tempTracnghiem) || $countTruongTuluan > count($tempTuluan)) {
            session()->flash('error', 'Dữ liệu không hợp lệ!');

            return back();
        }

        // Xoá khoảng trắng và convert sang string
        $tempTracnghiemStr = implode(',', $tempTracnghiem);
        $tempTuluanStr = implode('][', array_map('trim', $tempTuluan));

        $data = [
            'masv' => $ttSv->masv,
            'traloi' => $tempTracnghiemStr,
            'tuluan' => $tempTuluanStr,
            'mau_id' => $dto->mau_id,
            'namhoc' => $term['id'],
            'hocky' => $term['hocky'],
            'updated_at' => Carbon::now(),
            'created_at' => Carbon::now(),
        ];

        $result = $this->handler->submitSurveyResponse($tontai, $data, $dto->mau_id);

        if ($result['success']) {
            $mau = $result['mau'];
            Session::flash('flash_message', 'VKU xin chân thành cảm ơn bạn đã dành thời gian thực hiện khảo sát ' . $mau->tenmau . '.<br/>VKU sẽ ghi nhận những ý kiến đóng góp của bạn và khắc phục chúng trong tương lai để cải thiện chất lượng dịch vụ – đem đến những trải nghiệm tuyệt vời nhất');

            return back();
        } else {
            session()->flash('error', 'Gửi khảo sát thất bại!');

            return back();
        }
    }
}
