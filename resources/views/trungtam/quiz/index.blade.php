@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
.qd-header {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%) !important;
    border-radius: 16px;
    padding: 24px 28px;
    color: #fff;
    margin-bottom: 20px;
    box-shadow: 0 4px 20px rgba(87, 16, 16, 0.15);
}
.qd-header h3 {
    margin: 0 0 4px;
    font-weight: 800;
    font-size: 20px !important;
    font-family: Inter, sans-serif;
    color: #fff !important;
}
.qd-header p {
    margin: 0;
    opacity: .85;
    font-size: 13px !important;
}
.ctr-stat-row{display:flex;gap:12px;margin-bottom:20px;flex-wrap:wrap}
.ctr-stat{flex:1;min-width:120px;background:#fff;border-radius:12px;border:1px solid #e2e8f0;padding:16px;text-align:center}
.ctr-stat .num{
    font-size: 22px;
    font-weight: 800;
    line-height: 1;
}
.ctr-stat .lbl{
    font-size: 10px;
    color: #64748b;
    margin-top: 4px;
    text-transform: uppercase;
    letter-spacing: .5px;
}

.ctr-badge {
    height: 26px;
    padding: 0 10px;
    border-radius: 999px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 11px;
    font-weight: 600;
}
.ctr-badge-draft { background: #FFF7E6; color: #D97706; }
.ctr-badge-published { background: #DCFCE7; color: #15803D; }
.ctr-badge-closed { background: #F3F4F6; color: #6B7280; }

.cat-panel {
    background: #fff;
    border: 1px solid #dbe4f0;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 14px;
}
.cat-toolbar {
    padding: 12px 16px;
    border-bottom: 1px solid #e5e7eb;
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    gap: 12px;
}
.cat-toolbar .cat-field {
    flex: 1;
    min-width: 140px;
}
.cat-toolbar .cat-field:first-child {
    flex: 1.4;
    min-width: 180px;
}
.cat-field label {
    display: block;
    margin-bottom: 4px;
    font-size: 12px;
    font-weight: 600;
    color: #4b5563;
}
.cat-control {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    background: #fff;
    color: #111827;
    padding: 7px 10px;
    font-size: 13px;
    line-height: 1.4;
    box-sizing: border-box;
    height: 36px !important;
}
.cat-control:focus {
    outline: 0;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.18);
}
.cat-toolbar-actions {
    display: flex;
    align-items: flex-end;
    gap: 12px;
    flex-shrink: 0;
    margin-left: 4px;
}
.cat-btn {
    border: 1px solid #cbd5e1;
    border-radius: 4px;
    background: #fff;
    color: #111827;
    height: 36px !important;
    padding: 0 16px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    box-sizing: border-box;
}
.cat-btn-primary {
    border-color: #1E3A8A !important;
    background: #1E3A8A !important;
    color: #fff !important;
}
.cat-btn-primary:hover,
.cat-btn-primary:focus {
    background: #172554 !important;
    border-color: #172554 !important;
    color: #fff !important;
}
.cat-toolbar .cat-control,
.cat-toolbar .cat-btn {
    margin: 0 !important;
}

.quiz-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
    gap: 28px;
    margin-bottom: 24px;
}
.quiz-card {
    background: #fff;
    border-radius: 18px;
    border: 1px solid #EEF2F7;
    box-shadow: 0 8px 24px rgba(15,23,42,.06);
    transition: all 250ms ease;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    overflow: hidden;
}
.quiz-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 40px rgba(15,23,42,.12);
}
.quiz-card-top {
    padding: 24px;
    display: flex;
    flex-direction: column;
    gap: 22px;
}
.quiz-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
}
.quiz-card-badge-row {
    margin-bottom: 14px;
}
.quiz-card-id {
    font-size: 12px;
    font-weight: 600;
    color: #94A3B8;
    background: #F8FAFC;
    padding: 3px 8px;
    border-radius: 6px;
    white-space: nowrap;
}
.quiz-card-title {
    font-size: 15px;
    font-weight: 700;
    line-height: 1.4;
    color: #1e293b;
    margin: 0 0 8px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-decoration: none;
    transition: color 0.2s;
}
.quiz-card-title:hover {
    color: var(--primary-color, #1E3A8A);
    text-decoration: none;
}
.quiz-card-class {
    font-size: 13px;
    color: #64748B;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
}
.quiz-card-class i {
    color: var(--primary-color, #1E3A8A);
}

.quiz-card-divider {
    border-top: 1px solid #F1F5F9;
}

.quiz-card-info-section {
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.quiz-info-row {
    display: flex;
    gap: 10px;
    align-items: center;
    font-size: 13px;
    color: #475569;
}
.quiz-info-row i {
    color: var(--primary-color, #1E3A8A);
    width: 18px;
    text-align: center;
    font-size: 14px;
}
.quiz-info-row strong {
    font-weight: 600;
    color: #1e293b;
}

.quiz-card-footer {
    background: #FAFBFC;
    padding: 16px 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-top: 1px solid #f1f5f9;
    border-bottom-left-radius: 18px;
    border-bottom-right-radius: 18px;
}
.quiz-card-date {
    font-size: 12px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    gap: 6px;
    font-weight: 500;
}
.quiz-card-actions {
    display: flex;
    gap: 10px;
    align-items: center;
}

.btn-circle {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    border: none;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    transition: all 180ms ease;
    cursor: pointer;
    text-decoration: none;
}
.btn-circle:hover {
    transform: scale(1.08);
    text-decoration: none;
}

.btn-circle-view {
    background: #E0F2FE;
    color: #0284C7;
}
.btn-circle-view:hover {
    color: #0284C7;
}
.btn-circle-edit {
    background: #FEF3C7;
    color: #D97706;
}
.btn-circle-edit:hover {
    color: #D97706;
}
.btn-circle-del {
    background: #FEE2E2;
    color: #DC2626;
}
.btn-circle-del:hover {
    color: #DC2626;
}

.ctr-card {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(0,0,0,.04);
}
.ctr-card h4 {
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    margin: 0 0 14px;
    padding-bottom: 10px;
    border-bottom: 2px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 8px;
}
.cat-hero-btn {
    background: rgba(255,255,255,0.2) !important;
    color: #fff !important;
    border: none !important;
    border-radius: 10px !important;
    padding: 10px 20px !important;
    font-weight: 600 !important;
    font-size: 13px !important;
    cursor: pointer;
    text-decoration: none !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    transition: all 0.2s ease;
    position: relative;
    z-index: 2;
}
.cat-hero-btn:hover,
.cat-hero-btn:focus {
    background: rgba(255,255,255,0.3) !important;
    color: #fff !important;
    text-decoration: none !important;
    transform: translateY(-1px);
}
</style>

@php
    $classSelectOptions = collect($classes ?? [])->map(function($c) {
        return [
            'value' => (string)$c->id,
            'label' => $c->ten_lop . ($c->ma_lop ? ' (' . $c->ma_lop . ')' : ''),
            'title' => $c->ten_lop . ($c->ma_lop ? ' (' . $c->ma_lop . ')' : ''),
        ];
    })->values()->all();

    $statusSelectOptions = \App\Constants\CenterQuizConstants::STATUS_SELECT_OPTIONS;
@endphp

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        title="Quản lý Quiz"
        description="Quiz kiểm tra theo bài học · Trung tâm đào tạo"
        icon="fa-question-circle"
    >
        <x-slot name="actions">
            <a href="/admincp/center/quiz/them" class="center-page-header-btn">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Tạo Quiz</span>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="[
        ['count' => number_format($stats->total ?? 0), 'label' => 'TỔNG QUIZ', 'icon' => 'fa-question-circle', 'type' => 'primary'],
        ['count' => number_format($stats->published ?? 0), 'label' => 'ĐÃ PHÁT HÀNH', 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['count' => number_format($stats->draft ?? 0), 'label' => 'NHÁP', 'icon' => 'fa-pencil', 'type' => 'warning'],
        ['count' => number_format($stats->closed ?? 0), 'label' => 'ĐÃ ĐÓNG', 'icon' => 'fa-lock', 'type' => 'muted'],
    ]" />

    <x-center.filter-bar
        action="/admincp/center/quiz"
        id="quiz-filter-form"
        title="Bộ lọc"
        :collapsible="true"
        :default-collapsed="empty(array_filter([request('q'), request('center_lhp_id'), request('lhp_id'), request('status')]))"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="request('q') ?? ''"
        search-placeholder="Tìm tên quiz..."
        reset-url="/admincp/center/quiz"
    >
        <x-slot name="fields">
            <x-center.form-select
                id="quiz-filter-class"
                name="center_lhp_id"
                :options="$classSelectOptions"
                :selected="request('center_lhp_id') ?: request('lhp_id')"
                placeholder="Tất cả Lớp học"
                label="Lớp học"
            />
            <x-center.form-select
                id="quiz-filter-status"
                name="status"
                :options="$statusSelectOptions"
                :selected="request('status')"
                placeholder="Tất cả trạng thái"
                label="Trạng thái"
            />
        </x-slot>
    </x-center.filter-bar>

    <div class="quiz-grid" style="margin-top: 20px;">
        @forelse($quizzes as $q)
        <div class="quiz-card">
            <div class="quiz-card-top">
                <div class="quiz-card-header">
                    <div style="flex: 1;">
                        <div class="quiz-card-badge-row">
                            <span class="ctr-badge ctr-badge-{{ $q->status }}">{{ $q->status === 'published' ? 'Đã phát hành' : ($q->status === 'draft' ? 'Nháp' : 'Đã đóng') }}</span>
                        </div>
                        <a href="/admincp/center/quiz/{{ $q->id }}" class="quiz-card-title">{{ $q->title }}</a>
                        <div class="quiz-card-class">
                            <i class="fa fa-graduation-cap"></i>
                            {{ $q->ten_lop ?: 'Dùng chung VOD' }}
                        </div>
                    </div>
                    <div class="quiz-card-id">ID #{{ $q->id }}</div>
                </div>
                
                <div class="quiz-card-divider"></div>
                
                <div class="quiz-card-info-section">
                    <div class="quiz-info-row">
                        <i class="fa fa-clock-o"></i> 
                        <span>Thời gian làm bài: <strong>{{ $q->duration_minutes }}</strong> phút</span>
                    </div>
                    <div class="quiz-info-row">
                        <i class="fa fa-refresh"></i> 
                        <span>Số lượt làm tối đa: <strong>{{ $q->max_attempts }}</strong> lượt</span>
                    </div>
                    <div class="quiz-info-row">
                        <i class="fa fa-check-circle"></i> 
                        <span>Điểm đạt yêu cầu: <strong>≥{{ $q->pass_score }}%</strong></span>
                    </div>
                </div>
            </div>
            
            <div class="quiz-card-footer">
                <div class="quiz-card-date">
                    <i class="fa fa-calendar-o"></i>
                    <span>{{ $q->created_at ? \Carbon\Carbon::parse($q->created_at)->format('d/m/Y') : '—' }}</span>
                </div>
                <div class="quiz-card-actions">
                    <a href="/admincp/center/quiz/{{ $q->id }}" class="btn-circle btn-circle-view" title="Xem & Quản lý">
                        <i class="fa fa-eye"></i>
                    </a>
                    <a href="/admincp/center/quiz/{{ $q->id }}?open_settings=1" class="btn-circle btn-circle-edit" title="Sửa">
                        <i class="fa fa-pencil"></i>
                    </a>
                    <form action="/admincp/center/quiz/{{ $q->id }}/xoa" method="POST" style="margin:0;display:inline" onsubmit="return confirm('Bạn có chắc chắn muốn xoá Quiz này?')">
                        @csrf
                        <button type="submit" class="btn-circle btn-circle-del" title="Xóa">
                            <i class="fa fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @empty
        <div style="grid-column:1 / -1;text-align:center;padding:60px 20px;color:#94a3b8;background:#fff;border-radius:14px;border:1px solid #e2e8f0">
            <i class="fa fa-question-circle-o" style="font-size:48px;display:block;margin-bottom:12px;color:var(--primary-light, #3B82F6)"></i>
            Chưa có quiz nào · <a href="/admincp/center/quiz/them" style="color:var(--primary-color, #1E3A8A);font-weight:600">Tạo quiz đầu tiên</a>
        </div>
        @endforelse
    </div>

    @if ($quizzes->lastPage() > 1)
        <x-center.pagination
            :paginator="$quizzes"
            :query="request()->except('page')"
            item-label="quiz"
        />
    @endif
</div>
@stop
