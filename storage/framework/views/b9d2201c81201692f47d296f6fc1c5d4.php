<!doctype html>
<html lang="en" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Stationary Hub BD'); ?> · Stationary Hub BD</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="<?php echo e(asset('css/store.css')); ?>">
    <script defer src="<?php echo e(asset('js/store.js')); ?>"></script>

    <style>
        /* Brand & theme colors */
        :root {
            --brand-gold: #f8dfbb;
            --brand-sub: #d6cfc2;
            --brand-mask: #1e201d;
        }

        html[data-theme="dark"] {
            --brand-gold: #f8dfbb;
            --brand-sub: #d6cfc2;
            --brand-mask: #1c1f1c;
        }

        body {
            font-size: 16px;
        }

        .main-nav a,
        .account-link,
        .header-actions,
        .admin-quick-nav a {
            font-size: 15px;
        }

        /* Brand block */
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 11px;
            text-decoration: none;
            color: #f8dfbb !important;
        }

        /* Icon size */
        .brand-icon {
            width: 44px; /* CHANGED: Increased desktop icon width from 38px to 44px */
            height: 45px; /* Unchanged */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-icon svg {
            width: 100%;
            height: 100%;
            display: block;
            overflow: visible;
            transform: scaleY(1.2);
            transform-origin: center;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.15;
        }

        .brand-title {
            font-family: 'Playfair Display', Georgia, serif;
            font-style: italic;
            font-weight: 700;
            font-size: 20px;
            letter-spacing: -0.01em;
            color: #f8dfbb !important;
        }

        .brand-tagline {
            font-family: 'DM Sans', sans-serif;
            font-style: normal;
            font-weight: 400;
            font-size: 12px;
            line-height: 1.25;
            margin-top: 8px;
            color: var(--brand-sub);
        }

        .footer-brand .brand-title {
            font-size: 18px;
        }

        .footer-brand .brand-tagline {
            font-size: 11.5px;
        }

        .brand-mark {
            display: none !important;
        }

        /* Cart icon */
        .cart-icon {
            width: 23px;
            height: 23px;
            display: inline-block;
            vertical-align: middle;
        }

        .cart-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
        }

        .cart-link sup {
            font-size: 11px;
        }

        /* Admin nav */
        .admin-quick-nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 24px;
            background: #222;
            color: #fff;
            position: relative;
            z-index: 50;
        }

        .admin-quick-nav .admin-nav-label {
            font-weight: 700;
            margin-right: 8px;
        }

        .admin-quick-nav a {
            display: inline-block;
            color: #fff !important;
            text-decoration: none;
            padding: 8px 13px;
            border-radius: 6px;
            background: #3b3b3b;
        }

        .admin-quick-nav a:hover {
            background: #555;
        }

        /* Auth card */
        .auth-card h2 {
            font-size: 30px;
            line-height: 1.3;
            margin-bottom: 12px;
        }

        .auth-card > .muted {
            font-size: 15px;
            line-height: 1.6;
            margin-top: 0;
            margin-bottom: 28px;
        }

        .auth-card label {
            font-size: 15px;
        }

        .auth-card input {
            font-size: 16px;
        }

        @media(max-width: 600px) {
            .brand {
                gap: 8px;
            }

            .brand-icon {
                width: 38px; /* CHANGED: Increased mobile icon width from 33px to 38px */
                height: 31px; /* Unchanged */
            }

            .brand-title {
                font-size: 17px;
            }

            .brand-tagline {
                font-size: 11px;
            }

            .admin-quick-nav {
                padding: 12px;
                gap: 8px;
            }

            .admin-quick-nav a {
                padding: 8px 10px;
            }
        }
    </style>
</head>

<body>

<div class="announcement" style="font-size: 16px;">
    A little joy for every desk · Free delivery on orders over ৳1,500
</div>

