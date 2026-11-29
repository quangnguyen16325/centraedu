<?php

namespace App\Handler\Center;

use App\Repository\Center\CenterProfileRequestRepository;

class CenterProfileRequestHandler
{
    public function __construct(
        private readonly CenterProfileRequestRepository $requestRepository
    ) {
    }

    /**
     * Get list of student profile update requests.
     *
     * @param string|null $status
     *
     * @return array
     */
    public function getRequestsList(?string $status = null): array
    {
        $requests = $this->requestRepository->getAllRequests($status, 15);
        $pendingCount = $this->requestRepository->countPendingRequests();

        return compact('requests', 'pendingCount', 'status');
    }

    /**
     * Create a profile update request submitted by a student.
     *
     * @param string $masv
     * @param array $requestData
     * @param string|null $tempAvatarPath
     *
     * @return int
     */
    public function createRequestFromStudent(string $masv, array $requestData, ?string $tempAvatarPath = null): int
    {
        $changes = [];
        $fields = [
            'hodem', 'ten', 'ten_hien_thi', 'email', 'sdt_zalo_line',
            'ngaysinh', 'gioitinh', 'quoc_gia', 'link_facebook',
            'link_qr_ket_ban', 'diachi',
        ];

        foreach ($fields as $f) {
            if (isset($requestData[$f])) {
                $changes[$f] = $requestData[$f];
            }
        }

        if (isset($requestData['password']) && !empty($requestData['password'])) {
            $changes['password'] = $requestData['password'];
        }

        if (isset($requestData['avatar_temp']) && !empty($requestData['avatar_temp'])) {
            $changes['avatar_temp'] = $requestData['avatar_temp'];
        }

        if ($tempAvatarPath) {
            $changes['avatar_temp'] = $tempAvatarPath;
        }

        return $this->requestRepository->createRequest($masv, $changes);
    }

    /**
     * Approve student profile update request.
     *
     * @param int $id
     * @param string $adminEmail
     *
     * @return bool
     */
    public function approveRequest(int $id, string $adminEmail): bool
    {
        return $this->requestRepository->approveRequest($id, $adminEmail);
    }

    /**
     * Reject student profile update request.
     *
     * @param int $id
     * @param string $adminEmail
     * @param string|null $note
     *
     * @return bool
     */
    public function rejectRequest(int $id, string $adminEmail, ?string $note = null): bool
    {
        return $this->requestRepository->rejectRequest($id, $adminEmail, $note);
    }
}
