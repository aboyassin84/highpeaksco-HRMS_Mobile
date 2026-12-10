{{-- partials/deceased-prayers.blade.php --}}

<style>
    .prayer-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.9);
        backdrop-filter: blur(24px);
        z-index: 10000;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        visibility: hidden;
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .prayer-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .prayer-modal-content {
        background: linear-gradient(145deg, #1a2a3a, #0f1925);
        border: 1px solid rgba(255, 215, 0, 0.25);
        border-radius: 48px;
        padding: 20px 24px 28px;
        max-width: 400px;
        width: 88%;
        text-align: center;
        transform: scale(0.9) translateY(40px);
        transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5), 0 0 0 1px rgba(255, 215, 0, 0.15);
        position: relative;
    }
    
    .prayer-modal-overlay.active .prayer-modal-content {
        transform: scale(1) translateY(0);
    }
    
    /* زخرفة خلفية */
    .prayer-modal-content::before {
        content: "";
        position: absolute;
        top: -2px;
        left: -2px;
        right: -2px;
        bottom: -2px;
        background: linear-gradient(135deg, rgba(255,215,0,0.2), transparent, rgba(255,215,0,0.1));
        border-radius: 50px;
        z-index: -1;
        pointer-events: none;
    }
    
    /* أيقونة الدعاء المتحركة */
    .modal-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.25), rgba(255, 140, 0, 0.15));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
        border: 1px solid rgba(255, 215, 0, 0.4);
        animation: iconPulse 2s ease-in-out infinite;
    }
    
    @keyframes iconPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(255,215,0,0.2); }
        50% { transform: scale(1.05); box-shadow: 0 0 0 8px rgba(255,215,0,0); }
    }
    
    .modal-icon i {
        font-size: 34px;
        color: #ffd700;
    }
    
    .prayer-modal-content h3 {
        color: #ffd700;
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 4px;
        letter-spacing: 1px;
    }
    
    .modal-subtitle {
        font-size: 11px;
        color: rgba(255, 255, 255, 0.45);
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }
    
    .modal-subtitle span {
        width: 40px;
        height: 1px;
        background: rgba(255, 215, 0, 0.3);
    }
    
    /* اسم المتوفى بتصميم مميز */
    .deceased-name {
        font-size: 18px;
        font-weight: 700;
        margin: 12px 0;
        color: #ffcc33;
        background: linear-gradient(135deg, rgba(255, 215, 0, 0.15), rgba(255, 140, 0, 0.08));
        display: inline-block;
        padding: 6px 22px;
        border-radius: 60px;
        letter-spacing: 0.5px;
        border: 1px solid rgba(255, 215, 0, 0.25);
    }
    
    .deceased-name i {
        margin-left: 8px;
        font-size: 13px;
    }
    
    /* نص الدعاء بتصميم مميز */
    .prayer-text {
        font-size: 16px;
        line-height: 1.85;
        margin: 18px 0;
        font-weight: 500;
        background: rgba(0, 0, 0, 0.4);
        padding: 18px 16px;
        border-radius: 28px;
        position: relative;
        color: #f5f5f5;
        border: 1px solid rgba(255, 215, 0, 0.12);
    }
    
    .prayer-text::before {
    content: "";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    top: -12px;
    right: 15px;
    font-size: 20px;
    color: rgba(255, 215, 0, 0.3);
    background: #0f1925;
    padding: 0 8px;
}

