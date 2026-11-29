<?php

namespace App\Controller;


use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FileController extends Controller
{
    /**
     * @return BinaryFileResponse
     *
     */
    public function downloadTemplate()
    {
        $filePath = base_path('FileImport/file_import_cau_hoi.xlsx');

        if (!file_exists($filePath)) {
            abort(404, 'File không tồn tại');

        }
        return response()->download($filePath, 'file_import_cau_hoi.xlsx');
    }
}