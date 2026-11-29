<?php

namespace Tests\Unit\Security;

use App\Constants\PlacementTestConstants;
use App\Controller\Admin\DangKyTinChiController as AdminDangKyTinChiController;
use App\Controller\Admin\ExamController as AdminExamController;
use App\Controller\Admin\ExamCourseController;
use App\Controller\Admin\ExamFinalController;
use App\Controller\Admin\ExamSessionController;
use App\Controller\Admin\GenericTableController;
use App\Controller\Admin\InviteController;
use App\Controller\Admin\KhaoSatController;
use App\Controller\Admin\LophocphanController as AdminLophocphanController;
use App\Controller\Admin\NotificationController as AdminNotificationController;
use App\Controller\Admin\ProgressController as AdminProgressController;
use App\Controller\Admin\QuizController as AdminQuizController;
use App\Controller\Admin\ThoiKhoaBieuController;
use App\Controller\Api\V1\AuthController;
use App\Controller\Api\V1\EngagementController;
use App\Controller\Api\V1\HocVienController;
use App\Controller\Api\V1\InfoController;
use App\Controller\Api\V1\RecommendationController;
use App\Controller\Auth\GvAuthController;
use App\Controller\Center\Admin\AdminCenterController;
use App\Controller\Center\Admin\AdminVanHanhController;
use App\Controller\Center\BaiTapVeNha\BaiTapVeNhaController;
use App\Controller\Center\BaiTapVeNha\GiangVienHomeWorkController;
use App\Controller\Center\BaiTapVeNha\SinhVienHomeWorkController;
use App\Controller\Center\BuoiHocTrucTuyenController;
use App\Controller\Center\CenterExportController;
use App\Controller\Center\CenterFrontendController;
use App\Controller\Center\CenterPaymentController;
use App\Controller\Center\DeThi\CenterDeThiController;
use App\Controller\Center\PhongHocController;
use App\Controller\Center\Quiz\QuizController;
use App\Controller\CTSV\AdQuanLySvController;
use App\Controller\CTSV\CommonController as CtsvCommonController;
use App\Controller\CTSV\DM_DiemRenLuyen_Controller;
use App\Controller\CTSV\DM_GiangVien_Controller;
use App\Controller\CTSV\DM_HocKy_Controller;
use App\Controller\CTSV\DM_LopHoc_Controller;
use App\Controller\CTSV\DM_MauTieuChi_Controller;
use App\Controller\CTSV\DM_SinhVien_Controller;
use App\Controller\GV\GvClassroomController;
use App\Controller\GV\TKBController as GvTkbController;
use App\Controller\GVCN\GVCNController as GvcnHomeroomController;
use App\Controller\GVCN\GVController as GvcnController;
use App\Controller\KhaoThi\LophocphanController as KhaoThiLophocphanController;
use App\Controller\Khoa\LophocphanController as KhoaLophocphanController;
use App\Controller\SV\CBLQuanLyController;
use App\Controller\SV\DangKyTinChiController as SvDangKyTinChiController;
use App\Controller\SV\DanhGiaController as SvDanhGiaController;
use App\Controller\SV\SvAuthController;
use App\Controller\SV\SvAvatarController;
use App\Controller\SV\SvBaiGiangController;
use App\Controller\SV\SvClassroomController;
use App\Controller\SV\SvExamController;
use App\Controller\SV\SvExamFinalController;
use App\Controller\SV\SvNotificationController;
use App\Controller\SV\SvPeerReviewController;
use App\Controller\SV\SvProgressController;
use App\Controller\SV\SvQuizController;
use App\Controller\SV\SvVodQuizController;
use App\Controller\SV\TKBController as SvTkbController;
use App\Controller\SV\XethocvuController as SvXethocvuController;
use App\Controller\TaiVu\HocphiController as TaiVuHocphiController;
use App\Controller\TCHC\CongVanLegacyController;
use App\Controller\TrungTam\CenterCourseController;
use App\Controller\TrungTam\CenterMentorController;
use App\Controller\TrungTam\CenterTaiLieuController;
use App\Handler\Admin\AdminExamHandler;
use App\Handler\Admin\AdminNotificationHandler;
use App\Handler\Admin\AdminQuizHandler;
use App\Handler\Admin\ExamCourseHandler;
use App\Handler\Admin\ExamFinalHandler;
use App\Handler\Admin\ExamSessionHandler;
use App\Handler\Admin\GenericTableHandler;
use App\Handler\Admin\InviteHandler;
use App\Handler\Admin\ProgressHandler;
use App\Handler\Center\Admin\AdminVanHanhHandler;
use App\Handler\Center\BaoCaoHandler;
use App\Handler\Center\CenterExportHandler;
use App\Handler\Center\CenterFrontendHandler;
use App\Handler\Center\ChuongTrinh\ChuongTrinhHandler;
use App\Handler\Center\GiangVien\GvCenterHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\NganHangCauHoi\NganHangCauHoiHandler;
use App\Handler\Center\Quiz\QuizHandler;
use App\Handler\SV\SvAuthHandler;
use App\Handler\SV\SvAvatarHandler;
use App\Handler\SV\SvBaiGiangHandler;
use App\Handler\SV\SvExamFinalHandler;
use App\Handler\SV\SvExamHandler;
use App\Handler\SV\SvNotificationHandler;
use App\Handler\SV\SvProgressHandler;
use App\Handler\SV\SvQuizHandler;
use App\Handler\TCHC\CongVanLegacyHandler;
use App\Http\ViewComposers\CenterPortalLiveSessionComposer;
use App\Helpers\VietnameseNameHelper;
use App\Repository\Center\AdminVanHanhEvaluationRepository;
use App\Repository\Center\AdminVanHanhLeaveAndMakeupRepository;
use App\Repository\Center\AdminVanHanhRepository;
use App\Repository\Center\BaoCaoAnalyticsRepository;
use App\Repository\Center\BaoCaoClassAndStudentHistoryRepository;
use App\Repository\Center\BaoCaoRepository;
use App\Repository\Center\BaoCaoTeacherAttendanceRepository;
use App\Repository\Center\CenterExportRepository;
use App\Repository\Center\CenterMentorAssignmentRepository;
use App\Repository\Center\CenterStudentRepository;
use App\Repository\Center\GvCenterQuestionBankRepository;
use App\Repository\Center\GvCenterRepository;
use App\Services\Center\AdminQuestionBankImportService;
use App\Services\Center\AdminQuestionGroupService;
use App\Services\Center\AdminVanHanhEvaluationService;
use App\Services\Center\AdminVanHanhLeaveAndMakeupService;
use App\Services\Center\AdminVanHanhVaoMuonService;
use App\Services\Center\BaoCaoStudentReportService;
use App\Services\Center\BaoCaoSurveyAndEnrollmentReportService;
use App\Services\Center\BaoCaoTeacherAttendanceReportService;
use App\Services\Center\BaoCaoTeacherReportService;
use App\Services\Center\CenterExamAttemptExecutionService;
use App\Services\Center\CenterExamAttemptStateService;
use App\Services\Center\CenterExamBankImportAndRandomService;
use App\Services\Center\CenterExamEditorInventoryService;
use App\Services\Center\CenterExamJlptResultService;
use App\Services\Center\CenterExamQuestionAuthoringService;
use App\Services\Center\CenterExamSchemaAndSectionService;
use App\Services\Center\CenterExamSessionAndExportService;
use App\Services\Center\CenterExamStructureAndScoringService;
use App\Services\Center\CenterExamStudentAccessService;
use App\Services\Center\CenterFrontendCatalogService;
use App\Services\Center\CenterFrontendProgramSessionService;
use App\Services\Center\CenterFrontendPublicPreviewService;
use App\Services\Center\CenterStudentService;
use App\Services\Center\GvCenterAttendanceAndHistoryService;
use App\Services\Center\GvCenterAttendanceScheduleService;
use App\Services\Center\GvCenterLeaveManagementService;
use App\Services\Center\GvCenterOnlineClassService;
use App\Services\Center\GvCenterQuestionBankService;
use App\Services\Center\GvCenterTeachingProgramService;
use App\Services\Center\GvCenterTimetableService;
use App\Services\Center\PlacementTestService;
use App\Services\Center\ProgramImportService;
use App\Services\Center\ProgramLearnAndDetailService;
use App\Services\Center\ProgramWizardService;
use App\Services\Center\QuizAttemptAndSubmissionService;
use App\Services\Center\QuizBankImportService;
use App\Services\Center\QuizMarkingService;
use Illuminate\Foundation\Vite;
use Mockery;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use SplFileInfo;
use Tests\TestCase;

