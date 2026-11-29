<?php

namespace Tests\Unit\Security;

use App\Entity\AppTeacher;
use App\Handler\Api\GiangVienApiHandler;
use App\Handler\Api\GvGradingApiHandler;
use App\Handler\Center\BaiTapVeNha\GiangVienHomeWorkHandler;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Handler\Center\Quiz\QuizHandler;
use App\Repository\Api\GiangVienApiRepository;
use App\Repository\Center\CenterClassRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Mockery;
use Tests\TestCase;

class TeacherApiIdorProtectionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
    }

    public function testTeacherCannotMutateUnassignedClassEndpoints(): void
    {
        $teacher = new AppTeacher();
        $teacher->id = 10;
        $teacher->email = 'teacherA@vku.udn.vn';

        $gvHandler = Mockery::mock(GvCenterHandler::class);
        $gvHandler->shouldReceive('getClassIds')->with($teacher)->andReturn([100]);
        $gvHandler->shouldNotReceive('saveAttendance');
        $gvHandler->shouldNotReceive('saveTeachingContent');

        $classRepo = Mockery::mock(CenterClassRepository::class);
        $apiRepo = Mockery::mock(GiangVienApiRepository::class);
        $apiRepo->shouldNotReceive('insertNotification');
        $apiRepo->shouldNotReceive('updateOrInsertAttendance');
        $apiRepo->shouldNotReceive('updateStudentFinalScore');
        $apiRepo->shouldNotReceive('updateDiscussionPin');
        $apiRepo->shouldNotReceive('updateReplyAnswer');
        $apiRepo->shouldNotReceive('insertDiscussionReply');

        $apiRepo->shouldReceive('getDiscussionById')->with(55)->andReturn((object)[
            'id' => 55,
            'center_lhp_id' => 200,
            'is_pinned' => 0,
        ]);
        $apiRepo->shouldReceive('getReplyById')->with(77)->andReturn((object)[
            'id' => 77,
            'discussion_id' => 55,
            'is_answer' => 0,
        ]);

        $handler = new GiangVienApiHandler($gvHandler, $classRepo, $apiRepo);

        $this->assertFalse($handler->saveAttendance($teacher, ['center_lhp_id' => 200, 'masv' => 'SV01', 'ngay' => '2026-11-24', 'trang_thai' => 'present']));
        $this->assertFalse($handler->saveTeachingContent($teacher, ['center_lhp_id' => 200, 'ngay' => '2026-11-24', 'noi_dung' => 'hack']));
        $this->assertFalse($handler->sendNotification($teacher, ['center_lhp_id' => 200, 'title' => 'T', 'content' => 'C']));
        $this->assertNull($handler->batchAttendance($teacher, 200, '2026-11-24', [['masv' => 'SV01', 'status' => 'present']]));
        $this->assertSame('forbidden', $handler->updateFinalScore($teacher, 200, 'SV01', 10, null));
        $this->assertSame(['status' => 'forbidden'], $handler->toggleDiscussionPin($teacher, 55));
        $this->assertSame(['status' => 'forbidden'], $handler->toggleReplyAnswer($teacher, 77));
        $this->assertSame(['status' => 'forbidden'], $handler->replyDiscussion($teacher, 55, 'Spoof reply'));
    }

    public function testTeacherCanMutateOwnClassEndpoints(): void
    {
        $teacher = new AppTeacher();
        $teacher->id = 10;
        $teacher->email = 'teacherA@vku.udn.vn';

        $gvHandler = Mockery::mock(GvCenterHandler::class);
        $gvHandler->shouldReceive('getClassIds')->with($teacher)->andReturn([100]);
        $gvHandler->shouldReceive('saveAttendance')->once();
        $gvHandler->shouldReceive('saveTeachingContent')->once();

        $classRepo = Mockery::mock(CenterClassRepository::class);
        $apiRepo = Mockery::mock(GiangVienApiRepository::class);
        $apiRepo->shouldReceive('insertNotification')->once()->andReturn(true);
        $apiRepo->shouldReceive('updateOrInsertAttendance')->once()->andReturn(true);
        $apiRepo->shouldReceive('updateStudentFinalScore')->once()->andReturn(true);
        $apiRepo->shouldReceive('getDiscussionById')->with(10)->andReturn((object)[
            'id' => 10,
            'center_lhp_id' => 100,
            'is_pinned' => 0,
        ]);
        $apiRepo->shouldReceive('updateDiscussionPin')->once()->with(10, true)->andReturn(true);

        $handler = new GiangVienApiHandler($gvHandler, $classRepo, $apiRepo);

        $this->assertTrue($handler->saveAttendance($teacher, ['center_lhp_id' => 100, 'masv' => 'SV01', 'ngay' => '2026-11-24', 'trang_thai' => 'present']));
        $this->assertTrue($handler->saveTeachingContent($teacher, ['center_lhp_id' => 100, 'ngay' => '2026-11-24', 'noi_dung' => 'Lesson 1']));
        $this->assertTrue($handler->sendNotification($teacher, ['center_lhp_id' => 100, 'title' => 'T', 'content' => 'C']));
        $this->assertSame(1, $handler->batchAttendance($teacher, 100, '2026-11-24', [['masv' => 'SV01', 'status' => 'present']]));
        $this->assertSame('ok', $handler->updateFinalScore($teacher, 100, 'SV01', 9.5, 'Good'));
        $this->assertSame(['status' => 'ok', 'is_pinned' => true], $handler->toggleDiscussionPin($teacher, 10));
    }

    public function testGradeSubmissionBlocksUnassignedTeacherAndAllowsOwnerTeacher(): void
    {
        Schema::create('table_center_bai_tap', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('center_lhp_id')->nullable();
            $table->float('total_score')->default(10);
        });
        Schema::create('table_center_bai_tap_nop', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('bai_tap_id');
            $table->integer('center_lhp_id')->nullable();
            $table->string('masv')->nullable();
            $table->float('diem')->nullable();
            $table->float('manual_score')->nullable();
            $table->float('final_score')->nullable();
            $table->float('max_score')->nullable();
            $table->text('nhan_xet')->nullable();
            $table->string('grader_email')->nullable();
            $table->string('grading_status')->nullable();
            $table->string('submit_status')->nullable();
            $table->integer('is_result_published')->default(0);
            $table->string('published_scope')->nullable();
            $table->timestamp('result_published_at')->nullable();
            $table->string('published_by')->nullable();
            $table->timestamp('ngay_cham')->nullable();
            $table->timestamp('manual_graded_at')->nullable();
            $table->timestamp('updated_at')->nullable();
        });

        DB::table('table_center_bai_tap')->insert(['id' => 1, 'center_lhp_id' => 200, 'total_score' => 10]);
        DB::table('table_center_bai_tap_nop')->insert(['id' => 5, 'bai_tap_id' => 1, 'center_lhp_id' => 200, 'masv' => 'SV01']);

        $teacherA = new AppTeacher();
        $teacherA->id = 10;
        $teacherA->email = 'teacherA@vku.udn.vn';

        $teacherB = new AppTeacher();
        $teacherB->id = 20;
        $teacherB->email = 'teacherB@vku.udn.vn';

        $teacherRepo = Mockery::mock(GiangVienApiRepository::class);
        $teacherRepo->shouldReceive('getVisibleTeacherClassIds')->with(10)->andReturn([100]);
        $teacherRepo->shouldReceive('getVisibleTeacherClassIds')->with(20)->andReturn([200]);

        $gradingHandler = new GvGradingApiHandler(
            Mockery::mock(GiangVienHomeWorkHandler::class),
            Mockery::mock(QuizHandler::class),
            $teacherRepo
        );

        $this->assertSame('forbidden', $gradingHandler->gradeSubmission($teacherA, 5, 10.0, 'hack', true));
        $this->assertNull(DB::table('table_center_bai_tap_nop')->where('id', 5)->value('final_score'));

        $this->assertSame('ok', $gradingHandler->gradeSubmission($teacherB, 5, 9.0, 'Nice', true));
        $this->assertSame(9.0, (float)DB::table('table_center_bai_tap_nop')->where('id', 5)->value('final_score'));
    }
}
