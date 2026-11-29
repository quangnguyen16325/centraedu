<?php

namespace App\Handler\Api;

use App\Constants\CenterXpLeaderboardConstants;
use App\Constants\CenterClassTypeConstants;
use App\Services\Api\MobileDiscoveryService;
use App\Repository\Center\CenterLeaderboardRepository;
use App\Services\Center\CenterLeaderboardService;
use App\Validators\Request\Api\CenterXpLeaderboardValidator;
use Illuminate\Http\Request;

class CenterXpLeaderboardHandler
{
    public function __construct(
        private readonly CenterLeaderboardService $leaderboardService,
        private readonly CenterLeaderboardRepository $repository,
        private readonly CenterXpLeaderboardValidator $validator,
        private readonly MobileDiscoveryService $discoveryService
    ) {
    }

    /**
     * Return authorized mobile XP standings from the LMS ranking cache.
     *
     * @param Request $request
     *
     * @return array
     */
    public function handle(Request $request): array
    {
        $studentCode = trim((string)($request->user()->masv ?? ''));

        if ('' === $studentCode) {
            return $this->error('student_required', 'Tài khoản hiện tại không phải học viên.');
        }

        $filters = $this->validator->validate($request);
        $scope = $filters['scope'] ?? CenterXpLeaderboardConstants::SCOPE_CLASS;
        $period = $filters['period'] ?? CenterXpLeaderboardConstants::PERIOD_ALL;
        $limit = (int)($filters['limit'] ?? CenterXpLeaderboardConstants::DEFAULT_LIMIT);

        if (CenterXpLeaderboardConstants::SCOPE_ALL === $scope) {
            return $this->error('global_scope_not_allowed', 'Học viên chỉ được xem bảng XP của lớp hoặc chương trình được phép.');
        }

        $classes = $this->repository->getMobileStudentGroupClasses($studentCode);
        $contexts = $this->discoveryService->classContexts($studentCode)->keyBy('id');
        $classes = $classes->filter(fn (object $class): bool => $contexts->has($class->id))
            ->map(function (object $class) use ($contexts): object {
                $class->program_ids = $contexts->get($class->id)->program_ids;

                return $class;
            })->values();
        $requestedClassId = $filters['class_id'] ?? (CenterXpLeaderboardConstants::SCOPE_CLASS === $scope ? ($filters['scope_id'] ?? null) : null);
        $requestedProgramId = $filters['program_id'] ?? (CenterXpLeaderboardConstants::SCOPE_PROGRAM === $scope ? ($filters['scope_id'] ?? null) : null);
        $selectedClass = null !== $requestedClassId
            ? $classes->firstWhere('id', (int)$requestedClassId)
            : $classes->first(fn (object $class): bool => null === $requestedProgramId || in_array((int)$requestedProgramId, $class->program_ids, true));

        $unavailableClass = null !== $requestedClassId ? $contexts->get((int)$requestedClassId) : null;

        if (!$selectedClass && !$unavailableClass && (null !== $requestedClassId || null !== $requestedProgramId)) {
            return $this->error('scope_forbidden', 'Bạn không có quyền xem bảng XP của lớp nhóm này.');
        }

        $contextClass = $selectedClass ? $contexts->get((int)$selectedClass->id) : $unavailableClass;

        if ($contextClass && null !== $requestedProgramId && !in_array((int)$requestedProgramId, $contextClass->program_ids, true)) {
            return $this->error('scope_forbidden', 'Chương trình không thuộc lớp bạn đang xem.');
        }

        if (CenterXpLeaderboardConstants::SCOPE_CLASS === $scope && isset($filters['scope_id']) && $contextClass && (int)$filters['scope_id'] !== (int)$contextClass->id) {
            return $this->error('scope_forbidden', 'Phạm vi bảng XP không khớp với lớp.');
        }

        if (CenterXpLeaderboardConstants::SCOPE_PROGRAM === $scope && isset($filters['scope_id'], $filters['program_id']) && (int)$filters['scope_id'] !== (int)$filters['program_id']) {
            return $this->error('scope_forbidden', 'Phạm vi bảng XP không khớp với chương trình.');
        }

        $programId = null !== $requestedProgramId ? (int)$requestedProgramId : ($contextClass->program_ids[0] ?? null);
        $scopeId = null === $selectedClass ? null : (CenterXpLeaderboardConstants::SCOPE_CLASS === $scope ? (int)$selectedClass->id : $programId);
        $programs = $this->discoveryService->programMetadata($contexts->flatMap(fn (object $class): array => $class->program_ids)->unique()->all());
        $program = null !== $programId ? $programs->get($programId) : null;

        $payload = null !== $scopeId
            ? $this->leaderboardService->getLeaderboard($scope, $scopeId, $period, CenterXpLeaderboardConstants::TOP_LIMIT)
            : ['all' => [], 'updated_at' => null, 'algorithm' => [], 'calculation_mode' => null];
        $rows = $payload['all'];
        $me = null;

        foreach ($rows as $row) {
            if ((string)$row['masv'] === $studentCode) {
                $me = $this->mapStudent($row, $studentCode);
                break;
            }
        }

        $classSizeType = null;

        if ($contextClass) {
            $classSizeType = CenterClassTypeConstants::ONE_ON_ONE_MAX_STUDENTS === (int)($contextClass->so_luong_toi_da ?? 0)
                ? CenterClassTypeConstants::ONE_ON_ONE
                : ($selectedClass ? CenterClassTypeConstants::GROUP : null);
        }

        $scopeOptions = $classes->map(fn (object $class): array => [
            'id' => (int)$class->id,
            'name' => $class->ten_lop,
            'program_id' => $class->program_ids[0] ?? null,
            'program_name' => $programs->get($class->program_ids[0] ?? 0)->ten ?? null,
            'program_ids' => $class->program_ids,
            'class_size_type' => CenterClassTypeConstants::GROUP,
            'can_view_leaderboard' => true,
        ])->values()->all();

        return [
            'success' => true,
            'code' => 200,
            'message' => 'OK',
            'data' => [
                'leaderboard' => array_map(fn (array $row): array => $this->mapStudent($row, $studentCode), array_slice($rows, 0, $limit)),
                'me' => $me,
                'my_rank' => $me['rank'] ?? null,
                'my_xp' => $me['total_points'] ?? 0,
                'meta' => [
                    'class_id' => $contextClass ? (int)$contextClass->id : null,
                    'class_name' => $contextClass->ten_lop ?? null,
                    'program_id' => $programId,
                    'program_name' => $program->ten ?? null,
                    'class_size_type' => $classSizeType,
                    'can_view_leaderboard' => null !== $scopeId,
                    'unavailable_reason' => null === $scopeId ? ($unavailableClass ? 'class_not_eligible_for_leaderboard' : 'no_eligible_group_class') : null,
                    'scope' => $scope,
                    'scope_id' => $scopeId,
                    'available_classes' => $scopeOptions,
                    'period' => $period,
                    'timezone' => config('app.timezone'),
                    'starts_at' => $this->repository->getPeriodStart($period)?->toIso8601String(),
                    'ends_at' => null,
                    'updated_at' => $payload['updated_at'],
                    'total_participants' => count($rows),
                    'limit' => $limit,
                    'calculation_mode' => $payload['calculation_mode'],
                    'criteria' => $this->criteria($payload['algorithm'], $payload['calculation_mode']),
                    'tie_break' => CenterXpLeaderboardConstants::TIE_BREAK,
                    'status' => null === $scopeId ? 'no_accessible_scope' : (empty($rows) ? 'empty' : 'ready'),
                ],
            ],
        ];
    }

