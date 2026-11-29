<?php

namespace App\Console\Commands;

use App\Handler\Center\BaiTapVeNha\PeerReviewHandler;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * php artisan center:assign-peer-reviewers {--bai-tap=}
 *
 * Assigns peer reviewers for all bai-tap with grade_method='peer'
 * whose deadline has passed.
 *
 * Also triggers score aggregation for expired assignments.
 */
class AssignPeerReviewers extends Command
{
    protected $signature = 'center:assign-peer-reviewers
                            {--bai-tap= : Specific bai_tap ID to process}
                            {--reviewers=2 : Number of reviewers per submission}
                            {--aggregate-only : Only aggregate scores, skip assignment}';

    protected $description = 'Assign peer reviewers for completed homework submissions';

    public function __construct(private readonly PeerReviewHandler $handler)
    {
        parent::__construct();
    }

    public function handle(): int
    {
        $this->info('[PeerReview] Starting...');

        $numReviewers = (int)$this->option('reviewers');
        $baiTapId     = $this->option('bai-tap');
        $aggregateOnly = $this->option('aggregate-only');

        // Query bài tập peer grade
        $query = DB::table('table_center_bai_tap')
            ->where('grade_method', 'peer')
            ->where('han_nop', '<=', now()); // past deadline

        if ($baiTapId) {
            $query->where('id', $baiTapId);
        }

        $baiTaps = $query->get();

        if ($baiTaps->isEmpty()) {
            $this->warn('No peer-graded homework past deadline found.');
            return 0;
        }

        foreach ($baiTaps as $bt) {
            $this->line("Processing: [{$bt->id}] {$bt->title}");

            if (!$aggregateOnly) {
                $created = $this->handler->assignReviewers($bt->id, $numReviewers);
                $this->info("  → Assigned {$created} review tasks");
            }

            // Aggregate any expired submissions
            $subs = DB::table('table_center_bai_tap_nop')
                ->where('bai_tap_id', $bt->id)
                ->whereIn('peer_review_status', ['assigned', 'pending'])
                ->get('id');

            foreach ($subs as $sub) {
                $this->handler->tryAggregateScore($sub->id);
            }
            $this->info("  → Aggregated scores for {$subs->count()} submissions");
        }

        $this->info('[PeerReview] Done.');
        return 0;
    }
}
