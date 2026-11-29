<?php

use App\Constants\CompanyPolicyConstants;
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
        Schema::create(CompanyPolicyConstants::TABLE, function (Blueprint $table) {
            $table->id();
            $table->string('title', CompanyPolicyConstants::TITLE_MAX_LENGTH);
            $table->string('type', 50);
            $table->longText('content')->nullable();
            $table->string('status', 30)->default(CompanyPolicyConstants::STATUS_ACTIVE);
            $table->string('created_by', 100)->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('type');
            $table->index('title');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(CompanyPolicyConstants::TABLE);
    }
};
