<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Store the last successful exam registration without replacing creation time.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::table('table_center_leads', function (Blueprint $table): void {
            $table->dateTime('last_registered_at')->nullable();
        });
    }

    /**
     * Remove the optional registration timestamp.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_leads', function (Blueprint $table): void {
            $table->dropColumn('last_registered_at');
        });
    }
};
