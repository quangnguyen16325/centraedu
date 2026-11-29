@extends('center.frontend_master')
@section('title', 'Hồ sơ — ' . $lead->ho_ten)
@section('content')
@php
    $centerBase = config('app.is_center') ? '' : '/center';
    $memberSince = \Carbon\Carbon::parse($lead->created_at)->format('d/m/Y');
    $activeTab = $tab ?? 'learning';
@endphp

{{-- ═══ PROFILE HEADER ═══ --}}
<div style="background:linear-gradient(135deg,var(--primary),var(--primary-dark));padding:40px 0 0;position:relative;overflow:hidden">
    <div style="position:absolute;top:0;left:0;right:0;bottom:0;background:url('data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><circle cx=%2280%22 cy=%2220%22 r=%2240%22 fill=%22rgba(255,255,255,0.05)%22/><circle cx=%2220%22 cy=%2270%22 r=%2260%22 fill=%22rgba(255,255,255,0.03)%22/></svg>')"></div>
    <div class="container-ud" style="position:relative">
        <div style="display:flex;align-items:flex-end;gap:20px;padding-bottom:24px">
            {{-- Avatar --}}
            <div style="width:88px;height:88px;border-radius:50%;background:rgba(255,255,255,.2);backdrop-filter:blur(10px);display:flex;align-items:center;justify-content:center;font-size:36px;font-weight:800;color:#fff;border:3px solid rgba(255,255,255,.4);flex-shrink:0;overflow:hidden">
                @if($lead->avatar_url)
                <img src="{{ $lead->avatar_url }}" style="width:100%;height:100%;object-fit:cover">
                @else
                {{ strtoupper(mb_substr($lead->ho_ten, 0, 1)) }}
                @endif
            </div>
            <div style="flex:1;min-width:0;color:#fff;padding-bottom:4px">
                <h1 style="font-size:26px;font-weight:800;margin:0 0 4px;line-height:1.2">{{ $lead->ho_ten }}</h1>
                <div style="display:flex;flex-wrap:wrap;gap:16px;font-size:13px;opacity:.85">
                    <span><i class="fa-solid fa-envelope" style="margin-right:4px"></i>{{ $lead->email }}</span>
                    @if($lead->phone)<span><i class="fa-solid fa-phone" style="margin-right:4px"></i>{{ $lead->phone }}</span>@endif
                    <span><i class="fa-solid fa-calendar" style="margin-right:4px"></i>Tham gia từ {{ $memberSince }}</span>
                </div>
            </div>
            {{-- Quick stats --}}
            <div style="display:flex;gap:12px;flex-shrink:0;padding-bottom:4px">
                <div style="background:rgba(255,255,255,.15);backdrop-filter:blur(10px);border-radius:12px;padding:12px 20px;text-align:center;border:1px solid rgba(255,255,255,.2)">
                    <div style="font-size:22px;font-weight:800;color:#fff">{{ count($enrolledCourses) }}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,.7)">Khóa học</div>
                </div>
                <div style="background:rgba(255,255,255,.15);backdrop-filter:blur(10px);border-radius:12px;padding:12px 20px;text-align:center;border:1px solid rgba(255,255,255,.2)">
                    <div style="font-size:22px;font-weight:800;color:#fff">{{ count($certificates) }}</div>
                    <div style="font-size:11px;color:rgba(255,255,255,.7)">Chứng chỉ</div>
                </div>
            </div>
        </div>

        {{-- Tabs --}}
        <div style="display:flex;gap:0;border-bottom:2px solid rgba(255,255,255,.15)">
            <a href="{{ $centerBase }}/ho-so?tab=learning" style="padding:12px 24px;font-size:14px;font-weight:600;color:{{ $activeTab==='learning' ? '#fff' : 'rgba(255,255,255,.6)' }};border-bottom:2px solid {{ $activeTab==='learning' ? '#fff' : 'transparent' }};margin-bottom:-2px;transition:.2s;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-book-open"></i> Học tập
                @if(count($enrolledCourses))<span style="background:rgba(255,255,255,.2);padding:1px 8px;border-radius:10px;font-size:11px">{{ count($enrolledCourses) }}</span>@endif
            </a>
            <a href="{{ $centerBase }}/don-hang" style="padding:12px 24px;font-size:14px;font-weight:600;color:rgba(255,255,255,.6);transition:.2s;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-receipt"></i> Đơn hàng
                @if(count($orders))<span style="background:rgba(255,255,255,.2);padding:1px 8px;border-radius:10px;font-size:11px">{{ count($orders) }}</span>@endif
                <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:9px;opacity:.5"></i>
            </a>
            <a href="{{ $centerBase }}/ho-so?tab=profile" style="padding:12px 24px;font-size:14px;font-weight:600;color:{{ $activeTab==='profile' ? '#fff' : 'rgba(255,255,255,.6)' }};border-bottom:2px solid {{ $activeTab==='profile' ? '#fff' : 'transparent' }};margin-bottom:-2px;transition:.2s;display:flex;align-items:center;gap:6px">
                <i class="fa-solid fa-user-pen"></i> Hồ sơ
            </a>
        </div>
    </div>
