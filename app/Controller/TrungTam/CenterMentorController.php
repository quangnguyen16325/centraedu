<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\TrungTam\CenterMentorHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CenterMentorController extends AbstractAdminController
{
    public function __construct(
        private readonly CenterMentorHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * List all mentor assignments.
     *
     * @param Request $request
     *
     * @return View
     */
    public function index(Request $request): View
    {
        $search = $request->input('q');
        $loai = $request->input('loai');

        return view(
            'trungtam.mentor.index',
            $this->handler->getIndexData(is_string($search) ? $search : null, is_string($loai) ? $loai : null)
        );
    }

    /**
     * Store new mentor assignment.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function assign(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'masv' => 'required|string|max:20',
            'mentor_email' => 'required|email|max:100',
            'loai' => 'required|in:mentor,tro_giang',
            'center_lhp_id' => 'nullable|integer',
        ]);

        $result = $this->handler->assign($validated, session('emailtrungtam') ?? session('emailadmin'));

        if (!$result['success']) {
            return back()->with('flash_error', $result['message']);
        }

        return back()->with('flash_message', $result['message']);
    }

    /**
     * Update assignment status.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function updateStatus(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate(['trang_thai' => 'required|in:active,paused,completed']);
        $this->handler->updateStatus($id, (string)$validated['trang_thai']);

        return back()->with('flash_message', 'Đã cập nhật trạng thái.');
    }

    /**
     * Delete assignment.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function delete(int $id): RedirectResponse
    {
        $this->handler->delete($id);

        return back()->with('flash_message', 'Đã xóa phân công.');
    }

    /**
     * View mentor notes for an assignment.
     *
     * @param int $id
     *
     * @return View
     */
    public function notes(int $id): View
    {
        $data = $this->handler->getNotesData($id);

        if (!$data) {
            abort(404);
        }

        return view('trungtam.mentor.notes', $data);
    }

    /**
     * Store a new note.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function storeNote(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'noi_dung' => 'required|string|max:2000',
            'loai' => 'required|in:progress,feedback,goal,note',
        ]);

        $this->handler->storeNote($id, $validated, session('emailtrungtam') ?? session('emailadmin'));

        return back()->with('flash_message', 'Đã thêm ghi chú.');
    }
}
