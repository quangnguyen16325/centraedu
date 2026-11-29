<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_device_tokens')) {
            Schema::create('table_center_device_tokens', function (Blueprint $t) {
                $t->id();
                $t->string('user_type', 20)->index();
                $t->unsignedBigInteger('user_id');
                $t->string('device_token', 500);
                $t->string('platform', 10)->default('android');
                $t->string('device_name', 100)->nullable();
                $t->string('app_version', 20)->nullable();
                $t->timestamps();
                $t->index(['user_type', 'user_id']);
                $t->unique(['device_token']);
            });
        } else {
            Schema::table('table_center_device_tokens', function (Blueprint $t) {
                if (!Schema::hasColumn('table_center_device_tokens', 'device_name')) {
                    $t->string('device_name', 100)->nullable();
                }

                if (!Schema::hasColumn('table_center_device_tokens', 'app_version')) {
                    $t->string('app_version', 20)->nullable();
                }
            });
        }

        if (!Schema::hasTable('table_center_push_logs')) {
            Schema::create('table_center_push_logs', function (Blueprint $t) {
                $t->id();
                $t->string('type', 50)->index();
                $t->string('title');
                $t->text('body');
                $t->json('data')->nullable();
                $t->string('target_type', 30)->default('all');
                $t->json('target_ids')->nullable();
                $t->integer('sent_count')->default(0);
                $t->integer('failed_count')->default(0);
                $t->string('status', 20)->default('pending');
                $t->string('sender_type', 20)->nullable();
                $t->unsignedBigInteger('sender_id')->nullable();
                $t->timestamps();
            });
        }

        if (!Schema::hasTable('table_center_notifications')) {
            Schema::create('table_center_notifications', function (Blueprint $t) {
                $t->id();
                $t->string('user_type', 20)->index();
                $t->unsignedBigInteger('user_id');
                $t->string('type', 50)->default('general');
                $t->string('title');
                $t->text('body');
                $t->json('data')->nullable();
                $t->timestamp('read_at')->nullable();
                $t->timestamps();
                $t->index(['user_type', 'user_id', 'read_at']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_notifications');
        Schema::dropIfExists('table_center_push_logs');

        if (Schema::hasTable('table_center_device_tokens')) {
            Schema::table('table_center_device_tokens', function (Blueprint $t) {
                $columns = array_values(array_filter(
                    ['device_name', 'app_version'],
                    static fn (string $column): bool => Schema::hasColumn('table_center_device_tokens', $column)
                ));

                if (!empty($columns)) {
                    $t->dropColumn($columns);
                }
            });
        }
    }
};
