<?php

namespace App\Handler\Center;

use App\Constants\CenterClassLifecycleConstants;
use App\Constants\BbbRecordingConstants;
use App\Constants\CenterClassroomRecordingConstants;
use App\Constants\JitsiClassroomConstants;
use App\Constants\MeetingPlatformConstants;
use App\Jobs\SyncRecordingToDrive;
use App\Repository\Center\ClassroomConfigRepository;
use App\Repository\Center\ClassroomRecordingRepository;
use App\Repository\Center\CenterOnlineSessionRepository;
use App\Services\CloudStorageService;
use App\Services\Center\ClassroomRecordingAccessService;
use App\Services\Center\OnlineAttendanceService;
use App\Services\Center\ZoomYouTubeLivestreamService;
use App\Traits\JsonApiTrait;
use App\Validators\Request\ClassroomRecordingListValidator;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use stdClass;
use Symfony\Component\HttpFoundation\Response;

class PhongHocHandler
{
    use JsonApiTrait;

    public function __construct(
        private readonly CloudStorageService $storageService,
        private readonly CenterOnlineSessionRepository $onlineSessionRepository,
        private readonly OnlineAttendanceService $onlineAttendanceService,
        private readonly ClassroomConfigRepository $classroomConfigRepository,
        private readonly ClassroomRecordingRepository $classroomRecordingRepository,
        private readonly ClassroomRecordingAccessService $classroomRecordingAccessService,
        private readonly ClassroomRecordingListValidator $classroomRecordingListValidator,
        private readonly ZoomYouTubeLivestreamService $zoomYouTubeLivestreamService
    ) {
    }

    /**
     * Get classroom configuration by class identifier.
     *
     * @param int $lhpId
     *
     * @return object|null
     */
    public function getRoomConfig(int $lhpId): ?object
    {
        return $this->classroomConfigRepository->findByClassId($lhpId);
    }

    /**
     * Get classroom configuration by room name.
     *
     * @param string $roomName
     *
     * @return object|null
     */
    public function getRoomConfigByName(string $roomName): ?object
    {
        return $this->classroomConfigRepository->findByRoomName($roomName);
    }

    /**
     * Get Zoom sessions available for livestream configuration.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getZoomSessionsForLivestream(int $lhpId): Collection
    {
        return $this->classroomRecordingRepository->getZoomSessionsForLivestream($lhpId);
    }

    /**
     * Get homework assignments for a center class.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getHomeworks(int $lhpId): Collection
    {
        return DB::table('table_center_baitap')
            ->where('center_lhp_id', $lhpId)
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Get curriculum materials for a program.
     *
     * @param int|null $programId
     *
     * @return Collection
     */
    public function getCurriculumMaterials(?int $programId): Collection
    {
        if (!$programId) {
            return collect();
        }

        return DB::table('table_center_tailieu')
            ->where('program_id', $programId)
            ->orderBy('id', 'desc')
            ->get();
    }

