<?php

namespace App\Repository\SV;

use App\Entity\SV;
use App\Repository\BaseReadRepository;

class SV_Repository extends BaseReadRepository implements SV_RepositoryInterface
{
    public function __construct()
    {
    }

    public function getModel()
    {
        return SV::class;
    }

    public function findSVByIdOrMaSv($id, $with)
    {
        return is_numeric($id) ? $this->model->where('id', $id)->with($with)->first() : $this->model->where('MaSV', $id)->with($with)->first();
    }
}
