@extends("trungtam.center_gv_master")
@section("page_title", "Ngân hàng câu hỏi")
@section("content")

@php
    use Illuminate\Support\Str;
@endphp

<style>
.qb-container {
    width: 100%;
    margin-bottom: 30px;
}

/* Overview Stat Cards - Non-clickable */
.center-stat-card {
    cursor: default !important;
    pointer-events: none !important;
}
.center-stat-card:hover {
    transform: none !important;
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03) !important;
}

/* Question card styling */
.qb-question-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 18px 20px;
    margin-bottom: 14px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    position: relative;
}

.qb-question-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 6px 18px rgba(15, 23, 42, 0.07);
}

.qb-question-card.is-owner-card {
    border-left: 3.5px solid #8b5cf6;
}

/* Card Header */
.qb-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 12px;
    flex-wrap: wrap;
}

.qb-badges-group {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.qb-id-badge {
    font-family: Menlo, Monaco, Consolas, monospace;
    font-size: 11px;
    font-weight: 700;
    color: #475569;
    background: #f1f5f9;
    padding: 2px 7px;
    border-radius: 6px;
    border: 1px solid #e2e8f0;
}

.qb-card-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.qb-btn-action {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 11px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    cursor: pointer;
    transition: all 0.15s ease;
    text-decoration: none !important;
    line-height: 1.2;
}

.qb-btn-action:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

.qb-btn-action--primary {
    background: #eff6ff;
    color: #1d4ed8;
    border-color: #bfdbfe;
}

.qb-btn-action--primary:hover {
    background: #dbeafe;
    color: #1e40af;
    border-color: #93c5fd;
}

.qb-btn-action--danger {
    color: #b91c1c;
    border-color: #fecaca;
    background: #fff5f5;
}

.qb-btn-action--danger:hover {
    background: #fee2e2;
    color: #991b1b;
    border-color: #fca5a5;
}

/* Card Body */
.qb-question-body {
    padding: 4px 0;
}

.qb-question-text {
    font-size: 14.5px;
    font-weight: 600;
    line-height: 1.6;
    color: #0f172a;
    margin-bottom: 12px;
    word-break: break-word;
}

/* Media Box styling */
.qb-media-box {
    margin: 12px 0 14px;
    padding: 10px 12px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.qb-media-img {
    max-height: 240px;
    max-width: 100%;
    object-fit: contain;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    cursor: pointer;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    display: block;
}

.qb-media-img:hover {
    transform: scale(1.01);
    box-shadow: 0 4px 14px rgba(15, 23, 42, 0.08);
}

.qb-audio-player {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background: #eff6ff;
    border: 1px solid #bfdbfe;
    border-radius: 9px;
    flex-wrap: wrap;
}

.qb-audio-title {
    font-size: 12.5px;
    font-weight: 700;
    color: #1e40af;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.qb-audio-player audio {
    flex: 1 1 240px;
    height: 36px;
}

.qb-media-video {
    max-width: 100%;
    max-height: 420px;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #000000;
    display: block;
}

.qb-question-text img,
.qb-answer-text img {
    max-width: 100%;
    height: auto;
    border-radius: 6px;
    display: inline-block;
    vertical-align: middle;
    margin: 4px 0;
}

.qb-question-text p,
.qb-answer-text p {
    margin-bottom: 6px;
}

.qb-question-text p:last-child,
.qb-answer-text p:last-child {
    margin-bottom: 0;
}

.qb-badge-group-name {
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: inline-block;
    vertical-align: middle;
}

/* Answers list - Fixed distinct items with proper spacing (Gap 10px) */
.qb-answers-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 12px;
}

.qb-answer-item {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px !important;
    padding: 10px 14px;
    font-size: 13.5px;
    color: #334155;
    display: flex;
    align-items: center;
    gap: 12px;
    line-height: 1.5;
    transition: all 0.15s ease;
    box-sizing: border-box;
}

.qb-answer-item:hover {
    border-color: #cbd5e1;
    background: #ffffff;
}

.qb-answer-item.is-correct {
    background: #f0fdf4 !important;
    border-color: #86efac !important;
    color: #166534 !important;
    font-weight: 600;
}

.qb-answer-key {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 26px;
    height: 26px;
    border-radius: 7px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    font-weight: 700;
    font-size: 12px;
    color: #475569;
    flex-shrink: 0;
}

.qb-answer-item.is-correct .qb-answer-key {
    background: #16a34a !important;
    border-color: #16a34a !important;
    color: #ffffff !important;
}

.qb-opt-image {
    margin-right: 4px;
    flex-shrink: 0;
}

.qb-opt-image img {
    max-height: 70px;
    max-width: 100px;
    object-fit: cover;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    cursor: pointer;
    display: block;
}

.qb-answer-text {
    flex: 1 1 auto;
    min-width: 0;
    word-break: break-word;
}

.qb-answer-check {
    color: #16a34a;
    font-size: 13.5px;
    font-weight: 700;
    flex-shrink: 0;
    margin-left: auto;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* Explanation Box */
.qb-explanation {
    margin-top: 12px;
    padding: 11px 15px;
    background: #fffbeb;
    border: 1px solid #fef3c7;
    border-left: 3.5px solid #f59e0b;
    border-radius: 9px;
    font-size: 13px;
    color: #92400e;
    line-height: 1.5;
}

/* Card Footer Meta */
.qb-card-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding-top: 12px;
    border-top: 1px solid #f1f5f9;
    margin-top: 14px;
    font-size: 12px;
    color: #64748b;
    flex-wrap: wrap;
}

.qb-meta-items {
    display: flex;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
}

/* Toolbar above list */
.qb-list-toolbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}

.qb-list-count {
    font-size: 13px;
    color: #64748b;
    font-weight: 500;
}

.qb-list-tools {
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Standardized modal and form control styling */
.center-modal-form {
    display: flex;
    flex-direction: column;
    min-height: 0;
    flex: 1 1 auto;
    overflow: hidden;
}

.center-form-modal-body {
    padding: 20px 24px;
    overflow-y: auto;
    min-height: 0;
    flex: 1 1 auto;
    overscroll-behavior: contain;
}

.center-form-modal-foot {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    padding: 16px 24px;
    border-top: 1px solid #eef2f7;
    background: #fbfdff;
    flex-shrink: 0;
}

.center-form-section {
    margin-top: 22px;
    padding-top: 18px;
    border-top: 1px dashed #e2e8f0;
}

.center-form-section:first-child {
    margin-top: 0;
    padding-top: 0;
    border-top: none;
}

.center-form-section-title {
    font-size: 13px;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 14px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.center-form-section-title i {
    color: var(--primary-color, #1E3A8A);
    font-size: 14px;
}

.center-form-group {
    margin-bottom: 16px;
}

.center-form-group:last-child {
    margin-bottom: 0;
}

.center-form-label {
    display: block;
    font-size: 13px;
    font-weight: 600;
    color: #334155;
    margin-bottom: 7px;
    line-height: 1.35;
}

.center-form-input,
.center-form-textarea {
    width: 100%;
    min-height: 42px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #ffffff;
    color: #0f172a;
    padding: 9px 14px;
    font-size: 13.5px;
    font-family: inherit;
    box-sizing: border-box;
    transition: border-color .2s ease, box-shadow .2s ease;
}

.center-form-input:focus,
.center-form-textarea:focus {
    outline: none;
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.12);
}

.center-form-textarea {
    min-height: 85px;
    resize: vertical;
    line-height: 1.5;
}

.center-form-hint {
    font-size: 12px;
    color: #64748b;
    margin-top: 6px;
    line-height: 1.4;
}

.qb-opt-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 8px;
}

.qb-opt-row {
    display: flex;
    align-items: center;
    gap: 10px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 6px 12px 6px 8px;
    transition: border-color .15s ease;
}

.qb-opt-row:focus-within {
    border-color: #cbd5e1;
    background: #ffffff;
}

.qb-opt-badge {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    background: #e2e8f0;
    color: #334155;
    font-weight: 700;
    font-size: 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.qb-opt-row .center-form-input {
    border: none;
    background: transparent;
    padding: 6px 8px;
    min-height: 34px;
    box-shadow: none !important;
}

.qb-opt-mark {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 10px;
    border-radius: 8px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    color: #475569;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    flex-shrink: 0;
    margin: 0;
    user-select: none;
    transition: all .15s ease;
}

.qb-opt-mark:hover {
    border-color: #10b981;
    background: #f0fdf4;
    color: #065f46;
}

.qb-opt-control {
    accent-color: #10b981;
    width: 16px;
    height: 16px;
    cursor: pointer;
    margin: 0;
}

/* Toast styling (replaces alert) */
.qb-toast {
    position: fixed;
    bottom: 24px;
    right: 24px;
    background: #0f172a;
    color: #ffffff;
    padding: 12px 18px;
    border-radius: 12px;
    font-size: 13.5px;
    font-weight: 500;
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25), 0 8px 10px -6px rgba(0, 0, 0, 0.25);
    display: inline-flex;
    align-items: center;
    gap: 10px;
    z-index: 99999;
    opacity: 0;
    transform: translateY(16px);
    transition: opacity 0.2s ease, transform 0.2s ease;
    pointer-events: none;
    max-width: 420px;
}

.qb-toast.is-visible {
    opacity: 1;
    transform: translateY(0);
    pointer-events: auto;
}

.qb-toast.is-success i {
    color: #4ade80;
}

.qb-toast.is-error {
    background: #7f1d1d;
    color: #fef2f2;
}

.qb-toast.is-error i {
    color: #fca5a5;
}

@media (max-width: 768px) {
    .qb-card-header {
        flex-direction: column;
    }
    .qb-card-actions {
        width: 100%;
        justify-content: flex-end;
    }
}

/* Table View Styling (Exact Admin Standard) */
.qb-table-wrap {
    background: #ffffff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    overflow-x: auto;
    box-shadow: 0 10px 30px rgba(0, 0, 0, .03);
    margin-bottom: 20px;
    -webkit-overflow-scrolling: touch;
}

.qb-table {
    width: 100%;
    min-width: 1300px;
    border-collapse: separate;
    border-spacing: 0;
}

.qb-table th {
    background: linear-gradient(to right, #f8fafc, #f1f5f9);
    padding: 12px 14px;
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: .5px;
    border-bottom: 2px solid #e2e8f0;
    text-align: left;
    white-space: nowrap;
}

.qb-table td {
    padding: 12px 14px;
    font-size: 13px;
    border-bottom: 1px solid #e2e8f0;
    color: #1e293b;
    vertical-align: middle;
    font-weight: 500;
    transition: all .15s;
}

.qb-table tbody tr {
    transition: all .2s ease;
}

.qb-table tbody tr:hover td {
    background: #f8fafc;
}

.qb-table tbody tr:last-child td {
    border-bottom: none;
}

#qbTableView .qb-table tbody tr:nth-child(odd) td,
#qgTableView .qb-table tbody tr:nth-child(odd) td {
    background: #fff;
}

#qbTableView .qb-table tbody tr:nth-child(even) td,
#qgTableView .qb-table tbody tr:nth-child(even) td {
    background: #f1f5f9;
}

#qbTableView .qb-table tbody tr:hover td,
#qgTableView .qb-table tbody tr:hover td {
    background: #e8eef5;
}

#qbTableView .qb-table-wrap {
    overflow-x: hidden;
}

#qbTableView .qb-table {
    min-width: 0;
    table-layout: fixed;
}

#qbTableView .qb-table th,
#qbTableView .qb-table td {
    padding: 12px;
    overflow-wrap: anywhere;
}

#qbTableView .qb-table th:nth-child(1) { width: 36%; }
#qbTableView .qb-table th:nth-child(2) { width: 40%; }
#qbTableView .qb-table th:nth-child(3) { width: 16%; }
#qbTableView .qb-table th:nth-child(4) { width: 8%; }

#qbTableView .qb-question-heading,
#qbTableView .qb-question-facts,
#qbTableView .qb-question-media,
#qbTableView .qb-question-creator {
    display: flex;
    align-items: flex-start;
    flex-wrap: wrap;
    gap: 6px;
    min-width: 0;
}

#qbTableView .qb-question-heading {
    gap: 10px;
}

#qbTableView .qb-question-heading .qb-text-content {
    flex: 1;
    max-width: none;
    min-width: 0;
}

#qbTableView .qb-question-id {
    color: #94a3b8;
    font-weight: 700;
}

#qbTableView .qb-question-facts {
    margin-bottom: 8px;
}

#qbTableView .qb-question-facts .qb-badge,
#qbTableView .qb-question-facts .qb-meta-text {
    max-width: 100%;
    white-space: normal;
    text-align: left;
}

#qbTableView .qb-fact-badge,
#qbTableView .qb-media-badge {
    min-height: 26px;
    padding: 4px 8px;
    border: 1px solid #e2e8f0;
    background: #f1f5f9;
    color: #334155;
    font-size: 10px;
}

#qbTableView .qb-question-media {
    margin-top: 5px;
}

#qbTableView .qb-question-extra {
    color: #64748b;
    font-size: 11px;
    line-height: 1.5;
    margin-top: 3px;
}

#qbTableView .qb-question-extra strong {
    color: #475569;
}

#qbTableView .qb-question-creator {
    flex-direction: column;
    gap: 4px;
    font-size: 12px;
}

#qbTableView .qb-question-action {
    text-align: center;
}

@media (max-width: 900px) {
    #qbTableView .qb-table,
    #qbTableView .qb-table tbody {
        display: block;
        width: 100%;
    }

    #qbTableView .qb-table thead {
        display: none;
    }

    #qbTableView .qb-table tr {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        border-bottom: 1px solid #e2e8f0;
    }

    #qbTableView .qb-table td {
        display: block;
        border-bottom: 0;
        min-width: 0;
    }

    #qbTableView .qb-table td:first-child {
        grid-column: 1 / -1;
    }

    #qbTableView .qb-table td:nth-child(2) {
        grid-column: 1 / -1;
        padding-top: 0;
    }

    #qbTableView .qb-table td:nth-child(3),
    #qbTableView .qb-table td:nth-child(4) {
        padding-top: 0;
    }

    #qbTableView .qb-table td:nth-child(4) {
        text-align: right;
    }
}

@media (max-width: 520px) {
    #qbTableView .qb-table tr {
        grid-template-columns: minmax(0, 1fr);
    }

    #qbTableView .qb-table td:nth-child(3),
    #qbTableView .qb-table td:nth-child(4) {
        grid-column: 1;
    }
}

#qgTableView {
    overflow-x: hidden;
}

#qgTableView .qb-table {
    min-width: 0;
    table-layout: fixed;
}

#qgTableView .qb-table th,
#qgTableView .qb-table td {
    padding: 12px;
    overflow-wrap: anywhere;
}

#qgTableView .qb-table th:nth-child(1) { width: 42%; }
#qgTableView .qb-table th:nth-child(2) { width: 34%; }
#qgTableView .qb-table th:nth-child(3) { width: 16%; }
#qgTableView .qb-table th:nth-child(4) { width: 8%; }

#qgTableView .qg-group-heading {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

#qgTableView .qg-group-number {
    color: #94a3b8;
    font-weight: 700;
    flex: 0 0 auto;
}

#qgTableView .qg-group-main {
    min-width: 0;
}

#qgTableView .qg-group-title {
    color: #0f172a;
    font-size: 13.5px;
    font-weight: 700;
    line-height: 1.4;
    text-decoration: none;
    white-space: pre-wrap;
    overflow-wrap: anywhere;
}

#qgTableView .qg-description-toggle {
    border: 0;
    padding: 0 3px;
    background: none;
    color: var(--primary-color, #1E3A8A);
    font: inherit;
    font-weight: 800;
    cursor: pointer;
}

#qgTableView .qg-group-info,
#qgTableView .qg-group-creator {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    gap: 6px;
    min-width: 0;
    color: #475569;
    font-size: 12px;
}

#qgTableView .qg-group-info strong {
    color: #334155;
}

#qgTableView .qg-group-action {
    text-align: center;
}

@media (max-width: 900px) {
    #qgTableView .qb-table,
    #qgTableView .qb-table tbody {
        display: block;
        width: 100%;
    }

    #qgTableView .qb-table thead {
        display: none;
    }

    #qgTableView .qb-table tr {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
        border-bottom: 1px solid #e2e8f0;
    }

    #qgTableView .qb-table td {
        display: block;
        border-bottom: 0;
        min-width: 0;
    }

    #qgTableView .qb-table td:first-child,
    #qgTableView .qb-table td:nth-child(2) {
        grid-column: 1 / -1;
    }

    #qgTableView .qb-table td:nth-child(2),
    #qgTableView .qb-table td:nth-child(3),
    #qgTableView .qb-table td:nth-child(4) {
        padding-top: 0;
    }

    #qgTableView .qg-group-action {
        text-align: right;
    }
}

@media (max-width: 520px) {
    #qgTableView .qb-table tr {
        grid-template-columns: minmax(0, 1fr);
    }
}

.qb-text-content {
    font-size: 13.5px;
    font-weight: 600;
    color: #0f172a;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    max-width: 250px;
    word-break: break-word;
}

.qb-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 5px 12px;
    min-height: 30px;
    box-sizing: border-box;
    border-radius: 7px;
    font-size: 11.5px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .5px;
    white-space: nowrap;
    line-height: 1.2;
}

.qb-tag {
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
    gap: 6px;
    padding: 5px 12px;
    min-height: 30px;
    font-size: 12px;
    border-radius: 7px;
}

.qb-tag i {
    opacity: 0.75;
    font-size: 11.5px;
}

.qb-meta-text {
    font-size: 12px;
    color: #64748b;
    background: #f1f5f9;
    padding: 5px 12px;
    min-height: 30px;
    box-sizing: border-box;
    border-radius: 7px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
    line-height: 1.2;
}

.qb-metric-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 5px 12px;
    min-height: 30px;
    box-sizing: border-box;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 700;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    color: #334155;
    white-space: nowrap;
    line-height: 1.2;
}

.qb-btn-action {
    width: 32px;
    height: 32px;
    border-radius: 7px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: none;
    cursor: pointer;
    transition: all .15s;
    font-size: 13px;
    text-decoration: none !important;
}

.qb-btn-view {
    background: rgba(8, 145, 178, 0.08);
    color: #0891b2;
}

.qb-btn-view:hover {
    background: rgba(8, 145, 178, 0.15);
    color: #0e7490;
    transform: translateY(-1px);
}

.qb-btn-edit {
    background: #fef3c7;
    color: #d97706;
}

.qb-btn-edit:hover {
    background: #fde68a;
    color: #b45309;
    transform: translateY(-1px);
}

.qb-btn-del {
    background: #fef2f2;
    color: #ef4444;
}

.qb-btn-del:hover {
    background: #fee2e2;
    color: #b91c1c;
    transform: translateY(-1px);
}

.qb-btn-clone {
    background: #f3e8ff;
    color: #7e22ce;
}

.qb-btn-clone:hover {
    background: #e9d5ff;
    color: #6b21a8;
    transform: translateY(-1px);
}

.qb-tbl-btn {
    width: 32px;
    height: 32px;
    min-width: 32px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
    background: #ffffff;
    color: #475569;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.15s ease;
    flex-shrink: 0;
    text-decoration: none !important;
    box-sizing: border-box;
}

.qb-tbl-btn:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

.qb-tbl-btn--primary {
    background: #eff6ff;
    color: #2563eb;
    border-color: #bfdbfe;
}

.qb-tbl-btn--danger {
    color: #dc2626;
    border-color: #fecaca;
    background: #fef2f2;
}

.qb-list-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
    flex-wrap: wrap;
}

.qb-list-meta .count {
    font-size: 14px;
    font-weight: 700;
    color: #1e293b;
}

.qb-list-meta .ch-sort-box {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}

.qb-list-meta .ch-sort-label {
    font-size: 13px;
    font-weight: 600;
    color: #475569;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 6px;
    white-space: nowrap;
}

.qb-list-meta .ch-sort-box .center-form-select {
    min-width: 140px;
    max-width: 180px;
    margin-bottom: 0 !important;
}

.qb-list-meta .ch-sort-box .center-form-select__button {
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    border-radius: 10px !important;
    border: 1px solid #cbd5e1 !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    background: #ffffff !important;
    color: #0f172a !important;
}

@media (max-width: 640px) {
    .qb-list-meta {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }

    .qb-list-meta .ch-sort-box {
        margin-left: 0;
        width: 100%;
        justify-content: space-between;
    }

    .qb-list-meta .ch-sort-box .center-form-select {
        flex: 1;
        max-width: none;
    }
}

/* Custom spacious widths for dropdowns in single question bank filter */
@media (min-width: 768px) {
    #qbFilterForm .center-filter-fields > * {
        flex: 1 1 220px !important;
        min-width: 180px !important;
        max-width: none !important;
    }

    #qbFilterForm .center-filter-fields > .ch-filter-field--category,
    #qbFilterForm .center-filter-fields > .ch-filter-field--subject {
        flex: 1.4 1 260px !important;
        min-width: 220px !important;
        max-width: 360px !important;
    }

    #qbFilterForm .center-filter-fields > .ch-filter-field--type {
        flex: 1.25 1 240px !important;
        min-width: 200px !important;
        max-width: 320px !important;
    }

    #qbFilterForm .center-filter-fields > .ch-filter-field--difficulty {
        flex: 0.9 1 170px !important;
        min-width: 150px !important;
        max-width: 200px !important;
    }

    #qbFilterForm .center-filter-fields > .ch-filter-field--status {
        flex: 0.95 1 180px !important;
        min-width: 160px !important;
        max-width: 210px !important;
    }

    #qbFilterForm .center-filter-fields > .ch-filter-field--date {
        flex: 0.85 1 160px !important;
        min-width: 145px !important;
        max-width: 190px !important;
    }

    #qbFilterForm .center-filter-search-box {
        flex: 1.3 1 240px !important;
        min-width: 200px !important;
        max-width: 360px !important;
    }
}

#qbFilterForm .center-form-select__menu {
    min-width: 100% !important;
    width: max-content !important;
    max-width: 420px !important;
}

.qb-view-toggle {
    display: inline-flex;
    align-items: center;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 3px;
    gap: 3px;
}

.qb-view-toggle-btn {
    border: none;
    background: transparent;
    padding: 5px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.15s ease;
}

.qb-view-toggle-btn:hover {
    color: #1e293b;
}

.qb-view-toggle-btn.active {
    background: #ffffff;
    color: #2563eb;
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

/* Question Type Grid & Difficulty (Admin style) */
.qc-type-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 8px;
    margin-top: 6px;
}
@media (max-width: 768px) {
    .qc-type-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}
.qc-type-card {
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    padding: 10px 8px;
    text-align: center;
    cursor: pointer;
    transition: all .2s;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
    background: #ffffff;
    margin-bottom: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    user-select: none;
}
.qc-type-card:hover {
    border-color: #2563eb;
    background: #f0f7ff;
    color: #1d4ed8;
}
.qc-type-card.active {
    border-color: #2563eb;
    background: #eff6ff;
    color: #1d4ed8;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
}
.qc-type-card .icon {
    font-size: 20px;
    display: block;
    margin-bottom: 4px;
}
.qc-type-card input {
    display: none;
}

.qc-diff-group {
    display: flex;
    gap: 8px;
    margin-top: 4px;
}
.qc-diff-radio {
    flex: 1;
    padding: 8px 10px;
    text-align: center;
    border: 1.5px solid #e2e8f0;
    border-radius: 9px;
    cursor: pointer;
    font-size: 12px;
    font-weight: 600;
    transition: all .2s;
    background: #ffffff;
    margin-bottom: 0;
    user-select: none;
}
.qc-diff-radio:hover {
    border-color: #cbd5e1;
}
.qc-diff-radio.active-de {
    border-color: #10b981;
    background: #ecfdf5;
    color: #065f46;
}
.qc-diff-radio.active-tb {
    border-color: #f59e0b;
    background: #fffbeb;
    color: #92400e;
}
.qc-diff-radio.active-kho {
    border-color: #ef4444;
    background: #fef2f2;
    color: #991b1b;
}
.qc-diff-radio input {
    display: none;
}

/* Dynamic Answer Rows */
.qc-answer-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    padding: 8px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    background: #fafbfc;
    transition: border-color .2s;
}
.qc-answer-row:hover {
    border-color: #93c5fd;
}
.qc-answer-row.is-correct-row {
    border-color: #86efac;
    background: #f0fdf4;
}
.qc-answer-row input[type=text] {
    flex: 1;
    border: none;
    background: transparent;
    font-size: 13.5px;
    outline: none;
    color: #0f172a;
}
.qc-answer-row input[type=radio],
.qc-answer-row input[type=checkbox] {
    accent-color: #16a34a;
    width: 17px;
    height: 17px;
    cursor: pointer;
}
.qc-answer-row .remove-ans {
    color: #94a3b8;
    cursor: pointer;
    font-size: 13px;
    padding: 4px;
    transition: color 0.15s;
}
.qc-answer-row .remove-ans:hover {
    color: #ef4444;
}

