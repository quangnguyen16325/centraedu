@extends(session('emailtrungtam') ? 'trungtam.center_admin_master' : 'admincp.ad_master')
@section('content')
<style>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap');

.ct-container {
    font-family: 'Plus Jakarta Sans', sans-serif;
    padding: 10px 0;
}



.ct-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 20px;
}

@media (max-width: 576px) {
    .ct-grid {
        grid-template-columns: 1fr;
        gap: 14px;
    }
    .ct-card {
        padding: 16px !important;
        border-radius: 16px !important;
    }
    .ct-file-box {
        flex-direction: column;
        align-items: flex-start;
        gap: 6px;
    }
}

.ct-card {
    background: #fff;
    border-radius: 20px;
    border: 1px solid #e2e8f0;
    padding: 24px;
    position: relative;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.02), 0 4px 6px -2px rgba(0, 0, 0, 0.01);
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.ct-card:hover {
    border-color: #fca5a5 !important;
    transform: translateY(-4px) !important;
    box-shadow: 0 20px 25px -5px rgba(30, 58, 138, 0.08), 0 10px 10px -5px rgba(30, 58, 138, 0.04) !important;
}

.ct-card.default {
    border: 2px solid var(--primary-color, #1E3A8A) !important;
    box-shadow: 0 12px 30px rgba(var(--primary-rgb, 30, 58, 138), 0.08) !important;
}

.ct-default-badge {
    position: absolute;
    top: 24px;
    right: 24px;
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    padding: 4px 12px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 800;
    border: 1px solid #fee2e2;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.ct-preview {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04);
    border-radius: 12px;
    padding: 14px;
    margin: 16px 0;
    min-height: 100px;
    max-height: 140px;
    overflow-y: auto;
    border: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.12);
    font-family: 'JetBrains Mono', monospace;
    font-size: 11px;
    color: var(--primary-dark, #172554);
    box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.02);
}

.ct-preview::-webkit-scrollbar {
    width: 6px;
}
.ct-preview::-webkit-scrollbar-track {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.04);
}
.ct-preview::-webkit-scrollbar-thumb {
    background: rgba(var(--primary-rgb, 30, 58, 138), 0.2);
    border-radius: 3px;
}

.ct-preview-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 9px;
    color: var(--primary-color, #1E3A8A);
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 8px;
    font-weight: 700;
    border-bottom: 1px solid rgba(var(--primary-rgb, 30, 58, 138), 0.1);
    padding-bottom: 6px;
}

.ct-file-box {
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    border-radius: 12px;
    padding: 12px 14px;
    margin-top: 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
}

.ct-file-info {
    min-width: 0;
    color: #475569;
    font-size: 12px;
    font-weight: 700;
    display: flex;
    align-items: center;
    gap: 8px;
}

.ct-file-info span {
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.ct-file-link {
    flex-shrink: 0;
    color: var(--primary-color, #1E3A8A);
    font-size: 12px;
    font-weight: 800;
    text-decoration: none;
}

.ct-file-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}

.ct-file-warning {
    color: #dc2626;
}

.ct-file-warning-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.ct-file-undo-btn {
    border: 1px solid #fecaca;
    border-radius: 999px;
    background: #fff;
    color: #b91c1c;
    padding: 5px 10px;
    font-size: 11px;
    font-weight: 700;
    cursor: pointer;
    transition: all 0.2s ease;
}

.ct-file-undo-btn:hover {
    background: #fff1f2;
}

.ct-file-remove-btn {
    width: 28px;
    height: 28px;
    border: 1px solid #fecaca;
    border-radius: 999px;
    background: #fff1f2;
    color: #dc2626;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: all 0.2s ease;
}

.ct-file-remove-btn:hover {
    background: #ffe4e6;
}

.ct-file-remove-btn.active {
    background: #dc2626;
    border-color: #dc2626;
    color: #fff;
}

.ct-btn-action {
    height: 34px !important;
    padding: 0 14px !important;
    border-radius: 10px !important;
    cursor: pointer;
    font-size: 12px !important;
    font-weight: 700 !important;
    display: inline-flex !important;
    align-items: center !important;
    gap: 6px !important;
    transition: all 0.2s ease;
    box-sizing: border-box !important;
    outline: none;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.02);
}

.ct-btn-default {
    background: #f8fafc;
    color: #475569 !important;
    border: 1px solid #e2e8f0;
}

.ct-btn-default:hover {
    background: #f1f5f9;
    color: #1e293b !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.04);
}

.ct-btn-delete {
    background: #fef2f2;
    color: #ef4444 !important;
    border: 1px solid #fecaca;
    padding: 0 10px !important;
}

.ct-btn-delete:hover {
    background: #fee2e2;
    color: #b91c1c !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(239, 68, 68, 0.08);
}

.ct-card-title {
    font-size: 15px;
    font-weight: 800;
    color: #0f172a;
    line-height: 1.3;
    margin-bottom: 6px;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    text-overflow: ellipsis;
    word-break: break-word;
}

.ct-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.5);
    backdrop-filter: blur(8px);
    -webkit-backdrop-filter: blur(8px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.ct-modal {
    background: #fff;
    border-radius: 20px;
    padding: 0;
    max-width: 920px;
    width: 95%;
    max-height: 90vh;
    display: flex;
    flex-direction: column;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.2);
    border: 1px solid #e2e8f0;
    transform: scale(0.95);
    transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    overflow: hidden;
}

.ct-modal-header {
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #ffffff;
    flex-shrink: 0;
}

.ct-modal-header h3 {
    margin: 0;
    font-size: 18px;
    font-weight: 800;
    color: #172033;
    display: flex;
    align-items: center;
    gap: 10px;
}

.ct-modal-header-icon-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: #fef2f2;
    color: var(--primary-color, #1E3A8A);
    font-size: 15px;
    flex-shrink: 0;
}

.ct-modal-close {
    background: #f1f5f9;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    font-size: 20px;
    line-height: 1;
    cursor: pointer;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
}

.ct-modal-close:hover {
    background: #fee2e2;
    color: #ef4444;
}

.ct-modal-body {
    padding: 24px;
    overflow-y: auto !important;
    overflow-x: hidden;
    flex: 1;
    min-height: 0;
    scrollbar-width: thin !important;
    scrollbar-color: #cbd5e1 #f1f5f9 !important;
}

.ct-modal-footer {
    padding: 16px 24px;
    border-top: 1px solid #e2e8f0;
    background: #f8fafc;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    flex-shrink: 0;
}

.ct-modal-overlay::-webkit-scrollbar,
.ct-modal-body::-webkit-scrollbar,
.ct-modal *::-webkit-scrollbar {
    width: 6px !important;
    height: 6px !important;
}

.ct-modal-overlay::-webkit-scrollbar-track,
.ct-modal-body::-webkit-scrollbar-track,
.ct-modal *::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 99px !important;
}

.ct-modal-overlay::-webkit-scrollbar-thumb,
.ct-modal-body::-webkit-scrollbar-thumb,
.ct-modal *::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 99px !important;
}

.ct-modal-overlay::-webkit-scrollbar-thumb:hover,
.ct-modal-body::-webkit-scrollbar-thumb:hover,
.ct-modal *::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

.ct-dropzone {
    border: 2px dashed #cbd5e1;
    background: #f8fafc;
    border-radius: 14px;
    padding: 24px 20px;
    text-align: center;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
}
.ct-dropzone:hover, .ct-dropzone.dragover {
    border-color: #94a3b8;
    background: #f1f5f9;
}
.ct-dropzone-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: #ffffff;
    border: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: center;
    color: var(--primary-color, #1E3A8A);
    font-size: 20px;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.04);
}

.ct-design-mode {
    margin-bottom: 20px;
}

.ct-design-mode-label {
    display: block;
    font-weight: 700;
    font-size: 13px;
    color: #334155;
    margin-bottom: 10px;
}

.ct-design-mode-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}

.ct-design-mode-card {
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    background: #fff;
    padding: 16px;
    text-align: left;
    cursor: pointer;
    transition: all 0.2s ease;
    display: flex;
    align-items: flex-start;
    gap: 12px;
}

.ct-design-mode-card:hover {
    border-color: #fca5a5;
    background: #fffafa;
}

.ct-design-mode-card.active {
    border-color: var(--primary-color, #1E3A8A);
    background: #fef2f2;
    box-shadow: 0 0 0 3px rgba(var(--primary-rgb, 30, 58, 138), 0.08);
}

.ct-design-mode-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: #f8fafc;
    color: #64748b;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 16px;
}

.ct-design-mode-card.active .ct-design-mode-icon {
    background: var(--primary-color, #1E3A8A);
    color: #fff;
}

.ct-design-mode-title {
    display: block;
    color: #0f172a;
    font-size: 13px;
    font-weight: 800;
    margin-bottom: 4px;
}

.ct-design-mode-description {
    display: block;
    color: #64748b;
    font-size: 11px;
    font-weight: 500;
    line-height: 1.5;
}

.ct-design-panel {
    display: none;
}

.ct-design-panel.active {
    display: block;
}

.ct-modal-form-group {
    margin-bottom: 20px;
}

.ct-modal-form-group label {
    display: block;
    font-weight: 700;
    font-size: 13px;
    color: #334155;
    margin-bottom: 8px;
}

.ct-form-control {
    width: 100%;
    height: 44px !important;
    padding: 0 16px !important;
    border-radius: 12px;
    border: 1px solid #cbd5e1;
    font-size: 13px;
    color: #1e293b;
    background-color: #f8fafc;
    box-sizing: border-box !important;
    transition: all 0.2s ease;
    outline: none;
}

.ct-form-control:focus,
.center-form-select__button:focus {
    border-color: #cbd5e1 !important;
    background-color: #ffffff !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.2) !important;
    outline: none !important;
}

textarea#certTemplateHtml.ct-form-control {
    height: auto !important;
    padding: 16px !important;
    font-family: 'JetBrains Mono', monospace !important;
    background: #1e1e2e !important;
    color: #abb2bf !important;
    border: 1px solid #313244 !important;
    font-size: 12px;
    line-height: 1.6;
}

textarea#certTemplateHtml.ct-form-control:focus {
    border-color: #cbd5e1 !important;
    box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.2) !important;
}

textarea#certTemplateDescription {
    height: auto !important;
    padding: 12px 16px !important;
    line-height: 1.5;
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
.is-invalid + .invalid-feedback {
    display: flex;
}
.ct-form-control.is-invalid {
    border-color: #ef4444 !important;
    background-color: #fff8f8 !important;
}

input[type="file"].ct-form-control {
    height: auto !important;
    padding: 11px 12px !important;
}

