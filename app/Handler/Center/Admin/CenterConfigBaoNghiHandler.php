<?php

namespace App\Handler\Center\Admin;

use App\Constants\CenterDonNghiConstants;
use App\Repository\Center\CenterConfigBaoNghiRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class CenterConfigBaoNghiHandler
{
    public function __construct(
        private readonly CenterConfigBaoNghiRepository $repository
    ) {
    }

    /**
     * Display leave configuration list view with applied statistics.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        $centerId = session('trungtam_id');
        $this->repository->seedDefaultIfEmpty($centerId);

        $search = $request->input('search');
        $scope = $request->input('scope');
        $status = $request->input('status');

        $configs = $this->repository->getList($centerId, $search, $scope, $status);

        foreach ($configs->items() as $cfg) {
            $targetIds = is_array($cfg->target_ids) ? $cfg->target_ids : (json_decode($cfg->target_ids, true) ?: []);

            $appliedClasses = $this->repository->getAppliedClassNames((int)$cfg->id);

            if (!empty($targetIds)) {
                $targetNames = $this->repository->getTargets($cfg->pham_vi, $targetIds)->pluck('name')->all();
                $appliedClasses = array_unique(array_merge($appliedClasses, $targetNames));
            }

            $cfg->applied_class_list = array_values($appliedClasses);
            $cfg->applied_class_names = !empty($appliedClasses) ? implode(', ', $appliedClasses) : 'Chưa có lớp học nào áp dụng';

            $directClassCount = count($appliedClasses);
            $countTargets = count($targetIds);

            if ('class' === $cfg->pham_vi) {
                $totalCount = max($countTargets, $directClassCount);
                $cfg->so_lop_ap_dung = $totalCount;
                $cfg->mo_ta_so_lop = $totalCount ? ($totalCount . ' lớp áp dụng') : 'Chưa chọn lớp';
            } elseif ('course' === $cfg->pham_vi) {
                $countTargets = count($targetIds);
                $totalCount = $directClassCount > 0 ? $directClassCount : $countTargets;
                $cfg->so_lop_ap_dung = $totalCount;
                $cfg->mo_ta_so_lop = $totalCount ? ($totalCount . ' lớp áp dụng') : 'Chưa chọn khóa';
            } elseif ('program' === $cfg->pham_vi) {
                $countTargets = count($targetIds);
                $totalCount = $directClassCount > 0 ? $directClassCount : $countTargets;
                $cfg->so_lop_ap_dung = $totalCount;
                $cfg->mo_ta_so_lop = $totalCount ? ($totalCount . ' lớp áp dụng') : 'Chưa chọn chương trình';
            } elseif ('center' === $cfg->pham_vi) {
                $cfg->so_lop_ap_dung = $directClassCount;
                $cfg->mo_ta_so_lop = $directClassCount > 0 ? ($directClassCount . ' lớp chọn áp dụng') : 'Quy định Trung tâm';
            } elseif ('global' === $cfg->pham_vi) {
                $cfg->so_lop_ap_dung = $directClassCount;
                $cfg->mo_ta_so_lop = $directClassCount > 0 ? ($directClassCount . ' lớp chọn áp dụng') : 'Quy định Toàn hệ thống';
            } else {
                $cfg->so_lop_ap_dung = $directClassCount;
                $cfg->mo_ta_so_lop = $directClassCount > 0 ? ($directClassCount . ' lớp chọn áp dụng') : 'Chưa chọn đối tượng';
            }
        }

        $programs = $this->repository->getTargetOptions('program');
        $courses = $this->repository->getTargetOptions('course');
        $classes = $this->repository->getTargetOptions('class');

        return view('trungtam.config_baonghi', compact('configs', 'search', 'scope', 'status', 'programs', 'courses', 'classes'));
    }

    /**
     * Get leave configuration details.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function show(int $id): JsonResponse
    {
        $config = $this->repository->findById($id);

        if (!$config) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy bộ cấu hình',
            ], 404);
        }

        $targetIds = is_array($config->target_ids) ? $config->target_ids : (json_decode($config->target_ids, true) ?: []);
        $appliedTargets = $this->repository->getTargets($config->pham_vi, $targetIds);

        $configData = $config->toArray();
        $configData['applied_targets'] = $appliedTargets;

        return response()->json([
            'status' => 'success',
            'data' => $configData,
        ]);
    }

    /**
     * Save leave and reservation configuration.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function store(Request $request): JsonResponse
    {
        $reservationRules = $request->validate([
            'hv_baoluu_max_count' => ['nullable', 'integer', 'min:1', 'max:100'],
            'hv_baoluu_max_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'hv_baoluu_min_sessions' => ['nullable', 'integer', 'min:0', 'max:1000'],
            'hv_baoluu_nguong_ngay_kiem_tra_trinh_do' => ['nullable', 'integer', 'min:1', 'max:3650'],
        ]);
        $id = $request->input('id');
        $centerId = session('trungtam_id');

        $targetIds = $request->input('target_ids', []);

        if (is_string($targetIds)) {
            $targetIds = json_decode($targetIds, true) ?: [];
        }

        $customRulesHv = $request->input('custom_rules_hv', []);

        if (is_string($customRulesHv)) {
            $customRulesHv = json_decode($customRulesHv, true) ?: [];
        }

        $customRulesGv = $request->input('custom_rules_gv', []);

        if (is_string($customRulesGv)) {
            $customRulesGv = json_decode($customRulesGv, true) ?: [];
        }

        $data = [
            'center_id' => $centerId,
            'ten_cau_hinh' => $request->input('ten_cau_hinh'),
            'pham_vi' => $request->input('pham_vi', 'center'),
            'target_ids' => in_array($request->input('pham_vi'), ['program', 'course', 'class']) ? array_values(array_map('intval', $targetIds)) : null,
            'trang_thai' => $request->input('trang_thai', 'public'),
            'ghi_chu' => $request->input('ghi_chu'),

            'hv_enable' => $request->has('hv_enable'),
            'hv_min_advance_minutes' => CenterDonNghiConstants::STUDENT_MIN_ADVANCE_MINUTES,
            'hv_approver_role' => $request->input('hv_approver_role', 'admin'),
            'hv_max_leave_days' => $request->filled('hv_max_leave_days') ? (int)$request->input('hv_max_leave_days') : null,
            'hv_max_leave_percent' => $request->filled('hv_max_leave_percent') ? (float)$request->input('hv_max_leave_percent') : null,
            'hv_max_consecutive_days' => $request->filled('hv_max_consecutive_days') ? (int)$request->input('hv_max_consecutive_days') : null,
            'custom_rules_hv' => array_values(array_filter($customRulesHv, fn ($r) => !empty($r['title']))),
            'hv_baoluu_max_count' => $request->exists('hv_baoluu_max_count') && $request->filled('hv_baoluu_max_count') ? (int)$reservationRules['hv_baoluu_max_count'] : null,
            'hv_baoluu_max_days' => $request->exists('hv_baoluu_max_days') && $request->filled('hv_baoluu_max_days') ? (int)$reservationRules['hv_baoluu_max_days'] : null,
            'hv_baoluu_min_sessions' => $request->exists('hv_baoluu_min_sessions') && $request->filled('hv_baoluu_min_sessions') ? (int)$reservationRules['hv_baoluu_min_sessions'] : null,
            'hv_baoluu_nguong_ngay_kiem_tra_trinh_do' => $request->filled('hv_baoluu_nguong_ngay_kiem_tra_trinh_do') ? (int)$reservationRules['hv_baoluu_nguong_ngay_kiem_tra_trinh_do'] : 0,

            'gv_enable' => $request->has('gv_enable'),
            'gv_min_advance_hours' => (int)$request->input('gv_min_advance_hours', 48),
            'gv_max_leave_days_monthly' => $request->filled('gv_max_leave_days_monthly') ? (int)$request->input('gv_max_leave_days_monthly') : null,
            'gv_max_leave_percent' => $request->filled('gv_max_leave_percent') ? (float)$request->input('gv_max_leave_percent') : null,
            'gv_max_consecutive_days' => $request->filled('gv_max_consecutive_days') ? (int)$request->input('gv_max_consecutive_days') : null,
            'custom_rules_gv' => array_values(array_filter($customRulesGv, fn ($r) => !empty($r['title']))),

            'makeup_enable' => $request->has('makeup_enable'),
            'makeup_min_advance_days' => (int)$request->input('makeup_min_advance_days', 7),
            'makeup_creator_roles' => is_array($request->input('makeup_creator_roles')) ? implode(',', $request->input('makeup_creator_roles')) : $request->input('makeup_creator_roles'),
        ];

        $config = $this->repository->save($data, $id);

        return response()->json([
            'status' => 'success',
            'message' => $id ? 'Cập nhật bộ cấu hình thành công!' : 'Tạo mới bộ cấu hình thành công!',
            'data' => $config,
        ]);
    }

    /**
     * Archive a leave configuration.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $archived = $this->repository->archive($id);

        if ($archived) {
            return response()->json([
                'status' => 'success',
                'message' => 'Đã lưu trữ bộ cấu hình thành công! (Các lớp cũ vẫn áp dụng, không hiển thị khi tạo lớp mới)',
            ]);
        }

        return response()->json([
            'status' => 'error',
            'message' => 'Không thể lưu trữ bộ cấu hình này',
        ], 400);
    }

    /**
     * Archive a leave configuration.
     *
     * @param int $id
     *
     * @return JsonResponse
     */
    public function archive(int $id): JsonResponse
    {
        return $this->destroy($id);
    }
}
