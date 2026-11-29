<?php

namespace App\Validators\Request;

use App\Constants\JlptExamLeaderboardConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class JlptExamLeaderboardValidator
{
    /**
     * Validate exam leaderboard request.
     *
     * @param Request $request
     * @param int $classId
     *
     * @return array
     */
    public function validate(Request $request, int $classId): array
    {
        return Validator::make([
            'id' => $classId,
            JlptExamLeaderboardConstants::QUERY_PAGE => $request->query(
                JlptExamLeaderboardConstants::QUERY_PAGE
            ),
        ], [
            'id' => ['required', 'integer', 'min:1'],
            JlptExamLeaderboardConstants::QUERY_PAGE => ['nullable', 'integer', 'min:1'],
        ])->validate();
    }
}
