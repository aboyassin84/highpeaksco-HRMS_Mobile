@extends('layouts.app')

@section('title', 'تقديم طلب')

@section('content')
@php
    $labels = [
        'leave' => 'إجازة',
        'absence' => 'غياب',
        'late' => 'تأخير',
        'early_leave' => 'انصراف مبكر',
        'annual' => 'سنوية',
        'sick' => 'مرضية',
        'unpaid' => 'إجازة بدون مرتب',
        'official' => 'إجازة بدون مرتب',
        'other' => 'أخرى',
        'pending' => 'قيد المراجعة',
        'approved' => 'موافق',
        'rejected' => 'مرفوض',
    ];
    $icons = [
        'leave' => 'fa-umbrella-beach',
        'absence' => 'fa-user-xmark',
        'late' => 'fa-clock',
        'early_leave' => 'fa-door-open',
        'annual' => 'fa-calendar-check',
        'sick' => 'fa-briefcase-medical',
        'unpaid' => 'fa-wallet',
        'official' => 'fa-wallet',
        'other' => 'fa-ellipsis',
    ];
    $thisMonthStart = now()->startOfMonth()->toDateString();
    $currentRequests = $requests->filter(function ($item) use ($thisMonthStart) {
        $created = substr((string) $item->created_at, 0, 10);
        return $created >= $thisMonthStart;
    });
    $previousRequests = $requests->filter(function ($item) use ($thisMonthStart) {
        $created = substr((string) $item->created_at, 0, 10);
        return $created < $thisMonthStart;
    });
@endphp

