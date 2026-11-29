@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('hide_top_errors', true)
@section('content')
@include('trungtam.reports._layout')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

<style>
.ticket-page .rpt-btn-primary {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
}

.ticket-page .ticket-stats {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    margin-bottom: 20px;
}

.ticket-page .ticket-stat {
    align-items: center;
    display: flex;
    gap: 14px;
    padding: 16px 20px;
    text-align: left;
}

.ticket-page .ticket-stat-icon {
    align-items: center;
    border-radius: 14px;
    display: inline-flex;
    font-size: 18px;
    height: 48px;
    justify-content: center;
    width: 48px;
}

.ticket-page .ticket-stat-icon--total { background: #fce7f3; color: #be123c; }
.ticket-page .ticket-stat-icon--open { background: #fff7ed; color: #ea580c; }
.ticket-page .ticket-stat-icon--resolved { background: #ecfdf5; color: #10b981; }

.ticket-page .ticket-stat .rpt-num {
    color: #0f172a !important;
    font-size: 24px;
    font-weight: 900;
}

.ticket-page .ticket-stat .rpt-lbl {
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: .4px;
    margin-top: 3px;
}

.ticket-page .ticket-create-heading {
    align-items: center;
    color: #0f172a;
    display: flex;
    font-family: Inter, sans-serif;
    font-size: 15px;
    font-weight: 800;
    gap: 8px;
    margin: 0 0 14px;
}

.ticket-page .ticket-create-heading i { color: var(--primary-color, #1E3A8A); }

.ticket-page .ticket-create-field label {
    color: #475569 !important;
    font-family: Inter, sans-serif;
    font-size: 12px !important;
    font-weight: 700 !important;
    margin-bottom: 6px !important;
}

.ticket-page .ticket-create-field input {
    background: #fff;
    border: 1.5px solid #e2e8f0 !important;
    border-radius: 12px !important;
    color: #1e293b;
    font-family: Inter, sans-serif;
    font-size: 13px !important;
    font-weight: 600;
    padding: 0 14px !important;
}

.ticket-page .ticket-student-picker {
    position: relative;
}

.ticket-page .ticket-student-picker [data-student-search] {
    box-sizing: border-box !important;
    display: block;
    height: 42px !important;
    line-height: 1.5 !important;
    min-height: 42px !important;
    width: 100%;
}

.ticket-page .ticket-student-picker [data-student-value] {
    display: none !important;
}

.ticket-page .ticket-student-results {
    background: #fff;
    border: 1px solid #dbe4f0;
    border-radius: 12px;
    box-shadow: 0 12px 24px rgba(15, 23, 42, .14);
    left: 0;
    margin-top: 6px;
    max-height: 220px;
    overflow-y: auto;
    padding: 6px;
    position: absolute;
    right: 0;
    top: 100%;
    z-index: 60;
}

.ticket-page .ticket-student-option {
    background: transparent;
    border: 0;
    border-radius: 8px;
    color: #1e293b;
    cursor: pointer;
    display: block;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 10px 12px;
    text-align: left;
    width: 100%;
}

.ticket-page .ticket-student-option:hover,
.ticket-page .ticket-student-option:focus {
    background: #fef2f2;
    color: var(--primary-color);
    outline: none;
}

.ticket-page .ticket-student-option small {
    color: #94a3b8;
    display: block;
    font-size: 11px;
    font-weight: 500;
    margin-top: 2px;
}

.ticket-page .ticket-student-empty {
    color: #64748b;
    font-size: 12px;
    padding: 10px 12px;
}

.ticket-page .ticket-student-error {
    color: #dc2626;
    display: block;
    font-size: 11px;
    font-weight: 600;
    line-height: 16px;
    margin-top: 4px;
}

.ticket-page .ticket-student-error[hidden] {
    display: none !important;
}

.ticket-page .ticket-field-error {
    color: #dc2626;
    display: block;
    font-size: 11px;
    font-weight: 600;
    line-height: 16px;
    margin-top: 4px;
}

.ticket-page .ticket-field-error[hidden] {
    display: none !important;
}

.ticket-page .ticket-create-form [aria-invalid="true"],
#ticketEditModal [aria-invalid="true"] {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, .1) !important;
}

.ticket-page .ticket-create-field input:not([aria-invalid="true"]):hover,
.ticket-page .ticket-filter-item input:hover,
#ticketEditModal .form-control:not([aria-invalid="true"]):hover {
    border-color: #94a3b8 !important;
}

.ticket-page .ticket-create-field input:not([aria-invalid="true"]):focus,
.ticket-page .ticket-filter-item input:focus,
#ticketEditModal .form-control:not([aria-invalid="true"]):focus {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .14) !important;
    outline: 0;
}

.ticket-page .ticket-total-count {
    color: var(--primary-color);
}

.ticket-page .ticket-create-section {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
    overflow: visible;
    padding: 18px;
}

.ticket-page .ticket-create-form input,
.ticket-page .ticket-filter-form input[type="date"] {
    box-sizing: border-box;
    height: 42px;
}

.ticket-page .ticket-create-form {
    align-items: flex-start;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.ticket-page .ticket-create-field {
    flex: 1;
    min-width: 200px;
}

.ticket-page .ticket-create-field:first-child {
    min-width: 280px;
}

.ticket-page .ticket-create-action {
    display: flex;
    align-items: flex-end;
    padding-top: 25px;
}

.ticket-page .ticket-create-submit {
    align-items: center;
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
    border: 0;
    border-radius: 10px;
    box-sizing: border-box;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
    color: #fff;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 6px;
    height: 42px;
    justify-content: center;
    margin: 0;
    padding: 0 16px;
    white-space: nowrap;
}

.ticket-page .ticket-create-submit:hover {
    color: #fff;
    opacity: 0.9;
    transform: translateY(-1px);
}

.ticket-page .select2-container--default .select2-selection--single {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    height: 42px;
}

.ticket-page .select2-container--default .select2-selection--single .select2-selection__rendered {
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    line-height: 40px;
    color: #334155;
    padding-left: 10px;
}

.ticket-page .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
}

.ticket-page .select2-container--default .select2-selection--single .select2-selection__placeholder {
    color: #94a3b8;
}

.ticket-page .select2-dropdown {
    border-color: #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
}

.ticket-page .ticket-filter-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
    margin-bottom: 16px;
    overflow: hidden;
}
.ticket-page .ticket-filter-card:not(.is-collapsed) {
    overflow: visible;
    position: relative;
    z-index: 2;
}

.ticket-page .ticket-filter-toggle {
    align-items: center;
    background: transparent;
    border: 0;
    color: #0f172a;
    cursor: pointer;
    display: flex;
    font-family: Inter, sans-serif;
    font-size: 14px;
    font-weight: 800;
    gap: 10px;
    justify-content: space-between;
    padding: 16px 18px;
    text-align: left;
    width: 100%;
}

.ticket-page .ticket-filter-toggle > span:first-child {
    align-items: center;
    display: inline-flex;
    gap: 10px;
}

.ticket-page .ticket-filter-toggle .ticket-filter-icon {
    align-items: center;
    background: var(--primary-color, #1E3A8A);
    border-radius: 10px;
    box-shadow: 0 6px 12px rgba(var(--primary-rgb, 30, 58, 138), .18);
    color: #fff;
    display: inline-flex;
    height: 32px;
    justify-content: center;
    width: 32px;
}

.ticket-page .ticket-filter-toggle .ticket-filter-icon i {
    font-size: 14px;
}

.ticket-page .ticket-filter-toggle .ticket-filter-chevron {
    color: #94a3b8;
    transition: transform .2s ease;
}

.ticket-page .ticket-filter-card.is-collapsed .ticket-filter-chevron {
    transform: rotate(-90deg);
}

.ticket-page .ticket-filter-content {
    border-top: 1px solid #f1f5f9;
    padding: 14px 18px 18px;
}

.ticket-page .ticket-filter-card.is-collapsed .ticket-filter-content {
    display: none;
}

.ticket-page .ticket-filter-form {
    flex-wrap: wrap;
    gap: 12px;
    align-items: flex-start;
    background: transparent;
    border: 0;
    margin: 0 !important;
    padding: 0;
}

.ticket-page .ticket-filter-item {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 140px;
}

.ticket-page .ticket-filter-item label {
    font-family: Inter, sans-serif;
    font-size: 12px;
    font-weight: 700;
    color: #64748b;
    margin: 0;
}

.ticket-page .ticket-filter-item .center-form-select__button {
    margin: 0;
}

.ticket-page .ticket-filter-item input,
.ticket-page .ticket-filter-item select {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    color: #1e293b;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    height: 42px;
    padding: 0 14px;
}

.ticket-page .ticket-filter-item select {
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2394a3b8' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
    background-position: right 12px center;
    background-repeat: no-repeat;
    background-size: 16px;
    padding-right: 36px;
}

.ticket-page .ticket-filter-error {
    color: #dc2626;
    font-family: Inter, sans-serif;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.4;
}

.ticket-page .ticket-filter-error[hidden] {
    display: none;
}

.ticket-page .ticket-filter-item .center-form-date-visible[aria-invalid="true"] {
    border-color: #dc2626 !important;
    box-shadow: 0 0 0 3px rgba(220, 38, 38, .1);
}

.ticket-page .ticket-filter-search {
    flex: 1;
    min-width: 180px;
}

.ticket-page .ticket-filter-actions {
    display: flex;
    gap: 8px;
    align-items: stretch;
    align-self: flex-start;
    margin-left: auto;
    margin-top: 29px;
}

.ticket-page .ticket-filter-actions .rpt-btn,
.ticket-page .ticket-filter-actions a.rpt-btn {
    -webkit-appearance: none;
    appearance: none;
    align-items: center;
    box-sizing: border-box;
    display: inline-flex;
    font-size: 13px;
    font-weight: 700;
    gap: 8px;
    height: 42px;
    justify-content: center;
    line-height: 1;
    margin: 0;
    min-width: 92px;
    padding: 0 16px;
    text-decoration: none;
    transform: none;
    vertical-align: middle;
}

.ticket-page .ticket-filter-actions .rpt-btn-primary,
.ticket-page .ticket-filter-actions .rpt-btn-primary:hover,
.ticket-page .ticket-filter-actions .rpt-btn-primary:focus {
    border: 1.5px solid var(--primary-color, #1E3A8A);
    transform: none;
}

.ticket-page .ticket-filter-actions .rpt-btn-secondary,
.ticket-page .ticket-filter-actions a.rpt-btn-secondary {
    background: #f8fafc;
    border: 1.5px solid #cbd5e1;
    color: #334155;
}

.ticket-page .ticket-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}

.ticket-page .ticket-actions form {
    display: inline;
    margin: 0;
}

.ticket-page .ticket-actions button {
    width: 32px;
    height: 32px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all .15s ease;
    padding: 0;
    line-height: 1;
}

.ticket-page .ticket-actions .ticket-btn-resolve {
    background: #ecfdf5;
    color: #059669;
}

.ticket-page .ticket-actions .ticket-btn-resolve:hover {
    background: #d1fae5;
    color: #047857;
    transform: translateY(-1px);
}

.ticket-page .ticket-actions .ticket-btn-reopen {
    background: #fff7ed;
    color: #ea580c;
}

.ticket-page .ticket-actions .ticket-btn-reopen:hover {
    background: #ffedd5;
    color: #c2410c;
    transform: translateY(-1px);
}

.ticket-page .ticket-actions .ticket-btn-edit {
    background: #fef3c7;
    color: #d97706;
}

.ticket-page .ticket-actions .ticket-btn-edit:hover {
    background: #fde68a;
    color: #b45309;
    transform: translateY(-1px);
}

.ticket-page .ticket-actions .ticket-btn-delete {
    background: #fef2f2;
    color: #ef4444;
}

.ticket-page .ticket-actions .ticket-btn-delete:hover {
    background: #fee2e2;
    color: #b91c1c;
    transform: translateY(-1px);
}

.ticket-page .ticket-table-panel {
    border-radius: 16px;
    padding: 0;
}

.ticket-page .ticket-table-wrap {
    border: 0;
    border-radius: 16px;
}

.ticket-page .center-data-table-scroll-hint {
    background: #f8fafc;
    border-bottom: 1px solid #e2e8f0;
    margin: 0;
    padding: 10px 12px;
}

.ticket-page .ticket-table {
    font-family: Inter, sans-serif;
}

.ticket-page .ticket-table th,
.ticket-page .ticket-table td {
    padding: 12px 10px;
}

.ticket-page .ticket-table th:nth-child(1) { width: 4%; }
.ticket-page .ticket-table th:nth-child(2) { width: 7%; }
.ticket-page .ticket-table th:nth-child(3) { width: 8%; }
.ticket-page .ticket-table th:nth-child(4) { width: 10%; }
.ticket-page .ticket-table th:nth-child(5) { width: 11%; }
.ticket-page .ticket-table th:nth-child(6) { width: 9%; }
.ticket-page .ticket-table th:nth-child(7),
.ticket-page .ticket-table th:nth-child(9) { width: 9%; }
.ticket-page .ticket-table th:nth-child(8),
.ticket-page .ticket-table th:nth-child(10) { width: 11%; }
.ticket-page .ticket-table th:nth-child(11) { width: 11%; }

.ticket-page .ticket-table td:not(:nth-child(6)):not(:last-child):not(.ticket-date-cell) {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ticket-page .ticket-date-cell {
    overflow-wrap: normal;
    white-space: normal;
}

.ticket-page .ticket-table .ticket-actions { gap: 4px; }
.ticket-page .ticket-table .ticket-actions button { height: 30px; width: 30px; }
.ticket-page .ticket-table .rpt-badge { white-space: nowrap; }

.ticket-page .ticket-actions {
    flex-wrap: nowrap;
}

.ticket-modal-overlay {
    align-items: center;
    background: rgba(15, 23, 42, 0.55);
    display: none;
    inset: 0;
    justify-content: center;
    padding: 24px 16px;
    position: fixed;
    z-index: 10050;
}

.ticket-modal-overlay.is-open {
    display: flex;
}

.ticket-modal-card {
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 24px 64px rgba(15, 23, 42, 0.28);
    max-height: calc(100vh - 48px);
    max-width: 520px;
    overflow: visible;
    width: 100%;
}

.ticket-modal-card.ticket-modal-card-sm {
    max-width: 420px;
    overflow: hidden;
}

.ticket-modal-card .modal-header {
    border-bottom: 1px solid #e2e8f0;
    padding: 14px 18px;
}

.ticket-modal-card .modal-title {
    font-size: 16px;
    font-weight: 700;
    color: #1e293b;
}

.ticket-modal-card .modal-body {
    padding: 16px 18px;
}

.ticket-modal-card .modal-footer {
    border-top: 1px solid #e2e8f0;
    padding: 12px 18px;
}

.ticket-modal-card .form-group label {
    font-size: 11px;
    font-weight: 600;
    color: #64748b;
}

.ticket-modal-card .form-control {
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 12px;
    height: 36px;
}

.ticket-modal-card textarea.form-control {
    height: auto;
    min-height: 72px;
}

body.ticket-modal-open {
    overflow: hidden;
}

.ticket-modal-overlay .select2-container {
    z-index: 10051;
}

.ticket-modal-overlay .select2-dropdown {
    z-index: 10052;
}

#ticketEditModal .ticket-modal-card {
    border-radius: 18px;
    box-shadow: 0 24px 64px rgba(15, 23, 42, .28);
    max-width: 520px;
    overflow: hidden;
}

#ticketEditModal .modal-header {
    align-items: center;
    background: #fff !important;
    border-bottom: 1px solid #e2e8f0 !important;
    display: flex !important;
    gap: 10px;
    padding: 20px !important;
}

#ticketEditModal .ticket-edit-icon {
    align-items: center;
    color: var(--primary-color, #1E3A8A);
    display: inline-flex;
    font-size: 17px;
    justify-content: center;
}

#ticketEditModal .modal-title {
    color: #0f172a !important;
    flex: 1;
    font-family: Inter, sans-serif;
    font-size: 18px !important;
    font-weight: 800 !important;
    margin: 0 !important;
}

