@extends('trungtam.center_gv_master')
@section('page_title', 'Quản lý bài thi')
@section('content')
<style>
.exam-page { --exam-accent:#059669; }
.exam-page .center-data-table-wrap { border-top:2px solid var(--exam-accent); }
.exam-page .exam-class-table th { background:color-mix(in srgb, var(--exam-accent) 4%, #f8fafc); }
.exam-page .exam-class-table tbody tr:nth-child(even) td { background:#fbfcff; }
.exam-page .exam-class-table tbody tr:hover td { background:color-mix(in srgb, var(--exam-accent) 3%, white); }
.exam-page .exam-class-table th:nth-child(1) { width:48%; }
.exam-page .exam-class-table th:nth-child(2) { width:24%; }
.exam-page .exam-class-table th:nth-child(3) { width:14%; }
.exam-page .exam-class-table th:nth-child(4) { width:14%; }
.exam-page .exam-class-table td:first-child { font-weight:700; color:var(--text); }
.exam-page .exam-class-name { display:block; position:relative; padding-left:16px; white-space:normal; overflow-wrap:anywhere; }
.exam-page .exam-class-name::before { content:''; position:absolute; top:.55em; left:0; width:7px; height:7px; border-radius:50%; background:var(--exam-accent); }
.exam-page .exam-class-table td:last-child { text-align:right; }
.exam-page .exam-class-table th:last-child { text-align:right; }
.exam-page .exam-detail { display:inline-flex; align-items:center; justify-content:center; gap:6px; border-radius:9px; background:var(--primary-color); color:#fff; padding:8px 12px; font-size:12px; font-weight:700; text-decoration:none; white-space:nowrap; }
.exam-page .exam-detail:hover { color:#fff; opacity:.88; text-decoration:none; }
.exam-page .exam-muted { color:#64748b; }
.exam-page .exam-count { display:inline-flex; align-items:center; justify-content:center; min-width:30px; padding:5px 10px; border-radius:999px; background:#f1f5f9; color:#64748b; font-size:12px; font-weight:800; }
.exam-page .exam-count.has-exams { background:color-mix(in srgb, var(--exam-accent) 10%, white); color:var(--exam-accent); }
.exam-page .exam-empty { text-align:center; color:#64748b; padding:30px 14px !important; }
</style>

<div class="exam-page">
    <x-center.page-header title="Quản lý bài thi" icon="fa-file-text-o" />

    <x-center.filter-bar
        :action="route('center.gv.kiemtra')"
        title="Tìm lớp học"
        search-name="class_search"
        search-label="Tên hoặc mã lớp"
        :search-value="$classSearch"
        search-placeholder="Nhập tên lớp hoặc mã lớp..."
        :reset-url="route('center.gv.kiemtra')"
    />

    <x-center.data-table min-width="700" layout="auto" label="Danh sách lớp học" table-class="exam-class-table">
        <x-slot:head>
            <tr><th>Tên lớp</th><th>Mã lớp</th><th>Số bài thi</th><th>Thao tác</th></tr>
        </x-slot:head>
        @forelse($classes as $class)
            <tr>
                <td><span class="exam-class-name">{{ $class->ten_lop }}</span></td>
                <td class="exam-muted">{{ $class->ma_lop }}</td>
                <td><span class="exam-count {{ $class->exam_count > 0 ? 'has-exams' : '' }}">{{ $class->exam_count }}</span></td>
                <td><a class="exam-detail" href="{{ route('center.gv.kiemtra.class', ['classId' => $class->id, 'classes_page' => $classes->currentPage(), 'class_search' => $classSearch]) }}">Chi tiết <i class="fa fa-angle-right"></i></a></td>
            </tr>
        @empty
            <tr><td colspan="4" class="exam-empty">Không tìm thấy lớp học phù hợp.</td></tr>
        @endforelse
    </x-center.data-table>

    <x-center.pagination :paginator="$classes" :query="request()->except('classes_page')" item-label="lớp học" />
</div>
@endsection
