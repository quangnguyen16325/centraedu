<?php

namespace App\Controller;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Handler\Admin\KhaosatHandler;

class KhaosatController extends AbstractAdminController
{
    protected $khaosatHandler;

    public function __construct(KhaosatHandler $khaosatHandler)
    {
        parent::__construct();
        $this->khaosatHandler = $khaosatHandler;
    }

    public function getDSMaukhaosat()
    {
        /** @var \App\Entity\User $authUser */
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $user = $authUser->username;
        $ttGv = $this->khaosatHandler->getGiangVienByUsername($user);
        $ds_mauphieu = $this->khaosatHandler->getDsMauKhaosat();

        return view('admincp.danhgiakhaosat.maukhaosat.list_maukhaosat', compact('ttGv', 'ds_mauphieu'));
    }

    public function getMaukhaosat()
    {
        /** @var \App\Entity\User $authUser */
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $user = $authUser->username;
        $ttGv = $this->khaosatHandler->getGiangVienByUsername($user);

        $context = $this->khaosatHandler->getAdminContext();
        $nhHienhanh = $context['nhHienhanh'];
        $namhoc = $context['namhoc'];

        return view('admincp.danhgiakhaosat.maukhaosat.add_maukhaosat', compact('ttGv', 'namhoc', 'nhHienhanh'));
    }

    public function postMaukhaosat(Request $Request)
    {
        /** @var \App\Entity\User $authUser */
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $user = $authUser->username;
        $ttGv = $this->khaosatHandler->getGiangVienByUsername($user);

        $namhoc = request()->input('namhoc');
        $hocky = request()->input('hocky');

        $this->khaosatHandler->createMauKhaoSat($Request->all());

        return redirect()->route('ad.getDSkhaosat')->with(['flash_level' => 'success', 'flash_message' => 'Tạo mới thành công!']);
    }

    public function getMauphieuDelete($id)
    {
        $this->khaosatHandler->softDeleteMauKhaoSat($id);

        return redirect()->route('ad.getDSkhaosat')->with(['flash_level' => 'success', 'flash_message' => 'Xóa thành công!']);
    }

    public function getCauhoikhaosat($id)
    {
        /** @var \App\Entity\User $authUser */
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $user = $authUser->username;
        $ttGv = $this->khaosatHandler->getGiangVienByUsername($user);
        $cauhoi = $this->khaosatHandler->getCauhoikhaosat();

        $lhpData = $this->khaosatHandler->getLopHocPhanKhaoSat($id);
        $lhp = $lhpData['lhp'];
        $mahocphan = $lhpData['mahocphan'];
        $gv = $lhpData['gv'];

        return view('admincp.danhgiakhaosat.cauhoikhaosat.add_cauhoikhaosat', compact('ttGv', 'cauhoi', 'lhp', 'mahocphan', 'gv', 'id'));
    }

    public function postCauhoikhaosat(Request $Request, $id)
    {
        /** @var \App\Entity\User $authUser */
        $authUser = \Illuminate\Support\Facades\Auth::user();
        $user = $authUser->username;
        $ttGv = $this->khaosatHandler->getGiangVienByUsername($user);

        $traloi = request()->input('traloi');
        $result = [];
        array_walk_recursive($traloi, function ($v) use (&$result) {
            $result[] = $v;
        });
        $traloi = implode(',', $result);
        $idlop = request()->input('idlop');

        $tuluan = request()->input('tuluan');
        $tuluan = implode('][', $tuluan);

        $lhpData = $this->khaosatHandler->getLopHocPhanKhaoSat($idlop);
        $lhp = $lhpData['lhp'];
        $gv = $lhpData['gv'];

        $mauphieu = $this->khaosatHandler->saveTraloiKhaosat([
            'traloi' => $traloi,
            'tuluan' => $tuluan,
            'masv' => $user,
            'idlop' => $idlop,
            'id_gv' => $gv['id'],
            'namhoc' => $lhp['namhoc'],
            'hocky' => $lhp['hocky'],
        ]);

        $this->khaosatHandler->markSvDanhGia($user, (int)$idlop);

        return redirect()->route('sv.getIndex')->with(['flash_level' => 'success', 'flash_message' => 'Đã đánh giá!']);
    }

    /*public function getGTEdit($id) {
        $user = \Illuminate\Support\Facades\Auth::user()->username;
        $ttGv = Giangvien::select('id','hodem','ten')->where('username',$user)->first();

        $giaotrinh = Giaotrinh::findOrFail($id)->toArray();
        return view('gv.giaotrinh.edit_giaotrinh',compact('id','giaotrinh','ttGv'));
    }

    public function postGTEdit(Request $Request,$id) {
        $giaotrinh = Giaotrinh::find($id);
        $giaotrinh->tengiaotrinh = $Request->giaotrinh;
        $giaotrinh->hocphan = $Request->hocphan;
        $giaotrinh->mota = $Request->mota;
        if($Request->hasFile('files')){
            $file = $Request->file('files');
            $destinationPath = base_path() . '/public/upload/gv/giaotrinh/';

            $fileName  = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $fileName2 = $file->getClientOriginalName();
            $extension = $file->getClientOriginalExtension();
            $giaotrinh->link = $fileName2;
            $file->move($destinationPath, $fileName.'.'.$extension);
        }

        $giaotrinh->save();
        return redirect()->route('gv.getDSGiaotrinh')-> with(['flash_level'=>'success','flash_message'=>'Chỉnh sửa thành công!']);
    }*/
}
