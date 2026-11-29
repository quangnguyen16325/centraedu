<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * CenterRedirectController
 *
 * Xử lý các redirect URL cũ sang URL mới theo domain.
 * - Center domain: /hoc-vien/*
 * - University domain: /sv/center/*
 */
class CenterRedirectController extends Controller
{
    /**
     * Redirect từ /center/hocvien/* hoặc /admincp/center/hocvien/*
     * sang đúng prefix tuỳ theo domain.
     *
     * @param string $any  phần URL còn lại (wildcard)
     */
    public function hocVienRedirect(string $any = ''): RedirectResponse
    {
        $base = config('app.is_center') ? '/hoc-vien' : '/sv/center';
        return redirect($base . '/' . $any);
    }
}
