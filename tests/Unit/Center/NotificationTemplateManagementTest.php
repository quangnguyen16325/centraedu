<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use App\Handler\Center\Notification\NotificationHandler;
use App\Handler\Center\Notification\NotificationTemplateHandler;
use App\Repository\Center\EmailTemplateRepository;
use App\Repository\Center\NotificationRepository;
use App\Repository\Center\NotificationTemplateRepository;
use App\Service\NotificationService;
use App\Validators\Request\NotificationTemplateValidator;
use App\Validators\Request\NotificationValidator;
use Illuminate\Http\Request;
use Illuminate\Session\ArraySessionHandler;
use Illuminate\Session\Store;
use Illuminate\Validation\ValidationException;
use Mockery;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Tests\TestCase;

class NotificationTemplateManagementTest extends TestCase
{
    /**
     * Store a trimmed template with audit columns from the signed-in user.
     *
     * @return void
     */
    public function testStoresTrimmedTemplateWithAuditColumns(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('insert')->once()->with(Mockery::on(function (array $data): bool {
            return 'Nhắc lịch thi giữa kỳ' === $data['name']
                && 'Thông báo lịch thi giữa kỳ' === $data['title']
                && 'Lịch thi sẽ diễn ra vào tuần sau.' === $data['content']
                && CenterNotificationConstants::TYPE_WARNING === $data['loai']
                && CenterNotificationConstants::TARGET_CLASS === $data['default_target']
                && 'staff@kotora.edu.vn' === $data['created_by']
                && 'staff@kotora.edu.vn' === $data['updated_by']
                && isset($data['created_at'], $data['updated_at']);
        }))->andReturn(15);

        $result = $this->makeTemplateHandler($repository)->storeFromRequest($this->makeRequest([
            'template_name' => '  Nhắc lịch thi giữa kỳ ',
            'template_title' => 'Thông báo lịch thi giữa kỳ',
            'template_content' => ' Lịch thi sẽ diễn ra vào tuần sau. ',
            'template_loai' => CenterNotificationConstants::TYPE_WARNING,
            'template_default_target' => CenterNotificationConstants::TARGET_CLASS,
        ]));

        $this->assertSame(['id' => 15, 'name' => 'Nhắc lịch thi giữa kỳ'], $result);
    }

    /**
     * Update an existing template without touching creation audit columns.
     *
     * @return void
     */
    public function testUpdatesExistingTemplate(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('findById')->once()->with(7)->andReturn((object)['id' => 7, 'name' => 'Nhắc học phí']);
        $repository->shouldReceive('update')->once()->with(7, Mockery::on(function (array $data): bool {
            return 'Nhắc học phí tháng 12' === $data['name']
                && null === $data['default_target']
                && 'staff@kotora.edu.vn' === $data['updated_by']
                && !array_key_exists('created_by', $data)
                && !array_key_exists('created_at', $data);
        }))->andReturn(1);

        $result = $this->makeTemplateHandler($repository)->updateFromRequest(7, $this->makeRequest([
            'template_name' => 'Nhắc học phí tháng 12',
            'template_title' => 'Nhắc đóng học phí',
            'template_content' => 'Vui lòng hoàn tất học phí trước ngày 15/12.',
            'template_loai' => CenterNotificationConstants::TYPE_WARNING,
            'template_default_target' => '',
        ]));

        $this->assertSame(['id' => 7, 'name' => 'Nhắc học phí tháng 12'], $result);
    }

    /**
     * Reject incomplete input in the dedicated template error bag.
     *
     * @return void
     */
    public function testRejectsInvalidTemplateInput(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldNotReceive('insert');

        try {
            $this->makeTemplateHandler($repository)->storeFromRequest($this->makeRequest([
                'template_name' => '   ',
                'template_title' => str_repeat('a', CenterNotificationTemplateConstants::TITLE_MAX_LENGTH + 1),
                'template_content' => 'Nội dung',
                'template_loai' => 'unknown',
                'template_default_target' => 'everyone',
            ]));
            $this->fail('Validation should fail.');
        } catch (ValidationException $e) {
            $this->assertSame(CenterNotificationTemplateConstants::ERROR_BAG, $e->errorBag);
            $this->assertSame(
                ['template_name', 'template_title', 'template_loai', 'template_default_target'],
                array_keys($e->errors())
            );
            $this->assertSame('Vui lòng nhập tên mẫu.', $e->errors()['template_name'][0]);
        }
    }

