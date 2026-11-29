<?php

namespace App\Controller\TCHC;

use App\Controller\Controller;
use App\Handler\TCHC\CongVanLegacyHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CongVanLegacyController extends Controller
{
    public function __construct(
        private readonly CongVanLegacyHandler $handler
    ) {
    }

    /**
     * List outgoing legacy documentaries and assigned tasks.
     *
     * @return View
     */
    public function congVanDi(): View
    {
        $userId = optional(auth()->user())->id;
        $data = $this->handler->getCongVanDiData($userId ? (int)$userId : null);

        return view('documentaries.index')
            ->with('cameDocumentaries', $data['cameDocumentaries'])
            ->with('tasks', $data['tasks'])
            ->with('title', 'Công văn đi');
    }

    /**
     * Search legacy documentaries by keyword.
     *
     * @param Request $request
     *
     * @return View
     */
    public function search(Request $request): View
    {
        $docs = $this->handler->searchDocumentaries((string)$request->input('keyword', ''));

        return view('documentaries.index')
            ->with('cameDocumentaries', $docs);
    }

    /**
     * Accept a work schedule entry.
     *
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function acceptLichCongTac(int $id): RedirectResponse
    {
        $this->handler->acceptLichCongTac($id);

        return redirect('/lichcongtac');
    }

    /**
     * Show legacy user profile edit form.
     *
     * @param int $id
     *
     * @return View
     */
    public function editProfile(int $id): View
    {
        return view('auth.editprofile')
            ->with('detail', $this->handler->findUserById($id));
    }

    /**
     * Save legacy user profile updates.
     *
     * @param Request $request
     * @param int $id
     *
     * @return RedirectResponse
     */
    public function updateProfile(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'firstname' => 'required',
            'lastname' => 'required',
            'phone' => 'required',
        ]);

        $this->handler->updateUserProfile($id, $validated);

        return redirect("/nhanvien/{$id}");
    }
}
