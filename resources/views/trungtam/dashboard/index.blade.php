@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<div class="col-md-12 center-dashboard">
    <x-center.page-header
        title="Tổng quan"
        description="Tổng quan hoạt động đào tạo · {{ now()->format('d/m/Y H:i') }}"
        icon="fa-dashboard"
    />

    <div class="db-grid">
        <div class="db-card db-card--primary">
            <div class="icon"><i class="fa fa-graduation-cap" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['programs'] }}</div>
            <div class="lbl">{{ $stats['program_breakdown']['programs_label'] }}</div>
        </div>
        <div class="db-card db-card--blue">
            <div class="icon"><i class="fa fa-cubes" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['courses'] }}</div>
            <div class="lbl">Khóa học</div>
        </div>
        <div class="db-card db-card--green">
            <div class="icon"><i class="fa fa-users" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['classes'] }}</div>
            <div class="lbl">{{ $stats['class_breakdown']['classes_label'] }}</div>
        </div>
        <div class="db-card db-card--amber">
            <div class="icon"><i class="fa fa-book" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['subjects'] }}</div>
            <div class="lbl">Môn học</div>
        </div>
        <div class="db-card db-card--pink">
            <div class="icon"><i class="fa fa-user" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['students'] }}</div>
            <div class="lbl">Học viên</div>
        </div>
        <div class="db-card db-card--sky">
            <div class="icon"><i class="fa fa-user-secret" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['teachers'] }}</div>
            <div class="lbl">Giảng viên</div>
        </div>
        <div class="db-card db-card--red">
            <div class="icon"><i class="fa fa-play-circle" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['lectures'] }}</div>
            <div class="lbl">Bài giảng</div>
        </div>
        <div class="db-card db-card--slate">
            <div class="icon"><i class="fa fa-database" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['questions'] }}</div>
            <div class="lbl">Câu hỏi</div>
        </div>
        <div class="db-card db-card--yellow">
            <div class="icon"><i class="fa fa-file-text-o" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['exams'] }}</div>
            <div class="lbl">Đề thi</div>
        </div>
        <div class="db-card db-card--success">
            <div class="icon"><i class="fa fa-certificate" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['certificates'] }}</div>
            <div class="lbl">Chứng chỉ</div>
        </div>
        <div class="db-card db-card--red">
            <div class="icon"><i class="fa fa-clock-o" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['late'] }}</div>
            <div class="lbl">Vào muộn</div>
        </div>
        <div class="db-card db-card--green">
            <div class="icon"><i class="fa fa-envelope-o" aria-hidden="true"></i></div>
            <div class="num">{{ $stats['pending_leave'] }}</div>
            <div class="lbl">Đơn chờ duyệt</div>
        </div>
    </div>

    <div class="db-row">
        <div class="db-panel">
            <h4><i class="fa fa-bolt db-panel-icon--amber" aria-hidden="true"></i> Hoạt động gần đây</h4>
            <ul class="db-activity">
                @forelse($activity as $a)
                <li>
                    <span class="dot" style="--activity-color: {{ $a->color }}"></span>
                    <div><strong>{{ $a->label }}</strong><br><time>{{ $a->time }}</time></div>
                </li>
                @empty
                <li class="db-activity-empty">Chưa có hoạt động</li>
                @endforelse
            </ul>
        </div>

        <div class="db-panel">
            <h4><i class="fa fa-flash" aria-hidden="true"></i> Truy cập nhanh</h4>
            <div class="db-quick">
                <a href="/admincp/center/chuong-trinh/them"><i class="fa fa-plus-circle" aria-hidden="true"></i>Thêm CT</a>
                <a href="/admincp/center/lop-hoc/them"><i class="fa fa-users" aria-hidden="true"></i>Thêm lớp</a>
                <a href="/admincp/center/khoa-hoc"><i class="fa fa-cubes" aria-hidden="true"></i>Khóa học</a>
                <a href="/admincp/center/bai-giang"><i class="fa fa-play-circle" aria-hidden="true"></i>Bài giảng</a>
                <a href="/admincp/center/thi"><i class="fa fa-file-text-o" aria-hidden="true"></i>Đề thi</a>
                <a href="/admincp/center/ngan-hang-cau-hoi"><i class="fa fa-database" aria-hidden="true"></i>NH Câu hỏi</a>
                <a href="/admincp/center/hoc-vien"><i class="fa fa-user" aria-hidden="true"></i>Học viên</a>
                <a href="/admincp/center/don-nghi"><i class="fa fa-envelope-o" aria-hidden="true"></i>Đơn nghỉ</a>
                <a href="/admincp/center/lich-day"><i class="fa fa-calendar" aria-hidden="true"></i>Lịch dạy</a>
                <a href="/admincp/center/bao-cao"><i class="fa fa-bar-chart" aria-hidden="true"></i>Báo cáo</a>
                <a href="/admincp/center/vao-muon"><i class="fa fa-clock-o" aria-hidden="true"></i>Vào muộn</a>
                <a href="/admincp/center/thiet-bi"><i class="fa fa-laptop" aria-hidden="true"></i>Thiết bị</a>
            </div>
        </div>
    </div>
</div>
@endsection
