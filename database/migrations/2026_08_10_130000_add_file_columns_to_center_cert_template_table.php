<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_cert_template', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_cert_template', 'template_file_path')) {
                $table->string('template_file_path', 500)->nullable()->after('html_content');
            }

            if (!Schema::hasColumn('table_center_cert_template', 'template_file_name')) {
                $table->string('template_file_name', 255)->nullable()->after('template_file_path');
            }

            if (!Schema::hasColumn('table_center_cert_template', 'template_file_mime')) {
                $table->string('template_file_mime', 100)->nullable()->after('template_file_name');
            }

            if (!Schema::hasColumn('table_center_cert_template', 'template_file_size')) {
                $table->unsignedInteger('template_file_size')->nullable()->after('template_file_mime');
            }
        });
    }

    public function down(): void
    {
        Schema::table('table_center_cert_template', function (Blueprint $table) {
            $columns = [
                'template_file_path',
                'template_file_name',
                'template_file_mime',
                'template_file_size',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('table_center_cert_template', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
