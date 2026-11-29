<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $homework->ten }} — Xem trước bài tập</title>
    <style>
        :root { color-scheme: light; }
        * { box-sizing: border-box; }
        body { margin: 0; background: #f4f6fb; color: #14213d; font-family: system-ui, -apple-system, sans-serif; }
        .preview-page { width: 100%; min-height: 100vh; }
        .preview-card { min-height: 100vh; overflow: hidden; background: #fff; }
        .preview-header { position: relative; overflow: hidden; padding: 28px 30px; background: linear-gradient(115deg, #0d1b3d 10%, #26325b 66%, #a72e39 140%); color: #fff; }
        .preview-header::after { position: absolute; top: -85px; right: -45px; width: 250px; height: 250px; border: 1px solid rgba(255,255,255,.14); border-radius: 50%; box-shadow: 0 0 0 32px rgba(255,255,255,.035), 0 0 0 70px rgba(255,255,255,.025); content: ''; pointer-events: none; }
        .preview-header > * { position: relative; z-index: 1; }
        .preview-kicker { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 12px; }
        .preview-type { display: inline-flex; align-items: center; gap: 8px; padding: 6px 10px; border: 1px solid rgba(255,255,255,.22); border-radius: 999px; background: rgba(255,255,255,.12); font-size: 11px; font-weight: 800; letter-spacing: .04em; text-transform: uppercase; }
        .preview-type::before { width: 7px; height: 7px; border-radius: 50%; background: #ffb8a5; content: ''; }
        .preview-course { color: #d3dcf1; font-size: 12px; font-weight: 600; overflow-wrap: anywhere; }
        h1 { max-width: 700px; margin: 0; font-size: clamp(22px, 3vw, 30px); line-height: 1.35; overflow-wrap: anywhere; }
        .preview-subtitle { margin: 9px 0 0; color: #d3dcf1; font-size: 13px; }
        .preview-content { padding: 26px 30px 30px; }
        .preview-note { display: flex; align-items: flex-start; gap: 10px; margin: 0 0 24px; padding: 12px 14px; border: 1px solid #dbe8f9; border-radius: 12px; background: #f1f6fd; color: #315581; font-size: 13px; line-height: 1.55; }
        .preview-note::before { display: grid; flex: 0 0 19px; place-items: center; width: 19px; height: 19px; border-radius: 50%; background: #dceafd; color: #225993; font-size: 12px; font-weight: 800; content: 'i'; }
        .preview-section + .preview-section { margin-top: 26px; padding-top: 24px; border-top: 1px solid #e9edf5; }
        h2 { display: flex; align-items: center; gap: 10px; margin: 0 0 15px; font-size: 16px; line-height: 1.4; }
        h2::before { width: 4px; height: 18px; border-radius: 4px; background: #c43730; content: ''; }
        .preview-text { margin: 0; line-height: 1.75; overflow-wrap: anywhere; }
        .preview-description { padding: 17px 19px; border-radius: 12px; background: #f8f9fc; }
        .preview-item { display: flex; gap: 13px; padding: 15px 16px; border: 1px solid #e0e6f0; border-radius: 12px; background: #fff; }
        .preview-item + .preview-item { margin-top: 10px; }
        .preview-item-number { display: grid; flex: 0 0 30px; place-items: center; width: 30px; height: 30px; border-radius: 9px; background: #f9ecec; color: #a32530; font-size: 13px; font-weight: 800; }
        .preview-item-content { min-width: 0; flex: 1; }
        .preview-item a { color: #9f2835; font-weight: 700; overflow-wrap: anywhere; text-decoration: none; }
        .preview-item a:hover, .preview-item a:focus-visible { text-decoration: underline; }
        .preview-muted { margin-top: 7px; color: #667794; font-size: 13px; line-height: 1.6; overflow-wrap: anywhere; }
        .preview-file { color: #a32530; font-size: 20px; line-height: 1; }
        @media (max-width: 600px) { .preview-header { padding: 22px 20px; } .preview-content { padding: 20px; } .preview-header::after { right: -145px; } }
    </style>
</head>
<body>
    <main class="preview-page">
        <article class="preview-card">
            <header class="preview-header">
                <div class="preview-kicker">
                    <span class="preview-type">Bài tập về nhà</span>
                    <span class="preview-course">{{ $course->ten }}</span>
                </div>
                <h1>{{ $homework->ten }}</h1>
                <p class="preview-subtitle">Xem trước nội dung bài tập</p>
            </header>
            <div class="preview-content">
            <p class="preview-note">Bản xem trước chỉ để tham khảo. Bạn không thể nộp bài hoặc lưu kết quả tại đây.</p>

            @if($homework->mo_ta)
                <section class="preview-section">
                    <h2>Nội dung bài tập</h2>
                    <p class="preview-text preview-description">{!! nl2br(e($homework->mo_ta)) !!}</p>
                </section>
            @endif

            @if($items->isNotEmpty())
                <section class="preview-section">
                    <h2>Yêu cầu thực hiện</h2>
                    @foreach($items as $index => $item)
                        <div class="preview-item">
                            <span class="preview-item-number">{{ $index + 1 }}</span>
                            <div class="preview-item-content">
                                <div class="preview-text">{!! nl2br(e($item->noi_dung)) !!}</div>
                                @if($item->ghi_chu)
                                    <div class="preview-muted">{{ $item->ghi_chu }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if($questions->isNotEmpty())
                <section class="preview-section">
                    <h2>Câu hỏi</h2>
                    @foreach($questions as $index => $question)
                        <div class="preview-item">
                            <span class="preview-item-number">{{ $index + 1 }}</span>
                            <div class="preview-item-content preview-text">{!! nl2br(e($question->content_snapshot ?? '')) !!}</div>
                        </div>
                    @endforeach
                </section>
            @endif

            @if($materials->isNotEmpty())
                <section class="preview-section">
                    <h2>Tài liệu đính kèm</h2>
                    @foreach($materials as $material)
                        <div class="preview-item">
                            <span class="preview-file" aria-hidden="true">▤</span>
                            <div class="preview-item-content">
                                <a href="{{ $material['url'] }}" target="_blank" rel="noopener noreferrer">{{ $material['name'] }}</a>
                                @if($material['note'])
                                    <div class="preview-muted">{{ $material['note'] }}</div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </section>
            @endif
            </div>
        </article>
    </main>
</body>
</html>
