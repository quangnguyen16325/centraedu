<?php

namespace App\Services\Center;

use App\Repository\Center\TaiLieuRepository;
use DOMDocument;
use DOMNode;
use DOMXPath;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Reader\IReadFilter;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Symfony\Component\Process\Process;
use Throwable;
use ZipArchive;

class CenterOfficePreviewService implements IReadFilter
{
    private const MAX_BYTES = 52428800;
    private const PREVIEW_ROWS = 200;
    private const PREVIEW_COLUMNS = 30;
    private const PREVIEW_SHEETS = 8;
    private const DOCX_STREAM_CHUNK_BYTES = 24576;
    private const EXTENSIONS = ['doc', 'docx', 'xls', 'xlsx', 'odt', 'ods', 'ppt', 'pptx', 'odp'];

    public function __construct(
        private readonly TaiLieuRepository $repository,
        private readonly string $converter = 'soffice'
    ) {
    }

    /**
     * Render an Office document without requiring a public file URL.
     *
     * @param int $id
     * @param bool $readOnly
     *
     * @return Response|StreamedResponse
     */
    public function preview(int $id, bool $readOnly = false): Response|StreamedResponse
    {
        $material = $this->repository->find($id);
        $name = (string)($material->file_name ?? $material->ten ?? '');
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!$extension) {
            $extension = strtolower(pathinfo(parse_url((string)($material->file_path ?? ''), PHP_URL_PATH) ?: '', PATHINFO_EXTENSION));
        }

        if (!$material || !$material->file_path || !in_array($extension, self::EXTENSIONS, true)) {
            abort(404);
        }

        if ($readOnly && 'docx' === $extension) {
            $previewName = 'docx' === strtolower(pathinfo($name, PATHINFO_EXTENSION)) ? $name : $name . '.docx';

            return $this->previewReadOnlyFile($material->file_path, $previewName, $material->storage_type ?? null);
        }

        $directory = sys_get_temp_dir() . '/center-office-preview-' . Str::random(16);

        if (!mkdir($directory, 0700)) {
            throw new RuntimeException('Không thể chuẩn bị bản xem trước tài liệu.');
        }

