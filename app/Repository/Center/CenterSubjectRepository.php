<?php

namespace App\Repository\Center;

use App\Constants\CenterSubjectConstants;
use Illuminate\Support\Facades\DB;
use stdClass;

class CenterSubjectRepository
{
    /**
     * Check whether a subject code exists.
     *
     * @param string $subjectCode
     *
     * @return bool
     */
    public function subjectCodeExists(string $subjectCode): bool
    {
        return DB::table(CenterSubjectConstants::TABLE)
            ->where('ma_monhoc', $subjectCode)
            ->exists();
    }

    /**
     * Create a subject.
     *
     * @param array $data
     *
     * @return int
     */
    public function create(array $data): int
    {
        return DB::table(CenterSubjectConstants::TABLE)->insertGetId($data);
    }

    /**
     * Find a subject for quick-create output.
     *
     * @param int $subjectId
     *
     * @return stdClass|null
     */
    public function findQuickCreateSubject(int $subjectId): ?stdClass
    {
        return DB::table(CenterSubjectConstants::TABLE)
            ->where('id', $subjectId)
            ->first([
                'id',
                'ma_monhoc',
                'ten_monhoc',
            ]);
    }
}
