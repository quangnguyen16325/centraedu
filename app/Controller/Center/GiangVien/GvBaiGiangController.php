<?php

namespace App\Controller\Center\GiangVien;

use App\Controller\Controller;
use App\Handler\Center\GiangVien\GvBaiGiangHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GvBaiGiangController extends Controller
{
    public function __construct(
        private readonly GvBaiGiangHandler $handler
    ) {
    }

    /**
     * Show the teacher material management screen.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function index(Request $request): View|RedirectResponse
    {
        $viewData = $this->handler->getIndexViewData($request);

        if (!$viewData) {
            return redirect()->route('center.gv.dashboard');
        }

        return view('trungtam.giangvien.bai_giang', $viewData);
    }

    /**
     * Store a new teacher material.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $result = $this->handler->store($request);

        if (!$result['authorized']) {
            return redirect()->route('center.gv.lectures.index')
                ->with('flash_message', $result['message']);
        }

        return redirect()->route('center.gv.lectures.index')
            ->with('flash_message', $result['message']);
    }

    /**
     * Update an existing teacher material.
     *
     * @param Request $request
     * @param string $source
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, string $source, int $id): RedirectResponse
    {
        $result = $this->handler->update($source, $id, $request);

        if (!$result['authorized']) {
            return redirect()->route('center.gv.lectures.index')
                ->with('flash_message', $result['message']);
        }

        return redirect()->route('center.gv.lectures.index')
            ->with('flash_message', $result['message']);
    }

    /**
     * Open or preview a material.
     *
     * @param string $source
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function open(string $source, int $id): RedirectResponse
    {
        $response = $this->handler->open($source, $id);

        if ($response instanceof RedirectResponse) {
            return $response;
        }

        return redirect()->route('center.gv.lectures.index')
            ->with('flash_message', 'Không thể mở học liệu này.');
    }

    /**
     * Download a material when supported.
     *
     * @param string $source
     * @param int $id
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function download(string $source, int $id): StreamedResponse|RedirectResponse
    {
        return $this->handler->download($source, $id);
    }
}
