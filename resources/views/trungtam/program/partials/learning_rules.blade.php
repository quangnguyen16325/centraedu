<style>
    .cpd-rules-item{margin-bottom:12px;border:1.5px solid #e2e8f0;border-radius:14px;overflow:hidden;background:#fff;transition:border-color .2s,box-shadow .2s}
    .cpd-rules-item:hover{border-color:#cbd5e1;box-shadow:0 4px 14px rgba(15,23,42,.03)}
    .cpd-rules-item.open{border-color:#3b82f6;box-shadow:0 4px 16px rgba(59,130,246,.08)}
    .cpd-rules-header{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:16px 20px;background:#f8fafc;cursor:pointer;user-select:none;transition:background .15s}
    .cpd-rules-header:hover{background:#f1f5f9}
    .cpd-rules-item.open .cpd-rules-header{background:#eff6ff}
    .cpd-rules-title{font-size:15px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:8px}
    .cpd-rules-arrow{width:24px;height:24px;border-radius:50%;background:#dbeafe;display:flex;align-items:center;justify-content:center;font-size:12px;color:#2563eb;flex-shrink:0;transition:transform .25s,background .2s,color .2s}
    .cpd-rules-item.open .cpd-rules-arrow{transform:rotate(180deg);background:#2563eb;color:#fff}
    .cpd-rules-body{display:none;padding:0 20px 20px;border-top:1px solid #e2e8f0}
    .cpd-rules-item.open .cpd-rules-body{display:block}
    .cpd-rules-block{padding-top:16px}
    .cpd-rules-block + .cpd-rules-block{border-top:1px dashed #e2e8f0;margin-top:16px}
    .cpd-rules-block-title{font-size:14.5px;font-weight:800;color:#0f172a;margin-bottom:10px}
    .cpd-rules-list{margin:0;padding-left:20px;color:#334155;font-size:14px;line-height:1.75;font-weight:500}
    .cpd-rules-list li{margin-bottom:6px}
    .cpd-rules-cert-row{display:flex;align-items:center;flex-wrap:wrap;gap:12px;font-size:14px;color:#334155;font-weight:500;line-height:1.6;padding-left:20px}
    .cpd-rules-preview{display:inline-flex;align-items:center}
    .cpd-rules-preview-image{max-width:100%;max-height:240px;border:1px solid #e2e8f0;border-radius:10px;display:block;margin-top:8px}
    .cpd-rules-preview-link{display:inline-flex;align-items:center;gap:6px;font-size:13px;font-weight:700;color:#2563eb;text-decoration:none;background:#eff6ff;padding:4px 12px;border-radius:20px;border:1px solid #bfdbfe;transition:all .15s}
    .cpd-rules-preview-link:hover{background:#2563eb;color:#fff;border-color:#2563eb;text-decoration:none}
    .cpd-rules-preview-empty{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:600;color:#64748b;background:#f1f5f9;padding:3px 10px;border-radius:20px;border:1px solid #e2e8f0}
</style>

<div class="cpd-card" style="padding:16px">
    @forelse($learningRulesSections as $section)
        <div class="cpd-rules-item {{ $section['itemClass'] }}" data-rules-key="{{ $section['key'] }}">
            <div class="cpd-rules-header" onclick="this.parentElement.classList.toggle('{{ $learningRulesOpenClass }}')">
                <div class="cpd-rules-title">{{ $section['title'] }}</div>
                <div class="cpd-rules-arrow"><i class="fa fa-chevron-down"></i></div>
            </div>
            <div class="cpd-rules-body">
                @foreach($section['blocks'] as $block)
                    <div class="cpd-rules-block">
                        <div class="cpd-rules-block-title">{{ $block['title'] }}</div>

                        @if(!empty($block['showPreview']))
                            <div class="cpd-rules-cert-row">
                                @if(!empty($block['lines']))
                                    @foreach($block['lines'] as $line)
                                        <span>{{ $line }}</span>
                                    @endforeach
                                @endif

                                <div class="cpd-rules-preview">
                                    @if(!empty($block['hasPreviewFile']))
                                        @if(!empty($block['previewIsImage']))
                                            <img class="cpd-rules-preview-image" src="{{ $block['previewUrl'] }}" alt="{{ $block['previewName'] }}">
                                        @endif
                                        <a class="cpd-rules-preview-link" href="{{ $block['previewUrl'] }}" target="_blank" rel="noopener">
                                            <i class="fa fa-external-link"></i> {{ $block['previewLabel'] }}
                                            @if(!empty($block['previewName']))
                                                ({{ $block['previewName'] }})
                                            @endif
                                        </a>
                                    @else
                                        <span class="cpd-rules-preview-empty">
                                            <i class="fa fa-info-circle" style="color:#94a3b8"></i> {{ $block['previewLabel'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @else
                            @if(!empty($block['lines']))
                                <ul class="cpd-rules-list">
                                    @foreach($block['lines'] as $line)
                                        <li>{{ $line }}</li>
                                    @endforeach
                                </ul>
                            @endif
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div style="text-align:center;padding:24px;color:#94a3b8">{{ $learningRulesEmptyMessage }}</div>
    @endforelse
</div>
