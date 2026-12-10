
  @extends('layouts.app')
@section('title', 'صدقة جارية')


@section('content')

    <style>
        * { 
            margin: 0; 
            padding: 0; 
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }
        
        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #0a0f1e 0%, #0a1a1a 100%);
            color: #e8e8e8;
            min-height: 100vh;
            padding-bottom: 80px;
        }
        
        /* ========== الهيدر ========== */
        .cosmic-header {
            background: linear-gradient(135deg, rgba(15,25,35,0.98), rgba(8,18,28,0.98));
            border-bottom: 1px solid rgba(255,215,0,0.2);
            padding: 20px 16px;
            text-align: center;
            backdrop-filter: blur(20px);
        }
        
        .spiritual-name {
            font-size: 1.8rem;
            font-weight: 800;
            background: linear-gradient(135deg, #ffd700, #ffaa00);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
        }
        
        .cosmic-header p {
            font-size: 0.8rem;
            margin-top: 5px;
            opacity: 0.7;
        }
        
        .main-stats {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin-top: 16px;
            flex-wrap: wrap;
        }
        
        .stat-card {
            background: rgba(255,255,255,0.08);
            backdrop-filter: blur(10px);
            border-radius: 28px;
            padding: 10px 20px;
            border: 1px solid rgba(255,215,0,0.15);
            text-align: center;
            flex: 1;
            min-width: 100px;
        }
        
        .stat-card div:first-child {
            font-size: 0.7rem;
            opacity: 0.7;
        }
        
        .stat-value { 
            font-size: 1.5rem; 
            font-weight: bold; 
            color: #ffd700; 
        }
        
        /* ========== شريط الإحصائيات الجديد ========== */
        .stats-bar {
            display: flex;
            justify-content: center;
            gap: 12px;
            margin: 10px 16px;
            flex-wrap: wrap;
        }
        
        .stat-card-mini {
            background: rgba(0,0,0,0.5);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 8px 16px;
            text-align: center;
            border: 1px solid rgba(255,215,0,0.2);
            flex: 1;
            min-width: 90px;
        }
        
        .stat-card-mini i {
            color: #ffd700;
            font-size: 1.2rem;
            display: block;
            margin-bottom: 4px;
        }
        
        .stat-card-mini span {
            font-size: 1.3rem;
            font-weight: bold;
            color: #ffd700;
            display: block;
        }
        
        .stat-card-mini small {
            font-size: 0.6rem;
            opacity: 0.7;
        }
        
        .progress-container { 
            max-width: 400px; 
            margin: 12px auto 0; 
        }
        
        .progress-bar-bg { 
            background: rgba(255,255,255,0.1); 
            border-radius: 20px; 
            overflow: hidden; 
            height: 6px;
        }
        
        .progress-fill { 
            height: 6px; 
            background: linear-gradient(90deg, #ffd700, #ffaa00); 
            width: 0%; 
            transition: width 0.5s ease; 
            border-radius: 20px;
        }
        
        /* ========== ميزان النقاط ========== */
        .deeds-counter {
            background: linear-gradient(135deg, rgba(13,42,42,0.9), rgba(10,26,42,0.9));
            border-radius: 40px;
            padding: 24px;
            margin: 16px;
            text-align: center;
            border: 1px solid rgba(255,215,0,0.2);
            backdrop-filter: blur(10px);
        }
        
        .deeds-counter h2 {
            font-size: 1.3rem;
            margin-bottom: 4px;
        }
        
        .deeds-counter p {
            font-size: 0.7rem;
            opacity: 0.7;
        }
        
        .counter-ring {
            position: relative;
            width: 160px;
            height: 160px;
            margin: 0 auto 16px;
        }
        
        .counter-ring svg {
            width: 100%;
            height: 100%;
            transform: rotate(-90deg);
        }
        
        .counter-ring circle {
            fill: none;
            stroke-width: 6;
            stroke-linecap: round;
        }
        
        .counter-ring circle.bg {
            stroke: rgba(255,255,255,0.1);
        }
        
        .counter-ring circle.progress {
            stroke: url(#goldGradient);
            stroke-dasharray: 471.24;
            stroke-dashoffset: 471.24;
            transition: stroke-dashoffset 0.5s ease;
        }
        
        .counter-number {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
        }
        
        .counter-number .big {
            font-size: 2rem;
            font-weight: bold;
            color: #ffd700;
        }
        
        .counter-number .small {
            font-size: 0.7rem;
            opacity: 0.6;
        }
        
        .next-milestone {
            margin-top: 12px;
            padding: 6px 16px;
            background: rgba(255,215,0,0.1);
            border-radius: 30px;
            display: inline-block;
            font-size: 0.7rem;
        }
        
        .rank-badge {
            background: linear-gradient(135deg, #ffd700, #ffaa00);
            border-radius: 40px;
            padding: 6px 20px;
            color: #0a0a0a;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 12px;
            font-size: 0.8rem;
        }
        
        /* ========== الشبكة ========== */
        .smart-grid {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 0 16px 16px;
            max-width: 500px;
            margin: 0 auto;
        }
        
        .ethereal-card {
            background: rgba(255,255,255,0.06);
            backdrop-filter: blur(15px);
            border-radius: 28px;
            padding: 18px 16px;
            border: 1px solid rgba(255,215,0,0.12);
            transition: all 0.2s ease;
            text-align: center;
        }
        
        .ethereal-card:active {
            transform: scale(0.98);
            background: rgba(255,255,255,0.09);
        }
        
        .ethereal-card h3 {
            font-size: 1.1rem;
            margin-top: 8px;
            font-weight: 600;
        }
        
        .ethereal-card i:first-child {
            font-size: 1.8rem;
        }
        
        .glow-button {
            background: linear-gradient(135deg, #ffd700, #ffaa00);
            border: none;
            padding: 8px 18px;
            border-radius: 40px;
            color: #0a0a0a;
            font-weight: 600;
            cursor: pointer;
            margin: 4px;
            transition: all 0.15s ease;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        
        .glow-button:active {
            transform: scale(0.95);
        }
        
        .timer-display { 
            font-size: 1.6rem; 
            font-family: monospace; 
            color: #ffd700; 
            margin: 10px 0;
            background: rgba(0,0,0,0.3);
            display: inline-block;
            padding: 5px 18px;
            border-radius: 40px;
            letter-spacing: 2px;
        }
        
        /* ========== المودالات ========== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.96);
            backdrop-filter: blur(24px);
            z-index: 2000;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal-overlay.active { opacity: 1; visibility: visible; }
        
        .modal-overlay.active .divine-modal {
            animation: slideUp 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
        }
        
        @keyframes slideUp {
            from { transform: translateY(60px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        .divine-modal {
            background: linear-gradient(145deg, #1a2a3a, #0f1a25);
            border-radius: 36px;
            padding: 20px;
            max-width: 94%;
            width: 94%;
            max-height: 88vh;
            overflow-y: auto;
            border: 1px solid rgba(255,215,0,0.3);
        }
        
        .quran-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 18px;
            border-bottom: 1px solid rgba(255,215,0,0.2);
            padding-bottom: 10px;
        }
        
        .quran-tab {
            padding: 6px 16px;
            cursor: pointer;
            border-radius: 30px;
            transition: all 0.2s;
            font-size: 0.85rem;
        }
        
        .quran-tab.active { background: #ffd700; color: #0a0a0a; }
        
        /* ========== التوست ========== */
        .toast-success {
            position: fixed;
            bottom: 90px;
            left: 50%;
            transform: translateX(-50%);
            background: #1a5a3a;
            color: white;
            padding: 8px 18px;
            border-radius: 40px;
            z-index: 9999;
            animation: fadeInOut 2s ease;
            direction: rtl;
            font-size: 0.8rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.3);
            white-space: nowrap;
            backdrop-filter: blur(10px);
        }
        
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateX(-50%) translateY(20px); }
            15% { opacity: 1; transform: translateX(-50%) translateY(0); }
            85% { opacity: 1; transform: translateX(-50%) translateY(0); }
            100% { opacity: 0; transform: translateX(-50%) translateY(20px); }
        }
        
       
        
        /* ========== زر التثبيت ========== */
        .install-btn {
            position: fixed;
            bottom: 100px;
            left: 50%;
            transform: translateX(-50%);
            background: linear-gradient(135deg, #ffd700, #ffaa00);
            border: none;
            padding: 10px 24px;
            border-radius: 50px;
            color: #0a0a0a;
            font-weight: bold;
            cursor: pointer;
            z-index: 9999;
            display: none;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            font-size: 0.85rem;
            gap: 8px;
            align-items: center;
            white-space: nowrap;
        }
        
        .install-btn i {
            font-size: 1rem;
        }
        
        @keyframes btnPop {
            0% { transform: translateX(-50%) scale(0.8); opacity: 0; }
            80% { transform: translateX(-50%) scale(1.03); }
            100% { transform: translateX(-50%) scale(1); opacity: 1; }
        }
        
        .install-btn-show {
            animation: btnPop 0.35s ease-out !important;
        }
        
        /* ========== تحسينات الموبايل ========== */
        @media (max-width: 768px) {
            .spiritual-name { font-size: 1.6rem; }
            .cosmic-header p { font-size: 0.75rem; }
            .stat-card { padding: 8px 16px; min-width: 80px; }
            .stat-value { font-size: 1.4rem; }
            .stat-card div:first-child { font-size: 0.7rem; }
            .stats-bar { gap: 8px; margin: 8px 12px; }
            .stat-card-mini { padding: 6px 10px; min-width: 70px; }
            .stat-card-mini span { font-size: 1.1rem; }
            .stat-card-mini i { font-size: 1rem; }
            .deeds-counter { padding: 20px; margin: 12px; }
            .counter-ring { width: 140px; height: 140px; }
            .counter-number .big { font-size: 1.8rem; }
            .ethereal-card { padding: 16px 14px; }
            .glow-button { padding: 6px 14px; font-size: 0.75rem; }
            .timer-display { font-size: 1.4rem; }
            .bottom-nav { padding: 6px 0 16px; }
            .nav-item i { font-size: 18px; }
            .toast-success { font-size: 0.7rem; padding: 6px 14px; bottom: 85px; }
            .install-btn { padding: 8px 20px; font-size: 0.75rem; bottom: 95px; }
        }
        
        @media (max-width: 480px) {
            .main-stats { gap: 8px; }
            .stat-card { padding: 6px 12px; min-width: 70px; }
            .stat-value { font-size: 1.2rem; }
            .stat-card-mini span { font-size: 1rem; }
            .counter-ring { width: 120px; height: 120px; }
            .counter-number .big { font-size: 1.5rem; }
        }
        
        ::-webkit-scrollbar { width: 3px; }
        ::-webkit-scrollbar-track { background: rgba(255,255,255,0.05); }
        ::-webkit-scrollbar-thumb { background: #ffd700; border-radius: 10px; }
    </style>

@include('partials.deceased-prayers')

<header class="cosmic-header">
    <i class="fas fa-moon" style="font-size: 1.5rem; color: #ffd700;"></i>
    <h1 class="spiritual-name">صدقة جةةارية</h1>
<p>
دعاء وصدقة جارية لــ
<span style="color:#ffd700; font-size:20px; font-weight:bold;">
حنان عبد العليم
</span>
<br>
اللهم اغفر لها وارحمها
</p>
<div class="main-stats">
        <div class="stat-card"><div><i class="fas fa-star-of-life"></i> النقاط</div><div class="stat-value" id="totalDeeds">0</div></div>
        <div class="stat-card"><div><i class="fas fa-chart-line"></i> المرتبة</div><div class="stat-value" id="rankValue">بذرة إيمان</div></div>
<div class="stat-card"><div><i class="fas fa-download"></i> مثبت التطبيق</div><div class="stat-value" id="totalInstallationsDisplay">0</div></div>
</div>

    <div class="progress-container">
        <div class="progress-bar-bg"><div class="progress-fill" id="progressFill" style="width: 0%"></div></div>
        <p style="font-size: 0.7rem; margin-top: 5px;">الهدف: 1,000 نقطة | <span id="remaining">1000</span> متبقية</p>
    </div>
</header>

<div class="deeds-counter">
    <div>
        <h2><i class="fas fa-chart-simple"></i> ميزان النقاط</h2>
        <p>كل تسبيحة = نقطة | كل 10 نقاط = مستوى</p>
    </div>
    
    <div class="counter-ring">
        <svg viewBox="0 0 180 180">
            <defs>
                <linearGradient id="goldGradient" x1="0%" y1="0%" x2="100%" y2="100%">
                    <stop offset="0%" stop-color="#ffd700"/>
                    <stop offset="100%" stop-color="#ff8c00"/>
                </linearGradient>
            </defs>
            <circle class="bg" cx="90" cy="90" r="80"></circle>
            <circle class="progress" id="progressRing" cx="90" cy="90" r="80"></circle>
        </svg>
        <div class="counter-number">
            <div class="big" id="ringDeeds">0</div>
            <div class="small">نقطة</div>
        </div>
    </div>
    
    <div class="next-milestone">
        <i class="fas fa-bullhorn"></i>
        <span id="nextMilestoneText">ابدأ بالتسبيح</span>
    </div>
    
    <div class="rank-badge">
        <i class="fas fa-seedling" id="rankIcon"></i>
        <span id="levelText">🌱 بذرة إيمان</span>
    </div>
</div>

<div class="smart-grid">
    <div class="ethereal-card">
        <i class="fas fa-praying-hands" style="color: #ffd700;"></i>
        <h3>السبحة الذكية ✨</h3>
        <div style="font-size: 1.8rem; margin: 10px 0; color: #ffd700;" id="sessionTasbeeh">0</div>
        <div>
           <button class="glow-button" onclick="addTasbeeh('سبحان الله', event)">سبحان الله</button>
<button class="glow-button" onclick="addTasbeeh('الحمد لله', event)">الحمد لله</button>
<button class="glow-button" onclick="addTasbeeh('الله أكبر', event)">الله أكبر</button>
        </div>
        <button class="glow-button" style="background: #2d7a4a;" onclick="saveTasbeeh()">حفظ الجلسة</button>
    </div>

    <div class="ethereal-card">
        <i class="fas fa-hourglass-half" style="color: #ffd700;"></i>
        <h3>مؤقت الذكر ⏱️</h3>
        <div class="timer-display" id="timerDisplay">00:00</div>
        <div>
    <button class="glow-button" onclick="startTimer(60)">1 د</button>
    <button class="glow-button" onclick="startTimer(300)">5 د</button>
    <button class="glow-button" onclick="startTimer(600)">10 د</button>
    <button class="glow-button" id="timerToggleBtn" style="background: #c0392b;" onclick="toggleTimer()">إيقاف</button>
</div>
        <div id="timerStatus" style="margin-top: 6px; font-size: 0.7rem;"></div>
    </div>

    <div class="ethereal-card">
        <i class="fas fa-quran" style="color: #ffd700;"></i>
        <h3>المصحف النوراني 🎧</h3>
        <button class="glow-button" onclick="openQuranModal()"><i class="fas fa-book-open"></i> افتح المصحف</button>
    </div>

    <div class="ethereal-card">
        <i class="fas fa-heart" style="color: #ffd700;"></i>
        <h3>جدار الدعاء 💌</h3>
        <div id="prayerMessages" style="max-height: 110px; overflow-y: auto; margin: 8px 0;"></div>
        <div style="display: flex; gap: 8px;">
            <input type="text" id="prayerInput" placeholder="اكتب دعاءك..." style="flex: 1; padding: 8px 12px; border-radius: 30px; border: none; background: rgba(255,255,255,0.1); color: white; font-size: 0.75rem;">
            <button class="glow-button" onclick="addPrayer()">أضف</button>
        </div>
    </div>

    <div class="ethereal-card">
        <i class="fas fa-hadith" style="color: #ffd700;"></i>
        <h3>حديث اليوم 📜</h3>
        <p style="font-size: 0.75rem; margin: 8px 0; line-height: 1.5;" id="hadithPreview">{{ $randomHadith ? mb_substr($randomHadith->hadith, 0, 50) . '...' : 'لا توجد أحاديث' }}</p>
        <button class="glow-button" onclick="openHadithModal()"><i class="fas fa-eye"></i> قراءة الحديث</button>
    </div>
</div>

<!-- المودالات -->
<div id="quranModal" class="modal-overlay">
    <div class="divine-modal">
        <i class="fas fa-quran" style="font-size: 1.3rem; color: #ffd700;"></i>
        <h3 style="margin: 5px 0;">المصحف النوراني</h3>
        
        <div class="quran-tabs">
            <div class="quran-tab active" onclick="switchTab('read')">📖 قراءة</div>
            <div class="quran-tab" onclick="switchTab('listen')">🎧 استماع</div>
        </div>
        
        <div id="readTab">
            @include('partials.quran-read')
        </div>
        
        <div id="listenTab" style="display: none;">
            @include('partials.quran-listen')
        </div>
        
        <button class="glow-button" style="background:#c0392b; margin-top:15px; width:100%;" onclick="closeQuranModal()">إغلاق</button>
    </div>
</div>

<div id="hadithModal" class="modal-overlay">
    <div class="divine-modal">
        <i class="fas fa-hadith" style="font-size:1.3rem; color:#ffd700;"></i>
        <h3>باب من أبواب الخير</h3>
        <div id="fullHadithText" style="background:rgba(0,0,0,0.4); border-radius:24px; padding:15px; margin:12px 0; line-height:1.7; font-size:0.8rem;"></div>
        <div id="hadithMeta" style="font-size:0.65rem; opacity:0.7;"></div>
        <button class="glow-button" onclick="loadRandomHadith()"><i class="fas fa-random"></i> حديث آخر</button>
        <button class="glow-button" style="background:#c0392b; margin-top:10px; width:100%;" onclick="closeHadithModal()">إغلاق</button>
    </div>
</div>

  <!-- زر التثبيت -->
<button id="installBtn" class="install-btn">
    <i class="fas fa-download"></i> تثبيت التطبيق
</button>

<script>
    // ========== جميع المتغيرات ==========
    let totalDeeds = 0;
    let sessionTasbeeh = 0;
    let timerInterval = null;
    let timerSeconds = 0;
    let installPrompt = null;
    let blinkInterval = null;
    
    // تحميل البيانات
    function loadData() {
        const saved = localStorage.getItem('noor_deeds');
        totalDeeds = saved ? parseInt(saved) : 0;
        updateUI();
    }
    
    function saveData() {
        localStorage.setItem('noor_deeds', totalDeeds);
    }
    
    const ranks = [
        { min: 0, name: "🌱 بذرة إيمان", icon: "fa-seedling" },
        { min: 100, name: "🌿 غرس", icon: "fa-leaf" },
        { min: 250, name: "🌸 زهرة", icon: "fa-flower" },
        { min: 500, name: "✨ نور", icon: "fa-star" },
        { min: 750, name: "🌙 قمر", icon: "fa-moon" },
        { min: 1000, name: "🏆 فائز", icon: "fa-crown" }
    ];
    
    function getRank(deeds) {
        for(let i = ranks.length - 1; i >= 0; i--) {
            if(deeds >= ranks[i].min) return ranks[i];
        }
        return ranks[0];
    }
    
    function showToast(message) {
        const toast = document.createElement('div');
        toast.className = 'toast-success';
        toast.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2000);
    }
    
    function formatNumber(num) {
        if (num >= 1000000) return (num / 1000000).toFixed(1) + 'M';
        if (num >= 1000) return (num / 1000).toFixed(1) + 'K';
        return num.toString();
    }
    
    function updateRing() {
        const circumference = 2 * Math.PI * 80;
        const progressPercent = Math.min((totalDeeds % 1000) / 1000, 1);
        const dashoffset = circumference * (1 - progressPercent);
        const ring = document.getElementById('progressRing');
        if(ring) ring.style.strokeDashoffset = dashoffset;
        
        document.getElementById('ringDeeds').innerText = totalDeeds;
        document.getElementById('totalDeeds').innerText = totalDeeds;
        document.getElementById('remaining').innerText = Math.max(1000 - totalDeeds, 0);
        document.getElementById('progressFill').style.width = ((totalDeeds % 1000) / 10) + '%';
        
        const rank = getRank(totalDeeds);
        const nextRank = ranks.find(r => r.min > totalDeeds);
        
        if(nextRank) {
            const remaining = nextRank.min - totalDeeds;
            document.getElementById('nextMilestoneText').innerHTML = `📌 تبقى ${remaining} نقطة لمرتبة "${nextRank.name}"`;
        } else {
            document.getElementById('nextMilestoneText').innerHTML = `🏆 أتممت المراتب!`;
        }
        
        document.getElementById('rankValue').innerHTML = rank.name;
        document.getElementById('levelText').innerHTML = `${rank.name}`;
        document.getElementById('rankIcon').className = `fas ${rank.icon}`;
    }
    
    function updateUI() {
        updateRing();
        saveData();
        
        fetch('{{ route("add.deed") }}', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
            body: JSON.stringify({ points: 0 })
        }).then(response => response.json())
        .then(data => {
            
        })
        .catch(console.log);
    }
    
    // تحديث الإحصائيات
    function updateStats() {
        fetch('{{ route("get.stats") }}')
            .then(response => response.json())
            .then(data => {
                document.getElementById('totalInstallationsDisplay').innerText = formatNumber(data.total_installations || 0);
            })
            .catch(console.log);
    }
    
    // تتبع الزوار الفريدين
    function trackVisitor() {
        const visitorId = localStorage.getItem('visitor_id');
        if (!visitorId) {
            const newId = 'visitor_' + Date.now() + '_' + Math.random().toString(36).substr(2, 9);
            localStorage.setItem('visitor_id', newId);
            
            fetch('{{ route("track.visitor") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ visitor_id: newId })
            }).catch(console.log);
        }
    }
    
    // ========== التسبيح ==========
    function addTasbeeh(type, clickEvent) { 
    sessionTasbeeh++; 
    document.getElementById('sessionTasbeeh').innerText = sessionTasbeeh;
    totalDeeds++;
    updateUI();
    showToast(`✓ ${type} +1`);
    
    // التعامل مع الحدث بشكل آمن
    if(clickEvent && clickEvent.target) {
        clickEvent.target.style.transform = 'scale(0.95)';
        setTimeout(() => { 
            if(clickEvent.target) clickEvent.target.style.transform = ''; 
        }, 150);
    }
}
    
    function saveTasbeeh() { 
        if(sessionTasbeeh > 0) { 
            showToast(`✓ حفظ ${sessionTasbeeh} تسبيحة`); 
            sessionTasbeeh = 0; 
            document.getElementById('sessionTasbeeh').innerText = 0; 
        } else { 
            showToast('⚠️ أضف تسبيحات أولاً'); 
        } 
    }
    
    // ========== المؤقت ==========
       // ========== المؤقت ==========
    let isTimerRunning = false;
    let selectedSeconds = 0;
    
    function startTimer(seconds) {
        // إذا كان المؤقت يعمل، قم بإيقافه أولاً
        if (isTimerRunning) {
            stopTimer();
        }
        
        selectedSeconds = seconds;
        timerSeconds = seconds;
        updateTimerDisplay();
        isTimerRunning = true;
        updateTimerButton(true);
        
        if (timerInterval) clearInterval(timerInterval);
        
        timerInterval = setInterval(() => {
            if(timerSeconds <= 0) {
                stopTimer();
                const deeds = Math.floor(selectedSeconds / 12) + 3;
                totalDeeds += deeds;
                updateUI();
                showToast(`🎉 +${deeds} نقطة`);
                document.getElementById('timerStatus').innerHTML = `🎉 +${deeds} نقطة 🎉`;
                setTimeout(() => document.getElementById('timerStatus').innerHTML = '', 2500);
            } else {
                timerSeconds--;
                updateTimerDisplay();
            }
        }, 1000);
    }
    
    function stopTimer() {
        if(timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        isTimerRunning = false;
        updateTimerButton(false);
        timerSeconds = 0;
        updateTimerDisplay();
    }
    
    function pauseTimer() {
        if(timerInterval) {
            clearInterval(timerInterval);
            timerInterval = null;
        }
        isTimerRunning = false;
        updateTimerButton(false);
    }
    
    function resumeTimer() {
        if (timerSeconds <= 0) return;
        
        isTimerRunning = true;
        updateTimerButton(true);
        
        timerInterval = setInterval(() => {
            if(timerSeconds <= 0) {
                stopTimer();
                const deeds = Math.floor(selectedSeconds / 12) + 3;
                totalDeeds += deeds;
                updateUI();
                showToast(`🎉 +${deeds} نقطة`);
                document.getElementById('timerStatus').innerHTML = `🎉 +${deeds} نقطة 🎉`;
                setTimeout(() => document.getElementById('timerStatus').innerHTML = '', 2500);
            } else {
                timerSeconds--;
                updateTimerDisplay();
            }
        }, 1000);
    }
    
    function toggleTimer() {
        if (!isTimerRunning && timerSeconds > 0) {
            resumeTimer();
        } else if (isTimerRunning) {
            pauseTimer();
        } else {
            startTimer(60);
        }
    }
    
    function updateTimerButton(isRunning) {
        const toggleBtn = document.getElementById('timerToggleBtn');
        if (toggleBtn) {
            if (isRunning) {
                toggleBtn.innerHTML = '<i class="fas fa-pause"></i> إيقاف';
                toggleBtn.style.background = '#c0392b';
            } else {
                toggleBtn.innerHTML = '<i class="fas fa-play"></i> استمرار';
                toggleBtn.style.background = '#28a745';
            }
        }
    }
    
    function updateTimerDisplay() {
        const minutes = Math.floor(timerSeconds / 60);
        const seconds = timerSeconds % 60;
        const display = document.getElementById('timerDisplay');
        if (display) {
            display.innerText = `${minutes.toString().padStart(2,'0')}:${seconds.toString().padStart(2,'0')}`;
        }
    }
    
    // ========== الحديث ==========
    function loadRandomHadith() {
        fetch('{{ route("random.hadith") }}')
            .then(response => response.json())
            .then(data => {
                document.getElementById('fullHadithText').innerHTML = `"${data.hadith}"`;
                let metaHtml = '';
                if(data.narrator) metaHtml += `<span>📚 الراوي: ${data.narrator}</span><br>`;
                if(data.source) metaHtml += `<span>📖 المصدر: ${data.source}</span><br>`;
                if(data.grade) metaHtml += `<span>⭐ الدرجة: ${data.grade}</span><br>`;
                document.getElementById('hadithMeta').innerHTML = metaHtml;
                document.getElementById('hadithPreview').innerHTML = data.hadith.substring(0, 50) + '...';
            })
            .catch(console.log);
    }
    
    function openHadithModal() {
        document.getElementById('hadithModal').classList.add('active');
        loadRandomHadith();
    }
    
    function closeHadithModal() {
        document.getElementById('hadithModal').classList.remove('active');
    }
    
    // ========== جدار الدعاء ==========
    function addPrayer() {
        const input = document.getElementById('prayerInput');
        const text = input.value.trim();
        if(text) {
            fetch('{{ route("add.prayer") }}', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ prayer: text })
            })
            .then(response => response.json())
            .then(data => {
                updatePrayerWall(data.prayers);
                input.value = '';
                totalDeeds += 2;
                updateUI();
                showToast('✓ تم إضافة دعائك +2');
            })
            .catch(console.log);
        }
    }
    
    function updatePrayerWall(prayers) {
        const container = document.getElementById('prayerMessages');
        if(!prayers || prayers.length === 0) {
            container.innerHTML = '<div style="text-align:center; opacity:0.5; font-size:0.7rem;">لا توجد أدعية بعد</div>';
            return;
        }
        container.innerHTML = prayers.slice(0, 5).map(p => `
            <div style="background:rgba(255,215,0,0.08); margin:5px 0; padding:8px; border-radius:16px; font-size:0.7rem;">
                "${p.text.substring(0, 50)}"
                <small style="opacity:0.6; display:block; font-size:0.55rem;">📅 ${p.date}</small>
            </div>
        `).join('');
    }
    
    function loadPrayers() {
        fetch('{{ route("get.prayers") }}')
            .then(response => response.json())
            .then(prayers => updatePrayerWall(prayers))
            .catch(console.log);
    }
    
    // ========== المصحف ==========
    function switchTab(tab) {
        const readTab = document.getElementById('readTab');
        const listenTab = document.getElementById('listenTab');
        const tabs = document.querySelectorAll('.quran-tab');
        tabs.forEach(t => t.classList.remove('active'));
        if(tab === 'read') {
            readTab.style.display = 'block';
            listenTab.style.display = 'none';
            tabs[0].classList.add('active');
        } else {
            readTab.style.display = 'none';
            listenTab.style.display = 'block';
            tabs[1].classList.add('active');
        }
    }
    
    function openQuranModal() {
        document.getElementById('quranModal').classList.add('active');
    }
    
    function closeQuranModal() {
        document.getElementById('quranModal').classList.remove('active');
        const audio = document.getElementById('audioPlayer');
        if(audio) audio.pause();
        const floatBtn = document.getElementById('floatPlayBtn');
        if(floatBtn) floatBtn.style.display = 'none';
        if(typeof isAutoPlay !== 'undefined' && isAutoPlay) isAutoPlay = false;
    }
    
    // ========== التنقل ==========
    function scrollToTop() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
        updateActiveNav(0);
    }
    
    function scrollToDeeds() {
        const el = document.querySelector('.deeds-counter');
        if(el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); updateActiveNav(3); }
    }
    
    function scrollToTasbeeh() {
        const el = document.querySelector('.ethereal-card:first-child');
        if(el) { el.scrollIntoView({ behavior: 'smooth', block: 'start' }); updateActiveNav(4); }
    }
    
    function updateActiveNav(index) {
        document.querySelectorAll('.nav-item').forEach((item, i) => {
            i === index ? item.classList.add('active') : item.classList.remove('active');
        });
    }
    
    window.addEventListener('scroll', () => {
        const scrollPos = window.scrollY;
        const deeds = document.querySelector('.deeds-counter');
        const tasbeeh = document.querySelector('.ethereal-card:first-child');
        let idx = 0;
        if(tasbeeh && scrollPos >= tasbeeh.offsetTop - 100) idx = 4;
        else if(deeds && scrollPos >= deeds.offsetTop - 100) idx = 3;
        else if(scrollPos < 100) idx = 0;
        updateActiveNav(idx);
    });
    
    // ========== زر التثبيت ==========
    const installBtn = document.getElementById('installBtn');
    
    function startBlinkingButton() {
        if (blinkInterval) clearInterval(blinkInterval);
        
        function cycle() {
            if (installPrompt && installBtn.style.display !== 'block') {
                installBtn.style.display = 'flex';
                installBtn.classList.add('install-btn-show');
                setTimeout(() => installBtn.classList.remove('install-btn-show'), 400);
                
                setTimeout(() => {
                    if (installPrompt && installBtn.style.display === 'block') {
                        installBtn.style.display = 'none';
                    }
                }, 10000);
            }
        }
        
        setTimeout(() => { if (installPrompt) cycle(); }, 2000);
        blinkInterval = setInterval(() => { if (installPrompt) cycle(); }, 40000);
    }
    
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        installPrompt = e;
        startBlinkingButton();
    });
    
    installBtn.addEventListener('click', async () => {
        if (!installPrompt) return;
        await installPrompt.prompt();
        const { outcome } = await installPrompt.userChoice;
        if (outcome === 'accepted') {
            installBtn.style.display = 'none';
            if (blinkInterval) clearInterval(blinkInterval);
            
            // تسجيل التثبيت
            fetch('{{ route("track.installation") }}', {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).catch(console.log);
        }
        installPrompt = null;
    });
    
    window.addEventListener('appinstalled', () => {
        installBtn.style.display = 'none';
        if (blinkInterval) clearInterval(blinkInterval);
        installPrompt = null;
    });
    
    // ========== Service Worker ==========
    if ('serviceWorker' in navigator) {
        navigator.serviceWorker.register('{{ asset("Website/public/sw.js") }}');
    }
    
    // ========== بدء التشغيل ==========
    const circumference = 2 * Math.PI * 80;
    const ring = document.getElementById('progressRing');
    if(ring) ring.style.strokeDasharray = circumference;
    
    loadData();
    loadPrayers();
    updateStats();
    trackVisitor();
    
    setInterval(() => {
        if(document.visibilityState === 'visible' && !timerInterval) {
            totalDeeds++;
            updateUI(); 
            showToast('🌙 +1 نقطة');
        }
    }, 60000);
    
    setInterval(updateStats, 30000);
</script>

@endsection