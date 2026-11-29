<?php

namespace App\DTO\GV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class ProjectManagementDTO extends BaseDTO
{
    public function __construct(
        public ?int $id = null,
        public ?string $topicName = null,
        public ?string $description = null,
        public ?string $expectedResults = null,
        public ?string $groupName = null,
        public ?string $note = null,
        public ?bool $isApproved = null,
        public ?string $mentorNote = null,
        public $file = null
    ) {}

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            id: (int)$request->input('id'),
            topicName: $request->input('tendetai'),
            description: $request->input('dinhhuong'),
            expectedResults: $request->input('ketquadukien'),
            groupName: $request->input('nhom'),
            note: $request->input('ghichu'),
            isApproved: $request->has('approve'),
            mentorNote: $request->input('ghichu_gv'),
            file: $request->file('Attachment')
        );
    }
}
