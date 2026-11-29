<?php

namespace App\Controller\Admin\Teacher;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\Teacher\TeacherHandler;
use App\DTO\Admin\Teacher\CreateTeacherDTO;
use App\DTO\Admin\Teacher\UpdateTeacherDTO;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class TeacherController extends AbstractAdminController
{
    private $handler;

    public function __construct(TeacherHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Display list of teachers
     */
    public function index(Request $request)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $filter = \App\DTO\Admin\Teacher\TeacherFilterDTO::fromRequest($request);
        $dsGv = $this->handler->getFilteredTeachers($filter);
        $statistics = $this->handler->getStatistics();
        $dsDv = $this->handler->getDepartmentsForCreate();

        // Get unique chucdanh list for filter dropdown
        $dsChucdanh = \App\Entity\Giangvien::query()
            ->whereNotNull('chucdanh')
            ->where('chucdanh', '!=', '')
            ->distinct()
            ->pluck('chucdanh');

        return view('admincp.giangvien.list_giangvien', compact('dsGv', 'filter', 'statistics', 'dsDv', 'dsChucdanh'));
    }

    /**
     * Display list of all staff
     */
    public function indexStaff()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsGv = $this->handler->getAllStaff();

        return view('admincp.giangvien.list_canbo', compact('dsGv'));
    }

    /**
     * Show form to create new teacher
     */
    public function create()
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dsDv = $this->handler->getDepartmentsForCreate();

        return view('admincp.giangvien.add_giangvien', compact('dsDv'));
    }

    /**
     * Store new teacher
     */
    public function store(Request $request): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = new CreateTeacherDTO(
            $request->hodem,
            $request->ten,
            $request->username,
            $request->phone,
            $request->chucdanh,
            $request->email,
            $request->donviId,
            $request->isGv ?? 1,
            (int) ($request->isThinhGiang ?? 0),
            $request->phongbanId,
            $request->doantheId,
            $request->password,
            $request->ngaysinh,
            $request->phoneCq,
            $request->ngach,
            $request->chucDoanthe,
            $request->chucChinhquyen,
            $request->avatarUrl,
            $request->website,
            $request->scv,
            $request->scholar,
            $request->fields
        );

        return $this->handler->createTeacher($dto);
    }

    /**
     * Show form to edit teacher
     */
    public function edit(int $id)
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $data = $this->handler->getTeacherForEdit($id);
        $gv = $data['teacher'];
        $dsDv = $data['departments'];

        return view('admincp.giangvien.edit_giangvien', compact('id', 'gv', 'dsDv'));
    }

    /**
     * Update teacher information
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp');
        }

        $dto = new UpdateTeacherDTO(
            $id,
            $request->hodem,
            $request->ten,
            $request->username,
            $request->phone,
            $request->chucdanh,
            $request->email,
            $request->donviId,
            $request->isGv ?? 1,
            (int) ($request->isThinhGiang ?? 0),
            $request->phongbanId,
            $request->doantheId,
            $request->password,
            $request->ngaysinh,
            $request->phoneCq,
            $request->ngach,
            $request->chucDoanthe,
            $request->chucChinhquyen,
            $request->avatarUrl,
            $request->website,
            $request->scv,
            $request->scholar,
            $request->fields
        );

        return $this->handler->updateTeacher($dto);
    }
}
