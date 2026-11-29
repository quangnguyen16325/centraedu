@extends(config('app.is_center') ? 'trungtam.center_sv_master' : 'sv.svMaster')
@section('title', 'Mentor & Trợ giảng')
@section('content')

<style>
.mtr-container{max-width:800px;margin:0 auto;padding:24px 16px}
.mtr-header{display:flex;align-items:center;gap:12px;margin-bottom:24px}
.mtr-header i{font-size:28px;color:var(--primary, #6366f1)}
.mtr-header h2{margin:0;font-size:22px;font-weight:700;color:#1e293b}

.mtr-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:24px;margin-bottom:20px;transition:all .2s}
.mtr-card:hover{border-color:#c7d2fe;box-shadow:0 4px 16px rgba(99,102,241,.08)}
.mtr-card-top{display:flex;align-items:center;gap:14px;margin-bottom:16px}
.mtr-avatar{width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#6366f1,#818cf8);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:20px;color:#fff;font-weight:700}
.mtr-card-info h4{margin:0;font-size:16px;font-weight:700;color:#1e293b}
.mtr-card-info .mtr-sub{font-size:12px;color:#64748b}
.mtr-badge{font-size:10px;padding:3px 8px;border-radius:6px;font-weight:600;background:#ede9fe;color:#7c3aed;margin-left:8px}
.mtr-badge-ta{background:#dbeafe;color:#2563eb}
.mtr-unread{display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;border-radius:50%;background:#ef4444;color:#fff;font-size:10px;font-weight:700;margin-left:6px}

.mtr-notes{margin-top:12px;padding-top:12px;border-top:1px solid #f1f5f9}
.mtr-notes-title{font-size:12px;font-weight:600;color:#475569;margin-bottom:8px}
.mtr-note{background:#f8fafc;border-radius:8px;padding:10px 14px;margin-bottom:6px}
.mtr-note .note-type{font-size:9px;font-weight:600;padding:2px 6px;border-radius:4px}
.mtr-note .note-type-feedback{background:#dbeafe;color:#2563eb}
.mtr-note .note-type-goal{background:#fef3c7;color:#d97706}
.mtr-note .note-content{font-size:13px;color:#334155;margin-top:4px;line-height:1.5}
.mtr-note .note-date{font-size:10px;color:#94a3b8;margin-top:2px}

.mtr-msg-form{margin-top:16px;padding-top:16px;border-top:1px solid #f1f5f9}
.mtr-msg-form .form-label{font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;display:block}
.mtr-msg-row{display:flex;gap:8px}
.mtr-msg-row input{flex:1;padding:10px 14px;border:1px solid #e2e8f0;border-radius:10px;font-size:13px}
.mtr-msg-row button{padding:10px 20px;border:none;border-radius:10px;background:var(--primary,#6366f1);color:#fff;font-weight:600;font-size:13px;cursor:pointer;white-space:nowrap}
.mtr-msg-row button:hover{background:#4f46e5}

.mtr-empty{text-align:center;padding:48px 20px;color:#94a3b8}
.mtr-empty i{font-size:48px;display:block;margin-bottom:12px;opacity:.3}
</style>

<div class="mtr-container">
    <div class="mtr-header">
        <i class="fa fa-users"></i>
        <h2>Mentor & Trợ giảng</h2>
    </div>

    @if(session('flash_message'))
    <div style="background:#dcfce7;color:#16a34a;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
        {{ session('flash_message') }}
    </div>
    @endif

    @forelse($assignments as $a)
    <div class="mtr-card">
        <div class="mtr-card-top">
            <div class="mtr-avatar">
                {{ strtoupper(substr($a->mentor_email, 0, 1)) }}
            </div>
            <div class="mtr-card-info">
                <h4>
                    {{ $a->mentor_email }}
                    <span class="mtr-badge {{ $a->loai === 'tro_giang' ? 'mtr-badge-ta' : '' }}">
                        {{ $a->loai === 'mentor' ? 'Mentor' : 'Trợ giảng' }}
                    </span>
                    @if($a->unread_count > 0)
                    <span class="mtr-unread">{{ $a->unread_count }}</span>
                    @endif
                </h4>
                <div class="mtr-sub">
                    @if($a->ten_lop)
                        Lớp: {{ $a->ma_lop }} — {{ $a->ten_lop }}
                    @else
                        Theo dõi toàn bộ
                    @endif
                    · Từ {{ $a->assigned_at ? \Carbon\Carbon::parse($a->assigned_at)->format('d/m/Y') : '' }}
                </div>
            </div>
        </div>

        {{-- Notes shared with student --}}
        @if($a->notes->count() > 0)
        <div class="mtr-notes">
            <div class="mtr-notes-title">📝 Nhận xét & Mục tiêu gần đây</div>
            @foreach($a->notes as $note)
            <div class="mtr-note">
                <span class="note-type note-type-{{ $note->loai }}">
                    {{ $note->loai === 'feedback' ? '💬 Phản hồi' : '🎯 Mục tiêu' }}
                </span>
                <div class="note-content">{!! nl2br(e($note->noi_dung)) !!}</div>
                <div class="note-date">{{ $note->created_at ? \Carbon\Carbon::parse($note->created_at)->format('d/m/Y H:i') : '' }}</div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- Quick message --}}
        <div class="mtr-msg-form">
            <span class="form-label">Gửi tin nhắn cho {{ $a->loai === 'mentor' ? 'Mentor' : 'Trợ giảng' }}</span>
            <form method="POST" action="{{ $hvBase }}/mentor/message" class="mtr-msg-row">
                @csrf
                <input type="hidden" name="assignment_id" value="{{ $a->id }}">
                <input type="text" name="noi_dung" required placeholder="Nhập tin nhắn..." maxlength="1000">
                <button type="submit">Gửi</button>
            </form>
        </div>
    </div>
    @empty
    <div class="mtr-empty">
        <i class="fa fa-users"></i>
        <p style="font-size:16px;font-weight:600;color:#475569">Chưa có Mentor/Trợ giảng</p>
        <p style="font-size:13px">Hệ thống sẽ phân công Mentor cho bạn khi bạn tham gia lớp học.</p>
    </div>
    @endforelse
</div>

@stop
