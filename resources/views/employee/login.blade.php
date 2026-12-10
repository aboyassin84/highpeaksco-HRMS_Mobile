{{-- resources/views/employee/login.blade.php --}}
<!DOCTYPE html>
<html dir="rtl" lang="ar">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.pwa-head')
    <title>شركة القمم العالية - بوابة الموظفين</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; -webkit-tap-highlight-color: transparent; }

        body {
            font-family: 'Tajawal', 'Segoe UI', sans-serif;
            min-height: 100vh;
            min-height: 100svh;
            min-height: 100dvh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: max(20px, env(safe-area-inset-top)) 16px max(20px, env(safe-area-inset-bottom));
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(circle at top left, rgba(255,255,255,0.2), transparent 32%),
                radial-gradient(circle at bottom right, rgba(255,255,255,0.12), transparent 28%);
            pointer-events: none;
        }

        .login-wrap {
            width: 100%;
            max-width: 400px;
            position: relative;
            z-index: 1;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            border-radius: 32px;
            padding: 32px 24px 26px;
            box-shadow: 0 24px 50px rgba(49, 20, 90, 0.28);
            animation: rise 0.45s ease;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(16px) scale(0.98); }
            to { opacity: 1; transform: none; }
        }

        .brand {
            text-align: center;
            margin-bottom: 26px;
        }

        .brand img {
            width: 72px;
            height: 72px;
            border-radius: 20px;
            box-shadow: 0 10px 24px rgba(99, 102, 241, 0.35);
        }

        .brand h1 {
            margin: 14px 0 4px;
            font-size: 1.35rem;
            font-weight: 800;
            color: #1e1b4b;
        }

        .brand p {
            margin: 0;
            color: #64748b;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #475569;
            margin-bottom: 6px;
        }

        .field-control {
            position: relative;
        }

        .field-control i.lead {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #8b5cf6;
            font-size: 15px;
        }

        .field-control input {
            width: 100%;
            border: 1.5px solid #e2e8f0;
            background: #fff;
            border-radius: 16px;
            padding: 14px 44px 14px 44px;
            font-size: 16px;
            font-family: inherit;
            color: #0f172a;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .field-control input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.15);
        }

        .toggle-pass {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: #94a3b8;
            cursor: pointer;
            padding: 4px;
            width: auto;
        }

        .submit-btn {
            width: 100%;
            margin-top: 8px;
            border: 0;
            border-radius: 16px;
            padding: 14px;
            color: #fff;
            font-size: 1.05rem;
            font-weight: 800;
            font-family: inherit;
            cursor: pointer;
            background: linear-gradient(135deg, #6366f1 0%, #7c3aed 100%);
            box-shadow: 0 10px 22px rgba(99, 102, 241, 0.35);
        }

        .submit-btn:active { transform: scale(0.98); }

        .alert {
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 16px;
            font-size: 0.9rem;
            text-align: center;
            border: none;
        }

        .alert-danger { background: #fee2e2; color: #b91c1c; }
        .alert-success { background: #dcfce7; color: #15803d; }

        .hint {
            display: none;
            margin-top: 16px;
            padding: 10px 12px;
            border-radius: 14px;
            background: #eef2ff;
            color: #4338ca;
            font-size: 0.82rem;
            text-align: center;
            font-weight: 700;
        }

        .hint.is-visible { display: block; }

        .hint span {
            font-family: ui-monospace, Consolas, monospace;
            letter-spacing: 0.5px;
        }
    </style>
</head>
<body>
    @include('partials.pwa-splash')
    <div class="login-wrap">
        <div class="login-card">
            <div class="brand">
                <img src="{{ \App\Support\PwaUrl::staticUrl('pwa/notify-icon.png') }}" alt="شركة القمم العالية">
                <h1>بوابة الموظفين</h1>
                <p>High Peaks — تسجيل الدخول</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-circle"></i> {{ $errors->first('error') ?: $errors->first() }}
                </div>
            @endif

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('employee.login') }}">
                @csrf
                <div class="field">
                    <label for="employee_id">رقم الموظف</label>
                    <div class="field-control">
                        <i class="fas fa-id-card lead"></i>
                        <input id="employee_id" type="number" name="employee_id" inputmode="numeric" placeholder="أدخل رقم الموظف" required value="{{ old('employee_id') }}">
                    </div>
                </div>

                <div class="field">
                    <label for="password">الرقم السري</label>
                    <div class="field-control">
                        <i class="fas fa-lock lead"></i>
                        <input id="password" type="password" name="password" placeholder="أدخل الرقم السري" required>
                        <button type="button" class="toggle-pass" id="togglePass" aria-label="إظهار الرقم السري">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    دخول <i class="fas fa-arrow-left"></i>
                </button>
            </form>

            <div class="hint is-visible">
                <i class="fas fa-key"></i>
                أول دخول: استخدم الرقم الافتراضي ثم غيّره فوراً.
            </div>
        </div>
    </div>

    <script>
        const passInput = document.getElementById('password');
        const toggle = document.getElementById('togglePass');
        toggle.addEventListener('click', function () {
            const hidden = passInput.type === 'password';
            passInput.type = hidden ? 'text' : 'password';
            toggle.querySelector('i').className = hidden ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    </script>
    @include('partials.pwa-gate')
</body>
</html>
