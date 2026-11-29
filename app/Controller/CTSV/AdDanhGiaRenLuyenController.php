<?php

namespace App\Controller\CTSV;

use App\Controller\Base\AbstractCTSVController;
use App\Handler\CTSV\AdDanhGiaRenLuyenHandler;
use App\Imports\RenLuyenImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\DTO\CTSV\TrainingEvaluationDTO;

class AdDanhGiaRenLuyenController extends AbstractCTSVController
{
    protected $handler;

    public function __construct(AdDanhGiaRenLuyenHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function danhGiaRenLuyenView()
    {
        return view('ctsv.diemrenluyen.Index');
    }

    public function getGoogleFile($filename, $dir = '/')
    {
        $recursive = false; // Get subdirectories also?
        $contents = collect(Storage::cloud()->listContents($dir, $recursive));

        $file = $contents
            ->where('type', '=', 'file')
            ->where('filename', '=', pathinfo($filename, PATHINFO_FILENAME))
            ->where('extension', '=', pathinfo($filename, PATHINFO_EXTENSION))
            ->first(); // there can be duplicate file names!

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('google');
        $url = $disk->url($file['path']);

        return $url;
    }

    public function getExcel(Request $request)
    {
        $array = Excel::toArray(new RenLuyenImport(), $request->file('excel_file'));

        // Use handler to get semester list
        $listhocky = $this->handler->getAllHocKy();

        $result = $this->handler->processExcelImport($array, $listhocky);

        // Lưu tạm dữ liệu vào session
        session(['excel_data' => $result['excel_data']]);
        session(['hocky_data' => $result['hocky_data']]);

        return view('ctsv.diemrenluyen.tuychinhnhap')->with([
            'array_hocky' => $result['hocky_data'],
            'array_lop' => $result['array_lop'],
        ]);
    }

    public function commitData(Request $request)
    {
        //Lấy dữ liệu tạm từ session
        $excelData = session('excel_data');
        $hockyData = session('hocky_data');

        $dto = TrainingEvaluationDTO::fromRequest($request);

        // Cast object to array if needed, though foreach works on objects too in PHP,
        // but handler expects array access for 'namhoc'/'hocky'
        $hockyDataArray = json_decode(json_encode($hockyData), true);

        $result = $this->handler->processExcelData($excelData, $hockyDataArray, $dto->capnhat);

        return view('ctsv.diemrenluyen.index', $result);
    }

    public function xemDiemRenluyen(Request $request, $lopId)
    {
        $dto = TrainingEvaluationDTO::fromRequest($request);
        $dto->lop_id = $lopId;

        // Lấy danh sách học kỳ
        $danhsachhocky = $this->handler->getDanhSachHocKyByLop($dto);

        // Lấy kết quả theo lớp và năm học
        $ketquadanhgia = $this->handler->getKetQuaDanhGia($dto);

        return view('ctsv.diemrenluyen.index')->with([
            'lop' => $lopId,
            'namhoc' => $dto->namhoc,
            'lop_dangchon' => $request->lop, // Keep original request input for compatibility if needed in view
            'danhsach' => $ketquadanhgia,
            'selected_namhoc' => $dto->namhoc,
            'selected_hocky' => $dto->hocky,
        ]);
    }
}