/* Matching Rows */
.qc-match-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 8px;
    padding: 8px 12px;
    border: 1.5px solid #e2e8f0;
    border-radius: 10px;
    background: #fafbfc;
}
.qc-match-row input[type=text] {
    flex: 1;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 6px 10px;
    background: #ffffff;
    font-size: 13px;
    color: #0f172a;
}
.qc-match-row .remove-match {
    color: #94a3b8;
    cursor: pointer;
    font-size: 13px;
    padding: 4px;
}
.qc-match-row .remove-match:hover {
    color: #ef4444;
}

/* Fill-in-the-blank Guide Box */
.qc-blank-guide {
    background: #eff6ff !important;
    border: 1px solid #bfdbfe !important;
    border-radius: 12px !important;
    padding: 12px 16px !important;
    margin-bottom: 14px !important;
    font-size: 13px !important;
    color: #1e40af !important;
    line-height: 1.6 !important;
}

/* ============================================================== */
/* QUESTION BANK MODAL STYLES (MATCHING ADMIN & SYSTEM STANDARDS) */
/* ============================================================== */

/* Modal Container & Body */
.center-form-modal-overlay:not(.show) {
    display: none !important;
}

.center-form-modal-overlay.show {
    position: fixed !important;
    inset: 0 !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    width: 100% !important;
    height: 100% !important;
    z-index: 10020 !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    background: rgba(15, 23, 42, .5) !important;
    backdrop-filter: blur(3px);
    box-sizing: border-box !important;
}

#modalCreateQuestion .center-form-modal-card,
#modalEditQuestion .center-form-modal-card,
#modalQuestionDetail .center-form-modal-card,
#modalGroupDetail .center-form-modal-card {
    max-width: 980px !important;
    width: 95vw !important;
    margin: auto !important;
}

#groupDetailMetaBadges .qb-badge i {
    margin-right: 6px;
}

@media (max-width: 767px) {
    #modalCreateQuestion .center-form-modal-card,
    #modalEditQuestion .center-form-modal-card,
    #modalQuestionDetail .center-form-modal-card,
    #modalGroupDetail .center-form-modal-card {
        width: calc(100vw - 20px) !important;
        max-width: calc(100vw - 20px) !important;
        margin: 10px auto !important;
    }
}

#modalCreateQuestion .center-form-modal-body,
#modalEditQuestion .center-form-modal-body {
    padding: 24px 28px !important;
    overflow-y: auto !important;
    max-height: calc(85vh - 130px) !important;
}

/* Modal Form Groups & Grids */
.qb-form-group {
    margin-bottom: 18px !important;
    display: block !important;
    width: 100% !important;
}

.qb-grid-4 {
    display: grid !important;
    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;
    gap: 14px !important;
    margin-bottom: 14px !important;
}

.qb-grid-3 {
    display: grid !important;
    grid-template-columns: repeat(3, minmax(0, 1fr)) !important;
    gap: 14px !important;
    margin-bottom: 14px !important;
}

.qb-grid-2 {
    display: grid !important;
    grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    gap: 14px !important;
    margin-bottom: 14px !important;
}

@media (max-width: 900px) {
    .qb-grid-4 {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
    }
}

@media (max-width: 640px) {
    .qb-grid-4, .qb-grid-3, .qb-grid-2 {
        grid-template-columns: 1fr !important;
        gap: 10px !important;
    }
}

/* Form Labels */
.qb-form-label {
    display: block !important;
    font-size: 11px !important;
    font-weight: 700 !important;
    color: #475569 !important;
    text-transform: uppercase !important;
    letter-spacing: 0.5px !important;
    margin-bottom: 6px !important;
    line-height: 1.4 !important;
}

.qb-form-label .req {
    color: #ef4444 !important;
    font-weight: 700 !important;
    margin-left: 2px !important;
}

/* Form Controls (Inputs, Selects, Textareas) */
.qb-form-control,
#modalCreateQuestion select.qb-form-control,
#modalCreateQuestion input[type="text"].qb-form-control,
#modalCreateQuestion textarea.qb-form-control,
#modalEditQuestion select.qb-form-control,
#modalEditQuestion input[type="text"].qb-form-control,
#modalEditQuestion textarea.qb-form-control {
    width: 100% !important;
    border-radius: 12px !important;
    border: 2px solid #e2e8f0 !important;
    padding: 10px 14px !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    background: #ffffff !important;
    transition: all 0.2s ease !important;
    box-sizing: border-box !important;
    outline: none !important;
    display: block !important;
    min-height: 44px !important;
    line-height: 1.5 !important;
}

#modalCreateQuestion select.qb-form-control,
#modalEditQuestion select.qb-form-control {
    -webkit-appearance: none !important;
    -moz-appearance: none !important;
    appearance: none !important;
    background: #ffffff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2364748b'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E") no-repeat right 14px center / 16px 16px !important;
    padding-right: 40px !important;
    cursor: pointer !important;
}

#modalCreateQuestion textarea.qb-form-control,
#modalEditQuestion textarea.qb-form-control {
    min-height: 85px !important;
    resize: vertical !important;
}

/* Input Focus Styling - Subtle Grayish-White as required by user */
#modalCreateQuestion input:not([type="radio"]):not([type="checkbox"]):focus,
#modalCreateQuestion textarea:focus,
#modalCreateQuestion select:focus,
#modalEditQuestion input:not([type="radio"]):not([type="checkbox"]):focus,
#modalEditQuestion textarea:focus,
#modalEditQuestion select:focus {
    background: #f8fafc !important;
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.18) !important;
    outline: none !important;
}

/* Formatting toolbar */
.qb-format-bar {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    flex-wrap: wrap !important;
}

.qb-format-btn {
    display: inline-flex !important;
    align-items: center !important;
    gap: 5px !important;
    padding: 5px 11px !important;
    font-size: 12px !important;
    font-weight: 600 !important;
    background: #ffffff !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 8px !important;
    color: #475569 !important;
    cursor: pointer !important;
    transition: all 0.15s ease !important;
    line-height: 1.2 !important;
}

.qb-format-btn:hover {
    background: #f1f5f9 !important;
    border-color: #94a3b8 !important;
    color: #0f172a !important;
}

/* Dropzone drag & drop */
.qb-dropzone {
    border: 2px dashed #cbd5e1 !important;
    border-radius: 14px !important;
    padding: 24px 20px !important;
    text-align: center !important;
    background: #f8fafc !important;
    cursor: pointer !important;
    transition: all 0.2s ease !important;
    user-select: none !important;
    margin-top: 4px !important;
    display: block !important;
    box-sizing: border-box !important;
}

.qb-dropzone:hover,
.qb-dropzone.is-dragover {
    border-color: #2563eb !important;
    background: #eff6ff !important;
}

.qb-dropzone-inner {
    display: flex !important;
    flex-direction: column !important;
    align-items: center !important;
    justify-content: center !important;
}

.qb-dropzone-icon {
    font-size: 34px !important;
    color: #64748b !important;
    margin-bottom: 8px !important;
    display: block !important;
}

.qb-dropzone:hover .qb-dropzone-icon,
.qb-dropzone.is-dragover .qb-dropzone-icon {
    color: #2563eb !important;
}

.qb-dropzone-text {
    font-size: 13.5px !important;
    color: #334155 !important;
    margin-bottom: 4px !important;
    line-height: 1.4 !important;
}

.qb-dropzone-text strong {
    color: #0f172a !important;
}

.qb-dropzone-hint {
    font-size: 11.5px !important;
    color: #94a3b8 !important;
}

.qb-dropzone-preview {
    margin-top: 12px !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 10px !important;
    padding: 10px 14px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 10px !important;
}

.qb-preview-info {
    display: flex !important;
    align-items: center !important;
    gap: 10px !important;
    min-width: 0 !important;
    flex: 1 !important;
}

.qb-preview-icon {
    width: 36px !important;
    height: 36px !important;
    border-radius: 8px !important;
    background: #eff6ff !important;
    color: #2563eb !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 16px !important;
    flex-shrink: 0 !important;
}

.qb-preview-name {
    font-size: 13px !important;
    font-weight: 600 !important;
    color: #1e293b !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
    text-align: left !important;
}

.qb-preview-size {
    font-size: 11px !important;
    color: #64748b !important;
    text-align: left !important;
}

.qb-preview-remove {
    background: #fee2e2 !important;
    color: #ef4444 !important;
    border: none !important;
    border-radius: 8px !important;
    width: 30px !important;
    height: 30px !important;
    cursor: pointer !important;
    font-size: 18px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    transition: background 0.15s !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
}

.qb-preview-remove:hover {
    background: #fecaca !important;
    color: #b91c1c !important;
}

/* Choices Section Styling (Matching Admin) */
#createChoicesSection,
#editChoicesSection {
    background: #f8fafc !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 14px !important;
    padding: 18px !important;
    margin-bottom: 18px !important;
}

.qb-choice-item {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 10px !important;
    background: #ffffff !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    padding: 10px 14px !important;
    transition: all 0.2s ease !important;
    box-sizing: border-box !important;
    width: 100% !important;
}

.qb-choice-item:hover {
    border-color: #94a3b8 !important;
}

.qb-choice-item.is-correct {
    border-color: #34d399 !important;
    background: #f0fdf4 !important;
    box-shadow: 0 2px 10px rgba(16, 185, 129, 0.08) !important;
}

.qb-choice-key {
    width: 28px !important;
    height: 28px !important;
    border-radius: 50% !important;
    background: #f1f5f9 !important;
    color: #64748b !important;
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    font-size: 12px !important;
    font-weight: 800 !important;
    flex-shrink: 0 !important;
    transition: all 0.2s ease !important;
}

.qb-choice-item.is-correct .qb-choice-key {
    background: linear-gradient(135deg, #10b981, #059669) !important;
    color: #ffffff !important;
}

.qb-choice-input {
    flex: 1 !important;
    border: none !important;
    background: transparent !important;
    font-size: 13.5px !important;
    font-weight: 500 !important;
    color: #1e293b !important;
    outline: none !important;
    padding: 4px 6px !important;
    box-shadow: none !important;
    min-height: auto !important;
}

.qb-choice-input:focus {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}

.qb-choice-radio, .qb-choice-check {
    width: 22px !important;
    height: 22px !important;
    accent-color: #10b981 !important;
    cursor: pointer !important;
    flex-shrink: 0 !important;
    margin: 0 !important;
}

.qb-choice-del {
    width: 28px !important;
    height: 28px !important;
    border: none !important;
    background: #fee2e2 !important;
    color: #ef4444 !important;
    border-radius: 8px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    cursor: pointer !important;
    font-size: 18px !important;
    line-height: 1 !important;
    transition: all 0.15s ease !important;
    flex-shrink: 0 !important;
    padding: 0 !important;
}

.qb-choice-del:hover {
    background: #fecaca !important;
    color: #b91c1c !important;
}

/* Nút Thêm phương án - positioned below answers */
.qb-btn-add-choice {
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    padding: 10px 18px !important;
    font-size: 13px !important;
    font-weight: 700 !important;
    color: #2563eb !important;
    background: #eff6ff !important;
    border: 1.5px dashed #93c5fd !important;
    border-radius: 10px !important;
    cursor: pointer !important;
    margin-top: 8px !important;
    transition: all 0.2s ease !important;
}

.qb-btn-add-choice:hover {
    background: #dbeafe !important;
    border-color: #3b82f6 !important;
    color: #1d4ed8 !important;
}

/* Matching Pairs */
#createMatchingSection,
#editMatchingSection {
    background: #f8fafc !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 14px !important;
    padding: 18px !important;
    margin-bottom: 18px !important;
}

.qc-match-row {
    display: flex !important;
    align-items: center !important;
    gap: 12px !important;
    margin-bottom: 10px !important;
    padding: 10px 14px !important;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    background: #ffffff !important;
}

