@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content') 
 <link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
  .plo-card { background:#fff; border-radius:10px; box-shadow:0 2px 12px rgba(0,0,0,.07); overflow:hidden; margin-bottom:20px; }
  .plo-header { background:linear-gradient(135deg,#1e3a5f 0%,#2563eb 100%); color:#fff; padding:20px 24px; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; }
  .plo-header h3 { margin:0; font-size:18px; font-weight:700; }
  .plo-header .subtitle { font-size:13px; opacity:.8; margin-top:2px; }
  .plo-header .btn-switch { background:rgba(255,255,255,.15); color:#fff; border:1px solid rgba(255,255,255,.3); padding:6px 14px; border-radius:6px; cursor:pointer; font-size:13px; transition:all .2s; }
  .plo-header .btn-switch:hover { background:rgba(255,255,255,.25); text-decoration:none; color:#fff; }
  .plo-body { padding:20px 24px; }
  .plo-actions { display:flex; gap:8px; flex-wrap:wrap; margin-bottom:14px; }
  .plo-actions .btn-act { display:inline-flex; align-items:center; gap:5px; padding:7px 16px; border-radius:6px; cursor:pointer; font-size:13px; font-weight:600; border:none; transition:all .15s; }
  .plo-actions .btn-add { background:#2563eb; color:#fff; }
  .plo-actions .btn-add:hover { background:#1d4ed8; }
  .plo-actions .btn-edit { background:#f59e0b; color:#fff; }
  .plo-actions .btn-edit:hover { background:#d97706; }
  .plo-actions .btn-del { background:#ef4444; color:#fff; }
  .plo-actions .btn-del:hover { background:#dc2626; }
  .plo-table { width:100%; border-collapse:collapse; }
  .plo-table thead th { background:#f1f5f9; font-size:13px; font-weight:600; color:#475569; padding:10px 12px; border-bottom:2px solid #e2e8f0; text-align:left; }
  .plo-table tbody td { padding:10px 12px; border-bottom:1px solid #f1f5f9; font-size:13px; vertical-align:middle; }
  .plo-table tbody tr:hover { background:#f8fafc; }
  .plo-table tbody tr.active { background:#dbeafe !important; }
  .plo-section-title { font-size:15px; font-weight:600; color:#1e293b; margin:0 0 12px; display:flex; align-items:center; gap:8px; }
  .plo-section-title i { color:#2563eb; }
</style>

<div class="col-md-12" style="padding:0 15px;">
  {{-- PLO CARD --}}
  <div class="plo-card">
    <div class="plo-header">
      <div>
        <h3><i class="fa fa-list-ol"></i> Quản lý PLO</h3>
        <div class="subtitle">{{$khungchuongtrinh->tenkhungchuongtrinh}}</div>
      </div>
      <span class="btn-switch" id="doi-khung-chuong-trinh"><i class="fa fa-exchange"></i> Đổi CTĐT</span>
    </div>
    <div class="plo-body">
      <div class="plo-section-title"><i class="fa fa-graduation-cap"></i> Danh sách chuẩn đầu ra chung</div>
      <div class="plo-actions">
        <span class="btn-act btn-add" id="show-them-chuan-dau-ra-chung"><i class="fa fa-plus"></i> Thêm PLO</span>
      </div>
      <table class="plo-table">
        <thead>
          <tr>
            <th style="width:5%">#</th>
            <th style="width:10%">Tên PLO</th>
            <th>Nội dung</th>
            <th style="width:12%">Thao tác</th>
          </tr>
        </thead>
        <tbody id="body-chuan-dau-ra-chung"></tbody>
      </table>
      <input type="hidden" name="" id="id-chuan-dau-ra-chung">
    </div>
  </div>

  {{-- Modal đổi CTDT --}}
  <div id="modal-doi-khung-chuong-trinh" class="modal">
    <div class="modal-content">
      <span class="close-modal">&times;</span>
      <div class="table-modal-doi-khung-chuong-trinh">
        <h4>Đổi khung chương trình</h4>
        <hr>
        <p><i>Chọn khung chương trình cần đổi</i></p>
        <span><i style="color:#3d9af9;" class="fa fa-check-circle"></i> : Đang chọn</span>
        <div class="table-scroll">
          <table class="table table-bordered table-hover">
            <thead><tr><td style="width:3%">#</td><td style="width:55%">Khung chương trình</td><td style="width:5%">Chọn</td></tr></thead>
            <tbody>
              <?php $stt=1; ?>
              @foreach ($all_khungchuongtrinh as $value_all_khungchuongtrinh)
                <tr>
                  <td>{{$stt++}}</td>
                  <td style="text-align:left;"><a href="{{ url('admincp/quan-ly/quan-ly-plo/'.$value_all_khungchuongtrinh->id) }}">{{$value_all_khungchuongtrinh->tenkhungchuongtrinh}}</a></td>
                  <td>@if ($value_all_khungchuongtrinh->id == $idKhung)<i style="color:#3d9af9;" class="fa fa-check-circle"></i>@endif</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

                <div id="modal-them-plo" class="modal">
                    <div class="modal-content">
                        <span class="close-modal">&times;</span>
                        <div class="content-modal-them-plo">
                            <h4>Thêm chuẩn đầu ra chung</h4>
                            <hr>

                            <div class="">
                                <textarea name="" id="noi-dung-chuan-dau-ra-chung-them" rows="3"></textarea>
                                <center><button type="button" data-value="{{$idKhung}}" id="them-chuan-dau-ra-chung" class="btn btn-success">Thêm PLO</button></center>
                            </div>
                        
                        </div> 
                    </div>
                </div>

                <div id="modal-sua-plo" class="modal">
                    <div class="modal-content" style="max-width:560px;">
                        <span class="close-modal">&times;</span>
                        <div class="content-modal-them-plo" style="padding:20px;">
                            <h4 style="margin:0 0 4px;font-weight:700;color:#1e293b;">Sửa chuẩn đầu ra chung</h4>
                            <hr style="margin:8px 0 16px;border-color:#e2e8f0;">

                            <div style="margin-bottom:14px;">
                                <label style="display:block;font-size:13px;font-weight:600;color:#475569;margin-bottom:4px;">Tên PLO</label>
                                <span id="ten_plo_display" style="display:inline-block;background:#e0e7ff;color:#3730a3;padding:5px 14px;border-radius:5px;font-weight:600;font-size:14px;"></span>
                                <input type="hidden" id="ten_plo" />
                            </div>
                            <div style="margin-bottom:16px;">
                                <label style="display:block;font-size:13px;font-weight:600;color:#475569;margin-bottom:4px;">Nội dung chuẩn đầu ra</label>
                                <textarea id="noi-dung-chuan-dau-ra-chung-sua" rows="4" style="width:100%;border:1px solid #cbd5e1;border-radius:6px;padding:8px 10px;font-size:13px;resize:vertical;"></textarea>
                            </div>
                            <div style="text-align:right;">
                                <button type="button" id="sua-chuan-dau-ra-chung" class="btn btn-success" style="padding:8px 24px;border-radius:6px;font-weight:600;">
                                    <i class="fa fa-save"></i> Lưu lại
                                </button>
                            </div>
                        </div> 
                    </div>
                </div>

                @if((int)$getnamhoc_hientai >= 2020)

                    <fieldset>
                        <legend>Quản lý PI</legend>
                        <h4><strong>Danh sách PI của {{$khungchuongtrinh->tenkhungchuongtrinh}}</strong></h4>
                        <div class="list-action">
                            <span id="show-them-pi">Thêm PI</span>
                            <span id="show-sua-pi">Sửa PI</span>
                            <span id="xoa-pi">Xóa PI</span>
                        </div>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <td>#</td>
                                    <td>Tên PLO</td>
                                    <td>Nội dung PI</td>
                                </tr>
                            </thead>
                            
                            <tbody id="body-pi">
                                
                            </tbody>

                            <input type="hidden" name="" id="id-plo">
                            <input type="hidden" name="" id="id-pi">

                        </table>
                    </fieldset>

                    <div id="modal-them-pi" class="modal">
                        <div class="modal-content">
                            <span class="close-modal">&times;</span>
                            <div class="content-modal-them-pi">
                                <h4>Thêm PI</h4>
                                <hr>

                                <div class="">
                                    <textarea name="" id="noi-dung-pi-them" rows="3"></textarea>
                                    <center><button type="button" id="them-pi" class="btn btn-success">Thêm PI</button></center>
                                </div>
                            
                            </div> 
                        </div>
                    </div>

                    <div id="modal-sua-pi" class="modal">
                        <div class="modal-content">
                            <span class="close-modal">&times;</span>
                            <div class="content-modal-them-pi">
                                <h4>Sửa PI</h4>
                                <hr>

                                <div class="">
                                    <textarea name="" id="noi-dung-pi-sua" rows="3"></textarea>
                                    <center><button type="button" id="sua-pi" class="btn btn-success">Lưu lại</button></center>
                                </div>
                            
                            </div> 
                        </div>
                    </div>

                @endif

                

            </div>
        </div>

    </div>
</div>

<script>
	$(document).ready(function() {

        $('#doi-khung-chuong-trinh').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "block";
        });

        $('.close-modal').click(function() {
            document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
            document.getElementById("modal-them-plo").style.display = "none";
            document.getElementById("modal-sua-plo").style.display = "none";
            document.getElementById("modal-them-pi").style.display = "none";
            document.getElementById("modal-sua-pi").style.display = "none";
        });

        window.onclick = function(event) {
            let modal1 = document.getElementById("modal-doi-khung-chuong-trinh");
            if (event.target == modal1) {
                document.getElementById("modal-doi-khung-chuong-trinh").style.display = "none";
            }

            let modal2 = document.getElementById("modal-them-plo");
            if (event.target == modal2) {
                document.getElementById("modal-them-plo").style.display = "none";
            }

            let modal3 = document.getElementById("modal-sua-plo");
            if (event.target == modal3) {
                document.getElementById("modal-sua-plo").style.display = "none";
            }

            let modal4 = document.getElementById("modal-them-pi");
            if (event.target == modal4) {
                document.getElementById("modal-them-pi").style.display = "none";
            }

            let modal5 = document.getElementById("modal-sua-pi");
            if (event.target == modal5) {
                document.getElementById("modal-sua-pi").style.display = "none";
            }
        }

        // Show add PLO modal
        $('#show-them-chuan-dau-ra-chung').click(function() {
            document.getElementById("modal-them-plo").style.display = "block";
        });

        load_plo();

        function load_plo() {
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-plo')}}",
                method: 'get',
                data: { id_khung: {{$idKhung}} },
                success: function(data) {
                    if (data != null) $('#body-chuan-dau-ra-chung').html(data);
                }
            });
        }

        // Add PLO
        $('.content-modal-them-plo').on('click', 'button#them-chuan-dau-ra-chung', function() {
            var id_khung = this.dataset.value;
            var noidung = $('#noi-dung-chuan-dau-ra-chung-them').val();
            if (noidung.trim() == '') { alert("Nội dung trống!"); return; }
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/them-plo')}}",
                method: 'get',
                data: { id_khung: id_khung, noidung: noidung },
                success: function(data) {
                    load_plo(); load_pi();
                    document.getElementById("modal-them-plo").style.display = "none";
                    $('#noi-dung-chuan-dau-ra-chung-them').val('');
                }
            });
        });

        // Inline EDIT — click pencil icon on row
        $('#body-chuan-dau-ra-chung').on('click', '.btn-inline-edit', function(e) {
            e.stopPropagation();
            var id = $(this).data('id');
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-sua-plo')}}",
                method: 'GET',
                data: { id_chuandaurachung: id },
                dataType: 'json',
                success: function(data) {
                    if (data) {
                        document.getElementById("modal-sua-plo").style.display = "block";
                        $('#ten_plo').val(data['ten_plo']);
                        $('#ten_plo_display').text('PLO ' + data['ten_plo']);
                        $('#noi-dung-chuan-dau-ra-chung-sua').val(data['noidung_cdr_chung']);
                        $('#sua-chuan-dau-ra-chung').attr('data-value', data['id_cdr_chung']);
                    }
                }
            });
        });

        // Save edit PLO
        $('.content-modal-them-plo').on('click', 'button#sua-chuan-dau-ra-chung', function() {
            var id_chuandaurachung = this.dataset.value;
            var noidung = $('#noi-dung-chuan-dau-ra-chung-sua').val();
            var ten_plo = $('#ten_plo').val();
            if (noidung.trim() == '') { alert("Nội dung trống!"); return; }
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/sua-plo')}}",
                method: 'get',
                data: { id_chuandaurachung: id_chuandaurachung, noidung: noidung, ten_plo: ten_plo },
                success: function(data) {
                    load_plo(); load_pi();
                    document.getElementById("modal-sua-plo").style.display = "none";
                }
            });
        });

        // Inline DELETE — check impact first, then confirm with details
        $('#body-chuan-dau-ra-chung').on('click', '.btn-inline-delete', function(e) {
            e.stopPropagation();
            var id_cdr_chung = $(this).data('id');
            var ploName = $(this).closest('tr').find('td:eq(1)').text();

            // First check impact
            $.ajax({
                url: "{{URL::to('admincp/quan-ly/check-xoa-plo')}}",
                method: 'get',
                data: { id_cdr_chung: id_cdr_chung },
                dataType: 'json',
                success: function(impact) {
                    var msg = "Xóa " + ploName + "?\n\n";
                    var hasImpact = false;
                    if (impact.pi_count > 0) { msg += "⚠ " + impact.pi_count + " PI sẽ bị xóa\n"; hasImpact = true; }
                    if (impact.po_plo_count > 0) { msg += "⚠ " + impact.po_plo_count + " liên kết PO-PLO sẽ bị xóa\n"; hasImpact = true; }
                    if (impact.clo_pi_count > 0) { msg += "⚠ " + impact.clo_pi_count + " liên kết CLO-PI sẽ bị xóa\n"; hasImpact = true; }
                    if (!hasImpact) { msg += "Không có dữ liệu liên quan bị ảnh hưởng.\n"; }
                    msg += "\nBạn có chắc chắn muốn xóa?";
                    if (!confirm(msg)) return;

                    $.ajax({
                        url: "{{URL::to('admincp/quan-ly/xoa-plo')}}",
                        method: 'get',
                        data: { id_cdr_chung: id_cdr_chung },
                        success: function(data) {
                            load_plo(); load_pi();
                        }
                    });
                }
            });
        });

        // Click row to select for PI section
        $('#body-chuan-dau-ra-chung').on('click', 'tr.click-plo', function() {
            $(".click-plo").removeClass('active');
            $(this).addClass("active");
            $("#id-chuan-dau-ra-chung").val($(this).attr('data-value'));
        });

        load_pi();

        function load_pi() {

            let id_khung = {{$idKhung}};

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-pi')}}",
                method: 'get',
                data:{id_khung:id_khung},
                success: function(data) {
                    if (data != null) {
                        $('#body-pi').html(data);
                    }   
                }
            });
        }

        $('#body-pi').on('click', 'tr.click-plo', function() {
            $(".click-plo").removeClass('active');
            $(this).addClass("active");
            $("#id-plo").val($(this).attr('data-value'));

            $(".click-pi").removeClass('active');
            $("#id-pi").val('');

        });

        $('#body-pi').on('click', 'tr.click-pi', function() {
            $(".click-pi").removeClass('active');
            $(this).addClass("active");
            $("#id-pi").val($(this).attr('data-value'));

            $(".click-plo").removeClass('active');
            $("#id-plo").val('');

        });

        $('.list-action').on('click', 'span#show-them-pi', function() {
            var id_khung = {{$idKhung}};
            let id_chuandaurachung = $("#id-plo").val();

            if(id_chuandaurachung.trim().length) {
                document.getElementById("modal-them-pi").style.display = "block";
            } else {
                alert("Vui lòng chọn PLO cần thêm PI và tiếp tục !!!");
            }
        });

        $('.content-modal-them-pi').on('click', 'button#them-pi',function() {

            let noidung_pi = document.getElementById("noi-dung-pi-them").value;
            let id_cdr_chung = $("#id-plo").val();
 
            if (noidung_pi.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung của PI để tiếp tục");
            } else {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/them-pi')}}",
                    method: 'get',
                    data:{noidung_pi:noidung_pi, id_cdr_chung:id_cdr_chung},
                    success: function(data) {
                        if (data != null) {
                            alert(data);
                            load_pi();
                            document.getElementById("noi-dung-pi-them").value = '';
                            $("#id-plo").val('');
                            document.getElementById("modal-them-pi").style.display = "none";
                        }   
                    }
                });
            }
        });

        $('.list-action').on('click', 'span#show-sua-pi', function() {
            
            let id_chuandaurachung_chitiet = $("#id-pi").val();

            if(id_chuandaurachung_chitiet.trim().length) {
                
                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/load-sua-pi')}}",
                    method: 'GET',
                    data:{id_chuandaurachung_chitiet:id_chuandaurachung_chitiet},
                    success: function(data) {
                        if (data != null) {
                            //console.log(data);
                            document.getElementById("modal-sua-pi").style.display = "block";

                            $('#noi-dung-pi-sua').val(data['noidung_cdr_chitiet']);
                            $('#sua-pi').attr("data-value", data['id_cdr_chitiet']);

                        }   
                    },
                    dataType:"json"
                });

            } else {
                alert("Vui lòng chọn PI cần sửa và tiếp tục !!!");
            }
        });

        $('.content-modal-them-pi').on('click', 'button#sua-pi',function() {

            let noidung_pi = document.getElementById("noi-dung-pi-sua").value;
            let id_cdr_chitiet = $("#id-pi").val();

            if (noidung_pi.trim() == '') {
                alert("Nội dung trống !!! Vui lòng nhập nội dung của PI để tiếp tục");
            } else {

                $.ajax({
                    url: "{{URL::to('admincp/quan-ly/sua-pi')}}",
                    method: 'get',
                    data:{noidung_pi:noidung_pi, id_cdr_chitiet:id_cdr_chitiet},
                    success: function(data) {
                        if (data != null) {
                            alert(data);
                            load_pi();
                            document.getElementById("noi-dung-pi-sua").value = '';
                            $("#id-pi").val('');
                            document.getElementById("modal-sua-pi").style.display = "none";
                        }   
                    }
                });
            }
        });

        $('.list-action').on('click', 'span#xoa-pi', function() {
            
            let id_cdr_chitiet = $("#id-pi").val();

            if(id_cdr_chitiet.trim().length) {

                var answer = window.confirm("Bạn có chắc chắn muốn xóa không?");
            	if (answer) {
                    $.ajax({
                        url: "{{URL::to('admincp/quan-ly/xoa-pi')}}",
                        method: 'get',
                        data:{id_cdr_chitiet:id_cdr_chitiet},
                        success: function(data) {
                            if (data != null) {
                                $("#id-pi").val('');
                                alert(data);
                                load_pi();
                            }   
                        }
                    });
                }
 
            } else {
                alert("Vui lòng chọn PI cần Xóa và tiếp tục !!!");
            }
        });

      


	});
</script>


@endsection
