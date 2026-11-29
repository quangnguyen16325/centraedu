<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use Illuminate\Support\Facades\Auth;
use App\Handler\GV\LienheHandler;

class LienheController extends AbstractGVController
{
    private $handler;

    public function __construct(LienheHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getlienheGV()
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');

        if (null != $email) {
            $ttGv = $this->handler->getGiangVienByEmail($email);

            if (null == $ttGv) {
                Auth::logout();
                session()->flush();
                session()->regenerate();

                return redirect()->guest(('/gv'));
            }
        } else {
            $user = Auth::user()->username;
            $ttGv = $this->handler->getGiangVienByUsername($user);
        }

        $ttGvs = $this->handler->getAllGiangVienContacts();

        return view('gv.lienhe.gv_lienhe', compact('ttGv', 'ttGvs'));
    }
}
