<script>
const initializeReferralColumns = () => document.querySelectorAll('[data-referral-columns]:not([data-initialized])').forEach((picker) => {
    picker.dataset.initialized = 'true';
    const table = document.getElementById(picker.dataset.table);
    const options = picker.querySelector('[data-column-options]');
    const headers = Array.from(table.tHead.rows[0].cells);
    const originalWidths = headers.map((header) => header.style.width);
    const originalLayout = table.style.tableLayout;
    const originalMinWidth = table.style.getPropertyValue('--center-data-table-min-width');
    const storageKey = picker.dataset.storageKey;
    const hiddenColumns = new Set();

    try {
        const saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
        if (Array.isArray(saved)) {
            saved.filter((key) => headers.some((header) => header.dataset.column === key)).forEach((key) => hiddenColumns.add(key));
        }
    } catch (error) {}

    if (hiddenColumns.size === headers.length) hiddenColumns.clear();

    const checkboxes = headers.map((header) => {
        const label = document.createElement('label');
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.value = header.dataset.column;
        label.append(input, document.createTextNode(header.textContent.trim()));
        options.append(label);
        return input;
    });

    const applyColumns = () => {
        let visibleWidth = 0;
        const visibleCount = headers.length - hiddenColumns.size;
        headers.forEach((header, index) => {
            const hidden = hiddenColumns.has(header.dataset.column);
            header.hidden = hidden;
            checkboxes[index].checked = hidden;
            checkboxes[index].disabled = visibleCount === 1 && !hidden;
            const columnWidth = parseInt(originalWidths[index], 10) || 130;
            header.style.width = hiddenColumns.size ? columnWidth + 'px' : originalWidths[index];
            if (!hidden) visibleWidth += columnWidth;
            Array.from(table.tBodies[0].rows).forEach((row) => {
                if (row.cells.length === headers.length) row.cells[index].hidden = hidden;
                else if (row.cells.length === 1) row.cells[0].colSpan = visibleCount;
            });
        });
        table.style.tableLayout = hiddenColumns.size ? 'fixed' : originalLayout;
        table.style.setProperty('--center-data-table-min-width', hiddenColumns.size ? Math.max(visibleWidth, 320) + 'px' : originalMinWidth);
        picker.querySelector('[data-hidden-count]').textContent = hiddenColumns.size ? '(' + hiddenColumns.size + ')' : '';
        const wrap = table.closest('.center-data-table-wrap');
        const hint = wrap.parentElement.querySelector('.center-data-table-scroll-hint');
        if (hint) hint.style.display = wrap.scrollWidth > wrap.clientWidth + 1 ? 'flex' : 'none';
        try { localStorage.setItem(storageKey, JSON.stringify(Array.from(hiddenColumns))); } catch (error) {}
    };

    checkboxes.forEach((input) => input.addEventListener('change', () => {
        if (input.checked) hiddenColumns.add(input.value);
        else hiddenColumns.delete(input.value);
        applyColumns();
    }));
    picker.querySelector('[data-show-columns]').addEventListener('click', () => {
        hiddenColumns.clear();
        applyColumns();
    });
    picker.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            picker.open = false;
            picker.querySelector('summary').focus();
        }
    });
    applyColumns();
    picker.hidden = false;
});
initializeReferralColumns();
document.addEventListener('referral:details-updated', initializeReferralColumns);
document.addEventListener('click', (event) => {
    document.querySelectorAll('[data-referral-columns][open]').forEach((picker) => {
        if (!picker.contains(event.target)) picker.open = false;
    });
});
</script>
