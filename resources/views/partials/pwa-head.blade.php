@php
    $pwaIcon = \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png');
    $pwaBadge = \App\Support\PwaUrl::staticUrl('pwa/notify-badge.png');
    $pwaFavicon = \App\Support\PwaUrl::staticUrl('pwa/favicon-32.png');
    $ogTitle = 'شركة القمم العالية';
    $ogDescription = 'بوابة موظفي شركة القمم العالية للحضور والرواتب والطلبات والإشعارات';
    $ogImage = \App\Support\PwaUrl::staticUrl('pwa/icon-512.png').'?v=20261110';
    $ogUrl = url('/employee/login');
@endphp
<script>
(function () {
    try {
        var standalone = window.matchMedia('(display-mode: standalone)').matches
            || window.matchMedia('(display-mode: fullscreen)').matches
            || window.navigator.standalone === true;
        if (standalone && sessionStorage.getItem('hpSplashShown') !== '1') {
            document.documentElement.classList.add('hp-splash-on');
        }
    } catch (e) {}
})();
</script>
<style>
    html.hp-splash-on, html.hp-splash-on body { background: #0b1220 !important; }
    #hpSplash {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 40000;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 18px;
        background: #0b1220;
        transition: opacity .45s ease, visibility .45s ease;
    }
    html.hp-splash-on #hpSplash { display: flex; }
    #hpSplash.is-hide { opacity: 0; visibility: hidden; pointer-events: none; }
    .hp-logo-stage {
        width: 168px; height: 168px;
        position: relative;
        display: grid;
        place-items: center;
    }
    .hp-glow {
        position: absolute;
        width: 240px; height: 240px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(201, 168, 76, .28) 0%, rgba(201, 168, 76, .08) 42%, transparent 70%);
        animation: hpGlow 3.6s ease-in-out infinite;
    }
    .hp-orbit, .hp-seal {
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }
    .hp-orbit {
        inset: -6px;
        border: 1.5px solid transparent;
        border-top-color: #f3e6c0;
        border-right-color: rgba(201, 168, 76, .55);
        animation: hpOrbit 2.8s linear infinite;
        filter: drop-shadow(0 0 6px rgba(201, 168, 76, .55));
    }
    .hp-orbit-2 {
        inset: -18px;
        border-width: 1px;
        border-top-color: transparent;
        border-right-color: transparent;
        border-bottom-color: rgba(232, 213, 163, .85);
        border-left-color: rgba(201, 168, 76, .2);
        animation-duration: 4.6s;
        animation-direction: reverse;
        filter: none;
        opacity: .9;
    }
    .hp-seal {
        inset: 10px;
        border: 1px solid rgba(201, 168, 76, .45);
        box-shadow: inset 0 0 0 4px rgba(11, 18, 32, .35), 0 0 0 1px rgba(255, 255, 255, .04);
    }
    .hp-logo-stage img {
        width: 108px; height: 108px;
        object-fit: contain;
        border-radius: 26px;
        background: #0e1626;
        position: relative;
        z-index: 2;
        opacity: 0;
        animation: hpReveal 1.05s cubic-bezier(.16, 1, .3, 1) forwards, hpFloat 3.4s ease-in-out 1.05s infinite;
        box-shadow: 0 16px 36px rgba(0, 0, 0, .45), 0 0 0 3px rgba(11, 18, 32, 1), 0 0 0 4px rgba(201, 168, 76, .7);
    }
    .hp-splash-name {
        color: #f8fafc;
        font-weight: 700;
        font-size: 1.08rem;
        letter-spacing: .04em;
        opacity: 0;
        animation: hpNameIn .9s cubic-bezier(.16, 1, .3, 1) .28s forwards;
    }
    .hp-splash-line {
        width: 0;
        height: 1px;
        margin-top: -10px;
        background: linear-gradient(90deg, transparent, #e8d5a3, transparent);
        animation: hpLine 1s cubic-bezier(.16, 1, .3, 1) .45s forwards;
    }
    @keyframes hpOrbit { to { transform: rotate(360deg); } }
    @keyframes hpGlow {
        0%, 100% { opacity: .55; transform: scale(.96); }
        50% { opacity: 1; transform: scale(1.06); }
    }
    @keyframes hpReveal {
        from { opacity: 0; transform: scale(.86); filter: blur(3px); }
        to { opacity: 1; transform: scale(1); filter: blur(0); }
    }
    @keyframes hpFloat {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-5px); }
    }
    @keyframes hpNameIn {
        from { opacity: 0; transform: translateY(10px); letter-spacing: .16em; }
        to { opacity: 1; transform: translateY(0); letter-spacing: .04em; }
    }
    @keyframes hpLine { to { width: 132px; } }
    @media (prefers-reduced-motion: reduce) {
        .hp-glow, .hp-orbit, .hp-logo-stage img, .hp-splash-name, .hp-splash-line { animation: none !important; }
        .hp-logo-stage img, .hp-splash-name { opacity: 1; }
        .hp-splash-line { width: 132px; }
    }
</style>
<meta name="theme-color" content="#0b1220">
<meta name="description" content="{{ $ogDescription }}">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
<meta name="application-name" content="{{ $ogTitle }}">
<meta name="apple-mobile-web-app-title" content="{{ $ogTitle }}">
<meta property="og:type" content="website">
<meta property="og:locale" content="ar_AR">
<meta property="og:site_name" content="{{ $ogTitle }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDescription }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="512">
<meta property="og:image:height" content="512">
<meta property="og:image:alt" content="{{ $ogTitle }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDescription }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<link rel="image_src" href="{{ $ogImage }}">
<link rel="manifest" href="{{ route('pwa.manifest') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ $pwaFavicon }}">
<link rel="icon" type="image/png" sizes="96x96" href="{{ $pwaBadge }}">
<link rel="apple-touch-icon" href="{{ $pwaIcon }}">
@php
    $pwaLaunchScreens = [
        [440, 956, 3, '1320x2868'],
        [430, 932, 3, '1290x2796'],
        [428, 926, 3, '1284x2778'],
        [402, 874, 3, '1206x2622'],
        [393, 852, 3, '1179x2556'],
        [390, 844, 3, '1170x2532'],
        [375, 812, 3, '1125x2436'],
        [414, 896, 3, '1242x2688'],
        [414, 896, 2, '828x1792'],
        [414, 736, 3, '1242x2208'],
        [375, 667, 2, '750x1334'],
        [320, 568, 2, '640x1136'],
    ];
@endphp
@foreach ($pwaLaunchScreens as [$screenWidth, $screenHeight, $screenRatio, $screenFile])
<link rel="apple-touch-startup-image" media="screen and (device-width: {{ $screenWidth }}px) and (device-height: {{ $screenHeight }}px) and (-webkit-device-pixel-ratio: {{ $screenRatio }}) and (orientation: portrait)" href="{{ \App\Support\PwaUrl::staticUrl('pwa/splash/'.$screenFile.'.png') }}">
@endforeach
<link rel="preload" as="image" href="{{ $pwaIcon }}">
<script>
    window.__hpDeferredPrompt = window.__hpDeferredPrompt || null;
    window.addEventListener('beforeinstallprompt', function (event) {
        event.preventDefault();
        window.__hpDeferredPrompt = event;
        window.dispatchEvent(new Event('hp-install-ready'));
    });
</script>
