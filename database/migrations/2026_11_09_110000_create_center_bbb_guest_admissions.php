<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create the guest admission ledger for each BBB session.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_bbb_guest_admissions', function (Blueprint $table): void {
            $table->foreignId('session_id')->constrained('table_center_online_session')->cascadeOnDelete();
            $table->string('guest_id', 64);
            $table->primary(['session_id', 'guest_id']);
        });
    }

    /**
     * Drop the guest admission ledger.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bbb_guest_admissions');
    }
};
