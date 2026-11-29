<?php

namespace App\Handler\TCHC;

use App\Entity\CongVanDen;
use App\Entity\SmallTask;
use App\Entity\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class CongVanLegacyHandler
{
    /**
     * Load outgoing documentary list and user tasks.
     *
     * @param int|null $userId
     *
     * @return array
     */
    public function getCongVanDiData(?int $userId): array
    {
        return [
            'cameDocumentaries' => CongVanDen::where('type', 1)
                ->orderBy('local_index', 'desc')
                ->paginate(12),
            'tasks' => SmallTask::where('id_user_to', $userId)->get(),
        ];
    }

    /**
     * Search legacy documentaries by normalized ASCII keyword.
     *
     * @param string $keyword
     *
     * @return array
     */
    public function searchDocumentaries(string $keyword): array
    {
        $normalizedKeyword = $this->normalizeSearchable($keyword);
        $raw = CongVanDen::all();
        $docs = [];

        foreach ($raw as $record) {
            $text = $this->normalizeSearchable(
                (string)$record->index . (string)$record->abstract . (string)$record->summary . (string)$record->signed_by
            );

            if ('' === $normalizedKeyword || str_contains($text, $normalizedKeyword)) {
                $docs[] = $record;
            }
        }

        return array_unique($docs);
    }

    /**
     * Accept a work schedule entry when the legacy table exists.
     *
     * @param int $id
     *
     * @return void
     */
    public function acceptLichCongTac(int $id): void
    {
        if (Schema::hasTable('lichcongtac')) {
            DB::table('lichcongtac')->where('id', $id)->update(['status' => 2]);
        }
    }

    /**
     * Find a user profile by ID.
     *
     * @param int $id
     *
     * @return User|null
     */
    public function findUserById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * Update a user profile record.
     *
     * @param int $id
     * @param array $validated
     *
     * @return void
     */
    public function updateUserProfile(int $id, array $validated): void
    {
        $user = User::findOrFail($id);
        $user->lastname = $validated['lastname'];
        $user->phone = $validated['phone'];
        $user->firstname = $validated['firstname'];
        $user->save();
    }

    /**
     * Normalize Vietnamese text into lowercase ASCII for legacy document search.
     *
     * @param string $text
     *
     * @return string
     */
    private function normalizeSearchable(string $text): string
    {
        return mb_strtolower(trim(Str::ascii($text)));
    }
}
