<link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
<style>
    :root {
        --hp-bg: #eef1f6;
        --hp-ink: #0f172a;
        --hp-muted: #64748b;
        --hp-gold: #c9a84c;
        --hp-gold-2: #e8c872;
        --hp-nav: #0f172a;
        --hp-card: #fff;
        --hp-radius: 22px;
        --hp-page: 520px;
        --hp-nav-h: 64px;
    }
    *, *::before, *::after { -webkit-tap-highlight-color: transparent; }
    html {
        height: 100%;
        -webkit-text-size-adjust: 100%;
        text-size-adjust: 100%;
    }
    body {
        font-family: 'Tajawal', Tahoma, 'Segoe UI', sans-serif;
        background: var(--hp-bg) !important;
        color: var(--hp-ink);
        margin: 0;
        min-height: 100svh;
        min-height: 100dvh;
        padding-top: env(safe-area-inset-top);
        padding-bottom: calc(var(--hp-nav-h) + env(safe-area-inset-bottom));
        overscroll-behavior-y: contain;
        overflow-x: hidden;
    }
    button, a, .nav-item { touch-action: manipulation; }
    input, select, textarea {
        font-size: 16px !important;
        font-family: inherit;
        max-width: 100%;
    }
    img, svg { max-width: 100%; }
    .portal-wrap {
        width: min(var(--hp-page), 100%);
        margin: 0 auto;
        min-height: 0;
    }
    .hp-page, .pay-page, .req-page, .maint-page, .profile-container {
        width: min(var(--hp-page), 100%) !important;
        margin: 0 auto;
        padding: 10px 14px 8px !important;
        box-sizing: border-box;
    }
    .hp-hero, .pay-top, .req-hero {
        background:
            radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
            linear-gradient(135deg, #0b1220 0%, #1e293b 58%, #0f172a 100%);
        color: #fff;
        border-radius: var(--hp-radius);
        padding: 14px 14px 16px !important;
        margin-bottom: 12px;
        box-shadow: 0 12px 28px rgba(11, 18, 32, .22);
        text-align: right;
    }
    .hp-kicker, .pay-kicker {
        margin: 0 0 2px;
        color: var(--hp-gold);
        font-size: .68rem;
        font-weight: 800;
        letter-spacing: .4px;
    }
    .hp-hero h1, .pay-top h1, .req-hero h1 {
        margin: 0;
        font-size: 1.18rem !important;
        font-weight: 800;
        line-height: 1.3;
    }
    .hp-hero p, .pay-sub, .req-hero p {
        margin: 4px 0 0;
        color: rgba(255,255,255,.78);
        font-size: .8rem !important;
        line-height: 1.45;
    }
    .hp-card {
        background: var(--hp-card);
        border-radius: var(--hp-radius);
        box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
        border: 1px solid rgba(15, 23, 42, .05);
    }
    .hp-chip {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(201,168,76,.28);
        border-radius: 14px;
        padding: 6px 10px;
        display: inline-block;
    }
    .hp-chip b { display: block; color: var(--hp-gold-2); font-size: 1.05rem; }
    .hp-chip span { font-size: .68rem; color: rgba(255,255,255,.8); }
    .req-hero { text-align: center; }
    .req-hero .hero-icon {
        width: 44px !important;
        height: 44px !important;
        margin: 0 auto 8px !important;
        border-radius: 14px !important;
        font-size: 18px !important;
    }
</style>
