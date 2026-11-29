<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class KhaoSatMauTraloi extends Model
{
    protected $table = 'khaosat_mautraloi';
    protected $primaryKey = 'id';
    public $timestamps = false; // Check schema if needed

    protected $fillable = [
        'mau_id',
        'dapan',
        // Add other fields from DB schema
    ];
}
