<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\CmsPage;
use App\DTO\Admin\CMS\CmsPageDTO;
use Illuminate\Support\Str;

class CmsPageHandler extends BaseHandler
{
    /**
     * Get all CMS Pages
     */
    public function getAllPages()
    {
        return CmsPage::orderBy('updated_at', 'desc')->get();
    }

    /**
     * Get a specific CMS Page
     */
    public function getPage(int $id)
    {
        return CmsPage::findOrFail($id);
    }

    /**
     * Create a new CMS Page
     */
    public function createPage(CmsPageDTO $dto): CmsPage
    {
        $page = new CmsPage();
        $page->title = $dto->title;
        $page->slug = Str::slug($dto->title, '-');
        $page->content = $dto->content;
        $page->status = $dto->status;
        $page->save();

        return $page;
    }

    /**
     * Update an existing CMS Page
     */
    public function updatePage(int $id, CmsPageDTO $dto): CmsPage
    {
        $page = CmsPage::findOrFail($id);
        $page->title = $dto->title;
        $page->slug = Str::slug($dto->title, '-');
        $page->content = $dto->content;
        $page->status = $dto->status;
        $page->save();

        return $page;
    }

    /**
     * Delete a CMS Page
     */
    public function deletePage(int $id): void
    {
        CmsPage::destroy($id);
    }
}
