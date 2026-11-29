@php
    $activeStorage = (string)($filters['storage_type'] ?? '');
@endphp
<div id="vlResultsContainer">
    @if($lectures->isEmpty())
        <div class="vl-empty">
            <i class="fa fa-film"></i>
            <p>Chưa có video nào{{ $activeStorage ? ' ở loại "'.$activeStorage.'"' : '' }}.</p>
        </div>
    @else
        <div class="vl-grid">
            @foreach($lectures as $v)
                @php
                    $st = $v->storage_type ?? 'public';
                    $thumbnail = $v->thumbnail ?? null;
                    $dur = (int)($v->duration_seconds ?? 0);
                    $hours = floor($dur / 3600);
                    $mins = floor(($dur % 3600) / 60);
                    $secs = $dur % 60;
                    $durStr = $hours > 0
                        ? $hours . ':' . str_pad($mins, 2, '0', STR_PAD_LEFT) . ':' . str_pad($secs, 2, '0', STR_PAD_LEFT)
                        : $mins . ':' . str_pad($secs, 2, '0', STR_PAD_LEFT);
                @endphp
                <div class="vl-card" data-source-url="{{ $v->url ?: $v->file_path }}" data-id="{{ $v->id }}" data-storage-type="{{ $st }}" data-metadata-url="{{ route('ad.center.video.admin_preview', $v->id) }}" data-duration-save-url="{{ route('ad.center.baigiang.duration', $v->id) }}">
                    <div class="vl-thumb js-preview" data-vid="{{ $v->id }}" data-st="{{ $st }}" data-url="{{ addslashes($v->url ?? $v->file_path ?? '') }}" data-duration="{{ (int)$dur }}">
                        @if($thumbnail)
                            <img src="{{ $thumbnail }}" alt="">
                        @else
                            <div class="play-icon">▶</div>
                        @endif
                        <span class="vl-dur">{{ $dur > 0 ? $durStr : '--:--' }}</span>
                        <span class="vl-badge {{ $st=='r2_protected'?'r2':($st=='google_drive'?'drive':'pub') }}">
                            {{ $st=='r2_protected'?'🔒 R2':($st=='google_drive'?'☁️ Drive':'🌐 Public') }}
                        </span>
                    </div>
                    <div class="vl-info">
                        <h3>{{ $v->ten }}</h3>
                        @if($dur <= 0)
                            <p class="small text-danger" data-duration-warning>Bài #{{ $v->id }} chưa có thời lượng. Kiểm tra link hoặc sửa video để nhập thời lượng thực.</p>
                        @endif
                        @if(!$v->is_active)
                            <span class="small text-muted">Bản nháp / chưa kích hoạt</span>
                        @endif
                        <div class="vl-meta">
                            <span>📘 {{ $v->ten_monhoc ?? 'Chưa gán' }}</span>
                            <span>👤 {{ $v->created_by ?? 'admin' }}</span>
                            <span>🕐 {{ \Carbon\Carbon::parse($v->created_at)->format('d/m/Y') }}</span>
                            @if($v->view_count)<span>👁 {{ $v->view_count }}</span>@endif
                        </div>
                        <div class="vl-actions">
                            <a href="javascript:;" class="vl-act-view js-preview" data-vid="{{ $v->id }}" data-st="{{ $st }}" data-url="{{ addslashes($v->url ?? $v->file_path ?? '') }}" data-duration="{{ (int)$dur }}" title="Xem"><i class="fa fa-eye"></i></a>
                            <a href="javascript:;" class="vl-act-edit js-edit" data-vid="{{ $v->id }}" title="Sửa"><i class="fa fa-pencil"></i></a>
                            <button type="button" class="vl-act-del js-delete" data-vid="{{ $v->id }}" data-name="{{ $v->ten }}" title="Xóa"><i class="fa fa-trash"></i></button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        @if($lectures->lastPage() > 1)
            <x-center.pagination
                :paginator="$lectures"
                :query="collect(request()->query())->except('ajax')->all()"
                item-label="video"
                class="mt-3"
            />
        @endif
    @endif
</div>
