<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddGuestActivationFieldsToSinhvien extends Migration
{
    public function up()
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            if (!Schema::hasColumn('table_sinhvien', 'email_otp_hash')) {
                $table->string('email_otp_hash')->nullable()->after('is_activated');
            }

            if (!Schema::hasColumn('table_sinhvien', 'email_otp_expires_at')) {
                $table->dateTime('email_otp_expires_at')->nullable()->after('email_otp_hash');
            }

            if (!Schema::hasColumn('table_sinhvien', 'email_verified_at')) {
                $table->dateTime('email_verified_at')->nullable()->after('email_otp_expires_at');
            }

            if (!Schema::hasColumn('table_sinhvien', 'temp_password_active')) {
                $table->tinyInteger('temp_password_active')->default(0)->after('email_verified_at');
            }

            if (!Schema::hasColumn('table_sinhvien', 'force_password_change')) {
                $table->tinyInteger('force_password_change')->default(0)->after('temp_password_active');
            }
        });
    }

    public function down()
    {
        Schema::table('table_sinhvien', function (Blueprint $table) {
            foreach ([
                'email_otp_hash',
                'email_otp_expires_at',
                'email_verified_at',
                'temp_password_active',
                'force_password_change',
            ] as $column) {
                if (Schema::hasColumn('table_sinhvien', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
}
