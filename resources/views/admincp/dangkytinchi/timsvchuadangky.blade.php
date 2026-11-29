@extends('admincp.ad_master')
@section('content')
    <!-- page content -->
    <div class="right_col" role="main">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="x_panel">
                <div class="x_title">
                    <h2>Tìm sinh viên chưa đăng ký học phần</h2>
                    <div class="clearfix"></div>
                </div>
                <div class="x_content">
                    <form method="GET" action="{{ route('ad.dangkytinchi.getSVChuaDangKy') }}">
                        <div class="row">
                            <div class="col-md-5">
                                <label>Chọn lớp sinh hoạt:</label>
                                <select name="khoa[]" id="lopsh_select" class="form-control select2_multiple" multiple="multiple">
                                    @foreach($lopsh as $item)
                                        <option value="{{ $item->id }}" @if(in_array($item->id, $selectedKhoa ?? [])) selected @endif>{{ $item->tenlop }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-5">
                                <label>Chọn học phần:</label>
                                <select name="hocphan_id" class="form-control select2_single">
                                    <option value="">-- Chọn học phần --</option>
                                    @foreach($hocphan as $hp)
                                        <option value="{{ $hp->id }}" @if(($selectedHocphan ?? '') == $hp->id) selected @endif>{{ $hp->tenhocphan }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label>&nbsp;</label>
                                <button type="submit" class="btn btn-primary form-control"><i class="fa fa-search"></i> Tìm kiếm</button>
                            </div>
                        </div>
                    </form>

                    @if(isset($dssinhvien))
                        <hr/>
                        <h4>Kết quả: {{ count($dssinhvien) }} sinh viên chưa đăng ký</h4>
                        @if(count($dssinhvien) > 0)
                            <table class="table table-striped table-bordered" id="datatable">
                                <thead>
                                <tr>
                                    <th width="5%">STT</th>
                                    <th width="15%">Mã SV</th>
                                    <th>Họ đệm</th>
                                    <th width="10%">Tên</th>
                                    <th width="20%">Lớp sinh hoạt</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php $stt = 1; ?>
                                @foreach($dssinhvien as $sv)
                                    <tr>
                                        <td align="center">{{ $stt++ }}</td>
                                        <td>{{ $sv->masv }}</td>
                                        <td>{{ $sv->hodem }}</td>
                                        <td>{{ $sv->ten }}</td>
                                        <td>{{ $sv->tenlop ?? '' }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="alert alert-success">Tất cả sinh viên đã đăng ký học phần này.</div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    <!-- /page content -->
@stop
