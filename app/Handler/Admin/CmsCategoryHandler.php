<?php

namespace App\Handler\Admin;

use App\Entity\CmsCategories;
use App\DTO\Admin\CMS\CmsCategoryDTO;

class CmsCategoryHandler
{
    public function getAll()
    {
        return CmsCategories::withCount('posts')->get();
    }

    public function getById(int $id): ?CmsCategories
    {
        return CmsCategories::find($id);
    }

    public function create(CmsCategoryDTO $dto): CmsCategories
    {
        $cat = new CmsCategories();
        $cat->CategoryName = $dto->name;
        $cat->cSlug = $dto->slug;
        $cat->allowed_roles = $dto->allowed_roles;
        $cat->save();
        return $cat;
    }

    public function update(int $id, CmsCategoryDTO $dto): bool
    {
        $category = CmsCategories::findOrFail($id);
        $category->CategoryName = $dto->name;
        $category->cSlug = $dto->slug;
        $category->allowed_roles = $dto->allowed_roles;
        return $category->save();
    }

    public function delete(int $id): bool
    {
        $category = CmsCategories::findOrFail($id);
        return $category->delete();
    }
}
