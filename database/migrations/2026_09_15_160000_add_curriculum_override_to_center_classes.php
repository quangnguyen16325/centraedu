<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add class-scoped curriculum overrides.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')
            || Schema::hasColumn('table_center_lophocphan', 'curriculum_override_json')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            $table->json('curriculum_override_json')->nullable()->after('programs_json');
        });
    }

    /**
     * Remove class-scoped curriculum overrides.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_lophocphan')
            || !Schema::hasColumn('table_center_lophocphan', 'curriculum_override_json')) {
            return;
        }

        Schema::table('table_center_lophocphan', function (Blueprint $table): void {
            $table->dropColumn('curriculum_override_json');
        });
    }
};
