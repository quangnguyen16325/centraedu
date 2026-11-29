<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;

class SignController extends AbstractGVController
{
    public function saveSign()
    {
        //CHECK DANG NHAP
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $fileName = 'screenshot.png';
        $img = $_POST['data'];
        $img = str_replace('data:image/png;base64,', '', $img);
        $img = str_replace(' ', '+', $img);
        $fileData = base64_decode($img);
        file_put_contents($fileName, $fileData);
    }
}
