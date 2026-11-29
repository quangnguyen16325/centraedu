<?php

namespace App\Console\Commands;

use App\Jobs\TranscodeVideoToHls;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TranscodeExistingVideos extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'video:transcode-existing {--limit=10 : Number of videos to process at once} {--status=null : hls_status to filter by (null, pending, failed)}';

    /**
     * The console command description.
     */
    protected $description = 'Dispatch HLS transcoding jobs for existing r2_protected videos';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limit = (int) $this->option('limit');
        $statusParam = $this->option('status');

        $query = DB::table('table_center_baigiang')
            ->where('loai', 'video')
            ->where('storage_type', 'r2_protected');

        if ($statusParam === 'null') {
            $query->whereNull('hls_status');
        } else {
            $query->where('hls_status', $statusParam);
        }

        $videos = $query->limit($limit)->get(['id', 'tieu_de', 'ten']);

        if ($videos->isEmpty()) {
            $this->info("No videos found to transcode.");
            return 0;
        }

        $this->info("Found {$videos->count()} videos. Dispatching jobs...");

        foreach ($videos as $video) {
            DB::table('table_center_baigiang')
                ->where('id', $video->id)
                ->update(['hls_status' => 'pending']);

            TranscodeVideoToHls::dispatch($video->id);
            
            $title = $video->tieu_de ?? $video->ten ?? 'Unknown';
            $this->line("Dispatched: ID {$video->id} - {$title}");
            
            Log::info("Dispatched existing video for HLS transcoding", ['id' => $video->id]);
        }

        $this->info("Done.");
        return 0;
    }
}
