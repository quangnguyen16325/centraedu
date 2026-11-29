<style>
    .class-setup-steps {
        display: grid;
        grid-template-columns: repeat(5, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 24px;
    }
    .class-setup-step {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 52px;
        padding: 12px 16px;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        background: #ffffff;
        color: #64748b;
        text-align: left;
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        margin: 0 !important;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.02);
    }
    .class-setup-step:hover {
        border-color: #cbd5e1;
        background: #f8fafc;
        color: #0f172a;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05);
    }
    .class-setup-step-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 30px;
        height: 30px;
        border-radius: 9px;
        background: #f1f5f9;
        color: #475569;
        font-weight: 800;
        font-size: 13px;
        flex-shrink: 0;
        transition: all 0.2s ease;
    }
    .class-setup-step-label {
        font-size: 13px;
        font-weight: 700;
        line-height: 1.35;
        letter-spacing: -0.1px;
    }
    .class-setup-step.is-current {
        border: 1.5px solid #2563eb !important;
        color: #2563eb !important;
        background: linear-gradient(135deg, #eff6ff, #ffffff) !important;
        box-shadow: 0 6px 18px rgba(37, 99, 235, 0.14) !important;
    }
    .class-setup-step.is-current .class-setup-step-number {
        background: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.3);
    }
    .class-setup-step.is-completed {
        color: #334155;
        border-color: #cbd5e1;
        background: #f8fafc;
    }
    .class-setup-step.is-completed .class-setup-step-number {
        background: #059669;
        color: #ffffff;
    }
    .class-setup-step.has-errors {
        border-color: #fecaca;
        color: #b91c1c;
    }
    .class-setup-step.has-errors .class-setup-step-number {
        background: #fef2f2;
        border-color: #fca5a5;
        color: #b91c1c;
    }
    .class-setup-step.has-errors.is-current {
        border-color: #dc2626 !important;
        color: #b91c1c !important;
        background: linear-gradient(135deg, #fef2f2, #ffffff) !important;
    }
    .class-setup-step.has-errors.is-current .class-setup-step-number {
        background: #dc2626 !important;
        border-color: #dc2626 !important;
        color: #ffffff !important;
    }
    .class-setup-step-error-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 22px;
        height: 22px;
        padding: 0 7px;
        border-radius: 999px;
        background: #dc2626;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        line-height: 1;
    }
    .class-setup-step-error-count[hidden] {
        display: none;
    }
    .class-setup-error-summary {
        display: grid;
        grid-template-columns: 32px minmax(0, 1fr);
        column-gap: 12px;
        row-gap: 4px;
        margin: 0 0 18px;
        border: 1px solid #f3dada;
        border-radius: 12px;
        background: #fff9f9;
        color: #334155;
        padding: 14px 16px;
    }
    .class-setup-error-summary[hidden] {
        display: none;
    }
    .class-setup-error-summary::before {
        content: "\f071";
        font-family: FontAwesome;
        display: flex;
        align-items: center;
        justify-content: center;
        grid-row: 1 / span 2;
        height: 32px;
        border-radius: 10px;
        background: #fee2e2;
        color: #b91c1c;
        font-size: 14px;
    }
    .class-setup-error-summary strong {
        grid-column: 2;
        display: block;
        color: #991b1b;
        font-size: 13px;
        line-height: 1.4;
    }
    .class-setup-error-summary ul {
        grid-column: 2;
        min-width: 0;
        margin: 0;
        padding: 0;
        list-style: none;
        font-size: 13px;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }
    .class-setup-error-summary li + li {
        margin-top: 6px;
    }
    .class-setup-error-summary:focus-visible {
        outline: 2px solid #fca5a5;
        outline-offset: 3px;
    }
    @media (max-width: 767px) {
        .class-setup-error-summary {
            grid-template-columns: 28px minmax(0, 1fr);
            column-gap: 10px;
            padding: 12px;
        }
        .class-setup-error-summary::before {
            height: 28px;
        }
    }
    .class-code-input {
        display: flex;
        align-items: stretch;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        overflow: hidden;
        background: #ffffff;
        height: 42px;
        transition: all 0.2s ease;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }
    .class-code-input:focus-within {
        border-color: #64748b;
        box-shadow: 0 0 0 4px rgba(100, 116, 139, 0.14);
    }
    .class-code-input > span {
        display: flex;
        align-items: center;
        padding: 0 16px;
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        font-size: 13px;
        border-right: 1px solid #cbd5e1;
        white-space: nowrap;
    }
    .class-code-input .form-control {
        border: 0 !important;
        box-shadow: none !important;
        border-radius: 0 !important;
        height: 100% !important;
        background: transparent !important;
    }
    .class-program-options {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 14px;
        min-height: 52px;
    }
    .class-setup-field-error {
        display: block;
        margin-top: 5px;
        color: #dc2626;
        font-size: 12px;
        font-weight: 600;
    }
    .class-setup-help {
        display: block;
        margin-top: 5px;
        color: #64748b;
        font-size: 12px;
    }
    .class-setup-navigation {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 12px;
    }
    .class-setup-navigation .btn {
        border-radius: 10px;
    }
    .class-setup-navigation [hidden] {
        display: none !important;
    }
    .class-setup-review {
        display: grid;
        grid-template-columns: minmax(140px, 220px) 1fr;
        margin: 0;
    }
    .class-setup-review dt,
    .class-setup-review dd {
        padding: 12px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
    }
    .class-setup-review dt {
        color: #64748b;
        font-weight: 600;
    }
    .class-setup-review dd {
        margin: 0;
        color: #0f172a;
        font-weight: 700;
    }
    .class-setup-review-intro {
        color: #64748b;
        font-size: 13px;
    }
    .ctr-form-card .form-control:not(textarea),
    .class-setup-controls .form-control {
        box-sizing: border-box;
        height: 42px;
        min-height: 42px;
        padding: 0 14px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 500;
        color: #0f172a;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
    .ctr-form-card .form-control:focus,
    .class-setup-controls .form-control:focus {
        border-color: #64748b !important;
        box-shadow: 0 0 0 4px rgba(100, 116, 139, 0.14) !important;
        outline: none !important;
        background: #ffffff !important;
    }
    .ctr-form-card input[type="date"].form-control,
    .class-setup-controls input[type="date"].form-control {
        background: #f8fafc;
        font-weight: 600;
        color: #334155;
        cursor: pointer;
    }
    .ctr-form-card input[type="date"].form-control:focus,
    .class-setup-controls input[type="date"].form-control:focus {
        background: #ffffff !important;
    }
    .ctr-form-card input[type="date"].form-control::-webkit-calendar-picker-indicator,
    .class-setup-controls input[type="date"].form-control::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.55;
        filter: invert(28%) sepia(13%) saturate(560%) hue-rotate(176deg);
        transition: opacity 0.15s ease;
    }
    .ctr-form-card input[type="date"].form-control:hover::-webkit-calendar-picker-indicator,
    .class-setup-controls input[type="date"].form-control:hover::-webkit-calendar-picker-indicator {
        opacity: 0.9;
    }
    .ctr-form-card textarea.form-control {
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        padding: 12px 14px;
        font-size: 13px;
        color: #0f172a;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
    }
    .ctr-form-card textarea.form-control:focus {
        border-color: #64748b !important;
        box-shadow: 0 0 0 4px rgba(100, 116, 139, 0.14) !important;
        outline: none !important;
    }
    .class-name-mode-select {
        box-sizing: border-box;
        height: 38px;
        max-width: 220px;
        padding: 0 12px;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        background: #ffffff;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
        transition: all 0.2s ease;
    }
    .class-name-mode-select:focus {
        border-color: #64748b !important;
        box-shadow: 0 0 0 4px rgba(100, 116, 139, 0.14) !important;
        outline: none !important;
    }
    .class-setup-controls .btn {
        height: 42px;
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }
    .class-setup-controls input.form-control[type="date"],
    .class-setup-controls input.form-control[type="time"] {
        height: 42px;
        min-height: 42px;
        line-height: 22px;
        cursor: pointer;
    }
    .class-extra-schedule-row {
        display: grid;
        grid-template-columns: 110px 120px 120px 64px;
        gap: 8px;
        align-items: center;
        justify-content: start;
        margin-top: 8px;
    }
    .class-extra-schedule-row .form-control,
    .class-extra-schedule-row .btn {
        width: 100%;
        height: 42px;
        min-height: 42px;
        margin: 0 !important;
    }

    @media (max-width: 900px) {
        .class-setup-steps {
            grid-template-columns: 1fr;
        }
        .class-setup-step-label {
            display: block;
        }
        .class-extra-schedule-row {
            grid-template-columns: 1fr 1fr;
        }
    }
</style>

<nav class="class-setup-steps" aria-label="Các bước thiết lập lớp học">
    @foreach($setupSteps as $stepKey => $stepLabel)
        <button
            type="button"
            class="class-setup-step"
            data-class-setup-step-button="{{ $stepKey }}"
            aria-current="false"
        >
            <span class="class-setup-step-number">{{ $loop->iteration }}</span>
            <span class="class-setup-step-label">{{ $stepLabel }}</span>
            <span class="class-setup-step-error-count" data-class-setup-step-error-count hidden></span>
        </button>
    @endforeach
</nav>

<div class="class-setup-error-summary" data-class-setup-error-summary role="alert" tabindex="-1" hidden></div>
