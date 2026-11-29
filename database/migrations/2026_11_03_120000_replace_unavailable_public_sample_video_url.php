<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const UNAVAILABLE_URL = 'https://sample-videos.com/video123/mp4/720/big_buck_bunny_720p_10mb.mp4';

    private const REPLACEMENT_URL = 'https://media.w3.org/2010/05/bunny/trailer.mp4';

    /**
     * Replace the unavailable external sample video URL.
     *
     * @return void
     */
    public function up(): void
    {
        if (!Schema::hasTable('table_center_baigiang')) {
            return;
        }

        $updates = [
            'url' => self::REPLACEMENT_URL,
            'storage_type' => 'public',
            'updated_at' => now(),
        ];

        foreach (['hls_status', 'hls_master_path', 'hls_key_id', 'hls_error', 'hls_started_at', 'hls_completed_at'] as $column) {
            if (Schema::hasColumn('table_center_baigiang', $column)) {
                $updates[$column] = null;
            }
        }

        DB::table('table_center_baigiang')
            ->where('url', self::UNAVAILABLE_URL)
            ->update($updates);
    }

    /**
     * Restore the original external sample video URL.
     *
     * @return void
     */
    public function down(): void
    {
        if (!Schema::hasTable('table_center_baigiang')) {
            return;
        }

        $updates = [
            'url' => self::UNAVAILABLE_URL,
            'updated_at' => now(),
        ];

        if (Schema::hasColumn('table_center_baigiang', 'hls_status')) {
            $updates['hls_status'] = 'pending';
        }

        DB::table('table_center_baigiang')
            ->where('url', self::REPLACEMENT_URL)
            ->update($updates);
    }
};
