<?php

namespace App\Services\Center;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class AdminExamPdfExportService
{
    public function __construct(
        private readonly ExamResultPresentationService $presentation
    ) {
    }

    /**
     * Generate PDF stream for an exam attempt using existing email template.
     *
     * @param object $attempt
     * @param object $exam
     *
     * @return Response
     */
    public function generatePdfStream(object $attempt, object $exam): Response
    {
        $data = $this->preparePdfData($attempt);

        $pdf = Pdf::loadView('emails.jlpt_mock_test_result_pdf', $data)
            ->setOption('enable_font_subsetting', true)
            ->setOption('defaultFont', 'PdfNotoSansJP')
            ->setPaper('a4');

        $fileName = $this->buildFileName($attempt);

        return $pdf->download($fileName);
    }

    /**
     * Prepare data for the PDF view.
     *
     * @param object $attempt
     *
     * @return array
     */
    private function preparePdfData(object $attempt): array
    {
        $data = $this->presentation->buildDocument((int)$attempt->id);

        return $data + [
            'totalScore' => $data['total_score_display'],
            'sectionScores' => $data['section_scores'],
            'logoDataUri' => $this->buildLogoDataUri($data['brandLogoPath']),
        ];
    }

    /**
     * Build the PDF file name.
     *
     * @param object $attempt
     *
     * @return string
     */
    private function buildFileName(object $attempt): string
    {
        $identifier = $attempt->masv ?? $attempt->lead_id ?? 'Guest';

        return 'BaiThi_' . $identifier . '_' . time() . '.pdf';
    }

    /**
     * Build local logo data URI.
     *
     * @param string $path
     *
     * @return string|null
     */
    private function buildLogoDataUri(string $path): ?string
    {
        if (!file_exists($path)) {
            $path = public_path('images/logo.png');

            if (!file_exists($path)) {
                return null;
            }
        }

        $type = pathinfo($path, PATHINFO_EXTENSION);

        if ('png' === strtolower($type) && !extension_loaded('gd')) {
            return null;
        }

        $data = file_get_contents($path);

        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }
}
