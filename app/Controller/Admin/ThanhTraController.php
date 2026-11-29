<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ThanhTraHandler;
use App\DTO\Admin\Audit\InspectionFilterDTO;
use App\DTO\Admin\Audit\ViolationDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ThanhTraController extends AbstractAdminController
{
    private $handler;

    public function __construct(ThanhTraHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function hienthi(Request $req): View|RedirectResponse
    {
        if (!Auth::check() && null == session()->get('emailthanhtra')) {
            return redirect()->to('/admincp/');
        }

        $dto = InspectionFilterDTO::fromRequest($req);
        $data = $this->handler->getScheduleData($dto);

        return view('thanhtra.login', $data);
    }

    public function themditre(Request $request): RedirectResponse
    {
        $strAttachment = '';

        if ($request->hasFile('Attachment')) {
            $strAttachment = $this->handler->handleFileUpload($request->file('Attachment'));
        }

        $dto = ViolationDTO::fromRequest($request, $strAttachment);
        $this->handler->saveViolation($dto);

        return redirect()->back();
    }

    public function xoa(Request $request): RedirectResponse
    {
        $this->handler->deleteViolation($request->id);

        return redirect()->back();
    }
}
