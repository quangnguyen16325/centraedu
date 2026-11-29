<?php

namespace App\Repository\Center;

use App\Constants\CenterUserRoleConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use stdClass;

/**
 * Repository for Center internal staff (Phong DT) and user permission synchronization.
 */
class CenterPhongDTRepository
{
    /**
     * Get all staff records with optional program pivot.
     *
     * @return Collection<int, stdClass>
     */
    public function getStaffPaginated(array $filters, int $perPage = 15): LengthAwarePaginator
    {
        $query = DB::table('table_center_phong_dt AS staff')->select([
            'staff.id', 'staff.ho_ten', 'staff.email', 'staff.sdt', 'staff.chuc_vu',
            'staff.phong_ban', 'staff.role', 'staff.ghi_chu', 'staff.trang_thai', 'staff.avatar',
        ]);

        if (!empty($filters['search'])) {
            $keyword = '%' . trim((string)$filters['search']) . '%';
            $query->where(function (Builder $builder) use ($keyword): void {
                $builder->where('staff.ho_ten', 'LIKE', $keyword)
                    ->orWhere('staff.email', 'LIKE', $keyword)
                    ->orWhere('staff.sdt', 'LIKE', $keyword);
            });
        }

        if (isset($filters['trang_thai']) && '' !== (string)$filters['trang_thai']) {
            $query->where('staff.trang_thai', (int)$filters['trang_thai']);
        }

        if (!empty($filters['role'])) {
            $query->where('staff.role', $filters['role']);
        }

        if (!empty($filters['program_id'])) {
            $query->whereExists(function (Builder $builder) use ($filters): void {
                $builder->selectRaw('1')
                    ->from('table_center_phong_dt_program AS assignment')
                    ->whereColumn('assignment.phong_dt_id', 'staff.id')
                    ->where('assignment.program_id', (int)$filters['program_id']);
            });
        }

        $staff = $query->orderBy('staff.ho_ten')->orderBy('staff.id')->paginate($perPage);

        $staffIds = $staff->getCollection()->pluck('id')->all();
        $pivotRows = empty($staffIds) ? collect() : DB::table('table_center_phong_dt_program')
            ->whereIn('table_center_phong_dt_program.phong_dt_id', $staffIds)
            ->join('table_center_program', 'table_center_phong_dt_program.program_id', '=', 'table_center_program.id')
            ->whereNull('table_center_program.deleted_at')
            ->select('table_center_phong_dt_program.phong_dt_id', 'table_center_program.id', 'table_center_program.ten')
            ->get()
            ->groupBy('phong_dt_id');

        $staff->setCollection($staff->getCollection()->map(function ($s) use ($pivotRows) {
            $s->programs = $pivotRows->get($s->id, collect());
            $s->role = $s->role ?? CenterUserRoleConstants::ROLE_ADMIN;

            return $s;
        }));

        return $staff->appends(array_filter($filters, static fn ($value): bool => null !== $value && '' !== $value));
    }

    public function getProgramOptions(): Collection
    {
        return DB::table('table_center_program')
            ->whereNull('deleted_at')
            ->orderBy('ten')
            ->get(['id', 'ten']);
    }

    /**
     * Find staff record by ID.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findStaffById(int $id): ?stdClass
    {
        return DB::table('table_center_phong_dt')->where('id', $id)->first();
    }

    /**
     * Find staff record by Email.
     *
     * @param string $email
     *
     * @return stdClass|null
     */
    public function findStaffByEmail(string $email): ?stdClass
    {
        return DB::table('table_center_phong_dt')->where('email', $email)->first();
    }

    /**
     * Get the Center-managed profile together with its active login permission.
     */
    public function findStaffWithActivePermission(string $email): ?stdClass
    {
        return DB::table('table_center_phong_dt AS staff')
            ->leftJoin('table_user_permissions AS permission', function ($join): void {
                $join->on('permission.email', '=', 'staff.email')
                    ->where('permission.is_active', 1);
            })
            ->where('staff.email', $email)
            ->select([
                'staff.id',
                'staff.ho_ten',
                'staff.email',
                'staff.trang_thai',
                'staff.role AS profile_role',
                'permission.id AS permission_id',
                'permission.id_gv',
                'permission.login_role',
                'permission.redirect_route',
            ])
            ->first();
    }

