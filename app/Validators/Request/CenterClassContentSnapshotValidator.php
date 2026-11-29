<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CenterClassContentSnapshotValidator
{
    /**
     * Validate an optimistic class content edit.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validateEdit(Request $request): array
    {
        return Validator::make($request->all(), [
            'group_key' => ['required', 'regex:/^\d+:\d+:\d+$/'],
            'item_index' => ['required', 'integer', 'min:0'],
            'fingerprint' => ['required', 'string', 'size:64'],
            'operation' => ['required', 'in:rename,remove'],
            'name' => ['required_if:operation,rename', 'nullable', 'string', 'max:255'],
        ])->validate();
    }

    /**
     * Validate the class lesson content position.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            'program_id' => ['required', 'integer', 'min:1'],
            'subject_id' => ['required', 'integer', 'min:1'],
            'lesson_index' => ['required', 'integer', 'min:0'],
            'item_index' => ['required', 'integer', 'min:0'],
        ])->validate();
    }
}
