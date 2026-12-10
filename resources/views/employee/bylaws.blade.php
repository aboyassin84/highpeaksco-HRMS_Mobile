@extends('layouts.app')
@section('title', 'لائحة الشركة')

@section('content')
<style>
    .law-card {
        background: #fff;
        border-radius: 24px;
        padding: 18px 16px 22px;
        box-shadow: 0 14px 32px rgba(15,23,42,.1);
        color: #334155;
        line-height: 1.95;
        font-size: .95rem;
        text-align: right;
    }
    .law-card h2, .law-card h3 { font-size: 1.05rem; font-weight: 800; color: #0b1220; margin-top: 1.2em; }
    .law-meta { margin-top: 18px; font-size: .75rem; color: #94a3b8; }
    @media (min-width: 768px) {
        .law-card { padding: 28px 32px; font-size: 1.02rem; }
    }
</style>
<div class="hp-page">
    <div class="hp-hero">
        <p class="hp-kicker">الأنظمة الداخلية</p>
        <h1>{{ $bylaw->title ?? 'لائحة الشركة' }}</h1>
        <p>اقرأ اللائحة بعناية فهي المرجع المعتمد لسياسات العمل</p>
    </div>
    <div class="law-card">
        @if($bylaw && $bylaw->body)
            {!! nl2br(e($bylaw->body)) !!}
            @if($bylaw->updated_at)
                <p class="law-meta">آخر تحديث: {{ $bylaw->updated_at }}</p>
            @endif
        @else
            لم تُنشر اللائحة بعد.
        @endif
    </div>
</div>
@endsection
