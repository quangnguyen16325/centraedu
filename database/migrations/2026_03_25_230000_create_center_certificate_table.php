<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('table_center_certificate', function (Blueprint $table) {
            $table->id();
            $table->string('masv', 20);
            $table->unsignedBigInteger('program_id')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('certificate_no', 50)->unique();   // Mã chứng chỉ
            $table->string('title', 255);                      // Tiêu đề chứng chỉ
            $table->date('issue_date');
            $table->string('issued_by', 100)->nullable();      // Email người cấp
            $table->enum('loai', ['completion', 'excellence', 'participation'])->default('completion');
            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['masv', 'program_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_certificate');
    }
};
