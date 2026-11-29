@extends('center.frontend_master')
@section('title', $program->ten . ' — ' . setting('center.name', 'Centra Edu'))
@section('content')
@php
    $cp = [
        'primary' => setting('center.primary_color', '#0D1B3D'),
        'primary_dark' => setting('center.primary_dark', '#071026'),
    ];
    $currentUrl = url()->current();
    $isGuest = !session('center_lead_id');
    $demoUrl = $demoLesson->content_url ?? $demoLesson->media_url ?? $demoLesson->url ?? $demoLesson->file_path ?? null;
    $demoTitle = $demoLesson->title ?? $demoLesson->tieu_de ?? ($demoGroup ? $demoGroup->title : null);
    $backUrl = $returnCourse ? $centerBase . '/khoa-hoc/' . $returnCourse->id : $centerBase . '/chuong-trinh';
    $backLabel = $returnCourse ? 'Quay lại khóa học' : 'Tất cả chương trình';
@endphp

{{-- ═══ HERO ═══ --}}
<section style="background:linear-gradient(135deg, {{ $cp['primary'] }}ee, {{ $cp['primary_dark'] }});padding:48px 24px;color:#fff;position:relative;overflow:hidden">
    <div style="position:absolute;top:-60px;right:-60px;width:250px;height:250px;border-radius:50%;background:rgba(255,255,255,.05)"></div>
    <div class="container-ud" style="position:relative;z-index:1">
        <a href="{{ $backUrl }}" style="color:rgba(255,255,255,.65);font-size:13px;display:inline-flex;align-items:center;gap:6px;margin-bottom:14px;transition:var(--transition)" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(255,255,255,.65)'"><i class="fa-solid fa-arrow-left"></i> {{ $backLabel }}</a>
        <h1 style="font-size:32px;font-weight:800;margin-bottom:10px;letter-spacing:-0.5px">{{ $program->ten }}</h1>
        <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;font-size:14px">
            <span class="stars" style="font-size:16px">
                @for($i=1;$i<=5;$i++)<i class="fa-{{ $i<=round($program->rating)?'solid':'regular' }} fa-star" style="color:var(--accent)"></i>@endfor
                <span style="color:#fff;margin-left:4px;font-weight:600">{{ $program->rating }}</span>
                <span style="color:rgba(255,255,255,.5);margin-left:2px">({{ $program->review_count }} đánh giá)</span>
            </span>
            <span style="opacity:.3">|</span>
            <span><i class="fa-solid fa-users" style="margin-right:4px"></i> {{ $program->total_students }} học viên</span>
            <span style="opacity:.3">|</span>
            <span><i class="fa-solid fa-cubes" style="margin-right:4px"></i> {{ $program->total_classes }} lớp</span>
        </div>
    </div>
</section>

