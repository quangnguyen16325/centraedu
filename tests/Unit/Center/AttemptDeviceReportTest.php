<?php

namespace Tests\Unit\Center;

use App\Constants\BaoCaoConstants;
use App\Constants\KiemTraCuoiHocPhanConstants;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\TrungTam\CenterReferralHandler;
use App\Services\Center\CenterDeviceDetectionService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;
use Throwable;

class AttemptDeviceReportTest extends TestCase
{
    private const IPHONE_ZALO = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_4_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Zalo iOS/546 ZaloTheme/light ZaloLanguage/vn';
    private const ANDROID_CHROME = 'Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Mobile Safari/537.36';
    private const WINDOWS_CHROME = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36';

    private object $migration;

    private CenterDeviceDetectionService $deviceService;

    /**
     * Create the exam, lead and attempt tables, then add device columns with the real migration.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        config()->set('view.compiled', sys_get_temp_dir());
        DB::purge('sqlite');
        Cache::flush();

        Schema::create('table_center_category', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('loai')->nullable();
            $table->string('slug')->nullable();
            $table->string('ten');
        });
        Schema::create('table_center_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->string('ten_lop')->nullable();
            $table->string('ma_lop')->nullable();
        });
        Schema::create('table_center_exam', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('exam_kind')->nullable();
            $table->string('title');
            $table->decimal('total_score')->nullable();
            $table->decimal('pass_points')->nullable();
            $table->decimal('pass_score')->nullable();
            $table->string('language_code')->nullable();
            $table->string('framework_code')->nullable();
            $table->string('level_code')->nullable();
            $table->text('config_json')->nullable();
            $table->string('question_generation_mode')->default('fixed');
        });
        Schema::create('table_center_exam_attempt', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('participant_type')->nullable();
            $table->string('site_code', 20)->nullable();
            $table->string('masv')->nullable();
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->string('guest_access_token')->nullable();
            $table->longText('answers')->nullable();
            $table->longText('manual_grades')->nullable();
            $table->decimal('score')->nullable();
            $table->decimal('mc_score_earned')->nullable();
            $table->decimal('essay_score_earned')->nullable();
            $table->integer('correct_count')->default(0);
            $table->integer('total_questions')->default(0);
            $table->string('status');
            $table->string('grading_status')->nullable();
            $table->dateTime('started_at')->nullable();
            $table->timestamps();
        });
        Schema::create('table_center_leads', function (Blueprint $table): void {
            $table->id();
            $table->string('ho_ten');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('nguon')->nullable();
            $table->string('trang_thai')->nullable();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
            $table->text('utm_landing_url')->nullable();
            $table->string('converted_to_masv')->nullable();
            $table->dateTime('last_registered_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('table_center_referral_links', function (Blueprint $table): void {
            $table->id();
            $table->string('utm_medium');
        });

        $this->migration = require database_path('migrations/2026_11_09_100000_add_device_columns_to_center_exam_attempt.php');
        $this->migration->up();
        $this->deviceService = new CenterDeviceDetectionService();

        DB::table('table_center_category')->insert([
            ['id' => 1, 'parent_id' => null, 'loai' => null, 'slug' => KiemTraCuoiHocPhanConstants::EXAM_ROUND_CATEGORY_SLUG, 'ten' => 'Đợt thi'],
            ['id' => 2, 'parent_id' => 1, 'loai' => 'de_thi', 'slug' => 'dot-1', 'ten' => 'Đợt 1'],
        ]);
        DB::table('table_center_exam')->insert([
            'id' => 10,
            'category_id' => 2,
            'exam_kind' => BaoCaoConstants::EXAM_KIND_MOCK_TEST,
            'title' => 'JLPT N5',
            'level_code' => 'N5',
        ]);
    }

    /**
     * Store the device on new guest and student attempts.
     *
     * @return void
     */
    public function testNewAttemptsStoreDevice(): void
    {
        $handler = app(KiemTraCuoiHocPhanHandler::class);

        $guestAttemptId = $handler->startGuestAttempt(10, 5, 'token', $this->deviceService->detect(self::IPHONE_ZALO));
        $studentAttemptId = $handler->startAttempt(10, 'SV01', null, $this->deviceService->detect(self::WINDOWS_CHROME));

        $guest = DB::table('table_center_exam_attempt')->find($guestAttemptId);
        $student = DB::table('table_center_exam_attempt')->find($studentAttemptId);

        $this->assertSame(['mobile', 'iOS', 'Zalo', self::IPHONE_ZALO], [$guest->device_type, $guest->os_name, $guest->browser_name, $guest->user_agent]);
        $this->assertSame(['desktop', 'Windows', 'Chrome'], [$student->device_type, $student->os_name, $student->browser_name]);
    }

