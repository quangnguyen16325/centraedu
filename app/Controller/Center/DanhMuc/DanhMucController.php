<?php

namespace App\Controller\Center\DanhMuc;

use App\Handler\Center\DanhMuc\DanhMucHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;

class DanhMucController
{
    public function __construct(private readonly DanhMucHandler $handler) {
    }

    /**
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function index(Request $request): Factory|Application|View|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) return redirect('/admincp');

        return view('trungtam.category.index', $this->handler->getIndexData($request));
    }

    /**
     * @param Request $request
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function store(Request $request): Application|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) return redirect('/admincp');

        $request->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'required|string|max:50',
            'parent_id' => 'nullable|integer',
            'icon' => 'nullable|string|max:255',
            'mo_ta' => 'nullable|string',
            'thu_tu' => 'nullable|integer|min:0',
            'is_active' => 'required|in:0,1',
            'icon_image' => 'nullable|image|max:2048',
        ], [
            'ten.required' => 'Vui lòng nhập tên danh mục.',
            'ten.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'loai.required' => 'Vui lòng chọn loại danh mục.',
            'icon_image.image' => 'Tệp icon tải lên phải là hình ảnh (jpg, png, gif, svg, webp...).',
            'icon_image.max' => 'Dung lượng ảnh icon không được vượt quá 2MB (2048 KB).',
        ]);

        $iconPath = null;

        if ($request->hasFile('icon_image')) {
            $iconPath = $request->file('icon_image')->store('center/category-icons', 'public');
        }

        try {
            $this->handler->store([
                'ten' => $request->ten,
                'loai' => $request->loai,
                'parent_id' => $request->parent_id ?: null,
                'icon' => $iconPath ?? ($request->icon ?: null),
                'mo_ta' => $request->mo_ta ?: null,
                'thu_tu' => (int) ($request->thu_tu ?? 0),
                'is_active' => (int) $request->is_active,
                'publication_sites' => $request->input('publication_sites', []),
            ]);
        } catch (Exception $exception) {
            return redirect('/admincp/center/danh-muc')
                ->withInput()
                ->with('flash_error', $exception->getMessage());
        }

        return redirect('/admincp/center/danh-muc')
            ->with('flash_message', 'Đã thêm danh mục «' . $request->ten . '»');
    }

    /**
     * Update category.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function update(Request $request, int $id): Application|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) return redirect('/admincp');

        $request->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'required|string|max:50',
            'parent_id' => 'nullable|integer',
            'icon' => 'nullable|string|max:255',
            'mo_ta' => 'nullable|string',
            'thu_tu' => 'nullable|integer|min:0',
            'is_active' => 'required|in:0,1',
            'icon_image' => 'nullable|image|max:2048',
        ], [
            'ten.required' => 'Vui lòng nhập tên danh mục.',
            'ten.max' => 'Tên danh mục không được vượt quá 255 ký tự.',
            'loai.required' => 'Vui lòng chọn loại danh mục.',
            'icon_image.image' => 'Tệp icon tải lên phải là hình ảnh (jpg, png, gif, svg, webp...).',
            'icon_image.max' => 'Dung lượng ảnh icon không được vượt quá 2MB (2048 KB).',
        ]);

        $iconPath = null;

        if ($request->hasFile('icon_image')) {
            $iconPath = $request->file('icon_image')->store('center/category-icons', 'public');
        }

        try {
            $updateData = [
                'ten' => $request->ten,
                'loai' => $request->loai,
                'parent_id' => $request->parent_id ?: null,
                'mo_ta' => $request->mo_ta ?: null,
                'thu_tu' => (int) ($request->thu_tu ?? 0),
                'is_active' => (int) $request->is_active,
                'publication_sites' => $request->input('publication_sites', []),
            ];

            if ($iconPath) {
                $updateData['icon'] = $iconPath;
            } elseif ($request->filled('icon')) {
                $updateData['icon'] = $request->icon;
            }

            $this->handler->update($id, $updateData);
        } catch (Exception $exception) {
            return redirect('/admincp/center/danh-muc')
                ->withInput()
                ->with('flash_error', $exception->getMessage());
        }

        return redirect('/admincp/center/danh-muc')
            ->with('flash_message', 'Đã cập nhật danh mục «' . $request->ten . '»');
    }

    /**
     * Toggle category status.
     *
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function toggleStatus(int $id): Application|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) return redirect('/admincp');

        try {
            $this->handler->toggleStatus($id);
        } catch (Exception $exception) {
            return redirect('/admincp/center/danh-muc')
                ->with('flash_error', $exception->getMessage());
        }

        return redirect('/admincp/center/danh-muc')
            ->with('flash_message', 'Đã cập nhật trạng thái danh mục');
    }

    /**
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy(int $id): Application|Redirector|RedirectResponse
    {
        if (!session('emailtrungtam')) return redirect('/admincp');

        try {
            $this->handler->destroy($id);
        } catch (Exception $exception) {
            return redirect('/admincp/center/danh-muc')
                ->with('flash_error', $exception->getMessage());
        }

        return redirect('/admincp/center/danh-muc')
            ->with('flash_message', 'Đã xóa danh mục');
    }
}
