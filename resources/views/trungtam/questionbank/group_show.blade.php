@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
@php
    $itemCount = count($items);
    $typeLabels = [
        'TL_DAI' => 'Tự luận dài',
        'TL_NGAN' => 'Tự luận ngắn',
        'CHON_NHIEU' => 'Chọn nhiều',
        'CHON_MOT' => 'Chọn một',
        'NOI' => 'Nối cặp',
        'CHON_HINH_ANH' => 'Chọn hình ảnh',
        'AUDIO_CHON_TRANH' => 'Nghe audio chọn tranh',
        'AUDIO_TRAC_NGHIEM' => 'Audio trắc nghiệm',
    ];
    $typeTones = [
        'TL_DAI' => ['bg' => '#ffe4e6', 'text' => '#be123c', 'soft' => '#fff1f2'],
        'TL_NGAN' => ['bg' => '#f3e8ff', 'text' => '#7e22ce', 'soft' => '#faf5ff'],
        'CHON_NHIEU' => ['bg' => '#dbeafe', 'text' => '#1d4ed8', 'soft' => '#eff6ff'],
        'CHON_MOT' => ['bg' => '#d1fae5', 'text' => '#047857', 'soft' => '#ecfdf5'],
        'NOI' => ['bg' => '#ccfbf1', 'text' => '#0f766e', 'soft' => '#f0fdfa'],
        'CHON_HINH_ANH' => ['bg' => '#fde68a', 'text' => '#b45309', 'soft' => '#fffbeb'],
        'AUDIO_CHON_TRANH' => ['bg' => '#fed7aa', 'text' => '#c2410c', 'soft' => '#fff7ed'],
        'AUDIO_TRAC_NGHIEM' => ['bg' => '#e0e7ff', 'text' => '#4338ca', 'soft' => '#eef2ff'],
    ];
    $difficultyLabels = [
        'de' => 'Dễ',
        'trung_binh' => 'Trung bình',
        'kho' => 'Khó',
    ];
    $difficultyTones = [
        'de' => ['bg' => '#dcfce7', 'text' => '#166534'],
        'trung_binh' => ['bg' => '#fef3c7', 'text' => '#92400e'],
        'kho' => ['bg' => '#fee2e2', 'text' => '#b91c1c'],
    ];
    $typeCounts = collect($items)
        ->groupBy('loai_cau_hoi')
        ->map(fn ($groupItems) => count($groupItems))
        ->sortDesc();
    $difficultyCounts = [
        'de' => collect($items)->where('do_kho', 'de')->count(),
        'trung_binh' => collect($items)->where('do_kho', 'trung_binh')->count(),
        'kho' => collect($items)->where('do_kho', 'kho')->count(),
    ];
    $groupAttachmentExt = strtolower(pathinfo((string) ($group->file_dinh_kem ?? ''), PATHINFO_EXTENSION));
    $previewableGroupFile = in_array($groupAttachmentExt, ['jpg', 'jpeg', 'png', 'mp3', 'mp4'], true);
    $hasSidebarInfo = $itemCount > 0 || $group->ten_monhoc || $group->file_dinh_kem;
    $decodeGroupJsonPayload = function ($value) {
        if (is_array($value)) {
            return $value;
        }

        $decoded = json_decode((string) $value, true);

        if (is_string($decoded)) {
            $decodedAgain = json_decode($decoded, true);

            return is_array($decodedAgain) ? $decodedAgain : [];
        }

        return is_array($decoded) ? $decoded : [];
    };
    $normalizeGroupMediaUrl = function ($url) {
        $url = trim((string) $url);

        if ($url === '') {
            return '';
        }

        if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://') || str_starts_with($url, '/')) {
            return $url;
        }

        return url($url);
    };
@endphp
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Manrope:wght@600;700;800&display=swap');
.gsv-page,
.gsv-page *{
    box-sizing:border-box;
}
.gsv-page{
    --gsv-bg:#eef3fb;
    --gsv-card:#ffffff;
    --gsv-line:#dbe5f1;
    --gsv-line-strong:#c7d5e6;
    --gsv-ink:#172033;
    --gsv-muted:#66758f;
    --gsv-brand:#2553d9;
    --gsv-brand-2:#0f8b8d;
    --gsv-shadow:0 18px 50px rgba(15,23,42,.08);
    font-family:'Inter',sans-serif;
    color:var(--gsv-ink);
}
.gsv-page a{
    transition:all .18s ease;
}
.gsv-page .btn{
    border-radius:14px;
}
.gsv-hero-stats{
        display:flex;
        flex-wrap:wrap;
        gap:10px;
        margin:0 0 20px;
    }
