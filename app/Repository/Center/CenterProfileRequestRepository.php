<?php

namespace App\Repository\Center;

use App\Constants\CenterNotificationConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\LengthAwarePaginator as EmptyPaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CenterProfileRequestRepository
{
    /**
     * Get all profile update requests with optional status filter.
     *
     * @param string|null $status
     *
     * @return LengthAwarePaginator
     */
    public function getAllRequests(?string $status = null, int $perPage = 15): LengthAwarePaginator
    {
        if (!Schema::hasTable('table_center_profile_requests')) {
            return new EmptyPaginator([], 0, $perPage);
        }

        $query = DB::table('table_center_profile_requests AS req')
            ->join('table_sinhvien AS sv', 'req.masv', '=', 'sv.masv')
            ->select(
                'req.*',
                'sv.hodem AS sv_hodem',
                'sv.ten AS sv_ten',
                'sv.email AS sv_email',
                'sv.anhthe AS sv_anhthe',
                'sv.avatar_url AS sv_avatar_url'
            )
            ->orderBy('req.created_at', 'desc');

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('req.status', '=', $status);
        }

        return $query->paginate($perPage)->appends([
            'status' => $status ?: 'pending',
        ]);
    }

    /**
     * Find pending profile update request for a student.
     *
     * @param string $masv
     *
     * @return object|null
     */
    public function findPendingByMasv(string $masv): ?object
    {
        if (!Schema::hasTable('table_center_profile_requests')) {
            return null;
        }

        return DB::table('table_center_profile_requests')
            ->where('masv', '=', $masv)
            ->where('status', '=', 'pending')
            ->orderBy('id', 'desc')
            ->first();
    }

    /**
     * Find profile update request by ID.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function find(int $id): ?object
    {
        if (!Schema::hasTable('table_center_profile_requests')) {
            return null;
        }

        return DB::table('table_center_profile_requests')
            ->where('id', '=', $id)
            ->first();
    }

    /**
     * Create a new pending profile update request.
     *
     * @param string $masv
     * @param array $changes
     *
     * @return int
     */
    public function createRequest(string $masv, array $changes): int
    {
        DB::table('table_center_profile_requests')
            ->where('masv', '=', $masv)
            ->where('status', '=', 'pending')
            ->update([
                'status' => 'rejected',
                'admin_note' => 'Thay thế bởi yêu cầu mới.',
                'updated_at' => now(),
            ]);

        return (int) DB::table('table_center_profile_requests')->insertGetId([
            'masv' => $masv,
            'changes' => json_encode($changes, JSON_UNESCAPED_UNICODE),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Approve profile update request and apply changes to student record.
     *
     * @param int $id
     * @param string $adminEmail
     *
     * @return bool
     */
    public function approveRequest(int $id, string $adminEmail): bool
    {
        $req = $this->find($id);

        if (!$req || $req->status !== 'pending') {
            return false;
        }

        $changes = json_decode($req->changes, true);

        if (is_array($changes) && !empty($changes)) {
            $studentData = [];
            $allowedFields = [
                'hodem', 'ten', 'ten_hien_thi', 'email', 'sdt_zalo_line',
                'ngaysinh', 'gioitinh', 'quoc_gia', 'link_facebook',
                'link_qr_ket_ban', 'diachi',
            ];

            foreach ($allowedFields as $field) {
                if (array_key_exists($field, $changes) && Schema::hasColumn('table_sinhvien', $field)) {
                    $studentData[$field] = $changes[$field];
                }
            }

            if (isset($changes['password']) && !empty($changes['password']) && Schema::hasColumn('table_sinhvien', 'password')) {
                $studentData['password'] = bcrypt($changes['password']);
            }

            if (isset($changes['avatar_temp']) && !empty($changes['avatar_temp'])) {
                $newAvatar = $changes['avatar_temp'];

                if (Schema::hasColumn('table_sinhvien', 'anhthe')) {
                    $studentData['anhthe'] = $newAvatar;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar')) {
                    $studentData['avatar'] = $newAvatar;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar_url')) {
                    $studentData['avatar_url'] = $newAvatar;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar_temp')) {
                    $studentData['avatar_temp'] = null;
                }

                if (Schema::hasColumn('table_sinhvien', 'avatar_pending')) {
                    $studentData['avatar_pending'] = null;
                }
            }

            if (!empty($studentData)) {
                if (Schema::hasColumn('table_sinhvien', 'updated_at')) {
                    $studentData['updated_at'] = now();
                }

                DB::table('table_sinhvien')
                    ->where('masv', '=', $req->masv)
                    ->update($studentData);
            }
        }

        DB::table('table_center_profile_requests')
            ->where('id', '=', $id)
            ->update([
                'status' => 'approved',
                'approved_by' => $adminEmail,
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

        $this->notifyStudentProfileRequestResult(
            $req->masv,
            'Yêu cầu cập nhật hồ sơ đã được phê duyệt',
            'Thông tin hồ sơ của bạn đã được Phòng đào tạo phê duyệt và cập nhật thành công.',
            CenterNotificationConstants::TYPE_SUCCESS
        );

        return true;
    }

    /**
     * Reject profile update request.
     *
     * @param int $id
     * @param string $adminEmail
     * @param string|null $note
     *
     * @return bool
     */
    public function rejectRequest(int $id, string $adminEmail, ?string $note = null): bool
    {
        $req = $this->find($id);

        if (!$req || $req->status !== 'pending') {
            return false;
        }

        DB::table('table_center_profile_requests')
            ->where('id', '=', $id)
            ->update([
                'status' => 'rejected',
                'admin_note' => $note ?: 'Từ chối yêu cầu cập nhật thông tin.',
                'approved_by' => $adminEmail,
                'approved_at' => now(),
                'updated_at' => now(),
            ]);

        $this->notifyStudentProfileRequestResult(
            $req->masv,
            'Yêu cầu cập nhật hồ sơ bị từ chối',
            'Yêu cầu cập nhật hồ sơ của bạn chưa được phê duyệt. Lý do: ' . ($note ?: 'Từ chối yêu cầu cập nhật thông tin.'),
            CenterNotificationConstants::TYPE_WARNING
        );

        return true;
    }

    /**
     * Create a notification for a student profile request result.
     *
     * @param string $masv
     * @param string $title
     * @param string $content
     * @param string $type
     *
     * @return void
     */
    private function notifyStudentProfileRequestResult(
        string $masv,
        string $title,
        string $content,
        string $type
    ): void
    {
        if (!Schema::hasTable('table_center_notification')) {
            return;
        }

        $data = [
            'title' => $title,
            'content' => $content,
            'loai' => $type,
            'hinh_thuc' => CenterNotificationConstants::CHANNEL_WEB,
            'target' => CenterNotificationConstants::TARGET_STUDENT,
            'masv' => $masv,
            'sent_by' => CenterNotificationConstants::SYSTEM_SENDER,
            'created_at' => now(),
            'updated_at' => now(),
        ];

        $insertData = [];

        foreach ($data as $column => $value) {
            if (Schema::hasColumn('table_center_notification', $column)) {
                $insertData[$column] = $value;
            }
        }

        if (!empty($insertData)) {
            DB::table('table_center_notification')->insert($insertData);
        }
    }

    /**
     * Count pending profile update requests.
     *
     * @return int
     */
    public function countPendingRequests(): int
    {
        if (!Schema::hasTable('table_center_profile_requests')) {
            return 0;
        }

        return DB::table('table_center_profile_requests')
            ->where('status', '=', 'pending')
            ->count();
    }
}
