<?php

use App\Constants\CenterNotificationTemplateConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable(CenterNotificationTemplateConstants::TABLE)) {
            Schema::create(CenterNotificationTemplateConstants::TABLE, function (Blueprint $table) {
                $table->id();
                $table->string('name', CenterNotificationTemplateConstants::NAME_MAX_LENGTH);
                $table->string('title', CenterNotificationTemplateConstants::TITLE_MAX_LENGTH);
                $table->text('content');
                $table->string('loai', 20);
                $table->string('default_target', 50)->nullable();
                $table->string('created_by', 191)->nullable();
                $table->string('updated_by', 191)->nullable();
                $table->timestamps();
            });
        }

        if (DB::table(CenterNotificationTemplateConstants::TABLE)->exists()) {
            return;
        }

        $now = now();

        foreach (CenterNotificationTemplateConstants::DEFAULT_TEMPLATES as $template) {
            DB::table(CenterNotificationTemplateConstants::TABLE)->insert([
                'name' => $template['name'],
                'title' => $template['title'],
                'content' => $template['content'],
                'loai' => $template['loai'],
                'default_target' => $template['default_target'],
                'created_by' => CenterNotificationTemplateConstants::SEED_CREATED_BY,
                'updated_by' => CenterNotificationTemplateConstants::SEED_CREATED_BY,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists(CenterNotificationTemplateConstants::TABLE);
    }
};
