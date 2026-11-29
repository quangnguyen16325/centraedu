<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\CenterClassStudentImportHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CenterClassStudentImportController extends AbstractAdminController
{
    public function __construct(
        private readonly CenterClassStudentImportHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Import existing students into a class.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function import(Request $request): RedirectResponse
    {
        return back()->with('flash_message', $this->handler->importFromRequest($request));
    }
}
