<?php

namespace App\Controller\TrungTam;

use App\Handler\TrungTam\CenterCategoryHandler;
use Illuminate\Http\Request;

class CenterCategoryController
{
    protected CenterCategoryHandler $handler;

    public function __construct(CenterCategoryHandler $handler)
    {
        $this->handler = $handler;
    }

    public function index()
    {
        if (!session('emailtrungtam')) return redirect('/admincp');
        $grouped = $this->handler->getAllWithCounts();
        $stats = $this->handler->getStats();
        return view('trungtam.category.index', compact('grouped', 'stats'));
    }

    public function store(Request $request)
    {
        if (!session('emailtrungtam')) return redirect('/admincp');
        $request->validate(['ten' => 'required|string|max:255', 'loai' => 'required|string']);
        $this->handler->store([
            'ten' => $request->ten,
            'loai' => $request->loai,
            'thu_tu' => (int)$request->input('thu_tu', 0),
            'is_active' => 1,
        ]);
        return redirect('/admincp/center/danh-muc-cau-hoi')->with('flash_message', 'Đã thêm danh mục');
    }

    public function update(Request $request, int $id)
    {
        if (!session('emailtrungtam')) return redirect('/admincp');
        $request->validate(['ten' => 'required|string|max:255']);
        $this->handler->update($id, [
            'ten' => $request->ten,
            'loai' => $request->input('loai'),
            'thu_tu' => (int)$request->input('thu_tu', 0),
        ]);
        return redirect('/admincp/center/danh-muc-cau-hoi')->with('flash_message', 'Đã cập nhật danh mục');
    }

    public function toggleActive(int $id)
    {
        if (!session('emailtrungtam')) return redirect('/admincp');
        $this->handler->toggleActive($id);
        return redirect('/admincp/center/danh-muc-cau-hoi')->with('flash_message', 'Đã thay đổi trạng thái');
    }

    public function destroy(int $id)
    {
        if (!session('emailtrungtam')) return redirect('/admincp');
        $result = $this->handler->destroy($id);
        return redirect('/admincp/center/danh-muc-cau-hoi')
            ->with($result['ok'] ? 'flash_message' : 'flash_error', $result['msg']);
    }
}
