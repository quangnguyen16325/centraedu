<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_center_baigiang', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_baigiang', 'hls_status')) {
                $table->enum('hls_status', ['pending', 'processing', 'completed', 'failed'])
                    ->nullable()
                    ->after('r2_key');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'hls_master_path')) {
                $table->string('hls_master_path', 500)->nullable()->after('hls_status');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'hls_key_id')) {
                $table->string('hls_key_id', 100)->nullable()->after('hls_master_path');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'hls_error')) {
                $table->text('hls_error')->nullable()->after('hls_key_id');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'hls_started_at')) {
                $table->timestamp('hls_started_at')->nullable()->after('hls_error');
            }

            if (!Schema::hasColumn('table_center_baigiang', 'hls_completed_at')) {
                $table->timestamp('hls_completed_at')->nullable()->after('hls_started_at');
            }
        });

        if (!Schema::hasTable('table_center_hls_variants')) {
            Schema::create('table_center_hls_variants', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('baigiang_id');
                $table->string('resolution', 10);
                $table->unsignedSmallInteger('width');
                $table->unsignedSmallInteger('height');
                $table->unsignedInteger('bitrate_kbps');
                $table->string('playlist_path', 500);
                $table->string('segment_prefix', 500);
                $table->timestamp('created_at')->useCurrent();

                $table->index('baigiang_id', 'idx_hls_variants_baigiang');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_hls_variants');

        Schema::table('table_center_baigiang', function (Blueprint $table) {
            $columns = [
                'hls_status',
                'hls_master_path',
                'hls_key_id',
                'hls_error',
                'hls_started_at',
                'hls_completed_at',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('table_center_baigiang', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