    /**
     * Expose XP fields without leaking email addresses.
     *
     * @param array $row
     * @param string $studentCode
     *
     * @return array
     */
    private function mapStudent(array $row, string $studentCode): array
    {
        return [
            'masv' => (string)$row['masv'],
            'name' => trim(($row['hodem'] ?? '') . ' ' . ($row['ten'] ?? '')),
            'avatar' => $row['avatar_url'] ?? null,
            'rank' => (int)$row['rank'],
            'total_points' => (int)$row['total_points'],
            'xp' => (int)$row['total_points'],
            'components' => [
                'academic' => (int)$row['academic_points'],
                'diligence' => (int)$row['diligence_points'],
                'interaction' => (int)$row['interaction_points'],
                'reward' => (int)($row['reward_points'] ?? 0),
            ],
            'is_me' => (string)$row['masv'] === $studentCode,
        ];
    }

    /**
     * Describe score components with stable translation keys.
     *
     * @param array $algorithm
     * @param string|null $mode
     *
     * @return array
     */
    private function criteria(array $algorithm, ?string $mode): array
    {
        return array_map(fn (string $key): array => [
            'key' => $key,
            'label_key' => 'leaderboard.xp.' . $key,
            'description_key' => 'leaderboard.xp.' . ($mode ?? 'unavailable') . '.' . $key,
            'description' => $algorithm[$key] ?? null,
        ], CenterXpLeaderboardConstants::COMPONENT_KEYS);
    }

    /**
     * Return a stable access error.
     *
     * @param string $key
     * @param string $message
     *
     * @return array
     */
    private function error(string $key, string $message): array
    {
        return ['success' => false, 'code' => 403, 'message' => $message, 'errors' => ['key' => $key]];
    }
}
