<?php

namespace App\Services\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\CenterClassScheduleConstants;
use App\Constants\JitsiClassroomConstants;
use App\Constants\MeetingPlatformConstants;
use App\Repository\Center\CenterConfigBaoNghiRepository;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterLopHocPhanFormService
{
    public function __construct(
        private readonly CenterConfigBaoNghiRepository $leaveConfigRepository
    ) {
    }

    /**
     * Build validated class creation data.
     *
     * @param Request $request
     * @param array $validated
     * @param array $learningConfig
     * @param string $courseName
     *
     * @return array
     */
    public function buildStoreData(
        Request $request,
        array $validated,
        array $learningConfig,
        string $courseName
    ): array {
        $studentIds = $this->resolveStoreStudentIds($request);
        $assignmentRequestId = (int)$request->input('assignment_request_id');
        $status = $assignmentRequestId > 0
            ? CenterClassLifecycleConstants::STATUS_ACTIVE
            : $validated['trang_thai'];

        return [
            'class_data' => $this->buildClassData(
                $request,
                $validated,
                $learningConfig,
                $status,
                $studentIds,
                $courseName
            ) + ['created_by' => session()->get('email')],
            'classroom_config' => $this->buildClassroomConfig($validated),
            'student_ids' => $studentIds,
            'assignment_request_id' => $assignmentRequestId,
        ];
    }

    /**
     * Build validated class update data.
     *
     * @param Request $request
     * @param array $validated
     * @param array $learningConfig
     * @param string $courseName
     *
     * @return array
     */
    public function buildUpdateData(
        Request $request,
        array $validated,
        array $learningConfig,
        string $courseName
    ): array {
        $studentIds = $this->normalizeIdentifiers($request->input('masv_select', []));

        return [
            'class_data' => $this->buildClassData(
                $request,
                $validated,
                $learningConfig,
                $validated['trang_thai'],
                $studentIds,
                $courseName
            ),
            'classroom_config' => $this->buildClassroomConfig($validated),
            'student_ids' => $studentIds,
        ];
    }

    /**
     * Reopen a completed class when its end date is extended into the future.
     *
     * @param array $data
     * @param object $class
     *
     * @return array
     */
    public function resolveExtendedClassData(array $data, object $class): array
    {
        if (CenterClassLifecycleConstants::STATUS_LOCKED === $class->trang_thai
            && CenterClassLifecycleConstants::STATUS_LOCKED === ($data['trang_thai'] ?? null)
            && !empty($class->ngay_ket_thuc)
            && $data['ngay_ket_thuc'] > $class->ngay_ket_thuc
            && $data['ngay_ket_thuc'] >= Carbon::today()->toDateString()) {
            $data['trang_thai'] = $data['ngay_bat_dau'] > Carbon::today()->toDateString()
                ? CenterClassLifecycleConstants::STATUS_DRAFT
                : CenterClassLifecycleConstants::STATUS_ACTIVE;
        }

        return $data;
    }

    /**
     * Build normalized classroom configuration.
     *
     * @param array $validated
     *
     * @return array
     */
    private function buildClassroomConfig(array $validated): array
    {
        $roomType = $validated['room_type'];
        $config = ['room_type' => $roomType];

        if (MeetingPlatformConstants::JITSI !== $roomType) {
            return $config;
        }

        $config['jitsi_teacher_perms'] = json_encode($this->normalizeJitsiPermissions(
            $validated['jitsi_teacher_perms'] ?? [],
            JitsiClassroomConstants::TEACHER_PERMISSION_DEFAULTS
        ));
        $config['jitsi_student_perms'] = json_encode($this->normalizeJitsiPermissions(
            $validated['jitsi_student_perms'] ?? [],
            JitsiClassroomConstants::STUDENT_PERMISSION_DEFAULTS
        ));

        return $config;
    }

    /**
     * Normalize Jitsi permission values.
     *
     * @param array $permissions
     * @param array $defaults
     *
     * @return array
     */
    private function normalizeJitsiPermissions(array $permissions, array $defaults): array
    {
        if (empty($permissions)) {
            return $defaults;
        }

        $normalized = [];

        foreach (array_keys($defaults) as $permission) {
            $normalized[$permission] = filter_var(
                $permissions[$permission] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );
        }

        return $normalized;
    }

    /**
     * Build normalized class persistence data.
     *
     * @param Request $request
     * @param array $validated
     * @param array $learningConfig
     * @param string $status
     * @param array $studentIds
     * @param string $courseName
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function buildClassData(
        Request $request,
        array $validated,
        array $learningConfig,
        string $status,
        array $studentIds,
        string $courseName
    ): array {
        $programs = $this->resolvePrograms($validated);
        $primaryTeachers = $this->normalizeIdentifiers($request->input('gv_chinh_select', []));
        $secondaryTeachers = $this->normalizeIdentifiers($request->input('gv_phu_select', []));
        $leaveQuotas = $this->resolveLeaveQuotas($validated);

        $classNameMode = $validated['class_name_mode'];
        $className = CenterClassScheduleConstants::CLASS_NAME_AUTOMATIC === $classNameMode
            ? trim($courseName . ' - ' . $validated['ma_lop'])
            : trim((string)$request->input('ten_lop'));

        return [
            'ten_lop' => $className,
            'class_name_mode' => $classNameMode,
            'ma_lop' => $validated['ma_lop'],
            'khoa_hoc_id' => $validated['khoa_hoc_id'],
            'doanh_nghiep_id' => $validated['doanh_nghiep_id'] ?? null,
            'program_id' => $programs[0]['id'],
            'programs_json' => json_encode($programs),
            'id_hocphan' => $request->input('monhoc_id') ?: $request->input('id_hocphan') ?: null,
            'id_gv' => $primaryTeachers[0] ?? null,
            'id_gv2' => $secondaryTeachers[0] ?? null,
            'gv_chinh_json' => !empty($primaryTeachers) ? json_encode($primaryTeachers) : null,
            'gv_phu_json' => !empty($secondaryTeachers) ? json_encode($secondaryTeachers) : null,
            'ngay_bat_dau' => $request->input('ngay_bat_dau'),
            'ngay_ket_thuc' => $request->input('ngay_ket_thuc'),
            'lich_hoc' => $learningConfig['lich_hoc'],
            'phong' => $learningConfig['phong'],
            'so_luong_toi_da' => (int)$validated['so_luong_toi_da'],
            'so_sv_toi_thieu' => (int)$validated['so_sv_toi_thieu'],
            'so_gv_toi_thieu' => (int)$validated['so_gv_toi_thieu'],
            'so_gv_toi_da' => (int)$validated['so_gv_toi_da'],
            'center_config_baonghi_id' => $leaveQuotas['config_id'],
            'so_buoi_hv_nghi_toi_da' => $leaveQuotas['student'],
            'so_buoi_gv_nghi_toi_da' => $leaveQuotas['teacher'],
            'trang_thai' => $status,
            'visibility' => $validated['visibility'],
            'ghi_chu' => $request->input('ghi_chu'),
            'mo_ta' => $validated['mo_ta'] ?? null,
            'loai_hinh_hoc' => $learningConfig['loai_hinh_hoc'],
            'cau_hinh_truc_tiep' => $learningConfig['cau_hinh_truc_tiep'],
            'cau_hinh_truc_tuyen' => $learningConfig['cau_hinh_truc_tuyen'],
            'cau_hinh_video' => $learningConfig['cau_hinh_video'],
            'thumbnail' => $request->file('thumbnail') ?? $request->input('thumbnail'),
            'room_type' => $validated['room_type'],
            'student_ids' => $studentIds,
        ];
    }

    /**
     * Resolve leave quotas from a selected configuration or manual input.
     *
     * @param array $validated
     *
     * @throws ValidationException
     *
     * @return array
     */
    private function resolveLeaveQuotas(array $validated): array
    {
        $configId = (int)($validated['center_config_baonghi_id'] ?? 0);

        if ($configId > 0) {
            $centerId = session('trungtam_id');
            $config = $this->leaveConfigRepository->findAvailableForCenter(
                $configId,
                $centerId ? (int)$centerId : null
            );

            if (null === $config) {
                throw ValidationException::withMessages([
                    'center_config_baonghi_id' => 'Bộ quy định đã chọn không còn khả dụng.',
                ]);
            }

            return [
                'config_id' => $configId,
                'student' => (int)($config->hv_max_leave_days ?? 0),
                'teacher' => (int)($config->gv_max_leave_days_monthly ?? 0),
            ];
        }

        return [
            'config_id' => null,
            'student' => (int)($validated['so_buoi_hv_nghi_toi_da'] ?? 0),
            'teacher' => (int)($validated['so_buoi_gv_nghi_toi_da'] ?? 0),
        ];
    }

    /**
     * Resolve ordered program selections.
     *
     * @param array $validated
     *
     * @return array
     */
    private function resolvePrograms(array $validated): array
    {
        $positions = $validated['program_thu_tu'];
        $programs = collect($validated['selected_programs'])
            ->map(fn (mixed $programId): array => [
                'id' => (int)$programId,
                'thu_tu' => (int)($positions[$programId] ?? 0),
            ])
            ->sortBy([
                ['thu_tu', 'asc'],
                ['id', 'asc'],
            ])
            ->values()
            ->all();

        return array_map(
            fn (array $program, int $index): array => [
                'id' => $program['id'],
                'thu_tu' => $index + 1,
            ],
            $programs,
            array_keys($programs)
        );
    }

    /**
     * Resolve student identifiers from class creation inputs.
     *
     * @param Request $request
     *
     * @return array
     */
    private function resolveStoreStudentIds(Request $request): array
    {
        return $this->normalizeIdentifiers($request->input('masv_select', []));
    }

    /**
     * Normalize identifier list.
     *
     * @param mixed $identifiers
     *
     * @return array
     */
    private function normalizeIdentifiers(mixed $identifiers): array
    {
        return array_values(array_unique(array_filter(
            is_array($identifiers) ? $identifiers : []
        )));
    }
}
