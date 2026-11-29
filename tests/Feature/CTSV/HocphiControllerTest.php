<?php

namespace Tests\Feature\CTSV;

use Tests\TestCase;
use App\Handler\CTSV\HocphiHandler;
use Illuminate\Http\Request;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class HocphiControllerTest extends TestCase
{
    use WithoutMiddleware; // Bypass AbstractCTSVController auth

    /**
     * Test getNoHP returns the view with mock data
     */
    public function testGetNoHPReturnsView()
    {
        $mockData = [
            'dsLophp' => ['lop1', 'lop2'],
            'miengiam' => 100000,
            'giahan' => '2023-12-31',
            'nhHienhanh' => ['id' => 1, 'hocky' => 1],
        ];

        $mockHandler = Mockery::mock(HocphiHandler::class);
        $mockHandler->shouldReceive('getScheduleAndTuitionData')
            ->once()
            ->andReturn($mockData);

        $this->app->instance(HocphiHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\CTSV\HocphiController::class);

        $request = Request::create('/test', 'GET');
        $view = $controller->getNoHP($request);

        $this->assertEquals('ctsv.hocphi.diemdanh', $view->name());
        $this->assertEquals(['lop1', 'lop2'], $view->getData()['dsLophp']);
    }

    /**
     * Test getDiemDanhTheoSV returns view
     */
    public function testGetDiemDanhTheoSVReturnsView()
    {
        $namhoc = (object)['id' => 1, 'hocky' => 2];
        $sv = ['student data'];
        $masv = '12345';

        $mockHandler = Mockery::mock(HocphiHandler::class);
        $mockHandler->shouldReceive('getCurrentAcademicYear')
            ->once()
            ->andReturn($namhoc);
        $mockHandler->shouldReceive('getStudentClasses')
            ->with($masv, $namhoc->id, $namhoc->hocky)
            ->once()
            ->andReturn($sv);

        $this->app->instance(HocphiHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\CTSV\HocphiController::class);

        $request = Request::create('/test', 'GET');
        $view = $controller->getDiemDanhTheoSV($request, $masv);

        $this->assertEquals('ctsv.diemdanh.diemdanh', $view->name());
        $this->assertEquals($sv, $view->getData()['sv']);
        $this->assertEquals($masv, $view->getData()['masv']);
    }

    /**
     * Test xoadiemdanh deletes and redirects back
     */
    public function testXoadiemdanhDeletesAndRedirects()
    {
        $id = 10;

        $mockHandler = Mockery::mock(HocphiHandler::class);
        $mockHandler->shouldReceive('deleteAttendance')
            ->with($id)
            ->once();

        $this->app->instance(HocphiHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\CTSV\HocphiController::class);

        // Mock the URL generator to provide a valid previous URL for redirect()->back()
        $this->app['url']->previous(url('/test-previous'));

        $request = Request::create('/test', 'GET');
        $response = $controller->xoadiemdanh($request, $id);

        $this->assertInstanceOf(\Illuminate\Http\RedirectResponse::class, $response);
        $this->assertEquals(url('/'), $response->getTargetUrl());
    }
}
