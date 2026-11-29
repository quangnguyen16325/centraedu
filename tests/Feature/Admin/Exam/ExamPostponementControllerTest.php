<?php

namespace Tests\Feature\Admin\Exam;

use Tests\TestCase;
use App\Handler\Admin\Exam\ExamPostponementHandler;
use App\DTO\Admin\Exam\CheckExamPostponementDTO;
use App\DTO\Admin\Exam\SaveExamPostponementDTO;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class ExamPostponementControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $handler;

    protected function setUp(): void
    {
        parent::setUp();
        $this->handler = Mockery::mock(ExamPostponementHandler::class);
        $this->app->instance(ExamPostponementHandler::class, $this->handler);
    }

    public function testCheckFormReturnsViewWhenAdmin()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('getCheckFormData')
            ->once()
            ->andReturn(['namhoc' => 2024, 'dssv' => []]);

        $controller = $this->app->make(\App\Controller\Admin\Exam\ExamPostponementController::class);
        $response = $controller->checkForm();

        $this->assertEquals('admincp.hoanthi.checksv', $response->name());
    }

    public function testCheckFormRedirectsWhenUnauthorized()
    {
        session(['emailadmin' => null, 'emailkhaothi' => null, 'emailphutrach' => null]);

        $controller = $this->app->make(\App\Controller\Admin\Exam\ExamPostponementController::class);
        $response = $controller->checkForm();

        $this->assertEquals(302, $response->getStatusCode());
    }

    public function testCheckStudentReturnsViewWithDto()
    {
        session(['emailadmin' => 'admin@test.com']);

        $this->handler->shouldReceive('checkStudentPostponement')
            ->with(Mockery::type(CheckExamPostponementDTO::class))
            ->once()
            ->andReturn(['dslhp' => [], 'sinhvien' => (object)[]]);

        $request = new Request(['maSV' => '20222222', 'namhoc' => 2024, 'hocky' => 1]);

        $controller = $this->app->make(\App\Controller\Admin\Exam\ExamPostponementController::class);
        $response = $controller->checkStudent($request);

        $this->assertEquals('admincp.hoanthi.list_lhp', $response->name());
    }

    public function testSaveReturnsJson()
    {
        $this->handler->shouldReceive('savePostponement')
            ->with(Mockery::type(SaveExamPostponementDTO::class))
            ->once()
            ->andReturn(true);

        $request = new Request(['masv' => '20222222', 'lop' => 101, 'thongtin' => 'Test', 'type' => 1]);

        $controller = $this->app->make(\App\Controller\Admin\Exam\ExamPostponementController::class);
        $response = $controller->save($request);

        $this->assertEquals(200, $response->getStatusCode());
        $data = json_decode($response->getContent(), true);
        $this->assertEquals(1, $data['success']);
    }
}
