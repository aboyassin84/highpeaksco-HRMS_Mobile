@php
    $cat = $item->category ?? 'leave';
@endphp
<div class="req-item">
    <div class="item-icon {{ $cat }}">
        <i class="fas {{ $icons[$cat] ?? 'fa-paper-plane' }}"></i>
    </div>
    <div class="item-body">
        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
            <strong>
                {{ $labels[$cat] ?? $cat }}
                @if($item->leave_type)
                    <span class="text-muted fw-normal">· {{ $labels[$item->leave_type] ?? $item->leave_type }}</span>
                @endif
            </strong>
            <span class="badge rounded-pill badge-{{ $item->status }}">{{ $labels[$item->status] ?? $item->status }}</span>
        </div>
        <div class="small text-muted">
            {{ $item->start_date }}
            @if($item->end_date && $item->end_date !== $item->start_date)
                — {{ $item->end_date }}
            @endif
            @if($item->request_time)
                · {{ substr($item->request_time, 0, 5) }}
            @endif
        </div>
        <div class="small mt-1">{{ $item->reason }}</div>
        @if($item->decision_note)
            <div class="small mt-1 text-primary">رد الشؤون: {{ $item->decision_note }}</div>
        @endif
    </div>
</div>
