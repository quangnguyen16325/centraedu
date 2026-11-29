<?php

namespace Database\Seeders;

use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class CentraEduDemoSeeder extends Seeder
{
    private const DEMO_PASSWORD = 'Centra@2026';

    private const CREATED_BY = 'centra_edu_demo_seeder';

    /**
     * Seed Centra Edu brand settings and clean demo data for presentation and AI integration.
     *
     * @return void
     */
    public function run(): void
    {
        $this->seedBrandSettings();
        $this->seedSiteDomains();
        $this->sanitizeLegacyBrandTextInDb();

        $categoryId = $this->ensureJapaneseCategory();
        $teachers = $this->seedDemoTeachers();
        $students = $this->seedDemoStudents();
        $this->seedDemoAdmin();

        $programs = $this->seedDemoPrograms($categoryId);
        $courses = $this->seedDemoCourses($categoryId, $programs);
        $classes = $this->seedDemoClasses($programs, $courses, $teachers, $students);
        $materials = $this->seedDemoMaterialsAndPdfs($categoryId, $programs);

        $this->seedOnlineSessionsAndMaterials($classes, $materials);
        $this->seedQuizzesAndAttempts($classes, $students);
        $this->seedHomeworks($classes);
        $this->seedNotifications($classes, $students);
        $this->seedReviewsAndFaqs($courses, $programs, $students);

        Cache::forget('site_domain_map');
        Cache::forget('app_settings_all');
    }

    /**
     * Update application and center branding settings to Centra Edu.
     *
     * @return void
     */
    private function seedBrandSettings(): void
    {
        if (!Schema::hasTable('table_settings')) {
            return;
        }

        $now = Carbon::now();
        $settings = [
            ['key' => 'center.name', 'value' => 'Centra Edu', 'label' => 'Tên trung tâm', 'group' => 'center'],
            ['key' => 'center.tagline', 'value' => 'Nền tảng đào tạo thông minh & Tiếng Nhật ứng dụng', 'label' => 'Khẩu hiệu trung tâm', 'group' => 'center'],
            ['key' => 'center.logo_url', 'value' => '/images/centra/logo-centra-edu.webp', 'label' => 'Logo trung tâm', 'group' => 'center'],
            ['key' => 'center.favicon_url', 'value' => '/images/centra/favicon-centra-edu.png', 'label' => 'Favicon trung tâm', 'group' => 'center'],
            ['key' => 'center.primary_color', 'value' => '#1E3A8A', 'label' => 'Màu chủ đạo', 'group' => 'center'],
            ['key' => 'center.primary_dark', 'value' => '#172554', 'label' => 'Màu chủ đạo đậm', 'group' => 'center'],
            ['key' => 'center.primary_light', 'value' => '#3B82F6', 'label' => 'Màu chủ đạo nhạt', 'group' => 'center'],
            ['key' => 'center.secondary_color', 'value' => '#0F766E', 'label' => 'Màu phụ', 'group' => 'center'],
            ['key' => 'center.accent_color', 'value' => '#06B6D4', 'label' => 'Màu nhấn', 'group' => 'center'],
            ['key' => 'center.bg_color', 'value' => '#F8FAFC', 'label' => 'Màu nền', 'group' => 'center'],
            ['key' => 'center.text_color', 'value' => '#0F172A', 'label' => 'Màu chữ', 'group' => 'center'],
            ['key' => 'center.nav_bg', 'value' => '#FFFFFF', 'label' => 'Màu nền thanh điều hướng', 'group' => 'center'],
            ['key' => 'center.footer_bg', 'value' => '#0F172A', 'label' => 'Màu nền chân trang', 'group' => 'center'],
            ['key' => 'center.footer_text', 'value' => '© 2026 Centra Edu. All rights reserved.', 'label' => 'Chữ chân trang', 'group' => 'center'],
            ['key' => 'homepage.banner_title', 'value' => 'HỌC TIẾNG NHẬT THÔNG MINH CÙNG AI', 'label' => 'Tiêu đề banner trang chủ', 'group' => 'homepage'],
            ['key' => 'homepage.banner_description', 'value' => 'Lộ trình cá nhân hóa JLPT N5–N2 và giao tiếp ứng dụng tại Centra Edu', 'label' => 'Mô tả banner trang chủ', 'group' => 'homepage'],
            ['key' => 'app.name', 'value' => 'Centra Edu', 'label' => 'System Name', 'group' => 'general'],
            ['key' => 'app.school_name', 'value' => 'Học viện Đào tạo Thông minh Centra Edu', 'label' => 'School Name', 'group' => 'general'],
            ['key' => 'app.school_name_en', 'value' => 'Centra Edu Smart Learning Academy', 'label' => 'School Name (EN)', 'group' => 'general'],
            ['key' => 'app.page_title', 'value' => 'Centra Edu — Hệ thống đào tạo thông minh', 'label' => 'Default Page Title', 'group' => 'general'],
            ['key' => 'app.sidebar_brand', 'value' => 'Centra Edu', 'label' => 'Sidebar Brand Text', 'group' => 'appearance'],
            ['key' => 'app.footer_text', 'value' => '© 2026 Học viện Đào tạo Thông minh Centra Edu', 'label' => 'Footer Text', 'group' => 'appearance'],
            ['key' => 'app.logo_url', 'value' => '/images/centra/logo-centra-edu.webp', 'label' => 'Logo URL', 'group' => 'appearance'],
            ['key' => 'app.logo_mobile_url', 'value' => '/images/centra/logo-centra-square-dark.webp', 'label' => 'Logo Mobile URL', 'group' => 'appearance'],
            ['key' => 'app.base_url', 'value' => 'http://localhost:8001/', 'label' => 'Base URL hệ thống', 'group' => 'app'],
            ['key' => 'app.elearning_url', 'value' => 'http://localhost:8001/', 'label' => 'Elearning URL', 'group' => 'external_links'],
            ['key' => 'app.lms_url', 'value' => 'localhost:8001', 'label' => 'LMS URL', 'group' => 'external_links'],
            ['key' => 'app.support_email', 'value' => 'support@centra-edu.vn', 'label' => 'Support Email', 'group' => 'contact'],
            ['key' => 'app.phone', 'value' => '1900 6868', 'label' => 'Phone Number', 'group' => 'contact'],
            ['key' => 'app.address', 'value' => 'Khu Đô thị Công nghệ & Giáo dục Centra, Quận Ngũ Hành Sơn, Đà Nẵng', 'label' => 'Address (VN)', 'group' => 'contact'],
            ['key' => 'app.address_en', 'value' => 'Centra Tech & Education Urban Area, Ngu Hanh Son, Da Nang', 'label' => 'Address (EN)', 'group' => 'contact'],
            ['key' => 'email.domain', 'value' => 'centra-edu.vn', 'label' => 'Domain email', 'group' => 'email'],
            ['key' => 'email.sender', 'value' => 'noreply@centra-edu.vn', 'label' => 'Email gửi', 'group' => 'email'],
            ['key' => 'email.daotao', 'value' => 'daotao@centra-edu.vn', 'label' => 'Email Phòng Đào tạo', 'group' => 'email'],
            ['key' => 'email.ctsv', 'value' => 'hotro@centra-edu.vn', 'label' => 'Email Hỗ trợ Học viên', 'group' => 'email'],
            ['key' => 'email.bcc_admin', 'value' => 'admin@centra-edu.vn', 'label' => 'Email BCC Admin', 'group' => 'email'],
        ];

        foreach ($settings as $item) {
            DB::table('table_settings')->updateOrInsert(
                ['key' => $item['key']],
                [
                    'value' => $item['value'],
                    'label' => $item['label'],
                    'group' => $item['group'],
                    'updated_at' => $now,
                ]
            );
        }
    }

    /**
     * Configure local domain mappings for Centra Edu.
     *
     * @return void
     */
    private function seedSiteDomains(): void
    {
        if (!Schema::hasTable('table_options')) {
            return;
        }

        $domains = [
            'localhost' => 'Local Centra Edu center domain',
            '127.0.0.1' => 'Local loopback Centra Edu domain',
            'centra-edu.test' => 'Local Centra Edu test domain',
        ];

        foreach ($domains as $host => $desc) {
            $existing = DB::table('table_options')
                ->where('function', 'site_domain')
                ->where('value1', $host)
                ->first();

            if ($existing) {
                DB::table('table_options')->where('id', $existing->id)->update([
                    'mota' => $desc,
                    'value2' => 'center',
                    'trangthai' => 1,
                ]);
            } else {
                $nextId = (int)DB::table('table_options')->max('id') + 1;
                DB::table('table_options')->insert([
                    'id' => $nextId,
                    'function' => 'site_domain',
                    'mota' => $desc,
                    'value1' => $host,
                    'value2' => 'center',
                    'trangthai' => 1,
                ]);
            }
        }
    }

    /**
     * Replace legacy brand names in email templates, company policies, and FAQs.
     *
     * @return void
     */
    private function sanitizeLegacyBrandTextInDb(): void
    {
        $replacements = [
            'KOTORA NJES' => 'Centra Edu',
            'Kotora NJES' => 'Centra Edu',
            'KOTORA' => 'CENTRA EDU',
            'Kotora' => 'Centra Edu',
            'kotora.edu.vn' => 'centra-edu.vn',
            'EDURA' => 'CENTRA EDU',
            'Edura' => 'Centra Edu',
            'edura.edu.vn' => 'centra-edu.vn',
        ];

        if (Schema::hasTable('table_center_email_templates')) {
            $templates = DB::table('table_center_email_templates')->get();

            foreach ($templates as $tpl) {
                $subject = str_replace(array_keys($replacements), array_values($replacements), (string)$tpl->subject);
                $body = str_replace(array_keys($replacements), array_values($replacements), (string)$tpl->body);
                $name = str_replace(array_keys($replacements), array_values($replacements), (string)$tpl->name);
                DB::table('table_center_email_templates')->where('id', $tpl->id)->update([
                    'name' => $name,
                    'subject' => $subject,
                    'body' => $body,
                ]);
            }
        }

        if (Schema::hasTable('table_center_company_policies')) {
            $policies = DB::table('table_center_company_policies')->get();

            foreach ($policies as $policy) {
                $title = str_replace(array_keys($replacements), array_values($replacements), (string)$policy->title);
                $content = str_replace(array_keys($replacements), array_values($replacements), (string)$policy->content);
                DB::table('table_center_company_policies')->where('id', $policy->id)->update([
                    'title' => $title,
                    'content' => $content,
                ]);
            }
        }

        if (Schema::hasTable('table_center_faq')) {
            $faqs = DB::table('table_center_faq')->get();

            foreach ($faqs as $faq) {
                $q = str_replace(array_keys($replacements), array_values($replacements), (string)$faq->cau_hoi);
                $a = str_replace(array_keys($replacements), array_values($replacements), (string)$faq->tra_loi);
                DB::table('table_center_faq')->where('id', $faq->id)->update([
                    'cau_hoi' => $q,
                    'tra_loi' => $a,
                ]);
            }
        }

        // Point any courses/programs referencing legacy R2 bucket or localhost:8000 to Centra Edu thumbnail
        if (Schema::hasTable('table_center_khoa_hoc')) {
            DB::table('table_center_khoa_hoc')
                ->where(function ($q) {
                    $q->where('thumbnail', 'like', '%r2.dev%')
                        ->orWhere('thumbnail', 'like', '%localhost:8000%')
                        ->orWhere('thumbnail_url', 'like', '%r2.dev%')
                        ->orWhere('thumbnail_url', 'like', '%localhost:8000%');
                })
                ->update([
                    'thumbnail' => '/images/centra/default-course-thumb.webp',
                    'thumbnail_url' => '/images/centra/default-course-thumb.webp',
                ]);
        }

        if (Schema::hasTable('table_center_program')) {
            DB::table('table_center_program')
                ->where(function ($q) {
                    $q->where('thumbnail', 'like', '%r2.dev%')
                        ->orWhere('thumbnail', 'like', '%localhost:8000%');
                })
                ->update([
                    'thumbnail' => '/images/centra/default-course-thumb.webp',
                ]);
        }
    }

    /**
     * Ensure the Japanese training category exists and return its ID.
     *
     * @return int
     */
    private function ensureJapaneseCategory(): int
    {
        $existing = DB::table('table_center_category')->where('slug', 'tieng-nhat')->first();

        if ($existing) {
            return (int)$existing->id;
        }

        return (int)DB::table('table_center_category')->insertGetId([
            'ten' => 'Tiếng Nhật & JLPT',
            'slug' => 'tieng-nhat',
            'icon' => 'fa-language',
            'mo_ta' => 'Chương trình đào tạo tiếng Nhật ứng dụng và luyện thi JLPT/JFT chuẩn quốc tế.',
            'loai' => 'monhoc',
            'thu_tu' => 1,
            'is_active' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
    }

    /**
     * Seed a dedicated Centra Edu admin account.
     *
     * @return void
     */
    private function seedDemoAdmin(): void
    {
        $now = Carbon::now();
        $passwordHash = Hash::make(self::DEMO_PASSWORD);

        if (Schema::hasTable('users')) {
            DB::table('users')->updateOrInsert(
                ['username' => 'centra_admin'],
                [
                    'password' => $passwordHash,
                    'level' => '3',
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        if (Schema::hasTable('table_giangvien')) {
            DB::table('table_giangvien')->updateOrInsert(
                ['email' => 'admin@centra-edu.vn'],
                [
                    'ma_gv' => 'CE-ADMIN',
                    'hodem' => 'Quản trị',
                    'ten' => 'Centra Edu',
                    'gioitinh' => 1,
                    'is_gv' => 1,
                    'is_center' => 1,
                    'username' => 'centra_admin',
                    'phone' => '19006868',
                    'chucdanh' => 'Giám đốc Đào tạo Centra Edu',
                    'password' => $passwordHash,
                    'is_activated' => 1,
                    'activated_at' => $now,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $adminGvId = (int)DB::table('table_giangvien')->where('email', 'admin@centra-edu.vn')->value('id');

            if ($adminGvId > 0 && Schema::hasTable('table_user_permissions')) {
                DB::table('table_user_permissions')->updateOrInsert(
                    ['email' => 'admin@centra-edu.vn'],
                    [
                        'id_gv' => $adminGvId,
                        'login_role' => 'pdt_caocap',
                        'redirect_route' => 'ad.getDSLopHPDiemdanh',
                        'session_flags' => json_encode([
                            'emailgv' => 'email',
                            'emailtv' => 'email',
                            'emailvku' => 'email',
                            'emailkhaothi' => 'email',
                            'emailthanhtra' => 'email',
                            'emailctsv' => 'email',
                            'emailkhoa' => 'email',
                            'emailbgh' => 'email',
                            'emailcsvc' => 'email',
                            'emailtchc' => null,
                            'emailadmin' => 'admin',
                            'emailphutrach' => null,
                            'emailtrungtam' => 'admin',
                        ]),
                        'is_active' => 1,
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }
    }

    /**
     * Seed clean demo instructors for Centra Edu.
     *
     * @return array
     */
    private function seedDemoTeachers(): array
    {
        $now = Carbon::now();
        $passwordHash = Hash::make(self::DEMO_PASSWORD);
        $specs = [
            'khoi' => [
                'ma_gv' => 'CE-GV01',
                'hodem' => 'Nguyễn Minh',
                'ten' => 'Khôi',
                'username' => 'gv.khoi',
                'email' => 'gv.khoi@centra-edu.vn',
                'phone' => '0905100201',
                'chucdanh' => 'Giảng viên Cao cấp JLPT N3–N2',
                'gioitinh' => 1,
            ],
            'thao' => [
                'ma_gv' => 'CE-GV02',
                'hodem' => 'Trần Thanh',
                'ten' => 'Thảo',
                'username' => 'gv.thao',
                'email' => 'gv.thao@centra-edu.vn',
                'phone' => '0905100202',
                'chucdanh' => 'Giảng viên Sơ cấp N5–N4 & Kaiwa',
                'gioitinh' => 0,
            ],
            'hai' => [
                'ma_gv' => 'CE-GV03',
                'hodem' => 'Lê Quang',
                'ten' => 'Hải',
                'username' => 'gv.hai',
                'email' => 'gv.hai@centra-edu.vn',
                'phone' => '0905100203',
                'chucdanh' => 'Chuyên gia Tiếng Nhật Công sở & IT',
                'gioitinh' => 1,
            ],
        ];

        $ids = [];

        foreach ($specs as $key => $spec) {
            DB::table('table_giangvien')->updateOrInsert(
                ['ma_gv' => $spec['ma_gv']],
                [
                    'hodem' => $spec['hodem'],
                    'ten' => $spec['ten'],
                    'gioitinh' => $spec['gioitinh'],
                    'is_gv' => 1,
                    'is_center' => 1,
                    'username' => $spec['username'],
                    'email' => $spec['email'],
                    'phone' => $spec['phone'],
                    'chucdanh' => $spec['chucdanh'],
                    'password' => $passwordHash,
                    'is_activated' => 1,
                    'activated_at' => $now,
                    'don_gia_jlpt' => 200000,
                    'don_gia_kaiwa' => 220000,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
            $ids[$key] = (int)DB::table('table_giangvien')->where('ma_gv', $spec['ma_gv'])->value('id');
        }

        return $ids;
    }

    /**
     * Seed clean demo students for Centra Edu.
     *
     * @return array
     */
    private function seedDemoStudents(): array
    {
        $now = Carbon::now();
        $passwordHash = Hash::make(self::DEMO_PASSWORD);
        $specs = [
            ['masv' => 'CE-HV001', 'hodem' => 'Nguyễn Bảo', 'ten' => 'An', 'email' => 'hv.demo@centra-edu.vn', 'phone' => '0905200101', 'gioitinh' => 1, 'level' => 'N3'],
            ['masv' => 'CE-HV002', 'hodem' => 'Trần Khánh', 'ten' => 'Linh', 'email' => 'linh.tk@centra-edu.vn', 'phone' => '0905200102', 'gioitinh' => 0, 'level' => 'N3'],
            ['masv' => 'CE-HV003', 'hodem' => 'Phạm Đức', 'ten' => 'Minh', 'email' => 'minh.pd@centra-edu.vn', 'phone' => '0905200103', 'gioitinh' => 1, 'level' => 'N3'],
            ['masv' => 'CE-HV004', 'hodem' => 'Lê Ngọc', 'ten' => 'Hân', 'email' => 'han.ln@centra-edu.vn', 'phone' => '0905200104', 'gioitinh' => 0, 'level' => 'N5'],
            ['masv' => 'CE-HV005', 'hodem' => 'Võ Hoàng', 'ten' => 'Nam', 'email' => 'nam.vh@centra-edu.vn', 'phone' => '0905200105', 'gioitinh' => 1, 'level' => 'N5'],
            ['masv' => 'CE-HV006', 'hodem' => 'Đặng Thu', 'ten' => 'Hà', 'email' => 'ha.dt@centra-edu.vn', 'phone' => '0905200106', 'gioitinh' => 0, 'level' => 'N4'],
            ['masv' => 'CE-HV007', 'hodem' => 'Bùi Gia', 'ten' => 'Huy', 'email' => 'huy.bg@centra-edu.vn', 'phone' => '0905200107', 'gioitinh' => 1, 'level' => 'N3'],
            ['masv' => 'CE-HV008', 'hodem' => 'Hoàng Mỹ', 'ten' => 'Duyên', 'email' => 'duyen.hm@centra-edu.vn', 'phone' => '0905200108', 'gioitinh' => 0, 'level' => 'Kaiwa'],
        ];

        $masvs = [];

        foreach ($specs as $idx => $spec) {
            DB::table('table_sinhvien')->updateOrInsert(
                ['masv' => $spec['masv']],
                [
                    'hodem' => $spec['hodem'],
                    'ten' => $spec['ten'],
                    'ten_hien_thi' => $spec['hodem'] . ' ' . $spec['ten'],
                    'username' => $spec['masv'],
                    'email' => $spec['email'],
                    'dienthoai' => $spec['phone'],
                    'gioitinh' => $spec['gioitinh'],
                    'ngaysinh' => Carbon::create(2002 + ($idx % 3), 3 + $idx, 10 + $idx)->format('Y-m-d'),
                    'quoc_gia' => 'Việt Nam',
                    'diachi' => 'Đà Nẵng, Việt Nam',
                    'trinh_do_dau_vao' => $spec['level'],
                    'is_center' => 1,
                    'trangthai' => 1,
                    'is_activated' => 1,
                    'email_verified_at' => $now,
                    'activated_at' => $now,
                    'temp_password_active' => 0,
                    'force_password_change' => 0,
                    'password' => $passwordHash,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
            $masvs[] = $spec['masv'];
        }

        return $masvs;
    }

    /**
     * Seed clean Centra Edu training programs.
     *
     * @param int $categoryId
     *
     * @return array
     */
    private function seedDemoPrograms(int $categoryId): array
    {
        $now = Carbon::now();
        $specs = [
            'n5' => [
                'ma' => 'CE-PRG-N5',
                'ten' => 'Tiếng Nhật Sơ cấp JLPT N5 Toàn diện',
                'level' => 'beginner',
                'gia_tu' => 2900000,
                'so_buoi_hoc' => 36,
                'program_line' => 'jlpt',
                'mota' => 'Xây dựng nền tảng vững chắc bảng chữ cái Hiragana/Katakana, 800 từ vựng, 110 chữ Kanji và toàn bộ cấu trúc ngữ pháp N5.',
                'muc_tieu' => 'Đạt chứng chỉ JLPT N5 ngay lần thi đầu tiên và giao tiếp được các tình huống đời sống hàng ngày.',
                'diem_manh' => 'Lộ trình trực quan, bài tập tương tác mỗi buổi học cùng hệ thống trợ lý ôn tập thông minh Centra AI.',
            ],
            'n4' => [
                'ma' => 'CE-PRG-N4',
                'ten' => 'Tiếng Nhật Sơ trung cấp JLPT N4 Bứt tốc',
                'level' => 'intermediate',
                'gia_tu' => 3600000,
                'so_buoi_hoc' => 40,
                'program_line' => 'jlpt',
                'mota' => 'Hoàn thiện ngữ pháp Minna no Nihongo II, luyện đọc hiểu đoạn văn ngắn và phản xạ nghe hiểu chuẩn đề thi JLPT N4.',
                'muc_tieu' => 'Thành thạo 1.500 từ vựng, 300 chữ Kanji và tự tin chinh phục JLPT N4 / JFT-Basic A2.',
                'diem_manh' => 'Hệ thống luyện đề thông minh chẩn đoán lỗ hổng kiến thức tự động sau từng bài kiểm tra.',
            ],
            'n3' => [
                'ma' => 'CE-PRG-N3',
                'ten' => 'Luyện thi JLPT N3 Chuyên sâu tích hợp AI Coach',
                'level' => 'intermediate',
                'gia_tu' => 4800000,
                'so_buoi_hoc' => 48,
                'program_line' => 'jlpt',
                'mota' => 'Chương trình trọng điểm của Centra Edu kết hợp giảng viên N1 và Trợ lý AI RAG bám sát giáo trình giúp học viên làm chủ thể bị động, sai khiến, kính ngữ và đọc hiểu N3.',
                'muc_tieu' => 'Đạt trên 120/180 điểm JLPT N3, sẵn sàng phỏng vấn làm việc tại doanh nghiệp Nhật Bản.',
                'diem_manh' => 'Hỏi đáp tức thì trên giáo trình lớp học với trích dẫn nguồn chuẩn xác và phân tích lỗi sai chi tiết sau mỗi bài Quiz.',
            ],
            'kaiwa' => [
                'ma' => 'CE-PRG-KAIWA',
                'ten' => 'Tiếng Nhật Giao tiếp Công sở & IT (Kaiwa Thực chiến)',
                'level' => 'advanced',
                'gia_tu' => 4200000,
                'so_buoi_hoc' => 30,
                'program_line' => 'kaiwa',
                'mota' => 'Thực hành giao tiếp Business Japanese, viết email Horenso, họp Daily Standup và báo cáo tiến độ trong môi trường doanh nghiệp Nhật.',
                'muc_tieu' => 'Tự tin sử dụng kính ngữ Sonkeigo/Kenjougo và trình bày báo cáo bằng tiếng Nhật chuyên nghiệp.',
                'diem_manh' => '100% tình huống thực tế doanh nghiệp Nhật Bản, phản hồi sửa lỗi diễn đạt chi tiết từng buổi.',
            ],
        ];

        $ids = [];

        foreach ($specs as $key => $spec) {
            DB::table('table_center_program')->updateOrInsert(
                ['ma' => $spec['ma']],
                [
                    'ten' => $spec['ten'],
                    'tac_gia' => 'Hội đồng Học thuật Centra Edu',
                    'mota' => $spec['mota'],
                    'gia_tu' => $spec['gia_tu'],
                    'level' => $spec['level'],
                    'muc_tieu' => $spec['muc_tieu'],
                    'diem_manh' => $spec['diem_manh'],
                    'so_buoi_hoc' => $spec['so_buoi_hoc'],
                    'so_buoi_nghi_toi_da' => 5,
                    'so_ngay_bao_luu' => 90,
                    'cert_name' => 'Chứng nhận hoàn thành ' . $spec['ten'] . ' — Centra Edu',
                    'tags' => 'Centra Edu,JLPT,Tiếng Nhật,AI Coach',
                    'thumbnail' => '/images/centra/default-course-thumb.webp',
                    'trang_thai' => 'active',
                    'category_id' => $categoryId,
                    'program_line' => $spec['program_line'],
                    'created_by' => self::CREATED_BY,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
            $ids[$key] = (int)DB::table('table_center_program')->where('ma', $spec['ma'])->value('id');
        }

        return $ids;
    }

    /**
     * Seed public showcase courses with sections and lectures.
     *
     * @param int $categoryId
     * @param array $programs
     *
     * @return array
     */
    private function seedDemoCourses(int $categoryId, array $programs): array
    {
        $now = Carbon::now();
        $start = Carbon::now()->subDays(15)->format('Y-m-d');
        $end = Carbon::now()->addDays(90)->format('Y-m-d');

        $specs = [
            'n5' => [
                'ma_khoa_hoc' => 'CE-KH-N5',
                'ten' => 'Tiếng Nhật Sơ cấp N5 Toàn diện — Lộ trình 3 tháng',
                'mo_ta_ngan' => 'Nắm chắc bảng chữ cái, ngữ pháp nền tảng và giao tiếp cơ bản cho người mới bắt đầu.',
                'mo_ta' => 'Khóa học N5 tại Centra Edu được thiết kế bài bản theo chuẩn JLPT mới nhất, kết hợp lớp trực tuyến tương tác và bộ tài liệu số hóa thông minh.',
                'what_learn' => "Đọc viết thành thạo Hiragana, Katakana và 110 chữ Kanji N5\nLàm chủ 25 bài ngữ pháp Minna no Nihongo I\nTự tin giới thiệu bản thân, mua sắm, hỏi đường bằng tiếng Nhật",
                'requirements' => "Không yêu cầu kiến thức đầu vào\nCó máy tính hoặc điện thoại kết nối Internet",
                'target_audience' => "Người mới bắt đầu học tiếng Nhật\nSinh viên CNTT, kỹ sư chuẩn bị đi làm việc tại Nhật Bản",
                'level' => 'beginner',
                'instructor_name' => 'Cô Trần Thanh Thảo',
                'instructor_bio' => 'Thạc sĩ Ngôn ngữ Nhật, 8 năm kinh nghiệm giảng dạy sơ cấp & luyện thi JLPT.',
                'rating' => 4.90,
                'enrolled_count' => 148,
                'so_bai_hoc' => 36,
                'thoi_luong_gio' => 54.0,
                'hoc_phi' => 2900000,
                'thumbnail' => '/images/centra/default-course-thumb.webp',
                'program_key' => 'n5',
                'sections' => [
                    'Phần 1: Bảng chữ cái & Chào hỏi cơ bản' => ['Bài 1: Hiragana & Katakana chuẩn phát âm', 'Bài 2: Giới thiệu bản thân & mẫu câu は / です', 'Bài 3: Trợ từ cơ bản を・に・で và bài tập ứng dụng'],
                    'Phần 2: Động từ & Sinh hoạt hàng ngày' => ['Bài 4: Chia động từ thể ます và thời gian', 'Bài 5: Di chuyển với いきます・きます・かえります'],
                ],
            ],
            'n4' => [
                'ma_khoa_hoc' => 'CE-KH-N4',
                'ten' => 'Tiếng Nhật Sơ trung cấp N4 — Bứt tốc Ngữ pháp & Đọc hiểu',
                'mo_ta_ngan' => 'Chuyển đổi mượt mà từ N5 lên N4 với hệ thống luyện đề và củng cố Kanji chuyên sâu.',
                'mo_ta' => 'Tập trung xử lý các điểm ngữ pháp dễ nhầm lẫn của N4 như thể khả năng, thể điều kiện, thể bị động cơ bản và kỹ năng đọc hiểu tốc độ.',
                'what_learn' => "Hoàn thành 25 bài Minna no Nihongo II và 300 chữ Kanji\nNắm chắc thể khả năng, thể ý chí và câu điều kiện\nĐạt chuẩn đầu ra JLPT N4 và JFT-Basic A2",
                'requirements' => 'Đã hoàn thành trình độ tương đương JLPT N5',
                'target_audience' => 'Học viên đã có N5 muốn nâng trình độ lên N4 trong 3.5 tháng',
                'level' => 'intermediate',
                'instructor_name' => 'Cô Trần Thanh Thảo',
                'instructor_bio' => 'Chuyên gia đào tạo N5–N4 tại Centra Edu với tỷ lệ học viên đỗ JLPT trên 94%.',
                'rating' => 4.85,
                'enrolled_count' => 112,
                'so_bai_hoc' => 40,
                'thoi_luong_gio' => 60.0,
                'hoc_phi' => 3600000,
                'thumbnail' => '/images/centra/banner-hero-1.webp',
                'program_key' => 'n4',
                'sections' => [
                    'Phần 1: Các thể động từ trọng tâm N4' => ['Bài 1: Thể khả năng (可能形) và cách dùng が', 'Bài 2: Câu điều kiện たら・ば・なら'],
                    'Phần 2: Kính ngữ cơ bản & Đọc hiểu' => ['Bài 3: Tôn kính ngữ & Khiêm nhường ngữ nhập môn', 'Bài 4: Chiến lược đọc hiểu đoạn văn ngắn N4'],
                ],
            ],
            'n3' => [
                'ma_khoa_hoc' => 'CE-KH-N3',
                'ten' => 'Luyện thi JLPT N3 Chuyên sâu tích hợp AI Coach',
                'mo_ta_ngan' => 'Khóa học chủ lực tại Centra Edu kết hợp giảng viên N1 và Trợ lý AI bám sát giáo trình.',
                'mo_ta' => 'Làm chủ toàn bộ cấu trúc ngữ pháp trung cấp, 650 chữ Kanji N3, chiến lược phân bổ thời gian đọc hiểu và luyện nghe hiểu thực chiến. Tích hợp đánh giá điểm yếu tự động sau từng bài Quiz.',
                'what_learn' => "Thành thạo phân biệt Thể bị động, Sai khiến và Sai khiến bị động\nĐọc hiểu nhanh bài trung văn & trường văn JLPT N3\nNắm trọn 650 chữ Kanji và 3.000 từ vựng cốt lõi N3",
                'requirements' => 'Đã đạt trình độ N4 hoặc vượt qua bài kiểm tra đầu vào tại Centra Edu',
                'target_audience' => 'Sinh viên chuẩn bị tốt nghiệp, kỹ sư IT, người đi làm cần chứng chỉ JLPT N3',
                'level' => 'intermediate',
                'instructor_name' => 'ThS. Nguyễn Minh Khôi',
                'instructor_bio' => 'Chứng chỉ JLPT N1 172/180, hơn 10 năm đào tạo và biên soạn giáo trình luyện thi JLPT.',
                'rating' => 4.95,
                'enrolled_count' => 196,
                'so_bai_hoc' => 48,
                'thoi_luong_gio' => 72.0,
                'hoc_phi' => 4800000,
                'thumbnail' => '/images/centra/banner-exam.webp',
                'program_key' => 'n3',
                'sections' => [
                    'Phần 1: Ngữ pháp cốt lõi & Thể động từ nâng cao' => ['Bài 1: Phân biệt Thể bị động (受身形) & Bị động gây phiền toái', 'Bài 2: Thể sai khiến (使役形) & Sai khiến bị động (使役受身形)', 'Bài 3: Các cấu trúc nối câu うちに・間に・おかげで・せいで'],
                    'Phần 2: Chiến lược Đọc hiểu & Tổng ôn đề thi JLPT N3' => ['Bài 4: Kỹ thuật tìm ý chính đoạn trung văn', 'Bài 5: Luyện đề tổng hợp & Phân tích lỗi sai cùng AI'],
                ],
            ],
            'kaiwa' => [
                'ma_khoa_hoc' => 'CE-KH-KAIWA',
                'ten' => 'Tiếng Nhật Giao tiếp Công sở & IT (Kaiwa Thực chiến)',
                'mo_ta_ngan' => 'Phản xạ giao tiếp tự nhiên trong môi trường làm việc với khách hàng và đồng nghiệp Nhật Bản.',
                'mo_ta' => 'Thiết kế riêng cho kỹ sư phần mềm, Comtor và nhân sự làm việc tại công ty Nhật. Luyện hội thoại theo tình huống thực tế: Horenso, thảo luận kỹ thuật, viết email và thuyết trình.',
                'what_learn' => "Giao tiếp tự tin trong buổi họp Daily Standup & Review Sprint\nViết email công việc chuẩn văn phong Nhật Bản (Horenso)\nXử lý tình huống khéo léo với khách hàng Nhật bằng kính ngữ",
                'requirements' => 'Trình độ tương đương JLPT N4 trở lên',
                'target_audience' => 'Kỹ sư IT, BrSE, Comtor và nhân viên văn phòng làm việc với đối tác Nhật',
                'level' => 'advanced',
                'instructor_name' => 'Thầy Lê Quang Hải',
                'instructor_bio' => 'Cựu BrSE 7 năm làm việc tại Tokyo, chuyên gia đào tạo tiếng Nhật doanh nghiệp.',
                'rating' => 4.92,
                'enrolled_count' => 84,
                'so_bai_hoc' => 30,
                'thoi_luong_gio' => 45.0,
                'hoc_phi' => 4200000,
                'thumbnail' => '/images/centra/default-course-thumb.webp',
                'program_key' => 'kaiwa',
                'sections' => [
                    'Phần 1: Văn hóa Horenso & Email công sở' => ['Bài 1: Nguyên tắc Báo cáo - Liên lạc - Thảo luận (報連相)', 'Bài 2: Mẫu email xin lỗi, xác nhận tiến độ và hẹn lịch họp'],
                    'Phần 2: Hội thoại dự án IT thực chiến' => ['Bài 3: Trình bày tiến độ & vướng mắc trong Daily Meeting', 'Bài 4: Phỏng vấn nhân sự IT với doanh nghiệp Nhật'],
                ],
            ],
        ];

        $ids = [];

        foreach ($specs as $key => $spec) {
            $programId = $programs[$spec['program_key']];
            $programJson = json_encode([
                [
                    'id' => (string)$programId,
                    'start_date' => $start,
                    'end_date' => $end,
                ],
            ]);

            DB::table('table_center_khoa_hoc')->updateOrInsert(
                ['ma_khoa_hoc' => $spec['ma_khoa_hoc']],
                [
                    'ten' => $spec['ten'],
                    'mo_ta_ngan' => $spec['mo_ta_ngan'],
                    'mo_ta' => $spec['mo_ta'],
                    'thumbnail' => $spec['thumbnail'],
                    'thumbnail_url' => $spec['thumbnail'],
                    'what_learn' => $spec['what_learn'],
                    'requirements' => $spec['requirements'],
                    'target_audience' => $spec['target_audience'],
                    'level' => $spec['level'],
                    'language' => 'Tiếng Việt / Tiếng Nhật',
                    'instructor_name' => $spec['instructor_name'],
                    'instructor_bio' => $spec['instructor_bio'],
                    'rating' => $spec['rating'],
                    'enrolled_count' => $spec['enrolled_count'],
                    'program_id' => $programJson,
                    'category_id' => $categoryId,
                    'ngay_bat_dau' => $start,
                    'ngay_ket_thuc' => $end,
                    'trang_thai' => 'dang_dien_ra',
                    'access_type' => 'paid',
                    'preview_limit' => 2,
                    'so_bai_hoc' => $spec['so_bai_hoc'],
                    'thoi_luong_gio' => $spec['thoi_luong_gio'],
                    'hoc_phi' => $spec['hoc_phi'],
                    'created_by' => self::CREATED_BY,
                    'deleted_at' => null,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $courseId = (int)DB::table('table_center_khoa_hoc')->where('ma_khoa_hoc', $spec['ma_khoa_hoc'])->value('id');
            $ids[$key] = $courseId;

            if (Schema::hasTable('table_center_khoa_hoc_program')) {
                DB::table('table_center_khoa_hoc_program')->updateOrInsert(
                    ['khoa_hoc_id' => $courseId, 'program_id' => $programId],
                    ['thu_tu' => 1, 'updated_at' => $now, 'created_at' => $now]
                );
            }

            $secOrder = 1;

            foreach ($spec['sections'] as $sectionTitle => $lectures) {
                $existingSection = DB::table('table_center_khoa_hoc_section')
                    ->where('khoa_hoc_id', $courseId)
                    ->where('ten', $sectionTitle)
                    ->first();

                if ($existingSection) {
                    $sectionId = (int)$existingSection->id;
                } else {
                    $sectionId = (int)DB::table('table_center_khoa_hoc_section')->insertGetId([
                        'khoa_hoc_id' => $courseId,
                        'ten' => $sectionTitle,
                        'mo_ta' => 'Nội dung trọng tâm thuộc ' . $spec['ten'],
                        'thu_tu' => $secOrder,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }

                $lecOrder = 1;

                foreach ($lectures as $lecTitle) {
                    DB::table('table_center_khoa_hoc_lecture')->updateOrInsert(
                        ['section_id' => $sectionId, 'ten' => $lecTitle],
                        [
                            'mo_ta' => 'Bài giảng chi tiết kèm ví dụ minh họa và bài tập củng cố tại Centra Edu.',
                            'loai' => 'article',
                            'duration_minutes' => 45,
                            'is_preview' => 1 === $lecOrder ? 1 : 0,
                            'thu_tu' => $lecOrder,
                            'updated_at' => $now,
                            'created_at' => $now,
                        ]
                    );
                    $lecOrder++;
                }

                $secOrder++;
            }
        }

        return $ids;
    }

    /**
     * Seed active classes and enroll demo students.
     *
     * @param array $programs
     * @param array $courses
     * @param array $teachers
     * @param array $students
     *
     * @return array
     */
    private function seedDemoClasses(array $programs, array $courses, array $teachers, array $students): array
    {
        $now = Carbon::now();
        $start = Carbon::now()->subDays(14)->format('Y-m-d');
        $end = Carbon::now()->addDays(75)->format('Y-m-d');

        $specs = [
            'n3' => [
                'ma_lop' => 'CE-N3-K26',
                'ten_lop' => 'Lớp JLPT N3 Chuyên sâu K26 (AI Coach)',
                'program_id' => $programs['n3'],
                'khoa_hoc_id' => $courses['n3'],
                'id_gv' => $teachers['khoi'],
                'lich_hoc' => 'Thứ 2, Thứ 4, Thứ 6 (19:30 - 21:00)',
                'phong' => 'Phòng trực tuyến Centra-01',
                'mo_ta' => 'Lớp luyện thi JLPT N3 trọng điểm kèm hệ thống tài liệu giáo trình PDF và bài kiểm tra định kỳ.',
                'students' => array_slice($students, 0, 6),
            ],
            'n5' => [
                'ma_lop' => 'CE-N5-K26',
                'ten_lop' => 'Lớp Tiếng Nhật Sơ cấp N5 Toàn diện K26',
                'program_id' => $programs['n5'],
                'khoa_hoc_id' => $courses['n5'],
                'id_gv' => $teachers['thao'],
                'lich_hoc' => 'Thứ 3, Thứ 5, Thứ 7 (19:00 - 20:30)',
                'phong' => 'Phòng trực tuyến Centra-02',
                'mo_ta' => 'Lớp sơ cấp N5 nền tảng dành cho học viên mới bắt đầu học tiếng Nhật.',
                'students' => [$students[0], $students[3], $students[4], $students[5]],
            ],
            'kaiwa' => [
                'ma_lop' => 'CE-KAIWA-K26',
                'ten_lop' => 'Lớp Kaiwa Công sở & IT Thực chiến K26',
                'program_id' => $programs['kaiwa'],
                'khoa_hoc_id' => $courses['kaiwa'],
                'id_gv' => $teachers['hai'],
                'lich_hoc' => 'Thứ 3, Thứ 5 (20:30 - 22:00)',
                'phong' => 'Phòng trực tuyến Centra-03',
                'mo_ta' => 'Thực hành hội thoại công sở, báo cáo Horenso và giao tiếp dự án IT.',
                'students' => [$students[0], $students[1], $students[6], $students[7]],
            ],
        ];

        $ids = [];

        foreach ($specs as $key => $spec) {
            DB::table('table_center_lophocphan')->updateOrInsert(
                ['ma_lop' => $spec['ma_lop']],
                [
                    'ten_lop' => $spec['ten_lop'],
                    'class_name_mode' => 'manual',
                    'program_id' => $spec['program_id'],
                    'khoa_hoc_id' => $spec['khoa_hoc_id'],
                    'id_gv' => $spec['id_gv'],
                    'ngay_bat_dau' => $start,
                    'ngay_ket_thuc' => $end,
                    'lich_hoc' => $spec['lich_hoc'],
                    'phong' => $spec['phong'],
                    'so_luong_toi_da' => 30,
                    'so_buoi_hv_nghi_toi_da' => 5,
                    'so_buoi_gv_nghi_toi_da' => 3,
                    'trang_thai' => 'active',
                    'visibility' => 'public',
                    'participant_visibility' => 'public',
                    'mo_ta' => $spec['mo_ta'],
                    'loai_hinh_hoc' => json_encode(['truc_tuyen']),
                    'thumbnail' => '/images/centra/default-course-thumb.webp',
                    'created_by' => self::CREATED_BY,
                    'deleted_at' => null,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $classId = (int)DB::table('table_center_lophocphan')->where('ma_lop', $spec['ma_lop'])->value('id');
            $ids[$key] = $classId;

            foreach ($spec['students'] as $masv) {
                DB::table('table_center_sv_lophocphan')->updateOrInsert(
                    ['center_lhp_id' => $classId, 'masv' => $masv],
                    [
                        'ngay_dang_ky' => $start,
                        'trang_thai' => 1,
                        'ghi_chu' => 'Ghi danh học viên Centra Edu',
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );
            }
        }

        return $ids;
    }

    /**
     * Generate real local Japanese study PDFs and register them in the material library for RAG.
     *
     * @param int $categoryId
     * @param array $programs
     *
     * @return array
     */
    private function seedDemoMaterialsAndPdfs(int $categoryId, array $programs): array
    {
        $now = Carbon::now();
        $docs = [
            'n3_passive_causative' => [
                'file_name' => 'centra-n3-ngu-phap-bi-dong-sai-khien.pdf',
                'ten' => 'Giáo trình JLPT N3 — Bài 1: Thể Bị động, Sai khiến & Sai khiến Bị động',
                'mo_ta' => 'Tài liệu trọng tâm phân biệt Ukemi, Shieki và Shieki-Ukemi kèm quy tắc chia động từ và ví dụ thực tế.',
                'program_id' => $programs['n3'],
                'html' => $this->buildPdfHtml(
                    'GIÁO TRÌNH JLPT N3 — BÀI 1: THỂ BỊ ĐỘNG & SAI KHIẾN',
                    'Học viện Đào tạo Thông minh Centra Edu',
                    [
                        [
                            'heading' => '1. Thể Bị động (Ukemi — Bị động thường & Bị động phiền toái)',
                            'body' => 'Công thức chia động từ sang thể bị động: Nhóm 1 chuyển cột u sang cột a + reru (ví dụ: yomu → yomareru, kaku → kakareru, au → awareru, furu → furareru). Nhóm 2 bỏ ru + rareru (ví dụ: taberu → taberareru, miru → mirareru). Nhóm 3: suru → sareru, kuru → korareru. Mẫu câu chuẩn: Chủ thể (wa) + Người tác động (ni) + V-rareru. Ví dụ: Watashi wa sensei ni homeraremashita (Tôi được thầy giáo khen). Lưu ý quan trọng: Thể bị động gây phiền toái (Meiwaku no ukemi) dùng khi hành động của người khác hoặc tự nhiên khiến chủ thể chịu ảnh hưởng không mong muốn, ví dụ: Ame ni furaremashita (Tôi bị dính mưa trên đường về).',
                        ],
                        [
                            'heading' => '2. Thể Sai khiến (Shieki — Bắt buộc hoặc Cho phép)',
                            'body' => 'Thể sai khiến dùng khi người có địa vị cao hơn (bố mẹ, giám đốc, giảng viên) yêu cầu, bắt buộc hoặc cho phép người khác thực hiện hành động. Quy tắc chia: Nhóm 1 chuyển cột u sang cột a + seru (ví dụ: iku → ikaseru, yomu → yomaseru, kaku → kakaseru). Nhóm 2 bỏ ru + saseru (ví dụ: taberu → tabesaseru). Nhóm 3: suru → saseru, kuru → kosaseru. Quy tắc chọn trợ từ hay ra thi JLPT N3: Với tha động từ (trong câu đã có tân ngữ đi với trợ từ wo), người bị sai khiến bắt buộc dùng trợ từ NI để tránh lặp 2 trợ từ wo (ví dụ: Buchou wa watashi ni repooto wo kakasemashita — Trưởng phòng bắt tôi viết báo cáo). Với tự động từ (không có tân ngữ wo), người bị sai khiến dùng trợ từ WO (ví dụ: Haha wa kodomo wo kouen e ikasemashita — Mẹ cho con đi công viên).',
                        ],
                        [
                            'heading' => '3. Thể Sai khiến Bị động (Shieki-Ukemi — Bị ép buộc làm việc gì)',
                            'body' => 'Thể sai khiến bị động diễn tả việc chủ thể bị ai đó ép buộc phải làm một việc bản thân không mong muốn. Quy tắc chia: Nhóm 1 chuyển cột u sang cột a + sareru (dạng rút gọn phổ biến của saserareru; riêng động từ kết thúc bằng âm su giữ nguyên dạng saserareru). Ví dụ: nomu → nomasareru (bị ép uống), matsu → matasareru (bị bắt đợi), hanasu → hanasaserareru (bị bắt nói). Nhóm 2 bỏ ru + saserareru (taberu → tabesaserareru). Nhóm 3: suru → saserareru, kuru → kosaserareru. Ví dụ thực tế: Watashi wa joushi ni zangyou wo saseraremashita (Tôi bị cấp trên bắt tăng ca) hoặc Nomikai de senpai ni osake wo nomasaremashita (Ở buổi tiệc, tôi bị đàn anh ép uống rượu).',
                        ],
                    ]
                ),
            ],
            'n3_connectors' => [
                'file_name' => 'centra-n3-ngu-phap-lien-ket-cau.pdf',
                'ten' => 'Giáo trình JLPT N3 — Bài 2: Cấu trúc Nguyên nhân & Thời gian (Okage de · Sei de · Uchi ni)',
                'mo_ta' => 'So sánh chi tiết các cấu trúc ngữ pháp hay ra trong đề thi JLPT N3 kèm bẫy thường gặp.',
                'program_id' => $programs['n3'],
                'html' => $this->buildPdfHtml(
                    'GIÁO TRÌNH JLPT N3 — BÀI 2: NGUYÊN NHÂN & THỜI GIAN',
                    'Học viện Đào tạo Thông minh Centra Edu',
                    [
                        [
                            'heading' => '1. Phân biệt Okage de (nhờ có) và Sei de (tại vì)',
                            'body' => 'Cấu trúc Okage de (nhờ có) chỉ sử dụng khi nguyên nhân dẫn đến kết quả tích cực, tốt đẹp kèm hàm ý biết ơn. Cách kết hợp: V(thể thường) / A-i / A-na(na) / N(no) + okage de. Ví dụ: Sensei no okage de JLPT N3 ni goukakushimashita (Nhờ có cô giáo mà tôi đã đỗ kỳ thi JLPT N3). Ngược lại, Sei de (tại vì, do bởi) chỉ dùng cho nguyên nhân dẫn đến kết quả tiêu cực, không mong muốn hoặc mang sắc thái đổ lỗi. Ví dụ: Taifuu no sei de densha ga tomarimashita (Tại vì bão mà tàu điện bị dừng) hoặc Taifuu no sei de hikouki ga kyanseru ni narimashita (Do bão mà chuyến bay bị hủy). Lưu ý: Không dùng Okage de cho kết quả xấu trừ trường hợp nói mỉa mai.',
                        ],
                        [
                            'heading' => '2. Phân biệt Uchi ni (tranh thủ lúc) và Aida ni (trong khoảng lúc)',
                            'body' => 'Uchi ni (tranh thủ lúc... trước khi trạng thái thay đổi): nhấn mạnh cần thực hiện hành động B trước khi trạng thái A kết thúc hoặc biến đổi. Ví dụ: Ryouri ga atatakai uchi ni tabete kudasai (Hãy ăn tranh thủ lúc món ăn còn nóng) hoặc Nihon ni iru uchi ni Fujisan ni noboritai desu (Tranh thủ lúc còn ở Nhật tôi muốn leo núi Phú Sĩ). Trong khi đó, Aida ni (trong lúc sự việc A đang diễn ra) chỉ đơn thuần mô tả một hành động ngắn xảy ra trong khoảng thời gian A mà không nhấn mạnh tính cấp bách. Ví dụ: Kodomo ga nete iru aida ni souji wo shimashita (Trong lúc con đang ngủ tôi đã dọn dẹp nhà cửa).',
                        ],
                    ]
                ),
            ],
            'n5_particles' => [
                'file_name' => 'centra-n5-tro-tu-co-ban.pdf',
                'ten' => 'Giáo trình JLPT N5 — Tổng hợp 5 Trợ từ cốt lõi (Wa · Ga · Wo · Ni · De)',
                'mo_ta' => 'Hệ thống hóa cách dùng và lỗi sai phổ biến của 5 trợ từ quan trọng nhất trình độ N5.',
                'program_id' => $programs['n5'],
                'html' => $this->buildPdfHtml(
                    'GIÁO TRÌNH JLPT N5 — TỔNG HỢP 5 TRỢ TỪ CỐT LÕI',
                    'Học viện Đào tạo Thông minh Centra Edu',
                    [
                        [
                            'heading' => '1. Phân biệt trợ từ WA và GA',
                            'body' => 'Trợ từ WA đánh dấu chủ đề chung của câu, nhấn mạnh phần thông tin mới đứng phía sau WA (ví dụ: Watashi wa gakusei desu — Tôi là sinh viên). Trợ từ GA đánh dấu chủ ngữ cụ thể, nhấn mạnh đối tượng đứng trước GA; dùng bắt buộc với từ để hỏi (Dare ga, Nani ga), dùng trước tính từ/động từ chỉ sở thích, năng lực (suki, kirai, jouzu, wakaru, dekiru) và dùng để miêu tả hiện tượng tự nhiên quan sát trực quan (Ame ga futte imasu — Trời đang mưa).',
                        ],
                        [
                            'heading' => '2. Phân biệt trợ từ WO, NI và DE',
                            'body' => 'Trợ từ WO đánh dấu tân ngữ trực tiếp chịu tác động của tha động từ (ví dụ: Gohan wo taberu — Ăn cơm, Hon wo yomu — Đọc sách). Trợ từ NI chỉ mốc thời gian cụ thể (7-ji ni okiru — Thức dậy lúc 7 giờ), điểm đến của động từ di chuyển (Nihon ni iku — Đi đến Nhật), và vị trí tồn tại của người/vật đi với iru/aru (Heya ni imasu — Có ở trong phòng). Trợ từ DE chỉ địa điểm diễn ra hành động cụ thể (Toshokan de benkyou suru — Học bài tại thư viện) và phương tiện, công cụ thực hiện hành động (Basu de iku — Đi bằng xe buýt, Hashi de taberu — Ăn bằng đũa).',
                        ],
                    ]
                ),
            ],
            'kaiwa_horenso' => [
                'file_name' => 'centra-kaiwa-horenso-cong-so.pdf',
                'ten' => 'Tài liệu Kaiwa IT — Nguyên tắc Horenso (Báo · Liên · Thảo) & Mẫu câu Daily Meeting',
                'mo_ta' => 'Bộ mẫu câu chuẩn doanh nghiệp Nhật Bản cho báo cáo tiến độ, xin ý kiến và xử lý sự cố dự án.',
                'program_id' => $programs['kaiwa'],
                'html' => $this->buildPdfHtml(
                    'TÀI LIỆU KAIWA IT — NGUYÊN TẮC HORENSO & DAILY MEETING',
                    'Học viện Đào tạo Thông minh Centra Edu',
                    [
                        [
                            'heading' => '1. Nguyên tắc Horenso trong doanh nghiệp Nhật Bản',
                            'body' => 'Horenso là viết tắt của 3 kỹ năng giao tiếp cốt lõi nơi công sở Nhật Bản: Houkoku (Báo cáo tiến độ và kết quả công việc cho cấp trên), Renraku (Liên lạc, truyền đạt thông tin kịp thời cho đồng nghiệp và các bên liên quan), và Soudan (Thảo luận, xin ý kiến tư vấn khi gặp vướng mắc hoặc cần quyết định). Khi phát sinh sự cố (trouble) trong dự án IT, nguyên tắc vàng là "Bad News First": báo cáo ngay lập tức theo trình tự Kết luận trước → Nguyên nhân hiện tại → Phương án khắc phục và thời gian dự kiến hoàn thành.',
                        ],
                        [
                            'heading' => '2. Bộ mẫu câu chuẩn trong cuộc họp Daily Standup',
                            'body' => 'Báo cáo công việc đã hoàn thành hôm qua: Kinou wa login kinou no jissou wo kanryoushimashita (Hôm qua tôi đã hoàn thành cài đặt chức năng đăng nhập). Báo cáo kế hoạch hôm nay: Kyou wa API no tesuto wo okonau yotei desu (Hôm nay tôi dự định thực hiện kiểm thử API). Xin ý kiến khi gặp vướng mắc: Genzai, genin wo chousachuu desu ga, sukoshi osoudan shitemo yoroshii deshou ka (Hiện tại tôi đang điều tra nguyên nhân, nhưng tôi có thể trao đổi xin ý kiến anh/chị một chút được không ạ?).',
                        ],
                    ]
                ),
            ],
        ];

        $ids = [];

        foreach ($docs as $key => $doc) {
            $storageRelative = 'centra_demo/' . $doc['file_name'];
            $pdfOutput = Pdf::loadHTML($doc['html'])->setPaper('a4', 'portrait')->output();
            Storage::disk('public')->put($storageRelative, $pdfOutput);
            $fileSize = strlen($pdfOutput);

            DB::table('table_center_tailieu')->updateOrInsert(
                ['file_name' => $doc['file_name']],
                [
                    'ten' => $doc['ten'],
                    'mo_ta' => $doc['mo_ta'],
                    'loai' => 'pdf',
                    'file_path' => '/storage/' . $storageRelative,
                    'file_size' => $fileSize,
                    'program_id' => $doc['program_id'],
                    'category_id' => $categoryId,
                    'uploaded_by' => self::CREATED_BY,
                    'is_public' => 1,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );

            $ids[$key] = (int)DB::table('table_center_tailieu')->where('file_name', $doc['file_name'])->value('id');
        }

        return $ids;
    }

    /**
     * Seed online sessions and attach PDF materials to the demo classes.
     *
     * @param array $classes
     * @param array $materials
     *
     * @return void
     */
    private function seedOnlineSessionsAndMaterials(array $classes, array $materials): void
    {
        $now = Carbon::now();
        $sessionSpecs = [
            [
                'class_id' => $classes['n3'],
                'ngay_hoc' => Carbon::now()->subDays(5)->format('Y-m-d'),
                'gio_bat_dau' => '19:30:00',
                'gio_ket_thuc' => '21:00:00',
                'noi_dung_giang' => 'Buổi 1: Phân biệt Thể bị động, Thể sai khiến & Sai khiến bị động (JLPT N3)',
                'trang_thai' => 'da_hoc',
                'material_id' => $materials['n3_passive_causative'],
                'material_name' => 'Giáo trình JLPT N3 — Bài 1: Thể Bị động & Sai khiến (PDF)',
            ],
            [
                'class_id' => $classes['n3'],
                'ngay_hoc' => Carbon::now()->addDays(2)->format('Y-m-d'),
                'gio_bat_dau' => '19:30:00',
                'gio_ket_thuc' => '21:00:00',
                'noi_dung_giang' => 'Buổi 2: Cấu trúc Nguyên nhân & Thời gian (おかげで・せいで・うちに)',
                'trang_thai' => 'chua_hoc',
                'material_id' => $materials['n3_connectors'],
                'material_name' => 'Giáo trình JLPT N3 — Bài 2: Cấu trúc Nguyên nhân & Thời gian (PDF)',
            ],
            [
                'class_id' => $classes['n5'],
                'ngay_hoc' => Carbon::now()->subDays(3)->format('Y-m-d'),
                'gio_bat_dau' => '19:00:00',
                'gio_ket_thuc' => '20:30:00',
                'noi_dung_giang' => 'Buổi 1: Tổng hợp 5 Trợ từ cốt lõi JLPT N5 (は・が・を・に・で)',
                'trang_thai' => 'da_hoc',
                'material_id' => $materials['n5_particles'],
                'material_name' => 'Giáo trình JLPT N5 — Tổng hợp 5 Trợ từ cốt lõi (PDF)',
            ],
            [
                'class_id' => $classes['kaiwa'],
                'ngay_hoc' => Carbon::now()->addDays(1)->format('Y-m-d'),
                'gio_bat_dau' => '20:30:00',
                'gio_ket_thuc' => '22:00:00',
                'noi_dung_giang' => 'Buổi 1: Nguyên tắc Horenso & Mẫu câu Daily Standup trong dự án IT',
                'trang_thai' => 'chua_hoc',
                'material_id' => $materials['kaiwa_horenso'],
                'material_name' => 'Tài liệu Kaiwa IT — Nguyên tắc Horenso & Daily Meeting (PDF)',
            ],
        ];

        foreach ($sessionSpecs as $spec) {
            $existing = DB::table('table_center_online_session')
                ->where('center_lhp_id', $spec['class_id'])
                ->where('noi_dung_giang', $spec['noi_dung_giang'])
                ->first();

            if ($existing) {
                $sessionId = (int)$existing->id;
            } else {
                $sessionId = (int)DB::table('table_center_online_session')->insertGetId([
                    'center_lhp_id' => $spec['class_id'],
                    'meeting_platform' => 'webrtc',
                    'ngay_hoc' => $spec['ngay_hoc'],
                    'gio_bat_dau' => $spec['gio_bat_dau'],
                    'gio_ket_thuc' => $spec['gio_ket_thuc'],
                    'noi_dung_giang' => $spec['noi_dung_giang'],
                    'ghi_chu' => 'Buổi học chính khóa tại Centra Edu',
                    'trang_thai' => $spec['trang_thai'],
                    'schedule_source' => 'manual',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            DB::table('table_center_online_session_materials')->updateOrInsert(
                [
                    'online_session_id' => $sessionId,
                    'source_id' => $spec['material_id'],
                ],
                [
                    'source_type' => 'tailieu',
                    'display_name' => $spec['material_name'],
                    'material_type' => 'document',
                    'sort_order' => 1,
                    'assigned_by' => self::CREATED_BY,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Seed realistic JLPT quizzes and a graded student attempt with intentional mistakes for AI analysis demo.
     *
     * @param array $classes
     * @param array $students
     *
     * @return void
     */
    private function seedQuizzesAndAttempts(array $classes, array $students): void
    {
        $now = Carbon::now();
        $demoMasv = $students[0]; // CE-HV001 (hv.demo@centra-edu.vn)

        // Quiz 1: JLPT N3 Grammar (6 MC questions)
        $n3Title = '[Centra Edu] Kiểm tra Ngữ pháp JLPT N3 — Thể bị động, Sai khiến & Liên kết câu';
        $n3Quiz = DB::table('table_center_quiz')
            ->where('center_lhp_id', $classes['n3'])
            ->where('title', $n3Title)
            ->first();

        if ($n3Quiz) {
            $n3QuizId = (int)$n3Quiz->id;
        } else {
            $n3QuizId = (int)DB::table('table_center_quiz')->insertGetId([
                'center_lhp_id' => $classes['n3'],
                'grade_method' => 'auto',
                'enable_ai_grade' => 1,
                'quiz_type' => 'multiple_choice',
                'title' => $n3Title,
                'description' => 'Bài kiểm tra chuyên đề Ngữ pháp JLPT N3 giúp đánh giá khả năng phân biệt Ukemi, Shieki, Shieki-Ukemi và cấu trúc nguyên nhân.',
                'duration_minutes' => 20,
                'max_attempts' => 5,
                'pass_score' => 6.00,
                'total_score' => 10.00,
                'multiple_choice_score' => 10.00,
                'mc_count' => 6,
                'essay_score' => 0.00,
                'essay_count' => 0,
                'status' => 'published',
                'publish_grade' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $n3Questions = [
            [
                'content' => 'Chọn dạng đúng của thể bị động: 昨日、帰り道で急に雨に（　　）。',
                'explanation' => 'Đây là cấu trúc bị động gây phiền toái (迷惑の受身): 雨に降られました (bị dính mưa). Động từ nhóm 1 降る chuyển sang 降られる.',
                'points' => 1.50,
                'options' => [
                    ['text' => '降りました', 'is_correct' => false],
                    ['text' => '降られました', 'is_correct' => true],
                    ['text' => '降らせました', 'is_correct' => false],
                    ['text' => '降らされました', 'is_correct' => false],
                ],
                'demo_pick_index' => 2, // Intentional wrong answer for AI error analysis demo
            ],
            [
                'content' => 'Chọn trợ từ thích hợp cho câu sai khiến (tha động từ): 部長は私（　　）報告書を書かせました。',
                'explanation' => 'Trong câu sai khiến với tha động từ (đã có を cho tân ngữ 報告書), người bị sai khiến dùng trợ từ に.',
                'points' => 1.50,
                'options' => [
                    ['text' => 'を', 'is_correct' => false],
                    ['text' => 'に', 'is_correct' => true],
                    ['text' => 'で', 'is_correct' => false],
                    ['text' => 'が', 'is_correct' => false],
                ],
                'demo_pick_index' => 0, // Intentional wrong answer
            ],
            [
                'content' => 'Chọn dạng đúng của thể sai khiến bị động: 飲み会で、先輩にお酒を（　　）。',
                'explanation' => 'Động từ nhóm 1 飲む chuyển sang thể sai khiến bị động rút gọn là 飲まされる (bị ép uống).',
                'points' => 2.00,
                'options' => [
                    ['text' => '飲ませました', 'is_correct' => false],
                    ['text' => '飲まれました', 'is_correct' => false],
                    ['text' => '飲まされました', 'is_correct' => true],
                    ['text' => '飲めます', 'is_correct' => false],
                ],
                'demo_pick_index' => 1, // Intentional wrong answer
            ],
            [
                'content' => 'Chọn cấu trúc phù hợp với kết quả tích cực: 先生の（　　）、JLPT N3に合格できました。',
                'explanation' => 'おかげで dùng cho nguyên nhân dẫn đến kết quả tốt đẹp ("nhờ có cô giáo"). せいで chỉ dùng cho kết quả tiêu cực.',
                'points' => 1.50,
                'options' => [
                    ['text' => 'おかげで', 'is_correct' => true],
                    ['text' => 'せいで', 'is_correct' => false],
                    ['text' => 'うちに', 'is_correct' => false],
                    ['text' => 'とおりに', 'is_correct' => false],
                ],
                'demo_pick_index' => 0, // Correct
            ],
            [
                'content' => 'Chọn mẫu câu diễn tả "tranh thủ lúc còn nóng": 料理が温かい（　　）、食べてください。',
                'explanation' => 'うちに diễn tả việc tranh thủ thực hiện hành động trước khi trạng thái thay đổi (trước khi món ăn nguội).',
                'points' => 1.50,
                'options' => [
                    ['text' => 'せいで', 'is_correct' => false],
                    ['text' => 'うちに', 'is_correct' => true],
                    ['text' => 'おかげで', 'is_correct' => false],
                    ['text' => 'かわりに', 'is_correct' => false],
                ],
                'demo_pick_index' => 1, // Correct
            ],
            [
                'content' => 'Chọn cấu trúc phù hợp với kết quả tiêu cực: 台風の（　　）、飛行機がキャンセルになりました。',
                'explanation' => 'せいで ("tại vì / do") diễn tả nguyên nhân gây ra kết quả không mong muốn (chuyến bay bị hủy).',
                'points' => 2.00,
                'options' => [
                    ['text' => 'おかげで', 'is_correct' => false],
                    ['text' => 'あいだに', 'is_correct' => false],
                    ['text' => 'せいで', 'is_correct' => true],
                    ['text' => 'ために', 'is_correct' => false],
                ],
                'demo_pick_index' => 2, // Correct
            ],
        ];

        $demoAnswersMap = [];
        $correctCount = 0;
        $earnedScore = 0.0;

        foreach ($n3Questions as $order => $qData) {
            $sortOrder = $order + 1;
            $optionsJson = [];
            $labels = ['A', 'B', 'C', 'D'];

            foreach ($qData['options'] as $idx => $opt) {
                $optionsJson[] = [
                    'label' => $labels[$idx],
                    'text' => $opt['text'],
                    'is_correct' => $opt['is_correct'],
                ];
            }

            $existingQ = DB::table('table_center_quiz_question')
                ->where('quiz_id', $n3QuizId)
                ->where('sort_order', $sortOrder)
                ->first();

            if ($existingQ) {
                $questionId = (int)$existingQ->id;
                DB::table('table_center_quiz_question')->where('id', $questionId)->update([
                    'content' => $qData['content'],
                    'explanation' => $qData['explanation'],
                    'points' => $qData['points'],
                    'options_json' => json_encode($optionsJson, JSON_UNESCAPED_UNICODE),
                    'updated_at' => $now,
                ]);
            } else {
                $questionId = (int)DB::table('table_center_quiz_question')->insertGetId([
                    'quiz_id' => $n3QuizId,
                    'type' => 'single',
                    'content' => $qData['content'],
                    'explanation' => $qData['explanation'],
                    'points' => $qData['points'],
                    'options_json' => json_encode($optionsJson, JSON_UNESCAPED_UNICODE),
                    'sort_order' => $sortOrder,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            $answerIds = [];

            foreach ($qData['options'] as $idx => $opt) {
                $existingAns = DB::table('table_center_quiz_answer')
                    ->where('question_id', $questionId)
                    ->where('sort_order', $idx + 1)
                    ->first();

                if ($existingAns) {
                    $ansId = (int)$existingAns->id;
                    DB::table('table_center_quiz_answer')->where('id', $ansId)->update([
                        'content' => $opt['text'],
                        'is_correct' => $opt['is_correct'] ? 1 : 0,
                        'updated_at' => $now,
                    ]);
                } else {
                    $ansId = (int)DB::table('table_center_quiz_answer')->insertGetId([
                        'question_id' => $questionId,
                        'content' => $opt['text'],
                        'is_correct' => $opt['is_correct'] ? 1 : 0,
                        'sort_order' => $idx + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
                $answerIds[$idx] = $ansId;
            }

            $pickedIdx = $qData['demo_pick_index'];
            $demoAnswersMap[(string)$questionId] = (string)$answerIds[$pickedIdx];

            if ($qData['options'][$pickedIdx]['is_correct']) {
                $correctCount++;
                $earnedScore += (float)$qData['points'];
            }
        }

        // Create 1 submitted attempt for CE-HV001 (5.0/10, 3/6 correct — wrong on passive/causative!)
        $existingAttempt = DB::table('table_center_quiz_attempt')
            ->where('quiz_id', $n3QuizId)
            ->where('masv', $demoMasv)
            ->first();

        if (!$existingAttempt) {
            DB::table('table_center_quiz_attempt')->insert([
                'quiz_id' => $n3QuizId,
                'masv' => $demoMasv,
                'answers' => json_encode($demoAnswersMap),
                'score' => $earnedScore,
                'mc_score_earned' => $earnedScore,
                'essay_score_earned' => 0.00,
                'correct_count' => $correctCount,
                'total_questions' => count($n3Questions),
                'status' => 'submitted',
                'grading_status' => 'auto_graded',
                'started_at' => Carbon::now()->subHours(2)->subMinutes(12),
                'submitted_at' => Carbon::now()->subHours(2),
                'created_at' => Carbon::now()->subHours(2),
                'updated_at' => Carbon::now()->subHours(2),
            ]);
        }

        // Quiz 2: JLPT N5 Particles (4 MC questions)
        $n5Title = '[Centra Edu] Ôn tập Trợ từ cơ bản JLPT N5 (は・が・を・に・で)';
        $n5Quiz = DB::table('table_center_quiz')
            ->where('center_lhp_id', $classes['n5'])
            ->where('title', $n5Title)
            ->first();

        if (!$n5Quiz) {
            $n5QuizId = (int)DB::table('table_center_quiz')->insertGetId([
                'center_lhp_id' => $classes['n5'],
                'grade_method' => 'auto',
                'enable_ai_grade' => 0,
                'quiz_type' => 'multiple_choice',
                'title' => $n5Title,
                'description' => 'Củng cố cách chọn trợ từ địa điểm, thời gian và tân ngữ ở trình độ N5.',
                'duration_minutes' => 15,
                'max_attempts' => 5,
                'pass_score' => 6.00,
                'total_score' => 10.00,
                'multiple_choice_score' => 10.00,
                'mc_count' => 4,
                'essay_score' => 0.00,
                'essay_count' => 0,
                'status' => 'published',
                'publish_grade' => 1,
                'is_active' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            $n5Questions = [
                [
                    'content' => 'Chọn trợ từ đúng: 毎日、図書館（　　）日本語を勉強します。',
                    'explanation' => 'Trợ từ で chỉ địa điểm diễn ra hành động (học tại thư viện).',
                    'points' => 2.50,
                    'options' => [
                        ['text' => 'に', 'is_correct' => false],
                        ['text' => 'で', 'is_correct' => true],
                        ['text' => 'を', 'is_correct' => false],
                        ['text' => 'へ', 'is_correct' => false],
                    ],
                ],
                [
                    'content' => 'Chọn trợ từ đúng: 毎朝、6時（　　）起きます。',
                    'explanation' => 'Trợ từ に đi sau mốc thời gian cụ thể có con số (lúc 6 giờ).',
                    'points' => 2.50,
                    'options' => [
                        ['text' => 'に', 'is_correct' => true],
                        ['text' => 'で', 'is_correct' => false],
                        ['text' => 'を', 'is_correct' => false],
                        ['text' => 'が', 'is_correct' => false],
                    ],
                ],
                [
                    'content' => 'Chọn trợ từ đúng: 私は音楽（　　）好きです。',
                    'explanation' => 'Tính từ chỉ sở thích 好き (thích) đi với trợ từ が.',
                    'points' => 2.50,
                    'options' => [
                        ['text' => 'を', 'is_correct' => false],
                        ['text' => 'に', 'is_correct' => false],
                        ['text' => 'が', 'is_correct' => true],
                        ['text' => 'で', 'is_correct' => false],
                    ],
                ],
                [
                    'content' => 'Chọn trợ từ đúng: 箸（　　）ご飯を食べます。',
                    'explanation' => 'Trợ từ で chỉ công cụ / phương tiện thực hiện hành động (ăn cơm bằng đũa).',
                    'points' => 2.50,
                    'options' => [
                        ['text' => 'に', 'is_correct' => false],
                        ['text' => 'で', 'is_correct' => true],
                        ['text' => 'へ', 'is_correct' => false],
                        ['text' => 'と', 'is_correct' => false],
                    ],
                ],
            ];

            $labels = ['A', 'B', 'C', 'D'];

            foreach ($n5Questions as $order => $qData) {
                $optionsJson = [];

                foreach ($qData['options'] as $idx => $opt) {
                    $optionsJson[] = ['label' => $labels[$idx], 'text' => $opt['text'], 'is_correct' => $opt['is_correct']];
                }
                $qId = (int)DB::table('table_center_quiz_question')->insertGetId([
                    'quiz_id' => $n5QuizId,
                    'type' => 'single',
                    'content' => $qData['content'],
                    'explanation' => $qData['explanation'],
                    'points' => $qData['points'],
                    'options_json' => json_encode($optionsJson, JSON_UNESCAPED_UNICODE),
                    'sort_order' => $order + 1,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);

                foreach ($qData['options'] as $idx => $opt) {
                    DB::table('table_center_quiz_answer')->insert([
                        'question_id' => $qId,
                        'content' => $opt['text'],
                        'is_correct' => $opt['is_correct'] ? 1 : 0,
                        'sort_order' => $idx + 1,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }

    /**
     * Seed clean demo homework assignments.
     *
     * @param array $classes
     *
     * @return void
     */
    private function seedHomeworks(array $classes): void
    {
        $now = Carbon::now();
        $items = [
            [
                'center_lhp_id' => $classes['n3'],
                'tieu_de' => 'Bài tập tuần 1: Chuyển đổi 10 câu sang Thể Bị động & Sai khiến (JLPT N3)',
                'noi_dung' => 'Học viên đọc kỹ Giáo trình Bài 1, hoàn thành 10 câu chuyển đổi động từ và nộp file PDF/DOCX trước hạn.',
                'han_nop' => Carbon::now()->addDays(5)->endOfDay(),
            ],
            [
                'center_lhp_id' => $classes['n5'],
                'tieu_de' => 'Bài tập tuần 1: Viết đoạn văn ngắn giới thiệu lịch trình hàng ngày (N5)',
                'noi_dung' => 'Sử dụng ít nhất 5 trợ từ は・が・を・に・で để viết đoạn văn 8–10 câu giới thiệu một ngày của bạn.',
                'han_nop' => Carbon::now()->addDays(6)->endOfDay(),
            ],
        ];

        foreach ($items as $item) {
            DB::table('table_center_homework')->updateOrInsert(
                ['center_lhp_id' => $item['center_lhp_id'], 'tieu_de' => $item['tieu_de']],
                [
                    'title' => $item['tieu_de'],
                    'noi_dung' => $item['noi_dung'],
                    'han_nop' => $item['han_nop'],
                    'diem_toi_da' => 10.00,
                    'trang_thai' => 'open',
                    'created_by' => self::CREATED_BY,
                    'is_active' => 1,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Seed student-facing notifications for Centra Edu.
     *
     * @param array $classes
     * @param array $students
     *
     * @return void
     */
    private function seedNotifications(array $classes, array $students): void
    {
        $now = Carbon::now();
        $items = [
            [
                'title' => 'Chào mừng bạn đến với Học viện Đào tạo Thông minh Centra Edu',
                'content' => 'Hệ thống đã kích hoạt đầy đủ tài liệu giáo trình PDF, lịch học trực tuyến và bài kiểm tra chuyên đề cho các lớp K26 của bạn.',
                'loai' => 'success',
                'target' => 'student',
                'center_lhp_id' => $classes['n3'],
                'masv' => $students[0],
            ],
            [
                'title' => 'Đã cập nhật Giáo trình JLPT N3 Bài 1 & Bài kiểm tra Ngữ pháp',
                'content' => 'Mời học viên lớp CE-N3-K26 xem tài liệu PDF Thể bị động & Sai khiến và hoàn thành bài Quiz ôn tập trước buổi học tới.',
                'loai' => 'info',
                'target' => 'class',
                'center_lhp_id' => $classes['n3'],
                'masv' => null,
            ],
        ];

        foreach ($items as $item) {
            DB::table('table_center_notification')->updateOrInsert(
                ['title' => $item['title'], 'center_lhp_id' => $item['center_lhp_id']],
                [
                    'content' => $item['content'],
                    'loai' => $item['loai'],
                    'hinh_thuc' => 'web',
                    'show_as_popup' => 0,
                    'target' => $item['target'],
                    'masv' => $item['masv'],
                    'sent_by' => self::CREATED_BY,
                    'is_active' => 1,
                    'is_read' => 0,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Seed course reviews and Centra Edu FAQs.
     *
     * @param array $courses
     * @param array $programs
     * @param array $students
     *
     * @return void
     */
    private function seedReviewsAndFaqs(array $courses, array $programs, array $students): void
    {
        $now = Carbon::now();
        $reviews = [
            ['masv' => $students[0], 'khoa_hoc_id' => $courses['n3'], 'rating' => 5, 'comment' => 'Lộ trình N3 tại Centra Edu rất logic, giáo trình PDF rõ ràng và giảng viên sửa lỗi cực kỳ tận tâm!'],
            ['masv' => $students[1], 'khoa_hoc_id' => $courses['n3'], 'rating' => 5, 'comment' => 'Phần phân biệt thể bị động và sai khiến rất dễ hiểu. Làm Quiz xong biết ngay chỗ mình hay nhầm.'],
            ['masv' => $students[3], 'khoa_hoc_id' => $courses['n5'], 'rating' => 5, 'comment' => 'Mới bắt đầu học tiếng Nhật nhưng cô Thảo dạy rất cuốn, giao diện học trực tuyến của Centra Edu mượt và dễ dùng.'],
            ['masv' => $students[7], 'khoa_hoc_id' => $courses['kaiwa'], 'rating' => 5, 'comment' => 'Áp dụng được ngay mẫu câu Horenso và Daily Standup vào dự án công ty Nhật. Rất đáng học!'],
        ];

        foreach ($reviews as $rev) {
            DB::table('table_center_reviews')->updateOrInsert(
                ['masv' => $rev['masv'], 'khoa_hoc_id' => $rev['khoa_hoc_id']],
                [
                    'rating' => $rev['rating'],
                    'comment' => $rev['comment'],
                    'is_approved' => 1,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        $faqs = [
            [
                'cau_hoi' => 'Học viên mới bắt đầu có thể theo học tại Centra Edu không?',
                'tra_loi' => 'Hoàn toàn được! Centra Edu có lộ trình từ con số 0 (JLPT N5 Toàn diện) đến N3 và Kaiwa công sở, kèm bài kiểm tra xếp lớp miễn phí.',
                'program_id' => $programs['n5'],
                'thu_tu' => 1,
            ],
            [
                'cau_hoi' => 'Tài liệu giáo trình và bài kiểm tra được cung cấp như thế nào?',
                'tra_loi' => 'Mọi tài liệu PDF giáo trình, slide từ vựng và bài Quiz luyện tập đều được tích hợp ngay trong Cổng Học viên Centra Edu để bạn ôn tập mọi lúc mọi nơi.',
                'program_id' => $programs['n3'],
                'thu_tu' => 2,
            ],
        ];

        foreach ($faqs as $faq) {
            DB::table('table_center_faq')->updateOrInsert(
                ['cau_hoi' => $faq['cau_hoi']],
                [
                    'tra_loi' => $faq['tra_loi'],
                    'program_id' => $faq['program_id'],
                    'thu_tu' => $faq['thu_tu'],
                    'is_active' => 1,
                    'created_by' => self::CREATED_BY,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }
    }

    /**
     * Build clean HTML markup for DomPDF demo study guides.
     *
     * @param string $title
     * @param string $subtitle
     * @param array $sections
     *
     * @return string
     */
    private function buildPdfHtml(string $title, string $subtitle, array $sections): string
    {
        $blocks = '';

        foreach ($sections as $section) {
            $heading = htmlspecialchars($section['heading'], ENT_QUOTES, 'UTF-8');
            $body = htmlspecialchars($section['body'], ENT_QUOTES, 'UTF-8');
            $blocks .= '<div style="margin-bottom:18px;padding:14px 16px;background:#F8FAFC;border-left:4px solid #2563EB;border-radius:6px;">'
                . "<h2 style=\"margin:0 0 8px;font-size:14px;color:#1E3A8A;\">{$heading}</h2>"
                . "<p style=\"margin:0;font-size:12px;line-height:1.65;color:#1E293B;\">{$body}</p>"
                . '</div>';
        }

        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeSubtitle = htmlspecialchars($subtitle, ENT_QUOTES, 'UTF-8');

        return '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8">'
            . '<style>body{font-family:DejaVu Sans,sans-serif;margin:28px;color:#0F172A;}</style></head><body>'
            . '<div style="border-bottom:2px solid #1E3A8A;padding-bottom:12px;margin-bottom:20px;">'
            . "<div style=\"font-size:11px;font-weight:bold;color:#06B6D4;letter-spacing:1px;text-transform:uppercase;\">{$safeSubtitle}</div>"
            . "<h1 style=\"margin:6px 0 0;font-size:18px;color:#0F172A;\">{$safeTitle}</h1>"
            . "</div>{$blocks}"
            . '<div style="margin-top:24px;font-size:10px;color:#64748B;text-align:center;">Centra Edu Smart Learning Academy — Tài liệu lưu hành nội bộ</div>'
            . '</body></html>';
    }
}
