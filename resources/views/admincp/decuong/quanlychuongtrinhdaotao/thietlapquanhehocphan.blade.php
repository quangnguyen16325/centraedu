@extends(session()->get('emailphutrach') == "" ? 'admincp.ad_master' : 'gv.master')
@section('content')
 <link href="/public/css/chuongtrinhdaotao.css" rel="stylesheet">
<style>
.qh-page { padding: 20px 0; }
.qh-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 20px; border: none; }
.qh-gradient { background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%); color: #fff; padding: 22px 28px; }
.qh-gradient h4 { font-size: 18px; font-weight: 700; margin: 0; }
.qh-gradient .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
.qh-info { display: flex; gap: 24px; flex-wrap: wrap; padding: 16px 24px; background: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 13px; color: #475569; }
.qh-info .info-item { display: flex; gap: 6px; align-items: center; }
.qh-info .info-item strong { color: #1e293b; font-weight: 600; }
.qh-section { padding: 20px 24px; }
.qh-section h6 { font-weight: 700; font-size: 14px; color: #1e3a5f; margin-bottom: 12px; border-left: 3px solid #2563eb; padding-left: 10px; }
.qh-tbl { width: 100%; border-collapse: collapse; font-size: 13px; }
.qh-tbl thead th { background: #1e3a5f; color: #fff; font-weight: 600; padding: 10px 12px; border: 1px solid #15304f; text-align: left; font-size: 12px; }
.qh-tbl tbody td { padding: 8px 12px; border: 1px solid #e2e8f0; color: #1e293b; }
.qh-tbl tbody tr:hover { background: #eef2ff; cursor: pointer; }
.qh-tbl tbody tr.active { background: #dbeafe !important; border-left: 3px solid #2563eb; }
.qh-actions { display: flex; gap: 8px; flex-wrap: wrap; padding: 16px 24px; background: #f8fafc; border-top: 1px solid #e2e8f0; }
.qh-actions .qh-btn { padding: 7px 16px; border-radius: 20px; border: 1.5px solid #cbd5e1; background: #fff; color: #334155; font-size: 12px; font-weight: 600; cursor: pointer; transition: all .2s; }
.qh-actions .qh-btn:hover { border-color: #2563eb; color: #2563eb; background: #eff6ff; }
.qh-actions .qh-btn.danger { border-color: #fca5a5; color: #dc2626; }
.qh-actions .qh-btn.danger:hover { background: #fef2f2; border-color: #dc2626; }
.qh-toast { position: fixed; top: 20px; right: 20px; background: #1e3a5f; color: #fff; padding: 14px 28px; border-radius: 10px; font-size: 14px; font-weight: 600; z-index: 9999; box-shadow: 0 4px 16px rgba(0,0,0,.2); }
.table-scroll { max-height: 400px; overflow-y: auto; }
</style>

<div class="container-fluid qh-page">
    <div class="qh-card">
        <div class="qh-gradient">
            <h4><i class="fa fa-link mr-2"></i>Thiết lập mối quan hệ học phần</h4>
            <div class="subtitle">Cài đặt tiên quyết, học trước, song hành, tương đương, thay thế, học ghép</div>
        </div>
        <div class="qh-info">
            <div class="info-item">Mã HP: <strong>{{$hocphanthietlap->mahocphan}}</strong></div>
            <div class="info-item">Tên HP: <strong style="font-size:15px">{{$hocphanthietlap->tenhocphan}}</strong></div>
            <div class="info-item">Số TC: <strong>{{$hocphanthietlap->soTC}}</strong></div>
            <div class="info-item">Học kỳ: <strong>{{$hocphanthietlap->hocky}}</strong></div>
        </div>
        <div class="qh-actions">
            <span class="qh-btn" id="tien-quyet"><i class="fa fa-lock mr-1"></i>Tiên quyết</span>
            <span class="qh-btn" id="hoc-truoc"><i class="fa fa-arrow-left mr-1"></i>Học trước</span>
            <span class="qh-btn" id="tuong-duong"><i class="fa fa-exchange mr-1"></i>Tương đương</span>
            <span class="qh-btn" id="song-hanh"><i class="fa fa-columns mr-1"></i>Song hành</span>
            <span class="qh-btn" id="thay-the"><i class="fa fa-refresh mr-1"></i>Thay thế</span>
            <span class="qh-btn" id="hoc-ghep"><i class="fa fa-object-group mr-1"></i>Học ghép</span>
            <span class="qh-btn danger" id="huy-bo-quan-he"><i class="fa fa-times mr-1"></i>Hủy bỏ quan hệ</span>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="qh-card">
                <div class="qh-section">
                    <h6>Các HP cùng CTĐT</h6>
                    <div class="table-scroll">
                        <table class="qh-tbl">
                            <thead><tr>
                                <th>Mã HP</th><th>Tên học phần</th><th>TC</th><th>HK</th><th>BB</th>
                            </tr></thead>
                            <tbody>
                                @foreach($all_hocphan_cungctdaotao as $value_all_hocphan_cungctdaotao)
                                <tr class="clicked" data-value="{{$value_all_hocphan_cungctdaotao->id_hocphan}}">
                                    <td>{{$value_all_hocphan_cungctdaotao->mahocphan}}</td>
                                    <td>{{$value_all_hocphan_cungctdaotao->tenhocphan}}</td>
                                    <td>{{$value_all_hocphan_cungctdaotao->soTC}}</td>
                                    <td>{{$value_all_hocphan_cungctdaotao->hocky}}</td>
                                    <td><?php if($value_all_hocphan_cungctdaotao->tuchon == 0) echo '<i class="fa fa-check text-success"></i>'; ?></td>
                                </tr>
                                @endforeach
                                <input type="hidden" name="" id="add-quan-he">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="qh-card">
                <div class="qh-section">
                    <h6>Tất cả học phần</h6>
                    <div class="table-scroll">
                        <table class="qh-tbl">
                            <thead><tr>
                                <th>Mã HP</th><th>Tên học phần</th><th>TC</th>
                            </tr></thead>
                            <tbody>
                                @foreach($all_hocphan as $value_all_hocphan_cungctdaotao)
                                <tr class="clicked" data-value="{{$value_all_hocphan_cungctdaotao->id}}">
                                    <td>{{$value_all_hocphan_cungctdaotao->mahocphan}}</td>
                                    <td>{{$value_all_hocphan_cungctdaotao->tenhocphan}}</td>
                                    <td>{{$value_all_hocphan_cungctdaotao->soTC}}</td>
                                </tr>
                                @endforeach
                                <input type="hidden" name="" id="add-quan-he">
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="qh-card">
        <div class="qh-section">
            <h6>Quan hệ đã thiết lập với: {{$hocphanthietlap->tenhocphan}}</h6>
            <table class="qh-tbl">
                <thead><tr>
                    <th>Mã HP</th><th>Tên học phần</th><th>TC</th>
                    <th>Tiên quyết</th><th>Học trước</th><th>Tương đương</th>
                    <th>Song hành</th><th>Thay thế</th><th>HP ghép</th>
                </tr></thead>
                <tbody id="body-table-list-quan-he"></tbody>
            </table>
            <input type="hidden" name="" id="delete-quan-he">
        </div>
    </div>
</div>

<script>
	function showToast(msg,type){
		var bg = type === 'error' ? '#dc2626' : '#1e3a5f';
		var t = $('<div style="position:fixed;top:20px;right:20px;background:'+bg+';color:#fff;padding:14px 28px;border-radius:10px;font-size:14px;font-weight:600;z-index:9999;box-shadow:0 4px 16px rgba(0,0,0,.2)">' + msg + '</div>');
		$('body').append(t);
		setTimeout(function(){ t.fadeOut(500, function(){ t.remove(); }); }, 3000);
	}
	$(document).ready(function() {
        
        $(".clicked").click(function() {
            $(".clicked").removeClass('active');
            $(this).addClass("active");
            $("#add-quan-he").val($(this).attr('data-value'));
        });

        $("#tien-quyet").click(function() {

            let tenmoiquanhe = "tienquyet";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $("#hoc-truoc").click(function() {

            let tenmoiquanhe = "hoctruoc";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $("#tuong-duong").click(function() {

            let tenmoiquanhe = "tuongduong";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $("#song-hanh").click(function() {

            let tenmoiquanhe = "songhanh";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $("#thay-the").click(function() {

            let tenmoiquanhe = "thaythe";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        $("#hoc-ghep").click(function() {

            let tenmoiquanhe = "hocghep";
            let id_hocphan_add = $("#add-quan-he").val();

            if(id_hocphan_add.trim().length) {
                add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add)
            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần trước','error');
            }

        });

        function add_moiquanhe_hocphan(tenmoiquanhe, id_hocphan_add) {

            let id_hocphan = {{$hocphanthietlap->id_hocphan}}
            let id_khung = {{$hocphanthietlap->id_khung}}

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/add-moi-quan-he-hoc-phan')}}",
                method: 'GET',
                data:{tenmoiquanhe:tenmoiquanhe,id_hocphan:id_hocphan,id_khung:id_khung,id_hocphan_add:id_hocphan_add},
                success: function(data) {
                    if (data != null) {
                        showToast('<i class="fa fa-check-circle mr-1"></i> ' + data);
                        $(".clicked").removeClass('active');
                        $("#add-quan-he").val("");
                        load_moiquanhe_hocphan();
                    }   
                }
            });
        }

        load_moiquanhe_hocphan();

        function load_moiquanhe_hocphan() {

            let id_hocphan = {{$hocphanthietlap->id_hocphan}}
            let id_khung = {{$hocphanthietlap->id_khung}}

            $.ajax({
                url: "{{URL::to('admincp/quan-ly/load-moi-quan-he-hoc-phan')}}",
                method: 'GET',
                data:{id_hocphan:id_hocphan,id_khung:id_khung},
                success: function(data) {
                    if (data != null) {
                        $('#body-table-list-quan-he').html(data);
                    }   
                }
            });
        }

        $('#body-table-list-quan-he').on('click', 'tr', function(){
            $(".clicked-remove").removeClass('active');
            $(this).addClass("active");
            $("#delete-quan-he").val($(this).attr('data-value'));
        });

        $('#huy-bo-quan-he').click(function() {

            let chuoi_hocphan_delete = $("#delete-quan-he").val();

            let id_hocphan = {{$hocphanthietlap->id_hocphan}}
            let id_khung = {{$hocphanthietlap->id_khung}}

            if(chuoi_hocphan_delete.trim().length) {

                let xuli_chuoi = chuoi_hocphan_delete.split("_");

                let tenmoiquanhe = xuli_chuoi[0];
                let id_hocphan_delete = xuli_chuoi[1];

                $.ajax({
					url: "{{URL::to('admincp/quan-ly/delete-moi-quan-he-hoc-phan')}}",
					method: 'GET',
					data:{tenmoiquanhe:tenmoiquanhe,id_hocphan:id_hocphan,id_khung:id_khung,id_hocphan_delete:id_hocphan_delete},
					success: function(data) {
						if (data != null) {
                            showToast('<i class="fa fa-check-circle mr-1"></i> ' + data);
                            $(".clicked-remove").removeClass('active');
                            $("#delete-quan-he").val("");
                            load_moiquanhe_hocphan();
						}   
					}
				});

            } else {
                showToast('<i class="fa fa-exclamation-circle mr-1"></i> Vui lòng chọn học phần cần xóa','error');
            }
        });

    });
</script>


@endsection