{{-- ═══ MAIN CONTENT ═══ --}}
<section class="section-ud" style="padding-top:32px">
    <div class="container-ud" style="display:grid;grid-template-columns:1fr 360px;gap:36px">
        {{-- Left column --}}
        <div>
            {{-- Preview display --}}
            @if($isGuest && $demoGroup && $demoLesson)
            <div style="border-radius:var(--radius-lg);overflow:hidden;margin-bottom:28px;background:var(--card);border:1px solid var(--border);box-shadow:var(--shadow)">
                <div style="min-height:340px;background:#111827;display:flex;align-items:center;justify-content:center;position:relative;color:#fff">
                    @if($demoUrl && preg_match('/\.(mp4|webm|ogg)(\?|$)/i', $demoUrl))
                        <video controls preload="metadata" src="{{ $demoUrl }}" style="width:100%;height:100%;max-height:420px;object-fit:contain;background:#000"></video>
                    @elseif($demoUrl)
                        <iframe src="{{ $demoUrl }}" style="position:absolute;inset:0;width:100%;height:100%;border:none;background:#000" allowfullscreen></iframe>
                    @else
                        <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(45,45,45,.88),rgba(45,45,45,.62))"></div>
                        <div style="position:relative;text-align:center;padding:32px">
                            <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;margin:0 auto 14px">
                                <i class="fa-solid fa-play" style="font-size:26px;color:#fff;margin-left:4px"></i>
                            </div>
                            <p style="color:rgba(255,255,255,.72);font-size:13px">Nội dung demo của buổi đầu tiên</p>
                        </div>
                    @endif
                </div>
                <div style="padding:18px 22px;display:flex;justify-content:space-between;gap:16px;align-items:flex-start;flex-wrap:wrap">
                    <div>
                        <div style="font-size:12px;font-weight:800;color:#059669;text-transform:uppercase;letter-spacing:.4px;margin-bottom:4px"><i class="fa-solid fa-unlock"></i> Học thử miễn phí</div>
                        <div style="font-size:18px;font-weight:800;color:var(--text);margin-bottom:4px">{{ $demoGroup->display_title ?? $demoGroup->title }}</div>
                        <div style="font-size:13px;color:var(--text-muted)">{{ $demoTitle }}</div>
                    </div>
                    <div style="padding:10px 14px;border-radius:var(--radius-sm);background:#fff7ed;border:1px solid #fed7aa;color:#9a3412;font-size:12px;font-weight:600">
                        <i class="fa-solid fa-lock"></i> Đăng ký để học tiếp
                    </div>
                </div>
            </div>
            @elseif(!empty($program->video_intro_url))
            <div style="border-radius:var(--radius-lg);overflow:hidden;margin-bottom:28px;position:relative;padding-top:56.25%;background:#000">
                <iframe src="{{ $program->video_intro_url }}" style="position:absolute;top:0;left:0;width:100%;height:100%;border:none" allow="accelerometer;autoplay;clipboard-write;encrypted-media;gyroscope;picture-in-picture" allowfullscreen></iframe>
            </div>
            @else
            <div style="background:linear-gradient(135deg,{{ $cp['primary'] }}15,{{ $cp['primary'] }}25);border-radius:var(--radius-lg);height:340px;display:flex;align-items:center;justify-content:center;margin-bottom:28px;position:relative;overflow:hidden;border:1px solid rgba(232,68,58,.1)">
                <div style="position:absolute;inset:0;background:linear-gradient(135deg,rgba(45,45,45,.85),rgba(45,45,45,.6))"></div>
                <div style="position:relative;text-align:center">
                    <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,.15);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;cursor:pointer;transition:.3s;backdrop-filter:blur(10px)" onmouseover="this.style.transform='scale(1.12)';this.style.background='var(--primary)'" onmouseout="this.style.transform='scale(1)';this.style.background='rgba(255,255,255,.15)'">
                        <i class="fa-solid fa-play" style="font-size:26px;color:#fff;margin-left:4px"></i>
                    </div>
                    <p style="color:rgba(255,255,255,.6);font-size:13px">Video giới thiệu chương trình</p>
                </div>
            </div>
            @endif

            {{-- Tabs --}}
            <div style="border-bottom:2px solid var(--border);margin-bottom:28px;display:flex;gap:0">
                <button class="tab-btn active" onclick="showTab('overview',this)">Tổng quan</button>
                <button class="tab-btn" onclick="showTab('content',this)">Nội dung</button>
                <button class="tab-btn" onclick="showTab('reviews',this)">Đánh giá</button>
                <button class="tab-btn" onclick="showTab('courses',this)">Khóa học</button>
                <button class="tab-btn" onclick="showTab('contact',this)">Liên hệ</button>
                <button class="tab-btn" onclick="showTab('version',this)">Phiên bản</button>
                <button class="tab-btn" onclick="showTab('faq',this)">FAQ</button>
            </div>

            {{-- Tab: Overview --}}
            <div id="tab-overview" class="tab-content active">
                <h3 style="font-size:20px;font-weight:700;margin-bottom:14px">Về chương trình này</h3>
                <p style="font-size:15px;color:var(--text-muted);line-height:1.8;white-space:pre-wrap">{{ $program->mota ?: 'Chương trình đào tạo chất lượng cao, được thiết kế bởi đội ngũ giảng viên kinh nghiệm. Lộ trình cá nhân hóa giúp học viên bứt phá năng lực.' }}</p>

                <div style="margin-top:28px;display:grid;grid-template-columns:repeat(3,1fr);gap:16px">
                    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;text-align:center">
                        <div style="font-size:28px;margin-bottom:8px">📚</div>
                        <div style="font-size:24px;font-weight:800;color:var(--primary)">{{ count($courses) }}</div>
                        <div style="font-size:13px;color:var(--text-muted)">Khóa học</div>
                    </div>
                    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;text-align:center">
                        <div style="font-size:28px;margin-bottom:8px">👥</div>
                        <div style="font-size:24px;font-weight:800;color:#10b981">{{ $program->total_students }}</div>
                        <div style="font-size:13px;color:var(--text-muted)">Học viên</div>
                    </div>
                    <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;text-align:center">
                        <div style="font-size:28px;margin-bottom:8px">⭐</div>
                        <div style="font-size:24px;font-weight:800;color:var(--accent)">{{ $program->rating }}</div>
                        <div style="font-size:13px;color:var(--text-muted)">Đánh giá TB</div>
                    </div>
                </div>
            </div>

            {{-- Tab: Content (Curriculum) --}}
            <div id="tab-content" class="tab-content" style="display:none">
                <h3 style="font-size:20px;font-weight:700;margin-bottom:18px">📖 Nội dung chương trình</h3>
                @if(isset($programSessionGroups) && $programSessionGroups->isNotEmpty())
                    @foreach($programSessionGroups as $groupIndex => $group)
                    @php $isDemoGroup = !empty($group->is_demo); @endphp
                    <div style="border:1px solid {{ $isDemoGroup ? '#bbf7d0' : 'var(--border)' }};border-radius:var(--radius-sm);margin-bottom:10px;overflow:hidden;background:#fff">
                        <div onclick="var el=this.nextElementSibling;el.style.display=el.style.display==='none'?'block':'none';this.querySelector('.chev').style.transform=el.style.display==='none'?'':'rotate(180deg)'" style="padding:14px 18px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;background:{{ $isDemoGroup ? '#f0fdf4' : '#fafafa' }};transition:var(--transition)">
                            <span style="font-size:14px;font-weight:700;color:var(--text)">
                                <span style="color:{{ $isDemoGroup ? '#059669' : 'var(--primary)' }};margin-right:8px">{{ $group->display_title ?? $group->title }}</span>
                                <span style="font-size:12px;color:var(--text-muted);font-weight:500">{{ $group->subject_code }} {{ $group->subject_name }}</span>
                                @if($isDemoGroup)
                                    <span style="font-size:11px;color:#059669;background:#dcfce7;padding:3px 8px;border-radius:999px;margin-left:8px">Học thử</span>
                                @else
                                    <span style="font-size:11px;color:#9a3412;background:#ffedd5;padding:3px 8px;border-radius:999px;margin-left:8px"><i class="fa-solid fa-lock"></i> Khóa</span>
                                @endif
                            </span>
                            <i class="fa-solid fa-chevron-down chev" style="font-size:11px;color:var(--text-light);transition:.2s;{{ $isDemoGroup ? 'transform:rotate(180deg)' : '' }}"></i>
                        </div>
                        <div style="{{ $isDemoGroup ? '' : 'display:none' }};padding:12px 18px;background:#fff;border-top:1px solid var(--border)">
                            @if($group->lessons->isEmpty())
                                <div style="font-size:12px;color:var(--text-light);padding:8px 0">Chưa có nội dung trong buổi này</div>
                            @else
                                @foreach($group->lessons as $lesson)
                                @php $isDemoLesson = $isDemoGroup && !empty($lesson->cho_phep_xem_truoc); @endphp
                                <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #f1f5f9;{{ $isDemoLesson ? '' : 'opacity:.58' }}">
                                    <i class="fa-solid {{ $isDemoLesson ? 'fa-circle-play' : 'fa-lock' }}" style="color:{{ $isDemoLesson ? '#059669' : '#9ca3af' }};width:18px"></i>
                                    <div style="flex:1;min-width:0">
                                        <div style="font-size:13px;font-weight:600;color:var(--text)">{{ $lesson->title }}</div>
                                        <div style="font-size:11px;color:var(--text-light);margin-top:2px;text-transform:uppercase">{{ $lesson->content_type }}</div>
                                    </div>
                                    @if(!$isDemoLesson)
                                    <span style="font-size:12px;color:#9a3412">Vui lòng đăng ký khóa học để học tiếp</span>
                                    @endif
                                </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                    @endforeach
                @elseif(isset($lessonGroups) && $lessonGroups->isNotEmpty())
                    @foreach($lessonGroups as $groupIndex => $group)
                    @php $isDemoGroup = !empty($group->is_demo); @endphp
                    <div style="border:1px solid {{ $isDemoGroup ? '#bbf7d0' : 'var(--border)' }};border-radius:var(--radius-sm);margin-bottom:10px;overflow:hidden;background:#fff">
                        <div onclick="var el=this.nextElementSibling;el.style.display=el.style.display==='none'?'block':'none';this.querySelector('.chev').style.transform=el.style.display==='none'?'':'rotate(180deg)'" style="padding:14px 18px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;background:{{ $isDemoGroup ? '#f0fdf4' : '#fafafa' }};transition:var(--transition)">
                            <span style="font-size:14px;font-weight:700;color:var(--text)">
                                <span style="color:{{ $isDemoGroup ? '#059669' : 'var(--primary)' }};margin-right:8px">{{ $group->title }}</span>
                                @if($isDemoGroup)
                                    <span style="font-size:11px;color:#059669;background:#dcfce7;padding:3px 8px;border-radius:999px">Học thử</span>
                                @else
                                    <span style="font-size:11px;color:#9a3412;background:#ffedd5;padding:3px 8px;border-radius:999px"><i class="fa-solid fa-lock"></i> Khóa</span>
                                @endif
                            </span>
                            <i class="fa-solid fa-chevron-down chev" style="font-size:11px;color:var(--text-light);transition:.2s;{{ $isDemoGroup ? 'transform:rotate(180deg)' : '' }}"></i>
                        </div>
                        <div style="{{ $isDemoGroup ? '' : 'display:none' }};padding:12px 18px;background:#fff;border-top:1px solid var(--border)">
                            @foreach($group->lessons as $lesson)
                            @php $isDemoLesson = $isDemoGroup && !empty($lesson->cho_phep_xem_truoc); @endphp
                            <div style="display:flex;align-items:center;gap:10px;padding:10px 0;border-bottom:1px solid #f1f5f9;{{ $isDemoLesson ? '' : 'opacity:.58' }}">
                                <i class="fa-solid {{ $isDemoLesson ? 'fa-circle-play' : 'fa-lock' }}" style="color:{{ $isDemoLesson ? '#059669' : '#9ca3af' }};width:18px"></i>
                                <div style="flex:1;min-width:0">
                                    <div style="font-size:13px;font-weight:600;color:var(--text)">{{ $lesson->title ?? $lesson->tieu_de ?? 'Nội dung buổi học' }}</div>
                                    @if(isset($lesson->duration_minutes) && $lesson->duration_minutes)
                                    <div style="font-size:11px;color:var(--text-light);margin-top:2px">{{ $lesson->duration_minutes }} phút</div>
                                    @endif
                                </div>
                                @if(!$isDemoLesson)
                                <span style="font-size:12px;color:#9a3412">Vui lòng đăng ký khóa học để học tiếp</span>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                @elseif($curriculum->isEmpty())
                <div style="text-align:center;padding:40px;color:var(--text-muted);background:var(--card);border-radius:var(--radius);border:1px solid var(--border)">
                    <i class="fa-solid fa-file-lines" style="font-size:36px;opacity:.3;margin-bottom:12px;display:block"></i>
                    <p style="font-size:14px">Nội dung chi tiết đang được cập nhật.</p>
                </div>
                @else
                @foreach($curriculum as $c)
                <div style="border:1px solid var(--border);border-radius:var(--radius-sm);margin-bottom:8px;overflow:hidden;transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary-light)'" onmouseout="this.style.borderColor='var(--border)'">
                    <div onclick="var el=this.nextElementSibling;el.style.display=el.style.display==='none'?'block':'none';this.querySelector('.chev').style.transform=el.style.display==='none'?'':'rotate(180deg)'" style="padding:14px 18px;cursor:pointer;display:flex;justify-content:space-between;align-items:center;background:#fafafa;transition:var(--transition)" onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#fafafa'">
                        <span style="font-size:14px;font-weight:500"><span style="color:var(--primary);margin-right:8px;font-weight:700">Buổi {{ $c->buoi }}</span> {{ \Illuminate\Support\Str::limit($c->noidung_chuong, 60) }}</span>
                        <i class="fa-solid fa-chevron-down chev" style="font-size:11px;color:var(--text-light);transition:.2s"></i>
                    </div>
                    <div style="display:none;padding:16px 18px;font-size:13px;color:var(--text-muted);white-space:pre-wrap;background:#fff;border-top:1px solid var(--border);line-height:1.7">{{ $c->noidung_chuong }}</div>
                </div>
                @endforeach
                @endif
            </div>

            {{-- Tab: Reviews (Udemy-style) --}}
            <div id="tab-reviews" class="tab-content" style="display:none">
                <h3 style="font-size:20px;font-weight:700;margin-bottom:24px">💬 Đánh giá từ học viên</h3>

                {{-- Form Đánh giá dành cho Học viên --}}
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px;margin-bottom:28px">
                    <h4 style="font-size:16px;font-weight:700;color:var(--text);margin-bottom:14px;display:flex;align-items:center;gap:8px">
                        <i class="fa-solid fa-pen-to-square" style="color:var(--primary)"></i> {{ isset($myProgramReview) && $myProgramReview ? 'Cập nhật đánh giá của bạn' : 'Viết đánh giá cho chương trình này' }}
                    </h4>

                    @if(session('flash_message'))
                    <div style="padding:12px 16px;background:#dcfce7;border:1px solid #bbf7d0;color:#15803d;border-radius:var(--radius-sm);font-size:13.5px;font-weight:600;margin-bottom:16px">
                        ✓ {{ session('flash_message') }}
                    </div>
                    @endif

                    <form method="POST" action="{{ $centerBase }}/reviews">
                        @csrf
                        <input type="hidden" name="program_id" value="{{ $program->id }}">

                        <div style="margin-bottom:14px">
                            <label style="font-size:13px;font-weight:700;color:var(--text);display:block;margin-bottom:6px">Đánh giá của bạn:</label>
                            <div id="pubProgramStarRating" style="display:flex;gap:6px;cursor:pointer;font-size:26px;color:#d1d5db">
                                @for($i = 1; $i <= 5; $i++)
                                <span class="pub-star-pick" data-val="{{ $i }}" onclick="setPubProgramRating({{ $i }})"
                                    style="color:{{ isset($myProgramReview) && $myProgramReview && $i <= $myProgramReview->rating ? '#f59e0b' : '#d1d5db' }};transition:color .15s"
                                    onmouseover="hoverPubProgramRating({{ $i }})" onmouseout="resetPubProgramRating()">★</span>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="pubProgramRatingInput" value="{{ isset($myProgramReview) && $myProgramReview ? $myProgramReview->rating : 5 }}">
                        </div>

                        <div style="margin-bottom:14px">
                            <textarea name="comment" rows="3" placeholder="Chia sẻ cảm nhận, trải nghiệm của bạn về chương trình đào tạo này..."
                                style="width:100%;padding:12px;border:1px solid var(--border);border-radius:var(--radius-sm);font-size:13.5px;font-family:inherit;resize:vertical;outline:none;box-sizing:border-box"
                                onfocus="this.style.borderColor='var(--primary)'" onblur="this.style.borderColor='var(--border)'">{{ isset($myProgramReview) && $myProgramReview ? $myProgramReview->comment : '' }}</textarea>
                        </div>

                        <button type="submit" class="btn-solid" style="padding:10px 24px;font-size:13.5px;border-radius:var(--radius-sm);display:inline-flex;align-items:center;gap:8px">
                            <i class="fa-solid fa-paper-plane"></i> {{ isset($myProgramReview) && $myProgramReview ? 'Cập nhật đánh giá' : 'Gửi đánh giá' }}
                        </button>
                    </form>

                    <script>
                    let selectedPubRating = {{ isset($myProgramReview) && $myProgramReview ? $myProgramReview->rating : 5 }};
                    function setPubProgramRating(n) {
                        selectedPubRating = n;
                        document.getElementById('pubProgramRatingInput').value = n;
                        updatePubStars(n);
                    }
                    function hoverPubProgramRating(n) { updatePubStars(n); }
                    function resetPubProgramRating() { updatePubStars(selectedPubRating); }
                    function updatePubStars(n) {
                        document.querySelectorAll('#pubProgramStarRating .pub-star-pick').forEach((s, idx) => {
                            s.style.color = (idx + 1) <= n ? '#f59e0b' : '#d1d5db';
                        });
                    }
                    </script>
                </div>

                @if(empty($reviews))
                {{-- Empty state --}}
                <div style="text-align:center;padding:56px 24px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg)">
                    <div style="font-size:56px;margin-bottom:16px">⭐</div>
                    <h4 style="font-size:17px;font-weight:700;color:var(--text);margin-bottom:8px">Chưa có đánh giá nào</h4>
                    <p style="font-size:14px;color:var(--text-muted)">Chưa có đánh giá nào cho chương trình này. Hãy là người đầu tiên chia sẻ trải nghiệm!</p>
                </div>
                @else
                {{-- Rating overview block --}}
                <div style="display:flex;gap:32px;margin-bottom:32px;padding:28px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg)">
                    {{-- Overall score --}}
                    <div style="text-align:center;min-width:120px">
                        <div style="font-size:56px;font-weight:900;color:var(--accent);line-height:1">{{ $program->rating }}</div>
                        <div class="stars" style="font-size:18px;margin:8px 0">
                            @for($i=1;$i<=5;$i++)<i class="fa-{{ $i<=round($program->rating)?'solid':'regular' }} fa-star"></i>@endfor
                        </div>
                        <div style="font-size:13px;color:var(--text-muted)">{{ $program->review_count }} đánh giá</div>
                    </div>

                    {{-- Histogram --}}
                    <div style="flex:1">
                        @foreach($ratingDist as $star => $count)
                        @php $totalReviews = is_countable($reviews) ? count($reviews) : 0; $pct = $totalReviews > 0 ? round($count / $totalReviews * 100) : 0; @endphp
                        <div style="display:flex;align-items:center;gap:10px;margin-bottom:6px;cursor:pointer" onclick="filterReviews({{ $star }})">
                            <div style="display:flex;align-items:center;gap:4px;min-width:55px;font-size:13px;color:var(--text-muted)">
                                <i class="fa-solid fa-star" style="font-size:11px;color:#fbbf24"></i> {{ $star }}
                            </div>
                            <div style="flex:1;height:10px;background:#e2e8f0;border-radius:5px;overflow:hidden">
                                <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,#fbbf24,#f59e0b);border-radius:5px;transition:.5s"></div>
                            </div>
                            <div style="min-width:35px;font-size:12px;color:var(--text-light);text-align:right">{{ $pct }}%</div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Individual reviews --}}
                <div id="reviewsList">
                @foreach($reviews as $r)
                <div class="review-item" data-rating="{{ $r->rating }}" style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius);padding:24px;margin-bottom:14px;transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary-light)'" onmouseout="this.style.borderColor='var(--border)'">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:12px">
                        <div style="display:flex;gap:14px;align-items:center">
                            <div style="width:48px;height:48px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--primary-light));color:#fff;display:flex;align-items:center;justify-content:center;font-size:18px;font-weight:700;flex-shrink:0">{{ mb_substr($r->name,0,1) }}</div>
                            <div>
                                <div style="font-size:15px;font-weight:600">{{ $r->name }}</div>
                                <div style="font-size:12px;color:var(--text-light);margin-top:2px">
                                    <i class="fa-solid fa-graduation-cap" style="margin-right:4px"></i> {{ $r->course ?? '' }}
                                </div>
                            </div>
                        </div>
                        <div style="text-align:right">
                            <div class="stars" style="font-size:14px">@for($i=1;$i<=5;$i++)<i class="fa-{{ $i<=$r->rating?'solid':'regular' }} fa-star"></i>@endfor</div>
                            <div style="font-size:11px;color:var(--text-light);margin-top:4px">{{ $r->date }}</div>
                        </div>
                    </div>
                    <p style="font-size:14px;color:var(--text-muted);line-height:1.8;margin-bottom:12px">{{ $r->text }}</p>
                    <div style="display:flex;align-items:center;gap:16px;padding-top:10px;border-top:1px solid var(--border)">
                        <button style="border:none;background:none;font-size:12px;color:var(--text-light);cursor:pointer;display:flex;align-items:center;gap:5px;padding:4px 0;font-family:inherit">
                            <i class="fa-regular fa-thumbs-up"></i> Hữu ích
                        </button>
                        <button style="border:none;background:none;font-size:12px;color:var(--text-light);cursor:pointer;display:flex;align-items:center;gap:5px;padding:4px 0;font-family:inherit">
                            <i class="fa-regular fa-flag"></i> Báo cáo
                        </button>
                    </div>
                </div>
                @endforeach
                </div>
                @endif
            </div>

            {{-- Tab: Courses --}}
            <div id="tab-courses" class="tab-content" style="display:none">
                <h3 style="font-size:20px;font-weight:700;margin-bottom:18px">📅 Khóa học sử dụng chương trình này</h3>
                @foreach($courses as $c)
                <a href="{{ $centerBase }}/khoa-hoc/{{ $c->id }}" style="display:flex;padding:18px 20px;margin-bottom:12px;align-items:center;gap:16px;background:var(--card);border:1px solid var(--border);border-radius:var(--radius);transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary-light)';this.style.boxShadow='var(--shadow)'" onmouseout="this.style.borderColor='var(--border)';this.style.boxShadow='none'">
                    <div style="flex:1">
                        <div style="font-size:15px;font-weight:600;margin-bottom:6px">{{ $c->ten }}</div>
                        <div style="display:flex;gap:14px;font-size:13px;color:var(--text-muted)">
                            <span><i class="fa-solid fa-calendar" style="color:var(--primary-light);margin-right:3px"></i> {{ $c->ngay_bat_dau ? \Carbon\Carbon::parse($c->ngay_bat_dau)->format('d/m/Y') : 'TBD' }}</span>
                            <span><i class="fa-solid fa-cubes" style="color:var(--primary-light);margin-right:3px"></i> {{ $c->class_count }} lớp</span>
                            <span><i class="fa-solid fa-users" style="color:var(--primary-light);margin-right:3px"></i> {{ $c->student_count }} HV</span>
                        </div>
                    </div>
                    <span class="badge {{ $c->trang_thai=='active'||$c->trang_thai=='dang_dien_ra'?'badge-success':($c->trang_thai=='draft'||$c->trang_thai=='sap_mo'?'badge-warning':'badge-muted') }}">{{ $c->trang_thai=='active'||$c->trang_thai=='dang_dien_ra'?'Đang diễn ra':($c->trang_thai=='draft'||$c->trang_thai=='sap_mo'?'Sắp mở':'Đã đóng') }}</span>
                </a>
                @endforeach
                @if($courses->isEmpty())
                <div style="text-align:center;padding:40px;color:var(--text-muted);background:var(--card);border-radius:var(--radius);border:1px solid var(--border)">
                    <p style="font-size:14px">Chưa có khóa học nào.</p>
                </div>
                @endif
            </div>

            {{-- Tab: Contact --}}
            <div id="tab-contact" class="tab-content" style="display:none">
                @include($contactPartial ?? 'trungtam.program.partials.program_contact')
            </div>

            {{-- Tab: Version --}}
            <div id="tab-version" class="tab-content" style="display:none">
                <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:24px">
                    <h3 style="font-size:20px;font-weight:700;margin:0 0 12px">Phiên bản chương trình</h3>
                    <p style="margin:0;color:var(--text-muted)">
                        @if(!empty($programCurrentRevisionNumber))
                            Phiên bản hiện tại: v{{ $programCurrentRevisionNumber }}
                        @else
                            Chương trình chưa có phiên bản được lưu.
                        @endif
                    </p>
                </div>
            </div>

            {{-- Tab: FAQ --}}
            <div id="tab-faq" class="tab-content" style="display:none">
                @include($faqPartial ?? 'trungtam.program.partials.program_faq')
            </div>
        </div>

        {{-- ═══ SIDEBAR ═══ --}}
        <div>
            <div style="background:var(--card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:28px;position:sticky;top:84px;box-shadow:var(--shadow)">
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:4px">Đăng ký khóa gần nhất</div>
                @php $latestCourse = $returnCourse ?: $courses->whereIn('trang_thai',['active','dang_dien_ra'])->first(); @endphp
                @if($latestCourse)
                <div style="font-size:30px;font-weight:800;color:var(--primary);margin-bottom:4px">{{ $latestCourse->hoc_phi ? number_format($latestCourse->hoc_phi).'₫' : 'Liên hệ' }}</div>
                <div style="font-size:13px;color:var(--text-muted);margin-bottom:18px">{{ $latestCourse->ten }}</div>
                @else
                <div style="font-size:22px;font-weight:700;color:var(--text);margin-bottom:18px">Liên hệ tư vấn</div>
                @endif

                {{-- CTA Buttons --}}
                <a href="{{ $latestCourse ? $centerBase.'/khoa-hoc/'.$latestCourse->id : $centerBase.'/khoa-hoc' }}" class="btn-solid" style="width:100%;justify-content:center;padding:14px;font-size:15px;border-radius:var(--radius-sm);margin-bottom:10px">
                    <i class="fa-solid fa-play-circle"></i> Xem khóa học
                </a>
                @if($latestCourse)
                <a href="{{ $centerBase }}/khoa-hoc/{{ $latestCourse->id }}" class="btn-ghost" style="width:100%;justify-content:center;padding:12px;font-size:14px;border-radius:var(--radius-sm)">
                    <i class="fa-solid fa-cart-shopping"></i> Đăng ký ngay
                </a>
                @endif

                {{-- Stats --}}
                <div style="margin-top:22px;padding-top:18px;border-top:1px solid var(--border)">
                    <div style="font-size:13px;color:var(--text-muted);display:flex;justify-content:space-between;margin-bottom:10px"><span>Đánh giá</span><span style="font-weight:600;color:var(--accent)">⭐ {{ $program->rating }}/5</span></div>
                    <div style="font-size:13px;color:var(--text-muted);display:flex;justify-content:space-between;margin-bottom:10px"><span>Học viên</span><span style="font-weight:600">{{ $program->total_students }}</span></div>
                    <div style="font-size:13px;color:var(--text-muted);display:flex;justify-content:space-between;margin-bottom:10px"><span>Số lớp</span><span style="font-weight:600">{{ $program->total_classes }}</span></div>
                    <div style="font-size:13px;color:var(--text-muted);display:flex;justify-content:space-between"><span>Khóa học</span><span style="font-weight:600">{{ count($courses) }}</span></div>
                </div>

                {{-- Share --}}
                <div style="margin-top:18px;padding-top:16px;border-top:1px solid var(--border);text-align:center">
                    <p style="font-size:12px;color:var(--text-light);margin-bottom:8px">Chia sẻ chương trình</p>
                    <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap">
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode($currentUrl) }}" target="_blank" style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#1877f2;font-size:14px;transition:var(--transition)" onmouseover="this.style.borderColor='#1877f2';this.style.background='#1877f212'" onmouseout="this.style.borderColor='var(--border)';this.style.background=''"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="https://zalo.me/share?url={{ urlencode($currentUrl) }}" target="_blank" style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#0068ff;font-size:14px;transition:var(--transition);font-weight:700" onmouseover="this.style.borderColor='#0068ff';this.style.background='#0068ff12'" onmouseout="this.style.borderColor='var(--border)';this.style.background=''">Z</a>
                        <a href="https://t.me/share/url?url={{ urlencode($currentUrl) }}&text={{ urlencode($program->ten) }}" target="_blank" style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#0088cc;font-size:14px;transition:var(--transition)" onmouseover="this.style.borderColor='#0088cc';this.style.background='#0088cc12'" onmouseout="this.style.borderColor='var(--border)';this.style.background=''"><i class="fa-brands fa-telegram"></i></a>
                        <a href="https://x.com/intent/tweet?url={{ urlencode($currentUrl) }}&text={{ urlencode($program->ten) }}" target="_blank" style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:#000;font-size:14px;transition:var(--transition)" onmouseover="this.style.borderColor='#000';this.style.background='#00000008'" onmouseout="this.style.borderColor='var(--border)';this.style.background=''"><i class="fa-brands fa-x-twitter"></i></a>
                        <a href="#" onclick="navigator.clipboard.writeText('{{ $currentUrl }}');this.innerHTML='<i class=\'fa-solid fa-check\'></i>';setTimeout(()=>this.innerHTML='<i class=\'fa-solid fa-link\'></i>',2000);return false" style="width:36px;height:36px;border-radius:8px;border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--text-muted);font-size:14px;transition:var(--transition)" onmouseover="this.style.borderColor='var(--primary)';this.style.color='var(--primary)'" onmouseout="this.style.borderColor='var(--border)';this.style.color='var(--text-muted)'"><i class="fa-solid fa-link"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@section('styles')
