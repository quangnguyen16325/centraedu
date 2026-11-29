<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\DTO\Admin\Teacher\TeacherTaskDTO;
use Illuminate\Support\Facades\DB;

/**
 * GiangvienHandler - Handles teacher role/function (chucnang) operations
 *
 * Note: Teacher CRUD operations are handled by Admin\Teacher\TeacherHandler.
 * This handler only manages chucnang (nhiệm vụ) functionality.
 */
class GiangvienHandler extends BaseHandler
{
    /**
     * Get all department functions list
     */
    public function getChucNangList(): array
    {
        return []; // View only needs no data from handler
    }

    /**
     * Get teachers by department slug for chucnang view
     */
    public function getChucNangPhong(string $slug): array
    {
        $phongban = DB::table('table_donvi_phongban')
            ->where('slug', $slug)
            ->first();

        if (!$phongban) {
            throw new \Exception('Không tìm thấy phòng ban');
        }

        $bonusDoanthe = '';
        $bonusPhongban = '';

        if ($phongban->duplicate) {
            $bonusDoanthe = " AND doanthe_id LIKE '," . $phongban->id . ",%'";
        } else {
            $bonusPhongban = ' AND phongban_id = ' . (int)$phongban->id;
        }

        $teachers = DB::select(
            "SELECT * FROM table_giangvien WHERE 1=1 {$bonusDoanthe} {$bonusPhongban} AND donvi_id = 3 ORDER BY chucdanh = 'PGS.TS' DESC, chucdanh = 'TS' DESC, chucdanh = 'ThS' DESC"
        );

        return [
            'teachers' => $teachers,
            'slug' => $slug,
        ];
    }

    /**
     * Create a new chucnang record for a teacher
     */
    public function createChucNang(TeacherTaskDTO $dto): void
    {
        $now = gmdate('Y-m-d H:i:s');

        DB::table('table_giangvien_chucnang')->insert([
            'id_gv' => $dto->id_gv,
            'chucnangquanly' => $dto->chucnangquanly,
            'chucnanggiangday' => $dto->chucnanggiangday,
            'chucnangnghiencuukhoahoc' => $dto->chucnangnghiencuukhoahoc,
            'chucnangphucvucongdong' => $dto->chucnangphucvucongdong,
            'dateUpdated' => $now,
        ]);
    }

    /**
     * Update a chucnang record for a teacher
     */
    public function updateChucNang(TeacherTaskDTO $dto): void
    {
        $now = gmdate('Y-m-d H:i:s');

        DB::table('table_giangvien_chucnang')
            ->where('id_gv', $dto->id_gv)
            ->update([
                'chucnangquanly' => $dto->chucnangquanly,
                'chucnanggiangday' => $dto->chucnanggiangday,
                'chucnangnghiencuukhoahoc' => $dto->chucnangnghiencuukhoahoc,
                'chucnangphucvucongdong' => $dto->chucnangphucvucongdong,
                'dateUpdated' => $now,
            ]);
    }
}
