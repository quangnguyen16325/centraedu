<?php

namespace App\Handler\Center;

use App\Constants\SupportRequestConstants;
use App\Repository\Center\SupportRequestRepository;
use App\Services\Center\SupportCategoryService;
use App\Validators\Request\SupportRequestValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupportRequestHandler
{
    public function __construct(
        private readonly SupportRequestRepository $repository,
        private readonly SupportRequestValidator $validator,
        private readonly SupportCategoryService $categoryService
    ) {
    }

    /**
     * Get index data for view.
     *
     * @param Request|array $filters
     * @param string|null $createdByFilter
     *
     * @return array
     */
    public function getIndexData(Request|array $filters, ?string $createdByFilter = null): array
    {
        if ($filters instanceof Request) {
            $filters = $this->validateFilters($filters);
        }

        $createdByIdentifiers = $createdByFilter;

        if ($createdByFilter && session('is_center_sv') && session('masv')) {
            $createdByIdentifiers = array_values(array_unique([
                $createdByFilter,
                (string)session('masv'),
            ]));
        }

        $requests = $this->repository->getRequests(
            $createdByIdentifiers,
            $filters['category'] ?? null,
            $filters['priority'] ?? null,
            $filters['status'] ?? null,
            $filters['search'] ?? null
        );

        $requests->getCollection()->transform(function (object $item) use ($createdByFilter): object {
            $item->created_at_display = $this->formatDateTime($item->created_at ?? null);
            $item->resolved_at_display = $this->formatDateTime($item->resolved_at ?? null);
            $item->category_label = SupportRequestConstants::CATEGORIES[$item->category] ?? $item->category;
            $item->priority_label = SupportRequestConstants::PRIORITY_LABELS[$item->priority] ?? $item->priority;
            $item->priority_badge = SupportRequestConstants::PRIORITY_BADGE_CLASSES[$item->priority] ?? 'badge-priority-medium';
            $item->status_label = SupportRequestConstants::STATUS_LABELS[$item->status] ?? $item->status;
            $item->status_badge = SupportRequestConstants::STATUS_BADGE_CLASSES[$item->status] ?? 'bg-secondary text-white';

            $item->attachments = [];

            if (!empty($item->attachments_json)) {
                $decoded = json_decode($item->attachments_json, true);

                if (is_array($decoded)) {
                    $item->attachments = $decoded;

                    if (null === $createdByFilter) {
                        foreach ($item->attachments as $index => &$attachment) {
                            $attachment['url'] = route('ad.center.support.attachment', [
                                'id' => $item->id,
                                'index' => $index,
                            ]);
                        }
                        unset($attachment);
                    }
                }
            }

            return $item;
        });

        return [
            'requests' => $requests,
            'filters' => $filters,
            'categories' => SupportRequestConstants::CATEGORIES,
            'enabledCategoryKeys' => array_keys($this->categoryService->enabledCategories()),
            'priorities' => SupportRequestConstants::PRIORITIES,
            'priorityLabels' => SupportRequestConstants::PRIORITY_LABELS,
            'statuses' => SupportRequestConstants::STATUSES,
            'statusLabels' => SupportRequestConstants::STATUS_LABELS,
            'statusBadgeClasses' => SupportRequestConstants::STATUS_BADGE_CLASSES,
        ];
    }

    /**
     * Get support request creation options.
     *
     * @return array
     */
    public function getCreateData(): array
    {
        return [
            'categories' => $this->categoryService->enabledCategories(),
            'priorities' => SupportRequestConstants::PRIORITIES,
            'priorityLabels' => SupportRequestConstants::PRIORITY_LABELS,
            'sourceChannels' => SupportRequestConstants::SOURCE_CHANNELS,
            'allowedExtensions' => SupportRequestConstants::ALLOWED_EXTENSIONS,
            'maxFileSizeKb' => SupportRequestConstants::MAX_FILE_SIZE_KB,
        ];
    }

    /**
     * Save support category visibility.
     *
     * @param Request $request
     *
     * @return void
     */
    public function updateCategories(Request $request): void
    {
        abort_if(session('is_trial_report_viewer'), 403);

        $validated = $this->validator->validateCategories($request);
        $this->categoryService->save($validated['enabled_categories'] ?? []);
    }

    /**
     * Store a support request from request parameters.
     *
     * @param Request|array $request
     * @param bool $isAdmin
     * @param bool $isTeacher
     *
     * @return string
     */
    public function storeSupportRequest(Request|array $request, bool $isAdmin, bool $isTeacher): string
    {
        if ($request instanceof Request) {
            $validated = $this->validator->validateCreate($request);
            $rawFiles = $request->file('attachments') ?: $request->file('attachment');

            if ($rawFiles instanceof UploadedFile) {
                $files = [$rawFiles];
            } elseif (is_array($rawFiles)) {
                $files = $rawFiles;
            } else {
                $files = [];
            }
        } else {
            $validated = $request;
            $files = [];
        }

        if (!$isAdmin) {
            $validated['priority'] = SupportRequestConstants::PRIORITY_MEDIUM;
        } elseif (empty($validated['priority'])) {
            $validated['priority'] = SupportRequestConstants::PRIORITY_MEDIUM;
        }

        $role = $isAdmin ? 'admin' : ($isTeacher ? 'teacher' : 'student');

        $userContext = [
            'email' => session('emailtrungtam')
                ?: session('emailgv')
                ?: session('admin_email')
                ?: session('email')
                ?: session('user.email')
                ?: session('masv')
                ?: 'guest@center.edu.vn',
            'name' => session('hoten')
                ?: session('tengv')
                ?: session('admin_name')
                ?: session('user.name')
                ?: ($isTeacher ? 'Giảng viên' : ($isAdmin ? 'Quản trị viên' : 'Học viên')),
            'role' => $role,
        ];

        if (!$isAdmin) {
            unset($validated['requester_name'], $validated['requester_email'], $validated['requester_phone'], $validated['source_channel']);
        }

        $this->createSupportRequest($validated, $files, $userContext);

        if ($isAdmin) {
            return 'ad.center.support.index';
        }

        if ($isTeacher) {
            return 'center.gv.support.index';
        }

        return 'center.hv.support.index';
    }

    /**
     * Create a support request.
     *
     * @param array $validated
     * @param array $files
     * @param array $userContext
     *
     * @return int
     */
    public function createSupportRequest(array $validated, array $files, array $userContext): int
    {
        $this->categoryService->assertEnabled($validated['category'] ?? null);

        $attachments = $this->processUploadedFiles($files);

        $category = !empty($validated['category']) ? $validated['category'] : SupportRequestConstants::CATEGORY_OTHER;
        $createdByName = $userContext['name'] ?? null;
        $createdBy = $userContext['email'] ?? 'guest';
        $priority = !empty($validated['priority']) ? $validated['priority'] : SupportRequestConstants::PRIORITY_MEDIUM;

        $now = now();
        $insertData = [
            'title' => trim($validated['title']),
            'category' => $category,
            'priority' => $priority,
            'description' => trim($validated['description']),
            'attachments_json' => !empty($attachments) ? json_encode($attachments, JSON_UNESCAPED_UNICODE) : null,
            'status' => SupportRequestConstants::STATUS_PENDING,
            'created_by' => $createdBy,
            'created_by_name' => $createdByName,
            'created_by_role' => $userContext['role'] ?? 'student',
            'requester_name' => trim($validated['requester_name'] ?? $createdByName ?? ''),
            'requester_email' => !empty($validated['requester_email']) ? trim($validated['requester_email']) : (filter_var($createdBy, FILTER_VALIDATE_EMAIL) && $userContext['role'] !== 'admin' ? $createdBy : null),
            'requester_phone' => !empty($validated['requester_phone']) ? trim($validated['requester_phone']) : null,
            'source_channel' => $validated['source_channel'] ?? 'website',
            'created_at' => $now,
            'updated_at' => $now,
        ];

        $id = $this->repository->insert($insertData);
        $ticketCode = 'HT-' . Carbon::now()->format('Ymd') . '-' . str_pad((string)$id, 4, '0', STR_PAD_LEFT);
        $this->repository->updateTicketCode($id, $ticketCode);

        return $id;
    }

    /**
     * Stream an existing support attachment without relying on the public storage symlink.
     *
     * @param int $id
     * @param int $index
     *
     * @return StreamedResponse
     */
    public function getAttachmentResponse(int $id, int $index): StreamedResponse
    {
        $ticket = $this->repository->findById($id);
        $attachments = json_decode((string)($ticket->attachments_json ?? ''), true);
        $attachment = is_array($attachments) ? ($attachments[$index] ?? null) : null;
        $storedPath = is_array($attachment) ? ltrim((string)($attachment['path'] ?? ''), '/') : '';
        $path = preg_replace('#^storage/#', '', $storedPath);

        if (!is_string($path)
            || !preg_match('#^support_attachments/[A-Za-z0-9._-]+$#', $path)
            || str_contains($path, '..')
            || !in_array(strtolower(pathinfo($path, PATHINFO_EXTENSION)), SupportRequestConstants::ALLOWED_EXTENSIONS, true)) {
            abort(404);
        }

        $disk = ($attachment['disk'] ?? null) === 'r2' || (!str_starts_with($storedPath, 'storage/') && ($attachment['disk'] ?? null) !== 'public')
            ? 'r2'
            : 'public';

        if (!Storage::disk($disk)->exists($path)) {
            abort(404);
        }

        return Storage::disk($disk)->response($path, basename($path), [
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Update support request status and response note.
     *
     * @param int $id
     * @param Request|array $request
     * @param string $resolvedBy
     *
     * @return bool
     */
    public function updateStatus(int $id, Request|array $request, string $resolvedBy): bool
    {
        if ($request instanceof Request) {
            $validated = $this->validator->validateStatusUpdate($request);
        } else {
            $validated = $request;
        }

        $priority = !empty($validated['priority']) ? $validated['priority'] : null;
        $responseNote = !empty($validated['response_note']) ? trim($validated['response_note']) : null;

        return $this->repository->updateStatusAndNote($id, $validated['status'], $priority, $responseNote, $resolvedBy);
    }

    /**
     * Delete a support request.
     *
     * @param int $id
     * @param bool $isAdmin
     * @param string|null $userEmail
     *
     * @throws Exception
     *
     * @return bool
     */
    public function deleteSupportRequest(int $id, bool $isAdmin, ?string $userEmail): bool
    {
        $ticket = $this->repository->findById($id);

        if (!$ticket) {
            throw new Exception('Yêu cầu hỗ trợ không tồn tại.');
        }

        if (!$isAdmin) {
            throw new Exception('Bạn không có quyền xóa yêu cầu hỗ trợ này. Chỉ Quản trị viên mới có quyền xóa.');
        }

        if (!empty($ticket->attachments_json)) {
            $attachments = json_decode($ticket->attachments_json, true);

            if (is_array($attachments)) {
                foreach ($attachments as $att) {
                    if (empty($att['path'])) {
                        continue;
                    }

                    $storedPath = ltrim($att['path'], '/');
                    $path = preg_replace('#^storage/#', '', $storedPath);
                    $disk = $att['disk'] ?? null;

                    if (!$disk) {
                        $url = (string)($att['url'] ?? '');
                        $disk = !str_starts_with($storedPath, 'storage/') || ('' !== $url && !str_contains($url, '/storage/'))
                            ? 'r2'
                            : 'public';
                    }

                    if ('r2' === $disk) {
                        Storage::disk('r2')->delete($path);
                    } else {
                        @unlink(public_path('storage/' . $path));
                        Storage::disk('public')->delete($path);
                    }
                }
            }
        }

        return $this->repository->delete($id);
    }

    /**
     * Process uploaded file list (restricts to 1 image file).
     *
     * @param array $files
     *
     * @return array
     */
    private function processUploadedFiles(array $files): array
    {
        $processed = [];
        $r2Url = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        foreach ($files as $file) {
            if (!($file instanceof UploadedFile) || !$file->isValid()) {
                continue;
            }

            $originalName = $file->getClientOriginalName();
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, SupportRequestConstants::ALLOWED_EXTENSIONS, true)) {
                continue;
            }

            $filename = time() . '_' . Str::random(8) . '.' . $extension;
            $fileSize = $file->getSize();
            $path = 'support_attachments/' . $filename;

            if (filter_var($r2Url, FILTER_VALIDATE_URL)) {
                if (!Storage::disk('r2')->put($path, $file->getContent(), 'public')) {
                    throw new RuntimeException('Failed to store support attachment on R2.');
                }

                $storedPath = $path;
                $disk = 'r2';
                $url = $r2Url . '/' . $path;
            } else {
                if (!Storage::disk('public')->put($path, $file->getContent())) {
                    throw new RuntimeException('Failed to store support attachment on the public disk.');
                }

                $publicFile = public_path('storage/' . $path);

                if (!is_dir(dirname($publicFile)) && !mkdir(dirname($publicFile), 0755, true) && !is_dir(dirname($publicFile))) {
                    throw new RuntimeException('Failed to prepare the public attachment directory.');
                }

                if (false === file_put_contents($publicFile, $file->getContent())) {
                    throw new RuntimeException('Failed to publish the support attachment.');
                }

                $storedPath = 'storage/' . $path;
                $disk = 'public';
                $url = asset($storedPath);
            }

            $processed[] = [
                'original_name' => $originalName,
                'file_name' => $filename,
                'path' => $storedPath,
                'disk' => $disk,
                'url' => $url,
                'size' => $fileSize,
                'extension' => $extension,
            ];

            break;
        }

        return $processed;
    }

    /**
     * Format timestamp for display.
     *
     * @param string|null $datetime
     *
     * @return string
     */
    private function formatDateTime(?string $datetime): string
    {
        if (!$datetime) {
            return '—';
        }

        return Carbon::parse($datetime)->format('H:i d/m/Y');
    }

    /**
     * Validate and extract filters from request.
     *
     * @param Request $request
     *
     * @return array
     */
    private function validateFilters(Request $request): array
    {
        return [
            'category' => $request->query('category'),
            'priority' => $request->query('priority'),
            'status' => $request->query('status'),
            'search' => $request->query('search'),
        ];
    }
}
