<?php

namespace Tests\Feature\TrungTam;

use App\Constants\CenterReferralConstants;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\TrungTam\CenterReferralHandler;
use App\Services\Center\CenterReferralTrackingService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Mockery\MockInterface;
use Tests\TestCase;

class ReferralTrackingTest extends TestCase
{
    private const EXAM_HOST = 'thithu.edura.edu.vn';
    private const PROBE_PATH = '/__referral-probe';
    private const ADMIN_PATH = '/admincp/center/nguon-hoc-vien';

    private string $viewDirectory;

    /**
     * Boot an isolated SQLite schema with the referral migration applied.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->viewDirectory = sys_get_temp_dir() . '/referral-tracking-test-' . getmypid();

        if (!is_dir($this->viewDirectory . '/compiled')) {
            mkdir($this->viewDirectory . '/compiled', 0777, true);
        }

        config([
            'app.key' => 'base64:' . base64_encode(random_bytes(32)),
            'view.compiled' => $this->viewDirectory . '/compiled',
            'database.connections.referral_testing' => [
                'driver' => 'sqlite',
                'database' => ':memory:',
                'prefix' => '',
                'foreign_key_constraints' => false,
            ],
            'cache.default' => 'array',
            'session.driver' => 'array',
        ]);
        DB::purge('referral_testing');
        DB::setDefaultConnection('referral_testing');

        $this->createLegacySchema();
        (require base_path('database/migrations/2026_10_27_090000_create_center_referral_tracking_tables.php'))->up();

        DB::table('table_options')->insert(['function' => 'site_domain', 'value1' => self::EXAM_HOST, 'value2' => 'exam']);
        Cache::flush();

        Route::middleware('web')->get(self::PROBE_PATH, fn () => 'ok');

        $this->seedSources();
    }

    /**
     * Store a valid ref in first/last cookies and record one visit.
     *
     * @return void
     */
    public function testTrackingUrlStoresCookiesAndRecordsVisit(): void
    {
        $response = $this->get($this->examUrl('?ref=Marketing'));

        $response->assertOk();
        $response->assertCookie(CenterReferralConstants::COOKIE_FIRST, 'marketing');
        $response->assertCookie(CenterReferralConstants::COOKIE_LAST, 'marketing');
        $response->assertCookie(CenterReferralConstants::COOKIE_VISITOR);

        $visit = DB::table('table_center_referral_visit')->first();
        self::assertSame(1, DB::table('table_center_referral_visit')->count());
        self::assertSame('marketing', $visit->ref_code);
        self::assertSame(self::PROBE_PATH, $visit->landing_path);
        self::assertMatchesRegularExpression('/^[a-f0-9\-]{36}$/', $visit->visitor_id);
    }

    /**
     * Count a page refresh in the same session only once.
     *
     * @return void
     */
    public function testRefreshWithinDedupWindowRecordsSingleVisit(): void
    {
        $this->get($this->examUrl('?ref=marketing'))->assertOk();
        $this->get($this->examUrl('?ref=marketing'))->assertOk();
        $this->get($this->examUrl('?ref=livestream_gv01'))->assertOk();

        self::assertSame(1, DB::table('table_center_referral_visit')->where('ref_code', 'marketing')->count());
        self::assertSame(1, DB::table('table_center_referral_visit')->where('ref_code', 'livestream_gv01')->count());
    }

    /**
     * Record a new visit once the dedup window has passed.
     *
     * @return void
     */
    public function testVisitAfterDedupWindowIsRecordedAgain(): void
    {
        $this->withSession([
            CenterReferralConstants::VISIT_SESSION_KEY => ['marketing' => time() - CenterReferralConstants::VISIT_DEDUP_SECONDS - 1],
        ])->get($this->examUrl('?ref=marketing'))->assertOk();

        self::assertSame(1, DB::table('table_center_referral_visit')->count());
    }