/* Question Group Tabs & Badges */
.qb-tab-bar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
    gap: 12px;
    border-bottom: 2px solid #e2e8f0;
    padding-bottom: 12px;
}
.qb-tabs {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}
.qb-tab-link {
    text-decoration: none !important;
    padding: 10px 20px !important;
    border-radius: 12px !important;
    font-weight: 700 !important;
    font-size: 13.5px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 8px !important;
    transition: all 0.2s ease !important;
    background: #f1f5f9;
    color: #475569;
}
.qb-tab-link:hover {
    background: #e2e8f0;
    color: #1e293b;
}
.qb-tab-link.is-active {
    background: linear-gradient(135deg, var(--primary-color, #1E3A8A), #991b1b) !important;
    color: #ffffff !important;
    box-shadow: 0 4px 12px rgba(30, 58, 138, 0.25) !important;
}
.qb-tab-badge {
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    font-weight: 800;
    background: #e2e8f0;
    color: #475569;
}
.qb-tab-link.is-active .qb-tab-badge {
    background: rgba(255, 255, 255, 0.25) !important;
    color: #ffffff !important;
}
.qb-my-pill {
    text-decoration: none !important;
    padding: 8px 16px !important;
    border-radius: 20px !important;
    font-weight: 700 !important;
    font-size: 13px !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.2s ease !important;
    background: #ffffff;
    color: #475569;
    border: 1.5px solid #e2e8f0;
}
.qb-my-pill:hover {
    border-color: #94a3b8;
    color: #1e293b;
    background: #f8fafc;
}
.qb-my-pill.is-active {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
    color: var(--primary-color, #1E3A8A) !important;
    border-color: rgba(var(--primary-rgb, 30, 58, 138), 0.3) !important;
    box-shadow: 0 2px 8px rgba(var(--primary-rgb, 30, 58, 138), 0.12) !important;
}
/* Group Child Question Cards in Modal */
.qg-child-card {
    background: #f8fafc;
    border: 1.5px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 14px;
    transition: border-color 0.2s ease;
}
.qg-child-card:hover {
    border-color: #cbd5e1;
}
.qg-child-card-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid #e2e8f0;
    flex-wrap: wrap;
}
.qg-child-no-badge {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    background: var(--primary-color, #1E3A8A);
    color: #ffffff;
    font-size: 12px;
    font-weight: 800;
    display: inline-flex;
    align-items: center;
    justify-content: center;
}
.qg-passage-box {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
    font-size: 14px;
    line-height: 1.7;
    color: #1e293b;
}

/* Single question import styles */
.qb-import-modal { max-width: 960px; }
.qb-import-head { background: var(--primary-color, #1E3A8A); }
.qb-import-body { display: flex; flex-direction: column; gap: 18px; }
.qb-import-dropzone { position:relative; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:7px; min-height:132px; padding:18px; border:2px dashed #cbd5e1; border-radius:14px; background:#f8fafc; color:#334155; text-align:center; cursor:pointer; transition:background .15s,border-color .15s,box-shadow .15s }
.qb-import-dropzone:hover, .qb-import-dropzone:focus-visible, .qb-import-dropzone.is-dragging { border-color:var(--primary-color, #1E3A8A); background:rgba(30, 58, 138, 0.04); box-shadow:0 0 0 3px rgba(30, 58, 138, 0.08); outline:0 }
.qb-import-dropzone i { color:var(--primary-color, #1E3A8A); font-size:25px }
.qb-import-dropzone strong { font-size:14px }
.qb-import-dropzone small { color:#64748b; font-size:12px }
.qb-import-dropzone-action { color:var(--primary-dark, #172554); font-size:12px; font-weight:700; text-decoration:underline }
.qb-import-file-queue { margin-top: 16px; border:1px solid #dbe4ef; border-radius:12px; background:#f8fafc; padding:12px 14px }
.qb-import-file-queue-title { color:#334155; font-size:12px; font-weight:700; margin-bottom:8px }
.qb-import-loading { position:absolute; inset:0; display:flex; flex-direction:column; align-items:center; justify-content:center; gap:10px; border-radius:12px; background:rgba(249,250,251,.88); color:#334155; font-size:16px; font-weight:700; pointer-events:none }
.qb-import-loading[hidden] { display:none }
.qb-import-spinner { width:32px; height:32px; border:3px solid #d1d5db; border-top-color:var(--primary-color, #1E3A8A); border-radius:50%; animation:qb-import-spin .7s linear infinite }
@keyframes qb-import-spin { to { transform:rotate(360deg) } }
.qb-import-file-empty { color:#64748b; font-size:12px }
.qb-import-file-list { display:flex; flex-direction:column; gap:7px; max-height:210px; overflow-y:auto }
.qb-import-file-row { display:flex; align-items:center; justify-content:space-between; gap:12px; border:1px solid #e2e8f0; border-radius:9px; background:#fff; padding:8px 10px }
.qb-import-file-name { display:flex; align-items:center; gap:9px; min-width:0; color:#334155; font-size:12px; font-weight:600 }
.qb-import-file-name span { overflow-wrap:anywhere }
.qb-import-file-name i { color:var(--primary-color, #1E3A8A); flex:none }
.qb-import-file-size { color:#64748b; font-weight:400; white-space:nowrap }
.qb-import-file-remove { display:grid; place-items:center; flex:none; width:34px; height:34px; border:0; border-radius:8px; background:transparent; color:#b91c1c; font-size:16px; cursor:pointer }
.qb-import-file-remove:hover, .qb-import-file-remove:focus-visible { background:#fee2e2; outline:0 }
.qb-import-preview { display:none; border-top:1px solid #e2e8f0; padding-top:18px }
.qb-import-preview.show { display:block }
.qb-import-summary { font-weight:700; margin-bottom:12px }
.qb-import-file-errors, .qb-import-row-errors { color:#991b1b; background:#fef2f2; border:1px solid #fecaca; border-radius:8px; padding:9px 12px; margin:8px 0; white-space:pre-line }
.qb-import-card { border:1px solid #e2e8f0; border-radius:14px; padding:18px; margin-bottom:14px; background:#fff; box-shadow:0 4px 16px rgba(15,23,42,.04) }
.qb-import-card.has-error { border-color:#fca5a5; background:#fffafa }
.qb-import-card-head { display:flex; justify-content:space-between; align-items:center; gap:12px; margin-bottom:14px }
.qb-import-source { display:flex; align-items:center; gap:9px; color:#64748b; font-size:12px; font-weight:600 }
.qb-import-status { display:inline-flex; align-items:center; border-radius:20px; padding:4px 9px; color:#166534; background:#dcfce7; font-size:11px; font-weight:700 }
.qb-import-card.has-error .qb-import-status { color:#991b1b; background:#fee2e2 }
.qb-import-card-actions { display:flex; gap:7px }
.qb-import-icon-button { display:grid; place-items:center; width:34px; height:34px; padding:0; border:1px solid #dbe3f3; border-radius:9px; background:#fff; color:#475569; cursor:pointer }
.qb-import-icon-button:hover, .qb-import-icon-button:focus-visible { border-color:#94a3b8; background:#f8fafc; outline:0 }
.qb-import-icon-button.is-save { display:inline-flex; align-items:center; justify-content:center; gap:6px; width:auto; padding:0 12px; color:var(--primary-color, #1E3A8A); font-size:12px; font-weight:700 }
.qb-import-icon-button.is-delete { color:#b91c1c }
.qb-import-icon-button.is-delete:hover, .qb-import-icon-button.is-delete:focus-visible { border-color:#fca5a5; background:#fef2f2 }
.qb-import-question { font-size:16px; font-weight:700; line-height:1.55; color:#172033; margin:0 0 14px; white-space:pre-wrap }
.qb-import-options { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:9px }
.qb-import-option { display:flex; align-items:center; gap:10px; min-height:47px; padding:8px 12px; border:1px solid #e2e8f0; border-radius:10px; color:#334155; background:#f8fafc; line-height:1.4 }
.qb-import-option-letter { display:grid; place-items:center; flex:none; width:28px; height:28px; border-radius:8px; background:#e2e8f0; color:#475569; font-weight:800; font-size:12px }
.qb-import-option-text { flex:1; overflow-wrap:anywhere }
.qb-import-option.is-correct { border-color:var(--primary-light, #3B82F6); background:rgba(30, 58, 138, 0.05); color:var(--primary-dark, #172554); font-weight:700 }
.qb-import-option.is-correct .qb-import-option-letter { color:#fff; background:var(--primary-color, #1E3A8A) }
.qb-import-option.is-empty { border-style:dashed; color:#b91c1c; background:#fff }
.qb-import-correct-mark { font-size:11px; font-weight:700; white-space:nowrap; color:var(--primary-color, #1E3A8A) }
.qb-import-edit { display:none; margin-top:18px; padding-top:16px; border-top:1px solid #e2e8f0 }
.qb-import-edit.show { display:block }
.qb-import-card-grid { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px }
.qb-import-card-grid label { display:flex; flex-direction:column; gap:5px; font-size:12px; font-weight:600 }
.qb-import-card-grid .wide { grid-column:1 / -1 }
.qb-import-card-grid input, .qb-import-card-grid textarea { width:100%; border:1px solid #cbd5e1; border-radius:8px; padding:8px; box-sizing:border-box; font:inherit }
.qb-import-edit-note { color:#64748b; font-size:12px; margin:10px 0 0 }
@media(max-width:768px) {
    .qb-import-modal { width: calc(100vw - 20px) !important; max-width: calc(100vw - 20px) !important; margin: 10px auto !important; }
    .qb-import-body .qb-form-grid { grid-template-columns: 1fr !important; }
    .imp-panel { padding: 16px !important; border-radius: 16px !important; max-width: calc(100vw - 20px) !important; }
    .qg-import-defaults { grid-template-columns: 1fr !important; }
}
@media(max-width:650px) { .qb-import-options, .qb-import-card-grid { grid-template-columns:1fr } .qb-import-card-head { align-items:flex-start; flex-direction:column } }

/* Question group import styles */
.imp-overlay{display:none;position:fixed;inset:0;width:100%;height:100%;padding:20px;background:rgba(15,23,42,.65);z-index:9999;align-items:flex-start;justify-content:center;backdrop-filter:blur(8px);overflow-y:auto;box-sizing:border-box;scrollbar-width:none;-ms-overflow-style:none}
.imp-overlay::-webkit-scrollbar{display:none;width:0;height:0}
.imp-panel{background:linear-gradient(145deg,#fff,#fafafa);border-radius:24px;width:100%;max-width:760px;padding:28px;margin:auto;box-shadow:0 32px 80px rgba(0,0,0,.25);overflow:visible;box-sizing:border-box;min-width:0}
.imp-panel.has-preview{max-width:1120px}
.qg-import-dropzone{display:flex;min-height:124px;padding:20px;align-items:center;justify-content:center;flex-direction:column;gap:9px;border:2px dashed #cbd5e1;border-radius:12px;background:#f8fafc;text-align:center;cursor:pointer;transition:border-color .2s ease,background-color .2s ease,box-shadow .2s ease}
.qg-import-dropzone:hover,.qg-import-dropzone:focus-visible,.qg-import-dropzone.is-dragover{border-color:var(--primary-color,#1E3A8A);background:rgba(30, 58, 138, .04);box-shadow:0 0 0 3px rgba(30, 58, 138, .08);outline:none}
.qg-import-dropzone .fa-cloud-upload{font-size:34px;color:var(--primary-color,#1E3A8A)}
.qg-import-dropzone strong{font-size:13px;color:#1e293b}
.qg-import-dropzone span{font-size:11px;color:#64748b}
#qgImportFile{display:none!important}
.qg-import-error{display:none;margin-top:12px;padding:10px 14px;border:1px solid #fecaca;border-radius:10px;background:#fef2f2;color:#991b1b;font-size:12px;font-weight:600}
.qg-import-preview{display:none;margin-top:18px;padding-top:16px;border-top:1px dashed #cbd5e1}
.qg-import-preview-head{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:10px}
.qg-import-summary{display:flex;gap:8px;flex-wrap:wrap}
.qg-import-summary span{padding:5px 10px;border-radius:999px;font-size:11px;font-weight:700}
.qg-import-summary .all{background:#eff6ff;color:#1d4ed8}.qg-import-summary .valid{background:#ecfdf5;color:#047857}.qg-import-summary .invalid{background:#fef2f2;color:#b91c1c}
.qg-import-table-wrap{width:100%;max-width:100%;max-height:330px;overflow:auto;border:1px solid #e2e8f0;border-radius:10px;background:#fff;-webkit-overflow-scrolling:touch}
.qg-import-table{width:100%;min-width:900px;margin:0;border-collapse:collapse;font-size:12px}
.qg-import-table th{position:sticky;top:0;z-index:2;padding:9px 10px;background:#f8fafc;color:#475569;border-bottom:1px solid #e2e8f0;text-align:left;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;white-space:nowrap}
.qg-import-table td{padding:8px 10px;border-bottom:1px solid #f1f5f9;vertical-align:top;color:#475569}
.qg-import-table th:not(:last-child),.qg-import-table td:not(:last-child){border-right:1px solid #e2e8f0}
.qg-import-table tr.is-invalid td{background:#fef2f2}.qg-import-table tr.is-valid td{background:#fff}
.qg-import-status{display:inline-flex;padding:4px 8px;border-radius:999px;font-size:10.5px;font-weight:700;white-space:nowrap}
.qg-import-status.is-valid{background:#dcfce7;color:#166534}.qg-import-status.is-invalid{background:#fee2e2;color:#991b1b}
.qg-import-reason{display:block;max-width:300px;margin-top:4px;color:#b91c1c;font-size:10.5px;white-space:normal}
.qg-import-remove-btn{width:26px;height:26px;display:inline-flex;align-items:center;justify-content:center;border:1px solid #fca5a5;border-radius:6px;background:#fff;color:#ef4444;cursor:pointer;transition:all .15s}
.qg-import-remove-btn:hover,.qg-import-remove-btn:focus-visible{border-color:#ef4444;background:#ef4444;color:#fff;outline:none}
.qg-import-legend{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-top:8px;color:#64748b;font-size:11px}
.qg-import-legend span{display:inline-flex;align-items:center;gap:5px}
.qg-import-legend i{width:10px;height:10px;border:1px solid;border-radius:2px}
.qg-import-legend .valid{background:#ecfdf5;border-color:#6ee7b7}.qg-import-legend .invalid{background:#fef2f2;border-color:#fca5a5}
.qg-import-guide{margin-bottom:16px;border:1px solid #e2e8f0;border-radius:12px;background:#fff;overflow:hidden}
.qg-import-guide summary{padding:12px 14px;color:#334155;font-size:12px;font-weight:700;cursor:pointer;list-style:none}
.qg-import-guide summary::-webkit-details-marker{display:none}
.qg-import-guide summary::after{content:'+';float:right;color:var(--primary-color,#1E3A8A);font-size:16px}
.qg-import-guide[open] summary::after{content:'−'}
.qg-import-guide-content{padding:0 14px 14px;color:#64748b;font-size:11.5px;overflow-x:auto;-webkit-overflow-scrolling:touch}
.qg-import-guide-table{width:100%;min-width:680px;margin:8px 0 10px;border-collapse:collapse}
.qg-import-guide-table th,.qg-import-guide-table td{padding:7px 8px;border:1px solid #e2e8f0;text-align:left;vertical-align:top}
.qg-import-guide-table th{background:#f8fafc;color:#334155;font-size:10.5px;text-transform:uppercase}
.qg-import-progress{display:none;margin-top:12px;padding:11px 13px;border:1px solid #e2e8f0;border-radius:10px;background:#f8fafc}
.qg-import-progress.is-active{display:block}
.qg-import-progress-head{display:flex;justify-content:space-between;gap:12px;margin-bottom:7px;color:#475569;font-size:11.5px;font-weight:700}
.qg-import-progress-track{height:8px;border-radius:999px;background:#e2e8f0;overflow:hidden}
.qg-import-progress-bar{width:0;height:100%;border-radius:inherit;background:linear-gradient(90deg,var(--primary-dark,#172554),var(--primary-light,#3B82F6));transition:width .2s ease}
.qg-import-progress.is-indeterminate .qg-import-progress-bar{width:45%!important;animation:qgImportProgress 1.1s ease-in-out infinite}
.qg-scroll-hint{display:flex;align-items:center;gap:6px;margin:8px 0;color:#64748b;font-size:11px;font-weight:600}
.qg-scroll-hint i{color:var(--primary-color,#1E3A8A)}
.qg-guide-scroll-hint,.qg-preview-scroll-hint{display:none}
@media(max-width:768px){.qg-guide-scroll-hint,.qg-preview-scroll-hint{display:flex}}

.scroll-hint-mobile,
.center-data-table-scroll-hint {
    display: none;
    align-items: center;
    gap: 8px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    padding: 8px 12px;
    font-size: 12px;
    color: #64748b;
    margin-bottom: 8px;
    font-weight: 600;
}
.scroll-hint-mobile i,
.center-data-table-scroll-hint i {
    color: var(--primary-color, #1E3A8A);
    font-size: 13px;
}
@media (max-width: 1024px) {
    .scroll-hint-mobile,
    .center-data-table-scroll-hint {
        display: flex;
    }
}

.qb-quick-create {
    margin-top: 10px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.qb-quick-create-row {
    display: flex;
    gap: 10px;
    align-items: stretch;
}
.qb-quick-create-row input[type="text"] {
    flex: 1;
    min-width: 0;
    height: 42px;
    box-sizing: border-box;
    border-radius: 10px;
    border: 1.5px solid #cbd5e1;
    padding: 0 14px;
    font-size: 13px;
}
.qb-quick-create-row .center-form-button {
    flex: none;
    min-height: 42px;
    padding: 0 16px;
    white-space: nowrap;
}
.qb-quick-create-status {
    min-height: 18px;
    font-size: 12px;
    font-weight: 600;
    color: #64748b;
}
.qb-quick-create-status:empty {
    display: none;
}
.qb-quick-create-status.is-success {
    color: #15803d;
}
.qb-quick-create-status.is-error {
    color: #b91c1c;
}
</style>

@php
    $currentTab = $activeTab ?? request('tab', 'single');
    $isGroupTab = ('group' === $currentTab);
    $isScopeMy = ('my' === request('scope') || 'my' === ($filters['scope'] ?? ''));

    $subjectSelectOptions = [['value' => '', 'label' => '-- Chọn môn học --']];
    foreach ($subjects as $sub) {
        $subjectSelectOptions[] = [
            'value' => (string)$sub->id,
            'label' => $sub->ten_monhoc . (!empty($sub->ma_monhoc) ? ' (' . $sub->ma_monhoc . ')' : ''),
        ];
    }

    $groupSubOptions = [
        ['value' => '', 'label' => 'Không chọn môn học'],
    ];
    foreach ($subjects as $sub) {
        $groupSubOptions[] = [
            'value' => (string)$sub->id,
            'label' => $sub->ten_monhoc . (!empty($sub->ma_monhoc) ? ' (' . $sub->ma_monhoc . ')' : ''),
        ];
    }

    $groupCategoryOptions = [
        ['value' => '', 'label' => 'Không chọn danh mục'],
    ];
    if (isset($categories)) {
        foreach ($categories as $cat) {
            $groupCategoryOptions[] = [
                'value' => (string)$cat->id,
                'label' => $cat->ten,
            ];
        }
    }

    $createTypeOptions = [
        ['value' => 'CHON_MOT', 'label' => '🔘 Trắc nghiệm 1 đáp án đúng'],
        ['value' => 'AUDIO_TRAC_NGHIEM', 'label' => '🎧 Audio trắc nghiệm'],
        ['value' => 'CHON_NHIEU', 'label' => '☑️ Trắc nghiệm nhiều đáp án đúng'],
        ['value' => 'DUNG_SAI', 'label' => '⚖️ Đúng / Sai'],
        ['value' => 'TL_NGAN', 'label' => '✏️ Tự luận ngắn'],
        ['value' => 'TL_DAI', 'label' => '📝 Tự luận dài'],
        ['value' => 'NOI', 'label' => '🔗 Nối cặp'],
        ['value' => 'DIEN_KHUYET', 'label' => '🔤 Điền khuyết'],
        ['value' => 'GHI_AM', 'label' => '🎙️ Ghi âm'],
    ];

    $difficultySelectOptions = [
        ['value' => 'de', 'label' => '🟢 Dễ'],
        ['value' => 'trung_binh', 'label' => '🟡 Trung bình'],
        ['value' => 'kho', 'label' => '🔴 Khó'],
    ];

    $scopeOptions = [
        ['value' => '', 'label' => 'Tất cả phạm vi'],
        ['value' => 'my', 'label' => '👤 Của tôi'],
        ['value' => 'public', 'label' => '🌐 Dùng chung / Công khai'],
    ];

    $statusSelectOptions = [
        ['value' => 'active', 'label' => 'Công khai (Có thể dùng ngay)'],
        ['value' => 'draft', 'label' => 'Bản nháp (Lưu trữ tạm)'],
    ];

    $modalGroupOptions = [
        ['value' => '', 'label' => '-- Không thuộc bộ câu hỏi nào --'],
    ];
    if (isset($questionGroups)) {
        foreach ($questionGroups as $grp) {
            $modalGroupOptions[] = [
                'value' => (string)$grp->id,
                'label' => $grp->ten_nhom,
            ];
        }
    }
@endphp

<div class="qb-container">
    {{-- Page Header Component --}}
    <x-center.page-header
        title="{{ $isGroupTab ? 'Nhóm câu hỏi' : 'Câu hỏi đơn' }}"
        description="{{ $isGroupTab ? 'Quản lý các bộ đề và nhóm câu hỏi cho các bài tập, bài thi.' : 'Kho dữ liệu câu hỏi kiểm tra, bài tập và khảo sát cho các môn học và lớp giảng dạy.' }}"
        icon="{{ $isGroupTab ? 'fa-object-group' : 'fa-database' }}"
    />

    {{-- Stat Cards Component --}}
    <x-center.stat-cards :items="$statCards" />

    @if(!$isGroupTab)
        {{-- Filter Bar Component (Admin Standard) --}}
        <x-center.filter-bar
            :action="route('center.gv.questionbank')"
            id="qbFilterForm"
            title="Bộ lọc câu hỏi"
            :collapsible="true"
        :defaultCollapsed="false"
        search-name="search"
        search-label="Tìm kiếm"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Nhập từ khóa"
        :reset-url="route('center.gv.questionbank')"
    >
        <x-slot name="fields">
            <input type="hidden" name="tab" value="single">
            <div class="ch-filter-field ch-filter-field--category" style="min-width:220px;flex:1.4 1 260px">
                <x-center.form-select
                    id="qbFilterCat"
                    name="category_id"
                    :options="$catOptions"
                    :selected="(string)($filters['category_id'] ?? '')"
                    placeholder="Tất cả danh mục"
                    label="Danh mục"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--subject" style="min-width:220px;flex:1.4 1 260px">
                <x-center.form-select
                    id="qbFilterSub"
                    name="monhoc_id"
                    :options="$subjectOptions"
                    :selected="(string)($filters['monhoc_id'] ?? '')"
                    placeholder="Tất cả môn học"
                    label="Môn học"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--type" style="min-width:200px;flex:1.25 1 240px">
                <x-center.form-select
                    id="qbFilterLoai"
                    name="loai"
                    :options="$typeOptions"
                    :selected="(string)($filters['loai'] ?? '')"
                    placeholder="Tất cả loại câu hỏi"
                    label="Loại câu hỏi"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--difficulty" style="min-width:150px;flex:0.9 1 170px">
                <x-center.form-select
                    id="qbFilterDoKho"
                    name="do_kho"
                    :options="$difficultyOptions"
                    :selected="(string)($filters['do_kho'] ?? '')"
                    placeholder="Tất cả độ khó"
                    label="Độ khó"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--status" style="min-width:160px;flex:0.95 1 180px">
                <x-center.form-select
                    id="qbFilterStatus"
                    name="trang_thai"
                    :options="$statusOptions"
                    :selected="(string)($filters['trang_thai'] ?? '')"
                    placeholder="Tất cả trạng thái"
                    label="Trạng thái"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--date" style="min-width:145px;flex:0.85 1 160px">
                <label class="center-form-select__label" for="qbFilterFromDate_visible">Từ ngày</label>
                <x-center.form-date
                    id="qbFilterFromDate"
                    name="tu_ngay"
                    :value="$filters['tu_ngay'] ?? ''"
                    label="Từ ngày"
                    title="Từ ngày"
                />
            </div>

            <div class="ch-filter-field ch-filter-field--date" style="min-width:145px;flex:0.85 1 160px">
                <label class="center-form-select__label" for="qbFilterToDate_visible">Đến ngày</label>
                <x-center.form-date
                    id="qbFilterToDate"
                    name="den_ngay"
                    :value="$filters['den_ngay'] ?? ''"
                    label="Đến ngày"
                    title="Đến ngày"
                />
            </div>

            <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">

            @if(!empty($filters['scope']))
                <input type="hidden" name="scope" value="{{ $filters['scope'] }}">
            @endif
            @if(!empty($filters['lop_id']))
                <input type="hidden" name="lop_id" value="{{ $filters['lop_id'] }}">
            @endif
        </x-slot>
    </x-center.filter-bar>

    {{-- Total Record Meta Header & Sort --}}
    <div class="qb-list-meta">
        <div class="count">Tổng số {{ number_format($questions->total()) }} bản ghi</div>
        <div class="ch-sort-box">
            <label for="qbSortSelect" class="ch-sort-label">
                <i class="fa fa-sort-amount-desc"></i> Sắp xếp theo thời gian:
            </label>
            <x-center.form-select
                id="qbSortSelect"
                name="sort"
                :options="$sortSelectOptions"
                :selected="$filters['sort'] ?? 'newest'"
                :show-placeholder="false"
            />
        </div>
    </div>

    {{-- Question Cards List --}}
    @if($questions->isEmpty())
        <x-center.empty-state
            icon="fa-folder-open-o"
            title="Không tìm thấy câu hỏi phù hợp"
            description="Thử thay đổi từ khóa tìm kiếm hoặc điều chỉnh các điều kiện lọc phía trên để hiển thị thêm câu hỏi."
            id="emptyQuestionsState"
            style="display: block;"
        />
        <div style="text-align: center; margin-top: -10px; margin-bottom: 25px;">
            <x-center.form-button :href="route('center.gv.questionbank')" variant="secondary">
                <i class="fa fa-refresh"></i> Xóa tất cả bộ lọc
            </x-center.form-button>
        </div>
    @else
        <div id="qbTableView">
            <div class="qb-table-wrap">
                <table class="qb-table" aria-label="Danh sách câu hỏi">
                    <thead>
                        <tr>
                            <th>Câu hỏi</th>
                            <th>Thông tin</th>
                            <th>Tác giả & thời gian</th>
                            <th class="qb-question-action">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($questions as $q)
                            <tr>
                                <td data-label="Câu hỏi">
                                    <div class="qb-question-heading">
                                        <span class="qb-question-id">#{{ $q->id }}</span>
                                        <div class="qb-text-content" title="{{ strip_tags($q->noi_dung) }}">{!! render_safe_html($q->noi_dung) !!}</div>
                                    </div>
                                    @if(!empty($q->audio_url) || !empty($q->image_url) || !empty($q->video_url) || !empty($q->file_url))
                                        <div class="qb-question-media">
                                            @if(!empty($q->audio_url))<span class="qb-badge qb-media-badge"><i class="fa fa-volume-up"></i> Audio</span>@endif
                                            @if(!empty($q->image_url))<span class="qb-badge qb-media-badge"><i class="fa fa-picture-o"></i> Ảnh</span>@endif
                                            @if(!empty($q->video_url))<span class="qb-badge qb-media-badge"><i class="fa fa-video-camera"></i> Video</span>@endif
                                            @if(!empty($q->file_url) && empty($q->audio_url) && empty($q->image_url) && empty($q->video_url))
                                                <span class="qb-badge qb-media-badge"><i class="fa fa-paperclip"></i> Tệp</span>
                                            @endif
                                        </div>
                                    @endif
                                </td>
                                <td data-label="Thông tin">
                                    @php
                                        $displayStatus = $q->trang_thai === 'deactive' ? 'archived' : $q->trang_thai;
                                        $displayStatus = $displayStatus === 'active' && empty($q->is_public) && empty($q->access_scope) ? 'draft' : $displayStatus;
                                    @endphp
                                    <div class="qb-question-facts">
                                        <span class="qb-badge qb-fact-badge">{{ \App\Constants\CenterQuestionBankConstants::STATUS_LABELS[$displayStatus] ?? ($q->trang_thai === 'active' ? 'Công khai' : 'Bản nháp') }}</span>
                                        <span class="qb-badge qb-fact-badge">{{ $q->loai_label }}</span>
                                        @if($q->do_kho === 'de')
                                            <span class="qb-meta-text" style="background:#dcfce7;color:#15803d"><i class="fa fa-circle" style="font-size:7px"></i> Dễ</span>
                                        @elseif($q->do_kho === 'kho')
                                            <span class="qb-meta-text" style="background:#ffe4e6;color:#be123c"><i class="fa fa-circle" style="font-size:7px"></i> Khó</span>
                                        @elseif($q->do_kho === 'trung_binh' || $q->do_kho_label)
                                            <span class="qb-meta-text" style="background:#fef3c7;color:#b45309"><i class="fa fa-circle" style="font-size:7px"></i> {{ $q->do_kho_label ?: 'Trung bình' }}</span>
                                        @endif
                                    </div>
                                    <div class="qb-question-extra"><strong>Danh mục:</strong> {{ $q->ten_cat_display ?: 'Chưa gán' }}</div>
                                    <div class="qb-question-extra"><strong>Tags:</strong> {{ $q->tag ?: 'Chưa gán' }}</div>
                                    <div class="qb-question-extra"><strong>Số đề sử dụng:</strong> {{ $q->so_de_su_dung ?? 0 }} đề</div>
                                </td>
                                <td data-label="Tác giả & thời gian">
                                    <div class="qb-question-creator">
                                        <span><i class="fa fa-user-circle-o" aria-hidden="true"></i> {{ $q->creator_display ?? ($q->created_by ?? 'admin') }} @if($q->is_owner)<strong>(Tôi)</strong>@endif</span>
                                        @if(!empty($q->created_at_date))
                                            <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $q->created_at_date }} {{ $q->created_at_time }}</span>
                                        @elseif(!empty($q->formatted_date))
                                            <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $q->formatted_date }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="qb-question-action" data-label="Thao tác">
                                    <button type="button" class="qb-btn-action qb-btn-view" onclick='previewTeacherQuestion(@json($q))' title="Xem chi tiết câu hỏi" aria-label="Xem chi tiết câu hỏi #{{ $q->id }}"><i class="fa fa-eye" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Card View (Alternative mode) --}}
        <div class="qb-question-list" id="qbCardView" style="display: none;">
            @foreach($questions as $index => $q)
                @php
                    $itemNumber = ($questions->currentPage() - 1) * $questions->perPage() + $index + 1;
                @endphp
                <div class="qb-question-card {{ $q->is_owner ? 'is-owner-card' : '' }}" id="question-card-{{ $q->id }}">
                    <div class="qb-card-header">
                        <div class="qb-badges-group">
                            <span class="qb-id-badge">#{{ $q->id }}</span>
                            <x-center.badge :tone="$q->loai_tone">{{ $q->loai_label }}</x-center.badge>
                            <x-center.badge :tone="$q->do_kho_tone">{{ $q->do_kho_label }}</x-center.badge>
                            <x-center.badge tone="indigo">
                                <i class="fa fa-book" style="margin-right: 3px;"></i> {{ $q->ten_monhoc ?? 'Chung' }}
                            </x-center.badge>
                            @if(!empty($q->ten_nhom))
                                <x-center.badge tone="purple" title="Bộ câu hỏi: {{ $q->ten_nhom }}">
                                    <i class="fa fa-folder-open-o" style="margin-right: 3px;"></i> <span class="qb-badge-group-name">{{ $q->ten_nhom }}</span>
                                </x-center.badge>
                            @endif
                            @if(!empty($q->chuong))
                                <x-center.badge tone="amber" title="Chương / Bài học: {{ $q->chuong }}">
                                    <i class="fa fa-bookmark-o" style="margin-right: 3px;"></i> {{ $q->chuong }}
                                </x-center.badge>
                            @endif
                            @if(!empty($q->category_name))
                                <x-center.badge tone="teal" title="Chủ đề: {{ $q->category_name }}">
                                    <i class="fa fa-tag" style="margin-right: 3px;"></i> {{ $q->category_name }}
                                </x-center.badge>
                            @endif
                            @if(!empty($q->ten_lop))
                                <x-center.badge tone="sky">
                                    <i class="fa fa-graduation-cap" style="margin-right: 3px;"></i> {{ $q->ten_lop }}
                                </x-center.badge>
                            @endif
                            @if($q->is_owner)
                                <x-center.badge tone="purple">
                                    <i class="fa fa-user-circle" style="margin-right: 3px;"></i> Của tôi
                                </x-center.badge>
                            @endif
                            @if($q->trang_thai === 'draft')
                                <x-center.badge tone="neutral">
                                    <i class="fa fa-pencil" style="margin-right: 3px;"></i> Bản nháp
                                </x-center.badge>
                            @endif
                        </div>

                        <div class="qb-card-actions">
                            <button
                                type="button"
                                class="qb-btn-action qb-btn-action--primary"
                                title="Xem chi tiết câu hỏi"
                                onclick='previewTeacherQuestion(@json($q))'
                            >
                                <i class="fa fa-eye"></i> Chi tiết
                            </button>
                            <button
                                type="button"
                                class="qb-btn-action"
                                title="Sao chép nội dung câu hỏi"
                                onclick="copyQuestionContent({{ $q->id }})"
                            >
                                <i class="fa fa-copy"></i> Sao chép
                            </button>
                        </div>
                    </div>

                    <div class="qb-question-body">
                        <div class="qb-question-text" id="raw-q-content-{{ $q->id }}">
                            {!! render_safe_html($q->noi_dung) !!}
                        </div>

                        {{-- Multi-media files rendering (Audio / Image / Video / File) --}}
                        @if(!empty($q->image_url))
                            <div class="qb-media-box">
                                <img src="{{ $q->image_url }}" alt="Hình ảnh câu hỏi #{{ $q->id }}" class="qb-media-img" onclick="window.open(this.src, '_blank')" title="Bấm để xem ảnh kích thước gốc">
                            </div>
                        @endif

                        @if(!empty($q->audio_url))
                            <div class="qb-media-box">
                                <div class="qb-audio-player">
                                    <span class="qb-audio-title"><i class="fa fa-volume-up text-primary"></i> File âm thanh nghe:</span>
                                    <audio controls preload="none">
                                        <source src="{{ $q->audio_url }}">
                                        Trình duyệt không hỗ trợ trình phát audio.
                                    </audio>
                                </div>
                            </div>
                        @endif

                        @if(!empty($q->video_url))
                            <div class="qb-media-box">
                                <video controls preload="metadata" class="qb-media-video">
                                    <source src="{{ $q->video_url }}">
                                    Trình duyệt không hỗ trợ trình phát video.
                                </video>
                            </div>
                        @endif

                        @if(!empty($q->file_url) && empty($q->audio_url) && empty($q->video_url) && empty($q->image_url))
                            <div class="qb-media-box">
                                <a href="{{ $q->file_url }}" target="_blank" class="qb-btn-action">
                                    <i class="fa fa-paperclip"></i> Tải tệp đính kèm
                                </a>
                            </div>
                        @endif

                        {{-- Answers List (Visible by default) --}}
                        @if($q->has_options)
                            <div class="qb-answers-grid qb-answers-container">
                                @foreach($q->options_list as $opt)
                                    <div class="qb-answer-item {{ $opt['is_correct'] ? 'is-correct' : '' }}">
                                        <span class="qb-answer-key">{{ $opt['key'] }}</span>
                                        @if(!empty($opt['image']))
                                            <div class="qb-opt-image">
                                                <img src="{{ $opt['image'] }}" alt="Ảnh đáp án {{ $opt['key'] }}" title="Bấm để xem ảnh phóng to" onclick="window.open(this.src, '_blank')">
                                            </div>
                                        @endif
                                        <span class="qb-answer-text">{!! render_safe_html($opt['text']) !!}</span>
                                        @if($opt['is_correct'])
                                            <span class="qb-answer-check" title="Đáp án đúng"><i class="fa fa-check"></i> Đúng</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @elseif($q->loai === 'DUNG_SAI')
                            <div class="qb-answers-grid qb-answers-container">
                                <div class="qb-answer-item {{ strtoupper((string)$q->dap_an_dung) === 'A' || strtolower((string)$q->dap_an_dung) === 'dung' ? 'is-correct' : '' }}">
                                    <span class="qb-answer-key">A</span>
                                    <span class="qb-answer-text">Đúng</span>
                                    @if(strtoupper((string)$q->dap_an_dung) === 'A' || strtolower((string)$q->dap_an_dung) === 'dung')
                                        <span class="qb-answer-check"><i class="fa fa-check"></i> Đúng</span>
                                    @endif
                                </div>
                                <div class="qb-answer-item {{ strtoupper((string)$q->dap_an_dung) === 'B' || strtolower((string)$q->dap_an_dung) === 'sai' ? 'is-correct' : '' }}">
                                    <span class="qb-answer-key">B</span>
                                    <span class="qb-answer-text">Sai</span>
                                    @if(strtoupper((string)$q->dap_an_dung) === 'B' || strtolower((string)$q->dap_an_dung) === 'sai')
                                        <span class="qb-answer-check"><i class="fa fa-check"></i> Đúng</span>
                                    @endif
                                </div>
                            </div>
                        @elseif(!empty($q->dap_an_dung))
                            <div class="qb-answers-container" style="margin-top: 10px;">
                                <div class="qb-answer-item is-correct">
                                    <span class="qb-answer-key"><i class="fa fa-check"></i></span>
                                    <span class="qb-answer-text"><strong>Đáp án gợi ý:</strong> {!! render_safe_html($q->dap_an_dung) !!}</span>
                                </div>
                            </div>
                        @endif

                        {{-- Explanation (Visible by default) --}}
                        @if(!empty($q->giai_thich))
                            <div class="qb-explanation qb-explanation-container">
                                <i class="fa fa-lightbulb-o"></i> <strong>Giải thích:</strong> {!! render_safe_html($q->giai_thich) !!}
                            </div>
                        @endif
                    </div>

                    <div class="qb-card-meta">
                        <div class="qb-meta-items">
                            <span><i class="fa fa-user"></i> Người tạo: <strong>{{ $q->created_by ?? 'Hệ thống' }}</strong></span>
                            @if(!empty($q->formatted_date))
                                <span><i class="fa fa-calendar-o"></i> Ngày tạo: {{ $q->formatted_date }}</span>
                            @endif
                        </div>
                        <a href="javascript:void(0)" onclick="toggleSingleAnswer({{ $q->id }}, this)" style="font-weight: 600; color: #2563eb; font-size: 12px; text-decoration: none;">
                            <i class="fa fa-angle-up"></i> <span class="toggle-text">Ẩn đáp án</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Pagination Component --}}
        @if($questions->hasPages())
            <x-center.pagination :paginator="$questions" :query="request()->except('page')" item-label="câu hỏi" />
        @endif
    @endif
    @else
        @if(session('question_group_import_result'))
            @php
                $importResult = session('question_group_import_result');
                $importResultType = empty($importResult['errors']) ? 'success' : 'warning';
            @endphp
            <div style="margin-top: 16px; margin-bottom: 16px;">
                <x-center.alert :type="$importResultType" :dismissible="true">
                    <strong>Import hoàn tất:</strong>
                    {{ $importResult['group_count'] }} nhóm được tạo,
                    {{ $importResult['question_count'] }} câu hỏi con được thêm.
                </x-center.alert>

                @if(!empty($importResult['errors']))
                    <div style="margin-top: 12px; margin-bottom: 16px; background: #fff; border: 1px solid #e2e8f0; border-radius: 14px; overflow: hidden;">
                        <div style="padding:14px 18px; border-bottom: 1px solid #f1f5f9; font-weight: 700; color: #b45309; font-size: 13px;">
                            <i class="fa fa-exclamation-triangle"></i>
                            {{ count($importResult['errors']) }} dòng không được import
                        </div>
                        <div class="qg-scroll-hint" style="padding: 6px 18px;"><i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem đầy đủ nội dung bảng.</div>
                        <x-center.data-table label="Danh sách dòng import lỗi" :min-width="620">
                            <x-slot name="head">
                                <tr>
                                    <th style="width:90px">Dòng</th>
                                    <th>Nguyên nhân</th>
                                </tr>
                            </x-slot>
                            @foreach($importResult['errors'] as $importError)
                                <tr>
                                    <td>{{ $importError['row'] }}</td>
                                    <td>{{ $importError['reason'] }}</td>
                                </tr>
                            @endforeach
                        </x-center.data-table>
                    </div>
                @endif
            </div>
        @endif

        {{-- Question Group Filter Bar --}}
        <x-center.filter-bar
            :action="route('center.gv.questionbank')"
            id="qgFilterForm"
            title="Bộ lọc nhóm câu hỏi"
            :collapsible="true"
            :defaultCollapsed="false"
            search-name="search"
            search-label="Tìm kiếm"
            :search-value="$filters['search'] ?? ''"
            search-placeholder="Tìm tên nhóm, tiêu đề, mô tả..."
            :reset-url="route('center.gv.questionbank', ['tab' => 'group'])"
        >
            <x-slot name="fields">
                <input type="hidden" name="tab" value="group">
                <div class="ch-filter-field" style="min-width:180px;flex:1">
                    <x-center.form-select
                        id="qgFilterSub"
                        name="monhoc_id"
                        :options="$subjectOptions"
                        :selected="(string)($filters['monhoc_id'] ?? '')"
                        placeholder="Tất cả môn học"
                        label="Môn học"
                    />
                </div>
                <div class="ch-filter-field" style="min-width:150px;flex:1">
                    <x-center.form-select
                        id="qgFilterQuestionCount"
                        name="question_count"
                        :options="[
                            ['value' => '', 'label' => 'Tất cả số câu'],
                            ['value' => 'empty', 'label' => 'Chưa có câu hỏi'],
                            ['value' => '1-5', 'label' => '1–5 câu'],
                            ['value' => '6-10', 'label' => '6–10 câu'],
                            ['value' => '11+', 'label' => 'Trên 10 câu'],
                        ]"
                        :selected="(string)($filters['question_count'] ?? '')"
                        placeholder="Tất cả số câu"
                        label="Số câu con"
                    />
                </div>
                <div class="ch-filter-field" style="min-width:150px;flex:1">
                    <label class="center-form-select__label" for="qgFilterFromDate_visible">Từ ngày</label>
                    <x-center.form-date
                        id="qgFilterFromDate"
                        name="tu_ngay"
                        :value="$filters['tu_ngay'] ?? ''"
                        label="Từ ngày"
                        title="Từ ngày"
                    />
                </div>
                <div class="ch-filter-field" style="min-width:150px;flex:1">
                    <label class="center-form-select__label" for="qgFilterToDate_visible">Đến ngày</label>
                    <x-center.form-date
                        id="qgFilterToDate"
                        name="den_ngay"
                        :value="$filters['den_ngay'] ?? ''"
                        label="Đến ngày"
                        title="Đến ngày"
                    />
                </div>
                <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">
            </x-slot>
        </x-center.filter-bar>

        {{-- Total Record Meta Header & Sort --}}
        <div class="qb-list-meta" style="margin-top: 20px;">
            <div class="count">Tổng số {{ number_format($groups->total()) }} bản ghi</div>
            <div class="ch-sort-box">
                <label for="qgSortSelect" class="ch-sort-label">
                    <i class="fa fa-sort-amount-desc"></i> Sắp xếp theo thời gian:
                </label>
                <x-center.form-select
                    id="qgSortSelect"
                    name="sort"
                    :options="$sortSelectOptions"
                    :selected="$filters['sort'] ?? 'newest'"
                    :show-placeholder="false"
                />
            </div>
        </div>

        {{-- Question Group Table / List --}}
        @if($groups->isEmpty())
            <div style="text-align:center;padding:50px 20px;color:#94a3b8;background:#fff;border-radius:20px;border:1px solid #e2e8f0;box-shadow:0 10px 30px rgba(0,0,0,.03);margin-top:20px;">
                <i class="fa fa-object-group" style="font-size:48px;display:block;margin-bottom:14px;color:rgba(30, 58, 138, 0.25);"></i>
                <div style="font-size:15px;font-weight:700;color:#1e293b;margin-bottom:6px;">Không tìm thấy nhóm câu hỏi nào</div>
                <div style="font-size:12.5px;color:#64748b;margin-bottom:16px;">Thử thay đổi bộ lọc tìm kiếm để hiển thị các nhóm câu hỏi.</div>
                @if(request()->anyFilled(['search', 'q', 'monhoc_id', 'question_count', 'tu_ngay', 'den_ngay', 'sort']))
                    <a href="{{ route('center.gv.questionbank', ['tab' => 'group']) }}" class="btn btn-default" style="border-radius:10px;font-weight:600;font-size:13px;border:1px solid #cbd5e1;padding:8px 16px;">
                        <i class="fa fa-times" style="margin-right:4px;"></i> Xóa bộ lọc
                    </a>
                @endif
            </div>
        @else
            <div class="qb-table-wrap" id="qgTableView" style="margin-top: 16px;">
                <table class="qb-table" aria-label="Danh sách nhóm câu hỏi">
                    <thead>
                        <tr>
                            <th>Nhóm câu hỏi</th>
                            <th>Thông tin</th>
                            <th>Người tạo</th>
                            <th class="qg-group-action">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($groups as $index => $g)
                            @php
                                $itemNum = ($groups->currentPage() - 1) * $groups->perPage() + $index + 1;
                                $displayTitle = trim((string)($g->ten_nhom ?? '')) ?: trim((string)($g->preview_description ?? ''));
                                $hasMore = mb_strlen($displayTitle) > 120;
                            @endphp
                            <tr>
                                <td data-label="Nhóm câu hỏi">
                                    <div class="qg-group-heading">
                                        <span class="qg-group-number">#{{ $itemNum }}</span>
                                        <div class="qg-group-main">
                                            <a href="javascript:void(0)" class="qg-group-title" onclick="previewGroup({{ $g->id }})"><span class="qg-description-preview">{{ $hasMore ? mb_substr($displayTitle, 0, 120) : $displayTitle }}</span>@if($hasMore)<span class="qg-description-full" hidden>{{ $displayTitle }}</span>@endif</a>@if($hasMore)<button type="button" class="qg-description-toggle" aria-expanded="false" aria-label="Xem toàn bộ tiêu đề nhóm {{ $g->ten_nhom }}">…</button>@endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Thông tin">
                                    <div class="qg-group-info">
                                        <span><strong>Môn học:</strong> {{ $g->ten_monhoc ?: 'Chung' }}</span>
                                        <span><strong>Số câu con:</strong> {{ $g->children_count }} câu</span>
                                        @if(!empty($g->file_dinh_kem))
                                            <a href="{{ $g->media_url }}" target="_blank" rel="noopener noreferrer"><i class="fa fa-paperclip" aria-hidden="true"></i> Xem tệp đính kèm</a>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Người tạo">
                                    <div class="qg-group-creator">
                                        <span><i class="fa fa-user-circle-o" aria-hidden="true"></i> {{ $g->created_by ?? 'Hệ thống' }} @if($g->is_owner)<strong>(Tôi)</strong>@endif</span>
                                        <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $g->created_at_display }}</span>
                                    </div>
                                </td>
                                <td class="qg-group-action" data-label="Thao tác">
                                    <button type="button" class="qb-btn-action qb-btn-view" onclick="previewGroup({{ $g->id }})" title="Xem chi tiết nhóm câu hỏi" aria-label="Xem chi tiết nhóm câu hỏi {{ $g->ten_nhom }}"><i class="fa fa-eye" aria-hidden="true"></i></button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($groups->hasPages())
                <x-center.pagination :paginator="$groups" :query="request()->except('page')" item-label="bộ đề nhóm" />
            @endif
        @endif
    @endif
</div>


{{-- ============================================================== --}}
{{-- MODAL: CHI TIẾT CÂU HỎI (CHUẨN COMPONENT)                     --}}
{{-- ============================================================== --}}
<x-center.form-modal
    id="modalQuestionDetail"
    title="Chi tiết câu hỏi"
    description="Xem thông tin chi tiết và đáp án câu hỏi."
    icon="fa-question-circle"
    size="wide"
    on-close="closeQuestionDetailModal"
>
    <div class="center-form-modal-body" style="padding: 20px;">
        <div id="detailLoading" style="text-align: center; padding: 36px 20px; color: #64748b;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color: #2563eb;"></i>
            <p style="margin-top: 10px; font-size: 13.5px; font-weight: 500;">Đang tải thông tin câu hỏi...</p>
        </div>
        <div id="detailContent" style="display: none;">
            {{-- Badges meta header --}}
            <div id="detailMetaBadges" style="display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 14px;"></div>

            {{-- Question content --}}
            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 16px;">
                <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px; display: block;">Nội dung câu hỏi</label>
                <div id="detailQuestionText" style="font-size: 14.5px; color: #0f172a; line-height: 1.6; font-weight: 500;"></div>
            </div>

            {{-- Media preview if available --}}
            <div id="detailMediaBox" style="display: none; margin-bottom: 16px; padding: 14px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;">
                <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;"><i class="fa fa-paperclip"></i> Tệp đính kèm</label>
                <div id="detailMediaContent"></div>
            </div>

            {{-- Answers container --}}
            <div id="detailAnswersBox" style="margin-bottom: 16px;">
                <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">Đáp án & Phương án</label>
                <div id="detailAnswersContent"></div>
            </div>

            {{-- Explanation --}}
            <div id="detailExplanationBox" style="display: none; margin-bottom: 16px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 12px; padding: 14px;">
                <label style="font-size: 11px; font-weight: 700; color: #1d4ed8; text-transform: uppercase; margin-bottom: 6px; display: block;"><i class="fa fa-lightbulb-o"></i> Giải thích đáp án</label>
                <div id="detailExplanationText" style="font-size: 13.5px; color: #1e3a8a; line-height: 1.6;"></div>
            </div>

            {{-- Creation meta footer --}}
            <div style="border-top: 1px dashed #e2e8f0; padding-top: 12px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <span id="detailAuthor"></span>
                <span id="detailDates"></span>
            </div>
        </div>
    </div>
    <div class="center-form-modal-foot">
        <x-center.form-button variant="secondary" onclick="closeQuestionDetailModal()">Đóng</x-center.form-button>
    </div>
</x-center.form-modal>

{{-- ============================================================== --}}
{{-- MODAL: CHI TIẾT NHÓM CÂU HỎI (CHUẨN COMPONENT)                --}}
{{-- ============================================================== --}}
<x-center.form-modal
    id="modalGroupDetail"
    title="Chi tiết nhóm câu hỏi"
    description="Xem nội dung chi tiết bài đọc, tệp đính kèm và danh sách câu hỏi con trong nhóm."
    icon="fa-object-group"
    size="wide"
    on-close="closeGroupDetailModal"
>
    <div class="center-form-modal-body" style="padding: 20px; max-height: calc(85vh - 120px); overflow-y: auto;">
        <div id="groupDetailLoading" style="text-align: center; padding: 36px 20px; color: #64748b;">
            <i class="fa fa-spinner fa-spin fa-2x" style="color: var(--primary-color, #1E3A8A);"></i>
            <p style="margin-top: 10px; font-size: 13.5px; font-weight: 500;">Đang tải thông tin nhóm câu hỏi...</p>
        </div>
        <div id="groupDetailContent" style="display: none;">
            {{-- Header title & meta badges --}}
            <div style="margin-bottom: 16px;">
                <h4 id="groupDetailTitle" style="font-size: 17px; font-weight: 800; color: #0f172a; margin: 0 0 8px 0; line-height: 1.4;"></h4>
                <div id="groupDetailMetaBadges" style="display: flex; gap: 6px; flex-wrap: wrap;"></div>
            </div>

            {{-- Group passage / text if any --}}
            <div id="groupDetailPassageCard" style="display: none; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 16px; margin-bottom: 16px;">
                <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 6px; display: block;">
                    <i class="fa fa-file-text-o"></i> Tiêu đề / Bài đọc ngữ cảnh
                </label>
                <div id="groupDetailPassageText" style="font-size: 14px; color: #0f172a; line-height: 1.6; font-weight: 500;"></div>
            </div>

            {{-- Media card if any --}}
            <div id="groupDetailMediaCard" style="display: none; background: #ffffff; border: 1.5px solid #e2e8f0; border-radius: 12px; padding: 14px; margin-bottom: 16px;">
                <label style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase; margin-bottom: 8px; display: block;">
                    <i class="fa fa-paperclip"></i> Tệp đính kèm nhóm
                </label>
                <div id="groupDetailMediaContainer"></div>
            </div>

            {{-- Child questions section --}}
            <div style="margin-bottom: 16px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                    <label style="font-size: 12px; font-weight: 700; color: #334155; text-transform: uppercase; margin: 0;">
                        <i class="fa fa-list-ol"></i> Danh sách câu hỏi con (<span id="groupDetailChildCount">0</span>)
                    </label>
                </div>
                <div id="groupDetailQuestionsList" style="display: flex; flex-direction: column; gap: 12px;"></div>
            </div>

            {{-- Footer creation meta --}}
            <div style="border-top: 1px dashed #e2e8f0; padding-top: 12px; font-size: 12px; color: #64748b; display: flex; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                <span id="groupDetailAuthor"></span>
                <span id="groupDetailDates"></span>
            </div>
        </div>
    </div>
    <div class="center-form-modal-foot" style="display: flex; justify-content: flex-end; align-items: center; padding: 14px 20px; border-top: 1px solid #eef2f7; background: #fbfdff;">
        <button type="button" class="btn btn-default" onclick="closeGroupDetailModal()" style="border-radius: 10px; font-weight: 600; padding: 8px 18px;">
            Đóng
        </button>
    </div>
</x-center.form-modal>






{{-- Toast Notification --}}
<div id="qbToast" class="qb-toast" role="status" aria-live="polite" style="display: none;">
    <i id="qbToastIcon" class="fa fa-check-circle"></i>
    <span id="qbToastMsg"></span>
</div>

@endsection

@section("scripts")
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script>
let _toastTimer = null;
const TEACHER_ANSWER_LETTERS = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];
const quickCategoryRoute = @json(route('center.gv.category.quick_create'));

function openSingleImportModal() {
    if (typeof window.openModal === 'function') {
        window.openModal('m-importModal');
    } else {
        openTeacherModal('m-importModal');
    }
}

function closeSingleImportModal() {
    if (typeof window.closeModal === 'function') {
        window.closeModal('m-importModal');
    } else {
        closeTeacherModal('m-importModal');
    }
}

function openGroupImportModal() {
    const el = document.getElementById('impOverlay');
    if (el) el.style.display = 'flex';
}

function closeGroupImportModal() {
    const el = document.getElementById('impOverlay');
    if (el) el.style.display = 'none';
}

function openAddModal() {
    const form = document.getElementById('questionForm');
    if (!form) return;

    resetModalData();
    const modalTitle = document.getElementById('modalTitle');
    if (modalTitle) {
        modalTitle.innerHTML = '<i class="fa fa-plus"></i> Thêm câu hỏi mới';
    }
    const storePath = (typeof QUESTION_BANK_FORM !== 'undefined' && QUESTION_BANK_FORM && QUESTION_BANK_FORM.store_path)
        ? QUESTION_BANK_FORM.store_path
        : @json(route('center.gv.questionbank.store'));
    form.action = storePath;
    const bankOnly = document.getElementById('bankOnlyFields');
    if (bankOnly) {
        bankOnly.style.display = 'block';
    }
    const saveAndContinueBtn = document.getElementById('btnSaveAndContinue');
    if (saveAndContinueBtn) {
        saveAndContinueBtn.style.display = '';
    }
    if (typeof resetQuestionBankMetaFields === 'function') {
        resetQuestionBankMetaFields();
    }
    window.openModal('m-addModal');
}

function parseChoiceOptions(question) {
    if (Array.isArray(question.options) && question.options.length) {
        return question.options.map((option, index) => ({
            text: option.text || option.content || '',
            image: option.image || '',
            is_correct: !!option.is_correct,
            label: option.label || TEACHER_ANSWER_LETTERS[index] || String(index + 1),
        }));
    }

    if (question.options_json) {
        try {
            const parsed = typeof question.options_json === 'string'
                ? JSON.parse(question.options_json)
                : question.options_json;

            if (Array.isArray(parsed)) {
                return parsed.map((option, index) => ({
                    text: option.text || option.content || '',
                    image: option.image || '',
                    is_correct: !!option.is_correct,
                    label: option.label || TEACHER_ANSWER_LETTERS[index] || String(index + 1),
                }));
            }

            if (Array.isArray(parsed.options)) {
                return parsed.options.map((option, index) => ({
                    text: option.text || option.content || '',
                    image: option.image || '',
                    is_correct: !!option.is_correct,
                    label: option.label || TEACHER_ANSWER_LETTERS[index] || String(index + 1),
                }));
            }
        } catch (error) {
        }
    }

    if (Array.isArray(question.options_list) && question.options_list.length) {
        return question.options_list.map((option, index) => ({
            text: option.text || '',
            image: option.image || '',
            is_correct: !!option.is_correct,
            label: option.label || TEACHER_ANSWER_LETTERS[index] || String(index + 1),
        }));
    }

    const correctStr = String(question.dap_an_dung || '').toUpperCase();

    return [question.dap_an_a, question.dap_an_b, question.dap_an_c, question.dap_an_d]
        .filter((value) => value)
        .map((value, index) => ({
            text: value,
            is_correct: correctStr.indexOf(TEACHER_ANSWER_LETTERS[index]) !== -1,
            label: TEACHER_ANSWER_LETTERS[index],
        }));
}

function normalizeEditorChildType(child) {
    const childType = String(child.loai || child.type || 'CHON_MOT').toUpperCase();

    if (['MULTIPLE', 'CHON_NHIEU'].includes(childType)) {
        return 'CHON_NHIEU';
    }

    if (['DUNG_SAI', 'TRUE_FALSE'].includes(childType)) {
        return 'DUNG_SAI';
    }

    return ['SINGLE', 'CHON_MOT'].includes(childType) ? 'CHON_MOT' : childType;
}

function mapNestedChildForEditor(child, index, prefix) {
    return {
        id: child.id || (prefix + '-' + index),
        noi_dung: child.noi_dung || child.content || '',
        loai: normalizeEditorChildType(child),
        options: parseChoiceOptions(child).map((option) => ({
            text: option.text || '',
            is_correct: !!option.is_correct,
        })),
        giai_thich: child.giai_thich || child.explanation || '',
    };
}

function showQbToast(message, type = 'success') {
    const toast = document.getElementById('qbToast');
    const msgEl = document.getElementById('qbToastMsg');
    const iconEl = document.getElementById('qbToastIcon');
    if (!toast || !msgEl) return;

    if (_toastTimer) clearTimeout(_toastTimer);

    msgEl.textContent = message;
    toast.className = 'qb-toast is-visible' + (type === 'error' ? ' is-error' : ' is-success');
    if (iconEl) {
        iconEl.className = type === 'error' ? 'fa fa-exclamation-circle' : 'fa fa-check-circle';
    }
    toast.style.display = 'inline-flex';

    _toastTimer = setTimeout(function() {
        toast.classList.remove('is-visible');
        setTimeout(function() {
            if (!toast.classList.contains('is-visible')) {
                toast.style.display = 'none';
            }
        }, 250);
    }, 3200);
}

function openTeacherModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('show');
    modal.style.setProperty('display', 'flex', 'important');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    document.documentElement.style.overflow = 'hidden';
}

function closeTeacherModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('show');
    modal.style.setProperty('display', 'none', 'important');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    document.documentElement.style.overflow = '';
}

function closeEditQuestionModal() {
    closeTeacherModal('modalEditQuestion');
}

function closeQuestionDetailModal() {
    closeTeacherModal('modalQuestionDetail');
}

function confirmDeleteQuestion(id) {
    if (window.centerConfirmModal) {
        window.centerConfirmModal('deleteQuestionConfirmModal', {
            message: 'Bạn có chắc chắn muốn xóa câu hỏi #' + id + ' khỏi ngân hàng câu hỏi?'
        }).then(function (confirmed) {
            if (confirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/gv/center/ngan-hang-cauhoi/' + id + '/xoa';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            }
        });
        return;
    }
}

function closeDeleteQuestionModal() {
    closeTeacherModal('deleteQuestionConfirmModal');
}

function getQuestionId(param) {
    if (typeof param === 'object' && param !== null) {
        return param.id;
    }
    return Number(param);
}

function handleTypeChange(mode) {
    const loaiEl = document.getElementById(mode + '_loai');
    if (!loaiEl) return;
    const val = loaiEl.value;

    const choicesSec = document.getElementById(mode + 'ChoicesSection');
    const tfSec = document.getElementById(mode + 'TrueFalseSection');
    const matchSec = document.getElementById(mode + 'MatchingSection');
    const fillSec = document.getElementById(mode + 'FillBlankSection');
    const essaySec = document.getElementById(mode + 'EssaySection');
    const choiceHint = document.getElementById(mode + 'ChoiceHint');

    if (choicesSec) choicesSec.style.display = 'none';
    if (tfSec) tfSec.style.display = 'none';
    if (matchSec) matchSec.style.display = 'none';
    if (fillSec) fillSec.style.display = 'none';
    if (essaySec) essaySec.style.display = 'none';

    if (val === 'CHON_MOT' || val === 'CHON_NHIEU' || val === 'AUDIO_TRAC_NGHIEM') {
        if (choicesSec) choicesSec.style.display = 'block';
        if (choiceHint) {
            choiceHint.textContent = (val === 'CHON_NHIEU')
                ? '(Có thể chọn nhiều đáp án đúng)'
                : '(Chọn 1 đáp án đúng)';
        }
        updateChoiceInputTypes(mode, val === 'CHON_NHIEU');
    } else if (val === 'DUNG_SAI') {
        if (tfSec) tfSec.style.display = 'block';
    } else if (val === 'NOI') {
        if (matchSec) {
            matchSec.style.display = 'block';
            const container = document.getElementById(mode + 'PairsContainer');
            if (container && container.children.length === 0) {
                addMatchPair(mode);
                addMatchPair(mode);
            }
        }
    } else if (val === 'DIEN_KHUYET' || val === 'KEO_THA') {
        if (fillSec) fillSec.style.display = 'block';
    } else {
        if (essaySec) essaySec.style.display = 'block';
    }
}

function updateChoiceInputTypes(mode, isMultiple) {
    const container = document.getElementById(mode + 'AnswersContainer');
    if (!container) return;
    const inputs = container.querySelectorAll('.qb-choice-selector');
    inputs.forEach(function(inp) {
        inp.type = isMultiple ? 'checkbox' : 'radio';
        inp.name = isMultiple ? 'answers_correct[]' : 'dap_an_dung';
    });
}

function addAnswerChoice(mode, textVal = '', isCorrect = false) {
    const container = document.getElementById(mode + 'AnswersContainer');
    if (!container) return;

    const count = container.children.length;
    if (count >= TEACHER_ANSWER_LETTERS.length) {
        showQbToast('Số phương án tối đa là ' + TEACHER_ANSWER_LETTERS.length, 'error');
        return;
    }

    const letter = TEACHER_ANSWER_LETTERS[count];
    const isMultiple = document.getElementById(mode + '_loai')?.value === 'CHON_NHIEU';

    const div = document.createElement('div');
    div.className = 'qb-choice-item' + (isCorrect ? ' is-correct' : '');
    div.dataset.index = count;

    div.innerHTML = `
        <input type="${isMultiple ? 'checkbox' : 'radio'}"
               name="${isMultiple ? 'answers_correct[]' : 'dap_an_dung'}"
               value="${letter}"
               class="qb-choice-selector qb-choice-radio"
               ${isCorrect ? 'checked' : ''}
               onchange="onChoiceSelectChange('${mode}')">
        <span class="qb-choice-key">${letter}</span>
        <input type="text"
               name="answers_text[]"
               value="${escapeHtml(textVal)}"
               placeholder="Nhập nội dung phương án ${letter}..."
               class="qb-choice-input"
               required>
        <button type="button" class="qb-choice-del" onclick="removeAnswerChoice(this, '${mode}')" title="Xóa phương án">&times;</button>
    `;

    container.appendChild(div);
    updateChoiceBadge(mode);
}

function removeAnswerChoice(btn, mode) {
    const container = document.getElementById(mode + 'AnswersContainer');
    if (!container) return;

    if (container.children.length <= 2) {
        showQbToast('Câu hỏi trắc nghiệm cần ít nhất 2 phương án.', 'error');
        return;
    }

    const row = btn.closest('.qb-choice-item');
    if (row) row.remove();

    reindexChoices(mode);
}

function reindexChoices(mode) {
    const container = document.getElementById(mode + 'AnswersContainer');
    if (!container) return;

    const rows = container.querySelectorAll('.qb-choice-item');
    rows.forEach(function(row, idx) {
        const letter = TEACHER_ANSWER_LETTERS[idx] || String(idx + 1);
        row.dataset.index = idx;
        const keyEl = row.querySelector('.qb-choice-key');
        if (keyEl) keyEl.textContent = letter;

        const selector = row.querySelector('.qb-choice-selector');
        if (selector) selector.value = letter;

        const input = row.querySelector('.qb-choice-input');
        if (input) input.placeholder = 'Nhập nội dung phương án ' + letter + '...';
    });

    onChoiceSelectChange(mode);
    updateChoiceBadge(mode);
}

function onChoiceSelectChange(mode) {
    const container = document.getElementById(mode + 'AnswersContainer');
    if (!container) return;

    const rows = container.querySelectorAll('.qb-choice-item');
    rows.forEach(function(row) {
        const sel = row.querySelector('.qb-choice-selector');
        if (sel && sel.checked) {
            row.classList.add('is-correct');
        } else {
            row.classList.remove('is-correct');
        }
    });
}

function updateChoiceBadge(mode) {
    const container = document.getElementById(mode + 'AnswersContainer');
    const badge = document.getElementById(mode + 'ChoiceCountBadge');
    if (container && badge) {
        badge.textContent = container.children.length + ' phương án';
    }
}

function updateTfChoice(mode) {
    const radios = document.querySelectorAll('input[name="' + mode + '_tf_choice"]');
    radios.forEach(function(r) {
        const item = r.closest('.qb-choice-item');
        if (item) {
            if (r.checked) {
                item.classList.add('is-correct');
            } else {
                item.classList.remove('is-correct');
            }
        }
    });
}

function addMatchPair(mode, leftVal = '', rightVal = '') {
    const container = document.getElementById(mode + 'PairsContainer');
    if (!container) return;

    const count = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'qc-match-row';
    div.style.marginBottom = '8px';
    div.innerHTML = `
        <span style="font-weight: 700; color: #64748b; font-size: 12px; width: 22px;">#${count}</span>
        <input type="text" name="match_left[]" value="${escapeHtml(leftVal)}" placeholder="Vế trái (câu hỏi / thuật ngữ)" class="qb-form-control" required style="flex:1;">
        <span style="color: #94a3b8; font-weight: 700;">&rarr;</span>
        <input type="text" name="match_right[]" value="${escapeHtml(rightVal)}" placeholder="Vế phải (đáp án tương ứng)" class="qb-form-control" required style="flex:1;">
        <button type="button" class="qc-match-row remove-match" onclick="removeMatchPair(this, '${mode}')" style="border:none;background:transparent;cursor:pointer;" title="Xóa cặp nối">&times;</button>
    `;
    container.appendChild(div);
}

function removeMatchPair(btn, mode) {
    const container = document.getElementById(mode + 'PairsContainer');
    if (!container) return;
    if (container.children.length <= 1) {
        showQbToast('Cần ít nhất 1 cặp nối.', 'error');
        return;
    }
    const row = btn.closest('.qc-match-row');
    if (row) row.remove();

    const rows = container.querySelectorAll('.qc-match-row');
    rows.forEach(function(r, idx) {
        const span = r.querySelector('span');
        if (span) span.textContent = '#' + (idx + 1);
    });
}

function insertWrapTag(inputId, tag) {
    const el = document.getElementById(inputId);
    if (!el) return;

    const start = el.selectionStart;
    const end = el.selectionEnd;
    const selText = el.value.substring(start, end);
    const openTag = '<' + tag + '>';
    const closeTag = '</' + tag + '>';

    let replaceText = selText ? (openTag + selText + closeTag) : (openTag + closeTag);
    el.focus();
    el.setRangeText(replaceText, start, end, 'end');
}


async function editQ(param) {
    const id = getQuestionId(param);
    if (!id) return;

    const form = document.getElementById('questionForm');
    if (!form) return;

    resetModalData();
    window._currentQ = (typeof param === 'object' && param !== null) ? param : { id: id };
    const modalTitle = document.getElementById('modalTitle');
    if (modalTitle) {
        modalTitle.innerHTML = '<i class="fa fa-pencil"></i> Cập nhật câu hỏi #' + id;
    }

    const updatePrefix = (typeof QUESTION_BANK_FORM !== 'undefined' && QUESTION_BANK_FORM && QUESTION_BANK_FORM.update_path_prefix)
        ? QUESTION_BANK_FORM.update_path_prefix
        : '/gv/center/ngan-hang-cauhoi/';
    const updateSuffix = (typeof QUESTION_BANK_FORM !== 'undefined' && QUESTION_BANK_FORM && QUESTION_BANK_FORM.update_path_suffix)
        ? QUESTION_BANK_FORM.update_path_suffix
        : '/sua';
    form.action = updatePrefix + id + updateSuffix;

    const bankOnly = document.getElementById('bankOnlyFields');
    if (bankOnly) {
        bankOnly.style.display = 'block';
    }
    const saveAndContinueBtn = document.getElementById('btnSaveAndContinue');
    if (saveAndContinueBtn) {
        saveAndContinueBtn.style.display = 'none';
    }

    try {
        const data = await fetchQuestionDetailsPayload(window._currentQ);
        const question = data.question || data.data || window._currentQ;
        const children = Array.isArray(data.children) ? data.children : [];

        setQuestionContentValue(question.noi_dung || '');
        setQuestionFieldValue('fGiaiThich', question.giai_thich || '');
        setQuestionFieldValue('fDapAnDung', question.dap_an_dung || '');

        let finalType = question.loai || 'CHON_MOT';
        const typeMap = { 'single': 'CHON_MOT', 'multiple': 'CHON_NHIEU', 'matching': 'NOI', 'short_answer': 'TL_NGAN', 'long_answer': 'TL_DAI', 'MULTIPLE_CHOICE': 'CHON_MOT', 'multiple_choice': 'CHON_MOT' };
        if (typeMap[finalType]) finalType = typeMap[finalType];

        const loaiEl = document.getElementById('fLoai');
        if (loaiEl) {
            let optionExists = Array.from(loaiEl.options).some(opt => opt.value === finalType);
            if (!optionExists) {
                if (String(finalType).toUpperCase().includes('MULTIPLE') || String(finalType).toUpperCase().includes('CHOICE')) {
                    finalType = 'CHON_MOT';
                } else if (String(finalType).toUpperCase() === 'TRUE_FALSE') {
                    finalType = 'DUNG_SAI';
                } else {
                    finalType = 'CHON_MOT';
                }
            }
            loaiEl.value = finalType;
        }
        question.loai = finalType;

        const setVal = (fid, val) => {
            const el = document.getElementById(fid);
            if (el) {
                el.value = (val !== null && val !== undefined) ? val : '';
                el.dispatchEvent(new Event('change', { bubbles: true }));
                if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
                    window.CenterFormSelect.sync(el);
                }
            }
        };
        setVal('fDoKho', question.do_kho);
        setVal('fMonhoc', question.monhoc_id);
        setVal('fCat', question.category_id);
        setVal('fTag', question.tag);
        setVal('fParentId', question.parent_id);

        if (typeof setQuestionBankStatus === 'function') {
            const status = question.trang_thai === 'active' && question.is_public == 0
                ? 'draft'
                : (question.trang_thai || 'active');
            setQuestionBankStatus(status);
        }

        const descriptionField = document.getElementById('fMoTa');
        if (descriptionField) {
            descriptionField.value = question.mo_ta || '';
        }

        const mediaUrl = question.media_url || question.media_file || question.file_dinh_kem || '';
        if (typeof updateQuestionAttachmentPreview === 'function') {
            updateQuestionAttachmentPreview(mediaUrl);
        }

        _options = [];
        _pairs = [];
        _audioChildren = [];
        _passageChildren = [];

        if (['CHON_MOT', 'CHON_NHIEU', 'DUNG_SAI', 'AUDIO_CHON_TRANH'].includes(question.loai)) {
            _options = parseChoiceOptions(question).map((option) => ({
                text: option.text || '',
                image: option.image || '',
                is_correct: !!option.is_correct,
            }));

            if (question.loai === 'AUDIO_CHON_TRANH') {
                const opts = typeof question.options_json === 'string'
                    ? (JSON.parse(question.options_json || '{}') || {})
                    : (question.options_json || {});

                if (opts.audio) {
                    if (typeof updateAudioPreview === 'function') updateAudioPreview(opts.audio);
                    if (opts.audio_source === 'online') {
                        const r = document.querySelector('input[name="audio_source"][value="online"]'); if (r) r.checked = true;
                        setVal('fAudioUrl', opts.audio);
                    } else if (opts.audio_source === 'library') {
                        const r = document.querySelector('input[name="audio_source"][value="library"]'); if (r) r.checked = true;
                        setVal('fAudioBaigiang', opts.baigiang_id);
                    } else {
                        const r = document.querySelector('input[name="audio_source"][value="upload"]'); if (r) r.checked = true;
                    }
                    if (typeof toggleAudioSource === 'function') toggleAudioSource();
                }
            }
        } else if (question.loai === 'NOI') {
            try {
                _pairs = typeof question.pairs_json === 'string'
                    ? JSON.parse(question.pairs_json)
                    : (question.pairs_json || (typeof question.options_json === 'string' ? JSON.parse(question.options_json) : (question.pairs || [])));
            } catch (error) {
                _pairs = [];
            }
        } else {
            try {
                const opts = typeof question.options_json === 'string'
                    ? (JSON.parse(question.options_json || '{}') || {})
                    : (question.options_json || {});

                if (question.loai === 'TAI_FILE') setVal('fAllowedExt', opts.allowed_extensions || '.doc, .docx, .pdf');
                if (question.loai === 'GHI_AM') {
                    setVal('fMaxDuration', opts.max_duration || 300);
                    if (opts.sample_audio) {
                        if (typeof updateSampleAudioPreview === 'function') updateSampleAudioPreview(opts.sample_audio);
                        if (opts.sample_audio_source === 'online') {
                            const r = document.querySelector('input[name="sample_audio_source"][value="online"]'); if (r) r.checked = true;
                            setVal('fSampleAudioUrl', opts.sample_audio);
                        } else if (opts.sample_audio_source === 'library') {
                            const r = document.querySelector('input[name="sample_audio_source"][value="library"]'); if (r) r.checked = true;
                            setVal('fSampleAudioBaigiang', opts.sample_baigiang_id);
                        } else {
                            const r = document.querySelector('input[name="sample_audio_source"][value="upload"]'); if (r) r.checked = true;
                        }
                        if (typeof toggleSampleAudioSource === 'function') toggleSampleAudioSource();
                    }
                }
                if (question.loai === 'KEO_THA') setVal('fDistractors', opts.extra_distractors || '');
                if (question.loai === 'AUDIO_TRAC_NGHIEM') {
                    _audioChildren = children.map((child, index) => mapNestedChildForEditor(child, index, 'audio-child'));
                    if (opts.image) {
                        setVal('fAudioImageExisting', opts.image);
                        if (typeof updateAudioImagePreview === 'function') updateAudioImagePreview(opts.image);
                    }
                    if (opts.audio) {
                        if (typeof updateAudioPreview === 'function') updateAudioPreview(opts.audio);
                        if (opts.audio_source === 'online') {
                            const r = document.querySelector('input[name="audio_source"][value="online"]'); if (r) r.checked = true;
                            setVal('fAudioUrl', opts.audio);
                        } else if (opts.audio_source === 'library') {
                            const r = document.querySelector('input[name="audio_source"][value="library"]'); if (r) r.checked = true;
                            setVal('fAudioBaigiang', opts.baigiang_id);
                        } else {
                            const r = document.querySelector('input[name="audio_source"][value="upload"]'); if (r) r.checked = true;
                        }
                        if (typeof toggleAudioSource === 'function') toggleAudioSource();
                    }
                }
                if (question.loai === 'DOC_DOAN_TRAC_NGHIEM') {
                    _passageChildren = children.map((child, index) => mapNestedChildForEditor(child, index, 'passage-child'));
                }
                if (question.loai === 'VUNG_NONG') {
                    setVal('fHotspotCoords', opts.coords || '');
                    if (opts.image) {
                        const imgBox = document.getElementById('currentHotspotImg'); if (imgBox) imgBox.style.display = 'block';
                        const link = document.getElementById('hotspotImgLink'); if (link) link.href = opts.image.startsWith('http') ? opts.image : '/storage/' + opts.image;
                    }
                }
            } catch (error) {
            }
        }

        updateAnswerFields();
        window.openModal('m-addModal');
    } catch (error) {
        showQbToast(error.message || 'Không tải được dữ liệu câu hỏi để chỉnh sửa.', 'error');
    }
}

function closeEditQuestionModal() {
    window.closeModal('m-addModal');
}

async function previewTeacherQuestion(param) {
    const id = getQuestionId(param);
    if (!id) return;

    openTeacherModal('modalQuestionDetail');
    const loading = document.getElementById('detailLoading');
    const content = document.getElementById('detailContent');
    if (loading) loading.style.display = 'block';
    if (content) content.style.display = 'none';

    try {
        const res = await fetch('/gv/center/ngan-hang-cauhoi/' + id + '/chi-tiet');
        const json = await res.json();
        if (!json.success || !json.data) {
            throw new Error(json.message || 'Không thể tải thông tin câu hỏi.');
        }

        const q = json.data;
        renderQuestionDetail(q);

        if (loading) loading.style.display = 'none';
        if (content) content.style.display = 'block';
    } catch (e) {
        showQbToast(e.message || 'Lỗi khi tải chi tiết câu hỏi.', 'error');
        closeQuestionDetailModal();
    }
}

function renderQuestionDetail(q) {
    const badgesEl = document.getElementById('detailMetaBadges');
    if (badgesEl) {
        badgesEl.innerHTML = `
            <span class="qb-id-badge">#${q.id}</span>
            <span class="qb-badge" style="background:#eff6ff;color:#1d4ed8;border:1px solid #bfdbfe;font-weight:700;">${q.loai_label || q.loai}</span>
            <span class="qb-badge" style="background:#fef3c7;color:#b45309;border:1px solid #fde68a;font-weight:700;">${q.do_kho_label || q.do_kho}</span>
            <span class="qb-badge" style="background:#f1f5f9;color:#334155;border:1px solid #e2e8f0;"><i class="fa fa-book"></i> ${q.ten_monhoc || 'Chung'}</span>
            ${q.category_name ? `<span class="qb-badge" style="background:#f0fdf4;color:#166534;border:1px solid #bbf7d0;"><i class="fa fa-tag"></i> ${q.category_name}</span>` : ''}
            ${q.chuong ? `<span class="qb-badge" style="background:#fffbeb;color:#92400e;border:1px solid #fde68a;"><i class="fa fa-bookmark-o"></i> ${q.chuong}</span>` : ''}
            <span class="qb-badge" style="background:#f8fafc;color:#475569;border:1px solid #e2e8f0;">${q.trang_thai === 'active' ? 'Công khai' : 'Bản nháp'}</span>
        `;
    }

    const textEl = document.getElementById('detailQuestionText');
    if (textEl) {
        textEl.innerHTML = q.noi_dung_html || q.noi_dung || '';
    }

    const mediaBox = document.getElementById('detailMediaBox');
    const mediaContent = document.getElementById('detailMediaContent');
    if (mediaBox && mediaContent) {
        const mediaItems = [
            { type: 'image', url: q.image_url },
            { type: 'video', url: q.video_url },
            { type: 'audio', url: q.audio_url },
            { type: 'file', url: q.file_url },
        ].filter(function(item) {
            return item.url;
        });

        if (mediaItems.length === 0 && (q.media_url || q.media_file)) {
            const rawUrl = String(q.media_url || q.media_file || '').trim();
            const fullUrl = (rawUrl.startsWith('http://') || rawUrl.startsWith('https://') || rawUrl.startsWith('/'))
                ? rawUrl
                : ('/storage/' + rawUrl);
            mediaItems.push({
                type: q.media_type || 'file',
                url: fullUrl,
            });
        }

        if (mediaItems.length > 0) {
            mediaContent.innerHTML = mediaItems.map(function(item) {
                const url = escapeHtml(item.url);

                if (item.type === 'image') {
                    return `<img src="${url}" alt="Hình ảnh minh họa câu hỏi" style="max-width:100%;max-height:360px;border-radius:8px;border:1px solid #e2e8f0;display:block;">`;
                }

                if (item.type === 'video') {
                    return `<video controls preload="metadata" style="max-width:100%;max-height:360px;border-radius:8px;display:block;"><source src="${url}">Trình duyệt không hỗ trợ phát video.</video>`;
                }

                if (item.type === 'audio') {
                    return `<audio controls preload="metadata" src="${url}" style="width:100%;height:38px;"></audio>`;
                }

                return `<a href="${url}" target="_blank" rel="noopener" class="qb-btn-action qb-btn-action--primary"><i class="fa fa-download"></i> Tải tệp đính kèm</a>`;
            }).join('<div style="height:12px"></div>');
            mediaBox.style.display = 'block';
        } else {
            mediaBox.style.display = 'none';
        }
    }

    const answersContent = document.getElementById('detailAnswersContent');
    if (answersContent) {
        if (q.loai === 'CHON_MOT' || q.loai === 'CHON_NHIEU' || q.loai === 'AUDIO_TRAC_NGHIEM') {
            let html = '<div class="qb-answers-grid" style="display:flex;flex-direction:column;gap:8px;">';
            const opts = (q.options_list && q.options_list.length > 0) ? q.options_list : [];
            if (opts.length > 0) {
                opts.forEach(function(opt) {
                    const corr = opt.is_correct;
                    html += `
                        <div class="qb-choice-item ${corr ? 'is-correct' : ''}" style="margin-bottom:0;">
                            <span class="qb-choice-key">${opt.key || ''}</span>
                            <span style="flex:1;font-size:13.5px;color:#1e293b;font-weight:${corr ? '700' : '500'};">${opt.text_html || escapeHtml(opt.text || '')}</span>
                            ${corr ? '<span style="color:#16a34a;font-size:12px;font-weight:700;"><i class="fa fa-check"></i> Đáp án đúng</span>' : ''}
                        </div>
                    `;
                });
            } else {
                ['A', 'B', 'C', 'D'].forEach(function(k) {
                    const text = q['dap_an_' + k.toLowerCase()];
                    if (text) {
                        const corr = (String(q.dap_an_dung || '').toUpperCase().indexOf(k) !== -1);
                        html += `
                            <div class="qb-choice-item ${corr ? 'is-correct' : ''}" style="margin-bottom:0;">
                                <span class="qb-choice-key">${k}</span>
                                <span style="flex:1;font-size:13.5px;color:#1e293b;font-weight:${corr ? '700' : '500'};">${q['dap_an_' + k.toLowerCase() + '_html'] || escapeHtml(text)}</span>
                                ${corr ? '<span style="color:#16a34a;font-size:12px;font-weight:700;"><i class="fa fa-check"></i> Đáp án đúng</span>' : ''}
                            </div>
                        `;
                    }
                });
            }
            html += '</div>';
            answersContent.innerHTML = html;
        } else if (q.loai === 'DUNG_SAI') {
            const dung = String(q.dap_an_dung || '').toUpperCase();
            const isB = (dung === 'B' || dung === 'SAI' || dung === 'FALSE');
            answersContent.innerHTML = `
                <div style="display:flex;gap:12px;">
                    <div class="qb-choice-item ${!isB ? 'is-correct' : ''}" style="flex:1;margin-bottom:0;">
                        <span class="qb-choice-key">A</span>
                        <span style="flex:1;font-weight:${!isB ? '700' : '500'};">Đúng (True)</span>
                        ${!isB ? '<span style="color:#16a34a;font-weight:700;"><i class="fa fa-check"></i> Đáp án đúng</span>' : ''}
                    </div>
                    <div class="qb-choice-item ${isB ? 'is-correct' : ''}" style="flex:1;margin-bottom:0;">
                        <span class="qb-choice-key">B</span>
                        <span style="flex:1;font-weight:${isB ? '700' : '500'};">Sai (False)</span>
                        ${isB ? '<span style="color:#16a34a;font-weight:700;"><i class="fa fa-check"></i> Đáp án đúng</span>' : ''}
                    </div>
                </div>
            `;
        } else if (q.loai === 'NOI') {
            const pairs = q.pairs || [];
            let html = '<table class="qb-table" style="background:#fff;border-radius:10px;overflow:hidden;border:1px solid #e2e8f0;"><thead><tr><th style="width:40%;">Vế trái</th><th style="width:20px;text-align:center;"></th><th style="width:50%;">Vế phải</th></tr></thead><tbody>';
            pairs.forEach(function(p) {
                html += `<tr><td><strong>${p.left_html || escapeHtml(p.left || '')}</strong></td><td style="text-align:center;color:#2563eb;">&rarr;</td><td><strong>${p.right_html || escapeHtml(p.right || '')}</strong></td></tr>`;
            });
            html += '</tbody></table>';
            answersContent.innerHTML = html;
        } else {
            answersContent.innerHTML = `
                <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:10px;padding:12px 14px;color:#166534;font-size:13.5px;line-height:1.6;">
                    <strong><i class="fa fa-check-circle"></i> Gợi ý đáp án / Tiêu chuẩn chấm:</strong><br>
                    ${escapeHtml(q.dap_an_dung || 'Chưa cung cấp gợi ý chấm.')}
                </div>
            `;
        }
    }

    const expBox = document.getElementById('detailExplanationBox');
    const expText = document.getElementById('detailExplanationText');
    if (expBox && expText) {
        if (q.giai_thich) {
            expText.innerHTML = q.giai_thich_html || escapeHtml(q.giai_thich);
            expBox.style.display = 'block';
        } else {
            expBox.style.display = 'none';
        }
    }

    const authorEl = document.getElementById('detailAuthor');
    if (authorEl) {
        authorEl.innerHTML = '<i class="fa fa-user-circle-o"></i> Tạo bởi: <strong>' + escapeHtml(q.created_by || 'Hệ thống') + '</strong>' + (q.is_owner ? ' <span class="qb-badge" style="background:#f5f3ff;color:#7c3aed;border:1px solid #ddd6fe;font-size:9.5px;padding:1px 6px;">Tôi</span>' : '');
    }

    const datesEl = document.getElementById('detailDates');
    if (datesEl) {
        datesEl.innerHTML = '<i class="fa fa-clock-o"></i> ' + (q.created_at || '');
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return String(text).replace(/[&<>"']/g, function(m) { return map[m]; });
}

function toggleAllAnswers(btn) {
    const containers = document.querySelectorAll('.qb-answers-container, .qb-explanation-container');
    const label = document.getElementById('toggleAnswersLabel');
    const icon = document.getElementById('toggleAnswersIcon');
    const isCurrentlyHidden = (containers.length > 0 && containers[0].style.display === 'none');

    containers.forEach(function(el) {
        el.style.display = isCurrentlyHidden ? '' : 'none';
    });

    if (label) label.textContent = isCurrentlyHidden ? 'Ẩn đáp án' : 'Hiện đáp án';
    if (icon) icon.className = isCurrentlyHidden ? 'fa fa-eye-slash' : 'fa fa-eye';

    document.querySelectorAll('.toggle-text').forEach(function(sp) {
        sp.textContent = isCurrentlyHidden ? 'Ẩn đáp án' : 'Hiện đáp án';
    });
}

function toggleSingleAnswer(id, link) {
    const card = document.getElementById('question-card-' + id);
    if (!card) return;

    const containers = card.querySelectorAll('.qb-answers-container, .qb-explanation-container');
    let isHidden = true;

    containers.forEach(function(el) {
        if (el.style.display !== 'none') isHidden = false;
    });

    const newDisplay = isHidden ? '' : 'none';
    containers.forEach(function(el) {
        el.style.display = newDisplay;
    });

    const textSpan = link.querySelector('.toggle-text');
    const icon = link.querySelector('i');
    if (textSpan) textSpan.textContent = isHidden ? 'Ẩn đáp án' : 'Hiện đáp án';
    if (icon) icon.className = isHidden ? 'fa fa-angle-up' : 'fa fa-angle-down';
}

function switchViewMode(mode) {
    const tbl = document.getElementById('qbTableView');
    const crd = document.getElementById('qbCardView');
    const btnTbl = document.getElementById('btnViewTable');
    const btnCrd = document.getElementById('btnViewCard');

    if (mode === 'card') {
        if (tbl) tbl.style.display = 'none';
        if (crd) crd.style.display = 'block';
        if (btnCrd) btnCrd.classList.add('active');
        if (btnTbl) btnTbl.classList.remove('active');
        localStorage.setItem('qb_view_mode', 'card');
    } else {
        if (tbl) tbl.style.display = 'block';
        if (crd) crd.style.display = 'none';
        if (btnTbl) btnTbl.classList.add('active');
        if (btnCrd) btnCrd.classList.remove('active');
        localStorage.setItem('qb_view_mode', 'table');
    }
}

function copyQuestionContent(id) {
    fetch('/gv/center/ngan-hang-cauhoi/' + id + '/chi-tiet')
        .then(res => res.json())
        .then(json => {
            if (json.success && json.data) {
                const q = json.data;
                let text = (q.noi_dung || '') + '\n\n';
                if (q.options_list && q.options_list.length > 0) {
                    q.options_list.forEach(opt => {
                        text += (opt.key || '') + '. ' + (opt.text || '') + (opt.is_correct ? ' [ĐÚNG]' : '') + '\n';
                    });
                }
                if (q.loai === 'NOI' && q.pairs && q.pairs.length > 0) {
                    text += 'Các cặp nối:\n';
                    q.pairs.forEach(function(p, idx) {
                        text += (idx + 1) + '. ' + (p.left || '') + ' -> ' + (p.right || '') + '\n';
                    });
                }
                if (q.giai_thich) {
                    text += '\nGiải thích: ' + q.giai_thich;
                }
                navigator.clipboard.writeText(text).then(function() {
                    showQbToast('Đã sao chép câu hỏi #' + id + ' vào bộ nhớ tạm.');
                });
            } else {
                showQbToast('Đã sao chép nội dung câu hỏi.');
            }
        })
        .catch(function() {
            showQbToast('Không thể sao chép nội dung câu hỏi.', 'error');
        });
}

/* ==============================================================
   QUESTION GROUPS JAVASCRIPT MANAGEMENT
   ============================================================== */
function openCreateGroupModal() {
    window.location.href = @json(route('center.gv.questionbank.group.create'));
}

function closeGroupDetailModal() {
    closeTeacherModal('modalGroupDetail');
}

function closeDeleteGroupModal() {
    closeTeacherModal('deleteGroupConfirmModal');
}

function confirmDeleteGroup(id, name) {
    if (window.centerConfirmModal) {
        window.centerConfirmModal('deleteGroupConfirmModal', {
            message: 'Bạn có chắc chắn muốn xóa nhóm câu hỏi "' + (name || '#' + id) + '"?'
        }).then(function (confirmed) {
            if (confirmed) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = '/gv/center/ngan-hang-cauhoi/nhom/' + id + '/xoa';
                const csrf = document.createElement('input');
                csrf.type = 'hidden';
                csrf.name = '_token';
                csrf.value = '{{ csrf_token() }}';
                form.appendChild(csrf);
                document.body.appendChild(form);
                form.submit();
            }
        });
        return;
    }
}

function previewGroup(id) {
    openTeacherModal('modalGroupDetail');
    const loading = document.getElementById('groupDetailLoading');
    const content = document.getElementById('groupDetailContent');
    if (loading) loading.style.display = 'block';
    if (content) content.style.display = 'none';

    fetch('/gv/center/ngan-hang-cauhoi/nhom/' + id + '/chi-tiet')
        .then(function(res) { return res.json(); })
        .then(function(json) {
            if (!json.success || !json.data) {
                showQbToast(json.message || 'Không thể tải thông tin nhóm câu hỏi.', 'error');
                closeGroupDetailModal();
                return;
            }
            if (loading) loading.style.display = 'none';
            if (content) content.style.display = 'block';

            const g = json.data;
            const titleEl = document.getElementById('groupDetailTitle');
            if (titleEl) {
                titleEl.textContent = g.ten_nhom || 'Chi tiết nhóm câu hỏi';
            }
            const badgesEl = document.getElementById('groupDetailMetaBadges');
            if (badgesEl) {
                badgesEl.innerHTML = `
                    <span class="qb-badge" style="background:#f1f5f9;color:#334151;font-weight:700;">#${g.id}</span>
                    <span class="qb-badge" style="background:#eff6ff;color:#2563eb;font-weight:700;"><i class="fa fa-book"></i> ${escapeHtml(g.ten_monhoc || 'Chung')}</span>
                    <span class="qb-badge" style="background:#f8fafc;color:#475569;font-weight:700;"><i class="fa fa-list-ol"></i> ${g.item_count || 0} câu hỏi con</span>
                    ${g.shuffle_questions ? '<span class="qb-badge" style="background:#f0fdf4;color:#16a34a;font-weight:700;"><i class="fa fa-random"></i> Trộn thứ tự câu</span>' : ''}
                    ${g.is_owner ? '<span class="qb-badge" style="background:#f5f3ff;color:#7c3aed;font-weight:700;"><i class="fa fa-user"></i> Của tôi</span>' : '<span class="qb-badge" style="background:#f8fafc;color:#64748b;font-weight:600;"><i class="fa fa-globe"></i> Công khai</span>'}
                `;
            }

            const passageCard = document.getElementById('groupDetailPassageCard');
            const passageText = document.getElementById('groupDetailPassageText');
            if (passageCard && passageText) {
                if (g.tieu_de) {
                    passageText.innerHTML = g.tieu_de_html || escapeHtml(g.tieu_de);
                    passageCard.style.display = 'block';
                } else {
                    passageCard.style.display = 'none';
                }
            }

            const mediaCard = document.getElementById('groupDetailMediaCard');
            const mediaContainer = document.getElementById('groupDetailMediaContainer');
            if (mediaCard && mediaContainer) {
                if (g.media_url) {
                    const url = escapeHtml(g.media_url);
                    const lower = url.toLowerCase();
                    if (lower.endsWith('.mp3') || lower.endsWith('.wav') || lower.endsWith('.ogg')) {
                        mediaContainer.innerHTML = `<audio controls preload="metadata" src="${url}" style="width:100%;height:40px;"></audio>`;
                    } else if (lower.endsWith('.mp4') || lower.endsWith('.webm')) {
                        mediaContainer.innerHTML = `<video controls preload="metadata" style="max-width:100%;max-height:360px;border-radius:10px;display:block;"><source src="${url}">Trình duyệt không hỗ trợ phát video.</video>`;
                    } else if (lower.endsWith('.png') || lower.endsWith('.jpg') || lower.endsWith('.jpeg') || lower.endsWith('.gif') || lower.endsWith('.webp')) {
                        mediaContainer.innerHTML = `<img src="${url}" alt="Tệp minh họa" style="max-width:100%;max-height:360px;border-radius:10px;border:1px solid #e2e8f0;display:block;">`;
                    } else {
                        mediaContainer.innerHTML = `<a href="${url}" target="_blank" rel="noopener" class="qb-btn-action qb-btn-action--primary" style="display:inline-flex;align-items:center;gap:6px;padding:8px 14px;border-radius:8px;font-weight:600;text-decoration:none;"><i class="fa fa-download"></i> Tải tệp đính kèm</a>`;
                    }
                    mediaCard.style.display = 'block';
                } else {
                    mediaCard.style.display = 'none';
                }
            }

            const countEl = document.getElementById('groupDetailChildCount');
            if (countEl) countEl.textContent = (g.items || []).length;

            const listEl = document.getElementById('groupDetailQuestionsList');
            if (listEl) {
                if (!g.items || g.items.length === 0) {
                    listEl.innerHTML = '<div style="padding:24px;text-align:center;background:#f8fafc;border:1px dashed #cbd5e1;border-radius:12px;color:#64748b;font-size:13.5px;">Chưa có câu hỏi con nào trong nhóm.</div>';
                } else {
                    let html = '';
                    g.items.forEach(function(item, idx) {
                        html += `
                            <div class="qg-child-card" style="background:#ffffff;border:1.5px solid #e2e8f0;border-radius:12px;padding:16px;">
                                <div class="qg-child-card-header" style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;border-bottom:1px solid #f1f5f9;padding-bottom:8px;">
                                    <div style="display:flex;align-items:center;gap:8px;">
                                        <span class="qg-child-no-badge" style="background:var(--primary-color, #1E3A8A);color:#fff;width:24px;height:24px;border-radius:50%;display:inline-flex;align-items:center;justify-content:center;font-size:12px;font-weight:800;">${idx + 1}</span>
                                        <strong style="font-size:13.5px;color:#1e293b;">Câu hỏi #${idx + 1}</strong>
                                    </div>
                                    <div style="display:flex;gap:6px;">
                                        <span class="qb-badge" style="background:#f1f5f9;color:#334151;font-size:11px;">${escapeHtml(item.loai_label || item.loai_cau_hoi)}</span>
                                        <span class="qb-badge" style="background:#eff6ff;color:#2563eb;font-size:11px;">${escapeHtml(item.do_kho_label || item.do_kho)}</span>
                                    </div>
                                </div>
                                <div style="font-size:14px;color:#0f172a;line-height:1.6;font-weight:500;margin-bottom:12px;">
                                    ${item.noi_dung_html || escapeHtml(item.noi_dung || '')}
                                </div>
                        `;

                        if (Array.isArray(item.media_files) && item.media_files.length) {
                            item.media_files.forEach(function(media, mediaIndex) {
                                const path = String(media.path || '').trim();
                                if (!path) return;
                                const url = path.startsWith('http') || path.startsWith('/storage/') ? path : '/storage/' + path.replace(/^\/+/, '');
                                const name = escapeHtml(media.name || path.split('/').pop());
                                const safeUrl = escapeHtml(url);
                                const ext = path.split('?')[0].split('.').pop().toLowerCase();
                                html += `<div style="margin-bottom:12px;font-size:12.5px;color:#475569;font-weight:600">${mediaIndex + 1}. ${name}</div>`;
                                if (['jpg', 'jpeg', 'png'].includes(ext)) html += `<img src="${safeUrl}" alt="Tệp minh họa" style="max-width:100%;max-height:240px;margin-bottom:12px">`;
                                else if (ext === 'mp3') html += `<audio controls src="${safeUrl}" style="width:100%;margin-bottom:12px"></audio>`;
                                else if (ext === 'mp4') html += `<video controls src="${safeUrl}" style="max-width:100%;max-height:280px;margin-bottom:12px"></video>`;
                            });
                        } else if (item.media_url) {
                            html += `<div style="margin-bottom:12px;"><a href="${escapeHtml(item.media_url)}" target="_blank" style="color:#2563eb;font-size:12.5px;"><i class="fa fa-paperclip"></i> Tệp đính kèm</a></div>`;
                        }

                        if (item.loai_cau_hoi === 'CHON_MOT' || item.loai_cau_hoi === 'CHON_NHIEU' || item.loai_cau_hoi === 'AUDIO_TRAC_NGHIEM') {
                            html += '<div style="display:flex;flex-direction:column;gap:6px;margin-bottom:10px;">';
                            const ans = Array.isArray(item.answers) ? item.answers : [];
                            ans.forEach(function(opt, aIdx) {
                                const key = opt.key || opt.label || TEACHER_ANSWER_LETTERS[aIdx] || 'A';
                                const isCorr = !!opt.is_correct || (item.dap_an_dung && String(item.dap_an_dung).toUpperCase().indexOf(key) !== -1);
                                html += `
                                    <div class="qb-choice-item ${isCorr ? 'is-correct' : ''}" style="margin-bottom:0;padding:8px 12px;">
                                        <span class="qb-choice-key">${key}</span>
                                        <span style="flex:1;font-size:13px;color:#1e293b;font-weight:${isCorr ? '700' : '500'};">${escapeHtml(opt.text || '')}</span>
                                        ${isCorr ? '<span style="color:#16a34a;font-size:11.5px;font-weight:700;"><i class="fa fa-check"></i> Đúng</span>' : ''}
                                    </div>
                                `;
                            });
                            html += '</div>';
                        } else if (item.loai_cau_hoi === 'DUNG_SAI') {
                            const dung = String(item.dap_an_dung || '').toUpperCase();
                            const isB = (dung === 'B' || dung === 'SAI' || dung === 'FALSE');
                            html += `
                                <div style="display:flex;gap:10px;margin-bottom:10px;">
                                    <div class="qb-choice-item ${!isB ? 'is-correct' : ''}" style="flex:1;margin-bottom:0;padding:8px 12px;">
                                        <span class="qb-choice-key">A</span>
                                        <span style="flex:1;font-size:13px;font-weight:${!isB ? '700' : '500'};">Đúng (True)</span>
                                        ${!isB ? '<span style="color:#16a34a;font-size:11.5px;font-weight:700;"><i class="fa fa-check"></i></span>' : ''}
                                    </div>
                                    <div class="qb-choice-item ${isB ? 'is-correct' : ''}" style="flex:1;margin-bottom:0;padding:8px 12px;">
                                        <span class="qb-choice-key">B</span>
                                        <span style="flex:1;font-size:13px;font-weight:${isB ? '700' : '500'};">Sai (False)</span>
                                        ${isB ? '<span style="color:#16a34a;font-size:11.5px;font-weight:700;"><i class="fa fa-check"></i></span>' : ''}
                                    </div>
                                </div>
                            `;
                        } else {
                            if (item.dap_an_dung) {
                                html += `
                                    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:8px 12px;color:#166534;font-size:12.5px;margin-bottom:10px;">
                                        <strong>Gợi ý đáp án:</strong> ${escapeHtml(item.dap_an_dung)}
                                    </div>
                                `;
                            }
                        }

                        if (item.giai_thich) {
                            html += `
                                <div style="background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;padding:8px 12px;color:#1e3a8a;font-size:12.5px;">
                                    <strong>Giải thích:</strong> ${escapeHtml(item.giai_thich)}
                                </div>
                            `;
                        }

                        html += '</div>';
                    });
                    listEl.innerHTML = html;
                }
            }

            const authorEl = document.getElementById('groupDetailAuthor');
            if (authorEl) {
                authorEl.innerHTML = '<i class="fa fa-user-circle-o"></i> Tạo bởi: <strong>' + escapeHtml(g.created_by || 'Hệ thống') + '</strong>' + (g.is_owner ? ' <span class="qb-badge" style="background:#f5f3ff;color:#7c3aed;border:1px solid #ddd6fe;font-size:9.5px;padding:1px 6px;">Tôi</span>' : '');
            }

            const datesEl = document.getElementById('groupDetailDates');
            if (datesEl) {
                datesEl.innerHTML = '<i class="fa fa-clock-o"></i> ' + (g.created_at || '');
            }
        })
        .catch(function(err) {
            console.error('Fetch group detail error:', err);
            showQbToast('Đã xảy ra lỗi khi tải nhóm câu hỏi.', 'error');
            closeGroupDetailModal();
        });
}

/* ==============================================================
   SINGLE QUESTION IMPORT JAVASCRIPT
   ============================================================== */
const qbImportForm = document.getElementById('qbImportForm');
const qbImportPreview = document.getElementById('qbImportPreview');
const qbImportCards = document.getElementById('qbImportCards');
const qbImportNotice = document.getElementById('qbImportNotice');
const qbImportSaveButton = document.getElementById('qbImportSaveButton');
const qbImportFileInput = document.getElementById('qbImportFileInput');
const qbImportDropzone = document.getElementById('qbImportDropzone');
const qbImportFileList = document.getElementById('qbImportFileList');
const qbImportLoading = document.getElementById('qbImportLoading');
let qbImportFiles = [];
let qbImportQuestions = [];
let qbImportFileErrors = [];
let qbImportPreviewCurrent = false;
let qbImportQueueRevision = 0;
let qbImportPreviewRequestId = 0;
let qbImportReviewRevision = 0;
let qbImportReviewing = false;
let qbImportSaving = false;
const qbImportDeletedQuestions = new Set();

function qbImportSetLoading(isLoading) {
    if (!qbImportLoading || !qbImportDropzone) return;
    qbImportLoading.hidden = !isLoading;
    qbImportDropzone.classList.toggle('is-loading', isLoading);
    qbImportDropzone.setAttribute('aria-busy', String(isLoading));
}

function qbImportInvalidatePreview() {
    if (!qbImportPreview || !qbImportCards || !qbImportSaveButton || !qbImportNotice) return;
    qbImportSetLoading(false);
    if (qbImportPreview.classList.contains('show')) {
        qbImportReadEdits();
    }
    qbImportPreviewCurrent = false;
    qbImportReviewRevision++;
    qbImportReviewing = false;
    qbImportFileErrors = [];
    qbImportPreview.classList.remove('show');
    qbImportCards.replaceChildren();
    qbImportSaveButton.disabled = true;
    qbImportNotice.textContent = qbImportFiles.length ? 'Đang cập nhật câu hỏi từ các tệp đã chọn...' : '';
}

function qbImportRenderFiles() {
    const titleEl = document.getElementById('qbImportFileQueueTitle');
    if (titleEl) titleEl.textContent = `Đã chọn ${qbImportFiles.length} tệp`;
    if (!qbImportFileList) return;
    qbImportFileList.replaceChildren();

    if (!qbImportFiles.length) {
        const empty = document.createElement('div');
        empty.className = 'qb-import-file-empty';
        empty.textContent = 'Chưa có tệp nào. Kéo thả hoặc bấm vùng phía trên để chọn tệp.';
        qbImportFileList.appendChild(empty);
        return;
    }

    qbImportFiles.forEach((file, index) => {
        const row = document.createElement('div');
        row.className = 'qb-import-file-row';
        const name = document.createElement('div');
        name.className = 'qb-import-file-name';
        const icon = document.createElement('i');
        icon.className = 'fa fa-file-excel-o';
        const label = document.createElement('span');
        label.textContent = file.name;
        const size = document.createElement('span');
        size.className = 'qb-import-file-size';
        size.textContent = `${(file.size / 1024).toFixed(1)} KB`;
        name.append(icon, label, size);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'qb-import-file-remove';
        const trashIcon = document.createElement('i');
        trashIcon.className = 'fa fa-trash-o';
        trashIcon.setAttribute('aria-hidden', 'true');
        remove.appendChild(trashIcon);
        remove.setAttribute('aria-label', `Xóa tệp ${file.name}`);
        remove.title = `Xóa tệp ${file.name}`;
        remove.addEventListener('click', () => {
            if (qbImportSaving) {
                return;
            }
            qbImportInvalidatePreview();
            qbImportFiles.splice(index, 1);
            qbImportQueueRevision++;
            qbImportQuestions = qbImportQuestions.filter(question => question.file_name !== file.name);
            for (const key of qbImportDeletedQuestions) {
                if (key.startsWith(`${file.name}\u0000`)) {
                    qbImportDeletedQuestions.delete(key);
                }
            }
            qbImportRenderFiles();
            if (qbImportFiles.length) {
                qbImportLoadPreview('', false);
            } else {
                qbImportNotice.textContent = 'Hãy chọn ít nhất một tệp.';
            }
        });
        row.append(name, remove);
        qbImportFileList.appendChild(row);
    });
}

function qbImportAddSelectedFiles(incoming) {
    if (qbImportSaving) {
        return;
    }
    let added = 0;
    let duplicate = 0;

    incoming.forEach(file => {
        if (qbImportFiles.some(selected => selected.name.toLowerCase() === file.name.toLowerCase())) {
            duplicate++;
            return;
        }
        if (qbImportFiles.length >= 20) {
            return;
        }
        qbImportFiles.push(file);
        added++;
    });

    if (added) {
        qbImportInvalidatePreview();
        qbImportQueueRevision++;
    }
    if (!added) {
        qbImportRenderFiles();
    }
    const warning = duplicate
        ? `${duplicate} tệp trùng tên đã có trong danh sách. Hãy xóa tệp cũ nếu muốn thay thế.`
        : incoming.length > added ? 'Chỉ có thể chọn tối đa 20 tệp.' : '';
    if (warning && qbImportNotice) {
        qbImportNotice.textContent = warning;
    }
    if (added || (!qbImportPreviewCurrent && qbImportFiles.length)) {
        qbImportLoadPreview(warning);
    }
}

if (qbImportDropzone && qbImportFileInput) {
    qbImportDropzone.addEventListener('click', () => {
        if (!qbImportSaving) {
            qbImportFileInput.click();
        }
    });
    qbImportDropzone.addEventListener('keydown', event => {
        if (event.key !== 'Enter' && event.key !== ' ') {
            return;
        }
        event.preventDefault();
        if (!qbImportSaving) {
            qbImportFileInput.click();
        }
    });
    qbImportFileInput.addEventListener('change', () => {
        qbImportAddSelectedFiles(Array.from(qbImportFileInput.files || []));
        qbImportFileInput.value = '';
    });

    let qbImportDragDepth = 0;
    qbImportDropzone.addEventListener('dragenter', event => {
        event.preventDefault();
        qbImportDragDepth++;
        qbImportDropzone.classList.add('is-dragging');
    });
    qbImportDropzone.addEventListener('dragover', event => {
        event.preventDefault();
        event.dataTransfer.dropEffect = 'copy';
    });
    qbImportDropzone.addEventListener('dragleave', event => {
        event.preventDefault();
        qbImportDragDepth = Math.max(0, qbImportDragDepth - 1);
        if (!qbImportDragDepth) {
            qbImportDropzone.classList.remove('is-dragging');
        }
    });
    qbImportDropzone.addEventListener('drop', event => {
        event.preventDefault();
        qbImportDragDepth = 0;
        qbImportDropzone.classList.remove('is-dragging');
        qbImportAddSelectedFiles(Array.from(event.dataTransfer.files || []));
    });
    qbImportRenderFiles();
}

function qbImportPrepareQuestion(question) {
    const data = question.data || {};
    let marked = [];

    if (data.options_json) {
        try {
            const options = JSON.parse(data.options_json);
            if (Array.isArray(options)) {
                options.slice(0, 8).forEach((option, index) => {
                    const letter = 'ABCDEFGH'[index];
                    data[`dap_an_${letter.toLowerCase()}`] = typeof option === 'object' ? (option.text ?? option.content ?? '') : option;
                    if (option?.is_correct) {
                        marked.push(letter);
                    }
                });
            }
        } catch (error) {
        }
        data.options_json = null;
    }

    'ABCDEFGH'.split('').forEach(letter => {
        const field = `dap_an_${letter.toLowerCase()}`;
        if (typeof data[field] === 'string' && data[field].startsWith('*')) {
            data[field] = data[field].slice(1).trim();
            marked.push(letter);
        }
    });
    if (marked.length) {
        data.dap_an_dung = marked.join(',');
    }
    if (['DUNG_SAI', 'TRUE_FALSE'].includes(String(data.loai || '').toUpperCase())) {
        if (!data.dap_an_a && !data.dap_an_b) {
            data.dap_an_a = 'Đúng';
            data.dap_an_b = 'Sai';
        }
        const correct = String(data.dap_an_dung || '').trim().toUpperCase();
        if (['1', 'TRUE', 'DUNG', 'ĐÚNG'].includes(correct)) {
            data.dap_an_dung = 'A';
        }
        if (['0', 'FALSE', 'SAI'].includes(correct)) {
            data.dap_an_dung = 'B';
        }
    }
    question.data = data;
    return question;
}

function qbImportField(parent, label, field, value, wide = false, multiline = false) {
    const wrapper = document.createElement('label');
    wrapper.className = wide ? 'wide' : '';
    wrapper.textContent = label;
    const input = multiline ? document.createElement('textarea') : document.createElement('input');
    input.value = value ?? '';
    input.dataset.field = field;
    wrapper.appendChild(input);
    parent.appendChild(wrapper);
}

function qbImportRender() {
    if (!qbImportPreview || !qbImportCards || !qbImportSaveButton) return;
    qbImportPreview.classList.add('show');
    qbImportCards.replaceChildren();
    const errorCount = qbImportQuestions.filter(question => question.errors?.length).length;
    const sumEl = document.getElementById('qbImportSummary');
    if (sumEl) sumEl.textContent = `${qbImportQuestions.length} câu hỏi từ ${new Set(qbImportQuestions.map(question => question.file_name)).size} file · ${errorCount} câu lỗi`;
    const banner = document.getElementById('qbImportErrorBanner');
    if (banner) {
        if (errorCount > 0) {
            banner.style.display = 'flex';
            banner.innerHTML = `<i class="fa fa-exclamation-triangle" style="font-size:18px;color:#dc2626;flex:none;"></i><div>Phát hiện <strong>${errorCount}</strong> câu hỏi có lỗi cần xử lý (được đánh dấu đỏ). Vui lòng nhấn biểu tượng <i class="fa fa-pencil"></i> để sửa trực tiếp hoặc <i class="fa fa-trash-o"></i> để xóa bỏ câu lỗi trước khi lưu.</div>`;
        } else {
            banner.style.display = 'none';
            banner.innerHTML = '';
        }
    }
    const fileErrors = document.getElementById('qbImportFileErrors');
    if (fileErrors) {
        fileErrors.replaceChildren();
        qbImportFileErrors.forEach(error => {
            const item = document.createElement('div');
            item.className = 'qb-import-file-errors';
            item.textContent = error;
            fileErrors.appendChild(item);
        });
    }

    qbImportQuestions.forEach((question, index) => {
        const card = document.createElement('div');
        card.className = 'qb-import-card' + (question.errors?.length ? ' has-error' : '');
        const head = document.createElement('div');
        head.className = 'qb-import-card-head';
        const source = document.createElement('div');
        source.className = 'qb-import-source';
        const title = document.createElement('span');
        title.textContent = `${question.file_name} · dòng ${question.row_number}`;
        const status = document.createElement('span');
        status.className = 'qb-import-status';
        status.textContent = question.errors?.length ? 'Cần sửa' : 'Hợp lệ';
        source.append(title, status);

        const actions = document.createElement('div');
        actions.className = 'qb-import-card-actions';
        const editButton = document.createElement('button');
        editButton.type = 'button';
        editButton.className = 'qb-import-icon-button';
        editButton.setAttribute('aria-label', `Sửa câu hỏi ${index + 1}`);
        editButton.setAttribute('aria-expanded', 'false');
        editButton.title = 'Sửa câu hỏi';
        const editIcon = document.createElement('i');
        editIcon.className = 'fa fa-pencil';
        editIcon.setAttribute('aria-hidden', 'true');
        editButton.appendChild(editIcon);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'qb-import-icon-button is-delete';
        remove.setAttribute('aria-label', `Xóa câu hỏi ${index + 1}`);
        remove.title = 'Xóa câu hỏi';
        const removeIcon = document.createElement('i');
        removeIcon.className = 'fa fa-trash-o';
        removeIcon.setAttribute('aria-hidden', 'true');
        remove.appendChild(removeIcon);
        remove.addEventListener('click', () => {
            qbImportReadEdits();
            qbImportReviewRevision++;
            qbImportReviewing = false;
            qbImportDeletedQuestions.add(`${question.file_name}\u0000${question.row_number}`);
            qbImportQuestions.splice(index, 1);
            qbImportRender();
        });
        actions.append(editButton, remove);
        head.append(source, actions);
        card.appendChild(head);

        const data = question.data || {};
        const questionText = document.createElement('div');
        questionText.className = 'qb-import-question';
        questionText.textContent = `${index + 1}. ${data.noi_dung || 'Chưa có nội dung câu hỏi'}`;
        card.appendChild(questionText);

        const answers = document.createElement('div');
        answers.className = 'qb-import-options';
        const correctValue = String(data.dap_an_dung || '').trim().toUpperCase();
        const correctLetters = correctValue.split(/[\s,;|/]+/).filter(Boolean);
        const visibleLetters = 'ABCDEFGH'.split('').filter(letter =>
            'ABCD'.includes(letter) || correctLetters.includes(letter) || String(data[`dap_an_${letter.toLowerCase()}`] || '').trim()
        );

        visibleLetters.forEach(letter => {
            const answer = String(data[`dap_an_${letter.toLowerCase()}`] || '').trim();
            if (!answer && !'AB'.includes(letter) && !correctLetters.includes(letter)) {
                return;
            }

            const isCorrect = correctLetters.includes(letter) || (answer && correctValue === answer.toUpperCase());
            const option = document.createElement('div');
            option.className = 'qb-import-option' + (isCorrect ? ' is-correct' : '') + (!answer ? ' is-empty' : '');
            const badge = document.createElement('span');
            badge.className = 'qb-import-option-letter';
            badge.textContent = letter;
            const content = document.createElement('span');
            content.className = 'qb-import-option-text';
            content.textContent = answer || 'Thiếu đáp án';
            option.append(badge, content);
            if (isCorrect) {
                const mark = document.createElement('span');
                mark.className = 'qb-import-correct-mark';
                mark.textContent = '✓ Đúng';
                option.appendChild(mark);
            }
            answers.appendChild(option);
        });
        card.appendChild(answers);

        if (question.errors?.length) {
            const errors = document.createElement('div');
            errors.className = 'qb-import-row-errors';
            errors.innerHTML = `<div style="font-weight:700;margin-bottom:4px;display:flex;align-items:center;gap:6px;"><i class="fa fa-exclamation-circle"></i> Lỗi cần sửa trước khi nhập:</div>` +
                question.errors.map(err => `<div style="padding-left:18px;">• ${escapeHtml(err)}</div>`).join('');
            card.appendChild(errors);
        }

        const edit = document.createElement('div');
        edit.className = 'qb-import-edit';
        const grid = document.createElement('div');
        grid.className = 'qb-import-card-grid';
        qbImportField(grid, 'Nội dung câu hỏi', 'noi_dung', data.noi_dung, true, true);
        qbImportField(grid, 'Loại câu hỏi', 'loai', data.loai || 'CHON_MOT');
        qbImportField(grid, 'Đáp án đúng (ví dụ: A hoặc A,B)', 'dap_an_dung', data.dap_an_dung);
        visibleLetters.forEach(letter => qbImportField(grid, `Đáp án ${letter}`, `dap_an_${letter.toLowerCase()}`, data[`dap_an_${letter.toLowerCase()}`]));
        if (['NOI', 'MATCHING'].includes(String(data.loai || '').toUpperCase())) {
            qbImportField(grid, 'Cặp nối (JSON)', 'pairs_json', data.pairs_json, true, true);
        }
        edit.appendChild(grid);
        const note = document.createElement('p');
        note.className = 'qb-import-edit-note';
        note.textContent = 'Bấm “Lưu” để cập nhật câu này, sau đó bấm “Lưu câu hỏi” để nhập toàn bộ.';
        edit.appendChild(note);
        card.appendChild(edit);
        editButton.addEventListener('click', () => {
            if (edit.classList.contains('show')) {
                qbImportReadEdits();
                editButton.disabled = true;
                qbImportReviewEdits().finally(() => { editButton.disabled = false; });
            } else {
                edit.classList.add('show');
                editButton.classList.add('is-save');
                editIcon.className = 'fa fa-save';
                editButton.appendChild(document.createTextNode(' Lưu'));
                editButton.setAttribute('aria-label', `Lưu chỉnh sửa câu hỏi ${index + 1}`);
                editButton.setAttribute('aria-expanded', 'true');
                editButton.title = 'Lưu chỉnh sửa';
            }
        });
        qbImportCards.appendChild(card);
    });

    qbImportSaveButton.disabled = qbImportReviewing || !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length || errorCount > 0;
}

function qbImportReadEdits() {
    if (!qbImportCards) return;
    qbImportCards.querySelectorAll('.qb-import-card').forEach((card, index) => {
        if (!qbImportQuestions[index]) return;
        card.querySelectorAll('[data-field]').forEach(input => {
            qbImportQuestions[index].data[input.dataset.field] = input.value;
        });
        qbImportQuestions[index].data.options_json = null;
    });
}

async function qbImportReviewEdits() {
    if (!qbImportForm || !qbImportNotice || !qbImportSaveButton) return;
    const reviewRevision = ++qbImportReviewRevision;
    const queueRevision = qbImportQueueRevision;
    qbImportReviewing = true;
    qbImportSaveButton.disabled = true;
    qbImportNotice.textContent = 'Đang kiểm tra lại câu hỏi đã sửa...';

    try {
        const response = await fetch(@json(route('center.gv.questionbank.import.review')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': qbImportForm.querySelector('[name="_token"]').value,
            },
            body: JSON.stringify({
                questions: qbImportQuestions,
                monhoc_id: qbImportForm.querySelector('[name="monhoc_id"]')?.value || null,
                category_id: qbImportForm.querySelector('[name="category_id"]')?.value || null,
                tag: qbImportForm.querySelector('[name="tag"]')?.value || '',
            }),
        });
        const result = await response.json();
        if (reviewRevision !== qbImportReviewRevision || queueRevision !== qbImportQueueRevision) {
            return;
        }
        if (!response.ok) {
            throw new Error(result.message || 'Không thể kiểm tra câu hỏi.');
        }
        qbImportReadEdits();
        result.questions.forEach((question, index) => {
            if (qbImportQuestions[index]) {
                qbImportQuestions[index].errors = question.errors;
            }
        });
        qbImportNotice.textContent = result.questions.some(question => question.errors?.length)
            ? 'Còn câu lỗi. Hãy sửa hoặc xóa trước khi lưu.'
            : 'Các câu hỏi đã được kiểm tra lại.';
        qbImportRender();
    } catch (error) {
        if (reviewRevision === qbImportReviewRevision && queueRevision === qbImportQueueRevision) {
            qbImportNotice.textContent = error.message || 'Không thể kiểm tra câu hỏi.';
        }
    } finally {
        if (reviewRevision === qbImportReviewRevision) {
            qbImportReviewing = false;
            qbImportSaveButton.disabled = !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length || qbImportQuestions.some(q => q.errors?.length);
        }
    }
}

if (qbImportForm) {
    qbImportForm.addEventListener('submit', event => event.preventDefault());
}

async function qbImportLoadPreview(warning = '', showLoading = true) {
    if (!qbImportFiles.length || !qbImportNotice) {
        return;
    }
    qbImportNotice.textContent = 'Đang đọc và kiểm tra tệp...';
    const queueRevision = qbImportQueueRevision;
    const requestId = ++qbImportPreviewRequestId;
    qbImportSetLoading(showLoading);

    try {
        if (qbImportPreview && qbImportPreview.classList.contains('show')) {
            qbImportReadEdits();
        }
        const previousQuestions = new Map(qbImportQuestions.map(question => [`${question.file_name}\u0000${question.row_number}`, question]));
        const formData = new FormData(qbImportForm);
        formData.delete('files[]');
        qbImportFiles.forEach(file => formData.append('files[]', file));
        const response = await fetch(@json(route('center.gv.questionbank.import.preview')), {
            method: 'POST',
            headers: { 'Accept': 'application/json' },
            body: formData,
        });
        const result = await response.json();
        if (queueRevision !== qbImportQueueRevision || requestId !== qbImportPreviewRequestId) {
            return;
        }
        if (!response.ok) {
            throw new Error(result.message || 'Không thể đọc tệp.');
        }
        qbImportQuestions = (result.questions || []).filter(question =>
            !qbImportDeletedQuestions.has(`${question.file_name}\u0000${question.row_number}`)
        ).map(question => {
            const previous = previousQuestions.get(`${question.file_name}\u0000${question.row_number}`);
            if (previous) {
                question.data = previous.data;
            }
            return qbImportPrepareQuestion(question);
        });
        qbImportFileErrors = result.file_errors || [];
        qbImportPreviewCurrent = true;
        qbImportRender();
        const errorCount = qbImportQuestions.filter(question => question.errors?.length).length;
        const resultMessage = qbImportFileErrors.length
            ? 'Có tệp lỗi. Hãy chọn lại các tệp sau khi sửa.'
            : (errorCount > 0
                ? `Phát hiện ${errorCount} câu hỏi có lỗi. Hãy sửa hoặc xóa các câu lỗi để có thể lưu.`
                : 'Tất cả câu hỏi hợp lệ! Bạn có thể nhấn "Lưu câu hỏi" để nhập.');
        qbImportNotice.textContent = warning ? `${resultMessage} ${warning}` : resultMessage;
    } catch (error) {
        if (queueRevision === qbImportQueueRevision && requestId === qbImportPreviewRequestId) {
            qbImportNotice.textContent = error.message || 'Không thể đọc tệp.';
        }
    } finally {
        if (queueRevision === qbImportQueueRevision && requestId === qbImportPreviewRequestId) {
            qbImportSetLoading(false);
            if (showLoading) {
                qbImportRenderFiles();
            }
        }
    }
}

if (qbImportSaveButton) {
    qbImportSaveButton.addEventListener('click', async () => {
        if (qbImportSaveButton.disabled || qbImportReviewing || qbImportSaving) {
            return;
        }
        qbImportReadEdits();
        qbImportSaving = true;
        qbImportSaveButton.disabled = true;
        qbImportNotice.textContent = 'Đang kiểm tra và lưu câu hỏi...';

        try {
            const response = await fetch(qbImportForm.action, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': qbImportForm.querySelector('[name="_token"]').value,
                },
                body: JSON.stringify({
                    questions: qbImportQuestions,
                    monhoc_id: qbImportForm.querySelector('[name="monhoc_id"]')?.value || null,
                    category_id: qbImportForm.querySelector('[name="category_id"]')?.value || null,
                    tag: qbImportForm.querySelector('[name="tag"]')?.value || '',
                }),
            });
            const result = await response.json();
            if (result.questions?.length) {
                qbImportQuestions = result.questions;
                qbImportRender();
                qbImportNotice.textContent = 'Còn câu lỗi. Hãy sửa hoặc xóa rồi xác nhận lại.';
                return;
            }
            if (!response.ok) {
                throw new Error(result.message || 'Không thể nhập câu hỏi.');
            }
            qbImportNotice.textContent = `Đã nhập ${result.imported} câu hỏi.`;
            window.location.reload();
        } catch (error) {
            qbImportNotice.textContent = error.message || 'Không thể nhập câu hỏi.';
        } finally {
            qbImportSaving = false;
            qbImportSaveButton.disabled = !qbImportPreviewCurrent || !qbImportQuestions.length || !!qbImportFileErrors.length || qbImportQuestions.some(q => q.errors?.length);
        }
    });
}

function setImportQuickCategoryStatus(message, type) {
    const status = document.getElementById('importQuickCategoryStatus');
    if (!status) return;
    status.textContent = message || '';
    status.classList.remove('is-success', 'is-error');
    if (type) {
        status.classList.add(type === 'success' ? 'is-success' : 'is-error');
    }
}

async function createImportCategoryQuick() {
    const input = document.getElementById('importQuickCategoryName');
    const button = document.getElementById('importQuickCategoryBtn');
    const select = document.getElementById('importCategoryId');

    if (!input || !button || !select) return;

    const name = input.value.trim();
    if (!name) {
        setImportQuickCategoryStatus('Vui lòng nhập tên danh mục.', 'error');
        input.focus();
        return;
    }

    input.disabled = true;
    button.disabled = true;
    setImportQuickCategoryStatus('Đang tạo danh mục...', null);

    try {
        const response = await fetch(quickCategoryRoute, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || document.querySelector('input[name="_token"]')?.value || '',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify({
                ten: name,
                loai: 'cauhoi',
            }),
        });

        const payload = await response.json().catch(() => null);

        if (!response.ok || !payload || !payload.success || !payload.id) {
            throw new Error(payload?.message || payload?.error || 'Không thể tạo danh mục mới.');
        }

        document.querySelectorAll('select[name="category_id"]').forEach((categorySelect) => {
            if (typeof window.upsertCategoryOption === 'function') {
                window.upsertCategoryOption(categorySelect, payload, categorySelect === select);
            } else {
                const opt = document.createElement('option');
                opt.value = String(payload.id);
                opt.text = payload.label || payload.ten || `Danh mục #${payload.id}`;
                categorySelect.add(opt);
                if (categorySelect === select) categorySelect.value = String(payload.id);
                if (window.CenterFormSelect && typeof window.CenterFormSelect.sync === 'function') {
                    window.CenterFormSelect.sync(categorySelect);
                }
            }
        });

        input.value = '';
        setImportQuickCategoryStatus('Đã tạo danh mục mới và chọn sẵn để nhập câu hỏi.', 'success');
    } catch (error) {
        setImportQuickCategoryStatus(error.message || 'Không thể tạo danh mục mới.', 'error');
    } finally {
        input.disabled = false;
        button.disabled = false;
        input.focus();
    }
}

/* ==============================================================
   GROUP QUESTION IMPORT JAVASCRIPT
   ============================================================== */
const qgImportAliases = {
    ten_nhom: ['ten_nhom', 'group_name', 'ten nhom'],
    tieu_de_passage: ['tieu_de_passage', 'passage_title', 'tieu de passage', 'tieu_de'],
    tron_cau: ['tron_cau', 'shuffle_count', 'tron cau'],
    noi_dung_cau_hoi: ['noi_dung_cau_hoi', 'question', 'noi dung cau hoi', 'noi_dung'],
    loai_cau_hoi: ['loai_cau_hoi', 'type', 'loai cau hoi', 'loai'],
    do_kho: ['do_kho', 'difficulty', 'do kho'],
    dap_an_a: ['dap_an_a', 'answer_a', 'dap an a'],
    dap_an_b: ['dap_an_b', 'answer_b', 'dap an b'],
    dap_an_c: ['dap_an_c', 'answer_c', 'dap an c'],
    dap_an_d: ['dap_an_d', 'answer_d', 'dap an d'],
    dap_an_e: ['dap_an_e', 'answer_e', 'dap an e'],
    dap_an_f: ['dap_an_f', 'answer_f', 'dap an f'],
    dap_an_g: ['dap_an_g', 'answer_g', 'dap an g'],
    dap_an_h: ['dap_an_h', 'answer_h', 'dap an h'],
    dap_an_dung: ['dap_an_dung', 'correct_answer', 'dap an dung'],
    giai_thich: ['giai_thich', 'explanation', 'giai thich']
};
const qgAnswerColumns = [
    'dap_an_a',
    'dap_an_b',
    'dap_an_c',
    'dap_an_d',
    'dap_an_e',
    'dap_an_f',
    'dap_an_g',
    'dap_an_h'
];
let qgImportPreviewRows = [];
const qgImportExcludedRows = new Set();
let lastLoadedQgroupRows = null;
let lastLoadedQgroupHeader = null;
window.ALL_EXISTING_QUESTION_GROUPS = @json($allExistingQuestionGroups ?? []);

function checkExistingGroupNameConflict(groupName) {
    if (!groupName) return null;
    const existingGroups = window.ALL_EXISTING_QUESTION_GROUPS || [];
    if (!Array.isArray(existingGroups) || existingGroups.length === 0) return null;

    const norm = groupName.trim().toLowerCase();
    const subjectSelect = document.getElementById('qgImportSubject') || document.querySelector('#qgImportForm [name="monhoc_id"]');
    const selectedSubVal = subjectSelect ? subjectSelect.value : '';
    const selectedSubId = selectedSubVal ? parseInt(selectedSubVal, 10) : null;

    const matched = existingGroups.find(g => {
        const gNorm = (g.ten_nhom || '').trim().toLowerCase();
        if (gNorm !== norm) return false;
        const gSubId = g.monhoc_id ? parseInt(g.monhoc_id, 10) : null;

        if (selectedSubId && gSubId) {
            return selectedSubId === gSubId;
        }
        if (!selectedSubId && !gSubId) {
            return true;
        }
        return !gSubId || !selectedSubId;
    });

    if (matched) {
        return selectedSubId
            ? `Tên nhóm "${groupName}" đã tồn tại trong môn học đã chọn.`
            : `Tên nhóm "${groupName}" đã tồn tại trong hệ thống.`;
    }
    return null;
}

function normalizeQgroupImportKey(value) {
    return String(value ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase()
        .replace(/[^a-z0-9]+/g, '');
}

function resolveQgroupImportColumn(value) {
    const normalized = normalizeQgroupImportKey(value);
    const entries = Object.entries(qgImportAliases);

    for (const [key, aliases] of entries) {
        const candidates = [key, ...aliases].map(normalizeQgroupImportKey);

        if (candidates.includes(normalized)) {
            return key;
        }
    }

    return null;
}

function findQgroupImportHeader(rows) {
    const limit = Math.min(rows.length, 10);
    const requiredColumns = ['ten_nhom', 'noi_dung_cau_hoi'];
    let candidate = null;

    for (let rowIndex = 0; rowIndex < limit; rowIndex++) {
        const columns = {};
        const duplicateColumns = [];

        for (let columnIndex = 0; columnIndex < rows[rowIndex].length; columnIndex++) {
            const key = resolveQgroupImportColumn(rows[rowIndex][columnIndex]);

            if (!key) {
                continue;
            }

            if (Number.isInteger(columns[key])) {
                duplicateColumns.push(key);
            }

            columns[key] = columnIndex;
        }

        const missingColumns = requiredColumns.filter(column => !Number.isInteger(columns[column]));
        const current = { rowIndex, columns, duplicateColumns, missingColumns };

        if (!candidate || Object.keys(columns).length > Object.keys(candidate.columns).length) {
            candidate = current;
        }

        if (missingColumns.length === 0) {
            return current;
        }
    }

    return candidate;
}

function mapQgroupImportRow(row, columns) {
    const data = {};

    Object.entries(columns).forEach(([key, index]) => {
        data[key] = String(row[index] ?? '').trim();
    });

    return data;
}

function qgroupImportCorrectLetters(value) {
    const normalized = String(value ?? '').trim().toUpperCase();

    if (!normalized) {
        return [];
    }

    if (normalized.replace(/[A-H,;|\/\s-]/g, '')) {
        throw new Error('Đáp án đúng chỉ được chứa A đến H, phân cách bằng dấu phẩy.');
    }

    const letters = normalized.match(/[A-H]/g) ?? [];

    if (new Set(letters).size !== letters.length) {
        throw new Error('Đáp án đúng không được lặp lại.');
    }

    return letters;
}

function qgroupImportQuestionType(value) {
    const normalized = String(value || '').trim().toUpperCase();
    const aliases = {
        '': 'CHON_MOT',
        '1': 'TL_DAI',
        TL: 'TL_DAI',
        TL_DAI: 'TL_DAI',
        TL_NGAN: 'TL_NGAN',
        '2': 'CHON_NHIEU',
        CHON_NHIEU: 'CHON_NHIEU',
        '3': 'CHON_MOT',
        '4': 'CHON_MOT',
        '5': 'CHON_MOT',
        CHON_MOT: 'CHON_MOT',
        DUNG_SAI: 'DUNG_SAI',
    };

    if (!Object.prototype.hasOwnProperty.call(aliases, normalized)) {
        throw new Error('Loại câu hỏi không hợp lệ.');
    }

    return aliases[normalized];
}

function qgroupImportDifficulty(value) {
    const normalized = normalizeQgroupImportKey(value);
    const accepted = ['', '1', 'de', 'easy', '2', 'trungbinh', 'medium', '3', 'kho', 'hard'];

    if (!accepted.includes(normalized)) {
        throw new Error('Độ khó không hợp lệ. Dùng de, trung_binh hoặc kho.');
    }
}

function validateQgroupImportRows(rows, header) {
    const previewRows = [];
    const knownGroups = new Map();
    let currentGroup = null;

    for (let index = header.rowIndex + 1; index < rows.length; index++) {
        const data = mapQgroupImportRow(rows[index] ?? [], header.columns);
        const hasData = Object.values(data).some(value => '' !== value);

        if (!hasData) {
            continue;
        }

        const errors = [];
        const suppliedGroupName = data.ten_nhom ?? '';
        const declaresGroup = Boolean(suppliedGroupName);
        let startsGroup = false;

        if (declaresGroup) {
            const groupKey = suppliedGroupName.toLocaleLowerCase('vi-VN');

            if (suppliedGroupName.length > 255) {
                errors.push('Tên nhóm không được vượt quá 255 ký tự.');
                currentGroup = null;
            } else if (knownGroups.has(groupKey)) {
                if (currentGroup && currentGroup.key === groupKey) {
                    const repeatedGroupFields = [
                        data.tieu_de_passage,
                        data.tron_cau
                    ];

                    if (currentGroup.name !== suppliedGroupName) {
                        errors.push('Tên nhóm đã được khai báo với tên nhóm khác.');
                        currentGroup = null;
                    } else if (repeatedGroupFields.some(value => String(value ?? '').trim() !== '')) {
                        errors.push('Thông tin nhóm đã được khai báo trước đó. Các dòng sau chỉ cần để trống thông tin nhóm.');
                        currentGroup = null;
                    }
                } else {
                    errors.push('Tên nhóm "' + suppliedGroupName + '" bị trùng lặp trong file import.');
                    currentGroup = null;
                }
            } else {
                try {
                    if (knownGroups.size >= 1000) {
                        throw new Error('File import không được vượt quá 1.000 nhóm.');
                    }

                    if (String(data.tieu_de_passage ?? '').length > 65535) {
                        throw new Error('Tiêu đề passage không được vượt quá 65.535 ký tự.');
                    }

                    const shuffleCount = String(data.tron_cau ?? '').trim();

                    if (shuffleCount && !/^\d+$/.test(shuffleCount)) {
                        throw new Error('Trộn câu phải là số nguyên không âm.');
                    }

                    const dbConflict = checkExistingGroupNameConflict(suppliedGroupName);
                    if (dbConflict) {
                        throw new Error(dbConflict);
                    }

                    startsGroup = true;
                    currentGroup = {
                        key: groupKey,
                        name: suppliedGroupName,
                        validQuestionCount: 0,
                        declarationRowIndex: previewRows.length
                    };
                    knownGroups.set(groupKey, currentGroup);
                } catch (error) {
                    errors.push(error.message);
                    currentGroup = null;
                }
            }
        }

        if (!currentGroup && errors.length === 0) {
            errors.push('Chưa xác định nhóm cha (do thông tin nhóm trước đó bị lỗi hoặc trùng lặp).');
        }

        const question = data.noi_dung_cau_hoi ?? '';
        const questionFields = [
            data.loai_cau_hoi,
            data.do_kho,
            data.dap_an_dung,
            data.giai_thich,
            ...qgAnswerColumns.map(column => data[column])
        ];
        const hasQuestionData = questionFields.some(value => String(value ?? '').trim() !== '');
        const declarationOnly = declaresGroup && !question && !hasQuestionData;
        let type = '';
        let answers = [];

        if (!declarationOnly) {
            if (!question) {
                errors.push('Nội dung câu hỏi con không được để trống.');
            } else if (question.length > 500) {
                errors.push('Nội dung câu hỏi không được vượt quá 500 ký tự.');
            }

            try {
                type = qgroupImportQuestionType(data.loai_cau_hoi);
                qgroupImportDifficulty(data.do_kho);

                if (String(data.giai_thich ?? '').length > 1000) {
                    throw new Error('Giải thích không được vượt quá 1.000 ký tự.');
                }

                answers = qgAnswerColumns
                    .map((column, answerIndex) => ({
                        label: String.fromCharCode(65 + answerIndex),
                        text: data[column] ?? ''
                    }))
                    .filter(answer => answer.text !== '');
                const answerLabels = answers.map(answer => answer.label);
                const expectedLabels = answers.length > 0
                    ? Array.from(
                        { length: answerLabels[answerLabels.length - 1].charCodeAt(0) - 64 },
                        (item, answerIndex) => String.fromCharCode(65 + answerIndex)
                    )
                    : [];

                if (JSON.stringify(answerLabels) !== JSON.stringify(expectedLabels)) {
                    throw new Error('Các đáp án phải liên tục từ A, không được bỏ trống ở giữa.');
                }

                if (answers.some(answer => answer.text.length > 10000)) {
                    throw new Error('Mỗi đáp án không được vượt quá 10.000 ký tự.');
                }

                const normalizedAnswers = answers
                    .map(answer => answer.text.trim().toLowerCase())
                    .filter(Boolean);

                if (new Set(normalizedAnswers).size !== normalizedAnswers.length) {
                    throw new Error('Nội dung các đáp án không được trùng nhau.');
                }

                const correctLetters = qgroupImportCorrectLetters(data.dap_an_dung);
                const essayType = ['TL_NGAN', 'TL_DAI'].includes(type);

                if (essayType && (answers.length > 0 || correctLetters.length > 0)) {
                    throw new Error('Câu hỏi tự luận không được khai báo đáp án lựa chọn.');
                }

                if (!essayType && answers.length < 2) {
                    throw new Error('Câu hỏi lựa chọn phải có ít nhất 2 đáp án.');
                }

                if (!essayType && correctLetters.length === 0) {
                    throw new Error('Chưa khai báo đáp án đúng.');
                }

                if (correctLetters.some(letter => !answerLabels.includes(letter))) {
                    throw new Error('Đáp án đúng không khớp danh sách đáp án.');
                }

                if ('CHON_MOT' === type && correctLetters.length !== 1) {
                    throw new Error('Câu hỏi chọn một phải có đúng 1 đáp án đúng.');
                }

                if ('CHON_NHIEU' === type && correctLetters.length < 2) {
                    throw new Error('Câu hỏi chọn nhiều phải có ít nhất 2 đáp án đúng.');
                }

                if ('DUNG_SAI' === type && (answers.length !== 2 || correctLetters.length !== 1)) {
                    throw new Error('Câu hỏi đúng/sai phải có đúng 2 lựa chọn và 1 đáp án đúng.');
                }

            } catch (error) {
                errors.push(error.message);
            }
        }

        const item = {
            rowNumber: index + 1,
            groupKey: currentGroup?.key ?? null,
            groupName: suppliedGroupName || currentGroup?.name || '',
            question: declarationOnly ? 'Dòng khai báo nhóm' : question,
            type: declarationOnly ? 'NHÓM CHA' : type,
            answerCount: answers.length,
            declarationOnly,
            declaresGroup,
            startsGroup,
            errors,
            valid: errors.length === 0
        };
        previewRows.push(item);

        if (item.valid && !declarationOnly && currentGroup) {
            currentGroup.validQuestionCount++;
        }
    }

    knownGroups.forEach(group => {
        if (group.validQuestionCount > 0) {
            return;
        }

        const declaration = previewRows[group.declarationRowIndex];

        if (declaration) {
            declaration.errors.push('Nhóm không có câu hỏi con hợp lệ.');
            declaration.valid = false;
        }
    });

    return previewRows;
}

function syncQgroupImportExcludedRows() {
    const el = document.getElementById('qgImportExcludedRows');
    if (el) el.value = JSON.stringify([...qgImportExcludedRows]);
}

function removeQgroupImportRow(rowNumber) {
    const selectedRow = qgImportPreviewRows.find(row => row.rowNumber === rowNumber);

    if (!selectedRow) {
        return;
    }

    let removedRows = [selectedRow];
    const groupRows = qgImportPreviewRows.filter(row => row.groupKey && row.groupKey === selectedRow.groupKey);
    const remainingValidQuestions = groupRows.filter(row => (
        row.rowNumber !== selectedRow.rowNumber && row.valid && !row.declarationOnly
    ));

    if (selectedRow.startsGroup || (selectedRow.valid && !selectedRow.declarationOnly && remainingValidQuestions.length === 0)) {
        removedRows = groupRows;
    }

    removedRows.forEach(row => qgImportExcludedRows.add(row.rowNumber));
    const removedNumbers = new Set(removedRows.map(row => row.rowNumber));
    qgImportPreviewRows = qgImportPreviewRows.filter(row => !removedNumbers.has(row.rowNumber));
    syncQgroupImportExcludedRows();
    renderQgroupImportPreview();
}

function appendQgroupImportCell(row, value) {
    const cell = document.createElement('td');
    cell.textContent = value || '—';
    row.appendChild(cell);

    return cell;
}

function removeAllInvalidQgroupImportRows() {
    const invalidRows = qgImportPreviewRows.filter(row => !row.valid);
    invalidRows.forEach(row => qgImportExcludedRows.add(row.rowNumber));
    const invalidNumbers = new Set(invalidRows.map(row => row.rowNumber));
    qgImportPreviewRows = qgImportPreviewRows.filter(row => !invalidNumbers.has(row.rowNumber));
    syncQgroupImportExcludedRows();
    renderQgroupImportPreview();
}

function renderQgroupImportPreview() {
    const body = document.getElementById('qgImportPreviewBody');
    const preview = document.getElementById('qgImportPreview');
    const panel = document.querySelector('#impOverlay .imp-panel');
    const confirmButton = document.getElementById('qgImportConfirmButton');
    if (!body || !preview || !confirmButton) return;

    const validRows = qgImportPreviewRows.filter(row => row.valid && !row.declarationOnly);
    const invalidRows = qgImportPreviewRows.filter(row => !row.valid);
    const validGroups = new Set(validRows.map(row => row.groupKey).filter(Boolean));

    body.innerHTML = '';

    const warningBanner = document.getElementById('qgImportWarningBanner');
    if (warningBanner) {
        if (invalidRows.length > 0) {
            warningBanner.style.display = 'flex';
            warningBanner.innerHTML = `
                <div style="display:flex;align-items:center;gap:8px;">
                    <i class="fa fa-exclamation-triangle" style="font-size:16px;color:#dc2626;flex:none;"></i>
                    <span>Phát hiện <strong>${invalidRows.length}</strong> dòng không hợp lệ (tô đỏ). Vui lòng nhấn <i class="fa fa-trash-o"></i> ở cột "Bỏ" hoặc bấm nút bên phải để loại bỏ dòng lỗi trước khi xác nhận import.</span>
                </div>
                <button type="button" class="btn btn-xs btn-danger" style="border-radius:8px;font-size:11.5px;font-weight:700;white-space:nowrap;padding:4px 10px;background:#dc2626;border-color:#dc2626;color:#fff;" onclick="removeAllInvalidQgroupImportRows()">
                    <i class="fa fa-trash"></i> Bỏ ${invalidRows.length} dòng lỗi
                </button>
            `;
        } else {
            warningBanner.style.display = 'none';
            warningBanner.innerHTML = '';
        }
    }

    qgImportPreviewRows.forEach(item => {
        const row = document.createElement('tr');
        row.className = item.valid ? 'is-valid' : 'is-invalid';
        appendQgroupImportCell(row, String(item.rowNumber));
        appendQgroupImportCell(row, item.groupName);
        appendQgroupImportCell(row, item.question);
        appendQgroupImportCell(row, item.type);
        appendQgroupImportCell(row, String(item.answerCount));
        const statusCell = document.createElement('td');
        const status = document.createElement('span');
        status.className = 'qg-import-status ' + (item.valid ? 'is-valid' : 'is-invalid');
        status.textContent = item.valid ? 'Hợp lệ' : 'Không hợp lệ';
        statusCell.appendChild(status);

        if (!item.valid) {
            const reason = document.createElement('div');
            reason.className = 'qg-import-reason';
            reason.innerHTML = item.errors.map(err => `<div><i class="fa fa-times-circle" style="color:#ef4444;margin-right:4px;"></i>${escapeHtml(err)}</div>`).join('');
            statusCell.appendChild(reason);
        }

        row.appendChild(statusCell);
        const actionCell = document.createElement('td');
        actionCell.style.textAlign = 'center';
        const removeButton = document.createElement('button');
        removeButton.type = 'button';
        removeButton.className = 'qg-import-remove-btn';
        removeButton.title = item.startsGroup ? 'Bỏ nhóm và các câu hỏi con' : 'Bỏ dòng này';
        removeButton.setAttribute('aria-label', removeButton.title);
        removeButton.innerHTML = '<i class="fa fa-trash-o" aria-hidden="true"></i>';
        removeButton.addEventListener('click', () => removeQgroupImportRow(item.rowNumber));
        actionCell.appendChild(removeButton);
        row.appendChild(actionCell);
        body.appendChild(row);
    });

    const totEl = document.getElementById('qgImportTotalCount');
    const valEl = document.getElementById('qgImportValidCount');
    const invEl = document.getElementById('qgImportInvalidCount');
    if (totEl) totEl.textContent = String(qgImportPreviewRows.length);
    if (valEl) valEl.textContent = String(validRows.length);
    if (invEl) invEl.textContent = String(invalidRows.length);
    preview.style.display = qgImportPreviewRows.length > 0 ? 'block' : 'none';
    if (panel) panel.classList.toggle('has-preview', qgImportPreviewRows.length > 0);
    confirmButton.disabled = validRows.length === 0 || validGroups.size === 0 || invalidRows.length > 0;
}

function showQgroupImportError(message) {
    const error = document.getElementById('qgImportError');
    const progress = document.getElementById('qgImportProgress');
    if (error) {
        error.textContent = message;
        error.style.display = 'block';
    }
    if (progress) progress.classList.remove('is-active', 'is-indeterminate');
}

function setQgroupImportProgress(percent, label, indeterminate = false) {
    const progress = document.getElementById('qgImportProgress');
    const progressBar = document.getElementById('qgImportProgressBar');
    const progressLabel = document.getElementById('qgImportProgressLabel');
    const progressPercent = document.getElementById('qgImportProgressPercent');
    if (!progress || !progressBar || !progressLabel || !progressPercent) return;
    const normalizedPercent = Math.max(0, Math.min(100, Math.round(percent)));
    progress.classList.add('is-active');
    progress.classList.toggle('is-indeterminate', indeterminate);
    progressBar.style.width = normalizedPercent + '%';
    progressLabel.textContent = label;
    progressPercent.textContent = indeterminate ? 'Đang xử lý' : normalizedPercent + '%';
}

function resetQgroupImportPreview() {
    const error = document.getElementById('qgImportError');
    const preview = document.getElementById('qgImportPreview');
    const panel = document.querySelector('#impOverlay .imp-panel');
    const confirmButton = document.getElementById('qgImportConfirmButton');
    const progress = document.getElementById('qgImportProgress');
    const warningBanner = document.getElementById('qgImportWarningBanner');
    qgImportPreviewRows = [];
    qgImportExcludedRows.clear();
    lastLoadedQgroupRows = null;
    lastLoadedQgroupHeader = null;
    syncQgroupImportExcludedRows();
    if (error) {
        error.textContent = '';
        error.style.display = 'none';
    }
    if (warningBanner) {
        warningBanner.style.display = 'none';
        warningBanner.innerHTML = '';
    }
    if (preview) preview.style.display = 'none';
    if (panel) panel.classList.remove('has-preview');
    if (progress) progress.classList.remove('is-active', 'is-indeterminate');
    if (confirmButton) confirmButton.disabled = true;
}

function readQgroupImportFile(file) {
    resetQgroupImportPreview();
    const extension = file.name.split('.').pop().toLowerCase();

    if (!['xlsx', 'xls', 'csv'].includes(extension)) {
        showQgroupImportError('Chỉ chấp nhận file .xlsx, .xls hoặc .csv.');
        return;
    }

    if (file.size > 5 * 1024 * 1024) {
        showQgroupImportError('Dung lượng file không được vượt quá 5 MB.');
        return;
    }

    if (typeof XLSX === 'undefined') {
        showQgroupImportError('Không tải được thư viện đọc Excel. Vui lòng tải lại trang.');
        return;
    }

    const reader = new FileReader();
    setQgroupImportProgress(5, 'Đang đọc file...');
    reader.onprogress = event => {
        if (!event.lengthComputable) {
            setQgroupImportProgress(25, 'Đang đọc file...', true);
            return;
        }
        setQgroupImportProgress((event.loaded / event.total) * 45, 'Đang đọc file...');
    };
    reader.onload = function(event) {
        try {
            setQgroupImportProgress(55, 'Đang phân tích cấu trúc...');
            const workbook = 'csv' === extension
                ? XLSX.read(new TextDecoder('utf-8').decode(event.target.result), { type: 'string' })
                : XLSX.read(event.target.result, { type: 'array' });
            const sheet = workbook.Sheets[workbook.SheetNames[0]];
            const rows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: false });
            const header = findQgroupImportHeader(rows);

            if (!header || Object.keys(header.columns).length === 0) {
                showQgroupImportError('Không tìm thấy dòng tiêu đề chuẩn trong 10 dòng đầu.');
                document.getElementById('qgImportProgress')?.classList.remove('is-active');
                return;
            }

            if (header.duplicateColumns.length > 0) {
                showQgroupImportError('Dòng tiêu đề có cột bị lặp: ' + [...new Set(header.duplicateColumns)].join(', ') + '.');
                document.getElementById('qgImportProgress')?.classList.remove('is-active');
                return;
            }

            if (header.missingColumns.length > 0) {
                showQgroupImportError('Thiếu cột bắt buộc: ' + header.missingColumns.join(', ') + '.');
                document.getElementById('qgImportProgress')?.classList.remove('is-active');
                return;
            }

            if (rows.length - header.rowIndex - 1 > 5000) {
                showQgroupImportError('File import không được vượt quá 5.000 dòng dữ liệu.');
                return;
            }

            lastLoadedQgroupRows = rows;
            lastLoadedQgroupHeader = header;
            setQgroupImportProgress(75, 'Đang kiểm tra từng dòng...');
            qgImportPreviewRows = validateQgroupImportRows(rows, header);

            if (qgImportPreviewRows.length === 0) {
                showQgroupImportError('File không có dòng dữ liệu câu hỏi.');
                return;
            }

            renderQgroupImportPreview();
            setQgroupImportProgress(100, 'Đã kiểm tra xong dữ liệu.');
        } catch (error) {
            showQgroupImportError('Không thể đọc file. Vui lòng kiểm tra lại đúng cấu trúc file mẫu.');
        }
    };
    reader.onerror = function() {
        document.getElementById('qgImportProgress')?.classList.remove('is-active');
        showQgroupImportError('Không đọc được file đã chọn.');
    };
    reader.readAsArrayBuffer(file);
}

function initializeQgroupImport() {
    const input = document.getElementById('qgImportFile');
    const dropzone = document.getElementById('qgImportDropzone');
    const fileName = document.getElementById('qgImportFileName');
    const form = document.getElementById('qgImportForm');
    const confirmButton = document.getElementById('qgImportConfirmButton');

    if (!input || !dropzone || !form || !confirmButton) return;

    ['dragenter', 'dragover'].forEach(eventName => {
        dropzone.addEventListener(eventName, event => {
            event.preventDefault();
            dropzone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach(eventName => {
        dropzone.addEventListener(eventName, event => {
            event.preventDefault();
            dropzone.classList.remove('is-dragover');
        });
    });

    dropzone.addEventListener('drop', event => {
        event.preventDefault();
        dropzone.classList.remove('is-dragover');
        const droppedFile = event.dataTransfer?.files?.[0];
        if (!droppedFile) return;
        try {
            const transfer = new DataTransfer();
            transfer.items.add(droppedFile);
            input.files = transfer.files;
        } catch (e) {}
        if (fileName) fileName.textContent = droppedFile.name;
        readQgroupImportFile(droppedFile);
    });

    dropzone.addEventListener('keydown', event => {
        if (!['Enter', ' '].includes(event.key)) return;
        event.preventDefault();
        input.click();
    });

    input.addEventListener('change', event => {
        const file = event.target.files?.[0];
        if (!file) {
            resetQgroupImportPreview();
            return;
        }
        if (fileName) fileName.textContent = file.name;
        readQgroupImportFile(file);
    });

    const subjectSelect = document.getElementById('qgImportSubject');
    if (subjectSelect) {
        subjectSelect.addEventListener('change', () => {
            if (lastLoadedQgroupRows && lastLoadedQgroupHeader) {
                setQgroupImportProgress(75, 'Đang kiểm tra lại theo môn học...');
                qgImportPreviewRows = validateQgroupImportRows(lastLoadedQgroupRows, lastLoadedQgroupHeader);
                renderQgroupImportPreview();
                setQgroupImportProgress(100, 'Đã kiểm tra xong dữ liệu.');
            }
        });
    }

    form.addEventListener('change', event => {
        if (event.target && event.target.name === 'monhoc_id') {
            if (lastLoadedQgroupRows && lastLoadedQgroupHeader) {
                setQgroupImportProgress(75, 'Đang kiểm tra lại theo môn học...');
                qgImportPreviewRows = validateQgroupImportRows(lastLoadedQgroupRows, lastLoadedQgroupHeader);
                renderQgroupImportPreview();
                setQgroupImportProgress(100, 'Đã kiểm tra xong dữ liệu.');
            }
        }
    });

    confirmButton.addEventListener('click', () => {
        const validRows = qgImportPreviewRows.filter(row => row.valid && !row.declarationOnly);
        if (validRows.length === 0) {
            showQgroupImportError('Không có câu hỏi hợp lệ để import.');
            return;
        }
        confirmButton.disabled = true;
        confirmButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang import...';
        setQgroupImportProgress(100, 'Đang gửi và lưu dữ liệu...', true);
        setTimeout(() => form.submit(), 80);
    });
}

function applyQuestionBankSort(sortVal) {
    const url = new URL(window.location.href);
    url.searchParams.set('sort', sortVal);
    url.searchParams.delete('page');
    window.location.href = url.toString();
}

document.addEventListener('DOMContentLoaded', function() {
    const savedMode = localStorage.getItem('qb_view_mode') || 'table';
    switchViewMode(savedMode);

    const groupTable = document.getElementById('qgTableView');
    if (groupTable) {
        groupTable.addEventListener('click', function(event) {
            const button = event.target.closest('.qg-description-toggle');
            if (!button) return;

            const description = button.closest('.qg-group-main');
            const expanded = button.getAttribute('aria-expanded') !== 'true';
            description.querySelector('.qg-description-preview').hidden = expanded;
            description.querySelector('.qg-description-full').hidden = !expanded;
            button.setAttribute('aria-expanded', String(expanded));
            button.setAttribute('aria-label', expanded ? 'Thu gọn nội dung nhóm câu hỏi' : 'Xem toàn bộ nội dung nhóm câu hỏi');
            button.textContent = expanded ? 'Thu gọn' : '…';
        });
    }

    const qbSort = document.getElementById('qbSortSelect');
    if (qbSort) {
        qbSort.addEventListener('change', function() {
            applyQuestionBankSort(this.value);
        });
    }

    const qgSort = document.getElementById('qgSortSelect');
    if (qgSort) {
        qgSort.addEventListener('change', function() {
            applyQuestionBankSort(this.value);
        });
    }
});
</script>
@endsection
