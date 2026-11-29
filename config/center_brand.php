<?php

$siteAssets = require __DIR__ . '/site_assets.php';

$centraEduBrand = [
    'site_code' => 'centra_edu',
    'jft_enabled' => true,
    'name' => 'Centra Edu',
    'mascot_name' => 'Centra AI',
    'website_url' => env('APP_URL', 'http://localhost:8001'),
    'exam_theme' => 'centra_edu',
    'tagline' => 'Nền tảng đào tạo thông minh & Tiếng Nhật ứng dụng',
    'logo' => 'images/centra/logo-centra-edu.webp',
    'logo_white' => 'images/centra/logo-centra-edu-white.webp',
    'favicon' => 'images/centra/favicon-centra-edu.png',
    'footer_name' => 'Centra Edu',
    'footer_variant' => 'default',
    'colors' => [
        'primary' => '#1E3A8A',
        'primary_dark' => '#172554',
        'primary_light' => '#3B82F6',
        'secondary' => '#0F766E',
        'accent' => '#06B6D4',
        'bg' => '#F8FAFC',
        'text' => '#0F172A',
        'nav_bg' => '#FFFFFF',
        'footer_bg' => '#0F172A',
    ],
    'login' => [
        'title' => 'Centra Edu — Hệ thống đào tạo thông minh',
        'logo' => 'images/centra/logo-centra-edu.webp',
        'logo_dark' => 'images/centra/logo-centra-edu-white.webp',
        'favicon' => 'images/centra/favicon-centra-edu.png',
        'admin_background' => $siteAssets['public_images_background_kotora_login'],
        'teacher_background' => $siteAssets['public_images_background_kotora_login_gv'],
        'student_background' => $siteAssets['public_images_background_kotora_login_sv'],
    ],
];

return [
    'exam_materials_url' => '#centra-edu-support',
    'default_site' => 'centra_edu',
    'sites' => [
        'centra_edu' => $centraEduBrand,
        'edura' => $centraEduBrand,
        'kotora' => $centraEduBrand,
    ],
    'hosts' => [
        'localhost' => $centraEduBrand,
        '127.0.0.1' => $centraEduBrand,
        'centra-edu.test' => $centraEduBrand,
        'centra-edu.local' => $centraEduBrand,
    ],
    'local_center_hosts' => ['localhost', '127.0.0.1', 'centra-edu.test', 'centra-edu.local'],
];