    /**
     * Keep the original first-touch cookie and reuse the visitor id.
     *
     * @return void
     */
    public function testFirstTouchIsNotOverwritten(): void
    {
        $visitorId = '3f1c2a8e-0000-4000-8000-000000000001';

        $response = $this->withCookies([
            CenterReferralConstants::COOKIE_FIRST => 'marketing',
            CenterReferralConstants::COOKIE_LAST => 'marketing',
            CenterReferralConstants::COOKIE_VISITOR => $visitorId,
        ])->get($this->examUrl('?ref=livestream_gv01'));

        $response->assertCookieMissing(CenterReferralConstants::COOKIE_FIRST);
        $response->assertCookieMissing(CenterReferralConstants::COOKIE_VISITOR);
        $response->assertCookie(CenterReferralConstants::COOKIE_LAST, 'livestream_gv01');
        self::assertSame($visitorId, DB::table('table_center_referral_visit')->value('visitor_id'));
    }

    /**
     * Ignore unknown, malformed, reserved and inactive referral codes.
     *
     * @return void
     */
    public function testInvalidOrInactiveCodesAreIgnored(): void
    {
        foreach (['unknown_code', '<script>alert(1)</script>', 'a b', '', 'direct', 'system', str_repeat('a', 51)] as $code) {
            $response = $this->get($this->examUrl('?ref=' . urlencode($code)));

            $response->assertOk();
            $response->assertCookieMissing(CenterReferralConstants::COOKIE_FIRST);
            $response->assertCookieMissing(CenterReferralConstants::COOKIE_LAST);
        }

        $this->get($this->examUrl('?ref[]=marketing'))->assertOk();

        self::assertSame(0, DB::table('table_center_referral_visit')->count());
    }

    /**
     * Skip tracking on non-center hosts and on non-GET requests.
     *
     * @return void
     */
    public function testTrackingOnlyRunsForCenterDomainGetRequests(): void
    {
        $this->get('http://localhost' . self::PROBE_PATH . '?ref=marketing')
            ->assertOk()
            ->assertCookieMissing(CenterReferralConstants::COOKIE_LAST);

        Route::middleware('web')->post(self::PROBE_PATH, fn () => 'ok');
        $this->post($this->examUrl('?ref=marketing'))
            ->assertOk()
            ->assertCookieMissing(CenterReferralConstants::COOKIE_LAST);

        self::assertSame(0, DB::table('table_center_referral_visit')->count());
    }

    /**
     * Store cookies for bots but do not count their visits.
     *
     * @return void
     */
    public function testBotVisitsAreNotCounted(): void
    {
        $this->withHeader('User-Agent', 'Mozilla/5.0 (compatible; Googlebot/2.1)')
            ->get($this->examUrl('?ref=marketing'))
            ->assertOk();

        self::assertSame(0, DB::table('table_center_referral_visit')->count());
    }

    /**
     * Fall back to direct when no referral cookie exists.
     *
     * @return void
     */
    public function testAttributionDefaultsToDirect(): void
    {
        $service = app(CenterReferralTrackingService::class);

        self::assertSame(['first' => 'direct', 'last' => 'direct'], $service->resolveAttribution(Request::create('/')));
        self::assertSame(
            ['first' => 'marketing', 'last' => 'marketing'],
            $service->resolveAttribution(Request::create('/', 'GET', [], [CenterReferralConstants::COOKIE_LAST => 'marketing']))
        );
        self::assertSame(
            ['first' => 'direct', 'last' => 'direct'],
            $service->resolveAttribution(Request::create('/', 'GET', [], [CenterReferralConstants::COOKIE_LAST => '<bad>']))
        );
    }

