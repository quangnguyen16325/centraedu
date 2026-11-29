@extends('center.frontend_master')
@section('title', $course->ten . ' — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#C43730'),
    ];
    $isFree = (($course->hoc_phi ?? 0) == 0) || (($course->access_type ?? '') === 'free');
    $inCart = $inCart ?? in_array($course->id, session('center_cart', []));
    $isLoggedIn = session('center_lead_id') ? true : false;
    $isGuest = !$isLoggedIn;
    $hasOwnedCourse = (bool) data_get($ownedCourseAction ?? [], 'has_owned', false);
    $courseWorkspaceUrl = data_get($ownedCourseAction ?? [], 'workspace_url');
    $ownedCourseStatus = data_get($ownedCourseAction ?? [], 'status');
    $ownedCourseMessage = data_get($ownedCourseAction ?? [], 'message');
    $demoUrl = $demoLesson->content_url ?? $demoLesson->media_url ?? $demoLesson->url ?? $demoLesson->file_path ?? null;
    $demoTitle = $demoLesson->title ?? $demoLesson->tieu_de ?? ($demoGroup ? $demoGroup->title : 'Buổi 1');
@endphp

<style>
    .course-program-scroll {
        max-height: 430px;
        overflow-y: auto;
        padding-right: 6px;
        margin-bottom: 12px;
        overscroll-behavior: contain;
        scrollbar-width: thin;
        scrollbar-color: var(--primary-light) #eef2f7;
    }

    .course-program-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .course-program-scroll::-webkit-scrollbar-track {
        background: #eef2f7;
        border-radius: 999px;
    }

    .course-program-scroll::-webkit-scrollbar-thumb {
        background: var(--primary-light);
        border-radius: 999px;
    }

    .course-demo-sticky {
        position: sticky;
        top: 80px;
        z-index: 20;
    }

    #courseDemoDisplay.course-demo-interactive {
        aspect-ratio: auto !important;
        height: clamp(460px, 65vh, 720px);
        max-height: none !important;
        align-items: stretch !important;
    }

    #courseDemoDisplay:fullscreen {
        width: 100vw !important;
        height: 100vh !important;
        max-height: none !important;
        aspect-ratio: auto !important;
        align-items: stretch !important;
    }

    .course-interactive-frame {
        width: 100%;
        height: 100%;
        min-height: 0;
        display: flex;
        flex-direction: column;
        background: #0f172a;
    }

    .course-interactive-toolbar {
        padding: 10px 16px;
        background: #111827;
        color: #cbd5e1;
        font-size: 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        flex-shrink: 0;
        border-bottom: 1px solid rgba(255, 255, 255, .08);
    }

    .course-interactive-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .course-interactive-actions a,
    .course-interactive-actions button {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 36px;
        padding: 8px 12px;
        border: 0;
        border-radius: 8px;
        color: #fff;
        background: #10b981;
        font: inherit;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
    }

    .course-interactive-actions button {
        background: #2563eb;
    }

    .course-interactive-frame iframe {
        width: 100%;
        min-height: 0;
        border: 0;
        background: #fff;
        flex: 1;
    }

    @media (max-width: 767px) {
        .course-program-scroll {
            max-height: 360px;
            padding-right: 4px;
        }

        .course-demo-sticky {
            position: static;
        }
    }
</style>

{{-- ═══ HERO ═══ --}}
<section style="background:linear-gradient(135deg, {{ $cp['primary'] }}ee, {{ $cp['primary_dark'] }});padding:48px 24px;color:#fff;position:relative;overflow:hidden">
    <div style="position:absolute;top:-60px;right:-60px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
    <div class="container-ud" style="position:relative;z-index:1">
        <a href="{{ $centerBase }}/khoa-hoc" style="color:rgba(255,255,255,.65);font-size:13px;display:inline-flex;align-items:center;gap:6px;margin-bottom:14px;transition:var(--transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.65)'"><i class="fa-solid fa-arrow-left"></i> Tất cả khóa học</a>
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:16px">
            <div>
                <h1 style="font-size:28px;font-weight:800;margin-bottom:8px;letter-spacing:-0.3px">{{ $course->ten }}</h1>
                @if($course->program_name)
                <p style="opacity:.75;font-size:14px"><i class="fa-solid fa-bookmark" style="margin-right:4px"></i> Chương trình: <a href="{{ $centerBase }}/chuong-trinh/{{ $course->program_id ?? '' }}?from_course={{ $course->id }}" style="color:#fff;text-decoration:underline;font-weight:500">{{ $course->program_name }}</a></p>
                @endif
            </div>
            <span class="badge" style="background:rgba(255,255,255,.15);color:#fff;font-size:13px;padding:8px 16px;border-radius:var(--radius-sm);backdrop-filter:blur(4px)">{{ $course->trang_thai=='active'||$course->trang_thai=='dang_dien_ra'?'🟢 Đang diễn ra':($course->trang_thai=='draft'||$course->trang_thai=='sap_mo'?'🟡 Sắp mở':'⚪ Kết thúc') }}</span>
        </div>
    </div>
</section>

