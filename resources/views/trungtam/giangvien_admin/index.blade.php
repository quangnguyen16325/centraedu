@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')

@section('title', 'Quản lý Giảng viên')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css">
<style>
.gv-page {
    min-width: 0;
    padding-bottom: 24px;
    color: #1e293b;
    font-family: Inter, system-ui, sans-serif;
}
.gv-page .center-filter-content {
    align-items: flex-end;
}
.gv-page .center-filter-fields > * {
    min-width: 150px;
}
.gv-page .center-filter-search-box {
    min-width: 190px;
}
@media (min-width: 768px) {
    .gv-page .center-filter-fields > .gv-filter-gender {
        flex: 0 0 170px !important;
        min-width: 170px !important;
        max-width: 170px !important;
    }
    .gv-page .center-filter-fields > .gv-filter-status {
        flex: 0 0 180px !important;
        min-width: 180px !important;
        max-width: 180px !important;
    }
    .gv-page .center-filter-fields > .gv-filter-sort {
        flex: 0 0 210px !important;
        min-width: 210px !important;
        max-width: 210px !important;
    }
    .gv-page .center-filter-search-box {
        flex: 1 1 240px !important;
        min-width: 240px !important;
        max-width: 360px !important;
    }
}
.gv-page .gv-results[aria-busy="true"] {
    opacity: .55;
    pointer-events: none;
}
.gv-page .gv-load-error {
    margin: 0 0 16px;
    padding: 10px 14px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fef2f2;
    color: #991b1b;
}
.gv-table-wrapper {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    box-shadow: 0 4px 14px rgba(15, 23, 42, .03);
    overflow: hidden;
    margin-bottom: 20px;
}
.gv-table-scroll {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}
.gv-table {
    width: 100%;
    min-width: 0;
    border-collapse: collapse;
    font-size: 13px;
    margin: 0;
}
.gv-table thead th {
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    padding: 13px 16px;
    border-bottom: 1px solid #e2e8f0;
    white-space: nowrap;
}
.gv-table tbody td {
    padding: 13px 16px;
    border-bottom: 1px solid #f1f5f9;
    vertical-align: middle;
    color: #334155;
}
.gv-table tbody tr:last-child td {
    border-bottom: none;
}
.gv-table tbody tr:hover td {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.02);
}
.gv-code-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 8px;
    border-radius: 6px;
    background: #f8fafc;
    color: #0f172a;
    font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    font-size: 12px;
    font-weight: 700;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
}
.gv-user-cell {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}
.gv-avatar {
    display: flex;
    flex: 0 0 38px;
    width: 38px;
    height: 38px;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border: 1px solid currentColor;
    border-radius: 50%;
    background: #fff;
    font-size: 15px;
    font-weight: 800;
}
.gv-avatar-image {
    display: block;
    width: 100%;
    height: 100%;
    border-radius: inherit;
    object-fit: cover;
}
.gv-user-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 2px;
}
.gv-user-name {
    font-size: 14px;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}