    /**
     * Keep a resumed attempt on the device it was started from.
     *
     * @return void
     */
    public function testResumedAttemptKeepsOriginalDevice(): void
    {
        $handler = app(KiemTraCuoiHocPhanHandler::class);

        $attemptId = $handler->startGuestAttempt(10, 5, 'token', $this->deviceService->detect(self::IPHONE_ZALO));
        $resumedId = $handler->startGuestAttempt(10, 5, 'token-2', $this->deviceService->detect(self::WINDOWS_CHROME));

        $this->assertSame($attemptId, $resumedId);
        $this->assertSame('mobile', DB::table('table_center_exam_attempt')->where('id', $attemptId)->value('device_type'));
    }

    /**
     * Start exams normally while the deploy has not run the migration yet.
     *
     * @return void
     */
    public function testAttemptStartsBeforeMigrationRuns(): void
    {
        $this->migration->down();
        Cache::flush();

        $attemptId = app(KiemTraCuoiHocPhanHandler::class)->startGuestAttempt(10, 5, 'token', $this->deviceService->detect(self::IPHONE_ZALO));

        $this->assertTrue(DB::table('table_center_exam_attempt')->where('id', $attemptId)->exists());
        $this->assertFalse(Schema::hasColumn('table_center_exam_attempt', 'device_type'));
    }

    /**
     * Group the source report by device and show devices in both tables.
     *
     * @return void
     */
    public function testReportGroupsByDeviceAndListsLatestDevice(): void
    {
        DB::table('table_center_leads')->insert([
            ['id' => 1, 'ho_ten' => 'An', 'email' => 'an@example.com', 'trang_thai' => 'new', 'created_at' => now()->subDays(5)],
            ['id' => 2, 'ho_ten' => 'Bình', 'email' => 'binh@example.com', 'trang_thai' => 'new', 'created_at' => now()->subDays(5)],
            ['id' => 3, 'ho_ten' => 'Chi', 'email' => 'chi@example.com', 'trang_thai' => 'new', 'created_at' => now()->subDays(5)],
        ]);
        $this->insertAttempt(1, now()->subDays(3)->toDateTimeString(), self::IPHONE_ZALO);
        $this->insertAttempt(2, now()->subDays(2)->toDateTimeString(), self::WINDOWS_CHROME);
        $this->insertAttempt(2, now()->subDay()->toDateTimeString(), self::ANDROID_CHROME);
        $this->insertAttempt(3, now()->subDays(4)->toDateTimeString(), null);

        $handler = app(CenterReferralHandler::class);
        $report = $handler->indexResponse(Request::create('/', 'GET', ['tab' => 'report', 'group_by' => 'device_type']))->getData();
        $rows = collect($report['rows']->items())->mapWithKeys(fn (array $row): array => [$row['label'] => $row['participants']]);

        $this->assertSame(['Điện thoại' => 2, 'Chưa ghi nhận' => 1, 'Máy tính' => 1], $rows->all());
        $this->assertSame(3, $report['totals']['participants']);
        $this->assertSame('Tổng nhóm', $report['rows']->items()[0]['summary_label']);

        $details = $handler->indexResponse(Request::create('/', 'GET', ['tab' => 'report', 'group_by' => 'device_type', 'detail_group' => 'source:mobile']))->getData()['details'];
        $devices = collect($details->items())->mapWithKeys(fn (array $detail): array => [$detail['name'] => $detail['device']]);

        $this->assertSame(['An' => 'Điện thoại · iOS · Zalo', 'Bình' => 'Điện thoại · Android · Chrome'], $devices->sortKeys()->all());

        $leads = $handler->indexResponse(Request::create('/', 'GET'))->getData()['leads'];
        $leadDevices = collect($leads->items())->mapWithKeys(fn (array $lead): array => [$lead['ho_ten'] => $lead['device']]);

        $this->assertSame(['An' => 'Điện thoại · iOS · Zalo', 'Bình' => 'Điện thoại · Android · Chrome', 'Chi' => ''], $leadDevices->sortKeys()->all());
    }

