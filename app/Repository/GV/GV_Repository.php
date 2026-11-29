<?php

namespace App\Repository\GV;

use App\Entity\GV;
use App\Repository\BaseReadRepository;

class GV_Repository extends BaseReadRepository implements GV_RepositoryInterface
{
    public function __construct()
    {
        $this->setModel();
    }

    public function getModel()
    {
        return GV::class;
    }
}
