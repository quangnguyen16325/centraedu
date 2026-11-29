<?php

namespace App\Handler\Center;

use App\Constants\CenterCertificateTemplateConstants;
use App\Repository\Center\AdminCertTemplateRepository;
use App\Validators\Request\AdminCertTemplateValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class AdminCertTemplateHandler
{
    public function __construct(
        private readonly AdminCertTemplateRepository $repository,
        private readonly AdminCertTemplateValidator $validator
    ) {
    }

    /**
     * Get templates list.
     *
     * @return Collection
     */
    public function getTemplates(): Collection
    {
        return $this->repository->getTemplates();
    }

    /**
     * Get certificate template index data.
     *
     * @param Request|null $request
     * @param int $perPage
     *
     * @return array
     */
    public function getTemplateIndexData(?Request $request = null, int $perPage = 12): array
    {
        $request = $request ?? request();
        $filters = [
            'search' => trim((string)$request->input('search', '')),
            'visibility' => trim((string)$request->input('visibility', '')),
            'orientation' => trim((string)$request->input('orientation', '')),
        ];

        $allTemplates = $this->repository->getTemplates();
        $paginatedTemplates = $this->repository->getPaginatedTemplates($filters, $perPage);

        return [
            'templates' => $paginatedTemplates,
            'filters' => $filters,
            'totalTemplatesCount' => $allTemplates->count(),
            'activeTemplatesCount' => $allTemplates->where('visibility', 'public')->count(),
            'certificateUsageCount' => $this->repository->countCertificateUsage(),
            'certTemplatePayload' => $allTemplates->keyBy('id')->map(function ($template) {
                return [
                    'id' => $template->id,
                    'ten' => $template->ten,
                    'description' => $template->description,
                    'visibility' => $template->visibility,
                    'orientation' => $template->orientation,
                    'paper_size' => $template->paper_size,
                    'html_content' => $template->html_content,
                    'coordinates_json' => $template->coordinates_json ?? null,
                    'template_file_path' => $template->template_file_path,
                    'template_file_name' => $template->template_file_name,
                    'template_file_mime' => $template->template_file_mime,
                ];
            }),
        ];
    }

    /**
     * Store new template.
     *
     * @param Request $request
     *
     * @return void
     */
    public function storeTemplate(Request $request): void
    {
        $validated = $this->validator->validateStore($request);
        $uploadedFile = null;
        $this->ensureTemplateContentExists(
            trim((string)($validated['html_content'] ?? '')),
            $request->hasFile('template_file')
        );

        try {
            if ($request->hasFile('template_file')) {
                $file = $request->file('template_file');

                if ($file instanceof UploadedFile && $file->isValid()) {
                    $uploadedFile = $this->storeTemplateFile($file);
                }
            }

            DB::transaction(function () use ($validated, $uploadedFile) {
                $this->repository->insertTemplate(array_merge(
                    $this->buildTemplateData($validated),
                    $uploadedFile ?: [],
                    [
                        'is_default' => false,
                        'created_by' => session('emailtrungtam'),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                ));
            });
        } catch (Exception $e) {
            $this->deleteStoredFile($uploadedFile['template_file_path'] ?? null);

            throw $e;
        }
    }

    /**
     * Update existing template.
     *
     * @param int $id
     * @param Request $request
     *
     * @return bool
     */
    public function updateTemplate(int $id, Request $request): bool
    {
        $template = $this->repository->findTemplate($id);

        if (!$template) {
            return false;
        }

        $validated = $this->validator->validateUpdate($request);
        $uploadedFile = null;
        $oldFilePath = $template->template_file_path ?? null;
        $shouldRemoveFile = $request->boolean('remove_template_file');
        $this->ensureTemplateContentExists(
            trim((string)($validated['html_content'] ?? '')),
            $request->hasFile('template_file'),
            $template,
            $shouldRemoveFile
        );

        try {
            if ($request->hasFile('template_file')) {
                $file = $request->file('template_file');

                if ($file instanceof UploadedFile && $file->isValid()) {
                    $uploadedFile = $this->storeTemplateFile($file);
                    $shouldRemoveFile = false;
                }
            }

            DB::transaction(function () use ($id, $validated, $uploadedFile, $shouldRemoveFile) {
                $data = array_merge(
                    $this->buildTemplateData($validated),
                    ['updated_at' => now()]
                );

                if ($uploadedFile) {
                    $data = array_merge($data, $uploadedFile);
                } elseif ($shouldRemoveFile) {
                    $data = array_merge($data, $this->getEmptyTemplateFileData());
                }

                $this->repository->updateTemplate($id, $data);
            });

            if ($uploadedFile || $shouldRemoveFile) {
                $this->deleteStoredFile($oldFilePath);
            }

            return true;
        } catch (Exception $e) {
            $this->deleteStoredFile($uploadedFile['template_file_path'] ?? null);

            throw $e;
        }
    }

    /**
     * Update template status.
     *
     * @param int $id
     * @param Request $request
     *
     * @return string|false
     */
    public function updateTemplateStatus(int $id, Request $request): string|false
    {
        $template = $this->repository->findTemplate($id);

        if (!$template) {
            return false;
        }

        $validated = $this->validator->validateStatus($request);
        $status = $validated['status'];

        $this->repository->updateStatus($id, $status);

        return $status;
    }

    /**
     * Delete template.
     *
     * @param int $id
     *
     * @return void
     */
    public function deleteTemplate(int $id): void
    {
        $template = $this->repository->findTemplate($id);

        if (!$template) {
            return;
        }

        DB::transaction(function () use ($id) {
            $this->repository->deleteTemplate($id);
        });

        $this->deleteStoredFile($template->template_file_path ?? null);
    }

    /**
     * Build base template data.
     *
     * @param array $validated
     *
     * @return array
     */
    private function buildTemplateData(array $validated): array
    {
        return [
            'ten' => trim((string)$validated['ten']),
            'description' => isset($validated['description']) ? trim((string)$validated['description']) : null,
            'visibility' => $validated['visibility'] ?? 'private',
            'orientation' => $validated['orientation'] ?? CenterCertificateTemplateConstants::ORIENTATION_LANDSCAPE,
            'paper_size' => $validated['paper_size'] ?? CenterCertificateTemplateConstants::PAPER_SIZE_A4,
            'html_content' => $validated['html_content'] ?? '',
            'coordinates_json' => !empty($validated['coordinates_json']) ? trim((string)$validated['coordinates_json']) : null,
        ];
    }

    /**
     * Store certificate template file.
     *
     * @param UploadedFile $file
     *
     * @return array
     */
    private function storeTemplateFile(UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $filename = 'cert_template_' . time() . '_' . Str::random(8) . '.' . $extension;
        $path = CenterCertificateTemplateConstants::STORAGE_DIRECTORY . '/' . $filename;
        $r2Url = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if ('' === $r2Url) {
            throw new RuntimeException('Certificate template R2 URL is not configured.');
        }

        $stream = fopen($file->getRealPath(), 'rb');

        if (false === $stream) {
            throw new RuntimeException('Cannot read uploaded certificate template file.');
        }

        try {
            $disk = Storage::disk('r2');
            $stored = $disk->put($path, $stream, [
                'ContentType' => $file->getMimeType(),
                'CacheControl' => 'public, max-age=31536000, immutable',
            ]);

            if (!$stored || !$disk->exists($path) || $disk->size($path) !== $file->getSize()) {
                throw new RuntimeException('Certificate template R2 upload verification failed.');
            }
        } catch (Throwable $exception) {
            Storage::disk('r2')->delete($path);

            throw new RuntimeException('Cannot store certificate template on R2.', 0, $exception);
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }

        return [
            'template_file_path' => $r2Url . '/' . $path,
            'template_file_name' => $file->getClientOriginalName(),
            'template_file_mime' => $file->getMimeType(),
            'template_file_size' => $file->getSize(),
        ];
    }

    /**
     * Delete stored template file when it belongs to local public storage.
     *
     * @param string|null $publicPath
     *
     * @return void
     */
    private function deleteStoredFile(?string $publicPath): void
    {
        if (!$publicPath) {
            return;
        }

        $r2Url = rtrim(trim((string)config('filesystems.disks.r2.url')), '/');

        if ('' !== $r2Url && str_starts_with($publicPath, $r2Url . '/')) {
            Storage::disk('r2')->delete(ltrim(substr($publicPath, strlen($r2Url)), '/'));

            return;
        }

        if (str_starts_with($publicPath, '/storage/')) {
            Storage::disk('public')->delete(ltrim(substr($publicPath, strlen('/storage/')), '/'));
        }
    }

    /**
     * Get empty file metadata payload.
     *
     * @return array
     */
    private function getEmptyTemplateFileData(): array
    {
        return [
            'template_file_path' => null,
            'template_file_name' => null,
            'template_file_mime' => null,
            'template_file_size' => null,
        ];
    }

    /**
     * Ensure template content exists either as HTML or file.
     *
     * @param string $htmlContent
     * @param bool $hasUploadedFile
     * @param object|null $template
     * @param bool $shouldRemoveFile
     *
     * @throws ValidationException
     *
     * @return void
     */
    private function ensureTemplateContentExists(
        string $htmlContent,
        bool $hasUploadedFile,
        ?object $template = null,
        bool $shouldRemoveFile = false
    ): void {
        $hasHtmlContent = '' !== $htmlContent;
        $hasCurrentFile = $template && !empty($template->template_file_path) && !$shouldRemoveFile;
        $hasCurrentHtml = $template && '' !== trim((string)($template->html_content ?? ''));

        if ($hasHtmlContent || $hasUploadedFile || $hasCurrentFile || $hasCurrentHtml) {
            return;
        }

        throw ValidationException::withMessages([
            'html_content' => 'Vui lòng nhập HTML/CSS hoặc tải lên file phôi chứng chỉ.',
            'template_file' => 'Vui lòng nhập HTML/CSS hoặc tải lên file phôi chứng chỉ.',
        ]);
    }
}
