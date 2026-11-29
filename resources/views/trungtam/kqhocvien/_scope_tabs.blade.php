<style>
.lr-scope{display:flex;flex-direction:column;gap:12px;margin:0 0 16px}
.lr-scope-back{display:inline-flex;align-items:center;gap:6px;color:#64748b;font-size:13px;font-weight:600;text-decoration:none}
.lr-scope-back:hover{color:#8b1e28;text-decoration:none}
.lr-tabs{display:flex;gap:8px;flex-wrap:wrap;border-bottom:1px solid #e2e8f0}
.lr-tab{display:inline-flex;align-items:center;gap:8px;padding:10px 16px;border-bottom:3px solid transparent;color:#475569;font-weight:700;font-size:14px;text-decoration:none;margin-bottom:-1px}
.lr-tab:hover{color:#8b1e28;text-decoration:none}
.lr-tab.is-active{color:#8b1e28;border-bottom-color:#8b1e28}
</style>
<div class="lr-scope">
    <a class="lr-scope-back" href="{{ $learningScope['back_url'] }}"><i class="fa fa-arrow-left"></i> {{ $learningScope['line_label'] }}</a>
    <nav class="lr-tabs" aria-label="Kết quả của lớp">
        @foreach($learningScope['tabs'] as $tab)
            <a class="lr-tab {{ $tab['active'] ? 'is-active' : '' }}" href="{{ $tab['url'] }}" @if($tab['active']) aria-current="page" @endif>
                <i class="fa {{ 'bai-thi' === $tab['key'] ? 'fa-file-text-o' : 'fa-pencil-square-o' }}"></i> {{ $tab['label'] }}
            </a>
        @endforeach
    </nav>
</div>
