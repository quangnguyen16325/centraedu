<?php

namespace App\DTO\Canbo;

use Illuminate\Http\Request;

class StaffUpdateDTO
{
    public function __construct(
        public ?string $hodem,
        public ?string $ten,
        public ?string $username,
        public ?string $phone,
        public ?string $chucdanh,
        public ?string $scv,
        public ?string $scholar,
        public ?int $donvi
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            hodem: $request->input('hodem'),
            ten: $request->input('ten'),
            username: $request->input('username'),
            phone: $request->input('phone'),
            chucdanh: $request->input('chucdanh'),
            scv: $request->input('scv'),
            scholar: $request->input('scholar'),
            donvi: $request->input('donvi')
        );
    }

    public function toArray(): array
    {
        return [
            'hodem' => $this->hodem,
            'ten' => $this->ten,
            'username' => $this->username,
            'phone' => $this->phone,
            'chucdanh' => $this->chucdanh,
            'scv' => $this->scv,
            'scholar' => $this->scholar,
            'donvi' => $this->donvi,
        ];
    }
}
