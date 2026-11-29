<?php

namespace Tests\Unit\Center;

use App\Constants\CenterDeviceConstants;
use App\Services\Center\CenterDeviceDetectionService;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class CenterDeviceDetectionServiceTest extends TestCase
{
    /**
     * Provide real user agents with the expected device, OS and browser.
     *
     * @return array
     */
    public static function userAgents(): array
    {
        return [
            'iPhone Safari' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Mobile/15E148 Safari/604.1', 'mobile', 'iOS', 'Safari'],
            'iPhone Chrome' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/126.0.6478.54 Mobile/15E148 Safari/604.1', 'mobile', 'iOS', 'Chrome'],
            'iPhone Zalo' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 17_4_1 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 Zalo iOS/546 ZaloTheme/light ZaloLanguage/vn', 'mobile', 'iOS', 'Zalo'],
            'iPhone Messenger' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 17_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148 [FBAN/MessengerForiOS;FBAV/464.0.0.48.109;FBBV/612345678]', 'mobile', 'iOS', 'Messenger'],
            'iPhone unknown app' => ['Mozilla/5.0 (iPhone; CPU iPhone OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Mobile/15E148', 'mobile', 'iOS', 'Ứng dụng khác'],
            'iPad Safari' => ['Mozilla/5.0 (iPad; CPU OS 16_6 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/16.6 Mobile/15E148 Safari/604.1', 'tablet', 'iOS', 'Safari'],
            'Android Chrome' => ['Mozilla/5.0 (Linux; Android 10; K) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Mobile Safari/537.36', 'mobile', 'Android', 'Chrome'],
            'Android Zalo' => ['Mozilla/5.0 (Linux; Android 13; SM-A536E Build/TP1A.220624.014; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/125.0.6422.165 Mobile Safari/537.36 Zalo android/12100636 ZaloTheme/light ZaloLanguage/vi', 'mobile', 'Android', 'Zalo'],
            'Android Facebook' => ['Mozilla/5.0 (Linux; Android 14; 23021RAA2Y Build/UKQ1.230804.001; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/125.0.6422.165 Mobile Safari/537.36 [FB_IAB/FB4A;FBAV/468.0.0.55.105;]', 'mobile', 'Android', 'Facebook'],
            'Android Messenger' => ['Mozilla/5.0 (Linux; Android 14; SM-S918B Build/UP1A.231005.007; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/125.0.6422.165 Mobile Safari/537.36 [FB_IAB/Orca-Android;FBAV/460.0.0.48.109;]', 'mobile', 'Android', 'Messenger'],
            'Android TikTok' => ['Mozilla/5.0 (Linux; Android 12; SM-G991B Build/SP1A.210812.016; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/120.0.6099.230 Mobile Safari/537.36 trill_340401 JsSdk/1.0 NetType/WIFI AppName/trill ByteLocale/vi', 'mobile', 'Android', 'TikTok'],
            'Android unknown app' => ['Mozilla/5.0 (Linux; Android 11; RMX2001 Build/RP1A.200720.011; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/119.0.0.0 Mobile Safari/537.36', 'mobile', 'Android', 'Ứng dụng khác'],
            'Android Samsung Internet' => ['Mozilla/5.0 (Linux; Android 14; SAMSUNG SM-S918B) AppleWebKit/537.36 (KHTML, like Gecko) SamsungBrowser/25.0 Chrome/121.0.0.0 Mobile Safari/537.36', 'mobile', 'Android', 'Samsung Internet'],
            'Android tablet' => ['Mozilla/5.0 (Linux; Android 13; SM-X200) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'tablet', 'Android', 'Chrome'],
            'Windows Chrome' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'desktop', 'Windows', 'Chrome'],
            'Windows Edge' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36 Edg/126.0.2592.68', 'desktop', 'Windows', 'Edge'],
            'Windows Coc Coc' => ['Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) coc_coc_browser/123.0.288 Chrome/117.0.5938.288 Safari/537.36', 'desktop', 'Windows', 'Cốc Cốc'],
            'Mac Safari' => ['Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/17.5 Safari/605.1.15', 'desktop', 'macOS', 'Safari'],
            'Mac Firefox' => ['Mozilla/5.0 (Macintosh; Intel Mac OS X 14.5; rv:127.0) Gecko/20100101 Firefox/127.0', 'desktop', 'macOS', 'Firefox'],
            'ChromeOS' => ['Mozilla/5.0 (X11; CrOS x86_64 14541.0.0) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'desktop', 'ChromeOS', 'Chrome'],
            'Linux Chrome' => ['Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/126.0.0.0 Safari/537.36', 'desktop', 'Linux', 'Chrome'],
            'Command line client' => ['curl/8.4.0', 'desktop', 'Khác', 'Khác'],
        ];
    }

    /**
     * Detect device, OS and browser for common Vietnamese traffic sources.
     *
     * @param string $userAgent
     * @param string $deviceType
     * @param string $osName
     * @param string $browserName
     *
     * @return void
     */
    #[DataProvider('userAgents')]
    public function testDetectsDeviceOsAndBrowser(string $userAgent, string $deviceType, string $osName, string $browserName): void
    {
        $device = (new CenterDeviceDetectionService())->detect($userAgent);

        $this->assertSame($deviceType, $device[CenterDeviceConstants::DEVICE_TYPE]);
        $this->assertSame($osName, $device[CenterDeviceConstants::OS_NAME]);
        $this->assertSame($browserName, $device[CenterDeviceConstants::BROWSER_NAME]);
        $this->assertSame($userAgent, $device[CenterDeviceConstants::USER_AGENT]);
    }

    /**
     * Skip detection when the request has no user agent.
     *
     * @return void
     */
    public function testEmptyUserAgentReturnsNoDeviceData(): void
    {
        $service = new CenterDeviceDetectionService();

        $this->assertSame([], $service->detect(null));
        $this->assertSame([], $service->detect('   '));
    }

    /**
     * Keep stored user agents within the column length.
     *
     * @return void
     */
    public function testLongUserAgentIsTruncated(): void
    {
        $device = (new CenterDeviceDetectionService())->detect('Mozilla/5.0 (Windows NT 10.0) ' . str_repeat('x', 900));

        $this->assertSame(CenterDeviceConstants::USER_AGENT_MAX_LENGTH, mb_strlen($device[CenterDeviceConstants::USER_AGENT]));
    }

    /**
     * Build table summaries only for attempts with a recorded device.
     *
     * @return void
     */
    public function testSummaryAndLabels(): void
    {
        $service = new CenterDeviceDetectionService();

        $this->assertSame('Điện thoại · iOS · Zalo', $service->summary((object)['device_type' => 'mobile', 'os_name' => 'iOS', 'browser_name' => 'Zalo']));
        $this->assertSame('', $service->summary((object)['device_type' => null, 'os_name' => null, 'browser_name' => null]));
        $this->assertSame('Máy tính', $service->deviceLabel('desktop'));
        $this->assertSame('Chưa ghi nhận', $service->deviceLabel(''));
    }
}
