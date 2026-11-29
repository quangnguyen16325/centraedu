<?php

use App\Constants\CenterNotificationSettingConstants;
use App\Constants\EmailTemplateConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable(CenterNotificationSettingConstants::TABLE)) {
            Schema::create(CenterNotificationSettingConstants::TABLE, function (Blueprint $table) {
                $table->id();
                $table->string('event_key', 50);
                $table->string('recipient', 20);
                $table->boolean('in_app_enabled')->default(false);
                $table->boolean('email_enabled')->default(false);
                $table->unsignedBigInteger('email_template_id')->nullable();
                $table->string('updated_by', 191)->nullable();
                $table->timestamps();

                $table->unique(['event_key', 'recipient'], 'center_notification_settings_event_recipient_unique');
            });
        }

        $templateIds = DB::table(EmailTemplateConstants::TABLE)
            ->whereIn('code', array_filter(array_column(CenterNotificationSettingConstants::DEFAULT_SETTINGS, 'template_code')))
            ->pluck('id', 'code');
        $now = now();

        foreach (CenterNotificationSettingConstants::DEFAULT_SETTINGS as $setting) {
            DB::table(CenterNotificationSettingConstants::TABLE)->insertOrIgnore([
                'event_key' => $setting['event_key'],
                'recipient' => $setting['recipient'],
                'in_app_enabled' => $setting['in_app_enabled'],
                'email_enabled' => $setting['email_enabled'],
                'email_template_id' => $setting['template_code'] ? ($templateIds[$setting['template_code']] ?? null) : null,
                'updated_by' => CenterNotificationSettingConstants::SEED_CREATED_BY,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists(CenterNotificationSettingConstants::TABLE);
    }
};
