@php
    $currency   = $payrollData->currency ?? 'LYD';
    $penalties  = $payrollData->penalties_details ?? [];
    $bonuses    = $payrollData->bonuses_details ?? [];
    $allowances = $payrollData->allowances_details ?? [];
    $advances   = $payrollData->advances_details ?? [];
    $leaves     = $payrollData->leave_details ?? [];
    $generalDeductions = $payrollData->general_deductions_details ?? [];

    $fmt = fn ($n) => number_format((float) ($n ?? 0), 2);

    $filterItems = function (array $items, array $amountKeys) {
        return array_values(array_filter($items, function ($item) use ($amountKeys) {
            $item = (array) $item;
            foreach ($amountKeys as $k) {
                if (isset($item[$k]) && (float) $item[$k] > 0) {
                    return true;
                }
            }
            return false;
        }));
    };

    $allowances        = $filterItems($allowances,        ['amount']);
    $bonuses           = $filterItems($bonuses,           ['amount']);
    $penalties         = $filterItems($penalties,         ['amount']);
    $advances          = $filterItems($advances,          ['deduction_per_month', 'amount']);
    $generalDeductions = $filterItems($generalDeductions, ['amount', 'value']);

    $itemName = function ($item, $fallback = '-') {
        $item  = (array) $item;
        $notes = trim((string) ($item['notes'] ?? ''));
        $name  = trim((string) ($item['name'] ?? $item['type'] ?? $item['description'] ?? ''));

        $technical = ['manual', 'percentage', 'fixed', 'hourly_percentage', 'overtime', 'holiday', 'end_service'];
        $typeLabels = [
            'overtime'    => 'مكافأة إضافي',
            'holiday'     => 'مكافأة عطلة',
            'end_service' => 'مكافأة نهاية الخدمة',
        ];

        if ($notes !== '' && $notes !== '-' && (in_array($name, $technical, true) || $name === '')) {
            return $notes;
        }
        if ($name !== '' && !in_array($name, $technical, true)) {
            return $name;
        }
        if (isset($typeLabels[$name])) {
            return $typeLabels[$name];
        }
        if ($notes !== '' && $notes !== '-') {
            return $notes;
        }
        return $fallback;
    };

    $isApproved = ($payrollData->status_class ?? '') === 'success';

    $baseSalary        = (float) ($payrollData->base_salary ?? 0);
    $meal = \App\Support\MealAllowanceAmounts::fromRow($payrollData);
    $mealSeparate      = (bool) ($payrollData->meal_separate ?? $meal['separate']);
    $mealAllowance     = $mealSeparate ? $meal['lyd'] : (float) ($payrollData->meal_allowance ?? 0);
    $totalAllowances   = (float) ($payrollData->total_allowances ?? 0);
    $totalBonuses      = (float) ($payrollData->total_bonuses ?? 0);
    $totalPenalties    = (float) ($payrollData->total_penalties ?? 0);
    $totalAdvances     = (float) ($payrollData->total_advances ?? 0);
    $insuranceDed      = (float) ($payrollData->insurance_deduction ?? 0);
    $generalDed        = (float) ($payrollData->general_deductions ?? 0);

    $attendanceDays    = (int) ($payrollData->attendance_days ?? $payrollData->working_days ?? 0);
    $absenceDays       = (int) ($payrollData->absence_days ?? 0);
    $mealDays          = (int) ($payrollData->actual_attendance_days_for_meal ?? 0);

    $earningsTotal = $baseSalary + ($mealSeparate ? 0 : $mealAllowance) + $totalAllowances + $totalBonuses;
    $cutsTotal = $totalPenalties + $totalAdvances + $insuranceDed + $generalDed;
    $monthLabel = \Carbon\Carbon::parse($payrollData->month)->locale('ar')->translatedFormat('F Y');
@endphp

