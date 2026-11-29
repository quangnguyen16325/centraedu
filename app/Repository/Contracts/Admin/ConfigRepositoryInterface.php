<?php

namespace App\Repository\Contracts\Admin;

use Illuminate\Support\Collection;

interface ConfigRepositoryInterface
{
    /**
     * Get all system options
     */
    public function getAllOptions(): Collection;

    /**
     * Get current semester information
     */
    public function getCurrentSemester(): ?object;

    /**
     * Get all academic years
     */
    public function getAllAcademicYears(): Collection;

    /**
     * Get all rooms
     */
    public function getAllRooms(): Collection;

    /**
     * Get current semester for registration
     */
    public function getCurrentRegistrationSemester(): ?object;
}
