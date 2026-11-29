<?php

namespace App\Validators\Request;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class CenterProgramContentSnapshotValidator
{
    /**
     * Validate the program lesson content position.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->all(), [
            'subject_id' => ['required', 'integer', 'min:1'],
            'lesson_index' => ['required', 'integer', 'min:0'],
            'item_index' => ['required', 'integer', 'min:0'],
        ])->validate();
    }
}
