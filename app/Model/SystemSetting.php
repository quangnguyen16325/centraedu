<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class SystemSetting extends Model
{
    protected $table = 'table_settings';

    protected $fillable = [
        'key',
        'value',
        'label',
        'group',
    ];
}
