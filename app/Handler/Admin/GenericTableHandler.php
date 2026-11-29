<?php

namespace App\Handler\Admin;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Throwable;

class GenericTableHandler
{
    private const TABLE_WHITELIST = [
        'table_namhoc' => 'Năm học',
        'table_hocky' => 'Học kỳ',
        'table_namhoc_hocky' => 'Năm học - Học kỳ',
        'table_khoa' => 'Khoa',
        'table_nganh' => 'Ngành',
        'table_khoahoc' => 'Khóa học',
        'table_options' => 'Options hệ thống',
        'table_donvi' => 'Đơn vị',
        'table_donvi_phongban' => 'Phòng ban',
        'table_hocphan_loai' => 'Loại học phần',
        'table_lopsh_chucvu' => 'Chức vụ lớp SH',
        'table_lopsh_roles' => 'Roles lớp SH',
        'table_hocphi_dongia' => 'Đơn giá học phí',
        'table_hocphi_dongia_linhvuc' => 'Đơn giá theo lĩnh vực',
        'table_hocphi_dongia_pdf' => 'Đơn giá PDF',
        'table_hocphi_thoigiankhoa' => 'Thời gian khóa HP',
        'table_hocphi_miengiam' => 'Miễn giảm HP',
        'table_trongso' => 'Trọng số',
        'table_trongso_hp' => 'Trọng số học phần',
        'table_options_hocphi' => 'Options học phí',
        'table_khungchuongtrinh' => 'Khung chương trình',
        'table_khungchuongtrinh_htdaotao' => 'Hình thức đào tạo',
        'table_khungchuongtrinh_trinhdo' => 'Trình độ',
        'table_khungchuongtrinh_muctieu' => 'Mục tiêu CTĐT',
        'table_lichthi_hinhthuc' => 'Hình thức thi',
        'table_audit_trail' => 'Audit Trail',
        'table_static_provinces' => 'Tỉnh thành',
        'table_settings' => 'Settings',
        'table_user_permissions' => 'Phân quyền người dùng',
        'table_giangvien_chucnang' => 'Chức năng giảng viên',
        'table_khaothi_khoanhapdiem' => 'Khóa nhập điểm',
        'khaosat_loai' => 'Loại khảo sát',
        'khaosat_mau' => 'Mẫu khảo sát',
        'khaosat_mautraloi' => 'Mẫu trả lời KS',
        'table_cms' => 'CMS (Tin tức)',
        'table_cms_page' => 'CMS Pages',
    ];

    private const TABLE_GROUPS = [
        'Danh mục hệ thống' => [
            'table_namhoc',
            'table_hocky',
            'table_namhoc_hocky',
            'table_khoa',
            'table_nganh',
            'table_khoahoc',
            'table_options',
        ],
        'Tổ chức' => [
            'table_donvi',
            'table_donvi_phongban',
            'table_hocphan_loai',
            'table_lopsh_chucvu',
            'table_lopsh_roles',
        ],
        'Học phí & Đơn giá' => [
            'table_hocphi_dongia',
            'table_hocphi_dongia_linhvuc',
            'table_hocphi_dongia_pdf',
            'table_hocphi_thoigiankhoa',
            'table_hocphi_miengiam',
            'table_trongso',
            'table_trongso_hp',
            'table_options_hocphi',
        ],
        'Chương trình ĐT' => [
            'table_khungchuongtrinh',
            'table_khungchuongtrinh_htdaotao',
            'table_khungchuongtrinh_trinhdo',
            'table_khungchuongtrinh_muctieu',
            'table_lichthi_hinhthuc',
        ],
        'Hệ thống' => [
            'table_audit_trail',
            'table_static_provinces',
            'table_settings',
            'table_user_permissions',
            'table_giangvien_chucnang',
            'table_khaothi_khoanhapdiem',
        ],
        'Khảo sát' => [
            'khaosat_loai',
            'khaosat_mau',
            'khaosat_mautraloi',
        ],
        'CMS' => [
            'table_cms',
            'table_cms_page',
        ],
    ];

    private const READONLY_TABLES = [
        'table_audit_trail',
        'table_static_provinces',
    ];

    /**
     * Check whether a table is whitelisted for browsing.
     *
     * @param string $table
     *
     * @return bool
     */
    public function isWhitelisted(string $table): bool
    {
        return isset(self::TABLE_WHITELIST[$table]);
    }

    /**
     * Check whether a table is read-only.
     *
     * @param string $table
     *
     * @return bool
     */
    public function isReadonly(string $table): bool
    {
        return in_array($table, self::READONLY_TABLES, true);
    }

