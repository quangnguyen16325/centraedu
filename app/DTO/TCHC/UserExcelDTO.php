<?php

namespace App\DTO\TCHC;

use Illuminate\Http\Request;

class UserExcelDTO
{
    public function __construct(
        public readonly string $email = '',
        public readonly string $lastname = '',
        public readonly string $firstname = '',
        public readonly int $level = 30
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            email: $data['email'] ?? '',
            lastname: $data['lastname'] ?? '',
            firstname: $data['firstname'] ?? '',
            level: (int)($data['level'] ?? 30)
        );
    }
}
