<?php

namespace App\Controller\Center\Notification;

use App\Controller\Controller;
use App\Handler\Center\Notification\NotificationHandler;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class NotificationController extends Controller
{
    public function __construct(
        private readonly NotificationHandler $handler
    ) {
    }

    /**
     * Display the center notification management page.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function index(Request $request): RedirectResponse|View
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return view('trungtam.notification.index', $this->handler->getIndexViewDataFromRequest($request));
    }

    /**
     * Send a center notification.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function send(Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return redirect('/admincp/center/thong-bao')
            ->with('flash_message', $this->handler->sendFromRequest($request));
    }

    /**
     * Delete a center notification.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->destroy($id);

        return redirect('/admincp/center/thong-bao')->with('flash_message', 'Đã xóa thông báo');
    }

    /**
     * Return the notification recipient summary.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return JsonResponse
     */
    public function recipientCount(Request $request): JsonResponse
    {
        if (!$this->guard()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $summary = $this->handler->getRecipientSummaryForRequest($request);

        return response()->json($summary);
    }

    /**
     * Search notification recipients.
     *
     * @param Request $request
     *
     * @throws AuthorizationException|ValidationException
     *
     * @return JsonResponse
     */
    public function recipientSearch(Request $request): JsonResponse
    {
        return response()->json([
            'data' => $this->handler->searchRecipientOptionsForRequest($request),
        ]);
    }

    /**
     * Display the parent management page.
     *
     * @param Request $request
     *
     * @return RedirectResponse|View
     */
    public function parentIndex(Request $request): RedirectResponse|View
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return view('trungtam.phuhuynh.index', $this->handler->getParentIndexViewData($request));
    }

    /**
     * Store a parent record.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function parentStore(Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return redirect('/admincp/center/phu-huynh')
            ->with('flash_message', 'Đã thêm phụ huynh: ' . $this->handler->storeParentFromRequest($request));
    }

    /**
     * Update a parent record.
     *
     * @param int $id
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function parentUpdate(int $id, Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->updateParentFromRequest($id, $request);

        return redirect('/admincp/center/phu-huynh')
            ->with('flash_message', 'Đã cập nhật phụ huynh');
    }

    /**
     * Delete a parent record.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function parentDestroy(int $id): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        $this->handler->destroyParent($id);

        return redirect('/admincp/center/phu-huynh')
            ->with('flash_message', 'Đã xóa phụ huynh');
    }

    /**
     * Import parent records from a CSV file.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return RedirectResponse
     */
    public function parentImport(Request $request): RedirectResponse
    {
        if (!$this->guard()) {
            return redirect('/admincp');
        }

        return redirect('/admincp/center/phu-huynh')
            ->with('flash_message', 'Đã import ' . $this->handler->importParentsFromRequest($request) . ' phụ huynh');
    }

    /**
     * Determine whether the current session belongs to a center administrator.
     *
     * @return bool
     */
    private function guard(): bool
    {
        return (bool) session('emailtrungtam');
    }
}
