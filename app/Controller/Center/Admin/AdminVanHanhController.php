<?php

namespace App\Controller\Center\Admin;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterProgramRatingConstants;
use App\Constants\CenterVaoMuonConstants;
use App\Constants\CenterCompanyConstants;
use App\Controller\Controller;
use App\Constants\CenterCourseRatingConstants;
use App\Constants\CenterDonNghiConstants;
use App\Handler\Center\Admin\AdminLmsConfigHandler;
use App\Handler\Center\Admin\AdminVanHanhHandler;
use App\Handler\Center\Admin\ProgramEvaluationHandler;
use App\Handler\Center\AdminExamPdfExportHandler;
use App\Handler\Center\AdminExamResultHandler;
use App\Handler\Center\AdminMockExamResultHandler;
use App\Handler\Center\AdminHomeworkResultHandler;
use App\Handler\Center\AdminPendingMockExamAttemptHandler;
use App\Validators\Request\AdminVanHanhValidator;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Redirector;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class AdminVanHanhController extends Controller
{
    public function __construct(
        private readonly AdminExamResultHandler $adminExamResultHandler,
        private readonly AdminMockExamResultHandler $adminMockExamResultHandler,
        private readonly AdminHomeworkResultHandler $adminHomeworkResultHandler,
        private readonly AdminPendingMockExamAttemptHandler $adminPendingMockExamAttemptHandler,
        private readonly AdminExamPdfExportHandler $adminExamPdfExportHandler,
        private readonly AdminVanHanhHandler $adminVanHanhHandler,
        private readonly AdminLmsConfigHandler $adminLmsConfigHandler,
        private readonly ProgramEvaluationHandler $programEvaluationHandler,
        private readonly AdminVanHanhValidator $adminVanHanhValidator
    ) {
    }

    /**
     * Display holiday page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function ngayNghiIndex(Request $request)
    {
        if ($r = $this->guard()) {
            return $r;
        }

        $data = $this->adminVanHanhHandler->getHolidaysIndexData($request);

        return view('trungtam.holiday.index', $data);
    }

    /**
     * Store a new holiday.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function ngayNghiStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeHoliday($r);

        return redirect('/admincp/center/ngay-nghi')->with('flash_message', 'Đã thêm ngày nghỉ');
    }

    /**
     * Delete a holiday.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function ngayNghiDestroy(int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->destroyHoliday($id);

        return redirect('/admincp/center/ngay-nghi')->with('flash_message', 'Đã xóa');
    }

    /**
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function phoiIndex()
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $templates = $this->adminVanHanhHandler->getLegacyCertificateTemplates();

        return view('trungtam.cert_template.index', compact('templates'));
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function phoiStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeLegacyCertificateTemplate($r, session('emailtrungtam'));

        return redirect('/admincp/center/phoi-chung-chi')->with('flash_message', 'Đã thêm phôi');
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function phoiMacDinh($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->setDefaultLegacyCertificateTemplate((int)$id);

        return redirect('/admincp/center/phoi-chung-chi')->with('flash_message', 'Đã đặt mặc định');
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function phoiDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->deleteLegacyCertificateTemplate((int)$id);

        return redirect('/admincp/center/phoi-chung-chi')->with('flash_message', 'Đã xóa');
    }

    /**
     * @return View|RedirectResponse|Redirector
     */
    public function lichDayIndex(): View|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.lichday.index', $this->adminVanHanhHandler->getTeachingScheduleIndexData());
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function lichDayStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeTeachingSchedule($r, session('emailtrungtam'));

        return redirect('/admincp/center/lich-day')->with('flash_message', 'Đã thêm lịch dạy');
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function lichDayDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->deleteTeachingSchedule((int)$id);

        return redirect('/admincp/center/lich-day')->with('flash_message', 'Đã xóa');
    }

    /**
     * Display center student exam results.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function kqThiIndex(Request $request): View|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view(CenterExamResultConstants::VIEW_INDEX, $this->adminExamResultHandler->getIndexData($request));
    }

    /**
     * Send a center student result email.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function kqThiSendResultEmail(Request $request, int $attemptId): RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $result = $this->adminExamResultHandler->sendResultEmail($attemptId, $request);

        return redirect($result['redirect_url'])->with($result['flash_key'], $result['message']);
    }

    /**
     * Delete a center student attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function kqThiDestroy(Request $request, int $attemptId): RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $indexUrl = $this->adminExamResultHandler->deleteAttempt($attemptId, $request);

        return redirect($indexUrl)->with('flash_message', 'Xóa lượt thi thành công');
    }

    /**
     * Export a center student result as PDF.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return Response|RedirectResponse
     */
    public function kqThiExportPdf(Request $request, int $attemptId): Response|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return $this->adminExamPdfExportHandler->exportPdf($attemptId, $request);
    }

    /**
     * Display a center student result detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function kqThiShowDetail(Request $request, int $id): View|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view(CenterExamResultConstants::VIEW_DETAIL, $this->adminExamResultHandler->showDetail($id, $request));
    }

    /**
     * Display guest mock exam results.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function kqThiThuIndex(Request $request): View|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view(CenterExamResultConstants::VIEW_INDEX, $this->adminMockExamResultHandler->getIndexData($request));
    }

    /**
     * Send a guest mock exam result email.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function kqThiThuSendResultEmail(Request $request, int $attemptId): RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $result = $this->adminMockExamResultHandler->sendResultEmail($attemptId, $request);

        return redirect($result['redirect_url'])->with($result['flash_key'], $result['message']);
    }

    /**
     * Delete a guest mock exam attempt.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return RedirectResponse
     */
    public function kqThiThuDestroy(Request $request, int $attemptId): RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $indexUrl = $this->adminMockExamResultHandler->deleteAttempt($attemptId, $request);

        return redirect($indexUrl)->with('flash_message', 'Xóa lượt thi thành công');
    }

    /**
     * Export a guest mock exam result as PDF.
     *
     * @param Request $request
     * @param int $attemptId
     *
     * @return Response|RedirectResponse
     */
    public function kqThiThuExportPdf(Request $request, int $attemptId): Response|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return $this->adminMockExamResultHandler->exportPdf($attemptId, $request);
    }

    /**
     * Display a guest mock exam result detail.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function kqThiThuShowDetail(Request $request, int $id): View|RedirectResponse
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view(CenterExamResultConstants::VIEW_DETAIL, $this->adminMockExamResultHandler->showDetail($id, $request));
    }

    /**
     * Display expired mock test attempts that were not submitted.
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function thiThuChuaSubmitIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.thithu.chua_submit', $this->adminPendingMockExamAttemptHandler->getIndexData($r));
    }

    /**
     * Grade expired mock test attempts that were not submitted.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function thiThuChuaSubmitCham(Request $r): RedirectResponse
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $result = $this->adminPendingMockExamAttemptHandler->grade(
            (string)$r->input('action_type', 'selected'),
            (array)$r->input('attempt_ids', []),
            (bool)$r->input('send_email', false),
            $r
        );

        return back()->with('flash_message', $result['message']);
    }

    /**
     * Display homework results index page.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function kqBaiTapIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view(
            'trungtam.kqbaitap.index',
            $this->adminHomeworkResultHandler->getIndexData($r)
        );
    }

    /**
     * Display submission detail in read-only mode.
     *
     * @param Request $r
     * @param int $id
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function kqBaiTapDetail(Request $r, int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $source = strtolower((string)$r->input('source', 'modern'));
        $query = trim((string)$r->input('q', ''));
        $data = $this->adminHomeworkResultHandler->getSubmissionDetail($id, $source);

        $data['layout'] = session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master';
        $data['readOnly'] = true;
        $data['backUrl'] = route('ad.center.kqbaitap.index', '' !== $query ? ['q' => $query] : []);
        $data['backLabel'] = 'Quay lại kết quả bài tập';

        return view('trungtam.giangvien.bai_tap_grading', $data);
    }

    /**
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function entranceExamIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.kqdauvao.index', $this->adminExamResultHandler->getEntranceExamIndexData($r->all()));
    }

    /**
     * Display evaluations index page.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function danhGiaIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $data = $this->adminVanHanhHandler->getEvaluationsIndexData($r->all());

        return view('trungtam.danhgia.index', $data);
    }

    /**
     * Display classes with evaluations.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function classEvaluationsIndex(Request $request): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        if ($guard = $this->guard()) {
            return $guard;
        }

        return view(
            'trungtam.danhgia.class_evaluations',
            $this->adminVanHanhHandler->getClassEvaluationIndexData($request)
        );
    }

    /**
     * Display class evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @throws ValidationException
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function classEvaluationsShow(Request $request, int $lhpId): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        if ($guard = $this->guard()) {
            return $guard;
        }

        return view(
            'trungtam.danhgia.class_detail',
            $this->adminVanHanhHandler->getClassEvaluationDetailData($request, $lhpId)
        );
    }

    /**
     * Display classes that have student evaluations.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function studentEvaluationsIndex(Request $request): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        $request->merge(['doi_tuong' => CenterClassEvaluationConstants::REVIEWER_STUDENT]);

        return $this->classEvaluationsIndex($request);
    }

    /**
     * Display student evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @throws ValidationException
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function studentEvaluationsShow(Request $request, int $lhpId): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        $request->merge(['doi_tuong' => CenterClassEvaluationConstants::REVIEWER_STUDENT]);

        return $this->classEvaluationsShow($request, $lhpId);
    }

    /**
     * Display classes assigned to teachers with evaluation statistics.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function teacherEvaluationsIndex(Request $request): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        $request->merge(['doi_tuong' => CenterClassEvaluationConstants::REVIEWER_TEACHER]);

        return $this->classEvaluationsIndex($request);
    }

    /**
     * Display teacher evaluations grouped by class session.
     *
     * @param Request $request
     * @param int $lhpId
     *
     * @throws ValidationException
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function teacherEvaluationsShow(Request $request, int $lhpId): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        $request->merge(['doi_tuong' => CenterClassEvaluationConstants::REVIEWER_TEACHER]);

        return $this->classEvaluationsShow($request, $lhpId);
    }

    /**
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function thietBiIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.thietbi.index', $this->adminVanHanhHandler->getDeviceCheckIndexData($r));
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function thietBiDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->deleteDeviceCheck((int)$id);

        return redirect('/admincp/center/thiet-bi')->with('flash_message', 'Đã xóa');
    }

    /**
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector|StreamedResponse
     */
    public function vaoMuonIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $result = $this->adminVanHanhHandler->processVaoMuonIndex($r);

        if ($result instanceof StreamedResponse) {
            return $result;
        }

        return view(CenterVaoMuonConstants::VIEW_INDEX, $result);
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function vaoMuonStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeVaoMuon($r);

        return redirect(CenterVaoMuonConstants::INDEX_PATH)
            ->with('flash_message', CenterVaoMuonConstants::FLASH_RECORDED);
    }

    /**
     * Get online sessions available for a manual late entry.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function vaoMuonSessions(Request $request): JsonResponse|RedirectResponse|Redirector
    {
        if ($guard = $this->guard(true)) {
            return $guard;
        }

        return response()->json($this->adminVanHanhHandler->getVaoMuonSessionOptions($request));
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function vaoMuonDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->destroyVaoMuon((int)$id);

        return redirect(CenterVaoMuonConstants::INDEX_PATH)
            ->with('flash_message', CenterVaoMuonConstants::FLASH_DELETED);
    }

    /**
     * @param Request $r
     *
     * @return StreamedResponse
     */
    public function vaoMuonExport(Request $r): StreamedResponse
    {
        if (!session('emailtrungtam')) {
            abort(401);
        }

        $r->merge(['export' => 'csv']);
        $result = $this->adminVanHanhHandler->processVaoMuonIndex($r);

        if ($result instanceof StreamedResponse) {
            return $result;
        }

        abort(400);
    }

    /**
     * @param Request $r
     * @param $id
     *
     * @return RedirectResponse
     */
    public function vaoMuonUpdate(Request $r, $id): RedirectResponse
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->updateVaoMuon($r, (int)$id);

        return redirect(CenterVaoMuonConstants::INDEX_PATH . '?' . http_build_query($r->except(['_token'])))
            ->with('flash_message', CenterVaoMuonConstants::FLASH_UPDATED);
    }

    /**
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function phongDTIndex(Request $request)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $data = $this->adminVanHanhHandler->getPhongDTIndexData($request);

        return view('trungtam.phongdt.index', $data);
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function phongDTStore(Request $r): RedirectResponse
    {
        if ($g = $this->guard()) {
            return $g;
        }

        try {
            $this->adminVanHanhHandler->storePhongDTStaff($r);
        } catch (ValidationException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            report($exception);

            return redirect()
                ->route('ad.center.phongdt')
                ->withInput()
                ->withErrors(['save' => 'Không thể thêm nhân sự lúc này. Vui lòng kiểm tra lại thông tin hoặc thử lại sau.']);
        }

        return redirect('/admincp/center/phong-dt')
            ->with('flash_message', 'Đã thêm nhân sự thành công.')
            ->with('flash_level', 'success');
    }

    /**
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function phongDTDestroy(int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->destroyPhongDTStaff($id);

        return redirect('/admincp/center/phong-dt')
            ->with('flash_message', 'Đã xóa nhân sự thành công.')
            ->with('flash_level', 'success');
    }

    /**
     * @param Request $r
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function phongDTUpdate(Request $r, int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->updatePhongDTStaff($id, $r);

        return redirect('/admincp/center/phong-dt')
            ->with('flash_message', 'Đã cập nhật thông tin nhân sự thành công.')
            ->with('flash_level', 'success');
    }

    /**
     * Display the Center Permission index page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function phanQuyenIndex(Request $request)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $data = $this->adminVanHanhHandler->getPhanQuyenIndexData($request);

        return view('trungtam.phanquyen.index', $data);
    }

    /**
     * Store a new Center Permission.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function phanQuyenStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        try {
            $this->adminVanHanhHandler->storePhanQuyen($r, session('emailtrungtam'));

            return back()->with('flash_message', 'Thêm tài khoản phân quyền thành công.');
        } catch (Exception $e) {
            return back()->with('error_message', $e->getMessage())->withInput();
        }
    }

    /**
     * Toggle the status of a Center Permission.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function phanQuyenToggle($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        try {
            $this->adminVanHanhHandler->togglePhanQuyen((int)$id, session('emailtrungtam'));

            return back()->with('flash_message', 'Cập nhật trạng thái thành công.');
        } catch (Exception $e) {
            return back()->with('error_message', $e->getMessage());
        }
    }

    /**
     * Delete a Center Permission.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function phanQuyenDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        try {
            $this->adminVanHanhHandler->deletePhanQuyen((int)$id, session('emailtrungtam'));

            return back()->with('flash_message', 'Đã xóa tài khoản phân quyền.');
        } catch (Exception $e) {
            return back()->with('error_message', $e->getMessage());
        }
    }

    /**
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function doanhNghiepIndex(Request $request)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $data = $this->adminVanHanhHandler->getCompaniesIndexData($request);

        if ($request->ajax()) {
            return response()->json([
                'html' => view('trungtam.doanhnghiep.partials.company_results', $data)->render(),
                'companies' => $data['companyPayload'],
            ]);
        }

        return view('trungtam.doanhnghiep.index', $data);
    }

    /**
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function doanhNghiepStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeCompany($r, session('emailtrungtam'));

        return redirect()->route(CenterCompanyConstants::ROUTE_INDEX)->with('flash_message', CenterCompanyConstants::FLASH_CREATED);
    }

    /**
     * @param $id
     *
     * @return RedirectResponse
     */
    public function doanhNghiepDestroy(int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->deleteCompany($id);

        return redirect()->route(CenterCompanyConstants::ROUTE_INDEX)->with('flash_message', CenterCompanyConstants::FLASH_DELETED);
    }

    /**
     * @param Request $r
     * @param $id
     *
     * @return RedirectResponse
     */
    public function doanhNghiepUpdate(Request $r, int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->updateCompany($r, $id);

        return redirect()->route(CenterCompanyConstants::ROUTE_INDEX)->with('flash_message', CenterCompanyConstants::FLASH_UPDATED);
    }

    /**
     * Display a listing of teaching regulations.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function quyDinhGvIndex(Request $r): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view(
            'trungtam.quydinhgv.index',
            $this->adminVanHanhHandler->getQuyDinhGvViewData($r)
        );
    }

    /**
     * Store a newly created teaching regulation.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function quyDinhGvStore(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->storeQuyDinhGv($r);

        return redirect('/admincp/center/quy-dinh-gv')->with('flash_message', 'Đã thêm quy định');
    }

    /**
     * Remove the specified teaching regulation.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function quyDinhGvDestroy($id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->destroyQuyDinhGv((int)$id);

        return redirect('/admincp/center/quy-dinh-gv')->with('flash_message', 'Đã xóa');
    }

    /**
     * Update the specified teaching regulation.
     *
     * @param int $id
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function quyDinhGvUpdate($id, Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminVanHanhHandler->updateQuyDinhGv((int)$id, $r);

        return redirect('/admincp/center/quy-dinh-gv')->with('flash_message', 'Đã cập nhật quy định');
    }

    /**
     * Display student program review index page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function dgChuongTrinhIndex(Request $request)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $filters = $this->adminVanHanhValidator->validateDgChuongTrinhFilters($request);

        return view(
            CenterProgramRatingConstants::VIEW_INDEX,
            $this->adminVanHanhHandler->getDgChuongTrinhIndexData($filters)
        );
    }

    /**
     * Display student reviews for one program.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function dgChuongTrinhShow(Request $request, int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $filters = $this->adminVanHanhValidator->validateDgChuongTrinhFilters($request);

        return view(
            CenterProgramRatingConstants::VIEW_SHOW,
            $this->programEvaluationHandler->getProgramShowData((int)$id, $filters)
        );
    }

    /**
     * Display student course review index page.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function dgKhoaHocIndex(Request $request)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $filters = $this->adminVanHanhValidator->validateDgKhoaHocFilters($request);

        return view(
            CenterCourseRatingConstants::VIEW_INDEX,
            $this->programEvaluationHandler->getCourseIndexData($filters)
        );
    }

    /**
     * Display student reviews for one course.
     *
     * @param Request $request
     * @param int $id
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function dgKhoaHocShow(Request $request, int $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $filters = $this->adminVanHanhValidator->validateDgKhoaHocFilters($request);

        return view(
            CenterCourseRatingConstants::VIEW_SHOW,
            $this->programEvaluationHandler->getCourseShowData((int)$id, $filters)
        );
    }

    /**
     * Display LMS configuration index view.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function lmsConfigIndex(Request $request): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.lmsconfig.index', $this->adminLmsConfigHandler->getLmsConfigIndexData($request));
    }

    /**
     * Store new LMS system configuration.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function lmsConfigStore(Request $request): JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminLmsConfigHandler->storeLmsConfig($request);

        return redirect('/admincp/center/lms-config')->with('flash_message', 'Đã thêm cấu hình kết nối LMS thành công');
    }

    /**
     * Update an LMS system configuration.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function lmsConfigUpdate(Request $request, int $id): Factory|View|Application|JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminLmsConfigHandler->updateLmsConfig($request, $id);

        return back()->with('flash_message', 'Đã cập nhật cấu hình kết nối LMS');
    }

    /**
     * Toggle active status of LMS configuration.
     *
     * @param int|string $id
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function lmsConfigToggle(int $id): JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminLmsConfigHandler->toggleLmsConfigStatus($id);

        return back()->with('flash_message', 'Đã cập nhật trạng thái kết nối LMS');
    }

    /**
     * Delete LMS system configuration record.
     *
     * @param int|string $id
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function lmsConfigDestroy(int $id): JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $this->adminLmsConfigHandler->destroyLmsConfig($id);

        return redirect('/admincp/center/lms-config')->with('flash_message', 'Đã xóa cấu hình kết nối LMS');
    }

    /**
     * Display student leave request approval page.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function donNghiIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        return view('trungtam.donnghi.index', $this->adminVanHanhHandler->getDonNghiIndexData($r));
    }

    /**
     * Get classes filtered by student or teacher for leave creation modal.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function donNghiClassesBySubject(Request $r): JsonResponse
    {
        if ($g = $this->guard()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        return response()->json($this->adminVanHanhHandler->getDonNghiClassesBySubject($r));
    }

    /**
     * Store a newly created leave request by Chuyên viên.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function donNghiStore(Request $r): JsonResponse
    {
        if ($g = $this->guard()) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        return response()->json($this->adminVanHanhHandler->storeDonNghi($r));
    }

    /**
     * Approve or reject a student leave request.
     *
     * @param Request $r
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function donNghiDuyet(Request $r, $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $result = $this->adminVanHanhHandler->reviewDonNghi((int)$id, $r);

        if ($r->boolean('from_leave_list') && ($result['success'] ?? false)
            && CenterDonNghiConstants::STATUS_APPROVED === $result['trang_thai']) {
            $url = route('ad.center.donnghi.index', [
                'trang_thai' => CenterDonNghiConstants::STATUS_APPROVED,
                'just_approved' => 'student:' . (int)$id,
            ]);

            return back()
                ->with('flash_message', $result['message'])
                ->with('don_nghi_approval_url', $url . '#donNghiListContainer');
        }

        return back()->with(($result['success'] ?? false) ? 'flash_message' : 'flash_error', $result['message']);
    }

    /**
     * Reject a student leave request.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function donNghiTuChoi(Request $r, $id)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $result = $this->adminVanHanhHandler->rejectDonNghi((int)$id, (string)$r->input('role', 'student'));

        return back()->with('flash_message', $result['message']);
    }

    /**
     * Display Make-up Class management page.
     *
     * @param Request $r
     *
     * @return Factory|View|Application|JsonResponse|RedirectResponse|Redirector
     */
    public function dayBuIndex(Request $r)
    {
        if ($g = $this->guard()) {
            return $g;
        }

        $data = $this->adminVanHanhHandler->getDayBuIndexData($r);

        if ($r->ajax() || $r->wantsJson()) {
            return response()->json([
                'success' => true,
                'html' => view('trungtam.daybu.partials.table', $data)->render(),
                'stats' => $data['stats'],
                'total' => $data['sessions']->total(),
            ]);
        }

        return view('trungtam.daybu.index', $data);
    }

    /**
     * Store new Make-up Class schedule.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function dayBuStore(Request $r): JsonResponse
    {
        if ($g = $this->guard(true)) {
            return $g;
        }

        return response()->json($this->adminVanHanhHandler->storeDayBu($r));
    }

    /**
     * Delete a Make-up Class schedule.
     *
     * @param Request $r
     * @param int|string $id
     *
     * @return JsonResponse|RedirectResponse|Redirector
     */
    public function dayBuDestroy(Request $r, int|string $id): JsonResponse|RedirectResponse|Redirector
    {
        if ($g = $this->guard()) {
            return $r->ajax() || $r->wantsJson()
                ? response()->json(['success' => false, 'message' => 'Unauthorized'], 401)
                : $g;
        }

        $result = $this->adminVanHanhHandler->destroyDayBu((int)$id, (string)$r->input('source', 'offline'));

        if ($r->ajax() || $r->wantsJson()) {
            return response()->json($result);
        }

        if (!$result['success']) {
            return back()->with('flash_error', $result['message']);
        }

        return back()->with('flash_message', $result['message']);
    }

    /**
     * Get teachers and approved leaves for selected class via AJAX.
     *
     * @param Request $r
     *
     * @return JsonResponse
     */
    public function dayBuGetTeachersAndLeaves(Request $r): JsonResponse
    {
        if ($g = $this->guard(true)) {
            return $g;
        }

        return response()->json($this->adminVanHanhHandler->getDayBuTeachersAndLeaves($r));
    }

    /**
     * @param bool $json
     *
     * @return JsonResponse|RedirectResponse|Redirector|null
     */
    private function guard(bool $json = false): JsonResponse|RedirectResponse|Redirector|null
    {
        if (!session('emailtrungtam')) {
            return $json ? response()->json(['error' => 'Unauthorized'], 401) : redirect('/admincp');
        }

        return null;
    }
}
