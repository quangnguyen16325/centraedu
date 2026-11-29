<?php

namespace App\Controller\Admin\Center;

use App\Controller\Controller;
use App\Handler\Admin\Center\GoogleDriveHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Handle Google Drive OAuth routes.
 */
class GoogleDriveController extends Controller
{
    public function __construct(
        private readonly GoogleDriveHandler $handler
    ) {
        $this->middleware('admin.session:emailadmin,emailtrungtam');
    }

    /**
     * Redirect admin to Google OAuth.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function redirectToGoogle(Request $request): RedirectResponse
    {
        return $this->handler->redirectToGoogle($request);
    }

    /**
     * Handle Google OAuth callback.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function callback(Request $request): RedirectResponse
    {
        return $this->handler->handleCallback($request);
    }

    /**
     * Return Google Drive diagnostic and connection test information.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function test(Request $request): JsonResponse
    {
        return response()->json($this->handler->testConnectionDetailed($request));
    }

    /**
     * Return Google Drive token status.
     *
     * @return JsonResponse
     */
    public function status(): JsonResponse
    {
        return response()->json($this->handler->getTokenStatus());
    }
}
