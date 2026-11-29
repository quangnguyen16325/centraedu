<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Handler\Admin\AutoHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Mockery;
use Illuminate\Foundation\Testing\WithoutMiddleware;

class AutoControllerTest extends TestCase
{
    use WithoutMiddleware;

    public function testGetDSLopHPDiemdanhAutoReturnsView()
    {
        $mockHandler = Mockery::mock(AutoHandler::class);
        $mockHandler->shouldReceive('getNamhocList')->once()->andReturn([]);
        $mockHandler->shouldReceive('getNhHienHanh')->once()->andReturn(['id' => 1, 'hocky' => 1]);

        // AutoHandler::convertDayToVietnamese() is static, let's assume it returns a string
        // We can't easily mock static method without aliasing in \Mockery::mock('alias:App\Handler\Admin\AutoHandler')
        // But since it just does date formatting, we can let it run.

        $mockBuilder = Mockery::mock();
        $mockBuilder->shouldReceive('get')->once()->andReturn(['class1', 'class2']);

        $mockHandler->shouldReceive('buildAttendanceLhpQuery')->once()->andReturn($mockBuilder);
        $mockHandler->shouldReceive('getDiemdanhStatus')->once()->andReturn(false);
        $mockHandler->shouldReceive('getDiemdanhDayDu')->once()->andReturn(false);

        $this->app->instance(AutoHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\AutoController::class);
        $response = $controller->getDSLopHPDiemdanhAuto();

        $this->assertEquals('admincp.diemdanh.ad_dslopdiemdanh_auto', $response->name());
        $this->assertEquals(['class1', 'class2'], $response->getData()['dsLophp']);
    }

    public function testGetPhongRanhReturnsJson()
    {
        $mockHandler = Mockery::mock(AutoHandler::class);
        $mockHandler->shouldReceive('findAvailableRooms')
            ->with('2023-01-01', '1->3', 'all')
            ->once()
            ->andReturn(['room1', 'room2']);

        $this->app->instance(AutoHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\AutoController::class);
        $response = $controller->getPhongRanh('2023-01-01', '1->3');

        $this->assertEquals(json_encode(['room1', 'room2'], JSON_UNESCAPED_UNICODE), $response->getContent());
    }

    public function testGethocvuReadsStorage()
    {
        Storage::fake('public');
        // Define standard fake data for xulyhocvu.json
        // format: [ [something, masv, some_status], ... ]
        $fakeData = [
            [1, '123T', 5],
            [2, '456T', 7], // 7 means not processed
        ];
        Storage::disk('public')->put('config/xulyhocvu.json', json_encode($fakeData));

        $mockHandler = Mockery::mock(AutoHandler::class);
        $this->app->instance(AutoHandler::class, $mockHandler);

        $controller = $this->app->make(\App\Controller\Admin\AutoController::class);
        $request = Request::create('/test', 'GET', ['masv' => '123T']);

        $response = $controller->gethocvu($request);

        $this->assertStringContainsString('đã bị xử lý học vụ', $response->getContent());
    }
}
