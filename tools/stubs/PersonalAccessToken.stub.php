<?php

namespace Laravel\Sanctum;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

/**
 * @property Model|null $tokenable
 * @property Carbon|null $expires_at
 * @property Carbon|null $created_at
 */
class PersonalAccessToken extends Model
{
}