.gv-user-name--clickable {
    width: fit-content;
    padding: 0;
    border: 0;
    background: transparent;
    text-align: left;
    cursor: pointer;
    transition: color 0.15s ease;
}
.gv-user-name--clickable:hover {
    color: var(--primary-color, #1E3A8A);
    text-decoration: underline;
}
.gv-user-title {
    display: inline-block;
    padding: 1px 6px;
    border-radius: 4px;
    background: #f1f5f9;
    color: #475569;
    font-size: 11px;
    font-weight: 600;
    width: fit-content;
    white-space: nowrap;
}
.gv-email-cell {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #1e293b;
    font-size: 13px;
    font-weight: 500;
    min-width: 170px;
    white-space: nowrap;
}
.gv-email-cell i {
    color: #64748b;
    font-size: 12px;
}
.gv-contact-stack {
    display: flex;
    flex-direction: column;
    gap: 3px;
    font-size: 12px;
    min-width: 140px;
}
.gv-contact-phone {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #1e293b;
    font-weight: 600;
    white-space: nowrap;
}
.gv-contact-phone i {
    width: 12px;
    text-align: center;
    color: #64748b;
    font-size: 11px;
}
.gv-contact-username {
    display: flex;
    align-items: center;
    gap: 6px;
    color: #64748b;
    font-size: 11px;
    white-space: nowrap;
}
.gv-contact-username i {
    width: 12px;
    text-align: center;
    font-size: 11px;
}
.gv-session-cell {
    display: inline-flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
}
.gv-metric-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    width: 78px;
    height: 30px;
    padding: 0 8px;
    border-radius: 6px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    font-size: 12px;
    color: #334155;
    white-space: nowrap;
    box-sizing: border-box;
    text-align: center;
}
.gv-metric-badge strong {
    color: #0f172a;
    font-weight: 800;
}
.gv-rating-pill {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 3px;
    font-size: 10px;
    font-weight: 700;
    color: #92400e;
    background: #fffbeb;
    border: 1px solid #fde68a;
    border-radius: 4px;
    padding: 1px 6px;
    margin-top: 2px;
    line-height: 1.2;
}
.gv-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    width: 104px;
    height: 30px;
    padding: 0 10px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
    box-sizing: border-box;
}
.gv-status--active {
    border: 1px solid #a7f3d0;
    background: #ecfdf5;
    color: #047857;
}
.gv-status--inactive {
    border: 1px solid #fecaca;
    background: #fef2f2;
    color: #b91c1c;
}
.gv-table-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
}
.gv-table-actions form {
    margin: 0;
}
.gv-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 30px;
    height: 30px;
    padding: 0;
    border: 1px solid;
    border-radius: 8px;
    background: #fff;
    font-size: 13px;
    cursor: pointer;
    transition: background .2s ease, border-color .2s ease;
}
.gv-action--edit {
    border-color: #fed7aa;
    color: #c2410c;
    background: #fff7ed;
}
.gv-action--edit:hover, .gv-action--edit:focus-visible {
    background: #ffedd5;
    color: #9a3412;
}
.gv-action--delete {
    border-color: #fecaca;
    color: #b91c1c;
    background: #fef2f2;
}
.gv-action--delete:hover, .gv-action--delete:focus-visible {
    background: #fee2e2;
    color: #991b1b;
}
.gv-action--toggle-disable {
    border-color: #cbd5e1;
    color: #64748b;
    background: #f8fafc;
}
.gv-action--toggle-disable:hover, .gv-action--toggle-disable:focus-visible {
    border-color: #fecaca;
    background: #fef2f2;
    color: #ef4444;
}
.gv-action--toggle-enable {
    border-color: #bbf7d0;
    color: #16a34a;
    background: #f0fdf4;
}
.gv-action--toggle-enable:hover, .gv-action--toggle-enable:focus-visible {
    border-color: #86efac;
    background: #dcfce7;
    color: #15803d;
}
.gv-action:focus-visible {
    outline: 2px solid var(--primary-color, #1E3A8A);
    outline-offset: 2px;
}
.gv-modal .modal-dialog {
    width: min(620px, calc(100% - 24px));
    max-width: none;
    margin: 16px auto;
}
.gv-modal .modal-dialog.gv-modal-import {
    width: min(750px, calc(100% - 24px));
}
.gv-modal .modal-content {
    display: flex;
    flex-direction: column;
    box-sizing: border-box;
    width: 100%;
    max-height: calc(100dvh - 32px);
    margin: 0;
    overflow: hidden;
    border: 0;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 24px 48px rgba(15, 23, 42, .22);
}
.gv-modal form {
    display: flex;
    flex-direction: column;
    min-height: 0;
}
.gv-modal .gv-dialog-header, .gv-modal .modal-footer {
    flex-shrink: 0;
    padding: 16px 20px;
}
.gv-modal .gv-dialog-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #e2e8f0;
    background: #fff;
}
.gv-modal .gv-dialog-title {
    margin: 0;
    color: #0f172a;
    font-size: 17px;
    font-weight: 800;
}
.gv-modal .gv-dialog-title i {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    margin-right: 8px;
    border-radius: 9px;
    background: #fff1f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 14px;
}
.gv-modal .gv-dialog-close {
    order: 2;
    width: 32px;
    height: 32px;
    border: 0;
    border-radius: 50%;
    background: #f8fafc;
    color: #64748b;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
}
.gv-modal .gv-dialog-close:hover, .gv-modal .gv-dialog-close:focus-visible {
    background: #f1f5f9;
    color: #334155;
}
.gv-modal .modal-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    border-top: 1px solid #e2e8f0;
    background: #fff;
}
.gv-modal .modal-footer::before,
.gv-modal .modal-footer::after {
    display: none;
}
.gv-modal .modal-body-scroll {
    min-height: 0;
    padding: 18px 20px;
    overflow-x: hidden;
    overflow-y: auto;
    overscroll-behavior: contain;
    scrollbar-width: none;
}
.gv-modal .modal-body-scroll::-webkit-scrollbar {
    display: none;
}
.gv-form-row {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.gv-modal .form-group {
    min-width: 0;
    margin-bottom: 12px;
}
.gv-modal .form-group label {
    display: block;
    margin-bottom: 6px;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
}
.gv-modal .center-form-select__label {
    font-weight: 700;
}
.gv-page .center-filter-search-input:focus,
.gv-page .center-filter-search-input:focus-visible,
.gv-page .center-form-select__button:focus,
.gv-page .center-form-select__button:focus-visible,
.gv-page .center-form-select.is-open .center-form-select__button,
.gv-page .form-control:focus,
.gv-page input:focus,
.gv-page select:focus,
.gv-modal .form-control:focus,
.gv-modal select.form-control:focus,
.gv-modal input.form-control:focus,
.gv-modal .center-form-select__button:focus,
.gv-modal .center-form-select__button:focus-visible,
.gv-modal .center-form-select.is-open .center-form-select__button,
.gv-modal .center-form-date input:focus,
.gv-modal .center-form-date .flatpickr-input:focus {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
    background-color: #fff !important;
    outline: none !important;
}
.gv-modal .form-control:hover,
.gv-modal .center-form-select__button:hover {
    border-color: #94a3b8 !important;
}
.gv-modal .form-control {
    box-sizing: border-box;
    width: 100%;
    height: 42px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #fff;
    color: #0f172a;
    font-family: Inter, system-ui, sans-serif;
    font-size: 13px;
    box-shadow: none;
    transition: border-color .2s ease, box-shadow .2s ease, background-color .2s ease;
}
.gv-modal .form-control::placeholder {
    color: #94a3b8;
}
.gv-modal .form-control[disabled],
.gv-modal .form-control[readonly] {
    background: #f8fafc !important;
    color: #64748b !important;
    font-weight: 600 !important;
    border-color: #cbd5e1 !important;
    cursor: not-allowed !important;
}
.gv-modal .form-control.is-invalid {
    border-color: #ef4444 !important;
    box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15) !important;
    background-color: #fff8f8 !important;
}
.bhtt-delete-overlay {
    display: none;
    position: fixed;
    z-index: 100080;
    inset: 0;
    align-items: center;
    justify-content: center;
    padding: 16px;
    background: rgba(15, 23, 42, .6);
}
.bhtt-delete-overlay.is-visible {
    display: flex;
}
.invalid-feedback {
    color: #ef4444;
    font-size: 11px;
    margin-top: 4px;
    font-weight: 500;
    display: none;
    align-items: center;
    gap: 4px;
}
.is-invalid + .invalid-feedback,
.is-invalid ~ .invalid-feedback {
    display: flex;
}
.gv-modal .gv-avatar-file {
    width: 100%;
    min-height: 42px;
    padding: 4px 8px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #f8fbff;
}
.gv-modal .gv-avatar-file .center-form-file__btn {
    padding: 8px 14px;
}
.gv-modal .gv-avatar-file .center-form-file__name {
    font-size: 12px;
}
.gv-modal .req-star, .gv-field-error {
    color: #dc2626;
}
.gv-modal-action {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    box-sizing: border-box;
    min-height: 38px;
    margin: 0;
    padding: 0 16px;
    border: 1px solid;
    border-radius: 9px;
    font-family: Inter, system-ui, sans-serif;
    font-size: 13px;
    font-weight: 700;
    line-height: 1;
    cursor: pointer;
    transition: background .2s ease, border-color .2s ease, color .2s ease;
}
.gv-modal-action--secondary {
    border-color: #cbd5e1;
    background: #fff;
    color: #475569;
}
.gv-modal-action--secondary:hover {
    border-color: #94a3b8;
    background: #f8fafc;
    color: #1e293b;
}
.gv-modal-action--primary {
    border-color: var(--primary-color, #1E3A8A);
    background: var(--primary-color, #1E3A8A);
    color: #fff;
}
.gv-modal-action--primary:hover {
    border-color: var(--primary-dark, #172554);
    background: var(--primary-dark, #172554);
    color: #fff;
}
.gv-modal-action:focus-visible {
    outline: 2px solid var(--primary-color, #1E3A8A);
    outline-offset: 2px;
}
.gv-modal-action:disabled {
    opacity: .6;
    cursor: wait;
}
.gv-import-upload {
    display: grid;
    gap: 12px;
    max-width: 540px;
    margin: 0 auto;
}
.gv-import-upload > div {
    min-width: 0;
}
.gv-template-download > div {
    flex: 1;
}
.gv-template-download > .fa-file-excel-o {
    color: #15803d;
    font-size: 20px;
}
.gv-template-download > .fa-download {
    color: #15803d;
}
.gv-template-download strong {
    display: block;
    color: #15803d;
    font-size: 13px;
}
.gv-template-download small {
    color: #64748b;
    font-size: 11px;
}
.gv-import-dropzone > .fa-cloud-upload {
    color: var(--primary-color, #1E3A8A);
    font-size: 26px;
}
.gv-import-dropzone > span {
    font-size: 13px;
}
.gv-import-dropzone > span:last-of-type {
    color: #64748b;
    font-size: 11px;
}
.gv-import-preview-head strong {
    color: #0f172a;
    font-size: 14px;
}
.gv-import-preview-head > span:last-child {
    color: #64748b;
    font-size: 12px;
}
.gv-import-preview {
    margin-top: 12px;
}
.gv-import-empty {
    padding: 28px 20px;
    color: #64748b;
    text-align: center;
}
.gv-import-empty i {
    display: block;
    margin-bottom: 8px;
    color: #94a3b8;
    font-size: 36px;
}
.gv-import-valid-count {
    color: #059669;
    font-size: 13px;
    font-weight: 600;
}
.gv-field-error {
    margin-top: 4px;
    font-size: 12px;
    line-height: 1.4;
}
.gv-import-error {
    margin-bottom: 12px;
    padding: 10px 14px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fef2f2;
    color: #b91c1c;
    font-size: 13px;
}
.gv-template-download, .gv-import-dropzone {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    background: #f8fafc;
    color: #334155;
    text-decoration: none;
}
.gv-template-download:hover {
    border-color: var(--primary-color, #1E3A8A);
    color: var(--primary-color, #1E3A8A);
    text-decoration: none;
}
.gv-import-dropzone {
    flex-direction: column;
    justify-content: center;
    min-height: 96px;
    text-align: center;
    cursor: pointer;
    transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}
.gv-import-dropzone:hover,
.gv-import-dropzone:focus-visible,
.gv-import-dropzone.is-dragover {
    border-color: #94a3b8;
    background: #fff;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15);
    outline: none;
}
.gv-import-preview-head, .gv-import-legend {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 8px;
}
.gv-import-preview-head {
    margin-bottom: 12px;
}
.gv-import-legend {
    margin-top: 12px;
    color: #64748b;
    font-size: 12px;
}
.gv-import-footer {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
}
.gv-import-footer-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    width: 100%;
}
.modal-table-container {
    max-width: 100%;
    max-height: 340px;
    overflow: auto;
    -webkit-overflow-scrolling: touch;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
}
.gv-import-table {
    min-width: 950px;
    margin: 0;
    font-size: 12px;
}
.gv-import-table th, .gv-import-table td {
    white-space: nowrap;
}
.gv-import-table th.gv-status-col,
.gv-import-table td.gv-status-col {
    white-space: normal !important;
    min-width: 180px;
    max-width: 280px;
}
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
.gv-import-table thead {
    position: sticky;
    top: 0;
    z-index: 2;
    background: #f1f5f9;
}
.modal-table-container .table > tbody > tr > td {
    transition: background 0.15s ease;
}
.modal-table-container .table > tbody > tr.gv-row-valid > td,
.gv-import-table tbody tr.gv-row-valid td {
    background: #ffffff !important;
}
.modal-table-container .table > tbody > tr.gv-row-invalid > td,
.gv-import-table tbody tr.gv-row-invalid td {
    background: #fef2f2 !important;
    color: #991b1b !important;
}
.modal-table-container .table > tbody > tr.gv-row-valid:hover > td,
.gv-import-table tbody tr.gv-row-valid:hover td {
    background: #f8fafc !important;
    color: #0f172a !important;
}
.modal-table-container .table > tbody > tr.gv-row-invalid:hover > td,
.gv-import-table tbody tr.gv-row-invalid:hover td {
    background: #fee2e2 !important;
    color: #7f1d1d !important;
}
.modal-table-container .table > tbody > tr:hover > td {
    background: #f1f5f9 !important;
}
.gv-modal .modal-dialog.gv-modal-import {
    width: min(1000px, calc(100% - 24px));
    max-width: 1000px;
}
.hv-import-guide-wrap {
    margin-top: 12px;
}
.hv-guide-table-wrap {
    max-height: 240px;
    overflow-y: auto;
    overflow-x: hidden;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    background: #fff;
    margin-top: 6px;
}
.hv-guide-table {
    width: 100%;
    margin-bottom: 0;
    font-size: 12px;
    border-collapse: collapse;
    table-layout: fixed;
}
.hv-guide-table thead th {
    position: sticky;
    top: 0;
    background: #f8fafc !important;
    color: #475569;
    font-weight: 700;
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: .5px;
    padding: 8px 12px !important;
    border-bottom: 1px solid #e2e8f0 !important;
    white-space: nowrap;
    z-index: 2;
}
.hv-guide-table tbody td {
    padding: 7px 12px !important;
    vertical-align: middle !important;
    border-color: #f1f5f9 !important;
    font-size: 12px;
    line-height: 1.4;
    word-break: break-word;
    overflow-wrap: break-word;
}
.hv-guide-table code {
    padding: 2px 6px;
    border: 1px solid #e2e8f0;
    border-radius: 5px;
    background: #f8fafc;
    color: #475569;
    font-size: 11px;
    font-weight: 700;
}
.hv-badge-required {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    color: #b91c1c;
    background: #fef2f2;
    border: 1px solid #fecaca;
    white-space: nowrap;
}
.hv-badge-optional {
    display: inline-flex;
    align-items: center;
    padding: 2px 8px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 600;
    color: #475569;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    white-space: nowrap;
}
.hv-filter-invalid-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 11.5px;
    font-weight: 700;
    color: #b91c1c;
    background: #ffffff;
    border: 1px solid #fecaca;
    padding: 4px 10px;
    border-radius: 6px;
    cursor: pointer;
    transition: all 0.15s ease;
}
.hv-filter-invalid-btn:hover {
    background: #fef2f2;
    border-color: #ef4444;
    color: #991b1b;
}
.hv-remove-row-btn {
    background: #ffffff;
    border: 1px solid #fca5a5;
    color: #ef4444;
    width: 26px;
    height: 26px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.15s ease;
    padding: 0;
}
.hv-remove-row-btn:hover {
    background: #ef4444;
    color: #ffffff;
    border-color: #ef4444;
}
@media (max-width: 767.98px) {
    .gv-page .center-filter-content {
        align-items: stretch;
    }
    .gv-page .center-filter-fields > *, .gv-page .center-filter-search-box {
        min-width: 0;
    }
    .gv-form-row {
        grid-template-columns: minmax(0, 1fr);
        gap: 0;
    }
    .gv-modal .gv-dialog-header, .gv-modal .modal-footer {
        padding: 14px 16px;
    }
    .gv-modal .gv-dialog-title {
        font-size: 15px;
    }
    .gv-modal .modal-body-scroll {
        padding: 14px 16px;
    }
    .gv-modal .modal-footer:not(.gv-import-footer) .gv-modal-action,
    .gv-import-footer-actions .gv-modal-action {
        flex: 1;
        min-width: 0;
    }
    .gv-modal .modal-footer .gv-modal-action {
        gap: 5px;
        padding: 0 8px;
        font-size: 12px;
        white-space: nowrap;
    }
}
@media (max-width: 359.98px) {
    .gv-modal .modal-footer .gv-modal-action {
        gap: 0;
        padding: 0 4px;
        font-size: 11px;
    }
    .gv-modal .modal-footer .gv-modal-action i {
        display: none;
    }
}

.hv-quick-search {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin: 0 0 16px;
}
.hv-quick-search__input {
    position: relative;
    flex: 1;
    min-width: 260px;
    max-width: 420px;
}
.hv-quick-search__icon {
    position: absolute;
    left: 14px;
    top: 50%;
    z-index: 1;
    transform: translateY(-50%);
    color: #94a3b8;
    font-size: 13px;
    pointer-events: none;
}
.hv-quick-search input {
    width: 100%;
    height: 38px;
    padding: 0 14px 0 36px;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    color: #0f172a;
    font-size: 13px;
    font-weight: 500;
    background: #fff;
    outline: 0;
    box-sizing: border-box;
    transition: border-color .2s, box-shadow .2s;
}
.hv-quick-search input::placeholder {
    color: #94a3b8;
}
.hv-quick-search input:focus {
    border-color: #64748b;
    box-shadow: 0 0 0 3px rgba(100, 116, 139, .15);
}
.hv-quick-search__sort {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-left: auto;
}
.hv-quick-search__sort label {
    display: flex;
    align-items: center;
    gap: 6px;
    margin: 0;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
}
.hv-quick-search__sort .center-form-select {
    min-width: 150px;
    max-width: 190px;
    margin-bottom: 0 !important;
}
.hv-quick-search__sort .center-form-select__button {
    height: 38px !important;
    min-height: 38px !important;
    max-height: 38px !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 10px !important;
    color: #0f172a !important;
    font-size: 13px !important;
    font-weight: 600 !important;
    background: #fff !important;
}
.hv-quick-search__sort .center-form-select__button:focus,
.hv-quick-search__sort .center-form-select.is-open .center-form-select__button {
    border-color: #94a3b8 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, .12) !important;
    background: #f8fafc !important;
}

.gv-results .scroll-hint-mobile {
    display: none !important;
}

@media (min-width: 768px) and (max-width: 1024px) {
    .gv-table, .gv-table tbody, .gv-table tr, .gv-table td {
        display: block;
        width: 100%;
    }
    .gv-table thead {
        display: none;
    }
    .gv-table tbody {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        padding: 12px;
    }
    .gv-table tbody tr {
        display: flex;
        flex-direction: column;
        margin: 0;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        overflow: hidden;
    }
    .gv-table tbody td {
        display: grid;
        grid-template-columns: 110px minmax(0, 1fr);
        align-items: center;
        gap: 8px;
        padding: 8px 12px !important;
        border: 0 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        text-align: left !important;
        min-width: 0;
    }
    .gv-table tbody td:last-child {
        border-bottom: 0 !important;
        margin-top: auto;
    }
    .gv-table tbody td::before {
        content: attr(data-label);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: #64748b;
    }
    .gv-table tbody td[data-label="Thao tác"] .gv-table-actions {
        justify-content: flex-start;
    }
    .gv-table tbody td .gv-session-cell {
        align-items: flex-start;
    }
    .gv-table tbody td .gv-metric-badge,
    .gv-table tbody td .gv-status {
        justify-self: start;
    }
}

@media (max-width: 767px) {
    .hv-quick-search {
        align-items: stretch;
        flex-direction: column;
        gap: 10px;
    }
    .hv-quick-search__input, .hv-quick-search__sort {
        flex: 1 1 auto;
        width: 100%;
        min-width: 0;
        margin-left: 0;
    }
    .hv-quick-search__sort {
        justify-content: space-between;
    }
    .hv-quick-search__sort .center-form-select {
        min-width: 0;
        max-width: calc(100% - 110px);
        flex: 1;
    }
    .gv-table, .gv-table tbody, .gv-table tr, .gv-table td {
        display: block;
        width: 100%;
    }
    .gv-table thead {
        display: none;
    }
    .gv-table tbody {
        display: flex;
        flex-direction: column;
        gap: 12px;
        padding: 10px;
    }
    .gv-table tbody tr {
        display: flex;
        flex-direction: column;
        margin: 0;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        overflow: hidden;
    }
    .gv-table tbody td {
        display: grid;
        grid-template-columns: 105px minmax(0, 1fr);
        align-items: center;
        gap: 8px;
        padding: 8px 12px !important;
        border: 0 !important;
        border-bottom: 1px solid #f1f5f9 !important;
        text-align: left !important;
        min-width: 0;
    }
    .gv-table tbody td:last-child {
        border-bottom: 0 !important;
    }
    .gv-table tbody td::before {
        content: attr(data-label);
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .4px;
        text-transform: uppercase;
        color: #64748b;
    }
    .gv-table tbody td[data-label="Thao tác"] .gv-table-actions {
        justify-content: flex-start;
    }
    .gv-table tbody td .gv-session-cell {
        align-items: flex-start;
    }
    .gv-table tbody td .gv-metric-badge,
    .gv-table tbody td .gv-status {
        justify-self: start;
    }
}
</style>

<div class="col-md-12 center-management-responsive gv-page">
    <x-center.page-header title="Quản lý Giảng viên" description="Giảng viên trung tâm đào tạo" icon="fa-id-badge">
        <x-slot:actions>
            <button type="button" class="center-page-header-btn" onclick="openImportGVModal(event)">
                <i class="fa fa-file-excel-o" aria-hidden="true"></i><span>Import Excel</span>
            </button>
            <button type="button" class="center-page-header-btn" onclick="openAddGVModal(event)">
                <i class="fa fa-plus" aria-hidden="true"></i><span>Thêm mới</span>
            </button>
        </x-slot:actions>
    </x-center.page-header>

    <div id="gv-stats">
    <x-center.stat-cards :items="[
        ['count' => $stats['total'], 'label' => 'Tổng giảng viên', 'icon' => 'fa-users', 'type' => 'primary'],
        ['count' => $stats['active'], 'label' => 'Hoạt động', 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['count' => $stats['inactive'], 'label' => 'Vô hiệu hóa', 'icon' => 'fa-minus-circle', 'type' => 'danger'],
    ]" />
    </div>

    <x-center.filter-bar
        id="filterForm"
        :action="route('ad.center.teacher.index')"
        title="Bộ lọc nâng cao"
        :collapsible="true"
        :default-collapsed="!$hasActiveFilter"
        search-name="q"
        search-label="Tìm kiếm"
        :search-value="$filters['q']"
        search-placeholder="Tên, email, SĐT, username..."
        :reset-url="route('ad.center.teacher.index')"
    >
        <x-slot:fields>
            <input type="hidden" name="sort" id="filterFormSort" value="{{ ($filters['sort'] ?? '') === 'oldest' ? 'oldest' : 'newest' }}">
            <x-center.form-select class="gv-filter-gender" id="gv-gender" name="gioitinh" label="Giới tính" placeholder="Tất cả giới tính" :options="[['value' => '0', 'label' => 'Nam'], ['value' => '1', 'label' => 'Nữ']]" :selected="(string) ($filters['gioitinh'] ?? '')" />
            <x-center.form-select class="gv-filter-status" id="gv-status" name="status" label="Trạng thái" placeholder="Tất cả trạng thái" :options="[['value' => '1', 'label' => 'Hoạt động'], ['value' => '0', 'label' => 'Vô hiệu hóa']]" :selected="(string) ($filters['status'] ?? '')" />
        </x-slot:fields>
    </x-center.filter-bar>

    <form id="gvQuickSearchForm" class="hv-quick-search" action="{{ route('ad.center.teacher.index') }}" method="GET" role="search">
        @foreach(request()->except(['q', 'sort', 'page']) as $key => $value)
            @if(is_scalar($value))
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endif
        @endforeach
        <div class="hv-quick-search__input">
            <i class="fa fa-search hv-quick-search__icon" aria-hidden="true"></i>
            <input id="gvQuickSearchInput" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Tìm nhanh theo mã, tên, email hoặc số điện thoại" aria-label="Tìm nhanh giảng viên">
        </div>
        <div class="hv-quick-search__sort">
            <label for="gvQuickSort"><i class="fa fa-sort-amount-desc"></i> Sắp xếp theo</label>
            <x-center.form-select
                id="gvQuickSort"
                name="sort"
                :options="[['value' => 'newest', 'label' => 'Mới nhất'], ['value' => 'oldest', 'label' => 'Cũ nhất']]"
                :selected="($filters['sort'] ?? '') === 'oldest' ? 'oldest' : 'newest'"
                :show-placeholder="false"
            />
        </div>
    </form>

    <div id="gv-load-error" class="gv-load-error" role="alert" hidden></div>
    <div id="gv-results" class="gv-results" aria-live="polite">
    @if($teachers->isEmpty())
        <x-center.empty-state id="gvEmptyState" icon="fa-user-secret" title="Không tìm thấy giảng viên" description="Thử điều chỉnh từ khóa hoặc bỏ bớt điều kiện lọc." style="display: block;" />
    @else
        <div class="gv-table-wrapper">
            <div class="gv-table-scroll">
                <table class="gv-table">
                    <thead>
                        <tr>
                            <th style="width: 95px;">Mã GV</th>
                            <th>Giảng viên</th>
                            <th>Email</th>
                            <th>SĐT / Tài khoản</th>
                            <th style="text-align: center; width: 90px;">Lớp phụ trách</th>
                            <th style="text-align: center; width: 95px;">Buổi đã dạy</th>
                            <th style="text-align: center; width: 105px;">Trạng thái</th>
                            <th style="text-align: right; width: 115px;">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($teachers as $gv)
                            <tr>
                                <td data-label="Mã GV">
                                    <span class="gv-code-badge">{{ $gv->teacher_code_label }}</span>
                                </td>
                                <td data-label="Giảng viên">
                                    <div class="gv-user-cell">
                                        <div class="gv-avatar" data-fallback="{{ $gv->initials }}" style="color: {{ $gv->avatar_bg }};">
                                            @if($gv->avatar_display_url)
                                                 <img class="gv-avatar-image" src="{{ $gv->avatar_display_url }}" alt="" loading="lazy">
                                            @else
                                                {{ $gv->initials }}
                                            @endif
                                        </div>
                                        <div class="gv-user-info">
                                            <button type="button" class="gv-user-name gv-user-name--clickable" title="Nhấp để sửa thông tin giảng viên">
                                                {{ $gv->full_name }}
                                            </button>
                                            @if($gv->title_label)
                                                <span class="gv-user-title">{{ $gv->title_label }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Email">
                                    <div class="gv-email-cell" title="{{ $gv->email_display }}">
                                        <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                        <span class="{{ $gv->email_display === 'Chưa có' ? 'text-muted' : '' }}">{{ $gv->email_display }}</span>
                                    </div>
                                </td>
                                <td data-label="SĐT / Tài khoản">
                                    <div class="gv-contact-stack">
                                        <div class="gv-contact-phone" title="Số điện thoại: {{ $gv->phone_display }}">
                                            <i class="fa fa-phone" aria-hidden="true"></i>
                                            <span class="{{ $gv->phone_display === 'Chưa có' ? 'text-muted' : '' }}">{{ $gv->phone_display }}</span>
                                        </div>
                                        <div class="gv-contact-username text-muted" title="Tài khoản: {{ $gv->username_label }}">
                                            <i class="fa fa-user-o" aria-hidden="true"></i>
                                            <span>{{ $gv->username_label }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Lớp phụ trách" style="text-align: center;">
                                    <span class="gv-metric-badge" title="Số lớp phụ trách">
                                        <strong>{{ $gv->so_lop }}</strong> lớp
                                    </span>
                                </td>
                                <td data-label="Buổi đã dạy" style="text-align: center;">
                                    <div class="gv-session-cell">
                                        <span class="gv-metric-badge" title="Số buổi đã dạy">
                                            <strong>{{ $gv->so_buoi ?? 0 }}</strong> buổi
                                        </span>
                                        @if($gv->rating_label !== '—')
                                            <span class="gv-rating-pill" title="{{ $gv->rating_title }}">
                                                <i class="fa fa-star text-warning" aria-hidden="true"></i> {{ $gv->rating_label }}
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Trạng thái" style="text-align: center;">
                                    <span class="gv-status {{ $gv->is_activated ? 'gv-status--active' : 'gv-status--inactive' }}">
                                        <i class="fa fa-circle" aria-hidden="true"></i> {{ $gv->status_label }}
                                    </span>
                                </td>
                                <td data-label="Thao tác" style="text-align: right;">
                                    <div class="gv-table-actions">
                                        <button type="button" class="gv-action gv-action--edit" aria-label="Sửa thông tin giảng viên"
                                            data-teacher-id="{{ $gv->id }}"
                                            data-hodem="{{ $gv->hodem ?? '' }}"
                                            data-ten="{{ $gv->ten ?? '' }}"
                                            data-email="{{ $gv->email_raw ?? '' }}"
                                            data-phone="{{ $gv->phone ?? '' }}"
                                            data-is-activated="{{ (int) ($gv->is_activated ?? 0) }}"
                                            data-gioitinh="{{ $gv->gioitinh ?? '' }}"
                                            data-ngaysinh="{{ $gv->ngaysinh_formatted ?? '' }}"
                                            data-username="{{ $gv->username ?? '' }}"
                                            data-ma-gv="{{ $gv->ma_gv ?? '' }}"
                                            data-chucdanh="{{ $gv->chucdanh ?? '' }}"
                                            data-avatar-url="{{ $gv->avatar_display_url ?? '' }}"
                                            data-don-gia-gio="{{ $gv->don_gia_gio ?? 150000 }}"
                                            data-don-gia-jlpt="{{ $gv->don_gia_jlpt ?? '' }}"
                                            data-don-gia-kaiwa="{{ $gv->don_gia_kaiwa ?? '' }}"
                                            title="Sửa thông tin">
                                            <i class="fa fa-pencil" aria-hidden="true"></i>
                                        </button>

                                        @if($gv->is_activated)
                                            <button type="button" class="gv-action gv-action--toggle gv-action--toggle-disable"
                                                data-url="{{ route('ad.center.teacher.toggle', $gv->id) }}"
                                                title="Vô hiệu hóa giảng viên" aria-label="Vô hiệu hóa giảng viên">
                                                <i class="fa fa-power-off" aria-hidden="true"></i>
                                            </button>
                                        @else
                                            <button type="button" class="gv-action gv-action--toggle gv-action--toggle-enable"
                                                data-url="{{ route('ad.center.teacher.toggle', $gv->id) }}"
                                                title="Kích hoạt giảng viên" aria-label="Kích hoạt giảng viên">
                                                <i class="fa fa-check" aria-hidden="true"></i>
                                            </button>
                                        @endif

                                        <form action="{{ url('/admincp/center/giang-vien/' . $gv->id . '/xoa') }}" method="POST" class="gv-remove-form">
                                            @csrf
                                            <button type="submit" class="gv-action gv-action--delete" title="Gỡ khỏi trung tâm" aria-label="Gỡ giảng viên khỏi trung tâm">
                                                <i class="fa fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        @include('center.partials.center_pagination', ['paginator' => $teachers, 'itemLabel' => 'giảng viên'])
    @endif
    </div>
</div>

<div class="modal fade gv-modal" id="editGvModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="gv-dialog-header">
                <button type="button" class="gv-dialog-close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                <h4 class="gv-dialog-title"><i class="fa fa-pencil"></i> Sửa thông tin giảng viên</h4>
            </div>
            <form id="editGvForm" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="modal-body modal-body-scroll">
                    <div class="form-group">
                        <label>Họ và tên <span class="req-star">*</span></label>
                        <input type="text" name="ho_ten" id="editGvHoTen" maxlength="20" class="form-control" placeholder="VD: Nguyễn Văn An">
                        <div class="invalid-feedback" id="editGvHoTenErr"><i class="fa fa-info-circle"></i> Vui lòng nhập họ và tên.</div>
                        <input type="hidden" name="hodem" id="editGvHodem">
                        <input type="hidden" name="ten" id="editGvTen">
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Mã giảng viên <span class="req-star">*</span></label>
                            <input type="text" name="ma_gv" id="editGvMaGv" maxlength="20" class="form-control" placeholder="VD: GV448, GV001...">
                            <div class="invalid-feedback" id="editGvMaGvErr"><i class="fa fa-info-circle"></i> Vui lòng nhập mã giảng viên.</div>
                        </div>
                        <div class="form-group">
                            <label>Tên hiển thị <small style="color:#64748b;font-weight:normal">(Tự động tạo)</small></label>
                            <input type="text" id="editGvDisplayName" readonly class="form-control" style="background-color:#f8fafc;cursor:default;font-weight:600;color:#1e293b;" placeholder="[Mã GV] [Họ tên giáo viên]">
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Email <span class="req-star">*</span></label>
                            <input type="email" name="username" id="editGvUsername" required maxlength="30" class="form-control" placeholder="giangvien@edura.edu.vn">
                            <div class="invalid-feedback" id="editGvUsernameErr"><i class="fa fa-info-circle"></i> Vui lòng nhập email.</div>
                        </div>
                        <div class="form-group">
                            <label>Chức danh</label>
                            <input type="text" name="chucdanh" id="editGvChucdanh" class="form-control" placeholder="VD: Thạc sĩ, Giảng viên...">
                            <div class="invalid-feedback" id="editGvChucdanhErr"><i class="fa fa-info-circle"></i> Chức danh không được quá 100 ký tự.</div>
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Mật khẩu mới</label>
                            <input type="password" name="password" id="editGvPassword" class="form-control" placeholder="Để trống nếu không đổi...">
                            <div class="invalid-feedback" id="editGvPasswordErr"><i class="fa fa-info-circle"></i> Mật khẩu phải có ít nhất 6 ký tự.</div>
                        </div>
                        <div class="form-group">
                            <label>Điện thoại</label>
                            <input type="text" name="phone" id="editGvPhone" class="form-control" placeholder="VD: 0912345678">
                            <div class="invalid-feedback" id="editGvPhoneErr"><i class="fa fa-info-circle"></i> Số điện thoại không hợp lệ.</div>
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <x-center.form-select id="editGvGioitinh" name="gioitinh" label="Giới tính" placeholder="Chọn giới tính" :options="[['value' => '0', 'label' => 'Nam'], ['value' => '1', 'label' => 'Nữ']]" selected="" />
                        </div>
                        <div class="form-group">
                            <label for="editGvNgaysinh_visible" class="center-form-select__label">Ngày sinh</label>
                            <x-center.form-date id="editGvNgaysinh" name="ngaysinh" label="Ngày sinh" :max="date('Y-m-d', strtotime('-18 years'))" />
                            <div class="invalid-feedback" id="editGvNgaysinhErr"><i class="fa fa-info-circle"></i> Giảng viên phải đủ 18 tuổi.</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Ảnh đại diện giảng viên (Avatar)</label>
                        <div class="avatar-wrap" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                            <div style="position:relative">
                                <div id="editAvatarPreviewBox" style="width:72px;height:72px;border-radius:12px;background:var(--primary-color,#8b1e1e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;font-weight:800;overflow:hidden;border:2px solid #e2e8f0;box-shadow:0 4px 12px rgba(139,30,30,.15)">
                                    <img id="editAvatarPreviewImg" src="" style="width:100%;height:100%;object-fit:cover;display:none" alt="Avatar">
                                    <span id="editAvatarPlaceholderText"><i class="fa fa-user"></i></span>
                                </div>
                            </div>
                            <div class="avatar-info" style="flex:1;min-width:200px">
                                <label class="gv-modal-action gv-modal-action--secondary" style="cursor:pointer;margin:0;display:inline-flex;">
                                    <i class="fa fa-upload"></i> Chọn ảnh Avatar
                                    <input type="file" id="editInputAvatar" accept=".jpg,.jpeg,.png,.gif,.webp" style="display:none">
                                </label>
                                <div style="font-size:11.5px;color:#64748b;margin-top:5px">Hỗ trợ JPG, PNG, WEBP (tối đa 5 MB). Khung cắt ảnh vuông 1:1.</div>
                                <input type="hidden" name="avatar_base64" id="editAvatarBase64">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <x-center.form-select id="editGvActive" name="is_activated" label="Trạng thái hoạt động" :show-placeholder="false" :options="[['value' => '1', 'label' => 'Hoạt động'], ['value' => '0', 'label' => 'Vô hiệu hóa']]" selected="1" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gv-modal-action gv-modal-action--secondary" data-dismiss="modal">Hủy</button>
                    <button id="editGvSubmitBtn" type="submit" class="gv-modal-action gv-modal-action--primary">
                        <i class="fa fa-save"></i> Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade gv-modal" id="addGvModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="gv-dialog-header">
                <button type="button" class="gv-dialog-close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                <h4 class="gv-dialog-title"><i class="fa fa-user-plus"></i> Thêm mới Giảng viên</h4>
            </div>
            <form id="addGvForm" action="{{ url('/admincp/center/giang-vien/them') }}" method="POST" enctype="multipart/form-data" novalidate>
                @csrf
                <div class="modal-body modal-body-scroll">
                    <div class="form-group">
                        <label>Họ và tên <span class="req-star">*</span></label>
                        <input type="text" id="addGvHoTen" name="ho_ten" maxlength="20" class="form-control" placeholder="VD: Nguyễn Văn An">
                        <div class="invalid-feedback" id="addGvHoTenErr"><i class="fa fa-info-circle"></i> Vui lòng nhập họ và tên.</div>
                        <input type="hidden" name="hodem" id="addGvHodem">
                        <input type="hidden" name="ten" id="addGvTen">
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Mã giảng viên <span class="req-star">*</span></label>
                            <input type="text" id="addGvMaGv" name="ma_gv" maxlength="20" class="form-control" placeholder="VD: GV448, GV001...">
                            <div class="invalid-feedback" id="addGvMaGvErr"><i class="fa fa-info-circle"></i> Vui lòng nhập mã giảng viên.</div>
                        </div>
                        <div class="form-group">
                            <label>Tên hiển thị <small style="color:#64748b;font-weight:normal">(Tự động tạo)</small></label>
                            <input type="text" id="addGvDisplayName" readonly class="form-control" style="background-color:#f8fafc;cursor:default;font-weight:600;color:#1e293b;" placeholder="[Mã GV] [Họ tên giáo viên]">
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Email <span class="req-star">*</span></label>
                            <input type="email" id="addGvUsername" name="username" required maxlength="30" class="form-control" placeholder="giangvien@edura.edu.vn">
                            <div id="addGvUsernameErr" class="invalid-feedback"><i class="fa fa-info-circle"></i> Vui lòng nhập email.</div>
                        </div>
                        <div class="form-group">
                            <label>Mật khẩu <span class="req-star">*</span></label>
                            <input type="password" id="addGvPassword" name="password" class="form-control" placeholder="Tối thiểu 6 ký tự">
                            <div class="invalid-feedback" id="addGvPasswordErr"><i class="fa fa-info-circle"></i> Vui lòng nhập mật khẩu.</div>
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <label>Chức danh</label>
                            <input type="text" id="addGvChucdanh" name="chucdanh" class="form-control" placeholder="VD: Thạc sĩ, Giảng viên chính...">
                            <div class="invalid-feedback" id="addGvChucdanhErr"><i class="fa fa-info-circle"></i> Chức danh không được quá 100 ký tự.</div>
                        </div>
                        <div class="form-group">
                            <label>Điện thoại</label>
                            <input type="text" id="addGvPhone" name="phone" class="form-control" placeholder="VD: 0912345678">
                            <div id="addGvPhoneErr" class="invalid-feedback"><i class="fa fa-info-circle"></i> Số điện thoại không hợp lệ.</div>
                        </div>
                    </div>
                    <div class="gv-form-row">
                        <div class="form-group">
                            <x-center.form-select id="addGvGioitinh" name="gioitinh" label="Giới tính" placeholder="Chọn giới tính" :options="[['value' => '0', 'label' => 'Nam'], ['value' => '1', 'label' => 'Nữ']]" selected="" />
                        </div>
                        <div class="form-group">
                            <label for="addGvNgaysinh_visible" class="center-form-select__label">Ngày sinh</label>
                            <x-center.form-date id="addGvNgaysinh" name="ngaysinh" label="Ngày sinh" :max="date('Y-m-d', strtotime('-18 years'))" />
                            <div class="invalid-feedback" id="addGvNgaysinhErr"><i class="fa fa-info-circle"></i> Giảng viên phải đủ 18 tuổi.</div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Ảnh đại diện giảng viên (Avatar)</label>
                        <div class="avatar-wrap" style="display:flex;align-items:center;gap:16px;flex-wrap:wrap">
                            <div style="position:relative">
                                <div id="addAvatarPreviewBox" style="width:72px;height:72px;border-radius:12px;background:var(--primary-color,#8b1e1e);display:flex;align-items:center;justify-content:center;color:#fff;font-size:24px;font-weight:800;overflow:hidden;border:2px solid #e2e8f0;box-shadow:0 4px 12px rgba(139,30,30,.15)">
                                    <img id="addAvatarPreviewImg" src="" style="width:100%;height:100%;object-fit:cover;display:none" alt="Avatar">
                                    <span id="addAvatarPlaceholderText"><i class="fa fa-user"></i></span>
                                </div>
                            </div>
                            <div class="avatar-info" style="flex:1;min-width:200px">
                                <label class="gv-modal-action gv-modal-action--secondary" style="cursor:pointer;margin:0;display:inline-flex;">
                                    <i class="fa fa-upload"></i> Chọn ảnh Avatar
                                    <input type="file" id="addInputAvatar" accept=".jpg,.jpeg,.png,.gif,.webp" style="display:none">
                                </label>
                                <div style="font-size:11.5px;color:#64748b;margin-top:5px">Hỗ trợ JPG, PNG, WEBP (tối đa 5 MB). Khung cắt ảnh vuông 1:1.</div>
                                <input type="hidden" name="avatar_base64" id="addAvatarBase64">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <x-center.form-select id="addGvActive" name="is_activated" label="Trạng thái" :show-placeholder="false" :options="[['value' => '1', 'label' => 'Hoạt động'], ['value' => '0', 'label' => 'Vô hiệu hóa']]" selected="1" />
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="gv-modal-action gv-modal-action--secondary" data-dismiss="modal">Hủy</button>
                    <button id="addGvSubmitBtn" type="submit" class="gv-modal-action gv-modal-action--primary">
                        <i class="fa fa-save"></i> Thêm giảng viên
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="crop-avatar-modal" class="bhtt-delete-overlay">
    <div style="width:min(100%,520px);background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 24px 48px rgba(0,0,0,.25);position:relative">
        <div style="background:#ffffff;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;border-bottom:1px solid #f1f5f9;border-radius:16px 16px 0 0">
            <h4 style="margin:0;font-size:16px;font-weight:700;color:#0f172a;display:flex;align-items:center;gap:10px">
                <i class="fa fa-crop" style="color:var(--primary-color,#8b1e1e);font-size:17px"></i>
                <span>Cắt ảnh Avatar giảng viên</span>
            </h4>
            <button type="button" id="btn-cancel-crop-x" style="background:transparent;border:none;color:#94a3b8;font-size:22px;cursor:pointer;line-height:1;padding:4px 8px;border-radius:8px;transition:all .15s ease">&times;</button>
        </div>
        <div style="padding:20px;text-align:center">
            <div style="max-height:360px;overflow:hidden;background:#f8fafc;border-radius:10px;border:1px solid #e2e8f0">
                <img id="image-to-crop" style="max-width:100%;display:block">
            </div>
        </div>
        <div style="padding:14px 20px;background:#f8fafc;border-top:1px solid #e2e8f0;display:flex;justify-content:flex-end;gap:10px">
            <button type="button" id="btn-cancel-crop" class="gv-modal-action gv-modal-action--secondary">Hủy</button>
            <button type="button" id="btn-save-crop" class="gv-modal-action gv-modal-action--primary"><i class="fa fa-check"></i> Cắt & Sử dụng ảnh</button>
        </div>
    </div>
</div>

<div class="modal fade gv-modal" id="importGvModal" tabindex="-1" role="dialog">
    <div class="modal-dialog gv-modal-import" id="importGvDialog" role="document">
        <div class="modal-content">
            <div class="gv-dialog-header">
                <button type="button" class="gv-dialog-close" data-dismiss="modal" aria-label="Đóng">&times;</button>
                <h4 class="gv-dialog-title"><i class="fa fa-upload"></i> Import Giảng viên từ file Excel</h4>
            </div>
            <div class="modal-body modal-body-scroll">
                <div id="import-gv-error" class="gv-import-error" style="display: none;"></div>
                
                <div class="gv-import-upload">
                    <div>
                        <a href="{{ route('ad.center.teacher.import.template') }}" class="gv-template-download" title="Tải xuống file mẫu chuẩn">
                            <i class="fa fa-file-excel-o"></i>
                            <div>
                                <strong>Tải file mẫu Excel (.xlsx)</strong>
                                <small>Cấu trúc dữ liệu chuẩn Edura dành cho giảng viên</small>
                            </div>
                            <i class="fa fa-download"></i>
                        </a>
                    </div>
                    <div>
                        <label for="import-gv-file" id="importGvDropzone" class="gv-import-dropzone" tabindex="0">
                            <i class="fa fa-cloud-upload"></i>
                            <span>Chọn file từ máy tính hoặc kéo thả vào đây</span>
                            <span id="file-name-display">
                                Hỗ trợ định dạng file .xlsx, .xls, .csv
                            </span>
                            <input type="file" id="import-gv-file" accept=".xlsx,.xls,.csv" style="display: none;">
                        </label>
                    </div>
                </div>

                <div class="hv-import-guide-wrap">
                    <div class="hv-guide-table-wrap">
                        <table class="table table-bordered hv-guide-table">
                            <thead>
                                <tr>
                                    <th style="width: 140px;">Tên cột file</th>
                                    <th style="width: 105px; text-align: center;">Tính chất</th>
                                    <th>Quy tắc &amp; Diễn giải</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><code>ma_gv</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                    <td>Mã giảng viên (nhập thủ công, tối đa 20 ký tự). Chỉ gồm chữ cái, chữ số và <code>@ - . _</code>. Không chứa khoảng trắng. Không trùng trong file &amp; hệ thống.</td>
                                </tr>
                                <tr>
                                    <td><code>ho_ten</code><br><small style="color:#64748b">hoặc <code>hodem</code> &amp; <code>ten</code></small></td>
                                    <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                    <td>Họ và tên giảng viên (tối đa 20 ký tự, không chứa số hoặc ký tự đặc biệt). Có thể nhập 1 cột <code>ho_ten</code> (hệ thống tự tách) hoặc 2 cột <code>hodem</code> &amp; <code>ten</code>. Khoảng trắng thừa sẽ tự động gộp thành 1.</td>
                                </tr>
                                <tr>
                                    <td><code>email</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                    <td>Email đăng nhập / liên hệ (ví dụ: <code>giangvien@edura.edu.vn</code>). Tối đa 30 ký tự, không trùng trong file &amp; trên hệ thống.</td>
                                </tr>
                                <tr>
                                    <td><code>password</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-required">Bắt buộc</span></td>
                                    <td>Mật khẩu tài khoản giảng viên, tối thiểu 6 ký tự.</td>
                                </tr>
                                <tr>
                                    <td><code>chucdanh</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                    <td>Chức danh giảng viên (ví dụ: Thạc sĩ, Giảng viên chính...). Tối đa 100 ký tự. Có thể để trống hoặc thiếu cột này trong file.</td>
                                </tr>
                                <tr>
                                    <td><code>phone</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                    <td>Số điện thoại (từ 5 đến 20 ký tự). Chỉ gồm chữ số và các ký tự <code>+ - . ( )</code>. Không trùng lặp. Có thể để trống hoặc thiếu cột này trong file.</td>
                                </tr>
                                <tr>
                                    <td><code>gioitinh</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                    <td>Chấp nhận: Nam/Nữ, 0/1. <b>Nếu để trống hoặc thiếu cột:</b> mặc định là <b>Nam</b>.</td>
                                </tr>
                                <tr>
                                    <td><code>ngaysinh</code></td>
                                    <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                    <td>Ngày sinh theo định dạng <code>yyyy-mm-dd</code> hoặc <code>dd/mm/yyyy</code>. Giảng viên phải đủ 18 tuổi. Có thể để trống hoặc thiếu cột này trong file.</td>
                                </tr>
                                <tr>
                                    <td><code>is_activated</code><br><small style="color:#64748b">hoặc <code>status</code></small></td>
                                    <td style="text-align: center;"><span class="hv-badge-optional">Tùy chọn</span></td>
                                    <td>Trạng thái hoạt động (1 / Hoạt động, 0 / Vô hiệu hóa). <b>Nếu để trống hoặc thiếu cột:</b> mặc định là <b>Hoạt động</b> (1).</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div style="margin-top: 8px; font-size: 11.5px; color: #475569; line-height: 1.5; padding: 10px 14px; background: #f8fafc; border-radius: 8px; border: 1px solid #e2e8f0;">
                        <i class="fa fa-info-circle" style="color: var(--primary-color, #1E3A8A); margin-right: 4px;"></i>
                        <b>Lưu ý quan trọng:</b> Tên hiển thị (<code>display_name</code>) sẽ được hệ thống tự động sinh theo công thức <code>[Mã giảng viên] [Họ và tên]</code>. Các cột không bắt buộc (chức danh, số điện thoại, giới tính, ngày sinh, trạng thái) có thể bỏ trống hoặc không cần xuất hiện trong file Excel. Khi xem trước bảng giảng viên, bạn có thể bấm <b>"Bỏ các dòng lỗi"</b> để tự động loại bỏ nhanh các dòng đỏ không hợp lệ trước khi bấm Xác nhận Import.
                    </div>
                </div>

                <div id="import-gv-preview" class="gv-import-preview" style="display: none;">
                    <div class="gv-import-preview-head" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:8px">
                        <div>
                            <strong><i class="fa fa-table"></i> Xem trước dữ liệu (<span id="import-gv-count">0</span> giảng viên)</strong>
                            <span style="display:block;margin-top:2px">Kiểm tra danh sách trước khi xác nhận import. Dòng thiếu thông tin phụ vẫn hợp lệ (bổ sung sau).</span>
                        </div>
                        <div style="display:flex;gap:8px;align-items:center">
                            <button type="button" id="removeInvalidGvRowsBtn" class="hv-filter-invalid-btn" style="display:none;" title="Xóa tất cả các dòng đang bị lỗi khỏi danh sách">
                                <i class="fa fa-trash-o"></i> Bỏ các dòng lỗi
                            </button>
                        </div>
                    </div>
                    <div class="center-data-table-scroll-hint scroll-hint-mobile" id="importGvPreviewScrollHint">
                        <i class="fa fa-arrows-h" aria-hidden="true"></i> Cuộn ngang để xem toàn bộ bảng
                    </div>
                    <div class="modal-table-container">
                        <table class="table table-bordered table-hover gv-import-table">
                            <thead>
                                <tr>
                                    <th style="width: 36px; text-align: center;">#</th>
                                    <th style="min-width: 90px;">Mã GV</th>
                                    <th>Họ và tên</th>
                                    <th>Email</th>
                                    <th>Mật khẩu</th>
                                    <th>Chức danh</th>
                                    <th>SĐT</th>
                                    <th>Ngày sinh</th>
                                    <th style="text-align: center;">Giới tính</th>
                                    <th style="text-align: center;">Trạng thái</th>
                                    <th class="gv-status-col" style="min-width: 180px; text-align: center;">Kiểm tra</th>
                                    <th style="width: 48px; text-align: center;">Bỏ</th>
                                </tr>
                            </thead>
                            <tbody id="import-gv-tbody"></tbody>
                        </table>
                    </div>
                    <div id="import-gv-legend" class="gv-import-legend">
                        <span><span style="display: inline-block; width: 12px; height: 12px; background: #ffffff; border: 1px solid #cbd5e1; border-radius: 3px; margin-right: 6px; vertical-align: middle;"></span>Hợp lệ</span>
                        <span><span style="display: inline-block; width: 12px; height: 12px; background: #fef2f2; border: 1px solid #fecaca; border-radius: 3px; margin-right: 6px; vertical-align: middle;"></span>Lỗi / Thiếu trường bắt buộc / Trùng lặp</span>
                    </div>
                </div>

                <div id="import-gv-empty" class="gv-import-empty" style="display: none;">
                    <i class="fa fa-inbox"></i>
                    Không tìm thấy dữ liệu giảng viên hợp lệ trong file
                </div>
            </div>
            <div class="modal-footer gv-import-footer">
                <div id="import-gv-valid-count" class="gv-import-valid-count" style="display: none;"></div>
                <div class="gv-import-footer-actions">
                    <button type="button" data-dismiss="modal" class="gv-modal-action gv-modal-action--secondary">Hủy</button>
                    <button type="button" id="import-gv-confirm" class="gv-modal-action gv-modal-action--primary" style="display: none;">
                        <i class="fa fa-cloud-upload"></i> Xác nhận Import
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@include('center.partials.center_confirm_modal', [
    'modalId' => 'gvRemoveModal',
    'title' => 'Gỡ giảng viên khỏi trung tâm',
    'message' => 'Bạn chắc chắn muốn gỡ giảng viên này khỏi trung tâm?',
    'icon' => 'fa-trash',
    'type' => 'danger',
    'cancelId' => 'gvRemoveCancel',
    'confirmId' => 'gvRemoveConfirm',
    'confirmText' => 'Gỡ giảng viên',
])

<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
<script>
(function() {
    const jsConfig = @json($jsConstants);
    const existingGvMaGvs = new Set(@json($existingMaGvs ?? []));
    const existingGvUsernames = new Set(@json($existingUsernames ?? []));
    const existingGvEmails = new Set(@json($existingEmails ?? []));
    const existingGvPhones = new Set(@json($existingPhones ?? []));
    let importedGvData = [];
    let importedGvCount = 0;
    let currentEditTeacherId = null;

    document.addEventListener('error', function(event) {
        const image = event.target;

        if (!(image instanceof HTMLImageElement) || !image.matches('.gv-avatar-image')) {
            return;
        }

        const avatar = image.closest('.gv-avatar');

        if (!avatar) {
            return;
        }

        image.remove();
        avatar.textContent = avatar.dataset.fallback || '';
    }, true);

    function formatDisplayName(maGv, hoTen) {
        const code = (maGv || '').trim();
        const fullName = (hoTen || '').replace(/\s+/g, ' ').trim();

        if (!code) return fullName;
        if (!fullName) return code;

        return (code + ' ' + fullName).replace(/\s+/g, ' ').trim();
    }

    function updateAddPreview() {
        const maGv = document.getElementById('addGvMaGv')?.value || '';
        const hoTen = document.getElementById('addGvHoTen')?.value || '';
        const previewEl = document.getElementById('addGvDisplayName');

        if (previewEl) {
            previewEl.value = formatDisplayName(maGv, hoTen);
        }
    }

    function updateEditPreview() {
        const maGv = document.getElementById('editGvMaGv')?.value || '';
        const hoTen = document.getElementById('editGvHoTen')?.value || '';
        const previewEl = document.getElementById('editGvDisplayName');

        if (previewEl) {
            previewEl.value = formatDisplayName(maGv, hoTen);
        }
    }

    let currentCropTarget = null;
    let cropper = null;
    const cropModal = document.getElementById('crop-avatar-modal');
    const imageToCrop = document.getElementById('image-to-crop');
    const btnSaveCrop = document.getElementById('btn-save-crop');
    const btnCancelCrop = document.getElementById('btn-cancel-crop');
    const btnCancelCropX = document.getElementById('btn-cancel-crop-x');

    function handleAvatarSelect(e, target) {
        const files = e.target.files;
        if (!files || !files.length) return;
        const file = files[0];
        const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (!allowedTypes.includes(file.type)) {
            alert('Ảnh đại diện chỉ chấp nhận JPEG, PNG, GIF hoặc WEBP.');
            e.target.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Ảnh đại diện không được vượt quá 5 MB.');
            e.target.value = '';
            return;
        }

        currentCropTarget = target;
        const reader = new FileReader();
        reader.onload = function(evt) {
            if (imageToCrop) imageToCrop.src = evt.target.result;
            if (cropModal) cropModal.classList.add('is-visible');

            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
            setTimeout(function() {
                if (typeof Cropper !== 'undefined' && imageToCrop) {
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: 1,
                        viewMode: 1,
                        background: false,
                        autoCropArea: 0.9,
                    });
                }
            }, 150);
        };
        reader.readAsDataURL(file);
        e.target.value = '';
    }

    function closeCropModal() {
        if (cropModal) cropModal.classList.remove('is-visible');
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
        currentCropTarget = null;
    }

    if (btnCancelCrop) btnCancelCrop.addEventListener('click', closeCropModal);
    if (btnCancelCropX) btnCancelCropX.addEventListener('click', closeCropModal);
    if (cropModal) {
        cropModal.addEventListener('click', function(e) {
            if (e.target === cropModal) closeCropModal();
        });
    }

    if (btnSaveCrop) {
        btnSaveCrop.addEventListener('click', function() {
            if (!cropper) return;
            const canvas = cropper.getCroppedCanvas({ width: 300, height: 300 });
            const base64data = canvas.toDataURL('image/jpeg');

            if (currentCropTarget === 'add') {
                const b64Input = document.getElementById('addAvatarBase64');
                const previewImg = document.getElementById('addAvatarPreviewImg');
                const placeholder = document.getElementById('addAvatarPlaceholderText');
                if (b64Input) b64Input.value = base64data;
                if (previewImg) {
                    previewImg.src = base64data;
                    previewImg.style.display = 'block';
                }
                if (placeholder) placeholder.style.display = 'none';
            } else if (currentCropTarget === 'edit') {
                const b64Input = document.getElementById('editAvatarBase64');
                const previewImg = document.getElementById('editAvatarPreviewImg');
                const placeholder = document.getElementById('editAvatarPlaceholderText');
                if (b64Input) b64Input.value = base64data;
                if (previewImg) {
                    previewImg.src = base64data;
                    previewImg.style.display = 'block';
                }
                if (placeholder) placeholder.style.display = 'none';
            }

            closeCropModal();
        });
    }

    document.getElementById('addInputAvatar')?.addEventListener('change', function(e) {
        handleAvatarSelect(e, 'add');
    });
    document.getElementById('editInputAvatar')?.addEventListener('change', function(e) {
        handleAvatarSelect(e, 'edit');
    });

    window.openAddGVModal = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        const addForm = document.getElementById('addGvForm');
        if (addForm) {
            addForm.querySelectorAll('.form-control').forEach(function(input) {
                input.classList.remove('is-invalid');
            });
            addForm.reset();
        }
        const submitBtn = document.getElementById('addGvSubmitBtn');
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.style.opacity = '1';
            submitBtn.innerHTML = '<i class="fa fa-save"></i> Thêm giảng viên';
        }
        const maGvInput = document.getElementById('addGvMaGv');
        if (maGvInput) {
            maGvInput.value = '';
        }
        const hoTenInput = document.getElementById('addGvHoTen');
        if (hoTenInput) {
            hoTenInput.value = '';
        }
        updateAddPreview();

        const addAvatarImg = document.getElementById('addAvatarPreviewImg');
        const addAvatarPlaceholder = document.getElementById('addAvatarPlaceholderText');
        const addAvatarBase64 = document.getElementById('addAvatarBase64');
        const addInputAvatar = document.getElementById('addInputAvatar');
        if (addAvatarBase64) addAvatarBase64.value = '';
        if (addInputAvatar) addInputAvatar.value = '';
        if (addAvatarImg) {
            addAvatarImg.src = '';
            addAvatarImg.style.display = 'none';
        }
        if (addAvatarPlaceholder) addAvatarPlaceholder.style.display = 'block';

        $('#addGvModal').modal('show');
    };

    window.openImportGVModal = function(e) {
        if (e) {
            e.preventDefault();
            e.stopPropagation();
        }
        $('#importGvModal').modal('show');
    };

    function setFieldError(input, errElem, message) {
        if (input) input.classList.add('is-invalid');
        if (errElem) {
            errElem.innerHTML = '<i class="fa fa-info-circle"></i> ' + message;
        }
    }

    function clearFieldError(input, errElem) {
        if (input) input.classList.remove('is-invalid');
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    const phoneRegex = /^[0-9+\-.\s()]+$/;
    const nameRegex = /^[\p{L}\p{M}\s]+$/u;
    const maGvRegex = /^[a-zA-Z0-9@._-]+$/;

    function checkFieldDuplicate(field, value, excludeId, input, errElem, dupMessage) {
        if (!value) return;
        const data = { field: field, value: value };
        if (excludeId) data.id = excludeId;

        $.ajax({
            url: jsConfig.checkUrl,
            method: 'GET',
            data: data,
            success: function(res) {
                if (res.exists) {
                    setFieldError(input, errElem, dupMessage);
                }
            }
        });
    }

    function validateAddHoTen(trimInput = true) {
        const input = document.getElementById('addGvHoTen');
        const err = document.getElementById('addGvHoTenErr');
        if (!input) return true;
        if (trimInput) {
            input.value = input.value.replace(/\s+/g, ' ').trim();
        }
        const val = input.value.replace(/\s+/g, ' ').trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập họ và tên.');
            return false;
        }
        if (val.length > 20) {
            setFieldError(input, err, 'Họ và tên không được vượt quá 20 ký tự.');
            return false;
        }
        if (!nameRegex.test(val)) {
            setFieldError(input, err, 'Họ và tên không được chứa số hoặc ký tự đặc biệt.');
            return false;
        }
        clearFieldError(input, err);
        const parts = val.split(' ');
        const ten = parts.length > 1 ? parts.pop() : parts[0];
        const hodem = parts.join(' ');
        const hodemEl = document.getElementById('addGvHodem');
        const tenEl = document.getElementById('addGvTen');
        if (hodemEl) hodemEl.value = hodem;
        if (tenEl) tenEl.value = ten;
        return true;
    }

    function validateAddMaGv(checkAsync = true) {
        const input = document.getElementById('addGvMaGv');
        const err = document.getElementById('addGvMaGvErr');
        if (!input) return true;
        const val = input.value.trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập mã giảng viên.');
            return false;
        }
        if (val.length > 20) {
            setFieldError(input, err, 'Mã giảng viên không được vượt quá 20 ký tự.');
            return false;
        }
        if (/\s/.test(val)) {
            setFieldError(input, err, 'Mã giảng viên không được chứa khoảng trắng.');
            return false;
        }
        if (!maGvRegex.test(val)) {
            setFieldError(input, err, 'Mã giảng viên không được chứa ký tự đặc biệt (chỉ cho phép @, -, ., _).');
            return false;
        }
        if (existingGvMaGvs.has(val.toLowerCase())) {
            setFieldError(input, err, 'Mã giảng viên đã tồn tại.');
            return false;
        }
        clearFieldError(input, err);
        if (checkAsync) {
            checkFieldDuplicate('ma_gv', val, null, input, err, 'Mã giảng viên đã tồn tại.');
        }
        return true;
    }

    function validateAddEmail(checkAsync = true) {
        const input = document.getElementById('addGvUsername');
        const err = document.getElementById('addGvUsernameErr');
        if (!input) return true;
        const val = input.value.trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập email.');
            return false;
        }
        if (val.length > 30) {
            setFieldError(input, err, 'Email không được vượt quá 30 ký tự.');
            return false;
        }
        if (!emailRegex.test(val)) {
            setFieldError(input, err, 'Email không đúng định dạng (Ví dụ: giangvien@edura.edu.vn).');
            return false;
        }
        if (existingGvEmails.has(val.toLowerCase()) || existingGvUsernames.has(val.toLowerCase())) {
            setFieldError(input, err, 'Email đã tồn tại.');
            return false;
        }
        clearFieldError(input, err);
        if (checkAsync) {
            checkFieldDuplicate('email', val, null, input, err, 'Email đã tồn tại.');
        }
        return true;
    }

    function validateAddPassword() {
        const input = document.getElementById('addGvPassword');
        const err = document.getElementById('addGvPasswordErr');
        if (!input) return true;
        const val = input.value;
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập mật khẩu.');
            return false;
        }
        if (val.length < 6) {
            setFieldError(input, err, 'Mật khẩu phải có ít nhất 6 ký tự.');
            return false;
        }
        clearFieldError(input, err);
        return true;
    }

    function validateAddPhone(checkAsync = true) {
        const input = document.getElementById('addGvPhone');
        const err = document.getElementById('addGvPhoneErr');
        if (!input) return true;
        const val = input.value.trim();
        if (val) {
            if (val.length < 5 || val.length > 20) {
                setFieldError(input, err, 'Số điện thoại phải từ 5 đến 20 ký tự.');
                return false;
            }
            if (!phoneRegex.test(val)) {
                setFieldError(input, err, 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( ).');
                return false;
            }
            if (existingGvPhones.has(val)) {
                setFieldError(input, err, 'Số điện thoại đã tồn tại.');
                return false;
            }
            clearFieldError(input, err);
            if (checkAsync) {
                checkFieldDuplicate('phone', val, null, input, err, 'Số điện thoại đã tồn tại.');
            }
            return true;
        }
        clearFieldError(input, err);
        return true;
    }

    function validateAddChucdanh() {
        const input = document.getElementById('addGvChucdanh');
        const err = document.getElementById('addGvChucdanhErr');
        if (!input) return true;
        const val = input.value.trim();
        if (val && val.length > 100) {
            setFieldError(input, err, 'Chức danh không được vượt quá 100 ký tự.');
            return false;
        }
        clearFieldError(input, err);
        return true;
    }

    function validateEditHoTen(trimInput = true) {
        const input = document.getElementById('editGvHoTen');
        const err = document.getElementById('editGvHoTenErr');
        if (!input) return true;
        if (trimInput) {
            input.value = input.value.replace(/\s+/g, ' ').trim();
        }
        const val = input.value.replace(/\s+/g, ' ').trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập họ và tên.');
            return false;
        }
        if (val.length > 20) {
            setFieldError(input, err, 'Họ và tên không được vượt quá 20 ký tự.');
            return false;
        }
        if (!nameRegex.test(val)) {
            setFieldError(input, err, 'Họ và tên không được chứa số hoặc ký tự đặc biệt.');
            return false;
        }
        clearFieldError(input, err);
        const parts = val.split(' ');
        const ten = parts.length > 1 ? parts.pop() : parts[0];
        const hodem = parts.join(' ');
        const hodemEl = document.getElementById('editGvHodem');
        const tenEl = document.getElementById('editGvTen');
        if (hodemEl) hodemEl.value = hodem;
        if (tenEl) tenEl.value = ten;
        return true;
    }

    function validateEditMaGv(checkAsync = true) {
        const input = document.getElementById('editGvMaGv');
        const err = document.getElementById('editGvMaGvErr');
        if (!input) return true;
        const val = input.value.trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập mã giảng viên.');
            return false;
        }
        if (val.length > 20) {
            setFieldError(input, err, 'Mã giảng viên không được vượt quá 20 ký tự.');
            return false;
        }
        if (/\s/.test(val)) {
            setFieldError(input, err, 'Mã giảng viên không được chứa khoảng trắng.');
            return false;
        }
        if (!maGvRegex.test(val)) {
            setFieldError(input, err, 'Mã giảng viên không được chứa ký tự đặc biệt (chỉ cho phép @, -, ., _).');
            return false;
        }
        clearFieldError(input, err);
        if (checkAsync && currentEditTeacherId) {
            checkFieldDuplicate('ma_gv', val, currentEditTeacherId, input, err, 'Mã giảng viên đã tồn tại.');
        }
        return true;
    }

    function validateEditEmail(checkAsync = true) {
        const input = document.getElementById('editGvUsername');
        const err = document.getElementById('editGvUsernameErr');
        if (!input) return true;
        const val = input.value.trim();
        if (!val) {
            setFieldError(input, err, 'Vui lòng nhập email.');
            return false;
        }
        if (val.length > 30) {
            setFieldError(input, err, 'Email không được vượt quá 30 ký tự.');
            return false;
        }
        if (!emailRegex.test(val)) {
            setFieldError(input, err, 'Email không đúng định dạng (Ví dụ: giangvien@edura.edu.vn).');
            return false;
        }
        clearFieldError(input, err);
        if (checkAsync && currentEditTeacherId) {
            checkFieldDuplicate('email', val, currentEditTeacherId, input, err, 'Email đã tồn tại.');
        }
        return true;
    }

    function validateEditPassword() {
        const input = document.getElementById('editGvPassword');
        const err = document.getElementById('editGvPasswordErr');
        if (!input) return true;
        const val = input.value;
        if (val && val.length < 6) {
            setFieldError(input, err, 'Mật khẩu phải có ít nhất 6 ký tự.');
            return false;
        }
        clearFieldError(input, err);
        return true;
    }

    function validateEditPhone(checkAsync = true) {
        const input = document.getElementById('editGvPhone');
        const err = document.getElementById('editGvPhoneErr');
        if (!input) return true;
        const val = input.value.trim();
        if (val) {
            if (val.length < 5 || val.length > 20) {
                setFieldError(input, err, 'Số điện thoại phải từ 5 đến 20 ký tự.');
                return false;
            }
            if (!phoneRegex.test(val)) {
                setFieldError(input, err, 'Số điện thoại chỉ được chứa chữ số và các ký tự + - . ( ).');
                return false;
            }
            clearFieldError(input, err);
            if (checkAsync && currentEditTeacherId) {
                checkFieldDuplicate('phone', val, currentEditTeacherId, input, err, 'Số điện thoại đã tồn tại.');
            }
            return true;
        }
        clearFieldError(input, err);
        return true;
    }

    function validateEditChucdanh() {
        const input = document.getElementById('editGvChucdanh');
        const err = document.getElementById('editGvChucdanhErr');
        if (!input) return true;
        const val = input.value.trim();
        if (val && val.length > 100) {
            setFieldError(input, err, 'Chức danh không được vượt quá 100 ký tự.');
            return false;
        }
        clearFieldError(input, err);
        return true;
    }

    function isAtLeast18YearsOld(dateStr) {
        if (!dateStr) return true;
        let y, m, d;
        if (dateStr.includes('-')) {
            const parts = dateStr.split('-');
            if (parts.length === 3) {
                y = parseInt(parts[0], 10);
                m = parseInt(parts[1], 10);
                d = parseInt(parts[2], 10);
            }
        } else if (dateStr.includes('/')) {
            const parts = dateStr.split('/');
            if (parts.length === 3) {
                d = parseInt(parts[0], 10);
                m = parseInt(parts[1], 10);
                y = parseInt(parts[2], 10);
            }
        }
        if (!y || !m || !d || isNaN(y) || isNaN(m) || isNaN(d)) return false;
        const dob = new Date(y, m - 1, d);
        if (isNaN(dob.getTime())) return false;
        const today = new Date();
        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
            age--;
        }
        return age >= 18;
    }

    function validateAddNgaysinh() {
        const hiddenInput = document.getElementById('addGvNgaysinh');
        const visibleInput = document.getElementById('addGvNgaysinh_visible');
        const err = document.getElementById('addGvNgaysinhErr');
        const targetEl = visibleInput || hiddenInput;
        if (!targetEl) return true;
        const val = (hiddenInput && hiddenInput.value) ? hiddenInput.value.trim() : (visibleInput ? visibleInput.value.trim() : '');
        if (!val) {
            clearFieldError(targetEl, err);
            return true;
        }
        if (!isAtLeast18YearsOld(val)) {
            setFieldError(targetEl, err, 'Giảng viên phải đủ 18 tuổi.');
            return false;
        }
        clearFieldError(targetEl, err);
        return true;
    }

    function validateEditNgaysinh() {
        const hiddenInput = document.getElementById('editGvNgaysinh');
        const visibleInput = document.getElementById('editGvNgaysinh_visible');
        const err = document.getElementById('editGvNgaysinhErr');
        const targetEl = visibleInput || hiddenInput;
        if (!targetEl) return true;
        const val = (hiddenInput && hiddenInput.value) ? hiddenInput.value.trim() : (visibleInput ? visibleInput.value.trim() : '');
        if (!val) {
            clearFieldError(targetEl, err);
            return true;
        }
        if (!isAtLeast18YearsOld(val)) {
            setFieldError(targetEl, err, 'Giảng viên phải đủ 18 tuổi.');
            return false;
        }
        clearFieldError(targetEl, err);
        return true;
    }

    document.addEventListener('DOMContentLoaded', function() {
        ['addGvNgaysinh', 'editGvNgaysinh'].forEach(function(id) {
            const dateInput = document.getElementById(id);
            dateInput?._centerFormDate?.update({ position: 'top left' });
        });

        const filterForm = document.getElementById('filterForm');
        const results = document.getElementById('gv-results');
        const stats = document.getElementById('gv-stats');
        const loadError = document.getElementById('gv-load-error');
        const quickSearchForm = document.getElementById('gvQuickSearchForm');
        const quickSearchInput = document.getElementById('gvQuickSearchInput');
        const quickSortSelect = document.getElementById('gvQuickSort');
        let activeRequest = null;
        let quickSearchTimeout = null;

        function syncFilters(url) {
            const params = new URL(url, window.location.origin).searchParams;
            filterForm.querySelectorAll('input[name], select[name]').forEach(function(field) {
                field.value = params.get(field.name) ?? (field.name === 'sort' ? 'newest' : '');
                if (field.tagName === 'SELECT') window.CenterFormSelect?.sync(field);
            });
            if (quickSearchInput) {
                quickSearchInput.value = params.get('q') ?? '';
            }
            if (quickSortSelect) {
                quickSortSelect.value = params.get('sort') ?? 'newest';
                window.CenterFormSelect?.sync(quickSortSelect);
            }
        }

        async function loadTeachers(url, updateHistory) {
            if (activeRequest) activeRequest.abort();
            const controller = new AbortController();
            activeRequest = controller;
            results.setAttribute('aria-busy', 'true');
            loadError.hidden = true;

            try {
                const response = await fetch(url, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                    credentials: 'same-origin',
                    signal: controller.signal,
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const nextResults = page.getElementById('gv-results');
                const nextStats = page.getElementById('gv-stats');
                if (!nextResults || !nextStats) throw new Error('Invalid teacher response');
                if (activeRequest !== controller) return;

                results.innerHTML = nextResults.innerHTML;
                stats.innerHTML = nextStats.innerHTML;
                const badge = document.querySelector('.gv-page .center-page-header-badge');
                const nextBadge = page.querySelector('.gv-page .center-page-header-badge');
                if (badge && nextBadge) badge.textContent = nextBadge.textContent;
                if (updateHistory) window.history.pushState(null, '', url);
                syncFilters(url);
            } catch (error) {
                if (error.name !== 'AbortError' && activeRequest === controller) {
                    loadError.textContent = 'Không tải được danh sách giảng viên. Vui lòng thử lại.';
                    loadError.hidden = false;
                }
            } finally {
                if (activeRequest === controller) {
                    activeRequest = null;
                    results.removeAttribute('aria-busy');
                }
            }
        }

        function performQuickFilter(immediate = false) {
            clearTimeout(quickSearchTimeout);
            const execute = function() {
                const url = new URL(filterForm.action, window.location.origin);
                new FormData(filterForm).forEach(function(value, key) {
                    if (value !== '') url.searchParams.set(key, value);
                });
                if (quickSearchInput) {
                    const q = quickSearchInput.value.trim();
                    if (q) {
                        url.searchParams.set('q', q);
                    } else {
                        url.searchParams.delete('q');
                    }
                    const filterQ = filterForm.querySelector('input[name="q"]');
                    if (filterQ) filterQ.value = q;
                }
                if (quickSortSelect) {
                    url.searchParams.set('sort', quickSortSelect.value || 'newest');
                    const hiddenSort = document.getElementById('filterFormSort');
                    if (hiddenSort) hiddenSort.value = quickSortSelect.value || 'newest';
                }
                url.searchParams.delete('page');
                loadTeachers(url.href, true);
            };

            if (immediate) {
                execute();
            } else {
                quickSearchTimeout = setTimeout(execute, 350);
            }
        }

        if (quickSearchInput) {
            quickSearchInput.addEventListener('input', function() {
                performQuickFilter(false);
            });
        }
        if (quickSearchForm) {
            quickSearchForm.addEventListener('submit', function(e) {
                e.preventDefault();
                performQuickFilter(true);
            });
        }
        if (quickSortSelect) {
            quickSortSelect.addEventListener('change', function() {
                performQuickFilter(true);
            });
        }

        filterForm.addEventListener('submit', function(event) {
            event.preventDefault();
            const url = new URL(filterForm.action, window.location.origin);
            new FormData(filterForm).forEach(function(value, key) {
                if (value !== '') url.searchParams.set(key, value);
            });
            if (quickSearchInput && quickSearchInput.value.trim()) {
                url.searchParams.set('q', quickSearchInput.value.trim());
            }
            if (quickSortSelect && quickSortSelect.value) {
                url.searchParams.set('sort', quickSortSelect.value);
            }
            loadTeachers(url.href, true);
        });

        filterForm.querySelector('.center-filter-btn-reset')?.addEventListener('click', function(event) {
            event.preventDefault();
            loadTeachers(this.href, true);
        });

        results.addEventListener('click', function(event) {
            const link = event.target.closest('.center-pagination a[href]');
            if (!link || !results.contains(link)) return;
            event.preventDefault();
            loadTeachers(link.href, true);
        });

        // Hover name to select/bôi đen for easy copying
        results.addEventListener('mouseover', function(event) {
            const nameEl = event.target.closest('.gv-user-name--clickable');
            if (!nameEl) return;
            try {
                const selection = window.getSelection();
                if (selection) {
                    const range = document.createRange();
                    range.selectNodeContents(nameEl);
                    selection.removeAllRanges();
                    selection.addRange(range);
                }
            } catch (e) {
                // ignore
            }
        });

        // Unselect when mouse leaves name
        results.addEventListener('mouseout', function(event) {
            const nameEl = event.target.closest('.gv-user-name--clickable');
            if (!nameEl) return;
            if (event.relatedTarget && nameEl.contains(event.relatedTarget)) return;

            try {
                const selection = window.getSelection();
                if (selection && selection.anchorNode && nameEl.contains(selection.anchorNode)) {
                    selection.removeAllRanges();
                }
            } catch (e) {
                // ignore
            }
        });

        // Quick toggle disable / activate teacher directly in actions column
        results.addEventListener('click', async function(event) {
            const toggleBtn = event.target.closest('.gv-action--toggle');
            if (!toggleBtn) return;
            event.preventDefault();
            if (toggleBtn.disabled) return;

            toggleBtn.disabled = true;
            const originalHtml = toggleBtn.innerHTML;
            toggleBtn.innerHTML = '<i class="fa fa-spinner fa-spin" aria-hidden="true"></i>';

            try {
                const response = await fetch(toggleBtn.dataset.url, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                    },
                });
                if (!response.ok) throw new Error('HTTP ' + response.status);
                await loadTeachers(window.location.href, false);
            } catch (err) {
                console.error('Lỗi cập nhật trạng thái:', err);
                toggleBtn.disabled = false;
                toggleBtn.innerHTML = originalHtml;
                alert('Có lỗi xảy ra khi cập nhật trạng thái giảng viên. Vui lòng thử lại.');
            }
        });

        window.addEventListener('popstate', function() {
            loadTeachers(window.location.href, false);
        });

        const removeModal = document.getElementById('gvRemoveModal');
        const removeCancel = document.getElementById('gvRemoveCancel');
        const removeConfirm = document.getElementById('gvRemoveConfirm');
        let pendingRemoveForm = null;

        results.addEventListener('submit', function(event) {
            const form = event.target.closest('.gv-remove-form');
            if (!form) return;
            event.preventDefault();
            pendingRemoveForm = form;
            removeModal.classList.add('is-visible');
            removeModal.setAttribute('aria-hidden', 'false');
            removeCancel.focus();
        });

        const closeRemoveModal = function() {
            removeModal.classList.remove('is-visible');
            removeModal.setAttribute('aria-hidden', 'true');
            pendingRemoveForm = null;
        };

        removeCancel.addEventListener('click', closeRemoveModal);
        removeModal.addEventListener('click', function(event) {
            if (event.target === removeModal) closeRemoveModal();
        });
        removeModal.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') closeRemoveModal();
        });
        removeConfirm.addEventListener('click', function() {
            if (!pendingRemoveForm) return;
            removeConfirm.disabled = true;
            pendingRemoveForm.submit();
        });

        const addGvForm = document.getElementById('addGvForm');
        if (addGvForm) {
            addGvForm.addEventListener('submit', function(event) {
                let isValid = true;
                let firstInvalidField = null;

                if (!validateAddHoTen()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvHoTen');
                }
                if (!validateAddMaGv(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvMaGv');
                }
                updateAddPreview();
                if (!validateAddEmail(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvUsername');
                }
                if (!validateAddPassword()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvPassword');
                }
                if (!validateAddChucdanh()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvChucdanh');
                }
                if (!validateAddPhone(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvPhone');
                }
                if (!validateAddNgaysinh()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('addGvNgaysinh_visible') || document.getElementById('addGvNgaysinh');
                }

                const anyInvalid = addGvForm.querySelectorAll('.form-control.is-invalid');
                if (anyInvalid.length > 0) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = anyInvalid[0];
                }

                if (!isValid) {
                    event.preventDefault();
                    if (firstInvalidField) {
                        firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalidField.focus();
                    }
                    return false;
                }

                const submitButton = addGvForm.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang xử lý...';
                }
            });
        }

        const editGvForm = document.getElementById('editGvForm');
        if (editGvForm) {
            editGvForm.addEventListener('submit', function(event) {
                let isValid = true;
                let firstInvalidField = null;

                if (!validateEditHoTen()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvHoTen');
                }
                if (!validateEditMaGv(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvMaGv');
                }
                updateEditPreview();
                if (!validateEditEmail(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvUsername');
                }
                if (!validateEditChucdanh()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvChucdanh');
                }
                if (!validateEditPassword()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvPassword');
                }
                if (!validateEditPhone(false)) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvPhone');
                }
                if (!validateEditNgaysinh()) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = document.getElementById('editGvNgaysinh_visible') || document.getElementById('editGvNgaysinh');
                }

                const anyInvalid = editGvForm.querySelectorAll('.form-control.is-invalid');
                if (anyInvalid.length > 0) {
                    isValid = false;
                    if (!firstInvalidField) firstInvalidField = anyInvalid[0];
                }

                if (!isValid) {
                    event.preventDefault();
                    if (firstInvalidField) {
                        firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        firstInvalidField.focus();
                    }
                    return false;
                }

                const submitButton = editGvForm.querySelector('button[type="submit"]');
                if (submitButton) {
                    submitButton.disabled = true;
                    submitButton.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Đang lưu...';
                }
            });
        }

        const addHoTenEl = document.getElementById('addGvHoTen');
        const addMaGvEl = document.getElementById('addGvMaGv');
        const addEmailEl = document.getElementById('addGvUsername');
        const addPassEl = document.getElementById('addGvPassword');
        const addChucdanhEl = document.getElementById('addGvChucdanh');
        const addPhoneEl = document.getElementById('addGvPhone');
        const addNgaysinhEl = document.getElementById('addGvNgaysinh_visible');
        const addNgaysinhHidden = document.getElementById('addGvNgaysinh');

        if (addHoTenEl) {
            addHoTenEl.addEventListener('blur', function() {
                this.value = this.value.replace(/\s+/g, ' ').trim();
                validateAddHoTen(true);
                updateAddPreview();
            });
            addHoTenEl.addEventListener('input', function() {
                const collapsed = this.value.replace(/\s{2,}/g, ' ');
                if (this.value !== collapsed) {
                    this.value = collapsed;
                }
                updateAddPreview();
                if (this.classList.contains('is-invalid')) validateAddHoTen(false);
            });
        }

        if (addMaGvEl) {
            addMaGvEl.addEventListener('blur', function() {
                validateAddMaGv(true);
                updateAddPreview();
            });
            addMaGvEl.addEventListener('input', function() {
                updateAddPreview();
                if (this.classList.contains('is-invalid')) validateAddMaGv(false);
            });
        }

        if (addEmailEl) {
            addEmailEl.addEventListener('blur', function() {
                validateAddEmail(true);
            });
            addEmailEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateAddEmail(false);
            });
        }

        if (addPassEl) {
            addPassEl.addEventListener('blur', function() {
                validateAddPassword();
            });
            addPassEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateAddPassword();
            });
        }

        if (addChucdanhEl) {
            addChucdanhEl.addEventListener('blur', function() {
                validateAddChucdanh();
            });
            addChucdanhEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateAddChucdanh();
            });
        }

        if (addPhoneEl) {
            addPhoneEl.addEventListener('blur', function() {
                validateAddPhone(true);
            });
            addPhoneEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateAddPhone(false);
            });
        }

        if (addNgaysinhEl) {
            addNgaysinhEl.addEventListener('blur', function() {
                validateAddNgaysinh();
            });
            addNgaysinhEl.addEventListener('change', function() {
                validateAddNgaysinh();
            });
            addNgaysinhEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateAddNgaysinh();
            });
        }
        if (addNgaysinhHidden) {
            addNgaysinhHidden.addEventListener('change', function() {
                validateAddNgaysinh();
            });
        }

        const editHoTenEl = document.getElementById('editGvHoTen');
        const editMaGvEl = document.getElementById('editGvMaGv');
        const editEmailEl = document.getElementById('editGvUsername');
        const editPassEl = document.getElementById('editGvPassword');
        const editChucdanhEl = document.getElementById('editGvChucdanh');
        const editPhoneEl = document.getElementById('editGvPhone');
        const editNgaysinhEl = document.getElementById('editGvNgaysinh_visible');
        const editNgaysinhHidden = document.getElementById('editGvNgaysinh');

        if (editHoTenEl) {
            editHoTenEl.addEventListener('blur', function() {
                this.value = this.value.replace(/\s+/g, ' ').trim();
                validateEditHoTen(true);
                updateEditPreview();
            });
            editHoTenEl.addEventListener('input', function() {
                const collapsed = this.value.replace(/\s{2,}/g, ' ');
                if (this.value !== collapsed) {
                    this.value = collapsed;
                }
                updateEditPreview();
                if (this.classList.contains('is-invalid')) validateEditHoTen(false);
            });
        }

        if (editMaGvEl) {
            editMaGvEl.addEventListener('blur', function() {
                validateEditMaGv(true);
                updateEditPreview();
            });
            editMaGvEl.addEventListener('input', function() {
                updateEditPreview();
                if (this.classList.contains('is-invalid')) validateEditMaGv(false);
            });
        }

        if (editEmailEl) {
            editEmailEl.addEventListener('blur', function() {
                validateEditEmail(true);
            });
            editEmailEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateEditEmail(false);
            });
        }

        if (editPassEl) {
            editPassEl.addEventListener('blur', function() {
                validateEditPassword();
            });
            editPassEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateEditPassword();
            });
        }

        if (editChucdanhEl) {
            editChucdanhEl.addEventListener('blur', function() {
                validateEditChucdanh();
            });
            editChucdanhEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateEditChucdanh();
            });
        }

        if (editPhoneEl) {
            editPhoneEl.addEventListener('blur', function() {
                validateEditPhone(true);
            });
            editPhoneEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateEditPhone(false);
            });
        }

        if (editNgaysinhEl) {
            editNgaysinhEl.addEventListener('blur', function() {
                validateEditNgaysinh();
            });
            editNgaysinhEl.addEventListener('change', function() {
                validateEditNgaysinh();
            });
            editNgaysinhEl.addEventListener('input', function() {
                if (this.classList.contains('is-invalid')) validateEditNgaysinh();
            });
        }
        if (editNgaysinhHidden) {
            editNgaysinhHidden.addEventListener('change', function() {
                validateEditNgaysinh();
            });
        }

        $('#addGvModal').on('show.bs.modal', function() {
            const addForm = document.getElementById('addGvForm');
            if (addForm) {
                addForm.querySelectorAll('.form-control').forEach(function(input) {
                    input.classList.remove('is-invalid');
                });
            }
            const submitBtn = document.getElementById('addGvSubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Thêm giảng viên';
            }
            const maGvInput = document.getElementById('addGvMaGv');
            if (maGvInput) {
                maGvInput.value = '';
            }
            updateAddPreview();
        });

        $('#importGvModal').on('hidden.bs.modal', function() {
            if (importedGvCount > 0) window.location.reload();

            $('#importGvDialog').css('max-width', '1000px');
            $('#import-gv-preview').hide();
            $('#import-gv-empty').hide();
            $('#import-gv-confirm').hide();
            $('#removeInvalidGvRowsBtn').hide();
            $('#import-gv-file').val('');
            $('#file-name-display').html('Hỗ trợ định dạng file .xlsx, .xls, .csv');
            $('#import-gv-valid-count').hide().text('');
            $('#import-gv-error').hide();
            importedGvData = [];
            importedGvCount = 0;
            document.getElementById('importGvDropzone')?.classList.remove('is-dragover');
        });
    });

    function renderImportGvTable() {
        const tbody = document.getElementById('import-gv-tbody');
        if (!tbody) return;
        tbody.innerHTML = '';

        if (importedGvData.length === 0) {
            $('#import-gv-empty').show();
            $('#import-gv-preview').hide();
            $('#import-gv-confirm').hide();
            $('#import-gv-valid-count').hide();
            $('#removeInvalidGvRowsBtn').hide();
            return;
        }

        $('#import-gv-empty').hide();
        $('#import-gv-preview').show();

        let validCount = 0;
        let invalidCount = 0;

        importedGvData.forEach((item, idx) => {
            if (item.valid) validCount++;
            else invalidCount++;

            const tr = tbody.insertRow();
            tr.className = item.valid ? 'gv-row-valid' : 'gv-row-invalid';

            const cells = [
                idx + 1,
                item.ma_gv || '—',
                item.ho_ten || '—',
                item.email || '—',
                item.password ? '••••••••' : '—',
                item.chucdanh || '—',
                item.phone || '—',
                item.ngaysinh || '—',
                item.gioitinhLabel,
                item.statusLabel
            ];

            cells.forEach((val, cIdx) => {
                const td = tr.insertCell();
                td.textContent = String(val);
                if (cIdx === 0 || cIdx === 8 || cIdx === 9) {
                    td.style.textAlign = 'center';
                }
            });

            const statusCell = tr.insertCell();
            statusCell.className = 'gv-status-col';
            if (item.valid) {
                statusCell.style.textAlign = 'center';
                statusCell.innerHTML = '<span style="color:#16a34a;font-weight:700;"><i class="fa fa-check-circle"></i> Hợp lệ</span>';
            } else {
                statusCell.style.textAlign = 'left';
                statusCell.innerHTML = item.errors.map(err => {
                    const safeErr = $('<div>').text(err).html();
                    return '<div style="color:#dc2626;font-size:11.5px;font-weight:600;line-height:1.4;margin:2px 0;display:flex;align-items:flex-start;gap:4px;"><i class="fa fa-times-circle" style="margin-top:2px;flex-shrink:0;"></i><span>' + safeErr + '</span></div>';
                }).join('');
            }

            const actionCell = tr.insertCell();
            actionCell.style.textAlign = 'center';
            actionCell.innerHTML = '<button type="button" class="hv-remove-row-btn" onclick="removeImportGvRow(' + idx + ')" title="Bỏ dòng này khỏi danh sách import"><i class="fa fa-trash-o"></i></button>';
        });

        $('#import-gv-count').text(importedGvData.length);
        const validCountEl = $('#import-gv-valid-count');
        const confirmBtnEl = $('#import-gv-confirm');
        const removeInvalidBtnEl = $('#removeInvalidGvRowsBtn');

        if (invalidCount > 0) {
            removeInvalidBtnEl.show();
        } else {
            removeInvalidBtnEl.hide();
        }

        if (validCount > 0) {
            validCountEl.html('<i class="fa fa-check-circle" style="color:#16a34a"></i> Phát hiện <b>' + validCount + '/' + importedGvData.length + '</b> giảng viên hợp lệ' + (invalidCount > 0 ? ' <span style="color:#dc2626">(' + invalidCount + ' dòng lỗi)</span>' : '')).show();
            confirmBtnEl.show();
        } else {
            validCountEl.html('<span style="color: #dc2626;"><i class="fa fa-exclamation-circle"></i> Không có dòng giảng viên nào hợp lệ để import.</span>').show();
            confirmBtnEl.hide();
        }
    }

    window.removeImportGvRow = function(idx) {
        if (idx >= 0 && idx < importedGvData.length) {
            importedGvData.splice(idx, 1);
            renderImportGvTable();
        }
    };

    const removeInvalidGvBtn = document.getElementById('removeInvalidGvRowsBtn');
    if (removeInvalidGvBtn) {
        removeInvalidGvBtn.addEventListener('click', function() {
            importedGvData = importedGvData.filter(item => item.valid);
            renderImportGvTable();
        });
    }

    const fileInput = document.getElementById('import-gv-file');
    const dropzone = document.getElementById('importGvDropzone');

    if (fileInput && dropzone) {
        ['dragenter', 'dragover'].forEach(eventName => {
            dropzone.addEventListener(eventName, event => {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.add('is-dragover');
            });
        });

        ['dragleave', 'drop'].forEach(eventName => {
            dropzone.addEventListener(eventName, event => {
                event.preventDefault();
                event.stopPropagation();
                dropzone.classList.remove('is-dragover');
            });
        });

        dropzone.addEventListener('drop', event => {
            const droppedFile = event.dataTransfer?.files?.[0];
            if (!droppedFile) {
                return;
            }

            const transfer = new DataTransfer();
            transfer.items.add(droppedFile);
            fileInput.files = transfer.files;
            fileInput.dispatchEvent(new Event('change', { bubbles: true }));
        });

        dropzone.addEventListener('keydown', event => {
            if (!['Enter', ' '].includes(event.key)) {
                return;
            }

            event.preventDefault();
            fileInput.click();
        });
    }

    const importModalEl = document.getElementById('importGvModal');
    if (importModalEl) {
        ['dragenter', 'dragover'].forEach(eventName => {
            importModalEl.addEventListener(eventName, event => {
                event.preventDefault();
            });
        });
        importModalEl.addEventListener('drop', event => {
            event.preventDefault();
        });
    }
    
    if (fileInput) {
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (!file) return;

            const nameDisplay = document.getElementById('file-name-display');
            
            if (nameDisplay) {
                nameDisplay.textContent = '📁 ' + file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            }

            $('#import-gv-error').hide();
            $('#import-gv-preview').hide();
            $('#import-gv-empty').hide();
            $('#import-gv-confirm').hide();
            $('#removeInvalidGvRowsBtn').hide();
            $('#import-gv-valid-count').hide().text('');
            importedGvData = [];

            const validExts = ['xlsx', 'xls', 'csv'];
            const ext = file.name.split('.').pop().toLowerCase();
            
            if (!validExts.includes(ext)) {
                $('#import-gv-error').text('Chỉ chấp nhận file .xlsx, .xls hoặc .csv!').show();
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                $('#import-gv-error').text('File không được vượt quá 5 MB.').show();
                return;
            }

            const reader = new FileReader();
            reader.onload = function(ev) {
                try {
                    const workbook = 'csv' === ext
                        ? XLSX.read(new TextDecoder('utf-8').decode(ev.target.result), { type: 'string' })
                        : XLSX.read(ev.target.result, { type: 'array' });
                    let headerIdx = -1;
                    const colMap = {};
                    let rows = [];
                    let rawSheetRows = [];

                    for (let s = 0; s < workbook.SheetNames.length; s++) {
                        const sheet = workbook.Sheets[workbook.SheetNames[s]];
                        const tempRows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: false });
                        const rawRows = XLSX.utils.sheet_to_json(sheet, { header: 1, defval: '', raw: true });

                        for (let i = 0; i < Math.min(tempRows.length, 25); i++) {
                            const rowLower = (tempRows[i] || []).map(c => String(c).toLowerCase().replace(/[*]/g, '').replace(/\s+/g, ' ').trim());

                            const masvCol = rowLower.findIndex(c =>
                                c === 'ma_gv' || c === 'magv' || c === 'ma gv' || c === 'mã gv' ||
                                c === 'mã giảng viên' || c === 'ma giang vien' || c === 'mã giáo viên' ||
                                c === 'ma giao vien' || c === 'teacher code' || c === 'code'
                            );
                            const hoTenCol = rowLower.findIndex(c =>
                                c === 'ho_ten' || c === 'hoten' || c === 'họ và tên' || c === 'ho va ten' ||
                                c === 'họ tên' || c === 'ho ten' || c === 'full name' || c === 'fullname'
                            );
                            const hodemCol = rowLower.findIndex(c =>
                                c === 'hodem' || c.includes('họ đệm') || c.includes('ho dem') || c === 'họ' || c === 'ho' ||
                                c.includes('họ và tên đệm') || c.startsWith('họ ')
                            );
                            const tenCol = rowLower.findIndex(c =>
                                c === 'ten' || c === 'tên' || c === 'tên gv' || c === 'tên giảng viên' ||
                                c.startsWith('tên ') || c.startsWith('ten ') || c === 'name'
                            );
                            const emailCol = rowLower.findIndex(c => c === 'email' || c.includes('email') || c.includes('hộp thư'));
                            const usernameCol = rowLower.findIndex(c =>
                                c === 'username' || c.includes('username') || c.includes('tên đăng nhập') ||
                                c.includes('ten dang nhap') || c.includes('tài khoản')
                            );
                            const passwordCol = rowLower.findIndex(c =>
                                (c.includes('password') || c.includes('mật khẩu') || c.includes('mat khau')) &&
                                !c.includes('xác nhận') && !c.includes('confirmation')
                            );
                            const chucdanhCol = rowLower.findIndex(c =>
                                c === 'chucdanh' || c.includes('chức danh') || c.includes('chuc danh') ||
                                c.includes('chức vụ') || c.includes('title')
                            );
                            const phoneCol = rowLower.findIndex(c =>
                                c === 'phone' || c.includes('sđt') || c.includes('sdt') || c.includes('điện thoại') ||
                                c.includes('dien thoai') || c.includes('số điện thoại')
                            );
                            const gioitinhCol = rowLower.findIndex(c =>
                                c === 'gioitinh' || c.includes('giới tính') || c.includes('gioi tinh') ||
                                c === 'gt' || c === 'gender'
                            );
                            const ngaysinhCol = rowLower.findIndex(c =>
                                c === 'ngaysinh' || c.includes('ngày sinh') || c.includes('ngay sinh') ||
                                c === 'dob' || c === 'birthday'
                            );
                            const statusCol = rowLower.findIndex(c =>
                                c === 'is_activated' || c === 'status' || c.includes('trạng thái') ||
                                c.includes('trang thai') || c.includes('kích hoạt')
                            );

                            if ((tenCol >= 0 || hoTenCol >= 0 || masvCol >= 0) && (emailCol >= 0 || usernameCol >= 0 || masvCol >= 0)) {
                                headerIdx = i;
                                rows = tempRows;
                                rawSheetRows = rawRows;
                                colMap.maGv = masvCol;
                                colMap.hoTen = hoTenCol;
                                colMap.hodem = hodemCol;
                                colMap.ten = tenCol;
                                colMap.username = usernameCol >= 0 ? usernameCol : (emailCol >= 0 ? emailCol : masvCol);
                                colMap.email = emailCol;
                                colMap.password = passwordCol;
                                colMap.chucdanh = chucdanhCol;
                                colMap.phone = phoneCol;
                                colMap.gioitinh = gioitinhCol;
                                colMap.ngaysinh = ngaysinhCol;
                                colMap.status = statusCol;
                                break;
                            }
                        }

                        if (headerIdx >= 0) break;
                    }

                    if (headerIdx < 0) {
                        $('#import-gv-error').html('Không nhận diện được dòng tiêu đề. File mẫu cần có cột <b>Mã giảng viên</b> (hoặc <b>Username</b>) và <b>Họ và tên</b>.').show();
                        return;
                    }

                    if (rows.length - headerIdx - 1 > 500) {
                        $('#import-gv-error').text('Chỉ hỗ trợ tối đa 500 dòng giảng viên mỗi lần import.').show();
                        return;
                    }

                    importedGvData = [];
                    const seenMaGvs = new Set();
                    const seenUsernames = new Set();
                    const seenEmails = new Set();
                    const seenPhones = new Set();

                    for (let i = headerIdx + 1; i < rows.length; i++) {
                        const r = rows[i];
                        const rRaw = rawSheetRows[i] ?? [];
                        
                        if (!r || r.every(c => String(c).trim() === '')) continue;

                        const maGv = colMap.maGv >= 0 ? String(r[colMap.maGv] ?? '').trim() : '';
                        let hoTen = colMap.hoTen >= 0 ? String(r[colMap.hoTen] ?? '').replace(/\s+/g, ' ').trim() : '';
                        let hodem = colMap.hodem >= 0 ? String(r[colMap.hodem] ?? '').replace(/\s+/g, ' ').trim() : '';
                        let ten = colMap.ten >= 0 ? String(r[colMap.ten] ?? '').replace(/\s+/g, ' ').trim() : '';

                        if (hoTen && !ten) {
                            const parts = hoTen.split(' ');
                            ten = parts.length > 1 ? parts.pop() : parts[0];
                            hodem = parts.join(' ');
                        }

                        const fullHoTen = [hodem, ten].filter(Boolean).join(' ') || hoTen;
                        const email = colMap.email >= 0 ? String(r[colMap.email] ?? '').trim() : '';
                        const username = colMap.username >= 0 ? String(r[colMap.username] ?? '').trim() : (email || maGv);
                        const password = colMap.password >= 0 ? String(r[colMap.password] ?? '').trim() : '';
                        const chucdanh = colMap.chucdanh >= 0 ? String(r[colMap.chucdanh] ?? '').trim() : '';
                        const phone = colMap.phone >= 0 ? String(r[colMap.phone] ?? '').trim() : '';
                        const gioitinhRaw = colMap.gioitinh >= 0 ? String(r[colMap.gioitinh] ?? '').trim() : '';
                        const normGt = gioitinhRaw.toLowerCase();
                        let gioitinhVal = 0;
                        let gioitinhLabel = 'Nam';
                        let genderInvalid = false;
                        if (['1', 'nữ', 'nu', 'female', 'f'].includes(normGt)) {
                            gioitinhVal = 1;
                            gioitinhLabel = 'Nữ';
                        } else if (['0', 'nam', 'male', 'm', ''].includes(normGt)) {
                            gioitinhVal = 0;
                            gioitinhLabel = 'Nam';
                        } else {
                            gioitinhVal = 0;
                            gioitinhLabel = gioitinhRaw;
                            genderInvalid = true;
                        }

                        let ngaysinh = colMap.ngaysinh >= 0 ? String(r[colMap.ngaysinh] ?? '').trim() : '';
                        const ngaysinhRaw = colMap.ngaysinh >= 0 ? rRaw[colMap.ngaysinh] : '';

                        if (ngaysinhRaw && typeof ngaysinhRaw === 'number' && ngaysinhRaw > 10000 && ngaysinhRaw < 60000) {
                            const excelEpoch = new Date(Math.round((ngaysinhRaw - 25569) * 86400 * 1000));
                            ngaysinh = excelEpoch.getFullYear() + '-' +
                                       String(excelEpoch.getMonth() + 1).padStart(2, '0') + '-' +
                                       String(excelEpoch.getDate()).padStart(2, '0');
                        } else if (ngaysinh && !isNaN(ngaysinh) && Number(ngaysinh) > 10000 && Number(ngaysinh) < 60000) {
                            const excelEpoch = new Date(Math.round((Number(ngaysinh) - 25569) * 86400 * 1000));
                            ngaysinh = excelEpoch.getFullYear() + '-' +
                                       String(excelEpoch.getMonth() + 1).padStart(2, '0') + '-' +
                                       String(excelEpoch.getDate()).padStart(2, '0');
                        } else if (ngaysinh && ngaysinh.includes('/')) {
                            const parts = ngaysinh.split('/');
                            if (parts.length === 3) {
                                if (parts[2].length === 4) {
                                    ngaysinh = parts[2] + '-' + parts[1].padStart(2, '0') + '-' + parts[0].padStart(2, '0');
                                } else if (parts[0].length === 4) {
                                    ngaysinh = parts[0] + '-' + parts[1].padStart(2, '0') + '-' + parts[2].padStart(2, '0');
                                }
                            }
                        }

                        const trangthai = colMap.status >= 0 ? String(r[colMap.status] ?? '').trim() : '';
                        const normalizedStatus = trangthai.toLowerCase();
                        const activeStatuses = ['hoạt động', 'hoat dong', 'active', '1', ''];
                        const inactiveStatuses = ['vô hiệu hóa', 'vo hieu hoa', 'đã khóa', 'da khoa', 'inactive', '0'];
                        let isActivated = 1;
                        let statusLabel = 'Hoạt động';
                        let statusInvalid = false;
                        if (inactiveStatuses.includes(normalizedStatus)) {
                            isActivated = 0;
                            statusLabel = 'Vô hiệu hóa';
                        } else if (activeStatuses.includes(normalizedStatus)) {
                            isActivated = 1;
                            statusLabel = 'Hoạt động';
                        } else {
                            statusInvalid = true;
                            statusLabel = trangthai;
                        }

                        if (!username && !hodem && !ten && !maGv && !email) continue;

                        const missingFields = [];

                        if (!maGv) {
                            missingFields.push('Thiếu Mã GV (bắt buộc)');
                        } else if (maGv.length > 20) {
                            missingFields.push('Mã GV quá 20 ký tự');
                        } else if (/\s/.test(maGv)) {
                            missingFields.push('Mã GV có khoảng trắng');
                        } else if (!maGvRegex.test(maGv)) {
                            missingFields.push('Mã GV chứa ký tự không hợp lệ');
                        } else if (seenMaGvs.has(maGv.toLowerCase())) {
                            missingFields.push('Mã GV trùng trong file');
                        } else if (existingGvMaGvs.has(maGv.toLowerCase())) {
                            missingFields.push('Mã GV trùng trên hệ thống');
                        }

                        if (!fullHoTen) {
                            missingFields.push('Thiếu Họ và tên (bắt buộc)');
                        } else if (fullHoTen.length > 20) {
                            missingFields.push('Họ tên quá 20 ký tự');
                        } else if (!nameRegex.test(fullHoTen)) {
                            missingFields.push('Họ tên chứa số hoặc ký tự đặc biệt');
                        }

                        if (!email) {
                            missingFields.push('Thiếu Email (bắt buộc)');
                        } else if (email.length > 30) {
                            missingFields.push('Email quá 30 ký tự');
                        } else if (!emailRegex.test(email)) {
                            missingFields.push('Email không đúng định dạng');
                        } else if (seenEmails.has(email.toLowerCase())) {
                            missingFields.push('Email trùng trong file');
                        } else if (existingGvEmails.has(email.toLowerCase())) {
                            missingFields.push('Email trùng trên hệ thống');
                        }

                        if (!password) {
                            missingFields.push('Thiếu Mật khẩu (bắt buộc)');
                        } else if (password.length < 6) {
                            missingFields.push('Mật khẩu tối thiểu 6 ký tự');
                        }

                        if (chucdanh && chucdanh.length > 100) {
                            missingFields.push('Chức danh quá 100 ký tự');
                        }

                        if (phone) {
                            if (phone.length < 5 || phone.length > 20) {
                                missingFields.push('SĐT từ 5 đến 20 ký tự');
                            } else if (!phoneRegex.test(phone)) {
                                missingFields.push('SĐT chứa ký tự không hợp lệ');
                            } else if (seenPhones.has(phone)) {
                                missingFields.push('SĐT trùng trong file');
                            } else if (existingGvPhones.has(phone)) {
                                missingFields.push('SĐT trùng trên hệ thống');
                            }
                        }

                        if (genderInvalid) {
                            missingFields.push('Giới tính không hợp lệ');
                        }

                        if (ngaysinh) {
                            if (!isAtLeast18YearsOld(ngaysinh)) {
                                missingFields.push('Giảng viên phải đủ 18 tuổi');
                            }
                        }

                        if (statusInvalid) {
                            missingFields.push('Trạng thái không hợp lệ');
                        }

                        if (maGv) seenMaGvs.add(maGv.toLowerCase());
                        if (email) seenEmails.add(email.toLowerCase());
                        if (phone) seenPhones.add(phone);

                        const valid = missingFields.length === 0;

                        const gvItem = {
                            ma_gv: maGv,
                            username: username || email,
                            ho_ten: fullHoTen,
                            hodem,
                            ten,
                            password,
                            email,
                            chucdanh,
                            phone,
                            gioitinh: gioitinhVal,
                            gioitinhLabel,
                            ngaysinh,
                            is_activated: isActivated,
                            statusLabel,
                            valid,
                            errors: missingFields
                        };
                        importedGvData.push(gvItem);
                    }

                    renderImportGvTable();
                } catch(err) {
                    console.error('XLSX parse error:', err);
                    $('#import-gv-error').text('Lỗi phân tích file Excel. Vui lòng đảm bảo file đúng định dạng chuẩn.').show();
                }
            };
            reader.onerror = function() {
                $('#import-gv-error').text('Không đọc được file đã chọn.').show();
            };
            reader.readAsArrayBuffer(file);
        });
    }

    const confirmBtn = document.getElementById('import-gv-confirm');
    
    if (confirmBtn) {
        confirmBtn.addEventListener('click', function() {
            const validList = importedGvData.filter(gv => gv.valid);
            
            if (validList.length === 0) return;

            const btn = $(this);
            btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Đang xử lý...');

            $.ajax({
                url: jsConfig.importUrl,
                method: 'POST',
                contentType: 'application/json',
                headers: {
                    'X-CSRF-TOKEN': "{{ csrf_token() }}"
                },
                data: JSON.stringify({ teachers: validList }),
                success: function(res) {
                    btn.prop('disabled', false).html('<i class="fa fa-cloud-upload"></i> Xác nhận Import');
                    importedGvCount += res.added || 0;
                    $('#import-gv-confirm').hide();
                    $('#import-gv-error').hide();
                    $('#importGvModal').modal('hide');
                    window.location.href = "{{ route('ad.center.teacher.index') }}";
                },
                error: function(xhr) {
                    btn.prop('disabled', false).html('<i class="fa fa-cloud-upload"></i> Xác nhận Import');
                    const errMsg = xhr.responseJSON?.error || xhr.responseJSON?.errors?.join('; ') || 'Lỗi import file';
                    $('#import-gv-error').text(errMsg).show();
                }
            });
        });
    }

    window.openEditGV = function(id, hodem, ten, email, phone, is_activated, gioitinh, ngaysinh, username, ma_gv, chucdanh, avatarUrl, don_gia_gio, don_gia_jlpt, don_gia_kaiwa) {
        currentEditTeacherId = id;
        const editForm = document.getElementById('editGvForm');
        if (editForm) {
            editForm.querySelectorAll('.form-control').forEach(function(input) {
                input.classList.remove('is-invalid');
            });
            const submitBtn = document.getElementById('editGvSubmitBtn');
            if (submitBtn) {
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.innerHTML = '<i class="fa fa-save"></i> Lưu thay đổi';
            }
        }
        const fullName = [hodem, ten].filter(Boolean).join(' ');
        const hoTenEl = document.getElementById('editGvHoTen');
        if (hoTenEl) hoTenEl.value = fullName;
        const hodemEl = document.getElementById('editGvHodem');
        if (hodemEl) hodemEl.value = hodem || '';
        const tenEl = document.getElementById('editGvTen');
        if (tenEl) tenEl.value = ten || '';

        document.getElementById('editGvMaGv').value = ma_gv || '';
        document.getElementById('editGvChucdanh').value = chucdanh || '';
        document.getElementById('editGvPassword').value = '';
        document.getElementById('editGvUsername').value = (email && !email.startsWith('noemail_')) ? email : username;
        document.getElementById('editGvPhone').value = phone || '';
        document.getElementById('editGvGioitinh').value = gioitinh;
        document.getElementById('editGvNgaysinh').value = ngaysinh;
        window.CenterFormDate?.sync(document.getElementById('editGvNgaysinh'));
        document.getElementById('editGvActive').value = is_activated ? "1" : "0";
        const editRateEl = document.getElementById('editGvDonGiaGio');
        if (editRateEl) {
            editRateEl.value = (don_gia_gio !== undefined && don_gia_gio !== null && don_gia_gio !== '') ? don_gia_gio : '150000';
        }
        const editJlptEl = document.getElementById('editGvDonGiaJlpt');
        if (editJlptEl) {
            editJlptEl.value = (don_gia_jlpt !== undefined && don_gia_jlpt !== null && don_gia_jlpt !== '') ? don_gia_jlpt : '';
        }
        const editKaiwaEl = document.getElementById('editGvDonGiaKaiwa');
        if (editKaiwaEl) {
            editKaiwaEl.value = (don_gia_kaiwa !== undefined && don_gia_kaiwa !== null && don_gia_kaiwa !== '') ? don_gia_kaiwa : '';
        }
        window.CenterFormSelect?.sync(document.getElementById('editGvGioitinh'));
        window.CenterFormSelect?.sync(document.getElementById('editGvActive'));
        document.getElementById('editGvForm').action = '{{ url("/admincp/center/giang-vien") }}/' + id + '/sua';
        updateEditPreview();

        const editAvatarImg = document.getElementById('editAvatarPreviewImg');
        const editAvatarPlaceholder = document.getElementById('editAvatarPlaceholderText');
        const editAvatarBase64 = document.getElementById('editAvatarBase64');
        const editInputAvatar = document.getElementById('editInputAvatar');
        if (editAvatarBase64) editAvatarBase64.value = '';
        if (editInputAvatar) editInputAvatar.value = '';
        if (avatarUrl) {
            if (editAvatarImg) {
                editAvatarImg.src = avatarUrl;
                editAvatarImg.style.display = 'block';
            }
            if (editAvatarPlaceholder) editAvatarPlaceholder.style.display = 'none';
        } else {
            if (editAvatarImg) {
                editAvatarImg.src = '';
                editAvatarImg.style.display = 'none';
            }
            if (editAvatarPlaceholder) editAvatarPlaceholder.style.display = 'block';
        }

        const editModal = document.getElementById('editGvModal');
        if (window.jQuery?.fn && typeof window.jQuery.fn.modal === 'function') {
            window.jQuery(editModal).modal('show');
        } else if (window.bootstrap?.Modal) {
            window.bootstrap.Modal.getOrCreateInstance(editModal).show();
        } else if (editModal) {
            const backdrop = document.createElement('div');
            backdrop.className = 'modal-backdrop fade in';
            backdrop.dataset.editGvBackdrop = 'true';
            document.body.appendChild(backdrop);
            document.body.classList.add('modal-open');
            editModal.style.display = 'block';
            editModal.setAttribute('aria-hidden', 'false');
            editModal.classList.add('in');

            const closeModal = function() {
                editModal.style.display = '';
                editModal.setAttribute('aria-hidden', 'true');
                editModal.classList.remove('in');
                document.body.classList.remove('modal-open');
                document.querySelector('[data-edit-gv-backdrop="true"]')?.remove();
            };
            editModal.querySelectorAll('[data-dismiss="modal"], .gv-dialog-close').forEach(function(button) {
                button.addEventListener('click', closeModal, { once: true });
            });
            backdrop.addEventListener('click', closeModal, { once: true });
        }
    };

    document.addEventListener('click', function(event) {
        const trigger = event.target.closest('.gv-user-name--clickable, .gv-action--edit');
        if (!trigger) return;

        const editButton = trigger.classList.contains('gv-action--edit')
            ? trigger
            : trigger.closest('tr')?.querySelector('.gv-action--edit');
        if (!editButton) return;

        event.preventDefault();
        const data = editButton.dataset;
        const numberOrNull = function(value) {
            return value === '' ? null : Number(value);
        };
        window.openEditGV(
            Number(data.teacherId), data.hodem, data.ten, data.email, data.phone,
            Number(data.isActivated), data.gioitinh, data.ngaysinh, data.username,
            data.maGv, data.chucdanh, data.avatarUrl, Number(data.donGiaGio),
            numberOrNull(data.donGiaJlpt), numberOrNull(data.donGiaKaiwa)
        );
    });
})();
</script>
@endsection
