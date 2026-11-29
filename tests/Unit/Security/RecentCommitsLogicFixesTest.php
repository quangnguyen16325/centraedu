<?php

namespace Tests\Unit\Security;

use App\Constants\CenterNotificationSettingConstants;
use App\Handler\Api\QuizHomeworkApiHandler;
use App\Handler\Center\BaiTapVeNha\HomeworkAssignmentPreviewHandler;
use App\Handler\Center\BaiTapVeNha\SinhVienHomeWorkHandler;
use App\Repository\Center\CenterStudentEventNotificationRepository;
use App\Repository\Center\TaiLieuRepository;
use App\Services\Api\HocVienAssetService;
use App\Services\Api\ProfileAvatarService;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterOfficePreviewService;
use App\Services\Center\CenterStudentEventNotificationService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Mockery;
use ReflectionClass;
use ReflectionMethod;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;
use ZipArchive;

class RecentCommitsLogicFixesTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testUnpublishedHomeworkScoreRemainsHiddenInWebAndMobileApi(): void
    {
        $hydrate = new ReflectionMethod(SinhVienHomeWorkHandler::class, 'hydrateStudentHomeworkState');
        $hydrate->setAccessible(true);

        $hwHandler = (new ReflectionClass(SinhVienHomeWorkHandler::class))->newInstanceWithoutConstructor();
        $item = (object)[
            'id' => 10,
            'loai_bai_tap' => 'quiz',
            'total_score' => 100,
            'ti_le_dat' => 50,
            'max_attempts' => 2,
            'my_sub_id' => 55,
            'my_is_result_published' => 0,
            'my_grading_status' => 'pending_manual',
            'my_submit_status' => 'pending_manual',
            'my_auto_score' => 75,
            'my_final_score' => null,
            'my_diem' => null,
            'my_nhan_xet' => 'Internal draft note',
            'my_attempt_count' => 1,
        ];

        $hydrated = $hydrate->invoke($hwHandler, $item);

        $this->assertFalse($hydrated->my_result_visible);
        $this->assertNull($hydrated->my_visible_score);
        $this->assertNull($hydrated->my_visible_comment);
        $this->assertTrue($hydrated->my_waiting_result);

        $resolveStatus = new ReflectionMethod(QuizHomeworkApiHandler::class, 'resolveHwStatus');
        $resolveStatus->setAccessible(true);
        $quizApiHandler = (new ReflectionClass(QuizHomeworkApiHandler::class))->newInstanceWithoutConstructor();
        $this->assertSame('submitted', $resolveStatus->invoke($quizApiHandler, $hydrated));

        $publishedItem = clone $item;
        $publishedItem->my_is_result_published = 1;
        $publishedItem->my_final_score = 88;
        $publishedHydrated = $hydrate->invoke($hwHandler, $publishedItem);
        $this->assertTrue($publishedHydrated->my_result_visible);
        $this->assertSame(88, $publishedHydrated->my_visible_score);
        $this->assertSame('graded', $resolveStatus->invoke($quizApiHandler, $publishedHydrated));
    }

    public function testOfficePreviewRejectsZipTraversalAndCleansHiddenDotfiles(): void
    {
        $service = new CenterOfficePreviewService(Mockery::mock(TaiLieuRepository::class), '/missing/soffice');

        $zipPath = tempnam(sys_get_temp_dir(), 'docx-trav-') . '.docx';
        $zip = new ZipArchive();
        $zip->open($zipPath, ZipArchive::CREATE);
        $zip->addFromString('word/document.xml', '<w:document/>');
        $zip->addFromString('../evil.txt', 'boom');
        $zip->close();

        $validate = new ReflectionMethod(CenterOfficePreviewService::class, 'validateReadOnlyDocx');
        $validate->setAccessible(true);

        try {
            $validate->invoke($service, $zipPath);
            $this->fail('Expected path traversal entry in DOCX zip to be rejected.');
        } catch (HttpException $e) {
            $this->assertSame(422, $e->getStatusCode());
        } finally {
            @unlink($zipPath);
        }

        $tmpDir = sys_get_temp_dir() . '/office-clean-test-' . uniqid();
        mkdir($tmpDir . '/.config/libreoffice', 0700, true);
        file_put_contents($tmpDir . '/.config/libreoffice/.lock', 'x');
        file_put_contents($tmpDir . '/visible.txt', 'y');

        $removeDir = new ReflectionMethod(CenterOfficePreviewService::class, 'removeDirectory');
        $removeDir->setAccessible(true);
        $removeDir->invoke($service, $tmpDir);

        $this->assertDirectoryDoesNotExist($tmpDir);
    }

    public function testExtensionFallbackHandlesExtensionlessFileName(): void
    {
        $resolveExt = new ReflectionMethod(HomeworkAssignmentPreviewHandler::class, 'resolveExtension');
        $resolveExt->setAccessible(true);
        $previewHandler = (new ReflectionClass(HomeworkAssignmentPreviewHandler::class))->newInstanceWithoutConstructor();

        $file = (object)[
            'file_name' => 'Bai tap tuan 1',
            'file_path' => 'homework/2026/sample-doc.docx',
        ];
        $this->assertSame('docx', $resolveExt->invoke($previewHandler, $file));

        $resolveName = new ReflectionMethod(HocVienAssetService::class, 'resolveFileName');
        $resolveName->setAccessible(true);
        $assetService = (new ReflectionClass(HocVienAssetService::class))->newInstanceWithoutConstructor();
        $this->assertSame(
            'Bai tap tuan 1.pdf',
            $resolveName->invoke($assetService, (object)['file_name' => 'Bai tap tuan 1', 'file_path' => 'docs/tuan1.pdf'], null)
        );
    }

    public function testStudentEventNotificationsSupportEmailOnlyModeWithoutDuplicateSpam(): void
    {
        Cache::flush();

        $repo = Mockery::mock(CenterStudentEventNotificationRepository::class);
        $auto = Mockery::mock(CenterAutoNotificationService::class);

        $auto->shouldReceive('getSetting')
            ->with(CenterNotificationSettingConstants::EVENT_CLASS_REMINDER, CenterNotificationSettingConstants::RECIPIENT_STUDENT)
            ->andReturn(['in_app' => false, 'email' => true, 'email_template_id' => 1]);

        $session = (object)[
            'center_lhp_id' => 77,
            'ten_lop' => 'N4-Evening',
            'ngay_hoc' => now()->toDateString(),
            'gio_bat_dau' => '19:00:00',
            'gio_ket_thuc' => '21:00:00',
        ];
        $repo->shouldReceive('getSessionsStartingBetween')->twice()->andReturn(new Collection([$session]));
        $repo->shouldReceive('getActiveClassStudents')->with(77)->twice()->andReturn(new Collection([(object)['masv' => 'SV001']]));
        $repo->shouldReceive('studentNotificationExists')->andReturn(false);

        $auto->shouldReceive('notifyStudent')->once();

        $service = new CenterStudentEventNotificationService($repo, $auto);

        $this->assertSame(1, $service->sendClassReminders());
        $this->assertSame(0, $service->sendClassReminders());
    }

    public function testProfileAvatarDeletesReplacedR2ObjectAndMojibakeIsClean(): void
    {
        Storage::fake('r2');
        config()->set('filesystems.disks.r2.driver', 's3');
        config()->set('filesystems.disks.r2.url', 'https://cdn.kotora.edu.vn');

        Storage::disk('r2')->put('avatars/profile/old-uuid.png', 'old-bytes');
        Storage::disk('r2')->put('other/protected.png', 'keep');

        $service = new ProfileAvatarService();
        $service->deleteByUrl('https://cdn.kotora.edu.vn/avatars/profile/old-uuid.png');
        $service->deleteByUrl('https://cdn.kotora.edu.vn/other/protected.png');
        $service->deleteByUrl('https://evil.example.com/avatars/profile/old-uuid.png');

        $this->assertFalse(Storage::disk('r2')->exists('avatars/profile/old-uuid.png'));
        $this->assertTrue(Storage::disk('r2')->exists('other/protected.png'));

        $gvSource = file_get_contents(app_path('Controller/Api/V1/GiangVienController.php'));
        $this->assertIsString($gvSource);
        $this->assertStringNotContainsString('KhÃ´ng', $gvSource);
        $this->assertStringContainsString('Không tìm thấy lớp hoặc không có quyền', $gvSource);
    }
}
