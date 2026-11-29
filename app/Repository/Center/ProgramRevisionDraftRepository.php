<?php

namespace App\Repository\Center;

use Closure;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProgramRevisionDraftRepository
{
    /**
     * Run a draft operation in a retryable transaction.
     *
     * @param Closure $callback
     *
     * @return mixed
     */
    public function transaction(Closure $callback): mixed
    {
        return DB::transaction($callback, 3);
    }

    /**
     * Find the editable draft for a program.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function findForProgram(int $programId): ?object
    {
        return DB::table('table_center_program_revision_drafts')
            ->where('program_id', $programId)
            ->first([
                'id', 'program_id', 'base_revision_id', 'title', 'payload_json',
                'editor_state_json', 'payload_sha256', 'saved_by', 'created_at', 'updated_at',
            ]);
    }

    /**
     * Lock the editable draft for publication.
     *
     * @param int $programId
     *
     * @return object|null
     */
    public function findForProgramForUpdate(int $programId): ?object
    {
        return DB::table('table_center_program_revision_drafts')
            ->where('program_id', $programId)
            ->lockForUpdate()
            ->first([
                'id', 'program_id', 'base_revision_id', 'title', 'payload_json',
                'editor_state_json', 'payload_sha256', 'saved_by', 'created_at', 'updated_at',
            ]);
    }

    /**
     * Lock and read the current program revision.
     *
     * @param int $programId
     *
     * @return int|null
     */
    public function currentRevisionIdForUpdate(int $programId): ?int
    {
        $value = DB::table('table_center_program')
            ->where('id', $programId)
            ->whereNull('deleted_at')
            ->lockForUpdate()
            ->value('current_revision_id');

        return null === $value ? null : (int)$value;
    }

    /**
     * Create or replace the editable draft for a program.
     *
     * @param int $programId
     * @param int|null $baseRevisionId
     * @param string $title
     * @param string $payloadJson
     * @param string $editorStateJson
     * @param string $checksum
     * @param string $actor
     *
     * @return void
     */
    public function upsert(
        int $programId,
        ?int $baseRevisionId,
        string $title,
        string $payloadJson,
        string $editorStateJson,
        string $checksum,
        string $actor
    ): void {
        $now = now();

        DB::table('table_center_program_revision_drafts')->upsert(
            [[
                'program_id' => $programId,
                'base_revision_id' => $baseRevisionId,
                'title' => $title,
                'payload_json' => $payloadJson,
                'editor_state_json' => $editorStateJson,
                'payload_sha256' => $checksum,
                'saved_by' => $actor,
                'created_at' => $now,
                'updated_at' => $now,
            ]],
            ['program_id'],
            [
                'base_revision_id', 'title', 'payload_json', 'editor_state_json',
                'payload_sha256', 'saved_by', 'updated_at',
            ]
        );
    }

    /**
     * Delete a published draft.
     *
     * @param int $programId
     * @param int $draftId
     *
     * @return void
     */
    public function delete(int $programId, int $draftId): void
    {
        DB::table('table_center_program_revision_drafts')
            ->where('program_id', $programId)
            ->where('id', $draftId)
            ->delete();
    }

    /**
     * List drafts for the revision history page.
     *
     * @param string|null $keyword
     *
     * @return Collection
     */
    public function listForHistory(?string $keyword): Collection
    {
        $query = DB::table('table_center_program_revision_drafts AS draft')
            ->join('table_center_program AS program', 'program.id', '=', 'draft.program_id')
            ->leftJoin('table_center_program_revisions AS base_revision', 'base_revision.id', '=', 'draft.base_revision_id')
            ->whereNull('program.deleted_at');

        if (null !== $keyword && '' !== trim($keyword)) {
            $search = '%' . trim($keyword) . '%';
            $query->where(function ($builder) use ($search): void {
                $builder->where('program.ma', 'like', $search)
                    ->orWhere('program.ten', 'like', $search)
                    ->orWhere('draft.title', 'like', $search);
            });
        }

        return $query->orderByDesc('draft.updated_at')->get([
            'draft.id', 'draft.program_id', 'draft.base_revision_id', 'draft.title',
            'draft.saved_by', 'draft.updated_at', 'program.ma AS program_code',
            'program.ten AS program_title', 'program.current_revision_id',
            'base_revision.revision_number AS base_revision_number',
        ]);
    }

    /**
     * Count active program drafts.
     *
     * @return int
     */
    public function count(): int
    {
        return DB::table('table_center_program_revision_drafts AS draft')
            ->join('table_center_program AS program', 'program.id', '=', 'draft.program_id')
            ->whereNull('program.deleted_at')
            ->count();
    }
}
