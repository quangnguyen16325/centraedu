<?php

namespace App\Repository\Center;

use App\Constants\CommonConstants;
use App\Constants\EmailTemplateConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use stdClass;

class EmailTemplateRepository
{
    /**
     * Get paginated email template list with optional filters.
     *
     * @param string|null $status
     * @param string|null $search
     * @param string|null $category
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getTemplates(
        ?string $status,
        ?string $search,
        ?string $category = null,
        int $perPage = CommonConstants::DEFAULT_PAGINATION_LIMIT
    ): LengthAwarePaginator {
        $query = $this->baseTemplateQuery();

        if ($status) {
            $query->where('status', $status);
        }

        if ($category) {
            $query->where('category', $category);
        }

        if ($search) {
            $keyword = '%' . $search . '%';
            $query->where(function (Builder $builder) use ($keyword) {
                $builder->where('name', 'LIKE', $keyword)
                    ->orWhere('subject', 'LIKE', $keyword)
                    ->orWhere('code', 'LIKE', $keyword);
            });
        }

        return $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Count templates grouped by status.
     *
     * @return array
     */
    public function countByStatus(): array
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->select('status', DB::raw('COUNT(*) AS total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();
    }

    /**
     * Insert a new email template row.
     *
     * @param array $data
     *
     * @return int
     */
    public function insertTemplate(array $data): int
    {
        return (int)DB::table(EmailTemplateConstants::TABLE)->insertGetId($data);
    }

    /**
     * Update an email template row.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updateTemplate(int $id, array $data): void
    {
        DB::table(EmailTemplateConstants::TABLE)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Delete an email template row.
     *
     * @param int $id
     *
     * @return bool
     */
    public function deleteTemplate(int $id): bool
    {
        return 0 < DB::table(EmailTemplateConstants::TABLE)
            ->where('id', $id)
            ->delete();
    }

    /**
     * @param string $code
     * @param string $language
     *
     * @return stdClass|null
     */
    public function findActiveByCodeAndLanguage(string $code, string $language): ?stdClass
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('code', $code)
            ->where('language', $language)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
            ->first();
    }

    /**
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findById(int $id): ?stdClass
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('id', $id)
            ->first();
    }

    /**
     * Find an active email template by id.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findActiveById(int $id): ?stdClass
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('id', $id)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
            ->first();
    }

    /**
     * Get active Vietnamese templates for notification composing.
     *
     * @return Collection
     */
    public function getActiveForNotificationComposer(): Collection
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
            ->where('language', EmailTemplateConstants::LANGUAGE_VI)
            ->where('category', EmailTemplateConstants::CATEGORY_CAMPAIGN)
            ->select('id', 'code', 'name', 'subject', 'body')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get active system templates used by automatic notifications.
     *
     * @return Collection
     */
    public function getActiveSystemTemplates(): Collection
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
            ->where('category', EmailTemplateConstants::CATEGORY_SYSTEM)
            ->select('id', 'code', 'name', 'subject', 'body')
            ->orderBy('name')
            ->get();
    }

    /**
     * Find an active system template by id.
     *
     * @param int $id
     *
     * @return stdClass|null
     */
    public function findActiveSystemTemplateById(int $id): ?stdClass
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('id', $id)
            ->where('status', EmailTemplateConstants::STATUS_ACTIVE)
            ->where('category', EmailTemplateConstants::CATEGORY_SYSTEM)
            ->first();
    }

    /**
     * Check whether a template code already exists.
     *
     * @param string $code
     *
     * @return bool
     */
    public function codeExists(string $code): bool
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->where('code', $code)
            ->exists();
    }

    /**
     * Build base query for email template list columns.
     *
     * @return Builder
     */
    private function baseTemplateQuery(): Builder
    {
        return DB::table(EmailTemplateConstants::TABLE)
            ->select(
                'id',
                'code',
                'language',
                'category',
                'name',
                'subject',
                'status',
                'created_by',
                'created_at',
                'updated_at'
            );
    }
}
