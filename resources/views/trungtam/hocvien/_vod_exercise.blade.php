{{--
  _vod_exercise.blade.php
  Partial: nhúng vào cuối mỗi bài giảng VOD.
  Usage: @include("trungtam.hocvien._vod_exercise", ["baigiangId" => $lesson->id])
  Loads quiz list via AJAX; shows inline quiz panel.
--}}
@php $hvBase = session("hvBase", "/hoc-vien"); @endphp
<div id="vod-exercise-zone" data-baigiang="{{ $baigiangId ?? 0 }}" style="margin-top:28px">

    {{-- Loading state --}}
    <div id="vod-ex-loading" style="text-align:center;padding:20px;display:none">
        <i class="fa fa-spinner fa-spin" style="color:#10b981;font-size:20px"></i>
        <span style="color:#64748b;font-size:13px;margin-left:8px">Dang tai bai kiem tra...</span>
    </div>

    {{-- Exercise list (hidden initially, populated by JS) --}}
    <div id="vod-ex-list" style="display:none"></div>

</div>

<style>
.vex-header{background:linear-gradient(135deg,#ecfdf5,#d1fae5);border:1.5px solid #a7f3d0;border-radius:14px;padding:16px 20px;display:flex;align-items:center;gap:12px;margin-bottom:12px}
.vex-icon{width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#10b981,#059669);display:flex;align-items:center;justify-content:center;color:#fff;font-size:18px;flex-shrink:0}
.vex-title{font-size:15px;font-weight:700;color:#065f46}
.vex-sub{font-size:12px;color:#6ee7b7}
.vex-card{background:#fff;border:1.5px solid #e2e8f0;border-radius:12px;padding:14px 18px;margin-bottom:10px;display:flex;align-items:center;gap:14px;transition:.15s}
.vex-card:hover{border-color:#a7f3d0;background:#f0fdf4}
.vex-card-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0}
.vex-card-info{flex:1;min-width:0}
.vex-card-title{font-size:13px;font-weight:700;color:#1e293b;margin-bottom:4px}
.vex-card-meta{font-size:11px;color:#94a3b8;display:flex;gap:10px;flex-wrap:wrap}
.vex-card-status{display:inline-flex;align-items:center;gap:4px;padding:2px 9px;border-radius:20px;font-size:10px;font-weight:700}
.vex-gm-auto{background:#d1fae5;color:#065f46}
.vex-gm-ai{background:#ede9fe;color:#5b21b6}
.vex-gm-gv{background:#dbeafe;color:#1e40af}
.vex-btn{padding:7px 16px;border-radius:9px;font-size:12px;font-weight:700;text-decoration:none;white-space:nowrap;display:inline-flex;align-items:center;gap:5px;transition:.15s}
.vex-btn-start{background:linear-gradient(135deg,#10b981,#059669);color:#fff}
.vex-btn-start:hover{box-shadow:0 4px 12px rgba(16,185,129,.3);color:#fff;text-decoration:none}
.vex-btn-done{background:#f1f5f9;color:#64748b}
.vex-btn-retry{background:#eff6ff;color:#2563eb}
.vex-btn-retry:hover{background:#dbeafe;color:#1e40af;text-decoration:none}
.vex-score-badge{background:#fef3c7;color:#d97706;padding:2px 9px;border-radius:10px;font-size:11px;font-weight:700}
</style>

<script>
(function() {
    var baigiangId = document.getElementById('vod-exercise-zone').dataset.baigiang;
    if (!baigiangId || baigiangId == 0) return;

    // Fire after video ends — or immediately if lessons page
    function loadExercises() {
        var zone = document.getElementById('vod-exercise-zone');
        var loading = document.getElementById('vod-ex-loading');
        var list = document.getElementById('vod-ex-list');
        loading.style.display = 'block';

        fetch('{{ $hvBase }}/vod-quiz/baigiang/' + baigiangId, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function(r) { return r.json(); })
        .then(function(data) {
            loading.style.display = 'none';
            if (!data.ok || !data.quizzes.length) return;

            var html = '<div class="vex-header">'
                + '<div class="vex-icon"><i class="fa fa-tasks"></i></div>'
                + '<div><div class="vex-title">Bai kiem tra sau bai giang</div>'
                + '<div class="vex-sub">' + data.quizzes.length + ' bai tap</div></div></div>';

            data.quizzes.forEach(function(q) {
                var done = q.da_lam > 0;
                var passed = done && q.best_score >= q.pass_score;
                var gmClass = q.grade_method === 'ai' ? 'vex-gm-ai' : (q.grade_method === 'gv' ? 'vex-gm-gv' : 'vex-gm-auto');
                var gmLabel = q.grade_method === 'ai' ? 'AI cham' : (q.grade_method === 'gv' ? 'GV cham' : 'Tu dong');
                var canRetry = !passed && (q.max_attempts <= 0 || q.da_lam < q.max_attempts);
                var iconBg = passed ? 'background:linear-gradient(135deg,#10b981,#059669)' : (done ? 'background:#f59e0b' : 'background:#6366f1');
                var iconFa = passed ? 'fa-check-circle' : (done ? 'fa-clock-o' : 'fa-play-circle');
                var btnHtml = passed
                    ? '<a href="'+ data.hvBase +'/vod-quiz/' + q.id + '" class="vex-btn vex-btn-done"><i class="fa fa-eye"></i> Xem lai</a>'
                    : (canRetry
                        ? '<a href="'+ data.hvBase +'/vod-quiz/' + q.id + '" class="vex-btn vex-btn-start"><i class="fa fa-play"></i> ' + (done ? 'Lam lai' : 'Bat dau') + '</a>'
                        : '<span class="vex-btn vex-btn-done"><i class="fa fa-ban"></i> Het luot</span>');

                html += '<div class="vex-card">'
                    + '<div class="vex-card-icon" style="' + iconBg + ';color:#fff"><i class="fa ' + iconFa + '"></i></div>'
                    + '<div class="vex-card-info">'
                    + '<div class="vex-card-title">' + q.title + '</div>'
                    + '<div class="vex-card-meta">'
                    + '<span><i class="fa fa-list"></i> ' + q.so_cau + ' cau</span>'
                    + '<span><i class="fa fa-star"></i> Dat: ' + q.pass_score + '/10</span>'
                    + '<span class="vex-card-status ' + gmClass + '"><i class="fa fa-magic"></i> ' + gmLabel + '</span>'
                    + (done ? '<span class="vex-score-badge">Diem cao: ' + parseFloat(q.best_score).toFixed(1) + '</span>' : '')
                    + '</div></div>'
                    + btnHtml
                    + '</div>';
            });

            list.innerHTML = html;
            list.style.display = 'block';
            zone.scrollIntoView({ behavior: 'smooth', block: 'start' });
        })
        .catch(function() { loading.style.display = 'none'; });
    }

    // Trigger on video end
    var videoEl = document.querySelector('video');
    if (videoEl) {
        videoEl.addEventListener('ended', loadExercises);
    } else {
        // No video player on this page — load immediately (e.g. text-only lesson)
        setTimeout(loadExercises, 800);
    }

    // Also expose globally for manual trigger
    window.loadVodExercises = loadExercises;
})();
</script>