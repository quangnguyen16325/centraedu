<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\ClassAssignmentRequestHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ClassAssignmentRequestController extends Controller
{
    /**
     * Create a class assignment request controller instance.
     *
     * @param ClassAssignmentRequestHandler $handler
     *
     * @return void
     */
    public function __construct(
        private readonly ClassAssignmentRequestHandler $handler
    ) {
    }

    /**
     * Show pending class assignment requests.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse
     */
    public function index(Request $request): Factory|View|Application|JsonResponse
    {
        $data = $this->handler->getListData($request->except('ajax'));

        if ($request->ajax() || $request->boolean('ajax')) {
            return response()->json([
                'html' => view('trungtam.class_assignment_requests.partials.results', $data)->render(),
            ]);
        }

        return view('trungtam.class_assignment_requests.index', $data);
    }

    /**
     * Assign student to an existing class.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse|JsonResponse
     */
    public function assignExisting(Request $request, int $id): RedirectResponse|JsonResponse
    {
        $result = $this->handler->assignToExistingClass(
            $id,
            (int)$request->input('center_lhp_id'),
            session('emailtrungtam') ?: session('email')
        );

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result, $result['ok'] ? 200 : 422);
        }

        return back()->with($result['ok'] ? 'flash_message' : 'flash_error', $result['msg']);
    }

    /**
     * Create a new class and assign student to it.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function createClass(Request $request, int $id): RedirectResponse
    {
        $this->handler->validateCreateClassRequest($request);

        $result = $this->handler->createClassAndAssign(
            $id,
            $request->all(),
            session('emailtrungtam') ?: session('email')
        );

        return back()->with($result['ok'] ? 'flash_message' : 'flash_error', $result['msg']);
    }

    /**
     * Explicitly trigger sync for missing assignment requests.
     *
     * @param Request $request
     *
     * @return RedirectResponse|JsonResponse
     */
    public function syncMissing(Request $request): RedirectResponse|JsonResponse
    {
        $result = $this->handler->syncMissingRequestsResponse();

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($result);
        }

        return back()->with('flash_message', $result['msg']);
    }
}
