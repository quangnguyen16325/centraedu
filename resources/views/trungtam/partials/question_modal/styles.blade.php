<style>
    body.qb-modal-open,
    html.qb-modal-open {
        overflow: hidden !important;
        touch-action: none;
    }

    .qb-modal-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        width: 100%;
        height: 100%;
        background: rgba(15, 23, 42, .65);
        z-index: 20000;
        justify-content: center;
        align-items: center;
        padding: 20px 16px;
        backdrop-filter: blur(8px);
        opacity: 0;
        transition: opacity .3s ease;
        overflow: hidden !important;
        scrollbar-width: none !important;
    }

    .qb-modal-overlay::-webkit-scrollbar,
    .qb-modal-overlay *::-webkit-scrollbar-track,
    #m-addModal::-webkit-scrollbar {
        display: none !important;
        width: 0 !important;
        height: 0 !important;
    }

    .qb-modal-overlay.show {
        display: flex;
        opacity: 1
    }

    .qb-modal {
        background: linear-gradient(145deg, #fff, #fafafa);
        border-radius: 24px;
        width: 100%;
        max-height: calc(100vh - 40px);
        max-height: calc(100dvh - 40px);
        display: flex;
        flex-direction: column;
        box-shadow: 0 32px 80px rgba(0, 0, 0, .25), 0 0 0 1px rgba(255, 255, 255, .1);
        transform: scale(.95) translateY(30px);
        transition: all .3s cubic-bezier(.34, 1.56, .64, 1);
        margin: 0 auto;
        position: relative;
        overflow: hidden;
    }

    .qb-modal-overlay.show .qb-modal {
        transform: scale(1) translateY(0)
    }

    .m-add {
        max-width: 840px
    }

    .m-preview {
        max-width: 680px
    }

    .pv-question-title {
        font-weight: 500;
        color: #0f172a;
    }

    .pv-question-title b,
    .pv-question-title strong {
        font-weight: 700 !important;
        color: #0f172a;
    }

    .pv-question-title u {
        text-decoration: underline !important;
        text-underline-offset: 3px !important;
    }

    .pv-question-title i,
    .pv-question-title em {
        font-style: italic !important;
    }

    .pv-question-title p {
        margin: 0;
        display: inline;
    }

    .qb-modal-head {
        background: #ffffff;
        color: #172033;
        padding: 16px 24px;
        border-radius: 24px 24px 0 0;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        flex-shrink: 0;
    }

    .qb-modal-head h4 {
        margin: 0;
        font-weight: 800;
        font-size: 17.5px;
        color: #172033;
        letter-spacing: -.3px;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .qb-modal-head h4 i {
        color: #172033;
        font-size: 16px;
    }

    .mh-modal-close,
    .qb-modal-close {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 36px;
        height: 36px;
        border: 0;
        border-radius: 50%;
        background: #f1f5f9;
        color: #64748b;
        font-size: 20px;
        line-height: 1;
        cursor: pointer;
        transition: all 0.2s ease;
        flex-shrink: 0;
        padding: 0;
    }

    .mh-modal-close:hover,
    .qb-modal-close:hover {
        background: #fee2e2;
        color: #b91c1c;
    }

    .qb-modal-body {
        padding: 20px 24px;
        overflow-y: auto;
        flex: 1;
        max-height: calc(100vh - 120px);
        max-height: calc(100dvh - 120px);
    }

    .qb-form .fg {
        margin-bottom: 18px
    }

    .qb-form label {
        font-size: 11px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 6px;
        display: block;
        text-transform: uppercase;
        letter-spacing: .5px
    }

    .qb-form .fc {
        width: 100%;
        border-radius: 12px;
        border: 2px solid #e2e8f0;
        padding: 11px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #1e293b;
        transition: all .2s;
        background: #fff
    }

    .qb-form .fc:focus {
        border-color: #94a3b8;
        outline: none;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, .18);
    }

    .qb-question-field-error {
        margin-top: 7px;
        color: #b91c1c;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.5;
    }

    .qb-question-invalid .fc,
    .fc.qb-question-invalid,
    .qb-question-invalid .qb-editor-shell .cke_chrome {
        border-color: #ef4444 !important;
    }

    .qb-form select.fc,
    .qb-form select {
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        background: #ffffff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 14px center / 16px 16px !important;
        padding-right: 38px !important;
        cursor: pointer;
    }

    .qb-form textarea.fc {
        min-height: 90px;
        resize: vertical
    }

    .qb-editor-shell .cke_chrome {
        border: 2px solid #e2e8f0 !important;
        border-radius: 12px !important;
        overflow: hidden;
        box-shadow: none !important;
    }

    .qb-editor-shell .cke_top {
        background: #f8fafc !important;
        border-bottom: 1px solid #e2e8f0 !important;
    }

    .qb-editor-shell .cke_bottom {
        background: #fff !important;
        border-top: 1px solid #f1f5f9 !important;
    }

    .qb-editor-shell .cke_contents {
        min-height: 180px;
    }

    .qb-editor-shell .cke_focus {
        border-color: #94a3b8 !important;
        box-shadow: 0 0 0 3px rgba(148, 163, 184, .18) !important;
    }

    .grid-3 {
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 16px
    }

    @media (max-width: 768px) {
        .grid-3 {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }
        .m-add {
            width: calc(100vw - 20px) !important;
            max-width: calc(100vw - 20px) !important;
        }
    }

    .qb-quick-create-box {
        margin-top: 12px
    }

    .qb-quick-create-row {
        display: flex;
        align-items: stretch;
        gap: 10px
    }

    .qb-quick-create-row .fc {
        flex: 1;
        min-width: 0;
        min-height: 46px;
        box-sizing: border-box
    }

    .qb-quick-create-row .center-form-button {
        flex: none;
        min-height: 46px
    }

    @media (max-width: 600px) {
        .qb-quick-create-row {
            flex-direction: column
        }

        .qb-quick-create-row .center-form-button {
            width: 100%
        }
    }

    .qb-quick-create-hint {
        font-size: 12px;
        color: #6b7280;
        line-height: 1.5
    }

    .qb-quick-create-status {
        margin-top: 8px;
        font-size: 12px;
        font-weight: 600;
        color: #475569
    }

    /* ═══ Dynamic Options UI ═══ */
    #optionsSection {
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 18px
    }

    /* ═══ Compact Question Card (for lists) ═══ */
    .q-compact-card {
        background: #fff;
        border: 1.5px solid #e2e8f0;
        border-radius: 18px;
        padding: 16px;
        margin-bottom: 14px;
        position: relative;
        transition: all .2s;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .05)
    }

    .q-compact-card:hover {
        border-color: #cbd5e1;
        box-shadow: 0 16px 30px rgba(15, 23, 42, .08)
    }

    .q-compact-header {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 12px;
        padding-bottom: 12px;
        border-bottom: 1px solid #f1f5f9
    }

    .q-compact-header .q-id {
        font-size: 11px;
        font-weight: 800;
        color: #64748b;
        background: #f1f5f9;
        padding: 2px 6px;
        border-radius: 4px
    }

    .q-compact-header .q-type-badge {
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        color: var(--primary-color);
        background: rgba(var(--primary-rgb), 0.08);
        padding: 2px 6px;
        border-radius: 4px
    }

    .q-compact-del {
        margin-left: auto;
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: none;
        background: #fee2e2;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all .2s
    }

    .q-compact-del:hover {
        background: #fecaca
    }

    .q-compact-content {
        font-size: 14px;
        font-weight: 500;
        color: #1e293b;
        margin-bottom: 14px;
        line-height: 1.65
    }

    .q-compact-content b,
    .q-compact-content strong {
        font-weight: 700;
    }

    .q-compact-content u {
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .q-compact-options {
        display: flex;
        flex-direction: column;
        gap: 8px
    }

    .q-compact-options .q-opt {
        font-size: 12.5px;
        color: #475569;
        padding: 10px 12px;
        background: #f8fafc;
        border-radius: 10px;
        border: 1px solid #e2e8f0
    }

    .q-compact-options .q-opt.is-correct {
        background: #f0fdf4;
        color: #166534;
        border-color: #bbf7d0;
        font-weight: 600
    }

    .q-compact-note {
        margin-top: 12px;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        font-size: 12.5px;
        color: #475569;
        line-height: 1.65
    }

    .q-compact-note.warning {
        background: #fff7ed;
        border-color: #fdba74;
        color: #9a3412
    }

    .q-compact-note.success {
        background: #f0fdf4;
        border-color: #86efac;
        color: #166534
    }

    .q-compact-note.info {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #1d4ed8
    }

    .q-compact-audio {
        margin-top: 12px;
        padding: 14px;
        border-radius: 14px;
        border: 1px solid #fcd34d;
        background: linear-gradient(135deg, #fffbeb, #fef3c7)
    }

    .q-compact-audio audio {
        width: 100%;
        margin-top: 10px
    }

    .q-compact-pairs {
        display: grid;
        gap: 8px;
        margin-top: 10px
    }

    .q-compact-pair {
        display: grid;
        grid-template-columns: 1fr 28px 1fr;
        gap: 10px;
        align-items: center;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        font-size: 12.5px;
        color: #334155
    }

    .q-compact-pair-arrow {
        text-align: center;
        color: var(--primary-color);
        font-weight: 800
    }

    .q-compact-children {
        margin-top: 14px;
        display: grid;
        gap: 12px
    }

    .q-compact-child {
        border: 1px solid #dbeafe;
        background: #f8fbff;
        border-radius: 14px;
        padding: 14px
    }

    .q-compact-child-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        font-size: 13.5px;
        font-weight: 500;
        color: #1e293b;
    }

    .q-compact-child-title b,
    .q-compact-child-title strong {
        font-weight: 700;
    }

    .q-compact-child-title u {
        text-decoration: underline;
        text-underline-offset: 3px;
    }

    .q-compact-child-index {
        width: 24px;
        height: 24px;
        border-radius: 8px;
        background: #dbeafe;
        color: #1d4ed8;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800
    }

    .qb-nested-child-card {
        position: relative;
        padding: 14px;
        border-radius: 12px;
    }

    .qb-nested-child-head {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-bottom: 10px;
        padding-right: 34px;
    }

    .qb-nested-child-head-main {
        display: flex;
        gap: 10px;
        align-items: center;
        flex-wrap: wrap;
        flex: 1 1 320px;
        min-width: 0;
    }

    .qb-nested-child-head-title {
        font-weight: 700;
        font-size: 12px;
        flex-shrink: 0;
    }

    .qb-nested-child-head-main .fc {
        max-width: 240px;
        padding: 8px 12px;
        flex: 1 1 220px;
        min-width: 180px;
    }

    .qb-nested-child-score {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        justify-content: flex-end;
        flex: 0 1 auto;
        min-width: 260px;
        margin-right: 8px;
    }

    .qb-nested-child-score-label {
        margin: 0;
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .04em;
        white-space: nowrap;
    }

    .qb-nested-child-score-input {
        width: 110px;
        padding: 8px 12px;
        flex: 0 0 110px;
    }

    .qb-nested-child-lock {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        font-size: 11px;
        font-weight: 600;
        color: #475569;
        white-space: nowrap;
    }

    .qb-nested-child-remove {
        position: absolute;
        right: 8px;
        top: 8px;
        border: none;
        background: #fee2e2;
        color: #ef4444;
        width: 24px;
        height: 24px;
        border-radius: 50%;
        cursor: pointer;
    }

    @media (max-width: 767px) {
        .qb-nested-child-head {
            padding-right: 0;
        }

        .qb-nested-child-head-main,
        .qb-nested-child-score {
            flex-basis: 100%;
        }

        .qb-nested-child-score {
            justify-content: flex-start;
            min-width: 0;
            margin-right: 0;
        }

        .qb-nested-child-remove {
            top: 10px;
            right: 10px;
        }
    }

    @media (max-width: 640px) {
        .qb-modal-overlay {
            padding: 8px !important;
            align-items: flex-end !important;
        }

        .qb-modal {
            max-height: 94dvh !important;
            border-radius: 20px 20px 0 0 !important;
            margin: 0 !important;
        }

        .qb-modal-head {
            padding: 12px 14px !important;
            gap: 8px !important;
        }

        .qb-modal-head h4 {
            font-size: 14.5px !important;
            white-space: nowrap !important;
        }

        .qb-modal-body {
            padding: 14px 16px !important;
        }

        .grid-3 {
            grid-template-columns: 1fr !important;
            gap: 12px !important;
        }

        .qb-access-options {
            flex-direction: column !important;
        }

        .qb-access-option {
            width: 100% !important;
            min-width: 0 !important;
        }

        .qb-form-actions {
            flex-direction: column-reverse !important;
            align-items: stretch !important;
            gap: 8px !important;
        }

        .qb-btn-cancel-custom,
        .qb-btn-save-continue,
        .qb-btn-save-main {
            width: 100% !important;
            justify-content: center !important;
        }
    }

    .opt-row {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        margin-bottom: 12px !important;
        background: #fff !important;
        border: 1.5px solid #e2e8f0 !important;
        border-radius: 12px !important;
        padding: 12px 16px !important;
        width: 100% !important;
        box-sizing: border-box !important;
        transition: border-color .2s !important;
    }

    .opt-row:hover {
        border-color: #94a3b8 !important;
    }

    .opt-row.correct-opt {
        border-color: #34d399 !important;
        background: #f0fdf4 !important;
        box-shadow: 0 4px 14px rgba(16, 185, 129, 0.08) !important;
    }

    .opt-row .opt-label {
        width: 28px !important;
        height: 28px !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        flex-shrink: 0 !important;
        background: #f1f5f9 !important;
        color: #64748b !important;
    }

    .opt-row.correct-opt .opt-label {
        background: linear-gradient(135deg, #10b981, #059669) !important;
        color: #fff !important;
    }

    .opt-row textarea,
    .opt-row .opt-text,
    .opt-row .cke,
    .opt-row .cke_chrome,
    .opt-row .ck,
    .opt-row .ck-editor,
    .opt-row .note-editor {
        flex: 1 1 0% !important;
        min-width: 0 !important;
        width: 100% !important;
        box-sizing: border-box !important;
        border: none;
        outline: none;
    }

    .opt-row .cke_contents,
    .opt-row .ck-content {
        width: 100% !important;
    }

    .opt-row .opt-check {
        appearance: none !important;
        -webkit-appearance: none !important;
        -moz-appearance: none !important;
        width: 24px !important;
        height: 24px !important;
        border: 2px solid #cbd5e1 !important;
        border-radius: 50% !important;
        background: #ffffff !important;
        cursor: pointer !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1) !important;
        outline: none !important;
        position: relative !important;
        margin: 0 !important;
        flex-shrink: 0 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06) !important;
    }

    .opt-row .opt-check[type="checkbox"] {
        border-radius: 6px !important;
    }

    .opt-row .opt-check:hover {
        border-color: #10b981 !important;
        background: #f0fdf4 !important;
    }

    .opt-row .opt-check:checked {
        border-color: #10b981 !important;
        background: #10b981 !important;
        box-shadow: 0 2px 8px rgba(16, 185, 129, 0.35) !important;
    }

    .opt-row .opt-check[type="radio"]:checked::after {
        content: '' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        width: 8px !important;
        height: 8px !important;
        border-radius: 50% !important;
        background: #ffffff !important;
    }

    .opt-row .opt-check[type="checkbox"]:checked::after {
        content: '✓' !important;
        position: absolute !important;
        top: 50% !important;
        left: 50% !important;
        transform: translate(-50%, -50%) !important;
        color: #ffffff !important;
        font-size: 13px !important;
        font-weight: 800 !important;
        line-height: 1 !important;
    }

    .opt-del {
        width: 28px !important;
        height: 28px !important;
        border: none !important;
        background: #fef2f2 !important;
        color: #ef4444 !important;
        border-radius: 6px !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex-shrink: 0 !important;
        transition: background .15s ease !important;
    }

    #addOptionBtn {
        width: 100%;
        margin-top: 4px;
        padding: 10px;
        border: 2px dashed #cbd5e1;
        background: #f8fafc;
        border-radius: 10px;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: all .2s
    }

    #addOptionBtn:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    /* ═══ Matching Pairs UI ═══ */
    #matchingSection {
        background: #f0fdf4;
        border: 1.5px solid #bbf7d0;
        border-radius: 14px;
        padding: 18px
    }

    .pair-row {
        display: grid;
        grid-template-columns: 1fr 30px 1fr 36px;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
        background: #fff;
        border: 1.5px solid #d1fae5;
        border-radius: 10px;
        padding: 10px 12px;
        transition: border-color .2s
    }

    .pair-input {
        border: none;
        outline: none;
        font-size: 13px;
        font-weight: 500;
        background: transparent;
        color: #1e293b;
        width: 100%
    }

    .pair-arrow {
        text-align: center;
        color: #10b981;
        font-weight: 800;
        font-size: 16px
    }

    .pair-del {
        width: 30px;
        height: 30px;
        border: none;
        background: #fef2f2;
        color: #ef4444;
        border-radius: 6px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background .15s
    }

    .pair-del:hover {
        background: #fee2e2
    }

    #addPairBtn {
        width: 100%;
        margin-top: 4px;
        padding: 10px;
        border: 2px dashed #6ee7b7;
        background: transparent;
        border-radius: 10px;
        color: #059669;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        transition: all .2s
    }

    #addPairBtn:hover {
        background: #f0fdf4;
        border-color: #34d399
    }

    /* ═══ Preview Content ═══ */
    .pv-q {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.6;
        margin-bottom: 20px;
        padding: 24px;
        background: linear-gradient(135deg, #f8fafc, #f1f5f9);
        border-radius: 16px;
        border-left: 4px solid var(--primary-color);
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, .02)
    }

    .pv-opts {
        display: grid;
        gap: 10px;
        margin-bottom: 20px
    }

    .pv-opt {
        padding: 14px 16px;
        border-radius: 14px;
        font-size: 14px;
        font-weight: 500;
        border: 2px solid #e2e8f0;
        display: flex;
        align-items: center;
        gap: 12px;
        color: #334155;
        background: #fff;
        transition: all .2s
    }

    .pv-opt.correct {
        background: linear-gradient(135deg, #ecfdf5, #d1fae5);
        border-color: #34d399;
        color: #065f46;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(16, 185, 129, .1)
    }

    .pv-opt .letter {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 13px;
        flex-shrink: 0;
        background: #f1f5f9;
        color: #64748b
    }

    .pv-opt.correct .letter {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        box-shadow: 0 2px 6px rgba(16, 185, 129, .3)
    }

    .pv-explain {
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        border-radius: 14px;
        padding: 16px 20px;
        font-size: 13.5px;
        color: #1e40af;
        margin-bottom: 20px;
        line-height: 1.6
    }

    .pv-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        padding-top: 16px;
        border-top: 2px solid #f1f5f9
    }

    .pv-pair-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 20px
    }

    .pv-pair-table th {
        background: #f0fdf4;
        padding: 10px 14px;
        font-size: 11px;
        font-weight: 700;
        color: #065f46;
        text-transform: uppercase;
        border-bottom: 2px solid #bbf7d0;
        text-align: left
    }

    .pv-pair-table td {
        padding: 12px 14px;
        font-size: 13px;
        border-bottom: 1px solid #f0fdf4;
        color: #1e293b;
        font-weight: 500
    }

    /* ═══ Shared Buttons ═══ */
    .qb-btn {
        padding: 10px 18px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 700;
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
        text-decoration: none
    }

    .qb-btn-primary {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        color: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        transition: all .2s cubic-bezier(.4, 0, .2, 1);
    }

    .qb-btn-primary:hover {
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        color: #fff;
    }

    .qb-btn-outline {
        background: #fff;
        color: #64748b;
        border: 2px solid #e2e8f0;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .02)
    }

    .qb-btn-outline:hover {
        border-color: #cbd5e1;
        color: #1e293b;
        background: #f8fafc
    }

    .qb-btn-sm {
        padding: 6px 12px;
        font-size: 12px;
        border-radius: 8px
    }

    .qb-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        white-space: nowrap
    }

    .qb-modal-head-main {
        display: flex;
        align-items: center;
        gap: 16px;
        flex: 1;
        min-width: 0
    }

    .qb-access-options {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .qb-access-option {
        flex: 1;
        min-width: 160px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: 1.5px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 18px;
        cursor: pointer;
        background: #ffffff;
        transition: all 0.2s ease;
        margin: 0;
        user-select: none;
    }

    .qb-access-option input[type="radio"],
    .qb-access-option input {
        display: none !important;
    }

    .qb-access-option:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
    }

    .qb-access-option.is-active,
    .qb-access-option:has(input:checked) {
        border-color: #94a3b8 !important;
        background: #f1f5f9 !important;
        box-shadow: none !important;
    }

    .qb-access-option span {
        font-size: 13.5px;
        font-weight: 600;
        color: #475569;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .qb-access-option.is-active span,
    .qb-access-option:has(input:checked) span {
        color: #334155 !important;
        font-weight: 700 !important;
    }

    .qb-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 12px;
        margin-top: 24px;
        padding-top: 20px;
        border-top: 1.5px solid #e2e8f0;
        flex-wrap: wrap;
    }

    .qb-btn-cancel-custom {
        height: 42px;
        padding: 0 20px;
        border-radius: 10px;
        border: 1.5px solid #cbd5e1;
        background: #ffffff;
        color: #475569;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .qb-btn-cancel-custom:hover {
        background: #f8fafc;
        color: #1e293b;
        border-color: #94a3b8;
    }

    .qb-btn-save-continue {
        height: 42px;
        padding: 0 22px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
        transition: all 0.2s ease;
    }

    .qb-btn-save-continue:hover {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554));
        box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
        transform: translateY(-1px);
    }

    .qb-btn-save-main {
        height: 42px;
        padding: 0 24px;
        border-radius: 10px;
        border: none;
        background: linear-gradient(135deg, var(--primary-dark, #172554), var(--primary-color, #1E3A8A));
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), 0.25);
        transition: all 0.2s ease;
    }

    .qb-btn-save-main:hover {
        background: linear-gradient(135deg, var(--primary-color, #1E3A8A), var(--primary-dark, #172554));
        box-shadow: 0 6px 16px rgba(var(--primary-rgb, 30, 58, 138), 0.35);
        transform: translateY(-1px);
    }

    .qb-form input[type="file"].fc,
    .qb-form input[type="file"] {
        padding: 7px 12px;
        background: #f8fafc;
        border: 2px dashed #cbd5e1;
        border-radius: 12px;
        cursor: pointer;
        font-size: 13px;
        color: #475569;
        transition: all 0.2s ease;
        display: block;
        box-sizing: border-box;
    }

    .qb-form input[type="file"].fc:hover,
    .qb-form input[type="file"]:hover {
        border-color: var(--primary-color);
        background: #fef2f2;
    }

    .qb-form input[type="file"].fc::file-selector-button,
    .qb-form input[type="file"]::file-selector-button,
    .qb-form input[type="file"].fc::-webkit-file-upload-button,
    .qb-form input[type="file"]::-webkit-file-upload-button {
        background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
        color: #ffffff;
        border: none;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 700;
        margin-right: 12px;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 2px 6px rgba(var(--primary-rgb), 0.25);
    }

    .qb-form input[type="file"].fc::file-selector-button:hover,
    .qb-form input[type="file"]::file-selector-button:hover,
    .qb-form input[type="file"].fc::-webkit-file-upload-button:hover,
    .qb-form input[type="file"]::-webkit-file-upload-button:hover {
        background: var(--primary-dark);
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(var(--primary-rgb), 0.35);
    }

    .cke_notification_warning {
        display: none !important;
    }

    /* ═══ Custom Exit Confirm Modal ═══ */
    .qb-exit-confirm-overlay {
        z-index: 30000 !important;
        align-items: center !important;
        padding: 16px;
    }

    .qb-exit-confirm-card {
        background: #ffffff;
        border-radius: 20px;
        padding: 28px 24px;
        width: 100%;
        max-width: 420px;
        text-align: center;
        box-shadow: 0 25px 60px rgba(15, 23, 42, 0.35), 0 0 0 1px rgba(0, 0, 0, 0.05);
        transform: scale(0.9) translateY(20px);
        transition: all 0.25s cubic-bezier(0.34, 1.56, 0.64, 1);
        margin: auto;
    }

    .qb-exit-confirm-overlay.show .qb-exit-confirm-card {
        transform: scale(1) translateY(0);
    }

    .qb-exit-confirm-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #fef3c7;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 26px;
        margin: 0 auto 16px;
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.2);
    }

    .qb-exit-confirm-title {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.3px;
    }

    .qb-exit-confirm-desc {
        margin: 0 0 24px;
        font-size: 13.5px;
        color: #64748b;
        line-height: 1.55;
        font-weight: 500;
    }

    .qb-exit-confirm-actions {
        display: flex;
        gap: 10px;
        justify-content: center;
    }

    .qb-exit-btn-cancel {
        flex: 1;
        padding: 11px 16px;
        border-radius: 12px;
        border: 1.5px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .qb-exit-btn-cancel:hover {
        background: #f1f5f9;
        border-color: #94a3b8;
    }

    .qb-exit-btn-confirm {
        flex: 1;
        padding: 11px 16px;
        border-radius: 12px;
        border: none;
        background: linear-gradient(135deg, #ef4444, #dc2626);
        color: #ffffff;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.35);
        transition: all 0.2s ease;
    }

    .qb-exit-btn-confirm:hover {
        background: linear-gradient(135deg, #dc2626, #b91c1c);
        box-shadow: 0 6px 18px rgba(239, 68, 68, 0.45);
        transform: translateY(-1px);
    }
</style>
