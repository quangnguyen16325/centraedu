<?php

namespace Tests\Unit\Security;

use App\Constants\CenterQuestionBankConstants;
use App\Controller\Auth\ForgotPasswordController;
use App\Controller\Auth\RegisterController;
use App\Controller\Auth\ResetPasswordController;
use App\Controller\Center\Admin\AdminVanHanhController;
use App\Controller\TCHC\CongVanLegacyController;
use App\DTO\Admin\Exam\ExamRoomDTO;
use App\DTO\Admin\Exam\ExamScheduleDTO;
use App\Handler\Center\CenterPaymentHandler;
use App\Handler\Center\DeThi\CenterDeThiHandler;
use App\Handler\Center\Notification\NotificationHandler;
use App\Handler\GV\NghienCuuKhoaHocHandler;
use App\Handler\GVCN\GVCNHandler;
use App\Handler\GVCN\XethocvuHandler;
use App\Handler\KhaoThi\DeCuongHandler;
use App\Handler\SV\DangKyChuyenNganhHandler;
use App\Controller\TrungTam\CenterTaiLieuController;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\GvCenterRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\NotificationTemplateRepository;
use App\Service\NotificationService;
use App\Validators\Request\NotificationValidator;
use Mockery;
use ReflectionMethod;
use ReflectionUnionType;
use Tests\TestCase;

class RuntimeStabilityFixesTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testCriticalExceptionAndFacadeImportsAreResolvedCorrectly(): void
    {
        $paymentSource = file_get_contents(app_path('Handler/Center/CenterPaymentHandler.php'));
        $gvRepoSource = file_get_contents(app_path('Repository/Center/GvCenterRepository.php'));
        $dkcnSource = file_get_contents(app_path('Handler/SV/DangKyChuyenNganhHandler.php'));
        $deThiSource = file_get_contents(app_path('Handler/Center/DeThi/CenterDeThiHandler.php'));
        $leadStubSource = file_get_contents(app_path('Handler/TrungTam/CenterLeadHandler.php'));

        $this->assertStringContainsString('use Exception;', (string)$paymentSource);
        $this->assertStringContainsString('use Throwable;', (string)$gvRepoSource);
        $this->assertStringContainsString('use PHPMailer\\PHPMailer\\PHPMailer;', (string)$dkcnSource);
        $this->assertStringNotContainsString('noreply1234', (string)$dkcnSource);
        $this->assertStringContainsString('use Illuminate\\Support\\Facades\\Session;', (string)$deThiSource);
        $this->assertStringStartsWith('<?php', (string)$leadStubSource);
    }

    public function testQuestionBankCategoryConstantAndMethodSignaturesAreValid(): void
    {
        $this->assertSame('cauhoi', CenterQuestionBankConstants::CATEGORY_TYPE_QUESTION_BANK);
        $this->assertContains(CenterQuestionBankConstants::CATEGORY_TYPE_QUESTION_BANK, CenterQuestionBankConstants::CATEGORY_TYPES);

        $lichDayMethod = new ReflectionMethod(AdminVanHanhController::class, 'lichDayIndex');
        $returnType = $lichDayMethod->getReturnType();
        $this->assertInstanceOf(ReflectionUnionType::class, $returnType);

        $this->assertTrue(method_exists(GVCNHandler::class, 'updateNoiCuTru'));
        $this->assertTrue(class_exists(CenterTaiLieuController::class));
        $this->assertTrue(class_exists(ForgotPasswordController::class));
        $this->assertTrue(class_exists(RegisterController::class));
        $this->assertTrue(class_exists(ResetPasswordController::class));
        $this->assertTrue(class_exists(CongVanLegacyController::class));
        $this->assertTrue(class_exists(CenterDeThiHandler::class));
        $this->assertTrue(class_exists(CenterPaymentHandler::class));
        $this->assertTrue(class_exists(GvCenterRepository::class));
        $this->assertTrue(class_exists(DangKyChuyenNganhHandler::class));
        $this->assertTrue(class_exists(XethocvuHandler::class));
        $this->assertTrue(class_exists(NghienCuuKhoaHocHandler::class));
        $this->assertTrue(class_exists(DeCuongHandler::class));
    }

    public function testExamDtosInstantiateWithoutPhp81RequiredAfterOptionalDeprecation(): void
    {
        $roomDto = new ExamRoomDTO(lichthiId: 10, phongId: 20, suat: 1);
        $this->assertSame(10, $roomDto->lichthiId);
        $this->assertSame(20, $roomDto->phongId);
        $this->assertSame(1, $roomDto->suat);

        $scheduleDto = new ExamScheduleDTO(idHocphan: 5, namhoc: 2026, hocky: 1, idHinhthuc: 2);
        $this->assertSame(5, $scheduleDto->idHocphan);
        $this->assertSame(2, $scheduleDto->idHinhthuc);
    }

    public function testNotificationHandlerResolveEmailsForwardsOptionalStaffEmail(): void
    {
        $repo = Mockery::mock(NotificationRepository::class);
        $repo->shouldReceive('resolveNotificationEmails')
            ->once()
            ->with('staff', null, null, null, 'staff@example.com')
            ->andReturn(['staff@example.com']);

        $handler = new NotificationHandler(
            $repo,
            Mockery::mock(NotificationValidator::class),
            Mockery::mock(NotificationService::class),
            Mockery::mock(EmailTemplateRepository::class),
            Mockery::mock(NotificationTemplateRepository::class)
        );
        $this->assertSame(['staff@example.com'], $handler->resolveEmails('staff', null, null, null, 'staff@example.com'));
    }
}