<section class="section-ud" style="padding-top:32px">
    <div class="container-ud" style="display:grid;grid-template-columns:1fr 360px;gap:32px">
        {{-- ═══ LEFT: Course info ═══ --}}
        <div>
            {{-- Info cards --}}
            <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-bottom:36px">
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;text-align:center">
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px">Học phí</div>
                    <div style="font-size:24px;font-weight:800;color:var(--primary)">{{ $isFree ? 'Miễn phí' : ($course->hoc_phi ? number_format($course->hoc_phi).'₫' : 'Liên hệ') }}</div>
                </div>
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;text-align:center">
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px">Thời gian</div>
                    <div style="font-size:14px;font-weight:600">{{ $course->ngay_bat_dau ? \Carbon\Carbon::parse($course->ngay_bat_dau)->format('d/m/Y') : '?' }} → {{ $course->ngay_ket_thuc ? \Carbon\Carbon::parse($course->ngay_ket_thuc)->format('d/m/Y') : '?' }}</div>
                </div>
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;text-align:center">
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px">Tổng học viên</div>
                    <div style="font-size:24px;font-weight:800;color:#10b981">{{ $course->total_students }}</div>
                </div>
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:22px;text-align:center">
                    <div style="font-size:13px;color:var(--text-muted);margin-bottom:6px">Sĩ số tối đa</div>
                    <div style="font-size:24px;font-weight:800">{{ ($course->so_luong_toi_da ?? null) ?: '∞' }}</div>
                    @if(($course->so_luong_toi_da ?? 0) > 0 && ($course->total_students ?? 0) > 0)
                    <div style="margin-top:8px;height:6px;background:#e2e8f0;border-radius:3px;overflow:hidden">
                        <div style="height:100%;width:{{ min(100, round(($course->total_students ?? 0) / ($course->so_luong_toi_da ?: 1) * 100)) }}%;background:linear-gradient(90deg,var(--primary),var(--primary-light));border-radius:3px;transition:.5s"></div>
                    </div>
                    <div style="font-size:11px;color:var(--text-light);margin-top:4px">{{ round(($course->total_students ?? 0) / ($course->so_luong_toi_da ?: 1) * 100) }}% đã đăng ký</div>
                    @endif
                </div>
            </div>

            @if($demoGroup)
            <div class="course-demo-sticky" style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;margin-bottom:32px;box-shadow:var(--shadow)">
                <div id="courseDemoDisplay" @if($demoLesson) data-title="{{ $demoTitle }}" data-url="{{ $demoUrl }}" data-type="{{ $demoLesson->content_type ?? 'video' }}" data-body="{{ $demoLesson->content_body ?? $demoLesson->description ?? $demoLesson->mo_ta ?? '' }}" data-source-id="{{ $demoLesson->source_id ?? $demoLesson->baigiang_id ?? '' }}" @endif style="width:100%;aspect-ratio:16/9;max-height:400px;background:#111827;display:flex;align-items:center;justify-content:center;position:relative;color:#fff">
                    @if(!$demoUrl)
                        <div style="text-align:center;padding:32px">
                            <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
                                <i class="fa-solid fa-play" style="font-size:26px;margin-left:4px"></i>
                            </div>
                            <div style="font-size:16px;font-weight:700;color:#fff;margin-bottom:6px">{{ $demoTitle }}</div>
                            <div style="font-size:13px;color:rgba(255,255,255,.72)">Nội dung demo của buổi đầu tiên</div>
                        </div>
                    @endif
                </div>
            </div>
            @endif

            {{-- ═══ CHƯƠNG TRÌNH & NỘI DUNG ═══ --}}
            @php
                $programList = $programs ?? collect();
                $previewSessionIndex = 0;
            @endphp

            @if($programList->count() > 0)
                <h2 style="font-size:22px;font-weight:700;margin-bottom:18px">
                    <i class="fa-solid fa-cubes-stacked" style="color:var(--primary);margin-right:6px"></i>
                    Chương trình trong khóa học
                    <span style="font-size:14px;font-weight:500;color:var(--text-muted);margin-left:6px">({{ $programList->count() }})</span>
                </h2>

                <div class="course-program-scroll">
                @foreach($programList as $pIdx => $prog)
                @php
                    $pCurriculum = $prog->curriculum ?? collect();
                    $isPreviewProgram = (int) $prog->id === (int) ($previewProgramId ?? 0);
                    $isOnlyProgram = $programList->count() === 1 || $isPreviewProgram || (!$previewProgramId && $pIdx === 0);
                    $panelId = 'prog-panel-' . $prog->id;
                @endphp
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);margin-bottom:16px;overflow:hidden;transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary-light)'" onmouseout="this.style.borderColor='var(--border)'">
                    {{-- Program header --}}
                    <div onclick="toggleProgramPanel('{{ $panelId }}', this)"
                         style="padding:20px 24px;cursor:pointer;display:flex;align-items:center;gap:16px;background:linear-gradient(135deg,{{ $cp['primary'] }}05,{{ $cp['primary'] }}10);transition:background .15s"
                         onmouseover="this.style.background='linear-gradient(135deg,{{ $cp['primary'] }}08,{{ $cp['primary'] }}15)'"
                         onmouseout="this.style.background='linear-gradient(135deg,{{ $cp['primary'] }}05,{{ $cp['primary'] }}10)'">
                        <div style="width:44px;height:44px;border-radius:12px;background:var(--primary);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                            <i class="fa-solid fa-bookmark" style="color:#fff;font-size:16px"></i>
                        </div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:16px;font-weight:700;color:var(--text);margin-bottom:4px">{{ $prog->ten }}</div>
                            <div style="display:flex;gap:14px;font-size:12px;color:var(--text-muted);flex-wrap:wrap">
                                <span><i class="fa-solid fa-book" style="margin-right:3px;color:var(--primary-light)"></i> {{ $prog->course_count ?? 0 }} khóa</span>
                                <span><i class="fa-solid fa-users" style="margin-right:3px;color:var(--primary-light)"></i> {{ $prog->student_count ?? 0 }} học viên</span>
                                @if($pCurriculum->count() > 0)
                                <span><i class="fa-solid fa-layer-group" style="margin-right:3px;color:var(--primary-light)"></i> {{ $pCurriculum->count() }} bài giảng</span>
                                @endif
                            </div>
                        </div>
                        <div style="display:flex;align-items:center;gap:10px">
                            <i class="fa-solid fa-chevron-down prog-chev" style="font-size:11px;color:var(--text-light);transition:.2s;{{ $isOnlyProgram ? 'transform:rotate(180deg)' : '' }}"></i>
                        </div>
                    </div>

                    {{-- Curriculum content (expanded by default if single program) --}}
                    <div id="{{ $panelId }}" class="program-panel-content" style="{{ $isOnlyProgram ? '' : 'display:none' }}">
                        @if($prog->mota)
                        <div style="padding:14px 24px;font-size:13px;color:var(--text-muted);line-height:1.7;border-bottom:1px solid var(--border);background:#fafbfc">
                            {{ \Illuminate\Support\Str::limit($prog->mota, 250) }}
                        </div>
                        @endif

                        @if($pCurriculum->count() > 0)
                            <div style="border-top:1px solid var(--border)">
                                <div style="padding:10px 24px;background:#f8fafc;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid var(--border)">
                                    <span style="font-size:12px;color:var(--text-muted);font-weight:600"><i class="fa-solid fa-book-open" style="margin-right:4px"></i> Nội dung bài học</span>
                                    @if($isFree)
                                    <span style="font-size:11px;color:#059669;font-weight:600"><i class="fa-solid fa-unlock" style="margin-right:3px"></i> Miễn phí toàn bộ</span>
                                    @endif
                                </div>
                                @foreach($pCurriculum as $li => $lesson)
                                @php
                                    $lNum = $li + 1;
                                    $lessonItems = $lesson->previewLessons;
                                    $isUnlocked = !empty($lesson->cho_phep_xem_truoc) || $lessonItems->isNotEmpty();
                                    $playItem = $lessonItems->first() ?: $lesson;
                                    $playTitle = $lesson->display_title ?? $lesson->title ?? $lesson->tieu_de ?? "Bài $lNum";
                                    $playSubtitle = $playItem->title ?? $playItem->tieu_de ?? $playTitle;
                                    $playUrl = $playItem->content_url ?? $playItem->media_url ?? $playItem->url ?? $playItem->file_path ?? '';
                                    $playType = $playItem->content_type ?? 'video';
                                    $playBody = $playItem->content_body ?? $playItem->description ?? $playItem->mo_ta ?? '';
                                    $playSourceId = $playItem->source_id ?? $playItem->baigiang_id ?? '';
                                    $typeIcon = match($lesson->content_type ?? 'video') {
                                        'video' => 'fa-play-circle', 'pdf','document' => 'fa-file-pdf',
                                        'quiz' => 'fa-question-circle', 'assignment' => 'fa-pencil',
                                        'scorm' => 'fa-cube', default => 'fa-play-circle',
                                    };
                                    $canToggle = $lessonItems->isNotEmpty();
                                    $sessionClasses = trim(($isUnlocked && !$canToggle ? 'course-demo-select ' : '') . ($isUnlocked && $canToggle ? 'course-session-toggle' : ''));
                                @endphp
                                <div class="{{ $sessionClasses }}" data-title="{{ $playTitle }}" data-subtitle="{{ $playSubtitle }}" data-url="{{ $playUrl }}" data-type="{{ $playType }}" data-body="{{ $playBody }}" data-source-id="{{ $playSourceId }}" style="display:flex;align-items:center;gap:12px;padding:12px 24px;border-bottom:1px solid #f1f5f9;transition:background .15s;{{ !$isUnlocked ? 'opacity:.5;' : '' }}{{ $isUnlocked ? 'cursor:pointer;' : '' }}" {{ $isUnlocked ? 'onmouseover=this.style.background="#f8fafc" onmouseout=this.style.background=""' : '' }}>
                                    <div style="width:32px;height:32px;border-radius:50%;background:{{ $isUnlocked ? 'var(--primary)' : '#e5e7eb' }};color:{{ $isUnlocked ? '#fff' : '#9ca3af' }};display:flex;align-items:center;justify-content:center;font-size:12px;font-weight:700;flex-shrink:0">{{ $lNum }}</div>
                                    <div style="flex:1;min-width:0">
                                        <div style="font-size:13px;font-weight:600;color:var(--text);display:flex;align-items:center;gap:5px">
                                            <i class="fa-solid {{ $typeIcon }}" style="font-size:11px;color:{{ $isUnlocked ? 'var(--primary-light)' : '#9ca3af' }}"></i>
                                            {{ $lesson->title ?? $lesson->tieu_de ?? "Bài $lNum" }}
                                        </div>
                                        @if(isset($lesson->duration_minutes) && $lesson->duration_minutes)
                                        <div style="font-size:11px;color:var(--text-light);margin-top:1px">{{ $lesson->duration_minutes }} phút</div>
                                        @endif
                                    </div>
                                    <div style="flex-shrink:0;display:flex;align-items:center;gap:6px">
                                        @if($isUnlocked)
                                        <span style="font-size:11px;color:#059669;font-weight:600;display:flex;align-items:center;gap:3px;padding:5px 10px;border-radius:5px;background:#ecfdf5">
                                            <i class="fa-solid fa-circle-check"></i> Xem miễn phí
                                        </span>
                                        @if($canToggle)
                                        <i class="fa-solid fa-chevron-down session-chev" style="font-size:11px;color:var(--text-light);transition:.2s;transform:rotate(180deg)"></i>
                                        @endif
                                        @else
                                        <span style="font-size:11px;color:#9ca3af"><i class="fa-solid fa-lock"></i> Đã khóa</span>
                                        @endif
                                    </div>
                                </div>
                                @if($lessonItems->isNotEmpty())
                                    <div class="course-session-items" style="padding:0 24px 10px 68px;background:#fff;border-bottom:1px solid #f1f5f9;{{ $isUnlocked ? '' : 'display:none;' }}">
                                        @foreach($lessonItems as $contentItem)
                                        @php
                                            $contentTitle = $contentItem->title ?? $contentItem->tieu_de ?? 'Nội dung buổi học';
                                            $contentUrl = $contentItem->content_url ?? $contentItem->media_url ?? $contentItem->url ?? $contentItem->file_path ?? '';
                                            $contentType = $contentItem->content_type ?? 'video';
                                            $contentBody = $contentItem->content_body ?? $contentItem->description ?? $contentItem->mo_ta ?? '';
                                            $contentSourceId = $contentItem->source_id ?? $contentItem->baigiang_id ?? '';
                                            $contentUnlocked = !empty($contentItem->cho_phep_xem_truoc);
                                            $contentIcon = match($contentType) {
                                                'video', 'bg' => 'fa-circle-play',
                                                'doc', 'pdf', 'document' => 'fa-file-lines',
                                                'quiz', 'test', 'exam', 'center_exam' => 'fa-clipboard-question',
                                                'homework', 'hw', 'assignment' => 'fa-pen-to-square',
                                                'scorm' => 'fa-cube',
                                                default => 'fa-circle-dot',
                                            };
                                        @endphp
                                        @if($contentUnlocked)
                                        <button type="button" class="course-demo-select" data-title="{{ $playTitle }}" data-subtitle="{{ $contentTitle }}" data-url="{{ $contentUrl }}" data-type="{{ $contentType }}" data-body="{{ $contentBody }}" data-source-id="{{ $contentSourceId }}" style="width:100%;border:none;background:transparent;display:flex;align-items:center;gap:8px;text-align:left;padding:8px 0;font-size:12px;color:var(--text);cursor:pointer">
                                            <i class="fa-solid {{ $contentIcon }}" style="color:#059669;font-size:11px;width:14px;text-align:center"></i>
                                            <span>{{ $contentTitle }}</span>
                                            @if(in_array($contentType, ['center_exam', 'quiz', 'test', 'exam'], true))
                                                <span style="margin-left:auto;color:#059669;font-size:11px;font-weight:600;white-space:nowrap">Xem thông tin đề</span>
                                            @endif
                                        </button>
                                        @else
                                        <div style="width:100%;display:flex;align-items:center;gap:8px;text-align:left;padding:8px 0;font-size:12px;color:#9ca3af">
                                            <i class="fa-solid {{ $contentIcon }}" style="color:#9ca3af;font-size:11px;width:14px;text-align:center"></i>
                                            <span>{{ $contentTitle }}</span>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                @endif
                                @endforeach
                            </div>
                        @else
                            <div style="padding:24px;text-align:center;color:var(--text-light);font-size:13px">
                                <i class="fa-solid fa-file-lines" style="font-size:24px;opacity:.3;margin-bottom:8px;display:block"></i>
                                Nội dung đang cập nhật
                            </div>
                        @endif
                    </div>
                </div>
                @endforeach
                </div>

                @if(!$isFree)
                <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:var(--radius);padding:16px 20px;margin-bottom:28px;display:flex;align-items:center;gap:14px">
                    <i class="fa-solid fa-lock" style="font-size:22px;color:#d97706"></i>
                    <div>
                        <div style="font-weight:700;color:#92400e;font-size:14px">Đăng ký để xem toàn bộ</div>
                        <div style="font-size:13px;color:#a16207">Đăng ký ngay để truy cập đầy đủ nội dung tất cả chương trình!</div>
                    </div>
                </div>
                @endif

            @elseif($lessons->count() > 0)
                {{-- Fallback: no programs but has lessons --}}
                <h2 style="font-size:22px;font-weight:700;margin-bottom:18px"><i class="fa-solid fa-book-open" style="color:var(--primary);margin-right:6px"></i> Nội dung khóa học</h2>
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);overflow:hidden;margin-bottom:28px">
                    <div style="padding:14px 20px;background:#f8fafc;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center">
                        <span style="font-size:13px;color:var(--text-muted)"><i class="fa-solid fa-layer-group" style="margin-right:4px"></i> {{ $lessons->count() }} bài giảng</span>
                        @if($isFree)
                        <span style="font-size:12px;color:#059669;font-weight:600"><i class="fa-solid fa-unlock" style="margin-right:3px"></i> Miễn phí toàn bộ</span>
                        @endif
                    </div>
                    @foreach($lessons as $i => $lesson)
                    @php
                        $num = $i + 1;
                        $isUnlocked = !empty($lesson->cho_phep_xem_truoc);
                        $typeIcon = match($lesson->content_type ?? 'video') {
                            'video' => 'fa-play-circle', 'pdf','document' => 'fa-file-pdf',
                            'quiz' => 'fa-question-circle', 'assignment' => 'fa-pencil',
                            'scorm' => 'fa-cube', default => 'fa-play-circle',
                        };
                    @endphp
                    <div class="{{ $isUnlocked ? 'course-demo-select' : '' }}" data-title="{{ $lesson->display_title ?? $lesson->title ?? $lesson->tieu_de ?? "Bài $num" }}" data-subtitle="{{ $lesson->display_title ?? $lesson->title ?? $lesson->tieu_de ?? "Bài $num" }}" data-url="{{ $lesson->content_url ?? $lesson->media_url ?? $lesson->url ?? $lesson->file_path ?? '' }}" data-type="{{ $lesson->content_type ?? 'video' }}" data-body="{{ $lesson->content_body ?? $lesson->description ?? $lesson->mo_ta ?? '' }}" data-source-id="{{ $lesson->source_id ?? $lesson->baigiang_id ?? '' }}" style="display:flex;align-items:center;gap:14px;padding:14px 20px;border-bottom:1px solid #f1f5f9;transition:background .15s;{{ !$isUnlocked ? 'opacity:.55;' : '' }}{{ $isUnlocked ? 'cursor:pointer;' : '' }}" {{ $isUnlocked ? 'onmouseover=this.style.background="#f8fafc" onmouseout=this.style.background=""' : '' }}>
                        <div style="width:36px;height:36px;border-radius:50%;background:{{ $isUnlocked ? 'var(--primary)' : '#e5e7eb' }};color:{{ $isUnlocked ? '#fff' : '#9ca3af' }};display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;flex-shrink:0">{{ $num }}</div>
                        <div style="flex:1;min-width:0">
                            <div style="font-size:14px;font-weight:600;color:var(--text);display:flex;align-items:center;gap:6px">
                                <i class="fa-solid {{ $typeIcon }}" style="font-size:12px;color:{{ $isUnlocked ? 'var(--primary-light)' : '#9ca3af' }}"></i>
                                {{ $lesson->title ?? $lesson->tieu_de ?? "Bài $num" }}
                            </div>
                            @if(isset($lesson->duration_minutes) && $lesson->duration_minutes)
                            <div style="font-size:12px;color:var(--text-light);margin-top:2px">{{ $lesson->duration_minutes }} phút</div>
                            @endif
                        </div>
                        <div style="flex-shrink:0">
                            @if($isUnlocked)
                            <span style="font-size:12px;color:#059669;font-weight:600;display:flex;align-items:center;gap:4px;padding:6px 12px;border-radius:6px;background:#ecfdf5">
                                <i class="fa-solid fa-circle-check"></i> Xem miễn phí
                            </span>
                            @else
                            <span style="display:flex;align-items:center;gap:4px;font-size:12px;color:#9ca3af"><i class="fa-solid fa-lock"></i> Vui lòng đăng ký khóa học để học tiếp</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
                @if(!$isFree)
                <div style="background:#fef3c7;border:1px solid #fde68a;border-radius:var(--radius);padding:16px 20px;margin-bottom:28px;display:flex;align-items:center;gap:14px">
                    <i class="fa-solid fa-lock" style="font-size:22px;color:#d97706"></i>
                    <div>
                        <div style="font-weight:700;color:#92400e;font-size:14px">Đăng ký để xem toàn bộ nội dung</div>
                        <div style="font-size:13px;color:#a16207">Bạn có thể học thử buổi đầu tiên. Vui lòng đăng ký khóa học để học tiếp các buổi sau.</div>
                    </div>
                </div>
                @endif

            @else
                {{-- No programs and no lessons --}}
                <h2 style="font-size:22px;font-weight:700;margin-bottom:18px"><i class="fa-solid fa-book-open" style="color:var(--primary);margin-right:6px"></i> Nội dung khóa học</h2>
                <div style="text-align:center;padding:48px;color:var(--text-muted);background:var(--card);border:1px solid var(--border);border-radius:var(--radius);margin-bottom:28px">
                    <i class="fa-solid fa-book-open" style="font-size:36px;opacity:.3;margin-bottom:12px;display:block"></i>
                    <p style="font-size:14px;margin-bottom:4px">Nội dung khóa học đang được cập nhật.</p>
                    <p style="font-size:13px;color:var(--text-light)">Vui lòng đăng ký hoặc liên hệ để được tư vấn chi tiết.</p>
                </div>
            @endif
        </div>

        {{-- ═══ RIGHT: Sidebar CTA ═══ --}}
        <div>
            <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow:hidden;position:sticky;top:80px;box-shadow:var(--shadow)">
                {{-- Thumbnail --}}
                <div style="position:relative;aspect-ratio:16/9;background:linear-gradient(135deg,{{ $cp['primary'] }}15,{{ $cp['primary'] }}25);overflow:hidden">
                    @if(!empty($course->thumbnail_url))
                        <img src="{{ $course->thumbnail_url }}" alt="{{ $course->ten }}" style="width:100%;height:100%;object-fit:cover">
                    @else
                        <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center"><i class="fa-solid fa-graduation-cap" style="font-size:48px;color:var(--primary-light);opacity:.4"></i></div>
                    @endif
                    @if($isFree)
                    <span style="position:absolute;top:12px;right:12px;background:linear-gradient(135deg,var(--accent),#C40010);color:#fff;font-size:12px;font-weight:700;padding:6px 14px;border-radius:8px">MIỄN PHÍ</span>
                    @endif
                </div>

                <div style="padding:24px">
                    @if($hasOwnedCourse)
                        <div style="background:#ecfdf5;border:1px solid #a7f3d0;border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:12px;color:#065f46;text-align:center;font-size:13px;font-weight:700">
                            <i class="fa-solid fa-circle-check"></i> Bạn đã sở hữu khóa học này
                        </div>
                        @if($ownedCourseStatus === 'pending_assignment')
                            <div style="background:#fff8e6;border:1px solid #fde68a;border-radius:var(--radius-sm);padding:12px 14px;margin-bottom:10px;color:#92400e;text-align:center;font-size:13px;font-weight:700">
                                <i class="fa-solid fa-clock"></i> {{ $ownedCourseMessage ?: 'Đang chờ admin xếp lớp/lịch học' }}
                            </div>
                        @else
                            <a href="{{ $courseWorkspaceUrl }}" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px;background:#059669">
                                <i class="fa-solid fa-play-circle"></i> Tiếp tục học
                            </a>
                        @endif
                    @else
                    {{-- Price --}}
                    @if($isFree)
                    <div style="font-size:28px;font-weight:900;color:var(--accent);margin-bottom:4px">Miễn phí</div>
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Truy cập toàn bộ nội dung</p>
                    @elseif($course->hoc_phi)
                    <div style="font-size:28px;font-weight:900;color:var(--text);margin-bottom:4px">{{ number_format($course->hoc_phi) }}₫</div>
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:16px">Thanh toán 1 lần, học trọn khóa</p>
                    @else
                    <div style="font-size:22px;font-weight:700;color:var(--text);margin-bottom:16px">Liên hệ tư vấn</div>
                    @endif

                    {{-- CTA Buttons --}}
                    @if($isFree)
                        <form method="POST" action="{{ $centerBase }}/khoa-hoc/{{ $course->id }}/dang-ky-mien-phi">
                            @csrf
                            <button type="submit" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px;background:linear-gradient(135deg,var(--accent),#C40010);border:none">
                                <i class="fa-solid fa-gift"></i> Đăng ký miễn phí
                            </button>
                        </form>
                    @elseif($inCart)
                        <a href="{{ $centerBase }}/gio-hang" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px;background:#059669">
                            <i class="fa-solid fa-credit-card"></i> Thanh toán ở giỏ
                        </a>
                    @elseif($isGuest)
                        {{-- Guest: direct to guest checkout --}}
                        <a href="{{ $centerBase }}/mua-hang?course_id={{ $course->id }}" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px">
                            <i class="fa-solid fa-bolt"></i> Mua ngay
                        </a>
                        <form method="POST" action="{{ $centerBase }}/gio-hang/them/{{ $course->id }}">
                            @csrf
                            <button type="submit" class="btn-ghost" style="width:100%;justify-content:center;padding:12px;font-size:14px;border-radius:var(--radius-sm)">
                                <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    @else
                        {{-- Logged in: direct to quick checkout --}}
                        <a href="{{ $centerBase }}/mua-hang?course_id={{ $course->id }}" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px">
                            <i class="fa-solid fa-bolt"></i> Mua ngay
                        </a>
                        <form method="POST" action="{{ $centerBase }}/gio-hang/them/{{ $course->id }}">
                            @csrf
                            <button type="submit" class="btn-ghost" style="width:100%;justify-content:center;padding:12px;font-size:14px;border-radius:var(--radius-sm)">
                                <i class="fa-solid fa-cart-plus"></i> Thêm vào giỏ hàng
                            </button>
                        </form>
                    @endif

                    @endif

                    @if(!$isLoggedIn && !$hasOwnedCourse)
                    <p style="text-align:center;font-size:12px;color:var(--text-light);margin-top:10px">
                        <a href="{{ $centerBase }}/dang-nhap" style="color:var(--primary);font-weight:500">Đăng nhập</a> để mua các khóa học khác
                    </p>
                    @endif

                    {{-- Course highlights --}}
                    <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border)">
                        <div style="font-size:13px;font-weight:600;margin-bottom:10px">Khóa học bao gồm:</div>
                        <div style="display:flex;flex-direction:column;gap:8px;font-size:13px;color:var(--text-muted)">
                            <div><i class="fa-solid fa-book-open" style="width:18px;color:var(--primary-light)"></i> {{ $lessons->count() ?: '—' }} bài giảng</div>
                            @if($isFree)
                            <div><i class="fa-solid fa-unlock" style="width:18px;color:#059669"></i> Miễn phí toàn bộ nội dung</div>
                            @elseif($demoGroup && $demoGroup->lessons->count() > 0)
                            <div><i class="fa-solid fa-unlock" style="width:18px;color:#059669"></i> Nội dung xem thử miễn phí</div>
                            @endif
                            <div><i class="fa-solid fa-users" style="width:18px;color:var(--primary-light)"></i> {{ $course->total_students }} học viên đã đăng ký</div>
                            <div><i class="fa-solid fa-calendar" style="width:18px;color:var(--primary-light)"></i> {{ $course->ngay_bat_dau ? \Carbon\Carbon::parse($course->ngay_bat_dau)->format('d/m/Y') : 'TBD' }} - {{ $course->ngay_ket_thuc ? \Carbon\Carbon::parse($course->ngay_ket_thuc)->format('d/m/Y') : 'TBD' }}</div>
                            <div><i class="fa-solid fa-certificate" style="width:18px;color:var(--primary-light)"></i> Chứng chỉ hoàn thành</div>
                            <div><i class="fa-solid fa-headset" style="width:18px;color:var(--primary-light)"></i> Hỗ trợ 24/7</div>
                        </div>
                    </div>

                    {{-- Share --}}
                    <div style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);text-align:center">
                        <p style="font-size:11px;color:var(--text-light);margin-bottom:6px">Chia sẻ khóa học</p>
                        <div style="display:flex;justify-content:center;gap:6px">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#1877f2;font-size:13px;transition:.2s" onmouseover="this.style.borderColor='#1877f2'" onmouseout="this.style.borderColor='var(--border)'"><i class="fa-brands fa-facebook-f"></i></a>
                            <a href="https://zalo.me/share?url={{ urlencode(url()->current()) }}" target="_blank" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#0068ff;font-size:12px;font-weight:700;transition:.2s" onmouseover="this.style.borderColor='#0068ff'" onmouseout="this.style.borderColor='var(--border)'">Z</a>
                            <a href="https://t.me/share/url?url={{ urlencode(url()->current()) }}" target="_blank" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#0088cc;font-size:13px;transition:.2s" onmouseover="this.style.borderColor='#0088cc'" onmouseout="this.style.borderColor='var(--border)'"><i class="fa-brands fa-telegram"></i></a>
                            <a href="#" onclick="navigator.clipboard.writeText('{{ url()->current() }}');this.innerHTML='<i class=\'fa-solid fa-check\'></i>';setTimeout(()=>this.innerHTML='<i class=\'fa-solid fa-link\'></i>',2000);return false" style="width:32px;height:32px;border-radius:6px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:13px;transition:.2s"><i class="fa-solid fa-link"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Flash message --}}
