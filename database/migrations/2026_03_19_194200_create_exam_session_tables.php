<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Đợt thi — a scheduled exam event for a specific class section
        Schema::create('table_exam_session', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_id')->constrained('table_exam')->cascadeOnDelete(); // FK → table_exam
            $table->unsignedBigInteger('lophocphan_id');         // FK → table_lophocphan
            $table->dateTime('start_time')->nullable();           // Giờ mở thi
            $table->dateTime('end_time')->nullable();             // Giờ đóng thi
            $table->string('location', 255)->nullable();          // Địa điểm thi
            $table->integer('max_attempts')->default(1);          // Số lần thi tối đa
            $table->enum('grading_policy', ['highest', 'latest', 'average'])->default('highest');
            $table->enum('status', ['scheduled', 'open', 'closed'])->default('scheduled');
            $table->string('created_by', 100)->nullable();        // admin/gv email
            $table->text('notes')->nullable();                    // Ghi chú
            $table->timestamps();

            $table->index('status');
            $table->index('lophocphan_id');
        });

        // Người coi thi cho từng đợt thi
        Schema::create('table_exam_session_proctor', function (Blueprint $table) {
            $table->id();
            $table->foreignId('exam_session_id')->constrained('table_exam_session')->cascadeOnDelete();
            $table->string('email', 100);                        // GV email
            $table->string('name', 255)->nullable();              // Tên GV (cached)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_exam_session_proctor');
        Schema::dropIfExists('table_exam_session');
    }
};