<style>
.tab-btn { padding:12px 22px; border:none; background:none; font-size:14px; font-weight:500; color:var(--text-muted); cursor:pointer; border-bottom:2px solid transparent; transition:.2s; font-family:inherit; }
.tab-btn:hover { color:var(--text); }
.tab-btn.active { color:var(--primary); border-bottom-color:var(--primary); font-weight:600; }
@media(max-width:768px) {
    .container-ud[style*="grid-template-columns:1fr 360px"],
    div[style*="grid-template-columns:1fr 360px"] { grid-template-columns:1fr !important; }
    div[style*="grid-template-columns:repeat(3"] { grid-template-columns:repeat(2,1fr) !important; }
    div[style*="position:sticky;top:84px"] { position:static !important; }
}
@media(max-width:480px) {
    div[style*="grid-template-columns:repeat(2"] { grid-template-columns:1fr !important; }
    div[style*="grid-template-columns:repeat(3"] { grid-template-columns:1fr !important; }
}
</style>
@endsection
@section('scripts')
<script>
function showTab(name,btn){
    document.querySelectorAll('.tab-content').forEach(t=>t.style.display='none');
    document.querySelectorAll('.tab-btn').forEach(b=>b.classList.remove('active'));
    document.getElementById('tab-'+name).style.display='block';
    btn.classList.add('active');
}
function filterReviews(star){
    var items = document.querySelectorAll('.review-item');
    var allVisible = true;
    items.forEach(function(el){
        if(el.style.display==='none') allVisible = false;
    });
    items.forEach(function(el){
        if(allVisible){
            el.style.display = el.dataset.rating == star ? 'block' : 'none';
        } else {
            el.style.display = 'block';
        }
    });
}
</script>
@endsection
@stop
