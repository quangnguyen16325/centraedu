@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-action-buttons.css') }}">
<style>
.kq-detail-wrap{display:flex;flex-direction:column;gap:24px;font-family:inherit}
.kq-card{background:#fff;border-radius:16px;border:1px solid #e2e8f0;box-shadow:0 1px 3px rgba(0,0,0,.03);padding:24px}

.kq-profile-banner{display:flex;justify-content:space-between;align-items:flex-start;gap:20px;flex-wrap:wrap}
.kq-profile-main{flex:1;min-width:280px}
.kq-profile-title{font-size:22px;font-weight:800;color:#0f172a;margin:0 0 8px;line-height:1.3}
.kq-profile-desc{font-size:14px;color:#64748b;margin:0 0 16px;line-height:1.5}
.kq-profile-meta{display:flex;gap:12px;flex-wrap:wrap;align-items:center}
.kq-meta-chip{display:inline-flex;align-items:center;gap:8px;padding:6px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;font-size:13px;color:#334155;font-weight:600}
.kq-meta-chip i{color:#64748b}

.kq-metrics-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:10px}
.kq-metric-card{background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:12px 14px;display:flex;flex-direction:column;gap:4px;position:relative;overflow:hidden;transition:transform .2s ease,box-shadow .2s ease}
.kq-metric-card:hover{transform:translateY(-2px);box-shadow:0 10px 15px -3px rgba(0,0,0,.05)}
.kq-metric-header{display:flex;align-items:center;justify-content:space-between}
.kq-metric-title{font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.4px;line-height:1.3}
.kq-metric-icon{width:28px;height:28px;flex:0 0 28px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:13px}
.kq-metric-val{font-size:17px;font-weight:800;color:#0f172a;line-height:1.25}
.kq-metric-sub{font-size:11.5px;color:#64748b;font-weight:500;line-height:1.35}

.kq-status-passed,.kq-status-failed,.kq-status-need-grading{display:inline-block;line-height:24px;padding:0 12px;border-radius:8px;font-size:13px;font-weight:700}
.kq-status-passed{background:#ecfdf5;color:#059669;border:1px solid #a7f3d0}
.kq-status-failed{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
.kq-status-need-grading{background:#fff7ed;color:#c2410c;border:1px solid #fed7aa}

.kq-legend-bar{display:flex;align-items:center;gap:16px;flex-wrap:wrap;padding:16px 20px;background:#fff;border:1px solid #e2e8f0;border-radius:14px;font-size:13px;font-weight:600;color:#334155;box-shadow:0 1px 2px rgba(0,0,0,.02)}
.kq-legend-title{font-weight:700;color:#0f172a;display:inline-flex;align-items:center;gap:6px;flex-shrink:0}
.kq-legend-items{display:flex;align-items:center;gap:10px;flex-wrap:wrap}
.kq-legend-item{display:inline-flex;align-items:center;gap:8px;padding:5px 12px;border-radius:8px;background:#f8fafc;border:1px solid #e2e8f0;font-size:13px;white-space:nowrap}
.kq-legend-dot{width:10px;height:10px;border-radius:50%;display:inline-block;flex-shrink:0}
.dot-correct{background:#10b981;box-shadow:0 0 0 3px #d1fae5}
.dot-incorrect{background:#ef4444;box-shadow:0 0 0 3px #fee2e2}
.dot-pending{background:#f59e0b;box-shadow:0 0 0 3px #fef3c7}

.kq-questions-list{display:flex;flex-direction:column;gap:20px}
.kq-group-header{background:#f1f5f9;border-left:4px solid #0284c7;padding:14px 18px;border-radius:10px;font-size:15px;font-weight:700;color:#0f172a}
.kq-q-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;border-left:5px solid #cbd5e1;padding:22px;display:flex;flex-direction:column;gap:16px;transition:all .2s ease;box-shadow:0 1px 3px rgba(0,0,0,.02)}
.kq-q-card.st-correct{border-left-color:#10b981;background:linear-gradient(180deg,#fff 0%,#f0fdf4 100%)}
.kq-q-card.st-incorrect{border-left-color:#ef4444;background:linear-gradient(180deg,#fff 0%,#fef2f2 100%)}
.kq-q-card.st-pending{border-left-color:#f59e0b;background:linear-gradient(180deg,#fff 0%,#fffbe6 100%)}

.kq-q-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
.kq-q-num{font-size:15px;font-weight:800;color:#0f172a;display:inline-flex;align-items:center;gap:8px}
.kq-q-points{font-size:12px;font-weight:700;color:#64748b;background:#f1f5f9;padding:4px 10px;border-radius:20px}

.kq-q-badge{display:inline-flex;align-items:center;gap:6px;font-size:12px;font-weight:700;padding:5px 12px;border-radius:20px}
.badge-correct{background:#ecfdf5;color:#047857;border:1px solid #a7f3d0}
.badge-incorrect{background:#fef2f2;color:#b91c1c;border:1px solid #fecaca}
.badge-pending{background:#fffbe6;color:#b45309;border:1px solid #ffe58f}

.kq-q-content{font-size:15px;color:#1e293b;line-height:1.6}
.kq-q-content p{margin-bottom:8px}

.kq-options-grid{display:flex;flex-direction:column;gap:10px}
.kq-opt-item{display:flex;align-items:flex-start;gap:12px;padding:12px 16px;border-radius:10px;border:1px solid #e2e8f0;background:#f8fafc;font-size:14px;color:#334155;transition:all .15s ease}
.kq-opt-item.is-selected{background:#eff6ff;border-color:#93c5fd;color:#1e40af;font-weight:600}
.kq-opt-item.is-correct-opt{background:#ecfdf5;border-color:#6ee7b7;color:#065f46;font-weight:700}
.kq-opt-item.is-selected.is-correct-opt{background:#d1fae5;border-color:#34d399;color:#047857}
.kq-opt-item.is-selected.is-wrong-opt{background:#fef2f2;border-color:#fca5a5;color:#991b1b}
.kq-opt-lbl{font-weight:800;width:26px;height:26px;border-radius:50%;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:12px;flex-shrink:0}
.is-selected .kq-opt-lbl{background:#bfdbfe;color:#1e3a8a}
.is-correct-opt .kq-opt-lbl{background:#a7f3d0;color:#064e3b}
.is-wrong-opt .kq-opt-lbl{background:#fecaca;color:#7f1d1d}
.kq-opt-state{font-weight:700;color:#047857;font-size:12px;white-space:nowrap}

.kq-compare-box{display:grid;grid-template-columns:1fr 1fr;gap:14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px}
.kq-cmp-col{display:flex;flex-direction:column;gap:6px;background:#fff;padding:12px 14px;border-radius:8px;border:1px solid #e2e8f0}
.kq-cmp-label{font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.3px;display:flex;align-items:center;gap:6px}
.kq-cmp-val{font-size:13px;font-weight:600;color:#0f172a;word-break:break-word;line-height:1.5}

.kq-exp-box{background:#f0f9ff;border:1px solid #bae6fd;border-left:4px solid #0284c7;border-radius:10px;padding:14px 16px;color:#0369a1;font-size:13.5px;line-height:1.6}
.kq-exp-title{font-weight:700;display:flex;align-items:center;gap:6px;margin-bottom:6px;color:#0284c7}

@media (max-width: 992px) {
    .kq-metrics-grid{grid-template-columns:repeat(3,1fr)}
}

@media (max-width: 768px) {
    .kq-card{padding:16px}
    .kq-profile-banner{flex-direction:column;align-items:stretch;gap:14px}
    .kq-profile-title{font-size:18px}
    .kq-profile-meta{flex-direction:column;align-items:stretch;gap:8px}
    .kq-meta-chip{font-size:12px;padding:6px 12px;justify-content:flex-start}
    .kq-metrics-grid{grid-template-columns:repeat(2,1fr);gap:12px}
    .kq-metric-card{padding:14px 12px}
    .kq-metric-val{font-size:18px}
    .kq-legend-bar{padding:14px;gap:10px;flex-direction:column;align-items:flex-start}
    .kq-legend-items{width:100%;flex-direction:row;flex-wrap:wrap;gap:8px}
    .kq-legend-item{font-size:12px;padding:5px 10px;white-space:normal}
    .kq-q-card{padding:16px}
    .kq-q-head{flex-direction:column;align-items:flex-start;gap:8px}
    .kq-compare-box{grid-template-columns:1fr;gap:10px;padding:12px}
}

@media (max-width: 480px) {
    .kq-metrics-grid{grid-template-columns:1fr 1fr;gap:10px}
    .kq-legend-items{flex-direction:column;align-items:stretch}
    .kq-legend-item{justify-content:flex-start}
}
</style>

<div class="col-md-12">
    <x-center.page-header
        title="{{ $pageTitle }}"
        description="{{ $pageSubtitle }}"
        icon="fa-bar-chart"
    >
        <x-slot:actions>
            <a href="{{ $backRoute }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left"></i> <span>Trở về danh sách</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    <div class="kq-detail-wrap">
        <div class="kq-card">
            <div class="kq-profile-banner">
                <div class="kq-profile-main">
                    <h3 class="kq-profile-title">{{ $examTitle }}</h3>
                    @if($examDescription)
                        <div class="kq-profile-desc">{{ $examDescription }}</div>
                    @endif
                    <div class="kq-profile-meta">
                        <span class="kq-meta-chip">
                            <i class="fa fa-id-card-o"></i> User ID: <strong>{{ $studentCode }}</strong>
                        </span>
                        <span class="kq-meta-chip">
                            <i class="fa fa-user"></i> Họ tên: <strong>{{ $studentName }}</strong>
                        </span>
                        <span class="kq-meta-chip">
                            <i class="fa fa-envelope-o"></i> Email: <strong>{{ $studentEmail ?: '—' }}</strong>
                        </span>
                        <span class="kq-meta-chip">
                            <i class="fa fa-phone"></i> Điện thoại: <strong>{{ $studentPhone ?: '—' }}</strong>
                        </span>
                        <span class="kq-meta-chip">
                            <i class="fa fa-calendar"></i> Ngày thi: <strong>{{ $attemptDateDisplay }}</strong>
                        </span>
                    </div>
                </div>
                <div>
                    <span class="{{ $passStatusClass }}">
                        <i class="fa {{ $passStatusIcon }}"></i> {{ $passStatusLabel }}
                    </span>
                </div>
            </div>
        </div>

        <div class="kq-metrics-grid">
            @foreach($summaryCards as $card)
                <div class="kq-metric-card">
                    <div class="kq-metric-header">
                        <span class="kq-metric-title">{{ $card['title'] }}</span>
                        <div class="kq-metric-icon" style="background:{{ $card['bg'] }};color:{{ $card['color'] }}">
                            <i class="fa {{ $card['icon'] }}"></i>
                        </div>
                    </div>
                    <div class="kq-metric-val">{{ $card['value'] }}</div>
                    <div class="kq-metric-sub">{{ $card['subtext'] }}</div>
                </div>
            @endforeach
        </div>

        @if(!empty($sectionRows))
            <section class="kq-card" aria-label="Kết quả từng phần thi">
                <h3 style="margin:0 0 16px;font-size:16px;font-weight:700">Điểm từng phần thi</h3>
                <div style="overflow-x:auto">
                    @include('trungtam.kqthi._section_scores', ['sectionRows' => $sectionRows])
                </div>
            </section>
        @endif

        <div class="kq-legend-bar">
            <span class="kq-legend-title"><i class="fa fa-info-circle"></i> Phân loại câu hỏi:</span>
            <div class="kq-legend-items">
                <div class="kq-legend-item">
                    <span class="kq-legend-dot dot-correct"></span>
                    <span>Đáp án đúng (Xanh lá)</span>
                </div>
                <div class="kq-legend-item">
                    <span class="kq-legend-dot dot-incorrect"></span>
                    <span>Đáp án sai (Màu đỏ)</span>
                </div>
                <div class="kq-legend-item">
                    <span class="kq-legend-dot dot-pending"></span>
                    <span>Chưa chấm (Màu vàng - Tự luận/Ghi âm)</span>
                </div>
            </div>
        </div>

        <div class="kq-questions-list">
            @if(empty($reviewItems) || $totalQuestions === 0)
                <div class="kq-card" style="text-align:center;padding:48px 24px;color:#64748b">
                    <div style="font-size:40px;color:#cbd5e1;margin-bottom:12px">
                        <i class="fa fa-folder-open-o"></i>
                    </div>
                    <h4 style="font-size:16px;font-weight:700;color:#334155;margin-bottom:6px">Chưa có danh sách câu hỏi chi tiết</h4>
                    <p style="font-size:13px;color:#64748b;margin:0">Đề thi này hoặc lượt làm bài hiện chưa lưu dữ liệu chi tiết từng câu hỏi trong cơ sở dữ liệu.</p>
                </div>
            @else
                @foreach($reviewItems as $item)
                    @if(($item['kind'] ?? '') === 'group_header')
                        <div class="kq-group-header">
                            <i class="fa fa-folder-open-o"></i> {!! $item['content'] !!}
                        </div>
                    @elseif(($item['kind'] ?? '') === 'question')
                        <div class="kq-q-card {{ $item['card_class'] ?? 'st-incorrect' }}">
                            <div class="kq-q-head">
                                <div class="kq-q-num">
                                    <span>Câu {{ $item['number'] }}</span>
                                    @if(!empty($item['section_name']))
                                        <span style="font-size:12px;font-weight:600;color:#64748b;background:#f1f5f9;padding:2px 8px;border-radius:6px">
                                            {{ $item['section_name'] }}
                                        </span>
                                    @endif
                                </div>
                                <div style="display:flex;align-items:center;gap:10px">
                                    <span class="kq-q-points">{{ $item['points'] }} điểm</span>
                                    <span class="kq-q-badge {{ $item['badge_class'] ?? 'badge-incorrect' }}">
                                        <i class="fa {{ $item['badge_icon'] ?? 'fa-times-circle' }}"></i> {{ $item['status_label'] }}
                                    </span>
                                </div>
                            </div>

                            <div class="kq-q-content">
                                {!! $item['content'] !!}
                            </div>

                            @if(($item['display_mode'] ?? '') === 'choice' && !empty($item['options']))
                                <div class="kq-options-grid">
                                    @foreach($item['options'] as $opt)
                                        <div class="kq-opt-item {{ $opt['class'] ?? '' }}">
                                            <span class="kq-opt-lbl">{{ $opt['label'] ?? '' }}</span>
                                            <div style="flex:1">{!! $opt['content'] ?? '' !!}</div>
                                            @if(!empty($opt['state_label']))
                                                <span class="kq-opt-state">{{ $opt['state_label'] }}</span>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            @endif

                            <div class="kq-compare-box">
                                <div class="kq-cmp-col">
                                    <span class="kq-cmp-label"><i class="fa fa-user"></i> Đáp án học viên chọn / trả lời:</span>
                                    <div class="kq-cmp-val" style="color:{{ $item['status_color'] ?? '#b91c1c' }}">
                                        {!! $item['student_answer_text'] ? e($item['student_answer_text']) : '<em>(Chưa trả lời)</em>' !!}
                                    </div>
                                </div>
                                <div class="kq-cmp-col">
                                    <span class="kq-cmp-label"><i class="fa fa-check-square"></i> Đáp án đúng hệ thống:</span>
                                    <div class="kq-cmp-val" style="color:#047857">
                                        {!! $item['correct_answer_text'] ? e($item['correct_answer_text']) : '<em>(Tự luận / Chưa có đáp án sẵn)</em>' !!}
                                    </div>
                                </div>
                            </div>

                            @if(!empty($item['explanation']))
                                <div class="kq-exp-box">
                                    <div class="kq-exp-title">
                                        <i class="fa fa-lightbulb-o"></i> Lời giải chi tiết:
                                    </div>
                                    <div>{!! $item['explanation'] !!}</div>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            @endif
        </div>
    </div>
</div>
@endsection
