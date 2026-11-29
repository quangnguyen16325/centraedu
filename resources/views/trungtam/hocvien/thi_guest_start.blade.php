@extends("center.frontend_master")
@section("title", "Chọn phần trước khi thi — " . $exam->title)
@section("content")
@php
    use App\Constants\KiemTraCuoiHocPhanConstants;
    use Illuminate\Support\Str;

    $sections = collect($startConfig['sections'] ?? []);
    $durationOptions = collect($startConfig['duration_options'] ?? []);
    $defaultDuration = old('selected_duration_minutes', $startConfig['default_duration_minutes'] ?? ($exam->duration_minutes ?? 60));
    $isStudentMode = (bool) ($isStudentMode ?? false);
    $oldSections = collect(old('selected_section_codes', $sections->pluck('section_code')->all()));
    $hasSections = $sections->isNotEmpty();
    $allowsFlexibleSectionPick = (bool) ($startConfig['allows_flexible_section_pick'] ?? false);
    $isStrictFullMode = ($startConfig['public_practice_mode'] ?? 'strict_full') === 'strict_full';
    $defaultPracticeMode = $allowsFlexibleSectionPick && old('practice_mode') === 'section_pick' ? 'section_pick' : 'full';
    $groupedSections = $sections->groupBy(function ($section) {
        $skill = mb_strtolower(trim((string) ($section['skill_code'] ?? '')));

        return match ($skill) {
            'listening' => 'Listening',
            'reading' => 'Reading',
            'speaking' => 'Speaking',
            'writing' => 'Writing',
            default => 'Các phần khác',
        };
    });
    $shortDescription = trim(preg_replace('/\s+/u', ' ', (string) ($exam->description ?? '')));
    $hostBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $isEduraExamTheme = ($hostBrand['exam_theme'] ?? null) === 'edura';
    $examStickerUrl = $hostBrand['exam_sticker'] ?? config('site_assets.edura_exam_sticker');
    $isJftExam = KiemTraCuoiHocPhanConstants::JFT_FRAMEWORK_CODE === ($exam->framework_code ?? null);
    $isJftHero = $isEduraExamTheme && $isJftExam;
    $hasJlptTitle = 1 === preg_match('/\bJLPT\s*(N[1-5])\b/i', (string) $exam->title, $jlptTitleMatch);
    $isJlptHero = $isJftHero || ($isEduraExamTheme && $hasJlptTitle);
    $jlptLevel = $isJftHero ? 'Basic' : ($isJlptHero ? strtoupper($jlptTitleMatch[1]) : null);
    $heroTitle = e((string) $exam->title);
    if ($isEduraExamTheme && !$isJlptHero) {
        $mascotUrl = e($examStickerUrl);
        $heroTitle = preg_replace_callback('/N[1-5]/i', function ($match) use ($mascotUrl) {
            return '<span class="pgx-hero-level"><img src="'.$mascotUrl.'" alt="" width="92" height="92">'.$match[0].'</span>';
        }, $heroTitle);
    }
    $fullModeTip = $isJftExam ? 'Bạn sẽ làm toàn bộ đề JFT-Basic trong một lượt.' : 'Đang ở chế độ làm full đề ngay.';
    $fullStartLabel = $isJftExam ? 'Bắt đầu thi JFT-Basic' : 'Thi ngay toàn bộ đề';
@endphp

