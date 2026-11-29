@extends('admincp.ad_master')
@section('content')
    <link href="/public/css/admin_css.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .sv-page { font-family: 'Inter', -apple-system, sans-serif; }

        /* Header */
        .sv-header {
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 100%);
            border-radius: 16px;
            padding: 24px 28px;
            margin-bottom: 20px;
            color: #fff;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .sv-header h2 { margin: 0; font-size: 20px; font-weight: 700; }
        .sv-header p { margin: 4px 0 0; opacity: 0.8; font-size: 13px; }
        .sv-header .sv-stats { display: flex; gap: 20px; }
        .sv-header .sv-stat {
            background: rgba(255,255,255,0.15);
            border-radius: 10px;
            padding: 10px 18px;
            text-align: center;
            backdrop-filter: blur(4px);
        }
        .sv-header .sv-stat .num { font-size: 22px; font-weight: 700; }
        .sv-header .sv-stat .lbl { font-size: 11px; opacity: 0.8; }

        /* Filter bar */
        .sv-filter {
            background: #fff;
            border-radius: 14px;
            padding: 16px 20px;
            margin-bottom: 16px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }
        .sv-filter .search-wrap {
            position: relative;
            flex: 1;
            min-width: 220px;
        }
        .sv-filter .search-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }
        .sv-filter .search-wrap input {
            width: 100%;
            padding: 10px 14px 10px 38px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            transition: border-color .2s;
            outline: none;
        }
        .sv-filter .search-wrap input:focus { border-color: #2563eb; }
        .sv-filter select {
            padding: 10px 14px;
            border: 1.5px solid #e2e8f0;
            border-radius: 10px;
            font-size: 13px;
            background: #fff;
            min-width: 160px;
            outline: none;
            cursor: pointer;
            transition: border-color .2s;
        }
        .sv-filter select:focus { border-color: #2563eb; }
        .sv-filter .btn-filter {
            padding: 10px 22px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
            white-space: nowrap;
        }
        .sv-filter .btn-filter:hover { background: #1d4ed8; }

        /* Table card */
        .sv-table-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 1px 4px rgba(0,0,0,0.06);
            overflow: visible;
        }
        .sv-table-card table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .sv-table-card thead th {
            background: #f8fafc;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 1.5px solid #e2e8f0;
            white-space: nowrap;
        }
        .sv-table-card thead th:first-child { border-radius: 14px 0 0 0; }
        .sv-table-card thead th:last-child { border-radius: 0 14px 0 0; }
        .sv-table-card tbody td {
            padding: 14px 16px;
            font-size: 13px;
            color: #334155;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
        }
        .sv-table-card tbody tr { transition: background .15s; }
        .sv-table-card tbody tr:hover { background: #f8fafc; }
        .sv-table-card tbody tr:last-child td { border-bottom: none; }

        /* Student info cell */
        .sv-info { display: flex; align-items: center; gap: 12px; }
        .sv-avatar {
            width: 42px; height: 42px;
            border-radius: 12px;
            overflow: hidden;
            background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
        }
        .sv-avatar img { width: 100%; height: 100%; object-fit: cover; }
        .sv-avatar i { font-size: 18px; color: #818cf8; }
        .sv-name { font-weight: 600; color: #1e293b; font-size: 13px; }
        .sv-masv { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        /* Badge */
        .sv-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 600;
        }
        .sv-badge-nam { background: #dbeafe; color: #1d4ed8; }
        .sv-badge-nu { background: #fce7f3; color: #be185d; }

        /* Contact */
        .sv-contact-row { font-size: 12px; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 180px; }
        .sv-contact-row i { width: 16px; margin-right: 4px; }
        .sv-contact-row + .sv-contact-row { margin-top: 3px; }
        .sv-contact-row.sv-muted { color: #cbd5e1; font-style: italic; }

        /* Action button */
        .sv-action-btn {
            padding: 6px 14px;
            background: #f1f5f9;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }
        .sv-action-btn:hover { background: #e2e8f0; color: #1e293b; }
        .sv-action-btn .caret { margin-left: 4px; }

        /* Dropdown */
        .sv-table-card .dropdown-menu {
            border-radius: 10px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
            border: 1px solid #e2e8f0;
            padding: 6px 0;
            min-width: 200px;
        }
        .sv-table-card .dropdown-menu > li > a {
            padding: 8px 16px;
            font-size: 12.5px;
            color: #475569;
            transition: background .1s;
        }
        .sv-table-card .dropdown-menu > li > a:hover {
            background: #f1f5f9;
            color: #1e293b;
        }
        .sv-table-card .dropdown-menu > li > a i { width: 18px; margin-right: 6px; }
        .sv-table-card .dropdown-menu .divider { margin: 4px 0; }

        /* Lớp ngành cell */
        .sv-lop { font-weight: 600; color: #1e293b; font-size: 13px; }
        .sv-nganh { font-size: 11px; color: #94a3b8; margin-top: 2px; }

        /* Pagination */
        .sv-pagination { padding: 16px 20px; text-align: center; }
        .sv-pagination .pagination { margin: 0; }
        .sv-pagination .pagination > li > a,
        .sv-pagination .pagination > li > span {
            border-radius: 8px !important;
            margin: 0 2px;
            font-size: 12px;
            border-color: #e2e8f0;
            color: #475569;
        }
        .sv-pagination .pagination > .active > a,
        .sv-pagination .pagination > .active > span {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        /* Loading overlay */
        .sv-loading {
            display: none;
            position: absolute;
            inset: 0;
            background: rgba(255,255,255,0.8);
            z-index: 10;
            justify-content: center;
            align-items: center;
            border-radius: 14px;
        }
        .sv-table-card { position: relative; }

        /* Fix dropdown clipping by parent containers */
        .right_col, .x_content, .x_panel, .x_panel .x_content {
            overflow: visible !important;
        }
        .sv-table-card .btn-group { position: static; }
        .sv-table-card .dropdown-menu {
            position: absolute;
            right: 20px;
            left: auto;
            z-index: 1050;
        }
    </style>

    <div class="sv-page">
        <!-- Header -->
        <div class="sv-header">
            <div>
                <h2><i class="fa fa-graduation-cap"></i> Quản lý sinh viên</h2>
                <p>Danh sách sinh viên toàn trường</p>
            </div>
        </div>

        <!-- Filter bar -->
        <div class="sv-filter">
            <div class="search-wrap">
                <i class="fa fa-search"></i>
                <input type="text" id="search_masv" placeholder="Tìm kiếm theo Mã SV hoặc Tên...">
            </div>
            <select id="filter_lop">
                <option value="">-- Tất cả Lớp --</option>
                @foreach($lop as $item)
                    <option value="{{$item->id}}">{{$item->tenlop}}</option>
                @endforeach
            </select>
            <select id="filter_nganh">
                <option value="">-- Tất cả Ngành --</option>
                @foreach($nganh as $item)
                    <option value="{{$item->id}}">{{$item->tennganh}}</option>
                @endforeach
            </select>
            <button class="btn-filter" onclick="fetchData()"><i class="fa fa-filter"></i> Lọc</button>
        </div>

        <!-- Table -->
        <div class="sv-table-card">
            <div class="sv-loading">
                <i class="fa fa-spinner fa-spin fa-2x" style="color:#2563eb"></i>
            </div>
            <table>
                <thead>
                <tr>
                    <th style="width:40px"><input type="checkbox" id="check-all"></th>
                    <th>STT</th>
                    <th>Sinh viên</th>
                    <th>Giới tính</th>
                    <th>Lớp · Ngành</th>
                    <th>Liên hệ</th>
                    <th style="text-align:center">Hành động</th>
                </tr>
                </thead>
                <tbody id="student-table-body">
                    @include('ctsv.sinhvien.includes.table_rows')
                </tbody>
            </table>
        </div>
    </div>

    <script>
        $(document).ready(function () {
            $.ajaxSetup({
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
            });

            function debounce(func, wait) {
                let timeout;
                return function () {
                    const context = this, args = arguments;
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };
            }

            function fetchData(page = 1) {
                $('.sv-loading').css('display', 'flex');
                let masv = $('#search_masv').val();
                let lop = $('#filter_lop').val();
                let nganh = $('#filter_nganh').val();
                $.ajax({
                    url: "{{ route('ad.danhsachsv') }}?page=" + page,
                    type: "GET",
                    data: { masv: masv, lop: lop, nganh: nganh },
                    success: function (data) {
                        $('#student-table-body').html(data);
                        $('.sv-loading').hide();
                    },
                    error: function (xhr) {
                        console.log(xhr.responseText);
                        $('.sv-loading').hide();
                        alert('Có lỗi xảy ra, vui lòng thử lại.');
                    }
                });
            }

            $('#search_masv').on('keyup', debounce(function () { fetchData(); }, 500));
            $('#search_masv').on('keypress', function (e) {
                if (e.which == 13) { fetchData(); return false; }
            });
            $('#filter_lop, #filter_nganh').on('change', function () { fetchData(); });
            $(document).on('click', '.pagination a', function (event) {
                event.preventDefault();
                let page = $(this).attr('href').split('page=')[1];
                fetchData(page);
            });
            window.fetchData = fetchData;
        });
    </script>
@endsection
