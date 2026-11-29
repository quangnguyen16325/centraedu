<?php

namespace App\Controller\TrungTam;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Center\Online\CenterOnlineSessionHandler;
use App\Handler\TrungTam\CenterHomeworkHandler;
use Illuminate\Http\Request;

class CenterHomeworkController extends AbstractAdminController
{
    protected CenterHomeworkHandler $handler;

    public function __construct(CenterHomeworkHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function index(Request $request)
    {
        $lhpId = $request->input('lhp_id');
        $homework = $this->handler->getList($lhpId ? (int)$lhpId : null);
        $classes = app(CenterOnlineSessionHandler::class)->getActiveClasses();
        return view('trungtam.homework.index', compact('homework', 'classes', 'lhpId'));
    }

    public function create()
    {
        $classes = app(CenterOnlineSessionHandler::class)->getActiveClasses();
        return view('trungtam.homework.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate(['center_lhp_id' => 'required|integer', 'tieu_de' => 'required|string']);
        $data = $request->only(['center_lhp_id', 'hocphan_noidung_id', 'tieu_de', 'noi_dung', 'han_nop']);
        $data['created_by'] = session()->get('email');
        $id = $this->handler->create($data);
        return redirect("/admincp/center/bai-tap/{$id}")->with('flash_message', 'Đã tạo bài tập');
    }

    public function show(int $id)
    {
        $summary = $this->handler->getSummary($id);
        if (!$summary['homework']) abort(404);
        return view('trungtam.homework.show', $summary);
    }

    public function update(Request $request, int $id)
    {
        $this->handler->update($id, $request->only(['tieu_de', 'noi_dung', 'han_nop']));
        return back()->with('flash_message', 'Đã cập nhật');
    }

    public function destroy(int $id)
    {
        $this->handler->delete($id);
        return redirect('/admincp/center/bai-tap')->with('flash_message', 'Đã xoá');
    }

    public function grade(Request $request, int $submissionId)
    {
        $request->validate(['diem' => 'required|numeric|min:0|max:10']);
        $this->handler->grade($submissionId, $request->input('diem'), $request->input('nhan_xet'));
        return back()->with('flash_message', 'Đã chấm điểm');
    }
}
