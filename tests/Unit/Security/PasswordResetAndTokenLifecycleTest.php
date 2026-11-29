<?php

namespace Tests\Unit\Security;

use App\Constants\MobilePasswordResetConstants;
use App\Entity\AppTeacher;
use App\Entity\AppUser;
use App\Handler\Api\AuthHandler;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Repository\Api\AuthApiRepository;
use App\Repository\Api\MobilePasswordResetRepository;
use App\Repository\Center\CenterLeadRepository;
use App\Repository\Center\CenterReferralRepository;
use App\Repository\Center\PlacementTestRepository;
use App\Services\Api\MobilePasswordResetService;
use App\Services\AppleTokenVerifier;
use App\Services\Center\CenterDeviceDetectionService;
use App\Services\Center\CenterExamPublicationService;
use App\Services\Center\CenterReferralTrackingService;
use App\Services\Center\ExamResultEmailService;
use App\Services\Center\ExamResultPresentationService;
use App\Services\GoogleTokenVerifier;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\PersonalAccessToken;
use Mockery;
use Tests\TestCase;

class PasswordResetAndTokenLifecycleTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'sanctum.expiration' => 43200,
        ]);
        DB::purge('sqlite');

        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('masv')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->integer('is_center')->default(1);
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('table_center_leads', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('email')->nullable();
            $table->string('password')->nullable();
        });

        Schema::create('table_giangvien', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('ma_gv')->nullable();
            $table->string('email')->nullable();
            $table->string('password')->nullable();
            $table->integer('is_center')->default(1);
            $table->timestamp('deleted_at')->nullable();
        });

        Schema::create('personal_access_tokens', function (Blueprint $table): void {
            $table->bigIncrements('id');
            $table->string('tokenable_type');
            $table->unsignedBigInteger('tokenable_id');
            $table->string('name');
            $table->string('token', 64)->unique();
            $table->text('abilities')->nullable();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create(MobilePasswordResetConstants::CHALLENGES, function (Blueprint $table): void {
            $table->string('email_key')->primary();
            $table->string('request_id')->nullable();
            $table->string('token')->nullable();
            $table->unsignedInteger('failures')->default(0);
            $table->timestamp('created_at')->nullable();
        });
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testUpdateUserPasswordRevokesAllExistingSanctumTokensForStudentsAndTeachers(): void
    {
        $studentId = DB::table('table_sinhvien')->insertGetId([
            'masv' => 'SV100',
            'email' => 'dual@example.com',
            'password' => Hash::make('old-pass'),
            'is_center' => 1,
        ]);

        $teacherId = DB::table('table_giangvien')->insertGetId([
            'ma_gv' => 'GV100',
            'email' => 'dual@example.com',
            'password' => Hash::make('old-pass'),
            'is_center' => 1,
        ]);

        $otherStudentId = DB::table('table_sinhvien')->insertGetId([
            'masv' => 'SV200',
            'email' => 'other@example.com',
            'password' => Hash::make('keep-pass'),
            'is_center' => 1,
        ]);

        DB::table('personal_access_tokens')->insert([
            [
                'tokenable_type' => AppUser::class,
                'tokenable_id' => $studentId,
                'name' => 'mobile-1',
                'token' => hash('sha256', 'tok-student-1'),
                'abilities' => json_encode(['role:student']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tokenable_type' => AppTeacher::class,
                'tokenable_id' => $teacherId,
                'name' => 'mobile-teacher',
                'token' => hash('sha256', 'tok-teacher-1'),
                'abilities' => json_encode(['role:teacher']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'tokenable_type' => AppUser::class,
                'tokenable_id' => $otherStudentId,
                'name' => 'other-device',
                'token' => hash('sha256', 'tok-other-1'),
                'abilities' => json_encode(['role:student']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $repo = new AuthApiRepository();
        $repo->updateUserPassword('dual@example.com', Hash::make('new-secret-pass'));

        $this->assertSame(0, DB::table('personal_access_tokens')->where('tokenable_id', $studentId)->where('tokenable_type', AppUser::class)->count());
        $this->assertSame(0, DB::table('personal_access_tokens')->where('tokenable_id', $teacherId)->where('tokenable_type', AppTeacher::class)->count());
        $this->assertSame(1, DB::table('personal_access_tokens')->where('tokenable_id', $otherStudentId)->where('tokenable_type', AppUser::class)->count());
    }

    public function testDeleteAccountEnforcesPasswordCheckForTeachersAsWellAsStudents(): void
    {
        $authRepo = Mockery::mock(AuthApiRepository::class);
        $authRepo->shouldNotReceive('softDeleteUserAccount');

        $handler = new AuthHandler(
            Mockery::mock(CenterLeadRepository::class),
            Mockery::mock(GoogleTokenVerifier::class),
            Mockery::mock(AppleTokenVerifier::class),
            $authRepo,
            Mockery::mock(MobilePasswordResetService::class)
        );

        $teacherToken = new class {
            public function can(string $ability): bool
            {
                return 'role:teacher' === $ability;
            }
        };

        $teacher = new class($teacherToken) {
            public string $password;

            public function __construct(private readonly object $token)
            {
                $this->password = Hash::make('correct-teacher-pass');
            }

            public function currentAccessToken(): object
            {
                return $this->token;
            }
        };

        $wrongResult = $handler->deleteAccount($teacher, 'wrong-password');
        $this->assertFalse($wrongResult['success']);
        $this->assertSame(422, $wrongResult['code']);

        $authRepoAllow = Mockery::mock(AuthApiRepository::class);
        $authRepoAllow->shouldReceive('softDeleteUserAccount')->once()->with($teacher, 'teacher');

        $handlerAllow = new AuthHandler(
            Mockery::mock(CenterLeadRepository::class),
            Mockery::mock(GoogleTokenVerifier::class),
            Mockery::mock(AppleTokenVerifier::class),
            $authRepoAllow,
            Mockery::mock(MobilePasswordResetService::class)
        );

        $okResult = $handlerAllow->deleteAccount($teacher, 'correct-teacher-pass');
        $this->assertTrue($okResult['success']);
    }

    public function testVerifyOtpRunsDummyHashCheckWhenChallengeMissingOrExpired(): void
    {
        Hash::spy();
        Hash::shouldReceive('check')->twice()->andReturn(false);

        $repo = new MobilePasswordResetRepository(new AuthApiRepository());
        $this->assertFalse($repo->verify('missing@example.com', hash('sha256', 'missing@example.com'), '123456', null));

        DB::table(MobilePasswordResetConstants::CHALLENGES)->insert([
            'email_key' => hash('sha256', 'expired@example.com'),
            'request_id' => 'req-1',
            'token' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
            'failures' => 0,
            'created_at' => now()->subHours(2),
        ]);

        $this->assertFalse($repo->verify('expired@example.com', hash('sha256', 'expired@example.com'), '123456', null));
    }

    public function testPublicExamAndPlacementRejectExpiredTokensAndSoftDeletedStudents(): void
    {
        $activeId = DB::table('table_sinhvien')->insertGetId([
            'masv' => 'SV_ACT',
            'email' => 'active@example.com',
            'password' => Hash::make('pass'),
            'is_center' => 1,
            'deleted_at' => null,
        ]);

        $deletedId = DB::table('table_sinhvien')->insertGetId([
            'masv' => 'SV_DEL',
            'email' => 'deleted@example.com',
            'password' => Hash::make('pass'),
            'is_center' => 1,
            'deleted_at' => now()->subDay(),
        ]);

        $placementRepo = new PlacementTestRepository();
        $this->assertNotNull($placementRepo->findCenterStudentByLogin('active@example.com'));
        $this->assertNull($placementRepo->findCenterStudentByLogin('deleted@example.com'));

        $expiredPlain = 'expired-plain-token';
        $expiredId = DB::table('personal_access_tokens')->insertGetId([
            'tokenable_type' => AppUser::class,
            'tokenable_id' => $activeId,
            'name' => 'expired',
            'token' => hash('sha256', $expiredPlain),
            'abilities' => json_encode(['role:student']),
            'expires_at' => now()->subMinute(),
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ]);

        $stalePlain = 'stale-config-token';
        $staleId = DB::table('personal_access_tokens')->insertGetId([
            'tokenable_type' => AppUser::class,
            'tokenable_id' => $activeId,
            'name' => 'stale',
            'token' => hash('sha256', $stalePlain),
            'abilities' => json_encode(['role:student']),
            'expires_at' => null,
            'created_at' => now()->subDays(45),
            'updated_at' => now()->subDays(45),
        ]);

        $deletedUserPlain = 'deleted-user-token';
        $deletedTokenId = DB::table('personal_access_tokens')->insertGetId([
            'tokenable_type' => AppUser::class,
            'tokenable_id' => $deletedId,
            'name' => 'deleted-user',
            'token' => hash('sha256', $deletedUserPlain),
            'abilities' => json_encode(['role:student']),
            'expires_at' => now()->addHour(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $validPlain = 'valid-user-token';
        $validTokenId = DB::table('personal_access_tokens')->insertGetId([
            'tokenable_type' => AppUser::class,
            'tokenable_id' => $activeId,
            'name' => 'valid',
            'token' => hash('sha256', $validPlain),
            'abilities' => json_encode(['role:student']),
            'expires_at' => now()->addHour(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $publicExamHandler = new PublicExamHandler(
            Mockery::mock(KiemTraCuoiHocPhanHandler::class),
            Mockery::mock(ExamResultEmailService::class),
            Mockery::mock(CenterReferralTrackingService::class),
            Mockery::mock(CenterReferralRepository::class),
            Mockery::mock(ExamResultPresentationService::class),
            Mockery::mock(CenterDeviceDetectionService::class),
            Mockery::mock(CenterExamPublicationService::class)
        );

        session(['is_center_sv' => true, 'masv' => 'SV_DEL']);
        $this->assertNull($publicExamHandler->resolveStudentFromRequest(Request::create('/center/test-online/1', 'GET')));
        session()->forget(['is_center_sv', 'masv']);

        $expiredReq = Request::create('/api/v1/exam', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $expiredId . '|' . $expiredPlain]);
        $this->assertNull($publicExamHandler->resolveStudentFromRequest($expiredReq));

        $staleReq = Request::create('/api/v1/exam', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $staleId . '|' . $stalePlain]);
        $this->assertNull($publicExamHandler->resolveStudentFromRequest($staleReq));

        $deletedReq = Request::create('/api/v1/exam', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $deletedTokenId . '|' . $deletedUserPlain]);
        $this->assertNull($publicExamHandler->resolveStudentFromRequest($deletedReq));

        $validReq = Request::create('/api/v1/exam', 'GET', [], [], [], ['HTTP_AUTHORIZATION' => 'Bearer ' . $validTokenId . '|' . $validPlain]);
        $resolved = $publicExamHandler->resolveStudentFromRequest($validReq);
        $this->assertNotNull($resolved);
        $this->assertSame('SV_ACT', $resolved->masv);
    }
}