.prayer-text::after {
    content: "";
    font-family: "Font Awesome 6 Free";
    font-weight: 900;
    position: absolute;
    bottom: -12px;
    left: 15px;
    font-size: 20px;
    color: rgba(255, 215, 0, 0.3);
    background: #0f1925;
    padding: 0 8px;
    transform: rotate(180deg);
}
    
    /* أزرار المودال */
    .modal-buttons {
        display: flex;
        gap: 12px;
        justify-content: center;
        margin-top: 12px;
    }
    
    .btn-reload {
        background: rgba(255, 255, 255, 0.06);
        border: 1px solid rgba(255, 215, 0, 0.3);
        padding: 10px 20px;
        border-radius: 60px;
        color: #ffd700;
        font-weight: 600;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-reload:hover {
        background: rgba(255, 215, 0, 0.15);
        border-color: #ffd700;
        transform: translateY(-2px);
    }
    
    .btn-close {
        background: linear-gradient(135deg, #ffd700, #ffaa00);
        border: none;
        padding: 10px 26px;
        border-radius: 60px;
        color: #0a0a0a;
        font-weight: 700;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .btn-close:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 20px rgba(255, 215, 0, 0.35);
    }
    
    /* شارة الأجر */
    .reward-badge {
        margin-top: 14px;
        font-size: 11px;
        color: rgba(255, 255, 255, 0.45);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: rgba(255, 215, 0, 0.06);
        width: fit-content;
        margin-left: auto;
        margin-right: auto;
        padding: 4px 14px;
        border-radius: 50px;
    }
    
    .reward-badge i {
        font-size: 10px;
        color: #ffd700;
    }
    
    /* زر الإغلاق */
    .close-icon {
        position: absolute;
        top: 14px;
        left: 16px;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 50%;
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.25s;
        color: rgba(255, 255, 255, 0.6);
        font-size: 13px;
    }
    
    .close-icon:hover {
        background: rgba(255, 215, 0, 0.2);
        color: #ffd700;
        transform: rotate(90deg);
    }
    
    /* ========== تحسينات الموبايل ========== */
    @media (max-width: 768px) {
        .prayer-modal-content {
            padding: 18px 20px 22px;
            max-width: 340px;
            border-radius: 40px;
        }
        
        .modal-icon {
            width: 55px;
            height: 55px;
            margin: 0 auto 10px;
        }
        
        .modal-icon i {
            font-size: 26px;
        }
        
        .prayer-modal-content h3 {
            font-size: 18px;
        }
        
        .modal-subtitle {
            font-size: 9px;
            margin-bottom: 12px;
        }
        
        .deceased-name {
            font-size: 15px;
            padding: 5px 16px;
        }
        
        .prayer-text {
            font-size: 14px;
            padding: 14px 12px;
            margin: 14px 0;
        }
        
        .prayer-text::before,
        .prayer-text::after {
            font-size: 16px;
        }
        
        .modal-buttons {
            gap: 10px;
        }
        
        .btn-reload {
            padding: 8px 16px;
            font-size: 12px;
        }
        
        .btn-close {
            padding: 8px 22px;
            font-size: 12px;
        }
        
        .reward-badge {
            font-size: 10px;
            margin-top: 12px;
        }
        
        .close-icon {
            width: 28px;
            height: 28px;
            top: 12px;
            left: 14px;
            font-size: 12px;
        }
    }
    
    @media (max-width: 400px) {
        .prayer-modal-content {
            padding: 14px 16px 18px;
            max-width: 300px;
        }
        
        .modal-icon {
            width: 48px;
            height: 48px;
        }
        
        .modal-icon i {
            font-size: 22px;
        }
        
        .prayer-modal-content h3 {
            font-size: 16px;
        }
        
        .deceased-name {
            font-size: 13px;
            padding: 4px 14px;
        }
        
        .prayer-text {
            font-size: 13px;
            padding: 12px 10px;
        }
        
        .btn-reload {
            padding: 6px 14px;
            font-size: 11px;
        }
        
        .btn-close {
            padding: 6px 18px;
            font-size: 11px;
        }
    }
</style>

<!-- المودال -->
<div id="prayerModal" class="prayer-modal-overlay">
    <div class="prayer-modal-content">
        <div class="close-icon" onclick="closePrayerModal()">
            <i class="fas fa-times"></i>
        </div>
        
        <div class="modal-icon">
            <i class="fas fa-hands-praying"></i>
        </div>
        
        <h3>صدقة جارية</h3>
        
        <div class="modal-subtitle">
            <span></span>
            <i class="fas fa-star-of-life" style="font-size: 9px;"></i>
            <span></span>
        </div>
        
        <div class="deceased-name" id="modalDeceasedName">
            <i class="fas fa-user"></i> جاري التحميل...
        </div>
        
        <div class="prayer-text" id="modalPrayerText">
            ...
        </div>
        
        <div class="modal-buttons">
            <button class="btn-reload" onclick="reloadPrayer()">
                <i class="fas fa-sync-alt"></i> دعاء آخر
            </button>
            <button class="btn-close" onclick="closePrayerModal()">
                <i class="fas fa-check"></i> آمين
            </button>
        </div>
        
        <div class="reward-badge">
            <i class="fas fa-seedling"></i>
            <span>اللهم تقبل منا الدعاء 🤲</span>
        </div>
    </div>
</div>

<script>
    let modalInterval = null;
    let allPrayers = [];
    
    // جلب كل الأدعية من قاعدة البيانات مباشرة
    async function loadAllPrayers() {
        try {
            // طريقة مباشرة باستخدام البيانات من Blade
            allPrayers = @json(\App\Models\DeceasedPrayer::where('is_active', 1)->get());
            
            if (allPrayers && allPrayers.length > 0) {
                console.log('تم تحميل', allPrayers.length, 'دعاء');
                return true;
            } else {
                console.log('لا توجد أدعية في قاعدة البيانات');
                // بيانات افتراضية
                allPrayers = [
                    {
                        deceased_name: 'المسلمين',
                        gender: 'male',
                        prayer_text: 'اللهم اغفر للمسلمين والمسلمات الأحياء منهم والأموات'
                    },
                    {
                        deceased_name: 'المؤمنين',
                        gender: 'male',
                        prayer_text: 'اللهم ارحم موتانا وموتى المسلمين'
                    }
                ];
                return true;
            }
        } catch(e) {
            console.error('خطأ في تحميل الأدعية:', e);
            return false;
        }
    }
    
    // الحصول على دعاء عشوائي
    function getRandomPrayer() {
        if (allPrayers.length === 0) {
            return {
                deceased_name: 'المتوفين',
                gender: 'male',
                prayer_text: 'اللهم اغفر لهم وارحمهم وأدخلهم فسيح جناتك'
            };
        }
        
        const randomIndex = Math.floor(Math.random() * allPrayers.length);
        return allPrayers[randomIndex];
    }
    
    // عرض الدعاء في المودال
    function displayPrayer(prayer) {
        const pronoun = prayer.gender === 'male' ? 'رحمه الله' : 'رحمها الله';
        
        document.getElementById('modalDeceasedName').innerHTML = 
            `<i class="fas fa-user"></i> ${prayer.deceased_name} ${pronoun}`;
        document.getElementById('modalPrayerText').innerHTML = 
            prayer.prayer_text;
        
        return true;
    }
    
    // عرض المودال
    async function showPrayerModal() {
        if (allPrayers.length === 0) {
            await loadAllPrayers();
        }
        
        const prayer = getRandomPrayer();
        displayPrayer(prayer);
        document.getElementById('prayerModal').classList.add('active');
        addGoodDeed();
    }
    
    // إعادة تحميل دعاء آخر
    async function reloadPrayer() {
        const btn = document.querySelector('.btn-reload');
        btn.style.opacity = '0.7';
        btn.disabled = true;
        
        const prayer = getRandomPrayer();
        displayPrayer(prayer);
        
        btn.style.opacity = '1';
        btn.disabled = false;
    }
    
    // إغلاق المودال
    function closePrayerModal() {
        document.getElementById('prayerModal').classList.remove('active');
    }
    
    // إضافة حسنة
    function addGoodDeed() {
        let url = '/Sadaqa-Garya/add-deed';
        if (!window.location.href.includes('/Sadaqa-Garya/')) {
            url = '{{ route("add.deed") }}';
        }
        
        fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ points: 1 })
        }).catch(console.error);
    }
    
    // بدء ظهور المودال
    function startPrayerModals() {
        if (modalInterval) clearInterval(modalInterval);
        
        // أول مرة بعد 10 ثواني
        setTimeout(() => {
            showPrayerModal();
        }, 10000);
        
        // كل 150 ثانية (2.5 دقيقة)
        modalInterval = setInterval(() => {
            showPrayerModal();
        }, 150000);
    } 
    
    // تشغيل عند تحميل الصفحة
    document.addEventListener('DOMContentLoaded', async () => {
        await loadAllPrayers();
        console.log('تم تحميل الصفحة - عدد الأدعية:', allPrayers.length);
        startPrayerModals();
    });
</script>