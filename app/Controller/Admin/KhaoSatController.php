<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Handler\Admin\KhaosatHandler;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use App\DTO\Admin\Survey\ViecLamStatsDTO;
use App\DTO\Admin\Survey\SurveyQueryDTO;
use App\Helpers\CacheHelper;

class KhaoSatController extends AbstractAdminController
{
    private $handler;

    public function __construct(KhaosatHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function dangkyKhaoSat(): void
    {
    }

    public function addKhaoSat(Request $request, $id): RedirectResponse
    {
        if (!Auth::check() || null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $ttSv = $this->handler->getStudentByEmail(session()->get('email'));

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dto = SurveyQueryDTO::fromRequest($request);
        $khaosat = $this->handler->getActiveSurvey();

        if (!$this->handler->hasExistingSurveyRegistration($khaosat[0]->id, $dto->hp_id ?? $id, $ttSv->masv)) {
            $this->handler->registerSurvey($khaosat[0]->id, $dto->hp_id ?? $id, $ttSv->masv);
        }

        return redirect()->to('/sv/khao-sat/');
    }

    public function batTrangThaiKhaoSat(Request $request, $id): RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $dto = SurveyQueryDTO::fromRequest($request);
        $khaosat = $this->handler->getActiveSurvey();
        $this->handler->enableSurveyStatus($dto->hp_id ?? $id, $khaosat[0]->id);

        return redirect()->to('/admincp/khao-sat/thongkeMoLop/');
    }

    public function removeKhaoSat(Request $request, $id): RedirectResponse
    {
        if (!Auth::check() || null == session()->get('email')) {
            return redirect()->to('/sv/');
        }

        $ttSv = $this->handler->getStudentByEmail(session()->get('email'));

        if (null == $ttSv) {
            session()->put('email', null);

            return redirect()->to('/sv/');
        }

        $dto = SurveyQueryDTO::fromRequest($request);
        $khaosat = $this->handler->getActiveSurvey();
        $this->handler->removeSurveyRegistration($dto->hp_id ?? $id, $ttSv->masv, $khaosat[0]->id);

        return redirect()->to('/sv/khao-sat/');
    }

    public function getThongKeHocGhep(): View|RedirectResponse
    {
        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->buildThongKeHocGhepData($ctx['nhHienhanh']);

        return view('admincp.khaosat.get_thongke_hocghep', compact('thongke') + $ctx);
    }

    public function getThongKeHocGhepChiTiet($id): View|RedirectResponse
    {
        set_time_limit(0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $thongke = $this->handler->buildHocGhepChiTietData($id, $ctx['nhHienhanh']);

        return view('admincp.khaosat.get_thongke_hocghep_chitiet', compact('thongke') + $ctx);
    }

    public function getThongKeMoLop()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $khaosat = $this->handler->getActiveSurvey();

        if ($khaosat->isEmpty()) {
            $thongke = [];

            return view('admincp.khaosat.get_thongke_molop', compact('thongke') + $ctx);
        }

        $thongke = $this->handler->getThongKeMoLop($khaosat[0]->id);

        return view('admincp.khaosat.get_thongke_molop', compact('thongke') + $ctx);
    }

    public function getKhaoSatLHP()
    {
        $ctx = $this->handler->getAdminContext();
        $stats = $this->handler->getSurveyOverviewStats();

        $hocphanIt = $this->handler->getHocPhanByMasv('17IT044');
        $hocphanBa = $this->handler->getHocPhanByMasv('17BA053');

        $khongcan = $this->handler->getKhaoSatHocPhanByLevel(0);
        $khongcanIt = $this->handler->getKhaoSatHocPhanByLevel(0, '17IT044');
        $khongcanBa = $this->handler->getKhaoSatHocPhanByLevel(0, '17BA053');

        $can = $this->handler->getKhaoSatHocPhanByLevel(1);
        $canIt = $this->handler->getKhaoSatHocPhanByLevel(1, '17IT044');
        $canBa = $this->handler->getKhaoSatHocPhanByLevel(1, '17BA053');

        $ratcan = $this->handler->getKhaoSatHocPhanByLevel(2);
        $ratcanIt = $this->handler->getKhaoSatHocPhanByLevel(2, '17IT044');
        $ratcanBa = $this->handler->getKhaoSatHocPhanByLevel(2, '17BA053');

        return view('khaothi.khaosat.ketqua_hocphan', [
            'soluong' => $stats['soluong'],
            'tongsinhvien' => $stats['tongsinhvien'],
            'tonglop' => $stats['tonglop'],
            'nhHienhanh' => $ctx['nhHienhanh'],
            'namhoc' => $ctx['namhoc'],
            'currentWeek' => $this->handler->getCurrentWeek(),
            'khongcan_it' => $khongcanIt,
            'can_it' => $canIt,
            'ratcan_it' => $ratcanIt,
            'khongcan_ba' => $khongcanBa,
            'can_ba' => $canBa,
            'ratcan_ba' => $ratcanBa,
            'hocphan_it' => $hocphanIt,
            'hocphan_ba' => $hocphanBa,
            'khongcan' => $khongcan,
            'can' => $can,
            'ratcan' => $ratcan,
        ]);
    }

    public function getKhaoSatLHPChiTiet(Request $req)
    {
        $ctx = $this->handler->getAdminContext();
        $stats = $this->handler->getSurveyOverviewStats();

        $hocphanIt = $this->handler->getHocPhanByMasv('17IT044');
        $hocphanBa = $this->handler->getHocPhanByMasv('17BA053');

        $dto = SurveyQueryDTO::fromRequest($req);
        $details = $this->handler->getSurveyDetailStats($dto->hp_id ?? $req->hocphan_id);

        return view('khaothi.khaosat.ketqua_hocphan_chitiet', [
            'tenlop' => $details['tenlop'],
            'soluong' => $stats['soluong'],
            'tongsinhvien' => $stats['tongsinhvien'],
            'tonglop' => $stats['tonglop'],
            'nhHienhanh' => $ctx['nhHienhanh'],
            'namhoc' => $ctx['namhoc'],
            'currentWeek' => $this->handler->getCurrentWeek(),
            'khongcan' => $details['khongcan'],
            'can' => $details['can'],
            'ratcan' => $details['ratcan'],
        ]);
    }

    public function getThongKeMoLop2()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $thongke = $this->handler->getThongKeMoLop2Data();

        return view('admincp.khaosat.get_thongke_molop2', compact('thongke'));
    }

