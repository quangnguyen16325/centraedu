<?php

namespace Tests\Unit\Center;

use App\Repository\Center\TeacherAssessmentReportRepository;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TeacherAssessmentReportFirstAttemptsTest extends TestCase
{
    private string $originalConnection;

    /**
     * Select the first submitted attempt inside the requested days.
     *
     * @return void
     */
    public function testFirstAttemptWithinRangeForExamAndQuiz(): void
    {
        foreach (['exam' => 'table_center_exam_attempt', 'quiz' => 'table_center_quiz_attempt'] as $type => $table) {
            $idColumn = $type . '_id';
            DB::table($table)->insert([
                [$idColumn => 10, 'masv' => 'SV1', 'submitted_at' => '2026-11-01 10:00:00', 'score' => 1],
                [$idColumn => 10, 'masv' => 'SV1', 'submitted_at' => '2026-11-03 10:00:00', 'score' => 3],
                [$idColumn => 10, 'masv' => 'SV1', 'submitted_at' => '2026-11-04 10:00:00', 'score' => 4],
            ]);

            $repository = new TeacherAssessmentReportRepository();
            $this->assertSame(3, $repository->getFirstAttempts($type, 10, 50, '2026-11-03', '2026-11-04')->sole()->score);
            $this->assertSame(3, $repository->getFirstAttempts($type, 10, 50, '2026-11-03', null)->sole()->score);
            $this->assertSame(4, $repository->getFirstAttempts($type, 10, 50, '2026-11-04', null)->sole()->score);
            $this->assertSame(1, $repository->getFirstAttempts($type, 10, 50, '2026-11-01', null)->sole()->score);
            $this->assertSame(1, $repository->getFirstAttempts($type, 10, 50, null, '2026-11-01')->sole()->score);
            $this->assertCount(0, $repository->getFirstAttempts($type, 10, 50, '2026-11-02', '2026-11-02'));

            DB::table($table)->insert([
                [$idColumn => 20, 'masv' => 'SV1', 'submitted_at' => '2026-11-03 23:59:59.500000', 'score' => 9],
                [$idColumn => 20, 'masv' => 'SV1', 'submitted_at' => '2026-11-03 23:59:59.500000', 'score' => 10],
            ]);
            $this->assertSame(9, $repository->getFirstAttempts($type, 20, 50, '2026-11-03', '2026-11-03')->sole()->score);
        }
    }

    /**
     * Ignore drafts and submissions from another class.
     *
     * @return void
     */
    public function testFirstHomeworkSubmissionWithinRange(): void
    {
        DB::table('table_center_bai_tap_nop')->insert([
            ['bai_tap_id' => 10, 'masv' => 'SV1', 'ngay_nop' => '2026-11-01 10:00:00', 'score' => 1, 'submit_status' => 'submitted', 'center_lhp_id' => 50],
            ['bai_tap_id' => 10, 'masv' => 'SV1', 'ngay_nop' => '2026-11-03 09:00:00', 'score' => 1, 'submit_status' => 'draft', 'center_lhp_id' => 50],
            ['bai_tap_id' => 10, 'masv' => 'SV1', 'ngay_nop' => '2026-11-03 10:00:00', 'score' => 2, 'submit_status' => 'submitted', 'center_lhp_id' => 60],
            ['bai_tap_id' => 10, 'masv' => 'SV1', 'ngay_nop' => '2026-11-03 11:00:00', 'score' => 3, 'submit_status' => 'submitted', 'center_lhp_id' => 50],
            ['bai_tap_id' => 10, 'masv' => 'SV1', 'ngay_nop' => '2026-11-04 10:00:00', 'score' => 4, 'submit_status' => 'submitted', 'center_lhp_id' => 50],
        ]);

        $repository = new TeacherAssessmentReportRepository();
        $this->assertSame(3, $repository->getFirstAttempts('homework', 10, 50, '2026-11-03', '2026-11-04')->sole()->score);
        $this->assertSame(3, $repository->getFirstAttempts('homework', 10, 50, '2026-11-03', null)->sole()->score);
        $this->assertSame(4, $repository->getFirstAttempts('homework', 10, 50, '2026-11-04', null)->sole()->score);
        $this->assertSame(1, $repository->getFirstAttempts('homework', 10, 50, '2026-11-01', null)->sole()->score);
        $this->assertSame(1, $repository->getFirstAttempts('homework', 10, 50, null, '2026-11-01')->sole()->score);
        $this->assertCount(0, $repository->getFirstAttempts('homework', 10, 50, '2026-11-02', '2026-11-02'));
    }

    /**
     * Prepare the in-memory report tables.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        $this->originalConnection = DB::getDefaultConnection();
        config()->set('database.connections.assessment_report_test', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        DB::setDefaultConnection('assessment_report_test');
        DB::connection()->getPdo()->sqliteCreateCollation('utf8mb4_unicode_ci', strcmp(...));

        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->string('masv')->primary();
            $table->string('hodem');
            $table->string('ten');
        });
        Schema::create('table_center_sv_lophocphan', function (Blueprint $table): void {
            $table->string('masv');
            $table->unsignedBigInteger('center_lhp_id');
            $table->integer('trang_thai');
        });
        foreach (['exam', 'quiz', 'homework'] as $type) {
            $tableName = match ($type) {
                'exam' => 'table_center_exam_attempt',
                'quiz' => 'table_center_quiz_attempt',
                default => 'table_center_bai_tap_nop',
            };
            Schema::create($tableName, function (Blueprint $table) use ($type): void {
                $table->id();
                $table->unsignedBigInteger(match ($type) {
                    'exam' => 'exam_id',
                    'quiz' => 'quiz_id',
                    default => 'bai_tap_id',
                });
                $table->string('masv');
                $table->timestamp('homework' === $type ? 'ngay_nop' : 'submitted_at')->nullable();
                $table->integer('score')->nullable();
                if ('homework' === $type) {
                    $table->string('submit_status');
                    $table->unsignedBigInteger('center_lhp_id')->nullable();
                }
            });
        }

        DB::table('table_sinhvien')->insert(['masv' => 'SV1', 'hodem' => 'Nguyen', 'ten' => 'An']);
        DB::table('table_center_sv_lophocphan')->insert(['masv' => 'SV1', 'center_lhp_id' => 50, 'trang_thai' => 0]);
    }

    /**
     * Restore the original database connection.
     *
     * @return void
     */
    protected function tearDown(): void
    {
        DB::setDefaultConnection($this->originalConnection);
        DB::purge('assessment_report_test');

        parent::tearDown();
    }
}
