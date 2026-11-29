<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Chuyển toàn bộ email cứng trong SocialAccountController sang DB.
 * session_flags JSON:
 *  - "email"  => set session(key, $email)
 *  - "admin"  => set session(key, 'admin')
 *  - null     => set session(key, null)
 */
class UserPermissionSeeder extends Seeder
{
    public function run()
    {
        // Các session key dùng chung - mặc định null nếu không khai báo
        $defaults = [
            'emailgv' => null,
            'emailtv' => null,
            'emailvku' => null,
            'emailkhaothi' => null,
            'emailthanhtra' => null,
            'emailctsv' => null,
            'emailkhoa' => null,
            'emailbgh' => null,
            'emailcsvc' => null,
            'emailtchc' => null,
            'emailadmin' => null,
            'emailphutrach' => null,
        ];

        $groups = [
            // ──────────────────────────────────────────────────────────────────
            // KHẢO THÍ
            // ──────────────────────────────────────────────────────────────────
            'khaothi' => [
                'login_role' => 'khaothi',
                'redirect_route' => 'khaothi.getDSLopHP',
                'session_flags' => array_merge($defaults, [
                    'emailgv' => 'email',
                    'emailvku' => 'email',
                    'emailkhaothi' => 'email',
                ]),
                'emails' => [
                    'vtha@vku.udn.vn',
                    'htmphuong@vku.udn.vn',
                    'ptqthy@vku.udn.vn',
                    'nnntrang@vku.udn.vn',
                    'ntnthu@vku.udn.vn',
                    'tthnguyen@vku.udn.vn',
                    'lhnthao@vku.udn.vn',
                    'nttngan@vku.udn.vn',
                    'ttthuy@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // THANH TRA
            // ──────────────────────────────────────────────────────────────────
            'thanhtra' => [
                'login_role' => 'thanhtra',
                'redirect_route' => 'ad.thanhtra.get.list',
                'session_flags' => array_merge($defaults, [
                    'emailvku' => 'email',
                    'emailthanhtra' => 'email',
                ]),
                'emails' => [
                    'thanhtraphapche@vku.udn.vn',
                    'nkcuong@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // CƠ SỞ VẬT CHẤT
            // ──────────────────────────────────────────────────────────────────
            'csvc' => [
                'login_role' => 'csvc',
                'redirect_route' => 'ad.dsphonghoc',
                'session_flags' => array_merge($defaults, [
                    'emailvku' => 'email',
                    'emailcsvc' => 'email',
                ]),
                'emails' => [
                    'nbtich@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // CTSV - tài khoản đặc biệt (phbinh - admin full CTSV)
            // ──────────────────────────────────────────────────────────────────
            'ctsv_admin' => [
                'login_role' => 'ctsv_admin',
                'redirect_route' => 'gvcn.getGVCN',
                'session_flags' => array_merge($defaults, [
                    'emailtv' => 'email',
                    'emailvku' => 'email',
                    'emailctsv' => 'email',
                    'emailcsvc' => 'email',
                    'emailadmin' => 'admin',
                ]),
                'emails' => [
                    'phbinh@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // CTSV thường
            // ──────────────────────────────────────────────────────────────────
            'ctsv' => [
                'login_role' => 'ctsv',
                'redirect_route' => 'gvcn.getGVCN',
                'session_flags' => array_merge($defaults, [
                    'emailvku' => 'email',
                    'emailctsv' => 'email',
                ]),
                'emails' => [
                    'ttdung@vku.udn.vn',
                    'ptthanh@vku.udn.vn',
                    'ltmduc@vku.udn.vn',
                    'ltqhoa@vku.udn.vn',
                    'tttuan@vku.udn.vn',
                    'bvcuong@vku.udn.vn',
                    'ntnga@vku.udn.vn',
                    'nttlinh@vku.udn.vn',
                    'congtacsinhvien@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // TÀI CHÍNH KẾ TOÁN (Tài vụ)
            // ──────────────────────────────────────────────────────────────────
            'taichinhketoan' => [
                'login_role' => 'taichinhketoan',
                'redirect_route' => 'ad.getHPSV',
                'session_flags' => array_merge($defaults, [
                    'emailtv' => 'email',
                    'emailvku' => 'email',
                ]),
                'emails' => [
                    'tthong@vku.udn.vn',
                    'ntslam@vku.udn.vn',
                    'ntthan@vku.udn.vn',
                    'ptthuyen@vku.udn.vn',
                    'nmthanh@vku.udn.vn',
                    'thtnhi@vku.udn.vn',
                    'nlgiang@vku.udn.vn',
                    'nttkngoc@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // PHÒNG ĐÀO TẠO - CHUYÊN VIÊN
            // ──────────────────────────────────────────────────────────────────
            'pdt_chuyenvien' => [
                'login_role' => 'pdt_chuyenvien',
                'redirect_route' => 'ad.getDSLopHPDiemdanh',
                'session_flags' => array_merge($defaults, [
                    'emailgv' => 'email',
                    'emailvku' => 'email',
                    'emailthanhtra' => 'email',
                    'emailctsv' => 'email',
                    'emailkhoa' => 'email',
                    'emailadmin' => 'admin',
                ]),
                'emails' => [
                    'vvnhan@vku.udn.vn',
                    'httrang@vku.udn.vn',
                    'lvhien@vku.udn.vn',
                    'chuyendoiso@vku.udn.vn',
                    'ndthanh@vku.udn.vn',
                    'ndphong@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // PHÒNG HÀNH CHÍNH (TCHC)
            // ──────────────────────────────────────────────────────────────────
            'hanhchinh' => [
                'login_role' => 'hanhchinh',
                'redirect_route' => 'ad.getgiangvien',
                'session_flags' => array_merge($defaults, [
                    'emailvku' => 'email',
                    'emailcsvc' => 'email',
                    'emailtchc' => 'email',
                    'emailadmin' => 'admin',
                ]),
                'emails' => [
                    'pdtrinh@vku.udn.vn',
                    'dttrang@vku.udn.vn',
                    'pnmnhut@vku.udn.vn',
                ],
            ],

            // ──────────────────────────────────────────────────────────────────
            // PHÒNG ĐÀO TẠO - CAO CẤP (quyền admin đầy đủ)
            // ──────────────────────────────────────────────────────────────────
            'pdt_caocap' => [
                'login_role' => 'pdt_caocap',
                'redirect_route' => 'ad.getDSLopHPDiemdanh',
                'session_flags' => array_merge($defaults, [
                    'emailgv' => 'email',
                    'emailtv' => 'email',
                    'emailvku' => 'email',
                    'emailkhaothi' => 'email',
                    'emailthanhtra' => 'email',
                    'emailctsv' => 'email',
                    'emailkhoa' => 'email',
                    'emailbgh' => 'email',
                    'emailcsvc' => 'email',
                    'emailadmin' => 'admin',
                ]),
                'emails' => [
                    'natuan@vku.udn.vn',
                    'lstoan@vku.udn.vn',
                    'hcphap@vku.udn.vn',
                    'hntho@vku.udn.vn',
                    'tttvinh@vku.udn.vn',
                    'vthuyen@vku.udn.vn',
                    'tdtuan@vku.udn.vn',
                ],
            ],
        ];

        foreach ($groups as $group) {
            $flags = $group['session_flags'];
            $flagsJson = json_encode($flags);
            $redirectRoute = $group['redirect_route'];
            $loginRole = $group['login_role'];

            foreach ($group['emails'] as $email) {
                // Tìm id_gv từ username (phần trước @)
                $username = explode('@', $email)[0];
                $gv = DB::table('table_giangvien')
                    ->where('username', $username)
                    ->first();

                DB::table('table_user_permissions')->updateOrInsert(
                    ['email' => $email],
                    [
                        'id_gv' => $gv ? $gv->id : null,
                        'login_role' => $loginRole,
                        'redirect_route' => $redirectRoute,
                        'session_flags' => $flagsJson,
                        'is_active' => 1,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
