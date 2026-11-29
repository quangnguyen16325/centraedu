<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_program', 'cert_required_subjects')) {
                $table->text('cert_required_subjects')->nullable()->after('cert_template_id');
            }

            if (!Schema::hasColumn('table_center_program', 'coordinates_json')) {
                $table->longText('coordinates_json')->nullable()->after('cert_required_subjects');
            }

            if (!Schema::hasColumn('table_center_program', 'cert_bg_image')) {
                $table->string('cert_bg_image', 500)->nullable()->after('coordinates_json');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table) {
            $columnsToDrop = [];

            if (Schema::hasColumn('table_center_program', 'cert_bg_image')) {
                $columnsToDrop[] = 'cert_bg_image';
            }

            if (Schema::hasColumn('table_center_program', 'coordinates_json')) {
                $columnsToDrop[] = 'coordinates_json';
            }

            if (Schema::hasColumn('table_center_program', 'cert_required_subjects')) {
                $columnsToDrop[] = 'cert_required_subjects';
            }

            if (!empty($columnsToDrop)) {
                $table->dropColumn($columnsToDrop);
            }
        });
    }
};
