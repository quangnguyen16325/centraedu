@extends('trungtam.center_gv_master')
@section('page_title', 'Bài thi của lớp')
@section('content')
<style>
.exam-class-page { --exam-accent:#059669; }
.exam-class-page .exam-back { margin-bottom:14px; }
.exam-class-page .exam-context { display:flex; align-items:center; gap:15px; background:#fff; background:linear-gradient(100deg, color-mix(in srgb, var(--exam-accent) 8%, white), #fff 45%); border:1px solid var(--border); border-left:3px solid var(--exam-accent); border-radius:14px; padding:17px 20px; margin-bottom:16px; }
.exam-class-page .exam-context-icon { width:42px; height:42px; flex:0 0 42px; display:flex; align-items:center; justify-content:center; border-radius:12px; background:color-mix(in srgb, var(--exam-accent) 12%, white); color:var(--exam-accent); font-size:18px; }
.exam-class-page .exam-context-copy { flex:1; min-width:0; }
.exam-class-page .exam-context strong { display:block; font-size:18px; overflow-wrap:anywhere; }
.exam-class-page .exam-context-code { display:block; margin-top:3px; font-size:12px; color:#64748b; }
.exam-class-page .exam-context-count { display:inline-flex; align-items:center; gap:6px; padding:7px 11px; border-radius:999px; background:color-mix(in srgb, var(--exam-accent) 10%, white); color:var(--exam-accent); font-size:12px; font-weight:800; white-space:nowrap; }
.exam-class-page .center-data-table-wrap { border-top:2px solid var(--exam-accent); }
.exam-class-page .exam-exams-table th { background:color-mix(in srgb, var(--exam-accent) 4%, #f8fafc); }
.exam-class-page .exam-exams-table tbody tr:hover td { background:color-mix(in srgb, var(--exam-accent) 3%, white); }
.exam-class-page .exam-exams-table th:nth-child(1) { width:38%; }
.exam-class-page .exam-exams-table th:nth-child(2) { width:9%; }
.exam-class-page .exam-exams-table th:nth-child(3) { width:12%; }
.exam-class-page .exam-exams-table th:nth-child(4) { width:13%; }
.exam-class-page .exam-exams-table th:nth-child(5) { width:28%; }
.exam-class-page .exam-exams-table td:first-child { font-size:13px; font-weight:700; line-height:1.45; color:var(--text); white-space:normal; overflow-wrap:anywhere; }
.exam-class-page .exam-exam-name { display:block; position:relative; padding-left:16px; white-space:normal; overflow-wrap:anywhere; }
.exam-class-page .exam-exam-name::before { content:''; position:absolute; top:.55em; left:0; width:7px; height:7px; border-radius:50%; background:var(--exam-accent); }
.exam-class-page .exam-exams-table td:nth-child(2),.exam-class-page .exam-exams-table td:nth-child(3) { color:#64748b; }
.exam-class-page .exam-status { display:inline-block; border-radius:999px; padding:5px 9px; font-size:11px; font-weight:700; background:#fff7ed; color:#9a3412; white-space:nowrap; }
.exam-class-page .exam-status.published { background:#e8f7ef; color:#166534; }
.exam-class-page .exam-actions { display:flex; flex-wrap:wrap; gap:6px; }
.exam-class-page .exam-action { display:inline-flex; align-items:center; justify-content:center; gap:5px; border-radius:8px; border:1px solid var(--border); color:var(--primary-color); background:#fff; padding:7px 9px; font-size:11px; font-weight:700; text-decoration:none; cursor:pointer; white-space:nowrap; }
.exam-class-page .exam-action-primary { background:var(--primary-color); border-color:var(--primary-color); color:#fff; }
.exam-class-page .exam-action-publish { background:color-mix(in srgb, var(--exam-accent) 6%, white); border-color:color-mix(in srgb, var(--exam-accent) 22%, white); color:var(--exam-accent); }
.exam-class-page .exam-action:hover { text-decoration:none; opacity:.85; }
.exam-class-page .exam-action-primary:hover { color:#fff; }
.exam-class-page .exam-empty { text-align:center; color:#64748b; padding:28px 14px !important; }
@media(max-width:640px) { .exam-class-page .exam-context { flex-wrap:wrap; } .exam-class-page .exam-context-count { margin-left:57px; } }
</style>

<div class="exam-class-page">
    <x-center.page-header title="Bài thi của lớp" icon="fa-file-text-o" />
    <x-center.form-button class="exam-back" :href="route('center.gv.kiemtra', ['classes_page' => request('classes_page', 1), 'class_search' => request('class_search', '')])"><i class="fa fa-arrow-left"></i> Danh sách lớp</x-center.form-button>
    @if(session('flash_message'))
        <div class="alert alert-success">{{ session('flash_message') }}</div>
    @endif
    <div class="exam-context">
        <div class="exam-context-icon"><i class="fa fa-users"></i></div>
        <div class="exam-context-copy"><strong>{{ $class->ten_lop }}</strong><span class="exam-context-code">{{ $class->ma_lop }}</span></div>
        <span class="exam-context-count"><i class="fa fa-file-text-o"></i> {{ $totalExamCount }} bài thi</span>
    </div>

    <x-center.filter-bar
        :action="route('center.gv.kiemtra.class', ['classId' => $class->id])"
        title="Tìm bài thi"
        search-name="exam_search"
        search-label="Tên bài thi"
        :search-value="$examSearch"
        search-placeholder="Nhập tên bài thi..."
        :reset-url="route('center.gv.kiemtra.class', ['classId' => $class->id, 'classes_page' => request('classes_page', 1), 'class_search' => request('class_search', '')])"
    >
        <x-slot name="fields">
            <input type="hidden" name="classes_page" value="{{ request('classes_page', 1) }}">
            <input type="hidden" name="class_search" value="{{ request('class_search', '') }}">
        </x-slot>
    </x-center.filter-bar>

    <x-center.data-table min-width="1080" layout="auto" label="Danh sách bài thi của lớp" table-class="exam-exams-table">
        <x-slot:head>
            <tr><th>Tên bài thi</th><th>Mã đề</th><th>Ngày tạo</th><th>Công bố điểm</th><th>Thao tác</th></tr>
        </x-slot:head>
        @forelse($exams as $exam)
            <tr>
                <td><span class="exam-exam-name">{{ $exam->title }}</span></td>
                <td>#{{ $exam->id }}</td>
                <td>{{ $exam->created_at ? date('d/m/Y', strtotime($exam->created_at)) : '—' }}</td>
                <td><span class="exam-status {{ $exam->publish_grade ? 'published' : '' }}">{{ $exam->publish_grade ? 'Đã công bố' : 'Chưa công bố' }}</span></td>
                <td>
                    <div class="exam-actions">
                        <a class="exam-action exam-action-primary" href="{{ route('center.gv.kiemtra.results', ['type' => 'exam', 'id' => $exam->id, 'class_id' => $class->id]) }}"><i class="fa fa-bar-chart"></i> Xem điểm</a>
                        <a class="exam-action" href="{{ route('center.gv.exam.attempts', ['examId' => $exam->id, 'class_id' => $class->id]) }}"><i class="fa fa-inbox"></i> Bài nộp</a>
                        <form action="{{ route('center.gv.kiemtra.toggle') }}" method="POST" style="margin:0">
                            @csrf
                            <input type="hidden" name="id" value="{{ $exam->id }}">
                            <input type="hidden" name="type" value="exam">
                            <button class="exam-action exam-action-publish" type="submit">{{ $exam->publish_grade ? 'Ẩn điểm' : 'Công bố điểm' }}</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="exam-empty">{{ $examSearch ? 'Không tìm thấy bài thi phù hợp.' : 'Lớp này chưa có bài thi.' }}</td></tr>
        @endforelse
    </x-center.data-table>

</div>
@endsection