    /**
     * Create staff record and sync user permission in a DB transaction.
     *
     * @param array $data
     * @param array $programIds
     *
     * @return int
     */
    public function createStaff(array $data, array $programIds = [], string $password = ''): int
    {
        return DB::transaction(function () use ($data, $programIds, $password) {
            $role = $data['role'] ?? CenterUserRoleConstants::ROLE_ADMIN;
            $data['role'] = $role;

            $id = DB::table('table_center_phong_dt')->insertGetId($data);

            foreach ($programIds as $programId) {
                DB::table('table_center_phong_dt_program')->insertOrIgnore([
                    'phong_dt_id' => $id,
                    'program_id' => (int)$programId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $accountId = $this->createLoginAccount($id, $data, $password);
            $this->syncUserPermission(
                $data['email'],
                $role,
                (bool)($data['trang_thai'] ?? 1),
                $accountId
            );

            return $id;
        });
    }

    /**
     * Create the account consumed by the existing GV/Admin login flow.
     */
    private function createLoginAccount(int $staffId, array $staff, string $password): int
    {
        [$familyName, $givenName] = $this->splitFullName((string)$staff['ho_ten']);
        $isActive = !empty($staff['trang_thai']);

        return DB::table('table_giangvien')->insertGetId([
            'ma_gv' => 'CENTER-' . $staffId,
            'hodem' => $familyName,
            'ten' => $givenName,
            'username' => strtolower(trim((string)$staff['email'])),
            'email' => strtolower(trim((string)$staff['email'])),
            'password' => Hash::make($password),
            'ngaysinh' => '1970-01-01 00:00:00',
            'phone' => (string)$staff['sdt'],
            'chucdanh' => (string)($staff['chuc_vu'] ?? 'Nhân sự trung tâm'),
            'is_center' => 1,
            'is_gv' => 0,
            'is_activated' => $isActive ? 1 : 0,
            'activated_at' => $isActive ? now() : null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Update staff record and sync user permission in a DB transaction.
     *
     * @param int $id
     * @param array $data
     * @param array $programIds
     *
     * @return bool
     */
    public function updateStaff(int $id, array $data, array $programIds = [], ?string $password = null): bool
    {
        return DB::transaction(function () use ($id, $data, $programIds, $password) {
            $existing = DB::table('table_center_phong_dt')->where('id', $id)->first();

            if (!$existing) {
                return false;
            }

            $role = $data['role'] ?? $existing->role ?? CenterUserRoleConstants::ROLE_ADMIN;
            $data['role'] = $role;

            DB::table('table_center_phong_dt')->where('id', $id)->update($data);

            DB::table('table_center_phong_dt_program')->where('phong_dt_id', $id)->delete();

            foreach ($programIds as $programId) {
                DB::table('table_center_phong_dt_program')->insertOrIgnore([
                    'phong_dt_id' => $id,
                    'program_id' => (int)$programId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $oldEmail = strtolower(trim((string)$existing->email));
            $email = strtolower(trim((string)($data['email'] ?? $oldEmail)));
            $status = isset($data['trang_thai']) ? (bool)$data['trang_thai'] : (bool)$existing->trang_thai;
            $permission = DB::table('table_user_permissions')->where('email', $oldEmail)->first();
            $accountId = !empty($permission->id_gv) ? (int)$permission->id_gv : null;

            if (null !== $accountId && !DB::table('table_giangvien')->where('id', $accountId)->exists()) {
                $accountId = null;
            }

            if (null === $accountId) {
                $accountId = DB::table('table_giangvien')
                    ->where(function ($query) use ($oldEmail, $email): void {
                        $query->where('email', $oldEmail)->orWhere('email', $email);
                    })
                    ->value('id');
                $accountId = $accountId ? (int)$accountId : null;
            }

            if (null === $accountId) {
                if (empty($password)) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'password' => 'Tài khoản cũ chưa có thông tin đăng nhập. Vui lòng nhập mật khẩu để đồng bộ tài khoản.',
                    ]);
                }

                $accountId = $this->createLoginAccount($id, $data, $password);
            }

            if (null !== $accountId) {
                [$familyName, $givenName] = $this->splitFullName((string)$data['ho_ten']);
                $accountData = [
                    'hodem' => $familyName,
                    'ten' => $givenName,
                    'username' => $email,
                    'email' => $email,
                    'phone' => (string)$data['sdt'],
                    'chucdanh' => (string)($data['chuc_vu'] ?? 'Nhân sự trung tâm'),
                    'is_center' => 1,
                    'is_gv' => 0,
                    'is_activated' => $status ? 1 : 0,
                    'activated_at' => $status ? now() : null,
                    'updated_at' => now(),
                ];

                if (!empty($password)) {
                    $accountData['password'] = Hash::make($password);
                }

                DB::table('table_giangvien')->where('id', $accountId)->update($accountData);
            }

            $this->syncUserPermission($email, $role, $status, $accountId, $oldEmail);

            return true;
        });
    }

    /**
     * Delete staff record and remove/disable user permission in a DB transaction.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteStaff(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $staff = DB::table('table_center_phong_dt')->where('id', $id)->first();
            
            if ($staff) {
                DB::table('table_center_phong_dt_program')->where('phong_dt_id', $id)->delete();
                DB::table('table_center_phong_dt')->where('id', $id)->delete();

                if (!empty($staff->email)) {
                    $permission = DB::table('table_user_permissions')->where('email', $staff->email)->first();
                    DB::table('table_user_permissions')->where('email', $staff->email)->update([
                        'is_active' => 0,
                        'updated_at' => now(),
                    ]);

                    if ($permission && !empty($permission->id_gv)) {
                        DB::table('table_giangvien')->where('id', $permission->id_gv)->update([
                            'is_activated' => 0,
                            'updated_at' => now(),
                        ]);
                    }
                }
            }

            return true;
        });
    }

    /**
     * Synchronize staff user permission.
     *
     * @param string $email
     * @param string $role
     * @param bool $isActive
     *
     * @return void
     */
    private function syncUserPermission(
        string $email,
        string $role,
        bool $isActive,
        ?int $accountId = null,
        ?string $oldEmail = null
    ): void
    {
        if (empty($email)) {
            return;
        }

        $redirectRoute = CenterUserRoleConstants::getDefaultRoute($role);
        $sessionFlags = json_encode(CenterUserRoleConstants::getSessionFlags($role));

        $lookupEmail = $oldEmail ?: $email;
        $exists = DB::table('table_user_permissions')->where('email', $lookupEmail)->exists();

        if ($exists) {
            $permissionData = [
                'email' => $email,
                'login_role' => $role,
                'redirect_route' => $redirectRoute,
                'session_flags' => $sessionFlags,
                'is_active' => $isActive ? 1 : 0,
                'updated_at' => now(),
            ];
            if (null !== $accountId) {
                $permissionData['id_gv'] = $accountId;
            }

            DB::table('table_user_permissions')
                ->where('email', $lookupEmail)
                ->update($permissionData);
        } else {
            DB::table('table_user_permissions')->insert([
                'id_gv' => $accountId,
                'email' => $email,
                'login_role' => $role,
                'redirect_route' => $redirectRoute,
                'session_flags' => $sessionFlags,
                'is_active' => $isActive ? 1 : 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Split a Vietnamese full name into family/middle name and given name.
     *
     * @return array{0:string,1:string}
     */
    private function splitFullName(string $fullName): array
    {
        $fullName = trim($fullName);
        $parts = preg_split('/\s+/u', $fullName) ?: [];
        $givenName = (string)(array_pop($parts) ?: $fullName);
        $familyName = trim(implode(' ', $parts));

        return ['' !== $familyName ? $familyName : $givenName, $givenName];
    }
}
