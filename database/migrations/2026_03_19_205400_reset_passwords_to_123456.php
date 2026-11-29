<?php

use Illuminate\Database\Migrations\Migration;

return new class () extends Migration {
    /**
     * Disabled: migrations must never reset production or fresh-install passwords to weak defaults.
     *
     * @return void
     */
    public function up(): void
    {
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
    }
};
