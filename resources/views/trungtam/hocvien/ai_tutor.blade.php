@extends("trungtam.center_sv_master")
@section("title", "Trợ lý AI Học tập")
@section("page_title", "Trợ lý AI Học tập (RAG)")
@section("content")
@php
    $classSelectOptions = [];
    foreach ($classes as $cls) {
        $classSelectOptions[] = [
            'value' => (string)$cls->id,
            'label' => (string)$cls->ten_lop,
            'title' => (string)$cls->ten_lop,
        ];
    }
@endphp
<style>
.ait-shell {
    font-family: 'Be Vietnam Pro', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
    display: grid;
    grid-template-columns: 320px minmax(0, 1fr);
    gap: 18px;
    height: calc(100vh - 106px);
    min-height: 580px;
    align-items: stretch;
}
.ait-sidebar {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(15, 23, 42, 0.05);
    min-height: 0;
}
.ait-side-head {
    padding: 16px;
    background: linear-gradient(135deg, #0F172A 0%, #1E3A8A 70%, #2563EB 100%);
    color: #FFFFFF;
    flex-shrink: 0;
}
.ait-side-brand {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 13px;
}
.ait-side-icon {
    width: 44px;
    height: 44px;
    border-radius: 50%;
    border: 2px solid rgba(255, 255, 255, 0.50);
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.25);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #EFF6FF;
    flex-shrink: 0;
}
.ait-side-icon img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.ait-welcome-mascot {
    width: 112px;
    height: 112px;
    margin: 0 auto 12px;
    display: block;
    object-fit: contain;
    filter: drop-shadow(0 10px 18px rgba(30, 58, 138, 0.16));
    animation: aitFloat 3.4s ease-in-out infinite;
}
@keyframes aitFloat {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-5px); }
}
.ait-side-brand h4 {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #FFFFFF;
}
.ait-side-brand p {
    margin: 2px 0 0;
    font-size: 11.5px;
    color: #DBEAFE;
}
.ait-class-label {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    color: #BFDBFE;
    margin-bottom: 5px;
    text-transform: uppercase;
    letter-spacing: 0.06em;
}
/* Crisp readable light surface on select button in default, hover, focus, and open states */
.ait-side-head .center-form-select__button,
.ait-side-head .center-form-select__button:hover,
.ait-side-head .center-form-select__button:focus,
.ait-side-head .center-form-select.is-open .center-form-select__button {
    height: 38px;
    padding: 0 12px;
    border-radius: 10px !important;
    border: 1px solid rgba(255, 255, 255, 0.35) !important;
    background: #FFFFFF !important;
    color: #0F172A !important;
    font-size: 12.6px;
    font-weight: 600;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.14) !important;
}
.ait-side-head .center-form-select__button i {
    color: #475569 !important;
    font-size: 11px;
}
.ait-side-head .center-form-select__menu {
    color: #0F172A;
}
.ait-new-chat-btn {
    width: 100%;
    margin-top: 10px;
    height: 38px;
    border-radius: 10px;
    border: 1px solid rgba(255, 255, 255, 0.28);
    background: rgba(255, 255, 255, 0.14);
    color: #FFFFFF;
    font-size: 12.8px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.ait-new-chat-btn:hover {
    background: rgba(255, 255, 255, 0.24);
    border-color: rgba(255, 255, 255, 0.45);
}

/* Scalable 2-Tab Switcher (Lịch sử | Tài liệu PDF) */
.ait-side-tabs {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 5px;
    padding: 8px 10px;
    background: #E2E8F0;
    border-bottom: 1px solid #CBD5E1;
    flex-shrink: 0;
}
.ait-side-tab {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 34px;
    padding: 0 10px;
    border-radius: 9px;
    border: 1px solid transparent;
    background: transparent;
    color: #475569;
    font-size: 12.3px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.15s ease;
}
.ait-side-tab:hover {
    color: #0F172A;
    background: rgba(255, 255, 255, 0.45);
}
.ait-side-tab.is-active {
    background: #FFFFFF;
    color: #1E3A8A;
    border-color: #BFDBFE;
    font-weight: 700;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.10);
}
.ait-side-tab-badge {
    font-size: 10.5px;
    font-weight: 700;
    padding: 1px 6px;
    border-radius: 999px;
    background: #E2E8F0;
    color: #475569;
}
.ait-side-tab.is-active .ait-side-tab-badge {
    background: #EFF6FF;
    color: #1D4ED8;
}
.ait-side-panel {
    display: none;
    flex-direction: column;
    flex: 1;
    min-height: 0;
    overflow: hidden;
}
.ait-side-panel.is-active {
    display: flex;
}
.ait-doc-search-wrap {
    padding: 10px 12px 6px;
    flex-shrink: 0;
}
.ait-doc-search {
    position: relative;
}
.ait-doc-search i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 12px;
    pointer-events: none;
}
.ait-doc-search input {
    width: 100%;
    height: 34px;
    padding: 0 10px 0 30px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 12.2px;
    outline: none;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.ait-doc-search input:focus {
    background: #FFFFFF;
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.10);
}
.ait-doc-list {
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    padding: 6px 12px 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.ait-doc-item {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 10px 11px;
    border-radius: 11px;
    background: #F8FAFC;
    border: 1px solid #E2E8F0;
    transition: border-color 0.15s ease, background-color 0.15s ease;
}
.ait-doc-item:hover {
    background: #FFFFFF;
    border-color: #BFDBFE;
}
.ait-doc-pdf-badge {
    width: 30px;
    height: 30px;
    border-radius: 8px;
    background: #FEF2F2;
    border: 1px solid #FECACA;
    color: #DC2626;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 13.5px;
    flex-shrink: 0;
    margin-top: 1px;
}
.ait-doc-name {
    font-size: 12.3px;
    font-weight: 600;
    color: #0F172A;
    line-height: 1.38;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ait-doc-foot {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-top: 5px;
}
.ait-doc-meta {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 10.8px;
    color: #059669;
    font-weight: 600;
}
.ait-doc-meta i {
    color: #059669;
    font-size: 11px;
}
.ait-doc-ask-btn {
    border: 1px solid #DBEAFE;
    background: #EFF6FF;
    color: #1D4ED8;
    font-size: 10.8px;
    font-weight: 700;
    padding: 2px 8px;
    border-radius: 6px;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.ait-doc-ask-btn:hover {
    background: #1E3A8A;
    border-color: #1E3A8A;
    color: #FFFFFF;
}
.ait-conv-list {
    flex: 1;
    min-height: 0;
    padding: 10px 12px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 5px;
}
.ait-header-docs-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    background: #FFFFFF;
    color: #334155;
    border: 1px solid #CBD5E1;
    cursor: pointer;
    transition: all 0.15s ease;
}
.ait-header-docs-pill:hover {
    border-color: #2563EB;
    color: #1E3A8A;
    background: #EFF6FF;
}
.ait-header-docs-pill i {
    color: #DC2626;
}
.ait-conv-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 9px;
    color: #334155;
    font-size: 12.5px;
    font-weight: 500;
    cursor: pointer;
    border: 1px solid transparent;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.ait-conv-item:hover {
    background: #F8FAFC;
    border-color: #E2E8F0;
}
.ait-conv-item.is-active {
    background: #EFF6FF;
    border-color: #BFDBFE;
    color: #1E3A8A;
    font-weight: 600;
}
.ait-conv-title {
    flex: 1;
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.ait-conv-del {
    border: 0;
    background: transparent;
    color: #94A3B8;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}
.ait-conv-del:hover {
    background: #FEE2E2;
    color: #DC2626;
}

/* Main Chat Surface */
.ait-main {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    max-height: calc(100vh - 112px);
}
.ait-main-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    padding: 14px 20px;
    border-bottom: 1px solid #E2E8F0;
    background: #F8FAFC;
}
.ait-main-title {
    margin: 0;
    font-size: 15px;
    font-weight: 700;
    color: #0F172A;
}
.ait-main-sub {
    margin: 2px 0 0;
    font-size: 12px;
    color: #64748B;
}
.ait-status-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 11px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
    background: #EFF6FF;
    color: #1E3A8A;
    border: 1px solid #BFDBFE;
}
.ait-status-pill.is-live {
    background: #ECFDF5;
    color: #065F46;
    border-color: #A7F3D0;
}
.ait-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}
.ait-messages {
    flex: 1;
    overflow-y: auto;
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    gap: 16px;
    background: #FFFFFF;
}
.ait-welcome {
    margin: auto;
    max-width: 680px;
    text-align: center;
    padding: 20px 10px;
}
.ait-welcome-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 14px;
    border-radius: 999px;
    background: #EFF6FF;
    color: #1E3A8A;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 14px;
}
.ait-welcome h3 {
    margin: 0 0 8px;
    font-size: 21px;
    font-weight: 800;
    color: #0F172A;
}
.ait-welcome p {
    margin: 0 0 22px;
    font-size: 13.5px;
    color: #64748B;
    line-height: 1.6;
}
.ait-prompt-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 10px;
    text-align: left;
}
.ait-prompt-chip {
    padding: 12px 14px;
    border-radius: 12px;
    border: 1px solid #E2E8F0;
    background: #F8FAFC;
    color: #1E293B;
    font-size: 12.8px;
    font-weight: 500;
    line-height: 1.45;
    cursor: pointer;
    text-align: left;
    transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.12s ease;
}
.ait-prompt-chip:hover {
    border-color: #2563EB;
    background: #EFF6FF;
    color: #1E3A8A;
    transform: translateY(-1px);
}
.ait-msg {
    display: flex;
    gap: 12px;
    max-width: 92%;
}
.ait-msg--user {
    align-self: flex-end;
    flex-direction: row-reverse;
}
.ait-msg--assistant {
    align-self: flex-start;
}
.ait-msg-avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
    font-weight: 700;
    flex-shrink: 0;
    overflow: hidden;
}
.ait-msg--user .ait-msg-avatar {
    background: #1E3A8A;
    color: #FFFFFF;
}
.ait-msg--assistant .ait-msg-avatar {
    background: #EFF6FF;
    border: 1.5px solid #BFDBFE;
    box-shadow: 0 2px 8px rgba(37, 99, 235, 0.16);
}
.ait-msg--assistant .ait-msg-avatar img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.ait-msg-body {
    display: flex;
    flex-direction: column;
    gap: 8px;
    min-width: 0;
}
.ait-bubble {
    padding: 13px 16px;
    border-radius: 14px;
    font-size: 13.8px;
    line-height: 1.65;
    word-break: break-word;
}
.ait-msg--user .ait-bubble {
    background: #1E3A8A;
    color: #FFFFFF;
    border-bottom-right-radius: 4px;
}
.ait-msg--assistant .ait-bubble {
    background: #F8FAFC;
    color: #0F172A;
    border: 1px solid #E2E8F0;
    border-bottom-left-radius: 4px;
}
.ait-bubble h3, .ait-bubble h4 {
    margin: 10px 0 6px;
    font-size: 14px;
    font-weight: 700;
    color: #1E3A8A;
}
.ait-bubble h3:first-child, .ait-bubble h4:first-child {
    margin-top: 0;
}
.ait-bubble ul,
.ait-bubble ol {
    margin: 6px 0 8px;
    padding-left: 20px;
}
.ait-bubble li {
    margin-bottom: 4px;
}
.ait-bubble p {
    margin: 0 0 8px;
}
.ait-bubble p:last-child {
    margin-bottom: 0;
}
.ait-bubble hr {
    margin: 12px 0;
    border: 0;
    border-top: 1px solid #E2E8F0;
}
.ait-bubble blockquote {
    margin: 8px 0;
    padding: 8px 12px;
    border-left: 3px solid #2563EB;
    background: #EFF6FF;
    border-radius: 0 8px 8px 0;
    color: #1E3A8A;
    font-size: 13px;
}
.ait-bubble pre {
    margin: 8px 0;
    padding: 10px 12px;
    border-radius: 9px;
    background: #0F172A;
    color: #E2E8F0;
    font-size: 12.5px;
    overflow-x: auto;
    line-height: 1.5;
}
.ait-table-wrap {
    margin: 10px 0;
    overflow-x: auto;
    border: 1px solid #DBEAFE;
    border-radius: 10px;
    background: #FFFFFF;
}
.ait-md-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    line-height: 1.5;
}
.ait-md-table thead th {
    background: #EFF6FF;
    color: #1E3A8A;
    font-weight: 700;
    text-align: left;
    padding: 9px 12px;
    border-bottom: 1.5px solid #BFDBFE;
    white-space: nowrap;
}
.ait-md-table tbody td {
    padding: 9px 12px;
    color: #1E293B;
    border-bottom: 1px solid #F1F5F9;
    vertical-align: top;
}
.ait-md-table tbody tr:nth-child(even) td {
    background: #F8FAFC;
}
.ait-md-table tbody tr:last-child td {
    border-bottom: 0;
}
.ait-inline-cite {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 19px;
    height: 19px;
    padding: 0 5px;
    margin: 0 2px;
    border-radius: 999px;
    border: 1px solid #BFDBFE;
    background: #EFF6FF;
    color: #1D4ED8;
    font-size: 10.5px;
    font-weight: 700;
    line-height: 1;
    vertical-align: text-top;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease, transform 0.12s ease;
}
.ait-inline-cite:hover {
    background: #1E3A8A;
    border-color: #1E3A8A;
    color: #FFFFFF;
    transform: translateY(-1px);
}
.ait-citations {
    display: flex;
    flex-direction: column;
    gap: 7px;
}
.ait-citations-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.ait-citation-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 9px;
}
.ait-citation-card {
    padding: 10px 12px;
    border-radius: 11px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    font-size: 12px;
    cursor: pointer;
    transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
}
.ait-citation-card:hover {
    border-color: #93C5FD;
    background: #F8FBFF;
}
.ait-citation-card.is-highlighted {
    border-color: #2563EB;
    background: #EFF6FF;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
}
.ait-citation-head {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 5px;
}
.ait-citation-num {
    width: 21px;
    height: 21px;
    border-radius: 6px;
    background: #1E3A8A;
    color: #FFFFFF;
    font-size: 11px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    margin-top: 1px;
}
.ait-citation-heading {
    font-weight: 700;
    color: #0F172A;
    line-height: 1.35;
}
.ait-citation-doc {
    font-size: 11px;
    color: #64748B;
    margin-top: 2px;
    display: flex;
    align-items: center;
    gap: 5px;
}
.ait-citation-doc i {
    color: #DC2626;
    font-size: 11px;
    flex-shrink: 0;
}
.ait-citation-snippet {
    color: #475569;
    line-height: 1.5;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.ait-citation-card.is-expanded .ait-citation-snippet {
    display: block;
    -webkit-line-clamp: unset;
    overflow: visible;
    color: #1E293B;
}
.ait-citation-more {
    margin-top: 5px;
    font-size: 11px;
    font-weight: 600;
    color: #2563EB;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}
.ait-msg-meta {
    font-size: 11px;
    color: #94A3B8;
    display: flex;
    align-items: center;
    gap: 10px;
}
.ait-copy-btn {
    border: 0;
    background: transparent;
    color: #64748B;
    font-size: 11px;
    font-weight: 600;
    padding: 2px 6px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
}
.ait-copy-btn:hover {
    background: #EFF6FF;
    color: #1E3A8A;
}
.ait-composer {
    padding: 14px 18px;
    border-top: 1px solid #E2E8F0;
    background: #F8FAFC;
}
.ait-quiz-ctx-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 10px;
    background: #EFF6FF;
    border: 1px solid #BFDBFE;
    color: #1E3A8A;
    font-size: 12px;
    font-weight: 600;
}
.ait-quiz-ctx-clear {
    border: 0;
    background: rgba(30, 58, 138, 0.10);
    color: #1E3A8A;
    width: 22px;
    height: 22px;
    border-radius: 6px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}
.ait-quiz-ctx-clear:hover {
    background: rgba(30, 58, 138, 0.20);
}
.ait-rate-notice {
    display: none;
    margin-bottom: 10px;
    padding: 8px 12px;
    border-radius: 9px;
    background: #FFFBEB;
    border: 1px solid #FDE68A;
    color: #92400E;
    font-size: 12.2px;
    font-weight: 600;
}
.ait-composer-box {
    display: flex;
    align-items: flex-end;
    gap: 10px;
    background: #FFFFFF;
    border: 1.5px solid #CBD5E1;
    border-radius: 13px;
    padding: 8px 10px 8px 14px;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
}
.ait-composer-box:focus-within {
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.ait-textarea {
    flex: 1;
    border: 0;
    outline: none;
    resize: none;
    font-family: inherit;
    font-size: 13.8px;
    line-height: 1.5;
    color: #0F172A;
    background: transparent;
    max-height: 120px;
    min-height: 24px;
}
.ait-send-btn {
    height: 38px;
    padding: 0 16px;
    border-radius: 9px;
    border: 0;
    background: #1E3A8A;
    color: #FFFFFF;
    font-size: 13px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.15s ease;
}
.ait-send-btn:hover:not(:disabled) {
    background: #1D4ED8;
}
.ait-send-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
.ait-typing {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #475569;
    font-size: 13px;
}
.ait-typing-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #2563EB;
    animation: aitPulse 1.1s infinite ease-in-out;
}
.ait-typing-dot:nth-child(2) { animation-delay: 0.18s; }
.ait-typing-dot:nth-child(3) { animation-delay: 0.36s; }
@keyframes aitPulse {
    0%, 80%, 100% { opacity: 0.3; transform: scale(0.85); }
    40% { opacity: 1; transform: scale(1.1); }
}

@media (max-width: 1024px) {
    .ait-shell {
        grid-template-columns: 1fr;
    }
    .ait-main {
        max-height: none;
        min-height: 540px;
    }
    .ait-prompt-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<div class="ait-shell">
    <aside class="ait-sidebar">
        <div class="ait-side-head">
            <div class="ait-side-brand">
                <span class="ait-side-icon">
                    <img src="{{ asset('images/centra/ai-tutor-avatar-sm.webp') }}" alt="Centra AI">
                </span>
                <div>
                    <h4>Centra AI Tutor</h4>
                    <p>Hỏi đáp thông minh trên PDF giáo trình</p>
                </div>
            </div>

            <label class="ait-class-label" for="aitClassSelect">Ngữ cảnh lớp học</label>
            <x-center.form-select
                id="aitClassSelect"
                name="class_id"
                :options="$classSelectOptions"
                :selected="$activeClass ? (string)$activeClass->id : ''"
                placeholder="Chưa có lớp học"
                :show-placeholder="empty($classSelectOptions)"
            />

            <button type="button" id="aitNewChatBtn" class="ait-new-chat-btn">
                <i class="fa fa-plus" aria-hidden="true"></i>
                <span>Cuộc trò chuyện mới</span>
            </button>
        </div>

        <div class="ait-side-tabs" role="tablist" aria-label="Điều hướng thanh bên AI">
            <button type="button" class="ait-side-tab is-active" data-side-tab="history" role="tab" aria-selected="true">
                <i class="fa fa-history" aria-hidden="true"></i>
                <span>Lịch sử</span>
                <span class="ait-side-tab-badge" id="aitConvCount">{{ $conversations->count() }}</span>
            </button>
            <button type="button" class="ait-side-tab" data-side-tab="docs" role="tab" aria-selected="false">
                <i class="fa fa-book" aria-hidden="true"></i>
                <span>Tài liệu</span>
                <span class="ait-side-tab-badge">{{ count($materials) }}</span>
            </button>
        </div>

        <div class="ait-side-panel is-active" data-side-panel="history">
            <div class="ait-conv-list" id="aitConvList">
                @forelse($conversations as $conv)
                    <div class="ait-conv-item {{ $activeConversation && $activeConversation->id == $conv->id ? 'is-active' : '' }}"
                         data-conv-id="{{ $conv->id }}">
                        <span class="ait-conv-title" title="{{ $conv->title }}">{{ $conv->title }}</span>
                        <button type="button" class="ait-conv-del" data-del-id="{{ $conv->id }}" title="Xóa cuộc trò chuyện">
                            <i class="fa fa-trash-o" aria-hidden="true"></i>
                        </button>
                    </div>
                @empty
                    <div id="aitConvEmpty" style="font-size:12.5px;color:#94A3B8;text-align:center;padding:26px 10px;">
                        Chưa có lịch sử trò chuyện trong lớp này.
                    </div>
                @endforelse
            </div>
        </div>

        <div class="ait-side-panel" data-side-panel="docs">
            <div class="ait-doc-search-wrap">
                <div class="ait-doc-search">
                    <i class="fa fa-search" aria-hidden="true"></i>
                    <input type="search" id="aitDocSearch" placeholder="Tìm nhanh tài liệu PDF..." autocomplete="off">
                </div>
            </div>
            <div class="ait-doc-list" id="aitDocList">
                @forelse($materials as $doc)
                    <div class="ait-doc-item" data-doc-title="{{ mb_strtolower($doc['title'], 'UTF-8') }}">
                        <span class="ait-doc-pdf-badge"><i class="fa fa-file-pdf-o" aria-hidden="true"></i></span>
                        <div style="min-width:0;flex:1;">
                            <div class="ait-doc-name" title="{{ $doc['title'] }}">{{ $doc['title'] }}</div>
                            <div class="ait-doc-foot">
                                <span class="ait-doc-meta">
                                    <i class="fa fa-check-circle" aria-hidden="true"></i>
                                    {{ $doc['chunks'] }} đoạn tri thức
                                </span>
                                <button type="button" class="ait-doc-ask-btn" data-doc-prompt="Tóm tắt nội dung trọng tâm của tài liệu &quot;{{ $doc['title'] }}&quot; giúp mình?">
                                    Hỏi nhanh
                                </button>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="font-size:12.5px;color:#64748B;text-align:center;padding:24px 10px;">
                        Lớp này chưa có tài liệu PDF đính kèm. Bạn vẫn có thể hỏi kiến thức tiếng Nhật chung.
                    </div>
                @endforelse
                <div id="aitDocEmptyFilter" style="display:none;font-size:12px;color:#94A3B8;text-align:center;padding:20px 8px;">
                    Không tìm thấy tài liệu khớp từ khóa.
                </div>
            </div>
        </div>
    </aside>

    <section class="ait-main">
        <div class="ait-main-head">
            <div>
                <h4 class="ait-main-title" id="aitHeaderTitle">
                    {{ $activeClass ? $activeClass->ten_lop : 'Trợ lý AI Học tập Centra Edu' }}
                </h4>
                <p class="ait-main-sub">
                    Trả lời bám sát giáo trình PDF lớp học và trích dẫn nguồn trực tiếp
                </p>
            </div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <button type="button" id="aitHeaderDocsBtn" class="ait-header-docs-pill" title="Xem danh sách tài liệu PDF của lớp">
                    <i class="fa fa-file-pdf-o" aria-hidden="true"></i>
                    <span>{{ count($materials) }} tài liệu PDF</span>
                </button>
                <span class="ait-status-pill is-live">
                    <span class="ait-status-dot"></span>
                    <span>Centra AI · Sẵn sàng</span>
                </span>
            </div>
        </div>

        <div class="ait-messages" id="aitMessages">
            @if(empty($messages))
                <div class="ait-welcome" id="aitWelcome">
                    <img class="ait-welcome-mascot" src="{{ asset('images/centra/ai-tutor-mascot.webp') }}" alt="Trợ lý Cú thông minh Centra AI">
                    <div class="ait-welcome-badge">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                        <span>Centra AI Coach · Trợ lý Học tập Thông minh</span>
                    </div>
                    <h3>Hôm nay bạn muốn ôn tập phần nào?</h3>
                    <p>
                        Đặt câu hỏi về ngữ pháp, trợ từ, cách chia động từ hoặc bài giảng trong lớp
                        <strong>{{ $activeClass ? $activeClass->ten_lop : 'của bạn' }}</strong>.
                        Trợ lý AI sẽ tra cứu trực tiếp các file PDF giáo trình và trích dẫn nguồn rõ ràng.
                    </p>
                    <div class="ait-prompt-grid">
                        @foreach($suggestedPrompts as $promptText)
                            <button type="button" class="ait-prompt-chip" data-prompt="{{ $promptText }}">
                                {{ $promptText }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="ait-composer">
            @if(!empty($activeQuizContext))
                <div class="ait-quiz-ctx-bar" id="aitQuizCtxBar">
                    <span>
                        <i class="fa fa-check-square-o" aria-hidden="true"></i>
                        Đang ôn theo bài Quiz: <strong>{{ $activeQuizContext['quiz_title'] }}</strong>
                        ({{ number_format($activeQuizContext['score'], 1) }}/{{ number_format($activeQuizContext['total_score'], 1) }} · {{ $activeQuizContext['wrong_count'] }} câu cần ôn)
                    </span>
                    <button type="button" id="aitQuizCtxClear" class="ait-quiz-ctx-clear" title="Bỏ ngữ cảnh bài Quiz">
                        <i class="fa fa-times" aria-hidden="true"></i>
                    </button>
                </div>
            @endif
            <div id="aitRateNotice" class="ait-rate-notice" role="status"></div>
            <form id="aitForm" class="ait-composer-box">
                <textarea id="aitInput" class="ait-textarea" rows="1"
                          placeholder="Nhập câu hỏi về ngữ pháp, bài học hoặc tài liệu PDF của lớp... (Enter để gửi)"
                          maxlength="2000">{{ $prefillPrompt }}</textarea>
                <button type="submit" id="aitSendBtn" class="ait-send-btn">
                    <i class="fa fa-paper-plane" aria-hidden="true"></i>
                    <span>Gửi câu hỏi</span>
                </button>
            </form>
        </div>
    </section>
</div>

<script>
(function () {
    'use strict';

    const aiAvatarUrl = @json(asset('images/centra/ai-tutor-avatar-sm.webp'));
    const hvBase = @json($hvBase);
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const initialMessages = @json($messages);
    let activeClassId = @json($activeClass ? (int)$activeClass->id : null);
    let activeConversationId = @json($activeConversation ? (int)$activeConversation->id : null);
    let activeAttemptId = @json(!empty($activeQuizContext) ? (int)$activeQuizContext['attempt_id'] : null);
    let isSending = false;

    const messagesEl = document.getElementById('aitMessages');
    const formEl = document.getElementById('aitForm');
    const inputEl = document.getElementById('aitInput');
    const sendBtn = document.getElementById('aitSendBtn');
    const classSelect = document.getElementById('aitClassSelect');
    const newChatBtn = document.getElementById('aitNewChatBtn');
    const convListEl = document.getElementById('aitConvList');
    const rateNoticeEl = document.getElementById('aitRateNotice');
    const convCountEl = document.getElementById('aitConvCount');
    const docSearchEl = document.getElementById('aitDocSearch');

    const updateConvCount = () => {
        if (!convCountEl || !convListEl) return;
        convCountEl.textContent = String(convListEl.querySelectorAll('.ait-conv-item').length);
    };

    const switchSideTab = (tabName) => {
        document.querySelectorAll('[data-side-tab]').forEach((btn) => {
            const active = btn.dataset.sideTab === tabName;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-selected', active ? 'true' : 'false');
        });
        document.querySelectorAll('[data-side-panel]').forEach((panel) => {
            panel.classList.toggle('is-active', panel.dataset.sidePanel === tabName);
        });
    };

    document.querySelectorAll('[data-side-tab]').forEach((btn) => {
        btn.addEventListener('click', () => switchSideTab(btn.dataset.sideTab));
    });

    document.getElementById('aitHeaderDocsBtn')?.addEventListener('click', () => {
        switchSideTab('docs');
        docSearchEl?.focus();
    });

    docSearchEl?.addEventListener('input', () => {
        const q = docSearchEl.value.trim().toLowerCase();
        const items = Array.from(document.querySelectorAll('#aitDocList .ait-doc-item'));
        let shown = 0;
        items.forEach((el) => {
            const matched = !q || (el.dataset.docTitle || '').includes(q);
            el.style.display = matched ? '' : 'none';
            if (matched) shown++;
        });
        const emptyFilter = document.getElementById('aitDocEmptyFilter');
        if (emptyFilter) {
            emptyFilter.style.display = (items.length > 0 && shown === 0) ? 'block' : 'none';
        }
    });

    document.querySelectorAll('.ait-doc-ask-btn').forEach((btn) => {
        btn.addEventListener('click', () => {
            const promptText = btn.dataset.docPrompt || '';
            if (!promptText) return;
            inputEl.value = promptText;
            inputEl.focus();
            switchSideTab('history');
        });
    });

    document.getElementById('aitQuizCtxClear')?.addEventListener('click', () => {
        activeAttemptId = null;
        document.getElementById('aitQuizCtxBar')?.remove();
    });

    const escHtml = (str) => String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const splitTableRow = (line) => {
        let trimmed = line.trim();
        if (trimmed.startsWith('|')) trimmed = trimmed.slice(1);
        if (trimmed.endsWith('|')) trimmed = trimmed.slice(0, -1);
        return trimmed.split('|').map((cell) => cell.trim());
    };

    const isTableSeparator = (line) => {
        const t = line.trim();
        return /^\|?(\s*:?-{2,}:?\s*\|)+\s*:?-{2,}:?\s*\|?$/.test(t);
    };

    const isTableRow = (line) => {
        const t = line.trim();
        return t.includes('|') && (t.startsWith('|') || t.endsWith('|') || (t.match(/\|/g) || []).length >= 2);
    };

    const renderMarkdown = (raw, citeMax = 0) => {
        const escaped = escHtml(raw);
        const lines = escaped.split(/\r?\n/);
        let html = '';
        let listTag = null;
        let inCode = false;
        let codeLines = [];

        const closeList = () => {
            if (listTag) {
                html += '</' + listTag + '>';
                listTag = null;
            }
        };

        for (let i = 0; i < lines.length; i++) {
            const line = lines[i];
            const trimmed = line.trim();

            if (trimmed.startsWith('```')) {
                closeList();
                if (!inCode) {
                    inCode = true;
                    codeLines = [];
                } else {
                    html += '<pre><code>' + codeLines.join('\n') + '</code></pre>';
                    inCode = false;
                    codeLines = [];
                }
                continue;
            }

            if (inCode) {
                codeLines.push(line);
                continue;
            }

            // Detect GFM Markdown Table (header row + separator row)
            if (isTableRow(trimmed) && i + 1 < lines.length && isTableSeparator(lines[i + 1])) {
                closeList();
                const headers = splitTableRow(trimmed);
                let tableHtml = '<div class="ait-table-wrap"><table class="ait-md-table"><thead><tr>';
                headers.forEach((h) => {
                    tableHtml += '<th>' + formatInline(h, citeMax) + '</th>';
                });
                tableHtml += '</tr></thead><tbody>';
                i += 2; // skip header & separator
                while (i < lines.length && isTableRow(lines[i]) && lines[i].trim() !== '') {
                    const cells = splitTableRow(lines[i]);
                    tableHtml += '<tr>';
                    for (let c = 0; c < Math.max(headers.length, cells.length); c++) {
                        tableHtml += '<td>' + formatInline(cells[c] || '', citeMax) + '</td>';
                    }
                    tableHtml += '</tr>';
                    i++;
                }
                i--; // step back so outer for-loop advances cleanly
                tableHtml += '</tbody></table></div>';
                html += tableHtml;
                continue;
            }

            if (/^[-*_]{3,}$/.test(trimmed)) {
                closeList();
                html += '<hr>';
                continue;
            }

            if (/^#{1,4}\s+/.test(trimmed)) {
                closeList();
                const tag = /^#{1,2}\s+/.test(trimmed) ? 'h3' : 'h4';
                html += '<' + tag + '>' + formatInline(trimmed.replace(/^#{1,4}\s+/, ''), citeMax) + '</' + tag + '>';
                continue;
            }

            if (/^&gt;\s?/.test(trimmed)) {
                closeList();
                html += '<blockquote>' + formatInline(trimmed.replace(/^&gt;\s?/, ''), citeMax) + '</blockquote>';
                continue;
            }

            if (/^[-*•]\s+/.test(trimmed)) {
                if (listTag !== 'ul') {
                    closeList();
                    html += '<ul>';
                    listTag = 'ul';
                }
                html += '<li>' + formatInline(trimmed.replace(/^[-*•]\s+/, ''), citeMax) + '</li>';
                continue;
            }

            if (/^\d+\.\s+/.test(trimmed)) {
                if (listTag !== 'ol') {
                    closeList();
                    html += '<ol>';
                    listTag = 'ol';
                }
                html += '<li>' + formatInline(trimmed.replace(/^\d+\.\s+/, ''), citeMax) + '</li>';
                continue;
            }

            if (trimmed === '') {
                closeList();
                continue;
            }

            closeList();
            html += '<p>' + formatInline(trimmed, citeMax) + '</p>';
        }

        if (inCode && codeLines.length > 0) {
            html += '<pre><code>' + codeLines.join('\n') + '</code></pre>';
        }
        closeList();

        return html || '<p>' + escaped + '</p>';
    };

    const formatInline = (text, citeMax = 0) => {
        let out = text
            .replace(/&lt;br\s*\/?&gt;/gi, '<br>')
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/\*(.+?)\*/g, '<em>$1</em>')
            .replace(/`([^`]+)`/g, '<code style="background:#E2E8F0;padding:1px 5px;border-radius:4px;font-size:12.5px;">$1</code>');

        if (citeMax > 0) {
            out = out.replace(/[\[\【](?:Nguồn\s*)?(\d+)[\]\】]/gi, (full, numStr) => {
                const n = Number(numStr);
                if (n >= 1 && n <= citeMax) {
                    return '<button type="button" class="ait-inline-cite" data-cite-idx="' + n + '" title="Xem trích dẫn nguồn [' + n + ']">' + n + '</button>';
                }
                return full;
            });
        }

        return out;
    };

    const scrollToBottom = () => {
        messagesEl.scrollTop = messagesEl.scrollHeight;
    };

    const createMessageNode = (msg) => {
        const isUser = msg.role === 'user';
        const wrap = document.createElement('div');
        wrap.className = 'ait-msg ' + (isUser ? 'ait-msg--user' : 'ait-msg--assistant');

        const avatar = document.createElement('div');
        avatar.className = 'ait-msg-avatar';
        avatar.innerHTML = isUser
            ? '<i class="fa fa-user" aria-hidden="true"></i>'
            : '<img src="' + escHtml(aiAvatarUrl) + '" alt="Centra AI">';

        const body = document.createElement('div');
        body.className = 'ait-msg-body';

        const citationsList = (!isUser && Array.isArray(msg.citations)) ? msg.citations : [];
        const bubble = document.createElement('div');
        bubble.className = 'ait-bubble';
        bubble.innerHTML = isUser
            ? '<p>' + escHtml(msg.content).replace(/\n/g, '<br>') + '</p>'
            : renderMarkdown(msg.content, citationsList.length);
        body.appendChild(bubble);

        if (citationsList.length > 0) {
            const citBox = document.createElement('div');
            citBox.className = 'ait-citations';
            citBox.innerHTML = '<div class="ait-citations-label"><i class="fa fa-bookmark-o" aria-hidden="true"></i> Trích dẫn từ giáo trình (' + citationsList.length + ')</div>';

            const grid = document.createElement('div');
            grid.className = 'ait-citation-grid';

            citationsList.forEach((c, idx) => {
                const num = Number(c.index) || (idx + 1);
                const hasDistinctSection = c.section && c.section !== c.title;
                const primaryHeading = hasDistinctSection ? c.section : c.title;
                const fullText = c.full_text || c.snippet || '';
                const canExpand = fullText.length > 200;

                const card = document.createElement('div');
                card.className = 'ait-citation-card';
                card.dataset.citeCard = String(num);
                card.innerHTML =
                    '<div class="ait-citation-head">' +
                        '<span class="ait-citation-num">' + num + '</span>' +
                        '<div style="min-width:0;flex:1;">' +
                            '<div class="ait-citation-heading">' + escHtml(primaryHeading) + '</div>' +
                            (hasDistinctSection ? '<div class="ait-citation-doc"><i class="fa fa-file-pdf-o" aria-hidden="true"></i><span>' + escHtml(c.title) + '</span></div>' : '') +
                        '</div>' +
                    '</div>' +
                    '<div class="ait-citation-snippet">' + escHtml(fullText) + '</div>' +
                    (canExpand ? '<div class="ait-citation-more"><span>Xem nguyên văn</span> <i class="fa fa-angle-down" aria-hidden="true"></i></div>' : '');

                card.addEventListener('click', () => {
                    const expanded = card.classList.toggle('is-expanded');
                    const moreEl = card.querySelector('.ait-citation-more');
                    if (moreEl) {
                        moreEl.innerHTML = expanded
                            ? '<span>Thu gọn</span> <i class="fa fa-angle-up" aria-hidden="true"></i>'
                            : '<span>Xem nguyên văn</span> <i class="fa fa-angle-down" aria-hidden="true"></i>';
                    }
                });

                grid.appendChild(card);
            });

            citBox.appendChild(grid);
            body.appendChild(citBox);

            // Wire NotebookLM-style inline [1] click -> scroll + highlight matching source card
            bubble.querySelectorAll('.ait-inline-cite').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const targetCard = citBox.querySelector('[data-cite-card="' + btn.dataset.citeIdx + '"]');
                    if (!targetCard) return;
                    citBox.querySelectorAll('.ait-citation-card.is-highlighted').forEach((el) => el.classList.remove('is-highlighted'));
                    targetCard.classList.add('is-expanded', 'is-highlighted');
                    const moreEl = targetCard.querySelector('.ait-citation-more');
                    if (moreEl) {
                        moreEl.innerHTML = '<span>Thu gọn</span> <i class="fa fa-angle-up" aria-hidden="true"></i>';
                    }
                    targetCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    setTimeout(() => targetCard.classList.remove('is-highlighted'), 2200);
                });
            });
        }

        const meta = document.createElement('div');
        meta.className = 'ait-msg-meta';
        if (isUser) {
            meta.style.justifyContent = 'flex-end';
            meta.textContent = msg.created_at || 'Vừa xong';
        } else {
            const labelSpan = document.createElement('span');
            labelSpan.textContent = 'Centra AI Tutor' + (msg.created_at ? ' · ' + msg.created_at : '');
            meta.appendChild(labelSpan);

            const copyBtn = document.createElement('button');
            copyBtn.type = 'button';
            copyBtn.className = 'ait-copy-btn';
            copyBtn.innerHTML = '<i class="fa fa-clone" aria-hidden="true"></i><span>Sao chép</span>';
            copyBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(msg.content || '');
                    copyBtn.innerHTML = '<i class="fa fa-check" aria-hidden="true"></i><span>Đã chép</span>';
                    setTimeout(() => {
                        copyBtn.innerHTML = '<i class="fa fa-clone" aria-hidden="true"></i><span>Sao chép</span>';
                    }, 1800);
                } catch (e) {}
            });
            meta.appendChild(copyBtn);
        }
        body.appendChild(meta);

        wrap.appendChild(avatar);
        wrap.appendChild(body);
        return wrap;
    };

    const appendTypingIndicator = () => {
        const node = document.createElement('div');
        node.id = 'aitTypingNode';
        node.className = 'ait-msg ait-msg--assistant';
        node.innerHTML =
            '<div class="ait-msg-avatar"><img src="' + escHtml(aiAvatarUrl) + '" alt="Centra AI"></div>' +
            '<div class="ait-msg-body"><div class="ait-bubble"><span class="ait-typing">' +
            '<span>Đang tra cứu giáo trình PDF &amp; soạn câu trả lời</span>' +
            '<span class="ait-typing-dot"></span><span class="ait-typing-dot"></span><span class="ait-typing-dot"></span>' +
            '</span></div></div>';
        messagesEl.appendChild(node);
        scrollToBottom();
    };

    const removeTypingIndicator = () => {
        document.getElementById('aitTypingNode')?.remove();
    };

    const upsertConversationItem = (conv) => {
        document.getElementById('aitConvEmpty')?.remove();
        let item = convListEl.querySelector('[data-conv-id="' + conv.id + '"]');

        convListEl.querySelectorAll('.ait-conv-item').forEach((el) => el.classList.remove('is-active'));

        if (!item) {
            item = document.createElement('div');
            item.className = 'ait-conv-item is-active';
            item.dataset.convId = conv.id;
            item.innerHTML =
                '<span class="ait-conv-title"></span>' +
                '<button type="button" class="ait-conv-del" data-del-id="' + conv.id + '" title="Xóa cuộc trò chuyện"><i class="fa fa-trash-o" aria-hidden="true"></i></button>';
            convListEl.prepend(item);
        } else {
            item.classList.add('is-active');
        }

        const titleEl = item.querySelector('.ait-conv-title');
        if (titleEl) {
            titleEl.textContent = conv.title;
            titleEl.title = conv.title;
        }
        updateConvCount();
    };

    const sendQuestion = async (text) => {
        const message = text.trim();
        if (!message || isSending) return;

        isSending = true;
        sendBtn.disabled = true;
        if (rateNoticeEl) {
            rateNoticeEl.style.display = 'none';
            rateNoticeEl.textContent = '';
        }
        document.getElementById('aitWelcome')?.remove();

        const userNode = createMessageNode({
            role: 'user',
            content: message,
            created_at: 'Vừa xong',
        });
        messagesEl.appendChild(userNode);
        inputEl.value = '';
        inputEl.style.height = 'auto';
        appendTypingIndicator();

        try {
            const res = await fetch(hvBase + '/ai-tutor/chat', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    message: message,
                    class_id: activeClassId,
                    conversation_id: activeConversationId,
                    attempt_id: activeAttemptId,
                }),
            });

            const json = await res.json();
            removeTypingIndicator();

            if (res.status === 429 || json.rate_limited) {
                userNode.remove();
                inputEl.value = message;
                if (rateNoticeEl) {
                    rateNoticeEl.textContent = json.message || 'Bạn gửi hơi nhanh, vui lòng đợi vài giây rồi thử lại nhé!';
                    rateNoticeEl.style.display = 'block';
                }
                return;
            }

            if (!res.ok || !json.ok) {
                throw new Error(json.message || 'Không thể kết nối Trợ lý AI.');
            }

            activeConversationId = json.data.conversation.id;
            upsertConversationItem(json.data.conversation);
            messagesEl.appendChild(createMessageNode(json.data.assistant_message));
            scrollToBottom();
        } catch (err) {
            removeTypingIndicator();
            messagesEl.appendChild(createMessageNode({
                role: 'assistant',
                content: 'Đã xảy ra lỗi khi gửi câu hỏi: ' + (err.message || 'Vui lòng thử lại sau.'),
                citations: [],
                provider_used: 'local_rag',
            }));
            scrollToBottom();
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            inputEl.focus();
        }
    };

    // Render initial conversation messages
    if (Array.isArray(initialMessages) && initialMessages.length > 0) {
        initialMessages.forEach((m) => messagesEl.appendChild(createMessageNode(m)));
        scrollToBottom();
    }

    // Bind starter prompt chips
    document.querySelectorAll('.ait-prompt-chip').forEach((btn) => {
        btn.addEventListener('click', () => {
            sendQuestion(btn.dataset.prompt || btn.textContent);
        });
    });

    formEl.addEventListener('submit', (e) => {
        e.preventDefault();
        sendQuestion(inputEl.value);
    });

    inputEl.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendQuestion(inputEl.value);
        }
    });

    inputEl.addEventListener('input', () => {
        inputEl.style.height = 'auto';
        inputEl.style.height = Math.min(inputEl.scrollHeight, 120) + 'px';
    });

    classSelect?.addEventListener('change', () => {
        const nextClassId = classSelect.value;
        window.location.href = hvBase + '/ai-tutor' + (nextClassId ? '?class_id=' + encodeURIComponent(nextClassId) : '');
    });

    newChatBtn?.addEventListener('click', async () => {
        const res = await fetch(hvBase + '/ai-tutor/conversations', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify({ class_id: activeClassId }),
        });
        const json = await res.json();
        if (res.ok && json.ok) {
            window.location.href = hvBase + '/ai-tutor?class_id=' + encodeURIComponent(activeClassId || '') + '&conversation_id=' + encodeURIComponent(json.conversation.id);
        }
    });

    convListEl?.addEventListener('click', async (e) => {
        const delBtn = e.target.closest('[data-del-id]');
        if (delBtn) {
            e.stopPropagation();
            const delId = delBtn.dataset.delId;
            const res = await fetch(hvBase + '/ai-tutor/conversations/' + encodeURIComponent(delId), {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            if (res.ok) {
                if (String(activeConversationId) === String(delId)) {
                    window.location.href = hvBase + '/ai-tutor' + (activeClassId ? '?class_id=' + encodeURIComponent(activeClassId) : '');
                } else {
                    delBtn.closest('.ait-conv-item')?.remove();
                    updateConvCount();
                }
            }
            return;
        }

        const item = e.target.closest('.ait-conv-item');
        if (!item) return;
        const convId = item.dataset.convId;
        if (!convId || String(convId) === String(activeConversationId)) return;

        window.location.href = hvBase + '/ai-tutor?class_id=' + encodeURIComponent(activeClassId || '') + '&conversation_id=' + encodeURIComponent(convId);
    });
})();
</script>
@endsection
