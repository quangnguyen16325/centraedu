@extends("center.frontend_master")

@section("title", "Kết quả bài thi — " . $exam->title)

@section("styles")
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;700;900&display=swap');

        :root {
            --pr-primary: #1d4ed8;
            --pr-primary-dark: #1e3a8a;
            --pr-success: #10b981;
            --pr-danger: #f43f5e;
            --pr-warning: #f59e0b;
            --pr-glass: rgba(255, 255, 255, 0.9);
            --pr-radius: 24px;
            --to-primary: #1d4ed8;
            --to-primary-dark: #1e3a8a;
            --to-secondary: #38bdf8;
            --to-bg: #f8fafc;
            --to-radius: 20px;
            --pr-font-family: "Inter", "Noto Sans", "Noto Sans JP", "Segoe UI", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", Arial, sans-serif;
            --pr-serif-font-family: "Noto Serif JP", "Noto Sans JP", serif;
            --pr-content-font-size: 16px;
            --pr-content-line-height: 1.7;
        }

        * { box-sizing: border-box; }
        .pr-page {
            margin: 0;
            font-family: var(--pr-font-family);
            color: #1e293b;
            background: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            overflow-x: hidden;
            position: relative;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            -webkit-text-size-adjust: 100%;
            text-size-adjust: 100%;
        }

        .pr-page.review-mode {
            display: block;
            padding: 0;
        }

        .bg-elements {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }

        .bg-mesh {
            position: absolute;
            inset: 0;
            background: 
                radial-gradient(circle at 80% 10%, rgba(29, 78, 216, 0.08) 0%, transparent 40%),
                radial-gradient(circle at 10% 90%, rgba(56, 189, 248, 0.08) 0%, transparent 40%);
            filter: blur(80px);
        }

        .bg-pattern {
            position: absolute;
            inset: 0;
            background-image: radial-gradient(#e2e8f0 1px, transparent 1px);
            background-size: 32px 32px;
            opacity: 0.4;
        }

        .pr-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 900px;
        }

        .pr-container.review-mode {
            max-width: 1280px;
            margin: 0 auto;
            padding: 32px 20px 48px;
        }

        .pr-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: var(--pr-radius);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            animation: fadeIn 0.8s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .pr-card.review-mode {
            background: transparent;
            border: none;
            border-radius: 0;
            box-shadow: none;
            overflow: visible;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .pr-header {
            padding: 48px 48px 32px;
            text-align: center;
            border-bottom: 1px solid #f1f5f9;
            background: linear-gradient(180deg, #f8fafc 0%, #fff 100%);
        }

        .pr-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            background: #eef2ff;
            color: var(--pr-primary);
            font-size: 12px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-radius: 100px;
            margin-bottom: 20px;
        }

        .pr-header h1 {
            font-size: 32px;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 12px;
            line-height: 1.2;
        }

        .pr-header p {
            color: #64748b;
            font-size: 15px;
            margin: 0;
        }

        .pr-body {
            padding: 48px;
        }

        .pr-main-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 48px;
            align-items: center;
        }

        .pr-score-section {
            text-align: center;
            position: relative;
        }

        .pr-circle {
            width: 240px;
            height: 240px;
            margin: 0 auto;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pr-circle svg {
            position: absolute;
            inset: 0;
            transform: rotate(-90deg);
        }

        .pr-circle-bg {
            fill: none;
            stroke: #f1f5f9;
            stroke-width: 10;
        }

        .pr-circle-val {
            fill: none;
            stroke-width: 10;
            stroke-linecap: round;
            transition: stroke-dashoffset 1.5s ease-out;
        }

        .pr-score-text {
            text-align: center;
            z-index: 1;
        }

        .pr-score-text strong {
            display: block;
            font-size: 48px;
            font-weight: 800;
            line-height: 1;
            margin-bottom: 6px;
        }

        .pr-score-text span {
            font-size: 14px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .pr-score-points {
            display: block;
            margin-bottom: 6px;
            font-size: 16px;
            font-weight: 800;
            color: #475569;
            line-height: 1.3;
        }
        .pr-celebration {
            position: relative;
            display: inline-flex;
        }

        .pr-celebration::before,
        .pr-celebration::after {
            position: absolute;
            top: -18px;
            font-size: 22px;
            animation: prCelebrate 2s ease-in-out infinite;
        }

        .pr-celebration::before {
            content: "🎉";
            left: -34px;
        }

        .pr-celebration::after {
            content: "🎊";
            right: -34px;
            animation-delay: .45s;
        }

        @keyframes prCelebrate {
            0%,100% { transform: translateY(0) rotate(0deg); opacity: .75; }
            50% { transform: translateY(-8px) rotate(8deg); opacity: 1; }
        }

        .pr-pass-note {
            padding: 14px 16px;
            border-radius: 16px;
            background: linear-gradient(135deg, #d1fae5, #fef3c7);
            border: 1px solid #a7f3d0;
            color: #065f46;
            font-weight: 800;
        }

        .pr-fail-progress {
            margin: 18px 0 24px;
            padding: 16px;
            border-radius: 16px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
        }

        .pr-fail-progress-head {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 8px;
            color: #9a3412;
            font-size: 13px;
            font-weight: 800;
        }

        .pr-fail-progress-track {
            height: 10px;
            border-radius: 999px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .pr-fail-progress-fill {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, #fdba74, #fb923c);
        }


        .pr-result-content h2 {
            font-size: 24px;
            font-weight: 800;
            margin: 0 0 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .pr-result-content p {
            font-size: 15px;
            color: #64748b;
            line-height: 1.7;
            margin-bottom: 24px;
        }

        .pr-stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .pr-stat-card {
            padding: 16px;
            background: #f8fafc;
            border: 1px solid #f1f5f9;
            border-radius: 16px;
        }

        .pr-stat-card label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 4px;
        }

        .pr-stat-card span {
            font-size: 20px;
            font-weight: 800;
            color: #1e293b;
        }

        .pr-conditions {
            margin-top: 24px;
            padding: 18px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
        }

        .pr-conditions-title {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 14px;
        }

        .pr-condition-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 14px 0;
            border-top: 1px dashed #cbd5e1;
        }

        .pr-condition-row:first-of-type {
            border-top: none;
            padding-top: 0;
        }

        .pr-condition-main {
            min-width: 0;
        }

        .pr-condition-label {
            font-size: 14px;
            font-weight: 800;
            color: #0f172a;
        }

        .pr-condition-value {
            margin-top: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
        }

        .pr-condition-state {
            flex-shrink: 0;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
        }

        .pr-condition-state.pass {
            background: #dcfce7;
            color: #166534;
        }

        .pr-condition-state.fail {
            background: #fee2e2;
            color: #b91c1c;
        }

        .pr-condition-state.wait {
            background: #e0f2fe;
            color: #0369a1;
        }

        .pr-section-list {
            margin-top: 12px;
            display: grid;
            gap: 10px;
        }

        .pr-section-item {
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff;
            border: 1px solid #e2e8f0;
        }

        .pr-section-item.pass {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .pr-section-item.fail {
            background: #fff7f7;
            border-color: #fecaca;
        }

        .pr-section-item strong {
            display: block;
            font-size: 13px;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .pr-section-item span {
            font-size: 12px;
            color: #64748b;
            line-height: 1.6;
        }

        .pr-condition-reason {
            margin-top: 14px;
            padding: 12px 14px;
            border-radius: 16px;
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #9a3412;
            font-size: 13px;
            line-height: 1.7;
        }

        .pr-condition-hint {
            margin-top: 12px;
            font-size: 12px;
            color: #64748b;
        }

        .pr-footer {
            padding: 32px 48px 48px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            justify-content: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .btn {
            height: 52px;
            padding: 0 28px;
            border-radius: 14px;
            font-size: 15px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .pr-review {
            padding: 0 48px 40px;
        }

        .pr-review.review-mode {
            padding: 0;
        }

        .pr-review-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 24px;
            padding: 28px;
        }

        .pr-review-head {
            margin-bottom: 20px;
        }

        .pr-review-head h3 {
            margin: 0 0 8px;
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
        }

        .pr-review-head p {
            margin: 0;
            font-size: 14px;
            color: #64748b;
            line-height: 1.7;
        }

        .pr-question {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 18px;
            padding: 22px;
            margin-bottom: 16px;
        }

        .pr-question:last-child {
            margin-bottom: 0;
        }

        .pr-question-title {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 14px;
        }

        .pr-question-num {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #eef2ff;
            color: var(--pr-primary);
            font-size: 14px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .pr-question-text {
            font-family: var(--pr-serif-font-family);
            font-size: var(--pr-content-font-size);
            font-weight: 700;
            color: #0f172a;
            line-height: var(--pr-content-line-height);
        }

        .pr-answer-box {
            border-radius: 14px;
            padding: 14px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-family: var(--pr-serif-font-family);
            font-size: var(--pr-content-font-size);
            color: #334155;
            line-height: var(--pr-content-line-height);
        }

        .pr-answer-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .pr-answer-item {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid #e2e8f0;
            background: #fff;
        }

        .pr-answer-item.is-correct {
            border-color: #86efac;
            background: #f0fdf4;
            color: #166534;
        }

        .pr-answer-item.is-wrong {
            border-color: #fda4af;
            background: #fff1f2;
            color: #be123c;
        }

        .pr-answer-item strong {
            color: var(--pr-primary);
            min-width: 22px;
        }

        .pr-answer-status {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 10px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .pr-answer-status.ok {
            background: #dcfce7;
            color: #166534;
        }

        .pr-answer-status.no {
            background: #fee2e2;
            color: #991b1b;
        }

        .pr-answer-status.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .pr-review-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 20px;
        }

        .pr-review-stat {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 16px 18px;
        }

        .pr-review-stat label {
            display: block;
            font-size: 11px;
            font-weight: 800;
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 6px;
        }

        .pr-review-stat span {
            font-size: 24px;
            font-weight: 900;
            color: #0f172a;
        }

        .pr-empty-answer {
            color: #94a3b8;
            font-style: italic;
        }

        .rd-layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 320px;
            gap: 28px;
            align-items: start;
        }

        .rd-main {
            min-width: 0;
        }

        .rd-sidebar {
            position: relative;
            align-self: stretch;
        }

        .rd-sidebar-card {
            position: relative;
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 20px;
            padding: 16px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - 120px);
            overflow: hidden;
        }

        .rd-sidebar-card.is-floating {
            position: fixed;
            top: var(--rd-sidebar-top, 96px);
            left: var(--rd-sidebar-left, auto);
            width: var(--rd-sidebar-width, 320px);
            z-index: 40;
            display: flex;
            flex-direction: column;
            max-height: calc(100vh - var(--rd-sidebar-top, 96px) - 16px);
        }

        .rd-sidebar-card.is-bottom {
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            width: auto;
            top: auto !important;
            max-height: calc(100vh - 120px);
        }

        .rd-sidebar-title {
            font-size: 16px;
            font-weight: 800;
            color: #1e293b;
            margin: 0 0 12px;
        }

        .rd-map-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(36px, 1fr));
            gap: 8px;
            margin-bottom: 16px;
        }

        button.rd-map-item {
            border: 1.5px solid #e2e8f0;
            padding: 0;
            cursor: pointer;
            outline: none;
            transition: all 0.2s ease;
            position: relative;
        }

        button.rd-map-item:hover {
            transform: translateY(-2px) scale(1.04);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.08);
        }

        .rd-map-item {
            aspect-ratio: 1;
            width: 100%;
            height: auto;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            background: #f8fafc;
            box-shadow: none;
        }

        .rd-map-item.is-missed {
            background: #f1f5f9;
            border-color: #cbd5e1;
            color: #94a3b8;
        }

        .rd-map-item.is-correct {
            background: #e6f4ea;
            border-color: #34a853;
            color: #137333;
        }

        .rd-map-item.is-wrong {
            background: #fce8e6;
            border-color: #ea4335;
            color: #c5221f;
        }

        .rd-map-item.is-pending {
            background: #fef7e0;
            border-color: #fbbc04;
            color: #b06000;
        }

        .rd-map-item.is-active {
            z-index: 10;
            transform: scale(1.08);
        }

        .rd-map-item.is-missed.is-active {
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #cbd5e1, 0 4px 8px rgba(148, 163, 184, 0.3);
            border-color: #cbd5e1;
        }

        .rd-map-item.is-correct.is-active {
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #34a853, 0 4px 8px rgba(52, 168, 83, 0.3);
            border-color: #34a853;
        }

        .rd-map-item.is-wrong.is-active {
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #ea4335, 0 4px 8px rgba(234, 67, 53, 0.3);
            border-color: #ea4335;
        }

        .rd-map-item.is-pending.is-active {
            box-shadow: 0 0 0 2px #fff, 0 0 0 4px #fbbc04, 0 4px 8px rgba(251, 188, 4, 0.3);
            border-color: #fbbc04;
        }

        .rd-map-scroll-area {
            overflow-x: hidden;
            overflow-y: auto;
            flex: 1;
            min-height: 0;
            padding: 6px;
            scrollbar-width: thin;
            scrollbar-color: rgba(148, 163, 184, 0.5) transparent;
            position: relative;
        }

        .rd-map-scroll-area::-webkit-scrollbar {
            width: 6px;
        }

        .rd-map-scroll-area::-webkit-scrollbar-track {
            background: transparent;
        }

        .rd-map-scroll-area::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.5);
            border-radius: 999px;
        }

        .rd-legend {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            padding-top: 16px;
            border-top: 1px solid #f1f5f9;
            margin-bottom: 16px;
        }

        .rd-legend span {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rd-legend i {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            display: inline-block;
        }

        .rd-legend-correct { background: #34a853; }
        .rd-legend-wrong { background: #ea4335; }
        .rd-legend-pending { background: #fbbc04; }
        .rd-legend-miss { background: #cbd5e1; }

        .rd-quick-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .rd-quick-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            font-size: 14px;
            font-weight: 700;
            color: #475569;
        }

        .rd-quick-item strong {
            font-size: 15px;
            color: var(--to-primary);
        }

        .rd-question.is-wrong::before {
            background: linear-gradient(180deg, #ef4444, #dc2626) !important;
        }

        .rd-question.is-correct::before {
            background: linear-gradient(180deg, #10b981, #059669) !important;
        }

        .rd-child-question {
            position: relative;
            overflow: hidden;
        }

        .rd-child-question::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: transparent;
        }

        .rd-child-question.is-wrong::before {
            background: linear-gradient(180deg, #ef4444, #dc2626) !important;
        }

        .rd-child-question.is-correct::before {
            background: linear-gradient(180deg, #10b981, #059669) !important;
        }

        .rd-question {
            position: relative;
            border-radius: 26px;
            background: #fff;
            border: 1px solid #dbe3f0;
            padding: 30px 28px 26px 36px;
            margin-bottom: 24px;
            box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
            overflow: hidden;
        }

        .rd-question::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 6px;
            background: linear-gradient(180deg, var(--to-primary), var(--to-primary-dark));
        }

        .rd-question:last-child {
            margin-bottom: 0;
        }

        .rd-question-group {
            padding-left: 28px;
        }

        .rd-group-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 16px;
        }

        .rd-group-title {
            margin: 0;
            font-size: 16px;
            font-weight: 800;
            color: var(--to-primary-dark);
        }

        .rd-group-subtitle {
            margin: 4px 0 0;
            font-size: 13px;
            color: #64748b;
        }

        .rd-group-chip {
            flex-shrink: 0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 10px;
            border-radius: 999px;
            background: #eff6ff;
            color: var(--to-primary);
            font-size: 11px;
            font-weight: 800;
            white-space: nowrap;
        }

        .rd-child-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .rd-child-question {
            border-radius: 20px;
            border: 1px solid #dbe3f0;
            background: #fff;
            padding: 20px;
        }

        .rd-question-head {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 18px;
        }

        .rd-question-badge {
            width: 36px;
            height: 36px;
            border-radius: 12px;
            background: #eff6ff;
            color: var(--to-primary);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
            flex-shrink: 0;
        }

        .rd-question-text {
            font-family: var(--pr-serif-font-family);
            font-size: var(--pr-content-font-size);
            line-height: var(--pr-content-line-height);
            color: #111827;
            font-weight: 700;
        }

        .rd-options {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .rd-media-card {
            margin-bottom: 18px;
            border-radius: 18px;
            border: 1px solid #bfdbfe;
            background: linear-gradient(180deg, #eff6ff, #ffffff);
            padding: 16px;
        }

        .rd-media-card.reading {
            border-color: #bfdbfe;
            background: linear-gradient(180deg, #eff6ff, #ffffff);
        }

        .rd-media-title {
            margin: 0 0 12px;
            font-size: 13px;
            font-weight: 800;
            color: var(--to-primary);
        }

        .rd-media-card.reading .rd-media-title {
            color: #1d4ed8;
        }

        .rd-media-audio {
            width: 100%;
            height: 42px;
            margin-bottom: 12px;
        }

        .rd-media-image {
            display: block;
            max-width: 100%;
            max-height: 320px;
            margin: 0 auto;
            border-radius: 14px;
            object-fit: contain;
        }

        .rd-media-passage {
            background: #fff;
            border: 1px solid #dbeafe;
            border-radius: 16px;
            padding: 16px;
            font-family: var(--pr-serif-font-family);
            font-size: var(--pr-content-font-size);
            line-height: var(--pr-content-line-height);
        }

        .rd-option {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 18px;
            border: 1.5px solid #dbe3f0;
            background: #fff;
            transition: .2s ease;
        }

        .rd-option.is-selected {
            border-color: var(--to-primary);
            box-shadow: 0 0 0 3px rgba(29, 78, 216, 0.08);
        }

        .rd-option.is-correct {
            border-color: #4ade80;
            background: #ecfdf5;
            color: #047857;
        }

        .rd-option.is-wrong {
            border-color: #fb7185;
            background: #fff1f2;
            color: #be123c;
        }

        .rd-option-marker {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            border: 1.5px solid #9ca3af;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            background: #fff;
        }

        .rd-option.is-selected .rd-option-marker {
            border-color: var(--to-primary);
        }

        .rd-option.is-selected .rd-option-marker::after {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--to-primary);
        }

        .rd-option.is-correct .rd-option-marker {
            border-color: #10b981;
        }

        .rd-option.is-correct .rd-option-marker::after {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #10b981;
        }

        .rd-option.is-wrong .rd-option-marker {
            border-color: #f43f5e;
        }

        .rd-option.is-wrong .rd-option-marker::after {
            content: '';
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #f43f5e;
        }

        .rd-option-body {
            flex: 1;
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .rd-option-label {
            display: inline-flex;
            font-size: 14px;
            font-weight: 800;
            margin-bottom: 0;
            flex-shrink: 0;
        }

        .rd-option-text {
            font-family: var(--pr-serif-font-family);
            font-size: var(--pr-content-font-size);
            line-height: var(--pr-content-line-height);
        }

        .pr-question-text :where(p, span, div, strong, b, em, i, u, li, td, th, label),
        .pr-answer-box :where(p, span, div, strong, b, em, i, u, li, td, th, label),
        .rd-question-text :where(p, span, div, strong, b, em, i, u, li, td, th, label),
        .rd-option-text :where(p, span, div, strong, b, em, i, u, li, td, th, label),
        .rd-media-passage :where(p, span, div, strong, b, em, i, u, li, td, th, label) {
            font-family: inherit !important;
            font-size: inherit !important;
            line-height: inherit !important;
            letter-spacing: 0 !important;
        }

        .pr-question-text p,
        .pr-answer-box p,
        .rd-question-text p,
        .rd-option-text p,
        .rd-media-passage p {
            margin-top: 0;
            margin-bottom: 0.65em;
        }

        .rd-option-state {
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
        }

        .rd-answer-note {
            margin-top: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 800;
        }

        .rd-answer-note.ok {
            background: #dcfce7;
            color: #166534;
        }

        .rd-answer-note.no {
            background: #fee2e2;
            color: #991b1b;
        }

        .rd-answer-note.pending {
            background: #fef3c7;
            color: #92400e;
        }

        .rr-shell {
            background: var(--to-bg);
            min-height: 100vh;
        }

        .rr-header {
            background: linear-gradient(135deg, var(--to-primary-dark) 0%, var(--to-primary) 100%);
            border-radius: var(--to-radius);
            padding: 32px;
            color: #fff;
            margin-bottom: 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 24px;
            box-shadow: 0 20px 40px -10px rgba(30, 58, 138, 0.32);
            position: relative;
            overflow: hidden;
        }

        .rr-header::before {
            content: '';
            position: absolute;
            inset: -45%;
            background: radial-gradient(circle at center, rgba(255, 255, 255, 0.12) 0%, transparent 45%);
            pointer-events: none;
        }

        .rr-header-info,
        .rr-header-pill {
            position: relative;
            z-index: 1;
        }

        .rr-header-info h1 {
            margin: 0 0 10px;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .rr-header-meta {
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.78);
        }

        .rr-header-meta span {
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .rr-header-pill {
            min-width: 170px;
            padding: 20px 24px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(12px);
            text-align: center;
        }

        .rr-header-pill strong {
            display: block;
            font-size: 18px;
            font-weight: 800;
            margin-bottom: 6px;
        }

        .rr-header-pill span {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.78);
        }

        .rr-progress-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .rr-progress-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 12px;
            font-size: 13px;
            font-weight: 700;
            color: #64748b;
        }

        .rr-progress-bar-wrap {
            height: 8px;
            background: #f1f5f9;
            border-radius: 999px;
            overflow: hidden;
        }

        .rr-progress-bar {
            height: 100%;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--to-primary), var(--to-secondary));
        }

        .btn-primary {
            background: var(--pr-primary);
            color: #fff;
            border: none;
            box-shadow: 0 10px 20px -5px rgba(29, 78, 216, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            background: var(--pr-primary-dark);
            box-shadow: 0 15px 25px -5px rgba(29, 78, 216, 0.4);
        }

        .btn-outline {
            background: #fff;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
        }

        .btn-outline:hover {
            border-color: var(--pr-primary);
            color: var(--pr-primary);
            background: #f5f7ff;
        }

        @media (max-width: 768px) {
            .pr-main-grid {
                grid-template-columns: 1fr;
                gap: 40px;
            }
            .pr-stats-grid {
                grid-template-columns: 1fr;
            }
            .pr-header, .pr-body, .pr-footer, .pr-review {
                padding: 32px 24px;
            }
            .pr-circle {
                width: 200px;
                height: 200px;
            }
            .pr-score-text strong {
                font-size: 48px;
            }

            .pr-review-stats {
                grid-template-columns: 1fr;
            }

            .rd-layout {
                grid-template-columns: 1fr;
            }

            .rd-sidebar {
                position: static;
            }

            .rd-sidebar-card {
                max-height: none !important;
                display: block !important;
                overflow: visible !important;
            }

            .rd-map-scroll-area {
                overflow-y: visible !important;
                max-height: none !important;
                padding: 0 !important;
                margin: 0 0 20px 0 !important;
            }

            .rd-map-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .rr-header {
                flex-direction: column;
                align-items: stretch;
                text-align: left;
            }

            .pr-condition-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .rd-option-body {
                align-items: flex-start;
                flex-direction: column;
                gap: 4px;
            }
        }
    </style>
@endsection

@section("content")
@php
    $reviewDetail = (bool) ($forceReviewDetail ?? false) || request()->boolean('review-detail');
    $percent = $result->score_percent ?? $result->score ?? 0;
    $passed = (bool) ($result->is_passed ?? false);
    $passPoints = (float) ($result->pass_points ?? ($exam->pass_points ?? (((float) ($exam->total_score ?? 0) * (float) ($exam->pass_score ?? 0)) / 100)));
    $earnedPoints = (float) ($result->earned_points ?? 0);
    $totalPoints = (float) ($result->total_points ?? $exam->total_score ?? 0);
    $earnedPointsText = rtrim(rtrim(number_format($earnedPoints, 2, '.', ''), '0'), '.');
    $totalPointsText = rtrim(rtrim(number_format($totalPoints, 2, '.', ''), '0'), '.');
    $passPercent = (float) ($result->pass_percent ?? ($totalPoints > 0 ? round(($passPoints / $totalPoints) * 100, 2) : 0));
    $canShowImmediateResult = (bool) ($canShowImmediateResult ?? ((int) $exam->publish_grade === 1));
    $publishedLater = !$canShowImmediateResult;
    $hasEssay = (bool) ($result->has_essay ?? false);
    $pendingManualGrading = (bool) ($result->is_pending_manual_grading ?? false);
    $sectionResults = collect($result->section_results ?? [])
        ->filter(fn ($section) => !empty($section['is_applicable']))
        ->values();
    $failedSections = collect($result->failed_sections ?? []);
    $failedSectionResults = $sectionResults
        ->filter(fn ($section) => !($section['passed'] ?? true))
        ->values();
    $canEvaluateCurrentState = $canShowImmediateResult && !$pendingManualGrading && !$hasEssay && (property_exists($result, 'earned_points') || isset($result->earned_points));
    $totalConditionPassed = $canEvaluateCurrentState ? ($earnedPoints + 0.0001 >= $passPoints) : null;
    $sectionConditionPassed = $canEvaluateCurrentState ? $sectionResults->every(fn ($section) => (bool) ($section['passed'] ?? false)) : null;
    $failureReasons = collect();
    if ($canEvaluateCurrentState && !$passed) {
        if (!$totalConditionPassed) {
            $failureReasons->push('Tổng điểm hiện tại chưa chạm mốc tối thiểu của đề.');
        }
        if ($sectionResults->isNotEmpty() && !$sectionConditionPassed) {
            $failureReasons->push('Bạn đang thiếu ngưỡng tối thiểu ở một hoặc nhiều phần.');
        }
    }
    $submittedAnswers = $submittedAnswers ?? [];
    $manualTypes = ['long_answer', 'TAI_FILE', 'GHI_AM', 'VIDEO', 'essay', 'short_answer'];
    $answeredCount = 0;
    $nestedStructuralTypes = ['AUDIO_TRAC_NGHIEM', 'DOC_DOAN_TRAC_NGHIEM'];
    $renderReviewHtml = static fn ($value): string => render_safe_html((string) ($value ?? ''));
    $normalizeReviewMediaPath = static function (?string $path): ?string {
        $path = trim((string) $path);

        if ($path === '') {
            return null;
        }

        if (str_starts_with($path, 'http') || str_starts_with($path, '/storage/')) {
            return $path;
        }

        return '/storage/' . ltrim($path, '/');
    };
    $decodeReviewPlainText = static function ($value): string {
        return trim(html_entity_decode(strip_tags((string) ($value ?? '')), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    };
    $resolveReviewAnswers = static function ($question) {
        $answers = collect($question->answers ?? [])->values();

        if ($answers->isNotEmpty()) {
            return $answers;
        }

        $options = json_decode($question->options_json ?? '[]', true);

        if (!is_array($options)) {
            return collect();
        }

        $rawOptions = $options['options'] ?? $options;

        if (!is_array($rawOptions)) {
            return collect();
        }

        return collect($rawOptions)
            ->filter(fn ($option) => is_array($option))
            ->values()
            ->map(function (array $option, int $index) {
                return (object) [
                    'id' => (int) ($option['id'] ?? ($index + 1)),
                    'content' => $option['text'] ?? $option['content'] ?? $option['label'] ?? '',
                    'is_correct' => (int) (!empty($option['is_correct'])),
                ];
            });
    };
    $questionCollection = collect($questions ?? []);
    $questionById = $questionCollection->keyBy(fn ($question) => (int) $question->id);
    $childrenByParent = $questionCollection->groupBy(fn ($question) => (int) ($question->parent_id ?? 0));
    $topLevelQuestions = $questionCollection->filter(fn ($question) => empty($question->parent_id))->values();
    $buildReviewQuestionPayload = static function ($question) use (
        $submittedAnswers,
        $questionById,
        $nestedStructuralTypes,
        $resolveReviewAnswers,
        $normalizeReviewMediaPath,
        $decodeReviewPlainText,
        $manualTypes
    ): array {
        $submitted = $submittedAnswers[$question->id] ?? null;
        $questionText = $decodeReviewPlainText($question->content ?? '');
        $displayAnswers = $resolveReviewAnswers($question);
        $parentQuestion = null;

        if (!empty($question->parent_id)) {
            $parentQuestion = $questionById->get((int) $question->parent_id);
        }

        $mediaSourceQuestion = $question;
        $parentType = strtoupper(trim((string) ($parentQuestion->type ?? '')));

        if ($parentQuestion && in_array($parentType, $nestedStructuralTypes, true)) {
            $mediaSourceQuestion = $parentQuestion;
        }

        $questionType = strtoupper(trim((string) ($question->type ?? '')));
        $mediaSourceType = strtoupper(trim((string) ($mediaSourceQuestion->type ?? '')));
        $questionOptions = json_decode($mediaSourceQuestion->options_json ?? '[]', true);
        $questionOptions = is_array($questionOptions) ? $questionOptions : [];
        $audioSrc = $normalizeReviewMediaPath($questionOptions['audio'] ?? null);
        $imageSrc = $normalizeReviewMediaPath($questionOptions['image'] ?? null);
        $isManual = in_array((string) ($question->type ?? ''), $manualTypes, true);
        $selectedIds = is_array($submitted) ? array_map('intval', $submitted) : (($submitted !== null && $submitted !== '' && is_numeric($submitted)) ? [(int) $submitted] : []);
        $hasAnswered = $submitted !== null && $submitted !== '' && $submitted !== [];
        $correctIds = $displayAnswers
            ->filter(fn ($answer) => (int) ($answer->is_correct ?? 0) === 1)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
        $normalizedSelected = $selectedIds;
        sort($normalizedSelected);
        $normalizedCorrect = $correctIds;
        sort($normalizedCorrect);
        $isCorrect = !$isManual && $hasAnswered && !empty($normalizedCorrect) && $normalizedSelected === $normalizedCorrect;

        return [
            'submitted' => $submitted,
            'question_text' => $questionText,
            'display_answers' => $displayAnswers,
            'media_source_question' => $mediaSourceQuestion,
            'question_type' => $questionType,
            'media_source_type' => $mediaSourceType,
            'audio_src' => $audioSrc,
            'image_src' => $imageSrc,
            'is_manual' => $isManual,
            'selected_ids' => $selectedIds,
            'has_answered' => $hasAnswered,
            'is_correct' => $isCorrect,
        ];
    };
    $displayQuestionNumber = 0;
    $reviewBlocks = $topLevelQuestions->reduce(function ($carry, $question) use (&$displayQuestionNumber, $childrenByParent, $nestedStructuralTypes) {
        $type = strtoupper(trim((string) ($question->type ?? '')));
        $children = collect($childrenByParent[(int) ($question->id ?? 0)] ?? [])->values();

        if ($type === 'GROUP_HEADER') {
            foreach ($children as $child) {
                $displayQuestionNumber++;
                $carry->push([
                    'type' => 'single',
                    'question' => $child,
                    'display_number' => $displayQuestionNumber,
                ]);
            }

            return $carry;
        }

        if (in_array($type, $nestedStructuralTypes, true) && $children->isNotEmpty()) {
            $startNumber = $displayQuestionNumber + 1;
            $displayQuestionNumber += $children->count();
            $carry->push([
                'type' => 'nested_structural',
                'parent' => $question,
                'children' => $children,
                'start_number' => $startNumber,
            ]);

            return $carry;
        }

        $displayQuestionNumber++;
        $carry->push([
            'type' => 'single',
            'question' => $question,
            'display_number' => $displayQuestionNumber,
        ]);

        return $carry;
    }, collect())->values();
    $reviewQuestions = $topLevelQuestions->reduce(function ($carry, $question) use ($childrenByParent, $nestedStructuralTypes) {
        $type = strtoupper(trim((string) ($question->type ?? '')));
        $children = collect($childrenByParent[(int) ($question->id ?? 0)] ?? [])->values();

        if ($type === 'GROUP_HEADER') {
            return $carry->concat($children);
        }

        if (in_array($type, $nestedStructuralTypes, true) && $children->isNotEmpty()) {
            return $carry->concat($children);
        }

        return $carry->push($question);
    }, collect())->values();
    $displayQuestionTotal = $reviewQuestions->count();

    foreach ($reviewQuestions as $question) {
        if (array_key_exists($question->id, $submittedAnswers) && $submittedAnswers[$question->id] !== null && $submittedAnswers[$question->id] !== '') {
            $answeredCount++;
        }
    }

    $allSectionPointsZero = $sectionResults->isNotEmpty()
        && $sectionResults->every(fn ($section) => (float) ($section['earned_points'] ?? $section['score'] ?? 0) <= 0);
    $isBlankSubmission = !$publishedLater
        && !$hasEssay
        && !$pendingManualGrading
        && !$passed
        && $answeredCount <= 0
        && ($earnedPoints <= 0 || $allSectionPointsZero);
    $scoreCirclePercent = $isBlankSubmission ? 0 : ($publishedLater ? 100 : $percent);
    $passProgressPercent = $passPoints > 0 ? min(100, round(($earnedPoints / $passPoints) * 100, 2)) : 0;

    $color = $passed ? 'var(--pr-success)' : 'var(--pr-danger)';
    if ($publishedLater) $color = 'var(--pr-primary)';
    elseif ($hasEssay) $color = 'var(--pr-warning)';
    elseif ($isBlankSubmission) $color = '#64748b';
    $examLanguageCode = strtolower(trim((string) ($exam->language_code ?? '')));
    $examFrameworkCode = strtolower(trim((string) ($exam->framework_code ?? '')));
    $examLevelCode = strtolower(trim((string) ($exam->level_code ?? '')));
    $isJlptDashboard = (bool) data_get($resultPresentation ?? [], 'is_jlpt_like', false)
        || 'ja' === $examLanguageCode
        || 'jlpt_like' === $examFrameworkCode
        || preg_match('/^n[1-5]$/', $examLevelCode);
@endphp

@if($isJlptDashboard && !$reviewDetail)
    @include('trungtam.hocvien.partials.jlpt_result_dashboard', [
        'exam' => $exam,
        'result' => $result,
        'attemptId' => $attemptId,
        'homeUrl' => $homeUrl,
        'otherExamUrl' => (config('app.is_center') ? '' : '/center') . '/test-online',
        'contactUrl' => 'https://www.facebook.com/tiengnhatdilamcungedura',
        'reviewUrl' => (!$publishedLater ? ($reviewUrl ?? ($publicExamUrl . '?review-detail=1')) : null),
        'canShowImmediateResult' => $canShowImmediateResult,
        'resultPresentation' => $resultPresentation ?? [],
    ])
@else
<div class="pr-page {{ $reviewDetail ? 'review-mode' : '' }}">
    <div class="bg-elements">
        <div class="bg-mesh"></div>
        <div class="bg-pattern"></div>
    </div>

    <div class="pr-container {{ $reviewDetail ? 'review-mode' : '' }}">
        <div class="pr-card {{ $reviewDetail ? 'review-mode' : '' }}">
            @unless($reviewDetail)
            <header class="pr-header">
                <div class="pr-badge">
                    <i class="fa-solid fa-graduation-cap"></i> Hoàn thành bài thi
                </div>
                <h1>{{ $exam->title }}</h1>
                <p>Bài thi được nộp vào {{ now()->format('H:i, d/m/Y') }}</p>
            </header>
            @endunless

            @if(!$publishedLater && $reviewDetail && $reviewQuestions->isNotEmpty())
            <section class="pr-review review-mode" id="review-detail">
                <div class="rr-shell">
                    <header class="rr-header">
                        <div class="rr-header-info">
                            <h1>{{ $exam->title }}</h1>
                            <p class="rr-header-meta">
                                <span><i class="fa-solid fa-layer-group"></i> {{ $displayQuestionTotal }} câu hỏi</span>
                                @if(!empty($exam->duration_minutes))
                                    <span><i class="fa-solid fa-clock"></i> {{ $exam->duration_minutes }} phút</span>
                                @endif
                                <span><i class="fa-solid fa-circle-check"></i> Đã làm {{ $answeredCount }}/{{ $displayQuestionTotal }}</span>
                            </p>
                        </div>
                        <div class="rr-header-pill">
                            <strong>{{ $result->score ?? 0 }}%</strong>
                            <span>Điểm hiện tại</span>
                        </div>
                    </header>

                    <div class="rd-layout">
                        <div class="rd-main">
                            <div class="rr-progress-card">
                                <div class="rr-progress-info">
                                    <span>TIẾN ĐỘ HOÀN THÀNH</span>
                                    <span>Đã làm: {{ $answeredCount }}/{{ $displayQuestionTotal }}</span>
                                </div>
                                <div class="rr-progress-bar-wrap">
                                    <div class="rr-progress-bar" style="width: {{ $displayQuestionTotal > 0 ? min(100, ($answeredCount / $displayQuestionTotal) * 100) : 0 }}%"></div>
                                </div>
                            </div>

                            @foreach($reviewBlocks as $reviewBlock)
                                @if(($reviewBlock['type'] ?? 'single') === 'nested_structural')
                                    @php
                                        $parentQuestion = $reviewBlock['parent'];
                                        $childQuestions = $reviewBlock['children'];
                                        $startNumber = (int) ($reviewBlock['start_number'] ?? 1);
                                        $parentType = strtoupper(trim((string) ($parentQuestion->type ?? '')));
                                        $parentOptions = json_decode($parentQuestion->options_json ?? '[]', true);
                                        $parentOptions = is_array($parentOptions) ? $parentOptions : [];
                                        $parentAudioSrc = $normalizeReviewMediaPath($parentOptions['audio'] ?? null);
                                        $parentImageSrc = $normalizeReviewMediaPath($parentOptions['image'] ?? null);
                                        $parentHeading = $decodeReviewPlainText($parentQuestion->content ?? '');
                                        $groupTitle = $parentType === 'DOC_DOAN_TRAC_NGHIEM'
                                            ? ''
                                            : ($parentHeading !== '' ? $parentHeading : 'Nghe audio');
                                        $groupSubtitle = $parentType === 'DOC_DOAN_TRAC_NGHIEM'
                                            ? ''
                                            : 'Nghe audio rồi trả lời các câu hỏi bên dưới.';
                                    @endphp
                                    <article class="rd-question rd-question-group">
                                        <div class="rd-group-head">
                                            <div>
                                                @if($groupTitle !== '')
                                                    <h3 class="rd-group-title">{{ $groupTitle }}</h3>
                                                @endif
                                                @if($groupSubtitle !== '')
                                                    <p class="rd-group-subtitle">{{ $groupSubtitle }}</p>
                                                @endif
                                            </div>
                                            <span class="rd-group-chip">{{ $childQuestions->count() }} câu con</span>
                                        </div>

                                        @if($parentType === 'DOC_DOAN_TRAC_NGHIEM')
                                            <div class="rd-media-card reading">
                                                <div class="rd-media-title">Đoạn văn</div>
                                                <div class="rd-media-passage">{!! $renderReviewHtml($parentQuestion->content ?? '') !!}</div>
                                            </div>
                                        @elseif($parentAudioSrc || $parentImageSrc)
                                            <div class="rd-media-card">
                                                <div class="rd-media-title">Nội dung audio</div>
                                                @if($parentAudioSrc)
                                                    <audio src="{{ $parentAudioSrc }}" controls preload="metadata" class="rd-media-audio"></audio>
                                                @endif
                                                @if($parentImageSrc)
                                                    <img src="{{ $parentImageSrc }}" alt="Minh hoạ câu hỏi" class="rd-media-image">
                                                @endif
                                            </div>
                                        @endif

                                        <div class="rd-child-list">
                                            @foreach($childQuestions as $childIndex => $question)
                                                @php
                                                    $displayNumber = $startNumber + $childIndex;
                                                    $questionReview = $buildReviewQuestionPayload($question);
                                                    $submitted = $questionReview['submitted'];
                                                    $questionText = $questionReview['question_text'];
                                                    $displayAnswers = $questionReview['display_answers'];
                                                    $isManual = $questionReview['is_manual'];
                                                    $selectedIds = $questionReview['selected_ids'];
                                                    $hasAnswered = $questionReview['has_answered'];
                                                    $isCorrect = $questionReview['is_correct'];

                                                    $childStatusClass = '';
                                                    if (!$hasAnswered) {
                                                        $childStatusClass = 'is-missed';
                                                    } elseif ($isManual) {
                                                        $childStatusClass = 'is-pending';
                                                    } elseif ($isCorrect) {
                                                        $childStatusClass = 'is-correct';
                                                    } else {
                                                        $childStatusClass = 'is-wrong';
                                                    }
                                                @endphp
                                                <div class="rd-child-question {{ $childStatusClass }}" id="q-{{ $question->id }}" data-question-number="{{ $displayNumber }}">
                                                    <div class="rd-question-head">
                                                        <span class="rd-question-badge">{{ $displayNumber }}</span>
                                                        <div class="rd-question-text">{{ $questionText !== '' ? $questionText : 'Câu hỏi #' . $displayNumber }}</div>
                                                    </div>

                                                    @if($displayAnswers->isNotEmpty())
                                                        <div class="rd-options">
                                                            @foreach($displayAnswers as $answerIndex => $answer)
                                                                @php
                                                                    $answerId = (int) ($answer->id ?? 0);
                                                                    $selected = in_array($answerId, $selectedIds, true);
                                                                    $correct = (int) ($answer->is_correct ?? 0) === 1;
                                                                    $stateClass = $selected ? ($correct ? 'is-correct is-selected' : 'is-wrong is-selected') : ($correct ? 'is-correct' : '');
                                                                @endphp
                                                                <div class="rd-option {{ $stateClass }}">
                                                                    <span class="rd-option-marker"></span>
                                                                    <div class="rd-option-body">
                                                                        <span class="rd-option-label">{{ chr(65 + $answerIndex) }}.</span>
                                                                        <div class="rd-option-text">{!! $renderReviewHtml($answer->content ?? '') !!}</div>
                                                                    </div>
                                                                    @if($selected)
                                                                        <span class="rd-option-state" style="color:{{ $correct ? '#047857' : '#be123c' }}">Bạn chọn</span>
                                                                    @elseif($correct)
                                                                        <span class="rd-option-state" style="color:#047857">Đáp án đúng</span>
                                                                    @endif
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @elseif(is_string($submitted) && trim($submitted) !== '')
                                                        <div class="pr-answer-box">{{ trim($submitted) }}</div>
                                                    @elseif(is_array($submitted))
                                                        <div class="pr-answer-box">
                                                            @foreach($submitted as $key => $value)
                                                                <div style="margin-bottom:6px"><strong>{{ $key }}:</strong> {{ is_array($value) ? implode(', ', array_map('strval', $value)) : (string) $value }}</div>
                                                            @endforeach
                                                        </div>
                                                    @else
                                                        <div class="pr-answer-box">
                                                            <span class="pr-empty-answer">Không có nội dung trả lời.</span>
                                                        </div>
                                                    @endif

                                                    @if($isManual)
                                                        <div class="rd-answer-note pending">
                                                            <i class="fa-solid fa-clock"></i> Câu này đang chờ chấm thủ công
                                                        </div>
                                                    @elseif(!$hasAnswered)
                                                        <div class="rd-answer-note no">
                                                            <i class="fa-solid fa-circle-xmark"></i> Bạn chưa trả lời câu này
                                                        </div>
                                                    @elseif($isCorrect)
                                                        <div class="rd-answer-note ok">
                                                            <i class="fa-solid fa-circle-check"></i> Trả lời đúng
                                                        </div>
                                                    @else
                                                        <div class="rd-answer-note no">
                                                            <i class="fa-solid fa-circle-xmark"></i> Chưa đúng
                                                        </div>
                                                    @endif

                                                    @if(($canShowExplanation ?? true) && !empty($question->explanation))
                                                        <div style="margin-top:16px;padding:14px 16px;border-radius:16px;background:#eef2ff;border:1px dashed #a5b4fc;color:#4338ca;line-height:1.8">
                                                            <strong style="display:block;margin-bottom:6px">Giải thích</strong>
                                                            <div>{!! $renderReviewHtml($question->explanation ?? '') !!}</div>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </article>
                                @else
                                    @php
                                        $question = $reviewBlock['question'];
                                        $displayNumber = (int) ($reviewBlock['display_number'] ?? 0);
                                        $questionReview = $buildReviewQuestionPayload($question);
                                        $submitted = $questionReview['submitted'];
                                        $questionText = $questionReview['question_text'];
                                        $displayAnswers = $questionReview['display_answers'];
                                        $mediaSourceQuestion = $questionReview['media_source_question'];
                                        $questionType = $questionReview['question_type'];
                                        $mediaSourceType = $questionReview['media_source_type'];
                                        $audioSrc = $questionReview['audio_src'];
                                        $imageSrc = $questionReview['image_src'];
                                        $isManual = $questionReview['is_manual'];
                                        $selectedIds = $questionReview['selected_ids'];
                                        $hasAnswered = $questionReview['has_answered'];
                                        $isCorrect = $questionReview['is_correct'];
                                    @endphp
                                        @php
                                            $questionStatusClass = '';
                                            if (!$hasAnswered) {
                                                $questionStatusClass = 'is-missed';
                                            } elseif ($isManual) {
                                                $questionStatusClass = 'is-pending';
                                            } elseif ($isCorrect) {
                                                $questionStatusClass = 'is-correct';
                                            } else {
                                                $questionStatusClass = 'is-wrong';
                                            }
                                        @endphp
                                        <article class="rd-question {{ $questionStatusClass }}" id="q-{{ $question->id }}" data-question-number="{{ $displayNumber }}">
                                        <div class="rd-question-head">
                                            <span class="rd-question-badge">{{ $displayNumber }}</span>
                                            <div class="rd-question-text">{{ $questionText !== '' ? $questionText : 'Câu hỏi #' . $displayNumber }}</div>
                                        </div>

                                        @if($mediaSourceType === 'AUDIO_TRAC_NGHIEM' || $questionType === 'AUDIO_CHON_TRANH' || $mediaSourceType === 'AUDIO_CHON_TRANH')
                                            @if($audioSrc || $imageSrc)
                                                <div class="rd-media-card">
                                                    <div class="rd-media-title">Nội dung audio</div>
                                                    @if($audioSrc)
                                                        <audio src="{{ $audioSrc }}" controls preload="metadata" class="rd-media-audio"></audio>
                                                    @endif
                                                    @if($imageSrc)
                                                        <img src="{{ $imageSrc }}" alt="Minh hoạ câu hỏi" class="rd-media-image">
                                                    @endif
                                                </div>
                                            @endif
                                        @elseif($mediaSourceType === 'DOC_DOAN_TRAC_NGHIEM')
                                            <div class="rd-media-card reading">
                                                <div class="rd-media-title">Đoạn văn</div>
                                                <div class="rd-media-passage">{!! $renderReviewHtml($mediaSourceQuestion->content ?? '') !!}</div>
                                            </div>
                                        @endif

                                        @if($displayAnswers->isNotEmpty())
                                            <div class="rd-options">
                                                @foreach($displayAnswers as $answerIndex => $answer)
                                                    @php
                                                        $answerId = (int) ($answer->id ?? 0);
                                                        $selected = in_array($answerId, $selectedIds, true);
                                                        $correct = (int) ($answer->is_correct ?? 0) === 1;
                                                        $stateClass = $selected ? ($correct ? 'is-correct is-selected' : 'is-wrong is-selected') : ($correct ? 'is-correct' : '');
                                                    @endphp
                                                    <div class="rd-option {{ $stateClass }}">
                                                        <span class="rd-option-marker"></span>
                                                        <div class="rd-option-body">
                                                            <span class="rd-option-label">{{ chr(65 + $answerIndex) }}.</span>
                                                            <div class="rd-option-text">{!! $renderReviewHtml($answer->content ?? '') !!}</div>
                                                        </div>
                                                        @if($selected)
                                                            <span class="rd-option-state" style="color:{{ $correct ? '#047857' : '#be123c' }}">Bạn chọn</span>
                                                        @elseif($correct)
                                                            <span class="rd-option-state" style="color:#047857">Đáp án đúng</span>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            </div>
                                        @elseif(is_string($submitted) && trim($submitted) !== '')
                                            <div class="pr-answer-box">{{ trim($submitted) }}</div>
                                        @elseif(is_array($submitted))
                                            <div class="pr-answer-box">
                                                @foreach($submitted as $key => $value)
                                                    <div style="margin-bottom:6px"><strong>{{ $key }}:</strong> {{ is_array($value) ? implode(', ', array_map('strval', $value)) : (string) $value }}</div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="pr-answer-box">
                                                <span class="pr-empty-answer">Không có nội dung trả lời.</span>
                                            </div>
                                        @endif

                                        @if($isManual)
                                            <div class="rd-answer-note pending">
                                                <i class="fa-solid fa-clock"></i> Câu này đang chờ chấm thủ công
                                            </div>
                                        @elseif(!$hasAnswered)
                                            <div class="rd-answer-note no">
                                                <i class="fa-solid fa-circle-xmark"></i> Bạn chưa trả lời câu này
                                            </div>
                                        @elseif($isCorrect)
                                            <div class="rd-answer-note ok">
                                                <i class="fa-solid fa-circle-check"></i> Trả lời đúng
                                            </div>
                                        @else
                                            <div class="rd-answer-note no">
                                                <i class="fa-solid fa-circle-xmark"></i> Chưa đúng
                                            </div>
                                        @endif

                                        @if(($canShowExplanation ?? true) && !empty($question->explanation))
                                            <div style="margin-top:16px;padding:14px 16px;border-radius:16px;background:#eef2ff;border:1px dashed #a5b4fc;color:#4338ca;line-height:1.8">
                                                <strong style="display:block;margin-bottom:6px">Giải thích</strong>
                                                <div>{!! $renderReviewHtml($question->explanation ?? '') !!}</div>
                                            </div>
                                        @endif
                                    </article>
                                @endif
                            @endforeach
                        </div>

                        <aside class="rd-sidebar">
                            <div class="rd-sidebar-card">
                                <div class="rd-map-scroll-area">
                                    <h3 class="rd-sidebar-title">Bản đồ câu hỏi</h3>
                                    <div class="rd-map-grid" id="questionNavigator">
                                        @foreach($reviewQuestions as $index => $question)
                                            @php
                                                $questionReview = $buildReviewQuestionPayload($question);
                                                $isCorrect = $questionReview['is_correct'];
                                                $hasAnswered = $questionReview['has_answered'];
                                                $isManual = $questionReview['is_manual'];

                                                $statusClass = '';
                                                if (!$hasAnswered) {
                                                    $statusClass = 'is-missed';
                                                } elseif ($isManual) {
                                                    $statusClass = 'is-pending';
                                                } elseif ($isCorrect) {
                                                    $statusClass = 'is-correct';
                                                } else {
                                                    $statusClass = 'is-wrong';
                                                }
                                            @endphp
                                            <button type="button" class="rd-map-item {{ $statusClass }}" data-target="q-{{ $question->id }}">{{ $index + 1 }}</button>
                                        @endforeach
                                    </div>

                                    <div class="rd-legend">
                                        <span><i class="rd-legend-correct"></i> Đúng</span>
                                        <span><i class="rd-legend-wrong"></i> Sai</span>
                                        <span><i class="rd-legend-pending"></i> Chờ chấm</span>
                                        <span><i class="rd-legend-miss"></i> Chưa làm</span>
                                    </div>

                                    <div class="rd-sidebar-title" style="font-size:11px;font-weight:800;color:#94a3b8;text-transform:uppercase;letter-spacing:.05em;margin-top:20px;border-top:1px solid #f1f5f9;padding-top:16px;margin-bottom:12px">Thống kê nhanh</div>
                                    <div class="rd-quick-list">
                                        <div class="rd-quick-item">
                                            <span>Hoàn thành</span>
                                            <strong>{{ $answeredCount }}/{{ $displayQuestionTotal }}</strong>
                                        </div>
                                        <div class="rd-quick-item">
                                            <span>Số câu đúng</span>
                                            <strong>{{ $result->correct ?? 0 }}/{{ $displayQuestionTotal }}</strong>
                                        </div>
                                        <div class="rd-quick-item">
                                            <span>Điểm hiện tại</span>
                                            <strong>{{ $result->score ?? 0 }}%</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </aside>
                    </div>
                </div>
            </section>
            @else
            <main class="pr-body">
                <div class="pr-main-grid">
                    <div class="pr-score-section">
                        <div class="pr-circle">
                            <svg width="100%" height="100%" viewBox="0 0 100 100">
                                <circle class="pr-circle-bg" cx="50" cy="50" r="45"></circle>
                                <circle class="pr-circle-val" cx="50" cy="50" r="45" 
                                        stroke="{{ $color }}"
                                        stroke-dasharray="283" 
                                        stroke-dashoffset="{{ 283 - (283 * $scoreCirclePercent / 100) }}"></circle>
                            </svg>
                            <div class="pr-score-text">
                                <strong style="color: {{ $color }}">{{ $publishedLater ? 'OK' : ($isBlankSubmission ? '--' : $percent . '%') }}</strong>
                                @if(!$publishedLater && !$isBlankSubmission && (property_exists($result, 'earned_points') || isset($result->earned_points)))
                                    <small class="pr-score-points">{{ $earnedPointsText }}/{{ $totalPointsText }}đ</small>
                                @endif
                                <span>{{ $publishedLater ? 'Đã nộp' : ($isBlankSubmission ? 'Chưa hoàn thành' : 'Kết quả') }}</span>
                            </div>
                        </div>
                    </div>

                    <div class="pr-result-content">
                        @if($publishedLater)
                            <h2 style="color: var(--pr-primary)">
                                <i class="fa-solid fa-circle-check"></i> Nộp bài thành công
                            </h2>
                            <p>Hệ thống đã ghi nhận bài thi của bạn. Kết quả chi tiết sẽ được công bố sau khi giảng viên phê duyệt.</p>
                        @elseif($hasEssay)
                            <h2 style="color: var(--pr-warning)">
                                <i class="fa-solid fa-clock-rotate-left"></i> Chờ chấm tự luận
                            </h2>
                            <p>Đã chấm phần trắc nghiệm. Kết quả cuối cùng sẽ cập nhật sau khi chấm tự luận.</p>
                        @elseif($isBlankSubmission)
                            <h2 style="color:#64748b">
                                <i class="fa-solid fa-circle-exclamation"></i> Có vẻ bạn chưa làm bài hoặc nộp bài trống
                            </h2>
                            <p>Hãy thử lại để có kết quả đánh giá chính xác nhất nhé!</p>
                        @elseif($passed)
                            <h2 class="pr-celebration" style="color: var(--pr-success)">
                                <i class="fa-solid fa-circle-check"></i> CHÚC MỪNG BẠN ĐÃ VƯỢT QUA!
                            </h2>
                            <p class="pr-pass-note">XUẤT SẮC! BẠN ĐÃ ĐẠT MỨC AN TOÀN. Tổng điểm của bạn: {{ $earnedPointsText }}/{{ $totalPointsText }}đ.</p>
                        @else
                            <h2 style="color:#ea580c">
                                <i class="fa-solid fa-circle-xmark"></i> CỐ GẮNG LÊN MỘT CHÚT NỮA NHÉ!
                            </h2>
                            <p>KẾT QUẢ CHƯA NHƯ Ý, CÙNG {{ mb_strtoupper((config('center_brand.hosts', [])[strtolower(request()->getHost())] ?? [])['name'] ?? 'Edura') }} CẢI THIỆN NHÉ!</p>
                            <div class="pr-fail-progress">
                                <div class="pr-fail-progress-head">
                                    <span>Tiến độ so với mốc điểm đỗ</span>
                                    <strong>{{ $earnedPointsText }}/{{ rtrim(rtrim(number_format($passPoints, 2, '.', ''), '0'), '.') }}đ</strong>
                                </div>
                                <div class="pr-fail-progress-track">
                                    <div class="pr-fail-progress-fill" style="width:{{ $passProgressPercent }}%"></div>
                                </div>
                            </div>
                        @endif

                        @if(!$isBlankSubmission)
                        <div class="pr-stats-grid">
                            @if($publishedLater)
                            <div class="pr-stat-card">
                                <label>Số câu hiển thị</label>
                                <span>{{ $displayQuestionTotal }}</span>
                            </div>
                            <div class="pr-stat-card">
                                <label>Số câu đã nộp</label>
                                <span>{{ $answeredCount }}</span>
                            </div>
                            @else
                            <div class="pr-stat-card">
                                <label>Câu đúng</label>
                                <span>{{ $result->correct ?? 0 }} / {{ $displayQuestionTotal }}</span>
                            </div>
                            <div class="pr-stat-card">
                                <label>Điểm của bạn</label>
                                <span>{{ $earnedPointsText }} / {{ $totalPointsText }}đ</span>
                            </div>
                            <div class="pr-stat-card">
                                <label>Mốc đạt</label>
                                <span>{{ rtrim(rtrim(number_format($passPoints, 2, '.', ''), '0'), '.') }} / {{ rtrim(rtrim(number_format((float) ($exam->total_score ?? 0), 2, '.', ''), '0'), '.') }}đ</span>
                            </div>
                            @endif
                        </div>
                        @endif

                        @if(!$isBlankSubmission)
                        <div class="pr-conditions">
                            <div class="pr-conditions-title">Kết luận điều kiện đạt</div>

                            <div class="pr-condition-row">
                                <div class="pr-condition-main">
                                    <div class="pr-condition-label">Tổng điểm</div>
                                    <div class="pr-condition-value">{{ $earnedPointsText }} / {{ $totalPointsText }}đ · Mốc đạt {{ rtrim(rtrim(number_format($passPoints, 2, '.', ''), '0'), '.') }}đ</div>
                                </div>
                                <span class="pr-condition-state {{ !$canShowImmediateResult ? 'wait' : (!$canEvaluateCurrentState ? 'wait' : ($totalConditionPassed ? 'pass' : 'fail')) }}">
                                    {{ !$canShowImmediateResult ? 'Công bố sau' : (!$canEvaluateCurrentState ? 'Chờ chấm' : ($totalConditionPassed ? 'Đạt' : 'Chưa đạt')) }}
                                </span>
                            </div>

                            <div class="pr-condition-row">
                                <div class="pr-condition-main">
                                    <div class="pr-condition-label">Phần bắt buộc</div>
                                    <div class="pr-condition-value">
                                        @if($sectionResults->isEmpty())
                                            Không áp dụng
                                        @else
                                            {{ $failedSectionResults->count() }}/{{ $sectionResults->count() }} phần chưa đạt ngưỡng
                                        @endif
                                    </div>
                                </div>
                                <span class="pr-condition-state {{ !$canShowImmediateResult || $sectionResults->isEmpty() ? 'wait' : (($sectionConditionPassed ?? true) ? 'pass' : 'fail') }}">
                                    {{ !$canShowImmediateResult ? 'Công bố sau' : ($sectionResults->isEmpty() ? 'Không áp dụng' : (($sectionConditionPassed ?? true) ? 'Đủ ngưỡng' : 'Thiếu ngưỡng')) }}
                                </span>
                            </div>

                            @if($failedSectionResults->isNotEmpty())
                                <div class="pr-section-list">
                                    @foreach($failedSectionResults as $section)
                                        @php
                                            $sectionCorrect = (int) ($section['objective_correct_count'] ?? 0);
                                            $sectionTotal = (int) ($section['objective_question_count'] ?? 0);
                                            $sectionRequired = (int) ($section['required_correct_count'] ?? 0);
                                            $sectionRequiredPoints = (float) ($section['required_points'] ?? 0);
                                            $sectionEarnedPoints = (float) ($section['earned_points'] ?? 0);
                                            $sectionTotalPoints = (float) ($section['total_points'] ?? $section['section_score'] ?? 0);
                                        @endphp
                                        <div class="pr-section-item fail">
                                            <strong>{{ $section['section_name'] ?? 'Phần thi' }}</strong>
                                            <span>
                                                @if($sectionRequiredPoints > 0)
                                                    {{ rtrim(rtrim(number_format($sectionEarnedPoints, 2, '.', ''), '0'), '.') }}/{{ rtrim(rtrim(number_format($sectionTotalPoints, 2, '.', ''), '0'), '.') }} điểm · Cần ít nhất {{ rtrim(rtrim(number_format($sectionRequiredPoints, 2, '.', ''), '0'), '.') }} điểm
                                                @else
                                                    {{ $sectionCorrect }}/{{ $sectionTotal }} câu đúng · Cần ít nhất {{ $sectionRequired }} câu
                                                @endif
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @elseif($sectionResults->isEmpty())
                                <div class="pr-condition-hint">Đề này không dùng ngưỡng pass riêng theo từng phần.</div>
                            @endif

                            @if($failureReasons->isNotEmpty())
                                <div class="pr-condition-reason">
                                    <strong>Lý do hiện tại chưa đạt:</strong> {{ $failureReasons->implode(' ') }}
                                </div>
                            @elseif($pendingManualGrading || $hasEssay)
                                <div class="pr-condition-reason" style="background:#eff6ff;border-color:#bfdbfe;color:#1d4ed8">
                                    <strong>Kết luận cuối cùng đang chờ chấm tự luận.</strong> Điều kiện tổng điểm sẽ được xác nhận lại sau khi giảng viên hoàn tất chấm thủ công.
                                </div>
                            @elseif($failedSections->isNotEmpty() && !$publishedLater)
                                <div class="pr-condition-reason">
                                    <strong>Các phần đang thiếu ngưỡng:</strong> {{ $failedSections->pluck('section_name')->implode(', ') }}.
                                </div>
                            @endif
                        </div>
                        @endif
                    </div>
                </div>
            </main>
            @if(!$publishedLater && !$isBlankSubmission && $displayQuestionTotal > 0)
            <section class="pr-review" id="review-detail" style="padding-top:0">
                <div class="pr-review-card" style="background:#fff">
                    <div class="pr-review-head">
                        <h3>Tóm tắt nhanh</h3>
                        <p>Bạn có thể bấm vào nút bên dưới để chuyển sang giao diện xem chi tiết bài làm.</p>
                    </div>
                    <div class="pr-review-stats">
                        <div class="pr-review-stat">
                            <label>Số câu hiển thị</label>
                            <span>{{ $displayQuestionTotal }}</span>
                        </div>
                        <div class="pr-review-stat">
                            <label>Số câu đã làm</label>
                            <span>{{ $answeredCount }}</span>
                        </div>
                        <div class="pr-review-stat">
                            <label>Số câu đúng</label>
                            <span>{{ $result->correct ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </section>
            @endif
            @endif

            <footer class="pr-footer">
                @unless($publishedLater)
                <a href="{{ $reviewUrl ?? ($publicExamUrl . '?review-detail=1') }}" class="btn btn-outline">
                    <i class="fa-solid fa-eye"></i> Xem chi tiết bài làm
                </a>
                @endunless
                <a href="{{ $homeUrl }}" class="btn btn-primary">
                    Về trang chủ <i class="fa-solid fa-arrow-right"></i>
                </a>
            </footer>
        </div>
    </div>
</div>
@endif

@unless($reviewDetail)
    @section('exam_materials_floating', '1')
    @section('exam_materials_label', 'Nhận tài liệu tăng điểm cấp tốc')
    @section('exam_materials_mobile_caption', 'tăng điểm cấp tốc')
@endunless
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const navigatorEl = document.getElementById('questionNavigator');
    if (!navigatorEl) return;

    const navigatorButtons = Array.from(navigatorEl.querySelectorAll('.rd-map-item'));
    const layoutEl = document.querySelector('.rd-layout');
    const sidebarEl = document.querySelector('.rd-sidebar');
    const navCardEl = document.querySelector('.rd-sidebar-card');

    function getQuestionElements() {
        return Array.from(document.querySelectorAll('.rd-question[data-question-number], .rd-child-question[data-question-number]'));
    }

    function getScrollOffset() {
        return 80;
    }

    function scrollToQuestion(target) {
        const targetTop = target.getBoundingClientRect().top + window.pageYOffset - getScrollOffset();

        window.scrollTo({
            top: Math.max(targetTop, 0),
            behavior: 'smooth'
        });

        setActiveNavigatorItem(target.id);
    }

    function setActiveNavigatorItem(questionId) {
        navigatorButtons.forEach((button) => {
            const isActive = button.dataset.target === questionId;
            button.classList.toggle('is-active', isActive);
            if (isActive) {
                const scrollArea = document.querySelector('.rd-map-scroll-area');
                if (scrollArea) {
                    const buttonTop = button.offsetTop;
                    const buttonHeight = button.offsetHeight;
                    const areaScrollTop = scrollArea.scrollTop;
                    const areaHeight = scrollArea.clientHeight;

                    if (buttonTop < areaScrollTop) {
                        scrollArea.scrollTop = buttonTop;
                    } else if (buttonTop + buttonHeight > areaScrollTop + areaHeight) {
                        scrollArea.scrollTop = buttonTop + buttonHeight - areaHeight;
                    }
                }
            }
        });
    }

    navigatorButtons.forEach((button) => {
        button.addEventListener('click', function () {
            const target = document.getElementById(button.dataset.target);
            if (!target) return;
            scrollToQuestion(target);
        });
    });

    function syncActiveQuestionFromScroll() {
        const questions = getQuestionElements();
        if (!questions.length) return;

        const scrollOffset = getScrollOffset();
        let closestQuestion = questions[0];
        let closestDistance = Number.POSITIVE_INFINITY;

        questions.forEach((question) => {
            const distance = Math.abs(question.getBoundingClientRect().top - scrollOffset - 8);

            if (distance < closestDistance) {
                closestDistance = distance;
                closestQuestion = question;
            }
        });

        setActiveNavigatorItem(closestQuestion.id);
    }

    function resetSidebarFollowState() {
        if (!sidebarEl || !navCardEl) {
            return;
        }

        sidebarEl.style.minHeight = '';
        sidebarEl.style.removeProperty('--rd-sidebar-left');
        sidebarEl.style.removeProperty('--rd-sidebar-width');
        navCardEl.style.removeProperty('--rd-sidebar-top');
        navCardEl.classList.remove('is-floating', 'is-bottom');
        delete sidebarEl.dataset.originalTop;
    }

    function syncSidebarFollow() {
        if (!sidebarEl || !navCardEl || !layoutEl) {
            return;
        }

        if (window.innerWidth <= 1024) {
            resetSidebarFollowState();
            return;
        }

        const navCardHeight = navCardEl.offsetHeight;
        const floatingTop = Math.max(96, Math.floor((window.innerHeight - navCardHeight) / 2));
        const sidebarRect = sidebarEl.getBoundingClientRect();
        const scrollY = window.pageYOffset || window.scrollY || 0;
        const originalSidebarTop = null !== sidebarEl.dataset.originalTop
            ? parseFloat(sidebarEl.dataset.originalTop)
            : sidebarRect.top + scrollY;
        const layoutBottom = layoutEl.getBoundingClientRect().top + scrollY + layoutEl.offsetHeight;
        const sidebarTop = Number.isFinite(originalSidebarTop) ? originalSidebarTop : sidebarRect.top + scrollY;
        const startStickY = sidebarTop - floatingTop;
        const stopStickY = layoutBottom - floatingTop - navCardHeight;

        if (null === sidebarEl.dataset.originalTop) {
            sidebarEl.dataset.originalTop = String(sidebarTop);
        }

        sidebarEl.style.minHeight = navCardHeight + 'px';
        sidebarEl.style.setProperty('--rd-sidebar-left', sidebarRect.left + 'px');
        sidebarEl.style.setProperty('--rd-sidebar-width', sidebarRect.width + 'px');
        navCardEl.style.setProperty('--rd-sidebar-top', floatingTop + 'px');

        if (scrollY <= startStickY) {
            navCardEl.classList.remove('is-floating', 'is-bottom');
            return;
        }

        if (scrollY >= stopStickY) {
            navCardEl.classList.remove('is-floating');
            navCardEl.classList.add('is-bottom');
            return;
        }

        navCardEl.classList.remove('is-bottom');
        navCardEl.classList.add('is-floating');
    }

    window.addEventListener('scroll', function () {
        syncActiveQuestionFromScroll();
        syncSidebarFollow();
    }, { passive: true });

    window.addEventListener('resize', function () {
        syncSidebarFollow();
    });

    syncActiveQuestionFromScroll();
    syncSidebarFollow();
});
</script>
@endsection
