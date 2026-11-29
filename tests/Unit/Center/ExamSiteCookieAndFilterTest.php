<?php

namespace Tests\Unit\Center;

use App\Http\Middleware\DetectCenterDomain;
use App\Repository\Center\BaoCaoAnalyticsRepository;
use Illuminate\Support\Facades\DB;
use ReflectionMethod;
use Tests\TestCase;

class ExamSiteCookieAndFilterTest extends TestCase
{
    private const DOMAIN_MAP = [
        'center.ig-sol.com' => 'center',
        'thithu.edura.edu.vn' => 'exam',
        'kotora.edu.vn' => 'center',
        'dev.kotora.edu.vn' => 'center',
        'thithu.kotora.edu.vn' => 'exam',
    ];

    /**
     * Keep the exam session cookie off a parent site served by this app.
     *
     * @return void
     */
    public function testExamUnderServedSiteUsesHostOnlyCookie(): void
    {
        $this->assertNull($this->cookieDomain('thithu.kotora.edu.vn', 'exam'));
    }

    /**
     * Leave cookie domains of the other sites unchanged.
     *
     * @return void
     */
    public function testOtherHostsKeepTheirCookieDomain(): void
    {
        $this->assertSame('.edura.edu.vn', $this->cookieDomain('thithu.edura.edu.vn', 'exam'));
        $this->assertSame('.kotora.edu.vn', $this->cookieDomain('dev.kotora.edu.vn', 'center'));
        $this->assertSame('.ig-sol.com', $this->cookieDomain('center.ig-sol.com', 'center'));
        $this->assertNull($this->cookieDomain('kotora.edu.vn', 'center'));
    }

    /**
     * Count attempts without a site as Edura on the dashboard.
     *
     * @return void
     */
    public function testDashboardSiteFilterTreatsNullAsEdura(): void
    {
        $this->assertMatchesRegularExpression('/site_code.{0,2} is null/', $this->dashboardSql('edura'));
        $this->assertStringNotContainsString('is null', $this->dashboardSql('kotora'));
        $this->assertStringNotContainsString('site_code', $this->dashboardSql(''));
    }

    /**
     * Resolve the session cookie domain for one host.
     *
     * @param string $host
     * @param string $siteType
     *
     * @return string|null
     */
    private function cookieDomain(string $host, string $siteType): ?string
    {
        config(['session.domain' => 'unset']);
        (new ReflectionMethod(DetectCenterDomain::class, 'configureSessionCookieDomain'))
            ->invoke(new DetectCenterDomain(), $host, $siteType, self::DOMAIN_MAP);

        return config('session.domain');
    }

    /**
     * Build the dashboard attempt query SQL for one site.
     *
     * @param string $siteCode
     *
     * @return string
     */
    private function dashboardSql(string $siteCode): string
    {
        $query = DB::table('table_center_exam_attempt AS a');
        (new ReflectionMethod(BaoCaoAnalyticsRepository::class, 'applyMockExamSiteFilter'))
            ->invoke(app(BaoCaoAnalyticsRepository::class), $query, $siteCode);

        return $query->toSql();
    }
}
