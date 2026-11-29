@extends('admincp.ad_master')
@section('title', ($mode === 'create' ? 'Thêm mới' : ($mode === 'edit' ? 'Sửa' : 'Chi tiết')) . ' — ' . $label)

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="x_panel">
            <div class="x_title">
                <h2>
                    <i class="fa fa-{{ $mode === 'create' ? 'plus' : ($mode === 'edit' ? 'pencil' : 'eye') }}"></i>
                    {{ $mode === 'create' ? 'Thêm mới' : ($mode === 'edit' ? 'Sửa' : 'Chi tiết') }} — {{ $label }}
                    <small style="color:#999;font-size:12px;">{{ $table }}</small>
                </h2>
                <div class="clearfix"></div>
            </div>
            <div class="x_content">

                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <div style="margin-bottom:15px;">
                    <a href="{{ route('ad.doublecheck.browse', $table) }}" class="btn btn-default btn-sm">
                        <i class="fa fa-arrow-left"></i> Quay lại danh sách
                    </a>
                    @if($mode === 'show' && !$readonly)
                        <a href="{{ route('ad.doublecheck.edit', [$table, $record->$pk]) }}" class="btn btn-warning btn-sm">
                            <i class="fa fa-pencil"></i> Sửa
                        </a>
                    @endif
                </div>

                @if($mode !== 'show')
                <form method="POST"
                      action="{{ $mode === 'create' ? route('ad.doublecheck.store', $table) : route('ad.doublecheck.update', [$table, $record->$pk]) }}">
                    @csrf
                @endif

                <table class="table table-bordered" style="font-size:13px;">
                    <tbody>
                        @foreach($columns as $col)
                        <tr>
                            <td style="width:250px; font-weight:600; background:#f9f9f9; vertical-align:middle;">
                                {{ $col }}
                                @if($col === $pk)
                                    <span class="label label-info" style="font-size:9px;">PK</span>
                                @endif
                            </td>
                            <td>
                                @if($mode === 'show')
                                    {{-- Read-only display --}}
                                    @php $val = $record->$col ?? ''; @endphp
                                    @if(strlen((string)$val) > 200)
                                        <pre style="white-space:pre-wrap; word-break:break-all; max-height:300px; overflow:auto; font-size:12px; background:#f5f5f5; padding:10px; border-radius:4px;">{{ $val }}</pre>
                                    @else
                                        <span>{{ $val }}</span>
                                    @endif
                                @elseif($col === $pk && $mode === 'edit')
                                    {{-- PK in edit mode: read-only --}}
                                    <input type="text" class="form-control input-sm" value="{{ $record->$col }}" disabled style="background:#eee;">
                                @elseif($col === $pk && $mode === 'create')
                                    {{-- PK in create mode: optional (auto-increment) --}}
                                    <input type="text" name="{{ $col }}" class="form-control input-sm"
                                           value="{{ old($col, '') }}" placeholder="Để trống nếu auto-increment">
                                @else
                                    {{-- Editable field --}}
                                    @php
                                        $val = old($col, $record ? ($record->$col ?? '') : '');
                                        $isLong = strlen((string)$val) > 100;
                                    @endphp
                                    @if($isLong)
                                        <textarea name="{{ $col }}" class="form-control input-sm"
                                                  rows="4" style="font-size:12px;">{{ $val }}</textarea>
                                    @else
                                        <input type="text" name="{{ $col }}" class="form-control input-sm"
                                               value="{{ $val }}">
                                    @endif
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                @if($mode !== 'show')
                <div style="text-align:right; padding: 10px 0;">
                    <a href="{{ route('ad.doublecheck.browse', $table) }}" class="btn btn-default">Hủy</a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i> {{ $mode === 'create' ? 'Thêm mới' : 'Lưu thay đổi' }}
                    </button>
                </div>
                </form>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection
