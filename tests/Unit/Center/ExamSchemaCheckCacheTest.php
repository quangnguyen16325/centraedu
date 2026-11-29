<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Tests\TestCase;

class ExamSchemaCheckCacheTest extends TestCase
{
    /**
     * Create the exam question tables without the Mondai table.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        Cache::flush();

        Schema::create('table_center_exam_section', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('section_code');
            $table->string('section_name');
            $table->string('skill_code')->nullable();
            $table->string('question_bucket')->nullable();
        });
        Schema::create('table_center_exam_question', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('section_code');
            $table->unsignedBigInteger('mondai_id')->nullable();
            $table->string('type');
            $table->unsignedInteger('sort_order');
        });
        Schema::create('table_center_exam_answer', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('question_id');
            $table->unsignedInteger('sort_order');
        });

        DB::table('table_center_exam_question')->insert([
            'id' => 1,
            'exam_id' => 10,
            'parent_id' => null,
            'section_code' => 'vocabulary',
            'mondai_id' => null,
            'type' => 'single',
            'sort_order' => 1,
        ]);
    }

    /**
     * Later requests load questions without repeating schema checks.
     *
     * @return void
     */
    public function testRepeatedQuestionLoadsSkipSchemaQueries(): void
    {
        $this->createMondaiTable();
        $this->newHandler()->getQuestions(10);

        DB::enableQueryLog();
        $questions = $this->newHandler()->getQuestions(10);
        $mondais = $this->newHandler()->getExamMondais(10);

        $this->assertCount(1, $questions);
        $this->assertCount(0, $mondais);
        $this->assertCount(3, DB::getQueryLog());
    }

    /**
     * A missing table is checked again so a later migration is picked up.
     *
     * @return void
     */
    public function testMissingTableIsNotCached(): void
    {
        $this->newHandler()->getQuestions(10);
        $this->createMondaiTable();

        DB::enableQueryLog();
        $this->newHandler()->getQuestions(10);

        $questionQuery = collect(DB::getQueryLog())
            ->first(fn (array $query) => str_contains($query['query'], 'from "table_center_exam_question"'));

        $this->assertStringContainsString('"table_center_exam_mondai"', $questionQuery['query']);
    }

    /**
     * Create the Mondai table.
     *
     * @return void
     */
    private function createMondaiTable(): void
    {
        Schema::create('table_center_exam_mondai', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('mondai_name');
            $table->string('instructions')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });
    }

    /**
     * Build a handler without its constructor dependencies.
     *
     * @return KiemTraCuoiHocPhanHandler
     */
    private function newHandler(): KiemTraCuoiHocPhanHandler
    {
        return (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
    }
}
