<?php

namespace App\Services\Center;

use Exception;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * Service to convert a Center Lead → Official Student (table_sinhvien)
 * and handle all side-effects: enroll in classes, migrate wishlist/reviews, etc.
 */
class LeadConversionService
{
    /**
     * Create a lead conversion service instance.
     *
     * @param CourseClassAssignmentService $classAssignmentService
     *
     * @return void
     */
    public function __construct(
        private readonly CourseClassAssignmentService $classAssignmentService
    ) {
    }

    /**
     * Convert a lead to a student.
     *
     * @param int $leadId
     * @param bool $temporaryActivation
     *
     * @return string|null
     */
    public function convertLead(int $leadId, bool $temporaryActivation = false): ?string
    {
        $lead = DB::table('table_center_leads')->where('id', $leadId)->first();

        if (!$lead) {
            Log::warning("[LeadConversion] Lead #{$leadId} not found.");

            return null;
        }

        // Already converted
        if (!empty($lead->converted_to_masv)) {
            return $lead->converted_to_masv;
        }

        // ── Atomic: create student + mark lead as converted with concurrency retry ──
        $maxAttempts = 3;
        $masv = null;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            try {
                $masv = DB::transaction(function () use ($leadId, $temporaryActivation) {
                    $lockedLead = DB::table('table_center_leads')->where('id', $leadId)->lockForUpdate()->first();

                    if (!$lockedLead) {
                        return null;
                    }

                    if (!empty($lockedLead->converted_to_masv)) {
                        return $lockedLead->converted_to_masv;
                    }

                    $existingStudent = $this->findExistingStudentByContact($lockedLead->phone, $lockedLead->email);

                    if ($existingStudent) {
                        DB::table('table_center_leads')->where('id', $leadId)->update([
                            'trang_thai' => 'converted',
                            'converted_to_masv' => $existingStudent->masv,
                            'converted_at' => now(),
                            'updated_at' => now(),
                        ]);

                        if (empty($existingStudent->password) && !empty($lockedLead->password)) {
                            DB::table('table_sinhvien')->where('masv', $existingStudent->masv)->update([
                                'password' => $lockedLead->password,
                                'updated_at' => now(),
                            ]);
                        }

                        return $existingStudent->masv;
                    }

                    // Generate student ID: TT-YYYY-NNNN
                    $masv = $this->generateMasv();

                    // Split ho_ten into hodem + ten
                    $parts = explode(' ', trim($lockedLead->ho_ten));
                    $ten = array_pop($parts);
                    $hodem = implode(' ', $parts);

                    // Insert into sinhvien
                    DB::table('table_sinhvien')->insert([
                        'masv' => $masv,
                        'hodem' => $hodem,
                        'ten' => $ten,
                        'email' => $lockedLead->email,
                        'ngaysinh' => empty($lockedLead->ngay_sinh) ? null : $lockedLead->ngay_sinh,
                        'gioitinh' => empty($lockedLead->gioi_tinh) ? null : $lockedLead->gioi_tinh,
                        'dienthoai' => empty($lockedLead->phone) ? null : $lockedLead->phone,
                        'diachi' => empty($lockedLead->dia_chi) ? null : $lockedLead->dia_chi,
                        'is_center' => 1,
                        'password' => $lockedLead->password ?? '',
                        'is_activated' => $temporaryActivation ? 0 : 1,
                        'temp_password_active' => $temporaryActivation ? 1 : 0,
                        'force_password_change' => $temporaryActivation ? 1 : 0,
                    ]);

                    // Update lead status
                    DB::table('table_center_leads')->where('id', $leadId)->update([
                        'trang_thai' => 'converted',
                        'converted_to_masv' => $masv,
                        'converted_at' => now(),
                        'updated_at' => now(),
                    ]);

                    return $masv;
                });

                break;
            } catch (QueryException $e) {
                if ($attempt < $maxAttempts && $this->isDuplicateMasvException($e)) {
                    usleep(50000);
                    continue;
                }

                throw $e;
            }
        }

        // Migrate Wishlist & Reviews from lead_id → masv (non-critical)
        try {
            DB::table('table_center_wishlist')
                ->where('lead_id', $leadId)->whereNull('masv')
                ->update(['masv' => $masv]);

            DB::table('table_center_reviews')
                ->where('lead_id', $leadId)->whereNull('masv')
                ->update(['masv' => $masv]);
        } catch (Exception $e) {
            Log::warning('[LeadConversion] Failed to migrate wishlist/reviews: ' . $e->getMessage());
        }

        Log::info("[LeadConversion] Lead #{$leadId} ({$lead->email}) → Student {$masv}");

