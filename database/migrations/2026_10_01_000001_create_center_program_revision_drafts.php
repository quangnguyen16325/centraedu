<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create editable program revision drafts.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_program_revision_drafts', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('base_revision_id')->nullable();
            $table->string('title', 255);
            $table->longText('payload_json');
            $table->longText('editor_state_json');
            $table->char('payload_sha256', 64);
            $table->string('saved_by', 100);
            $table->timestamps();

            $table->unique('program_id', 'center_program_revision_draft_program_unique');
            $table->index('base_revision_id', 'center_program_revision_draft_base_index');
            $table->foreign('program_id', 'center_program_revision_draft_program_fk')
                ->references('id')
                ->on('table_center_program')
                ->cascadeOnDelete();
            $table->foreign('base_revision_id', 'center_program_revision_draft_base_fk')
                ->references('id')
                ->on('table_center_program_revisions')
                ->nullOnDelete();
        });

        DB::table('table_center_program')
            ->where('trang_thai', 'draft')
            ->update(['trang_thai' => 'active']);
    }

    /**
     * Remove editable program revision drafts.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_program_revision_drafts');
    }
};