<style>
    .req-page {
        width: min(520px, 100%);
        margin: 0 auto;
        padding: 8px 0 8px;
        text-align: center;
    }
    .req-hero {
        border-radius: 28px;
        padding: 22px 18px 20px;
        color: #fff;
        margin-bottom: 16px;
        background:
            radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
            linear-gradient(135deg, #0b1220 0%, #1e293b 58%, #0f172a 100%);
        box-shadow: 0 18px 40px rgba(11, 18, 32, .28);
        transition: background .25s ease, box-shadow .25s ease;
    }
    .req-page[data-theme="leave"] .req-hero {
        background: linear-gradient(135deg, #047857, #10b981);
        box-shadow: 0 14px 32px rgba(5, 150, 105, .28);
    }
    .req-page[data-theme="absence"] .req-hero {
        background: linear-gradient(135deg, #d97706, #f59e0b);
        box-shadow: 0 14px 32px rgba(217, 119, 6, .28);
    }
    .req-page[data-theme="late"] .req-hero {
        background: linear-gradient(135deg, #ca8a04, #facc15);
        color: #1f2937;
        box-shadow: 0 14px 32px rgba(202, 138, 4, .28);
    }
    .req-page[data-theme="early_leave"] .req-hero {
        background: linear-gradient(135deg, #2563eb, #60a5fa);
        box-shadow: 0 14px 32px rgba(37, 99, 235, .28);
    }
    .hero-icon {
        width: 58px; height: 58px; margin: 0 auto 10px;
        border-radius: 20px;
        background: rgba(255,255,255,.2);
        display: flex; align-items: center; justify-content: center;
        font-size: 24px;
    }
    .req-hero h1 { font-size: 22px; font-weight: 800; margin: 0 0 6px; }
    .req-hero p { margin: 0; opacity: .92; font-size: 13px; line-height: 1.6; }

    .section-title {
        font-size: 13px;
        font-weight: 800;
        color: #64748b;
        margin: 6px 0 10px;
        letter-spacing: .2px;
    }

    .type-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin: 0 auto 16px;
        max-width: 640px;
    }
    .type-card {
        border: 1px solid #e2e8f0;
        background: #fff;
        border-radius: 16px;
        padding: 12px 6px 10px;
        cursor: pointer;
        min-height: 84px;
        transition: .2s ease;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .04);
    }
    .type-card .icon-wrap {
        width: 46px; height: 46px; margin: 0 auto 8px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        font-size: 20px;
    }
    .type-card span {
        display: block;
        font-size: 13px;
        font-weight: 800;
        color: #334155;
    }
    .type-card[data-type="leave"] .icon-wrap { background: #ecfdf5; color: #059669; }
    .type-card[data-type="absence"] .icon-wrap { background: #fffbeb; color: #d97706; }
    .type-card[data-type="late"] .icon-wrap { background: #fefce8; color: #ca8a04; }
    .type-card[data-type="early_leave"] .icon-wrap { background: #eff6ff; color: #2563eb; }
    .type-card.active[data-type="leave"] { border-color: #059669; background: #ecfdf5; }
    .type-card.active[data-type="absence"] { border-color: #d97706; background: #fffbeb; }
    .type-card.active[data-type="late"] { border-color: #ca8a04; background: #fefce8; }
    .type-card.active[data-type="early_leave"] { border-color: #2563eb; background: #eff6ff; }

    .leave-select-block { margin-bottom: 14px; text-align: right; }
    .leave-select { position: relative; }
    .leave-select-toggle {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 1.5px solid #e2e8f0;
        background: #f8fafc;
        border-radius: 14px;
        padding: 10px 12px;
        cursor: pointer;
        text-align: right;
        font-weight: 800;
        color: #0f172a;
    }
    .leave-select-toggle .chevron { margin-inline-start: auto; color: #94a3b8; font-size: 12px; }
    .leave-select.is-open .leave-select-toggle { border-color: #6366f1; background: #fff; }
    .leave-select-menu {
        position: absolute;
        inset-inline: 0;
        top: calc(100% + 6px);
        z-index: 20;
        background: #fff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 16px 36px rgba(15, 23, 42, .18);
        overflow: hidden;
    }
    .leave-option {
        width: 100%;
        display: flex;
        align-items: center;
        gap: 10px;
        border: 0;
        background: #fff;
        padding: 11px 12px;
        cursor: pointer;
        text-align: right;
        font-weight: 800;
        color: #334155;
        font-size: 14px;
    }
    .leave-option:hover, .leave-option.is-active { background: #f8fafc; }
    .leave-opt-icon {
        width: 34px; height: 34px; border-radius: 11px;
        display: inline-flex; align-items: center; justify-content: center;
        flex-shrink: 0; font-size: 15px;
    }
    .leave-opt-icon.annual { background: #ecfdf5; color: #059669; }
    .leave-opt-icon.sick { background: #fef2f2; color: #dc2626; }
    .leave-opt-icon.unpaid { background: #fff7ed; color: #ea580c; }
    .leave-opt-icon.other { background: #f5f3ff; color: #7c3aed; }

    .req-form {
        background: #fff;
        border-radius: 24px;
        padding: 18px 16px;
        border: 1px solid #eef2f7;
        margin-bottom: 22px;
        text-align: right;
        box-shadow: 0 14px 32px rgba(15, 23, 42, .1);
    }
    .req-form label { font-size: 13px; font-weight: 800; color: #475569; margin-bottom: 6px; display: block; }
    .req-form .form-control {
        border-radius: 14px;
        border-color: #e2e8f0;
        padding: 11px 12px;
        text-align: right;
    }
    .req-submit {
        width: 100%;
        border: 0;
        border-radius: 16px;
        padding: 13px;
        font-weight: 800;
        color: #fff;
        background: #059669;
    }
    .req-page[data-theme="absence"] .req-submit { background: #d97706; }
    .req-page[data-theme="late"] .req-submit { background: #ca8a04; color: #1f2937; }
    .req-page[data-theme="early_leave"] .req-submit { background: #2563eb; }

    .history-wrap { text-align: right; }
    .history-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin: 8px 0 10px;
    }
    .history-head h2 {
        font-size: 15px;
        font-weight: 800;
        margin: 0;
        color: #0f172a;
    }
    .month-chip {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        background: #e2e8f0;
        border-radius: 999px;
        padding: 4px 10px;
        margin: 12px 0 8px;
        display: inline-block;
    }
    .req-item {
        background: #fff;
        border-radius: 18px;
        padding: 14px;
        border: 1px solid #eef2f7;
        margin-bottom: 10px;
        display: flex;
        gap: 12px;
        align-items: flex-start;
        box-shadow: 0 6px 16px rgba(15, 23, 42, .04);
    }
    .req-item .item-icon {
        width: 42px; height: 42px; border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
        font-size: 16px;
    }
    .item-icon.leave { background: #ecfdf5; color: #059669; }
    .item-icon.absence { background: #fffbeb; color: #d97706; }
    .item-icon.late { background: #fefce8; color: #ca8a04; }
    .item-icon.early_leave { background: #eff6ff; color: #2563eb; }
    .req-item .item-body { flex: 1; min-width: 0; }
    .badge-pending { background: #fef3c7; color: #92400e; }
    .badge-approved { background: #d1fae5; color: #065f46; }
    .badge-rejected { background: #fee2e2; color: #991b1b; }
    .empty-history {
        background: #fff;
        border-radius: 18px;
        padding: 18px;
        color: #94a3b8;
        font-size: 13px;
        border: 1px dashed #e2e8f0;
    }
    .alert { border-radius: 16px; text-align: right; }
    @media (min-width: 768px) {
        .type-grid { grid-template-columns: repeat(4, 1fr); }
        .req-hero { padding: 26px 28px; }
        .req-form { padding: 22px 22px; }
    }
</style>

<div class="req-page" id="reqPage" data-theme="{{ old('category', 'leave') }}">
    <div class="req-hero">
        <div class="hero-icon" id="heroIcon"><i class="fas fa-umbrella-beach"></i></div>
        <h1 id="heroTitle">طلب إجازة</h1>
        <p id="heroHint">اختر النوع من المنتصف ثم أكمل التاريخ والسبب.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="section-title">نوع الطلب</div>
    <div class="type-grid">
        <div class="type-card" data-type="leave">
            <div class="icon-wrap"><i class="fas fa-umbrella-beach"></i></div>
            <span>إجازة</span>
        </div>
        <div class="type-card" data-type="absence">
            <div class="icon-wrap"><i class="fas fa-user-xmark"></i></div>
            <span>غياب</span>
        </div>
        <div class="type-card" data-type="late">
            <div class="icon-wrap"><i class="fas fa-clock"></i></div>
            <span>تأخير</span>
        </div>
        <div class="type-card" data-type="early_leave">
            <div class="icon-wrap"><i class="fas fa-door-open"></i></div>
            <span>انصراف مبكر</span>
        </div>
    </div>

    <form method="POST" action="{{ route('employee.requests.store') }}" class="req-form" id="reqForm">
        @csrf
        <input type="hidden" name="category" id="categoryInput" value="{{ old('category', 'leave') }}">
        <input type="hidden" name="leave_type" id="leaveTypeInput" value="{{ old('leave_type') === 'official' ? 'unpaid' : old('leave_type', 'annual') }}">

        <div id="leaveTypeWrap" class="leave-select-block">
            <label class="section-title" style="text-align:right;margin-bottom:8px">نوع الإجازة</label>
            <div class="leave-select" id="leaveSelect">
                <button type="button" class="leave-select-toggle" id="leaveSelectToggle" aria-haspopup="listbox">
                    <span class="leave-opt-icon annual" id="leaveSelectIcon"><i class="fas fa-calendar-check"></i></span>
                    <span id="leaveSelectLabel">سنوية</span>
                    <i class="fas fa-chevron-down chevron"></i>
                </button>
                <div class="leave-select-menu" id="leaveSelectMenu" hidden>
                    <button type="button" class="leave-option" data-leave="annual" data-label="سنوية" data-icon="fa-calendar-check">
                        <span class="leave-opt-icon annual"><i class="fas fa-calendar-check"></i></span>
                        سنوية
                    </button>
                    <button type="button" class="leave-option" data-leave="sick" data-label="مرضية" data-icon="fa-briefcase-medical">
                        <span class="leave-opt-icon sick"><i class="fas fa-briefcase-medical"></i></span>
                        مرضية
                    </button>
                    <button type="button" class="leave-option" data-leave="unpaid" data-label="إجازة بدون مرتب" data-icon="fa-wallet">
                        <span class="leave-opt-icon unpaid"><i class="fas fa-wallet"></i></span>
                        إجازة بدون مرتب
                    </button>
                    <button type="button" class="leave-option" data-leave="other" data-label="أخرى" data-icon="fa-ellipsis">
                        <span class="leave-opt-icon other"><i class="fas fa-ellipsis"></i></span>
                        أخرى
                    </button>
                </div>
            </div>
        </div>

        <div class="row g-2">
            <div class="col-6">
                <label id="startLabel">من تاريخ</label>
                <input type="date" name="start_date" id="startDate" class="form-control" required value="{{ old('start_date') }}">
            </div>
            <div class="col-6" id="endWrap">
                <label>إلى تاريخ</label>
                <input type="date" name="end_date" id="endDate" class="form-control" value="{{ old('end_date') }}">
            </div>
        </div>

        <div class="mt-3" id="timeWrap" style="display:none;">
            <label id="timeLabel">الوقت</label>
            <input type="time" name="request_time" id="requestTime" class="form-control" value="{{ old('request_time') }}">
        </div>

        <div class="mt-3">
            <label>السبب</label>
            <textarea name="reason" class="form-control" rows="3" required minlength="3" placeholder="اكتب السبب باختصار">{{ old('reason') }}</textarea>
        </div>

        <button type="submit" class="req-submit mt-3">إرسال الطلب</button>
    </form>

    <div class="history-wrap">
        <div class="history-head">
            <h2>طلباتي السابقة</h2>
        </div>

        <div class="month-chip">{{ $currentMonthLabel }}</div>
        @forelse ($currentRequests as $item)
            @include('employee.requests.partials.item', ['item' => $item, 'labels' => $labels, 'icons' => $icons])
        @empty
            <div class="empty-history">لا توجد طلبات في هذا الشهر.</div>
        @endforelse

        <div class="month-chip">{{ $previousMonthLabel }}</div>
        @forelse ($previousRequests as $item)
            @include('employee.requests.partials.item', ['item' => $item, 'labels' => $labels, 'icons' => $icons])
        @empty
            <div class="empty-history">لا توجد طلبات في الشهر السابق.</div>
        @endforelse
    </div>
</div>

<script>
(function () {
    const page = document.getElementById('reqPage');
    const categoryInput = document.getElementById('categoryInput');
    const leaveTypeInput = document.getElementById('leaveTypeInput');
    const leaveTypeWrap = document.getElementById('leaveTypeWrap');
    const endWrap = document.getElementById('endWrap');
    const timeWrap = document.getElementById('timeWrap');
    const startDate = document.getElementById('startDate');
    const endDate = document.getElementById('endDate');
    const timeInput = document.getElementById('requestTime');
    const startLabel = document.getElementById('startLabel');
    const timeLabel = document.getElementById('timeLabel');
    const heroTitle = document.getElementById('heroTitle');
    const heroHint = document.getElementById('heroHint');
    const heroIcon = document.getElementById('heroIcon');

    const meta = {
        leave: { title: 'طلب إجازة', hint: 'اختر نوع الإجازة من المنتصف، ثم حدد المدة من الغد.', icon: 'fas fa-umbrella-beach', range: true, time: false, min: 'tomorrow' },
        absence: { title: 'طلب غياب', hint: 'حدد أيام الغياب من الغد فصاعداً والسبب.', icon: 'fas fa-user-xmark', range: true, time: false, min: 'tomorrow' },
        late: { title: 'طلب تأخير', hint: 'تاريخ اليوم أو لاحق، مع وقت الحضور المتوقع.', icon: 'fas fa-clock', range: false, time: true, min: 'today', timeText: 'وقت الحضور المتوقع' },
        early_leave: { title: 'طلب انصراف مبكر', hint: 'تاريخ اليوم أو لاحق، مع وقت الانصراف.', icon: 'fas fa-door-open', range: false, time: true, min: 'today', timeText: 'وقت الانصراف' }
    };

    function ymd(d) {
        const z = function (n) { return String(n).padStart(2, '0'); };
        return d.getFullYear() + '-' + z(d.getMonth() + 1) + '-' + z(d.getDate());
    }
    const today = ymd(new Date());
    const tomorrowDate = new Date();
    tomorrowDate.setDate(tomorrowDate.getDate() + 1);
    const tomorrow = ymd(tomorrowDate);

    const leaveSelect = document.getElementById('leaveSelect');
    const leaveSelectToggle = document.getElementById('leaveSelectToggle');
    const leaveSelectMenu = document.getElementById('leaveSelectMenu');
    const leaveSelectIcon = document.getElementById('leaveSelectIcon');
    const leaveSelectLabel = document.getElementById('leaveSelectLabel');

    function applyLeave(type) {
        if (type === 'official') {
            type = 'unpaid';
        }
        leaveTypeInput.value = type;
        const option = document.querySelector('.leave-option[data-leave="' + type + '"]');
        if (option) {
            leaveSelectLabel.textContent = option.dataset.label;
            leaveSelectIcon.className = 'leave-opt-icon ' + type;
            leaveSelectIcon.innerHTML = '<i class="fas ' + option.dataset.icon + '"></i>';
        }
        document.querySelectorAll('.leave-option').forEach(function (btn) {
            btn.classList.toggle('is-active', btn.dataset.leave === type);
        });
        leaveSelect.classList.remove('is-open');
        leaveSelectMenu.hidden = true;
    }

    function apply(type) {
        const m = meta[type] || meta.leave;
        page.dataset.theme = type;
        categoryInput.value = type;
        heroTitle.textContent = m.title;
        heroHint.textContent = m.hint;
        heroIcon.innerHTML = '<i class="' + m.icon + '"></i>';
        leaveTypeWrap.style.display = type === 'leave' ? '' : 'none';
        endWrap.style.display = m.range ? '' : 'none';
        timeWrap.style.display = m.time ? '' : 'none';
        startLabel.textContent = m.range ? 'من تاريخ' : 'التاريخ';
        if (m.time) timeLabel.textContent = m.timeText;
        const min = m.min === 'tomorrow' ? tomorrow : today;
        startDate.min = min;
        endDate.min = min;
        if (startDate.value && startDate.value < min) startDate.value = min;
        endDate.required = m.range;
        timeInput.required = m.time;
        document.querySelectorAll('.type-card').forEach(function (card) {
            card.classList.toggle('active', card.dataset.type === type);
        });
    }

    document.querySelectorAll('.type-card').forEach(function (card) {
        card.addEventListener('click', function () { apply(card.dataset.type); });
    });
    leaveSelectToggle.addEventListener('click', function (event) {
        event.preventDefault();
        const open = leaveSelectMenu.hidden;
        leaveSelectMenu.hidden = !open;
        leaveSelect.classList.toggle('is-open', open);
    });
    document.querySelectorAll('.leave-option').forEach(function (btn) {
        btn.addEventListener('click', function () { applyLeave(btn.dataset.leave); });
    });
    document.addEventListener('click', function (event) {
        if (!leaveSelect.contains(event.target)) {
            leaveSelect.classList.remove('is-open');
            leaveSelectMenu.hidden = true;
        }
    });
    startDate.addEventListener('change', function () {
        if (endDate.value && endDate.value < startDate.value) endDate.value = startDate.value;
        endDate.min = startDate.value || endDate.min;
    });

    apply(categoryInput.value || 'leave');
    applyLeave(leaveTypeInput.value || 'annual');
})();
</script>
@endsection
