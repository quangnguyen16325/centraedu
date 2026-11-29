<?php

namespace App\DTO\Admin\CMS;

use Illuminate\Http\Request;

class CmsCategoryDTO
{
    public string $name;
    public string $slug;
    public ?array $allowed_roles;

    public function __construct(string $name, string $slug, ?array $allowed_roles)
    {
        $this->name = $name;
        $this->slug = $slug;
        $this->allowed_roles = $allowed_roles;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->input('name'),
            $request->input('slug'),
            $request->input('allowed_roles', [])
        );
    }
}
