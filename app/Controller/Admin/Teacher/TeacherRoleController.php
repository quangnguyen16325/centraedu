<?php

namespace App\Controller\Admin\Teacher;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Teacher\TeacherHandler;
use App\Handler\Admin\Teacher\TeacherRoleHandler;
use App\DTO\Admin\Teacher\TeacherRoleDTO;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TeacherRoleController extends AbstractAdminController
{
    private $teacherHandler;
    private $roleHandler;

    public function __construct(
        TeacherHandler $teacherHandler,
        TeacherRoleHandler $roleHandler
    ) {
        parent::__construct();
        $this->teacherHandler = $teacherHandler;
        $this->roleHandler = $roleHandler;
    }

    /**
     * Display list of teacher roles/functions
     */
    public function index()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        return view('admincp.chucnang.list_chucnang');
    }

    /**
     * Display teachers by department
     */
    public function indexByDepartment(string $slug)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->teacherHandler->getTeachersByDepartment($slug);
        $sql = $data['teachers'];

        return view('admincp.chucnang.list_chucnang_phong', compact('sql', 'slug'));
    }

    /**
     * Show form to add role to teacher
     */
    public function create(Request $req, int $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $slug = $req->slug;

        return view('admincp.chucnang.add_giangvien', compact('id', 'slug'));
    }

    /**
     * Show form to edit teacher role
     */
    public function edit(Request $req, int $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $slug = $req->slug;

        return view('admincp.chucnang.edit_giangvien', compact('id', 'slug'));
    }

    /**
     * Store new teacher role assignment
     */
    public function store(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = new TeacherRoleDTO(
            $request->id_gv,
            $request->chucnangquanly,
            $request->chucnanggiangday,
            $request->chucnangnghiencuukhoahoc,
            $request->chucnangphucvucongdong,
            $request->slug
        );

        return $this->roleHandler->createRole($dto);
    }

    /**
     * Update teacher role assignment
     */
    public function update(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = new TeacherRoleDTO(
            $request->id_gv,
            $request->chucnangquanly,
            $request->chucnanggiangday,
            $request->chucnangnghiencuukhoahoc,
            $request->chucnangphucvucongdong,
            $request->slug
        );

        return $this->roleHandler->updateRole($dto);
    }
}
