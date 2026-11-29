<?php

namespace App\Controller\TCHC;

use App\Controller\Base\AbstractTCHCController;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Handler\TCHC\ExcelHandler;
use App\Imports\UsersImport;

class ExcelController extends AbstractTCHCController
{
    protected $handler;

    public function __construct(ExcelHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function view()
    {
        return view('excel.view');
    }

    public function store(Request $request)
    {
        $file = $request->validate([
            'file_xls' => 'required|file|mimes:xls,xlsx',
        ])['file_xls'];

        $path = $file->getRealPath();
        // return $path;
        $data = Excel::toArray(new UsersImport(), $file);

        $result = [];

        if (!empty($data) && count($data[0])) {
            foreach ($data[0] as $key => $value) {
                try {
                    $this->handler->createUser($value);
                } catch (\Illuminate\Database\QueryException $e) {
                    if (0 === strpos($e->getMessage(), 'SQLSTATE[23000]')) {
                        $result[] = $value['email'] . ' đã tồn tại';
                    }
                }
            }
        }

        if ($result) {
            return ['errors' => $result];
        } else {
            return redirect('/nhanvien');
        }
    }
}
