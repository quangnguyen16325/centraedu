<?php

namespace App\Mail;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class JlptMockTestResultMail extends Mailable
{
    use Queueable;
    use SerializesModels;

    public string $studentName;
    public string $level;
    public string $totalScore;
    public array $sectionScores;
    public array $questionReviewItems;
    public string $date;
    public ?string $logoPath;
    public string $brandName;
    public string $brandWebsite;
    public string $examFamily;
    public string $examLabel;
    public ?string $resultBand;

    /**
     * Create JLPT mock test result mail.
     *
     * @param string $studentName
     * @param string $level
     * @param string $totalScore
     * @param array $sectionScores
     * @param string $date
     * @param array $questionReviewItems
     * @param array $brand
     * @param array $exam
     *
     * @return void
     */
    public function __construct(
        string $studentName,
        string $level,
        string $totalScore,
        array $sectionScores,
        string $date,
        array $questionReviewItems,
        array $brand,
        array $exam
    ) {
        $this->studentName = $studentName;
        $this->level = $level;
        $this->totalScore = $totalScore;
        $this->sectionScores = $sectionScores;
        $this->questionReviewItems = $questionReviewItems;
        $this->date = $date;
        $this->brandName = $brand['name'];
        $this->brandWebsite = $brand['website'];
        $this->examFamily = $exam['family'];
        $this->examLabel = $exam['label'];
        $this->resultBand = $exam['band'];
        $this->logoPath = $this->resolveLogoPath($brand['logo_path']);
    }

    /**
     * Build HTML email and attach result PDF.
     *
     * @return self
     */
    public function build(): self
    {
        $this->ensureDompdfFontCacheDirectoryExists();

        $pdf = Pdf::loadView('emails.jlpt_mock_test_result_pdf', [
            'studentName' => $this->studentName,
            'level' => $this->level,
            'totalScore' => $this->totalScore,
            'sectionScores' => $this->sectionScores,
            'questionReviewItems' => $this->questionReviewItems,
            'date' => $this->date,
            'logoDataUri' => $this->buildLogoDataUri(),
            'brandName' => $this->brandName,
            'brandWebsite' => $this->brandWebsite,
            'examFamily' => $this->examFamily,
            'examLabel' => $this->examLabel,
            'resultBand' => $this->resultBand,
        ])
            ->setOption('enable_font_subsetting', true)
            ->setOption('defaultFont', 'PdfNotoSansJP')
            ->setPaper('a4');

        return $this->subject('Kết quả thi thử ' . $this->examLabel . ' - ' . $this->brandName . ' Tiếng Nhật')
            ->bcc('support@edura.edu.vn')
            ->view('emails.jlpt_mock_test_result')
            ->attachData($pdf->output(), $this->buildPdfFileName(), [
                'mime' => 'application/pdf',
            ]);
    }

    /**
     * Ensure DomPDF can write generated font metrics.
     *
     * @return void
     */
    private function ensureDompdfFontCacheDirectoryExists(): void
    {
        $fontCachePath = storage_path('fonts');

        if (is_dir($fontCachePath)) {
            return;
        }

        mkdir($fontCachePath, 0775, true);
    }

    /**
     * Resolve the local logo path for inline email image and PDF rendering.
     *
     * @param string $brandLogoPath
     *
     * @return string|null
     */
    private function resolveLogoPath(string $brandLogoPath): ?string
    {
        $paths = [
            $brandLogoPath,
            public_path('images/logo_edura.png'),
            public_path('images/logo_site.png'),
            base_path('images/logo2.png'),
        ];

        foreach ($paths as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    /**
     * Build a data URI for DomPDF image rendering.
     *
     * @return string|null
     */
    private function buildLogoDataUri(): ?string
    {
        if (!$this->logoPath || !is_file($this->logoPath)) {
            return null;
        }

        $mime = mime_content_type($this->logoPath) ?: 'image/png';

        return 'data:' . $mime . ';base64,' . base64_encode((string)file_get_contents($this->logoPath));
    }

    /**
     * Build the attachment filename.
     *
     * @return string
     */
    private function buildPdfFileName(): string
    {
        $studentSlug = Str::slug($this->studentName) ?: 'hoc-vien';
        $levelSlug = Str::slug($this->level) ?: 'jlpt';

        return "ket-qua-thi-thu-{$levelSlug}-{$studentSlug}.pdf";
    }
}
