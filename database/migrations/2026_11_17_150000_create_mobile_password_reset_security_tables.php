<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Constants\MobilePasswordResetConstants;

return new class() extends Migration {
    /**
     * Create isolated mobile password recovery state.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(MobilePasswordResetConstants::CHALLENGES, function (Blueprint $table): void {
            $table->char('email_key', 64)->primary();
            $table->uuid('request_id');
            $table->string('token')->nullable();
            $table->unsignedTinyInteger('failures')->default(0);
            $table->timestamp('created_at')->index();
        });
        Schema::create(MobilePasswordResetConstants::LIMITS, function (Blueprint $table): void {
            $table->char('key', 64)->primary();
            $table->unsignedInteger('hits')->default(0);
            $table->unsignedBigInteger('expires_at')->index();
        });
    }

    /**
     * Remove isolated mobile password recovery state.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(MobilePasswordResetConstants::CHALLENGES);
        Schema::dropIfExists(MobilePasswordResetConstants::LIMITS);
    }
};
