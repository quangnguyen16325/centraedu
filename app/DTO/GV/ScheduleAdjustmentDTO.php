<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ScheduleAdjustmentDTO extends BaseDTO
{
    public $id;
    public $date;
    public $reason;
    public $period;
    public $room;
    public $email;
    public $subjectName;

    public function __construct(
        int $id = null,
        string $date = null,
        string $reason = null,
        string $period = null,
        $room = null,
        bool $email = false,
        string $subjectName = null
    ) {
        $this->id = $id;
        $this->date = $date;
        $this->reason = $reason;
        $this->period = $period;
        $this->room = $room;
        $this->email = $email;
        $this->subjectName = $subjectName;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            (int)$request->input('id'),
            $request->input('ngaybu') ?: $request->input('ngaybaonghi'),
            $request->input('lydo'),
            $request->input('tietdau'),
            $request->input('phong'),
            $request->input('email') === 'on',
            $request->input('tenhocphan')
        );
    }
}
