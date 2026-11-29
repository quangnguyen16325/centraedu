@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('title', 'Quản lý Mentor / Trợ giảng')
@section('content')

<style>
.mt-wrap{max-width:1100px;margin:0 auto}
.mt-header{display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-wrap:wrap;gap:12px}
.mt-header h3{margin:0;font-size:20px;font-weight:700;color:#1e293b}
.mt-stats{display:flex;gap:12px}
.mt-stat{background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;padding:8px 16px;font-size:12px;color:#64748b}
.mt-stat b{color:#1e293b;font-size:15px}

.mt-toolbar{display:flex;gap:10px;align-items:center;margin-bottom:16px;flex-wrap:wrap}
.mt-toolbar input,.mt-toolbar select{padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px;background:#fff}
.mt-toolbar input{min-width:200px}
.mt-btn{padding:8px 16px;border:none;border-radius:8px;font-size:13px;font-weight:600;cursor:pointer;transition:all .15s;display:inline-flex;align-items:center;gap:4px}
.mt-btn-primary{background:#6366f1;color:#fff}
.mt-btn-primary:hover{background:#4f46e5}
.mt-btn-sm{padding:5px 10px;font-size:11px;border-radius:6px}
.mt-btn-success{background:#22c55e;color:#fff}
.mt-btn-warning{background:#f59e0b;color:#fff}
.mt-btn-danger{background:#ef4444;color:#fff}
.mt-btn-ghost{background:transparent;border:1px solid #e2e8f0;color:#475569}
.mt-btn-ghost:hover{border-color:#6366f1;color:#6366f1}

.mt-table{width:100%;border-collapse:separate;border-spacing:0;border:1px solid #e2e8f0;border-radius:12px;overflow:hidden}
.mt-table th{background:#f1f5f9;padding:10px 14px;font-size:12px;font-weight:600;color:#475569;text-align:left;border-bottom:1px solid #e2e8f0}
.mt-table td{padding:10px 14px;font-size:13px;color:#334155;border-bottom:1px solid #f1f5f9}
.mt-table tr:last-child td{border-bottom:none}
.mt-table tr:hover td{background:#fafbff}
.mt-badge{font-size:10px;padding:3px 8px;border-radius:6px;font-weight:600}
.mt-badge-active{background:#dcfce7;color:#16a34a}
.mt-badge-paused{background:#fef9c3;color:#a16207}
.mt-badge-completed{background:#e0e7ff;color:#4338ca}
.mt-badge-mentor{background:#ede9fe;color:#7c3aed}
.mt-badge-ta{background:#dbeafe;color:#2563eb}

/* Modal */
.mt-modal-overlay{display:none;position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,.5);z-index:1000;align-items:center;justify-content:center}
.mt-modal-overlay.show{display:flex}
.mt-modal{background:#fff;border-radius:16px;padding:24px;max-width:500px;width:95%;box-shadow:0 20px 60px rgba(0,0,0,.2)}
.mt-modal h4{margin:0 0 16px;font-size:18px;font-weight:700;color:#1e293b}
.mt-modal label{display:block;font-size:12px;font-weight:600;color:#475569;margin-bottom:4px;margin-top:12px}
.mt-modal input,.mt-modal select,.mt-modal textarea{width:100%;padding:8px 12px;border:1px solid #e2e8f0;border-radius:8px;font-size:13px}
.mt-modal-actions{display:flex;gap:8px;justify-content:flex-end;margin-top:20px}
</style>

<div class="mt-wrap">
    <div class="mt-header">
        <h3>👥 Mentor / Trợ giảng</h3>
        <div class="mt-stats">
            <div class="mt-stat">
                <b>{{ $assignments->total() }}</b> phân công
            </div>
            <button class="mt-btn mt-btn-primary" onclick="document.getElementById('assignModal').classList.add('show')">
                <i class="fa fa-plus"></i> Phân công mới
            </button>
        </div>
    </div>

    {{-- Toolbar --}}
    <form method="GET" class="mt-toolbar">
        <input type="text" name="q" placeholder="Tìm MSSV, email mentor..." value="{{ $search ?? '' }}">
        <select name="loai" onchange="this.form.submit()">
            <option value="">-- Tất cả loại --</option>
            <option value="mentor" {{ ($loai ?? '') === 'mentor' ? 'selected' : '' }}>Mentor</option>
            <option value="tro_giang" {{ ($loai ?? '') === 'tro_giang' ? 'selected' : '' }}>Trợ giảng</option>
        </select>
        <button type="submit" class="mt-btn mt-btn-ghost"><i class="fa fa-search"></i> Lọc</button>
    </form>

    @if(session('flash_message'))
    <div style="background:#dcfce7;color:#16a34a;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
        {{ session('flash_message') }}
    </div>
    @endif
    @if(session('flash_error'))
    <div style="background:#fee2e2;color:#dc2626;padding:10px 16px;border-radius:8px;margin-bottom:16px;font-size:13px">
        {{ session('flash_error') }}
    </div>
    @endif

    {{-- Table --}}
    <table class="mt-table">
        <thead>
            <tr>
                <th>Học viên</th>
                <th>Mentor / Trợ giảng</th>
                <th>Lớp</th>
                <th>Loại</th>
                <th>Trạng thái</th>
                <th>Ngày phân công</th>
                <th style="width:140px">Thao tác</th>
            </tr>
        </thead>
        <tbody>
        @forelse($assignments as $a)
            <tr>
                <td>
                    <div style="font-weight:600">{{ $a->masv }}</div>
                    <div style="font-size:11px;color:#64748b">{{ $a->sv_hoten ?? '' }}</div>
                </td>
                <td>{{ $a->mentor_email }}</td>
                <td>
                    @if($a->ten_lop)
                        <span style="font-size:11px">{{ $a->ma_lop }}</span><br>
                        <span style="font-size:12px;color:#475569">{{ $a->ten_lop }}</span>
                    @else
                        <span style="color:#94a3b8;font-size:12px">— Toàn bộ —</span>
                    @endif
                </td>
                <td>
                    <span class="mt-badge {{ $a->loai === 'mentor' ? 'mt-badge-mentor' : 'mt-badge-ta' }}">
                        {{ $a->loai === 'mentor' ? 'Mentor' : 'Trợ giảng' }}
                    </span>
                </td>
                <td>
                    <span class="mt-badge
                        {{ $a->trang_thai === 'active' ? 'mt-badge-active' : '' }}
                        {{ $a->trang_thai === 'paused' ? 'mt-badge-paused' : '' }}
                        {{ $a->trang_thai === 'completed' ? 'mt-badge-completed' : '' }}
                    ">
                        {{ $a->trang_thai === 'active' ? 'Đang HĐ' : ($a->trang_thai === 'paused' ? 'Tạm dừng' : 'Hoàn thành') }}
                    </span>
                </td>
                <td style="font-size:12px;color:#64748b">
                    {{ $a->assigned_at ? \Carbon\Carbon::parse($a->assigned_at)->format('d/m/Y') : '—' }}
                </td>
                <td>
                    <div style="display:flex;gap:4px;flex-wrap:wrap">
                        <a href="{{ route('ad.center.mentor.notes', $a->id) }}" class="mt-btn mt-btn-sm mt-btn-ghost" title="Ghi chú">
                            📝
                        </a>
                        @if($a->trang_thai === 'active')
                        <form method="POST" action="/admincp/center/mentor/{{ $a->id }}/status" style="display:inline">
                            @csrf
                            <input type="hidden" name="trang_thai" value="paused">
                            <button class="mt-btn mt-btn-sm mt-btn-warning" title="Tạm dừng">⏸</button>
                        </form>
                        @elseif($a->trang_thai === 'paused')
                        <form method="POST" action="/admincp/center/mentor/{{ $a->id }}/status" style="display:inline">
                            @csrf
                            <input type="hidden" name="trang_thai" value="active">
                            <button class="mt-btn mt-btn-sm mt-btn-success" title="Kích hoạt">▶</button>
                        </form>
                        @endif
                        <form method="POST" action="/admincp/center/mentor/{{ $a->id }}/delete" style="display:inline" onsubmit="return confirm('Xóa phân công này?')">
                            @csrf
                            <button class="mt-btn mt-btn-sm mt-btn-danger" title="Xóa">🗑</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" style="text-align:center;padding:30px;color:#94a3b8">Chưa có phân công nào.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div style="margin-top:16px">{{ $assignments->appends(request()->query())->links() }}</div>
</div>

{{-- ═══ ASSIGN MODAL ═══ --}}
<div class="mt-modal-overlay" id="assignModal">
    <div class="mt-modal">
        <h4>➕ Phân công Mentor / Trợ giảng</h4>
        <form method="POST" action="/admincp/center/mentor/assign">
            @csrf
            <label>Mã sinh viên (MSSV)</label>
            <input type="text" name="masv" required placeholder="VD: 20IT001">

            <label>Mentor / Trợ giảng (Email)</label>
            <select name="mentor_email" required>
                <option value="">-- Chọn giảng viên --</option>
                @foreach($teachers as $t)
                <option value="{{ $t->email }}">{{ trim($t->hodem . ' ' . $t->ten) }} ({{ $t->email }})</option>
                @endforeach
            </select>

            <label>Lớp học phần <span style="font-weight:400;color:#94a3b8">(để trống = toàn bộ)</span></label>
            <select name="center_lhp_id">
                <option value="">— Áp dụng toàn bộ —</option>
                @foreach($classes as $c)
                <option value="{{ $c->id }}">{{ $c->ma_lop }} — {{ $c->ten_lop }}</option>
                @endforeach
            </select>

            <label>Loại</label>
            <select name="loai" required>
                <option value="mentor">Mentor (theo dõi 1-1)</option>
                <option value="tro_giang">Trợ giảng</option>
            </select>

            <div class="mt-modal-actions">
                <button type="button" class="mt-btn mt-btn-ghost" onclick="document.getElementById('assignModal').classList.remove('show')">Hủy</button>
                <button type="submit" class="mt-btn mt-btn-primary">Phân công</button>
            </div>
        </form>
    </div>
</div>

@stop
