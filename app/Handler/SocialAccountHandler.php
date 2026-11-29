<?php

namespace App\Handler;

use App\Entity\Giangvien;
use App\Entity\NamhocHockyHienhanh;
use App\Handler\Api\AuthHandler;
use App\Helpers\CacheHelper;
use App\Helpers\Helper;
use App\Model\UserPermission;
use App\Service\GiangvienService;
use App\Services\TlsCertificateResolver;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Storage;

class SocialAccountHandler
{
    private const FLAG_EMAIL = 'email';
    private const FLAG_ADMIN = 'admin';

    private GiangvienService $giangvienService;

    public function __construct(GiangvienService $giangvienService)
    {
        $this->giangvienService = $giangvienService;
    }

    /**
     * Build a TLS-verified Guzzle HTTP client for Socialite OAuth callbacks.
     *
     * @return Client
     */
    public function createOAuthHttpClient(): Client
    {
        return new Client(['verify' => TlsCertificateResolver::verifyOption()]);
    }

    /**
     * Get user preferences (semester/year) by email
     *
     * @param string $email
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public function getUserPreferences($email)
    {
        return NamhocHockyHienhanh::query()->select('namhoc', 'hocky')
            ->where('email', $email)
            ->get();
    }

    /**
     * Check if teacher email exists in database
     *
     * @param string $email
     * @return Giangvien|null
     */
    public function checkTeacherEmailExists($email)
    {
        return $this->giangvienService->findByEmail($email, ['id']);
    }

    /**
     * Get Giangvien details by email
     *
     * @param string $email
     * @return Giangvien|null
     */
    public function getGiangVienByEmail($email)
    {
        return $this->giangvienService->findByEmail($email);
    }