@if(session('flash_message'))
<div id="flashMsg" style="position:fixed;bottom:24px;right:24px;background:#059669;color:#fff;padding:14px 24px;border-radius:var(--radius);box-shadow:var(--shadow-lg);font-size:14px;font-weight:600;z-index:9999;animation:fadeIn .3s ease;display:flex;align-items:center;gap:8px">
    <i class="fa-solid fa-check-circle"></i> {{ session('flash_message') }}
</div>
<script>setTimeout(()=>document.getElementById('flashMsg').style.display='none',4000)</script>
@endif

{{-- ═══ CLASSES SECTION ═══ --}}
@php
    $courseClasses = $classes ?? collect();
    $classStatusLabels = \App\Constants\CenterClassLifecycleConstants::STATUS_LABELS;
    $classStatusColors = [
        \App\Constants\CenterClassLifecycleConstants::STATUS_DRAFT => ['bg' => '#fef3c7', 'text' => '#d97706'],
        \App\Constants\CenterClassLifecycleConstants::STATUS_ACTIVE => ['bg' => '#d1fae5', 'text' => '#059669'],
        \App\Constants\CenterClassLifecycleConstants::STATUS_LOCKED => ['bg' => '#e0e7ff', 'text' => '#3730a3'],
        \App\Constants\CenterClassLifecycleConstants::STATUS_CANCELLED => ['bg' => '#fee2e2', 'text' => '#dc2626'],
    ];
