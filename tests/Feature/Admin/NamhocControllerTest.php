<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Controller\Admin\NamhocController;

class NamhocControllerTest extends TestCase
{
    /**
     * Test NamhocController is instantiable
     * As it is largely an empty class extending AbstractAdminController,
     * basic instantiation test is sufficient here.
     *
     * @return void
     */
    public function testControllerInstantiatesCorrectly()
    {
        $controller = $this->app->make(NamhocController::class);
        $this->assertInstanceOf(NamhocController::class, $controller);
    }
}
