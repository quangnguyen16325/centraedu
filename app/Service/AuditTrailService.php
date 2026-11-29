<?php

namespace App\Service;

use Illuminate\Support\Facades\DB;

/**
 * Service ghi audit trail vào table_audit_trail.
 * Fail silently — không throw exception nếu bảng chưa tồn tại.
 *
 * Sử dụng qua Trait: app(AuditTrailService::class)->log(...)
 * Hoặc qua helper: trail('action', ['key' => 'value'])
 */
class AuditTrailService
{
    /**
     * Ghi một bản ghi audit trail.
     *
     * @param string $module Tên class thực hiện (ví dụ: App\Handler\Admin\LophocphanHandler)
     * @param string $action Tên method/action (ví dụ: 'deleteSvLhp')
     * @param array $context Dữ liệu ngữ cảnh tuỳ ý (id, masv, v.v.)
     */
    public function log(string $module, string $action, array $context = []): void
    {
        try {
            $email = $this->resolveUserEmail();

            DB::table('table_audit_trail')->insert([
                'user_email' => $email,
                'action' => $action,
                'module' => class_basename($module),
                'context' => json_encode($context, JSON_UNESCAPED_UNICODE),
                'ip' => request()?->ip() ?? null,
                'created_at' => now(),
            ]);
        } catch (\Throwable $e) {
            // Fail silently — không để trail phá vỡ luồng chính
            \Illuminate\Support\Facades\Log::debug('AuditTrailService::log failed: ' . $e->getMessage());
        }
    }

    /**
     * Lấy danh sách trail (dùng cho admin xem lịch sử).
     */
    public function recent(int $limit = 100): \Illuminate\Support\Collection
    {
        try {
            return DB::table('table_audit_trail')
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Lấy trail theo email.
     */
    public function byEmail(string $email, int $limit = 50): \Illuminate\Support\Collection
    {
        try {
            return DB::table('table_audit_trail')
                ->where('user_email', $email)
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /**
     * Lấy trail theo action.
     */
    public function byAction(string $action, int $limit = 50): \Illuminate\Support\Collection
    {
        try {
            return DB::table('table_audit_trail')
                ->where('action', $action)
                ->orderByDesc('id')
                ->limit($limit)
                ->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    // ------------------------------------------------------------------------
    // Internals
    // ------------------------------------------------------------------------

    private function resolveUserEmail(): ?string
    {
        // Ưu tiên session email (cách dùng phổ biến trong dự án)
        $email = session('email') ?? session('emailadmin');

        if ($email) {
            return $email;
        }

        // Fallback: Laravel Auth
        try {
            $user = \Illuminate\Support\Facades\Auth::user();

            return $user?->email ?? $user?->username ?? null;
        } catch (\Throwable $e) {
            return null;
        }
    }
}