.ct-modal-submit {
    padding: 10px 22px;
    border-radius: 10px;
    font-size: 13.5px;
    font-weight: 800;
    border: none;
    cursor: pointer;
    background: linear-gradient(135deg, var(--primary-dark, #172554) 0%, var(--primary-color, #1E3A8A) 100%);
    color: #fff;
    box-shadow: 0 4px 14px rgba(30, 58, 138, 0.3);
    transition: all 0.2s ease;
}

.ct-form-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 14px;
}

.ct-modal-submit:hover {
    box-shadow: 0 6px 20px rgba(30, 58, 138, 0.4);
    transform: translateY(-1px);
}

/* ─── CERTIFICATE CANVAS EDITOR ─── */
.cert-toolbar {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 10px 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    margin-bottom: 10px;
}
.cert-tool-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 600;
    border-radius: 8px;
    border: 1px solid #cbd5e1;
    background: #ffffff;
    color: #334155;
    cursor: pointer;
    transition: all .2s cubic-bezier(.4, 0, .2, 1);
    user-select: none;
}
.cert-tool-btn:hover {
    border-color: #94a3b8;
    background: #f1f5f9;
    color: #0f172a;
    transform: translateY(-1px);
}
.cert-tool-btn.active {
    background: var(--primary-color, #1E3A8A);
    color: #ffffff;
    border-color: var(--primary-color, #1E3A8A);
    box-shadow: 0 2px 8px rgba(30, 58, 138, 0.25);
}
.cert-canvas-container {
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
    border-radius: 14px;
    padding: 16px;
    overflow: auto;
    display: flex;
    justify-content: center;
    align-items: flex-start;
    position: relative;
    max-height: 480px;
}
.cert-canvas {
    width: 800px;
    height: 565px;
    min-width: 800px;
    min-height: 565px;
    position: relative;
    background-color: #ffffff;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.1);
    border-radius: 8px;
    overflow: hidden;
    user-select: none;
}
.cert-canvas.cert-default-frame {
    border: 10px solid #f8f6f0;
    outline: 2px solid #b45309;
    outline-offset: -12px;
    background: radial-gradient(circle at center, #ffffff 60%, #faf8f5 100%);
}
.cert-canvas.cert-default-frame::after {
    content: '';
    position: absolute;
    top: 18px;
    left: 18px;
    right: 18px;
    bottom: 18px;
    border: 1px dashed #d97706;
    pointer-events: none;
    opacity: 0.6;
}
.cert-layer {
    position: absolute;
    cursor: move;
    user-select: none;
    touch-action: none;
    display: inline-flex;
    align-items: center;
    padding: 3px 6px;
    border: 1.5px dashed transparent;
    border-radius: 6px;
    transition: border-color .15s ease, background-color .15s ease;
    white-space: nowrap;
    box-sizing: border-box;
    z-index: 10;
}
.cert-layer:hover {
    border-color: #93c5fd;
    background-color: rgba(239, 246, 255, 0.5);
}
.cert-layer.selected {
    border-color: #2563eb !important;
    background-color: rgba(219, 234, 254, 0.45) !important;
    box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.2);
    z-index: 20;
}
.cert-layer .layer-badge {
    position: absolute;
    top: -16px;
    left: 0;
    background: #2563eb;
    color: #ffffff;
    font-size: 9.5px;
    font-weight: 700;
    padding: 1px 5px;
    border-radius: 3px;
    pointer-events: none;
    opacity: 0;
    transition: opacity .15s;
    white-space: nowrap;
}
.cert-layer:hover .layer-badge,
.cert-layer.selected .layer-badge {
    opacity: 1;
}
.cert-layer.preview-mode {
    cursor: default !important;
    border: none !important;
    background-color: transparent !important;
    box-shadow: none !important;
}
.cert-layer.preview-mode .layer-badge {
    display: none !important;
}
.cert-resize-handle {
    position: absolute;
    width: 10px;
    height: 10px;
    background: #ffffff;
    border: 2px solid #2563eb;
    border-radius: 50%;
    z-index: 30;
    box-shadow: 0 1px 4px rgba(0, 0, 0, 0.25);
    touch-action: none;
    box-sizing: border-box;
    transition: transform 0.1s ease;
}
.cert-resize-handle:hover {
    background: #2563eb;
    transform: scale(1.3);
}
.cert-resize-handle.nw {
    top: -5px;
    left: -5px;
    cursor: nwse-resize;
}
.cert-resize-handle.ne {
    top: -5px;
    right: -5px;
    cursor: nesw-resize;
}
.cert-resize-handle.se {
    bottom: -5px;
    right: -5px;
    cursor: nwse-resize;
}
.cert-resize-handle.sw {
    bottom: -5px;
    left: -5px;
    cursor: nesw-resize;
}
.cert-inspector {
    display: none;
    align-items: center;
    flex-wrap: wrap;
    gap: 8px;
    padding: 8px 12px;
    background: #ffffff;
    border: 1px solid #cbd5e1;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.04);
    margin-bottom: 10px;
}
.cert-inspector.active {
    display: flex;
}
.cert-inspector-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    margin-right: 4px;
}
.cert-inspector input[type="text"],
.cert-inspector input[type="number"] {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 4px 6px;
    font-size: 11.5px;
}
.cert-inspector input[type="color"] {
    width: 28px;
    height: 28px;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 1px;
    cursor: pointer;
}

@media (max-width: 767px) {
    .ct-container {
        padding: 0 10px;
    }
    .ct-header {
        border-radius: 16px;
        padding: 22px 20px;
    }
    .ct-header > div {
        align-items: flex-start !important;
        flex-direction: column !important;
        gap: 14px !important;
    }
    .btn-ct-add,
    .ct-modal-submit {
        justify-content: center;
        width: 100%;
    }
    .ct-stats-strip,
    .ct-grid {
        grid-template-columns: 1fr;
    }
    .ct-card {
        border-radius: 14px;
        padding: 18px;
    }
    .ct-modal-overlay {
        align-items: flex-start;
        overflow-y: auto;
        padding: 14px;
    }
    .ct-modal {
        margin: auto 0;
        max-width: 100%;
    }

    .ct-design-mode-grid,
    .ct-form-row {
        grid-template-columns: 1fr !important;
    }
}

.ct-lightbox-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(15, 23, 42, 0.95);
    z-index: 100000;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
}
.ct-lightbox-close {
    position: absolute;
    top: 24px;
    right: 24px;
    background: rgba(255, 255, 255, 0.1);
    border: none;
    width: 44px;
    height: 44px;
    border-radius: 50%;
    font-size: 28px;
    cursor: pointer;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    z-index: 100001;
}
.ct-lightbox-close:hover {
    background: rgba(255, 255, 255, 0.2);
    transform: scale(1.05);
}
.ct-lightbox-content {
    max-width: 90%;
    max-height: 90%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    border-radius: 12px;
    overflow: hidden;
    position: relative;
}
.ct-lightbox-content img {
    max-width: 100%;
    max-height: 90vh;
    object-fit: contain;
    border-radius: 12px;
    display: block;
}

