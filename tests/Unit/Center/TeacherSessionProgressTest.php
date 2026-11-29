<?php

namespace Tests\Unit\Center;

use App\Handler\Center\GiangVien\GvCenterHandler;
use ReflectionMethod;
use Tests\TestCase;

class TeacherSessionProgressTest extends TestCase
{
    /**
     * Use the program plan and cap completed sessions at the plan.
     *
     * @return void
     */
    public function testProgramPlanCapsCompletedSessions(): void
    {
        $progress = $this->progress((object)['program_session_count' => 12], 88, 15);

        $this->assertSame(12, $progress['planned']);
        $this->assertSame(12, $progress['completed']);
        $this->assertSame(3, $progress['extra_completed']);
        $this->assertSame('program', $progress['source']);
    }

    /**
     * Fall back to created sessions when the program has no plan.
     *
     * @return void
     */
    public function testCreatedSessionsWithoutPlan(): void
    {
        $progress = $this->progress((object)['program_session_count' => 0, 'course_session_count' => 0], 20, 3);

        $this->assertSame(20, $progress['planned']);
        $this->assertSame(3, $progress['completed']);
        $this->assertSame('created', $progress['source']);
    }

    /**
     * Report no plan when nothing is configured or created.
     *
     * @return void
     */
    public function testNoPlan(): void
    {
        $progress = $this->progress((object)[], 0, 0);

        $this->assertSame(0, $progress['planned']);
        $this->assertSame('none', $progress['source']);
    }

    /**
     * Call the private progress resolver.
     *
     * @param object $class
     * @param int $created
     * @param int $attended
     *
     * @return array
     */
    private function progress(object $class, int $created, int $attended): array
    {
        $handler = $this->app->make(GvCenterHandler::class);

        return (new ReflectionMethod($handler, 'resolveSessionProgress'))->invoke($handler, $class, $created, $attended);
    }
}
