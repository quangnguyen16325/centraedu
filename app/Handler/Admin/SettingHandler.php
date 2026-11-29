<?php

namespace App\Handler\Admin;

use App\Model\SystemSetting;
use App\Service\SettingService;
use Illuminate\Support\Facades\Storage;

class SettingHandler
{
    public function __construct(
        private readonly SettingService $settingService
    ) {
    }

    /**
     * Get all settings and grouped view data.
     *
     * @return array
     */
    public function getSettingsIndexData(): array
    {
        $settings = SystemSetting::query()->orderBy('group')->orderBy('key')->get();
        $groups = $settings->groupBy('group');

        return [
            'settings' => $settings,
            'groups' => $groups,
        ];
    }

    /**
     * Persist updated settings and uploaded setting assets.
     *
     * @param array $data
     * @param array $files
     *
     * @return void
     */
    public function updateSettings(array $data, array $files = []): void
    {
        if (!empty($files)) {
            foreach ($files as $key => $file) {
                if ($file && $file->isValid()) {
                    $path = $file->store('settings', 'r2');
                    $data[$key] = Storage::disk('r2')->url($path);
                }
            }
        }

        foreach ($data as $key => $value) {
            $this->settingService->set((string)$key, (string)$value);
        }

        $this->settingService->reload();
    }
}
