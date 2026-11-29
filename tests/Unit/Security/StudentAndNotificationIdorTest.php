<?php

namespace Tests\Unit\Security;

use App\Controller\Api\V1\HocVienController;
use App\Controller\Api\V1\NotificationController;
use App\Controller\Center\BaiTapVeNha\SinhVienHomeWorkController;
use App\Handler\Api\HocVienApiHandler;
use App\Handler\Api\MobileDiscoveryHandler;
use App\Handler\Api\NotificationHandler;
use App\Handler\Api\ProfileAvatarHandler;
use App\Handler\Center\BaiTapVeNha\HomeworkAssignmentPreviewHandler;
use App\Handler\Center\BaiTapVeNha\SinhVienHomeWorkHandler;
use App\Services\Center\QrCheckinTokenService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class StudentAndNotificationIdorTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:' . base64_encode(random_bytes(32)));
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_notification', function (Blueprint $table) {
            $table->increments('id');
            $table->string('masv');
            $table->integer('is_read')->default(0);
        });
        Schema::create('table_center_sv_lophocphan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('center_lhp_id');
            $table->string('masv');
            $table->integer('trang_thai')->default(0);
            $table->float('diem_cuoi_ky')->nullable();
        });
        Schema::create('table_center_diemdanh', function (Blueprint $table) {
            $table->increments('id');
            $table->string('masv');
            $table->integer('center_lhp_id');
            $table->string('ngay');
            $table->string('trang_thai');
            $table->string('ghi_chu')->nullable();
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('table_center_lophocphan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('id_gv')->nullable();
            $table->integer('id_gv2')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function testStudentCannotReadOthersNotificationsLeaderboardOrForgeQrCheckin(): void
    {
        DB::table('table_center_notification')->insert(['id' => 1, 'masv' => 'VICTIM_SV', 'is_read' => 0]);
        DB::table('table_center_sv_lophocphan')->insert(['center_lhp_id' => 10, 'masv' => 'ATTACKER_SV', 'trang_thai' => 0]);

        $controller = new HocVienController(
            Mockery::mock(HocVienApiHandler::class)->makePartial(),
            Mockery::mock(MobileDiscoveryHandler::class),
            Mockery::mock(ProfileAvatarHandler::class)
        );
        $studentUser = new class() {
            public string $masv = 'ATTACKER_SV';
            public int $id = 5;
        };

        $makeRequest = static function (string $uri, string $method = 'GET', array $payload = []) use ($studentUser): Request {
            $req = Request::create($uri, $method, $payload);
            $req->setUserResolver(static fn () => $studentUser);

            return $req;
        };

        // 1. Mark another student's notification read -> 404 and DB unchanged.
        $notifResp = $controller->markNotificationRead($makeRequest('/api/v1/hv/notifications/1/read', 'POST'), 1);
        $this->assertSame(404, $notifResp->getStatusCode());
        $this->assertSame(0, (int)DB::table('table_center_notification')->where('id', 1)->value('is_read'));

        // 2. Leaderboard for unenrolled class 99 -> 403.
        $lbResp = $controller->leaderboard($makeRequest('/api/v1/hv/lop-hoc/99/leaderboard'), 99);
        $this->assertSame(403, $lbResp->getStatusCode());

        // 3. QR check-in for unenrolled class 99 -> 403.
        $qrUnenrolled = $controller->qrCheckin($makeRequest('/api/v1/hv/lop-hoc/99/qr-checkin', 'POST', ['qr_token' => 'fake']), 99);
        $this->assertSame(403, $qrUnenrolled->getStatusCode());

        // 4. QR check-in for enrolled class 10 with forged token -> 422.
        $qrForged = $controller->qrCheckin($makeRequest('/api/v1/hv/lop-hoc/10/qr-checkin', 'POST', ['qr_token' => 'arbitrary-string']), 10);
        $this->assertSame(422, $qrForged->getStatusCode());
        $this->assertSame(0, DB::table('table_center_diemdanh')->count());

        // 5. QR check-in for enrolled class 10 with valid HMAC token -> 200.
        $validToken = QrCheckinTokenService::generate(10, 120);
        $qrValid = $controller->qrCheckin($makeRequest('/api/v1/hv/lop-hoc/10/qr-checkin', 'POST', ['qr_token' => $validToken]), 10);
        $this->assertSame(200, $qrValid->getStatusCode());
        $this->assertSame(1, DB::table('table_center_diemdanh')->count());
    }

    public function testNotificationStatsAndGlobalBroadcastRequireAdminRole(): void
    {
        DB::table('table_center_lophocphan')->insert(['id' => 200, 'id_gv' => 99]);

        $handler = Mockery::mock(NotificationHandler::class)->makePartial();
        $handler->shouldNotReceive('sendClassAnnouncement');
        $controller = new NotificationController($handler);

        $teacherUser = new class() {
            public int $id = 10;

            public function currentAccessToken(): object
            {
                return new class() {
                    public function can(string $ability): bool
                    {
                        return 'role:teacher' === $ability;
                    }
                };
            }
        };

        $studentUser = new class() {
            public int $id = 20;

            public function currentAccessToken(): object
            {
                return new class() {
                    public function can(string $ability): bool
                    {
                        return 'role:student' === $ability;
                    }
                };
            }
        };

        session()->flush();

        // Student cannot read push stats.
        $statsReq = Request::create('/api/v1/notifications/stats', 'GET');
        $statsReq->setUserResolver(static fn () => $studentUser);
        $this->assertSame(403, $controller->stats($statsReq)->getStatusCode());

        // Non-admin teacher cannot global broadcast.
        $globalReq = Request::create('/api/v1/notifications/broadcast', 'POST', [
            'title' => 'Spam',
            'body' => 'Body',
            'target' => 'all_students',
        ]);
        $globalReq->setUserResolver(static fn () => $teacherUser);
        $this->assertSame(403, $controller->broadcast($globalReq)->getStatusCode());

        // Teacher cannot broadcast to unassigned class 200.
        $otherClassReq = Request::create('/api/v1/notifications/broadcast', 'POST', [
            'title' => 'Class',
            'body' => 'Body',
            'target' => 'class',
            'class_id' => 200,
        ]);
        $otherClassReq->setUserResolver(static fn () => $teacherUser);
        $this->assertSame(403, $controller->broadcast($otherClassReq)->getStatusCode());
    }

    public function testWebHomeworkDetailAndSubmitBlockUnauthorizedHomeworkWithoutClassId(): void
    {
        session()->put('is_center_sv', true);
        session()->put('masv', 'ATTACKER_SV');

        $hwHandler = Mockery::mock(SinhVienHomeWorkHandler::class);
        $hwHandler->shouldReceive('studentCanAccessHomework')->twice()->with(555, 'ATTACKER_SV', null)->andReturn(false);
        $hwHandler->shouldNotReceive('getDetail');
        $hwHandler->shouldNotReceive('submit');

        $controller = new SinhVienHomeWorkController($hwHandler, Mockery::mock(HomeworkAssignmentPreviewHandler::class));

        $detailResp = $controller->detail(Request::create('/hoc-vien/bai-tap/555', 'GET'), 555);
        $this->assertSame(302, $detailResp->getStatusCode());

        $submitResp = $controller->submit(Request::create('/hoc-vien/bai-tap/555/submit', 'POST'), 555);
        $this->assertSame(302, $submitResp->getStatusCode());
    }
}
