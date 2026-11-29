<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\InDiemHandler;
use App\DTO\Admin\Student\StudentScoreQueryDTO;
use Carbon\Carbon;

class InDiemController extends AbstractAdminController
{
    private $handler;

    public function __construct(InDiemHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getInDiem()
    {
        $email = session()->get('email');
        $emailadmin = session()->get('emailadmin');

        if (null == session()->get('emailadmin') && null == session()->get('emailctsv')) {
            return redirect()->to('/admincp');
        }

        $namhoc = $this->handler->getAllNamhoc();
        $nhHienhanh = clone $this->handler->getCurrentNamhoc();

        if (session()->get('hocky')) {
            if (isset($nhHienhanh)) { $nhHienhanh->hocky = session()->get('hocky'); }
        }

        if (session()->get('namhoc')) {
            if (isset($nhHienhanh)) { $nhHienhanh->id = session()->get('namhoc'); }
        }

        $nhHienhanh = $nhHienhanh ? ($nhHienhanh instanceof \Illuminate\Database\Eloquent\Model ? $nhHienhanh->toArray() : (array)$nhHienhanh) : [];

        return view('admincp.bangdiemsv.InDiemform', compact('namhoc', 'nhHienhanh'));
    }

    public function postInDiem(Request $req)
    {
        $dto = StudentScoreQueryDTO::fromRequest($req);

        if ($dto->fullHistory) {
            $diem = $this->handler->getStudentScores($dto->maSV, null, null, true);
            $tk = '';
        } elseif ($dto->academicYearOnly) {
            $diem = $this->handler->getStudentScores($dto->maSV, $dto->namhoc);
            $namhoc = $this->handler->findNamhocById($dto->namhoc);
            $tk = 'Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        } else {
            $diem = $this->handler->getStudentScores($dto->maSV, $dto->namhoc, $dto->hocky);

            $namhoc = $this->handler->findNamhocById($dto->namhoc);
            $tk = 'Học kỳ ' . $dto->hocky . ' Năm học ' . $namhoc->nambatdau . ' - ' . $namhoc->namketthuc;
        }

        $sinhvien = $this->handler->getStudentDetails($dto->maSV);

        $now = [];
        $now['year'] = Carbon::now()->year;
        $now['month'] = Carbon::now()->month;
        $now['day'] = Carbon::now()->day;

        return view('admincp.bangdiemsv.phieudiem', compact('diem', 'sinhvien', 'now', 'tk'));
    }
}
