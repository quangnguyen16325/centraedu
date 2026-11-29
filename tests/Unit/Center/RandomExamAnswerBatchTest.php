<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class RandomExamAnswerBatchTest extends TestCase
{
    /**
     * Create the random exam tables and seed two sections of bank questions.
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_exam_section', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('exam_id');
            $table->string('section_code');
            $table->string('section_name');
            $table->unsignedInteger('sort_order');
            $table->unsignedInteger('question_count');
            $table->decimal('section_score', 8, 2);
            $table->text('selection_rules_json')->nullable();
            $table->text('question_types_json')->nullable();
        });
        Schema::create('table_center_question_bank', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable();
            $table->unsignedBigInteger('monhoc_id')->nullable();
            $table->text('noi_dung');
            $table->string('loai')->default('CHON_MOT');
            $table->string('do_kho')->nullable();
            $table->string('dap_an_a')->nullable();
            $table->string('dap_an_b')->nullable();
            $table->string('dap_an_c')->nullable();
            $table->string('dap_an_d')->nullable();
            $table->string('dap_an_dung')->nullable();
            $table->text('options_json')->nullable();
            $table->text('pairs_json')->nullable();
            $table->text('giai_thich')->nullable();
        });
        Schema::create('table_center_exam_attempt_question', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('attempt_id');
            $table->unsignedBigInteger('bank_question_id');
            $table->string('section_code');
            $table->unsignedInteger('sort_order');
            $table->decimal('points', 8, 4);
            $table->longText('question_snapshot_json');
            $table->longText('answers_snapshot_json');
            $table->timestamps();
        });

        DB::table('table_center_exam_section')->insert([
            [
                'id' => 1,
                'exam_id' => 10,
                'section_code' => 'vocabulary',
                'section_name' => 'Vocabulary',
                'sort_order' => 1,
                'question_count' => 2,
                'section_score' => 10,
                'selection_rules_json' => json_encode(['source_category_ids' => [1]]),
            ],
            [
                'id' => 2,
                'exam_id' => 10,
                'section_code' => 'grammar',
                'section_name' => 'Grammar',
                'sort_order' => 2,
                'question_count' => 2,
                'section_score' => 10,
                'selection_rules_json' => json_encode(['source_category_ids' => [2]]),
            ],
        ]);
        DB::table('table_center_question_bank')->insert([
            ['id' => 1, 'parent_id' => null, 'category_id' => 1, 'noi_dung' => 'Q1', 'dap_an_a' => 'A1', 'dap_an_b' => 'B1', 'dap_an_c' => null, 'dap_an_dung' => 'B'],
            ['id' => 2, 'parent_id' => null, 'category_id' => 1, 'noi_dung' => 'Q2', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
            ['id' => 3, 'parent_id' => null, 'category_id' => 2, 'noi_dung' => 'Q3', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
            ['id' => 4, 'parent_id' => null, 'category_id' => 2, 'noi_dung' => 'Q4', 'dap_an_a' => 'A4', 'dap_an_b' => null, 'dap_an_c' => 'C4', 'dap_an_dung' => 'C'],
            ['id' => 21, 'parent_id' => 2, 'category_id' => null, 'noi_dung' => 'Child 2-21', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
            ['id' => 20, 'parent_id' => 2, 'category_id' => null, 'noi_dung' => 'Child 2-20', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
            ['id' => 31, 'parent_id' => 3, 'category_id' => null, 'noi_dung' => 'Child 3-31', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
            ['id' => 30, 'parent_id' => 3, 'category_id' => null, 'noi_dung' => 'Child 3-30', 'dap_an_a' => null, 'dap_an_b' => null, 'dap_an_c' => null, 'dap_an_dung' => null],
        ]);
    }

    /**
     * Snapshot answers keep their content and order while loading once per section.
     *
     * @return void
     */
    public function testSnapshotLoadsChildAnswersOncePerSection(): void
    {
        DB::enableQueryLog();

        $count = (new RandomExamHandler())->generateAndSnapshot(99, 10);

        $childAnswerQueries = $this->countChildAnswerQueries();
        $answersByBankId = DB::table('table_center_exam_attempt_question')
            ->where('attempt_id', 99)
            ->get()
            ->mapWithKeys(fn ($row) => [(int)$row->bank_question_id => collect(json_decode($row->answers_snapshot_json))]);

        $this->assertSame(4, $count);
        $this->assertExpectedAnswers($answersByBankId);
        $this->assertSame(2, $childAnswerQueries);
    }

    /**
     * Preview answers keep their content and order while loading once per section.
     *
     * @return void
     */
    public function testPreviewLoadsChildAnswersOncePerSection(): void
    {
        DB::enableQueryLog();

        $questions = (new RandomExamHandler())->buildPreviewQuestions(10);

        $this->assertCount(4, $questions);
        $this->assertExpectedAnswers(
            $questions->mapWithKeys(fn ($question) => [(int)$question->bank_question_id => collect($question->answers)])
        );
        $this->assertSame(2, $this->countChildAnswerQueries());
    }

    /**
     * Assert child answers and inline answers for every seeded question.
     *
     * @param Collection $answersByBankId
     *
     * @return void
     */
    private function assertExpectedAnswers(Collection $answersByBankId): void
    {
        $this->assertSame(['A1', 'B1'], $answersByBankId[1]->pluck('content')->all());
        $this->assertSame([11, 12], $answersByBankId[1]->pluck('id')->map(fn ($id) => (int)$id)->all());
        $this->assertSame([0, 1], $answersByBankId[1]->pluck('is_correct')->map(fn ($value) => (int)$value)->all());
        $this->assertSame(['Child 2-20', 'Child 2-21'], $answersByBankId[2]->pluck('content')->all());
        $this->assertSame([20, 21], $answersByBankId[2]->pluck('id')->map(fn ($id) => (int)$id)->all());
        $this->assertSame(['Child 3-30', 'Child 3-31'], $answersByBankId[3]->pluck('content')->all());
        $this->assertSame(['A4', 'C4'], $answersByBankId[4]->pluck('content')->all());
        $this->assertSame([41, 43], $answersByBankId[4]->pluck('id')->map(fn ($id) => (int)$id)->all());
        $this->assertSame([0, 1], $answersByBankId[4]->pluck('is_correct')->map(fn ($value) => (int)$value)->all());
    }

    /**
     * Count queries that load child answers from the question bank.
     *
     * @return int
     */
    private function countChildAnswerQueries(): int
    {
        return collect(DB::getQueryLog())
            ->filter(fn (array $query) => str_contains($query['query'], 'table_center_question_bank')
                && 1 === preg_match('/"parent_id" (=|in)/', $query['query']))
            ->count();
    }
}
