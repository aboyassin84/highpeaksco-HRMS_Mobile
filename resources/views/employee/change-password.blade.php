<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.pwa-head')
    <title>شركة القمم العالية - تغيير الرقم السري</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" media="print" onload="this.media='all'">
    <style>
        body {
            min-height: 100svh;
            margin: 0;
            background: linear-gradient(135deg, #0b1220, #1e293b);
            font-family: Tahoma, 'Segoe UI', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .pw-card {
            width: min(420px, 100%);
            background: #fff;
            border-radius: 28px;
            padding: 26px 22px;
            box-shadow: 0 20px 50px rgba(0,0,0,.28);
        }
        .pw-kicker { color: #c9a84c; font-size: .75rem; font-weight: 800; margin: 0 0 4px; }
        .pw-card h1 { font-size: 1.25rem; font-weight: 800; margin: 0 0 8px; color: #0b1220; }
        .pw-card p { color: #64748b; font-size: .9rem; margin-bottom: 16px; }
        .pw-card label { font-weight: 800; font-size: .85rem; color: #475569; }
        .pw-card .form-control { border-radius: 14px; padding: 11px 12px; }
        .pw-card button {
            width: 100%;
            border: 0;
            border-radius: 14px;
            padding: 12px;
            font-weight: 800;
            color: #0b1220;
            background: linear-gradient(135deg, #e8c872, #c9a84c);
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')
    <div class="pw-card">
        <p class="pw-kicker">أمان الحساب</p>
        <h1>تغيير الرقم السري</h1>
        <p>مرحباً {{ $employee->name ?? '' }}. هذا أول دخول، غيّر الرقم الافتراضي للمتابعة.</p>
        <form method="POST" action="{{ route('employee.change-password') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">الرقم السري الجديد</label>
                <input type="password" name="new_password" class="form-control" required minlength="6">
            </div>
            <div class="mb-3">
                <label class="form-label">تأكيد الرقم السري الجديد</label>
                <input type="password" name="new_password_confirmation" class="form-control" required>
            </div>
            @if($errors->any())
                <div class="alert alert-danger">{{ $errors->first() }}</div>
            @endif
            <button type="submit">حفظ الرقم السري</button>
        </form>
    </div>
    @include('partials.pwa-gate')
</body>
</html>