class ArchitectureComplianceTest extends TestCase
{
    /**
     * Ensure obsolete fragmented directories have been unified.
     *
     * @return void
     */
    public function testObsoleteFragmentedDirectoriesDoNotExist(): void
    {
        $this->assertDirectoryDoesNotExist(app_path('Validator'));
        $this->assertDirectoryDoesNotExist(app_path('Controller/Handler'));
        $this->assertDirectoryDoesNotExist(app_path('Http/Controllers'));
        $this->assertFileExists(app_path('Validators/ExamSectionValidator.php'));
        $this->assertFileExists(app_path('Handler/Center/BaiGiang/BaiGiangHandler.php'));
        $this->assertFileExists(app_path('Handler/Center/BaiGiang/VideoStreamHandler.php'));
        $this->assertFileExists(app_path('Handler/Center/ChuongTrinh/ChuongTrinhHandler.php'));
        $this->assertFileExists(app_path('Handler/Center/DanhMuc/DanhMucHandler.php'));
        $this->assertFileExists(app_path('Controller/Center/CenterExportController.php'));
        $this->assertFileExists(app_path('Controller/TrungTam/CenterTaiLieuController.php'));
    }

    /**
     * Ensure forbidden Handler->Controller and Controller->Controller calls are eliminated.
     *
     * @return void
     */
    public function testForbiddenCrossControllerAndReverseHandlerCallsAreRemoved(): void
    {
        $dangKyHandler = file_get_contents(app_path('Handler/Admin/DangKyTinChiHandler.php'));
        $dangKyController = file_get_contents(app_path('Controller/Admin/DangKyTinChiController.php'));
        $homeController = file_get_contents(app_path('Controller/HomeController.php'));

        $this->assertIsString($dangKyHandler);
        $this->assertIsString($dangKyController);
        $this->assertIsString($homeController);

        $this->assertStringNotContainsString('CacheController', $dangKyHandler);
        $this->assertStringNotContainsString('CacheController', $dangKyController);
        $this->assertStringNotContainsString('CenterFrontendController', $homeController);
        $this->assertStringNotContainsString('new SharedHandler()', $homeController);
    }

