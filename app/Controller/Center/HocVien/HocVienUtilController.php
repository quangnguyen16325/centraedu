<?php

namespace App\Controller\Center\HocVien;

use App\Controller\Controller;
use App\Handler\Center\HocVien\HocVienGiaoDichHandler;
use App\Handler\Center\HocVien\HocVienHocTapHandler;
use App\Handler\Center\HocVien\HocVienNotificationHandler;
use App\Handler\Center\HocVien\HocVienUtilHandler;
use App\Traits\CenterStudentGuardTrait;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Validators\CenterStudentValidator;

class HocVienUtilController extends Controller
{
    use CenterStudentGuardTrait;

    /**
     * Create a student utility controller instance.
     *
     * @param HocVienHocTapHandler $hocTapHandler
     * @param HocVienGiaoDichHandler $giaoDichHandler
     * @param HocVienUtilHandler $utilHandler
     * @param CenterStudentValidator $studentValidator
     * @param HocVienNotificationHandler $notificationHandler
     *
     * @return void
     */
    public function __construct(
        private readonly HocVienHocTapHandler $hocTapHandler,
        private readonly HocVienGiaoDichHandler $giaoDichHandler,
        private readonly HocVienUtilHandler $utilHandler,
        private readonly CenterStudentValidator $studentValidator,
        private readonly HocVienNotificationHandler $notificationHandler
    ) {
    }

    /**
     * Display student attendance view.
     *
     * @return View|RedirectResponse
     */
    public function diemDanh()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getDiemDanhData($this->masv);
        $classData = $data['classData'];
        $hvBase = $this->hvBase;

