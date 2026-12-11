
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

        html.sidebar-collapsed .freelancer-group[open] .freelancer-sub {
            position: fixed;

            left: var(--sidebar-folded);
            top: var(--freelancer-flyout-top, 220px);

            width: 220px;
            z-index: 110;

            margin: 0;
            padding: 9px;

            background: var(--bg-surface);

            border: 1px solid var(--border);
            border-radius: 13px;

            box-shadow: 0 8px 25px rgba(0, 0, 0, .35);
        }

        html.sidebar-collapsed .freelancer-sub a {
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
            width: 100%;
            max-width: 1500px;

            margin: 0 auto;
            padding: 27px 30px 40px;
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

            .mobile-nav-link {
                min-width: 0;

                display: flex;
                flex-direction: column;

                align-items: center;
                justify-content: center;

                gap: 4px;

                color: var(--text-muted);

                font-size: 9px;
                font-weight: 700;
            }

            .mobile-nav-link.active {
                color: #818cff;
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

    @stack('styles')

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

    $isFreelancerArea = request()->routeIs('freelancer.*');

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
                            href="{{ route('freelancer.commissions') }}"
                            class="{{ request()->routeIs('freelancer.commissions') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Komisi Masuk
                        </a>

                        <a
                            href="{{ route('freelancer.dashboard') }}"
                            class="{{ request()->routeIs('freelancer.dashboard') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Dashboard Freelancer
                        </a>

                        <a
                            href="{{ route('freelancer.public-profile', ['handle' => auth()->user()->handle]) }}"
                            class="{{ request()->routeIs('freelancer.profile.preview') ? 'active' : '' }}"
                        >
                            <span class="freelancer-mark"></span>
                            Preview Profil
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
            @yield('content')
        </main>

    </div>

</div>

<!-- =================================
     MOBILE BOTTOM NAVIGATION
================================== -->

<nav
    class="mobile-bottom-nav"
    aria-label="Navigasi bawah"
    style="--mobile-nav-columns: {{ ($isFreelancer && $profilePreviewUrl) ? 5 : 4 }};"
>

    <a
        href="{{ route('dashboard') }}"
        class="mobile-nav-link {{ $isHome ? 'active' : '' }}"
        @if($isHome) aria-current="page" @endif
    >
        @include('partials.icon', ['name' => 'home'])
        <span>Beranda</span>
    </a>

    <a
        href="{{ route('explore') }}"
        class="mobile-nav-link {{ $isExplore ? 'active' : '' }}"
        @if($isExplore) aria-current="page" @endif
    >
        @include('partials.icon', ['name' => 'compass'])
        <span>Jelajah</span>
    </a>

    <a
        href="{{ route('orders') }}"
        class="mobile-nav-link {{ $isOrders ? 'active' : '' }}"
        @if($isOrders) aria-current="page" @endif
    >
        @include('partials.icon', ['name' => 'clipboard'])
        <span>Pesanan</span>
    </a>

    <a
        href="{{ route('chat') }}"
        class="mobile-nav-link {{ $isChat ? 'active' : '' }}"
        @if($isChat) aria-current="page" @endif
    >
        @include('partials.icon', ['name' => 'chat'])
        <span>Chat</span>
    </a>

    @if($isFreelancer && $profilePreviewUrl)

        <a
            href="{{ $profilePreviewUrl }}"
            class="mobile-nav-link mobile-profile-link"
            aria-label="Buka preview profil"
            title="Preview Profil"
        >

            <span class="mobile-profile-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </span>

            <span>Profil</span>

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

        function positionFreelancerMenu() {

            if (!freelancerMenu) return;

            if (!root.classList.contains('sidebar-collapsed')) {
                return;
            }

            if (!freelancerMenu.open) return;

            const summary = freelancerMenu.querySelector(
                'summary'
            );

            if (!summary) return;

            const rect = summary.getBoundingClientRect();

            freelancerMenu.style.setProperty(
                '--freelancer-flyout-top',
                `${rect.top}px`
            );

        }

        if (freelancerMenu) {

            freelancerMenu.addEventListener(
                'toggle',
                positionFreelancerMenu
            );

            window.addEventListener(
                'resize',
                positionFreelancerMenu
            );

            const sidebarScroll = document.querySelector(
                '.sidebar-scroll'
            );

            if (sidebarScroll) {

                sidebarScroll.addEventListener(
                    'scroll',
                    positionFreelancerMenu
                );

            }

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

@stack('scripts')

</body>
</html>
