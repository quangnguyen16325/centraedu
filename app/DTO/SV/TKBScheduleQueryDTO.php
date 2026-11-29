<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class TKBScheduleQueryDTO extends BaseDTO
{
    public $academicYearId;
    public $semester;
    public $tuan;
    public $thu;
    public $giangvien;
    public $hocphan;
    public $sapxep;

    public function __construct(
        $academicYearId = null,
        $semester = null,
        $tuan = null,
        $thu = null,
        $giangvien = null,
        $hocphan = null,
        $sapxep = null
    ) {
        $this->academicYearId = $academicYearId;
        $this->semester = $semester;
        $this->tuan = $tuan;
        $this->thu = $thu;
        $this->giangvien = $giangvien;
        $this->hocphan = $hocphan;
        $this->sapxep = $sapxep;
    }

    public static function fromRequest(Request $request, ...$args)
    {
        return new self(
            $request->input('namhoc'),
            $request->input('hocky'),
            $request->input('tuan'),
            $request->input('thu'),
            $request->input('giangvien'),
            $request->input('hocphan'),
            $request->input('sapxep')
        );
    }

    public function validate(): array
    {
        return []; // Basic query DTO, usually doesn't need strict validation unless required
    }
}
