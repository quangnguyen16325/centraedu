<?php

namespace Tests\Unit\Security;

use App\Constants\BbbConstants;
use App\Constants\CenterMeetingAccessConstants;
use App\Constants\MeetingPlatformConstants;
use App\Handler\Center\BbbPrejoinHandler;
use App\Helpers\CacheHelper;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Repository\Center\LiveSessionRepository;
use App\Service\Admin\CacheService;
use App\Services\BbbPrejoinLocaleService;
use App\Services\BbbPrejoinService;
use App\Services\BbbService;
use App\Services\Center\CenterClassroomWorkspaceService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\MeetingAccessService;
use App\Validators\Request\BbbPrejoinValidator;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Tests\TestCase;

class CachePrivacyAndBbbPrejoinTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testCacheHelperStoresJsonOnPrivateDiskPurgesPublicCopyAndSupportsLegacyFallback(): void
    {
        Storage::fake(CacheHelper::PRIVATE_DISK);
        Storage::fake('public');

        Storage::disk('public')->put('config/sinhvien_full.json', json_encode([['masv' => 'OLD']]));
        $this->assertTrue(CacheHelper::exists('config/sinhvien_full.json'));
        $this->assertSame('OLD', CacheHelper::get('config/sinhvien_full.json')[0]->masv);

        CacheHelper::put('config/sinhvien_full.json', [['masv' => 'NEW']]);

        $this->assertTrue(Storage::disk(CacheHelper::PRIVATE_DISK)->exists('config/sinhvien_full.json'));
        $this->assertFalse(Storage::disk('public')->exists('config/sinhvien_full.json'));
        $this->assertSame('NEW', CacheHelper::get('config/sinhvien_full.json')[0]->masv);

        $service = new CacheService();
        $service->store('config/giangvien.json', [['ma_gv' => 'GV01']]);
        $this->assertTrue(Storage::disk(CacheHelper::PRIVATE_DISK)->exists('config/giangvien.json'));
        $this->assertFalse(Storage::disk('public')->exists('config/giangvien.json'));
        $this->assertSame('GV01', $service->get('config/giangvien.json', true)[0]['ma_gv']);
    }

    public function testHtaccessBlocksDirectWebAccessToInternalCacheDirectories(): void
    {
        $rootHtaccess = file_get_contents(base_path('.htaccess'));
        $publicHtaccess = file_get_contents(public_path('.htaccess'));

        $this->assertIsString($rootHtaccess);
        $this->assertIsString($publicHtaccess);
        $this->assertStringContainsString('storage/(config|diem|giogiang|hocphi|home|khoiluong)', $rootHtaccess);
        $this->assertStringContainsString('storage/(config|diem|giogiang|hocphi|home|khoiluong)', $publicHtaccess);
    }

    public function testBbbJoinPublicEnforcesPerIpQuotaAndAllowsCorrectingMistypedName(): void
    {
        Cache::flush();

        $prejoinService = Mockery::mock(BbbPrejoinService::class);
        $bbbService = Mockery::mock(BbbService::class);
        $meetingAccess = Mockery::mock(MeetingAccessService::class);
        $workspace = Mockery::mock(CenterClassroomWorkspaceService::class);
        $liveRepo = Mockery::mock(LiveSessionRepository::class);
        $attendance = Mockery::mock(OnlineAttendanceService::class);
        $onlineRepo = Mockery::mock(CenterOnlineSessionRepository::class);
        $localeService = new BbbPrejoinLocaleService();
        $validator = new BbbPrejoinValidator();

        $session = (object)[
            'id' => 55,
            'center_lhp_id' => 10,
            'ten_lop' => 'N5-A',
            'teacher_name' => 'Sensei',
            'meeting_platform' => MeetingPlatformConstants::BBB,
            'room_type' => MeetingPlatformConstants::BBB,
            'cau_hinh_truc_tuyen' => json_encode(['bbb_public_enabled' => true, 'bbb_guest_limit' => 50]),
            'bbb_public_enabled' => true,
            'bbb_guest_limit' => 50,
            'bbb_guest_policy' => BbbConstants::GUEST_POLICY_ACCEPT,
            'bbb_public_token' => 'valid-public-token',
            'bbb_meeting_id' => 'lms-session-55',
            'bbb_moderator_pw' => 'modpw',
            'bbb_attendee_pw' => 'attpw',
            'ngay_hoc' => now()->toDateString(),
            'gio_bat_dau' => '08:00:00',
            'gio_ket_thuc' => '23:00:00',
        ];

        $liveRepo->shouldReceive('getBbbPrejoinSessionById')->with(55)->andReturn($session);
        $meetingAccess->shouldReceive('isAccessible')->with($session, CenterMeetingAccessConstants::ROLE_STUDENT)->andReturn(true);
        $meetingAccess->shouldReceive('isClosed')->with($session)->andReturn(false);
        $prejoinService->shouldReceive('publicSettings')->andReturn([
            'enabled' => true,
            'guest_policy' => BbbConstants::GUEST_POLICY_ACCEPT,
            'guest_limit' => 50,
        ]);
        $prejoinService->shouldReceive('publicToken')->andReturn('valid-public-token');
        $liveRepo->shouldReceive('canAdmitBbbGuest')->andReturn(true);

        $issuedNames = [];
        $prejoinService->shouldReceive('issue')
            ->andReturnUsing(function (object $sess, array $participant) use (&$issuedNames): string {
                $issuedNames[] = $participant['name'];

                return 'https://kotora.edu.vn/prejoin/tok-' . count($issuedNames);
            });

        $prejoinService->shouldReceive('resolve')->andReturn((object)[
            'session_id' => 55,
            'class_id' => 10,
            'participant_role' => BbbConstants::PUBLIC_GUEST_ROLE,
            'participant_id' => 'bbb-guest-1',
            'participant_name' => 'Guest',
            'public_token_hash' => hash('sha256', 'valid-public-token'),
        ]);
        $bbbService->shouldReceive('isConfigured')->andReturn(false);

        $handler = new BbbPrejoinHandler(
            $prejoinService,
            $bbbService,
            $meetingAccess,
            $workspace,
            $liveRepo,
            $attendance,
            $onlineRepo,
            $localeService,
            $validator
        );

        // Same browser session submits mistyped name, then corrected name -> re-issues with new name
        $store = new Store('bbb-session-1', new ArraySessionHandler(60), 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa');
        $req1 = Request::create('https://kotora.edu.vn/bbb/public/55/valid-public-token/join', 'POST', ['name' => 'Nguyn Van A'], [], [], ['REMOTE_ADDR' => '198.51.100.77']);
        $req1->setLaravelSession($store);
        $handler->joinPublic($req1, 55, 'valid-public-token');

        $req2 = Request::create('https://kotora.edu.vn/bbb/public/55/valid-public-token/join', 'POST', ['name' => 'Nguyen Van A'], [], [], ['REMOTE_ADDR' => '198.51.100.77']);
        $req2->setLaravelSession($store);
        $handler->joinPublic($req2, 55, 'valid-public-token');

        $this->assertSame(['Nguyn Van A', 'Nguyen Van A'], $issuedNames);

        // Exhaust per-IP guest quota with distinct session IDs (cookie clearing attack)
        for ($i = 2; $i <= BbbConstants::PUBLIC_GUEST_MAX_PER_IP; $i++) {
            $newStore = new Store('bbb-s-' . $i, new ArraySessionHandler(60), str_repeat(dechex($i), 40));
            $req = Request::create('https://kotora.edu.vn/bbb/public/55/valid-public-token/join', 'POST', ['name' => 'Guest ' . $i], [], [], ['REMOTE_ADDR' => '198.51.100.77']);
            $req->setLaravelSession($newStore);
            $resp = $handler->joinPublic($req, 55, 'valid-public-token');
            $this->assertNotSame(429, $resp->getStatusCode());
        }

        // Next distinct session from the same IP must be blocked with 429
        $attackStore = new Store('bbb-s-over', new ArraySessionHandler(60), str_repeat('f', 40));
        $attackReq = Request::create('https://kotora.edu.vn/bbb/public/55/valid-public-token/join', 'POST', ['name' => 'Attacker'], [], [], ['REMOTE_ADDR' => '198.51.100.77']);
        $attackReq->setLaravelSession($attackStore);
        $attackResp = $handler->joinPublic($attackReq, 55, 'valid-public-token');
        $this->assertSame(429, $attackResp->getStatusCode());
    }

    public function testBbbJoinLogsAttendanceRecordingFailureInsteadOfSwallowingSilently(): void
    {
        $source = file_get_contents(app_path('Handler/Center/BbbPrejoinHandler.php'));
        $this->assertIsString($source);
        $this->assertStringContainsString("Log::warning('BBB online attendance recording failed.'", $source);
        $this->assertStringNotContainsString("catch (Throwable) {\n            }", $source);
    }
}
