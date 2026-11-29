<?php

namespace App\Handler\Center;

use App\Constants\CenterClassSetupResultConstants;
use App\Exports\CenterClassSetupResultExport;
use App\Services\Center\CenterClassSetupResultService;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CenterClassSetupResultHandler
{
    public function __construct(
        private readonly CenterClassSetupResultService $service
    ) {
    }

    /**
     * Build setup result page data for the current center actor.
     *
     * @param string $token
     *
     * @return array
     */
    public function getViewData(string $token): array
    {
        $result = $this->service->findForActor($token, $this->currentActor());

        if (!$result) {
            abort(404);
        }

        $results = $result['snapshot']['results'] ?? [];

        foreach ($results as &$setupResult) {
            $setupResult['show_class_link'] = null !== ($setupResult['class_id'] ?? null)
                && CenterClassSetupResultConstants::STATUS_SUCCESS === $result['status'];
        }
        unset($setupResult);

        return [
            'token' => $token,
            'status' => $result['status'],
            'statusLabel' => $result['status_label'],
            'statusClass' => CenterClassSetupResultConstants::STATUS_ALERT_CLASSES[
                $result['status']
            ] ?? 'alert-info',
            'errorMessage' => $result['error_message'],
            'results' => $results,
            'resultCount' => count($results),
        ];
    }

    /**
     * Download setup result data as an Excel file.
     *
     * @param string $token
     *
     * @return BinaryFileResponse
     */
    public function export(string $token): BinaryFileResponse
    {
        $result = $this->service->findForActor($token, $this->currentActor());

        if (!$result) {
            abort(404);
        }

        return Excel::download(
            new CenterClassSetupResultExport($result['snapshot']['results'] ?? []),
            'class-assignment-result-' . $token . '.xlsx'
        );
    }

    /**
     * Get the current center actor key.
     *
     * @return string
     */
    private function currentActor(): string
    {
        return (string)(session('emailtrungtam') ?: session('email'));
    }
}
