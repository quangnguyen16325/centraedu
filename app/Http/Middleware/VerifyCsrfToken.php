<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as BaseVerifier;

class VerifyCsrfToken extends BaseVerifier
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'get_ajax_hocky',
        'api/center/vnpay-ipn',
        'api/center/momo-ipn',
        'api/center/payos-webhook',
        'api/center/zoom-webhook',
        '*/webhook/livekit',
        'prejoin/*/join',
    ];
}
