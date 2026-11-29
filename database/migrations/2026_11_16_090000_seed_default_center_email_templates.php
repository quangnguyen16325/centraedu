<?php

use App\Constants\EmailTemplateConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        foreach (EmailTemplateConstants::DEFAULT_CAMPAIGN_TEMPLATES as $template) {
            DB::table(EmailTemplateConstants::TABLE)->insertOrIgnore([
                'code' => $template['code'],
                'language' => EmailTemplateConstants::LANGUAGE_VI,
                'name' => $template['name'],
                'subject' => $template['subject'],
                'body' => $template['body'],
                'status' => EmailTemplateConstants::STATUS_ACTIVE,
                'created_by' => 'system:a3121',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        DB::table(EmailTemplateConstants::TABLE)
            ->where('created_by', 'system:a3121')
            ->whereIn('code', array_column(EmailTemplateConstants::DEFAULT_CAMPAIGN_TEMPLATES, 'code'))
            ->delete();
    }
};
