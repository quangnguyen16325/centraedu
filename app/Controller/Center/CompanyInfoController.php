<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CompanyInfoHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyInfoController extends Controller
{
    public function __construct(
        private readonly CompanyInfoHandler $handler
    ) {
    }

    /**
     * Display company info edit form for admin.
     *
     * @return Factory|View|Application
     */
    public function edit(): Factory|View|Application
    {
        $data = $this->handler->getEditData();

        return view('trungtam.company.edit', $data);
    }

    /**
     * Update company general info.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        try {
            $this->handler->updateCompanyInfo($request);

            return redirect()
                ->back()
                ->with('success', 'Cập nhật thông tin công ty thành công!');
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi cập nhật thông tin công ty: ' . $e->getMessage());
        }
    }
}