@endphp
<section class="section-ud" style="padding-top:40px;padding-bottom:8px">
    <div class="container-ud">
        <h2 style="font-size:22px;font-weight:700;margin-bottom:18px">
            <i class="fa-solid fa-chalkboard-user" style="color:var(--primary);margin-right:6px"></i>
            Lớp học công khai
            @if($courseClasses->count() > 0)
            <span style="font-size:14px;font-weight:500;color:var(--text-muted);margin-left:6px">({{ $courseClasses->count() }})</span>
            @endif
        </h2>

        @if($courseClasses->count() > 0)
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px;margin-bottom:28px">
            @foreach($courseClasses as $cls)
            @php
                $clsStatus = $cls->trang_thai ?? '';
                $clsStatusLabel = $classStatusLabels[$clsStatus] ?? 'Đang diễn ra';
                $clsBadgeColor = $classStatusColors[$clsStatus] ?? $classStatusColors[\App\Constants\CenterClassLifecycleConstants::STATUS_ACTIVE];
                $clsSchedule = collect(json_decode($cls->lich_hoc ?? '[]', true) ?: []);
                $clsProgress = ($cls->session_count ?? 0) > 0
                    ? round((($cls->completed_sessions ?? 0) / $cls->session_count) * 100)
                    : 0;
            @endphp
            <a href="{{ $centerBase }}/lop-hoc/{{ $cls->id }}" style="display:block;background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:18px;text-decoration:none;color:inherit;transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary-light)';this.style.boxShadow='var(--shadow-lg)'" onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;margin-bottom:10px">
                    <div style="font-size:15px;font-weight:700;color:var(--text)">{{ $cls->ten_lop }}</div>
                    <span style="font-size:11px;font-weight:600;padding:3px 9px;border-radius:999px;white-space:nowrap;background:{{ $clsBadgeColor['bg'] }};color:{{ $clsBadgeColor['text'] }}">{{ $clsStatusLabel }}</span>
                </div>
                <div style="font-size:12px;color:var(--text-muted);margin-bottom:10px"><i class="fa-solid fa-hashtag" style="width:16px;color:var(--primary-light)"></i> {{ $cls->ma_lop }}</div>

                <div style="display:flex;flex-direction:column;gap:6px;font-size:13px;color:var(--text-muted)">
                    @if($cls->gv_name && trim($cls->gv_name) !== '')
                    <div><i class="fa-solid fa-user-tie" style="width:16px;color:var(--primary-light)"></i> {{ trim($cls->gv_name) }}</div>
                    @endif
                    @if($clsSchedule->isNotEmpty())
                    <div><i class="fa-solid fa-clock" style="width:16px;color:var(--primary-light)"></i>
                        {{ $clsSchedule->map(fn($l) => ($l['thu'] ?? '') . ' ' . ($l['gio_bat_dau'] ?? '') . '-' . ($l['gio_ket_thuc'] ?? ''))->implode(', ') }}
                    </div>
                    @elseif($cls->ngay_bat_dau)
                    <div><i class="fa-solid fa-calendar" style="width:16px;color:var(--primary-light)"></i> Khai giảng {{ \Carbon\Carbon::parse($cls->ngay_bat_dau)->format('d/m/Y') }}</div>
                    @endif
                    <div><i class="fa-solid fa-users" style="width:16px;color:var(--primary-light)"></i> {{ $cls->student_count ?? 0 }}{{ $cls->so_luong_toi_da ? '/' . $cls->so_luong_toi_da : '' }} học viên</div>
                </div>

                @if(($cls->session_count ?? 0) > 0)
                <div style="margin-top:12px">
                    <div style="display:flex;justify-content:space-between;font-size:11px;color:var(--text-light);margin-bottom:4px">
                        <span>Tiến độ</span>
                        <span>{{ $cls->completed_sessions }}/{{ $cls->session_count }} buổi</span>
                    </div>
                    <div style="height:6px;background:#eef2f7;border-radius:999px;overflow:hidden">
                        <div style="height:100%;width:{{ $clsProgress }}%;background:var(--primary);border-radius:999px"></div>
                    </div>
                </div>
                @endif
            </a>
            @endforeach
        </div>
        @else
        <div style="text-align:center;padding:40px 20px;background:var(--card);border:1px dashed var(--border);border-radius:var(--radius-lg);margin-bottom:28px">
            <i class="fa-solid fa-chalkboard-user" style="font-size:28px;color:var(--text-light);opacity:.4;margin-bottom:10px;display:block"></i>
            <div style="font-size:14px;color:var(--text-muted)">Hiện chưa có lớp học công khai nào cho khóa học này.</div>
        </div>
        @endif
    </div>
