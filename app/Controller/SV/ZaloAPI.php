<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use Illuminate\Http\Request;
use Zalo\Builder\MessageBuilder;
use Zalo\Zalo;
use Zalo\ZaloEndPoint;
use GuzzleHttp\Client;
use App\Handler\ZaloAPIHandler;
use App\DTO\Zalo\ZaloConnectDTO;
use Exception;

class ZaloAPI extends AbstractSVController
{
    public const BASE_URL = 'https://openapi.zalo.me';
    public const ZALO_ACCESS_TOKEN = 'c0zYIWSCA5-H3sH220uhKPSER5fiJI1BfYzk8rnmScctEKeZHr5PGQKxT5PcNZW2Z04H46jcBcMe83eoD2KCSjz-C3iI87zH-dzIDJyPM4NHHq1KC4PDDVioGcXbS0HWd118FLnGK6x3KaCF1JGBO-WnCG0KTIjcmGCP0JnqKqBQQLKtM2bZ8yugPp8sV4DFsXLR1Jji47hT42qQBLbaQB4TS7XHOLGCqsXYMp5lA3hGA61p2YWgPvOl671WTYmFcpGMJmHcBJFU939r66Gc9_y5O4muT6slC7ub114fLm';
    public const SINHVIEN = 1;
    public const PHUHUYNH = 0;

    public $zalo;
    protected $handler;

    public function __construct(ZaloAPIHandler $handler)
    {
        parent::__construct();
        $config = [
            'app_id' => '58034093286116009',
            'app_secret' => 'X8JdN422NPeU5T71HQq1',
            'callback_url' => 'https://www.callback.com',
        ];
        $this->zalo = new Zalo($config);
        $this->handler = $handler;
    }

    public function linkPage()
    {
        return view('Khach.Zalo.LinkPage');
    }

    public function linkPagePost(Request $request)
    {
        $phone = (int)$request->phone;

        $checkSinhVien = $this->handler->findStudentByPhone($phone);

        if (null != $checkSinhVien) {
            $userData = ZaloAPI::getThongTinNguoiDung($request->phone);
            $userId = $userData['user_id'];

            $dto = new ZaloConnectDTO($checkSinhVien->masv, $userId);
            $this->handler->upsertZaloConnect($dto);
            $this->guiTinNhanText($userId, 'Tài khoản của bạn đã được kết nối với Zalo OA');

            return 'Đã được cập nhật';
        } else {
            return 'Số điện thoại chưa được đăng kí trên hệ thống. Vui lòng kiểm tra lại!';
        }
    }

    public function guilienKetTaiKhoan($uid)
    {
        $msgBuilder = new MessageBuilder('list');
        $msgBuilder->withUserId($uid);
        $msgBuilder->withText('Hehe');

        $actionOpenUrl = $msgBuilder->buildActionOpenURL(route('zalo.linkpage'));
        $msgBuilder->withElement('Liên kết với OA', 'https://lh3.googleusercontent.com/proxy/VsefwbMr0Dbl8BZ8-V_P37ogR3kDTlPcvg-9pk3nqTD4ldADR2pZo5kHxuZ7i9uLi00NN__nmD7BUbeBcitt-ky0ETdixTzj3iF9yJz15Dugvzq7', 'Để tra cứu thông tin bạn cần phải liên kết với VKU OA. Ấn vào đây tiến hành để liên kết', $actionOpenUrl);

        $actionOpenSMS = $msgBuilder->buildActionOpenURL('https://google.com');
        $msgBuilder->withElement('Trợ giúp', 'https://firebasestorage.googleapis.com/v0/b/myvku-e6298.appspot.com/o/faqs.png?alt=media&token=6ab31658-89f2-4cd7-bebe-982470bca4b0', '', $actionOpenSMS);

        $msgList = $msgBuilder->build();
        $response = $this->zalo->post(ZaloEndpoint::API_OA_SEND_MESSAGE, self::ZALO_ACCESS_TOKEN, $msgList);
        $result = $response->getDecodedBody(); // result

        return $result;
    }

    public function getDanhSachTheoDoi()
    {
    }