#ticketEditModal .ticket-modal-close {
    align-items: center;
    background: #f1f5f9;
    border: 0;
    border-radius: 50%;
    color: #64748b !important;
    display: inline-flex;
    font-size: 20px;
    height: 32px;
    justify-content: center;
    line-height: 1;
    opacity: 1;
    padding: 0;
    text-shadow: none;
    width: 32px;
}

#ticketEditModal .modal-body {
    padding: 20px;
}

#ticketEditModal .form-group {
    margin-bottom: 16px;
}

#ticketEditModal .form-group label {
    color: #475569;
    display: block;
    font-family: Inter, sans-serif;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 6px;
}

#ticketEditModal .form-control {
    background: #fff;
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    box-shadow: none;
    color: #1e293b;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    height: 42px;
    padding: 0 14px;
}

#ticketEditModal textarea.form-control {
    height: 96px;
    min-height: 96px;
    padding: 12px 14px;
    resize: vertical;
}

#ticketEditModal .form-control:focus {
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), .12);
}

#ticketEditModal .ticket-student-picker {
    position: relative;
}

#ticketEditModal .ticket-student-results {
    background: #fff;
    border: 1px solid #dbe4f0;
    border-radius: 12px;
    box-shadow: 0 12px 24px rgba(15, 23, 42, .14);
    left: 0;
    margin-top: 6px;
    max-height: 220px;
    overflow-y: auto;
    padding: 6px;
    position: absolute;
    right: 0;
    top: 100%;
    z-index: 10053;
}

