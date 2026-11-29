<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Create immutable program revision history.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_program_revisions', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedInteger('revision_number');
            $table->string('title', 255);
            $table->text('change_note')->nullable();
            $table->longText('snapshot_json');
            $table->longText('files_manifest_json');
            $table->char('snapshot_sha256', 64);
            $table->unsignedInteger('missing_reference_count')->default(0);
            $table->string('published_by', 100);
            $table->timestamp('published_at');
            $table->timestamps();

            $table->unique(['program_id', 'revision_number'], 'center_program_revision_number_unique');
            $table->foreign('program_id', 'center_program_revision_program_fk')
                ->references('id')
                ->on('table_center_program')
                ->restrictOnDelete();
        });

        Schema::table('table_center_program', function (Blueprint $table): void {
            $table->unsignedBigInteger('current_revision_id')->nullable()->after('version_id');
            $table->index('current_revision_id', 'center_program_current_revision_index');
        });
    }

    /**
     * Remove revision storage introduced by this migration.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('table_center_program', function (Blueprint $table): void {
            $table->dropIndex('center_program_current_revision_index');
            $table->dropColumn('current_revision_id');
        });

        Schema::dropIfExists('table_center_program_revisions');
    }
};