    public function guiTinNhanText($userId, $content)
    {
        $msgBuilder = new MessageBuilder('text');
        $msgBuilder->withUserId($userId);
        $msgBuilder->withText($content);

        $msgText = $msgBuilder->build();
        // send request
        $response = $this->zalo->post(ZaloEndpoint::API_OA_SEND_MESSAGE, self::ZALO_ACCESS_TOKEN, $msgText);
        $result = $response->getDecodedBody(); // result

        return $result;
    }

    public function chamSocPhuHuynh($userId)
    {
        $msgBuilder = new MessageBuilder('list');
        $msgBuilder->withUserId($userId);
        $msgBuilder->withText('');

        $actionOpenUrl = $msgBuilder->buildActionOpenURL('http://www.vku.udn.vn');
        $msgBuilder->withElement('Đại học CNTT và Truyền thông Việt Hàn', 'http://vku.udn.vn/nhaphoc2020/thutuc_nhaphoc.jpg', 'Trang chủ', $actionOpenUrl);

        $actionQueryShow = $msgBuilder->buildActionQueryShow('Xem điểm sinh viên');
        $msgBuilder->withElement('Xem điểm sinh viên', 'https://firebasestorage.googleapis.com/v0/b/myvku-e6298.appspot.com/o/paper.png?alt=media&token=76404974-e310-45fc-923c-47b8101d6466', '', $actionQueryShow);

        $actionQueryHide = $msgBuilder->buildActionQueryHide('Xem học phí đã đóng');
        $msgBuilder->withElement('Tra cứu học phí', 'https://firebasestorage.googleapis.com/v0/b/myvku-e6298.appspot.com/o/invoice.png?alt=media&token=e84e0019-25a5-4a4d-9095-256beb5716af', '', $actionQueryHide);

        $actionOpenPhone = $msgBuilder->buildActionOpenPhone('0919018791');
        $msgBuilder->withElement('Open Phone', 'https://cdn.iconscout.com/icon/premium/png-256-thumb/phone-275-123408.png', '', $actionOpenPhone);

        $actionOpenSMS = $msgBuilder->buildActionOpenSMS('0919018791', 'sms text');
        $msgBuilder->withElement('Open SMS', 'https://cdn0.iconfinder.com/data/icons/new-design/512/42-Chat-512.png', '', $actionOpenSMS);

        $msgList = $msgBuilder->build();

        $response = $this->zalo->post(ZaloEndpoint::API_OA_SEND_MESSAGE, self::ZALO_ACCESS_TOKEN, $msgList);
        $result = $response->getDecodedBody(); // result

        return $result;
    }

    public function getThongTinNguoiDung($phone)
    {
        $data = [
            'data' => json_encode(['user_id' => $phone]),
        ];
        $response = $this->zalo->get(ZaloEndpoint::API_OA_GET_USER_PROFILE, self::ZALO_ACCESS_TOKEN, $data);
        $userInfo = $response->getDecodedBody();

        if (0 == $userInfo['error']) {
            return $userInfo['data'];
        }

        return false;
    }

    public function requestSharedInfo($uid)
    {
        echo '<hr/>Xin info từ người dùng';
    }

    /**
     * Follow Event
     * @param $data Object Dữ liệu từ hook
     */
    public function followEvent($data)
    {
    }

    public function userSubmitInfoEvent($inputData)
    {
        $data = ['data' => json_encode([
            'user_id' => $inputData->user_id_by_app,
        ])];

        $response = $this->zalo->get(ZaloEndpoint::API_OA_GET_USER_PROFILE, self::ZALO_ACCESS_TOKEN, $data);
        $userInfo = $response->getDecodedBody()['data'];
        $tempPhone = trim($userInfo['shared_info']['phone']);
        $phone = '';

        if (str_starts_with($tempPhone, '84')) {
            $phone = '0' . ltrim($tempPhone, '84');
        } else {
            $phone = $tempPhone;
        }

        $checkSinhVien = $this->handler->findStudentByPhone($phone);

        if (null != $checkSinhVien) {
            $dto = new ZaloConnectDTO($checkSinhVien->masv, $userInfo['user_id']);
            $this->handler->upsertZaloConnect($dto);
            $this->guiTinNhanText($userInfo['user_id'], 'Bạn đã liên kết thành công với Cổng thông tin VKU! Từ bây giờ bạn có thể thực hiện được các chức năng như');
        }
    }

