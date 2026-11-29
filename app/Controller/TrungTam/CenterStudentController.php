<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CenterStudentTagHandler;
use App\Handler\TrungTam\CenterStudentHandler;
use App\Traits\JsonApiTrait;
use App\Validators\Request\CenterStudentRequestValidator;
use App\Validators\Request\MentorAssignmentValidator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CenterStudentController extends AbstractAdminController
{
    use JsonApiTrait;

    /**
     * CenterStudentController constructor.
     *
     * @param CenterStudentHandler $handler
     * @param CenterStudentRequestValidator $requestValidator
     * @param MentorAssignmentValidator $mentorAssignmentValidator
     * @param CenterStudentTagHandler $studentTagHandler
     */
    public function __construct(
        private readonly CenterStudentHandler $handler,
        private readonly CenterStudentRequestValidator $requestValidator,
        private readonly MentorAssignmentValidator $mentorAssignmentValidator,
        private readonly CenterStudentTagHandler $studentTagHandler
    ) {
        parent::__construct();
    }

    /**
     * List center students with filters and pagination.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        $filters = $this->requestValidator->validateIndexFilters($request);
        $search = $filters['search'] ?? null;
        $lhpId = $filters['lhp_id'] ?? null;
        $programId = $filters['program_id'] ?? null;
        $courseId = $filters['course_id'] ?? null;
        $classStatus = $filters['class_status'] ?? null;
        $accountStatus = $filters['account_status'] ?? null;
        $scoreSort = $filters['score_sort'] ?? null;

        if ($lhpId) {
            $students = $this->handler->getList((int)$lhpId, $programId ? (int)$programId : null, $courseId ? (int)$courseId : null, $search, $accountStatus, $scoreSort);
        } else {
            $students = $this->handler->getPaginatedUniqueStudents($search, $classStatus, $accountStatus, $scoreSort, $programId ? (int)$programId : null, $courseId ? (int)$courseId : null);
        }
        $classes = $this->handler->getClasses();
        $programs = $this->handler->getPrograms();
        $courses = $this->handler->getCourses();
        $counts = $this->handler->getStudentCounts();

        return view('trungtam.hocvien_admin.index', array_merge(
            compact('students', 'classes', 'programs', 'courses', 'search', 'lhpId', 'programId', 'courseId', 'classStatus', 'accountStatus', 'scoreSort'),
            $counts
        ));
    }

    /**
     * Show create new student form page.
     *
     * @return View
     */
    public function create(): View
    {
        $data = $this->handler->getStudentCreateData();

        return view('trungtam.hocvien_admin.create', $data);
    }

    /**
     * Download the student import template.
     *
     * @return BinaryFileResponse
     */
    public function downloadImportTemplate(): BinaryFileResponse
    {
        $response = response()->download(
            $this->handler->getImportTemplatePath(),
            'mau-import-hoc-vien.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }

    /**
     * Store a newly created student.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->requestValidator->validateCreate($request);
        $validated = array_merge($validated, $this->mentorAssignmentValidator->validateSelection($request));

        $masv = $this->handler->createStudent($validated);

        return redirect(route('ad.center.student.index'))
            ->with('flash_message', "Đã thêm thành công học viên mới [{$masv}]");
    }

    /**
     * Create a student from the class setup workflow.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function quickCreate(Request $request): JsonResponse
    {
        $validated = $this->requestValidator->validateCreate($request);
        $student = $this->handler->quickCreateStudent($validated);

        return response()->json([
            'success' => true,
            'message' => 'Đã tạo và chọn học viên ' . $student['masv'] . '.',
            'student' => $student,
        ], 201);
    }

    /**
     * Browse students for the class setup form.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function classSetupBrowser(Request $request): JsonResponse
    {
        $filters = $this->requestValidator->validateClassSetupBrowser($request);

        return response()->json($this->handler->getClassSetupStudents($filters));
    }

    /**
     * Show student detail page.
     *
     * @param string $masv
     *
     * @return View
     */
    public function show(string $masv): View
    {
        $detail = $this->handler->getStudentDetail($masv);

        if (!$detail) {
            $this->throwJsonNotFound('Không tìm thấy thông tin học viên.');
        }

        return view('trungtam.hocvien_admin.show', $detail);
    }

    /**
     * Show course registration form for a student.
     *
     * @param string $masv
     *
     * @return View
     */
    public function courseRegistration(string $masv): View
    {
        $data = $this->handler->getCourseRegistrationData($masv);

        if (empty($data)) {
            $this->throwJsonNotFound('Không tìm thấy thông tin học viên.');
        }

        return view('trungtam.hocvien_admin.course_registration', $data);
    }

    /**
     * Get the class history of a student.
     *
     * @param string $masv
     *
     * @return JsonResponse
     */
    public function classHistory(string $masv): JsonResponse
    {
        if (!$this->handler->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền xem học viên ngoài phạm vi phân công.');
        }

        return response()->json($this->handler->getStudentClassHistory($masv));
    }

    /**
     * Register selected courses for a student.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function registerCourses(string $masv, Request $request): RedirectResponse
    {
        $validated = $this->requestValidator->validateCourseRegistration($request);
        $result = $this->handler->registerCourses($masv, $validated['course_ids']);

        return redirect(route('ad.center.student.show', ['masv' => $masv]))
            ->with('flash_message', $result['message']);
    }

    /**
     * Show edit form for student.
     *
     * @param string $masv
     *
     * @return View
     */
    public function edit(string $masv): View
    {
        if (!$this->handler->canAccessStudent($masv)) {
            $this->throwJsonForbidden('Cố vấn học tập không có quyền chỉnh sửa học viên ngoài phạm vi phân công.');
        }

        $data = $this->handler->getStudentEditData($masv);

        if (empty($data)) {
            $this->throwJsonNotFound('Không tìm thấy thông tin học viên.');
        }

        return view('trungtam.hocvien_admin.edit', $data);
    }

    /**
     * Update student details.
     *
     * @param string $masv
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(string $masv, Request $request): RedirectResponse
    {
        $validated = $this->requestValidator->validateUpdate($request, $masv);
        $validated = array_merge($validated, $this->mentorAssignmentValidator->validateSelection($request));

        $this->handler->updateStudent($masv, $validated);

        return redirect(route('ad.center.student.index'))
            ->with('flash_message', 'Đã cập nhật thông tin học viên ' . $masv);
    }

    /**
     * Toggle student status (active / disabled).
     *
     * @param string $masv
     *
     * @return RedirectResponse
     */
    public function toggleStatus(string $masv): RedirectResponse
    {
        $this->handler->toggleStudentStatus($masv);

        return redirect()->back()
            ->with('flash_message', 'Đã cập nhật trạng thái hoạt động học viên ' . $masv);
    }

    /**
     * Delete student.
     *
     * @param string $masv
     *
     * @return RedirectResponse
     */
    public function destroy(string $masv): RedirectResponse
    {
        $this->handler->deleteStudent($masv);

        return redirect(route('ad.center.student.index'))
            ->with('flash_message', 'Đã xóa học viên ' . $masv);
    }

    /**
     * Import students from Excel.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function import(Request $request): RedirectResponse|JsonResponse
    {
        $this->requestValidator->validateImport($request);

        if ($request->wantsJson() || $request->has('students')) {
            $classId = (int)$request->input('center_lhp_id');
            $students = (array)$request->input('students', []);
            $result = $this->handler->importStudentsBatch($students, $classId);

            if ($result['success']) {
                $msg = "Đã import thành công {$result['imported']} học viên vào lớp.";
                $request->session()->flash('flash_message', $msg);

                return response()->json([
                    'success' => true,
                    'imported' => $result['imported'],
                    'message' => $msg,
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $result['error'] ?? 'Import thất bại. Vui lòng kiểm tra lại.',
            ], 422);
        }

        $result = $this->handler->importStudents(
            $request->file('file'),
            (int)$request->input('center_lhp_id')
        );

        if (!empty($result['errors'])) {
            return back()
                ->withInput()
                ->with('import_errors', $result['errors'])
                ->withErrors(['file' => 'Không import dữ liệu. Vui lòng kiểm tra các lỗi bên dưới.']);
        }

        $msg = "Đã import {$result['imported']} học viên";

        if ($result['skipped'] > 0) {
            $msg .= ", bỏ qua {$result['skipped']}";
        }

        return back()->with('flash_message', $msg);
    }

    /**
     * Check which import candidates already exist on the system.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function checkImportDuplicates(Request $request): JsonResponse
    {
        $data = $this->requestValidator->validateImportDuplicateCheck($request);

        return response()->json($this->handler->findExistingImportIdentifiers(
            $data['masvs'] ?? [],
            $data['emails'] ?? [],
            $data['phones'] ?? []
        ));
    }

    /**
     * Mark progress for a student.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function markProgress(Request $request): JsonResponse
    {
        $validated = array_merge($request->all(), $this->requestValidator->validateMarkProgress($request));
        $this->handler->markProgress($validated);

        return response()->json(['ok' => true]);
    }

    /**
     * Toggle an attention tag for a student enrollment.
     *
     * @param Request $request
     * @param string $masv
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function toggleStudentTag(Request $request, string $masv): JsonResponse
    {
        $request->merge(['masv' => $masv]);
        $result = $this->studentTagHandler->toggleFromStudent($request, $masv);
        $status = !empty($result['success']) ? 200 : 422;

        return response()->json($result, $status);
    }
}
