<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CenterTaiLieuSeeder extends Seeder
{
    public function run(): void
    {
        $subjects = DB::table('table_center_monhoc')->pluck('id', 'ten_monhoc')->toArray();
        $programs = DB::table('table_center_program')->whereNull('deleted_at')->pluck('id')->toArray();

        if (empty($subjects)) {
            $this->command->warn('No center_monhoc found. Skipping tailieu seeder.');
            return;
        }

        // Realistic Japanese language training documents
        $docs = [
            // ── PDF documents ──
            ['ten' => 'Giáo trình Minna no Nihongo - Sơ cấp 1', 'loai' => 'pdf', 'mo_ta' => 'Giáo trình tiếng Nhật sơ cấp phổ biến nhất, từ bài 1 đến bài 25. Bao gồm ngữ pháp, từ vựng và bài luyện tập.', 'size' => 15*1024*1024],
            ['ten' => 'Giáo trình Minna no Nihongo - Sơ cấp 2', 'loai' => 'pdf', 'mo_ta' => 'Tiếp nối sơ cấp 1, từ bài 26 đến bài 50. Mở rộng ngữ pháp và kanji.', 'size' => 18*1024*1024],
            ['ten' => 'Tổng hợp ngữ pháp N5', 'loai' => 'pdf', 'mo_ta' => 'Tài liệu tổng hợp tất cả các mẫu ngữ pháp cần thiết cho kỳ thi JLPT N5.', 'size' => 3*1024*1024],
            ['ten' => 'Tổng hợp ngữ pháp N4', 'loai' => 'pdf', 'mo_ta' => 'Tổng hợp 120+ mẫu ngữ pháp JLPT N4, kèm ví dụ và bài tập.', 'size' => 5*1024*1024],
            ['ten' => 'Tổng hợp ngữ pháp N3', 'loai' => 'pdf', 'mo_ta' => 'Tài liệu ngữ pháp trung cấp N3, bao gồm 200+ mẫu câu thông dụng.', 'size' => 7*1024*1024],
            ['ten' => '1000 từ vựng N5 kèm ví dụ', 'loai' => 'pdf', 'mo_ta' => 'Danh sách 1000 từ vựng N5 phân loại theo chủ đề, kèm ví dụ minh họa.', 'size' => 2*1024*1024],
            ['ten' => '1500 từ vựng N4 theo chủ đề', 'loai' => 'pdf', 'mo_ta' => 'Tài liệu từ vựng N4 phân loại theo 20 chủ đề đời sống.', 'size' => 4*1024*1024],
            ['ten' => 'Bảng Kanji N5 (103 chữ)', 'loai' => 'pdf', 'mo_ta' => 'Bảng 103 Kanji N5 với cách đọc on-kun, nghĩa và từ ghép.', 'size' => 1*1024*1024],
            ['ten' => 'Bảng Kanji N4 (181 chữ)', 'loai' => 'pdf', 'mo_ta' => 'Bảng 181 Kanji N4 full cách viết, cách đọc và ví dụ.', 'size' => 2*1024*1024],
            ['ten' => 'Đề thi mẫu JLPT N5 - Bộ 1', 'loai' => 'pdf', 'mo_ta' => 'Bộ đề thi mẫu JLPT N5 gồm 3 phần: Ngôn ngữ, Đọc hiểu, Nghe hiểu.', 'size' => 6*1024*1024],
            ['ten' => 'Đề thi mẫu JLPT N4 - Bộ 1', 'loai' => 'pdf', 'mo_ta' => 'Bộ đề thi thử N4 sát đề thi thật nhất.', 'size' => 7*1024*1024],
            ['ten' => 'Đề thi mẫu JLPT N3 - Bộ 1', 'loai' => 'pdf', 'mo_ta' => 'Đề thi mẫu N3 full 3 sections, kèm đáp án chi tiết.', 'size' => 8*1024*1024],
            ['ten' => 'Hướng dẫn viết thư tiếng Nhật', 'loai' => 'pdf', 'mo_ta' => 'Cách viết email và thư trong môi trường công việc Nhật Bản.', 'size' => 2*1024*1024],
            ['ten' => 'Tài liệu Kaiwa giao tiếp cơ bản', 'loai' => 'pdf', 'mo_ta' => 'Tập hợp 50 tình huống giao tiếp thường gặp trong đời sống.', 'size' => 3*1024*1024],

            // ── Word documents ──
            ['ten' => 'Bài tập ôn tập N5 - Tuần 1-4', 'loai' => 'word', 'mo_ta' => 'Bài tập về nhà cho khóa N5, 4 tuần đầu tiên.', 'size' => 500*1024],
            ['ten' => 'Bài tập ôn tập N4 - Tuần 1-4', 'loai' => 'word', 'mo_ta' => 'Bài tập ôn luyện ngữ pháp và từ vựng N4.', 'size' => 600*1024],
            ['ten' => 'Mẫu CV tiếng Nhật', 'loai' => 'word', 'mo_ta' => 'Mẫu Rirekisho (履歴書) chuẩn Nhật Bản, hướng dẫn điền.', 'size' => 350*1024],
            ['ten' => 'Phiếu đánh giá kết quả học tập', 'loai' => 'word', 'mo_ta' => 'Mẫu phiếu đánh giá tiến độ học viên theo tuần.', 'size' => 200*1024],
            ['ten' => 'Bài kiểm tra giữa kỳ N5', 'loai' => 'word', 'mo_ta' => 'Đề kiểm tra giữa kỳ dành cho lớp N5, 60 phút.', 'size' => 450*1024],
            ['ten' => 'Bài kiểm tra giữa kỳ N4', 'loai' => 'word', 'mo_ta' => 'Đề kiểm tra giữa kỳ N4, bao gồm nghe và viết.', 'size' => 520*1024],

            // ── PPT documents ──
            ['ten' => 'Slide bài giảng: Hiragana & Katakana', 'loai' => 'ppt', 'mo_ta' => 'Slide giảng dạy bảng chữ cái Nhật Bản, kèm cách viết và phát âm.', 'size' => 8*1024*1024],
            ['ten' => 'Slide bài giảng: Ngữ pháp N5 (Bài 1-10)', 'loai' => 'ppt', 'mo_ta' => 'PowerPoint tổng hợp ngữ pháp sơ cấp, ví dụ sinh động.', 'size' => 6*1024*1024],
            ['ten' => 'Slide bài giảng: Ngữ pháp N4 (Bài 26-35)', 'loai' => 'ppt', 'mo_ta' => 'PowerPoint ngữ pháp N4 với hình ảnh minh họa.', 'size' => 7*1024*1024],
            ['ten' => 'Slide: Văn hóa Nhật Bản trong giao tiếp', 'loai' => 'ppt', 'mo_ta' => 'Bài giảng về keigo, cách xưng hô và nghi thức giao tiếp.', 'size' => 5*1024*1024],
            ['ten' => 'Slide: Giới thiệu kỳ thi JLPT', 'loai' => 'ppt', 'mo_ta' => 'Tổng quan về kỳ thi JLPT, cấu trúc đề, tips làm bài.', 'size' => 4*1024*1024],

            // ── Excel documents ──
            ['ten' => 'Bảng theo dõi tiến độ học viên', 'loai' => 'excel', 'mo_ta' => 'Template Excel theo dõi điểm danh, điểm kiểm tra, tiến độ.', 'size' => 300*1024],
            ['ten' => 'Danh sách từ vựng N5 (Excel)', 'loai' => 'excel', 'mo_ta' => 'Bảng từ vựng N5 dạng spreadsheet, dễ in và học.', 'size' => 250*1024],
            ['ten' => 'Danh sách từ vựng N4 (Excel)', 'loai' => 'excel', 'mo_ta' => 'Bảng từ vựng N4 phân loại theo bài học.', 'size' => 350*1024],
            ['ten' => 'Template lịch học & thời khóa biểu', 'loai' => 'excel', 'mo_ta' => 'Mẫu TKB cho trung tâm, tự động tính số giờ.', 'size' => 150*1024],
            ['ten' => 'Bảng so sánh ngữ pháp N5-N4-N3', 'loai' => 'excel', 'mo_ta' => 'So sánh crossover giữa ngữ pháp các cấp độ.', 'size' => 400*1024],

            // ── Image documents ──
            ['ten' => 'Poster bảng Hiragana', 'loai' => 'image', 'mo_ta' => 'Infographic đẹp bảng Hiragana, phù hợp in khổ A3.', 'size' => 2*1024*1024],
            ['ten' => 'Poster bảng Katakana', 'loai' => 'image', 'mo_ta' => 'Infographic bảng Katakana, phù hợp trang trí lớp học.', 'size' => 2*1024*1024],
            ['ten' => 'Mindmap ngữ pháp N5', 'loai' => 'image', 'mo_ta' => 'Sơ đồ tư duy tổng hợp ngữ pháp N5.', 'size' => 1*1024*1024],
            ['ten' => 'Flashcard 100 Kanji N5', 'loai' => 'image', 'mo_ta' => 'Bộ flashcard Kanji N5 dạng hình ảnh, tải về in.', 'size' => 3*1024*1024],
        ];

        $subjectKeys = array_keys($subjects);
        $now = now();
        $inserted = 0;

        foreach ($docs as $i => $doc) {
            // Assign a random subject
            $subjectName = $subjectKeys[array_rand($subjectKeys)];
            $subjectId = $subjects[$subjectName];
            // Assign random program
            $programId = !empty($programs) ? $programs[array_rand($programs)] : null;

            DB::table('table_center_tailieu')->insert([
                'ten'            => $doc['ten'],
                'mo_ta'          => $doc['mo_ta'],
                'loai'           => $doc['loai'],
                'file_path'      => null, // No actual file
                'file_name'      => str_replace(' ', '_', strtolower($doc['ten'])) . '.' . $this->getExtension($doc['loai']),
                'file_size'      => $doc['size'],
                'monhoc_id'      => $subjectId,
                'program_id'     => $programId,
                'uploaded_by'    => 'admin@trungtam.edu.vn',
                'download_count' => rand(5, 200),
                'is_public'      => true,
                'created_at'     => $now->copy()->subDays(rand(0, 60))->subHours(rand(0, 23)),
                'updated_at'     => $now,
            ]);
            $inserted++;
        }

        $this->command->info("Seeded {$inserted} tài liệu records.");
    }

    private function getExtension(string $loai): string
    {
        return match($loai) {
            'pdf'   => 'pdf',
            'word'  => 'docx',
            'ppt'   => 'pptx',
            'excel' => 'xlsx',
            'image' => 'png',
            default => 'dat',
        };
    }
}