.ct-tab-btn {
    border: none;
    background: transparent;
    padding: 6px 12px;
    font-size: 11px;
    font-weight: 700;
    border-radius: 6px;
    cursor: pointer;
    color: #475569;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: all 0.2s ease;
    outline: none;
}
.ct-tab-btn:hover {
    color: var(--primary-color, #1E3A8A);
    background: rgba(30, 58, 138, 0.04);
}
.ct-tab-btn.active {
    background: #fff;
    color: var(--primary-color, #1E3A8A);
    box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.ct-switch input:checked + .ct-slider {
    background-color: var(--primary-color, #1E3A8A);
}
.ct-slider:before {
    position: absolute;
    content: "";
    height: 18px;
    width: 18px;
    left: 3px;
    bottom: 3px;
    background-color: white;
    transition: .3s;
    border-radius: 50%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.15);
}
.ct-switch input:checked + .ct-slider:before {
    transform: translateX(20px);
}
</style>

<div class="ct-container col-md-12">
    <x-center.page-header
        title="Quản lý phôi chứng chỉ"
        description="Thiết kế và đồng bộ hóa các mẫu HTML Template in chứng chỉ cho hệ thống"
        icon="fa-file-code-o"
        actionLabel="Thêm phôi mới"
        actionIcon="fa-plus"
        actionOnClick="openCreateCertTemplateModal()"
    />

    @php
        $certTemplateInlineFields = ['ten'];
        $certTemplatePageErrors = collect($errors->all())->filter(function ($error) use ($errors, $certTemplateInlineFields) {
            foreach ($certTemplateInlineFields as $field) {
                if ($errors->has($field) && in_array($error, $errors->get($field), true)) {
                    return false;
                }
            }

            return true;
        });
    @endphp

    @if($certTemplatePageErrors->isNotEmpty())
        <div class="alert alert-danger alert-dismissible" style="border-radius:12px; margin-top:20px; margin-bottom:20px; background-color:#fee2e2; border-color:#fca5a5; color:#991b1b; padding:15px; position:relative;">
            <button type="button" class="close" data-dismiss="alert" style="position:absolute; top:12px; right:15px; border:none; background:none; font-size:20px; cursor:pointer; color:#991b1b;">&times;</button>
            <ul style="margin:0; padding-left:20px; font-size:13px; font-weight:500;">
                @foreach($certTemplatePageErrors as $error)
                    <li><i class="fa fa-info-circle"></i> {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <x-center.stat-cards :items="[
        ['count' => $totalTemplatesCount ?? $templates->total(), 'label' => 'Tổng mẫu phôi', 'icon' => 'fa-files-o', 'type' => 'primary'],
        ['count' => $activeTemplatesCount ?? 0, 'label' => 'Đang sử dụng', 'icon' => 'fa-check-circle', 'type' => 'success'],
        ['count' => $certificateUsageCount ?? 0, 'label' => 'Lượt sử dụng', 'icon' => 'fa-certificate', 'type' => 'warning'],
    ]" />

    <x-center.filter-bar
        id="certTemplateFilter"
        :action="route('ad.center.cert_template.index')"
        title="Bộ lọc phôi chứng chỉ"
        search-name="search"
        search-label="Tìm kiếm phôi"
        :search-value="$filters['search'] ?? ''"
        search-placeholder="Tìm theo tên phôi hoặc mô tả..."
        :reset-url="route('ad.center.cert_template.index')"
    >
        <x-slot:fields>
            <x-center.form-select
                id="filter-visibility"
                name="visibility"
                label="Trạng thái"
                :options="[
                    ['value' => '', 'label' => '-- Tất cả trạng thái --', 'title' => 'Tất cả trạng thái'],
                    ['value' => 'public', 'label' => 'Đang sử dụng', 'title' => 'Đang sử dụng'],
                    ['value' => 'private', 'label' => 'Bản nháp', 'title' => 'Bản nháp'],
                    ['value' => 'archived', 'label' => 'Ngừng sử dụng', 'title' => 'Ngừng sử dụng'],
                ]"
                :selected="$filters['visibility'] ?? ''"
            />
        </x-slot:fields>
    </x-center.filter-bar>

    @if($templates->isEmpty())
        <div style="background:#fff;border-radius:24px;border:1px solid #e2e8f0;padding:80px;text-align:center;color:#94a3b8;box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02)">
            <i class="fa fa-file-code-o" style="font-size:56px;display:block;margin-bottom:16px;color:#cbd5e1"></i>
            <span style="font-weight:600;font-size:15px;color:#64748b">Không tìm thấy mẫu phôi chứng chỉ nào phù hợp</span>
        </div>
    @else
        <div class="ct-grid">
            @foreach($templates as $t)
                <div class="ct-card">
                    <div>
                        <div style="display:flex;align-items:flex-start;gap:12px;margin-bottom:12px;">
                            <div style="width:40px;height:40px;border-radius:12px;background:rgba(30, 58, 138, 0.08);display:flex;align-items:center;justify-content:center;color:var(--primary-color, #1E3A8A);font-size:18px;flex-shrink:0">
                                <i class="fa fa-file-text"></i>
                            </div>
                            <div style="flex:1;min-width:0">
                                <div class="ct-card-title" title="{{ $t->ten }}">
                                    {{ $t->ten }}
                                </div>
                                <div style="display:flex;align-items:center;gap:6px;margin-top:4px;flex-wrap:wrap">
                                    @if($t->visibility === 'public')
                                        <span style="font-size: 11px; background: #ecfdf5; color: #047857; padding: 4px 10px; border-radius: 6px; font-weight: 700; border: 1px solid #a7f3d0; min-width: 100px; display: inline-flex; align-items: center; justify-content: center; gap: 4px;" title="Đang hoạt động - Cho phép sử dụng cấp chứng chỉ"><i class="fa fa-check-circle"></i> Đang sử dụng</span>
                                    @elseif($t->visibility === 'archived')
                                        <span style="font-size: 11px; background: #fffbeb; color: #b45309; padding: 4px 10px; border-radius: 6px; font-weight: 700; border: 1px solid #fde68a; min-width: 100px; display: inline-flex; align-items: center; justify-content: center; gap: 4px;" title="Lưu trữ - Đã ngưng sử dụng"><i class="fa fa-archive"></i> Ngừng sử dụng</span>
                                    @else
                                        <span style="font-size: 11px; background: #f8fafc; color: #475569; padding: 4px 10px; border-radius: 6px; font-weight: 700; border: 1px solid #cbd5e1; min-width: 100px; display: inline-flex; align-items: center; justify-content: center; gap: 4px;" title="Bản nháp - Chỉ quản trị viên nhìn thấy"><i class="fa fa-lock"></i> Bản nháp</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="ct-card-preview-box" style="width: 100%; height: 180px; overflow: hidden; border-radius: 12px; border: 1px solid #e2e8f0; background: #f8fafc; position: relative; margin: 16px 0; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; align-items: center; justify-content: center;">
                            @php
                                $cardLayers = !empty($t->coordinates_json) ? json_decode($t->coordinates_json, true) : null;
                            @endphp
                            @if(!empty($t->template_file_path) && !str_contains((string) $t->template_file_mime, 'pdf'))
                                <div style="width: 100%; max-width: 254.8px; height: 180px; overflow: hidden; cursor: pointer; position: relative; margin: 0 auto;" onclick="openCardPreviewLightbox({{ $t->id }}, 'canvas')" title="Nhấp để phóng to xem phôi">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 5; background: transparent;"></div>
                                    <div style="width: 800px; height: 565px; background-image: url('{{ $t->template_file_path }}'); background-repeat: no-repeat; background-position: center; background-size: cover; position: relative; transform: scale(0.3185); transform-origin: top left; pointer-events: none; border-radius: 4px;">
                                        @if(!empty($cardLayers) && is_array($cardLayers))
                                            @foreach($cardLayers as $layer)
                                                @php
                                                    $lType = $layer['type'] ?? 'text';
                                                    $lX = $layer['x'] ?? 0;
                                                    $lY = $layer['y'] ?? 0;
                                                    $lWidth = $layer['width'] ?? null;
                                                    $lAlign = $layer['align'] ?? 'left';
                                                @endphp
                                                @if($lType === 'image')
                                                    <div style="position: absolute; left: {{ $lX }}px; top: {{ $lY }}px; width: {{ $lWidth ?? 80 }}px;">
                                                        <img src="{{ $layer['src'] ?? '' }}" style="width: {{ $lWidth ?? 80 }}px; height: auto; display: block; border-radius: 4px;">
                                                    </div>
                                                @else
                                                    @php
                                                        $txt = $layer['text'] ?? ($layer['code'] ?? 'Văn bản');
                                                        $txt = str_replace(['%u%', '%p%', '%c%', '%d%'], ['NGUYỄN VĂN A', 'N3', 'VKU-2026-IT001', date('d/m/Y')], $txt);
                                                        $fSize = $layer['fontSize'] ?? 14;
                                                        $fWeight = $layer['fontWeight'] ?? 'normal';
                                                        $fColor = $layer['color'] ?? '#1e293b';
                                                    @endphp
                                                    <div style="position: absolute; left: {{ $lX }}px; top: {{ $lY }}px; {{ $lWidth ? 'min-width: '.$lWidth.'px; width: '.$lWidth.'px;' : '' }} text-align: {{ $lAlign }};">
                                                        <span style="font-size: {{ $fSize }}px; font-weight: {{ $fWeight }}; color: {{ $fColor }}; font-family: 'Times New Roman', 'Inter', serif; display: inline-block; width: 100%; white-space: nowrap;">
                                                            {{ $txt }}
                                                        </span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                </div>
                            @elseif(!empty($t->template_file_path) && str_contains((string) $t->template_file_mime, 'pdf'))
                                <div style="width: 100%; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer;" onclick="window.open('{{ $t->template_file_path }}', '_blank')" title="Nhấp để xem PDF">
                                    <i class="fa fa-file-pdf-o" style="font-size: 36px; color: #ef4444; margin-bottom: 8px;"></i>
                                    <span style="font-size: 11px; font-weight: 700; color: #64748b; padding: 0 12px; text-align: center; word-break: break-all;">{{ $t->template_file_name }}</span>
                                </div>
                            @else
                                <div style="width: 100%; max-width: 254.5px; height: 180px; overflow: hidden; cursor: pointer; position: relative; margin: 0 auto;" onclick="openCardPreviewLightbox({{ $t->id }}, 'html')" title="Nhấp để xem phôi">
                                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 5; background: transparent;"></div>
                                    <iframe srcdoc="{!! 
                                        htmlspecialchars(
                                            str_replace(
                                                ['{hoten}', '{masv}', '{chuong_trinh}', '{ngay_cap}', '{ma_chung_chi}'], 
                                                ['Nguyễn Văn A', 'SV123456', 'Lập trình Web nâng cao', '17/08/2026', 'CERT-2026-999'], 
                                                $t->html_content
                                            )
                                        ) 
                                    !!}" style="width: 1123px; height: 794px; border: none; transform: scale(0.2267); transform-origin: top left; pointer-events: none;" sandbox="allow-same-origin"></iframe>
                                </div>
                            @endif
                        </div>

                        <div class="ct-file-box">
                            @if(!empty($t->template_file_path))
                                <div class="ct-file-info">
                                    <i class="fa {{ str_contains((string) $t->template_file_mime, 'pdf') ? 'fa-file-pdf-o' : 'fa-file-image-o' }}"></i>
                                    <span title="{{ $t->template_file_name }}">{{ $t->template_file_name }}</span>
                                </div>
                                @if(str_contains((string) $t->template_file_mime, 'pdf'))
                                    <a class="ct-file-link" href="{{ $t->template_file_path }}" target="_blank" rel="noopener">
                                        Xem phôi
                                    </a>
                                @else
                                    <a class="ct-file-link" href="javascript:void(0)" onclick="openCardPreviewLightbox({{ $t->id }}, 'canvas')">
                                        Xem phôi
                                    </a>
                                @endif
                            @else
                                <div class="ct-file-info" style="color:#0f766e">
                                    <i class="fa fa-code"></i>
                                    <span>Thiết kế HTML/CSS nâng cao</span>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;padding-top:16px;border-top:1px solid #f1f5f9;flex-wrap:wrap;gap:8px">
                        <span style="font-size:11px;color:#94a3b8;font-weight:700;letter-spacing:0.5px">ID: #{{ $t->id }}</span>
                        <div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap">
                            <button type="button" class="ct-btn-action ct-btn-default" title="Xem chi tiết" onclick="openViewCertTemplateModal({{ $t->id }})">
                                <i class="fa fa-eye"></i> Xem chi tiết
                            </button>
                            <button type="button" class="ct-btn-action ct-btn-default" title="Chỉnh sửa phôi" onclick="openEditCertTemplateModal({{ $t->id }})" style="color:var(--primary-color,#1E3A8A);border-color:#fecaca;background:#fef2f2">
                                <i class="fa fa-pencil"></i> Chỉnh sửa
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div style="margin-top:20px">
            <x-center.pagination :paginator="$templates" :query="request()->query()" item-label="mẫu phôi" />
        </div>
    @endif
</div>

@include('center.partials.center_confirm_modal', [
    'id' => 'certTemplateConfirmModal',
    'titleId' => 'ctConfirmModalTitle',
    'titleTextId' => 'ctConfirmTitle',
    'iconId' => 'ctConfirmIcon',
    'contentId' => 'ctConfirmContent',
    'cancelId' => 'btnCtConfirmCancel',
    'confirmId' => 'btnCtConfirmSubmit',
    'title' => 'Xác nhận thay đổi',
    'message' => 'Bạn chắc chắn muốn thực hiện hành động này chứ?',
    'cancelText' => 'Hủy',
    'confirmText' => 'Đồng ý',
])

@include('center.partials.center_confirm_modal', [
    'id' => 'certTemplateNoticeModal',
    'titleId' => 'ctNoticeModalTitle',
    'titleTextId' => 'ctNoticeTitle',
    'iconId' => 'ctNoticeIcon',
    'contentId' => 'ctNoticeContent',
    'confirmId' => 'btnCtNoticeClose',
    'type' => 'success',
    'icon' => 'fa-check-circle',
    'title' => 'Thao tác thành công',
    'message' => 'Thao tác đã được xử lý.',
    'confirmText' => 'Đã hiểu',
    'showCancel' => false,
])

<div id="addCt" class="ct-modal-overlay" onclick="if(event.target===this){closeCertTemplateModal()}">
    <div class="ct-modal">
        <div class="ct-modal-header">
            <h3 id="certTemplateModalTitle">
                <span class="ct-modal-header-icon-badge"><i class="fa fa-file-code-o"></i></span>
                <span>Thêm phôi chứng chỉ mới</span>
            </h3>
            <button type="button" onclick="closeCertTemplateModal()" class="ct-modal-close" aria-label="Đóng">&times;</button>
        </div>
        <form id="certTemplateForm" action="{{ route('ad.center.cert_template.store') }}" method="POST" enctype="multipart/form-data" novalidate style="display:flex;flex-direction:column;flex:1;min-height:0">
            @csrf
            <div class="ct-modal-body">
                <div class="ct-modal-form-group">
                    <label>Tên phôi chứng chỉ</label>
                    <input type="text" name="ten" id="certTemplateName" class="ct-form-control" placeholder="Ví dụ: Phôi chứng chỉ hoàn thành khóa học A4..." required autocomplete="off">
                    <div class="invalid-feedback" id="certTemplateNameFeedback"><i class="fa fa-info-circle"></i> Vui lòng nhập tên phôi chứng chỉ.</div>
                </div>
                <div class="ct-modal-form-group">
                    <label>Mô tả phôi chứng chỉ</label>
                    <textarea name="description" id="certTemplateDescription" class="ct-form-control" rows="2" placeholder="Nhập mô tả ngắn về phôi chứng chỉ này..." style="resize:vertical"></textarea>
                </div>
                <div id="certTemplateStatusGroup" class="ct-modal-form-group" style="display:none; background:#f8fafc; padding:12px 16px; border-radius:12px; border:1px solid #e2e8f0; margin-bottom:20px; align-items:center; justify-content:space-between;">
                    <div>
                        <span style="display:block; font-weight:700; font-size:13px; color:#334155; margin-bottom:4px;">Trạng thái phôi</span>
                        <span id="certTemplateStatusBadge"></span>
                    </div>
                    <div id="certTemplateStatusActions"></div>
                </div>
                <input type="hidden" name="visibility" id="certTemplateVisibility" value="private">
                <input type="hidden" name="orientation" id="certTemplateOrientation" value="landscape">
                <input type="hidden" name="paper_size" id="certTemplatePaperSize" value="A4">
                <div class="ct-design-mode">
                    <span class="ct-design-mode-label">Chọn phương thức tạo phôi</span>
                    <div class="ct-design-mode-grid">
                        <button type="button" class="ct-design-mode-card active" id="certTemplateUploadMode" onclick="setCertTemplateDesignMode('upload')">
                            <span class="ct-design-mode-icon"><i class="fa fa-upload"></i></span>
                            <span>
                                <span class="ct-design-mode-title">Tải file phôi có sẵn</span>
                                <span class="ct-design-mode-description">Dùng PDF, PNG hoặc JPG/JPEG có sẵn từ trung tâm.</span>
                            </span>
                        </button>
                        <button type="button" class="ct-design-mode-card" id="certTemplateHtmlMode" onclick="setCertTemplateDesignMode('html')">
                            <span class="ct-design-mode-icon"><i class="fa fa-code"></i></span>
                            <span>
                                <span class="ct-design-mode-title">HTML/CSS nâng cao</span>
                                <span class="ct-design-mode-description">Tự nhập mã HTML/CSS và sử dụng các placeholder dữ liệu động.</span>
                            </span>
                        </button>
                    </div>
                    <input type="hidden" id="certTemplateDesignMode" value="upload">
                </div>

                <div id="certTemplateUploadPanel" class="ct-design-panel active">
                    <input type="hidden" name="coordinates_json" id="certTemplateCoordinatesJson">
                    <input type="file" id="certTemplateLayerImageInput" accept="image/png,image/jpeg,image/jpg,image/webp,image/svg+xml" style="display:none" onchange="handleCertTemplateLayerImageUpload(this)">

                    <div class="ct-modal-form-group">
                        <label style="display:block;font-weight:700;font-size:13px;color:#334155;margin-bottom:8px">File phôi chứng chỉ</label>
                        <div class="ct-dropzone" id="certTemplateDropzone" onclick="document.getElementById('certTemplateFile').click()">
                            <input type="file" name="template_file" id="certTemplateFile" accept=".pdf,.png,.jpg,.jpeg,application/pdf,image/png,image/jpeg" style="display:none" onchange="handleCertFileSelected(this)">
                            <div class="ct-dropzone-icon">
                                <i class="fa fa-cloud-upload"></i>
                            </div>
                            <div style="text-align:center">
                                <div style="font-weight:700;font-size:13.5px;color:#334155" id="certTemplateDropzoneText">Nhấn vào đây hoặc kéo thả file phôi chứng chỉ</div>
                                <div style="font-size:12px;color:#64748b;margin-top:2px">Hỗ trợ PDF, PNG, JPG/JPEG (Tối đa 10MB)</div>
                            </div>
                        </div>
                        <div class="invalid-feedback"><i class="fa fa-info-circle"></i> Vui lòng tải lên file phôi chứng chỉ.</div>

                        {{-- PDF preview container --}}
                        <div id="certTemplatePdfPreviewContainer" style="display:none; margin-top:12px; border:1px solid #cbd5e1; border-radius:12px; padding:12px; background:#f8fafc; text-align:center; position:relative;">
                            <button type="button" onclick="clearSelectedTemplateFile(event)" style="position: absolute; top: 8px; right: 8px; border: none; background: #ef4444; color: #fff; width: 22px; height: 22px; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; font-size: 11px; font-weight: 700; box-shadow: 0 2px 4px rgba(0,0,0,0.1); z-index: 10; transition: all 0.2s;" title="Xóa file đã chọn">&times;</button>
                            <div style="padding:16px 0;">
                                <i class="fa fa-file-pdf-o" style="font-size:48px; color:#ef4444; display:block; margin-bottom:8px;"></i>
                                <span style="font-size:13px; font-weight:700; color:#334155; word-break:break-all;" id="certTemplatePdfPreviewName">filename.pdf</span>
                                <div style="font-size:11.5px; color:#64748b; margin-top:6px;">Phôi PDF hỗ trợ xem và in. Để căn chỉnh tọa độ kéo thả trực quan, vui lòng tải file ảnh PNG hoặc JPG.</div>
                            </div>
                        </div>

                        {{-- Interactive Canvas Editor Container (Like in Program Form) --}}
                        <div id="certTemplateCanvasWrapper" style="display:none; margin-top:14px;">
                            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;flex-wrap:wrap;gap:6px">
                                <div>
                                    <div style="font-weight:800;font-size:13px;color:#0f172a;display:flex;align-items:center;gap:6px">
                                        <span>🎨</span> Trình chỉnh sửa phôi chứng chỉ trực quan (Kéo thả)
                                    </div>
                                    <div style="font-size:11.5px;color:#64748b;margin-top:2px">
                                        Kéo thả các phần tử (<code>%u%</code>: Tên học viên, <code>%c%</code>: Mã chứng chỉ, <code>%d%</code>: Ngày cấp) để thiết lập vị trí hiển thị trên phôi. Tọa độ được tự động lưu lại.
                                    </div>
                                </div>
                            </div>

                            <div class="cert-toolbar" id="certTemplateToolbar">
                                <button type="button" class="cert-tool-btn" onclick="document.getElementById('certTemplateFile').click()">
                                    <i class="fa fa-upload text-primary"></i> Upload phôi khác
                                </button>
                                <button type="button" class="cert-tool-btn" onclick="addCertTemplateTextLayer()">
                                    <i class="fa fa-font text-success"></i> Thêm text
                                </button>
                                <button type="button" class="cert-tool-btn" onclick="addCertTemplatePlaceholder('%p%')" title="Thêm trường Khóa học / Chương trình (%p%)">
                                    <i class="fa fa-graduation-cap text-info"></i> Thêm Khóa học
                                </button>
                                <button type="button" class="cert-tool-btn" onclick="document.getElementById('certTemplateLayerImageInput').click()">
                                    <i class="fa fa-image text-warning"></i> Thêm ảnh
                                </button>
                                <button type="button" class="cert-tool-btn" id="btnToggleCertTemplatePreview" onclick="toggleCertTemplatePreview()">
                                    <i class="fa fa-eye text-info"></i> <span id="certTemplatePreviewBtnLabel">Xem trước</span>
                                </button>
                                <button type="button" class="cert-tool-btn" onclick="openCertTemplatePreviewLightbox()" title="Nhấp để phóng to toàn màn hình">
                                    <i class="fa fa-search-plus text-primary"></i> Phóng to
                                </button>
                                <button type="button" class="cert-tool-btn" onclick="resetCertTemplateLayers()" title="Đặt lại vị trí các phần tử">
                                    <i class="fa fa-undo text-secondary"></i> Đặt lại
                                </button>
                                <span id="certTemplateBgFileNameNotice" style="font-size:12px;color:#059669;margin-left:auto;display:none;font-weight:600">
                                    <i class="fa fa-check-circle"></i> Đã chọn phôi
                                </span>
                            </div>

                            <div class="cert-inspector" id="certTemplateInspector">
                                <span class="cert-inspector-label" id="certTemplateInspLayerTitle">Thuộc tính phần tử:</span>
                                <div id="certTemplateInspTextControls" style="display:inline-flex;align-items:center;gap:6px;">
                                    <input type="text" id="certTemplateInspTextContent" placeholder="Nội dung chữ..." style="width:180px;" oninput="updateCertTemplateLayerProp('text', this.value)">
                                    <label style="font-size:11px;font-weight:700;color:#64748b;margin:0 2px 0 6px;">CỠ CHỮ:</label>
                                    <input type="number" id="certTemplateInspFontSize" min="10" max="72" style="width:58px;" oninput="updateCertTemplateLayerProp('fontSize', parseInt(this.value) || 14)">
                                    <label style="font-size:11px;font-weight:700;color:#64748b;margin:0 2px 0 6px;">MÀU:</label>
                                    <input type="color" id="certTemplateInspColor" oninput="updateCertTemplateLayerProp('color', this.value)">
                                    <button type="button" class="cert-tool-btn" id="certTemplateInspBoldBtn" onclick="toggleCertTemplateLayerBold()" style="padding:4px 8px;font-weight:800;" title="In đậm">B</button>
                                </div>
                                <div id="certTemplateInspImgControls" style="display:none;align-items:center;gap:6px;">
                                    <label style="font-size:11px;font-weight:700;color:#64748b;margin:0 2px 0 6px;">RỘNG (PX):</label>
                                    <input type="number" id="certTemplateInspImgWidth" min="20" max="600" style="width:65px;" oninput="updateCertTemplateLayerProp('width', parseInt(this.value) || 80)">
                                </div>
                                <button type="button" class="cert-tool-btn" id="certTemplateInspDeleteBtn" onclick="deleteCertTemplateSelectedLayer()" style="color:#ef4444;border-color:#fca5a5;margin-left:auto;" title="Xóa phần tử này">
                                    <i class="fa fa-trash"></i> Xóa layer
                                </button>
                            </div>

                            <div class="cert-canvas-container" id="certTemplateCanvasContainer" style="position:relative;" ondblclick="openCertTemplatePreviewLightbox()" title="Nhấp đôi hoặc bấm Phóng to để xem toàn màn hình">
                                <button type="button" class="cert-tool-btn" onclick="openCertTemplatePreviewLightbox()" style="position:absolute; top:12px; right:12px; z-index:35; background:rgba(255,255,255,0.95); box-shadow:0 4px 12px rgba(0,0,0,0.1); border:1px solid #cbd5e1; font-weight:700;" title="Nhấp để phóng to toàn màn hình">
                                    <i class="fa fa-search-plus text-primary"></i> Phóng to
                                </button>
                                <div class="cert-canvas cert-default-frame" id="certTemplateCanvas"></div>
                            </div>
                        </div>

                        <div id="certTemplateCurrentFile" class="ct-file-box" style="display:none"></div>
                        <input type="hidden" name="remove_template_file" id="certTemplateRemoveFile" value="0">
                    </div>
                </div>

                <div id="certTemplateHtmlPanel" class="ct-design-panel">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                        <label style="margin:0; font-weight: 700; font-size: 13px; color: #334155;">Thiết kế mã HTML/CSS</label>
                        <div style="display:flex; background:#f1f5f9; padding:3px; border-radius:8px; gap:4px;">
                            <button type="button" id="certTemplateHtmlTabEdit" class="ct-tab-btn active" onclick="switchCertTemplateHtmlTab('edit')">
                                <i class="fa fa-code"></i> Viết mã
                            </button>
                            <button type="button" id="certTemplateHtmlTabPreview" class="ct-tab-btn" onclick="switchCertTemplateHtmlTab('preview')">
                                <i class="fa fa-eye"></i> Xem kết quả
                            </button>
                        </div>
                    </div>

                    <div id="certTemplateHtmlEditorWrapper">
                        <div class="ct-modal-form-group">
                            <textarea name="html_content" id="certTemplateHtml" class="ct-form-control" rows="11" placeholder="Nhập cấu trúc mã HTML/CSS thiết kế..." style="resize:vertical"></textarea>
                            <div class="invalid-feedback"><i class="fa fa-info-circle"></i> Vui lòng nhập mã HTML/CSS thiết kế phôi.</div>
                            <p style="font-size:11px;color:#64748b;margin-top:8px;line-height:1.6;font-weight:500">
                                <i class="fa fa-info-circle" style="color:#3b82f6"></i> Dùng các thẻ placeholder sau để chèn thông tin: <code>{hoten}</code>, <code>{masv}</code>, <code>{chuong_trinh}</code>, <code>{ngay_cap}</code>, <code>{ma_chung_chi}</code>
                            </p>
                        </div>
                    </div>

                    <div id="certTemplateHtmlPreviewWrapper" style="display:none;">
                        <div class="ct-modal-form-group">
                            <div id="certTemplateHtmlPreviewContainer" class="ct-html-preview-shell" style="border: 1px dashed #cbd5e1; border-radius: 12px; background: #fff; padding: 12px; height: 280px; overflow: hidden; position: relative; cursor: zoom-in; box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.02);" onclick="openCertTemplatePreviewLightbox()" title="Nhấp để phóng to">
                                <div id="certTemplateHtmlPreviewStage" style="position:relative; width:100%; height:100%; overflow:hidden;">
                                    <iframe id="certTemplateHtmlPreviewIframe" style="border: none; background: #fff; display: block; pointer-events: none;" sandbox="allow-same-origin"></iframe>
                                </div>
                            </div>
                            <div style="margin-top:10px; color:#b91c1c; font-size:12px; font-weight:700; line-height:1.6;">
                                <i class="fa fa-info-circle"></i> Một số trường như họ tên, MSSV, chương trình, ngày cấp hoặc mã chứng chỉ sẽ được hệ thống tự động điền khi cấp chứng chỉ.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="ct-modal-footer">
                <button type="button" onclick="closeCertTemplateModal()" class="btn btn-default" style="border-radius:10px;font-weight:600;padding:8px 18px;">Hủy</button>
                <button type="submit" class="ct-modal-submit" id="certTemplateSubmit">
                    <i class="fa fa-plus"></i> Tạo phôi ngay
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const certTemplateStoreUrl = @json(route('ad.center.cert_template.store'));
const certTemplateUpdateUrl = @json(route('ad.center.cert_template.update', ['id' => '__ID__']));
const certTemplates = @json($certTemplatePayload);
const certTemplateFlash = {
    type: @json(session('cert_template_modal_type')),
    title: @json(session('cert_template_modal_title')),
    message: @json(session('cert_template_modal_message')),
};
let activeCertTemplate = null;

function getTemplateFileIcon(template) {
    return (template.template_file_mime || '').indexOf('pdf') !== -1 ? 'fa-file-pdf-o' : 'fa-file-image-o';
}

function renderCurrentTemplateFile(template, options = {}) {
    const currentFile = document.getElementById('certTemplateCurrentFile');
    const markedForRemoval = options.markedForRemoval === true;
    const replacementFile = options.replacementFile || null;

    if (!currentFile) {
        return;
    }

    if (markedForRemoval) {
        currentFile.innerHTML = '<div class="ct-file-info ct-file-warning"><i class="fa fa-trash"></i><span>File phôi hiện tại sẽ bị xóa sau khi lưu thay đổi.</span></div><div class="ct-file-warning-actions"><button type="button" class="ct-file-undo-btn" onclick="undoTemplateFileRemoval()">Hoàn tác</button></div>';
        currentFile.style.display = 'flex';

        return;
    }

    if (replacementFile) {
        const isPdf = (replacementFile.type || '').indexOf('pdf') !== -1;
        const previewAction = !isPdf ? '<a class="ct-file-link" href="javascript:void(0)" onclick="openCertTemplatePreviewLightbox()" style="margin-right:6px">Xem phôi</a>' : '';
        currentFile.innerHTML = '<div class="ct-file-info"><i class="fa fa-file-o"></i><span>' + escapeCertTemplateHtml(replacementFile.name) + '</span></div><div class="ct-file-actions">' + previewAction + '<span class="ct-file-link" style="cursor:default;color:#0f766e">File mới sẽ thay thế file cũ</span></div>';
        currentFile.style.display = 'flex';

        return;
    }

    if (template && template.template_file_path) {
        const icon = getTemplateFileIcon(template);
        const isPdf = (template.template_file_mime || '').indexOf('pdf') !== -1;
        const previewAction = isPdf
            ? '<a class="ct-file-link" href="' + template.template_file_path + '" target="_blank" rel="noopener">Xem phôi</a>'
            : '<a class="ct-file-link" href="javascript:void(0)" onclick="openCertTemplatePreviewLightbox()">Xem phôi</a>';
        currentFile.innerHTML = '<div class="ct-file-info"><i class="fa ' + icon + '"></i><span>' + escapeCertTemplateHtml(template.template_file_name || 'File phôi hiện tại') + '</span></div><div class="ct-file-actions">' + previewAction + '<button type="button" class="ct-file-remove-btn" id="certTemplateRemoveFileButton" title="Xóa file phôi hiện tại" onclick="toggleTemplateFileRemoval()"><i class="fa fa-times"></i></button></div>';
        currentFile.style.display = 'flex';

        return;
    }

    currentFile.innerHTML = '<div class="ct-file-info" style="color:#94a3b8"><i class="fa fa-file-o"></i><span>Chưa có file phôi. Upload file mới nếu cần.</span></div>';
    currentFile.style.display = 'flex';
}

function preparePreviewHtml(html) {
    let preparedHtml = html || '';

    preparedHtml = preparedHtml.replace(/^[\s\S]*?(<!doctype|<html)/i, '$1');
    preparedHtml = preparedHtml.replace(/{hoten}/g, 'Nguyễn Văn A')
        .replace(/{masv}/g, 'SV123456')
        .replace(/{chuong_trinh}/g, 'Lập trình Web nâng cao')
        .replace(/{ngay_cap}/g, '17/08/2026')
        .replace(/{ma_chung_chi}/g, 'CERT-2026-999');

    preparedHtml = preparedHtml.replace(/<script\b[^<]*(?:(?!<\/script>)<[^<]*)*<\/script>/gi, '');
    preparedHtml = preparedHtml.replace(/\bon[a-z]+\s*=\s*(['"])[^'"]*\1/gi, '');

    return preparedHtml;
}

function openCertTemplateModal() {
    const modal = document.getElementById('addCt');

    modal.style.display = 'flex';
    setTimeout(function () {
        modal.children[0].style.transform = 'scale(1)';
    }, 10);
}

function closeCertTemplateModal() {
    const modal = document.getElementById('addCt');

    modal.children[0].style.transform = 'scale(0.95)';
    setTimeout(function () {
        modal.style.display = 'none';
    }, 150);
}

function setCertTemplateDesignMode(mode) {
    const isUploadMode = mode === 'upload';
    const uploadMode = document.getElementById('certTemplateUploadMode');
    const htmlMode = document.getElementById('certTemplateHtmlMode');
    const uploadPanel = document.getElementById('certTemplateUploadPanel');
    const htmlPanel = document.getElementById('certTemplateHtmlPanel');
    const designMode = document.getElementById('certTemplateDesignMode');
    const htmlInput = document.getElementById('certTemplateHtml');

    designMode.value = isUploadMode ? 'upload' : 'html';
    uploadMode.classList.toggle('active', isUploadMode);
    htmlMode.classList.toggle('active', !isUploadMode);
    uploadPanel.classList.toggle('active', isUploadMode);
    htmlPanel.classList.toggle('active', !isUploadMode);
    htmlInput.required = !isUploadMode;

    if (isUploadMode) {
        if (htmlInput) htmlInput.classList.remove('is-invalid');
    } else {
        const fileInput = document.getElementById('certTemplateFile');
        if (fileInput) fileInput.classList.remove('is-invalid');
    }
}

function switchCertTemplateHtmlTab(tab) {
    const isEdit = tab === 'edit';
    const tabEdit = document.getElementById('certTemplateHtmlTabEdit');
    const tabPreview = document.getElementById('certTemplateHtmlTabPreview');
    const editorWrapper = document.getElementById('certTemplateHtmlEditorWrapper');
    const previewWrapper = document.getElementById('certTemplateHtmlPreviewWrapper');

    if (!tabEdit || !tabPreview || !editorWrapper || !previewWrapper) {
        return;
    }

    tabEdit.classList.toggle('active', isEdit);
    tabPreview.classList.toggle('active', !isEdit);
    editorWrapper.style.display = isEdit ? 'block' : 'none';
    previewWrapper.style.display = isEdit ? 'none' : 'block';

    if (!isEdit) {
        updateHtmlPreview();
    }
}

function clearSelectedTemplateFile(event) {
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    const fileInput = document.getElementById('certTemplateFile');
    if (fileInput) {
        fileInput.value = '';
    }
    clearFilePreview();
    
    renderCurrentTemplateFile(activeCertTemplate);
    if (activeCertTemplate && activeCertTemplate.template_file_path) {
        const isPdf = (activeCertTemplate.template_file_mime || '').indexOf('pdf') !== -1;
        if (isPdf) {
            showPdfPreview(activeCertTemplate.template_file_name || 'File phôi PDF');
        } else {
            showImagePreview(activeCertTemplate.template_file_path);
        }
    }
}

const DEFAULT_CERT_TEMPLATE_LAYERS = [
    {
        id: 'layer_u',
        code: '%u%',
        type: 'placeholder',
        label: 'Tên học viên (%u%)',
        text: '%u%',
        x: 240,
        y: 220,
        fontSize: 26,
        color: '#1e3a8a',
        fontWeight: 'bold',
        width: 320,
        align: 'center'
    },
    {
        id: 'layer_p',
        code: '%p%',
        type: 'placeholder',
        label: 'Tên chương trình (%p%)',
        text: '%p%',
        x: 365,
        y: 268,
        fontSize: 16,
        color: '#1e3a8a',
        fontWeight: 'bold',
        width: 100,
        align: 'center'
    },
    {
        id: 'layer_c',
        code: '%c%',
        type: 'placeholder',
        label: 'Mã chứng chỉ (%c%)',
        text: 'Số hiệu: %c%',
        x: 60,
        y: 490,
        fontSize: 13,
        color: '#64748b',
        fontWeight: 'normal',
        width: 240,
        align: 'left'
    },
    {
        id: 'layer_d',
        code: '%d%',
        type: 'placeholder',
        label: 'Ngày cấp (%d%)',
        text: 'Ngày cấp: %d%',
        x: 520,
        y: 490,
        fontSize: 13,
        color: '#64748b',
        fontWeight: 'normal',
        width: 220,
        align: 'right'
    }
];

let certTemplateLayers = [];
let selectedCertTemplateLayerId = null;
let isCertTemplatePreviewMode = false;
let isDraggingCertTemplateLayer = false;
let certTemplateDragStartX = 0;
let certTemplateDragStartY = 0;
let certTemplateLayerStartLeft = 0;
let certTemplateLayerStartTop = 0;
let isCertTemplateViewOnly = false;

function initCertTemplateEditor(bgUrl, existingJson, viewOnly = false) {
    const canvas = document.getElementById('certTemplateCanvas');
    if (!canvas) return;

    isCertTemplateViewOnly = viewOnly;
    isCertTemplatePreviewMode = viewOnly;
    selectedCertTemplateLayerId = null;

    if (existingJson) {
        try {
            const parsed = typeof existingJson === 'string' ? JSON.parse(existingJson) : existingJson;
            if (Array.isArray(parsed) && parsed.length > 0) {
                certTemplateLayers = parsed;
            } else {
                certTemplateLayers = JSON.parse(JSON.stringify(DEFAULT_CERT_TEMPLATE_LAYERS));
            }
        } catch (e) {
            certTemplateLayers = JSON.parse(JSON.stringify(DEFAULT_CERT_TEMPLATE_LAYERS));
        }
    } else {
        certTemplateLayers = JSON.parse(JSON.stringify(DEFAULT_CERT_TEMPLATE_LAYERS));
    }

    setCertTemplateCanvasBackground(bgUrl);
    renderCertTemplateCanvas();
    setupCertTemplateCanvasEvents();
}

function setCertTemplateCanvasBackground(bgUrl) {
    const canvas = document.getElementById('certTemplateCanvas');
    if (!canvas) return;

    if (bgUrl) {
        canvas.style.backgroundImage = 'url("' + bgUrl + '")';
        canvas.classList.remove('cert-default-frame');
    } else {
        canvas.style.backgroundImage = 'none';
        canvas.classList.add('cert-default-frame');
    }
}

function renderCertTemplateCanvas() {
    const canvas = document.getElementById('certTemplateCanvas');
    if (!canvas) return;

    canvas.innerHTML = '';

    certTemplateLayers.forEach(function(layer) {
        const el = document.createElement('div');
        el.id = layer.id;
        el.className = 'cert-layer' + (layer.id === selectedCertTemplateLayerId && !isCertTemplatePreviewMode && !isCertTemplateViewOnly ? ' selected' : '') + ((isCertTemplatePreviewMode || isCertTemplateViewOnly) ? ' preview-mode' : '');
        el.style.left = layer.x + 'px';
        el.style.top = layer.y + 'px';
        if (layer.width) el.style.minWidth = layer.width + 'px';
        if (layer.align) el.style.justifyContent = layer.align === 'center' ? 'center' : (layer.align === 'right' ? 'flex-end' : 'flex-start');

        if (!isCertTemplatePreviewMode && !isCertTemplateViewOnly) {
            const badge = document.createElement('span');
            badge.className = 'layer-badge';
            badge.textContent = layer.label || layer.code || (layer.type === 'text' ? 'Văn bản' : 'Hình ảnh');
            el.appendChild(badge);
        }

        if (layer.type === 'image') {
            const img = document.createElement('img');
            img.src = layer.src || '';
            img.style.width = (layer.width || 80) + 'px';
            img.style.height = 'auto';
            img.style.pointerEvents = 'none';
            img.style.display = 'block';
            img.style.borderRadius = '4px';
            el.appendChild(img);
        } else {
            const span = document.createElement('span');
            span.style.fontSize = (layer.fontSize || 14) + 'px';
            span.style.color = layer.color || '#1e293b';
            span.style.fontWeight = layer.fontWeight || 'normal';
            span.style.fontFamily = "'Times New Roman', 'Inter', serif";
            span.style.display = 'inline-block';
            span.style.width = '100%';
            span.style.textAlign = layer.align || 'left';

            let txt = layer.text || layer.code || 'Văn bản';
            txt = txt.replace(/%u%/g, 'NGUYỄN VĂN A')
                     .replace(/%p%/g, 'N3')
                     .replace(/%c%/g, 'VKU-2026-IT001')
                     .replace(/%d%/g, new Date().toLocaleDateString('vi-VN'));
            span.textContent = txt;
            el.appendChild(span);
        }

        if (layer.id === selectedCertTemplateLayerId && !isCertTemplatePreviewMode && !isCertTemplateViewOnly) {
            const handles = ['nw', 'ne', 'se', 'sw'];
            handles.forEach(function(pos) {
                const handle = document.createElement('div');
                handle.className = 'cert-resize-handle ' + pos;
                handle.title = layer.type === 'image' ? 'Kéo để phóng to / thu nhỏ ảnh' : 'Kéo để phóng to / thu nhỏ cỡ chữ';
                handle.addEventListener('pointerdown', function(ev) {
                    ev.stopPropagation();
                    startResizeCertTemplateLayer(ev, layer, pos);
                });
                el.appendChild(handle);
            });
        }

        el.addEventListener('pointerdown', function(e) {
            if (isCertTemplatePreviewMode || isCertTemplateViewOnly) return;
            e.stopPropagation();
            selectCertTemplateLayer(layer.id);
            startDragCertTemplateLayer(e, layer);
        });

        canvas.appendChild(el);
    });

    updateCertTemplateCoordinatesJson();
    updateCertTemplateInspectorUI();
}

function selectCertTemplateLayer(layerId) {
    if (isCertTemplateViewOnly) return;
    if (selectedCertTemplateLayerId === layerId) return;
    selectedCertTemplateLayerId = layerId;
    renderCertTemplateCanvas();
    updateCertTemplateInspectorUI();
}

function startResizeCertTemplateLayer(e, layer, pos) {
    if (isCertTemplateViewOnly || isCertTemplatePreviewMode) return;
    e.preventDefault();
    const startX = e.clientX;
    const canvas = document.getElementById('certTemplateCanvas');
    const canvasW = canvas ? canvas.offsetWidth : 800;

    if (layer.type === 'image') {
        const startWidth = layer.width || 80;
        const startLeft = layer.x;

        const onPointerMove = function(moveEvent) {
            const dx = moveEvent.clientX - startX;
            let newWidth = startWidth;
            let newX = startLeft;

            if (pos === 'se' || pos === 'ne') {
                newWidth = Math.round(startWidth + dx);
                newWidth = Math.max(30, Math.min(canvasW - startLeft, newWidth));
            } else if (pos === 'sw' || pos === 'nw') {
                newWidth = Math.round(startWidth - dx);
                newWidth = Math.max(30, Math.min(startLeft + startWidth - 30, newWidth));
                newX = startLeft + (startWidth - newWidth);
                layer.x = newX;
            }

            layer.width = newWidth;

            const layerEl = document.getElementById(layer.id);
            if (layerEl) {
                layerEl.style.minWidth = newWidth + 'px';
                if (pos === 'sw' || pos === 'nw') {
                    layerEl.style.left = newX + 'px';
                }
                const img = layerEl.querySelector('img');
                if (img) {
                    img.style.width = newWidth + 'px';
                }
            }

            const inspWidth = document.getElementById('certTemplateInspImgWidth');
            if (inspWidth) {
                inspWidth.value = newWidth;
            }
        };

        const onPointerUp = function() {
            window.removeEventListener('pointermove', onPointerMove);
            window.removeEventListener('pointerup', onPointerUp);
            updateCertTemplateCoordinatesJson();
        };

        window.addEventListener('pointermove', onPointerMove);
        window.addEventListener('pointerup', onPointerUp);
    } else {
        const startFontSize = layer.fontSize || 14;
        const startWidth = layer.width || 200;
        const startLeft = layer.x;

        const onPointerMove = function(moveEvent) {
            const dx = moveEvent.clientX - startX;
            let delta = (pos === 'se' || pos === 'ne') ? dx : -dx;
            let newFontSize = Math.round(startFontSize + (delta / 6));
            newFontSize = Math.max(10, Math.min(72, newFontSize));

            const scale = newFontSize / startFontSize;
            let newWidth = Math.round(startWidth * scale);
            newWidth = Math.max(40, Math.min(canvasW - 20, newWidth));

            layer.fontSize = newFontSize;
            layer.width = newWidth;

            if (pos === 'sw' || pos === 'nw') {
                const newX = startLeft + (startWidth - newWidth);
                layer.x = Math.max(0, newX);
            }

            const layerEl = document.getElementById(layer.id);
            if (layerEl) {
                layerEl.style.minWidth = newWidth + 'px';
                if (pos === 'sw' || pos === 'nw') {
                    layerEl.style.left = layer.x + 'px';
                }
                const span = layerEl.querySelector('span:not(.layer-badge)');
                if (span) {
                    span.style.fontSize = newFontSize + 'px';
                }
            }

            const inspFontSize = document.getElementById('certTemplateInspFontSize');
            if (inspFontSize) {
                inspFontSize.value = newFontSize;
            }
        };

        const onPointerUp = function() {
            window.removeEventListener('pointermove', onPointerMove);
            window.removeEventListener('pointerup', onPointerUp);
            updateCertTemplateCoordinatesJson();
        };

        window.addEventListener('pointermove', onPointerMove);
        window.addEventListener('pointerup', onPointerUp);
    }
}

function startDragCertTemplateLayer(e, layer) {
    if (isCertTemplateViewOnly || isCertTemplatePreviewMode) return;
    isDraggingCertTemplateLayer = true;
    certTemplateDragStartX = e.clientX;
    certTemplateDragStartY = e.clientY;
    certTemplateLayerStartLeft = layer.x;
    certTemplateLayerStartTop = layer.y;

    const onPointerMove = function(moveEvent) {
        if (!isDraggingCertTemplateLayer) return;

        const dx = moveEvent.clientX - certTemplateDragStartX;
        const dy = moveEvent.clientY - certTemplateDragStartY;
        const canvas = document.getElementById('certTemplateCanvas');
        const canvasW = canvas.offsetWidth;
        const canvasH = canvas.offsetHeight;

        let newX = Math.round(certTemplateLayerStartLeft + dx);
        let newY = Math.round(certTemplateLayerStartTop + dy);

        newX = Math.max(0, Math.min(canvasW - 40, newX));
        newY = Math.max(0, Math.min(canvasH - 30, newY));

        layer.x = newX;
        layer.y = newY;

        const layerEl = document.getElementById(layer.id);
        if (layerEl) {
            layerEl.style.left = newX + 'px';
            layerEl.style.top = newY + 'px';
        }
    };

    const onPointerUp = function() {
        isDraggingCertTemplateLayer = false;
        window.removeEventListener('pointermove', onPointerMove);
        window.removeEventListener('pointerup', onPointerUp);
        updateCertTemplateCoordinatesJson();
    };

    window.addEventListener('pointermove', onPointerMove);
    window.addEventListener('pointerup', onPointerUp);
}

function setupCertTemplateCanvasEvents() {
    const canvas = document.getElementById('certTemplateCanvas');
    if (!canvas) return;

    canvas.addEventListener('pointerdown', function(e) {
        if (e.target === canvas) {
            selectCertTemplateLayer(null);
        }
    });

    canvas.addEventListener('click', function(e) {
        if (isCertTemplatePreviewMode || isCertTemplateViewOnly) {
            openCertTemplatePreviewLightbox();
        }
    });
}

function updateCertTemplateCoordinatesJson() {
    const input = document.getElementById('certTemplateCoordinatesJson');
    if (input) {
        input.value = JSON.stringify(certTemplateLayers);
    }
}

function updateCertTemplateInspectorUI() {
    const inspector = document.getElementById('certTemplateInspector');
    if (!inspector) return;

    if (!selectedCertTemplateLayerId || isCertTemplatePreviewMode || isCertTemplateViewOnly) {
        inspector.classList.remove('active');
        return;
    }

    const layer = certTemplateLayers.find(function(l) { return l.id === selectedCertTemplateLayerId; });
    if (!layer) {
        inspector.classList.remove('active');
        return;
    }

    inspector.classList.add('active');
    document.getElementById('certTemplateInspLayerTitle').textContent = layer.label ? ('Phần tử: ' + layer.label) : 'Phần tử:';

    const textControls = document.getElementById('certTemplateInspTextControls');
    const imgControls = document.getElementById('certTemplateInspImgControls');
    const deleteBtn = document.getElementById('certTemplateInspDeleteBtn');

    const isCore = ['layer_u', 'layer_c', 'layer_d'].includes(layer.id);
    deleteBtn.style.display = isCore ? 'none' : 'inline-flex';

    if (layer.type === 'image') {
        textControls.style.display = 'none';
        imgControls.style.display = 'inline-flex';
        document.getElementById('certTemplateInspImgWidth').value = layer.width || 80;
    } else {
        textControls.style.display = 'inline-flex';
        imgControls.style.display = 'none';
        document.getElementById('certTemplateInspTextContent').value = layer.text || '';
        document.getElementById('certTemplateInspFontSize').value = layer.fontSize || 14;
        document.getElementById('certTemplateInspColor').value = layer.color || '#1e293b';
        const boldBtn = document.getElementById('certTemplateInspBoldBtn');
        if (boldBtn) {
            boldBtn.style.background = layer.fontWeight === 'bold' ? '#2563eb' : '#ffffff';
            boldBtn.style.color = layer.fontWeight === 'bold' ? '#ffffff' : '#334155';
        }
    }
}

function updateCertTemplateLayerProp(prop, value) {
    if (!selectedCertTemplateLayerId) return;
    const layer = certTemplateLayers.find(function(l) { return l.id === selectedCertTemplateLayerId; });
    if (!layer) return;

    layer[prop] = value;
    renderCertTemplateCanvas();
}

function toggleCertTemplateLayerBold() {
    if (!selectedCertTemplateLayerId) return;
    const layer = certTemplateLayers.find(function(l) { return l.id === selectedCertTemplateLayerId; });
    if (!layer) return;

    layer.fontWeight = layer.fontWeight === 'bold' ? 'normal' : 'bold';
    renderCertTemplateCanvas();
}

function deleteCertTemplateSelectedLayer() {
    if (!selectedCertTemplateLayerId) return;
    certTemplateLayers = certTemplateLayers.filter(function(l) { return l.id !== selectedCertTemplateLayerId; });
    selectedCertTemplateLayerId = null;
    renderCertTemplateCanvas();
}

function addCertTemplateTextLayer() {
    const id = 'txt_' + Date.now();
    const newLayer = {
        id: id,
        type: 'text',
        label: 'Văn bản tùy chỉnh',
        text: 'Nội dung văn bản mới',
        x: 280,
        y: 300,
        fontSize: 16,
        color: '#1e293b',
        fontWeight: 'normal',
        width: 240,
        align: 'center'
    };
    certTemplateLayers.push(newLayer);
    selectedCertTemplateLayerId = id;
    renderCertTemplateCanvas();
}

function addCertTemplatePlaceholder(code) {
    const id = 'layer_' + code.replace(/%/g, '') + '_' + Date.now();
    let label = 'Trường động';
    let defaultText = code;
    let defWidth = 140;
    let defFontSize = 18;
    let defColor = '#1e3a8a';
    let defWeight = 'bold';
    let defY = 280;

    if (code === '%u%') {
        label = 'Tên học viên (%u%)';
        defaultText = '%u%';
        defWidth = 320;
        defFontSize = 26;
        defY = 220;
    } else if (code === '%p%') {
        label = 'Tên khóa học (%p%)';
        defaultText = '%p%';
        defWidth = 120;
        defFontSize = 18;
        defY = 272;
    } else if (code === '%c%') {
        label = 'Mã chứng chỉ (%c%)';
        defaultText = 'Số hiệu: %c%';
        defWidth = 240;
        defFontSize = 13;
        defColor = '#64748b';
        defWeight = 'normal';
        defY = 490;
    } else if (code === '%d%') {
        label = 'Ngày cấp (%d%)';
        defaultText = 'Ngày cấp: %d%';
        defWidth = 220;
        defFontSize = 13;
        defColor = '#64748b';
        defWeight = 'normal';
        defY = 490;
    }

    const newLayer = {
        id: id,
        code: code,
        type: 'placeholder',
        label: label,
        text: defaultText,
        x: 280,
        y: defY,
        fontSize: defFontSize,
        color: defColor,
        fontWeight: defWeight,
        width: defWidth,
        align: 'center'
    };
    certTemplateLayers.push(newLayer);
    selectedCertTemplateLayerId = id;
    renderCertTemplateCanvas();
}

function handleCertTemplateLayerImageUpload(input) {
    if (!input.files || !input.files[0]) return;
    const file = input.files[0];
    const reader = new FileReader();
    reader.onload = function(e) {
        const id = 'img_' + Date.now();
        const newLayer = {
            id: id,
            type: 'image',
            label: 'Hình ảnh: ' + (file.name || 'Image'),
            src: e.target.result,
            x: 350,
            y: 350,
            width: 100
        };
        certTemplateLayers.push(newLayer);
        selectedCertTemplateLayerId = id;
        renderCertTemplateCanvas();
    };
    reader.readAsDataURL(file);
    input.value = '';
}

function toggleCertTemplatePreview() {
    isCertTemplatePreviewMode = !isCertTemplatePreviewMode;
    const btn = document.getElementById('btnToggleCertTemplatePreview');
    const label = document.getElementById('certTemplatePreviewBtnLabel');
    const canvas = document.getElementById('certTemplateCanvas');

    if (isCertTemplatePreviewMode) {
        btn.classList.add('active');
        if (label) label.textContent = 'Chỉnh sửa';
        btn.querySelector('i').className = 'fa fa-pencil text-white';
        if (canvas) {
            canvas.style.cursor = 'zoom-in';
            canvas.title = 'Nhấp vào để phóng to xem toàn màn hình';
        }
    } else {
        btn.classList.remove('active');
        if (label) label.textContent = 'Xem trước';
        btn.querySelector('i').className = 'fa fa-eye text-info';
        if (canvas) {
            canvas.style.cursor = 'default';
            canvas.title = 'Nhấp đôi hoặc bấm Phóng to để xem toàn màn hình';
        }
    }

    renderCertTemplateCanvas();
}

function resetCertTemplateLayers() {
    if (!confirm('Bạn có chắc chắn muốn đặt lại vị trí các phần tử về mặc định không?')) return;
    certTemplateLayers = JSON.parse(JSON.stringify(DEFAULT_CERT_TEMPLATE_LAYERS));
    selectedCertTemplateLayerId = null;
    renderCertTemplateCanvas();
}

function showImagePreview(url, coordsJson = null, isViewOnly = false) {
    const pdfContainer = document.getElementById('certTemplatePdfPreviewContainer');
    const canvasWrapper = document.getElementById('certTemplateCanvasWrapper');
    const toolbar = document.getElementById('certTemplateToolbar');
    const inspector = document.getElementById('certTemplateInspector');

    if (pdfContainer) pdfContainer.style.display = 'none';
    if (canvasWrapper) canvasWrapper.style.display = 'block';

    if (toolbar) toolbar.style.display = isViewOnly ? 'none' : 'flex';
    if (inspector && isViewOnly) inspector.classList.remove('active');

    initCertTemplateEditor(url, coordsJson, isViewOnly);
}

function showPdfPreview(name) {
    const pdfContainer = document.getElementById('certTemplatePdfPreviewContainer');
    const canvasWrapper = document.getElementById('certTemplateCanvasWrapper');
    const pdfName = document.getElementById('certTemplatePdfPreviewName');

    if (canvasWrapper) canvasWrapper.style.display = 'none';
    if (pdfContainer) pdfContainer.style.display = 'block';
    if (pdfName) pdfName.innerText = name;
}

function clearFilePreview() {
    const pdfContainer = document.getElementById('certTemplatePdfPreviewContainer');
    const canvasWrapper = document.getElementById('certTemplateCanvasWrapper');
    const pdfName = document.getElementById('certTemplatePdfPreviewName');
    const coordsInput = document.getElementById('certTemplateCoordinatesJson');

    if (pdfContainer) pdfContainer.style.display = 'none';
    if (canvasWrapper) canvasWrapper.style.display = 'none';
    if (pdfName) pdfName.innerText = '';
    if (coordsInput) coordsInput.value = '';
    setCertTemplateCanvasBackground('');
}

function updateHtmlPreview() {
    const htmlTextarea = document.getElementById('certTemplateHtml');
    const iframe = document.getElementById('certTemplateHtmlPreviewIframe');
    const container = document.getElementById('certTemplateHtmlPreviewContainer');
    const stage = document.getElementById('certTemplateHtmlPreviewStage');

    if (!htmlTextarea || !iframe || !container || !stage) {
        return;
    }

    const html = preparePreviewHtml(htmlTextarea.value || '');

    const doc = iframe.contentDocument || iframe.contentWindow.document;
    doc.open();
    doc.write(html);
    doc.close();

    const orientation = document.getElementById('certTemplateOrientation').value || 'landscape';
    const logicalWidth = orientation === 'landscape' ? 1123 : 794;
    const logicalHeight = orientation === 'landscape' ? 794 : 1123;

    iframe.style.width = logicalWidth + 'px';
    iframe.style.height = logicalHeight + 'px';

    const stageWidth = stage.clientWidth;
    const scale = stageWidth / logicalWidth;

    iframe.style.transform = `scale(${scale})`;
    iframe.style.transformOrigin = 'top left';
    stage.style.height = (logicalHeight * scale) + 'px';
}

function syncCertTemplateSelects() {
    if (window.CenterFormSelect) {
        const elOrient = document.getElementById('certTemplateOrientation');
        const elPaper = document.getElementById('certTemplatePaperSize');
        if (elOrient) window.CenterFormSelect.sync(elOrient);
        if (elPaper) window.CenterFormSelect.sync(elPaper);
    }
}

function handleCertFileSelected(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const isPdf = file.type === 'application/pdf' || file.name.toLowerCase().endsWith('.pdf');
        if (isPdf) {
            showPdfPreview(file.name);
        } else {
            const reader = new FileReader();
            reader.onload = function(e) {
                showImagePreview(e.target.result, activeCertTemplate?.coordinates_json || null, false);
            };
            reader.readAsDataURL(file);
        }
        const textEl = document.getElementById('certTemplateDropzoneText');
        if (textEl) {
            textEl.textContent = 'Đã chọn: ' + file.name;
        }
    }
}

function openCreateCertTemplateModal() {
    const form = document.getElementById('certTemplateForm');
    const removeFile = document.getElementById('certTemplateRemoveFile');

    form.reset();
    form.action = certTemplateStoreUrl;
    activeCertTemplate = null;
    removeFile.value = '0';
    
    const fields = form.querySelectorAll('.ct-form-control');
    fields.forEach(f => f.classList.remove('is-invalid'));

    document.getElementById('certTemplateModalTitle').innerHTML = '<span class="ct-modal-header-icon-badge"><i class="fa fa-file-code-o"></i></span><span>Thêm phôi chứng chỉ mới</span>';
    document.getElementById('certTemplateCurrentFile').style.display = 'none';
    document.getElementById('certTemplateCurrentFile').innerHTML = '';
    
    const submitBtn = document.getElementById('certTemplateSubmit');
    submitBtn.style.display = 'block';
    submitBtn.innerHTML = '<i class="fa fa-plus"></i> Tạo phôi ngay';
    
    document.getElementById('certTemplateHtml').value = '';
    document.getElementById('certTemplateDescription').value = '';

    document.getElementById('certTemplateVisibility').value = 'private';
    document.getElementById('certTemplateOrientation').value = 'landscape';
    document.getElementById('certTemplatePaperSize').value = 'A4';
    syncCertTemplateSelects();

    document.getElementById('certTemplateStatusGroup').style.display = 'none';

    document.getElementById('certTemplateName').disabled = false;
    document.getElementById('certTemplateDescription').disabled = false;
    document.getElementById('certTemplateVisibility').disabled = false;
    document.getElementById('certTemplateOrientation').disabled = false;
    document.getElementById('certTemplatePaperSize').disabled = false;
    document.getElementById('certTemplateFile').disabled = false;
    document.getElementById('certTemplateHtml').disabled = false;

    document.getElementById('certTemplateUploadMode').style.pointerEvents = 'auto';
    document.getElementById('certTemplateHtmlMode').style.pointerEvents = 'auto';

    const textEl = document.getElementById('certTemplateDropzoneText');
    if (textEl) textEl.textContent = 'Nhấn vào đây hoặc kéo thả file phôi chứng chỉ';

    certTemplateLayers = JSON.parse(JSON.stringify(DEFAULT_CERT_TEMPLATE_LAYERS));
    updateCertTemplateCoordinatesJson();

    setCertTemplateDesignMode('upload');
    switchCertTemplateHtmlTab('edit');
    clearFilePreview();
    updateHtmlPreview();
    openCertTemplateModal();
}

function openEditCertTemplateModal(id) {
    const template = certTemplates[id];
    if (!template) return;

    const form = document.getElementById('certTemplateForm');
    const removeFile = document.getElementById('certTemplateRemoveFile');

    form.reset();
    form.action = certTemplateUpdateUrl.replace('__ID__', id);
    activeCertTemplate = template;
    removeFile.value = '0';
    
    const fields = form.querySelectorAll('.ct-form-control');
    fields.forEach(f => f.classList.remove('is-invalid'));

    document.getElementById('certTemplateModalTitle').innerHTML = '<span class="ct-modal-header-icon-badge"><i class="fa fa-pencil"></i></span><span>Chỉnh sửa phôi chứng chỉ</span>';
    document.getElementById('certTemplateName').value = template.ten || '';
    document.getElementById('certTemplateDescription').value = template.description || '';

    const visibilityVal = template.visibility || 'private';
    document.getElementById('certTemplateVisibility').value = visibilityVal;

    document.getElementById('certTemplateStatusGroup').style.display = 'none';

    document.getElementById('certTemplateOrientation').value = template.orientation || 'landscape';
    document.getElementById('certTemplatePaperSize').value = template.paper_size || 'A4';
    syncCertTemplateSelects();

    document.getElementById('certTemplateHtml').value = template.html_content || '';
    
    const submitBtn = document.getElementById('certTemplateSubmit');
    submitBtn.style.display = 'block';
    submitBtn.innerHTML = '<i class="fa fa-save"></i> Lưu thay đổi';

    document.getElementById('certTemplateName').disabled = false;
    document.getElementById('certTemplateDescription').disabled = false;
    document.getElementById('certTemplateVisibility').disabled = false;
    document.getElementById('certTemplateOrientation').disabled = false;
    document.getElementById('certTemplatePaperSize').disabled = false;
    document.getElementById('certTemplateFile').disabled = false;
    document.getElementById('certTemplateHtml').disabled = false;

    document.getElementById('certTemplateUploadMode').style.pointerEvents = 'auto';
    document.getElementById('certTemplateHtmlMode').style.pointerEvents = 'auto';

    renderCurrentTemplateFile(template);
    const removeBtn = document.getElementById('certTemplateRemoveFileButton');
    if (removeBtn) {
        removeBtn.style.display = 'inline-flex';
    }

    const textEl = document.getElementById('certTemplateDropzoneText');
    if (textEl) textEl.textContent = 'Nhấn vào đây hoặc kéo thả file phôi mới để thay thế';

    const isUploadMode = !!template.template_file_path;
    setCertTemplateDesignMode(isUploadMode ? 'upload' : 'html');
    switchCertTemplateHtmlTab('edit');

    if (isUploadMode) {
        const isPdf = (template.template_file_mime || '').indexOf('pdf') !== -1;
        if (isPdf) {
            showPdfPreview(template.template_file_name || 'File phôi PDF');
        } else {
            showImagePreview(template.template_file_path, template.coordinates_json, false);
        }
    } else {
        clearFilePreview();
    }

    updateHtmlPreview();
    openCertTemplateModal();
}

function openViewCertTemplateModal(id) {
    const template = certTemplates[id];

    if (!template) {
        return;
    }

    const form = document.getElementById('certTemplateForm');
    const removeFile = document.getElementById('certTemplateRemoveFile');

    form.reset();
    form.action = '';
    activeCertTemplate = template;
    removeFile.value = '0';
    
    const fields = form.querySelectorAll('.ct-form-control');
    fields.forEach(f => f.classList.remove('is-invalid'));

    document.getElementById('certTemplateModalTitle').innerHTML = '<span class="ct-modal-header-icon-badge"><i class="fa fa-eye"></i></span><span>Chi tiết phôi chứng chỉ</span>';
    document.getElementById('certTemplateName').value = template.ten || '';
    document.getElementById('certTemplateDescription').value = template.description || '';

    const visibilityVal = template.visibility || 'private';
    document.getElementById('certTemplateVisibility').value = visibilityVal;

    document.getElementById('certTemplateStatusGroup').style.display = 'flex';
    const badgeContainer = document.getElementById('certTemplateStatusBadge');
    const actionsContainer = document.getElementById('certTemplateStatusActions');
    
    let badgeHtml = '';
    let actionsHtml = '';
    
    if (visibilityVal === 'public') {
        badgeHtml = '<span style="font-size:12px; background:#fef2f2; color:var(--primary-color,#1E3A8A); padding:4px 10px; border-radius:9999px; font-weight:700; border:1px solid #fecaca;"><i class="fa fa-check-circle"></i> Đang sử dụng</span>';
        actionsHtml = `<button type="button" onclick="updateCertTemplateStatus(${template.id}, 'archived')" style="background:#ef4444; color:#fff; border:none; padding:6px 12px; border-radius:8px; font-weight:700; cursor:pointer; font-size:12px; display:inline-flex; align-items:center; gap:4px;"><i class="fa fa-minus-circle"></i> Ngừng sử dụng</button>`;
    } else if (visibilityVal === 'archived') {
        badgeHtml = '<span style="font-size:12px; background:#fffbeb; color:#d97706; padding:4px 10px; border-radius:9999px; font-weight:700; border:1px solid #fde68a;"><i class="fa fa-archive"></i> Ngừng sử dụng</span>';
        actionsHtml = `<button type="button" onclick="updateCertTemplateStatus(${template.id}, 'public')" style="background:var(--primary-color,#1E3A8A); color:#fff; border:none; padding:6px 12px; border-radius:8px; font-weight:700; cursor:pointer; font-size:12px; display:inline-flex; align-items:center; gap:4px;"><i class="fa fa-refresh"></i> Kích hoạt lại</button>`;
    } else {
        badgeHtml = '<span style="font-size:12px; background:#f1f5f9; color:#475569; padding:4px 10px; border-radius:9999px; font-weight:700; border:1px solid #cbd5e1;"><i class="fa fa-lock"></i> Bản nháp</span>';
        actionsHtml = `<button type="button" onclick="updateCertTemplateStatus(${template.id}, 'public')" style="background:var(--primary-color,#1E3A8A); color:#fff; border:none; padding:6px 12px; border-radius:8px; font-weight:700; cursor:pointer; font-size:12px; display:inline-flex; align-items:center; gap:4px;"><i class="fa fa-play-circle"></i> Kích hoạt sử dụng</button>`;
    }
    
    badgeContainer.innerHTML = badgeHtml;
    actionsContainer.innerHTML = actionsHtml;
    
    document.getElementById('certTemplateOrientation').value = template.orientation || 'landscape';
    document.getElementById('certTemplatePaperSize').value = template.paper_size || 'A4';
    syncCertTemplateSelects();

    document.getElementById('certTemplateHtml').value = template.html_content || '';
    document.getElementById('certTemplateSubmit').style.display = 'none';
    document.getElementById('certTemplateName').disabled = true;
    document.getElementById('certTemplateDescription').disabled = true;
    document.getElementById('certTemplateVisibility').disabled = true;
    document.getElementById('certTemplateOrientation').disabled = true;
    document.getElementById('certTemplatePaperSize').disabled = true;
    document.getElementById('certTemplateFile').disabled = true;
    document.getElementById('certTemplateHtml').disabled = true;
    document.getElementById('certTemplateUploadMode').style.pointerEvents = 'none';
    document.getElementById('certTemplateHtmlMode').style.pointerEvents = 'none';

    renderCurrentTemplateFile(template);
    const removeBtn = document.getElementById('certTemplateRemoveFileButton');
    if (removeBtn) {
        removeBtn.style.display = 'none';
    }

    setCertTemplateDesignMode(template.template_file_path ? 'upload' : 'html');
    switchCertTemplateHtmlTab('edit');

    if (template.template_file_path) {
        const isPdf = (template.template_file_mime || '').indexOf('pdf') !== -1;
        if (isPdf) {
            showPdfPreview(template.template_file_name || 'File phôi PDF');
        } else {
            showImagePreview(template.template_file_path, template.coordinates_json, true);
        }
    } else {
        clearFilePreview();
    }
    
    updateHtmlPreview();
    openCertTemplateModal();
}

let pendingStatusChange = null;

function setCertTemplateModalIcon(iconElement, type) {
    let iconClass = 'center-confirm-icon';
    let iconHtml = '<i class="fa fa-info-circle" aria-hidden="true"></i>';

    if (type === 'success') {
        iconClass = 'center-confirm-icon success';
        iconHtml = '<i class="fa fa-check-circle" aria-hidden="true"></i>';
    } else if (type === 'danger') {
        iconClass = 'center-confirm-icon danger';
        iconHtml = '<i class="fa fa-ban" aria-hidden="true"></i>';
    }

    iconElement.className = iconClass;
    iconElement.innerHTML = iconHtml;
}

function setConfirmSubmitTone(button, type) {
    button.classList.remove('success', 'danger');

    if (type === 'success') {
        button.classList.add('success');
    } else if (type === 'danger') {
        button.classList.add('danger');
    }
}

function showCertTemplateNoticeModal(type, title, message, buttonText = 'Đã hiểu') {
    const modal = document.getElementById('certTemplateNoticeModal');
    const icon = document.getElementById('ctNoticeIcon');
    const titleElement = document.getElementById('ctNoticeTitle');
    const contentElement = document.getElementById('ctNoticeContent');
    const closeButton = document.getElementById('btnCtNoticeClose');

    if (!modal || !icon || !titleElement || !contentElement || !closeButton) {
        return;
    }

    setCertTemplateModalIcon(icon, type);
    setConfirmSubmitTone(closeButton, type);
    titleElement.textContent = title || 'Thông báo';
    contentElement.textContent = message || '';
    closeButton.textContent = buttonText;
    modal.classList.add('is-visible');
    modal.setAttribute('aria-hidden', 'false');
}

function closeCertTemplateNoticeModal() {
    const modal = document.getElementById('certTemplateNoticeModal');

    if (!modal) {
        return;
    }

    modal.classList.remove('is-visible');
    modal.setAttribute('aria-hidden', 'true');
}

function updateCertTemplateStatus(id, newStatus) {
    let confirmMsg = 'Bạn chắc chắn muốn thay đổi trạng thái của phôi chứng chỉ này?';
    let confirmTitle = 'Xác nhận thay đổi';
    let modalType = 'info';
    let buttonText = 'Đồng ý';
    
    if (newStatus === 'public') {
        confirmTitle = 'Kích hoạt phôi chứng chỉ';
        confirmMsg = 'Bạn chắc chắn muốn kích hoạt sử dụng phôi chứng chỉ này?';
        modalType = 'success';
        buttonText = 'Kích hoạt';
    } else if (newStatus === 'archived') {
        confirmTitle = 'Xác nhận ngừng sử dụng';
        confirmMsg = 'Bạn chắc chắn muốn ngừng sử dụng phôi chứng chỉ này?';
        modalType = 'danger';
        buttonText = 'Ngừng sử dụng';
    }
    
    setCertTemplateModalIcon(document.getElementById('ctConfirmIcon'), modalType);
    setConfirmSubmitTone(document.getElementById('btnCtConfirmSubmit'), modalType);
    document.getElementById('ctConfirmTitle').textContent = confirmTitle;
    document.getElementById('ctConfirmContent').textContent = confirmMsg;
    document.getElementById('btnCtConfirmSubmit').textContent = buttonText;
    
    pendingStatusChange = { id: id, status: newStatus };
    document.getElementById('certTemplateConfirmModal').classList.add('is-visible');
    document.getElementById('certTemplateConfirmModal').setAttribute('aria-hidden', 'false');
}

document.addEventListener('DOMContentLoaded', function() {
    const confirmModal = document.getElementById('certTemplateConfirmModal');
    if (confirmModal) {
        document.getElementById('btnCtConfirmCancel').addEventListener('click', function() {
            pendingStatusChange = null;
            confirmModal.classList.remove('is-visible');
            confirmModal.setAttribute('aria-hidden', 'true');
        });
        
        document.getElementById('btnCtConfirmSubmit').addEventListener('click', function() {
            if (pendingStatusChange) {
                const form = document.getElementById('certTemplateStatusForm');
                form.action = @json(route('ad.center.cert_template.status', ['id' => '__ID__'])).replace('__ID__', pendingStatusChange.id);
                document.getElementById('certTemplateNewStatus').value = pendingStatusChange.status;
                form.submit();
            }
            pendingStatusChange = null;
            confirmModal.classList.remove('is-visible');
            confirmModal.setAttribute('aria-hidden', 'true');
        });
        
        confirmModal.addEventListener('click', function(e) {
            if (e.target === confirmModal) {
                pendingStatusChange = null;
                confirmModal.classList.remove('is-visible');
                confirmModal.setAttribute('aria-hidden', 'true');
            }
        });
    }

    const noticeModal = document.getElementById('certTemplateNoticeModal');
    if (noticeModal) {
        document.getElementById('btnCtNoticeClose').addEventListener('click', closeCertTemplateNoticeModal);
        noticeModal.addEventListener('click', function(e) {
            if (e.target === noticeModal) {
                closeCertTemplateNoticeModal();
            }
        });
    }

    if (certTemplateFlash.message) {
        showCertTemplateNoticeModal(certTemplateFlash.type, certTemplateFlash.title, certTemplateFlash.message);
    }
});

function escapeCertTemplateHtml(value) {
    return String(value)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function toggleTemplateFileRemoval() {
    const removeFile = document.getElementById('certTemplateRemoveFile');
    const button = document.getElementById('certTemplateRemoveFileButton');

    if (!removeFile || !button) {
        return;
    }

    const isActive = removeFile.value === '1';
    removeFile.value = isActive ? '0' : '1';
    renderCurrentTemplateFile(activeCertTemplate, { markedForRemoval: !isActive });

    if (!isActive) {
        clearFilePreview();
    } else {
        if (activeCertTemplate && activeCertTemplate.template_file_path) {
            const isPdf = (activeCertTemplate.template_file_mime || '').indexOf('pdf') !== -1;
            if (isPdf) {
                showPdfPreview(activeCertTemplate.template_file_name || 'File phôi PDF');
            } else {
                showImagePreview(activeCertTemplate.template_file_path);
            }
        }
    }
}

function undoTemplateFileRemoval() {
    const removeFile = document.getElementById('certTemplateRemoveFile');

    if (!removeFile) {
        return;
    }

    removeFile.value = '0';
    renderCurrentTemplateFile(activeCertTemplate);

    if (activeCertTemplate && activeCertTemplate.template_file_path) {
        const isPdf = (activeCertTemplate.template_file_mime || '').indexOf('pdf') !== -1;
        if (isPdf) {
            showPdfPreview(activeCertTemplate.template_file_name || 'File phôi PDF');
        } else {
            showImagePreview(activeCertTemplate.template_file_path);
        }
    }
}

document.getElementById('certTemplateFile').addEventListener('change', function () {
    const file = this.files && this.files[0];
    const removeFile = document.getElementById('certTemplateRemoveFile');

    if (!file) {
        renderCurrentTemplateFile(activeCertTemplate);
        clearFilePreview();
        return;
    }

    const allowedExtensions = ['pdf', 'png', 'jpg', 'jpeg'];
    const extension = file.name.split('.').pop().toLowerCase();
    const maxBytes = 10 * 1024 * 1024;

    if (!allowedExtensions.includes(extension) || file.size > maxBytes) {
        this.value = '';
        renderCurrentTemplateFile(activeCertTemplate);
        showCertTemplateNoticeModal(
            'danger',
            'File phôi không hợp lệ',
            'File phôi chỉ chấp nhận PDF, PNG, JPG/JPEG và dung lượng tối đa 10MB.'
        );
        clearFilePreview();
        return;
    }

    this.classList.remove('is-invalid');

    removeFile.value = '0';
    renderCurrentTemplateFile(activeCertTemplate, { replacementFile: file });

    const isPdf = extension === 'pdf';
    if (isPdf) {
        showPdfPreview(file.name);
    } else {
        const objectUrl = URL.createObjectURL(file);
        showImagePreview(objectUrl);
    }
});

document.getElementById('certTemplateName').addEventListener('input', function () {
    const feedback = document.getElementById('certTemplateNameFeedback');
    const nameValue = this.value.trim();

    if (nameValue.length > 100) {
        this.classList.add('is-invalid');
        if (feedback) {
            feedback.innerHTML = '<i class="fa fa-info-circle"></i> Tên phôi chứng chỉ không được vượt quá 100 ký tự.';
        }
        return;
    }

    this.classList.remove('is-invalid');

    if (feedback) {
        feedback.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng nhập tên phôi chứng chỉ.';
    }
});

document.getElementById('certTemplateHtml').addEventListener('input', function () {
    this.classList.remove('is-invalid');
    updateHtmlPreview();
});

document.getElementById('certTemplateOrientation').addEventListener('change', function () {
    updateHtmlPreview();
});

document.getElementById('certTemplateForm').addEventListener('submit', function (event) {
    let isValid = true;
    
    const fields = this.querySelectorAll('.ct-form-control');
    fields.forEach(f => f.classList.remove('is-invalid'));
    
    const nameInput = document.getElementById('certTemplateName');
    const nameFeedback = document.getElementById('certTemplateNameFeedback');
    const nameValue = nameInput ? nameInput.value.trim() : '';

    if (!nameInput || !nameValue) {
        if (nameInput) {
            nameInput.classList.add('is-invalid');
        }
        if (nameFeedback) {
            nameFeedback.innerHTML = '<i class="fa fa-info-circle"></i> Vui lòng nhập tên phôi chứng chỉ.';
        }
        isValid = false;
    } else if (nameValue.length > 100) {
        nameInput.classList.add('is-invalid');
        if (nameFeedback) {
            nameFeedback.innerHTML = '<i class="fa fa-info-circle"></i> Tên phôi chứng chỉ không được vượt quá 100 ký tự.';
        }
        isValid = false;
    }
    
    const designMode = document.getElementById('certTemplateDesignMode').value;
    if (designMode === 'upload') {
        const fileInput = document.getElementById('certTemplateFile');
        const removeFile = document.getElementById('certTemplateRemoveFile').value;
        
        if ((!activeCertTemplate && !fileInput.files.length) || (activeCertTemplate && removeFile === '1' && !fileInput.files.length)) {
            if (fileInput) fileInput.classList.add('is-invalid');
            isValid = false;
        }
    } else {
        const htmlInput = document.getElementById('certTemplateHtml');
        if (!htmlInput || !htmlInput.value.trim()) {
            if (htmlInput) htmlInput.classList.add('is-invalid');
            isValid = false;
        }
    }
    
    if (!isValid) {
        event.preventDefault();
        event.stopPropagation();
        
        const firstInvalid = this.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.focus();
        }
    }
});

function openCertTemplatePreviewLightbox() {
    const designMode = document.getElementById('certTemplateDesignMode').value;
    const lightbox = document.getElementById('certTemplatePreviewLightbox');
    const lightboxImg = document.getElementById('certTemplatePreviewLightboxImg');
    const lightboxIframe = document.getElementById('certTemplatePreviewLightboxIframe');
    const lightboxCanvasStage = document.getElementById('certTemplatePreviewLightboxCanvasStage');
    const lightboxContent = document.getElementById('certTemplatePreviewLightboxContent');

    if (!lightbox) return;

    if (designMode === 'upload') {
        const canvas = document.getElementById('certTemplateCanvas');
        if (canvas) {
            if (lightboxIframe) lightboxIframe.style.display = 'none';
            if (lightboxImg) lightboxImg.style.display = 'none';

            if (lightboxCanvasStage) {
                lightboxCanvasStage.innerHTML = '';
                lightboxCanvasStage.style.display = 'flex';

                const clonedCanvas = canvas.cloneNode(true);
                clonedCanvas.id = 'certTemplateCanvasLightboxClone';
                clonedCanvas.style.margin = 'auto';
                clonedCanvas.style.boxShadow = '0 25px 60px rgba(0,0,0,0.45)';
                clonedCanvas.style.transformOrigin = 'center center';
                clonedCanvas.style.cursor = 'default';

                clonedCanvas.querySelectorAll('.cert-resize-handle').forEach(function(el) { el.remove(); });
                clonedCanvas.querySelectorAll('.layer-badge').forEach(function(el) { el.remove(); });
                clonedCanvas.querySelectorAll('.cert-layer').forEach(function(el) {
                    el.classList.add('preview-mode');
                    el.classList.remove('selected');
                    el.style.border = 'none';
                    el.style.backgroundColor = 'transparent';
                    el.style.cursor = 'default';
                });

                lightboxCanvasStage.appendChild(clonedCanvas);

                const availW = (window.innerWidth * 0.9) - 40;
                const availH = (window.innerHeight * 0.9) - 40;
                const canvasW = 800;
                const canvasH = 565;
                const scale = Math.min(availW / canvasW, availH / canvasH, 1.8);

                clonedCanvas.style.transform = 'scale(' + Math.max(scale, 0.4) + ')';
            }

            if (lightboxContent) lightboxContent.style.background = 'transparent';
            lightbox.style.display = 'flex';
            document.addEventListener('keydown', handlePreviewLightboxEscKey);
        }
    } else {
        if (lightboxCanvasStage) {
            lightboxCanvasStage.innerHTML = '';
            lightboxCanvasStage.style.display = 'none';
        }
        const htmlTextarea = document.getElementById('certTemplateHtml');
        if (htmlTextarea && lightboxIframe) {
            const html = preparePreviewHtml(htmlTextarea.value || '');

            const doc = lightboxIframe.contentDocument || lightboxIframe.contentWindow.document;
            doc.open();
            doc.write(html);
            doc.close();

            if (lightboxImg) lightboxImg.style.display = 'none';
            lightboxIframe.style.display = 'block';
            if (lightboxContent) lightboxContent.style.background = '#fff';
            lightbox.style.display = 'flex';
            document.addEventListener('keydown', handlePreviewLightboxEscKey);
        }
    }
}

function openCardPreviewLightbox(content, type) {
    const lightbox = document.getElementById('certTemplatePreviewLightbox');
    const lightboxImg = document.getElementById('certTemplatePreviewLightboxImg');
    const lightboxIframe = document.getElementById('certTemplatePreviewLightboxIframe');
    const lightboxCanvasStage = document.getElementById('certTemplatePreviewLightboxCanvasStage');
    const lightboxContent = document.getElementById('certTemplatePreviewLightboxContent');

    if (!lightbox) return;

    if (lightboxCanvasStage) {
        lightboxCanvasStage.innerHTML = '';
        lightboxCanvasStage.style.display = 'none';
    }

    if (type === 'image') {
        if (lightboxImg) {
            lightboxImg.src = content;
            lightboxImg.style.display = 'block';
        }
        if (lightboxIframe) lightboxIframe.style.display = 'none';
        if (lightboxContent) lightboxContent.style.background = 'transparent';
    } else if (type === 'html') {
        const template = certTemplates[content];
        if (template && lightboxIframe) {
            const html = preparePreviewHtml(template.html_content || '');

            const doc = lightboxIframe.contentDocument || lightboxIframe.contentWindow.document;
            doc.open();
            doc.write(html);
            doc.close();

            if (lightboxImg) lightboxImg.style.display = 'none';
            lightboxIframe.style.display = 'block';
            if (lightboxContent) lightboxContent.style.background = '#fff';
        }
    } else if (type === 'canvas') {
        const template = certTemplates[content];
        if (template && lightboxCanvasStage) {
            lightboxCanvasStage.innerHTML = '';
            lightboxCanvasStage.style.display = 'flex';

            let layers = [];
            try {
                layers = typeof template.coordinates_json === 'string' ? JSON.parse(template.coordinates_json) : (template.coordinates_json || []);
            } catch(e) {
                layers = [];
            }
            if (!layers || layers.length === 0) {
                layers = DEFAULT_CERT_TEMPLATE_LAYERS;
            }

            const canvasEl = document.createElement('div');
            canvasEl.className = 'cert-canvas';
            canvasEl.style.width = '800px';
            canvasEl.style.height = '565px';
            canvasEl.style.minWidth = '800px';
            canvasEl.style.minHeight = '565px';
            canvasEl.style.position = 'relative';
            canvasEl.style.backgroundColor = '#ffffff';
            canvasEl.style.backgroundSize = 'cover';
            canvasEl.style.backgroundPosition = 'center';
            canvasEl.style.backgroundImage = 'url("' + (template.template_file_path || '') + '")';
            canvasEl.style.boxShadow = '0 25px 60px rgba(0,0,0,0.45)';
            canvasEl.style.transformOrigin = 'center center';
            canvasEl.style.margin = 'auto';

            layers.forEach(function(layer) {
                const el = document.createElement('div');
                el.className = 'cert-layer preview-mode';
                el.style.left = (layer.x || 0) + 'px';
                el.style.top = (layer.y || 0) + 'px';
                if (layer.width) el.style.minWidth = layer.width + 'px';
                if (layer.align) el.style.justifyContent = layer.align === 'center' ? 'center' : (layer.align === 'right' ? 'flex-end' : 'flex-start');

                if (layer.type === 'image') {
                    const img = document.createElement('img');
                    img.src = layer.src || '';
                    img.style.width = (layer.width || 80) + 'px';
                    img.style.height = 'auto';
                    img.style.pointerEvents = 'none';
                    img.style.display = 'block';
                    img.style.borderRadius = '4px';
                    el.appendChild(img);
                } else {
                    const span = document.createElement('span');
                    span.style.fontSize = (layer.fontSize || 14) + 'px';
                    span.style.color = layer.color || '#1e293b';
                    span.style.fontWeight = layer.fontWeight || 'normal';
                    span.style.fontFamily = "'Times New Roman', 'Inter', serif";
                    span.style.display = 'inline-block';
                    span.style.width = '100%';
                    span.style.textAlign = layer.align || 'left';

                    let txt = layer.text || layer.code || 'Văn bản';
                    txt = txt.replace(/%u%/g, 'NGUYỄN VĂN A')
                             .replace(/%p%/g, 'N3')
                             .replace(/%c%/g, 'VKU-2026-IT001')
                             .replace(/%d%/g, new Date().toLocaleDateString('vi-VN'));
                    span.textContent = txt;
                    el.appendChild(span);
                }
                canvasEl.appendChild(el);
            });

            lightboxCanvasStage.appendChild(canvasEl);

            const availW = (window.innerWidth * 0.9) - 40;
            const availH = (window.innerHeight * 0.9) - 40;
            const canvasW = 800;
            const canvasH = 565;
            const scale = Math.min(availW / canvasW, availH / canvasH, 1.8);

            canvasEl.style.transform = 'scale(' + Math.max(scale, 0.4) + ')';

            if (lightboxImg) lightboxImg.style.display = 'none';
            if (lightboxIframe) lightboxIframe.style.display = 'none';
            if (lightboxContent) lightboxContent.style.background = 'transparent';
        }
    }
    lightbox.style.display = 'flex';
    document.addEventListener('keydown', handlePreviewLightboxEscKey);
}

function closeCertTemplatePreviewLightbox() {
    const lightbox = document.getElementById('certTemplatePreviewLightbox');
    const lightboxIframe = document.getElementById('certTemplatePreviewLightboxIframe');
    const lightboxCanvasStage = document.getElementById('certTemplatePreviewLightboxCanvasStage');

    if (lightbox) {
        lightbox.style.display = 'none';
        if (lightboxIframe) {
            lightboxIframe.src = '';
            const doc = lightboxIframe.contentDocument || lightboxIframe.contentWindow.document;
            doc.open();
            doc.write('');
            doc.close();
        }
        if (lightboxCanvasStage) {
            lightboxCanvasStage.innerHTML = '';
            lightboxCanvasStage.style.display = 'none';
        }
        document.removeEventListener('keydown', handlePreviewLightboxEscKey);
    }
}

function handlePreviewLightboxEscKey(e) {
    if (e.key === 'Escape') {
        closeCertTemplatePreviewLightbox();
    }
}

@if($errors->has('ten'))
    openCreateCertTemplateModal();
    document.getElementById('certTemplateName').value = @json(old('ten', ''));
    document.getElementById('certTemplateDescription').value = @json(old('description', ''));
    document.getElementById('certTemplateName').classList.add('is-invalid');
    document.getElementById('certTemplateNameFeedback').innerHTML = '<i class="fa fa-info-circle"></i> ' + @json($errors->first('ten'));
@endif
</script>
<form id="certTemplateStatusForm" method="POST" style="display:none">
    @csrf
    <input type="hidden" name="status" id="certTemplateNewStatus">
</form>

<div id="certTemplatePreviewLightbox" class="ct-lightbox-overlay" onclick="if(event.target===this){closeCertTemplatePreviewLightbox()}">
    <button type="button" class="ct-lightbox-close" onclick="closeCertTemplatePreviewLightbox()">&times;</button>
    <div class="ct-lightbox-content" id="certTemplatePreviewLightboxContent" style="width:90%; height:90%; background:#fff; border-radius:12px; display:flex; align-items:center; justify-content:center; overflow:hidden; position:relative;">
        <img id="certTemplatePreviewLightboxImg" src="" alt="File Preview Large" style="display:none;" />
        <iframe id="certTemplatePreviewLightboxIframe" style="display:none; width:100%; height:100%; border:none; background:#fff;" sandbox="allow-same-origin"></iframe>
        <div id="certTemplatePreviewLightboxCanvasStage" style="display:none; width:100%; height:100%; align-items:center; justify-content:center; overflow:hidden; position:relative;"></div>
    </div>
</div>
@endsection
