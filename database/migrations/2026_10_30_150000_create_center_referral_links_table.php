<?php

use App\Constants\CenterReferralConstants;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Store reusable marketing links with an atomic duplicate constraint.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create(CenterReferralConstants::LINK_TABLE, function (Blueprint $table): void {
            $table->id();
            $table->char('url_hash', 64)->unique();
            $table->text('landing_url');
            $table->text('tracking_url');
            $table->string('utm_source', CenterReferralConstants::UTM_SOURCE_MAX_LENGTH);
            $table->string('utm_medium', CenterReferralConstants::UTM_MEDIUM_MAX_LENGTH);
            $table->string('utm_campaign', CenterReferralConstants::UTM_CAMPAIGN_MAX_LENGTH);
            $table->timestamps();
        });
    }

    /**
     * Remove the marketing link registry.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists(CenterReferralConstants::LINK_TABLE);
    }
};
