<?php

namespace App\Handler\GV;

use App\Entity\Giangvien;
use App\Entity\User;
use App\Service\GiangvienService;

class LienheHandler
{
    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Get current teacher info by email
     */
    public function getGiangVienByEmail(string $email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Get teacher info by username
     */
    public function getGiangVienByUsername(string $username)
    {
        return $this->giangvienService->findByUsername($username);
    }

    /**
     * Get user level by username
     */
    public function getUserByUsername(string $username)
    {
        return User::query()->select('id', 'level')
            ->where('username', $username)
            ->first();
    }

    /**
     * Get full teacher contact list
     */
    public function getAllGiangVienContacts()
    {
        return Giangvien::query()->select('id', 'hodem', 'ten', 'phone', 'email', 'chucdanh')
            ->orderBy('chucdanh', 'desc')
            ->where('email', '<>', '')
            ->get()
            ->toArray();
    }
}
