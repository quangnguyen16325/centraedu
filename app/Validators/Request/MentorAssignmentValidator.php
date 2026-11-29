<?php

namespace App\Validators\Request;

use App\Constants\CenterUserRoleConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class MentorAssignmentValidator
{
    /**
     * Validate the optional advisor selected on a student form.
     */
    public function validateSelection(Request $request): array
    {
        return Validator::make($request->only('mentor_email'), [
            'mentor_email' => [
                'nullable',
                'email',
                'max:255',
                Rule::exists('table_center_phong_dt', 'email')->where(fn ($query) => $query
                    ->where('role', CenterUserRoleConstants::ROLE_COVAN)
                    ->where('trang_thai', 1)
                    ->whereExists(fn ($permission) => $permission
                        ->selectRaw('1')
                        ->from('table_user_permissions')
                        ->whereColumn('table_user_permissions.email', 'table_center_phong_dt.email')
                        ->where('table_user_permissions.login_role', CenterUserRoleConstants::ROLE_COVAN)
                        ->where('table_user_permissions.is_active', 1))),
            ],
        ], [
            'mentor_email.email' => 'Email cố vấn học tập không đúng định dạng.',
            'mentor_email.exists' => 'Cố vấn học tập không tồn tại hoặc tài khoản đã bị vô hiệu hóa.',
        ])->validate();
    }
}