<div class="slip">
    <div class="slip-net">
        <span class="badge-status {{ $isApproved ? 'approved' : 'pending' }}">
            <i class="fas {{ $isApproved ? 'fa-check-circle' : 'fa-clock' }}"></i>
            {{ $payrollData->status_text }} · {{ $monthLabel }}
        </span>
        @if($mealSeparate)
            <div class="net-label">صافي الراتب</div>
            <div class="net-value">{{ $fmt($payrollData->net_salary ?? 0) }}</div>
            <div class="net-currency">{{ $currency }}</div>
            @if(($payrollData->net_salary_in_lyd ?? 0) > 0)
                <div class="net-conversion">ما يعادل {{ $fmt($payrollData->net_salary_in_lyd) }} دينار ليبي</div>
            @endif
            <div class="meal-payout">
                <div class="net-label">بدل الإعاشة يُصرف بالدينار</div>
                <div class="meal-payout-value">{{ $fmt($mealAllowance) }} LYD</div>
            </div>
        @else
            <div class="net-label">صافي المستحق</div>
            <div class="net-value">{{ $fmt($payrollData->net_salary ?? 0) }}</div>
            <div class="net-currency">{{ $currency }}</div>
            @if($currency === 'USD' && ($payrollData->net_salary_in_lyd ?? 0) > 0)
                <div class="net-conversion">ما يعادل {{ $fmt($payrollData->net_salary_in_lyd) }} دينار ليبي</div>
            @endif
        @endif
        @if(!empty($payrollData->generated_at) && ($payrollData->source ?? '') === 'preview')
            <div class="slip-meta">آخر حساب من الشؤون: {{ \Carbon\Carbon::parse($payrollData->generated_at)->format('Y-m-d H:i') }}</div>
        @endif
    </div>

    <div class="slip-body">
        <div class="stat-row">
            @if($baseSalary > 0)
                <div class="stat-box gold">
                    <b>{{ $fmt($baseSalary) }}</b>
                    <span>الأساسي</span>
                    @if(($payrollData->original_base_salary ?? 0) > 0 && (float) $payrollData->original_base_salary !== $baseSalary)
                        <span>الأصلي {{ $fmt($payrollData->original_base_salary) }}</span>
                    @endif
                </div>
            @endif
            @if($attendanceDays > 0 || $absenceDays > 0)
                <div class="stat-box good">
                    <b>{{ $attendanceDays }}</b>
                    <span>أيام الحضور</span>
                </div>
            @endif
            @if($absenceDays > 0)
                <div class="stat-box bad">
                    <b>{{ $absenceDays }}</b>
                    <span>أيام الغياب</span>
                </div>
            @endif
            @if($mealDays > 0)
                <div class="stat-box">
                    <b>{{ $mealDays }}</b>
                    <span>أيام الإعاشة</span>
                </div>
            @endif
        </div>

        <div class="split">
            <div class="split-col earn">
                <div class="split-head">
                    <span><i class="fas fa-plus-circle"></i> الاستحقاقات</span>
                    <span>+ {{ $fmt($earningsTotal) }}</span>
                </div>
                @if($baseSalary > 0)
                    <div class="line"><span class="name">الراتب الأساسي</span><span class="amt plus">+ {{ $fmt($baseSalary) }}</span></div>
                @endif
                @if($mealAllowance > 0 && ! $mealSeparate)
                    <div class="line">
                        <span class="name">بدل الإعاشة
                            @if(($payrollData->meal_amount_per_day ?? 0) > 0 && $mealDays > 0)
                                <small class="meta">{{ $fmt($payrollData->meal_amount_per_day) }} × {{ $mealDays }} يوم</small>
                            @endif
                        </span>
                        <span class="amt plus">+ {{ $fmt($mealAllowance) }}</span>
                    </div>
                @endif
                @if($mealSeparate && $mealAllowance > 0)
                    <div class="line">
                        <span class="name">بدل الإعاشة
                            <small class="meta">يُصرف بالدينار — غير مضاف لصافي الدولار
                                @if(($payrollData->meal_amount_per_day ?? 0) > 0 && $mealDays > 0)
                                    · {{ $fmt($payrollData->meal_amount_per_day) }} × {{ $mealDays }} يوم
                                @endif
                            </small>
                        </span>
                        <span class="amt plus">{{ $fmt($mealAllowance) }} LYD</span>
                    </div>
                @endif
                @forelse($allowances as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line"><span class="name">{{ $itemName($item, 'بدل') }}</span><span class="amt plus">+ {{ $fmt($item['amount'] ?? 0) }}</span></div>
                @empty
                    @if($totalAllowances > 0)
                        <div class="line"><span class="name">بدلات</span><span class="amt plus">+ {{ $fmt($totalAllowances) }}</span></div>
                    @endif
                @endforelse
                @forelse($bonuses as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line">
                        <span class="name">{{ $itemName($item, 'مكافأة') }}
                            @if(!empty($item['applied_date']))
                                <small class="meta">{{ $item['applied_date'] }}</small>
                            @endif
                        </span>
                        <span class="amt plus">+ {{ $fmt($item['amount'] ?? 0) }}</span>
                    </div>
                @empty
                    @if($totalBonuses > 0)
                        <div class="line"><span class="name">مكافآت</span><span class="amt plus">+ {{ $fmt($totalBonuses) }}</span></div>
                    @endif
                @endforelse
                @if($earningsTotal <= 0)
                    <div class="empty-mini">لا توجد استحقاقات إضافية</div>
                @endif
            </div>

            <div class="split-col cut">
                <div class="split-head">
                    <span><i class="fas fa-minus-circle"></i> الاستقطاعات</span>
                    <span>- {{ $fmt($cutsTotal) }}</span>
                </div>
                @if($insuranceDed > 0)
                    <div class="line"><span class="name">تأمين {{ $payrollData->insurance_type ?? '' }}</span><span class="amt minus">- {{ $fmt($insuranceDed) }}</span></div>
                @endif
                @if($generalDed > 0)
                    <div class="line"><span class="name">خصومات عامة</span><span class="amt minus">- {{ $fmt($generalDed) }}</span></div>
                @endif
                @forelse($penalties as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line">
                        <span class="name">{{ $itemName($item, 'خصم') }}
                            <small class="meta">
                                {{ $item['applied_date'] ?? '' }}
                                @if(!empty($item['notes']) && ($item['notes'] ?? '-') !== '-')
                                    — {{ $item['notes'] }}
                                @endif
                            </small>
                        </span>
                        <span class="amt minus">- {{ $fmt($item['amount'] ?? 0) }}</span>
                    </div>
                @empty
                    @if($totalPenalties > 0)
                        <div class="line"><span class="name">خصومات</span><span class="amt minus">- {{ $fmt($totalPenalties) }}</span></div>
                    @endif
                @endforelse
                @forelse($advances as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line">
                        <span class="name">قسط سلفة
                            <small class="meta">
                                @if(!empty($item['start_date'])) من {{ $item['start_date'] }} @endif
                            </small>
                        </span>
                        <span class="amt minus">- {{ $fmt($item['deduction_per_month'] ?? $item['amount'] ?? 0) }}</span>
                    </div>
                @empty
                    @if($totalAdvances > 0)
                        <div class="line"><span class="name">سلف</span><span class="amt minus">- {{ $fmt($totalAdvances) }}</span></div>
                    @endif
                @endforelse
                @forelse($generalDeductions as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line"><span class="name">{{ $itemName($item, 'خصم عام') }}</span><span class="amt minus">- {{ $fmt($item['amount'] ?? $item['value'] ?? 0) }}</span></div>
                @empty
                @endforelse
                @if($cutsTotal <= 0)
                    <div class="empty-mini">لا توجد استقطاعات هذا الشهر</div>
                @endif
            </div>
        </div>

        @if(count($leaves) > 0)
            <div class="section-title"><i class="fas fa-umbrella-beach"></i> الإجازات</div>
            <div class="detail-card">
                @foreach($leaves as $item)
                    @php $item = (array) $item; @endphp
                    <div class="line" style="padding:10px 12px;">
                        <span class="name">{{ $item['type'] ?? 'إجازة' }}
                            <small class="meta">
                                {{ $item['start_date'] ?? '' }}
                                @if(!empty($item['end_date'])) — {{ $item['end_date'] }} @endif
                            </small>
                        </span>
                        <span class="amt">{{ $item['days'] ?? '-' }} يوم</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
