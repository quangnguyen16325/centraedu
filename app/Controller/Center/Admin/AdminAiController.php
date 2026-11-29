<?php

namespace App\Controller\Center\Admin;

use App\Controller\Controller;
use App\Handler\Center\Admin\AdminAiManagementHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AdminAiController extends Controller
{
    public function __construct(
        private readonly AdminAiManagementHandler $handler
    ) {
    }

    /**
     * Display Admin AI Knowledge Base & Provider configuration page.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->handler->getDashboardData();

        return view('trungtam.ai.index', $data);
    }

    /**
     * Re-index one PDF material or all PDF materials for RAG.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse
     */
    public function reindex(Request $request): JsonResponse|RedirectResponse
    {
        if (!$this->guard()) {
            return $request->expectsJson()
                ? response()->json(['ok' => false, 'message' => 'Unauthorized'], 401)
                : redirect('/admincp');
        }

        $tailieuId = $request->integer('tailieu_id') ?: null;
        $result = $this->handler->reindexDocuments($tailieuId);

        if ($request->expectsJson()) {
            return response()->json($result, $result['ok'] ? 200 : 404);
        }

        return redirect()->route('ad.center.ai.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Save AI provider configuration settings.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function saveSettings(Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $validated = $request->validate([
            'provider' => ['required', 'string', 'max:32'],
            'model' => ['nullable', 'string', 'max:120'],
            'base_url' => ['nullable', 'string', 'max:255'],
            'api_key' => ['nullable', 'string', 'max:255'],
            'clear_api_key' => ['nullable', 'boolean'],
        ]);

        $this->handler->saveSettings($validated);

        return redirect()->route('ad.center.ai.index')
            ->with('success', 'Đã lưu cấu hình kết nối AI thành công.');
    }

    /**
     * Test live connectivity to the configured LLM provider.
     *
     * @return JsonResponse
     */
    public function testConnection(): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['ok' => false, 'message' => 'Unauthorized'], 401);
        }

        $result = $this->handler->testConnection();

        return response()->json($result);
    }

    /**
     * Verify center admin session.
     *
     * @return bool
     */
    private function guard(): bool
    {
        return (bool)session('emailtrungtam');
    }
}
