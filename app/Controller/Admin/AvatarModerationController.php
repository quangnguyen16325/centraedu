<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\AvatarModerationHandler;
use App\Validators\Request\AvatarModerationRequestValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AvatarModerationController extends AbstractAdminController
{
    /**
     * @param AvatarModerationHandler $handler
     * @param AvatarModerationRequestValidator $requestValidator
     */
    public function __construct(
        private readonly AvatarModerationHandler $handler,
        private readonly AvatarModerationRequestValidator $requestValidator
    ) {
        parent::__construct();
    }

    /**
     * @return View
     */
    public function index(): View
    {
        return view('admincp.avatar.moderation', $this->handler->getIndexData());
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function approve(Request $request): RedirectResponse
    {
        $validated = $this->requestValidator->validateAction($request);
        $approved = $this->handler->approve(
            (string) $validated['type'],
            (string) $validated['id']
        );

        if (!$approved) {
            return back()->with('error', 'Không tìm thấy yêu cầu.');
        }

        return back()->with('success', 'Đã duyệt ảnh đại diện.');
    }

    /**
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function reject(Request $request): RedirectResponse
    {
        $validated = $this->requestValidator->validateAction($request, true);
        $rejected = $this->handler->reject(
            (string) $validated['type'],
            (string) $validated['id'],
            (string) ($validated['reason'] ?? 'Ảnh không phù hợp')
        );

        if (!$rejected) {
            return back()->with('error', 'Không tìm thấy yêu cầu.');
        }

        return back()->with('success', 'Đã từ chối ảnh đại diện.');
    }
}
