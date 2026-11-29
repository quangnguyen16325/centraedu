<?php

namespace App\Controller\TrungTam;

use App\Controller\Controller;
use App\Handler\TrungTam\CenterOrderHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterOrderController extends Controller
{
    public function __construct(
        private readonly CenterOrderHandler $handler
    ) {
    }

    /**
     * Show order dashboard, return JSON for AJAX filters, or stream CSV export.
     *
     * @param Request $request
     *
     * @return View|StreamedResponse|JsonResponse
     */
    public function index(Request $request): View|StreamedResponse|JsonResponse
    {
        if ('csv' === $request->input('export')) {
            $export = $this->handler->getExportData($request->all());

            return $this->streamCsvResponse(
                $export['filename'],
                $export['headers'],
                $export['cursor']
            );
        }

        $data = $this->handler->getListData($request->all());

        if ($request->ajax() || $request->wantsJson() || '1' === (string)$request->input('ajax') || 'XMLHttpRequest' === $request->header('X-Requested-With')) {
            return response()->json([
                'success' => true,
                'html' => view('trungtam.orders.partials.order_list', $data)->render(),
                'statsHtml' => view('trungtam.orders.partials.order_stats', $data)->render(),
                'activeFiltersHtml' => view('trungtam.orders.partials.active_filters', $data)->render(),
                'total' => $data['orders']->total(),
                'totalFormatted' => number_format($data['orders']->total()),
                'exportUrl' => route('center.orders.index', array_merge($request->all(), ['export' => 'csv'])),
            ]);
        }

        return view('trungtam.orders.index', $data);
    }

    /**
     * Show details for one order.
     *
     * @param int|string $id
     *
     * @return View
     */
    public function show(int|string $id): View
    {
        $data = $this->handler->getDetailData($id);

        if (!$data) {
            abort(404);
        }

        return view('trungtam.orders.show', $data);
    }

    /**
     * Confirm order payment.
     *
     * @param Request $request
     * @param int|string $id
     *
     * @return RedirectResponse|JsonResponse
     */
    public function confirmPayment(Request $request, int|string $id): RedirectResponse|JsonResponse
    {
        $result = $this->handler->confirmPayment($id);

        if (!$result['ok']) {
            if ('Không tìm thấy đơn hàng.' === $result['msg']) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['ok' => false, 'success' => false, 'message' => $result['msg']], 404);
                }

                abort(404);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => false, 'success' => false, 'message' => $result['msg']], 422);
            }

            return back()->withErrors(['msg' => $result['msg']]);
        }

        $statusMsg = "Đã xác nhận thanh toán đơn {$result['order_code']} và mở quyền truy cập khóa học.";

        if (!empty($result['masv'])) {
            $statusMsg .= " Học viên đã được cấp mã: {$result['masv']}";
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'success' => true,
                'message' => $statusMsg,
                'order_code' => $result['order_code'] ?? '',
                'masv' => $result['masv'] ?? null,
            ]);
        }

        return back()->with('flash_message', $statusMsg);
    }

    /**
     * Cancel order.
     *
     * @param Request $request
     * @param int|string $id
     *
     * @return RedirectResponse|JsonResponse
     */
    public function cancel(Request $request, int|string $id): RedirectResponse|JsonResponse
    {
        $result = $this->handler->cancel($id);

        if (!$result['ok']) {
            if ('Không tìm thấy đơn hàng.' === $result['msg']) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['ok' => false, 'success' => false, 'message' => $result['msg']], 404);
                }

                abort(404);
            }

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['ok' => false, 'success' => false, 'message' => $result['msg']], 422);
            }

            return back()->withErrors(['msg' => $result['msg']]);
        }

        $msg = !empty($result['already_cancelled'])
            ? "Đơn {$result['order_code']} đã ở trạng thái hủy."
            : "Đã hủy đơn {$result['order_code']}.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'success' => true,
                'message' => $msg,
                'order_code' => $result['order_code'] ?? '',
            ]);
        }

        return back()->with('flash_message', $msg);
    }

    /**
     * Stream CSV file response using a database cursor.
     *
     * @param string $filename
     * @param array $headers
     * @param iterable $cursor
     *
     * @return StreamedResponse
     */
    private function streamCsvResponse(string $filename, array $headers, iterable $cursor): StreamedResponse
    {
        $callback = function () use ($headers, $cursor) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($cursor as $row) {
                fputcsv($file, $this->handler->mapExportRow($row));
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
