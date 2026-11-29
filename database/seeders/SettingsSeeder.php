<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run()
    {
        $settings = [
            // --- App ---
            ['key' => 'app.base_url',       'value' => 'https://daotao.vku.udn.vn', 'label' => 'Base URL hệ thống',       'group' => 'app'],
            ['key' => 'app.elearning_url',  'value' => 'https://elearning.vku.udn.vn', 'label' => 'URL Elearning',        'group' => 'app'],
            ['key' => 'app.school_name',    'value' => 'Trường ĐH CNTT&TT Việt - Hàn', 'label' => 'Tên trường',          'group' => 'app'],
            ['key' => 'app.logo_url',       'value' => '/public/images/sict2.jpg', 'label' => 'URL ảnh logo/banner',     'group' => 'app'],
            ['key' => 'app.bg_colors',      'value' => '["335237","4d5233","523333","334552","335237","334b52","524833","52334d","335237","4d5233","523333","334552","335237","334b52","524833","52334d","335237","4d5233","523333","334552","335237","334b52","524833","52334d"]', 'label' => 'Mảng màu nền TKB (JSON)', 'group' => 'app'],

            // --- Email ---
            ['key' => 'email.domain',             'value' => 'vku.udn.vn',                  'label' => 'Domain email',              'group' => 'email'],
            ['key' => 'email.sender',             'value' => 'no_reply@vku.udn.vn',         'label' => 'Email gửi (SMTP username)', 'group' => 'email'],
            ['key' => 'email.daotao',             'value' => 'daotao@vku.udn.vn',           'label' => 'Email Phòng Đào tạo',       'group' => 'email'],
            ['key' => 'email.thanhtraphapche',    'value' => 'thanhtraphapche@vku.udn.vn',  'label' => 'Email Thanh tra Pháp chế',  'group' => 'email'],
            ['key' => 'email.bcc_admin',          'value' => 'natuan@vku.udn.vn',           'label' => 'Email BCC Admin hệ thống',  'group' => 'email'],
            ['key' => 'email.ctsv',               'value' => 'phbinh@vku.udn.vn',           'label' => 'Email Phòng CTSV',          'group' => 'email'],

            // --- Cache servers ---
            ['key' => 'cache.dk_servers',   'value' => 'dk1.vku.udn.vn,dk2.vku.udn.vn,dk3.vku-udn.edu.vn', 'label' => 'Danh sách DK server cache (phân cách bằng dấu phẩy)', 'group' => 'cache'],
        ];

        foreach ($settings as $setting) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => $setting['key']],
                array_merge($setting, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