    /**
     * Return 404 when updating a template that no longer exists.
     *
     * @return void
     */
    public function testUpdateMissingTemplateReturnsNotFound(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('findById')->once()->with(99)->andReturnNull();
        $repository->shouldNotReceive('update');

        try {
            $this->makeTemplateHandler($repository)->updateFromRequest(99, $this->makeRequest([]));
            $this->fail('A missing template should abort.');
        } catch (HttpException $e) {
            $this->assertSame(404, $e->getStatusCode());
        }
    }

    /**
     * Delete a template and return its name for the flash message.
     *
     * @return void
     */
    public function testDestroysTemplate(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('findById')->once()->with(3)->andReturn((object)['id' => 3, 'name' => 'Lịch họp']);
        $repository->shouldReceive('delete')->once()->with(3)->andReturn(1);

        $this->assertSame('Lịch họp', $this->makeTemplateHandler($repository)->destroy(3));
    }

    /**
     * Map saved templates for the list, send form and client-side autofill.
     *
     * @return void
     */
    public function testNotificationPageUsesSavedTemplates(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('getAll')->andReturn(collect([
            (object)[
                'id' => 4,
                'name' => 'Lịch họp',
                'title' => 'Thông báo lịch họp giảng viên',
                'content' => 'Kính mời quý Thầy/Cô tham dự.',
                'loai' => CenterNotificationConstants::TYPE_INFO,
                'default_target' => CenterNotificationConstants::TARGET_CLASS,
            ],
            (object)[
                'id' => 9,
                'name' => 'Nhắc học phí',
                'title' => 'Nhắc đóng học phí',
                'content' => 'Vui lòng hoàn tất học phí.',
                'loai' => CenterNotificationConstants::TYPE_WARNING,
                'default_target' => '',
            ],
        ]));
        $handler = $this->makeNotificationHandler($repository);

        $templates = $handler->getNotificationTemplates();
        $map = $handler->getNotificationTemplateMap();

        $this->assertSame(['4', '9'], array_column($templates, 'id'));
        $this->assertSame(CenterNotificationConstants::TARGET_CLASS, $templates[0]['default_target']);
        $this->assertNull($templates[1]['default_target']);
        $this->assertSame(['', '4', '9'], array_map('strval', array_keys($map)));
        $this->assertSame(CenterNotificationTemplateConstants::EMPTY_TEMPLATE, $map['']);
    }

    /**
     * Keep the notification page usable when the template table is unavailable.
     *
     * @return void
     */
    public function testNotificationPageFallsBackWhenTemplatesCannotLoad(): void
    {
        $repository = Mockery::mock(NotificationTemplateRepository::class);
        $repository->shouldReceive('getAll')->andThrow(new RuntimeException('Base table not found'));
        $handler = $this->makeNotificationHandler($repository);

        $this->assertSame([], $handler->getNotificationTemplates());
        $this->assertSame([''], array_map('strval', array_keys($handler->getNotificationTemplateMap())));
    }

    /**
     * Build a template handler with a real validator.
     *
     * @param NotificationTemplateRepository $repository
     *
     * @return NotificationTemplateHandler
     */
    private function makeTemplateHandler(NotificationTemplateRepository $repository): NotificationTemplateHandler
    {
        return new NotificationTemplateHandler($repository, new NotificationTemplateValidator());
    }

    /**
     * Build a notification handler around a template repository.
     *
     * @param NotificationTemplateRepository $repository
     *
     * @return NotificationHandler
     */
    private function makeNotificationHandler(NotificationTemplateRepository $repository): NotificationHandler
    {
        return new NotificationHandler(
            Mockery::mock(NotificationRepository::class),
            new NotificationValidator(),
            Mockery::mock(NotificationService::class),
            Mockery::mock(EmailTemplateRepository::class),
            $repository
        );
    }

    /**
     * Build a POST request with a signed-in center staff session.
     *
     * @param array $input
     *
     * @return Request
     */
    private function makeRequest(array $input): Request
    {
        $request = Request::create('/admincp/center/thong-bao/mau', 'POST', $input);
        $session = new Store('test', new ArraySessionHandler(10));
        $session->put('email', 'staff@kotora.edu.vn');
        $session->put('emailtrungtam', 'admin');
        $request->setLaravelSession($session);

        return $request;
    }
}
