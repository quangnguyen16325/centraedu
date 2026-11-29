<?php

namespace App\DTO\Admin\CourseRegistration;

use Illuminate\Http\Request;

class RegistrationSearchDTO
{
    public function __construct(
        public readonly array $khoaIds,
        public readonly ?int $hocphanId
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        $khoa = $request->input('khoa', []);
        if (is_string($khoa)) {
            $khoa = array_filter(explode(',', $khoa), function ($v) {
                return '' !== $v;
            });
        }

        return new self(
            khoaIds: array_map('intval', $khoa),
            hocphanId: $request->input('hocphan_id') ? (int)$request->input('hocphan_id') : null
        );
    }
}
