<?php

namespace App\DTO\Zalo;

class ZaloConnectDTO
{
    public function __construct(
        public ?string $masv,
        public ?string $zaloId
    ) {}
}