</div>

{{-- ═══ CONTENT AREA ═══ --}}
<div class="container-ud" style="padding-top:32px;padding-bottom:56px;max-width:960px">

    {{-- Flash --}}
    @if(session('flash_message'))
    <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:10px;padding:12px 18px;margin-bottom:24px;font-size:13px;color:#065f46;display:flex;align-items:center;gap:8px">
        <i class="fa-solid fa-check-circle" style="color:#22c55e"></i> {{ session('flash_message') }}
    </div>
    @endif

    {{-- ★ CONTEXTUAL BANNERS based on lead status --}}
    @if($lead->converted_to_masv ?? false)
    {{-- ═══ STATE 1: Converted Student → Green CTA to Portal ═══ --}}
    @php $hvBase = config('app.is_center') ? '/hoc-vien' : '/sv/center'; @endphp
    <div style="background:linear-gradient(135deg,#059669 0%,#047857 100%);border-radius:var(--radius);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;color:#fff">
        <div style="display:flex;align-items:center;gap:14px;min-width:0">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-graduation-cap" style="font-size:22px"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:16px;margin-bottom:2px">Bạn là Học viên chính thức! 🎉</div>
                <div style="font-size:13px;opacity:.85">Mã HV: <strong>{{ $lead->converted_to_masv }}</strong> — Truy cập portal để xem bài giảng VOD, buổi học Live, và bài tập</div>
            </div>
        </div>
        <a href="{{ $hvBase }}" style="display:inline-flex;align-items:center;gap:6px;padding:10px 24px;background:#fff;color:#059669;font-weight:700;font-size:14px;border-radius:var(--radius-sm);transition:.2s;flex-shrink:0;text-decoration:none" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(0,0,0,.2)'" onmouseout="this.style.transform='';this.style.boxShadow='none'">
            <i class="fa-solid fa-arrow-right-to-bracket"></i> Vào Portal học tập
        </a>
    </div>

    @elseif($hasConfirmedOrderNotConverted ?? false)
    {{-- ═══ STATE 2: Has confirmed order but not yet converted (edge case — conversion failed?) ═══ --}}
    <div style="background:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);border-radius:var(--radius);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;color:#fff">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="fa-solid fa-hourglass-half" style="font-size:22px"></i>
        </div>
        <div style="flex:1;min-width:200px">
            <div style="font-weight:700;font-size:16px;margin-bottom:2px">Đơn hàng đã được xác nhận ✅</div>
            <div style="font-size:13px;opacity:.85">Tài khoản học viên của bạn đang được kích hoạt. Vui lòng đăng nhập lại để truy cập portal học tập.</div>
        </div>
        <a href="{{ $centerBase }}/dang-xuat" style="display:inline-flex;align-items:center;gap:6px;padding:10px 20px;background:rgba(255,255,255,.2);color:#fff;font-weight:600;font-size:13px;border-radius:var(--radius-sm);transition:.2s;flex-shrink:0;text-decoration:none;border:1px solid rgba(255,255,255,.3)" onmouseover="this.style.background='rgba(255,255,255,.3)'" onmouseout="this.style.background='rgba(255,255,255,.2)'">
            <i class="fa-solid fa-rotate-right"></i> Đăng nhập lại
        </a>
    </div>

    @elseif($hasPendingPaidOrders ?? false)
    {{-- ═══ STATE 3: Has pending orders — waiting for confirmation ═══ --}}
    <div style="background:linear-gradient(135deg,#3b82f6 0%,#1d4ed8 100%);border-radius:var(--radius);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;gap:14px;flex-wrap:wrap;color:#fff">
        <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
            <i class="fa-solid fa-clock" style="font-size:22px"></i>
        </div>
        <div style="flex:1;min-width:200px">
            <div style="font-weight:700;font-size:16px;margin-bottom:2px">Đơn hàng đang chờ xử lý ⏳</div>
            <div style="font-size:13px;opacity:.85">Chúng tôi đang xác nhận thanh toán. Bạn sẽ nhận email thông báo và được cấp tài khoản học viên ngay khi hoàn tất.</div>
        </div>
    </div>

    @elseif(count($enrolledCourses) === 0)
    {{-- ═══ STATE 4: No purchases — encourage browsing ═══ --}}
    <div style="background:linear-gradient(135deg,var(--primary) 0%,var(--primary-dark) 100%);border-radius:var(--radius);padding:20px 24px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between;gap:16px;flex-wrap:wrap;color:#fff">
        <div style="display:flex;align-items:center;gap:14px;min-width:0">
            <div style="width:48px;height:48px;border-radius:12px;background:rgba(255,255,255,.2);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                <i class="fa-solid fa-sparkles" style="font-size:22px"></i>
            </div>
            <div>
                <div style="font-weight:700;font-size:16px;margin-bottom:2px">Chào mừng bạn! 👋</div>
                <div style="font-size:13px;opacity:.85">Khám phá các khóa học và bắt đầu hành trình học tập ngay hôm nay. Sau khi đăng ký, bạn sẽ được cấp tài khoản học viên chính thức.</div>
            </div>
        </div>
        <a href="{{ $centerBase }}/khoa-hoc" style="display:inline-flex;align-items:center;gap:6px;padding:10px 24px;background:#fff;color:var(--primary);font-weight:700;font-size:14px;border-radius:var(--radius-sm);transition:.2s;flex-shrink:0;text-decoration:none" onmouseover="this.style.transform='translateY(-1px)';this.style.boxShadow='0 4px 12px rgba(0,0,0,.2)'" onmouseout="this.style.transform='';this.style.boxShadow='none'">
            <i class="fa-solid fa-search"></i> Xem khóa học
        </a>
    </div>
    @endif

    {{-- ═══ TAB: LEARNING ═══ --}}
    @if($activeTab === 'learning')

        @if(count($enrolledCourses) > 0)
        {{-- Enrolled courses --}}
        <div style="margin-bottom:32px">
            <h2 style="font-size:20px;font-weight:800;margin:0 0 20px;display:flex;align-items:center;gap:8px">
                <i class="fa-solid fa-graduation-cap" style="color:var(--primary)"></i> Khóa học của tôi
            </h2>
            <div style="display:grid;gap:16px">
                @foreach($enrolledCourses as $ec)
                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;display:flex;transition:var(--transition)" onmouseover="this.style.boxShadow='var(--shadow-lg)';this.style.transform='translateY(-2px)'" onmouseout="this.style.boxShadow='none';this.style.transform=''">
                    {{-- Thumbnail --}}
                    <div style="width:200px;flex-shrink:0;background:linear-gradient(135deg,var(--primary)10,var(--primary)25);display:flex;align-items:center;justify-content:center;overflow:hidden">
                        @if($ec->thumbnail_url)
                        <img src="{{ $ec->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                        <i class="fa-solid fa-book" style="font-size:32px;color:var(--primary-light);opacity:.4"></i>
                        @endif
                    </div>
                    {{-- Info --}}
                    <div style="flex:1;padding:20px;display:flex;flex-direction:column;justify-content:center;min-width:0">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                            <span style="padding:3px 10px;border-radius:6px;font-size:11px;font-weight:700;{{ $ec->access_type === 'free' ? 'background:#ecfdf5;color:#059669' : 'background:#dbeafe;color:#1d4ed8' }}">
                                {{ $ec->access_type === 'free' ? '🎁 Miễn phí' : '💎 Đã mua' }}
                            </span>
                            @if($ec->program_name)
                            <span style="font-size:11px;color:var(--text-light)">{{ $ec->program_name }}</span>
                            @endif
                        </div>
                        <h3 style="font-size:16px;font-weight:700;margin:0 0 8px;line-height:1.3">
                            <a href="{{ $centerBase }}/khoa-hoc/{{ $ec->id }}" style="color:var(--text)">{{ $ec->ten }}</a>
                        </h3>
                        <div style="display:flex;align-items:center;gap:16px;font-size:12px;color:var(--text-muted)">
                            <span><i class="fa-solid fa-chalkboard" style="color:var(--primary-light);margin-right:3px"></i>{{ $ec->class_count }} lớp</span>
                            <span><i class="fa-solid fa-clock" style="color:var(--primary-light);margin-right:3px"></i>Đăng ký {{ \Carbon\Carbon::parse($ec->granted_at)->diffForHumans() }}</span>
                        </div>
                    </div>
                    {{-- CTA --}}
                    <div style="display:flex;align-items:center;padding:20px;flex-shrink:0">
                        <a href="{{ $centerBase }}/khoa-hoc/{{ $ec->id }}" class="btn-solid" style="font-size:13px;padding:10px 20px;border-radius:var(--radius-sm);white-space:nowrap">
                            <i class="fa-solid fa-play"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        @else
        {{-- Empty state --}}
        <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius-lg);padding:56px 24px;text-align:center;margin-bottom:32px">
            <div style="width:80px;height:80px;margin:0 auto 20px;background:linear-gradient(135deg,var(--primary)15,var(--primary)30);border-radius:50%;display:flex;align-items:center;justify-content:center">
                <i class="fa-solid fa-rocket" style="font-size:32px;color:var(--primary)"></i>
            </div>
            <h2 style="font-size:22px;font-weight:800;margin:0 0 8px">Bắt đầu hành trình học tập!</h2>
            <p style="font-size:14px;color:var(--text-muted);max-width:400px;margin:0 auto 24px;line-height:1.7">
                Khám phá hàng trăm khóa học chất lượng từ các giảng viên hàng đầu. Đăng ký ngay để nâng cao kỹ năng!
            </p>
            <div style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap">
                <a href="{{ $centerBase }}/khoa-hoc" class="btn-solid" style="padding:12px 28px;font-size:14px;border-radius:var(--radius-sm)">
                    <i class="fa-solid fa-search"></i> Tìm khóa học
                </a>
                <a href="{{ $centerBase }}/khoa-hoc-mien-phi" class="btn-ghost" style="padding:12px 28px;font-size:14px;border-radius:var(--radius-sm)">
                    <i class="fa-solid fa-gift"></i> Khóa miễn phí
                </a>
            </div>
        </div>
        @endif

        {{-- Suggested courses --}}
        @if(count($suggestedCourses) > 0)
        <div>
            <h2 style="font-size:18px;font-weight:700;margin:0 0 16px;display:flex;align-items:center;gap:8px">
                <i class="fa-solid fa-lightbulb" style="color:var(--accent)"></i> Có thể bạn quan tâm
            </h2>
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
                @foreach($suggestedCourses as $sc)
                <a href="{{ $centerBase }}/khoa-hoc/{{ $sc->id }}" style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;transition:var(--transition);text-decoration:none;color:inherit" onmouseover="this.style.boxShadow='var(--shadow-lg)';this.style.transform='translateY(-3px)'" onmouseout="this.style.boxShadow='none';this.style.transform=''">
                    <div style="aspect-ratio:16/9;background:linear-gradient(135deg,var(--primary)08,var(--primary)18);display:flex;align-items:center;justify-content:center;overflow:hidden">
                        @if($sc->thumbnail_url)
                        <img src="{{ $sc->thumbnail_url }}" style="width:100%;height:100%;object-fit:cover">
                        @else
                        <i class="fa-solid fa-book" style="font-size:24px;color:var(--primary-light);opacity:.4"></i>
                        @endif
                    </div>
                    <div style="padding:12px 14px">
                        <div style="font-size:13px;font-weight:700;line-height:1.4;margin-bottom:4px;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden">{{ $sc->ten }}</div>
                        @if($sc->program_name)<div style="font-size:11px;color:var(--text-light);margin-bottom:6px">{{ $sc->program_name }}</div>@endif
                        <div style="font-size:14px;font-weight:800;color:var(--primary)">{{ ($sc->hoc_phi ?? 0) > 0 ? number_format($sc->hoc_phi).'₫' : 'Miễn phí' }}</div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
        @endif


    {{-- ═══ TAB: PROFILE ═══ --}}
    @elseif($activeTab === 'profile')

        <div style="display:grid;grid-template-columns:1fr 380px;gap:28px">
            {{-- Profile form --}}
            <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:28px">
                <h2 style="font-size:18px;font-weight:700;margin:0 0 24px;display:flex;align-items:center;gap:8px">
                    <i class="fa-solid fa-user-pen" style="color:var(--primary)"></i> Thông tin cá nhân
                </h2>
                <form method="POST" action="{{ $centerBase }}/ho-so" enctype="multipart/form-data">
                    @csrf
                    @if($errors->any())
                    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:8px;padding:12px 16px;margin-bottom:20px;font-size:13px;color:#991b1b">
                        @foreach($errors->all() as $e)<div>• {{ $e }}</div>@endforeach
                    </div>
                    @endif
                    {{-- Avatar upload --}}
                    <div style="display:flex;align-items:center;gap:20px;margin-bottom:24px;padding-bottom:24px;border-bottom:1px solid var(--border)">
                        <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--primary)15,var(--primary)30);display:flex;align-items:center;justify-content:center;flex-shrink:0;overflow:hidden;border:2px solid var(--border)" id="avatarPreview">
                            @if($lead->avatar_url)
                            <img src="{{ $lead->avatar_url }}" style="width:100%;height:100%;object-fit:cover" id="avatarImg">
                            @else
                            <span style="font-size:28px;font-weight:800;color:var(--primary)">{{ strtoupper(mb_substr($lead->ho_ten, 0, 1)) }}</span>
                            @endif
                        </div>
                        <div style="flex:1">
                            <label style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:13px;font-weight:500;cursor:pointer;transition:.2s;color:var(--text)" onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text)'">
                                <i class="fa-solid fa-camera"></i> Đổi ảnh đại diện
                                <input type="file" name="avatar" id="inputAvatar" accept="image/jpeg,image/png,image/webp" style="display:none">
                            </label>
                            <span id="avatarFileName" style="font-size:12px;color:var(--text-light);margin-left:8px"></span>
                            <div style="font-size:11px;color:var(--text-light);margin-top:4px" id="avatarHelpText">JPG, PNG, WEBP. Tối đa 2MB</div>
                            <input type="hidden" name="avatar_base64" id="avatar_base64_hidden">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Họ và tên <span style="color:#ef4444">*</span></label>
                            <input type="text" name="ho_ten" value="{{ old('ho_ten', $lead->ho_ten) }}" required
                                   style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;transition:.2s;font-family:inherit"
                                   onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                                   onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Số điện thoại</label>
                            <input type="text" name="phone" value="{{ old('phone', $lead->phone) }}"
                                   style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;transition:.2s;font-family:inherit"
                                   onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                                   onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                        </div>
                    </div>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px">
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Ngày sinh</label>
                            <input type="date" name="ngay_sinh" value="{{ old('ngay_sinh', $lead->ngay_sinh) }}"
                                   style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;transition:.2s;font-family:inherit"
                                   onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                                   onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                        </div>
                        <div>
                            <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Giới tính</label>
                            <select name="gioi_tinh" style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;font-family:inherit;background:#fff">
                                <option value="0" {{ (old('gioi_tinh', $lead->gioi_tinh ?? 0)) == 0 ? 'selected' : '' }}>Nam</option>
                                <option value="1" {{ (old('gioi_tinh', $lead->gioi_tinh ?? 0)) == 1 ? 'selected' : '' }}>Nữ</option>
                            </select>
                        </div>
                    </div>
                    <div style="margin-bottom:16px">
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Địa chỉ</label>
                        <textarea name="dia_chi" rows="2" style="width:100%;border:1px solid var(--border);border-radius:var(--radius-sm);padding:10px 14px;font-size:14px;outline:none;resize:vertical;font-family:inherit;transition:.2s"
                                  onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                                  onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">{{ old('dia_chi', $lead->dia_chi) }}</textarea>
                    </div>
                    <div style="margin-bottom:16px">
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Mật khẩu hiện tại <span style="font-weight:400;color:var(--text-light)">(cần nhập nếu đổi mật khẩu)</span></label>
                        <input type="password" name="current_password" autocomplete="current-password"
                               style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;transition:.2s;font-family:inherit"
                               onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                               onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                    </div>
                    <div style="margin-bottom:24px">
                        <label style="display:block;font-size:13px;font-weight:600;margin-bottom:6px;color:var(--text)">Mật khẩu mới <span style="font-weight:400;color:var(--text-light)">(tối thiểu 8 ký tự, để trống nếu không đổi)</span></label>
                        <input type="password" name="password" autocomplete="new-password"
                               style="width:100%;height:44px;border:1px solid var(--border);border-radius:var(--radius-sm);padding:0 14px;font-size:14px;outline:none;transition:.2s;font-family:inherit"
                               onfocus="this.style.borderColor='var(--primary)';this.style.boxShadow='0 0 0 3px rgba(59,89,152,.1)'"
                               onblur="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                    </div>
                    <button type="submit" id="btn-submit-profile" class="btn-solid" style="width:100%;justify-content:center;padding:12px;font-size:14px;border-radius:var(--radius-sm)">
                        <i class="fa-solid fa-save"></i> Lưu thay đổi
                    </button>
                </form>
            </div>

            {{-- Sidebar --}}
            <div>
                {{-- Account info --}}
                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:16px">
                    <h3 style="font-size:14px;font-weight:700;margin:0 0 16px"><i class="fa-solid fa-shield-halved" style="color:var(--primary);margin-right:6px"></i>Tài khoản</h3>
                    <div style="font-size:13px;line-height:2.2;color:var(--text-muted)">
                        <div><strong style="color:var(--text)">Email:</strong> {{ $lead->email }}</div>
                        <div><strong style="color:var(--text)">Trạng thái:</strong>
                            @if($lead->email_verified_at)
                            <span style="color:#059669;font-weight:600">✅ Đã xác minh</span>
                            @else
                            <span style="color:#d97706;font-weight:600">⏳ Chưa xác minh</span>
                            @endif
                        </div>
                        <div><strong style="color:var(--text)">Đăng nhập cuối:</strong> {{ $lead->last_login_at ? \Carbon\Carbon::parse($lead->last_login_at)->diffForHumans() : 'Hôm nay' }}</div>
                        @if($lead->converted_to_masv)
                        <div><strong style="color:var(--text)">Mã học viên:</strong> <span style="font-weight:700;color:var(--primary)">{{ $lead->converted_to_masv }}</span></div>
                        @endif
                    </div>
                </div>

                {{-- Certificates --}}
                @if(count($certificates) > 0)
                <div style="background:#fff;border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:16px">
                    <h3 style="font-size:14px;font-weight:700;margin:0 0 12px"><i class="fa-solid fa-certificate" style="color:var(--accent);margin-right:6px"></i>Chứng chỉ</h3>
                    @foreach($certificates as $cert)
                    <div style="display:flex;align-items:center;gap:10px;padding:8px 0;{{ !$loop->last ? 'border-bottom:1px solid #f3f4f6' : '' }};font-size:13px">
                        <i class="fa-solid fa-award" style="color:var(--accent)"></i>
                        <span style="flex:1;font-weight:500">{{ $cert->khoa_hoc_ten ?? 'Chứng chỉ' }} — {{ $cert->cert_no ?? '' }}</span>
                    </div>
                    @endforeach
                </div>
                @endif

                {{-- Danger zone --}}
                <div style="background:#fff;border:1px solid #fecaca;border-radius:var(--radius);padding:20px">
                    <h3 style="font-size:13px;font-weight:700;color:#991b1b;margin:0 0 8px"><i class="fa-solid fa-triangle-exclamation" style="margin-right:4px"></i>Nguy hiểm</h3>
                    <p style="font-size:12px;color:var(--text-muted);margin:0 0 12px">Đăng xuất khỏi tất cả thiết bị.</p>
                    <a href="{{ $centerBase }}/dang-xuat" style="display:inline-flex;align-items:center;gap:6px;padding:8px 16px;border:1px solid #fecaca;border-radius:var(--radius-sm);font-size:12px;font-weight:600;color:#dc2626;transition:.2s;background:#fff" onmouseover="this.style.background='#fef2f2'" onmouseout="this.style.background='#fff'">
                        <i class="fa-solid fa-right-from-bracket"></i> Đăng xuất
                    </a>
                </div>
            </div>
        </div>

    @endif
