@extends('layouts.app')
@section('title', 'الإشعارات')

@section('content')
<style>
    .box-filters {
        background: #fff;
        border-radius: 18px;
        padding: 10px;
        margin-bottom: 12px;
        box-shadow: 0 10px 24px rgba(15,23,42,.08);
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        align-items: stretch;
    }
    .box-filters select,
    .box-filters input {
        width: 100%;
        border: 1.5px solid #e2e8f0;
        border-radius: 14px;
        padding: 11px 12px;
        font-weight: 700;
        font-size: .9rem;
        background: #f8fafc;
        color: #0f172a;
    }
    .box-filters button {
        border: 0;
        border-radius: 14px;
        padding: 11px 16px;
        color: #fff;
        font-weight: 800;
        background: linear-gradient(135deg, #e8c872, #c9a84c);
        color: #0b1220;
        white-space: nowrap;
    }

    .note {
        background: #fff;
        border-radius: 18px;
        padding: 12px 14px;
        margin-bottom: 10px;
        box-shadow: 0 10px 24px rgba(15,23,42,.08);
        border: 1px solid rgba(15,23,42,.04);
        cursor: pointer;
        text-align: right;
    }
    .note.unread {
        border-color: #c7d2fe;
        background: linear-gradient(180deg, #eef2ff 0%, #fff 48%);
    }
    .note-top {
        display: block;
        text-align: right;
    }
    .note h2 {
        font-size: .95rem;
        font-weight: 800;
        margin: 0 0 6px;
        color: #1e1b4b;
        line-height: 1.4;
        text-align: right;
    }
    .note p {
        margin: 0;
        color: #475569;
        font-size: .86rem;
        white-space: pre-wrap;
        line-height: 1.6;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-align: right;
    }
    .note.is-open p {
        display: block;
        -webkit-line-clamp: unset;
        overflow: visible;
    }
    .note-meta {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        margin-top: 10px;
        font-size: .75rem;
        color: #94a3b8;
        font-weight: 700;
        flex-wrap: wrap;
    }
    .unread-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: #6366f1;
        flex-shrink: 0;
        margin-top: 6px;
        box-shadow: 0 0 0 4px rgba(99,102,241,.18);
    }
    .status-pill {
        background: #ecfeff;
        color: #0f766e;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: .72rem;
    }
    .status-pill.new {
        background: #eef2ff;
        color: #4338ca;
    }
    .empty-box {
        background: #fff;
        border-radius: 20px;
        padding: 36px 16px;
        text-align: center;
        color: #64748b;
        box-shadow: 0 14px 32px rgba(15,23,42,.14);
    }
    .empty-box i { font-size: 1.8rem; color: #c9a84c; margin-bottom: 8px; }

    @media (max-width: 720px) {
        .box-filters button { display: none; }
    }
    @media (min-width: 900px) {
        .note { padding: 18px 20px; }
        .note h2 { font-size: 1.08rem; }
        .note p { font-size: .95rem; }
    }
</style>

<div class="hp-page">
    <div class="hp-hero">
        <p class="hp-kicker">صندوق الوارد</p>
        <h1>الإشعارات</h1>
        <p>إشعارات الشركة الخاصة بك لهذا الشهر</p>
        <div style="margin-top:12px">
            <div class="hp-chip"><b>{{ $totalCount }}</b><span>إشعارات هذا الشهر</span></div>
        </div>
    </div>

    <form method="GET" action="{{ route('employee.inbox.index') }}" class="box-filters">
        <select name="month" onchange="this.form.submit()">
            @foreach($months as $option)
                <option value="{{ $option['value'] }}" @selected($month === $option['value'])>{{ $option['label'] }}</option>
            @endforeach
        </select>
        <input type="search" name="q" value="{{ $search }}" placeholder="بحث في العنوان أو النص..." id="inboxSearch">
        <button type="submit">بحث</button>
    </form>

    @forelse($items as $item)
        <article class="note" data-text="{{ mb_strtolower(($item->title ?? '').' '.($item->body ?? '')) }}">
            <div class="note-top">
                <div>
                    <h2>{{ $item->title }}</h2>
                    <p>{{ $item->body }}</p>
                </div>
            </div>
            <div class="note-meta">
                <time>{{ $item->created_at ? \Carbon\Carbon::parse($item->created_at)->format('Y-m-d h:i A') : '' }}</time>
                <span class="status-pill">مقروء</span>
            </div>
        </article>
    @empty
        <div class="empty-box">
            <div><i class="fas fa-bell-slash"></i></div>
            <div>لا توجد إشعارات في هذا الشهر{{ $search ? ' مطابقة للبحث' : '' }}.</div>
        </div>
    @endforelse
</div>

<script>
(function () {
    const searchInput = document.getElementById('inboxSearch');
    document.querySelectorAll('.note').forEach(function (el) {
        el.addEventListener('click', function () {
            el.classList.toggle('is-open');
        });
    });
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            const q = (searchInput.value || '').trim().toLowerCase();
            document.querySelectorAll('.note').forEach(function (el) {
                el.style.display = !q || (el.dataset.text || '').indexOf(q) !== -1 ? '' : 'none';
            });
        });
    }
})();
</script>
@endsection
