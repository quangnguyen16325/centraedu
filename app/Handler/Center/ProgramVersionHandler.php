<?php

namespace App\Handler\Center;

use App\Constants\CenterProgramVersionConstants;
use App\Repository\Center\ProgramRevisionDraftRepository;
use App\Repository\Center\ProgramRevisionRepository;
use App\Services\Center\ProgramVersionService;
use App\Services\Center\ProgramRevisionRestoreService;
use App\Validators\Request\CenterProgramRevisionHistoryValidator;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class ProgramVersionHandler
{
    public function __construct(
        private readonly ProgramRevisionRepository $revisionRepository,
        private readonly ProgramRevisionDraftRepository $draftRepository,
        private readonly CenterProgramRevisionHistoryValidator $historyValidator,
        private readonly ProgramVersionService $programVersionService,
        private readonly ProgramRevisionRestoreService $restoreService
    ) {
    }

    /**
     * Build the saved program history index.
     *
     * @param Request $request
     *
     * @return array
     */
    public function getRevisionIndexData(Request $request): array
    {
        $filters = $this->historyValidator->validateIndex($request);
        $revisions = $this->revisionRepository->paginateHistory(
            $filters['keyword'] ?? null,
            $filters['state'] ?? null
        );
        $revisions->getCollection()->transform(function (object $revision): object {
            $revision->is_current = (int)$revision->id === (int)$revision->current_revision_id;
            $revision->is_latest = (int)$revision->revision_number
                === (int)$revision->latest_revision_number;
            $revision->published_at_display = Carbon::parse($revision->published_at)
                ->format(CenterProgramVersionConstants::DATETIME_FORMAT);

            return $revision;
        });
        $drafts = ($filters['page'] ?? 1) > 1
            || CenterProgramVersionConstants::HISTORY_CURRENT === ($filters['state'] ?? null)
            || CenterProgramVersionConstants::HISTORY_LATEST === ($filters['state'] ?? null)
            || CenterProgramVersionConstants::HISTORY_PREVIOUS === ($filters['state'] ?? null)
            ? collect()
            : $this->draftRepository->listForHistory($filters['keyword'] ?? null);
        $drafts->transform(function (object $draft): object {
            $draft->updated_at_display = Carbon::parse($draft->updated_at)
                ->format(CenterProgramVersionConstants::DATETIME_FORMAT);
            $draft->next_revision_number = (int)($draft->base_revision_number ?? 0) + 1;

            return $draft;
        });
        $historyStats = $this->revisionRepository->historyStats();
        $historyStats['drafts'] = $this->draftRepository->count();

        return [
            'revisions' => $revisions,
            'drafts' => $drafts,
            'historyStats' => $historyStats,
            'historyFilters' => $filters,
            'historyStateOptions' => [
                ['value' => CenterProgramVersionConstants::HISTORY_CURRENT, 'label' => 'Đang sử dụng'],
                ['value' => CenterProgramVersionConstants::HISTORY_LATEST, 'label' => 'Phiên bản mới nhất'],
                ['value' => CenterProgramVersionConstants::HISTORY_PREVIOUS, 'label' => 'Phiên bản trước'],
                ['value' => CenterProgramVersionConstants::HISTORY_DRAFT, 'label' => 'Bản nháp'],
            ],
        ];
    }

    /**
     * Get a read-only detail page for one saved program revision.
     *
     * @param int $programId
     * @param int $revisionId
     *
     * @return array
     */
    public function getRevisionDetailData(int $programId, int $revisionId): array
    {
        return $this->programVersionService->getRevisionDetailData($programId, $revisionId);
    }

    /**
     * Restore a historical revision and make it current.
     *
     * @param int $programId
     * @param int $revisionId
     * @param Request $request
     * @param string $actor
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function restoreRevision(
        int $programId,
        int $revisionId,
        Request $request,
        string $actor
    ): array {
        $data = $this->historyValidator->validateRestore($request);

        try {
            return $this->restoreService->restore(
                $programId,
                $revisionId,
                (int)$data['expected_current_revision_id'],
                $actor
            );
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                'revision' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Build the class synchronization page data.
     *
     * @param int $programId
     * @param int $revisionId
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getSynchronizationData(
        int $programId,
        int $revisionId,
        Request $request
    ): array {
        $filters = $this->historyValidator->validateSyncIndex($request);

        try {
            $data = $this->restoreService->getSynchronizationData(
                $programId,
                $revisionId,
                $filters['keyword'] ?? null
            );
            $data['idempotencyKey'] = (string)Str::uuid();
            $data['syncResult'] = $request->session()->get('program_sync_result');

            return $data;
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                'revision' => $exception->getMessage(),
            ]);
        }
    }

    /**
     * Synchronize the current revision into selected classes.
     *
     * @param int $programId
     * @param int $revisionId
     * @param Request $request
     * @param string $actor
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function synchronizeClasses(
        int $programId,
        int $revisionId,
        Request $request,
        string $actor
    ): array {
        $data = $this->historyValidator->validateSync($request);

        try {
            return $this->restoreService->synchronize(
                $programId,
                $revisionId,
                $data['class_ids'],
                $data['mode'],
                $data['idempotency_key'],
                !empty($data['overwrite_custom_confirmed']),
                $actor
            );
        } catch (RuntimeException $exception) {
            throw ValidationException::withMessages([
                'synchronization' => $exception->getMessage(),
            ]);
        }
    }
}
