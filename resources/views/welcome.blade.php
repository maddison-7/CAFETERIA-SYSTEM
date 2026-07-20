<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Cafeteria MIS') }}</title>
        <link rel="preconnect" href="https://images.unsplash.com">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <script>
            (function () {
                var theme = localStorage.getItem('cafeteria-theme') || 'light';
                document.documentElement.setAttribute('data-bs-theme', theme);
            })();
        </script>
        <style>
            :root {
                --ink: #172026;
                --muted: #64748b;
                --mint: #0f766e;
                --tomato: #ef4444;
                --gold: #f59e0b;
            }
            body {
                min-height: 100vh;
                background: #fff8ed;
                color: var(--ink);
                font-family: Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            }
            .hero {
                min-height: 94vh;
                display: flex;
                align-items: center;
                background:
                    linear-gradient(90deg, rgba(23,32,38,.86), rgba(23,32,38,.5), rgba(23,32,38,.18)),
                    url('https://images.unsplash.com/photo-1414235077428-338989a2e8c0?auto=format&fit=crop&w=2200&q=80') center/cover;
                position: relative;
                overflow: hidden;
            }
            .hero:after {
                content: "";
                position: absolute;
                bottom: 0;
                left: 0;
                right: 0;
                height: 110px;
                background: linear-gradient(0deg, #fff8ed, transparent);
            }
            .feature-badge {
                background: rgba(255,255,255,.16);
                color: #fff;
                border-radius: 999px;
                padding: 0.5rem 1rem;
                border: 1px solid rgba(255,255,255,.28);
                backdrop-filter: blur(12px);
            }
            .btn-food {
                background: linear-gradient(135deg, var(--tomato), var(--gold));
                color: #fff;
                border: 0;
                border-radius: .8rem;
                font-weight: 800;
            }
            .btn-food:hover {
                color: #fff;
                filter: brightness(.96);
            }
            .glass-strip {
                background: rgba(255,255,255,.88);
                border: 1px solid rgba(255,255,255,.7);
                border-radius: .8rem;
                box-shadow: 0 24px 70px rgba(23,32,38,.16);
                backdrop-filter: blur(16px);
            }
            .food-tile {
                border-radius: .8rem;
                min-height: 190px;
                background-size: cover;
                background-position: center;
                position: relative;
                overflow: hidden;
            }
            .food-tile:after {
                content: "";
                position: absolute;
                inset: 0;
                background: linear-gradient(180deg, transparent, rgba(23,32,38,.72));
            }
            .food-tile span {
                position: absolute;
                left: 1rem;
                bottom: 1rem;
                z-index: 1;
                color: #fff;
                font-weight: 800;
            }
            .nav-pill {
                color: #fff;
                text-decoration: none;
                font-weight: 700;
            }
            #particles-bg {
                position: absolute;
                inset: 0;
                width: 100%;
                height: 100%;
                pointer-events: none;
            }
            #hero-3d {
                position: absolute;
                top: 1.5rem;
                right: 1.5rem;
                width: 160px;
                height: 160px;
                pointer-events: none;
            }
            @media (max-width: 991.98px) {
                #hero-3d {
                    display: none;
                }
            }
            [data-bs-theme="dark"] body {
                background: #0b1114;
                color: #e5e7eb;
            }
            [data-bs-theme="dark"] .glass-strip {
                background: rgba(23,32,38,0.88);
                border-color: rgba(255,255,255,0.1);
                color: #e5e7eb;
            }
            [data-bs-theme="dark"] .glass-strip .text-muted {
                color: rgba(229,231,235,0.65) !important;
            }
            [data-bs-theme="dark"] .hero:after {
                background: linear-gradient(0deg, #0b1114, transparent);
            }
            [data-reveal] {
                opacity: 0;
                transform: translateY(18px);
                transition: opacity .6s ease, transform .6s ease;
            }
            [data-reveal].is-visible {
                opacity: 1;
                transform: none;
            }
            @media (prefers-reduced-motion: reduce) {
                [data-reveal] {
                    opacity: 1;
                    transform: none;
                    transition: none;
                }
            }
        </style>
    </head>
    <body>
        <section class="hero">
            <canvas id="particles-bg"></canvas>
            <canvas id="hero-3d"></canvas>
            <div class="container py-5 position-relative z-1">
                <div class="d-flex justify-content-between align-items-center mb-5">
                    <a href="/" class="nav-pill d-flex align-items-center gap-2">
                        <i class="bi bi-cup-hot-fill fs-3 text-warning"></i>
                        Cafeteria MIS
                    </a>
                    <div class="d-flex gap-3 align-items-center">
                        <button type="button" id="themeToggle" class="btn btn-outline-light btn-sm rounded-circle" style="width:34px;height:34px;" title="Toggle dark mode">
                            <i class="bi bi-moon-stars"></i>
                        </button>
                        @if (Route::has('login'))
                            @auth
                                <a href="{{ route('dashboard') }}" class="nav-pill">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="nav-pill">Log in</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="nav-pill">Register</a>
                                @endif
                            @endauth
                        @endif
                    </div>
                </div>

                <div class="row align-items-end gy-5">
                    <div class="col-lg-7 text-white">
                        <span class="feature-badge mb-3 d-inline-block">Fresh cafeteria control</span>
                        <h1 class="display-3 fw-black mb-4" style="font-weight:900;">Cafeteria MIS</h1>
                        <p class="lead mb-4 text-white-75">Manage meals, stock, orders, and sales in a dashboard that feels as fresh as the food you serve.</p>
                        <div class="d-flex flex-column flex-sm-row gap-3">
                            <a href="{{ route('dashboard') }}" class="btn btn-food btn-lg shadow">
                                <i class="bi bi-speedometer2 me-2"></i> Open Dashboard
                            </a>
                            <a href="{{ route('foods.index') }}" class="btn btn-outline-light btn-lg rounded-3">
                                <i class="bi bi-cup-hot me-2"></i> View Food Items
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="glass-strip p-4">
                            <div class="row g-3">
                                <div class="col-6">
                                    <div class="food-tile" style="background-image:url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=700&q=80')">
                                        <span>Menu</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="food-tile" style="background-image:url('https://images.unsplash.com/photo-1512621776951-a57141f2eefd?auto=format&fit=crop&w=700&q=80')">
                                        <span>Stock</span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex justify-content-between align-items-center p-3 rounded-3" style="background:#172026;color:#fff;">
                                        <div>
                                            <strong>Fast service view</strong>
                                            <p class="mb-0 text-white-50 small">Orders, inventory, and sales stay connected.</p>
                                        </div>
                                        <i class="bi bi-graph-up-arrow fs-2 text-warning"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="container pb-5" style="margin-top:-54px;position:relative;z-index:2;">
            <div class="glass-strip p-4" data-reveal>
                <div class="row g-4 text-center">
                    <div class="col-md-4">
                        <i class="bi bi-basket2-fill fs-2 text-success"></i>
                        <h5 class="mt-2 mb-1">Food Items</h5>
                        <p class="text-muted mb-0">Build a clean menu catalog.</p>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-cart-check-fill fs-2 text-danger"></i>
                        <h5 class="mt-2 mb-1">Orders</h5>
                        <p class="text-muted mb-0">Track daily order activity.</p>
                    </div>
                    <div class="col-md-4">
                        <i class="bi bi-bar-chart-fill fs-2 text-warning"></i>
                        <h5 class="mt-2 mb-1">Reports</h5>
                        <p class="text-muted mb-0">Review sales performance.</p>
                    </div>
                </div>
            </div>
        </section>

        <script type="module">
            import { initHero3D } from '/js/hero-3d.js';

            const hero3dCanvas = document.getElementById('hero-3d');
            if (hero3dCanvas) initHero3D(hero3dCanvas);

            const particlesCanvas = document.getElementById('particles-bg');
            if (particlesCanvas) {
                import('/js/particles-canvas.js').then(({ initParticles }) => initParticles(particlesCanvas));
            }

            const revealTargets = document.querySelectorAll('[data-reveal]');
            if (revealTargets.length && typeof IntersectionObserver !== 'undefined') {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach((entry) => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            observer.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.15 });
                revealTargets.forEach((el) => observer.observe(el));
            }

            const themeToggle = document.getElementById('themeToggle');
            if (themeToggle) {
                const icon = themeToggle.querySelector('i');
                const applyIcon = (theme) => {
                    icon.className = theme === 'dark' ? 'bi bi-sun' : 'bi bi-moon-stars';
                };
                applyIcon(document.documentElement.getAttribute('data-bs-theme') || 'light');

                themeToggle.addEventListener('click', function () {
                    const next = document.documentElement.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
                    document.documentElement.setAttribute('data-bs-theme', next);
                    localStorage.setItem('cafeteria-theme', next);
                    applyIcon(next);
                });
            }
        </script>
    </body>
</html>
