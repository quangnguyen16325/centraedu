<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\AjaxHandler;
use Illuminate\Http\Request;

class AjaxController extends AbstractAdminController
{
    private $handler;

    public function __construct(AjaxHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function searchSvAjax(Request $req)
    {
        if (strlen($req->hoten) < 4) {
            return response('', 204);
        }

        $ketqua = $this->handler->searchStudents($req->hoten);

        $html = '<ul>';
        $i = 0;

        foreach ($ketqua as $t) {
            if (50 == $i) {
                break;
            }
            $html .= "<li><a href='/admincp/nhapvai?masv=" . $t->masv . "' target='_blank'>" . $t->hodem . ' ' . $t->ten . ' (' . $t->tenlop . ')</a></li>';
            $i++;
        }
        $html .= '</ul>';

        return response($html);
    }

    public function searchGvAjax(Request $req)
    {
        if (strlen($req->hoten) < 4) {
            return response('', 204);
        }

        $ketqua = $this->handler->searchTeachers($req->hoten);

        $html = '<ul>';
        $i = 0;

        foreach ($ketqua as $t) {
            if (50 == $i) {
                break;
            }
            $html .= "<li><a href='/admincp/doi?email=" . $t->username . "' target='_blank'>" . $t->chucdanh . ' ' . $t->hodem . ' ' . $t->ten . '</a></li>';
            $i++;
        }
        $html .= '</ul>';

        return response($html);
    }
}
