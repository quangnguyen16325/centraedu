<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

class CmsPage extends Model
{
    protected $table = 'table_cms_page';
    protected $fillable = [
        'title',
        'slug',
        'content',
        'status',
    ];
}
