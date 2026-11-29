<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use Tests\TestCase;

class AttemptSectionStateSyncTest extends TestCase
{
    private KiemTraCuoiHocPhanHandler $handler;

    private array $sections = [
        [
            'section_code' => 'vocabulary',
            'section_name' => 'Vocabulary',
            'duration_seconds' => 600,
            'question_ids' => [1, 2],
            'question_count' => 2,
        ],
        [
            'section_code' => 'listening',
            'section_name' => 'Listening',
            'duration_seconds' => 600,
            'question_ids' => [3],
            'question_count' => 1,
        ],
    ];

    /**
     * Create one in-progress attempt.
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

        Schema::create('table_center_exam_attempt', function (Blueprint $table): void {
            $table->id();
            $table->string('status');
            $table->longText('answers')->nullable();
            $table->longText('section_state_json')->nullable();
            $table->dateTime('started_at');
            $table->timestamps();
        });

        DB::table('table_center_exam_attempt')->insert([
            'id' => 7,
            'status' => 'in_progress',
            'started_at' => now()->subMinutes(12)->toDateTimeString(),
        ]);

        $this->handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
    }

    /**
     * Draft saves build the timer state without writing it before the draft update.
     *
     * @return void
     */
    public function testSyncWithoutPersistDoesNotWriteAttempt(): void
    {
        DB::enableQueryLog();

        $state = $this->handler->syncAttemptSectionState(7, $this->sections, null, false);

        $this->assertSame(1, $state['current_section_index']);
        $this->assertSame('locked', $state['sections'][0]['status']);
        $this->assertSame('active', $state['sections'][1]['status']);
        $this->assertNull(DB::table('table_center_exam_attempt')->where('id', 7)->value('section_state_json'));
        $this->assertFalse(collect(DB::getQueryLog())->contains(fn (array $query) => str_starts_with(strtolower($query['query']), 'update')));
    }

    /**
     * The draft update stores the same state the default sync would have stored.
     *
     * @return void
     */
    public function testDraftSaveStoresSameStateAsDefaultSync(): void
    {
        $state = $this->handler->syncAttemptSectionState(7, $this->sections, null, false);
        $this->handler->saveDraftAttempt(7, ['1' => 'A'], $state);
        $savedByDraft = json_decode((string)DB::table('table_center_exam_attempt')->where('id', 7)->value('section_state_json'), true);

        $this->handler->syncAttemptSectionState(7, $this->sections);
        $savedBySync = json_decode((string)DB::table('table_center_exam_attempt')->where('id', 7)->value('section_state_json'), true);

        $this->assertSame(
            collect($savedBySync['sections'])->map(fn (array $section) => [$section['status'], $section['started_at']])->all(),
            collect($savedByDraft['sections'])->map(fn (array $section) => [$section['status'], $section['started_at']])->all()
        );
        $this->assertSame($savedBySync['current_section_index'], $savedByDraft['current_section_index']);
        $this->assertSame('{"1":"A"}', DB::table('table_center_exam_attempt')->where('id', 7)->value('answers'));
    }
}
