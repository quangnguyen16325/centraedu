<?php

namespace App\Handler\Api;

use App\Repository\Center\ClassroomRecordingRepository;
use App\Services\Center\ClassroomRecordingAccessService;
use Exception;
use stdClass;
use Symfony\Component\HttpFoundation\Response;

class BbbRecordingApiHandler
{
    public function __construct(
        private readonly ClassroomRecordingRepository $repository,
        private readonly ClassroomRecordingAccessService $accessService
    ) {
    }

    /**
     * Get classes with completed BBB recordings for a student.
     *
     * @param string $studentId
     *
     * @return array
     */
    public function getStudentRecordingClasses(string $studentId): array
    {
        $classes = $this->repository->getStudentRecordingClasses($studentId);

        return $classes->map(static fn (stdClass $class): array => [
            'class_id' => (int)$class->center_lhp_id,
            'class_name' => (string)$class->class_name,
            'class_code' => (string)$class->class_code,
            'recording_count' => (int)$class->recording_count,
            'latest_recorded_at' => $class->latest_recorded_at,
        ])->values()->toArray();
    }

    /**
     * Get completed recordings for a specific student class.
     *
     * @param string $studentId
     * @param int $classId
     *
     * @throws Exception
     *
     * @return array
     */
    public function getRecordingsForClass(string $studentId, int $classId): array
    {
        if (!$this->repository->isStudentEnrolled($studentId, $classId)) {
            throw new Exception('Bạn không thuộc lớp học này hoặc chưa được kích hoạt', Response::HTTP_FORBIDDEN);
        }

        $classInfo = $this->repository->findClass($classId);

        if (!$classInfo) {
            throw new Exception('Lớp học không tồn tại', Response::HTTP_NOT_FOUND);
        }

        $recordings = $this->repository->getCompletedForStudentClass($studentId, $classId);

        $recordingItems = $recordings->map(static fn (stdClass $recording): array => [
            'id' => (int)$recording->record_id,
            'record_type' => (string)$recording->record_type,
            'session_id' => !empty($recording->session_id) ? (int)$recording->session_id : null,
            'room_name' => (string)($recording->room_name ?? ''),
            'duration_minutes' => (int)($recording->duration_minutes ?? 0),
            'file_size_mb' => (float)($recording->file_size_mb ?? 0),
            'format' => (string)($recording->format ?? 'mp4'),
            'platform' => (string)($recording->platform ?? 'bbb'),
            'recorded_at' => $recording->recorded_at,
            'session_date' => $recording->session_date ?? null,
            'session_start' => $recording->session_start ?? null,
            'session_end' => $recording->session_end ?? null,
            'play_url' => route('api.v1.hv.bbb_recordings.play', ['id' => (int)$recording->record_id]),
        ])->values()->toArray();

        return [
            'class' => [
                'id' => (int)$classInfo->id,
                'name' => (string)$classInfo->ten_lop,
                'code' => (string)$classInfo->ma_lop,
            ],
            'recordings' => $recordingItems,
        ];
    }

    /**
     * Get detail of a specific BBB recording for a student.
     *
     * @param string $studentId
     * @param int $recordingId
     *
     * @throws Exception
     *
     * @return array
     */
    public function getRecordingDetail(string $studentId, int $recordingId): array
    {
        $recording = $this->repository->findCompletedForStudent($studentId, $recordingId);

        if (!$recording) {
            throw new Exception('Bản ghi không tồn tại hoặc bạn không có quyền truy cập', Response::HTTP_NOT_FOUND);
        }

        return [
            'id' => (int)$recording->id,
            'class_id' => (int)$recording->center_lhp_id,
            'session_id' => !empty($recording->session_id) ? (int)$recording->session_id : null,
            'room_name' => (string)($recording->room_name ?? ''),
            'duration_minutes' => (int)($recording->duration_minutes ?? 0),
            'file_size_mb' => (float)($recording->file_size_mb ?? 0),
            'format' => (string)($recording->format ?? 'mp4'),
            'status' => (string)$recording->status,
            'created_at' => $recording->created_at,
            'play_url' => route('api.v1.hv.bbb_recordings.play', ['id' => (int)$recording->id]),
        ];
    }

    /**
     * Open or stream BBB recording for student.
     *
     * @param string $studentId
     * @param int $recordingId
     *
     * @return Response
     */
    public function streamRecording(string $studentId, int $recordingId): Response
    {
        return $this->accessService->openForStudent($studentId, $recordingId);
    }
}
