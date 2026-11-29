<div class="class-list">
    @forelse($classes as $class)
        <article class="class-row" data-class-id="{{ $class->id }}">
            <div class="class-row-head">
                <button
                    type="button"
                    class="class-expand-button"
                    data-sessions-url="{{ route('ad.center.lhp.sessions', $class->id) }}"
                    aria-expanded="false"
                    aria-controls="class-sessions-{{ $class->id }}"
                    title="Xem danh sách buổi học"
                >
                    <i class="fa fa-chevron-down"></i>
                </button>

                <span class="class-title">
                    {{ $class->ten_lop }}
                </span>

                <div class="class-row-head-tags">
                    <code title="{{ $class->ma_lop ?? '—' }}">{{ $class->ma_lop ?? '—' }}</code>
                    <span class="ctr-badge ctr-badge-{{ $class->status_class }}">
                        {{ $class->status_label }}
                    </span>
                    <div
                        class="class-visibility-control"
                        data-class-visibility
                        data-update-url="{{ route('ad.center.lhp.participant_visibility', $class->id) }}"
                    >
                        <button
                            type="button"
                            class="class-visibility-toggle"
                            aria-haspopup="menu"
                            aria-expanded="false"
                            title="Đổi trạng thái hiển thị với học viên và giảng viên"
                        >
                            <i class="fa {{ $class->visibility_icon }}" aria-hidden="true"></i>
                            <span>{{ $class->visibility_label }}</span>
                            <i class="fa fa-chevron-down class-visibility-chevron" aria-hidden="true"></i>
                        </button>
                        <div class="class-visibility-menu" role="menu" hidden>
                            <button
                                type="button"
                                role="menuitemradio"
                                aria-checked="{{ 'public' === ($class->participant_visibility ?? 'public') ? 'true' : 'false' }}"
                                class="class-visibility-option {{ 'public' === ($class->participant_visibility ?? 'public') ? 'is-active' : '' }}"
                                data-visibility-option="public"
                            >
                                <i class="fa fa-globe" aria-hidden="true"></i>
                                <span><strong>Public</strong><small>Hiển thị với học viên và giảng viên</small></span>
                            </button>
                            <button
                                type="button"
                                role="menuitemradio"
                                aria-checked="{{ 'private' === ($class->participant_visibility ?? 'public') ? 'true' : 'false' }}"
                                class="class-visibility-option {{ 'private' === ($class->participant_visibility ?? 'public') ? 'is-active' : '' }}"
                                data-visibility-option="private"
                            >
                                <i class="fa fa-lock" aria-hidden="true"></i>
                                <span><strong>Private</strong><small>Ẩn khỏi học viên và giảng viên</small></span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="class-row-body">
                <div class="class-row-col">
                    <div class="class-meta-item">
                        <i class="fa fa-book"></i>
                        @if($class->khoa_hoc_id && $class->ten_khoa_hoc)
                            <span>{{ $class->ten_khoa_hoc }}</span>
                        @else
                            <span class="class-missing-course">Chưa gắn khóa học - cần cập nhật</span>
                        @endif
                    </div>
                    <div class="class-meta-item">
                        <i class="fa fa-calendar"></i>
                        <span>{{ $class->start_date_label }} - {{ $class->end_date_label }}</span>
                    </div>
                </div>

                <div class="class-row-col">
                    <div class="class-meta-item">
                        <i class="fa fa-graduation-cap"></i>
                        @if(!empty($class->primary_teachers))
                            <span>
                                {{ implode(', ', $class->primary_teachers) }}
                                @if(!empty($class->secondary_teachers))
                                    <span class="class-secondary-teacher">+ {{ implode(', ', $class->secondary_teachers) }}</span>
                                @endif
                            </span>
                        @else
                            <span>Chưa có giáo viên</span>
                        @endif
                    </div>
                    <div
                        class="class-meta-item class-meta-item-students {{ !empty($class->remaining_students_label) ? 'is-expandable' : '' }}"
                        @if(!empty($class->remaining_students_label))
                            data-class-students-wrapper
                            role="button"
                            tabindex="0"
                            aria-expanded="false"
                            title="Nhấn vào danh sách để hiện toàn bộ"
                            data-title-collapsed="Nhấn vào danh sách để hiện toàn bộ"
                            data-title-expanded="Nhấn vào chỗ bất kỳ để rút gọn"
                        @endif
                    >
                        <i class="fa {{ 1 === (int)$class->student_count ? 'fa-user' : 'fa-users' }}"></i>
                        <span class="class-students-text">
                            @if((int)$class->student_count > 0 && !empty($class->first_student_label))
                                {{ $class->student_count }} học viên: {{ $class->first_student_label }}@if(!empty($class->remaining_students_label))<span class="class-students-collapsed">, {{ !empty($class->second_student_code) ? $class->second_student_code . ' ....' : '....' }}</span><span class="class-students-expanded" hidden>, {{ $class->remaining_students_label }}</span>@endif
                            @else
                                {{ $class->student_count }} học viên
                            @endif
                        </span>
                    </div>
                </div>
            </div>

            <div class="class-row-foot">
                <div class="class-progress">
                    <span class="class-progress-count">
                        <strong>{{ $class->online_taught_sessions }}/{{ $class->online_total_sessions }}</strong>
                        buổi học trực tuyến
                    </span>
                    <div class="class-progress-track">
                        <span style="width:{{ $class->progress_percent }}%"></span>
                    </div>
                    <small>{{ $class->progress_percent }}%</small>
                </div>

                <div class="class-actions">
                    <a href="{{ route('ad.center.lhp.show', $class->id) }}" class="class-action class-action-detail">
                        <i class="fa fa-eye"></i>
                        Chi tiết
                    </a>
                    <a href="{{ $class->recordings_url }}" class="class-action class-action-recordings">
                        <i class="fa fa-play-circle"></i>
                        Bản ghi ({{ $class->completed_recording_count }})
                    </a>
                    <a href="{{ route('ad.center.lhp.edit', $class->id) }}" class="class-action class-action-edit">
                        <i class="fa fa-pencil"></i>
                        Cập nhật
                    </a>

                    @if($class->can_cancel)
                        <form action="{{ route('ad.center.lhp.cancel', $class->id) }}" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn hủy lớp học này?')">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="class-action class-action-cancel">
                                <i class="fa fa-ban"></i>
                                Hủy lớp
                            </button>
                        </form>
                    @endif

                    <form action="{{ route('ad.center.lhp.destroy', $class->id) }}" method="POST" data-class-delete-form>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="class-action class-action-delete" title="Xóa lớp">
                            <i class="fa fa-trash"></i>
                            Xóa lớp
                        </button>
                    </form>
                </div>
            </div>

            <div id="class-sessions-{{ $class->id }}" class="class-sessions" hidden></div>
        </article>
    @empty
        <x-center.empty-state
            icon="fa-folder-open-o"
            title="Chưa có lớp học nào"
            description="Thử thay đổi từ khóa tìm kiếm hoặc điều kiện lọc, hoặc tạo lớp học mới."
            style="display: block;"
        />
    @endforelse
</div>

@include('center.partials.center_pagination', ['paginator' => $classes, 'itemLabel' => 'lớp học'])
