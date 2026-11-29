@extends('admincp.ad_master')
@section('title', 'Danh sách tin tức - thông báo')
@section('content')

<style>
.cms-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 12px rgba(0,0,0,0.07);
    padding: 0;
    margin-bottom: 20px;
    overflow: hidden;
}
.cms-card-header {
    background: linear-gradient(135deg, #1a73e8 0%, #0d47a1 100%) !important;
    color: #fff !important;
    padding: 18px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.cms-card-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.cms-card-header h3 i { margin-right: 10px; opacity: 0.9; }
.cms-card-header .cms-actions a {
    display: inline-block;
    padding: 7px 16px;
    border-radius: 6px;
    color: #fff;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    margin-left: 8px;
    transition: all 0.2s;
}
.cms-card-header .cms-actions .btn-cat { background: rgba(255,255,255,0.2); border: 1px solid rgba(255,255,255,0.35); }
.cms-card-header .cms-actions .btn-cat:hover { background: rgba(255,255,255,0.35); }
.cms-card-header .cms-actions .btn-add { background: #fff; color: #1a73e8; font-weight: 600; }
.cms-card-header .cms-actions .btn-add:hover { background: #e8f0fe; }
.cms-card-body { padding: 20px 24px; }
.cms-filter-bar {
    display: flex;
    gap: 12px;
    align-items: flex-end;
    flex-wrap: wrap;
    margin-bottom: 20px;
    padding: 16px;
    background: #f8f9fb;
    border-radius: 8px;
    border: 1px solid #e8ecf1;
}
.cms-filter-bar .filter-group { flex: 1; min-width: 180px; }
.cms-filter-bar .filter-group label {
    display: block;
    font-size: 12px;
    font-weight: 600;
    color: #5f6368;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
.cms-filter-bar .filter-group select,
.cms-filter-bar .filter-group input {
    width: 100%;
    border: 1px solid #dadce0;
    border-radius: 6px;
    padding: 8px 12px;
    font-size: 14px;
    background: #fff;
    transition: border-color 0.2s;
}
.cms-filter-bar .filter-group select:focus,
.cms-filter-bar .filter-group input:focus { border-color: #1a73e8; outline: none; box-shadow: 0 0 0 2px rgba(26,115,232,0.15); }
.cms-filter-bar .filter-btn {
    background: #1a73e8;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 9px 20px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.2s;
    white-space: nowrap;
}
.cms-filter-bar .filter-btn:hover { background: #1557b0; }
.cms-table { width: 100%; border-collapse: collapse; }
.cms-table thead th {
    background: #f1f3f5;
    color: #5f6368;
    font-weight: 600;
    font-size: 12px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 12px 14px;
    border-bottom: 2px solid #e0e3e7;
    white-space: nowrap;
}
.cms-table tbody td {
    padding: 14px;
    border-bottom: 1px solid #eef0f2;
    font-size: 14px;
    color: #3c4043;
    vertical-align: middle;
}
.cms-table tbody tr { transition: background 0.15s; }
.cms-table tbody tr:hover { background: #f8f9fb; }
.cms-table .title-link {
    color: #1a73e8;
    font-weight: 500;
    text-decoration: none;
    line-height: 1.4;
    display: block;
}
.cms-table .title-link:hover { color: #0d47a1; text-decoration: underline; }
.cms-table .sender-name { font-weight: 500; color: #3c4043; }
.cms-table .sender-admin {
    display: inline-block;
    background: #e8f0fe;
    color: #1a73e8;
    font-size: 12px;
    padding: 3px 10px;
    border-radius: 12px;
    font-weight: 500;
}
.cms-table .category-tag {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #5f6368;
    font-size: 13px;
}
.cms-table .category-tag i { font-size: 12px; color: #9aa0a6; }
.cms-table .file-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #5f6368;
    font-size: 12px;
    text-decoration: none;
    max-width: 140px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.cms-table .file-link i { color: #9aa0a6; flex-shrink: 0; }
.cms-table .file-link:hover { color: #1a73e8; }
.status-pill {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.3px;
}
.status-active { background: #e6f4ea; color: #1e8e3e; }
.status-hidden { background: #f1f3f4; color: #80868b; }
.status-featured { background: #fef7e0; color: #ea8600; }
.action-btn {
    background: #f1f3f4;
    border: none;
    border-radius: 6px;
    padding: 5px 12px;
    font-size: 12px;
    color: #5f6368;
    cursor: pointer;
    transition: all 0.2s;
}
.action-btn:hover { background: #e8eaed; color: #3c4043; }
.cms-empty {
    text-align: center;
    padding: 60px 20px;
}
.cms-empty i { font-size: 48px; color: #dadce0; margin-bottom: 16px; display: block; }
.cms-empty h4 { color: #5f6368; font-weight: 500; margin-bottom: 8px; }
.cms-empty p { color: #9aa0a6; font-size: 14px; }
.cms-pagination {
    display: flex;
    justify-content: center;
    padding: 16px 0 4px;
}
.cms-stt {
    font-weight: 600;
    color: #9aa0a6;
    font-size: 13px;
}
</style>

<div class="col-md-12 col-sm-12 col-xs-12" style="padding: 0;">
<div class="cms-card">
    {{-- Header --}}
    <div class="cms-card-header">
        <h3><i class="fa fa-newspaper-o"></i>Quản lý tin tức &amp; thông báo</h3>
        <div class="cms-actions">
            <a class="btn-cat" href="{{ route('ad.cms_category.index') }}"><i class="fa fa-tags"></i> Danh mục</a>
            <a class="btn-add" href="{{ route('ad.cms.get.create') }}"><i class="fa fa-plus"></i> Thêm mới</a>
        </div>
    </div>

    <div class="cms-card-body">
        {{-- Flash --}}
        @if(Session::has('flash_message'))
            <div class="alert alert-success alert-dismissible" role="alert" style="border-radius: 8px; border: 1px solid #c3e6cb;">
                <button type="button" class="close" data-dismiss="alert">&times;</button>
                <i class="fa fa-check-circle"></i> {{ Session::get('flash_message') }}
            </div>
        @endif

        {{-- Filter --}}
        <form action="{{ route('ad.cms.get.list') }}" method="GET">
        <div class="cms-filter-bar">
            <div class="filter-group" style="max-width: 240px;">
                <label>Danh mục</label>
                <select name="cateId">
                    <option value="">-- Tất cả --</option>
                    @if(isset($categories))
                        @foreach($categories as $cate)
                            <option value="{{ $cate->CategoryID }}" {{ request('cateId') == $cate->CategoryID ? 'selected' : '' }}>{{ $cate->CategoryName }}</option>
                        @endforeach
                    @endif
                </select>
            </div>
            <div class="filter-group">
                <label>Tìm kiếm</label>
                <input type="text" name="keyword" placeholder="Nhập từ khóa..." value="{{ request('keyword') }}">
            </div>
            <button type="submit" class="filter-btn"><i class="fa fa-search"></i> Lọc</button>
        </div>
        </form>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="cms-table">
                <thead>
                    <tr>
                        <th width="4%" class="text-center">#</th>
                        <th width="36%">Tiêu đề</th>
                        <th width="13%">Người gửi</th>
                        <th width="14%">Danh mục</th>
                        <th width="15%">Đính kèm</th>
                        <th width="10%" class="text-center">Trạng thái</th>
                        <th width="8%" class="text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @if(count($new) > 0)
                        @foreach($new as $key => $val)
                        <tr>
                            <td class="text-center cms-stt">{{ ($new->currentPage() - 1) * $new->perPage() + $key + 1 }}</td>
                            <td>
                                <a class="title-link" target="_blank" href="{{ route('home.cms.detail', ['cSlug' => $val->cSlug ?? 'thong-bao', 'Slug' => $val->Slug, 'id' => $val->CmsID]) }}">
                                    {{ $val->Title }}
                                </a>
                            </td>
                            <td>
                                @if($val->ten)
                                    <span class="sender-name">{{ $val->hodem }} {{ $val->ten }}</span>
                                @else
                                    <span class="sender-admin">Quản trị viên</span>
                                @endif
                            </td>
                            <td>
                                <span class="category-tag"><i class="fa fa-folder-o"></i> {{ $val->CategoryName }}</span>
                            </td>
                            <td>
                                <?php $files = explode('||', $val->Attachment); ?>
                                @foreach($files as $file)
                                    @if($file)
                                        <?php
                                            $parts = explode('-', $file);
                                            $fname = isset($parts[1]) ? str_replace($parts[0]."-", "", $file) : $file;
                                            $fname = basename($fname);
                                        ?>
                                        @if(\Illuminate\Support\Str::startsWith($file, ['http://', 'https://']))
                                            <a class="file-link" href="{{ $file }}" target="_blank" title="{{ $fname }}"><i class="fa fa-paperclip"></i>{{ $fname }}</a>
                                        @else
                                            <a class="file-link" href="{{ url('/') }}/uploads/{{ $file }}" target="_blank" title="{{ $fname }}"><i class="fa fa-paperclip"></i>{{ $fname }}</a>
                                        @endif
                                    @endif
                                @endforeach
                            </td>
                            <td class="text-center">
                                @if($val->Status == 0)
                                    <span class="status-pill status-hidden">Ẩn</span>
                                @elseif($val->Status == 1)
                                    <span class="status-pill status-active">Hiển thị</span>
                                @elseif($val->Status == 2)
                                    <span class="status-pill status-featured">Nổi bật</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="action-btn dropdown-toggle" type="button" data-toggle="dropdown">
                                        <i class="fa fa-ellipsis-h"></i>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right" style="box-shadow: 0 4px 16px rgba(0,0,0,0.12); border: 1px solid #e8eaed; border-radius: 8px; min-width: 160px; padding: 6px 0;">
                                        <li><a href="{{ route('ad.cms.get.edit', $val->CmsID) }}" style="padding: 8px 16px; display: block; color: #3c4043;"><i class="fa fa-edit" style="color: #1a73e8; width: 20px;"></i> Chỉnh sửa</a></li>
                                        <li style="border-top: 1px solid #eef0f2; margin: 4px 0;"></li>
                                        <li><a href="{{ route('ad.cms.get.delete', $val->CmsID) }}" onclick="return confirm('Bạn có chắc chắn muốn xóa bài viết này?')" style="padding: 8px 16px; display: block; color: #d93025;"><i class="fa fa-trash" style="width: 20px;"></i> Xóa</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="7">
                                <div class="cms-empty">
                                    <i class="fa fa-inbox"></i>
                                    <h4>Không tìm thấy bài viết nào</h4>
                                    <p>Thay đổi bộ lọc hoặc thêm tin tức mới</p>
                                </div>
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if(count($new) > 0)
            <div class="cms-pagination">
                {{ $new->appends(request()->input())->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>
</div>
</div>
@endsection