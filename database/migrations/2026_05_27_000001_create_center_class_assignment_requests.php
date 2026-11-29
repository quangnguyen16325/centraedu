<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('table_center_class_assignment_requests')) {
            return;
        }

        Schema::create('table_center_class_assignment_requests', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('lead_id')->nullable();
            $table->unsignedBigInteger('khoa_hoc_id');
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('order_code', 100)->nullable();
            $table->string('student_name', 255)->nullable();
            $table->string('course_name', 255)->nullable();
            $table->json('requested_class_ids')->nullable();
            $table->enum('trang_thai', ['pending', 'processing', 'assigned', 'cancelled'])->default('pending');
            $table->unsignedBigInteger('assigned_class_id')->nullable();
            $table->string('handled_by', 100)->nullable();
            $table->timestamp('handled_at')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['masv', 'khoa_hoc_id', 'trang_thai'], 'idx_center_class_assign_student_course_state');
            $table->index(['khoa_hoc_id', 'trang_thai'], 'idx_center_class_assign_course_status');
            $table->index(['lead_id', 'order_id'], 'idx_center_class_assign_lead_order');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_class_assignment_requests');
    }
};
