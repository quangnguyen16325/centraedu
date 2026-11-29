<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterEntranceTestRepository;
use App\Services\Center\PlacementTestService;
use App\Validators\Request\CenterEntranceTestValidator;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class CenterEntranceTestHandler
{
    public function __construct(
        private readonly CenterEntranceTestRepository $repository,
        private readonly CenterEntranceTestValidator $validator
    ) {
    }

    /**
     * Build entrance test listing data.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getIndexViewData(Request $request): array
    {
        $searchValue = $request->query('search', '');
        $search = is_string($searchValue) ? trim($searchValue) : '';
        $statusValue = $request->query('status');
        $status = in_array($statusValue, ['open', 'upcoming', 'ended', 'private'], true)
            ? $statusValue
            : null;
        $dates = $this->validator->validateListFilters($request);
        $from = ($dates['from'] ?? null) ?: null;
        $to = ($dates['to'] ?? null) ?: null;
        $now = CarbonImmutable::now();
        $tests = $this->getList($status, $search, $now, $from, $to);
        $tests->getCollection()->transform(function (object $test) use ($now): object {
            $updates = array_values(array_filter([
                $test->updated_at,
                $test->exam_updated_at,
                $test->latest_question_updated_at,
                $test->latest_answer_updated_at,
            ]));
            $test->open_period_label = $this->formatOpenPeriod($test->start_at, $test->end_at);
            $test->latest_updated_label = $this->formatUpdatedAt($updates ? max($updates) : null);
            $test->image_url = !empty($test->image) ? $test->image : PlacementTestService::DEFAULT_IMAGE;
            $test->attempt_count = (int)($test->attempt_count ?? 0);
            $test->public_url = !empty($test->token)
                ? route('center.placement_test.show', ['token' => $test->token])
                : url('/kiem-tra-dau-vao/' . ($test->token ?? $test->id));

            $isPrivate = in_array($test->test_status ?? '', ['private', 'draft'], true)
                || (isset($test->is_public) && 0 === (int)$test->is_public)
                || 'closed' === $test->status;
            $isUpcoming = $test->start_at && $now->lt(CarbonImmutable::parse($test->start_at));
            $isExpired = $test->end_at && $now->gt(CarbonImmutable::parse($test->end_at));

            if ($isPrivate) {
                $test->status_label = 'Private';
                $test->status_badge_class = 'draft';
                $test->status_state = 'private';
            } elseif (!$test->linked_exam_id) {
                $test->status_label = 'Chưa liên kết đề';
                $test->status_badge_class = 'draft';
                $test->status_state = 'no_exam';
            } elseif ($isUpcoming) {
                $test->status_label = 'Chưa mở';
                $test->status_badge_class = 'draft';
                $test->status_state = 'upcoming';
            } elseif ($isExpired) {
                $test->status_label = 'Đã kết thúc';
                $test->status_badge_class = 'closed';
                $test->status_state = 'ended';
            } else {
                $test->status_label = 'Đang mở';
                $test->status_badge_class = 'published';
                $test->status_state = 'open';
            }

            $test->is_public_state = !$isPrivate;

            return $test;
        });

        $hasFilters = '' !== $search || null !== $status || null !== $from || null !== $to;
        $statistics = $this->repository->getListStatistics($status, $search, $now, $from, $to);

        return [
            'tests' => $tests,
            'statItems' => [
                ['count' => $statistics['total'], 'label' => 'Tổng bài test', 'icon' => 'fa-clipboard', 'type' => 'primary'],
                ['count' => $statistics['published'], 'label' => 'Đã phát hành', 'icon' => 'fa-check-circle', 'type' => 'success'],
                ['count' => $statistics['draft'], 'label' => 'Nháp / Private', 'icon' => 'fa-pencil-square-o', 'type' => 'warning'],
                ['count' => $statistics['linked_exams'], 'label' => 'Đề thi liên kết', 'icon' => 'fa-file-text-o', 'type' => 'info'],
            ],
            'statusOptions' => [
                ['value' => 'open', 'label' => 'Đang mở'],
                ['value' => 'upcoming', 'label' => 'Chưa mở'],
                ['value' => 'ended', 'label' => 'Đã kết thúc'],
                ['value' => 'private', 'label' => 'Private'],
            ],
            'status' => $status,
            'search' => $search,
            'from' => $from,
            'to' => $to,
            'emptyMessage' => $hasFilters
                ? 'Không tìm thấy bài test phù hợp với bộ lọc.'
                : 'Chưa có bài test.',
            'emptyDescription' => $hasFilters
                ? 'Thử thay đổi từ khóa hoặc điều kiện lọc.'
                : 'Chọn Tạo mới để thêm bài kiểm tra đầu vào.',
        ];
    }

    /**
     * Get filtered entrance tests.
     *
     * @param string|null $status
     * @param string $search
     * @param CarbonImmutable|null $now
     * @param string|null $from
     * @param string|null $to
     *
     * @return LengthAwarePaginator
     */
    public function getList(?string $status = null, string $search = '', ?CarbonImmutable $now = null, ?string $from = null, ?string $to = null): LengthAwarePaginator
    {
        return $this->repository->getList($status, $search, $now ?? CarbonImmutable::now(), $from, $to);
    }

    /**
     * Get one entrance test.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function getById(int $id): ?object
    {
        return $this->repository->getById($id);
    }

    /**
     * Build create form data.
     *
     * @param int|null $testId
     *
     * @return array
     */
    public function getCreateViewData(?int $testId = null): array
    {
        return [
            'examSelectOptions' => $this->getExamSelectOptions($testId),
        ];
    }

    /**
     * Build entrance test detail data.
     *
     * @param int $id
     *
     * @return array
     */
    public function getShowViewData(int $id): array
    {
        $test = $this->getById($id);

        if (!$test) {
            abort(404);
        }

        $test->start_at_input = $test->start_at
            ? CarbonImmutable::parse($test->start_at)->format('Y-m-d\TH:i')
            : '';
        $test->end_at_input = $test->end_at
            ? CarbonImmutable::parse($test->end_at)->format('Y-m-d\TH:i')
            : '';
        $test->image_url = !empty($test->image) ? $test->image : PlacementTestService::DEFAULT_IMAGE;
        $test->public_url = !empty($test->token)
            ? route('center.placement_test.show', ['token' => $test->token])
            : url('/kiem-tra-dau-vao/' . ($test->token ?? $test->id));
        $questions = $this->getQuestions($id);
        $results = $this->getResultsSummary($id);

        return array_merge(compact('test', 'questions', 'results'), $this->getCreateViewData($id));
    }

    /**
     * Create an entrance test.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return $this->repository->create($data);
    }

    /**
     * Validate and create an entrance test with an optional image.
     *
     * @param Request $request
     *
     * @return int
     */
    public function createFromRequest(Request $request): int
    {
        $data = $this->validator->validateCreate($request);
        $data = $this->prepareFormData($data);
        $image = $this->storeImage($request);

        if ($image) {
            $data['image'] = $image['url'];
        }

        try {
            return $this->repository->create($data);
        } catch (Throwable $exception) {
            if ($image) {
                Storage::disk($image['disk'])->delete($image['path']);
            }

            if ($exception instanceof DomainException) {
                throw ValidationException::withMessages(['exam_id' => $exception->getMessage()]);
            }

            throw $exception;
        }
    }

    /**
     * Update an entrance test.
     *
     * @param int $id
     * @param array $data
     *
     * @return bool
     */
    public function update(int $id, array $data): bool
    {
        return $this->repository->update($id, $data);
    }

    /**
     * Validate and update an entrance test while preserving its current image.
     *
     * @param Request $request
     * @param int $id
     *
     * @return bool
     */
    public function updateFromRequest(Request $request, int $id): bool
    {
        $test = $this->getById($id);

        if (!$test) {
            abort(404);
        }

        $data = $this->prepareFormData($this->validator->validateUpdate($request, $id));
        $image = $this->storeImage($request);

        if ($image) {
            $data['image'] = $image['url'];
        }

        try {
            $updated = $this->repository->update($id, $data);
        } catch (Throwable $exception) {
            if ($image) {
                Storage::disk($image['disk'])->delete($image['path']);
            }

            if ($exception instanceof DomainException) {
                throw ValidationException::withMessages(['exam_id' => $exception->getMessage()]);
            }

            throw $exception;
        }

        if ($updated && $image) {
            $this->deletePreviousImage($test->image);
        }

        return $updated;
    }

    /**
     * Delete an entrance test and its legacy questions and attempts.
     *
     * @param int $id
     *
     * @return bool
     */
    public function delete(int $id): bool
    {
        return $this->repository->delete($id);
    }

    /**
     * Get entrance test questions and answers.
     *
     * @param int $testId
     *
     * @return array
     */
    public function getQuestions(int $testId): array
    {
        return $this->repository->getQuestions($testId);
    }

    /**
     * Add an entrance test question from the request.
     *
     * @param Request $request
     * @param int $testId
     *
     * @return int
     */
    public function addQuestionFromRequest(Request $request, int $testId): int
    {
        $this->validator->validateQuestion($request);
        $answers = [];

        foreach ((array)$request->input('answer_content', []) as $index => $content) {
            $answers[] = [
                'content' => $content,
                'is_correct' => in_array($index, (array)$request->input('correct_answers', [])) ? 1 : 0,
            ];
        }

        return $this->addQuestion($testId, [
            'content' => $request->input('content'),
            'type' => $request->input('type', 'single'),
            'explanation' => $request->input('explanation'),
            'points' => $request->input('points', 1),
            'answers' => $answers,
        ]);
    }

    /**
     * Add a question to an entrance test.
     *
     * @param int $testId
     * @param array $data
     *
     * @return int
     */
    public function addQuestion(int $testId, array $data): int
    {
        $this->ensureLegacyQuestionsEditable($testId);

        return $this->repository->addQuestion($testId, $data);
    }

    /**
     * Delete an entrance test question.
     *
     * @param int $questionId
     *
     * @return bool
     */
    public function deleteQuestion(int $questionId): bool
    {
        $testId = $this->repository->getQuestionTestId($questionId);

        if (!$testId) {
            abort(404);
        }

        $this->ensureLegacyQuestionsEditable($testId);

        return $this->repository->deleteQuestion($questionId);
    }

    /**
     * Get entrance test attempts.
     *
     * @param int $testId
     *
     * @return array
     */
    public function getAttempts(int $testId): array
    {
        return $this->repository->getAttempts($testId);
    }

    /**
     * Get entrance test result counts and attempts.
     *
     * @param int $testId
     *
     * @return array
     */
    public function getResultsSummary(int $testId): array
    {
        $test = $this->getById($testId);
        $attempts = $this->getAttempts($testId);
        $passed = 0;

        foreach ($attempts as $attempt) {
            if ($attempt->finished_at && $attempt->score >= ($test->pass_score ?? 50)) {
                $passed++;
            }
        }

        return [
            'test' => $test,
            'total' => count($attempts),
            'passed' => $passed,
            'failed' => count($attempts) - $passed,
            'attempts' => $attempts,
        ];
    }

    /**
     * Toggle public/private status of an entrance test.
     *
     * @param int $id
     *
     * @return array
     */
    public function toggleStatus(int $id): array
    {
        return $this->repository->toggleStatus($id);
    }

    private function formatOpenPeriod(?string $startAt, ?string $endAt): string
    {
        if (!$startAt && !$endAt) {
            return 'Chưa thiết lập';
        }

        $start = $startAt ? CarbonImmutable::parse($startAt)->format('d/m/Y') : null;
        $end = $endAt ? CarbonImmutable::parse($endAt)->format('d/m/Y') : null;

        if ($start && $end) {
            return $start . ' – ' . $end;
        }

        return $start ? 'Từ ' . $start : 'Đến ' . $end;
    }

    private function formatUpdatedAt(?string $timestamp): string
    {
        return $timestamp ? CarbonImmutable::parse($timestamp)->format('d/m/Y H:i') : 'Chưa cập nhật';
    }

    /**
     * Build options for the placement exam selector.
     *
     * @param int|null $testId
     *
     * @return array
     */
    private function getExamSelectOptions(?int $testId): array
    {
        return $this->repository->getPlacementExams($testId)
            ->map(static function (object $exam): array {
                return [
                    'value' => (string)$exam->id,
                    'label' => (string)$exam->title . ' (#' . $exam->id . ', ' . ('published' === $exam->status ? 'Đã phát hành' : ('closed' === $exam->status ? 'Đã đóng' : 'Nháp')) . ')',
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Normalize validated form values for persistence.
     *
     * @param array $data
     *
     * @return array
     */
    private function prepareFormData(array $data): array
    {
        unset($data['image']);

        foreach (['start_at', 'end_at'] as $field) {
            $data[$field] = !empty($data[$field])
                ? CarbonImmutable::createFromFormat('Y-m-d\TH:i', $data[$field])->format('Y-m-d H:i:s')
                : null;
        }

        if (isset($data['status'])) {
            $data['status'] = in_array($data['status'], ['private', 'draft'], true) ? 'private' : 'public';
            $data['is_public'] = 'public' === $data['status'] ? 1 : 0;
        }

        return $data;
    }

    /**
     * Store an uploaded entrance test image.
     *
     * @param Request $request
     *
     * @return array|null
     */
    private function storeImage(Request $request): ?array
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $r2Url = trim((string)config('filesystems.disks.r2.url'));

        if ('' !== $r2Url && config('filesystems.disks.r2.key')) {
            try {
                $path = $request->file('image')->store('center_entrance_tests', 'r2');

                if ($path) {
                    return [
                        'url' => rtrim($r2Url, '/') . '/' . $path,
                        'disk' => 'r2',
                        'path' => $path,
                    ];
                }
            } catch (Throwable $exception) {
                Log::warning('Entrance test image R2 upload failed: ' . $exception->getMessage());
            }
        }

        $path = $request->file('image')->store('center_entrance_tests', 'public');

        if (!$path) {
            throw new RuntimeException('Không thể lưu ảnh đại diện bài kiểm tra.');
        }

        return [
            'url' => '/storage/' . $path,
            'disk' => 'public',
            'path' => $path,
        ];
    }

    /**
     * Remove a previously stored entrance test image.
     *
     * @param string|null $url
     *
     * @return void
     */
    private function deletePreviousImage(?string $url): void
    {
        if (!$url) {
            return;
        }

        if (str_starts_with($url, '/storage/center_entrance_tests/')) {
            Storage::disk('public')->delete(substr($url, strlen('/storage/')));

            return;
        }

        $r2Url = rtrim((string)config('filesystems.disks.r2.url'), '/');
        $prefix = $r2Url . '/center_entrance_tests/';

        if ('' !== $r2Url && str_starts_with($url, $prefix)) {
            try {
                Storage::disk('r2')->delete('center_entrance_tests/' . substr($url, strlen($prefix)));
            } catch (Throwable $exception) {
                Log::warning('Entrance test image R2 cleanup failed: ' . $exception->getMessage());
            }
        }
    }

    /**
     * Prevent editing unused legacy questions after an exam is linked.
     *
     * @param int $testId
     *
     * @return void
     */
    private function ensureLegacyQuestionsEditable(int $testId): void
    {
        $test = $this->getById($testId);

        if (!$test) {
            abort(404);
        }

        if ($test->exam_id) {
            throw ValidationException::withMessages([
                'exam_id' => 'Bài kiểm tra đã liên kết với đề thi. Hãy sửa câu hỏi trong phân hệ Đề Thi.',
            ]);
        }
    }
}
