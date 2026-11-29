<?php

namespace Tests\Unit\Security;

use App\Controller\SV\SvVodQuizController;
use App\DTO\Admin\Timetable\TimetableFilterDTO;
use App\Handler\Admin\Attendance\AttendanceSummaryHandler;
use App\Handler\Admin\KhungChuongTrinhHandler;
use App\Handler\Admin\ThoiKhoaBieuHandler;
use App\Handler\Center\Quiz\QuizHandler;
use App\Handler\Center\Quiz\SvVodQuizHandler;
use App\Repository\Center\SvVodQuizRepository;
use App\Repository\Eloquent\Admin\AttendanceStatisticsRepository;
use App\Service\Admin\AcademicYearService;
use App\Service\GiangvienService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class SqlInjectionParameterizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
    }

    public function testThoiKhoaBieuGetRoomStatusDataBindsLoaiSafely(): void
    {
        Schema::create('table_phong_loai', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('is_phong_lab')->default(1);
        });
        Schema::create('table_phong', function (Blueprint $table) {
            $table->increments('id');
            $table->string('tenphong');
            $table->integer('socho')->default(40);
            $table->integer('loai');
        });
        Schema::create('table_lophocphan', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('hocky')->default(1);
            $table->integer('namhoc')->default(1);
            $table->string('thu')->default('Hai');
            $table->string('phong')->default('A101');
            $table->string('tenlop')->default('Class 1');
        });

        DB::table('table_phong_loai')->insert(['id' => 1, 'is_phong_lab' => 1]);
        DB::table('table_phong')->insert(['id' => 1, 'tenphong' => 'A101', 'socho' => 40, 'loai' => 1]);

        $dto = new TimetableFilterDTO(loai: "1' OR '1'='1");
        $handler = new ThoiKhoaBieuHandler(Mockery::mock(GiangvienService::class));
        $result = $handler->getRoomStatusData($dto, ['id' => 1, 'hocky' => 1]);

        $this->assertCount(0, $result['phong'], 'SQLi payload in loai must not bypass WHERE clause.');
    }

    public function testSvVodQuizForLessonBindsMasvSafely(): void
    {
        Schema::create('table_center_quiz', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('baigiang_id');
            $table->string('title');
            $table->string('quiz_type')->default('mc');
            $table->string('grade_method')->default('highest');
            $table->integer('max_attempts')->default(3);
            $table->float('pass_score')->default(5);
            $table->integer('duration_minutes')->default(30);
            $table->string('status')->default('published');
        });
        Schema::create('table_center_quiz_question', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('quiz_id');
        });
        Schema::create('table_center_quiz_attempt', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('quiz_id');
            $table->string('masv');
            $table->string('status');
            $table->float('score')->default(0);
        });

        DB::table('table_center_quiz')->insert(['id' => 1, 'baigiang_id' => 10, 'title' => 'Quiz 1', 'status' => 'published']);
        DB::table('table_center_quiz_attempt')->insert(['id' => 1, 'quiz_id' => 1, 'masv' => 'VICTIM', 'status' => 'submitted', 'score' => 9.5]);

        session()->put('masv', "' OR '1'='1");

        $controller = new SvVodQuizController(
            new SvVodQuizHandler(Mockery::mock(QuizHandler::class), new SvVodQuizRepository())
        );
        $response = $controller->forLesson(10);
        $data = $response->getData(true);

        $this->assertTrue($data['ok']);
        $this->assertSame(0, (int)$data['quizzes'][0]['da_lam']);
        $this->assertNull($data['quizzes'][0]['best_score']);
    }

    public function testVerifiedSqlFilesDoNotContainLegacyVulnerableConcatenation(): void
    {
        $restHandler = (string)file_get_contents(base_path('app/Handler/CTSV/RestHandler.php'));
        $this->assertStringNotContainsString("WHERE hocky=' . \$reqHocky", $restHandler);
        $this->assertStringNotContainsString("AND masv LIKE '\" . \$masv", $restHandler);

        $khungHandler = (string)file_get_contents(base_path('app/Handler/Admin/KhungChuongTrinhHandler.php'));
        $this->assertStringNotContainsString("a.id = ' . \$id", $khungHandler);

        $dktcHandler = (string)file_get_contents(base_path('app/Handler/Admin/DangKyTinChiHandler.php'));
        $this->assertStringNotContainsString("WHERE id IN (' . \$stringDel", $dktcHandler);

        $attHandler = (string)file_get_contents(base_path('app/Handler/Admin/Attendance/AttendanceSummaryHandler.php'));
        $this->assertStringNotContainsString('WHERE idlop = $classId', $attHandler);
        $this->assertStringNotContainsString('WHERE d.idlop = $classId', $attHandler);

        $this->assertTrue(class_exists(KhungChuongTrinhHandler::class));
        $this->assertTrue(class_exists(AttendanceSummaryHandler::class));
        $this->assertNotNull(Mockery::mock(GiangvienService::class));
        $this->assertNotNull(Mockery::mock(AttendanceStatisticsRepository::class));
        $this->assertNotNull(Mockery::mock(AcademicYearService::class));
    }
}
