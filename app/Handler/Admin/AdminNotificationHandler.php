<?php

namespace App\Handler\Admin;

use Carbon\Carbon;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AdminNotificationHandler
{
    /**
     * Paginate notifications with optional search by student code or title.
     *
     * @param string|null $search
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateNotifications(?string $search = null, int $perPage = 30): LengthAwarePaginator
    {
        $query = DB::table('table_notifications')
            ->orderBy('created_at', 'desc');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('recipient_masv', 'LIKE', "%{$search}%")
                    ->orWhere('title', 'LIKE', "%{$search}%");
            });
        }

        return $query->paginate($perPage);
    }

    /**
     * Insert manual notifications in batches for selected or all active students.
     *
     * @param string $recipients
     * @param bool $sendToAll
     * @param string $type
     * @param string $title
     * @param string $message
     * @param string|null $link
     *
     * @return int
     */
    public function sendManualNotifications(
        string $recipients,
        bool $sendToAll,
        string $type,
        string $title,
        string $message,
        ?string $link
    ): int {
        $masvList = array_filter(array_map('trim', preg_split('/[\s,;]+/', $recipients) ?: []));

        if (empty($masvList) && $sendToAll) {
            $masvList = DB::table('table_sinhvien')
                ->where('is_activated', 1)
                ->pluck('masv')
                ->toArray();
        }

        $count = 0;
        $now = now();
        $rows = [];

        foreach ($masvList as $masv) {
            $rows[] = [
                'recipient_masv' => $masv,
                'type' => $type,
                'title' => $title,
                'message' => $message,
                'link' => $link,
                'is_read' => false,
                'is_emailed' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $count++;
        }

        if (!empty($rows)) {
            foreach (array_chunk($rows, 100) as $chunk) {
                DB::table('table_notifications')->insert($chunk);
            }
        }

        return $count;
    }

    /**
     * Generate deadline reminders and send reminder emails for upcoming exams.
     *
     * @return array
     */
    public function generateExamDeadlineReminders(): array
    {
        $now = now();
        $reminderWindow = now()->addDays(2);

        $upcomingExams = DB::table('table_exam')
            ->where('status', 'published')
            ->where('end_time', '>', $now)
            ->where('end_time', '<=', $reminderWindow)
            ->get();

        $count = 0;
        $emailCount = 0;

        foreach ($upcomingExams as $exam) {
            $studentsInLhp = DB::table('table_svlophocphan')
                ->where('idlop', $exam->lophocphan_id)
                ->pluck('masv')
                ->toArray();

            $studentsWhoTook = DB::table('table_exam_attempt')
                ->where('exam_id', $exam->id)
                ->whereIn('status', ['submitted', 'graded'])
                ->pluck('masv')
                ->toArray();

            $needReminder = array_diff($studentsInLhp, $studentsWhoTook);

            foreach ($needReminder as $masv) {
                $exists = DB::table('table_notifications')
                    ->where('recipient_masv', $masv)
                    ->where('type', 'exam_reminder')
                    ->where('link', '/sv/exam/' . $exam->id)
                    ->exists();

                if (!$exists) {
                    $title = '⏰ Nhắc nhở: ' . $exam->title;
                    $message = 'Bài thi "' . $exam->title . '" sẽ đóng vào ' .
                        Carbon::parse($exam->end_time)->format('d/m/Y H:i') .
                        '. Hãy hoàn thành trước hạn!';

                    DB::table('table_notifications')->insert([
                        'recipient_masv' => $masv,
                        'type' => 'exam_reminder',
                        'title' => $title,
                        'message' => $message,
                        'link' => '/sv/exam/' . $exam->id,
                        'is_read' => false,
                        'is_emailed' => false,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                    $count++;

                    $sv = DB::table('table_sinhvien')->where('masv', $masv)->first();

                    if ($sv && !empty($sv->email)) {
                        try {
                            Mail::raw($message, function ($m) use ($sv, $title) {
                                $m->to($sv->email)->subject($title);
                            });
                            DB::table('table_notifications')
                                ->where('recipient_masv', $masv)
                                ->where('type', 'exam_reminder')
                                ->where('link', '/sv/exam/' . $exam->id)
                                ->update(['is_emailed' => true]);
                            $emailCount++;
                        } catch (Exception $e) {
                            Log::warning("Email failed for {$masv}: " . $e->getMessage());
                        }
                    }
                }
            }
        }

        return [
            'count' => $count,
            'email_count' => $emailCount,
        ];
    }
}
