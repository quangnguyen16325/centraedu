<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

/**
 * @property int $id
 * @property string|null $deleted_at
 * @property string|null $avatar_url
 */
class AppTeacher extends Authenticatable
{
    use HasApiTokens;
    use SoftDeletes;

    protected $table = 'table_giangvien';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'ma_gv', 'hodem', 'ten', 'email', 'password', 'phone',
    ];

    protected $hidden = [
        'password',
    ];

    /**
     * Get full name.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return trim(($this->hodem ?? '') . ' ' . ($this->ten ?? ''));
    }
}
