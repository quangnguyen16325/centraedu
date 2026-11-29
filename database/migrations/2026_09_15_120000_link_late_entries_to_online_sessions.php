<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Link new late-entry records to an exact online session.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_vao_muon')
            || Schema::hasColumn('table_center_vao_muon', 'online_session_id')) {
            return;
        }

        Schema::table('table_center_vao_muon', function (Blueprint $table): void {
            $table->unsignedBigInteger('online_session_id')->nullable()->after('center_lhp_id');
            $table->foreign('online_session_id', 'center_vao_muon_online_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->nullOnDelete();
            $table->unique(
                ['online_session_id', 'doi_tuong', 'email_or_masv'],
                'center_vao_muon_session_person_unique'
            );
        });
    }

    /**
     * Remove the online-session association from late entries.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_vao_muon')
            || !Schema::hasColumn('table_center_vao_muon', 'online_session_id')) {
            return;
        }

        Schema::table('table_center_vao_muon', function (Blueprint $table): void {
            $table->dropForeign('center_vao_muon_online_session_fk');
            $table->dropUnique('center_vao_muon_session_person_unique');
            $table->dropColumn('online_session_id');
        });
    }
};
