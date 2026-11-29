<?php

namespace App\Repository\Center;

use App\Constants\CenterClassSetupResultConstants;
use Illuminate\Support\Facades\DB;
use stdClass;

class CenterClassSetupResultRepository
{
    /**
     * Create a pending setup result when the token is new.
     *
     * @param string $token
     * @param string $actorKey
     * @param array $snapshot
     *
     * @return bool
     */
    public function createPending(string $token, string $actorKey, array $snapshot): bool
    {
        return DB::table('table_center_class_setup_results')->insertOrIgnore([
            'request_token' => $token,
            'actor_key' => $actorKey,
            'status' => CenterClassSetupResultConstants::STATUS_PROCESSING,
            'snapshot' => json_encode($snapshot),
            'session_count' => 0,
            'created_at' => now(),
            'updated_at' => now(),
        ]) > 0;
    }

    /**
     * Find a setup result by request token.
     *
     * @param string $token
     *
     * @return stdClass|null
     */
    public function findByToken(string $token): ?stdClass
    {
        return DB::table('table_center_class_setup_results')
            ->where('request_token', $token)
            ->first([
                'id',
                'request_token',
                'actor_key',
                'status',
                'class_id',
                'snapshot',
                'error_message',
                'session_count',
                'completed_at',
                'created_at',
                'updated_at',
            ]);
    }

    /**
     * Attach the created class to a processing result.
     *
     * @param int $resultId
     * @param int $classId
     *
     * @return bool
     */
    public function attachClassId(int $resultId, int $classId): bool
    {
        return DB::table('table_center_class_setup_results')
            ->where('id', $resultId)
            ->where('status', CenterClassSetupResultConstants::STATUS_PROCESSING)
            ->whereNull('class_id')
            ->update([
                'class_id' => $classId,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Mark a result as successful.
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
        return DB::table('table_center_class_setup_results')
            ->where('id', $resultId)
            ->where('status', CenterClassSetupResultConstants::STATUS_PROCESSING)
            ->where('class_id', $classId)
            ->update([
                'status' => CenterClassSetupResultConstants::STATUS_SUCCESS,
                'snapshot' => json_encode($snapshot),
                'session_count' => $sessionCount,
                'error_message' => $warning,
                'completed_at' => now(),
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Mark a result as failed without exposing technical details.
     *
     * @param int $resultId
     * @param array $snapshot
     * @param string $message
     *
     * @return bool
     */
    public function markFailed(int $resultId, array $snapshot, string $message): bool
    {
        return DB::table('table_center_class_setup_results')
            ->where('id', $resultId)
            ->where('status', CenterClassSetupResultConstants::STATUS_PROCESSING)
            ->update([
                'status' => CenterClassSetupResultConstants::STATUS_FAILED,
                'snapshot' => json_encode($snapshot),
                'error_message' => mb_substr($message, 0, CenterClassSetupResultConstants::MAX_ERROR_LENGTH),
                'completed_at' => now(),
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Release a result when validation fails before class creation.
     *
     * @param int $resultId
     *
     * @return bool
     */
    public function releasePending(int $resultId): bool
    {
        return DB::table('table_center_class_setup_results')
            ->where('id', $resultId)
            ->where('status', CenterClassSetupResultConstants::STATUS_PROCESSING)
            ->whereNull('class_id')
            ->delete() > 0;
    }
}