    /**
     * Export device columns in the report workbook and the lead CSV.
     *
     * @return void
     */
    public function testExportsIncludeDeviceColumns(): void
    {
        DB::table('table_center_leads')->insert(['id' => 1, 'ho_ten' => 'An', 'email' => 'an@example.com', 'trang_thai' => 'new', 'created_at' => now()->subDays(5)]);
        $this->insertAttempt(1, now()->subDay()->toDateTimeString(), self::IPHONE_ZALO);
        $handler = app(CenterReferralHandler::class);

        ob_start();
        try {
            $handler->exportReportResponse(Request::create('/', 'GET', ['group_by' => 'device_type']))->sendContent();
            $workbookContents = (string)ob_get_clean();
        } catch (Throwable $e) {
            ob_end_clean();

            throw $e;
        }
        $workbookPath = tempnam(sys_get_temp_dir(), 'referral');
        file_put_contents($workbookPath, $workbookContents);
        $book = IOFactory::createReader('Xlsx')->load($workbookPath);
        unlink($workbookPath);
        $detailSheet = $book->getSheet(1);

        $this->assertSame('Điện thoại', $book->getSheet(0)->getCell('A5')->getValue());
        $this->assertSame(['Thiết bị', 'Hệ điều hành', 'Trình duyệt'], [$detailSheet->getCell('N1')->getValue(), $detailSheet->getCell('O1')->getValue(), $detailSheet->getCell('P1')->getValue()]);
        $this->assertSame(['Điện thoại', 'iOS', 'Zalo'], [$detailSheet->getCell('N2')->getValue(), $detailSheet->getCell('O2')->getValue(), $detailSheet->getCell('P2')->getValue()]);
        $this->assertSame('A1:S2', $detailSheet->getAutoFilter()->getRange());

        ob_start();
        $handler->exportResponse(Request::create('/', 'GET'))->sendContent();
        $csv = array_map('str_getcsv', explode("\n", trim(ob_get_clean())));

        $this->assertSame(['Thiết bị', 'Hệ điều hành', 'Trình duyệt'], array_slice($csv[0], -3));
        $this->assertSame(['Điện thoại', 'iOS', 'Zalo'], array_slice($csv[1], -3));
    }

    /**
     * Insert one in-progress mock-test attempt for a lead.
     *
     * @param int $leadId
     * @param string $startedAt
     * @param string|null $userAgent
     *
     * @return void
     */
    private function insertAttempt(int $leadId, string $startedAt, ?string $userAgent): void
    {
        DB::table('table_center_exam_attempt')->insert(array_merge([
            'exam_id' => 10,
            'participant_type' => 'guest',
            'lead_id' => $leadId,
            'answers' => '[]',
            'status' => 'in_progress',
            'started_at' => $startedAt,
            'created_at' => $startedAt,
            'updated_at' => $startedAt,
        ], $this->deviceService->detect($userAgent)));
    }
}
