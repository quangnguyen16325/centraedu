<?php

namespace Tests\Unit\Security;

use App\Controller\Center\HocVien\HocVienThiController;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use App\Repository\Center\CenterReferralRepository;
use App\Repository\Center\ExamRepository;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterExamOutcomeService;
use App\Services\Center\CenterExamPublicationService;
use App\Services\Center\CenterExamSiteService;
use App\Services\Center\CenterLeadSyncService;
use App\Services\Center\CenterReferralTrackingService;
use App\Services\Center\ExamResultEmailService;
use App\Services\Center\ExamResultPresentationService;
use App\Services\Center\JftExamService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class ExamAccessAndPauseSecurityTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:' . base64_encode(random_bytes(32)));
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_sv_lophocphan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('center_lhp_id');
            $table->string('masv');
            $table->integer('trang_thai')->default(0);
        });

        Schema::create('table_center_exam_attempt', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('exam_id');
            $table->string('masv')->nullable();
            $table->string('status')->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->text('section_state_json')->nullable();
            $table->timestamp('updated_at')->nullable();
        });
    }

    public function testPublicExamPasswordEnforcedOnCheckAccessGuestStartAndStudentAttempt(): void
    {
        $exam = (object)[
            'id' => 42,
            'title' => 'Protected Exam',
            'status' => 'published',
            'password' => 'SecretPass99',
            'audience_mode' => 'guest_allowed',
            'center_lhp_id' => 7,
            'max_attempts' => 3,
            'start_time' => null,
            'end_time' => null,
        ];

        $examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);
        $examHandler->shouldReceive('getById')->with(42)->andReturn($exam);

        $publication = Mockery::mock(CenterExamPublicationService::class);
        $publication->shouldReceive('canOpen')->with($exam)->andReturn(true);

        $handler = new PublicExamHandler(
            $examHandler,
            Mockery::mock(ExamResultEmailService::class),
            Mockery::mock(CenterReferralTrackingService::class),
            Mockery::mock(CenterReferralRepository::class),
            Mockery::mock(ExamResultPresentationService::class),
            Mockery::mock(CenterDeviceDetectionService::class),
            $publication,
            Mockery::mock(JftExamService::class)
        );

        session()->flush();

        // 1. checkAccess without password must block start and require password.
        $check = $handler->checkAccess(42, Request::create('/thi/42/check', 'GET'));
        $this->assertFalse($check['can_start']);
        $this->assertTrue($check['requires_password']);

        // 2. registerGuestAndStart without password must abort 403.
        try {
            $handler->registerGuestAndStart(42, ['ho_ten' => 'Guest', 'email' => 'g@example.com', 'phone' => '0901234567'], Request::create('/thi/42/bat-dau', 'POST'));
            $this->fail('Expected 403 when guest starts protected exam without password');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }

        // 3. Student not enrolled in class 7 must be blocked even with valid password.
        $student = (object)['id' => 1, 'masv' => 'OUTSIDER_SV'];
        $reqWithPass = Request::create('/thi/42', 'POST', ['exam_password' => 'SecretPass99']);

        try {
            $handler->getOrCreateStudentAttempt(42, $student, $reqWithPass);
            $this->fail('Expected 403 when student does not belong to exam class');
        } catch (HttpException $e) {
            $this->assertSame(403, $e->getStatusCode());
        }
    }

    public function testHocVienThiReviewBlocksInProgressAttempt(): void
    {
        session()->put('is_center_sv', true);
        session()->put('masv', 'SV001');

        $attempt = (object)[
            'id' => 99,
            'exam_id' => 15,
            'masv' => 'SV001',
            'status' => 'in_progress',
        ];

        $examHandler = Mockery::mock(KiemTraCuoiHocPhanHandler::class);
        $examHandler->shouldReceive('getStudentAttemptById')->once()->with(99, 'SV001')->andReturn($attempt);
        $examHandler->shouldNotReceive('getById');
        $examHandler->shouldNotReceive('evaluateAttemptResult');

        $controller = new HocVienThiController($examHandler);
        $response = $controller->review(99);

        $this->assertSame(302, $response->getStatusCode());
        $this->assertStringContainsString('/thi/15', (string)$response->headers->get('Location'));
    }

    public function testPauseAttemptTimerAndSectionTimerEnforceCumulativeCap(): void
    {
        $startedAt = now()->subMinutes(40)->toDateTimeString();
        DB::table('table_center_exam_attempt')->insert([
            'id' => 1,
            'exam_id' => 10,
            'masv' => 'SV001',
            'status' => 'in_progress',
            'started_at' => $startedAt,
            'section_state_json' => json_encode([
                'current_section_index' => 0,
                'sections' => [
                    [
                        'section_code' => 'SEC1',
                        'title' => 'Section 1',
                        'duration_minutes' => 60,
                        'status' => 'active',
                        'started_at' => $startedAt,
                        'question_ids' => [1],
                    ],
                ],
            ]),
        ]);

        $examRepo = Mockery::mock(ExamRepository::class);
        $examRepo->shouldReceive('findRuntimeMetaCached')->andReturn(null);

        $handler = new KiemTraCuoiHocPhanHandler(
            Mockery::mock(RandomExamHandler::class),
            Mockery::mock(CenterLeadSyncService::class),
            $examRepo,
            Mockery::mock(CenterExamOutcomeService::class),
            Mockery::mock(CenterExamSiteService::class),
            null,
            null,
            Mockery::mock(JftExamService::class)
        );
        $sections = [
            [
                'section_code' => 'SEC1',
                'section_name' => 'Section 1',
                'duration_seconds' => 3600,
                'question_ids' => [1],
            ],
        ];

        // Repeatedly request huge 3600s pauses 10 times; cumulative pause for one section must cap at 600s.
        $state = [];

        for ($i = 0; $i < 10; $i++) {
            $state = $handler->pauseAttemptCurrentSectionTimer(1, $sections, 'SEC1', 3600, $startedAt);
        }

        $this->assertSame(600, (int)($state['sections'][0]['paused_seconds'] ?? 0));
        $this->assertSame(600, (int)($state['total_paused_seconds'] ?? 0));

        // Attempting to pause whole attempt further must cap total attempt pause at 900s (remaining 300s).
        for ($i = 0; $i < 5; $i++) {
            $handler->pauseAttemptTimer(1, 3600);
        }

        $row = DB::table('table_center_exam_attempt')->where('id', 1)->first();
        $finalState = json_decode((string)$row->section_state_json, true);
        $this->assertSame(900, (int)($finalState['total_paused_seconds'] ?? 0));
    }
}
