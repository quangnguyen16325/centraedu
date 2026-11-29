<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ─── Pivot: khóa học ↔ chương trình (many-to-many) ───
        if (!Schema::hasTable('table_center_khoa_hoc_program')) {
            Schema::create('table_center_khoa_hoc_program', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('khoa_hoc_id');
                $table->unsignedBigInteger('program_id');
                $table->integer('thu_tu')->default(0);
                $table->timestamps();
                $table->unique(['khoa_hoc_id', 'program_id']);
                $table->foreign('khoa_hoc_id')->references('id')->on('table_center_khoa_hoc')->cascadeOnDelete();
                $table->foreign('program_id')->references('id')->on('table_center_program')->cascadeOnDelete();
            });
        }

        // Migrate existing 1:1 program_id data into pivot table
        $existing = DB::table('table_center_khoa_hoc')
            ->whereNotNull('program_id')
            ->select('id', 'program_id')
            ->get();

        foreach ($existing as $row) {
            DB::table('table_center_khoa_hoc_program')->updateOrInsert(
                ['khoa_hoc_id' => $row->id, 'program_id' => $row->program_id],
                ['thu_tu' => 0, 'created_at' => now(), 'updated_at' => now()]
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_khoa_hoc_program');
    }
};
