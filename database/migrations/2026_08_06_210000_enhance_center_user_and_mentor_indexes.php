<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class EnhanceCenterUserAndMentorIndexes extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('table_center_phong_dt')) {
            Schema::table('table_center_phong_dt', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_phong_dt', 'role')) {
                    $table->string('role', 50)->nullable()->default('trungtam_admin')->after('chuc_vu');
                }
            });

            $this->addUniqueIndexSafely('table_center_phong_dt', ['email'], 'unique_center_phong_dt_email');
        }

        if (Schema::hasTable('table_user_permissions')) {
            $this->addUniqueIndexSafely('table_user_permissions', ['email'], 'unique_user_permissions_email');
        }

        if (Schema::hasTable('table_center_mentor_assignment')) {
            $this->addUniqueIndexSafely('table_center_mentor_assignment', ['masv', 'mentor_email', 'center_lhp_id'], 'unique_mentor_assignment_masv_email_lhp');
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('table_center_phong_dt')) {
            Schema::table('table_center_phong_dt', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_phong_dt', 'role')) {
                    $table->dropColumn('role');
                }
            });
        }
    }

    /**
     * Safely add a unique index if it doesn't already exist.
     *
     * @param string $tableName
     * @param array $columns
     * @param string $indexName
     *
     * @return void
     */
    private function addUniqueIndexSafely(string $tableName, array $columns, string $indexName): void
    {
        try {
            Schema::table($tableName, function (Blueprint $table) use ($columns, $indexName) {
                $table->unique($columns, $indexName);
            });
        } catch (\Throwable $e) {
        }
    }
}
