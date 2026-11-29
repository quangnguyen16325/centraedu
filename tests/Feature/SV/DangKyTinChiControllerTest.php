<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\DangKyTinChiHandler;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class DangKyTinChiControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testDangkyTinChiThemReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudent = (object)['masv' => '12345'];
        $mockCourse = (object)['id' => 1, 'mahocphan' => 'IT101', 'tenhocphan' => 'Lap Trinh', 'soTC' => 3];

        $mockHandler = Mockery::mock(DangKyTinChiHandler::class);
        $mockHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudent);
        $mockHandler->shouldReceive('getAvailableNamHoc')->once()->andReturn([]);
        $mockHandler->shouldReceive('getCurrentRegistrationDot')->once()->andReturn((object)['id' => 1, 'hocky' => 1]);
        $mockHandler->shouldReceive('getAllOpenCourses')->once()->andReturn([$mockCourse]);
        $mockHandler->shouldReceive('getStudentCoursesWithGrades')->once()->andReturn([]);
        $mockHandler->shouldReceive('getStudentSurveyDetails')->once()->andReturn([]);
        $mockHandler->shouldReceive('getStudentMajor')->once()->andReturn('NganhIT');
        $mockHandler->shouldReceive('getRegistrationRound')->once()->andReturn((object)['id' => 1]);

        $this->app->instance(DangKyTinChiHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DangKyTinChiController::class);

        $view = $controller->dangkyTinChiThem();

        $this->assertEquals('sv.dangkytinchi.dangkythem', $view->name());
        $this->assertEquals('NganhIT', $view->getData()['nganh']);
        $this->assertCount(1, $view->getData()['dsLophp']);
    }

    public function testDangkyKhaoSatMoLopReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'sv@vku.udn.vn');

        $mockStudent = (object)['masv' => '12345'];
        $mockCourse = (object)['id' => 1, 'mahocphan' => 'IT102', 'tenhocphan' => 'Web', 'soTC' => 3];

        $mockHandler = Mockery::mock(DangKyTinChiHandler::class);
        $mockHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudent);
        $mockHandler->shouldReceive('getAvailableNamHoc')->once()->andReturn([]);
        $mockHandler->shouldReceive('getCurrentRegistrationDot')->once()->andReturn((object)['id' => 1, 'hocky' => 1]);
        $mockHandler->shouldReceive('getAllOpenCourses')->once()->andReturn([$mockCourse]);
        $mockHandler->shouldReceive('getPendingSurveyCourses')->once()->andReturn([]);
        $mockHandler->shouldReceive('getStudentDetailedSurvey')->once()->andReturn([]);
        $mockHandler->shouldReceive('getStudentMajor')->once()->andReturn('NganhKinhTe');
        $mockHandler->shouldReceive('getSurveyRounds')->andReturn([]);

        $this->app->instance(DangKyTinChiHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\DangKyTinChiController::class);

        $view = $controller->dangkyKhaoSatMoLop();

        $this->assertEquals('sv.khaosat.khaosat_molop', $view->name());
        $this->assertEquals('NganhKinhTe', $view->getData()['nganh']);
        $this->assertCount(1, $view->getData()['dsLophp']);
    }
}
