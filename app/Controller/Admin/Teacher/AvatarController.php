<?php

namespace App\Controller\Admin\Teacher;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Entity\Giangvien;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AvatarController extends AbstractAdminController
{
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Handle the cropped avatar upload
     */
    public function upload(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:table_giangvien,id',
            'image' => 'required', // base64 encoded image
        ]);

        $teacher = Giangvien::find($request->id);
        if (!$teacher) {
            return response()->json(['success' => false, 'message' => 'Không tìm thấy giảng viên'], 404);
        }

        // Check cooldown: only 1 upload per 24h
        if ($teacher->avatar_pending_at) {
            $lastUpload = strtotime($teacher->avatar_pending_at);
            if (time() - $lastUpload < 86400) {
                $hoursLeft = ceil((86400 - (time() - $lastUpload)) / 3600);
                return response()->json([
                    'success' => false,
                    'message' => "Đã gửi ảnh đại diện, vui lòng đợi duyệt. Có thể gửi lại sau {$hoursLeft} giờ."
                ]);
            }
        }

        $image_data = $request->image;

        // Strip the data part
        if (strpos($image_data, 'data:image/png;base64,') === 0) {
            $image_data = str_replace('data:image/png;base64,', '', $image_data);
        } elseif (strpos($image_data, 'data:image/jpeg;base64,') === 0) {
            $image_data = str_replace('data:image/jpeg;base64,', '', $image_data);
        }
        
        $image_data = str_replace(' ', '+', $image_data);
        $image_binary = base64_decode($image_data);

        $filename = 'avatar_' . $teacher->id . '_' . time() . '.png';
        $path = 'avatars/pending/' . $filename;

        // Save to R2
        Storage::disk('r2')->put($path, $image_binary);

        // Get public URL from R2
        $full_url = Storage::disk('r2')->url($path);
        
        // Save as pending — requires admin approval
        $teacher->avatar_pending = $full_url;
        $teacher->avatar_pending_at = now();
        $teacher->avatar_rejected_reason = null;
        $teacher->save();

        return response()->json([
            'success' => true,
            'message' => 'Đã gửi ảnh đại diện, chờ Admin duyệt.',
            'url' => $full_url
        ]);
    }
}