        try {
            $sourcePath = $directory . '/source.' . $extension;
            $this->copyMaterialTo($material->file_path, $sourcePath, $material->storage_type ?? null);
            $pdfPath = $this->convertToPdf($sourcePath, $directory);

            if ($pdfPath) {
                return response()->stream(function () use ($pdfPath, $directory): void {
                    try {
                        readfile($pdfPath);
                    } finally {
                        $this->removeDirectory($directory);
                    }
                }, 200, [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="preview.pdf"',
                    'Cache-Control' => 'private, no-store',
                    'X-Content-Type-Options' => 'nosniff',
                ]);
            }

            $body = match ($extension) {
                'xlsx', 'xls' => $this->spreadsheetHtml($sourcePath, $extension),
                'docx' => $this->docxHtml($sourcePath),
                default => '<p>Máy chủ chưa hỗ trợ xem trước định dạng này.</p>',
            };

            return response($this->htmlDocument($name, $body), 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'",
            ]);
        } finally {
            if (!isset($pdfPath) || !$pdfPath) {
                $this->removeDirectory($directory);
            }
        }
    }

    /**
     * Render a student document as inert HTML without download or print controls.
     *
     * @param string $filePath
     * @param string $name
     * @param string|null $storage
     *
     * @return Response|StreamedResponse
     */
    public function previewReadOnlyFile(string $filePath, string $name, ?string $storage = null): Response|StreamedResponse
    {
        $extension = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        abort_unless(in_array($extension, ['docx', 'xlsx', 'xls'], true), 422, 'Định dạng này chưa có bản xem chỉ đọc.');
        $directory = sys_get_temp_dir() . '/center-office-readonly-' . Str::random(16);

        if (!mkdir($directory, 0700)) {
            throw new RuntimeException('Không thể chuẩn bị bản xem tài liệu.');
        }

        $streamed = false;

        try {
            $source = $directory . '/source.' . $extension;
            $this->copyMaterialTo($filePath, $source, $storage);

            if ('docx' === $extension) {
                $this->validateReadOnlyDocx($source);
                $nonce = Str::random(32);

                $marker = 'DOCX_STREAM_' . Str::random(32);
                $html = view('trungtam.hocvien.partials.homework_docx_reader', [
                    'name' => $name,
                    'documentData' => $marker,
                    'nonce' => $nonce,
                ])->render();
                $parts = explode($marker, $html, 2);

                if (2 !== count($parts)) {
                    throw new RuntimeException('Không thể chuẩn bị khung xem tài liệu.');
                }

                $handle = fopen($source, 'rb');

                if (false === $handle) {
                    throw new RuntimeException('Không thể đọc tài liệu.');
                }

                register_shutdown_function(function () use ($directory, $handle): void {
                    if (is_resource($handle)) {
                        fclose($handle);
                    }

                    $this->removeDirectory($directory);
                });
                $streamed = true;

                return response()->stream(function () use ($parts, $handle, $directory): void {
                    try {
                        echo $parts[0];
                        $pending = '';

                        while (!feof($handle)) {
                            $chunk = fread($handle, self::DOCX_STREAM_CHUNK_BYTES);

                            if (false === $chunk) {
                                throw new RuntimeException('Không thể đọc tài liệu.');
                            }

                            $pending .= $chunk;
                            $length = strlen($pending) - strlen($pending) % 3;
                            echo base64_encode(substr($pending, 0, $length));
                            $pending = substr($pending, $length);
                        }

                        echo base64_encode($pending);
                        echo $parts[1];
                    } finally {
                        fclose($handle);
                        $this->removeDirectory($directory);
                    }
                }, 200, [
                    'Content-Type' => 'text/html; charset=UTF-8',
                    'Cache-Control' => 'private, no-store',
                    'X-Content-Type-Options' => 'nosniff',
                    'X-Frame-Options' => 'SAMEORIGIN',
                    'Content-Security-Policy' => "default-src 'none'; script-src 'nonce-" . $nonce . "'; style-src 'unsafe-inline'; img-src data: blob:; font-src data: blob:; frame-ancestors 'self'; sandbox allow-scripts",
                ]);
            }

            $body = $this->spreadsheetHtml($source, $extension);

            return response($this->htmlDocument($name, $body), 200, [
                'Content-Type' => 'text/html; charset=UTF-8',
                'Cache-Control' => 'private, no-store',
                'X-Content-Type-Options' => 'nosniff',
                'X-Frame-Options' => 'SAMEORIGIN',
                'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; frame-ancestors 'self'; sandbox",
            ]);
        } finally {
            if (!$streamed) {
                $this->removeDirectory($directory);
            }
        }
    }

    /**
     * Accept only cells inside the bounded Office preview window.
     *
     * @param string $columnAddress
     * @param int $row
     * @param string $worksheetName
     *
     * @return bool
     */
    public function readCell($columnAddress, $row, $worksheetName = ''): bool
    {
        return $row >= 1 && $row <= self::PREVIEW_ROWS
            && Coordinate::columnIndexFromString($columnAddress) <= self::PREVIEW_COLUMNS;
    }

    /**
     * Bound compressed and expanded DOCX data before browser rendering.
     *
     * @param string $source
     *
     * @return void
     */
    private function validateReadOnlyDocx(string $source): void
    {
        abort_if(filesize($source) > 20 * 1024 * 1024, 422, 'Tài liệu vượt giới hạn xem trước 20 MB.');
        $zip = new ZipArchive();
        abort_unless(true === $zip->open($source), 422, 'File DOCX không hợp lệ.');

        try {
            abort_if($zip->numFiles > 2000 || false === $zip->locateName('word/document.xml'), 422, 'File DOCX không hợp lệ.');
            $maxEntryBytes = 20 * 1024 * 1024;
            $maxTotalBytes = 100 * 1024 * 1024;
            $totalBytes = 0;

            for ($index = 0; $index < $zip->numFiles; $index++) {
                $entry = $zip->statIndex($index);
                $entryName = (string)($entry['name'] ?? '');

                if (
                    '' === $entryName
                    || str_starts_with($entryName, '/')
                    || str_contains($entryName, '\\')
                    || str_contains($entryName, '../')
                    || '..' === $entryName
                    || str_ends_with($entryName, '/..')
                ) {
                    abort(422, 'File DOCX chứa đường dẫn không hợp lệ.');
                }

                abort_if(($entry['size'] ?? 0) > $maxEntryBytes, 422, 'Nội dung DOCX vượt giới hạn xem trước.');

                $stream = $zip->getStream($entryName);

                if (false === $stream) {
                    abort(422, 'File DOCX không hợp lệ.');
                }

                $entryBytes = 0;

                try {
                    while (!feof($stream)) {
                        $chunk = fread($stream, 65536);

                        if (false === $chunk) {
                            abort(422, 'File DOCX không hợp lệ.');
                        }

                        $chunkLen = strlen($chunk);
                        $entryBytes += $chunkLen;
                        $totalBytes += $chunkLen;

                        if ($entryBytes > $maxEntryBytes || $totalBytes > $maxTotalBytes) {
                            abort(422, 'Nội dung DOCX vượt giới hạn xem trước.');
                        }
                    }
                } finally {
                    fclose($stream);
                }
            }
        } finally {
            $zip->close();
        }
    }

    /**
     * Copy a stored material into the temporary conversion directory.
     *
     * @param string $filePath
     * @param string $targetPath
     * @param string|null $storage
     *
     * @return void
     */
    private function copyMaterialTo(string $filePath, string $targetPath, ?string $storage = null): void
    {
        $r2Url = rtrim((string)config('filesystems.disks.r2.url'), '/');
        $r2Host = parse_url($filePath, PHP_URL_HOST);

        if ('storage.cluster.cloudworks.asia' === $r2Host && str_starts_with($filePath, 'https://')) {
            $this->copyRemoteMaterialTo($filePath, $targetPath);

            return;
        }

        if ('r2' === $storage && !$r2Host) {
            $disk = Storage::disk('r2');
            $key = ltrim($filePath, '/');
        } elseif ($r2Url && str_starts_with($filePath, $r2Url . '/')) {
            $disk = Storage::disk('r2');
            $key = substr($filePath, strlen($r2Url) + 1);
        } elseif ($r2Host && (
            str_ends_with($r2Host, 'r2.cloudflarestorage.com')
            || str_ends_with($r2Host, '.r2.dev')
        )) {
            $disk = Storage::disk('r2');
            $key = ltrim((string)parse_url($filePath, PHP_URL_PATH), '/');
        } elseif ($r2Host) {
            abort(404);
        } else {
            $path = parse_url($filePath, PHP_URL_PATH) ?: $filePath;
            $disk = Storage::disk('public');
            $key = ltrim(preg_replace('#^/?storage/#', '', $path), '/');
        }

        if ('' === $key || str_contains($key, '..') || str_contains($key, '\\') || str_contains($key, "\0")) {
            abort(404);
        }

        if (!$disk->exists($key)) {
            abort(404);
        }

        $source = $disk->readStream($key);

        if (false === $source) {
            abort(404);
        }

        $target = fopen($targetPath, 'wb');

        if (false === $target) {
            fclose($source);

            throw new RuntimeException('Không thể chuẩn bị bản xem trước tài liệu.');
        }

        try {
            $size = stream_copy_to_stream($source, $target, self::MAX_BYTES + 1);

            if (false === $size || $size > self::MAX_BYTES) {
                throw new RuntimeException('Tài liệu vượt giới hạn xem trước 50 MB.');
            }
        } finally {
            fclose($source);
            fclose($target);
        }
    }

    /**
     * Copy a trusted legacy storage URL into the conversion directory.
     *
     * @param string $filePath
     * @param string $targetPath
     *
     * @return void
     */
    private function copyRemoteMaterialTo(string $filePath, string $targetPath): void
    {
        $response = Http::connectTimeout(3)->timeout(15)->withOptions(['stream' => true, 'allow_redirects' => false])->get($filePath);

        if (!$response->successful()) {
            abort(404);
        }

        $source = $response->toPsrResponse()->getBody();
        $target = fopen($targetPath, 'wb');

        if (false === $target) {
            throw new RuntimeException('Không thể chuẩn bị bản xem trước tài liệu.');
        }

        try {
            $size = 0;

            while (!$source->eof()) {
                $chunk = $source->read(8192);
                $size += strlen($chunk);

                if ($size > self::MAX_BYTES) {
                    throw new RuntimeException('Tài liệu vượt giới hạn xem trước 50 MB.');
                }

                fwrite($target, $chunk);
            }
        } finally {
            fclose($target);
            $source->close();
        }
    }

    /**
     * Convert an Office file to PDF when LibreOffice is available.
     *
     * @param string $sourcePath
     * @param string $directory
     *
     * @return string|null
     */
    private function convertToPdf(string $sourcePath, string $directory): ?string
    {
        try {
            $process = new Process([
                $this->converter,
                '-env:UserInstallation=file://' . $directory . '/profile',
                '--headless',
                '--convert-to',
                'pdf',
                '--outdir',
                $directory,
                $sourcePath,
            ]);
            $process->setTimeout(60);
            $process->run();
            $pdfPath = $directory . '/source.pdf';

            return $process->isSuccessful() && is_file($pdfPath) ? $pdfPath : null;
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * Render a bounded spreadsheet preview as HTML.
     *
     * @param string $sourcePath
     * @param string $extension
     *
     * @return string
     */
    private function spreadsheetHtml(string $sourcePath, string $extension = 'xlsx'): string
    {
        $readerType = 'xls' === strtolower($extension) ? 'Xls' : 'Xlsx';
        $reader = IOFactory::createReader($readerType);
        $reader->setReadDataOnly(true);
        $reader->setReadEmptyCells(false);
        $reader->setReadFilter($this);
        if (method_exists($reader, 'listWorksheetNames')) {
            $reader->setLoadSheetsOnly(array_slice($reader->listWorksheetNames($sourcePath), 0, self::PREVIEW_SHEETS));
        }
        $spreadsheet = $reader->load($sourcePath);
        $html = '';

        try {
            foreach (array_slice($spreadsheet->getAllSheets(), 0, self::PREVIEW_SHEETS) as $sheet) {
                $rows = min(self::PREVIEW_ROWS, $sheet->getHighestDataRow());
                $columns = min(self::PREVIEW_COLUMNS, Coordinate::columnIndexFromString($sheet->getHighestDataColumn()));
                $html .= '<section><h2>' . $this->escape($sheet->getTitle()) . '</h2><div class="table-wrap"><table>';

                for ($row = 1; $row <= $rows; $row++) {
                    $html .= '<tr>';

                    for ($column = 1; $column <= $columns; $column++) {
                        $cell = $sheet->getCell(Coordinate::stringFromColumnIndex($column) . $row);
                        $value = 'f' === $cell->getDataType() ? ($cell->getOldCalculatedValue() ?? $cell->getValue()) : $cell->getFormattedValue();
                        $html .= '<td>' . $this->escape((string)$value) . '</td>';
                    }

                    $html .= '</tr>';
                }

                $html .= '</table></div></section>';
            }
        } finally {
            $spreadsheet->disconnectWorksheets();
        }

        return $html;
    }

    /**
     * Render DOCX paragraphs and tables as HTML.
     *
     * @param string $sourcePath
     *
     * @return string
     */
    private function docxHtml(string $sourcePath): string
    {
        $zip = new ZipArchive();

        if (true !== $zip->open($sourcePath)) {
            throw new RuntimeException('Không thể đọc file DOCX.');
        }

        try {
            $entry = $zip->statName('word/document.xml');

            if (!$entry || $entry['size'] > self::MAX_BYTES) {
                throw new RuntimeException('Nội dung DOCX vượt giới hạn xem trước.');
            }
            $xml = $zip->getFromName('word/document.xml');
        } finally {
            $zip->close();
        }

        if (false === $xml) {
            throw new RuntimeException('File DOCX không có nội dung hợp lệ.');
        }

        $document = new DOMDocument();

        if (!$document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING)) {
            throw new RuntimeException('File DOCX không có nội dung hợp lệ.');
        }
        $xpath = new DOMXPath($document);
        $xpath->registerNamespace('w', 'http://schemas.openxmlformats.org/wordprocessingml/2006/main');
        $html = '';

        foreach ($xpath->query('//w:body/*') as $index => $block) {
            if ($index >= 800) {
                break;
            }

            if ('p' === $block->localName) {
                $html .= '<p>' . $this->escape($this->wordText($xpath, $block)) . '</p>';
            } elseif ('tbl' === $block->localName) {
                $html .= '<div class="table-wrap"><table>';

                foreach ($xpath->query('./w:tr', $block) as $row) {
                    $html .= '<tr>';

                    foreach ($xpath->query('./w:tc', $row) as $cell) {
                        $html .= '<td>' . $this->escape($this->wordText($xpath, $cell)) . '</td>';
                    }

                    $html .= '</tr>';
                }

                $html .= '</table></div>';
            }
        }

        return $html;
    }

    /**
     * Read text runs from a DOCX element.
     *
     * @param DOMXPath $xpath
     * @param DOMNode $element
     *
     * @return string
     */
    private function wordText(DOMXPath $xpath, DOMNode $element): string
    {
        $text = '';

        foreach ($xpath->query('.//w:t', $element) as $run) {
            $text .= $run->textContent;
        }

        return $text;
    }

    /**
     * Wrap a document preview in a readable page.
     *
     * @param string $name
     * @param string $body
     *
     * @return string
     */
    private function htmlDocument(string $name, string $body): string
    {
        return '<!doctype html><html lang="vi"><head><meta charset="utf-8"><title>' . $this->escape($name) . '</title>'
            . '<style>body{margin:0;padding:28px;background:#eef2f7;color:#1e293b;font:15px/1.6 Arial,sans-serif}'
            . 'main{max-width:1080px;margin:auto;padding:32px;background:#fff;min-height:90vh;box-shadow:0 4px 20px #0001}'
            . 'h1{font-size:20px;margin:0 0 24px;overflow-wrap:anywhere}h2{font-size:16px;margin:24px 0 10px}'
            . 'p{margin:0 0 12px;white-space:pre-wrap;overflow-wrap:anywhere}.table-wrap{overflow:auto;margin-bottom:24px}'
            . 'table{border-collapse:collapse;min-width:100%}td{border:1px solid #dbe3ec;padding:7px 10px;white-space:pre-wrap;min-width:75px}'
            . 'tr:first-child{background:#f8fafc;font-weight:600}</style></head><body><main><h1>' . $this->escape($name) . '</h1>'
            . $body . '</main></body></html>';
    }

    /**
     * Escape document text for HTML output.
     *
     * @param string $text
     *
     * @return string
     */
    private function escape(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Remove temporary conversion files.
     *
     * @param string $directory
     *
     * @return void
     */
    private function removeDirectory(string $directory): void
    {
        if (!is_dir($directory)) {
            return;
        }

        foreach (scandir($directory) ?: [] as $entry) {
            if ('.' === $entry || '..' === $entry) {
                continue;
            }

            $path = $directory . DIRECTORY_SEPARATOR . $entry;

            if (is_dir($path) && !is_link($path)) {
                $this->removeDirectory($path);
            } else {
                @unlink($path);
            }
        }

        @rmdir($directory);
    }
}
