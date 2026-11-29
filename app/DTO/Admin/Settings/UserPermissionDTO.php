<?php

namespace App\DTO\Admin\Settings;

use Illuminate\Http\Request;

class UserPermissionDTO
{
    public string $email;
    public ?int $id_gv;
    public string $login_role;
    public string $redirect_route;
    public bool $is_active;
    public array $flags;

    public function __construct(
        string $email,
        ?int $id_gv,
        string $login_role,
        string $redirect_route,
        bool $is_active,
        array $flags
    ) {
        $this->email = $email;
        $this->id_gv = $id_gv;
        $this->login_role = $login_role;
        $this->redirect_route = $redirect_route;
        $this->is_active = $is_active;
        $this->flags = $flags;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self(
            $request->input('email', ''),
            $request->input('id_gv'),
            $request->input('login_role', ''),
            $request->input('redirect_route', ''),
            $request->has('is_active'),
            $request->input('flags', [])
        );
    }
}
