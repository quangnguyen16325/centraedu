<?php

namespace App\DTO\SV;

use App\DTO\BaseDTO;
use Illuminate\Http\Request;

class StudentProfileUpdateDTO extends BaseDTO
{
    public $cccd;
    public $cccd_ngaycap;
    public $cccd_noicap;
    public $email_khac;
    public $dienthoai;
    public $zalo;
    public $facebook;
    public $doanthe;
    public $ngayketnap;
    public $tongiao;
    public $hotencha;
    public $namsinhcha;
    public $dantoc_cha;
    public $cmnd_cha;
    public $nghenghiep_cha;
    public $diachi_cha;
    public $email_cha;
    public $sdt_cha;
    public $hotenme;
    public $namsinhme;
    public $dantoc_me;
    public $cmnd_me;
    public $nghenghiep_me;
    public $diachi_me;
    public $email_me;
    public $sdt_me;
    public $thanhphangiadinh;

    public function __construct(array $data = [])
    {
        $this->cccd = $data['cccd'] ?? null;
        $this->cccd_ngaycap = $data['cccd_ngaycap'] ?? null;
        $this->cccd_noicap = $data['cccd_noicap'] ?? null;
        $this->email_khac = $data['email_khac'] ?? null;
        $this->dienthoai = $data['dienthoai'] ?? null;
        $this->zalo = $data['zalo'] ?? null;
        $this->facebook = $data['facebook'] ?? null;
        $this->doanthe = $data['doanthe'] ?? null;
        $this->ngayketnap = $data['ngayketnap'] ?? null;
        $this->tongiao = $data['tongiao'] ?? null;
        $this->hotencha = $data['hotencha'] ?? null;
        $this->namsinhcha = $data['namsinhcha'] ?? null;
        $this->dantoc_cha = $data['dantoc_cha'] ?? null;
        $this->cmnd_cha = $data['cmnd_cha'] ?? null;
        $this->nghenghiep_cha = $data['nghenghiep_cha'] ?? null;
        $this->diachi_cha = $data['diachi_cha'] ?? null;
        $this->email_cha = $data['email_cha'] ?? null;
        $this->sdt_cha = $data['sdt_cha'] ?? null;
        $this->hotenme = $data['hotenme'] ?? null;
        $this->namsinhme = $data['namsinhme'] ?? null;
        $this->dantoc_me = $data['dantoc_me'] ?? null;
        $this->cmnd_me = $data['cmnd_me'] ?? null;
        $this->nghenghiep_me = $data['nghenghiep_me'] ?? null;
        $this->diachi_me = $data['diachi_me'] ?? null;
        $this->email_me = $data['email_me'] ?? null;
        $this->sdt_me = $data['sdt_me'] ?? null;
        $this->thanhphangiadinh = $data['thanhphangiadinh'] ?? null;
    }

    public static function fromRequest(Request $request, ...$args): self
    {
        return new self($request->all());
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        // Ensure thanhphangiadinh is a string if it's an array for database insertion
        if (is_array($this->thanhphangiadinh)) {
            $data['thanhphangiadinh'] = implode('|', $this->thanhphangiadinh);
        }
        return $data;
    }
}
