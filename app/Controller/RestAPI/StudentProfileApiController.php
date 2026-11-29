<?php

namespace App\Controller\RestAPI;

use App\Controller\Controller;
use App\Handler\RestAPI\StudentProfileApiHandler;

class StudentProfileApiController extends Controller
{
    protected $handler;

    public function __construct(StudentProfileApiHandler $handler)
    {
        $this->handler = $handler;
    }

    public function getGpa($masv)
    {
        $hocvu = $this->handler->getLatestAcademicRecord($masv);

        if ($hocvu) {
            return response()->json([
                'gpa' => $hocvu->diemTB4,
                'tinchi' => $hocvu->soTCTL,
            ]);
        }

        return response()->json([
            'gpa' => 'N/A',
            'tinchi' => 'N/A',
        ]);
    }

    public function getHocPhi($masv)
    {
        // Get current semester
        $nhHienhanh = $this->handler->getCurrentSemester();

        if (!$nhHienhanh) {
            return response()->json(['status' => 'Không xác định', 'class' => 'label-default']);
        }

        $status = $this->handler->getTuitionStatus($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));

        return response()->json($status);
    }

    public function getGvcn($masv)
    {
        $data = $this->handler->getStudentWithClassAndAdvisor($masv);

        if (!$data) {
            return response()->json(['name' => 'Không tìm thấy SV']);
        }

        $sv = $data['sv'];
        $lop = $data['lop'];
        $gv = $data['gv'];

        if (!$lop) {
            return response()->json(['name' => 'Chưa có lớp SH']);
        }

        if (!$gv) {
            return response()->json(['name' => 'Chưa có GVCN']);
        }

        return response()->json([
            'name' => $gv->hodem . ' ' . $gv->ten,
            'phone' => $gv->phone,
            'email' => $gv->email,
        ]);
    }

    /**
     * Get all student profile details in one call
     * Combines GPA, Tuition, and Advisor data
     */
    public function getDetail($masv)
    {
        $result = [
            'gpa' => null,
            'tinchi' => null,
            'hocphi' => null,
            'gvcn' => null,
        ];

        // 1. Get GPA & Credits
        $hocvu = $this->handler->getLatestAcademicRecord($masv);

        if ($hocvu) {
            $result['gpa'] = [
                'gpa' => $hocvu->diemTB4,
                'tinchi' => $hocvu->soTCTL,
            ];
        } else {
            $result['gpa'] = [
                'gpa' => 'N/A',
                'tinchi' => 'N/A',
            ];
        }

        // 2. Get Tuition Status
        $nhHienhanh = $this->handler->getCurrentSemester();

        if ($nhHienhanh) {
            $result['hocphi'] = $this->handler->getTuitionStatus($masv, ($nhHienhanh->id ?? null), ($nhHienhanh->hocky ?? null));
        } else {
            $result['hocphi'] = ['status' => 'Không xác định', 'class' => 'label-default'];
        }

        // 3. Get Advisor
        $data = $this->handler->getStudentWithClassAndAdvisor($masv);

        if ($data) {
            $lop = $data['lop'];
            $gv = $data['gv'];

            if ($lop) {
                if ($gv) {
                    $result['gvcn'] = [
                        'name' => $gv->hodem . ' ' . $gv->ten,
                        'phone' => $gv->phone,
                        'email' => $gv->email,
                    ];
                } else {
                    $result['gvcn'] = ['name' => 'Chưa có GVCN'];
                }
            } else {
                $result['gvcn'] = ['name' => 'Chưa có lớp SH'];
            }
        } else {
            $result['gvcn'] = ['name' => 'Không tìm thấy SV'];
        }

        return response()->json($result);
    }
}
