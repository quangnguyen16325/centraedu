<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterQuestionBankMassSeeder extends Seeder
{
    public function run(): void
    {
        $subjectIds = DB::table('table_center_monhoc')->pluck('id', 'ten_monhoc')->toArray();
        $categoryIds = DB::table('table_center_category')->where('is_active', 1)->pluck('id')->toArray();
        if (empty($subjectIds) || empty($categoryIds)) {
            $this->command->info('No subjects or categories. Skipping.');
            return;
        }

        $sIds = array_values($subjectIds);
        $difficulties = ['de', 'trung_binh', 'kho'];

        // ─── Question templates by domain ───
        $pools = [
            // TIẾNG NHẬT
            'japanese' => [
                ['q'=>'「___」に正しい言葉を入れてください。私は毎朝7時に___。','a'=>'起きます','b'=>'食べます','c'=>'寝ます','d'=>'飲みます','ans'=>'A','explain'=>'起きます (okimasu) = thức dậy. Câu nghĩa: "Tôi thức dậy lúc 7h mỗi sáng."'],
                ['q'=>'「すみません」の意味は何ですか？','a'=>'Xin lỗi / Xin phép','b'=>'Cảm ơn','c'=>'Xin chào','d'=>'Tạm biệt','ans'=>'A','explain'=>'すみません = sumimasen = xin lỗi, xin phép.'],
                ['q'=>'「でんしゃ」を漢字で書いてください。','a'=>'電車','b'=>'電話','c'=>'電気','d'=>'自転車','ans'=>'A','explain'=>'でんしゃ = 電車 (tàu điện).'],
                ['q'=>'Cách đếm đúng cho 3 con mèo là gì?','a'=>'三匹 (さんびき)','b'=>'三個','c'=>'三人','d'=>'三本','ans'=>'A','explain'=>'匹 (ひき/びき/ぴき) dùng đếm động vật nhỏ.'],
                ['q'=>'Thể て của 「飲む」là gì?','a'=>'飲んで','b'=>'飲みて','c'=>'飲って','d'=>'飲して','ans'=>'A','explain'=>'む → んで. 飲む → 飲んで.'],
                ['q'=>'「先生は教室___います」. Trợ từ nào đúng?','a'=>'に','b'=>'で','c'=>'を','d'=>'は','ans'=>'A','explain'=>'にいます dùng cho sự tồn tại của người ở địa điểm.'],
                ['q'=>'Từ たべもの nghĩa là gì?','a'=>'Đồ ăn','b'=>'Đồ uống','c'=>'Áo quần','d'=>'Phương tiện','ans'=>'A','explain'=>'たべもの (食べ物) = đồ ăn, thức ăn.'],
                ['q'=>'Chọn câu đúng ngữ pháp: ___','a'=>'きのう映画を見ました','b'=>'きのう映画を見ます','c'=>'きのう映画を見る','d'=>'きのう映画は見ました','ans'=>'A','explain'=>'Dùng thể quá khứ ました với trạng từ chỉ quá khứ きのう.'],
                ['q'=>'N3 - 「～にとって」nghĩa gần nhất?','a'=>'Đối với...','b'=>'So với...','c'=>'Cùng với...','d'=>'Được...','ans'=>'A','explain'=>'～にとって = đối với, theo quan điểm của.'],
                ['q'=>'Hán tự 「学」có âm ON là gì?','a'=>'ガク','b'=>'マナ','c'=>'ベン','d'=>'キョウ','ans'=>'A','explain'=>'学 có âm ON: ガク, âm KUN: まな(ぶ).'],
            ],
            // TIẾNG ANH / TOEIC
            'english' => [
                ['q'=>'Choose the correct word: The meeting has been ___ to next Monday.','a'=>'postponed','b'=>'cancelled','c'=>'organized','d'=>'confirmed','ans'=>'A','explain'=>'postpone = hoãn lại. "Cuộc họp đã được hoãn đến thứ Hai tới."'],
                ['q'=>'_____ you mind closing the window?','a'=>'Would','b'=>'Do','c'=>'Should','d'=>'Can','ans'=>'A','explain'=>'Would you mind + V-ing: cách yêu cầu lịch sự.'],
                ['q'=>'The report must be submitted ___ Friday.','a'=>'by','b'=>'at','c'=>'on','d'=>'in','ans'=>'A','explain'=>'by + thời điểm = trước thời điểm đó.'],
                ['q'=>'Which word is a synonym for "essential"?','a'=>'Crucial','b'=>'Optional','c'=>'Minor','d'=>'Extra','ans'=>'A','explain'=>'essential = crucial = thiết yếu, quan trọng.'],
                ['q'=>'She ___ working here for 5 years by next month.','a'=>'will have been','b'=>'has been','c'=>'was','d'=>'is','ans'=>'A','explain'=>'Thì tương lai hoàn thành tiếp diễn (Future Perfect Continuous).'],
                ['q'=>'TOEIC Part 5: The new policy will ___ effect on January 1st.','a'=>'take','b'=>'make','c'=>'do','d'=>'get','ans'=>'A','explain'=>'take effect = có hiệu lực.'],
                ['q'=>'Choose the odd one out:','a'=>'enormous','b'=>'huge','c'=>'tiny','d'=>'vast','ans'=>'C','explain'=>'tiny = nhỏ xíu, còn lại đều nghĩa là to lớn.'],
                ['q'=>'If I ___ you, I would accept the offer.','a'=>'were','b'=>'am','c'=>'was','d'=>'be','ans'=>'A','explain'=>'Câu điều kiện loại 2: If + S + were/V2...'],
                ['q'=>'The company\'s ___ has increased by 20% this quarter.','a'=>'revenue','b'=>'expense','c'=>'debt','d'=>'loss','ans'=>'A','explain'=>'revenue = doanh thu. Tăng 20% trong quý.'],
                ['q'=>'Which is correct? "Each of the students ___ a textbook."','a'=>'has','b'=>'have','c'=>'having','d'=>'had','ans'=>'A','explain'=>'Each of + plural noun + singular verb.'],
            ],
            // TIẾNG HÀN / TOPIK
            'korean' => [
                ['q'=>'「감사합니다」có nghĩa là gì?','a'=>'Cảm ơn','b'=>'Xin lỗi','c'=>'Xin chào','d'=>'Tạm biệt','ans'=>'A','explain'=>'감사합니다 = gamsahamnida = cảm ơn.'],
                ['q'=>'Nguyên âm 「ㅏ」đọc là?','a'=>'a','b'=>'o','c'=>'u','d'=>'i','ans'=>'A','explain'=>'ㅏ = a. Một trong những nguyên âm cơ bản.'],
                ['q'=>'「학교」nghĩa là gì?','a'=>'Trường học','b'=>'Bệnh viện','c'=>'Công ty','d'=>'Nhà hàng','ans'=>'A','explain'=>'학교 (hakgyo) = trường học. 학 = học, 교 = giáo.'],
                ['q'=>'Trợ từ chủ ngữ trong tiếng Hàn là?','a'=>'이/가','b'=>'을/를','c'=>'에서','d'=>'와/과','ans'=>'A','explain'=>'이 (sau phụ âm) / 가 (sau nguyên âm) = trợ từ chủ ngữ.'],
                ['q'=>'저는 베트남 사람___. Điền trợ từ?','a'=>'입니다','b'=>'합니다','c'=>'있습니다','d'=>'됩니다','ans'=>'A','explain'=>'입니다 = là. "Tôi là người Việt Nam."'],
            ],
            // CNTT
            'it' => [
                ['q'=>'Thuật toán sắp xếp nào có độ phức tạp trung bình O(n log n)?','a'=>'Quick Sort','b'=>'Bubble Sort','c'=>'Selection Sort','d'=>'Insertion Sort','ans'=>'A','explain'=>'Quick Sort có O(n log n) average, O(n²) worst case.'],
                ['q'=>'SQL: Lệnh nào dùng để lọc dữ liệu sau GROUP BY?','a'=>'HAVING','b'=>'WHERE','c'=>'FILTER','d'=>'LIMIT','ans'=>'A','explain'=>'HAVING lọc sau GROUP BY, WHERE lọc trước GROUP BY.'],
                ['q'=>'HTTP status code 404 nghĩa là?','a'=>'Not Found','b'=>'Forbidden','c'=>'Server Error','d'=>'Unauthorized','ans'=>'A','explain'=>'404 = Not Found: không tìm thấy tài nguyên yêu cầu.'],
                ['q'=>'CSS: Thuộc tính nào tạo góc bo tròn?','a'=>'border-radius','b'=>'border-style','c'=>'border-width','d'=>'box-shadow','ans'=>'A','explain'=>'border-radius tạo góc bo tròn cho phần tử.'],
                ['q'=>'Git: Lệnh nào hoàn tác commit cuối (giữ thay đổi)?','a'=>'git reset --soft HEAD~1','b'=>'git revert HEAD','c'=>'git checkout HEAD','d'=>'git clean -fd','ans'=>'A','explain'=>'--soft giữ thay đổi trong staging, chỉ hoàn tác commit.'],
                ['q'=>'Trong OOP, tính chất nào cho phép lớp con ghi đè phương thức lớp cha?','a'=>'Đa hình (Polymorphism)','b'=>'Đóng gói','c'=>'Trừu tượng','d'=>'Kế thừa','ans'=>'A','explain'=>'Đa hình cho phép override phương thức trong lớp con.'],
                ['q'=>'Docker: Lệnh nào liệt kê tất cả container đang chạy?','a'=>'docker ps','b'=>'docker images','c'=>'docker list','d'=>'docker run','ans'=>'A','explain'=>'docker ps liệt kê container đang chạy, thêm -a để xem tất cả.'],
                ['q'=>'JavaScript: typeof null trả về gì?','a'=>'object','b'=>'null','c'=>'undefined','d'=>'string','ans'=>'A','explain'=>'Đây là một bug nổi tiếng trong JS. typeof null === "object".'],
            ],
            // KỸ NĂNG MỀM
            'softskill' => [
                ['q'=>'Trong giao tiếp, kỹ năng nào quan trọng nhất?','a'=>'Lắng nghe chủ động','b'=>'Nói to rõ ràng','c'=>'Viết email nhanh','d'=>'Đọc nhanh','ans'=>'A','explain'=>'Active listening (lắng nghe chủ động) là nền tảng giao tiếp hiệu quả.'],
                ['q'=>'Phương pháp Pomodoro chia thời gian làm việc thành?','a'=>'25 phút làm, 5 phút nghỉ','b'=>'50 phút làm, 10 phút nghỉ','c'=>'15 phút làm, 15 phút nghỉ','d'=>'60 phút làm, 30 phút nghỉ','ans'=>'A','explain'=>'Pomodoro: 25 phút tập trung + 5 phút nghỉ = 1 pomodoro.'],
                ['q'=>'SMART goal — chữ S là viết tắt của?','a'=>'Specific','b'=>'Simple','c'=>'Strong','d'=>'Strategic','ans'=>'A','explain'=>'SMART = Specific, Measurable, Achievable, Relevant, Time-bound.'],
                ['q'=>'Teamwork: Vai trò "facilitator" trong nhóm là?','a'=>'Người điều phối','b'=>'Người ghi chép','c'=>'Người trình bày','d'=>'Người phản biện','ans'=>'A','explain'=>'Facilitator = người điều phối, giúp nhóm thảo luận hiệu quả.'],
                ['q'=>'Khi thuyết trình, quy tắc 10-20-30 nghĩa là?','a'=>'10 slide, 20 phút, font 30pt','b'=>'10 phút, 20 slide, 30 ý','c'=>'10 ý, 20 từ, 30 slide','d'=>'10 hình, 20 biểu đồ, 30 slide','ans'=>'A','explain'=>'Guy Kawasaki: 10 slides, 20 minutes, 30pt font minimum.'],
            ],
        ];

        // Map domains to subject IDs & categories
        $domainMap = [
            'japanese'  => ['subjects' => [9,11,12,13,14,15,16,17,18,19,20], 'categories' => [1,13,14,15,16]],
            'english'   => ['subjects' => [3,7,8,22,23,24], 'categories' => [2,13,14,15,16]],
            'korean'    => ['subjects' => [], 'categories' => [3,13,14,15,16]],
            'it'        => ['subjects' => [1,2,4], 'categories' => [5,13,14,15,16]],
            'softskill' => ['subjects' => [], 'categories' => [4]],
        ];

        $batch = [];
        $totalCount = 0;
        $targetCount = 1500;
        $now = now();

        foreach ($pools as $domain => $templates) {
            $map = $domainMap[$domain];
            $domainSubjects = !empty($map['subjects']) ? $map['subjects'] : $sIds;
            $domainCategories = $map['categories'];

            // Generate variations from each template
            $perTemplate = (int) ceil($targetCount / count($pools) / count($templates));

            foreach ($templates as $tpl) {
                for ($v = 0; $v < $perTemplate; $v++) {
                    $variation = $v > 0 ? " (Biến thể {$v})" : '';
                    $chuong = rand(1, 12);
                    $doKho = $difficulties[array_rand($difficulties)];

                    $batch[] = [
                        'noi_dung'    => $tpl['q'] . $variation,
                        'loai'        => 'trac_nghiem',
                        'do_kho'      => $doKho,
                        'dap_an_a'    => $tpl['a'],
                        'dap_an_b'    => $tpl['b'],
                        'dap_an_c'    => $tpl['c'],
                        'dap_an_d'    => $tpl['d'],
                        'dap_an_dung' => $tpl['ans'],
                        'giai_thich'  => $tpl['explain'],
                        'monhoc_id'   => $domainSubjects[array_rand($domainSubjects)],
                        'category_id' => $domainCategories[array_rand($domainCategories)],
                        'chuong'      => "Chương {$chuong}",
                        'tag'         => $domain,
                        'created_by'  => 'seeder',
                        'created_at'  => $now->copy()->subDays(rand(0, 90))->subHours(rand(0, 23)),
                        'updated_at'  => $now,
                    ];
                    $totalCount++;

                    // Insert in chunks of 500
                    if (count($batch) >= 500) {
                        DB::table('table_center_question_bank')->insert($batch);
                        $this->command->info("  Inserted batch ({$totalCount} total)...");
                        $batch = [];
                    }
                }
            }
        }

        // Insert remaining
        if (!empty($batch)) {
            DB::table('table_center_question_bank')->insert($batch);
        }

        $this->command->info("✅ Seeded {$totalCount} questions across 5 domains.");
    }
}
