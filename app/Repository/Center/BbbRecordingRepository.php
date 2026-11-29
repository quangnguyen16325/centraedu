<?php

namespace App\Repository\Center;

use App\Constants\BbbConstants;
use App\Constants\BbbRecordingConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use stdClass;

class BbbRecordingRepository
{
    /**
     * Find a BBB session from its deterministic meeting identifier.
     *
     * @param string $meetingId
     *
     * @return stdClass|null
     */
    public function findSessionByMeetingId(string $meetingId): ?object
    {
        if (!preg_match(BbbRecordingConstants::MEETING_ID_PATTERN, $meetingId, $matches)) {
            return null;
        }

        $session = DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin(
                'table_center_classroom_config AS config',
                'session.center_lhp_id',
                '=',
                'config.center_lhp_id'
            )
            ->where('session.id', (int)$matches[1])
            ->whereNull('class.deleted_at')
            ->where(function ($query) {
                $query->where('session.meeting_platform', MeetingPlatformConstants::BBB)
                    ->orWhere(function ($fallbackQuery) {
                        $fallbackQuery
                            ->where(function ($platformQuery) {
                                $platformQuery->whereNull('session.meeting_platform')
                                    ->orWhere('session.meeting_platform', '');
                            })
                            ->where('config.room_type', MeetingPlatformConstants::BBB);
                    });
            })
            ->select([
                'session.id',
                'session.center_lhp_id',
                'class.ten_lop',
            ])
            ->first();

        return $session;
    }

    /**
     * Persist an idempotent BBB recording callback.
     *
     * @param stdClass $session
     * @param array<string, mixed> $data
     *
     * @throws RuntimeException
     *
     * @return array{id: int, duplicate: bool}
     */
    public function saveCallback(stdClass $session, array $data): array
    {
        return DB::transaction(function () use ($session, $data) {
            $recordingData = [
                'center_lhp_id' => (int)$session->center_lhp_id,
                'session_id' => (int)$session->id,
                'room_name' => $data['bbb_meeting_id'],
                'bbb_meeting_id' => $data['bbb_meeting_id'],
                'bbb_recording_id' => $data['bbb_recording_id'],
                'bbb_event_id' => $data['bbb_event_id'],
                'file_url' => $data['playback_url'],
                'file_id' => $data['file_id'],
                'drive_url' => $data['drive_url'],
                'file_size_mb' => round(
                    $data['size_bytes'] / CenterClassroomRecordingConstants::BYTES_PER_MEGABYTE,
                    2
                ),
                'duration_minutes' => (int)ceil($data['duration_seconds'] / 60),
                'format' => $data['format'],
                'storage_provider' => CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE,
                'status' => $data['status'],
                'ended_at' => now(),
                'bbb_uploaded_at' => null !== $data['drive_url'] ? now() : null,
                'bbb_error_message' => $data['error_message'],
                'bbb_stage' => null,
                'bbb_stage_at' => now(),
            ];
            $existing = DB::table('table_center_classroom_recordings')
                ->where(function ($query) use ($data) {
                    $query->where('bbb_event_id', $data['bbb_event_id'])
                        ->orWhere('bbb_recording_id', $data['bbb_recording_id']);
                })
                ->lockForUpdate()
                ->first();

            $existing ??= $this->openPendingQuery((int)$session->id)->lockForUpdate()->first();

            if (!$existing) {
                $recordingData['created_at'] = now();
                $inserted = DB::table('table_center_classroom_recordings')
                    ->insertOrIgnore($recordingData);
                $existing = DB::table('table_center_classroom_recordings')
                    ->where(function ($query) use ($data) {
                        $query->where('bbb_event_id', $data['bbb_event_id'])
                            ->orWhere('bbb_recording_id', $data['bbb_recording_id']);
                    })
                    ->lockForUpdate()
                    ->first();
            } else {
                $inserted = 0;
            }

            if (
                !$existing
                || (int)$existing->session_id !== (int)$session->id
                || (
                    $existing->bbb_event_id === $data['bbb_event_id']
                    && null !== $existing->bbb_recording_id
                    && $existing->bbb_recording_id !== $data['bbb_recording_id']
                )
            ) {
                throw new RuntimeException('BigBlueButton recording identity conflict.');
            }

            $duplicate = 0 === $inserted
                && (
                    CenterClassroomRecordingConstants::STATUS_DONE === $existing->status
                    || $data['status'] === $existing->status
                );

            if ($duplicate) {
                return [
                    'id' => (int)$existing->id,
                    'duplicate' => true,
                ];
            }

            DB::table('table_center_classroom_recordings')
                ->where('id', $existing->id)
                ->update($recordingData);

            if (CenterClassroomRecordingConstants::STATUS_DONE === $data['status']) {
                DB::table('table_center_online_session')
                    ->where('id', $session->id)
                    ->update([
                        'recording_url' => $data['playback_url'],
                        'updated_at' => now(),
                    ]);
            }

            return [
                'id' => (int)$existing->id,
                'duplicate' => false,
            ];
        });
    }

    /**
     * Get the first participant join time of a session since a given time.
     *
     * @param int $sessionId
     * @param CarbonInterface $since
     *
     * @return string|null
     */
    public function getFirstJoinedAt(int $sessionId, CarbonInterface $since): ?string
    {
        $joinedAt = DB::table('table_center_online_attendance_log')
            ->where('online_session_id', $sessionId)
            ->where('joined_at', '>=', $since)
            ->min('joined_at');

        return null === $joinedAt ? null : (string)$joinedAt;
    }

