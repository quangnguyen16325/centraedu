(() => {
    const menu = document.getElementById('sidebar-menu-v2');
    const box = menu ? menu.querySelector('[data-sidebar-search]') : null;

    if (!menu || !box) {
        return;
    }

    const input = box.querySelector('.csb-search-input');
    const results = document.getElementById('csbSearchResults');
    const kbd = box.querySelector('.csb-search-kbd');
    const isMac = /Mac|iPhone|iPad/.test(navigator.platform || navigator.userAgent);
    const MAX_RESULTS = 12;
    let matches = [];
    let activeIndex = -1;

    if (kbd && isMac) {
        kbd.textContent = '⌘K';
    }

    const normalizeChar = (char) => char
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .toLowerCase();

    const normalize = (text) => Array.from(text).map(normalizeChar).join('');

    const linkLabel = (link) => Array.from(link.childNodes)
        .filter((node) => node.nodeType === Node.TEXT_NODE)
        .map((node) => node.textContent)
        .join(' ')
        .replace(/\s+/g, ' ')
        .trim();

    const buildIndex = () => Array.from(menu.querySelectorAll('.center-menu-group a[href]'))
        .filter((link) => !link.classList.contains('sidebar-dropdown-toggle')
            && !link.closest('.center-menu-group-disabled')
            && '#' !== link.getAttribute('href'))
        .map((link) => {
            const group = link.closest('.center-menu-group');
            const groupLabel = group
                ? (group.querySelector('.center-menu-group-toggle > span')?.textContent || '').replace(/\s+/g, ' ').trim()
                : '';
            const parentToggle = link.closest('.child_menu')?.parentElement?.querySelector(':scope > a.sidebar-dropdown-toggle');
            const parentLabel = parentToggle ? linkLabel(parentToggle) : '';
            const label = linkLabel(link) || (link.getAttribute('title') || '').trim();
            const path = [groupLabel, parentLabel].filter(Boolean).join(' › ');

            return {
                href: link.getAttribute('href'),
                label,
                path,
                normalizedLabel: normalize(label),
                normalizedPath: normalize(path),
            };
        })
        .filter((item) => '' !== item.label);

    let index = null;

    const escapeHtml = (text) => text
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');

    const highlight = (label, tokens) => {
        const chars = Array.from(label);
        const normalizedChars = chars.map(normalizeChar);
        const marked = new Array(chars.length).fill(false);
        const flat = normalizedChars.join('');
        const offsets = [];
        let position = 0;

        normalizedChars.forEach((value) => {
            offsets.push(position);
            position += value.length;
        });

        tokens.forEach((token) => {
            let from = flat.indexOf(token);

            while (-1 !== from) {
                const to = from + token.length;

                offsets.forEach((offset, charIndex) => {
                    if (offset >= from && offset < to) {
                        marked[charIndex] = true;
                    }
                });
                from = flat.indexOf(token, to);
            }
        });

        return chars.map((char, charIndex) => marked[charIndex]
            ? '<mark>' + escapeHtml(char) + '</mark>'
            : escapeHtml(char)).join('').replace(/<\/mark><mark>/g, '');
    };

    const setActive = (nextIndex) => {
        const items = Array.from(results.querySelectorAll('.csb-result'));

        activeIndex = items.length ? (nextIndex + items.length) % items.length : -1;
        items.forEach((item, itemIndex) => {
            const isActive = itemIndex === activeIndex;

            item.classList.toggle('is-active', isActive);
            item.setAttribute('aria-selected', isActive ? 'true' : 'false');

            if (isActive) {
                item.scrollIntoView({ block: 'nearest' });
            }
        });
    };

    const close = () => {
        results.hidden = true;
        results.innerHTML = '';
        input.setAttribute('aria-expanded', 'false');
        matches = [];
        activeIndex = -1;
    };

    const search = () => {
        const tokens = normalize(input.value).split(/\s+/).filter(Boolean);

        if (!tokens.length) {
            close();

            return;
        }

        index = index || buildIndex();
        matches = index
            .map((item) => {
                const haystack = item.normalizedLabel + ' ' + item.normalizedPath;

                if (!tokens.every((token) => haystack.includes(token))) {
                    return null;
                }

                const query = tokens.join(' ');
                let score = 0;

                if (item.normalizedLabel.startsWith(query)) {
                    score += 4;
                } else if (item.normalizedLabel.includes(query)) {
                    score += 3;
                }

                score += tokens.filter((token) => item.normalizedLabel.includes(token)).length;

                return { item, score };
            })
            .filter(Boolean)
            .sort((left, right) => right.score - left.score)
            .slice(0, MAX_RESULTS)
            .map((entry) => entry.item);

        results.innerHTML = matches.length
            ? matches.map((item, itemIndex) => '<li class="csb-result" role="option" id="csbResult' + itemIndex + '">'
                + '<a href="' + escapeHtml(item.href) + '">'
                + '<span class="csb-result-title">' + highlight(item.label, tokens) + '</span>'
                + (item.path ? '<span class="csb-result-path">' + escapeHtml(item.path) + '</span>' : '')
                + '</a></li>').join('')
            : '<li class="csb-result-empty">Không tìm thấy chức năng phù hợp</li>';
        results.hidden = false;
        input.setAttribute('aria-expanded', 'true');
        setActive(0);
    };

    input.addEventListener('input', search);
    input.addEventListener('focus', () => {
        if ('' !== input.value.trim()) {
            search();
        }
    });

    input.addEventListener('keydown', (event) => {
        if ('ArrowDown' === event.key && matches.length) {
            event.preventDefault();
            setActive(activeIndex + 1);
        } else if ('ArrowUp' === event.key && matches.length) {
            event.preventDefault();
            setActive(activeIndex - 1);
        } else if ('Enter' === event.key && matches[activeIndex]) {
            event.preventDefault();
            window.location.href = matches[activeIndex].href;
        } else if ('Escape' === event.key) {
            input.value = '';
            close();
            input.blur();
        }
    });

    document.addEventListener('click', (event) => {
        if (!box.contains(event.target) && !results.contains(event.target)) {
            close();
        }
    });

    document.addEventListener('keydown', (event) => {
        if ((event.metaKey || event.ctrlKey) && 'k' === event.key.toLowerCase()) {
            if (null === input.offsetParent) {
                return;
            }

            event.preventDefault();
            input.focus();
            input.select();
        }
    });
})();
