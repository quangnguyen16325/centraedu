@extends("trungtam.center_admin_master")
@section("title", "Thời khóa biểu tổng hợp")
@section("content")
@php
    $allClasses = [];
    $allTeachers = [];
    $onlineCountWeek = 0;
    $offlineCountWeek = 0;
    $daySessionCounts = array_fill(0, count($weekDays ?? []), 0);

    foreach ($sessions ?? [] as $sessionItem) {
        if (($sessionItem->learning_mode ?? 'online') === 'offline') {
            $offlineCountWeek++;
        } else {
            $onlineCountWeek++;
        }
    }

    if ($viewMode == 'week') {
        foreach ($weekRows as $r) {
            foreach ($r['sessions_by_day'] as $dIdx => $cellList) {
                $daySessionCounts[$dIdx] = ($daySessionCounts[$dIdx] ?? 0) + count($cellList);
                foreach ($cellList as $item) {
                    $allClasses[(string)($item->center_lhp_id ?? '')] = $item->ten_lop ?? '';
                    $gvName = trim((string)($item->gv_name ?? ''));
                    if ($gvName !== '' && $gvName !== '—' && $gvName !== '-') {
                        $allTeachers[$gvName] = $gvName;
                    }
                }
            }
        }
    } else {
        foreach ($dailySchedule['groups'] ?? [] as $grp) {
            foreach ($grp as $item) {
                $allClasses[(string)($item->center_lhp_id ?? '')] = $item->ten_lop ?? '';
                $gvName = trim((string)($item->gv_name ?? ''));
                if ($gvName !== '' && $gvName !== '—' && $gvName !== '-') {
                    $allTeachers[$gvName] = $gvName;
                }
            }
        }
    }

    asort($allClasses);
    asort($allTeachers);

    $classSelectOptions = [];
    foreach ($allClasses as $cid => $cname) {
        $classSelectOptions[] = [
            'value' => (string)$cid,
            'label' => (string)$cname,
            'title' => (string)$cname,
            'keywords' => (string)$cname,
        ];
    }

    $teacherSelectOptions = [];
    foreach ($allTeachers as $tname) {
        $teacherSelectOptions[] = [
            'value' => mb_strtolower((string)$tname, 'UTF-8'),
            'label' => (string)$tname,
            'title' => (string)$tname,
            'keywords' => (string)$tname,
        ];
    }

    $modeSelectOptions = [
        ['value' => 'online', 'label' => 'Trực tuyến'],
        ['value' => 'offline', 'label' => 'Trực tiếp'],
    ];

    $statItems = [
        [
            'label' => 'Buổi học trong tuần',
            'count' => $totalSessionsWeek,
            'icon' => 'fa-calendar-check-o',
            'type' => 'primary',
        ],
        [
            'label' => 'Lớp đang diễn ra',
            'count' => $totalClassesWeek,
            'icon' => 'fa-graduation-cap',
            'type' => 'success',
        ],
        [
            'label' => 'Buổi học hôm nay',
            'count' => $totalTodaySessions,
            'icon' => 'fa-clock-o',
            'type' => 'warning',
        ],
        [
            'label' => 'Trực tuyến / Trực tiếp',
            'count' => $onlineCountWeek . ' / ' . $offlineCountWeek,
            'icon' => 'fa-video-camera',
            'type' => 'info',
        ],
    ];
@endphp

<style>
.atkb-page {
    box-sizing: border-box;
    width: 100%;
    padding: 0;
    font-family: 'Be Vietnam Pro', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
}

/* Unified Modern Toolbar */
.atkb-toolbar {
    position: relative;
    z-index: 30;
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    padding: 10px 14px;
    margin-bottom: 16px;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}
.atkb-toolbar__left {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-shrink: 0;
}
.atkb-toolbar__right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
    flex: 1 1 auto;
    justify-content: flex-end;
    min-width: 0;
}

/* Segmented View Switcher */
.atkb-segmented {
    display: inline-flex;
    padding: 3px;
    background: #F1F5F9;
    border: 1px solid #E2E8F0;
    border-radius: 10px;
    gap: 3px;
}
.atkb-segmented a {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 7px;
    font-size: 12.5px;
    font-weight: 600;
    color: #475569;
    text-decoration: none;
    transition: all 0.15s ease;
    white-space: nowrap;
}
.atkb-segmented a:hover {
    color: #0F172A;
    text-decoration: none;
}
.atkb-segmented a.active {
    background: #FFFFFF;
    color: #1E3A8A;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.10);
}

/* Inline Filter Controls */
.atkb-search-box {
    position: relative;
    min-width: 155px;
    flex: 1 1 175px;
    max-width: 215px;
}
.atkb-search-box i {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    color: #94A3B8;
    font-size: 12.5px;
    pointer-events: none;
}
.atkb-search-input {
    width: 100%;
    height: 36px;
    padding: 0 10px 0 32px;
    border: 1px solid #CBD5E1;
    border-radius: 9px;
    background: #F8FAFC;
    color: #0F172A;
    font-size: 12.5px;
    font-weight: 500;
    outline: none;
    transition: border-color 0.15s ease, background-color 0.15s ease, box-shadow 0.15s ease;
}
.atkb-search-input:focus {
    background: #FFFFFF;
    border-color: #2563EB;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
}
.atkb-select-wrap {
    flex: 0 1 168px;
    min-width: 132px;
}
.atkb-select-wrap--class {
    flex: 0 1 180px;
    min-width: 145px;
}
.atkb-select-wrap--mode {
    flex: 0 1 132px;
    min-width: 118px;
}
.atkb-toolbar .center-ss__button,
.atkb-toolbar .center-form-select__button {
    height: 36px;
    padding: 0 11px;
    border-radius: 9px !important;
    font-size: 12.4px;
    font-weight: 500;
}
.atkb-toolbar .center-ss__button i,
.atkb-toolbar .center-form-select__button i {
    font-size: 11px;
    color: #64748B;
}
.atkb-select-wrap--class .center-ss__menu {
    width: max(100%, 300px);
    left: auto;
    right: 0;
}
.atkb-select-wrap--teacher .center-ss__menu {
    width: max(100%, 240px);
    left: auto;
    right: 0;
}
.atkb-compact-toggle {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 11px;
    border: 1px solid #E2E8F0;
    border-radius: 9px;
    background: #F8FAFC;
    color: #334155;
    font-size: 12.2px;
    font-weight: 600;
    cursor: pointer;
    margin: 0;
    user-select: none;
    white-space: nowrap;
    flex-shrink: 0;
    transition: background-color 0.15s ease, border-color 0.15s ease;
}
.atkb-filter-empty {
    display: none;
    text-align: center;
    padding: 40px 20px;
    background: #FFFFFF;
    border: 1px dashed #CBD5E1;
    border-radius: 14px;
    margin-bottom: 14px;
    color: #64748B;
}
.atkb-filter-empty.is-visible {
    display: block;
}
.atkb-compact-toggle:hover {
    background: #EFF6FF;
    border-color: #BFDBFE;
    color: #1E3A8A;
}
.atkb-compact-toggle input {
    margin: 0;
    accent-color: #1E3A8A;
    cursor: pointer;
}
.atkb-filter-reset {
    display: none;
    align-items: center;
    gap: 5px;
    height: 36px;
    padding: 0 11px;
    border: 1px solid #FECACA;
    border-radius: 9px;
    background: #FEF2F2;
    color: #B91C1C;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
}
.atkb-filter-reset.is-visible {
    display: inline-flex;
}

