<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Attendance records for center classes
        if (!Schema::hasTable('table_center_diemdanh')) {
            Schema::create('table_center_diemdanh', function (Blueprint $table) {
                $table->id();
                $table->string('masv', 20);
                $table->unsignedBigInteger('center_lhp_id');
                $table->date('ngay');
                $table->enum('trang_thai', ['present', 'absent', 'excused', 'late'])->default('present');
                $table->text('ghi_chu')->nullable();
                $table->timestamps();
                $table->unique(['masv', 'center_lhp_id', 'ngay']);
                $table->index('center_lhp_id');
                $table->index('ngay');
            });
        }

        // Teaching content log
        if (!Schema::hasTable('table_center_noidung_giangday')) {
            Schema::create('table_center_noidung_giangday', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('center_lhp_id');
                $table->date('ngay');
                $table->text('noi_dung')->nullable();
                $table->timestamps();
                $table->unique(['center_lhp_id', 'ngay']);
            });
        }

        // Add meeting_url to online_session if not exists
        if (Schema::hasTable('table_center_online_session') && !Schema::hasColumn('table_center_online_session', 'meeting_url')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->string('meeting_url', 500)->nullable()->after('trang_thai');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_noidung_giangday');
        if (Schema::hasTable('table_center_online_session') && Schema::hasColumn('table_center_online_session', 'meeting_url')) {
            Schema::table('table_center_online_session', function (Blueprint $table) {
                $table->dropColumn('meeting_url');
            });
        }
    }
};
