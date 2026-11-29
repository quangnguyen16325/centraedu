<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class () extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            if (!Schema::hasColumn('table_sinhvien', 'google_id')) {
                $table->string('google_id', 100)->nullable()->after('email')->index();
            }
            if (!Schema::hasColumn('table_sinhvien', 'social_provider')) {
                $table->string('social_provider', 50)->nullable()->after('google_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'social_provider']);
        });
    }
};
