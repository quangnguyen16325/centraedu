<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $exam->title }} — Thông tin đề thi</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6fb; color: #14213d; font-family: system-ui, -apple-system, sans-serif; }
        .page { width: 100%; min-height: 100vh; }
        .card { min-height: 100vh; overflow: hidden; background: #fff; }
        .hero { position: relative; overflow: hidden; padding: 28px 30px; background: linear-gradient(115deg, #0d1b3d 10%, #26325b 66%, #a72e39 140%); color: #fff; }
        .hero::after { position: absolute; top: -85px; right: -45px; width: 250px; height: 250px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; box-shadow: 0 0 0 32px rgba(255,255,255,.035), 0 0 0 70px rgba(255,255,255,.025); content: ''; pointer-events: none; }
        .hero > * { position: relative; z-index: 1; }
        .kicker { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; }
        .type { display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; border: 1px solid rgba(255,255,255,.22); border-radius: 999px; background: rgba(255,255,255,.12); font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .type::before { width: 7px; height: 7px; border-radius: 50%; background: #ffb8a5; content: ''; }
        .course { color: #d3dcf1; font-size: 12px; font-weight: 600; overflow-wrap: anywhere; }
        h1 { max-width: 760px; margin: 0; font-size: clamp(22px, 3vw, 30px); line-height: 1.35; overflow-wrap: anywhere; }
        .exam-code { margin: 10px 0 0; color: #d3dcf1; font-size: 12px; overflow-wrap: anywhere; }
        .body { padding: 26px 30px 30px; }
        .notice { display: flex; align-items: flex-start; gap: 10px; margin: 0 0 24px; padding: 12px 14px; border: 1px solid #dbe8f9; border-radius: 12px; background: #f1f6fd; color: #315581; font-size: 13px; line-height: 1.55; }
        .notice::before { display: grid; flex: 0 0 19px; place-items: center; width: 19px; height: 19px; border-radius: 50%; background: #dceafd; color: #225993; font-size: 12px; font-weight: 800; content: 'i'; }
        .facts { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
        .fact { padding: 16px; border: 1px solid #e0e6f0; border-radius: 12px; background: #f8f9fc; }
        .fact strong { display: block; margin-bottom: 4px; color: #0d1b3d; font-size: 22px; line-height: 1.2; }
        .fact span { color: #667794; font-size: 12px; }
        .description { margin: 24px 0 0; padding: 17px 19px; border-radius: 12px; background: #f8f9fc; line-height: 1.7; overflow-wrap: anywhere; }
        h2 { display: flex; align-items: center; gap: 10px; margin: 28px 0 15px; font-size: 17px; }
        h2::before { width: 4px; height: 19px; border-radius: 4px; background: #c43730; content: ''; }
        .section { display: flex; align-items: flex-start; gap: 14px; padding: 18px; border: 1px solid #e0e6f0; border-radius: 12px; background: #fff; }
        .section + .section { margin-top: 10px; }
        .section-content { flex: 1; min-width: 0; }
        .number { display: grid; place-items: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; background: #f9ecec; color: #a32530; font-weight: 800; }
        .section-name { margin: 5px 0 9px; font-size: 15px; overflow-wrap: anywhere; }
        .section-meta { display: flex; flex-wrap: wrap; gap: 7px; color: #536680; font-size: 12px; }
        .section-meta span { padding: 5px 9px; border-radius: 999px; background: #f2f5fa; }
        .samples { width: 100%; margin-top: 17px; padding-top: 16px; border-top: 1px solid #e9edf5; }
        .samples-title { margin: 0 0 10px; color: #a32530; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: .03em; }
        .sample { padding: 14px 16px; border: 1px solid #e9edf5; border-radius: 10px; background: #fafbfe; line-height: 1.6; overflow-wrap: anywhere; }
        .sample + .sample { margin-top: 8px; }
        .sample-content { margin: 0; white-space: pre-line; }
        .choices { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px 12px; margin: 11px 0 0; padding-left: 22px; font-size: 13px; color: #52647e; }
        .choices li { padding-left: 2px; overflow-wrap: anywhere; }
        .empty { margin: 12px 0 0; color: #667794; font-size: 13px; line-height: 1.5; }
        @media (max-width: 600px) { .hero { padding: 22px 20px; } .body { padding: 20px; } .hero::after { right: -145px; } .facts { grid-template-columns: repeat(2, minmax(0, 1fr)); } .choices { grid-template-columns: 1fr; } .section { padding: 14px; gap: 10px; } }
    </style>
</head>
<body>
    <main class="page">
        <article class="card">
            <header class="hero">
                <div class="kicker">
                    <span class="type">Thông tin đề thi</span>
                    <span class="course">{{ $course->ten }}</span>
                </div>
                <h1>{{ $exam->title }}</h1>
                @if($exam->exam_code ?? null)
                    <p class="exam-code">Mã đề: {{ $exam->exam_code }}</p>
                @endif
            </header>
            <div class="body">
            <p class="notice">Câu hỏi bên dưới chỉ là mẫu tham khảo cố định, không phải đề sẽ được rút khi thi. Trang này không hiển thị đáp án đúng, không nhận bài làm và không tạo lượt thi.</p>

            <div class="facts">
                <div class="fact"><strong>{{ (int) $exam->duration_minutes }}</strong><span>Phút làm bài</span></div>
                <div class="fact"><strong>{{ $sections->count() }}</strong><span>Phần thi</span></div>
                <div class="fact"><strong>{{ $questionCount }}</strong><span>Câu hỏi theo cấu hình</span></div>
                <div class="fact"><strong>{{ (float) $exam->total_score }}</strong><span>Tổng điểm</span></div>
            </div>

            @if($exam->description)
                <p class="description">{!! nl2br(e($exam->description)) !!}</p>
            @endif

            <h2>Cấu trúc đề thi</h2>
            @forelse($sections as $index => $section)
                <div class="section">
                    <div class="number">{{ $index + 1 }}</div>
                    <div class="section-content">
                        <h3 class="section-name">{{ $section->section_name }}</h3>
                        <div class="section-meta">
                            <span>{{ (int) $section->question_count }} câu hỏi</span>
                            @if($section->duration_minutes)
                                <span>{{ (int) $section->duration_minutes }} phút</span>
                            @endif
                            @if($section->section_score)
                                <span>{{ (float) $section->section_score }} điểm</span>
                            @endif
                        </div>
                        @if($section->sampleQuestions->isNotEmpty())
                            <div class="samples">
                                <p class="samples-title">Câu hỏi mẫu · Chỉ xem</p>
                                @foreach($section->sampleQuestions as $sampleIndex => $sample)
                                    <div class="sample">
                                        <p class="sample-content"><strong>Câu {{ $sampleIndex + 1 }}.</strong> {{ $sample['content'] }}</p>
                                        @if($sample['choices']->isNotEmpty())
                                            <ol class="choices" type="A">
                                                @foreach($sample['choices'] as $choice)
                                                    <li>{{ $choice['text'] }}</li>
                                                @endforeach
                                            </ol>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="empty">Chưa có câu hỏi mẫu công khai phù hợp với phần này.</p>
                        @endif
                    </div>
                </div>
            @empty
                <p class="empty">Đề thi chưa có thông tin phân chia theo phần.</p>
            @endforelse

            @if(isset($standaloneSamples) && $standaloneSamples->isNotEmpty())
                <div class="samples">
                    <p class="samples-title">Câu hỏi mẫu · Chỉ xem</p>
                    @foreach($standaloneSamples as $sampleIndex => $sample)
                        <div class="sample">
                            <p class="sample-content"><strong>Câu {{ $sampleIndex + 1 }}.</strong> {{ $sample['content'] }}</p>
                            @if($sample['choices']->isNotEmpty())
                                <ol class="choices" type="A">
                                    @foreach($sample['choices'] as $choice)
                                        <li>{{ $choice['text'] }}</li>
                                    @endforeach
                                </ol>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
            </div>
        </article>
    </main>
</body>
</html>
