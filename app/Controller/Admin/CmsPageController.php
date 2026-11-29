<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\CmsPageHandler;
use App\DTO\Admin\CMS\CmsPageDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CmsPageController extends AbstractAdminController
{
    private $handler;

    public function __construct(CmsPageHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function index()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $pages = $this->handler->getAllPages();
        return view('admincp.cms_page.index', compact('pages'));
    }

    public function create()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        return view('admincp.cms_page.create');
    }

    public function store(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->validate($request, [
            'title' => 'required|max:255',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự',
        ]);

        $dto = CmsPageDTO::fromRequest($request);
        $this->handler->createPage($dto);

        Session::flash('flash_message', 'Trang thông tin đã được thêm thành công!');
        return redirect()->route('ad.cms_page.index');
    }

    public function edit($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $page = $this->handler->getPage($id);
        return view('admincp.cms_page.edit', compact('page'));
    }

    public function update(Request $request, $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->validate($request, [
            'title' => 'required|max:255',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề',
            'title.max' => 'Tiêu đề không được vượt quá 255 ký tự',
        ]);

        $dto = CmsPageDTO::fromRequest($request);
        $this->handler->updatePage($id, $dto);

        Session::flash('flash_message', 'Trang thông tin đã được cập nhật thành công!');
        return redirect()->route('ad.cms_page.index');
    }

    public function destroy($id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->deletePage($id);
        
        Session::flash('flash_message', 'Trang thông tin đã được xóa!');
        return redirect()->route('ad.cms_page.index');
    }
}
