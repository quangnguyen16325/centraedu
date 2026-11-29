@extends('trungtam.center_sv_master')
@section('page_title', 'Báo cáo tiến độ')
@section('content')
@php
    $overall = (float)($report['overall_percent'] ?? 0);
    $video = $report['video'] ?? ['done' => 0, 'total' => 0, 'percent' => 0];
    $live = $report['live'] ?? ['done' => 0, 'total' => 0, 'percent' => 0];
    $showAll = (bool)($report['show_all'] ?? false);
@endphp
<style>
.report-wrap{display:block}
.report-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:22px}
.report-stat-grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:20px}
.report-stat{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:22px}
.report-stat-head{display:flex;align-items:center;justify-content:space-between;margin-bottom:14px}
.report-stat-icon{width:46px;height:46px;border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:18px}
.report-stat-num{font-size:30px;font-weight:800;color:#0f172a;line-height:1}
.report-stat-label{font-size:13px;color:#64748b;margin-top:6px}
.report-bar{height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden;margin-top:16px}
.report-bar-fill{height:100%;border-radius:999px}
.report-table{width:100%;border-collapse:collapse}
.report-table th{font-size:11px;color:#64748b;text-transform:uppercase;letter-spacing:.6px;text-align:left;padding:12px;border-bottom:1px solid #e2e8f0}
.report-table td{padding:14px 12px;border-bottom:1px solid #f1f5f9;font-size:13px;color:#334155;vertical-align:middle}
.report-pill{display:inline-flex;align-items:center;gap:6px;padding:5px 10px;border-radius:999px;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);font-weight:700;font-size:12px}
.report-detail-btn{border:0;background:transparent;color:#0f172a;padding:0;font-weight:700;text-align:left}
.report-detail-btn:hover{color:var(--primary-color,#1E3A8A);text-decoration:none}
.report-percent{display:inline-flex;align-items:center;justify-content:center;min-width:58px;padding:5px 10px;border-radius:999px;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);font-size:14px;font-weight:800}
.report-percent.live{background:#dcfce7;color:#16a34a}
.report-percent.overall{background:var(--primary-color,#1E3A8A);color:#fff;box-shadow:0 4px 10px rgba(var(--primary-rgb,30, 58, 138),.18)}
.report-status{display:inline-flex;align-items:center;justify-content:center;padding:5px 10px;border-radius:999px;font-size:12px;font-weight:700;white-space:nowrap}
.report-status.active{background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A)}
.report-status.upcoming{background:#eff6ff;color:#2563eb}
.report-status.completed{background:#dcfce7;color:#15803d}
.report-status.locked{background:#f1f5f9;color:#475569}
.report-status.cancelled{background:#fee2e2;color:#dc2626}
.report-status.unknown{background:#f8fafc;color:#64748b}
.report-modal .modal-content{border-radius:16px;border:0;box-shadow:0 24px 70px rgba(15,23,42,.24);overflow:hidden}
.report-modal .modal-header{padding:20px 22px;border:0;background:linear-gradient(135deg,rgba(var(--primary-rgb,30, 58, 138),.1),#f8fafc)}
.report-modal .modal-title{font-size:18px;font-weight:800;color:#0f172a;display:flex;align-items:center;gap:10px}
.report-modal-sub{font-size:12px;color:#64748b;margin-top:5px;font-weight:600}
.report-modal .modal-body{padding:18px 22px 22px;background:#fff}
.report-detail-list{list-style:none;margin:0;padding:0}
.report-detail-scroll{max-height:520px;overflow-y:auto;padding-right:8px}
.report-detail-scroll::-webkit-scrollbar{width:6px}
.report-detail-scroll::-webkit-scrollbar-thumb{background:#cbd5e1;border-radius:999px}
.report-detail-list li{display:flex;justify-content:space-between;gap:14px;padding:14px;border:1px solid #e2e8f0;border-radius:12px;margin-bottom:10px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.03)}
.report-detail-list li:last-child{margin-bottom:0}
.report-detail-main{display:flex;gap:12px;min-width:0}
.report-detail-icon{width:38px;height:38px;border-radius:12px;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px}
.report-detail-title{font-weight:800;color:#0f172a;line-height:1.35}
.report-detail-meta{font-size:12px;color:#64748b;margin-top:4px}
.report-detail-badge{align-self:flex-start;border-radius:999px;background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A);padding:5px 10px;font-size:11px;font-weight:800;white-space:nowrap}
.report-empty{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;color:#94a3b8;padding:34px 20px;border:1px dashed #cbd5e1;border-radius:14px;background:#f8fafc}
.report-empty i{font-size:28px;color:#cbd5e1;margin-bottom:10px}
@media(max-width:980px){.report-stat-grid{grid-template-columns:1fr}}
</style>

<x-center.page-header
    title="Báo cáo tiến độ"
    :description="'Theo dõi tiến độ tự học và tham gia lớp học trực tuyến của bạn.'"
    icon="fa-pie-chart"
    :badge="($report['class_count'] ?? 0) . ' lớp học · ' . rtrim(rtrim(number_format($overall, 1), '0'), '.') . '% hoàn thành'"
    :action-url="$showAll ? route('center.hv.report') : route('center.hv.report', ['all' => 1])"
    :action-label="$showAll ? 'Chỉ xem lớp đang học' : 'Xem tất cả lớp'"
    action-icon="fa-list"
/>

<div class="report-wrap">
    <div>
        <div class="report-stat-grid">
            <div class="report-stat">
                <div class="report-stat-head">
                    <div>
                        <div class="report-stat-num">{{ $video['done'] }}/{{ $video['total'] }}</div>
                        <div class="report-stat-label">Tiến độ tự học (Video/Bài tập)</div>
                    </div>
                    <div class="report-stat-icon" style="background:rgba(var(--primary-rgb,30, 58, 138),.08);color:var(--primary-color,#1E3A8A)"><i class="fa fa-play-circle"></i></div>
                </div>
                <div style="font-size:12px;color:#64748b">{{ rtrim(rtrim(number_format($video['percent'], 1), '0'), '.') }}% hoàn thành</div>
                <div class="report-bar"><div class="report-bar-fill" style="width:{{ $video['percent'] }}%;background:var(--primary-color,#1E3A8A)"></div></div>
            </div>

            <div class="report-stat">
                <div class="report-stat-head">
                    <div>
                        <div class="report-stat-num">{{ $live['done'] }}/{{ $live['total'] }}</div>
                        <div class="report-stat-label">Tiến độ tương tác (Live Class)</div>
                    </div>
                    <div class="report-stat-icon" style="background:#dcfce7;color:#16a34a"><i class="fa fa-video-camera"></i></div>
                </div>
                <div style="font-size:12px;color:#64748b">{{ rtrim(rtrim(number_format($live['percent'], 1), '0'), '.') }}% có mặt theo dữ liệu điểm danh</div>
                <div class="report-bar"><div class="report-bar-fill" style="width:{{ $live['percent'] }}%;background:#16a34a"></div></div>
            </div>
        </div>

        <div class="report-card">
            <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:8px">
                <h3 style="margin:0;font-size:16px;font-weight:800;color:#0f172a">{{ $showAll ? 'Tất cả lớp học' : 'Lớp đang học' }}</h3>
                <span class="report-pill"><i class="fa fa-sliders"></i> Ngưỡng live mặc định 70%</span>
            </div>
            <div style="overflow:auto">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>Lớp học</th>
                            <th>Trạng thái</th>
                            <th>Tự học</th>
                            <th>% Tự học</th>
                            <th>Live class</th>
                            <th>% Live class</th>
                            <th>Tổng hợp</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($report['classes'] as $class)
                            <tr>
                                <td>
                                    <div style="font-weight:700;color:#0f172a">{{ $class['ten_lop'] }}</div>
                                    <div style="font-size:11px;color:#94a3b8">{{ $class['ma_lop'] ?? '' }}</div>
                                </td>
                                <td>
                                    <span class="report-status {{ $class['status']['type'] }}">{{ $class['status']['label'] }}</span>
                                </td>
                                <td>
                                    <button type="button" class="report-detail-btn" data-toggle="modal" data-target="#videoModal{{ $class['id'] }}">
                                        {{ $class['video']['done'] }}/{{ $class['video']['total'] }} bài
                                    </button>
                                </td>
                                <td>
                                    <span class="report-percent">{{ rtrim(rtrim(number_format($class['video']['percent'], 1), '0'), '.') }}%</span>
                                </td>
                                <td>
                                    <button type="button" class="report-detail-btn" data-toggle="modal" data-target="#liveModal{{ $class['id'] }}">
                                        {{ $class['live']['done'] }}/{{ $class['live']['total'] }} buổi
                                    </button>
                                    <div style="font-size:11px;color:#94a3b8">Ngưỡng: {{ $class['live']['threshold_percent'] }}%</div>
                                </td>
                                <td>
                                    <span class="report-percent live">{{ rtrim(rtrim(number_format($class['live']['percent'], 1), '0'), '.') }}%</span>
                                </td>
                                <td><span class="report-percent overall">{{ rtrim(rtrim(number_format($class['overall_percent'], 1), '0'), '.') }}%</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" style="text-align:center;color:#94a3b8;padding:34px">{{ $showAll ? 'Chưa có dữ liệu lớp học để hiển thị báo cáo.' : 'Chưa có lớp đang học có nội dung để hiển thị báo cáo.' }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($report['classes']->hasPages())
                <x-center.pagination :paginator="$report['classes']" :query="request()->query()" item-label="lớp học" />
            @endif
            @foreach($report['classes'] as $class)
                <div class="modal fade report-modal" id="videoModal{{ $class['id'] }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"><span class="report-detail-icon"><i class="fa fa-play"></i></span>Bài tự học đã hoàn thành</h4>
                                <div class="report-modal-sub">{{ $class['ten_lop'] }} · {{ $class['video']['done'] }}/{{ $class['video']['total'] }} bài</div>
                            </div>
                            <div class="modal-body">
                                @if(empty($class['video']['completed_items']))
                                    <div class="report-empty">
                                        <i class="fa fa-folder-open-o"></i>
                                        <div>Chưa có bài nào được ghi nhận hoàn thành.</div>
                                    </div>
                                @else
                                    <div class="report-detail-scroll">
                                    <ul class="report-detail-list">
                                        @foreach($class['video']['completed_items'] as $item)
                                            <li>
                                                <div class="report-detail-main">
                                                    <span class="report-detail-icon"><i class="fa fa-check"></i></span>
                                                    <div>
                                                        <div class="report-detail-title">{{ $item['title'] }}</div>
                                                        <div class="report-detail-meta">Đã hoàn thành</div>
                                                    </div>
                                                </div>
                                                <span class="report-detail-badge">{{ $item['type'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal fade report-modal" id="liveModal{{ $class['id'] }}" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                <h4 class="modal-title"><span class="report-detail-icon" style="background:#dcfce7;color:#16a34a"><i class="fa fa-video-camera"></i></span>Buổi live đã tham gia</h4>
                                <div class="report-modal-sub">{{ $class['ten_lop'] }} · {{ $class['live']['done'] }}/{{ $class['live']['total'] }} buổi</div>
                            </div>
                            <div class="modal-body">
                                @if(empty($class['live']['completed_items']))
                                    <div class="report-empty">
                                        <i class="fa fa-calendar-o"></i>
                                        <div>Chưa có buổi live nào được ghi nhận có mặt.</div>
                                    </div>
                                @else
                                    <div class="report-detail-scroll">
                                    <ul class="report-detail-list">
                                        @foreach($class['live']['completed_items'] as $item)
                                            <li>
                                                <div class="report-detail-main">
                                                    <span class="report-detail-icon" style="background:#dcfce7;color:#16a34a"><i class="fa fa-check"></i></span>
                                                    <div>
                                                        <div class="report-detail-title">{{ $item['title'] }}</div>
                                                        <div class="report-detail-meta">{{ $item['date'] }}{{ !empty($item['time']) ? ' · ' . $item['time'] : '' }}</div>
                                                    </div>
                                                </div>
                                                <span class="report-detail-badge">{{ $item['platform'] }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@stop
