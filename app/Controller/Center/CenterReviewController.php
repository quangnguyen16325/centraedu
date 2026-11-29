<?php

namespace App\Controller\Center;

use App\Controller\Controller;
use App\Handler\Center\CenterReviewHandler;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CenterReviewController extends Controller
{
    public function __construct(
        private readonly CenterReviewHandler $handler
    ) {}

    /**
     * Lưu hoặc cập nhật đánh giá (khóa học hoặc chương trình) — dùng cho cả /center/reviews và /reviews (center domain).
     */
    public function store(Request $request): RedirectResponse
    {
        $programId = (int) $request->input('program_id');
        $khoaHocId = (int) $request->input('khoa_hoc_id');
        $rating = (int) $request->input('rating', 5);
        $comment = trim((string) $request->input('comment'));

        if ($programId > 0 && $khoaHocId <= 0) {
            $this->handler->storeProgramReviewFromFrontend($programId, $rating, $comment);
            return back()->with('flash_message', 'Cảm ơn bạn đã gửi đánh giá chương trình!');
        }

        $leadId = session('center_lead_id');
        if (!$leadId) {
            return back()->with('flash_error', 'Vui lòng đăng nhập');
        }

        $this->handler->upsertReview(
            leadId:    (int) $leadId,
            khoaHocId: $khoaHocId,
            rating:    $rating,
            comment:   $comment,
        );

        return back()->with('flash_message', 'Cảm ơn bạn đã đánh giá!');
    }

    /**
     * Alias cho center domain (POST /reviews) — check domain rồi delegate sang store().
     */
    public function storeDomain(Request $request): RedirectResponse
    {
        if (!config('app.is_center')) {
            abort(404);
        }

        return $this->store($request);
    }
}
