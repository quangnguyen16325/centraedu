<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\StudentAcademicHandler;

class StudentAcademicController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(StudentAcademicHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    /**
     * Get student grades (Kết quả học tập)
     */
    public function getDiem($masv)
    {
        $ttSv = $this->handler->getStudentInfo($masv);

        if (!$ttSv) {
            return response()->json(['error' => 'Không tìm thấy sinh viên'], 404);
        }

        $namhh = $this->handler->getCurrentAcademicYear();

        $processedGrades = $this->handler->getProcessedStudentGrades($masv);
        $diem = $processedGrades['diem'];
        $n = $processedGrades['nam_hocky_list'];

        $hocvu = $this->handler->getStudentHocVu($masv)->toArray();

        $diemkhac = $this->handler->getSpecialGrades($masv);

        return view('ctsv.sinhvien.partials.grades', compact('ttSv', 'diem', 'diemkhac', 'hocvu', 'namhh', 'n'));
    }

    /**
     * Get student progress (Tiến độ học tập)
     */
    public function getTienDo($masv)
    {
        $ttSv = $this->handler->getStudentInfo($masv);

        if (!$ttSv) {
            return response()->json(['error' => 'Không tìm thấy sinh viên'], 404);
        }

        // Get academic results summary
        $hocvu = $this->handler->getStudentHocVu($masv);

        $progressStats = $this->handler->getStudentProgressStats($hocvu);
        $totalCreditsCompleted = $progressStats['totalCreditsCompleted'];
        $totalSemestersCompleted = $progressStats['totalSemestersCompleted'];
        $latestGPA = $progressStats['latestGPA'];
        $latestRank = $progressStats['latestRank'];

        return view('ctsv.sinhvien.partials.progress', compact('ttSv', 'hocvu', 'totalCreditsCompleted', 'totalSemestersCompleted', 'latestGPA', 'latestRank'));
    }

    /**
     * Get tuition history (Lịch sử học phí)
     */
    public function getHocPhi($masv)
    {
        $ttSv = $this->handler->getStudentInfo($masv);

        if (!$ttSv) {
            return response()->json(['error' => 'Không tìm thấy sinh viên'], 404);
        }

        $nhHienhanh = $this->handler->getCurrentAcademicYear();

        $hoadonlist = $this->handler->getStudentTuitionHistory($masv);

        $khoiluong = $this->handler->getCreditsSummary($masv);

        return view('ctsv.sinhvien.partials.tuition', compact('ttSv', 'khoiluong', 'nhHienhanh', 'hoadonlist'));
    }

    /**
     * Get certificates (Chứng chỉ)
     */
    public function getChungChi($masv)
    {
        $ttSv = $this->handler->getStudentInfo($masv);

        if (!$ttSv) {
            return response()->json(['error' => 'Không tìm thấy sinh viên'], 404);
        }

        $chungchi = $this->handler->getCertificates($masv);

        return view('ctsv.sinhvien.partials.certificates', compact('ttSv', 'chungchi'));
    }
}
