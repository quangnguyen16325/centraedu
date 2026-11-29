<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\PhongHandler;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class PhongController extends AbstractAdminController
{
    private PhongHandler $handler;

    public function __construct(PhongHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * List all rooms
     */
    public function index(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getAll();

        return view('admincp.phong.index', $data);
    }

    /**
     * Show create form
     */
    public function create(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $loaiPhongs = $this->handler->getLoaiPhongList();
        $phong = null;

        return view('admincp.phong.form', compact('loaiPhongs', 'phong'));
    }

    /**
     * Store a new room
     */
    public function store(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $data = $request->only([
            'tenphong', 'tenkhu', 'loai', 'socho',
            'maychieu', 'dieuhoa', 'loa', 'ghichu', 'phongonline', 'trangthai',
        ]);

        // Handle checkboxes
        $data['maychieu'] = $request->has('maychieu') ? 1 : 0;
        $data['dieuhoa'] = $request->has('dieuhoa') ? 1 : 0;
        $data['loa'] = $request->has('loa') ? 1 : 0;
        $data['trangthai'] = $request->has('trangthai') ? 1 : 0;

        $this->handler->store($data);

        return redirect()->route('ad.phong.index')->with('success', 'Thêm phòng thành công!');
    }

    /**
     * Show edit form
     */
    public function edit(int $id): View|RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $phong = $this->handler->getById($id);

        if (!$phong) {
            return redirect()->route('ad.phong.index')->with('error', 'Phòng không tồn tại!');
        }

        $loaiPhongs = $this->handler->getLoaiPhongList();

        return view('admincp.phong.form', compact('phong', 'loaiPhongs'));
    }

    /**
     * Update a room
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $data = $request->only([
            'tenphong', 'tenkhu', 'loai', 'socho',
            'maychieu', 'dieuhoa', 'loa', 'ghichu', 'phongonline', 'trangthai',
        ]);

        $data['maychieu'] = $request->has('maychieu') ? 1 : 0;
        $data['dieuhoa'] = $request->has('dieuhoa') ? 1 : 0;
        $data['loa'] = $request->has('loa') ? 1 : 0;
        $data['trangthai'] = $request->has('trangthai') ? 1 : 0;

        $this->handler->update($id, $data);

        return redirect()->route('ad.phong.index')->with('success', 'Cập nhật phòng thành công!');
    }

    /**
     * Delete a room
     */
    public function destroy(int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return redirect()->to('/admincp');
        }

        $this->handler->destroy($id);

        return redirect()->route('ad.phong.index')->with('success', 'Xóa phòng thành công!');
    }

    /**
     * Get room types as JSON (for modal)
     */
    public function loaiPhongList(): JsonResponse
    {
        $loaiPhongs = $this->handler->getLoaiPhongList();

        return response()->json($loaiPhongs);
    }

    /**
     * Store a new room type
     */
    public function storeLoaiPhong(Request $request): JsonResponse
    {
        if (null == session()->get('emailadmin') && null == session()->get('emailcsvc')) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $data = $request->only(['mota', 'is_phong_lab']);
        $data['is_phong_lab'] = $request->has('is_phong_lab') ? 1 : 0;

        $loaiPhong = $this->handler->storeLoaiPhong($data);

        return response()->json(['success' => true, 'data' => $loaiPhong]);
    }
}
