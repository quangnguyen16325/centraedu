<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_reviews')) {
            Schema::create('table_center_reviews', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('lead_id');
                $table->unsignedBigInteger('khoa_hoc_id');
                $table->tinyInteger('rating')->default(5); // 1-5
                $table->text('comment')->nullable();
                $table->boolean('is_approved')->default(true);
                $table->timestamps();
                $table->unique(['lead_id', 'khoa_hoc_id']);
                $table->index('khoa_hoc_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_reviews');
    }
};
