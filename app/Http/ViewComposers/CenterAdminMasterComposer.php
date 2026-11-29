<?php

namespace App\Http\ViewComposers;

use App\Repository\Center\CenterLeadRepository;
use Illuminate\View\View;

class CenterAdminMasterComposer
{
    /**
     * Create center admin master composer.
     *
     * @param CenterLeadRepository $leadRepository
     *
     * @return void
     */
    public function __construct(
        private readonly CenterLeadRepository $leadRepository
    ) {
    }

    /**
     * Share new leads badge count data with the view.
     *
     * @param View $view
     *
     * @return void
     */
    public function compose(View $view): void
    {
        $newLeads = $this->leadRepository->countNewPublicExamLeads();

        $view->with('newLeads', $newLeads);
    }
}
