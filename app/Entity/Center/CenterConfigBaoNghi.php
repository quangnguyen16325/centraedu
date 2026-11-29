<?php

namespace App\Entity\Center;

use Illuminate\Database\Eloquent\Model;

class CenterConfigBaoNghi extends Model
{
    protected $table = 'table_center_config_baonghi';

    protected $fillable = [
        'center_id',
        'ten_cau_hinh',
        'pham_vi',
        'target_ids',
        'trang_thai',
        'ghi_chu',
        'hv_enable',
        'hv_min_advance_minutes',
        'hv_approver_role',
        'hv_max_leave_days',
        'hv_max_leave_percent',
        'hv_max_consecutive_days',
        'custom_rules_hv',
        'hv_baoluu_max_count',
        'hv_baoluu_max_days',
        'hv_baoluu_min_sessions',
        'hv_baoluu_nguong_ngay_kiem_tra_trinh_do',
        'gv_enable',
        'gv_min_advance_hours',
        'gv_approver_role',
        'gv_max_leave_days_monthly',
        'gv_max_leave_percent',
        'gv_max_consecutive_days',
        'custom_rules_gv',
        'makeup_enable',
        'makeup_min_advance_days',
        'makeup_creator_roles',
    ];

    protected $casts = [
        'target_ids' => 'array',
        'custom_rules_hv' => 'array',
        'custom_rules_gv' => 'array',
        'hv_enable' => 'boolean',
        'gv_enable' => 'boolean',
        'makeup_enable' => 'boolean',
        'hv_min_advance_minutes' => 'integer',
        'hv_max_leave_days' => 'integer',
        'hv_max_leave_percent' => 'float',
        'hv_max_consecutive_days' => 'integer',
        'hv_baoluu_max_count' => 'integer',
        'hv_baoluu_max_days' => 'integer',
        'hv_baoluu_min_sessions' => 'integer',
        'hv_baoluu_nguong_ngay_kiem_tra_trinh_do' => 'integer',
        'gv_min_advance_hours' => 'integer',
        'gv_max_leave_days_monthly' => 'integer',
        'gv_max_leave_percent' => 'float',
        'gv_max_consecutive_days' => 'integer',
        'makeup_min_advance_days' => 'integer',
    ];
}
