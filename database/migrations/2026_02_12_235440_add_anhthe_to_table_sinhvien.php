<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAnhtheToTableSinhvien extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            if (!Schema::hasColumn('table_sinhvien', 'anhthe')) {
                $table->string('anhthe')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            if (Schema::hasColumn('table_sinhvien', 'anhthe')) {
                $table->dropColumn('anhthe');
            }
        });
    }
}
