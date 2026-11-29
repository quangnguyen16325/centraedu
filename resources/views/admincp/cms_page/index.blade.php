@extends('admincp.ad_master')
@section('content')
<div class="module">
    <div class="module-head">
        <h3>Danh sách trang thông tin</h3>
		<a class="btn btn-primary" type="button" href="{{route('ad.cms_page.create')}}">Thêm trang mới</a>
    </div>
    <div class="module-body table">
        @if(Session::has('flash_message'))
            <div class="alert alert-success">
                {{ Session::get('flash_message') }}
            </div>
        @endif
        <table cellpadding="0" cellspacing="0" border="0" class="datatable-1 table table-bordered table-striped display" width="100%">
            <thead>
                <tr>
                    <th width="5%">ID</th>
                    <th>Tiêu đề</th>
                    <th>Trạng thái</th>
                    <th>Ngày tạo</th>
                    <th width="10%">Xử lý</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pages as $page)
                <tr class="odd gradeX">
                    <td>{{$page->id}}</td>
                    <td>{{$page->title}} <br><small><i>/{{$page->slug}}</i></small></td>
                    <td>
                        @if($page->status == 0)
                            <span class="label label-danger">Ẩn</span>
                        @else
                            <span class="label label-success">Hoạt Động</span>
                        @endif
                    </td>
                    <td>{{$page->created_at}}</td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-default dropdown-toggle" type="button" data-toggle="dropdown">Tác vụ
                            <span class="caret"></span></button>
                            <ul class="dropdown-menu" style="width:67px;min-width:0px;">
                                <li><a href="{{route('ad.cms_page.edit', $page->id)}}">Sửa</a></li>
                                <li class="divider"></li>
                                <li class="xacnhan">
                                    <form action="{{route('ad.cms_page.destroy', $page->id)}}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background:none;border:none;padding:3px 20px;text-align:left;width:100%;color:#333;">Xóa</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
