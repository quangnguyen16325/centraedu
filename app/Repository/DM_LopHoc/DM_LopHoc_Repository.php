<?php

namespace App\Repository\DM_LopHoc;

use App\Entity\DM_LopHoc;
use App\Repository\BaseReadRepository;

class DM_LopHoc_Repository extends BaseReadRepository implements DM_LopHoc_RepositoryInterface
{
    public function __construct()
    {
        $this->setModel();
    }

    public function getModel()
    {
        return DM_LopHoc::class;
    }

    public function getLopHocOfGV($idGV)
    {
        exit();
        $lopHocs = $this->model->where('gv_id', $idGV)->get();

        return $lopHocs;
    }
}