</section>

{{-- ═══ REVIEWS SECTION ═══ --}}
<section class="section-ud" style="padding-top:40px;padding-bottom:48px">
    <div class="container-ud">
        <div style="display:flex;align-items:center;gap:12px;margin-bottom:28px">
            <h2 style="font-size:22px;font-weight:800">⭐ Đánh giá khóa học</h2>
            <span style="background:var(--primary);color:#fff;font-size:11px;font-weight:700;padding:3px 10px;border-radius:12px">{{ count($reviews ?? []) }}</span>
        </div>

        <div style="display:grid;grid-template-columns:300px 1fr;gap:32px">
            {{-- Rating Summary --}}
            <div style="text-align:center;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:28px">
                <div style="font-size:48px;font-weight:900;color:var(--text)">{{ number_format($avgRating ?? 0, 1) }}</div>
                <div style="color:#f59e0b;font-size:18px;margin:8px 0">
                    @for($i = 1; $i <= 5; $i++)
                        <i class="fa{{ $i <= round($avgRating ?? 0) ? 's' : 'r' }} fa-star"></i>
                    @endfor
                </div>
                <div style="font-size:13px;color:var(--text-muted)">{{ count($reviews ?? []) }} đánh giá</div>

                <div style="margin-top:20px;text-align:left">
                    @for($i = 5; $i >= 1; $i--)
                    <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                        <span style="font-size:12px;font-weight:600;width:16px;text-align:right">{{ $i }}</span>
                        <i class="fas fa-star" style="font-size:10px;color:#f59e0b"></i>
                        <div style="flex:1;height:8px;background:#e5e7eb;border-radius:4px;overflow:hidden">
                            <div style="height:100%;background:linear-gradient(90deg,#f59e0b,#fbbf24);border-radius:4px;width:{{ count($reviews ?? []) > 0 ? round(($ratingCounts[$i] ?? 0)/count($reviews)*100) : 0 }}%"></div>
                        </div>
                        <span style="font-size:11px;color:var(--text-muted);width:28px">{{ $ratingCounts[$i] ?? 0 }}</span>
                    </div>
                    @endfor
                </div>
            </div>

            {{-- Reviews list + form --}}
            <div>
                {{-- Write review form --}}
                @if($canReview)
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:20px">
                    <h4 style="font-size:14px;font-weight:700;margin-bottom:12px">{{ isset($myReview) && $myReview ? '✏️ Sửa đánh giá của bạn' : '✍️ Viết đánh giá' }}</h4>
                    <form method="POST" action="{{ $centerBase }}/reviews">
                        @csrf
                        <input type="hidden" name="khoa_hoc_id" value="{{ $course->id }}">
                        <div style="margin-bottom:12px">
                            <div id="starRating" style="display:flex;gap:4px;cursor:pointer;font-size:24px;color:#d1d5db">
                                @for($i = 1; $i <= 5; $i++)
                                <span class="star-pick" data-val="{{ $i }}" onclick="setRating({{ $i }})"
                                    style="color:{{ isset($myReview) && $myReview && $i <= $myReview->rating ? '#f59e0b' : '#d1d5db' }};transition:color .15s"
                                    onmouseover="hoverRating({{ $i }})" onmouseout="resetRating()">★</span>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="ratingInput" value="{{ isset($myReview) && $myReview ? $myReview->rating : 5 }}">
                        </div>
                        <textarea name="comment" rows="3" placeholder="Chia sẻ trải nghiệm của bạn về khóa học này..."
                            style="width:100%;padding:12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:13px;font-family:inherit;resize:vertical;outline:none;box-sizing:border-box"
                            onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">{{ isset($myReview) && $myReview ? $myReview->comment : '' }}</textarea>
                        <button type="submit" class="btn-solid" style="margin-top:10px;padding:10px 24px;font-size:13px;border-radius:var(--radius-sm)">
                            <i class="fa-solid fa-paper-plane"></i> {{ isset($myReview) && $myReview ? 'Cập nhật' : 'Gửi đánh giá' }}
                        </button>
                    </form>
                </div>
                @elseif(!$isLoggedIn)
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:20px;text-align:center">
                    <p style="font-size:13px;color:var(--text-muted);margin-bottom:10px">Đăng nhập để đánh giá khóa học</p>
                    <a href="{{ $centerBase }}/dang-nhap" class="btn-solid" style="padding:8px 20px;font-size:13px;border-radius:var(--radius-sm)">Đăng nhập</a>
                </div>
                @else
                <div style="background:#f8fafc;border:1px solid var(--border);border-radius:var(--radius);padding:20px;margin-bottom:20px;text-align:center">
                    <p style="font-size:13px;color:var(--text-muted)">Bạn cần thuộc một lớp của khóa học này để gửi đánh giá.</p>
                </div>
                @endif

                {{-- Review list --}}
                @forelse($reviews ?? [] as $rev)
                <div style="border-bottom:1px solid #f1f5f9;padding:16px 0">
                    <div style="display:flex;align-items:center;gap:10px;margin-bottom:8px">
                        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--primary),{{ $cp['primary_dark'] }});color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:14px">
                            {{ strtoupper(substr($rev->reviewer_name ?? 'A', 0, 1)) }}
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:14px">{{ $rev->reviewer_name ?? 'Học viên' }}</div>
                            <div style="font-size:11px;color:var(--text-muted)">{{ \Carbon\Carbon::parse($rev->created_at)->locale('vi')->diffForHumans() }}</div>
                        </div>
                        <div style="margin-left:auto;color:#f59e0b;font-size:12px">
                            @for($i = 1; $i <= 5; $i++)
                            <i class="fa{{ $i <= $rev->rating ? 's' : 'r' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    @if($rev->comment)
                    <p style="font-size:13px;line-height:1.7;color:var(--text);margin:0">{{ $rev->comment }}</p>
                    @endif
                </div>
                @empty
                <div style="text-align:center;padding:40px;color:var(--text-muted)">
                    <div style="font-size:36px;margin-bottom:8px;opacity:.3">⭐</div>
                    <p>Chưa có đánh giá nào. Hãy là người đầu tiên!</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</section>

