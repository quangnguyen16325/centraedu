<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterExamPublicationRepository;
use App\Validators\Request\CenterExamPublicationValidator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class CenterCategoryHandler
{
    public function __construct(
        private readonly CenterExamPublicationRepository $publicationRepository,
        private readonly CenterExamPublicationValidator $publicationValidator
    ) {
    }

    private string $table = 'table_center_category';

    /**
     * Get all categories with question counts and exam counts.
     *
     * @return array
     */
    public function getAllWithCounts(): array
    {
        $categories = DB::table($this->table)
            ->orderBy('loai')
            ->orderBy('thu_tu')
            ->get();

        $questionCounts = DB::table('table_center_question_bank')
            ->select('category_id', DB::raw('COUNT(*) as cnt'))
            ->groupBy('category_id')
            ->pluck('cnt', 'category_id')
            ->toArray();

        $examCounts = DB::table('table_center_exam')
            ->select('category_id', DB::raw('COUNT(*) as cnt'))
            ->whereNotNull('category_id')
            ->groupBy('category_id')
            ->pluck('cnt', 'category_id')
            ->toArray();

        foreach ($categories as $c) {
            $c->question_count = $questionCounts[$c->id] ?? 0;
            $c->exam_count = $examCounts[$c->id] ?? 0;
        }

        return $categories->groupBy('loai')->toArray();
    }

    /**
     * Get a single category with stats.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function findById(int $id): ?object
    {
        $cat = DB::table($this->table)->where('id', $id)->first();

        if ($cat) {
            $cat->question_count = DB::table('table_center_question_bank')
                ->where('category_id', $id)->count();
            $cat->exam_count = DB::table('table_center_exam')
                ->where('category_id', $id)->count();
            $cat->difficulty_stats = DB::table('table_center_question_bank')
                ->where('category_id', $id)
                ->select('do_kho', DB::raw('COUNT(*) as cnt'))
                ->groupBy('do_kho')
                ->pluck('cnt', 'do_kho')
                ->toArray();
        }

        return $cat;
    }

    /**
     * Create new category.
     *
     * @param array $data
     *
     * @return int
     */
    public function store(array $data): int
    {
        $data['slug'] = Str::slug($data['ten']);
        $data['created_at'] = now();
        $data['updated_at'] = now();

        return DB::table($this->table)->insertGetId($data);
    }

    /**
     * Update category.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        $data['slug'] = Str::slug($data['ten']);
        $data['updated_at'] = now();

        return DB::table($this->table)->where('id', $id)->update($data) > 0;
    }

    /**
     * Delete category (only if no questions and no exams).
     *
     * @param int $id
     *
     * @return array
     */
    public function destroy(int $id): array
    {
        $count = DB::table('table_center_question_bank')
            ->where('category_id', $id)->count();

        if ($count > 0) {
            return ['ok' => false, 'msg' => "Không thể xóa — danh mục còn {$count} câu hỏi."];
        }

        $examCount = DB::table('table_center_exam')
            ->where('category_id', $id)->count();

        if ($examCount > 0) {
            return ['ok' => false, 'msg' => "Không thể xóa — danh mục còn {$examCount} đề thi."];
        }

        DB::table($this->table)->where('id', $id)->delete();

        return ['ok' => true, 'msg' => 'Đã xóa danh mục.'];
    }

    /**
     * Toggle active status
     */
    public function toggleActive(int $id): bool
    {
        $cat = DB::table($this->table)->where('id', $id)->first();

        if (!$cat) {
            return false;
        }
        
        DB::table($this->table)->where('id', $id)->update([
            'is_active' => $cat->is_active ? 0 : 1,
            'updated_at' => now(),
        ]);

        return true;
    }

    /**
     * Get total stats for dashboard
     */
    public function getStats(): array
    {
        $totalRelatedItems = DB::table('table_center_question_bank')
            ->whereNotNull('category_id')
            ->count();

        return [
            'total_categories' => DB::table($this->table)->count(),
            'active_categories' => DB::table($this->table)->where('is_active', 1)->count(),
            'total_related_items' => $totalRelatedItems,
            'total_questions' => $totalRelatedItems,
            'by_type' => DB::table($this->table)
                ->select('loai', DB::raw('COUNT(*) as cnt'))
                ->groupBy('loai')
                ->pluck('cnt', 'loai')
                ->toArray(),
        ];
    }

    /**
     * Quick create category from AJAX request.
     *
     * @param array $data
     *
     * @return object
     */
    public function quickCreate(array $data): object
    {
        $loai = (string)($data['loai'] ?? 'general');
        $parentId = null;
        $sites = [];

        if ('de_thi' === $loai) {
            $sites = $this->publicationValidator->validate(['publication_sites' => $data['publication_sites'] ?? []]);

            if (!$sites) {
                throw ValidationException::withMessages(['publication_sites' => 'Vui lòng chọn ít nhất một nơi phát hành: Kotora hoặc Edura.']);
            }
        }

        if ('de_thi' === $loai) {
            $roundRoot = DB::table($this->table)
                ->where('loai', 'de_thi')
                ->where(function ($query) {
                    $query->where('slug', 'dot-thi')
                        ->orWhere('ten', 'Đợt thi');
                })
                ->orderBy('id')
                ->first();

            if (!$roundRoot) {
                $rootId = DB::table($this->table)->insertGetId([
                    'parent_id' => null,
                    'ten' => 'Đợt thi',
                    'slug' => 'dot-thi',
                    'icon' => null,
                    'mo_ta' => 'Danh mục gốc cho các đợt thi JLPT.',
                    'loai' => 'de_thi',
                    'thu_tu' => 0,
                    'is_active' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $roundRoot = (object)['id' => $rootId];
            }

            $parentId = (int)$roundRoot->id;
        }

        $id = $this->publicationRepository->saveCategory(null, [
            'parent_id' => $parentId,
            'ten' => $data['ten'],
            'slug' => Str::slug($data['ten']),
            'loai' => $loai,
            'mo_ta' => $data['mo_ta'] ?? null,
            'is_active' => 1,
            'created_at' => now(),
            'updated_at' => now(),
        ], $sites);

        return $this->publicationRepository->findCategory($id);
    }
}
