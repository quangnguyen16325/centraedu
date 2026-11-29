<?php

namespace App\DTO\Admin\CMS;

use Illuminate\Http\Request;

class CmsDTO
{
    public string $Title;
    public int $CategoryID;
    public int $Status;
    public string $Content;
    public ?string $CreatedDate;
    public ?string $UpdatedDate;
    public ?string $attachment;
    public bool $RemoveAttachment;

    public function __construct(
        string $Title,
        int $CategoryID,
        int $Status,
        string $Content,
        ?string $CreatedDate,
        ?string $UpdatedDate,
        ?string $attachment,
        bool $RemoveAttachment
    ) {
        $this->Title = $Title;
        $this->CategoryID = $CategoryID;
        $this->Status = $Status;
        $this->Content = $Content;
        $this->CreatedDate = $CreatedDate;
        $this->UpdatedDate = $UpdatedDate;
        $this->attachment = $attachment;
        $this->RemoveAttachment = $RemoveAttachment;
    }

    public static function fromRequest(Request $request, ?string $attachment = null, ...$args): self
    {
        return new self(
            $request->input('Title', ''),
            (int) $request->input('CategoryID', 0),
            (int) $request->input('Status', 0),
            $request->input('Content', ''),
            $request->input('CreatedDate'),
            $request->input('UpdatedDate'),
            $attachment ?? $request->input('attachment'),
            $request->has('RemoveAttachment')
        );
    }
}
