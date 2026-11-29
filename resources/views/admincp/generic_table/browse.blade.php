@extends('admincp.ad_master')
@section('title', $label . ' — Double Check')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>
                    <i class="fa fa-table"></i> {{ $label }}
                    <small style="color:#999;font-size:12px;">{{ $table }}</small>
                </h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('success') }}
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible">
                        <button type="button" class="close" data-dismiss="alert">&times;</button>
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Toolbar --}}
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:15px; flex-wrap:wrap; gap:10px;">
                    <div style="display:flex; gap: 8px; align-items:center;">
                        <a href="{{ route('ad.doublecheck.index') }}" class="btn btn-default btn-sm">
                            <i class="fa fa-arrow-left"></i> Quay lại
                        </a>
                        @if(!$readonly)
                        <a href="{{ route('ad.doublecheck.create', $table) }}" class="btn btn-success btn-sm">
                            <i class="fa fa-plus"></i> Thêm mới
                        </a>
                        @endif
                        <span class="text-muted" style="font-size:12px;">{{ $records->total() }} records</span>
                    </div>
                    <form method="GET" action="{{ route('ad.doublecheck.browse', $table) }}" style="display:flex; gap:6px;">
                        <input type="text" name="search" value="{{ $search }}" class="form-control input-sm" placeholder="Tìm kiếm..." style="width:220px;">
                        <button type="submit" class="btn btn-primary btn-sm"><i class="fa fa-search"></i></button>
                        @if($search)
                        <a href="{{ route('ad.doublecheck.browse', $table) }}" class="btn btn-default btn-sm"><i class="fa fa-times"></i></a>
                        @endif
                    </form>
                </div>

                {{-- Data table --}}
                <div style="overflow-x: auto;">
                    <table class="table table-bordered table-hover table-striped table-condensed" style="font-size:12px;">
                        <thead>
                            <tr style="background:#f5f5f5;">
                                @foreach($columns as $col)
                                    <th style="white-space:nowrap; padding:6px 8px;">{{ $col }}</th>
                                @endforeach
                                <th style="width:100px; text-align:center;">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($records as $record)
                            <tr>
                                @foreach($columns as $col)
                                    <td style="max-width:250px; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; padding:5px 8px;"
                                        title="{{ $record->$col }}">
                                        {{ \Illuminate\Support\Str::limit((string)$record->$col, 80) }}
                                    </td>
                                @endforeach
                                <td style="text-align:center; white-space:nowrap;">
                                    <a href="{{ route('ad.doublecheck.show', [$table, $record->$primaryKey]) }}"
                                       class="btn btn-xs btn-info" title="Xem">
                                        <i class="fa fa-eye"></i>
                                    </a>
                                    @if(!$readonly)
                                    <a href="{{ route('ad.doublecheck.edit', [$table, $record->$primaryKey]) }}"
                                       class="btn btn-xs btn-warning" title="Sửa">
                                        <i class="fa fa-pencil"></i>
                                    </a>
                                    <form method="POST" action="{{ route('ad.doublecheck.destroy', [$table, $record->$primaryKey]) }}"
                                          style="display:inline;" onsubmit="return confirm('Bạn chắc chắn muốn xóa record này?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-xs btn-danger" title="Xóa">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="{{ count($columns) + 1 }}" class="text-center text-muted" style="padding:30px;">
                                    <i class="fa fa-inbox" style="font-size:30px;display:block;margin-bottom:8px;"></i>
                                    @if($search)
                                        Không tìm thấy kết quả cho "{{ $search }}"
                                    @else
                                        Bảng trống — chưa có dữ liệu
                                    @endif
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($records->hasPages())
                <div style="text-align:center;">
                    {!! $records->links() !!}
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
