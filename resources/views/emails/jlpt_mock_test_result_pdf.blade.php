@php
    $renderPdfHtml = static fn ($value): string => render_safe_html((string) ($value ?? ''));
    $reviewItems = $questionReviewItems ?? [];
    $needsKoreanFont = 'topik' === strtolower(trim((string) ($examFamily ?? '')));

    if (!$needsKoreanFont) {
        $hangulProbe = (string) ($studentName ?? '')
            . ' ' . (string) ($examLabel ?? '')
            . ' ' . implode(' ', array_keys($sectionScores ?? []))
            . ' ' . (string) json_encode($reviewItems, JSON_UNESCAPED_UNICODE);
        $needsKoreanFont = 1 === preg_match('/[\x{AC00}-\x{D7AF}\x{1100}-\x{11FF}\x{3130}-\x{318F}]/u', $hangulProbe);
    }
@endphp
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @font-face {
            font-family: "PdfNotoSansJP";
            font-style: normal;
            font-weight: 400;
            src: url("{{ public_path('fonts/NotoSansJP-VF.ttf') }}") format("truetype");
        }

        @font-face {
            font-family: "PdfNotoSansJP";
            font-style: normal;
            font-weight: 700;
            src: url("{{ public_path('fonts/NotoSansJP-VF.ttf') }}") format("truetype");
        }

        @if($needsKoreanFont)
        @font-face {
            font-family: "PdfNotoSansKR";
            font-style: normal;
            font-weight: 400;
            src: url("{{ public_path('fonts/NotoSansKR-VF.ttf') }}") format("truetype");
        }

        @font-face {
            font-family: "PdfNotoSansKR";
            font-style: normal;
            font-weight: 700;
            src: url("{{ public_path('fonts/NotoSansKR-VF.ttf') }}") format("truetype");
        }
        @endif

        @page {
            margin: 20px;
        }

        body {
            color: #1f2937;
            font-family: "PdfNotoSansJP", @if($needsKoreanFont)"PdfNotoSansKR", @endif DejaVu Sans, Arial, sans-serif;
            font-size: 11px;
            line-height: 1.42;
        }

        h1,
        h2,
        h3 {
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #4e2a30;
            margin-bottom: 14px;
            padding-bottom: 10px;
            text-align: center;
        }

        .logo {
            height: 46px;
            margin-bottom: 6px;
            object-fit: contain;
        }

        h1 {
            color: #4e2a30;
            font-size: 19px;
            text-transform: uppercase;
        }

        .subtitle {
            color: #64748b;
            margin-top: 4px;
        }

        .summary {
            background: #fbf7f7;
            border: 1px solid #e7d7da;
            margin-bottom: 12px;
            padding: 10px 12px;
        }

        .summary-row {
            margin-bottom: 4px;
        }

        .label {
            color: #475569;
            display: inline-block;
            font-weight: 700;
            width: 140px;
        }

        .score {
            color: #4e2a30;
            font-size: 18px;
            font-weight: 700;
        }

        table {
            border-collapse: collapse;
            margin-top: 8px;
            width: 100%;
        }

        th {
            background: #f3e9eb;
            color: #4e2a30;
            font-weight: 700;
            text-align: left;
        }

        th,
        td {
            border: 1px solid #eadde0;
            padding: 6px 8px;
            vertical-align: top;
        }

        .section-title {
            color: #4e2a30;
            font-size: 15px;
            margin: 14px 0 6px;
        }

        .mondai {
            background: #f8fafc;
            border: 1px solid #dbe3ea;
            margin: 10px 0 7px;
            padding: 8px 10px;
        }

        .mondai-name {
            color: #334155;
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 3px;
            text-transform: uppercase;
        }

        .group-header,
        .question {
            border: 1px solid #e2e8f0;
            margin-bottom: 8px;
            padding: 8px 10px;
        }

        .group-header {
            background: #f8fafc;
        }

        .question.correct {
            border-color: #86efac;
        }

        .question.incorrect {
            border-color: #fca5a5;
        }

        .question.pending {
            border-color: #cbd5e1;
        }

        .badge {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            margin-bottom: 5px;
            padding: 2px 7px;
            text-transform: uppercase;
        }

        .badge.correct {
            background: #dcfce7;
            color: #166534;
        }

        .badge.incorrect {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge.pending,
        .badge.group {
            background: #e2e8f0;
            color: #334155;
        }

        .question-title {
            color: #111827;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .question-num {
            background: #4e2a30;
            color: #fff;
            display: inline-block;
            font-size: 10px;
            height: 20px;
            line-height: 20px;
            margin-right: 6px;
            text-align: center;
            width: 20px;
        }

        .parent-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin: 6px 0 8px;
            padding: 8px;
        }

        .parent-label {
            color: #64748b;
            font-size: 9.5px;
            font-weight: 700;
            margin-bottom: 4px;
            text-transform: uppercase;
        }

        .option {
            border: 1px solid #e2e8f0;
            margin-bottom: 4px;
            padding: 5px 8px;
        }

        .option.correct {
            background: #f0fdf4;
            border-color: #86efac;
        }

        .option.wrong-selected {
            background: #fef2f2;
            border-color: #fca5a5;
        }

        .option-label {
            color: #4e2a30;
            font-weight: 700;
            margin-right: 5px;
        }

        .tag {
            display: inline-block;
            font-size: 9.5px;
            font-weight: 700;
            margin-left: 5px;
            padding: 1px 5px;
        }

        .tag.correct {
            background: #dcfce7;
            color: #166534;
        }

        .tag.selected {
            background: #e0f2fe;
            color: #075985;
        }

        .tag.wrong {
            background: #fee2e2;
            color: #991b1b;
        }

        .answer-grid {
            margin-top: 6px;
        }

        .answer-box {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            margin-bottom: 5px;
            padding: 6px 8px;
        }

        .answer-label {
            color: #64748b;
            display: block;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .right-text {
            color: #166534;
            font-weight: 700;
        }

        .wrong-text {
            color: #991b1b;
            font-weight: 700;
        }

        .explanation {
            background: #eef2ff;
            border: 1px dashed #a5b4fc;
            color: #3730a3;
            margin-top: 6px;
            padding: 7px 8px;
        }

        .note {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #475569;
            margin-top: 14px;
            padding: 10px;
        }

        .footer {
            border-top: 1px solid #e2e8f0;
            color: #64748b;
            font-size: 9.5px;
            margin-top: 14px;
            padding-top: 8px;
            text-align: center;
        }

    </style>
</head>
<body>

    <div class="header">
        @if(!empty($logoDataUri))
            <img class="logo" src="{{ $logoDataUri }}" alt="{{ $brandName }}">
        @endif
        <h1>Kết quả thi thử {{ $examLabel }}</h1>
        <div class="subtitle">{{ $brandName }} Tiếng Nhật - Ngày thi {{ $date }}</div>
    </div>

    <div class="summary">
        <div class="summary-row">
            <span class="label">Học viên</span>
            <strong>{!! $renderPdfHtml($studentName ?: 'Thí sinh tự do') !!}</strong>
        </div>
        <div class="summary-row">
            <span class="label">Trình độ dự thi</span>
            <strong>{{ $level }}</strong>
        </div>
        @if(!empty($resultBand))
            <div class="summary-row">
                <span class="label">Mức đạt</span>
                <strong>{{ $resultBand }}</strong>
            </div>
        @endif
        <div class="summary-row">
            <span class="label">Tổng điểm</span>
            <span class="score">{{ $totalScore }}</span>
        </div>
    </div>

    <h2 class="section-title">Điểm từng phần</h2>
    <table>
        <thead>
            <tr>
                <th>Phần thi</th>
                <th style="width:120px;">Điểm</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sectionScores as $sectionName => $score)
                <tr>
                    <td>{!! $renderPdfHtml($sectionName) !!}</td>
                    <td><strong>{{ $score }}</strong></td>
                </tr>
            @empty
                <tr>
                    <td colspan="2">Chưa có dữ liệu điểm từng phần.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <h2 class="section-title">Chi tiết bài làm và đáp án đúng</h2>

    @forelse($reviewItems as $item)
        @if(($item['kind'] ?? '') === 'group_header')
            <div class="group-header">
                <span class="badge group">Nhóm câu hỏi</span>
                <div>{!! $renderPdfHtml($item['content'] ?? '') !!}</div>
                @if(!empty($item['explanation']))
                    <div class="explanation">
                        <strong>Giải thích</strong><br>
                        {!! $renderPdfHtml($item['explanation']) !!}
                    </div>
                @endif
            </div>
            @continue
        @endif

        @if(!empty($item['mondai']))
            <div class="mondai">
                @if(!empty($item['mondai']['name']))
                    <div class="mondai-name">{!! $renderPdfHtml($item['mondai']['name']) !!}</div>
                @endif
                @if(!empty($item['mondai']['instructions']))
                    <div>{!! $renderPdfHtml($item['mondai']['instructions']) !!}</div>
                @endif
            </div>
        @endif

        <div class="question {{ $item['status'] ?? 'pending' }}">
            <span class="badge {{ $item['status'] ?? 'pending' }}">{{ $item['status_label'] ?? '' }}</span>

            @if(!empty($item['section_name']))
                <div style="color:#64748b;font-size:10px;font-weight:700;margin-bottom:4px;">{!! $renderPdfHtml($item['section_name']) !!}</div>
            @endif

            @if(!empty($item['parent']))
                <div class="parent-box">
                    <div class="parent-label">
                        {{ ($item['parent']['type'] ?? '') === 'DOC_DOAN_TRAC_NGHIEM' ? 'Đoạn văn' : 'Tư liệu nghe/đọc' }}
                    </div>
                    @if(!empty($item['parent']['content']))
                        <div>{!! $renderPdfHtml($item['parent']['content']) !!}</div>
                    @endif
                    @if(!empty($item['parent']['audio']))
                        <div><span class="answer-label">Audio</span>{{ $item['parent']['audio'] }}</div>
                    @endif
                    @if(!empty($item['parent']['image']))
                        <div><span class="answer-label">Hình ảnh</span>{{ $item['parent']['image'] }}</div>
                    @endif
                </div>
            @endif

            <div class="question-title">
                <span class="question-num">{{ $item['number'] }}</span>
                @if(($item['display_mode'] ?? '') === 'fill_blank')
                    {!! $renderPdfHtml($item['fill_content'] ?? $item['content'] ?? '') !!}
                @else
                    {!! $renderPdfHtml($item['content'] ?? '') !!}
                @endif
            </div>

            @if(($item['display_mode'] ?? '') === 'choice')
                @foreach($item['options'] ?? [] as $option)
                    <div class="option {{ $option['is_correct'] ? 'correct' : '' }} {{ $option['is_wrong_selected'] ? 'wrong-selected' : '' }}">
                        <span class="option-label">{{ $option['label'] }}.</span>
                        {!! $renderPdfHtml($option['content'] ?? '') !!}
                        @if($option['is_selected'])
                            <span class="tag selected">Bạn chọn</span>
                        @endif
                        @if($option['is_correct'])
                            <span class="tag correct">Đáp án đúng</span>
                        @endif
                        @if($option['is_wrong_selected'])
                            <span class="tag wrong">Chọn sai</span>
                        @endif
                    </div>
                @endforeach
            @elseif(($item['display_mode'] ?? '') === 'fill_blank')
                @foreach($item['fill_blanks'] ?? [] as $blank)
                    <div class="answer-box">
                        <span class="answer-label">Ô trống {{ $blank['index'] }}</span>
                        Bài làm:
                        <span class="{{ $blank['is_correct'] ? 'right-text' : 'wrong-text' }}">{!! $renderPdfHtml($blank['student'] ?: 'Chưa trả lời') !!}</span>
                        <br>
                        Đáp án đúng:
                        <span class="right-text">{!! $renderPdfHtml($blank['correct']) !!}</span>
                    </div>
                @endforeach
            @elseif(($item['display_mode'] ?? '') === 'matching')
                @foreach($item['matching_rows'] ?? [] as $row)
                    <div class="answer-box">
                        <span class="answer-label">{!! $renderPdfHtml($row['left']) !!}</span>
                        Bài làm:
                        <span class="{{ $row['is_correct'] ? 'right-text' : 'wrong-text' }}">{!! $renderPdfHtml($row['student'] ?: 'Chưa chọn') !!}</span>
                        <br>
                        Đáp án đúng:
                        <span class="right-text">{!! $renderPdfHtml($row['correct']) !!}</span>
                    </div>
                @endforeach
            @else
                <div class="answer-grid">
                    <div class="answer-box">
                        <span class="answer-label">Bài làm của học viên</span>
                        {!! $renderPdfHtml($item['student_answer_text'] ?: 'Chưa trả lời') !!}
                    </div>
                    <div class="answer-box">
                        <span class="answer-label">Đáp án đúng</span>
                        <span class="right-text">{!! $renderPdfHtml($item['correct_answer_text'] ?: 'Chưa có đáp án tự động') !!}</span>
                    </div>
                </div>
            @endif

            @if(!empty($item['explanation']))
                <div class="explanation">
                    <strong>Giải thích</strong><br>
                    {!! $renderPdfHtml($item['explanation']) !!}
                </div>
            @endif
        </div>
    @empty
        <div class="note">
            Chưa có dữ liệu chi tiết bài làm để hiển thị trong file PDF.
        </div>
    @endforelse

    <div class="note">
        Học viên có thể đối chiếu phần “Bạn chọn” với phần “Đáp án đúng” để xem lại bài làm và lên kế hoạch ôn tập các phần còn yếu.
    </div>

    <div class="footer">
        Website: {{ $brandWebsite }} - Facebook: https://www.facebook.com/tiengnhatdilamcungedura
    </div>
</body>
</html>
