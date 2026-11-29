<?php

namespace App\Services\Center;

use App\Repository\Center\ProgramRevisionRepository;
use JsonException;

class ProgramRevisionPublishService
{
    public function __construct(
        private readonly ProgramRevisionSnapshotService $snapshotService,
        private readonly ProgramRevisionAssetService $assetService,
        private readonly ProgramRevisionRepository $revisionRepository
    ) {
    }

    /**
     * Record a new snapshot of the currently saved program structure.
     *
     * @param int $programId
     * @param string $changeNote
     * @param string $actor
     *
     * @throws JsonException
     *
     * @return array
     */
    public function publish(
        int $programId,
        string $changeNote,
        string $actor
    ): array {
        return $this->save($programId, $changeNote, $actor, true);
    }

    /**
     * Refresh the current snapshot, creating version one when none exists.
     *
     * @param int $programId
     * @param string $changeNote
     * @param string $actor
     *
     * @throws JsonException
     *
     * @return array
     */
    public function updateCurrent(int $programId, string $changeNote, string $actor): array
    {
        return $this->save($programId, $changeNote, $actor, false);
    }

    /**
     * Capture and store the requested revision state.
     *
     * @param int $programId
     * @param string $changeNote
     * @param string $actor
     * @param bool $createNew
     *
     * @throws JsonException
     *
     * @return array
     */
    private function save(int $programId, string $changeNote, string $actor, bool $createNew): array
    {
        $expectedRevisionId = $this->revisionRepository->currentRevisionId($programId);
        $snapshot = $this->snapshotService->capture($programId, false);
        $inventory = $this->assetService->inspect($snapshot);
        $snapshotJson = json_encode(
            $snapshot,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        $manifestJson = json_encode(
            [
                'external_urls' => $inventory['external_urls'],
                'unresolved_paths' => $inventory['unresolved_paths'],
            ],
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        $saveRevision = !$createNew && null !== $expectedRevisionId
            ? $this->revisionRepository->updateCurrent(...)
            : $this->revisionRepository->publish(...);
        $revisionId = $saveRevision(
            $programId,
            $expectedRevisionId,
            (string)($snapshot['program']['ten'] ?? ''),
            $changeNote,
            $snapshotJson,
            $manifestJson,
            hash('sha256', $snapshotJson),
            count($snapshot['missing_references'] ?? []),
            $actor
        );

        return [
            'revision_id' => $revisionId,
            'external_url_count' => count($inventory['external_urls']),
            'missing_reference_count' => count($snapshot['missing_references'] ?? []),
        ];
    }
}
