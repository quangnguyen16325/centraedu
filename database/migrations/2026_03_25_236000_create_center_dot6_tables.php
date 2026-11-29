<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->ensureHomeworkSubmissionTable();
        $this->ensureTeacherRulesTable();
        $this->ensureProgramReviewTable();
        $this->ensureTrainingOfficeTable();
        $this->ensureCompanyTable();
        $this->ensureLmsConfigTable();
    }

    public function down(): void
    {
        // Migration nay duoc dung de dong bo schema tren cac moi truong co DB
        // khong dong nhat, nen khong drop bang khi rollback de tranh mat du lieu.
    }

    private function ensureHomeworkSubmissionTable(): void
    {
        if (!Schema::hasTable('table_center_baitap_nop')) {
            Schema::create('table_center_baitap_nop', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('baitap_id');
                $table->string('masv', 20);
                $table->text('noi_dung_bai_lam')->nullable();
                $table->string('file_dinh_kem', 500)->nullable();
                $table->decimal('diem', 5, 2)->nullable();
                $table->text('nhan_xet')->nullable();
                $table->dateTime('ngay_nop')->nullable();
                $table->dateTime('ngay_cham')->nullable();
                $table->timestamps();

                $table->index(['baitap_id', 'masv']);
            });

            return;
        }

        Schema::table('table_center_baitap_nop', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_baitap_nop', 'noi_dung_bai_lam')) {
                $table->text('noi_dung_bai_lam')->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'file_dinh_kem')) {
                $table->string('file_dinh_kem', 500)->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'diem')) {
                $table->decimal('diem', 5, 2)->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'nhan_xet')) {
                $table->text('nhan_xet')->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'ngay_nop')) {
                $table->dateTime('ngay_nop')->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'ngay_cham')) {
                $table->dateTime('ngay_cham')->nullable();
            }
            if (!Schema::hasColumn('table_center_baitap_nop', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    private function ensureTeacherRulesTable(): void
    {
        if (!Schema::hasTable('table_center_quydinh_gv')) {
            Schema::create('table_center_quydinh_gv', function (Blueprint $table) {
                $table->id();
                $table->string('ten', 255);
                $table->text('noi_dung')->nullable();
                $table->enum('loai', ['gio_day', 'cham_cong', 'quy_che', 'khac'])->default('quy_che');
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('table_center_quydinh_gv', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_quydinh_gv', 'ten')) {
                $table->string('ten', 255)->nullable();
            }
            if (!Schema::hasColumn('table_center_quydinh_gv', 'loai')) {
                $table->enum('loai', ['gio_day', 'cham_cong', 'quy_che', 'khac'])->default('quy_che');
            }
            if (!Schema::hasColumn('table_center_quydinh_gv', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('table_center_quydinh_gv', 'created_by')) {
                $table->string('created_by', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_quydinh_gv', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });

        if (Schema::hasColumn('table_center_quydinh_gv', 'title') && Schema::hasColumn('table_center_quydinh_gv', 'ten')) {
            DB::table('table_center_quydinh_gv')
                ->where(function ($query) {
                    $query->whereNull('ten')->orWhere('ten', '');
                })
                ->whereNotNull('title')
                ->update(['ten' => DB::raw('title')]);
        }
    }

    private function ensureProgramReviewTable(): void
    {
        if (!Schema::hasTable('table_center_dg_chuongtrinh')) {
            Schema::create('table_center_dg_chuongtrinh', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('program_id')->nullable();
                $table->string('masv', 20);
                $table->unsignedTinyInteger('rating')->default(5);
                $table->text('nhan_xet')->nullable();
                $table->text('diem_manh')->nullable();
                $table->text('diem_yeu')->nullable();
                $table->text('de_xuat')->nullable();
                $table->timestamps();

                $table->index('masv');
            });

            return;
        }

        Schema::table('table_center_dg_chuongtrinh', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'program_id')) {
                $table->unsignedBigInteger('program_id')->nullable();
            }
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'rating')) {
                $table->unsignedTinyInteger('rating')->default(5);
            }
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'diem_manh')) {
                $table->text('diem_manh')->nullable();
            }
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'diem_yeu')) {
                $table->text('diem_yeu')->nullable();
            }
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'de_xuat')) {
                $table->text('de_xuat')->nullable();
            }
            if (!Schema::hasColumn('table_center_dg_chuongtrinh', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    private function ensureTrainingOfficeTable(): void
    {
        if (!Schema::hasTable('table_center_phong_dt')) {
            Schema::create('table_center_phong_dt', function (Blueprint $table) {
                $table->id();
                $table->string('ho_ten', 200);
                $table->string('email', 200)->nullable();
                $table->string('sdt', 20)->nullable();
                $table->string('chuc_vu', 200)->nullable();
                $table->string('phong_ban', 200)->nullable()->default('Phòng Đào tạo');
                $table->text('ghi_chu')->nullable();
                $table->boolean('trang_thai')->default(true);
                $table->string('created_by', 100)->nullable();
                $table->timestamps();

                $table->index('email');
            });

            return;
        }

        Schema::table('table_center_phong_dt', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_phong_dt', 'ghi_chu')) {
                $table->text('ghi_chu')->nullable();
            }
            if (!Schema::hasColumn('table_center_phong_dt', 'trang_thai') && !Schema::hasColumn('table_center_phong_dt', 'is_active')) {
                $table->boolean('trang_thai')->default(true);
            }
            if (!Schema::hasColumn('table_center_phong_dt', 'created_by')) {
                $table->string('created_by', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_phong_dt', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    private function ensureCompanyTable(): void
    {
        if (!Schema::hasTable('table_center_doanh_nghiep')) {
            Schema::create('table_center_doanh_nghiep', function (Blueprint $table) {
                $table->id();
                $table->string('ten', 255);
                $table->string('ma_dn', 50)->nullable();
                $table->string('dia_chi', 500)->nullable();
                $table->string('nguoi_lien_he', 100)->nullable();
                $table->string('email', 100)->nullable();
                $table->string('sdt', 20)->nullable();
                $table->text('mo_ta')->nullable();
                $table->string('linh_vuc', 200)->nullable();
                $table->boolean('is_active')->default(true);
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('table_center_doanh_nghiep', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'ma_dn')) {
                $table->string('ma_dn', 50)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'dia_chi')) {
                $table->string('dia_chi', 500)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'nguoi_lien_he')) {
                $table->string('nguoi_lien_he', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'email')) {
                $table->string('email', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'sdt')) {
                $table->string('sdt', 20)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'mo_ta')) {
                $table->text('mo_ta')->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'linh_vuc')) {
                $table->string('linh_vuc', 200)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'created_by')) {
                $table->string('created_by', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_doanh_nghiep', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }

    private function ensureLmsConfigTable(): void
    {
        if (!Schema::hasTable('table_center_lms_config')) {
            Schema::create('table_center_lms_config', function (Blueprint $table) {
                $table->id();
                $table->string('ten_he_thong', 255);
                $table->string('loai', 50)->default('moodle');
                $table->string('api_url', 500)->nullable();
                $table->string('api_key', 255)->nullable();
                $table->text('api_secret')->nullable();
                $table->text('cau_hinh_json')->nullable();
                $table->boolean('is_active')->default(true);
                $table->timestamp('last_sync')->nullable();
                $table->string('created_by', 100)->nullable();
                $table->timestamps();
            });

            return;
        }

        Schema::table('table_center_lms_config', function (Blueprint $table) {
            if (!Schema::hasColumn('table_center_lms_config', 'api_secret')) {
                $table->text('api_secret')->nullable();
            }
            if (!Schema::hasColumn('table_center_lms_config', 'cau_hinh_json')) {
                $table->text('cau_hinh_json')->nullable();
            }
            if (!Schema::hasColumn('table_center_lms_config', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (!Schema::hasColumn('table_center_lms_config', 'last_sync')) {
                $table->timestamp('last_sync')->nullable();
            }
            if (!Schema::hasColumn('table_center_lms_config', 'created_by')) {
                $table->string('created_by', 100)->nullable();
            }
            if (!Schema::hasColumn('table_center_lms_config', 'updated_at')) {
                $table->timestamp('updated_at')->nullable();
            }
        });
    }
};
