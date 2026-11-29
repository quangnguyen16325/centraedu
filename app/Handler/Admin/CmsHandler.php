<?php

namespace App\Handler\Admin;

use App\Handler\BaseHandler;
use App\Entity\Cms;
use App\Entity\CmsCategories;
use App\DTO\Admin\CMS\CmsDTO;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use DateTime;

/**
 * CmsHandler - Handles CMS content operations
 */
class CmsHandler extends BaseHandler
{
    private $allowedFileTypes = ['doc', 'docx', 'xls', 'xlsx', 'pptx', 'ppt', 'zip', 'rar', 'gif', 'png', 'jpg', 'pdf'];

    /**
     * Get homepage CMS content by category
     */
    public function getHomepageContent(int $limit = 0, int $offset = 8): array
    {
        $results_noibat = DB::table('table_cms')
            ->where('Status', 1)
            ->orderBy('DateUpdated', 'DESC')
            ->skip($limit)->take($offset)->get();

        $results_tintucchung = DB::table('table_cms')
            ->where('CategoryID', 1)
            ->orderBy('DateUpdated', 'DESC')
            ->skip($limit)->take($offset)->get();

        $results_tintucctsv = DB::table('table_cms')
            ->where('CategoryID', 2)
            ->orderBy('DateUpdated', 'DESC')
            ->skip($limit)->take($offset)->get();

        $results_tintucgv = DB::table('table_cms')
            ->where('CategoryID', 3)
            ->orderBy('DateUpdated', 'DESC')
            ->skip($limit)->take($offset)->get();

        $results_tintuckhtc = DB::table('table_cms')
            ->where('CategoryID', 4)
            ->orderBy('DateUpdated', 'DESC')
            ->skip($limit)->take($offset)->get();

        return compact('results_noibat', 'results_tintucchung', 'results_tintucctsv', 'results_tintucgv', 'results_tintuckhtc');
    }

    /**
     * Get CMS list for admin
     */
    public function getCmsList(array $userRoles = ['admin'], ?int $cateId = null, ?string $keyword = null, int $perPage = 20)
    {
        $query = DB::table('table_cms')
            ->leftJoin('table_cms_categories', 'table_cms.CategoryID', '=', 'table_cms_categories.CategoryID')
            ->leftJoin('table_giangvien', 'table_giangvien.id', '=', 'table_cms.UserID')
            ->select('table_cms.CmsID', 'table_cms.Title_l0 as Title', 'table_cms.Content_l0 as Content', 'table_cms.Slug_l0 as Slug', 'table_cms_categories.slug as cSlug', 'table_cms.Status', 'table_cms.Attachment', 'table_giangvien.hodem', 'table_giangvien.ten', 'table_cms_categories.CategoryName');
            
        if (!in_array('admin', $userRoles)) {
            $query->where(function($q) use ($userRoles) {
                foreach ($userRoles as $role) {
                    $q->orWhereJsonContains('table_cms_categories.allowed_roles', $role);
                }
                $q->orWhereNull('table_cms_categories.allowed_roles')
                  ->orWhere('table_cms_categories.allowed_roles', '[]')
                  ->orWhere('table_cms_categories.allowed_roles', '');
            });
        }

        if (!empty($cateId)) {
            $query->where('table_cms.CategoryID', $cateId);
        }

        if (!empty($keyword)) {
            $query->where('table_cms.Title_l0', 'like', '%' . $keyword . '%');
        }

        return $query->orderBy('table_cms.CmsID', 'desc')->paginate($perPage);
    }

    /**
     * Get all categories
     */
    public function getAllCategories(array $userRoles = ['admin'])
    {
        $query = CmsCategories::query();
        if (!in_array('admin', $userRoles)) {
            $query->where(function($q) use ($userRoles) {
                foreach ($userRoles as $role) {
                    $q->orWhereJsonContains('allowed_roles', $role);
                }
                $q->orWhereNull('allowed_roles')
                  ->orWhere('allowed_roles', '')
                  ->orWhereRaw('JSON_LENGTH(allowed_roles) = 0')
                  ->orWhere('allowed_roles', '[]');
            });
        }
        return $query->orderBy('Index', 'asc')->get();
    }

    /**
     * Get CMS item for editing
     */
    public function getCmsForEdit(int $id): array
    {
        $cms = Cms::query()->where('CmsID', $id)->first();
        $cate = CmsCategories::all();

        return compact('cms', 'cate');
    }

    /**
     * Delete a CMS item
     */
    public function deleteCms(int $id): void
    {
        DB::table('table_cms')->where('CmsID', '=', $id)->delete();
    }

    /**
     * Handle file uploads and return attachment string
     */
    public function handleFileUploads(array $files, ?string $year = null, ?string $month = null): string
    {
        $year = $year ?? date('Y');
        $month = $month ?? date('m');
        $strAttachment = '';

        foreach ($files as $file) {
            $fileType = $file->getClientOriginalExtension();

            if (!in_array(strtolower($fileType), $this->allowedFileTypes)) {
                throw new \InvalidArgumentException('Phải là file tài liệu (doc, docx, xls, xlsx, ppt, pptx, zip, rar, pdf, gif, png, jpg)');
            }

            $filename = time() . '-' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME), '-') . '.' . $fileType;

            $path = $file->storeAs('uploads/' . $year . '/' . $month, $filename, 'r2');
            /** @var \Illuminate\Filesystem\FilesystemAdapter $r2Disk */
            $r2Disk = \Illuminate\Support\Facades\Storage::disk('r2');
            $url = $r2Disk->url($path);

            $strAttachment .= $url . '||';
        }

        return $strAttachment;
    }

    /**
     * Create a new CMS item
     */
    public function createCms(CmsDTO $dto, int $userId): void
    {
        if ('' != $dto->CreatedDate) {
            $CreatedDate = $dto->CreatedDate;
            $UpdatedDate = $CreatedDate;
            $year = date_format(new DateTime($CreatedDate), 'Y');
            $month = date_format(new DateTime($CreatedDate), 'm');
        } else {
            $CreatedDate = date('Y-m-d H:i:s');
            $UpdatedDate = date('Y-m-d H:i:s');
            $year = date('Y');
            $month = date('m');
        }

        $Slug = Str::slug($dto->Title, '-');
        $Content = htmlentities($dto->Content);

        DB::table('table_cms')->insert([
            'Title_l0' => $dto->Title,
            'Slug_l0' => $Slug,
            'CategoryID' => $dto->CategoryID,
            'UserID' => $userId,
            'Status' => $dto->Status,
            'Content_l0' => $Content,
            'Attachment' => $dto->attachment ?? '',
            'DateCreated' => $CreatedDate,
            'DateUpdated' => $UpdatedDate,
        ]);
    }

    /**
     * Update a CMS item
     */
    public function updateCms(int $id, CmsDTO $dto, int $userId): void
    {
        $cms = Cms::query()->where('CmsID', '=', $id)->first();

        if ($dto->RemoveAttachment) {
            $cms['Attachment'] = null;
        }

        if ($dto->attachment) {
            $cms['Attachment'] = $dto->attachment;
        }

        $cms['Slug_l0'] = Str::slug($dto->Title, '-');
        $cms['Title_l0'] = $dto->Title;
        $cms['UserID'] = $userId;
        $cms['CategoryID'] = $dto->CategoryID;
        $cms['Content_l0'] = addslashes(htmlentities($dto->Content));
        $cms['DateUpdated'] = $dto->UpdatedDate;

        $cms->save();
    }
}
