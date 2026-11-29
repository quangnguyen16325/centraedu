<?php

namespace App\Services\Center;

use App\Repository\Center\ClassroomRecordingRepository;
use Symfony\Component\HttpFoundation\Response;

class ClassroomRecordingAccessService
{
    public function __construct(
        private readonly ClassroomRecordingRepository $classroomRecordingRepository
    ) {
    }

    /**
     * Open a completed recording for an administrator.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function openForAdmin(int $recordingId): Response
    {
        return $this->openRecording(
            $this->classroomRecordingRepository->findCompletedById($recordingId)
        );
    }

    /**
     * Open a completed recording for an enrolled student.
     *
     * @param string $studentId
     * @param int $recordingId
     *
     * @return Response
     */
    public function openForStudent(string $studentId, int $recordingId): Response
    {
        $recording = $this->classroomRecordingRepository
            ->findCompletedForStudent($studentId, $recordingId);

        return $this->openRecording($recording);
    }

    /**
     * Open a completed Zoom recording for an administrator.
     *
     * @param int $sessionId
     *
     * @return Response
     */
    public function openZoomForAdmin(int $sessionId): Response
    {
        return $this->openExternalRecording(
            $this->classroomRecordingRepository->findCompletedZoomById($sessionId)
        );
    }

    /**
     * Open a completed Zoom recording for an enrolled student.
     *
     * @param string $studentId
     * @param int $sessionId
     *
     * @return Response
     */
    public function openZoomForStudent(string $studentId, int $sessionId): Response
    {
        return $this->openExternalRecording(
            $this->classroomRecordingRepository->findCompletedZoomForStudent(
                $studentId,
                $sessionId
            )
        );
    }

    /**
     * Download a completed local recording for an administrator.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function downloadForAdmin(int $recordingId): Response
    {
        $recording = $this->classroomRecordingRepository->findCompletedById($recordingId);

        if (!$recording || empty($recording->file_url)
            || filter_var($recording->file_url, FILTER_VALIDATE_URL)) {
            return response('Recording download is unavailable.', Response::HTTP_NOT_FOUND);
        }

        $localPath = $this->resolveLocalRecordingPath($recording->file_url);

        if (!$localPath) {
            return response('Recording file not found.', Response::HTTP_NOT_FOUND);
        }

        return response()->download($localPath, basename($localPath));
    }

    /**
     * Open a recording URL or local recording file.
     *
     * @param object|null $recording
     *
     * @return Response
     */
    private function openRecording(?object $recording): Response
    {
        if (!$recording || empty($recording->file_url)) {
            return response('Recording not found.', Response::HTTP_NOT_FOUND);
        }

        if (filter_var($recording->file_url, FILTER_VALIDATE_URL)) {
            if (!$this->isSafeExternalUrl($recording->file_url)) {
                return response('Recording playback is unavailable.', Response::HTTP_NOT_FOUND);
            }

            return redirect()->away($recording->file_url);
        }

        $localPath = $this->resolveLocalRecordingPath($recording->file_url);

        if (!$localPath) {
            return response('Recording file not found.', Response::HTTP_NOT_FOUND);
        }

        return response()->file($localPath);
    }

    /**
     * Open a safe external recording.
     *
     * @param object|null $recording
     *
     * @return Response
     */
    private function openExternalRecording(?object $recording): Response
    {
        if (!$recording || empty($recording->file_url)) {
            return response('Recording not found.', Response::HTTP_NOT_FOUND);
        }

        if (!$this->isSafeExternalUrl((string)$recording->file_url)) {
            return response('Recording playback is unavailable.', Response::HTTP_NOT_FOUND);
        }

        return redirect()->away($recording->file_url);
    }

    /**
     * Check whether an external recording URL is safe.
     *
     * @param string $url
     *
     * @return bool
     */
    private function isSafeExternalUrl(string $url): bool
    {
        $parts = parse_url($url);

        return false !== $parts
            && 'https' === strtolower((string)($parts['scheme'] ?? ''))
            && !empty($parts['host'])
            && !isset($parts['user'], $parts['pass']);
    }

    /**
     * Resolve a file within local recording storage.
     *
     * @param string $relativePath
     *
     * @return string|null
     */
    private function resolveLocalRecordingPath(string $relativePath): ?string
    {
        $recordingRoot = realpath(storage_path('app/recordings'));
        $localPath = realpath(storage_path('app/' . ltrim($relativePath, '/')));

        if (!$recordingRoot || !$localPath || !is_file($localPath)) {
            return null;
        }

        if (!str_starts_with($localPath, $recordingRoot . DIRECTORY_SEPARATOR)) {
            return null;
        }

        return $localPath;
    }
}
