<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class SinhvienTamTru extends Model
{
    protected $table = 'table_sinhvien_tamtru';

    protected $fillable = [
        'masv',
        'diachi',
        'thoigian', // based on usage in controller
        'email',
        // Add other fields as needed based on DB schema or usage
    ];

    // Disable timestamps if table doesn't have them, but handler inserts data.
    // Assuming created_at/updated_at might exist or not. Controller usage doesn't show.
    // Handler uses DB::table()->insertGetId($data).
    // Let's assume default timestamps unless error.
}
