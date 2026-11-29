<?php

namespace App\Repository;

abstract class BaseReadRepository extends BaseRepository
{
    public function create($attributes = [])
    {
        return [];
    }

    public function update($id, $attributes = [])
    {
        return [];
    }

    public function delete($id)
    {
        return [];
    }
}
