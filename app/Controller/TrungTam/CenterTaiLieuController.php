<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\TrungTam\CenterTaiLieuHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CenterTaiLieuController extends Controller
{
    public function __construct(
        private readonly CenterTaiLieuHandler $handler
    ) {
    }

    /**
     * Display center documents list.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $docs = $this->handler->getAll();

        return view('trungtam.tailieu.index', compact('docs'));
    }

    /**
     * Upload a new center document.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function upload(Request $request): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $request->validate(['file' => 'required|file|max:51200', 'ten' => 'nullable|string']);
        $this->handler->upload(
            $request->file('file'),
            $request->input('ten'),
            $request->input('loai'),
            session('emailtrungtam')
        );

        return redirect('/admincp/center/tai-lieu')->with('flash_message', 'Đã tải lên tài liệu');
    }

    /**
     * Delete a center document.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function destroy(int|string $id): RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->delete((int)$id);

        return redirect('/admincp/center/tai-lieu')->with('flash_message', 'Đã xóa tài liệu');
    }

    /**
     * Download a center document.
     *
     * @param int|string $id
     *
     * @return BinaryFileResponse
     */
    public function download(int|string $id): BinaryFileResponse
    {
        $download = $this->handler->resolveDownload((int)$id);

        if (!$download) {
            abort(404);
        }

        if (!$download['exists']) {
            abort(404, 'File không tồn tại');
        }

        return response()->download($download['path'], $download['doc']->ten);
    }
}
