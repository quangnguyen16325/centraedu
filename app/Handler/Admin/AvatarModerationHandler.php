<?php

namespace App\Handler\Admin;

use App\Repository\Admin\AvatarModerationRepository;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AvatarModerationHandler
{
    /**
     * @param AvatarModerationRepository $repository
     */
    public function __construct(private readonly AvatarModerationRepository $repository)
    {
    }

    /**
     * Get avatar moderation page data.
     *
     * @return array
     */
    public function getIndexData(): array
    {
        return ['pendingSv' => $this->repository->getPendingStudents(), 'pendingGv' => $this->repository->getPendingTeachers()];
    }

    /**
     * Approve an avatar request.
     *
     * @param string $type
     * @param string $id
     *
     * @return bool
     */
    public function approve(string $type, string $id): bool
    {
        $account = $this->repository->findPendingAccount($type, $id);

        if (!$account) {
            return false;
        }

        $approved = $this->repository->approve($type, $id, $account->avatar_pending);

        if ($approved) {
            $this->sendResultEmail($account, true);
        }

        return $approved;
    }

    /**
     * Reject an avatar request.
     *
     * @param string $type
     * @param string $id
     * @param string $reason
     *
     * @return bool
     */
    public function reject(string $type, string $id, string $reason): bool
    {
        $account = $this->repository->findPendingAccount($type, $id);

        if (!$account) {
            return false;
        }

        $rejected = $this->repository->reject($type, $id, $reason);

        if ($rejected) {
            $this->sendResultEmail($account, false, $reason);
        }

        return $rejected;
    }

    /**
     * Send an avatar moderation result email.
     *
     * @param object $account
     * @param bool $approved
     * @param string|null $reason
     *
     * @return void
     */
    private function sendResultEmail(object $account, bool $approved, ?string $reason = null): void
    {
        if (empty($account->email)) {
            return;
        }

        $name = trim(($account->hodem ?? '') . ' ' . ($account->ten ?? ''));
        $view = $approved ? 'emails.avatar_approved' : 'emails.avatar_rejected';
        $subject = $approved ? 'Ảnh đại diện đã được duyệt' : 'Ảnh đại diện bị từ chối';
        $data = $approved ? ['name' => $name] : ['name' => $name, 'reason' => $reason];

        try {
            Mail::send($view, $data, static function ($message) use ($account, $name, $subject): void {
                $message->to($account->email, $name)->subject($subject);
            });
        } catch (Throwable $exception) {
            report($exception);
        }
    }
}
