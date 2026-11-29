<?php

namespace Tests\Feature\TCHC;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use App\Handler\TCHC\TasksHandler;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class TasksControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(TasksHandler::class);
        $this->app->instance(TasksHandler::class, $this->handler);
    }

    public function testEditReturnsView()
    {
        $controller = $this->app->make(\App\Controller\TCHC\TasksController::class);
        $response = $controller->edit(42);

        $this->assertEquals('tchc.tasks.edit', $response->name());
        $this->assertEquals(42, $response->getData()['id']);
    }

    public function testStoreCreatesTaskAndRedirects()
    {
        $this->handler->shouldReceive('createSmallTask')->once();

        $request = new Request([
            'id_department' => 1,
            'id_cong_van_den' => 10,
            'content' => 'Review docs',
            'deadline' => '2024-07-01',
            'id_user_to' => 5,
        ]);

        $controller = $this->app->make(\App\Controller\TCHC\TasksController::class);
        $response = $controller->store($request);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/congvan/congvanden/10', $response->headers->get('Location'));
    }

    public function testUpdateMarksTaskCompleteAndRedirects()
    {
        $taskMock = (object)['id' => 1, 'id_cong_van_den' => 10];

        $this->handler->shouldReceive('updateTaskStatus')->with(1, 1)->once();
        $this->handler->shouldReceive('createReport')->with(1, 'Summary')->once()->andReturn((object)['id' => 99]);
        $this->handler->shouldReceive('getTaskById')->with(1)->once()->andReturn($taskMock);

        $request = new Request(['summary' => 'Summary']);
        $controller = $this->app->make(\App\Controller\TCHC\TasksController::class);
        $response = $controller->update($request, 1);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/congvan/congvanden/10', $response->headers->get('Location'));
    }
}
