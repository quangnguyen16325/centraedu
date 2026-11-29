<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_program', 'cert_name')) {
                $table->string('cert_name', 255)->nullable()->after('dieu_kien_tot_nghiep');
            }
            if (!Schema::hasColumn('table_center_program', 'cert_desc')) {
                $table->text('cert_desc')->nullable()->after('cert_name');
            }
            if (!Schema::hasColumn('table_center_program', 'cert_template_id')) {
                $table->unsignedBigInteger('cert_template_id')->nullable()->after('cert_desc');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $table->dropColumn(['cert_name', 'cert_desc', 'cert_template_id']);
        });
    }
};
