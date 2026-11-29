<?php

use App\Constants\CenterClassTypeConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_program', 'program_line')) {
            Schema::table('table_center_program', function (Blueprint $table) {
                $table->string('program_line', 20)->nullable()->after('category_id');
                $table->index('program_line');
            });
        }

        if (!Schema::hasTable('table_center_category') || !Schema::hasColumn('table_center_program', 'category_id')) {
            return;
        }

        foreach (CenterClassTypeConstants::PROGRAM_LINES as $programLine) {
            $programIds = DB::table('table_center_program AS p')
                ->join('table_center_category AS c', 'c.id', '=', 'p.category_id')
                ->where('c.slug', $programLine)
                ->where(function ($query) {
                    $query->whereNull('p.program_line')
                        ->orWhere('p.program_line', '');
                })
                ->pluck('p.id');

            if ($programIds->isEmpty()) {
                continue;
            }

            DB::table('table_center_program')
                ->whereIn('id', $programIds)
                ->update(['program_line' => $programLine]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasColumn('table_center_program', 'program_line')) {
            return;
        }

        Schema::table('table_center_program', function (Blueprint $table) {
            $table->dropIndex(['program_line']);
            $table->dropColumn('program_line');
        });
    }
};
