<?php

namespace App\Repository\Center;

use App\Constants\CenterClassSessionConstants;
use App\Constants\MeetingPlatformConstants;
use Carbon\CarbonInterface;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CenterOnlineSessionLifecycleRepository
{
    /**
     * Find session context for lifecycle operations.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function findSession(int $sessionId): ?object
    {
        return $this->sessionContextQuery()
            ->where('session.id', $sessionId)
            ->first();
    }

    /**
     * Check whether a teacher can manage the session.
     *
     * @param object $session
     * @param string $email
     *
     * @return bool
     */
    public function teacherCanManage(object $session, string $email): bool
    {
        $email = strtolower(trim($email));
        $teacherIds = array_filter([
            (int)($session->id_gv ?? 0),
            (int)($session->id_gv2 ?? 0),
            ...$this->decodeTeacherIds($session->gv_chinh_json ?? null),
            ...$this->decodeTeacherIds($session->gv_phu_json ?? null),
        ]);

        return $this->teacherExistsByEmail($teacherIds, $email)
            || (
                '' !== $email
                && strtolower(trim((string)($session->created_by ?? ''))) === $email
            );
    }

    /**
     * Get BBB sessions that are due for automatic completion.
     *
     * @param CarbonInterface $cutoff
     * @param CarbonInterface $staleBefore
     * @param int $limit
     *
     * @return Collection
     */
    public function getDueBbbSessions(
        CarbonInterface $cutoff,
        CarbonInterface $staleBefore,
        int $limit
    ): Collection {
        $query = $this->sessionContextQuery()
            ->where(function (Builder $query) {
                $query->where('session.meeting_platform', MeetingPlatformConstants::BBB)
                    ->orWhere(function (Builder $query) {
                        $query->where(function (Builder $query) {
                            $query->whereNull('session.meeting_platform')
                                ->orWhere('session.meeting_platform', '');
                        })->where('config.room_type', MeetingPlatformConstants::BBB);
                    });
            })
            ->whereNotNull('session.actual_start_at')
            ->where('session.auto_end_attempts', '<', CenterClassSessionConstants::AUTO_END_MAX_ATTEMPTS);

        $this->applyOpenStatusFilter($query, 'session.');
        $this->applyDueFilter($query, $cutoff, 'session.');
        $this->applyAvailableClaimFilter($query, $cutoff, $staleBefore, 'session.');

        return $query
            ->orderBy('session.ngay_hoc')
            ->orderBy('session.gio_ket_thuc')
            ->orderBy('session.id')
            ->limit($limit)
            ->get();
    }

    /**
     * Claim a due session for one automatic ending worker.
     *
     * @param int $sessionId
     * @param CarbonInterface $claimedAt
     * @param CarbonInterface $staleBefore
     * @param CarbonInterface $cutoff
     *
     * @return bool
     */
    public function claimForAutoEnd(
        int $sessionId,
        CarbonInterface $claimedAt,
        CarbonInterface $staleBefore,
        CarbonInterface $cutoff
    ): bool {
        $query = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->whereNotNull('actual_start_at')
            ->where('auto_end_attempts', '<', CenterClassSessionConstants::AUTO_END_MAX_ATTEMPTS);

        $this->applyOpenStatusFilter($query);
        $this->applyDueFilter($query, $cutoff);
        $this->applyAvailableClaimFilter($query, $claimedAt, $staleBefore);

        return $query->update([
            'auto_end_claimed_at' => $claimedAt,
        ]) > 0;
    }

    /**
     * Release an automatic ending claim without recording a failure.
     *
     * @param int $sessionId
     *
     * @return void
     */
    public function releaseAutoEndClaim(int $sessionId): void
    {
        DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->update([
                'auto_end_claimed_at' => null,
            ]);
    }

    /**
     * Record a failed automatic ending attempt.
     *
     * @param int $sessionId
     * @param CarbonInterface $retryAt
     *
     * @return void
     */
    public function recordAutoEndFailure(int $sessionId, CarbonInterface $retryAt): void
    {
        $query = DB::table('table_center_online_session')
            ->where('id', $sessionId);

        $this->applyOpenStatusFilter($query);

        $query->update([
            'auto_end_claimed_at' => null,
            'auto_end_attempts' => DB::raw(
                'LEAST(auto_end_attempts + 1, '
                . CenterClassSessionConstants::AUTO_END_MAX_ATTEMPTS
                . ')'
            ),
            'auto_end_retry_at' => $retryAt,
        ]);
    }

    /**
     * Mark an active session as completed.
     *
     * @param int $sessionId
     *
     * @return bool
     */
    public function markEndedAtomically(int $sessionId): bool
    {
        return DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->where(function ($query) {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            })
            ->update([
                'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
                'meeting_url' => null,
                'actual_start_at' => DB::raw('LEAST(COALESCE(actual_start_at, NOW()), NOW())'),
                'actual_end_at' => now(),
                'auto_end_claimed_at' => null,
                'auto_end_retry_at' => null,
                'updated_at' => now(),
            ]) > 0;
    }

    /**
     * Complete a started session only after its scheduled end.
     *
     * @param int $sessionId
     * @param CarbonInterface $endedAt
     *
     * @return bool
     */
    public function markStartedSessionEndedAtomically(int $sessionId, CarbonInterface $endedAt): bool
    {
        $query = DB::table('table_center_online_session')
            ->where('id', $sessionId)
            ->whereNotNull('actual_start_at')
            ->where(function (Builder $query): void {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', CenterClassSessionConstants::CLOSED_SESSION_STATUSES);
            });

        $eventTime = $endedAt->copy()->setTimezone((string)config('app.timezone'));
        $cutoff = now()->min($eventTime);
        $this->applyDueFilter($query, $cutoff);

        return $query->update([
            'trang_thai' => CenterClassSessionConstants::SESSION_STATUS_COMPLETED,
            'meeting_url' => null,
            'actual_end_at' => $cutoff,
            'auto_end_claimed_at' => null,
            'auto_end_retry_at' => null,
            'updated_at' => now(),
        ]) > 0;
    }

    /**
     * Build a session context query.
     *
     * @return Builder
     */
    private function sessionContextQuery(): Builder
    {
        return DB::table('table_center_online_session AS session')
            ->join('table_center_lophocphan AS class', 'session.center_lhp_id', '=', 'class.id')
            ->leftJoin('table_center_classroom_config AS config', 'class.id', '=', 'config.center_lhp_id')
            ->whereNull('class.deleted_at')
            ->select([
                'session.*',
                'class.id_gv',
                'class.id_gv2',
                'class.created_by',
                'class.gv_chinh_json',
                'class.gv_phu_json',
                'config.room_type',
            ]);
    }

    /**
     * Apply the open-session status filter.
     *
     * @param Builder $query
     * @param string $prefix
     *
     * @return void
     */
    private function applyOpenStatusFilter(Builder $query, string $prefix = ''): void
    {
        $query->where(function (Builder $query) use ($prefix) {
            $query->whereNull($prefix . 'trang_thai')
                ->orWhereNotIn(
                    $prefix . 'trang_thai',
                    CenterClassSessionConstants::CLOSED_SESSION_STATUSES
                );
        });
    }

    /**
     * Apply the scheduled completion cutoff.
     *
     * @param Builder $query
     * @param CarbonInterface $cutoff
     * @param string $prefix
     *
     * @return void
     */
    private function applyDueFilter(
        Builder $query,
        CarbonInterface $cutoff,
        string $prefix = ''
    ): void {
        $query->whereNotNull($prefix . 'gio_ket_thuc')
            ->where(function (Builder $query) use ($cutoff, $prefix) {
                $query->whereDate($prefix . 'ngay_hoc', '<', $cutoff->toDateString())
                    ->orWhere(function (Builder $query) use ($cutoff, $prefix) {
                        $query->whereDate($prefix . 'ngay_hoc', $cutoff->toDateString())
                            ->whereTime($prefix . 'gio_ket_thuc', '<=', $cutoff->format('H:i:s'));
                    });
            });
    }

    /**
     * Apply retry and abandoned-claim availability filters.
     *
     * @param Builder $query
     * @param CarbonInterface $now
     * @param CarbonInterface $staleBefore
     * @param string $prefix
     *
     * @return void
     */
    private function applyAvailableClaimFilter(
        Builder $query,
        CarbonInterface $now,
        CarbonInterface $staleBefore,
        string $prefix = ''
    ): void {
        $query->where(function (Builder $query) use ($now, $prefix) {
            $query->whereNull($prefix . 'auto_end_retry_at')
                ->orWhere($prefix . 'auto_end_retry_at', '<=', $now);
        })->where(function (Builder $query) use ($staleBefore, $prefix) {
            $query->whereNull($prefix . 'auto_end_claimed_at')
                ->orWhere($prefix . 'auto_end_claimed_at', '<=', $staleBefore);
        });
    }

    /**
     * Decode teacher identifiers.
     *
     * @param mixed $value
     *
     * @return array
     */
    private function decodeTeacherIds(mixed $value): array
    {
        if (is_array($value)) {
            return array_map('intval', $value);
        }

        if (!is_string($value) || '' === $value) {
            return [];
        }

        $decoded = json_decode($value, true);

        return is_array($decoded) ? array_map('intval', $decoded) : [];
    }

    /**
     * Check whether an assigned teacher has the given email.
     *
     * @param array $teacherIds
     * @param string $email
     *
     * @return bool
     */
    private function teacherExistsByEmail(array $teacherIds, string $email): bool
    {
        if ('' === $email || empty($teacherIds)) {
            return false;
        }

        return DB::table('table_giangvien')
            ->whereIn('id', array_unique($teacherIds))
            ->whereRaw('LOWER(email) = ?', [$email])
            ->exists();
    }
}
