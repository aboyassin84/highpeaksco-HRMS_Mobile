@extends('layouts.app')

@section('title', 'صيانة العهدة')

@section('content')
<div class="maint-page" dir="rtl">
    <header class="maint-hero">
        <a class="maint-back" href="{{ route('employee.dashboard') }}" aria-label="الرئيسية">
            <i class="fas fa-arrow-right"></i>
        </a>
        <div class="maint-hero-text">
            <p class="maint-kicker">بوابة الموظف</p>
            <h1>صيانة العهدة</h1>
            <p class="maint-lead">اختر العهدة واكتب المشكلة. الطلب يصل لمسؤول مشروعك حتى تسجيل النتيجة.</p>
        </div>
        <span class="maint-hero-icon" aria-hidden="true"><i class="fas fa-wrench"></i></span>
    </header>

    @if(session('success'))
        <div class="maint-ok">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="maint-err">{{ $errors->first() }}</div>
    @endif

    @if(empty($requestsReady))
        <div class="maint-err">جدول طلبات الصيانة غير موجود في قاعدة البوابة. يرجى تنفيذ php artisan migrate من مجلد البوابة.</div>
    @endif

    @if($items === [])
        <div class="maint-empty">لا توجد سيارة أو جهاز مسجّل باسمك حالياً.</div>
    @else
        <form method="POST" action="{{ route('employee.maintenance.store') }}" class="maint-card maint-form">
            @csrf
            <label for="asset">العهدة</label>
            <select id="asset" name="asset" required>
                <option value="">اختر من العهد المسندة إليك</option>
                @foreach($items as $item)
                    <option value="{{ $item['key'] }}" @selected(old('asset') === $item['key']) @disabled(in_array($item['key'], $openKeys, true))>
                        {{ $item['kind'] }} — {{ $item['label'] }}{{ in_array($item['key'], $openKeys, true) ? ' (طلب مفتوح)' : '' }}
                    </option>
                @endforeach
            </select>
            <label for="problem">المشكلة</label>
            <textarea id="problem" name="problem" rows="3" maxlength="1000" required placeholder="مثال: ارتفاع حرارة السيارة">{{ old('problem') }}</textarea>
            <button type="submit">إرسال طلب الصيانة</button>
        </form>
    @endif

    <section class="maint-list" aria-labelledby="maint-list-title">
        <div class="maint-list-head">
            <h2 id="maint-list-title">آخر الطلبات</h2>
            <span>{{ $mine->count() }}/5</span>
        </div>

        @forelse($mine as $row)
            @php
                $isOpen = $row->status === 'open';
                $when = \Carbon\Carbon::parse($row->created_at)->locale('ar');
            @endphp
            <article class="maint-ticket {{ $isOpen ? 'is-open' : 'is-done' }}">
                <div class="maint-ticket-top">
                    <time datetime="{{ $when->toDateString() }}">{{ $when->translatedFormat('j M Y') }}</time>
                    <span class="maint-status">{{ $isOpen ? 'قيد المتابعة' : 'مغلق' }}</span>
                </div>
                <p class="maint-asset">
                    <i class="fas {{ $row->asset_type === 'vehicle' ? 'fa-car' : 'fa-laptop' }}"></i>
                    <strong>{{ $row->asset_kind }}</strong>
                    <span>{{ $row->asset_label }}</span>
                </p>
                <p class="maint-problem">{{ $row->problem }}</p>
                @if($row->result)
                    <div class="maint-result">النتيجة: {{ $row->result }}</div>
                @endif
            </article>
        @empty
            <div class="maint-empty">لا توجد طلبات صيانة بعد.</div>
        @endforelse
    </section>
