<div class="quran-read-container">
    <style>
        .quran-read-container {
            background: linear-gradient(145deg, #0f0f1e, #1a1a2e);
            border-radius: 28px;
            padding: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.6);
            position: relative;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        /* زر الإغلاق - ثابت في أعلى المودال */
        .close-modal-btn {
            position: sticky;
            top: 10px;
            left: 0;
            margin-right: auto;
            margin-bottom: 10px;
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,215,0,0.4);
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: #ffd700;
            font-size: 18px;
            transition: all 0.3s;
            z-index: 100;
            backdrop-filter: blur(10px);
        }

        .close-modal-btn:hover, .close-modal-btn:active {
            background: rgba(255,215,0,0.3);
            transform: scale(1.05);
        }

        /* شريط البحث بالسورة */
        .surah-search-area {
            margin-bottom: 15px;
        }

        .surah-search-box {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
        }

        .surah-search-box select {
            flex: 2;
            min-width: 140px;
            background: rgba(0,0,0,0.5);
            border: 1px solid #ffd700;
            padding: 10px 12px;
            border-radius: 30px;
            color: #ffd700;
            font-size: 0.85rem;
            cursor: pointer;
        }

        .surah-search-box button {
            background: rgba(0,0,0,0.5);
            border: 1px solid #ffd700;
            color: #ffd700;
            padding: 10px 18px;
            border-radius: 30px;
            cursor: pointer;
            transition: all 0.2s;
            font-size: 0.85rem;
        }

        /* إعدادات الخط */
        .font-settings {
            background: rgba(0,0,0,0.4);
            padding: 8px 15px;
            border-radius: 50px;
            margin-bottom: 12px;
        }

        .font-settings-header {
            font-size: 0.85rem;
        }

        /* صفحة المصحف */
        .quran-page {
            background: rgba(0,0,0,0.3);
            border-radius: 24px;
            padding: 10px;
            margin-top: 10px;
            direction: rtl;
            flex: 1;
            overflow-y: auto;
            max-height: 60vh;
        }

        .page-header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid rgba(255,215,0,0.2);
        }

        .page-header h2 {
            color: #ffd700;
            font-size: 1.2rem;
        }

        .page-header p {
            font-size: 0.75rem;
            opacity: 0.7;
        }

        .continuous-ayahs {
            line-height: 2;
            font-size: 20px;
            text-align: right;
        }

        .continuous-ayahs .ayah-span {
            display: inline;
            cursor: pointer;
            transition: all 0.2s;
            padding: 2px 3px;
            border-radius: 6px;
        }

        .continuous-ayahs .ayah-span.playing {
            background: rgba(40, 167, 69, 0.3);
            color: #ffd700;
        }

        .ayah-marker {
            display: inline-block;
            background: rgba(255,215,0,0.2);
            border-radius: 20px;
            padding: 0 6px;
            margin: 0 2px;
            font-size: 0.65rem;
            color: #ffd700;
        }

        .page-nav-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            margin-top: 15px;
            padding: 10px;
            background: rgba(0,0,0,0.3);
            border-radius: 50px;
        }

        .page-nav-btn {
            background: #2c2c3a;
            border: 1px solid #ffd700;
            color: #ffd700;
            padding: 6px 20px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 0.85rem;
            transition: all 0.2s;
            flex: 1;
            text-align: center;
        }

        .action-buttons {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .action-buttons button {
            flex: 1;
            font-size: 0.8rem;
            padding: 8px 12px;
        }

        .float-play-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            background-color: #28a745;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            box-shadow: 0 8px 20px rgba(40,167,69,0.5);
            z-index: 10001;
            cursor: pointer;
            transition: all 0.2s;
            border: none;
        }

        /* ========== تحسينات خاصة للموبايل ========== */
        @media (max-width: 768px) {
            .quran-read-container {
                padding: 12px;
                border-radius: 24px;
            }

            .close-modal-btn {
                width: 32px;
                height: 32px;
                top: 5px;
                margin-bottom: 8px;
                font-size: 16px;
            }

            .surah-search-box select {
                padding: 8px 10px;
                font-size: 0.75rem;
                min-width: 120px;
            }

            .surah-search-box button {
                padding: 8px 14px;
                font-size: 0.75rem;
            }

            .font-settings {
                padding: 6px 12px;
                margin-bottom: 10px;
            }

            .quran-page {
                padding: 12px;
                max-height: 65vh;
            }

            .page-header h2 {
                font-size: 1rem;
            }

            .continuous-ayahs {
                font-size: 17px;
                line-height: 1.9;
            }

            .ayah-marker {
                font-size: 0.6rem;
                padding: 0 4px;
            }

            .page-nav-buttons {
                gap: 8px;
                padding: 8px;
                margin-top: 12px;
            }

            .page-nav-btn {
                padding: 5px 12px;
                font-size: 0.75rem;
            }

            .action-buttons {
                margin-top: 12px;
                gap: 8px;
            }

            .action-buttons button {
                font-size: 0.7rem;
                padding: 6px 10px;
            }

            .float-play-btn {
                width: 40px;
                height: 40px;
                bottom: 20px;
                right: 20px;
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .quran-read-container {
                padding: 10px;
            }

            .close-modal-btn {
                width: 28px;
                height: 28px;
                font-size: 14px;
            }

            .surah-search-box select {
                padding: 6px 8px;
                font-size: 0.7rem;
            }

            .surah-search-box button {
                padding: 6px 12px;
                font-size: 0.7rem;
            }

            .quran-page {
                padding: 10px;
                max-height: 50vh;
            }

            .continuous-ayahs {
                font-size: 15px;
                line-height: 1.8;
            }

            .page-nav-btn {
                padding: 4px 8px;
                font-size: 0.7rem;
            }

            .action-buttons button {
                font-size: 0.65rem;
                padding: 5px 8px;
            }
        }
    </style>

    <!-- زر الإغلاق - ثابت في الأعلى -->
    <div class="close-modal-btn" onclick="closeQuranModal()">
        <i class="fas fa-times"></i>
    </div>

    <!-- البحث بالسورة -->
    <div class="surah-search-area">
        <div class="surah-search-box">
            <select id="surahSelect">
                <option value="">-- اختر سورة --</option>
            </select>
            <button onclick="goToSurah()">
                <i class="fas fa-search"></i> اذهب
            </button>
        </div>
    </div>

    <!-- إعدادات الخط -->
    <div class="font-settings">
        <div class="font-settings-header" onclick="toggleFontSettings()" style="cursor:pointer; color:#ffd700; font-weight:bold; display:flex; justify-content:space-between;">
            <span>⚙️ إعدادات الخط</span>
            <span id="collapseIcon">▼</span>
        </div>
        <div id="fontContent" style="display:none; margin-top:10px;">
            <select id="fontFamily" onchange="applyFontSettings()" style="width:100%; margin-bottom:8px; padding:8px; border-radius:25px; background:rgba(0,0,0,0.5); color:#ffd700; border:1px solid #ffd700;">
                <option value="'Amiri', serif">Amiri</option>
                <option value="'Scheherazade', serif">Scheherazade</option>
                <option value="'Noto Naskh Arabic', sans-serif">Noto Naskh</option>
                <option value="'Cairo', sans-serif">Cairo</option>
            </select>
            <input type="range" id="fontSize" min="18" max="46" value="24" oninput="applyFontSettings()" style="width:100%;">
            <span id="fontSizeValue" style="color:#ffd700;">24px</span>
        </div>
    </div>

    <div class="quran-page" id="quranPage">
        <div class="page-header">
            <h2 id="surahNameHeader">-- اختر سورة --</h2>
            <p id="pageInfo">الصفحة: ---</p>
        </div>
        <div class="continuous-ayahs" id="continuousAyahs">
            <!-- سيتم عرض الآيات بشكل مستمر هنا -->
        </div>
    </div>

    <div class="page-nav-buttons">
        <button class="page-nav-btn" onclick="prevPage()">◀ السابق</button>
        <button class="page-nav-btn" onclick="nextPage()">التالي ▶</button>
    </div>

    <div class="action-buttons">
        <button onclick="saveReadingPosition()" class="glow-button" style="flex:1;">
            <i class="fas fa-bookmark"></i> حفظ الموقع
        </button>
        
    </div>
</div>

<div id="floatPlayBtn" class="float-play-btn" style="display: none;" onclick="toggleAutoPlay()">▶</div>

<script>
    let currentPageNumber = null;
    let currentAyahs = [];
    let currentAyahIndex = -1;
    let isAutoPlay = false;
    let currentFontSize = 24;
    let currentFontFamily = "'Amiri', serif";
    let isFontOpen = false;
    let allSurahs = [];

    // تحميل أسماء السور
    async function loadSurahList() {
        try {
            const response = await fetch('{{ route("api.surah.names") }}');
            const data = await response.json();
            if (data.success && data.surahs) {
                allSurahs = data.surahs;
                const surahSelect = document.getElementById('surahSelect');
                surahSelect.innerHTML = '<option value="">-- اختر سورة --</option>';
                data.surahs.forEach(surah => {
                    const option = document.createElement('option');
                    option.value = surah.number;
                    option.textContent = `${surah.number} - ${surah.name}`;
                    surahSelect.appendChild(option);
                });
            }
        } catch(e) {
            console.error('خطأ في تحميل السور:', e);
        }
    }

    // البحث عن الصفحة التي تبدأ منها السورة
    async function findPageBySurah(surahNumber) {
        for (let page = 1; page <= 604; page++) {
            const url = '{{ route("api.page", ["number" => 1]) }}'.replace('/1', '/' + page);
            try {
                const response = await fetch(url);
                const data = await response.json();
                if (data.success && data.page.ayahs && data.page.ayahs.length > 0) {
                    if (data.page.ayahs[0].surah.number === surahNumber) {
                        return page;
                    }
                }
            } catch(e) {
                console.error(e);
            }
        }
        return 1;
    }

    // الانتقال إلى سورة محددة
    async function goToSurah() {
        const surahNum = document.getElementById('surahSelect').value;
        if (!surahNum) {
            alert('الرجاء اختيار سورة أولاً');
            return;
        }
        
        const pageNum = await findPageBySurah(parseInt(surahNum));
        if (pageNum) {
            const wasAutoPlay = isAutoPlay;
            if (wasAutoPlay) {
                isAutoPlay = false;
                const audioPlayer = document.getElementById('audioPlayer');
                if (audioPlayer) audioPlayer.pause();
                const floatBtn = document.getElementById('floatPlayBtn');
                if (floatBtn) {
                    floatBtn.style.backgroundColor = '#28a745';
                    floatBtn.innerHTML = '▶';
                }
            }
            await loadPage(pageNum, false);
            if (wasAutoPlay) {
                setTimeout(() => {
                    isAutoPlay = wasAutoPlay;
                    if (currentAyahs.length > 0) {
                        startAyahPlayback(0);
                    }
                }, 500);
            }
        }
    }

    // تحميل الصفحة
    async function loadPage(pageNum, keepAutoPlay = false) {
        currentPageNumber = pageNum;
        let url = '{{ route("api.page", ["number" => 1]) }}'.replace('/1', '/' + pageNum);

        try {
            const res = await fetch(url);
            const data = await res.json();
            if (!data.success || !data.page) throw new Error();

            currentAyahs = data.page.ayahs || [];
            document.getElementById('pageInfo').innerHTML = `الصفحة: ${pageNum}`;
            
            const surahName = currentAyahs[0]?.surah?.name || 'القرآن الكريم';
            document.getElementById('surahNameHeader').innerHTML = `📖 ${surahName}`;

            if (!keepAutoPlay) {
                currentAyahIndex = -1;
                if (isAutoPlay) {
                    isAutoPlay = false;
                    const audioPlayer = document.getElementById('audioPlayer');
                    if (audioPlayer) audioPlayer.pause();
                    const floatBtn = document.getElementById('floatPlayBtn');
                    if (floatBtn) {
                        floatBtn.style.backgroundColor = '#28a745';
                        floatBtn.innerHTML = '▶';
                    }
                }
            }

            // عرض الآيات بشكل مستمر
            let html = '';
            currentAyahs.forEach((ayah, i) => {
                html += `<span class="ayah-span" id="ayah-${i}" onclick="startAyahPlayback(${i})">`;
                html += `<span class="ayah-marker">${ayah.numberInSurah}</span> `;
                html += `${ayah.text} `;
                html += `</span>`;
            });

            document.getElementById('continuousAyahs').innerHTML = html;
            localStorage.setItem('lastReadPage', pageNum);
            applyFontSettings();
            showFloatButton();

        } catch (e) {
            document.getElementById('continuousAyahs').innerHTML = `<div style="color:#f66;text-align:center;padding:50px;">فشل تحميل الصفحة</div>`;
        }
    }

    function applyFontSettings() {
        const fontSizeInput = document.getElementById('fontSize');
        const fontFamilySelect = document.getElementById('fontFamily');
        
        if (fontSizeInput) currentFontSize = parseInt(fontSizeInput.value);
        if (fontFamilySelect) currentFontFamily = fontFamilySelect.value;
        
        document.getElementById('fontSizeValue').textContent = currentFontSize + 'px';

        const continuousAyahs = document.getElementById('continuousAyahs');
        if (continuousAyahs) {
            continuousAyahs.style.fontSize = currentFontSize + 'px';
            continuousAyahs.style.fontFamily = currentFontFamily;
        }

        document.querySelectorAll('.ayah-span').forEach(el => {
            el.style.fontSize = currentFontSize + 'px';
            el.style.fontFamily = currentFontFamily;
        });

        localStorage.setItem('quranFontSize', currentFontSize);
        localStorage.setItem('quranFontFamily', currentFontFamily);
    }

    function startAyahPlayback(index) {
        if (index < 0 || index >= currentAyahs.length) return;

        currentAyahIndex = index;
        const ayah = currentAyahs[index];
        const reciter = 'ar.alafasy';
        const audioUrl = `https://cdn.islamic.network/quran/audio/128/${reciter}/${ayah.number}.mp3`;

        document.querySelectorAll('.ayah-span').forEach(el => el.classList.remove('playing'));
        const currentEl = document.getElementById(`ayah-${index}`);
        if (currentEl) {
            currentEl.classList.add('playing');
            currentEl.scrollIntoView({ behavior: "smooth", block: "center" });
        }

        const audioPlayer = document.getElementById('audioPlayer');
        if (audioPlayer) {
            audioPlayer.src = audioUrl;
            audioPlayer.load();
            audioPlayer.play().catch(console.log);
        }
    }

    function toggleAutoPlay() {
        if (currentAyahs.length === 0) {
            alert("الرجاء تحميل صفحة أولاً");
            return;
        }
        
        isAutoPlay = !isAutoPlay;
        const btn = document.getElementById('floatPlayBtn');
        
        if (isAutoPlay) {
            btn.style.backgroundColor = '#dc3545';
            btn.innerHTML = '⏸';
            if (currentAyahIndex === -1 || currentAyahIndex >= currentAyahs.length) {
                startAyahPlayback(0);
            } else {
                startAyahPlayback(currentAyahIndex);
            }
        } else {
            btn.style.backgroundColor = '#28a745';
            btn.innerHTML = '▶';
            const audioPlayer = document.getElementById('audioPlayer');
            if (audioPlayer) audioPlayer.pause();
        }
    }

    function showFloatButton() {
        const btn = document.getElementById('floatPlayBtn');
        if (btn) btn.style.display = 'flex';
    }

    function hideFloatButton() {
        const btn = document.getElementById('floatPlayBtn');
        if (btn) btn.style.display = 'none';
        if (isAutoPlay) {
            isAutoPlay = false;
            const audioPlayer = document.getElementById('audioPlayer');
            if (audioPlayer) audioPlayer.pause();
        }
    }

    function prevPage() { 
        if (currentPageNumber > 1) {
            const wasAutoPlay = isAutoPlay;
            if (wasAutoPlay) isAutoPlay = false;
            loadPage(currentPageNumber - 1, false);
            if (wasAutoPlay) {
                setTimeout(() => {
                    isAutoPlay = wasAutoPlay;
                    if (currentAyahs.length > 0) startAyahPlayback(0);
                }, 500);
            }
        }
    }
    
    function nextPage() { 
        if (currentPageNumber < 604) {
            const wasAutoPlay = isAutoPlay;
            if (wasAutoPlay) isAutoPlay = false;
            loadPage(currentPageNumber + 1, false);
            if (wasAutoPlay) {
                setTimeout(() => {
                    isAutoPlay = wasAutoPlay;
                    if (currentAyahs.length > 0) startAyahPlayback(0);
                }, 500);
            }
        }
    }

    function saveReadingPosition() {
        if (currentPageNumber) {
            const savedPosition = { 
                page: currentPageNumber, 
                ayahIndex: currentAyahIndex,
                timestamp: new Date().toISOString()
            };
            localStorage.setItem('savedReadingPosition', JSON.stringify(savedPosition));
            alert(`✓ تم حفظ موقعك في الصفحة ${currentPageNumber}`);
        } else {
            alert("لا يوجد موقع محدد للحفظ");
        }
    }

    function loadSavedPosition() {
        const saved = localStorage.getItem('savedReadingPosition');
        if (saved) {
            try {
                const position = JSON.parse(saved);
                if (position.page) {
                    loadPage(position.page, false);
                    if (position.ayahIndex !== undefined && position.ayahIndex >= 0) {
                        setTimeout(() => {
                            if (position.ayahIndex < currentAyahs.length) {
                                startAyahPlayback(position.ayahIndex);
                            }
                        }, 1000);
                    }
                }
            } catch(e) {
                console.log('خطأ في تحميل الموقع المحفوظ');
            }
        }
    }

  

    function loadFontSettings() {
        const savedSize = localStorage.getItem('quranFontSize');
        const savedFamily = localStorage.getItem('quranFontFamily');
        if (savedSize) currentFontSize = parseInt(savedSize);
        if (savedFamily) currentFontFamily = savedFamily;
        document.getElementById('fontSize').value = currentFontSize;
        document.getElementById('fontFamily').value = currentFontFamily;
        document.getElementById('fontSizeValue').textContent = currentFontSize + 'px';
    }

    function toggleFontSettings() {
        isFontOpen = !isFontOpen;
        document.getElementById('fontContent').style.display = isFontOpen ? 'block' : 'none';
        document.getElementById('collapseIcon').textContent = isFontOpen ? '▲' : '▼';
    }

    // ربط أحداث تغيير الخط
    document.getElementById('fontSize').addEventListener('input', applyFontSettings);
    document.getElementById('fontFamily').addEventListener('change', applyFontSettings);

    // مراقبة انتهاء الصوت للتشغيل التلقائي
    document.addEventListener('DOMContentLoaded', () => {
        if (!document.getElementById('audioPlayer')) {
            const audio = document.createElement('audio');
            audio.id = 'audioPlayer';
            audio.style.display = 'none';
            document.body.appendChild(audio);
        }
        
        loadFontSettings();
        loadSurahList();
        
        const lastPage = parseInt(localStorage.getItem('lastReadPage')) || 1;
        loadPage(lastPage, false);
        loadSavedPosition();

        const audioPlayer = document.getElementById('audioPlayer');
        if (audioPlayer) {
            audioPlayer.addEventListener('ended', () => {
                if (isAutoPlay && currentAyahIndex < currentAyahs.length - 1) {
                    setTimeout(() => startAyahPlayback(currentAyahIndex + 1), 280);
                } else if (isAutoPlay && currentAyahIndex === currentAyahs.length - 1 && currentPageNumber < 604) {
                    const nextPageNum = currentPageNumber + 1;
                    const autoPlayState = isAutoPlay;
                    isAutoPlay = false;
                    loadPage(nextPageNum, false);
                    setTimeout(() => {
                        isAutoPlay = autoPlayState;
                        if (currentAyahs.length > 0) startAyahPlayback(0);
                    }, 500);
                }
            });
        }
    });

    if (typeof closeQuranModal === 'undefined') {
        window.closeQuranModal = function() {
            const modal = document.getElementById('quranModal');
            if (modal) modal.classList.remove('active');
            const audio = document.getElementById('audioPlayer');
            if (audio) audio.pause();
            hideFloatButton();
            if (isAutoPlay) isAutoPlay = false;
        };
    }
</script>