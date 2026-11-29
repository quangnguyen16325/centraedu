<?php

namespace App\Handler\Admin;

use App\Constants\CenterUserRoleConstants;
use App\DTO\Admin\Settings\UserPermissionDTO;
use App\Handler\BaseHandler;
use App\Model\UserPermission;
use App\Repository\Center\CenterPhongDTRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

/**
 * Handler cho chức năng Quản lý người dùng phân cấp.
 */
class UserPermissionHandler extends BaseHandler
{
    public function __construct(private readonly CenterPhongDTRepository $centerStaffRepository)
    {
    }

    /** Các vai trò và tên hiển thị */
    public static function getRoles(): array
    {
        return [
            'pdt_caocap' => 'Phòng Đào tạo - Cao cấp (Full Admin)',
            'pdt_chuyenvien' => 'Phòng Đào tạo - Chuyên viên',
            'khaothi' => 'Phòng Khảo thí',
            'thanhtra' => 'Thanh tra - Pháp chế',
            'csvc' => 'Cơ sở vật chất',
            'ctsv_admin' => 'Công tác sinh viên (Admin)',
            'ctsv' => 'Công tác sinh viên',
            'taichinhketoan' => 'Phòng Tài chính - Kế toán',
            'hanhchinh' => 'Phòng Hành chính - TCHC',
        ];
    }

    /**
     * Danh sách route options để hiển thị dropdown, kèm label thân thiện.
     * Dùng trong form thay vì text field thô.
     */
    public static function getRouteOptions(): array
    {
        return [
            'khaothi.getDSLopHP' => 'Nhập điểm lớp HP (Khảo thí)',
            'ad.thanhtra.get.list' => 'Danh sách thanh tra',
            'ad.dsphonghoc' => 'Thống kê phòng học (CSVC)',
            'gvcn.getGVCN' => 'Quản lý lớp sinh hoạt (CTSV)',
            'ad.getHPSV' => 'Nộp học phí (Tài vụ)',
            'ad.getDSLopHPDiemdanh' => 'Lịch học hôm nay (Phòng Đào tạo)',
            'ad.getgiangvien' => 'Danh sách giảng viên (Hành chính)',
            'ad.center.program.index' => 'Quản lý chương trình (Trung tâm)',
            'ad.center.student.index' => 'Quản lý học viên (Trung tâm)',
        ];
    }

    /**
     * Trả về redirect_route mặc định cho một vai trò.
     * Dùng cho JS auto-fill khi chọn vai trò ở form.
     */
    public static function getDefaultRouteForRole(): array
    {
        return [
            'khaothi' => 'khaothi.getDSLopHP',
            'thanhtra' => 'ad.thanhtra.get.list',
            'csvc' => 'ad.dsphonghoc',
            'ctsv_admin' => 'gvcn.getGVCN',
            'ctsv' => 'gvcn.getGVCN',
            'taichinhketoan' => 'ad.getHPSV',
            'pdt_chuyenvien' => 'ad.getDSLopHPDiemdanh',
            'pdt_caocap' => 'ad.getDSLopHPDiemdanh',
            'hanhchinh' => 'ad.getgiangvien',
            CenterUserRoleConstants::ROLE_ADMIN => 'ad.center.program.index',
            CenterUserRoleConstants::ROLE_CTV => 'ad.center.dashboard',
            CenterUserRoleConstants::ROLE_COVAN => 'ad.center.student.index',
        ];
    }

    /**
     * Lấy danh sách toàn bộ user permissions, join tên giảng viên.
     */
    public function getAll()
    {
        return DB::table('table_user_permissions as p')
            ->leftJoin('table_giangvien as g', 'p.id_gv', '=', 'g.id')
            ->select([
                'p.id',
                'p.email',
                'p.login_role',
                'p.redirect_route',
                'p.is_active',
                DB::raw("CONCAT(COALESCE(g.hodem,''), ' ', COALESCE(g.ten,'')) as ten_gv"),
            ])
            ->orderBy('p.login_role')
            ->orderBy('p.email')
            ->get();
    }

    /**
     * Lấy danh sách giảng viên để dropdown.
     */
    public function getGiangVienList()
    {
        return DB::table('table_giangvien')
            ->select(['id', 'hodem', 'ten', 'username'])
            ->orderBy('ten')
            ->get();
    }

