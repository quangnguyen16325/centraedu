@extends('admincp.ad_master')
@section('content')
<!-- page content -->
<!-- top tiles -->

<div class="col-md-12 col-sm-12 col-xs-12">
  <div class="x_panel">
    <div class="x_title">
      <h2><i class="fa fa-graduation-cap"></i> Danh sách Khung chương trình</h2>
      <a href="/admincp/quan-ly/them-khung-chuong-trinh">
        <button style="float:right" class="btn btn-success"><i class="fa fa-plus-circle"></i> Thêm khung chương trình</button>
      </a>
      <div class="clearfix"></div>
    </div>
    <div class="x_content">
      <style>
        .table-custom thead {
            background: #2A3F54;
            color: #fff;
        }
        .table-custom thead th {
            text-align: center;
            vertical-align: middle;
            border-bottom: none;
        }
        .btn-group-actions .btn {
            margin-bottom: 5px;
            font-weight: 500;
        }
        .text-center-valign {
            vertical-align: middle !important;
            text-align: center;
        }
        .valign-middle {
            vertical-align: middle !important;
        }
      </style>
      <table class="table table-striped table-bordered table-custom">
        <thead>
          <tr>
            <th>STT</th>
            <th>Tên khung chương trình</th>
            <th>Ngành</th>
            <th>Khoa quản lý</th>
            <th>Trình độ</th>
            <th>Hình thức đào tạo</th>
            <th>Khóa học</th>
            <th style="width: 250px;">Quản lý</th>
            <th>ĐCCT / KHGD</th>
            <th>Thống kê</th>
          </tr>
        </thead>
        <tbody class="lophocphan">
          <?php $stt = 1; ?>
          @foreach($thongke as $item)
          <tr class="even pointer">
            <td class="text-center-valign">{!! $stt++ !!}</td>
            <td class="valign-middle"><strong>{!! $item->tenkhungchuongtrinh !!}</strong></td>
            <td class="valign-middle">{!! $item->tennganh !!}</td>
            <td class="valign-middle">{!! $item->tenKhoa !!}</td>
            <td class="text-center-valign"><span class="label label-info">{!! $item->trinhdo !!}</span></td>
            <td class="text-center-valign">{!! $item->tenHinhThuc !!}</td>
            <td class="text-center-valign">{!! $item->khoahoc !!}</td>
            <td class="btn-group-actions">
              <a href="/admincp/quan-ly/chuong-trinh-dao-tao/{{ $item->id }}" title="Quản lý khung">
                <button class="btn btn-sm btn-info"><i class="fa fa-cogs"></i> Khung</button>
              </a>
              <a href="/admincp/quan-ly/quan-ly-po/{{ $item->id }}" title="Mục tiêu">
                <button class="btn btn-sm btn-warning"><i class="fa fa-bullseye"></i> Mục tiêu</button>
              </a>
              <a href="/admincp/quan-ly/quan-ly-plo/{{ $item->id }}" title="Chuẩn đầu ra">
                <button class="btn btn-sm btn-warning"><i class="fa fa-graduation-cap"></i> CĐR</button>
              </a>
              <a href="/admincp/quan-ly/quan-ly-pdf/{{ $item->id }}" title="Xuất PDF">
                <button class="btn btn-sm btn-danger"><i class="fa fa-file-pdf-o"></i></button>
              </a>
            </td>
            <td class="text-center-valign">
              <a href="/admincp/quan-ly/khung-chuong-trinh/{{ $item->id }}" title="Quản lý Đề cương chi tiết">
                <button class="btn btn-sm btn-success"><i class="fa fa-book"></i> ĐCCT</button>
              </a>
              <a href="/admincp/decuong/khgd-khung-chuong-trinh/{{ $item->id }}" title="Kế hoạch giảng dạy">
                <button class="btn btn-sm btn-primary"><i class="fa fa-calendar"></i> KHGD</button>
              </a>
            </td>
            <td class="text-center-valign">
              <div class="btn-group">
                <a href="/admincp/quan-ly/ma-tran-lien-ket-po-plo/{{ $item->id }}" class="btn btn-xs btn-default" title="Ma trận PO-PLO"><i class="fa fa-link"></i> PO-PLO</a>
                <a href="/admincp/quan-ly/ma-tran-lien-ket-plo-pi-hp/{{ $item->id }}" class="btn btn-xs btn-default" title="Ma trận PLO-PI"><i class="fa fa-exchange"></i> PLO-PI</a>
              </div>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>



<!-- /top tiles -->
<!-- /page content -->

@stop