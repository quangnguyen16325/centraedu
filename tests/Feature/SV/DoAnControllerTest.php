<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\DoAnHandler;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DoAnControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected function setUp(): void
    {
        parent::setUp();
    }

    public function testGetListReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudentInfo = (object)['masv' => '12345'];
        $mockData = ['list_doan' => ['doan1', 'doan2']];

        $mockHandler = Mockery::mock(DoAnHandler::class);
        $mockHandler->shouldReceive('getStudentByEmail')
            ->with('sv@vku.udn.vn')
            ->once()
            ->andReturn($mockStudentInfo);

        $mockHandler->shouldReceive('getList')
            ->with('12345')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(DoAnHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DoAnController::class);
        $request = Request::create('/sv/do-an', 'GET');

        $view = $controller->getList($request);

        $this->assertEquals('sv.doan.dslophocphan_doan', $view->name());
        $this->assertEquals($mockStudentInfo, $view->getData()['ttSv']);
        $this->assertEquals(['doan1', 'doan2'], $view->getData()['list_doan']);
    }

    public function testGetListRedirectsIfUnauthenticated()
    {
        Auth::shouldReceive('check')->andReturn(false);
        session()->forget('email');

        $controller = $this->app->make(\App\Controller\SV\DoAnController::class);
        $request = Request::create('/sv/do-an', 'GET');

        $response = $controller->getList($request);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/sv/'), $response->getTargetUrl());
    }

    public function testUpdateSuccessRedirectWithFile()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');
        session()->put('emailadmin', '');

        $file = UploadedFile::fake()->create('document.pdf', 100);

        $requestData = [
            'nhom' => 'Group 1',
            'tendetai' => 'AI Project',
            'dinhhuong' => 'DS',
            'ketquadukien' => 'API',
        ];

        $request = Request::create('/sv/do-an/1', 'POST', $requestData, [], ['Attachment' => $file]);

        $mockHandler = Mockery::mock(DoAnHandler::class);
        $mockHandler->shouldReceive('update')
            ->with(1, 'Group 1', 'AI Project', 'DS', 'API', Mockery::type(UploadedFile::class))
            ->once()
            ->andReturn(['status' => 'success']);

        $this->app->instance(DoAnHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DoAnController::class);

        $response = $controller->update($request, 1);

        $this->assertTrue($response->isRedirect());
        $this->assertEquals('Đồ án đã được cập nhật!', Session::get('flash_message'));
    }

    public function testUpdateGroupSuccess()
    {
        session()->put('emailadmin', '');

        $request = Request::create('/sv/do-an/group/1', 'POST', ['nhom' => 'New Group']);

        $mockHandler = Mockery::mock(DoAnHandler::class);
        $mockHandler->shouldReceive('updateGroup')
            ->with(1, 'New Group')
            ->once();

        $this->app->instance(DoAnHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DoAnController::class);

        $response = $controller->updateGroup($request, 1);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(route('sv.getlistDoAn'), $response->getTargetUrl());
    }
}
