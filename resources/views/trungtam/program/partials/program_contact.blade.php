<style>
    .cpd-contact-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 20px;
        margin-top: 16px;
    }
    .cpd-contact-card {
        background: #ffffff;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 22px;
        transition: all 0.25s ease;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        position: relative;
        overflow: hidden;
    }
    .cpd-contact-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }
    .cpd-contact-card-top {
        margin-bottom: 16px;
    }
    .cpd-contact-card-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 10px;
    }
    .cpd-contact-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        background: #f1f5f9;
    }
    .cpd-contact-card-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        line-height: 1.3;
        letter-spacing: 0.2px;
    }
    .cpd-contact-badge {
        display: inline-block;
        font-size: 11.5px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 20px;
        margin-top: 4px;
    }
    .cpd-contact-card-desc {
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.5;
        margin-bottom: 16px;
    }
    .cpd-contact-item-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .cpd-contact-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 14px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        transition: background 0.15s ease, border-color 0.15s ease;
    }
    .cpd-contact-item:hover {
        background: #eff6ff;
        border-color: #bfdbfe;
    }
    .cpd-contact-item-info {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }
    .cpd-contact-item-icon {
        font-size: 18px;
        flex-shrink: 0;
    }
    .cpd-contact-item-label {
        font-size: 11.5px;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        margin-bottom: 2px;
    }
    .cpd-contact-item-val {
        font-size: 13.5px;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .cpd-contact-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 7px 15px;
        border-radius: 8px;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s ease;
        flex-shrink: 0;
        white-space: nowrap;
    }
    .cpd-contact-btn-primary {
        background: linear-gradient(135deg, #0284c7, #0369a1);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(2, 132, 199, 0.25);
    }
    .cpd-contact-btn-primary:hover {
        background: linear-gradient(135deg, #0369a1, #075985);
        color: #ffffff;
        text-decoration: none;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.35);
    }
    .cpd-contact-btn-secondary {
        background: #ffffff;
        color: #0284c7;
        border: 1.5px solid #bae6fd;
    }
    .cpd-contact-btn-secondary:hover {
        background: #0284c7;
        color: #ffffff;
        border-color: #0284c7;
        text-decoration: none;
    }
    .cpd-contact-header-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1.5px solid #bae6fd;
        border-radius: 14px;
        padding: 20px 24px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 16px;
        box-shadow: 0 4px 14px rgba(2, 132, 199, 0.06);
    }
    .cpd-contact-header-card h4 {
        color: #0f172a !important;
        font-weight: 800;
        font-size: 16px;
        margin: 0 0 4px;
    }
    .cpd-contact-header-card div {
        color: #334155 !important;
        font-size: 13.5px;
        line-height: 1.5;
    }
    .cpd-contact-header-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #0284c7, #0369a1);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
        flex-shrink: 0;
        box-shadow: 0 4px 12px rgba(2, 132, 199, 0.25);
    }

    @media (max-width: 640px) {
        .cpd-contact-grid {
            grid-template-columns: 1fr !important;
            gap: 14px !important;
        }
        .cpd-contact-card {
            padding: 16px !important;
        }
        .cpd-contact-item {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 10px !important;
            padding: 12px 14px !important;
        }
        .cpd-contact-item-info {
            width: 100% !important;
        }
        .cpd-contact-item-val {
            white-space: normal !important;
            word-break: break-word !important;
            overflow: visible !important;
            text-overflow: clip !important;
        }
        .cpd-contact-btn {
            width: 100% !important;
            justify-content: center !important;
            padding: 9px 14px !important;
            font-size: 13px !important;
            box-sizing: border-box !important;
        }
        .cpd-contact-header-card {
            flex-direction: row !important;
            text-align: left !important;
            align-items: center !important;
            padding: 14px 16px !important;
            gap: 12px !important;
        }
        .cpd-contact-header-icon {
            width: 42px !important;
            height: 42px !important;
            font-size: 20px !important;
            margin: 0 !important;
            background: linear-gradient(135deg, #0284c7, #0369a1) !important;
            color: #ffffff !important;
            border-radius: 12px !important;
        }
        .cpd-contact-header-card h4 {
            font-size: 14.5px !important;
            margin-bottom: 2px !important;
        }
        .cpd-contact-header-card div {
            font-size: 12px !important;
        }
    }
</style>

<div class="cpd-card" style="padding:24px">
    {{-- Header Banner --}}
    <div class="cpd-contact-header-card">
        <div class="cpd-contact-header-icon">
            <i class="fa fa-phone" style="color:#ffffff !important"></i>
        </div>
        <div>
            <h4 style="margin:0 0 4px;font-size:16px;font-weight:800;color:#1e293b">
                {{ $contactTitle ?? 'Thông tin trung tâm' }}
            </h4>
            <div style="font-size:13px;color:#64748b;line-height:1.4">
                Website, số điện thoại và email liên hệ chính thức của trung tâm.
            </div>
        </div>
    </div>

    {{-- Center contact information --}}
    <div class="cpd-contact-grid">
        @if(!empty($contactGroups))
            @foreach($contactGroups as $group)
                <div class="cpd-contact-card">
                    <div class="cpd-contact-card-top">
                        <div class="cpd-contact-card-header">
                            <div class="cpd-contact-icon-box" style="background: {{ $group['badgeColor'] ?? '#f1f5f9' }}">
                                <span>{{ $group['icon'] ?? '📞' }}</span>
                            </div>
                            <div>
                                <h5 class="cpd-contact-card-title">{{ $group['title'] }}</h5>
                                <span class="cpd-contact-badge" style="background: {{ $group['badgeColor'] }}; color: {{ $group['badgeTextColor'] }}">
                                    {{ $group['badge'] }}
                                </span>
                            </div>
                        </div>
                        <div class="cpd-contact-card-desc">
                            {{ $group['desc'] }}
                        </div>

                        <div class="cpd-contact-item-list">
                            @foreach($group['items'] as $item)
                                <div class="cpd-contact-item">
                                    <div class="cpd-contact-item-info">
                                        <span class="cpd-contact-item-icon">{{ $item['icon'] }}</span>
                                        <div style="min-width:0">
                                            <div class="cpd-contact-item-label">{{ $item['label'] }}</div>
                                            <div class="cpd-contact-item-val" title="{{ $item['value'] }}">{{ $item['value'] }}</div>
                                        </div>
                                    </div>
                                    @if(!empty($item['link']))
                                        <a href="{{ $item['link'] }}"
                                           class="cpd-contact-btn {{ !empty($item['isButton']) ? 'cpd-contact-btn-primary' : 'cpd-contact-btn-secondary' }}"
                                           @if(str_starts_with($item['link'], 'http')) target="_blank" rel="noopener noreferrer" @endif>
                                            <span>{{ $item['actionLabel'] ?? 'Liên hệ' }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>
