<?php

namespace App\Repository\Center;

use App\Constants\CenterCertificateConstants;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class JlptCertificateLeaderboardRepository
{
    /**
     * Get class certificates for enrolled students.
     *
     * @param int $classId
     * @param array $programIds
     * @param array $masvList
     *
     * @return Collection
     */
    public function getCertificateRows(int $classId, array $programIds, array $masvList): Collection
    {
        if ([] === $masvList || !Schema::hasTable(CenterCertificateConstants::TABLE)) {
            return collect();
        }

        $query = DB::table(CenterCertificateConstants::TABLE)
            ->whereIn('masv', $masvList)
            ->where(function ($scope) use ($classId, $programIds): void {
                $scope->where('center_lhp_id', $classId);

                if ([] !== $programIds) {
                    $scope->orWhere(function ($programScope) use ($programIds): void {
                        $programScope->whereIn('program_id', $programIds)
                            ->whereNull('center_lhp_id');
                    });
                }
            });

        return $query->get([
            'id',
            'masv',
            'title',
            'certificate_no',
            'loai',
            'issue_date',
        ]);
    }
}