/* Calendar Grid Wrapper */
.atkb-table-wrap {
    background: #FFFFFF;
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    overflow: auto;
    max-height: min(74vh, 840px);
    scrollbar-color: #CBD5E1 transparent;
    scrollbar-width: thin;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
.atkb-table-wrap::-webkit-scrollbar { width: 8px; height: 8px; }
.atkb-table-wrap::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 999px; }

.atkb-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 12px;
    min-width: 1040px;
    table-layout: fixed;
}
.atkb-table thead {
    position: sticky;
    top: 0;
    z-index: 5;
}
.atkb-table thead th {
    background: #F8FAFC;
    padding: 12px 10px;
    border-bottom: 1.5px solid #E2E8F0;
    border-right: 1px solid #F1F5F9;
    text-align: center;
    vertical-align: middle;
}
.atkb-table thead th:last-child {
    border-right: 0;
}
.atkb-table thead th.time-head {
    width: 82px;
    color: #64748B;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    position: sticky;
    left: 0;
    z-index: 6;
    border-right: 1px solid #E2E8F0;
}
.atkb-day-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 3px;
}
.atkb-day-top {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}
.atkb-day-name {
    font-size: 12.5px;
    font-weight: 700;
    color: #0F172A;
}
.atkb-day-date {
    font-size: 11.5px;
    font-weight: 500;
    color: #64748B;
    font-variant-numeric: tabular-nums;
}
.atkb-day-count {
    display: inline-flex;
    align-items: center;
    padding: 1px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 600;
    background: #F1F5F9;
    color: #64748B;
}
.atkb-day-count.has-items {
    background: #EFF6FF;
    color: #1D4ED8;
}
.atkb-table thead th.today {
    background: #EFF6FF;
    border-bottom: 2.5px solid #2563EB;
}
.atkb-table thead th.today .atkb-day-name {
    color: #1E3A8A;
}
.atkb-today-pill {
    display: inline-flex;
    align-items: center;
    padding: 1px 7px;
    border-radius: 999px;
    background: #2563EB;
    color: #FFFFFF;
    font-size: 10px;
    font-weight: 700;
}

/* Grid Body & Time Column */
.atkb-table tbody tr.is-empty-row td {
    height: 44px;
    padding: 6px 8px;
}
.atkb-table tbody tr.is-empty-row.is-hidden-empty {
    display: none;
}
.atkb-table tbody td {
    padding: 8px;
    border-bottom: 1px solid #F1F5F9;
    border-right: 1px solid #F1F5F9;
    vertical-align: top;
    background: #FFFFFF;
    transition: background-color 0.12s ease;
}
.atkb-table tbody td:last-child {
    border-right: 0;
}
.atkb-table tbody tr:last-child td {
    border-bottom: 0;
}
.atkb-table tbody td.time-col {
    background: #F8FAFC;
    border-right: 1px solid #E2E8F0;
    text-align: center;
    vertical-align: middle;
    width: 82px;
    position: sticky;
    left: 0;
    z-index: 3;
    padding: 8px 6px;
}
.atkb-time-start {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: #1E293B;
    line-height: 1.25;
    font-variant-numeric: tabular-nums;
}
.atkb-time-end {
    display: block;
    font-size: 10.5px;
    font-weight: 500;
    color: #94A3B8;
    margin-top: 2px;
    font-variant-numeric: tabular-nums;
}
.atkb-table tbody td.today-col {
    background: rgba(37, 99, 235, 0.028);
}

/* Modern Event Cards */
.atkb-cell-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}
.atkb-block {
    border-radius: 10px;
    padding: 9px 10px;
    border: 1px solid rgba(15, 23, 42, 0.07);
    border-left-width: 3.5px;
    border-left-style: solid;
    background: #FFFFFF;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    transition: transform 0.15s ease, box-shadow 0.15s ease, border-color 0.15s ease;
    cursor: pointer;
    position: relative;
}
.atkb-block:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.12);
}
.atkb-block.is-filtered-out {
    display: none !important;
}
.atkb-block__top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-bottom: 6px;
}
.atkb-block__time {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 11px;
    font-weight: 700;
    color: #334155;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
}
.atkb-block__time i {
    font-size: 10.5px;
    opacity: 0.7;
}
.atkb-block__name {
    display: -webkit-box;
    -webkit-box-orient: vertical;
    -webkit-line-clamp: 2;
    overflow: hidden;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.38;
    color: #0F172A;
    margin-bottom: 6px;
}
.atkb-block__meta {
    display: flex;
    flex-direction: column;
    gap: 4px;
}
.atkb-block__teacher {
    display: flex;
    align-items: center;
    gap: 5px;
    font-size: 11px;
    font-weight: 500;
    color: #475569;
    overflow: hidden;
    white-space: nowrap;
    text-overflow: ellipsis;
}
.atkb-block__teacher i {
    font-size: 10.5px;
    color: #64748B;
    flex-shrink: 0;
}
.atkb-block__footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    margin-top: 8px;
    padding-top: 7px;
    border-top: 1px solid rgba(15, 23, 42, 0.06);
}

