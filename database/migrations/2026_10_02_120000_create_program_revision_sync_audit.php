<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Add revision restore and class synchronization audit storage.
     *
     * @return void
     */
    public function up(): void
    {
        Schema::create('table_center_program_revision_restore_operations', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('from_revision_id');
            $table->unsignedBigInteger('target_revision_id');
            $table->string('performed_by', 100);
            $table->timestamps();

            $table->foreign('program_id', 'center_program_restore_program_fk')
                ->references('id')
                ->on('table_center_program')
                ->restrictOnDelete();
            $table->foreign('from_revision_id', 'center_program_restore_from_revision_fk')
                ->references('id')
                ->on('table_center_program_revisions')
                ->restrictOnDelete();
            $table->foreign('target_revision_id', 'center_program_restore_target_revision_fk')
                ->references('id')
                ->on('table_center_program_revisions')
                ->restrictOnDelete();
        });

        Schema::create('table_center_program_revision_sync_operations', function (Blueprint $table): void {
            $table->id();
            $table->uuid('idempotency_key');
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('target_revision_id');
            $table->string('mode', 30);
            $table->string('status', 30);
            $table->unsignedInteger('class_count')->default(0);
            $table->unsignedInteger('student_count')->default(0);
            $table->string('performed_by', 100);
            $table->longText('result_json')->nullable();
            $table->timestamps();

            $table->unique('idempotency_key', 'center_program_sync_idempotency_unique');

            $table->foreign('program_id', 'center_program_sync_program_fk')
                ->references('id')
                ->on('table_center_program')
                ->restrictOnDelete();
            $table->foreign('target_revision_id', 'center_program_sync_revision_fk')
                ->references('id')
                ->on('table_center_program_revisions')
                ->restrictOnDelete();
        });

        Schema::create('table_center_program_revision_sync_classes', function (Blueprint $table): void {
            $table->id();
            $table->unsignedBigInteger('operation_id');
            $table->unsignedBigInteger('class_id');
            $table->string('status', 30);
            $table->unsignedInteger('student_count')->default(0);
            $table->longText('before_curriculum_json')->nullable();
            $table->longText('progress_snapshot_json')->nullable();
            $table->text('error_message')->nullable();
            $table->timestamps();

            $table->unique(['operation_id', 'class_id'], 'center_program_sync_class_unique');
            $table->foreign('operation_id', 'center_program_sync_class_operation_fk')
                ->references('id')
                ->on('table_center_program_revision_sync_operations')
                ->cascadeOnDelete();
        });
    }

    /**
     * Remove revision synchronization audit storage.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::dropIfExists('table_center_program_revision_sync_classes');
        Schema::dropIfExists('table_center_program_revision_sync_operations');
        Schema::dropIfExists('table_center_program_revision_restore_operations');
    }
};
