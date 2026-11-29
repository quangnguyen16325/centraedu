<?php

namespace App\Handler\Center;

use App\Handler\Center\HocVien\HocVienKhaoSatHandler;
use App\Repository\Center\CenterStudentSidebarRepository;
use Throwable;

class CenterStudentSidebarHandler
{
    public function __construct(
        private readonly CenterStudentSidebarRepository $repository,
        private readonly HocVienKhaoSatHandler $surveyHandler
    ) {
    }

    /**
     * Build shared student portal sidebar classes and badge counts.
     *
     * @param string|null $masv
     *
     * @return array
     */
    public function getSidebarViewData(?string $masv): array
    {
        $hvBlendedClasses = collect();
        $hvHasBlended = false;
        $badgeBaiTap = 0;
        $badgeOverdue = 0;
        $badgeNotif = 0;
        $badgeSurvey = 0;

        if ($masv) {
            try {
                $hvBlendedClasses = $this->repository->getActiveClassesForStudent($masv);
                $hvHasBlended = $hvBlendedClasses->isNotEmpty();
            } catch (Throwable) {
            }

            $today = now()->toDateString();

            try {
                $btRows = $this->repository->getUnsubmittedHomeworkDeadlines($masv);
                $badgeBaiTap = $btRows->count();
                $badgeOverdue = $btRows->filter(fn ($row) => !empty($row->han_nop) && $row->han_nop < $today)->count();
            } catch (Throwable) {
            }

            try {
                $badgeNotif = $this->repository->countUnreadNotifications($masv);
            } catch (Throwable) {
            }

            try {
                $badgeSurvey = $this->surveyHandler->getPendingSurveyCount($masv);
            } catch (Throwable) {
            }
        }

        return [
            'hvBlendedClasses' => $hvBlendedClasses,
            'hvHasBlended' => $hvHasBlended,
            'badgeBaiTap' => $badgeBaiTap,
            'badgeOverdue' => $badgeOverdue,
            'badgeNotif' => $badgeNotif,
            'badgeSurvey' => $badgeSurvey,
        ];
    }
}
