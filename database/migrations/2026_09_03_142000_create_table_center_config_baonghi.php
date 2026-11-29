<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('table_center_config_baonghi')) {
            Schema::create('table_center_config_baonghi', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('center_id')->nullable()->index();
                $table->string('ten_cau_hinh');
                $table->string('pham_vi')->default('center');
                $table->json('target_ids')->nullable();
                $table->string('trang_thai')->default('public');
                $table->text('ghi_chu')->nullable();

                $table->boolean('hv_enable')->default(true);
                $table->integer('hv_min_advance_minutes')->default(120);
                $table->string('hv_approver_role')->default('admin');
                $table->integer('hv_max_leave_days')->nullable();
                $table->float('hv_max_leave_percent')->nullable();
                $table->integer('hv_max_consecutive_days')->nullable();
                $table->json('custom_rules_hv')->nullable();

                $table->boolean('gv_enable')->default(true);
                $table->integer('gv_min_advance_hours')->default(48);
                $table->string('gv_approver_role')->default('admin');
                $table->integer('gv_max_leave_days_monthly')->nullable();
                $table->float('gv_max_leave_percent')->nullable();
                $table->integer('gv_max_consecutive_days')->nullable();
                $table->json('custom_rules_gv')->nullable();

                $table->boolean('makeup_enable')->default(true);
                $table->integer('makeup_min_advance_days')->default(7);
                $table->string('makeup_creator_roles')->nullable();

                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('table_center_config_baonghi');
    }
};
