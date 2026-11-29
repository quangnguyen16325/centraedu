<?php

namespace App\Services\Center;

use App\Repository\Center\PendingMockExamAttemptRepository;
use App\Constants\CenterExamResultConstants;
use App\Constants\CenterLeadConstants;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PendingMockExamAttemptService
{
    private const GRACE_SECONDS = 120;

    public function __construct(
        private readonly PendingMockExamAttemptRepository $repository
    ) {
    }

    /**
     * Get expired in-progress mock test attempts.
     *
     * @param string|null $participantType
     *
     * @return Collection
     */
    public function getExpiredAttempts(?string $participantType = null): Collection
    {
        return $this->repository->getInProgressMockAttempts($participantType)
            ->filter(fn (object $attempt) => $this->isExpired($attempt))
            ->map(function (object $attempt) {
                $deadline = $this->resolveDeadline($attempt);
                $attempt->deadline_at = $deadline?->toDateTimeString();
                $attempt->expired_minutes = $deadline ? max(0, $deadline->diffInMinutes(now())) : 0;
                $attempt->participant_type = $attempt->participant_type
                    ?? ($attempt->lead_id ? CenterLeadConstants::PARTICIPANT_TYPE_GUEST : CenterLeadConstants::PARTICIPANT_TYPE_STUDENT);
                $attempt->export_pdf_url = route(
                    CenterLeadConstants::PARTICIPANT_TYPE_GUEST === $attempt->participant_type
                        ? CenterExamResultConstants::MOCK_ROUTE_EXPORT_PDF
                        : CenterExamResultConstants::ROUTE_EXPORT_PDF,
                    ['attemptId' => $attempt->id]
                );
                $attempt->participant_name = $this->resolveParticipantName($attempt);
                $attempt->participant_email = $this->resolveParticipantEmail($attempt);
                $attempt->answer_count = $this->countStoredAnswers($attempt);

                return $attempt;
            })
            ->values();
    }

    /**
     * Check whether an attempt is expired.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function isExpired(object $attempt): bool
    {
        if ($this->hasFinishedSectionState($attempt)) {
            return true;
        }

        $deadline = $this->resolveDeadline($attempt);

        return null !== $deadline && now()->gt($deadline);
    }

    /**
     * Resolve the attempt deadline.
     *
     * @param object $attempt
     *
     * @return Carbon|null
     */
    private function resolveDeadline(object $attempt): ?Carbon
    {
        if (empty($attempt->started_at)) {
            return null;
        }

        $durationMinutes = max(0, (int)($attempt->duration_minutes ?? 0));

        if ($durationMinutes <= 0) {
            return null;
        }

        $deadline = Carbon::parse((string)$attempt->started_at)
            ->addMinutes($durationMinutes)
            ->addSeconds(self::GRACE_SECONDS);

        if (!empty($attempt->exam_end_time)) {
            $examEnd = Carbon::parse((string)$attempt->exam_end_time)
                ->addSeconds(self::GRACE_SECONDS);

            if ($examEnd->lt($deadline)) {
                return $examEnd;
            }
        }

        return $deadline;
    }

    /**
     * Resolve participant display name.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveParticipantName(object $attempt): string
    {
        if ('guest' === (string)($attempt->participant_type ?? '')) {
            return trim((string)($attempt->lead_ho_ten ?? '')) ?: 'Học viên';
        }

        return trim((string)(($attempt->hodem ?? '') . ' ' . ($attempt->ten_sv ?? ''))) ?: 'Học viên';
    }

    /**
     * Resolve participant email.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function resolveParticipantEmail(object $attempt): string
    {
        $email = 'guest' === (string)($attempt->participant_type ?? '')
            ? ($attempt->lead_email ?? '')
            : ($attempt->student_email ?? '');

        return trim((string)$email);
    }

    /**
     * Count stored answer entries.
     *
     * @param object $attempt
     *
     * @return int
     */
    private function countStoredAnswers(object $attempt): int
    {
        $answers = json_decode((string)($attempt->answers ?? '[]'), true);

        if (!is_array($answers)) {
            return 0;
        }

        unset($answers['__review_meta']);

        return collect($answers)
            ->filter(fn ($answer) => null !== $answer && '' !== $answer && [] !== $answer)
            ->count();
    }

    /**
     * Check whether the section timer already ended.
     *
     * @param object $attempt
     *
     * @return bool
     */
    private function hasFinishedSectionState(object $attempt): bool
    {
        $state = json_decode((string)($attempt->section_state_json ?? ''), true);

        return is_array($state) && true === (bool)($state['is_finished'] ?? false);
    }
}
