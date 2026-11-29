<?php

namespace Tests\Unit\Security;

use App\Constants\HocVienAssessmentConstants;
use App\Handler\Api\HomeworkWebviewHandler;
use App\Handler\Center\HocVien\PlacementTestPublicHandler;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Http\Middleware\EnforceHomeworkWebviewScope;
use App\Http\Middleware\VerifyCsrfToken;
use App\Repository\Center\CenterReferralRepository;
use App\Repository\Center\CenterStudentRepository;
use App\Repository\Center\PlacementTestRepository;
use App\Services\Api\HomeworkWebviewService;
use App\Services\Api\StudentHomeworkScopeService;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterExamPublicationService;
use App\Services\Center\CenterReferralTrackingService;
use App\Services\Center\ExamResultEmailService;
use App\Services\Center\ExamResultPresentationService;
use App\Services\Center\PlacementTestService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;
use Mockery;
use ReflectionMethod;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class WebviewAndPlacementSecurityTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testWebviewRoutesKeepCsrfProtectionAndBootstrapRendersCsrfField(): void
    {
        $homeworkRoute = Route::getRoutes()->getByName(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_ROUTE);
        $this->assertNotNull($homeworkRoute);
        $this->assertNotContains(
            VerifyCsrfToken::class,
            $homeworkRoute->excludedMiddleware()
        );

        $previewRoute = Route::getRoutes()->getByName('mobile.content.preview.consume');
        $this->assertNotNull($previewRoute);
        $this->assertNotContains(
            VerifyCsrfToken::class,
            $previewRoute->excludedMiddleware()
        );

        $bootstrapView = file_get_contents(resource_path('views/trungtam/hocvien/homework_webview_bootstrap.blade.php'));
        $this->assertIsString($bootstrapView);
        $this->assertStringContainsString("csrfInput.name = '_token'", $bootstrapView);
        $this->assertStringContainsString('csrf_token()', $bootstrapView);
    }

    public function testHomeworkWebviewConsumeRejectsEmptyOrCrossOriginHeaders(): void
    {
        $handler = new HomeworkWebviewHandler(
            Mockery::mock(HomeworkWebviewService::class),
            Mockery::mock(StudentHomeworkScopeService::class),
            Mockery::mock(CenterStudentRepository::class),
            new HocVienAssessmentValidator()
        );

        $emptyOriginRequest = Request::create('https://kotora.edu.vn/mobile/homework/webview', 'POST', [
            'ticket' => str_repeat('a', 64),
        ]);

        try {
            $handler->consume($emptyOriginRequest);
            $this->fail('Expected missing Origin/Referer to be rejected.');
        } catch (HttpResponseException $e) {
            $this->assertSame(403, $e->getResponse()->getStatusCode());
        }

        $crossSiteRequest = Request::create('https://kotora.edu.vn/mobile/homework/webview', 'POST', [
            'ticket' => str_repeat('a', 64),
        ], [], [], [
            'HTTP_ORIGIN' => 'https://kotora.edu.vn',
            'HTTP_SEC_FETCH_SITE' => 'same-site',
        ]);

        try {
            $handler->consume($crossSiteRequest);
            $this->fail('Expected non-same-origin Sec-Fetch-Site to be rejected.');
        } catch (HttpResponseException $e) {
            $this->assertSame(403, $e->getResponse()->getStatusCode());
        }
    }

    public function testHomeworkWebviewScopeMiddlewareBlocksLateralPortalAccessAndRevokedTokens(): void
    {
        $students = Mockery::mock(CenterStudentRepository::class);
        $students->shouldReceive('findHomeworkWebviewStudent')
            ->with(10, 99)
            ->once()
            ->andReturn((object)['id' => 10, 'masv' => 'SV001']);

        $middleware = new EnforceHomeworkWebviewScope($students);

        $session = new Store('test', new ArraySessionHandler(60));
        $session->put(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_KEY, [
            'student_id' => 10,
            'student_code' => 'SV001',
            'token_id' => 99,
            'homework_id' => 42,
            'class_id' => 7,
            'origin' => 'https://kotora.edu.vn',
            'expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        $profileRequest = Request::create('https://kotora.edu.vn/hoc-vien/ho-so', 'GET');
        $profileRequest->setLaravelSession($session);

        try {
            $middleware->handle($profileRequest, fn () => response('ok'));
            $this->fail('Expected lateral portal access to be denied.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        $revokedStudents = Mockery::mock(CenterStudentRepository::class);
        $revokedStudents->shouldReceive('findHomeworkWebviewStudent')
            ->with(10, 99)
            ->once()
            ->andReturn(null);

        $revokedMiddleware = new EnforceHomeworkWebviewScope($revokedStudents);
        $homeworkRequest = Request::create('https://kotora.edu.vn/hoc-vien/bai-tap/42?class_id=7', 'GET');
        $homeworkRequest->setLaravelSession($session);

        try {
            $revokedMiddleware->handle($homeworkRequest, fn () => response('ok'));
            $this->fail('Expected revoked Sanctum token to invalidate WebView session.');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
            $this->assertFalse($session->has(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_KEY));
        }

        $validStudents = Mockery::mock(CenterStudentRepository::class);
        $validStudents->shouldReceive('findHomeworkWebviewStudent')
            ->with(10, 99)
            ->once()
            ->andReturn((object)['id' => 10, 'masv' => 'SV001']);

        $validSession = new Store('test2', new ArraySessionHandler(60));
        $validSession->put(HocVienAssessmentConstants::HOMEWORK_WEBVIEW_SESSION_KEY, [
            'student_id' => 10,
            'student_code' => 'SV001',
            'token_id' => 99,
            'homework_id' => 42,
            'class_id' => 7,
            'origin' => 'https://kotora.edu.vn',
            'expires_at' => now()->addMinutes(30)->timestamp,
        ]);

        $validRequest = Request::create('https://kotora.edu.vn/hoc-vien/bai-tap/42?class_id=7', 'GET');
        $validRequest->setLaravelSession($validSession);

        $response = (new EnforceHomeworkWebviewScope($validStudents))->handle($validRequest, fn () => response('allowed', 200));
        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('allowed', $response->getContent());
    }

    public function testPlacementResumeRequiresMatchingCandidateAndSanitizesErrors(): void
    {
        $repo = Mockery::mock(PlacementTestRepository::class);
        $service = Mockery::mock(PlacementTestService::class);
        $examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);

        $handler = new PlacementTestPublicHandler($repo, $service, $examHandler);

        $canResume = new ReflectionMethod(PlacementTestPublicHandler::class, 'canResumeInProgressAttempt');
        $canResume->setAccessible(true);

        $inProgressGuest = (object)['email' => 'alice@example.com', 'masv' => 'HV_12345678'];
        $this->assertTrue($canResume->invoke($handler, $inProgressGuest, 'alice@example.com', '', false));
        $this->assertFalse($canResume->invoke($handler, $inProgressGuest, 'bob@example.com', '', false));

        $inProgressStudent = (object)['email' => 'alice@example.com', 'masv' => 'SV001'];
        $this->assertFalse($canResume->invoke($handler, $inProgressStudent, 'alice@example.com', '', false));
        $this->assertTrue($canResume->invoke($handler, $inProgressStudent, 'alice@example.com', 'SV001', true));
        $this->assertFalse($canResume->invoke($handler, $inProgressStudent, 'alice@example.com', 'SV002', true));

        $test = (object)[
            'id' => 5,
            'token' => 'placement-tok',
            'exam_id' => 77,
            'is_active' => 1,
        ];
        $repo->shouldReceive('findByToken')->with('placement-tok')->once()->andReturn($test);
        $service->shouldReceive('checkTestAvailability')->with($test)->once()->andReturn(['can_take' => true]);
        $service->shouldReceive('canCandidateTakeTest')->with($test, 'guest@example.com', null)->once()->andReturn(['allowed' => true]);
        $examHandler->shouldReceive('startAttempt')->once()->andThrow(new RuntimeException('SQLSTATE[42S02]: secret table dump'));
        $examHandler->shouldReceive('getById')->andReturn(null);

        $request = Request::create('https://kotora.edu.vn/kiem-tra-dau-vao/placement-tok/bat-dau', 'POST', [
            'candidate_type' => 'guest',
            'email' => 'guest@example.com',
            'ho_ten' => 'Guest User',
        ]);

        $result = $handler->startAttempt('placement-tok', $request);
        $this->assertFalse($result['success']);
        $this->assertStringNotContainsString('SQLSTATE', (string)$result['error']);
        $this->assertStringNotContainsString('secret table dump', (string)$result['error']);
    }

    public function testPublicExamRoutesHaveThrottleAndLoadReviewIgnoresQueryToken(): void
    {
        $accessRoute = Route::getRoutes()->getByName('center.hv.public_exam.access');
        $startRoute = Route::getRoutes()->getByName('center.hv.public_exam.web_start');

        $this->assertNotNull($accessRoute);
        $this->assertNotNull($startRoute);
        $this->assertContains('throttle:10,1', $accessRoute->gatherMiddleware());
        $this->assertContains('throttle:10,1', $startRoute->gatherMiddleware());

        $examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);
        $examHandler->shouldReceive('getAttemptById')
            ->with(555)
            ->once()
            ->andReturn((object)[
                'id' => 555,
                'exam_id' => 88,
                'status' => 'submitted',
            ]);
        $examHandler->shouldNotReceive('getGuestAttemptById');

        $publicExamHandler = new PublicExamHandler(
            $examHandler,
            Mockery::mock(ExamResultEmailService::class),
            Mockery::mock(CenterReferralTrackingService::class),
            Mockery::mock(CenterReferralRepository::class),
            Mockery::mock(ExamResultPresentationService::class),
            Mockery::mock(CenterDeviceDetectionService::class),
            Mockery::mock(CenterExamPublicationService::class)
        );

        $loadReview = new ReflectionMethod(PublicExamHandler::class, 'loadReviewAttempt');
        $loadReview->setAccessible(true);

        $queryOnlyRequest = Request::create('https://kotora.edu.vn/center/test-online/attempt/555/review?guest_access_token=leaked-query-secret', 'GET');
        $this->assertNull($loadReview->invoke($publicExamHandler, 555, $queryOnlyRequest));
    }

    public function testPlacementSubmitAcquiresLockAndPreventsDuplicateGrading(): void
    {
        $repo = Mockery::mock(PlacementTestRepository::class);
        $service = Mockery::mock(PlacementTestService::class);
        $examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);

        $test = (object)['id' => 9, 'token' => 'tok9', 'exam_id' => 33, 'pass_score' => 50];
        $inProgressAttempt = (object)[
            'id' => 101,
            'test_id' => 9,
            'exam_id' => 33,
            'exam_attempt_id' => 202,
            'status' => 'in_progress',
            'guest_access_token' => 'secret-placement-token',
        ];
        $alreadyCompletedAttempt = (object)[
            'id' => 101,
            'test_id' => 9,
            'exam_id' => 33,
            'exam_attempt_id' => 202,
            'status' => 'completed',
            'guest_access_token' => 'secret-placement-token',
        ];

        session([
            'placement_test_9' => [
                'attempt_id' => 101,
                'exam_attempt_id' => 202,
                'guest_access_token' => 'secret-placement-token',
            ],
        ]);

        $repo->shouldReceive('findByToken')->with('tok9')->once()->andReturn($test);
        $repo->shouldReceive('findAttemptById')->with(101)->twice()->andReturn($inProgressAttempt, $alreadyCompletedAttempt);
        $examHandler->shouldNotReceive('submitAttempt');
        $repo->shouldNotReceive('updateAttempt');

        Cache::flush();

        $handler = new PlacementTestPublicHandler($repo, $service, $examHandler);
        $result = $handler->submitAttempt('tok9', 101, Request::create('https://kotora.edu.vn/kiem-tra-dau-vao/tok9/nop/101', 'POST'));

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('/kiem-tra-dau-vao/tok9/ket-qua/101', (string)$result['redirect']);
    }
}
