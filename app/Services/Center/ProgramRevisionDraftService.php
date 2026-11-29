<?php

namespace App\Services\Center;

use App\Repository\Center\ProgramRevisionDraftRepository;
use App\Repository\Center\ProgramRevisionRepository;
use Closure;
use JsonException;
use RuntimeException;

class ProgramRevisionDraftService
{
    public function __construct(
        private readonly ProgramRevisionDraftRepository $draftRepository,
        private readonly ProgramRevisionRepository $revisionRepository
    ) {
    }

    /**
     * Save the editable state without changing the published program.
     *
     * @param int $programId
     * @param array $payload
     * @param array $editorState
     * @param string $actor
     *
     * @throws JsonException
     *
     * @return void
     */
    public function save(int $programId, array $payload, array $editorState, string $actor): void
    {
        $existing = $this->draftRepository->findForProgram($programId);
        $baseRevisionId = $existing
            ? (null === $existing->base_revision_id ? null : (int)$existing->base_revision_id)
            : $this->revisionRepository->currentRevisionId($programId);
        $payloadJson = json_encode(
            $payload,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );
        $editorStateJson = json_encode(
            $editorState,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        $this->draftRepository->upsert(
            $programId,
            $baseRevisionId,
            (string)($payload['ten'] ?? ''),
            $payloadJson,
            $editorStateJson,
            hash('sha256', $payloadJson),
            $actor
        );
    }

    /**
     * Read and verify the editable draft.
     *
     * @param int $programId
     *
     * @throws JsonException|RuntimeException
     *
     * @return array|null
     */
    public function get(int $programId): ?array
    {
        $draft = $this->draftRepository->findForProgram($programId);

        if (!$draft) {
            return null;
        }

        return $this->decode($draft);
    }

    /**
     * Publish the current draft through the supplied program writer.
     *
     * @param int $programId
     * @param Closure $publisher
     *
     * @throws JsonException|RuntimeException
     *
     * @return mixed
     */
    public function publish(int $programId, Closure $publisher): mixed
    {
        return $this->draftRepository->transaction(function () use ($programId, $publisher): mixed {
            $currentRevisionId = $this->draftRepository->currentRevisionIdForUpdate($programId);
            $draft = $this->draftRepository->findForProgramForUpdate($programId);

            if (!$draft) {
                throw new RuntimeException('Không tìm thấy bản nháp để áp dụng.');
            }

            $baseRevisionId = null === $draft->base_revision_id ? null : (int)$draft->base_revision_id;

            if ($baseRevisionId !== $currentRevisionId) {
                throw new RuntimeException('Phiên bản đang sử dụng đã thay đổi. Vui lòng kiểm tra lại bản nháp trước khi áp dụng.');
            }

            $decoded = $this->decode($draft);
            $result = $publisher($decoded['payload']);

            $this->draftRepository->delete($programId, (int)$draft->id);

            return $result;
        });
    }

    /**
     * Decode and verify a persisted draft.
     *
     * @param object $draft
     *
     * @throws JsonException|RuntimeException
     *
     * @return array
     */
    private function decode(object $draft): array
    {
        $payloadJson = (string)$draft->payload_json;

        if (!hash_equals((string)$draft->payload_sha256, hash('sha256', $payloadJson))) {
            throw new RuntimeException('Dữ liệu bản nháp không còn hợp lệ.');
        }

        return [
            'id' => (int)$draft->id,
            'program_id' => (int)$draft->program_id,
            'base_revision_id' => null === $draft->base_revision_id ? null : (int)$draft->base_revision_id,
            'title' => (string)$draft->title,
            'payload' => json_decode($payloadJson, true, 512, JSON_THROW_ON_ERROR),
            'editor_state' => json_decode((string)$draft->editor_state_json, true, 512, JSON_THROW_ON_ERROR),
            'saved_by' => (string)$draft->saved_by,
            'updated_at' => (string)$draft->updated_at,
        ];
    }
}
