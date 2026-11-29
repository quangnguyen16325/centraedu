<div class="bhtt-summary">
    <span>Hiển thị {{ $classes->firstItem() ?? 0 }}-{{ $classes->lastItem() ?? 0 }} / {{ $classes->total() }} lớp học</span>
    <span><i class="fa fa-info-circle"></i> Mở một lớp để xem các buổi học</span>
</div>

@forelse($classes as $class)
    <article class="bhtt-class-card">
        <div class="bhtt-class-head">
            <div class="bhtt-class-title">
                <span class="bhtt-class-icon"><i class="fa fa-users"></i></span>
                <div>
                    <h3>{{ $class['name'] }}@if($class['code'])<span class="bhtt-class-code">{{ $class['code'] }}</span>@endif</h3>
                    <div class="bhtt-class-meta">
                        <span><i class="fa fa-calendar"></i> {{ $class['date_range'] }}</span>
                        <span><i class="fa fa-users"></i> {{ $class['student_count'] }} học viên</span>
                        <span><i class="fa fa-list-ol"></i> {{ $class['session_count'] }} buổi trong bộ lọc</span>
                    </div>
                </div>
            </div>
            <span class="bhtt-status bhtt-status-{{ $class['status'] }}">{{ $class['status_label'] }}</span>
        </div>
        <div class="bhtt-class-body">
            <div class="bhtt-info-block">
                <div class="bhtt-people-row">
                    <div class="bhtt-info-label">Giáo viên</div>
                    <div class="bhtt-teacher-list">
                        @forelse($class['teacher_people'] as $teacher)
                            <span class="bhtt-person-chip" data-presence-identity="{{ $teacher['key'] }}">@if($teacher['code'])<strong>{{ $teacher['code'] }}</strong>@endif {{ $teacher['name'] }}</span>
                        @empty
                            <span class="bhtt-more">Chưa phân công</span>
                        @endforelse
                    </div>
                </div>
                <div class="bhtt-people-row">
                    <div class="bhtt-info-label">Học viên</div>
                    <div class="bhtt-student-list">
                        @forelse($class['students'] as $student)
                            <span class="bhtt-person-chip" data-presence-identity="{{ $student['presence_key'] }}"><strong>{{ $student['masv'] }}</strong> {{ $student['name'] ?: 'Chưa cập nhật tên' }}</span>
                        @empty
                            <span class="bhtt-more">Chưa có học viên</span>
                        @endforelse
                        @if($class['student_count'] > count($class['students']))
                            <button type="button" class="bhtt-more bhtt-more-button js-show-students" data-students-url="{{ $class['students_url'] }}">
                                + {{ $class['student_count'] - count($class['students']) }} học viên
                            </button>
                        @endif
                    </div>
                </div>
            </div>
            <div class="bhtt-info-block">
                <div class="bhtt-next-heading">
                    <div class="bhtt-info-label">Buổi học tiếp theo</div>
                    @if($isAdmin && $class['next_session'])
                        @include('trungtam.online._session_presence', ['presenceUrl' => $class['next_session']['presence_url']])
                    @endif
                </div>
                @if($class['next_session'])
                    <div class="bhtt-next" data-online-session="{{ $class['next_session']['id'] }}">
                        <div>
                            <div class="bhtt-next-meta">
                                <span class="bhtt-next-date"><i class="fa fa-calendar-o"></i> {{ $class['next_session']['date'] }}</span>
                                <span class="bhtt-next-value">{{ $class['next_session']['platform_info']['label'] }}</span>
                            </div>
                            <div class="bhtt-next-time">{{ $class['next_session']['start_time'] }} <span>–</span> {{ $class['next_session']['end_time'] }}</div>
                        </div>
                        <div class="bhtt-next-actions">
                            @include('trungtam.online._session_entry', ['session' => (object)$class['next_session']])
                        </div>
                    </div>
                @else
                    <div class="bhtt-next bhtt-next-empty">Không có buổi học sắp diễn ra trong bộ lọc.</div>
                @endif
            </div>
        </div>
        <div class="bhtt-class-footer">
            <span style="color:#64748b;font-size:12px"><i class="fa fa-building"></i> {{ $class['room'] }}</span>
            <div class="bhtt-footer-actions">
                <a href="{{ $class['detail_url'] }}" class="bhtt-button"><i class="fa fa-eye"></i> Chi tiết lớp</a>
                <button type="button" class="bhtt-button bhtt-toggle js-toggle-sessions" aria-expanded="false" data-sessions-url="{{ $class['sessions_url'] }}" data-panel-id="bhtt-sessions-{{ $class['id'] }}">
                    <i class="fa fa-chevron-down"></i> Xem buổi học
                </button>
            </div>
        </div>
        <div id="bhtt-sessions-{{ $class['id'] }}" class="bhtt-sessions-panel" hidden></div>
    </article>
@empty
    <div class="bhtt-filter-card bhtt-empty"><i class="fa fa-calendar-o" style="font-size:28px;display:block;margin-bottom:8px"></i>Không tìm thấy lớp học trực tuyến phù hợp.</div>
@endforelse

@include('center.partials.center_pagination', ['paginator' => $classes, 'itemLabel' => 'lớp học'])
