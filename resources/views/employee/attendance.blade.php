{{-- resources/views/employee/attendance.blade.php --}}
@extends('layouts.app')

@section('title', 'سجل الحضور')

@section('content')
<style>
    .month-card {
        background: #fff;
        border-radius: 18px;
        margin-bottom: 10px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, .08);
        overflow: hidden;
        border: 1px solid rgba(15, 23, 42, .05);
    }

    .month-header {
        padding: 14px;
        cursor: pointer;
    }

    .month-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        margin-bottom: 12px;
    }

    .month-name {
        font-size: 0.98rem;
        font-weight: 800;
        color: #1e1b4b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .month-name i { color: #c9a84c; }

    .chevron-icon {
        color: #94a3b8;
        transition: transform 0.25s ease;
    }

    .chevron-icon.rotated { transform: rotate(180deg); }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 8px;
    }

    .stat-item {
        text-align: center;
        padding: 10px 4px 8px;
        border-radius: 14px;
        min-width: 0;
    }

    .stat-number {
        font-size: 1.15rem;
        font-weight: 800;
        line-height: 1.1;
    }

    .stat-label {
        font-size: 0.68rem;
        color: #64748b;
        margin-top: 4px;
        font-weight: 700;
        white-space: nowrap;
    }

    .present-stat { background: #ecfdf5; }
    .present-stat .stat-number { color: #047857; }
    .late-stat { background: #fff7ed; }
    .late-stat .stat-number { color: #c2410c; }
    .early-stat { background: #eff6ff; }
    .early-stat .stat-number { color: #1d4ed8; }
    .absent-stat { background: #fef2f2; }
    .absent-stat .stat-number { color: #b91c1c; }
    .leave-stat { background: #f5f3ff; }
    .leave-stat .stat-number { color: #6d28d9; }
    .empty-stat { background: #f1f5f9; }
    .empty-stat .stat-number { color: #475569; }

    .progress-container { margin-top: 12px; }
    .progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 0.75rem;
        margin-bottom: 6px;
        color: #475569;
        font-weight: 700;
    }
    .progress-bar-custom {
        height: 8px;
        background: #e2e8f0;
        border-radius: 999px;
        overflow: hidden;
    }
    .progress-fill {
        height: 100%;
        background: linear-gradient(90deg, #22c55e, #c9a84c);
        border-radius: 999px;
    }

    .days-wrap {
        background: #f8fafc;
        padding: 8px;
        display: grid;
        gap: 8px;
    }

    .day-row {
        display: grid;
        grid-template-columns: 1fr auto;
        gap: 8px;
        align-items: center;
        padding: 12px;
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 1px 0 rgba(15, 23, 42, 0.04);
    }

    .day-main {
        min-width: 0;
    }

    .day-top {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        align-items: baseline;
        margin-bottom: 8px;
    }

    .day-num { font-weight: 800; font-size: 0.92rem; color: #0f172a; }
    .day-name { font-size: 0.75rem; color: #64748b; font-weight: 600; }

    .times {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .time-box {
        background: #f8fafc;
        border-radius: 12px;
        padding: 6px 8px;
        text-align: center;
    }

    .time-label { font-size: 0.65rem; color: #94a3b8; font-weight: 700; }
    .time-value { font-weight: 800; font-size: 0.88rem; color: #1e293b; }

    .status-col {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
        min-width: 92px;
    }

    .status-badge {
        font-size: 0.72rem;
        padding: 5px 8px;
        border-radius: 999px;
        font-weight: 800;
        white-space: nowrap;
    }

    .status-present { background: #d1fae5; color: #047857; }
    .status-late { background: #ffedd5; color: #c2410c; }
    .status-absent { background: #fee2e2; color: #b91c1c; }
    .status-leave { background: #ede9fe; color: #6d28d9; }
    .status-early { background: #dbeafe; color: #1d4ed8; }
    .status-empty { background: #e2e8f0; color: #475569; }
    .status-weekend { background: #f1f5f9; color: #334155; }

    .late-warning, .early-warning {
        font-size: 0.68rem;
        font-weight: 700;
    }
    .late-warning { color: #c2410c; }
    .early-warning { color: #1d4ed8; }

    @media (max-width: 380px) {
        .stats-grid { grid-template-columns: repeat(2, 1fr); }
        .day-row { grid-template-columns: 1fr; }
        .status-col { flex-direction: row; justify-content: space-between; align-items: center; min-width: 0; }
    }
    @media (min-width: 768px) {
        .days-wrap { grid-template-columns: 1fr 1fr; }
        .month-header { padding: 18px 20px; }
    }
</style>

<div class="hp-page">
    <div class="hp-hero">
        <p class="hp-kicker">سجل العمل</p>
        <h1>الحضور والانصراف</h1>
        <p>الجمعة لا تُعرض. الأيام بدون سجل تخفض نسبة الحضور</p>
    </div>

    @foreach($monthsData as $index => $month)
    <div class="month-card">
        <div class="month-header" onclick="toggleMonth({{ $index }})">
            <div class="month-title">
                <span class="month-name"><i class="fas fa-calendar-alt"></i> {{ $month['month_name'] }}</span>
                <i class="fas fa-chevron-down chevron-icon {{ $index === 0 ? 'rotated' : '' }}" id="icon-{{ $index }}"></i>
            </div>

            <div class="stats-grid">
                <div class="stat-item present-stat">
                    <div class="stat-number">{{ $month['stats']['present'] }}</div>
                    <div class="stat-label">حضور</div>
                </div>
                <div class="stat-item late-stat">
                    <div class="stat-number">{{ $month['stats']['late'] }}</div>
                    <div class="stat-label">تأخير</div>
                </div>
                <div class="stat-item early-stat">
                    <div class="stat-number">{{ $month['stats']['early_leave'] }}</div>
                    <div class="stat-label">انصراف مبكر</div>
                </div>
                <div class="stat-item absent-stat">
                    <div class="stat-number">{{ $month['stats']['absent'] }}</div>
                    <div class="stat-label">غياب</div>
                </div>
                <div class="stat-item leave-stat">
                    <div class="stat-number">{{ $month['stats']['leave'] }}</div>
                    <div class="stat-label">إجازات</div>
                </div>
                <div class="stat-item empty-stat">
                    <div class="stat-number">{{ $month['stats']['no_record'] }}</div>
                    <div class="stat-label">بدون سجل</div>
                </div>
            </div>

            <div class="progress-container">
                <div class="progress-label">
                    <span>نسبة الحضور</span>
                    <span>{{ $month['stats']['attendance_rate'] }}%</span>
                </div>
                <div class="progress-bar-custom">
                    <div class="progress-fill" style="width: {{ min(100, $month['stats']['attendance_rate']) }}%"></div>
                </div>
            </div>
        </div>

        <div class="collapse {{ $index === 0 ? 'show' : '' }}" id="collapse-{{ $index }}">
            <div class="days-wrap">
                @forelse($month['attendances'] as $att)
                @php
                    $statusBadge = match($att['status']) {
                        'present' => 'status-present',
                        'late' => 'status-late',
                        'early_leave' => 'status-early',
                        'absent' => 'status-absent',
                        'leave', 'sick_leave', 'unpaid_leave' => 'status-leave',
                        'weekend', 'holiday' => 'status-weekend',
                        default => 'status-empty'
                    };
                    $statusText = match($att['status']) {
                        'present' => 'حاضر',
                        'late' => 'متأخر',
                        'early_leave' => 'انصراف مبكر',
                        'absent' => 'غائب',
                        'leave' => 'إجازة',
                        'sick_leave' => 'إجازة مرضية',
                        'unpaid_leave' => 'بدون راتب',
                        'no_record' => 'بدون سجل',
                        'weekend' => 'جمعة',
                        'holiday' => 'عطلة',
                        default => $att['status']
                    };
                @endphp
                <div class="day-row">
                    <div class="day-main">
                        <div class="day-top">
                            <span class="day-num">{{ $att['date'] }}</span>
                            <span class="day-name">{{ $att['day_name'] }}</span>
                        </div>
                        <div class="times">
                            <div class="time-box">
                                <div class="time-label">حضور</div>
                                <div class="time-value">{{ $att['check_in'] }}</div>
                            </div>
                            <div class="time-box">
                                <div class="time-label">انصراف</div>
                                <div class="time-value">{{ $att['check_out'] }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="status-col">
                        <span class="status-badge {{ $statusBadge }}">{{ $statusText }}</span>
                        @if($att['late_minutes'] > 0)
                            <div class="late-warning">تأخير {{ $att['late_minutes'] }} د</div>
                        @endif
                        @if($att['early_leave_minutes'] > 0)
                            <div class="early-warning">مبكر {{ $att['early_leave_minutes'] }} د</div>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted small">لا توجد أيام عمل في هذا الشهر</div>
                @endforelse
            </div>
        </div>
    </div>
    @endforeach
</div>

<script>
function toggleMonth(index) {
    const collapse = document.getElementById('collapse-' + index);
    const icon = document.getElementById('icon-' + index);
    collapse.classList.toggle('show');
    icon.classList.toggle('rotated');
}
</script>
@endsection
