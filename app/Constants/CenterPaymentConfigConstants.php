<?php

namespace App\Constants;

class CenterPaymentConfigConstants
{
    public const KEY_VNPAY_ENABLED = 'center.vnpay_enabled';
    public const KEY_VNPAY_TMN_CODE = 'center.vnpay_tmn_code';
    public const KEY_VNPAY_HASH_SECRET = 'center.vnpay_hash_secret';
    public const KEY_VNPAY_SANDBOX = 'center.vnpay_sandbox';

    public const KEY_MOMO_ENABLED = 'center.momo_enabled';
    public const KEY_MOMO_PARTNER_CODE = 'center.momo_partner_code';
    public const KEY_MOMO_ACCESS_KEY = 'center.momo_access_key';
    public const KEY_MOMO_SECRET_KEY = 'center.momo_secret_key';
    public const KEY_MOMO_SANDBOX = 'center.momo_sandbox';

    public const KEY_BANK_ENABLED = 'center.bank_enabled';
    public const KEY_BANK_NAME = 'center.bank_name';
    public const KEY_BANK_ACCOUNT = 'center.bank_account';
    public const KEY_BANK_HOLDER = 'center.bank_holder';
    public const KEY_BANK_BRANCH = 'center.bank_branch';

    public const PAYOS_WEBHOOK_PATH = '/api/center/payos-webhook';
    public const MASK_PLACEHOLDER = '••••••••';
    public const FLASH_SUCCESS = '✅ Đã lưu cấu hình thanh toán thành công!';
    public const COPY_SUCCESS = '✅ Đã sao chép Webhook URL vào clipboard!';
}
