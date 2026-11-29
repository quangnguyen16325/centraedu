<?php

namespace Tests\Unit\Center;

use App\Mail\JlptMockTestResultMail;
use App\Services\Center\CenterExamSiteService;
use Illuminate\Http\Request;
use Tests\TestCase;

class CenterExamSiteBrandTest extends TestCase
{
    /**
     * Map exam hosts to their site and leave other hosts unassigned.
     *
     * @return void
     */
    public function testResolvesSiteCodeFromRequestHost(): void
    {
        $this->assertSame('kotora', $this->siteCodeFor('https://thithu.kotora.edu.vn/test-online'));
        $this->assertSame('kotora', $this->siteCodeFor('https://kotora.edu.vn/test-online'));
        $this->assertSame('edura', $this->siteCodeFor('https://thithu.edura.edu.vn/test-online'));
        $this->assertNull($this->siteCodeFor('https://ptit.ig-sol.com/test-online'));
    }

    /**
     * Fall back to Edura for attempts without a stored site.
     *
     * @return void
     */
    public function testResolvesBrandFromStoredSiteCode(): void
    {
        $service = new CenterExamSiteService();

        $this->assertSame('Kotora', $service->resolveBrand('kotora')['name']);
        $this->assertSame('Edura', $service->resolveBrand('edura')['name']);
        $this->assertSame('Edura', $service->resolveBrand(null)['name']);
        $this->assertSame('Edura', $service->resolveBrand('unknown')['name']);
    }

    /**
     * Keep the exam look on Kotora and change only its identity.
     *
     * @return void
     */
    public function testKotoraHostKeepsExamThemeWithKotoraLogo(): void
    {
        $hosts = config('center_brand.hosts');
        $kotora = $hosts['thithu.kotora.edu.vn'];
        $edura = $hosts['thithu.edura.edu.vn'];

        $this->assertSame($edura['exam_theme'], $kotora['exam_theme']);
        $this->assertSame($edura['colors'], $kotora['colors']);
        $this->assertSame('images/logo_kotora.png', $kotora['logo']);
        $this->assertArrayNotHasKey('login', $kotora);
        $this->assertSame('images/logo_edura.png', $edura['logo']);
        $this->assertArrayHasKey('login', $edura);
        $this->assertArrayNotHasKey('exam_banner', $edura);
    }

    /**
     * Ship the Kotora logo files referenced by the brand.
     *
     * @return void
     */
    public function testKotoraBrandAssetsExist(): void
    {
        $kotora = config('center_brand.sites.kotora');

        $this->assertFileExists(public_path($kotora['logo']));
        $this->assertFileExists(public_path($kotora['favicon']));
    }

    /**
     * Serve Kotora exam images from the existing R2 links.
     *
     * @return void
     */
    public function testKotoraExamImagesUseR2Links(): void
    {
        $this->app->instance('request', Request::create('https://thithu.kotora.edu.vn/test-online'));

        $html = view('trungtam.hocvien.partials.jlpt_result_dashboard', [
            'exam' => (object)['id' => 1, 'title' => 'JLPT N5', 'level_code' => 'n5', 'total_score' => 180, 'pass_points' => 80, 'publish_grade' => 1],
            'result' => (object)['earned_points' => 40, 'total_points' => 180, 'pass_points' => 80, 'is_passed' => false, 'is_pending_manual_grading' => false],
            'attemptId' => 1,
            'homeUrl' => '/',
            'otherExamUrl' => '/test-online',
            'resultPresentation' => ['participant_name' => 'A', 'jlpt' => ['status' => ['tone' => 'warn']]],
        ])->render();

        $this->assertStringContainsString(config('site_assets.edura_exam_sticker_large'), $html);
        $this->assertStringNotContainsString('kotora-exam-', $html);
    }

    /**
     * Show Kotora in the result email while keeping the shared support channels.
     *
     * @return void
     */
    public function testResultEmailUsesKotoraBrandAndKeepsMessenger(): void
    {
        $html = $this->renderMailBody('Kotora', 'https://kotora.edu.vn/');

        $this->assertStringContainsString('Kotora Tiếng Nhật', $html);
        $this->assertStringContainsString('HỖ TRỢ TỪ KOTORA', $html);
        $this->assertStringContainsString('https://kotora.edu.vn/', $html);
        $this->assertStringContainsString('m.me/ThiThuJLPT.edura', $html);
        $this->assertStringContainsString('facebook.com/ThiThuJLPT.edura', $html);
        $this->assertStringNotContainsString('Edura Tiếng Nhật', $html);
        $this->assertStringNotContainsString('https://edura.edu.vn/', $html);
    }

    /**
     * Keep the Edura result email text unchanged.
     *
     * @return void
     */
    public function testResultEmailKeepsEduraBrand(): void
    {
        $html = $this->renderMailBody('Edura', 'https://edura.edu.vn/');

        $this->assertStringContainsString('Edura Tiếng Nhật', $html);
        $this->assertStringContainsString('HỖ TRỢ TỪ EDURA', $html);
        $this->assertStringContainsString('https://edura.edu.vn/', $html);
    }

    /**
     * Brand the result PDF with the attempt site.
     *
     * @return void
     */
    public function testResultPdfUsesKotoraBrand(): void
    {
        $html = view('emails.jlpt_mock_test_result_pdf', [
            'studentName' => 'Thí sinh',
            'level' => 'N5',
            'totalScore' => '100 / 180',
            'sectionScores' => [],
            'questionReviewItems' => [],
            'date' => '06/11/2026',
            'logoDataUri' => null,
            'brandName' => 'Kotora',
            'brandWebsite' => 'https://kotora.edu.vn/',
            'examFamily' => 'JLPT',
            'examLabel' => 'JLPT N5',
            'resultBand' => null,
        ])->render();

        $this->assertStringContainsString('Kotora Tiếng Nhật', $html);
        $this->assertStringContainsString('Website: https://kotora.edu.vn/', $html);
        $this->assertStringNotContainsString('Edura Tiếng Nhật', $html);
    }

    /**
     * Use the attempt brand for the mail logo.
     *
     * @return void
     */
    public function testResultMailUsesBrandLogo(): void
    {
        $logoPath = public_path('images/logo_kotora.png');
        $mail = new JlptMockTestResultMail('Thí sinh', 'N5', '100 / 180', [], '06/11/2026', [], [
            'name' => 'Kotora',
            'website' => 'https://kotora.edu.vn/',
            'logo_path' => $logoPath,
        ], ['family' => 'JLPT', 'label' => 'JLPT N5', 'band' => null]);

        $this->assertSame($logoPath, $mail->logoPath);
        $this->assertSame('Kotora', $mail->brandName);
    }

    /**
     * Resolve the site code for one URL.
     *
     * @param string $url
     *
     * @return string|null
     */
    private function siteCodeFor(string $url): ?string
    {
        $this->app->instance('request', Request::create($url));

        return (new CenterExamSiteService())->resolveRequestSiteCode();
    }

    /**
     * Render the result email body for one brand.
     *
     * @param string $brandName
     * @param string $brandWebsite
     *
     * @return string
     */
    private function renderMailBody(string $brandName, string $brandWebsite): string
    {
        return view('emails.jlpt_mock_test_result', [
            'studentName' => 'Thí sinh',
            'level' => 'N5',
            'totalScore' => '100 / 180',
            'sectionScores' => [],
            'date' => '06/11/2026',
            'logoPath' => null,
            'brandName' => $brandName,
            'brandWebsite' => $brandWebsite,
            'examFamily' => 'JLPT',
            'examLabel' => 'JLPT N5',
            'resultBand' => null,
        ])->render();
    }
}
