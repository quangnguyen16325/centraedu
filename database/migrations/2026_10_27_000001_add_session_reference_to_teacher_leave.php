<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Add the scheduled session selected for teacher leave.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_gv_baonghi', function (Blueprint $table): void {
            $table->string('session_type', 16)->nullable();
            $table->unsignedBigInteger('session_id')->nullable();
            $table->index(['session_type', 'session_id'], 'teacher_leave_session_index');
        });
    }

    /**
     * Remove the scheduled session reference.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_gv_baonghi', function (Blueprint $table): void {
            $table->dropIndex('teacher_leave_session_index');
            $table->dropColumn(['session_type', 'session_id']);
        });
    }
};
