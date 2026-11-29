@php
    use App\Common\Constant;

    $presentation = $resultPresentation ?? [];
    $hostBrand = config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [];
    $brandName = $hostBrand['name'] ?? 'Edura';
    $examSticker = $hostBrand['exam_sticker'] ?? config('site_assets.edura_exam_sticker');
    $examStickerLarge = $hostBrand['exam_sticker_large'] ?? config('site_assets.edura_exam_sticker_large');
    $jlpt = $presentation['jlpt'] ?? [];
    $isJft = (bool) ($presentation['is_jft_like'] ?? false);
    $jftBandLabel = data_get($jlpt, 'band.label');
    $status = $jlpt['status'] ?? ['tone' => 'warn'];
    $sectionSummary = collect($jlpt['section_summary'] ?? []);
    $skillSummary = collect($jlpt['skill_summary'] ?? []);
    $mondaiRows = collect($jlpt['mondai_rows'] ?? []);

    $participantName = $presentation['participant_name'] ?? 'Học viên';
    $submittedAtText = $presentation['submitted_at_text'] ?? now()->format('d/m/Y');
    $levelLabel = $jlpt['level_label'] ?? strtoupper((string) ($exam->level_code ?? 'JLPT'));
    $canShowImmediateResult = (bool) ($canShowImmediateResult ?? ((int) ($exam->publish_grade ?? 0) === 1));
    $otherExamUrl = $otherExamUrl ?? $homeUrl;

    $totalEarnedPoints = (float) ($result->earned_points ?? 0);
    $totalPoints = (float) ($result->total_points ?? $exam->total_score ?? Constant::JLPT_TOTAL_SCORE);
    $passPoints = (float) ($result->pass_points ?? ($exam->pass_points ?? 90));
    $scorePercent = $totalPoints > 0 ? round(($totalEarnedPoints / $totalPoints) * 100) : 0;
    $passProgressPercent = $passPoints > 0 ? min(100, round(($totalEarnedPoints / $passPoints) * 100)) : 0;

    $fmt = static fn ($value) => rtrim(rtrim(number_format((float) $value, 2, '.', ''), '0'), '.');
    $totalEarnedText = $fmt($totalEarnedPoints);
    $totalPointsText = $fmt($totalPoints);
    $passPointsText = $fmt($passPoints);

    $isPassed = ($status['tone'] ?? '') === 'safe' || ((bool) ($result->is_passed ?? false));
    $isPendingManualGrading = (bool) ($result->is_pending_manual_grading ?? false);

    $findSkillSummary = static function (string $skillKey, array $keywords) use ($sectionSummary, $skillSummary) {
        $exactSkill = $skillSummary->first(fn ($item) => (string) ($item['skill_key'] ?? '') === $skillKey);

        if ($exactSkill) {
            return $exactSkill;
        }

        return $sectionSummary->concat($skillSummary)->first(function ($item) use ($keywords) {
            $text = mb_strtolower(trim((string) (($item['section_code'] ?? '') . ' ' . ($item['section_name'] ?? '') . ' ' . ($item['skill_label'] ?? ''))));
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) return true;
            }
            return false;
        });
    };

    $normalizedLevelLabel = strtolower($levelLabel);
    $isN4orN5 = in_array($normalizedLevelLabel, ['n4', 'n5'], true);

    $tempCards = collect([
        ['icon' => 'fa-book-open', 'key' => 'knowledge', 'label' => 'Kiến thức ngôn ngữ', 'desc' => 'Từ vựng / Ngữ pháp', 'short' => 'Ngôn ngữ', 'keywords' => ['knowledge', 'moji', 'goi', 'bunpou', 'ngôn ngữ', 'ngữ pháp', 'từ vựng', 'chữ']],
        ['icon' => 'fa-book', 'key' => 'reading', 'label' => 'Đọc hiểu', 'desc' => 'Dokkai', 'short' => 'Đọc hiểu', 'keywords' => ['reading', 'dokkai', 'đọc']],
        ['icon' => 'fa-headphones', 'key' => 'listening', 'label' => 'Nghe hiểu', 'desc' => 'Choukai', 'short' => 'Nghe hiểu', 'keywords' => ['listening', 'choukai', 'nghe']],
    ])->map(function ($skill) use ($findSkillSummary) {
        $summary = $findSkillSummary($skill['key'], $skill['keywords']);
        $earned = (float) data_get($summary, 'earned_points', 0);
        $total = (float) data_get($summary, 'total_points', 60);

        return array_merge($skill, [
            'earned' => $earned,
            'total' => $total,
        ]);
    });

    $knowledgeEarned = 0.0;
    $knowledgeTotal = 0.0;
    $readingEarned = 0.0;
    $readingTotal = 0.0;
    $listeningEarned = 0.0;
    $listeningTotal = 0.0;

    $kCard = $tempCards->firstWhere('key', 'knowledge');
    if ($kCard) {
        $knowledgeEarned = $kCard['earned'];
        $knowledgeTotal = $kCard['total'];
    }
    $rCard = $tempCards->firstWhere('key', 'reading');
    if ($rCard) {
        $readingEarned = $rCard['earned'];
        $readingTotal = $rCard['total'];
    }
    $lCard = $tempCards->firstWhere('key', 'listening');
    if ($lCard) {
        $listeningEarned = $lCard['earned'];
        $listeningTotal = $lCard['total'];
    }

    $combinedEarned = $knowledgeEarned + $readingEarned;
    $combinedTotal = $knowledgeTotal + $readingTotal;

    if ($isN4orN5) {
        $scaledCombinedEarned = $combinedTotal > 0
            ? round(($combinedEarned / $combinedTotal) * 120, 2)
            : 0.0;

        $scaledListeningEarned = $listeningTotal > 0
            ? round(($listeningEarned / $listeningTotal) * 60, 2)
            : 0.0;

        $scaledKnowledgeEarned = $knowledgeTotal > 0
            ? round(($knowledgeEarned / $knowledgeTotal) * 60, 2)
            : 0.0;

        $scaledReadingEarned = $readingTotal > 0
            ? round(($readingEarned / $readingTotal) * 60, 2)
            : 0.0;
    } else {
        $scaledCombinedEarned = round($combinedEarned, 2);
        $scaledListeningEarned = round($listeningEarned, 2);
        $scaledKnowledgeEarned = round($knowledgeEarned, 2);
        $scaledReadingEarned = round($readingEarned, 2);
    }

    $skillCards = $tempCards->map(function ($skill) use (
        $isN4orN5,
        $scaledCombinedEarned,
        $scaledListeningEarned,
        $scaledKnowledgeEarned,
        $scaledReadingEarned,
        $fmt
    ) {
        $earned = $skill['earned'];
        $total = $skill['total'];

        if ($isN4orN5) {
            if (in_array($skill['key'], ['knowledge', 'reading'])) {
                $isCritical = $scaledCombinedEarned < 38;
                $warningText = "Tổng 2 phần dưới 38đ nên bị liệt (Hiện tại: " . $fmt($scaledCombinedEarned) . "/120đ)";
                $okText = "Tổng 2 phần đã đạt yêu cầu (Hiện tại: " . $fmt($scaledCombinedEarned) . "/120đ)";
            } else {
                $isCritical = $scaledListeningEarned < 19;
                $warningText = "Dưới 19đ (quy đổi) nên bị liệt phần này (Hiện tại: " . $fmt($scaledListeningEarned) . "/60đ)";
                $okText = "Đã vượt ngưỡng tối thiểu (Hiện tại: " . $fmt($scaledListeningEarned) . "/60đ)";
            }
        } else {
            if ($skill['key'] === 'knowledge') {
                $isCritical = $scaledKnowledgeEarned < 19;
                $warningText = "Dưới 19đ (quy đổi) nên bị liệt phần này (Hiện tại: " . $fmt($scaledKnowledgeEarned) . "/60đ)";
                $okText = "Đã vượt ngưỡng tối thiểu (Hiện tại: " . $fmt($scaledKnowledgeEarned) . "/60đ)";
            } elseif ($skill['key'] === 'reading') {
                $isCritical = $scaledReadingEarned < 19;
                $warningText = "Dưới 19đ (quy đổi) nên bị liệt phần này (Hiện tại: " . $fmt($scaledReadingEarned) . "/60đ)";
                $okText = "Đã vượt ngưỡng tối thiểu (Hiện tại: " . $fmt($scaledReadingEarned) . "/60đ)";
            } else {
                $isCritical = $scaledListeningEarned < 19;
                $warningText = "Dưới 19đ (quy đổi) nên bị liệt phần này (Hiện tại: " . $fmt($scaledListeningEarned) . "/60đ)";
                $okText = "Đã vượt ngưỡng tối thiểu (Hiện tại: " . $fmt($scaledListeningEarned) . "/60đ)";
            }
        }

        return array_merge($skill, [
            'earned_text' => $fmt($earned),
            'total_text' => $fmt($total),
            'percent' => $total > 0 ? round(($earned / $total) * 100) : 0,
            'is_critical' => $isCritical,
            'status' => $isCritical ? 'Liệt' : 'Đạt',
            'warning_text' => $warningText,
            'ok_text' => $okText,
        ]);
    });

    if ($isN4orN5) {
        $detailScoreCards = collect([
            [
                'icon' => 'fa-book-open',
                'label' => 'Ngôn ngữ & Đọc hiểu',
                'desc' => 'Từ vựng, chữ Hán, ngữ pháp & Đọc hiểu',
                'earned_text' => $fmt($scaledCombinedEarned),
                'total_text' => '120',
                'percent' => round(($scaledCombinedEarned / 120) * 100),
                'is_critical' => $scaledCombinedEarned <= 38,
                'status' => $scaledCombinedEarned <= 38 ? 'Liệt' : 'Đạt',
                'warning_text' => 'Điều kiện: phải đạt trên 38đ / 120đ',
                'ok_text' => 'Điều kiện: đã đạt trên 38đ / 120đ',
            ],
            [
                'icon' => 'fa-headphones',
                'label' => 'Nghe hiểu',
                'desc' => 'Choukai (Nghe hiểu)',
                'earned_text' => $fmt($scaledListeningEarned),
                'total_text' => '60',
                'percent' => round(($scaledListeningEarned / 60) * 100),
                'is_critical' => $scaledListeningEarned <= 19,
                'status' => $scaledListeningEarned <= 19 ? 'Liệt' : 'Đạt',
                'warning_text' => 'Điều kiện: phải đạt trên 19đ / 60đ',
                'ok_text' => 'Điều kiện: đã đạt trên 19đ / 60đ',
            ],
        ]);
    } else {
        $detailScoreCards = collect([
            [
                'icon' => 'fa-book-open',
                'label' => 'Kiến thức ngôn ngữ',
                'desc' => 'Từ vựng, chữ Hán & ngữ pháp',
                'earned_text' => $fmt($scaledKnowledgeEarned),
                'total_text' => '60',
                'percent' => round(($scaledKnowledgeEarned / 60) * 100),
                'is_critical' => $scaledKnowledgeEarned <= 19,
                'status' => $scaledKnowledgeEarned <= 19 ? 'Liệt' : 'Đạt',
                'warning_text' => 'Điều kiện: phải đạt trên 19đ / 60đ',
                'ok_text' => 'Điều kiện: đã đạt trên 19đ / 60đ',
            ],
            [
                'icon' => 'fa-book',
                'label' => 'Đọc hiểu',
                'desc' => 'Dokkai',
                'earned_text' => $fmt($scaledReadingEarned),
                'total_text' => '60',
                'percent' => round(($scaledReadingEarned / 60) * 100),
                'is_critical' => $scaledReadingEarned <= 19,
                'status' => $scaledReadingEarned <= 19 ? 'Liệt' : 'Đạt',
                'warning_text' => 'Điều kiện: phải đạt trên 19đ / 60đ',
                'ok_text' => 'Điều kiện: đã đạt trên 19đ / 60đ',
            ],
            [
                'icon' => 'fa-headphones',
                'label' => 'Nghe hiểu',
                'desc' => 'Choukai',
                'earned_text' => $fmt($scaledListeningEarned),
                'total_text' => '60',
                'percent' => round(($scaledListeningEarned / 60) * 100),
                'is_critical' => $scaledListeningEarned <= 19,
                'status' => $scaledListeningEarned <= 19 ? 'Liệt' : 'Đạt',
                'warning_text' => 'Điều kiện: phải đạt trên 19đ / 60đ',
                'ok_text' => 'Điều kiện: đã đạt trên 19đ / 60đ',
            ],
        ]);
    }

    if ($isJft) {
        $jftIcons = ['fa-language', 'fa-comments', 'fa-headphones', 'fa-book'];
        $detailScoreCards = $sectionSummary->values()->map(function ($section, $index) use ($fmt, $jftIcons) {
            $total = (float) ($section['total_points'] ?? 0);
            $earned = min($total, (float) ($section['earned_points'] ?? 0));
            $percent = $total > 0 ? round(($earned / $total) * 100) : 0;

            return [
                'icon' => $jftIcons[$index] ?? 'fa-book-open',
                'label' => (string) ($section['section_name'] ?? 'Phần thi'),
                'desc' => 'Phần ' . ($index + 1),
                'earned_text' => $fmt($earned),
                'total_text' => $fmt($total),
                'percent' => $percent,
                'is_critical' => false,
                'status' => $percent . '%',
                'warning_text' => '',
                'ok_text' => 'Tính vào tổng điểm, không có điểm liệt theo phần',
            ];
        });
    }

    $hasCriticalScore = $detailScoreCards->contains(fn ($skill) => (bool) ($skill['is_critical'] ?? false));

    $allSkillPointsZero = $skillCards->isNotEmpty() && $skillCards->every(fn ($skill) => (float) $skill['earned'] <= 0);
    $isBlankSubmission = !$isPendingManualGrading && (int) ($result->correct ?? 0) <= 0 && ($totalEarnedPoints <= 0 || $allSkillPointsZero);

    $weakKnowledgeGroups = $mondaiRows
        ->map(function ($row) {
            $questionCount = max(0, (int) ($row['question_count'] ?? 0));
            $correctCount = max(0, (int) ($row['correct_count'] ?? 0));
            $wrongCount = max(0, $questionCount - $correctCount);
            $wrongPercent = $questionCount > 0 ? round(($wrongCount / $questionCount) * 100) : 0;
            $name = trim((string) ($row['mondai_label'] ?? '')) ?: trim((string) ($row['section_name'] ?? 'Chuyên đề cần cải thiện'));
            $name = preg_replace('/^(Kiến thức ngôn ngữ|Đọc hiểu|Nghe hiểu)\s*[-:：]?\s*/ui', '', $name);
            return compact('name', 'questionCount', 'correctCount', 'wrongCount', 'wrongPercent');
        })
        ->filter(fn ($row) => $row['questionCount'] > 0)
        ->groupBy('name')
        ->map(function ($rows, $name) {
            $questionCount = $rows->sum('questionCount');
            $wrongCount = $rows->sum('wrongCount');
            $wrongPercent = $questionCount > 0 ? round(($wrongCount / $questionCount) * 100) : 0;
            return ['name' => $name, 'wrong_percent' => $wrongPercent, 'question_count' => $questionCount];
        })
        ->sortByDesc('wrong_percent')
        ->values();

    $weakest = $weakKnowledgeGroups->first();

