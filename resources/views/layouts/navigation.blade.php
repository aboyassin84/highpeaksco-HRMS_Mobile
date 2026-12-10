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
<div class="bottom-nav">
    <a href="{{ route('employee.attendance.index') }}" class="nav-item {{ request()->routeIs('employee.attendance.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-calendar-check"></i></div>
        <span class="nav-label">الحضور</span>
        <div class="nav-indicator"></div>
    </a>

    <a href="{{ route('employee.payrolls.index') }}" class="nav-item {{ request()->routeIs('employee.payrolls.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-file-invoice-dollar"></i></div>
        <span class="nav-label">الرواتب</span>
        <div class="nav-indicator"></div>
    </a>

    <a href="{{ route('employee.requests.index') }}" class="nav-item {{ request()->routeIs('employee.requests.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-paper-plane"></i></div>
        <span class="nav-label">طلبات</span>
        <div class="nav-indicator"></div>
    </a>

    <a href="{{ route('employee.maintenance.index') }}" class="nav-item {{ request()->routeIs('employee.maintenance.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-wrench"></i></div>
        <span class="nav-label">صيانة</span>
        <div class="nav-indicator"></div>
    </a>

    <a href="{{ route('employee.inbox.index') }}" class="nav-item {{ request()->routeIs('employee.inbox.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper">
            <i class="fas fa-bell"></i>
            @if($unreadNotifications > 0)
                <span class="nav-badge">{{ $unreadNotifications > 9 ? '9+' : $unreadNotifications }}</span>
            @endif
        </div>
        <span class="nav-label">إشعارات</span>
        <div class="nav-indicator"></div>
    </a>

    <a href="{{ route('employee.bylaws.index') }}" class="nav-item {{ request()->routeIs('employee.bylaws.*') ? 'active' : '' }}">
        <div class="nav-icon-wrapper"><i class="fas fa-book"></i></div>
        <span class="nav-label">اللائحة</span>
        <div class="nav-indicator"></div>
    </a>
</div>

<style>
    .bottom-nav {
        position: fixed;
        bottom: 0; left: 0; right: 0;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        display: flex;
        justify-content: space-around;
        align-items: center;
        padding: 8px 4px calc(14px + env(safe-area-inset-bottom));
        border-top: 1px solid rgba(255,255,255,.1);
        z-index: 1000;
    }
    .nav-item {
        display: flex; flex-direction: column; align-items: center; gap: 3px;
        color: #94a3b8; text-decoration: none; flex: 1; max-width: 64px;
        padding: 4px 4px; position: relative;
    }
    .nav-icon-wrapper { position: relative; }
    .nav-item i { font-size: 18px; }
    .nav-label { font-size: 9px; font-weight: 600; white-space: nowrap; }
    .nav-indicator {
        position: absolute; bottom: -4px; left: 50%; width: 16px; height: 2px;
        transform: translateX(-50%) scale(0);
        background: #c9a84c; border-radius: 10px;
    }
    .nav-item.active { color: #fff; }
    .nav-item.active i, .nav-item.active .nav-label { color: #e8c872; }
    .nav-item.active .nav-indicator { transform: translateX(-50%) scale(1); }
    .nav-badge {
        position: absolute; top: -6px; left: -8px;
        min-width: 16px; height: 16px; padding: 0 4px;
        background: #ef4444; color: #fff; border-radius: 999px;
        font-size: 9px; font-weight: 800; display: flex; align-items: center; justify-content: center;
    }
    body { padding-bottom: calc(64px + env(safe-area-inset-bottom)); }
</style>
