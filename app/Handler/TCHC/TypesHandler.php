<?php

namespace App\Handler\TCHC;

use App\Entity\LoaiCongVan;
use App\DTO\TCHC\MetadataDTO;

class TypesHandler
{
    /**
     * Get all types
     */
    public function getAll()
    {
        return LoaiCongVan::query()->where('id', '>', 0)->get();
    }

    /**
     * Create a new type
     */
    public function create(MetadataDTO $dto)
    {
        $type = new LoaiCongVan();
        $type->name = $dto->name;
        $type->index = $dto->index;
        $type->save();

        return $type;
    }

    /**
     * Find type by ID
     */
    public function findById($id)
    {
        return LoaiCongVan::query()->find($id);
    }

    /**
     * Update type
     */
    public function update($id, MetadataDTO $dto)
    {
        $type = LoaiCongVan::query()->find($id);

        if ($type instanceof LoaiCongVan) {
            $type->name = $dto->name;
            $type->index = $dto->index;
            $type->save();
        }

        return $type;
    }

    /**
     * Delete type
     */
    public function delete($id)
    {
        return LoaiCongVan::destroy($id);
    }
}
