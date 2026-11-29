<script>
    function xemkhoiluong(){
        masv = $("#masv").val();
        window.open("/admincp/xac-nhan-hoc?masv="+masv, '_blank');
    }
    function xemthoikhoabieu(){
        masv = $("#masv").val();
        window.open("/admincp/lich-hoc?masv="+masv, '_blank');
    }
    function xemthoikhoabieuchitiet(){
        masv = $("#masv").val();
        window.open("/admincp/tkb?masv="+masv, '_blank');
    }
    function xemdiem(){
        masv = $("#masv").val();
        window.open("/admincp/diem/1?masv="+masv, '_blank');
    }
    function xemchuyencan(){
        masv = $("#masv").val();
        window.open("/chunhiem/tim-gvcn?masv="+masv, '_blank');
    }
    function nhapvai(){
        masv = $("#masv").val();
        window.open("/admincp/nhapvai?masv="+masv, '_blank');
    }
    function xemlylich(){
        masv = $("#masv").val();
        window.open("/ctsv/quan-ly-sinh-vien/"+masv+"/xem", '_blank');
    }
    function phuhuynh(){
        masv = $("#masv").val();
        window.open("/admincp/phuhuynh?masv="+masv, '_blank');
    }
    function dk(){
        masv = $("#masv").val();
        window.open("/admincp/nhapvaidangky?masv="+masv, '_blank');
    }
</script>