@endphp

<style data-jlpt-result-image-like>
    @media (min-width: 721px) { .skill-card-grid.is-jft { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    .jlpt-rs{--green:#07945f;--green-2:#17b978;--mint:#eaf8f1;--mint-2:#f7fffb;--gold:#f5c243;--orange:#f28c38;--red:#dc2626;--text:#24423a;--muted:#6a817a;--line:#d7eadf;min-height:100vh;background:#fbfdfc;padding:22px 16px 46px;font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:var(--text)}
    .jlpt-rs *{box-sizing:border-box}.jlpt-wrap{max-width:1040px;margin:0 auto}.jlpt-top{display:flex;justify-content:flex-end;gap:12px;margin-bottom:14px}.jlpt-btn{height:42px;padding:0 17px;border-radius:12px;border:1px solid #dce7e2;background:#fff;color:#213d36;text-decoration:none;font-size:14px;font-weight:800;display:inline-flex;align-items:center;gap:8px;box-shadow:0 6px 16px rgba(15,23,42,.06);  font-family:Inter,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;}
    .result-card{background:#fff;border:1px solid #e0eee7;border-radius:14px;box-shadow:0 18px 45px rgba(15,23,42,.05);padding:0;overflow:hidden}.hero{position:relative;min-height:360px;border:1px solid #d6eadf;border-radius:14px;margin:0;background:linear-gradient(110deg,#fff9db 0%,#fffef8 48%,#f2fff9 100%);display:grid;grid-template-columns:260px minmax(0,1fr) 245px;gap:18px;align-items:center;padding:34px 22px;overflow:hidden}.hero.fail{background:linear-gradient(110deg,#fff3e6 0%,#fffaf6 48%,#f8fafc 100%);border-color:#fed7aa}.hero:before{content:"";position:absolute;inset:0;background:radial-gradient(circle at 6% 14%,rgba(245,194,67,.26) 0 3px,transparent 4px),radial-gradient(circle at 13% 25%,rgba(245,194,67,.32) 0 4px,transparent 5px),radial-gradient(circle at 76% 16%,rgba(23,185,120,.2) 0 2px,transparent 3px),radial-gradient(circle at 92% 68%,rgba(245,194,67,.28) 0 4px,transparent 5px);pointer-events:none}.hero:not(.fail):after{content:"✦ ✧ ✦";position:absolute;right:36px;top:26px;color:#7dd3fc;font-size:34px;letter-spacing:12px;opacity:.75;animation:firework 2.8s ease-in-out infinite}.hero.fail:after{content:""}@keyframes firework{50%{transform:scale(1.08);opacity:1}}
    .medal{position:relative;z-index:1;width:220px;margin:0 auto;display:flex;align-items:center;justify-content:center}.medal img{width:100%;height:auto;object-fit:contain}
    .hero-main{position:relative;z-index:2;text-align:center}.kicker{display:inline-flex;align-items:center;gap:8px;background:#e0f7ea;color:#0b7c55;border:1px solid #bdebd3;border-radius:999px;padding:8px 16px;font-size:13px;font-weight:950;text-transform:uppercase}.hero.fail .kicker{background:#ffedd5;color:#c2410c;border-color:#fed7aa}.main-title{margin:16px 0 10px;color:#07945f;font-size:38px;line-height:1.05;font-weight:950;letter-spacing:-.03em}.hero.fail .main-title{color:#ea580c}.ribbon{display:inline-block;position:relative;background:linear-gradient(90deg,#66d6a5,#0ca96d);color:#fff;padding:9px 24px;border-radius:4px;font-weight:900}.ribbon:before,.ribbon:after{content:"";position:absolute;top:0;border-top:19px solid transparent;border-bottom:19px solid transparent}.ribbon:before{left:-18px;border-right:18px solid #66d6a5}.ribbon:after{right:-18px;border-left:18px solid #0ca96d}.hero.fail .ribbon{background:linear-gradient(90deg,#fdba74,#fb923c)}.hero.fail .ribbon:before{border-right-color:#fdba74}.hero.fail .ribbon:after{border-left-color:#fb923c}
    .score-box{width:340px;max-width:100%;margin:22px auto 0;background:#fff;border:1px solid #d7e5df;border-radius:14px;padding:16px 20px;box-shadow:0 10px 22px rgba(15,23,42,.08)}.score-number{font-size:50px;font-weight:950;color:#078a59;line-height:1}.hero.fail .score-number{color:#ea580c}.score-number small{font-size:28px;color:#263f38;font-weight:800}.score-caption{margin-top:6px;color:#5d746e;font-weight:800}.progress-area{margin-top:12px;text-align:left}.progress-top{display:flex;justify-content:space-between;font-size:12px;font-weight:900;color:#9a3412;margin-bottom:6px}.progress-track{height:10px;background:#e5e7eb;border-radius:999px;overflow:hidden}.progress-fill{height:100%;background:linear-gradient(90deg,#fdba74,#f97316);border-radius:999px}.meta-box{position:relative;z-index:2;background:rgba(255,255,255,.84);border:1px solid #cfe4da;border-radius:14px;padding:18px;display:grid;gap:13px}.meta-row{display:flex;align-items:center;gap:10px;color:#39564e;font-size:13px;font-weight:700}.meta-row i{color:#07945f;width:18px}.hero.fail .meta-row i{color:#ea580c}.meta-row strong{margin-left:auto;color:#10251f;text-align:right}.message{margin:14px 0 0;border-radius:12px;border:1px solid #cdeedf;background:#effbf6;padding:18px 24px;display:flex;gap:16px;align-items:center}.message.fail{background:#fff7ed;border-color:#fed7aa}.message i{width:56px;height:56px;border-radius:50%;background:#18c686;color:#fff;display:inline-flex;align-items:center;justify-content:center;font-size:25px;box-shadow:0 10px 20px rgba(16,185,129,.2)}.message.fail i{background:#fb923c}.message strong{display:block;color:#135e45;margin-bottom:4px}.message.fail strong{color:#9a3412}.message p{margin:0;color:#36584f;font-weight:700;line-height:1.5}.message.fail p{color:#9a3412}
    .section-title{display:flex;align-items:center;justify-content:center;gap:18px;margin:24px 0 12px;color:#0a865a;font-weight:950;text-transform:uppercase}.section-title:before,.section-title:after{content:"";width:90px;height:1px;background:linear-gradient(90deg,transparent,#0a865a);position:relative}.section-title:before{box-shadow:72px 0 0 -70px #0a865a}.section-title:after{background:linear-gradient(90deg,#0a865a,transparent)}.score-table{width:100%;border-collapse:separate;border-spacing:0;border:1px solid #d7eadf;border-radius:12px;overflow:hidden;background:#fff;box-shadow:0 8px 22px rgba(15,23,42,.04)}.score-table th{background:#ddf3e7;color:#24624f;text-transform:uppercase;font-size:12px;font-weight:950;padding:14px 18px}.score-table td{padding:15px 18px;border-top:1px solid #e5f0eb;border-left:1px solid #edf4f1;vertical-align:middle}.score-table td:first-child,.score-table th:first-child{border-left:0}.skill-cell{display:flex;align-items:center;gap:14px;font-weight:900}.skill-cell i{font-size:25px;color:#247f76;width:30px}.skill-cell small{display:block;color:#6b817b;font-weight:700;margin-top:2px}.score-val{text-align:center;font-size:20px;font-weight:950;color:#078a59}.score-val.critical{color:#dc2626}.max-val{text-align:center;font-size:18px;font-weight:850}.status{text-align:center}.pill{display:inline-flex;align-items:center;justify-content:center;border-radius:10px;padding:8px 15px;background:#e7f8ef;color:#0b7c55;font-size:13px;font-weight:950}.pill.critical{background:#fee2e2;color:#b91c1c}.score-table tfoot td{font-weight:950}.score-table tfoot .pill{background:#10b981;color:#fff}.analysis-grid{display:grid;grid-template-columns:1.25fr .95fr;gap:18px}.panel{border:1px solid #dcebe3;border-radius:14px;background:#fff;padding:22px;box-shadow:0 8px 22px rgba(15,23,42,.04)}.panel h3{margin:0 0 16px;color:#0b895b;text-transform:uppercase;font-size:16px;font-weight:950}.radar-row{display:grid;grid-template-columns:1fr 210px;gap:16px;align-items:center}.radar-svg{width:100%;max-width:300px;margin:auto;display:block}.compare{border:1px solid #e4eee9;border-radius:12px;padding:15px;background:#fff}.compare h4{margin:0 0 12px;color:#0b895b;text-transform:uppercase;font-size:13px;font-weight:950}.compare-row{display:flex;justify-content:space-between;margin:9px 0;color:#415f56;font-size:13px;font-weight:800}.weak-badge{margin-top:16px;border:1px solid #fed7aa;background:#fff7ed;border-radius:12px;padding:13px 14px;display:flex;align-items:center;gap:12px;color:#c2410c;font-weight:950}.weak-badge i{font-size:25px}.legend{display:flex;gap:18px;margin-top:8px;justify-content:center;font-size:12px;color:#627b73;font-weight:700}.legend span{display:flex;align-items:center;gap:7px}.line-solid,.line-dash{width:34px;height:0;border-top:3px solid #07945f}.line-dash{border-top:2px dashed #a5b4ae}.weak-intro{font-size:13px;color:#57736b;line-height:1.6;margin-top:-5px}.tag{display:inline-block;background:#fff1e8;color:#7c3a12;border-radius:8px;padding:8px 12px;font-size:13px;font-weight:950;margin:10px 0}.example{margin:10px 0 0;padding-left:18px;color:#3d554f;font-size:13px;line-height:1.8}.example li strong{color:#0b895b}.more-link{display:flex;justify-content:space-between;align-items:center;color:#0b895b;text-decoration:none;font-weight:950;margin-top:14px}.blank{padding:18px;border:1px dashed #cbd5e1;border-radius:12px;background:#f8fafc;color:#475569;font-weight:800;line-height:1.7}.cta{margin-top:18px;border:1px solid #dcebe3;border-radius:14px;background:linear-gradient(180deg,#fbfffd,#fffaf0);padding:22px;text-align:center}.cta h3{margin:0 0 16px;color:#0b895b;font-size:17px;font-weight:950}.cta-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}.cta-item{min-height:84px;border-radius:12px;border:1px solid #dcebe3;background:#f0fbf4;color:#21443c;text-decoration:none;padding:15px;display:flex;align-items:center;justify-content:space-between;text-align:left;font-weight:900;line-height:1.3}.cta-item:nth-child(2){background:#f1f7ff}.cta-item:nth-child(3){background:#fff7e8}.cta-item .left{display:flex;align-items:center;gap:12px}.cta-item .icon{width:46px;height:46px;border-radius:10px;border:2px solid #2c8f77;background:white;color:#0b895b;display:inline-flex;align-items:center;justify-content:center;font-size:23px;flex-shrink:0}.cta-item:nth-child(3) .icon{color:#f97316;border-color:#f97316}.bottom-actions{display:flex;justify-content:center;gap:12px;margin-top:18px;flex-wrap:wrap}.bottom-actions .jlpt-btn{height:44px}.hidden-print{display:inline-flex}@media(max-width:900px){.hero{grid-template-columns:1fr;padding:26px 16px}.main-title{font-size:31px}.meta-box{max-width:360px;margin:0 auto}.analysis-grid,.radar-row,.cta-grid{grid-template-columns:1fr}.score-table{font-size:13px}.score-table th,.score-table td{padding:12px 10px}.section-title:before,.section-title:after{width:42px}.medal{width:160px;height:160px}.top{justify-content:center}}@media print{.hidden-print,.jlpt-top,.bottom-actions{display:none!important}.jlpt-rs{padding:0;background:#fff}.result-card{box-shadow:none;border:0}.hero,.panel,.score-table,.cta,.message{break-inside:avoid}}
    .cta-actions {margin-top: 16px;display: flex;justify-content: center;gap: 12px;flex-wrap:wrap}.cta-actions .jlpt-btn{justify-content:center}
    .skill-card-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:16px;margin:0 0 16px}.skill-card{border:1px solid #d7eadf;border-radius:18px;background:linear-gradient(180deg,#ffffff,#f8fffb);padding:20px;box-shadow:0 10px 24px rgba(15,23,42,.055);position:relative;overflow:hidden}.skill-card:before{content:"";position:absolute;inset:0 0 auto;height:5px;background:linear-gradient(90deg,#17b978,#07945f)}.skill-card.is-critical:before{background:linear-gradient(90deg,#fdba74,#ef4444)}.skill-card-head{display:flex;align-items:center;justify-content:space-between;gap:10px}.skill-icon{width:52px;height:52px;border-radius:16px;background:#e6f8ef;color:#087f5b;display:inline-flex;align-items:center;justify-content:center;font-size:24px}.skill-card.is-critical .skill-icon{background:#fff7ed;color:#ea580c}.skill-card h3{margin:16px 0 4px;color:#173f35;font-size:18px;font-weight:950}.skill-card p{margin:0 0 16px;color:#6b817b;font-size:13px;font-weight:750}.skill-score-line{display:flex;align-items:flex-end;gap:6px;margin-bottom:10px}.skill-score-line strong{font-size:34px;line-height:1;color:#078a59;font-weight:950}.skill-score-line strong.critical{color:#dc2626}.skill-score-line span{font-size:17px;font-weight:850;color:#475569;margin-bottom:3px}.mini-progress{height:9px;background:#e8f1ed;border-radius:999px;overflow:hidden}.mini-progress-fill{height:100%;border-radius:999px;background:linear-gradient(90deg,#22c55e,#07945f)}.skill-card.is-critical .mini-progress-fill{background:linear-gradient(90deg,#fb923c,#ef4444)}.skill-warning,.skill-ok{margin-top:12px;font-size:12px;font-weight:850;line-height:1.45}.skill-warning{color:#b91c1c}.skill-ok{color:#0b7c55}.total-summary-card{margin:12px 0 2px;border-radius:16px;border:1px solid #d7eadf;background:#f5fffa;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;gap:12px;font-weight:950}.total-summary-card strong{font-size:22px;color:#078a59}.total-summary-card em{font-style:normal;border-radius:999px;padding:8px 16px;background:#10b981;color:#fff}.total-summary-card.is-critical{background:#fff7ed;border-color:#fed7aa}.total-summary-card.is-critical strong{color:#ea580c}.total-summary-card.is-critical em{background:#ef4444}.radar-svg polygon:nth-of-type(4){filter:drop-shadow(0 4px 6px rgba(7,148,95,.18))}@media(max-width:900px){.skill-card-grid{grid-template-columns:1fr}.total-summary-card{align-items:flex-start;flex-direction:column}}
    @media print{@page{size:A4;margin:10mm}html,body{width:auto!important;margin:0!important;background:#fff!important;-webkit-print-color-adjust:exact;print-color-adjust:exact}.jlpt-rs{min-height:auto!important;padding:0!important;background:#fff!important}.jlpt-wrap{width:100%!important;max-width:none!important;margin:0!important}.result-card{overflow:visible!important;border:0!important;border-radius:0!important;box-shadow:none!important}.hidden-print,.jlpt-top,.bottom-actions,.cta-actions{display:none!important}.hero{grid-template-columns:130px minmax(0,1fr) 180px!important;gap:10px!important;min-height:0!important;padding:14px!important;border-radius:10px!important;overflow:hidden!important;break-inside:avoid;page-break-inside:avoid}.hero:after{display:none!important}.medal{width:120px!important}.kicker{padding:5px 10px!important;font-size:10px!important}.main-title{font-size:24px!important;line-height:1.08!important;margin:8px 0 6px!important;letter-spacing:0!important}.ribbon{max-width:100%!important;padding:6px 14px!important;font-size:11px!important;white-space:normal!important}.ribbon:before,.ribbon:after{display:none!important}.score-box{width:230px!important;margin:12px auto 0!important;padding:10px 12px!important;border-radius:10px!important;box-shadow:none!important}.score-number{font-size:32px!important}.score-number small{font-size:18px!important}.score-caption,.progress-top{font-size:10px!important}.meta-box{padding:10px!important;gap:7px!important;border-radius:10px!important}.meta-row{gap:6px!important;font-size:10.5px!important;line-height:1.35!important}.meta-row strong{max-width:105px!important;overflow-wrap:anywhere!important}.message{margin-top:8px!important;padding:10px 12px!important;gap:10px!important;border-radius:10px!important;break-inside:avoid;page-break-inside:avoid}.message i{width:34px!important;height:34px!important;font-size:16px!important;box-shadow:none!important}.message strong{font-size:11.5px!important}.message p{font-size:10.5px!important;line-height:1.4!important}.section-title{margin:14px 0 8px!important;gap:10px!important;font-size:12px!important;break-after:avoid;page-break-after:avoid}.section-title:before,.section-title:after{width:36px!important}.skill-card-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:8px!important;margin-bottom:8px!important}.skill-card{padding:12px!important;border-radius:10px!important;box-shadow:none!important;break-inside:avoid;page-break-inside:avoid}.skill-icon{width:34px!important;height:34px!important;border-radius:9px!important;font-size:16px!important}.skill-card h3{font-size:12px!important;margin:10px 0 3px!important;overflow-wrap:anywhere!important}.skill-card p,.skill-warning,.skill-ok{font-size:9.5px!important;line-height:1.35!important}.skill-score-line strong{font-size:24px!important}.skill-score-line span{font-size:12px!important}.pill{padding:5px 8px!important;border-radius:8px!important;font-size:10px!important}.total-summary-card{margin:8px 0!important;padding:10px 12px!important;border-radius:10px!important;font-size:11px!important;break-inside:avoid;page-break-inside:avoid}.total-summary-card strong{font-size:16px!important}.total-summary-card em{padding:5px 10px!important;font-size:10px!important}.analysis-grid{grid-template-columns:1fr!important;gap:8px!important}.panel{padding:12px!important;border-radius:10px!important;box-shadow:none!important;break-inside:avoid;page-break-inside:avoid}.panel h3{font-size:12px!important;margin-bottom:8px!important}.radar-row{grid-template-columns:minmax(0,1fr) 170px!important;gap:8px!important}.radar-svg{max-width:190px!important}.legend,.compare-row,.weak-intro,.example,.more-link{font-size:9.5px!important}.compare{padding:10px!important;border-radius:10px!important}.weak-badge{margin-top:8px!important;padding:8px!important;border-radius:10px!important;font-size:10px!important}.cta{margin-top:10px!important;padding:12px!important;border-radius:10px!important;break-inside:avoid;page-break-inside:avoid}.cta h3{font-size:12px!important;margin-bottom:8px!important}.cta-grid{grid-template-columns:repeat(3,minmax(0,1fr))!important;gap:8px!important}.cta-item{min-height:0!important;padding:10px!important;border-radius:10px!important;font-size:10px!important;line-height:1.25!important;overflow-wrap:anywhere!important}.cta-item .left{gap:8px!important}.cta-item .icon{width:30px!important;height:30px!important;border-radius:8px!important;font-size:14px!important;flex:0 0 30px!important}}
    .score-breakdown{display:grid;gap:12px}
    .score-breakdown__intro{margin:0 0 2px;color:#57736b;font-size:13px;line-height:1.5}
    .score-breakdown__item{padding:14px 16px;border:1px solid #e4eee9;border-radius:12px;background:#fbfefc}
    .score-breakdown__heading{display:flex;justify-content:space-between;align-items:baseline;gap:12px;color:#24423a;font-size:14px;font-weight:850}
    .score-breakdown__heading strong{flex:none;color:#078a59;font-size:20px;font-weight:950}
    .score-breakdown__item.is-critical .score-breakdown__heading strong{color:#c2410c}
    .score-breakdown__track{height:12px;margin-top:9px;border-radius:999px;background:#e5eee9;overflow:hidden}
    .score-breakdown__fill{display:block;height:100%;border-radius:inherit;background:#07945f}
    .score-breakdown__fill.is-critical{background:#ea8a33}
    .score-breakdown__points{margin-top:6px;color:#627b73;font-size:12px;font-weight:700}
    @media(max-width:600px){.score-breakdown__item{padding:12px}.score-breakdown__heading{font-size:13px}.score-breakdown__heading strong{font-size:18px}}
    @media print{.score-breakdown{gap:6px}.score-breakdown__intro,.score-breakdown__points{font-size:9.5px}.score-breakdown__item{padding:8px 10px;border-radius:8px;break-inside:avoid;page-break-inside:avoid}.score-breakdown__heading{font-size:10px}.score-breakdown__heading strong{font-size:12px}.score-breakdown__track{height:7px;margin-top:5px}}
    @media screen {
        body:has(.jlpt-rs){background:#fbfdfc}
        .result-card{padding:0 22px 30px}
        .hero{margin:0 -22px}
    }
    @media screen and (max-width:600px) {
        .result-card{padding:0 14px 24px}
        .hero{margin:0 -14px}
    }
</style>

<div class="jlpt-rs">
    <div class="jlpt-wrap">
        <div class="jlpt-top hidden-print">
            <a href="{{ $homeUrl }}" class="jlpt-btn"><i class="fa-solid fa-house"></i> Về trang chủ</a>
            <button type="button" class="jlpt-btn" onclick="window.print()"><i class="fa-solid fa-download"></i> Tải kết quả</button>
        </div>

        <div class="result-card">
            @if(!$canShowImmediateResult)
                <div class="blank">Hệ thống đã ghi nhận bài làm. Kết quả chi tiết sẽ được công bố sau.</div>
            @else
                <section class="hero {{ $isPassed ? 'pass' : 'fail' }}">
                    <div class="medal">
                        <img src="{{ $examStickerLarge }}"
                             srcset="{{ $examSticker }} 224w, {{ $examStickerLarge }} 440w"
                             sizes="220px" width="220" height="220" alt="{{ $brandName }}">
                    </div>

                    <div class="hero-main">
                        <div class="kicker"><i class="fa-solid fa-circle-check"></i> Kết quả thi</div>

                        @if($isBlankSubmission)
                            <h1 class="main-title">BÀI THI CHƯA<br>HOÀN THÀNH</h1>
                            <div class="ribbon">Hãy thử lại để có kết quả chính xác hơn</div>
                        @elseif($isPassed)
                            <h1 class="main-title">CHÚC MỪNG BẠN<br>ĐÃ VƯỢT QUA!</h1>
                            <div class="ribbon">{{ $isJft && $jftBandLabel ? 'Bạn đã đạt mức ' . $jftBandLabel : 'Xuất sắc! Bạn đã đạt mức an toàn' }}</div>
                        @else
                            <h1 class="main-title">CỐ GẮNG LÊN<br>MỘT CHÚT NỮA NHÉ!</h1>
                            <div class="ribbon">Cùng {{ $brandName }} cải thiện nhé!</div>
                        @endif

                        <div class="score-box">
                            <div class="score-number">
                                {{ $isBlankSubmission ? '--' : $totalEarnedText }} <small>/ {{ $totalPointsText }}</small>
                            </div>
                            <div class="score-caption">Tổng điểm</div>

                            @if(!$isPassed && !$isBlankSubmission)
                                <div class="progress-area">
                                    <div class="progress-top">
                                        <span>Mức độ đạt so với điểm đỗ</span>
                                        <strong>{{ $passProgressPercent }}%</strong>
                                    </div>
                                    <div class="progress-track"><div class="progress-fill" style="width:{{ $passProgressPercent }}%"></div></div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="meta-box">
                        <div class="meta-row"><i class="fa-solid fa-award"></i> Cấp độ thi <strong>{{ $levelLabel }}</strong></div>
                        @if($isJft && $jftBandLabel)
                            <div class="meta-row"><i class="fa-solid fa-medal"></i> Mức đạt <strong>{{ $jftBandLabel }}</strong></div>
                        @endif
                        <div class="meta-row"><i class="fa-solid fa-calendar-days"></i> Ngày thi <strong>{{ $submittedAtText }}</strong></div>
                        @if(!empty($exam->duration_minutes))
                            <div class="meta-row"><i class="fa-solid fa-clock"></i> Thời gian làm bài <strong>{{ $exam->duration_minutes }} phút</strong></div>
                        @endif
                        <div class="meta-row"><i class="fa-solid fa-user"></i> Họ và tên <strong>{{ $participantName }}</strong></div>
                        @if(!empty($attemptId))
                            <div class="meta-row"><i class="fa-solid fa-id-card"></i> Mã dự thi <strong>{{ mb_strtoupper($brandName) }}{{ $attemptId }}</strong></div>
                        @endif
                    </div>
                </section>

                @if($isBlankSubmission)
                    <div class="message fail">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <div>
                            <strong>Có vẻ bạn chưa làm bài hoặc nộp bài trống.</strong>
                            <p>Hãy thử lại để có kết quả đánh giá chính xác nhất nhé!</p>
                        </div>
                    </div>
                @else
                    <div class="message {{ $isPassed ? '' : 'fail' }}">
                        <i class="fa-solid {{ $isPassed ? 'fa-lightbulb' : 'fa-bullseye' }}"></i>
                        <div>
                            @if($isPassed)
                                <strong>Bạn đã vượt qua mức an toàn nhưng đừng chủ quan bạn nhé, đề thi thực tế có thể khó hơn nhiều.</strong>
                                <p>Hãy tiếp tục cố gắng luyện tập để đạt được kết quả tốt nhất cho kỳ thi sắp tới nhé!</p>
                            @else
                                <strong>Bạn đang gần tới mốc đỗ rồi.</strong>
                                <p>Hãy bắt đầu từ các vùng kiến thức yếu nhất bên dưới để cải thiện điểm nhanh hơn.</p>
                            @endif
                        </div>
                    </div>

                    <div class="section-title">Phần 2: Bảng điểm chi tiết</div>
                    <div class="skill-card-grid{{ $isJft ? ' is-jft' : '' }}">
                        @foreach($detailScoreCards as $skill)
                            <article class="skill-card {{ $skill['is_critical'] ? 'is-critical' : 'is-pass' }}">
                                <div class="skill-card-head">
                                    <span class="skill-icon"><i class="fa-solid {{ $skill['icon'] }}"></i></span>
                                    <span class="pill {{ $skill['is_critical'] ? 'critical' : '' }}">{{ $skill['status'] }}</span>
                                </div>
                                <h3>{{ $skill['label'] }}</h3>
                                <p>{{ $skill['desc'] }}</p>
                                <div class="skill-score-line">
                                    <strong class="{{ $skill['is_critical'] ? 'critical' : '' }}">{{ $skill['earned_text'] }}</strong>
                                    <span>/ {{ $skill['total_text'] }}</span>
                                </div>
                                <div class="mini-progress">
                                    <div class="mini-progress-fill" style="width:{{ min(100, $skill['percent']) }}%"></div>
                                </div>
                                @if($skill['is_critical'])
                                    <div class="skill-warning"><i class="fa-solid fa-triangle-exclamation"></i> {{ $skill['warning_text'] }}</div>
                                @else
                                    <div class="skill-ok"><i class="fa-solid fa-circle-check"></i> {{ $skill['ok_text'] }}</div>
                                @endif
                            </article>
                        @endforeach
                    </div>

                    <div class="total-summary-card {{ $isPassed ? 'is-pass' : 'is-critical' }}">
                        <span>Tổng điểm</span>
                        <strong>{{ $totalEarnedText }} / {{ $totalPointsText }}</strong>
                        <em>{{ $isJft && $jftBandLabel ? $jftBandLabel : ($isPassed ? 'Đạt' : ($hasCriticalScore ? 'Liệt' : 'Chưa đạt')) }}</em>
                    </div>

                    <div class="section-title">Phần 3: Phân tích kết quả</div>
                    <div class="analysis-grid">
                        <div class="panel">
                            <h3>Phân tích kết quả</h3>
                            <div class="score-breakdown" aria-label="Tỷ lệ điểm theo từng phần thi">
                                <p class="score-breakdown__intro">Tỷ lệ điểm đạt được trong từng phần thi</p>
                                @foreach($detailScoreCards as $skill)
                                    @php $percent = max(0, min(100, (int) $skill['percent'])); @endphp
                                    <div class="score-breakdown__item {{ $skill['is_critical'] ? 'is-critical' : '' }}">
                                        <div class="score-breakdown__heading">
                                            <span>{{ $skill['label'] }}</span>
                                            <strong>{{ $percent }}%</strong>
                                        </div>
                                        <div class="score-breakdown__track" role="progressbar" aria-label="{{ $skill['label'] }}" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100">
                                            <span class="score-breakdown__fill {{ $skill['is_critical'] ? 'is-critical' : '' }}" style="width: {{ $percent }}%"></span>
                                        </div>
                                        <div class="score-breakdown__points">{{ $skill['earned_text'] }} / {{ $skill['total_text'] }} điểm</div>
                                    </div>
                                @endforeach
                            </div>

                            @if($weakest)
                                <div class="weak-badge">
                                    <i class="fa-solid fa-triangle-exclamation"></i>
                                    <div>Vùng kiến thức yếu nhất<br><strong>{{ $weakest['name'] }}</strong></div>
                                </div>
                            @endif
                        </div>

                        <div class="panel">
                            <h3>Chi tiết kiến thức yếu</h3>
                            @if($weakKnowledgeGroups->isNotEmpty())
                                <p class="weak-intro">Dưới đây là nhóm kiến thức bạn cần cải thiện nhiều hơn.</p>
                                @php $firstWeak = $weakKnowledgeGroups->first(); @endphp
                                <div class="tag">{{ $firstWeak['name'] }}</div>
                                <ul class="example">
                                    @foreach($weakKnowledgeGroups->take(4) as $item)
                                        <li><strong>{{ $item['name'] }}</strong> — Sai {{ $item['wrong_percent'] }}%</li>
                                    @endforeach
                                </ul>
                                <a href="{{ $reviewUrl ?? $homeUrl }}" class="more-link">Xem thêm chi tiết <i class="fa-solid fa-arrow-right"></i></a>
                            @else
                                <div class="blank">Chưa có dữ liệu mondai để phân tích vùng kiến thức yếu.</div>
                            @endif
                        </div>
                    </div>

                    <div class="cta">
                        <h3>Nếu bạn muốn tăng thêm điểm cho kỳ thi thật? Hãy bắt đầu từ đây:</h3>

                            <div class="cta-grid">
                                <div class="cta-item">
                                    <span class="left">
                                        <span class="icon">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </span>
                                        Luyện lại ngay câu sai
                                    </span>
                                </div>

                        <div class="cta-item">
                            <span class="left">
                                <span class="icon">
                                    <i class="fa-solid fa-book-open"></i>
                                </span>
                                Học lại kiến thức trọng tâm
                            </span>
                        </div>

                            <div class="cta-item">
                                <span class="left">
                                    <span class="icon">
                                        <i class="fa-solid fa-envelope"></i>
                                    </span>
                                    Xem kết quả được gửi tới email của bạn
                                </span>
                            </div>
                        </div>

                        <div class="cta-actions">
                            <a href="{{ config('center_brand.exam_materials_url') }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="jlpt-btn jlpt-btn-primary">
                                Liên hệ ngay
                            </a>

                            <a href="{{ $otherExamUrl }}"
                            class="jlpt-btn">
                                Làm bài thi khác
                            </a>
                        </div>
                    </div>
                @endif
            @endif
        </div>

        <div class="bottom-actions hidden-print">
            <a href="{{ $homeUrl }}" class="jlpt-btn"><i class="fa-solid fa-house"></i> Về trang chủ</a>
        </div>
    </div>
</div>
