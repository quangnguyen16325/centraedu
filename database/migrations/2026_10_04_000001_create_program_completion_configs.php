<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add reusable completion rules without changing existing programs.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_program_completion_configs', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 150);
            $table->string('program_line', 20);
            $table->unsignedTinyInteger('attendance_percent')->nullable();
            $table->unsignedTinyInteger('homework_percent')->nullable();
            $table->unsignedTinyInteger('midterm_percent')->nullable();
            $table->unsignedTinyInteger('final_percent')->nullable();
            $table->timestamps();
        });

        Schema::table('table_center_program', function (Blueprint $table): void {
            $table->unsignedBigInteger('completion_config_id')->nullable();
            $table->foreign('completion_config_id', 'center_program_completion_config_fk')
                ->references('id')->on('table_center_program_completion_configs');
        });
    }

    /**
     * Remove completion configuration storage.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table): void {
            $table->dropForeign('center_program_completion_config_fk');
            $table->dropColumn('completion_config_id');
        });
        Schema::dropIfExists('table_center_program_completion_configs');
    }
};
