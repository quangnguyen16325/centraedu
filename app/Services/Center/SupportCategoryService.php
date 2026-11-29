<?php

namespace App\Services\Center;

use App\Constants\SupportRequestConstants;
use App\Repository\Center\SupportCategoryRepository;
use Illuminate\Validation\ValidationException;

class SupportCategoryService
{
    public function __construct(
        private readonly SupportCategoryRepository $repository
    ) {
    }

    /**
     * Read enabled categories while preserving the default before configuration.
     *
     * @return array
     */
    public function enabledCategories(): array
    {
        $stored = $this->repository->getEnabledCategories();
        $keys = null === $stored ? null : json_decode($stored, true);

        return is_array($keys)
            ? array_intersect_key(SupportRequestConstants::CATEGORIES, array_flip(array_filter($keys, 'is_string')))
            : SupportRequestConstants::CATEGORIES;
    }

    /**
     * Reject a category disabled after the creation form was opened.
     *
     * @param string|null $category
     *
     * @return void
     */
    public function assertEnabled(?string $category): void
    {
        if (null !== $category && '' !== $category && !array_key_exists($category, $this->enabledCategories())) {
            throw ValidationException::withMessages(['category' => 'Danh mục hỗ trợ này đã được tắt. Vui lòng chọn danh mục khác hoặc để trống.']);
        }
    }

    /**
     * Persist the validated category selection.
     *
     * @param array $categories
     *
     * @return void
     */
    public function save(array $categories): void
    {
        $this->repository->saveEnabledCategories($categories);
    }
}
