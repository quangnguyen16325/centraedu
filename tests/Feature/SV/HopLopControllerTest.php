<?php

namespace Tests\Feature\SV;

use Tests\TestCase;
use App\Handler\SV\HopLopHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class HopLopControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function testListHopLopIndexReturnsView()
    {
        Auth::shouldReceive('check')->andReturn(true);
        session()->put('email', 'truong@vku.udn.vn');
        session()->put('loptruong', 1);

        $mockStudent = (object)['masv' => '12345'];
        $mockSemester = (object)[
            'id' => 1,
            'hocky' => 1,
            'batdau' => Carbon::now()->startOfMonth()->toDateString(),
            'ketthuc' => Carbon::now()->addMonth()->endOfMonth()->toDateString(),
            'nambatdau' => 2023,
            'namketthuc' => 2024,
        ];

        $mockHandler = Mockery::mock(HopLopHandler::class);
        $mockHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudent);
        $mockHandler->shouldReceive('getCurrentSemester')->once()->andReturn($mockSemester);
        $mockHandler->shouldReceive('getUserSemesterPreference')->once()->andReturn([]);
        $mockHandler->shouldReceive('getStudentClassId')->with('12345')->once()->andReturn(10);
        $mockHandler->shouldReceive('getClassMeetingByMonth')->andReturn('Bien_Ban_1');

        $this->app->instance(HopLopHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\HopLopController::class);
        $request = Request::create('/test', 'GET');

        $view = $controller->listHopLopIndex($request);

        $this->assertEquals('sv.hoplop.ListBienBan', $view->name());
        $this->assertEquals($mockStudent, $view->getData()['ttSv']);
        $this->assertTrue(is_array($view->getData()['arrayMonth']));
    }

    public function testGetDSLopReturnsView()
    {
        session()->put('loptruong', 1);
        session()->put('email', 'truong@vku.udn.vn');

        // Mock Storage
        Storage::disk('public')->put('config/sinhvien2.json', json_encode([]));

        $mockStudent = (object)['masv' => '12345'];

        $mockHandler = Mockery::mock(HopLopHandler::class);
        $mockHandler->shouldReceive('getStudentByEmail')->once()->andReturn($mockStudent);
        $mockHandler->shouldReceive('getClassStudentsForAttendance')->with(15)->once()->andReturn(['student1']);

        $this->app->instance(HopLopHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\SV\HopLopController::class);

        $view = $controller->getDSLop(15);

        $this->assertEquals('sv.hoplop.sv_diemdanh', $view->name());
        $this->assertEquals(15, $view->getData()['id']);
        $this->assertEquals(['student1'], $view->getData()['dssvlhp']);
    }
}
