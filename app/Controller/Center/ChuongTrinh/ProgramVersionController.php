<?php

namespace App\Controller\Center\ChuongTrinh;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\ProgramVersionHandler;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProgramVersionController extends AbstractAdminController
{
    public function __construct(
        private readonly ProgramVersionHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Display a listing of the program versions.
     *
     * @param Request $request
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function index(Request $request): Factory|View|Application|RedirectResponse
    {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        return view('trungtam.program_version.index', $this->handler->getRevisionIndexData($request));
    }

    /**
     * Display one saved program structure without live program tabs.
     *
     * @param Request $request
     * @param int $programId
     * @param int $revisionId
     *
     * @return Factory|View|Application|RedirectResponse
     */
    public function showRevision(
        Request $request,
        int $programId,
        int $revisionId
    ): Factory|View|Application|RedirectResponse {
        if (!session('emailtrungtam')) {
            return redirect('/admincp');
        }

        try {
            $data = $this->handler->getRevisionDetailData($programId, $revisionId);
        } catch (ModelNotFoundException) {
            abort(404);
        }

        $data['embedded'] = $request->boolean('embedded');

        return view('trungtam.program_version.show', $data);
    }

    /**
     * Restore a historical revision and make it current.
     *
     * @param Request $request
     * @param int $programId
     * @param int $revisionId
     *
     * @return RedirectResponse
     */
    public function restoreRevision(
        Request $request,
        int $programId,
        int $revisionId
    ): RedirectResponse {
        $result = $this->handler->restoreRevision(
            $programId,
            $revisionId,
            $request,
            (string)session('emailtrungtam')
        );

        return redirect()->route('ad.center.program_version.synchronize', [
            'programId' => $programId,
            'revisionId' => $result['revision_id'],
        ])->with(
            'message',
            'Đã chuyển chương trình về phiên bản v' . $result['revision_number'] . '.'
        );
    }

    /**
     * Display the class synchronization screen.
     *
     * @param Request $request
     * @param int $programId
     * @param int $revisionId
     *
     * @return Factory|View|Application
     */
    public function synchronize(
        Request $request,
        int $programId,
        int $revisionId
    ): Factory|View|Application {
        return view(
            'trungtam.program_version.synchronize',
            $this->handler->getSynchronizationData($programId, $revisionId, $request)
        );
    }

    /**
     * Synchronize the current revision into selected classes.
     *
     * @param Request $request
     * @param int $programId
     * @param int $revisionId
     *
     * @return RedirectResponse
     */
    public function synchronizeClasses(
        Request $request,
        int $programId,
        int $revisionId
    ): RedirectResponse {
        $result = $this->handler->synchronizeClasses(
            $programId,
            $revisionId,
            $request,
            (string)session('emailtrungtam')
        );

        return redirect()->route('ad.center.program_version.synchronize', [
            'programId' => $programId,
            'revisionId' => $revisionId,
        ])->with('program_sync_result', $result);
    }
}