#ticketEditModal .ticket-student-option {
    background: transparent;
    border: 0;
    border-radius: 8px;
    color: #1e293b;
    cursor: pointer;
    display: block;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    padding: 10px 12px;
    text-align: left;
    width: 100%;
}

#ticketEditModal .ticket-student-option:hover,
#ticketEditModal .ticket-student-option:focus {
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    outline: none;
}

#ticketEditModal .ticket-student-option small {
    color: #94a3b8;
    display: block;
    font-size: 11px;
    font-weight: 500;
    margin-top: 2px;
}

#ticketEditModal .ticket-student-empty {
    color: #64748b;
    font-size: 12px;
    padding: 10px 12px;
}

#ticketEditModal .ticket-student-error {
    color: #dc2626;
    display: block;
    font-size: 11px;
    font-weight: 600;
    line-height: 16px;
    margin-top: 4px;
}

#ticketEditModal .ticket-student-error[hidden] {
    display: none !important;
}

#ticketEditModal .select2-container {
    width: 100% !important;
}

#ticketEditModal .select2-container--default .select2-selection--single {
    border: 1.5px solid #e2e8f0;
    border-radius: 12px;
    height: 42px;
}

#ticketEditModal .select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #1e293b;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 600;
    line-height: 40px;
    padding-left: 14px;
}

#ticketEditModal .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 40px;
}

#ticketEditModal .modal-footer {
    align-items: center;
    background: #f8fafc !important;
    border-top: 1px solid #e2e8f0 !important;
    display: flex !important;
    gap: 10px;
    justify-content: flex-end;
    padding: 14px 20px !important;
}

#ticketEditModal .modal-footer .btn {
    align-items: center;
    border-radius: 10px;
    box-sizing: border-box;
    display: inline-flex;
    font-family: Inter, sans-serif;
    font-size: 13px;
    font-weight: 700;
    gap: 7px;
    height: 40px;
    justify-content: center;
    line-height: 1;
    min-width: 78px;
    padding: 0 18px;
}

#ticketEditModal .ticket-modal-cancel {
    background: #fff !important;
    border: 1px solid #e2e8f0 !important;
    color: #475569 !important;
}

#ticketEditModal .ticket-modal-cancel:hover {
    background: #f8fafc !important;
    border-color: #cbd5e1 !important;
    color: #1e293b !important;
}

