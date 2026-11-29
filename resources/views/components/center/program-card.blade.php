@props([
    'program' => null,
])

@if($program)
<div class="pg-card program-item" data-status="{{ $program->trang_thai }}"
    data-search="{{ $program->ten }} {{ $program->ma }}" data-tags="{{ $program->tags }}"
    data-author="{{ $program->tac_gia }}" data-category="{{ $program->category_id ?? '' }}"
    data-name="{{ $program->ten }}"
    data-time="{{ $program->card_created_at_timestamp }}">
    <div class="pg-cover" style="background-image: url('{{ $program->card_cover_url }}'), url('{{ config('site_assets.public_images_default2') }}');">
        <div class="pg-status-dropdown" onclick="toggleProgramStatusMenu(event, {{ $program->id }})">
            <div class="pg-status-badge"
                style="color: {{ $program->card_status_color }}; background: {{ $program->card_status_bg }}; border-color: {{ $program->card_status_border }};"
                title="{{ $program->card_status_label }}">
                <i class="fa {{ $program->card_status_icon }}"></i>
                <span>{{ $program->card_status_label }}</span>
            </div>
            <div id="pgStatusMenu{{ $program->id }}" class="pg-status-menu">
                @foreach($program->card_status_options as $statusOption)
                <div onclick="updateProgramStatus({{ $program->id }}, '{{ $statusOption['value'] }}', event)"
                    style="padding: 8px 12px; border-radius: 8px; display: flex; align-items: center; gap: 8px; color: #334155; transition: background 0.15s; cursor:pointer;"
                    onmouseover="this.style.background='#f1f5f9'"
                    onmouseout="this.style.background='transparent'"><i class="fa {{ $statusOption['icon'] }}"
                        style="color:{{ $statusOption['color'] }}; width:16px; text-align:center;"></i> <span
                        style="color:{{ $statusOption['color'] }}; font-weight:600;">{{ $statusOption['label'] }}</span></div>
                @endforeach
            </div>
        </div>

        <div class="pg-cover-overlay">
            <span><i class="fa fa-calendar-check-o" style="color:#a5b4fc"></i> {{ $program->so_buoi_hoc ?? 0 }} buổi học</span>
        </div>
    </div>

    <div class="pg-body">
        <div class="pg-card-info">
            <div class="pg-body-top">
                <a href="/admincp/center/chuong-trinh/{{ $program->id }}"
                    class="pg-title" title="{{ $program->ten }}">{{ $program->ten }}</a>
            </div>

            <div class="pg-code-row">
                <span class="pg-code-pill">Mã CT: {{ $program->ma ?? 'N/A' }}</span>
            </div>
            <div class="pg-author-row">
                <span class="pg-author-tag"><i class="fa fa-user-circle-o"></i> Tác giả: {{ $program->tac_gia ?? 'N/A' }}</span>
            </div>

            <div class="pg-desc">
                {{ $program->card_description }}
            </div>
        </div>

        <div class="pg-card-summary">
            <div class="pg-stats">
                <div class="pg-stat-tag pg-stat-rating" title="Đánh giá">
                    <span style="color:#f59e0b">{{ $program->rating_stars ?? '⭐⭐⭐⭐⭐' }}</span> {{ $program->rating_label ?? '(0)' }}
                </div>
                <div class="pg-stat-tag pg-stat-students" title="Đã tốt nghiệp / Tổng học viên">
                    <i class="fa fa-graduation-cap" style="color:#1e40af"></i> {{ $program->so_tot_nghiep ?? 0 }} / <i class="fa fa-users" style="color:#334155"></i> {{ $program->so_sv ?? 0 }}
                </div>
            </div>

            <div class="pg-footer">
                <span>Tạo ngày: {{ $program->card_created_at_label }}</span>
                <span>Cập nhật: {{ $program->card_updated_at_label }}</span>
            </div>
        </div>

        <div class="pg-actions" aria-label="Thao tác chương trình {{ $program->ten }}">
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}/hoc" class="pg-act-btn pg-act-btn-learn" title="Vào học" aria-label="Vào học chương trình {{ $program->ten }}"><i class="fa fa-play-circle"></i></a>
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}/sua" class="pg-act-btn pg-act-btn-edit" title="Sửa" aria-label="Sửa chương trình {{ $program->ten }}"><i class="fa fa-pencil"></i></a>
            <a href="/admincp/center/chuong-trinh/{{ $program->id }}" class="pg-act-btn pg-act-btn-view" title="Xem" aria-label="Xem chương trình {{ $program->ten }}"><i class="fa fa-eye"></i></a>
            <form action="/admincp/center/chuong-trinh/{{ $program->id }}/xoa" method="POST"
                style="margin:0; padding:0; display:inline-flex;" data-program-delete-form>
                @csrf
                <button type="submit" class="pg-act-btn pg-act-btn-del" title="Xóa" aria-label="Xóa chương trình {{ $program->ten }}"><i class="fa fa-trash-o"></i></button>
            </form>
        </div>
    </div>
</div>
@endif
