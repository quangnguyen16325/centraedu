<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ═══ 1. Add missing columns to table_center_online_session ═══
        Schema::table('table_center_online_session', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_online_session', 'zoom_meeting_id')) {
                $table->string('zoom_meeting_id', 100)->nullable()->after('meeting_url');
            }
            if (!Schema::hasColumn('table_center_online_session', 'zoom_account_id')) {
                $table->unsignedBigInteger('zoom_account_id')->nullable()->after('zoom_meeting_id');
            }
            if (!Schema::hasColumn('table_center_online_session', 'meeting_platform')) {
                $table->enum('meeting_platform', ['zoom', 'google_meet', 'webrtc', 'external'])
                    ->default('external')->after('zoom_account_id');
            }
            if (!Schema::hasColumn('table_center_online_session', 'trang_thai')) {
                $table->enum('trang_thai', ['chua_hoc', 'dang_hoc', 'da_hoc', 'huy'])
                    ->default('chua_hoc')->after('meeting_platform');
            }
            if (!Schema::hasColumn('table_center_online_session', 'recording_url')) {
                $table->text('recording_url')->nullable()->after('trang_thai');
            }
            if (!Schema::hasColumn('table_center_online_session', 'actual_start_at')) {
                $table->dateTime('actual_start_at')->nullable()->after('recording_url');
            }
            if (!Schema::hasColumn('table_center_online_session', 'actual_end_at')) {
                $table->dateTime('actual_end_at')->nullable()->after('actual_start_at');
            }
        });

        // ═══ 2. Zoom accounts pool table ═══
        if (!Schema::hasTable('table_center_zoom_accounts')) {
            Schema::create('table_center_zoom_accounts', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('ten', 100)->comment('Display name');
                $table->string('email', 150)->nullable();
                $table->string('account_id', 100);
                $table->string('client_id', 100);
                $table->string('client_secret', 255);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // ═══ 3. Mentor/TA assignment table ═══
        if (!Schema::hasTable('table_center_mentor_assignment')) {
            Schema::create('table_center_mentor_assignment', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('masv', 20)->comment('Student ID');
                $table->string('mentor_email', 100)->comment('GV/Mentor email');
                $table->unsignedBigInteger('center_lhp_id')->nullable()->comment('Class, nullable = global mentor');
                $table->enum('loai', ['mentor', 'tro_giang'])->default('mentor');
                $table->enum('trang_thai', ['active', 'paused', 'completed'])->default('active');
                $table->dateTime('assigned_at')->nullable();
                $table->string('assigned_by', 100)->nullable();
                $table->timestamps();

                $table->index(['masv', 'mentor_email']);
                $table->index('center_lhp_id');
            });
        }

        // ═══ 4. Mentor progress notes ═══
        if (!Schema::hasTable('table_center_mentor_notes')) {
            Schema::create('table_center_mentor_notes', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('assignment_id');
                $table->text('noi_dung');
                $table->enum('loai', ['progress', 'feedback', 'goal', 'note'])->default('note');
                $table->string('created_by', 100)->nullable();
                $table->timestamp('created_at')->nullable();

                $table->foreign('assignment_id')
                    ->references('id')->on('table_center_mentor_assignment')
                    ->onDelete('cascade');
            });
        }

        // ═══ 5. Mentor-Student messaging ═══
        if (!Schema::hasTable('table_center_mentor_messages')) {
            Schema::create('table_center_mentor_messages', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->unsignedBigInteger('assignment_id');
                $table->enum('sender_type', ['mentor', 'student']);
                $table->string('sender_id', 100);
                $table->text('noi_dung');
                $table->boolean('is_read')->default(false);
                $table->timestamp('created_at')->nullable();

                $table->foreign('assignment_id')
                    ->references('id')->on('table_center_mentor_assignment')
                    ->onDelete('cascade');
                $table->index(['assignment_id', 'is_read']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_mentor_messages');
        Schema::dropIfExists('table_center_mentor_notes');
        Schema::dropIfExists('table_center_mentor_assignment');
        Schema::dropIfExists('table_center_zoom_accounts');

        Schema::table('table_center_online_session', function (Blueprint $table) {
            $cols = ['zoom_meeting_id', 'zoom_account_id', 'meeting_platform',
                     'trang_thai', 'recording_url', 'actual_start_at', 'actual_end_at'];
            foreach ($cols as $col) {
                if (Schema::hasColumn('table_center_online_session', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
