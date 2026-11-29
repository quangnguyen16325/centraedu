<?php

namespace Tests\Unit\Center\Concerns;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

trait CreatesNotificationSettingSchema
{
    /**
     * Run the real email template and settings migrations on an in-memory SQLite database.
     *
     * @return void
     */
    protected function createNotificationSettingSchema(): void
    {
        config()->set('app.key', 'base64:' . base64_encode(str_repeat('k', 32)));
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        foreach ([
            '2026_08_04_150000_create_center_email_templates_table.php',
            '2026_08_05_140000_add_language_to_center_email_templates_table.php',
            '2026_11_16_090000_seed_default_center_email_templates.php',
            '2026_11_17_220000_add_category_and_system_templates_to_center_email_templates.php',
            '2026_11_17_220100_create_table_center_notification_settings.php',
        ] as $migration) {
            (require base_path('database/migrations/' . $migration))->up();
        }

        Schema::create('table_center_notification', function (Blueprint $table): void {
            $table->id();
            $table->string('title');
            $table->text('content')->nullable();
            $table->string('loai')->nullable();
            $table->string('hinh_thuc')->nullable();
            $table->string('target')->nullable();
            $table->string('masv')->nullable();
            $table->unsignedBigInteger('gv_id')->nullable();
            $table->unsignedBigInteger('center_lhp_id')->nullable();
            $table->string('sent_by')->nullable();
            $table->unsignedInteger('email_sent_count')->default(0);
            $table->timestamps();
        });
        Schema::create('table_sinhvien', function (Blueprint $table): void {
            $table->string('masv')->primary();
            $table->string('hodem')->nullable();
            $table->string('ten')->nullable();
            $table->string('email')->nullable();
        });
        Schema::create('table_giangvien', function (Blueprint $table): void {
            $table->id();
            $table->string('hodem')->nullable();
            $table->string('ten')->nullable();
            $table->string('email')->nullable();
        });
        Schema::create('table_center_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->string('ten_lop');
            $table->string('ma_lop')->nullable();
            $table->unsignedBigInteger('id_gv')->nullable();
            $table->unsignedBigInteger('id_gv2')->nullable();
        });
        Schema::create('table_center_sv_lophocphan', function (Blueprint $table): void {
            $table->id();
            $table->string('masv');
            $table->unsignedBigInteger('center_lhp_id');
            $table->integer('trang_thai')->default(0);
        });
        Schema::create('table_settings', function (Blueprint $table): void {
            $table->id();
            $table->string('key');
            $table->text('value')->nullable();
        });

        DB::table('table_settings')->insert(['key' => 'company.name', 'value' => 'Trung tâm ABC']);
        DB::table('table_giangvien')->insert([
            ['id' => 7, 'hodem' => 'Trần Thị', 'ten' => 'Mai', 'email' => 'mai.gv@example.com'],
            ['id' => 8, 'hodem' => 'Lê Văn', 'ten' => 'Hùng', 'email' => 'hung.gv@example.com'],
        ]);
        DB::table('table_center_lophocphan')->insert([
            'id' => 21, 'ten_lop' => 'Tiếng Nhật N4', 'ma_lop' => 'N4-K12', 'id_gv' => 7, 'id_gv2' => 8,
        ]);
        DB::table('table_sinhvien')->insert([
            ['masv' => 'HV001', 'hodem' => 'Nguyễn', 'ten' => 'An', 'email' => 'an@example.com'],
            ['masv' => 'HV002', 'hodem' => 'Phạm', 'ten' => 'Bình', 'email' => 'binh@example.com'],
            ['masv' => 'HV003', 'hodem' => 'Võ', 'ten' => 'Chi', 'email' => ''],
            ['masv' => 'HV004', 'hodem' => 'Đỗ', 'ten' => 'Dũng', 'email' => 'dung@example.com'],
        ]);
        DB::table('table_center_sv_lophocphan')->insert([
            ['masv' => 'HV001', 'center_lhp_id' => 21, 'trang_thai' => 0],
            ['masv' => 'HV002', 'center_lhp_id' => 21, 'trang_thai' => 0],
            ['masv' => 'HV003', 'center_lhp_id' => 21, 'trang_thai' => 0],
            ['masv' => 'HV004', 'center_lhp_id' => 21, 'trang_thai' => 1],
        ]);
    }

    /**
     * Update one stored setting.
     *
     * @param string $event
     * @param string $recipient
     * @param bool $inApp
     * @param bool $email
     * @param string|null $templateCode
     *
     * @return void
     */
    protected function setNotificationSetting(
        string $event,
        string $recipient,
        bool $inApp,
        bool $email,
        ?string $templateCode = null
    ): void {
        DB::table('table_center_notification_settings')
            ->where('event_key', $event)
            ->where('recipient', $recipient)
            ->update([
                'in_app_enabled' => $inApp,
                'email_enabled' => $email,
                'email_template_id' => $templateCode
                    ? DB::table('table_center_email_templates')->where('code', $templateCode)->value('id')
                    : null,
            ]);
    }
}
