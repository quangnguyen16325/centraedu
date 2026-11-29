<?php

namespace App\Services\Center;

use App\Repository\Center\GvCenterDashboardRepository;

class TeacherProgramPreviewAccessService
{
    public function __construct(
        private readonly GvCenterDashboardRepository $repository
    ) {
    }

    /**
     * Check whether a teacher may try an assessment in an assigned program.
     *
     * @param string $email
     * @param int $programId
     * @param string $type
     * @param int $itemId
     *
     * @return bool
     */
    public function canPreview(string $email, int $programId, string $type, int $itemId): bool
    {
        if ('' === $email || $programId < 1 || $itemId < 1 || !$this->repository->teacherHasProgram($email, $programId)) {
            return false;
        }

        if ('center_exam' === $type && $this->repository->programHasStandaloneExam($programId, $itemId)) {
            return true;
        }

        $document = 'document' === $type
            ? $this->repository->getTeacherProgramDocuments([$itemId])->get($itemId)
            : null;

        foreach ($this->repository->getTeacherProgramSubjects($programId) as $subject) {
            if ('document' === $type) {
                $files = array_map('trim', explode(',', (string)($subject->giao_trinh_files ?? '')));

                foreach ($files as $file) {
                    if ('' !== $file && $document && (
                        $file === (string)($document->file_name ?? '')
                        || $file === (string)($document->file_path ?? '')
                        || 'center_monhoc/' . ltrim($file, '/') === (string)($document->file_path ?? '')
                    )) {
                        return true;
                    }
                }
            }

            $sessions = json_decode((string)($subject->sessions_json ?? '[]'), true);

            if (!is_array($sessions)) {
                continue;
            }

            foreach ($sessions as $session) {
                foreach (($session['comps'] ?? $session['items'] ?? []) as $item) {
                    $sourceId = $item['source_id'] ?? $item['sourceId'] ?? null;
                    $itemType = (string)($item['type'] ?? '');
                    $matchesType = match ($type) {
                        'legacy_exam' => in_array($itemType, ['test', 'quiz', 'exam'], true),
                        'homework' => 'hw' === $itemType,
                        'center_exam' => 'center_exam' === $itemType,
                        'document' => 'doc' === $itemType,
                        default => false,
                    };

                    if ($matchesType && (int)$sourceId === $itemId) {
                        return true;
                    }
                }
            }
        }

        return false;
    }
}
