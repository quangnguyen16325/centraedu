<?php

namespace App\Entity;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin \Illuminate\Database\Eloquent\Builder
 */
class categoryModels extends Model
{
    protected $table = 'cms_categories';

    // We don't define fillable or timestamps explicitly,
    // relying on Laravel defaults or expecting it to just work
    // for the ajax endpoints.
}
