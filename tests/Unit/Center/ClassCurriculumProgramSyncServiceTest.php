<?php

namespace Tests\Unit\Center;

use App\Services\Center\ClassCurriculumProgramSyncService;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

class ClassCurriculumProgramSyncServiceTest extends TestCase
{
    /**
     * Update inherited video fields while keeping the class title.
     *
     * @return void
     */
    public function test_program_video_changes_reach_class_without_overwriting_class_title(): void
    {
        $base = ['type' => 'video', 'sourceId' => 12, 'name' => 'Old title', 'url' => 'old-url'];
        $live = ['type' => 'video', 'sourceId' => 12, 'name' => 'New title', 'url' => 'new-url'];
        $class = $base;
        $class['name'] = 'Class title';
        $class['class_edit'] = true;

        $sessions = $this->mergeSessions(
            [['comps' => [$base]]],
            [['comps' => [$live]]],
            [['comps' => [$class]]]
        );

        self::assertSame('new-url', $sessions[0]['comps'][0]['url']);
        self::assertSame('Class title', $sessions[0]['comps'][0]['name']);
    }

    /**
     * Replace an inherited video when the program selects another one.
     *
     * @return void
     */
    public function test_replaced_program_video_removes_old_inherited_video(): void
    {
        $old = ['type' => 'video', 'sourceId' => 12, 'name' => 'Old', 'url' => 'old-url'];
        $new = ['type' => 'video', 'sourceId' => 34, 'name' => 'New', 'url' => 'new-url'];

        $sessions = $this->mergeSessions(
            [['comps' => [$old]]],
            [['comps' => [$new]]],
            [['comps' => [$old]]]
        );

        self::assertSame([$new], $sessions[0]['comps']);
    }

    /**
     * Keep a class-specific video link while updating inherited fields.
     *
     * @return void
     */
    public function test_class_video_override_is_preserved(): void
    {
        $base = ['type' => 'video', 'sourceId' => 12, 'name' => 'Old', 'url' => 'old-url'];
        $live = ['type' => 'video', 'sourceId' => 12, 'name' => 'New', 'url' => 'new-url'];
        $class = $base;
        $class['url'] = 'class-url';

        $sessions = $this->mergeSessions(
            [['comps' => [$base]]],
            [['comps' => [$live]]],
            [['comps' => [$class]]]
        );

        self::assertSame('class-url', $sessions[0]['comps'][0]['url']);
        self::assertSame('New', $sessions[0]['comps'][0]['name']);
    }

    /**
     * Repair video data skipped by an earlier program sync.
     *
     * @return void
     */
    public function test_stale_inherited_video_is_repaired_after_base_advanced(): void
    {
        $live = ['type' => 'video', 'sourceId' => 12, 'name' => 'New', 'url' => 'new-url'];
        $stale = ['type' => 'video', 'sourceId' => 12, 'name' => 'Old', 'url' => 'old-url'];

        $sessions = $this->mergeSessions(
            [['comps' => [$live]]],
            [['comps' => [$live]]],
            [['comps' => [$stale]]]
        );

        self::assertSame($live, $sessions[0]['comps'][0]);

        $stale['class_edit'] = true;
        $sessions = $this->mergeSessions(
            [['comps' => [$live]]],
            [['comps' => [$live]]],
            [['comps' => [$stale]]]
        );

        self::assertSame($stale, $sessions[0]['comps'][0]);
    }

    /**
     * Run the session merge without database dependencies.
     *
     * @param array $base
     * @param array $live
     * @param array $class
     *
     * @return array
     */
    private function mergeSessions(array $base, array $live, array $class): array
    {
        $service = (new ReflectionClass(ClassCurriculumProgramSyncService::class))
            ->newInstanceWithoutConstructor();

        return (new ReflectionMethod(ClassCurriculumProgramSyncService::class, 'mergeSessions'))
            ->invoke($service, $base, $live, $class);
    }
}
