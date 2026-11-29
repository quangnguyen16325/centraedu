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
        if (!Schema::hasColumn(EmailTemplateConstants::TABLE, 'category')) {
            Schema::table(EmailTemplateConstants::TABLE, function (Blueprint $table) {
                $table->string('category', 30)->default(EmailTemplateConstants::CATEGORY_CAMPAIGN)->after('language');
                $table->index('category');
            });
        }

        $now = now();

        foreach (CenterNotificationSettingConstants::DEFAULT_EMAIL_TEMPLATES as $template) {
            DB::table(EmailTemplateConstants::TABLE)->insertOrIgnore([
                'code' => $template['code'],
                'language' => EmailTemplateConstants::LANGUAGE_VI,
                'category' => EmailTemplateConstants::CATEGORY_SYSTEM,
                'name' => $template['name'],
                'subject' => $template['subject'],
                'body' => $template['body'],
                'status' => EmailTemplateConstants::STATUS_ACTIVE,
                'created_by' => CenterNotificationSettingConstants::SEED_CREATED_BY,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table(EmailTemplateConstants::TABLE)
            ->where('created_by', CenterNotificationSettingConstants::SEED_CREATED_BY)
            ->whereIn('code', array_column(CenterNotificationSettingConstants::DEFAULT_EMAIL_TEMPLATES, 'code'))
            ->delete();

        if (Schema::hasColumn(EmailTemplateConstants::TABLE, 'category')) {
            Schema::table(EmailTemplateConstants::TABLE, function (Blueprint $table) {
                $table->dropIndex(['category']);
                $table->dropColumn('category');
            });
        }
    }
};