    /**
     * Tìm một record theo id
     */
    public function findById(int $id)
    {
        return UserPermission::findOrFail($id);
    }

    /**
     * Tạo mới permission
     */
    public function create(UserPermissionDTO $dto): RedirectResponse
    {
        if ($this->isCenterManaged($dto->email, $dto->login_role)) {
            return $this->centerManagedError();
        }

        try {
            $perm = new UserPermission();
            $this->fillPermission($perm, $dto);
            $perm->save();

            return redirect()->route('ad.nguoidung.index')
                ->with('flash_level', 'success')
                ->with('flash_message', 'Đã thêm người dùng phân quyền thành công.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('flash_level', 'error')
                ->with('flash_message', 'Lỗi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Cập nhật permission
     */
    public function update(int $id, UserPermissionDTO $dto): RedirectResponse
    {
        try {
            $perm = UserPermission::findOrFail($id);
            if ($this->isCenterManaged($perm->email, $perm->login_role)
                || $this->isCenterManaged($dto->email, $dto->login_role)) {
                return $this->centerManagedError();
            }

            $this->fillPermission($perm, $dto);
            $perm->save();

            return redirect()->route('ad.nguoidung.index')
                ->with('flash_level', 'success')
                ->with('flash_message', 'Đã cập nhật quyền thành công.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('flash_level', 'error')
                ->with('flash_message', 'Lỗi: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Xoá permission
     */
    public function delete(int $id): RedirectResponse
    {
        try {
            $permission = UserPermission::findOrFail($id);
            if ($this->isCenterManaged($permission->email, $permission->login_role)) {
                return $this->centerManagedError();
            }

            $permission->delete();

            return redirect()->route('ad.nguoidung.index')
                ->with('flash_level', 'success')
                ->with('flash_message', 'Đã xoá quyền thành công.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('flash_level', 'error')
                ->with('flash_message', 'Lỗi: ' . $e->getMessage());
        }
    }

    /**
     * Toggle is_active
     */
    public function toggleActive(int $id): RedirectResponse
    {
        try {
            $perm = UserPermission::findOrFail($id);
            if ($this->isCenterManaged($perm->email, $perm->login_role)) {
                return $this->centerManagedError();
            }

            $perm->is_active = $perm->is_active ? 0 : 1;
            $perm->save();

            $status = $perm->is_active ? 'Đã kích hoạt' : 'Đã vô hiệu hoá';

            return redirect()->route('ad.nguoidung.index')
                ->with('flash_level', 'success')
                ->with('flash_message', $status . ' tài khoản ' . $perm->email . '.');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('flash_level', 'error')
                ->with('flash_message', 'Lỗi: ' . $e->getMessage());
        }
    }

    // ─── Private helpers ────────────────────────────────────────────────────

    private function isCenterManaged(string $email, string $role): bool
    {
        return array_key_exists($role, CenterUserRoleConstants::getRoles())
            || null !== $this->centerStaffRepository->findStaffByEmail(trim($email));
    }

    private function centerManagedError(): RedirectResponse
    {
        return redirect()->back()
            ->with('flash_level', 'error')
            ->with('flash_message', 'Tài khoản nhân sự Trung tâm chỉ được quản lý tại trang Phòng đào tạo.');
    }

    private function fillPermission(UserPermission $perm, UserPermissionDTO $dto): void
    {
        $perm->email = trim($dto->email);
        $perm->id_gv = $dto->id_gv;
        $perm->login_role = $dto->login_role;
        $perm->redirect_route = trim($dto->redirect_route);
        $perm->is_active = $dto->is_active ? 1 : 0;

        // Xây dựng session_flags từ checkboxes được submit
        $sessionKeys = [
            'emailgv',
            'emailtv',
            'emailvku',
            'emailkhaothi',
            'emailthanhtra',
            'emailctsv',
            'emailkhoa',
            'emailbgh',
            'emailcsvc',
            'emailtchc',
            'emailphutrach',
            'emailtrungtam',
        ];
        $flags = [];

        foreach ($sessionKeys as $key) {
            $flags[$key] = $dto->flags[$key] ?? null;
        }
        $perm->session_flags = $flags;
    }
}
