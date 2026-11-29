<?php

namespace App\Handler\TrungTam;

use App\Repository\Center\CenterTaiLieuRepository;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;

class CenterTaiLieuHandler
{
    public function __construct(
        private readonly CenterTaiLieuRepository $repository
    ) {
    }

    /**
     * Get all center documents.
     *
     * @return Collection
     */
    public function getAll(): Collection
    {
        return $this->repository->getAllOrdered();
    }

    /**
     * Store uploaded document file and metadata.
     *
     * @param UploadedFile $file
     * @param string|null $name
     * @param string|null $type
     * @param string|null $createdBy
     *
     * @return void
     */
    public function upload(UploadedFile $file, ?string $name, ?string $type, ?string $createdBy): void
    {
        $path = $file->store('center_tailieu', 'public');

        $this->repository->insertDocument([
            'ten' => $name ?: $file->getClientOriginalName(),
            'file_path' => '/storage/' . $path,
            'loai' => $type ?: 'document',
            'created_by' => $createdBy,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Delete a document by ID.
     *
     * @param int $id
     *
     * @return void
     */
    public function delete(int $id): void
    {
        $this->repository->deleteDocument($id);
    }

    /**
     * Find a document and resolve its local storage path for download.
     *
     * @param int $id
     *
     * @return array|null
     */
    public function resolveDownload(int $id): ?array
    {
        $doc = $this->repository->findDocument($id);

        if (!$doc) {
            return null;
        }

        $path = storage_path('app/public/' . ltrim(str_replace('/storage/', '', (string)$doc->file_path), '/'));

        return [
            'doc' => $doc,
            'path' => $path,
            'exists' => file_exists($path),
        ];
    }
}
