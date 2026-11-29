<?php

namespace App\Controller\Center\LopHoc;

use App\Handler\Center\LopHoc\SinhVienLopHocHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class SinhVienLopHocController
{
    public function __construct(
        private readonly SinhVienLopHocHandler $handler
    ) {
    }

    /**
     * Show class detail for the student.
     *
     * @param int $id
     *
     * @return View|RedirectResponse
     */
    public function show(int $id): View|RedirectResponse
    {
        if (!session('is_center_sv')) {
            return redirect('/admincp');
        }

        $maSV = session('masv');
        $lhp = $this->handler->getStudentClassDetail($id, $maSV);

        if (!$lhp) {
            $studentBasePath = config('app.is_center') ? '/hoc-vien' : '/sv/center';

            return redirect($studentBasePath . '/lop-hoc')
                ->with('flash_message', 'Bạn chưa được đăng ký lớp học này.');
        }

        $programs = $this->handler->getProgramsForClass($lhp);
        $program = $programs->first();
        $curriculum = $this->handler->getCurriculum($id);
        $sessions = $this->handler->getSessions($id, $lhp);
        $progress = $this->handler->getProgress($id, $maSV);
        $learningContent = $this->handler->getLearningContentGroupsForClass($lhp);
        $taiLieu = $this->handler->getLearningMaterialsForClass($lhp);
        $sessionMaterials = $this->handler->getSessionMaterialsForClass($id);

        if ($taiLieu->isEmpty()) {
            $taiLieu = $this->handler->getTaiLieuForPrograms($programs->pluck('id')->all());
        }

        if ($learningContent['materials']->isEmpty() && $taiLieu->isNotEmpty()) {
            $learningContent['materials'] = $taiLieu;
        }

        $learningContent['session_materials'] = $sessionMaterials;

        $courseContext = $this->handler->getCourseContext($id, $maSV, $lhp, $sessions);
        $examLeaderboardCopy = $this->handler->getExamLeaderboardViewCopy();
        $certificateLeaderboardCopy = $this->handler->getCertificateLeaderboardViewCopy();
        $examLeaderboardCurrentMasv = (string)$maSV;
        $teacherEvaluations = $this->handler->getTeacherEvaluationsForStudent($id, (string)$maSV);
        $activeReservation = $this->handler->getActiveStudentReservation($id, (string)$maSV);
        $todayJoinCard = $this->handler->getTodayJoinCard($sessions, $lhp);
        $reviewSummary = !empty($lhp->khoa_hoc_id_val)
            ? $this->handler->getCourseReviewSummary((int)$lhp->khoa_hoc_id_val, (string)$maSV)
            : ['mySvReview' => null, 'courseAvg' => null, 'courseReviewCount' => 0];
        $mySvReview = $reviewSummary['mySvReview'];
        $courseAvg = $reviewSummary['courseAvg'];
        $courseReviewCount = $reviewSummary['courseReviewCount'];

        return view('trungtam.hocvien.lop_hoc_detail', compact(
            'lhp',
            'sessions',
            'programs',
            'program',
            'curriculum',
            'progress',
            'taiLieu',
            'learningContent',
            'courseContext',
            'examLeaderboardCopy',
            'certificateLeaderboardCopy',
            'examLeaderboardCurrentMasv',
            'teacherEvaluations',
            'activeReservation',
            'todayJoinCard',
            'mySvReview',
            'courseAvg',
            'courseReviewCount'
        ));
    }
}
