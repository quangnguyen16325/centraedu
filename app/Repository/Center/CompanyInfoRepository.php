<?php

namespace App\Repository\Center;

use Illuminate\Support\Facades\DB;

class CompanyInfoRepository
{
    private const SETTING_KEYS = [
        'company.avatar' => '',
        'company.name' => 'Công Ty Cổ Phần Công Nghệ ',
        'company.phone' => '0111 222 3334',
        'company.hotline' => '1900 1900',
        'company.email' => 'contact@company.edu.vn',
        'company.address' => 'Hà Nội, Việt Nam',
        'company.introduction' => 'Chúng tôi là đơn vị hàng đầu cung cấp các chương trình đào tạo công nghệ thông tin và phát triển kỹ năng số chất lượng cao.',
    ];

    /**
     * Get all company info settings.
     *
     * @return array
     */
    public function getCompanyInfo(): array
    {
        $rows = DB::table('table_settings')
            ->whereIn('key', array_keys(self::SETTING_KEYS))
            ->get();

        $info = self::SETTING_KEYS;

        foreach ($rows as $row) {
            $info[$row->key] = (string) $row->value;
        }

        return [
            'avatar' => $info['company.avatar'],
            'name' => $info['company.name'],
            'phone' => $info['company.phone'],
            'hotline' => $info['company.hotline'],
            'email' => $info['company.email'],
            'address' => $info['company.address'],
            'introduction' => $info['company.introduction'],
        ];
    }

    /**
     * Save company info settings.
     *
     * @param array $data
     *
     * @return void
     */
    public function saveCompanyInfo(array $data): void
    {
        $now = now();

        $keyMapping = [
            'company.avatar' => $data['avatar'] ?? null,
            'company.name' => $data['name'] ?? null,
            'company.phone' => $data['phone'] ?? null,
            'company.hotline' => $data['hotline'] ?? null,
            'company.email' => $data['email'] ?? null,
            'company.address' => $data['address'] ?? null,
            'company.introduction' => $data['introduction'] ?? null,
        ];

        foreach ($keyMapping as $key => $value) {
            if ($value === null) {
                continue;
            }

            DB::table('table_settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'group' => 'company', 'updated_at' => $now]
            );
        }
    }
}
