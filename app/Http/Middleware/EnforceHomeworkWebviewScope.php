<?php

namespace App\Http\Middleware;

use App\Constants\HocVienAssessmentConstants;
use App\Repository\Center\CenterStudentRepository;
use Closure;
use Illuminate\Http\Request;

class EnforceHomeworkWebviewScope
{
    public function __construct(
        private readonly CenterStudentRepository $students
    ) {
    }

    /**
     * Constrain mobile homework WebView sessions to their assigned homework and active Sanctum token.
     *
     * @param Request $request
     * @param Closure $next
     *
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        if (!$request->hasSession()) {
            return $next($request);
        }

        $scope = $request->session()->get(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_KEY);

        if (!is_array($scope)) {
            return $next($request);
        }

        $path = trim($request->path(), '/');

        if ($this->isBootstrapOrLogoutPath($path)) {
            return $next($request);
        }

        $studentId = (int)($scope['student_id'] ?? 0);
        $tokenId = (int)($scope['token_id'] ?? 0);
        $homeworkId = (int)($scope['homework_id'] ?? 0);
        $classId = (int)($scope['class_id'] ?? 0);
        $studentCode = (string)($scope['student_code'] ?? '');
        $origin = rtrim((string)($scope['origin'] ?? ''), '/');
        $expiresAt = (int)($scope['expires_at'] ?? 0);

        if (
            $studentId <= 0
            || $tokenId <= 0
            || $homeworkId <= 0
            || $classId <= 0
            || '' === $studentCode
            || $expiresAt <= now()->timestamp
            || !hash_equals($origin, rtrim($request->getSchemeAndHttpHost(), '/'))
        ) {
            return $this->invalidateAndDeny($request, 'WEBVIEW_SESSION_EXPIRED', 'Phiên làm bài trên ứng dụng đã hết hạn. Vui lòng mở lại từ ứng dụng.');
        }

        $student = $this->students->findHomeworkWebviewStudent($studentId, $tokenId);

        if (!$student || (string)$student->masv !== $studentCode) {
            return $this->invalidateAndDeny($request, 'WEBVIEW_SESSION_REVOKED', 'Phiên đăng nhập trên ứng dụng không còn hiệu lực.');
        }

        if (!$this->isPathWithinHomeworkScope($path, $homeworkId)) {
            return $this->denyOutOfScope($request);
        }

        $requestedClassId = $request->input('class_id');

        if (null !== $requestedClassId && '' !== trim((string)$requestedClassId) && (int)$requestedClassId !== $classId) {
            return $this->denyOutOfScope($request);
        }

        return $next($request);
    }

    /**
     * Allow WebView re-bootstrap or logout endpoints so the mobile client can switch tasks cleanly.
     *
     * @param string $path
     *
     * @return bool
     */
    private function isBootstrapOrLogoutPath(string $path): bool
    {
        return in_array($path, [
            'mobile/homework/webview/bootstrap',
            'mobile/homework/webview',
            'mobile/content/preview/bootstrap',
            'mobile/content/preview',
            'mobile/content/preview/view',
            'hoc-vien/dang-xuat',
            'sv/center/dang-xuat',
            'center/dang-xuat',
            'dang-xuat',
        ], true);
    }

    /**
     * Check whether the requested path stays inside the single issued homework scope.
     *
     * @param string $path
     * @param int $homeworkId
     *
     * @return bool
     */
    private function isPathWithinHomeworkScope(string $path, int $homeworkId): bool
    {
        $pattern = '#^(?:hoc-vien|sv/center)/bai-tap/' . $homeworkId . '(?:/nop|/tai-file-da-nop|/tai-lieu/[0-9]+/(?:pdf|xem))?$#';

        return 1 === preg_match($pattern, $path);
    }

    /**
     * Invalidate an expired or revoked WebView session and reject the request.
     *
     * @param Request $request
     * @param string $code
     * @param string $message
     *
     * @return mixed
     */
    private function invalidateAndDeny(Request $request, string $code, string $message)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'code' => $code,
                'message' => $message,
            ], 403, ['Cache-Control' => 'private, no-store']);
        }

        abort(403, $message);
    }

    /**
     * Block lateral portal access from a scoped homework WebView session.
     *
     * @param Request $request
     *
     * @return mixed
     */
    private function denyOutOfScope(Request $request)
    {
        $message = 'Phiên WebView chỉ được phép truy cập bài tập được chỉ định.';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => false,
                'code' => 'WEBVIEW_OUT_OF_SCOPE',
                'message' => $message,
            ], 403, ['Cache-Control' => 'private, no-store']);
        }

        abort(403, $message);
    }
}
