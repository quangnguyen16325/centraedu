<?php

namespace App\Handler\SV;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SvAvatarHandler
{
    /**
     * Validate cooldown, store pending avatar to R2, and update student record.
     *
     * @param string $masv
     * @param string $imageData
     *
     * @return array
     */
    public function uploadPendingAvatar(string $masv, string $imageData): array
    {
        $sv = DB::table('table_sinhvien')->where('masv', $masv)->first();

        if ($sv && $sv->avatar_pending_at) {
            $lastUpload = strtotime($sv->avatar_pending_at);

            if (time() - $lastUpload < 86400) {
                $hoursLeft = ceil((86400 - (time() - $lastUpload)) / 3600);

                return [
                    'success' => false,
                    'message' => "Bạn đã gửi ảnh đại diện, vui lòng đợi duyệt. Có thể gửi lại sau {$hoursLeft} giờ.",
                ];
            }
        }

        if (0 === strpos($imageData, 'data:image/png;base64,')) {
            $imageData = str_replace('data:image/png;base64,', '', $imageData);
        } elseif (0 === strpos($imageData, 'data:image/jpeg;base64,')) {
            $imageData = str_replace('data:image/jpeg;base64,', '', $imageData);
        }

        $imageData = str_replace(' ', '+', $imageData);
        $imageBinary = base64_decode($imageData);

        if (!$imageBinary || strlen($imageBinary) < 1000) {
            return ['success' => false, 'message' => 'Ảnh không hợp lệ'];
        }

        $filename = 'sv_avatar_' . $masv . '_' . time() . '.png';
        $path = 'avatars/pending/' . $filename;

        Storage::disk('r2')->put($path, $imageBinary);
        $fullUrl = Storage::disk('r2')->url($path);

        DB::table('table_sinhvien')->where('masv', $masv)->update([
            'avatar_pending' => $fullUrl,
            'avatar_pending_at' => now(),
            'avatar_rejected_reason' => null,
        ]);

        return [
            'success' => true,
            'message' => 'Đã gửi ảnh đại diện, chờ Admin duyệt.',
            'url' => $fullUrl,
        ];
    }
}
