<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\Center\BaiTapVeNha\PeerReviewHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SvPeerReviewController extends AbstractSVController
{
    public function __construct(private readonly PeerReviewHandler $handler)
    {
        parent::__construct();
    }

    /**
     * Show peer review dashboard with assigned tasks and received reviews.
     *
     * @return View
     */
    public function index()
    {
        $masv = session('masv');
        $hvBase = session('hvBase', '/hoc-vien');
        $assigned = $this->handler->getAssignedReviews($masv);
        $mySubmissions = $this->handler->getMySubmissionsWithPeerStatus($masv);

        return view('trungtam.hocvien.peer_review_index', compact(
            'assigned',
            'mySubmissions',
            'hvBase'
        ));
    }

    /**
     * Show a submission to review with its rubric form.
     *
     * @param int $assignmentId
     *
     * @return mixed
     */
    public function show(int $assignmentId)
    {
        $masv = session('masv');
        $hvBase = session('hvBase', '/hoc-vien');

        $context = $this->handler->getReviewFormContext($assignmentId, $masv ? (string)$masv : null);

        if (!$context) {
            abort(404);
        }

        if (!empty($context['already_submitted'])) {
            return redirect($hvBase . '/peer-review')->with('info', 'Ban da danh gia bai nay roi.');
        }

        return view('trungtam.hocvien.peer_review_form', [
            'assignment' => $context['assignment'],
            'submission' => $context['submission'],
            'baiTap' => $context['baiTap'],
            'rubric' => $context['rubric'],
            'hvBase' => $hvBase,
        ]);
    }

    /**
     * Submit a student peer review.
     *
     * @param Request $request
     * @param int $assignmentId
     *
     * @return mixed
     */
    public function submit(Request $request, int $assignmentId)
    {
        $masv = session('masv');
        $hvBase = session('hvBase', '/hoc-vien');

        $request->validate([
            'comment' => 'nullable|string|max:2000',
        ]);

        $rubricScores = $request->input('rubric_scores', []);
        $comment = $request->input('comment', '');

        $ok = $this->handler->submitReview($assignmentId, $masv, $rubricScores, $comment);

        if ($ok) {
            return redirect($hvBase . '/peer-review')
                ->with('flash_message', 'Da nop danh gia thanh cong!');
        }

        return back()->with('error', 'Khong the nop danh gia. Vui long thu lai.');
    }

    /**
     * Show received peer reviews for a student's own submission.
     *
     * @param int $submissionId
     *
     * @return mixed
     */
    public function myResult(int $submissionId)
    {
        $masv = session('masv');
        $hvBase = session('hvBase', '/hoc-vien');

        $context = $this->handler->getStudentSubmissionResultContext($submissionId, $masv ? (string)$masv : null);

        if (!$context) {
            abort(404);
        }

        return view('trungtam.hocvien.peer_review_result', [
            'submission' => $context['submission'],
            'baiTap' => $context['baiTap'],
            'reviews' => $context['reviews'],
            'rubric' => $context['rubric'],
            'hvBase' => $hvBase,
        ]);
    }
}