    public function getHocKy($hienhanh)
    {
        // Hiện hành
        $output = null;
        $client = new Client();
        $hockyUrl = config('app.url') . '/api/get_namhochocky';
        $responseHocky = $client->get($hockyUrl)->getBody()->getContents();
        $hockyArray = json_decode($responseHocky);

        if ($hockyArray) {
            if ($hienhanh) {
                foreach ($hockyArray as $key => $item) {
                    if (1 == $item->hienhanh) {
                        return [$item];
                    }
                }
            } else {
                return $hockyArray;
            }
        }

        return null;
    }

    public function traCuuDiem($uid, $masv, $namhoc = null, $hocky = null)
    {
        $tips = '';
        $hocluc = '';
        $client = new Client();

        $diemT4 = config('app.url') . "/api/diem_sv?namhoc=$namhoc&hocky=$hocky&masv=$masv";
        $diemT10 = config('app.url') . "/api/diem_sv_t10?namhoc=$namhoc&hocky=$hocky&masv=$masv";

        $responseT4 = $client->get($diemT4)->getBody()->getContents();
        $responseT10 = $client->get($diemT10)->getBody()->getContents();

        $diem = "🔔🔔🔔 Kết quả học tập của bạn là:\n🔟 Thang 4: " . $responseT4 . "\n" . '4️⃣Thang 10: ' . $responseT10;

        $responseT4 = (float)$responseT4;

        if ($responseT4 > 3.19) {
            $tips = '😇 Bạn đạt học lực giỏi trong kì này. Chúc bạn luôn dồi dào sức khoẻ và luôn đạt được thành tích cao trong học tập';
        } elseif ($responseT4 > 2.2 && $diemT4 < 3.2) {
            $tips = '😎 Bạn đạt học lực khá trong kì này. Chúc bạn luôn dồi dào sức khoẻ và và đạt được thành tích cao hơn trong tương lại nhé';
        } elseif ($responseT4 < 2.2) {
            $tips = '😂 Bạn đạt được học lực trung bình trong học kì này. Bạn cần cố gắng nhiều hơn để đạt được thành tích tốt trong học kì tiếp theo nhé';
        }

        $this->guiTinNhanText($uid, $diem);
        $this->guiTinNhanText($uid, $tips);
    }

    public function traCuuDiemShowList($uid)
    {
        $hocky = $this->getListHocKy();

        if (null != $hocky) {
            foreach ($hocky as $key => $item) {
                // build data
                $msgBuilder = new MessageBuilder('text');
                $msgBuilder->withUserId($uid);

                $msgBuilder->withText('Năm học ' . $item['namhoc']);

                foreach ($item['hocky'] as $key2 => $item2) {
                    $msgBuilder->withButton("Học kỳ $item2->hocky", $msgBuilder->buildActionQueryHide("#tracuudiem|$item2->id|$item2->hocky"));
                }

                $msgText = $msgBuilder->build();
                // send request
                $response = $this->zalo->post(ZaloEndpoint::API_OA_SEND_MESSAGE, self::ZALO_ACCESS_TOKEN, $msgText);
                $result = $response->getDecodedBody(); // result
            }
        }
    }

    //Helper
    public function writeDebugHook($data)
    {
        try {
            file_put_contents('data.json', $data . PHP_EOL, FILE_APPEND);
        } catch (Exception $exception) {
            return;
        }
    }

