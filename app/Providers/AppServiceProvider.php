<?php

namespace App\Providers;

use App\Handler\Admin\DashboardHandler;
use App\Handler\Center\HocVien\PublicExamHandler;
use App\Http\ViewComposers\CenterAdminMasterComposer;
use App\Http\ViewComposers\CenterAdminSidebarComposer;
use App\Http\ViewComposers\CenterFrontendComposer;
use App\Http\ViewComposers\AcademicYearComposer;
use App\Http\ViewComposers\CenterPortalLiveSessionComposer;
use App\Http\ViewComposers\CenterSystemPopupComposer;
use App\Http\ViewComposers\QuestionBankModalComposer;
use App\Repository\Api\HocVienApiExtraRepository;
use App\Repository\Center\GvCenterQuestionBankRepository;
use App\Repository\Center\ZoomWebhookRepository;
use App\Routing\StaticAssetUrlGenerator;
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
use App\Validators\Request\CenterProgramContentSnapshotValidator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO']) {
            URL::forceScheme('https');
        }

        View::composer('center.frontend_master', CenterFrontendComposer::class);
        View::composer('trungtam.center_admin_master', [
            CenterAdminMasterComposer::class,
            CenterAdminSidebarComposer::class,
        ]);
        View::composer([
            'trungtam.center_gv_master',
            'trungtam.center_sv_master',
        ], CenterPortalLiveSessionComposer::class);
        View::composer([
            'trungtam.center_admin_master',
            'trungtam.center_gv_master',
            'trungtam.center_sv_master',
        ], CenterSystemPopupComposer::class);
        View::composer('admincp.ad_master', AcademicYearComposer::class);
        View::composer('gv.master', AcademicYearComposer::class);
        View::composer('sv.sv_master', AcademicYearComposer::class);
        View::composer('trungtam.partials.question_modal', QuestionBankModalComposer::class);
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton('url', function ($app) {
            $routes = $app['router']->getRoutes();
            $app->instance('routes', $routes);

            return new StaticAssetUrlGenerator(
                $routes,
                $app->rebinding('request', static function ($app, $request): void {
                    $app['url']->setRequest($request);
                }),
                $app['config']['app.asset_url']
            );
        });

        // ============================================================================
        // REFACTORED REPOSITORIES (Clean Architecture)
        // ============================================================================

        // Teacher Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\TeacherRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\TeacherRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\TeacherManagementRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\TeacherManagementRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\TeacherRoleRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\TeacherRoleRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\DepartmentRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\DepartmentRepository::class
        );

        // Attendance Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\AttendanceRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\AttendanceRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\AttendanceStatisticsRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\AttendanceStatisticsRepository::class
        );

        // Grade Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\GradePrintRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\GradePrintRepository::class
        );

        // Search Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\SearchRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\SearchRepository::class
        );

        // Cache Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\ConfigRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\ConfigRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\StudentRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\StudentRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\CourseRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\CourseRepository::class
        );

        $this->app->bind(
            \App\Repository\Contracts\Admin\ScheduleRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\ScheduleRepository::class
        );

        // Exam Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\ExamPostponementRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\ExamPostponementRepository::class
        );

        // Leave Request Module
        $this->app->bind(
            \App\Repository\Contracts\Admin\LeaveRequestRepositoryInterface::class,
            \App\Repository\Eloquent\Admin\LeaveRequestRepository::class
        );

        // ============================================================================
        // SERVICES (Reusable Business Logic)
        // ============================================================================

        // Teacher Services
        $this->app->singleton(
            \App\Service\Admin\TeacherService::class
        );

        $this->app->singleton(
            \App\Service\Admin\TeacherRoleService::class
        );

        // Search Service
        $this->app->singleton(
            \App\Service\Admin\SearchService::class
        );

        // Grade Service
        $this->app->singleton(
            \App\Service\Admin\GradePrintService::class
        );

        // Exam Service
        $this->app->singleton(
            \App\Service\Admin\ExamPostponementService::class
        );

        // Attendance Service
        $this->app->singleton(
            \App\Service\Admin\AttendanceService::class
        );

        // Leave Request Service
        $this->app->singleton(
            \App\Service\Admin\LeaveRequestService::class
        );

        // Share one per-request schema & section cache across all exam services.
        $this->app->scoped(CenterExamSchemaAndSectionService::class);

        // Laravel 12 returns default null for unbound optional class dependencies;
        // bind concrete services that are injected via nullable constructor defaults.
        foreach ([
            DashboardHandler::class,
            GvCenterQuestionBankRepository::class,
            HocVienApiExtraRepository::class,
            ZoomYouTubeLivestreamService::class,
            PublicExamHandler::class,
            JftExamService::class,
            CenterAutoNotificationService::class,
            CenterExamAttemptExecutionService::class,
            CenterExamAttemptStateService::class,
            CenterExamBankImportAndRandomService::class,
            CenterExamEditorInventoryService::class,
            CenterExamJlptResultService::class,
            CenterExamLanguageFrameworkService::class,
            CenterExamQuestionAuthoringService::class,
            ProgramContentSnapshotService::class,
            CenterProgramContentSnapshotValidator::class,
            CenterExamSectionRulesService::class,
            CenterExamSessionAndExportService::class,
            CenterExamStructureAndScoringService::class,
            CenterExamStudentAccessService::class,
            CenterStudentEventNotificationService::class,
            ZoomWebhookRepository::class,
        ] as $optionalService) {
            $this->app->bind($optionalService);
        }
    }
}