<style>
:root {
    --pgx-primary: var(--primary, #dc2626);
    --pgx-primary-dark: var(--primary-dark, #991b1b);
    --pgx-primary-rgb: 220, 38, 38;
}
.pgx-wrap.is-edura-exam {
    --pgx-primary: #b71c1c;
    --pgx-primary-dark: #831923;
    --pgx-primary-rgb: 183, 28, 28;
}
.pgx-wrap.is-jft-exam {
    --pgx-primary: var(--primary, #dc2626);
    --pgx-primary-dark: var(--primary-dark, #991b1b);
    --pgx-primary-rgb: var(--primary-rgb, 220, 38, 38);
}
.pgx-wrap { max-width: 1080px; margin: 28px auto; padding: 0 16px; }
.pgx-hero { background: linear-gradient(135deg, var(--pgx-primary), var(--pgx-primary-dark)); border-radius: 28px; padding: 32px; color: #fff; box-shadow: 0 22px 50px rgba(var(--pgx-primary-rgb),.15); margin-bottom: 24px; }
.pgx-hero h2 { margin: 0 0 10px; font-size: 32px; font-weight: 900; letter-spacing: -.03em; }
.pgx-hero p { margin: 0; max-width: 760px; opacity: .88; line-height: 1.8; font-size: 15px; }
.pgx-hero-desc { margin-top: 14px; max-width: 760px; padding: 14px 16px; border-radius: 18px; background: rgba(255,255,255,.12); border: 1px solid rgba(255,255,255,.16); color: rgba(255,255,255,.96); font-size: 14px; line-height: 1.8; }
.pgx-hero-desc strong { color: #fef08a; }
.pgx-hero-copy { min-width: 0; }
.pgx-hero-content.is-edura-layout { display: grid; grid-template-columns: minmax(0, 1fr) 390px; gap: 28px; align-items: center; }
.pgx-hero-level { display: inline-block; position: relative; isolation: isolate; }
.pgx-hero-level img { position: absolute; z-index: -1; top: 50%; left: 50%; width: 92px; height: 92px; max-width: none; object-fit: contain; opacity: .35; transform: translate(-43%, -50%); pointer-events: none; }
.pgx-hero-facts { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); align-items: center; padding: 14px 8px; border: 1px solid #f4e3e3; border-radius: 18px; background: rgba(255,255,255,.86); }
.pgx-hero-fact { display: flex; align-items: center; gap: 8px; min-width: 0; padding: 0 10px; color: #42516a; font-size: 11px; line-height: 1.4; font-weight: 650; }
.pgx-hero-fact + .pgx-hero-fact { border-left: 1px solid #e5e7eb; }
.pgx-hero-fact i { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; flex: 0 0 32px; border-radius: 50%; background: #fce7e7; color: #b71c1c; font-size: 13px; }
.pgx-hero-message { margin: 18px 0 20px; padding: 22px 26px; border-radius: 20px; background: #fff9e8; border: 1px solid #f3d995; box-shadow: 0 12px 30px rgba(105, 74, 18, .06); color: #473b25; }
.pgx-hero-message-title { display: flex; align-items: center; gap: 10px; margin-bottom: 12px; color: #8a5515; font-size: 15px; font-weight: 850; }
.pgx-hero-message p { margin: 0; color: #473b25; font-size: 14px; line-height: 1.75; }
.pgx-hero-message p + p { margin-top: 10px; }
.pgx-card .pgx-hero-message { margin: 0 0 18px; padding: 18px 20px; border-radius: 16px; box-shadow: none; }
.pgx-card .pgx-hero-message p { font-size: 13px; line-height: 1.65; }
.pgx-wrap.is-edura-exam .pgx-card .pgx-hero-message { display: grid; grid-template-columns: 34px minmax(0, 1fr); gap: 12px; align-items: start; margin-bottom: 0; padding: 12px 14px; }
.pgx-hero-message-icon { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: #ffedbe; color: #b66a09; font-size: 16px; }
.pgx-wrap.is-edura-exam .pgx-hero-message-title { margin-bottom: 5px; font-size: 14px; }
.pgx-wrap.is-edura-exam .pgx-card .pgx-hero-message p { font-size: 13px; line-height: 1.5; }
.pgx-wrap.is-edura-exam .pgx-hero-message p + p { margin-top: 5px; }
.pgx-wrap.is-jft-exam .pgx-hero-message { display: grid; grid-template-columns: 34px minmax(0, 1fr); gap: 12px; align-items: start; background: #f8fafc; border-color: #e2e8f0; }
.pgx-wrap.is-jft-exam .pgx-hero-message p { color: #334155; }
.pgx-wrap.is-jft-exam .pgx-hero-message-title { color: #0f172a; }
.pgx-wrap.is-jft-exam .pgx-hero-message-icon,
.pgx-wrap.is-jft-exam .pgx-hero-fact i { background: rgba(var(--pgx-primary-rgb), .08); color: var(--pgx-primary-dark); }
.pgx-wrap.is-jft-exam .pgx-jlpt-title span { color: var(--pgx-primary-dark); }
.pgx-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 22px; align-items: start; }
.pgx-card { background: #fff; border: 1px solid #e2e8f0; border-radius: 24px; padding: 24px; box-shadow: 0 14px 32px rgba(15,23,42,.06); }
.pgx-wrap.is-edura-exam .pgx-hero { padding: 26px 32px; margin-bottom: 18px; border: 1px solid #efd9d9; background: linear-gradient(110deg, #fff0f0, #ffffff 58%, #fff8f8); color: #101a32; box-shadow: 0 12px 28px rgba(29, 38, 58, .05); }
.pgx-wrap.is-edura-exam .pgx-hero h2 { color: #101a32; font-size: 30px; line-height: 1.25; }
.pgx-wrap.is-edura-exam .pgx-hero h2 .pgx-hero-level { color: #b71c1c; }
.pgx-wrap.is-edura-exam .pgx-hero-desc { max-width: none; margin-top: 8px; padding: 0; border: 0; background: transparent; color: #64748b; font-size: 14px; line-height: 1.6; }
.pgx-wrap.is-edura-exam .pgx-hero-desc strong { color: #a91920; }
.pgx-wrap.is-edura-exam .pgx-hero.is-jlpt-hero { position: relative; padding: 12px 24px 14px; border: 1px solid #f3d9dd; border-radius: 24px; background: linear-gradient(115deg, #fff0f2, #fff7f8 60%, #fff2f3); box-shadow: 0 14px 32px rgba(125, 35, 49, .06); }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-content { grid-template-columns: minmax(0, 1fr) minmax(0, 1.1fr); gap: 28px; }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-copy { position: relative; }
.pgx-jlpt-back { display: inline-flex; align-items: center; gap: 6px; margin-bottom: 4px; color: #41516b; font-size: 12px; font-weight: 700; text-decoration: none; }
.pgx-jlpt-back:hover { color: #b71c1c; }
.pgx-jlpt-eyebrow { margin-bottom: 2px; color: #52617a; font-size: 10px; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
.pgx-jlpt-identity { display: flex; align-items: center; gap: 14px; }
.pgx-jlpt-text { width: max-content; max-width: calc(100% - 126px); min-width: 0; flex: 0 1 auto; }
.pgx-jlpt-heading { min-width: 0; }
.pgx-wrap.is-edura-exam .is-jlpt-hero h2.pgx-jlpt-title { margin: 0; color: #0b1934; font-size: clamp(42px, 4.5vw, 56px); line-height: 1; font-weight: 900; letter-spacing: -.06em; white-space: nowrap; }
.pgx-jlpt-title span { color: #b71c1c; }
.pgx-jlpt-brand { display: block; width: 112px; height: 112px; flex: 0 0 112px; object-fit: contain; }
.pgx-jlpt-subtitle { min-width: 0; margin-top: 8px; overflow: hidden; color: #334155; font-size: 15px; font-weight: 750; line-height: 1.4; text-overflow: ellipsis; white-space: nowrap; }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-desc { display: flex; align-items: flex-start; gap: 12px; margin-top: 6px; color: #64748b; font-size: 13px; line-height: 1.45; }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-desc::before { content: ''; flex: 0 0 38px; height: 2px; margin-top: 9px; background: #cf202b; }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-facts { width: 100%; padding: 10px 8px; border: 0; border-radius: 16px; background: rgba(255,255,255,.9); box-shadow: 0 12px 35px rgba(29,38,58,.05); }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-fact { gap: 10px; padding: 0 14px; font-size: 12px; line-height: 1.4; }
.pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-fact i { width: 36px; height: 36px; flex-basis: 36px; }
.pgx-wrap.is-edura-exam .pgx-layout { grid-template-columns: minmax(0, 1fr) 340px; gap: 18px; align-items: start; }
.pgx-wrap.is-edura-exam .pgx-card { padding: 22px; border: 1px solid #e8edf4; border-radius: 22px; box-shadow: 0 14px 32px rgba(29, 38, 58, .06); }
.pgx-wrap.is-edura-exam .pgx-card--guide { padding: 22px; }
.pgx-title { margin: 0 0 18px; font-size: 18px; font-weight: 800; color: #0f172a; }
.pgx-wrap.is-edura-exam .pgx-title { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; font-size: 21px; }
.pgx-wrap.is-edura-exam .pgx-card--guide .pgx-title { gap: 10px; margin-bottom: 18px; font-size: 18px; }
.pgx-title-symbol { display: inline-flex; align-items: center; justify-content: center; width: 44px; height: 44px; flex: 0 0 44px; border-radius: 50%; background: #fce7e7; color: #b71c1c; font-size: 19px; }
.pgx-wrap.is-edura-exam .pgx-card--form .pgx-title-symbol { width: 40px; height: 40px; flex-basis: 40px; }
.pgx-wrap.is-edura-exam .pgx-card--guide .pgx-title-symbol { width: 36px; height: 36px; flex-basis: 36px; font-size: 16px; }
.pgx-error { margin-bottom: 16px; padding: 12px 14px; border-radius: 14px; background: #fff1f2; color: #be123c; border: 1px solid #fecdd3; font-size: 13px; font-weight: 600; }
.pgx-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.pgx-field { margin-bottom: 16px; }
.pgx-wrap.is-edura-exam .pgx-grid { column-gap: 14px; row-gap: 0; }
.pgx-wrap.is-edura-exam .pgx-field { margin-bottom: 12px; }
.pgx-wrap.is-edura-exam .pgx-input { height: 46px; }
.pgx-field.full { grid-column: 1 / -1; }
.pgx-label { display: block; font-size: 12px; font-weight: 800; color: #334155; margin-bottom: 7px; text-transform: uppercase; letter-spacing: .04em; }
.pgx-input, .pgx-select { width: 100%; height: 48px; border: 1.5px solid #cbd5e1; border-radius: 14px; padding: 0 14px; font-size: 14px; color: #0f172a; outline: none; transition: .2s; font-family: inherit; }
.pgx-input-wrap { position: relative; }
.pgx-wrap.is-edura-exam .pgx-input-wrap .pgx-input { padding-left: 42px; }
.pgx-input-icon { position: absolute; top: 50%; left: 15px; transform: translateY(-50%); color: #64748b; font-size: 15px; pointer-events: none; }
.pgx-input:focus, .pgx-select:focus { border-color: var(--pgx-primary); box-shadow: 0 0 0 3px rgba(var(--pgx-primary-rgb),.12); }
.pgx-help { margin-top: 6px; font-size: 12px; color: #64748b; line-height: 1.6; }
.pgx-field-error { margin-top: 6px; font-size: 12px; font-weight: 700; color: #be123c; }
.pgx-modes { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; align-items: stretch; }
.pgx-mode { display: flex; flex-direction: column; gap: 8px; width: 100%; min-height: 126px; border: 1.5px solid #dbe4f0; border-radius: 20px; background: #fff; padding: 18px; text-align: left; cursor: pointer; transition: .2s; font-family: inherit; }
.pgx-mode.is-active { border-color: var(--pgx-primary); background: rgba(var(--pgx-primary-rgb),.05); box-shadow: 0 14px 24px rgba(var(--pgx-primary-rgb),.12); }
.pgx-mode strong { display: block; font-size: 15px; color: #0f172a; margin-bottom: 0; }
.pgx-mode span { display: block; flex: 1; font-size: 13px; line-height: 1.7; color: #64748b; }
.pgx-wrap.is-edura-exam .pgx-modes { gap: 10px; margin-bottom: 12px; }
.pgx-wrap.is-edura-exam .pgx-mode { min-height: 112px; gap: 6px; padding: 14px; }
.pgx-meta-bar { display: flex; align-items: stretch; justify-content: space-between; gap: 14px; flex-wrap: wrap; margin-bottom: 18px; }
.pgx-mode-tip { display: inline-flex; align-items: center; gap: 8px; flex: 1 1 280px; min-height: 48px; padding: 10px 12px; border-radius: 14px; background: #f8fafc; border: 1px solid #e2e8f0; font-size: 13px; font-weight: 700; color: #334155; }
.pgx-wrap.is-edura-exam .pgx-mode-tip { border-color: #f8dede; background: #fff0f0; color: #a91920; }
.pgx-wrap.is-edura-exam .pgx-meta-bar { margin-bottom: 12px; }
.pgx-wrap.is-edura-exam .pgx-mode-tip { min-height: 42px; padding: 8px 12px; }
.pgx-group { margin-bottom: 18px; }
.pgx-group:last-child { margin-bottom: 0; }
.pgx-group h4 { margin: 0 0 10px; font-size: 15px; font-weight: 900; color: #0f172a; text-transform: uppercase; }
.pgx-section-panel[hidden] { display: none !important; }
.pgx-table { display: flex; flex-direction: column; gap: 12px; }
.pgx-row { display: grid; grid-template-columns: 52px minmax(0, 1fr); align-items: center; gap: 14px; border: 1px solid #fde68a; border-radius: 18px; background: linear-gradient(180deg, #fffdf5, #fff); padding: 14px; min-height: 88px; }
.pgx-row > div { padding: 0; }
.pgx-row__check { display: flex; justify-content: center; align-items: flex-start; padding-top: 6px; }
.pgx-row__check input { width: 15px; height: 15px; accent-color: var(--pgx-primary); }
.pgx-row__body { display: flex; flex-direction: column; gap: 8px; min-width: 0; }
.pgx-row__name { font-size: 15px; font-weight: 800; color: #1e293b; }
.pgx-row__desc { font-size: 12px; color: #64748b; line-height: 1.6; }
.pgx-row__meta { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
.pgx-chip { display: inline-flex; align-items: center; gap: 6px; padding: 6px 10px; border-radius: 999px; background: #fff; border: 1px solid #fed7aa; font-size: 11px; font-weight: 800; color: #b45309; text-transform: uppercase; letter-spacing: .03em; }
.pgx-submit { width: 100%; height: 54px; border: none; border-radius: 18px; background: linear-gradient(135deg, var(--pgx-primary), var(--pgx-primary-dark)); color: #fff; font-size: 15px; font-weight: 900; cursor: pointer; box-shadow: 0 16px 28px rgba(var(--pgx-primary-rgb),.25); font-family: inherit; }
.pgx-actions { display: flex; flex-direction: column; align-items: stretch; }
.pgx-actions .pgx-submit { order: 0; }
.pgx-actions .pgx-back { order: 1; }
.pgx-wrap.is-edura-exam .pgx-actions { flex-direction: row; align-items: center; justify-content: space-between; gap: 16px; margin-top: 16px; padding-top: 16px; border-top: 1px solid #e8edf4; }
.pgx-wrap.is-edura-exam .pgx-actions .pgx-back { order: 0; margin: 0; white-space: nowrap; }
.pgx-wrap.is-edura-exam .pgx-submit { order: 1; display: flex; align-items: center; justify-content: space-between; gap: 12px; width: min(100%, 360px); padding: 0 12px 0 20px; }
.pgx-submit-arrow { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; flex: 0 0 30px; border-radius: 50%; background: rgba(255,255,255,.2); }
.pgx-wrap.is-edura-exam .pgx-submit-arrow i { font-size: 12px; transition: transform .2s ease; }
.pgx-wrap.is-edura-exam .pgx-submit:hover .pgx-submit-arrow i { transform: translateX(3px); }
.pgx-note { margin-top: 14px; font-size: 13px; color: #64748b; line-height: 1.8; }
.pgx-side-list { display: flex; flex-direction: column; gap: 12px; }
.pgx-side-item { padding: 14px 16px; border-radius: 16px; background: #f8fafc; border: 1px solid #e2e8f0; }
.pgx-side-item strong { display: block; font-size: 13px; color: #0f172a; margin-bottom: 4px; }
.pgx-side-item span { font-size: 12px; color: #64748b; line-height: 1.6; }
.pgx-wrap.is-edura-exam .pgx-side-list { gap: 0; }
.pgx-wrap.is-edura-exam .pgx-side-item { position: relative; padding: 0 0 20px 44px; border: 0; border-radius: 0; background: transparent; }
.pgx-wrap.is-edura-exam .pgx-side-item:last-child { padding-bottom: 0; }
.pgx-wrap.is-edura-exam .pgx-side-item::before { content: attr(data-step); position: absolute; top: 0; left: 0; display: flex; align-items: center; justify-content: center; width: 28px; height: 28px; border-radius: 50%; background: #fce1e1; color: #b71c1c; font-size: 12px; font-weight: 800; }
.pgx-wrap.is-edura-exam .pgx-side-item:not(:last-child)::after { content: ''; position: absolute; top: 32px; bottom: -14px; left: 13px; width: 1px; background: #efd3d8; }
.pgx-wrap.is-edura-exam .pgx-side-item strong { display: block; margin: 0 0 5px; color: #a91920; font-size: 14px; line-height: 1.4; }
.pgx-wrap.is-edura-exam .pgx-side-item span { display: block; color: #64748b; font-size: 13px; line-height: 1.6; }
.pgx-after-exam { margin-top: 18px; padding-top: 18px; border-top: 1px solid #e8edf4; }
.pgx-after-exam-panel { padding: 15px; border: 1px solid #e8edf4; border-radius: 16px; background: #f8fafc; }
.pgx-wrap.is-edura-exam .pgx-after-exam-panel { padding: 0; border: 0; border-radius: 0; background: transparent; }
.pgx-after-exam-title { display: flex; align-items: center; gap: 10px; margin-bottom: 14px; color: #334155; font-size: 14px; font-weight: 800; }
.pgx-after-exam-title i { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border-radius: 50%; background: #fff2d6; color: #b8730b; }
.pgx-after-exam-list { display: grid; gap: 10px; margin: 0; padding: 0; list-style: none; }
.pgx-after-exam-list li { display: flex; align-items: flex-start; gap: 9px; color: #64748b; font-size: 13px; line-height: 1.5; }
.pgx-after-exam-list i { display: inline-flex; align-items: center; justify-content: center; width: 19px; height: 19px; flex: 0 0 19px; margin-top: 1px; border-radius: 50%; background: #fce1e1; color: #b71c1c; font-size: 10px; }
.pgx-back { display: inline-flex; align-items: center; gap: 8px; margin-top: 18px; color: #64748b; text-decoration: none; font-size: 13px; font-weight: 700; }
@media (max-width: 900px) {
    .pgx-layout, .pgx-wrap.is-edura-exam .pgx-layout { grid-template-columns: 1fr; }
    .pgx-hero-content.is-edura-layout { grid-template-columns: 1fr; gap: 18px; }
    .pgx-hero-facts { max-width: 510px; }
    .pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-content { grid-template-columns: 1fr; gap: 16px; }
}
@media (max-width: 640px) {
    .pgx-grid { grid-template-columns: 1fr; }
    .pgx-wrap { padding: 0 10px; }
    .pgx-hero, .pgx-card { padding: 20px 18px; }
    .pgx-hero h2 { font-size: 24px; }
    .pgx-wrap.is-edura-exam .pgx-hero { padding: 20px 18px; }
    .pgx-wrap.is-edura-exam .pgx-hero h2 { font-size: 22px; }
    .pgx-hero-level img { width: 68px; height: 68px; }
    .pgx-hero-facts { grid-template-columns: 1fr; gap: 10px; padding: 12px; }
    .pgx-hero-fact { padding: 0; font-size: 12px; }
    .pgx-hero-fact + .pgx-hero-fact { border-left: 0; }
    .pgx-wrap.is-edura-exam .pgx-hero.is-jlpt-hero { padding: 14px 16px; border-radius: 20px; }
    .pgx-jlpt-identity { gap: 8px; }
    .pgx-jlpt-text { max-width: calc(100% - 80px); }
    .pgx-wrap.is-edura-exam .is-jlpt-hero h2.pgx-jlpt-title { font-size: clamp(30px, 10vw, 48px); }
    .pgx-jlpt-brand { width: 72px; height: 72px; flex-basis: 72px; }
    .pgx-jlpt-subtitle { font-size: 14px; }
    .pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-facts { max-width: none; grid-template-columns: 1fr; gap: 0; }
    .pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-fact { padding: 9px 12px; }
    .pgx-wrap.is-edura-exam .is-jlpt-hero .pgx-hero-fact + .pgx-hero-fact { border-top: 1px solid #e5e7eb; }
    .pgx-wrap.is-edura-exam .pgx-card { padding: 18px; }
    .pgx-wrap.is-edura-exam .pgx-actions { flex-direction: column; align-items: stretch; }
    .pgx-wrap.is-edura-exam .pgx-actions .pgx-submit { order: 0; width: 100%; }
    .pgx-wrap.is-edura-exam .pgx-actions .pgx-back { order: 1; margin-top: 12px; }
    .pgx-modes { grid-template-columns: 1fr; }
    .pgx-meta-bar { flex-direction: column; align-items: stretch; }
    .pgx-mode-tip { width: 100%; justify-content: center; }
    .pgx-row { grid-template-columns: 42px minmax(0, 1fr); padding: 14px 12px; }
    .pgx-card .pgx-hero-message p { font-size: 14px; }
    .pgx-wrap.is-edura-exam .pgx-card .pgx-hero-message { grid-template-columns: 30px minmax(0, 1fr); gap: 10px; }
    .pgx-hero-message-icon { width: 30px; height: 30px; font-size: 14px; }
}
</style>

<div @class(['pgx-wrap', 'is-edura-exam' => $isEduraExamTheme, 'is-jft-exam' => $isJftExam])>
    <div class="pgx-hero{{ $isJlptHero ? ' is-jlpt-hero' : '' }}">
        <div class="pgx-hero-content{{ $isEduraExamTheme ? ' is-edura-layout' : '' }}">
            <div class="pgx-hero-copy">
                @if($isJlptHero)
                    <a href="{{ $backUrl }}" class="pgx-jlpt-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Quay lại</a>
                    <div class="pgx-jlpt-eyebrow">{{ $isJftHero ? 'Kỳ thi tiếng Nhật cơ bản' : 'Kỳ thi năng lực tiếng Nhật' }}</div>
                    <div class="pgx-jlpt-identity">
                        <div class="pgx-jlpt-text">
                            <div class="pgx-jlpt-heading">
                                <h2 class="pgx-jlpt-title" aria-label="{{ $exam->title }}">{{ $isJftHero ? 'JFT' : 'JLPT' }} <span>{{ $jlptLevel }}</span></h2>
                            </div>
                            <div class="pgx-jlpt-subtitle" title="{{ $exam->title }}">{{ $exam->title }}</div>
                        </div>
                        <img class="pgx-jlpt-brand" src="{{ $examStickerUrl }}" alt="Linh vật {{ $hostBrand['mascot_name'] ?? 'Eduura' }} Cố lên" width="112" height="112">
                    </div>
                @else
                    <h2>{!! $heroTitle !!}</h2>
                @endif
                @if($isJlptHero)
                    <div class="pgx-hero-desc">{{ $shortDescription !== '' ? Str::limit($shortDescription, 220) : 'Hãy chuẩn bị thật tốt và làm bài với tâm thế tốt nhất!' }}</div>
                @elseif($shortDescription !== '')
                    <div class="pgx-hero-desc">
                        <strong>Mô tả bài thi:</strong> {{ Str::limit($shortDescription, 220) }}
                    </div>
                @endif
            </div>
            @if($isEduraExamTheme)
                <div class="pgx-hero-facts" aria-label="Thông tin bài thi">
                    <div class="pgx-hero-fact"><i class="{{ $isJlptHero ? 'fa-solid fa-bolt' : 'fa-regular fa-clock' }}" aria-hidden="true"></i><span>{{ $isJlptHero ? 'Thử sức trước kỳ thi' : $defaultDuration.' phút làm bài' }}</span></div>
                    <div class="pgx-hero-fact">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                        <span>
                            @if($isJftExam)
                                {{ $allowsFlexibleSectionPick ? 'Chọn phần luyện JFT-Basic' : 'Cấu trúc đề JFT-Basic' }}
                            @elseif($isJlptHero)
                                {{ $allowsFlexibleSectionPick ? 'Tự chọn phần muốn luyện' : 'Bám sát cấu trúc JLPT' }}
                            @else
                                {{ $allowsFlexibleSectionPick ? 'Chọn phần muốn thi' : 'Làm toàn bộ đề' }}
                            @endif
                        </span>
                    </div>
                    <div class="pgx-hero-fact"><i class="fa-solid fa-bullseye" aria-hidden="true"></i><span>{{ $isJlptHero ? ($allowsFlexibleSectionPick ? 'Đánh giá theo phần đã chọn' : 'Đánh giá kết quả bài làm') : ($allowsFlexibleSectionPick ? 'Chấm điểm theo phần đã chọn' : 'Chấm điểm trên toàn bộ đề') }}</span></div>
                </div>
            @endif
        </div>
    </div>

    <div class="pgx-layout">
        <div class="pgx-card pgx-card--form">
            <h3 class="pgx-title">@if($isEduraExamTheme)<span class="pgx-title-symbol" aria-hidden="true"><i class="fa-solid fa-file-lines"></i></span>@endif Thiết lập bài thi</h3>

            @if($errors->any())
                <div class="pgx-error">{{ $errors->first() }}</div>
            @endif

            <form action="{{ $startUrl }}" method="POST" id="guestStartForm">
                @csrf
                <input type="hidden" name="practice_mode" id="practiceMode" value="{{ $defaultPracticeMode }}">

                @unless($isStudentMode)
                    <div class="pgx-grid">
                        <div class="pgx-field full">
                            <label class="pgx-label">Họ tên</label>
                            <div class="pgx-input-wrap">
                                @if($isEduraExamTheme)<i class="pgx-input-icon fa-regular fa-user" aria-hidden="true"></i>@endif
                                <input class="pgx-input" type="text" name="ho_ten" value="{{ old('ho_ten') }}" required>
                            </div>
                        </div>
                        <div class="pgx-field">
                            <label class="pgx-label">Số điện thoại</label>
                            <div class="pgx-input-wrap">
                                @if($isEduraExamTheme)<i class="pgx-input-icon fa-solid fa-phone" aria-hidden="true"></i>@endif
                                <input
                                    class="pgx-input"
                                    type="tel"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    inputmode="numeric"
                                    autocomplete="tel-national"
                                    maxlength="10"
                                    pattern="^0[0-9]{9}$"
                                    placeholder="0901234567"
                                    required>
                            </div>
                            <div class="pgx-help">Nhập đúng 10 chữ số, bắt đầu bằng 0.</div>
                            @error('phone')
                                <div class="pgx-field-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="pgx-field">
                            <label class="pgx-label">Email</label>
                            <div class="pgx-input-wrap">
                                @if($isEduraExamTheme)<i class="pgx-input-icon fa-regular fa-envelope" aria-hidden="true"></i>@endif
                                <input class="pgx-input" type="email" name="email" value="{{ old('email') }}" required>
                            </div>
                        </div>
                    </div>
                @endunless

                @if($hasSections && $allowsFlexibleSectionPick)
                    <div class="pgx-modes">
                        <button type="button" class="pgx-mode {{ $defaultPracticeMode === 'full' ? 'is-active' : '' }}" data-practice-mode="full">
                            <strong>Thi ngay toàn bộ đề</strong>
                            <span>Vào thẳng giao diện làm full đề. Phù hợp khi bạn muốn làm đủ toàn bộ phần trong một lượt trên điện thoại.</span>
                        </button>
                        <button type="button" class="pgx-mode {{ $defaultPracticeMode === 'section_pick' ? 'is-active' : '' }}" data-practice-mode="section_pick">
                            <strong>Chọn phần để luyện</strong>
                            <span>Mở danh sách phần theo dạng trượt dọc để bạn tự tick phần muốn làm trước khi bắt đầu.</span>
                        </button>
                    </div>
                @endif

                <input type="hidden" name="selected_duration_minutes" value="{{ $defaultDuration }}">
                <div class="pgx-meta-bar">
                    <div class="pgx-mode-tip" id="practiceModeTip" data-full-label="{{ $fullModeTip }}" style="width: 100%;">
                        <i class="fa-solid fa-circle-play" aria-hidden="true"></i>
                        <span>{{ $defaultPracticeMode === 'section_pick' ? 'Đang ở chế độ chọn phần trước khi bắt đầu.' : $fullModeTip }}</span>
                    </div>
                </div>

                @if($hasSections)
                    <div id="sectionPickPanel" class="pgx-section-panel" {{ $defaultPracticeMode === 'section_pick' ? '' : 'hidden' }}>
                    @foreach($groupedSections as $groupName => $items)
                        <div class="pgx-group">
                            <h4>{{ $groupName }}</h4>
                            <div class="pgx-table">
                                @foreach($items as $section)
                                    <label class="pgx-row">
                                        <div class="pgx-row__check">
                                            <input
                                                type="checkbox"
                                                name="selected_section_codes[]"
                                                value="{{ $section['section_code'] }}"
                                                class="pgx-section-checkbox"
                                                {{ $oldSections->contains($section['section_code']) || $oldSections->isEmpty() ? 'checked' : '' }}>
                                        </div>
                                        <div class="pgx-row__body">
                                            <div class="pgx-row__name">{{ $section['section_name'] }}</div>
                                            <div class="pgx-row__desc">Tick phần này nếu bạn muốn hệ thống chỉ mở các câu thuộc phần tương ứng.</div>
                                            <div class="pgx-row__meta">
                                                <span class="pgx-chip"><i class="fa-solid fa-list-ol"></i> {{ $section['question_count'] }} câu</span>
                                                @if(($section['duration_minutes'] ?? 0) > 0)
                                                    <span class="pgx-chip"><i class="fa-solid fa-clock"></i> {{ $section['duration_minutes'] }} phút</span>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                    </div>
                    @if($isStrictFullMode && !$isJftExam)
                        <div class="pgx-note" style="margin-bottom:18px">
                            Chế độ hiện tại là <strong>bắt buộc làm trọn vẹn cả đề</strong>: bạn sẽ làm toàn bộ các phần bên trên.
                        </div>
                    @endif
                @else
                    <div class="pgx-note" style="margin-bottom:18px">
                        Đề này chưa có cấu trúc phần riêng, hệ thống sẽ cho bạn làm toàn bộ đề.
                    </div>
                @endif

                @if($isJftExam)
                    <div class="pgx-hero-message" role="note" aria-label="Chuẩn bị thi JFT-Basic">
                        <div class="pgx-hero-message-icon" aria-hidden="true"><i class="fa-solid fa-headphones"></i></div>
                        <div>
                            <div class="pgx-hero-message-title">Chuẩn bị thi JFT-Basic</div>
                            <p>
                                @if($groupedSections->has('Listening'))
                                    Hãy kiểm tra loa hoặc tai nghe trước khi bắt đầu phần nghe.
                                @endif
                                Đọc kỹ hướng dẫn của từng phần và theo dõi thời gian hiển thị khi làm bài.
                            </p>
                        </div>
                    </div>
                @elseif($isEduraExamTheme)
                    <div class="pgx-hero-message" role="note" aria-label="Nhắc nhở trước khi thi">
                        <div class="pgx-hero-message-icon" aria-hidden="true"><i class="fa-solid fa-lightbulb"></i></div>
                        <div>
                            <div class="pgx-hero-message-title">Nhắc nhở trước khi thi</div>
                            <p>Còn ít ngày nữa là đến kỳ thi rồi.</p>
                            <p>Bài thi thử này là buổi tập dượt quan trọng nhất của bạn. Hãy dành trọn thời gian và tâm lý như đang ngồi trong phòng thi thật, vì kết quả hôm nay sẽ cho bạn và sensei biết chính xác cần ôn gì để đỗ ngay lần này.</p>
                            <p>Chúc bạn làm bài thật tốt nhé.</p>
                        </div>
                    </div>
                @endif

                <div class="pgx-actions">
                    <a href="{{ $backUrl }}" class="pgx-back">
                        <i class="fa-solid fa-arrow-left"></i> Quay lại
                    </a>
                    <button type="submit" class="pgx-submit" id="startExamButton">
                        <span data-start-label data-full-label="{{ $fullStartLabel }}">{{ $defaultPracticeMode === 'section_pick' ? 'Bắt đầu với các phần đã chọn' : $fullStartLabel }}</span>
                        @if($isEduraExamTheme)<span class="pgx-submit-arrow" aria-hidden="true"><i class="fa-solid fa-arrow-right"></i></span>@endif
                    </button>
                </div>
            </form>
        </div>

        <aside class="pgx-card pgx-card--guide">
            <h3 class="pgx-title">@if($isEduraExamTheme)<span class="pgx-title-symbol" aria-hidden="true"><i class="fa-solid fa-book-open"></i></span>@endif Hướng dẫn thi</h3>
            <div class="pgx-side-list">
                <div class="pgx-side-item" data-step="1">
                    <strong>@unless($isEduraExamTheme)1. @endunless{{ $allowsFlexibleSectionPick ? 'Chọn phần muốn thi' : 'Làm toàn bộ đề' }}</strong>
                    <span>
                        {{ $allowsFlexibleSectionPick
                            ? 'Bạn có thể bỏ chọn các phần không muốn làm. Hệ thống sẽ chỉ mở những phần đã chọn.'
                            : 'Hệ thống sẽ mở toàn bộ phần đã cấu hình và không cho bỏ bớt từng phần trong chế độ này.' }}
                    </span>
                </div>
                <div class="pgx-side-item" data-step="2">
                    <strong>@unless($isEduraExamTheme)2. @endunless{{ $allowsFlexibleSectionPick ? 'Chấm điểm theo phần đã chọn' : 'Chấm điểm trên toàn bộ đề' }}</strong>
                    <span>
                        {{ $allowsFlexibleSectionPick
                            ? 'Kết quả sẽ được tính trên tập câu hỏi thuộc các phần bạn đã chọn trước khi bắt đầu.'
                            : 'Kết quả sẽ được tính trên toàn bộ câu hỏi thuộc đề thi này.' }}
                    </span>
                </div>
            </div>
            @if($isEduraExamTheme)
                <div class="pgx-after-exam">
                    <div class="pgx-after-exam-panel">
                        <div class="pgx-after-exam-title"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Sau khi hoàn thành</div>
                        <ul class="pgx-after-exam-list">
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Bài làm của bạn được ghi nhận</span></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Xem điểm và phân tích khi kết quả được công bố</span></li>
                            <li><i class="fa-solid fa-check" aria-hidden="true"></i><span>Theo dõi lịch sử làm bài để cải thiện</span></li>
                        </ul>
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const practiceModeInput = document.getElementById('practiceMode');
    const practiceModeTip = document.getElementById('practiceModeTip');
    const modeButtons = Array.from(document.querySelectorAll('[data-practice-mode]'));
    const checkboxes = Array.from(document.querySelectorAll('.pgx-section-checkbox'));
    const form = document.getElementById('guestStartForm');
    const sectionPanel = document.getElementById('sectionPickPanel');
    const startButton = document.getElementById('startExamButton');
    const startButtonLabel = startButton ? startButton.querySelector('[data-start-label]') : null;
    const phoneInput = form ? form.querySelector('input[name="phone"]') : null;
    const phonePattern = /^0[0-9]{9}$/;

    function isSectionPickMode() {
        return practiceModeInput && practiceModeInput.value === 'section_pick';
    }

    function syncSectionState() {
        const enabled = isSectionPickMode();

        if (sectionPanel) {
            sectionPanel.hidden = !enabled;
        }

        checkboxes.forEach(function (checkbox) {
            checkbox.disabled = !enabled;
        });

        modeButtons.forEach(function (button) {
            button.classList.toggle('is-active', button.dataset.practiceMode === (practiceModeInput ? practiceModeInput.value : 'full'));
        });

        if (practiceModeTip) {
            practiceModeTip.querySelector('i').className = enabled ? 'fa-solid fa-list-check' : 'fa-solid fa-circle-play';
            practiceModeTip.querySelector('span').textContent = enabled
                ? 'Đang ở chế độ chọn phần trước khi bắt đầu.'
                : practiceModeTip.dataset.fullLabel;
        }

        if (startButtonLabel) {
            startButtonLabel.textContent = enabled ? 'Bắt đầu với các phần đã chọn' : startButtonLabel.dataset.fullLabel;
        }
    }

    modeButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            if (!practiceModeInput) {
                return;
            }

            practiceModeInput.value = button.dataset.practiceMode;
            syncSectionState();
        });
    });

    syncSectionState();

    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            this.value = this.value.replace(/\D+/g, '').slice(0, 10);
            this.setCustomValidity('');
        });

        phoneInput.addEventListener('invalid', function () {
            if (this.validity.valueMissing) {
                this.setCustomValidity('Vui lòng nhập số điện thoại.');

                return;
            }

            if (this.validity.patternMismatch) {
                this.setCustomValidity('Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng 0.');
            }
        });
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            if (phoneInput) {
                phoneInput.setCustomValidity('');

                if (!phonePattern.test(phoneInput.value)) {
                    event.preventDefault();
                    phoneInput.setCustomValidity('Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng 0.');
                    phoneInput.reportValidity();

                    return;
                }
            }

            if (!isSectionPickMode()) {
                return;
            }

            const selectedCount = checkboxes.filter(function (checkbox) {
                return checkbox.checked;
            }).length;

            if (checkboxes.length > 0 && selectedCount === 0) {
                event.preventDefault();
                alert('Vui lòng chọn ít nhất một phần trước khi bắt đầu.');
            }
        });
    }
});
</script>
@endsection
