@extends(session()->get('emailctsv') != "" ? 'admincp.ad_master' : 'gv.master')

@section('content')
<style>
    .search-results { max-width: 700px; margin: 40px auto; padding: 20px; }
    .search-results h3 { margin-bottom: 16px; color: #1e293b; }
    .sr-table { width: 100%; border-collapse: collapse; }
    .sr-table th { background: #f1f5f9; padding: 10px 14px; text-align: left; font-size: 13px; color: #475569; border-bottom: 2px solid #e2e8f0; }
    .sr-table td { padding: 10px 14px; border-bottom: 1px solid #f1f5f9; font-size: 14px; }
    .sr-table tr:hover { background: #f8fafc; }
    .sr-table .btn-go { background: #3b82f6; color: #fff; padding: 4px 12px; border-radius: 6px; text-decoration: none; font-size: 12px; }
    .sr-table .btn-go:hover { background: #2563eb; color: #fff; }
</style>
<div class="search-results">
    <h3><i class="fa fa-search"></i> Kết quả tìm kiếm ({{ count($results) }} sinh viên)</h3>
    <table class="sr-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Mã SV</th>
                <th>Họ tên</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($results as $i => $r)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $r->masv }}</td>
                <td>{{ $r->hodem }} {{ $r->ten }}</td>
                <td><a class="btn-go" href="/chunhiem/gvcn/{{ $r->lopsh_id }}/?masv={{ $r->masv }}">Xem lớp →</a></td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <br>
    <a href="/chunhiem/gvcn" style="color:#3b82f6;">← Quay lại danh sách lớp</a>
</div>
@stop
