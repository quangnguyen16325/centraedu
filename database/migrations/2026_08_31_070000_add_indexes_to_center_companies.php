<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('table_center_doanh_nghiep', function (Blueprint $table): void {
            $table->unique('ma_dn', 'center_company_ma_dn_unique');
            $table->unique('email', 'center_company_email_unique');
            $table->index('ten', 'center_company_name_index');
            $table->index('nguoi_lien_he', 'center_company_contact_index');
            $table->index('sdt', 'center_company_phone_index');
            $table->index('linh_vuc', 'center_company_sector_index');
        });
    }

    public function down(): void
    {
        Schema::table('table_center_doanh_nghiep', function (Blueprint $table): void {
            $table->dropUnique('center_company_ma_dn_unique');
            $table->dropUnique('center_company_email_unique');
            $table->dropIndex('center_company_name_index');
            $table->dropIndex('center_company_contact_index');
            $table->dropIndex('center_company_phone_index');
            $table->dropIndex('center_company_sector_index');
        });
    }
};
