<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration {
    /**
     * Backfill missing course thumbnails from the first linked program.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_khoa_hoc')
            || !Schema::hasTable('table_center_program')) {
            return;
        }

        DB::table('table_center_khoa_hoc')
            ->where(function ($query): void {
                $query->whereNull('thumbnail')
                    ->orWhere('thumbnail', '');
            })
            ->where(function ($query): void {
                $query->whereNull('thumbnail_url')
                    ->orWhere('thumbnail_url', '');
            })
            ->orderBy('id')
            ->chunkById(100, function ($courses): void {
                $pivotProgramIds = $this->getFirstPivotProgramIds($courses->pluck('id')->all());
                $courseProgramIds = [];

                foreach ($courses as $course) {
                    $courseProgramIds[$course->id] = $this->resolveFirstProgramId(
                        $course,
                        $pivotProgramIds
                    );
                }

                $programThumbnails = DB::table('table_center_program')
                    ->whereIn('id', array_filter(array_values($courseProgramIds)))
                    ->whereNull('deleted_at')
                    ->pluck('thumbnail', 'id');
                $courseIdsByThumbnail = [];

                foreach ($courses as $course) {
                    $programId = $courseProgramIds[$course->id] ?? null;

                    if (!$programId) {
                        continue;
                    }

                    $thumbnail = $programThumbnails->get($programId);
                    $thumbnail = is_string($thumbnail) ? trim($thumbnail) : null;

                    if (!$thumbnail) {
                        continue;
                    }

                    $courseIdsByThumbnail[$thumbnail][] = $course->id;
                }

                foreach ($courseIdsByThumbnail as $thumbnail => $courseIds) {
                    DB::table('table_center_khoa_hoc')
                        ->whereIn('id', $courseIds)
                        ->update([
                            'thumbnail' => $thumbnail,
                            'thumbnail_url' => $thumbnail,
                        ]);
                }
            });
    }

    /**
     * Keep backfilled images because their original source cannot be distinguished safely.
     *
     * @return void
     */
    public function down(): void
    {
    }

    /**
     * Resolve the first linked program identifier.
     *
     * @param object $course
     * @param array $pivotProgramIds
     *
     * @return int|null
     */
    private function resolveFirstProgramId(object $course, array $pivotProgramIds): ?int
    {
        $programId = $this->resolveFirstProgramIdFromJson($course->program_id ?? null);

        if ($programId) {
            return $programId;
        }

        return $pivotProgramIds[$course->id] ?? null;
    }

    /**
     * Resolve the first program identifier from legacy or JSON course data.
     *
     * @param mixed $value
     *
     * @return int|null
     */
    private function resolveFirstProgramIdFromJson(mixed $value): ?int
    {
        if (is_numeric($value)) {
            $programId = (int)$value;

            return $programId > 0 ? $programId : null;
        }

        if (!is_string($value) || '' === trim($value)) {
            return null;
        }

        $decoded = json_decode($value, true);

        if (!is_array($decoded) || [] === $decoded) {
            return null;
        }

        $firstProgram = reset($decoded);
        $programId = is_array($firstProgram)
            ? (int)($firstProgram['id'] ?? 0)
            : (int)$firstProgram;

        return $programId > 0 ? $programId : null;
    }

    /**
     * Get the first pivot-linked program for each course.
     *
     * @param array $courseIds
     *
     * @return array
     */
    private function getFirstPivotProgramIds(array $courseIds): array
    {
        if (empty($courseIds) || !Schema::hasTable('table_center_khoa_hoc_program')) {
            return [];
        }

        return DB::table('table_center_khoa_hoc_program')
            ->whereIn('khoa_hoc_id', $courseIds)
            ->orderBy('thu_tu')
            ->orderBy('id')
            ->get(['khoa_hoc_id', 'program_id'])
            ->unique('khoa_hoc_id')
            ->mapWithKeys(static fn ($row): array => [
                $row->khoa_hoc_id => (int)$row->program_id,
            ])
            ->all();
    }
};
