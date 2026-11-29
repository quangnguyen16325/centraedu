@once('center-form-select-assets')
    <link rel="stylesheet" href="/css/center-form-select.css">
    <script src="/js/center-form-select.js"></script>
@endonce

@once
<style>
.cwm{--cwm-label:#475569;display:flex;flex-direction:column;gap:12px;color:#334155}
.cr-side .cwm,.cr-chat .cwm{--cwm-label:#cbd5e1}
.cwm-controls{display:grid;grid-template-columns:1fr;gap:8px;align-items:center}
.cwm-upload{width:100%;height:36px;border:1px solid #cbd5e1;background:#fff;border-radius:6px;padding:0 10px;font-size:12px;box-sizing:border-box}
.cwm-upload{display:inline-flex;align-items:center;justify-content:center;gap:7px;background:#1E3A8A;border-color:#1E3A8A;color:#fff!important;font-weight:600;cursor:pointer}
.cwm-upload i{color:#fff!important}
.cwm-upload:hover{background:#172554;border-color:#172554;color:#fff!important}
.cwm-upload input{display:none}
.cwm-toggle{display:inline-flex;align-items:center;gap:8px;padding:2px 1px;color:var(--cwm-label);font-size:12px;cursor:pointer;user-select:none}
.cwm-toggle input{position:absolute;width:1px;height:1px;opacity:0;pointer-events:none}
.cwm-toggle-track{position:relative;width:34px;height:19px;border-radius:10px;background:#cbd5e1;transition:background-color .15s ease;flex-shrink:0}
.cwm-toggle-track::after{content:"";position:absolute;top:2px;left:2px;width:15px;height:15px;border-radius:50%;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.25);transition:transform .15s ease}
.cwm-toggle input:checked+.cwm-toggle-track{background:#4f46e5}
.cwm-toggle input:checked+.cwm-toggle-track::after{transform:translateX(15px)}
.cwm-toggle input:focus-visible+.cwm-toggle-track{outline:2px solid #818cf8;outline-offset:2px}
.cwm-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(230px,1fr));gap:8px}
.cwm-item{position:relative;display:flex;flex-direction:column;gap:10px;border:1px solid #dbe3ee;border-radius:7px;padding:10px;background:#fff;box-shadow:0 1px 2px rgba(15,23,42,.06)}
.cwm-file{display:flex;align-items:flex-start;gap:9px;min-width:0;min-height:42px}
.cwm-file-icon{display:inline-flex;align-items:center;justify-content:center;width:32px;height:32px;border-radius:6px;background:#eef2ff;color:#4f46e5;flex-shrink:0}
.cwm-file-details{display:flex;flex:1;min-width:0;flex-direction:column;gap:5px}
.cwm-file strong{color:#172033;font-size:12px;line-height:1.35;overflow-wrap:anywhere}
.cwm-meta{display:flex;align-items:center;gap:5px;flex-wrap:wrap}
.cwm-badge{display:inline-flex;align-items:center;gap:4px;border-radius:4px;background:#f1f5f9;color:#64748b;padding:2px 6px;font-size:9px;font-weight:700;line-height:1.4}
.cwm-badge-primary{background:#fef3c7;color:#92400e}
.cwm-actions{display:flex;flex-wrap:wrap;align-items:center;gap:6px;margin-top:auto}
.cwm-actions .cwm-action{align-self:center;display:inline-flex;align-items:center;justify-content:center;gap:5px;height:30px;min-height:30px;margin:0;border:1px solid #dbe3ee;background:#f8fafc;color:#334155;border-radius:6px;padding:0 9px;font-family:inherit;font-size:10px;font-weight:600;line-height:1;text-decoration:none;vertical-align:middle;white-space:nowrap;cursor:pointer;box-sizing:border-box;appearance:none}
.cwm-actions .cwm-action:hover{background:#f1f5f9;border-color:#cbd5e1}
.cwm-actions .cwm-action-open{background:#4f46e5;border-color:#4f46e5;color:#fff}
.cwm-actions .cwm-action-open:hover{background:#4338ca;border-color:#4338ca}
.cwm-actions .cwm-action-primary{background:#fffbeb;border-color:#fde68a;color:#92400e}
.cwm-actions .cwm-danger{background:#fff1f2;border-color:#fecdd3;color:#be123c}
.cwm-actions .cwm-danger:hover{background:#ffe4e6;border-color:#fda4af}
.cwm-pin{position:absolute;top:9px;right:9px;display:inline-flex;align-items:center;justify-content:center;width:26px;height:26px;border:1px solid #fde68a;border-radius:6px;background:#fffbeb;color:#a16207;font-size:12px;cursor:pointer}
.cwm-pin:hover{border-color:#f59e0b;background:#fef3c7}
.cwm-pin-active{border-color:#fde68a;background:#fef3c7;color:#92400e}
.cwm-unpin-icon{position:relative;display:inline-flex;align-items:center;justify-content:center;width:13px;height:13px}
.cwm-unpin-icon::after{position:absolute;width:16px;height:2px;border-radius:2px;background:currentColor;content:"";transform:rotate(-45deg)}
.cwm-source{display:block;min-width:0}
.cwm-source .center-form-select__button{height:36px;border-radius:6px;padding:0 10px;font-size:12px}
.cwm-source .center-form-select__menu{z-index:60;max-height:220px;border-radius:8px;padding:4px}
.cwm-source .center-form-select__option{padding:8px 10px;font-size:12px}
.cwm-empty,.cwm-error{padding:12px;text-align:center;border:1px dashed #cbd5e1;border-radius:6px;color:#64748b;font-size:12px}
.cwm-error{color:#b91c1c;border-color:#fecaca;background:#fef2f2}
.cwm-confirm-modal{position:fixed;z-index:1080;inset:0;display:none;align-items:center;justify-content:center;padding:16px;background:rgba(15,23,42,.5)}
.cwm-confirm-modal.is-visible{display:flex}
.cwm-confirm-dialog{width:min(100%,420px);border:1px solid #e2e8f0;border-radius:12px;background:#fff;box-shadow:0 24px 48px rgba(15,23,42,.22);overflow:hidden}
.cwm-confirm-header{display:flex;align-items:center;gap:10px;padding:17px 20px 12px;color:#172033;font-size:16px;font-weight:700}
.cwm-confirm-icon{display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:#fff1f2;color:#be123c;flex-shrink:0}
.cwm-confirm-content{padding:0 20px 18px;color:#64748b;font-size:13px;line-height:1.55}
.cwm-confirm-actions{display:flex;justify-content:flex-end;gap:8px;padding:12px 20px;border-top:1px solid #e2e8f0;background:#f8fafc}
.cwm-confirm-button{height:34px;border:1px solid #cbd5e1;border-radius:6px;background:#fff;color:#475569;padding:0 13px;font-size:12px;font-weight:600;cursor:pointer}
.cwm-confirm-button:hover{background:#f1f5f9}
.cwm-confirm-button-danger{border-color:#1E3A8A;background:#1E3A8A;color:#fff}
.cwm-confirm-button-danger:hover{border-color:#172554;background:#172554}
.cwm-confirm-modal-teacher .cwm-confirm-icon{background:#dcfce7;color:#15803d}
.cwm-confirm-modal-teacher .cwm-confirm-button-danger{border-color:#16a34a;background:#16a34a}
.cwm-confirm-modal-teacher .cwm-confirm-button-danger:hover{border-color:#15803d;background:#15803d}
.cwm-confirm-button:disabled{opacity:.65;cursor:not-allowed}
@media (max-width:640px){
    .cwm-controls{grid-template-columns:1fr}
    .cwm-list{grid-template-columns:1fr}
}
</style>
<style>
.cwm-extra{grid-column:1/-1;min-width:0;padding:10px 12px;border:1px solid #e2e8f0;border-radius:9px;background:#f8fafc;font-size:12px;color:#475569}
.cwm{container-type:inline-size}
.cwm-toolbar{grid-column:1/-1;display:grid;grid-template-columns:auto minmax(180px,1fr) auto auto;gap:8px;align-items:start;min-width:0}
.cwm-toolbar .cwm-upload,.cwm-toolbar .center-form-select__button,.cwm-extra-toggle{height:38px;min-height:38px;border-radius:10px;box-sizing:border-box}
.cwm-toolbar .cwm-upload,.cwm-toolbar .center-form-select__button{margin:0}
.cwm-toolbar .center-form-select__button{display:flex}
.cwm-toolbar .cwm-source{height:38px}
.cwm-extra-toggle{display:inline-flex;align-items:center;justify-content:center;gap:6px;margin:0;padding:0 12px;border:1px solid #cbd5e1;background:#fff;color:#475569;font:inherit;font-size:12px;font-weight:600;cursor:pointer;white-space:nowrap}
.cwm-extra-toggle:hover,.cwm-extra-toggle[aria-expanded="true"]{border-color:#94a3b8;background:#f1f5f9;color:#334155}
.cwm-extra-toggle:focus-visible{outline:2px solid #94a3b8;outline-offset:2px}
.cwm-extra>strong{font-size:12px;font-weight:600}
@container(max-width:720px){.cwm-toolbar{grid-template-columns:repeat(2,minmax(0,1fr))}}
@container(max-width:260px){.cwm-toolbar{grid-template-columns:minmax(0,1fr)}}
.cwm-extra-row{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin:10px 0 6px}.cwm-input{flex:1 1 180px;min-width:0;width:100%;height:38px;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:10px;padding:0 10px;font:inherit;background:white}
.cwm-extra small{display:block;line-height:1.6;font-size:11px;color:#64748b}.cwm-extra-row .cwm-action{min-height:36px;justify-content:center}
.cwm-extra .cwm-action{display:inline-flex;align-items:center;justify-content:center;gap:6px;height:38px;min-height:38px;margin:0;padding:0 12px;box-sizing:border-box;border:1px solid #cbd5e1;border-radius:10px;background:#fff;color:#475569;font:inherit;font-size:12px;font-weight:600;white-space:nowrap;cursor:pointer}
.cwm-extra .cwm-action:hover{border-color:#94a3b8;background:#f1f5f9;color:#334155}
.cwm-extra .cwm-action:disabled{opacity:.65;cursor:default}
.cwm-extra .cwm-action:focus-visible,.cwm-library-results:focus-visible{outline:2px solid #94a3b8;outline-offset:2px}
.cwm-library-message{margin:8px 0;color:#64748b;font-size:12px;line-height:1.5}
.cwm-library-results{max-height:220px;overflow:auto;overscroll-behavior:contain;margin:8px 0;border:1px solid #e2e8f0;border-radius:8px;background:#fff}
.cwm-library-item{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:9px 10px;border-bottom:1px solid #eef2f7}
.cwm-library-item:last-child{border-bottom:0}.cwm-library-item>div{min-width:0}.cwm-library-item strong{display:block;font-size:12px;line-height:1.5;overflow-wrap:anywhere}
.cwm-library-results .cwm-action{height:30px;min-height:30px;border-radius:8px;flex-shrink:0}
@media(max-width:480px){.cwm-extra-row{flex-direction:column}.cwm-input{flex-basis:auto}.cwm-extra-row .cwm-action{width:100%}}
</style>
@endonce
<div class="cwm"
     data-classroom-material-manager
     data-session-id="{{ $workspaceSessionId ?? '' }}"
     data-base-template="{{ $workspaceBaseTemplate }}"
     data-can-manage="{{ !empty($workspaceCanManage) ? '1' : '0' }}"
     data-can-set-primary="{{ ($workspaceCanSetPrimary ?? true) ? '1' : '0' }}"
     data-can-present="{{ ($workspaceCanPresent ?? true) ? '1' : '0' }}"></div>
<div class="cwm-confirm-modal{{ ($workspaceTheme ?? '') === 'teacher' ? ' cwm-confirm-modal-teacher' : '' }}" data-workspace-remove-modal aria-hidden="true">
    <div class="cwm-confirm-dialog" role="dialog" aria-modal="true" aria-label="Xác nhận gỡ tài liệu">
        <div class="cwm-confirm-header">
            <span class="cwm-confirm-icon"><i class="fa fa-trash" aria-hidden="true"></i></span>
            Xác nhận gỡ tài liệu
        </div>
        <div class="cwm-confirm-content">Tài liệu sẽ được gỡ khỏi buổi học này. Tệp gốc sẽ không bị xóa.</div>
        <div class="cwm-confirm-actions">
            <button type="button" class="cwm-confirm-button" data-workspace-remove-modal-action="cancel">Hủy</button>
            <button type="button" class="cwm-confirm-button cwm-confirm-button-danger" data-workspace-remove-modal-action="confirm">Gỡ tài liệu</button>
        </div>
    </div>
</div>