        return $masv;
    }

    /**
     * Find an existing student by phone first, then email.
     *
     * @param string|null $phone
     * @param string|null $email
     *
     * @return object|null
     */
    public function findExistingStudentByContact(?string $phone, ?string $email): ?object
    {
        $normalizedPhone = $this->normalizePhone($phone);

        if ($normalizedPhone) {
            $student = $this->buildStudentContactQuery()
                ->where(function ($query) use ($normalizedPhone) {
                    $query->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(s.dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$normalizedPhone])
                        ->orWhereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(COALESCE(sc.dienthoai, ''), ' ', ''), '.', ''), '-', ''), '(', ''), ')', '') = ?", [$normalizedPhone]);
                })
                ->first();

            if ($student) {
                return $student;
            }
        }

        $normalizedEmail = $email ? mb_strtolower(trim($email)) : '';

        if ('' === $normalizedEmail) {
            return null;
        }

        return $this->buildStudentContactQuery()
            ->whereRaw('LOWER(s.email) = ?', [$normalizedEmail])
            ->first();
    }

    /**
     * Issue a new temporary password for a converted lead.
     *
     * @param int $leadId
     *
     * @return string|null
     */
    public function issueTemporaryPassword(int $leadId): ?string
    {
        $credentials = $this->issueTemporaryLoginCredentials($leadId);

        return $credentials['password'] ?? null;
    }

    /**
     * Issue new temporary login credentials for a converted lead.
     *
     * @param int $leadId
     *
     * @return array|null
     */
    public function issueTemporaryLoginCredentials(int $leadId): ?array
    {
        $lead = DB::table('table_center_leads')->where('id', $leadId)->first();

        if (!$lead || empty($lead->converted_to_masv)) {
            return null;
        }

        $rawPassword = $this->generatePassword();
        $hashedPassword = Hash::make($rawPassword);
        $otp = (string)random_int(100000, 999999);

        Cache::forget('center_otp_attempts:' . $lead->converted_to_masv);

        DB::table('table_center_leads')->where('id', $leadId)->update([
            'password' => $hashedPassword,
            'updated_at' => now(),
        ]);

        DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->update([
            'password' => $hashedPassword,
            'email_otp_hash' => Hash::make($otp),
            'email_otp_expires_at' => now()->addDays(7),
            'temp_password_active' => 1,
            'force_password_change' => 1,
            'updated_at' => now(),
        ]);

        return [
            'password' => $rawPassword,
            'otp' => $otp,
        ];
    }

    /**
     * After conversion, enroll the student into all classes of purchased courses.
     *
     * @param string $masv
     * @param int $leadId
     * @param int|null $orderId
     *
     * @return void
     */
    public function enrollInPurchasedClasses(string $masv, int $leadId, ?int $orderId = null): void
    {
        // Find all active course access for this lead
        $query = DB::table('table_center_course_access')
            ->where('lead_id', $leadId)
            ->where('is_active', 1);

        if ($orderId) {
            $query->where('order_id', $orderId);
        }

        $courseAccess = $query->get();

        foreach ($courseAccess as $access) {
            $this->classAssignmentService->assignOrRequest(
                $masv,
                $leadId,
                (int)$access->khoa_hoc_id,
                $orderId,
                true
            );
        }

        Log::info("[LeadConversion] Enrolled {$masv} in classes for " . $courseAccess->count() . ' course(s).');
    }

    /**
     * Set up SV session for a converted lead (no re-login needed).
     *
     * @param object $lead
     *
     * @return bool
     */
    public function upgradeSessionToSv(object $lead): bool
    {
        if (empty($lead->converted_to_masv)) {
            return false;
        }

        $sv = DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->first();

        if (!$sv) {
            return false;
        }

        // Set student session variables
        session([
            'email' => $sv->email,
            'masv' => $sv->masv,
            'is_center_sv' => true,
            'hodem_sv' => $sv->hodem ?? '',
            'ten_sv' => $sv->ten ?? '',
        ]);

        // Sync password if not set on SV record
        if (!$sv->password && $lead->password) {
            DB::table('table_sinhvien')->where('masv', $sv->masv)->update([
                'password' => $lead->password,
            ]);
        }

        return true;
    }

    /**
     * Generate a unique student ID.
     *
     * @return string
     */
    private function generateMasv(): string
    {
        $year = date('Y');
        $prefix = "TT-{$year}-";

        $lastMasv = DB::table('table_sinhvien')
            ->where('masv', 'LIKE', "{$prefix}%")
            ->orderByRaw("CAST(SUBSTRING_INDEX(masv, '-', -1) AS UNSIGNED) DESC")
            ->lockForUpdate()
            ->value('masv');

        $nextNum = 1;

        if ($lastMasv) {
            $lastNum = (int)substr($lastMasv, strrpos($lastMasv, '-') + 1);
            $nextNum = $lastNum + 1;
        }

        while (true) {
            $candidate = $prefix . str_pad((string)$nextNum, 4, '0', STR_PAD_LEFT);
            $exists = DB::table('table_sinhvien')->where('masv', $candidate)->exists();

            if (!$exists) {
                return $candidate;
            }

            $nextNum++;
        }
    }

    /**
     * Build base student contact query.
     *
     * @return Builder
     */
    private function buildStudentContactQuery(): Builder
    {
        return DB::table('table_sinhvien as s')
            ->leftJoin('table_sinhvien_chitiet as sc', 'sc.masv', '=', 's.masv')
            ->select(
                's.masv',
                's.hodem',
                's.ten',
                's.email',
                's.dienthoai',
                's.password',
                'sc.dienthoai as dienthoai_chitiet'
            )
            ->orderByDesc('s.is_center')
            ->orderBy('s.masv');
    }

    /**
     * Generate a random 10-character password.
     *
     * @return string
     */
    private function generatePassword(): string
    {
        return substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789'), 0, 10);
    }

    /**
     * Normalize phone.
     *
     * @param string|null $phone
     *
     * @return string|null
     */
    private function normalizePhone(?string $phone): ?string
    {
        if (!$phone) {
            return null;
        }

        $normalized = preg_replace('/\D+/', '', $phone);

        return '' !== $normalized ? $normalized : null;
    }

    /**
     * Check whether exception is caused specifically by duplicate masv key or deadlock during conversion.
     *
     * @param QueryException $e
     *
     * @return bool
     */
    private function isDuplicateMasvException(QueryException $e): bool
    {
        $message = $e->getMessage();

        $isDeadlock = str_contains($message, '1213') || str_contains($message, 'Deadlock');
        $isDuplicateMasv = (str_contains($message, '1062') || str_contains($message, 'Duplicate entry'))
            && str_contains($message, 'masv');

        return $isDeadlock || $isDuplicateMasv;
    }
}
