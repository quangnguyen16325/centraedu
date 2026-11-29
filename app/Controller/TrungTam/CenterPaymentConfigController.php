<?php

namespace App\Controller\TrungTam;

use App\Constants\CenterPaymentConfigConstants;
use App\Controller\Controller;
use App\Handler\TrungTam\CenterPaymentConfigHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CenterPaymentConfigController extends Controller
{
    public function __construct(
        private readonly CenterPaymentConfigHandler $handler
    ) {}

    /**
     * Display payment configuration and reports page.
     *
     * @param Request $request
     *
     * @return View|JsonResponse|RedirectResponse
     */
    public function show(Request $request): View|JsonResponse|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $data = $this->handler->getPaymentConfigPageData($request->all());

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($data);
        }

        return view('trungtam.payment_config', $data);
    }

    /**
     * Store payment settings into table_settings.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->saveSettings($request->all());

        return redirect('/admincp/center/cau-hinh-thanh-toan')
            ->with('flash_message', CenterPaymentConfigConstants::FLASH_SUCCESS);
    }
}