    /**
     * Ensure extracted pure helpers and constants preserve exact behavior.
     *
     * @return void
     */
    public function testExtractedConstantsHelpersAndExportHandlerWorkCorrectly(): void
    {
        $this->assertSame(PlacementTestConstants::DEFAULT_IMAGE, PlacementTestService::DEFAULT_IMAGE);
        $this->assertSame(
            ['hodem' => 'Nguyễn Văn', 'ten' => 'An', 'full_name' => 'Nguyễn Văn An'],
            VietnameseNameHelper::parseFullName('  Nguyễn   Văn  An  ')
        );
        $this->assertSame(
            VietnameseNameHelper::parseFullName('An'),
            CenterStudentService::parseFullName('An')
        );

        $handler = new CenterExportHandler(
            Mockery::mock(CenterExportRepository::class),
            Mockery::mock(CenterMentorAssignmentRepository::class),
            Mockery::mock(CenterStudentRepository::class)
        );
        $this->assertSame("'=SUM(A1:A2)", $handler->sanitizeCsvCell('=SUM(A1:A2)'));
        $this->assertSame("'+cmd|' /C calc'!A0", $handler->sanitizeCsvCell("+cmd|' /C calc'!A0"));
        $this->assertSame('Nguyễn Văn An', $handler->sanitizeCsvCell('Nguyễn Văn An'));
        $this->assertInstanceOf(CenterExportController::class, new CenterExportController($handler));
    }

