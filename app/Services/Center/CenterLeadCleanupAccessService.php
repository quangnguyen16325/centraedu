<?php

namespace App\Services\Center;

use Illuminate\Http\Request;

class CenterLeadCleanupAccessService
{
    /**
     * Allow cleanup for system administrators on Kotora.
     *
     * @param Request $request
     *
     * @return bool
     */
    public function canManage(Request $request): bool
    {
        return 'kotora.edu.vn' === $request->getHost()
            && $request->hasSession()
            && (bool)$request->session()->get('emailadmin')
            && !$request->session()->get('is_center_internal_staff')
            && !$request->session()->get('is_trial_report_viewer');
    }
}
