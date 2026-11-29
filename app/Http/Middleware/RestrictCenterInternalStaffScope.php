<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RestrictCenterInternalStaffScope
{
    /**
     * Prevent Center-managed accounts from inheriting legacy system-admin
     * access outside the Center module.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (session('is_trial_report_viewer')) {
            $path = trim($request->path(), '/');

            if ($request->isMethod('GET') && in_array($path, ['admincp', 'admincp/center'], true)) {
                return redirect()->route('ad.center.kqthithu.index');
            }

            $allowedPaths = [
                'admincp/dang-xuat',
                'admincp/center/kq-thi-thu',
                'admincp/center/nguon-hoc-vien',
                'admincp/center/nguon-hoc-vien/export',
                'admincp/center/nguon-hoc-vien/report/export',
            ];
            $isAllowedPath = in_array($path, $allowedPaths, true)
                || (bool)preg_match('#^admincp/center/kq-thi-thu/[0-9]+/(chi-tiet|xuat-pdf)$#', $path);
            $isAllowedTab = 'admincp/center/nguon-hoc-vien' !== $path
                || in_array($request->query('tab', 'leads'), ['leads', 'report', 'links'], true);

            if (!in_array($request->method(), ['GET', 'HEAD'], true) || !$isAllowedPath || !$isAllowedTab) {
                abort(403, 'Tài khoản chỉ được xem kết quả thi thử và báo cáo nguồn học viên.');
            }

            return $next($request);
        }

        if (!session('is_center_internal_staff')) {
            return $next($request);
        }

        $path = trim($request->path(), '/');
        $isCenterPath = $path === 'admincp/center'
            || str_starts_with($path, 'admincp/center/');
        $isLogoutPath = $path === 'admincp/dang-xuat';

        if ($isCenterPath || $isLogoutPath) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Tài khoản nhân sự Trung tâm không có quyền truy cập phân hệ Admin hệ thống.',
            ], 403);
        }

        abort(403, 'Tài khoản nhân sự Trung tâm chỉ được truy cập phân hệ Trung tâm đào tạo.');
    }
}
