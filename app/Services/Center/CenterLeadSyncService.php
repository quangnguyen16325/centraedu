<?php

namespace App\Services\Center;

use App\Entity\Center\CenterExam;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class CenterLeadSyncService
{
    /**
     * Sync one submitted mock-test attempt to the internal GM lead list.
     *
     * @param int $attemptId
     *
     * @return void
     */
    public function syncMockTestAttemptSubmission(int $attemptId): void
    {
        try {
            $attempt = $this->getSubmittedMockTestAttempt($attemptId);

            if (!$attempt) {
                return;
            }

            if (!empty($attempt->lead_id)) {
                $this->touchGuestLead($attempt);

                return;
            }

            if (!empty($attempt->masv)) {
                $this->touchConvertedStudentLead($attempt);
            }
        } catch (Throwable $exception) {
            Log::warning('[CenterLeadSync] Failed to sync mock-test attempt to GM leads.', [
                'attempt_id' => $attemptId,
                'message' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Get submitted mock-test attempt data.
     *
     * @param int $attemptId
     *
     * @return object|null
     */
    private function getSubmittedMockTestAttempt(int $attemptId): ?object
    {
        return DB::table('table_center_exam_attempt AS attempt')
            ->join('table_center_exam AS exam', 'attempt.exam_id', '=', 'exam.id')
            ->leftJoin('table_center_leads AS lead', 'attempt.lead_id', '=', 'lead.id')
            ->where('attempt.id', $attemptId)
            ->where('exam.exam_kind', CenterExam::MOCK_TEST_EXAM_KIND)
            ->whereIn('attempt.status', ['submitted', 'graded'])
            ->select([
                'attempt.id',
                'attempt.lead_id',
                'attempt.masv',
                'attempt.submitted_at',
                'lead.nguon AS lead_source',
            ])
            ->first();
    }

    /**
     * Touch guest lead without resetting consultant-managed status.
     *
     * @param object $attempt
     *
     * @return void
     */
    private function touchGuestLead(object $attempt): void
    {
        $updates = [
            'updated_at' => now(),
        ];

        if (empty($attempt->lead_source)) {
            $updates['nguon'] = 'public_exam';
        }

        DB::table('table_center_leads')
            ->where('id', (int)$attempt->lead_id)
            ->update($updates);
    }

    /**
     * Touch lead converted to student without resetting consultant-managed status.
     *
     * @param object $attempt
     *
     * @return void
     */
    private function touchConvertedStudentLead(object $attempt): void
    {
        DB::table('table_center_leads')
            ->where('converted_to_masv', (string)$attempt->masv)
            ->update([
                'updated_at' => now(),
            ]);
    }
}
