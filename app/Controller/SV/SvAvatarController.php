<?php

namespace App\Controller\SV;

use App\Controller\Base\AbstractSVController;
use App\Handler\SV\SvAvatarHandler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SvAvatarController extends AbstractSVController
{
    public function __construct(
        private readonly SvAvatarHandler $handler
    ) {
        parent::__construct();
    }

    /**
     * Handle student avatar upload as pending for admin approval.
     *
     * @param Request $request
     *
     * @return JsonResponse
     */
    public function upload(Request $request): JsonResponse
    {
        $masv = session()->get('masv');

        if (!$masv) {
            return response()->json(['success' => false, 'message' => 'Chưa đăng nhập'], 401);
        }

        $request->validate(['image' => 'required']);

        $result = $this->handler->uploadPendingAvatar((string)$masv, (string)$request->image);

        return response()->json($result);
    }
}
