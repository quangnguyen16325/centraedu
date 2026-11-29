<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\AjaxHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class AjaxControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(AjaxHandler::class);
        $this->app->instance(AjaxHandler::class, $this->handler);
    }

    public function testSearchSvAjaxReturnsHtml()
    {
        $mockResult = [
            (object)['masv' => 'SV001', 'hodem' => 'Nguyen', 'ten' => 'An', 'tenlop' => 'IT01'],
        ];
        $this->handler->shouldReceive('searchStudents')->with('Nguyen')->once()->andReturn($mockResult);

        $request = new Request(['hoten' => 'Nguyen']);
        $controller = $this->app->make(\App\Controller\Admin\AjaxController::class);
        $response = $controller->searchSvAjax($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('Nguyen An', $response->getContent());
        $this->assertStringContainsString('nhapvai?masv=SV001', $response->getContent());
    }

    public function testSearchSvAjaxReturns204ForShortQuery()
    {
        $request = new Request(['hoten' => 'Ng']);
        $controller = $this->app->make(\App\Controller\Admin\AjaxController::class);
        $response = $controller->searchSvAjax($request);

        $this->assertEquals(204, $response->getStatusCode());
    }

    public function testSearchGvAjaxReturnsHtml()
    {
        $mockResult = [
            (object)['username' => 'gv001', 'chucdanh' => 'ThS', 'hodem' => 'Le', 'ten' => 'Binh'],
        ];
        $this->handler->shouldReceive('searchTeachers')->with('Le Binh')->once()->andReturn($mockResult);

        $request = new Request(['hoten' => 'Le Binh']);
        $controller = $this->app->make(\App\Controller\Admin\AjaxController::class);
        $response = $controller->searchGvAjax($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('ThS Le Binh', $response->getContent());
        $this->assertStringContainsString('doi?email=gv001', $response->getContent());
    }
}
