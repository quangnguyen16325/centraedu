<?php

namespace App\Controller\Admin;

use App\Controller\Base\AbstractAdminController;
use Illuminate\Http\Request;
use App\Helpers\NamHocHelper;

class AdminPreferenceController extends AbstractAdminController
{
    /**
     * Set năm học and học kỳ preference for admin user
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function setNamHocPreference(Request $request)
    {
        $namhocId = $request->input('namhoc_id');
        $hocky = $request->input('hocky');

        if (!$namhocId || !$hocky) {
            return response()->json([
                'success' => false,
                'message' => 'Missing namhoc_id or hocky',
            ], 400);
        }

        NamHocHelper::setPreference($namhocId, $hocky);

        return response()->json([
            'success' => true,
            'message' => 'Preference saved',
            'data' => [
                'namhoc_id' => $namhocId,
                'hocky' => $hocky,
            ],
        ]);
    }
}
