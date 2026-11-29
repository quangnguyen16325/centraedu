<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('table_hls_keys', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('baigiang_id')->unique();
            $table->longText('encryption_key'); // Encrypted string
            $table->string('iv', 32)->nullable();
            $table->timestamps();

            $table->foreign('baigiang_id', 'fk_hls_keys_baigiang_id')
                ->references('id')
                ->on('table_center_baigiang')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_hls_keys');
    }
};
