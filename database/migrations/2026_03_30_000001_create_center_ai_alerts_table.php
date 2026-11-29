<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('table_center_ai_alerts')) {
            Schema::create('table_center_ai_alerts', function (Blueprint $table) {
                $table->id();
                $table->string('alert_type', 50); // at_risk_student, low_attendance_class, instructor_overload, exam_anomaly, enrollment_drop, inactive_student, deadline_approaching, failing_student
                $table->string('severity', 20)->default('info'); // info, warning, critical
                $table->string('target_type', 30); // student, class, instructor
                $table->string('target_id', 50);
                $table->string('title');
                $table->text('description')->nullable();
                $table->json('data_snapshot')->nullable();
                $table->boolean('is_read')->default(false);
                $table->boolean('is_resolved')->default(false);
                $table->timestamps();
                $table->index(['alert_type', 'severity']);
                $table->index(['target_type', 'target_id']);
                $table->index('is_resolved');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('table_center_ai_alerts');
    }
};
