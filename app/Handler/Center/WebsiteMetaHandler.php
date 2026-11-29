<?php

namespace App\Handler\Center;

use App\Constants\WebsiteMetaConstants;
use App\Repository\Center\WebsiteMetaRepository;
use App\Service\SettingService;
use App\Services\Center\WebsiteMetaService;
use App\Validators\Request\WebsiteMetaValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebsiteMetaHandler
{
    public function __construct(
        private readonly WebsiteMetaRepository $repository,
        private readonly WebsiteMetaService $websiteMetaService,
        private readonly WebsiteMetaValidator $validator,
        private readonly SettingService $settingService
    ) {
    }

    /**
     * Build edit page data for website meta management.
     *
     * @return array
     */
    public function getEditData(): array
    {
        $meta = $this->websiteMetaService->getWebsiteMeta();
        $publicMeta = $this->websiteMetaService->getPublicMeta();

        return [
            'pageTitle' => WebsiteMetaConstants::PAGE_TITLE,
            'pageSubtitle' => WebsiteMetaConstants::PAGE_SUBTITLE,
            'sectionBasicLabel' => WebsiteMetaConstants::SECTION_BASIC_LABEL,
            'sectionImageLabel' => WebsiteMetaConstants::SECTION_IMAGE_LABEL,
            'formActionRoute' => WebsiteMetaConstants::ROUTE_UPDATE,
            'submitButtonLabel' => WebsiteMetaConstants::BUTTON_SAVE,
            'fileChooseLabel' => WebsiteMetaConstants::FILE_CHOOSE_LABEL,
            'fileEmptyLabel' => WebsiteMetaConstants::FILE_EMPTY_LABEL,
            'fileHasImageLabel' => WebsiteMetaConstants::FILE_HAS_IMAGE_LABEL,
            'imageAccept' => WebsiteMetaConstants::IMAGE_ACCEPT,
            'fieldLabels' => $this->getFieldLabels(),
            'fieldHints' => $this->getFieldHints(),
            'removeImageLabel' => WebsiteMetaConstants::BUTTON_REMOVE_IMAGE,
            'confirmRemoveImageTitle' => WebsiteMetaConstants::CONFIRM_REMOVE_IMAGE_TITLE,
            'confirmRemoveImageMessage' => WebsiteMetaConstants::CONFIRM_REMOVE_IMAGE_MESSAGE,
            'confirmRemoveImageButton' => WebsiteMetaConstants::CONFIRM_REMOVE_IMAGE_BUTTON,
            'meta' => [
                'title' => old('title', $meta['title']),
                'description' => old('description', $meta['description']),
                'keywords' => old('keywords', $meta['keywords']),
                'site_name' => old('site_name', $meta['site_name']),
                'image' => $meta['image'],
                'imageUrl' => $publicMeta['imageUrl'],
                'imageFileName' => $this->extractImageFileName($publicMeta['imageUrl']),
                'hasImage' => $publicMeta['hasImage'],
            ],
        ];
    }

    /**
     * Validate and save website meta configuration.
     *
     * @param Request $request
     *
     * @throws ValidationException
     * @throws Exception
     *
     * @return void
     */
    public function updateWebsiteMeta(Request $request): void
    {
        $data = $this->validator->validateUpdate($request);
        $current = $this->websiteMetaService->getWebsiteMeta();
        $imageUrl = $current['image'];

        if ($request->boolean('remove_meta_image')) {
            $imageUrl = '';
        }

        if ($request->hasFile('meta_image')) {
            $imageUrl = $this->uploadMetaImage($request->file('meta_image'));
        }

        $this->repository->saveWebsiteMeta([
            WebsiteMetaConstants::KEY_TITLE => trim((string) $data['title']),
            WebsiteMetaConstants::KEY_DESCRIPTION => trim((string) $data['description']),
            WebsiteMetaConstants::KEY_KEYWORDS => trim((string) ($data['keywords'] ?? '')),
            WebsiteMetaConstants::KEY_SITE_NAME => trim((string) ($data['site_name'] ?? '')),
            WebsiteMetaConstants::KEY_IMAGE => $imageUrl,
        ]);

        $this->settingService->reload();
    }

    /**
     * Upload meta image to public disk or R2.
     *
     * @param UploadedFile $file
     *
     * @throws Exception
     *
     * @return string
     */
    private function uploadMetaImage(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'meta_' . time() . '_' . Str::random(6) . '.' . $extension;
        $path = WebsiteMetaConstants::UPLOAD_DIRECTORY . '/' . $filename;
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new Exception(WebsiteMetaConstants::MESSAGE_UPLOAD_FAILED);
        }

        if (!$r2Url) {
            $saved = Storage::disk('public')->put($path, $contents);

            if (!$saved) {
                throw new Exception(WebsiteMetaConstants::MESSAGE_UPLOAD_FAILED);
            }

            return asset('storage/' . $path);
        }

        $saved = Storage::disk('r2')->put($path, $contents, 'public');

        if (!$saved) {
            throw new Exception(WebsiteMetaConstants::MESSAGE_UPLOAD_FAILED);
        }

        return rtrim($r2Url, '/') . '/' . $path;
    }

    /**
     * Get form field labels.
     *
     * @return array
     */
    private function getFieldLabels(): array
    {
        return [
            'title' => WebsiteMetaConstants::LABEL_TITLE,
            'description' => WebsiteMetaConstants::LABEL_DESCRIPTION,
            'keywords' => WebsiteMetaConstants::LABEL_KEYWORDS,
            'site_name' => WebsiteMetaConstants::LABEL_SITE_NAME,
            'meta_image' => WebsiteMetaConstants::LABEL_IMAGE,
        ];
    }

    /**
     * Get form field hints.
     *
     * @return array
     */
    private function getFieldHints(): array
    {
        return [
            'title' => WebsiteMetaConstants::HINT_TITLE,
            'description' => WebsiteMetaConstants::HINT_DESCRIPTION,
            'keywords' => WebsiteMetaConstants::HINT_KEYWORDS,
            'site_name' => WebsiteMetaConstants::HINT_SITE_NAME,
            'meta_image' => WebsiteMetaConstants::HINT_IMAGE,
        ];
    }

    /**
     * Extract display file name from an image URL.
     *
     * @param string $imageUrl
     *
     * @return string
     */
    private function extractImageFileName(string $imageUrl): string
    {
        $imageUrl = trim($imageUrl);

        if ($imageUrl === '') {
            return '';
        }

        $path = parse_url($imageUrl, PHP_URL_PATH) ?: $imageUrl;
        $baseName = basename(rawurldecode($path));

        return str_contains($baseName, '.') ? $baseName : '';
    }
}