    //EventSolve
    public function userSendText($data)
    {
        $zaloUid = $data->sender->id;
        $message = $data->message->text;

        if (str_starts_with($message, '#')) {
            switch ($message) {
                case str_starts_with($message, '#tracuudiem'):
                    $sinhvien = $this->handler->findZaloConnectByZaloId($zaloUid);
                    $hocky = null;

                    if (null != $sinhvien) {
                        $chitiet = explode('|', $message);

                        if (3 == count($chitiet)) {
                            $this->traCuuDiem($zaloUid, $sinhvien->masv, $chitiet[1], $chitiet[2]);
                        } elseif (2 == count($chitiet)) {
                            $hocky = $this->getHocKy(1)[0];
                            $this->traCuuDiem($zaloUid, $sinhvien->masv, $hocky->id, $hocky->hocky);
                        } elseif (1 == count($chitiet)) {
                            $this->guiTinNhanText($zaloUid, 'Mời bạn chọn học kì hiện tại');
                            $this->traCuuDiemShowList($zaloUid);
                        }
                    } else {
                        $this->guilienKetTaiKhoan($zaloUid);
                    }
                    break;
                case '#tracuulichhoc':
                    $this->guiTinNhanText($zaloUid, 'Tính năng đang được phát triển!');
                    break;
                case '#tracuuhocphi':
                    $this->guiTinNhanText($zaloUid, 'Tính năng đang được phát triển!');
                    break;
                case '#tracuulichthi':
                    $this->guiTinNhanText($zaloUid, 'Tính năng tra cứu lịch thi đang được phát triển!');
                    break;
                case '#lienket':
                    $sinhvien = $this->handler->findZaloConnectByZaloId($zaloUid);

                    if (null != $sinhvien) {
                        $this->guiTinNhanText($zaloUid, 'Taì khoản của bạn đã được liên kết với VKU OA trước đó!');
                    } else {
                        $this->guilienKetTaiKhoan($zaloUid);
                    }
                    break;
                case '#huongdan':
                    break;
            }
        } else {
            $requestResult = ZaloAPI::aiSolve($message);
            ZaloAPI::guiTinNhanText($zaloUid, $requestResult->response);

            $output = null;

            if ($requestResult) {
                if ($requestResult->type) {
                    $predictResult = $requestResult->class[0][0];
                    $data->message->text = $predictResult; //Ouput: Học phí
                    ZaloAPI::guiTinNhanText($zaloUid, $data->message->text);
                    ZaloAPI::userSendText($data);
                }
            } else {
                $output = 'Đối thoại';
                ZaloAPI::guiTinNhanText($zaloUid, 'Đối thoại');
            }
        }
    }

    // Get dự đoán từ API
    public function aiSolve($msg)
    {
        // Hiện hành
        $output = null;

        $client = new Client();
        $clientUrl = 'http://localhost:5000/predict?msg=' . $msg;
        $responseRaw = $client->get($clientUrl)->getBody()->getContents();
        $predictResult = json_decode($responseRaw);

        return $predictResult;
    }

    // Nhận data từ hook
    public function hook(Request $request)
    {
        $data = json_decode($request->getContent());
        $event = $data->event_name;

        try {
            switch ($event) {
                case 'follow':
                    $this->followEvent($data);
                    break;
                case 'user_submit_info':
                    $this->userSubmitInfoEvent($data);
                    break;
                case 'user_send_text':
                    $this->userSendText($data);
                    break;
            }
        } catch (\Exception $e) {
            $this->writeDebugHook($e);

            return response(200);
        }

        return response(200);
    }

    // Get học kỳ theo nhóm
    public function getListHocKy()
    {
        $hockyList = $this->getHocKy(0);
        $listNamhoc = [];

        foreach ($hockyList as $hocky) {
            $temp = ['namhoc_id' => $hocky->id, 'hocky' => [], 'namhoc' => $hocky->nambatdau . '-' . $hocky->namketthuc];

            foreach ($hockyList as $keyCon => $hockyCon) {
                if ($hockyCon->id == $temp['namhoc_id']) {
                    array_push($temp['hocky'], $hockyCon);
                    unset($hockyList[$keyCon]);
                }
            }
            array_push($listNamhoc, $temp);
        }

        foreach ($listNamhoc as $key => $item) {
            if (0 == count($item['hocky'])) {
                unset($listNamhoc[$key]);
            }
        }

        return $listNamhoc;
    }

    public function test(Request $request)
    {
        return response()->json($this->getListHocKy());
    }
}

/*
 //http://daotao.vku.udn.vn/api/get_namhochocky

//http://daotao.vku.udn.vn/api/diem_sv?namhoc=4&hocky=1&masv=17IT044

//http://daotao.vku.udn.vn/api/diem_sv_t10?namhoc=4&hocky=1&masv=17IT044

//http://daotao.vku.udn.vn/api/gvcn_list

//http://daotao.vku.udn.vn/api/gvcn_list/1

//daotao.vku.udn.vn/api/sv/phbinh.17it2@vku.udn.vn
 *
 * */
