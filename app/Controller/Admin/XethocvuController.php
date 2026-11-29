<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\XethocvuHandler;
use App\DTO\Admin\Academic\AcademicReviewDTO;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class XethocvuController extends AbstractAdminController
{
    private $handler;

    public function __construct(XethocvuHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getlopSH(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $khoa = '' == session()->get('emailphutrach') ? null : session()->get('emailphutrach');
        $dslopsh = $this->handler->getClassList($khoa);

        return view('admincp.xethocvu.xhv_lopsh', compact('dslopsh'));
    }

    public function getKyHoc($id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getKyHocData($id);

        return view('admincp.hocvu.hocvu_ky', $data);
    }

    public function postxethocvu(): void
    {
        $this->handler->processXetHocVu(AcademicReviewDTO::fromRequest(request()));
    }

    public function get_ajax_hocvu_hocky(): string
    {
        return $this->handler->getHocVuHocKyHtml(AcademicReviewDTO::fromRequest(request()));
    }

    public function get_ajax_hocvu_report(): string
    {
        return json_encode($this->handler->getHocVuReport(AcademicReviewDTO::fromRequest(request())));
    }

    public function getdscanhbao(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getDSCanhBao(AcademicReviewDTO::fromRequest(request()));

        return view('admincp.hocvu.hocvu_dscanhbao', $data);
    }

    public function getTichluy($id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            if ('' == session()->get('emailphutrach')) {
                return redirect()->to('/admincp');
            }
        }

        $data = $this->handler->getTichLuyData($id);

        return view('admincp.hocvu.tichluy_hocky', $data);
    }

    public function posttichluy(): void
    {
        $this->handler->processTichLuy(AcademicReviewDTO::fromRequest(request()));
    }

    public function get_ajax_tichluy_ds(): string
    {
        return $this->handler->getTichLuyDsHtml(AcademicReviewDTO::fromRequest(request()));
    }

    public function get_ajax_tichluy_report(): string
    {
        return json_encode($this->handler->getTichLuyReport(AcademicReviewDTO::fromRequest(request())));
    }

    public function getdstlyeu(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getDSTLYeu(AcademicReviewDTO::fromRequest(request()));

        return view('admincp.hocvu.tichluy_yeu', $data);
    }

    public function update_ds(): void
    {
        $this->handler->createHocVuRecords(AcademicReviewDTO::fromRequest(request()));
    }
}
