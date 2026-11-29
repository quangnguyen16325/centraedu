<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\Center\CenterLeadHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpException;

class CenterLeadController extends Controller
{
    public function __construct(
        private readonly CenterLeadHandler $handler
    ) {
    }

    /**
     * Show mock-test leads dashboard or export CSV.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function index(Request $request): mixed
    {
        if ('csv' === $request->input('export')) {
            return $this->handler->exportCsv($request->all());
        }

        return view('trungtam.leads.index', $this->handler->getListData($request->all(), $request->getRequestUri()));
    }

    /**
     * Show one lead detail.
     *
     * @param Request $request
     * @param int|string $id
     *
     * @return mixed
     */
    public function show(Request $request, int|string $id): mixed
    {
        $data = $this->handler->getDetailData((int)$id, $request->query('return_to'));

        if (!$data) {
            abort(404);
        }

        return view('trungtam.leads.show', $data);
    }

    /**
     * Show one internal student in leads layout.
     *
     * @param Request $request
     * @param string $masv
     *
     * @return mixed
     */
    public function showStudent(Request $request, string $masv): mixed
    {
        $data = $this->handler->getStudentDetailData($masv, $request->query('return_to'));

        if (!$data) {
            abort(404);
        }

        return view('trungtam.leads.show', $data);
    }

    /**
     * Update one lead status.
     *
     * @param Request $request
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function updateStatus(Request $request, int|string $id): RedirectResponse
    {
        $updated = $this->handler->updateStatus(
            (int)$id,
            (string)$request->input('trang_thai'),
            $request->input('ghi_chu')
        );

        if (!$updated) {
            abort(404);
        }

        return back()->with('flash_message', 'Đã cập nhật trạng thái lead.');
    }

    /**
     * Convert one lead into a student.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function convertToStudent(int|string $id): RedirectResponse
    {
        $result = $this->handler->convertLead((int)$id);

        if (!$result['ok']) {
            if ('Không tìm thấy lead.' === $result['msg']) {
                abort(404);
            }

            return back()->withErrors(['msg' => $result['msg']]);
        }

        return back()->with('flash_message', "Đã chuyển đổi thành học viên: {$result['masv']}");
    }

    /**
     * Delete one lead.
     *
     * @param int|string $id
     *
     * @return RedirectResponse
     */
    public function destroy(int|string $id): RedirectResponse
    {
        $this->handler->destroy((int)$id);

        return redirect()->route('center.leads.index')->with('flash_message', 'Đã xóa lead.');
    }

    /**
     * Show the exact test lead cleanup preview.
     *
     * @param Request $request
     *
     * @return mixed
     */
    public function previewTestLeadCleanup(Request $request): mixed
    {
        return view('trungtam.leads.test-cleanup', $this->handler->previewTestLeadCleanup($request));
    }

    /**
     * Delete the confirmed test leads and their mock exam attempts.
     *
     * @param Request $request
     *
     * @return RedirectResponse
     */
    public function cleanTestLeads(Request $request): RedirectResponse
    {
        try {
            $result = $this->handler->cleanTestLeads($request);
        } catch (HttpException $exception) {
            if (!in_array($exception->getStatusCode(), [409, 503], true)) {
                throw $exception;
            }

            return back()->withErrors(['test_cleanup' => $exception->getMessage()]);
        }

        return redirect()->to($result['back_url'])->with('flash_message', $result['message']);
    }
}
