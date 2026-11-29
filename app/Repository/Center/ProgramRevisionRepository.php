<?php

namespace App\Repository\Center;

use App\Constants\CenterProgramVersionConstants;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ProgramRevisionRepository
{
    /**
     * Read the current published revision identifier for a program.
     *
     * @param int $programId
     *
     * @return int|null
     */
    public function currentRevisionId(int $programId): ?int
    {
        $value = DB::table('table_center_program')
            ->where('id', $programId)
            ->whereNull('deleted_at')
            ->value('current_revision_id');

        return null === $value ? null : (int)$value;
    }

    /**
     * Read the current revision number for a program.
     *
     * @param int $programId
     * @param int|null $revisionId
     *
     * @return int|null
     */
    public function currentRevisionNumber(int $programId, ?int $revisionId): ?int
    {
        if (null === $revisionId) {
            return null;
        }

        $number = DB::table('table_center_program_revisions')
            ->where('program_id', $programId)
            ->where('id', $revisionId)
            ->value('revision_number');

        return null === $number ? null : (int)$number;
    }

    /**
     * Read the highest saved revision number for a program.
     *
     * @param int $programId
     *
     * @return int|null
     */
    public function latestRevisionNumber(int $programId): ?int
    {
        $number = DB::table('table_center_program_revisions')
            ->where('program_id', $programId)
            ->max('revision_number');

        return null === $number ? null : (int)$number;
    }

    /**
     * Publish a captured revision and advance the program pointer atomically.
     *
     * @param int $programId
     * @param int|null $expectedCurrentRevisionId
     * @param string $title
     * @param string $changeNote
     * @param string $snapshotJson
     * @param string $manifestJson
     * @param string $checksum
     * @param int $missingReferenceCount
     * @param string $actor
     *
     * @throws RuntimeException
     *
     * @return int
     */
    public function publish(
        int $programId,
        ?int $expectedCurrentRevisionId,
        string $title,
        string $changeNote,
        string $snapshotJson,
        string $manifestJson,
        string $checksum,
        int $missingReferenceCount,
        string $actor
    ): int {
        return DB::transaction(function () use (
            $programId,
            $expectedCurrentRevisionId,
            $title,
            $changeNote,
            $snapshotJson,
            $manifestJson,
            $checksum,
            $missingReferenceCount,
            $actor
        ): int {
            $program = DB::table('table_center_program')
                ->where('id', $programId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first(['id', 'current_revision_id']);

            if (!$program) {
                throw new RuntimeException('Program was deleted before publication.');
            }

            $currentRevisionId = null === $program->current_revision_id
                ? null : (int)$program->current_revision_id;

            if ($currentRevisionId !== $expectedCurrentRevisionId) {
                throw new RuntimeException('Program revision changed during publication.');
            }

            $revisionNumber = (int)DB::table('table_center_program_revisions')
                ->where('program_id', $programId)
                ->max('revision_number') + 1;
            $now = now();
            $revisionId = DB::table('table_center_program_revisions')->insertGetId([
                'program_id' => $programId,
                'revision_number' => $revisionNumber,
                'title' => $title,
                'change_note' => $changeNote,
                'snapshot_json' => $snapshotJson,
                'files_manifest_json' => $manifestJson,
                'snapshot_sha256' => $checksum,
                'missing_reference_count' => $missingReferenceCount,
                'published_by' => $actor,
                'published_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('table_center_program')
                ->where('id', $programId)
                ->update(['current_revision_id' => $revisionId]);

            return $revisionId;
        }, 3);
    }

    /**
     * Replace the current revision snapshot without changing its number.
     *
     * @param int $programId
     * @param int $expectedCurrentRevisionId
     * @param string $title
     * @param string $changeNote
     * @param string $snapshotJson
     * @param string $manifestJson
     * @param string $checksum
     * @param int $missingReferenceCount
     * @param string $actor
     *
     * @throws RuntimeException
     *
     * @return int
     */
    public function updateCurrent(
        int $programId,
        int $expectedCurrentRevisionId,
        string $title,
        string $changeNote,
        string $snapshotJson,
        string $manifestJson,
        string $checksum,
        int $missingReferenceCount,
        string $actor
    ): int {
        return DB::transaction(function () use (
            $programId,
            $expectedCurrentRevisionId,
            $title,
            $changeNote,
            $snapshotJson,
            $manifestJson,
            $checksum,
            $missingReferenceCount,
            $actor
        ): int {
            $program = DB::table('table_center_program')
                ->where('id', $programId)
                ->whereNull('deleted_at')
                ->lockForUpdate()
                ->first(['current_revision_id']);

            if (!$program || (int)$program->current_revision_id !== $expectedCurrentRevisionId) {
                throw new RuntimeException('Program revision changed during update.');
            }

            $revisionExists = DB::table('table_center_program_revisions')
                ->where('id', $expectedCurrentRevisionId)
                ->where('program_id', $programId)
                ->exists();

            if (!$revisionExists) {
                throw new RuntimeException('Current program revision was not found.');
            }

            DB::table('table_center_program_revisions')
                ->where('id', $expectedCurrentRevisionId)
                ->where('program_id', $programId)
                ->update([
                    'title' => $title,
                    'change_note' => $changeNote,
                    'snapshot_json' => $snapshotJson,
                    'files_manifest_json' => $manifestJson,
                    'snapshot_sha256' => $checksum,
                    'missing_reference_count' => $missingReferenceCount,
                    'published_by' => $actor,
                    'published_at' => now(),
                    'updated_at' => now(),
                ]);

            return $expectedCurrentRevisionId;
        }, 3);
    }

    /**
     * Find one saved revision belonging to a program.
     *
     * @param int $programId
     * @param int $revisionId
     *
     * @return object|null
     */
    public function findForProgram(int $programId, int $revisionId): ?object
    {
        return DB::table('table_center_program_revisions AS revision')
            ->join('table_center_program AS program', 'revision.program_id', '=', 'program.id')
            ->leftJoin(
                'table_center_program_revisions AS current_revision',
                'program.current_revision_id',
                '=',
                'current_revision.id'
            )
            ->where('revision.program_id', $programId)
            ->where('revision.id', $revisionId)
            ->first([
                'revision.id', 'revision.program_id', 'revision.revision_number',
                'revision.title', 'revision.change_note',
                'revision.snapshot_json', 'revision.files_manifest_json', 'revision.snapshot_sha256',
                'revision.missing_reference_count', 'revision.published_by', 'revision.published_at',
                'current_revision.revision_number AS current_revision_number',
            ]);
    }

    /**
     * Find saved revisions belonging to one program.
     *
     * @param int $programId
     * @param array $revisionIds
     *
     * @return Collection
     */
    public function findManyForProgram(int $programId, array $revisionIds): Collection
    {
        if (empty($revisionIds)) {
            return collect();
        }

        return DB::table('table_center_program_revisions')
            ->where('program_id', $programId)
            ->whereIn('id', array_values(array_unique(array_map('intval', $revisionIds))))
            ->get([
                'id', 'program_id', 'revision_number', 'snapshot_json', 'snapshot_sha256',
            ]);
    }

    /**
     * List published revisions for a single program.
     *
     * @param int $programId
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateForProgram(int $programId, int $perPage = 20): LengthAwarePaginator
    {
        return DB::table('table_center_program_revisions')
            ->where('program_id', $programId)
            ->orderByDesc('revision_number')
            ->paginate($perPage, [
                'id', 'program_id', 'revision_number', 'title', 'change_note',
                'snapshot_sha256', 'missing_reference_count', 'published_by', 'published_at',
            ], 'revision_page');
    }

    /**
     * List saved revisions across active programs.
     *
     * @param string|null $keyword
     * @param string|null $state
     * @param int $perPage
     *
     * @return LengthAwarePaginator
     */
    public function paginateHistory(?string $keyword, ?string $state, int $perPage = 15): LengthAwarePaginator
    {
        $latestRevisions = DB::table('table_center_program_revisions')
            ->select('program_id')
            ->selectRaw('MAX(revision_number) AS latest_revision_number')
            ->groupBy('program_id');
        $query = DB::table('table_center_program_revisions AS revision')
            ->join('table_center_program AS program', 'program.id', '=', 'revision.program_id')
            ->joinSub($latestRevisions, 'latest_revision', function ($join): void {
                $join->on('latest_revision.program_id', '=', 'revision.program_id');
            })
            ->whereNull('program.deleted_at');

        if (null !== $keyword && '' !== trim($keyword)) {
            $search = '%' . trim($keyword) . '%';
            $query->where(function ($builder) use ($search): void {
                $builder->where('program.ma', 'like', $search)
                    ->orWhere('program.ten', 'like', $search)
                    ->orWhere('revision.title', 'like', $search);
            });
        }

        if (CenterProgramVersionConstants::HISTORY_CURRENT === $state) {
            $query->whereColumn('revision.id', 'program.current_revision_id');
        } elseif (CenterProgramVersionConstants::HISTORY_LATEST === $state) {
            $query->whereColumn('revision.revision_number', 'latest_revision.latest_revision_number');
        } elseif (CenterProgramVersionConstants::HISTORY_PREVIOUS === $state) {
            $query->whereColumn('revision.id', '!=', 'program.current_revision_id')
                ->whereColumn('revision.revision_number', '<', 'latest_revision.latest_revision_number');
        } elseif (CenterProgramVersionConstants::HISTORY_DRAFT === $state) {
            $query->whereRaw('1 = 0');
        }

        return $query
            ->orderByDesc('revision.published_at')
            ->orderByDesc('revision.id')
            ->paginate($perPage, [
                'revision.id', 'revision.program_id', 'revision.revision_number',
                'revision.title', 'revision.published_by', 'revision.published_at',
                'program.ma AS program_code', 'program.ten AS program_title',
                'program.current_revision_id',
                'latest_revision.latest_revision_number',
            ])->withQueryString();
    }

    /**
     * Count saved revisions and represented programs.
     *
     * @return array
     */
    public function historyStats(): array
    {
        $stats = DB::table('table_center_program_revisions AS revision')
            ->join('table_center_program AS program', 'program.id', '=', 'revision.program_id')
            ->whereNull('program.deleted_at')
            ->selectRaw('COUNT(*) AS total, COUNT(DISTINCT revision.program_id) AS programs, SUM(CASE WHEN revision.id = program.current_revision_id THEN 1 ELSE 0 END) AS current_count')
            ->first();

        return [
            'total' => (int)($stats->total ?? 0),
            'programs' => (int)($stats->programs ?? 0),
            'current' => (int)($stats->current_count ?? 0),
        ];
    }
}
