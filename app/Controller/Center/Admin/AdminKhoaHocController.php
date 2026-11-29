<?php

namespace App\Controller\Center\Admin;

use App\Controller\Controller;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Handler\Center\Admin\AdminKhoaHocHandler;
use Illuminate\Routing\Redirector;

class AdminKhoaHocController extends Controller
{
    /**
     * Constructor for AdminKhoaHocController.
     *
     * @param AdminKhoaHocHandler $handler
     */
    public function __construct(
        private readonly AdminKhoaHocHandler $handler
    ) {
    }

    /**
     * Get course list view with filtering and status updates.
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function index(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $search = request('search');
        $programId = request('program_id');
        $categoryId = request('category_id');
        $status = request('trang_thai');

        $result = $this->handler->indexData([
            'search' => $search,
            'program_id' => $programId,
            'category_id' => $categoryId,
            'trang_thai' => $status,
        ]);

        $courses = $result['courses'];
        $overviewStats = $result['overviewStats'];
        $programs = $result['programs'];
        $categories = $result['categories'];
        $activeFilters = $result['activeFilters'];
        $search = $result['search'];

        return view('trungtam.khoahoc.index', compact(
            'courses',
            'overviewStats',
            'programs',
            'categories',
            'activeFilters',
            'search',
            'programId',
            'categoryId',
            'status'
        ));
    }

    /**
     * Get course creation view.
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function create(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $formData = $this->handler->getFormData();
        $programs = $formData['programs'];
        $categories = $formData['categories'];
        $teachers = $formData['teachers'];
        $autoMa = $formData['autoMa'] ?? '';

        return view('trungtam.khoahoc.create', compact('programs', 'categories', 'teachers', 'autoMa'));
    }

    /**
     * Check if a course code exists.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function checkMaKhoa(Request $r): JsonResponse
    {
        $exists = $this->handler->checkMaKhoa($r->ma);

        return response()->json(['exists' => $exists]);
    }

    /**
     * Store a new course.
     *
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function store(Request $r): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $courseName = $this->handler->storeCourse(
            $r->all(),
            $r->file('thumbnail'),
            $r->file('video_intro') ?? $r->file('video_preview'),
            session('emailtrungtam')
        );

        return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Đã thêm khóa học ' . $courseName);
    }

    /**
     * Get course detail view.
     *
     * @param int|string $id
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function show($id): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $showData = $this->handler->getShowData($id);

        if (!$showData) {
            return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Không tìm thấy khóa học');
        }

        $course = $showData['course'];
        $sections = $showData['sections'];
        $lectures = $showData['lectures'];
        $students = $showData['students'];
        $classes = $showData['classes'];
        $programs = $showData['programs'];
        $categories = $showData['categories'];
        $teachers = $showData['teachers'];

        return view('trungtam.khoahoc.show', compact('course', 'sections', 'lectures', 'students', 'classes', 'programs', 'categories', 'teachers'));
    }

    /**
     * Get course editing view.
     *
     * @param int|string $id
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function edit($id): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $course = $this->handler->getCourse($id);

        if (!$course) {
            return redirect('/admincp/center/khoa-hoc');
        }

        $formData = $this->handler->getFormData();
        $programs = $formData['programs'];
        $categories = $formData['categories'];
        $teachers = $formData['teachers'];

        return view('trungtam.khoahoc.edit', compact('course', 'programs', 'categories', 'teachers'));
    }

    /**
     * Update an existing course.
     *
     * @param Request $r
     * @param int|string $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function update(Request $r, $id): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->updateCourse(
            $id,
            $r->all(),
            $r->file('thumbnail'),
            $r->file('video_intro') ?? $r->file('video_preview')
        );

        return redirect('/admincp/center/khoa-hoc/' . $id)->with('flash_message', 'Đã cập nhật khóa học');
    }

    /**
     * Delete a course.
     *
     * @param int|string $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroy($id): Application|RedirectResponse|Redirector
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        $this->handler->destroyCourse($id);

        return redirect('/admincp/center/khoa-hoc')->with('flash_message', 'Đã xóa khóa học');
    }
}
