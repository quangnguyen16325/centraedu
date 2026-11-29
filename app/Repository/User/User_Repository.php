<?php

namespace App\Repository\User;

use App\Entity\User;
use App\Repository\BaseReadRepository;
use Illuminate\Support\Str;

class User_Repository extends BaseReadRepository implements User_RepositoryInterface
{
    public function getModel()
    {
        return User::class;
    }

    public function search($withRelation = [], $orderBy = '', $withCount = [], $search = '')
    {
        $search = Str::slug($search, ' ');
        $query = $this->model->with($withRelation)->withCount($withCount);

        if (!empty($orderBy)) {
            $query->orderByRaw($orderBy);
        }

        if (!empty($search)) {
            $query->where('HoTenKhongDau', 'like', "%{$search}%");
        }

        return $query->paginate(20);
    }
}
