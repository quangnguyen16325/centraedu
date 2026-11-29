<?php

namespace App\Handler\Admin;

use App\Mail\InviteActivationMail;
use Exception;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class InviteHandler
{
    /**
     * Paginate activation invitations ordered by newest first.
     *
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateInvitations(int $perPage = 20): LengthAwarePaginator
    {
        return DB::table('table_invitations')
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);
    }

    /**
     * Load unactivated students who have not yet set a password.
     *
     * @param int $limit
     *
     * @return Collection
     */
    public function getUninvitedStudents(int $limit = 200): Collection
    {
        return DB::table('table_sinhvien')
            ->whereNull('password')
            ->where('is_activated', 0)
            ->whereNotNull('email')
            ->where('email', '<>', '')
            ->orderBy('masv')
            ->select('masv', 'hodem', 'ten', 'email')
            ->limit($limit)
            ->get();
    }

    /**
     * Create or refresh activation invitations and dispatch emails.
     *
     * @param array $emails
     * @param string|null $adminEmail
     *
     * @return int
     */
    public function sendInvitations(array $emails, ?string $adminEmail): int
    {
        $count = 0;

        foreach ($emails as $email) {
            $email = trim((string)$email);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                continue;
            }

            $sv = DB::table('table_sinhvien')->where('email', $email)->first();

            if (!$sv || $sv->is_activated) {
                continue;
            }

            $existing = DB::table('table_invitations')
                ->where('email', $email)
                ->where('status', 'pending')
                ->first();

            $token = Str::random(64);

            if ($existing) {
                DB::table('table_invitations')
                    ->where('id', $existing->id)
                    ->update([
                        'token' => $token,
                        'invited_by' => $adminEmail,
                        'expires_at' => now()->addDays(7),
                        'updated_at' => now(),
                    ]);
            } else {
                DB::table('table_invitations')->insert([
                    'email' => $email,
                    'token' => $token,
                    'role' => 'sinhvien',
                    'invited_by' => $adminEmail,
                    'status' => 'pending',
                    'expires_at' => now()->addDays(7),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            DB::table('table_sinhvien')
                ->where('email', $email)
                ->update(['activation_token' => $token]);

            try {
                $activateUrl = url('/sv/auth/activate/' . $token);
                $studentName = trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? ''));
                $schoolName = setting('app.school_name', 'Hệ thống Đào tạo');
                Mail::to($email)->send(new InviteActivationMail($activateUrl, $studentName, $schoolName));
            } catch (Exception $e) {
                Log::error('Invite email failed for ' . $email . ': ' . $e->getMessage());
            }

            $count++;
        }

        return $count;
    }

    /**
     * Regenerate token and resend activation email for an invitation.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function resendInvitation(int $id): ?array
    {
        $invitation = DB::table('table_invitations')->where('id', $id)->first();

        if (!$invitation) {
            return null;
        }

        $token = Str::random(64);
        DB::table('table_invitations')
            ->where('id', $id)
            ->update([
                'token' => $token,
                'status' => 'pending',
                'expires_at' => now()->addDays(7),
                'updated_at' => now(),
            ]);

        DB::table('table_sinhvien')
            ->where('email', $invitation->email)
            ->update(['activation_token' => $token]);

        $activateLink = url('/sv/auth/activate/' . $token);

        try {
            $sv = DB::table('table_sinhvien')->where('email', $invitation->email)->first();
            $studentName = $sv ? trim(($sv->hodem ?? '') . ' ' . ($sv->ten ?? '')) : $invitation->email;
            $schoolName = setting('app.school_name', 'Hệ thống Đào tạo');
            Mail::to($invitation->email)->send(new InviteActivationMail($activateLink, $studentName, $schoolName));
            $message = "Đã gửi lại email kích hoạt cho {$invitation->email}.";
        } catch (Exception $e) {
            Log::error('Resend invite email failed: ' . $e->getMessage());
            $message = "Đã tạo lại token nhưng gửi email thất bại. Link: {$activateLink}";
        }

        return ['message' => $message];
    }
}
