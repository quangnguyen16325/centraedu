<?php

namespace App\Repository\Center;

use App\Constants\CenterCertificateTemplateConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdminCertTemplateRepository
{
    /**
     * Get all certificate templates.
     *
     * @return Collection
     */
    public function getTemplates(): Collection
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)
            ->select(
                'id',
                'ten',
                'description',
                'visibility',
                'orientation',
                'paper_size',
                'is_default',
                'html_content',
                'coordinates_json',
                'template_file_path',
                'template_file_name',
                'template_file_mime',
                'template_file_size'
            )
            ->orderBy('id')
            ->get();
    }

    /**
     * Get paginated certificate templates.
     *
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginatedTemplates(array $filters = [], int $perPage = 12): LengthAwarePaginator
    {
        $query = DB::table(CenterCertificateTemplateConstants::TABLE)
            ->select(
                'id',
                'ten',
                'description',
                'visibility',
                'orientation',
                'paper_size',
                'is_default',
                'html_content',
                'coordinates_json',
                'template_file_path',
                'template_file_name',
                'template_file_mime',
                'template_file_size'
            );

        if (!empty($filters['search'])) {
            $search = trim((string)$filters['search']);
            $query->where(function ($q) use ($search) {
                $q->where('ten', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (!empty($filters['visibility'])) {
            $query->where('visibility', $filters['visibility']);
        }

        if (!empty($filters['orientation'])) {
            $query->where('orientation', $filters['orientation']);
        }

        return $query->orderBy('id', 'desc')->paginate($perPage)->withQueryString();
    }

    /**
     * Count issued certificates.
     *
     * @return int
     */
    public function countCertificateUsage(): int
    {
        return DB::table('table_center_certificate')->count();
    }

    /**
     * Find certificate template preview fields by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findTemplatePreview(int $id): ?object
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)
            ->where('id', $id)
            ->first([
                'id',
                'ten',
                'template_file_path',
                'template_file_name',
                'template_file_mime',
            ]);
    }

    /**
     * Find certificate template by id.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findTemplate(int $id): ?object
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)
            ->where('id', $id)
            ->first();
    }

    /**
     * Insert a new certificate template.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertTemplate(array $data): int
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update a certificate template.
     *
     * @param int $id
     * @param array $data
     *
     * @return int
     */
    public function updateTemplate(int $id, array $data): int
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Update template status.
     *
     * @param int $id
     * @param string $status
     *
     * @return void
     */
    public function updateStatus(int $id, string $status): void
    {
        DB::table(CenterCertificateTemplateConstants::TABLE)
            ->where('id', $id)
            ->update([
                'visibility' => $status,
                'updated_at' => now(),
            ]);
    }

    /**
     * Delete a certificate template.
     *
     * @param int $id
     *
     * @return int
     */
    public function deleteTemplate(int $id): int
    {
        return DB::table(CenterCertificateTemplateConstants::TABLE)
            ->where('id', $id)
            ->delete();
    }
}
