<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BanGiamHieuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Get BGH members (assuming donvi_id = 3 based on controller logic)
        $bghMembers = DB::table('table_giangvien')
            ->where('donvi_id', 3)
            ->get();

        foreach ($bghMembers as $member) {
            $chucnangquanly = '';

            // 2. Assign duties based on chucdanh/position (simplified logic)
            if (false !== strpos($member->chuc_chinhquyen, 'Hiệu trưởng') && false === strpos($member->chuc_chinhquyen, 'Phó')) {
                $chucnangquanly = '<p><strong>Nhiệm vụ của Hiệu trưởng:</strong></p>
<ul>
<li>Lãnh đạo, quản lý toàn diện các mặt hoạt động của Nhà trường theo quy định của pháp luật và Quy chế tổ chức, hoạt động của Trường.</li>
<li>Trực tiếp chỉ đạo các lĩnh vực: Chiến lược phát triển; Tổ chức cán bộ; KH-TC; Đào tạo SĐH; Hợp tác quốc tế; Thanh tra pháp chế; Thi đua khen thưởng; Hội đồng KH&amp;ĐT.</li>
<li>Phụ trách các đơn vị: Phòng TCHC; Phòng KHTC; Phòng Đào tạo (mảng SĐH); Phòng KHCN&amp;HTQT; Phòng Thanh tra - Pháp chế.</li>
<li>Sinh hoạt tại Khoa Khoa học máy tính.</li>
</ul>';
            } elseif (false !== strpos($member->chuc_chinhquyen, 'Phó Hiệu trưởng')) {
                // Distinguish between Vice Rectors if possible, otherwise generic VR duties
                if ('Hùng' == $member->ten) { // Example: PHT Huynh Cong Phap (if applicable) or similar
                     $chucnangquanly = '<p><strong>Nhiệm vụ của Phó Hiệu trưởng:</strong></p>
<ul>
<li>Giúp Hiệu trưởng theo dõi, chỉ đạo các lĩnh vực: Đào tạo đại học; Công tác sinh viên; Khảo thí &amp; Đảm bảo chất lượng giáo dục; Công nghệ thông tin; Truyền thông.</li>
<li>Phụ trách các đơn vị: Phòng Đào tạo (mảng ĐH); Phòng CTSV; Phòng KT&amp;ĐBCLGD; Trung tâm CNTT&amp;TT; Trung tâm Học liệu &amp; Truyền thông.</li>
<li>Sinh hoạt tại Khoa Kỹ thuật máy tính &amp; Điện tử.</li>
</ul>';
                } else {
                    $chucnangquanly = '<p><strong>Nhiệm vụ của Phó Hiệu trưởng:</strong></p>
<ul>
<li>Giúp Hiệu trưởng theo dõi, chỉ đạo các lĩnh vực: Cơ sở vật chất; Dự án đầu tư; An ninh trật tự; Phòng chống cháy nổ; Y tế học đường; Vệ sinh môi trường; Thư viện.</li>
<li>Phụ trách các đơn vị: Phòng Quản trị - Thiết bị; Trạm Y tế; Tổ Bảo vệ.</li>
<li>Sinh hoạt tại Khoa Kinh tế số &amp; Thương mại điện tử.</li>
</ul>';
                }
            } else {
                // Generics for other members if any
                $chucnangquanly = '<p>Thực hiện các nhiệm vụ được Hiệu trưởng phân công.</p>';
            }

            // Check if record exists
            $exists = DB::table('table_giangvien_chucnang')->where('id_gv', $member->id)->exists();

            if (!$exists) {
                DB::table('table_giangvien_chucnang')->insert([
                    'id_gv' => $member->id,
                    'chucnangquanly' => $chucnangquanly,
                    'chucnanggiangday' => '<p>Tham gia giảng dạy các học phần thuộc chuyên môn.</p>',
                    'chucnangnghiencuukhoahoc' => '<p>Tham gia thực hiện các đề tài nghiên cứu khoa học các cấp.</p>',
                    'chucnangphucvucongdong' => '<p>Tham gia các hoạt động phục vụ cộng đồng theo kế hoạch của Nhà trường.</p>',
                    'dateUpdated' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
