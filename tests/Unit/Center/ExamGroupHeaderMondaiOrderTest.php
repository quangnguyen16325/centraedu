<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Tests\TestCase;

class ExamGroupHeaderMondaiOrderTest extends TestCase
{
    /**
     * Keep a group header with its Mondai when later groups are added.
     *
     * @return void
     */
    public function testGroupHeaderUsesItsChildMondaiForDisplayOrder(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        Cache::forget('schema_table_center_exam_question_has_section_code');
        Cache::forget('schema_table_center_exam_question_has_parent_id');

        Schema::create('table_center_exam_section', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('section_code');
            $table->string('section_name');
            $table->string('skill_code')->nullable();
            $table->string('question_bucket')->nullable();
        });
        Schema::create('table_center_exam_mondai', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->unsignedBigInteger('section_id');
            $table->string('mondai_name');
            $table->string('instructions')->nullable();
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

        DB::table('table_center_exam_section')->insert([
            'id' => 1,
            'exam_id' => 10,
            'section_code' => 'vocabulary',
            'section_name' => 'Chữ - Từ vựng',
        ]);
        DB::table('table_center_exam_mondai')->insert([
            ['id' => 4, 'exam_id' => 10, 'section_id' => 1, 'mondai_name' => 'Mondai 4'],
            ['id' => 5, 'exam_id' => 10, 'section_id' => 1, 'mondai_name' => 'Mondai 5'],
            ['id' => 6, 'exam_id' => 10, 'section_id' => 1, 'mondai_name' => 'Mondai 6'],
        ]);
        DB::table('table_center_exam_question')->insert([
            ['id' => 40, 'exam_id' => 10, 'parent_id' => null, 'section_code' => 'vocabulary', 'mondai_id' => null, 'type' => 'group_header', 'sort_order' => 40],
            ['id' => 41, 'exam_id' => 10, 'parent_id' => 40, 'section_code' => 'vocabulary', 'mondai_id' => 4, 'type' => 'single', 'sort_order' => 41],
            ['id' => 50, 'exam_id' => 10, 'parent_id' => null, 'section_code' => 'vocabulary', 'mondai_id' => 5, 'type' => 'group_header', 'sort_order' => 50],
            ['id' => 51, 'exam_id' => 10, 'parent_id' => 50, 'section_code' => 'vocabulary', 'mondai_id' => 5, 'type' => 'single', 'sort_order' => 51],
            ['id' => 60, 'exam_id' => 10, 'parent_id' => null, 'section_code' => 'vocabulary', 'mondai_id' => 6, 'type' => 'group_header', 'sort_order' => 60],
            ['id' => 61, 'exam_id' => 10, 'parent_id' => 60, 'section_code' => 'vocabulary', 'mondai_id' => 6, 'type' => 'single', 'sort_order' => 61],
        ]);

        $handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
        $storedHeaders = DB::table('table_center_exam_question')->where('type', 'group_header')->get();
        $questions = $handler->getQuestions(10);
        $headers = $questions->where('type', 'group_header');
        $displayOrder = fn ($question) => sprintf(
            '%04d-%06d',
            (int)($question->mondai_id ?? 999),
            (int)$question->sort_order
        );

        $this->assertNull(DB::table('table_center_exam_question')->where('id', 40)->value('mondai_id'));
        $this->assertSame([50, 60, 40], $storedHeaders->sortBy($displayOrder)->pluck('id')->all());
        $this->assertSame(4, (int)$headers->firstWhere('id', 40)->mondai_id);
        $this->assertSame('Mondai 4', $headers->firstWhere('id', 40)->mondai_name);
        $this->assertSame([40, 50, 60], $headers->sortBy($displayOrder)->pluck('id')->values()->all());
    }
}
