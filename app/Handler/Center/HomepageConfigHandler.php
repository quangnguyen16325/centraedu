<?php

namespace App\Handler\Center;

use App\Constants\HomepageConfigConstants;
use App\Repository\Center\HomepageConfigRepository;
use App\Service\SettingService;
use App\Services\Center\HomepageConfigService;
use App\Validators\Request\HomepageConfigValidator;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomepageConfigHandler
{
    public function __construct(
        private readonly HomepageConfigRepository $repository,
        private readonly HomepageConfigService $homepageConfigService,
        private readonly HomepageConfigValidator $validator,
        private readonly SettingService $settingService
    ) {
    }

    /**
     * Build admin edit page data.
     *
     * @return array
     */
    public function getEditData(): array
    {
        $config = $this->homepageConfigService->getHomepageConfig();

        return [
            'pageTitle' => HomepageConfigConstants::PAGE_TITLE,
            'pageSubtitle' => HomepageConfigConstants::PAGE_SUBTITLE,
            'sectionLabels' => HomepageConfigConstants::SECTION_LABELS,
            'enabledLabels' => HomepageConfigConstants::ENABLED_LABELS,
            'enabledSelectOptions' => $this->buildEnabledSelectOptions(),
            'formActionRoute' => HomepageConfigConstants::ROUTE_UPDATE,
            'submitButtonLabel' => HomepageConfigConstants::BUTTON_SAVE,
            'addPartnerLabel' => HomepageConfigConstants::BUTTON_ADD_PARTNER,
            'removePartnerLabel' => HomepageConfigConstants::BUTTON_REMOVE_PARTNER,
            'confirmRemovePartnerTitle' => HomepageConfigConstants::CONFIRM_REMOVE_PARTNER_TITLE,
            'confirmRemovePartnerMessage' => HomepageConfigConstants::CONFIRM_REMOVE_PARTNER_MESSAGE,
            'confirmRemovePartnerMessageNamed' => HomepageConfigConstants::CONFIRM_REMOVE_PARTNER_MESSAGE_NAMED,
            'confirmRemovePartnerButton' => HomepageConfigConstants::CONFIRM_REMOVE_PARTNER_BUTTON,
            'emptyPartnersMessage' => HomepageConfigConstants::EMPTY_PARTNERS,
            'coursesHint' => HomepageConfigConstants::HINT_COURSES_IDS,
            'coursesLimitHint' => HomepageConfigConstants::HINT_COURSES_LIMIT,
            'freeCoursesHint' => HomepageConfigConstants::HINT_FREE_COURSES_IDS,
            'freeCoursesLimitHint' => HomepageConfigConstants::HINT_FREE_COURSES_LIMIT,
            'badgeHint' => HomepageConfigConstants::HINT_BANNER_BADGE,
            'logoHint' => HomepageConfigConstants::HINT_PARTNER_LOGO,
            'partnersHint' => HomepageConfigConstants::HINT_PARTNERS,
            'fileChooseLabel' => HomepageConfigConstants::FILE_CHOOSE_LABEL,
            'fileEmptyLabel' => HomepageConfigConstants::FILE_EMPTY_LABEL,
            'fileHasLogoLabel' => HomepageConfigConstants::FILE_HAS_LOGO_LABEL,
            'courseSearchPlaceholder' => HomepageConfigConstants::COURSE_SEARCH_PLACEHOLDER,
            'courseSearchEmptyMessage' => HomepageConfigConstants::COURSE_SEARCH_EMPTY_MESSAGE,
            'imageAccept' => HomepageConfigConstants::IMAGE_ACCEPT,
            'coursesLimitMin' => HomepageConfigConstants::COURSES_LIMIT_MIN,
            'coursesLimitMax' => HomepageConfigConstants::COURSES_LIMIT_MAX,
            'defaultLogoUrl' => asset(HomepageConfigConstants::DEFAULT_LOGO_PATH),
            'labels' => $this->getFieldLabels(),
            'config' => $config,
            'selectedCourseIds' => $selectedCourseIds = $this->repository->filterActiveCourseIds(array_values(array_map(
                'intval',
                (array) old('courses_ids', $config['courses_ids'])
            ))),
            'courseOptions' => $this->buildCourseOptions($selectedCourseIds),
            'selectedFreeCourseIds' => $selectedFreeCourseIds = $this->repository->filterFreeCourseIds(array_values(array_map(
                'intval',
                (array) old('free_courses_ids', $config['free_courses_ids'])
            ))),
            'freeCourseOptions' => $this->buildCourseOptions($selectedFreeCourseIds, true),
            'partnerRows' => old('partners', $config['partners']),
        ];
    }

    /**
     * Validate and save homepage configuration.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return void
     */
    public function updateHomepageConfig(Request $request): void
    {
        $validated = $this->validator->validateUpdate($request);
        $saveData = $this->buildSaveData($request, $validated);
        $this->repository->saveHomepageConfig($this->mapSaveDataToSettings($saveData));
        $this->settingService->reload();
    }

    /**
     * Build course options for admin selection UI.
     *
     * @param array $selectedCourseIds
     * @param bool $freeOnly
     *
     * @return array
     */
    private function buildCourseOptions(array $selectedCourseIds = [], bool $freeOnly = false): array
    {
        $selectedLookup = array_flip($selectedCourseIds);
        $source = $freeOnly
            ? $this->repository->getFreeCourseOptions()
            : $this->repository->getCourseOptions();

        return $source
            ->map(function ($course) use ($selectedLookup): array {
                $status = (string) ($course->trang_thai ?? '');

                return [
                    'id' => (int) $course->id,
                    'name' => (string) $course->ten,
                    'searchName' => mb_strtolower((string) $course->ten),
                    'status' => $status,
                    'statusLabel' => HomepageConfigConstants::COURSE_STATUS_LABELS[$status] ?? $status,
                    'selected' => isset($selectedLookup[(int) $course->id]),
                ];
            })
            ->sortByDesc(fn (array $course): int => $course['selected'] ? 1 : 0)
            ->values()
            ->all();
    }

    /**
     * Build select options for show/hide toggles.
     *
     * @return array
     */
    private function buildEnabledSelectOptions(): array
    {
        $options = [];

        foreach (HomepageConfigConstants::ENABLED_LABELS as $value => $label) {
            $options[] = [
                'value' => (string) $value,
                'label' => (string) $label,
            ];
        }

        return $options;
    }

    /**
     * Build save payload from validated request data.
     *
     * @param Request $request
     * @param array $validated
     *
     * @return array
     */
    private function buildSaveData(Request $request, array $validated): array
    {
        return [
            'banner_title' => trim((string) $validated['banner_title']),
            'banner_description' => trim((string) ($validated['banner_description'] ?? '')),
            'banner_badge_text' => trim((string) ($validated['banner_badge_text'] ?? '')),
            'banner_search_placeholder' => trim((string) ($validated['banner_search_placeholder'] ?? '')),
            'banner_primary_cta' => trim((string) ($validated['banner_primary_cta'] ?? '')),
            'banner_secondary_cta' => trim((string) ($validated['banner_secondary_cta'] ?? '')),
            'courses_title' => trim((string) $validated['courses_title']),
            'courses_subtitle' => trim((string) ($validated['courses_subtitle'] ?? '')),
            'courses_view_all_label' => trim((string) ($validated['courses_view_all_label'] ?? '')),
            'courses_limit' => (int) $validated['courses_limit'],
            'courses_ids' => $this->repository->filterActiveCourseIds(array_values(array_unique(array_map(
                'intval',
                $validated['courses_ids'] ?? []
            )))),
            'free_courses_title' => trim((string) $validated['free_courses_title']),
            'free_courses_subtitle' => trim((string) ($validated['free_courses_subtitle'] ?? '')),
            'free_courses_limit' => (int) $validated['free_courses_limit'],
            'free_courses_ids' => $this->repository->filterFreeCourseIds(array_values(array_unique(array_map(
                'intval',
                $validated['free_courses_ids'] ?? []
            )))),
            'free_register_title' => trim((string) $validated['free_register_title']),
            'free_register_description' => trim((string) ($validated['free_register_description'] ?? '')),
            'free_register_button_label' => trim((string) ($validated['free_register_button_label'] ?? '')),
            'free_register_enabled' => (string) $validated['free_register_enabled'],
            'partners_title' => trim((string) $validated['partners_title']),
            'partners_subtitle' => trim((string) ($validated['partners_subtitle'] ?? '')),
            'partners_enabled' => (string) $validated['partners_enabled'],
            'partners' => $this->buildPartnerItems($request, $validated['partners'] ?? []),
        ];
    }

    /**
     * Map form save data to settings key-value pairs.
     *
     * @param array $data
     *
     * @return array
     */
    private function mapSaveDataToSettings(array $data): array
    {
        return [
            HomepageConfigConstants::KEY_BANNER_TITLE => $data['banner_title'],
            HomepageConfigConstants::KEY_BANNER_DESCRIPTION => $data['banner_description'],
            HomepageConfigConstants::KEY_BANNER_BADGE_TEXT => $data['banner_badge_text'],
            HomepageConfigConstants::KEY_BANNER_SEARCH_PLACEHOLDER => $data['banner_search_placeholder'],
            HomepageConfigConstants::KEY_BANNER_PRIMARY_CTA => $data['banner_primary_cta'],
            HomepageConfigConstants::KEY_BANNER_SECONDARY_CTA => $data['banner_secondary_cta'],
            HomepageConfigConstants::KEY_COURSES_TITLE => $data['courses_title'],
            HomepageConfigConstants::KEY_COURSES_SUBTITLE => $data['courses_subtitle'],
            HomepageConfigConstants::KEY_COURSES_VIEW_ALL_LABEL => $data['courses_view_all_label'],
            HomepageConfigConstants::KEY_COURSES_LIMIT => (string) $data['courses_limit'],
            HomepageConfigConstants::KEY_COURSES_IDS => json_encode(
                array_values($data['courses_ids']),
                JSON_UNESCAPED_UNICODE
            ),
            HomepageConfigConstants::KEY_FREE_COURSES_TITLE => $data['free_courses_title'],
            HomepageConfigConstants::KEY_FREE_COURSES_SUBTITLE => $data['free_courses_subtitle'],
            HomepageConfigConstants::KEY_FREE_COURSES_LIMIT => (string) $data['free_courses_limit'],
            HomepageConfigConstants::KEY_FREE_COURSES_IDS => json_encode(
                array_values($data['free_courses_ids']),
                JSON_UNESCAPED_UNICODE
            ),
            HomepageConfigConstants::KEY_FREE_REGISTER_TITLE => $data['free_register_title'],
            HomepageConfigConstants::KEY_FREE_REGISTER_DESCRIPTION => $data['free_register_description'],
            HomepageConfigConstants::KEY_FREE_REGISTER_BUTTON_LABEL => $data['free_register_button_label'],
            HomepageConfigConstants::KEY_FREE_REGISTER_ENABLED => $data['free_register_enabled'],
            HomepageConfigConstants::KEY_PARTNERS_TITLE => $data['partners_title'],
            HomepageConfigConstants::KEY_PARTNERS_SUBTITLE => $data['partners_subtitle'],
            HomepageConfigConstants::KEY_PARTNERS_ENABLED => $data['partners_enabled'],
            HomepageConfigConstants::KEY_PARTNERS_ITEMS => json_encode(
                array_values($data['partners']),
                JSON_UNESCAPED_UNICODE
            ),
        ];
    }

    /**
     * Build partner items including uploaded logos.
     *
     * @param Request $request
     * @param array $partners
     *
     * @return array
     */
    private function buildPartnerItems(Request $request, array $partners): array
    {
        $items = [];

        foreach ($partners as $index => $partner) {
            $logoUrl = trim((string) ($partner['existing_logo'] ?? ''));
            $uploadedLogo = $request->file('partners.' . $index . '.logo');

            if ($uploadedLogo instanceof UploadedFile && $uploadedLogo->isValid()) {
                $logoUrl = $this->uploadPartnerLogo($uploadedLogo);
            }

            $items[] = [
                'name' => trim((string) ($partner['name'] ?? '')),
                'logo' => $logoUrl,
                'url' => trim((string) ($partner['url'] ?? '')),
                'description' => trim((string) ($partner['description'] ?? '')),
            ];
        }

        return $items;
    }

    /**
     * Upload a partner logo file.
     *
     * @param UploadedFile $file
     *
     * @throws Exception
     *
     * @return string
     */
    private function uploadPartnerLogo(UploadedFile $file): string
    {
        $extension = strtolower($file->getClientOriginalExtension() ?: 'png');
        $filename = 'partner_' . time() . '_' . Str::random(6) . '.' . $extension;
        $path = HomepageConfigConstants::UPLOAD_DIRECTORY . '/' . $filename;
        $r2Url = config('filesystems.disks.r2.url') ?: env('CLOUDFLARE_R2_URL');
        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new Exception(HomepageConfigConstants::MESSAGE_UPLOAD_FAILED);
        }

        if (!$r2Url) {
            $saved = Storage::disk('public')->put($path, $contents);

            if (!$saved) {
                throw new Exception(HomepageConfigConstants::MESSAGE_UPLOAD_FAILED);
            }

            return asset('storage/' . $path);
        }

        $saved = Storage::disk('r2')->put($path, $contents, 'public');

        if (!$saved) {
            throw new Exception(HomepageConfigConstants::MESSAGE_UPLOAD_FAILED);
        }

        return rtrim($r2Url, '/') . '/' . $path;
    }

    /**
     * Get form field labels for the admin view.
     *
     * @return array
     */
    private function getFieldLabels(): array
    {
        return [
            'banner_title' => HomepageConfigConstants::LABEL_BANNER_TITLE,
            'banner_description' => HomepageConfigConstants::LABEL_BANNER_DESCRIPTION,
            'banner_badge_text' => HomepageConfigConstants::LABEL_BANNER_BADGE_TEXT,
            'banner_search_placeholder' => HomepageConfigConstants::LABEL_BANNER_SEARCH_PLACEHOLDER,
            'banner_primary_cta' => HomepageConfigConstants::LABEL_BANNER_PRIMARY_CTA,
            'banner_secondary_cta' => HomepageConfigConstants::LABEL_BANNER_SECONDARY_CTA,
            'courses_title' => HomepageConfigConstants::LABEL_COURSES_TITLE,
            'courses_subtitle' => HomepageConfigConstants::LABEL_COURSES_SUBTITLE,
            'courses_view_all_label' => HomepageConfigConstants::LABEL_COURSES_VIEW_ALL_LABEL,
            'courses_limit' => HomepageConfigConstants::LABEL_COURSES_LIMIT,
            'courses_ids' => HomepageConfigConstants::LABEL_COURSES_IDS,
            'free_courses_title' => HomepageConfigConstants::LABEL_FREE_COURSES_TITLE,
            'free_courses_subtitle' => HomepageConfigConstants::LABEL_FREE_COURSES_SUBTITLE,
            'free_courses_limit' => HomepageConfigConstants::LABEL_FREE_COURSES_LIMIT,
            'free_courses_ids' => HomepageConfigConstants::LABEL_FREE_COURSES_IDS,
            'free_register_title' => HomepageConfigConstants::LABEL_FREE_REGISTER_TITLE,
            'free_register_description' => HomepageConfigConstants::LABEL_FREE_REGISTER_DESCRIPTION,
            'free_register_button_label' => HomepageConfigConstants::LABEL_FREE_REGISTER_BUTTON_LABEL,
            'free_register_enabled' => HomepageConfigConstants::LABEL_FREE_REGISTER_ENABLED,
            'partners_title' => HomepageConfigConstants::LABEL_PARTNERS_TITLE,
            'partners_subtitle' => HomepageConfigConstants::LABEL_PARTNERS_SUBTITLE,
            'partners_enabled' => HomepageConfigConstants::LABEL_PARTNERS_ENABLED,
            'partner_name' => HomepageConfigConstants::LABEL_PARTNER_NAME,
            'partner_logo' => HomepageConfigConstants::LABEL_PARTNER_LOGO,
            'partner_url' => HomepageConfigConstants::LABEL_PARTNER_URL,
            'partner_description' => HomepageConfigConstants::LABEL_PARTNER_DESCRIPTION,
        ];
    }
}
