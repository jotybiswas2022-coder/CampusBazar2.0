<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Account') — Campus Bazar</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        .cb-al-page {
            --teal: #0F766E;
            --teal-dark: #0B504B;
            --amber: #F59E0B;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: #0F172A;
            background:
                radial-gradient(820px 360px at 8% 0%, rgba(204, 251, 241, 0.75), transparent 65%),
                radial-gradient(720px 320px at 95% 100%, rgba(254, 243, 199, 0.65), transparent 65%),
                #F8FAFC;
            position: relative;
            overflow: hidden;
        }

        .cb-al-shell {
            width: 100%;
            max-width: 1060px;
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1.02fr);
            background: #fff;
            border: 1px solid #E2E8F0;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: 0 30px 70px rgba(15, 23, 42, 0.14);
            position: relative;
            z-index: 1;
        }

        /* ---------- Brand panel ---------- */
        .cb-al-brand {
            position: relative;
            overflow: hidden;
            padding: 2.4rem 2.2rem;
            display: flex;
            flex-direction: column;
            color: #fff;
            background:
                radial-gradient(460px 240px at 92% 4%, rgba(245, 158, 11, 0.32), transparent 62%),
                linear-gradient(150deg, #0F766E 0%, #0B504B 55%, #072A27 100%);
        }
        .cb-al-brand-grid {
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.055) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.055) 1px, transparent 1px);
            background-size: 46px 46px;
            -webkit-mask-image: radial-gradient(circle at 22% 18%, #000, transparent 78%);
            mask-image: radial-gradient(circle at 22% 18%, #000, transparent 78%);
            pointer-events: none;
        }
        .cb-al-brand-glow {
            position: absolute;
            width: 320px;
            height: 320px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(94, 234, 212, 0.35), rgba(94, 234, 212, 0) 70%);
            bottom: -180px;
            left: -80px;
            pointer-events: none;
        }
        .cb-al-brand > :not(.cb-al-brand-grid):not(.cb-al-brand-glow) { position: relative; z-index: 1; }

        .cb-al-logo {
            display: inline-flex;
            align-items: center;
            gap: 0.65rem;
            text-decoration: none;
            color: #fff;
            margin-bottom: 2rem;
            width: fit-content;
        }
        .cb-al-logo-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(145deg, #FBBF24, #F59E0B);
            color: #0B1220;
            font-size: 1.35rem;
            box-shadow: 0 10px 22px rgba(245, 158, 11, 0.35);
            flex-shrink: 0;
        }
        .cb-al-logo-text { display: flex; flex-direction: column; line-height: 1.1; }
        .cb-al-logo-name {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.22rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #fff;
        }
        .cb-al-logo-sub {
            font-size: 0.56rem;
            font-weight: 700;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: #FDE68A;
            margin-top: 0.2rem;
        }

        .cb-al-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.38rem;
            width: fit-content;
            font-size: 0.64rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: #FDE68A;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 999px;
            padding: 0.32rem 0.72rem;
            margin-bottom: 0.9rem;
        }
        .cb-al-kicker i { color: #FBBF24; font-size: 0.7rem; }

        .cb-al-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: clamp(1.7rem, 2.6vw, 2.25rem);
            font-weight: 800;
            line-height: 1.14;
            letter-spacing: -0.03em;
            margin-bottom: 0.75rem;
        }
        .cb-al-title span { color: #FBBF24; }
        .cb-al-lead {
            font-size: 0.88rem;
            line-height: 1.7;
            color: rgba(255, 255, 255, 0.78);
            margin-bottom: 1.5rem;
            max-width: 36ch;
        }

        .cb-al-features { display: flex; flex-direction: column; gap: 0.65rem; margin-bottom: 1.8rem; }
        .cb-al-feature {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.82rem;
            font-weight: 500;
            color: #D1FAE5;
        }
        .cb-al-feature-ico {
            width: 32px;
            height: 32px;
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.16);
            color: #5EEAD4;
            font-size: 0.86rem;
        }

        .cb-al-brand-foot {
            margin-top: auto;
            padding-top: 1.2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
        }
        .cb-al-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.78rem;
            font-weight: 700;
            color: #A7F3D0;
            text-decoration: none;
            transition: color 0.2s ease, gap 0.2s ease;
        }
        .cb-al-home-link:hover { color: #fff; gap: 0.55rem; }

        /* ---------- Card side ---------- */
        .cb-al-side {
            padding: 2.4rem 2.4rem 2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }
        .cb-al-card { width: 100%; max-width: 380px; margin: 0 auto; }

        .cb-al-card-head { margin-bottom: 1.35rem; }
        .cb-al-card-ico {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: linear-gradient(140deg, #F0FDFA, #CCFBF1);
            border: 1px solid #99F6E4;
            color: var(--teal);
            font-size: 1.2rem;
            margin-bottom: 0.8rem;
        }
        .cb-al-card-title {
            font-family: 'Plus Jakarta Sans', 'Inter', sans-serif;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: #0B1220;
            line-height: 1.2;
            margin-bottom: 0.35rem;
        }
        .cb-al-card-sub { font-size: 0.84rem; color: #64748B; line-height: 1.55; }

        .cb-al-alert {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.78rem;
            line-height: 1.5;
            font-weight: 600;
            color: #B91C1C;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 12px;
            padding: 0.65rem 0.8rem;
            margin-bottom: 1rem;
        }
        .cb-al-alert i { margin-top: 2px; flex-shrink: 0; }
        .cb-al-alert.is-success {
            color: #15803D;
            background: #ECFDF5;
            border-color: #BBF7D0;
        }
        .cb-al-alert.is-success i { color: #16A34A; }

        .cb-al-field { margin-bottom: 1rem; }
        .cb-al-label {
            display: block;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.02em;
            color: #334155;
            margin-bottom: 0.4rem;
        }
        .cb-al-input-wrap { position: relative; }
        .cb-al-input-ico {
            position: absolute;
            left: 0.85rem;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.9rem;
            color: var(--teal);
            pointer-events: none;
            z-index: 1;
        }
        .cb-al-input {
            width: 100%;
            height: 48px;
            padding: 0 2.6rem 0 2.35rem;
            border: 1.5px solid #E2E8F0;
            border-radius: 13px;
            background: #F8FAFC;
            font-family: inherit;
            font-size: 0.92rem;
            color: #0F172A;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease, background 0.16s ease;
        }
        .cb-al-input.is-no-icon { padding-left: 0.95rem; }
        .cb-al-input::placeholder { color: #94A3B8; }
        .cb-al-input:focus {
            background: #fff;
            border-color: #14B8A6;
            box-shadow: 0 0 0 4px rgba(20, 184, 166, 0.13);
        }
        .cb-al-input.is-error { border-color: #EF4444; background: #FFF7F7; }
        .cb-al-pw-toggle {
            position: absolute;
            right: 0.45rem;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border: 0;
            border-radius: 10px;
            background: transparent;
            color: #64748B;
            font-size: 0.98rem;
            display: grid;
            place-items: center;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .cb-al-pw-toggle:hover { background: #F1F5F9; color: var(--teal); }
        .cb-al-error {
            display: flex;
            align-items: center;
            gap: 0.28rem;
            font-size: 0.74rem;
            font-weight: 600;
            color: #DC2626;
            margin-top: 0.38rem;
        }
        .cb-al-hint {
            display: flex;
            align-items: center;
            gap: 0.3rem;
            font-size: 0.72rem;
            color: #64748B;
            margin-top: 0.4rem;
        }
        .cb-al-hint i { color: #94A3B8; }

        .cb-al-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.6rem;
            flex-wrap: wrap;
            margin: 0.15rem 0 1.15rem;
        }
        .cb-al-check {
            display: inline-flex;
            align-items: center;
            gap: 0.48rem;
            font-size: 0.8rem;
            font-weight: 600;
            color: #475569;
            cursor: pointer;
            user-select: none;
        }
        .cb-al-check input { position: absolute; opacity: 0; width: 0; height: 0; }
        .cb-al-check-mark {
            width: 18px;
            height: 18px;
            border-radius: 6px;
            border: 1.5px solid #CBD5E1;
            background: #fff;
            display: grid;
            place-items: center;
            transition: all 0.15s ease;
            flex-shrink: 0;
        }
        .cb-al-check-mark i { font-size: 0.68rem; color: #fff; opacity: 0; transform: scale(0.5); transition: all 0.15s ease; }
        .cb-al-check input:checked + .cb-al-check-mark { background: var(--teal); border-color: var(--teal); }
        .cb-al-check input:checked + .cb-al-check-mark i { opacity: 1; transform: scale(1); }
        .cb-al-check input:focus-visible + .cb-al-check-mark { box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.25); }
        .cb-al-forgot {
            font-size: 0.78rem;
            font-weight: 700;
            color: var(--teal);
            text-decoration: none;
        }
        .cb-al-forgot:hover { color: #0D5F5A; text-decoration: underline; }

        .cb-al-submit {
            width: 100%;
            min-height: 48px;
            border: 0;
            border-radius: 14px;
            padding: 0 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            background: linear-gradient(135deg, #0F766E, #0D5F5A);
            color: #fff;
            font-family: inherit;
            font-size: 0.9rem;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 12px 24px rgba(15, 118, 110, 0.27);
            transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
            margin-top: 0.25rem;
        }
        .cb-al-submit:hover:not(:disabled) {
            transform: translateY(-2px);
            filter: brightness(1.06);
            box-shadow: 0 16px 30px rgba(15, 118, 110, 0.33);
        }
        .cb-al-submit:active:not(:disabled) { transform: translateY(0); }
        .cb-al-submit:disabled { opacity: 0.68; cursor: not-allowed; box-shadow: none; }
        .cb-al-submit-arrow { margin-left: auto; font-size: 0.8rem; transition: transform 0.18s ease; }
        .cb-al-submit:hover:not(:disabled) .cb-al-submit-arrow { transform: translateX(3px); }
        .cb-al-spinner {
            width: 16px; height: 16px;
            border: 2.5px solid rgba(255, 255, 255, 0.35);
            border-top-color: #fff;
            border-radius: 50%;
            animation: cb-al-spin 0.7s linear infinite;
        }
        @keyframes cb-al-spin { to { transform: rotate(360deg); } }

        .cb-al-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.2rem 0 0.9rem;
            font-size: 0.72rem;
            font-weight: 600;
            color: #94A3B8;
        }
        .cb-al-divider::before,
        .cb-al-divider::after { content: ''; flex: 1; height: 1px; background: #E2E8F0; }

        .cb-al-register {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            width: 100%;
            min-height: 46px;
            padding: 0 0.9rem;
            border-radius: 13px;
            border: 1.5px solid #FDE68A;
            background: #FFFBEB;
            color: #92400E;
            font-size: 0.82rem;
            font-weight: 800;
            text-decoration: none;
            transition: transform 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .cb-al-register i { font-size: 0.82rem; }
        .cb-al-register:hover {
            background: #FEF3C7;
            color: #78350F;
            transform: translateY(-2px);
            box-shadow: 0 10px 22px rgba(245, 158, 11, 0.2);
        }

        .cb-al-back-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            width: 100%;
            margin-top: 1rem;
            font-size: 0.8rem;
            font-weight: 700;
            color: var(--teal);
            text-decoration: none;
            transition: gap 0.18s ease, color 0.18s ease;
        }
        .cb-al-back-link:hover { color: #0D5F5A; gap: 0.55rem; }

        .cb-al-secure {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.38rem;
            margin-top: 1.1rem;
            font-size: 0.7rem;
            font-weight: 500;
            color: #94A3B8;
        }
        .cb-al-secure i { color: var(--teal); font-size: 0.75rem; }

        .cb-al-back-mobile { display: none; }

        /* ---------- Responsive ---------- */
        @media (max-width: 991.98px) {
            .cb-al-page { padding: 1.25rem 1rem; align-items: flex-start; }
            .cb-al-shell {
                grid-template-columns: minmax(0, 1fr);
                max-width: 520px;
                border-radius: 24px;
            }
            .cb-al-brand { padding: 1.5rem 1.4rem 1.4rem; }
            .cb-al-logo { margin-bottom: 1.15rem; }
            .cb-al-logo-icon { width: 40px; height: 40px; font-size: 1.15rem; border-radius: 12px; }
            .cb-al-logo-name { font-size: 1.08rem; }
            .cb-al-title { font-size: 1.5rem; margin-bottom: 0.5rem; }
            .cb-al-lead { font-size: 0.82rem; margin-bottom: 0; max-width: none; }
            .cb-al-features { display: none; }
            .cb-al-brand-foot { display: none; }
            .cb-al-side { padding: 1.6rem 1.4rem 1.5rem; }
            .cb-al-card { max-width: 100%; }
            .cb-al-back-mobile {
                display: flex;
                justify-content: center;
                margin-top: 1rem;
            }
            .cb-al-back-mobile a {
                display: inline-flex;
                align-items: center;
                gap: 0.35rem;
                font-size: 0.78rem;
                font-weight: 700;
                color: var(--teal);
                text-decoration: none;
            }
        }
        @media (max-width: 575.98px) {
            .cb-al-page { padding: 0.9rem 0.85rem 1.4rem; }
            .cb-al-shell { border-radius: 20px; }
            .cb-al-brand { padding: 1.25rem 1.1rem 1.15rem; }
            .cb-al-kicker { margin-bottom: 0.65rem; padding: 0.26rem 0.6rem; font-size: 0.58rem; }
            .cb-al-logo { margin-bottom: 0.95rem; }
            .cb-al-title { font-size: 1.38rem; }
            .cb-al-lead { font-size: 0.78rem; line-height: 1.6; }
            .cb-al-side { padding: 1.25rem 1.05rem 1.25rem; }
            .cb-al-card-ico { width: 40px; height: 40px; font-size: 1.05rem; border-radius: 12px; margin-bottom: 0.65rem; }
            .cb-al-card-title { font-size: 1.32rem; }
            .cb-al-card-sub { font-size: 0.79rem; }
            .cb-al-input { height: 46px; font-size: 16px; padding: 0 2.5rem 0 2.2rem; border-radius: 12px; }
            .cb-al-input-ico { left: 0.75rem; font-size: 0.85rem; }
            .cb-al-field { margin-bottom: 0.85rem; }
            .cb-al-submit { min-height: 46px; font-size: 0.86rem; border-radius: 13px; }
            .cb-al-register { min-height: 44px; font-size: 0.79rem; }
            .cb-al-options { margin-bottom: 1rem; }
            .cb-al-forgot { font-size: 0.76rem; }
            .cb-al-check { font-size: 0.78rem; }
        }
    </style>
</head>
<body>

<div class="cb-al-page">
    <div class="cb-al-shell">

        {{-- Brand panel --}}
        <aside class="cb-al-brand">
            <span class="cb-al-brand-grid"></span>
            <span class="cb-al-brand-glow"></span>

            <a href="{{ url('/') }}" class="cb-al-logo">
                <span class="cb-al-logo-icon"><i class="bi bi-mortarboard-fill"></i></span>
                <span class="cb-al-logo-text">
                    <span class="cb-al-logo-name">Campus Bazar</span>
                    <span class="cb-al-logo-sub">Student Marketplace</span>
                </span>
            </a>

            <span class="cb-al-kicker"><i class="bi @yield('kicker-icon', 'bi-bag-heart')"></i> @yield('kicker', 'Campus Bazar')</span>
            <h1 class="cb-al-title">{!! $__env->yieldContent('heading', 'Buy, sell &amp; deliver on <span>campus.</span>') !!}</h1>
            <p class="cb-al-lead">{!! $__env->yieldContent('lead', 'Buy and sell books, notes and stationery with students on your campus.') !!}</p>

            <div class="cb-al-features">
                <div class="cb-al-feature">
                    <span class="cb-al-feature-ico"><i class="bi bi-shop"></i></span>
                    <span>Buy and sell books, notes and stationery</span>
                </div>
                <div class="cb-al-feature">
                    <span class="cb-al-feature-ico"><i class="bi bi-chat-dots"></i></span>
                    <span>Chat directly with the buyer or seller</span>
                </div>
                <div class="cb-al-feature">
                    <span class="cb-al-feature-ico"><i class="bi bi-cash-coin"></i></span>
                    <span>Cash on delivery, paid when you receive it</span>
                </div>
                <div class="cb-al-feature">
                    <span class="cb-al-feature-ico"><i class="bi bi-patch-check"></i></span>
                    <span>Admin reviewed listings for a safer campus</span>
                </div>
            </div>

            <div class="cb-al-brand-foot">
                <a href="{{ url('/') }}" class="cb-al-home-link">
                    <i class="bi bi-arrow-left"></i> Back to home
                </a>
            </div>
        </aside>

        {{-- Content card --}}
        <main class="cb-al-side">
            <div class="cb-al-card">
                @yield('card')
            </div>

            <div class="cb-al-back-mobile">
                <a href="{{ url('/') }}"><i class="bi bi-arrow-left"></i> Back to home</a>
            </div>
        </main>

    </div>
</div>

<script>
    (function () {
        // Show / hide password buttons
        document.querySelectorAll('.cb-al-pw-toggle').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var input = document.getElementById(btn.dataset.target);
                if (!input) return;
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.querySelector('i').className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });

        // Loading state on submit
        document.querySelectorAll('form[data-cb-loading]').forEach(function (form) {
            form.addEventListener('submit', function () {
                var btn = form.querySelector('button[type="submit"]');
                if (!btn || btn.disabled) return;
                btn.disabled = true;
                var text = btn.querySelector('.cb-al-submit-text');
                if (text) text.textContent = btn.dataset.loading || 'Please wait...';
                var icon = btn.querySelector('i, .cb-al-spinner');
                if (icon) {
                    var spin = document.createElement('span');
                    spin.className = 'cb-al-spinner';
                    icon.replaceWith(spin);
                }
            });
        });
    })();
</script>
</body>
</html>
