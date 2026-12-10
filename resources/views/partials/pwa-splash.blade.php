<div id="hpSplash">
    <div class="hp-logo-stage">
        <span class="hp-glow"></span>
        <span class="hp-orbit"></span>
        <span class="hp-orbit hp-orbit-2"></span>
        <span class="hp-seal"></span>
        <img src="{{ \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png') }}" alt="شركة القمم العالية" width="108" height="108">
    </div>
    <div class="hp-splash-name">شركة القمم العالية</div>
    <div class="hp-splash-line"></div>
</div>
<script>
(function () {
    var el = document.getElementById('hpSplash');
    if (!el || !document.documentElement.classList.contains('hp-splash-on')) {
        if (el) el.remove();
        return;
    }
    try { sessionStorage.setItem('hpSplashShown', '1'); } catch (e) {}
    setTimeout(function () {
        el.classList.add('is-hide');
        document.documentElement.classList.remove('hp-splash-on');
        setTimeout(function () { el.remove(); }, 500);
    }, 2600);
})();
</script>
