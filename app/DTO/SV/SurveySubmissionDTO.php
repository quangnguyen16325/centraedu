<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class SurveySubmissionDTO extends BaseDTO
{
    public $mau_id;
    public $traloi;
    public $tuluan;

    public function __construct(array $data = [])
    {
        $this->mau_id = $data['mau_id'] ?? null;
        $this->traloi = $data['traloi'] ?? [];
        $this->tuluan = $data['tuluan'] ?? [];
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self([
            'mau_id' => $request->input('mau_id'),
            'traloi' => $request->input('traloi', []),
            'tuluan' => $request->input('tuluan', []),
        ]);
    }

    public function validate(): array
    {
        $errors = [];

        if (!$this->mau_id) {
            $errors[] = 'Mẫu khảo sát không hợp lệ';
        }

        if (empty($this->traloi)) {
            $errors[] = 'Vui lòng điền đầy đủ thông tin trắc nghiệm';
        }

        return $errors;
    }
}
