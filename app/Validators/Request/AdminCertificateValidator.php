<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AdminCertificateValidator
{
    /**
     * Validate store certificate request input.
     *
     * @param Request $request
     *
     * @throws ValidationException
     *
     * @return array
     */
    public function validateStore(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'masv' => 'required|string|exists:table_sinhvien,masv',
            'program_id' => 'nullable|integer|exists:table_center_program,id',
            'cert_template_id' => 'required|integer|exists:table_center_cert_template,id',
            'title' => 'required|string|max:100',
            'loai' => 'required|string|in:completion,excellence,participation',
            'ghi_chu' => 'nullable|string',
        ]);

        return $validator->validate();
    }
}
