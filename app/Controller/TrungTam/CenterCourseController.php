<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterCourseHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Psr\Container\ContainerExceptionInterface;
use Psr\Container\NotFoundExceptionInterface;

class CenterCourseController extends AbstractAdminController
{
    protected CenterCourseHandler $handler;

    public function __construct(CenterCourseHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * @param Request $request
     *
     * @return Application|Factory|View
     */
    public function index(Request $request): Application|Factory|View
    {
        $programId = $request->input('program_id');
        $status = $request->input('trang_thai');
        $search = $request->input('search');

        $courses = $this->handler->getList(
            $programId ? (int)$programId : null, $status, $search
        );
        $programs = $this->handler->getPrograms();

        return view('trungtam.khoahoc.index', compact('courses', 'programs', 'programId', 'status', 'search'));
    }

    /**
     * @return Application|Factory|View
     */
    public function create(): Application|Factory|View
    {
        $programs = $this->handler->getPrograms();

        return view('trungtam.khoahoc.create', compact('programs'));
    }

    /**
     * @param int $id
     *
     * @return Application|Factory|View
     */
    public function edit(int $id): Application|Factory|View
    {
        $course = $this->handler->getById($id);

        if (!$course) {
            abort(404);
        }

        $programs = $this->handler->getPrograms();

        return view('trungtam.khoahoc.edit', compact('course', 'programs'));
    }

    /**
     * @param Request $request
     *
     * @throws ContainerExceptionInterface|NotFoundExceptionInterface
     *
     * @return Application|Redirector|RedirectResponse
     */
    public function store(Request $request): Application|Redirector|RedirectResponse
    {
        $request->validate(['ten' => 'required|string|max:255']);
        $data = $request->only([
            'ma_khoa_hoc', 'ten', 'mo_ta',
            'ngay_bat_dau', 'ngay_ket_thuc', 'trang_thai', 'hoc_phi', 'preview_limit',
        ]);

        $data['program_id'] = $request->input('program_id', []);
        $data['program_start'] = $request->input('program_start', []);
        $data['program_end'] = $request->input('program_end', []);
        $data['created_by'] = session()->get('email');
        $id = $this->handler->create($data);

        return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Đã tạo khóa học');
    }

    /**
     * @param int $id
     *
     * @return Application|Factory|View
     */
    public function show(int $id): Application|Factory|View
    {
        $course = $this->handler->getById($id);

        if (!$course) {
            abort(404);
        }

        $lessons = $this->handler->getCourseLessons($id, $course->program_id ?? null);

        return view('trungtam.khoahoc.show', compact('course', 'lessons'));
    }

    /**
     * @param Request $request
     * @param int $id
     *
     * @return Application|Redirector|RedirectResponse
     */
    public function update(Request $request, int $id): Application|Redirector|RedirectResponse
    {
        $request->validate(['ten' => 'required|string|max:255']);
        $data = $request->only([
            'ma_khoa_hoc', 'ten', 'mo_ta',
            'ngay_bat_dau', 'ngay_ket_thuc', 'trang_thai', 'so_luong_toi_da', 'hoc_phi', 'preview_limit',
        ]);
        $data['program_id'] = $request->input('program_id', []);
        $data['program_start'] = $request->input('program_start', []);
        $data['program_end'] = $request->input('program_end', []);
        $this->handler->update($id, $data);

        return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Thông tin khóa học đã được cập nhật');
    }

    /**
     * @param int $id
     *
     * @return Application|Redirector|RedirectResponse
     */
    public function destroy(int $id): Application|Redirector|RedirectResponse
    {
        $this->handler->delete($id);

        return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Đã xoá khóa học');
    }
}
