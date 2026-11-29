<?php

namespace App\Controller\Center\Admin;

use App\Constants\CenterSubjectConstants;
use App\Constants\CenterDonNghiConstants;
use App\Controller\Controller;
use App\Handler\Center\Admin\AdminCenterHandler;
use App\Handler\Center\Admin\AdminCenterTeacherHandler;
use App\Handler\Center\Admin\CenterSubjectQuickCreateHandler;
use App\Handler\Center\AdminCertTemplateHandler;
use App\Handler\Center\AdminCertificateHandler;
use App\Handler\Center\AdminTeacherLeaveHandler;
use App\Handler\TrungTam\CenterCategoryHandler;
use App\Handler\TrungTam\CenterStudentHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Redirector;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AdminCenterController extends Controller
{
    public function __construct(
        private readonly CenterCategoryHandler $categoryHandler,
        private readonly AdminCenterHandler $handler,
        private readonly AdminCertificateHandler $certificateHandler,
        private readonly AdminTeacherLeaveHandler $teacherLeaveHandler,
        private readonly AdminCertTemplateHandler $certTemplateHandler,
        private readonly AdminCenterTeacherHandler $teacherHandler,
        private readonly CenterSubjectQuickCreateHandler $subjectQuickCreateHandler,
        private readonly CenterStudentHandler $studentHandler
    ) {
    }

    /**
     * Show center dashboard.
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function dashboard(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $stats = $this->handler->getDashboardStats();
        $activity = $this->handler->getRecentActivity();

        return view('trungtam.dashboard.index', compact('stats', 'activity'));
    }

    /**
     * Show center reports.
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function baoCao(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $rp = $this->handler->getReportSummary();

        return view('trungtam.reports.index', compact('rp'));
    }

    /**
     * Get active hoc phan list.
     *
     * @return JsonResponse
     */
    public function apiHocPhanList(): JsonResponse
    {
        return response()->json($this->handler->getActiveSubjects());
    }

    /**
     * Search students via API.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function apiSearchSv(Request $r): JsonResponse
    {
        $q = trim($r->input('q', ''));
        $limit = (int)$r->input('limit', 20);
        $results = $this->handler->searchStudents($q, $limit);

        return response()->json(['results' => $results]);
    }

    /**
     * Returns JSON metadata for previewing a content item inline in the program builder.
     *
     * @param Request $r
     * @param string $type
     * @param string $id
     *
     * @return JsonResponse
     */
    public function apiContentPreview(Request $r, string $type, string $id): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $data = $this->handler->getContentPreview($type, (int)$id);

        if (!$data) {
            return response()->json(['error' => 'Không tìm thấy nội dung'], 404);
        }

        return response()->json(array_merge(['type' => $type], $data));
    }

    /**
     * Quick-create a student via AJAX.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function sinhVienQuickCreate(Request $r): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $r->validate([
            'masv' => 'required|string',
            'hodem' => 'required|string',
            'ten' => 'required|string',
            'email' => 'required|email',
            'phone' => 'nullable|string',
        ]);

        $result = $this->handler->quickCreateStudent($validated);

        if (!$result['success']) {
            return response()->json(['error' => $result['error']], $result['status']);
        }

        return response()->json($result['payload']);
    }

    /**
     * @param string $masv
     *
     * @return RedirectResponse
     */
    public function hocVienEdit(string $masv): RedirectResponse
    {
        return redirect()->route('ad.center.student.edit', ['masv' => $masv]);
    }

    /**
     * @param string $masv
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function hocVienUpdate(string $masv, Request $request): RedirectResponse
    {
        return redirect()->route('ad.center.student.edit', ['masv' => $masv]);
    }

    /**
     * @param string $masv
     *
     * @return RedirectResponse
     */
    public function hocVienDestroy(string $masv): RedirectResponse
    {
        return redirect()->route('ad.center.student.index');
    }

    /**
     * Generate Zoom meeting for a session.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function taoZoom(int $id): RedirectResponse
    {
        $result = $this->handler->generateZoomMeeting($id);

        return back()->with($result['success'] ? 'flash_message' : 'flash_error', $result['message']);
    }

    /**
     * Show Zoom account management page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application
     */
    public function zoomAccounts(Request $request): Factory|View|Application
    {
        $data = $this->handler->getZoomAccountIndexData($request);

        return view(
            $request->ajax() ? 'trungtam.partials.zoom_accounts_list' : 'trungtam.zoom_accounts',
            $data
        );
    }

    /**
     * Store or update a Zoom account.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function zoomAccountsStore(Request $r): RedirectResponse
    {
        $message = $this->handler->storeZoomAccount($r);

        return back()->with('flash_message', $message);
    }

    /**
     * Toggle a Zoom account active state.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function zoomAccountToggle(int $id): RedirectResponse
    {
        $message = $this->handler->toggleZoomAccount($id);

        return back()->with('flash_message', $message);
    }

    /**
     * Delete a Zoom account.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function zoomAccountDelete(int $id): RedirectResponse
    {
        $message = $this->handler->deleteZoomAccount($id);

        return back()->with('flash_message', $message);
    }

    /**
     * @param $id
     *
     * @return JsonResponse
     */
    public function zoomAccountTest($id): JsonResponse
    {
        return response()->json($this->handler->testZoomAccount((int)$id));
    }

    /**
     * Update session teaching content.
     *
     * @param Request $r
     * @param int|string $id
     *
     * @return JsonResponse
     */
    public function sessionUpdateContent(Request $r, int|string $id): JsonResponse
    {
        $success = $this->handler->updateSessionContent((int)$id, $r->all());

        return response()->json(['success' => $success]);
    }

    /**
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function teacherLeaveIndex(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $leaves = $this->teacherLeaveHandler->getActiveLeavesPaginated();

        return view('trungtam.online.don_nghi_gv', compact('leaves'));
    }

    /**
     * Show leave request detail page for approval.
     *
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function teacherLeaveDetail(int $id): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $leave = $this->teacherLeaveHandler->getLeaveDetail($id);

        if (!$leave) {
            return redirect('/admincp/center/don-nghi-gv')->with('flash_message', 'Đơn nghỉ không tồn tại');
        }

        return view('trungtam.online.don_nghi_gv_detail', compact('leave'));
    }

    /**
     * Approve a teacher leave request.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function approveTeacherLeave(Request $request, int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $approved = $this->teacherLeaveHandler->approveLeave($id);

        if ($approved && $request->boolean('from_leave_list')) {
            $url = route('ad.center.donnghi.index', [
                'trang_thai' => CenterDonNghiConstants::STATUS_APPROVED,
                'just_approved' => 'teacher:' . $id,
            ]);

            return back()
                ->with('flash_message', 'Đã duyệt đơn nghỉ GV')
                ->with('don_nghi_approval_url', $url . '#donNghiListContainer');
        }

        return back()->with($approved ? 'flash_message' : 'flash_error', $approved ? 'Đã duyệt đơn nghỉ GV' : 'Đơn không còn ở trạng thái chờ duyệt.');
    }

    /**
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function rejectTeacherLeave(int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        if (!$this->teacherLeaveHandler->rejectLeave($id)) {
            return back()->with('flash_error', 'Đơn không còn ở trạng thái chờ duyệt.');
        }

        return back()->with('flash_message', 'Đã từ chối đơn nghỉ GV');
    }

    /**
     * Show certificate management page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function chungChiIndex(Request $request): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->certificateHandler->getIndexData($request);

        return view('trungtam.certificate.index', $data);
    }

    /**
     * Issue a new certificate.
     *
     * @param Request $request
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function chungChiCap(Request $request): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $certNo = $this->certificateHandler->issueCertificate($request, session('emailtrungtam'));

        return redirect('/admincp/center/chung-chi')->with('certificate_success_message', "Đã cấp chứng chỉ {$certNo}!");
    }

    /**
     * Show printable certificate view.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function chungChiPrint(Request $request, int $id): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->certificateHandler->getCertificatePrintData($id, 'download_png' === $request->input('action'));
        $cert = $data['cert'];

        if (!$cert) {
            return redirect('/admincp/center/chung-chi');
        }

        return view('trungtam.certificate.print', $data);
    }

    /**
     * Delete one certificate.
     *
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function chungChiDestroy(int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->certificateHandler->deleteCertificate($id);

        return redirect('/admincp/center/chung-chi')->with('flash_message', 'Đã xóa chứng chỉ');
    }

    /**
     * @param Request $request
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function certificateTemplateIndex(Request $request): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return view(
            'trungtam.cert_template.index',
            $this->certTemplateHandler->getTemplateIndexData($request)
        );
    }

    /**
     * Store a new certificate template.
     *
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function storeCertificateTemplate(Request $r): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->certTemplateHandler->storeTemplate($r);

        return redirect()->route('ad.center.cert_template.index')
            ->with('cert_template_modal_type', 'success')
            ->with('cert_template_modal_title', 'Tạo phôi thành công')
            ->with('cert_template_modal_message', 'Phôi chứng chỉ đã được tạo và sẵn sàng cấu hình sử dụng.');
    }

    /**
     * Update one certificate template.
     *
     * @param int $id
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function updateCertificateTemplate(int $id, Request $r): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        if (!$this->certTemplateHandler->updateTemplate($id, $r)) {
            return redirect()->route('ad.center.cert_template.index')
                ->with('cert_template_modal_type', 'danger')
                ->with('cert_template_modal_title', 'Không tìm thấy phôi')
                ->with('cert_template_modal_message', 'Phôi chứng chỉ cần cập nhật không còn tồn tại.');
        }

        return redirect()->route('ad.center.cert_template.index')
            ->with('cert_template_modal_type', 'success')
            ->with('cert_template_modal_title', 'Cập nhật phôi thành công')
            ->with('cert_template_modal_message', 'Thông tin phôi chứng chỉ đã được lưu.');
    }

    /**
     * Update certificate template visibility status.
     *
     * @param int $id
     * @param Request $request
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function updateCertificateTemplateStatus(int $id, Request $request): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $status = $this->certTemplateHandler->updateTemplateStatus($id, $request);

        if (false === $status) {
            return redirect()->route('ad.center.cert_template.index')
                ->with('cert_template_modal_type', 'danger')
                ->with('cert_template_modal_title', 'Không tìm thấy phôi')
                ->with('cert_template_modal_message', 'Phôi chứng chỉ cần đổi trạng thái không còn tồn tại.');
        }

        $labels = [
            'public' => ['Kích hoạt sử dụng thành công', 'Phôi chứng chỉ đã được bật để sử dụng khi cấp chứng chỉ.'],
            'private' => ['Đã chuyển về bản nháp', 'Phôi chứng chỉ đã được chuyển về trạng thái bản nháp.'],
            'archived' => ['Đã ngừng sử dụng phôi', 'Phôi chứng chỉ đã được ngừng sử dụng và sẽ không còn xuất hiện trong lựa chọn cấp chứng chỉ.'],
        ];

        return redirect()->route('ad.center.cert_template.index')
            ->with('cert_template_modal_type', 'success')
            ->with('cert_template_modal_title', $labels[$status][0])
            ->with('cert_template_modal_message', $labels[$status][1]);
    }

    /**
     * Delete one certificate template.
     *
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function destroyCertificateTemplate(int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->certTemplateHandler->deleteTemplate($id);

        return redirect()->route('ad.center.cert_template.index')
            ->with('cert_template_modal_type', 'success')
            ->with('cert_template_modal_title', 'Đã xóa phôi')
            ->with('cert_template_modal_message', 'Phôi chứng chỉ đã được xóa khỏi hệ thống.');
    }

    /**
     * @param Request $req
     *
     * @return JsonResponse
     */
    /**
     * Check field duplicate via AJAX.
     *
     * @param Request $req
     *
     * @return JsonResponse
     */
    public function giangVienCheck(Request $req): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $field = trim((string)$req->input('field', ''));
        $value = trim((string)$req->input('value', ''));
        $excludeId = $req->filled('id') ? (int)$req->input('id') : null;

        if ('' === $value) {
            return response()->json(['exists' => false]);
        }

        $exists = $this->teacherHandler->checkFieldDuplicate($field, $value, $excludeId);

        return response()->json(['exists' => $exists]);
    }

    /**
     * Display teacher list.
     *
     * @param Request $req
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function giangVienIndex(Request $req): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->teacherHandler->getTeachersIndexData($req);

        return view('trungtam.giangvien_admin.index', $data);
    }

    /**
     * Download teacher import template.
     *
     * @return BinaryFileResponse
     */
    public function giangVienDownloadImportTemplate(): BinaryFileResponse
    {
        $response = response()->download(
            $this->teacherHandler->getImportTemplatePath(),
            'mau-import-giang-vien.xlsx',
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', '0');

        return $response;
    }

    /**
     * Quick create teacher via AJAX.
     *
     * @param Request $request
     *
     * @throws RuntimeException|ValidationException
     *
     * @return JsonResponse
     */
    public function giangVienQuickCreate(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $res = $this->teacherHandler->createOrReuseTeacher($request->all(), $request->file('avatar'));

        if (!$res['success']) {
            return response()->json(['error' => $res['error'] ?? 'Lỗi tạo giảng viên'], 422);
        }

        return response()->json($res);
    }

    /**
     * Import teachers from Excel file or JSON batch.
     *
     * @param Request $request
     *
     * @return Application|RedirectResponse|Redirector|JsonResponse
     */
    public function giangVienImport(Request $request): Application|RedirectResponse|Redirector|JsonResponse
    {
        if (!$this->guard()) {
            if ($request->wantsJson() || $request->has('teachers')) {
                return response()->json(['error' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $res = $this->teacherHandler->importTeachersFromRequest($request);

        if ($request->wantsJson() || $request->has('teachers')) {
            $request->session()->flash('flash_message', $res['message'] ?? null);

            return response()->json($res, $res['success'] ? 200 : 422);
        }

        if (!$res['success']) {
            return redirect('/admincp/center/giang-vien')->with('flash_message', 'Lỗi: ' . ($res['error'] ?? 'Import thất bại'));
        }

        return redirect('/admincp/center/giang-vien')->with('flash_message', $res['message'] ?? 'Import thành công');
    }

    /**
     * Toggle teacher status.
     *
     * @param int $id
     *
     * @return JsonResponse|Application|RedirectResponse|Redirector
     */
    public function giangVienToggle(int $id): JsonResponse|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            if (request()->wantsJson() || request()->ajax()) {
                return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
            }

            return redirect('/admincp');
        }

        $res = $this->teacherHandler->toggleTeacherStatus($id);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'success' => $res,
                'message' => $res ? 'Đã cập nhật' : 'Không tìm thấy giảng viên',
            ]);
        }

        return redirect('/admincp/center/giang-vien')->with('flash_message', 'Đã cập nhật');
    }

    /**
     * Store new teacher.
     *
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function giangVienStore(Request $r): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $res = $this->teacherHandler->createOrReuseTeacher($r->all(), $r->file('avatar'));

        if (!$res['success']) {
            return redirect('/admincp/center/giang-vien')->with('flash_message', 'Lỗi: ' . ($res['error'] ?? 'Không thể tạo giảng viên'));
        }

        return redirect('/admincp/center/giang-vien')->with('flash_message', $res['message'] ?? 'Đã thêm mới giảng viên');
    }

    /**
     * Update teacher information.
     *
     * @param int $id
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function giangVienUpdate(int $id, Request $r): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $res = $this->teacherHandler->updateTeacher($id, $r->all(), $r->file('avatar'));

        if (!$res['success']) {
            return redirect('/admincp/center/giang-vien')->with('flash_message', 'Thất bại: ' . ($res['error'] ?? 'Không thể cập nhật giảng viên'));
        }

        return redirect('/admincp/center/giang-vien')->with('flash_message', $res['message'] ?? 'Đã cập nhật giảng viên');
    }

    /**
     * Remove teacher from center with active class check.
     *
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function giangVienDestroy(int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $res = $this->teacherHandler->removeTeacherFromCenter($id);

        if (!$res['success']) {
            return redirect('/admincp/center/giang-vien')->with('flash_message', 'Lỗi: ' . ($res['error'] ?? 'Không thể gỡ giảng viên'));
        }

        return redirect('/admincp/center/giang-vien')->with('flash_message', $res['message'] ?? 'Đã xóa giảng viên khỏi trung tâm');
    }

    /**
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function recordingsIndex(): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $recordings = $this->handler->getRecordings();

        return view('trungtam.recordings.index', compact('recordings'));
    }

    /**
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function recordingsStream(int $id): Application|RedirectResponse|Redirector
    {
        $rec = $this->handler->findRecording($id);

        if (!$rec) {
            abort(404);
        }

        return redirect($rec->url);
    }

    /**
     * @param mixed $id
     *
     * @return BinaryFileResponse
     */
    public function recordingsDownload($id): BinaryFileResponse
    {
        $rec = $this->handler->findRecording((int)$id);

        if (!$rec) {
            abort(404);
        }

        return response()->download(storage_path('app/public/' . $rec->file_path), $rec->ten . '.mp4');
    }

    /**
     * Display FAQ management index page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function faqIndex(Request $request): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $filters = [
            'keyword' => $request->input('keyword'),
            'program_id' => $request->input('program_id'),
        ];
        $perPage = (int)$request->input('per_page', 10);

        return view('trungtam.faq.index', $this->handler->getFaqIndexData($filters, $perPage));
    }

    /**
     * Store a new FAQ item.
     *
     * @param Request $r
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function faqStore(Request $r): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->storeFaq($r);

        return redirect('/admincp/center/faq')->with('flash_message', 'Đã thêm FAQ');
    }

    /**
     * Delete an FAQ item.
     *
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function faqDestroy(int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->destroyFaq($id);

        return redirect('/admincp/center/faq')->with('flash_message', 'Đã xóa');
    }

    /**
     * Update an FAQ item.
     *
     * @param Request $r
     * @param int $id
     *
     * @return Application|RedirectResponse|Redirector
     */
    public function faqUpdate(Request $r, int $id): Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->updateFaq($r, $id);

        return redirect('/admincp/center/faq')->with('flash_message', 'Đã cập nhật FAQ');
    }

    /**
     * Create a subject from the program setup workflow.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function monHocQuickCreate(Request $request): JsonResponse
    {
        try {
            $result = $this->subjectQuickCreateHandler->create($request);

            return response()->json($result['payload'], $result['status']);
        } catch (ValidationException $exception) {
            $firstError = collect($exception->errors())->flatten()->first();

            return response()->json([
                'error' => $firstError ?: 'Dữ liệu không hợp lệ.',
                'errors' => $exception->errors(),
                'message' => $exception->getMessage(),
            ], 422);
        } catch (UniqueConstraintViolationException) {
            return response()->json([
                'error' => CenterSubjectConstants::MESSAGE_CODE_EXISTS,
            ], 422);
        } catch (QueryException $exception) {
            if ($this->isDuplicateSubjectCodeException($exception)) {
                return response()->json([
                    'error' => CenterSubjectConstants::MESSAGE_CODE_EXISTS,
                ], 422);
            }

            throw $exception;
        }
    }

    /**
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function danhMucQuickCreate(Request $r): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $validated = $r->validate([
            'ten' => 'required|string|max:255',
            'loai' => 'nullable|string|max:100',
            'mo_ta' => 'nullable|string',
        ]);
        $cat = $this->categoryHandler->quickCreate($validated + $r->only('publication_sites'));

        return response()->json(['success' => true, 'id' => $cat->id, 'label' => $cat->ten, 'ten' => $cat->ten, 'slug' => $cat->slug ?? null]);
    }

    /**
     * Display the consolidated timetable for all center classes.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|RedirectResponse|Redirector
     */
    public function tkbTongHop(Request $r): Factory|View|Application|RedirectResponse|Redirector
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $data = $this->handler->getConsolidatedTimetable($r);

        return view('trungtam.admin_tkb', $data);
    }

    /**
     * @return bool
     */
    private function guard(): bool
    {
        return (bool)session('emailtrungtam');
    }

    /**
     * Check whether a query exception is a duplicate subject-code violation.
     *
     * @param QueryException $exception
     *
     * @return bool
     */
    private function isDuplicateSubjectCodeException(QueryException $exception): bool
    {
        $sqlState = (string)($exception->errorInfo[0] ?? $exception->getCode());

        if (!in_array($sqlState, ['23000', '23505'], true)) {
            return false;
        }

        $message = Str::lower($exception->getMessage());

        return str_contains($message, 'ma_monhoc')
            || str_contains($message, 'table_center_monhoc')
            || str_contains($message, 'duplicate');
    }
}
