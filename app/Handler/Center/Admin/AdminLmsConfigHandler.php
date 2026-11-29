<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterLmsConfigConstants;
use App\Repository\Center\AdminLmsConfigRepository;
use App\Validators\Request\CenterLmsConfigValidator;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use stdClass;

class AdminLmsConfigHandler
{
    public function __construct(
        private readonly AdminLmsConfigRepository $repository,
        private readonly CenterLmsConfigValidator $validator
    ) {
    }

    /**
     * Get index data for LMS Configuration page.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getLmsConfigIndexData(Request $request): array
    {
        $validated = $this->validator->validateFilters($request);

        $filters = [
            'keyword' => $validated['keyword'] ?? null,
            'loai' => $validated['loai'] ?? null,
            'trang_thai' => $validated['trang_thai'] ?? null,
        ];

        $perPage = CenterLmsConfigConstants::DEFAULT_PER_PAGE;

        $configs = $this->repository->getLmsConfigsPaginated($filters, $perPage);
        $configs->getCollection()->transform(fn (stdClass $config): stdClass => $this->prepareConfig($config));
        $classesList = $this->repository->getClassesList();
        $classOptions = $classesList->map(static fn (stdClass $class): array => [
            'value' => (string)$class->id,
            'label' => $class->ten_lop . ' (' . $class->ma_lop . ')',
        ])->all();
        $typeOptions = [];

        foreach (CenterLmsConfigConstants::TYPES as $value => $label) {
            $typeOptions[] = ['value' => $value, 'label' => $label];
        }

        $formData = $this->getFormData($request);
        $linkedClassIds = $configs->getCollection()->pluck('center_lhp_id')->push($formData['center_lhp_id'])->filter()->unique();
        $availableClassIds = array_column($classOptions, 'value');

        foreach ($linkedClassIds as $classId) {
            if (!in_array((string)$classId, $availableClassIds, true)) {
                $classOptions[] = ['value' => (string)$classId, 'label' => 'Lớp không còn khả dụng (#' . $classId . ')'];
            }
        }

        return [
            'configs' => $configs,
            'filters' => $filters,
            'typeOptions' => $typeOptions,
            'classOptions' => $classOptions,
            'formData' => $formData,
            'defaultType' => CenterLmsConfigConstants::TYPE_MOODLE,
            'reopenForm' => (bool)$request->old('_lms_form'),
            'formAction' => $formData['id']
                ? route('ad.center.lmsconfig.update', ['id' => $formData['id']])
                : url('/admincp/center/lms-config/them'),
        ];
    }

    /**
     * Store new LMS configuration connection.
     *
     * @param Request $request
     *
     * @return void
     */
    public function storeLmsConfig(Request $request): void
    {
        $validated = $this->validator->validateStore($request);
        $payload = $this->buildPayload($validated);
        $payload['created_by'] = session('emailtrungtam');
        $payload['created_at'] = now();

        $this->repository->createLmsConfig($payload);
    }

    /**
     * Update a connection without overwriting omitted credentials.
     *
     * @param Request $request
     * @param int $id
     *
     * @return void
     */
    public function updateLmsConfig(Request $request, int $id): void
    {
        abort_unless(session('emailtrungtam'), 403);
        $validated = $this->validator->validateUpdate($request);
        $payload = $this->buildPayload($validated);
        $updated = $this->repository->updateLmsConfig($id, $payload);
        abort_unless($updated, 404, 'Không tìm thấy cấu hình kết nối LMS.');
    }

    /**
     * Toggle status of LMS configuration connection.
     *
     * @param int $id
     *
     * @return bool
     */
    public function toggleLmsConfigStatus(int $id): bool
    {
        return $this->repository->toggleLmsConfigStatus($id);
    }

    /**
     * Delete LMS configuration record.
     *
     * @param int $id
     *
     * @return bool
     */
    public function destroyLmsConfig(int $id): bool
    {
        return $this->repository->deleteLmsConfig($id);
    }

    /**
     * Prepare validated editable fields and verify the linked class.
     *
     * @param array $validated
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function buildPayload(array $validated): array
    {
        $classId = !empty($validated['center_lhp_id']) ? (int)$validated['center_lhp_id'] : null;

        if (null !== $classId && !$this->repository->classExists($classId)) {
            throw ValidationException::withMessages(['center_lhp_id' => 'Lớp học không tồn tại hoặc đã bị xóa.']);
        }

        $payload = [
            'ten_he_thong' => $validated['ten_he_thong'],
            'loai' => $validated['loai'] ?? CenterLmsConfigConstants::TYPE_MOODLE,
            'center_lhp_id' => $classId,
            'api_url' => $validated['api_url'] ?? null,
            'ghi_chu' => $validated['ghi_chu'] ?? null,
            'is_active' => (int)($validated['is_active'] ?? CenterLmsConfigConstants::STATUS_INACTIVE),
            'updated_at' => now(),
        ];

        foreach (['api_key', 'api_secret'] as $field) {
            if (isset($validated[$field]) && '' !== $validated[$field]) {
                $payload[$field] = $validated[$field];
            }
        }

        return $payload;
    }

    /**
     * Prepare safe display values and editable connection data.
     *
     * @param stdClass $config
     *
     * @return stdClass
     */
    private function prepareConfig(stdClass $config): stdClass
    {
        $config->display_type = CenterLmsConfigConstants::TYPES[$config->loai] ?? strtoupper($config->loai);
        $config->display_notes = Str::limit($config->ghi_chu ?? '', 60);
        $config->display_url = Str::limit($config->api_url ?? '', 45);
        $config->edit_data = [
            'id' => $config->id,
            'ten_he_thong' => $config->ten_he_thong,
            'loai' => $config->loai,
            'center_lhp_id' => $config->center_lhp_id,
            'api_url' => $config->api_url,
            'ghi_chu' => $config->ghi_chu,
            'is_active' => (string)$config->is_active,
        ];

        return $config;
    }

    /**
     * Restore non-sensitive form fields after a validation failure.
     *
     * @param Request $request
     *
     * @return array
     */
    private function getFormData(Request $request): array
    {
        $data = [
            'ten_he_thong' => '',
            'loai' => CenterLmsConfigConstants::TYPE_MOODLE,
            'center_lhp_id' => '',
            'api_url' => '',
            'ghi_chu' => '',
            'is_active' => CenterLmsConfigConstants::STATUS_ACTIVE,
        ];

        foreach ($data as $field => $default) {
            $value = $request->old($field, $default);
            $data[$field] = is_scalar($value) ? (string)$value : '';
        }

        $id = $request->old('_lms_id');
        $data['id'] = is_scalar($id) && ctype_digit((string)$id) ? (int)$id : 0;

        return $data;
    }
}
