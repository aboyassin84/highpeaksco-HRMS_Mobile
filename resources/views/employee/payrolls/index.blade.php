@extends('layouts.app')

@section('title', 'مرتباتي')

@section('content')
<style>
    body { background: #eef1f6 !important; }
    .pay-page {
        width: min(980px, calc(100% - 20px));
        margin: 0 auto;
        padding: 10px 0 28px;
        font-family: Tahoma, 'Segoe UI', sans-serif;
    }
    .pay-top {
        background:
            radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
            linear-gradient(135deg, #0b1220 0%, #1e293b 58%, #0f172a 100%);
        color: #fff;
        border-radius: 28px;
        padding: 20px 18px 18px;
        margin-bottom: 14px;
        box-shadow: 0 18px 40px rgba(11, 18, 32, .28);
        display: grid;
        gap: 14px;
    }
    .pay-kicker {
        margin: 0 0 4px;
        color: #c9a84c;
        font-size: .72rem;
        font-weight: 800;
        letter-spacing: .8px;
    }
    .pay-top h1 { margin: 0; font-size: 1.45rem; font-weight: 800; }
    .pay-top .pay-sub { margin: 6px 0 0; color: rgba(255,255,255,.78); font-size: .85rem; }
    .pay-month {
        background: rgba(255,255,255,.08);
        border: 1px solid rgba(201,168,76,.28);
        border-radius: 18px;
        padding: 10px;
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
        align-items: center;
    }
    .pay-month select {
        width: 100%;
        border: 0;
        border-radius: 12px;
        padding: 11px 12px;
        font-weight: 800;
        font-size: .9rem;
        background: #fff;
        color: #0f172a;
    }
    .pay-month button {
        border: 0;
        border-radius: 12px;
        padding: 11px 16px;
        font-weight: 800;
        color: #0b1220;
        background: linear-gradient(135deg, #e8c872, #c9a84c);
        white-space: nowrap;
    }

    .slip {
        background: #fff;
        border-radius: 28px;
        overflow: hidden;
        box-shadow: 0 16px 40px rgba(15, 23, 42, .12);
        border: 1px solid rgba(15, 23, 42, .05);
    }
    .slip-net {
        background:
            linear-gradient(180deg, rgba(201,168,76,.12), transparent 70%),
            #fff;
        text-align: center;
        padding: 22px 16px 8px;
        position: relative;
    }
    .slip-net::after {
        content: '';
        display: block;
        height: 14px;
        margin-top: 16px;
        background:
            radial-gradient(circle at 10px 0, transparent 10px, #eef1f6 11px) 0 0 / 20px 14px repeat-x;
    }
    .badge-status {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: .72rem;
        font-weight: 800;
        padding: 6px 12px;
        border-radius: 999px;
        margin-bottom: 10px;
    }
    .badge-status.approved { background: #dcfce7; color: #166534; }
    .badge-status.pending { background: #fef3c7; color: #92400e; }
    .net-label { font-size: .78rem; font-weight: 800; color: #64748b; }
    .net-value {
        font-size: clamp(1.8rem, 6vw, 2.6rem);
        font-weight: 900;
        color: #0b1220;
        line-height: 1.15;
        margin: 4px 0;
        letter-spacing: -.5px;
    }
    .net-currency { color: #c9a84c; font-weight: 800; font-size: .9rem; }
    .net-conversion { margin-top: 4px; color: #64748b; font-size: .78rem; font-weight: 700; }
    .slip-meta { font-size: .75rem; color: #94a3b8; margin-top: 6px; }
    .meal-payout {
        margin: 14px auto 0;
        padding: 10px 14px;
        max-width: 280px;
        border-radius: 16px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }
    .meal-payout .net-label { margin-bottom: 4px; }
    .meal-payout-value { font-size: 1.15rem; font-weight: 800; color: #166534; }

    .slip-body { padding: 6px 16px 20px; }
    .stat-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
        margin-bottom: 14px;
    }
    .stat-box {
        background: #f8fafc;
        border-radius: 16px;
        padding: 12px 8px;
        text-align: center;
        border: 1px solid #eef2f7;
    }
    .stat-box b { display: block; font-size: 1.15rem; color: #0f172a; }
    .stat-box span { font-size: .68rem; color: #64748b; font-weight: 700; }
    .stat-box.good b { color: #047857; }
    .stat-box.bad b { color: #b91c1c; }
    .stat-box.gold b { color: #b45309; }

    .split {
        display: grid;
        gap: 12px;
        margin-bottom: 14px;
    }
    .split-col {
        border-radius: 20px;
        padding: 14px 12px;
        border: 1px solid #eef2f7;
    }
    .split-col.earn { background: linear-gradient(180deg, #f0fdf4, #fff); }
    .split-col.cut { background: linear-gradient(180deg, #fef2f2, #fff); }
    .split-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-weight: 800;
        font-size: .88rem;
        margin-bottom: 10px;
    }
    .split-col.earn .split-head { color: #047857; }
    .split-col.cut .split-head { color: #b91c1c; }
    .line {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 1px dashed #e2e8f0;
        font-size: .82rem;
    }
    .line:last-child { border-bottom: 0; }
    .line .name { color: #334155; font-weight: 700; }
    .line .meta { display: block; color: #94a3b8; font-size: .68rem; font-weight: 600; margin-top: 2px; }
    .line .amt { font-weight: 900; white-space: nowrap; }
    .line .amt.plus { color: #047857; }
    .line .amt.minus { color: #b91c1c; }
    .empty-mini { font-size: .78rem; color: #94a3b8; text-align: center; padding: 8px 0; }

    .section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: .86rem;
        font-weight: 800;
        color: #0f172a;
        margin: 16px 0 8px;
    }
    .section-title i { color: #c9a84c; }
    .detail-card {
        background: #f8fafc;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid #eef2f7;
        margin-bottom: 10px;
    }

    .empty-card, .load-card {
        background: #fff;
        border-radius: 24px;
        padding: 42px 16px;
        text-align: center;
        color: #64748b;
        box-shadow: 0 12px 28px rgba(15,23,42,.08);
    }
    .empty-card i { font-size: 2rem; color: #c9a84c; margin-bottom: 8px; }
    .loading-spinner {
        width: 36px; height: 36px; border: 3px solid #e2e8f0; border-top-color: #c9a84c;
        border-radius: 50%; margin: 0 auto 10px; animation: spin .8s linear infinite;
    }
    @keyframes spin { to { transform: rotate(360deg); } }

    @media (min-width: 768px) {
        .pay-top {
            grid-template-columns: 1.2fr .8fr;
            align-items: center;
            padding: 26px 28px;
        }
        .pay-top h1 { font-size: 1.8rem; }
        .split { grid-template-columns: 1fr 1fr; }
        .slip-body { padding: 8px 24px 28px; }
        .slip-net { padding-top: 28px; }
        .stat-row { grid-template-columns: repeat(4, 1fr); }
    }
    @media (max-width: 420px) {
        .pay-month { grid-template-columns: 1fr; }
        .stat-row { grid-template-columns: 1fr 1fr; }
        .pay-page { width: calc(100% - 12px); }
    }
</style>

<div class="pay-page">
    <div class="pay-top">
        <div>
            <p class="pay-kicker">كشف الراتب</p>
            <h1>مرتباتي</h1>
            <p class="pay-sub">{{ $employee->name }} · {{ $employee->project_name ?? 'بدون مشروع' }}</p>
        </div>
        <div class="pay-month">
            <select id="monthSelect">
                @foreach($availableMonths as $month)
                    <option value="{{ $month->month }}" {{ $selectedMonth == $month->month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($month->month)->translatedFormat('F Y') }}
                        {{ $month->type == 'approved' ? '— معتمد' : '— للمراجعة' }}
                    </option>
                @endforeach
            </select>
            <button id="loadPayrollBtn" type="button">عرض الشهر</button>
        </div>
    </div>

    <div id="payrollContainer">
        @if($payrollData)
            @include('employee.payrolls.partials.card')
        @elseif($availableMonths->isEmpty())
            <div class="empty-card">
                <div><i class="fas fa-file-invoice-dollar"></i></div>
                <div>لا توجد مرتبات ظاهرة حالياً</div>
            </div>
        @endif
    </div>

    <div id="loadingIndicator" class="d-none">
        <div class="load-card">
            <div class="loading-spinner"></div>
            <div>جاري تحميل كشف الراتب...</div>
        </div>
    </div>
</div>

<script>
    (function () {
        const btn = document.getElementById('loadPayrollBtn');
        const select = document.getElementById('monthSelect');
        if (!btn || !select) return;

        function loadMonth() {
            const month = select.value;
            const container = document.getElementById('payrollContainer');
            const loading = document.getElementById('loadingIndicator');
            loading.classList.remove('d-none');
            container.innerHTML = '';

            fetch('{{ route("employee.payrolls.get-data") }}?month=' + encodeURIComponent(month), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    loading.classList.add('d-none');
                    if (data.success && data.html) {
                        container.innerHTML = data.html;
                    } else {
                        container.innerHTML = '<div class="empty-card">لا توجد بيانات لهذا الشهر</div>';
                    }
                })
                .catch(function () {
                    loading.classList.add('d-none');
                    container.innerHTML = '<div class="empty-card">حدث خطأ أثناء التحميل</div>';
                });
        }

        btn.addEventListener('click', loadMonth);
        select.addEventListener('change', loadMonth);
    })();
</script>
@endsection
