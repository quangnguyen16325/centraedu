<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('table_center_don_nghi', function (Blueprint $table) {
            $table->unsignedBigInteger('online_session_id')->nullable()->after('lich_day_id');
            
            $table->foreign('online_session_id')
                ->references('id')
                ->on('table_center_online_session')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('table_center_don_nghi', function (Blueprint $table) {
            $table->dropForeign(['online_session_id']);
            $table->dropColumn('online_session_id');
        });
    }
};
