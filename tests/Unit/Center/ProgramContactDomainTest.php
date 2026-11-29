<?php

namespace Tests\Unit\Center;

use App\Services\Center\ProgramContactService;
use Illuminate\Http\Request;
use Tests\TestCase;

class ProgramContactDomainTest extends TestCase
{
    /**
     * Show Kotora contact details on the Kotora domain.
     *
     * @return void
     */
    public function testKotoraContactDetails(): void
    {
        $this->app->instance('request', Request::create('https://kotora.edu.vn/admincp/center/chuong-trinh/1'));

        $items = (new ProgramContactService())->getContactGroups()[0]['items'];

        $this->assertSame('kotora.edu.vn', $items[0]['value']);
        $this->assertSame('https://kotora.edu.vn/', $items[0]['link']);
        $this->assertSame('0886026996', $items[1]['value']);
        $this->assertSame('tel:0886026996', $items[1]['link']);
        $this->assertSame('support@kotora.edu.vn', $items[2]['value']);
        $this->assertStringContainsString('to=support%40kotora.edu.vn', $items[2]['link']);
    }

    /**
     * Keep Edura contact details on the Edura domain.
     *
     * @return void
     */
    public function testEduraContactDetails(): void
    {
        $this->app->instance('request', Request::create('https://thithu.edura.edu.vn/admincp/center/chuong-trinh/1'));

        $items = (new ProgramContactService())->getContactGroups()[0]['items'];

        $this->assertSame('edura.edu.vn', $items[0]['value']);
        $this->assertSame('https://edura.edu.vn/', $items[0]['link']);
        $this->assertSame('0375109169', $items[1]['value']);
        $this->assertSame('tel:0375109169', $items[1]['link']);
        $this->assertSame('ph********@edura.vn', $items[2]['value']);
        $this->assertStringContainsString('to=phongdaotao%40edura.vn', $items[2]['link']);
    }
}
