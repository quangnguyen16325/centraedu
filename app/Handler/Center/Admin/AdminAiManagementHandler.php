<?php

namespace App\Handler\Center\Admin;

use App\Repository\Center\AiTutorRepository;
use App\Services\Center\AiDocumentRagService;
use App\Services\Center\AiLlmClientService;

class AdminAiManagementHandler
{
    public function __construct(
        private readonly AiTutorRepository $repository,
        private readonly AiDocumentRagService $ragService,
        private readonly AiLlmClientService $llmClient
    ) {
    }

    /**
     * Get dashboard view data for Admin AI Knowledge Base & Provider settings.
     *
     * @return array
     */
    public function getDashboardData(): array
    {
        $materials = $this->repository->getAllPdfMaterials();
        $ids = $materials->pluck('id')->map(static fn ($id): int => (int)$id)->all();
        $chunkMeta = $this->repository->getChunkCountsByMaterialIds($ids);

        $documents = $materials->map(static function ($mat) use ($chunkMeta): array {
            $meta = $chunkMeta[(int)$mat->id] ?? ['count' => 0, 'last_indexed_at' => null];

            return [
                'id' => (int)$mat->id,
                'title' => (string)$mat->ten,
                'file_name' => (string)($mat->file_name ?? ''),
                'file_path' => (string)($mat->file_path ?? ''),
                'file_size' => (int)($mat->file_size ?? 0),
                'program_name' => (string)($mat->program_name ?? 'Chung'),
                'chunks' => $meta['count'],
                'last_indexed_at' => $meta['last_indexed_at'],
            ];
        })->values()->all();

        return [
            'stats' => $this->repository->getAdminDashboardStats(),
            'documents' => $documents,
            'effectiveConfig' => $this->llmClient->getEffectiveConfig(),
            'providers' => (array)config('ai.providers', []),
        ];
    }

    /**
     * Re-index a single PDF document or all PDF documents into the RAG chunk store.
     *
     * @param int|null $tailieuId
     *
     * @return array
     */
    public function reindexDocuments(?int $tailieuId = null): array
    {
        if ($tailieuId && $tailieuId > 0) {
            $material = $this->repository->findMaterialById($tailieuId);

            if (!$material) {
                return [
                    'ok' => false,
                    'message' => 'Không tìm thấy tài liệu PDF yêu cầu.',
                    'results' => [],
                ];
            }

            $res = $this->ragService->indexMaterial($material);

            return [
                'ok' => true,
                'message' => "Đã đồng bộ RAG tài liệu \"{$res['title']}\" ({$res['chunks_indexed']} đoạn tri thức).",
                'results' => [$res],
            ];
        }

        $materials = $this->repository->getAllPdfMaterials();
        $results = [];
        $totalChunks = 0;

        foreach ($materials as $material) {
            $res = $this->ragService->indexMaterial($material);
            $results[] = $res;
            $totalChunks += $res['chunks_indexed'];
        }

        return [
            'ok' => true,
            'message' => sprintf('Đã đồng bộ toàn bộ %d tài liệu PDF (%d đoạn tri thức RAG).', count($results), $totalChunks),
            'results' => $results,
        ];
    }

    /**
     * Save AI provider settings into database settings.
     *
     * @param array $input
     *
     * @return array
     */
    public function saveSettings(array $input): array
    {
        $providers = (array)config('ai.providers', []);
        $provider = trim((string)($input['provider'] ?? 'groq'));

        if (!isset($providers[$provider])) {
            $provider = 'groq';
        }

        $payload = [
            'ai.provider' => $provider,
            'ai.model' => trim((string)($input['model'] ?? '')),
            'ai.base_url' => trim((string)($input['base_url'] ?? '')),
        ];

        $clearApiKey = !empty($input['clear_api_key']);
        $apiKey = trim((string)($input['api_key'] ?? ''));

        if ($clearApiKey) {
            $payload['ai.api_key'] = '';
        } elseif ('' !== $apiKey) {
            $payload['ai.api_key'] = $apiKey;
        }

        $this->repository->saveAiSettings($payload);

        return $this->llmClient->getEffectiveConfig();
    }

    /**
     * Test connectivity to the configured LLM provider.
     *
     * @return array
     */
    public function testConnection(): array
    {
        return $this->llmClient->testConnection();
    }
}