<script>
let selectedRating = {{ isset($myReview) && $myReview ? $myReview->rating : 5 }};
function setRating(n){
    selectedRating = n;
    document.getElementById('ratingInput').value = n;
    document.querySelectorAll('.star-pick').forEach(s => {
        s.style.color = parseInt(s.dataset.val) <= n ? '#f59e0b' : '#d1d5db';
    });
}
function hoverRating(n){
    document.querySelectorAll('.star-pick').forEach(s => {
        s.style.color = parseInt(s.dataset.val) <= n ? '#f59e0b' : '#d1d5db';
    });
}
function resetRating(){
    document.querySelectorAll('.star-pick').forEach(s => {
        s.style.color = parseInt(s.dataset.val) <= selectedRating ? '#f59e0b' : '#d1d5db';
    });
}
function escapeHtml(value){
    return String(value || '').replace(/[&<>"']/g, function(char){
        return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;'}[char];
    });
}
function resolvePreviewUrl(url){
    const rawUrl = String(url || '').trim();
    if (!rawUrl) return '';

    try {
        const parsed = new URL(rawUrl, window.location.origin);
        const host = parsed.hostname.replace(/^www\./, '');

        if (host === 'youtube.com' || host === 'm.youtube.com') {
            if (parsed.pathname === '/watch' && parsed.searchParams.get('v')) {
                return 'https://www.youtube.com/embed/' + parsed.searchParams.get('v') + '?autoplay=1&rel=0';
            }

            if (parsed.pathname.startsWith('/shorts/')) {
                const id = parsed.pathname.split('/').filter(Boolean)[1];
                return id ? 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0' : rawUrl;
            }
        }

        if (host === 'youtu.be') {
            const id = parsed.pathname.split('/').filter(Boolean)[0];
            return id ? 'https://www.youtube.com/embed/' + id + '?autoplay=1&rel=0' : rawUrl;
        }

        return rawUrl;
    } catch (error) {
        return rawUrl;
    }
}
function selectCourseDemo(title, subtitle, url, type, body, sourceId){
    const display = document.getElementById('courseDemoDisplay');
    const titleEl = document.getElementById('courseDemoTitle');
    const subtitleEl = document.getElementById('courseDemoSubtitle');

    if (titleEl) titleEl.textContent = title || 'Nội dung học thử';
    if (subtitleEl) subtitleEl.textContent = subtitle || title || 'Nội dung buổi học';
    if (!display) return;

    const safeTitle = escapeHtml(subtitle || title || 'Nội dung học thử');
    const safeBody = escapeHtml(body || '').replace(/\n/g, '<br>');
    const previewUrl = resolvePreviewUrl(url);
    const safeUrl = escapeHtml(previewUrl);
    const safeSourceId = encodeURIComponent(String(sourceId || '').trim());
    const typeLower = String(type || '').toLowerCase().trim();
    display.classList.toggle('course-demo-interactive', ['scorm', 'xapi', 'homework', 'hw', 'assignment', 'center_exam', 'quiz', 'test', 'exam'].includes(typeLower));
    const isEmbed = safeUrl.includes('youtube.com/embed') || safeUrl.includes('youtu.be');

    const isOfficeDoc = /\.(doc|docx|xls|xlsx|ppt|pptx)(\?|$)/i.test(previewUrl) || ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'].includes(typeLower);
    const isPdf = /\.(pdf)(\?|$)/i.test(previewUrl) || typeLower === 'pdf';
    const isOtherDoc = ['quiz', 'test', 'exam', 'center_exam', 'homework', 'hw', 'assignment', 'file', 'zip', 'rar'].includes(typeLower);
    const isScorm = typeLower === 'scorm' || /\.(htm|html)(\?|$)/i.test(previewUrl);
    const isAudio = ['audio', 'mp3', 'wav'].includes(typeLower) || /\.(mp3|wav|m4a|aac|flac|oga)(\?|$)/i.test(previewUrl);

    const isVideoType = ['video', 'bg', 'mp4', 'm3u8', 'mov'].includes(typeLower) || (typeLower === '' && !isOfficeDoc && !isPdf && !isOtherDoc && !isScorm);
    const hasVideoExtension = /\.(mp4|webm|ogg|mov|m4v|avi|mkv)(\?|$)/i.test(previewUrl);
    const isR2Fallback = previewUrl.includes('.r2.dev') && !isAudio && !isOfficeDoc && !isPdf && !isOtherDoc && !isScorm;

    if (previewUrl && isAudio) {
        display.innerHTML = `
            <div style="width:100%;padding:36px;text-align:center">
                <i class="fa-solid fa-headphones" style="font-size:40px;color:#fff;margin-bottom:18px"></i>
                <div style="font-size:18px;font-weight:700;color:#fff;margin-bottom:24px">${safeTitle}</div>
                <audio controls preload="metadata" src="${safeUrl}" style="width:min(100%,560px)"></audio>
            </div>
        `;
        return;
    }

    if (['scorm', 'xapi'].includes(typeLower)) {
        const interactiveUrl = safeSourceId
            ? '/admincp/center/scorm/player/' + safeSourceId + '?preview=1'
            : safeUrl;
        const safeInteractiveUrl = escapeHtml(interactiveUrl);
        const badgeText = typeLower === 'xapi' ? 'Bài giảng tương tác xAPI' : 'Bài giảng tương tác SCORM';

        if (!interactiveUrl) {
            display.innerHTML = `
                <div style="text-align:center;padding:44px;max-width:620px">
                    <div style="width:84px;height:84px;border-radius:50%;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
                        <i class="fa-solid fa-box-archive" style="font-size:30px;color:#fff"></i>
                    </div>
                    <div style="font-size:20px;font-weight:800;color:#fff;line-height:1.45;margin-bottom:8px">${safeTitle}</div>
                    <div style="font-size:13px;color:rgba(255,255,255,.68)">Chưa có liên kết bài giảng tương tác.</div>
                </div>
            `;
            return;
        }

        display.innerHTML = `
            <div class="course-interactive-frame">
                <div class="course-interactive-toolbar">
                    <span><i class="fa-solid fa-box-archive" style="margin-right:8px;color:#22c55e"></i>${badgeText}</span>
                    <div class="course-interactive-actions">
                        <a href="${safeInteractiveUrl}" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Mở riêng
                        </a>
                        <button type="button" class="course-demo-fullscreen" aria-label="Xem toàn màn hình" aria-pressed="false">
                            <i class="fa-solid fa-expand"></i><span>Toàn màn hình</span>
                        </button>
                    </div>
                </div>
                <iframe src="${safeInteractiveUrl}" allow="fullscreen; autoplay; microphone; camera" allowfullscreen></iframe>
            </div>
        `;
        return;
    }

    if (['homework', 'hw', 'assignment'].includes(typeLower)) {
        if (!safeSourceId) {
            display.innerHTML = `<div style="padding:32px;line-height:1.7"><strong>${safeTitle}</strong><p>${safeBody || 'Chưa có nội dung xem trước cho bài tập này.'}</p></div>`;
            return;
        }

        const homeworkUrl = @json($centerBase . '/khoa-hoc/' . $course->id . '/bai-tap/') + safeSourceId + '/xem-truoc';
        const safeHomeworkUrl = escapeHtml(homeworkUrl);
        display.innerHTML = `
            <div class="course-interactive-frame">
                <div class="course-interactive-toolbar">
                    <span><i class="fa-solid fa-pen-to-square" style="margin-right:8px;color:#22c55e"></i>Xem thử bài tập về nhà</span>
                    <div class="course-interactive-actions">
                        <a href="${safeHomeworkUrl}" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Mở riêng
                        </a>
                        <button type="button" class="course-demo-fullscreen" aria-label="Xem toàn màn hình" aria-pressed="false">
                            <i class="fa-solid fa-expand"></i><span>Toàn màn hình</span>
                        </button>
                    </div>
                </div>
                <iframe src="${safeHomeworkUrl}" title="Xem thử bài tập về nhà"></iframe>
            </div>
        `;
        return;
    }

    if (['center_exam', 'quiz', 'test', 'exam'].includes(typeLower)) {
        if (!safeSourceId) {
            display.innerHTML = `<div style="padding:32px;line-height:1.7"><strong>${safeTitle}</strong><p>Chưa có thông tin đề thi để xem.</p></div>`;
            return;
        }

        const examPath = typeLower === 'center_exam' ? '/de-thi/' : '/de-thi-cu/';
        const examUrl = @json($centerBase . '/khoa-hoc/' . $course->id) + examPath + safeSourceId + '/thong-tin';
        const safeExamUrl = escapeHtml(examUrl);
        display.innerHTML = `
            <div class="course-interactive-frame">
                <div class="course-interactive-toolbar">
                    <span><i class="fa-solid fa-clipboard-question" style="margin-right:8px;color:#22c55e"></i>Thông tin đề thi</span>
                    <div class="course-interactive-actions">
                        <a href="${safeExamUrl}" target="_blank" rel="noopener noreferrer">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> Mở riêng
                        </a>
                        <button type="button" class="course-demo-fullscreen" aria-label="Xem toàn màn hình" aria-pressed="false">
                            <i class="fa-solid fa-expand"></i><span>Toàn màn hình</span>
                        </button>
                    </div>
                </div>
                <iframe src="${safeExamUrl}" title="Thông tin đề thi"></iframe>
            </div>
        `;
        return;
    }

    if (previewUrl && !isEmbed && (isVideoType || hasVideoExtension || isR2Fallback)) {
        display.innerHTML = `<video controls autoplay playsinline muted preload="auto" src="${safeUrl}" style="width:100%;height:100%;max-height:560px;object-fit:contain;background:#000"></video>`;
        return;
    }
    
    if (previewUrl && (isOfficeDoc || isPdf)) {
        let iframeUrl = safeUrl;
        if (isOfficeDoc) {
            iframeUrl = `https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(previewUrl)}`;
        }
        display.innerHTML = `<iframe src="${iframeUrl}" style="position:absolute;inset:0;width:100%;height:100%;border:none;background:#fff" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe>`;
        return;
    }

    if (previewUrl && isOtherDoc) {
        display.innerHTML = `
            <div style="text-align:center;padding:44px;max-width:620px;margin:0 auto">
                <div style="width:84px;height:84px;border-radius:50%;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
                    <i class="fa-solid fa-file-arrow-down" style="font-size:30px;color:#fff"></i>
                </div>
                <div style="font-size:20px;font-weight:800;color:#fff;line-height:1.45;margin-bottom:8px">${safeTitle}</div>
                <div style="font-size:14px;color:rgba(255,255,255,.78);line-height:1.75;text-align:center;margin-top:18px;margin-bottom:24px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:18px">${safeBody || 'Tài liệu đính kèm cho buổi học này. Vui lòng tải về hoặc mở liên kết để xem chi tiết.'}</div>
                <a href="${safeUrl}" target="_blank" download class="btn-solid" style="display:inline-flex;align-items:center;justify-content:center;gap:8px;padding:12px 24px;font-size:14px;border-radius:6px;background:#059669;color:#fff;text-decoration:none;font-weight:600;border:none">
                    <i class="fa-solid fa-arrow-up-right-from-square"></i> Mở / Tải tài liệu
                </a>
            </div>
        `;
        return;
    }

    if (previewUrl) {
        display.innerHTML = `<iframe src="${safeUrl}" style="position:absolute;inset:0;width:100%;height:100%;border:none;background:#000" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe>`;
        return;
    }

    display.innerHTML = `
        <div style="text-align:center;padding:44px;max-width:620px">
            <div style="width:84px;height:84px;border-radius:50%;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;margin:0 auto 20px">
                <i class="fa-solid fa-play" style="font-size:30px;margin-left:4px"></i>
            </div>
            <div style="font-size:20px;font-weight:800;color:#fff;line-height:1.45;margin-bottom:8px">${safeTitle}</div>
            ${safeBody ? `<div style="font-size:14px;color:rgba(255,255,255,.78);line-height:1.75;text-align:left;margin-top:18px;background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.12);border-radius:10px;padding:18px">${safeBody}</div>` : `<div style="font-size:13px;color:rgba(255,255,255,.68)">Nội dung đang được hiển thị trong khung học thử</div>`}
        </div>
    `;
}

