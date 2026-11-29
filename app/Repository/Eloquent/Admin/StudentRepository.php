<?php

namespace App\Repository\Eloquent\Admin;

use App\Repository\Contracts\Admin\StudentRepositoryInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentRepository implements StudentRepositoryInterface
{
    /**
     * Get all students with basic info
     */
    public function getAllStudents(): Collection
    {
        return DB::table('table_sinhvien')
            ->select('email', 'masv', 'khoahoc_id', 'nganh_id', 'hodem', 'ten')
            ->get();
    }

    /**
     * Get students with detailed information
     */
    public function getStudentsWithDetails(): Collection
    {
        return DB::table('table_sinhvien')
            ->select('email', 'masv', 'khoahoc_id', 'nganh_id', 'hodem', 'ten', 'lopsh_id', 'dienthoai', 'dienthoaigiadinh')
            ->get();
    }

    /**
     * Get students with full information including parents
     */
    public function getStudentsFullInfo(): Collection
    {
        return DB::table('table_sinhvien')
            ->join('table_sinhvien_chitiet', 'table_sinhvien.masv', '=', 'table_sinhvien_chitiet.masv')
            ->join('table_lopsh', 'table_sinhvien.lopsh_id', '=', 'table_lopsh.id')
            ->join('table_nganh', 'table_sinhvien.nganh_id', '=', 'table_nganh.id')
            ->leftJoin('table_nganh as table_nganh_nested', 'table_nganh.id_chuyennganh', '=', 'table_nganh_nested.id')
            ->select([
                // Student info
                'table_sinhvien.masv',
                'table_sinhvien.hodem',
                'table_sinhvien.ten',
                'table_sinhvien.ngaysinh',
                'table_sinhvien.gioitinh',
                'table_sinhvien.email',
                // Student details
                'table_sinhvien_chitiet.dantoc',
                'table_sinhvien_chitiet.noisinh',
                'table_sinhvien_chitiet.tongiao',
                'table_sinhvien_chitiet.tinh_thanh',
                'table_sinhvien_chitiet.quan_huyen',
                'table_sinhvien_chitiet.xa_phuong',
                'table_sinhvien_chitiet.thon_to',
                'table_sinhvien_chitiet.dia_chi_lien_lac',
                'table_sinhvien_chitiet.email_khac',
                'table_sinhvien_chitiet.cmnd',
                'table_sinhvien_chitiet.ngaycap',
                'table_sinhvien_chitiet.noicap',
                'table_sinhvien_chitiet.cccd',
                'table_sinhvien_chitiet.cccd_ngaycap',
                'table_sinhvien_chitiet.cccd_noicap',
                // Parent info
                'table_sinhvien_chitiet.hotencha',
                'table_sinhvien_chitiet.namsinhcha',
                'table_sinhvien_chitiet.dantoc_cha',
                'table_sinhvien_chitiet.cmnd_cha',
                'table_sinhvien_chitiet.nghenghiep_cha',
                'table_sinhvien_chitiet.diachi_cha',
                'table_sinhvien_chitiet.email_cha',
                'table_sinhvien_chitiet.sdt_cha',
                'table_sinhvien_chitiet.hotenme',
                'table_sinhvien_chitiet.namsinhme',
                'table_sinhvien_chitiet.dantoc_me',
                'table_sinhvien_chitiet.cmnd_me',
                'table_sinhvien_chitiet.nghenghiep_me',
                'table_sinhvien_chitiet.diachi_me',
                'table_sinhvien_chitiet.email_me',
                'table_sinhvien_chitiet.sdt_me',
                // Contact info
                'table_sinhvien_chitiet.thanhphangiadinh',
                'table_sinhvien_chitiet.dienthoai',
                'table_sinhvien_chitiet.dienthoaigiadinh',
                'table_sinhvien_chitiet.avatar',
                'table_sinhvien_chitiet.facebook',
                'table_sinhvien_chitiet.zalo',
                'table_sinhvien_chitiet.ma_bhyt',
                'table_sinhvien_chitiet.sotaikhoan',
                'table_sinhvien_chitiet.nganhang',
                'table_sinhvien_chitiet.doanthe',
                'table_sinhvien_chitiet.ngayketnap',
                // Class info
                'table_lopsh.tenlop',
                'table_lopsh.khoaK',
                // Major info
                'table_nganh.tennganh as tenchuyennganh',
                'table_nganh_nested.tennganh as tennganh',
            ])
            ->get();
    }

    /**
     * Find student by student ID (masv)
     */
    public function findByMasv(string $masv): ?object
    {
        return DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->first();
    }

    /**
     * Find student by email
     */
    public function findByEmail(string $email): ?object
    {
        return DB::table('table_sinhvien')
            ->where('email', $email)
            ->first();
    }
}
