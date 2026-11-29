<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class StudentTemporaryResidenceDTO extends BaseDTO
{
    public $tamtru_id;
    public $sdtchuho;
    public $tenchuho;
    public $thoigianbatdau;
    public $tinhthanh_id;
    public $quanhuyen_id;
    public $xaphuong_id;
    public $sonha;
    public $thonto;

    public function __construct(array $data = [])
    {
        $this->tamtru_id = $data['tamtru_id'] ?? null;
        $this->sdtchuho = $data['sdtchuho'] ?? null;
        $this->tenchuho = $data['tenchuho'] ?? null;
        $this->thoigianbatdau = $data['thoigianbatdau'] ?? null;
        $this->tinhthanh_id = $data['tinhthanh_id'] ?? null;
        $this->quanhuyen_id = $data['quanhuyen_id'] ?? null;
        $this->xaphuong_id = $data['xaphuong_id'] ?? null;
        $this->sonha = $data['sonha'] ?? null;
        $this->thonto = $data['thonto'] ?? null;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self($request->all());
    }

    public function validate(): array
    {
        $errors = [];
        $phoneRegex = '/(84|0[3|5|7|8|9])+([0-9]{8})\b/';

        if (!preg_match($phoneRegex, $this->sdtchuho)) {
            $errors[] = 'SĐT chủ hộ không hợp lệ';
        }

        if (!$this->tenchuho) {
            $errors[] = 'Tên chủ hộ không hợp lệ';
        }

        if (!$this->thoigianbatdau) {
            $errors[] = 'Thời gian bắt đầu không được bỏ trống';
        }

        if (!$this->tinhthanh_id || !$this->quanhuyen_id || !$this->xaphuong_id || !$this->sonha || !$this->thonto) {
            $errors[] = 'Địa chỉ không hợp lệ';
        }

        return $errors;
    }
}
