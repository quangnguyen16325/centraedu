<?php

namespace Tests\Unit\Center;

use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use ReflectionClass;
use ReflectionMethod;
use Tests\TestCase;

class MondaiPointDistributionTest extends TestCase
{
    /**
     * Distribute a Mondai score exactly at the database's cent precision.
     *
     * @return void
     */
    public function testEighteenPointsAcrossElevenQuestions(): void
    {
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        Schema::create('table_center_exam_question', function (Blueprint $table): void {
            $table->id();
            $table->decimal('points', 5, 2)->default(0);
        });

        DB::table('table_center_exam_question')->insert(array_fill(0, 11, ['points' => 0]));
        $handler = (new ReflectionClass(KiemTraCuoiHocPhanHandler::class))->newInstanceWithoutConstructor();
        $method = new ReflectionMethod(KiemTraCuoiHocPhanHandler::class, 'applyDistributedPointsToQuestions');
        $method->invoke($handler, DB::table('table_center_exam_question')->get(), 180000);

        $points = DB::table('table_center_exam_question')->orderBy('id')->pluck('points')->map(fn ($point): float => (float)$point);

        $this->assertSame(18.0, round($points->sum(), 2));
        $this->assertSame(7, $points->filter(fn (float $point): bool => 1.64 === $point)->count());
        $this->assertSame(4, $points->filter(fn (float $point): bool => 1.63 === $point)->count());
    }
}
