@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Ghi chú Mentor — ' . ($assignment->sv_hoten ?? $assignment->masv))
@section('content')

<style>
.mn-wrap{max-width:900px;margin:0 auto}
.mn-back{display:inline-flex;align-items:center;gap:4px;color:#6366f1;text-decoration:none;font-size:13px;font-weight:600;margin-bottom:16px}
.mn-back:hover{text-decoration:underline}
.mn-header{background:linear-gradient(135deg,#eef2ff,#e0e7ff);border-radius:16px;padding:24px;margin-bottom:24px}
.mn-header h3{margin:0;font-size:20px;font-weight:700;color:#1e293b}
.mn-header-meta{display:flex;flex-wrap:wrap;gap:16px;margin-top:8px;font-size:13px;color:#475569}
.mn-header-meta .label{font-weight:600;color:#334155}

.mn-section{margin-bottom:32px}
.mn-section-title{font-size:15px;font-weight:700;color:#334155;margin-bottom:12px;display:flex;align-items:center;gap:8px}
.mn-note-card{background:#fff;border:1px solid #e2e8f0;border-radius:10px;padding:14px 18px;margin-bottom:10px}
.mn-note-card .note-type{font-size:10px;font-weight:600;padding:2px 8px;border-radius:5px;text-transform:uppercase}
.mn-note-card .note-type-progress{background:#dcfce7;color:#16a34a}
.mn-note-card .note-type-feedback{background:#dbeafe;color:#2563eb}
.mn-note-card .note-type-goal{background:#fef3c7;color:#d97706}
.mn-note-card .note-type-note{background:#f1f5f9;color:#475569}
.mn-note-card .note-content{margin:8px 0 4px;font-size:13px;color:#334155;line-height:1.6}
.mn-note-card .note-footer{font-size:11px;color:#94a3b8}

.mn-msg{display:flex;gap:10px;margin-bottom:12px}
.mn-msg.mentor{flex-direction:row}
.mn-msg.student{flex-direction:row-reverse}
.mn-msg-bubble{max-width:70%;padding:10px 14px;border-radius:12px;font-size:13px;line-height:1.5}
.mn-msg.mentor .mn-msg-bubble{background:#ede9fe;color:#4c1d95;border-bottom-left-radius:4px}
.mn-msg.student .mn-msg-bubble{background:#dbeafe;color:#1e3a5f;border-bottom-right-radius:4px}
.mn-msg-time{font-size:10px;color:#94a3b8;margin-top:2px}

.mn-form{background:#f8fafc;border:1px solid #e2e8f0;border-radius:12px;padding:16px}
.mn-form label{font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;display:block}
.mn-form textarea,.mn-form select{width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;margin-bottom:8px}
.mn-form .form-row{display:flex;gap:10px;align-items:flex-end}
.mn-btn{padding:8px 16px;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;background:#6366f1;color:#fff}
.mn-btn:hover{background:#4f46e5}
</style>

<div class="mn-wrap">
    <a href="{{ route('ad.center.mentor.index') }}" class="mn-back"><i class="fa fa-arrow-left"></i> Quay lại danh sách</a>

    <div class="mn-header">
        <h3>📋 Theo dõi {{ $assignment->loai === 'mentor' ? 'Mentor' : 'Trợ giảng' }}</h3>
        <div class="mn-header-meta">
            <div><span class="label">Học viên:</span> {{ $assignment->sv_hoten }} ({{ $assignment->masv }})</div>
            <div><span class="label">Mentor:</span> {{ $assignment->mentor_email }}</div>
            @if($assignment->ten_lop)
            <div><span class="label">Lớp:</span> {{ $assignment->ma_lop }} — {{ $assignment->ten_lop }}</div>
            @endif
        </div>
    </div>

    @if(session('flash_message'))
    <div style="background:#dcfce7;color:#16a34a;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
        {{ session('flash_message') }}
    </div>
    @endif

    {{-- ═══ NOTES ═══ --}}
    <div class="mn-section">
        <div class="mn-section-title">📝 Ghi chú tiến độ</div>

        @forelse($notes as $note)
        <div class="mn-note-card">
            <span class="note-type note-type-{{ $note->loai }}">
                @switch($note->loai)
                    @case('progress') Tiến độ @break
                    @case('feedback') Phản hồi @break
                    @case('goal') Mục tiêu @break
                    @default Ghi chú
                @endswitch
            </span>
            <div class="note-content">{!! nl2br(e($note->noi_dung)) !!}</div>
            <div class="note-footer">
                {{ $note->created_by ?? 'System' }}
                · {{ $note->created_at ? \Carbon\Carbon::parse($note->created_at)->format('d/m/Y H:i') : '' }}
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">Chưa có ghi chú nào.</div>
        @endforelse

        {{-- Add note form --}}
        <form action="/admincp/center/mentor/{{ $assignment->id }}/notes/store" method="POST" class="mn-form" style="margin-top:16px">
            @csrf
            <label>Thêm ghi chú mới</label>
            <textarea name="noi_dung" rows="3" required placeholder="Nhận xét tiến độ, mục tiêu tuần này..."></textarea>
            <div class="form-row">
                <div style="flex:1">
                    <select name="loai">
                        <option value="note">📌 Ghi chú chung</option>
                        <option value="progress">📊 Tiến độ</option>
                        <option value="feedback">💬 Phản hồi</option>
                        <option value="goal">🎯 Mục tiêu</option>
                    </select>
                </div>
                <button type="submit" class="mn-btn"><i class="fa fa-plus"></i> Thêm</button>
            </div>
        </form>
    </div>

    {{-- ═══ MESSAGES ═══ --}}
    <div class="mn-section">
        <div class="mn-section-title">💬 Lịch sử tin nhắn</div>

        @forelse($messages as $msg)
        <div class="mn-msg {{ $msg->sender_type }}">
            <div>
                <div class="mn-msg-bubble">{{ $msg->noi_dung }}</div>
                <div class="mn-msg-time">
                    {{ $msg->sender_type === 'mentor' ? 'Mentor' : 'Học viên' }}
                    · {{ $msg->created_at ? \Carbon\Carbon::parse($msg->created_at)->format('d/m H:i') : '' }}
                </div>
            </div>
        </div>
        @empty
        <div style="text-align:center;padding:20px;color:#94a3b8;font-size:13px">Chưa có tin nhắn nào.</div>
        @endforelse
    </div>
</div>

@stop
