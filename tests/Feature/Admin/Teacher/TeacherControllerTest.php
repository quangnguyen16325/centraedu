<?php

namespace Tests\Feature\Admin\Teacher;

use Tests\TestCase;
use App\Handler\Admin\Teacher\TeacherHandler;
use App\DTO\Admin\Teacher\CreateTeacherDTO;
use App\DTO\Admin\Teacher\UpdateTeacherDTO;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class TeacherControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testIndexReturnsView()
    {
        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('getAllTeachers')->once()->andReturn(['teacher1', 'teacher2']);

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->index();

        $this->assertEquals('admincp.giangvien.list_giangvien', $view->name());
        $this->assertEquals(['teacher1', 'teacher2'], $view->getData()['dsGv']);
    }

    public function testIndexStaffReturnsView()
    {
        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('getAllStaff')->once()->andReturn(['staff1', 'staff2']);

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->indexStaff();

        $this->assertEquals('admincp.giangvien.list_canbo', $view->name());
        $this->assertEquals(['staff1', 'staff2'], $view->getData()['dsGv']);
    }

    public function testCreateReturnsView()
    {
        $mockDepart = collect(['dep1', 'dep2']);

        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('getDepartmentsForCreate')->once()->andReturn($mockDepart);

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->create();

        $this->assertEquals('admincp.giangvien.add_giangvien', $view->name());
        $this->assertEquals(['dep1', 'dep2'], $view->getData()['dsDv']);
    }

    public function testStoreCreatesTeacherAndReturnsResponse()
    {
        $requestData = [
            'hodem' => 'Ho',
            'ten' => 'Ten',
            'username' => 'username',
            'phone' => '123',
            'chucdanh' => 'GV',
            'email' => 'test@vku.udn.vn',
            'donvi' => 1,
        ];

        $request = Request::create('/test', 'POST', $requestData);

        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('createTeacher')
            ->with(Mockery::type(CreateTeacherDTO::class))
            ->once()
            ->andReturn(redirect('/admincp'));

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $response = $controller->store($request);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/admincp'), $response->getTargetUrl());
    }

    public function testEditReturnsView()
    {
        $mockData = [
            'teacher' => (object)['id' => 1, 'hodem' => 'Test'],
            'departments' => collect(['dep1', 'dep2']),
        ];

        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('getTeacherForEdit')->with(1)->once()->andReturn($mockData);

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $view = $controller->edit(1);

        $this->assertEquals('admincp.giangvien.edit_giangvien', $view->name());
        $this->assertEquals(1, $view->getData()['id']);
        $this->assertEquals('Test', $view->getData()['gv']->hodem);
        $this->assertEquals(['dep1', 'dep2'], $view->getData()['dsDv']);
    }

    public function testUpdateUpdatesTeacherAndReturnsResponse()
    {
        $requestData = [
            'hodem' => 'Ho',
            'ten' => 'Ten',
            'username' => 'username',
            'phone' => '123',
            'chucdanh' => 'GV',
            'email' => 'test@vku.udn.vn',
            'donvi' => 1,
        ];

        $request = Request::create('/test', 'POST', $requestData);

        $mockHandler = Mockery::mock(TeacherHandler::class);
        $mockHandler->shouldReceive('updateTeacher')
            ->with(Mockery::type(UpdateTeacherDTO::class))
            ->once()
            ->andReturn(redirect('/admincp'));

        $this->app->instance(TeacherHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\Teacher\TeacherController::class);
        session()->put('emailadmin', 'admin@vku.udn.vn');

        $response = $controller->update($request, 1);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/admincp'), $response->getTargetUrl());
    }
}
