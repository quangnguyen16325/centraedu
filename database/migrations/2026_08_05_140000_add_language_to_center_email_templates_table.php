<?php

use App\Constants\EmailTemplateConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable(EmailTemplateConstants::TABLE)) {
            return;
        }

        if (Schema::hasColumn(EmailTemplateConstants::TABLE, 'language')) {
            return;
        }

        Schema::table(EmailTemplateConstants::TABLE, function (Blueprint $table) {
            $table->string('language', 10)
                ->default(EmailTemplateConstants::LANGUAGE_VI)
                ->after('code');
            $table->index('language');
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable(EmailTemplateConstants::TABLE)) {
            return;
        }

        if (!Schema::hasColumn(EmailTemplateConstants::TABLE, 'language')) {
            return;
        }

        Schema::table(EmailTemplateConstants::TABLE, function (Blueprint $table) {
            $table->dropIndex(['language']);
            $table->dropColumn('language');
        });
    }
};
