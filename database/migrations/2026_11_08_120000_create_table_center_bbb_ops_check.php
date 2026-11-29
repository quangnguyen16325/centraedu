<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create the BBB operations check state table.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_bbb_ops_check', function (Blueprint $table): void {
            $table->id();
            $table->string('check_key', 191)->unique();
            $table->string('label');
            $table->string('status', 16);
            $table->string('message', 500)->nullable();
            $table->unsignedInteger('latency_ms')->nullable();
            $table->unsignedInteger('consecutive_failures')->default(0);
            $table->timestamp('failing_since')->nullable();
            $table->timestamp('alerted_at')->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Drop the BBB operations check state table.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_bbb_ops_check');
    }
};