    /**
     * Process social login callback business logic and return redirect URL.
     *
     * @param string $provider
     * @param object $user
     * @param string|null $previous
     *
     * @return string
     */
    public function processSocialCallback(string $provider, object $user, ?string $previous): string
    {
        $email = $user->getEmail();
        $nhHienhanh = CacheHelper::get('config/namhh.json');

        $noidung = <<<EOF
					Học kỳ 2 năm học 2021-2022 đã bắt đầu từ ngày 27/12/2021, Quý thầy cô, sinh viên có thể chọn <b>học kỳ hiện hành</b> (ở góc phải) để tương tác nhằm phục vụ giảng dạy, học tập.<br/>
					<b>* Hình thức giảng dạy, học tập</b><br/>

- Từ ngày 27/12/2021 đến ngày 23/01/2022: Giảng dạy - học tập trực tuyến.
<br/>
- Từ ngày 07/02/2022 đến hết học kỳ: Giảng dạy - học tập trực tiếp.
<br/>
<br/>
<b>* Thời gian bắt đầu học và thời khóa biểu các lớp học phần</b>
<br/>
- Khóa học 2018, 2019, 2020 bắt đầu học từ tuần 22 ngày 27/12/2021; Khóa học 2021 bắt đầu học từ tuần 30 (ngày 21/02/2022).
<br/>
<br/>
- Giảng viên và sinh viên đăng nhập vào trang website đào tạo của Trường <a href="'.env('APP_URL').'">'.env('APP_URL').'</a> để theo dõi thời khóa biểu các lớp học phần học kỳ 2, năm học 2021-2022.
EOF;

        if ($previous && false !== strpos($previous, '/sv')) {
            $authHandler = app(AuthHandler::class);
            $result = $authHandler->attemptSocialLogin(
                $provider,
                $user->getId(),
                $email,
                $user->getName(),
                $user->getAvatar()
            );

            $student = $result['authenticatable'] ?? null;
            $email = $student ? $student->email : $email;

            session()->put('email', $email);

            if ($student && !empty($student->is_center)) {
                session()->put('masv', $student->masv);
                session()->put('is_center_sv', true);
                session()->put('hodem_sv', $student->hodem ?? '');
                session()->put('ten_sv', $student->ten ?? '');
            }

            session()->forget([
                'emailgv', 'emailtv', 'emailkhaothi', 'emailthanhtra',
                'emailctsv', 'emailkhoa', 'emailbgh', 'emailadmin',
            ]);
            session()->put('flash_message', null);

            $masvHc = CacheHelper::get('config/xulyhocvu.json');

            if ($masvHc) {
                foreach ($masvHc as $m) {
                    if ($email == $m[0] && 7 != $m[2]) {
                        $error = "<span style='color: red'><b>Lỗi: </b>Mã SV " . $m[1] . ' đã bị xử lý học vụ.</span><br/>';
                        session()->put('flash_message', $error);

                        if (!session()->get('emailadmin')) {
                            exit($error);
                        }
                    }
                }
            }

            $hockyHienhanh = $this->getUserPreferences($email);

            if (count($hockyHienhanh) > 0) {
                session()->put('namhoc', $hockyHienhanh[0]->namhoc);
                session()->put('hocky', $hockyHienhanh[0]->hocky);

                if (5 == $hockyHienhanh[0]->namhoc && 1 == $hockyHienhanh[0]->hocky) {
                    session()->put('flash_message', $noidung);
                }
            } else {
                session()->put('namhoc', ($nhHienhanh->id ?? null));
                session()->put('hocky', ($nhHienhanh->hocky ?? null));
            }

            $configPath = 'config/sinhvien2.json';

            if (CacheHelper::exists($configPath)) {
                $chitiet = CacheHelper::get($configPath);
                $masv = '';

                if ($chitiet) {
                    foreach ($chitiet as $c) {
                        if (isset($c->email) && $c->email == $email) {
                            $masv = $c->masv;
                            break;
                        }
                    }
                }

                $optionPath = 'config/option.json';

                if ($masv && CacheHelper::exists($optionPath)) {
                    $option = CacheHelper::get($optionPath);

                    if ($option && isset($option[0]) && 1 == $option[0]->value1) {
                        Helper::khaosat($option[0], $masv);
                    }
                }
            }

            return route('sv.getTKB');
        }

        if ($previous && false !== strpos($previous, '/gv')) {
            $allgv = CacheHelper::get('config/giangvien3.json');

            foreach ($allgv as $gv) {
                if ($gv->email == $email) {
                    session()->put('email', $email);
                    session()->put('emailgv', $email);
                    session()->forget([
                        'emailtv', 'emailkhaothi', 'emailthanhtra',
                        'emailctsv', 'emailkhoa', 'emailbgh', 'emailadmin',
                    ]);

                    $hockyHienhanh = $this->getUserPreferences($email);

                    if (count($hockyHienhanh) > 0) {
                        session()->put('namhoc', $hockyHienhanh[0]->namhoc);
                        session()->put('hocky', $hockyHienhanh[0]->hocky);

                        if (5 == $hockyHienhanh[0]->namhoc && 1 == $hockyHienhanh[0]->hocky) {
                            session()->put('flash_message', $noidung);
                        }
                    } else {
                        session()->put('namhoc', ($nhHienhanh->id ?? null));
                        session()->put('hocky', ($nhHienhanh->hocky ?? null));
                    }

                    return route('gv.getTKBFull');
                }
            }
            abort(404);
        }

        if ($previous && false !== strpos($previous, '/dbcl')) {
            if ($this->checkTeacherEmailExists($email)) {
                session()->put('emaildbcl', $email);
                $hockyHienhanh = $this->getUserPreferences($email);

                if (count($hockyHienhanh) > 0) {
                    session()->put('namhoc', $hockyHienhanh[0]->namhoc);
                    session()->put('hocky', $hockyHienhanh[0]->hocky);
                }

                return route('dbcl.minhchung');
            }
            abort(404);
        }

        if ($previous && false !== strpos($previous, '/khoa')) {
            $permission = UserPermission::where('email', $email)
                ->where('is_active', 1)
                ->first();

            if ($permission || $this->checkTeacherEmailExists($email)) {
                session()->put('email', $email);
                session()->put('emailgv', $email);
                session()->put('emailkhoa', $email);
                session()->forget([
                    'emailtv', 'emailkhaothi', 'emailthanhtra',
                    'emailctsv', 'emailbgh', 'emailadmin',
                ]);

                if ($permission) {
                    $this->applySessionFlags($email, $permission);
                }

                return route('khoa.getDSLopHPDiemdanh');
            }
            abort(404);
        }

        if ($previous && false !== strpos($previous, '/admincp')) {
            $permission = UserPermission::where('email', $email)
                ->where('is_active', 1)
                ->first();

            if ($permission) {
                session()->put('email', $email);
                $this->applySessionFlags($email, $permission);

                if ('hntung@ptit.ig-sol.com' === $email) {
                    session()->put('ad_nav_template', 'demo1');
                } elseif ('bluestardn@gmail.com' === $email) {
                    session()->put('ad_nav_template', 'demo2');
                } else {
                    session()->forget('ad_nav_template');
                }

                $ttGv = $this->getGiangVienByEmail($email);

                if ($ttGv) {
                    session()->put('userid', $ttGv->id);
                }

                $intended = session()->pull('url.intended_admin');

                return $intended ?: route($permission->redirect_route);
            }

            if ($this->checkTeacherEmailExists($email)) {
                return '/admincp';
            }

            abort(404);
        }

        return '/';
    }

    /**
     * Apply session flags from UserPermission.
     *
     * @param string $email
     * @param UserPermission $permission
     *
     * @return void
     */
    private function applySessionFlags(string $email, UserPermission $permission): void
    {
        if (empty($permission->session_flags)) {
            return;
        }

        $flags = json_decode($permission->session_flags, true);

        if (!is_array($flags)) {
            return;
        }

        foreach ($flags as $sessionKey => $valueType) {
            if (self::FLAG_EMAIL === $valueType) {
                session()->put($sessionKey, $email);
            } elseif (self::FLAG_ADMIN === $valueType) {
                session()->put($sessionKey, self::FLAG_ADMIN);
            } elseif (null === $valueType) {
                session()->put($sessionKey, null);
            }
        }
    }
}
