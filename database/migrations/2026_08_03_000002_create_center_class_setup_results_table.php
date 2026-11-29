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
        if (Schema::hasTable('table_center_class_setup_results')) {
            return;
        }

        Schema::create('table_center_class_setup_results', function (Blueprint $table): void {
            $table->id();
            $table->string('request_token', 36)->unique();
            $table->string('actor_key', 255)->index();
            $table->string('status', 20)->index();
            $table->unsignedBigInteger('class_id')->nullable()->index();
            $table->json('snapshot')->nullable();
            $table->text('error_message')->nullable();
            $table->unsignedInteger('session_count')->default(0);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_class_setup_results');
    }
};