</div>

@section('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:1fr 380px"] { grid-template-columns:1fr !important; }
    div[style*="grid-template-columns:repeat(4"] { grid-template-columns:repeat(2,1fr) !important; }
    div[style*="width:200px"] { width:100px !important; }
}
@media(max-width:480px) {
    div[style*="grid-template-columns:repeat(2"] { grid-template-columns:1fr !important; }
}
/* Modal styles for cropper */
#crop-avatar-modal { position:fixed;top:0;left:0;right:0;bottom:0;background:rgba(0,0,0,0.8);z-index:9999;display:none;align-items:center;justify-content:center;padding:20px; }
#crop-avatar-modal.is-visible { display:flex; }
</style>
@endsection

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    let inputAvatar = document.getElementById('inputAvatar');
    let avatarBase64Input = document.getElementById('avatar_base64_hidden');
    let avatarPreview = document.getElementById('avatarPreview');
    let avatarFileName = document.getElementById('avatarFileName');
    let btnSubmit = document.getElementById('btn-submit-profile');

    // Create modal element dynamically
    let modalHtml = `
    <div id="crop-avatar-modal">
        <div style="width:min(100%,520px);background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,0,0,.22)">
            <div style="background:var(--primary);color:#fff;padding:16px 20px;display:flex;justify-content:space-between;align-items:center">
                <h4 style="margin:0;font-size:15px;font-weight:700;color:#fff"><i class="fa fa-crop"></i> Cắt ảnh Avatar</h4>
                <button type="button" id="btn-cancel-crop-x" style="background:none;border:none;color:#fff;font-size:20px;cursor:pointer;line-height:1">&times;</button>
            </div>
            <div style="padding:20px;text-align:center">
                <div style="max-height:360px;overflow:hidden;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0">
                    <img id="image-to-crop" style="max-width:100%;display:block">
                </div>
            </div>
            <div style="padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px">
                <button type="button" id="btn-cancel-crop" class="btn-outline" style="padding:8px 16px">Hủy bỏ</button>
                <button type="button" id="btn-save-crop" class="btn-solid" style="padding:8px 16px"><i class="fa fa-check"></i> Phân tích & Lưu</button>
            </div>
        </div>
    </div>`;
    document.body.insertAdjacentHTML('beforeend', modalHtml);

    let cropModal = document.getElementById('crop-avatar-modal');
    let imageToCrop = document.getElementById('image-to-crop');
    let btnSaveCrop = document.getElementById('btn-save-crop');
    let cropper = null;

    function closeCropModal() {
        cropModal.classList.remove('is-visible');

        if (cropper) { cropper.destroy(); cropper = null; }
        
        inputAvatar.value = '';
    }

    document.getElementById('btn-cancel-crop').onclick = closeCropModal;
    document.getElementById('btn-cancel-crop-x').onclick = closeCropModal;

    if (inputAvatar) {
        inputAvatar.addEventListener('change', function (e) {
            let files = e.target.files;
            
            if (files && files.length > 0) {
                let reader = new FileReader();
                reader.onload = function (evt) {
                    imageToCrop.src = evt.target.result;
                    cropModal.classList.add('is-visible');

                    if (cropper) cropper.destroy();
                    
                    cropper = new Cropper(imageToCrop, { aspectRatio: 1, viewMode: 1, responsive: true });
                };
                reader.readAsDataURL(files[0]);
                avatarFileName.textContent = files[0].name;
            }
        });
    }

    if (btnSaveCrop) {
        btnSaveCrop.addEventListener('click', function () {
            if (!cropper) return;
            
            let canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
            let base64data = canvas.toDataURL('image/jpeg');

            avatarBase64Input.value = base64data;
            avatarPreview.innerHTML = '<img src="'+base64data+'" style="width:100%;height:100%;object-fit:cover">';
            
            if (btnSubmit) btnSubmit.disabled = false;
            
            closeCropModal();
        });
    }
});
</script>
@endsection
@stop
