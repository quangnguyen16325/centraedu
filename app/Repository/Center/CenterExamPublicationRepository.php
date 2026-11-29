<?php

namespace App\Repository\Center;

use App\Constants\CenterExamPublicationConstants;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Query\Builder;

class CenterExamPublicationRepository
{
    /**
     * Read the identity returned after quick category creation.
     *
     * @param int $id
     *
     * @return object
     */
    public function findCategory(int $id): object
    {
        return DB::table('table_center_category')->where('id', $id)->first(['id', 'ten', 'slug']);
    }

    /**
     * Restrict an existing category listing to one publication site.
     *
     * @param Builder $query
     * @param string|null $site
     *
     * @return Builder
     */
    public function filterCategories(Builder $query, ?string $site): Builder
    {
        return $query->when(null !== $site, static function (Builder $categories) use ($site): void {
            $categories->whereExists(static function (Builder $sites) use ($site): void {
                $sites->selectRaw('1')->from(CenterExamPublicationConstants::TABLE . ' AS publication')
                    ->whereColumn('publication.category_id', 'table_center_category.id')->where('publication.site_code', $site);
            });
        });
    }

    /**
     * Read site assignments for the displayed categories in one query.
     *
     * @param array $ids
     *
     * @return array
     */
    public function sitesByCategory(array $ids): array
    {
        return DB::table(CenterExamPublicationConstants::TABLE)->whereIn('category_id', $ids)
            ->get(['category_id', 'site_code'])->groupBy('category_id')
            ->map(static fn ($rows): array => $rows->pluck('site_code')->all())->all();
    }

    /**
     * Save the category and its publication sites atomically.
     *
     * @param int|null $id
     * @param array $data
     * @param array|null $sites
     *
     * @return int
     */
    public function saveCategory(?int $id, array $data, ?array $sites): int
    {
        $savedId = DB::transaction(function () use ($id, $data, $sites): int {
            if (null === $id) {
                $id = DB::table('table_center_category')->insertGetId($data);
            } else {
                DB::table('table_center_category')->where('id', $id)->lockForUpdate()->first(['id']);
                DB::table('table_center_category')->where('id', $id)->update($data);
            }

            if (null !== $sites) {
                DB::table(CenterExamPublicationConstants::TABLE)->where('category_id', $id)->delete();
                $rows = array_map(static fn (string $site): array => ['category_id' => $id, 'site_code' => $site], $sites);

                if ($rows) {
                    DB::table(CenterExamPublicationConstants::TABLE)->insert($rows);
                }
            }

            return $id;
        });

        CenterFrontendRepository::forgetPublicTestListCache();

        return $savedId;
    }

    /**
     * Check a round assignment without loading exam questions.
     *
     * @param int $categoryId
     * @param string $site
     *
     * @return bool
     */
    public function isPublishedOn(int $categoryId, string $site): bool
    {
        return DB::table(CenterExamPublicationConstants::TABLE)
            ->where('category_id', $categoryId)->where('site_code', $site)->exists();
    }
}
