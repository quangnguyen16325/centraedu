<?php

namespace Tests\Feature\TrungTam;

use Tests\TestCase;
use App\Handler\TrungTam\TrungTamHandler;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class TrungTamControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        // Skip sessions/auth
        $this->handler = Mockery::mock(TrungTamHandler::class);
        $this->app->instance(TrungTamHandler::class, $this->handler);

        // Mock Storage for JSON configs
        Storage::fake('public');
        Storage::disk('public')->put('config/namhh.json', json_encode(['id' => 1, 'hocky' => 1]));
        Storage::disk('public')->put('config/namhh2.json', json_encode(['id' => 1, 'hocky' => 1, 'batdaunamhoc' => '2023-09-01']));
    }

    public function testDashboardReturnsView()
    {
        session(['email' => 'test@test.com']);

        $this->handler->shouldReceive('getGdtcCourseIds')->once()->andReturn([]);
        $this->handler->shouldReceive('getClassesByDay')->andReturn(collect([]));
        $this->handler->shouldReceive('getMakeupClasses')->andReturn([]);
        $this->handler->shouldReceive('getCommitteeSchedules')->andReturn([]);
        $this->handler->shouldReceive('getAttendanceByDate')->andReturn([]);
        $this->handler->shouldReceive('getCompleteAttendanceByDate')->andReturn([]);
        $this->handler->shouldReceive('getDashboardPreloadedData')->andReturn([]);

        $controller = $this->app->make(\App\Controller\TrungTam\TrungTamController::class);
        $response = $controller->dashboard();

        $this->assertEquals('trungtam.tkb', $response->name());
    }
}
