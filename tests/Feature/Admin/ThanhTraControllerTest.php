<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\ThanhTraHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class ThanhTraControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(ThanhTraHandler::class);
        $this->app->instance(ThanhTraHandler::class, $this->handler);
    }

    public function testHienthiReturnsView()
    {
        session(['emailthanhtra' => 'thanhtra@test.com']);
        $this->handler->shouldReceive('translateDay')->andReturn('Monday');
        $this->handler->shouldReceive('getCurrentWeek')->andReturn(10);
        $this->handler->shouldReceive('getScheduleData')->once()->andReturn(['schedule' => []]);

        $controller = $this->app->make(\App\Controller\Admin\ThanhTraController::class);
        $response = $controller->hienthi(new Request());

        $this->assertEquals('thanhtra.login', $response->name());
    }

    public function testThemditreRedirects()
    {
        $file = UploadedFile::fake()->image('evidence.jpg');
        $this->handler->shouldReceive('handleFileUpload')->once()->andReturn('path/to/evidence.jpg');
        $this->handler->shouldReceive('saveViolation')->once();

        $request = new Request([
            'idlop' => 1,
            'loai' => 1,
            'mota' => 'Late',
            'ngayvipham' => '2024-05-20',
            'tietvipham' => '1',
        ]);
        $request->files->set('Attachment', $file);

        $controller = $this->app->make(\App\Controller\Admin\ThanhTraController::class);
        $response = $controller->themditre($request);

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testXoaRedirects()
    {
        $this->handler->shouldReceive('deleteViolation')->with(123)->once();

        $request = new Request(['id' => 123]);
        $controller = $this->app->make(\App\Controller\Admin\ThanhTraController::class);
        $response = $controller->xoa($request);

        $this->assertEquals(302, $response->getStatusCode());
    }
}