    public function thongKeLopHocPhan(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh, $req);

        // Apply request-level overrides for namhoc/hocky filter
        if ($req->namhoc) {
            $nhHienhanh['id'] = $req->namhoc;
        }

        if ($req->hocky) {
            $nhHienhanh['hocky'] = $req->hocky;
        }

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], null, null, true)
            ->orderBy('table_lophocphan.id_gv')
            ->select(KhaosatHandler::CLASS_SELECT_FIELDS)
            ->get();

        $classIds = $dsLophp->pluck('id')->toArray();
        $resultsMap = $this->handler->getKhaoSatResultsMap($classIds);
        $currentWeek = $this->handler->getCurrentWeek();

        return view('khaothi.khaosat.get_thongke_lophocphan', compact('dsLophp', 'nhHienhanh', 'resultsMap', 'currentWeek', 'exclusions') + ['namhoc' => $ctx['namhoc']]);
    }

    public function thongKeLopHocPhanGV(Request $req)
    {
        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $select = $this->handler->getCurrentSemesterForGV(session()->get('email'));

        if ($select) {
            session()->put('namhoc', $select->namhoc);
            session()->put('hocky', $select->hocky);
        }

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh, $req);

        if (isset($nhHienhanh)) {
            $nhHienhanh['id'] = $req->namhoc ?: 5;
        }

        if (isset($nhHienhanh)) {
            $nhHienhanh['hocky'] = $req->hocky ?: 1;
        }

        $ttGv = $this->handler->getTeacherByEmail(session()->get('email'));

        if (null == $ttGv) {
            return redirect()->to('/gv/');
        }

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], $ttGv->id, null, true)
            ->where('table_hocphan.trangthai', 0)
            ->select(KhaosatHandler::CLASS_SELECT_FIELDS)
            ->get();

        $classIds = $dsLophp->pluck('id')->toArray();
        $resultsMap = $this->handler->getKhaoSatResultsMap($classIds);
        $currentWeek = $this->handler->getCurrentWeek();

        return view('gv.khaosat.get_thongke_lophocphan', compact('dsLophp', 'nhHienhanh', 'resultsMap', 'currentWeek', 'exclusions') + ['namhoc' => $ctx['namhoc']]);
    }

    public function thongKeLopHocPhanGVChiTiet(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh);

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], null, $req->id, false)
            ->select(array_merge(KhaosatHandler::CLASS_SELECT_FIELDS_SLIM, ['table_lophocphan.namhoc', 'table_lophocphan.hocky']))
            ->get();

        $ttGv = $this->handler->getTeacherByEmail($email, ['id', 'chucdanh', 'hodem', 'ten', 'email']);

        return view('gv.khaosat.get_thongkechitiet_lophocphan', compact('dsLophp', 'nhHienhanh') + ['namhoc' => $ctx['namhoc'], 'ttGv' => $ttGv, 'req' => $req]);
    }

    public function thongKeLopHocPhanAdminChiTiet(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailadmin') && null == session()->get('emailphutrach') && null == session()->get('emailkhaothi')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh);

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], null, $req->id, false)
            ->select(array_merge(KhaosatHandler::CLASS_SELECT_FIELDS_SLIM, ['table_lophocphan.namhoc', 'table_lophocphan.hocky']))
            ->get();

        if (0 == count($dsLophp)) {
            return redirect()->back();
        }

        $ttGv = [];

        if (count($dsLophp) > 0) {
            $ttGv = $this->handler->getTeacherById((int)$dsLophp[0]->gv_id);
        }
        $nhHienhanh = $ctx['nhHienhanh'];

        $respondents = $this->handler->getDetailedSurveyRespondents($req->id);

        $chiTietData = $this->handler->getThongKeChiTietLopHocPhanData($req->id, $dsLophp, $ttGv);

        return view('admincp.khaosat.get_thongkechitiet_lophocphan', compact('dsLophp', 'nhHienhanh', 'respondents', 'chiTietData') + ['namhoc' => $ctx['namhoc'], 'ttGv' => $ttGv, 'req' => $req]);
    }

    public function taithongKeLopHocPhanGVChiTiet(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('emailgv')) {
            return redirect()->to('/gv/');
        }

        $email = session()->get('email');
        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh);

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], null, $req->id, false)
            ->select(array_merge(KhaosatHandler::CLASS_SELECT_FIELDS_SLIM, ['table_lophocphan.namhoc', 'table_lophocphan.hocky']))
            ->get();

        $ttGv = $this->handler->getTeacherByEmail($email, ['id', 'chucdanh', 'hodem', 'ten', 'email']);

        $tuanhientai = $this->handler->getCurrentWeek();

        $namhoc3 = '';
        $output = '<table>';
        $output .= '<table id="diemd" class="table-striped jambo_table bulk_action">';
        $output .= '<thead><tr><th colspan="3"><h3>KẾT QUẢ KHẢO SÁT SINH VIÊN VỀ LỚP HỌC PHẦN</h3></th></tr></thead><tr><td colspan="3">';
        $output .= 'Học kì: <b>' . ($nhHienhanh['hocky'] ?? null) . '</b> &nbsp;&nbsp;&nbsp;Năm học:  <b>' . $namhoc3 . '</b><br/>';
        $output .= 'Họ và tên giảng viên:	<b>' . $dsLophp[0]->chucdanh . '. ' . $dsLophp[0]->hodem . ' ' . $dsLophp[0]->ten . '</b><br/>Lớp học phần: <b>' . $dsLophp[0]->tenlop . '</b><br/>';

        $stats = $this->handler->calculateSurveyStats($req->id, true, true);

        if ($stats) {
            $studentCount = $this->handler->getStudentCount($req->id);
            $countsv = min($stats['countsv'], $studentCount);
            $tile = $studentCount > 0 ? round(($stats['countsv'] / $studentCount) * 100, 2) : 0;

            if ('' != session()->get('emailkhaothi')) {
                $gvScores = $this->handler->getGvSurveyScores($dsLophp[0]->gv_id, $dsLophp[0]->namhoc, $dsLophp[0]->hocky);
            } else {
                $gvScores = $this->handler->getGvSurveyScores($ttGv->id, $dsLophp[0]->namhoc, $dsLophp[0]->hocky);
            }
            $tongtong = 0;

            foreach ($gvScores as $r) {
                $tongtong += $r->diemtrungbinh;
            }
            $gvAvg = count($gvScores) > 0 ? round($tongtong / count($gvScores), 2) : 0;

            $output .= 'Số SV:' . $countsv . '/' . $studentCount . '</b>		&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Tỉ lệ khảo sát:			<b>';
            $output .= min($tile, 100);
            $output .= '</b><br/>Điểm đánh giá trung bình đối với giảng viên (Trung bình cộng điểm TB các học phần GV đó giảng dạy trong học kì): <b>' . $gvAvg;
            $output .= '</b><br/>Thứ tự xếp hạng đánh giá lớp học phần:	<br/></td></tr><tr style="font-weight:bold;"><td width="1px">STT</td><td>Nội dung tiêu chí</td><td align="center">Điểm TB</td></tr>';
            $output .= '<tr><td colspan="2"><b>Điểm đánh giá trung bình đối với lớp học phần:(trung bình cộng điểm từ 1 đến 17)	</b></td>';
            $output .= '<td align="center"><b style="color: #008000">' . round($stats['diemtb2'] / 17, 2) . ' / 5</b></td></tr>';

            $labels = [
                'Giảng viên trình bày rõ ràng mục tiêu, phương pháp học tập, kiểm tra, đánh giá học phần',
                'Giảng viên trình bày rõ ràng những yêu cầu về năng lực (khả năng) của sinh viên cần phải đạt được sau khi kết thúc học phần',
                'Học phần có giáo trình/bài giảng, tài liệu tham khảo đầy đủ',
                'Giáo trình/bài giảng của học phần được biên soạn rõ ràng và phù hợp với mục tiêu của học phần',
                'Giảng viên đảm bảo giờ lên lớp, nội dung và kế hoạch giảng dạy',
                'Giảng viên sử dụng thời gian trên lớp hiệu quả',
                'Giảng viên giải thích về ý nghĩa và khả năng ứng dụng của kiến thức liên quan đến học phần',
                'Giảng viên thể hiện sự nhiệt tình, tạo điều kiện thuận lợi để  sinh viên tiếp xúc, trao đổi.',
                'Giảng viên khuyến khích suy nghĩ độc lập và ý kiến phản biện của sinh viên, khơi dậy sự thích thú, sự động não của người học',
                'Giảng viên khuyến khích sự hợp tác thông qua làm việc nhóm, tạo nhiều cơ hội để sinh viên học thông qua các hoạt động.',
                'Giảng viên giải đáp kịp thời và thỏa đáng những yêu cầu, vướng mắc của sinh viên trong và ngoài giờ lên lớp.',
                'Giảng viên công bằng và hợp lý trong việc kiểm tra, đánh giá thường xuyên việc học tập của sinh viên',
                'Giảng viên trình bày nội dung học phần rõ ràng, dễ hiểu và lôi cuốn',
                'Giảng viên sử dụng thiết bị, phương tiện hỗ trợ phù hợp để làm tăng hiệu quả giảng dạy',
                'Giảng viên thể hiện tốt tác phong, ứng xử sư phạm',
                'Anh/chị hài lòng với phương pháp giảng dạy của giảng viên',
                'Anh/chị hài lòng với phương pháp kiểm tra, đánh giá thường xuyên của giảng viên',
            ];

            $output .= '<tr><td><b>I</b></td><td colspan="2"><b>Thông tin về học phần</b></td></tr>';

            for ($i = 0; $i < 17; $i++) {
                if (4 === $i) {
                    $output .= '<tr><td><b>II</b></td><td><b>Hoạt động giảng dạy</b></td><td></td></tr>';
                }
                $output .= '<tr><td>' . ($i + 1) . '</td><td>' . $labels[$i] . '</td><td align="center">' . round($stats['trungbinh'][$i] / $stats['countsv'], 2) . '</td></tr>';
            }

            $sections = [
                'a	Về nội dung, cấu trúc của học phần: (độ khó; sự cần thiết; phân phối thời gian , …)',
                'b.	Về giáo trình, tài liệu phục vụ học phần (có đầy đủ, rõ ràng, phù hợp không; có dễ dàng tìm thấy trong thư viện hoặc từ nguồn khác không; có kịp thời cho việc chuẩn bị, ôn tập không,...)',
                'c.	Về hoạt động giảng dạy của giảng viên (sự hấp dẫn, rõ ràng trong truyền đạt; sự hợp lý, công bằng trong kiểm tra, đánh giá; sự nhiệt tình và thân thiện; ưu điểm nổi bật của giảng viên,....)',
                'd.Về cơ sở vật chất phục vụ dạy và học (điều kiện phòng học; chất lượng trang thiết bị trong phòng; hiệu quả đáp ứng của cán bộ phục vụ,…)',
            ];

            $output .= '<tr><td colspan="2"><h3>Các đề xuất cải tiến chất lượng:	</h3></td></tr>';

            foreach ($sections as $idx => $section) {
                $output .= '<tr><td colspan="2"><b>' . $section . '</b>';

                foreach ($stats['tluan'] as $tl) {
                    $parts = explode('][', $tl);

                    if (isset($parts[$idx]) && '' != $parts[$idx]) {
                        $output .= '<br/>- ' . $parts[$idx];
                    }
                }
                $output .= '</td></tr>';
            }
            $output .= '</table>';
        } else {
            $output .= ('Khảo sát chưa được tiến hành, vui lòng quay lại sau');
        }
        $output .= '</div></div></div></table>';

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = danhsach-' . ($dsLophp[0]->tenlop) . '.xls');
        echo $output;
    }

    public function thongKeLopHocPhanChiTiet3(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh, $req);

        $exclusions = $this->handler->getExclusionLists();
        $dsLophp = $this->handler->buildClassListQuery($nhHienhanh, $exclusions['gdtcValues'], $exclusions['doanValues'], null, $req->id)
            ->select(KhaosatHandler::CLASS_SELECT_FIELDS_SLIM)
            ->get();

        $stats = $this->handler->calculateSurveyStats($req->id, true);

        if (!$stats) {
            echo '0/0';

            return;
        }

        $studentCount = $this->handler->getStudentCount($req->id);
        $countsv = min($stats['countsv'], $studentCount);
        echo $countsv . '/' . $studentCount;

        $tile = $studentCount > 0 ? round(($stats['countsv'] / $studentCount) * 100, 2) : 0;
        $this->handler->upsertSurveyResult($req->id, $countsv . '/' . $studentCount, $tile, round($stats['diemtb2'] / 17, 2));
    }

    public function thongKeLopHocPhanChiTiet2(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh);

        $stats = $this->handler->calculateSurveyStats($req->id, false);

        if (!$stats) {
            echo '0/0';

            return;
        }

        $studentCount = $this->handler->getStudentCount($req->id);
        echo $studentCount > 0 ? round(($stats['countsv'] / $studentCount) * 100, 2) : '0/0';
    }

    public function thongKeLopHocPhanChiTiet(Request $req)
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        $ctx = $this->handler->getAdminContext();
        $nhHienhanh = $ctx['nhHienhanh'];
        $this->handler->applySessionOverrides($nhHienhanh);

        $stats = $this->handler->calculateSurveyStats($req->id, true);

        if (!$stats) {
            echo '0/0';

            return;
        }

        echo round($stats['diemtb2'] / 17, 2);
    }

    public function danhsachlopExcel($id)
    {
        $khaosat = $this->handler->getActiveSurvey();
        $lophp = $this->handler->getSurveyExportData($id, $khaosat[0]->id);

        $chitiet = CacheHelper::get('config/sinhvien_chitiet.json');

        foreach ($lophp as $l) {
            foreach ($chitiet as $c) {
                if ($l->masv == $c->masv) {
                    $l->dienthoai = $c->dienthoai;
                }
            }
        }

        $output = '
		<table width="100%" style="font-family: Times !important">
		<tr><td colspan="3" align="center" width="55%">ĐẠI HỌC ĐÀ NẴNG</td><td colspan="3" align="center" width="45%"><b>CỘNG HÒA XÃ HỘI CHỦ NGHĨA VIỆT NAM</b></td></tr>
		<tr><td colspan="3" align="center"><b>TRƯỜNG ĐẠI HỌC CNTT & TT VIỆT - HÀN</b></td><td colspan="3" align="center"><b>Độc lập - Tự do - Hạnh phúc</b></td></tr>
		<tr><td colspan="3" align="center">-----------------***-----------------</td><td colspan="3" align="center">      -------------***-------------</td></tr>
		<tr><td align="center" colspan="7" height="100"><span style=" font-size:15px;" class="title"><b>DANH SÁCH SINH VIÊN YÊU CẦU MỞ LỚP<br/><div style="text-transform: uppercase; font-size:15px;">' . $lophp[0]->tenhocphan . '</div></b></span></td></tr>
		</table><br/>
		<table border="1" style="font-family: Times !important" width="100%">
		<tr><th rowspan="3" width="5%">STT</th><th colspan="7" width="30%">THÔNG TIN SINH VIÊN</th><th rowspan="3" width="40%"><div style="width:200px !important">GHI CHÚ</div></th></tr>
		<tr><th rowspan="2" width="10%">SỐ THẺ</th><th rowspan="2" colspan="2">HỌ VÀ TÊN</th><th rowspan="2" width="9%">NGÀY SINH</th><th rowspan="2" width="5%">LỚP SH</th><th rowspan="2">Email</th><th rowspan="2">Điện thoại</th></tr><tr></tr>';

        $stt = 0;

        foreach ($lophp as $row) {
            $stt++;
            $output .= '<tr><td>' . $stt . '</td><td>' . $row->masv . '</td><td>' . $row->hodem . '</td><td>' . $row->ten . '</td><td>' . $row->ngaysinh . '</td><td>' . $row->tenlop . '</td><td>' . $row->demail . '</td><td>' . $row->dienthoai . '</td><td width="200"></td></tr>';
        }
        $output .= '</table>';

        header('Content-Type: application/xls');
        header('Content-Disposition: attachment; filename = ' . ($lophp[0]->tenhocphan) . '.xls');
        echo $output;
    }

    public function getDSMaSV($id)
    {
        $khaosat = $this->handler->getActiveSurvey();
        $thongke = $this->handler->getMasvList($id, $khaosat[0]->id);

        foreach ($thongke as $k) {
            echo $k->masv . '<br/>';
        }
    }

    public function getTimThoiGian($id)
    {
        $hoc = $this->handler->findTimeThoiGian($id);

        return response()->json($hoc);
        // exit();
    }

    public function getKhaiBaoYTe()
    {
        return view('admincp.khaosat.get_ketqua_khaibaoyte');
    }

    public function adthongkeKhaosatvieclam()
    {
        set_time_limit(0);
        ini_set('max_execution_time', 0);

        if (null == session()->get('email')) {
            return redirect()->to('/admincp/');
        }

        $ctx = $this->handler->getAdminContext();

        $dto1 = new ViecLamStatsDTO();
        $dto1->coviec = 0;
        $thongke1 = $this->handler->getViecLamStats($dto1);

        $dto2 = new ViecLamStatsDTO();
        $dto2->coviec = 1;
        $thongke2 = $this->handler->getViecLamStats($dto2);

        return view('admincp.khaosat.get_thongke_vieclam', compact('thongke1', 'thongke2') + $ctx);
    }
}
