<?php

namespace App\DTO\Admin\ClassManagement;

use Illuminate\Http\Request;

class ClassCreationDTO
{
    public string $tenlop;
    public int $giangvien;
    public ?string $email;
    public int $khoahoc;
    public int $namhoc;

    public function __construct(
        string $tenlop,
        int $giangvien,
        ?string $email,
        int $khoahoc,
        int $namhoc
    ) {
        $this->tenlop = $tenlop;
        $this->giangvien = $giangvien;
        $this->email = $email;
        $this->khoahoc = $khoahoc;
        $this->namhoc = $namhoc;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->tenlop ?? '',
            (int)$request->giangvien,
            $request->email,
            (int)$request->khoahoc,
            (int)$request->namhoc
        );
    }
}
