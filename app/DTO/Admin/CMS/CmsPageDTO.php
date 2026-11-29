<?php

namespace App\DTO\Admin\CMS;

use Illuminate\Http\Request;

class CmsPageDTO
{
    public string $title;
    public ?string $content;
    public bool $status;

    public function __construct(string $title, ?string $content, bool $status)
    {
        $this->title = $title;
        $this->content = $content;
        $this->status = $status;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->input('title', ''),
            $request->input('content', ''),
            $request->has('status') ? true : false
        );
    }
}
