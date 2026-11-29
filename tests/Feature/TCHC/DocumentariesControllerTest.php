<?php

namespace Tests\Feature\TCHC;

use Tests\TestCase;
use Mockery;
use Illuminate\Http\Request;
use App\Handler\TCHC\DocumentariesHandler;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DocumentariesControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(DocumentariesHandler::class);
        $this->app->instance(DocumentariesHandler::class, $this->handler);
    }

    public function testCreateReturnsView()
    {
        $this->handler->shouldReceive('getAllLoaiCongVan')->once()->andReturn([]);
        $this->handler->shouldReceive('getAllNoiBanHanh')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\TCHC\DocumentariesController::class);
        $response = $controller->create();

        $this->assertEquals('tchc.documentaries.create', $response->name());
    }

    public function testDestroyDeletesAndRedirects()
    {
        $this->handler->shouldReceive('destroyCongVanDen')->with(5)->once();

        $controller = $this->app->make(\App\Controller\TCHC\DocumentariesController::class);
        $response = $controller->destroy(5);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertStringContainsString('/congvan/congvanden', $response->headers->get('Location'));
    }

    public function testUpdateRedirects()
    {
        $docMock = (object)['id' => 10];
        $this->handler->shouldReceive('updateCongVanDen')->with(10, Mockery::any())->once()->andReturn($docMock);

        $request = new Request(['index' => 'CV001', 'receive_date' => '2024-01-01']);
        $controller = $this->app->make(\App\Controller\TCHC\DocumentariesController::class);
        $response = $controller->update($request, 10);

        $this->assertEquals(302, $response->getStatusCode());
    }
}