    /**
     * Ensure refactored classroom and VOD quiz controllers resolve cleanly via Handlers without direct Service calls.
     *
     * @return void
     */
    public function testClassroomAndVodQuizControllersResolveViaHandlers(): void
    {
        $controllers = [
            BuoiHocTrucTuyenController::class,
            PhongHocController::class,
            GvClassroomController::class,
            SvClassroomController::class,
            SvVodQuizController::class,
        ];

        foreach ($controllers as $controllerClass) {
            $this->assertInstanceOf($controllerClass, app($controllerClass));
        }

        foreach ([
            'Controller/Center/BuoiHocTrucTuyenController.php',
            'Controller/Center/PhongHocController.php',
            'Controller/GV/GvClassroomController.php',
            'Controller/SV/SvClassroomController.php',
            'Controller/SV/SvVodQuizController.php',
            'Controller/Api/V1/EngagementController.php',
            'Controller/Api/V1/HocVienController.php',
        ] as $relativePath) {
            $source = (string)file_get_contents(app_path($relativePath));
            $this->assertStringNotContainsString('use App\\Services\\', $source);
            $this->assertStringNotContainsString('DB::table(', $source);
        }

        $this->assertInstanceOf(EngagementController::class, app(EngagementController::class));
        $this->assertInstanceOf(HocVienController::class, app(HocVienController::class));
        $this->assertInstanceOf(CenterPortalLiveSessionComposer::class, app(CenterPortalLiveSessionComposer::class));

        $svMasterBlade = (string)file_get_contents(resource_path('views/trungtam/center_sv_master.blade.php'));
        $this->assertStringNotContainsString('DB::table(', $svMasterBlade);
    }

    /**
     * Ensure all API V1 and Center controllers and Blades have zero direct DB:: calls and resolve cleanly.
     *
     * @return void
     */
    public function testAllApiAndCenterControllersAndBladesHaveZeroDirectDbCalls(): void
    {
        $controllerViolations = [];

        foreach (['Controller/Api', 'Controller/Center', 'Controller/TrungTam'] as $relativeDir) {
            $dir = app_path($relativeDir);
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                if ('php' !== $file->getExtension()) {
                    continue;
                }

                $content = (string)file_get_contents($file->getPathname());

                if (str_contains($content, 'DB::')) {
                    $controllerViolations[] = str_replace(base_path() . '/', '', $file->getPathname());
                }
            }
        }

        $this->assertSame([], $controllerViolations, 'Direct DB:: calls found in API/Center controllers.');

        $bladeViolations = [];

