<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\CmsHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class CmsControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(CmsHandler::class);
        $this->app->instance(CmsHandler::class, $this->handler);
    }

    public function testIndexReturnsViewWithContent()
    {
        $this->handler->shouldReceive('getHomepageContent')->once()->andReturn(['news' => []]);

        $controller = $this->app->make(\App\Controller\Admin\CmsController::class);
        $response = $controller->index();

        $this->assertEquals('home.index', $response->name());
        $this->assertArrayHasKey('news', $response->getData());
    }

    public function testGetListReturnsAdminView()
    {
        session(['emailadmin' => 'admin@test.com']);
        $this->handler->shouldReceive('getCmsList')->once()->andReturn([]);

        $controller = $this->app->make(\App\Controller\Admin\CmsController::class);
        $response = $controller->getList();

        $this->assertEquals('admincp.cms.list', $response->name());
    }

    public function testPostCreateValidatesAndRedirects()
    {
        session(['emailadmin' => 'admin@test.com']);

        $file = UploadedFile::fake()->image('test.jpg');
        $this->handler->shouldReceive('handleFileUploads')->with(Mockery::on(function ($args) use ($file) {
            return is_array($args) && $args[0] === $file;
        }))->andReturn('path/to/file.jpg');
        $this->handler->shouldReceive('createCms')->once();

        $request = Request::create('/admincp/cms/create', 'POST', [
            'Title' => 'Test News',
            'CategoryID' => 1,
            'Status' => 1,
            'Content' => 'Some content',
        ]);
        // The controller would typically extract the first file if 'Attachment' is an array
        $request->files->set('Attachment', [$file]);

        $controller = $this->app->make(\App\Controller\Admin\CmsController::class);
        $response = $controller->postCreate($request);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertEquals(route('ad.cms.get.list'), $response->getTargetUrl());
    }

    public function testGetDeleteRedirects()
    {
        session(['emailadmin' => 'admin@test.com']);
        $this->handler->shouldReceive('deleteCms')->with(123)->once();

        $controller = $this->app->make(\App\Controller\Admin\CmsController::class);
        $response = $controller->getDelete(123);

        $this->assertEquals(302, $response->getStatusCode());
        $this->assertEquals(route('ad.cms.get.list'), $response->getTargetUrl());
    }
}
