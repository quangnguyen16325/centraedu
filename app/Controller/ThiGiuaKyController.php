<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\ThiGiuaKyHandler;
use App\DTO\ThiGiuaKy\MidTermSearchDTO;

class ThiGiuaKyController extends AbstractAdminController
{
    protected $handler;

    public function __construct(ThiGiuaKyHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function timgioitinh()
    {
        return view('thigiuaky');
    }

    /**
     * @param Request $req
     * @property string $BookName
     * @property string $Sex
     */
    public function batdautim(Request $req)
    {
        $dto = MidTermSearchDTO::fromRequest($req);

        $result = $this->handler->searchStudentsByNameAndGender($dto);

        $i = 0;

        foreach ($result as $ten) {
            echo ++$i . ' ';
            echo $ten->hodem . ' ' . $ten->ten . '<br/>';
        }
    }
}
