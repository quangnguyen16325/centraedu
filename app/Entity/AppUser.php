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
class AppUser extends Authenticatable
{
    use HasApiTokens;
    use SoftDeletes;

    protected $table = 'table_sinhvien';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'masv', 'hodem', 'ten', 'email', 'password', 'phone',
        'dienthoai', 'is_center', 'is_activated', 'google_id',
        'social_provider',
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
