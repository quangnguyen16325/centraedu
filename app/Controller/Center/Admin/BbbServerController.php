<?php

namespace App\Controller\Center\Admin;

use App\Constants\BbbOpsConstants;
use App\Controller\Controller;
use App\Handler\Center\BbbOpsHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class BbbServerController extends Controller
{
    public function __construct(
        private readonly BbbOpsHandler $handler
    ) {
    }

    /**
     * Show the BBB server status page.
     *
     * @return View
     */
    public function index(): View
    {
        return view('trungtam.bbb_servers', $this->handler->getDashboardData());
    }

    /**
     * Run all BBB checks on-demand and return to the dashboard.
     *
     * @param Request $request
     *
     * @return RedirectResponse|JsonResponse
     */
    public function refresh(Request $request)
    {
        try {
            $this->handler->runChecks();
        } catch (Throwable $exception) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Lỗi kiểm tra hệ thống: ' . $exception->getMessage(),
                ], 500);
            }

            return redirect()->route('ad.center.bbb_servers.index')->with('error', 'Lỗi kiểm tra: ' . $exception->getMessage());
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Đã kiểm tra và lưu kết quả thành công.',
                'data' => $this->handler->getDashboardData(),
            ]);
        }

        return redirect()->route('ad.center.bbb_servers.index')->with('success', 'Đã kiểm tra trực tiếp và cập nhật dữ liệu mới nhất.');
    }

    /**
     * Change the Scalelite state of a BBB server.
     *
     * @param Request $request
     * @param string $serverId
     *
     * @return RedirectResponse
     */
    public function updateState(Request $request, string $serverId): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'string', Rule::in(BbbOpsConstants::ACTIONS)],
        ]);

        try {
            $message = $this->handler->updateServerState(
                $serverId,
                $data['action'],
                (string)(session('email') ?: session('emailtrungtam', ''))
            );
        } catch (Throwable $exception) {
            return redirect()->route('ad.center.bbb_servers.index')->with('error', $exception->getMessage());
        }

        return redirect()->route('ad.center.bbb_servers.index')->with('success', $message);
    }
}
