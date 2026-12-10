@php
    $unreadNotifications = (int) session('nav_unread', 0);
    $unreadAt = session('nav_unread_at');
    $shouldRefresh = ! $unreadAt || now()->diffInSeconds($unreadAt) > 60;
    try {
        if (session('employee_id') && $shouldRefresh) {
            $unreadNotifications = \Illuminate\Support\Facades\DB::table('portal_notification_recipients')
                ->where('employee_id', session('employee_id'))
                ->whereNull('read_at')
                ->count();
            session([
                'nav_unread' => $unreadNotifications,
                'nav_unread_at' => now(),
            ]);
        }
    } catch (\Throwable $e) {
        $unreadNotifications = 0;
    }
@endphp
<nav class="bottom-nav" aria-label="التنقل الرئيسي">
    <a href="{{ route('employee.dashboard') }}" class="nav-item {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-home"></i></div>
        <span class="nav-label">الرئيسية</span>
    </a>
    <a href="{{ route('employee.attendance.index') }}" class="nav-item {{ request()->routeIs('employee.attendance.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-calendar-check"></i></div>
        <span class="nav-label">الحضور</span>
    </a>
    <a href="{{ route('employee.payrolls.index') }}" class="nav-item {{ request()->routeIs('employee.payrolls.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-file-invoice-dollar"></i></div>
        <span class="nav-label">الرواتب</span>
    </a>
    <a href="{{ route('employee.requests.index') }}" class="nav-item {{ request()->routeIs('employee.requests.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-paper-plane"></i></div>
        <span class="nav-label">طلبات</span>
    </a>
    <a href="{{ route('employee.maintenance.index') }}" class="nav-item {{ request()->routeIs('employee.maintenance.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-wrench"></i></div>
        <span class="nav-label">صيانة</span>
    </a>
    <a href="{{ route('employee.inbox.index') }}" class="nav-item {{ request()->routeIs('employee.inbox.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper">
            <i class="fas fa-bell"></i>
            @if($unreadNotifications > 0)
                <span class="nav-badge">{{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}</span>
            @endif
        </div>
        <span class="nav-label">إشعارات</span>
    </a>
</nav>

<style>
    .bottom-nav {
        position: fixed;
        bottom: 0; left: 0; right: 0;
        background: rgba(15, 23, 42, .96);
        -webkit-backdrop-filter: blur(16px);
        backdrop-filter: blur(16px);
        display: flex;
        justify-content: space-around;
        align-items: stretch;
        padding: 6px 2px calc(8px + env(safe-area-inset-bottom));
        border-top: 1px solid rgba(255,255,255,.08);
        z-index: 1000;
    }
    .nav-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 3px;
        color: #94a3b8;
        text-decoration: none;
        flex: 1;
        min-height: 48px;
        max-width: 72px;
        padding: 4px 2px;
        position: relative;
    }
    .nav-icon-wrapper { position: relative; line-height: 1; }
    .nav-item i { font-size: 17px; }
    .nav-label {
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
        line-height: 1;
    }
    .nav-item.active { color: #fff; }
    .nav-item.active i, .nav-item.active .nav-label { color: #e8c872; }
    .nav-badge {
        position: absolute; top: -7px; left: -8px;
        min-width: 16px; height: 16px; padding: 0 4px;
        background: #ef4444; color: #fff; border-radius: 999px;
        font-size: 9px; font-weight: 800; display: flex; align-items: center; justify-content: center;
    }
</style>
