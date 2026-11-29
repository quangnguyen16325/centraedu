(function () {
    const box = document.querySelector('.jlpt-exam-lb[data-url]:not([data-bound])');

    if (!box) {
        return;
    }

    box.setAttribute('data-bound', '1');
    const url = box.getAttribute('data-url');
    const currentMasv = box.getAttribute('data-current-masv') || '';
    const youBadge = box.getAttribute('data-you-badge') || '';
    const emptyScore = box.getAttribute('data-empty-score') || '';
    const messageNoScores = box.getAttribute('data-message-no-scores') || '';
    const tabKey = box.getAttribute('data-tab-key') || '';
    const topRankLimit = Number(box.getAttribute('data-top-rank-limit') || 3);
    const scoreDecimals = Number(box.getAttribute('data-score-decimals') || 1);
    const scoreSuffix = box.getAttribute('data-score-suffix') || '';
    const variant = box.getAttribute('data-variant') || '';
    const loadingEl = box.querySelector('[data-state="loading"]');
    const emptyEl = box.querySelector('[data-state="empty"]');
    const errorEl = box.querySelector('[data-state="error"]');
    const tableWrap = box.querySelector('[data-state="table"]');
    const paginationEl = box.querySelector('[data-pagination]');
    const tbody = box.querySelector('tbody');

    function showState(name) {
        [loadingEl, emptyEl, errorEl, tableWrap].forEach(function (el) {
            if (el) {
                el.hidden = el.getAttribute('data-state') !== name;
            }
        });
    }

    function formatScore(value, count) {
        if (!count) {
            return emptyScore;
        }

        return Number(value).toFixed(scoreDecimals) + scoreSuffix;
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, function (ch) {
            return ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[ch];
        });
    }

    function isCurrentRow(row) {
        return Boolean(row.is_current) || (currentMasv && currentMasv === String(row.masv || ''));
    }

    function studentCellHtml(row, current) {
        return '<td><div class="jlpt-exam-lb__name">' + escapeHtml(row.name || '')
            + (current ? '<em>' + escapeHtml(youBadge) + '</em>' : '')
            + '</div>'
            + '<div class="jlpt-exam-lb__code">' + escapeHtml(row.masv || '') + '</div></td>';
    }

    function examRowHtml(row, current, rankClass) {
        const testCount = (row.quiz_count || 0) + (row.test_count || 0);

        return '<tr class="' + (current ? 'is-current' : '') + '">'
            + '<td class="jlpt-exam-lb__rank' + rankClass + '">' + row.rank + '</td>'
            + studentCellHtml(row, current)
            + '<td>' + formatScore(row.kiem_tra_avg, testCount) + '</td>'
            + '<td>' + formatScore(row.mock_avg, row.mock_count) + '</td>'
            + '<td class="jlpt-exam-lb__points">' + row.ranking_points + '</td>'
            + '</tr>';
    }

    function certificateRowHtml(row, current, rankClass) {
        return '<tr class="' + (current ? 'is-current' : '') + '">'
            + '<td class="jlpt-exam-lb__rank' + rankClass + '">' + row.rank + '</td>'
            + studentCellHtml(row, current)
            + '<td>' + escapeHtml(row.cert_type || emptyScore) + '</td>'
            + '<td><div class="jlpt-exam-lb__name">' + escapeHtml(row.cert_title || emptyScore) + '</div>'
            + '<div class="jlpt-exam-lb__code">' + escapeHtml(row.certificate_no || '') + '</div></td>'
            + '<td>' + escapeHtml(row.issue_date || emptyScore) + '</td>'
            + '<td class="jlpt-exam-lb__points">' + row.ranking_points + '</td>'
            + '</tr>';
    }

    function tableRowHtml(row) {
        const current = isCurrentRow(row);
        const rankClass = row.rank <= topRankLimit ? ' is-top-' + row.rank : '';

        if ('exam' === variant || '' === variant) {
            return examRowHtml(row, current, rankClass);
        }

        return certificateRowHtml(row, current, rankClass);
    }

    function hideUnavailable() {
        box.hidden = true;
        const tab = document.querySelector('.cd-tab[data-tab="' + tabKey + '"]');
        const panel = document.getElementById('tab-' + tabKey);

        if (tab) {
            tab.style.display = 'none';
        }

        if (panel) {
            panel.style.display = 'none';
        }
    }

    function renderPage(payload) {
        const ranking = payload.ranking || [];

        if (!ranking.length || !payload.has_rows) {
            emptyEl.textContent = payload.empty_message || messageNoScores;
            showState('empty');

            return;
        }

        tbody.innerHTML = ranking.map(tableRowHtml).join('');
        paginationEl.innerHTML = payload.pagination_html || '';
        showState('table');
    }

    function load(requestUrl) {
        fetch(requestUrl, {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin'
        }).then(function (response) {
            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error();
            }

            return response.json().then(function (payload) {
                return { ok: response.ok, payload: payload };
            });
        }).then(function (result) {
            const payload = result.payload || {};

            if (false === payload.available) {
                hideUnavailable();

                return;
            }

            if (!result.ok || payload.error) {
                showState('error');

                return;
            }

            renderPage(payload);
        }).catch(function () {
            showState('error');
        });
    }

    paginationEl.addEventListener('click', function (event) {
        const link = event.target.closest('a');

        if (!link || !paginationEl.contains(link)) {
            return;
        }

        event.preventDefault();
        load(link.href);
    });

    load(url);
})();
