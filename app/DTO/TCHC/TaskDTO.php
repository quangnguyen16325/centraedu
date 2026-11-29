<?php

namespace App\DTO\TCHC;

use Illuminate\Http\Request;

class TaskDTO
{
    public function __construct(
        public readonly int $id_department = 0,
        public readonly int $id_user_to = 0,
        public readonly int $id_cong_van_den = 0,
        public readonly string $content = '',
        public readonly string $deadline = '',
        public readonly int $status = 0
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            id_department: (int)$request->input('id_department'),
            id_user_to: (int)$request->input('id_user_to'),
            id_cong_van_den: (int)$request->input('id_cong_van_den'),
            content: $request->input('content', ''),
            deadline: $request->input('deadline', ''),
            status: (int)$request->input('status', 0)
        );
    }

    public function toArray(): array
    {
        return [
            'id_department' => $this->id_department,
            'id_user_to' => $this->id_user_to,
            'id_cong_van_den' => $this->id_cong_van_den,
            'content' => $this->content,
            'deadline' => $this->deadline,
            'status' => $this->status,
        ];
    }
}
