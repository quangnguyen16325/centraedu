<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * Model ánh xạ email đăng nhập → vai trò (login_role) và cấu hình session.
 * Thay thế các if-chain email cứng trong SocialAccountController.
 *
 * @property int $id
 * @property int|null $id_gv
 * @property string $email
 * @property string $login_role
 * @property string $redirect_route
 * @property array|null $session_flags
 * @property int $is_active
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder|UserPermission where(string $column, mixed $value)
 * @method static \Illuminate\Database\Eloquent\Builder|UserPermission active()
 * @method static UserPermission findOrFail(mixed $id)
 * @method static UserPermission|null first()
 */
class UserPermission extends Model
{
    protected $table = 'table_user_permissions';

    protected $fillable = [
        'id_gv',
        'email',
        'login_role',
        'redirect_route',
        'session_flags',
        'is_active',
    ];

    protected $casts = [
        'session_flags' => 'array',
        'is_active' => 'integer',
    ];

    /**
     * Scope lấy user đang active.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', 1);
    }
}
