<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterProfileRequestHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CenterProfileRequestController extends Controller
{
    public function __construct(
        private readonly CenterProfileRequestHandler $handler
    ) {
    }

    /**
     * Display list of student profile update requests for Admin moderation.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');
        $data = $this->handler->getRequestsList($status);

        return view('trungtam.profile_request.index', $data);
    }

    /**
     * Approve student profile update request.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function approve(int $id, Request $request): RedirectResponse
    {
        $adminEmail = session('emailtrungtam') ?: session('admin_email') ?: session('email') ?: (Auth::check() ? Auth::user()?->email : 'Admin');
        $success = $this->handler->approveRequest($id, $adminEmail);

        if ($success) {
            return redirect(route('ad.center.profile_request.index'));
        }

        return redirect(route('ad.center.profile_request.index'))->with('error', 'Không tìm thấy yêu cầu hoặc yêu cầu đã được xử lý trước đó.');
    }

    /**
     * Reject student profile update request.
     *
     * @param int $id
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function reject(int $id, Request $request): RedirectResponse
    {
        $adminEmail = session('emailtrungtam') ?: session('admin_email') ?: session('email') ?: (Auth::check() ? Auth::user()?->email : 'Admin');
        $note = trim((string) $request->input('admin_note'));
        $note = mb_substr($note, 0, 255);
        $success = $this->handler->rejectRequest($id, $adminEmail, $note);

        if ($success) {
            return redirect(route('ad.center.profile_request.index', ['status' => 'rejected']));
        }

        return redirect(route('ad.center.profile_request.index'))->with('error', 'Không tìm thấy yêu cầu hoặc yêu cầu đã được xử lý.');
    }
}
