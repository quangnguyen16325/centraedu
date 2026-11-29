<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasColumn('table_center_baigiang', 'scorm_version')) {
            Schema::table('table_center_baigiang', function (Blueprint $table) {
                $table->string('scorm_version', 10)->nullable()->after('loai')
                    ->comment('SCORM 1.2|2004|unknown');
                $table->string('scorm_entry_point', 500)->nullable()->after('scorm_version')
                    ->comment('e.g. res/index.html');
                $table->string('scorm_package_url', 500)->nullable()->after('scorm_entry_point')
                    ->comment('R2 base URL prefix for extracted package');
                $table->json('scorm_manifest_data')->nullable()->after('scorm_package_url')
                    ->comment('Parsed imsmanifest.xml as JSON');
            });
        }

        if (!Schema::hasTable('table_center_scorm_attempt')) {
            Schema::create('table_center_scorm_attempt', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('baigiang_id');
                $table->string('masv', 20);
                $table->integer('attempt_number')->default(1);

                $table->string('completion_status', 20)->default('unknown')
                    ->comment('completed|incomplete|not attempted|unknown');
                $table->string('success_status', 20)->default('unknown')
                    ->comment('passed|failed|unknown');
                $table->decimal('score_raw', 10, 4)->nullable();
                $table->decimal('score_scaled', 5, 4)->nullable()
                    ->comment('-1.0 to 1.0');
                $table->decimal('score_min', 10, 4)->nullable();
                $table->decimal('score_max', 10, 4)->nullable();
                $table->string('session_time', 50)->nullable()
                    ->comment('ISO 8601 duration e.g. PT1H30M');
                $table->string('total_time', 50)->nullable();
                $table->string('location', 1000)->nullable()
                    ->comment('cmi.location bookmark');

                $table->longText('suspend_data')->nullable()
                    ->comment('cmi.suspend_data, up to 64KB+');
                $table->json('interactions')->nullable()
                    ->comment('Array of cmi.interactions.*');

                $table->json('cmi_data')->nullable()
                    ->comment('All CMI key-value pairs as JSON');

                $table->timestamp('started_at')->useCurrent();
                $table->timestamp('last_commit_at')->nullable();
                $table->timestamp('terminated_at')->nullable();
                $table->string('exit_status', 20)->nullable()
                    ->comment('suspend|logout|normal|timeout');

                $table->timestamps();

                $table->index(['baigiang_id', 'masv'], 'idx_bg_masv');
                $table->index('masv', 'idx_masv');
            });
        }
    }

    /**
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_scorm_attempt');

        if (Schema::hasColumn('table_center_baigiang', 'scorm_version')) {
            Schema::table('table_center_baigiang', function (Blueprint $table) {
                $table->dropColumn([
                    'scorm_version',
                    'scorm_entry_point',
                    'scorm_package_url',
                    'scorm_manifest_data',
                ]);
            });
        }
    }
};
