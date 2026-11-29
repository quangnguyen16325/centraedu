<?php

namespace App\Validators\Request\Api;

use App\Constants\CenterXpLeaderboardConstants;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CenterXpLeaderboardValidator
{
    /**
     * Validate XP leaderboard query parameters.
     *
     * @param Request $request
     *
     * @return array
     */
    public function validate(Request $request): array
    {
        return Validator::make($request->query(), [
            'scope' => ['sometimes', Rule::in(CenterXpLeaderboardConstants::SCOPES)],
            'class_id' => ['sometimes', 'integer', 'min:1'],
            'program_id' => ['sometimes', 'integer', 'min:1'],
            'scope_id' => ['sometimes', 'integer', 'min:1'],
            'period' => ['sometimes', Rule::in(CenterXpLeaderboardConstants::PERIODS)],
            'limit' => ['sometimes', 'integer', 'min:1', 'max:' . CenterXpLeaderboardConstants::TOP_LIMIT],
        ])->validate();
    }
}
