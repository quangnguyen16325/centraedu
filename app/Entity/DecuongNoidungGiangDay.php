<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * Mapping ĐCCT → Nội dung giảng dạy.
 *
 * Mỗi row ánh xạ: khung chương trình + học phần → nội dung bài học (table_hocphan_noidung),
 * kèm CĐR học phần (cdrhocphan) riêng cho ĐCCT đó.
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class DecuongNoidungGiangDay extends Model
{
    protected $table = 'table_decuongchitiet_noidunggiangday';

    protected $fillable = [
        'hocphan_noidung_id',
        'khungchuongtrinh_id',
        'id_hocphan',
        'cdrhocphan',
        'buoi',
        'hoatdongdayhoc',
        'baidanhgia',
        'ngay_hien_thi',
        'han_hoan_thanh',
        'media_url',
        'mo_ta',
        'trangthai',
    ];

    /**
     * Nội dung bài học gốc.
     */
    public function hocphanNoidung()
    {
        return $this->belongsTo(HocphanNoidung::class, 'hocphan_noidung_id', 'id');
    }
}
