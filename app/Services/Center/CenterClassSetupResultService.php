<?php

namespace App\Services\Center;

use App\Constants\CenterClassSetupResultConstants;
use App\Repository\Center\CenterClassSetupResultRepository;
use Illuminate\Auth\Access\AuthorizationException;

class CenterClassSetupResultService
{
    public function __construct(
        private readonly CenterClassSetupResultRepository $repository
    ) {
    }

    /**
     * Claim a setup request token for processing.
     *
     * @param string $token
     * @param string $actorKey
     * @param array $snapshot
     *
     * @throws AuthorizationException
     *
     * @return array
     */
    public function claim(string $token, string $actorKey, array $snapshot): array
    {
        $created = $this->repository->createPending($token, $actorKey, $snapshot);
        $result = $this->repository->findByToken($token);

        if (!$result || $result->actor_key !== $actorKey) {
            throw new AuthorizationException('Không có quyền sử dụng yêu cầu này.');
        }

        return [
            'should_process' => $created,
            'result' => $this->mapResult($result),
        ];
    }

    /**
     * Attach a created class to a setup result.
     *
     * @param int $resultId
     * @param int $classId
     *
     * @return void
     */
    public function attachClassId(int $resultId, int $classId): void
    {
        $this->repository->attachClassId($resultId, $classId);
    }

    /**
     * Complete a setup result.
     *
     * @param int $resultId
     * @param int $classId
     * @param int $sessionCount
     * @param array $snapshot
     * @param string|null $warning
     *
     * @return bool
     */
    public function markSuccess(
        int $resultId,
        int $classId,
        int $sessionCount,
        array $snapshot,
        ?string $warning
    ): bool {
        return $this->repository->markSuccess($resultId, $classId, $sessionCount, $snapshot, $warning);
    }

    /**
     * Mark a setup result as failed.
     *
     * @param int $resultId
     * @param array $snapshot
     * @param string $message
     *
     * @return void
     */
    public function markFailed(int $resultId, array $snapshot, string $message): void
    {
        $this->repository->markFailed($resultId, $snapshot, $message);
    }

    /**
     * Release a setup result after validation failure.
     *
     * @param int $resultId
     *
     * @return void
     */
    public function releasePending(int $resultId): void
    {
        $this->repository->releasePending($resultId);
    }

    /**
     * Get a setup result owned by the current actor.
     *
     * @param string $token
     * @param string $actorKey
     *
     * @return array|null
     */
    public function findForActor(string $token, string $actorKey): ?array
    {
        $result = $this->repository->findByToken($token);

        if (!$result || $result->actor_key !== $actorKey) {
            return null;
        }

        return $this->mapResult($result);
    }

    /**
     * Map a persisted result to application data.
     *
     * @param object $result
     *
     * @return array
     */
    private function mapResult(object $result): array
    {
        $snapshot = json_decode((string)$result->snapshot, true);

        return [
            'id' => (int)$result->id,
            'token' => (string)$result->request_token,
            'status' => (string)$result->status,
            'status_label' => CenterClassSetupResultConstants::STATUS_LABELS[$result->status]
                ?? (string)$result->status,
            'class_id' => null !== $result->class_id ? (int)$result->class_id : null,
            'session_count' => (int)$result->session_count,
            'snapshot' => is_array($snapshot) ? $snapshot : [],
            'error_message' => $result->error_message,
        ];
    }
}
