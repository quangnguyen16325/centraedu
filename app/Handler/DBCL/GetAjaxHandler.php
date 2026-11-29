<?php

namespace App\Handler\DBCL;

use App\Handler\BaseHandler;
use Illuminate\Support\Facades\DB;
use App\Entity\categoryModels;
use App\DTO\DBCL\CmsQueryDTO;
use App\DTO\DBCL\CategoryDTO;

class GetAjaxHandler extends BaseHandler
{
    public function countCmsCategories(CmsQueryDTO $dto)
    {
        return DB::table('show_category')
            ->join('cms', 'show_category.CmsID', 'cms.CmsID')
            ->join('cms_categories', 'cms.CategoryID', 'cms_categories.ParentID')
            ->where('show_category.id_khoa', $dto->idKhoa)
            ->where('cms_categories.Name_l0', 'Thông tin - thông báo')
            ->count();
    }

    public function getCmsCategories(CmsQueryDTO $dto)
    {
        return DB::table('show_category')
            ->join('cms', 'show_category.CmsID', 'cms.CmsID')
            ->join('cms_categories', 'cms.CategoryID', 'cms_categories.ParentID')
            ->where('show_category.id_khoa', $dto->idKhoa)
            ->where('cms_categories.Name_l0', 'Thông tin - thông báo')
            ->offset($dto->pageStart)
            ->limit($dto->pageShow)
            ->orderBy('cms.CmsID', 'DESC')
            ->get();
    }

    public function countAllCms(CmsQueryDTO $dto)
    {
        return DB::table('cms')
            ->join('show_category', 'cms.CmsID', 'show_category.CmsID')
            ->join('cms_categories', 'cms.CategoryID', 'cms_categories.ParentID')
            ->where('show_category.id_khoa', $dto->idKhoa)
            ->where('cms.Status', '1')
            ->count();
    }

    public function getAllCms(CmsQueryDTO $dto)
    {
        return DB::table('cms')
            ->join('show_category', 'cms.CmsID', 'show_category.CmsID')
            ->join('cms_categories', 'cms.CategoryID', 'cms_categories.ParentID')
            ->where('show_category.id_khoa', $dto->idKhoa)
            ->where('cms.Status', '1')
            ->orderBy('cms.CmsID', 'DESC')
            ->offset($dto->pageStart)
            ->limit($dto->pageShow)
            ->get();
    }

    public function updateCategory(CategoryDTO $dto)
    {
        $editpost = categoryModels::query()->find($dto->id);

        if ($editpost) {
            $editpost->Name_l0 = $dto->name;
            $editpost->save();
        }
    }

    public function insertCategory(CategoryDTO $dto)
    {
        $addParent = new categoryModels();
        $addParent->ParentID = 0;
        $addParent->Name_l0 = $dto->name;
        $addParent->Slug_category = $dto->slug;
        $addParent->Khoa = $dto->khoa;
        $addParent->save();
    }

    public function deleteCategory($idParent)
    {
        $deleteParent = categoryModels::query()->find($idParent);

        if ($deleteParent) {
            $deleteParent->delete();
        }
    }

    public function insertChildCategory(CategoryDTO $dto)
    {
        $addChild = new categoryModels();
        $addChild->ParentID = $dto->parentId;
        $addChild->Name_l0 = $dto->name;
        $addChild->Slug_category = $dto->slug;
        $addChild->Khoa = $dto->khoa;
        $addChild->save();
    }

    public function findHocPhan($query)
    {
        return DB::table('table_hocphan')
            ->where('tenhocphan', 'LIKE', "%{$query}%")
            ->limit(7)
            ->get();
    }

    public function findGiangVien($query)
    {
        return DB::table('table_giangvien')
            ->where('hodem', 'LIKE', "%{$query}%")
            ->orWhere('ten', 'LIKE', "%{$query}%")
            ->limit(7)
            ->get();
    }

    public function getChuandauraChung()
    {
        return DB::table('table_nganh')
            ->join('table_chuandaura_chung', 'table_nganh.id', 'table_chuandaura_chung.id_nganh')
            ->get();
    }
}