</div>
<style>
.maint-page {
    width: min(520px, 100%);
    margin: 0 auto;
    color: #0f172a;
    box-sizing: border-box;
}
.maint-hero {
    display: grid;
    grid-template-columns: 40px 1fr 44px;
    gap: 10px;
    align-items: start;
    background:
        radial-gradient(circle at 12% 20%, rgba(201,168,76,.28), transparent 36%),
        linear-gradient(135deg, #0b1220 0%, #1e293b 58%, #0f172a 100%);
    color: #fff;
    border-radius: 22px;
    padding: 12px 12px 14px;
    box-shadow: 0 14px 28px rgba(11, 18, 32, .24);
}
.maint-back {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    display: grid;
    place-items: center;
    color: #fff;
    background: rgba(255,255,255,.1);
    text-decoration: none;
    font-size: 1rem;
}
.maint-kicker {
    margin: 0;
    color: #c9a84c;
    font-size: .68rem;
    font-weight: 800;
}
.maint-hero h1 {
    margin: 2px 0 4px;
    font-size: 1.15rem;
    font-weight: 800;
    line-height: 1.3;
}
.maint-lead {
    margin: 0;
    color: rgba(255,255,255,.78);
    font-size: .78rem;
    line-height: 1.45;
}
.maint-hero-icon {
    width: 44px;
    height: 44px;
    border-radius: 14px;
    display: grid;
    place-items: center;
    background: rgba(201,168,76,.18);
    color: #e8c872;
    font-size: 1.05rem;
}
.maint-card, .maint-ticket, .maint-ok, .maint-err, .maint-empty {
    border-radius: 16px;
    margin-top: 12px;
}
.maint-form {
    background: #fff;
    padding: 14px;
    box-shadow: 0 8px 24px rgba(15,23,42,.06);
}
.maint-form label {
    display: block;
    font-weight: 700;
    font-size: .85rem;
    margin: 8px 0 4px;
}
.maint-form select, .maint-form textarea {
    width: 100%;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 12px 10px;
    font-size: 1rem;
    background: #fff;
}
.maint-form button {
    margin-top: 12px;
    width: 100%;
    min-height: 48px;
    border: 0;
    border-radius: 14px;
    background: #0f766e;
    color: #fff;
    font-weight: 800;
    font-size: 1rem;
}
.maint-ok, .maint-err, .maint-empty { padding: 10px 12px; font-size: .85rem; }
.maint-ok { background: #ecfdf5; color: #047857; }
.maint-err { background: #fef2f2; color: #b91c1c; }
.maint-empty { background: #f8fafc; color: #64748b; }
.maint-list-head {
    display: flex;
    justify-content: space-between;
    align-items: baseline;
    margin: 18px 2px 0;
}
.maint-list-head h2 { margin: 0; font-size: .95rem; }
.maint-list-head span { font-size: .75rem; color: #64748b; }
.maint-ticket {
    background: #fff;
    padding: 12px;
    box-shadow: 0 8px 24px rgba(15,23,42,.06);
}
.maint-ticket.is-open { border-inline-start: 4px solid #ef6c00; }
.maint-ticket.is-done { border-inline-start: 4px solid #0f766e; }
.maint-ticket-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    margin-bottom: 8px;
}
.maint-ticket-top time {
    font-size: .8rem;
    font-weight: 700;
    color: #334155;
}
.maint-status {
    font-size: .72rem;
    font-weight: 800;
    border-radius: 999px;
    padding: 4px 8px;
}
.is-open .maint-status { background: #fff7ed; color: #c2410c; }
.is-done .maint-status { background: #ecfdf5; color: #047857; }
.maint-asset {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 6px;
    margin: 0 0 6px;
    font-size: .86rem;
    color: #0f172a;
}
.maint-asset i { color: #0f766e; width: 16px; text-align: center; }
.maint-asset strong { font-size: .75rem; color: #64748b; }
.maint-problem {
    margin: 0;
    font-size: .88rem;
    line-height: 1.5;
    color: #334155;
}
.maint-result {
    margin-top: 8px;
    background: #f0fdf4;
    border-radius: 10px;
    padding: 8px 10px;
    font-size: .82rem;
}
</style>
@endsection
