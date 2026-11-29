<?php

namespace App\Http\Middleware;

use App\Constants\CenterUserRoleConstants;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterPhongDTRepository;
use Closure;
use Illuminate\Http\Request;

class CenterUserAuthorizationMiddleware
{
    public function __construct(
        private readonly CenterPhongDTRepository $staffRepository,
        private readonly CenterMentorAssignmentRepository $mentorRepository
    ) {
    }

    /**
     * Handle incoming request for Center module route authorization.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (session('is_trial_report_viewer')) {
            return $next($request);
        }

        // `emailtrungtam` is historically the literal value "admin". The
        // authenticated identity is kept in `email`.
        $email = session('email');

        if (empty($email)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }

            return redirect()->to('/admincp');
        }

        $staff = $this->staffRepository->findStaffWithActivePermission($email);

        // Keep the legacy system-admin flow unchanged. The role rules below
        // only apply to accounts managed by the Center staff module.
        if (!$staff) {
            if (session('is_center_internal_staff')) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Tài khoản nhân sự không còn hoạt động.'], 403);
                }

                abort(403, 'Tài khoản nhân sự không còn hoạt động.');
            }

            // A legacy system admin is identified by its existing admin
            // session. Do not treat an arbitrary authenticated email as admin.
            if (session('emailadmin')) {
                return $next($request);
            }

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Forbidden'], 403);
            }

            abort(403, 'Tài khoản không có quyền truy cập phân hệ trung tâm.');
        }

        session()->put('is_center_internal_staff', true);

        $roles = array_keys(CenterUserRoleConstants::getRoles());
        if (
            !$staff->permission_id
            || !(bool)$staff->trang_thai
            || !in_array($staff->login_role, $roles, true)
            || $staff->profile_role !== $staff->login_role
        ) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản không có quyền truy cập phân hệ trung tâm.'], 403);
            }

            abort(403, 'Tài khoản không có quyền truy cập phân hệ trung tâm.');
        }

        $role = $staff->login_role;

        session()->put('center_user_role', $role);
        session()->put('center_user_name', $staff->ho_ten ?: $email);
        session()->put('center_user_role_label', CenterUserRoleConstants::getLabel($role));
        session()->put('center_user_access_summary', CenterUserRoleConstants::getAccessSummary($role));

        if ($role === CenterUserRoleConstants::ROLE_COVAN) {
            session()->put('center_mentor_student_count', $this->mentorRepository->countAssignedStudents($email));
        } else {
            session()->forget('center_mentor_student_count');
        }

        $path = $request->path();

        if ($role === CenterUserRoleConstants::ROLE_COVAN) {
            $isRestrictedStudentMutation = in_array($path, CenterUserRoleConstants::MENTOR_DENIED_PATHS, true)
                || (bool)preg_match('#^admincp/center/hoc-vien/[^/]+/xoa$#', $path);

            if ($isRestrictedStudentMutation) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Cố vấn học tập không có quyền tạo, import hoặc xóa học viên.'], 403);
                }

                abort(403, 'Cố vấn học tập không có quyền tạo, import hoặc xóa học viên.');
            }

            $isStudentRoute = false;
            foreach (CenterUserRoleConstants::MENTOR_ALLOWED_PATH_PREFIXES as $prefix) {
                if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                    $isStudentRoute = true;
                    break;
                }
            }

            if (!$isStudentRoute) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Forbidden: Cố vấn học tập chỉ có quyền thao tác trên phân hệ học viên.'], 403);
                }

                abort(403, 'Cố vấn học tập chỉ được truy cập các tính năng quản lý học viên.');
            }

            $masv = (string)($request->route('masv') ?: $request->input('masv', ''));
            if ($masv !== '' && !$this->mentorRepository->isStudentAssignedToMentor($masv, $email)) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'Học viên không thuộc phạm vi phân công của cố vấn.'], 403);
                }

                abort(403, 'Cố vấn học tập không có quyền truy cập học viên chưa được phân công.');
            }
        }

        if ($role === CenterUserRoleConstants::ROLE_CTV) {
            if (!$this->isCtvAllowedPath($path)) {
                if ($request->expectsJson()) {
                    return response()->json(['message' => 'CTV Vận hành không có quyền truy cập chức năng này.'], 403);
                }

                abort(403, 'CTV Vận hành chỉ được quản lý nghiệp vụ học viên, lớp, buổi học trực tuyến và xem báo cáo.');
            }
        }

        return $next($request);
    }

    /**
     * CTV uses an allowlist so newly added Center modules are denied by default.
     * Supporting endpoints required by student/class/session forms are included
     * explicitly instead of granting access to their whole administration module.
     */
    private function isCtvAllowedPath(string $path): bool
    {
        $path = trim($path, '/');

        if ($path === 'admincp/center') {
            return true;
        }

        if (in_array($path, CenterUserRoleConstants::CTV_DENIED_PATHS, true)) {
            return false;
        }

        foreach (CenterUserRoleConstants::CTV_ALLOWED_PATH_PREFIXES as $prefix) {
            if ($path === $prefix || str_starts_with($path, $prefix . '/')) {
                return true;
            }
        }

        return false;
    }
}
