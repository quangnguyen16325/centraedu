<?php

namespace App\DTO\Admin\Teacher;

use App\DTO\BaseDTO;

class UpdateTeacherDTO extends BaseDTO
{
    public $id;
    public $hodem;
    public $ten;
    public $donviId;
    public $isGv;
    public $isThinhGiang;
    public $phongbanId;
    public $doantheId;
    public $username;
    public $password;
    public $ngaysinh;
    public $phone;
    public $phoneCq;
    public $chucdanh;
    public $ngach;
    public $chucDoanthe;
    public $chucChinhquyen;
    public $email;
    public $avatarUrl;
    public $website;
    public $scv;
    public $scholar;
    public $fields;

    public function __construct(
        int $id,
        string $hodem,
        string $ten,
        string $username,
        string $phone,
        string $chucdanh,
        string $email,
        int $donviId,
        int $isGv = 1,
        int $isThinhGiang = 0,
        ?int $phongbanId = null,
        ?string $doantheId = null,
        ?string $password = null,
        ?string $ngaysinh = null,
        ?string $phoneCq = null,
        ?string $ngach = null,
        ?string $chucDoanthe = null,
        ?string $chucChinhquyen = null,
        ?string $avatarUrl = null,
        ?string $website = null,
        ?string $scv = null,
        ?string $scholar = null,
        ?string $fields = null
    ) {
        $this->id = $id;
        $this->hodem = $hodem;
        $this->ten = $ten;
        $this->username = $username;
        $this->phone = $phone;
        $this->chucdanh = $chucdanh;
        $this->email = $email;
        $this->donviId = $donviId;
        $this->isGv = $isGv;
        $this->isThinhGiang = $isThinhGiang;
        $this->phongbanId = $phongbanId;
        $this->doantheId = $doantheId;
        $this->password = $password;
        $this->ngaysinh = $ngaysinh;
        $this->phoneCq = $phoneCq;
        $this->ngach = $ngach;
        $this->chucDoanthe = $chucDoanthe;
        $this->chucChinhquyen = $chucChinhquyen;
        $this->avatarUrl = $avatarUrl;
        $this->website = $website;
        $this->scv = $scv;
        $this->scholar = $scholar;
        $this->fields = $fields;
    }

    /**
     * Convert DTO to array for database update
     */
    public function toArray(): array
    {
        $data = [
            'hodem' => $this->hodem,
            'ten' => $this->ten,
            'username' => $this->username,
            'phone' => $this->phone,
            'chucdanh' => $this->chucdanh,
            'email' => $this->email,
            'donvi_id' => $this->donviId,
            'is_gv' => $this->isGv,
            'is_thinh_giang' => $this->isThinhGiang,
            'phongban_id' => $this->phongbanId,
            'doanthe_id' => $this->doantheId,
            'ngaysinh' => $this->ngaysinh,
            'phone_cq' => $this->phoneCq,
            'ngach' => $this->ngach,
            'chuc_doanthe' => $this->chucDoanthe,
            'chuc_chinhquyen' => $this->chucChinhquyen,
            'avatar_url' => $this->avatarUrl,
            'website' => $this->website,
            'scv' => $this->scv,
            'scholar' => $this->scholar,
            'fields' => $this->fields,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        return $data;
    }

    /**
     * Validate DTO data
     */
    public function validate(): array
    {
        $errors = [];

        if ($this->id <= 0) {
            $errors['id'] = 'ID không hợp lệ';
        }

        if (empty($this->hodem)) {
            $errors['hodem'] = 'Họ đệm không được để trống';
        }

        if (empty($this->ten)) {
            $errors['ten'] = 'Tên không được để trống';
        }

        if (empty($this->username)) {
            $errors['username'] = 'Username không được để trống';
        }

        if (empty($this->email) || !filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không hợp lệ';
        }

        if (empty($this->phone)) {
            $errors['phone'] = 'Số điện thoại không được để trống';
        }

        if ($this->donviId <= 0) {
            $errors['donvi_id'] = 'Đơn vị không hợp lệ';
        }

        return $errors;
    }
}
