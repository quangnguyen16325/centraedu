<?php

namespace App\Services\Center;

use App\Repository\Center\TaiLieuRepository;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterPdfPreviewService
{
    public function __construct(
        private readonly TaiLieuRepository $repository
    ) {
    }

    /**
     * Stream a PDF from the material library for in-app reading.
     *
     * @param int $id
     *
     * @return StreamedResponse
     */
    public function preview(int $id): StreamedResponse
    {
        $item = $this->repository->find($id);

        if (!$item || !$item->file_path) {
            abort(404);
        }

        $fileName = $item->file_name ?: '';
        $nameExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $pathExtension = strtolower(pathinfo(parse_url($item->file_path, PHP_URL_PATH) ?: $item->file_path, PATHINFO_EXTENSION));

        if ($nameExtension !== 'pdf' && $pathExtension !== 'pdf') {
            abort(404);
        }

        $headers = [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ];
        $filePath = $item->file_path;
        $r2Url = config('filesystems.disks.r2.url');
        $r2Base = $r2Url ? rtrim($r2Url, '/') . '/' : null;
        $r2Host = parse_url($filePath, PHP_URL_HOST);

        if ($this->isR2Path($filePath, $r2Base, $r2Host)) {
            $key = $r2Base && str_starts_with($filePath, $r2Base)
                ? substr($filePath, strlen($r2Base))
                : ltrim(parse_url($filePath, PHP_URL_PATH) ?: '', '/');

            if (!Storage::disk('r2')->exists($key)) {
                abort(404);
            }

            return Storage::disk('r2')->response($key, null, $headers);
        }

        $path = parse_url($filePath, PHP_URL_PATH) ?: $filePath;
        $localPath = ltrim(preg_replace('#^/?storage/#', '', $path), '/');

        if (Storage::disk('public')->exists($localPath)) {
            return Storage::disk('public')->response($localPath, null, $headers);
        }

        $host = parse_url($filePath, PHP_URL_HOST);

        if ($host !== 'storage.cluster.cloudworks.asia' || !str_starts_with($filePath, 'https://')) {
            abort(404);
        }

        $remote = Http::timeout(30)->withOptions(['stream' => true])->get($filePath);

        if (!$remote->successful()) {
            abort(404);
        }

        return response()->stream(function () use ($remote): void {
            $body = $remote->toPsrResponse()->getBody();

            while (!$body->eof()) {
                echo $body->read(8192);
            }
        }, 200, $headers);
    }

    /**
     * Determine whether a material path is stored on the configured R2 bucket.
     *
     * @param string $filePath
     * @param string|null $r2Base
     * @param string|null $r2Host
     *
     * @return bool
     */
    private function isR2Path(string $filePath, ?string $r2Base, ?string $r2Host): bool
    {
        return ($r2Base && str_starts_with($filePath, $r2Base))
            || ($r2Host && (
                str_ends_with($r2Host, 'r2.cloudflarestorage.com')
                || str_ends_with($r2Host, '.r2.dev')
            ));
    }
}
