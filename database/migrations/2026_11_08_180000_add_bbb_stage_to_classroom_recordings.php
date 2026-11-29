<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add the BBB recording pipeline stage.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_classroom_recordings', function (Blueprint $table): void {
            $table->string('bbb_stage', 32)->nullable()->after('status');
            $table->timestamp('bbb_stage_at')->nullable()->after('bbb_stage');
        });
    }

    /**
     * Remove the BBB recording pipeline stage.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_classroom_recordings', function (Blueprint $table): void {
            $table->dropColumn(['bbb_stage', 'bbb_stage_at']);
        });
    }
};
