<?php

namespace App\Controller\Center;

use App\Constants\WebsiteMetaConstants;
use App\Controller\Controller;
use App\Handler\Center\WebsiteMetaHandler;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class WebsiteMetaController extends Controller
{
    public function __construct(
        private readonly WebsiteMetaHandler $handler
    ) {
    }

    /**
     * Display website meta edit form.
     *
     * @return Factory|View|Application
     */
    public function edit(): Factory|View|Application
    {
        return view(
            WebsiteMetaConstants::VIEW_EDIT,
            $this->handler->getEditData()
        );
    }

    /**
     * Update website meta configuration.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function update(Request $request): RedirectResponse
    {
        try {
            $this->handler->updateWebsiteMeta($request);

            return redirect()
                ->back()
                ->with(
                    WebsiteMetaConstants::FLASH_SUCCESS,
                    WebsiteMetaConstants::MESSAGE_UPDATED
                );
        } catch (ValidationException $e) {
            throw $e;
        } catch (Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    WebsiteMetaConstants::FLASH_ERROR,
                    WebsiteMetaConstants::MESSAGE_UPDATE_FAILED
                );
        }
    }
}
