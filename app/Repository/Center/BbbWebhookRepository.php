<?php

namespace App\Repository\Center;

use App\Constants\BbbConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Throwable;

class BbbWebhookRepository
{
    /**
     * Find a BBB session by its external meeting identifier.
     *
     * @param string $externalMeetingId
     *
     * @return object|null
     */
    public function findSession(string $externalMeetingId): ?object
    {
        if (!str_starts_with($externalMeetingId, BbbConstants::MEETING_ID_PREFIX)) {
            return null;
        }

        $sessionId = substr($externalMeetingId, strlen(BbbConstants::MEETING_ID_PREFIX));

        if ('' === $sessionId || !ctype_digit($sessionId)) {
            return null;
        }

        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->where('session.id', (int)$sessionId)
            ->whereNull('session.deleted_at')
            ->whereNull('class.deleted_at')
            ->where(function (Builder $query): void {
                $query->where('session.meeting_platform', MeetingPlatformConstants::BBB)
                    ->orWhere(function (Builder $query): void {
                        $query->where(function (Builder $query): void {
                            $query->whereNull('session.meeting_platform')
                                ->orWhere('session.meeting_platform', '');
                        })->where('config.room_type', MeetingPlatformConstants::BBB);
                    });
            })
            ->select(
                'session.id',
                'session.center_lhp_id',
                'session.ngay_hoc',
                'session.gio_bat_dau',
                'session.gio_ket_thuc',
                'session.trang_thai',
                'session.actual_start_at',
                'session.actual_end_at'
            )
            ->first();
    }

    /**
     * Claim a webhook event for idempotent processing.
     *
     * @param array $event
     * @param CarbonInterface $staleBefore
     *
     * @return bool
     */
    public function claimEvent(array $event, CarbonInterface $staleBefore): bool
    {
        return DB::transaction(function () use ($event, $staleBefore): bool {
            $inserted = DB::table('table_center_bbb_webhook_event')->insertOrIgnore([
                'event_key' => $event['event_key'],
                'event_type' => $event['event_type'],
                'domain' => $event['domain'],
                'external_meeting_id' => $event['external_meeting_id'],
                'online_session_id' => $event['online_session_id'],
                'occurred_at' => $event['occurred_at'],
                'status' => BbbConstants::WEBHOOK_STATUS_PROCESSING,
                'attempts' => 1,
                'claimed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if ($inserted > 0) {
                return true;
            }

            $receipt = DB::table('table_center_bbb_webhook_event')
                ->where('event_key', $event['event_key'])
                ->lockForUpdate()
                ->first(['id', 'status', 'claimed_at']);

            if (!$receipt || BbbConstants::WEBHOOK_STATUS_PROCESSED === $receipt->status) {
                return false;
            }

            if (
                BbbConstants::WEBHOOK_STATUS_PROCESSING === $receipt->status
                && $receipt->claimed_at
                && Carbon::parse($receipt->claimed_at)->gt($staleBefore)
            ) {
                return false;
            }

            DB::table('table_center_bbb_webhook_event')
                ->where('id', $receipt->id)
                ->update([
                    'status' => BbbConstants::WEBHOOK_STATUS_PROCESSING,
                    'online_session_id' => $event['online_session_id'],
                    'attempts' => DB::raw('attempts + 1'),
                    'error_message' => null,
                    'claimed_at' => now(),
                    'updated_at' => now(),
                ]);

            return true;
        });
    }

    /**
     * Mark a webhook event as processed.
     *
     * @param string $eventKey
     *
     * @return void
     */
    public function markProcessed(string $eventKey): void
    {
        DB::table('table_center_bbb_webhook_event')
            ->where('event_key', $eventKey)
            ->update([
                'status' => BbbConstants::WEBHOOK_STATUS_PROCESSED,
                'error_message' => null,
                'processed_at' => now(),
                'updated_at' => now(),
            ]);
    }

    /**
     * Mark a webhook event as failed without storing sensitive payload data.
     *
     * @param string $eventKey
     * @param Throwable $exception
     *
     * @return void
     */
    public function markFailed(string $eventKey, Throwable $exception): void
    {
        DB::table('table_center_bbb_webhook_event')
            ->where('event_key', $eventKey)
            ->update([
                'status' => BbbConstants::WEBHOOK_STATUS_FAILED,
                'error_message' => mb_substr($exception->getMessage(), 0, 500),
                'updated_at' => now(),
            ]);
    }
}
