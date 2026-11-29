<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        Schema::create('table_center_online_session_materials', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('source_type', 20);
            $table->unsignedBigInteger('source_id');
            $table->string('display_name', 255);
            $table->string('material_type', 20);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('assigned_by', 100)->nullable();
            $table->timestamps();

            $table->unique(
                ['online_session_id', 'source_type', 'source_id'],
                'session_material_source_unique'
            );
            $table->index(['online_session_id', 'sort_order'], 'session_material_sort_index');
            $table->foreign('online_session_id', 'session_material_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
        });

        Schema::create('table_center_online_session_presentations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->unsignedBigInteger('primary_material_id')->nullable();
            $table->unsignedBigInteger('active_material_id')->nullable();
            $table->unsignedInteger('current_page')->default(1);
            $table->unsignedBigInteger('sequence')->default(0);
            $table->timestamps();

            $table->unique('online_session_id', 'session_presentation_unique');
            $table->foreign('online_session_id', 'session_presentation_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
            $table->foreign('primary_material_id', 'session_presentation_primary_fk')
                ->references('id')
                ->on('table_center_online_session_materials')
                ->nullOnDelete();
            $table->foreign('active_material_id', 'session_presentation_active_fk')
                ->references('id')
                ->on('table_center_online_session_materials')
                ->nullOnDelete();
        });

        Schema::create('table_center_online_session_annotations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->unsignedBigInteger('material_id');
            $table->unsignedInteger('page');
            $table->longText('snapshot')->nullable();
            $table->unsignedBigInteger('revision')->default(0);
            $table->string('updated_by', 100)->nullable();
            $table->timestamps();

            $table->unique(
                ['online_session_id', 'material_id', 'page'],
                'session_annotation_page_unique'
            );
            $table->foreign('online_session_id', 'session_annotation_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
            $table->foreign('material_id', 'session_annotation_material_fk')
                ->references('id')
                ->on('table_center_online_session_materials')
                ->cascadeOnDelete();
        });

        Schema::create('table_center_online_session_notes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('online_session_id');
            $table->string('scope', 20);
            $table->string('owner_key', 150);
            $table->longText('content')->nullable();
            $table->unsignedBigInteger('revision')->default(0);
            $table->timestamps();

            $table->unique(
                ['online_session_id', 'scope', 'owner_key'],
                'session_note_owner_unique'
            );
            $table->foreign('online_session_id', 'session_note_session_fk')
                ->references('id')
                ->on('table_center_online_session')
                ->cascadeOnDelete();
        });

        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->boolean('student_can_annotate')
                ->default(false)
                ->after('enable_whiteboard');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_classroom_config', function (Blueprint $table) {
            $table->dropColumn('student_can_annotate');
        });

        Schema::dropIfExists('table_center_online_session_notes');
        Schema::dropIfExists('table_center_online_session_annotations');
        Schema::dropIfExists('table_center_online_session_presentations');
        Schema::dropIfExists('table_center_online_session_materials');
    }
};