<style>
/* Dashboard Styles for Student Query */
.student-search-card {
    border: none;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    margin-bottom: 25px;
    background: #fff;
    padding: 25px;
    border-top: 4px solid #3f51b5;
}
.student-search-title {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    border-bottom: 1px solid #eee;
    padding-bottom: 12px;
    margin-bottom: 25px;
    text-transform: uppercase;
}
.student-search-title i {
    color: #3f51b5;
    margin-right: 8px;
}
.action-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 15px;
    margin-top: 30px;
}
.action-btn {
    padding: 12px 15px;
    border-radius: 6px;
    font-weight: 500;
    font-size: 13px;
    text-align: left;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    border: none;
    color: #fff;
}
.action-btn i {
    font-size: 16px;
    margin-right: 12px;
    width: 20px;
    text-align: center;
    background: rgba(255,255,255,0.2);
    padding: 6px;
    border-radius: 50%;
}
.action-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    color: #fff;
}
/* Colorful Gradients */
.btn-khoiluong { background: linear-gradient(135deg, #43a047, #2e7d32); }
.btn-xemtkb { background: linear-gradient(135deg, #fb8c00, #ef6c00); }
.btn-lichhoc { background: linear-gradient(135deg, #fdd835, #fbc02d); color: #333 !important; }
.btn-lichhoc i { background: rgba(0,0,0,0.1); }
.btn-xemdiem { background: linear-gradient(135deg, #1e88e5, #1565c0); }
.btn-nhapvai { background: linear-gradient(135deg, #8e24aa, #6a1b9a); }
.btn-chuyencan { background: linear-gradient(135deg, #00acc1, #00838f); }
.btn-lylich { background: linear-gradient(135deg, #3949ab, #283593); }
.btn-phuhuynh { background: linear-gradient(135deg, #00897b, #00695c); }
.btn-nhapdk { background: linear-gradient(135deg, #e53935, #c62828); }

.search-label {
    font-weight: 600;
    color: #555;
    padding-top: 8px;
}

/* AJAX Search Results Dropdown Styles */
#sv_search_results ul,
#loading2 ul {
    list-style: none;
    margin: 0;
    padding: 0;
    max-height: 320px;
    overflow-y: auto;
}
#sv_search_results ul li,
#loading2 ul li {
    border-bottom: 1px solid #f0f0f0;
    transition: all 0.15s ease;
}
#sv_search_results ul li:last-child,
#loading2 ul li:last-child {
    border-bottom: none;
}
#sv_search_results ul li:hover,
#loading2 ul li:hover {
    background: linear-gradient(135deg, #e8eaf6, #f3e5f5);
}
#sv_search_results ul li a,
#loading2 ul li a {
    display: block;
    padding: 10px 14px;
    color: #333;
    text-decoration: none;
    font-size: 13px;
    transition: color 0.15s ease;
}
#sv_search_results ul li:hover a,
#loading2 ul li:hover a {
    color: #3f51b5;
}
#sv_search_results ul::-webkit-scrollbar,
#loading2 ul::-webkit-scrollbar {
    width: 5px;
}
#sv_search_results ul::-webkit-scrollbar-thumb,
#loading2 ul::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 4px;
}
</style>

<div class="row">
    <!-- Main Column: Truy vấn -->
    <div class="col-md-7 col-sm-12 col-xs-12">
        <div class="student-search-card">
            <h3 class="student-search-title"><i class="fa fa-search"></i> Truy vấn sinh viên</h3>
            
            <div class="form-horizontal form-label-left">
                <div class="form-group row">
                    <label class="control-label col-md-4 col-sm-4 col-xs-12 search-label">Nhập mã sinh viên / Email</label>
                    <div class="col-md-8 col-sm-8 col-xs-12">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-user"></i></span>
                            <input type="text" id="masv" value="<?php echo isset($_GET['masv']) ? htmlspecialchars($_GET['masv']) : '';?>" onkeydown="search(this)" class="form-control" placeholder="Nhập mã sinh viên (VD: 21GIT...)">
                        </div>
                    </div>
                </div>

                <div class="form-group row" style="margin-top: 15px;">
                    <label class="control-label col-md-4 col-sm-4 col-xs-12 search-label">Tìm theo họ tên</label>
                    <div class="col-md-8 col-sm-8 col-xs-12" style="position:relative">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="fa fa-users"></i></span>
                            <input type="text" id="hoten" class="form-control" placeholder="Nhập tên tiếng Việt có dấu...">
                        </div>
                        <div id="sv_search_results" style="display:none; z-index:100; background: #fff; position:absolute; padding:0; top:40px; width:95%; border:1px solid #ddd; border-top: 2px solid #3f51b5; border-radius:4px; box-shadow:0 8px 16px rgba(0,0,0,0.1);"></div>
                    </div>
                </div>
            </div>

            <div class="action-grid">
                <button type="button" onclick="xemkhoiluong()" class="action-btn btn-khoiluong" title="Xem khối lượng đăng ký tín chỉ"><i class="fa fa-cubes"></i> Khối lượng</button>
                <button type="button" onclick="xemthoikhoabieu()" class="action-btn btn-xemtkb" title="Xem thời khóa biểu tóm tắt"><i class="fa fa-calendar"></i> Xem TKB</button>
                <button type="button" onclick="xemthoikhoabieuchitiet()" class="action-btn btn-lichhoc" title="Xem lịch học chi tiết"><i class="fa fa-list-alt"></i> Lịch học</button>
                <button type="button" onclick="xemdiem()" class="action-btn btn-xemdiem" title="Xem bảng điểm sinh viên"><i class="fa fa-graduation-cap"></i> Xem điểm</button>
                <button type="button" onclick="nhapvai()" class="action-btn btn-nhapvai" title="Nhập vai thao tác thay GV"><i class="fa fa-user-secret"></i> Nhập vai GV</button>
                <button type="button" onclick="xemchuyencan()" class="action-btn btn-chuyencan" title="Kiểm tra chuyên cần học phần"><i class="fa fa-check-square-o"></i> Chuyên cần</button>
                <button type="button" onclick="xemlylich()" class="action-btn btn-lylich" title="Xem sơ yếu lý lịch"><i class="fa fa-address-card"></i> Lý lịch</button>
                <button type="button" onclick="phuhuynh()" class="action-btn btn-phuhuynh" title="Thông tin phụ huynh"><i class="fa fa-group"></i> Phụ huynh</button>
                <button type="button" onclick="dk()" class="action-btn btn-nhapdk" title="Nhập đăng ký học"><i class="fa fa-edit"></i> Nhập ĐK</button>
            </div>
        </div>
    </div>

    <!-- Sidebar Column: Tools -->
    <div class="col-md-5 col-sm-12 col-xs-12">
        <div class="student-search-card" style="border-top-color: #00897b;">
            <h3 class="student-search-title"><i class="fa fa-wrench"></i> Công cụ hỗ trợ</h3>
            
            <div class="form-horizontal form-label-left">
                <div class="form-group row">
                    <label class="control-label col-md-12 col-sm-12 col-xs-12 search-label" style="text-align:left; margin-bottom: 8px;">Nhập vai nhanh Giảng viên</label>
                    <div class="col-md-12 col-sm-12 col-xs-12" style="position:relative;">
                        <div class="input-group">
                            <span class="input-group-addon" style="background: #00897b; color: white; border-color: #00897b;"><i class="fa fa-graduation-cap"></i></span>
                            <input type="text" id="hoten2" class="form-control" placeholder="Tìm theo tên giảng viên...">
                        </div>
                        <div id="loading2" style="display:none; z-index:100; background: #fff; position:absolute; padding:0; top:40px; width:95%; border:1px solid #ddd; border-top: 2px solid #00897b; border-radius:4px; box-shadow:0 8px 16px rgba(0,0,0,0.1);"></div>
                    </div>
                </div>
            </div>

            <hr style="margin: 30px 0; border-color: #eee;">

            <div class="form-horizontal form-label-left">
                <div class="form-group row">
                    <label class="control-label col-md-12 col-sm-12 col-xs-12 search-label" style="text-align:left; margin-bottom: 8px;">Gửi email từ danh sách mã SV</label>
                    <div class="col-md-12 col-sm-12 col-xs-12">
                        <form action="/get-list-email" method="POST">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <textarea name="listemail" class="form-control" rows="4" placeholder="Ví dụ: 21GIT01, 21GIT02..." style="resize:vertical; margin-bottom: 15px; border-radius: 6px;"></textarea>
                            <button type="submit" class="btn btn-success btn-sm" style="background: #00897b; border-color: #00796b; padding: 8px 20px;"><i class="fa fa-envelope" style="margin-right: 5px;"></i> Trích xuất Email</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let timeoutID = null;

function findMember(str) {
    $.get("/admincp/search-sv-ajax", {hoten: str}, function(data) {
        $("#sv_search_results").show().html(data);
    });
}

function findMember2(str) {
    $.get("/admincp/search-gv-ajax", {hoten: str}, function(data) {
        $("#loading2").show().html(data);
    });
}

$('#hoten').keyup(function(e) {
    const value = e.target.value.trim();
    if (value.length > 3) {
        clearTimeout(timeoutID);
        timeoutID = setTimeout(() => findMember(value), 500);
    } else {
        $("#sv_search_results").hide();
    }
});

$('#hoten2').keyup(function(e) {
    const value = e.target.value.trim();
    if (value.length > 3) {
        clearTimeout(timeoutID);
        timeoutID = setTimeout(() => findMember2(value), 500);
    } else {
        $("#loading2").hide();
    }
});

function search(ele) {
    if (event.key === 'Enter') {
        nhapvai();        
    }
}

$(document).ready(function () {
    $('#masv').first().focus();
    
    // Auto-hide dropdowns if user clicks anywhere outside
    $(document).click(function(event) {
        if (!$(event.target).closest('#hoten, #sv_search_results').length) {
            $('#sv_search_results').hide();
        }
        if (!$(event.target).closest('#hoten2, #loading2').length) {
            $('#loading2').hide();
        }
    });
});
</script>