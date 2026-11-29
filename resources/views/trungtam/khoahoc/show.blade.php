@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    .kh-info-card{background:#fff;border-radius:14px;border:1px solid #e2e8f0;padding:24px;margin-bottom:20px;box-shadow:0 4px 6px -1px rgba(0,0,0,.05)}
    .kh-info-card h4 { color:#1e293b !important; font-weight:700; margin:0; }
    
    .kh-stat{display:inline-block;background:rgba(var(--primary-rgb,30, 58, 138),0.05);border-radius:8px;padding:8px 16px;margin-right:10px;font-size:13px;color:#475569;border:1px solid rgba(var(--primary-rgb,30, 58, 138),0.1)}
    .kh-stat b{color:var(--primary-color,#1E3A8A)}
    
    .kh-badge{padding:4px 12px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase;display:inline-flex;align-items:center;gap:4px}
    .kh-badge-active{background:#d1fae5;color:#065f46}
    .kh-badge-draft{background:#fef3c7;color:#92400e}
    .kh-badge-closed{background:#f1f5f9;color:#64748b}

    .kh-add-btn{background:linear-gradient(135deg,var(--primary-dark,#172554),var(--primary-color,#1E3A8A));color:#fff;border:none;border-radius:8px;padding:8px 16px;font-weight:700;font-size:13px;cursor:pointer;display:inline-flex;align-items:center;gap:6px;text-decoration:none !important;transition:all .15s ease;box-shadow:0 4px 10px rgba(var(--primary-rgb,30, 58, 138),.2)}
    .kh-add-btn:hover{transform:translateY(-1px);box-shadow:0 6px 14px rgba(var(--primary-rgb,30, 58, 138),.3);color:#fff}

    .vl-actions{display:flex;gap:8px}
    .vl-actions a{width:32px;height:32px;border-radius:8px;display:inline-flex;align-items:center;justify-content:center;text-decoration:none;border:none;cursor:pointer;font-size:14px;transition:all .15s ease;box-sizing:border-box}
    .vl-act-view{background:rgba(8, 145, 178, 0.08);color:#0891b2}
    .vl-act-view:hover{background:rgba(8, 145, 178, 0.15);color:#0e7490;transform:translateY(-1px)}
    
    .table-container { background:#fff; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden; }
</style>

<div class="col-md-12 center-management-responsive">
    <x-center.page-header
        :title="$course->ten"
        :description="($course->ma_khoa_hoc ? $course->ma_khoa_hoc . ' · ' : '') . 'Chương trình: ' . ($course->ten_ct ?? '—')"
        icon="fa-cubes"
        :badge="$course->ma_khoa_hoc"
    >
        <x-slot name="actions">
            <a href="/admincp/center/khoa-hoc/{{ $course->id }}/sua" class="center-page-header-btn">
                <i class="fa fa-pencil" aria-hidden="true"></i>
                <span>Chỉnh sửa</span>
            </a>
            <a href="/admincp/center/khoa-hoc" class="center-page-header-btn">
                <i class="fa fa-arrow-left" aria-hidden="true"></i>
                <span>Danh sách</span>
            </a>
        </x-slot>
    </x-center.page-header>

    @php
        $courseThumb = $course->thumbnail ?? $course->thumbnail_url ?? null;
        $courseVideo = $course->video_intro ?? $course->video_intro_url ?? null;
        $vInfo = null;

        if (!empty($courseVideo)) {
            $vUrl = trim($courseVideo);

            if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/ ]{11})/i', $vUrl, $m)) {
                $vInfo = ['type' => 'iframe', 'url' => 'https://www.youtube.com/embed/' . $m[1]];
            } elseif (preg_match('/vimeo\.com\/(?:.*\/)?([0-9]+)/i', $vUrl, $m)) {
                $vInfo = ['type' => 'iframe', 'url' => 'https://player.vimeo.com/video/' . $m[1]];
            } elseif (str_starts_with($vUrl, 'http://') || str_starts_with($vUrl, 'https://')) {
                $vInfo = ['type' => 'video', 'url' => $vUrl];
            } else {
                $vInfo = ['type' => 'video', 'url' => asset($vUrl)];
            }
        }
    @endphp

    <div class="kh-info-card">
        <div style="display:flex;gap:20px;flex-wrap:wrap;align-items:flex-start;margin-bottom:16px;">
            @if(!empty($courseThumb))
                <div style="flex-shrink:0;">
                    <img src="{{ asset($courseThumb) }}" alt="{{ $course->ten }}" style="width:160px;height:100px;object-fit:cover;border-radius:12px;box-shadow:0 4px 12px rgba(0,0,0,0.08);border:1px solid #e2e8f0;">
                </div>
            @endif

            <div style="flex:1;min-width:260px;">
                <div style="margin-bottom:10px">
                    @if(($course->trang_thai ?? '') == 'dang_dien_ra')
                        <span class="kh-badge kh-badge-active">● Đang diễn ra</span>
                    @elseif(($course->trang_thai ?? '') == 'sap_mo')
                        <span class="kh-badge kh-badge-draft">● Sắp mở</span>
                    @else
                        <span class="kh-badge kh-badge-closed">● Đã kết thúc</span>
                    @endif
                </div>
                <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:4px">
                    <span class="kh-stat"><i class="fa fa-calendar" style="margin-right:4px;"></i> {{ $course->ngay_bat_dau ?? '—' }} → {{ $course->ngay_ket_thuc ?? '—' }}</span>
                    <span class="kh-stat"><i class="fa fa-money" style="margin-right:4px;"></i> Học phí: <b>{!! (is_numeric($course->hoc_phi) && $course->hoc_phi > 0) ? number_format($course->hoc_phi).'đ' : '<span style="color:#10b981;font-weight:600">Miễn phí</span>' !!}</b></span>
                    <span class="kh-stat"><i class="fa fa-cubes" style="margin-right:4px;"></i> Số lớp: <b>{{ count($classes) }} lớp</b></span>
                </div>
            </div>

            @if(!empty($vInfo))
                <div style="width:300px;max-width:100%;flex-shrink:0;">
                    <label style="font-weight:700;font-size:12px;color:#475569;text-transform:uppercase;margin-bottom:6px;display:block;"><i class="fa fa-play-circle" style="color:#0284c7;"></i> Video Preview</label>
                    @if($vInfo['type'] === 'iframe')
                        <iframe src="{{ $vInfo['url'] }}" style="width:100%;height:160px;border-radius:10px;border:1px solid #e2e8f0;box-shadow:0 4px 12px rgba(0,0,0,0.1);" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                    @else
                        <video controls src="{{ $vInfo['url'] }}" style="width:100%;max-height:160px;border-radius:10px;border:1px solid #e2e8f0;background:#000;box-shadow:0 4px 12px rgba(0,0,0,0.1);"></video>
                    @endif
                </div>
            @endif
        </div>

        @if($course->mo_ta)
            <div style="margin-top:16px;padding-top:16px;border-top:1px dashed #e2e8f0;color:#64748b;font-size:13.5px;line-height:1.6;">
                <div style="font-weight:600;color:#475569;margin-bottom:4px;font-size:12px;text-transform:uppercase;letter-spacing:.5px;">Mô tả khóa học</div>
                {{ $course->mo_ta }}
            </div>
        @endif
    </div>

    <div class="kh-info-card">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
            <h4><i class="fa fa-users"></i> Lớp học thuộc khóa ({{ count($classes) }})</h4>
            <a href="/admincp/center/lop-hoc/them" class="kh-add-btn"><i class="fa fa-plus"></i> Thêm lớp</a>
        </div>
        @if(count($classes) == 0)
            <div style="text-align:center;padding:40px;color:#94a3b8;border:1px dashed #cbd5e1;border-radius:10px;">
                <i class="fa fa-inbox" style="font-size:36px;display:block;margin-bottom:10px;color:#cbd5e1;"></i>Chưa có lớp nào trong khóa này
            </div>
        @else
            <div class="table-container table-responsive">
                <table class="table table-striped" style="margin:0;font-size:13px">
                    <thead>
                        <tr>
                            <th style="padding:12px 16px;">#</th>
                            <th style="padding:12px 16px;">Tên lớp</th>
                            <th style="padding:12px 16px;">Môn học</th>
                            <th style="padding:12px 16px;">Trạng thái</th>
                            <th style="padding:12px 16px;">Số HV</th>
                            <th style="padding:12px 16px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($classes as $c)
                            <tr>
                                <td style="padding:12px 16px;vertical-align:middle;">{{ $c->id }}</td>
                                <td style="padding:12px 16px;vertical-align:middle;font-weight:600;color:#1e293b">{{ $c->ten_lop }}</td>
                                <td style="padding:12px 16px;vertical-align:middle;color:#64748b;font-size:12px">{{ $c->tenhocphan ?? '—' }}</td>
                                <td style="padding:12px 16px;vertical-align:middle;">
                                    <span class="label label-{{ $c->trang_thai == 'active' ? 'success' : ($c->trang_thai == 'draft' ? 'warning' : 'default') }}">
                                        {{ match($c->trang_thai ?? '') { 'active' => 'Hoạt động', 'draft' => 'Nháp', 'dang_dien_ra' => 'Đang diễn ra', 'sap_mo' => 'Sắp mở', 'closed' => 'Đã đóng', 'completed' => 'Hoàn thành', default => $c->trang_thai ?? '—' } }}
                                    </span>
                                </td>
                                <td style="padding:12px 16px;vertical-align:middle;">{{ $c->sv_count ?? 0 }}</td>
                                <td style="padding:12px 16px;vertical-align:middle;">
                                    <div class="vl-actions">
                                        <a href="/admincp/center/lop-hoc/{{ $c->id }}" class="vl-act-view" title="Xem chi tiết lớp"><i class="fa fa-eye"></i></a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