    /**
     * Create a processing recording row for an ended meeting unless one is already waiting.
     *
     * @param object $session
     * @param string $startedAt
     * @param CarbonInterface $endedAt
     *
     * @return bool
     */
    public function createPendingRecording(object $session, string $startedAt, CarbonInterface $endedAt): bool
    {
        return DB::transaction(function () use ($session, $startedAt, $endedAt): bool {
            if ($this->openPendingQuery((int)$session->id)->lockForUpdate()->exists()) {
                return false;
            }

            $meetingId = BbbConstants::MEETING_ID_PREFIX . (int)$session->id;

            return DB::table('table_center_classroom_recordings')->insert([
                'center_lhp_id' => (int)$session->center_lhp_id,
                'session_id' => (int)$session->id,
                'room_name' => $meetingId,
                'bbb_meeting_id' => $meetingId,
                'source' => CenterClassroomRecordingConstants::SOURCE_BBB_SERVER,
                'status' => CenterClassroomRecordingConstants::STATUS_PROCESSING,
                'bbb_stage' => BbbRecordingConstants::STAGE_BBB_PROCESSING,
                'bbb_stage_at' => $endedAt,
                'started_at' => $startedAt,
                'ended_at' => $endedAt,
                'created_at' => now(),
            ]);
        });
    }

    /**
     * Mark a recording as published by BBB and waiting for the Drive upload.
     *
     * @param int $sessionId
     * @param string $recordingId
     * @param CarbonInterface $publishedAt
     *
     * @return bool
     */
    public function markUploading(int $sessionId, string $recordingId, CarbonInterface $publishedAt): bool
    {
        return DB::transaction(function () use ($sessionId, $recordingId, $publishedAt): bool {
            $recording = DB::table('table_center_classroom_recordings')
                ->where('bbb_recording_id', $recordingId)
                ->lockForUpdate()
                ->first()
                ?? $this->openPendingQuery($sessionId)->lockForUpdate()->first();

            if (!$recording || CenterClassroomRecordingConstants::STATUS_PROCESSING !== $recording->status) {
                return false;
            }

            return DB::table('table_center_classroom_recordings')
                ->where('id', $recording->id)
                ->update([
                    'bbb_recording_id' => $recordingId,
                    'bbb_stage' => BbbRecordingConstants::STAGE_UPLOADING,
                    'bbb_stage_at' => $publishedAt,
                ]) > 0;
        });
    }

    /**
     * Mark processing BBB recordings that never got a callback as failed.
     *
     * @param CarbonInterface $endedBefore
     * @param string $message
     *
     * @return int
     */
    public function expirePendingRecordings(CarbonInterface $endedBefore, string $message): int
    {
        return DB::table('table_center_classroom_recordings')
            ->where('source', CenterClassroomRecordingConstants::SOURCE_BBB_SERVER)
            ->where('status', CenterClassroomRecordingConstants::STATUS_PROCESSING)
            ->where('ended_at', '<', $endedBefore)
            ->update([
                'status' => CenterClassroomRecordingConstants::STATUS_FAILED,
                'bbb_stage' => null,
                'bbb_stage_at' => now(),
                'bbb_error_message' => $message,
            ]);
    }

    /**
     * List BBB recordings still waiting for processing or upload.
     *
     * @return Collection
     */
    public function getProcessingRecordings(): Collection
    {
        return DB::table('table_center_classroom_recordings AS recording')
            ->leftJoin('table_center_lophocphan AS class', 'class.id', '=', 'recording.center_lhp_id')
            ->where('recording.source', CenterClassroomRecordingConstants::SOURCE_BBB_SERVER)
            ->where('recording.status', CenterClassroomRecordingConstants::STATUS_PROCESSING)
            ->select([
                'recording.id',
                'recording.session_id',
                'recording.bbb_stage',
                'recording.started_at',
                'recording.ended_at',
                'class.ten_lop',
            ])
            ->get();
    }

    /**
     * List BBB recordings that failed recently.
     *
     * @param CarbonInterface $since
     *
     * @return Collection
     */
    public function getRecentFailedRecordings(CarbonInterface $since): Collection
    {
        return DB::table('table_center_classroom_recordings AS recording')
            ->leftJoin('table_center_lophocphan AS class', 'class.id', '=', 'recording.center_lhp_id')
            ->where(function (Builder $query): void {
                $query->where('recording.source', CenterClassroomRecordingConstants::SOURCE_BBB_SERVER)
                    ->orWhereNotNull('recording.bbb_recording_id');
            })
            ->where('recording.status', CenterClassroomRecordingConstants::STATUS_FAILED)
            ->where('recording.bbb_stage_at', '>=', $since)
            ->select(['recording.id', 'recording.session_id', 'recording.bbb_error_message', 'class.ten_lop'])
            ->get();
    }

    /**
     * Build a query for the open processing row of a session.
     *
     * @param int $sessionId
     *
     * @return Builder
     */
    private function openPendingQuery(int $sessionId): Builder
    {
        return DB::table('table_center_classroom_recordings')
            ->where('session_id', $sessionId)
            ->whereNull('bbb_recording_id')
            ->where('source', CenterClassroomRecordingConstants::SOURCE_BBB_SERVER)
            ->where('status', CenterClassroomRecordingConstants::STATUS_PROCESSING);
    }
}
