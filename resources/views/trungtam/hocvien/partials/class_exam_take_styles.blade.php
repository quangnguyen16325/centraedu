<style>
@import url('https://fonts.googleapis.com/css2?family=Noto+Serif+JP:wght@400;500;700;900&display=swap');

.et-wrapper {
    --to-primary: var(--primary-color, #0D1830);
    --to-primary-dark: var(--primary-dark, #071026);
    --to-primary-soft: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
    --to-primary-border: rgba(var(--primary-rgb, 13, 24, 48), 0.22);
    --to-secondary: var(--primary-light, #1A2E5A);
    --to-accent-red: var(--primary-color, #0D1830);
    --to-accent-red-dark: var(--primary-dark, #071026);
    --to-bg: #f8fafc;
    --to-radius: 16px;
    --et-font-family: "Inter", "Noto Sans", "Noto Sans JP", "Segoe UI", "Hiragino Kaku Gothic ProN", "Yu Gothic", "Meiryo", Arial, sans-serif;
    --et-serif-font-family: "Noto Serif JP", "Noto Sans JP", serif;
    --et-font-size-body: 16px;
    --et-font-size-content: 16px;
    --et-line-height-body: 1.7;
    --et-nav-offset: {{ $iframeMode ? '0px' : '72px' }};
    min-height: calc(100vh - 64px);
    padding: 0 0 40px;
    font-family: var(--et-font-family);
    font-size: var(--et-font-size-body);
    line-height: var(--et-line-height-body);
    color: #0f172a;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    -webkit-text-size-adjust: 100%;
    text-size-adjust: 100%;
}

.et-wrapper.is-edura-exam,
.et-submit-modal.is-edura-exam {
    --primary-color: #b71c1c;
    --primary-dark: #831923;
    --primary-light: #e53935;
    --to-primary: #b71c1c;
    --to-primary-dark: #831923;
    --to-primary-soft: rgba(183, 28, 28, 0.08);
    --to-primary-border: rgba(183, 28, 28, 0.22);
    --to-secondary: #e53935;
    --to-accent-red: #b71c1c;
    --to-accent-red-dark: #831923;
    --primary-rgb: 183, 28, 28;
}

.et-wrapper.is-edura-exam .center-page-header {
    background: linear-gradient(105deg, #831923, #b71c1c 58%, #e53935) !important;
}

.et-wrapper.is-edura-exam .et-question {
    --to-primary: #cbd5e1;
    --to-primary-dark: #94a3b8;
    --to-primary-soft: #f1f5f9;
    --to-primary-border: #cbd5e1;
    --primary-rgb: 100, 116, 139;
}

.et-wrapper.is-edura-exam .et-question.answered .et-question-num {
    color: #334155;
}

.et-wrapper.is-edura-exam .et-question .et-option input {
    accent-color: #64748b;
}

#sectionTransitionModal.is-edura-exam {
    --to-primary: #991b1b;
    --to-primary-dark: #74151b;
    --to-primary-soft: rgba(153, 27, 27, 0.055);
    --to-primary-border: rgba(153, 27, 27, 0.16);
    --primary-rgb: 153, 27, 27;
}

.et-wrapper .container-ud {
    max-width: 1280px;
    margin: 0 auto;
    padding: 0 24px;
}

.et-wrapper.is-embedded .container-ud {
    max-width: 100%;
    padding: 18px 20px 36px;
}

.et-wrapper.is-embedded .et-layout {
    padding: 0 4px;
}

.et-wrapper.is-embedded .et-audio-group .et-child-question {
    margin-top: 14px !important;
}

@media (max-width: 640px) {
    .et-wrapper:not(.is-embedded) .container-ud {
        padding: 0 16px;
    }
}

.et-wrapper,
.et-wrapper *:not(input):not(textarea):not(select):not(option) {
    -webkit-touch-callout: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.et-wrapper input,
.et-wrapper textarea,
.et-wrapper select,
.et-wrapper option {
    -webkit-touch-callout: default;
    -webkit-user-select: text;
    -moz-user-select: text;
    -ms-user-select: text;
    user-select: text;
}

.et-wrapper .center-page-header {
    background: linear-gradient(105deg, #0d1830, #1a2e5a 58%, #314b86) !important;
    margin-bottom: 22px;
}

.et-wrapper.is-embedded .et-child-question .et-question-tools {
    padding-left: 0;
    margin: 12px 0 16px;
}

.et-wrapper.is-embedded .et-child-question .et-question-tool {
    position: relative;
    z-index: 1;
}

.et-wrapper.is-embedded .et-question-tool i {
    font-family: "Font Awesome 6 Free" !important;
    font-weight: 900 !important;
}

.et-wrapper .center-page-header-copy {
    flex: 1 1 320px;
    min-width: 0;
}

.et-wrapper .center-page-header-copy > div:not(.center-page-header-icon) {
    flex: 1 1 auto;
    min-width: 0;
}

.et-wrapper .center-page-header-actions {
    margin-left: auto;
    flex-shrink: 0;
}

.et-header-actions-group {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.et-timer {
    background: rgba(255, 255, 255, 0.14);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.24);
    border-radius: 12px;
    padding: 9px 16px;
    font-size: 20px;
    font-weight: 800;
    font-family: 'JetBrains Mono', 'Courier New', monospace;
    min-width: 110px;
    text-align: center;
    color: #ffffff;
    line-height: 1.2;
}

.et-timer.warning {
    background: rgba(239, 68, 68, 0.25);
    border-color: rgba(248, 113, 113, 0.55);
    color: #fecaca;
    animation: pulse-red 1s infinite;
}

@keyframes pulse-red {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.et-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 310px;
    gap: 24px;
    align-items: start;
}

.et-main {
    min-width: 0;
    overflow-x: hidden;
}

.et-progress-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 20px;
    margin-bottom: 24px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
}

.et-progress-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
    font-size: 13px;
    font-weight: 700;
    color: #64748b;
}

.et-progress-bar-wrap {
    height: 8px;
    background: #f1f5f9;
    border-radius: 100px;
    overflow: hidden;
}

.et-progress-bar {
    height: 100%;
    background: linear-gradient(90deg, var(--to-primary), var(--to-secondary));
    border-radius: 100px;
    transition: width 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}

.et-mondai-title-box {
    margin-bottom: 12px;
    padding: 18px 20px;
    border-radius: 12px;
    border: 1px dashed #dddddd;
    background: #ffffff;
    color: #111827;
    font-size: 18px;
    font-weight: 700;
    line-height: 1.4;
}

.et-mondai-intro {
    margin-bottom: 12px;
    padding: 18px 16px;
    border-radius: 10px;
    border: 1px solid #ececec;
    background: #ffffff;
    box-shadow: none;
}

.et-mondai-intro-label {
    display: none;
}

.et-mondai-intro-content {
    margin-top: 0;
    font-size: 16px;
    line-height: 1.8;
    color: #111827;
    font-family: var(--et-serif-font-family);
    font-weight: 400;
    white-space: pre-line;
}

.et-mondai-intro-content strong,
.et-mondai-intro-content b {
    font-weight: 700;
}

.et-mondai-context {
    margin-bottom: 12px;
    padding: 18px 16px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    background: #ffffff;
    box-shadow: none;
}

.et-mondai-context-content {
    margin: 0;
    font-size: 16px;
    line-height: 1.8;
    color: #111827;
    font-family: var(--et-serif-font-family);
    font-weight: 400;
}

.et-mondai-context-content strong,
.et-mondai-context-content b {
    font-weight: 700;
}

.et-group-header-content {
    margin: 0;
    font-size: 16px;
    line-height: 1.8;
    color: #111827;
    font-family: var(--et-serif-font-family);
    font-weight: 400;
}

.et-group-header-content strong,
.et-group-header-content b {
    font-weight: 700;
}

.et-mondai-block {
    margin-bottom: 28px;
    padding: 16px;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    background: #f8fafc;
    box-shadow: none;
}

.et-mondai-block-body {
    padding-top: 0;
}

.et-mondai-block-body > .et-question:last-child,
.et-mondai-block-body > .et-group-block:last-child {
    margin-bottom: 0 !important;
}

.et-question {
    background: #fff;
    border-radius: 14px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    margin-bottom: 14px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
    transition: all 0.25s ease;
    scroll-margin-top: calc(var(--et-nav-offset) + 140px);
    max-width: 100%;
    overflow-x: hidden;
}

.et-question:hover {
    border-color: #cbd5e1;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
}

.et-question.answered {
    border-left: 4px solid var(--to-primary);
}

.et-question.answered .et-question-num {
    background: var(--to-primary);
    border-color: var(--to-primary);
    color: #ffffff;
}

.et-question.is-flagged {
    border-color: #f59e0b;
    box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.14);
}

.et-question.is-flagged .et-question-num {
    background: #f59e0b;
    border-color: #f59e0b;
    color: #ffffff;
}

.et-question-text {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    min-width: 0;
    margin-bottom: 12px;
}

.et-question-content {
    flex: 1;
    min-width: 0;
    overflow-wrap: anywhere;
    word-break: break-word;
    font-weight: 500;
    font-family: var(--et-serif-font-family);
    font-size: var(--et-font-size-content);
    line-height: 1.75;
}

.et-question-content,
.et-option-text,
.et-rich-content,
.complex-content,
.match-left,
.et-audio-title,
.et-child-question,
.rd-media-passage {
    font-family: var(--et-serif-font-family);
    font-size: var(--et-font-size-content);
    line-height: 1.75;
    letter-spacing: 0;
    font-variant-ligatures: normal;
    text-rendering: optimizeLegibility;
}

.et-question-content :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.et-option-text :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.et-rich-content :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.complex-content :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.match-left :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.et-audio-title :where(p, span, div, strong, b, em, i, u, li, td, th, label),
.et-child-question :where(p, span, div, strong, b, em, i, u, li, td, th, label) {
    font-family: inherit !important;
    font-size: inherit !important;
    line-height: inherit !important;
    letter-spacing: 0 !important;
}

.et-question-content p,
.et-option-text p,
.et-rich-content p,
.complex-content p,
.match-left p,
.et-audio-title p,
.et-child-question p {
    margin-top: 0;
    margin-bottom: 0.65em;
}

.et-question-tools {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 8px;
    margin-bottom: 16px;
    padding-left: 46px;
}

.et-question-tool {
    border: 1px solid #cbd5e1;
    background: #f8fafc;
    color: #475569;
    border-radius: 999px;
    padding: 8px 12px;
    font-family: var(--et-font-family);
    font-size: 12px;
    font-weight: 800;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.et-question-tool span {
    font-family: inherit;
    font-size: inherit;
    line-height: inherit;
}

.et-question-tool:hover {
    border-color: var(--to-primary);
    color: var(--to-primary);
    background: var(--to-primary-soft);
}

.et-question-tool.is-active {
    border-color: #f59e0b;
    background: #fffbeb;
    color: #b45309;
}

.et-question-tool:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.et-question-content img,
.et-rich-content img,
.et-audio-card img,
.et-question-content iframe,
.et-rich-content iframe,
.et-question-content table,
.et-rich-content table {
    max-width: 100%;
}

.et-question-content iframe,
.et-rich-content iframe {
    width: 100%;
}

.et-question-content table,
.et-rich-content table {
    display: block;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.et-question-num {
    width: 28px;
    height: 28px;
    background: #ffffff;
    color: #374151;
    border: 1px solid #d6d6d6;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 12px;
}

.et-sidebar {
    position: relative;
    align-self: start;
}

.et-nav-drawer-toggle,
.et-nav-drawer-close,
.et-nav-drawer-backdrop {
    display: none;
}

.et-nav-card {
    position: relative;
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: var(--to-radius);
    padding: 16px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05);
    overflow: hidden;
}

.et-nav-card.is-floating {
    position: fixed;
    top: 15%;
  transform: translateY(-15%);
    left: var(--et-sidebar-left, auto);
    width: var(--et-sidebar-width, 280px);
    z-index: 40;
    display: flex;
    flex-direction: column;
    max-height: calc(100vh - 16px);
}

.et-nav-card.is-bottom {
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    width: auto;
}

.et-nav-scroll-area {
    min-height: 0;
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 0;
    overflow-y: auto;
    padding: 2px;
    scrollbar-width: thin;
    scrollbar-color: rgba(148, 163, 184, 0.75) transparent;
}

.et-nav-scroll-area::-webkit-scrollbar {
    width: 6px;
}

.et-nav-scroll-area::-webkit-scrollbar-track {
    background: transparent;
}

.et-nav-scroll-area::-webkit-scrollbar-thumb {
    background: rgba(148, 163, 184, 0.75);
    border-radius: 999px;
}

.et-sidebar-timer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px 16px;
    margin-bottom: 16px;
    border-radius: 18px;
    background: linear-gradient(135deg, var(--to-primary-soft), #ffffff);
    border: 1px solid var(--to-primary-border);
}

.et-sidebar-timer-label {
    font-size: 11px;
    font-weight: 900;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #64748b;
}

.et-sidebar-timer-value {
    min-width: auto;
    padding: 10px 14px;
    border-radius: 14px;
    background: linear-gradient(135deg, var(--to-primary-dark), var(--to-primary));
    border: 1px solid rgba(255, 255, 255, 0.24);
    color: #fff;
    font-size: 18px;
    font-weight: 900;
    line-height: 1;
    letter-spacing: 0.04em;
    box-shadow: 0 10px 20px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.et-sidebar-timer-value.warning {
    background: rgba(239, 68, 68, 0.12);
    border-color: rgba(239, 68, 68, 0.26);
    color: #dc2626;
    box-shadow: 0 12px 24px rgba(239, 68, 68, 0.12);
    animation: pulse-red 1s infinite;
}

.et-sidebar-submit {
    width: 100%;
    margin-bottom: 18px;
    justify-content: center;
    padding: 0 18px;
    font-size: 15px;
}

.et-nav-title {
    font-size: 16px;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 12px;
}

.et-nav-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(32px, 1fr));
    gap: 6px;
    margin-bottom: 16px;
}

.et-nav-item {
    aspect-ratio: 1;
    border-radius: 8px;
    border: 1.5px solid #e2e8f0;
    background: #fff;
    color: #64748b;
    font-weight: 700;
    font-size: 12px;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s;
}

.et-nav-item:hover {
    border-color: var(--to-primary);
    color: var(--to-primary);
    background: var(--to-primary-soft);
}

.et-nav-item.is-answered {
    background: var(--to-primary);
    border-color: var(--to-primary);
    color: #fff;
    box-shadow: 0 4px 10px rgba(var(--primary-rgb, 13, 24, 48), 0.2);
}

.et-nav-item.is-flagged {
    border-color: #f59e0b;
    box-shadow: inset 0 0 0 2px rgba(245, 158, 11, 0.95);
    background: #fffbeb;
    color: #b45309;
}

.et-nav-item.is-flagged::after {
    content: '⚑';
    position: absolute;
    top: -7px;
    right: -7px;
    width: 16px;
    height: 16px;
    border-radius: 999px;
    background: #f59e0b;
    color: #ffffff;
    font-size: 10px;
    line-height: 1;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(245, 158, 11, 0.28);
}

.et-nav-item.is-answered.is-flagged {
    box-shadow: inset 0 0 0 2px rgba(255, 251, 235, 0.95), 0 4px 10px rgba(245, 158, 11, 0.2);
}

.et-nav-item.is-active {
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 13, 24, 48), 0.16);
    border-color: var(--to-primary);
    transform: scale(1.05);
}

.et-nav-legend {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    padding-top: 16px;
    border-top: 1px solid #f1f5f9;
}

.et-nav-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #e2e8f0;
    display: inline-block;
    margin-right: 6px;
}

.et-nav-dot.is-answered { background: var(--to-primary); }
.et-nav-dot.is-flagged { background: #f59e0b; }

.et-actions {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.et-section-summary {
    margin-top: 18px;
}

.et-section-picker {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
}

.et-section-card {
    min-width: 132px;
    padding: 18px 16px 14px;
    border-radius: 18px;
    border: 1.5px solid rgba(255, 255, 255, 0.26);
    background: rgba(255, 255, 255, 0.92);
    color: #0f172a;
    text-align: center;
    transition: box-shadow 0.18s ease, border-color 0.18s ease, opacity 0.18s ease;
}

.et-section-card-title {
    display: block;
    font-size: 15px;
    font-weight: 900;
    line-height: 1.35;
}

.et-section-card-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 76px;
    margin-top: 12px;
    padding: 5px 10px;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 900;
    line-height: 1;
}

.et-section-card.is-active {
    border-color: var(--to-primary);
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.2);
}

.et-section-card.is-active .et-section-card-badge {
    background: linear-gradient(135deg, var(--to-primary-dark), var(--to-primary));
    color: #fff;
}

.et-section-card.is-pending {
    border-color: rgba(255, 255, 255, 0.26);
}

.et-section-card.is-pending .et-section-card-badge {
    background: #e9e7f2;
    color: #8a87a1;
}

.et-section-card.is-locked {
    opacity: 0.9;
    border-color: rgba(74, 222, 128, 0.42);
    background: linear-gradient(180deg, rgba(240, 253, 244, 0.98), rgba(220, 252, 231, 0.92));
}

.et-section-card.is-locked .et-section-card-badge {
    background: #22c55e;
    color: #fff;
}

.et-section-shell {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.et-section-screen {
    display: none;
}

.et-section-screen.is-active {
    display: block;
}

.et-section-banner {
    margin-bottom: 18px;
    padding: 20px 22px;
    border-radius: 20px;
    border: 1px solid var(--to-primary-border);
    background: linear-gradient(180deg, var(--to-primary-soft), #ffffff);
    box-shadow: 0 12px 28px rgba(var(--primary-rgb, 13, 24, 48), 0.06);
}

.et-section-banner-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
}

.et-section-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 7px 11px;
    border-radius: 999px;
    background: var(--to-primary-soft);
    color: var(--to-primary);
    font-size: 11px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 0.04em;
}

.et-section-title {
    margin: 12px 0 8px;
    font-size: 28px;
    font-weight: 900;
    letter-spacing: -0.03em;
    color: #0f172a;
}

.et-section-desc {
    font-size: 14px;
    line-height: 1.7;
    color: #475569;
    max-width: 760px;
}

.et-section-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 14px;
}

