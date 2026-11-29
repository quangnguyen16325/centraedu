@extends('trungtam.center_gv_master')

@section('page_title', 'Đánh giá buổi học')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/teacher-classes.css') }}?v=20261021.1">
    <link rel="stylesheet" href="{{ asset('css/center-session-evaluations.css') }}">
    <link rel="stylesheet" href="{{ asset('css/teacher-session-evaluations.css') }}">
@endsection

@section('content')
    <div class="teacher-classes-page teacher-class-detail-page session-evaluation-teacher">
        <x-center.page-header
            title="Đánh giá buổi học"
            :description="$class->ten_lop"
            icon="fa-star-o"
            :action-url="route('center.gv.lophoc.detail', ['id' => $class->id])"
            action-label="Chi tiết lớp"
            action-icon="fa-arrow-left"
        />

        <details class="session-evaluation-guide">
            <summary><i class="fa fa-info-circle" aria-hidden="true"></i> Điều kiện và thời hạn đánh giá</summary>
            <p>Bạn có thể gửi hoặc sửa đánh giá trong 30 ngày sau khi buổi học kết thúc.</p>
            <p>Buổi trực tuyến phải được kết thúc trên hệ thống. Buổi đã hủy, đang diễn ra hoặc chưa tới giờ kết thúc không thể đánh giá.</p>
            <p>Danh sách chỉ hiển thị các buổi từ hôm nay trở về trước.</p>
        </details>

        @include('trungtam.danhgia.partials.feedback_messages')

        <x-center.filter-bar
            :action="route('center.gv.session_evaluations', ['classId' => $class->id])"
            id="teacher-session-evaluation-filter"
            title="Lọc buổi học"
            search-name=""
            class="@if($filterErrors->isNotEmpty()) has-date-range-error @endif"
            :reset-url="route('center.gv.session_evaluations', ['classId' => $class->id])"
        >
            <x-slot name="fields">
                <div class="center-filter-field">
                    <label class="center-filter-label" for="teacher-evaluation-date-from_visible">Từ ngày</label>
                    <x-center.form-date id="teacher-evaluation-date-from" name="date_from" :value="$filters['date_from'] ?? null" label="Từ ngày" />
                </div>
                <div class="center-filter-field">
                    <label class="center-filter-label" for="teacher-evaluation-date-to_visible">Đến ngày</label>
                    <x-center.form-date id="teacher-evaluation-date-to" name="date_to" :value="$filters['date_to'] ?? null" label="Đến ngày" />
                    <p id="teacher-evaluation-date-error" class="center-filter-error student-lesson-date-range-error" role="alert"
                        @if($filterErrors->isEmpty()) hidden @endif>{{ $filterErrors->first() }}</p>
                </div>
                <x-center.form-select
                    id="teacher-evaluation-mode"
                    name="learning_mode"
                    :options="$modeOptions"
                    :selected="$filters['learning_mode'] ?? ''"
                    placeholder="Tất cả hình thức"
                    label="Hình thức học"
                />
            </x-slot>
        </x-center.filter-bar>

        <div id="teacher-session-evaluation-results">
            <section class="session-evaluation-lessons" aria-labelledby="teacher-session-evaluation-title">
                <header class="session-evaluation-lessons__header">
                    <h2 id="teacher-session-evaluation-title"><i class="fa fa-calendar" aria-hidden="true"></i> Danh sách buổi học</h2>
                    <span>{{ $sessions->total() }} buổi học phù hợp</span>
                </header>

                @forelse($sessions as $lesson)
                    <article class="session-evaluation-card" id="session-{{ $lesson->key }}">
                        <header class="session-evaluation-heading">
                            <span class="student-lesson-date"><strong>{{ $lesson->day_label }}</strong><small>{{ $lesson->year_label }}</small></span>
                            <div>
                                <h2>{{ $lesson->title }}</h2>
                                <p class="session-evaluation-meta">
                                    <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $lesson->time_label }}</span>
                                    <span>{{ $lesson->mode_label }}</span>
                                </p>
                            </div>
                            @if($lesson->evaluation)
                                <span class="session-evaluation-status">Đã đánh giá · {{ $lesson->score }}/5</span>
                            @elseif($lesson->eligibility['allowed'])
                                <span class="session-evaluation-status">Có thể đánh giá</span>
                            @endif
                        </header>

                        @if($lesson->eligibility['allowed'])
                            <p class="session-evaluation-help">{{ $lesson->eligibility['message'] }}</p>
                        @else
                            <details class="student-lesson-availability">
                                <summary><i class="fa fa-info-circle" aria-hidden="true"></i> Chưa thể {{ $lesson->evaluation ? 'sửa' : 'gửi' }} đánh giá <span>· Xem lý do</span></summary>
                                <p class="session-evaluation-help">{{ $lesson->eligibility['message'] }}</p>
                            </details>
                        @endif

                        @if($lesson->eligibility['allowed'])
                            <details @if(old('session_id') === $lesson->key) open @endif>
                                <summary class="student-lesson-action"><i class="fa fa-pencil-square-o" aria-hidden="true"></i> {{ $lesson->evaluation ? 'Xem / sửa đánh giá' : 'Viết đánh giá' }}</summary>
                                <form method="POST" action="{{ route('center.gv.session_evaluations.submit', ['classId' => $class->id, 'sessionId' => $lesson->id, 'mode' => $lesson->learning_mode]) }}" class="session-evaluation-form">
                                    @csrf
                                    <input type="hidden" name="session_id" value="{{ $lesson->key }}">
                                    <div class="student-lesson-score">
                                        <x-center.form-select
                                            :id="'teacher-score-' . $lesson->key"
                                            name="diem_so"
                                            :options="$scoreOptions"
                                            :selected="old('session_id') === $lesson->key ? old('diem_so') : (string) $lesson->score"
                                            label="Mức đánh giá *"
                                            placeholder="Chọn điểm đánh giá"
                                            :required="true"
                                        />
                                    </div>
                                    <div class="student-lesson-fields">
                                        <div class="student-lesson-field">
                                            <label for="teacher-comment-{{ $lesson->key }}">Nhận xét <small>(không bắt buộc · tối đa {{ $commentMaxLength }} ký tự)</small></label>
                                            <textarea id="teacher-comment-{{ $lesson->key }}" name="nhan_xet" rows="2" maxlength="{{ $commentMaxLength }}" placeholder="Nhận xét về tình hình buổi học...">{{ old('session_id') === $lesson->key ? old('nhan_xet') : ($lesson->evaluation->nhan_xet ?? '') }}</textarea>
                                        </div>
                                        <div class="student-lesson-field">
                                            <label for="teacher-suggestion-{{ $lesson->key }}">Góp ý cải thiện <small>(không bắt buộc · tối đa {{ $suggestionMaxLength }} ký tự)</small></label>
                                            <textarea id="teacher-suggestion-{{ $lesson->key }}" name="gop_y" rows="2" maxlength="{{ $suggestionMaxLength }}" placeholder="Đề xuất hỗ trợ hoặc cải thiện...">{{ old('session_id') === $lesson->key ? old('gop_y') : ($lesson->evaluation->gop_y ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <button type="submit" class="session-evaluation-button"><i class="fa fa-check" aria-hidden="true"></i> {{ $lesson->evaluation ? 'Lưu thay đổi' : 'Gửi đánh giá' }}</button>
                                </form>
                            </details>
                        @elseif($lesson->evaluation)
                            <div class="session-evaluation-text">@include('trungtam.danhgia.partials.feedback_content', ['text' => $lesson->evaluation->nhan_xet ?? ''])</div>
                            @if($lesson->evaluation->gop_y)
                                <div class="session-evaluation-text"><strong>Góp ý:</strong> @include('trungtam.danhgia.partials.feedback_content', ['text' => $lesson->evaluation->gop_y])</div>
                            @endif
                        @endif
                    </article>
                @empty
                    <x-center.empty-state title="Không có buổi học phù hợp" description="Thử thay đổi khoảng ngày, hình thức học hoặc đặt lại bộ lọc." icon="fa-calendar-o" style="display:block" />
                @endforelse
            </section>

            @if($sessions->hasPages())
                <x-center.pagination :paginator="$sessions" :query="request()->except('page')" item-label="buổi học" />
            @endif
        </div>
    </div>
@endsection

@section('scripts')
    <script src="{{ asset('js/center-teacher-session-evaluations.js') }}"></script>
@endsection