#ticketEditModal .ticket-modal-submit {
    background: linear-gradient(135deg, var(--primary-dark, #5f1414), var(--primary-color, #1E3A8A)) !important;
    border: 0 !important;
    box-shadow: 0 4px 12px rgba(var(--primary-rgb, 30, 58, 138), .22);
    color: #fff !important;
}

#ticketEditModal .ticket-modal-submit:hover {
    color: #fff !important;
    opacity: .92;
    transform: translateY(-1px);
}

#ticketDeleteModal .ticket-modal-card {
    border-radius: 14px;
    box-shadow: 0 20px 50px rgba(15, 23, 42, .25);
    max-width: 440px;
}

#ticketDeleteModal .modal-header {
    align-items: center;
    background: #fff !important;
    border-bottom: 0;
    display: flex;
    gap: 10px;
    padding: 18px 20px 12px;
}

#ticketDeleteModal .ticket-confirm-icon {
    align-items: center;
    background: #fff1f2;
    border-radius: 50%;
    color: #be123c;
    display: inline-flex;
    flex: 0 0 auto;
    height: 32px;
    justify-content: center;
    width: 32px;
}

#ticketDeleteModal .modal-title {
    color: #172033 !important;
    font-size: 16px;
    font-weight: 700;
    margin: 0;
}

#ticketDeleteModal .modal-body {
    color: #64748b;
    font-family: Inter, sans-serif;
    font-size: 13px;
    line-height: 1.6;
    padding: 0 20px 18px;
}

#ticketDeleteModal #ticketDeleteMessage {
    color: #475569;
    font-weight: 400;
    overflow-wrap: anywhere;
}

#ticketDeleteModal .modal-footer {
    align-items: center;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    display: flex;
    gap: 8px;
    justify-content: flex-end;
    padding: 12px 20px;
}

#ticketDeleteModal .modal-footer .btn {
    align-items: center;
    border-radius: 8px;
    display: inline-flex;
    font-family: inherit;
    font-size: 12px;
    font-weight: 600;
    gap: 0;
    height: 34px;
    justify-content: center;
    line-height: 1;
    padding: 0 13px;
}

#ticketDeleteModal .modal-footer .btn-default {
    background: #fff;
    border: 1px solid #cbd5e1;
    color: #475569;
}

