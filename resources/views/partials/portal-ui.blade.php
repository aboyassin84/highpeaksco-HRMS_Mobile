<style>
    body {
        font-family: Tahoma, 'Segoe UI', sans-serif;
        background: #eef1f6 !important;
        padding-top: env(safe-area-inset-top);
        padding-bottom: calc(72px + env(safe-area-inset-bottom));
    }
    .hp-page {
        width: min(980px, calc(100% - 20px));
        margin: 0 auto;
        padding: 8px 0 24px;
    }
    .hp-hero {
        background:
            radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
            linear-gradient(135deg, #0b1220 0%, #1e293b 58%, #0f172a 100%);
        color: #fff;
        border-radius: 28px;
        padding: 20px 18px;
        margin-bottom: 14px;
        box-shadow: 0 18px 40px rgba(11, 18, 32, .28);
        text-align: center;
    }
    .hp-kicker {
        margin: 0 0 4px;
        color: #c9a84c;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .8px;
    }
    .hp-hero h1 { margin: 0; font-size: 1.35rem; font-weight: 800; }
    .hp-hero p { margin: 6px 0 0; color: rgba(255,255,255,.78); font-size: .85rem; line-height: 1.6; }
    .hp-card {
        background: #fff;
        border-radius: 24px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, .1);
        border: 1px solid rgba(15, 23, 42, .05);
    }
    .hp-chip {
        background: rgba(255,255,255,.12);
        border: 1px solid rgba(201,168,76,.28);
        border-radius: 14px;
        padding: 8px 12px;
        display: inline-block;
    }
    .hp-chip b { display: block; color: #e8c872; font-size: 1.15rem; }
    .hp-chip span { font-size: .7rem; color: rgba(255,255,255,.8); }
    @media (min-width: 768px) {
        .hp-hero { padding: 26px 28px; }
        .hp-hero h1 { font-size: 1.7rem; }
    }
</style>
