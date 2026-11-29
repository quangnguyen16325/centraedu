<?php

namespace App\Controller\Center;

use App\Constants\HomepageConfigConstants;
use App\Controller\Controller;
use App\Handler\Center\HomepageConfigHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class HomepageConfigController extends Controller
{
    public function __construct(
        private readonly HomepageConfigHandler $handler
    ) {
    }

    /**
     * Display homepage configuration edit form.
     *
     * @return Factory|View|Application
     */
    public function edit(): Factory|View|Application
    {
        return view(
            HomepageConfigConstants::VIEW_EDIT,
            $this->handler->getEditData()
        );
    }

    /**
     * Update homepage configuration.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        try {
            $this->handler->updateHomepageConfig($request);

            return redirect()
                ->back()
                ->with(
                    HomepageConfigConstants::FLASH_SUCCESS,
                    HomepageConfigConstants::MESSAGE_UPDATED
                );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    HomepageConfigConstants::FLASH_ERROR,
                    HomepageConfigConstants::MESSAGE_UPDATE_FAILED
                );
        }
    }
}
