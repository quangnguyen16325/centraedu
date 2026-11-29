<?php

namespace App\DTO\Admin\Graduation;

use App\DTO\BaseDTO;

class CertificateUpdateDTO extends BaseDTO
{
    public function __construct(
        public string $masv,
        public int $loai,
        public string $thongtin
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            masv: $request->input('masv'),
            loai: (int) $request->input('loai'),
            thongtin: $request->input('thongtin', '')
        );
    }
}
