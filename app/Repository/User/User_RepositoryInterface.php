<?php

namespace App\Repository\User;

use App\Repository\RepositoryInterface;

interface User_RepositoryInterface extends RepositoryInterface
{
    public function search($withRelation = [], $orderBy = '', $withCount = [], $search = '');
}
