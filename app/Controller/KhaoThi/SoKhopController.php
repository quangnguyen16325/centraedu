<?php

namespace App\Controller\KhaoThi;

use App\Controller\Base\AbstractKhaoThiController;
use App\Handler\KhaoThi\LophocphanHandler;
use App\Handler\KhaoThi\SoKhopHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use PHPMailer\PHPMailer\PHPMailer;

class SoKhopController extends AbstractKhaoThiController
{
    protected LophocphanHandler $handler;
    protected SoKhopHandler $soKhopHandler;

    public function __construct(LophocphanHandler $handler, SoKhopHandler $soKhopHandler)
    {
        parent::__construct();
        $this->handler = $handler;
        $this->soKhopHandler = $soKhopHandler;
    }

    public function khoasokhop(Request $Request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $this->soKhopHandler->soKhopLhp((int)$id);
        Session::flash('flash_message', 'Lớp học phần đã so khớp thành công và đã bị khóa nhập điểm');

        return redirect()->back();
    }

    public function mokhoakhaothi(Request $Request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $this->soKhopHandler->moKhoaLhp((int)$id);
        Session::flash('flash_message', 'Lớp học phần đã mở khóa điểm, vui lòng chú ý trạng thái bảng điểm vì GV đã có thể sửa điểm');

        return redirect()->back();
    }

    public function khoasokhopdoan(Request $Request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $this->soKhopHandler->soKhopDoan((int)$id);
        Session::flash('flash_message', 'Lớp đồ án đã so khớp thành công và đã bị khóa nhập điểm');

        return redirect()->back();
    }

    public function mokhoadoan(Request $Request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $this->soKhopHandler->moKhoaDoan((int)$id);
        Session::flash('flash_message', 'Lớp đồ án đã mở khóa điểm, vui lòng chú ý trạng thái bảng điểm vì GV đã có thể sửa điểm');

        return redirect()->back();
    }

    public function mokhoa(Request $Request, $id)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $type = $Request->type;
        $this->soKhopHandler->moKhoaNhapDiem((int)$id, (string)$type);
        Session::flash('flash_message', 'Lớp học phần đã mở khóa điểm, vui lòng chú ý trạng thái bảng điểm vì GV đã có thể sửa điểm');

        return redirect()->back();
    }

    public function getkhoadiem(Request $Request)
    {
        $namhoc = $this->handler->getNamhocList();
        $nhHienhanh = $this->handler->getNhHienHanh();

        // Use query params if provided, otherwise fall back to current semester
        $selectedNamhoc = $Request->query('namhoc', ($nhHienhanh->id ?? null));
        $selectedHocky = $Request->query('hocky', ($nhHienhanh->hocky ?? null));

        $cohortMap = $this->soKhopHandler->getClassesByCohort($selectedNamhoc, $selectedHocky);

        return view('khaothi.khoadiem.khoatheokhoa', compact('nhHienhanh', 'namhoc', 'cohortMap'));
    }

    public function khoadiem(Request $Request)
    {
        if (null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $Request->namhoc;
        $hocky = $Request->hocky;

        if ('' != $namhoc && '' != $hocky) {
            $this->soKhopHandler->khoaDiemTheoNamHoc((string)$namhoc, (string)$hocky);

            $text = 'Hệ thống quản lý đào tạo thông báo:<br/><br/>Hệ thống ghi nhận việc khóa điểm và chuyển điểm cho Phòng Đào tạo</b>.<br/> Đây là email tự động, vui lòng không phản hồi lại email này.';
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
            $mail->Subject = '[Hệ thống quản lý đào tạo] Đã khóa điểm và chuyển điểm cho phòng Đào tạo';
            $mail->Body = $text;
            $mail->AddAddress('lhnthao@vku.udn.vn', 'Phòng Khảo thí và đảm bảo chất lượng giáo dục');
            $mail->AddAddress('hntho@vku.udn.vn', 'Phòng Đào tạo');
            $mail->AddBCC('natuan@vku.udn.vn');

            if ($mail->Send()) {
                Session::flash('flash_message', 'Phòng KT&ĐBCLGD đã khóa và chuyển điểm cho Phòng Đào tạo các bước xử lý tiếp theo');
            }

            return redirect()->back();
        }

        return redirect()->back();
    }
}
