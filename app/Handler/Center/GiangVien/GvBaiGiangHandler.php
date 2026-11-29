<?php

namespace App\Handler\Center\GiangVien;

use App\Handler\Center\TaiLieu\TaiLieuHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class GvBaiGiangHandler
{
    public function __construct(
        private readonly GvCenterHandler $gvCenterHandler,
        private readonly TaiLieuHandler $taiLieuHandler
    ) {
    }

    /**
     * Get the teacher material management view data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexViewData(Request $request): array
    {
        $ctx = $this->gvCenterHandler->getGuardContext();

        if (!$ctx || (!$ctx['is_admin'] && !$ctx['gv'])) {
            return [];
        }

        $scope = $this->getTeacherScope($ctx);
        $classes = $this->getClasses($scope);
        $subjects = $this->getSubjects($scope);
        $filters = $this->normalizeFilters($request, $subjects->pluck('id')->all(), $classes->pluck('id')->all());
        $allItems = $this->getCombinedItems($scope);
        $filteredItems = $this->applyFilters($allItems, $filters);
        $materials = $this->paginate($filteredItems, (int)$request->input('per_page', 12), $request);
        $typeCounts = $this->getTypeCounts($allItems);

        return [
            'materials' => $materials,
            'classes' => $classes,
            'subjects' => $subjects,
            'filters' => $filters,
            'typeCounts' => $typeCounts,
            'stats' => [
                'total' => $allItems->count(),
                'lecture_count' => $allItems->where('source', 'lecture')->count(),
                'document_count' => $allItems->where('source', 'document')->count(),
                'subject_count' => $subjects->count(),
            ],
        ];
    }

    /**
     * Store a new material for the teacher.
     *
     * @param Request $request
     *
     * @return array
     */
    public function store(Request $request): array
    {
        return [
            'authorized' => false,
            'message' => 'Giảng viên không có quyền thêm học liệu tại màn hình này.',
        ];
    }

    /**
     * Update an existing material for the teacher.
     *
     * @param string $source
     * @param int $id
     * @param Request $request
     *
     * @return array
     */
    public function update(string $source, int $id, Request $request): array
    {
        return [
            'authorized' => false,
            'message' => 'Giảng viên không có quyền chỉnh sửa học liệu tại màn hình này.',
        ];
    }

    /**
     * Open or preview a material.
     *
     * @param string $source
     * @param int $id
     *
     * @return RedirectResponse|null
     */
    public function open(string $source, int $id): RedirectResponse|null
    {
        $ctx = $this->gvCenterHandler->getGuardContext();

        if (!$ctx || (!$ctx['is_admin'] && !$ctx['gv'])) {
            return redirect('/admincp');
        }

        $scope = $this->getTeacherScope($ctx);

        if ('lecture' === $source) {
            $lecture = $this->findLecture($id, $scope);

            if (!$lecture) {
                abort(404);
            }

            $url = $this->getLectureOpenUrl($lecture);

            if (!$url) {
                return redirect()->back()->with('flash_message', 'Bài giảng này hiện chưa có đường dẫn để mở.');
            }

            return redirect()->away($url);
        }

        $document = $this->findDocument($id, $scope);

        if (!$document || empty($document->file_path)) {
            return redirect()->back()->with('flash_message', 'Tài liệu này hiện chưa có file để mở.');
        }

        return redirect()->away($document->file_path);
    }

    /**
     * Download a material when supported.
     *
     * @param string $source
     * @param int $id
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function download(string $source, int $id): StreamedResponse|RedirectResponse
    {
        $ctx = $this->gvCenterHandler->getGuardContext();

        if (!$ctx || (!$ctx['is_admin'] && !$ctx['gv'])) {
            return redirect('/admincp');
        }

        $scope = $this->getTeacherScope($ctx);

        if ('document' === $source) {
            $document = $this->findDocument($id, $scope);

            if (!$document) {
                abort(404);
            }

            return $this->taiLieuHandler->getDownloadResponse($id);
        }

        $lecture = $this->findLecture($id, $scope);

        if (!$lecture) {
            abort(404);
        }

        $url = $this->getLectureOpenUrl($lecture);

        if (!$url) {
            return redirect()->back()->with('flash_message', 'Bài giảng này hiện chưa có đường dẫn để tải.');
        }

        return redirect()->away($url);
    }

    /**
     * @param array $ctx
     *
     * @return array
     */
    private function getTeacherScope(array $ctx): array
    {
        if ($ctx['gv']) {
            $classes = DB::table('table_center_lophocphan')
                ->whereIn('id', $ctx['class_ids'] ?? [])
                ->whereNull('deleted_at')
                ->select('id', 'ten_lop', 'id_hocphan', 'program_id')
                ->get();

            return [
                'classes' => $classes,
                'class_ids' => $classes->pluck('id')->map(fn ($id) => (int)$id)->all(),
                'subject_ids' => $classes->pluck('id_hocphan')->filter()->map(fn ($id) => (int)$id)->unique()->values()->all(),
                'program_ids' => $classes->pluck('program_id')->filter()->map(fn ($id) => (int)$id)->unique()->values()->all(),
            ];
        }

        if ($ctx['is_admin']) {
            $classes = DB::table('table_center_lophocphan')
                ->whereNull('deleted_at')
                ->select('id', 'ten_lop', 'id_hocphan', 'program_id')
                ->get();

            return [
                'classes' => $classes,
                'class_ids' => $classes->pluck('id')->map(fn ($id) => (int)$id)->all(),
                'subject_ids' => DB::table('table_center_monhoc')->pluck('id')->map(fn ($id) => (int)$id)->all(),
                'program_ids' => Schema::hasTable('table_center_program')
                    ? DB::table('table_center_program')->whereNull('deleted_at')->pluck('id')->map(fn ($id) => (int)$id)->all()
                    : [],
            ];
        }

        return [
            'classes' => collect(),
            'class_ids' => [],
            'subject_ids' => [],
            'program_ids' => [],
        ];
    }

    /**
     * @param array $scope
     *
     * @return Collection
     */
    private function getClasses(array $scope): Collection
    {
        /** @var Collection $classes */
        $classes = $scope['classes'] ?? collect();

        return $classes
            ->sortBy('ten_lop')
            ->values();
    }

    /**
     * @param array $scope
     *
     * @return Collection
     */
    private function getSubjects(array $scope): Collection
    {
        if (empty($scope['subject_ids'])) {
            return collect();
        }

        return DB::table('table_center_monhoc')
            ->whereIn('id', $scope['subject_ids'])
            ->orderBy('ten_monhoc')
            ->get();
    }

    /**
     * @param Request $request
     * @param array $allowedSubjectIds
     * @param array $allowedClassIds
     *
     * @return array
     */
    private function normalizeFilters(Request $request, array $allowedSubjectIds, array $allowedClassIds): array
    {
        $subjectId = (int)$request->input('monhoc_id');
        $classId = (int)$request->input('class_id');

        return [
            'search' => trim((string)$request->input('search', '')),
            'material_type' => trim((string)$request->input('material_type', '')),
            'class_id' => in_array($classId, $allowedClassIds, true) ? $classId : 0,
            'monhoc_id' => in_array($subjectId, $allowedSubjectIds, true) ? $subjectId : 0,
        ];
    }

    /**
     * @param array $scope
     *
     * @return Collection
     */
    private function getCombinedItems(array $scope): Collection
    {
        return $this->getLectureItems($scope)
            ->concat($this->getDocumentItems($scope))
            ->sortByDesc(fn ($item) => strtotime((string)($item->updated_at ?? $item->created_at ?? now())))
            ->values();
    }

    /**
     * @param array $scope
     *
     * @return Collection
     */
    private function getLectureItems(array $scope): Collection
    {
        if (empty($scope['class_ids']) && empty($scope['subject_ids'])) {
            return collect();
        }

        $classes = collect($scope['classes'] ?? []);

        return DB::table('table_center_baigiang AS b')
            ->leftJoin('table_center_monhoc AS m', 'b.monhoc_id', '=', 'm.id')
            ->where(function ($query) use ($scope) {
                $hasCondition = false;

                if (!empty($scope['class_ids']) && Schema::hasColumn('table_center_baigiang', 'center_lhp_id')) {
                    $query->whereIn('b.center_lhp_id', $scope['class_ids']);
                    $hasCondition = true;
                }

                if (!empty($scope['subject_ids'])) {
                    if ($hasCondition) {
                        $query->orWhereIn('b.monhoc_id', $scope['subject_ids']);
                    } else {
                        $query->whereIn('b.monhoc_id', $scope['subject_ids']);
                    }
                }
            })
            ->select('b.*', 'm.ten_monhoc')
            ->orderByDesc('b.updated_at')
            ->get()
            ->map(function ($item) use ($classes) {
                $item->source = 'lecture';
                $item->display_type = $item->loai;
                $item->source_label = 'Bài giảng số';
                $item->meta_label = 'r2_protected' === $item->storage_type ? 'Video bảo vệ' : 'Học liệu số';
                $item->class_ids = $classes
                    ->filter(function ($class) use ($item) {
                        return (int)($item->center_lhp_id ?? 0) === (int)$class->id
                            || ((int)($item->monhoc_id ?? 0) > 0 && (int)($item->monhoc_id ?? 0) === (int)($class->id_hocphan ?? 0));
                    })
                    ->pluck('id')
                    ->map(fn ($id) => (int)$id)
                    ->values()
                    ->all();

                return $item;
            });
    }

    /**
     * @param array $scope
     *
     * @return Collection
     */
    private function getDocumentItems(array $scope): Collection
    {
        if (empty($scope['subject_ids']) && empty($scope['program_ids'])) {
            return collect();
        }

        $classes = collect($scope['classes'] ?? []);

        return DB::table('table_center_tailieu AS t')
            ->leftJoin('table_center_monhoc AS m', 't.monhoc_id', '=', 'm.id')
            ->where(function ($query) use ($scope) {
                $hasCondition = false;

                if (!empty($scope['subject_ids']) && Schema::hasColumn('table_center_tailieu', 'monhoc_id')) {
                    $query->whereIn('t.monhoc_id', $scope['subject_ids']);
                    $hasCondition = true;
                }

                if (!empty($scope['program_ids']) && Schema::hasColumn('table_center_tailieu', 'program_id')) {
                    if ($hasCondition) {
                        $query->orWhereIn('t.program_id', $scope['program_ids']);
                    } else {
                        $query->whereIn('t.program_id', $scope['program_ids']);
                    }
                }
            })
            ->select('t.*', 'm.ten_monhoc')
            ->orderByDesc('t.updated_at')
            ->get()
            ->map(function ($item) use ($classes) {
                $item->source = 'document';
                $item->display_type = 'ppt' === $item->loai ? 'slide' : $item->loai;
                $item->source_label = 'Tài liệu';
                $item->meta_label = $this->formatFileSize((int)($item->file_size ?? 0));
                $item->class_ids = $classes
                    ->filter(function ($class) use ($item) {
                        return ((int)($item->monhoc_id ?? 0) > 0 && (int)($item->monhoc_id ?? 0) === (int)($class->id_hocphan ?? 0))
                            || ((int)($item->program_id ?? 0) > 0 && (int)($item->program_id ?? 0) === (int)($class->program_id ?? 0));
                    })
                    ->pluck('id')
                    ->map(fn ($id) => (int)$id)
                    ->values()
                    ->all();

                return $item;
            });
    }

    /**
     * @param Collection $items
     * @param array $filters
     *
     * @return Collection
     */
    private function applyFilters(Collection $items, array $filters): Collection
    {
        return $items
            ->when('' !== $filters['search'], function (Collection $collection) use ($filters) {
                $keyword = mb_strtolower($filters['search']);

                return $collection->filter(function ($item) use ($keyword) {
                    return str_contains(mb_strtolower((string)$item->ten), $keyword)
                        || str_contains(mb_strtolower((string)($item->mo_ta ?? '')), $keyword)
                        || str_contains(mb_strtolower((string)($item->file_name ?? '')), $keyword);
                });
            })
            ->when($filters['class_id'] > 0, function (Collection $collection) use ($filters) {
                return $collection->filter(function ($item) use ($filters) {
                    return in_array($filters['class_id'], $item->class_ids ?? [], true);
                });
            })
            ->when($filters['monhoc_id'] > 0, fn (Collection $collection) => $collection->where('monhoc_id', $filters['monhoc_id']))
            ->when('' !== $filters['material_type'], function (Collection $collection) use ($filters) {
                return $collection->filter(fn ($item) => $item->display_type === $filters['material_type']);
            })
            ->values();
    }

    /**
     * @param Collection $items
     *
     * @return array
     */
    private function getTypeCounts(Collection $items): array
    {
        $types = ['video', 'scorm', 'xapi', 'pdf', 'slide', 'word', 'excel', 'image', 'other'];
        $counts = ['all' => $items->count()];

        foreach ($types as $type) {
            $counts[$type] = $items->where('display_type', $type)->count();
        }

        return $counts;
    }

    /**
     * @param Collection $items
     * @param int $perPage
     * @param Request $request
     *
     * @return LengthAwarePaginator
     */
    private function paginate(Collection $items, int $perPage, Request $request): LengthAwarePaginator
    {
        $page = LengthAwarePaginator::resolveCurrentPage();
        $perPage = min(max($perPage, 6), 24);
        $results = $items->slice(($page - 1) * $perPage, $perPage)->values();

        return new LengthAwarePaginator($results, $items->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    /**
     * @param int $id
     * @param array $scope
     *
     * @return object|null
     */
    private function findLecture(int $id, array $scope): object|null
    {
        return $this->getLectureItems($scope)->firstWhere('id', $id);
    }

    /**
     * @param int $id
     * @param array $scope
     *
     * @return object|null
     */
    private function findDocument(int $id, array $scope): object|null
    {
        return $this->getDocumentItems($scope)->firstWhere('id', $id);
    }

    /**
     * @param object $lecture
     *
     * @return string|null
     */
    private function getLectureOpenUrl(object $lecture): string|null
    {
        if (($lecture->storage_type ?? 'public') === 'r2_protected') {
            $r2Key = $lecture->r2_key ?? $lecture->file_path ?? null;

            if (!$r2Key) {
                return null;
            }

            return Storage::disk('r2')->temporaryUrl($r2Key, now()->addMinutes(10));
        }

        return $lecture->url ?: $lecture->file_path;
    }

    /**
     * @param int $bytes
     *
     * @return string
     */
    private function formatFileSize(int $bytes): string
    {
        if ($bytes < 1024) {
            return $bytes . ' B';
        }

        if ($bytes < 1048576) {
            return number_format($bytes / 1024, 1) . ' KB';
        }

        if ($bytes < 1073741824) {
            return number_format($bytes / 1048576, 1) . ' MB';
        }

        return number_format($bytes / 1073741824, 1) . ' GB';
    }
}
