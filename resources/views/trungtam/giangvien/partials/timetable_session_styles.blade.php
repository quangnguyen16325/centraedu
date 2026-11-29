<style>
.teacher-session-card { position: relative; display: block; min-width: 0; padding: 7px 8px 6px; border-radius: 8px; background: var(--primary-color); color: #fff; font-size: 10px; }
.teacher-session-card + .teacher-session-card { margin-top: 6px; }
.teacher-session-card-large { display: grid; grid-template-columns: minmax(0, 1fr) auto; align-items: center; gap: 12px 24px; margin-bottom: 10px; padding: 16px 18px; border: 1px solid #e2e8f0; border-left: 5px solid var(--primary-color); border-radius: 12px; background: #fff; color: #334155; box-shadow: 0 3px 12px rgba(15, 23, 42, .04); }
.teacher-session-card:not(.teacher-session-card-large) { border: 1px solid var(--primary-light); border-left: 3px solid var(--secondary-color); background: var(--primary-light); color: #fff; }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--truc_tiep { border-left-color: #f59e0b; }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-closed { border-left-color: var(--secondary-color); }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-open,
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-upcoming { border-left-color: #38bdf8; }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-leave { border-color: #fca5a5; border-left-color: #dc2626; background: #fef2f2; color: #991b1b; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-title { color: #fff; font-size: 10.5px; line-height: 1.35; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-compact-details { margin-top: 5px; color: rgba(255, 255, 255, .85); font-size: 9.5px; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-compact-mode--truc_tiep { color: #fde68a; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-time { margin-top: 5px; color: #fff; font-size: 10.5px; font-weight: 800; opacity: 1; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-status { margin-top: 3px; color: rgba(255, 255, 255, .8); font-size: 9.5px; font-weight: 600; opacity: 1; }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-open .teacher-session-status,
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-upcoming .teacher-session-status { color: #fff; }
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-leave .teacher-session-title,
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-leave .teacher-session-compact-details,
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-leave .teacher-session-time,
.teacher-session-card:not(.teacher-session-card-large).teacher-session-card--status-leave .teacher-session-status { color: #991b1b; }
.teacher-session-card-large.teacher-session-card--truc_tiep { border-color: #e2e8f0; border-left-color: #f59e0b; background: #fff; }
.teacher-session-card-large.teacher-session-card--status-leave { border-color: #fca5a5; border-left-color: #dc2626; background: #fef2f2; color: #991b1b; }
.teacher-session-primary { min-width: 0; }
.teacher-session-title { overflow: hidden; font-weight: 800; text-overflow: ellipsis; white-space: nowrap; }
.teacher-session-mode { display: inline-flex; align-items: center; margin-left: 4px; padding: 2px 5px; border-radius: 6px; background: rgba(255, 255, 255, .2); font-size: 8px; font-weight: 800; line-height: 1.3; white-space: nowrap; }
.teacher-session-card-large .teacher-session-title { font-size: 16px; line-height: 1.45; }
.teacher-session-card-large .teacher-session-title-link { display: block; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
.teacher-session-card-large .teacher-session-mode { align-self: flex-end; margin: 0 0 6px; padding: 3px 7px; background: rgba(var(--primary-rgb), .08); color: var(--primary-color); font-size: 10px; }
.teacher-session-card-large .teacher-session-mode--truc_tiep { background: #fef3c7; color: #b45309; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-mode--truc_tuyen { background: #ccfbf1; color: #115e59; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-mode--truc_tiep { background: #fef3c7; color: #92400e; }
.teacher-session-time { margin-top: 3px; font-size: 9px; opacity: .82; }
.teacher-session-meta { display: flex; gap: 6px 12px; min-width: 0; margin-top: 7px; color: #64748b; font-size: 11px; line-height: 1.45; flex-wrap: wrap; }
.teacher-session-compact-details { display: flex; gap: 4px; overflow: hidden; margin-top: 4px; color: rgba(255, 255, 255, .92); font-size: 9px; line-height: 1.35; text-overflow: ellipsis; white-space: nowrap; }
.teacher-session-compact-mode { flex: 0 0 auto; font-weight: 700; }
.teacher-session-compact-mode--truc_tiep { color: #fef3c7; }
.teacher-session-compact-room { overflow: hidden; text-overflow: ellipsis; }
.teacher-session-schedule { min-width: 118px; }
.teacher-session-card-large .teacher-session-meta { gap: 8px 16px; margin-top: 7px; font-size: 12px; }
.teacher-session-access-note { display: block; margin-top: 5px; color: #64748b; font-size: 10px; line-height: 1.35; }
.teacher-session-card-large .teacher-session-schedule { display: flex; min-width: 124px; align-items: flex-end; flex-direction: column; padding: 0; border: 0; border-radius: 0; background: transparent; color: #475569; text-align: right; }
.teacher-session-card-large .teacher-session-time { margin: 0; font-size: 13px; font-weight: 800; }
.teacher-session-status { margin-top: 3px; color: inherit; font-size: 9px; opacity: .8; }
.teacher-session-card-large .teacher-session-status { margin-top: 4px; font-size: 11px; }
.teacher-session-actions { display: flex; grid-column: 1 / -1; align-items: center; gap: 6px; }
.teacher-session-join, .teacher-session-finish { display: inline-flex; align-items: center; justify-content: center; min-height: 24px; padding: 4px 8px; border: 0; border-radius: 6px; font-size: 10px; font-weight: 700; text-decoration: none; white-space: nowrap; }
.teacher-session-join { margin-top: 5px; background: rgba(255, 255, 255, .18); color: inherit; }
.teacher-session-card:not(.teacher-session-card-large) .teacher-session-join { background: #fff; color: var(--primary-color); }
.teacher-session-card-large .teacher-session-join { min-height: 32px; margin-top: 0; padding: 7px 12px; border-radius: 8px; background: var(--primary-color); color: #fff; font-size: 11px; }
.teacher-session-finish { margin: 5px 0 0; background: #dc2626; color: #fff; cursor: pointer; }
.teacher-session-card-large .teacher-session-finish { margin: 0; }
.teacher-session-message { display: block; margin-top: 4px; font-size: 9px; opacity: .75; }
@media (max-width: 768px) {
    .teacher-session-card-large { grid-template-columns: 1fr; gap: 8px; padding: 16px; }
    .teacher-session-card-large .teacher-session-title { font-size: 14px; }
    .teacher-session-card-large .teacher-session-schedule { display: flex; min-width: 0; align-items: center; flex-direction: row; flex-wrap: wrap; gap: 5px 8px; padding: 0; border: 0; border-radius: 0; background: transparent; text-align: left; }
    .teacher-session-card-large .teacher-session-mode { align-self: auto; margin: 0; padding: 3px 6px; font-size: 9px; }
    .teacher-session-card-large .teacher-session-time,
    .teacher-session-card-large .teacher-session-status { margin: 0; }
    .teacher-session-actions { grid-column: auto; flex-wrap: wrap; }
    .teacher-session-card-large .teacher-session-join, .teacher-session-card-large .teacher-session-finish { width: 100%; }
}
</style>
