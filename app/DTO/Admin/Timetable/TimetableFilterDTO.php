<?php

namespace App\DTO\Admin\Timetable;

use App\DTO\BaseDTO;

class TimetableFilterDTO extends BaseDTO
{
    public function __construct(
        public ?int $namhoc = null,
        public ?int $hocky = null,
        public ?string $thu = null,
        public ?string $giangvien = null,
        public ?string $hocphan = null,
        public ?string $sapxep = null,
        public ?int $hocphanId = null,
        public ?string $khoa = null,
        public ?string $nmn = null,
        public ?string $lhp_id = null,
        public ?string $loai = null
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            namhoc: $request->input('namhoc') ? (int) $request->input('namhoc') : null,
            hocky: $request->input('hocky') ? (int) $request->input('hocky') : null,
            thu: $request->input('thu'),
            giangvien: $request->input('giangvien'),
            hocphan: $request->input('hocphan'),
            sapxep: $request->input('sapxep'),
            hocphanId: $request->input('hocphanId') ? (int) $request->input('hocphanId') : null,
            khoa: $request->input('khoa'),
            nmn: $request->input('nmn'),
            lhp_id: $request->input('lhp_id'),
            loai: $request->input('loai')
        );
    }
}
