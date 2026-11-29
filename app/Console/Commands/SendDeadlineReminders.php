<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendDeadlineReminders extends Command
{
    protected $signature = 'reminders:send-deadline';

    protected $description = 'Auto-generate deadline reminders for upcoming exams and send email notifications';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle(): int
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
            $examLink = '/sv/exam/' . $exam->id;

            $studentsInLhp = DB::table('table_svlophocphan')
                ->where('idlop', $exam->lophocphan_id)
                ->pluck('masv')
                ->all();

            if (empty($studentsInLhp)) {
                continue;
            }

            $studentsWhoTook = DB::table('table_exam_attempt')
                ->where('exam_id', $exam->id)
                ->whereIn('status', ['submitted', 'graded'])
                ->pluck('masv')
                ->all();

            $needReminder = array_values(array_diff($studentsInLhp, $studentsWhoTook));

            if (empty($needReminder)) {
                continue;
            }

            $existingMasv = array_flip(
                DB::table('table_notifications')
                    ->whereIn('recipient_masv', $needReminder)
                    ->where('type', 'exam_reminder')
                    ->where('link', $examLink)
                    ->pluck('recipient_masv')
                    ->all()
            );

            $pendingMasv = array_values(array_filter(
                $needReminder,
                static fn ($masv): bool => !isset($existingMasv[$masv])
            ));

            if (empty($pendingMasv)) {
                continue;
            }

            $studentsByMasv = DB::table('table_sinhvien')
                ->whereIn('masv', $pendingMasv)
                ->select(['masv', 'email'])
                ->get()
                ->keyBy('masv');

            $title = '⏰ Nhắc nhở: ' . $exam->title;
            $message = 'Bài thi "' . $exam->title . '" sẽ đóng vào '
                . Carbon::parse($exam->end_time)->format('d/m/Y H:i')
                . '. Hãy hoàn thành trước hạn!';

            foreach ($pendingMasv as $masv) {
                $notificationId = DB::table('table_notifications')->insertGetId([
                    'recipient_masv' => $masv,
                    'type' => 'exam_reminder',
                    'title' => $title,
                    'message' => $message,
                    'link' => $examLink,
                    'is_read' => false,
                    'is_emailed' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
                $count++;

                $sv = $studentsByMasv->get($masv);

                if ($sv && !empty($sv->email)) {
                    try {
                        Mail::raw($message, function ($m) use ($sv, $title): void {
                            $m->to($sv->email)->subject($title);
                        });
                        DB::table('table_notifications')
                            ->where('id', $notificationId)
                            ->update(['is_emailed' => true]);
                        $emailCount++;
                    } catch (Exception $e) {
                        Log::warning("Email failed for {$masv}: " . $e->getMessage());
                    }
                }
            }
        }

        $this->info("Created {$count} reminders, sent {$emailCount} emails.");

        return self::SUCCESS;
    }
}
