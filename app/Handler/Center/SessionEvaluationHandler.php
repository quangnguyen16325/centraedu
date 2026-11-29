<?php

namespace App\Handler\Center;

use App\Constants\SessionEvaluationConstants;
use App\Constants\CenterClassEvaluationConstants;
use App\Constants\CenterLearningModeConstants;
use App\Constants\CenterUserRoleConstants;
use App\Repository\Center\SessionEvaluationRepository;
use App\Services\Center\SessionEvaluationPolicy;
use App\Validators\Request\SessionEvaluationValidator;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Validation\ValidationException;

class SessionEvaluationHandler
{
    public function __construct(
        private readonly SessionEvaluationRepository $repository,
        private readonly SessionEvaluationValidator $validator,
        private readonly SessionEvaluationPolicy $policy
    ) {
    }

    /**
     * Display the authenticated student's session evaluations.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return View
     */
    public function show(Request $request, int $classId): View
    {
        $student = $this->student($request);
        $class = $this->repository->enrolledClass($classId, $student);
        abort_unless($class, 403, 'Bạn chưa được đăng ký lớp học này.');
        $filterResult = $this->validator->filters($request->query());
        $filters = $filterResult['values'];
        $filterErrors = $filterResult['errors'];
        $sessions = $filterErrors->isEmpty()
            ? $this->repository->sessions($classId, $filters)
            : new LengthAwarePaginator([], 0, CenterClassEvaluationConstants::SESSION_PAGE_SIZE);
        $identifiers = $this->repository->identifiers($student);
        $feedback = $this->repository->feedback($classId, $sessions->pluck('id')->all(), $identifiers);
        $participation = $this->repository->participation($classId, $sessions->getCollection(), $student, $identifiers);
        $sessions->getCollection()->transform(function (object $session) use ($feedback, $participation): object {
            $session->key = $session->learning_mode . ':' . $session->id;
            $session->evaluation = $feedback->get($session->key);
            $session->mode_label = CenterLearningModeConstants::ONLINE_MODE === $session->learning_mode ? 'Trực tuyến' : 'Trực tiếp';
            $session->eligibility = $this->policy->eligibility($session, $participation->get($session->key, false));
            $session->date_label = Carbon::parse($session->ngay)->format('d/m/Y');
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

        return view('trungtam.hocvien.session_evaluations', [
            'class' => $class,
            'sessions' => $sessions,
            'filters' => $filters,
            'filterErrors' => $filterErrors,
            'modeOptions' => [
                ['value' => CenterLearningModeConstants::ONLINE_MODE, 'label' => 'Trực tuyến'],
                ['value' => CenterLearningModeConstants::OFFLINE_MODE, 'label' => 'Trực tiếp'],
            ],
            'studentBase' => config('app.is_center') ? '/hoc-vien' : '/sv/center',
            'commentMaxLength' => SessionEvaluationConstants::MAX_COMMENT_LENGTH,
            'suggestionMaxLength' => SessionEvaluationConstants::MAX_SUGGESTION_LENGTH,
            'scoreOptions' => [
                ['value' => '5', 'label' => '5 — Rất hài lòng'],
                ['value' => '4', 'label' => '4 — Hài lòng'],
                ['value' => '3', 'label' => '3 — Bình thường'],
                ['value' => '2', 'label' => '2 — Chưa hài lòng'],
                ['value' => '1', 'label' => '1 — Rất không hài lòng'],
            ],
        ]);
    }

    /**
     * Submit or update the authenticated student's feedback.
     *
     * @param Request $request
     * @param int $classId
     * @param int $sessionId
     * @param string $mode
     *
     * @return RedirectResponse
     */
    public function submit(Request $request, int $classId, int $sessionId, string $mode): RedirectResponse
    {
        $student = $this->student($request);
        $data = $this->validator->submission($request->all());
        abort_unless(in_array($mode, [CenterLearningModeConstants::ONLINE_MODE, CenterLearningModeConstants::OFFLINE_MODE], true), 404);
        $this->repository->withLockedSession($classId, $sessionId, $mode, function (?object $session) use ($classId, $sessionId, $mode, $student, $data): void {
            abort_unless($this->repository->enrolledClass($classId, $student), 403, 'Bạn chưa được đăng ký lớp học này.');
            abort_unless($session, 404, 'Buổi học không thuộc lớp này.');
            $identifiers = $this->repository->identifiers($student);
            $participation = $this->repository->participation($classId, collect([$session]), $student, $identifiers);
            $eligibility = $this->policy->eligibility($session, $participation->get($mode . ':' . $sessionId, false));

            if (!$eligibility['allowed']) {
                throw ValidationException::withMessages(['evaluation' => $eligibility['message']]);
            }

            $this->repository->save($classId, $sessionId, $mode, $student, $identifiers, $data);
        });

        return back()->with('evaluation_success', 'Đã lưu đánh giá buổi học thành công.');
    }

    /**
     * Moderate selected feedback entries.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function moderate(Request $request): RedirectResponse
    {
        $actor = $this->moderator($request);
        $data = $this->validator->moderation($request->all());
        $count = $this->repository->moderate($data['ids'], $data['status'], $data['reason'], $actor);

        return back()->with('evaluation_success', 'Đã cập nhật ' . $count . ' đánh giá.');
    }

    /**
     * Display paginated moderation history.
     *
     * @param Request $request
     * @param int $id
     *
     * @return View
     */
    public function history(Request $request, int $id): View
    {
        $this->moderator($request);
        $history = $this->repository->history($id);
        $history->getCollection()->transform(function (object $row): object {
            $row->previous_label = SessionEvaluationConstants::LABELS[$row->previous_status];
            $row->status_label = SessionEvaluationConstants::LABELS[$row->status];
            $row->action_label = SessionEvaluationConstants::ACTION_LABELS[$row->status];
            $row->action_icon = SessionEvaluationConstants::ACTION_ICONS[$row->status];
            $actor = trim((string)$row->actor);
            $row->actor_name = trim((string)($row->actor_name ?? ''))
                ?: ('admin' === strtolower($actor) ? 'Quản trị hệ thống' : ($actor ?: 'Không xác định'));
            $row->actor_email = trim((string)($row->actor_email ?? ''))
                ?: (filter_var($actor, FILTER_VALIDATE_EMAIL) ? $actor : null);
            $row->date_label = Carbon::parse($row->created_at)->format('H:i d/m/Y');

            return $row;
        });

        return view('trungtam.danhgia.moderation_history', compact('history', 'id'));
    }

    /**
     * Resolve the authenticated student identity.
     *
     * @param Request $request
     *
     * @return string
     */
    private function student(Request $request): string
    {
        abort_unless($request->session()->get('is_center_sv') && $request->session()->get('masv'), 401);

        return (string)$request->session()->get('masv');
    }

    /**
     * Require the existing administrator or operations role.
     *
     * @param Request $request
     *
     * @return string
     */
    private function moderator(Request $request): string
    {
        $actor = $request->session()->get('email')
            ?: $request->session()->get('emailtrungtam')
            ?: $request->session()->get('emailadmin');
        $hasCenterModerationRole = in_array($request->session()->get('center_user_role'), [
            CenterUserRoleConstants::ROLE_ADMIN,
            CenterUserRoleConstants::ROLE_CTV,
        ], true);
        $isLegacySystemAdmin = (bool)$request->session()->get('emailadmin');
        abort_unless($actor && ($hasCenterModerationRole || $isLegacySystemAdmin), 403);

        return (string)$actor;
    }
}
