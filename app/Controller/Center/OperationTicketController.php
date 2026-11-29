<?php

namespace App\Controller\Center;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\OperationTicketHandler;
use App\Validators\Request\CenterOperationTicketValidator;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class OperationTicketController extends AbstractAdminController
{
    public function __construct(
        private readonly OperationTicketHandler $handler,
        private readonly CenterOperationTicketValidator $validator
    ) {
        parent::__construct();
    }

    /**
     * Display ticket list.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|JsonResponse
     */
    public function index(Request $request): Factory|View|Application|JsonResponse
    {
        $filters = $this->validator->validateFilters($request);
        $data = $this->handler->getIndexData($filters);

        if ($request->boolean('ajax')) {
            return response()->json([
                'html' => view('trungtam.operation_tickets.index', $data)->render(),
            ]);
        }

        return view('trungtam.operation_tickets.index', $data);
    }

    /**
     * Store a new ticket.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validator->validateCreate($request);
        $this->handler->createTicket($validated, $this->currentActor());

        return redirect()
            ->route('ad.center.ticket.index')
            ->with('success', 'Tạo ticket thành công.');
    }

    /**
     * Update an existing ticket.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $this->validator->validateUpdate($request);
        $updated = $this->handler->updateTicket($id, $validated);

        if (!$updated) {
            return redirect()
                ->back()
                ->with('error', 'Không tìm thấy ticket cần sửa.');
        }

        return redirect()
            ->back()
            ->with('success', 'Cập nhật ticket thành công.');
    }

    /**
     * Delete a ticket.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function destroy(int $id): RedirectResponse
    {
        $deleted = $this->handler->deleteTicket($id);

        if (!$deleted) {
            return redirect()
                ->back()
                ->with('error', 'Không tìm thấy ticket cần xóa.');
        }

        return redirect()
            ->back()
            ->with('success', 'Xóa ticket thành công.');
    }

    /**
     * Toggle ticket status.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function toggleStatus(int $id): RedirectResponse
    {
        $this->handler->toggleStatus($id, $this->currentActor());

        return redirect()
            ->back()
            ->with('success', 'Cập nhật trạng thái ticket thành công.');
    }

    /**
     * Resolve the current admin actor email.
     *
     * @return string
     */
    private function currentActor(): string
    {
        return session('emailtrungtam') ?: session('admin_email') ?: 'system';
    }
}
