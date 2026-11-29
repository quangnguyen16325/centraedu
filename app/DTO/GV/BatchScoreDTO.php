<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;

class BatchScoreDTO extends BaseDTO
{
    public $studentIdsString;
    public $scoresString;
    public $idlop;

    public function __construct(string $studentIdsString = null, string $scoresString = null, $idlop = null)
    {
        $this->studentIdsString = $studentIdsString;
        $this->scoresString = $scoresString;
        $this->idlop = $idlop;
    }

    public function validate(): array
    {
        $errors = [];
        if (empty($this->studentIdsString)) {
            $errors['studentIdsString'] = 'Danh sách mã sinh viên không được để trống';
        }
        if (empty($this->idlop)) {
            $errors['idlop'] = 'ID lớp không được để trống';
        }
        return $errors;
    }
}
