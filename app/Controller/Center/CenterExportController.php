<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterExportHandler;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CenterExportController extends Controller
{
    public function __construct(
        private readonly CenterExportHandler $handler
    ) {
    }

    /**
     * Display the export dashboard.
     *
     * @return View
     */
    public function index(): View
    {
        return view('trungtam.export.index', $this->handler->getIndexData());
    }

    /**
     * Export center students to CSV.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function students(Request $request): StreamedResponse
    {
        $payload = $this->handler->buildStudentsExport(
            $request->get('class_id') ? (int)$request->get('class_id') : null,
            $request->get('date_from') ? (string)$request->get('date_from') : null,
            $request->get('date_to') ? (string)$request->get('date_to') : null,
            session('center_user_role') ? (string)session('center_user_role') : null,
            (string)session('email', '')
        );

        return $this->csvResponse($payload['rows'], $payload['headers'], $payload['filename']);
    }

    /**
     * Export exam results to CSV.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function examResults(Request $request): StreamedResponse
    {
        $payload = $this->handler->buildExamResultsExport(
            $request->get('class_id') ? (int)$request->get('class_id') : null,
            $request->get('date_from') ? (string)$request->get('date_from') : null,
            $request->get('date_to') ? (string)$request->get('date_to') : null
        );

        return $this->csvResponse($payload['rows'], $payload['headers'], $payload['filename']);
    }

    /**
     * Export leaderboard to CSV.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function leaderboard(Request $request): StreamedResponse
    {
        $payload = $this->handler->buildLeaderboardExport(
            $request->get('class_id') ? (int)$request->get('class_id') : null,
            $request->get('date_from') ? (string)$request->get('date_from') : null,
            $request->get('date_to') ? (string)$request->get('date_to') : null
        );

        return $this->csvResponse($payload['rows'], $payload['headers'], $payload['filename']);
    }

    /**
     * Export attendance summary to CSV.
     *
     * @param Request $request
     *
     * @return StreamedResponse
     */
    public function attendance(Request $request): StreamedResponse
    {
        $payload = $this->handler->buildAttendanceExport(
            $request->get('class_id') ? (int)$request->get('class_id') : null,
            $request->get('date_from') ? (string)$request->get('date_from') : null,
            $request->get('date_to') ? (string)$request->get('date_to') : null
        );

        return $this->csvResponse($payload['rows'], $payload['headers'], $payload['filename']);
    }

    /**
     * Stream a UTF-8 BOM CSV download response.
     *
     * @param array $data
     * @param array $headers
     * @param string $filename
     *
     * @return StreamedResponse
     */
    private function csvResponse(array $data, array $headers, string $filename): StreamedResponse
    {
        $handler = $this->handler;
        $callback = static function () use ($data, $headers, $handler): void {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));
            fputcsv($file, $headers);

            foreach ($data as $row) {
                $values = array_map(
                    static fn (mixed $cell): mixed => $handler->sanitizeCsvCell($cell),
                    array_values((array)$row)
                );
                fputcsv($file, $values);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }
}
