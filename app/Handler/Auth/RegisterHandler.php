<?php

namespace App\Handler\Auth;

use App\Handler\BaseHandler;
use App\Entity\User;

class RegisterHandler extends BaseHandler
{
    public function createUser(array $data): User
    {
        return User::query()->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
        ]);
    }
}
