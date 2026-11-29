(function () {
    'use strict';

    function initCenterTableScrollHints() {
        const updateHints = () => {
            const panels = document.querySelectorAll('.center-data-table-panel');
            
            if (panels.length > 0) {
                panels.forEach((panel) => {
                    const wrap = panel.querySelector('.center-data-table-wrap');
                    const hint = panel.querySelector('.center-data-table-scroll-hint');
                    
                    if (wrap && hint) {
                        const hasOverflow = wrap.scrollWidth > (wrap.clientWidth + 1);
                        hint.style.display = hasOverflow ? 'flex' : 'none';
                    }
                });
            }

            const standaloneWraps = document.querySelectorAll('.center-data-table-wrap');
            standaloneWraps.forEach((wrap) => {
                const prev = wrap.previousElementSibling;
                
                if (prev && prev.classList.contains('center-data-table-scroll-hint')) {
                    const hasOverflow = wrap.scrollWidth > (wrap.clientWidth + 1);
                    prev.style.display = hasOverflow ? 'flex' : 'none';
                }
            });
        };

        if (typeof ResizeObserver !== 'undefined') {
            const observer = new ResizeObserver(() => {
                updateHints();
            });

            document.querySelectorAll('.center-data-table-wrap').forEach((wrap) => {
                observer.observe(wrap);
            });
        }

        window.addEventListener('resize', updateHints, { passive: true });
        window.addEventListener('orientationchange', updateHints, { passive: true });

        updateHints();
        setTimeout(updateHints, 100);
        setTimeout(updateHints, 400);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initCenterTableScrollHints);
    } else {
        initCenterTableScrollHints();
    }
})();
