<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\CmsCategoryHandler;
use App\DTO\Admin\CMS\CmsCategoryDTO;
use Illuminate\Support\Str;

class CmsCategoryController extends AbstractAdminController
{
    private CmsCategoryHandler $handler;

    // Define available roles that can be assigned to a category
    const AVAILABLE_ROLES = [
        'admin' => 'Administrator',
        'qldt' => 'Phòng Đào tạo',
        'ctsv' => 'Phòng Công tác sinh viên',
        'khaothi' => 'Phòng Khảo thí',
        'khtc' => 'Phòng Kế hoạch tài chính',
        'cntt' => 'Khoa CNTT',
        'ktde' => 'Khoa Kinh tế số',
        'ttvtl' => 'Khoa Truyền thông',
        'gv' => 'Giảng viên'
    ];

    public function __construct(CmsCategoryHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function index()
    {
        $categories = $this->handler->getAll();
        $roles = self::AVAILABLE_ROLES;
        return view('admincp.cms_category.index', compact('categories', 'roles'));
    }

    public function create()
    {
        $roles = self::AVAILABLE_ROLES;
        return view('admincp.cms_category.create', compact('roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        // Auto-generate slug if not provided
        $slug = $request->input('slug');
        if (empty($slug)) {
            $request->merge(['slug' => Str::slug($request->input('name'))]);
        }

        $dto = CmsCategoryDTO::fromRequest($request);
        $this->handler->create($dto);

        return redirect()->route('ad.cms_category.index')->with('success', 'Thêm danh mục thông báo thành công.');
    }

    public function edit($id)
    {
        $category = $this->handler->getById($id);
        if (!$category) {
            return redirect()->route('ad.cms_category.index')->with('error', 'Không tìm thấy danh mục.');
        }

        $roles = self::AVAILABLE_ROLES;
        return view('admincp.cms_category.edit', compact('category', 'roles'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $slug = $request->input('slug');
        if (empty($slug)) {
            $request->merge(['slug' => Str::slug($request->input('name'))]);
        }

        $dto = CmsCategoryDTO::fromRequest($request);
        $this->handler->update($id, $dto);

        return redirect()->route('ad.cms_category.index')->with('success', 'Cập nhật danh mục thành công.');
    }

    public function destroy($id)
    {
        $category = $this->handler->getById($id);
        if (!$category) {
            return redirect()->route('ad.cms_category.index')->with('error', 'Không tìm thấy danh mục.');
        }

        // Prevent deleting categories that have posts
        if ($category->posts()->count() > 0) {
            return redirect()->route('ad.cms_category.index')->with('error', 'Không thể ẩn danh mục đang có bài viết.');
        }

        $this->handler->delete($id);
        return redirect()->route('ad.cms_category.index')->with('success', 'Đã ẩn danh mục thành công (có thể khôi phục).');
    }
}
