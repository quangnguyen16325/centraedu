<?php

namespace Tests\Feature\Admin\Search;

use Tests\TestCase;
use App\Service\Admin\SearchService;
use Illuminate\Http\Request;
use Illuminate\Foundation\Testing\WithoutMiddleware;
use Mockery;

class SearchControllerTest extends TestCase
{
    use WithoutMiddleware;

    protected $searchService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->searchService = Mockery::mock(SearchService::class);
        $this->app->instance(SearchService::class, $this->searchService);
    }

    public function testSearchStudentsReturnsEmptyWhenNoQuery()
    {
        $request = new Request(['hoten' => '']);
        $controller = $this->app->make(\App\Controller\Admin\Search\SearchController::class);
        $response = $controller->searchStudents($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEmpty($response->getContent());
    }

    public function testSearchStudentsReturnsHtmlWithResults()
    {
        $mockStudents = collect([
            (object)['masv' => '20222222', 'hodem' => 'Nguyen Van', 'ten' => 'A', 'tenlop' => 'CNTT K20'],
        ]);

        $this->searchService->shouldReceive('searchStudents')
            ->with('Nguyen')
            ->once()
            ->andReturn(['results' => $mockStudents]);

        $request = new Request(['hoten' => 'Nguyen']);
        $controller = $this->app->make(\App\Controller\Admin\Search\SearchController::class);
        $response = $controller->searchStudents($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('<ul>', $response->getContent());
        $this->assertStringContainsString('Nguyen Van A', $response->getContent());
    }

    public function testSearchStudentsReturnsEmptyWhenNoResults()
    {
        $this->searchService->shouldReceive('searchStudents')
            ->with('XYZ')
            ->once()
            ->andReturn(['results' => collect([])]);

        $request = new Request(['hoten' => 'XYZ']);
        $controller = $this->app->make(\App\Controller\Admin\Search\SearchController::class);
        $response = $controller->searchStudents($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEmpty($response->getContent());
    }

    public function testSearchTeachersReturnsEmptyWhenNoQuery()
    {
        $request = new Request(['hoten' => '']);
        $controller = $this->app->make(\App\Controller\Admin\Search\SearchController::class);
        $response = $controller->searchTeachers($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertEmpty($response->getContent());
    }

    public function testSearchTeachersReturnsHtmlWithResults()
    {
        $mockTeachers = collect([
            (object)['email' => 'gv@vku.udn.vn', 'chucdanh' => 'TS', 'hodem' => 'Tran Thi', 'ten' => 'B'],
        ]);

        $this->searchService->shouldReceive('searchTeachers')
            ->with('Tran')
            ->once()
            ->andReturn(['results' => $mockTeachers]);

        $request = new Request(['hoten' => 'Tran']);
        $controller = $this->app->make(\App\Controller\Admin\Search\SearchController::class);
        $response = $controller->searchTeachers($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertStringContainsString('<ul>', $response->getContent());
        $this->assertStringContainsString('Tran Thi B', $response->getContent());
    }
}
