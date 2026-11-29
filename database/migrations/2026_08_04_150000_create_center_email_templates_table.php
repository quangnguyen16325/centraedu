<?php

use App\Constants\EmailTemplateConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create(EmailTemplateConstants::TABLE, function (Blueprint $table) {
            $table->id();
            $table->string('code', 100)->nullable()->unique();
            $table->string('language', 10)->default(EmailTemplateConstants::LANGUAGE_VI);
            $table->string('name', 255);
            $table->string('subject', 255);
            $table->longText('body')->nullable();
            $table->string('status', 30)->default(EmailTemplateConstants::STATUS_ACTIVE);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('name');
            $table->index('language');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(EmailTemplateConstants::TABLE);
    }
};
