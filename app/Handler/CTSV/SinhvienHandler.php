<?php

namespace App\Handler\CTSV;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;

class SinhvienHandler extends BaseHandler
{
    /**
     * Get all students with contact info (optimized join)
     */
    public function getAllStudentsWithContact(): array
    {
        return DB::select('
            SELECT s.masv, s.hodem, s.ten, s.ngaysinh, sh.tenlop, s.email, s.gioitinh, sc.dienthoai
            FROM table_sinhvien s
            JOIN table_lopsh sh ON sh.id = s.lopsh_id
            LEFT JOIN table_sinhvien_chitiet sc ON sc.masv = s.masv
            WHERE (s.type != 2 AND s.type != 5 AND s.type != 4 AND s.type != 6) 
              AND s.lopsh_id != 0
        ');
    }
}
