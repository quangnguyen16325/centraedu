<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * Nội dung bài học (lesson content) thuần.
 *
 * Mỗi học phần có 1 bộ nội dung bài học (buổi, chương, hoạt động dạy-học...).
 * Bảng này KHÔNG liên quan đến khung chương trình.
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class HocphanNoidung extends Model
{
    protected $table = 'table_hocphan_noidung';

    protected $fillable = [
        'id_hocphan',
        'id_lhp',
        'buoi',
        'noidung_chuong',
        'hoatdongdayhoc',
        'baidanhgia',
        'cdrhocphan',
        'thuochocphan',
        'ngay_hien_thi',
        'han_hoan_thanh',
        'media_url',
        'mo_ta',
        'trangthai',
    ];

    /**
     * Các mapping ĐCCT sử dụng nội dung này.
     */
    public function decuongMappings()
    {
        return $this->hasMany(DecuongNoidungGiangDay::class, 'hocphan_noidung_id', 'id');
    }
}