#ticketDeleteModal .modal-footer .btn-danger {
    background: var(--primary-color, #1E3A8A);
    border: 1px solid var(--primary-color, #1E3A8A);
    color: #fff;
}

@media (max-width: 1199px) {
    .ticket-page .ticket-table {
        min-width: 1280px !important;
    }
}

@media (min-width: 768px) and (max-width: 1199px) {
    .ticket-page .ticket-create-form {
        align-items: end;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .ticket-page .ticket-create-field,
    .ticket-page .ticket-create-field:first-child {
        min-width: 0;
    }
    .ticket-page .ticket-create-action {
        padding-top: 0;
    }
    .ticket-page .ticket-create-submit {
        width: 100%;
    }
    .ticket-page .ticket-filter-form {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
    }
    .ticket-page .ticket-filter-item,
    .ticket-page .ticket-filter-search {
        min-width: 0;
    }
    .ticket-page .ticket-filter-actions {
        grid-column: 1 / -1;
        justify-content: flex-end;
        margin-left: 0;
        margin-top: 0;
    }
}

@media (max-width: 767px) {
    .ticket-page {
        box-sizing: border-box;
        float: none !important;
        max-width: none;
        padding: 0 12px;
        width: 100% !important;
    }
    .rpt-stats {
        grid-template-columns: 1fr !important;
    }
    .ticket-page .ticket-filter-content {
        padding: 14px;
    }
    .ticket-create-form,
    .ticket-filter-form {
        align-items: stretch !important;
        flex-direction: column;
    }
    .ticket-create-field,
    .ticket-create-action,
    .ticket-filter-item,
    .ticket-create-form button {
        min-width: 0 !important;
        width: 100%;
    }
    .ticket-create-field {
        flex: 0 0 auto !important;
    }
    .ticket-page .ticket-filter-actions {
        margin-left: 0;
        margin-top: 0;
        width: 100%;
    }
    .ticket-page .ticket-filter-actions .rpt-btn,
    .ticket-page .ticket-filter-actions a.rpt-btn {
        flex: 1 1 0;
        min-width: 0 !important;
        width: auto;
    }
}
</style>

<div class="col-md-12 ticket-page">
    <x-center.page-header
        title="Ticket vận hành"
        description="Tạo và theo dõi ticket gắn học viên cần xử lý."
        icon="fa-ticket"
    />

    @if(session('success'))
        <div class="alert alert-success" style="border-radius:10px;font-size:13px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
            {{ session('error') }}
        </div>
    @endif

    @php
        $ticketGeneralErrors = collect($errors->getBag('default')->messages())
            ->except(['created_from', 'created_to', 'resolved_from', 'resolved_to'])
            ->flatten();
        $hasTicketFilterDateError = $errors->has('created_from') || $errors->has('created_to')
            || $errors->has('resolved_from') || $errors->has('resolved_to');
    @endphp

    @if($ticketGeneralErrors->isNotEmpty())
        <div class="alert alert-danger" style="border-radius:10px;font-size:13px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($ticketGeneralErrors as $errorMessage)
                    <li>{{ $errorMessage }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div id="ticket-filter-results">
    <div class="rpt-stats ticket-stats">
        <div class="rpt-stat ticket-stat">
            <span class="ticket-stat-icon ticket-stat-icon--total"><i class="fa fa-ticket"></i></span>
            <div>
                <div class="rpt-num ticket-total-count">{{ ($statusCounts[$statusOpen] ?? 0) + ($statusCounts[$statusResolved] ?? 0) }}</div>
                <div class="rpt-lbl">Tổng ticket</div>
            </div>
        </div>
        <div class="rpt-stat ticket-stat">
            <span class="ticket-stat-icon ticket-stat-icon--open"><i class="fa fa-clock-o"></i></span>
            <div>
                <div class="rpt-num">{{ $statusCounts[$statusOpen] ?? 0 }}</div>
                <div class="rpt-lbl">{{ $statusLabels[$statusOpen] }}</div>
            </div>
        </div>
        <div class="rpt-stat ticket-stat">
            <span class="ticket-stat-icon ticket-stat-icon--resolved"><i class="fa fa-check"></i></span>
            <div>
                <div class="rpt-num">{{ $statusCounts[$statusResolved] ?? 0 }}</div>
                <div class="rpt-lbl">{{ $statusLabels[$statusResolved] }}</div>
            </div>
        </div>
    </div>

    <div class="rpt-section ticket-create-section" style="margin-bottom:16px;">
        <h5 class="ticket-create-heading"><i class="fa fa-plus-circle"></i> Tạo ticket mới</h5>
        <form method="POST" action="{{ route('ad.center.ticket.store') }}" class="ticket-create-form" novalidate>
            @csrf
            <div class="ticket-create-field">
                <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">Học viên *</label>
                <div class="ticket-student-picker" data-student-picker>
                    <input type="search" class="form-control" data-student-search autocomplete="off"
                        placeholder="Nhập tên, mã SV hoặc email để tìm"
                        value="{{ $oldStudent && !old('_edit_id') ? $oldStudent->masv . ' — ' . trim(($oldStudent->hodem ?? '') . ' ' . ($oldStudent->ten ?? '')) : '' }}">
                    <input type="hidden" id="ticket_create_masv" name="masv" data-student-value data-ticket-required value="{{ $oldStudent && !old('_edit_id') ? $oldStudent->masv : '' }}">
                    <div class="ticket-student-results" data-student-results hidden></div>
                    <small class="ticket-student-error" data-ticket-error="ticket_create_masv" hidden>Vui lòng chọn học viên.</small>
                </div>
            </div>
            <div class="ticket-create-field">
                <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">Tiêu đề *</label>
                <input type="text" id="ticket_create_title" name="title" data-ticket-required value="{{ old('_edit_id') ? '' : old('title') }}" placeholder="Nội dung cần xử lý..."
                    style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:7px 10px;font-size:12px;">
                <small class="ticket-field-error" data-ticket-error="ticket_create_title" hidden>Vui lòng nhập tiêu đề ticket.</small>
            </div>
            <div class="ticket-create-field">
                <label style="font-size:11px;font-weight:600;color:#64748b;display:block;margin-bottom:4px;">Mô tả</label>
                <input type="text" name="description" value="{{ old('_edit_id') ? '' : old('description') }}" placeholder="Chi tiết thêm (tùy chọn)..."
                    style="width:100%;border:1px solid #e2e8f0;border-radius:8px;padding:7px 10px;font-size:12px;">
            </div>
            <div class="ticket-create-action">
                <button type="submit" class="ticket-create-submit">
                    <i class="fa fa-plus"></i> Tạo ticket
                </button>
            </div>
        </form>
    </div>

    <div class="ticket-filter-card {{ $hasTicketFilterDateError ? '' : 'is-collapsed' }}" id="ticketFilterCard">
        <button type="button" class="ticket-filter-toggle" id="ticketFilterToggle" aria-controls="ticketFilterContent" aria-expanded="{{ $hasTicketFilterDateError ? 'true' : 'false' }}">
            <span><span class="ticket-filter-icon"><i class="fa fa-sliders"></i></span> Bộ lọc nâng cao</span>
            <i class="fa fa-chevron-down ticket-filter-chevron"></i>
        </button>
        <div class="ticket-filter-content" id="ticketFilterContent">
    <form method="GET" action="{{ route('ad.center.ticket.index') }}" class="rpt-filters ticket-filter-form">
        <div class="ticket-filter-item">
            <label for="ticket-filter-status">Trạng thái</label>
            <x-center.form-select id="ticket-filter-status" name="trang_thai" :options="$ticketStatusSelectOptions" :selected="$filters['trang_thai'] ?? ''" placeholder="Tất cả" />
        </div>
        <div class="ticket-filter-item">
            <label for="ticket-created-from">Ngày tạo từ</label>
            <x-center.form-date id="ticket-created-from" name="created_from" :value="old('created_from', $filters['created_from'] ?? '')" label="Ngày tạo từ" />
            <span class="ticket-filter-error" id="ticket-created-from-error" data-ticket-filter-error="created_from" role="alert" @unless($errors->has('created_from')) hidden @endunless>{{ $errors->first('created_from') }}</span>
        </div>
        <div class="ticket-filter-item">
            <label for="ticket-created-to">Ngày tạo đến</label>
            <x-center.form-date id="ticket-created-to" name="created_to" :value="old('created_to', $filters['created_to'] ?? '')" label="Ngày tạo đến" />
            <span class="ticket-filter-error" id="ticket-created-to-error" data-ticket-filter-error="created_to" role="alert" @unless($errors->has('created_to')) hidden @endunless>{{ $errors->first('created_to') }}</span>
        </div>
        <div class="ticket-filter-item">
            <label for="ticket-resolved-from">Ngày xử lý từ</label>
            <x-center.form-date id="ticket-resolved-from" name="resolved_from" :value="old('resolved_from', $filters['resolved_from'] ?? '')" label="Ngày xử lý từ" />
            <span class="ticket-filter-error" id="ticket-resolved-from-error" data-ticket-filter-error="resolved_from" role="alert" @unless($errors->has('resolved_from')) hidden @endunless>{{ $errors->first('resolved_from') }}</span>
        </div>
        <div class="ticket-filter-item">
            <label for="ticket-resolved-to">Ngày xử lý đến</label>
            <x-center.form-date id="ticket-resolved-to" name="resolved_to" :value="old('resolved_to', $filters['resolved_to'] ?? '')" label="Ngày xử lý đến" />
            <span class="ticket-filter-error" id="ticket-resolved-to-error" data-ticket-filter-error="resolved_to" role="alert" @unless($errors->has('resolved_to')) hidden @endunless>{{ $errors->first('resolved_to') }}</span>
        </div>
        <div class="ticket-filter-item ticket-filter-search">
            <label>Tìm kiếm</label>
            <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Tìm mã HV, tiêu đề, tên HV...">
        </div>
        <div class="ticket-filter-actions">
            <button type="submit" class="rpt-btn rpt-btn-primary"><i class="fa fa-filter"></i> Lọc</button>
            <a href="{{ route('ad.center.ticket.index') }}" class="rpt-btn rpt-btn-secondary"><i class="fa fa-refresh"></i> Đặt lại</a>
        </div>
    </form>
        </div>
    </div>

    <div class="center-data-table-panel ticket-table-panel">
        @if($rows->isEmpty())
            <div class="rpt-empty"><i class="fa fa-inbox"></i> Chưa có ticket nào.</div>
        @else
            <div class="center-data-table-scroll-hint" role="status">
                <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ thông tin bảng
            </div>
            <x-center.data-table min-width="1080" label="Danh sách ticket vận hành" table-class="ticket-table" wrapper-class="ticket-table-wrap">
                <x-slot:head>
                    <tr>
                        <th>ID</th>
                        <th>Mã HV</th>
                        <th>Họ tên HV</th>
                        <th>Tiêu đề</th>
                        <th>Mô tả</th>
                        <th>Trạng thái</th>
                        <th>Người tạo</th>
                        <th>Ngày tạo</th>
                        <th>Người xử lý</th>
                        <th>Ngày xử lý</th>
                        <th>Thao tác</th>
                    </tr>
                </x-slot:head>
                    @foreach($rows as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td style="font-weight:600;">{{ $ticket->masv }}</td>
                            <td>{{ $ticket->student_name !== '' ? $ticket->student_name : '—' }}</td>
                            <td>{{ $ticket->title }}</td>
                            <td style="max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;" title="{{ $ticket->description }}">{{ $ticket->description }}</td>
                            <td>
                                <span class="rpt-badge {{ $statusBadgeClasses[$ticket->trang_thai] ?? '' }}">
                                    {{ $statusLabels[$ticket->trang_thai] ?? $ticket->trang_thai }}
                                </span>
                            </td>
                            <td>{{ $ticket->created_by }}</td>
                            <td class="ticket-date-cell">{{ $ticket->created_at_display }}</td>
                            <td>{{ $ticket->resolved_by ?? '—' }}</td>
                            <td class="ticket-date-cell">{{ $ticket->resolved_at_display }}</td>
                            <td>
                                <div class="ticket-actions">
                                    <form method="POST" action="{{ route('ad.center.ticket.toggle', $ticket->id) }}">
                                        @csrf
                                        @if($ticket->trang_thai === $statusOpen)
                                            <button type="submit" class="ticket-btn-resolve" title="Đánh dấu đã xử lý">
                                                <i class="fa fa-check"></i>
                                            </button>
                                        @else
                                            <button type="submit" class="ticket-btn-reopen" title="Hoàn tác về chưa xử lý">
                                                <i class="fa fa-undo"></i>
                                            </button>
                                        @endif
                                    </form>
                                    <button type="button"
                                        class="ticket-btn-edit"
                                        title="Sửa"
                                        data-id="{{ $ticket->id }}"
                                        data-masv="{{ e($ticket->masv) }}"
                                        data-student-name="{{ e($ticket->student_name) }}"
                                        data-student-email="{{ e($ticket->student_email) }}"
                                        data-title="{{ e($ticket->title) }}"
                                        data-description="{{ e($ticket->description) }}"
                                        data-update-url="{{ route('ad.center.ticket.update', $ticket->id) }}">
                                        <i class="fa fa-pencil"></i>
                                    </button>
                                    <button type="button"
                                        class="ticket-btn-delete"
                                        title="Xóa"
                                        data-id="{{ $ticket->id }}"
                                        data-title="{{ e($ticket->title) }}"
                                        data-delete-url="{{ route('ad.center.ticket.destroy', $ticket->id) }}">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
            </x-center.data-table>
        @endif
    </div>

    @if(!$rows->isEmpty())
        @include('center.partials.center_pagination', ['paginator' => $rows, 'itemLabel' => 'ticket'])
    @endif
    </div>
</div>

<div class="ticket-modal-overlay" id="ticketEditModal" role="dialog" aria-labelledby="ticketEditModalLabel" aria-modal="true">
    <div class="ticket-modal-card">
        <form id="ticketEditForm" method="POST" action="" novalidate>
            @csrf
            <input type="hidden" name="_edit_id" id="ticketEditId" value="{{ old('_edit_id') }}">
            <div class="modal-header">
                <span class="ticket-edit-icon"><i class="fa fa-pencil-square-o"></i></span>
                <h4 class="modal-title" id="ticketEditModalLabel">Sửa ticket</h4>
                <button type="button" class="close ticket-modal-close" aria-label="Đóng"><span aria-hidden="true">&times;</span></button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Học viên *</label>
                    <div class="ticket-student-picker" data-student-picker>
                        <input type="search" class="form-control" data-student-search autocomplete="off"
                            placeholder="Nhập tên, mã SV hoặc email để tìm"
                            value="{{ old('_edit_id') && $oldStudent ? $oldStudent->masv . ' — ' . trim(($oldStudent->hodem ?? '') . ' ' . ($oldStudent->ten ?? '')) : '' }}">
                        <input type="hidden" id="ticket_edit_masv" name="masv" data-student-value data-ticket-required value="{{ old('_edit_id') && $oldStudent ? $oldStudent->masv : '' }}">
                        <div class="ticket-student-results" data-student-results hidden></div>
                        <small class="ticket-student-error" data-ticket-error="ticket_edit_masv" hidden>Vui lòng chọn học viên.</small>
                    </div>
                </div>
                <div class="form-group">
                    <label>Tiêu đề *</label>
                    <input type="text" id="ticketEditTitle" name="title" class="form-control" data-ticket-required value="{{ old('_edit_id') ? old('title') : '' }}">
                    <small class="ticket-field-error" data-ticket-error="ticketEditTitle" hidden>Vui lòng nhập tiêu đề ticket.</small>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                    <label>Mô tả</label>
                    <textarea id="ticketEditDescription" name="description" class="form-control" rows="3">{{ old('_edit_id') ? old('description') : '' }}</textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn ticket-modal-cancel ticket-modal-close">Hủy</button>
                <button type="submit" class="btn ticket-modal-submit"><i class="fa fa-save"></i> Lưu thay đổi</button>
            </div>
        </form>
    </div>
</div>

<div class="ticket-modal-overlay" id="ticketDeleteModal" role="dialog" aria-labelledby="ticketDeleteModalLabel" aria-modal="true">
    <div class="ticket-modal-card ticket-modal-card-sm">
        <form id="ticketDeleteForm" method="POST">
            @csrf
            <div class="modal-header">
                <span class="ticket-confirm-icon"><i class="fa fa-trash"></i></span>
                <h4 class="modal-title" id="ticketDeleteModalLabel">Xác nhận xóa ticket</h4>
            </div>
            <div class="modal-body">
                <p id="ticketDeleteMessage" style="margin:0;"></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default ticket-modal-close">Hủy</button>
                <button type="submit" class="btn btn-danger">Xóa ticket</button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const studentSearchUrl = @json(route('ad.center.api.search_sv'));
        const updateUrlTemplate = @json(route('ad.center.ticket.update', ['id' => 0]));
        const shouldReopenEdit = @json((bool) old('_edit_id'));
        const oldEditId = @json(old('_edit_id'));

        function updateTicketTableScrollHint() {
            const hint = document.querySelector('.ticket-page .center-data-table-scroll-hint');
            const tableWrap = document.querySelector('.ticket-page .ticket-table-wrap');

            if (!hint || !tableWrap) {
                return;
            }

            hint.style.display = tableWrap.scrollWidth > tableWrap.clientWidth + 5 ? 'flex' : 'none';
        }

        function initTicketFilterToggle() {
            const ticketFilterCard = document.getElementById('ticketFilterCard');
            const ticketFilterToggle = document.getElementById('ticketFilterToggle');

            if (!ticketFilterCard || !ticketFilterToggle || ticketFilterToggle.dataset.initialized) {
                return;
            }

            ticketFilterToggle.dataset.initialized = 'true';
            ticketFilterToggle.addEventListener('click', function () {
                const isCollapsed = ticketFilterCard.classList.toggle('is-collapsed');
                ticketFilterToggle.setAttribute('aria-expanded', String(!isCollapsed));
            });
        }

        function showModal(selector) {
            const modal = document.querySelector(selector);

            if (!modal) {
                return;
            }

            modal.classList.add('is-open');
            document.body.classList.add('ticket-modal-open');
        }

        function hideModal(selector) {
            const modal = selector
                ? document.querySelector(selector)
                : document.querySelector('.ticket-modal-overlay.is-open');

            if (!modal) {
                return;
            }

            modal.classList.remove('is-open');

            if (!document.querySelector('.ticket-modal-overlay.is-open')) {
                document.body.classList.remove('ticket-modal-open');
            }
        }

        function renderStudentResults(picker, students) {
            const results = picker.querySelector('[data-student-results]');

            results.replaceChildren();

            if (!students.length) {
                const empty = document.createElement('div');
                empty.className = 'ticket-student-empty';
                empty.textContent = 'Không tìm thấy học viên phù hợp.';
                results.appendChild(empty);
            }

            students.forEach(function (student) {
                const option = document.createElement('button');
                const fullName = [student.hodem || '', student.ten || ''].join(' ').trim();
                option.type = 'button';
                option.className = 'ticket-student-option';
                option.textContent = [student.masv, fullName].filter(Boolean).join(' — ');
                option.dataset.masv = student.masv || student.id || '';
                option.dataset.label = option.textContent;

                if (student.email) {
                    const email = document.createElement('small');
                    email.textContent = student.email;
                    option.appendChild(email);
                }

                results.appendChild(option);
            });

            results.hidden = false;
        }

        function initStudentPicker(picker) {
            if (picker.dataset.initialized) {
                return;
            }

            picker.dataset.initialized = 'true';
            const search = picker.querySelector('[data-student-search]');
            const value = picker.querySelector('[data-student-value]');
            const results = picker.querySelector('[data-student-results]');
            const error = picker.querySelector('[data-ticket-error]');
            let timer = null;

            search.addEventListener('input', function () {
                value.value = '';
                error.hidden = true;
                window.clearTimeout(timer);
                const keyword = search.value.trim();

                if (!keyword) {
                    results.hidden = true;
                    results.replaceChildren();

                    return;
                }

                timer = window.setTimeout(async function () {
                    try {
                        const response = await fetch(studentSearchUrl + '?q=' + encodeURIComponent(keyword) + '&limit=20', {
                            headers: { Accept: 'application/json' },
                        });
                        const data = await response.json();
                        renderStudentResults(picker, data.results || []);
                    } catch (exception) {
                        renderStudentResults(picker, []);
                    }
                }, 250);
            });

            results.addEventListener('click', function (event) {
                const option = event.target.closest('.ticket-student-option');

                if (!option) {
                    return;
                }

                value.value = option.dataset.masv;
                search.value = option.dataset.label;
                error.hidden = true;
                results.hidden = true;
                results.replaceChildren();
            });
        }

        function fillEditStudent(masv, studentName) {
            const value = document.getElementById('ticket_edit_masv');
            const picker = value ? value.closest('[data-student-picker]') : null;

            if (!value || !picker || !masv) {
                return;
            }

            value.value = masv;
            picker.querySelector('[data-student-search]').value = [masv, (studentName || '').trim()]
                .filter(Boolean)
                .join(' — ');
            picker.querySelector('[data-ticket-error]').hidden = true;
        }

        function openEditModal(button) {
            const form = document.getElementById('ticketEditForm');

            form.action = button.getAttribute('data-update-url');
            document.getElementById('ticketEditId').value = button.getAttribute('data-id') || '';
            document.getElementById('ticketEditTitle').value = button.getAttribute('data-title') || '';
            document.getElementById('ticketEditDescription').value = button.getAttribute('data-description') || '';
            fillEditStudent(
                button.getAttribute('data-masv'),
                button.getAttribute('data-student-name'),
                button.getAttribute('data-student-email')
            );
            showModal('#ticketEditModal');
        }

        function openDeleteModal(button) {
            document.getElementById('ticketDeleteForm').action = button.getAttribute('data-delete-url');
            document.getElementById('ticketDeleteMessage').textContent = 'Ticket sẽ bị xóa. Hành động này không thể hoàn tác.';
            showModal('#ticketDeleteModal');
        }

        async function loadTicketResults(url, shouldUpdateHistory) {
            const requestUrl = new URL(url, window.location.origin);
            requestUrl.searchParams.set('ajax', '1');

            try {
                const response = await fetch(requestUrl, { headers: { Accept: 'application/json' } });
                const payload = await response.json();
                const documentResult = new DOMParser().parseFromString(payload.html, 'text/html');
                const nextResults = documentResult.getElementById('ticket-filter-results');
                const currentResults = document.getElementById('ticket-filter-results');

                if (!nextResults || !currentResults) {
                    throw new Error('Ticket results were not returned.');
                }

                const wasFilterExpanded = !document.getElementById('ticketFilterCard')?.classList.contains('is-collapsed');
                currentResults.replaceWith(nextResults);

                if (wasFilterExpanded) {
                    const nextFilterCard = document.getElementById('ticketFilterCard');
                    const nextFilterToggle = document.getElementById('ticketFilterToggle');
                    nextFilterCard?.classList.remove('is-collapsed');
                    nextFilterToggle?.setAttribute('aria-expanded', 'true');
                }

                if (shouldUpdateHistory) {
                    requestUrl.searchParams.delete('ajax');
                    window.history.replaceState({}, '', requestUrl);
                }

                initializeTicketDynamicContent();
            } catch (exception) {
                window.location.assign(url);
            }
        }

        function validateTicketForm(form) {
            let firstInvalidField = null;

            form.querySelectorAll('[data-ticket-required]').forEach(function (field) {
                const isStudentField = field.matches('[data-student-value]');
                const displayedField = isStudentField
                    ? field.closest('[data-student-picker]').querySelector('[data-student-search]')
                    : field;
                const isValid = Boolean(field.value.trim());
                const error = form.querySelector('[data-ticket-error="' + field.id + '"]');

                displayedField.setAttribute('aria-invalid', String(!isValid));

                if (error) {
                    error.hidden = isValid;
                }

                if (!isValid && !firstInvalidField) {
                    firstInvalidField = displayedField;
                }
            });

            if (firstInvalidField) {
                firstInvalidField.focus();

                return false;
            }

            return true;
        }

        function initTicketForms() {
            document.querySelectorAll('[data-student-picker]').forEach(initStudentPicker);

            document.querySelectorAll('.ticket-create-form, #ticketEditForm').forEach(function (form) {
                if (form.dataset.initialized) {
                    return;
                }

                form.dataset.initialized = 'true';
                form.addEventListener('submit', function (event) {
                    if (!validateTicketForm(form)) {
                        event.preventDefault();
                    }
                });

                form.addEventListener('input', function (event) {
                    const field = event.target.closest('[data-ticket-required]');

                    if (!field || !field.value.trim()) {
                        return;
                    }

                    field.setAttribute('aria-invalid', 'false');
                    form.querySelector('[data-ticket-error="' + field.id + '"]')?.setAttribute('hidden', '');
                });
            });
        }

        function setTicketFilterDateError(form, fieldName, message) {
            const input = form.querySelector('[name="' + fieldName + '"]');
            const visibleInput = input?.closest('.center-form-date')?.querySelector('.center-form-date-visible');
            const error = form.querySelector('[data-ticket-filter-error="' + fieldName + '"]');

            if (visibleInput) {
                visibleInput.setAttribute('aria-invalid', String(Boolean(message)));
                visibleInput.setAttribute('aria-describedby', error?.id || '');
            }

            if (error) {
                error.textContent = message;
                error.hidden = !message;
            }

            return message ? visibleInput : null;
        }

        function validateTicketFilterDates(form) {
            const dateFields = ['created_from', 'created_to', 'resolved_from', 'resolved_to'];
            let firstInvalidField = null;

            dateFields.forEach(function (fieldName) {
                const input = form.querySelector('[name="' + fieldName + '"]');
                const visibleInput = input?.closest('.center-form-date')?.querySelector('.center-form-date-visible');
                const visibleValue = visibleInput?.value.trim() || '';
                const parts = input?.value.split('-') || [];
                const expectedVisibleValue = parts.length === 3 ? [parts[2], parts[1], parts[0]].join('/') : '';
                const label = form.querySelector('label[for="' + input?.id + '"]')?.textContent.trim() || 'Ngày';
                const message = visibleValue && visibleValue !== expectedVisibleValue
                    ? label + ' không hợp lệ. Vui lòng nhập dd/mm/yyyy.'
                    : '';
                const invalidField = setTicketFilterDateError(form, fieldName, message);

                if (!firstInvalidField && invalidField) {
                    firstInvalidField = invalidField;
                }
            });

            [['created_from', 'created_to', 'Ngày tạo đến không được nhỏ hơn ngày tạo từ.'],
                ['resolved_from', 'resolved_to', 'Ngày xử lý đến không được nhỏ hơn ngày xử lý từ.']]
                .forEach(function ([fromName, toName, message]) {
                    const fromValue = form.querySelector('[name="' + fromName + '"]').value;
                    const toValue = form.querySelector('[name="' + toName + '"]').value;
                    const toError = form.querySelector('[data-ticket-filter-error="' + toName + '"]');

                    if (fromValue && toValue && toValue < fromValue && toError?.hidden) {
                        const invalidField = setTicketFilterDateError(form, toName, message);
                        firstInvalidField ||= invalidField;
                    }
                });

            return firstInvalidField;
        }

        function initTicketFilters() {
            const filterForm = document.querySelector('.ticket-filter-form');

            if (!filterForm || filterForm.dataset.initialized) {
                return;
            }

            filterForm.dataset.initialized = 'true';
            filterForm.dataset.validationAttempted = String(Boolean(filterForm.querySelector('.ticket-filter-error:not([hidden])')));
            filterForm.querySelectorAll('[data-ticket-filter-error]').forEach(function (error) {
                if (!error.hidden) {
                    setTicketFilterDateError(filterForm, error.dataset.ticketFilterError, error.textContent.trim());
                }
            });
            const applyFilters = function () {
                const requestUrl = new URL(filterForm.action, window.location.origin);
                const formData = new FormData(filterForm);

                formData.forEach(function (value, key) {
                    if (value) {
                        requestUrl.searchParams.set(key, value);
                    }
                });

                loadTicketResults(requestUrl, true);
            };

            filterForm.addEventListener('submit', function (event) {
                event.preventDefault();
                filterForm.dataset.validationAttempted = 'true';
                const firstInvalidField = validateTicketFilterDates(filterForm);

                if (firstInvalidField) {
                    firstInvalidField.closest('.ticket-filter-item')?.scrollIntoView({ block: 'nearest' });

                    return;
                }

                applyFilters();
            });

            filterForm.addEventListener('change', function (event) {
                if (event.target.matches('[data-center-form-date-input]') && filterForm.dataset.validationAttempted === 'true') {
                    validateTicketFilterDates(filterForm);
                }
            });

            filterForm.addEventListener('input', function (event) {
                if (event.target.matches('.center-form-date-visible') && filterForm.dataset.validationAttempted === 'true') {
                    validateTicketFilterDates(filterForm);
                }
            });

            filterForm.querySelector('.rpt-btn-secondary').addEventListener('click', function (event) {
                event.preventDefault();
                filterForm.reset();
                filterForm.dataset.validationAttempted = 'false';
                filterForm.querySelectorAll('[data-ticket-filter-error]').forEach(function (error) {
                    setTicketFilterDateError(filterForm, error.dataset.ticketFilterError, '');
                });
                filterForm.querySelectorAll('select').forEach(function (select) {
                    window.CenterFormSelect?.sync(select);
                });
                loadTicketResults(filterForm.action, true);
            });
        }

        function initializeTicketDynamicContent() {
            window.CenterFormSelect?.initialize();
            initTicketFilterToggle();
            initTicketForms();
            initTicketFilters();
            updateTicketTableScrollHint();
        }

        document.addEventListener('click', function (event) {
            const editButton = event.target.closest('.ticket-btn-edit');

            if (editButton) {
                event.preventDefault();
                openEditModal(editButton);

                return;
            }

            const deleteButton = event.target.closest('.ticket-btn-delete');

            if (deleteButton) {
                event.preventDefault();
                openDeleteModal(deleteButton);

                return;
            }

            if (event.target.closest('.ticket-modal-close')) {
                const overlay = event.target.closest('.ticket-modal-overlay');
                hideModal(overlay ? '#' + overlay.id : null);

                return;
            }

            if (event.target.classList.contains('ticket-modal-overlay')) {
                hideModal('#' + event.target.id);
            }

            const paginationLink = event.target.closest('#ticket-filter-results .center-pagination a');

            if (paginationLink) {
                event.preventDefault();
                loadTicketResults(paginationLink.href, true);
            }
        });

        window.addEventListener('load', function () {
            initializeTicketDynamicContent();

            if (shouldReopenEdit && oldEditId) {
                document.getElementById('ticketEditForm').action = updateUrlTemplate.replace('/0/', '/' + oldEditId + '/');
                showModal('#ticketEditModal');
            }

        });

        window.addEventListener('resize', updateTicketTableScrollHint);
    })();
</script>
@endsection