    /**
     * Attribute a registration made after opening a tracking link.
     *
     * @return void
     */
    public function testRegistrationStoresReferralOnNewLead(): void
    {
        $response = $this->withCookies([
            CenterReferralConstants::COOKIE_FIRST => 'marketing',
            CenterReferralConstants::COOKIE_LAST => 'livestream_gv01',
        ])->post('http://' . self::EXAM_HOST . '/dang-ky', [
            'ho_ten' => 'Nguyen Van A',
            'email' => 'hv.a@example.com',
            'phone' => '0900000001',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect();
        $lead = DB::table('table_center_leads')->where('email', 'hv.a@example.com')->first();
        self::assertNotNull($lead);
        self::assertSame('marketing', $lead->first_ref_code);
        self::assertSame('livestream_gv01', $lead->last_ref_code);
    }

    /**
     * Attribute registrations without a tracking link to direct.
     *
     * @return void
     */
    public function testRegistrationWithoutReferralIsDirect(): void
    {
        $this->post('http://' . self::EXAM_HOST . '/dang-ky', [
            'ho_ten' => 'Nguyen Van B',
            'email' => 'hv.b@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertRedirect();

        $lead = DB::table('table_center_leads')->where('email', 'hv.b@example.com')->first();
        self::assertSame('direct', $lead->first_ref_code);
        self::assertSame('direct', $lead->last_ref_code);
    }

    /**
     * Attribute a guest exam start to the new lead and its attempt.
     *
     * @return void
     */
    public function testGuestExamStartAttributesLeadAndAttempt(): void
    {
        $this->mockExamEngine();
        $handler = app(PublicExamHandler::class);

        $result = $handler->registerGuestAndStart(
            5,
            ['ho_ten' => 'Khach Thi', 'email' => 'guest@example.com', 'phone' => '0911111111'],
            $this->requestWithReferral('marketing', 'livestream_gv01')
        );

        $lead = DB::table('table_center_leads')->find($result['participant']['lead_id']);
        $attempt = DB::table('table_center_exam_attempt')->find($result['attempt']['id']);

        self::assertSame('public_exam', $lead->nguon);
        self::assertSame(['marketing', 'livestream_gv01'], [$lead->first_ref_code, $lead->last_ref_code]);
        self::assertSame(['marketing', 'livestream_gv01'], [$attempt->first_ref_code, $attempt->last_ref_code]);
    }

    /**
     * Keep an existing lead's attribution while tagging the new attempt.
     *
     * @return void
     */
    public function testReturningGuestKeepsLeadAttribution(): void
    {
        $this->mockExamEngine();
        $handler = app(PublicExamHandler::class);
        $guest = ['ho_ten' => 'Khach Thi', 'email' => 'guest@example.com', 'phone' => '0911111111'];

        $first = $handler->registerGuestAndStart(5, $guest, $this->requestWithReferral('marketing', 'marketing'));
        $second = $handler->registerGuestAndStart(5, $guest, $this->requestWithReferral('marketing', 'livestream_gv01'));

        self::assertSame($first['participant']['lead_id'], $second['participant']['lead_id']);
        self::assertSame('marketing', DB::table('table_center_leads')->value('last_ref_code'));
        self::assertSame('livestream_gv01', DB::table('table_center_exam_attempt')->where('id', $second['attempt']['id'])->value('last_ref_code'));
    }

    /**
     * Do not touch attribution for API callers that pass no request.
     *
     * @return void
     */
    public function testGuestStartWithoutRequestLeavesAttributionEmpty(): void
    {
        $this->mockExamEngine();

        $result = app(PublicExamHandler::class)->registerGuestAndStart(
            5,
            ['ho_ten' => 'App User', 'email' => 'app@example.com', 'phone' => '0922222222']
        );

        self::assertNull(DB::table('table_center_leads')->where('id', $result['participant']['lead_id'])->value('first_ref_code'));
        self::assertNull(DB::table('table_center_exam_attempt')->where('id', $result['attempt']['id'])->value('last_ref_code'));
    }

    /**
     * Tag a student attempt once and keep it when the attempt is resumed.
     *
     * @return void
     */
    public function testStudentAttemptAttributionIsSetOnce(): void
    {
        $attemptId = $this->insertAttempt(['masv' => 'SV001', 'status' => 'in_progress']);
        $handler = app(PublicExamHandler::class);

        $handler->attributeAttemptReferral($attemptId, $this->requestWithReferral('system_old', 'marketing'));
        $handler->attributeAttemptReferral($attemptId, $this->requestWithReferral('livestream_gv01', 'livestream_gv01'));

        $attempt = DB::table('table_center_exam_attempt')->find($attemptId);
        self::assertSame(['system_old', 'marketing'], [$attempt->first_ref_code, $attempt->last_ref_code]);
    }

    /**
     * Create a referral source through the admin route and flash the share panel.
     *
     * @return void
     */
    public function testAdminCanCreateSource(): void
    {
        $response = $this->asAdmin()->post(self::ADMIN_PATH, [
            'code' => '  Edura_HaNoi ',
            'name' => 'Edura Hà Nội',
            'source_type' => CenterReferralConstants::TYPE_SCHOOL,
            'center_name' => 'Edura Hà Nội',
            'is_active' => '1',
        ]);

        $source = DB::table('table_center_referral_source')->where('code', 'edura_hanoi')->first();
        $response->assertRedirect(route('ad.center.referral.index'));
        $response->assertSessionHas(CenterReferralConstants::CREATED_FLASH_KEY, (int)$source->id);
        self::assertSame(1, (int)$source->is_active);
        self::assertTrue(app(CenterReferralTrackingService::class)->isActiveCode('edura_hanoi'));
    }

    /**
     * Reject duplicate, reserved, malformed and incomplete source input.
     *
     * @return void
     */
    public function testAdminCreateValidation(): void
    {
        $cases = [
            ['code' => 'MARKETING', 'name' => 'Trùng mã'],
            ['code' => 'direct', 'name' => 'Mã dành riêng'],
            ['code' => 'có dấu', 'name' => 'Sai định dạng'],
            ['code' => 'missing_name', 'name' => ''],
            ['code' => 'bad_type', 'name' => 'Sai loại', 'source_type' => 'hacker'],
        ];

        foreach ($cases as $input) {
            $this->asAdmin()
                ->from(self::ADMIN_PATH)
                ->post(self::ADMIN_PATH, $input + ['source_type' => CenterReferralConstants::TYPE_MARKETING])
                ->assertRedirect(self::ADMIN_PATH)
                ->assertSessionHasErrors();
        }

        self::assertSame(3, DB::table('table_center_referral_source')->count());
    }

    /**
     * Update source details without allowing the code to change.
     *
     * @return void
     */
    public function testAdminUpdateKeepsCode(): void
    {
        $id = (int)DB::table('table_center_referral_source')->where('code', 'marketing')->value('id');

        $this->asAdmin()->post(self::ADMIN_PATH . '/' . $id, [
            'code' => 'hijacked',
            'name' => 'Marketing Facebook',
            'source_type' => CenterReferralConstants::TYPE_MARKETING,
            'owner_name' => 'Team MKT',
        ])->assertRedirect();

        $source = DB::table('table_center_referral_source')->find($id);
        self::assertSame('marketing', $source->code);
        self::assertSame('Marketing Facebook', $source->name);
        self::assertSame('Team MKT', $source->owner_name);
        self::assertSame(0, (int)$source->is_active);
        $this->asAdmin()->post(self::ADMIN_PATH . '/999999', ['name' => 'x', 'source_type' => 'other'])->assertNotFound();
    }

    /**
     * Toggle a source and refresh the cached active code list.
     *
     * @return void
     */
    public function testAdminToggleClearsActiveCodeCache(): void
    {
        $service = app(CenterReferralTrackingService::class);
        $id = (int)DB::table('table_center_referral_source')->where('code', 'marketing')->value('id');
        self::assertTrue($service->isActiveCode('marketing'));

        $this->asAdmin()->post(self::ADMIN_PATH . '/' . $id . '/toggle')->assertRedirect();
        self::assertFalse($service->isActiveCode('marketing'));
        $this->get($this->examUrl('?ref=marketing'))->assertCookieMissing(CenterReferralConstants::COOKIE_LAST);

        $this->asAdmin()->post(self::ADMIN_PATH . '/' . $id . '/toggle')->assertRedirect();
        self::assertTrue($service->isActiveCode('marketing'));
    }

    /**
     * Report code availability for the create form.
     *
     * @return void
     */
    public function testAdminCheckCode(): void
    {
        $check = fn (string $code) => $this->asAdmin()->getJson(self::ADMIN_PATH . '/check-code?code=' . urlencode($code))->json();

        self::assertTrue($check('new_code')['available']);
        self::assertFalse($check('Marketing')['available']);
        self::assertFalse($check('direct')['available']);
        self::assertFalse($check('có dấu')['available']);
        self::assertFalse($check('')['available']);
    }

    /**
     * Serve a scannable SVG QR code for a source.
     *
     * @return void
     */
    public function testAdminQrCode(): void
    {
        $id = (int)DB::table('table_center_referral_source')->where('code', 'livestream_gv01')->value('id');

        $response = $this->asAdmin()->get(self::ADMIN_PATH . '/' . $id . '/qr?download=1');

        $response->assertOk();
        $response->assertHeader('Content-Type', 'image/svg+xml');
        $response->assertHeader('Content-Disposition', 'attachment; filename="qr-livestream_gv01.svg"');
        self::assertStringStartsWith('<svg', $response->getContent());
        self::assertStringContainsString('<path fill="#0f172a" d="M', $response->getContent());
        $this->asAdmin()->get(self::ADMIN_PATH . '/999999/qr')->assertNotFound();
    }

    /**
     * Block referral admin routes for anonymous users.
     *
     * @return void
     */
    public function testAdminRoutesRequireAuthentication(): void
    {
        $this->get(self::ADMIN_PATH)->assertRedirect('/admincp');
        $this->post(self::ADMIN_PATH, ['code' => 'x', 'name' => 'x', 'source_type' => 'other'])->assertRedirect('/admincp');
        self::assertSame(3, DB::table('table_center_referral_source')->count());
    }

    /**
     * Count unique students separately from attempts per last-touch source.
     *
     * @return void
     */
    public function testStatsUseLastTouchWithoutDoubleCounting(): void
    {
        $this->seedStatsData();

        $rows = $this->statsRows([]);

        self::assertSame(
            ['visits' => 4, 'unique_visitors' => 2, 'registered' => 1, 'students_started' => 1, 'attempts_started' => 2, 'students_completed' => 1, 'attempts_completed' => 1, 'conversion_rate' => 50.0],
            $this->pickStats($rows['marketing'])
        );
        self::assertSame(
            ['visits' => 1, 'unique_visitors' => 1, 'registered' => 1, 'students_started' => 1, 'attempts_started' => 1, 'students_completed' => 1, 'attempts_completed' => 1, 'conversion_rate' => 100.0],
            $this->pickStats($rows['livestream_gv01'])
        );
        self::assertSame(1, $rows['direct']['students_started']);
        self::assertNull($rows['direct']['conversion_rate']);
        self::assertSame(0, $rows['system']['students_started']);
        self::assertFalse($rows['system']['is_active']);
    }

    /**
     * Credit the first-touch source when requested.
     *
     * @return void
     */
    public function testStatsFirstTouchModel(): void
    {
        $this->seedStatsData();

        $rows = $this->statsRows(['model' => CenterReferralConstants::MODEL_FIRST]);

        self::assertSame(2, $rows['marketing']['registered']);
        self::assertSame(2, $rows['marketing']['students_started']);
        self::assertSame(3, $rows['marketing']['attempts_started']);
        self::assertSame(2, $rows['marketing']['students_completed']);
        self::assertSame(0, $rows['livestream_gv01']['students_started']);
    }

    /**
     * Apply date range and source-level filters to statistics.
     *
     * @return void
     */
    public function testStatsFilters(): void
    {
        $this->seedStatsData();

        self::assertSame(3, $this->statsRows(['range' => '30'])['marketing']['visits']);
        self::assertSame(['livestream_gv01'], array_keys($this->statsRows(['source_type' => CenterReferralConstants::TYPE_TEACHER])));
        self::assertSame(['livestream_gv01'], array_keys($this->statsRows(['owner_name' => 'Cô Lan Anh'])));
        self::assertSame(['direct'], array_keys($this->statsRows(['code' => 'direct'])));

        $emptyRange = $this->statsRows(['date_from' => '2020-01-01', 'date_to' => '2020-01-31']);
        self::assertSame(['livestream_gv01', 'marketing', 'system'], array_keys($emptyRange));
        self::assertSame(0, array_sum(array_column($emptyRange, 'visits')) + array_sum(array_column($emptyRange, 'students_started')));
    }

    /**
     * Exclude direct traffic from the tracked-link headline KPIs.
     *
     * @return void
     */
    public function testSummaryExcludesDirectTraffic(): void
    {
        $this->seedStatsData();

        $summary = $this->indexData([])['summary'];

        self::assertSame(5, $summary['visits']);
        self::assertSame(2, $summary['students_started']);
        self::assertSame(1, $summary['direct_students_started']);
        self::assertSame(66.7, $summary['conversion_rate']);
    }

    /**
     * Export statistics as a UTF-8 CSV file.
     *
     * @return void
     */
    public function testStatsCsvExport(): void
    {
        $this->seedStatsData();

        $response = $this->asAdmin()->get(self::ADMIN_PATH . '/export?model=last');
        $csv = $response->streamedContent();

        $response->assertOk();
        self::assertStringStartsWith("\xEF\xBB\xBF", $csv);
        self::assertStringContainsString('marketing,Marketing,Marketing', $csv);
        self::assertSame(5, count(array_filter(explode("\n", trim($csv)))));
    }

    /**
     * Render both admin tabs with real data and the share panel.
     *
     * @return void
     */
    public function testAdminViewRenders(): void
    {
        $this->seedStatsData();
        $this->useBareAdminLayout();

        $id = (int)DB::table('table_center_referral_source')->where('code', 'livestream_gv01')->value('id');
        $sourcesHtml = $this->asAdmin()
            ->withSession([CenterReferralConstants::CREATED_FLASH_KEY => $id])
            ->get(self::ADMIN_PATH)
            ->assertOk()
            ->getContent();

        self::assertStringContainsString('https://' . self::EXAM_HOST . '/?ref=livestream_gv01', $sourcesHtml);
        self::assertStringContainsString('rf-share-open', $sourcesHtml);
        self::assertStringContainsString('"code":"livestream_gv01"', $sourcesHtml);

        $statsHtml = $this->asAdmin()->get(self::ADMIN_PATH . '?tab=stats&range=30')->assertOk()->getContent();
        self::assertStringContainsString('Báo cáo hiệu quả', $statsHtml);
        self::assertStringContainsString('<span class="rf-cvr">50%</span>', $statsHtml);

        $this->asAdmin()->get(self::ADMIN_PATH . '?q=khong-ton-tai')->assertOk()->assertSee('Không tìm thấy link phù hợp');
    }

    /**
     * Create the legacy tables touched by referral tracking.
     *
     * @return void
     */
    private function createLegacySchema(): void
    {
        Schema::create('table_options', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('function')->nullable();
            $table->string('value1')->nullable();
            $table->string('value2')->nullable();
        });

        Schema::create('table_center_leads', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('ho_ten')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('password')->nullable();
            $table->string('nguon')->nullable();
            $table->string('trang_thai')->nullable();
            $table->string('verification_token')->nullable();
            $table->string('converted_to_masv')->nullable();
            $table->timestamps();
        });

        Schema::create('table_center_exam_attempt', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('exam_id')->default(5);
            $table->string('participant_type', 20)->default('student');
            $table->string('masv', 20)->nullable();
            $table->unsignedInteger('lead_id')->nullable();
            $table->string('guest_access_token', 64)->nullable();
            $table->string('status', 20)->default('in_progress');
            $table->timestamp('started_at')->nullable();
            $table->timestamps();
        });

        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('masv')->nullable();
            $table->string('email')->nullable();
            $table->string('dienthoai')->nullable();
        });

