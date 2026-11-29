@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<style>
    * {
        font-family: 'Be Vietnam Pro', system-ui, -apple-system, sans-serif;
    }

    .qb-hero {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        border-radius: 24px;
        padding: 36px 40px;
        color: #fff;
        margin-bottom: 28px;
        position: relative;
        overflow: hidden;
        box-shadow: 0 12px 32px rgba(var(--primary-rgb), .2)
    }

    .qb-hero::before {
        content: '';
        position: absolute;
        top: -60%;
        right: -10%;
        width: 450px;
        height: 450px;
        background: radial-gradient(circle, rgba(255, 255, 255, .15), transparent 70%);
        border-radius: 50%;
        filter: blur(30px)
    }

    .qb-hero::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 5%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255, 255, 255, .1), transparent 70%);
        border-radius: 50%;
        filter: blur(20px)
    }

    .qb-hero-inner {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center
    }

    .qb-hero h3 {
        margin: 0 0 8px;
        font-weight: 800;
        font-size: 26px;
        letter-spacing: -.5px;
        display: flex;
        align-items: center;
        gap: 12px;
        filter: drop-shadow(0 2px 4px rgba(0, 0, 0, .2));
        color: #fff;
    }

    .qb-hero p {
        margin: 0;
        color: #f1f5f9;
        font-size: 14px;
        font-weight: 500;
        letter-spacing: .2px
    }

    .qb-btn-hero {
        background: rgba(255, 255, 255, .1);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .2);
        backdrop-filter: blur(8px);
        height: 40px;
        padding: 0 18px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
        text-decoration: none !important;
    }

    .qb-btn-hero:hover {
        background: rgba(255, 255, 255, .2);
        color: #fff;
        transform: translateY(-1px);
        border-color: rgba(255, 255, 255, .4);
    }

    .kh-course-filter .center-filter-content{display:flex!important;flex-wrap:wrap!important;align-items:flex-end!important;gap:10px!important;padding:16px 20px!important}
    .kh-course-filter .center-filter-fields{display:contents!important}
    .kh-course-filter .center-filter-fields>.course-filter-program{flex:0 1 360px!important;min-width:260px!important;max-width:360px!important}
    .kh-course-filter .center-filter-fields>.course-filter-category{flex:0 1 280px!important;min-width:220px!important;max-width:280px!important}
    .kh-course-filter .center-filter-fields>.course-filter-status{flex:0 1 210px!important;min-width:180px!important;max-width:220px!important}
    .kh-course-filter .center-filter-search-box{flex:1 1 240px!important;width:auto!important;max-width:360px!important;min-width:220px!important;margin:0!important}
    .kh-course-filter .center-filter-actions{flex:0 0 auto!important;margin:0!important}
    .kh-course-filter .center-filter-search-input,
    .kh-course-filter .center-filter-actions .center-filter-btn-submit,
    .kh-course-filter .center-filter-actions .center-filter-btn-reset,
    .kh-course-filter .center-filter-fields .center-form-select__button,
    .kh-course-filter .center-filter-fields .center-ss__button{height:42px!important;min-height:42px!important;max-height:42px!important}
    .kh-course-filter .center-filter-search-icon{bottom:14px!important}
    .kh-course-filter .center-filter-title-icon{background:var(--primary-color,#1E3A8A)!important;color:#fff!important;box-shadow:0 4px 12px rgba(var(--primary-rgb,30, 58, 138),.25)!important}
    .course-table-scroll-hint{display:none}
    .qb-table th.course-name-col,.qb-table td.course-name-col{width:36%;min-width:320px}
    .qb-table th.course-count-col,.qb-table td.course-count-col{width:90px;min-width:90px}
    .qb-table th.course-status-col,.qb-table td.course-status-col{width:115px;min-width:115px}
    .course-name-text{flex:1 1 auto;min-width:0;max-width:100%}
    .course-name-text a{display:-webkit-box!important;max-width:100%;overflow:hidden;-webkit-box-orient:vertical;-webkit-line-clamp:2;line-clamp:2;overflow-wrap:anywhere;text-overflow:ellipsis;white-space:normal}
    .kh-metric-badge{display:inline-flex;align-items:center;justify-content:center;gap:4px;width:78px;height:30px;padding:0 8px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;color:#334155;font-size:12px;white-space:nowrap;box-sizing:border-box;text-align:center}
    .kh-metric-badge strong{color:#0f172a;font-weight:800}
    .kh-status{display:inline-flex;align-items:center;justify-content:center;gap:6px;width:104px;height:30px;padding:0 10px;border:1px solid #e2e8f0;border-radius:6px;background:#f8fafc;color:#475569;font-size:11.5px;font-weight:700;white-space:nowrap;box-sizing:border-box}
    .kh-status--active{border-color:#a7f3d0;background:#ecfdf5;color:#047857}
    .kh-status--pending{border-color:#fde68a;background:#fffbeb;color:#b45309}
    .kh-status--ended{border-color:#e2e8f0;background:#f8fafc;color:#64748b}
    @media(max-width:767.98px){
        .kh-course-filter .center-filter-content{display:flex!important;flex-direction:column!important;align-items:stretch!important;gap:10px!important;padding:14px!important}
        .kh-course-filter .center-filter-fields>.course-filter-program,
        .kh-course-filter .center-filter-fields>.course-filter-category,
        .kh-course-filter .center-filter-fields>.course-filter-status{flex:1 1 100%!important;width:100%!important;min-width:0!important;max-width:100%!important}
        .kh-course-filter .center-filter-search-box{flex:1 1 100%!important;width:100%!important;min-width:0!important;max-width:100%!important}
        .kh-course-filter .center-filter-actions{display:flex!important;width:100%!important;gap:8px!important}
        .kh-course-filter .center-filter-actions>*{flex:1 1 0!important;min-width:0!important}
        .course-table-scroll-hint{display:flex;align-items:center;gap:6px;margin:0 0 8px;color:#64748b;font-size:12px}
    }

    .vl-actions { display: inline-flex !important; align-items: center !important; justify-content: center !important; flex-wrap: nowrap !important; gap: 6px !important; white-space: nowrap !important; }
    .vl-actions a,.vl-actions button{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:none;cursor:pointer;font-size:14px;transition:all .15s ease;box-sizing:border-box;flex-shrink:0 !important;}
    .vl-act-view{background:#f1f5f9;color:#64748b}
    .vl-act-view:hover{background:#e2e8f0;color:#475569;transform:translateY(-1px)}
    .vl-act-edit{background:#fef3c7;color:#d97706}
    .vl-act-edit:hover{background:#fde68a !important;color:#b45309 !important;transform:translateY(-1px)}
    .vl-act-del{background:#fef2f2;color:#ef4444}
    .vl-act-del:hover{background:#fee2e2 !important;color:#b91c1c !important;transform:translateY(-1px)}

    .qb-table-wrap {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0, 0, 0, .03);
    }

    .qb-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .qb-table th {
        background: linear-gradient(to right, #f8fafc, #f1f5f9) !important;
        padding: 12px 10px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        color: #475569 !important;
        text-transform: uppercase !important;
        letter-spacing: .5px !important;
        border: none !important;
        border-bottom: 2px solid #e2e8f0 !important;
        text-align: left !important;
        white-space: nowrap !important;
    }

    .qb-table td {
        padding: 12px 10px !important;
        font-size: 13px !important;
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        color: #1e293b !important;
        vertical-align: middle !important;
        font-weight: 500 !important;
        transition: all .15s !important;
        white-space: nowrap !important;
    }

    .qb-table th.course-name-col,
    .qb-table td.course-name-col,
    .qb-table th.program-col,
    .qb-table td.program-col {
        white-space: normal !important;
    }

    .kh-program-name {
        display: block;
        max-width: 160px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        line-height: 1.4;
    }
    .kh-program-name + .kh-program-name { margin-top: 4px; }

    .qb-table tbody tr {
        transition: all .2s ease;
    }

    .qb-table tbody tr:hover td {
        background: #f8fafc !important;
    }

    .qb-table tbody tr:last-child td {
        border-bottom: none !important;
    }

    .kh-badge{padding:3px 10px;border-radius:12px;font-size:10px;font-weight:700;text-transform:uppercase;display:inline-flex;align-items:center;gap:4px}
    .kh-badge-active{background:#d1fae5;color:#065f46}
    .kh-badge-pending{background:#fef3c7;color:#92400e}
    .kh-badge-closed{background:#f1f5f9;color:#64748b}

    .kh-delete-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.35);z-index:10000;align-items:center;justify-content:center;padding:20px}
    .kh-delete-modal{background:#fff;width:100%;max-width:380px;border-radius:12px;box-shadow:0 20px 25px -5px rgba(0,0,0,.1),0 10px 10px -5px rgba(0,0,0,.04);padding:28px;text-align:center;border:1px solid #e2e8f0}
    .kh-delete-icon{width:56px;height:56px;border:2px solid #fee2e2;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;color:#ef4444;font-size:28px;background:#fef2f2}
    .kh-delete-title{font-size:18px;font-weight:700;color:#1e293b;margin:0 0 8px}
    .kh-delete-text{font-size:13px;color:#64748b;margin:0 0 20px;line-height:1.5}
    .kh-delete-actions{display:flex;justify-content:center;gap:10px}
    .kh-delete-confirm{background:linear-gradient(135deg, #dc2626, #ef4444);border:none;color:#fff;border-radius:6px;padding:9px 18px;font-size:13px;font-weight:700;cursor:pointer;box-shadow:0 4px 12px rgba(239,68,68,.25);transition:all .15s}
    .kh-delete-confirm:hover{transform:translateY(-1px);box-shadow:0 6px 16px rgba(239,68,68,.35)}
    .kh-delete-cancel{background:#f1f5f9;color:#475569;border:1px solid #cbd5e1;border-radius:6px;padding:9px 18px;font-size:13px;font-weight:700;cursor:pointer;transition:all .15s}
    .kh-delete-cancel:hover{background:#e2e8f0;color:#1e293b;transform:translateY(-1px)}
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        title="Khóa học"
        description="Trung tâm đào tạo"
        icon="fa-cubes"
        action-url="/admincp/center/khoa-hoc/them"
        action-label="Thêm khóa học"
        action-icon="fa-plus"
    />

    <x-center.stat-cards :items="[
        ['count' => $overviewStats['courses'], 'label' => 'Tổng khóa học', 'icon' => 'fa-graduation-cap', 'type' => 'primary'],
        ['count' => $overviewStats['upcoming'], 'label' => 'Sắp mở', 'icon' => 'fa-clock-o', 'type' => 'warning'],
        ['count' => $overviewStats['ongoing'], 'label' => 'Đang diễn ra', 'icon' => 'fa-play-circle', 'type' => 'success'],
    ]" />

    @php
        $courseProgramOptions = $programs->map(fn ($program) => ['value' => (string) $program->id, 'label' => $program->ten, 'keywords' => $program->ten])->all();
        $courseCategoryOptions = $categories->map(fn ($category) => ['value' => (string) $category->id, 'label' => $category->ten, 'keywords' => $category->ten])->all();
        $courseStatusOptions = [
            ['value' => 'sap_mo', 'label' => 'Sắp mở'],
            ['value' => 'dang_dien_ra', 'label' => 'Đang diễn ra'],
            ['value' => 'da_ket_thuc', 'label' => 'Đã kết thúc'],
        ];
    @endphp

    <x-center.filter-bar
        class="kh-course-filter"
        action="/admincp/center/khoa-hoc"
        id="khFilterForm"
        title="Bộ lọc"
        search-name="search"
        search-label="Từ khóa"
        :search-value="$search ?? ''"
        search-placeholder="Tìm kiếm tên hoặc mã khóa học..."
        reset-url="/admincp/center/khoa-hoc"
    >
        <x-slot:fields>
            <x-center.searchable-select class="course-filter-program" id="course-filter-program" name="program_id" label="Chương trình" :options="$courseProgramOptions" :selected="(string) ($programId ?? '')" placeholder="Chọn chương trình" search-placeholder="Tìm chương trình..." />
            <x-center.searchable-select class="course-filter-category" id="course-filter-category" name="category_id" label="Danh mục" :options="$courseCategoryOptions" :selected="(string) ($categoryId ?? '')" placeholder="Chọn danh mục" search-placeholder="Tìm danh mục..." />
            <x-center.form-select class="course-filter-status" id="course-filter-status" name="trang_thai" label="Trạng thái" :options="$courseStatusOptions" :selected="(string) ($status ?? '')" placeholder="Tất cả trạng thái" />
        </x-slot:fields>
    </x-center.filter-bar>

    @if($courses->isEmpty())
        <div style="background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:60px;text-align:center;color:#94a3b8">
            <i class="fa fa-book" style="font-size:48px;display:block;margin-bottom:12px;color:rgba(var(--primary-rgb, 30, 58, 138), .4)"></i>Chưa có khóa học nào
        </div>
    @else
        <div class="center-data-table-scroll-hint course-table-scroll-hint" role="note">
            <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ thông tin khóa học
        </div>
        <div class="qb-table-wrap">
            <div style="overflow-x: auto; width: 100%;">
                <table class="qb-table">
                <thead>
                    <tr>
                        <th style="padding:12px 10px;text-align:center !important;width:80px;">#</th>
                        <th class="course-name-col" style="padding:12px 10px;">Tên khóa học</th>
                        <th class="program-col" style="padding:12px 10px;width:160px;">Chương trình</th>
                        <th style="padding:12px 10px;">Danh mục</th>
                        <th style="padding:12px 10px;width:110px;">Thời gian</th>
                        <th style="padding:12px 10px;">Học phí</th>
                        <th class="course-count-col" style="padding:12px 8px;text-align:center !important;">Lớp</th>
                        <th class="course-status-col" style="padding:12px 8px;text-align:center !important;">Trạng thái</th>
                        <th style="padding:12px 10px;width:130px;text-align:center !important;">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courses as $c)
                        <tr>
                            <td style="padding:12px 10px;vertical-align:middle;text-align:center !important;"><code>{{ $c->ma_khoa_hoc ?? '—' }}</code></td>
                            <td class="course-name-col" style="padding:12px 10px;vertical-align:middle;">
                                <div style="display:flex;align-items:center;gap:12px;">
                                    @php
                                        $thumb = $c->thumbnail ?? $c->thumbnail_url ?? null;
                                        $video = $c->video_intro ?? $c->video_intro_url ?? null;
                                        $vType = 'video';
                                        $vUrl = '';

                                        if (!empty($video)) {
                                            $rawV = trim($video);

                                            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $rawV, $m)) {
                                                $vType = 'iframe';
                                                $vUrl = 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1';
                                            } elseif (preg_match('/vimeo\.com\/(?:.*\/)?([0-9]+)/i', $rawV, $m)) {
                                                $vType = 'iframe';
                                                $vUrl = 'https://player.vimeo.com/video/' . $m[1] . '?autoplay=1';
                                            } elseif (str_starts_with($rawV, 'http://') || str_starts_with($rawV, 'https://')) {
                                                $vType = 'video';
                                                $vUrl = $rawV;
                                            } else {
                                                $vType = 'video';
                                                $vUrl = asset($rawV);
                                            }
                                        }
                                    @endphp
                                    @if(!empty($thumb))
                                        <img src="{{ asset($thumb) }}" alt="{{ $c->ten }}" style="width:46px;height:46px;object-fit:cover;border-radius:10px;border:1px solid #e2e8f0;flex-shrink:0;box-shadow:0 2px 6px rgba(0,0,0,0.06);" onerror="this.onerror=null;this.style.display='none';">
                                    @else
                                        <div style="width:46px;height:46px;border-radius:10px;background:rgba(var(--primary-rgb, 30, 58, 138), 0.08);color:var(--primary-color, #1E3A8A);display:flex;align-items:center;justify-content:center;font-weight:700;font-size:16px;flex-shrink:0;">
                                            <i class="fa fa-book"></i>
                                        </div>
                                    @endif
                                    <div class="course-name-text">
                                        <a href="/admincp/center/khoa-hoc/{{ $c->id }}" style="font-weight:700;color:#1e293b;text-decoration:none;font-size:14px;line-height:1.3;">{{ $c->ten }}</a>
                                        @if(!empty($video))
                                            <button type="button" onclick="openCourseVideoModal('{{ addslashes($c->ten) }}', '{{ $vType }}', '{{ $vUrl }}')" style="background:transparent;border:none;padding:0;cursor:pointer;font-size:11.5px;color:#0284c7;display:inline-flex;align-items:center;gap:4px;margin-top:3px;font-weight:600;" title="Bấm để xem Video Preview">
                                                <i class="fa fa-play-circle" style="font-size:13px;"></i> Video preview
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="program-col" style="padding:12px 10px;vertical-align:middle;color:#64748b;font-size:12px;">
                                @if(!empty($c->program_names))
                                    @foreach($c->program_names as $programName)
                                        <span class="kh-program-name" title="{{ $programName }}">{{ $programName }}</span>
                                    @endforeach
                                @else
                                    —
                                @endif
                            </td>
                            <td style="padding:12px 10px;vertical-align:middle;color:#64748b;font-size:12px">{{ $c->ten_cat ?? '—' }}</td>
                            <td style="padding:12px 10px;vertical-align:middle;line-height:1.4;">
                                @if($c->ngay_bat_dau)
                                    <span style="font-size:11px;color:#334155;display:block;font-weight:600;"><i class="fa fa-calendar-check-o" style="color:#059669;width:12px;"></i> {{ date('d/m/Y', strtotime($c->ngay_bat_dau)) }}</span>
                                @endif
                                @if($c->ngay_ket_thuc)
                                    <span style="font-size:11px;color:#64748b;display:block;margin-top:2px;"><i class="fa fa-calendar-times-o" style="color:#dc2626;width:12px;"></i> {{ date('d/m/Y', strtotime($c->ngay_ket_thuc)) }}</span>
                                @endif
                                @if(!$c->ngay_bat_dau && !$c->ngay_ket_thuc)
                                    <span style="color:#94a3b8">—</span>
                                @endif
                            </td>
                            <td style="padding:12px 10px;vertical-align:middle;">
                                {!! (is_numeric($c->hoc_phi) && $c->hoc_phi > 0) ? number_format($c->hoc_phi).'đ' : '<span style="color:#10b981;font-weight:600">Miễn phí</span>' !!}
                            </td>
                            <td class="course-count-col" style="padding:12px 8px;vertical-align:middle;text-align:center !important;">
                                <span class="kh-metric-badge" title="Số lớp">
                                    <strong>{{ $c->so_lop ?? 0 }}</strong> lớp
                                </span>
                            </td>
                            <td class="course-status-col" style="padding:12px 8px;vertical-align:middle;text-align:center !important;">
                                @if(($c->trang_thai ?? '') == 'dang_dien_ra')
                                    <span class="kh-status kh-status--active"><i class="fa fa-circle" aria-hidden="true"></i> Diễn ra</span>
                                @elseif(($c->trang_thai ?? '') == 'sap_mo')
                                    <span class="kh-status kh-status--pending"><i class="fa fa-circle" aria-hidden="true"></i> Sắp mở</span>
                                @else
                                    <span class="kh-status kh-status--ended"><i class="fa fa-circle" aria-hidden="true"></i> Kết thúc</span>
                                @endif
                            </td>
                            <td style="padding:12px 10px;vertical-align:middle;width:130px;text-align:center !important;">
                                <div class="vl-actions">
                                    <a href="/admincp/center/khoa-hoc/{{ $c->id }}" class="vl-act-view" title="Xem"><i class="fa fa-eye"></i></a>
                                    <a href="/admincp/center/khoa-hoc/{{ $c->id }}/sua" class="vl-act-edit" title="Sửa"><i class="fa fa-pencil"></i></a>
                                    <form id="deleteCourseForm{{ $c->id }}" action="/admincp/center/khoa-hoc/{{ $c->id }}/xoa" method="POST" style="display:inline-flex;margin:0;">
                                        @csrf
                                        <button type="button" class="vl-act-del" title="Xóa khóa học" onclick="openCourseDeleteModal('deleteCourseForm{{ $c->id }}')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            </div>
    </div>

        @if($courses->total() >= 10)
            @include('center.partials.center_pagination', ['paginator' => $courses, 'itemLabel' => 'khóa học'])
        @endif
    @endif
</div>

<div id="courseDeleteModal" class="kh-delete-overlay">
    <div class="kh-delete-modal">
        <div class="kh-delete-icon"><i class="fa fa-exclamation-triangle"></i></div>
        <h3 class="kh-delete-title">Xác nhận xóa?</h3>
        <p class="kh-delete-text">Bạn không thể hoàn tác sau khi xóa khóa học này!</p>
        <div class="kh-delete-actions">
            <button type="button" class="kh-delete-confirm" onclick="submitCourseDelete()">Đồng ý xóa</button>
            <button type="button" class="kh-delete-cancel" onclick="closeCourseDeleteModal()">Hủy</button>
        </div>
    </div>
</div>

<script>
let courseDeleteFormId = null;

function openCourseDeleteModal(formId) {
    courseDeleteFormId = formId;
    document.getElementById('courseDeleteModal').style.display = 'flex';
}

function closeCourseDeleteModal() {
    courseDeleteFormId = null;
    document.getElementById('courseDeleteModal').style.display = 'none';
}

function submitCourseDelete() {
    if (!courseDeleteFormId) return;

    const form = document.getElementById(courseDeleteFormId);
    
    if (form) form.submit();
}

document.getElementById('courseDeleteModal').addEventListener('click', function(event) {
    if (event.target === this) {
        closeCourseDeleteModal();
    }
});

</script>

<div id="courseVideoModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background: rgba(15, 23, 42, 0.75); backdrop-filter: blur(4px); z-index: 99999; align-items: center; justify-content: center; opacity: 0; transition: opacity 0.2s ease-in-out;">
    <div style="background: #ffffff; width: 90%; max-width: 640px; border-radius: 16px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); overflow: hidden; transform: translateY(-10px); transition: transform 0.2s ease-in-out;">
        <div style="background: #0f172a; padding: 14px 20px; color: #ffffff; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 700; font-size: 15px;">
                <i class="fa fa-play-circle" style="color: #38bdf8; font-size: 18px;"></i>
                <span id="courseVideoModalTitle">Video Preview</span>
            </div>
            <button type="button" onclick="closeCourseVideoModal()" style="background: transparent; border: none; color: #ffffff; font-size: 22px; cursor: pointer; opacity: 0.8; line-height: 1; padding: 0 4px;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.8">&times;</button>
        </div>
        <div style="padding: 16px; background: #000000; display: flex; justify-content: center; align-items: center; min-height: 240px;" id="courseVideoModalContainer">
        </div>
        <div style="padding: 12px 20px; background: #f8fafc; border-top: 1px solid #e2e8f0; text-align: right;">
            <button type="button" onclick="closeCourseVideoModal()" class="btn" style="background: #475569; color: #ffffff; border-radius: 8px; font-weight: 600; padding: 6px 18px; border: none; cursor: pointer;">
                Đóng
            </button>
        </div>
    </div>
</div>

<script>
function openCourseVideoModal(title, type, url) {
    const modal = document.getElementById('courseVideoModal');
    const titleEl = document.getElementById('courseVideoModalTitle');
    const container = document.getElementById('courseVideoModalContainer');
    
    if (modal && container) {
        titleEl.textContent = title ? ('Video Preview: ' + title) : 'Video Preview';
        
        if (type === 'iframe') {
            container.innerHTML = '<iframe src="' + url + '" style="width:100%;height:360px;border:none;border-radius:8px;" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
        } else {
            container.innerHTML = '<video controls autoplay src="' + url + '" style="width:100%;max-height:380px;border-radius:8px;outline:none;"></video>';
        }
        
        modal.style.display = 'flex';
        setTimeout(function() {
            modal.style.opacity = '1';
            const card = modal.querySelector('div');
            if (card) card.style.transform = 'translateY(0)';
        }, 10);
    }
}

function closeCourseVideoModal() {
    const modal = document.getElementById('courseVideoModal');
    const container = document.getElementById('courseVideoModalContainer');
    if (modal) {
        modal.style.opacity = '0';
        const card = modal.querySelector('div');
        if (card) card.style.transform = 'translateY(-10px)';
        setTimeout(function() {
            modal.style.display = 'none';
            if (container) container.innerHTML = '';
        }, 200);
    }
}

document.addEventListener('click', function(e) {
    const modal = document.getElementById('courseVideoModal');
    if (modal && e.target === modal) {
        closeCourseVideoModal();
    }
});
</script>
@endsection
