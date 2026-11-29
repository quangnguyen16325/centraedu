<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterFrontendHandler;
use App\Handler\Center\CompanyPolicyHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class CenterFrontendController extends Controller
{
    /**
     * Preserve access to migrated public image URLs.
     *
     * @param string $legacyImagePath
     *
     * @return RedirectResponse
     */
    public function legacyImage(string $legacyImagePath): RedirectResponse
    {
        return $this->frontendHandler->legacyImageResponse($legacyImagePath);
    }

    public function __construct(
        private readonly CenterFrontendHandler $frontendHandler,
        private readonly CompanyPolicyHandler $policyHandler
    ) {
    }

    /**
     * Show the center homepage or mock exam landing page.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function home(Request $request): mixed
    {
        if ($this->frontendHandler->isExamDomain($request)) {
            $data = $this->frontendHandler->getOnlineTestData($request);

            return view('center.test_online', $data);
        }

        $data = $this->frontendHandler->getHomeData();

        return view('center.home', $data);
    }

    /**
     * Public online test listing page.
     *
     * @return mixed
     */
    public function onlineTests(Request $request)
    {
        $data = $this->frontendHandler->getOnlineTestData($request);

        return view('center.test_online', $data);
    }

    /**
     * Programs listing.
     *
     * @return mixed
     */
    public function programs()
    {
        $search = request('search');
        $programs = $this->frontendHandler->getProgramsListing($search);
        $programIds = $programs->pluck('id')->map(fn ($id) => (int)$id)->all();
        $stats = $this->frontendHandler->getProgramListingStatsByIds($programIds);

        foreach ($programs as $p) {
            $programId = (int)$p->id;
            $p->course_count = $stats['course_counts'][$programId] ?? 0;
            $p->student_count = $stats['student_counts'][$programId] ?? 0;
            $p->rating = $stats['average_ratings'][$programId] ?? 0;
        }

        return view('center.programs', compact('programs', 'search'));
    }

    /**
     * Program detail — tabs, content, courses, reviews
     */
    public function programDetail(int $id)
    {
        $data = $this->frontendHandler->getProgramDetailData($id, request('from_course'));

        if (!$data) {
            abort(404);
        }

        return view('center.program_detail', $data);
    }

    /**
     * Courses listing.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function courses(Request $request)
    {
        $data = $this->frontendHandler->getCoursesData($request);

        return view('center.courses', $data);
    }

    /**
     * Course detail — info, class list, progress
     */
    public function courseDetail(int $id)
    {
        $leadId = session('center_lead_id');
        $data = $this->frontendHandler->getCourseDetailData($id, $leadId);

        if (!$data) {
            abort(404);
        }

        return view('center.course_detail', $data);
    }

    /**
     * Show a read-only public preview of a homework assignment.
     *
     * @param int $courseId
     * @param int $homeworkId
     *
     * @return mixed
     */
    public function publicHomeworkPreview(int $courseId, int $homeworkId): mixed
    {
        $data = $this->frontendHandler->getPublicHomeworkPreviewData($courseId, $homeworkId);

        if (!$data) {
            abort(404);
        }

        return view('center.homework_preview', $data);
    }

    /**
     * Show public exam information without starting an attempt.
     *
     * @param int $courseId
     * @param int $examId
     *
     * @return mixed
     */
    public function publicExamInformation(int $courseId, int $examId): mixed
    {
        $data = $this->frontendHandler->getPublicExamInformationData($courseId, $examId);

        if (!$data) {
            abort(404);
        }

        return view('center.exam_information', $data);
    }

    /**
     * Show information for a legacy exam without exposing its questions.
     *
     * @param int $courseId
     * @param int $examId
     *
     * @return mixed
     */
    public function publicLegacyExamInformation(int $courseId, int $examId): mixed
    {
        $data = $this->frontendHandler->getPublicLegacyExamInformationData($courseId, $examId);

        if (!$data) {
            abort(404);
        }

        return view('center.exam_information', $data);
    }

    /**
     * Class detail — timeline, stats, attendance
     */
    public function classDetail(int $id)
    {
        $data = $this->frontendHandler->getClassDetailData($id);

        if (!$data) {
            abort(404);
        }

        return view('center.class_detail', $data);
    }

    /**
     * Free courses listing.
     *
     * @return mixed
     */
    public function freeCourses(): mixed
    {
        $data = $this->frontendHandler->getFreeCoursesData(request('search'));

        return view('center.courses', $data);
    }

    /**
     * Show course preview page.
     *
     * @param int $id
     *
     * @return mixed
     */
    public function coursePreview(int $id): mixed
    {
        $leadId = session('center_lead_id');
        $data = $this->frontendHandler->getCoursePreviewData($id, $leadId ? (int)$leadId : null);

        if (!$data) {
            abort(404);
        }

        return view('center.course_preview', $data);
    }

    /**
     * API: Get reviews for a program
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function getProgramReviews(int $id): JsonResponse
    {
        return response()->json($this->frontendHandler->getProgramReviewsApiData($id));
    }

    /**
     * Public company policy page (terms, privacy, ...).
     *
     * @param string $type
     *
     * @return mixed
     */
    public function policy(string $type): mixed
    {
        $data = $this->policyHandler->getPublicPageData($type);

        if (!$data) {
            abort(404);
        }

        return view('center.policy', $data);
    }
}