        Schema::create('table_center_phong_dt', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('ho_ten')->nullable();
            $table->string('email')->nullable();
            $table->integer('trang_thai')->default(1);
            $table->string('role')->nullable();
        });

        Schema::create('table_user_permissions', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('email')->nullable();
            $table->integer('is_active')->default(1);
            $table->integer('id_gv')->nullable();
            $table->string('login_role')->nullable();
            $table->string('redirect_route')->nullable();
        });
    }

    /**
     * Seed the referral sources used across tests.
     *
     * @return void
     */
    private function seedSources(): void
    {
        $now = now();

        DB::table('table_center_referral_source')->insert([
            ['code' => 'marketing', 'name' => 'Marketing', 'source_type' => 'marketing', 'center_name' => 'Edura Hà Nội', 'owner_name' => null, 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'livestream_gv01', 'name' => 'Livestream cô Lan Anh', 'source_type' => 'teacher', 'center_name' => 'Edura Đà Nẵng', 'owner_name' => 'Cô Lan Anh', 'is_active' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'system', 'name' => 'Học viên hệ thống', 'source_type' => 'system', 'center_name' => null, 'owner_name' => null, 'is_active' => 0, 'created_at' => $now, 'updated_at' => $now],
        ]);
    }

    /**
     * Seed visits, leads and attempts for statistics tests.
     *
     * @return void
     */
    private function seedStatsData(): void
    {
        $now = now();
        $old = now()->subDays(40);

        DB::table('table_center_referral_visit')->insert([
            ['ref_code' => 'marketing', 'visitor_id' => 'visitor-1-aaaaaaaaaaaa', 'created_at' => $now],
            ['ref_code' => 'marketing', 'visitor_id' => 'visitor-1-aaaaaaaaaaaa', 'created_at' => $now],
            ['ref_code' => 'marketing', 'visitor_id' => 'visitor-2-aaaaaaaaaaaa', 'created_at' => $now],
            ['ref_code' => 'marketing', 'visitor_id' => 'visitor-1-aaaaaaaaaaaa', 'created_at' => $old],
            ['ref_code' => 'livestream_gv01', 'visitor_id' => 'visitor-3-aaaaaaaaaaaa', 'created_at' => $now],
        ]);

        $leadA = (int)DB::table('table_center_leads')->insertGetId(['email' => 'a@example.com', 'first_ref_code' => 'marketing', 'last_ref_code' => 'livestream_gv01', 'created_at' => $now]);
        DB::table('table_center_leads')->insert([
            ['email' => 'b@example.com', 'first_ref_code' => 'marketing', 'last_ref_code' => 'marketing', 'created_at' => $now],
            ['email' => 'c@example.com', 'first_ref_code' => 'direct', 'last_ref_code' => 'direct', 'created_at' => $now],
            ['email' => 'old@example.com', 'first_ref_code' => null, 'last_ref_code' => null, 'created_at' => $old],
        ]);

        $this->insertAttempt(['masv' => 'SV001', 'status' => 'submitted', 'first_ref_code' => 'marketing', 'last_ref_code' => 'marketing']);
        $this->insertAttempt(['masv' => 'SV001', 'status' => 'in_progress', 'first_ref_code' => 'marketing', 'last_ref_code' => 'marketing']);
        $this->insertAttempt(['lead_id' => $leadA, 'participant_type' => 'guest', 'status' => 'graded', 'first_ref_code' => 'marketing', 'last_ref_code' => 'livestream_gv01']);
        $this->insertAttempt(['masv' => 'SV002', 'status' => 'submitted', 'first_ref_code' => 'direct', 'last_ref_code' => 'direct']);
        $this->insertAttempt(['masv' => 'SV003', 'status' => 'submitted']);
    }

    /**
     * Insert one exam attempt row.
     *
     * @param array $data
     *
     * @return int
     */
    private function insertAttempt(array $data): int
    {
        return (int)DB::table('table_center_exam_attempt')->insertGetId($data + [
            'exam_id' => 5,
            'started_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Mock the exam engine so guest starts only create attempt rows.
     *
     * @return void
     */
    private function mockExamEngine(): void
    {
        $this->mock(KiemTraCuoiHocPhanHandler::class, function (MockInterface $mock): void {
            $mock->shouldReceive('getById')->andReturn((object)[
                'id' => 5,
                'title' => 'JLPT N3 thi thử',
                'description' => null,
                'status' => 'published',
                'audience_mode' => 'guest_allowed',
                'start_time' => null,
                'end_time' => null,
                'max_attempts' => 0,
                'duration_minutes' => 60,
                'pass_score' => 50,
            ]);
            $mock->shouldReceive('startGuestAttempt')->andReturnUsing(fn (int $examId, int $leadId, string $token) => $this->insertAttempt([
                'exam_id' => $examId,
                'lead_id' => $leadId,
                'participant_type' => 'guest',
                'guest_access_token' => $token,
            ]));
            $mock->shouldReceive('getGuestAttemptById')->andReturnUsing(fn (int $attemptId) => DB::table('table_center_exam_attempt')->find($attemptId));
            $mock->shouldReceive('getQuestions')->andReturn(collect());
            $mock->shouldReceive('extractAttemptAnswers')->andReturn([]);
        });
    }

    /**
     * Build a request carrying decrypted referral cookies.
     *
     * @param string $first
     * @param string $last
     *
     * @return Request
     */
    private function requestWithReferral(string $first, string $last): Request
    {
        return Request::create('/', 'POST', [], [
            CenterReferralConstants::COOKIE_FIRST => $first,
            CenterReferralConstants::COOKIE_LAST => $last,
        ]);
    }

    /**
     * Authenticate as a legacy center admin.
     *
     * @return static
     */
    private function asAdmin(): static
    {
        return $this->withSession(['email' => 'admin@example.com', 'emailadmin' => 'admin@example.com']);
    }

    /**
     * Build an exam-site URL for the probe route.
     *
     * @param string $query
     *
     * @return string
     */
    private function examUrl(string $query): string
    {
        return 'http://' . self::EXAM_HOST . self::PROBE_PATH . $query;
    }

    /**
     * Get the referral index view data for given query filters.
     *
     * @param array $query
     *
     * @return array
     */
    private function indexData(array $query): array
    {
        return app(CenterReferralHandler::class)
            ->indexResponse(Request::create('/', 'GET', $query + ['tab' => CenterReferralConstants::TAB_STATS]))
            ->getData();
    }

    /**
     * Get statistics rows keyed by referral code.
     *
     * @param array $query
     *
     * @return array
     */
    private function statsRows(array $query): array
    {
        return array_column($this->indexData($query)['stats']['rows'], null, 'code');
    }

    /**
     * Pick comparable metric fields from a statistics row.
     *
     * @param array $row
     *
     * @return array
     */
    private function pickStats(array $row): array
    {
        return array_intersect_key($row, array_flip([
            'visits', 'unique_visitors', 'registered', 'students_started',
            'attempts_started', 'students_completed', 'attempts_completed', 'conversion_rate',
        ]));
    }

    /**
     * Replace the admin master layout with a bare one for rendering tests.
     *
     * @return void
     */
    private function useBareAdminLayout(): void
    {
        $directory = $this->viewDirectory . '/layouts/trungtam';

        if (!is_dir($directory)) {
            mkdir($directory, 0777, true);
        }

        file_put_contents($directory . '/center_admin_master.blade.php', "<html><body>@yield('content')</body></html>");
        View::getFinder()->prependLocation(dirname($directory));
        View::getFinder()->flush();
        Event::forget('composing: trungtam.center_admin_master');
        Event::forget('creating: trungtam.center_admin_master');
    }
}
