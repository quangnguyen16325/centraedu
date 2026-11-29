<?php

namespace App\Handler\Center;

use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\SessionEvaluationConstants;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\SessionEvaluationRepository;
use App\Services\Center\SessionEvaluationPolicy;
use App\Validators\Request\SessionEvaluationValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class TeacherSessionEvaluationHandler
{
    public function __construct(
        private readonly GvCenterRepository $teacherRepository,
        private readonly SessionEvaluationRepository $evaluationRepository,
        private readonly SessionEvaluationValidator $validator,
        private readonly SessionEvaluationPolicy $policy
    ) {
    }

    /**
     * Display evaluations for an assigned teacher class.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return View
     */
    public function show(Request $request, int $classId): View
    {
        $teacher = $this->teacher($request);
        $class = $this->teacherRepository->findAssignedClass((int)$teacher->id, $classId);
        abort_unless($class, 403, 'Bạn không được phân công giảng dạy lớp học này.');
        $filterResult = $this->validator->filters($request->query());
        $filters = $filterResult['values'];
        $filterErrors = $filterResult['errors'];
        $sessions = $filterErrors->isEmpty()
            ? $this->evaluationRepository->sessions($classId, $filters)
            : new LengthAwarePaginator([], 0, CenterClassEvaluationConstants::SESSION_PAGE_SIZE);
        $identifiers = $this->teacherIdentifiers($teacher);
        $feedback = $this->evaluationRepository->teacherFeedback($classId, $sessions->pluck('id')->all(), $identifiers);

        $sessions->getCollection()->transform(function (object $session) use ($feedback): object {
            $session->key = $session->learning_mode . ':' . $session->id;
            $session->evaluation = $feedback->get($session->key);
            $session->mode_label = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'Trực tuyến' : 'Trực tiếp';
            $session->eligibility = $this->policy->teacherEligibility($session);
            $session->day_label = Carbon::parse($session->ngay)->format('d/m');
            $session->year_label = Carbon::parse($session->ngay)->format('Y');
            $session->time_label = $session->gio_bat_dau && $session->gio_ket_thuc
                ? substr($session->gio_bat_dau, 0, 5) . ' – ' . substr($session->gio_ket_thuc, 0, 5)
                : 'Chưa cập nhật giờ học';
            $score = (float)($session->evaluation->diem_so ?? 0);
            $session->score = $score > CenterClassEvaluationConstants::SCORE_MAX ? $score / 2 : $score;
            $session->score = $session->evaluation
                ? min(CenterClassEvaluationConstants::SCORE_MAX, max(CenterClassEvaluationConstants::SCORE_MIN, $session->score)) : 0;
            $session->title = $session->noi_dung ?: 'Buổi học';
            $session->moderation_label = $session->evaluation
                ? SessionEvaluationConstants::LABELS[$session->evaluation->moderation_status] : '';

            return $session;
        });

        return view('trungtam.giangvien.session_evaluations', [
            'class' => $class,
            'sessions' => $sessions,
            'filters' => $filters,
            'filterErrors' => $filterErrors,
            'modeOptions' => [
                ['value' => CenterLearningModeConstants::ONLINE_MODE, 'label' => 'Trực tuyến'],
                ['value' => CenterLearningModeConstants::OFFLINE_MODE, 'label' => 'Trực tiếp'],
            ],
            'commentMaxLength' => SessionEvaluationConstants::MAX_COMMENT_LENGTH,
            'suggestionMaxLength' => SessionEvaluationConstants::MAX_SUGGESTION_LENGTH,
            'scoreOptions' => [
                ['value' => '5', 'label' => '5 — Rất tốt'],
                ['value' => '4', 'label' => '4 — Tốt'],
                ['value' => '3', 'label' => '3 — Bình thường'],
                ['value' => '2', 'label' => '2 — Chưa tốt'],
                ['value' => '1', 'label' => '1 — Cần cải thiện'],
            ],
        ]);
    }

    /**
     * Submit or update teacher feedback for an assigned session.
     *
     * @param Request $request
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $classId, int $sessionId, string $mode): RedirectResponse
    {
        $teacher = $this->teacher($request);
        $data = $this->validator->submission($request->all());
        abort_unless(in_array($mode, CenterLearningModeConstants::SESSION_MODES, true), 404);
        $this->evaluationRepository->withLockedSession($classId, $sessionId, $mode, function (?object $session) use ($classId, $sessionId, $mode, $teacher, $data): void {
            abort_unless($this->teacherRepository->findAssignedClass((int)$teacher->id, $classId), 403, 'Bạn không được phân công giảng dạy lớp học này.');
            abort_unless($session, 404, 'Buổi học không thuộc lớp này.');
            $eligibility = $this->policy->teacherEligibility($session);

            if (!$eligibility['allowed']) {
                throw ValidationException::withMessages(['evaluation' => $eligibility['message']]);
            }

            $identifiers = $this->teacherIdentifiers($teacher);
            $this->evaluationRepository->saveTeacher(
                $classId,
                $sessionId,
                $mode,
                strtolower(trim((string)$teacher->email)),
                $identifiers,
                $data
            );
        });

        return back()->with('evaluation_success', 'Đã lưu đánh giá buổi học thành công.');
    }

    /**
     * Resolve the authenticated teacher identity.
     *
     * @param Request $request
     *
     * @return object
     */
    private function teacher(Request $request): object
    {
        $email = trim((string)$request->session()->get('emailgv'));
        abort_unless($request->session()->get('is_center_gv') && '' !== $email, 401);
        $teacher = $this->teacherRepository->findTeacherByEmail($email);
        abort_unless($teacher, 401);

        return $teacher;
    }

    /**
     * Get canonical and legacy teacher evaluation identifiers.
     *
     * @param object $teacher
     *
     * @return array
     */
    private function teacherIdentifiers(object $teacher): array
    {
        $identifiers = [];

        foreach ([$teacher->email ?? null, $teacher->ma_gv ?? null, $teacher->username ?? null] as $identifier) {
            $identifier = trim((string)$identifier);

            if ('' !== $identifier) {
                $identifiers[] = $identifier;
                $identifiers[] = mb_strtolower($identifier);
            }
        }

        return array_values(array_unique($identifiers));
    }
}
