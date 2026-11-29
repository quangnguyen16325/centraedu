<?php

namespace App\Handler\Center;

use App\Services\Center\CenterReferralTrackingService;
use App\Services\Center\CenterStudentAccountEmailService;
use App\Services\Center\LeadConversionService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CenterAuthHandler
{
    /**
     * Create center auth handler.
     *
     * @param LeadConversionService $conversionService
     * @param CenterReferralTrackingService $referralTrackingService
     * @param CenterStudentAccountEmailService $studentAccountEmailService
     *
     * @return void
     */
    public function __construct(
        private readonly LeadConversionService $conversionService,
        private readonly CenterReferralTrackingService $referralTrackingService,
        private readonly CenterStudentAccountEmailService $studentAccountEmailService
    ) {
    }

    /**
     * Determine whether lead email exists.
     *
     * @param string $email
     *
     * @return bool
     */
    public function leadEmailExists(string $email): bool
    {
        return DB::table('table_center_leads')->where('email', $email)->exists();
    }

    /**
     * Create center lead account.
     *
     * @param array $data
     *
     * @return int
     */
    public function createLeadAccount(array $data): int
    {
        $leadId = DB::table('table_center_leads')->insertGetId([
            'ho_ten' => $data['ho_ten'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'nguon' => 'web',
            'trang_thai' => 'new',
            'verification_token' => Str::random(60),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->studentAccountEmailService->sendRegistrationWelcome((string)$data['email'], (string)$data['ho_ten']);

        return $leadId;
    }

    /**
     * Attach the visitor's UTM parameters to a newly registered lead.
     *
     * @param int $leadId
     * @param Request $request
     *
     * @return void
     */
    public function attributeNewLeadUtm(int $leadId, Request $request): void
    {
        $this->referralTrackingService->attributeNewLead($leadId, $request);
    }

    /**
     * Get lead by id.
     *
     * @param int $leadId
     *
     * @return object|null
     */
    public function getLeadById(int $leadId): ?object
    {
        return DB::table('table_center_leads')->where('id', $leadId)->first();
    }

    /**
     * Get lead by email.
     *
     * @param string $email
     *
     * @return object|null
     */
    public function getLeadByEmail(string $email): ?object
    {
        return DB::table('table_center_leads')->where('email', $email)->first();
    }

    /**
     * Mark lead login timestamp.
     *
     * @param int $leadId
     *
     * @return void
     */
    public function markLeadLoggedIn(int $leadId): void
    {
        DB::table('table_center_leads')->where('id', $leadId)->update(['last_login_at' => now()]);
    }

    /**
     * Upgrade converted lead into student session.
     *
     * @param object $lead
     *
     * @return bool
     */
    public function upgradeLeadSessionToStudent(object $lead): bool
    {
        return $this->conversionService->upgradeSessionToSv($lead);
    }

    /**
     * Get student by id.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function getStudentByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')->where('masv', $masv)->first();
    }

    /**
     * Get center student by email or student id.
     *
     * @param string $login
     *
     * @return object|null
     */
    public function getCenterStudentByLogin(string $login): ?object
    {
        return DB::table('table_sinhvien')
            ->where(function ($query) use ($login) {
                $query->where('email', $login)
                    ->orWhere('masv', strtoupper($login));
            })
            ->where('is_center', 1)
            ->first();
    }

    /**
     * Sync student password from lead when missing.
     *
     * @param object $student
     * @param string $leadPassword
     *
     * @return object
     */
    public function syncStudentPasswordIfMissing(object $student, string $leadPassword): object
    {
        if ($student->password) {
            return $student;
        }

        DB::table('table_sinhvien')->where('masv', $student->masv)->update([
            'password' => $leadPassword,
            'updated_at' => now(),
        ]);

        return $this->getStudentByMasv($student->masv) ?? $student;
    }

    /**
     * Get linked lead by converted student id.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function getLeadByConvertedMasv(string $masv): ?object
    {
        return DB::table('table_center_leads')->where('converted_to_masv', $masv)->first();
    }

    /**
     * Move session cart courses into lead cart.
     *
     * @param int $leadId
     * @param array $courseIds
     *
     * @return void
     */
    public function migrateSessionCart(int $leadId, array $courseIds): void
    {
        foreach ($courseIds as $courseId) {
            DB::table('table_center_cart')->insertOrIgnore([
                'lead_id' => $leadId,
                'khoa_hoc_id' => (int)$courseId,
                'created_at' => now(),
            ]);
        }
    }

    /**
     * Build profile data for center lead.
     *
     * @param object $lead
     *
     * @return array
     */
    public function getProfileData(object $lead): array
    {
        $leadId = $lead->id;
        $hasPendingPaidOrders = DB::table('table_center_orders')
            ->where('lead_id', $leadId)
            ->whereIn('trang_thai', ['pending', 'paid'])
            ->exists();

        $hasConfirmedOrderNotConverted = empty($lead->converted_to_masv)
            && DB::table('table_center_orders')
                ->where('lead_id', $leadId)
                ->where('trang_thai', 'confirmed')
                ->exists();

        $orders = DB::table('table_center_orders')
            ->where('lead_id', $leadId)
            ->orderByDesc('created_at')
            ->get();

        foreach ($orders as $order) {
            $order->items = DB::table('table_center_order_items')
                ->where('order_id', $order->id)
                ->get();
        }

        $enrolledCourses = DB::table('table_center_course_access as ca')
            ->join('table_center_khoa_hoc as kh', 'kh.id', '=', 'ca.khoa_hoc_id')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->where('ca.lead_id', $leadId)
            ->where('ca.is_active', 1)
            ->select(
                'kh.id',
                'kh.ten',
                'kh.thumbnail_url',
                'kh.hoc_phi',
                'ct.ten as program_name',
                'ca.access_type',
                'ca.granted_at',
                DB::raw('(SELECT COUNT(*) FROM table_center_lophocphan lhp WHERE lhp.khoa_hoc_id = kh.id) as class_count')
            )
            ->orderByDesc('ca.granted_at')
            ->get();

        $certificates = !empty($lead->converted_to_masv)
            ? DB::table('table_center_certificate as cert')
                ->leftJoin('table_center_lophocphan as lhp', 'lhp.id', '=', 'cert.center_lhp_id')
                ->leftJoin('table_center_khoa_hoc as kh', 'kh.id', '=', 'lhp.khoa_hoc_id')
                ->leftJoin('table_center_program as ct', 'ct.id', '=', 'cert.program_id')
                ->where('cert.masv', $lead->converted_to_masv)
                ->select(
                    'cert.*',
                    'cert.certificate_no as cert_no',
                    DB::raw('COALESCE(kh.ten, ct.ten, cert.title, "Chứng chỉ") as khoa_hoc_ten')
                )
                ->get()
            : collect();

        $enrolledIds = $enrolledCourses->pluck('id')->toArray();
        $suggestedCourses = DB::table('table_center_khoa_hoc as kh')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'kh.program_id')
            ->whereNull('kh.deleted_at')
            ->whereNotIn('kh.id', $enrolledIds ?: [0])
            ->where(function ($query) {
                $query->whereNull('kh.ngay_ket_thuc')
                    ->orWhere('kh.ngay_ket_thuc', '>=', now());
            })
            ->select('kh.id', 'kh.ten', 'kh.thumbnail_url', 'kh.hoc_phi', 'ct.ten as program_name')
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return compact(
            'orders',
            'enrolledCourses',
            'certificates',
            'suggestedCourses',
            'hasPendingPaidOrders',
            'hasConfirmedOrderNotConverted'
        );
    }

    /**
     * Update center lead profile.
     *
     * @param int $leadId
     * @param array $data
     * @param UploadedFile|null $avatar
     *
     * @throws ValidationException
     *
     * @return void
     */
    public function updateLeadProfile(int $leadId, array $data, ?UploadedFile $avatar = null): void
    {
        $lead = DB::table('table_center_leads')->where('id', $leadId)->first();

        if (!empty($data['password'])) {
            $currentPassword = (string)($data['current_password'] ?? '');

            if ($lead && $lead->password && !Hash::check($currentPassword, $lead->password)) {
                throw ValidationException::withMessages([
                    'current_password' => 'Mật khẩu hiện tại không đúng.',
                ]);
            }

            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        unset($data['current_password']);

        if ($avatar && $avatar->isValid()) {
            $filename = $avatar->hashName();
            $path = 'center/avatars/' . $leadId . '_' . $filename;

            try {
                Storage::disk('r2')->put($path, file_get_contents($avatar), 'public');
                $data['avatar_url'] = rtrim(config('filesystems.disks.r2.url'), '/') . '/' . $path;
            } catch (Exception $e) {
                $localPath = $avatar->storeAs('public/avatars', $leadId . '_' . $filename);
                $data['avatar_url'] = '/storage/' . str_replace('public/', '', $localPath);
            }
        }

        $data['updated_at'] = now();

        DB::transaction(function () use ($leadId, $data, $lead) {
            DB::table('table_center_leads')->where('id', $leadId)->update($data);

            if ($lead && !empty($lead->converted_to_masv) && !empty($data['password'])) {
                DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->update([
                    'password' => $data['password'],
                    'updated_at' => now(),
                ]);
            }
        });
    }

    /**
     * Activate student after OTP verification.
     *
     * @param string $masv
     *
     * @return void
     */
    public function activateStudent(string $masv): void
    {
        DB::table('table_sinhvien')->where('masv', $masv)->update([
            'is_activated' => 1,
            'email_verified_at' => now(),
            'email_otp_hash' => null,
            'email_otp_expires_at' => null,
            'force_password_change' => 1,
            'updated_at' => now(),
        ]);
    }

    /**
     * Lock student OTP after exceeding allowed attempts.
     *
     * @param string $masv
     *
     * @return void
     */
    public function lockStudentOtp(string $masv): void
    {
        DB::table('table_sinhvien')->where('masv', $masv)->update([
            'email_otp_hash' => null,
            'email_otp_expires_at' => null,
            'updated_at' => now(),
        ]);
    }

    /**
     * Clear OTP lockout cache for student.
     *
     * @param string $masv
     *
     * @return void
     */
    public function clearStudentOtpLock(string $masv): void
    {
        Cache::forget('center_otp_attempts:' . $masv);
    }

    /**
     * Update student and lead password after forced password change.
     *
     * @param string $masv
     * @param string $hashedPassword
     *
     * @return void
     */
    public function updateForcedPassword(string $masv, string $hashedPassword): void
    {
        DB::table('table_sinhvien')->where('masv', $masv)->update([
            'password' => $hashedPassword,
            'is_activated' => 1,
            'temp_password_active' => 0,
            'force_password_change' => 0,
            'updated_at' => now(),
        ]);

        DB::table('table_center_leads')->where('converted_to_masv', $masv)->update([
            'password' => $hashedPassword,
            'updated_at' => now(),
        ]);
    }
}
