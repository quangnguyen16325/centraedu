<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * Kế hoạch giảng dạy (ĐCCT) — now in table_decuongchitiet_noidunggiangday.
 *
 * This entity maps a curriculum framework (khung CT) + course (hocphan)
 * to lesson content rows in table_hocphan_noidung.
 *
 * Each row says: "For this khung + hocphan, use this lesson content, with this CLO."
 *
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class kehoachgiangday extends Model
{
    protected $table = 'table_decuongchitiet_noidunggiangday';

    protected $fillable = [
        'id',
        'hocphan_noidung_id',
        'khungchuongtrinh_id',
        'id_hocphan',
        'cdrhocphan',
    ];

    /**
     * Nội dung bài học gốc (buoi, noidung_chuong, hoatdongdayhoc, etc.)
     */
    public function hocphanNoidung()
    {
        return $this->belongsTo(HocphanNoidung::class, 'hocphan_noidung_id', 'id');
    }

    // ---- Backward-compat accessors: delegate to hocphanNoidung ----

    public function getBuoiAttribute()
    {
        return $this->hocphanNoidung->buoi ?? null;
    }

    public function getNoidungAttribute()
    {
        return $this->hocphanNoidung->noidung_chuong ?? null;
    }

    public function getNoidungChuongAttribute()
    {
        return $this->hocphanNoidung->noidung_chuong ?? null;
    }

    public function getHoatdongdayhocAttribute()
    {
        return $this->hocphanNoidung->hoatdongdayhoc ?? null;
    }

    public function getBaidanhgiaAttribute()
    {
        return $this->hocphanNoidung->baidanhgia ?? null;
    }

    public function getThuochocphanAttribute()
    {
        return $this->hocphanNoidung->thuochocphan ?? null;
    }

    /**
     * Backward-compat: old code uses ->khungchuongtrinh, map to khungchuongtrinh_id.
     */
    public function getKhungchuongtrinhAttribute()
    {
        return $this->attributes['khungchuongtrinh_id'] ?? null;
    }

    public function setKhungchuongtrinhAttribute($value)
    {
        $this->attributes['khungchuongtrinh_id'] = $value;
    }
}
