<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CenterEvaluationSurveySeeder extends Seeder
{
    public function run(): void
    {
        $programs = DB::table('table_center_program')->pluck('id')->toArray();
        if (empty($programs)) { $this->command->info('No programs. Skipping.'); return; }

        $students = DB::table('table_center_sv_lophocphan')
            ->distinct()->pluck('masv')->take(15)->toArray();
        if (empty($students)) $students = ['SV001','SV002','SV003','SV004','SV005'];

        // ═══ Đánh giá chương trình ═══
        // Columns: id, masv, program_id, rating, nhan_xet, created_at
        $comments = [
            'Chương trình rất hay, giúp tôi nắm được kiến thức thực tế. Giảng viên nhiệt tình!',
            'Nội dung tốt, tuy nhiên thời lượng một số buổi hơi ngắn. Đề xuất bổ sung thêm bài tập thực hành.',
            'Xuất sắc! Đây là khóa đào tạo tốt nhất mà tôi từng tham gia.',
            'Chương trình ổn, phần thực hành còn ít. Cần cải thiện phần bài tập về nhà.',
            'Rất hài lòng với chất lượng giảng dạy. Giáo trình cập nhật, phù hợp thực tiễn.',
            'Giảng viên rất tận tâm, kiến thức chuyên sâu. Cảm ơn trung tâm!',
            'Chương trình hữu ích, giúp tôi nâng cao kỹ năng lập trình web.',
            'Lịch học đôi khi bị thay đổi, gây bất tiện. Kiến thức truyền đạt vẫn tốt.',
            'Tuyệt vời! Đặc biệt ấn tượng với phần project cuối khóa.',
            'Nhìn chung hài lòng. Giảng viên giải đáp thắc mắc nhanh.',
            'Chất lượng đào tạo vượt mong đợi. Sẽ giới thiệu bạn bè.',
            'Thời gian học không phù hợp lắm. Nên mở thêm khung giờ tối.',
            'Tài liệu học tập được chuẩn bị kỹ lưỡng. Phần lab thú vị.',
            'Hoàn toàn hài lòng! Kiến thức áp dụng ngay vào công việc.',
            'Chương trình bài bản, logic. Cần update thêm công nghệ mới.',
        ];

        foreach ($comments as $i => $c) {
            DB::table('table_center_dg_chuongtrinh')->insert([
                'masv' => $students[$i % count($students)],
                'program_id' => $programs[array_rand($programs)],
                'rating' => rand(3, 5),
                'nhan_xet' => $c,
                'created_at' => Carbon::now()->subDays(rand(1, 60))->subHours(rand(0, 23)),
            ]);
        }
        $this->command->info('✅ Seeded 15 program evaluations.');

        // ═══ Khảo sát ═══
        // Columns: id, ten, mo_ta, program_id, center_lhp_id, trang_thai, ngay_bat_dau, ngay_ket_thuc, created_by, created_at, updated_at
        $surveyData = [
            ['ten' => 'Khảo sát chất lượng giảng dạy HK1 2025-2026', 'mo_ta' => 'Khảo sát mức độ hài lòng về chất lượng giảng dạy và tổ chức lớp học.', 'trang_thai' => 'active', 'ds' => 30, 'de' => 5],
            ['ten' => 'Đánh giá tài liệu học tập', 'mo_ta' => 'Thu thập ý kiến về giáo trình và tài liệu bổ trợ.', 'trang_thai' => 'active', 'ds' => 20, 'de' => 3],
            ['ten' => 'Khảo sát nhu cầu đào tạo 2026', 'mo_ta' => 'Tìm hiểu nhu cầu đào tạo mới để xây dựng chương trình phù hợp.', 'trang_thai' => 'active', 'ds' => 15, 'de' => -10],
            ['ten' => 'Đánh giá cơ sở vật chất', 'mo_ta' => 'Lấy ý kiến về trang thiết bị phòng máy và hệ thống quản lý.', 'trang_thai' => 'draft', 'ds' => 5, 'de' => -15],
            ['ten' => 'Khảo sát mức độ hài lòng dịch vụ hỗ trợ', 'mo_ta' => 'Đánh giá dịch vụ tư vấn, hỗ trợ kỹ thuật.', 'trang_thai' => 'active', 'ds' => 45, 'de' => 10],
            ['ten' => 'Phản hồi về kỳ thi cuối khóa', 'mo_ta' => 'Khảo sát ý kiến về hình thức thi và phương thức chấm điểm.', 'trang_thai' => 'closed', 'ds' => 60, 'de' => -20],
        ];

        foreach ($surveyData as $s) {
            $sid = DB::table('table_center_survey')->insertGetId([
                'ten' => $s['ten'], 'mo_ta' => $s['mo_ta'],
                'program_id' => $programs[array_rand($programs)],
                'trang_thai' => $s['trang_thai'],
                'ngay_bat_dau' => Carbon::now()->subDays($s['ds'])->toDateString(),
                'ngay_ket_thuc' => Carbon::now()->subDays($s['de'])->toDateString(),
                'created_by' => 'admin@trungtam.vn',
                'created_at' => Carbon::now()->subDays($s['ds']),
                'updated_at' => now(),
            ]);

            // Questions: columns = id, survey_id, noi_dung, loai, options, thu_tu, required
            $qs = [
                ['noi_dung' => 'Bạn đánh giá mức độ hài lòng tổng thể?', 'loai' => 'rating', 'thu_tu' => 1],
                ['noi_dung' => 'Nội dung chương trình có phù hợp với mong đợi?', 'loai' => 'rating', 'thu_tu' => 2],
                ['noi_dung' => 'Giảng viên truyền đạt kiến thức rõ ràng?', 'loai' => 'rating', 'thu_tu' => 3],
                ['noi_dung' => 'Tài liệu và bài giảng hỗ trợ tốt cho việc học?', 'loai' => 'rating', 'thu_tu' => 4],
                ['noi_dung' => 'Bạn có đề xuất gì để cải thiện chương trình?', 'loai' => 'text', 'thu_tu' => 5],
            ];
            foreach ($qs as $q) {
                DB::table('table_center_survey_question')->insert([
                    'survey_id' => $sid, 'noi_dung' => $q['noi_dung'],
                    'loai' => $q['loai'], 'thu_tu' => $q['thu_tu'], 'required' => 1,
                ]);
            }
        }
        $this->command->info('✅ Seeded 6 surveys with 5 questions each.');

        // Seed responses: columns = id, survey_id, question_id, masv, answer, rating, created_at, updated_at
        $activeSids = DB::table('table_center_survey')->where('trang_thai', 'active')->pluck('id')->toArray();
        $textAnswers = ['Rất tốt', 'Nên bổ sung thêm bài thực hành', 'Thời gian hợp lý', 'Giảng viên tuyệt vời', 'Cần cải thiện tài liệu', 'Rất hài lòng', 'Khá ổn', 'Tốt lắm'];

        foreach ($activeSids as $sid) {
            $qids = DB::table('table_center_survey_question')->where('survey_id', $sid)->get();
            foreach (array_slice($students, 0, rand(3, 8)) as $masv) {
                foreach ($qids as $q) {
                    DB::table('table_center_survey_response')->insert([
                        'survey_id' => $sid, 'question_id' => $q->id, 'masv' => $masv,
                        'answer' => $q->loai === 'text' ? $textAnswers[array_rand($textAnswers)] : null,
                        'rating' => $q->loai === 'rating' ? rand(3, 5) : null,
                        'created_at' => Carbon::now()->subDays(rand(1, 30)),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
        $this->command->info('✅ Seeded survey responses.');
    }
}
