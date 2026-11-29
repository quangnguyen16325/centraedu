<?php

namespace App\Handler\Api;

use App\Constants\HocVienAssessmentConstants;
use App\Entity\AppUser;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Api\HomeworkWebviewService;
use App\Services\Api\StudentHomeworkScopeService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class HomeworkWebviewHandler
{
    public function __construct(
        private readonly HomeworkWebviewService $tickets,
        private readonly StudentHomeworkScopeService $scope,
        private readonly CenterStudentRepository $students,
        private readonly HocVienAssessmentValidator $validator
    ) {
    }

    /**
     * Issue a WebView session only for an authorized student and class.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function issue(Request $request, int $id): array
    {
        $this->requireSecureTransport($request);
        $data = $this->validator->validateHomeworkWebview($request);
        $user = $request->user();
        abort_unless($user instanceof AppUser && $request->bearerToken(), 403);
        $token = $user->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 403);
        $student = $this->students->findHomeworkWebviewStudent((int)$user->id, (int)$token->id);
        abort_unless($student, 403, 'Tài khoản chưa đủ điều kiện truy cập.');
        $classId = (int)$data['class_id'];
        abort_unless($this->scope->find($student->masv, $id, $classId), 404, 'Không có quyền truy cập bài tập của lớp này.');
        $origin = $request->getSchemeAndHttpHost();
        $ticket = $this->tickets->issue([
            'student_id' => (int)$student->id,
            'token_id' => (int)$token->id,
            'student_code' => $student->masv,
            'homework_id' => $id,
            'class_id' => $classId,
            'origin' => $origin,
        ]);

        return [
            'homework_id' => $id,
            'class_id' => $classId,
            'mode' => 'webview',
            'launch' => [
                'url' => $origin . route(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_ROUTE, [], false),
                'method' => 'POST',
                'content_type' => 'application/x-www-form-urlencoded',
                'body' => ['ticket' => $ticket['ticket']],
                'expires_at' => $ticket['expires_at'],
                'single_use' => true,
                'bootstrap' => [
                    'url' => $origin . route(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_BOOTSTRAP_ROUTE, [], false),
                    'method' => 'GET',
                    'ticket_function' => 'HomeworkWebviewLaunch',
                ],
            ],
        ];
    }

    /**
     * Render an isolated HTTPS bootstrap without accepting credentials in the URL.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function bootstrap(Request $request): Response
    {
        $this->requireSecureTransport($request);
        $nonce = Str::random(32);

        return response()->view('trungtam.hocvien.homework_webview_bootstrap', [
            'nonce' => $nonce,
            'consumeUrl' => route(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_ROUTE, [], false),
        ], 200, [
            'Cache-Control' => 'private, no-store',
            'Referrer-Policy' => 'same-origin',
            'X-Frame-Options' => 'DENY',
            'X-Content-Type-Options' => 'nosniff',
            'Content-Security-Policy' => "default-src 'none'; script-src 'nonce-{$nonce}'; form-action 'self'; frame-ancestors 'none'; base-uri 'none'",
        ]);
    }

    /**
     * Revalidate access and exchange a ticket for a clean student web session.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function consume(Request $request): RedirectResponse
    {
        $this->requireSecureTransport($request);

        if (!$this->isSameOriginConsumeRequest($request)) {
            $this->reject('WEBVIEW_REQUEST_BLOCKED', 'Hãy mở bài tập từ trang chuẩn bị của ứng dụng.', 403);
        }

        $data = $this->validator->validateHomeworkWebviewTicket($request);
        $context = $this->tickets->consume($data['ticket'], $request->getSchemeAndHttpHost());

        if (!$context) {
            $this->reject('WEBVIEW_TICKET_INVALID', 'Vé đã hết hạn, đã sử dụng hoặc không hợp lệ. Hãy mở lại từ ứng dụng.', 410);
        }

        $student = $this->students->findHomeworkWebviewStudent($context['student_id'], $context['token_id']);

        if (!$student || $student->masv !== $context['student_code']) {
            $this->reject('WEBVIEW_ACCOUNT_UNAVAILABLE', 'Tài khoản hoặc phiên đăng nhập không còn hợp lệ.', 403);
        }

        if (!$this->scope->find($student->masv, $context['homework_id'], $context['class_id'])) {
            $this->reject('WEBVIEW_ACCESS_DENIED', 'Không có quyền truy cập bài tập của lớp này.', 404);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        $request->session()->put([
            'is_center_sv' => true,
            'masv' => $student->masv,
            'hodem_sv' => $student->hodem ?? '',
            'ten_sv' => $student->ten ?? '',
            'email' => $student->email ?? '',
            HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_KEY => [
                'student_id' => (int)$student->id,
                'student_code' => (string)$student->masv,
                'token_id' => (int)$context['token_id'],
                'homework_id' => (int)$context['homework_id'],
                'class_id' => (int)$context['class_id'],
                'origin' => $request->getSchemeAndHttpHost(),
                'expires_at' => now()->addSeconds(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_SECONDS)->timestamp,
            ],
        ]);
        $target = route('center.hv.homework.detail', [
            'id' => $context['homework_id'], 'class_id' => $context['class_id'], 'iframe' => 1,
        ], false);

        return redirect($request->getSchemeAndHttpHost() . $target, 303)
            ->withHeaders(['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']);
    }

    /**
     * Require explicit same-origin headers for WebView ticket consumption.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function isSameOriginConsumeRequest(Request $request): bool
    {
        $expectedOrigin = rtrim($request->getSchemeAndHttpHost(), '/');
        $fetchSite = strtolower(trim((string)$request->headers->get('Sec-Fetch-Site', '')));

        if ('' !== $fetchSite && 'same-origin' !== $fetchSite) {
            return false;
        }

        $origin = rtrim((string)$request->headers->get('Origin', ''), '/');

        if ('' !== $origin) {
            return hash_equals($expectedOrigin, $origin);
        }

        $referer = (string)$request->headers->get('Referer', '');

        if ('' === $referer) {
            return false;
        }

        $parts = parse_url($referer);

        if (!is_array($parts) || empty($parts['scheme']) || empty($parts['host'])) {
            return false;
        }

        $refererOrigin = strtolower((string)$parts['scheme']) . '://' . strtolower((string)$parts['host'])
            . (isset($parts['port']) ? ':' . $parts['port'] : '');

        return hash_equals(strtolower($expectedOrigin), $refererOrigin);
    }

    /**
     * Return a stable machine-readable launch error without exposing credentials.
     *
     * @param string $code
     * @param string $message
     * @param int $status
     *
     * @throws HttpResponseException
     *
     * @return never
     */
    private function reject(string $code, string $message, int $status): never
    {
        throw new HttpResponseException(response()->json([
            'success' => false, 'code' => $code, 'message' => $message,
        ], $status, ['Cache-Control' => 'private, no-store', 'Referrer-Policy' => 'no-referrer']));
    }

    /**
     * Refuse clear-text credential exchange outside local test environments.
     *
     * @param Request $request
     *
     * @return void
     */
    private function requireSecureTransport(Request $request): void
    {
        abort_unless($request->isSecure() || in_array(config('app.env'), ['local', 'testing'], true), 400, 'HTTPS required.');
    }
}
