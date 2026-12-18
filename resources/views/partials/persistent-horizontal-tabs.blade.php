<script>
(() => {
    document.querySelectorAll('[data-persistent-tab-group]').forEach(group => {
        if (group.dataset.persistentReady === '1') return;

        const nav = group;
        const root = group.closest('[data-persistent-tab-root]') || group.parentElement;
        const viewport = root?.querySelector('[data-persistent-viewport]');
        const track = viewport?.querySelector('[data-persistent-track]');
        const indicator = nav.querySelector('[data-persistent-indicator]');
        const tabs = Array.from(nav.querySelectorAll('[data-persistent-tab]'));
        const panels = Array.from(track?.querySelectorAll('[data-persistent-panel]') || []);
        if (!viewport || !track || !tabs.length || !panels.length) return;

        const panelMap = new Map(panels.map(panel => [panel.dataset.persistentPanel, panel]));
        const validTabs = tabs.filter(tab => panelMap.has(tab.dataset.persistentTab));
        if (!validTabs.length) return;

        group.dataset.persistentReady = '1';
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const scrollPositions = new Map();
        let activeTab = validTabs.find(tab => tab.classList.contains('active'))?.dataset.persistentTab
            || validTabs[0].dataset.persistentTab;
        let pointerStart = null;
        let lastScrollFrame = 0;
        let activePanelObserver = null;

        const activeIndex = () => validTabs.findIndex(tab => tab.dataset.persistentTab === activeTab);

        function updateViewportHeight() {
            const panel = panelMap.get(activeTab);
            if (!panel) return;

            const height = Math.max(panel.scrollHeight, panel.offsetHeight);
            if (height > 0) viewport.style.height = `${height}px`;
        }

        function observeActivePanel() {
            if (activePanelObserver) activePanelObserver.disconnect();
            updateViewportHeight();

            if (!('ResizeObserver' in window)) return;
            const panel = panelMap.get(activeTab);
            if (!panel) return;

            activePanelObserver = new ResizeObserver(updateViewportHeight);
            activePanelObserver.observe(panel);
        }

        function positionIndicator(animate = true) {
            const tab = validTabs.find(item => item.dataset.persistentTab === activeTab);
            if (!tab || !indicator) return;
            if (!animate || reducedMotion) indicator.style.transition = 'none';
            indicator.style.width = `${tab.offsetWidth}px`;
            indicator.style.transform = `translate3d(${tab.offsetLeft}px,0,0)`;
            if (!animate || reducedMotion) requestAnimationFrame(() => indicator.style.removeProperty('transition'));
        }

        function positionTrack(animate = true) {
            if (!animate || reducedMotion) track.style.transition = 'none';
            track.style.transform = `translate3d(${-activeIndex() * 100}%,0,0)`;
            if (!animate || reducedMotion) requestAnimationFrame(() => track.style.removeProperty('transition'));
        }

        function updateAccessibility() {
            validTabs.forEach(tab => {
                const selected = tab.dataset.persistentTab === activeTab;
                tab.classList.toggle('active', selected);
                tab.setAttribute('aria-selected', selected ? 'true' : 'false');
                tab.tabIndex = selected ? 0 : -1;
                const panel = panelMap.get(tab.dataset.persistentTab);
                panel.setAttribute('aria-hidden', selected ? 'false' : 'true');
                panel.inert = !selected;
            });
        }

        function keepTabVisible(tab) {
            const left = tab.offsetLeft;
            const right = left + tab.offsetWidth;
            const visibleLeft = nav.scrollLeft;
            const visibleRight = visibleLeft + nav.clientWidth;
            if (left < visibleLeft) {
                nav.scrollTo({ left: Math.max(0, left - 12), behavior: reducedMotion ? 'auto' : 'smooth' });
            } else if (right > visibleRight) {
                nav.scrollTo({ left: right - nav.clientWidth + 12, behavior: reducedMotion ? 'auto' : 'smooth' });
            }
        }

        function scrollToTop() {
            scrollPositions.set(activeTab, 0);
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' });
        }

        function activate(name, resetIfActive = true) {
            if (!panelMap.has(name)) return;
            if (name === activeTab) {
                if (resetIfActive) scrollToTop();
                return;
            }

            const previousTab = activeTab;
            const currentScroll = window.scrollY || window.pageYOffset || 0;
            scrollPositions.set(previousTab, currentScroll);

            activeTab = name;
            updateAccessibility();
            positionTrack(true);
            positionIndicator(true);
            observeActivePanel();

            const tab = validTabs.find(item => item.dataset.persistentTab === name);
            if (tab) keepTabVisible(tab);

            const targetScroll = scrollPositions.has(name) ? scrollPositions.get(name) : currentScroll;
            requestAnimationFrame(() => {
                window.scrollTo({ top: targetScroll, behavior: 'auto' });
                scrollPositions.set(name, window.scrollY || window.pageYOffset || 0);
            });

            window.dispatchEvent(new CustomEvent('creativo:persistent-tab-change', {
                detail: { group: group.dataset.persistentTabGroup, tab: name, previous: previousTab }
            }));
        }

        validTabs.forEach((tab, index) => {
            tab.addEventListener('click', () => activate(tab.dataset.persistentTab));
            tab.addEventListener('keydown', event => {
                if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
                event.preventDefault();
                let nextIndex = index;
                if (event.key === 'ArrowLeft') nextIndex = Math.max(0, index - 1);
                if (event.key === 'ArrowRight') nextIndex = Math.min(validTabs.length - 1, index + 1);
                if (event.key === 'Home') nextIndex = 0;
                if (event.key === 'End') nextIndex = validTabs.length - 1;
                const nextTab = validTabs[nextIndex];
                activate(nextTab.dataset.persistentTab);
                nextTab.focus();
            });
        });

        document.addEventListener('click', event => {
            const target = event.target.closest('[data-persistent-tab-target]');
            if (!target) return;
            const belongsToGroup = group.contains(target)
                || (group.dataset.persistentTabGroup === 'dashboard' && Boolean(target.closest('.fd-wrap')));
            if (belongsToGroup) activate(target.dataset.persistentTabTarget);
        });

        viewport.addEventListener('pointerdown', event => {
            if (!event.isPrimary || event.pointerType === 'mouse') return;
            pointerStart = { x: event.clientX, y: event.clientY };
        }, { passive: true });

        viewport.addEventListener('pointerup', event => {
            if (!pointerStart || event.pointerType === 'mouse') return;
            const deltaX = event.clientX - pointerStart.x;
            const deltaY = event.clientY - pointerStart.y;
            pointerStart = null;
            if (Math.abs(deltaX) < 48 || Math.abs(deltaX) < Math.abs(deltaY) * 1.25) return;
            const index = activeIndex();
            const next = deltaX < 0 ? validTabs[index + 1] : validTabs[index - 1];
            if (next) activate(next.dataset.persistentTab);
        }, { passive: true });
        viewport.addEventListener('pointercancel', () => { pointerStart = null; }, { passive: true });

        window.addEventListener('scroll', () => {
            if (lastScrollFrame) return;
            lastScrollFrame = requestAnimationFrame(() => {
                scrollPositions.set(activeTab, window.scrollY || window.pageYOffset || 0);
                lastScrollFrame = 0;
            });
        }, { passive: true });

        window.addEventListener('resize', () => positionIndicator(false), { passive: true });
        positionTrack(false);
        updateAccessibility();
        observeActivePanel();
        positionIndicator(false);
    });
})();
</script>
