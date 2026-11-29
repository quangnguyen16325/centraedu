<style>
    @import url('https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&display=swap');

    .exam-show-shell {
        --ex-bg: #f3f7fb;
        --ex-surface: #ffffff;
        --ex-surface-soft: #f8fbff;
        --ex-border: #d9e2ec;
        --ex-border-strong: #c7d3e0;
        --ex-text: #0f172a;
        --ex-text-soft: #5b6b82;
        --ex-text-muted: #8a98ac;
        --ex-primary: #2563eb;
        --ex-primary-strong: #1d4ed8;
        --ex-success: #16a34a;
        --ex-warning: #d97706;
        --ex-danger: #e11d48;
        --ex-shadow: 0 18px 40px rgba(15, 23, 42, .08);
        --ex-shadow-soft: 0 12px 28px rgba(15, 23, 42, .05);
        padding-bottom: 36px;
    }

    .exam-show-shell,
    .exam-show-shell * {
        font-family: 'Be Vietnam Pro', sans-serif;
    }

    .exam-show-shell .fa,
    .exam-show-shell .fa::before {
        font-family: FontAwesome !important;
    }

    .exam-show-shell .alert {
        border: 1px solid transparent;
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 16px;
        box-shadow: var(--ex-shadow-soft);
    }

    .exam-show-shell .alert-success {
        background: #ecfdf5;
        border-color: #a7f3d0;
        color: #166534;
    }

    .exam-show-shell .alert-danger {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .exam-show-shell .alert-warning {
        background: #fff7ed;
        border-color: #fdba74;
        color: #9a3412;
    }

    .ex-type-picker {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
    }

    .ex-type-chip {
        display: flex;
        align-items: center;
        gap: 8px;
        min-height: 46px;
        padding: 8px 12px;
        border: 1.5px solid #dbe5f0;
        border-radius: 12px;
        background: #fff;
        cursor: pointer;
        transition: all .2s;
    }

    .ex-type-chip:hover {
        border-color: #93c5fd;
        background: #eff6ff;
    }

    .ex-type-chip.is-active {
        border-color: #2563eb;
        background: #eff6ff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .ex-type-chip input {
        width: auto;
        height: auto;
        margin: 0;
        accent-color: #2563eb;
        flex-shrink: 0;
    }

    .ex-type-chip-title {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #1f2937;
        line-height: 1.25;
    }

    .ex-section-editor .form-group {
        margin-bottom: 10px;
    }

    .ex-section-editor label {
        margin-bottom: 5px;
        font-size: 12px;
        color: #475569;
    }

    .ex-section-editor .form-control {
        min-height: 36px;
        padding: 7px 12px;
        font-size: 13px;
    }

    @media (max-width: 1200px) {
        .ex-type-picker {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 991px) {
        .ex-type-picker {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 640px) {
        .ex-type-picker {
            grid-template-columns: 1fr;
        }
    }

    .ex-step-card {
        background: #fff;
        border: 1px solid var(--ex-border);
        border-radius: 24px;
        padding: 24px 28px 22px;
        margin-bottom: 18px;
        box-shadow: var(--ex-shadow-soft);
        border-top: 4px solid var(--ex-warning);
        background-image: radial-gradient(circle at top right, rgba(37, 99, 235, .08), transparent 26%);
    }

    .ex-step-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
        margin-bottom: 24px;
    }

    .ex-step-head h4 {
        margin: 0;
        font-size: 28px;
        font-weight: 800;
        color: var(--ex-text);
    }

    .ex-step-head p {
        margin: 8px 0 0;
        max-width: 760px;
        font-size: 14px;
        color: var(--ex-text-soft);
        line-height: 1.7;
    }

    .ex-step-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 9px 14px;
        border-radius: 999px;
        background: #eff6ff;
        color: var(--ex-primary-strong);
        font-size: 12px;
        font-weight: 800;
        white-space: nowrap;
    }

    .ex-step-track {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 10px;
        max-width: 1080px;
        margin: 0 auto;
    }

    .ex-step {
        position: relative;
        flex: 1;
        min-width: 0;
        text-align: center;
        color: var(--ex-text-muted);
    }

    .ex-step::after {
        content: '';
        position: absolute;
        top: 18px;
        left: calc(50% + 24px);
        width: calc(100% - 48px);
        height: 4px;
        background: #d6e0ea;
        z-index: 0;
    }

    .ex-step:last-child::after {
        display: none;
    }

    .ex-step.done::after,
    .ex-step.active::after {
        background: linear-gradient(90deg, #22c55e, #16a34a);
    }

    .ex-step-marker {
        position: relative;
        z-index: 1;
        width: 36px;
        height: 36px;
        border-radius: 50%;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e2e8f0;
        color: #64748b;
        font-size: 15px;
        font-weight: 800;
        border: 4px solid #fff;
        box-shadow: 0 0 0 1px #d6e0ea;
    }

    .ex-step.done .ex-step-marker,
    .ex-step.active .ex-step-marker {
        background: var(--ex-success);
        color: #fff;
        box-shadow: 0 0 0 1px var(--ex-success);
    }

    .ex-step-title {
        display: block;
        font-size: 17px;
        font-weight: 800;
        color: #334155;
        line-height: 1.35;
    }

    .ex-step-subtitle {
        display: block;
        margin-top: 6px;
        font-size: 12px;
        color: var(--ex-text-muted);
        line-height: 1.5;
    }

    .ex-step.done .ex-step-title,
    .ex-step.active .ex-step-title {
        color: var(--ex-text);
    }

    .ex-step-note {
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        gap: 14px;
        margin-top: 24px;
    }

    .ex-step-note-card {
        border: 1px solid var(--ex-border);
        border-radius: 18px;
        padding: 18px;
        background: linear-gradient(180deg, #ffffff, #f8fbff);
    }

    .ex-step-note-card strong {
        display: block;
        font-size: 14px;
        font-weight: 800;
        color: var(--ex-text);
    }

    .ex-step-note-card span {
        display: block;
        margin-top: 6px;
        font-size: 13px;
        line-height: 1.7;
        color: var(--ex-text-soft);
    }

    .ex-page-nav {
        position: sticky;
        top: 12px;
        z-index: 12;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin: 0 0 16px;
        padding: 12px;
        border: 1px solid rgba(199, 211, 224, .9);
        border-radius: 20px;
        background: rgba(255, 255, 255, .86);
        backdrop-filter: blur(12px);
        box-shadow: var(--ex-shadow-soft);
    }

    .ex-page-nav-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        min-height: 40px;
        padding: 8px 14px;
        border-radius: 999px;
        border: 1px solid #dbe5f0;
        background: #fff;
        color: var(--ex-text-soft);
        font-size: 12px;
        font-weight: 800;
        transition: all .2s ease;
    }

    .ex-page-nav-link:hover,
    .ex-page-nav-link:focus {
        color: var(--ex-primary-strong);
        border-color: #bfdbfe;
        text-decoration: none;
        transform: translateY(-1px);
    }

    .ex-command-cta {
        padding: 14px 16px;
        border-radius: 18px;
        border: 1px solid #dbe5f0;
        background: #fff;
        box-shadow: none;
    }

    .ex-command-cta-inner {
        display: grid;
        grid-template-columns: minmax(0, 1fr) auto;
        gap: 14px;
        align-items: center;
    }

    .ex-command-cta-copy {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .ex-command-cta-icon {
        position: relative;
        overflow: hidden;
        width: 42px;
        height: 42px;
        border-radius: 14px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-size: 17px;
        box-shadow: 0 10px 20px rgba(37, 99, 235, .14);
        flex-shrink: 0;
    }

    .ex-command-cta-icon .fa {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        margin: 0;
        line-height: 1;
        position: static;
    }

    .ex-command-cta-icon .fa::before {
        display: block;
        line-height: 1;
    }

    .ex-command-cta-copy strong {
        display: block;
        font-size: 16px;
        font-weight: 800;
        color: var(--ex-text);
        line-height: 1.25;
    }

    .ex-command-cta-copy span {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        line-height: 1.6;
        color: var(--ex-text-soft);
    }

    .ex-command-cta-actions {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .ex-command-cta-actions .ex-btn {
        min-width: unset;
        min-height: 38px;
        padding: 8px 14px;
        border-radius: 12px;
    }

    .ex-section-anchor {
        scroll-margin-top: 92px;
    }

    .ctr-header {
        margin-bottom: 18px;
    }

    .ctr-card {
        background: var(--ex-surface);
        border-radius: 22px;
        border: 1px solid var(--ex-border);
        padding: 22px;
        margin-bottom: 16px;
        box-shadow: var(--ex-shadow-soft);
    }

    .ctr-card h4 {
        font-size: 18px;
        font-weight: 800;
        color: var(--ex-text);
        margin: 0 0 16px;
        border-bottom: 1px solid #edf2f7;
        padding-bottom: 12px;
    }

    .ex-card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        flex-wrap: wrap;
        margin-bottom: 18px;
    }

    .ex-card-head h4 {
        border-bottom: none;
        padding-bottom: 0;
        margin-bottom: 6px;
    }

    .ex-card-head p {
        margin: 0;
        font-size: 13px;
        line-height: 1.7;
        color: var(--ex-text-soft);
    }

    .ex-toolbar {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ex-btn,
    .ex-wizard-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 42px;
        min-width: 140px;
        padding: 10px 18px;
        border-radius: 14px;
        border: 1px solid var(--ex-border);
        background: #fff;
        color: var(--ex-text-soft);
        font-size: 13px;
        font-weight: 800;
        line-height: 1.2;
        text-decoration: none;
        transition: all .2s ease;
    }

    .ex-btn:hover,
    .ex-btn:focus,
    .ex-wizard-btn:hover,
    .ex-wizard-btn:focus {
        text-decoration: none;
        transform: translateY(-1px);
        color: var(--ex-text);
    }

    .ex-btn[disabled],
    .ex-wizard-btn[disabled] {
        opacity: .55;
        cursor: not-allowed;
        pointer-events: none;
        transform: none;
        box-shadow: none;
    }

    .ex-btn-primary {
        background: linear-gradient(135deg, var(--ex-primary), var(--ex-primary-strong));
        color: #fff;
        border-color: transparent;
        box-shadow: 0 14px 26px rgba(37, 99, 235, .18);
    }

    .ex-btn-primary:hover,
    .ex-btn-primary:focus {
        color: #fff;
    }

    .ex-btn-soft {
        background: var(--ex-surface-soft);
        color: var(--ex-primary-strong);
        border-color: #bfdbfe;
    }

    .ex-btn-warning {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: #fff;
        border-color: transparent;
    }

    .ex-btn-danger,
    .ex-wizard-btn-primary {
        background: linear-gradient(135deg, #f43f5e, var(--ex-danger));
        color: #fff;
        border-color: transparent;
    }

    .ex-btn-warning:hover,
    .ex-btn-warning:focus,
    .ex-btn-danger:hover,
    .ex-btn-danger:focus,
    .ex-wizard-btn-primary:hover,
    .ex-wizard-btn-primary:focus {
        color: #fff;
    }

    .ex-settings-summary {
        overflow: hidden;
        border: 1px solid #dbe5f0;
        border-radius: 18px;
        background: #fff;
    }

    .ex-summary-group {
        padding: 22px 24px;
    }

    .ex-summary-group + .ex-summary-group {
        border-top: 1px solid #dbe5f0;
    }

    .ex-summary-heading {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 8px;
    }

    .ex-summary-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 34px;
        height: 34px;
        flex: none;
        border-radius: 11px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 900;
    }

    .ex-summary-heading strong {
        display: block;
        color: #0f172a;
        font-size: 15px;
        font-weight: 800;
    }

    .ex-summary-heading small {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 12px;
    }

    .ex-summary-list {
        margin: 0;
    }

    .ex-summary-row {
        display: grid;
        grid-template-columns: minmax(150px, 28%) minmax(0, 1fr);
        gap: 20px;
        padding: 11px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .ex-summary-row:last-child {
        border-bottom: 0;
    }

    .ex-summary-row dt {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
    }

    .ex-summary-row dd {
        margin: 0;
        color: #172033;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.5;
        overflow-wrap: anywhere;
    }

    .ex-summary-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #1d4ed8;
    }

    .ex-summary-progress {
        padding: 16px 24px 20px;
        border-top: 1px solid #dbe5f0;
        background: #f8fbff;
    }

    .ex-progress-top {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        align-items: center;
        margin-bottom: 10px;
        flex-wrap: wrap;
    }

    .ex-progress-top strong {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 900;
        color: var(--ex-text);
    }

    .ex-progress-top strong::before {
        content: "\f0ae";
        width: 28px;
        height: 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-family: FontAwesome;
        font-weight: normal;
    }

    .ex-progress-top span {
        padding: 6px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 12px;
        font-weight: 900;
    }

    .ex-progress-bar {
        width: 100%;
        height: 8px;
        overflow: hidden;
        border-radius: 999px;
        background: #e2e8f0;
    }

    .ex-progress-bar > span {
        display: block;
        height: 100%;
        border-radius: inherit;
        background: linear-gradient(90deg, #16a34a, #0ea5e9, #2563eb);
        box-shadow: 0 0 14px rgba(14, 165, 233, .25);
    }

    .exam-show-shell .center-form-modal-card select.form-control {
        height: 48px;
        min-height: 48px;
        padding: 8px 34px 8px 12px;
        font-size: 13px;
        line-height: 1.3;
    }

    .ex-settings-form-grid {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .ex-setting-group {
        position: relative;
        overflow: hidden;
        padding: 18px 20px;
        border: 1px solid #dbeafe;
        border-radius: 20px;
        background: #ffffff;
        box-shadow: 0 10px 28px rgba(15, 23, 42, .035);
    }

    .ex-setting-group::before {
        content: "";
        position: absolute;
        inset: 0;
        pointer-events: none;
        border-radius: inherit;
        border-top: 1px solid rgba(255, 255, 255, .9);
    }

    .ex-setting-group-head {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 16px;
        position: relative;
        z-index: 1;
    }

    .ex-setting-group-icon {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: 12px;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        color: #2563eb;
        box-shadow: inset 0 0 0 1px rgba(99, 102, 241, .08);
    }

    .ex-setting-group-title {
        margin: 0;
        font-size: 14px;
        font-weight: 800;
        color: #0f172a;
    }

    .ex-setting-group-desc {
        margin-top: 3px;
        font-size: 11px;
        line-height: 1.55;
        color: #64748b;
    }

    .ex-setting-grid {
        display: grid;
        grid-template-columns: repeat(12, minmax(0, 1fr));
        gap: 14px;
        position: relative;
        z-index: 1;
    }

    .ex-setting-grid > .form-group {
        min-width: 0;
    }

    .ex-info-settings .ex-setting-grid {
        row-gap: 16px;
    }

    .ex-info-settings .form-group label {
        color: #475569;
    }

    .ex-score-panel {
        display: flex;
        flex-direction: column;
        gap: 14px;
    }

    .ex-score-overview {
        display: grid;
        grid-template-columns: 1fr 1.25fr 1.5fr;
        gap: 12px;
    }

    .ex-score-card {
        padding: 14px;
        border-radius: 16px;
        border: 1px solid #dbeafe;
        background: #ffffff;
        box-shadow: 0 8px 22px rgba(15, 23, 42, .04);
    }

    .ex-score-card-total {
        border-color: #bbf7d0;
        background: linear-gradient(135deg, #f0fdf4 0%, #ffffff 62%);
    }

    .ex-score-card-head {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 12px;
        font-weight: 800;
        color: #334155;
    }

    .ex-score-card-head i {
        color: #2563eb;
    }

    .ex-score-card-total .ex-score-card-head i {
        color: #16a34a;
    }

    .ex-score-input-line {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ex-score-input-line .form-control {
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
    }

    .ex-score-unit {
        flex-shrink: 0;
        padding: 8px 10px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
    }

    .ex-score-mini-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .ex-score-mini-grid-3 {
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }

    .ex-score-mini {
        min-width: 0;
    }

    .ex-score-mini span {
        display: block;
        margin-bottom: 5px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
    }

    .ex-score-mini .form-control {
        font-size: 16px;
        font-weight: 800;
        color: #0f172a;
    }

    .ex-score-controls {
        padding: 12px;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px dashed #cbd5e1;
    }

    .ex-jlpt-rules-card {
        position: relative;
        overflow: hidden;
        margin-top: 12px;
        padding: 14px;
        border: 1px solid #bfdbfe;
        border-radius: 18px;
        background:
            radial-gradient(circle at 100% 0%, rgba(14, 165, 233, .16), transparent 30%),
            linear-gradient(135deg, #ffffff 0%, #f8fbff 48%, #eef6ff 100%);
        box-shadow: 0 14px 30px rgba(37, 99, 235, .08);
        color: #334155;
    }

    .ex-jlpt-rules-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 5px;
        background: linear-gradient(180deg, #2563eb, #06b6d4);
    }

    .ex-jlpt-head {
        display: flex;
        align-items: center;
        gap: 11px;
        margin-bottom: 11px;
        flex-wrap: wrap;
    }

    .ex-jlpt-icon {
        width: 38px;
        height: 38px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #2563eb, #0891b2);
        color: #fff;
        box-shadow: 0 10px 18px rgba(37, 99, 235, .22);
        flex-shrink: 0;
    }

    .ex-jlpt-title {
        font-size: 13px;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.25;
    }

    .ex-jlpt-subtitle {
        margin-top: 2px;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
    }

    .ex-jlpt-pass-badge {
        margin-left: auto;
        min-width: 82px;
        padding: 8px 10px;
        border-radius: 14px;
        background: #0f172a;
        color: #fff;
        text-align: center;
        box-shadow: 0 10px 22px rgba(15, 23, 42, .14);
    }

    .ex-jlpt-pass-badge strong {
        display: block;
        font-size: 18px;
        line-height: 1;
        font-weight: 900;
        color: #fff;
    }

    .ex-jlpt-pass-badge span {
        display: block;
        margin-top: 2px;
        font-size: 10px;
        font-weight: 800;
        color: #cbd5e1;
    }

    .ex-jlpt-note {
        display: flex;
        align-items: flex-start;
        gap: 8px;
        margin-bottom: 11px;
        padding: 9px 10px;
        border-radius: 13px;
        background: rgba(255, 255, 255, .72);
        border: 1px solid rgba(191, 219, 254, .85);
        font-size: 11px;
        line-height: 1.6;
        color: #475569;
    }

    .ex-jlpt-note i {
        margin-top: 2px;
        color: #2563eb;
    }

    .ex-jlpt-rule-list {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 8px;
    }

    .ex-jlpt-rule-row {
        padding: 9px 10px;
        border-radius: 13px;
        background: #fff;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 0 rgba(255, 255, 255, .85) inset;
    }

    .ex-jlpt-rule-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 7px;
        font-size: 11px;
    }

    .ex-jlpt-rule-label {
        font-weight: 800;
        color: #334155;
    }

    .ex-jlpt-rule-value {
        font-weight: 900;
        color: #1d4ed8;
        white-space: nowrap;
    }

    .ex-jlpt-rule-track {
        height: 6px;
        border-radius: 999px;
        background: #e2e8f0;
        overflow: hidden;
    }

    .ex-jlpt-rule-bar {
        height: 100%;
        border-radius: 999px;
        background: linear-gradient(90deg, #2563eb, #06b6d4);
    }

    .ex-setting-col-2 { grid-column: span 2; }
    .ex-setting-col-3 { grid-column: span 3; }
    .ex-setting-col-4 { grid-column: span 4; }
    .ex-setting-col-6 { grid-column: span 6; }
    .ex-setting-col-8 { grid-column: span 8; }
    .ex-setting-col-12 { grid-column: span 12; }

    .center-form-modal-overlay .form-group {
        margin-bottom: 0;
    }

    .exam-show-shell .form-group label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .exam-show-shell .form-control {
        min-height: 44px;
        border-radius: 13px !important;
        border: 1.5px solid #d9e2f1;
        box-shadow: none;
        background: #ffffff;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .exam-show-shell .form-control[readonly],
    .exam-show-shell .form-control:disabled {
        background: #f8fafc;
        color: #475569;
        opacity: 1;
    }

    .exam-show-shell .form-control:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 4px rgba(59, 130, 246, .12);
    }

    .ex-choice-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .ex-choice-card {
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 48px;
        padding: 10px 12px;
        border: 1px solid #dbe5f0;
        border-radius: 14px;
        background: #ffffff;
        cursor: pointer;
        transition: all .2s ease;
    }

    .ex-choice-card:hover {
        border-color: #93c5fd;
        background: #f8fbff;
    }

    .ex-choice-card input {
        margin: 0;
    }

    .ex-choice-card strong {
        font-size: 13px;
        color: #0f172a;
    }

    .ex-structure-editor {
        margin: 6px 0 18px;
        padding: 18px;
        border: 1px dashed #bfdbfe;
        border-radius: 20px;
        background:
            radial-gradient(circle at 100% 0%, rgba(14, 165, 233, .1), transparent 28%),
            linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .85);
    }

    .ex-structure-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }

    .ex-structure-title {
        font-weight: 900;
        color: #0f172a;
        font-size: 15px;
    }

    .ex-structure-title i {
        color: #2563eb;
    }

    .ex-structure-desc {
        font-size: 12px;
        color: #64748b;
        line-height: 1.6;
        margin-top: 4px;
    }

    .ex-section-edit-card {
        --section-accent: #2563eb;
        --section-accent-soft: #eff6ff;
        position: relative;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-left: 7px solid var(--section-accent);
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .04);
        background: linear-gradient(90deg, var(--section-accent-soft), #ffffff 16%);
        overflow: hidden;
    }

    .ex-section-edit-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--section-accent), transparent 68%);
        opacity: .45;
    }

    .ex-section-edit-card > .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .ex-section-edit-card > .row > [class*="col-md-"] {
        padding-left: 6px;
        padding-right: 6px;
        margin-bottom: 12px;
    }

    .ex-section-edit-card > .row .form-group,
    .ex-section-edit-card > .form-group {
        padding: 10px;
        border: 1px solid #e8eef8;
        border-radius: 14px;
        background: #f8fafc;
    }

    .ex-section-edit-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #eff6ff;
    }

    .ex-section-edit-title {
        font-weight: 900;
        color: var(--section-accent);
        font-size: 14px;
    }

    .ex-section-edit-meta {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        margin-top: 7px;
    }

    .ex-section-edit-meta span {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 9px;
        border-radius: 999px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 800;
    }

    .ex-danger-circle {
        width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #fecdd3;
        border-radius: 999px;
        background: #fff1f2;
        color: #e11d48;
        cursor: pointer;
        transition: all .2s ease;
    }

    .ex-danger-circle:hover {
        background: #e11d48;
        color: #fff;
    }

    .ex-mondai-panel {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px dashed #cbd5e1;
    }

    .ex-mondai-panel-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 12px;
    }

    .ex-mondai-panel-title {
        margin: 0;
        font-size: 13px;
        font-weight: 900;
        color: #0f172a;
    }

    .ex-mondai-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ex-mondai-card {
        position: relative;
        padding: 14px;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 16px;
        background: linear-gradient(135deg, #ffffff 0%, #eff6ff 100%);
        box-shadow: 0 10px 22px rgba(2, 132, 199, .06);
    }

    .ex-mondai-card-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 12px;
        padding-right: 38px;
    }

    .ex-mondai-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        font-weight: 900;
        color: #1e3a8a;
    }

    .ex-mondai-index {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        border-radius: 9px;
        background: #2563eb;
        color: #ffffff;
        font-size: 11px;
        font-weight: 900;
    }

    .ex-mondai-meta {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .ex-mondai-meta span {
        padding: 5px 8px;
        border-radius: 999px;
        background: #ffffff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        font-size: 11px;
        font-weight: 800;
    }

    .ex-mondai-grid {
        display: grid;
        grid-template-columns: 2fr 1.15fr 1fr 1.05fr 1fr 1fr;
        gap: 10px;
        align-items: end;
    }

    .ex-mondai-field {
        min-width: 0;
    }

    .ex-mondai-field label {
        display: block;
        margin-bottom: 5px;
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
    }

    .ex-mondai-field .form-control {
        min-height: 40px;
        font-size: 13px;
    }

    .ex-mondai-field-full {
        grid-column: 1 / -1;
    }

    .ex-mondai-panel .ex-btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-color: transparent;
        color: #fff;
    }

    .ex-form-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        margin-top: 18px;
        flex-wrap: wrap;
    }

    .ex-form-footer-meta {
        margin: 0;
        font-size: 12px;
        line-height: 1.6;
        color: var(--ex-text-soft);
    }

    .ex-form-footer-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    @media (max-width: 991px) {
        .ex-score-overview {
            grid-template-columns: 1fr;
        }

        .ex-score-mini-grid-3 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ex-mondai-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .ex-setting-col-2,
        .ex-setting-col-3,
        .ex-setting-col-4,
        .ex-setting-col-6,
        .ex-setting-col-8 {
            grid-column: span 6;
        }
    }

    @media (max-width: 640px) {
        .ex-score-mini-grid,
        .ex-score-mini-grid-3 {
            grid-template-columns: 1fr;
        }

        .ex-choice-grid,
        .ex-mondai-grid {
            grid-template-columns: 1fr;
        }

        .ex-mondai-card-head {
            flex-direction: column;
            padding-right: 38px;
        }

        .ex-setting-col-2,
        .ex-setting-col-3,
        .ex-setting-col-4,
        .ex-setting-col-6,
        .ex-setting-col-8 {
            grid-column: span 12;
        }
    }

    .ex-counter {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 12px;
        border-radius: 999px;
        background: #eff6ff;
        color: var(--ex-primary-strong);
        font-size: 12px;
        font-weight: 800;
    }

    .ctr-q {
        padding: 18px;
        border-radius: 18px;
        border: 1px solid #e8eef5;
        margin-bottom: 14px;
        background: linear-gradient(180deg, #ffffff, #fbfdff);
        transition: transform .2s ease, border-color .2s ease, box-shadow .2s ease;
    }

    .ctr-q:hover {
        border-color: #bfdbfe;
        box-shadow: 0 14px 28px rgba(59, 130, 246, .08);
        transform: translateY(-1px);
    }

    .ctr-q-group {
        border-style: dashed;
        border-color: #c7d2fe;
        background: linear-gradient(180deg, #f8fbff, #ffffff);
    }

    .ctr-q-group:hover {
        transform: none;
    }

    .ctr-q-child {
        margin-left: 0;
        border-left: 0;
    }

    .ex-added-list {
        max-height: min(65vh, 600px);
        overflow-y: auto;
        overscroll-behavior: contain;
        padding: 4px 8px 4px 4px;
    }

    .ex-added-list .ctr-q.is-collapsed > :not(.ex-question-head):not(.ex-group-head) {
        display: none;
    }

    .ex-added-list .ctr-q.is-collapsed .ex-question-title-main {
        display: flex;
        align-items: baseline;
        gap: 8px;
    }

    .ex-added-list .ctr-q.is-collapsed .ex-question-title-main strong {
        flex: none;
    }

    .ex-added-list .ctr-q.is-collapsed .ex-question-title-content,
    .ex-added-list .ctr-q.is-collapsed .ex-group-title {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
    }

    .ex-added-list .ctr-q.is-collapsed .ex-question-title-content {
        -webkit-line-clamp: 1;
        min-width: 0;
    }

    .ex-added-list .ctr-q.is-collapsed .ex-group-head .ex-group-meta + .ex-group-meta {
        display: none;
    }

    .ex-added-list .ctr-q.is-collapsed {
        padding: 12px 14px;
        margin-bottom: 8px;
    }

    .ex-added-list .ctr-q.is-collapsed > .ex-question-head,
    .ex-added-list .ctr-q.is-collapsed > .ex-group-head {
        margin-bottom: 0;
    }

    .ex-added-list .ex-added-toggle {
        color: #2563eb;
    }

    .ex-added-list .ex-added-toggle i {
        transition: transform .2s ease;
    }

    .ex-added-list .ctr-q:not(.is-collapsed) > .ex-question-head .ex-added-toggle i,
    .ex-added-list .ctr-q:not(.is-collapsed) > .ex-group-head .ex-added-toggle i {
        transform: rotate(180deg);
    }

    .ex-added-list .ctr-q > .ex-question-head,
    .ex-added-list .ctr-q > .ex-group-head {
        cursor: pointer;
    }

    .ex-mondai-group {
        margin-bottom: 18px;
        padding: 18px;
        border: 1px dashed #cbdaf7;
        border-radius: 28px;
        background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
        box-shadow: var(--ex-shadow-soft);
    }

    .ex-section-question-group {
        margin-bottom: 24px;
    }

    .ex-section-question-head {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 16px;
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
    }

    .ex-section-question-number {
        min-width: 44px;
        color: #1d4ed8;
        font-size: 34px;
        line-height: 1;
    }

    .ex-mondai-group-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        cursor: pointer;
        list-style: none;
    }

    .ex-mondai-group-head::-webkit-details-marker {
        display: none;
    }

    .ex-mondai-group-head:focus-visible {
        outline: 3px solid #2563eb;
        outline-offset: 4px;
        border-radius: 12px;
    }

    .ex-mondai-group-chevron {
        color: #2563eb;
        transition: transform .2s ease;
    }

    .ex-mondai-group[open] .ex-mondai-group-chevron {
        transform: rotate(180deg);
    }

    .ex-mondai-group-pill {
        display: inline-flex;
        align-items: center;
        min-height: 34px;
        padding: 0 18px;
        border-radius: 999px;
        background: #eef4ff;
        border: 1px solid #dbeafe;
        color: #1d4ed8;
        font-size: 14px;
        font-weight: 800;
    }

    .ex-mondai-group-text {
        margin: 14px 0;
        font-size: 25px;
        line-height: 1.75;
        font-weight: 700;
        color: #0f172a;
        letter-spacing: .01em;
    }

    .ex-mondai-group-text > :first-child {
        margin-top: 0;
    }

    .ex-mondai-group-text > :last-child {
        margin-bottom: 0;
    }

    .ex-mondai-group-body .ctr-q {
        margin-bottom: 12px;
    }

    .ex-mondai-group-body {
        margin-top: 16px;
    }

    .ex-mondai-group-body .ctr-q:last-child {
        margin-bottom: 0;
    }

    .ex-group-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 14px;
        margin-bottom: 10px;
    }

    .ex-group-title {
        margin: 0;
        font-size: 17px;
        line-height: 1.7;
        color: #0f172a;
        font-weight: 500;
    }

    .ex-group-title strong,
    .ex-group-title b {
        font-weight: 800;
    }

    .ex-group-meta {
        margin-top: 8px;
        font-size: 12px;
        color: #64748b;
        line-height: 1.7;
    }

    .ex-group-children {
        margin-top: 14px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .ex-section-card {
        cursor: pointer;
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease, background .2s ease;
    }

    .ex-section-card:hover {
        transform: translateY(-1px);
        border-color: #93c5fd !important;
        box-shadow: 0 14px 28px rgba(37, 99, 235, .08);
    }

    .ex-section-card.is-active {
        border-color: #2563eb !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12), 0 16px 28px rgba(37, 99, 235, .10);
        background: linear-gradient(180deg, #ffffff, #eff6ff) !important;
    }

    .ex-section-choice {
        width: 20px;
        height: 20px;
        margin: 2px 0 0;
        flex: none;
        accent-color: #2563eb;
        cursor: pointer;
    }

    .ex-section-type-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 7px;
    }

    .ex-section-type-item {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 4px 0;
        color: #475569;
        font-size: 11px;
        font-weight: 600;
    }

    .ex-section-type-check {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        flex: none;
        border-radius: 50%;
        background: #d1fae5;
        color: #065f46;
        font-size: 13px;
    }

    .ex-section-guide {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-top: 12px;
        padding: 12px 14px;
        border: 1px solid #93c5fd;
        border-left: 4px solid #2563eb;
        border-radius: 12px;
        background: #eff6ff;
        color: #1e40af;
        font-size: 13px;
        line-height: 1.6;
    }

    .ex-section-guide i {
        margin-top: 3px;
        font-size: 16px;
    }

    .ex-target-bar {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid #dbe5f0;
        background: #f8fafc;
        margin-bottom: 12px;
    }

    .ex-target-bar.is-active {
        display: flex;
        border-left: 4px solid #2563eb;
    }

    .ex-target-bar.is-empty {
        display: flex;
        border-left: 4px solid #fb923c;
        border-color: #fed7aa;
        background: #fffaf5;
    }

    .ex-page-notice {
        position: fixed;
        right: 24px;
        top: 82px;
        z-index: 10030;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        max-width: 430px;
        padding: 13px 15px;
        border: 1px solid #bfdbfe;
        border-left: 4px solid #2563eb;
        border-radius: 16px;
        background: #eff6ff;
        color: #1e3a8a;
        box-shadow: 0 18px 38px rgba(15, 23, 42, .16);
        font-size: 13px;
        font-weight: 700;
        line-height: 1.55;
        opacity: 0;
        pointer-events: none;
        transform: translateY(-12px);
        transition: opacity .2s ease, transform .2s ease;
    }

    .ex-page-notice.is-visible {
        opacity: 1;
        transform: translateY(0);
    }

    .ex-page-notice.is-warning {
        border-color: #fed7aa;
        border-left-color: #f97316;
        background: #fff7ed;
        color: #9a3412;
    }

    .ex-page-notice.is-error {
        border-color: #fecaca;
        border-left-color: #e11d48;
        background: #fff1f2;
        color: #9f1239;
    }

    .ex-page-notice i {
        margin-top: 2px;
        flex-shrink: 0;
    }

    .ex-question-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 14px;
    }

    .ex-question-title {
        margin: 0;
        font-size: 15px;
        line-height: 1.7;
        color: var(--ex-text);
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
    }

    .ex-question-title strong {
        color: var(--ex-primary-strong);
    }

    .ex-question-title-main {
        flex: 1;
        min-width: 0;
    }

    .ex-question-title-content {
        display: inline;
    }

    .ex-question-title-content > :first-child {
        margin-top: 0;
    }

    .ex-question-title-content > :last-child {
        margin-bottom: 0;
    }

    .ex-question-points {
        color: var(--ex-text-muted);
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    .ex-question-actions {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .ex-icon-btn {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        border: 1px solid var(--ex-border);
        background: #fff;
        color: var(--ex-text-soft);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all .2s ease;
    }

    .ex-icon-btn:hover {
        transform: translateY(-1px);
        text-decoration: none;
    }

    .ex-icon-btn-preview:hover {
        color: var(--ex-primary-strong);
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .ex-icon-btn-edit:hover {
        color: #1d4ed8;
        border-color: #bfdbfe;
        background: #eff6ff;
    }

    .ex-icon-btn-delete:hover {
        color: #be123c;
        border-color: #fecdd3;
        background: #fff1f2;
    }

    .ctr-answer {
        padding: 4px 10px;
        margin: 2px 0;
        border-radius: 6px;
        font-size: 13px;
    }

    .ctr-answer-correct {
        background: #d1fae5;
        border-left: 3px solid #10b981;
    }

    .ctr-answer-wrong {
        background: #f8fafc;
        border-left: 3px solid #e2e8f0;
    }

    .qc-type-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 8px;
        margin-top: 6px;
        margin-bottom: 16px;
    }

    .qc-type-card {
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        padding: 12px 8px;
        text-align: center;
        cursor: pointer;
        transition: all .2s;
        font-size: 11px;
        font-weight: 500;
        color: #64748b;
    }

    .qc-type-card:hover {
        border-color: var(--ex-primary);
        background: #eff6ff;
    }

    .qc-type-card.active {
        border-color: var(--ex-primary);
        background: #eff6ff;
        color: var(--ex-primary-strong);
        font-weight: 700;
    }

    .qc-type-card .icon {
        font-size: 24px;
        display: block;
        margin-bottom: 6px;
    }

    .qc-type-card input {
        display: none;
    }

    .qc-answer {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 8px;
        padding: 10px 14px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        background: #fafbfc;
        transition: border-color .2s;
    }

    .qc-answer:hover {
        border-color: var(--ex-primary);
    }

    .qc-answer.correct {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .qc-answer input[type=text] {
        flex: 1;
        border: none;
        background: transparent;
        font-size: 13px;
        outline: none;
    }

    .qc-answer input[type=radio],
    .qc-answer input[type=checkbox] {
        accent-color: #10b981;
        width: 16px;
        height: 16px;
        cursor: pointer;
    }

    .qc-answer .remove-ans {
        color: #ef4444;
        cursor: pointer;
        font-size: 12px;
        padding: 4px;
    }

    .qp-option {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        border-radius: 12px;
        border: 1.5px solid #e2e8f0;
        margin-top: 8px;
        background: #fff;
        font-size: 14px;
        transition: all .2s;
    }

    .qp-option.correct {
        border-color: #10b981;
        background: #f0fdf4;
    }

    .qp-option.correct .qp-icon {
        color: #10b981;
    }

    .qp-icon {
        margin-right: 10px;
        display: flex;
        align-items: center;
    }

    .qp-option-label {
        flex: 1;
        min-width: 0;
    }

    .qp-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-top: 12px;
    }

    @media (max-width: 1200px) {
        .qp-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 575px) {
        .qp-grid {
            grid-template-columns: 1fr;
        }
    }

    .qp-grid .qp-option {
        margin-top: 0;
        height: 100%;
        align-items: flex-start;
        padding: 12px;
    }

    .qp-grid .qp-option-label img {
        max-width: 100% !important;
        height: auto !important;
    }

    .qp-grid .qp-icon {
        margin-top: 2px;
    }

    .qp-option-prefix {
        display: inline-block;
        min-width: 22px;
        margin-right: 6px;
        font-weight: 700;
        color: #334155;
    }

    .qp-manual-card {
        margin-top: 8px;
        padding: 14px 16px;
        border-radius: 16px;
        border: 1px solid #dbeafe;
        background: linear-gradient(180deg, #f8fbff 0%, #ffffff 100%);
    }

    .qp-manual-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 10px;
        flex-wrap: wrap;
    }

    .qp-manual-title {
        font-size: 11px;
        font-weight: 800;
        color: #1d4ed8;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .qp-manual-desc {
        margin-top: 4px;
        font-size: 13px;
        line-height: 1.55;
        color: #475569;
    }

    .qp-manual-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 10px;
    }

    .qp-manual-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border-radius: 999px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 700;
    }

    .qp-manual-editor {
        margin-top: 14px;
        border-radius: 14px;
        border: 1.5px solid #dbeafe;
        background: #fff;
        overflow: hidden;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .9);
    }

    .qp-manual-editor-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border-bottom: 1px solid #e2e8f0;
        background: #f8fbff;
        font-size: 11px;
        color: #64748b;
        font-weight: 700;
    }

    .qp-manual-editor-body {
        min-height: 90px;
        padding: 16px;
        font-size: 14px;
        color: #94a3b8;
        line-height: 1.6;
    }

    .qp-manual-editor-body > :first-child,
    .qp-manual-sample-content > :first-child {
        margin-top: 0;
    }

    .qp-manual-editor-body > :last-child,
    .qp-manual-sample-content > :last-child {
        margin-bottom: 0;
    }

    .qp-manual-recorder {
        margin-top: 14px;
        padding: 14px;
        border-radius: 14px;
        border: 1px dashed #c7d2fe;
        background: #fff;
    }

    .qp-manual-recorder-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .qp-manual-recorder-title {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }

    .qp-manual-recorder-timer {
        padding: 7px 12px;
        border-radius: 999px;
        background: #eef2ff;
        color: #4338ca;
        font-size: 12px;
        font-weight: 800;
    }

    .qp-manual-recorder-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 12px;
    }

    .qp-manual-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 12px;
        border-radius: 12px;
        border: 1px solid #dbeafe;
        background: #f8fbff;
        color: #1e3a8a;
        font-size: 12px;
        font-weight: 700;
    }

    .qp-manual-upload {
        margin-top: 14px;
        padding: 18px 16px;
        border-radius: 14px;
        border: 1.5px dashed #bfdbfe;
        background: #fff;
        text-align: center;
    }

    .qp-manual-upload-icon {
        width: 44px;
        height: 44px;
        margin: 0 auto 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 18px;
    }

    .qp-manual-upload-title {
        font-size: 13px;
        font-weight: 800;
        color: #0f172a;
    }

    .qp-manual-upload-desc {
        margin-top: 6px;
        font-size: 12px;
        color: #64748b;
        line-height: 1.55;
    }

    .qp-manual-sample {
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        border: 1px solid #bbf7d0;
        background: #f0fdf4;
    }

    .qp-manual-sample-title {
        font-size: 11px;
        font-weight: 800;
        color: #15803d;
        text-transform: uppercase;
        letter-spacing: .05em;
    }

    .qp-manual-sample-content {
        margin-top: 8px;
        font-size: 13px;
        line-height: 1.6;
        color: #166534;
    }

    .qp-type-badge {
        display: inline-flex;
        align-items: center;
        font-size: 10px;
        font-weight: 800;
        padding: 4px 8px;
        border-radius: 999px;
        text-transform: uppercase;
        margin-left: 10px;
        letter-spacing: .03em;
    }

    @media (max-width: 991px) {
        .ex-mondai-group {
            padding: 16px 18px;
            border-radius: 22px;
        }

        .ex-mondai-group-pill {
            min-height: 32px;
            padding: 0 14px;
            font-size: 13px;
        }

        .ex-mondai-group-text {
            font-size: 20px;
        }
    }

    @media (max-width: 640px) {
        .ex-mondai-group-text {
            font-size: 17px;
            line-height: 1.7;
        }
    }

    .qp-match-row {
        display: flex;
        gap: 12px;
        margin-top: 8px;
    }

    .qp-match-left {
        flex: 1;
        padding: 10px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 13px;
    }

    .qp-match-right {
        flex: 1;
        padding: 10px;
        background: #f0fdf4;
        border: 1.5px dashed #10b981;
        border-radius: 8px;
        font-size: 13px;
        color: #166534;
        font-weight: 500;
    }

    .qp-option-label > :first-child,
    .qp-match-left > :first-child,
    .qp-match-right > :first-child,
    .ex-group-title > :first-child,
    .ex-group-meta > :first-child {
        margin-top: 0;
    }

    .qp-option-label > :last-child,
    .qp-match-left > :last-child,
    .qp-match-right > :last-child,
    .ex-group-title > :last-child,
    .ex-group-meta > :last-child {
        margin-bottom: 0;
    }

    .imp-tab {
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        font-weight: 700;
        color: var(--ex-text-soft);
        cursor: pointer;
        transition: all .2s;
        font-size: 12px;
    }

    .imp-tab.active {
        color: var(--ex-primary-strong);
        border-color: #bfdbfe;
        background: #eff6ff;
        box-shadow: none;
    }

    .imp-tab:hover:not(.active) {
        color: var(--ex-text);
        background: #f8fafc;
    }

    .exam-q-item {
        padding: 12px 14px;
        border-bottom: 1px solid #eef2f7;
        cursor: pointer;
        transition: background .15s;
    }

    .exam-q-item:hover {
        background: #f8fbff;
    }

    .exam-q-item.selected {
        background: #eff6ff;
        border-left: 3px solid var(--ex-primary);
    }

    .qp2-option {
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        margin-top: 5px;
        font-size: 12px;
        background: #fff;
    }

    .qp2-option.correct {
        border-color: #10b981;
        background: #f0fdf4;
        color: #166534;
    }

    .ex-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 10px;
        padding: 34px 18px;
        border-radius: 20px;
        border: 1px dashed var(--ex-border-strong);
        background: linear-gradient(180deg, #fbfdff, #f8fbff);
        text-align: center;
    }

    .ex-empty-icon {
        width: 64px;
        height: 64px;
        border-radius: 20px;
        background: #eff6ff;
        color: var(--ex-primary-strong);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .ex-empty-state strong {
        font-size: 18px;
        font-weight: 800;
        color: var(--ex-text);
    }

    .ex-empty-state span {
        max-width: 520px;
        font-size: 13px;
        line-height: 1.7;
        color: var(--ex-text-soft);
    }

    .ex-import-container {
        display: none;
    }

    .ex-import-container.is-open {
        display: block;
    }

    .ex-import-tabs {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
        padding: 4px 0 2px;
    }

    .ex-import-panel {
        padding: 16px;
        border-radius: 16px;
        border: 1px solid var(--ex-border);
        background: #fff;
    }

    .ex-inline-form {
        display: flex;
        gap: 12px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .ex-inline-form > div {
        min-width: 180px;
        flex: 1;
    }

    .ex-cat-shell {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .ex-cat-summary-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        gap: 14px;
    }

    .ex-cat-summary-card {
        padding: 16px 18px;
        border-radius: 18px;
        border: 1px solid var(--ex-border);
        background: linear-gradient(180deg, #ffffff, #f8fbff);
        box-shadow: var(--ex-shadow-soft);
    }

    .ex-cat-summary-card.is-profile {
        border-color: #bfdbfe;
        background: linear-gradient(180deg, #f8fbff, #eff6ff);
    }

    .ex-cat-summary-card.is-inventory {
        border-color: #bbf7d0;
        background: linear-gradient(180deg, #f7fff8, #ecfdf5);
    }

    .ex-cat-summary-head {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 800;
        color: var(--ex-text);
    }

    .ex-cat-summary-icon {
        width: 34px;
        height: 34px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
    }

    .ex-cat-summary-card.is-profile .ex-cat-summary-icon {
        background: rgba(37, 99, 235, .12);
        color: var(--ex-primary-strong);
    }

    .ex-cat-summary-card.is-inventory .ex-cat-summary-icon {
        background: rgba(22, 163, 74, .12);
        color: var(--ex-success);
    }

    .ex-cat-summary-items {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 12px;
    }

    .ex-cat-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 12px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .84);
        border: 1px solid rgba(148, 163, 184, .24);
        font-size: 12px;
        font-weight: 700;
        color: var(--ex-text-soft);
    }

    .ex-cat-pill strong {
        color: var(--ex-text);
    }

    .ex-cat-mode-switch {
        display: inline-flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .ex-cat-mode-chip {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 11px 18px;
        border: 1.5px solid var(--ex-border);
        border-radius: 14px;
        background: #fff;
        color: var(--ex-text-soft);
        cursor: pointer;
        transition: all .2s;
        font-size: 13px;
        font-weight: 700;
    }

    .ex-cat-mode-chip input {
        accent-color: var(--ex-primary);
        margin: 0;
    }

    .ex-cat-mode-chip.is-active {
        border-color: #bfdbfe;
        background: #eff6ff;
        color: var(--ex-primary-strong);
        box-shadow: inset 0 0 0 1px rgba(191, 219, 254, .45);
    }

    .ex-cat-mode-chip:hover {
        border-color: #bfdbfe;
        color: var(--ex-text);
    }

    .ex-cat-form {
        padding: 18px;
        border-radius: 20px;
        border: 1px solid var(--ex-border);
        background: linear-gradient(180deg, #ffffff, #f8fbff);
    }

    .ex-cat-auto-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.4fr) minmax(0, .7fr);
        gap: 14px;
        align-items: start;
    }

    .ex-cat-manual-grid {
        display: grid;
        grid-template-columns: 1.1fr .8fr repeat(3, minmax(0, 1fr)) auto;
        gap: 14px;
        align-items: start;
    }

    .ex-cat-field label {
        display: block;
        margin-bottom: 6px;
        font-size: 12px;
        font-weight: 700;
        color: var(--ex-text-soft);
    }

    .ex-cat-field .is-required {
        color: #ef4444;
    }

    .ex-cat-field .field-hint {
        margin-top: 6px;
        font-size: 11px;
        line-height: 1.55;
        color: var(--ex-text-muted);
    }

    .ex-cat-field .field-meta {
        margin-top: 6px;
        font-size: 11px;
        line-height: 1.55;
        font-weight: 700;
    }

    .ex-cat-submit {
        display: flex;
        grid-column: 1 / -1;
        justify-content: flex-end;
    }

    .ex-cat-submit .ex-btn {
        min-width: 168px;
        justify-content: center;
    }

    .ex-cat-form-note {
        margin-top: 14px;
        font-size: 11px;
        line-height: 1.7;
        color: var(--ex-text-muted);
    }

    .ex-cat-picker-panel {
        padding: 18px;
        border-radius: 20px;
        border: 1px solid var(--ex-border);
        background: linear-gradient(180deg, #ffffff, #f8fbff);
    }

    .ex-cat-picker-head {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: 14px;
    }

    .ex-cat-picker-note {
        margin-top: 6px;
        font-size: 11px;
        line-height: 1.7;
        color: var(--ex-text-muted);
    }

    .ex-cat-picker-list {
        max-height: 420px;
        overflow-y: auto;
        border: 1px solid var(--ex-border);
        border-radius: 18px;
        background: #fff;
    }

    .ex-cat-picker-item {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 14px 16px;
        border-bottom: 1px solid #eef2f7;
        cursor: pointer;
        margin: 0;
        transition: background-color .18s, border-color .18s;
    }

    .ex-cat-picker-item:last-child {
        border-bottom: none;
    }

    .ex-cat-picker-item:hover {
        background: #f8fbff;
    }

    .ex-cat-picker-item.is-selected {
        background: #f5f3ff;
        box-shadow: inset 0 0 0 1px rgba(124, 58, 237, .12);
    }

    .ex-cat-picker-item input[type="checkbox"] {
        margin-top: 4px;
        accent-color: #4f46e5;
    }

    .ex-cat-picker-title {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.6;
        color: var(--ex-text);
    }

    .ex-cat-picker-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    .ex-cat-picker-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border-radius: 999px;
        font-size: 10px;
        font-weight: 800;
        border: 1px solid rgba(148, 163, 184, .18);
    }

    .ex-cat-picker-inline-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
        margin-top: 10px;
    }

    .ex-cat-picker-actions {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-top: 14px;
    }

    .ex-cat-picker-empty {
        padding: 28px 18px;
        text-align: center;
        color: #64748b;
        font-size: 13px;
    }

    .ex-list-toolbar {
        display: flex;
        gap: 12px;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 12px;
        flex-wrap: wrap;
    }

    .ex-list-toolbar-actions {
        display: flex;
        gap: 8px;
        align-items: center;
        flex-wrap: wrap;
    }

    .ex-search-field {
        flex: 1;
        min-width: 260px;
    }

    .ex-search-field .form-control {
        height: 42px;
        padding-left: 14px;
        border-radius: 14px;
    }

    .ex-group-filter-form {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1;
        min-width: 0;
    }

    .ex-group-filter-form .form-control {
        flex: 1;
        min-width: 0;
        height: 42px;
        padding-left: 14px;
        border-radius: 14px;
    }

    .ex-group-filter-form .center-form-button {
        min-height: 42px;
    }

    .ex-selectable-list {
        max-height: 360px;
        overflow-y: auto;
        border: 1px solid var(--ex-border);
        border-radius: 18px;
        background: #fff;
    }

    .bank-item {
        transition: background .15s ease;
    }

    .bank-item:hover {
        background: #f8fbff;
    }

    .group-card {
        border: 1px solid var(--ex-border) !important;
        border-radius: 16px !important;
        overflow: hidden;
        background: #fff;
        flex-shrink: 0;
    }

    .ex-group-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
        max-height: 560px;
        overflow-y: auto;
        overscroll-behavior: contain;
        padding-right: 6px;
    }

    .ex-group-title {
        display: -webkit-box;
        -webkit-box-orient: vertical;
        -webkit-line-clamp: 2;
        overflow: hidden;
        overflow-wrap: anywhere;
        font-weight: 700;
        color: #1e293b;
    }

    .group-card.is-expanded .ex-group-title {
        display: block;
        -webkit-line-clamp: unset;
    }

    .ex-group-name {
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 11px;
        color: #64748b;
        margin-top: 4px;
    }

    .ex-group-empty {
        padding: 28px 16px;
        border: 1px dashed var(--ex-border);
        border-radius: 14px;
        color: #64748b;
        text-align: center;
    }

    .ex-dashboard-grid {
        margin-top: 4px;
    }

    .ex-session-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px 0;
        border-bottom: 1px solid #edf2f7;
    }

    .ex-session-item:last-child {
        border-bottom: none;
    }

    .ex-session-icon {
        width: 42px;
        height: 42px;
        border-radius: 14px;
        background: #eff6ff;
        color: var(--ex-primary-strong);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
    }

    .ex-session-meta {
        flex: 1;
        min-width: 0;
    }

    .ex-session-meta strong {
        display: block;
        font-size: 14px;
        color: var(--ex-text);
    }

    .ex-session-meta span {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        line-height: 1.6;
        color: var(--ex-text-soft);
    }

    .ex-wizard-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 18px;
        margin-top: 22px;
        padding: 18px 20px;
        border-radius: 20px;
        border: 1px solid var(--ex-border);
        background: rgba(255, 255, 255, .96);
        box-shadow: var(--ex-shadow-soft);
    }

    .ex-wizard-summary strong {
        display: block;
        font-size: 15px;
        font-weight: 800;
        color: var(--ex-text);
    }

    .ex-wizard-summary span {
        display: block;
        margin-top: 4px;
        font-size: 12px;
        line-height: 1.6;
        color: var(--ex-text-soft);
    }

    .ex-wizard-actions-group {
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        flex-wrap: wrap;
    }

    @media (max-width: 991px) {
        .ex-page-nav {
            top: 8px;
        }

        .ex-step-head,
        .ex-card-head,
        .ex-wizard-actions {
            flex-direction: column;
        }

        .ex-step-chip,
        .ex-toolbar,
        .ex-wizard-actions-group {
            width: 100%;
        }

        .ex-command-cta-inner {
            grid-template-columns: 1fr;
        }

        .ex-step-note {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767px) {
        .exam-show-shell {
            padding-bottom: 24px;
        }

        .ex-summary-row {
            grid-template-columns: 1fr;
            gap: 3px;
        }

        .ex-summary-group,
        .ex-summary-progress {
            padding-left: 16px;
            padding-right: 16px;
        }

        .ex-command-cta-actions {
            justify-content: flex-start;
        }

        .ex-step-card {
            padding: 18px 16px 16px;
        }

        .ex-step::after {
            left: calc(50% + 18px);
            width: calc(100% - 36px);
            top: 15px;
        }

        .ex-step-marker {
            width: 30px;
            height: 30px;
            font-size: 12px;
            margin-bottom: 8px;
        }

        .ex-step-title {
            font-size: 12px;
            line-height: 1.35;
        }

        .ex-step-subtitle {
            display: none;
        }

        .ex-step-head h4 {
            font-size: 24px;
        }

        .ctr-card {
            padding: 18px 16px;
        }

        .ex-inline-form > div {
            min-width: 100%;
        }

        .ex-cat-summary-grid,
        .ex-cat-auto-grid,
        .ex-cat-manual-grid {
            grid-template-columns: 1fr;
        }

        .ex-cat-submit .ex-btn {
            width: 100%;
        }

        .ex-list-toolbar,
        .ex-cat-picker-head,
        .ex-cat-picker-actions,
        .ex-form-footer,
        .ex-wizard-actions,
        .ex-question-head {
            flex-direction: column;
            align-items: stretch;
        }

        .ex-question-actions,
        .ex-form-footer-actions,
        .ex-wizard-actions-group,
        .ex-toolbar {
            width: 100%;
            justify-content: stretch;
        }

        .ex-btn,
        .ex-wizard-btn {
            width: 100%;
        }
    }

    @keyframes ex-pulse-glow {
        0%, 100% { box-shadow: 0 0 0 0 rgba(234,88,12,.35); }
        50% { box-shadow: 0 0 0 8px rgba(234,88,12,0); }
    }

    .ex-unsaved-bar {
        display: none;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 14px;
        border: 1.5px solid #fdba74;
        background: linear-gradient(135deg, #fff7ed, #fffbeb);
        margin-bottom: 14px;
        font-size: 13px;
        font-weight: 700;
        color: #9a3412;
        animation: ex-pulse-glow 2s ease-in-out infinite;
    }

    .ex-unsaved-bar.is-visible {
        display: flex;
    }

    .ex-unsaved-bar i {
        font-size: 16px;
        color: #ea580c;
    }

    .ex-btn-save-highlight {
        animation: ex-pulse-glow 2s ease-in-out infinite;
        background: linear-gradient(135deg, #ea580c, #dc2626) !important;
    }

    @media (max-width: 768px) {
        .exam-show-shell {
            min-width: 0;
            width: 100%;
        }

        .ex-step-track {
            gap: 4px;
        }

        .ex-step-title,
        .ex-step-subtitle,
        .ex-question-title-content,
        .ex-section-edit-title,
        .ex-section-card-title {
            overflow-wrap: anywhere;
        }

        .ex-setting-grid,
        .ex-score-overview,
        .ex-score-mini-grid,
        .ex-score-mini-grid-3,
        .ex-choice-grid,
        .ex-mondai-grid,
        .ex-cat-summary-grid,
        .ex-cat-auto-grid,
        .ex-cat-manual-grid {
            grid-template-columns: 1fr;
        }

        .ex-setting-col-2,
        .ex-setting-col-3,
        .ex-setting-col-4,
        .ex-setting-col-6,
        .ex-setting-col-8,
        .ex-setting-col-12 {
            grid-column: 1 / -1;
        }

        .ex-setting-grid > .form-group,
        .ex-mondai-field,
        .ex-question-title,
        .ex-question-actions,
        .ex-form-footer-actions {
            min-width: 0;
        }

        .ex-section-edit-card > .row {
            margin-left: 0;
            margin-right: 0;
        }

        .ex-section-edit-card > .row > [class*="col-md-"] {
            width: 100%;
            padding-left: 0;
            padding-right: 0;
        }

        .ex-question-head,
        .ex-form-footer,
        .ex-wizard-actions,
        .ex-wizard-actions-group,
        .ex-form-footer-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .ex-question-actions,
        .ex-form-footer-actions,
        .ex-wizard-actions-group {
            width: 100%;
        }

        .ex-question-actions .ex-btn,
        .ex-form-footer-actions .ex-btn,
        .ex-wizard-actions-group .ex-wizard-btn {
            width: 100%;
            min-width: 0;
        }

        .center-form-modal-overlay,
        .ex-structure-editor,
        .ex-section-edit-card,
        .ex-question-card,
        .ex-question-item {
            max-width: 100%;
        }

        .exam-show-shell .table-responsive,
        .exam-show-shell .ex-question-content,
        .exam-show-shell .ex-question-title-content {
            overflow-wrap: anywhere;
        }

        .exam-show-shell .modal-dialog {
            width: auto;
            max-width: none;
            margin: 12px;
        }

        .exam-show-shell .modal-content {
            max-height: calc(100dvh - 24px);
            overflow-y: auto;
        }
    }

    @media (max-width: 375px) {
        .exam-show-shell {
            padding-bottom: 18px;
        }

        .ex-step-track {
            gap: 2px;
        }

        .ex-step-title {
            font-size: 11px;
        }

        .ex-step-marker {
            width: 28px;
            height: 28px;
        }

        .ctr-card,
        .ex-step-card {
            padding-left: 12px;
            padding-right: 12px;
        }

        .exam-show-shell .modal-dialog {
            margin: 6px;
        }

        .exam-show-shell .modal-content {
            max-height: calc(100dvh - 12px);
        }
    }

</style>
