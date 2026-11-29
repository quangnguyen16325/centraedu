<?php

namespace App\Controller\Admin\Grade;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Grade\GradePrintHandler;
use App\DTO\Admin\Grade\PrintGradeDTO;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class GradePrintController extends AbstractAdminController
{
    private $handler;

    public function __construct(GradePrintHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Show grade print form (merged from InDiemController)
     *
     * @return \Illuminate\Contracts\View\View
     */
    public function index(): View|RedirectResponse
    {
        // Authorization check
        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getFormData(
            session()->get('namhoc') ? (int)session()->get('namhoc') : null,
            session()->get('hocky') ? (int)session()->get('hocky') : null
        );

        return view('admincp.bangdiemsv.InDiemform', $data);
    }

    /**
     * Process grade printing request
     */
    public function print(Request $request): View
    {
        $dto = new PrintGradeDTO(
            $request->maSV,
            $request->namhoc,
            $request->hocky,
            'true' === $request->ck,
            'true' === $request->cn
        );

        $data = $this->handler->processGradePrint($dto);

        return view('admincp.bangdiemsv.phieudiem', $data);
    }
}