        return view('trungtam.hocvien.diem_danh', compact('classData', 'hvBase'));
    }

    /**
     * Display student transactions history view.
     *
     * @return View|RedirectResponse
     */
    public function giaoDich(Request $request)
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $filters = $request->only(['trang_thai', 'phuong_thuc', 'tu_ngay', 'den_ngay', 'search']);
        $data = $this->giaoDichHandler->getPaymentHistory($this->masv, $filters);

        return view('trungtam.hocvien.giao_dich', array_merge($data, [
            'hvBase' => $this->hvBase,
            'title' => 'Giao dịch - Edura Center',
        ]));
    }

    /**
     * Display student certificates list view.
     *
     * @return View|RedirectResponse
     */
    public function chungChi()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getChungChiData($this->masv);
        $certs = $data['certs'];

        return view('trungtam.hocvien.chung_chi', compact('certs'));
    }

    /**
     * Display printable view for a certificate.
     *
     * @param Request $request
     * @param int|string $id
     *
     * @return View|RedirectResponse
     */
    public function inChungChi(Request $request, $id)
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getCertificatePrintData((int)$id, $this->masv, 'download_png' === $request->input('action'));
        $cert = $data['cert'];

        if (!$cert) {
            return redirect($this->hvBase . '/chung-chi');
        }

        return view('trungtam.certificate.print', $data);
    }

    /**
     * Download a student certificate image.
     *
     * @param int|string $id
     *
     * @return mixed
     */
    public function taiChungChi($id)
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $response = $this->utilHandler->downloadCertificateImage((int)$id, $this->masv);

        if (!$response) {
            return redirect($this->hvBase . '/chung-chi');
        }

        return $response;
    }

    /**
     * Display student notifications view.
     *
     * @return View|RedirectResponse
     */
    public function thongBao()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getThongBaoData($this->masv);
        $notifications = $data['notifications'];
        $unreadCount = $data['unreadCount'];

        return view('trungtam.hocvien.thong_bao', compact('notifications', 'unreadCount'));
    }

    /**
     * Return recent notifications for the header bell.
     *
     * @return JsonResponse
     */
    public function thongBaoPreview(): JsonResponse
    {
        if ($res = $this->guardApi()) {
            return $res;
        }

        return response()->json($this->notificationHandler->getPreview($this->masv, $this->hvBase));
    }

    /**
     * Mark all notifications of the student as read.
     *
     * @return JsonResponse
     */
    public function docTatCaThongBao(): JsonResponse
    {
        if ($res = $this->guardApi()) {
            return $res;
        }

        $this->notificationHandler->markAllRead($this->masv);

        return response()->json(['ok' => true]);
    }

    /**
     * Mark a notification as read.
     *
     * @param int|string $id
     *
     * @return JsonResponse
     */
    public function docThongBao($id): JsonResponse
    {
        if ($res = $this->guardApi()) {
            return $res;
        }

        $marked = $this->utilHandler->markNotificationRead($this->masv, (int)$id);

        return response()->json(['ok' => $marked], $marked ? 200 : 404);
    }

    /**
     * Display student profile view.
     *
     * @return View|RedirectResponse
     */
    public function hoSo()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getHoSoData($this->masv);
        $sv = $data['sv'];
        $registeredCourses = $data['registeredCourses'];
        $learningPrograms = $data['learningPrograms'];
        $registeredCourseCount = $data['registeredCourseCount'];
        $completedLessons = $data['completedLessons'];
        $quizAttempts = $data['quizAttempts'];
        $certCount = $data['certCount'];

        return view('trungtam.hocvien.ho_so', compact('sv', 'registeredCourses', 'learningPrograms', 'registeredCourseCount', 'completedLessons', 'quizAttempts', 'certCount'));
    }

    /**
     * Update student profile data.
     *
     * @param Request $r
     *
     * @return RedirectResponse
     */
    public function capNhatHoSo(Request $r)
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $this->studentValidator->validateSelfProfileUpdate($r);
        $this->utilHandler->updateHoSo($this->masv, $r);

        return redirect($this->hvBase . '/ho-so')->with('flash_message', 'Cập nhật hồ sơ thành công.');
    }

    /**
     * Display the weekly student timetable.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function weeklyTimetable(Request $request): View|RedirectResponse
    {
        if ($res = $this->guard()) {
            return $res;
        }

        return view(
            'trungtam.hocvien.tkb_tuan',
            $this->utilHandler->getWeeklyTimetableData(
                $this->masv,
                $request->query->all()
            )
        );
    }

    /**
     * Display the student's recording overview.
     *
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function recordingsIndex(Request $request): View|RedirectResponse
    {
        if ($res = $this->guard()) {
            return $res;
        }

        return view(
            'trungtam.hocvien.recordings_index',
            $this->utilHandler->getRecordingOverviewData($this->masv, $request)
        );
    }

    /**
     * Display class recordings list.
     *
     * @param int $lhpId
     * @param Request $request
     *
     * @return View|RedirectResponse
     */
    public function recordings(int $lhpId, Request $request): View|RedirectResponse
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getRecordingsData($this->masv, $lhpId, $request);
        $enrolled = (bool)$data;

        if (!$enrolled) {
            return redirect($this->hvBase)->with('flash_error', 'Bạn không thuộc lớp này.');
        }

        return view('trungtam.hocvien.recordings', $data);
    }

    /**
     * Open an authorized classroom recording.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function streamRecording(int $recordingId): Response
    {
        return $this->utilHandler->streamRecording(
            $this->isCenterStudent(),
            $this->getMasv(),
            $recordingId
        );
    }

    /**
     * Open an authorized student Zoom recording.
     *
     * @param int $sessionId
     *
     * @return Response
     */
    public function streamZoomRecording(int $sessionId): Response
    {
        return $this->utilHandler->streamZoomRecording(
            $this->isCenterStudent(),
            $this->getMasv(),
            $sessionId
        );
    }

    /**
     * Display student mentor assignments view.
     *
     * @return View|RedirectResponse
     */
    public function mentor()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->utilHandler->getMentorData($this->masv);
        $assignments = $data['assignments'];
        $hvBase = $this->hvBase;

        return view('trungtam.hocvien.mentor', compact('assignments', 'hvBase'));
    }

    /**
     * Send message to mentor.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function mentorMessage(Request $request)
    {
        if (!$this->isCenterStudent()) {
            abort(401);
        }

        $request->validate(['assignment_id' => 'required|integer', 'noi_dung' => 'required|string|max:1000']);

        if (!$this->utilHandler->sendMentorMessage($this->getMasv(), (int)$request->assignment_id, $request->noi_dung)) {
            abort(403);
        }

        return back()->with('flash_message', 'Đã gửi tin nhắn cho Mentor.');
    }

    /**
     * Display student favorite courses view.
     *
     * @return RedirectResponse
     */
    public function yeuThich(): RedirectResponse
    {
        if ($res = $this->guard()) {
            return $res;
        }

        return redirect($this->hvBase);
    }

    /**
     * Toggle wishlist status for a course.
     *
     * @return JsonResponse
     */
    public function wishlistToggle(): JsonResponse
    {
        if ($res = $this->guardApi()) {
            return $res;
        }

        $result = $this->utilHandler->toggleWishlist($this->masv, (int)request('khoa_hoc_id'));

        return response()->json($result);
    }

    /**
     * Submit review for a course.
     *
     * @return RedirectResponse
     */
    public function danhGia()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $khoaHocId = (int)request('khoa_hoc_id');
        $rating = min(5, max(1, (int)request('rating', 5)));
        $comment = trim(request('comment', ''));
        $this->utilHandler->submitReview($this->masv, $khoaHocId, $rating, $comment);

        return redirect($this->hvBase . '/khoa-hoc/' . $khoaHocId)->with('flash_message', 'Cảm ơn bạn đã đánh giá!');
    }

    /**
     * Log out student session.
     *
     * @return RedirectResponse
     */
    public function dangXuat()
    {
        session()->flush();

        return redirect(config('app.is_center') ? '/dang-nhap' : '/sv/auth/login');
    }

    /**
     * Display student E-Learning index view.
     *
     * @return View|RedirectResponse
     */
    public function hocTap()
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->hocTapHandler->getIndexData($this->masv);
        $masv = $this->masv;
        $student = $data['student'];
        $lessons = $data['lessons'];
        $docs = $data['docs'];
        $completedIds = $data['completedIds'];
        $stats = $data['stats'];
        $bySubject = $data['bySubject'];
        $hvBase = $this->hvBase;

        return view('trungtam.elearning.index', compact('masv', 'student', 'lessons', 'docs', 'completedIds', 'stats', 'bySubject', 'hvBase'));
    }

    /**
     * Display E-Learning lesson player.
     *
     * @param int|string $id
     *
     * @return View|RedirectResponse
     */
    public function hocTapPlayer($id)
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $data = $this->hocTapHandler->getPlayerData($this->masv, (int)$id);

        if (!$data) {
            return redirect($this->hvBase . '/hoc-tap');
        }

        $masv = $this->masv;
        $hvBase = $this->hvBase;
        $lesson = $data['lesson'];
        $playlist = $data['playlist'];
        $completedIds = $data['completedIds'];
        $isCompleted = $data['isCompleted'];
        $completedCount = $data['completedCount'];
        $nextLesson = $data['nextLesson'];

        return view('trungtam.elearning.player', compact('lesson', 'playlist', 'completedIds', 'isCompleted', 'completedCount', 'nextLesson', 'masv', 'hvBase'));
    }

    /**
     * Mark progress for an E-Learning lesson.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function hocTapProgress(Request $request): JsonResponse
    {
        if ($res = $this->guardApi()) {
            return $res;
        }

        $bgId = (int)$request->input('baigiang_id');

        if (!$this->hocTapHandler->markLessonProgress($this->masv, $bgId)) {
            return response()->json(['ok' => false], 403);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * Display reservation contact guidance for students.
     *
     * @return View|RedirectResponse
     */
    public function baoLuu(): View|RedirectResponse
    {
        if ($res = $this->guard()) {
            return $res;
        }

        $hvBase = $this->hvBase;

        return view('trungtam.hocvien.bao_luu', compact('hvBase'));
    }
}
