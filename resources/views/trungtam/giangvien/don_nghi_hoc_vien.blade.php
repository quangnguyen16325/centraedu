@extends('trungtam.center_gv_master')
@section('page_title', 'Đơn nghỉ học viên')
@section('content')
<style>
.gv-leave-page{max-width:1440px;margin:0 auto}
.gv-leave-page .gv-leave-filter-field{flex:1 1 500px!important;min-width:280px!important;max-width:none!important}
.gv-leave-table-card{background:#fff;border:1px solid #e2e8f0;border-radius:14px;overflow:hidden}
.gv-leave-table-title{padding:15px 18px;border-bottom:1px solid #e2e8f0;font-size:14px;font-weight:700;color:#1e293b}
.gv-leave-table-wrap{overflow-x:auto;scrollbar-width:thin;scrollbar-color:#cbd5e1 transparent}
.gv-leave-table{width:100%;min-width:1120px;border-collapse:collapse;text-align:left}
.gv-leave-table th{padding:12px 14px;background:#f8fafc;border-bottom:1px solid #cbd5e1;font-size:10px;font-weight:700;color:#64748b;text-transform:uppercase;white-space:nowrap}
.gv-leave-table td{padding:13px 14px;border-bottom:1px solid #f1f5f9;font-size:12px;color:#334155;vertical-align:top}
.gv-leave-table tbody tr:hover td{background:#f8fafc}
.gv-leave-table tbody tr:last-child td{border-bottom:0}
.gv-leave-primary{font-weight:700;color:#0f172a}
.gv-leave-secondary{display:block;margin-top:3px;color:#64748b;font-size:11px}
.gv-leave-reason{min-width:180px;max-width:280px;white-space:normal;overflow-wrap:anywhere}
.gv-leave-badge{display:inline-flex;padding:4px 9px;border-radius:999px;background:#d1fae5;color:#047857;font-size:10px;font-weight:700;white-space:nowrap}
.gv-leave-empty{padding:36px 18px;text-align:center;color:#64748b;background:#fff}
@media(max-width:640px){.gv-leave-page .gv-leave-filter-field{min-width:0!important}}
</style>

<div class="gv-leave-page">
    <x-center.page-header
        title="Đơn nghỉ học viên đã được duyệt"
        description="Theo dõi học viên nghỉ buổi nào, nộp đơn khi nào và ai đã phê duyệt trong các lớp bạn phụ trách."
        icon="fa-calendar-check-o"
        :badge="count($leaveRequests) . ' đơn đã duyệt'"
    >
        <x-slot:actions>
            <a href="{{ $dashboardUrl }}" class="center-page-header-btn">
                <i class="fa fa-arrow-left"></i>
                <span>Về Dashboard</span>
            </a>
        </x-slot:actions>
    </x-center.page-header>

    @if(session('flash_message'))
        <div style="background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:13px">{{ session('flash_message') }}</div>
    @endif
    @if(session('flash_error'))
        <div style="background:#fef2f2;color:#b91c1c;border:1px solid #fecaca;border-radius:10px;padding:10px 14px;margin-bottom:12px;font-size:13px">{{ session('flash_error') }}</div>
    @endif

    <x-center.filter-bar
        id="student-leave-filter"
        :action="route('center.gv.student_leave')"
        title=""
        :collapsible="false"
        search-name=""
        :reset-url="route('center.gv.student_leave')"
    >
        <x-slot:fields>
            <div class="gv-leave-filter-field">
                <x-center.form-select
                    id="filter_center_lhp_id"
                    name="center_lhp_id"
                    label="Lọc theo lớp"
                    :options="$classOptions"
                    :selected="(string)($selectedClassId ?? '')"
                    placeholder="Tất cả lớp"
                    :show-placeholder="false"
                />
            </div>
        </x-slot:fields>
    </x-center.filter-bar>

    <div class="gv-leave-table-card">
        <div class="gv-leave-table-title">Danh sách đơn nghỉ đã được phê duyệt</div>
        @if($leaveRequests->isEmpty())
            <div class="gv-leave-empty">{{ $emptyStudentLeaveMessage }}</div>
        @else
            <div class="gv-leave-table-wrap">
                <table class="gv-leave-table">
                    <thead>
                        <tr>
                            <th>Học viên</th>
                            <th>Lớp</th>
                            <th>Buổi nghỉ</th>
                            <th>Lý do</th>
                            <th>Nộp đơn lúc</th>
                            <th>Duyệt lúc</th>
                            <th>Người duyệt</th>
                            <th>Trạng thái</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leaveRequests as $leave)
                            <tr>
                                <td>
                                    <span class="gv-leave-primary">{{ $leave->student_label }}</span>
                                    <span class="gv-leave-secondary">{{ $leave->masv }}</span>
                                </td>
                                <td>
                                    <span class="gv-leave-primary">{{ $leave->class_label }}</span>
                                    @if($leave->ma_lop)
                                        <span class="gv-leave-secondary">{{ $leave->ma_lop }}</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="gv-leave-primary">{{ $leave->leave_date_label }}</span>
                                    @if($leave->leave_time_label)
                                        <span class="gv-leave-secondary">{{ $leave->leave_time_label }}</span>
                                    @endif
                                </td>
                                <td class="gv-leave-reason">{{ $leave->ly_do ?: '—' }}</td>
                                <td>{{ $leave->created_at_label }}</td>
                                <td>{{ $leave->approved_at_label }}</td>
                                <td>{{ $leave->approved_by_label }}</td>
                                <td><span class="gv-leave-badge">Đã duyệt</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@stop
