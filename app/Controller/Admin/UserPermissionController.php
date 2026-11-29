<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\UserPermissionHandler;
use App\DTO\Admin\Settings\UserPermissionDTO;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

/**
 * Quản lý người dùng phân cấp (thay thế email cứng trong SocialAccountController).
 */
class UserPermissionController extends AbstractAdminController
{
    private $handler;

    public function __construct(UserPermissionHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /** Danh sách */
    public function index()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $list = $this->handler->getAll();
        $roles = UserPermissionHandler::getRoles();

        return view('admincp.nguoidung.index', compact('list', 'roles'));
    }

    /** Form thêm mới */
    public function create()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $roles = UserPermissionHandler::getRoles();
        $dsGv = $this->handler->getGiangVienList();
        $routeOptions = UserPermissionHandler::getRouteOptions();
        $defaultRoutes = UserPermissionHandler::getDefaultRouteForRole();
        $record = null;

        return view('admincp.nguoidung.form', compact('roles', 'dsGv', 'routeOptions', 'defaultRoutes', 'record'));
    }

    /** Lưu mới */
    public function store(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = UserPermissionDTO::fromRequest($request);

        return $this->handler->create($dto);
    }

    /** Form sửa */
    public function edit(int $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $record = $this->handler->findById($id);
        $roles = UserPermissionHandler::getRoles();
        $dsGv = $this->handler->getGiangVienList();
        $routeOptions = UserPermissionHandler::getRouteOptions();
        $defaultRoutes = UserPermissionHandler::getDefaultRouteForRole();

        return view('admincp.nguoidung.form', compact('record', 'roles', 'dsGv', 'routeOptions', 'defaultRoutes'));
    }

    /** Cập nhật */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = UserPermissionDTO::fromRequest($request);

        return $this->handler->update($id, $dto);
    }

    /** Xoá */
    public function destroy(int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return $this->handler->delete($id);
    }

    /** Bật/tắt active */
    public function toggleActive(int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return $this->handler->toggleActive($id);
    }

    /**
     * Nhập vai (impersonate): set session y hệt đăng nhập OAuth thật.
     * Chỉ admin mới được phép dùng.
     */
    public function nhapVai(int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $record = $this->handler->findById($id);

        if (!$record || !$record->is_active) {
            session()->flash('flash_message', 'Tài khoản không tồn tại hoặc đã bị vô hiệu hoá.');
            session()->flash('flash_level', 'danger');

            return redirect()->route('ad.nguoidung.index');
        }

        // Lưu lại admin đang nhập vai để có thể "thoát" sau này
        session()->put('_impersonating_as', $record->email);
        session()->put('_impersonating_role', $record->login_role);
        session()->put('_impersonating_admin', session()->get('emailadmin'));

        // Set email chung
        session()->put('email', $record->email);

        // Áp dụng session flags từ DB (giống SocialAccountController)
        $flags = $record->session_flags ?? [];

        foreach ($flags as $key => $value) {
            if ('email' === $value) {
                session()->put($key, $record->email);
            } elseif ('admin' === $value) {
                session()->put($key, 'admin');
            } else {
                session()->forget($key);
            }
        }

        // Giữ lại emailadmin để admin vẫn vào được admincp
        // (không forget emailadmin - chỉ superimpose session người dùng kia)

        // Redirect theo route của người dùng đó
        try {
            return redirect()->route($record->redirect_route);
        } catch (\Exception $e) {
            return redirect()->to('/');
        }
    }
}
