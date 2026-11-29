@if($examLeaderboardUrl)
<link rel="stylesheet" href="{{ asset($examLeaderboardCopy['css_path']) }}">
<div
    class="jlpt-exam-lb"
    data-url="{{ $examLeaderboardUrl }}"
    data-current-masv="{{ $examLeaderboardCurrentMasv }}"
    data-you-badge="{{ $examLeaderboardCopy['you_badge'] }}"
    data-empty-score="{{ $examLeaderboardCopy['empty_score'] }}"
    data-message-no-scores="{{ $examLeaderboardCopy['message_no_scores'] }}"
    data-tab-key="{{ $examLeaderboardCopy['tab_key'] }}"
    data-top-rank-limit="{{ $examLeaderboardCopy['top_rank_limit'] }}"
    data-score-decimals="{{ $examLeaderboardCopy['score_decimals'] ?? '' }}"
    data-score-suffix="{{ $examLeaderboardCopy['score_suffix'] ?? '' }}"
    data-variant="{{ $examLeaderboardCopy['variant'] }}"
>
    <div class="jlpt-exam-lb__head">
        <h5><i class="fa {{ $examLeaderboardCopy['trophy_icon'] }}"></i> {{ $examLeaderboardCopy['title'] }}</h5>
        <p>{{ $examLeaderboardCopy['formula_note'] }}</p>
    </div>
    <div class="jlpt-exam-lb__state is-loading" data-state="loading">
        <i class="fa fa-spinner fa-spin"></i>
        <span>{{ $examLeaderboardCopy['message_loading'] }}</span>
    </div>
    <div class="jlpt-exam-lb__state" data-state="empty" hidden></div>
    <div class="jlpt-exam-lb__state is-error" data-state="error" hidden>
        {{ $examLeaderboardCopy['message_load_error'] }}
    </div>
    <div class="jlpt-exam-lb__table-wrap" data-state="table" hidden>
        <table class="jlpt-exam-lb__table">
            <thead>
                <tr>
                    @foreach($examLeaderboardCopy['columns'] as $column)
                        <th>{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody></tbody>
        </table>
        <div class="jlpt-exam-lb__pagination" data-pagination></div>
    </div>
</div>
<script src="{{ asset($examLeaderboardCopy['script_path']) }}"></script>
@endif
