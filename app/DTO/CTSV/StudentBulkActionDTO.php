<?php

namespace App\DTO\CTSV;

use App\DTO\BaseDTO;

class StudentBulkActionDTO extends BaseDTO
{
    /**
     * @param string[] $studentIds Array of student IDs (masv)
     * @param string $action The action to perform (e.g., 'delete', 'update_status')
     * @param array $params Additional parameters for the action
     */
    public function __construct(
        public array $studentIds,
        public string $action,
        public array $params = []
    ) {}

    public static function fromRequest($request, ...$args): self
    {
        return new self(
            studentIds: $request->input('ids', []),
            action: $request->input('action', ''),
            params: $request->input('params', [])
        );
    }
}
