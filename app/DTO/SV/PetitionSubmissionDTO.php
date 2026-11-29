<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class PetitionSubmissionDTO extends BaseDTO
{
    public $maudon_id;
    public $traloi;
    public $taptin;

    public function __construct(array $data = [])
    {
        $this->maudon_id = $data['maudon_id'] ?? null;
        $this->traloi = $data['traloi'] ?? [];
        $this->taptin = $data['taptin'] ?? [];
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self([
            'maudon_id' => $request->route('maudonId'),
            'traloi' => $request->input('traloi', []),
            'taptin' => $request->file('taptin', []),
        ]);
    }

    public function validate(): array
    {
        $errors = [];

        if (!$this->maudon_id) {
            $errors[] = 'Mẫu đơn không hợp lệ';
        }

        if (empty($this->traloi) && empty($this->taptin)) {
            $errors[] = 'Vui lòng cung cấp đầy đủ thông tin';
        }

        // Additional validation for file types and sizes can be added here
        if (!empty($this->taptin)) {
            foreach ($this->taptin as $file) {
                if ($file->getSize() > 10000000) {
                    $errors[] = 'Tập tin vượt quá dung lượng cho phép (10MB)';
                }
                if (!preg_match('/jpg|jpeg|png|pdf|doc|docx/', $file->extension())) {
                    $errors[] = 'Định dạng tập tin không hỗ trợ';
                }
            }
        }

        return $errors;
    }
}
