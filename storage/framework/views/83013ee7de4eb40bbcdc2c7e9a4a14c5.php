<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo e($title ?? config('app.name')); ?></title>
    <meta name="description" content="Premium website demos and ready-to-launch digital products.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg: #070b14;
            --card: #101827;
            --muted: #8e9bb2;
            --text: #f4f7fb;
            --line: #1e2a3d;
            --accent: #7c5cff;
            --accent2: #2dd4bf;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background:
                radial-gradient(circle at 10% 0%, #17203b 0, #070b14 34%),
                #070b14;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        .wrap {
            max-width: 1180px;
            margin: auto;
            padding: 0 24px;
        }

        .nav {
            height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid #ffffff0b;
            position: relative;
            z-index: 30;
        }

        .brand {
            font-family: 'Space Grotesk';
            font-size: 22px;
            font-weight: 700;
        }

        .brand span {
            color: var(--accent2);
        }

        .links {
            display: flex;
            gap: 18px;
            align-items: center;
            color: #b9c4d7;
            font-size: 14px;
        }

        .menu-button {
            width: 44px;
            height: 44px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #101827;
            color: #fff;
            cursor: pointer;
            margin-right: 8px;
        }

        .menu-button span {
            width: 19px;
            height: 2px;
            border-radius: 999px;
            background: currentColor;
            transition: .2s ease;
        }

        .header-actions {
            display: flex;
            align-items: center;
        }

        .sidebar-overlay {
            position: fixed;
            inset: 0;
            z-index: 40;
            background: #02050b99;
            backdrop-filter: blur(5px);
            opacity: 0;
            visibility: hidden;
            transition: .25s ease;
        }

        .sidebar-overlay.open {
            opacity: 1;
            visibility: visible;
        }

        .sidebar {
            position: absolute;
            top: 0;
            left: 0;
            width: min(320px, 86vw);
            height: 100%;
            padding: 22px;
            background: linear-gradient(180deg, #111a2a, #090e18);
            border-right: 1px solid var(--line);
            box-shadow: 25px 0 70px #0009;
            transform: translateX(-100%);
            transition: .28s cubic-bezier(.2,.8,.2,1);
        }

        .sidebar-overlay.open .sidebar {
            transform: translateX(0);
        }

        .sidebar-head {
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .close-sidebar {
            width: 38px;
            height: 38px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff08;
            color: #fff;
            cursor: pointer;
            font-size: 20px;
        }

        .sidebar-nav {
            display: grid;
            gap: 8px;
        }

        .sidebar-nav a,
        .sidebar-nav button {
            width: 100%;
            min-height: 48px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border: 0;
            border-radius: 12px;
            background: transparent;
            color: #cbd4e3;
            font: 600 14px 'DM Sans';
            text-align: left;
            cursor: pointer;
        }

        .sidebar-nav a:hover,
        .sidebar-nav button:hover {
            background: #ffffff08;
            color: #fff;
        }

        .sidebar-nav .active {
            background: linear-gradient(135deg, #7c5cff22, #2dd4bf12);
            border: 1px solid #7c5cff33;
            color: #fff;
        }

        .nav-icon {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #ffffff08;
            color: #72decf;
        }

        .sidebar-footer {
            position: absolute;
            left: 22px;
            right: 22px;
            bottom: 22px;
            padding: 14px;
            border-radius: 14px;
            border: 1px solid var(--line);
            background: #ffffff05;
            color: var(--muted);
            font-size: 12px;
        }

        .bottom-nav {
            display: none;
        }

        .reader-dialog {
            width: min(760px, calc(100vw - 32px));
            max-height: min(760px, calc(100vh - 32px));
            padding: 0;
            border: 1px solid var(--line);
            border-radius: 24px;
            background: #0d1421;
            color: var(--text);
            box-shadow: 0 30px 100px #000b;
        }

        .library-view {
            min-height: 520px;
            padding: 26px;
            background:
                linear-gradient(180deg, #111a2a 0%, #0d1421 72%, #080d17 72%, #080d17 100%);
        }

        .library-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .library-header h2 {
            margin: 6px 0 0;
            font: 700 26px 'Space Grotesk';
        }

        .book-shelf {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: end;
            gap: 16px 20px;
            min-height: 390px;
            padding: 20px 18px 22px;
            border-bottom: 12px solid #4a3428;
            background:
                repeating-linear-gradient(90deg, transparent 0 95px, #ffffff08 96px 97px),
                linear-gradient(180deg, transparent 0 96%, #2a1d18 96%);
        }

        .book-card {
            position: relative;
            height: 210px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 18px 14px 14px;
            border: 1px solid #ffffff22;
            border-radius: 5px 12px 10px 5px;
            background: linear-gradient(145deg, #6d58d5, #3f327f);
            box-shadow: 8px 10px 18px #0009, inset 7px 0 #ffffff12;
            color: #fff;
            text-align: left;
            cursor: pointer;
            transform-origin: bottom;
            transition: .18s ease;
        }

        .book-card:nth-child(3n+2) {
            height: 230px;
            background: linear-gradient(145deg, #227e78, #14534f);
        }

        .book-card:nth-child(3n+3) {
            height: 195px;
            background: linear-gradient(145deg, #b05d6d, #743443);
        }

        .book-card:hover,
        .book-card.selected {
            transform: translateY(-8px);
            border-color: #72decf;
        }

        .book-card-title {
            font: 700 16px/1.25 'Space Grotesk';
            overflow: hidden;
        }

        .book-card-meta {
            font-size: 11px;
            color: #ffffffb8;
        }

        .library-menu {
            position: fixed;
            z-index: 120;
            display: none;
            gap: 8px;
            width: 220px;
            padding: 10px;
            border: 1px solid #34425a;
            border-radius: 14px;
            background: #101827f6;
            box-shadow: 0 20px 60px #000c;
        }

        .library-menu.open {
            display: grid;
        }

        .library-menu button {
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff08;
            color: #fff;
            cursor: pointer;
        }

        .library-menu button.danger {
            color: #ff9aaa;
        }

        .reader-dialog::backdrop {
            background: #02050bb8;
            backdrop-filter: blur(7px);
        }

        .reader-shell {
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            max-height: min(700px, calc(100vh - 42px));
        }

        .reader-content,
        .reader-notes {
            min-height: 420px;
            padding: 28px;
        }

        .reader-content {
            overflow-y: auto;
            border-right: 1px solid var(--line);
        }

        .reader-notes {
            background: #080d17;
        }

        .reader-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 22px;
        }

        .reader-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .reader-controls button,
        .reader-close {
            width: 36px;
            height: 36px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff08;
            color: #fff;
            cursor: pointer;
        }

        .reader-copy {
            font: 700 18px / 1 'Space Grotesk';
        }

        #readerText {
            font-size: 17px;
            line-height: 1.9;
            color: #cbd4e3;
        }

        .reader-block {
            position: relative;
            margin: 8px 0;
            border: 1px solid transparent;
            border-radius: 10px;
            outline: none;
        }

        .reader-block.editing {
            padding: 10px;
            border-color: #7c5cff66;
            background: #080d17;
        }

        .reader-block.selected {
            outline: 2px solid #72decf;
            outline-offset: 3px;
        }

        .reader-block img {
            display: block;
            max-width: 100%;
            max-height: 360px;
            margin: auto;
            border-radius: 12px;
            object-fit: contain;
        }

        .reader-block.dragging {
            opacity: .45;
        }

        .reader-long-menu {
            position: fixed;
            z-index: 100;
            width: min(330px, calc(100vw - 24px));
            display: none;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            padding: 10px;
            border: 1px solid #34425a;
            border-radius: 16px;
            background: #101827f6;
            box-shadow: 0 20px 60px #000c;
            backdrop-filter: blur(14px);
        }

        .reader-long-menu.open {
            display: grid;
        }

        .reader-long-menu button {
            min-height: 42px;
            border: 1px solid var(--line);
            border-radius: 10px;
            background: #ffffff08;
            color: #fff;
            font: 600 12px 'DM Sans';
            cursor: pointer;
        }

        .reader-long-menu button.danger {
            color: #ff9aaa;
        }

        .reader-highlight {
            padding: 1px 2px;
            border-radius: 4px;
            background: #ffe66d55;
            color: #fff2a8;
        }

        .reader-note {
            width: 100%;
            height: 280px;
            resize: vertical;
            padding: 14px;
            border: 1px solid var(--line);
            border-radius: 12px;
            background: #050914;
            color: #fff;
            font: 15px/1.7 'DM Sans';
            outline: none;
        }

        .reader-note:focus {
            border-color: #7c5cff;
        }

        .note-status {
            min-height: 18px;
            margin-top: 8px;
            color: #72decf;
            font-size: 12px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 16px;
            border-radius: 12px;
            background: #fff;
            color: #101522;
            font-weight: 700;
            border: 0;
            cursor: pointer;
        }

        .btn.primary {
            background: linear-gradient(135deg, var(--accent), #9b8aff);
            color: #fff;
        }

        .btn.ghost {
            background: #ffffff08;
            color: #fff;
            border: 1px solid var(--line);
        }

        .hero {
            padding: 86px 0 62px;
            display: grid;
            grid-template-columns: 1.25fr 0.75fr;
            gap: 50px;
            align-items: center;
        }

        .eyebrow {
            color: #8feee0;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .16em;
            font-weight: 700;
        }

        .hero h1 {
            font: 700 clamp(42px, 6vw, 72px) / 1.02 'Space Grotesk';
            margin: 14px 0 18px;
            letter-spacing: -.05em;
        }

        .hero p {
            font-size: 18px;
            color: var(--muted);
            line-height: 1.7;
            max-width: 670px;
        }

        .hero-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .orb {
            height: 330px;
            border-radius: 36px;
            background: linear-gradient(145deg, #151f37, #0c1322);
            border: 1px solid var(--line);
            position: relative;
            overflow: hidden;
            box-shadow: 0 30px 80px #0008;
        }

        .orb::before,
        .orb::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            filter: blur(2px);
        }

        .orb::before {
            width: 230px;
            height: 230px;
            background: #7c5cff66;
            top: 20px;
            right: -30px;
        }

        .orb::after {
            width: 170px;
            height: 170px;
            background: #2dd4bf55;
            bottom: -25px;
            left: 30px;
        }

        .orb .mini {
            position: absolute;
            inset: 48px;
            border: 1px solid #ffffff18;
            border-radius: 24px;
            background: #ffffff09;
            backdrop-filter: blur(12px);
            padding: 24px;
            z-index: 1;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .section {
            padding: 44px 0 80px;
        }

        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: end;
            margin-bottom: 22px;
        }

        .section h2 {
            font: 700 30px 'Space Grotesk';
            margin: 0;
        }

        .muted {
            color: var(--muted);
        }

        .card {
            background: linear-gradient(180deg, #111a2a, #0d1421);
            border: 1px solid var(--line);
            border-radius: 20px;
            overflow: hidden;
            transition: .2s;
        }

        .card:hover {
            transform: translateY(-4px);
            border-color: #34415b;
        }

        .thumb {
            height: 190px;
            background: #151d2e;
            overflow: hidden;
        }

        .thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .card-body {
            padding: 18px;
        }

        .tag {
            display: inline-flex;
            padding: 5px 9px;
            border-radius: 999px;
            background: #ffffff08;
            border: 1px solid #ffffff0b;
            color: #aab7ca;
            font-size: 11px;
        }

        .card h3 {
            font: 600 20px 'Space Grotesk';
            margin: 12px 0 7px;
        }

        .price {
            font-size: 19px;
            font-weight: 700;
        }

        .row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            align-items: center;
        }

        .flash {
            padding: 12px 15px;
            border-radius: 12px;
            background: #2dd4bf12;
            border: 1px solid #2dd4bf33;
            color: #baf8ef;
            margin: 18px 0;
        }

        .error {
            background: #ff5c7a12;
            border-color: #ff5c7a44;
            color: #ffc2cf;
        }

        .form {
            max-width: 620px;
            margin: 60px auto;
            background: #0d1421;
            border: 1px solid var(--line);
            padding: 28px;
            border-radius: 22px;
        }

        .input {
            width: 100%;
            padding: 13px 14px;
            margin: 7px 0 15px;
            background: #080d17;
            border: 1px solid var(--line);
            border-radius: 12px;
            color: #fff;
            outline: none;
        }

        .input:focus {
            border-color: #6e60d9;
        }

        .label {
            font-size: 13px;
            color: #b7c1d1;
        }

        .detail {
            padding: 55px 0;
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .preview {
            height: 430px;
            border-radius: 24px;
            overflow: hidden;
            border: 1px solid var(--line);
            background: #111827;
        }

        .preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .detail h1 {
            font: 700 48px / 1.05 'Space Grotesk';
            margin: 10px 0 15px;
        }

        .chips {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin: 18px 0;
        }

        .review {
            padding: 15px 0;
            border-top: 1px solid var(--line);
        }

        .footer {
            border-top: 1px solid #ffffff0b;
            padding: 30px 0;
            color: #728099;
            font-size: 13px;
        }

        .admin-shell {
            min-height: 100vh;
            background: #080c14;
        }

        .admin {
            max-width: 1200px;
            margin: auto;
            padding: 30px 24px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .stat {
            padding: 20px;
            border: 1px solid var(--line);
            border-radius: 18px;
            background: #0e1625;
        }

        .stat b {
            display: block;
            font: 700 30px 'Space Grotesk';
            margin-top: 8px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 14px;
            border-bottom: 1px solid var(--line);
            text-align: left;
            font-size: 13px;
        }

        .table th {
            color: #7f8ba1;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .topline {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
        }

        @media (max-width: 850px) {
            .hero,
            .detail-grid {
                grid-template-columns: 1fr;
            }

            .grid {
                grid-template-columns: 1fr 1fr;
            }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .links {
                display: none;
            }

            body {
                padding-bottom: calc(64px + env(safe-area-inset-bottom));
            }

            .nav {
                position: sticky;
                top: 0;
                height: 68px;
                width: 100%;
                max-width: none;
                margin: 0;
                padding: 0 16px;
                background: #070b14e8;
                backdrop-filter: blur(16px);
            }

            .nav .header-actions {
                width: 100%;
                justify-content: center;
            }

            .nav .menu-button {
                position: absolute;
                left: 16px;
            }

            .nav .brand {
                font-size: 20px;
            }

            .bottom-nav {
                position: fixed;
                z-index: 35;
                left: 0;
                right: 0;
                bottom: 0;
                width: 100%;
                height: calc(64px + env(safe-area-inset-bottom));
                padding: 6px 6px env(safe-area-inset-bottom);
                display: grid;
                grid-template-columns: repeat(5, 1fr);
                align-items: center;
                border: 0;
                border-top: 1px solid #263449;
                border-radius: 0;
                background: #101827f2;
                box-shadow: 0 -10px 30px #0007;
                backdrop-filter: blur(16px);
            }

            .bottom-nav form {
                width: 100%;
            }

            .bottom-nav a,
            .bottom-nav button {
                height: 52px;
                display: flex;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                gap: 4px;
                border: 0;
                border-radius: 12px;
                background: transparent;
                color: #8997ad;
                font: 600 10px 'DM Sans';
                cursor: pointer;
            }

            .bottom-nav a.active {
                background: linear-gradient(135deg, #7c5cff26, #2dd4bf12);
                color: #fff;
            }

            .bottom-nav .bottom-icon {
                font-size: 18px;
                line-height: 1;
            }

            .footer {
                padding-bottom: 30px;
            }

            .reader-dialog {
                width: 100%;
                max-width: none;
                max-height: calc(100vh - 16px);
                margin: auto 0 0;
                border-right: 0;
                border-bottom: 0;
                border-left: 0;
                border-radius: 22px 22px 0 0;
            }

            .library-view {
                min-height: calc(100vh - 16px);
                padding: 20px 14px;
            }

            .book-shelf {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                padding: 16px 12px 18px;
            }

            .book-card,
            .book-card:nth-child(3n+2),
            .book-card:nth-child(3n+3) {
                height: 190px;
            }

            .reader-shell {
                grid-template-columns: 1fr;
                max-height: calc(100vh - 16px);
                overflow-y: auto;
            }

            .reader-content,
            .reader-notes {
                min-height: auto;
                padding: 20px;
            }

            .reader-content {
                border-right: 0;
                border-bottom: 1px solid var(--line);
            }

            .reader-note {
                height: 180px;
            }
        }

        @media (max-width: 560px) {
            .grid,
            .stats {
                grid-template-columns: 1fr;
            }

            .hero {
                padding-top: 55px;
            }

            .detail h1 {
                font-size: 38px;
            }
        }
    </style>
</head>

<body>
    <header class="wrap nav">
        <div class="header-actions">
            <button class="menu-button" type="button" id="openSidebar" aria-label="Open sidebar" aria-expanded="false">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <a class="brand" href="<?php echo e(route('home')); ?>">
                Demo<span>Hub</span>
            </a>
        </div>

        <nav class="links">
            <a href="<?php echo e(route('home')); ?>">Explore</a>

            <?php if(session('user_id')): ?>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn ghost" type="submit">Sign out</button>
                </form>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>">Sign in</a>
                <a class="btn primary" href="<?php echo e(route('register')); ?>">Get started</a>
            <?php endif; ?>
        </nav>
    </header>

    <div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true">
        <aside class="sidebar" aria-label="Main sidebar">
            <div class="sidebar-head">
                <a class="brand" href="<?php echo e(route('home')); ?>">Demo<span>Hub</span></a>
                <button class="close-sidebar" type="button" id="closeSidebar" aria-label="Close sidebar">×</button>
            </div>

            <nav class="sidebar-nav">
                <a class="active" href="<?php echo e(route('home')); ?>">
                    <span class="nav-icon">⌂</span>
                    Home
                </a>
                <a href="<?php echo e(route('home')); ?>#projects">
                    <span class="nav-icon">▦</span>
                    Projects
                </a>
                <?php if(session('user_id')): ?>
                    <a href="<?php echo e(route('home')); ?>">
                        <span class="nav-icon">◉</span>
                        My Account
                    </a>
                    <form method="POST" action="<?php echo e(route('logout')); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit">
                            <span class="nav-icon">↗</span>
                            Sign out
                        </button>
                    </form>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>">
                        <span class="nav-icon">→</span>
                        Sign in
                    </a>
                    <a href="<?php echo e(route('register')); ?>">
                        <span class="nav-icon">+</span>
                        Create account
                    </a>
                <?php endif; ?>
                <a href="<?php echo e(route('admin.login')); ?>">
                    <span class="nav-icon">⚙</span>
                    Admin panel
                </a>
            </nav>

            <div class="sidebar-footer">
                Premium digital products, demos and ready-to-launch solutions.
            </div>
        </aside>
    </div>

    <?php if(session('success')): ?>
        <div class="wrap">
            <div class="flash">
                <?php echo e(session('success')); ?>

            </div>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="wrap">
            <div class="flash error">
                <?php echo e(session('error')); ?>

            </div>
        </div>
    <?php endif; ?>

    <?php echo $__env->yieldContent('content'); ?>

    <footer class="footer">
        <div class="wrap">
            © <?php echo e(date('Y')); ?> DemoHub · Crafted for showcasing digital products.
        </div>
    </footer>

    <nav class="bottom-nav" aria-label="Mobile navigation">
        <a class="active" href="<?php echo e(route('home')); ?>">
            <span class="bottom-icon">⌂</span>
            Home
        </a>
        <a href="<?php echo e(route('home')); ?>#projects">
            <span class="bottom-icon">▦</span>
            Projects
        </a>
        <?php if(session('user_id')): ?>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit">
                    <span class="bottom-icon">↗</span>
                    Sign out
                </button>
            </form>
        <?php else: ?>
            <a href="<?php echo e(route('login')); ?>">
                <span class="bottom-icon">→</span>
                Sign in
            </a>
        <?php endif; ?>
        <button type="button" id="openReader">
            <span class="bottom-icon">▤</span>
            বই
        </button>
        <a href="<?php echo e(route('admin.login')); ?>">
            <span class="bottom-icon">⚙</span>
            Admin
        </a>
    </nav>

    <dialog class="reader-dialog" id="readerDialog">
        <div class="library-view" id="libraryView">
            <div class="library-header">
                <div>
                    <div class="eyebrow">আমার লাইব্রারি</div>
                    <h2>বইয়ের তাক</h2>
                </div>
                <button type="button" class="reader-close" id="closeLibrary" aria-label="বন্ধ করুন">×</button>
            </div>
            <div class="book-shelf" id="bookShelf"></div>
        </div>
        <div class="reader-shell" id="readerView" hidden>
            <section class="reader-content">
                <div class="reader-toolbar">
                    <div>
                        <div class="eyebrow">বই রিডার</div>
                        <h2 id="readerTitle" style="margin:8px 0 0;font:700 22px 'Space Grotesk'">পড়ার জায়গা</h2>
                    </div>
                    <div class="reader-controls">
                        <button type="button" id="backToLibrary" aria-label="বইয়ের তাক">‹</button>
                        <button type="button" id="decreaseReaderFont" aria-label="ছোট করুন">A-</button>
                        <button type="button" id="increaseReaderFont" aria-label="বড় করুন">A+</button>
                        <button type="button" class="reader-close" id="closeReader" aria-label="বন্ধ করুন">×</button>
                    </div>
                </div>
                <article id="readerText"></article>
                <input type="file" id="readerImageInput" accept="image/*" hidden>
            </section>
            <aside class="reader-notes">
                <div class="eyebrow">আমার নোট</div>
                <textarea class="reader-note" id="readerNote" placeholder="গুরুত্বপূর্ণ অংশ লিখুন..." aria-label="বই নোট"></textarea>
                <div class="note-status" id="noteStatus">নিজে নিজেই সংরক্ষিত হবে</div>
            </aside>
        </div>
    </dialog>

    <div class="reader-long-menu" id="readerLongMenu" aria-label="বই ফাংশন">
        <button type="button" data-action="add-text">টেক্সট যোগ</button>
        <button type="button" data-action="edit">এডিট</button>
        <button type="button" data-action="image">ছবি যোগ</button>
        <button type="button" data-action="highlight">হাইলাইট</button>
        <button type="button" data-action="move-up">আগে নিন</button>
        <button type="button" data-action="move-down">পরে নিন</button>
        <button type="button" data-action="delete" class="danger">ডিলেট</button>
    </div>

    <div class="library-menu" id="libraryMenu" aria-label="বই মেনু">
        <button type="button" data-library-action="add">নতুন বই যোগ</button>
        <button type="button" data-library-action="delete" class="danger">বই ডিলেট</button>
    </div>

    <script>
        const openSidebar = document.getElementById('openSidebar');
        const closeSidebar = document.getElementById('closeSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function setSidebar(open) {
            sidebarOverlay.classList.toggle('open', open);
            sidebarOverlay.setAttribute('aria-hidden', open ? 'false' : 'true');
            openSidebar.setAttribute('aria-expanded', open ? 'true' : 'false');
            document.body.style.overflow = open ? 'hidden' : '';
        }

        openSidebar.addEventListener('click', () => setSidebar(true));
        closeSidebar.addEventListener('click', () => setSidebar(false));
        sidebarOverlay.addEventListener('click', (event) => {
            if (event.target === sidebarOverlay) setSidebar(false);
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') setSidebar(false);
        });

        const readerDialog = document.getElementById('readerDialog');
        const openReader = document.getElementById('openReader');
        const closeReader = document.getElementById('closeReader');
        const readerTitle = document.getElementById('readerTitle');
        const readerText = document.getElementById('readerText');
        const readerNote = document.getElementById('readerNote');
        const noteStatus = document.getElementById('noteStatus');
        let readerFontSize = 17;
        let selectedReaderBlock = null;
        let readerPressTimer = null;
        const readerImageInput = document.getElementById('readerImageInput');
        const readerLongMenu = document.getElementById('readerLongMenu');
        let readerDraftKey = '';
        const libraryView = document.getElementById('libraryView');
        const readerView = document.getElementById('readerView');
        const bookShelf = document.getElementById('bookShelf');
        const libraryMenu = document.getElementById('libraryMenu');
        const libraryKey = 'demohub-library';
        let selectedLibraryBook = null;
        let libraryPressTimer = null;

        function getReaderContent() {
            const pageTitle = document.querySelector('.detail h1, .hero h1');
            const pageText = document.querySelector('.detail p, .hero p');
            return {
                title: pageTitle ? pageTitle.textContent.trim() : 'DemoHub',
                text: pageText ? pageText.textContent.trim() : 'আপনার প্রজেক্টের বিস্তারিত এখানে পড়তে পারবেন।'
            };
        }

        function getLibrary() {
            try {
                return JSON.parse(localStorage.getItem(libraryKey) || '[]');
            } catch (error) {
                return [];
            }
        }

        function saveLibrary(books) {
            localStorage.setItem(libraryKey, JSON.stringify(books));
        }

        function ensureLibraryBook(content) {
            const books = getLibrary();
            const id = 'project:' + window.location.pathname;
            if (!books.some((book) => book.id === id)) {
                books.push({
                    id,
                    title: content.title,
                    content: content.text,
                    updatedAt: Date.now()
                });
                saveLibrary(books);
            }
        }

        function renderLibrary() {
            bookShelf.innerHTML = '';
            getLibrary().forEach((book) => {
                const card = document.createElement('button');
                card.type = 'button';
                card.className = 'book-card';
                card.dataset.bookId = book.id;
                card.innerHTML =
                    '<span class="book-card-title"></span>' +
                    '<span class="book-card-meta">খুলতে চাপুন</span>';
                card.querySelector('.book-card-title').textContent = book.title;
                card.addEventListener('click', () => openSelectedBook(book));

                card.addEventListener('pointerdown', (event) => {
                    selectedLibraryBook = card;
                    libraryPressTimer = window.setTimeout(() => {
                        if (navigator.vibrate) navigator.vibrate(50);
                        card.classList.add('selected');
                        libraryMenu.style.left = Math.min(event.clientX, window.innerWidth - 230) + 'px';
                        libraryMenu.style.top = Math.min(event.clientY, window.innerHeight - 110) + 'px';
                        libraryMenu.classList.add('open');
                    }, 5000);
                });
                card.addEventListener('pointerup', () => window.clearTimeout(libraryPressTimer));
                card.addEventListener('pointerleave', () => window.clearTimeout(libraryPressTimer));
                card.addEventListener('pointercancel', () => window.clearTimeout(libraryPressTimer));
                card.addEventListener('contextmenu', (event) => event.preventDefault());
                bookShelf.appendChild(card);
            });
        }

        function openBookReader() {
            const content = getReaderContent();
            const noteKey = 'demohub-reader-note:' + window.location.pathname;
            readerDraftKey = 'demohub-reader-draft:' + window.location.pathname;
            ensureLibraryBook(content);
            renderLibrary();
            libraryView.hidden = false;
            readerView.hidden = true;
            readerDialog.showModal();
        }

        function openSelectedBook(book) {
            readerTitle.textContent = book.title;
            readerText.innerHTML = '';
            const savedDraft = localStorage.getItem('demohub-reader-draft:' + book.id);
            if (savedDraft) {
                readerText.innerHTML = savedDraft;
            } else {
                const block = document.createElement('p');
                block.className = 'reader-block';
                block.textContent = book.content || 'নতুন বইয়ের লেখা এখানে লিখুন...';
                block.draggable = true;
                readerText.appendChild(block);
            }
            readerText.querySelectorAll('.reader-block').forEach(prepareReaderBlock);
            readerDraftKey = 'demohub-reader-draft:' + book.id;
            readerNote.value = localStorage.getItem('demohub-reader-note:' + book.id) || '';
            readerNote.dataset.noteKey = 'demohub-reader-note:' + book.id;
            libraryView.hidden = true;
            readerView.hidden = false;
        }

        function prepareReaderBlock(block) {
            block.classList.add('reader-block');
            block.draggable = true;
            block.addEventListener('click', () => selectReaderBlock(block));
            block.addEventListener('dragstart', () => block.classList.add('dragging'));
            block.addEventListener('dragend', () => {
                block.classList.remove('dragging');
                saveReaderDraft();
            });
            block.addEventListener('dragover', (event) => event.preventDefault());
        }

        function selectReaderBlock(block) {
            document.querySelectorAll('.reader-block.selected').forEach((item) => item.classList.remove('selected'));
            selectedReaderBlock = block;
            block.classList.add('selected');
        }

        function saveReaderDraft() {
            try {
                localStorage.setItem(readerDraftKey, readerText.innerHTML);
            } catch (error) {
                noteStatus.textContent = 'ছবিটি বড়; নোট সেভ হয়েছে';
            }
        }

        function closeReaderMenu() {
            readerLongMenu.classList.remove('open');
        }

        function showReaderMenu(event) {
            if (selectedReaderBlock) selectedReaderBlock.classList.add('selected');
            readerLongMenu.style.left = Math.min(event.clientX, window.innerWidth - 340) + 'px';
            readerLongMenu.style.top = Math.min(event.clientY, window.innerHeight - 210) + 'px';
            readerLongMenu.classList.add('open');
        }

        readerText.addEventListener('pointerdown', (event) => {
            const block = event.target.closest('.reader-block');
            if (!block) return;
            selectReaderBlock(block);
            closeReaderMenu();
            readerPressTimer = window.setTimeout(() => {
                if (navigator.vibrate) navigator.vibrate(50);
                showReaderMenu(event);
            }, 5000);
        });

        readerText.addEventListener('pointerup', () => window.clearTimeout(readerPressTimer));
        readerText.addEventListener('pointerleave', () => window.clearTimeout(readerPressTimer));
        readerText.addEventListener('pointercancel', () => window.clearTimeout(readerPressTimer));
        readerText.addEventListener('contextmenu', (event) => event.preventDefault());

        readerText.addEventListener('dragover', (event) => {
            event.preventDefault();
            const dragging = document.querySelector('.reader-block.dragging');
            const target = event.target.closest('.reader-block');
            if (dragging && target && target !== dragging) {
                const rect = target.getBoundingClientRect();
                if (event.clientY > rect.top + rect.height / 2) {
                    target.after(dragging);
                } else {
                    target.before(dragging);
                }
            }
        });

        readerLongMenu.addEventListener('click', (event) => {
            const button = event.target.closest('[data-action]');
            if (!button) return;
            const action = button.dataset.action;

            if (action === 'add-text') {
                const block = document.createElement('p');
                block.className = 'reader-block';
                block.textContent = 'নতুন লেখা লিখুন...';
                block.contentEditable = 'true';
                block.classList.add('editing');
                (selectedReaderBlock ? selectedReaderBlock.after(block) : readerText.append(block));
                prepareReaderBlock(block);
                selectReaderBlock(block);
                block.focus();
            }

            if (action === 'edit' && selectedReaderBlock) {
                selectedReaderBlock.contentEditable = 'true';
                selectedReaderBlock.classList.add('editing');
                selectedReaderBlock.focus();
            }

            if (action === 'image') {
                readerImageInput.click();
            }

            if (action === 'highlight') {
                const selection = window.getSelection();
                if (selection && !selection.isCollapsed && selectedReaderBlock?.contains(selection.anchorNode)) {
                    const range = selection.getRangeAt(0);
                    const mark = document.createElement('mark');
                    mark.className = 'reader-highlight';
                    range.surroundContents(mark);
                }
            }

            if (action === 'move-up' && selectedReaderBlock?.previousElementSibling) {
                selectedReaderBlock.previousElementSibling.before(selectedReaderBlock);
            }

            if (action === 'move-down' && selectedReaderBlock?.nextElementSibling) {
                selectedReaderBlock.nextElementSibling.after(selectedReaderBlock);
            }

            if (action === 'delete' && selectedReaderBlock) {
                selectedReaderBlock.remove();
                selectedReaderBlock = null;
            }

            saveReaderDraft();
            closeReaderMenu();
        });

        readerText.addEventListener('input', saveReaderDraft);

        readerImageInput.addEventListener('change', () => {
            const file = readerImageInput.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = () => {
                const block = document.createElement('figure');
                block.className = 'reader-block';
                block.innerHTML = '<img alt="Reader image" src="' + reader.result + '">';
                (selectedReaderBlock ? selectedReaderBlock.after(block) : readerText.append(block));
                prepareReaderBlock(block);
                selectReaderBlock(block);
                saveReaderDraft();
            };
            reader.readAsDataURL(file);
            readerImageInput.value = '';
        });

        openReader?.addEventListener('click', openBookReader);
        document.querySelectorAll('.openReaderButton').forEach((button) => {
            button.addEventListener('click', openBookReader);
        });
        closeReader.addEventListener('click', () => readerDialog.close());
        document.getElementById('closeLibrary').addEventListener('click', () => readerDialog.close());
        document.getElementById('backToLibrary').addEventListener('click', () => {
            libraryView.hidden = false;
            readerView.hidden = true;
            renderLibrary();
        });

        bookShelf.addEventListener('pointerdown', (event) => {
            if (event.target !== bookShelf) return;
            libraryPressTimer = window.setTimeout(() => {
                selectedLibraryBook = null;
                libraryMenu.style.left = Math.min(event.clientX, window.innerWidth - 230) + 'px';
                libraryMenu.style.top = Math.min(event.clientY, window.innerHeight - 110) + 'px';
                libraryMenu.classList.add('open');
            }, 5000);
        });
        bookShelf.addEventListener('pointerup', () => window.clearTimeout(libraryPressTimer));
        bookShelf.addEventListener('pointerleave', () => window.clearTimeout(libraryPressTimer));

        libraryMenu.addEventListener('click', (event) => {
            const button = event.target.closest('[data-library-action]');
            if (!button) return;

            if (button.dataset.libraryAction === 'add') {
                const title = prompt('নতুন বইয়ের নাম');
                if (!title || !title.trim()) {
                    libraryMenu.classList.remove('open');
                    return;
                }
                const content = prompt('প্রথম লেখাটি লিখুন') || '';
                const books = getLibrary();
                books.push({
                    id: 'custom:' + Date.now(),
                    title: title.trim(),
                    content: content.trim(),
                    updatedAt: Date.now()
                });
                saveLibrary(books);
                renderLibrary();
            }

            if (button.dataset.libraryAction === 'delete' && selectedLibraryBook) {
                if (!confirm('এই বইটি ডিলেট করবেন?')) {
                    libraryMenu.classList.remove('open');
                    return;
                }
                const bookId = selectedLibraryBook.dataset.bookId;
                saveLibrary(getLibrary().filter((book) => book.id !== bookId));
                localStorage.removeItem('demohub-reader-draft:' + bookId);
                localStorage.removeItem('demohub-reader-note:' + bookId);
                selectedLibraryBook = null;
                renderLibrary();
            }

            libraryMenu.classList.remove('open');
        });

        readerDialog.addEventListener('click', (event) => {
            if (event.target === readerDialog) readerDialog.close();
        });

        readerNote.addEventListener('input', () => {
            localStorage.setItem(readerNote.dataset.noteKey, readerNote.value);
            noteStatus.textContent = 'সংরক্ষণ হয়েছে';
            window.clearTimeout(readerNote.saveTimer);
            readerNote.saveTimer = window.setTimeout(() => {
                noteStatus.textContent = 'নিজে নিজেই সংরক্ষিত হবে';
            }, 1500);
        });

        document.getElementById('decreaseReaderFont').addEventListener('click', () => {
            readerFontSize = Math.max(14, readerFontSize - 1);
            readerText.style.fontSize = readerFontSize + 'px';
        });

        document.getElementById('increaseReaderFont').addEventListener('click', () => {
            readerFontSize = Math.min(24, readerFontSize + 1);
            readerText.style.fontSize = readerFontSize + 'px';
        });
    </script>
</body>
</html>
<?php /**PATH E:\Laravel Project\DemoHub\resources\views\layouts\app.blade.php ENDPATH**/ ?>