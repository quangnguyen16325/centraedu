<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\SettingHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingController extends AbstractAdminController
{
    public function __construct(
        private readonly SettingHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display settings list.
     *
     * @return View|RedirectResponse
     */
    public function index(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.settings.index', $this->handler->getSettingsIndexData());
    }

    /**
     * Save updated settings.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $this->handler->updateSettings(
            (array)$request->input('settings', []),
            (array)$request->file('settings_files', [])
        );

        session()->flash('flash_message', 'Đã cập nhật cấu hình hệ thống thành công!');

        return redirect()->route('admin.settings.index');
    }
}
