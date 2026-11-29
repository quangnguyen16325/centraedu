<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\InviteHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class InviteController extends AbstractAdminController
{
    public function __construct(
        private readonly InviteHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List all student activation invitations.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $invitations = $this->handler->paginateInvitations();

        return view('admincp.invite.index', compact('invitations'));
    }

    /**
     * Show send invitation form with uninvited students.
     *
     * @return View|RedirectResponse
     */
    public function create(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $uninvited = $this->handler->getUninvitedStudents();

        return view('admincp.invite.create', compact('uninvited'));
    }

    /**
     * Send activation invitations to selected student emails.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $emails = $request->input('emails', []);

        if (is_string($emails)) {
            $emails = preg_split('/[\s,;]+/', $emails, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        }

        $adminEmail = session()->get('emailadmin');
        $count = $this->handler->sendInvitations(is_array($emails) ? $emails : [], $adminEmail ? (string)$adminEmail : null);

        return redirect()->route('ad.invite.index')
            ->with('flash_message', "Đã gửi lời mời cho {$count} học viên.")
            ->with('flash_level', 'success');
    }

    /**
     * Resend an existing activation invitation.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function resend(int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $result = $this->handler->resendInvitation($id);

        if (!$result) {
            return back()->with('flash_message', 'Lời mời không tồn tại.')->with('flash_level', 'danger');
        }

        return back()
            ->with('flash_message', $result['message'])
            ->with('flash_level', 'success');
    }
}
