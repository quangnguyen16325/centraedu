<?php

namespace App\Controller\GV;

use App\Controller\Base\AbstractGVController;
use App\Handler\GV\TKBHandler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\DTO\GV\GVAttendanceQueryDTO;
use App\Helpers\CacheHelper;

class TKBController extends AbstractGVController
{
    public function __construct(
        private readonly TKBHandler $handler
    ) {
        parent::__construct();
    }

    public function getTKB(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $email = $request->email ?? session()->get('email');

        $data = $this->handler->getScheduleData($email, $dto->tuan, $dto);

        if (isset($data['error']) && 'not_found' == $data['error']) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        $lophocphan = $data['lophocphan'];
        $namhoc = $data['namhoc'];
        $ttGv = $data['ttGv'];
        $nhHienhanh = $data['nhHienhanh'];
        $baonghi = $data['baonghi'];
        $lopdoan = $data['lopdoan'];
        $monbitrung = $data['monbitrung'];
        $baobu2 = $data['baobu2'];
        $tuanhientai = $data['tuanhientai'];

        $option = CacheHelper::get('config/option.json');

        return view('gv.thoikhoabieu.tkb', compact('lophocphan', 'namhoc', 'baonghi', 'lopdoan', 'monbitrung', 'baobu2', 'tuanhientai', 'option') + ['ttGv' => $ttGv, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBAjax(Request $request)
    {
        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $email = $request->email ?? session()->get('email');

        $data = $this->handler->getScheduleData($email, $dto->tuan, $dto);

        if (isset($data['error'])) {
            return response()->json(['error' => $data['error']]);
        }

        $lophocphan = $data['lophocphan'];
        $namhoc = $data['namhoc'];
        $nhHienhanh = $data['nhHienhanh'];
        $baonghi = $data['baonghi'];
        $monbitrung = $data['monbitrung'];
        $baobu2 = $data['baobu2'];
        $tuanhientai = $data['tuanhientai'];

        return view('gv.thoikhoabieu.tkb_ajax', compact('lophocphan', 'namhoc', 'baonghi', 'monbitrung', 'baobu2', 'tuanhientai') + ['nhHienhanh' => $nhHienhanh]);
    }

    public function getToanBoTKB(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $email = $request->email ?? session()->get('email');

        $data = $this->handler->getToanBoTKBData($email, $dto);
        $namhoc = $data['namhoc'];
        $nhHienhanh = $data['nhHienhanh'];
        $ttGv = $data['ttGv'];

        if (null == $ttGv) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        $tuanhientai = $dto->tuan ?? 0;

        return view('gv.thoikhoabieu.tkb_toanbo', compact('namhoc', 'tuanhientai', 'email') + ['ttGv' => $ttGv, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBToanKhoa(Request $req)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($req);
        $email = session()->get('email');

        $namhoc = $this->handler->getNamHocList();
        $context = $this->handler->applySessionOverrides($dto);
        $nhHienhanh = (object)$context;

        $data = $this->handler->getTKBToanKhoaData(
            $email,
            $nhHienhanh,
            $req->thu,
            $req->giangvien,
            $req->hocphan,
            $req->sapxep
        );

        $ttGv = $data['ttGv'];

        if (null == $ttGv) {
            session()->put('email', null);

            return redirect()->to('/gv/');
        }

        $dsLophp = $data['dsLophp'];

        return view('gv.thoikhoabieu.tkb_toankhoa', compact('namhoc') + ['ttGv' => $ttGv, 'dsLophp' => $dsLophp, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBLichGap(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $namhoc = $this->handler->getNamHocList();
        $context = $this->handler->applySessionOverrides($dto);
        $nhHienhanh = (object)$context;

        $email = session()->get('email');

        $data = $this->handler->getLichGapData($email, $nhHienhanh);

        if (isset($data['error'])) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        $ttGv = $data['ttGv'];
        $dsLophp = $data['dsLophp'];

        $metrics = $this->handler->getLichGapMetrics($dsLophp);
        $namhoc2 = $metrics['namhoc2'];
        $soluong_map = $metrics['soluong_map'];
        $doan_map = $metrics['doan_map'];

        return view('gv.thoikhoabieu.tkb_dangkylichgap', compact('namhoc', 'namhoc2', 'soluong_map', 'doan_map') + ['dsLophp' => $dsLophp ?? null, 'ttGv' => $ttGv, 'nhHienhanh' => $nhHienhanh]);
    }

    public function getTKBFull(Request $request)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $dto = GVAttendanceQueryDTO::fromRequest($request);
        $email = session()->get('email');

        $data = $this->handler->getFullScheduleData($email, $dto);

        if (isset($data['error']) && 'not_found' == $data['error']) {
            Auth::logout();
            session()->flush();
            session()->regenerate();

            return redirect()->guest(('/gv'));
        }

        $dsLophp = $data['dsLophp'];
        $namhh = $data['namhh'];
        $namhoc = $data['namhoc'];
        $ttGv = $data['ttGv'];
        $nhHienhanh = $data['nhHienhanh'];
        $baonghi2 = $data['baonghi2'];
        $baobu2 = $data['baobu2'];
        $tuanhientai = $data['tuanhientai'];

        $doanCountMap = $data['doanCountMap'] ?? [];
        $studentEmailMap = $data['studentEmailMap'] ?? [];

        $option = CacheHelper::get('config/option.json');

        return view('gv.diemdanh.lophocphan', compact('namhoc', 'baonghi2', 'baobu2', 'tuanhientai', 'option', 'doanCountMap', 'studentEmailMap') + ['dsLophp' => $dsLophp, 'namhh' => $namhh, 'ttGv' => $ttGv, 'nhHienhanh' => $nhHienhanh]);
    }
}
