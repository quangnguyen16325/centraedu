<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class CmsCategories extends Model
{
    public $timestamps = false;

    protected $table = 'table_cms_categories';
    protected $primaryKey = 'CategoryID';
    protected $fillable = [
        'CategoryID',
        'CategoryName',
        'slug',
        'Index',
        'allowed_roles',
    ];

    protected $casts = [
        'allowed_roles' => 'array',
    ];

    public function posts()
    {
        return $this->hasMany(Cms::class, 'CategoryID', 'CategoryID');
    }
}
