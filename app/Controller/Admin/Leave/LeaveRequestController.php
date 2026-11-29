<?php

namespace App\Controller\Admin\Leave;

use App\DTO\Admin\Leave\CreateLeaveRequestDTO;
use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Leave\LeaveRequestHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class LeaveRequestController extends AbstractAdminController
{
    private $handler;

    public function __construct(LeaveRequestHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Create a new leave request
     *
     * @param Request $request
     * @param int $id Class ID
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request, $id)
    {
        // Check authorization
        if (null == session()->get('emailthanhtra')) {
            return redirect()->to('/admincp/');
        }

        // Create DTO
        $dto = new CreateLeaveRequestDTO(
            $id,
            $request->ngaynghi,
            $request->lydo,
            null != $request->email,
            $request->tenhocphan,
            $request->today
        );

        // Process through handler
        $result = $this->handler->createLeaveRequest($dto);

        // Set flash message
        if (isset($result['message'])) {
            Session::flash('flash_message', $result['message']);
        }

        // Redirect
        if (isset($result['redirect'])) {
            return redirect()->to($result['redirect']);
        }

        return redirect()->back();
    }
}
