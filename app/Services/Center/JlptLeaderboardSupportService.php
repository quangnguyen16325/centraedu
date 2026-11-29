<?php

namespace App\Services\Center;

use App\Constants\JlptExamLeaderboardConstants;
use App\Repository\Center\JlptExamLeaderboardRepository;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JlptLeaderboardSupportService
{
    public function __construct(
        private readonly JlptExamLeaderboardRepository $repository
    ) {
    }

    /**
     * Load ranking JSON for an authenticated class viewer.
     *
     * @param Request $request
     * @param int $classId
     * @param Closure $builder
     * @param string $hasRowsKey
     * @param string $errorMessage
     *
     * @return array
     */
    public function loadForViewer(
        Request $request,
        int $classId,
        Closure $builder,
        string $hasRowsKey,
        string $errorMessage
    ): array {
        $class = $this->repository->findClass($classId);

        if (null === $class) {
            return $this->response([
                'available' => false,
                'message' => JlptExamLeaderboardConstants::MESSAGE_NOT_FOUND,
                'ranking' => [],
            ], Response::HTTP_NOT_FOUND);
        }

        if (!$this->canView($request, $class)) {
            return $this->deniedResponse(
                $this->isAuthenticated($request),
                JlptExamLeaderboardConstants::MESSAGE_UNAUTHORIZED,
                JlptExamLeaderboardConstants::MESSAGE_FORBIDDEN
            );
        }

        try {
            $payload = $builder($class);
            $payload = $this->markCurrentStudent(
                $payload,
                trim((string)$request->session()->get(JlptExamLeaderboardConstants::SESSION_MASV, ''))
            );

            return $this->response(
                $this->paginateRanking($request, $payload, $hasRowsKey),
                Response::HTTP_OK
            );
        } catch (Throwable $exception) {
            report($exception);

            return $this->response([
                'available' => true,
                'error' => true,
                'message' => $errorMessage,
                'ranking' => [],
            ], Response::HTTP_OK);
        }
    }

    /**
     * Check whether the current session may view the class ranking.
     *
     * @param Request $request
     * @param object $class
     *
     * @return bool
     */
    private function canView(Request $request, object $class): bool
    {
        if ($request->session()->has(JlptExamLeaderboardConstants::SESSION_ADMIN_EMAIL)) {
            return true;
        }

        $masv = trim((string)$request->session()->get(JlptExamLeaderboardConstants::SESSION_MASV, ''));

        if ($request->session()->get(JlptExamLeaderboardConstants::SESSION_IS_STUDENT) && '' !== $masv) {
            return $this->repository->isStudentEnrolled((int)$class->id, $masv);
        }

        if ($request->session()->get(JlptExamLeaderboardConstants::SESSION_IS_TEACHER)) {
            return $this->canTeacherView($request, $class);
        }

        return false;
    }

    /**
     * Check whether a portal session exists.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function isAuthenticated(Request $request): bool
    {
        return $request->session()->has(JlptExamLeaderboardConstants::SESSION_ADMIN_EMAIL)
            || $request->session()->get(JlptExamLeaderboardConstants::SESSION_IS_TEACHER)
            || $request->session()->get(JlptExamLeaderboardConstants::SESSION_IS_STUDENT);
    }

    /**
     * Mark the viewing student's ranking row.
     *
     * @param array $payload
     * @param string $currentMasv
     *
     * @return array
     */
    private function markCurrentStudent(array $payload, string $currentMasv): array
    {
        if ('' === $currentMasv || empty($payload['ranking'])) {
            return $payload;
        }

        foreach ($payload['ranking'] as &$row) {
            $row['is_current'] = $currentMasv === (string)$row['masv'];
        }
        unset($row);

        return $payload;
    }

    /**
     * Paginate ranking rows with the shared center pagination component.
     *
     * @param Request $request
     * @param array $payload
     * @param string $hasRowsKey
     *
     * @return array
     */
    private function paginateRanking(Request $request, array $payload, string $hasRowsKey): array
    {
        $ranking = $payload['ranking'] ?? [];
        $payload['pagination_html'] = '';
        $payload[JlptExamLeaderboardConstants::PAYLOAD_HAS_ROWS] = !empty($payload[$hasRowsKey]) && [] !== $ranking;

        if (!$payload[JlptExamLeaderboardConstants::PAYLOAD_HAS_ROWS]) {
            return $payload;
        }

        $perPage = JlptExamLeaderboardConstants::PER_PAGE;
        $total = count($ranking);
        $lastPage = max(1, (int)ceil($total / $perPage));
        $page = (int)$request->query(JlptExamLeaderboardConstants::QUERY_PAGE, 1);
        $page = min(max(1, $page), $lastPage);
        $query = $request->except(JlptExamLeaderboardConstants::QUERY_PAGE);
        $paginator = new LengthAwarePaginator(
            array_values(array_slice($ranking, ($page - 1) * $perPage, $perPage)),
            $total,
            $perPage,
            $page,
            ['path' => $request->url()]
        );
        $paginator->appends($query);

        $payload['ranking'] = array_values($paginator->items());
        $payload['pagination_html'] = $paginator->lastPage() > 1
            ? view(JlptExamLeaderboardConstants::PAGINATION_VIEW, [
                'paginator' => $paginator,
                'query' => $query,
                'itemLabel' => JlptExamLeaderboardConstants::ITEM_LABEL,
            ])->render()
            : '';

        return $payload;
    }

    /**
     * Build a denied JSON handler result.
     *
     * @param bool $isAuthenticated
     * @param string $unauthorizedMessage
     * @param string $forbiddenMessage
     *
     * @return array
     */
    private function deniedResponse(
        bool $isAuthenticated,
        string $unauthorizedMessage,
        string $forbiddenMessage
    ): array {
        $status = $isAuthenticated ? Response::HTTP_FORBIDDEN : Response::HTTP_UNAUTHORIZED;

        return $this->response([
            'available' => false,
            'message' => Response::HTTP_UNAUTHORIZED === $status
                ? $unauthorizedMessage
                : $forbiddenMessage,
            'ranking' => [],
        ], $status);
    }

    /**
     * Build a JSON handler result.
     *
     * @param array $payload
     * @param int $status
     *
     * @return array
     */
    private function response(array $payload, int $status): array
    {
        return [
            'payload' => $payload,
            'status' => $status,
        ];
    }

    /**
     * Check whether the current teacher is assigned to the class.
     *
     * @param Request $request
     * @param object $class
     *
     * @return bool
     */
    private function canTeacherView(Request $request, object $class): bool
    {
        $teacherId = $this->repository->findTeacherIdByEmail(
            (string)$request->session()->get(JlptExamLeaderboardConstants::SESSION_TEACHER_EMAIL, '')
        );

        if (null === $teacherId) {
            return false;
        }

        return $teacherId === (int)($class->id_gv ?? 0)
            || $teacherId === (int)($class->id_gv2 ?? 0);
    }
}
