<?php

namespace App\Handler\CTSV;

use App\Entity\SV;

class DMSinhVienHandler
{
    /**
     * Get one student with user and homeroom class relations.
     *
     * @param mixed $id
     *
     * @return SV
     */
    public function getStudentById(mixed $id): SV
    {
        return SV::with('user', 'lopHoc')->findOrFail($id);
    }
}