.mode-tag {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 2px 7px;
    border-radius: 999px;
    font-size: 10px;
    font-weight: 600;
    max-width: 100%;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
.mode-tag.offline {
    background: #F1F5F9;
    color: #334155;
    border: 1px solid #E2E8F0;
}
.btn-join {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    background: #1E3A8A;
    color: #FFFFFF !important;
    padding: 5px 10px;
    border-radius: 7px;
    font-size: 10.5px;
    font-weight: 600;
    line-height: 1;
    text-decoration: none !important;
    transition: background-color 0.15s ease;
    white-space: nowrap;
}
.btn-join i {
    font-size: 11px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
}
.btn-join:hover {
    background: #1D4ED8;
    color: #FFFFFF !important;
}
.atkb-detail-trigger {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 1px solid rgba(15, 23, 42, 0.10);
    background: rgba(255, 255, 255, 0.85);
    color: #475569;
    font-size: 11px;
    cursor: pointer;
    flex-shrink: 0;
    transition: background 0.15s ease, color 0.15s ease;
}
.atkb-detail-trigger:hover {
    background: #FFFFFF;
    color: #1E3A8A;
    border-color: #93C5FD;
}

/* Soft Modern Class Color Accents (Clean readable tints) */
.bg0 { border-left-color: #2563EB; background-color: #F8FBFF; }
.bg1 { border-left-color: #059669; background-color: #F6FEF9; }
.bg2 { border-left-color: #7C3AED; background-color: #FAF8FF; }
.bg3 { border-left-color: #DC2626; background-color: #FFF8F8; }
.bg4 { border-left-color: #D97706; background-color: #FFFDF5; }
.bg5 { border-left-color: #0891B2; background-color: #F5FEFF; }
.bg6 { border-left-color: #DB2777; background-color: #FFF7FB; }
.bg7 { border-left-color: #4F46E5; background-color: #F7F8FF; }
.bg8 { border-left-color: #0D9488; background-color: #F5FEFC; }
.bg9 { border-left-color: #65A30D; background-color: #FAFFF4; }

/* Overflow cell toggle */
.atkb-table tbody td.is-overflow .atkb-cell-list {
    max-height: 290px;
    overflow: hidden;
    position: relative;
}
.atkb-table tbody td.is-overflow:not(.is-expanded) .atkb-cell-list::after {
    content: '';
    position: absolute;
    left: 0;
    right: 0;
    bottom: 0;
    height: 36px;
    background: linear-gradient(transparent, rgba(255, 255, 255, 0.96));
    pointer-events: none;
}
.atkb-table tbody td.is-expanded .atkb-cell-list {
    max-height: none;
}
.atkb-cell-toggle {
    display: none;
    align-items: center;
    justify-content: center;
    gap: 5px;
    width: 100%;
    margin-top: 7px;
    padding: 5px 8px;
    border: 1px solid #CBD5E1;
    border-radius: 7px;
    background: #FFFFFF;
    color: #1E3A8A;
    font-size: 11px;
    font-weight: 600;
    cursor: pointer;
}
.atkb-cell-toggle:hover {
    background: #EFF6FF;
    border-color: #93C5FD;
}
.atkb-table tbody td.is-overflow .atkb-cell-toggle {
    display: inline-flex;
}

.atkb-scroll-hint {
    display: none;
    align-items: center;
    gap: 6px;
    padding: 8px 2px 0;
    color: #64748B;
    font-size: 12px;
}

/* Daily View Modernization */
.atkb-daily-nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    background: #FFFFFF;
    padding: 12px 18px;
    border-radius: 14px;
    border: 1px solid #E2E8F0;
    margin-bottom: 16px;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.atkb-daily-nav-controls {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
}
.atkb-daily-nav-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #FFFFFF;
    border: 1px solid #CBD5E1;
    color: #334155;
    padding: 7px 14px;
    border-radius: 9px;
    font-size: 12.5px;
    font-weight: 600;
    text-decoration: none !important;
    transition: all 0.15s ease;
}
.atkb-daily-nav-btn:hover {
    background: #F8FAFC;
    border-color: #1E3A8A;
    color: #1E3A8A;
}
.atkb-daily-nav-date {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    font-weight: 700;
    font-size: 13.5px;
    color: #1E3A8A;
    background: #EFF6FF;
    padding: 7px 15px;
    border-radius: 9px;
    border: 1px solid #BFDBFE;
}
.atkb-daily-nav-count {
    font-size: 12.5px;
    color: #475569;
    font-weight: 500;
    background: #F1F5F9;
    padding: 6px 14px;
    border-radius: 999px;
}
.atkb-daily {
    background: #FFFFFF;
    border-radius: 16px;
    border: 1px solid #E2E8F0;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
}
.atkb-daily-group {
    border-bottom: 1px solid #E2E8F0;
}
.atkb-daily-group:last-child {
    border-bottom: 0;
}
.atkb-daily-time {
    background: #F8FAFC;
    padding: 11px 20px;
    font-weight: 700;
    font-size: 13px;
    color: #0F172A;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #F1F5F9;
}
.atkb-daily-time .count {
    background: #EFF6FF;
    color: #1D4ED8;
    padding: 2px 10px;
    border-radius: 999px;
    font-size: 11.5px;
    font-weight: 600;
}
.atkb-daily-item {
    display: flex;
    gap: 14px;
    padding: 14px 20px;
    align-items: center;
    border-top: 1px solid #F1F5F9;
    transition: background-color 0.15s ease;
    cursor: pointer;
}
.atkb-daily-item:hover {
    background: #F8FAFC;
}
.atkb-daily-item.is-filtered-out {
    display: none !important;
}
.atkb-daily-bar {
    width: 4px;
    height: 42px;
    border-radius: 4px;
    flex-shrink: 0;
    border-left-width: 4px;
    border-left-style: solid;
}

/* Mobile Week Cards */
.atkb-mobile-week { display: none; }
.atkb-mobile-day {
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 14px;
    margin-bottom: 12px;
    overflow: hidden;
    box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
}
.atkb-mobile-day.today {
    border-color: #93C5FD;
}
.atkb-mobile-day-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: #F8FAFC;
    color: #334155;
    font-size: 13px;
    font-weight: 700;
    padding: 11px 14px;
    border-bottom: 1px solid #F1F5F9;
}
.atkb-mobile-day.today .atkb-mobile-day-header {
    background: #EFF6FF;
    color: #1E3A8A;
}
.atkb-mobile-session {
    border-top: 1px solid #F1F5F9;
    padding: 12px 14px;
    border-left-style: solid;
    border-left-width: 4px;
}
.atkb-mobile-session:first-of-type { border-top: 0; }
.atkb-mobile-session.is-filtered-out { display: none !important; }
.atkb-mobile-session-top { display: flex; gap: 10px; align-items: flex-start; justify-content: space-between; }
.atkb-mobile-session-time { color: #334155; flex: 0 0 88px; font-size: 11.5px; font-weight: 700; font-variant-numeric: tabular-nums; padding-top: 2px; }
.atkb-mobile-session-content { min-width: 0; flex: 1; }
.atkb-mobile-session-name { color: #0F172A; font-size: 13px; font-weight: 700; line-height: 1.4; }
.atkb-mobile-session-meta { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 6px; }

/* Session Detail Modal */
.atkb-modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 10050;
    display: none;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(15, 23, 42, 0.50);
    backdrop-filter: blur(4px);
}
.atkb-modal-backdrop.is-open {
    display: flex;
}
.atkb-modal-card {
    width: min(100%, 480px);
    background: #FFFFFF;
    border: 1px solid #E2E8F0;
    border-radius: 16px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.25);
    overflow: hidden;
}
.atkb-modal-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    padding: 18px 20px;
    background: linear-gradient(120deg, #0F172A, #1E3A8A);
    color: #FFFFFF;
}
.atkb-modal-head h4 {
    margin: 0;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.35;
    color: #FFFFFF;
}
.atkb-modal-close {
    width: 32px;
    height: 32px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.20);
    background: rgba(255, 255, 255, 0.12);
    color: #FFFFFF;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
}
.atkb-modal-close:hover {
    background: rgba(255, 255, 255, 0.24);
}
.atkb-modal-body {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
}
.atkb-modal-row {
    display: flex;
    align-items: center;
    gap: 12px;
    font-size: 13.5px;
    line-height: 1.45;
    color: #334155;
}
.atkb-modal-row i {
    width: 32px;
    height: 32px;
    border-radius: 9px;
    background: #EFF6FF;
    color: #1E3A8A;
    font-size: 13px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.atkb-modal-row strong {
    color: #0F172A;
    font-weight: 600;
}
.atkb-modal-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 10px;
    padding: 14px 20px;
    background: #F8FAFC;
    border-top: 1px solid #F1F5F9;
}
.atkb-modal-foot .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    height: 38px;
    padding: 0 16px;
    line-height: 1;
    margin: 0;
    white-space: nowrap;
}
.atkb-modal-foot .btn i {
    font-size: 13.5px;
    line-height: 1;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

@media (max-width: 1200px) {
    .atkb-scroll-hint { display: inline-flex; }
}
@media (max-width: 1024px) {
    .atkb-table-wrap,
    .atkb-scroll-hint { display: none; }
    .atkb-mobile-week { display: block; }
    .atkb-toolbar__right { justify-content: flex-start; width: 100%; }
    .atkb-select-wrap, .atkb-search-box { max-width: none; flex: 1 1 160px; }
    .atkb-select-wrap--class .center-ss__menu,
    .atkb-select-wrap--teacher .center-ss__menu { width: 100%; left: 0; right: 0; }
}
</style>

<div class="col-md-12 atkb-page">
    <x-center.page-header
        title="Thời khóa biểu tổng hợp"
        description="Tuần {{ $weekStart->format('d/m') }} – {{ $weekEnd->format('d/m/Y') }} · Quản lý lịch học toàn trung tâm"
        icon="fa-calendar"
        :badge="$totalSessionsWeek . ' buổi'"
    >
        <x-slot name="actions">
            <a href="?week={{ $prevWeek }}&mode={{ $viewMode }}" class="center-page-header-btn">
                <i class="fa fa-chevron-left"></i> <span>Tuần trước</span>
            </a>
            <a href="?mode={{ $viewMode }}" class="center-page-header-btn center-page-header-btn--primary">
                <i class="fa fa-calendar-check-o"></i> <span>Tuần hiện tại</span>
            </a>
            <a href="?week={{ $nextWeek }}&mode={{ $viewMode }}" class="center-page-header-btn">
                <span>Tuần sau</span> <i class="fa fa-chevron-right"></i>
            </a>
        </x-slot>
    </x-center.page-header>

    <x-center.stat-cards :items="$statItems" />

    <div class="atkb-toolbar" aria-label="Thanh điều khiển thời khóa biểu">
        <div class="atkb-toolbar__left">
            <div class="atkb-segmented" role="tablist" aria-label="Chế độ xem lịch">
                <a href="?week={{ $weekStart->format('Y-m-d') }}&mode=week" class="{{ $viewMode == 'week' ? 'active' : '' }}">
                    <i class="fa fa-th-large" aria-hidden="true"></i> Theo tuần
                </a>
                <a href="?week={{ $weekStart->format('Y-m-d') }}&mode=day&date={{ $selectedDate }}" class="{{ $viewMode == 'day' ? 'active' : '' }}">
                    <i class="fa fa-list-ul" aria-hidden="true"></i> Theo ngày
                </a>
            </div>
        </div>

        <div class="atkb-toolbar__right">
            <div class="atkb-search-box">
                <i class="fa fa-search" aria-hidden="true"></i>
                <input id="atkbSearch" type="search" class="atkb-search-input" placeholder="Tìm lớp học, giảng viên..." autocomplete="off">
            </div>

            <div class="atkb-select-wrap atkb-select-wrap--class">
                <x-center.searchable-select
                    id="atkbClassFilter"
                    name="atkb_class"
                    :options="$classSelectOptions"
                    :placeholder="'Tất cả lớp (' . count($allClasses) . ')'"
                    search-placeholder="Tìm tên lớp học..."
                    empty-text="Không tìm thấy lớp học"
                />
            </div>

            <div class="atkb-select-wrap atkb-select-wrap--teacher">
                <x-center.searchable-select
                    id="atkbTeacherFilter"
                    name="atkb_teacher"
                    :options="$teacherSelectOptions"
                    placeholder="Giảng viên"
                    search-placeholder="Tìm giảng viên..."
                    empty-text="Không tìm thấy giảng viên"
                />
            </div>

            <div class="atkb-select-wrap atkb-select-wrap--mode">
                <x-center.form-select
                    id="atkbModeFilter"
                    name="atkb_mode"
                    :options="$modeSelectOptions"
                    placeholder="Hình thức"
                />
            </div>

            @if($viewMode == 'week')
            <label class="atkb-compact-toggle" for="atkbHideEmpty">
                <input type="checkbox" id="atkbHideEmpty">
                <span>Ẩn giờ trống</span>
            </label>
            @endif

            <button type="button" id="atkbFilterReset" class="atkb-filter-reset">
                <i class="fa fa-times" aria-hidden="true"></i> Xóa lọc
            </button>
        </div>
    </div>

    <div id="atkbFilterEmpty" class="atkb-filter-empty" role="status">
        <div style="font-size:15px;font-weight:700;color:#0F172A;margin-bottom:4px;">Không tìm thấy buổi học phù hợp</div>
        <div style="font-size:13px;color:#64748B;">Thử thay đổi từ khóa hoặc xóa bộ lọc để xem toàn bộ thời khóa biểu.</div>
    </div>

    @if($viewMode == 'week')
    <div class="atkb-table-wrap" tabindex="0" role="region" aria-label="Bảng thời khóa biểu theo tuần">
        <table class="atkb-table">
            <thead>
                <tr>
                    <th class="time-head">Khung giờ</th>
                    @foreach($weekDays as $dIdx => $weekDay)
                    <th class="{{ $weekDay['is_today'] ? 'today' : '' }}">
                        <div class="atkb-day-head">
                            <div class="atkb-day-top">
                                <span class="atkb-day-name">{{ $weekDay['day_name'] }}</span>
                                <span class="atkb-day-date">{{ $weekDay['date_label'] }}</span>
                                @if($weekDay['is_today'])
                                    <span class="atkb-today-pill">Hôm nay</span>
                                @endif
                            </div>
                            <span class="atkb-day-count {{ ($daySessionCounts[$dIdx] ?? 0) > 0 ? 'has-items' : '' }}">
                                {{ $daySessionCounts[$dIdx] ?? 0 }} buổi
                            </span>
                        </div>
                    </th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($weekRows as $weekRow)
                @php
                    $rowHasSessions = false;
                    foreach ($weekRow['sessions_by_day'] as $listCheck) {
                        if (count($listCheck) > 0) {
                            $rowHasSessions = true;
                            break;
                        }
                    }
                    $slotParts = explode('-', str_replace('–', '-', (string)$weekRow['time_slot']));
                    $slotStart = trim($slotParts[0] ?? $weekRow['time_slot']);
                    $slotEnd = trim($slotParts[1] ?? '');
                @endphp
                <tr class="{{ $rowHasSessions ? '' : 'is-empty-row' }}" data-atkb-row>
                    <td class="time-col">
                        <span class="atkb-time-start">{{ $slotStart }}</span>
                        @if($slotEnd !== '')
                            <span class="atkb-time-end">{{ $slotEnd }}</span>
                        @endif
                    </td>
                    @foreach($weekRow['sessions_by_day'] as $index => $cellSessions)
                    <td class="{{ $weekDays[$index]['is_today'] ? 'today-col' : '' }}">
                        <div class="atkb-cell-list">
                            @foreach($cellSessions as $s)
                                @php
                                    $timeRange = substr((string)$s->gio_bat_dau, 0, 5) . ' – ' . substr((string)$s->gio_ket_thuc, 0, 5);
                                    $searchHaystack = mb_strtolower(($s->ten_lop ?? '') . ' ' . ($s->gv_name ?? '') . ' ' . ($s->platform_label ?? '') . ' ' . ($s->phong_hoc ?? ''), 'UTF-8');
                                    $sessionPayload = [
                                        'title' => (string)($s->ten_lop ?? ''),
                                        'day' => ($weekDays[$index]['day_name'] ?? '') . ', ' . ($weekDays[$index]['date_label'] ?? ''),
                                        'time' => $timeRange,
                                        'teacher' => (string)($s->gv_name ?? 'Chưa phân công'),
                                        'mode' => ($s->learning_mode ?? 'online') === 'offline' ? 'Trực tiếp' : 'Trực tuyến',
                                        'location' => ($s->learning_mode ?? 'online') === 'offline' ? (string)($s->phong_hoc ?? 'Phòng học') : (string)($s->platform_label ?? 'Trực tuyến'),
                                        'joinUrl' => ($s->learning_mode ?? 'online') === 'online' ? (string)($s->join_url ?? '') : '',
                                        'classUrl' => !empty($s->center_lhp_id) ? route('ad.center.lhp.show', ['id' => $s->center_lhp_id]) : '',
                                    ];
                                @endphp
                                <div class="atkb-block {{ $colorMap[$s->center_lhp_id] ?? 'bg0' }}"
                                     data-atkb-item
                                     data-class-id="{{ $s->center_lhp_id }}"
                                     data-teacher="{{ mb_strtolower(trim((string)($s->gv_name ?? '')), 'UTF-8') }}"
                                     data-mode="{{ $s->learning_mode ?? 'online' }}"
                                     data-search="{{ $searchHaystack }}"
                                     data-session="{{ json_encode($sessionPayload, JSON_UNESCAPED_UNICODE) }}">
                                    <div class="atkb-block__top">
                                        <span class="atkb-block__time">
                                            <i class="fa fa-clock-o" aria-hidden="true"></i> {{ $timeRange }}
                                        </span>
                                    </div>
                                    <div class="atkb-block__name" title="{{ $s->ten_lop }}">{{ $s->ten_lop }}</div>
                                    <div class="atkb-block__meta">
                                        <div>
                                            @if($s->learning_mode === 'offline')
                                                <span class="mode-tag offline" title="Học trực tiếp tại phòng">
                                                    <i class="fa fa-map-marker" aria-hidden="true"></i> {{ $s->phong_hoc }}
                                                </span>
                                            @else
                                                <span class="mode-tag online" style="color: {{ $s->platform_color }}; background: {{ $s->platform_bg }}">
                                                    <i class="fa {{ $s->platform_icon }}" aria-hidden="true"></i> {{ $s->platform_label }}
                                                </span>
                                            @endif
                                        </div>
                                        <div class="atkb-block__teacher" title="{{ $s->gv_name }}">
                                            <i class="fa fa-user-o" aria-hidden="true"></i>
                                            <span>{{ $s->gv_name }}</span>
                                        </div>
                                    </div>
                                    <div class="atkb-block__footer">
                                        @if($s->learning_mode === 'online' && $s->join_url)
                                            <a href="{{ $s->join_url }}" target="_blank" rel="noopener" class="btn-join" onclick="event.stopPropagation()">
                                                <i class="fa fa-play-circle" aria-hidden="true"></i> Vào lớp
                                            </a>
                                        @else
                                            <span style="font-size:10.5px;color:#64748B;font-weight:600;">Xem chi tiết</span>
                                        @endif
                                        <button type="button" class="atkb-detail-trigger" title="Chi tiết buổi học" aria-label="Chi tiết buổi học {{ $s->ten_lop }}">
                                            <i class="fa fa-expand" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <button type="button" class="atkb-cell-toggle"><span>Xem thêm</span> <i class="fa fa-chevron-down" aria-hidden="true"></i></button>
                    </td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="atkb-scroll-hint"><i class="fa fa-arrows-h" aria-hidden="true"></i> Kéo ngang để xem đầy đủ các ngày trong tuần</div>

    <div class="atkb-mobile-week">
        @foreach($weekDays as $index => $weekDay)
            <section class="atkb-mobile-day {{ $weekDay['is_today'] ? 'today' : '' }}">
                <div class="atkb-mobile-day-header">
                    <span>{{ $weekDay['day_name'] }} · {{ $weekDay['date_label'] }}</span>
                    <span class="atkb-day-count {{ ($daySessionCounts[$index] ?? 0) > 0 ? 'has-items' : '' }}">{{ $daySessionCounts[$index] ?? 0 }} buổi</span>
                </div>
                @foreach($weekRows as $weekRow)
                    @foreach($weekRow['sessions_by_day'][$index] ?? [] as $s)
                        @php
                            $timeRange = substr((string)$s->gio_bat_dau, 0, 5) . ' – ' . substr((string)$s->gio_ket_thuc, 0, 5);
                            $searchHaystack = mb_strtolower(($s->ten_lop ?? '') . ' ' . ($s->gv_name ?? '') . ' ' . ($s->platform_label ?? '') . ' ' . ($s->phong_hoc ?? ''), 'UTF-8');
                            $mobileSessionPayload = [
                                'title' => (string)($s->ten_lop ?? ''),
                                'day' => ($weekDay['day_name'] ?? '') . ', ' . ($weekDay['date_label'] ?? ''),
                                'time' => $timeRange,
                                'teacher' => (string)($s->gv_name ?? 'Chưa phân công'),
                                'mode' => ($s->learning_mode ?? 'online') === 'offline' ? 'Trực tiếp' : 'Trực tuyến',
                                'location' => ($s->learning_mode ?? 'online') === 'offline' ? (string)($s->phong_hoc ?? 'Phòng học') : (string)($s->platform_label ?? 'Trực tuyến'),
                                'joinUrl' => ($s->learning_mode ?? 'online') === 'online' ? (string)($s->join_url ?? '') : '',
                                'classUrl' => !empty($s->center_lhp_id) ? route('ad.center.lhp.show', ['id' => $s->center_lhp_id]) : '',
                            ];
                        @endphp
                        <article class="atkb-mobile-session {{ $colorMap[$s->center_lhp_id] ?? 'bg0' }}"
                                 data-atkb-item
                                 data-class-id="{{ $s->center_lhp_id }}"
                                 data-teacher="{{ mb_strtolower(trim((string)($s->gv_name ?? '')), 'UTF-8') }}"
                                 data-mode="{{ $s->learning_mode ?? 'online' }}"
                                 data-search="{{ $searchHaystack }}"
                                 data-session="{{ json_encode($mobileSessionPayload, JSON_UNESCAPED_UNICODE) }}">
                            <div class="atkb-mobile-session-top">
                                <span class="atkb-mobile-session-time">{{ substr($s->gio_bat_dau, 0, 5) }}–{{ substr($s->gio_ket_thuc, 0, 5) }}</span>
                                <div class="atkb-mobile-session-content">
                                    <div class="atkb-mobile-session-name">{{ $s->ten_lop }}</div>
                                    <div class="atkb-mobile-session-meta">
                                        @if($s->learning_mode === 'offline')
                                            <span class="mode-tag offline"><i class="fa fa-map-marker"></i> {{ $s->phong_hoc }}</span>
                                        @else
                                            <span class="mode-tag online" style="color: {{ $s->platform_color }}; background: {{ $s->platform_bg }}">
                                                <i class="fa {{ $s->platform_icon }}"></i> {{ $s->platform_label }}
                                            </span>
                                        @endif
                                        <span style="font-size:11.5px;color:#475569;"><i class="fa fa-user-o"></i> {{ $s->gv_name }}</span>
                                    </div>
                                    @if($s->learning_mode === 'online' && $s->join_url)
                                        <div style="margin-top:8px;">
                                            <a href="{{ $s->join_url }}" target="_blank" rel="noopener" class="btn-join"><i class="fa fa-play-circle"></i> Vào lớp</a>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                @endforeach
            </section>
        @endforeach
    </div>

    @else
    <div class="atkb-daily-nav">
        <div class="atkb-daily-nav-controls">
            <a href="?mode=day&date={{ $dailySchedule['previous_date'] }}&week={{ $dailySchedule['previous_week'] }}" class="atkb-daily-nav-btn">
                <i class="fa fa-chevron-left" aria-hidden="true"></i> Ngày trước
            </a>
            <span class="atkb-daily-nav-date">
                <i class="fa fa-calendar-check-o" aria-hidden="true"></i> {{ $dailySchedule['date_label'] }}
            </span>
            <a href="?mode=day&date={{ $dailySchedule['next_date'] }}&week={{ $dailySchedule['next_week'] }}" class="atkb-daily-nav-btn">
                Ngày sau <i class="fa fa-chevron-right" aria-hidden="true"></i>
            </a>
        </div>
        <span class="atkb-daily-nav-count">
            Tổng số: <strong>{{ $dailySchedule['session_count'] }}</strong> buổi học
        </span>
    </div>

    <div class="atkb-daily">
        @if($dailySchedule['groups']->isEmpty())
            <div style="text-align:center;padding:52px 20px;color:#64748B">
                <div style="width:52px;height:52px;margin:0 auto 12px;border-radius:14px;background:#F1F5F9;display:inline-flex;align-items:center;justify-content:center;font-size:20px;color:#64748B;">
                    <i class="fa fa-calendar-o" aria-hidden="true"></i>
                </div>
                <div style="font-size:15px;font-weight:700;color:#0F172A;margin-bottom:4px;">Không có buổi học nào</div>
                <div style="font-size:13px;color:#64748B;">Chọn ngày khác hoặc chuyển sang chế độ xem theo tuần để theo dõi lịch học.</div>
            </div>
        @else
            @foreach($dailySchedule['groups'] as $time => $grp)
            <div class="atkb-daily-group">
                <div class="atkb-daily-time">
                    <span><i class="fa fa-clock-o" style="color:#1E3A8A;margin-right:6px;" aria-hidden="true"></i> {{ $time }}</span>
                    <span class="count">{{ $grp->count() }} lớp</span>
                </div>
                @foreach($grp as $s)
                @php
                    $timeRange = substr((string)$s->gio_bat_dau, 0, 5) . ' – ' . substr((string)$s->gio_ket_thuc, 0, 5);
                    $searchHaystack = mb_strtolower(($s->ten_lop ?? '') . ' ' . ($s->gv_name ?? '') . ' ' . ($s->platform_label ?? '') . ' ' . ($s->phong_hoc ?? ''), 'UTF-8');
                    $sessionPayload = [
                        'title' => (string)($s->ten_lop ?? ''),
                        'day' => (string)($dailySchedule['date_label'] ?? ''),
                        'time' => $timeRange,
                        'teacher' => (string)($s->gv_name ?? 'Chưa phân công'),
                        'mode' => ($s->learning_mode ?? 'online') === 'offline' ? 'Trực tiếp' : 'Trực tuyến',
                        'location' => ($s->learning_mode ?? 'online') === 'offline' ? (string)($s->phong_hoc ?? 'Phòng học') : (string)($s->platform_label ?? 'Trực tuyến'),
                        'joinUrl' => ($s->learning_mode ?? 'online') === 'online' ? (string)($s->join_url ?? '') : '',
                        'classUrl' => !empty($s->center_lhp_id) ? route('ad.center.lhp.show', ['id' => $s->center_lhp_id]) : '',
                    ];
                @endphp
                <div class="atkb-daily-item"
                     data-atkb-item
                     data-class-id="{{ $s->center_lhp_id }}"
                     data-teacher="{{ mb_strtolower(trim((string)($s->gv_name ?? '')), 'UTF-8') }}"
                     data-mode="{{ $s->learning_mode ?? 'online' }}"
                     data-search="{{ $searchHaystack }}"
                     data-session="{{ json_encode($sessionPayload, JSON_UNESCAPED_UNICODE) }}">
                    <div class="atkb-daily-bar {{ $colorMap[$s->center_lhp_id] ?? 'bg0' }}"></div>
                    <div style="flex:1;min-width:0">
                        <div style="font-weight:700;font-size:13.5px;color:#0F172A">{{ $s->ten_lop }}</div>
                        <div style="font-size:12px;color:#64748B;margin-top:4px;display:flex;align-items:center;gap:12px;flex-wrap:wrap">
                            <span><i class="fa fa-user-o" aria-hidden="true"></i> Giảng viên: <strong style="color:#334155">{{ $s->gv_name }}</strong></span>
                            <span><i class="fa fa-clock-o" aria-hidden="true"></i> {{ $timeRange }}</span>
                            @if($s->learning_mode === 'offline')
                                <span class="mode-tag offline"><i class="fa fa-map-marker"></i> {{ $s->phong_hoc }}</span>
                            @else
                                <span class="mode-tag online" style="color: {{ $s->platform_color }}; background: {{ $s->platform_bg }}">
                                    <i class="fa {{ $s->platform_icon }}"></i> {{ $s->platform_label }}
                                </span>
                            @endif
                        </div>
                    </div>
                    @if($s->learning_mode === 'online' && $s->join_url)
                        <a href="{{ $s->join_url }}" target="_blank" rel="noopener" class="btn-join" style="padding:7px 14px;font-size:12px;" onclick="event.stopPropagation()">
                            <i class="fa fa-play-circle" aria-hidden="true"></i> Vào lớp
                        </a>
                    @elseif($s->learning_mode === 'offline')
                        <span class="mode-tag offline" style="padding:6px 12px;font-size:12px;"><i class="fa fa-map-marker"></i> Học tại lớp</span>
                    @else
                        <span style="background:#F1F5F9;color:#94A3B8;padding:6px 12px;border-radius:8px;font-size:12px;font-weight:600">Chưa có link</span>
                    @endif
                </div>
                @endforeach
            </div>
            @endforeach
        @endif
    </div>
    @endif
</div>

{{-- Session Detail Modal --}}
<div id="atkbDetailModal" class="atkb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="atkbModalTitle" aria-hidden="true">
    <div class="atkb-modal-card">
        <div class="atkb-modal-head">
            <h4 id="atkbModalTitle">Chi tiết buổi học</h4>
            <button type="button" class="atkb-modal-close" id="atkbModalClose" aria-label="Đóng">
                <i class="fa fa-times" aria-hidden="true"></i>
            </button>
        </div>
        <div class="atkb-modal-body">
            <div class="atkb-modal-row"><i class="fa fa-calendar" aria-hidden="true"></i><div>Ngày học: <strong id="atkbModalDay">—</strong></div></div>
            <div class="atkb-modal-row"><i class="fa fa-clock-o" aria-hidden="true"></i><div>Thời gian: <strong id="atkbModalTime">—</strong></div></div>
            <div class="atkb-modal-row"><i class="fa fa-user-o" aria-hidden="true"></i><div>Giảng viên: <strong id="atkbModalTeacher">—</strong></div></div>
            <div class="atkb-modal-row"><i class="fa fa-desktop" aria-hidden="true"></i><div>Hình thức & Phòng: <strong id="atkbModalLocation">—</strong></div></div>
        </div>
        <div class="atkb-modal-foot">
            <a id="atkbModalClassLink" href="#" class="btn btn-default" style="display:none;"><i class="fa fa-folder-open-o" aria-hidden="true"></i><span>Quản lý lớp</span></a>
            <a id="atkbModalJoinLink" href="#" target="_blank" rel="noopener" class="btn btn-primary" style="display:none;"><i class="fa fa-play-circle" aria-hidden="true"></i><span>Vào phòng học</span></a>
            <button type="button" class="btn btn-default" id="atkbModalCloseBtn">Đóng</button>
        </div>
    </div>
</div>

<script>
(function () {
    'use strict';

    // Overflow cell expand/collapse
    document.querySelectorAll('.atkb-table tbody td').forEach((cell) => {
        const list = cell.querySelector('.atkb-cell-list');
        const toggle = cell.querySelector('.atkb-cell-toggle');
        if (!list || !toggle || list.scrollHeight <= 290) {
            return;
        }
        cell.classList.add('is-overflow');
        toggle.addEventListener('click', () => {
            const isExpanded = cell.classList.toggle('is-expanded');
            toggle.querySelector('span').textContent = isExpanded ? 'Thu gọn' : 'Xem thêm';
            toggle.querySelector('i').className = isExpanded ? 'fa fa-chevron-up' : 'fa fa-chevron-down';
        });
    });

    // Live instant filtering (Search + Class + Teacher + Mode + Hide empty rows)
    const searchInput = document.getElementById('atkbSearch');
    const classFilter = document.getElementById('atkbClassFilter');
    const teacherFilter = document.getElementById('atkbTeacherFilter');
    const modeFilter = document.getElementById('atkbModeFilter');
    const hideEmptyCheckbox = document.getElementById('atkbHideEmpty');
    const resetBtn = document.getElementById('atkbFilterReset');
    const filterEmpty = document.getElementById('atkbFilterEmpty');
    const items = Array.from(document.querySelectorAll('[data-atkb-item]'));
    const rows = Array.from(document.querySelectorAll('[data-atkb-row]'));
    const dailyGroups = Array.from(document.querySelectorAll('.atkb-daily-group'));

    const applyFilters = () => {
        const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const cid = classFilter ? classFilter.value : '';
        const teacher = teacherFilter ? teacherFilter.value : '';
        const mode = modeFilter ? modeFilter.value : '';
        const hideEmpty = hideEmptyCheckbox ? hideEmptyCheckbox.checked : false;

        let visibleTotal = 0;
        items.forEach((el) => {
            const matchSearch = !q || (el.dataset.search || '').indexOf(q) !== -1;
            const matchClass = !cid || el.dataset.classId === cid;
            const matchTeacher = !teacher || el.dataset.teacher === teacher;
            const matchMode = !mode || el.dataset.mode === mode;
            const isMatched = matchSearch && matchClass && matchTeacher && matchMode;
            el.classList.toggle('is-filtered-out', !isMatched);
            if (isMatched) {
                visibleTotal++;
            }
        });

        rows.forEach((row) => {
            const visibleItems = row.querySelectorAll('[data-atkb-item]:not(.is-filtered-out)').length;
            row.classList.toggle('is-empty-row', visibleItems === 0);
            row.classList.toggle('is-hidden-empty', hideEmpty && visibleItems === 0);
        });

        dailyGroups.forEach((grp) => {
            const visibleInGroup = grp.querySelectorAll('[data-atkb-item]:not(.is-filtered-out)').length;
            grp.style.display = visibleInGroup === 0 ? 'none' : '';
        });

        const hasActiveFilter = Boolean(q || cid || teacher || mode);
        if (resetBtn) {
            resetBtn.classList.toggle('is-visible', hasActiveFilter);
        }
        if (filterEmpty) {
            filterEmpty.classList.toggle('is-visible', hasActiveFilter && visibleTotal === 0);
        }
    };

    [searchInput, classFilter, teacherFilter, modeFilter, hideEmptyCheckbox].forEach((ctrl) => {
        if (!ctrl) return;
        ctrl.addEventListener(ctrl.tagName === 'INPUT' && ctrl.type === 'search' ? 'input' : 'change', applyFilters);
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', () => {
            if (searchInput) searchInput.value = '';
            if (classFilter) {
                classFilter.value = '';
                window.CenterSearchableSelect?.sync(classFilter);
            }
            if (teacherFilter) {
                teacherFilter.value = '';
                window.CenterSearchableSelect?.sync(teacherFilter);
            }
            if (modeFilter) {
                modeFilter.value = '';
                window.CenterFormSelect?.sync(modeFilter);
            }
            applyFilters();
        });
    }

    // Session Detail Modal
    const modal = document.getElementById('atkbDetailModal');
    const closeModal = () => {
        if (!modal) return;
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    };

    const openModal = (payload) => {
        if (!modal || !payload) return;
        document.getElementById('atkbModalTitle').textContent = payload.title || 'Chi tiết buổi học';
        document.getElementById('atkbModalDay').textContent = payload.day || '—';
        document.getElementById('atkbModalTime').textContent = payload.time || '—';
        document.getElementById('atkbModalTeacher').textContent = payload.teacher || '—';
        document.getElementById('atkbModalLocation').textContent = (payload.mode || '') + ' · ' + (payload.location || '—');

        const classLink = document.getElementById('atkbModalClassLink');
        if (payload.classUrl) {
            classLink.href = payload.classUrl;
            classLink.style.display = 'inline-flex';
        } else {
            classLink.style.display = 'none';
        }

        const joinLink = document.getElementById('atkbModalJoinLink');
        if (payload.joinUrl) {
            joinLink.href = payload.joinUrl;
            joinLink.style.display = 'inline-flex';
        } else {
            joinLink.style.display = 'none';
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
    };

    document.querySelectorAll('[data-session]').forEach((el) => {
        el.addEventListener('click', () => {
            try {
                openModal(JSON.parse(el.getAttribute('data-session')));
            } catch (e) {}
        });
    });

    if (modal) {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        document.getElementById('atkbModalClose')?.addEventListener('click', closeModal);
        document.getElementById('atkbModalCloseBtn')?.addEventListener('click', closeModal);
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('is-open')) closeModal();
        });
    }
})();
</script>
@endsection