<header class="site-header">

    <a class="brand" href="<?php echo e(route('home')); ?>">

        <span class="brand-icon">
            <!-- New Header Logo: Open Book, Pencil and Sprout -->
            <svg
                viewBox="0 0 264 241"
                xmlns="http://www.w3.org/2000/svg"
                role="img"
                aria-label="Open book with a pencil and a sprout"
            >
                <g
                    fill="none"
                    stroke="#e8d4ae" 
                    stroke-width="5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <!-- Open book -->
                    <path d="M56 94 L44 97 L44 210
                             C76 197 105 197 131 211
                             C157 197 190 197 221 210
                             L221 118" />

                    <path d="M57 84
                             C82 77 108 82 131 102
                             L131 211
                             C108 191 83 184 57 190 Z" />

                    <path d="M131 102
                             C149 87 172 80 195 83" />

                    <path d="M207 129 L207 190
                             C179 184 153 191 131 211" />

                    <!-- Sprout -->
                    <path d="M131 102
                             C133 85 140 71 146 55" />

                    <path d="M146 57
                             C135 50 135 38 141 28
                             C153 33 157 45 146 57 Z" />

                    <path d="M143 74
                             C153 53 173 44 194 42
                             C189 62 172 74 143 74 Z" />

                    <!-- Pencil body and tip -->
                    <path d="M148 165
                             L155 143
                             L231 61
                             Q237 54 243 59
                             L249 65
                             Q254 70 248 76
                             L173 156 Z" />

                    <!-- Pencil tip -->
                    <path d="M155 143 L173 156" />

                    <!-- Pencil cap line -->
                    <path d="M220 73 L237 89" />
                </g>
            </svg>
        </span>

        <span class="brand-text">
            <span class="brand-title">Stationary Hub BD</span>
            <span class="brand-tagline">Make room for ideas.</span>
        </span>

    </a>

    <nav class="main-nav">
        <a href="<?php echo e(route('shop')); ?>" style="font-size: 16px;">Shop</a>
        <a href="<?php echo e(route('shop')); ?>#categories" style="font-size: 16px;">Categories</a>
        <a href="<?php echo e(route('shop')); ?>?sort=price_low" style="font-size: 16px;">Under ৳300</a>
    </nav>

    <div class="header-actions">

        <form class="search-form" action="<?php echo e(route('shop')); ?>">
            <input name="q" style="font-size: 16px;"
                   value="<?php echo e(request('q')); ?>"
                   placeholder="Search stationery…">

            <button aria-label="Search" style="font-size: 20px;">⌕</button>
        </form>

        <button class="icon-btn theme-toggle"
                type="button"
                aria-label="Toggle dark mode" style="font-size: 20px;">◐</button>

        <a class="icon-btn cart-link"
           href="<?php echo e(route('cart.index')); ?>"
           aria-label="Shopping cart">

            <svg class="cart-icon"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="9" cy="21" r="1"/>
                <circle cx="19" cy="21" r="1"/>

                <path d="M1 1h4l2.68 13.39a2 2 0 002 1.61h9.72a2 2 0 002-1.61L23 6H6"/>
            </svg>

            <sup><?php echo e(collect(session('cart', []))->sum('quantity')); ?></sup>

        </a>

        <?php if(auth()->guard()->check()): ?>

            <a class="account-link" href="<?php echo e(route('account')); ?>" style="font-size: 17px;">
                Hi, <?php echo e(Str::limit(auth()->user()->name, 10)); ?>

            </a>

            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button class="text-btn" style="font-size: 17px;">Log out</button>
            </form>

        <?php else: ?>

            <a class="account-link" href="<?php echo e(route('login')); ?>">
                Sign in
            </a>

        <?php endif; ?>

    </div>
</header>


<?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->role === 'admin'): ?>
        <nav class="admin-quick-nav">
            <span class="admin-nav-label">Store Control:</span>

            <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('admin.products')); ?>">Manage Products</a>
            <a href="<?php echo e(route('admin.orders')); ?>">Manage Orders</a>
        </nav>
    <?php endif; ?>
<?php endif; ?>

<?php if(session('success')): ?>
    <div class="flash success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="flash error"><?php echo e($errors->first()); ?></div>
<?php endif; ?>

<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>

<footer class="footer">

    <div>
        <a class="brand footer-brand" href="<?php echo e(route('home')); ?>">

            <span class="brand-icon">
                <!-- New Footer Logo: Open Book, Pencil and Sprout -->
                <svg
                    viewBox="0 0 264 241"
                    xmlns="http://www.w3.org/2000/svg"
                    role="img"
                    aria-label="Open book with a pencil and a sprout"
                >
                    <g
                        fill="none"
                        stroke="#e8d4ae"
                        stroke-width="5"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    >
                        <!-- Open book -->
                        <path d="M56 94 L44 97 L44 210
                                 C76 197 105 197 131 211
                                 C157 197 190 197 221 210
                                 L221 118" />

                        <path d="M57 84
                                 C82 77 108 82 131 102
                                 L131 211
                                 C108 191 83 184 57 190 Z" />

                        <path d="M131 102
                                 C149 87 172 80 195 83" />

                        <path d="M207 129 L207 190
                                 C179 184 153 191 131 211" />

                        <!-- Sprout -->
                        <path d="M131 102
                                 C133 85 140 71 146 55" />

                        <path d="M146 57
                                 C135 50 135 38 141 28
                                 C153 33 157 45 146 57 Z" />

                        <path d="M143 74
                                 C153 53 173 44 194 42
                                 C189 62 172 74 143 74 Z" />

                        <!-- Pencil body and tip -->
                        <path d="M148 165
                                 L155 143
                                 L231 61
                                 Q237 54 243 59
                                 L249 65
                                 Q254 70 248 76
                                 L173 156 Z" />

                        <!-- Pencil tip -->
                        <path d="M155 143 L173 156" />

                        <!-- Pencil cap line -->
                        <path d="M220 73 L237 89" />
                    </g>
                </svg>
            </span>

            <span class="brand-text">
                <span class="brand-title">Stationary Hub BD</span>
                <span class="brand-tagline">Make room for ideas.</span>
            </span>

        </a>

        <p>Thoughtful stationery for curious minds.</p>
    </div>

    <div>
        <b>Explore</b>
        <a href="<?php echo e(route('shop')); ?>">Shop all</a>
        <a href="<?php echo e(route('cart.index')); ?>">Your bag</a>
    </div>

    <div>
        <b>Help</b>
        <a href="<?php echo e(route('account')); ?>">My account</a>
        <span>Dhaka, Bangladesh</span>
    </div>

    <small class="copyright">
        © <?php echo e(date('Y')); ?> Stationary Hub BD. Made for everyday creativity.
    </small>

</footer>

</body>
</html><?php /**PATH C:\xampp\htdocs\Stationary_Hub_BD_Laravel_Source\stationary-hub-bd\resources\views/layouts/app.blade.php ENDPATH**/ ?>