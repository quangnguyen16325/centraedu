<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCenterLhpIdToTableCenterLmsConfig extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (Schema::hasTable('table_center_lms_config')) {
            Schema::table('table_center_lms_config', function (Blueprint $table) {
                if (!Schema::hasColumn('table_center_lms_config', 'center_lhp_id')) {
                    $table->unsignedBigInteger('center_lhp_id')->nullable()->after('loai')->comment('FK to table_center_lophocphan.id');
                }

                if (!Schema::hasColumn('table_center_lms_config', 'ghi_chu')) {
                    $table->text('ghi_chu')->nullable()->after('api_secret');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasTable('table_center_lms_config')) {
            Schema::table('table_center_lms_config', function (Blueprint $table) {
                if (Schema::hasColumn('table_center_lms_config', 'center_lhp_id')) {
                    $table->dropColumn('center_lhp_id');
                }
                
                if (Schema::hasColumn('table_center_lms_config', 'ghi_chu')) {
                    $table->dropColumn('ghi_chu');
                }
            });
        }
    }
}
