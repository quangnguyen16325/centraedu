<?php

namespace App\Handler\TCHC;

use App\Entity\NoiBanHanh;
use App\DTO\TCHC\MetadataDTO;

class BasesHandler
{
    /**
     * Get all bases
     */
    public function getAll()
    {
        return NoiBanHanh::all();
    }

    /**
     * Create a new base
     */
    public function create(MetadataDTO $dto)
    {
        $base = new NoiBanHanh();
        $base->name = $dto->name;
        $base->index = $dto->index;
        $base->save();

        return $base;
    }

    /**
     * Find base by ID
     */
    public function findById($id)
    {
        return NoiBanHanh::query()->find($id);
    }

    /**
     * Update base
     */
    public function update($id, MetadataDTO $dto)
    {
        $base = NoiBanHanh::query()->find($id);

        if ($base instanceof NoiBanHanh) {
            $base->name = $dto->name;
            $base->index = $dto->index;
            $base->save();
        }

        return $base;
    }

    /**
     * Delete base
     */
    public function delete($id)
    {
        return NoiBanHanh::destroy($id);
    }
}
