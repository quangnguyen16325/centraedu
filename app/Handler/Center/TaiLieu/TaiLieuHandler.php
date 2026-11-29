<?php

namespace App\Handler\Center\TaiLieu;

use App\Constants\TaiLieuConstants;
use App\Repository\Center\TaiLieuRepository;
use App\Services\Center\CenterOfficePreviewService;
use App\Services\Center\CenterPdfPreviewService;
use App\Services\Center\CurriculumArchiveUploadService;
use App\Services\Center\CurriculumMaterialArchiveService;
use App\Validators\Request\TaiLieuValidator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TaiLieuHandler
{
    private string $table = 'table_center_tailieu';

    public function __construct(
        private readonly TaiLieuValidator $validator,
        private readonly TaiLieuRepository $repository,
        private readonly CenterPdfPreviewService $pdfPreviewService,
        private readonly CenterOfficePreviewService $officePreviewService,
        private readonly CurriculumMaterialArchiveService $curriculumMaterialArchiveService,
        private readonly CurriculumArchiveUploadService $curriculumArchiveUploadService
    ) {
    }

    /**
     * Build view data for the document library index.
     *
     * @param array $rawInput
     *
     * @return array
     */
    public function getIndexViewData(array $rawInput): array
    {
        $filters = [
            'loai' => $rawInput['loai'] ?? null,
            'search' => $rawInput['search'] ?? null,
            'sort' => $rawInput['sort'] ?? 'created_at',
            'dir' => $rawInput['dir'] ?? 'desc',
        ];
        $perPage = (int)($rawInput['per_page'] ?? 20);

        if (!in_array($perPage, [20, 50, 100], true)) {
            $perPage = 20;
        }

        $materials = $this->getPaginated($filters, $perPage);
        $usageCounts = $this->repository->getProgramUsageCounts(
            $materials->getCollection()->pluck('id')->map(fn ($id) => (int)$id)->all()
        );
        $typeCounts = $this->getTypeCounts();

        return [
            'materials' => $materials,
            'usageCounts' => $usageCounts,
            'typeCounts' => $typeCounts,
            'stats' => $this->getDashboardStats(),
            'filters' => $filters,
            'loai' => $filters['loai'],
            'search' => $filters['search'],
            'allCount' => $typeCounts['all'] ?? 0,
            'videoCount' => $typeCounts[TaiLieuConstants::TYPE_VIDEO] ?? 0,
            'audioCount' => $typeCounts[TaiLieuConstants::TYPE_AUDIO] ?? 0,
            'pdfCount' => $typeCounts[TaiLieuConstants::TYPE_PDF] ?? 0,
            'pptCount' => $typeCounts[TaiLieuConstants::TYPE_PPT] ?? 0,
            'youtubeCount' => $typeCounts[TaiLieuConstants::TYPE_YOUTUBE] ?? 0,
            'driveCount' => $typeCounts[TaiLieuConstants::TYPE_DRIVE] ?? 0,
            'flashcardCount' => $typeCounts[TaiLieuConstants::TYPE_FLASHCARD] ?? 0,
            'dialogueCount' => $typeCounts[TaiLieuConstants::TYPE_DIALOGUE] ?? 0,
            'vocabularyCount' => $typeCounts[TaiLieuConstants::TYPE_VOCABULARY] ?? 0,
            'scormCount' => $typeCounts[TaiLieuConstants::TYPE_SCORM] ?? 0,
            'xapiCount' => $typeCounts[TaiLieuConstants::TYPE_XAPI] ?? 0,
            'homeworkTemplateCount' => $typeCounts[TaiLieuConstants::TYPE_HOMEWORK_TEMPLATE] ?? 0,
            'speakingPromptCount' => $typeCounts[TaiLieuConstants::TYPE_SPEAKING_PROMPT] ?? 0,
            'aiPromptCount' => $typeCounts[TaiLieuConstants::TYPE_AI_PROMPT] ?? 0,
            'wordCount' => $typeCounts[TaiLieuConstants::TYPE_WORD] ?? 0,
            'excelCount' => $typeCounts[TaiLieuConstants::TYPE_EXCEL] ?? 0,
            'imageCount' => $typeCounts[TaiLieuConstants::TYPE_IMAGE] ?? 0,
            'archiveCount' => $typeCounts[TaiLieuConstants::TYPE_ARCHIVE] ?? 0,
            'otherCount' => $typeCounts[TaiLieuConstants::TYPE_OTHER] ?? 0,
            'categories' => $this->getCategories(),
            'perPage' => $perPage,
        ];
    }

    /**
     * @param array $filters
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function getPaginated(array $filters, int $perPage = 20): LengthAwarePaginator
    {
        $query = DB::table("{$this->table} AS t")
            ->select('t.*');

        if (!empty($filters['loai'])) {
            $loai = $filters['loai'];

            if (
                in_array($loai, [
                TaiLieuConstants::TYPE_FLASHCARD, TaiLieuConstants::TYPE_DIALOGUE,
                TaiLieuConstants::TYPE_VOCABULARY, TaiLieuConstants::TYPE_XAPI,
                TaiLieuConstants::TYPE_HOMEWORK_TEMPLATE, TaiLieuConstants::TYPE_SPEAKING_PROMPT,
                TaiLieuConstants::TYPE_AI_PROMPT,
                ], true)
            ) {
                $query->where('t.loai', $loai);
            } elseif (TaiLieuConstants::TYPE_VIDEO === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_VIDEO)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->whereRaw(
                              'LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) IN (?, ?, ?, ?, ?)',
                              ['mp4', 'webm', 'ogg', 'avi', 'mkv']
                          );
                      });
                });
            } elseif (TaiLieuConstants::TYPE_AUDIO === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_AUDIO)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->whereRaw(
                              'LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) IN (?, ?, ?, ?, ?)',
                              ['mp3', 'wav', 'ogg', 'm4a', 'flac']
                          );
                      });
                });
            } elseif (TaiLieuConstants::TYPE_PPT === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_PPT)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->whereRaw('LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) IN (?, ?)', ['ppt', 'pptx']);
                      });
                });
            } elseif (TaiLieuConstants::TYPE_SCORM === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_SCORM)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->whereRaw('LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) IN (?, ?, ?)', ['zip', 'rar', '7z'])
                            ->where('t.ten', 'LIKE', '%SCORM%');
                      });
                });
            } elseif (TaiLieuConstants::TYPE_YOUTUBE === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_YOUTUBE)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->where(function ($q4) {
                              $q4->where('t.file_path', 'LIKE', '%youtube.com%')->orWhere('t.file_path', 'LIKE', '%youtu.be%');
                          });
                      });
                });
            } elseif (TaiLieuConstants::TYPE_DRIVE === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_DRIVE)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })->where('t.file_path', 'LIKE', '%drive.google.com%');
                      });
                });
            } elseif (TaiLieuConstants::TYPE_PDF === $loai) {
                $query->where(function ($q) {
                    $q->where('t.loai', TaiLieuConstants::TYPE_PDF)
                      ->orWhere(function ($q2) {
                          $q2->where(function ($q3) {
                              $q3->whereNull('t.loai')->orWhere('t.loai', '')->orWhereNotIn('t.loai', TaiLieuConstants::ALL_TYPES);
                          })
                          ->whereRaw(
                              'LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) NOT IN (?, ?, ?, ?, ?, ?, ?, ?)',
                              ['mp4', 'webm', 'ogg', 'avi', 'mkv', 'mp3', 'wav', 'flac']
                          )
                          ->whereRaw('LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) NOT IN (?, ?)', ['ppt', 'pptx'])
                          ->where(function ($q4) {
                              $q4->whereRaw('LOWER(SUBSTRING_INDEX(t.file_name, ".", -1)) NOT IN (?, ?, ?)', ['zip', 'rar', '7z'])
                                 ->orWhere('t.ten', 'NOT LIKE', '%SCORM%');
                          });
                      });
                });
            } else {
                $query->where('t.loai', $loai);
            }
        }

        if (!empty($filters['search'])) {
            $query->where(function ($q) use ($filters) {
                $q->where('t.ten', 'LIKE', "%{$filters['search']}%")
                  ->orWhere('t.file_name', 'LIKE', "%{$filters['search']}%");
            });
        }

        $sortField = $filters['sort'] ?? 'created_at';
        $sortDir = $filters['dir'] ?? 'desc';
        $allowed = ['ten', 'loai', 'file_size', 'download_count', 'created_at'];

        if (!in_array($sortField, $allowed)) {
            $sortField = 'created_at';
        }

        return $query->orderBy("t.{$sortField}", $sortDir)->paginate($perPage);
    }

    /**
     * @return array
     */
    public function getTypeCounts(): array
    {
        $all = DB::table($this->table)->get();

        $counts = [
            'all' => $all->count(),
            'video' => 0, 'audio' => 0, 'pdf' => 0, 'ppt' => 0,
            'youtube' => 0, 'drive' => 0, 'flashcard' => 0, 'dialogue' => 0,
            'vocabulary' => 0, 'scorm' => 0, 'xapi' => 0, 'homework_template' => 0,
            'speaking_prompt' => 0, 'ai_prompt' => 0,
        ];

        foreach ($all as $item) {
            $loai = trim((string)($item->loai ?? ''));
            $filePath = (string)($item->file_path ?? '');
            $fileName = (string)($item->file_name ?? '');
            $ten = (string)($item->ten ?? '');
            $ext = strtolower(pathinfo($fileName ?: $filePath, PATHINFO_EXTENSION));
            $ext = explode('?', $ext)[0];

            if (in_array($loai, TaiLieuConstants::ALL_TYPES, true)) {
                $counts[$loai]++;
                continue;
            }

            if (str_contains($filePath, 'youtube.com') || str_contains($filePath, 'youtu.be')) {
                $counts[TaiLieuConstants::TYPE_YOUTUBE]++;
            } elseif (str_contains($filePath, 'drive.google.com')) {
                $counts[TaiLieuConstants::TYPE_DRIVE]++;
            } elseif (in_array($ext, ['mp4', 'webm', 'ogg', 'avi', 'mkv']) || 'video' === $loai) {
                $counts[TaiLieuConstants::TYPE_VIDEO]++;
            } elseif (in_array($ext, ['mp3', 'wav', 'm4a', 'flac']) || 'audio' === $loai) {
                $counts[TaiLieuConstants::TYPE_AUDIO]++;
            } elseif (in_array($ext, ['ppt', 'pptx']) || 'ppt' === $loai) {
                $counts[TaiLieuConstants::TYPE_PPT]++;
            } elseif (in_array($ext, ['zip', 'rar', '7z']) && str_contains(strtoupper($ten), 'SCORM')) {
                $counts[TaiLieuConstants::TYPE_SCORM]++;
            } else {
                $counts[TaiLieuConstants::TYPE_PDF]++;
            }
        }

        return $counts;
    }

    /**
     * @return array
     */
    public function getDashboardStats(): array
    {
        $totalSize = DB::table($this->table)->sum('file_size');

        $byTypeRaw = DB::table($this->table)->get();
        $statsByType = [];

        foreach ($byTypeRaw as $item) {
            $ext = strtolower(pathinfo($item->file_name, PATHINFO_EXTENSION));
            $type = $item->loai;

            if (in_array($ext, ['zip', 'rar', '7z', 'tar', 'gz'])) {
                if (!str_contains(strtoupper($item->ten), 'SCORM')) {
                    $type = 'archive';
                } else {
                    $type = 'other';
                }
            }

            if (!isset($statsByType[$type])) {
                $statsByType[$type] = ['loai' => $type, 'cnt' => 0, 'total_size' => 0];
            }

            $statsByType[$type]['cnt']++;
            $statsByType[$type]['total_size'] += $item->file_size;
        }

        $byType = collect(array_values($statsByType));

        $recentCount = DB::table($this->table)
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        $topDownloaded = DB::table($this->table)
            ->where('download_count', '>', 0)
            ->orderByDesc('download_count')
            ->limit(5)
            ->get(['ten', 'loai', 'download_count']);

        $uploadTrend = DB::table($this->table)
            ->where('created_at', '>=', now()->subDays(30))
            ->select(DB::raw('DATE(created_at) as ngay'), DB::raw('COUNT(*) as cnt'))
            ->groupBy('ngay')
            ->orderBy('ngay')
            ->get();

        return [
            'total_size' => $totalSize,
            'by_type' => $byType,
            'recent_count' => $recentCount,
            'top_downloaded' => $topDownloaded,
            'upload_trend' => $uploadTrend,
        ];
    }

    /**
     * @return Collection
     */
    public function getCategories(): Collection
    {
        return DB::table('table_center_category')
            ->whereIn('loai', ['tai_lieu', 'general'])
            ->where('is_active', 1)
            ->orderBy('thu_tu')
            ->orderBy('ten')
            ->get();
    }

    /**
     * @param int $id
     *
     * @return object|null
     */
    public function find(int $id): ?object
    {
        return DB::table($this->table)->where('id', $id)->first();
    }

    /**
     * @param UploadedFile $file
     * @param array $input
     *
     * @return array
     */
    public function processUpload(?UploadedFile $file, array $input, string|null $uploadedBy = null): array
    {
        $input = $this->validator->validateUpload(array_merge($input, [
            'file' => $file,
        ]));

        $inputLoai = $input['loai'] ?? '';
        if ('url' === ($input['attach_method'] ?? null)) {
            $file = null;
        }

        if ($file instanceof UploadedFile) {
            $fileName = $file->getClientOriginalName();
            $fileSize = $file->getSize();

            $extMap = [
                'pdf' => 'pdf', 'doc' => 'word', 'docx' => 'word',
                'ppt' => 'ppt', 'pptx' => 'ppt',
                'xls' => 'excel', 'xlsx' => 'excel',
                'jpg' => 'image', 'jpeg' => 'image', 'png' => 'image', 'gif' => 'image', 'webp' => 'image',
                'mp4' => 'video', 'webm' => 'video', 'ogg' => 'video', 'avi' => 'video', 'mkv' => 'video',
                'mp3' => 'audio', 'wav' => 'audio', 'm4a' => 'audio',
                'zip' => 'archive', 'rar' => 'archive', '7z' => 'archive',
            ];

            $extension = strtolower($file->getClientOriginalExtension());
            $type = $extMap[$extension] ?? TaiLieuConstants::TYPE_OTHER;

            if ('zip' === $extension && ($input['is_scorm'] ?? false)) {
                $type = TaiLieuConstants::TYPE_SCORM;
            }

            $path = $file->store('center_tailieu', 'r2');
            $publicUrl = Storage::disk('r2')->url($path);
        } else {
            $publicUrl = trim((string)($input['url'] ?? $input['link'] ?? $input['file_path'] ?? ''));
            $fileName = $input['file_name'] ?? $publicUrl;
            $fileSize = 0;
            $type = !empty($inputLoai) ? $inputLoai : TaiLieuConstants::TYPE_OTHER;

            if (str_contains($publicUrl, 'youtube.com') || str_contains($publicUrl, 'youtu.be')) {
                $type = TaiLieuConstants::TYPE_YOUTUBE;
            } elseif (str_contains($publicUrl, 'drive.google.com')) {
                $type = TaiLieuConstants::TYPE_DRIVE;
            }
        }

        if (!empty($inputLoai)) {
            $type = $inputLoai;
        }

        $payload = null;

        if (TaiLieuConstants::TYPE_FLASHCARD === $type && isset($input['flashcards'])) {
            $payload = json_encode(['cards' => array_values($input['flashcards'])], JSON_UNESCAPED_UNICODE);
        } elseif (TaiLieuConstants::TYPE_VOCABULARY === $type && isset($input['vocabulary'])) {
            $payload = json_encode(['words' => array_values($input['vocabulary'])], JSON_UNESCAPED_UNICODE);
        } elseif (isset($input['payload'])) {
            $payload = is_array($input['payload']) || is_object($input['payload'])
                ? json_encode($input['payload'], JSON_UNESCAPED_UNICODE)
                : (string)$input['payload'];
        } elseif (isset($input['content_text'])) {
            $payload = json_encode(['content' => $input['content_text']], JSON_UNESCAPED_UNICODE);
        }

        $finalTen = $input['ten'];
        if (TaiLieuConstants::TYPE_SCORM === $type && !str_starts_with($finalTen, '[SCORM]')) {
            $finalTen = '[SCORM] ' . $finalTen;
        }

        $data = [
            'ten' => $finalTen,
            'mo_ta' => $input['mo_ta'] ?? null,
            'payload' => $payload,
            'loai' => $type,
            'file_path' => $publicUrl,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'uploaded_by' => $uploadedBy ?: session('emailtrungtam'),
            'monhoc_id' => ($input['monhoc_id'] ?? null) ?: null,
            'program_id' => ($input['program_id'] ?? null) ?: null,
            'is_public' => array_key_exists('is_public', $input) ? (int)(bool)$input['is_public'] : 1,
            'category_id' => ($input['category_id'] ?? null) ?: null,
        ];

        $id = $this->repository->store($data);

        return ['id' => $id, 'url' => $publicUrl];
    }

    /**
     * Import individual curriculum documents from a ZIP upload.
     *
     * @param UploadedFile $file
     * @param array $input
     *
     * @return array
     */
    public function importCurriculumArchive(UploadedFile $file, array $input): array
    {
        $this->validator->validateUpload(array_merge($input, ['file' => $file]));

        return $this->curriculumMaterialArchiveService->import($file, (string)session('emailtrungtam'));
    }

    /**
     * Prepare a direct ZIP upload to R2.
     *
     * @param string $name
     * @param int $size
     *
     * @return array
     */
    public function initiateCurriculumArchive(string $name, int $size): array
    {
        return $this->curriculumArchiveUploadService->initiate((string)session('email'), $name, $size);
    }

    /**
     * Queue extraction after the ZIP reaches R2.
     *
     * @param string $id
     *
     * @return void
     */
    public function enqueueCurriculumArchive(string $id): void
    {
        $this->curriculumArchiveUploadService->enqueue($id, (string)session('email'));
    }

    /**
     * Read curriculum archive processing status.
     *
     * @param string $id
     *
     * @return array
     */
    public function curriculumArchiveStatus(string $id): array
    {
        return $this->curriculumArchiveUploadService->status($id, (string)session('email'));
    }

    /**
     * Update an existing document and optionally replace its file.
     *
     * @param int $id
     * @param array $input
     * @param UploadedFile|null $file
     * @param string|null $uploadedBy
     *
     * @return void
     */
    public function processUpdate(
        int $id,
        array $input,
        UploadedFile|null $file = null,
        string|null $uploadedBy = null
    ): void {
        $input = $this->validator->validateUpdate(array_merge($input, [
            'file' => $file,
        ]));
        if ('url' === ($input['attach_method'] ?? null)) {
            $file = null;
        }

        $item = $this->repository->find($id);
        $shouldDeleteOldFile = false;

        if (!$item) {
            abort(404);
        }

        $originalVocabularyFile = TaiLieuConstants::TYPE_VOCABULARY === ($input['loai'] ?? $item->loai)
            && 'file' === ($input['attach_method'] ?? '')
            && 'original' === ($input['vocabulary_file_mode'] ?? 'table');
        if ($originalVocabularyFile && !$file && (empty($item->file_path) || preg_match('~^https?://~', (string)($item->file_name ?? '')))) {
            throw ValidationException::withMessages(['file' => 'Vui lòng chọn file từ vựng để giữ nguyên bản gốc.']);
        }

        $data = [
            'ten' => $input['ten'] ?? $item->ten,
            'mo_ta' => array_key_exists('mo_ta', $input) ? $input['mo_ta'] : $item->mo_ta,
            'uploaded_by' => $uploadedBy ?: ($item->uploaded_by ?? session('emailtrungtam')),
            'monhoc_id' => ($input['monhoc_id'] ?? null) ?: null,
            'program_id' => ($input['program_id'] ?? null) ?: null,
            'category_id' => ($input['category_id'] ?? null) ?: null,
        ];

        if (!empty($input['loai'])) {
            $data['loai'] = $input['loai'];
        }

        if (TaiLieuConstants::TYPE_FLASHCARD === ($input['loai'] ?? $item->loai) && isset($input['flashcards'])) {
            $data['payload'] = json_encode(['cards' => array_values($input['flashcards'])], JSON_UNESCAPED_UNICODE);
            $data['file_path'] = '';
            $data['file_name'] = '';
            $data['file_size'] = 0;
        } elseif (TaiLieuConstants::TYPE_VOCABULARY === ($input['loai'] ?? $item->loai) && isset($input['vocabulary'])) {
            $data['payload'] = json_encode(['words' => array_values($input['vocabulary'])], JSON_UNESCAPED_UNICODE);
            $data['file_path'] = '';
            $data['file_name'] = '';
            $data['file_size'] = 0;
        } elseif (TaiLieuConstants::TYPE_VOCABULARY === ($input['loai'] ?? $item->loai) && 'content' === ($input['attach_method'] ?? '') && 'text' === ($input['vocabulary_input_mode'] ?? 'table')) {
            $data['payload'] = json_encode(['content' => $input['content_text']], JSON_UNESCAPED_UNICODE);
            $data['file_path'] = '';
            $data['file_name'] = '';
            $data['file_size'] = 0;
        } elseif ($originalVocabularyFile) {
            $data['payload'] = null;
        } elseif (TaiLieuConstants::TYPE_VOCABULARY === ($input['loai'] ?? $item->loai) && 'url' === ($input['attach_method'] ?? '')) {
            $data['payload'] = null;
        } elseif (TaiLieuConstants::TYPE_FLASHCARD === ($input['loai'] ?? $item->loai) && 'url' === ($input['attach_method'] ?? '')) {
            $data['payload'] = null;
        } elseif (TaiLieuConstants::TYPE_DIALOGUE === ($input['loai'] ?? $item->loai) && 'content' === ($input['attach_method'] ?? '')) {
            $data['payload'] = json_encode(['content' => $input['content_text']], JSON_UNESCAPED_UNICODE);
        } elseif (TaiLieuConstants::TYPE_DIALOGUE === ($input['loai'] ?? $item->loai) && 'url' === ($input['attach_method'] ?? '')) {
            $content = trim((string)($input['content_text'] ?? ''));
            $data['payload'] = '' === $content ? null : json_encode(['content' => $content], JSON_UNESCAPED_UNICODE);
        } elseif (TaiLieuConstants::TYPE_DIALOGUE === ($input['loai'] ?? $item->loai) && 'file' === ($input['attach_method'] ?? '') && array_key_exists('content_text', $input)) {
            $content = trim((string)$input['content_text']);
            $data['payload'] = '' === $content ? null : json_encode(['content' => $content], JSON_UNESCAPED_UNICODE);
        } elseif (isset($input['payload'])) {
            $data['payload'] = is_array($input['payload']) || is_object($input['payload'])
                ? json_encode($input['payload'], JSON_UNESCAPED_UNICODE)
                : (string)$input['payload'];
        } elseif (isset($input['content_text'])) {
            $data['payload'] = json_encode(['content' => $input['content_text']], JSON_UNESCAPED_UNICODE);
        }

        if (array_key_exists('is_public', $input)) {
            $data['is_public'] = (int)(bool)$input['is_public'];
        }

        if ($file instanceof UploadedFile) {
            $result = $this->processUpload($file, array_merge($input, [
                'ten' => $data['ten'],
                'mo_ta' => $data['mo_ta'],
                'monhoc_id' => $data['monhoc_id'] ?? null,
                'program_id' => $data['program_id'] ?? null,
                'is_public' => $data['is_public'] ?? 1,
                'category_id' => $data['category_id'] ?? null,
            ]), $data['uploaded_by']);

            $fresh = $this->repository->find((int)$result['id']);

            if ($fresh) {
                $data['loai'] = $fresh->loai;
                $data['file_path'] = $fresh->file_path;
                $data['file_name'] = $fresh->file_name;
                $data['file_size'] = $fresh->file_size;
                if (in_array($fresh->loai, [TaiLieuConstants::TYPE_DIALOGUE, TaiLieuConstants::TYPE_VOCABULARY], true)) {
                    $data['payload'] = $fresh->payload;
                }
                $this->repository->delete($fresh->id);
                $shouldDeleteOldFile = true;
            }
        } elseif (('url' === ($input['attach_method'] ?? '')) && !empty($input['url'])) {
            $newUrl = trim((string)$input['url']);
            $data['file_path'] = $newUrl;
            $data['file_name'] = $newUrl;
            $data['file_size'] = 0;

            if (empty($input['loai'])) {
                if (str_contains($newUrl, 'youtube.com') || str_contains($newUrl, 'youtu.be')) {
                    $data['loai'] = TaiLieuConstants::TYPE_YOUTUBE;
                } elseif (str_contains($newUrl, 'drive.google.com')) {
                    $data['loai'] = TaiLieuConstants::TYPE_DRIVE;
                }
            }
        }

        $this->repository->update($id, $data);

        if ($shouldDeleteOldFile) {
            $this->deleteStoredFile($item);
        }
    }

    /**
     * @param int $id
     *
     * @return StreamedResponse|RedirectResponse
     */
    public function getDownloadResponse(int $id): StreamedResponse|RedirectResponse
    {
        $item = $this->find($id);

        if (!$item || !$item->file_path) {
            return abort(404);
        }

        $this->incrementDownload($id);
        $r2Url = config('filesystems.disks.r2.url');
        $isR2 = str_contains($item->file_path, 'r2.cloudflarestorage.com') || ($r2Url && str_contains($item->file_path, $r2Url));

        if ($isR2) {
            $path = $item->file_path;

            if ($r2Url) {
                $path = str_replace($r2Url . '/', '', $path);
            }

            if (str_contains($path, '://')) {
                $parts = parse_url($path);
                $path = ltrim($parts['path'] ?? '', '/');
            }

            return Storage::disk('r2')->download($path, $item->file_name ?: $item->ten);
        }

        $localPath = str_replace('/storage/', '', $item->file_path);

        if (Storage::disk('public')->exists($localPath)) {
            return Storage::disk('public')->download($localPath, $item->file_name ?: $item->ten);
        }

        return redirect($item->file_path);
    }

    /**
     * Stream a PDF through the application for the in-app reader.
     *
     * @param int $id
     *
     * @return StreamedResponse
     */
    public function getPdfPreviewResponse(int $id): StreamedResponse
    {
        return $this->pdfPreviewService->preview($id);
    }

    /**
     * Render an Office document for in-app reading.
     *
     * @param int $id
     *
     * @return Response|StreamedResponse
     */
    public function getOfficePreviewResponse(int $id): Response|StreamedResponse
    {
        return $this->officePreviewService->preview($id);
    }

    /**
     * @param int $id
     *
     * @return bool
     */
    public function destroy(int $id): bool
    {
        $item = DB::table($this->table)->where('id', $id)->first();

        if ($item && $item->file_path) {
            $r2Url = config('filesystems.disks.r2.url');
            $isR2 = str_contains($item->file_path, 'r2.cloudflarestorage.com') || ($r2Url && str_contains($item->file_path, $r2Url));

            if ($isR2) {
                $relative = $item->file_path;

                if ($r2Url) {
                    $relative = str_replace($r2Url . '/', '', $relative);
                }

                if (str_contains($relative, 'center_tailieu/scorm/')) {
                    $parts = explode('/', $relative);

                    if (count($parts) >= 3) {
                        $dir = $parts[0] . '/' . $parts[1] . '/' . $parts[2];
                        Storage::disk('r2')->deleteDirectory($dir);
                    } else {
                        Storage::disk('r2')->delete($relative);
                    }
                } else {
                    Storage::disk('r2')->delete($relative);
                }
            } else {
                $storagePath = str_replace('/storage/', '', $item->file_path);
                Storage::disk('public')->delete($storagePath);
            }
        }

        return DB::table($this->table)->where('id', $id)->delete() > 0;
    }

    /**
     * @param int $id
     *
     * @return void
     */
    public function incrementDownload(int $id): void
    {
        DB::table($this->table)->where('id', $id)->increment('download_count');
    }

    /**
     * Update a material record.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data) > 0;
    }

    /**
     * @param object $item
     *
     * @return void
     */
    private function deleteStoredFile(object $item): void
    {
        if (!$item->file_path) {
            return;
        }

        $r2Url = config('filesystems.disks.r2.url');
        $isR2 = str_contains($item->file_path, 'r2.cloudflarestorage.com') || ($r2Url && str_contains($item->file_path, $r2Url));

        if ($isR2) {
            $relative = $item->file_path;

            if ($r2Url) {
                $relative = str_replace($r2Url . '/', '', $relative);
            }

            Storage::disk('r2')->delete($relative);

            return;
        }

        $storagePath = str_replace('/storage/', '', $item->file_path);
        Storage::disk('public')->delete($storagePath);
    }

    /**
     * @param array $data
     *
     * @return int
     */
    private function store(array $data): int
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();

        return DB::table($this->table)->insertGetId($data);
    }
}
