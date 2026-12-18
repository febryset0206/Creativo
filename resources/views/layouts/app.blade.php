
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Creativo') | Creativo</title>

    <!-- Restore sidebar state before rendering -->
    <script>
        try {
            if (localStorage.getItem('creativo-sidebar-collapsed') === '1') {
                document.documentElement.classList.add('sidebar-collapsed');
            }
        } catch (e) {}
    </script>

    <style>
        :root {
            --bg-canvas: #121214;
            --bg-surface: #1a1a1e;
            --bg-raised: #232328;
            --bg-selected: #34343d;

            --border: #2a2a30;

            --text-primary: #f2f3f5;
            --text-secondary: #b5bac1;
            --text-muted: #858b96;

            --primary: #5865f2;
            --primary-hover: #4752c4;
            --danger: #f23f42;

            --sidebar-width: 260px;
            --sidebar-folded: 78px;

            --motion: cubic-bezier(.22, 1, .36, 1);
        }

        * {
            box-sizing: border-box;
        }

        html {
            min-height: 100%;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-canvas);
            color: var(--text-primary);
            font-family: Inter, system-ui, -apple-system, sans-serif;
        }

        button, input {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            color: inherit;
        }

        /* =====================================
           APP STRUCTURE
        ===================================== */

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* =====================================
           HAMBURGER TOGGLE
           
           One button moves between:
           Expanded: outside sidebar, in header
           Folded: inside sidebar, replacing logo
        ===================================== */

        .sidebar-toggle {
            width: 38px;
            height: 38px;

            position: absolute;
            z-index: 100;

            top: 21px;
            right: 14px;

            display: grid;
            place-items: center;

            padding: 0;

            border: 1px solid var(--border);
            border-radius: 11px;

            background: var(--bg-raised);
            color: var(--text-secondary);

            cursor: pointer;

            transition:
                right .34s var(--motion),
                background .18s ease,
                border-color .18s ease,
                color .18s ease,
                transform .18s ease;
        }

        .sidebar-toggle:hover {
            background: var(--bg-selected);
            border-color: #494951;
            color: white;
        }

        .sidebar-toggle:active {
            transform: scale(.92);
        }

        .sidebar-toggle svg {
            width: 20px;
            height: 20px;
            overflow: visible;
        }

        .sidebar-toggle .hamburger-line {
            stroke-dasharray: 18;
            stroke-dashoffset: 0;
            transition:
                stroke-dashoffset .25s ease,
                transform .25s ease;
            transform-origin: center;
        }

        html.sidebar-collapsed .sidebar-toggle {
            right: 20px;
        }

        /* =====================================
           SIDEBAR
        ===================================== */

        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;

            position: sticky;
            top: 0;

            flex-shrink: 0;

            display: flex;
            flex-direction: column;

            padding: 19px 14px 14px;

            background: var(--bg-surface);
            border-right: 1px solid var(--border);

            transition:
                width .34s var(--motion);
        }

        .sidebar-scroll {
            flex: 1;

            min-height: 0;

            overflow-y: auto;
            overflow-x: hidden;

            padding-right: 3px;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            background: #38383f;
            border-radius: 10px;
        }

        html.sidebar-collapsed .sidebar {
            width: var(--sidebar-folded);
        }

        /* =====================================
           BRAND
        ===================================== */

        .brand {
            min-height: 42px;

            display: flex;
            align-items: center;
            gap: 12px;

            padding: 0 6px;
            margin-bottom: 27px;

            opacity: 1;
            transform: translateX(0);

            transition:
                opacity .19s ease,
                transform .27s var(--motion);

            white-space: nowrap;
        }

        .brand-logo {
            width: 42px;
            height: 42px;

            flex-shrink: 0;

            display: grid;
            place-items: center;

            background: var(--primary);
            color: white;

            border-radius: 15px;
        }

        .brand-name {
            font-size: 18px;
            line-height: 1.1;
            font-weight: 800;
            letter-spacing: -.5px;
        }

        .brand-subtitle {
            margin-top: 4px;
            font-size: 10px;
            color: var(--text-muted);
        }

        html.sidebar-collapsed .brand {
            opacity: 0;
            transform: translateX(-7px);
            pointer-events: none;
        }

        /* =====================================
           SECTION TITLES

           They collapse vertically and fade.
           The menu below moves upward smoothly.
        ===================================== */

        .nav-section-title {
            max-height: 42px;
            overflow: hidden;

            padding: 12px 10px 8px;

            color: var(--text-muted);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;

            opacity: 1;
            transform: translateY(0);

            transition:
                max-height .29s var(--motion),
                padding .29s var(--motion),
                opacity .20s ease,
                transform .29s var(--motion);
        }

        html.sidebar-collapsed .nav-section-title {
            max-height: 0;

            padding-top: 0;
            padding-bottom: 0;

            opacity: 0;
            transform: translateY(-5px);
        }

        /* =====================================
           NORMAL NAVIGATION

           Icon column stays fixed horizontally.
           Only label column collapses.
        ===================================== */

        .nav-link {
            min-height: 43px;

            display: grid;
            grid-template-columns: 21px minmax(0, 1fr);
            align-items: center;
            gap: 12px;

            padding: 0 12px;
            margin: 3px 0;

            border-radius: 11px;

            color: var(--text-secondary);

            font-size: 13px;
            font-weight: 650;

            transition:
                background .16s ease,
                color .16s ease,
                grid-template-columns .28s var(--motion),
                gap .28s var(--motion);
        }

        .nav-link:hover {
            background: var(--bg-raised);
            color: var(--text-primary);
        }

        .nav-link.active {
            background: var(--bg-selected);
            color: var(--text-primary);
        }

        .nav-icon {
            width: 21px;
            height: 21px;

            display: inline-grid;
            place-items: center;

            flex-shrink: 0;
        }

        .nav-label {
            display: block;

            max-width: 180px;
            overflow: hidden;

            white-space: nowrap;

            opacity: 1;
            transform: translateX(0);

            transition:
                max-width .27s var(--motion),
                opacity .18s ease,
                transform .27s var(--motion);
        }

        html.sidebar-collapsed .nav-link {
            grid-template-columns: 21px 0fr;
            gap: 0;
        }

        html.sidebar-collapsed .nav-label {
            max-width: 0;
            opacity: 0;
            transform: translateX(-7px);
        }

        /* =====================================
           FREELANCER MENU
        ===================================== */

        .freelancer-group {
            margin: 7px 0;
            overflow: visible;
        }

        .freelancer-toggle {
            min-height: 43px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;

            padding: 0 12px;

            background: rgba(88, 101, 242, .12);

            border: 1px solid rgba(88, 101, 242, .25);
            border-radius: 11px;

            color: #aeb5ff;

            cursor: pointer;
            list-style: none;

            font-size: 12px;
            font-weight: 750;
        }

        .freelancer-toggle::-webkit-details-marker {
            display: none;
        }

        .freelancer-toggle:hover {
            background: rgba(88, 101, 242, .19);
        }

        .freelancer-toggle-left {
            display: flex;
            align-items: center;
            gap: 11px;

            min-width: 0;
        }

        .freelancer-chevron {
            flex-shrink: 0;
            transition:
                transform .23s var(--motion),
                opacity .18s ease;
        }

        .freelancer-group[open] .freelancer-chevron {
            transform: rotate(90deg);
        }

        .freelancer-sub {
            margin-left: 16px;
            padding: 5px 0 5px 13px;

            border-left: 2px solid var(--primary);
        }

        .freelancer-sub a {
            min-height: 39px;

            display: flex;
            align-items: center;
            gap: 10px;

            padding: 0 10px;
            margin: 3px 0;

            border-radius: 9px;

            color: var(--text-secondary);

            font-size: 12px;
            font-weight: 650;
        }

        .freelancer-sub a:hover,
        .freelancer-sub a.active {
            background: rgba(88, 101, 242, .15);
            color: #aeb5ff;
        }

        .freelancer-mark {
            width: 8px;
            height: 8px;

            flex-shrink: 0;

            border-radius: 50%;
            background: var(--primary);
        }

        html.sidebar-collapsed .freelancer-toggle {
            justify-content: flex-start;
        }

        html.sidebar-collapsed .freelancer-toggle-left {
            gap: 0;
        }

        html.sidebar-collapsed .freelancer-toggle .nav-label,
        html.sidebar-collapsed .freelancer-chevron {
            max-width: 0;
            opacity: 0;
            overflow: hidden;
        }

        /* Flyout is portalled to <body> while the sidebar is collapsed. */
        .freelancer-sub.freelancer-sub-flyout {
            position: fixed;
            z-index: 2147483647;
            width: 230px;
            max-height: calc(100vh - 24px);
            overflow-y: auto;
            margin: 0;
            padding: 9px;
            border: 1px solid var(--border);
            border-radius: 13px;
            border-left: 1px solid var(--border);
            background: var(--bg-surface);
            box-shadow: 0 14px 38px rgba(0, 0, 0, .48);
            opacity: 1;
            transform: translate3d(0, 0, 0);
            will-change: left, top;
            transition:
                left .30s cubic-bezier(.22, 1, .36, 1),
                top .30s cubic-bezier(.22, 1, .36, 1),
                opacity .18s ease,
                transform .30s cubic-bezier(.22, 1, .36, 1);
        }

        .freelancer-sub.freelancer-sub-flyout a {
            white-space: nowrap;
        }

        /* =====================================
           UPGRADE CARD
        ===================================== */

        .sidebar-upgrade-card {
            max-height: 190px;
            overflow: hidden;

            padding: 14px;
            margin-top: 18px;

            background: rgba(88, 101, 242, .10);

            border: 1px solid rgba(88, 101, 242, .3);
            border-radius: 16px;

            opacity: 1;

            transition:
                max-height .28s var(--motion),
                padding .28s var(--motion),
                margin .28s var(--motion),
                opacity .18s ease;
        }

        .upgrade-card strong {
            display: block;
            font-size: 12px;
        }

        .sidebar-upgrade-card p {
            margin: 7px 0 12px;

            color: var(--text-secondary);

            font-size: 11px;
            line-height: 1.6;
        }

        .sidebar-upgrade-button {
            min-height: 37px;

            display: grid;
            place-items: center;

            border-radius: 10px;

            background: var(--primary);
            color: white;

            font-size: 11px;
            font-weight: 750;
        }

        .sidebar-upgrade-button:hover {
            background: var(--primary-hover);
        }

        html.sidebar-collapsed .sidebar-upgrade-card {
            max-height: 0;
            padding-top: 0;
            padding-bottom: 0;
            margin-top: 0;
            opacity: 0;
            border-width: 0;
        }

        /* =====================================
           SIDEBAR USER
        ===================================== */

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;

            padding: 11px;
            margin-top: 12px;

            border: 1px solid var(--border);
            background: var(--bg-raised);

            border-radius: 15px;

            transition:
                padding .28s var(--motion),
                justify-content .28s var(--motion);
        }

        .avatar-placeholder {
            width: 38px;
            height: 38px;

            display: grid;
            place-items: center;

            flex-shrink: 0;

            border-radius: 50%;

            background: linear-gradient(
                135deg,
                #5865f2,
                #a855f7
            );

            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .sidebar-user .avatar-placeholder {
            transform: scale(1);
            transform-origin: left center;
            transition: transform .28s var(--motion);
        }

        .sidebar-login-button {
            color: var(--text-primary);
            cursor: pointer;
            border-color: rgba(88, 101, 242, .38);
            background: rgba(88, 101, 242, .12);
            transition:
                background .18s ease,
                border-color .18s ease,
                transform .18s ease;
        }

        .sidebar-login-button:hover {
            background: rgba(88, 101, 242, .2);
            border-color: rgba(88, 101, 242, .65);
            transform: translateY(-1px);
        }

        .sidebar-login-icon {
            width: 38px;
            height: 38px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            background: var(--primary);
            color: #fff;
        }

        .sidebar-user-info {
            min-width: 0;
            flex: 1;

            opacity: 1;

            transition:
                opacity .18s ease,
                transform .25s var(--motion);
        }

        .sidebar-user-name {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;

            font-size: 12px;
            font-weight: 750;
        }

        .sidebar-user-handle {
            overflow: hidden;
            white-space: nowrap;
            text-overflow: ellipsis;

            margin-top: 3px;

            color: var(--text-muted);
            font-size: 10px;
        }

        html.sidebar-collapsed .sidebar-user {
            padding: 5px;
        }

        html.sidebar-collapsed .sidebar-user .avatar-placeholder {
            transform: scale(.86);
        }

        html.sidebar-collapsed .sidebar-user-info {
            flex: 0;
            max-width: 0;
            opacity: 0;
            transform: translateX(-5px);
            overflow: hidden;
        }

        /* =====================================
           MAIN CONTENT
        ===================================== */

        .app-main {
            flex: 1;
            min-width: 0;
        }

        /* =====================================
           TOPBAR
        ===================================== */

        .topbar {
            height: 66px;

            position: sticky;
            top: 0;
            z-index: 20;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;

            padding: 0 28px;

            border-bottom: 1px solid var(--border);

            background: rgba(26, 26, 30, .94);
            backdrop-filter: blur(14px);
        }

        .topbar-title {
            font-size: 15px;
            font-weight: 750;
        }

        .topbar-mobile-brand {
            display: none;
            align-items: center;
            gap: 9px;

            font-size: 15px;
            font-weight: 800;
        }

        .topbar-mobile-logo {
            width: 31px;
            height: 31px;

            display: grid;
            place-items: center;

            border-radius: 10px;

            background: var(--primary);
            color: white;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .header-icon {
            width: 42px;
            height: 42px;

            position: relative;

            display: grid;
            place-items: center;

            border: 1px solid transparent;
            border-radius: 12px;

            background: transparent;
            color: var(--text-secondary);

            cursor: pointer;
            transition: .15s;
        }

        .header-icon:hover {
            background: var(--bg-raised);
            color: white;
        }

        .mobile-header-only {
            display: none;
        }

        .notification-dot {
            width: 8px;
            height: 8px;

            position: absolute;
            top: 9px;
            right: 9px;

            border-radius: 50%;
            background: var(--danger);
        }

        /* =====================================
           PAGE CONTENT
        ===================================== */

        .page-content {
            width: min(1360px, calc(100vw - 320px));
            max-width: none;

            margin: 0 auto;
            padding: 27px clamp(20px, 2.6vw, 36px) 40px;
        }

        /* Shared sticky tabs: remain just below the fixed-height topbar. */
        .creativo-sticky-tabs {
            position: sticky;
            top: 66px;
            z-index: 19;
            background: var(--bg-canvas);
            scroll-margin-top: 78px;
        }

        #creativo-page-content {
            min-width: 0;
            transition: opacity .16s ease, transform .16s ease;
        }

        #creativo-page-content.is-leaving {
            opacity: .18;
            transform: translateY(5px);
            pointer-events: none;
        }

        #creativo-page-content.is-entering {
            opacity: 0;
            transform: translateY(7px);
        }

        #creativo-page-content.is-entering.is-ready {
            opacity: 1;
            transform: translateY(0);
        }

        @media (max-width: 700px) {
            .creativo-sticky-tabs {
                top: 57px;
                scroll-margin-top: 69px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            #creativo-page-content {
                transition: none !important;
            }
        }

        /* Real moving tab indicator + persistent pill indicator on dashboard tabs. */
        [data-creativo-tab-nav] {
            position: relative;
        }

        [data-creativo-tab-nav] .creativo-tab-indicator {
            position: absolute;
            left: 0;
            z-index: 3;
            display: block;
            padding: 0;
            margin: 0;
            border: 0;
            border-radius: 999px;
            background: var(--primary);
            pointer-events: none;
            will-change: transform, width;
            transition:
                transform 460ms cubic-bezier(.22, 1, .36, 1),
                width 460ms cubic-bezier(.22, 1, .36, 1),
                height 460ms cubic-bezier(.22, 1, .36, 1);
        }

        [data-creativo-tab-nav] .creativo-tab-indicator.is-pill {
            z-index: 0;
            border-radius: 30px;
        }

        [data-creativo-tab-nav].fd-tabs .fd-tab {
            position: relative;
            z-index: 1;
            transition:
                color 240ms ease,
                background-color 240ms ease,
                border-color 240ms ease;
        }

        [data-creativo-tab-nav].fd-tabs .fd-tab.active {
            background: transparent !important;
            border-color: transparent !important;
            color: #fff !important;
        }

        [data-creativo-tab-nav].creativo-tab-nav-ready .fpv-tab.active::after,
        [data-creativo-tab-nav].creativo-tab-nav-ready .orders-tab.active::after,
        [data-creativo-tab-nav].creativo-tab-nav-ready .incoming-tab.active::after {
            opacity: 0 !important;
        }

        [data-creativo-tab-nav].creativo-tab-nav-ready .explore-tab.active {
            border-bottom-color: transparent !important;
        }

        @media (prefers-reduced-motion: reduce) {
            [data-creativo-tab-nav] .creativo-tab-indicator {
                transition: none !important;
            }
        }

        .page-heading {
            margin-bottom: 22px;
        }

        .page-heading h1 {
            margin: 0;

            font-size: 24px;
            font-weight: 800;
            letter-spacing: -.6px;
        }

        .page-heading p {
            margin: 8px 0 0;

            max-width: 650px;

            color: var(--text-secondary);

            font-size: 13px;
            line-height: 1.7;
        }

        .surface-card {
            padding: 21px;

            border: 1px solid var(--border);
            background: var(--bg-surface);

            border-radius: 17px;
        }

        .surface-card h2 {
            margin: 0 0 9px;
            font-size: 16px;
        }

        .surface-card p {
            margin: 0;

            color: var(--text-secondary);

            font-size: 13px;
            line-height: 1.7;
        }

        .welcome-card {
            position: relative;
            overflow: hidden;

            padding: 30px;

            background:
                radial-gradient(
                    circle at 90% 20%,
                    rgba(168, 85, 247, .24),
                    transparent 32%
                ),
                linear-gradient(
                    115deg,
                    #24264a,
                    #20202c
                );

            border: 1px solid #38385e;
            border-radius: 20px;
        }

        .welcome-card h1 {
            margin: 0;

            font-size: clamp(22px, 4vw, 32px);
            font-weight: 850;
        }

        .welcome-card p {
            max-width: 550px;
            margin: 12px 0 20px;

            color: #c4c6da;

            font-size: 13px;
            line-height: 1.8;
        }

        .primary-button {
            min-height: 42px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 9px;

            padding: 0 16px;

            border: 0;
            border-radius: 11px;

            background: var(--primary);
            color: white;

            font-size: 12px;
            font-weight: 750;
        }

        .primary-button:hover {
            background: var(--primary-hover);
        }

        .secondary-button {
            min-height: 42px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            padding: 0 15px;

            border: 1px solid var(--border);
            border-radius: 11px;

            background: var(--bg-raised);
            color: var(--text-primary);

            font-size: 12px;
            font-weight: 700;

            cursor: pointer;
        }

        .danger-button {
            background: rgba(242, 63, 66, .12);
            border-color: rgba(242, 63, 66, .3);
            color: #ff8588;
        }

        /* CATEGORY CARDS - BERANDA */

        .category-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 13px;
        }

        .category-card {
            min-height: 95px;

            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 8px;

            padding: 15px;

            border: 1px solid color-mix(
                in srgb,
                var(--category-color) 38%,
                var(--border)
            );

            background: color-mix(
                in srgb,
                var(--category-color) 13%,
                var(--bg-surface)
            );

            border-radius: 14px;

            transition:
                transform .18s ease,
                background .18s ease;
        }

        .category-card:hover {
            transform: translateY(-2px);

            background: color-mix(
                in srgb,
                var(--category-color) 20%,
                var(--bg-surface)
            );
        }

        .category-card strong {
            color: var(--category-color);
            font-size: 13px;
        }

        .category-card span {
            color: var(--text-secondary);
            font-size: 10px;
        }

        /* EMPTY STATE */

        .empty-state {
            padding: 38px 20px;
            text-align: center;
        }

        .empty-state-icon {
            width: 54px;
            height: 54px;

            display: grid;
            place-items: center;

            margin: 0 auto 15px;

            border-radius: 17px;

            background: var(--bg-raised);
            color: #929cff;
        }

        .empty-state h2 {
            margin: 0 0 8px;
            font-size: 16px;
        }

        .empty-state p {
            max-width: 430px;
            margin: auto;

            color: var(--text-secondary);

            font-size: 12px;
            line-height: 1.7;
        }

        /* =====================================
           MOBILE BOTTOM NAV
        ===================================== */

        .mobile-bottom-nav {
            display: none;
        }

        /* =====================================
           TABLET
        ===================================== */

        @media (max-width: 900px) {

            :root {
                --sidebar-width: 230px;
            }

            .page-content {
                width: min(100%, calc(100vw - 270px));
                padding: 22px 20px 35px;
            }

        }

        /* =====================================
           MOBILE
        ===================================== */

        @media (max-width: 700px) {

            .app-shell {
                display: block;
            }

            .sidebar {
                display: none;
            }

            .sidebar-toggle {
                display: none;
            }

            .topbar {
                height: 57px;
                padding: 0 12px 0 16px;
            }

            .topbar-title {
                display: none;
            }

            .topbar-mobile-brand {
                display: flex;
            }

            .topbar-actions {
                gap: 2px;
            }

            .header-icon {
                width: 39px;
                height: 39px;
            }

            .mobile-header-only {
                display: grid;
            }

            .page-content {
                width: 100%;
                max-width: none;
                padding: 20px 15px 100px;
            }

            .mobile-bottom-nav {
                height: 65px;

                position: fixed;
                z-index: 50;

                display: grid;

                grid-template-columns: repeat(
                    var(--mobile-nav-columns, 4),
                    minmax(0, 1fr)
                );

                left: 0;
                right: 0;
                bottom: 0;

                padding-bottom: env(safe-area-inset-bottom);

                background: rgba(26, 26, 30, .97);

                border-top: 1px solid var(--border);

                backdrop-filter: blur(14px);
            }

            .mobile-bottom-nav.has-freelancer {
                overflow: visible;
                isolation: isolate;
            }

            .mobile-bottom-nav.has-freelancer > .mobile-nav-link {
                position: relative;
                z-index: 1;
            }

            /* Freelancer mode keeps the original bottom bar. The raised logo tab
               morphs into the single exit button; the four destinations change. */
            .mobile-freelancer-tab {
                position: absolute;
                top: -27px;
                left: 50%;
                right: auto;
                z-index: 20;
                display: grid;
                place-items: center;
                width: 56px;
                height: 28px;
                margin: 0;
                padding: 0;
                transform: translate3d(-50%, 0, 0);
                transform-origin: center center;
                border: 1px solid rgba(126, 139, 255, .58);
                border-bottom: 0;
                border-radius: 30px 30px 0 0;
                background: #5865f2;
                color: #fff;
                box-shadow: 0 -6px 18px rgba(88, 101, 242, .24);
                cursor: pointer;
                transition:
                    width .24s cubic-bezier(.2,.8,.2,1),
                    height .24s cubic-bezier(.2,.8,.2,1),
                    transform .28s cubic-bezier(.22,1,.36,1),
                    border-radius .24s ease,
                    box-shadow .2s ease;
            }

            .mobile-freelancer-tab .mobile-freelancer-logo {
                display: grid;
                place-items: center;
                width: 100%;
                height: 100%;
            }

            .mobile-freelancer-tab svg {
                width: 18px;
                height: 18px;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-freelancer-tab {
                left: 50%;
                right: auto;
                width: 38px;
                height: 38px;
                margin: 0;
                transform: translate3d(-50%, 39px, 0);
                border: 1px solid rgba(160, 170, 255, .72);
                border-radius: 50%;
                background: #5865f2;
                box-shadow: 0 4px 16px rgba(88, 101, 242, .38);
            }

            .mobile-freelancer-exit-icon {
                display: none;
                place-items: center;
                width: 100%;
                height: 100%;
                color: #fff;
                line-height: 0;
            }

            .mobile-freelancer-exit-icon svg {
                display: block;
                width: 18px;
                height: 18px;
                flex: 0 0 18px;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-freelancer-logo {
                display: none !important;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-freelancer-exit-icon {
                display: grid !important;
            }

            .mobile-bottom-nav.has-freelancer::after {
                content: "";
                position: absolute;
                z-index: 0;
                left: 5px;
                right: 5px;
                top: 5px;
                bottom: calc(env(safe-area-inset-bottom) + 5px);
                border: 1px solid transparent;
                border-radius: 13px;
                background: transparent;
                pointer-events: none;
                transition: background .22s ease, border-color .22s ease;
            }

            .mobile-bottom-nav.has-freelancer.is-freelancer-mode::after {
                border-color: rgba(126, 139, 255, .28);
                background: rgba(88, 101, 242, .16);
            }

            .mobile-bottom-nav.has-freelancer > .mobile-nav-link,
            .mobile-bottom-nav.has-freelancer > .mobile-nav-slot {
                position: relative;
                z-index: 1;
            }

            .mobile-nav-state {
                min-width: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                position: absolute;
                inset: 0;
                opacity: 1;
                transform: translateY(0);
                transition: opacity .17s ease, transform .2s ease;
                pointer-events: auto;
            }

            .mobile-nav-state-freelancer {
                opacity: 0;
                transform: translateY(7px);
                pointer-events: none;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-nav-state-normal {
                opacity: 0;
                transform: translateY(-7px);
                pointer-events: none;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-nav-state-freelancer {
                opacity: 1;
                transform: translateY(0);
                pointer-events: auto;
                color: #d7dcff;
            }

            .mobile-nav-slot {
                min-width: 0;
                display: grid;
                position: relative;
                z-index: 1;
            }

            .mobile-nav-slot > * {
                grid-area: 1 / 1;
            }

            .mobile-bottom-nav.is-freelancer-mode .mobile-orders-normal {
                opacity: 0;
                visibility: hidden;
                pointer-events: none;
                transform: scale(.88);
            }

            .mobile-nav-link {
                min-width: 0;
                min-height: 65px;
                position: relative;
                display: flex;
                align-items: center;
                justify-content: center;
                color: var(--text-muted);
                font-size: 9px;
                font-weight: 700;
                text-decoration: none;
            }

            .mobile-nav-link.active {
                color: #818cff;
            }

            .mobile-profile-content {
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                font-size: 9px;
                font-weight: 700;
            }

            .mobile-profile-avatar {
                width: 27px;
                height: 27px;

                display: grid;
                place-items: center;

                border-radius: 50%;

                background: linear-gradient(
                    135deg,
                    #5865f2,
                    #a855f7
                );

                color: white;
                font-size: 10px;
                font-weight: 800;

                border: 2px solid transparent;

                transition:
                    transform .2s ease,
                    border-color .2s ease;
            }

            .mobile-profile-link.active .mobile-profile-avatar {
                border-color: #818cff;
                transform: scale(1.08);
            }

            .mobile-nav-link svg {
                width: 20px;
                height: 20px;
            }

            .mobile-nav-link span {
                overflow: hidden;
                max-width: 100%;

                white-space: nowrap;
                text-overflow: ellipsis;
            }

        }

        @media (max-width: 480px) {

            .page-heading h1 {
                font-size: 21px;
            }

            .welcome-card {
                padding: 22px 18px;
            }

            .category-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .category-card {
                min-height: 85px;
                padding: 12px;
            }

            .surface-card {
                padding: 17px;
            }

        }

        /* Reduce unnecessary movement for users
           who request reduced motion in their OS. */

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
            }
        }
    </style>

    <!-- CREATIVO_PAGE_STYLES_START -->
    @stack('styles')
    <!-- CREATIVO_PAGE_STYLES_END -->

    @vite('resources/js/app.js')
</head>

<body>

@php
    $user = auth()->user();

    // Layout dapat dipakai pengunjung tanpa akun.
    $isFreelancer = $user?->account_type === 'freelancer';

    $isHome = request()->routeIs('dashboard');
    $isExplore = request()->routeIs('explore');
    $isOrders = request()->routeIs('orders');
    $isChat = request()->routeIs('chat');
    $isAccount = request()->routeIs('account');
    $isSavedPosts = request()->routeIs('portfolio.saved');

    $isFreelancerArea = request()->routeIs('freelancer.dashboard', 'freelancer.commissions', 'freelancer.earnings');

    $profilePreviewUrl = $isFreelancer && filled($user?->handle)
        ? route('freelancer.public-profile', ['handle' => $user->handle])
        : null;
@endphp

<div class="app-shell">

    <!-- =================================
         SIDEBAR
    ================================== -->

    <aside class="sidebar" id="mainSidebar">

        <!-- Hamburger tetap di dalam sidebar, di samping logo Creativo. -->
        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Ciutkan sidebar"
            aria-controls="mainSidebar"
            aria-expanded="true"
            title="Ciutkan sidebar"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                aria-hidden="true"
            >
                <path class="hamburger-line" d="M4 7h16"/>
                <path class="hamburger-line" d="M4 12h16"/>
                <path class="hamburger-line" d="M4 17h16"/>
            </svg>
        </button>

        <div class="sidebar-scroll">

            <!-- LOGO CREATIVO -->

            <a href="{{ route('dashboard') }}" class="brand">

                <span class="brand-logo">
                    @include('partials.icon', [
                        'name' => 'palette',
                        'size' => 22
                    ])
                </span>

                <span>
                    <span class="brand-name">
                        Creativo
                    </span>

                    <span
                        class="brand-subtitle"
                        style="display:block"
                    >
                        Komisi Kreatif
                    </span>
                </span>

            </a>

            <!-- MENU UTAMA -->

            <div class="nav-section-title">
                Menu Utama
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="nav-link {{ $isHome ? 'active' : '' }}"
                title="Beranda"
                @if($isHome) aria-current="page" @endif
            >
                <span class="nav-icon">
                    @include('partials.icon', ['name' => 'home'])
                </span>

                <span class="nav-label">
                    Beranda
                </span>
            </a>

            <a
                href="{{ route('explore') }}"
                class="nav-link {{ $isExplore ? 'active' : '' }}"
                title="Jelajah"
                @if($isExplore) aria-current="page" @endif
            >
                <span class="nav-icon">
                    @include('partials.icon', ['name' => 'compass'])
                </span>

                <span class="nav-label">
                    Jelajah
                </span>
            </a>

            <a
                href="{{ route('orders') }}"
                class="nav-link {{ $isOrders ? 'active' : '' }}"
                title="Pesanan Saya"
                @if($isOrders) aria-current="page" @endif
            >
                <span class="nav-icon">
                    @include('partials.icon', ['name' => 'clipboard'])
                </span>

                <span class="nav-label">
                    Pesanan Saya
                </span>
            </a>

            <!-- FREELANCER -->

            @if($isFreelancer)

                <div class="nav-section-title">
                    Area Freelancer
                </div>

                <details
                    class="freelancer-group"
                    id="freelancerMenu"
                    @if($isFreelancerArea) open @endif
                >

                    <summary class="freelancer-toggle">

                        <span class="freelancer-toggle-left">

                            <span class="nav-icon">
                                @include('partials.icon', [
                                    'name' => 'briefcase'
                                ])
                            </span>

                            <span class="nav-label">
                                Freelancer
                            </span>

                        </span>

                        <span class="freelancer-chevron">
                            @include('partials.icon', [
                                'name' => 'chevron',
                                'size' => 16
                            ])
                        </span>

                    </summary>

                    <div class="freelancer-sub">

                        <a
                            href="{{ route('freelancer.dashboard') }}"
                            class="{{ request()->routeIs('freelancer.dashboard') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Dashboard Freelancer
                        </a>

                        <a
                            href="{{ route('freelancer.commissions') }}"
                            class="{{ request()->routeIs('freelancer.commissions') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Komisi Masuk
                        </a>

                        <a
                            href="{{ route('freelancer.earnings') }}"
                            class="{{ request()->routeIs('freelancer.earnings') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Pendapatan
                        </a>

                    </div>

                </details>

            @endif

            <!-- LAINNYA -->

            <div class="nav-section-title">
                Lainnya
            </div>

            <a
                href="{{ route('chat') }}"
                class="nav-link {{ $isChat ? 'active' : '' }}"
                title="Chat"
                @if($isChat) aria-current="page" @endif
            >
                <span class="nav-icon">
                    @include('partials.icon', ['name' => 'chat'])
                </span>

                <span class="nav-label">
                    Chat
                </span>
            </a>

            @auth
                <a
                    href="{{ route('account') }}"
                    class="nav-link {{ $isAccount ? 'active' : '' }}"
                    title="Akun"
                    @if($isAccount) aria-current="page" @endif
                >
                    <span class="nav-icon">
                        @include('partials.icon', ['name' => 'user'])
                    </span>

                    <span class="nav-label">
                        Akun
                    </span>
                </a>

            @endauth

            <!-- UPGRADE -->

            @if($user && !$isFreelancer)

                <div class="sidebar-upgrade-card">

                    <strong>
                        Buka Jasa Kreatifmu
                    </strong>

                    <p>
                        Jadilah freelancer dan mulai menerima
                        pesanan komisi.
                    </p>

                    <a
                        href="{{ route('account') }}"
                        class="sidebar-upgrade-button"
                    >
                        Jadi Freelancer
                    </a>

                </div>

            @endif

        </div>

        <!-- PROFIL PENGGUNA / LOGIN GUEST -->

        @if($user)

            @if($isFreelancer && $profilePreviewUrl)

                <a
                    href="{{ $profilePreviewUrl }}"
                    class="sidebar-user"
                    aria-label="Buka preview profil freelancer"
                >

            @else

                <div
                    class="sidebar-user"
                    aria-label="Informasi akun"
                >

            @endif

                <div class="avatar-placeholder">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <div class="sidebar-user-info">

                    <div class="sidebar-user-name">
                        {{ $user->name }}
                    </div>

                    <div class="sidebar-user-handle">
                        @ {{ $user->handle ?? $user->name }}
                        ·
                        {{ $isFreelancer ? 'Freelancer' : 'Akun Normal' }}
                    </div>

                </div>

            @if($isFreelancer && $profilePreviewUrl)

                </a>

            @else

                </div>

            @endif

        @else

            <a
                href="{{ route('login') }}"
                class="sidebar-user sidebar-login-button"
                aria-label="Login ke Creativo"
                title="Login"
            >
                <span class="sidebar-login-icon">
                    @include('partials.icon', ['name' => 'user', 'size' => 18])
                </span>

                <span class="sidebar-user-info">
                    <span class="sidebar-user-name">Login</span>
                    <span class="sidebar-user-handle">Masuk atau buat akun</span>
                </span>
            </a>

        @endif

    </aside>

    <!-- =================================
         MAIN AREA
    ================================== -->

    <div class="app-main">

        <!-- TOPBAR -->

        <header class="topbar">

            <div class="topbar-title">
                @yield('page-title', 'Beranda')
            </div>

            <a
                href="{{ route('dashboard') }}"
                class="topbar-mobile-brand"
            >
                <span class="topbar-mobile-logo">
                    @include('partials.icon', [
                        'name' => 'palette',
                        'size' => 17
                    ])
                </span>

                Creativo
            </a>

            <div class="topbar-actions">

                <!-- SEARCH -->

                <a
                    href="{{ route('explore') }}"
                    class="header-icon"
                    title="Cari kreator"
                    aria-label="Cari kreator"
                >
                    @include('partials.icon', ['name' => 'search'])
                </a>

                <!-- NOTIFICATIONS -->

                <a
                    href="{{ route('notifications') }}"
                    class="header-icon"
                    title="Notifikasi"
                    aria-label="Notifikasi"
                >
                    @include('partials.icon', ['name' => 'bell'])

                    @if(isset($unreadNotifications) && $unreadNotifications > 0)
                        <span class="notification-dot"></span>
                    @endif

                </a>

                <!-- SETTINGS: MOBILE ONLY -->
                <a
                    href="{{ route('account') }}"
                    class="header-icon mobile-header-only"
                    title="Pengaturan"
                    aria-label="Pengaturan"
                >
                    @include('partials.icon', ['name' => 'settings'])
                </a>

            </div>

        </header>

        <!-- PAGE CONTENT -->

        <main class="page-content">
            <div id="creativo-page-content">
                @yield('content')
            </div>
        </main>

    </div>

</div>

<!-- =================================
     MOBILE BOTTOM NAVIGATION
================================== -->

<nav
    class="mobile-bottom-nav {{ $isFreelancer ? 'has-freelancer' : '' }}"
    aria-label="Navigasi bawah"
    style="--mobile-nav-columns: {{ $isFreelancer ? 5 : 4 }};"
    @if($isFreelancer) data-freelancer-mobile-nav @endif
>
    @if($isFreelancer)
        <button
            type="button"
            class="mobile-freelancer-tab"
            data-freelancer-nav-toggle
            aria-label="Aktifkan navigasi Freelancer"
            aria-pressed="false"
            title="Navigasi Freelancer"
        >
            <span class="mobile-freelancer-logo">
                @include('partials.icon', ['name' => 'palette', 'size' => 18])
            </span>
            <span class="mobile-freelancer-exit-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" focusable="false">
                    <path d="M6 6L18 18M18 6L6 18" stroke="currentColor" stroke-width="2.8" stroke-linecap="round"/>
                </svg>
            </span>
        </button>
    @endif

    <a
        href="{{ route('dashboard') }}"
        class="mobile-nav-link mobile-home-link {{ $isHome ? 'active' : '' }}"
        @if($isHome) aria-current="page" @endif
        @if($isFreelancer)
            data-mode-link
            data-normal-href="{{ route('dashboard') }}"
            data-freelancer-href="{{ route('freelancer.dashboard') }}"
        @endif
    >
        <span class="mobile-nav-state mobile-nav-state-normal">
            @include('partials.icon', ['name' => 'home'])
            <span>Beranda</span>
        </span>
        @if($isFreelancer)
            <span class="mobile-nav-state mobile-nav-state-freelancer">
                @include('partials.icon', ['name' => 'dashboard'])
                <span>Dashboard</span>
            </span>
        @endif
    </a>

    <a
        href="{{ route('explore') }}"
        class="mobile-nav-link mobile-explore-link {{ $isExplore ? 'active' : '' }}"
        @if($isExplore) aria-current="page" @endif
        @if($isFreelancer)
            data-mode-link
            data-normal-href="{{ route('explore') }}"
            data-freelancer-href="{{ route('freelancer.commissions') }}"
        @endif
    >
        <span class="mobile-nav-state mobile-nav-state-normal">
            @include('partials.icon', ['name' => 'compass'])
            <span>Jelajah</span>
        </span>
        @if($isFreelancer)
            <span class="mobile-nav-state mobile-nav-state-freelancer">
                @include('partials.icon', ['name' => 'briefcase'])
                <span>Komisi Masuk</span>
            </span>
        @endif
    </a>

    <div class="mobile-nav-slot">
        <a
            href="{{ route('orders') }}"
            class="mobile-nav-link mobile-orders-normal {{ $isOrders ? 'active' : '' }}"
            @if($isOrders) aria-current="page" @endif
        >
            <span class="mobile-nav-state mobile-nav-state-normal">
                @include('partials.icon', ['name' => 'clipboard'])
                <span>Pesanan</span>
            </span>
        </a>

    </div>

    <a
        href="{{ route('chat') }}"
        class="mobile-nav-link mobile-chat-link {{ $isChat ? 'active' : '' }}"
        @if($isChat) aria-current="page" @endif
        @if($isFreelancer)
            data-mode-link
            data-normal-href="{{ route('chat') }}"
            data-freelancer-href="{{ route('freelancer.earnings') }}"
        @endif
    >
        <span class="mobile-nav-state mobile-nav-state-normal">
            @include('partials.icon', ['name' => 'chat'])
            <span>Chat</span>
        </span>
        @if($isFreelancer)
            <span class="mobile-nav-state mobile-nav-state-freelancer">
                @include('partials.icon', ['name' => 'wallet'])
                <span>Pendapatan</span>
            </span>
        @endif
    </a>

    @if($isFreelancer && $profilePreviewUrl)
        <a
            href="{{ $profilePreviewUrl }}"
            class="mobile-nav-link mobile-profile-link"
            aria-label="Buka profil freelancer"
            title="Profil"
        >
            <span class="mobile-profile-content">
                <span class="mobile-profile-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </span>
                <span>Profil</span>
            </span>
        </a>
    @endif
</nav>

<!-- =================================
     INTERACTIONS
================================== -->

<script>
    (() => {

        const root = document.documentElement;

        const toggleButton = document.getElementById(
            'sidebarToggle'
        );

        const freelancerMenu = document.getElementById(
            'freelancerMenu'
        );

        const freelancerMobileNav = document.querySelector('[data-freelancer-mobile-nav]');
        const freelancerMobileToggle = document.querySelector('[data-freelancer-nav-toggle]');

        if (freelancerMobileNav && freelancerMobileToggle) {
            const modeLinks = freelancerMobileNav.querySelectorAll('[data-mode-link]');

            const setFreelancerMode = (enabled, persist = true) => {
                freelancerMobileNav.classList.toggle('is-freelancer-mode', enabled);
                freelancerMobileToggle.setAttribute('aria-pressed', String(enabled));
                freelancerMobileToggle.setAttribute(
                    'aria-label',
                    enabled ? 'Keluar dari navigasi Freelancer' : 'Aktifkan navigasi Freelancer'
                );
                freelancerMobileToggle.setAttribute(
                    'title',
                    enabled ? 'Kembali ke navigasi utama' : 'Navigasi Freelancer'
                );

                modeLinks.forEach((link) => {
                    const nextHref = enabled ? link.dataset.freelancerHref : link.dataset.normalHref;
                    if (nextHref) link.setAttribute('href', nextHref);
                });

                if (persist) {
                    try {
                        localStorage.setItem('creativo-mobile-freelancer-nav', enabled ? '1' : '0');
                    } catch (error) {
                        // Navigasi tetap berjalan walau penyimpanan browser tidak tersedia.
                    }
                }
            };

            let initialFreelancerMode = false;
            try {
                initialFreelancerMode = localStorage.getItem('creativo-mobile-freelancer-nav') === '1';
            } catch (error) {
                initialFreelancerMode = false;
            }

            setFreelancerMode(initialFreelancerMode, false);

            freelancerMobileToggle.addEventListener('click', () => {
                setFreelancerMode(
                    !freelancerMobileNav.classList.contains('is-freelancer-mode')
                );
            });

        }

        /* =================================
           SIDEBAR TOGGLE
        ================================= */

        function updateToggleButton() {

            if (!toggleButton) return;

            const collapsed = root.classList.contains(
                'sidebar-collapsed'
            );

            toggleButton.setAttribute(
                'aria-expanded',
                String(!collapsed)
            );

            toggleButton.setAttribute(
                'aria-label',
                collapsed
                    ? 'Luaskan sidebar'
                    : 'Ciutkan sidebar'
            );

            toggleButton.setAttribute(
                'title',
                collapsed
                    ? 'Luaskan sidebar'
                    : 'Ciutkan sidebar'
            );

        }

        if (toggleButton) {

            toggleButton.addEventListener('click', () => {

                const collapsed = root.classList.toggle(
                    'sidebar-collapsed'
                );

                try {

                    localStorage.setItem(
                        'creativo-sidebar-collapsed',
                        collapsed ? '1' : '0'
                    );

                } catch (error) {
                    // Sidebar tetap bisa digunakan.
                }

                updateToggleButton();
                positionFreelancerMenu();

            });

        }

        /* =================================
           FREELANCER FLYOUT
        ================================= */

        const freelancerSubmenu = freelancerMenu?.querySelector('.freelancer-sub');
        const freelancerSummary = freelancerMenu?.querySelector('summary');

        function restoreFreelancerSubmenu() {
            if (!freelancerSubmenu || !freelancerSummary) return;

            if (freelancerSubmenu.parentElement === document.body) {
                freelancerSubmenu.classList.remove('freelancer-sub-flyout', 'is-flyout-entering');
                freelancerSubmenu.removeAttribute('style');
                freelancerSummary.insertAdjacentElement('afterend', freelancerSubmenu);
            }
        }

        function positionFreelancerMenu() {
            if (!freelancerMenu || !freelancerSubmenu || !freelancerSummary) return;

            const isMobile = window.matchMedia('(max-width: 700px)').matches;
            const collapsed = root.classList.contains('sidebar-collapsed');

            if (!freelancerMenu.open || !collapsed || isMobile) {
                restoreFreelancerSubmenu();
                return;
            }

            const triggerRect = freelancerSummary.getBoundingClientRect();
            const alreadyPortalled = freelancerSubmenu.parentElement === document.body;
            const originRect = freelancerSubmenu.getBoundingClientRect();
            const targetLeft = Math.round(triggerRect.right + 32);
            const targetTop = Math.round(triggerRect.top);

            if (!alreadyPortalled) {
                /* Move it to body before paint, but begin at its previous screen
                   position. It then glides out from the sidebar instead of
                   teleporting to the final flyout position. */
                const originLeft = originRect.width
                    ? Math.round(originRect.left)
                    : Math.round(triggerRect.right + 5);
                const originTop = originRect.height
                    ? Math.round(originRect.top)
                    : targetTop;

                document.body.appendChild(freelancerSubmenu);
                freelancerSubmenu.classList.add('freelancer-sub-flyout');

                freelancerSubmenu.style.transition = 'none';
                freelancerSubmenu.style.left = `${originLeft}px`;
                freelancerSubmenu.style.top = `${originTop}px`;
                freelancerSubmenu.style.opacity = '1';
                freelancerSubmenu.style.transform = 'translate3d(0, 0, 0)';
                freelancerSubmenu.style.maxHeight = `${Math.max(160, window.innerHeight - targetTop - 12)}px`;

                /* Commit the origin position, then animate to the flyout lane. */
                void freelancerSubmenu.offsetWidth;
                freelancerSubmenu.style.transition = '';
                requestAnimationFrame(() => {
                    if (!freelancerMenu.open || freelancerSubmenu.parentElement !== document.body) return;
                    freelancerSubmenu.style.left = `${targetLeft}px`;
                    freelancerSubmenu.style.top = `${targetTop}px`;
                });
                return;
            }

            freelancerSubmenu.style.left = `${targetLeft}px`;
            freelancerSubmenu.style.top = `${targetTop}px`;
            freelancerSubmenu.style.maxHeight = `${Math.max(160, window.innerHeight - targetTop - 12)}px`;
        }

        if (freelancerMenu && freelancerSummary) {
            /* Take over the summary click so the native <details> does not
               render the submenu inline for one frame before it is portalled. */
            freelancerSummary.addEventListener('click', (event) => {
                event.preventDefault();

                const willOpen = !freelancerMenu.open;
                freelancerMenu.open = willOpen;

                if (willOpen) {
                    positionFreelancerMenu();
                } else {
                    restoreFreelancerSubmenu();
                }
            });

            window.addEventListener('resize', positionFreelancerMenu);
            window.addEventListener('scroll', positionFreelancerMenu, true);

            document.querySelector('.sidebar')?.addEventListener('transitionend', (event) => {
                if (event.propertyName === 'width') {
                    positionFreelancerMenu();
                }
            });

            document.addEventListener('click', (event) => {
                if (!freelancerMenu.open || !root.classList.contains('sidebar-collapsed')) return;

                /* The sidebar toggle changes the flyout's presentation; it must
                   not be treated as an outside click that closes the menu. */
                if (toggleButton && toggleButton.contains(event.target)) return;

                const clickedSummary = freelancerSummary.contains(event.target);
                const clickedFlyout = freelancerSubmenu?.contains(event.target);

                if (!clickedSummary && !clickedFlyout) {
                    freelancerMenu.open = false;
                    restoreFreelancerSubmenu();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && freelancerMenu.open) {
                    freelancerMenu.open = false;
                    restoreFreelancerSubmenu();
                }
            });

            /* Keep the flyout open when the sidebar is collapsed/expanded.
               Only its rendering mode changes; the details.open state survives. */
            positionFreelancerMenu();
        }

        updateToggleButton();

    })();

    // Simpan / hapus postingan dari koleksi pribadi.
    document.addEventListener('click', async (event) => {
        const saveButton = event.target.closest('[data-post-save]');

        if (!saveButton || saveButton.disabled) {
            return;
        }

        saveButton.disabled = true;

        try {
            const response = await fetch(saveButton.dataset.saveUrl, {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': saveButton.dataset.csrf
                }
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok || !payload.success) {
                throw new Error(payload.message || 'Postingan gagal disimpan.');
            }

            saveButton.setAttribute('aria-pressed', payload.active ? 'true' : 'false');

            const label = saveButton.querySelector('[data-save-label]');
            if (label) {
                label.textContent = payload.active ? 'Tersimpan' : 'Simpan';
            }

            saveButton.title = payload.active
                ? 'Hapus dari postingan tersimpan'
                : 'Simpan postingan';

            if (!payload.active && saveButton.hasAttribute('data-remove-card-on-unsave')) {
                window.location.reload();
            }
        } catch (error) {
            window.alert(error.message || 'Terjadi kesalahan saat menyimpan postingan.');
        } finally {
            saveButton.disabled = false;
        }
    });
</script>

<script>
(() => {
    const pageRoot = document.getElementById('creativo-page-content');
    if (!pageRoot || window.creativoTabNavigationReady) return;

    window.creativoTabNavigationReady = true;
    window.history.scrollRestoration = 'manual';
    window.creativoPageController = new AbortController();

    const storagePrefix = 'creativo-tab-scroll:';
    const tabNavSelector = '[data-creativo-tab-nav]';
    let navigationSequence = 0;
    let requestController = null;
    let scrollFrame = 0;
    let activeTransitionAnimation = null;
    let navigationInProgress = false;

    const reducedMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const nextFrame = () => new Promise((resolve) => requestAnimationFrame(resolve));

    const pageKey = (value) => {
        const url = new URL(value instanceof URL ? value.href : value, window.location.origin);
        const tab = url.searchParams.get('tab');
        const path = url.pathname.replace(/\/$/, '') || '/';
        const isPublicProfile = /^\/freelancer\/[^/]+$/.test(path);
        const defaultTabs = {
            '/dashboard-profil': 'profile',
            '/pesanan-saya': 'pending',
            '/komisi-masuk': 'pending',
            '/jelajah': 'content',
        };
        const defaultTab = isPublicProfile ? 'portfolio' : defaultTabs[path];

        if (tab && defaultTab === tab) url.searchParams.delete('tab');

        return `${url.pathname}${url.search}${url.hash}`;
    };

    const readScroll = (key) => {
        try {
            const value = window.sessionStorage.getItem(storagePrefix + key);
            return value === null ? null : Math.max(0, Number(value) || 0);
        } catch (_) {
            return null;
        }
    };

    const writeScroll = (key, value) => {
        try {
            window.sessionStorage.setItem(storagePrefix + key, String(Math.max(0, Number(value) || 0)));
        } catch (_) {}
    };

    const updateHistoryScroll = (value) => {
        const state = window.history.state && typeof window.history.state === 'object'
            ? window.history.state
            : {};

        try {
            window.history.replaceState({
                ...state,
                creativoTabNavigation: true,
                scrollY: Math.max(0, Number(value) || 0),
            }, '', window.location.href);
        } catch (_) {}
    };

    const saveCurrentScroll = () => {
        const key = pageKey(window.location.href);
        writeScroll(key, window.scrollY);
        updateHistoryScroll(window.scrollY);
    };

    window.addEventListener('scroll', () => {
        if (scrollFrame) cancelAnimationFrame(scrollFrame);

        scrollFrame = requestAnimationFrame(() => {
            scrollFrame = 0;
            saveCurrentScroll();
        });
    }, { passive: true });

    const findMarker = (root, marker) => {
        const walker = document.createTreeWalker(root, NodeFilter.SHOW_COMMENT);
        let node;

        while ((node = walker.nextNode())) {
            if (node.nodeValue.trim() === marker) return node;
        }

        return null;
    };

    const nodesBetween = (start, end) => {
        const nodes = [];
        let node = start?.nextSibling;

        while (node && node !== end) {
            nodes.push(node);
            node = node.nextSibling;
        }

        return nodes;
    };

    const replaceStyleRegion = (parsedDocument) => {
        const currentStart = findMarker(document.head, 'CREATIVO_PAGE_STYLES_START');
        const currentEnd = findMarker(document.head, 'CREATIVO_PAGE_STYLES_END');
        const nextStart = findMarker(parsedDocument.head, 'CREATIVO_PAGE_STYLES_START');
        const nextEnd = findMarker(parsedDocument.head, 'CREATIVO_PAGE_STYLES_END');

        if (!currentStart || !currentEnd || !nextStart || !nextEnd) return false;

        nodesBetween(currentStart, currentEnd).forEach((node) => node.remove());
        nodesBetween(nextStart, nextEnd).forEach((node) => {
            currentEnd.parentNode.insertBefore(node.cloneNode(true), currentEnd);
        });

        return true;
    };

    const replaceScriptRegion = async (parsedDocument) => {
        const currentStart = findMarker(document.body, 'CREATIVO_PAGE_SCRIPTS_START');
        const currentEnd = findMarker(document.body, 'CREATIVO_PAGE_SCRIPTS_END');
        const nextStart = findMarker(parsedDocument.body, 'CREATIVO_PAGE_SCRIPTS_START');
        const nextEnd = findMarker(parsedDocument.body, 'CREATIVO_PAGE_SCRIPTS_END');

        if (!currentStart || !currentEnd || !nextStart || !nextEnd) return false;

        nodesBetween(currentStart, currentEnd).forEach((node) => node.remove());

        for (const node of nodesBetween(nextStart, nextEnd)) {
            if (node.nodeType === Node.TEXT_NODE && !node.textContent.trim()) continue;

            if (node.nodeType === Node.ELEMENT_NODE && node.tagName === 'SCRIPT') {
                const script = document.createElement('script');

                [...node.attributes].forEach((attribute) => {
                    script.setAttribute(attribute.name, attribute.value);
                });

                script.textContent = node.textContent;

                if (script.src) {
                    script.async = false;
                    await new Promise((resolve) => {
                        script.addEventListener('load', resolve, { once: true });
                        script.addEventListener('error', resolve, { once: true });
                        currentEnd.parentNode.insertBefore(script, currentEnd);
                    });
                } else {
                    currentEnd.parentNode.insertBefore(script, currentEnd);
                }
            } else {
                currentEnd.parentNode.insertBefore(node.cloneNode(true), currentEnd);
            }
        }

        return true;
    };

    const updatePageChrome = (parsedDocument) => {
        if (parsedDocument.title) document.title = parsedDocument.title;

        const currentTopbarTitle = document.querySelector('.topbar-title');
        const nextTopbarTitle = parsedDocument.querySelector('.topbar-title');

        if (currentTopbarTitle && nextTopbarTitle) {
            currentTopbarTitle.innerHTML = nextTopbarTitle.innerHTML;
        }
    };

    const activeTabLink = (nav) => {
        if (!nav) return null;

        return nav.querySelector(
            'a.active, a[aria-selected="true"], a[data-creativo-tab-active="true"]'
        );
    };

    const indicatorTarget = (nav, link) => {
        if (!nav || !link) return null;

        const navRect = nav.getBoundingClientRect();
        const linkRect = link.getBoundingClientRect();
        const isPill = nav.classList.contains('fd-tabs');

        return {
            left: linkRect.left - navRect.left + nav.scrollLeft - nav.clientLeft,
            width: linkRect.width,
            top: isPill ? 2 : Math.max(0, nav.clientHeight - 3),
            height: isPill ? Math.max(1, nav.clientHeight - 12) : 3,
            isPill,
        };
    };

    const indicatorRect = (nav) => {
        const indicator = nav?.querySelector('.creativo-tab-indicator');
        if (!indicator) {
            const active = activeTabLink(nav);
            return active ? active.getBoundingClientRect() : null;
        }

        const rect = indicator.getBoundingClientRect();
        return rect.width ? rect : null;
    };

    const writeIndicatorPosition = (indicator, target) => {
        if (!indicator || !target) return;

        indicator.style.width = `${target.width}px`;
        indicator.style.height = `${target.height}px`;
        indicator.style.top = `${target.top}px`;
        indicator.style.bottom = 'auto';
        indicator.style.transform = `translate3d(${target.left}px, 0, 0)`;
    };

    const createOrMoveIndicator = (nav, originRect = null, animate = false) => {
        const active = activeTabLink(nav);
        if (!nav || !active) return;

        const isPill = nav.classList.contains('fd-tabs');
        let indicator = nav.querySelector('.creativo-tab-indicator');

        if (!indicator) {
            indicator = document.createElement('span');
            indicator.className = `creativo-tab-indicator${isPill ? ' is-pill' : ''}`;
            indicator.setAttribute('aria-hidden', 'true');
            nav.appendChild(indicator);
        }

        const target = indicatorTarget(nav, active);
        if (!target) return;

        if (originRect && animate && !reducedMotion()) {
            const navRect = nav.getBoundingClientRect();
            const origin = {
                left: originRect.left - navRect.left + nav.scrollLeft - nav.clientLeft,
                width: originRect.width,
                top: target.top,
                height: target.height,
            };

            indicator.style.transition = 'none';
            writeIndicatorPosition(indicator, origin);
            void indicator.offsetWidth;

            requestAnimationFrame(() => {
                indicator.style.transition = '';
                writeIndicatorPosition(indicator, target);
            });
        } else {
            indicator.style.transition = 'none';
            writeIndicatorPosition(indicator, target);
            void indicator.offsetWidth;
            requestAnimationFrame(() => {
                if (indicator.isConnected) indicator.style.transition = '';
            });
        }

        nav.classList.add('creativo-tab-nav-ready');
    };

    const initialiseTabIndicators = (root = document, originRect = null, animate = false) => {
        root.querySelectorAll(tabNavSelector).forEach((nav) => {
            createOrMoveIndicator(nav, originRect, animate);
        });
    };

    const animateIndicatorToLink = (nav, link) => {
        if (!nav || !link) return;

        const indicator = nav.querySelector('.creativo-tab-indicator');
        if (!indicator) {
            createOrMoveIndicator(nav);
            return;
        }

        const target = indicatorTarget(nav, link);
        if (!target) return;

        indicator.style.transition = '';
        writeIndicatorPosition(indicator, target);
    };

    const animatePageOut = async () => {
        if (reducedMotion() || typeof pageRoot.animate !== 'function') return;

        activeTransitionAnimation?.cancel();
        const animation = pageRoot.animate(
            [
                { opacity: 1, transform: 'translate3d(0, 0, 0)' },
                { opacity: .62, transform: 'translate3d(0, -3px, 0)' },
            ],
            {
                duration: 90,
                easing: 'cubic-bezier(.4, 0, 1, 1)',
                fill: 'both',
            }
        );

        activeTransitionAnimation = animation;
        try {
            await animation.finished;
        } catch (_) {}
        animation.cancel();

        if (activeTransitionAnimation === animation) activeTransitionAnimation = null;
    };

    const animatePageIn = () => {
        if (reducedMotion() || typeof pageRoot.animate !== 'function') return;

        activeTransitionAnimation?.cancel();
        const animation = pageRoot.animate(
            [
                { opacity: .72, transform: 'translate3d(0, 9px, 0)', filter: 'blur(1.5px)' },
                { opacity: 1, transform: 'translate3d(0, 0, 0)', filter: 'blur(0)' },
            ],
            {
                duration: 340,
                easing: 'cubic-bezier(.22, .8, .2, 1)',
                fill: 'both',
            }
        );

        activeTransitionAnimation = animation;
        animation.finished.catch(() => {}).finally(() => {
            animation.cancel();
            if (activeTransitionAnimation === animation) activeTransitionAnimation = null;
        });
    };

    const navigateTab = async (targetUrl, options = {}) => {
        if (navigationInProgress) return;
        navigationInProgress = true;

        const sequence = ++navigationSequence;
        requestController?.abort();
        requestController = new AbortController();

        const currentScroll = window.scrollY;
        const targetKey = pageKey(targetUrl);
        const destinationScroll = options.scrollY !== undefined
            ? Math.max(0, Number(options.scrollY) || 0)
            : (readScroll(targetKey) ?? currentScroll);

        try {
            const response = await fetch(targetUrl.href, {
                method: 'GET',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'text/html',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: requestController.signal,
            });

            if (sequence !== navigationSequence) return;
            if (!response.ok || response.redirected) {
                window.location.assign(targetUrl.href);
                return;
            }

            const contentType = response.headers.get('content-type') || '';
            if (!contentType.includes('text/html')) {
                window.location.assign(targetUrl.href);
                return;
            }

            const html = await response.text();
            const parsedDocument = new DOMParser().parseFromString(html, 'text/html');
            const nextRoot = parsedDocument.getElementById('creativo-page-content');

            if (
                !nextRoot ||
                !findMarker(parsedDocument.head, 'CREATIVO_PAGE_STYLES_START') ||
                !findMarker(parsedDocument.head, 'CREATIVO_PAGE_STYLES_END') ||
                !findMarker(parsedDocument.body, 'CREATIVO_PAGE_SCRIPTS_START') ||
                !findMarker(parsedDocument.body, 'CREATIVO_PAGE_SCRIPTS_END')
            ) {
                window.location.assign(targetUrl.href);
                return;
            }

            if (options.pushHistory !== false) {
                writeScroll(pageKey(window.location.href), currentScroll);
                updateHistoryScroll(currentScroll);

                window.history.pushState({
                    creativoTabNavigation: true,
                    scrollY: destinationScroll,
                }, '', targetUrl.href);
            }

            const originRect = options.indicatorRect || null;
            await animatePageOut();
            if (sequence !== navigationSequence) return;

            const rootRect = pageRoot.getBoundingClientRect();
            const rootDocumentTop = rootRect.top + window.scrollY;
            const oldInlineMinHeight = pageRoot.style.minHeight;
            const oldInlineOverflowAnchor = pageRoot.style.overflowAnchor;
            const oldScrollBehavior = document.documentElement.style.scrollBehavior;
            const oldHtmlOverflowAnchor = document.documentElement.style.overflowAnchor;
            const frozenHeight = Math.max(
                Math.ceil(rootRect.height),
                Math.ceil(destinationScroll + window.innerHeight - rootDocumentTop + 24)
            );

            pageRoot.style.minHeight = `${frozenHeight}px`;
            pageRoot.style.overflowAnchor = 'none';
            document.documentElement.style.scrollBehavior = 'auto';
            document.documentElement.style.overflowAnchor = 'none';

            window.creativoPageController?.abort();
            window.creativoPageController = new AbortController();

            document.body.style.overflow = '';

            const stylesReplaced = replaceStyleRegion(parsedDocument);
            if (!stylesReplaced) {
                window.location.assign(targetUrl.href);
                return;
            }

            pageRoot.innerHTML = nextRoot.innerHTML;
            updatePageChrome(parsedDocument);

            // Restore immediately after DOM replacement, before waiting for page scripts.
            // This prevents the browser from painting a temporary scroll-to-top frame.
            window.scrollTo(0, destinationScroll);

            initialiseTabIndicators(pageRoot, originRect, Boolean(originRect));
            animatePageIn();

            const scriptsReplaced = await replaceScriptRegion(parsedDocument);
            if (!scriptsReplaced) {
                window.location.assign(targetUrl.href);
                return;
            }

            await nextFrame();
            if (sequence !== navigationSequence) return;

            // Remove the temporary height lock only after the new content is initialized.
            pageRoot.style.minHeight = oldInlineMinHeight;
            pageRoot.style.overflowAnchor = oldInlineOverflowAnchor;
            document.documentElement.style.overflowAnchor = oldHtmlOverflowAnchor;
            document.documentElement.style.scrollBehavior = oldScrollBehavior;

            await nextFrame();
            const maximumScroll = Math.max(
                0,
                document.documentElement.scrollHeight - window.innerHeight
            );
            const restoredScroll = Math.min(destinationScroll, maximumScroll);

            window.scrollTo(0, restoredScroll);
            writeScroll(targetKey, restoredScroll);
            updateHistoryScroll(restoredScroll);
        } catch (error) {
            if (error.name === 'AbortError') return;
            window.location.assign(targetUrl.href);
        } finally {
            navigationInProgress = false;
        }
    };

    document.addEventListener('click', (event) => {
        const anchor = event.target.closest('a[href]');
        if (!anchor || event.defaultPrevented) return;

        const tabNav = anchor.closest(tabNavSelector);
        const isShortcut = anchor.hasAttribute('data-creativo-tab-link');

        if (!tabNav && !isShortcut) return;
        if (navigationInProgress) {
            event.preventDefault();
            return;
        }
        if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        if (anchor.target && anchor.target !== '_self') return;
        if (anchor.hasAttribute('download')) return;

        const targetUrl = new URL(anchor.href, window.location.origin);
        if (targetUrl.origin !== window.location.origin) return;

        const isActive = anchor.classList.contains('active')
            || anchor.getAttribute('aria-selected') === 'true'
            || anchor.dataset.creativoTabActive === 'true';

        if (isActive || pageKey(targetUrl) === pageKey(window.location.href)) {
            event.preventDefault();
            writeScroll(pageKey(window.location.href), 0);
            updateHistoryScroll(0);
            window.scrollTo({ top: 0, left: 0, behavior: 'smooth' });
            return;
        }

        event.preventDefault();

        let indicatorRect = null;
        if (tabNav) {
            const indicator = tabNav.querySelector('.creativo-tab-indicator');
            if (indicator) {
                indicatorRect = indicator.getBoundingClientRect();
                animateIndicatorToLink(tabNav, anchor);
                indicatorRect = indicatorTarget(tabNav, anchor)
                    ? {
                        left: anchor.getBoundingClientRect().left,
                        width: anchor.getBoundingClientRect().width,
                    }
                    : indicatorRect;
            }
        } else {
            const currentNav = document.querySelector(tabNavSelector);
            indicatorRect = indicatorRect || currentNav?.querySelector('.creativo-tab-indicator')?.getBoundingClientRect() || null;
        }

        navigateTab(targetUrl, { indicatorRect });
    }, true);

    window.addEventListener('popstate', (event) => {
        if (navigationInProgress || !event.state?.creativoTabNavigation) {
            window.location.reload();
            return;
        }

        const currentNav = document.querySelector(tabNavSelector);
        const indicatorRect = currentNav?.querySelector('.creativo-tab-indicator')?.getBoundingClientRect() || null;

        navigateTab(new URL(window.location.href), {
            pushHistory: false,
            scrollY: event.state.scrollY ?? readScroll(pageKey(window.location.href)) ?? 0,
            indicatorRect,
        });
    });

    const initialState = window.history.state && typeof window.history.state === 'object'
        ? window.history.state
        : {};

    try {
        window.history.replaceState({
            ...initialState,
            creativoTabNavigation: true,
            scrollY: window.scrollY,
        }, '', window.location.href);
    } catch (_) {}

    initialiseTabIndicators(document);

    window.addEventListener('pageshow', () => {
        const saved = readScroll(pageKey(window.location.href));
        if (saved !== null && Math.abs(saved - window.scrollY) > 2) {
            requestAnimationFrame(() => window.scrollTo(0, saved));
        }
    }, { once: true });
})();
</script>

<!-- CREATIVO_PAGE_SCRIPTS_START -->
@stack('scripts')
<!-- CREATIVO_PAGE_SCRIPTS_END -->

</body>
</html>
