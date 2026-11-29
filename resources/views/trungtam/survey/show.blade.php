@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Chi tiết khảo sát')
@section('content')
<link rel="stylesheet" href="{{ asset('css/center-management-responsive.css') }}">
<style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
    :root {--sky: var(--primary-color, #1E3A8A);--sky-light: var(--primary-light, #3B82F6);--sky-bg: rgba(var(--primary-rgb, 30, 58, 138), 0.05);--border: #e2e8f0;--text: #1e293b;--muted: #64748b;--white: #fff;--success: #10b981;--warning: #f59e0b;--danger: #ef4444;--shadow: 0 2px 8px rgba(0,0,0,.08);}
    * { font-family: 'Inter', sans-serif; box-sizing: border-box; }
    .sv-topbar {background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));padding: 14px 24px;display: flex; align-items: center; justify-content: space-between;position: relative; top: auto; z-index: 1; box-shadow: 0 4px 14px rgba(var(--primary-rgb, 30, 58, 138), .2);}
    .sv-topbar h2 { color: #fff; margin: 0; font-size: 18px; font-weight: 700; }
    .sv-back { color: rgba(255,255,255,.85); text-decoration: none; font-size: 13px; display: flex; align-items: center; gap: 6px; }
    .sv-back:hover { color: #fff; text-decoration: none; }
    .sv-wrap { max-width: 920px; margin: 28px auto; padding: 0 16px 60px; }
    .sv-card { background: var(--white); border-radius: 14px; box-shadow: var(--shadow); margin-bottom: 18px; overflow: hidden; }
    .sv-card-head {background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));color: #fff; padding: 16px 24px; display: flex; align-items: center; justify-content: space-between;}
    .sv-card-head h4 { margin: 0; font-size: 15px; font-weight: 700; }
    .sv-card-body { padding: 20px 24px; }
    .meta-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 14px; }
    .meta-item label { font-size: 11px; color: var(--muted); text-transform: uppercase; font-weight: 600; letter-spacing: .5px; display: block; margin-bottom: 4px; }
    .meta-item .val { font-size: 14px; font-weight: 600; color: var(--text); }
    .q-list { list-style: none; padding: 0; margin: 0; }
    .q-item { border: 1px solid var(--border); border-left: 4px solid #cbd5e1; border-radius: 10px; padding: 14px 16px; margin-bottom: 10px; background: #fafafa; }
    .q-item:hover { border-left-color: #94a3b8; background: #f8fafc; }
    .q-num { font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; }
    .q-text { font-size: 14px; font-weight: 600; color: var(--text); margin: 4px 0 6px; }
    .q-type-badge { font-size: 11px; background: #e0f2fe; color: #0369a1; padding: 3px 8px; border-radius: 6px; font-weight: 700; text-transform: uppercase; }
    .q-required-badge { font-size: 11px; background: #fff7ed; color: #c2410c; padding: 3px 8px; border-radius: 6px; font-weight: 700; margin-left: 6px; }
    .q-opt-list { list-style: none; padding: 0; margin: 8px 0 0 0; display: flex; flex-wrap: wrap; gap: 6px; }
    .q-opt-list li { background: #e2e8f0; border-radius: 6px; padding: 3px 10px; font-size: 12px; color: var(--text); }
    .flash-ok { background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px; font-size: 13px; }
    .empty-q { text-align: center; padding: 40px; color: var(--muted); }
    .type-map-label { font-size: 11px; }
</style>
<link rel="stylesheet" href="{{ asset('css/center-survey.css') }}">

<div class="sv-wrap center-management-responsive survey-page survey-detail-page">
    <x-center.page-header title="Chi tiết khảo sát" description="Xem thông tin, câu hỏi và phản hồi của khảo sát." icon="fa-clipboard">
        <x-slot:actions>
            <a href="/admincp/center/khao-sat" class="center-page-header-btn"><i class="fa fa-arrow-left" aria-hidden="true"></i><span>Danh sách</span></a>
            <a href="/admincp/center/khao-sat/{{ $survey->id }}/sua" class="center-page-header-btn"><i class="fa fa-pencil" aria-hidden="true"></i><span>Chỉnh sửa</span></a>
            <form action="/admincp/center/khao-sat/{{ $survey->id }}/xoa" method="POST" class="survey-delete-form" data-survey-name="{{ $survey->ten }}">
                @csrf
                <button type="submit" class="center-page-header-btn" aria-label="Xóa khảo sát" title="Xóa khảo sát">
                    <i class="fa fa-trash" aria-hidden="true"></i><span>Xóa</span>
                </button>
            </form>
        </x-slot:actions>
    </x-center.page-header>
    <x-center.stat-cards :items="[
        ['count' => $survey->so_cau, 'label' => 'Câu hỏi', 'icon' => 'fa-list-ul', 'type' => 'primary'],
        ['count' => $responses['total_responses'] ?? 0, 'label' => 'Phản hồi', 'icon' => 'fa-comments', 'type' => 'warning'],
    ]" />

    <div class="sv-card">
        <div class="sv-card-head">
            <h4><i class="fa fa-info-circle" style="color: var(--primary-color, #1E3A8A);"></i> Thông tin khảo sát</h4>
            <div>
                <span class="{{ $survey->trang_thai_badge_class }}">● {{ $survey->trang_thai_label }}</span>
            </div>
        </div>
        <div class="sv-card-body">
            <div style="margin-bottom:14px">
                <div style="font-size:20px;font-weight:700;color:var(--text);margin-bottom:6px">{{ $survey->ten }}</div>
                @if($survey->mo_ta)

                <div style="font-size:13px;color:var(--muted);line-height:1.6">{{ $survey->mo_ta }}</div>

                @endif

            </div>
            <div class="meta-grid">
                <div class="meta-item">
                    <label>Chương trình</label>
                    <div class="val">{{ $survey->ten_ct ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <label>Ngày bắt đầu</label>
                    <div class="val">{{ $survey->ngay_bat_dau_formatted }}</div>
                </div>
                <div class="meta-item">
                    <label>Ngày kết thúc</label>
                    <div class="val">{{ $survey->ngay_ket_thuc_formatted }}</div>
                </div>
                <div class="meta-item">
                    <label>Người tạo</label>
                    <div class="val" style="font-size:12px">{{ $survey->created_by ?? '—' }}</div>
                </div>
                <div class="meta-item">
                    <label>Ngày tạo</label>
                    <div class="val">{{ $survey->created_at_formatted }}</div>
                </div>
                <div class="meta-item">
                    <label>Cập nhật</label>
                    <div class="val">{{ $survey->updated_at_formatted }}</div>
                </div>
                <div class="meta-item">
                    <label>Định dạng form</label>
                    <div class="val">{{ $survey->form_style_label ?? 'Google Form Style' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="sv-card">
        <div class="sv-card-head">
            <h4><i class="fa fa-list-ul" style="color: var(--primary-color, #1E3A8A);"></i> Câu hỏi ({{ count($questions) }})</h4>
        </div>
        <div class="sv-card-body">

            @if(count($questions) == 0)

            <div class="empty-q">
                <i class="fa fa-question-circle" style="font-size:36px;color:#7dd3fc;display:block;margin-bottom:10px"></i>
                Chưa có câu hỏi nào
            </div>

            @else

            <ul class="q-list">

                @foreach($questions as $idx => $q)

                <li class="q-item">
                    <div class="q-num">Câu {{ $idx + 1 }}</div>
                    <div class="q-text">{{ $q->noi_dung }}</div>
                    <div>

                        <span class="q-type-badge">{{ $q->type_label }}</span>

                        @if($q->required)

                        <span class="q-required-badge">* Bắt buộc</span>

                        @endif

                    </div>

                    @if(!empty($q->options_parsed))

                    <ul class="q-opt-list">

                        @foreach($q->options_parsed as $opt)
                        <li>{{ $opt }}</li>
                        @endforeach

                    </ul>
                    @endif

                    <div style="margin-top:10px;padding-top:10px;border-top:1px dashed var(--border)">
                        <div style="font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;margin-bottom:6px">Thống kê phản hồi</div>

                        @if(!empty($responses['by_question'][$q->id]))

                            @foreach($responses['by_question'][$q->id] as $ans)
                            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px">
                                <div style="font-size:12px;flex:1;color:var(--text)">{{ $ans['answer'] ?: '(Để trống)' }}</div>
                                <div style="font-size:12px;font-weight:700;color:#475569">{{ $ans['count'] }}</div>

                                @if($responses['total_responses'] > 0)
                                <div style="width:100px;background:#e2e8f0;border-radius:4px;height:6px;overflow:hidden">
                                    <div style="width:{{ $ans['percentage'] }}%;background:#94a3b8;height:100%"></div>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        @else
                            <div style="font-size:12px;color:#94a3b8;font-style:italic">Chưa có phản hồi nào cho câu hỏi này</div>
                        @endif
                    </div>
                </li>
                @endforeach
            </ul>
            @endif
        </div>
    </div>

</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'surveyDeleteModal',
    'title' => 'Xác nhận xóa khảo sát',
    'message' => 'Hành động này không thể hoàn tác.',
    'icon' => 'fa-trash',
    'type' => 'danger',
    'cancelId' => 'surveyDeleteCancel',
    'confirmId' => 'surveyDeleteConfirm',
    'confirmText' => 'Xóa khảo sát',
])
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const deleteForm = document.querySelector('.survey-delete-form');
            const deleteModal = document.getElementById('surveyDeleteModal');
            const deleteCancel = document.getElementById('surveyDeleteCancel');
            const deleteConfirm = document.getElementById('surveyDeleteConfirm');

            const closeDeleteModal = () => {
                deleteModal?.classList.remove('is-visible');
                deleteModal?.setAttribute('aria-hidden', 'true');
            };

            deleteForm?.addEventListener('submit', (event) => {
                event.preventDefault();
                deleteModal?.classList.add('is-visible');
                deleteModal?.setAttribute('aria-hidden', 'false');
                deleteConfirm?.focus();
            });
            deleteCancel?.addEventListener('click', closeDeleteModal);
            deleteConfirm?.addEventListener('click', () => deleteForm?.submit());
            deleteModal?.addEventListener('click', (event) => {
                if (event.target === deleteModal) {
                    closeDeleteModal();
                }
            });
        });
    </script>
@endsection
