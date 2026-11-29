<?php

namespace Tests\Unit\Center;

use App\Constants\CenterNotificationConstants;
use App\Constants\CenterNotificationTemplateConstants;
use App\Repository\Center\NotificationTemplateRepository;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class NotificationTemplateRepositoryTest extends TestCase
{
    private Migration $migration;

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('database.default', 'sqlite');
        config()->set('database.connections.sqlite.database', ':memory:');
        DB::purge('sqlite');

        $this->migration = require base_path('database/migrations/2026_11_17_210000_create_table_center_notification_templates.php');
        $this->migration->up();
    }

    /**
     * Seed the default templates once, even when the migration runs again.
     *
     * @return void
     */
    public function testMigrationSeedsDefaultTemplatesOnce(): void
    {
        $this->migration->up();
        $rows = (new NotificationTemplateRepository())->getAll();

        $this->assertCount(count(CenterNotificationTemplateConstants::DEFAULT_TEMPLATES), $rows);
        $this->assertSame(
            array_column(CenterNotificationTemplateConstants::DEFAULT_TEMPLATES, 'name'),
            $rows->pluck('name')->all()
        );
        $this->assertSame(
            ['Lịch họp', 'Cập nhật giáo trình'],
            $rows->where('default_target', CenterNotificationConstants::TARGET_CLASS)->pluck('name')->values()->all()
        );
        $this->assertSame([CenterNotificationTemplateConstants::SEED_CREATED_BY], $rows->pluck('created_by')->unique()->values()->all());
    }

    /**
     * Create, update and delete a template through the repository.
     *
     * @return void
     */
    public function testCreatesUpdatesAndDeletesTemplate(): void
    {
        $repository = new NotificationTemplateRepository();
        $now = now();
        $id = $repository->insert([
            'name' => 'Nhắc lịch thi giữa kỳ',
            'title' => 'Thông báo lịch thi giữa kỳ',
            'content' => 'Lịch thi sẽ diễn ra vào tuần sau.',
            'loai' => CenterNotificationConstants::TYPE_WARNING,
            'default_target' => null,
            'created_by' => 'staff@kotora.edu.vn',
            'updated_by' => 'staff@kotora.edu.vn',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $this->assertSame('Nhắc lịch thi giữa kỳ', $repository->findById($id)->name);
        $this->assertSame($id, (int)$repository->getAll()->last()->id);

        $this->assertSame(1, $repository->update($id, [
            'name' => 'Nhắc lịch thi cuối kỳ',
            'default_target' => CenterNotificationConstants::TARGET_ALL_STUDENTS,
        ]));
        $updated = $repository->findById($id);
        $this->assertSame('Nhắc lịch thi cuối kỳ', $updated->name);
        $this->assertSame(CenterNotificationConstants::TARGET_ALL_STUDENTS, $updated->default_target);

        $this->assertSame(1, $repository->delete($id));
        $this->assertNull($repository->findById($id));
    }
}
