<?php

namespace App\Handler\Api;

use App\Entity\AppTeacher;
use App\Entity\AppUser;
use App\Repository\Api\GiangVienApiRepository;
use App\Repository\Center\CenterStudentRepository;
use App\Services\Api\ProfileAvatarService;
use App\Validators\Request\Api\ProfileAvatarValidator;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class ProfileAvatarHandler
{
    public function __construct(
        private readonly CenterStudentRepository $studentRepository,
        private readonly GiangVienApiRepository $teacherRepository,
        private readonly ProfileAvatarService $service,
        private readonly ProfileAvatarValidator $validator
    ) {
    }

    /**
     * Upload an avatar for the authenticated student or teacher endpoint.
     *
     * @param Request $request
     * @param bool $teacherEndpoint
     *
     * @throws AuthorizationException|ValidationException
     *
     * @return array
     */
    public function upload(Request $request, bool $teacherEndpoint = false): array
    {
        $user = $request->user();
        $authorized = $teacherEndpoint ? $user instanceof AppTeacher : $user instanceof AppUser;

        if (!$authorized || !$user->id || $user->deleted_at) {
            throw new AuthorizationException('Tài khoản không có quyền cập nhật ảnh đại diện này.');
        }

        $data = $this->validator->validate($request);
        $previousAvatarUrl = trim((string)($user->avatar_url ?? ''));

        try {
            $upload = $this->service->store($data['avatar']);
        } catch (RuntimeException) {
            throw ValidationException::withMessages(['avatar' => 'Không thể lưu ảnh đại diện lúc này. Vui lòng thử lại.']);
        }

        try {
            $updated = $teacherEndpoint
                ? $this->teacherRepository->updateMobileAvatar((int)$user->id, $upload['url'])
                : $this->studentRepository->updateMobileAvatar((int)$user->id, $upload['url']);

            if (!$updated) {
                throw new RuntimeException('Profile avatar was not updated.');
            }
        } catch (Throwable) {
            $this->service->discard($upload['key']);

            throw ValidationException::withMessages(['avatar' => 'Không thể cập nhật hồ sơ. Vui lòng thử lại.']);
        }

        if ('' !== $previousAvatarUrl && $previousAvatarUrl !== $upload['url']) {
            $this->service->deleteByUrl($previousAvatarUrl);
        }

        return ['avatar_url' => $upload['url']];
    }
}
