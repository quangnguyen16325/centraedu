<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use App\Http\Middleware\CenterUserAuthorizationMiddleware;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NotificationTemplateHttpTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config()->set('app.key', 'base64:' . base64_encode(str_repeat('k', 32)));
        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');
        (require base_path('database/migrations/2026_11_17_210000_create_table_center_notification_templates.php'))->up();

        $this->withoutMiddleware(CenterUserAuthorizationMiddleware::class);
    }

    /**
     * Create a template and reopen the template list with the new card highlighted.
     *
     * @return void
     */
    public function testCreatesTemplateAndReopensList(): void
    {
        $response = $this->withSession($this->centerSession())->post('/admincp/center/thong-bao/mau', [
            'template_name' => 'Nhắc lịch thi giữa kỳ',
            'template_title' => 'Thông báo lịch thi giữa kỳ',
            'template_content' => 'Lịch thi sẽ diễn ra vào tuần sau.',
            'template_loai' => CenterNotificationConstants::TYPE_WARNING,
            'template_default_target' => CenterNotificationConstants::TARGET_ALL_STUDENTS,
        ]);

        $row = DB::table(CenterNotificationTemplateConstants::TABLE)->where('name', 'Nhắc lịch thi giữa kỳ')->first();
        $this->assertNotNull($row);
        $this->assertSame('staff@kotora.edu.vn', $row->created_by);
        $response->assertRedirect(CenterNotificationTemplateConstants::REDIRECT_PATH);
        $response->assertSessionHas('flash_message', 'Đã tạo mẫu thông báo: Nhắc lịch thi giữa kỳ');
        $response->assertSessionHas(CenterNotificationTemplateConstants::FLASH_OPEN_LIST, true);
        $response->assertSessionHas(CenterNotificationTemplateConstants::FLASH_HIGHLIGHT_ID, (int)$row->id);
    }

    /**
     * Send invalid input back to the page with errors in the template bag.
     *
     * @return void
     */
    public function testInvalidTemplateRedirectsBackWithErrors(): void
    {
        $before = DB::table(CenterNotificationTemplateConstants::TABLE)->count();

        $response = $this->withSession($this->centerSession())
            ->from(CenterNotificationTemplateConstants::REDIRECT_PATH)
            ->post('/admincp/center/thong-bao/mau', [
                'template_form_id' => '',
                'template_name' => '',
                'template_title' => 'Tiêu đề',
                'template_content' => 'Nội dung',
                'template_loai' => CenterNotificationConstants::TYPE_INFO,
            ]);

        $response->assertRedirect(CenterNotificationTemplateConstants::REDIRECT_PATH);
        $response->assertSessionHasErrorsIn(CenterNotificationTemplateConstants::ERROR_BAG, ['template_name']);
        $response->assertSessionHasInput('template_title', 'Tiêu đề');
        $this->assertSame($before, DB::table(CenterNotificationTemplateConstants::TABLE)->count());
    }

    /**
     * Update and then delete a seeded template.
     *
     * @return void
     */
    public function testUpdatesAndDeletesSeededTemplate(): void
    {
        $id = (int)DB::table(CenterNotificationTemplateConstants::TABLE)->where('name', 'Nhắc học phí')->value('id');

        $this->withSession($this->centerSession())->post("/admincp/center/thong-bao/mau/{$id}/sua", [
            'template_name' => 'Nhắc học phí tháng 12',
            'template_title' => 'Nhắc đóng học phí tháng 12',
            'template_content' => 'Vui lòng hoàn tất học phí trước ngày 15/12.',
            'template_loai' => CenterNotificationConstants::TYPE_URGENT,
        ])->assertSessionHas('flash_message', 'Đã cập nhật mẫu thông báo: Nhắc học phí tháng 12');

        $row = DB::table(CenterNotificationTemplateConstants::TABLE)->where('id', $id)->first();
        $this->assertSame('Nhắc đóng học phí tháng 12', $row->title);
        $this->assertSame(CenterNotificationConstants::TYPE_URGENT, $row->loai);
        $this->assertSame('staff@kotora.edu.vn', $row->updated_by);
        $this->assertSame(CenterNotificationTemplateConstants::SEED_CREATED_BY, $row->created_by);

        $this->withSession($this->centerSession())->post("/admincp/center/thong-bao/mau/{$id}/xoa")
            ->assertSessionHas('flash_message', 'Đã xóa mẫu thông báo: Nhắc học phí tháng 12');
        $this->assertFalse(DB::table(CenterNotificationTemplateConstants::TABLE)->where('id', $id)->exists());
    }

    /**
     * Redirect requests without a center admin session.
     *
     * @return void
     */
    public function testRejectsRequestsWithoutCenterSession(): void
    {
        $before = DB::table(CenterNotificationTemplateConstants::TABLE)->count();

        $this->post('/admincp/center/thong-bao/mau', [
            'template_name' => 'Không được tạo',
            'template_title' => 'Tiêu đề',
            'template_content' => 'Nội dung',
            'template_loai' => CenterNotificationConstants::TYPE_INFO,
        ])->assertRedirect('/admincp');

        $this->assertSame($before, DB::table(CenterNotificationTemplateConstants::TABLE)->count());
    }

    /**
     * Build a signed-in center admin session.
     *
     * @return array
     */
    private function centerSession(): array
    {
        return [
            'emailtrungtam' => 'admin',
            'email' => 'staff@kotora.edu.vn',
        ];
    }
}
