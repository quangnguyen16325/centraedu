<?php

namespace App\Handler\Center;

use App\Constants\CenterOrderConstants;
use App\Services\Center\CenterCouponService;
use App\Services\Center\CenterOrderCodeService;
use App\Services\Center\LeadConversionService;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class GuestCheckoutHandler
{
    public function __construct(
        private readonly CenterCouponService $couponService,
        private readonly LeadConversionService $conversionService,
        private readonly CenterOrderCodeService $orderCodeService
    ) {
    }

    /**
     * Find existing lead or create a new one with auto-generated password.
     *
     * @param string $name
     * @param string $phone
     * @param string $email
     *
     * @return array
     */
    public function findOrCreateLead(string $name, string $phone, string $email): array
    {
        $student = $this->conversionService->findExistingStudentByContact($phone, $email);

        if ($student) {
            return $this->findOrCreateConvertedLead($student, $name, $email);
        }

        $existing = DB::table('table_center_leads')->where('email', $email)->first();

        if ($existing) {
            DB::table('table_center_leads')->where('id', $existing->id)->update([
                'ho_ten' => $name,
                'phone' => $phone,
                'updated_at' => now(),
            ]);

            return [
                'lead_id' => $existing->id,
                'is_new' => false,
                'password' => null,
            ];
        }

        $rawPassword = $this->generatePassword();

        $leadId = DB::table('table_center_leads')->insertGetId([
            'ho_ten' => $name,
            'email' => $email,
            'phone' => $phone,
            'password' => Hash::make($rawPassword),
            'nguon' => 'guest_checkout',
            'trang_thai' => 'new',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'lead_id' => $leadId,
            'is_new' => true,
            'password' => $rawPassword,
        ];
    }

    /**
     * Find or create a lead already linked to an existing student.
     *
     * @param object $student
     * @param string $name
     * @param string $fallbackEmail
     *
     * @return array
     */
    public function findOrCreateConvertedLead(object $student, string $name, string $fallbackEmail = ''): array
    {
        $email = trim((string)(($student->email ?? '') ?: $fallbackEmail));
        $phone = trim((string)(($student->dienthoai ?? '') ?: ($student->dienthoai_chitiet ?? '')));

        $existing = DB::table('table_center_leads')
            ->where('converted_to_masv', $student->masv)
            ->first();

        if (!$existing && '' !== $email) {
            $existing = DB::table('table_center_leads')->where('email', $email)->first();
        }

        if ($existing) {
            DB::table('table_center_leads')->where('id', $existing->id)->update([
                'ho_ten' => $name ?: trim((string)(($student->hodem ?? '') . ' ' . ($student->ten ?? ''))),
                'phone' => $phone ?: $existing->phone,
                'trang_thai' => 'converted',
                'converted_to_masv' => $student->masv,
                'converted_at' => $existing->converted_at ?: now(),
                'updated_at' => now(),
            ]);

            return [
                'lead_id' => $existing->id,
                'is_new' => false,
                'password' => null,
                'matched_existing_student' => true,
            ];
        }

        $leadId = DB::table('table_center_leads')->insertGetId([
            'ho_ten' => $name ?: trim((string)(($student->hodem ?? '') . ' ' . ($student->ten ?? ''))),
            'email' => $email,
            'phone' => $phone,
            'password' => $student->password ?? '',
            'nguon' => 'guest_checkout',
            'trang_thai' => 'converted',
            'converted_to_masv' => $student->masv,
            'converted_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'lead_id' => $leadId,
            'is_new' => false,
            'password' => null,
            'matched_existing_student' => true,
        ];
    }

    /**
     * Create order for guest checkout from cart items.
     *
     * @param int $leadId
     * @param array $courseIds
     * @param array $guestInfo
     * @param string|null $couponCode
     *
     * @return int
     */
    public function createGuestOrder(int $leadId, array $courseIds, array $guestInfo, ?string $couponCode = null): int
    {
        $courses = DB::table('table_center_khoa_hoc')
            ->whereIn('id', $courseIds)
            ->whereNull('deleted_at')
            ->get();

        if ($courses->isEmpty()) {
            return 0;
        }

        return DB::transaction(function () use ($courses, $leadId, $guestInfo, $couponCode) {
            $total = $courses->sum('hoc_phi');
            $couponResult = $this->couponService->calculateForCourses($couponCode, $courses, false, $this->getLeadMasv($leadId));
            $discountAmount = (float)($couponResult['discount_amount'] ?? 0);
            $appliedCouponCode = null;

            if (!empty($couponResult['coupon_code']) && $discountAmount > 0) {
                $incremented = $this->couponService->markCouponUsed($couponResult['coupon_code']);

                if (!$incremented) {
                    throw new HttpResponseException(back()->with('flash_error', 'Mã giảm giá đã hết lượt sử dụng.'));
                }

                $appliedCouponCode = strtoupper(trim($couponResult['coupon_code']));
            }

            $finalTotal = max(0, $total - $discountAmount);
            $isFree = $finalTotal <= 0;

            $orderId = $this->orderCodeService->createOrderWithUniqueCode([
                'lead_id' => $leadId,
                'tong_tien' => $total,
                'giam_gia' => $discountAmount,
                'thanh_toan' => $finalTotal,
                'coupon_code' => $appliedCouponCode,
                'discount_amount' => $discountAmount,
                'phuong_thuc' => $isFree ? CenterOrderConstants::METHOD_FREE : ($guestInfo['phuong_thuc'] ?? CenterOrderConstants::METHOD_BANK_TRANSFER),
                'trang_thai' => $isFree ? CenterOrderConstants::STATUS_CONFIRMED : CenterOrderConstants::STATUS_PENDING,
                'confirmed_at' => $isFree ? now() : null,
                'ghi_chu' => $guestInfo['ghi_chu'] ?? null,
                'is_guest_checkout' => 1,
                'loai_don' => CenterOrderConstants::TYPE_NEW,
                'vat_requested' => !empty($guestInfo['vat_requested']) ? 1 : 0,
                'vat_company_name' => $guestInfo['vat_company_name'] ?? null,
                'vat_tax_code' => $guestInfo['vat_tax_code'] ?? null,
                'vat_address' => $guestInfo['vat_address'] ?? null,
                'vat_email' => $guestInfo['vat_email'] ?? null,
                'vat_phone' => $guestInfo['vat_phone'] ?? null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($courses as $c) {
                DB::table('table_center_order_items')->insert([
                    'order_id' => $orderId,
                    'khoa_hoc_id' => $c->id,
                    'ten_khoa_hoc' => $c->ten,
                    'don_gia' => $c->hoc_phi ?? 0,
                    'so_luong' => 1,
                    'thanh_tien' => $c->hoc_phi ?? 0,
                    'created_at' => now(),
                ]);

                if ($isFree) {
                    DB::table('table_center_course_access')->updateOrInsert(
                        ['lead_id' => $leadId, 'khoa_hoc_id' => $c->id],
                        [
                            'order_id' => $orderId,
                            'access_type' => 'free',
                            'granted_at' => now(),
                            'is_active' => 1,
                        ]
                    );
                }
            }

            if ($isFree) {
                $masv = $this->conversionService->convertLead($leadId);

                if ($masv) {
                    $this->conversionService->enrollInPurchasedClasses($masv, $leadId, $orderId);
                }
            }

            return $orderId;
        });
    }

    /**
     * Send welcome email with auto-generated credentials.
     *
     * @param int $leadId
     * @param string $rawPassword
     * @param int $orderId
     *
     * @return bool
     */
    public function sendWelcomeEmail(int $leadId, string $rawPassword, int $orderId): bool
    {
        try {
            $lead = DB::table('table_center_leads')->where('id', $leadId)->first();

            if (!$lead || !$lead->email) {
                return false;
            }

            $order = DB::table('table_center_orders')->where('id', $orderId)->first();
            $items = DB::table('table_center_order_items')->where('order_id', $orderId)->get();
            $otp = $this->refreshStudentOtp($lead);
            $centerName = setting('center.name', 'Trung tâm Đào tạo');
            $loginUrl = config('app.url') . (config('app.is_center') ? '/dang-nhap' : '/center/dang-nhap');

            Mail::send('center.emails.guest_welcome', [
                'leadName' => $lead->ho_ten,
                'email' => $lead->email,
                'password' => $rawPassword,
                'otp' => $otp,
                'order' => $order,
                'items' => $items,
                'centerName' => $centerName,
                'loginUrl' => $loginUrl,
                'primaryColor' => setting('center.primary_color', '#0D1B3D'),
                'contactEmail' => setting('center.contact_email', ''),
                'contactPhone' => setting('center.contact_phone', ''),
            ], function ($message) use ($lead, $centerName) {
                $message->to($lead->email, $lead->ho_ten)
                    ->bcc('support@edura.edu.vn')
                    ->subject("🎉 Chào mừng bạn đến với {$centerName} — Thông tin tài khoản");

                $message->from(config('mail.from.address'), $centerName);

                $contactEmail = setting('center.contact_email', '');
                if (filter_var($contactEmail, FILTER_VALIDATE_EMAIL)) {
                    $message->replyTo($contactEmail, $centerName);
                }
            });

            return true;
        } catch (Exception $e) {
            Log::warning('[GuestCheckout] Welcome email failed: ' . $e->getMessage());

            return false;
        }
    }

    /**
     * Get converted student code for a lead.
     *
     * @param int $leadId
     *
     * @return string|null
     */
    private function getLeadMasv(int $leadId): ?string
    {
        if (session('is_center_sv') && session('masv')) {
            return (string)session('masv');
        }

        $masv = DB::table('table_center_leads')
            ->where('id', $leadId)
            ->value('converted_to_masv');

        return $masv ? (string)$masv : null;
    }

    /**
     * Generate a random 8-character password.
     *
     * @return string
     */
    private function generatePassword(): string
    {
        return Str::random(8);
    }

    /**
     * Refresh student OTP and return raw code.
     *
     * @param object $lead
     *
     * @return string
     */
    private function refreshStudentOtp(object $lead): string
    {
        $otp = (string)random_int(100000, 999999);

        if (!empty($lead->converted_to_masv)) {
            Cache::forget('center_otp_attempts:' . $lead->converted_to_masv);

            DB::table('table_sinhvien')->where('masv', $lead->converted_to_masv)->update([
                'email_otp_hash' => Hash::make($otp),
                'email_otp_expires_at' => now()->addDays(7),
                'temp_password_active' => 1,
                'force_password_change' => 1,
                'updated_at' => now(),
            ]);
        }

        return $otp;
    }
}
