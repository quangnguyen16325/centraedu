<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\CmsHandler;
use App\DTO\Admin\CMS\CmsDTO;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\JsonResponse;

class CmsController extends AbstractAdminController
{
    private $handler;

    public function __construct(CmsHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
        include resource_path('views/home/common/path_config.php.inc');
        include_once resource_path('views/home/common/function.php');
    }

    private function getUserRoles(): array
    {
        $roles = [];
        if (session()->has('emailadmin')) $roles[] = 'admin';
        if (session()->has('emaildaotao') || session()->has('emailqldt')) $roles[] = 'qldt';
        if (session()->has('emailctsv')) $roles[] = 'ctsv';
        if (session()->has('emailkhaothi')) $roles[] = 'khaothi';
        if (session()->has('emailkhtc')) $roles[] = 'khtc';
        // Check custom login_role column mapping
        if (session()->has('login_role')) {
            $roles[] = session()->get('login_role');
        }
        
        return array_unique($roles);
    }

    /**
     * Home page with CMS content
     */
    public function index()
    {
        $data = $this->handler->getHomepageContent();

        return view('home.index')->with($data);
    }

    public function detail()
    {
        return view('home.detail');
    }

    public function kehoachnam()
    {
        return view('home.kehoachnam');
    }

    /**
     * CMS list for admin
     */
    public function getList(Request $request)
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }
        if (session()->has('emailgv')) $roles[] = 'gv';

        $keyword = $request->input('keyword');
        $cateId = $request->input('cateId');

        $cms = $this->handler->getCmsList($roles, $cateId, $keyword, 20);
        $categories = $this->handler->getAllCategories($roles);

        return view('admincp.cms.list', [
            'new' => $cms, 
            'categories' => $categories, 
            'request' => $request
        ]);
    }

    /**
     * Create form
     */
    public function getCreate()
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }
        if (session()->has('emailgv')) $roles[] = 'gv';

        $cate = $this->handler->getAllCategories($roles);

        return view('admincp.cms.create', ['cate' => $cate]);
    }

    /**
     * Edit form
     */
    public function getEdit($id)
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }
        if (session()->has('emailgv')) $roles[] = 'gv';

        $UserID = session()->get('email');

        if (null != session()->get('emailadmin')) {
            $UserID = 0;
        }

        $data = $this->handler->getCmsForEdit($id);
        $cate = $this->handler->getAllCategories($roles);

        return view('admincp.cms.edit', ['cms' => $data['cms'], 'cate' => $cate, 'UserID' => $UserID]);
    }

    /**
     * Delete CMS item
     */
    public function getDelete($id)
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->handler->deleteCms($id);
        Session::flash('flash_message', 'Tin tức đã được xóa!');

        return redirect()->route('ad.cms.get.list');
    }

    /**
     * Create new CMS item
     */
    public function postCreate(Request $request)
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->validate($request, [
            'Title' => 'required',
            'CategoryID' => 'required',
            'Status' => 'required',
            'Content' => 'required',
        ], [
            'title.required' => 'Vui lòng nhập Tiêu đề',
            'CategoryID.required' => 'Vui lòng nhập Danh mục tin',
            'Status.required' => 'Vui lòng nhập Trạng thái',
            'Content.required' => 'Vui lòng nhập Nội dung',
        ]);

        $UserID = (null != session()->get('emailadmin')) ? 0 : session()->get('email');

        $strAttachment = '';

        if ($request->hasFile('Attachment')) {
            try {
                $files = $request->file('Attachment');

                if (!is_array($files)) {
                    $files = [$files];
                }
                $strAttachment = $this->handler->handleFileUploads($files);
            } catch (\InvalidArgumentException $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        $dto = CmsDTO::fromRequest($request, $strAttachment);
        $this->handler->createCms($dto, $UserID);

        Session::flash('flash_message', 'Tin tức đã được thêm!');

        return redirect()->route('ad.cms.get.list');
    }

    /**
     * Update CMS item
     */
    public function postEdit(Request $request, $id)
    {
        $roles = $this->getUserRoles();
        if (empty($roles) && !session()->has('emailgv')) {
            return redirect()->route('ad.getLoginAD');
        }

        $this->validate($request, [
            'Title' => 'required',
            'CategoryID' => 'required',
            'Status' => 'required',
            'Content' => 'required',
        ], [
            'title.required' => 'Vui lòng nhập Tiêu đề',
            'CategoryID.required' => 'Vui lòng nhập Danh mục tin',
            'Status.required' => 'Vui lòng nhập Trạng thái',
            'Content.required' => 'Vui lòng nhập Nội dung',
        ]);

        $UserID = (null != session()->get('emailadmin')) ? 0 : session()->get('email');

        $attachment = null;

        if ($request->hasFile('Attachment')) {
            try {
                $files = $request->file('Attachment');

                if (!is_array($files)) {
                    $files = [$files];
                }
                $attachment = $this->handler->handleFileUploads($files);
            } catch (\InvalidArgumentException $e) {
                return back()->with('error', $e->getMessage());
            }
        }

        $dto = CmsDTO::fromRequest($request, $attachment);
        $this->handler->updateCms($id, $dto, $UserID);

        Session::flash('flash_message', 'Tin tức đã được cập nhật!');

        return redirect()->route('ad.cms.get.list');
    }

    /**
     * Upload image via AJAX
     */
    public function uploadImage(Request $request): JsonResponse
    {
        if (!$request->hasFile('file')) {
            return response()->json(['message' => 'Không tìm thấy file'], 400);
        }

        try {
            $file = $request->file('file');
            $url = $this->handler->handleFileUploads([$file]);
            // Remove the trailing '||'
            $url = trim($url, '|');

            return response()->json([
                'uploaded' => 1,
                'fileName' => basename($url),
                'url' => $url,
                'message' => 'Upload thành công'
            ]);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
