<?php

namespace App\Http\ViewComposers;

use App\Repository\Center\CenterOrderRepository;
use App\Repository\Center\ClassAssignmentRequestRepository;
use Illuminate\View\View;

class CenterAdminSidebarComposer
{
    /**
     * Create center admin sidebar composer.
     *
     * @param CenterOrderRepository $orderRepository
     * @param ClassAssignmentRequestRepository $assignmentRequestRepository
     */
    public function __construct(
        private readonly CenterOrderRepository $orderRepository,
        private readonly ClassAssignmentRequestRepository $assignmentRequestRepository
    ) {
    }

    /**
     * Bind sidebar badges data to the view.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        $view->with('pendingOrdersCount', $this->orderRepository->getPendingOrdersCount());
        $view->with('pendingClassRequestsCount', $this->assignmentRequestRepository->getPendingRequestsCount());
    }
}
