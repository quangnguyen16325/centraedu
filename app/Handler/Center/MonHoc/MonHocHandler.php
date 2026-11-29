<?php

namespace App\Handler\Center\MonHoc;

use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class MonHocHandler
{
    /**
     * Get data for MonHoc index page.
     *
     * @param Request|null $request
     *
     * @return array
     */
    public function getIndexData(Request $request = null): array
    {
        $query = DB::table('table_center_monhoc AS m')
            ->leftJoin('table_center_category AS c', 'm.category_id', '=', 'c.id')
            ->select('m.*', 'c.ten AS category_name');

        if ($request) {
            if ($request->filled('q')) {
                $query->where(function ($q) use ($request) {
                    $q->where('m.ten_monhoc', 'LIKE', '%' . $request->q . '%')
                      ->orWhere('m.ma_monhoc', 'LIKE', '%' . $request->q . '%');
                });
            }

            if ($request->filled('category_id')) {
                $query->where('m.category_id', $request->category_id);
            }

            if ($request->filled('status')) {
                if ('public' == $request->status) {
                    $query->where('m.is_active', 1);
                } elseif ('private' == $request->status) {
                    $query->where(function ($q) {
                        $q->where('m.is_active', 0)->orWhereNull('m.is_active');
                    });
                }
            }

            if ($request->filled('date_from')) {
                $query->whereDate('m.created_at', '>=', $request->date_from);
            }

            if ($request->filled('date_to')) {
                $query->whereDate('m.created_at', '<=', $request->date_to);
            }

            if ($request->filled('sort')) {
                if ('oldest' == $request->sort) {
                    $query->orderBy('m.created_at', 'asc')->orderBy('m.id', 'asc');
                } elseif ('name' == $request->sort) {
                    $query->orderBy('m.ten_monhoc', 'asc');
                } else {
                    $query->orderBy('m.created_at', 'desc')->orderBy('m.id', 'desc');
                }
            } else {
                $query->orderBy('m.created_at', 'desc')->orderBy('m.id', 'desc');
            }
        } else {
            $query->orderBy('m.created_at', 'desc')->orderBy('m.id', 'desc');
        }

        $subjects = $query->paginate(15);

        foreach ($subjects as $subject) {
            $sessions = json_decode($subject->sessions_json, true) ?: [];

            $totalSessionCount = count($sessions);

            if (0 === $totalSessionCount && !empty($subject->so_buoi)) {
                $totalSessionCount = (int)$subject->so_buoi;
            }

            $curriculumCount = count(array_filter(array_map('trim', explode(',', (string)$subject->giao_trinh_files))));
            $documentCount = 0;
            $videoCount = 0;

            foreach ($sessions as &$session) {
                $components = $session['comps'] ?? $session['items'] ?? [];

                foreach ($components as &$comp) {
                    $type = (string)($comp['type'] ?? '');

                    if ('doc' === $type) {
                        $documentCount++;
                    }

                    if ('video' === $type) {
                        $videoCount++;
                    }

                    if (isset($comp['source_id']) && !isset($comp['sourceId'])) {
                        $comp['sourceId'] = $comp['source_id'];
                        unset($comp['source_id']);
                    }

                    if (isset($comp['sourceId']) && empty($comp['source'])) {
                        $comp['source'] = 'library';
                    }
                }

                unset($comp);

                if (isset($session['comps'])) {
                    $session['comps'] = array_values($components);
                } elseif (isset($session['items'])) {
                    $session['comps'] = array_values($components);
                    unset($session['items']);
                }
            }

            unset($session);

            $subject->curriculum_count = $curriculumCount;
            $subject->document_count = $documentCount;
            $subject->video_count = $videoCount;
            $subject->so_buoi_hien_thi = $totalSessionCount;
            $subject->sessions_data = array_values($sessions);
        }

        $programCounts = DB::table('table_center_program_hocphan')
            ->join('table_center_program', 'table_center_program.id', '=', 'table_center_program_hocphan.program_id')
            ->join('table_center_monhoc', 'table_center_monhoc.id', '=', 'table_center_program_hocphan.id_hocphan')
            ->whereNull('table_center_program.deleted_at')
            ->select('table_center_program_hocphan.id_hocphan', DB::raw('count(distinct table_center_program_hocphan.program_id) as count'))
            ->groupBy('table_center_program_hocphan.id_hocphan')
            ->pluck('count', 'id_hocphan');

        foreach ($subjects as $subject) {
            $subject->program_count = $programCounts[$subject->id] ?? 0;
        }

        $subjectTotal = DB::table('table_center_monhoc')->count();
        $usedSubjectCount = $programCounts->count();
        $subjectStats = [
            'total' => $subjectTotal,
            'used' => $usedSubjectCount,
            'unused' => max(0, $subjectTotal - $usedSubjectCount),
            'usage_count' => (int)$programCounts->sum(),
        ];

        $categories = DB::table('table_center_category')
            ->whereIn('loai', ['mon_hoc', 'general'])
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get();

        $subjectFilters = [
            'q' => (string)$request?->input('q', ''),
            'category_id' => (string)$request?->input('category_id', ''),
            'status' => (string)$request?->input('status', ''),
            'sort' => (string)$request?->input('sort', ''),
            'date_from' => (string)$request?->input('date_from', ''),
            'date_to' => (string)$request?->input('date_to', ''),
        ];
        $subjectCategorySelectOptions = $categories
            ->map(static fn (object $category): array => [
                'value' => (string)$category->id,
                'label' => Str::limit((string)$category->ten, 48),
                'title' => (string)$category->ten,
            ])
            ->all();
        $subjectStatusSelectOptions = [
            ['value' => 'public', 'label' => 'Công khai'],
            ['value' => 'private', 'label' => 'Riêng tư'],
        ];
        $subjectSortSelectOptions = [
            ['value' => 'newest', 'label' => 'Mới nhất trước'],
            ['value' => 'oldest', 'label' => 'Cũ nhất trước'],
        ];
        $hasSubjectAdvancedFilters = '' !== $subjectFilters['date_from'] || '' !== $subjectFilters['date_to'];
        $subjectFilterQuery = array_filter(
            $subjectFilters,
            static fn (string $value): bool => '' !== $value
        );

        $allhocphan = DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->select(
                'id',
                'ma_monhoc AS mahocphan',
                'ten_monhoc AS tenhocphan',
                'so_tin_chi AS soTC'
            )
            ->get()
            ->toArray();

        $allBaiGiang = DB::table('table_center_baigiang')
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get();

        $allTaiLieu = DB::table('table_center_tailieu')
            ->orderBy('ten')
            ->get();

        $taiLieuSelectOptions = $allTaiLieu
            ->map(static fn (object $tl): array => [
                'value' => (string)($tl->file_path ?: $tl->file_name),
                'label' => (string)$tl->ten,
                'title' => (string)$tl->ten,
                'attributes' => [
                    'data-name' => (string)$tl->ten,
                ],
            ])
            ->all();

        $allDeThi = DB::table('table_center_de_thi')
            ->where('is_active', 1)
            ->orderBy('ten')
            ->get();

        $allCenterExams = DB::table('table_center_exam')
            ->where('status', 'published')
            ->orderBy('title')
            ->select('id', 'title AS ten', 'status')
            ->get();

        $allBaiTap = DB::table('table_center_bai_tap')
            ->where('is_program_snapshot', false)
            ->orderBy('ten')
            ->get();

        $certTemplates = DB::table('table_center_cert_template')
            ->orderBy('id')
            ->get();

        $allSubjects = DB::table('table_center_monhoc')
            ->orderBy('ten_monhoc')
            ->select('id', 'ten_monhoc')
            ->get();

        return compact(
            'subjects',
            'subjectStats',
            'categories',
            'subjectFilters',
            'subjectCategorySelectOptions',
            'subjectStatusSelectOptions',
            'subjectSortSelectOptions',
            'hasSubjectAdvancedFilters',
            'subjectFilterQuery',
            'allhocphan',
            'allBaiGiang',
            'allTaiLieu',
            'taiLieuSelectOptions',
            'allDeThi',
            'allCenterExams',
            'allBaiTap',
            'certTemplates',
            'allSubjects'
        );
    }

    /**
     * Check if a MonHoc code already exists.
     *
     * @param Request $request
     *
     * @return array
     */
    public function checkMa(Request $request): array
    {
        $ma = trim((string)$request->get('ma_monhoc', ''));
        $id = $request->get('id');

        if (0 === strlen($ma) || strlen($ma) > 50) {
            return ['exists' => false];
        }

        $query = DB::table('table_center_monhoc')->whereRaw('LOWER(ma_monhoc) = ?', [strtolower($ma)]);

        if ($id) {
            $query->where('id', '!=', $id);
        }

        return ['exists' => $query->exists()];
    }

    /**
     * Store a new MonHoc.
     *
     * @param Request $request
     *
     * @return array
     */
    public function store(Request $request): array
    {
        $maMonHoc = trim((string)$request->ma_monhoc);

        if (!$maMonHoc) {
            return [
                'success' => false,
                'message' => 'Mã môn học không được để trống.',
                'errors' => ['ma_monhoc' => 'Mã môn học không được để trống.'],
            ];
        }

        if (DB::table('table_center_monhoc')
                ->whereRaw('LOWER(ma_monhoc) = ?', [strtolower($maMonHoc)])
                ->exists()) {
            return [
                'success' => false,
                'message' => 'Mã môn học "' . $maMonHoc . '" đã tồn tại!',
                'errors' => ['ma_monhoc' => 'Mã môn học "' . $maMonHoc . '" đã tồn tại!'],
            ];
        }

        if ($uploadError = $this->curriculumUploadError($request)) {
            return ['success' => false, 'message' => $uploadError];
        }

        $sessionsJson = $this->buildSessionsJson($request);

        try {
            $giaoTrinhFiles = $this->handleGiaoTrinhFilesForStore($request);
        } catch (Throwable $e) {
            report($e);

            return ['success' => false, 'message' => 'Không thể tải file giáo trình lên kho lưu trữ. Vui lòng thử lại.'];
        }

        DB::table('table_center_monhoc')->insert([
            'ma_monhoc' => $maMonHoc,
            'ten_monhoc' => $request->ten_monhoc,
            'mo_ta' => $request->mo_ta,
            'so_tin_chi' => 0,
            'so_tiet_ly_thuyet' => 0,
            'so_tiet_thuc_hanh' => 0,
            'so_buoi' => $request->so_buoi ?? 0,
            'category_id' => $request->category_id ?: null,
            'is_active' => $request->is_active ?? 1,
            'sessions_json' => $sessionsJson ?: null,
            'giao_trinh_files' => implode(',', array_filter($giaoTrinhFiles)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'success' => true,
            'message' => 'Đã thêm môn học',
        ];
    }

    /**
     * Update an existing MonHoc.
     *
     * @param Request $request
     * @param int $id
     *
     * @return array
     */
    public function update(Request $request, int $id): array
    {
        $subject = DB::table('table_center_monhoc')->where('id', $id)->first();

        if (!$subject) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy môn học',
            ];
        }

        $maMonHoc = trim((string)$request->ma_monhoc);

        if (!$maMonHoc) {
            return [
                'success' => false,
                'message' => 'Mã môn học không được để trống.',
                'errors' => ['ma_monhoc' => 'Mã môn học không được để trống.'],
            ];
        }

        if (DB::table('table_center_monhoc')
                ->whereRaw('LOWER(ma_monhoc) = ?', [strtolower($maMonHoc)])
                ->where('id', '<>', $id)
                ->exists()) {
            return [
                'success' => false,
                'message' => 'Mã môn học "' . $maMonHoc . '" đã tồn tại!',
                'errors' => ['ma_monhoc' => 'Mã môn học "' . $maMonHoc . '" đã tồn tại!'],
            ];
        }

        if ($uploadError = $this->curriculumUploadError($request)) {
            return ['success' => false, 'message' => $uploadError];
        }

        $sessionsJson = $this->buildSessionsJson($request);

        $existingFiles = $subject->giao_trinh_files
            ? explode(',', $subject->giao_trinh_files)
            : [];

        $removeFiles = $request->input('remove_giao_trinh', []);

        if (!empty($removeFiles)) {
            $existingFiles = array_filter($existingFiles, function ($file) use ($removeFiles) {
                return !in_array(trim($file), $removeFiles);
            });
        }

        try {
            if ($request->hasFile('giao_trinh')) {
                foreach ($request->file('giao_trinh') as $file) {
                    $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                        . '-'
                        . time()
                        . '-'
                        . Str::lower(Str::random(6))
                        . '.'
                        . $file->getClientOriginalExtension();

                    $path = $file->storeAs('center_monhoc', $fileName, 'r2');

                    if (!$path) {
                        throw new RuntimeException('Không thể lưu file giáo trình: ' . $file->getClientOriginalName());
                    }
                    $publicUrl = Storage::disk('r2')->url($path);
                    $existingFiles[] = $publicUrl;

                    try {
                        DB::table('table_center_tailieu')->insert([
                            'ten' => $file->getClientOriginalName(),
                            'file_path' => $publicUrl,
                            'file_name' => $file->getClientOriginalName(),
                            'file_size' => $file->getSize(),
                            'loai' => 'doc',
                            'is_public' => 1,
                            'uploaded_by' => session('emailtrungtam'),
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } catch (Exception $e) {
                    }
                }
            }
        } catch (Throwable $e) {
            report($e);

            return ['success' => false, 'message' => 'Không thể tải file giáo trình lên kho lưu trữ. Vui lòng thử lại.'];
        }

        $libFiles = array_merge(
            (array)$request->input('add_giao_trinh_lib', []),
            (array)$request->input('existing_giao_trinh', [])
        );

        foreach ($libFiles as $libFile) {
            if ($libFile && !in_array($libFile, $existingFiles)) {
                $existingFiles[] = $libFile;
            }
        }

        DB::table('table_center_monhoc')
            ->where('id', $id)
            ->update([
                'ma_monhoc' => $maMonHoc,
                'ten_monhoc' => $request->ten_monhoc,
                'mo_ta' => $request->mo_ta,
                'so_tin_chi' => 0,
                'so_tiet_ly_thuyet' => 0,
                'so_tiet_thuc_hanh' => 0,
                'so_buoi' => $request->so_buoi ?? 0,
                'category_id' => $request->category_id ?: null,
                'is_active' => $request->is_active ?? 1,
                'sessions_json' => $sessionsJson ?: null,
                'giao_trinh_files' => implode(',', array_filter($existingFiles)),
                'updated_at' => now(),
            ]);

        return [
            'success' => true,
            'message' => 'Đã cập nhật môn học',
        ];
    }

    /**
     * Delete an existing MonHoc.
     *
     * @param int $id
     *
     * @return array
     */
    public function destroy(int $id): array
    {
        $linkedPrograms = DB::table('table_center_program_hocphan AS ph')
            ->join('table_center_program AS p', 'ph.program_id', '=', 'p.id')
            ->where('ph.id_hocphan', $id)
            ->whereNull('p.deleted_at')
            ->pluck('p.ten')
            ->toArray();

        if (!empty($linkedPrograms)) {
            return [
                'success' => false,
                'message' => '⚠️ Không thể xóa! Môn học đang được sử dụng trong: '
                    . implode(', ', $linkedPrograms)
                    . '. Hãy xóa ra khỏi chương trình trước.',
                'level' => 'danger',
            ];
        }

        DB::table('table_center_monhoc')->where('id', $id)->delete();

        return [
            'success' => true,
            'message' => 'Đã xóa',
        ];
    }

    /**
     * Toggle the status of a MonHoc.
     *
     * @param int $id
     *
     * @return array
     */
    public function toggleStatus(int $id): array
    {
        $subject = DB::table('table_center_monhoc')->where('id', $id)->first();

        if (!$subject) {
            return [
                'success' => false,
                'message' => 'Không tìm thấy môn học',
            ];
        }

        $newStatus = 1 == $subject->is_active ? 0 : 1;
        DB::table('table_center_monhoc')->where('id', $id)->update(['is_active' => $newStatus, 'updated_at' => now()]);

        return [
            'success' => true,
            'is_active' => $newStatus,
            'message' => 'Đã cập nhật trạng thái',
        ];
    }

    /**
     * Build the serialized lesson content and store newly uploaded items.
     *
     * @param Request $request
     *
     * @return string|null
     */
    protected function buildSessionsJson(Request $request): ?string
    {
        $sessionsJson = $request->sessions_json;

        if (!$sessionsJson) {
            return null;
        }

        $sessions = json_decode($sessionsJson, true);

        if (!is_array($sessions)) {
            return null;
        }

        foreach ($sessions as &$session) {
            if (!isset($session['comps']) || !is_array($session['comps'])) {
                continue;
            }

            foreach ($session['comps'] as &$comp) {
                if (empty($comp['upload_key']) || !$request->hasFile($comp['upload_key'])) {
                    continue;
                }

                $file = $request->file($comp['upload_key']);

                $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '-'
                    . time()
                    . '-'
                    . Str::lower(Str::random(6))
                    . '.'
                    . $file->getClientOriginalExtension();

                $path = $file->storeAs('center_monhoc', $fileName, 'r2');
                $publicUrl = Storage::disk('r2')->url($path);

                $comp['url'] = $publicUrl;
                $comp['source'] = 'upload';

                $typeMap = [
                    'video' => 'table_center_baigiang',
                    'audio' => 'table_center_baigiang',
                    'scorm' => 'table_center_baigiang',
                    'xapi' => 'table_center_baigiang',
                    'doc' => 'table_center_tailieu',
                ];

                $table = $typeMap[$comp['type']] ?? null;

                if ($table) {
                    $data = [
                        'ten' => $comp['name'] ?: $file->getClientOriginalName(),
                        'file_path' => $publicUrl,
                        'file_name' => $file->getClientOriginalName(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if ('table_center_baigiang' === $table) {
                        $data['loai'] = $comp['type'];
                        $data['url'] = $publicUrl;
                        $data['storage_type'] = 'public';
                        $data['is_active'] = 1;
                    } else {
                        $data['loai'] = $comp['type'];
                        $data['file_size'] = $file->getSize();
                        $data['uploaded_by'] = session('emailtrungtam');
                    }

                    try {
                        $insertedId = DB::table($table)->insertGetId($data);
                        $comp['source'] = 'library';
                        $comp['sourceId'] = $insertedId;
                    } catch (Exception $e) {
                    }
                }
            }
        }

        return json_encode($sessions, JSON_UNESCAPED_UNICODE);
    }

    /**
     * Check whether every selected curriculum file reached the server.
     *
     * @param Request $request
     *
     * @return string|null
     */
    protected function curriculumUploadError(Request $request): ?string
    {
        $expected = $request->input('expected_giao_trinh_count');

        if (null === $expected) {
            return null;
        }

        $files = $request->file('giao_trinh', []);
        $files = is_array($files) ? $files : [$files];

        foreach ($files as $file) {
            if ($file instanceof UploadedFile && !$file->isValid()) {
                if (UPLOAD_ERR_INI_SIZE === $file->getError() || UPLOAD_ERR_FORM_SIZE === $file->getError()) {
                    return 'File giáo trình vượt quá giới hạn tải lên của máy chủ (' . ini_get('upload_max_filesize') . '). Vui lòng chọn file nhỏ hơn hoặc tăng giới hạn upload trên máy chủ.';
                }

                return 'Không thể nhận file giáo trình: ' . $file->getErrorMessage();
            }
        }

        $received = count(array_filter($files, static fn ($file): bool => $file instanceof UploadedFile && $file->isValid()));

        return $received === (int)$expected
            ? null
            : 'Trình duyệt đã chọn ' . (int)$expected . ' file giáo trình nhưng máy chủ chỉ nhận được ' . $received . ' file. Vui lòng kiểm tra giới hạn dung lượng tải lên của máy chủ rồi thử lại.';
    }

    /**
     * @param Request $request
     *
     * @return array
     */
    protected function handleGiaoTrinhFilesForStore(Request $request): array
    {
        $giaoTrinh = [];

        if ($request->hasFile('giao_trinh')) {
            foreach ($request->file('giao_trinh') as $file) {
                $fileName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
                    . '-'
                    . time()
                    . '-'
                    . Str::lower(Str::random(6))
                    . '.'
                    . $file->getClientOriginalExtension();

                $path = $file->storeAs('center_monhoc', $fileName, 'r2');

                if (!$path) {
                    throw new RuntimeException('Không thể lưu file giáo trình: ' . $file->getClientOriginalName());
                }
                $publicUrl = Storage::disk('r2')->url($path);
                $giaoTrinh[] = $publicUrl;

                try {
                    DB::table('table_center_tailieu')->insert([
                        'ten' => $file->getClientOriginalName(),
                        'file_path' => $publicUrl,
                        'file_name' => $file->getClientOriginalName(),
                        'file_size' => $file->getSize(),
                        'loai' => 'doc',
                        'is_public' => 1,
                        'uploaded_by' => session('emailtrungtam'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } catch (Exception $e) {
                }
            }
        }

        $libFiles = array_merge(
            (array)$request->input('add_giao_trinh_lib', []),
            (array)$request->input('existing_giao_trinh', [])
        );

        foreach ($libFiles as $libFile) {
            if ($libFile && !in_array($libFile, $giaoTrinh)) {
                $giaoTrinh[] = $libFile;
            }
        }

        return $giaoTrinh;
    }
}