    /**
     * Get or create classroom configuration for a class.
     *
     * @param int $lhpId
     *
     * @return object
     */
    public function getOrCreateConfig(int $lhpId): object
    {
        $config = $this->getRoomConfig($lhpId);
        $roomType = $this->resolveClassRoomType($lhpId);

        if (!$config) {
            $this->classroomConfigRepository->create([
                'center_lhp_id' => $lhpId,
                'room_name' => 'room_' . $lhpId . '_' . uniqid(),
                'room_type' => $roomType ?? MeetingPlatformConstants::WEBRTC,
                'max_participants' => 50,
                'auto_record' => MeetingPlatformConstants::ZOOM === $roomType,
                'enable_chat' => true,
                'enable_screen_share' => true,
                'enable_whiteboard' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $config = $this->classroomConfigRepository->findByClassId($lhpId);
        } elseif ($roomType && $roomType !== ($config->room_type ?? null)) {
            $this->classroomConfigRepository->updateByClassId($lhpId, [
                'room_type' => $roomType,
                'updated_at' => now(),
            ]);
            $config = $this->classroomConfigRepository->findByClassId($lhpId);
        }

        return $config;
    }

    /**
     * Add Jitsi permission values to class form data.
     *
     * @param array $data
     * @param object|null $config
     *
     * @return array
     */
    public function withJitsiPermissionFormData(array $data, ?object $config = null): array
    {
        $data['jitsiPermissions'] = [
            'teacher' => $this->resolveJitsiPermissions($config->jitsi_teacher_perms ?? null, true),
            'student' => $this->resolveJitsiPermissions($config->jitsi_student_perms ?? null, false),
        ];
        $data['jitsiPermissionOptions'] = JitsiClassroomConstants::PERMISSION_OPTIONS;
        $data['jitsiRoomType'] = MeetingPlatformConstants::JITSI;
        $data['zoomRoomType'] = MeetingPlatformConstants::ZOOM;
        $data['bbbRoomType'] = MeetingPlatformConstants::BBB;
        $roomType = old('room_type', $config->room_type ?? MeetingPlatformConstants::BBB);
        $data['selectedRoomType'] = in_array($roomType, [
            MeetingPlatformConstants::ZOOM,
            MeetingPlatformConstants::BBB,
        ], true)
            ? $roomType
            : MeetingPlatformConstants::BBB;

        return $data;
    }

    /**
     * Save room type and Jitsi permissions from a class form.
     *
     * @param int $lhpId
     * @param string $roomType
     * @param array $teacherPermissions
     * @param array $studentPermissions
     *
     * @return void
     */
    public function saveClassroomFormConfig(
        int $lhpId,
        string $roomType,
        array $teacherPermissions = [],
        array $studentPermissions = []
    ): void {
        $this->updateConfig(
            $lhpId,
            $this->buildClassroomFormConfig($roomType, $teacherPermissions, $studentPermissions)
        );
    }

    /**
     * Build normalized classroom form configuration.
     *
     * @param string $roomType
     * @param array $teacherPermissions
     * @param array $studentPermissions
     *
     * @return array
     */
    public function buildClassroomFormConfig(
        string $roomType,
        array $teacherPermissions = [],
        array $studentPermissions = []
    ): array {
        $config = ['room_type' => $roomType];

        if (MeetingPlatformConstants::JITSI === $roomType) {
            $config['jitsi_teacher_perms'] = json_encode(
                $this->normalizeJitsiPermissionInput($teacherPermissions, true)
            );
            $config['jitsi_student_perms'] = json_encode(
                $this->normalizeJitsiPermissionInput($studentPermissions, false)
            );
        }

        return $config;
    }

    /**
     * Update classroom configuration.
     *
     * @param int $lhpId
     * @param array $data
     *
     * @return void
     */
    public function updateConfig(int $lhpId, array $data): void
    {
        $update = array_intersect_key($data, array_flip(JitsiClassroomConstants::CONFIG_FIELDS));
        $update['updated_at'] = now();

        if (!$this->getRoomConfig($lhpId)) {
            $this->classroomConfigRepository->create(array_merge([
                'center_lhp_id' => $lhpId,
                'room_name' => 'room_' . $lhpId . '_' . uniqid(),
                'room_type' => $this->resolveClassRoomType($lhpId) ?? MeetingPlatformConstants::WEBRTC,
                'max_participants' => 50,
                'auto_record' => MeetingPlatformConstants::ZOOM === ($data['room_type'] ?? $this->resolveClassRoomType($lhpId)),
                'enable_chat' => true,
                'enable_screen_share' => true,
                'enable_whiteboard' => true,
                'created_at' => now(),
            ], $update));

            return;
        }

        $this->classroomConfigRepository->updateByClassId($lhpId, $update);
    }

    /**
     * Update classroom and optional manual livestream configuration atomically.
     *
     * @param int $lhpId
     * @param array $data
     * @param Request $request
     *
     * @return void
     */
    public function updateConfigWithLivestream(int $lhpId, array $data, Request $request): void
    {
        $livestream = $this->zoomYouTubeLivestreamService
            ->prepareManualConfiguration($lhpId, $request);

        DB::transaction(function () use ($lhpId, $data, $livestream): void {
            $this->updateConfig($lhpId, $data);
            $this->zoomYouTubeLivestreamService->saveManualConfiguration($livestream);
        });
    }

    /**
     * Get class info with teacher/student count.
     *
     * @param int $lhpId
     *
     * @return object|null
     */
    public function getClassInfo(int $lhpId): ?object
    {
        return DB::table('table_center_lophocphan as l')
            ->leftJoin('table_center_program as ct', 'ct.id', '=', 'l.program_id')
            ->where('l.id', $lhpId)
            ->select(
                'l.*',
                'ct.ten as ten_chuongtrinh',
                DB::raw("(SELECT COUNT(*) FROM table_center_sv_lophocphan WHERE center_lhp_id = l.id) as sv_count")
            )
            ->first();
    }

    /**
     * Get current online session for a class (today, now).
     *
     * @param int $lhpId
     *
     * @return object|null
     */
    public function getCurrentSession(int $lhpId): ?object
    {
        $today = now()->toDateString();
        $currentTime = now()->format('H:i');

        return DB::table('table_center_online_session')
            ->where('center_lhp_id', $lhpId)
            ->where('ngay_hoc', $today)
            ->where(function ($q) use ($currentTime) {
                $q->whereNull('gio_bat_dau')
                    ->orWhere(function ($q2) use ($currentTime) {
                        $q2->where('gio_bat_dau', '<=', $currentTime)
                            ->where(function ($q3) use ($currentTime) {
                                $q3->whereNull('gio_ket_thuc')
                                    ->orWhere('gio_ket_thuc', '>=', $currentTime);
                            });
                    });
            })
            ->first();
    }

    /**
     * Resolve a student's full name.
     *
     * @param string|null $masv
     *
     * @return string
     */
    public function resolveStudentName(?string $masv): string
    {
        if (!$masv) {
            return 'Học viên';
        }

        $sv = DB::table('table_sinhvien')
            ->where('masv', $masv)
            ->first(['hodem', 'ten']);

        return $sv ? trim($sv->hodem . ' ' . $sv->ten) : $masv;
    }

    /**
     * Get an online session by identifier.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getSessionById(int $sessionId): ?object
    {
        return DB::table('table_center_online_session as s')
            ->leftJoin('table_center_lophocphan as l', 'l.id', '=', 's.center_lhp_id')
            ->where('s.id', $sessionId)
            ->select('s.*', 'l.ten_lop', 'l.ma_lop', 'l.cau_hinh_truc_tuyen')
            ->first();
    }

    /**
     * Update session status to 'da_hoc' and set actual end time.
     *
     * @param int $lhpId
     *
     * @return void
     */
    public function updateSessionStatus(int $lhpId): void
    {
        $session = DB::table('table_center_online_session')
            ->where('center_lhp_id', $lhpId)
            ->where('ngay_hoc', now()->toDateString())
            ->where(function ($query) {
                $query->whereNull('trang_thai')
                    ->orWhereNotIn('trang_thai', ['da_hoc', 'huy']);
            })
            ->orderByDesc('actual_start_at')
            ->orderByDesc('gio_bat_dau')
            ->first();

        if (!$session) {
            return;
        }

        DB::table('table_center_online_session')
            ->where('id', $session->id)
            ->update([
                'trang_thai' => 'da_hoc',
                'actual_start_at' => DB::raw('LEAST(COALESCE(actual_start_at, NOW()), NOW())'),
                'actual_end_at' => now(),
            ]);

        $session->actual_end_at = now();
        $this->onlineAttendanceService->finalizeSession($session);
    }

    /**
     * Record teacher join time for a classroom session.
     *
     * @param int $sessionId
     * @param string|null $email
     *
     * @return bool
     */
    public function recordTeacherJoined(int $sessionId, ?string $email): bool
    {
        if (!$email) {
            return false;
        }

        $session = $this->getSessionById($sessionId);

        if (!$session || !$this->isParticipant((int)$session->center_lhp_id, $email, 'teacher')) {
            return false;
        }

        $this->onlineSessionRepository->markTeacherJoined($sessionId);
        $this->onlineAttendanceService->recordJoin($session, [
            'participant_id' => $email,
            'email' => $email,
            'user_name' => $email,
        ]);

        return true;
    }

    /**
     * Record teacher leave time for a classroom session.
     *
     * @param int $sessionId
     * @param string|null $email
     *
     * @return bool
     */
    public function recordTeacherLeft(int $sessionId, ?string $email): bool
    {
        if (!$email) {
            return false;
        }

        $session = $this->getSessionById($sessionId);

        if (!$session || !$this->isParticipant((int)$session->center_lhp_id, $email, 'teacher')) {
            return false;
        }

        $this->onlineAttendanceService->recordLeave($session, [
            'participant_id' => $email,
            'email' => $email,
            'user_name' => $email,
        ]);
        $this->onlineSessionRepository->markTeacherLeft($sessionId);

        return true;
    }

    /**
     * Record student join time for a classroom session.
     *
     * @param int $sessionId
     * @param string|null $masv
     * @param string|null $email
     * @param string|null $name
     *
     * @return bool
     */
    public function recordStudentJoined(int $sessionId, ?string $masv, ?string $email, ?string $name): bool
    {
        $identity = $masv ?: $email;

        if (!$identity) {
            return false;
        }

        $session = $this->getSessionById($sessionId);

        if (!$session || !$this->isParticipant((int)$session->center_lhp_id, $identity, 'student')) {
            return false;
        }

        $this->onlineAttendanceService->recordJoin($session, [
            'participant_id' => $masv ?: $email,
            'email' => $email,
            'user_name' => $name ?: $masv,
        ]);

        return true;
    }

    /**
     * Record student leave time for a classroom session.
     *
     * @param int $sessionId
     * @param string|null $masv
     * @param string|null $email
     * @param string|null $name
     *
     * @return bool
     */
    public function recordStudentLeft(int $sessionId, ?string $masv, ?string $email, ?string $name): bool
    {
        $identity = $masv ?: $email;

        if (!$identity) {
            return false;
        }

        $session = $this->getSessionById($sessionId);

        if (!$session || !$this->isParticipant((int)$session->center_lhp_id, $identity, 'student')) {
            return false;
        }

        $this->onlineAttendanceService->recordLeave($session, [
            'participant_id' => $masv ?: $email,
            'email' => $email,
            'user_name' => $name ?: $masv,
        ]);

        return true;
    }

    /**
     * Save recording metadata.
     *
     * @param array $data
     *
     * @return int
     */
    public function saveRecording(array $data): int
    {
        return DB::table('table_center_classroom_recordings')->insertGetId([
            'center_lhp_id' => $data['center_lhp_id'],
            'session_id' => $data['session_id'] ?? null,
            'room_name' => $data['room_name'] ?? null,
            'livekit_egress_id' => $data['livekit_egress_id'] ?? null,
            'file_url' => $data['file_url'] ?? null,
            'file_id' => $data['file_id'] ?? null,
            'drive_url' => $data['drive_url'] ?? null,
            'file_size_mb' => $data['file_size_mb'] ?? 0,
            'duration_minutes' => $data['duration_minutes'] ?? 0,
            'format' => $data['format'] ?? 'mp4',
            'storage_provider' => $data['storage_provider'] ?? 'local',
            'status' => $data['status'] ?? 'recording',
            'started_at' => $data['started_at'] ?? now(),
            'ended_at' => $data['ended_at'] ?? null,
            'created_at' => now(),
        ]);
    }

    /**
     * Process recording upload and save metadata.
     *
     * @param UploadedFile $file
     * @param int $lhpId
     * @param int|null $sessionId
     * @param string|null $roomName
     * @param int $durationMinutes
     *
     * @return array
     */
    public function handleRecordingUpload(
        UploadedFile $file,
        int $lhpId,
        ?int $sessionId = null,
        ?string $roomName = null,
        int $durationMinutes = 0
    ): array {
        if (!$file->isValid()) {
            throw new Exception("File upload is invalid: " . $file->getErrorMessage() . " (Code: " . $file->getError() . ")");
        }

        $config = $this->getOrCreateConfig($lhpId);
        $ext = $file->getClientOriginalExtension() ?: 'webm';
        $filename = 'rec_' . $lhpId . '_' . date('Ymd_His') . '.' . $ext;

        $localPath = $file->storeAs('recordings', $filename);
        $localFullPath = storage_path('app/' . $localPath);

        $driveUrl = null;
        $driveFileId = null;
        $storageProvider = 'local';

        $configProvider = $config->storage_provider ?? 'local';
        if (in_array($configProvider, ['google_drive', 'google_drive_edu', 'both'])) {
            try {
                $lhp = DB::table('table_center_lophocphan')->where('id', $lhpId)->first();
                $subfolderName = 'Lớp ' . ($lhp->ma_lop ?? $lhpId);

                $this->storageService->setProvider('google_drive');
                $driveResult = $this->storageService->upload($localFullPath, $filename, ['subfolder_name' => $subfolderName]);

                if ($driveResult['ok'] ?? false) {
                    $driveUrl = $driveResult['url'] ?? null;
                    $driveFileId = $driveResult['file_id'] ?? null;
                    $storageProvider = 'both';
                }
            } catch (Exception $e) {
                Log::warning("Drive upload exception for rec {$filename}: " . $e->getMessage());
            }
        }

        $recId = $this->saveRecording([
            'center_lhp_id' => $lhpId,
            'session_id' => $sessionId,
            'room_name' => $roomName,
            'file_url' => $localPath,
            'file_id' => $driveFileId,
            'drive_url' => $driveUrl,
            'file_size_mb' => round($file->getSize() / 1048576, 2),
            'duration_minutes' => $durationMinutes,
            'format' => $ext === 'mp3' ? 'mp3' : ($ext === 'mp4' ? 'mp4' : 'webm'),
            'storage_provider' => $storageProvider,
            'status' => 'done',
            'started_at' => now()->subMinutes($durationMinutes),
            'ended_at' => now(),
        ]);

        try {
            SyncRecordingToDrive::dispatch($recId);
        } catch (Exception $e) {
            Log::error("Failed to dispatch SyncRecordingToDrive for rec #{$recId}: " . $e->getMessage());
        }

        return [
            'ok' => true,
            'recording_id' => $recId,
            'url' => $localPath,
            'drive_url' => $driveUrl,
        ];
    }

    /**
     * Store metadata for a completed recording.
     *
     * @param int $sessionId
     * @param int $lhpId
     * @param array $uploadResult
     * @param int $fileSize
     * @param string $ext
     * @param string|null $storageProvider
     *
     * @return bool
     */
    public function storeRecordingMetadata(
        int $sessionId,
        int $lhpId,
        array $uploadResult,
        int $fileSize,
        string $ext,
        ?string $storageProvider
    ): bool {
        return DB::table('table_center_classroom_recordings')->insert([
            'session_id' => $sessionId,
            'center_lhp_id' => $lhpId,
            'file_url' => $uploadResult['path'] ?? '',
            'file_size_mb' => round($fileSize / 1048576, 2),
            'format' => $ext ?: 'webm',
            'storage_provider' => $storageProvider ?? 'local',
            'status' => 'done',
            'started_at' => now(),
            'ended_at' => now(),
            'created_at' => now(),
        ]);
    }

    /**
     * Update recording status.
     *
     * @param int $id
     * @param array $data
     *
     * @return void
     */
    public function updateRecording(int $id, array $data): void
    {
        DB::table('table_center_classroom_recordings')
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Get a recording by its session ID.
     *
     * @param int $sessionId
     *
     * @return object|null
     */
    public function getRecordingBySession(int $sessionId): ?object
    {
        return DB::table('table_center_classroom_recordings')
            ->where('session_id', $sessionId)
            ->orderBy('id', 'desc')
            ->first();
    }

    /**
     * Get a recording by its LiveKit Egress ID.
     *
     * @param string $egressId
     *
     * @return object|null
     */
    public function getRecordingByEgressId(string $egressId): ?object
    {
        return DB::table('table_center_classroom_recordings')
            ->where('livekit_egress_id', $egressId)
            ->first();
    }

    /**
     * Get recordings for a class.
     *
     * @param int $lhpId
     *
     * @return Collection
     */
    public function getRecordings(int $lhpId): Collection
    {
        return $this->classroomRecordingRepository
            ->getByClass($lhpId)
            ->each(fn (stdClass $recording) => $this->prepareRecordingViewData($recording));
    }

    /**
     * Get display-ready configuration page data.
     *
     * @return array
     */
    public function getConfigurationPresentationData(): array
    {
        $meetTokenExists = file_exists(storage_path('app/google-drive-token.json'));

        return [
            'roomTypeSelectOptions' => $this->buildSelectOptions([
                MeetingPlatformConstants::WEBRTC => 'WebRTC (LiveKit) — Phòng riêng',
                MeetingPlatformConstants::JITSI => 'Jitsi Meet — Lớp học (Self-hosted)',
                MeetingPlatformConstants::BBB => 'BigBlueButton — Lớp học trực tuyến',
                MeetingPlatformConstants::ZOOM => 'Zoom — Tạo meeting tự động',
                MeetingPlatformConstants::GOOGLE_MEET => 'Google Meet — Tạo qua Calendar',
                MeetingPlatformConstants::EXTERNAL => 'Link ngoài — Nhập thủ công',
            ]),
            'recordingQualitySelectOptions' => $this->buildSelectOptions([
                '720p' => '720p (HD)',
                '1080p' => '1080p (Full HD)',
                'audio_only' => 'Chỉ âm thanh (MP3)',
            ]),
            'storageProviderSelectOptions' => $this->buildSelectOptions([
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_LOCAL => 'Local (máy chủ)',
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE => 'Google Drive Education',
            ]),
            'platformStatuses' => [
                MeetingPlatformConstants::WEBRTC => $this->buildPlatformStatus(
                    !empty(config('livekit.api_key')) && !empty(config('livekit.api_secret')),
                    'WebRTC/LiveKit'
                ),
                MeetingPlatformConstants::JITSI => $this->buildPlatformStatus(
                    !empty(config('jitsi.domain')) && !empty(config('jitsi.jwt_secret')),
                    'Jitsi Meet',
                    'Chưa cấu hình JITSI_JWT_SECRET'
                ),
                MeetingPlatformConstants::BBB => $this->buildPlatformStatus(
                    !empty(config('bbb.url')) && !empty(config('bbb.secret')),
                    'BigBlueButton',
                    'Chưa cấu hình BBB_URL / BBB_SECRET'
                ),
                MeetingPlatformConstants::ZOOM => $this->buildPlatformStatus(
                    !empty(config('services.zoom.client_id')) && !empty(config('services.zoom.account_id')),
                    'Zoom API'
                ),
                MeetingPlatformConstants::GOOGLE_MEET => [
                    'ok' => !empty(config('services.google.client_id')),
                    'name' => 'Google Meet',
                    'textReady' => $meetTokenExists ? 'Đã xác thực' : 'Cần OAuth',
                    'textError' => 'Chưa cấu hình',
                    'colorReadyDot' => $meetTokenExists ? '#10b981' : '#f59e0b',
                    'colorErrorDot' => '#ef4444',
                    'colorReadyText' => $meetTokenExists ? '#065f46' : '#92400e',
                    'colorErrorText' => '#991b1b',
                ],
            ],
        ];
    }

    /**
     * Build shared statistic cards for the configuration page.
     *
     * @param object $config
     * @param array $storageUsage
     * @param int $recordingCount
     *
     * @return array
     */
    public function buildConfigurationStatCards(object $config, array $storageUsage, int $recordingCount): array
    {
        return [
            [
                'count' => (int)($config->max_participants ?? 0),
                'label' => 'Người tối đa',
                'icon' => 'fa-users',
                'type' => 'primary',
            ],
            [
                'count' => (float)($storageUsage['total_mb'] ?? 0) . ' MB',
                'label' => 'Dung lượng',
                'icon' => 'fa-database',
                'type' => 'info',
            ],
            [
                'count' => $recordingCount,
                'label' => 'Bản ghi',
                'icon' => 'fa-video-camera',
                'type' => 'success',
            ],
        ];
    }

    /**
     * Delete a recording.
     *
     * @param int $id
     *
     * @return object|null
     */
    public function deleteRecording(int $id): ?object
    {
        return $this->classroomRecordingRepository->deleteById($id);
    }

    /**
     * Prepare the administrator recording list.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function getRecordingListData(Request $request): array
    {
        $filters = $this->classroomRecordingListValidator->validate($request);
        $recordings = $this->classroomRecordingRepository->paginateForAdmin(
            $filters,
            CenterClassroomRecordingConstants::ADMIN_LIST_PER_PAGE
        );
        $recordings->getCollection()->each(
            fn (stdClass $recording) => $this->prepareRecordingViewData($recording)
        );
        $statistics = $this->classroomRecordingRepository->getAdminStatistics([]);

        return [
            'recordings' => $recordings,
            'statistics' => $statistics,
            'statCards' => $this->buildRecordingStatCards($statistics),
            'classSelectOptions' => $this->buildRecordingClassSelectOptions(),
            'platformSelectOptions' => $this->buildSelectOptions(MeetingPlatformConstants::LABELS),
            'sourceSelectOptions' => $this->buildSelectOptions(CenterClassroomRecordingConstants::SOURCE_LABELS),
            'statusSelectOptions' => $this->buildSelectOptions([
                CenterClassroomRecordingConstants::STATUS_PENDING => 'Chờ bắt đầu',
                CenterClassroomRecordingConstants::STATUS_LIVE => 'Đang phát trực tiếp',
                CenterClassroomRecordingConstants::STATUS_RECORDING => 'Đang ghi',
                CenterClassroomRecordingConstants::STATUS_PROCESSING => 'Đang xử lý',
                CenterClassroomRecordingConstants::STATUS_DONE => 'Hoàn tất',
                CenterClassroomRecordingConstants::STATUS_FAILED => 'Lỗi',
            ]),
            'providerSelectOptions' => $this->buildSelectOptions([
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_LOCAL => 'Local',
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_BOTH => 'Local + Drive',
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE => 'Google Drive',
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE_EDU => 'Google Drive Education',
                CenterClassroomRecordingConstants::STORAGE_PROVIDER_YOUTUBE => 'YouTube',
            ]),
            'filterClass' => $filters['class'] ?? null,
            'filterPlatform' => $filters['platform'] ?? null,
            'filterSource' => $filters['source'] ?? null,
            'filterProvider' => $filters['provider'] ?? null,
            'filterStatus' => $filters['status'] ?? null,
            'filterDateFrom' => $filters['date_from'] ?? null,
            'filterDateTo' => $filters['date_to'] ?? null,
            'filterKeyword' => $filters['keyword'] ?? null,
        ];
    }

    /**
     * Prepare the paginated administrator recordings for a class.
     *
     * @param int $classId
     *
     * @throws HttpResponseException
     *
     * @return array
     */
    public function getClassRecordingPageData(int $classId): array
    {
        $classInfo = $this->classroomRecordingRepository->findClass($classId);

        if (!$classInfo) {
            $this->throwJsonNotFound('Không tìm thấy lớp học.');
        }

        $recordings = $this->classroomRecordingRepository->paginateForAdmin(
            ['class' => $classId],
            CenterClassroomRecordingConstants::ADMIN_LIST_PER_PAGE
        );
        $recordings->getCollection()->each(
            fn (stdClass $recording) => $this->prepareRecordingViewData($recording)
        );

        return [
            'classInfo' => $classInfo,
            'recordings' => $recordings,
            'statCards' => $this->buildRecordingStatCards(
                $this->classroomRecordingRepository->getAdminStatistics(['class' => $classId])
            ),
        ];
    }

    /**
     * Open a completed recording.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function streamRecording(int $recordingId): Response
    {
        return $this->classroomRecordingAccessService->openForAdmin($recordingId);
    }

    /**
     * Open a completed Zoom recording for an administrator.
     *
     * @param int $sessionId
     *
     * @return Response
     */
    public function streamZoomRecording(int $sessionId): Response
    {
        return $this->classroomRecordingAccessService->openZoomForAdmin($sessionId);
    }

    /**
     * Download a completed local recording.
     *
     * @param int $recordingId
     *
     * @return Response
     */
    public function downloadRecording(int $recordingId): Response
    {
        return $this->classroomRecordingAccessService->downloadForAdmin($recordingId);
    }

    /**
     * Check if a user is a participant of a class.
     *
     * @param int $lhpId
     * @param string $email
     * @param string $role
     *
     * @return bool
     */
    public function isParticipant(int $lhpId, string $email, string $role = 'student'): bool
    {
        $lhp = DB::table('table_center_lophocphan')->where('id', $lhpId)->first();

        if (!$lhp) {
            return false;
        }

        if (
            CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PRIVATE
            === ($lhp->participant_visibility ?? CenterClassLifecycleConstants::PARTICIPANT_VISIBILITY_PUBLIC)
        ) {
            return false;
        }

        if ($role === 'teacher') {
            return $this->isTeacherOfClass($lhp, $email);
        }

        return $this->isStudentOfClass($lhp, $email);
    }

    /**
     * Upload slide presentation (PDF).
     *
     * @param UploadedFile $file
     *
     * @return array
     */
    public function uploadSlide(UploadedFile $file): array
    {
        $filename = 'slide_' . time() . '_' . Str::random(5) . '.pdf';
        $file->storeAs('public/slides', $filename);

        return [
            'ok' => true,
            'url' => asset('storage/slides/' . $filename),
            'filename' => $file->getClientOriginalName(),
        ];
    }

    /**
     * Build recording class select options.
     *
     * @return array
     */
    private function buildRecordingClassSelectOptions(): array
    {
        $options = [];

        foreach ($this->classroomRecordingRepository->getClassesWithRecordings() as $id => $label) {
            $options[] = [
                'value' => (string)$id,
                'label' => (string)$label,
                'title' => (string)$label,
            ];
        }

        return $options;
    }

    /**
     * Build select options from a value-label map.
     *
     * @param array $labels
     *
     * @return array
     */
    private function buildSelectOptions(array $labels): array
    {
        $options = [];

        foreach ($labels as $value => $label) {
            $options[] = ['value' => (string)$value, 'label' => $label];
        }

        return $options;
    }

    /**
     * Prepare aggregate cards for the shared statistics component.
     *
     * @param array $statistics
     *
     * @return array
     */
    private function buildRecordingStatCards(array $statistics): array
    {
        return [
            ['label' => 'Tổng bản ghi', 'count' => $statistics['total_count'], 'icon' => 'fa-video-camera', 'type' => 'primary'],
            ['label' => 'Hoàn tất', 'count' => $statistics['completed_count'], 'icon' => 'fa-check', 'type' => 'success'],
            ['label' => 'Dung lượng', 'count' => number_format($statistics['total_size'], 1) . ' MB', 'icon' => 'fa-database', 'type' => 'info'],
            ['label' => 'Thời lượng', 'count' => number_format($statistics['total_duration']) . ' phút', 'icon' => 'fa-clock-o', 'type' => 'warning'],
        ];
    }

    /**
     * Build display data for one classroom platform status.
     *
     * @param bool $isReady
     * @param string $name
     * @param string $errorText
     *
     * @return array
     */
    private function buildPlatformStatus(bool $isReady, string $name, string $errorText = 'Chưa cấu hình'): array
    {
        return [
            'ok' => $isReady,
            'name' => $name,
            'textReady' => 'Sẵn sàng',
            'textError' => $errorText,
            'colorReadyDot' => '#10b981',
            'colorErrorDot' => '#ef4444',
            'colorReadyText' => '#065f46',
            'colorErrorText' => '#991b1b',
        ];
    }

    /**
     * Prepare recording display values.
     *
     * @param stdClass $recording
     *
     * @return void
     */
    private function prepareRecordingViewData(stdClass $recording): void
    {
        $recording->drive_url = $this->sanitizeExternalUrl($recording->drive_url ?? null);
        $recording->can_playback = CenterClassroomRecordingConstants::STATUS_DONE === ($recording->status ?? null)
            && !empty($recording->file_url);
        $recording->can_seek = $recording->can_playback
            && CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM === ($recording->record_type ?? null)
            && in_array($recording->format ?? null, [
                CenterClassroomRecordingConstants::FORMAT_MP4,
                CenterClassroomRecordingConstants::FORMAT_WEBM,
            ], true)
            && !in_array($recording->source ?? null, [
                CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD,
                CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD,
            ], true);
        $recording->can_download = CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM
            === ($recording->record_type ?? CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM)
            && $recording->can_playback
            && !filter_var($recording->file_url, FILTER_VALIDATE_URL);
        $recording->can_delete = CenterClassroomRecordingConstants::RECORD_TYPE_CLASSROOM
            === ($recording->record_type ?? null)
            && !in_array($recording->source ?? null, [
                CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD,
                CenterClassroomRecordingConstants::SOURCE_YOUTUBE_VOD,
            ], true);
        $recording->status_label = match ($recording->status ?? null) {
            CenterClassroomRecordingConstants::STATUS_PENDING => 'Chờ bắt đầu',
            CenterClassroomRecordingConstants::STATUS_LIVE => 'Đang phát trực tiếp',
            CenterClassroomRecordingConstants::STATUS_RECORDING => 'Đang ghi',
            CenterClassroomRecordingConstants::STATUS_PROCESSING => 'Đang xử lý',
            CenterClassroomRecordingConstants::STATUS_DONE => 'Hoàn tất',
            CenterClassroomRecordingConstants::STATUS_FAILED => 'Lỗi',
            default => 'Không xác định',
        };
        $recording->status_detail = $this->resolveRecordingStageDetail($recording);
        $recording->platform_label = MeetingPlatformConstants::LABELS[$recording->platform ?? '']
            ?? MeetingPlatformConstants::LABEL_DEFAULT;
        $recording->source_label = CenterClassroomRecordingConstants::SOURCE_LABELS[
            $recording->source ?? CenterClassroomRecordingConstants::SOURCE_CLASSROOM
        ] ?? CenterClassroomRecordingConstants::SOURCE_LABELS[
            CenterClassroomRecordingConstants::SOURCE_CLASSROOM
        ];
        $recording->storage_label = match ($recording->provider ?? null) {
            CenterClassroomRecordingConstants::STORAGE_PROVIDER_LOCAL => 'Local',
            CenterClassroomRecordingConstants::STORAGE_PROVIDER_BOTH => 'Local + Drive',
            CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE => 'Google Drive',
            CenterClassroomRecordingConstants::STORAGE_PROVIDER_GOOGLE_DRIVE_EDU => 'Google Drive Education',
            CenterClassroomRecordingConstants::STORAGE_PROVIDER_YOUTUBE => 'YouTube',
            null => CenterClassroomRecordingConstants::SOURCE_ZOOM_CLOUD === ($recording->source ?? null)
                || CenterClassroomRecordingConstants::RECORD_TYPE_ZOOM === ($recording->record_type ?? null)
                ? 'Zoom Cloud'
                : '—',
            default => '—',
        };
        $recording->display_recorded_at = $this->formatRecordingDate($recording->recorded_at ?? null);
        $recording->display_session = $this->formatRecordingSession($recording);
        $recording->playback_route = $recording->can_playback
            ? (CenterClassroomRecordingConstants::RECORD_TYPE_ZOOM === ($recording->record_type ?? null)
                ? route('ad.center.recordings.stream.zoom', (int)$recording->record_id)
                : route('ad.center.recordings.stream', (int)$recording->record_id))
            : null;
    }

    /**
     * Format a recording date.
     *
     * @param string|null $date
     *
     * @return string
     */
    private function formatRecordingDate(?string $date): string
    {
        if (!$date) {
            return '—';
        }

        try {
            return Carbon::parse($date)->format('d/m/Y H:i');
        } catch (Exception) {
            return '—';
        }
    }

    /**
     * Format a recording session.
     *
     * @param stdClass $recording
     *
     * @return string
     */
    private function formatRecordingSession(stdClass $recording): string
    {
        if (empty($recording->session_date)) {
            return !empty($recording->session_id) ? '#' . $recording->session_id : '—';
        }

        try {
            $date = Carbon::parse($recording->session_date)->format('d/m/Y');
        } catch (Exception) {
            return !empty($recording->session_id) ? '#' . $recording->session_id : '—';
        }

        $start = $recording->session_start ? substr((string)$recording->session_start, 0, 5) : null;
        $end = $recording->session_end ? substr((string)$recording->session_end, 0, 5) : null;
        $time = $start && $end ? " {$start}–{$end}" : '';

        return "{$date}{$time}";
    }

    /**
     * Sanitize an external URL.
     *
     * @param string|null $url
     *
     * @return string|null
     */
    private function sanitizeExternalUrl(?string $url): ?string
    {
        if (!$url || !filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        $parts = parse_url($url);

        if (false === $parts || 'https' !== strtolower((string)($parts['scheme'] ?? ''))
            || empty($parts['host']) || isset($parts['user'], $parts['pass'])) {
            return null;
        }

        return $url;
    }

    /**
     * Resolve stored Jitsi permissions against supported defaults.
     *
     * @param string|null $storedPermissions
     * @param bool $isTeacher
     *
     * @return array
     */
    private function resolveJitsiPermissions(?string $storedPermissions, bool $isTeacher): array
    {
        $defaults = $this->getJitsiPermissionDefaults($isTeacher);
        $stored = $storedPermissions ? (json_decode($storedPermissions, true) ?? []) : [];

        return $this->normalizeJitsiPermissionInput(
            array_replace($defaults, array_intersect_key($stored, $defaults)),
            $isTeacher
        );
    }

    /**
     * Normalize Jitsi permission input to a complete boolean map.
     *
     * @param array $permissions
     * @param bool $isTeacher
     *
     * @return array
     */
    private function normalizeJitsiPermissionInput(array $permissions, bool $isTeacher): array
    {
        $defaults = $this->getJitsiPermissionDefaults($isTeacher);

        if (empty($permissions)) {
            return $defaults;
        }

        $normalized = [];

        foreach (array_keys($defaults) as $permission) {
            $normalized[$permission] = filter_var(
                $permissions[$permission] ?? false,
                FILTER_VALIDATE_BOOLEAN
            );
        }

        return $normalized;
    }

    /**
     * Get supported Jitsi permission defaults.
     *
     * @param bool $isTeacher
     *
     * @return array
     */
    private function getJitsiPermissionDefaults(bool $isTeacher): array
    {
        return $isTeacher
            ? JitsiClassroomConstants::TEACHER_PERMISSION_DEFAULTS
            : JitsiClassroomConstants::STUDENT_PERMISSION_DEFAULTS;
    }

    /**
     * Resolve classroom type from the class sessions.
     *
     * @param int $lhpId
     *
     * @return string|null
     */
    private function resolveClassRoomType(int $lhpId): ?string
    {
        $platform = $this->onlineSessionRepository->getLatestPlatformByClassId($lhpId);

        if (in_array($platform, JitsiClassroomConstants::SUPPORTED_SESSION_PLATFORMS, true)) {
            return $platform;
        }

        $meetingUrl = $this->onlineSessionRepository->getLatestMeetingUrlByClassId($lhpId);

        if ($meetingUrl && str_contains($meetingUrl, 'zoom.')) {
            return MeetingPlatformConstants::ZOOM;
        }

        if ($meetingUrl && str_contains($meetingUrl, 'meet.google.')) {
            return MeetingPlatformConstants::GOOGLE_MEET;
        }

        return null;
    }

    /**
     * Check if a user is a teacher of a class.
     *
     * @param object $lhp
     * @param string $email
     *
     * @return bool
     */
    private function isTeacherOfClass(object $lhp, string $email): bool
    {
        $email = strtolower(trim($email));

        if ($lhp->id_gv) {
            $gvEmail = DB::table('table_giangvien')->where('id', $lhp->id_gv)->value('email');

            if ($gvEmail && strtolower(trim($gvEmail)) === $email) {
                return true;
            }
        }

        if (!empty($lhp->created_by) && strtolower(trim($lhp->created_by)) === $email) {
            return true;
        }

        $gvChinh = is_string($lhp->gv_chinh_json) ? json_decode($lhp->gv_chinh_json, true) : ($lhp->gv_chinh_json ?: []);
        $gvPhu = is_string($lhp->gv_phu_json) ? json_decode($lhp->gv_phu_json, true) : ($lhp->gv_phu_json ?: []);
        $allGvIds = array_map('intval', array_unique(array_merge($gvChinh ?: [], $gvPhu ?: [])));

        if (!empty($allGvIds)) {
            $emails = DB::table('table_giangvien')->whereIn('id', $allGvIds)->pluck('email')->toArray();

            foreach ($emails as $e) {
                if (strtolower(trim($e)) === $email) {
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check if a user is a student of a class.
     *
     * @param object $lhp
     * @param string $email
     *
     * @return bool
     */
    private function isStudentOfClass(object $lhp, string $email): bool
    {
        if (str_contains($email, '@')) {
            $masv = DB::table('table_sinhvien')->where('email', 'LIKE', $email)->value('masv');

            if (!$masv && str_ends_with(strtolower($email), '@student')) {
                $masv = explode('@', $email)[0];
            }
        } else {
            $masv = $email;
        }

        if (!$masv) {
            return false;
        }

        $masv = strtoupper(trim($masv));

        $isAssigned = DB::table('table_center_sv_lophocphan')
            ->where('center_lhp_id', $lhp->id)
            ->where(function($q) use ($masv) {
                $q->where('masv', $masv)
                  ->orWhere('masv', strtolower($masv));
            })
            ->exists();

        if ($isAssigned) {
            return true;
        }

        $actualEmail = $email;

        if (!str_contains($email, '@')) {
            $actualEmail = DB::table('table_sinhvien')->where('masv', $masv)->value('email') ?? ($masv . '@student');
        }

        return $this->isEnrolledInParent($lhp, $actualEmail);
    }

    /**
     * Check enrollment in parent course or program.
     *
     * @param object $lhp
     * @param string $email
     *
     * @return bool
     */
    private function isEnrolledInParent(object $lhp, string $email): bool
    {
        $svId = DB::table('table_sinhvien')->where('email', $email)->value('id');

        if (!$svId) {
            return false;
        }

        $isEnrolledCourse = DB::table('table_center_enrollment')
            ->where('student_id', $svId)
            ->where('course_id', $lhp->course_id)
            ->where('status', 'active')
            ->exists();

        if ($isEnrolledCourse) {
            return true;
        }

        if (!empty($lhp->program_id)) {
            return DB::table('table_center_program_enrollment')
                ->where('student_id', $svId)
                ->where('program_id', $lhp->program_id)
                ->where('status', 'active')
                ->exists();
        }

        return false;
    }

    /**
     * Describe the BBB pipeline stage of a processing recording, or the reason of a failure.
     *
     * @param stdClass $recording
     *
     * @return string|null
     */
    private function resolveRecordingStageDetail(stdClass $recording): ?string
    {
        if (CenterClassroomRecordingConstants::STATUS_FAILED === ($recording->status ?? null)) {
            return $recording->error_message ?? null;
        }

        $stage = $recording->bbb_stage ?? null;

        if (CenterClassroomRecordingConstants::STATUS_PROCESSING !== ($recording->status ?? null)
            || !isset(BbbRecordingConstants::STAGE_LABELS[$stage])) {
            return null;
        }

        $since = $recording->bbb_stage_at ?? $recording->ended_at ?? null;
        $minutes = null === $since ? null : (int)Carbon::parse($since)->diffInMinutes(now());

        return BbbRecordingConstants::STAGE_LABELS[$stage] . (null === $minutes ? '' : ' · ' . $minutes . ' phút');
    }
}
