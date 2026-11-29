<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use Illuminate\Http\Request;
use App\Helpers\NamHocHelper;
use App\Controller\Admin\AdminPreferenceController;

class AdminPreferenceControllerTest extends TestCase
{
    /**
     * Test setNamHocPreference returns error if missing parameters.
     *
     * @return void
     */
    public function testSetNamHocPreferenceMissingParameters()
    {
        $controller = $this->app->make(AdminPreferenceController::class);
        $request = Request::create('/test', 'POST', []);

        $response = $controller->setNamHocPreference($request);

        $this->assertEquals(400, $response->getStatusCode());
        $this->assertFalse($response->getData()->success);
    }

    /**
     * Test setNamHocPreference calls helper and returns success.
     *
     * @return void
     */
    public function testSetNamHocPreferenceSuccess()
    {
        $namhocId = 5;
        $hocky = 1;

        // Since NamHocHelper uses static methods, we can't easily mock it without additional tools (like alias mocking).
        // However, we can still test the controller's logic. If NamHocHelper writes to session as its implementation,
        // we can assert the session was changed, OR we just assert the controller returns the correct JSON structure for now.
        // Let's assert the JSON structure.

        $request = Request::create('/test', 'POST', [
            'namhoc_id' => $namhocId,
            'hocky' => $hocky,
        ]);

        $controller = $this->app->make(AdminPreferenceController::class);

        $response = $controller->setNamHocPreference($request);

        $this->assertEquals(200, $response->getStatusCode());
        $this->assertTrue($response->getData()->success);
        $this->assertEquals($namhocId, $response->getData()->data->namhoc_id);
        $this->assertEquals($hocky, $response->getData()->data->hocky);
    }
}
