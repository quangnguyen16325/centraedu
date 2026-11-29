<?php

namespace App\Handler\TrungTam;

use App\Constants\CenterExamResultConstants;
use App\Repository\Center\CenterBulkImportRepository;
use App\Traits\JsonApiTrait;
use App\Validators\Request\CenterBulkImportValidator;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class CenterBulkImportHandler
{
    use JsonApiTrait;

    /**
     * Create center bulk import handler.
     *
     * @param CenterBulkImportRepository $repository
     * @param CenterBulkImportValidator $validator
     *
     * @return void
     */
    public function __construct(
        private readonly CenterBulkImportRepository $repository,
        private readonly CenterBulkImportValidator $validator
    ) {
    }

    /**
     * Display import dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        $data = $this->getIndexData();

        return view('trungtam.import.index', [
            'stats' => $data['stats'],
            'exams' => $data['exams'],
        ]);
    }

    /**
     * Import exam results from CSV.
     *
     * @param Request $request
     *
     * @return JsonResponse|RedirectResponse
     */
    public function importResults(Request $request): JsonResponse|RedirectResponse
    {
        try {
            $this->validator->validateResultsImport($request);
            $result = $this->processResultsImport($request);

            if ($this->expectsJson($request)) {
                return response()->json($result, $result['ok'] ? 200 : 422);
            }

            return back()
                ->with('flash_message', $result['message'])
                ->with('flash_errors', $result['errors']);
        } catch (ValidationException $exception) {
            return $this->validationFailedResponse($request, $exception);
        } catch (Exception $exception) {
            return $this->failedImportResponse($request, $exception->getMessage());
        }
    }

    /**
     * Download template CSV file.
     *
     * @param string $type
     *
     * @return Response
     */
    public function downloadTemplate(string $type): Response
    {
        $templates = [
            'students' => ['masv', 'Ví dụ: SV001'],
            'results' => ['masv,score', 'SV001,8.5'],
        ];

        if (!isset($templates[$type])) {
            abort(404);
        }

        $content = chr(0xEF) . chr(0xBB) . chr(0xBF) . implode("\n", $templates[$type]);

        return response($content, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="template_' . $type . '.csv"',
        ]);
    }

    /**
     * Get data required for the import dashboard view.
     *
     * @return array
     */
    private function getIndexData(): array
    {
        return [
            'stats' => $this->repository->getDashboardStats(),
            'exams' => $this->repository->getPublishedExams(100),
        ];
    }

    /**
     * Process result import.
     *
     * @param Request $request
     *
     * @throws Exception
     *
     * @return array
     */
    private function processResultsImport(Request $request): array
    {
        $examId = (int)$request->input('exam_id');
        $exam = $this->repository->findPublishedExamById($examId);

        if (!$exam) {
            throw new Exception('Đề thi không tồn tại hoặc chưa được xuất bản');
        }

        $parsed = $this->parseResultRows($request->file('file'));
        $rows = $parsed['rows'];
        $total = $parsed['total'];
        $skipped = $parsed['skipped'];

        if (0 === $total) {
            throw new Exception('File import không có dòng dữ liệu');
        }

        $success = 0;
        $failed = 0;
        $errors = [];
        $masvsInCsv = array_values(array_filter(array_unique(array_column($rows, 'masv'))));
        $validMasvs = $this->repository->getValidStudentCodes($masvsInCsv);
        $validMasvsMap = array_flip($validMasvs);

        $classId = isset($exam->center_lhp_id) && !empty($exam->center_lhp_id) ? (int)$exam->center_lhp_id : null;
        $enrolledMasvsMap = [];
        if ($classId !== null) {
            $enrolledMasvs = $this->repository->getStudentsEnrolledInClass($classId, $masvsInCsv);
            $enrolledMasvsMap = array_flip($enrolledMasvs);
        }

        $existingAttempts = $this->repository->getExistingAttempts($examId, $masvsInCsv);

        $insertPayloads = [];
        $updatePayloads = [];
        $processedStudents = [];

        foreach ($rows as $row) {
            $rowNumber = $row['row'];
            $studentCode = $row['masv'];
            $scoreRaw = $row['score'];

            if ('' === $studentCode) {
                $failed++;
                $errors[] = "Dòng {$rowNumber}: Mã sinh viên trống.";
                continue;
            }

            if (isset($processedStudents[$studentCode])) {
                $skipped++;
                $errors[] = "Dòng {$rowNumber}: Mã sinh viên [{$studentCode}] bị trùng trong file import.";
                continue;
            }

            if (!isset($validMasvsMap[$studentCode])) {
                $failed++;
                $errors[] = "Dòng {$rowNumber}: Học viên với mã SV [{$studentCode}] không tồn tại trên hệ thống.";
                continue;
            }

            if ($classId !== null && !isset($enrolledMasvsMap[$studentCode])) {
                $failed++;
                $errors[] = "Dòng {$rowNumber}: Học viên với mã SV [{$studentCode}] không thuộc lớp của đề thi này.";
                continue;
            }

            if ('' === $scoreRaw || !is_numeric($scoreRaw)) {
                $failed++;
                $errors[] = "Dòng {$rowNumber}: Điểm số [{$scoreRaw}] không hợp lệ (phải là số).";
                continue;
            }

            $score = (float)$scoreRaw;
            $maxScore = $exam->total_score ?? 10.0;

            if ($score < 0 || $score > $maxScore) {
                $failed++;
                $errors[] = "Dòng {$rowNumber}: Điểm số [{$score}] nằm ngoài phạm vi cho phép (0 - {$maxScore}).";
                continue;
            }

            if (isset($existingAttempts[$studentCode])) {
                $attempt = $existingAttempts[$studentCode];
                if (isset($attempt['status']) && $attempt['status'] === CenterExamResultConstants::ATTEMPT_STATUS_IN_PROGRESS) {
                    $failed++;
                    $errors[] = "Dòng {$rowNumber}: Học viên với mã SV [{$studentCode}] có bài thi đang trong tiến trình làm bài (in_progress), không thể cập nhật điểm.";
                    continue;
                }

                if (isset($attempt['score']) && abs((float)$attempt['score'] - $score) < 0.0001) {
                    $skipped++;
                    $errors[] = "Dòng {$rowNumber}: Học viên [{$studentCode}] đã có điểm thi trùng khớp ({$score}), bỏ qua cập nhật.";
                    continue;
                }
            }

            $processedStudents[$studentCode] = true;

            if (isset($existingAttempts[$studentCode])) {
                $updatePayloads[] = [
                    'id' => $existingAttempts[$studentCode]['id'],
                    'score' => $score,
                ];
                $success++;
            } else {
                $insertPayloads[] = [
                    'exam_id' => $examId,
                    'masv' => $studentCode,
                    'answers' => json_encode([]),
                    'score' => $score,
                    'correct_count' => 0,
                    'total_questions' => 0,
                    'status' => CenterExamResultConstants::ATTEMPT_STATUS_SUBMITTED,
                    'submitted_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
                $success++;
            }
        }

        if (!empty($insertPayloads) || !empty($updatePayloads)) {
            $this->repository->saveExamAttempts($insertPayloads, $updatePayloads);
        }

        return $this->makeImportResult($total, $success, $skipped, $failed, $errors);
    }

    /**
     * Parse CSV rows.
     *
     * @param UploadedFile $file
     *
     * @throws Exception
     *
     * @return array
     */
    private function parseResultRows(UploadedFile $file): array
    {
        $total = 0;
        $skipped = 0;
        $rows = [];
        $handle = fopen($file->getRealPath(), 'r');

        if (false === $handle) {
            return [
                'rows' => $rows,
                'total' => $total,
                'skipped' => $skipped,
            ];
        }

        $header = fgetcsv($handle);
        if (false !== $header) {
            $col1 = isset($header[0]) ? trim($header[0]) : '';
            $col2 = isset($header[1]) ? trim($header[1]) : '';

            $col1 = preg_replace('/^\xEF\xBB\xBF/', '', $col1);

            $col1 = strtolower($col1);
            $col2 = strtolower($col2);

            if (count($header) !== 2 || $col1 !== 'masv' || $col2 !== 'score') {
                fclose($handle);
                throw new Exception('File CSV không đúng cấu trúc. Các cột bắt buộc: masv, score.');
            }
        } else {
            fclose($handle);
            throw new Exception('File CSV không đúng cấu trúc. Các cột bắt buộc: masv, score.');
        }

        $rowNumber = 1;

        while (($data = fgetcsv($handle)) !== false) {
            $rowNumber++;
            $studentCode = isset($data[0]) ? trim($data[0]) : '';
            $score = isset($data[1]) ? trim($data[1]) : '';
            $total++;

            if ('' === $studentCode && '' === $score) {
                $skipped++;
                continue;
            }

            $rows[] = [
                'row' => $rowNumber,
                'masv' => $studentCode,
                'score' => $score,
            ];
        }

        fclose($handle);

        return [
            'rows' => $rows,
            'total' => $total,
            'skipped' => $skipped,
        ];
    }

    /**
     * Make import result data.
     *
     * @param int $total
     * @param int $success
     * @param int $skipped
     * @param int $failed
     * @param array $errors
     *
     * @return array
     */
    private function makeImportResult(int $total, int $success, int $skipped, int $failed, array $errors): array
    {
        $ok = $success > 0;
        $message = "Import hoàn tất. Thành công: {$success}, Bỏ qua: {$skipped}, Thất bại: {$failed}.";

        if (0 === $success && 0 === $failed && $skipped > 0) {
            $message = 'File import không có dòng dữ liệu hợp lệ.';
        } elseif ($failed > 0 && $success > 0) {
            $message = "Import thành công một phần. Đã lưu {$success} kết quả hợp lệ. Có {$failed} kết quả lỗi.";
        } elseif ($failed > 0 && 0 === $success) {
            $message = 'Import thất bại toàn bộ. Không có dòng nào hợp lệ.';
        }

        return [
            'ok' => $ok,
            'message' => $message,
            'total' => $total,
            'success' => $success,
            'skipped' => $skipped,
            'failed' => $failed,
            'errors' => $errors,
        ];
    }

    /**
     * Return failed import response.
     *
     * @param Request $request
     * @param string $message
     *
     * @return JsonResponse|RedirectResponse
     */
    private function failedImportResponse(Request $request, string $message): JsonResponse|RedirectResponse
    {
        if ($this->expectsJson($request)) {
            return $this->jsonError($message, [$message]);
        }

        return back()->with('flash_message', $message);
    }

    /**
     * Return validation failure response.
     *
     * @param Request $request
     * @param ValidationException $exception
     *
     * @return JsonResponse|RedirectResponse
     */
    private function validationFailedResponse(Request $request, ValidationException $exception): JsonResponse|RedirectResponse
    {
        if ($this->expectsJson($request)) {
            return $this->jsonError('Dữ liệu import không hợp lệ.', $exception->errors());
        }

        return back()
            ->withErrors($exception->errors())
            ->withInput();
    }

    /**
     * Check whether request expects JSON.
     *
     * @param Request $request
     *
     * @return bool
     */
    private function expectsJson(Request $request): bool
    {
        return $request->ajax() || $request->wantsJson();
    }
}
