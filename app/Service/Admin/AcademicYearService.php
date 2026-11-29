<?php

namespace App\Service\Admin;


use App\Helpers\CacheHelper;
use Illuminate\Support\Facades\Storage;

class AcademicYearService
{
    /**
     * Get all academic years from cache
     */
    public function getAllAcademicYears(): array
    {
        $content = CacheHelper::getRaw('config/namhoc.json');

        return json_decode($content, true) ?? [];
    }

    /**
     * Get current academic year from cache
     */
    public function getCurrentAcademicYear(): ?object
    {
        $content = CacheHelper::getRaw('config/namhh.json');

        return json_decode($content);
    }

    /**
     * Get current registration semester from cache
     */
    public function getCurrentRegistrationSemester(): ?object
    {
        $content = CacheHelper::getRaw('config/nh_hienhanh_dangky.json');

        return json_decode($content);
    }
}