    /**
     * Check whether a table exists in the database.
     *
     * @param string $table
     *
     * @return bool
     */
    public function tableExists(string $table): bool
    {
        return Schema::hasTable($table);
    }

    /**
     * Build grouped metadata and row counts for all whitelisted tables.
     *
     * @return array
     */
    public function getGroupedTableStats(): array
    {
        $groups = [];

        foreach (self::TABLE_GROUPS as $groupName => $tables) {
            $items = [];

            foreach ($tables as $tableName) {
                $label = self::TABLE_WHITELIST[$tableName] ?? $tableName;
                $count = null;
                $exists = Schema::hasTable($tableName);

                if ($exists) {
                    try {
                        $count = DB::table($tableName)->count();
                    } catch (Throwable $e) {
                        $count = '?';
                    }
                }

                $items[] = [
                    'name' => $tableName,
                    'label' => $label,
                    'count' => $count,
                    'exists' => $exists,
                ];
            }

            $groups[$groupName] = $items;
        }

        return $groups;
    }

    /**
     * Browse paginated records for a whitelisted table.
     *
     * @param string $table
     * @param string $search
     * @param int $perPage
     * @param array $appends
     *
     * @return array
     */
    public function browseTable(string $table, string $search, int $perPage, array $appends): array
    {
        $label = self::TABLE_WHITELIST[$table];
        $columns = Schema::getColumnListing($table);
        $readonly = $this->isReadonly($table);

        $query = DB::table($table);

        if ('' !== $search) {
            $query->where(function ($q) use ($columns, $search) {
                foreach ($columns as $col) {
                    $q->orWhere($col, 'LIKE', "%{$search}%");
                }
            });
        }

        $primaryKey = $columns[0] ?? 'id';
        $records = $query->orderByDesc($primaryKey)->paginate($perPage);
        $records->appends($appends);

        return compact('table', 'label', 'columns', 'records', 'search', 'primaryKey', 'readonly');
    }

    /**
     * Load a single record and table schema metadata.
     *
     * @param string $table
     * @param mixed $id
     *
     * @return array|null
     */
    public function getRecordFormData(string $table, $id): ?array
    {
        $label = self::TABLE_WHITELIST[$table];
        $columns = Schema::getColumnListing($table);
        $pk = $columns[0] ?? 'id';
        $record = DB::table($table)->where($pk, $id)->first();

        if (!$record) {
            return null;
        }

        return [
            'table' => $table,
            'label' => $label,
            'columns' => $columns,
            'record' => $record,
            'pk' => $pk,
            'readonly' => $this->isReadonly($table),
        ];
    }

    /**
     * Load schema metadata for creating a record.
     *
     * @param string $table
     *
     * @return array
     */
    public function getCreateFormData(string $table): array
    {
        $columns = Schema::getColumnListing($table);

        return [
            'table' => $table,
            'label' => self::TABLE_WHITELIST[$table],
            'columns' => $columns,
            'record' => null,
            'pk' => $columns[0] ?? 'id',
            'mode' => 'create',
            'readonly' => false,
        ];
    }

    /**
     * Insert a new record into a whitelisted writable table.
     *
     * @param string $table
     * @param array $input
     *
     * @return void
     */
    public function insertRecord(string $table, array $input): void
    {
        $columns = Schema::getColumnListing($table);
        $pk = $columns[0] ?? 'id';
        $data = [];

        foreach ($columns as $col) {
            if ($col === $pk && '' === ($input[$col] ?? null)) {
                continue;
            }

            if (array_key_exists($col, $input)) {
                $data[$col] = $input[$col];
            }
        }

        DB::table($table)->insert($data);
    }

    /**
     * Update an existing record in a whitelisted writable table.
     *
     * @param string $table
     * @param mixed $id
     * @param array $input
     *
     * @return void
     */
    public function updateRecord(string $table, $id, array $input): void
    {
        $columns = Schema::getColumnListing($table);
        $pk = $columns[0] ?? 'id';
        $data = [];

        foreach ($columns as $col) {
            if ($col === $pk) {
                continue;
            }

            if (array_key_exists($col, $input)) {
                $data[$col] = $input[$col];
            }
        }

        DB::table($table)->where($pk, $id)->update($data);
    }

    /**
     * Delete a record from a whitelisted writable table.
     *
     * @param string $table
     * @param mixed $id
     *
     * @return void
     */
    public function deleteRecord(string $table, $id): void
    {
        $columns = Schema::getColumnListing($table);
        $pk = $columns[0] ?? 'id';

        DB::table($table)->where($pk, $id)->delete();
    }
}
