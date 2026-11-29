<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class Cms extends Model
{
    public const CREATED_AT = 'DateCreated';
    public const UPDATED_AT = 'DateUpdated';
    protected $table = 'table_cms';
    protected $primaryKey = 'CmsID';
    protected $fillable = [
        'CmsID',
        'UserID',
        'CategoryID',
        'Title_l0',
        'Slug_l0',
        'Content_l0',
        'Attachment',
        'Status',
        'DateCreated',
        'DateUpdated',
    ];
}
