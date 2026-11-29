(function () {
    'use strict';

    const mobileQuery = window.matchMedia('(max-width: 991px)');
    const body = document.body;
    const menuToggle = document.getElementById('menu_toggle');
    const sidebar = document.querySelector('.col-md-3.left_col');
    const backdrop = document.querySelector('.center-admin-sidebar-backdrop');
    const accountMenu = document.querySelector('.center-account-menu');
    const accountToggle = document.querySelector('[data-center-account-toggle]');
    const accountDropdown = document.getElementById('centerDropMenu');
    const notifyMenu = document.querySelector('.center-notify-menu');
    const notifyToggle = document.querySelector('[data-center-notify-toggle]');
    const notifyPanel = document.getElementById('centerNotifyPanel');
    const notifyList = document.getElementById('centerNotifyList');
    const notifyDot = document.querySelector('.center-notify-dot');
    const notifyReadAll = document.querySelector('[data-center-notify-readall]');

    if (!menuToggle || !sidebar || !backdrop) {
        return;
    }

    const syncMenuToggleState = () => {
        const isOpen = mobileQuery.matches
            ? body.classList.contains('center-admin-sidebar-open')
            : !body.classList.contains('nav-sm');

        menuToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        menuToggle.setAttribute('aria-label', isOpen ? 'Đóng menu điều hướng' : 'Mở menu điều hướng');
    };

    const setSidebarState = (isOpen) => {
        const shouldOpen = Boolean(isOpen && mobileQuery.matches);

        body.classList.toggle('center-admin-sidebar-open', shouldOpen);
        syncMenuToggleState();
    };

    let sidebarResizeTimer = null;

    const toggleDesktopSidebar = () => {
        const isExpanded = body.classList.contains('nav-md');

        body.classList.add('is-sidebar-transitioning');
        body.classList.toggle('nav-md', !isExpanded);
        body.classList.toggle('nav-sm', isExpanded);
        syncMenuToggleState();

        if (sidebarResizeTimer) {
            clearTimeout(sidebarResizeTimer);
        }

        sidebarResizeTimer = window.setTimeout(() => {
            body.classList.remove('is-sidebar-transitioning');
            window.dispatchEvent(new Event('resize'));
        }, 280);
    };

    const closeAccountMenu = () => {
        if (!accountMenu || !accountToggle || !accountDropdown) {
            return;
        }

        accountMenu.classList.remove('is-open');
        accountToggle.setAttribute('aria-expanded', 'false');
        accountDropdown.hidden = true;
    };

    const toggleAccountMenu = () => {
        if (!accountMenu || !accountToggle || !accountDropdown) {
            return;
        }

        const isOpen = accountMenu.classList.toggle('is-open');
        accountToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        accountDropdown.hidden = !isOpen;
    };

    const postNotify = (url, payload) => {
        const token = document.querySelector('meta[name="csrf-token"]');

        return fetch(url, {
            method: 'POST',
            keepalive: true,
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': token ? token.getAttribute('content') : '',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(payload || {})
        });
    };

    const buildNotifyItem = (item) => {
        const row = document.createElement('a');
        row.href = item.type === 'makeup'
            ? notifyList.dataset.makeupUrl + '?focus=' + encodeURIComponent(item.source + ':' + item.id)
            : notifyList.dataset.targetUrl + '?focus=' + encodeURIComponent(item.role + ':' + item.id);
        row.className = 'center-notify-item' + (item.is_read ? '' : ' is-unread');
        row.addEventListener('click', () => postNotify(notifyList.dataset.readUrl, {type_key: item.type_key, id: item.id}));

        const icon = document.createElement('span');
        icon.className = 'center-notify-icon';
        icon.innerHTML = item.type === 'makeup'
            ? '<i class="fa fa-calendar" aria-hidden="true"></i>'
            : '<i class="fa fa-bell" aria-hidden="true"></i>';

        const body = document.createElement('span');
        body.className = 'center-notify-body';

        const text = document.createElement('span');
        text.className = 'center-notify-text';

        const strong = (value) => {
            const node = document.createElement('strong');
            node.textContent = value;

            return node;
        };

        if (item.type === 'makeup') {
            text.append('Phòng đào tạo vừa tạo lịch dạy bù');

            if (item.class_name) {
                text.append(' lớp ', strong(item.class_name));
            }

            if (item.name) {
                text.append(' - giảng viên ', strong(item.name));
            }

            if (item.leave_date) {
                text.append(' ngày ', strong(item.leave_date), ' (' + item.time_range + ')');
            }
        } else {
            text.append(item.label + ' ', strong(item.name), ' đã xin nghỉ buổi học');

            if (item.class_name) {
                text.append(' lớp ', strong(item.class_name));
            }

            if (item.leave_date) {
                text.append(' ngày ', strong(item.leave_date));
            }
        }

        const meta = document.createElement('span');
        meta.className = 'center-notify-meta';

        const time = document.createElement('span');
        time.className = 'center-notify-time';
        time.innerHTML = '<i class="fa fa-clock-o" aria-hidden="true"></i> ';
        time.append(item.time_ago);
        meta.append(time);

        if (item.email) {
            const mail = document.createElement('span');
            mail.className = 'center-notify-mail';
            mail.title = item.email;
            mail.innerHTML = '<i class="fa fa-user" aria-hidden="true"></i> ';
            mail.append(item.email);
            meta.append(mail);
        }

        if (item.is_pending) {
            const tag = document.createElement('span');
            tag.className = 'center-notify-tag';
            tag.textContent = 'Cần duyệt';
            body.append(tag);
        }

        body.append(text, meta);

        const state = document.createElement('span');
        state.className = 'center-notify-state';

        row.append(icon, body, state);

        return row;
    };

    const loadNotifications = () => {
        if (!notifyList || !notifyList.dataset.url) {
            return;
        }

        fetch(notifyList.dataset.url, {
            headers: {'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest'},
            credentials: 'same-origin'
        })
            .then((response) => (response.ok ? response.json() : Promise.reject(response)))
            .then((data) => {
                const items = Array.isArray(data.items) ? data.items : [];

                notifyList.replaceChildren();

                if (!items.length) {
                    notifyList.innerHTML = '<div class="center-notify-empty">Chưa có thông báo</div>';
                } else {
                    items.forEach((item) => notifyList.appendChild(buildNotifyItem(item)));
                }

                if (notifyReadAll) {
                    notifyReadAll.disabled = !(Number(data.unread_count) > 0);
                }

                if (notifyDot) {
                    const pending = Number(data.unread_count) || 0;

                    notifyDot.textContent = pending > 99 ? '99+' : String(pending);
                    notifyDot.hidden = pending <= 0;
                }
            })
            .catch(() => {
                notifyList.innerHTML = '<div class="center-notify-empty">Chưa có thông báo</div>';

                if (notifyDot) {
                    notifyDot.hidden = true;
                }
            });
    };

    const setNotifyState = (isOpen) => {
        if (!notifyMenu || !notifyToggle || !notifyPanel) {
            return;
        }

        notifyMenu.classList.toggle('is-open', isOpen);
        notifyToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        notifyPanel.hidden = !isOpen;

        if (isOpen) {
            loadNotifications();
        }
    };

    document.addEventListener('click', (event) => {
        const target = event.target instanceof Element ? event.target : null;

        if (!target) {
            return;
        }

        if (target.closest('#menu_toggle')) {
            if (!mobileQuery.matches) {
                event.preventDefault();
                event.stopImmediatePropagation();
                toggleDesktopSidebar();
                return;
            }

            event.preventDefault();
            event.stopImmediatePropagation();
            setSidebarState(!body.classList.contains('center-admin-sidebar-open'));
            return;
        }

        if (target.closest('.center-admin-sidebar-backdrop')) {
            setSidebarState(false);
            return;
        }

        if (target.closest('[data-center-notify-readall]')) {
            event.preventDefault();
            postNotify(notifyList.dataset.readAllUrl).then(loadNotifications);
            return;
        }

        if (target.closest('[data-center-notify-toggle]')) {
            event.preventDefault();
            closeAccountMenu();
            setNotifyState(!notifyMenu.classList.contains('is-open'));
            return;
        }

        if (target.closest('[data-center-account-toggle]')) {
            event.preventDefault();
            setNotifyState(false);
            toggleAccountMenu();
            return;
        }

        if (notifyMenu && !notifyMenu.contains(target)) {
            setNotifyState(false);
        }

        if (accountMenu && !accountMenu.contains(target)) {
            closeAccountMenu();
        }

        if (mobileQuery.matches) {
            const link = target.closest('.left_col a[href]');

            if (link && !link.classList.contains('sidebar-dropdown-toggle') && !link.classList.contains('center-access-disabled')) {
                setSidebarState(false);
            }
        }
    }, true);

    document.addEventListener('keydown', (event) => {
        if (event.key !== 'Escape') {
            return;
        }

        setSidebarState(false);
        closeAccountMenu();
        setNotifyState(false);
    });

    const handleViewportChange = (event) => {
        if (!event.matches) {
            setSidebarState(false);
        } else {
            syncMenuToggleState();
        }

        closeAccountMenu();
    };

    const findCurrentMenuGroup = (groups) => {
        const path = window.location.pathname.replace(/\/+$/, '');
        const current = path + window.location.search;
        let bestGroup = null;
        let bestScore = -1;

        groups.forEach((group) => {
            if (group.querySelector('.active') && bestScore < 9000) {
                bestGroup = group;
                bestScore = 9000;
            }

            group.querySelectorAll('a[href]').forEach((link) => {
                const linkPath = link.pathname.replace(/\/+$/, '');
                let score = -1;

                if (linkPath + link.search === current) {
                    score = 10000;
                } else if (!link.search && linkPath !== '/admincp/center' && path.startsWith(linkPath + '/')) {
                    score = linkPath.length;
                }

                if (score > bestScore) {
                    bestGroup = group;
                    bestScore = score;
                }
            });
        });

        return bestGroup;
    };

    const initSidebarGroups = () => {
        const menu = document.getElementById('sidebar-menu-v2');
        const storageKey = 'center-admin-sidebar-groups';

        if (!menu) {
            return;
        }

        const groups = Array.from(menu.querySelectorAll('.center-menu-group'));
        let openKeys = [];

        try {
            openKeys = JSON.parse(sessionStorage.getItem(storageKey) || '[]');
        } catch (error) {
            openKeys = [];
        }

        if (!Array.isArray(openKeys)) {
            openKeys = [];
        }

        const setGroupOpen = (group, isOpen) => {
            const toggle = group.querySelector('.center-menu-group-toggle');

            group.classList.toggle('is-open', isOpen);

            if (toggle) {
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            }
        };

        const saveOpenGroup = (key, isOpen) => {
            openKeys = openKeys.filter((openKey) => openKey !== key);

            if (isOpen) {
                openKeys.push(key);
            }

            try {
                sessionStorage.setItem(storageKey, JSON.stringify(openKeys));
            } catch (error) {
            }
        };

        const currentGroup = findCurrentMenuGroup(groups);

        groups.forEach((group) => {
            const toggle = group.querySelector('.center-menu-group-toggle');

            setGroupOpen(group, group === currentGroup || openKeys.includes(group.dataset.menuGroup));

            group.querySelectorAll('a[href]').forEach((link) => {
                const label = Array.from(link.childNodes)
                    .filter((node) => node.nodeType === Node.TEXT_NODE)
                    .map((node) => node.textContent)
                    .join(' ')
                    .replace(/\s+/g, ' ')
                    .trim();

                if (label && !link.hasAttribute('title')) {
                    link.setAttribute('title', label);
                }
            });

            if (toggle) {
                toggle.addEventListener('click', () => {
                    const isOpen = !group.classList.contains('is-open');

                    setGroupOpen(group, isOpen);
                    saveOpenGroup(group.dataset.menuGroup, isOpen);
                });
            }
        });
    };

    const initSidebarScrollMemory = () => {
        const scroller = sidebar.querySelector('.left_col.scroll-view');
        const storageKey = 'center-admin-sidebar-scroll';

        if (!scroller) {
            return;
        }

        let savedPosition = 0;

        try {
            savedPosition = Number(sessionStorage.getItem(storageKey)) || 0;
        } catch (error) {
            return;
        }

        let userScrolled = false;

        const restore = () => {
            if (!userScrolled && savedPosition > 0) {
                scroller.scrollTop = savedPosition;
            }
        };

        ['wheel', 'touchstart', 'keydown', 'mousedown'].forEach((type) => {
            scroller.addEventListener(type, () => {
                userScrolled = true;
            }, {passive: true, once: true});
        });

        // Re-apply after the theme's slideDown of the active menu group, which changes the menu height.
        restore();
        window.addEventListener('load', restore);
        window.setTimeout(restore, 600);

        window.addEventListener('pagehide', () => {
            try {
                sessionStorage.setItem(storageKey, String(scroller.scrollTop));
            } catch (error) {
            }
        });
    };

    if (typeof mobileQuery.addEventListener === 'function') {
        mobileQuery.addEventListener('change', handleViewportChange);
    } else {
        mobileQuery.addListener(handleViewportChange);
    }

    initSidebarGroups();
    initSidebarScrollMemory();
    syncMenuToggleState();
    loadNotifications();
    setInterval(() => {
        if (!document.hidden) {
            loadNotifications();
        }
    }, 60000);
}());
