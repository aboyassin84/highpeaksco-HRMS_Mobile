<div class="quran-listen-container">
    <style>
        .quran-listen-container {
            background: rgba(0,0,0,0.3);
            border-radius: 20px;
            padding: 20px;
        }
        .listen-controls {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        .listen-controls select, .listen-controls button {
            background: rgba(0,0,0,0.5);
            border: 1px solid #ffd700;
            padding: 8px 15px;
            border-radius: 25px;
            color: #ffd700;
            cursor: pointer;
        }
        .surah-info {
            text-align: center;
            margin: 20px 0;
            color: #ffd700;
            font-size: 1.2rem;
            padding: 10px;
            background: rgba(255,215,0,0.1);
            border-radius: 25px;
        }
        audio {
            width: 100%;
            border-radius: 50px;
            margin: 15px 0;
        }
        
        @media (max-width: 768px) {
            .quran-listen-container {
                padding: 15px;
                border-radius: 16px;
            }
            .listen-controls {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 8px;
            }
            .listen-controls select:first-child {
                grid-column: span 2;
            }
            .listen-controls button:first-of-type {
                grid-column: span 1;
            }
            .listen-controls select:last-of-type {
                grid-column: span 2;
            }
            .listen-controls button:last-of-type {
                grid-column: span 2;
            }
            .listen-controls select,
            .listen-controls button {
                padding: 10px 12px;
                font-size: 0.85rem;
                width: 100%;
                text-align: center;
            }
            .surah-info {
                margin: 15px 0;
                font-size: 1rem;
                padding: 8px;
            }
            audio {
                width: 100%;
                margin: 12px 0;
            }
            .glow-button {
                padding: 12px;
                font-size: 0.9rem;
                margin-top: 12px !important;
            }
        }
        
        @media (max-width: 480px) {
            .quran-listen-container {
                padding: 12px;
            }
            .listen-controls select,
            .listen-controls button {
                padding: 8px 10px;
                font-size: 0.75rem;
            }
            .surah-info {
                font-size: 0.85rem;
            }
            .glow-button {
                padding: 10px;
                font-size: 0.8rem;
            }
        }
    </style>
    
    <div class="listen-controls">
        <select id="reciterSelect">
            <option value="afs">مشاري راشد العفاسي</option>
            <option value="abs">عبد الباسط عبد الصمد</option>
            <option value="sds">عبد الرحمن السديس</option>
            <option value="mns">محمد صديق المنشاوي</option>
            <option value="hsr">محمود خليل الحصري</option>
            <option value="ghm">سعد الغامدي</option>
        </select>
        <button onclick="loadRandomSurah()">
            <i class="fas fa-random"></i> سورة عشوائية
        </button>
        <select id="surahSelect">
            <option value="">-- اختر سورة --</option>
        </select>
        <button onclick="loadSpecificSurah()">
            <i class="fas fa-search"></i> استمع
        </button>
    </div>
    
    <div class="surah-info" id="surahInfo">
        -- اختر سورة للاستماع --
    </div>
    
    <audio id="audioPlayer" controls>
        <source src="" type="audio/mpeg">
        المتصفح لا يدعم تشغيل الصوت
    </audio>
    
    <button class="glow-button" onclick="markListening()" style="margin-top: 15px; width: 100%;">
        <i class="fas fa-headphones"></i> أهدِ الاستماع (+3 حسنات)
    </button>
</div>

<script>
    let listenSurahNumber = null;
    let listenSurahName = null;
    
    async function loadSurahNames() {
        try {
            const surahSelect = document.getElementById('surahSelect');
            surahSelect.innerHTML = '<option value="">⏳ جاري تحميل السور...</option>';
            
            const response = await fetch('{{ route("api.surah.names") }}');
            const data = await response.json();
            
            if (data.success && data.surahs) {
                surahSelect.innerHTML = '<option value="">-- اختر سورة --</option>';
                data.surahs.forEach(surah => {
                    const option = document.createElement('option');
                    option.value = surah.number;
                    option.textContent = `${surah.number} - ${surah.name}`;
                    surahSelect.appendChild(option);
                });
                console.log('تم تحميل', data.surahs.length, 'سورة');
            } else {
                surahSelect.innerHTML = '<option value="">-- اختر سورة --</option>';
                for(let i = 1; i <= 114; i++) {
                    const option = document.createElement('option');
                    option.value = i;
                    option.textContent = `${i} - سورة`;
                    surahSelect.appendChild(option);
                }
            }
        } catch (error) {
            console.error('خطأ:', error);
            const surahSelect = document.getElementById('surahSelect');
            surahSelect.innerHTML = '<option value="">-- اختر سورة --</option>';
            for(let i = 1; i <= 114; i++) {
                const option = document.createElement('option');
                option.value = i;
                option.textContent = `${i} - سورة`;
                surahSelect.appendChild(option);
            }
        }
    }
    
    function loadAudio(surahNumber) {
        const reciter = document.getElementById('reciterSelect').value;
        const surahNumberPadded = String(surahNumber).padStart(3, '0');
        const audioUrl = `https://server8.mp3quran.net/${reciter}/${surahNumberPadded}.mp3`;
        
        console.log('تشغيل السورة:', audioUrl);
        
        const audioPlayer = document.getElementById('audioPlayer');
        if (audioPlayer) {
            audioPlayer.src = audioUrl;
            audioPlayer.load();
            audioPlayer.play().catch(e => console.log('اضغط على زر التشغيل'));
        }
    }
    
    function loadRandomSurah() {
        const surahInfo = document.getElementById('surahInfo');
        surahInfo.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحميل...';
        
        fetch('{{ route("api.random.surah") }}')
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    listenSurahNumber = data.surah.number;
                    listenSurahName = data.surah.name;
                    document.getElementById('surahInfo').innerHTML = `📖 سورة ${listenSurahName} (${listenSurahNumber})`;
                    loadAudio(listenSurahNumber);
                } else {
                    surahInfo.innerHTML = '❌ خطأ في التحميل';
                }
            })
            .catch(error => {
                console.error('خطأ:', error);
                surahInfo.innerHTML = '❌ فشل الاتصال';
            });
    }
    
    function loadSpecificSurah() {
        const surahNum = document.getElementById('surahSelect').value;
        const surahInfo = document.getElementById('surahInfo');
        
        if (!surahNum) {
            surahInfo.innerHTML = '⚠️ الرجاء اختيار سورة أولاً';
            return;
        }
        
        surahInfo.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التحميل...';
        
        let url = '{{ route("api.surah", ["number" => 1]) }}';
        url = url.replace('/1', '/' + surahNum);
        
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if(data.success) {
                    listenSurahNumber = data.surah.number;
                    listenSurahName = data.surah.name;
                    document.getElementById('surahInfo').innerHTML = `📖  ${listenSurahName} (${listenSurahNumber})`;
                    loadAudio(listenSurahNumber);
                } else {
                    surahInfo.innerHTML = '❌ خطأ في تحميل السورة';
                }
            })
            .catch(error => {
                console.error('خطأ:', error);
                surahInfo.innerHTML = '❌ فشل الاتصال';
            });
    }
    
    document.getElementById('reciterSelect').addEventListener('change', function() {
        if (listenSurahNumber) {
            loadAudio(listenSurahNumber);
        }
    });
    
    function markListening() {
        if(listenSurahNumber) {
            let currentDeeds = parseInt(localStorage.getItem('noor_deeds') || '0');
            currentDeeds += 3;
            localStorage.setItem('noor_deeds', currentDeeds);
            
            if(typeof totalDeeds !== 'undefined') {
                totalDeeds = currentDeeds;
                if(typeof updateUI === 'function') updateUI();
            }
            
            const totalDeedsSpan = document.getElementById('totalDeeds');
            if(totalDeedsSpan) totalDeedsSpan.innerText = currentDeeds;
            
            alert(`✓ +3 حسنات عن الاستماع إلى سورة ${listenSurahName}`);
        } else {
            alert('الرجاء اختيار سورة أولاً');
        }
    }
    
    document.addEventListener('DOMContentLoaded', function() {
        loadSurahNames();
    });
</script>