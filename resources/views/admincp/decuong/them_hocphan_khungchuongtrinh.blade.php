@extends('admincp.ad_master')
@section('content')
<style>
    .thp-page { padding: 10px 0; font-family: 'Segoe UI', sans-serif; }
    .thp-card { background: #fff; border-radius: 12px; box-shadow: 0 4px 24px rgba(0,0,0,.08); overflow: hidden; margin-bottom: 16px; }
    .thp-gradient-header {
        background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
        color: #fff; padding: 22px 28px;
        display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;
    }
    .thp-gradient-header h2 { font-size: 20px; font-weight: 700; margin: 0; }
    .thp-gradient-header .subtitle { font-size: 13px; opacity: .85; margin-top: 4px; }
    .thp-form-body { padding: 28px; }
    .thp-form-row {
        display: flex; align-items: flex-start; gap: 16px; margin-bottom: 20px;
        padding-bottom: 20px; border-bottom: 1px solid #f1f5f9;
    }
    .thp-form-row:last-child { border-bottom: none; margin-bottom: 0; }
    .thp-form-label {
        width: 200px; min-width: 200px; font-size: 13px; font-weight: 600; color: #1e3a5f;
        padding-top: 8px;
    }
    .thp-form-label span { display: inline-block; width: 22px; height: 22px; background: #2563eb; color: #fff; border-radius: 50%; text-align: center; line-height: 22px; font-size: 11px; margin-right: 8px; }
    .thp-form-field { flex: 1; }
    .thp-form-field select, .thp-form-field input[type="text"], .thp-form-field input[type="number"] {
        width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px;
        font-size: 13px; transition: border-color .2s;
    }
    .thp-form-field select:focus, .thp-form-field input:focus { border-color: #2563eb; outline: none; box-shadow: 0 0 0 3px rgba(37,99,235,.1); }
    .thp-form-field select[multiple] { min-height: 100px; }
    .thp-relation-group { display: flex; gap: 16px; align-items: flex-start; }
    .thp-relation-group .search-col { flex: 1; }
    .thp-relation-group .list-col { flex: 1; }
    .thp-relation-group .list-col h6 { font-size: 12px; font-weight: 600; color: #64748b; margin-bottom: 8px; }
    .thp-relation-group .list-col ul { list-style: none; padding: 0; margin: 0; }
    .thp-relation-group .list-col ul li {
        display: flex; justify-content: space-between; align-items: center;
        padding: 6px 12px; background: #f8fafc; border-radius: 6px; margin-bottom: 4px; font-size: 12px;
    }
    .thp-relation-group .list-col ul li p { margin: 0; }
    .thp-relation-group .list-col ul li #delete-hp { color: #dc2626; cursor: pointer; font-weight: 600; }
    .list-danh-sach { position: relative; z-index: 10; }
    .list-danh-sach ul { list-style: none; padding: 0; margin: 0; background: #fff; border: 1px solid #e2e8f0; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,.1); max-height: 200px; overflow-y: auto; }
    .list-danh-sach ul li { padding: 8px 14px; cursor: pointer; font-size: 13px; border-bottom: 1px solid #f1f5f9; }
    .list-danh-sach ul li:hover { background: #f0f9ff; }
    .thp-submit {
        background: linear-gradient(135deg, #059669, #10b981); color: #fff;
        border: none; border-radius: 20px; padding: 10px 32px; font-size: 14px; font-weight: 700;
        cursor: pointer; transition: all .2s;
    }
    .thp-submit:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(5,150,105,.3); }
</style>

<div class="thp-page">
    <div class="container">
        <div class="row">
            <div class="col-md-12 nopadding">
                <div class="thp-card">
                    <div class="thp-gradient-header">
                        <div>
                            <h2><i class="fa fa-plus-circle mr-2"></i>Thêm học phần cho khung chương trình</h2>
                            <div class="subtitle">Thiết lập học phần mới trong CTĐT</div>
                        </div>
                        <a href="javascript:history.back()" class="btn btn-sm btn-light" style="font-weight:600;border-radius:20px">
                            <i class="fa fa-arrow-left mr-1"></i> Quay lại
                        </a>
                    </div>

                    <div class="thp-form-body">
                        <form action="{{URL::to('admin/decuong/them-hoc-phan-khung-chuong-trinh')}}" method="post">
                            {{ csrf_field() }}

                            {{-- 1. Khung chương trình --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>1</span>Khung chương trình</div>
                                <div class="thp-form-field">
                                    <select multiple name="khungchuongtrinh" id="select_khoa" required>
                                        @foreach($all_khungchuongtrinh as $value_khungchuongtrinh)
                                            @if($value_khungchuongtrinh->level == 1)
                                                <option value="{{$value_khungchuongtrinh->id}}">|____{{$value_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                                            @else
                                                <option value="{{$value_khungchuongtrinh->id}}">{{$value_khungchuongtrinh->tenkhungchuongtrinh}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- 2. Học kỳ --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>2</span>Học kỳ</div>
                                <div class="thp-form-field">
                                    <input type="number" name="hocky" id="ip-so-tiet-lt" placeholder="Nhập học kỳ dự kiến" required style="max-width:200px">
                                </div>
                            </div>

                            {{-- 3. Tên học phần --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>3</span>Tên học phần</div>
                                <div class="thp-form-field">
                                    <div style="position:relative">
                                        <input type="text" class="input-ajax-hocphan" name="ten_hoc_phan" id="ip-ten-hoc-phan" placeholder="Gõ để tìm kiếm học phần..." required autocomplete="off">
                                        <input type="hidden" name="id_ten_hoc_phan" id="id-ten-hoc-phan">
                                        <div id="tenhocphanaj" class="list-danh-sach"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- 4. HP thay thế --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>4</span>HP thay thế</div>
                                <div class="thp-form-field">
                                    <div class="thp-relation-group">
                                        <div class="search-col">
                                            <div style="position:relative">
                                                <input type="text" class="input-ajax-hocphan" id="hoc-phan-thay-the" placeholder="Tìm HP thay thế..." autocomplete="off">
                                                <div id="hocphanthaythe" class="list-danh-sach"></div>
                                            </div>
                                        </div>
                                        <div class="list-col">
                                            <h6><i class="fa fa-bookmark mr-1"></i>Đã chọn:</h6>
                                            <ul id="list-hptt"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 5. HP tiên quyết --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>5</span>HP tiên quyết</div>
                                <div class="thp-form-field">
                                    <div class="thp-relation-group">
                                        <div class="search-col">
                                            <div style="position:relative">
                                                <input type="text" class="input-ajax-hocphan" id="hoc-phan-tien-quyet" placeholder="Tìm HP tiên quyết..." autocomplete="off">
                                                <div id="hocphantienquyet" class="list-danh-sach"></div>
                                            </div>
                                        </div>
                                        <div class="list-col">
                                            <h6><i class="fa fa-bookmark mr-1"></i>Đã chọn:</h6>
                                            <ul id="list-hptq"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 6. HP học trước --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>6</span>HP học trước</div>
                                <div class="thp-form-field">
                                    <div class="thp-relation-group">
                                        <div class="search-col">
                                            <div style="position:relative">
                                                <input type="text" class="input-ajax-hocphan" id="hoc-phan-hoc-truoc" placeholder="Tìm HP học trước..." autocomplete="off">
                                                <div id="hocphanhoctruoc" class="list-danh-sach"></div>
                                            </div>
                                        </div>
                                        <div class="list-col">
                                            <h6><i class="fa fa-bookmark mr-1"></i>Đã chọn:</h6>
                                            <ul id="list-hpht"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 7. HP song hành --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>7</span>HP song hành</div>
                                <div class="thp-form-field">
                                    <div class="thp-relation-group">
                                        <div class="search-col">
                                            <div style="position:relative">
                                                <input type="text" class="input-ajax-hocphan" id="hoc-phan-song-hanh" placeholder="Tìm HP song hành..." autocomplete="off">
                                                <div id="hocphansonghanh" class="list-danh-sach"></div>
                                            </div>
                                        </div>
                                        <div class="list-col">
                                            <h6><i class="fa fa-bookmark mr-1"></i>Đã chọn:</h6>
                                            <ul id="list-hpsh"></ul>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 8. Khối kiến thức --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>8</span>Khối kiến thức</div>
                                <div class="thp-form-field">
                                    <select name="khoiluongkienthuc" multiple id="select_khoiluongkienthuc" required>
                                        @foreach($all_khoiluongkienthuc as $value_all_khoiluongkienthuc)
                                            @if(isset($value_all_khoiluongkienthuc->hasChild))
                                                <option disabled>{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
                                            @elseif($value_all_khoiluongkienthuc->level == 0)
                                                <option value="{{$value_all_khoiluongkienthuc->id}}">{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
                                            @elseif($value_all_khoiluongkienthuc->level == 1)
                                                <option value="{{$value_all_khoiluongkienthuc->id}}">|____{{$value_all_khoiluongkienthuc->tenkhoiluongkienthuc}}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            {{-- 9. Tự chọn --}}
                            <div class="thp-form-row">
                                <div class="thp-form-label"><span>9</span>Học phần tự chọn</div>
                                <div class="thp-form-field">
                                    <select name="tuchon" multiple id="select_hp_tuchon" required style="min-height:auto;height:60px;max-width:200px">
                                        <option value="1" selected>Yes</option>
                                        <option value="0">No</option>
                                    </select>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <div style="text-align:center;padding-top:12px">
                                <button type="submit" class="thp-submit"><i class="fa fa-check mr-2"></i>Thêm học phần</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {

    // Helper: create relation list item
    function addRelationItem(listId, hiddenName, id, text) {
        var li = $('<li><p style="flex:1">' + text + '</p><p id="delete-hp" style="color:#dc2626;cursor:pointer;font-weight:600;font-size:11px"><i class="fa fa-times mr-1"></i>Xóa</p><input type="hidden" name="' + hiddenName + '" value="' + id + '"></li>');
        $('#' + listId).append(li);
    }

    // Helper: setup autocomplete for a field
    function setupAutocomplete(inputId, dropdownId, listId, hiddenName) {
        $('#' + inputId).keyup(function() {
            var query = $(this).val();
            if (query != '') {
                var _token = $('input[name="_token"]').val();
                $.ajax({
                    url: "{{URL::to('admin/decuong/get-hoc-phan-kcthp')}}",
                    method: 'GET',
                    data: {query: query, _token: _token},
                    success: function(data) {
                        if (data != null) {
                            $('#' + dropdownId).fadeIn().html(data);
                        }
                    }
                });
            } else {
                $('#' + dropdownId).fadeOut();
            }
        });

        $('#' + dropdownId).on('click', 'ul li', function() {
            var id_hp = this.dataset.value;
            var text = $(this).text();
            $('#' + inputId).val('');
            $('#' + dropdownId).fadeOut();
            addRelationItem(listId, hiddenName, id_hp, text);
        });
    }

    // Tên học phần (special - uses different URL)
    $('#ip-ten-hoc-phan').keyup(function() {
        var query = $(this).val();
        if (query != '') {
            var _token = $('input[name="_token"]').val();
            $.ajax({
                url: "{{URL::to('admin/decuong/dc-ten-hoc-phan')}}",
                type: 'GET',
                data: {query: query, _token: _token},
            }).done(function(data) {
                if (data != null) {
                    $('#tenhocphanaj').fadeIn().html(data);
                }
            });
        } else {
            $('#tenhocphanaj').fadeOut();
        }
    });

    $('#tenhocphanaj').on('click', 'ul li', function() {
        $('#ip-ten-hoc-phan').val($(this).text());
        $('#tenhocphanaj').fadeOut();
        document.getElementById("id-ten-hoc-phan").value = this.dataset.value;
    });

    // Setup relation autocompletes
    setupAutocomplete('hoc-phan-thay-the', 'hocphanthaythe', 'list-hptt', 'list_id_hptt[]');
    setupAutocomplete('hoc-phan-tien-quyet', 'hocphantienquyet', 'list-hptq', 'list_id_hptq[]');
    setupAutocomplete('hoc-phan-hoc-truoc', 'hocphanhoctruoc', 'list-hpht', 'list_id_hpht[]');
    setupAutocomplete('hoc-phan-song-hanh', 'hocphansonghanh', 'list-hpsh', 'list_id_hpsh[]');

    // Delete relation items
    $(document).on('click', '#delete-hp', function() {
        $(this).closest('li').remove();
    });
});
</script>

@endsection
