<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienKhoaHocHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * HocVienKhoaHocController
 *
 * Thay thế các inline closures khoa-hoc, lop-hoc, tkb-thang, bai-hoc trong $centerHvRoutes.
 */
class HocVienKhoaHocController extends Controller
{
    public function __construct(
        private readonly HocVienKhoaHocHandler $handler
    ) {
    }

    /**
     * Redirect courses route to student classes list.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function danhSach(Request $request): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $courseParam = (string)$request->query('course', '');

        if ('' !== $courseParam) {
            return redirect($ctx['hvBase'] . '/lop-hoc?course=' . urlencode($courseParam));
        }

        return redirect($ctx['hvBase'] . '/lop-hoc');
    }

    /**
     * Redirect to the class learning workspace or class list filtered by course.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function chiTiet(int|string $id): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $data = $this->handler->getChiTietKhoaHoc((int)$id, $ctx['masv'], $ctx['hvBase']);

        if (!$data) {
            return redirect($ctx['hvBase'] . '/lop-hoc');
        }

        $courseName = $data['course']->ten ?? '';

        if ('' !== $courseName) {
            return redirect($ctx['hvBase'] . '/lop-hoc?course=' . urlencode($courseName));
        }

        return redirect($ctx['hvBase'] . '/lop-hoc');
    }

    /**
     * Display student classes list with course overview.
     *
     * @return View|RedirectResponse
     */
    public function lopHoc(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view('trungtam.hocvien.lop_hoc', $this->handler->getDanhSachKhoaHoc($ctx['masv'], $ctx['hvBase']));
    }

    public function vaoHoc($id)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }
        $data = $this->handler->getVaoHocData($id, $ctx['masv'], $ctx['hvBase']);

        if (isset($data['redirect'])) {
            return redirect($data['redirect'])->with($data['with_key'] ?? 'flash_message', $data['with_value'] ?? '');
        }

        return view('trungtam.hocvien.lop_hoc_learn', $data);
    }

    /**
     * Preview an assigned vocabulary PDF for a student.
     *
     * @param int $classId
     * @param int $materialId
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function previewVocabularyPdf(int $classId, int $materialId): StreamedResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return $this->handler->previewVocabularyPdf($classId, $materialId, $ctx['masv']);
    }

    /**
     * Preview an assigned material PDF for a student.
     *
     * @param int $classId
     * @param int $materialId
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function previewMaterialPdf(int $classId, int $materialId): StreamedResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return $this->handler->previewMaterialPdf($classId, $materialId, $ctx['masv']);
    }

    /**
     * Preview an assigned material Office document for a student.
     *
     * @param int $classId
     * @param int $materialId
     *
     * @return Response|StreamedResponse|RedirectResponse
     */
    public function previewMaterialOffice(int $classId, int $materialId): Response|StreamedResponse|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return $this->handler->previewMaterialOffice($classId, $materialId, $ctx['masv']);
    }

    /**
     * Display the monthly student timetable.
     *
     * @return View|RedirectResponse
     */
    public function monthlyTimetable(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view(
            'trungtam.hocvien.lop_truc_tuyen',
            $this->handler->getMonthlyTimetableData(
                $ctx['masv'],
                $ctx['hvBase'],
                $request->query('month')
            )
        );
    }

    /**
     * Display the online classrooms and sessions list for the student.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function phongHocOnline(Request $request): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view(
            'trungtam.hocvien.phong_hoc_online',
            $this->handler->getDanhSachPhongHocOnline(
                $ctx['masv'],
                $ctx['hvBase'],
                $request
            )
        );
    }

    public function danhSachBaiHoc(Request $request)
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view('trungtam.hocvien.bai_hoc', $this->handler->getDanhSachBaiHoc($ctx['masv'], $ctx['hvBase'], $request));
    }

    /**
     * Update a student's lesson progress.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function updateProgress(Request $request): JsonResponse
    {
        if (!session('is_center_sv')) {
            return response()->json(['success' => false], 401);
        }

        $result = $this->handler->updateProgress(session('masv'), $request->all());

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    /**
     * Show the course registration catalog for the student.
     *
     * @return View|RedirectResponse
     */
    public function tatCaKhoaHoc(): View|RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        return view(
            'trungtam.hocvien.tat_ca_khoa_hoc',
            $this->handler->getCatalogData($ctx['masv'], $ctx['hvBase'])
        );
    }

    /**
     * Register the current student into a class.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function dangKy(int|string $id): RedirectResponse
    {
        if (!($ctx = $this->guard())) {
            return redirect(config('app.is_center') ? '/dang-nhap' : '/admincp');
        }

        $result = $this->handler->registerClass($ctx['masv'], $id, $ctx['hvBase']);

        return redirect($result['redirect'])->with($result['flash_key'], $result['flash_value']);
    }

    /**
     * Resolve the authenticated student context.
     *
     * @return array<string, string>|false
     */
    private function guard(): array|false
    {
        if (!session('is_center_sv')) {
            return false;
        }

        return ['masv' => session('masv'), 'hvBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center'];
    }
}
