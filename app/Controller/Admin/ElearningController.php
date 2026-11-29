<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use App\Handler\Admin\ElearningHandler;
use Illuminate\Http\Request;

class ElearningController extends AbstractAdminController
{
    private $handler;

    public function __construct(ElearningHandler $handler)
    {
        parent::__construct();
        $this->handler = $handler;
    }

    public function getElearningThieu()
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $data = $this->handler->getClassListings(
            request()->namhoc ?? null,
            request()->hocky ?? null,
            false // without elearning
        );

        return view('admincp.elearning.thieu', $data);
    }

    public function capNhatGiangVien($id)
    {
        $this->handler->updateTeacherOnElearning($id);
    }

    public function xoathanhvien($id)
    {
        $sync = $this->handler->checkElearningSync($id);

        if (count($sync['dsthieu_tren_elearning']) > 0) {
            // TODO: original logic has exit() here
        }

        exit();
    }

    public function getDSEmailPublicElearning($id)
    {
        $this->handler->updateTeacherOnElearning($id);

        $dssvlhp = $this->handler->getStudentEmails($id);
        $hp = $this->handler->getClassElearningInfo($id);

        $elearningid = $hp->id_elearning;
        $ten = $hp->tenlop;
        $gv = $hp->gv;

        $gvData = (object)[];
        $gvData->email = $gv;
        $dssvlhp[] = $gvData;

        $client = new \GuzzleHttp\Client();
        $res = $client->request('GET', 'https://elearning.vku.udn.vn/user/check.php?id=' . $elearningid);
        $dselearning = json_decode($res->getBody()->getContents());

        if (count((array)$hp) > 0) {
            return view('admincp.elearning.ad_dselearning', compact('elearningid', 'gv', 'ten', 'dssvlhp', 'dselearning'));
        }

        return '';
    }

    public function getCheckStatus($id)
    {
        $this->handler->updateTeacherOnElearning($id);
        $sync = $this->handler->checkElearningSync($id);

        $dsDeu = $sync['ds_deu_elearning'];
        $dsthieu = $sync['dsthieu_tren_elearning'];

        if ((0 == count($dsDeu) || '' == ($dsDeu[0] ?? '')) && 0 == count($dsthieu)) {
            echo 1;
        } elseif ((count($dsDeu) > 0 && '' != ($dsDeu[0] ?? '')) && 0 == count($dsthieu)) {
            echo 2;
        } elseif ((0 == count($dsDeu) || (count($dsDeu) > 0 && '' == ($dsDeu[0] ?? ''))) && count($dsthieu) > 0) {
            echo 3;
        } else {
            echo 2;
        }
    }

    public function getDSLopHP(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $data = $this->handler->getClassListings(
            $req->namhoc ?? null,
            $req->hocky ?? null,
            true // with elearning
        );

        return view('admincp.elearning.ad_dslophocphan', $data);
    }

    public function getDSLopHP2(Request $req)
    {
        ini_set('max_execution_time', 0);
        set_time_limit(0);

        $data = $this->handler->getClassListings(
            $req->namhoc ?? null,
            $req->hocky ?? null,
            true
        );

        foreach ($data['dsLophp'] as $item) {
            if ('0' == $item->id) {
                continue;
            }

            usleep(2);
            $dssvlhp = $this->handler->getStudentEmails($item->id);
            $hp = $this->handler->getClassElearningInfo($item->id);
            $elearningid = $hp->id_elearning;
            $gv = $hp->gv;

            $gvData = (object)[];
            $gvData->email = $gv;
            $dssvlhp[] = $gvData;

            if ('0' == $elearningid) {
                echo "<span><a style='color: red' target='_blank' href='" . url('/admincp/danh-sach-email-elearning/' . $item->id) . "'>Chưa có Elearning ID</a></span><br/>";
                continue;
            }

            try {
                $sync = $this->handler->checkElearningSync($item->id);
                $dsDeu = $sync['ds_deu_elearning'];
                $dsthieu = $sync['dsthieu_tren_elearning'];

                $this->handler->updateTeacherOnElearning($item->id);

                if ((0 == count($dsDeu) || '' == ($dsDeu[0] ?? '')) && 0 == count($dsthieu)) {
                    // OK - no output
                } else {
                    if ((count($dsDeu) > 0 && '' != ($dsDeu[0] ?? '')) && 0 == count($dsthieu)) {
                        echo "<span><a style='color: red' target='_blank' href='" . url('/admincp/danh-sach-email-elearning/' . $item->id) . "'>Gặp vấn đề</a></span><br/>";
                    } elseif ((0 == count($dsDeu) || (count($dsDeu) > 0 && '' == ($dsDeu[0] ?? ''))) && count($dsthieu) > 0) {
                        echo "<span><a style='color: orange' target='_blank' href='" . url('/admincp/danh-sach-email-elearning/' . $item->id) . "'>Dư</a></span><br/>";
                    } elseif (count($dsDeu) > 0 && count($dsthieu) > 0) {
                        echo "<span><a style='color: red' target='_blank' href='" . url('/admincp/danh-sach-email-elearning/' . $item->id) . "'>Gặp vấn đề</a></span><br/>";
                    }
                }
            } catch (\Exception $e) {
                echo 'Lỗi';
                continue;
            }
        }
    }

    public function mappingElearning(Request $req, $id)
    {
        $this->handler->mapElearningId($id, $req->id_elearning);
    }

    public function ajaxPost()
    {
        $url = 'https://elearning.vku.udn.vn/local/bulkenrol/index.php';

        $fields = [
            'id' => 1236,
            'sesskey' => 'yrEJfgLJzl',
            '_qf__local_bulkenrol_bulkenrol_form' => '1',
            'usermails' => 'natuan@vku.udn.vn',
            'submitbutton' => 'Ghi danh người dùng',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($fields));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        echo curl_exec($ch);
    }
}
