<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create the curriculum archive import registry.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('center_curriculum_archive_imports', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('owner');
            $table->string('original_name');
            $table->string('r2_key');
            $table->unsignedBigInteger('size');
            $table->string('status', 24);
            $table->json('items')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();
            $table->index(['owner', 'created_at']);
        });
    }

    /**
     * Remove the curriculum archive import registry.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('center_curriculum_archive_imports');
    }
};