        foreach (['views/trungtam', 'views/center'] as $relativeDir) {
            $dir = resource_path($relativeDir);
            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));

            /** @var SplFileInfo $file */
            foreach ($iterator as $file) {
                if (!str_ends_with($file->getFilename(), '.blade.php')) {
                    continue;
                }

                $content = (string)file_get_contents($file->getPathname());

                if (str_contains($content, 'DB::')) {
                    $bladeViolations[] = str_replace(base_path() . '/', '', $file->getPathname());
                }
            }
        }

        $this->assertSame([], $bladeViolations, 'Direct DB:: calls found in Center Blade templates.');

        $this->assertTrue(class_exists(KhaoSatController::class));

        foreach ([
            InfoController::class,
            AuthController::class,
            RecommendationController::class,
            CenterMentorController::class,
            CenterTaiLieuController::class,
            AdminCenterController::class,
            AdminVanHanhController::class,
            CenterPaymentController::class,
            CenterFrontendController::class,
            CenterCourseController::class,
            QuizController::class,
            CenterDeThiController::class,
            SinhVienHomeWorkController::class,
            BaiTapVeNhaController::class,
            GiangVienHomeWorkController::class,
        ] as $controllerClass) {
            $this->assertInstanceOf($controllerClass, app($controllerClass));
        }
    }

    /**
     * Ensure R2 extracted monolith repositories, services, and parent classes resolve cleanly.
     *
     * @return void
     */
    public function testExtractedR2RepositoriesAndServicesResolveCleanly(): void
    {
        foreach ([
            GvCenterQuestionBankRepository::class,
            GvCenterRepository::class,
            BaoCaoTeacherAttendanceRepository::class,
            BaoCaoAnalyticsRepository::class,
            BaoCaoClassAndStudentHistoryRepository::class,
            BaoCaoRepository::class,
            AdminVanHanhEvaluationRepository::class,
            AdminVanHanhLeaveAndMakeupRepository::class,
            AdminVanHanhRepository::class,
            AdminVanHanhVaoMuonService::class,
            AdminVanHanhEvaluationService::class,
            AdminVanHanhLeaveAndMakeupService::class,
            AdminVanHanhHandler::class,
            AdminQuestionBankImportService::class,
            AdminQuestionGroupService::class,
            NganHangCauHoiHandler::class,
            GvCenterQuestionBankService::class,
            GvCenterAttendanceScheduleService::class,
            GvCenterOnlineClassService::class,
            GvCenterTimetableService::class,
            GvCenterLeaveManagementService::class,
            GvCenterAttendanceAndHistoryService::class,
            GvCenterTeachingProgramService::class,
            GvCenterHandler::class,
            CenterExamEditorInventoryService::class,
            CenterExamAttemptStateService::class,
            CenterExamJlptResultService::class,
            CenterExamSessionAndExportService::class,
            CenterExamStudentAccessService::class,
            CenterExamSchemaAndSectionService::class,
            CenterExamStructureAndScoringService::class,
            CenterExamQuestionAuthoringService::class,
            CenterExamBankImportAndRandomService::class,
            CenterExamAttemptExecutionService::class,
            KiemTraCuoiHocPhanHandler::class,
            ProgramImportService::class,
            ProgramWizardService::class,
            ProgramLearnAndDetailService::class,
            ChuongTrinhHandler::class,
            CenterFrontendCatalogService::class,
            CenterFrontendProgramSessionService::class,
            CenterFrontendPublicPreviewService::class,
            CenterFrontendHandler::class,
            QuizAttemptAndSubmissionService::class,
            QuizMarkingService::class,
            QuizBankImportService::class,
            QuizHandler::class,
            BaoCaoTeacherAttendanceReportService::class,
            BaoCaoSurveyAndEnrollmentReportService::class,
            BaoCaoTeacherReportService::class,
            BaoCaoStudentReportService::class,
            BaoCaoHandler::class,
        ] as $className) {
            $this->assertInstanceOf($className, app($className));
        }

        $this->assertInstanceOf(GvCenterRepository::class, new GvCenterRepository());
    }

    /**
     * Ensure Deptrac has zero skip_violations, legacy DRL controllers resolve via Handlers, and no Copy blades exist.
     *
     * @return void
     */
    public function testDeptracHasZeroSkipViolationsAndNoCopyBladeArtifactsExist(): void
    {
        $depfile = (string)file_get_contents(base_path('tools/depfile.yaml'));
        $this->assertStringNotContainsString('skip_violations', $depfile);

        foreach ([
            CtsvCommonController::class,
            DM_DiemRenLuyen_Controller::class,
            DM_GiangVien_Controller::class,
            DM_HocKy_Controller::class,
            DM_LopHoc_Controller::class,
            DM_MauTieuChi_Controller::class,
            DM_SinhVien_Controller::class,
            GvcnController::class,
            CBLQuanLyController::class,
            SvDanhGiaController::class,
        ] as $controllerClass) {
            $this->assertInstanceOf($controllerClass, app($controllerClass));
        }

        $copyBlades = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(resource_path('views')));

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if ($file->isFile() && str_contains($file->getFilename(), '- Copy')) {
                $copyBlades[] = str_replace(base_path() . '/', '', $file->getPathname());
            }
        }

        $this->assertSame([], $copyBlades, 'Stray "- Copy" Blade artifacts found in resources/views.');

        $oversizedPhpFiles = [];
        $appIterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path()));

        /** @var SplFileInfo $phpFile */
        foreach ($appIterator as $phpFile) {
            if (!$phpFile->isFile() || 'php' !== $phpFile->getExtension()) {
                continue;
            }

            $lineCount = count(file($phpFile->getPathname()) ?: []);

            if ($lineCount > 3000) {
                $oversizedPhpFiles[] = sprintf('%s (%dL)', str_replace(base_path() . '/', '', $phpFile->getPathname()), $lineCount);
            }
        }

        $this->assertSame([], $oversizedPhpFiles, 'Backend PHP monolith files exceeding 3,000 lines found under app/.');
    }

    /**
     * Ensure zero controllers across the entire app/Controller tree call DB:: directly and all R4a classes resolve via DI.
     *
     * @return void
     */
    public function testAllControllersRepoWideHaveZeroDirectDbCallsAndResolveCleanly(): void
    {
        $controllerViolations = [];
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(app_path('Controller')));

        /** @var SplFileInfo $file */
        foreach ($iterator as $file) {
            if (!$file->isFile() || 'php' !== $file->getExtension()) {
                continue;
            }

            $content = (string)file_get_contents($file->getPathname());

            if (str_contains($content, 'DB::')) {
                $controllerViolations[] = str_replace(base_path() . '/', '', $file->getPathname());
            }
        }

        $this->assertSame([], $controllerViolations, 'Direct DB:: calls found in app/Controller/.');

        foreach ([
            CongVanLegacyHandler::class,
            SvAvatarHandler::class,
            SvNotificationHandler::class,
            SvProgressHandler::class,
            GenericTableHandler::class,
            AdminNotificationHandler::class,
            InviteHandler::class,
            SvAuthHandler::class,
            SvBaiGiangHandler::class,
            SvQuizHandler::class,
            AdminQuizHandler::class,
            ExamCourseHandler::class,
            ExamSessionHandler::class,
            SvExamFinalHandler::class,
            SvExamHandler::class,
            AdminExamHandler::class,
            ProgressHandler::class,
            ExamFinalHandler::class,
            SvXethocvuController::class,
            SvDangKyTinChiController::class,
            GvcnHomeroomController::class,
            KhaoSatController::class,
            GvAuthController::class,
            SvTkbController::class,
            ThoiKhoaBieuController::class,
            SvPeerReviewController::class,
            KhaoThiLophocphanController::class,
            AdQuanLySvController::class,
            AdminDangKyTinChiController::class,
            TaiVuHocphiController::class,
            AdminLophocphanController::class,
            CongVanLegacyController::class,
            SvAvatarController::class,
            GvTkbController::class,
            SvNotificationController::class,
            SvProgressController::class,
            GenericTableController::class,
            AdminNotificationController::class,
            InviteController::class,
            SvAuthController::class,
            SvBaiGiangController::class,
            SvQuizController::class,
            AdminQuizController::class,
            KhoaLophocphanController::class,
            ExamCourseController::class,
            ExamSessionController::class,
            SvExamFinalController::class,
            SvExamController::class,
            AdminExamController::class,
            AdminProgressController::class,
            ExamFinalController::class,
        ] as $className) {
            $this->assertInstanceOf($className, app($className));
        }
    }

    /**
     * Ensure Vite build config, manifest, compiled assets, DRL Blades, and root .htaccess rewrite are intact.
     *
     * @return void
     */
    public function testViteBuildManifestAndProductionAssetRewriteAreIntact(): void
    {
        $this->assertFileExists(base_path('vite.config.js'));
        $this->assertFileDoesNotExist(base_path('webpack.mix.js'));

        $manifestPath = public_path('build/manifest.json');
        $this->assertFileExists($manifestPath);

        $manifest = json_decode((string)file_get_contents($manifestPath), true);
        $this->assertIsArray($manifest);

        foreach (['resources/drl/app.js', 'resources/drl/app.less'] as $entry) {
            $this->assertArrayHasKey($entry, $manifest);
            $this->assertFileExists(public_path('build/' . $manifest[$entry]['file']));
        }

        $viteHtml = app(Vite::class)(['resources/drl/app.less', 'resources/drl/app.js'])->toHtml();
        $this->assertStringContainsString('<link rel="stylesheet"', $viteHtml);
        $this->assertStringContainsString('<script type="module"', $viteHtml);

        $htaccess = (string)file_get_contents(base_path('.htaccess'));
        $this->assertStringContainsString('RewriteRule ^(css|js|images|audio|storage|build)/(.*)$ public/$1/$2 [L]', $htaccess);

        foreach (['views/sv/index.blade.php', 'views/gv/index.blade.php'] as $blade) {
            $content = (string)file_get_contents(resource_path($blade));
            $this->assertStringContainsString("@vite(['resources/drl/app.less'])", $content);
            $this->assertStringContainsString("@vite(['resources/drl/app.js'])", $content);
            $this->assertStringNotContainsString('/public/js/manifest.js', $content);
            $this->assertStringNotContainsString('/public/js/vendor.js', $content);
        }
    }
}
