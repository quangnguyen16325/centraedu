@php
    $perPageVal = (int)($perPage ?? request('per_page', 20));
    $perPageOptions = [
        ['value' => '20', 'label' => '20 tài liệu / trang', 'title' => '20 tài liệu / trang', 'attributes' => []],
        ['value' => '50', 'label' => '50 tài liệu / trang', 'title' => '50 tài liệu / trang', 'attributes' => []],
        ['value' => '100', 'label' => '100 tài liệu / trang', 'title' => '100 tài liệu / trang', 'attributes' => []],
    ];
    $paginationQuery = collect(request()->query())->except('ajax')->all();
@endphp
<div id="tlResultsContainer">
    <div id="materialsList">
        @forelse($materials as $m)
            @php
                $filePath = $m->file_path ?? '';
                $realType = $m->loai;
                $isStructuredMaterial = in_array($m->loai, ['dialogue', 'vocabulary'], true);
                $ext = strtolower(pathinfo($m->file_name ?: $filePath, PATHINFO_EXTENSION));
                $ext = explode('?', $ext)[0];

                if (!$isStructuredMaterial && in_array($ext, ['mp4', 'webm', 'ogg', 'avi', 'mkv'])) {
                    $realType = 'video';
                } elseif (!$isStructuredMaterial && in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'])) {
                    $realType = 'image';
                } elseif (!$isStructuredMaterial && in_array($ext, ['zip', 'rar', '7z'])) {
                    $realType = str_contains(strtoupper($m->ten), 'SCORM') ? 'scorm' : 'archive';
                }

                if (!$isStructuredMaterial && ($m->loai === 'youtube' || str_contains($filePath, 'youtube.com') || str_contains($filePath, 'youtu.be'))) {
                    $realType = 'youtube';
                } elseif (!$isStructuredMaterial && ($m->loai === 'drive' || str_contains($filePath, 'drive.google.com'))) {
                    $realType = 'drive';
                }

                $iconClasses = [
                    'pdf' => 'fa fa-file-pdf-o text-danger',
                    'word' => 'fa fa-file-word-o text-primary',
                    'ppt' => 'fa fa-file-powerpoint-o text-warning',
                    'excel' => 'fa fa-file-excel-o text-success',
                    'image' => 'fa fa-file-image-o text-info',
                    'video' => 'fa fa-file-video-o',
                    'audio' => 'fa fa-file-audio-o text-info',
                    'youtube' => 'fa fa-youtube-play text-danger',
                    'drive' => 'fa fa-google-plus text-primary',
                    'flashcard' => 'fa fa-clone text-success',
                    'dialogue' => 'fa fa-comments-o text-warning',
                    'vocabulary' => 'fa fa-book text-purple',
                    'scorm' => 'fa fa-cubes text-warning',
                    'xapi' => 'fa fa-bolt text-danger',
                    'homework_template' => 'fa fa-tasks text-secondary',
                    'speaking_prompt' => 'fa fa-microphone text-success',
                    'ai_prompt' => 'fa fa-magic text-info',
                    'archive' => 'fa fa-file-archive-o text-secondary',
                    'other' => 'fa fa-file-o text-muted'
                ];
                $iconClass = $iconClasses[$realType] ?? 'fa fa-file-o text-muted';
                $sizeStr = $m->file_size > 1048576 ? number_format($m->file_size/1048576,1).' MB' : ($m->file_size > 0 ? number_format($m->file_size/1024,0).' KB' : 'Nội dung / Link');
                $canPreview = !empty($filePath);
                $isCloud = str_contains($filePath, 'r2.cloudflarestorage.com') || str_contains($filePath, 'http');
                $isImg = ($realType === 'image') || in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']);
            @endphp

            <div class="tl-row" data-name="{{ strtolower($m->ten ?? '') }}" data-title="{{ $m->ten }}" @if($realType === 'flashcard' && !$filePath) data-flashcards="{{ $m->payload }}" @endif @if($realType === 'dialogue') data-dialogue="{{ $m->payload }}" data-file-url="{{ $filePath }}" @endif @if($realType === 'vocabulary') data-vocabulary="{{ $m->payload }}" data-file-url="{{ $filePath }}" data-file-ext="{{ $ext }}" data-material-id="{{ $m->id }}" @endif>
                <div class="tl-thumb tl-thumb-{{ $realType }}">
                    @if($isImg && $filePath)
                        <img src="{{ $filePath }}" style="width:100%;height:100%;object-fit:cover;border-radius:14px" alt="">
                    @else
                        <i class="{{ $iconClass }}" style="font-size: 32px;"></i>
                    @endif
                </div>

                <div class="tl-info">
                    <span class="tl-type-badge tl-type-{{ $realType }}">{{ strtoupper(str_replace('_', ' ', $realType)) }}</span>
                    <div class="tl-title">{{ $m->ten }}</div>
                    <div class="tl-desc">
                        @if($m->category_id)
                            <span style="font-weight:700;color:#64748b">[{{ $categories->firstWhere('id', $m->category_id)->ten ?? 'N/A' }}]</span>
                        @endif
                        @php
                            $isUrlFile = str_starts_with($m->file_name ?? '', 'http://') || str_starts_with($m->file_name ?? '', 'https://');
                            $displayDesc = $m->mo_ta ?: ($isUrlFile ? 'Không có mô tả' : ($m->file_name ?: 'Không có mô tả'));
                        @endphp
                        {{ $displayDesc }}
                    </div>
                    <div class="tl-meta">
                        <span><i class="fa fa-user-circle"></i> {{ $m->uploaded_by ?: 'Admin' }}</span>
                        <span><i class="fa fa-calendar"></i> {{ $m->created_at ? \Carbon\Carbon::parse($m->created_at)->format('d/m/Y') : '—' }}</span>
                        <span><i class="fa fa-hdd-o"></i> {{ $sizeStr }}</span>
                    </div>
                </div>

                <div class="tl-stats">
                    @if($m->file_name && !str_starts_with($m->file_name, 'http://') && !str_starts_with($m->file_name, 'https://'))
                        <div style="font-size:10px;color:#cbd5e1;max-width:140px;overflow:hidden;text-overflow:ellipsis" title="{{ $m->file_name }}">{{ $m->file_name }}</div>
                    @endif
                </div>

                <div class="tl-actions">
                    <div class="tl-badge tl-badge-attach" style="background:#f1f5f9;color:#64748b;border:1px solid #e2e8f0;" title="Số lần học liệu được thêm vào bài học trong chương trình">
                        <i class="fa fa-book" aria-hidden="true"></i> Lượt sử dụng: {{ $usageCounts[$m->id] ?? 0 }}
                    </div>
                    @if($filePath || !in_array($realType, ['flashcard', 'dialogue', 'vocabulary']))
                    <a href="{{ $filePath ?: '#' }}" target="_blank" class="tl-badge {{ $isCloud ? 'tl-badge-cloud' : 'tl-badge-local' }}" title="{{ $isCloud ? 'Mở link lưu trữ đám mây' : 'Xem file nội bộ' }}" style="text-decoration: none;">
                        <i class="fa {{ $isCloud ? 'fa-cloud' : 'fa-hdd-o' }}"></i> {{ $isCloud ? 'Cloud' : 'Local' }}
                    </a>
                    @endif
                    <div class="tl-badge" title="Số lần tải">
                        <i class="fa fa-download"></i> {{ $m->download_count }}
                    </div>
                    <div style="width:1px; height:24px; background:var(--tl-border)"></div>

                    <div class="tl-action-btns">
                        @if($realType === 'flashcard' && !$filePath)
                            <button type="button" class="tl-view-btn" title="Xem flashcard" onclick="previewFlashcards(this.closest('.tl-row'))"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>
                        @elseif($realType === 'dialogue')
                            <button type="button" class="tl-view-btn" title="Xem mẫu hội thoại" onclick="previewDialogue(this.closest('.tl-row'))"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>
                        @elseif($realType === 'vocabulary')
                            <button type="button" class="tl-view-btn" title="Xem từ vựng" onclick="previewVocabulary(this.closest('.tl-row'))"><i class="fa fa-eye" aria-hidden="true"></i> Xem</button>
                        @elseif($canPreview)
                            <button type="button" class="tl-view-btn" title="Xem học liệu" onclick="previewFile('{{ addslashes($filePath) }}', '{{ $realType }}', '{{ addslashes($m->ten ?? '') }}')">
                                <i class="fa fa-eye" aria-hidden="true"></i> Xem
                            </button>
                        @endif

                        <button class="act-btn btn-edit" title="Chỉnh sửa thông tin" onclick="openEditDocModal({{ json_encode($m) }})">
                            <i class="fa fa-pencil"></i>
                        </button>

                        @if($filePath && !str_contains($filePath, 'youtube.com') && !str_contains($filePath, 'youtu.be'))
                            <a href="/admincp/center/tai-lieu/{{ $m->id }}/download" class="act-btn btn-download" title="Tải về">
                                <i class="fa fa-download"></i>
                            </a>
                        @endif

                        <button class="act-btn btn-del" title="Xóa vĩnh viễn" onclick="openDeleteDocModal('/admincp/center/tai-lieu/{{ $m->id }}/xoa', '{{ addslashes($m->ten ?? '') }}')">
                            <i class="fa fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div style="background:#fff;border-radius:24px;border:1px solid var(--tl-border);padding:80px;text-align:center;color:#94a3b8">
                <div style="font-size:64px;margin-bottom:20px"><i class="fa fa-folder-open-o" style="color:var(--tl-primary)"></i></div>
                <div style="font-size:16px;font-weight:700;color:var(--tl-text-main)">Chưa có dữ liệu nào</div>
                <p style="margin-top:8px">Bấm "Upload mới" để bắt đầu xây dựng kho học liệu</p>
            </div>
        @endforelse
    </div>

    <div class="tl-pagination-footer">
        <div style="display: flex; align-items: center; gap: 10px;">
            <span style="font-size: 13px; color: var(--tl-text-muted); font-weight: 700; white-space: nowrap;"><i class="fa fa-list-ol"></i> Hiển thị:</span>
            <div style="min-width: 190px;">
                <x-center.form-select
                    id="per_page_select"
                    name="per_page"
                    :options="$perPageOptions"
                    :selected="(string)$perPageVal"
                    placeholder="Hiển thị"
                />
            </div>
        </div>
        <div style="flex: 1; max-width: fit-content; margin-left: auto;">
            <x-center.pagination :paginator="$materials" :query="$paginationQuery" itemLabel="tài liệu" />
        </div>
    </div>
</div>