function toggleProgramPanel(panelId, btn) {
    const targetEl = document.getElementById(panelId);
    if (!targetEl) return;
    const isHidden = targetEl.style.display === 'none';

    document.querySelectorAll('.program-panel-content').forEach(function(panel) {
        panel.style.display = 'none';
    });
    document.querySelectorAll('.prog-chev').forEach(function(chev) {
        chev.style.transform = '';
    });

    if (isHidden) {
        targetEl.style.display = 'block';
        const chev = btn.querySelector('.prog-chev');
        if (chev) chev.style.transform = 'rotate(180deg)';
    }
}

document.querySelectorAll('.course-demo-select').forEach(function(item){
    item.addEventListener('click', function(event){
        event.stopPropagation();
        selectCourseDemo(this.dataset.title, this.dataset.subtitle, this.dataset.url, this.dataset.type, this.dataset.body, this.dataset.sourceId);
    });
});
const initialDemo = document.getElementById('courseDemoDisplay');
if (initialDemo) {
    initialDemo.addEventListener('click', function(event) {
        const button = event.target.closest('.course-demo-fullscreen');
        if (!button) return;

        if (document.fullscreenElement === initialDemo) {
            document.exitFullscreen();
        } else if (initialDemo.requestFullscreen) {
            initialDemo.requestFullscreen();
        }
    });

    document.addEventListener('fullscreenchange', function() {
        const button = initialDemo.querySelector('.course-demo-fullscreen');
        if (!button) return;

        const isFullscreen = document.fullscreenElement === initialDemo;
        button.setAttribute('aria-pressed', String(isFullscreen));
        button.setAttribute('aria-label', isFullscreen ? 'Thoát toàn màn hình' : 'Xem toàn màn hình');
        button.querySelector('i').className = isFullscreen ? 'fa-solid fa-compress' : 'fa-solid fa-expand';
        button.querySelector('span').textContent = isFullscreen ? 'Thu nhỏ' : 'Toàn màn hình';
    });
}
if (initialDemo && initialDemo.dataset.url) {
    selectCourseDemo(initialDemo.dataset.title, initialDemo.dataset.title, initialDemo.dataset.url, initialDemo.dataset.type, initialDemo.dataset.body, initialDemo.dataset.sourceId);
}
document.querySelectorAll('.course-session-toggle').forEach(function(item){
    item.addEventListener('click', function(){
        const content = this.nextElementSibling;
        if (!content || !content.classList.contains('course-session-items')) return;

        const isHidden = content.style.display === 'none';
        content.style.display = isHidden ? '' : 'none';

        const icon = this.querySelector('.session-chev');
        if (icon) {
            icon.classList.toggle('fa-chevron-up', isHidden);
            icon.classList.toggle('fa-chevron-down', !isHidden);
        }
    });
});
</script>

@section('styles')
<style>
@media(max-width:768px) {
    div[style*="grid-template-columns:1fr 360px"] { grid-template-columns:1fr !important; }
    div[style*="grid-template-columns:repeat(4"] { grid-template-columns:repeat(2,1fr) !important; }
    div[style*="grid-template-columns:300px 1fr"] { grid-template-columns:1fr !important; }
}
@media(max-width:480px) { div[style*="grid-template-columns:repeat(2"] { grid-template-columns:1fr !important; } }
</style>
@endsection
@stop
