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
    </script>
</body>
</html>
<?php /**PATH E:\Laravel Project\DemoHub\resources\views/layouts/app.blade.php ENDPATH**/ ?>