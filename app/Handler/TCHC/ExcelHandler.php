<?php

namespace App\Handler\TCHC;

use App\Entity\User;
use Illuminate\Support\Facades\Hash;
use App\Handler\BaseHandler;
use App\DTO\TCHC\UserExcelDTO;

class ExcelHandler extends BaseHandler
{
    public function createUser(UserExcelDTO $dto)
    {
        return User::query()->create([
            'email' => $dto->email,
            'lastname' => $dto->lastname,
            'firstname' => $dto->firstname,
            'level' => $dto->level,
            'password' => Hash::make('123456'),
        ]);
    }
}
