<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Mark internal homework snapshots and preserve reusable originals.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_bai_tap')) {
            return;
        }

        if (!Schema::hasColumn('table_center_bai_tap', 'is_program_snapshot')) {
            Schema::table('table_center_bai_tap', function (Blueprint $table): void {
                $table->boolean('is_program_snapshot')->default(false)->index();
            });
        }

        if (!Schema::hasTable('table_center_program_hocphan')) {
            return;
        }

        DB::table('table_center_program_hocphan')
            ->whereNotNull('sessions_json')
            ->orderBy('id')
            ->chunkById(100, function ($links): void {
                $snapshotIds = [];

                foreach ($links as $link) {
                    $sessions = json_decode((string)$link->sessions_json, true);

                    foreach (is_array($sessions) ? $sessions : [] as $session) {
                        $items = is_array($session) ? ($session['comps'] ?? $session['items'] ?? []) : [];

                        foreach (is_array($items) ? $items : [] as $item) {
                            if (!is_array($item)
                                || !in_array($item['type'] ?? null, ['hw', 'homework'], true)
                                || empty($item['program_copy'])
                                || empty($item['snapshot_source_id'])
                            ) {
                                continue;
                            }

                            $id = (int)($item['sourceId'] ?? $item['source_id'] ?? 0);

                            if ($id > 0) {
                                $snapshotIds[] = $id;
                            }
                        }
                    }
                }

                if ($snapshotIds) {
                    DB::table('table_center_bai_tap')
                        ->whereIn('id', array_unique($snapshotIds))
                        ->update(['is_program_snapshot' => true]);
                }
            });
    }

    /**
     * Remove the homework snapshot marker.
     *
     * @return void
     */
    public function down(): void
    {
        if (Schema::hasTable('table_center_bai_tap')
            && Schema::hasColumn('table_center_bai_tap', 'is_program_snapshot')
        ) {
            Schema::table('table_center_bai_tap', function (Blueprint $table): void {
                $table->dropIndex(['is_program_snapshot']);
                $table->dropColumn('is_program_snapshot');
            });
        }
    }
};