.gsv-stat-chip{
    display:inline-flex;
    align-items:center;
    gap:8px;
    padding:10px 14px;
    border-radius:16px;
    background:#f8fafc;
    border:1px solid #e2e8f0;
    color:#334155;
    font-size:12px;
    font-weight:700;
}
.gsv-stat-chip strong{
    font-size:15px;
}
.gsv-flash{
    margin-bottom:18px;
    padding:14px 16px;
    border:1px solid #bbf7d0;
    border-radius:16px;
    background:#f0fdf4;
    color:#166534;
    font-size:13px;
    font-weight:600;
}
.gsv-layout{
    display:grid;
    grid-template-columns:minmax(0,1.7fr) 340px;
    gap:22px;
    align-items:start;
}
.gsv-stack{
    display:flex;
    flex-direction:column;
    gap:20px;
}
.gsv-card{
    border:1px solid var(--gsv-line);
    border-radius:24px;
    background:var(--gsv-card);
    box-shadow:0 8px 24px rgba(148,163,184,.08);
}
.gsv-card-head{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:16px;
    padding:22px 24px 0;
}
.gsv-card-title{
    margin:0;
    font-family:'Manrope',sans-serif;
    font-size:18px;
    font-weight:800;
    color:#13203a;
}
.gsv-card-kicker{
    margin:4px 0 0;
    color:var(--gsv-muted);
    font-size:13px;
    line-height:1.6;
}
.gsv-card-body{
    padding:22px 24px 24px;
}
.gsv-overview{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:14px;
}
.gsv-meta{
    padding:16px 18px;
    border:1px solid var(--gsv-line);
    border-radius:18px;
    background:linear-gradient(180deg,#fbfdff 0%,#f5f9ff 100%);
}
.gsv-meta-label{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:8px;
    color:#64748b;
    font-size:11px;
    font-weight:800;
    letter-spacing:.08em;
    text-transform:uppercase;
}
.gsv-meta-value{
    color:#12223d;
    font-size:15px;
    font-weight:700;
    line-height:1.6;
    word-break:break-word;
}
.gsv-prose{
    color:#334155;
    font-size:14px;
    line-height:1.75;
}
.gsv-media-wrap{
    display:flex;
    flex-direction:column;
    gap:14px;
}
.gsv-media-box{
    overflow:hidden;
    border:1px solid var(--gsv-line);
    border-radius:22px;
    background:#f8fbff;
}
.gsv-media-box img,
.gsv-media-box video{
    display:block;
    width:100%;
    max-height:460px;
    object-fit:contain;
    background:#f8fbff;
}
.gsv-media-box audio{
    display:block;
    width:100%;
}
.gsv-file-link{
    display:inline-flex;
    align-items:center;
    gap:10px;
    padding:12px 14px;
    border:1px solid var(--gsv-line-strong);
    border-radius:16px;
    background:#fff;
    color:var(--primary-color, #701c28);
    text-decoration:none;
    font-size:13px;
    font-weight:700;
}
.gsv-question-list{
    display:flex;
    flex-direction:column;
    gap:16px;
}
.gsv-question-card{
    border:1px solid var(--gsv-line);
    border-radius:22px;
    background:linear-gradient(180deg,#ffffff 0%,#fbfdff 100%);
    padding:18px;
}
.gsv-question-top{
    display:flex;
    align-items:flex-start;
    justify-content:space-between;
    gap:14px;
    margin-bottom:14px;
}
.gsv-question-no{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:42px;
    height:42px;
    padding:0 12px;
    border-radius:14px;
    background:#13203a;
    color:#fff;
    font-family:'Manrope',sans-serif;
    font-size:15px;
    font-weight:800;
}
.gsv-question-tags{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}
.gsv-tag{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:7px 11px;
    border-radius:999px;
    font-size:11px;
    font-weight:800;
    line-height:1;
}
.gsv-question-body{
    display:flex;
    flex-direction:column;
    gap:16px;
}
.gsv-question-content{
    padding:18px;
    border:1px solid var(--gsv-line);
    border-radius:18px;
    background:#fff;
    color:#1e293b;
    font-size:14px;
    font-weight:600;
    line-height:1.8;
}
.gsv-question-content p:last-child,
.gsv-answer-copy p:last-child,
.gsv-explain-body p:last-child{
    margin-bottom:0;
}
.gsv-question-media{
    padding:16px;
    border:1px solid var(--gsv-line);
    border-radius:18px;
    background:#f8fbff;
}
.gsv-question-media-label,
.gsv-answer-section-title,
.gsv-explain-title{
    display:flex;
    align-items:center;
    gap:8px;
    margin-bottom:12px;
    color:#51627b;
    font-size:11px;
    font-weight:800;
    letter-spacing:.08em;
    text-transform:uppercase;
}
.gsv-question-media img,
.gsv-question-media video{
    display:block;
    max-width:100%;
    max-height:360px;
    border-radius:16px;
    border:1px solid var(--gsv-line);
    background:#fff;
}
.gsv-question-media audio{
    width:100%;
}
.gsv-answer-grid{
    display:grid;
    gap:10px;
}
.gsv-answer-row{
    display:flex;
    align-items:flex-start;
    gap:12px;
    padding:14px;
    border:1px solid var(--gsv-line);
    border-radius:18px;
    background:#fff;
}
.gsv-answer-row.is-correct{
    border-color:#86efac;
    background:linear-gradient(180deg,#f0fdf4 0%,#ffffff 100%);
}
.gsv-answer-key{
    display:flex;
    align-items:center;
    justify-content:center;
    width:30px;
    height:30px;
    border-radius:999px;
    background:#e8eef7;
    color:#46566f;
    font-size:11px;
    font-weight:800;
    flex-shrink:0;
}
.gsv-answer-row.is-correct .gsv-answer-key{
    background:#16a34a;
    color:#fff;
}
.gsv-answer-copy{
    min-width:0;
    color:#334155;
    font-size:13px;
    line-height:1.75;
}
.gsv-answer-status{
    margin-left:auto;
    color:#15803d;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
}
.gsv-answer-match{
    display:inline-flex;
    align-items:center;
    gap:8px;
    margin-top:6px;
    color:#2553d9;
    font-size:12px;
    font-weight:700;
}
.gsv-picture-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
    gap:12px;
}
.gsv-picture-card{
    display:flex;
    flex-direction:column;
    gap:12px;
    min-height:100%;
    padding:14px;
    border:1px solid var(--gsv-line);
    border-radius:20px;
    background:#fff;
}
.gsv-picture-card.is-correct{
    border-color:#86efac;
    background:linear-gradient(180deg,#f0fdf4 0%,#ffffff 100%);
}
.gsv-picture-top{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}
.gsv-picture-frame{
    aspect-ratio:4/3;
    overflow:hidden;
    border:1px solid var(--gsv-line);
    border-radius:16px;
    background:#f8fbff;
}
.gsv-picture-frame img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}
.gsv-answer-media{
    margin-top:10px;
}
.gsv-answer-media img{
    display:block;
    max-width:220px;
    max-height:150px;
    object-fit:contain;
    border:1px solid var(--gsv-line);
    border-radius:14px;
    background:#fff;
}
.gsv-answer-media audio{
    width:100%;
    min-width:240px;
}
.gsv-picture-text{
    color:#334155;
    font-size:13px;
    line-height:1.7;
}
.gsv-explain{
    padding:15px 16px;
    border:1px dashed #bfd0e7;
    border-radius:18px;
    background:#f7fbff;
}
.gsv-explain-body{
    color:#475569;
    font-size:13px;
    line-height:1.75;
}
.gsv-empty{
    padding:46px 24px;
    border:1px dashed var(--gsv-line-strong);
    border-radius:22px;
    background:linear-gradient(180deg,#ffffff 0%,#f8fbff 100%);
    text-align:center;
    color:#64748b;
}
.gsv-empty i{
    display:block;
    margin-bottom:10px;
    font-size:30px;
    color:#94a3b8;
}
.gsv-sidebar{
    position:sticky;
    top:88px;
}
.gsv-side-card{
    padding:18px;
}
.gsv-side-card + .gsv-side-card{
    margin-top:16px;
}
.gsv-side-title{
    margin:0 0 12px;
    font-family:'Manrope',sans-serif;
    font-size:16px;
    font-weight:800;
    color:#14213d;
}
.gsv-side-grid{
    display:grid;
    grid-template-columns:repeat(2,minmax(0,1fr));
    gap:10px;
}
.gsv-kpi{
    padding:14px 12px;
    border:1px solid var(--gsv-line);
    border-radius:18px;
    background:#fbfdff;
}
.gsv-kpi-value{
    display:block;
    margin-bottom:4px;
    color:#12223d;
    font-family:'Manrope',sans-serif;
    font-size:24px;
    font-weight:800;
    line-height:1;
}
.gsv-kpi-label{
    color:#64748b;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:.06em;
}
.gsv-breakdown{
    display:flex;
    flex-direction:column;
    gap:10px;
}
.gsv-breakdown-row{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:12px;
    padding:11px 12px;
    border:1px solid var(--gsv-line);
    border-radius:16px;
    background:#fff;
}
.gsv-breakdown-label{
    color:#334155;
    font-size:13px;
    font-weight:700;
}
.gsv-breakdown-value{
    color:#12223d;
    font-family:'Manrope',sans-serif;
    font-size:18px;
    font-weight:800;
}
.gsv-difficulty{
    display:flex;
    flex-direction:column;
    gap:10px;
}
.gsv-difficulty-row{
    display:grid;
    grid-template-columns:90px 1fr 34px;
    gap:10px;
    align-items:center;
}
.gsv-difficulty-label{
    font-size:12px;
    font-weight:800;
    color:#475569;
}
.gsv-difficulty-bar{
    overflow:hidden;
    height:8px;
    border-radius:999px;
    background:#e8eef7;
}
.gsv-difficulty-fill{
    height:100%;
    border-radius:999px;
}
.gsv-difficulty-count{
    text-align:right;
    color:#334155;
    font-size:12px;
    font-weight:800;
}
.gsv-side-actions{
    display:flex;
    flex-direction:column;
    gap:10px;
}
.gsv-side-actions .btn{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:8px;
    padding:11px 14px;
    font-weight:700;
}
.gsv-muted-note{
    margin-top:12px;
    color:#64748b;
    font-size:12px;
    line-height:1.7;
}
@media (max-width: 1199px){
    .gsv-layout{
        grid-template-columns:1fr;
    }
    .gsv-sidebar{
        position:static;
    }
}
@media (max-width: 767px){
    .gsv-overview,
    .gsv-side-grid{
        grid-template-columns:1fr;
    }
    .gsv-card-head,
    .gsv-card-body{
        padding-left:18px;
        padding-right:18px;
    }
    .gsv-question-top{
        flex-direction:column;
    }
}
</style>

<div class="col-md-12 center-management-responsive">
    <div class="gsv-page">
        <x-center.page-header
            :title="$group->ten_nhom"
            :description="$group->mo_ta ?: 'Tập hợp câu hỏi dùng làm bộ đề nguồn cho thi, quiz hoặc bài tập.'"
            icon="fa-object-group"
            :badge="$itemCount . ' câu'"
        >
            <x-slot name="actions">
                <a href="/admincp/center/nhom-cau-hoi/{{ $group->id }}/sua" class="center-page-header-btn">
                    <i class="fa fa-pencil" aria-hidden="true"></i>
                    <span>Chỉnh sửa bộ đề</span>
                </a>
                <a href="/admincp/center/nhom-cau-hoi" class="center-page-header-btn">
                    <i class="fa fa-arrow-left" aria-hidden="true"></i>
                    <span>Quay lại danh sách</span>
                </a>
            </x-slot>
        </x-center.page-header>
        <div class="gsv-hero-stats" style="margin:0 0 20px">
            <span class="gsv-stat-chip"><i class="fa fa-layer-group"></i> <strong>{{ $itemCount }}</strong> câu hỏi</span>
            <span class="gsv-stat-chip"><i class="fa fa-book"></i> {{ $group->ten_monhoc ?: 'Chưa gắn môn học' }}</span>
            <span class="gsv-stat-chip"><i class="fa fa-shapes"></i> {{ $typeCounts->count() }} kiểu câu hỏi</span>
        </div>

        @if(session('flash_message'))
            <div id="flashMsg" class="gsv-flash">✓ {{ session('flash_message') }}</div>
            <script>
                setTimeout(function() {
                    const flash = document.getElementById('flashMsg');
                    if (flash) {
                        flash.style.display = 'none';
                    }
                }, 3000);
            </script>
        @endif

        <div class="gsv-layout">
            <div class="gsv-stack">
                <div class="gsv-card">
                    <div class="gsv-card-head">
                        <div>
                            <h2 class="gsv-card-title">Tổng quan bộ đề</h2>
                            <p class="gsv-card-kicker">Tóm tắt nhanh các thông tin quan trọng để kiểm tra cấu hình trước khi dùng lại cho đề thi hoặc bài tập.</p>
                        </div>
                    </div>
                    <div class="gsv-card-body">
                        <div class="gsv-overview">
                            <div class="gsv-meta">
                                <div class="gsv-meta-label"><i class="fa fa-heading"></i> Tiêu đề chung</div>
                                <div class="gsv-meta-value">
                                    @if($group->tieu_de)
                                        {!! render_safe_html($group->tieu_de) !!}
                                    @else
                                        Chưa có tiêu đề chung cho bộ đề.
                                    @endif
                                </div>
                            </div>
                            <div class="gsv-meta">
                                <div class="gsv-meta-label"><i class="fa fa-commenting-o"></i> Mô tả</div>
                                <div class="gsv-meta-value">{{ $group->mo_ta ?: 'Chưa có mô tả bổ sung.' }}</div>
                            </div>
                            @if($group->ten_monhoc)
                                <div class="gsv-meta">
                                    <div class="gsv-meta-label"><i class="fa fa-book"></i> Môn học</div>
                                    <div class="gsv-meta-value">{{ $group->ten_monhoc }}</div>
                                </div>
                            @endif
                            <div class="gsv-meta">
                                <div class="gsv-meta-label"><i class="fa fa-paperclip"></i> File đính kèm</div>
                                <div class="gsv-meta-value">
                                    @if($group->file_dinh_kem)
                                        <a href="{{ url($group->file_dinh_kem) }}" target="_blank" class="gsv-file-link">
                                            <i class="fa fa-file-text-o"></i>
                                            {{ basename((string) $group->file_dinh_kem) }}
                                        </a>
                                    @else
                                        Chưa có file đính kèm.
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($group->file_dinh_kem)
                    <div class="gsv-card">
                        <div class="gsv-card-head">
                            <div>
                                <h2 class="gsv-card-title">Media dùng cho cả nhóm</h2>
                                <p class="gsv-card-kicker">Preview file chung của bộ đề để kiểm tra đúng nội dung ngữ cảnh đi kèm.</p>
                            </div>
                        </div>
                        <div class="gsv-card-body">
                            <div class="gsv-media-wrap">
                                @if($previewableGroupFile)
                                    <div class="gsv-media-box">
                                        @if(in_array($groupAttachmentExt, ['jpg', 'jpeg', 'png'], true))
                                            <img src="{{ url($group->file_dinh_kem) }}" alt="File đính kèm của bộ đề">
                                        @elseif($groupAttachmentExt === 'mp4')
                                            <video controls>
                                                <source src="{{ url($group->file_dinh_kem) }}" type="video/mp4">
                                            </video>
                                        @elseif($groupAttachmentExt === 'mp3')
                                            <audio controls>
                                                <source src="{{ url($group->file_dinh_kem) }}" type="audio/mpeg">
                                            </audio>
                                        @endif
                                    </div>
                                @endif
                                <a href="{{ url($group->file_dinh_kem) }}" target="_blank" class="gsv-file-link">
                                    <i class="fa fa-external-link"></i>
                                    Mở file gốc
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="gsv-card">
                    <div class="gsv-card-head">
                        <div>
                            <h2 class="gsv-card-title">Danh sách câu hỏi</h2>
                            <p class="gsv-card-kicker">Mỗi card hiển thị loại câu hỏi, độ khó, nội dung, media và đáp án để rà soát nhanh toàn bộ bộ đề.</p>
                        </div>
                        <div class="gsv-stat-chip" style="background:#fdf2f2;border-color:#fecaca;color:var(--primary-color, #701c28)">
                            <i class="fa fa-list-ol"></i>
                            {{ $itemCount }} mục
                        </div>
                    </div>
                    <div class="gsv-card-body">
                        @if($itemCount > 0)
                            <div class="gsv-question-list">
                                @foreach($items as $idx => $item)
                                    @php
                                        $tone = $typeTones[$item->loai_cau_hoi] ?? ['bg' => '#e2e8f0', 'text' => '#475569', 'soft' => '#f8fafc'];
                                        $difficultyTone = $difficultyTones[$item->do_kho] ?? ['bg' => '#e2e8f0', 'text' => '#475569'];
                                        $decodedOptions = $decodeGroupJsonPayload($item->options_json ?? null);
                                        $isOptionList = array_is_list($decodedOptions);
                                        $choiceMediaOptions = $isOptionList ? $decodedOptions : ($decodedOptions['options'] ?? []);
                                        $usesPictureAnswers = in_array($item->loai_cau_hoi, ['CHON_HINH_ANH', 'AUDIO_CHON_TRANH'], true);
                                        $answerOptions = $usesPictureAnswers && !empty($choiceMediaOptions) ? $choiceMediaOptions : ($item->dap_an_parsed ?? []);
                                        $audioSource = !$isOptionList ? ($decodedOptions['audio'] ?? '') : '';
                                        $renderRichOption = function ($value) {
                                            $decoded = html_entity_decode(trim((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');

                                            return $decoded !== strip_tags($decoded)
                                                ? $decoded
                                                : nl2br(e($decoded));
                                        };
                                        $questionAttachmentExt = strtolower(pathinfo((string) ($item->file_dinh_kem ?? ''), PATHINFO_EXTENSION));
                                        $orderedMediaFiles = json_decode((string) ($item->media_files ?? '[]'), true) ?: [];
                                        $questionContent = render_safe_html((string) ($item->noi_dung ?? ''));
                                        $explainContent = render_safe_html((string) ($item->giai_thich ?? ''));
                                    @endphp
                                    <div class="gsv-question-card">
                                        <div class="gsv-question-top">
                                            <div style="display:flex;align-items:center;gap:14px">
                                                <div class="gsv-question-no">{{ $idx + 1 }}</div>
                                                <div class="gsv-question-tags">
                                                    <span class="gsv-tag" style="background:{{ $tone['bg'] }};color:{{ $tone['text'] }}">
                                                        <i class="fa fa-tag"></i>
                                                        {{ $typeLabels[$item->loai_cau_hoi] ?? $item->loai_cau_hoi }}
                                                    </span>
                                                    <span class="gsv-tag" style="background:{{ $difficultyTone['bg'] }};color:{{ $difficultyTone['text'] }}">
                                                        <i class="fa fa-signal"></i>
                                                        {{ $difficultyLabels[$item->do_kho] ?? ($item->do_kho ?: 'Chưa gán độ khó') }}
                                                    </span>
                                                    @if(empty($orderedMediaFiles) && $item->file_dinh_kem)
                                                        <a href="{{ url($item->file_dinh_kem) }}" target="_blank" class="gsv-tag" style="background:#fdf2f2;color:var(--primary-color, #701c28);text-decoration:none">
                                                            <i class="fa fa-paperclip"></i>
                                                            {{ $item->loai_cau_hoi === 'CHON_HINH_ANH' ? 'Media mô tả' : 'Media đính kèm' }}
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div class="gsv-question-body">
                                            <div class="gsv-question-content" style="background:{{ $tone['soft'] }}">
                                                {!! $questionContent !!}
                                            </div>

                                            @foreach($orderedMediaFiles as $mediaIndex => $media)
                                                @php
                                                    $mediaPath = (string) ($media['path'] ?? '');
                                                    $mediaExt = strtolower(pathinfo(parse_url($mediaPath, PHP_URL_PATH) ?: $mediaPath, PATHINFO_EXTENSION));
                                                @endphp
                                                @if($mediaPath !== '')
                                                    <div class="gsv-question-media">
                                                        @if(in_array($mediaExt, ['jpg', 'jpeg', 'png'], true))
                                                            <img src="{{ url($mediaPath) }}" alt="Tệp minh họa {{ $mediaIndex + 1 }}">
                                                        @elseif($mediaExt === 'mp3')
                                                            <audio controls src="{{ url($mediaPath) }}"></audio>
                                                        @elseif($mediaExt === 'mp4')
                                                            <video controls src="{{ url($mediaPath) }}"></video>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                            @if(empty($orderedMediaFiles) && $item->file_dinh_kem)
                                                <div class="gsv-question-media">
                                                    <div class="gsv-question-media-label">
                                                        @if($item->loai_cau_hoi === 'CHON_HINH_ANH')
                                                            <i class="fa fa-image"></i>
                                                            Ảnh mô tả câu hỏi
                                                        @elseif($questionAttachmentExt === 'mp3')
                                                            <i class="fa fa-volume-up"></i>
                                                            Audio đính kèm
                                                        @elseif($questionAttachmentExt === 'mp4')
                                                            <i class="fa fa-video-camera"></i>
                                                            Video đính kèm
                                                        @else
                                                            <i class="fa fa-paperclip"></i>
                                                            File đính kèm
                                                        @endif
                                                    </div>
                                                    @if(in_array($questionAttachmentExt, ['jpg', 'jpeg', 'png'], true))
                                                        <img src="{{ url($item->file_dinh_kem) }}" alt="File đính kèm câu hỏi">
                                                    @elseif($questionAttachmentExt === 'mp3')
                                                        <audio controls>
                                                            <source src="{{ url($item->file_dinh_kem) }}" type="audio/mpeg">
                                                        </audio>
                                                    @elseif($questionAttachmentExt === 'mp4')
                                                        <video controls>
                                                            <source src="{{ url($item->file_dinh_kem) }}" type="video/mp4">
                                                        </video>
                                                    @else
                                                        <a href="{{ url($item->file_dinh_kem) }}" target="_blank" class="gsv-file-link">
                                                            <i class="fa fa-external-link"></i>
                                                            Mở file đính kèm
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($item->loai_cau_hoi === 'AUDIO_CHON_TRANH' && $audioSource !== '')
                                                <div class="gsv-question-media">
                                                    <div class="gsv-question-media-label">
                                                        <i class="fa fa-volume-up"></i>
                                                        Audio câu hỏi
                                                    </div>
                                                    <audio controls>
                                                        <source src="{{ $normalizeGroupMediaUrl($audioSource) }}" type="audio/mpeg">
                                                    </audio>
                                                </div>
                                            @endif

                                            @if(!empty($answerOptions))
                                                <div>
                                                    <div class="gsv-answer-section-title">
                                                        <i class="fa fa-check-square-o"></i>
                                                        Phương án / đáp án
                                                    </div>
                                                    @if($usesPictureAnswers)
                                                        <div class="gsv-picture-grid">
                                                            @foreach($answerOptions as $ai => $answer)
                                                                @php
                                                                    $isCorrect = !empty($answer['is_correct']);
                                                                    $answerImage = $normalizeGroupMediaUrl($answer['image'] ?? '');
                                                                    $answerAudio = $normalizeGroupMediaUrl($answer['audio'] ?? '');
                                                                @endphp
                                                                <div class="gsv-picture-card {{ $isCorrect ? 'is-correct' : '' }}">
                                                                    <div class="gsv-picture-top">
                                                                        <span class="gsv-answer-key">{{ $answer['label'] ?? chr(65 + $ai) }}</span>
                                                                        @if($isCorrect)
                                                                            <span class="gsv-answer-status" style="margin-left:0">Đúng</span>
                                                                        @endif
                                                                    </div>
                                                                    @if($answerImage !== '')
                                                                        <div class="gsv-picture-frame">
                                                                            <img src="{{ $answerImage }}" alt="Ảnh phương án {{ $answer['label'] ?? chr(65 + $ai) }}">
                                                                        </div>
                                                                    @endif
                                                                    @if($answerAudio !== '')
                                                                        <audio controls>
                                                                            <source src="{{ $answerAudio }}" type="audio/mpeg">
                                                                        </audio>
                                                                    @endif
                                                                    @if(trim((string) ($answer['text'] ?? '')) !== '')
                                                                        <div class="gsv-picture-text">{!! $renderRichOption($answer['text'] ?? '') !!}</div>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <div class="gsv-answer-grid">
                                                            @foreach($answerOptions as $ai => $answer)
                                                                @php
                                                                    $isCorrect = !empty($answer['is_correct']);
                                                                    $answerImage = $normalizeGroupMediaUrl($answer['image'] ?? '');
                                                                    $answerAudio = $normalizeGroupMediaUrl($answer['audio'] ?? '');
                                                                @endphp
                                                                <div class="gsv-answer-row {{ $isCorrect ? 'is-correct' : '' }}">
                                                                    <span class="gsv-answer-key">{{ $item->loai_cau_hoi === 'NOI' ? $ai + 1 : chr(65 + $ai) }}</span>
                                                                    <div class="gsv-answer-copy">
                                                                        <div>{!! $renderRichOption($answer['text'] ?? '') !!}</div>
                                                                        @if($answerImage !== '' || $answerAudio !== '')
                                                                            <div class="gsv-answer-media">
                                                                                @if($answerImage !== '')
                                                                                    <img src="{{ $answerImage }}" alt="Media đáp án {{ chr(65 + $ai) }}">
                                                                                @endif
                                                                                @if($answerAudio !== '')
                                                                                    <audio controls>
                                                                                        <source src="{{ $answerAudio }}" type="audio/mpeg">
                                                                                    </audio>
                                                                                @endif
                                                                            </div>
                                                                        @endif
                                                                        @if($item->loai_cau_hoi === 'NOI')
                                                                            <div class="gsv-answer-match">
                                                                                <i class="fa fa-long-arrow-right"></i>
                                                                                {!! $renderRichOption($answer['match_key'] ?? '') !!}
                                                                            </div>
                                                                        @endif
                                                                    </div>
                                                                    @if($isCorrect && $item->loai_cau_hoi !== 'NOI')
                                                                        <span class="gsv-answer-status">Đúng</span>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif

                                            @if($explainContent !== '')
                                                <div class="gsv-explain">
                                                    <div class="gsv-explain-title">
                                                        <i class="fa fa-lightbulb-o"></i>
                                                        Giải thích
                                                    </div>
                                                    <div class="gsv-explain-body">{!! $explainContent !!}</div>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="gsv-empty">
                                <i class="fa fa-inbox"></i>
                                Chưa có câu hỏi nào trong bộ đề này.
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="gsv-sidebar">
                @if($hasSidebarInfo)
                    <div class="gsv-card gsv-side-card">
                        <h3 class="gsv-side-title">Thống kê nhanh</h3>
                        <div class="gsv-side-grid">
                            <div class="gsv-kpi">
                                <span class="gsv-kpi-value">{{ $itemCount }}</span>
                                <span class="gsv-kpi-label">Câu hỏi</span>
                            </div>
                            <div class="gsv-kpi">
                                <span class="gsv-kpi-value">{{ $typeCounts->count() }}</span>
                                <span class="gsv-kpi-label">Loại câu</span>
                            </div>
                            <div class="gsv-kpi">
                                <span class="gsv-kpi-value">{{ $group->file_dinh_kem ? 1 : 0 }}</span>
                                <span class="gsv-kpi-label">File chung</span>
                            </div>
                        </div>
                    </div>
                @endif

                @if($typeCounts->isNotEmpty())
                    <div class="gsv-card gsv-side-card">
                        <h3 class="gsv-side-title">Phân bố loại câu hỏi</h3>
                        <div class="gsv-breakdown">
                            @foreach($typeCounts as $typeCode => $count)
                                @php $tone = $typeTones[$typeCode] ?? ['bg' => '#e2e8f0', 'text' => '#475569']; @endphp
                                <div class="gsv-breakdown-row">
                                    <span class="gsv-breakdown-label">
                                        <span class="gsv-tag" style="background:{{ $tone['bg'] }};color:{{ $tone['text'] }};padding:6px 9px">{{ $typeLabels[$typeCode] ?? $typeCode }}</span>
                                    </span>
                                    <span class="gsv-breakdown-value">{{ $count }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if($itemCount > 0)
                    <div class="gsv-card gsv-side-card">
                        <h3 class="gsv-side-title">Độ khó</h3>
                        <div class="gsv-difficulty">
                            @foreach($difficultyCounts as $difficultyCode => $count)
                                @php
                                    $tone = $difficultyTones[$difficultyCode] ?? ['bg' => '#cbd5e1', 'text' => '#475569'];
                                    $percent = $itemCount > 0 ? round(($count / $itemCount) * 100) : 0;
                                @endphp
                                <div class="gsv-difficulty-row">
                                    <div class="gsv-difficulty-label">{{ $difficultyLabels[$difficultyCode] }}</div>
                                    <div class="gsv-difficulty-bar">
                                        <div class="gsv-difficulty-fill" style="width:{{ $percent }}%;background:{{ $tone['text'] }}"></div>
                                    </div>
                                    <div class="gsv-difficulty-count">{{ $count }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="gsv-muted-note">
                            Số liệu này giúp kiểm tra nhanh bộ đề có đang lệch quá nhiều về một mức độ khó hay không.
                        </div>
                    </div>
                @endif

                <div class="gsv-card gsv-side-card">
                    <h3 class="gsv-side-title">Thao tác</h3>
                    <div class="gsv-side-actions">
                        <a href="/admincp/center/nhom-cau-hoi/{{ $group->id }}/sua" class="btn btn-primary" style="background:linear-gradient(135deg,var(--primary-dark, #172554),var(--primary-color, #701c28));border:none;color:#fff">
                            <i class="fa fa-pencil"></i>
                            Chỉnh sửa bộ đề
                        </a>
                        @if($group->file_dinh_kem)
                            <a href="{{ url($group->file_dinh_kem) }}" target="_blank" class="btn btn-default" style="border:1px solid #dbe5f1;background:#fff;color:var(--primary-color, #701c28)">
                                <i class="fa fa-paperclip"></i>
                                Mở file đính kèm
                            </a>
                        @endif
                        <a href="/admincp/center/nhom-cau-hoi" class="btn btn-default" style="border:1px solid #dbe5f1;background:#fff;color:#475569">
                            <i class="fa fa-arrow-left"></i>
                            Về danh sách
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
