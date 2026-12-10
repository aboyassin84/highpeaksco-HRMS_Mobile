@extends('layouts.app')

@section('title', 'الرئيسية')

@section('content')
<style>
    body.app-shell:has(.home-page) {
        background: linear-gradient(160deg, #4f46e5 0%, #7c3aed 48%, #a855f7 100%) !important;
    }
    .home-page {
        padding: 10px 14px 8px;
    }
    .home-hero {
        background: rgba(255,255,255,.94);
        border-radius: 24px;
        padding: 16px 14px 14px;
        text-align: center;
        box-shadow: 0 16px 36px rgba(49, 20, 90, .18);
    }
    .home-avatar-link { display: block; width: 76px; margin: 0 auto 8px; }
    .home-avatar {
        width: 76px;
        height: 76px;
        margin: 0;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #fff;
        box-shadow: 0 8px 18px rgba(79,70,229,.28);
    }
    .home-avatar.placeholder {
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #c7d2fe, #8b5cf6);
        color: #fff;
        font-size: 32px;
    }
    .home-hero h1 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 800;
        color: #1e1b4b;
    }
    .home-meta, .home-project {
        margin: 4px 0 0;
        color: #64748b;
        font-size: .82rem;
        font-weight: 700;
    }
    .home-project { color: #4338ca; }
    .home-visit {
        margin-top: 10px;
        background: #eef2ff;
        color: #4338ca;
        border-radius: 14px;
        padding: 8px 10px;
        font-size: .78rem;
        font-weight: 700;
    }
    .home-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 12px;
    }
    .home-tile {
        background: rgba(255,255,255,.94);
        border-radius: 18px;
        padding: 14px 10px 12px;
        text-align: center;
        text-decoration: none;
        color: #0f172a;
        min-height: 88px;
        box-shadow: 0 10px 22px rgba(49, 20, 90, .12);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 8px;
        font-weight: 800;
        font-size: .85rem;
    }
    .home-tile i {
        width: 38px;
        height: 38px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        font-size: 16px;
        color: #fff;
    }
    .home-tile .c1 { background: #4f46e5; }
    .home-tile .c2 { background: #0f766e; }
    .home-tile .c3 { background: #d97706; }
    .home-tile .c4 { background: #2563eb; }
    .home-tile .c5 { background: #7c3aed; }
    .home-tile .c6 { background: #b45309; }
    .home-logout {
        width: 100%;
        margin-top: 12px;
        border: 0;
        min-height: 46px;
        border-radius: 16px;
        background: rgba(254,226,226,.95);
        color: #b91c1c;
        font-weight: 800;
        font-size: 16px;
        font-family: inherit;
    }
</style>

<div class="home-page">
    <header class="home-hero">
        <a href="{{ route('employee.profile') }}" class="home-avatar-link" aria-label="الملف الشخصي">
            @if($employee->photo)
                <img class="home-avatar" src="{{ route('employee.image.show', ['path' => $employee->photo]) }}" alt="{{ $employee->name }}">
            @else
                <div class="home-avatar placeholder"><i class="fas fa-user"></i></div>
            @endif
        </a>
        <h1>{{ $employee->name }}</h1>
        <p class="home-meta">{{ $employee->job_title ?? 'موظف' }}@if($employee->department_name) · {{ $employee->department_name }}@endif</p>
        <p class="home-project"><i class="fas fa-building"></i> {{ $employee->project_name ?? 'بدون مشروع' }}</p>
        <div class="home-visit">
            آخر زيارة: {{ $lastVisitDate }}
            @if(!empty($lastVisitExact))
                <div>{{ $lastVisitExact }}</div>
            @endif
        </div>
    </header>

    <nav class="home-grid" aria-label="اختصارات">
        <a class="home-tile" href="{{ route('employee.attendance.index') }}"><i class="fas fa-calendar-check c1"></i> الحضور</a>
        <a class="home-tile" href="{{ route('employee.payrolls.index') }}"><i class="fas fa-file-invoice-dollar c2"></i> الرواتب</a>
        <a class="home-tile" href="{{ route('employee.requests.index') }}"><i class="fas fa-paper-plane c3"></i> الطلبات</a>
        <a class="home-tile" href="{{ route('employee.inbox.index') }}"><i class="fas fa-bell c4"></i> الإشعارات</a>
        <a class="home-tile" href="{{ route('employee.maintenance.index') }}"><i class="fas fa-wrench c5"></i> صيانة العهدة</a>
        <a class="home-tile" href="{{ route('employee.bylaws.index') }}"><i class="fas fa-book c6"></i> اللائحة</a>
    </nav>

    <form method="POST" action="{{ route('employee.logout') }}">
        @csrf
        <button type="submit" class="home-logout">تسجيل الخروج</button>
    </form>
</div>
@endsection
