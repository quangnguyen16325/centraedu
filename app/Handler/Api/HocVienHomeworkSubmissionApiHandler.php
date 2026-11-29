<?php

namespace App\Handler\Api;

use App\Constants\HocVienAssessmentConstants;
use App\Handler\Center\BaiTapVeNha\SinhVienHomeWorkHandler;
use App\Repository\Center\SinhVienHomeWorkRepository;
use App\Services\Center\StudentCurriculumService;
use App\Services\Api\StudentHomeworkScopeService;
use App\Services\Api\HocVienAssetService;
use App\Validators\Request\Api\HocVienAssessmentValidator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;
use Throwable;

class HocVienHomeworkSubmissionApiHandler extends SinhVienHomeWorkHandler
{
    public function __construct(
        private readonly SinhVienHomeWorkRepository $repository,
        private readonly HocVienAssessmentValidator $validator,
        private readonly StudentCurriculumService $curriculumService,
        private readonly StudentHomeworkScopeService $mobileScope,
        private readonly HocVienAssetService $assetService
    ) {
        parent::__construct($repository, $curriculumService, $mobileScope, $assetService);
    }

    /**
     * Submit mobile homework idempotently.
     *
     * @param Request $request
     * @param int $homeworkId
     *
     * @return JsonResponse
     */
    public function submitForMobile(Request $request, int $homeworkId): JsonResponse
    {
        $data = $this->validator->validateHomeworkSubmission($request);
        $studentCode = $request->user()?->masv;

        if (!$studentCode) {
            return response()->json(['success' => false, 'message' => 'Endpoint này chỉ dành cho học viên.'], 403);
        }

        try {
            $homework = $this->findMobileHomework($studentCode, $homeworkId, $data['class_id'] ?? null);

            if (!$homework) {
                return response()->json(['success' => false, 'message' => 'Bài tập không tồn tại hoặc bạn không có quyền truy cập.'], 404);
            }

            $classId = (int)$homework->center_lhp_id_fk;
            $lockKey = HocVienAssessmentConstants::HOMEWORK_SUBMIT_LOCK_PREFIX
                . $homeworkId . ':' . $studentCode . ':' . $classId;
            $idempotencyCacheKey = $lockKey . ':idem:' . hash('sha256', (string)$data['idempotency_key']);

            return Cache::lock($lockKey, 30)->block(5, function () use ($request, $homeworkId, $studentCode, $classId, $homework, $data, $idempotencyCacheKey) {
                $existingSubmissionId = Cache::get($idempotencyCacheKey);

                if ($existingSubmissionId) {
                    return response()->json([
                        'success' => true,
                        'message' => 'Nộp bài thành công.',
                        'data' => [
                            'submission_id' => $existingSubmissionId,
                            'class_id' => $classId,
                            'idempotency_key' => $data['idempotency_key'],
                        ],
                    ]);
                }

                $detail = $this->getDetail($homeworkId, $studentCode, $classId, false, $homework);

                if (!$detail || !($detail['attemptState']['can_submit'] ?? false)) {
                    return response()->json(['success' => false, 'message' => 'Bài tập không còn cho phép nộp.'], 422);
                }

                $submissionId = parent::submit(
                    $request,
                    $homeworkId,
                    $studentCode,
                    $classId
                );

                Cache::put($idempotencyCacheKey, $submissionId, now()->addMinutes(15));

                return response()->json([
                    'success' => true,
                    'message' => 'Nộp bài thành công.',
                    'data' => [
                        'submission_id' => $submissionId,
                        'class_id' => $classId,
                        'idempotency_key' => $data['idempotency_key'],
                    ],
                ]);
            });
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu tệp đính kèm không hợp lệ.',
                'errors' => $e->errors(),
            ], 422);
        } catch (Throwable) {
            return response()->json(['success' => false, 'message' => 'Không thể nộp bài. Vui lòng thử lại.'], 422);
        }
    }

    /**
     * Save a mobile homework draft with class-scoped locking.
     *
     * @param Request $request
     * @param int $homeworkId
     *
     * @return JsonResponse
     */
    public function saveDraftForMobile(Request $request, int $homeworkId): JsonResponse
    {
        $data = $this->validator->validateHomeworkDraft($request);
        $studentCode = $request->user()?->masv;

        if (!$studentCode) {
            return response()->json(['success' => false, 'message' => 'Endpoint này chỉ dành cho học viên.'], 403);
        }

        try {
            $homework = $this->findMobileHomework($studentCode, $homeworkId, $data['class_id'] ?? null);

            if (!$homework) {
                return response()->json(['success' => false, 'message' => 'Bài tập không tồn tại hoặc bạn không có quyền truy cập.'], 404);
            }

            $classId = (int)$homework->center_lhp_id_fk;
            $detail = $this->getDetail($homeworkId, $studentCode, $classId, false, $homework);

            if (!$detail || !($detail['attemptState']['can_submit'] ?? false)) {
                return response()->json(['success' => false, 'message' => 'Bài tập không còn cho phép lưu nháp.'], 422);
            }

            $lockKey = HocVienAssessmentConstants::HOMEWORK_DRAFT_LOCK_PREFIX
                . $homeworkId . ':' . $studentCode . ':' . $classId;

            return Cache::lock($lockKey, 30)->block(5, function () use ($request, $homeworkId, $studentCode, $classId) {
                $submissionId = parent::saveDraft($request, $homeworkId, $studentCode, $classId);

                return response()->json([
                    'success' => true,
                    'message' => 'Đã lưu nháp bài tập.',
                    'data' => [
                        'submission_id' => $submissionId,
                        'class_id' => $classId,
                        'status' => HocVienAssessmentConstants::HOMEWORK_SUBMISSION_STATUS_DRAFT,
                    ],
                ]);
            });
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 404);
        } catch (InvalidArgumentException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        } catch (Throwable) {
            return response()->json(['success' => false, 'message' => 'Không thể lưu nháp. Vui lòng thử lại.'], 422);
        }
    }
}
