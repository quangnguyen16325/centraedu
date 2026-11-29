<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_ai_document_chunks')) {
            Schema::create('table_center_ai_document_chunks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tailieu_id')->index();
                $table->unsignedBigInteger('program_id')->nullable()->index();
                $table->string('document_title', 255);
                $table->string('file_name', 255)->nullable();
                $table->unsignedInteger('chunk_index')->default(0);
                $table->string('section_heading', 255)->nullable();
                $table->mediumText('content');
                $table->mediumText('content_normalized');
                $table->unsignedInteger('token_estimate')->default(0);
                $table->string('content_hash', 64)->nullable()->index();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('table_center_ai_conversations')) {
            Schema::create('table_center_ai_conversations', function (Blueprint $table) {
                $table->id();
                $table->string('masv', 64)->index();
                $table->unsignedBigInteger('center_lhp_id')->nullable()->index();
                $table->string('title', 255)->default('Cuộc trò chuyện mới');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('table_center_ai_messages')) {
            Schema::create('table_center_ai_messages', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('conversation_id')->index();
                $table->string('role', 20);
                $table->longText('content');
                $table->longText('citations_json')->nullable();
                $table->string('provider_used', 64)->nullable();
                $table->string('model_used', 120)->nullable();
                $table->unsignedInteger('latency_ms')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('table_center_ai_quiz_analyses')) {
            Schema::create('table_center_ai_quiz_analyses', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('attempt_id')->unique();
                $table->unsignedBigInteger('quiz_id')->index();
                $table->string('masv', 64)->index();
                $table->unsignedInteger('wrong_count')->default(0);
                $table->unsignedInteger('total_questions')->default(0);
                $table->longText('summary_markdown');
                $table->longText('weak_topics_json')->nullable();
                $table->longText('question_feedback_json')->nullable();
                $table->longText('recommended_docs_json')->nullable();
                $table->string('provider_used', 64)->nullable();
                $table->string('model_used', 120)->nullable();
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_ai_quiz_analyses');
        Schema::dropIfExists('table_center_ai_messages');
        Schema::dropIfExists('table_center_ai_conversations');
        Schema::dropIfExists('table_center_ai_document_chunks');
    }
};
