<?php

namespace App\Services\Center;

use App\Repository\Center\GroupQuestionMediaRepository;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class GroupQuestionMediaService
{
    public function __construct(
        private readonly GroupQuestionMediaRepository $repository
    ) {
    }

    /**
     * Upload new media and retain the order of each group's question files.
     *
     * @param array $questions
     * @param Request $request
     * @param int|null $groupId
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function prepare(array $questions, Request $request, ?int $groupId = null): array
    {
        $allowedPaths = $this->repository->getAllowedPaths($groupId, $questions);

        foreach ($questions as $questionIndex => &$question) {
            $submittedMedia = $question['media_files'] ?? null;
            if (!is_array($submittedMedia)) {
                $legacyPath = (string)($question['existing_file'] ?? '');
                $submittedMedia = '' !== $legacyPath ? [['path' => $legacyPath, 'name' => basename($legacyPath)]] : [];
            }

            $mediaFiles = [];
            foreach ($submittedMedia as $mediaIndex => $media) {
                if (!is_array($media)) {
                    continue;
                }

                $field = "q_media_{$questionIndex}_{$mediaIndex}";
                $file = $request->file($field);
                if ($file instanceof UploadedFile) {
                    $request->validate([$field => ['file', 'mimes:mp3,mp4,jpg,jpeg,png', 'max:10240']]);
                    $path = $this->upload($file);
                    $name = $file->getClientOriginalName();
                } else {
                    $path = trim((string)($media['path'] ?? ''));
                    if ('' === $path || !isset($allowedPaths[$path])) {
                        throw ValidationException::withMessages(['questions_json' => 'Tệp minh họa không hợp lệ. Vui lòng tải lại trang.']);
                    }
                    $name = (string)($media['name'] ?? basename($path));
                }

                $mediaFiles[] = [
                    'path' => $path,
                    'name' => mb_substr(basename(str_replace('\\', '/', $name)), 0, 255),
                ];
            }

            $question['media_files'] = $mediaFiles;
            $legacyPath = trim((string)($question['existing_file'] ?? ''));
            $legacyIsRetained = '' !== $legacyPath
                && isset($allowedPaths[$legacyPath])
                && collect($mediaFiles)->contains(fn ($media) => $media['path'] === $legacyPath);
            $question['file_dinh_kem'] = $legacyIsRetained ? $legacyPath : null;

            $legacyFile = $request->file("q_file_{$questionIndex}");
            if ($legacyFile instanceof UploadedFile) {
                $request->validate(["q_file_{$questionIndex}" => ['file', 'mimes:mp3,mp4,jpg,jpeg,png', 'max:8192']]);
                $question['file_dinh_kem'] = $this->upload($legacyFile);
            }
        }
        unset($question);

        return $questions;
    }

    /**
     * Store one accepted media file.
     *
     * @param UploadedFile $file
     *
     * @return string
     */
    private function upload(UploadedFile $file): string
    {
        try {
            if (config('filesystems.disks.r2.key') && config('filesystems.disks.r2.bucket')) {
                $path = $file->store('center_question_media', 'r2');
                $baseUrl = rtrim((string)config('filesystems.disks.r2.url'), '/');

                return $baseUrl ? $baseUrl . '/' . ltrim($path, '/') : Storage::disk('r2')->url($path);
            }
        } catch (Throwable $exception) {
            report($exception);
        }

        $path = $file->store('center_question_media', 'public');

        return '/storage/' . ltrim($path, '/');
    }
}
