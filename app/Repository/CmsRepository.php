<?php

namespace App\Repository;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CmsRepository
{
    /**
     * Get featured CMS articles.
     *
     * @param int $limit
     * @param int $offset
     *
     * @return Collection
     */
    public function getFeaturedArticles(int $limit, int $offset): Collection
    {
        return DB::table('table_cms AS cms')
            ->join('table_cms_categories AS category', 'cms.CategoryID', '=', 'category.CategoryID')
            ->where('cms.Status', 1)
            ->orderByDesc('cms.DateUpdated')
            ->offset($limit)
            ->limit($offset)
            ->select([
                'cms.CmsID',
                'cms.Title_l0 AS Title',
                'cms.Slug_l0 AS Slug',
                'cms.Slug_l0 AS Slug_l0',
                'cms.DateUpdated AS UpdatedDate',
                'category.slug AS cSlug',
            ])
            ->get();
    }

    /**
     * Get CMS articles for a category.
     *
     * @param int $categoryId
     * @param int $limit
     * @param int $offset
     *
     * @return Collection
     */
    public function getCategoryArticles(int $categoryId, int $limit, int $offset): Collection
    {
        return DB::table('table_cms AS cms')
            ->join('table_cms_categories AS category', 'cms.CategoryID', '=', 'category.CategoryID')
            ->where('cms.CategoryID', $categoryId)
            ->orderByDesc('cms.DateUpdated')
            ->offset($limit)
            ->limit($offset)
            ->select([
                'cms.CmsID',
                'cms.Title_l0 AS Title',
                'cms.Slug_l0 AS Slug',
                'cms.Slug_l0 AS Slug_l0',
                'cms.DateUpdated AS UpdatedDate',
                'category.CategoryName',
                'category.slug AS cSlug',
            ])
            ->get();
    }

    /**
     * Get student process CMS articles.
     *
     * @param int $categoryId
     * @param int $limit
     * @param int $offset
     *
     * @return Collection
     */
    public function getStudentProcessArticles(int $categoryId, int $limit, int $offset): Collection
    {
        return DB::table('table_cms AS cms')
            ->join('table_cms_categories AS category', 'cms.CategoryID', '=', 'category.CategoryID')
            ->where('category.CategoryID', $categoryId)
            ->orderByDesc('cms.DateUpdated')
            ->offset($limit)
            ->limit($offset)
            ->select([
                'cms.CmsID',
                'cms.Title_l0 AS Title',
                'cms.Slug_l0 AS Slug',
                'cms.Slug_l0 AS Slug_l0',
                'cms.DateUpdated AS UpdatedDate',
                'category.CategoryName',
                'category.slug AS cSlug',
            ])
            ->get();
    }
}
