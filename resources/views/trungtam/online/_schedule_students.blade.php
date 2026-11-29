<div class="bhtt-student-modal-copy">
    <strong>{{ $className }}</strong>
    @if($classCode)
        <span>{{ $classCode }}</span>
    @endif
</div>
<div class="bhtt-student-presence-context" data-student-presence-context hidden></div>
<div class="bhtt-student-presence-summary" data-student-presence-summary hidden>
    @include('trungtam.online._session_presence', ['presenceUrl' => ''])
</div>
<div class="bhtt-student-modal-list">
    @forelse($students as $student)
        <div class="bhtt-student-modal-row" data-presence-identity="{{ $student['presence_key'] }}">
            <span class="bhtt-student-avatar"><i class="fa fa-user"></i></span>
            <span class="bhtt-student-modal-info">
                <strong>{{ $student['name'] ?: 'Chưa cập nhật tên' }}</strong>
                <span>{{ $student['code'] }}@if($student['email']) · {{ $student['email'] }}@endif</span>
            </span>
            <span class="bhtt-student-presence-badge" data-student-presence-badge hidden>Trong phòng</span>
        </div>
    @empty
        <div class="bhtt-empty">Lớp học chưa có học viên.</div>
    @endforelse
</div>