.et-section-chip {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 12px;
    border-radius: 14px;
    background: #fff;
    border: 1px solid var(--to-primary-border);
    color: var(--to-primary);
    font-size: 12px;
    font-weight: 800;
}

.et-section-chip.is-success {
    background: #f0fdf4;
    border-color: #86efac;
    color: #15803d;
}

.et-section-actions {
    margin-top: 26px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

.et-section-next-btn {
    height: 52px;
    padding: 0 24px;
    border: none;
    border-radius: 16px;
    background: linear-gradient(135deg, var(--to-primary-dark), var(--to-primary));
    color: #fff;
    font-family: var(--et-font-family);
    font-size: 14px;
    font-weight: 900;
    line-height: 1;
    letter-spacing: 0;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 10px;
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.et-section-note {
    font-size: 13px;
    line-height: 1.7;
    color: #64748b;
    max-width: 520px;
}

.et-mobile-audio-dock {
    display: none;
}

.et-mobile-submitbar {
    display: none;
}

.btn-submit {
    height: 56px;
    padding: 0 32px;
    background: linear-gradient(135deg, var(--to-primary-dark) 0%, var(--to-primary) 100%);
    color: #fff;
    border: none;
    border-radius: 16px;
    font-family: var(--et-font-family);
    font-size: 16px;
    font-weight: 700;
    line-height: 1;
    letter-spacing: 0;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 12px;
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px -5px rgba(var(--primary-rgb, 13, 24, 48), 0.28);
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 30px -5px rgba(var(--primary-rgb, 13, 24, 48), 0.36);
}

.et-submit-modal {
    --to-primary: var(--primary-color, #0d1830);
    --to-primary-dark: var(--primary-dark, #071026);
    --to-primary-soft: rgba(var(--primary-rgb, 13, 24, 48), 0.08);
    --to-primary-border: rgba(var(--primary-rgb, 13, 24, 48), 0.22);
    position: fixed;
    inset: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(10px);
    z-index: 1400;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.22s ease;
}

.et-submit-modal.is-open {
    opacity: 1;
    pointer-events: auto;
}

.et-submit-dialog {
    width: min(100%, 460px);
    background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    border-radius: 26px;
    border: 1px solid rgba(226, 232, 240, 0.95);
    box-shadow: 0 32px 80px rgba(15, 23, 42, 0.24);
    font-family: var(--et-font-family);
    overflow: hidden;
    transform: translateY(18px) scale(0.97);
    transition: transform 0.22s ease;
}

.et-submit-modal.is-open .et-submit-dialog {
    transform: translateY(0) scale(1);
}

.et-submit-dialog.et-transition-dialog {
    width: min(100%, 560px);
    border-radius: 24px;
    text-align: center;
}

.et-submit-dialog.is-warning {
    border-color: rgba(248, 113, 113, 0.45);
}

.et-submit-head {
    padding: 22px 24px 16px;
    display: flex;
    align-items: flex-start;
    gap: 14px;
}

.et-submit-icon {
    width: 52px;
    height: 52px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    flex-shrink: 0;
    background: var(--to-primary-soft);
    color: var(--to-primary);
}

.et-submit-dialog.is-warning .et-submit-icon {
    background: linear-gradient(135deg, rgba(248, 113, 113, 0.18), rgba(239, 68, 68, 0.18));
    color: #dc2626;
}

.et-submit-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 10px;
    border-radius: 999px;
    background: var(--to-primary-soft);
    color: var(--to-primary);
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 10px;
}

.et-submit-dialog.is-warning .et-submit-eyebrow {
    background: #fef2f2;
    color: #dc2626;
}

.et-submit-title {
    margin: 0;
    font-size: 24px;
    font-weight: 900;
    letter-spacing: 0;
    color: #0f172a;
}

.et-submit-message {
    margin: 10px 0 0;
    font-size: 15px;
    line-height: 1.65;
    color: #475569;
}

.et-submit-body {
    padding: 0 24px 22px;
}

.et-submit-stats {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 16px;
}

.et-submit-stat {
    padding: 15px 16px;
    border-radius: 18px;
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid #e2e8f0;
}

.et-submit-stat-label {
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    color: #94a3b8;
    margin-bottom: 6px;
}

.et-submit-stat-value {
    font-size: 24px;
    font-weight: 900;
    color: #0f172a;
    letter-spacing: -0.03em;
}

.et-submit-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 14px 16px;
    border-radius: 18px;
    background: var(--to-primary-soft);
    color: var(--to-primary);
    font-size: 13px;
    line-height: 1.55;
}

.et-submit-dialog.is-warning .et-submit-note {
    background: #fef2f2;
    color: #b91c1c;
}

.et-submit-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    padding: 18px 24px 24px;
    border-top: 1px solid rgba(226, 232, 240, 0.95);
}

.et-transition-dialog .et-submit-head {
    padding: 40px 36px 14px;
    justify-content: center;
}

.et-transition-dialog .et-submit-head > div:last-child {
    max-width: 420px;
}

.et-transition-dialog .et-submit-eyebrow,
.et-transition-dialog .et-submit-icon,
.et-transition-dialog .et-submit-body {
    display: none;
}

.et-transition-dialog.is-listening-prep {
    width: min(100%, 640px);
    text-align: left;
}

.et-transition-dialog.is-listening-prep .et-submit-head {
    padding-bottom: 6px;
    text-align: left;
    justify-content: flex-start;
}

.et-transition-dialog.is-listening-prep .et-submit-head > div:last-child {
    max-width: none;
}

.et-transition-dialog.is-listening-prep .et-submit-icon,
.et-transition-dialog.is-listening-prep .et-submit-body {
    display: block;
}

.et-transition-dialog.is-listening-prep .et-submit-icon {
    display: flex;
    background: linear-gradient(135deg, rgba(14, 165, 233, 0.16), rgba(34, 197, 94, 0.16));
    color: #0284c7;
}

.et-submit-modal.is-edura-exam .et-transition-dialog.is-listening-prep .et-submit-icon {
    background: rgba(153, 27, 27, 0.08);
    color: #991b1b;
}

.et-transition-dialog .et-submit-title {
    color: #11c5c9;
}

.et-transition-dialog.is-listening-prep .et-submit-title {
    color: #0f172a;
}

.et-transition-dialog .et-submit-message {
    margin-top: 16px;
    font-size: 18px;
    line-height: 1.75;
    color: #1e293b;
}

.et-transition-dialog.is-listening-prep .et-submit-message {
    margin-top: 10px;
    font-size: 15px;
    color: #475569;
}

.et-transition-dialog .et-listening-prep {
    display: none;
}

.et-transition-dialog.is-listening-prep .et-listening-prep {
    display: block;
}

.et-listening-checklist {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin: 14px 0 18px;
}

.et-listening-checkitem {
    display: flex;
    align-items: center;
    gap: 8px;
    min-height: 52px;
    padding: 12px 14px;
    border-radius: 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #0f172a;
    font-size: 13px;
    font-weight: 800;
}

.et-listening-checkitem i {
    color: #16a34a;
}

.et-mobile-silent-alert {
    display: none;
    margin: 0 0 16px;
    padding: 14px;
    border-radius: 18px;
    border: 1px solid #fdba74;
    background: linear-gradient(135deg, #fff7ed, #fff1f2);
    box-shadow: 0 12px 28px rgba(249, 115, 22, 0.12);
}

.et-mobile-silent-alert-inner {
    display: flex;
    align-items: center;
    gap: 14px;
}

.et-mobile-silent-visual {
    position: relative;
    flex: 0 0 76px;
    width: 76px;
    height: 92px;
}

.et-mobile-silent-phone {
    position: absolute;
    left: 16px;
    top: 8px;
    width: 42px;
    height: 76px;
    border: 3px solid #0f172a;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 10px 20px rgba(15, 23, 42, 0.16);
}

.et-mobile-silent-phone::before {
    content: '';
    position: absolute;
    top: 5px;
    left: 50%;
    width: 14px;
    height: 3px;
    border-radius: 999px;
    background: #cbd5e1;
    transform: translateX(-50%);
}

.et-mobile-silent-phone::after {
    content: '';
    position: absolute;
    left: 50%;
    bottom: 5px;
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #e2e8f0;
    transform: translateX(-50%);
}

.et-mobile-silent-switch {
    position: absolute;
    left: 8px;
    top: 25px;
    width: 10px;
    height: 28px;
    border-radius: 999px;
    background: #fb7185;
    box-shadow: 0 0 0 3px rgba(251, 113, 133, 0.16);
    animation: silent-switch-slide 1.8s ease-in-out infinite;
}

.et-mobile-silent-bell {
    position: absolute;
    right: 5px;
    bottom: 15px;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: #dcfce7;
    color: #16a34a;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #86efac;
    animation: mobile-bell-ring 1.1s ease-in-out infinite;
}

.et-mobile-silent-copy {
    min-width: 0;
}

.et-mobile-silent-copy strong {
    display: block;
    margin-bottom: 6px;
    color: #9a3412;
    font-size: 14px;
    font-weight: 900;
}

.et-mobile-silent-copy ul {
    margin: 0;
    padding-left: 18px;
    color: #7c2d12;
    font-size: 12px;
    line-height: 1.6;
}

@keyframes silent-switch-slide {
    0%, 35% {
        transform: translateY(0);
        background: #fb7185;
        box-shadow: 0 0 0 3px rgba(251, 113, 133, 0.16);
    }
    55%, 100% {
        transform: translateY(-12px);
        background: #22c55e;
        box-shadow: 0 0 0 3px rgba(34, 197, 94, 0.18);
    }
}

@keyframes mobile-bell-ring {
    0%, 100% {
        transform: rotate(0deg) scale(1);
    }
    18% {
        transform: rotate(-10deg) scale(1.05);
    }
    36% {
        transform: rotate(10deg) scale(1.05);
    }
    54% {
        transform: rotate(-6deg) scale(1.02);
    }
    72% {
        transform: rotate(6deg) scale(1.02);
    }
}

.et-listening-test {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    border-radius: 18px;
    background: var(--to-primary-soft);
    border: 1px solid var(--to-primary-border);
}

.et-listening-wave {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    width: 60px;
    min-width: 60px;
    height: 42px;
    border-radius: 14px;
    background: rgba(var(--primary-rgb, 13, 24, 48), 0.12);
    overflow: hidden;
}

.et-listening-wave span {
    width: 5px;
    height: 12px;
    border-radius: 999px;
    background: var(--to-primary);
    opacity: 0.45;
    transform-origin: center;
}

.et-listening-wave.is-playing span {
    animation: listening-wave 0.62s ease-in-out infinite;
    opacity: 1;
}

.et-listening-wave span:nth-child(2) {
    animation-delay: 0.08s;
}

.et-listening-wave span:nth-child(3) {
    animation-delay: 0.16s;
}

.et-listening-wave span:nth-child(4) {
    animation-delay: 0.24s;
}

.et-listening-wave span:nth-child(5) {
    animation-delay: 0.32s;
}

@keyframes listening-wave {
    0%, 100% {
        transform: scaleY(0.55);
    }
    50% {
        transform: scaleY(2.4);
    }
}

.et-listening-test-btn {
    flex: 0 0 auto;
    border: none;
    border-radius: 14px;
    padding: 12px 16px;
    background: var(--to-primary);
    color: #fff;
    font-family: var(--et-font-family);
    font-size: 14px;
    font-weight: 900;
    line-height: 1;
    cursor: pointer;
}

.et-listening-test-btn:hover {
    background: var(--to-primary-dark);
}

.et-listening-test-status {
    margin: 0;
    color: var(--to-primary);
    font-size: 13px;
    line-height: 1.55;
}

.et-transition-dialog .et-submit-actions {
    justify-content: center;
    padding: 12px 24px 36px;
    border-top: none;
}

.et-transition-dialog.is-listening-prep .et-submit-actions {
    justify-content: flex-end;
    padding-top: 0;
}

.et-transition-dialog .et-submit-btn-primary {
    min-width: 164px;
    background: linear-gradient(135deg, var(--to-primary-dark), var(--to-primary));
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.et-submit-btn {
    border: none;
    border-radius: 16px;
    padding: 13px 18px;
    font-family: var(--et-font-family);
    font-size: 15px;
    font-weight: 800;
    line-height: 1;
    letter-spacing: 0;
    cursor: pointer;
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}

.et-submit-btn:hover {
    transform: translateY(-1px);
}

.et-submit-btn[disabled] {
    cursor: not-allowed;
    opacity: 0.55;
    transform: none;
    box-shadow: none;
}

.et-submit-btn-secondary {
    background: #e2e8f0;
    color: #334155;
}

.et-submit-btn-primary {
    background: var(--to-primary, var(--primary-color, #0d1830)) !important;
    border: 1px solid var(--to-primary, var(--primary-color, #0d1830)) !important;
    color: #fff;
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

.et-submit-dialog.is-warning .et-submit-btn-primary {
    background: var(--to-primary, var(--primary-color, #0d1830)) !important;
    border-color: var(--to-primary, var(--primary-color, #0d1830)) !important;
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.22);
}

@media (max-width: 1024px) {
    .et-layout { grid-template-columns: 1fr; }
    .et-sidebar { position: static; margin-bottom: 24px; order: -1; }
    .et-nav-card,
    .et-nav-card.is-floating,
    .et-nav-card.is-bottom {
        position: static;
        left: auto;
        right: auto;
        bottom: auto;
        width: auto;
        max-height: none;
        overflow-y: visible;
    }
    .et-nav-grid { grid-template-columns: repeat(10, 1fr); }
    .et-transition-dialog.is-listening-prep .et-mobile-silent-alert {
        display: block;
    }
    #sectionTransitionModal.is-listening-prep {
        align-items: stretch;
        justify-content: flex-start;
        overflow-y: auto;
        padding: max(10px, env(safe-area-inset-top)) 10px max(10px, env(safe-area-inset-bottom));
        -webkit-overflow-scrolling: touch;
    }
    #sectionTransitionDialog.is-listening-prep {
        display: flex;
        flex-direction: column;
        width: 100%;
        max-height: calc(100vh - 20px);
        max-height: calc(100dvh - 20px);
    }
    #sectionTransitionDialog.is-listening-prep .et-submit-head {
        flex: 0 0 auto;
    }
    #sectionTransitionDialog.is-listening-prep .et-submit-body {
        flex: 1 1 auto;
        min-height: 0;
        overflow-y: auto;
        padding-bottom: 12px;
        -webkit-overflow-scrolling: touch;
    }
    #sectionTransitionDialog.is-listening-prep .et-submit-actions {
        position: sticky;
        bottom: 0;
        flex: 0 0 auto;
        padding-top: 12px;
        padding-bottom: max(18px, env(safe-area-inset-bottom));
        background: linear-gradient(180deg, rgba(248, 251, 255, 0), #f8fbff 18%, #f8fbff 100%);
        box-shadow: 0 -14px 24px rgba(15, 23, 42, 0.08);
        z-index: 2;
    }
}

@media (min-width: 800px) and (max-width: 1024px) {
    .et-wrapper.is-embedded .et-layout {
        grid-template-columns: minmax(0, 1fr) 240px;
        gap: 16px;
    }

    .et-wrapper.is-embedded .et-sidebar {
        order: 0;
        margin-bottom: 0;
    }

    .et-wrapper.is-embedded .et-nav-grid {
        grid-template-columns: repeat(5, minmax(0, 1fr));
    }

    .et-wrapper.is-embedded .et-nav-legend {
        grid-template-columns: 1fr;
        gap: 6px;
    }
}

@media (max-width: 799px) {
    .et-wrapper.is-embedded .et-nav-drawer-toggle {
        display: flex;
        position: fixed;
        bottom: 20px;
        right: 16px;
        z-index: 90;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border: 0;
        border-radius: 10px;
        background: #991b1b;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 6px 18px rgba(15, 23, 42, 0.2);
        cursor: pointer;
    }

    .et-wrapper.is-embedded .et-nav-drawer-backdrop.is-open {
        display: block;
        position: fixed;
        inset: 0;
        z-index: 98;
        background: rgba(15, 23, 42, 0.45);
    }

    .et-wrapper.is-embedded .et-sidebar {
        position: fixed;
        inset: 0 0 0 auto;
        z-index: 99;
        width: min(360px, 92vw);
        height: 100vh;
        height: 100dvh;
        margin: 0;
        transform: translateX(105%);
        transition: transform 0.2s ease;
        visibility: hidden;
    }

    .et-wrapper.is-embedded .et-sidebar.is-open {
        transform: translateX(0);
        visibility: visible;
    }

    .et-wrapper.is-embedded .et-nav-card,
    .et-wrapper.is-embedded .et-nav-card.is-floating,
    .et-wrapper.is-embedded .et-nav-card.is-bottom {
        display: flex;
        flex-direction: column;
        height: 100%;
        max-height: none;
        border-radius: 0;
        overflow: hidden;
    }

    .et-wrapper.is-embedded .et-nav-scroll-area {
        overflow-y: auto;
    }

    .et-wrapper.is-embedded .et-nav-drawer-close {
        display: block;
        align-self: flex-end;
        border: 0;
        background: transparent;
        color: #475569;
        font-size: 24px;
        cursor: pointer;
    }
}

@media (max-width: 768px) {
    .et-wrapper.is-embedded .et-nav-drawer-toggle {
        bottom: 104px;
    }

    .et-wrapper { padding: 18px 0 144px; }
    .et-header { padding: 22px 18px; margin-bottom: 20px; }
    .et-header-info h4 { font-size: 20px; }
    .et-header-info p { flex-wrap: wrap; gap: 8px; font-size: 13px; }
    .et-progress-card { padding: 16px; margin-bottom: 18px; }
    .et-question { padding: 18px 16px; margin-bottom: 18px; scroll-margin-top: calc(var(--et-nav-offset) + 180px); }
    .et-question-tools { padding-left: 0; }
    .et-nav-card {
        padding: 12px;
        overflow: visible;
    }
    .et-nav-title {
        font-size: 13px;
        margin-bottom: 8px;
    }
    .et-nav-grid {
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 4px;
        margin-bottom: 10px;
    }
    .et-nav-item {
        aspect-ratio: 1;
        font-size: 11px;
        border-radius: 6px;
        border: 1.5px solid #e2e8f0;
    }
    .et-nav-item.is-flagged::after {
        top: -5px;
        right: -5px;
        width: 12px;
        height: 12px;
        font-size: 8px;
    }
    .et-nav-legend {
        gap: 6px;
        font-size: 10px;
        padding-top: 10px;
    }
    .et-mobile-audio-dock {
        display: block;
        position: sticky;
        top: calc(var(--et-nav-offset) + 8px);
        z-index: 20;
        margin-bottom: 18px;
    }
    .et-mobile-audio-dock.is-empty {
        display: none;
    }
    .et-mobile-audio-dock .et-audio-card {
        margin: 0;
        padding: 14px;
        border-radius: 12px;
        box-shadow: none;
    }
    .et-mobile-audio-dock .et-audio-card-head {
        margin-bottom: 10px;
    }
    .et-mobile-audio-dock .et-audio-title {
        font-size: 13px;
        max-height: 3.2em;
        overflow: hidden;
    }
    .et-mobile-audio-dock .et-audio-subtitle,
    .et-mobile-audio-dock .et-audio-count,
    .et-mobile-audio-dock .et-audio-illustration {
        display: none;
    }
    .et-mobile-audio-dock .et-audio-player-card {
        margin-bottom: 0;
        padding: 12px;
    }
    .et-mobile-submitbar {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 8px;
        position: fixed;
        left: 12px;
        right: 12px;
        bottom: max(12px, env(safe-area-inset-bottom));
        z-index: 40;
        padding: 8px 10px 10px;
        background: rgba(15, 23, 42, 0.94);
        border: 1px solid rgba(148, 163, 184, 0.24);
        border-radius: 16px;
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.24);
        backdrop-filter: blur(14px);
    }
    .et-mobile-submitbar-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .et-mobile-submitmeta {
        display: flex;
        flex-direction: column;
        gap: 1px;
        color: #e2e8f0;
        min-width: 0;
    }
    .et-mobile-submitmeta strong {
        font-size: 14px;
        font-weight: 900;
        color: #fff;
    }
    .et-mobile-submitmeta span {
        font-size: 10px;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .et-mobile-submitbtn {
        flex-shrink: 0;
        height: 40px;
        border: none;
        border-radius: 12px;
        padding: 0 14px;
        background: linear-gradient(135deg, var(--to-accent-red-dark), var(--to-accent-red));
        color: #fff;
        font-family: var(--et-font-family);
        font-size: 13px;
        font-weight: 800;
        line-height: 1;
        letter-spacing: 0;
        box-shadow: 0 12px 24px rgba(239, 68, 68, 0.28);
    }
    .et-mobile-timer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        padding-top: 6px;
        border-top: 1px solid rgba(148, 163, 184, 0.18);
    }
    .et-mobile-timer-label {
        font-size: 10px;
        font-weight: 800;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    .et-mobile-timer-value {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 68px;
        height: 30px;
        padding: 0 10px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--to-accent-red-dark), var(--to-accent-red));
        color: #fff;
        font-size: 13px;
        font-weight: 900;
        letter-spacing: 0.04em;
        box-shadow: 0 10px 18px rgba(239, 68, 68, 0.24);
    }
}

@media (max-width: 640px) {
    .et-header { flex-direction: column; text-align: center; gap: 20px; }
    .et-nav-grid { grid-template-columns: repeat(7, 1fr); }
    .et-section-picker { gap: 10px; justify-content: center; }
    .et-section-card { flex: 1 1 calc(50% - 10px); min-width: 0; padding: 14px 12px 12px; }
    .et-section-card-title { font-size: 13px; }
    .et-submit-head,
    .et-submit-body,
    .et-submit-actions {
        padding-left: 18px;
        padding-right: 18px;
    }
    .et-submit-stats {
        grid-template-columns: 1fr;
    }
    .et-submit-actions {
        flex-direction: column-reverse;
    }
    #sectionTransitionDialog.is-listening-prep .et-submit-head {
        padding-top: 18px;
    }
    .et-submit-btn {
        width: 100%;
    }
    .et-listening-checklist {
        grid-template-columns: 1fr;
    }
    .et-mobile-silent-alert-inner {
        align-items: flex-start;
    }
    .et-mobile-silent-visual {
        flex-basis: 62px;
        width: 62px;
        height: 82px;
    }
    .et-mobile-silent-phone {
        left: 14px;
        width: 36px;
        height: 66px;
    }
    .et-mobile-silent-bell {
        right: 0;
        bottom: 12px;
        width: 26px;
        height: 26px;
        font-size: 12px;
    }
    .et-listening-test {
        align-items: stretch;
        flex-direction: column;
    }
    .et-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 14px;
    }
    .btn-submit {
        width: 100%;
        justify-content: center;
    }
}

/* Question Types Styling */
.et-option-list {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
}

.et-option-list .et-option {
    margin-bottom: 0;
    height: 100%;
}

.et-option {
    display: flex;
    align-items: center;
    padding: 12px 14px;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 10px;
    cursor: pointer;
    transition: all 0.2s;
    gap: 10px;
    background: #ffffff;
}

.et-option:hover {
    background: #f8fafc;
    border-color: var(--to-primary-border);
}

.et-option.selected {
    background: var(--to-primary-soft);
    border-color: var(--to-primary);
    box-shadow: 0 2px 8px rgba(var(--primary-rgb, 13, 24, 48), 0.08);
}

.et-option input {
    width: 16px;
    height: 16px;
    accent-color: var(--to-primary);
    flex-shrink: 0;
    margin: 0;
}

.et-option-label {
    display: flex;
    align-items: center;
    gap: 0;
    flex: 1;
    min-width: 0;
    font-family: var(--et-serif-font-family);
    font-size: var(--et-font-size-content);
    line-height: 1.7;
}

.et-option-letter {
    display: none;
}

.et-option-text {
    flex: 1;
    min-width: 0;
    word-break: break-word;
    color: #111827;
    font-weight: 500;
    font-family: var(--et-serif-font-family);
    font-size: var(--et-font-size-content);
    line-height: 1.7;
}

.et-rich-content,
.complex-content,
.match-left,
.match-item,
.match-drop-zone,
.et-audio-title,
.et-audio-subtitle,
.et-picture-footer,
.et-picture-footer .et-option-text {
    font-family: var(--et-serif-font-family);
}

.et-rich-content,
.complex-content,
.match-left {
    font-size: 16px;
    line-height: 1.75;
    color: #111827;
    font-weight: 400;
}

.et-rich-content strong,
.et-rich-content b,
.complex-content strong,
.complex-content b {
    font-weight: 700;
}

.et-option-text p {
    margin: 0;
    display: inline;
}

.et-audio-group {
    border-radius: 18px;
}

@media (max-width: 767px) {
    .et-option-list {
        grid-template-columns: 1fr;
    }
}

.et-audio-card {
    border-radius: 12px;
    border: 1px solid #cfd8e3;
    background: linear-gradient(180deg, #fdfdfb, #ffffff);
    padding: 18px 18px 16px;
    box-shadow: none;
}

.et-audio-card--compact {
    background: linear-gradient(180deg, #f8fbfd, #ffffff);
    border-color: #c9d5df;
    box-shadow: none;
}

.et-audio-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 14px;
}

.et-audio-card-heading {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 13px;
    font-weight: 700;
    color: #334155;
}

.et-audio-card--compact .et-audio-card-heading {
    color: #334155;
}

.et-audio-card-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: #eef2f6;
    color: #475569;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    border: 1px solid #d7e0e8;
}

.et-audio-card--compact .et-audio-card-icon {
    background: #eef2f6;
}

.et-audio-title {
    font-size: 15px;
    line-height: 1.6;
    color: #111827;
    font-weight: 600;
}

.et-audio-subtitle {
    font-size: 12px;
    font-weight: 500;
    color: #64748b;
    margin-top: 2px;
}

.et-audio-card--compact .et-audio-subtitle {
    color: #64748b;
}

.et-audio-count {
    font-size: 11px;
    font-weight: 700;
    padding: 6px 10px;
    border-radius: 999px;
    background: #f3f4f6;
    color: #475569;
    border: 1px solid #e5e7eb;
}

.et-audio-illustration {
    margin-bottom: 16px;
    background: #fff7ed;
    border: 1px solid #fed7aa;
    border-radius: 16px;
    padding: 14px;
}

.et-audio-illustration-label,
.et-audio-player-label {
    font-size: 12px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.et-audio-illustration-label {
    color: #9a3412;
}

.et-audio-illustration-image {
    display: block;
    max-width: 100%;
    max-height: 320px;
    margin: 0 auto;
    border-radius: 12px;
    object-fit: contain;
}

.et-preview-zoomable {
    cursor: zoom-in;
}

.et-image-lightbox {
    position: fixed;
    inset: 0;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 24px;
    background: rgba(15, 23, 42, 0.88);
    z-index: 3000;
}

.et-image-lightbox.is-open {
    display: flex;
}

.et-image-lightbox-dialog {
    position: relative;
    width: min(96vw, 1200px);
    max-height: 92vh;
    padding: 18px;
    border-radius: 20px;
    background: #ffffff;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28);
}

.et-image-lightbox-close {
    position: absolute;
    top: 12px;
    right: 12px;
    width: 38px;
    height: 38px;
    border: 1px solid #d1d5db;
    border-radius: 999px;
    background: #ffffff;
    color: #111827;
    font-size: 18px;
    cursor: pointer;
}

.et-image-lightbox-body {
    display: flex;
    align-items: center;
    justify-content: center;
    min-height: 120px;
}

.et-image-lightbox-image {
    display: block;
    max-width: 100%;
    max-height: calc(92vh - 60px);
    margin: 0 auto;
    border-radius: 14px;
    object-fit: contain;
}

.et-audio-player-card {
    margin-bottom: 16px;
    background: #fbfbfa;
    border: 1px solid #dde3e8;
    border-radius: 12px;
    padding: 16px;
}

.et-audio-sticky-placeholder {
    display: none;
}

.et-audio-player,
.et-custom-audio {
    width: 100%;
}

.et-exam-audio-player {
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.et-exam-audio-element {
    display: none;
}

.et-exam-audio-toprow {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.et-audio-playbtn {
    min-height: 42px;
    padding: 0 16px;
    border: 1px solid var(--to-primary);
    border-radius: 10px;
    background: var(--to-primary);
    color: #ffffff;
    font-size: 14px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    cursor: pointer;
    box-shadow: 0 3px 8px rgba(var(--primary-rgb, 13, 24, 48), 0.16);
    transition: background .18s ease, border-color .18s ease, opacity .18s ease;
}

.et-audio-playbtn:hover {
    background: var(--to-primary-dark);
    border-color: var(--to-primary-dark);
}

.et-audio-playbtn[disabled] {
    cursor: not-allowed;
    opacity: .7;
    transform: none;
    box-shadow: none;
}

.et-wrapper.is-edura-exam .et-question .et-exam-audio-player:not(.is-exhausted) .et-audio-playbtn {
    background: #334155;
    border-color: #334155;
}

.et-wrapper.is-edura-exam .et-question .et-exam-audio-player:not(.is-exhausted) .et-audio-playbtn:hover {
    background: #1e293b;
    border-color: #1e293b;
}

.et-wrapper.is-edura-exam .et-question .et-exam-audio-player.is-playing .et-audio-playbtn {
    opacity: 1;
}

.et-exam-audio-player.is-exhausted .et-audio-playbtn {
    background: #f3f4f6;
    color: #9ca3af;
    border-color: #e5e7eb;
}

.et-audio-policy {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.et-audio-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 10px;
    border-radius: 999px;
    background: #f8fafb;
    color: #475569;
    border: 1px solid #dde3e8;
    font-size: 11px;
    font-weight: 700;
}

.et-audio-pill.is-locked {
    background: #fef2f2;
    color: #b91c1c;
    border-color: #fecaca;
}

.et-audio-progress-wrap {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.et-audio-progress {
    position: relative;
    width: 100%;
    height: 8px;
    border: 1px solid #d8e0e6;
    border-radius: 999px;
    background: #eef2f5;
    overflow: hidden;
    padding: 0;
    cursor: pointer;
}

.et-audio-progress.is-locked {
    cursor: not-allowed;
    background: #f1f5f9;
}

.et-audio-progress-fill {
    position: absolute;
    inset: 0 auto 0 0;
    width: 0;
    border-radius: inherit;
    background: var(--to-primary);
    transition: width .12s linear;
}

.et-audio-times {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    font-size: 12px;
    font-weight: 600;
    color: #475569;
}

.et-audio-foot {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
}

.et-audio-status {
    font-size: 13px;
    font-weight: 600;
    color: #334155;
}

.et-audio-status.is-warning {
    color: #b91c1c;
}

.et-audio-status.is-success {
    color: #166534;
}

.et-audio-plays-left {
    font-size: 12px;
    color: #64748b;
    line-height: 1.55;
}

.et-exam-audio-player.is-playing .et-audio-status {
    color: #334155;
}

.et-exam-audio-player.is-seek-locked .et-audio-progress::after {
    content: '';
    position: absolute;
    inset: 2px;
    border-radius: inherit;
    border: 1px dashed rgba(148, 163, 184, 0.5);
    pointer-events: none;
}

@media (max-width: 640px) {
    .et-exam-audio-toprow,
    .et-audio-foot {
        flex-direction: column;
        align-items: stretch;
    }

    .et-audio-playbtn {
        width: 100%;
    }
}

.et-picture-options {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
    margin-top: 12px;
}

.et-picture-options--four-up {
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
}

@media (max-width: 576px) {
    .et-picture-options {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 992px) {
    .et-picture-options--four-up {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 576px) {
    .et-picture-options--four-up {
        grid-template-columns: 1fr;
    }
}

.et-picture-option {
    display: block;
    cursor: pointer;
    margin: 0;
}

.et-picture-option input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.et-picture-card {
    height: 100%;
    border: 1.5px solid #dbe4f0;
    border-radius: 16px;
    background: #fff;
    padding: 14px;
    transition: all .2s ease;
    box-shadow: 0 4px 10px rgba(15, 23, 42, 0.04);
}

.et-picture-card--compact {
    padding: 10px;
    border-radius: 14px;
}

.et-picture-option:hover .et-picture-card {
    border-color: var(--to-primary-border);
    box-shadow: 0 10px 22px rgba(var(--primary-rgb, 13, 24, 48), 0.08);
}

.et-picture-option input:checked + .et-picture-card {
    border-color: var(--to-primary);
    background: var(--to-primary-soft);
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.12);
}

.et-picture-img-wrap {
    width: 100%;
    aspect-ratio: 1 / 1;
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    align-items: center;
    justify-content: center;
}

.et-picture-img-wrap img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.et-picture-options--four-up .et-picture-img-wrap {
    aspect-ratio: 1 / 1;
}

.et-picture-options--four-up .et-picture-footer {
    margin-top: 10px;
    font-size: 13px;
    gap: 6px;
}

.et-picture-footer {
    display: flex;
    align-items: flex-start;
    gap: 0;
    margin-top: 12px;
    font-size: 14px;
    line-height: 1.6;
}

.et-picture-footer .et-option-letter {
    display: none;
}

.et-question-support-media {
    margin: -6px 0 22px;
    padding: 16px 18px;
    border-radius: 18px;
    background: linear-gradient(180deg, #f8fafc, #ffffff);
    border: 1px solid var(--to-primary-border);
    display: flex;
    justify-content: center;
    align-items: center;
}

.et-question-support-media--ordered {
    justify-content: flex-start;
    align-items: flex-start;
}

.et-question-support-media--ordered .et-exam-audio-player {
    width: 100%;
    max-width: 900px;
}

.et-question-support-media--centered {
    display: flex;
    justify-content: center;
    align-items: center;
}

.et-question-support-media-image {
    display: block;
    width: 100%;
    max-width: 520px;
    max-height: 360px;
    object-fit: contain;
    border-radius: 14px;
    border: 1px solid #cbd5e1;
    background: #fff;
}

.et-question-support-media-image--large {
    max-width: 640px;
    max-height: 420px;
}

/* Matching Drag & Drop Modernization */
.match-pool {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    background: #f8fafc;
    padding: 16px 20px;
    border-radius: 16px;
    border: 2px dashed #cbd5e1;
    margin-bottom: 20px;
    min-height: 60px;
    align-items: center;
}

.match-item {
    background: #fff;
    border: 1.5px solid #cbd5e1;
    padding: 8px 16px;
    border-radius: 10px;
    font-weight: 600;
    font-size: 14px;
    color: #1e293b;
    cursor: grab;
    box-shadow: 0 2px 4px rgba(15, 23, 42, 0.06);
    user-select: none;
    -webkit-user-select: none;
    -webkit-user-drag: element;
    transition: border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
    display: inline-flex;
    align-items: center;
}

.match-item:hover {
    border-color: var(--et-primary, #1f4f95);
    box-shadow: 0 4px 10px rgba(31, 79, 149, 0.12);
}

.match-item:active {
    cursor: grabbing;
}

.match-item p {
    margin: 0;
}

.sortable-ghost {
    opacity: 0.45;
    background: #eff6ff !important;
    border-color: var(--et-primary, #1f4f95) !important;
}

.match-row {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 16px;
    margin-bottom: 12px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    align-items: center;
}

.match-left { color: #1e293b; }

.match-drop-zone {
    min-height: 48px;
    height: auto;
    padding: 6px 12px;
    background: #f8fafc;
    border: 2px dashed #cbd5e1;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 6px;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}

.match-drop-zone .match-item {
    margin: 0;
    background: #eff6ff;
    border-color: var(--et-primary, #1f4f95);
    color: var(--et-primary-dark, #163a70);
}

.complex-content {
    line-height: 2.2;
    font-size: 16px;
    color: #1e293b;
}

.blank-drop-zone {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 120px;
    min-height: 38px;
    padding: 4px 12px;
    margin: 2px 4px;
    background: #f8fafc;
    border: 2px dashed #94a3b8;
    border-radius: 10px;
    vertical-align: middle;
    transition: border-color 0.2s ease, background-color 0.2s ease;
}

.blank-drop-zone .match-item {
    padding: 4px 12px;
    font-size: 14px;
    border-radius: 8px;
    background: #eff6ff;
    border-color: var(--et-primary, #1f4f95);
    color: var(--et-primary-dark, #163a70);
    box-shadow: none;
}

.blank-input {
    display: inline-block;
    min-width: 120px;
    padding: 6px 12px;
    margin: 2px 4px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    background: #fff;
    outline: none;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}

.blank-input:focus,
.blank-select:focus {
    border-color: var(--et-primary, #1f4f95);
    box-shadow: 0 0 0 3px rgba(31, 79, 149, 0.12);
}

.blank-select {
    display: inline-block;
    min-width: 130px;
    padding: 6px 12px;
    margin: 2px 4px;
    border: 1.5px solid #cbd5e1;
    border-radius: 8px;
    font-size: 15px;
    font-weight: 600;
    color: #1e293b;
    background: #fff;
    outline: none;
    cursor: pointer;
}

/* Essay Question Styles */
.et-editor-shell {
    border: 1.5px solid #e2e8f0;
    border-radius: 16px;
    overflow: hidden;
    background: #fff;
    transition: all 0.3s ease;
    margin-top: 8px;
}

.et-editor-shell:focus-within {
    border-color: var(--to-primary);
    box-shadow: 0 0 0 4px rgba(var(--primary-rgb, 13, 24, 48), 0.1);
}

.et-editor-toolbar {
    background: #f8fafc;
    border-bottom: 1.5px solid #e2e8f0;
    padding: 12px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.et-editor-label {
    font-size: 13px;
    font-weight: 800;
    color: #334155;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.et-editor-tip {
    font-size: 12px;
    color: #64748b;
}

.et-editor-input {
    width: 100%;
    border: none;
    padding: 20px;
    font-size: 15px;
    line-height: 1.6;
    color: #1e293b;
    resize: vertical;
    outline: none;
    min-height: 180px;
    background: #fff;
    -webkit-user-select: text;
    user-select: text;
}

.et-recorder-card {
    margin-top: 12px;
    border: 1px solid var(--to-primary-border);
    border-radius: 18px;
    padding: 18px;
    background: linear-gradient(180deg, var(--to-primary-soft) 0%, #ffffff 100%);
    box-shadow: 0 10px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.06);
}

.et-recorder-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
}

.et-recorder-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 46px;
    padding: 0 16px;
    border: none;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease, opacity 0.2s ease;
}

.et-recorder-btn:hover:not(:disabled) {
    transform: translateY(-1px);
}

.et-recorder-btn:disabled {
    opacity: 0.55;
    cursor: not-allowed;
    box-shadow: none;
}

.et-recorder-btn.is-primary {
    background: linear-gradient(135deg, var(--to-primary-dark) 0%, var(--to-primary) 100%);
    color: #fff;
    box-shadow: 0 12px 24px rgba(var(--primary-rgb, 13, 24, 48), 0.2);
}

.et-recorder-btn.is-danger {
    background: linear-gradient(135deg, #dc2626 0%, #ef4444 100%);
    color: #fff;
    box-shadow: 0 12px 24px rgba(220, 38, 38, 0.18);
}

.et-recorder-timer {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    min-height: 42px;
    padding: 0 14px;
    border-radius: 999px;
    background: #fee2e2;
    color: #b91c1c;
    font-size: 13px;
    font-weight: 800;
}

.et-recorder-note {
    margin-top: 14px;
    padding: 14px 16px;
    border-radius: 14px;
    border: 1px solid var(--to-primary-border);
    background: rgba(255, 255, 255, 0.92);
    color: #475569;
    font-size: 14px;
    line-height: 1.6;
}

.et-recorder-preview {
    margin-top: 14px;
    padding: 14px;
    border-radius: 16px;
    border: 1px solid var(--to-primary-border);
    background: #fff;
}

.et-recorder-preview audio {
    width: 100%;
    display: block;
}

@media (max-width: 640px) {
    .et-recorder-actions {
        flex-direction: column;
        align-items: stretch;
    }

    .et-recorder-btn {
        width: 100%;
    }

    .et-recorder-timer {
        justify-content: center;
    }
}

@media (min-width:1025px){
    .et-wrapper.is-teacher-trial .et-sidebar{position:sticky;top:16px}
    .et-wrapper.is-teacher-trial .et-nav-card{max-height:calc(100vh - 32px);display:flex;flex-direction:column}
}
</style>
