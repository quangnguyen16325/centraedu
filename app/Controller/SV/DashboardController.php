<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\DashboardHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends AbstractSVController
{
    protected $handler;

    public function __construct(DashboardHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    // Main dashboard view
    public function get(Request $req)
    {
        // Delegates to handler which contains original logic
        return $this->handler->getDashboard($req);
    }

    // Full TKB view
    public function getFullTKB()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        if (null == $email) {
            return redirect()->to('/sv/');
        }
        // Handler handles the rest, passing request and email
        return $this->handler->getTKBFull(request(), $email);
    }

    // Retrieve class list for a student
    public function getLopHocPhan()
    {
        if (!Auth::check() && null == session()->get('email')) {
            return redirect()->to('/sv/');
        }
        $email = session()->get('email');

        return $this->handler->getLopHocPhan($email);
    }

    // Detailed schedule for a class
    public function getLichTrinh($id)
    {
        $email = session()->get('email');

        return $this->handler->getLichTrinh($id, $email);
    }

    // Full schedule for all courses
    public function getTKBToanKhoa(Request $req)
    {
        $email = session()->get('email');

        return $this->handler->getTKBFull($req, $email);
    }

    // Exam schedule view
    public function getLichThi()
    {
        $email = session()->get('email');
        $id = request('id'); // assuming id passed as query parameter

        return $this->handler->getLichThiDetails($email, $id);
    }

    // Complete schedule for all departments
    public function getToanBoTKB()
    {
        $email = session()->get('email');
        // Handler can reuse existing logic; for brevity we call the same method as getFullTKB
        return $this->handler->getTKBFull(request(), $email);
    }
}
