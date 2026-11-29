<?php

namespace Tests\Unit\Support;

use App\Controller\Auth\ADLoginController;
use App\Handler\Admin\DashboardHandler;
use App\Handler\Api\HocVienApiHandler;
use App\Handler\Center\CenterOnlineSessionLifecycleHandler;
use App\Handler\Center\HocVien\PlacementTestPublicHandler;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\KiemTraCuoiHocPhanHandler;
use App\Handler\Center\KiemTraCuoiHocPhan\RandomExamHandler;
use App\Repository\Api\HocVienApiExtraRepository;
use App\Repository\Center\GvCenterQuestionBankRepository;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\ZoomWebhookRepository;
use App\Services\Center\CenterAutoNotificationService;
use App\Services\Center\CenterExamAttemptExecutionService;
use App\Services\Center\CenterExamAttemptStateService;
use App\Services\Center\CenterExamBankImportAndRandomService;
use App\Services\Center\CenterExamEditorInventoryService;
use App\Services\Center\CenterExamJlptResultService;
use App\Services\Center\CenterExamLanguageFrameworkService;
use App\Services\Center\CenterExamQuestionAuthoringService;
use App\Services\Center\CenterExamSchemaAndSectionService;
use App\Services\Center\CenterExamSectionRulesService;
use App\Services\Center\CenterExamSessionAndExportService;
use App\Services\Center\CenterExamStructureAndScoringService;
use App\Services\Center\CenterExamStudentAccessService;
use App\Services\Center\CenterStudentEventNotificationService;
use App\Services\Center\JftExamService;
use App\Services\Center\ProgramContentSnapshotService;
use App\Services\Center\ZoomYouTubeLivestreamService;
use App\Services\ZoomService;
use App\Validators\Request\CenterProgramContentSnapshotValidator;
use ReflectionProperty;
use Tests\TestCase;

class Laravel12ContainerOptionalDiTest extends TestCase
{
    /**
     * Verify Laravel 12 container resolves nullable optional service dependencies.
     *
     * @return void
     */
    public function testContainerResolvesNullableOptionalServiceDependencies(): void
    {
        $cases = [
            [ADLoginController::class, 'dashboardHandler', DashboardHandler::class],
            [GvCenterRepository::class, 'questionBankRepository', GvCenterQuestionBankRepository::class],
            [HocVienApiHandler::class, 'extraRepository', HocVienApiExtraRepository::class],
            [CenterOnlineSessionLifecycleHandler::class, 'livestreamService', ZoomYouTubeLivestreamService::class],
            [PlacementTestPublicHandler::class, 'publicExamHandler', PublicExamHandler::class],
            [PublicExamHandler::class, 'jftExamService', JftExamService::class],
            [KiemTraCuoiHocPhanHandler::class, 'programContentSnapshotService', ProgramContentSnapshotService::class],
            [KiemTraCuoiHocPhanHandler::class, 'programContentSnapshotValidator', CenterProgramContentSnapshotValidator::class],
            [KiemTraCuoiHocPhanHandler::class, 'jftExamService', JftExamService::class],
            [KiemTraCuoiHocPhanHandler::class, 'autoNotificationService', CenterAutoNotificationService::class],
            [KiemTraCuoiHocPhanHandler::class, 'studentEventNotificationService', CenterStudentEventNotificationService::class],
            [KiemTraCuoiHocPhanHandler::class, 'languageFrameworkService', CenterExamLanguageFrameworkService::class],
            [KiemTraCuoiHocPhanHandler::class, 'sectionRulesService', CenterExamSectionRulesService::class],
            [KiemTraCuoiHocPhanHandler::class, 'editorInventoryService', CenterExamEditorInventoryService::class],
            [KiemTraCuoiHocPhanHandler::class, 'attemptStateService', CenterExamAttemptStateService::class],
            [KiemTraCuoiHocPhanHandler::class, 'jlptResultService', CenterExamJlptResultService::class],
            [KiemTraCuoiHocPhanHandler::class, 'sessionAndExportService', CenterExamSessionAndExportService::class],
            [KiemTraCuoiHocPhanHandler::class, 'studentAccessService', CenterExamStudentAccessService::class],
            [KiemTraCuoiHocPhanHandler::class, 'schemaAndSectionService', CenterExamSchemaAndSectionService::class],
            [KiemTraCuoiHocPhanHandler::class, 'structureAndScoringService', CenterExamStructureAndScoringService::class],
            [KiemTraCuoiHocPhanHandler::class, 'questionAuthoringService', CenterExamQuestionAuthoringService::class],
            [KiemTraCuoiHocPhanHandler::class, 'bankImportAndRandomService', CenterExamBankImportAndRandomService::class],
            [KiemTraCuoiHocPhanHandler::class, 'attemptExecutionService', CenterExamAttemptExecutionService::class],
            [RandomExamHandler::class, 'jftExamService', JftExamService::class],
            [ZoomService::class, 'zoomWebhookRepository', ZoomWebhookRepository::class],
        ];

        foreach ($cases as [$ownerClass, $propertyName, $expectedClass]) {
            $instance = app($ownerClass);
            $property = new ReflectionProperty($ownerClass, $propertyName);
            $value = $property->getValue($instance);

            $this->assertInstanceOf(
                $expectedClass,
                $value,
                sprintf('%s::$%s must be resolved by the container on Laravel 12.', $ownerClass, $propertyName)
            );
        }
    }
}
